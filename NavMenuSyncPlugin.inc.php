<?php

/**
 * @file NavMenuSyncPlugin.inc.php
 *
 * Copyright (c) 2024-2026 OJS Services
 * Distributed under the GNU GPL v3. For full terms see the file docs/COPYING.
 *
 * @package plugins.generic.navMenuSync
 * @class NavMenuSyncPlugin
 *
 * Navigation Menu Synchronizer plugin: copies navigation menus
 * (with items, assignments, hierarchy, and settings) from one
 * journal to another in a multi-journal OJS 3.3 installation.
 */

import('lib.pkp.classes.plugins.GenericPlugin');

class NavMenuSyncPlugin extends GenericPlugin {

	const LOCALE_PREFIX = 'plugins.generic.navMenuSync.';

	private static $_englishFallbackRegistered = false;

	function getDisplayName() {
		return __('plugins.generic.navMenuSync.displayName');
	}

	function getDescription() {
		return __('plugins.generic.navMenuSync.description');
	}

	function register($category, $path, $mainContextId = null) {
		if (parent::register($category, $path, $mainContextId)) {
			$this->_refreshLocaleCache();
			return true;
		}
		return false;
	}

	/**
	 * English fallback: OJS 3.3 shows ##key## for a missing locale.
	 * The English file goes FIRST so the language's own file wins
	 * and anything it lacks comes from English.
	 * Safe because this product has 0 non-prefixed keys.
	 */
	public function getLocaleFilename($locale) {
		$files = (array) parent::getLocaleFilename($locale);
		$english = $this->getPluginPath() . '/locale/en_US/locale.po';
		if ($locale !== 'en_US' && file_exists($english)) {
			array_unshift($files, $english);
		}
		return $files;
	}

	/**
	 * Delete compiled locale cache when plugin locale files change.
	 * Pattern: _HQ\KURALLAR\dil-kopyasi-yenileme-kalibi.md
	 */
	private function _refreshLocaleCache() {
		$dir = $this->getPluginPath() . '/locale';
		$files = array();
		foreach ((array) @scandir($dir) as $locale) {
			if ($locale !== '.' && $locale !== '..' && is_file("$dir/$locale/locale.po")) {
				$files[] = "$dir/$locale/locale.po";
			}
		}
		$signature = '';
		foreach ($files as $file) {
			$signature .= $file . ':' . filesize($file) . ':' . filemtime($file) . ';';
		}
		$signature = md5($signature);
		import('lib.pkp.classes.cache.CacheManager');
		$cacheDir = CacheManager::getFileCachePath();
		$marker = $cacheDir . DIRECTORY_SEPARATOR . 'navMenuSync' . DIRECTORY_SEPARATOR . 'locale-files.txt';
		if (@file_get_contents($marker) === $signature) return;
		foreach ($files as $file) {
			@unlink($cacheDir . DIRECTORY_SEPARATOR . 'fc-locale-' . md5($file) . '.php');
		}
		if (!is_dir(dirname($marker))) @mkdir(dirname($marker), 0775, true);
		@file_put_contents($marker, $signature);
	}

	function getActions($request, $actionArgs) {
		$router = $request->getRouter();
		import('lib.pkp.classes.linkAction.request.AjaxModal');
		return array_merge(
			$this->getEnabled() ? array(
				new LinkAction(
					'settings',
					new AjaxModal(
						$router->url($request, null, null, 'manage', null, array(
							'verb' => 'settings',
							'plugin' => $this->getName(),
							'category' => 'generic'
						)),
						$this->getDisplayName()
					),
					__('plugins.generic.navMenuSync.manage'),
					null
				)
			) : array(),
			parent::getActions($request, $actionArgs)
		);
	}

