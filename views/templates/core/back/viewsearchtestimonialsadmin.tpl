<table id='sorttable' cellspacing='1' class='table table-striped table-hover table-sm tablesorter'>
  <thead class='thead-default'>
    <tr class='fntsz14'>
			<th>Select Testimonial</th>
			<th>Testimonial Author</th>
    </tr>
  </thead>
  <tbody>
    {foreach from=$testList item=myTest}
    <tr>
      <td>
        <form id='ViewTest{$myTest.TestimonialID}' name='ViewTest{$myTest.TestimonialID}' >
        <input type='hidden' id='Action' name='Action' value='viewadmin' />
        <input type='hidden' id='IsAdmin' name='IsAdmin' value='1' />
        <input type='hidden' name='TestimonialID' value='{$myTest.TestimonialID}' />
        <a onclick='return doHelper("ViewTest{$myTest.TestimonialID}","SearchListingTestimonial","outer_content",1,"",0);' href='#'>View/Edit</a>
        </form>
      </td>
      <td>
        <a onclick='return doHelper("ViewTest{$myTest.TestimonialID}","SearchListingTestimonial","outer_content",1,"",0);' href='#'>{$myTest.TestimonialSubject}</a>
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