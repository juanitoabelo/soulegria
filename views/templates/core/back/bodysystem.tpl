{include file="/core/back/backheader.tpl"}
{strip}

	<div id='outer_content' class=''>
		<div class='row mgb0'>
			<div class='col-sm-12'>
				<h3 id='mn-subhd-h3' class="mgb20">Header Options</h3>
				<p class="mgb20 fntsz15">
					<i>* Here, you can include custom styles (css) or scripts to the <span class="clr-danger">&lt;head&gt;</span> section of the page.</i>
				</p>
			</div>
		</div>

		<div class="panel " >
			<form id='SearchForm' name='SearchForm' onsubmit='return doHelper("SearchForm","System","main_view",1,"",1);'>
				<input type='hidden' id='Action' name='Action' value='search' />
				<div class="panel-body"></div>
				<div class="panel-footer clearfix">
					<button type="submit" name="Go" class="btn btn-default form-inline pull-left">View System Tools</button>
				</div>
			</form>
		</div>

		<div class='row mgb0'>
			<div class='col-sm-12'>
				<h3 id='mn-subhd-h3' class='fntsz20'>Results</h3>
			</div>
		</div>
		<div id="main_view" ></div>
	</div>
{/strip}
{include file="/core/back/backfooter.tpl"}