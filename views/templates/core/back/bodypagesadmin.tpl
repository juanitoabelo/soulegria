{include file="/core/back/backheader.tpl"}
{strip}

<form id='ViewAddPage' name='ViewAddPage'>
	<input type='hidden' id='Action' name='Action' value='viewadd' />
</form>
<div id='outer_content' class=''>
  <div class='row mgb0'>
    <div class='{$Columns12}'>
      <h3 id='mn-subhd-h3'>Pages</h3>
    </div>
  </div>
	<div class="panel">
		<form id='SearchForm' name='SearchForm' onsubmit='return doHelper("SearchForm","Page","main_view",1,"",1);'>
			<input type='hidden' id='Action' name='Action' value='search' />
			<div class="panel-body">
				<div class="row">
					<div class="{$Columns12}">
						<div class="form-group">
							<label for="search" class="">Search Pages</label>
							<select name='Status' class="form-control">
								<option value='Active'>Active</option>
								<option value='404'>404</option>
							</select>
						</div>
					</div>
				</div>
			</div>
			<div class="panel-footer clearfix"><button type="submit" name="Go" class="btn btn-default form-inline pull-left">View Pages</button></div>
		</form>
	</div>
  <div class='row mgb0'>
    <div class='{$Columns12}'>
      <h3 id='mn-subhd-h3' class='fntsz20'>Results</h3>
    </div>
  </div>
	<div id="main_view">
		{include file="/core/back/viewpagelist.tpl"}
	</div>
</div>
{/strip}
{include file="/core/back/backfooter.tpl"}