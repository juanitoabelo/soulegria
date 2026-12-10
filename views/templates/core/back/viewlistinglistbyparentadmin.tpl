<table id='sorttable' cellspacing='1' class='table table-striped table-hover table-sm tablesorter'>
  <thead class='thead-default'>

    <tr class='fntsz14'>
      {if $listingDetails.IsLandingPage == 1}
			<th>Edit Company</th>
			<th>Company Listing Title</th>
      <th>Company Landing Page</th>
      {else}
			<th>Edit Widget</th>
			<th>Widget Title</th>
      <th>Widget URL</th>
      <th>Widget ID</th>
      <th>Featured Img?</th>
      {/if}
    </tr>
  </thead>

  <tbody class="view_list">
    {foreach from=$listingList item=myListing}
    <tr>
      <td>
        <a href='#' onclick='return doHelper("ViewListing{$myListing.SearchListingID}","SearchListing","outer_content",1,"",0);'><i class="fa fa-pencil-square-o"></i> Edit</a>
        <form id='ViewListing{$myListing.SearchListingID}' name='ViewListing{$myListing.SearchListingID}'>
        <input type='hidden' id='Action' name='Action' value='view' />
        <input type='hidden' id='SearchListingID' name='SearchListingID' value='{$myListing.SearchListingID}' />
        </form>
      </td>
      <td class='fntsz13 fntwgt6'>
				{$myListing.ListingTitle}{if ($myListing.SubTitle != '') and $myListing.IsLandingPage != 1} {$myListing.SubTitle}{/if}
			</td>
      <td>
        {if $myListing.IsLandingPage == 1}
        <a href='{$myListing.ListingURL}' title="View {$myListing.ListingTitle|truncate:50}.. Landing Page" target='_blank'>Webpage <i class="fa fa-external-link"></i></a>
        {else}
        <a href='{$myListing.ListingURL}' title="View {$myListing.ListingTitle|truncate:50}.. Page" target='_blank'>{$myListing.ListingURL|regex_replace:'/\w+:\/\//':''} <i class="fa fa-external-link"></i></a>
        {/if}
      </td>
      <td>{$myListing.SearchListingID}</td>
      <td>{if $myListing.FeedImage neq ''}<span class="clr-success">YES</span>{else}<span class="clr-danger">NO</span>{/if}</td>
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