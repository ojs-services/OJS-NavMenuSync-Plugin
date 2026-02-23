<script>
	$(function() {ldelim}
		$('#navMenuSyncForm').on('submit', function(e) {ldelim}
			e.preventDefault();
			var sourceId = $('#sourceJournalId').val();
			if (!sourceId) {ldelim}
				alert('{translate key="plugins.generic.navMenuSync.error.noSource"}');
				return;
			{rdelim}

			if (!confirm('{translate key="plugins.generic.navMenuSync.confirmSync"}')) {ldelim}
				return;
			{rdelim}

			var clearExisting = $('#clearExisting').is(':checked') ? 1 : 0;
			var copyMode = $('input[name="copyMode"]:checked').val();
			$.ajax({ldelim}
				url: '{$manageUrl|escape:"javascript"}',
				type: 'POST',
				data: {ldelim}
					verb: 'sync',
					sourceJournalId: sourceId,
					clearExisting: clearExisting,
					copyMode: copyMode
				{rdelim},
				success: function(response) {ldelim}
					var jsonData = typeof response === 'string' ? JSON.parse(response) : response;
					$('#navMenuSyncResults').html(jsonData.content);
				{rdelim},
				error: function() {ldelim}
					alert('{translate key="plugins.generic.navMenuSync.error.generic"}');
				{rdelim}
			{rdelim});
		{rdelim});

		$('#previewBtn').on('click', function(e) {ldelim}
			e.preventDefault();
			var sourceId = $('#sourceJournalId').val();
			if (!sourceId) {ldelim}
				alert('{translate key="plugins.generic.navMenuSync.error.noSource"}');
				return;
			{rdelim}

			var copyMode = $('input[name="copyMode"]:checked').val();
			$.ajax({ldelim}
				url: '{$manageUrl|escape:"javascript"}',
				type: 'POST',
				data: {ldelim}
					verb: 'preview',
					sourceJournalId: sourceId,
					copyMode: copyMode
				{rdelim},
				success: function(response) {ldelim}
					var jsonData = typeof response === 'string' ? JSON.parse(response) : response;
					$('#navMenuSyncPreview').html(jsonData.content);
				{rdelim},
				error: function() {ldelim}
					alert('{translate key="plugins.generic.navMenuSync.error.generic"}');
				{rdelim}
			{rdelim});
		{rdelim});
	{rdelim});
</script>

<div id="navMenuSyncFormContainer">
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
			<label>
				<input type="checkbox" id="clearExisting" name="clearExisting" value="1" />
				{translate key="plugins.generic.navMenuSync.clearExisting"}
			</label>
			<br />
			<small style="color:#666;">{translate key="plugins.generic.navMenuSync.clearExistingHelp"}</small>
		</div>

		<div class="section" style="margin-top: 12px;">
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

		<div class="section" style="margin-top: 15px;">
			<button type="button" id="previewBtn" class="pkp_button">
				{translate key="plugins.generic.navMenuSync.preview"}
			</button>
			<button type="submit" class="pkp_button pkp_button_primary" style="margin-left:5px;">
				{translate key="plugins.generic.navMenuSync.synchronize"}
			</button>
		</div>
	</form>

	<div id="navMenuSyncPreview" style="margin-top: 15px;"></div>
	<div id="navMenuSyncResults" style="margin-top: 15px;"></div>
</div>