	function manage($args, $request) {
		$user = $request->getUser();
		if (!$user) {
			return new JSONMessage(false, __('plugins.generic.navMenuSync.error.unauthorized'));
		}

		$roleDao = DAORegistry::getDAO('RoleDAO');
		if (!$roleDao->userHasRole(CONTEXT_SITE, $user->getId(), ROLE_ID_SITE_ADMIN)) {
			return new JSONMessage(false, __('plugins.generic.navMenuSync.error.unauthorized'));
		}

		$verb = $request->getUserVar('verb');

		if (in_array($verb, array('preview', 'sync', 'restore'))) {
			if (!$request->isPost()) {
				return new JSONMessage(false, __('plugins.generic.navMenuSync.error.csrf'));
			}
			$token = $request->getUserVar('csrfToken');
			$sessionToken = $request->getSession()->getCSRFToken();
			if (!is_string($token) || !is_string($sessionToken) || !hash_equals($sessionToken, $token)) {
				return new JSONMessage(false, __('plugins.generic.navMenuSync.error.csrf'));
			}
		}

		switch ($verb) {
			case 'settings':
				return $this->_showSyncForm($request);
			case 'preview':
				return $this->_previewMenus($request);
			case 'sync':
				return $this->_performSync($request);
			case 'restore':
				return $this->_performRestore($request);
		}
		return parent::manage($args, $request);
	}

	// ----------------------------------------------------------------
	//  Settings form
	// ----------------------------------------------------------------

	private function _showSyncForm($request) {
		$context = $request->getContext();
		$templateMgr = TemplateManager::getManager($request);

		$journalDao = DAORegistry::getDAO('JournalDAO');
		$journals = $journalDao->getAll(true);
		$journalOptions = array();
		while ($journal = $journals->next()) {
			if ($journal->getId() != $context->getId()) {
				$journalOptions[$journal->getId()] = $journal->getLocalizedName();
			}
		}

		$backupMeta = $this->_getBackupMeta($context->getId());

		$lastOp = $this->getSetting($context->getId(), 'lastOperation');
		if ($lastOp && is_string($lastOp)) {
			$lastOp = json_decode($lastOp, true);
		}

		$templateMgr->assign(array(
			'pluginName' => $this->getName(),
			'currentJournalName' => htmlspecialchars($context->getLocalizedName(), ENT_QUOTES, 'UTF-8'),
			'currentJournalId' => $context->getId(),
			'journalOptions' => $journalOptions,
			'backupMeta' => $backupMeta,
			'lastOperation' => $lastOp,
			'manageUrl' => $request->getRouter()->url($request, null, null, 'manage', null, array(
				'plugin' => $this->getName(),
				'category' => 'generic',
			)),
		));

		return new JSONMessage(true, $templateMgr->fetch($this->getTemplateResource('syncForm.tpl')));
	}

	// ----------------------------------------------------------------
	//  Preview
	// ----------------------------------------------------------------

