<div class="navMenuSyncPreview" style="border:1px solid #ddd; padding:15px; border-radius:4px; background:#f9f9f9;">

	{* --- Target info --- *}
	<div style="margin-bottom:12px; padding:10px; background:#e8f4fd; border:1px solid #bee5eb; border-radius:3px;">
		<strong>{translate key="plugins.generic.navMenuSync.preview.targetInfo"}</strong><br/>
		{translate key="plugins.generic.navMenuSync.preview.targetCounts" targetJournal=$targetJournalName menuCount=$targetMenuCount itemCount=$targetItemCount}

		{if $clearExisting}
			<div style="margin-top:8px; padding:8px; background:#f8d7da; border:1px solid #f5c6cb; border-radius:3px; color:#721c24;">
				<strong>&#9888; {translate key="plugins.generic.navMenuSync.preview.clearWarning"}</strong>
			</div>
		{else}
			{if !empty($sourceAreas)}
				<div style="margin-top:8px; padding:8px; background:#fff3cd; border:1px solid #ffc107; border-radius:3px; color:#856404;">
					&#9888; {translate key="plugins.generic.navMenuSync.preview.overwriteWarning"}
					{foreach from=$sourceAreas item=area name=areas}
						<strong>{$area|escape}</strong>{if !$smarty.foreach.areas.last}, {/if}
					{/foreach}
				</div>
			{/if}
		{/if}
	</div>

	{* --- Source menus --- *}
	<h4>{translate key="plugins.generic.navMenuSync.previewTitle" sourceJournal=$sourceJournalName}</h4>

	{if $contentMode == 'structureOnly'}
		<p style="color:#856404; font-style:italic; font-size:0.9em;">
			&#9432; {translate key="plugins.generic.navMenuSync.preview.structureOnlyNote"}
		</p>
	{/if}

	{if empty($menuData)}
		<p><em>{translate key="plugins.generic.navMenuSync.noMenusFound"}</em></p>
	{else}
		{foreach from=$menuData item=menu}
			<div style="margin-bottom:15px; padding:10px; background:#fff; border:1px solid #eee; border-radius:3px;">
				<strong>{$menu.title|escape}</strong>
				{if $menu.area}
					<span style="color:#666; font-size:0.85em;">({translate key="plugins.generic.navMenuSync.area"}: {$menu.area|escape})</span>
				{/if}

				{if !empty($menu.items)}
					<ul style="margin:8px 0 0 0; padding-left:20px;">
						{foreach from=$menu.items item=item}
							<li style="margin-bottom:4px;">
								{$item.title|escape}
								{if $item.type == 'NMI_TYPE_CUSTOM' || $item.type == 'NMI_TYPE_REMOTE_URL'}
									<span style="color:#999; font-size:0.8em;">[{$item.type|escape}]</span>
								{/if}
								{if !empty($item.children)}
									<ul style="margin:4px 0 0 0; padding-left:18px;">
										{foreach from=$item.children item=child}
											<li style="margin-bottom:2px;">
												{$child.title|escape}
												{if $child.type == 'NMI_TYPE_CUSTOM' || $child.type == 'NMI_TYPE_REMOTE_URL'}
													<span style="color:#999; font-size:0.8em;">[{$child.type|escape}]</span>
												{/if}
											</li>
										{/foreach}
									</ul>
								{/if}
							</li>
						{/foreach}
					</ul>
				{else}
					<p style="margin:5px 0 0 0; color:#999;"><em>{translate key="plugins.generic.navMenuSync.noItems"}</em></p>
				{/if}
			</div>
		{/foreach}
	{/if}

	{if $copyMode == 'all' && !empty($unassignedItems)}
		<div style="margin-top:15px; padding:10px; background:#fff8e1; border:1px solid #ffe082; border-radius:3px;">
			<strong>{translate key="plugins.generic.navMenuSync.unassignedItems"}</strong>
			<span style="color:#666; font-size:0.85em;">({$unassignedItems|@count} {translate key="plugins.generic.navMenuSync.items"})</span>
			<ul style="margin:8px 0 0 0; padding-left:20px;">
				{foreach from=$unassignedItems item=uItem}
					<li style="margin-bottom:4px;">
						{$uItem.title|escape}
						{if $uItem.type == 'NMI_TYPE_CUSTOM' || $uItem.type == 'NMI_TYPE_REMOTE_URL'}
							<span style="color:#999; font-size:0.8em;">[{$uItem.type|escape}]</span>
						{/if}
					</li>
				{/foreach}
			</ul>
		</div>
	{/if}

	{if $copyMode == 'all' && empty($unassignedItems)}
		<p style="margin-top:10px; color:#999; font-style:italic;">
			{translate key="plugins.generic.navMenuSync.noUnassignedItems"}
		</p>
	{/if}

	{* --- Confirmation --- *}
	{if !empty($menuData)}
		<div style="margin-top:15px; padding:12px; background:#fff; border:2px solid #0d6efd; border-radius:4px;">
			<label style="display:block; cursor:pointer;">
				<input type="checkbox" id="confirmCheckbox" />
				<strong>{translate key="plugins.generic.navMenuSync.confirm.checkbox"}</strong>
			</label>
			<div style="margin-top:10px;">
				<button type="button" id="confirmSyncBtn" class="pkp_button pkp_button_primary">
					{translate key="plugins.generic.navMenuSync.copyAndReplace"}
				</button>
			</div>
		</div>
	{/if}
</div>
