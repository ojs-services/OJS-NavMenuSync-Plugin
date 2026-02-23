<div class="navMenuSyncPreview" style="border:1px solid #ddd; padding:15px; border-radius:4px; background:#f9f9f9;">
	<h4>{translate key="plugins.generic.navMenuSync.previewTitle" sourceJournal=$sourceJournalName}</h4>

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
								<span style="color:#999; font-size:0.8em;">[{$item.type|escape}]</span>
								{if !empty($item.children)}
									<ul style="margin:4px 0 0 0; padding-left:18px;">
										{foreach from=$item.children item=child}
											<li style="margin-bottom:2px;">
												{$child.title|escape}
												<span style="color:#999; font-size:0.8em;">[{$child.type|escape}]</span>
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
						<span style="color:#999; font-size:0.8em;">[{$uItem.type|escape}]</span>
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
</div>
