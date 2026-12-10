  <div class='row mgb0'>
    <div class='{$Columns12}'>
      <h3 id='mn-subhd-h3'>GeoCategory Pages</h3>
    </div>
  </div>
  <div class="panel">
    <form id='SearchForm' name='SearchForm' onsubmit='return doHelper("SearchForm","SearchCategory","main_view",1,"",1);'>
      <input type='hidden' id='Action' name='Action' value='searchadmin' />
      <input type='hidden' id='Letter' name='Letter' value='' />
      <input type='hidden' name='ParentID' value='1' />
      <input type='hidden' id='MostRecent' name='MostRecent' value='' />
      <div class="panel-body">
        <div class="row"></div>
      </div>
      <div class="panel-footer pdl0 clearfix">
        <button type="submit" name="Go" class="btn disp-b mgr5 btn-default form-inline pull-left" onclick='{literal}$("#MostRecent").val("n");{/literal}'>View All GeoCategories</button>
        <button type="submit" name="Recent" class="btn disp-b btn-default form-inline pull-left" onclick='{literal}$("#MostRecent").val("y");{/literal}'>View Recent GeoCategories</button>
      </div>
    </form>
  </div>
  <div class='row mgb0'>
    <div class='{$Columns12}'>
      <h3 id='mn-subhd-h3' class='fntsz20'>Results</h3>
    </div>
  </div>
  <div id="main_view"></div>