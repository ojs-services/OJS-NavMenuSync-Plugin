<script>
	$(function() {ldelim}
		var csrfToken = '{csrf type="raw"}';
		var syncing = false;

		// Preview (mandatory first step)
		$('#previewBtn').on('click', function(e) {ldelim}
			e.preventDefault();
			var sourceId = $('#sourceJournalId').val();
			if (!sourceId) {ldelim}
				alert('{translate key="plugins.generic.navMenuSync.error.noSource"}');
				return;
			{rdelim}

			var copyMode = $('input[name="copyMode"]:checked').val() || 'activeOnly';
			var contentMode = $('input[name="contentMode"]:checked').val() || 'full';
			var clearExisting = $('#clearExisting').is(':checked') ? 1 : 0;

			$('#previewBtn').prop('disabled', true).text('{translate key="plugins.generic.navMenuSync.loading"}');
			$.ajax({ldelim}
				url: '{$manageUrl|escape:"javascript"}',
				type: 'POST',
				data: {ldelim}
					verb: 'preview',
					sourceJournalId: sourceId,
					copyMode: copyMode,
					contentMode: contentMode,
					clearExisting: clearExisting,
					csrfToken: csrfToken
				{rdelim},
				success: function(response) {ldelim}
					var jsonData = typeof response === 'string' ? JSON.parse(response) : response;
					$('#navMenuSyncPreview').html(jsonData.content);
					$('#previewBtn').prop('disabled', false).text('{translate key="plugins.generic.navMenuSync.preview"}');
				{rdelim},
				error: function() {ldelim}
					alert('{translate key="plugins.generic.navMenuSync.error.generic"}');
					$('#previewBtn').prop('disabled', false).text('{translate key="plugins.generic.navMenuSync.preview"}');
				{rdelim}
			{rdelim});
		{rdelim});

		// Sync (from preview confirmation)
		$(document).on('click', '#confirmSyncBtn', function(e) {ldelim}
			e.preventDefault();
			if (syncing) return;
			if (!$('#confirmCheckbox').is(':checked')) {ldelim}
				alert('{translate key="plugins.generic.navMenuSync.error.confirmRequired"}');
				return;
			{rdelim}

			syncing = true;
			$('#confirmSyncBtn').prop('disabled', true).text('{translate key="plugins.generic.navMenuSync.processing"}');

			var sourceId = $('#sourceJournalId').val();
			var copyMode = $('input[name="copyMode"]:checked').val() || 'activeOnly';
			var contentMode = $('input[name="contentMode"]:checked').val() || 'full';
			var clearExisting = $('#clearExisting').is(':checked') ? 1 : 0;

			$.ajax({ldelim}
				url: '{$manageUrl|escape:"javascript"}',
				type: 'POST',
				data: {ldelim}
					verb: 'sync',
					sourceJournalId: sourceId,
					clearExisting: clearExisting,
					copyMode: copyMode,
					contentMode: contentMode,
					csrfToken: csrfToken
				{rdelim},
				success: function(response) {ldelim}
					var jsonData = typeof response === 'string' ? JSON.parse(response) : response;
					$('#navMenuSyncPreview').html('');
					$('#navMenuSyncResults').html(jsonData.content);
					syncing = false;
				{rdelim},
				error: function() {ldelim}
					alert('{translate key="plugins.generic.navMenuSync.error.generic"}');
					$('#confirmSyncBtn').prop('disabled', false).text('{translate key="plugins.generic.navMenuSync.copyAndReplace"}');
					syncing = false;
				{rdelim}
			{rdelim});
		{rdelim});

		// Restore
		$(document).on('click', '#restoreBtn', function(e) {ldelim}
			e.preventDefault();
			if (!confirm('{translate key="plugins.generic.navMenuSync.restore.confirm"}')) return;

			$('#restoreBtn').prop('disabled', true);
			$.ajax({ldelim}
				url: '{$manageUrl|escape:"javascript"}',
				type: 'POST',
				data: {ldelim}
					verb: 'restore',
					csrfToken: csrfToken
				{rdelim},
				success: function(response) {ldelim}
					var jsonData = typeof response === 'string' ? JSON.parse(response) : response;
					$('#navMenuSyncResults').html(jsonData.content);
					$('#restoreBtn').prop('disabled', false);
				{rdelim},
				error: function() {ldelim}
					alert('{translate key="plugins.generic.navMenuSync.error.generic"}');
					$('#restoreBtn').prop('disabled', false);
				{rdelim}
			{rdelim});
		{rdelim});

		// Advanced toggle
		$('#advancedToggle').on('click', function(e) {ldelim}
			e.preventDefault();
			$('#advancedSection').slideToggle(200);
			var arrow = $(this).find('.arrow');
			arrow.text(arrow.text() === '▶' ? '▼' : '▶');
		{rdelim});
	{rdelim});
</script>

