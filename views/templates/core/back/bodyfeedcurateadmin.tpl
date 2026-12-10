{include file="/core/back/backheader.tpl"}
{strip}
<form id='AddCurateForm' name='AddCurateForm'>
<input type='hidden' id='Action' name='Action' value='viewadd' />
</form>

<div id='outer_content'>
  <div class='row mgb0'>
    <div class='col-md-12'>
      <h3 id='mn-subhd-h3'>Curate RSS Feed Search</h3>
    </div>
  </div>
  
	<div class="panel">
		<form id='SearchForm' name='SearchForm' onsubmit='return doHelper("SearchForm","FeedCurate","main_view",1,"",1);'>
			<input type='hidden' id='Action' name='Action' value='search'/>
			<div class="panel-body">
				<div class="row">
					<div class="col-md-12">
						<div class="form-group">
              <label for="ParentID" class="">List Feeds</label>
            </div>
					</div>
				</div>
			</div>
      
			<div class="panel-footer clearfix">
        {$ButtonViewO}View Feeds{$ButtonViewC}
      </div>
		</form>
	</div>
  
  <div class='row mgb0'>
    <div class='col-md-12'>
      <h3 id='mn-subhd-h3' class='fntsz20'>Results</h3>
    </div>
  </div>
  
	<div id="main_view" ></div>
</div>
{/strip}
{include file="/core/back/backfooter.tpl"}