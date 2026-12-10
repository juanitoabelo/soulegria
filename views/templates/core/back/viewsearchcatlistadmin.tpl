<table id='sorttable' cellspacing='1' class='table table-striped table-hover table-sm tablesorter'>
  <thead class='thead-default'>
    <tr class='fntsz14'>
			<th>Edit GeoCat</th>
			<th>GeoCat Title</th>
			<th>View Page</th>
			<th>Parent Img?</th>
			<th>State Img?</th>
			<th>City Img?</th>
			<th>ID#</th>
    </tr>
  </thead>
  <tbody class="view_list">
    {foreach from=$catList item=myCat}
    <tr>
      <!-- edit -->
      <td>
        <a href='#' onclick='return doHelper("ViewCat{$myCat.SearchCategoryID}","SearchCategory","outer_content",1,"",0);'>
        <i class="fa fa-pencil-square-o"></i> Edit</a>
        <form id='ViewCat{$myCat.SearchCategoryID}' name='ViewCat{$myCat.SearchCategoryID}'>
          <input type='hidden' id='Action' name='Action' value='view' />
          <input type='hidden' id='CatID' name='CatID' value='{$myCat.SearchCategoryID}' />
        </form>
      </td>
      <!-- title -->
      <td class='fntsz13 fntwgt6'>
        {$myCat.CategoryName|truncate:50:'..':true}
      </td>
      <!-- view page -->
      <td>
				<a href="/g/{$myCat.DomainKey}/" title="View {$myCat.CategoryName|truncate:50:'..':true} Page (front-end)" target="_blank">View page <i class="fa fa-external-link"></i></a>
			</td>
      <!-- image parent -->
			<td>
        {if $myCat.FeedImageParent neq ''}
        <a href="{$myCat.FeedImageParent}" title="View Featured Image" target="_blank">
        <img class="article_img" src="{$myCat.FeedImageParent}" title="Has a Featured Image!" /></a>
        {else}
        <a href="#" onclick='return doHelper("ViewCat{$myCat.SearchCategoryID}","SearchCategory","outer_content",1,"",0);' title="Create Featured Image"><span class="no_article_img">has no<br />image</span></a>
        {/if}
      </td>
      <!-- image state -->
			<td>
        {if $myCat.FeedImageState neq ''}
        <a href="{$myCat.FeedImageState}" title="View Featured Image" target="_blank">
        <img class="article_img" src="{$myCat.FeedImageState}" title="Has a Featured Image!" /></a>
        {else}
        <a href="#" onclick='return doHelper("ViewCat{$myCat.SearchCategoryID}","SearchCategory","outer_content",1,"",0);' title="Create Featured Image"><span class="no_article_img">has no<br />image</span></a>
        {/if}
      </td>
      <!-- image city -->
			<td>
        {if $myCat.FeedImageCity neq ''}
        <a href="{$myCat.FeedImageCity}" title="View Featured Image" target="_blank">
        <img class="article_img" src="{$myCat.FeedImageCity}" title="Has a Featured Image!" /></a>
        {else}
        <a href="#" onclick='return doHelper("ViewCat{$myCat.SearchCategoryID}","SearchCategory","outer_content",1,"",0);' title="Create Featured Image"><span class="no_article_img">has no<br />image</span></a>
        {/if}
      </td>
      <!-- ID# -->
			<td>{$myCat.SearchCategoryID}</td>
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