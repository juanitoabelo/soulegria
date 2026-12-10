<div class="content-box row" style=''>
        				
    <div class="col-md-12">
		<h3 id='mn-subhd-h3'>Edit Curate RSS Feed</h3>
	</div>
		
	<div class="content-box-content col-md-12" style='min-height:800px;'>
		<div style='position:relative;' id='RegionDetails'>
			<form id='EditForm' name='EditForm' onsubmit='return doHelper("EditForm","feedcurate","outer_content",1,"",0);'>
				<input type='hidden' id='FeedCurateID' name='FeedCurateID' value='{$feedDetails.FeedCurateID}' />
				<input type='hidden' id='Action' name='Action' value='edit' />
				
				<div class="row">
					<div class="col-md-12">
						<div class="form-group">
			        		<label for="EditRSSURL" class="">RSS Feed URL:</label>
			        		<input type='text' class="textbox form-control" id='EditRSSURL' name='EditRSSURL' value='{$feedDetails.RSSURL}' />
						</div>
					</div>
				</div>
				<div class="row">
					<div class="col-md-12">
						<div class="form-group">
			        		<label for="EditKeywords" class="">Keywords (comma separated, blank for no filter):</label>
			        		<input type='text' class="textbox form-control" id='EditKeywords' name='EditKeywords' value='{$feedDetails.Keywords}' />
						</div>
					</div>
				</div>
				<div class="row">
					<div class="col-md-12">
						<div class="form-group">
							<label for="EditMinChar" class="">Minimum Characters for Inclusion:</label>
							<input type='text' class='textbox form-control' id='EditMinChar' name='EditMinChar' value='{$feedDetails.MinChar}' />
						</div>
					</div>
				</div>
				<div class="row">
					<div class="col-md-12">
						<div class="form-group">
			            	<label for="EditStatus" class="">Status</label>
			                <select class="form-control" name='EditStatus'>
			        			<option value='Active' {if $feedDetails.Status == 'Active'}SELECTED{/if}>Active</option>
			        			<option value='InActive' {if $feedDetails.Status == 'InActive'}SELECTED{/if}>InActive</option>
			        		</select>
		            	</div>
					</div>
				</div>
				<div class="row">
					<div class="col-md-12">
						<div class="form-group">
						<button type="submit" name="Go" class="btn btn-primary form-inline pull-right">Save</button> &nbsp; <a target="_blank" href='/feedread/cron/testsingle.php?FeedCurateID={$feedDetails.FeedCurateID}'>Test</a>
						</div>
					</div>
				</div>
			</form>
		</div>
	</div>
</div>