<table id='sorttable' cellspacing='1' class='table table-striped table-hover table-sm tablesorter'>
  <thead class='thead-default'>
    <tr class='fntsz14'>
			<th>Edit Term</th>
			<th>Glossary Term</th>
      <th>Glossary Page</th>
    </tr>
  </thead>
  <tbody class="view_list">
    {foreach from=$glossaryList item=myItem}
    <tr>
      <td>
        <a href='#' onclick='return doHelper("ViewWord{$myItem.GlossaryID}","Glossary","outer_content",1,"",0);'><i class="fa fa-pencil-square-o"></i> Edit</a>
        <form id='ViewWord{$myItem.GlossaryID}' name='ViewWord{$myItem.GlossaryID}'>
        <input type='hidden' id='Action' name='Action' value='view' />
        <input type='hidden' id='GlossaryID' name='GlossaryID' value='{$myItem.GlossaryID}' />
        </form>
      </td>
      <td class='fntsz13 fntwgt6'>{$myItem.GlossaryWord}</td>
      <td>
        <a href='/Glossary/{$myItem.GlossaryWord|replace:' ':'-'}/' title="View {$myItem.GlossaryWord} Page (front-end)" target='_blank'>Webpage <i class="fa fa-external-link"></i></a>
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