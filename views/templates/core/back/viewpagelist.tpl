<table id='sorttable' cellspacing='1' class='table table-striped table-hover table-sm tablesorter'>
	<thead class='thead-default'>
		<tr class='fntsz14'>
      <th>Edit Page</th>
			<th>Page Title</th>
			<th>View Page</th>
			<th>Published</th>
			<th>Author</th>
			<th>Image?</th>
			<th>ID#</th>
		</tr>
	</thead>
	<tbody class="view_list">
		{foreach from=$pageList item=myPage}
		<tr>
      <!-- edit -->
			<td>
				<form id='ViewPage{$myPage.PageID}' name='ViewPage{$myPage.PageID}'>
					<input type='hidden' id='Action' name='Action' value='view' />
					<input type='hidden' name='PageID' value='{$myPage.PageID}' />
					<a onclick='return doHelper("ViewPage{$myPage.PageID}","Page","outer_content",1,"",0);' href='#'><i class="fa fa-pencil-square-o"></i> Edit</a>
				</form>
			</td>
      <!-- title -->
			<td class='fntsz13 fntwgt6'>
        {if $myPage.PageID eq 8}Home | {/if}{$myPage.PageTitle}
      </td>
      <!-- view page -->
      <td>
				<a href='{if $myPage.PageID eq 8}/{else}/f/{$myPage.DomainKey}/{/if}' title="View {$myPage.PageTitle} (front-end)" target='_blank'>View page <i class="fa fa-external-link"></i></a>
			</td>
      <!-- published -->
			<td>{$myPage.CreatedDate|date_format:'%b %e, %Y'}</td>
      <!-- author -->
			<td>
				{foreach from=$userList item=myUser}
				{if $myUser.UserID eq $myPage.CreatedBy}
				<a href='{$myUser.AuthorURL}' title="View {$myUser.FirstName}'s Author Profile (front-end)" target='_blank'>{$myUser.FirstName} {$myUser.LastName}</a>
				{/if}
				{/foreach}
			</td>
      <!-- image -->
			<td>
        {if $myPage.HeadImage neq ''}
        <a href="{$myPage.HeadImage}" title="View Featured Image" target="_blank">
        <img class="article_img" src="{$myPage.HeadImage}" title="Has a Featured Image!" /></a>
        {else}
        <a href="#" onclick='return doHelper("ViewPage{$myPage.PageID}","Page","outer_content",1,"",0);' title="Create Featured Image">
        <span class="no_article_img">has no<br />image</span></a>
        {/if}
      </td>
      <!-- ID# -->
			<td>{$myPage.PageID}</td>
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
<div id='addpage'></div>