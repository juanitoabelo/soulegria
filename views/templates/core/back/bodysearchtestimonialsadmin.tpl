{include file="/core/back/backheader.tpl"}
{strip}
<form id='ViewPendingTestimonial' name='ViewPendingTestimonial' >
	<input type='hidden' id='Action' name='Action' value='searchadminpending' />
</form>
<div id='outer_content' class='mgl35 mgr35 mgb20'>
  <div class='row mgb0'>
    <div class='col-md-12'>
      <h3 id='mn-subhd-h3'>Testimonials</h3>
    </div>
  </div>
	<div class="panel " >
		<form id='SearchForm' name='SearchForm' onsubmit='return doHelper("SearchForm","SearchListingTestimonial","main_view",1,"",1);'>
			<input type='hidden' id='Action' name='Action' value='searchadmin' />
			<div class="panel-body">
				<div class="row">
					<div class="col-md-12">
						<div class="form-group">
							<label for="search" class="">
							Search Testimonials
							</label>
							<input type='text' class='textbox form-control' name='search' />
						</div>
					</div>
				</div>
			</div>
			<div class="panel-footer clearfix"><button type="submit" name="Go" class="btn btn-default form-inline pull-left">View Testimonials</button></div>
		</form>
	</div>
  <div class='row mgb0'>
    <div class='col-md-12'>
      <h3 id='mn-subhd-h3' class='fntsz20'>Results</h3>
    </div>
  </div>
	<div id="main_view" style=''></div>
</div>
{/strip}
{include file="/core/back/backfooter.tpl"}