	private function _previewMenus($request) {
		$context = $request->getContext();
		$sourceContextId = (int) $request->getUserVar('sourceJournalId');
		$copyMode = $request->getUserVar('copyMode');
		$contentMode = $request->getUserVar('contentMode');
		$clearExisting = (bool) $request->getUserVar('clearExisting');

		if (!in_array($copyMode, array('activeOnly', 'all'))) {
			$copyMode = 'activeOnly';
		}
		if (!in_array($contentMode, array('full', 'structureOnly'))) {
			$contentMode = 'full';
		}

		if (!$sourceContextId) {
			return new JSONMessage(false, __('plugins.generic.navMenuSync.error.noSource'));
		}

		$journalDao = DAORegistry::getDAO('JournalDAO');
		$sourceJournal = $journalDao->getById($sourceContextId);
		if (!$sourceJournal) {
			return new JSONMessage(false, __('plugins.generic.navMenuSync.error.noSource'));
		}

		if ($sourceContextId == $context->getId()) {
			return new JSONMessage(false, __('plugins.generic.navMenuSync.error.sameJournal'));
		}

		$navigationMenuDao = DAORegistry::getDAO('NavigationMenuDAO');
		$navigationMenuItemDao = DAORegistry::getDAO('NavigationMenuItemDAO');
		$assignmentDao = DAORegistry::getDAO('NavigationMenuItemAssignmentDAO');

		$menuItemTypes = Services::get('navigationMenu')->getMenuItemTypes();

		// --- Source data ---
		$sourceMenus = $navigationMenuDao->getByContextId($sourceContextId);
		$menuData = array();
		$assignedItemIds = array();

		while ($menu = $sourceMenus->next()) {
			$menuInfo = array(
				'id' => $menu->getId(),
				'title' => $menu->getTitle(),
				'area' => $menu->getAreaName(),
				'items' => array(),
			);

			$assignments = $assignmentDao->getByMenuId($menu->getId());
			$assignmentList = array();
			while ($assignment = $assignments->next()) {
				$assignmentList[] = $assignment;
				$assignedItemIds[$assignment->getMenuItemId()] = true;
			}

			$assignmentById = array();
			$assignmentsByItemId = array();
			foreach ($assignmentList as $assignment) {
				$assignmentById[$assignment->getId()] = $assignment;
				$assignmentsByItemId[$assignment->getMenuItemId()] = $assignment;
			}

			$topLevel = array();
			$childrenOf = array();

			foreach ($assignmentList as $assignment) {
				$parentId = (int) $assignment->getParentId();
				if ($parentId == 0) {
					$topLevel[] = $assignment;
				} else {
					$parentAssignment = null;
					if (isset($assignmentById[$parentId])) {
						$parentAssignment = $assignmentById[$parentId];
					} elseif (isset($assignmentsByItemId[$parentId])) {
						$parentAssignment = $assignmentsByItemId[$parentId];
					}
					if ($parentAssignment) {
						$pKey = $parentAssignment->getId();
						if (!isset($childrenOf[$pKey])) $childrenOf[$pKey] = array();
						$childrenOf[$pKey][] = $assignment;
					}
				}
			}

			foreach ($topLevel as $assignment) {
				$item = $navigationMenuItemDao->getById($assignment->getMenuItemId());
				if (!$item) continue;

				$itemInfo = array(
					'title' => $this->_resolveMenuItemTitle($item, $menuItemTypes),
					'type' => $item->getType(),
					'seq' => $assignment->getSequence(),
					'children' => array(),
				);

				$children = isset($childrenOf[$assignment->getId()]) ? $childrenOf[$assignment->getId()] : array();
				usort($children, function($a, $b) {
					return (int) $a->getSequence() - (int) $b->getSequence();
				});

				foreach ($children as $childAssignment) {
					$childItem = $navigationMenuItemDao->getById($childAssignment->getMenuItemId());
					if (!$childItem) continue;
					$itemInfo['children'][] = array(
						'title' => $this->_resolveMenuItemTitle($childItem, $menuItemTypes),
						'type' => $childItem->getType(),
						'seq' => $childAssignment->getSequence(),
					);
				}

				$menuInfo['items'][] = $itemInfo;
			}

			$menuData[] = $menuInfo;
		}

		$unassignedItems = array();
		if ($copyMode === 'all') {
			$allItems = $navigationMenuItemDao->getByContextId($sourceContextId);
			while ($item = $allItems->next()) {
				if (!isset($assignedItemIds[$item->getId()])) {
					$unassignedItems[] = array(
						'title' => $this->_resolveMenuItemTitle($item, $menuItemTypes),
						'type' => $item->getType(),
						'id' => $item->getId(),
					);
				}
			}
		}

		// --- Target data ---
		$targetMenuCount = 0;
		$targetItemCount = 0;
		$targetAreas = array();

		$targetMenus = $navigationMenuDao->getByContextId($context->getId());
		while ($tMenu = $targetMenus->next()) {
			$targetMenuCount++;
			$area = $tMenu->getAreaName();
			if ($area && !in_array($area, $targetAreas)) {
				$targetAreas[] = $area;
			}
		}

		$targetItems = $navigationMenuItemDao->getByContextId($context->getId());
		while ($targetItems->next()) {
			$targetItemCount++;
		}

		// Areas that will be affected
		$sourceAreas = array();
		foreach ($menuData as $m) {
			if ($m['area'] && !in_array($m['area'], $sourceAreas)) {
				$sourceAreas[] = $m['area'];
			}
		}

		$templateMgr = TemplateManager::getManager($request);
		$templateMgr->assign(array(
			'menuData' => $menuData,
			'unassignedItems' => $unassignedItems,
			'copyMode' => $copyMode,
			'contentMode' => $contentMode,
			'clearExisting' => $clearExisting,
			'sourceJournalName' => htmlspecialchars($sourceJournal->getLocalizedName(), ENT_QUOTES, 'UTF-8'),
			'targetJournalName' => htmlspecialchars($context->getLocalizedName(), ENT_QUOTES, 'UTF-8'),
			'targetMenuCount' => $targetMenuCount,
			'targetItemCount' => $targetItemCount,
			'targetAreas' => $targetAreas,
			'sourceAreas' => $sourceAreas,
		));

		return new JSONMessage(true, $templateMgr->fetch($this->getTemplateResource('preview.tpl')));
	}

