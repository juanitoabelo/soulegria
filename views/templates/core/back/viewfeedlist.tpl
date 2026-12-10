<table id='sorttable' cellspacing='1' class='table table-striped table-hover table-sm tablesorter'>
  <thead class='thead-default'>
    <tr class='fntsz14'>
      <th>Edit Section</th>
      <th>Section Title</th>
      <th>View Page</th>
      <th>ID#</th>
      <th>Status</th>
    </tr>
  </thead>
	<tbody class="view_list">
		{foreach from=$feedList item=myFeed name=count}
		{if $myFeed.FeedID neq 3}
		<tr>
      <!-- edit -->
			<td>
				<form id='ViewFeed{$myFeed.FeedID}' name='ViewFeed{$myFeed.FeedID}' >
					<input type='hidden' id='Action' name='Action' value='view' />
					<input type='hidden' name='FeedID' value='{$myFeed.FeedID}' />
					<a onclick='return doHelper("ViewFeed{$myFeed.FeedID}","Feed","outer_content",1,"",0);' href='#'><i class="fa fa-pencil-square-o"></i> Edit</a>
				</form>
			</td>
      <!-- title -->
			<td class='fntsz13 fntwgt6'>{$myFeed.FeedName}</td>
      <!-- view page -->
			<td>
				<a href='/Feed/{$myFeed.DomainKey}/' title="View {$myFeed.FeedName} Page (front-end)" target='_blank'>View page <i class="fa fa-external-link"></i></a>
			</td>
      <!-- ID# -->
			<td>{$myFeed.FeedID}</td>
      <!-- status -->
			<td>{$myFeed.FeedStatus}</td>
		</tr>
		{/if}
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
<div id='addfeed'></div>