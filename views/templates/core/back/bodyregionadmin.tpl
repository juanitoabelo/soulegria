{include file="/core/back/backheader.tpl"}
{strip}
<form id='AddRegionForm' name='AddRegionForm'>
	<input type='hidden' id='Action' name='Action' value='viewadd' />
</form>
<div id='outer_content' class=''>
	<div class='row mgb0'>
		<div class='{$Columns12}'>
			<h3 id='mn-subhd-h3'>Regions</h3>
		</div>
	</div>
	<div class="panel " style="">
		<form id='SearchForm' name='SearchForm' onsubmit='return doHelper("SearchForm","Region","main_view",1,"",1);'>
			<input type='hidden' id='Action' name='Action' value='search' />
			<div class="panel-body">
				<div class="row">
					<div class="{$Columns12}">
						<div class="form-group">
							<label for="ParentID" class="">
							In State
							</label>
							<select class="form-control" name='State'>
								<option value='ALL'>ALL</option>
								<option value='MOSTRECENT'>RECENT</option>
								{foreach from=$stateList item=myState}
								<option value='{$myState}'>{$myState}</option>
								{/foreach}
							</select>
						</div>
					</div>
				</div>
			</div>
			<div class="panel-footer clearfix">
				<button type="submit" name="Go" class="btn btn-default form-inline pull-left">View Regions</button>
			</div>
		</form>
	</div>
	<div class='row mgb0'>
		<div class='{$Columns12}'>
			<h3 id='mn-subhd-h3' class='fntsz20'>Results</h3>
		</div>
	</div>
	<div id="main_view" ></div>
</div>
{/strip}
{include file="/core/back/backfooter.tpl"}