  <div class='row mgb0'>
    <div class='{$Columns12}'>
      <h3 id='mn-subhd-h3'>Glossarys</h3>
    </div>
  </div>
  <div class="panel " style="">
    <form id='SearchForm' name='SearchForm' onsubmit='return doHelper("SearchForm","Glossary","main_view",1,"",1);'>
      <input type='hidden' id='Action' name='Action' value='searchadmin' />
      <input type='hidden' id='Letter' name='Letter' value='' />
      <input type='hidden' name='ParentID' value='1' />
      <div class="panel-body">
        <div class="row"></div>
      </div>
      <div class="panel-footer clearfix">
        <button type="submit" name="Go" class="btn btn-default form-inline pull-left">View Glossary Terms</button>
      </div>
    </form>
  </div>
  <div class='row mgb0'>
    <div class='{$Columns12}'>
      <h3 id='mn-subhd-h3' class='fntsz20'>Results</h3>
    </div>
  </div>
  <div id="main_view" ></div>