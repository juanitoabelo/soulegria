{strip}

	<table id='sorttable' cellspacing='1' class='table table-hover table-sm tablesorter'>
	
		<thead class='thead-default'>
			<tr class='fntsz14'>
				<th>Edit Item</th>
				<th>Item Text</th>
				<th>Item Link/URL</th>
				<th>Item Type</th>
				<th>Item ID</th>
			</tr>
		</thead>
		
		<tbody class="view_list">
			{foreach from=$menuList item=myItem}
			<tr{if $myItem.ParentID eq 0} style="background-color:#f2f2f2"{/if}>
				<!-- edit -->
				<td>
					<a href='#' onclick='return doHelper("ViewMenu{$myItem.MenuBuilderID}","menubuilder","outer_content",1,"",0);'><i class="fa fa-pencil-square-o"></i> Edit</a>
					<form id='ViewMenu{$myItem.MenuBuilderID}' name='ViewMenu{$myItem.MenuBuilderID}'>
						<input type='hidden' id='Action' name='Action' value='view' />
						<input type='hidden' id='MenuBuilderID' name='MenuBuilderID' value='{$myItem.MenuBuilderID}' />
					</form>
				</td>
				<!-- text -->
				<td class='fntsz13 fntwgt6'>{$myItem.DisplayText}</td>
				<!-- link -->
				<td>
					{if ($myItem.Link|substring:0:10 eq 'javascript') or $myItem.Link|substring:0:1 eq '#'}
					{$myItem.Link}
					{else}
					<a href="{$myItem.Link}" title="View page" target="_blank">{$myItem.Link}</a>
					{/if}
				</td>
				<!-- type -->
				<td>
					{$myItem.MenuType}
					{if $myItem.MenuType eq 'FEED'}<span style="font-size:88%"><i> (id: {$myItem.FeedID})</i></span>{/if}
				</td>
				<!-- parent ID -->
				<td>
					{if $myItem.ParentID eq 0}<span class="fntwgt6">{$myItem.MenuBuilderID}</span>
					{else}<span style="font-size:88%"><i>nested ({$myItem.ParentID})</i></span>
					{/if}
				</td>

			</tr>
			{/foreach}
		</tbody>
		
	</table>
	
	<div id='pager' class='pager'>
		<form class='form-inline'>
			<img src='{$THEFULLURL}img/pager/first.png' class='first' />
			<img src='{$THEFULLURL}img/pager/prev.png' class='prev' />
			<input type='text' class='pagedisplay form-control wdt100' />
			<img src='{$THEFULLURL}img/pager/next.png' class='next' />
			<img src='{$THEFULLURL}img/pager/last.png' class='last' />
			<select class='pagesize form-control wdt100'>
				<option selected='selected'  value='10'>10</option>
				<option value='20'>20</option>
				<option value='30'>30</option>
				<option  value='40'>40</option>
			</select>
		</form>
	</div>
{/strip}