{include file="/core/back/backheader.tpl"}
{strip}

	<form id='ViewAddMenu' name='ViewAddMenu'>
		<input type='hidden' id='Action' name='Action' value='viewadd' />
	</form>

	<div id='outer_content' class=''>

		<div class='row mgb0'>
			<div class='col-sm-12'>
				<h3 id='mn-subhd-h3'>Main Navigation Menu</h3>
			</div>
		</div>

		<div class="panel">
			<form id='SearchForm' name='SearchForm' onsubmit='return doHelper("SearchForm","menubuilder","main_view",1,"",1);'>
				<input type='hidden' id='Action' name='Action' value='search' />

				<div class="panel-body">
					<div class="row">

						<div class="col-sm-12">
							<div class="form-group">
								<label for="search" class="">Search Menu Items</label>
							</div>
						</div>

					</div>
				</div><!-- /.panel-body -->

				<div class="panel-footer clearfix">
					<button type="submit" name="Go" class="btn btn-default form-inline pull-left">View Menu Items</button>
				</div>

			</form>
		</div><!-- /.panel -->

		<div class='row mgb0'>
			<div class='col-sm-12'>
				<h3 id='mn-subhd-h3' class='fntsz20'>Results</h3>
			</div>
		</div>

		<div id="main_view">
			{include file="/core/back/viewmenulist.tpl"}
		</div>

	</div><!-- /#outer_content -->
{/strip}
{include file="/core/back/backfooter.tpl"}