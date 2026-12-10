<table id='sorttable' cellspacing='1' class='table table-striped table-hover table-sm tablesorter'>
  <thead class='thead-default'>
    <tr class='fntsz14'>
			<th>Edit Page</th>
			<th>SubTopic Title</th>
			<th>View Page</th>
			<th>Author</th>
			<th>Image?</th>
			<th>ID#</th>
    </tr>
  </thead>
	
	<tbody class="view_list">
		{foreach from=$topicList item=myTopic}
		<tr>
      <!-- edit -->
			<td>
				<a href='#' onclick='return doHelper("ViewTopic{$myTopic.SearchTopicID}","SearchListing","outer_content",1,"",0);'><i class="fa fa-pencil-square-o"></i> Edit</a>
				<form id='ViewTopic{$myTopic.SearchTopicID}' name='ViewTopic{$myTopic.SearchTopicID}'>
					<input type='hidden' id='Action' name='Action' value='viewtopic' />
					<input type='hidden' id='SearchTopicID' name='SearchTopicID' value='{$myTopic.SearchTopicID}' />
				</form>
			</td>
      <!-- title -->
			<td class='fntsz13 fntwgt6'>
        {$myTopic.TopicName|truncate:50:'..':true}
      </td>
      <!-- view page -->
      <td>
				<a href="/SearchResult/q/{$myTopic.TopicName|replace:' ':'-'}/" title="View {$myTopic.TopicName|truncate:50:'..':true} Page (front-end)" target="_blank">View page <i class="fa fa-external-link"></i></a>
			</td>
      <!-- author -->
			<td>
				{foreach from=$userList item=myUser}
				{if $myUser.UserID eq $myTopic.UserID}
        <a href='{$myUser.AuthorURL}' title="View {$myUser.FirstName}'s Author Profile (front-end)" target='_blank'>{$myUser.FirstName} {$myUser.LastName}</a>
				{/if}
				{/foreach}
			</td>
      <!-- image -->
			<td>
        {if $myTopic.FeedImage neq ''}
        <a href="{$myTopic.FeedImage}" title="View Featured Image" target="_blank">
        <img class="article_img" src="{$myTopic.FeedImage}" title="Has a Featured Image!" /></a>
        {else}
        <a href="#" onclick='return doHelper("ViewTopic{$myTopic.SearchTopicID}","SearchListing","outer_content",1,"",0);' title="Create Featured Image">
        <span class="no_article_img">has no<br />image</span></a>
        {/if}
      </td>
      <!-- ID# -->
			<td>{$myTopic.SearchTopicID}</td>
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