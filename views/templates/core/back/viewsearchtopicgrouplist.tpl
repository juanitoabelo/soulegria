<table id='sorttable' cellspacing='1' class='table table-striped table-hover table-sm tablesorter'>
  <thead class='thead-default'>
    <tr class='fntsz14'>
			<th>Edit Topic</th>
			<th>Topic Title</th>
			<th>View Page</th>
			<th>Author</th>
			<th>Image?</th>
			<th>ID#</th>
    </tr>
  </thead>
	<tbody class="view_list">
		{foreach from=$groupList item=myGroup}
		<tr>
      <!-- edit -->
			<td>
				<a href='#' onclick='return doHelper("ViewGroup{$myGroup.TopicGroupID}","SearchListing","outer_content",1,"",0);'><i class="fa fa-pencil-square-o"></i> Edit</a>
				<form id='ViewGroup{$myGroup.TopicGroupID}' name='ViewGroup{$myGroup.TopicGroupID}'>
					<input type='hidden' id='Action' name='Action' value='viewtopicgroup' />
					<input type='hidden' id='TopicGroupID' name='TopicGroupID' value='{$myGroup.TopicGroupID}' />
				</form>
			</td>
      <!-- title -->
			<td class='fntsz13 fntwgt6'>
        {$myGroup.GroupName}
      </td>
      <!-- view page -->
			<td>
        <a href="/SearchTopicGroup/{$myGroup.DomainKey}/" title="View {$myGroup.GroupName} Page (front-end)" target="_blank">View page <i class="fa fa-external-link"></i></a>
      </td>
      <!-- author -->
			<td>
				{foreach from=$userList item=myUser}
				{if $myUser.UserID eq $myGroup.UserID}
        <a href='{$myUser.AuthorURL}' title="View {$myUser.FirstName}'s Author Profile (front-end)" target='_blank'>{$myUser.FirstName} {$myUser.LastName}</a>
				{/if}
				{/foreach}
			</td>
      <!-- image -->
			<td>
        {if $myGroup.FeedImage neq ''}
        <a href="{$myGroup.FeedImage}" title="View Featured Image" target="_blank">
        <img class="article_img" src="{$myGroup.FeedImage}" title="Has a Featured Image!" /></a>
        {else}
        <a href="#" onclick='return doHelper("ViewGroup{$myGroup.TopicGroupID}","SearchListing","outer_content",1,"",0);' title="Create Featured Image">
        <span class="no_article_img">has no<br />image</span></a>
        {/if}
      </td>
      <!-- ID# -->
			<td>{$myGroup.TopicGroupID}</td>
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