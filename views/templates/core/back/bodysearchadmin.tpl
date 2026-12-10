  {include file="/core/back/backheader.tpl"}
  {strip}
  <form id='AddListingForm' name='AddListingForm'>
    <input type='hidden' id='Action' name='Action' value='viewadd' />
  </form>
  <form id='AddLandingForm' name='AddLandingForm'>
    <input type='hidden' id='Action' name='Action' value='viewaddlanding' />
  </form>
  <form id='AddTopicForm' name='AddTopicForm'>
    <input type='hidden' id='Action' name='Action' value='viewaddtopic' />
  </form>
  <form id='AddTopicGroupForm' name='AddTopicGroupForm'>
    <input type='hidden' id='Action' name='Action' value='viewaddtopicgroup' />
  </form>
<div id='outer_content' class=''>
  <div class="panel">
  
		<!--Companies-->
		{if $subpage == 'landing' || $subpage == 'no'}
    <div class="row mgb0">
      <div class="{$Columns12}">
        <h3 id='mn-subhd-h3'>Companies</h3>
      </div>
    </div>
		<form id='SearchForm' name='SearchForm' onsubmit='return doHelper("SearchForm","SearchListing","main_view",1,"",1);'>
			<div class="panel-body">
				<input type='hidden' id='Action' name='Action' value='searchlandingadmin' />
				<div class="row">
					<div class="{$Columns12}">
						<div class="form-group">
							<label for="search" class="">Search Companies</label>
							<input type='text' class='textbox form-control' name='search' />
						</div>
					</div>
				</div>
			</div>
			<div class="panel-footer clearfix"><button type="submit" name="Go" class="btn btn-default form-inline pull-left">View Companies</button></div>
		</form>
		{/if}
    
		<!-- Widgets (Listings) -->
		{if $subpage == 'listing' || $subpage == 'no'}
    <div class="row mgb0">
      <div class="{$Columns12}">
        <h3 id='mn-subhd-h3'>Widgets</h3>
      </div>
    </div>
		<form id='SearchForm2' name='SearchForm2' onsubmit='return doHelper("SearchForm2","SearchListing","main_view",1,"",1);'>
			<div class="panel-body">
				<input type='hidden' id='Action' name='Action' value='searchnolandingadmin' />
				<div class="row">
					<div class="{$Columns12}">
						<div class="form-group">
							<label for="search" class="">Search Widgets</label>
							<input type='text' class='textbox form-control' name='search' />
						</div>
					</div>
				</div>
			</div>
			<div class="panel-footer clearfix"><button type="submit" name="Go" class="btn btn-default form-inline pull-left">View Widgets</button></div>
		</form>
		{/if}
    
		<!--Topics-->
		{if $subpage == 'topicgroup' || $subpage == 'no'}
    <div class="row mgb0">
      <div class="{$Columns12}">
        <h3 id='mn-subhd-h3'>Topics</h3>
      </div>
    </div>
		<form id='SearchForm4' name='SearchForm4' onsubmit='return doHelper("SearchForm4","SearchListing","main_view",1,"",1);'>
			<div class="panel-body">
				<input type='hidden' id='Action' name='Action' value='searchtopicgroup' />
				<div class="row">
					<div class="{$Columns12}">
						<div class="form-group">
							<label for="search" class="">Search Topics</label>
							<input type='text' class='textbox form-control' name='search' />
						</div>
					</div>
				</div>
			</div>
			<div class="panel-footer clearfix"><button type="submit" name="Go" class="btn btn-default form-inline pull-left">View Topics</button></div>
		</form>
		{/if}
    
		<!--SubTopics-->
		{if $subpage == 'topic' || $subpage == 'no'}
    <div class="row mgb0">
      <div class="{$Columns12}">
        <h3 id='mn-subhd-h3'>SubTopics</h3>
      </div>
    </div>
		<form id='SearchForm3' name='SearchForm3' onsubmit='return doHelper("SearchForm3","SearchListing","main_view",1,"",1);'>
			<div class="panel-body">
				<input type='hidden' id='Action' name='Action' value='searchtopic' />
				<div class="row">
					<div class="{$Columns12}">
						<div class="form-group">
							<label for="search" class="">Search SubTopics</label>
							<input type='text' class='textbox form-control' name='search' />
						</div>
					</div>
				</div>
			</div>
			<div class="panel-footer clearfix"><button type="submit" name="Go" class="btn btn-default form-inline pull-left">View SubTopics</button></div>
		</form>
		{/if}
	</div>
  
  <div class='row mgb0'>
    <div class='{$Columns12}'>
      <h3 id='mn-subhd-h3' class='fntsz20'>Results</h3>
    </div>
  </div>
	<div id="main_view"></div>
</div>
{/strip}
{include file="/core/back/backfooter.tpl"}