	// ----------------------------------------------------------------
	//  Sync
	// ----------------------------------------------------------------

	private function _performSync($request) {
		$context = $request->getContext();
		$user = $request->getUser();
		$sourceContextId = (int) $request->getUserVar('sourceJournalId');
		$clearExisting = (bool) $request->getUserVar('clearExisting');
		$copyMode = $request->getUserVar('copyMode');
		$contentMode = $request->getUserVar('contentMode');

		if (!in_array($copyMode, array('activeOnly', 'all'))) {
			$copyMode = 'activeOnly';
		}
		if (!in_array($contentMode, array('full', 'structureOnly'))) {
			$contentMode = 'full';
		}

		if (!$sourceContextId) {
			return new JSONMessage(false, __('plugins.generic.navMenuSync.error.noSource'));
		}
		if ($sourceContextId == $context->getId()) {
			return new JSONMessage(false, __('plugins.generic.navMenuSync.error.sameJournal'));
		}

		$journalDao = DAORegistry::getDAO('JournalDAO');
		$sourceJournal = $journalDao->getById($sourceContextId);
		if (!$sourceJournal) {
			return new JSONMessage(false, __('plugins.generic.navMenuSync.error.noSource'));
		}

		// Create backup before any changes
		$backupError = $this->_createBackup($context->getId());
		if ($backupError !== null) {
			return new JSONMessage(false, __('plugins.generic.navMenuSync.error.backupFailed') . ' ' . $backupError);
		}

		$copyAll = ($copyMode === 'all');
		$structureOnly = ($contentMode === 'structureOnly');
		$results = $this->synchronizeMenus($sourceContextId, $context->getId(), $clearExisting, $copyAll, $structureOnly);

		// Log operation
		$opLog = json_encode(array(
			'timestamp' => date('c'),
			'operator' => $user->getUsername() . ' (userId: ' . $user->getId() . ')',
			'sourceContextId' => $sourceContextId,
			'sourceJournalName' => $sourceJournal->getLocalizedName(),
			'targetJournalName' => $context->getLocalizedName(),
			'contentMode' => $contentMode,
			'copyMode' => $copyMode,
			'clearExisting' => $clearExisting,
			'results' => $results,
		));
		$this->updateSetting($context->getId(), 'lastOperation', $opLog);

		$templateMgr = TemplateManager::getManager($request);
		$templateMgr->assign(array(
			'results' => $results,
			'sourceJournalName' => htmlspecialchars($sourceJournal->getLocalizedName(), ENT_QUOTES, 'UTF-8'),
			'targetJournalName' => htmlspecialchars($context->getLocalizedName(), ENT_QUOTES, 'UTF-8'),
		));

		return new JSONMessage(true, $templateMgr->fetch($this->getTemplateResource('results.tpl')));
	}

	// ----------------------------------------------------------------
	//  Backup
	// ----------------------------------------------------------------

