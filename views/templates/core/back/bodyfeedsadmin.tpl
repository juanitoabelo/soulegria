{include file="/core/back/backheader.tpl"}
{strip}
<form id='ViewAddFeed' name='ViewAddFeed'>
	<input type='hidden' id='Action' name='Action' value='viewadd' />
</form>
<div id='outer_content' class=''>
  <div class='row mgb0'>
    <div class='col-md-12'>
      <h3 id='mn-subhd-h3'>Sections</h3>
    </div>
  </div>
	<div class="panel">
		<form id='SearchForm' name='SearchForm' onsubmit='return doHelper("SearchForm","Feed","main_view",1,"",1);'>
			<input type='hidden' id='Action' name='Action' value='search' />
			<div class="panel-body">
				<div class="row">
					<div class="col-md-12">
						<div class="form-group">
							<label for="search" class="">
							Search Sections
							</label>
							<select name='Status' class="form-control">
								<option value='Active'>Active</option>
							</select>
						</div>
					</div>
				</div>
			</div>
			<div class="panel-footer clearfix">
				<button type="submit" name="Go" class="btn btn-default form-inline pull-left">View Sections</button>
			</div>
		</form>
	</div>
  <div class='row mgb0'>
    <div class='col-md-12'>
      <h3 id='mn-subhd-h3' class='fntsz20'>Results</h3>
    </div>
  </div>
	<div id="main_view">
		{include file="/core/back/viewfeedlist.tpl"}
	</div>
</div>
{/strip}
{include file="/core/back/backfooter.tpl"}