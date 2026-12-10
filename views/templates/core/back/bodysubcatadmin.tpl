{include file="/core/back/backheader.tpl"}
{strip}
<form id='AddSubCatForm' name='AddSubCatForm'>
	<input type='hidden' id='Action' name='Action' value='viewadd' />
</form>
<div id='outer_content' class='mgl35 mgr35 mgb20'>
  <div class='row mgb0'>
    <div class='col-md-12'>
      <h3 id='mn-subhd-h3'>SubCategories</h3>
    </div>
  </div>
	<div class="panel " >
		<form id='SearchForm' name='SearchForm' onsubmit='return doHelper("SearchForm","SearchSubCategory","main_view",1,"",1);'>
			<input type='hidden' id='Action' name='Action' value='search' />
			<div class="panel-body">
				<div class="row"></div>
			</div>
			<div class="panel-footer clearfix"><button type="submit" name="Go" class="btn btn-default form-inline pull-left">View SubCategories</button></div>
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