	private function _createBackup($targetContextId) {
		$navigationMenuDao = DAORegistry::getDAO('NavigationMenuDAO');
		$navigationMenuItemDao = DAORegistry::getDAO('NavigationMenuItemDAO');
		$assignmentDao = DAORegistry::getDAO('NavigationMenuItemAssignmentDAO');

		$menusData = array();
		$menus = $navigationMenuDao->getByContextId($targetContextId);
		while ($menu = $menus->next()) {
			$menusData[] = array(
				'id' => $menu->getId(),
				'title' => $menu->getTitle(),
				'areaName' => $menu->getAreaName(),
			);
		}

		$itemsData = array();
		$items = $navigationMenuItemDao->getByContextId($targetContextId);
		while ($item = $items->next()) {
			$itemEntry = array(
				'id' => $item->getId(),
				'type' => $item->getType(),
				'path' => $item->getPath(),
				'title' => $item->getTitle(null),
				'content' => $item->getContent(null),
				'remoteUrl' => $item->getRemoteUrl(null),
			);
			try {
				$titleLocaleKey = $navigationMenuItemDao->getSetting($item->getId(), 'titleLocaleKey');
				if ($titleLocaleKey) $itemEntry['titleLocaleKey'] = $titleLocaleKey;
			} catch (\Exception $e) {
			} catch (\TypeError $e) {
			}
			$itemsData[] = $itemEntry;
		}

		$assignmentsData = array();
		foreach ($menusData as $menuInfo) {
			$assignments = $assignmentDao->getByMenuId($menuInfo['id']);
			while ($assignment = $assignments->next()) {
				$assignmentsData[] = array(
					'menuId' => $menuInfo['id'],
					'menuItemId' => $assignment->getMenuItemId(),
					'parentId' => $assignment->getParentId(),
					'sequence' => $assignment->getSequence(),
				);
			}
		}

		$backup = array(
			'version' => '1.1.0.0',
			'timestamp' => date('c'),
			'targetContextId' => $targetContextId,
			'menus' => $menusData,
			'items' => $itemsData,
			'assignments' => $assignmentsData,
		);

		$json = json_encode($backup, JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT);
		if ($json === false) {
			return 'JSON encoding failed.';
		}

		$size = strlen($json);
		$method = 'db';
		$filePath = null;

		if ($size >= 60000) {
			$filesDir = \Config::getVar('files', 'files_dir');
			$backupDir = $filesDir . '/navMenuSync/backups';
			if (!is_dir($backupDir)) {
				if (!@mkdir($backupDir, 0775, true)) {
					return 'Cannot create backup directory.';
				}
			}
			$filePath = $backupDir . '/backup_' . $targetContextId . '.json';
			if (@file_put_contents($filePath, $json) === false) {
				return 'Cannot write backup file.';
			}
			$method = 'file';
		} else {
			$this->updateSetting($targetContextId, 'backupData', $json);
		}

		$meta = json_encode(array(
			'method' => $method,
			'timestamp' => date('c'),
			'size' => $size,
			'path' => $filePath,
			'menuCount' => count($menusData),
			'itemCount' => count($itemsData),
		));
		$this->updateSetting($targetContextId, 'backupMeta', $meta);

		return null;
	}

	private function _getBackupMeta($contextId) {
		$raw = $this->getSetting($contextId, 'backupMeta');
		if (!$raw) return null;
		$meta = json_decode($raw, true);
		return is_array($meta) ? $meta : null;
	}

	private function _loadBackup($contextId) {
		$meta = $this->_getBackupMeta($contextId);
		if (!$meta) return null;

		if ($meta['method'] === 'file') {
			$json = @file_get_contents($meta['path']);
		} else {
			$json = $this->getSetting($contextId, 'backupData');
		}

		if (!$json) return null;
		$data = json_decode($json, true);
		return is_array($data) ? $data : null;
	}

	// ----------------------------------------------------------------
	//  Restore
	// ----------------------------------------------------------------

