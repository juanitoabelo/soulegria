{strip}

  <div class='row mgb0'>
    <div class='{$Columns12}'>
      <h3 id='mn-subhd-h3'>GeoCategory Images</h3>
    </div>
  </div>

  <div class="panel">
    <form id='SearchForm' name='SearchForm' onsubmit='return doHelper("SearchForm","SEOImage","main_view",1,"",1);'>
      <input type='hidden' id='Action' name='Action' value='searchadmin' />
      <div class="panel-body">
        <div class="row">
          <div class="{$Columns12}">
            <div class="form-group">
              <label for="CategoryID" class="">From Which GeoCategory?</label>
              <select class="form-control" name='CategoryID'>
                {foreach from=$categoryList item=myCat}
                <option value='{$myCat.SearchCategoryID}'>{$myCat.CategoryName}</option>
                {/foreach}
              </select>
            </div>
          </div>
        </div>
      </div>

      <div class="panel-footer clearfix">
        <button type="submit" name="Go" class="btn btn-default form-inline pull-left">View Images</button>
      </div>
    </form>
  </div>

  <div class='row mgb0'>
    <div class='{$Columns12}'>
      <h3 id='mn-subhd-h3' class='fntsz20'>Results</h3>
    </div>
  </div>

  <div id="main_view" ></div>
{/strip}