<div id="navMenuSyncFormContainer">

	{if $lastOperation}
		<div style="margin-bottom:15px; padding:10px; background:#e8f4fd; border:1px solid #bee5eb; border-radius:4px; font-size:0.9em;">
			<strong>{translate key="plugins.generic.navMenuSync.lastOperation"}</strong><br/>
			{$lastOperation.timestamp|escape} &mdash;
			{$lastOperation.sourceJournalName|escape} &rarr; {$lastOperation.targetJournalName|escape}
			({translate key="plugins.generic.navMenuSync.result.menusCreated"}: {$lastOperation.results.menusCreated},
			 {translate key="plugins.generic.navMenuSync.result.itemsCopied"}: {$lastOperation.results.itemsCopied})
		</div>
	{/if}

	<p>{translate key="plugins.generic.navMenuSync.syncDescription" currentJournal=$currentJournalName}</p>

	<form id="navMenuSyncForm" method="post">
		<div class="section">
			<label for="sourceJournalId"><strong>{translate key="plugins.generic.navMenuSync.sourceJournal"}</strong></label><br/>
			<select id="sourceJournalId" name="sourceJournalId" class="pkp_form_select" style="width:100%; padding:6px; margin-top:4px;">
				<option value="">{translate key="plugins.generic.navMenuSync.selectJournal"}</option>
				{foreach from=$journalOptions key=journalId item=journalName}
					<option value="{$journalId}">{$journalName|escape}</option>
				{/foreach}
			</select>
		</div>

		<div class="section" style="margin-top: 12px;">
			<label><strong>{translate key="plugins.generic.navMenuSync.contentMode"}</strong></label><br/>
			<label style="display:block; margin-top:6px;">
				<input type="radio" name="contentMode" value="full" checked="checked" />
				{translate key="plugins.generic.navMenuSync.contentModeFull"}
			</label>
			<small style="color:#666; margin-left:22px;">{translate key="plugins.generic.navMenuSync.contentModeFullHelp"}</small>
			<label style="display:block; margin-top:6px;">
				<input type="radio" name="contentMode" value="structureOnly" />
				{translate key="plugins.generic.navMenuSync.contentModeStructure"}
			</label>
			<small style="color:#666; margin-left:22px;">{translate key="plugins.generic.navMenuSync.contentModeStructureHelp"}</small>
		</div>

		<div style="margin-top:15px;">
			<a href="#" id="advancedToggle" style="color:#333; text-decoration:none; font-weight:bold;">
				<span class="arrow">&#9654;</span> {translate key="plugins.generic.navMenuSync.advanced"}
			</a>
		</div>

		<div id="advancedSection" style="display:none; margin-top:10px; padding:12px; background:#fafafa; border:1px solid #eee; border-radius:4px;">
			<div class="section">
				<label>
					<input type="checkbox" id="clearExisting" name="clearExisting" value="1" />
					{translate key="plugins.generic.navMenuSync.clearExisting"}
				</label>
				<br />
				<small style="color:#c00; margin-left:22px; font-weight:bold;">{translate key="plugins.generic.navMenuSync.clearExistingWarning"}</small>
			</div>

			<div class="section" style="margin-top: 10px;">
				<label><strong>{translate key="plugins.generic.navMenuSync.copyMode"}</strong></label><br/>
				<label style="display:block; margin-top:6px;">
					<input type="radio" name="copyMode" value="activeOnly" checked="checked" />
					{translate key="plugins.generic.navMenuSync.copyModeActive"}
				</label>
				<small style="color:#666; margin-left:22px;">{translate key="plugins.generic.navMenuSync.copyModeActiveHelp"}</small>
				<label style="display:block; margin-top:6px;">
					<input type="radio" name="copyMode" value="all" />
					{translate key="plugins.generic.navMenuSync.copyModeAll"}
				</label>
				<small style="color:#666; margin-left:22px;">{translate key="plugins.generic.navMenuSync.copyModeAllHelp"}</small>
			</div>

			{if $backupMeta}
				<div class="section" style="margin-top:12px; padding:10px; background:#fff8e1; border:1px solid #ffe082; border-radius:3px;">
					<strong>{translate key="plugins.generic.navMenuSync.restore"}</strong><br/>
					<small>
						{translate key="plugins.generic.navMenuSync.restore.info"
							timestamp=$backupMeta.timestamp
							menuCount=$backupMeta.menuCount
							itemCount=$backupMeta.itemCount}
					</small><br/>
					<button type="button" id="restoreBtn" class="pkp_button" style="margin-top:6px;">
						{translate key="plugins.generic.navMenuSync.restore.button"}
					</button>
				</div>
			{/if}
		</div>

		<div class="section" style="margin-top: 15px;">
			<button type="button" id="previewBtn" class="pkp_button pkp_button_primary">
				{translate key="plugins.generic.navMenuSync.preview"}
			</button>
		</div>
	</form>

	<div id="navMenuSyncPreview" style="margin-top: 15px;"></div>
	<div id="navMenuSyncResults" style="margin-top: 15px;"></div>
</div>