	private function _performRestore($request) {
		$context = $request->getContext();
		$backup = $this->_loadBackup($context->getId());

		if (!$backup) {
			return new JSONMessage(false, __('plugins.generic.navMenuSync.error.noBackup'));
		}

		$navigationMenuDao = DAORegistry::getDAO('NavigationMenuDAO');
		$navigationMenuItemDao = DAORegistry::getDAO('NavigationMenuItemDAO');
		$assignmentDao = DAORegistry::getDAO('NavigationMenuItemAssignmentDAO');

		// Clear current menus
		$existingMenus = $navigationMenuDao->getByContextId($context->getId());
		while ($menu = $existingMenus->next()) {
			$assignments = $assignmentDao->getByMenuId($menu->getId());
			while ($assignment = $assignments->next()) {
				$assignmentDao->deleteById($assignment->getId());
			}
		}
		$existingItems = $navigationMenuItemDao->getByContextId($context->getId());
		while ($item = $existingItems->next()) {
			$navigationMenuItemDao->deleteById($item->getId());
		}
		$navigationMenuDao->deleteByContextId($context->getId());

		// Restore menus
		$oldMenuIdMap = array();
		foreach ($backup['menus'] as $menuInfo) {
			$newMenu = $navigationMenuDao->newDataObject();
			$newMenu->setTitle($menuInfo['title']);
			$newMenu->setAreaName($menuInfo['areaName']);
			$newMenu->setContextId($context->getId());
			$newMenuId = $navigationMenuDao->insertObject($newMenu);
			$oldMenuIdMap[$menuInfo['id']] = $newMenuId;
		}

		// Restore items
		$oldItemIdMap = array();
		foreach ($backup['items'] as $itemInfo) {
			$newItem = $navigationMenuItemDao->newDataObject();
			$newItem->setContextId($context->getId());
			$newItem->setType($itemInfo['type']);
			$newItem->setPath($itemInfo['path']);

			if (is_array($itemInfo['title'])) {
				foreach ($itemInfo['title'] as $locale => $val) {
					$newItem->setTitle($val, $locale);
				}
			}
			if (is_array($itemInfo['content'])) {
				foreach ($itemInfo['content'] as $locale => $val) {
					$newItem->setContent($val, $locale);
				}
			}
			if (is_array($itemInfo['remoteUrl'])) {
				foreach ($itemInfo['remoteUrl'] as $locale => $val) {
					$newItem->setRemoteUrl($val, $locale);
				}
			}

			$newItemId = $navigationMenuItemDao->insertObject($newItem);
			$oldItemIdMap[$itemInfo['id']] = $newItemId;

			if (!empty($itemInfo['titleLocaleKey'])) {
				try {
					$navigationMenuItemDao->updateSetting($newItemId, 'titleLocaleKey', $itemInfo['titleLocaleKey']);
				} catch (\Exception $e) {
				} catch (\TypeError $e) {
				}
			}
		}

		// Restore assignments
		$restoredAssignments = 0;
		foreach ($backup['assignments'] as $aInfo) {
			$newMenuId = isset($oldMenuIdMap[$aInfo['menuId']]) ? $oldMenuIdMap[$aInfo['menuId']] : null;
			$newItemId = isset($oldItemIdMap[$aInfo['menuItemId']]) ? $oldItemIdMap[$aInfo['menuItemId']] : null;
			if (!$newMenuId || !$newItemId) continue;

			$newParentId = 0;
			if ($aInfo['parentId'] > 0 && isset($oldItemIdMap[$aInfo['parentId']])) {
				$newParentId = $oldItemIdMap[$aInfo['parentId']];
			}

			$newAssignment = $assignmentDao->newDataObject();
			$newAssignment->setMenuId($newMenuId);
			$newAssignment->setMenuItemId($newItemId);
			$newAssignment->setParentId($newParentId);
			$newAssignment->setSequence($aInfo['sequence']);
			$assignmentDao->insertObject($newAssignment);
			$restoredAssignments++;
		}

		$templateMgr = TemplateManager::getManager($request);
		$templateMgr->assign(array(
			'restoreResults' => array(
				'menusRestored' => count($backup['menus']),
				'itemsRestored' => count($backup['items']),
				'assignmentsRestored' => $restoredAssignments,
				'backupTimestamp' => $backup['timestamp'],
			),
			'targetJournalName' => htmlspecialchars($context->getLocalizedName(), ENT_QUOTES, 'UTF-8'),
		));

		return new JSONMessage(true, $templateMgr->fetch($this->getTemplateResource('restoreResults.tpl')));
	}

