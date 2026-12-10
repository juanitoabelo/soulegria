<table id='sorttable' cellspacing='1' class='table table-striped table-hover table-sm tablesorter'>
  <span class="region_count">(Total of <span class="fntwgt6">{$regionList|count}</span> Regions)</span>
  <thead class='thead-default'>
    <tr class='fntsz14'>
			<th>Edit Region</th>
			<th>Region State</th>
      <th>Region City</th>
      <th>Box 1 Content?</th>
      <th>Box 2 Content?</th>
    </tr>
  </thead>
  <tbody class="view_list">
    {foreach from=$regionList item=myRegion}
    <tr>
      <td>
        <a href='#' onclick='return doHelper("ViewRegion{$myRegion.RegionID}","Region","outer_content",1,"",0);'><i class="fa fa-pencil-square-o"></i> Edit</a>
        <form id='ViewRegion{$myRegion.RegionID}' name='ViewRegion{$myRegion.RegionID}'>
        <input type='hidden' id='Action' name='Action' value='view' />
        <input type='hidden' id='RegionID' name='RegionID' value='{$myRegion.RegionID}' />
        </form>
      </td>
      <td class='fntsz13 fntwgt6'>{$myRegion.RegionState}</td>
      <td>{$myRegion.RegionCity}</td>
      <td>
        {if $myRegion.Custom1 != ''}
        <i class="fa fa-check-square-o"></i>
        {else}
        <i class="fa fa-window-close-o"></i>
        {/if}
      </td>
      <td>
        {if $myRegion.Custom2 != ''}
        <i class="fa fa-check-square-o"></i>
        {else}
        <i class="fa fa-window-close-o"></i>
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