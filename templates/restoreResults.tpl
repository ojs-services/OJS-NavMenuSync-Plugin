<div class="navMenuSyncResults" style="border:1px solid #0d6efd; padding:15px; border-radius:4px; background:#cfe2ff; color:#084298;">
	<h4>{translate key="plugins.generic.navMenuSync.restore.complete"}</h4>
	<p>{translate key="plugins.generic.navMenuSync.restore.summary" targetJournal=$targetJournalName backupTimestamp=$restoreResults.backupTimestamp}</p>

	<table style="width:100%; border-collapse:collapse; margin-top:10px;">
		<tr>
			<td style="padding:5px; border-bottom:1px solid #9ec5fe;">
				{translate key="plugins.generic.navMenuSync.restore.menusRestored"}
			</td>
			<td style="padding:5px; border-bottom:1px solid #9ec5fe; text-align:right;">
				<strong>{$restoreResults.menusRestored}</strong>
			</td>
		</tr>
		<tr>
			<td style="padding:5px; border-bottom:1px solid #9ec5fe;">
				{translate key="plugins.generic.navMenuSync.restore.itemsRestored"}
			</td>
			<td style="padding:5px; border-bottom:1px solid #9ec5fe; text-align:right;">
				<strong>{$restoreResults.itemsRestored}</strong>
			</td>
		</tr>
		<tr>
			<td style="padding:5px; border-bottom:1px solid #9ec5fe;">
				{translate key="plugins.generic.navMenuSync.restore.assignmentsRestored"}
			</td>
			<td style="padding:5px; border-bottom:1px solid #9ec5fe; text-align:right;">
				<strong>{$restoreResults.assignmentsRestored}</strong>
			</td>
		</tr>
	</table>

	<p style="margin-top:10px; font-size:0.9em;">
		{translate key="plugins.generic.navMenuSync.refreshNote"}
	</p>
</div>
