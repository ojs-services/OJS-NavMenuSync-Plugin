<div class="navMenuSyncResults" style="border:1px solid #5cb85c; padding:15px; border-radius:4px; background:#dff0d8; color:#3c763d;">
	<h4>{translate key="plugins.generic.navMenuSync.syncComplete"}</h4>
	<p>{translate key="plugins.generic.navMenuSync.syncSummary" sourceJournal=$sourceJournalName targetJournal=$targetJournalName}</p>

	<table style="width:100%; border-collapse:collapse; margin-top:10px;">
		<tr>
			<td style="padding:5px; border-bottom:1px solid #c3e6cb;">
				{translate key="plugins.generic.navMenuSync.result.menusCreated"}
			</td>
			<td style="padding:5px; border-bottom:1px solid #c3e6cb; text-align:right;">
				<strong>{$results.menusCreated}</strong>
			</td>
		</tr>
		<tr>
			<td style="padding:5px; border-bottom:1px solid #c3e6cb;">
				{translate key="plugins.generic.navMenuSync.result.itemsCopied"}
			</td>
			<td style="padding:5px; border-bottom:1px solid #c3e6cb; text-align:right;">
				<strong>{$results.itemsCopied}</strong>
			</td>
		</tr>
		<tr>
			<td style="padding:5px; border-bottom:1px solid #c3e6cb;">
				{translate key="plugins.generic.navMenuSync.result.assignmentsCopied"}
			</td>
			<td style="padding:5px; border-bottom:1px solid #c3e6cb; text-align:right;">
				<strong>{$results.assignmentsCopied}</strong>
			</td>
		</tr>
		{if $results.unassignedItemsCopied > 0}
		<tr>
			<td style="padding:5px; border-bottom:1px solid #c3e6cb;">
				{translate key="plugins.generic.navMenuSync.result.unassignedItemsCopied"}
			</td>
			<td style="padding:5px; border-bottom:1px solid #c3e6cb; text-align:right;">
				<strong>{$results.unassignedItemsCopied}</strong>
			</td>
		</tr>
		{/if}
		{if $results.menusCleared > 0}
		<tr>
			<td style="padding:5px; border-bottom:1px solid #c3e6cb;">
				{translate key="plugins.generic.navMenuSync.result.menusCleared"}
			</td>
			<td style="padding:5px; border-bottom:1px solid #c3e6cb; text-align:right;">
				<strong>{$results.menusCleared}</strong>
			</td>
		</tr>
		{/if}
	</table>

	<p style="margin-top:10px; font-size:0.9em;">
		{translate key="plugins.generic.navMenuSync.refreshNote"}
	</p>
</div>
