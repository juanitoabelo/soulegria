<table id='sorttable' cellspacing='1' class='table table-striped table-hover table-sm tablesorter'>
  <thead class='thead-default'>
    <tr class='fntsz14'>
      <th>Edit Article</th>
			<th>
				Article Title
				{*
				<i id="indicator" class="fa fa-info-circle clr-info" data-title="The trailing (number) after the title indicates the number of sections (or categories) the article is listed in." data-opacity="1" data-backcolor="#31b0d5" data-textcolor="#fff" data-padding="12" data-width="330" data-trigger="click" style="position:relative;bottom:3px;padding:4px;font-size:16px;cursor:pointer"></i>
				<script type="text/javascript">$("#indicator").LiteTooltip();</script>
				*}
			</th>
			<th>View Page</th>
			<th>Published</th>
			<th>Author</th>
			<th>Image?</th>
			<th>ID#</th>
			{*
      {if $permissions.deletelisting eq 1}
			<th>Delete Article</th>
			{/if}
			*}
		</tr>
	</thead>
  
	<tbody class="view_list">
		{foreach from=$articleList item=myArticle}
		<tr>
      <!-- edit -->
      <td>
				{*{if $myArticle.IsRejected eq 0}*}
				<form id='ViewArticle{$myArticle.SearchArticleID}' name='ViewArticle{$myArticle.SearchArticleID}' >
					<input type='hidden' id='Action' name='Action' value='view' />
					<input type='hidden' id='IsAdmin' name='IsAdmin' value='1' />
					<input type='hidden' name='ArticleID' value='{$myArticle.SearchArticleID}' />
					<a title="{$myArticle.Canon|escape:'html'}" onclick='return doHelper("ViewArticle{$myArticle.SearchArticleID}","SearchArticle","outer_content",1,"",0);' href='#'><i class="fa fa-pencil-square-o"></i> Edit</a>
				</form>
				{*{/if}*}
      </td>
      <!-- title -->
			<td class='fntsz12 fntwgt6'>
        {$myArticle.ArticleTitle|truncate:50:'..':true}
				{*<span class="clr-primary"> ({$feedListingCount})</span>*}
      </td>
      <!-- view page -->
      <td>
				<a href='/FeedItem/{$myArticle.DomainKey}/' title="View {$myArticle.ArticleTitle|truncate:50:'..':true} (front-end)" target='_blank'>View page <i class="fa fa-external-link"></i></a>
			</td>
      <!-- published -->
			<td>{$myArticle.PostDate|date_format:'%b %e, %Y'}</td>
      <!-- author -->
			<td>
				{foreach from=$userList item=myUser}
				{if $myUser.UserID eq $myArticle.UserID}
				<a href='{$myUser.AuthorURL}' title="View {$myUser.FirstName}'s Author Profile (front-end)" target='_blank'>{$myUser.FirstName} {$myUser.LastName}</a>
				{/if}
				{/foreach}
			</td>
      <!-- image -->
			<td>
        {if $myArticle.FeedImage neq ''}
        <a href="{$myArticle.FeedImage}" title="View Featured Image" target="_blank">
        <img class="article_img" src="{$myArticle.FeedImage}" title="Has a Featured Image!" /></a>
        {else}
        <a href="#" onclick='return doHelper("ViewArticle{$myArticle.SearchArticleID}","SearchArticle","outer_content",1,"",0);' title="Create Featured Image">
        <span class="no_article_img">has no<br />image</span></a>
        {/if}
      </td>
      <!-- ID# -->
			<td>{$myArticle.SearchArticleID}</td>
			{*
      {if $permissions.deletelisting eq 1}
			<td>
        {if $myArticle.IsApproved eq 0}
				<form class="form form-inline" id='DeleteForm{$myArticle.SearchArticleID}' name='DeleteForm{$myArticle.SearchArticleID}' onsubmit='return doHelper("DeleteForm{$myArticle.SearchArticleID}","searcharticle","outer_content",1,"",0);' class='form-inline'>
					<input type='hidden' name='SearchArticleID' value='{$myArticle.SearchArticleID}' />
					{if $myArticle.IsApproved eq 1}
					<input type='password' name='DelPass' class='form-control form-inline delForm mgb0' placeholder='password' value='' />
					{else}
					<input type='hidden' name='DelPass' value='DELETEARTICLE' />
					{/if}
					<input type='hidden' name='Action' value='delete' />
					<input type='submit' class='btn btn-danger btn-xs' value='Delete' />
				</form>
        {/if}
			</td>
			{/if}
			*}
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
<div id='addarticle'></div>