	// ----------------------------------------------------------------
	//  Copy helpers
	// ----------------------------------------------------------------

	private function _copyMenuItem($navigationMenuItemDao, $sourceItemId, $targetContextId, $structureOnly = false) {
		$sourceItem = $navigationMenuItemDao->getById($sourceItemId);
		if (!$sourceItem) return null;

		$newItem = $navigationMenuItemDao->newDataObject();
		$newItem->setContextId($targetContextId);
		$newItem->setType($sourceItem->getType());
		$newItem->setPath($sourceItem->getPath());

		$titleData = $sourceItem->getTitle(null);
		if (is_array($titleData)) {
			foreach ($titleData as $locale => $val) {
				$newItem->setTitle($val, $locale);
			}
		}

		if (!$structureOnly) {
			$contentData = $sourceItem->getContent(null);
			if (is_array($contentData)) {
				foreach ($contentData as $locale => $val) {
					$newItem->setContent($val, $locale);
				}
			}

			$remoteUrlData = $sourceItem->getRemoteUrl(null);
			if (is_array($remoteUrlData)) {
				foreach ($remoteUrlData as $locale => $val) {
					$newItem->setRemoteUrl($val, $locale);
				}
			}
		}

		$newItemId = $navigationMenuItemDao->insertObject($newItem);

		try {
			$titleLocaleKey = $navigationMenuItemDao->getSetting($sourceItemId, 'titleLocaleKey');
			if ($titleLocaleKey) {
				$navigationMenuItemDao->updateSetting($newItemId, 'titleLocaleKey', $titleLocaleKey);
			}
		} catch (\Exception $e) {
		} catch (\TypeError $e) {
		}

		return $newItemId;
	}

	function synchronizeMenus($sourceContextId, $targetContextId, $clearExisting = false, $copyAll = false, $structureOnly = false) {
		$navigationMenuDao = DAORegistry::getDAO('NavigationMenuDAO');
		$navigationMenuItemDao = DAORegistry::getDAO('NavigationMenuItemDAO');
		$assignmentDao = DAORegistry::getDAO('NavigationMenuItemAssignmentDAO');

		$results = array(
			'menusCreated' => 0,
			'itemsCopied' => 0,
			'assignmentsCopied' => 0,
			'menusCleared' => 0,
			'unassignedItemsCopied' => 0,
		);

		$itemIdMap = array();

		if ($clearExisting) {
			$existingMenus = $navigationMenuDao->getByContextId($targetContextId);
			while ($menu = $existingMenus->next()) {
				$assignments = $assignmentDao->getByMenuId($menu->getId());
				while ($assignment = $assignments->next()) {
					$assignmentDao->deleteById($assignment->getId());
				}
				$results['menusCleared']++;
			}

			$existingItems = $navigationMenuItemDao->getByContextId($targetContextId);
			while ($item = $existingItems->next()) {
				$navigationMenuItemDao->deleteById($item->getId());
			}

			$navigationMenuDao->deleteByContextId($targetContextId);
		}

		$sourceMenus = $navigationMenuDao->getByContextId($sourceContextId);

		while ($sourceMenu = $sourceMenus->next()) {
			$newMenu = $navigationMenuDao->newDataObject();
			$newMenu->setTitle($sourceMenu->getTitle());
			$newMenu->setAreaName($sourceMenu->getAreaName());
			$newMenu->setContextId($targetContextId);

			if (!$clearExisting) {
				$existingMenusInArea = $navigationMenuDao->getByArea($targetContextId, $sourceMenu->getAreaName());
				$areaMenus = $existingMenusInArea->toArray();
				if (count($areaMenus) > 0) {
					foreach ($areaMenus as $existingMenu) {
						$existingAssignments = $assignmentDao->getByMenuId($existingMenu->getId());
						while ($existingAssignment = $existingAssignments->next()) {
							$existingItem = $navigationMenuItemDao->getById($existingAssignment->getMenuItemId());
							if ($existingItem && $existingItem->getContextId() == $targetContextId) {
								$navigationMenuItemDao->deleteById($existingItem->getId());
							}
							$assignmentDao->deleteById($existingAssignment->getId());
						}
						$navigationMenuDao->deleteById($existingMenu->getId());
					}
				}
			}

			$newMenuId = $navigationMenuDao->insertObject($newMenu);
			$results['menusCreated']++;

			$sourceAssignments = $assignmentDao->getByMenuId($sourceMenu->getId());
			$allAssignments = array();
			while ($sourceAssignment = $sourceAssignments->next()) {
				$allAssignments[] = $sourceAssignment;
			}

			$sourceAssignById = array();
			$sourceAssignByItemId = array();
			foreach ($allAssignments as $sa) {
				$sourceAssignById[$sa->getId()] = $sa;
				$sourceAssignByItemId[$sa->getMenuItemId()] = $sa;
			}

			usort($allAssignments, function($a, $b) {
				$aParent = (int) $a->getParentId();
				$bParent = (int) $b->getParentId();
				if ($aParent == 0 && $bParent != 0) return -1;
				if ($aParent != 0 && $bParent == 0) return 1;
				return (int) $a->getSequence() - (int) $b->getSequence();
			});

			foreach ($allAssignments as $sourceAssignment) {
				$sourceItemId = $sourceAssignment->getMenuItemId();

				if (!isset($itemIdMap[$sourceItemId])) {
					$newItemId = $this->_copyMenuItem($navigationMenuItemDao, $sourceItemId, $targetContextId, $structureOnly);
					if ($newItemId === null) continue;
					$itemIdMap[$sourceItemId] = $newItemId;
					$results['itemsCopied']++;
				}

				$sourceParentId = (int) $sourceAssignment->getParentId();
				$newParentItemId = 0;
				if ($sourceParentId > 0) {
					$sourceParentAssign = null;
					if (isset($sourceAssignById[$sourceParentId])) {
						$sourceParentAssign = $sourceAssignById[$sourceParentId];
					} elseif (isset($sourceAssignByItemId[$sourceParentId])) {
						$sourceParentAssign = $sourceAssignByItemId[$sourceParentId];
					}
					if ($sourceParentAssign) {
						$sourceParentItemId = $sourceParentAssign->getMenuItemId();
						if (isset($itemIdMap[$sourceParentItemId])) {
							$newParentItemId = $itemIdMap[$sourceParentItemId];
						}
					}
				}

				$newAssignment = $assignmentDao->newDataObject();
				$newAssignment->setMenuId($newMenuId);
				$newAssignment->setMenuItemId($itemIdMap[$sourceItemId]);
				$newAssignment->setParentId($newParentItemId);
				$newAssignment->setSequence($sourceAssignment->getSequence());
				$assignmentDao->insertObject($newAssignment);
				$results['assignmentsCopied']++;
			}
		}

		if ($copyAll) {
			$allSourceItems = $navigationMenuItemDao->getByContextId($sourceContextId);
			while ($sourceItem = $allSourceItems->next()) {
				$sourceItemId = $sourceItem->getId();
				if (isset($itemIdMap[$sourceItemId])) continue;
				$newItemId = $this->_copyMenuItem($navigationMenuItemDao, $sourceItemId, $targetContextId, $structureOnly);
				if ($newItemId === null) continue;
				$itemIdMap[$sourceItemId] = $newItemId;
				$results['unassignedItemsCopied']++;
			}
		}

		return $results;
	}

	private function _resolveMenuItemTitle($item, $menuItemTypes) {
		$title = $item->getLocalizedTitle();
		if ($title) return $title;
		$key = $item->getTitleLocaleKey();
		if ($key && $key !== '{$loggedInUsername}') {
			$translated = __($key);
			if ($translated && $translated !== $key) return $translated;
		}
		$type = $item->getType();
		if ($type && isset($menuItemTypes[$type]['title'])) {
			return $menuItemTypes[$type]['title'];
		}
		return $type ?: __('common.untitled');
	}
}
