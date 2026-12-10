{foreach from=$groupList item=myGroup}
	<form id='EditGroup{$myGroup.GroupID}' name='EditGroup{$myGroup.GroupID}' onsubmit='return doHelper("EditGroup{$myGroup.GroupID}","SearchListingGroup","outer_2",1,"",0);'>
		<input type='hidden' id='Action' name='Action' value='edit' />
		<input type='hidden' name='SearchListingID' value='{$listingDetails.SearchListingID}' />
		<input type='hidden' name='GroupID' value='{$myGroup.GroupID}' />
	
		<div class="row">
			<div class="col-md-12">
				<div class="form-group">
	        		<label for="EditGroupName" class="">Group Name</label>
	        		<input type='text' class='text-input form-control' name='EditGroupName' value='{$myGroup.GroupName}' />
				</div>
			</div>
		</div>
		<div class="row">
			<div class="col-md-12">
				<div class="form-group">
	        		<label for="EditAddress" class="">Address</label>
	        		<input type='text' class='text-input form-control' name='EditAddress' value='{$myGroup.Address}' />
				</div>
			</div>
		</div>
		<div class="row">
			<div class="col-md-12">
				<div class="form-group">
	        		<label for="EditCity" class="">City</label>
	        		<input type='text' class='text-input form-control' name='EditCity' value='{$myGroup.City}' />
				</div>
			</div>
		</div>
		<div class="row">
			<div class="col-md-12">
				<div class="form-group">
	        		<label for="EditState" class="">State</label>
	        		<input type='text' class='text-input form-control' name='EditState' value='{$myGroup.State}' />
				</div>
			</div>
		</div>
		<div class="row">
			<div class="col-md-12">
				<div class="form-group">
	        		<label for="EditZip" class="">Zip</label>
	        		<input type='text' class='text-input form-control' name='EditZip' value='{$myGroup.Zip}' />
				</div>
			</div>
		</div>
		<div class="row">
			<div class="col-md-12">
				<div class="form-group">
	        		<label for="EditGroupDate" class="">Date</label>
	        		<input type='text' class='text-input form-control' id='GroupDate{$myGroup.GroupID}' name='EditGroupDate' value='{$myGroup.GroupDate}' />
				</div>
			</div>
		</div>
		<div class="row">
			<div class="col-md-12">
				<div class="form-group">
	        		<label for="EditGroupTime" class="">Time</label>
	        		<input type='text' class='text-input form-control' name='EditGroupTime' value='{$myGroup.GroupTime}' />
				</div>
			</div>
		</div>
		<div class="row">
			<div class="col-md-12">
				<div class="form-group">
	        		<label for="EditAttendees" class="">Attendees</label>
	        		<input type='text' class='text-input form-control' name='EditAttendees' value='{$myGroup.Attendees}' />
				</div>
			</div>
		</div>
		<div class="row">
			<div class="col-md-12">
				<div class="form-group">
	        		<label for="EditSummary" class="">Group Summary</label>
	        		<textarea name='EditSummary' id='EditSummary' class='tinymce form-control' style='height:300px;'>{$myGroup.Summary}</textarea>
				</div>
			</div>
		</div>
		
		{literal}
		<script type='text/javascript'>
		$('#GroupDate{/literal}{$myGroup.GroupID}{literal}').datepicker({ dateFormat: 'MM d, yy' });
		$('textarea.tinymce').tinymce({
		// Location of TinyMCE script
		script_url : 'http://www.therapyinsider.com/js/tiny_mce/tiny_mce.js',
		external_image_list_url : 'http://www.therapyinsider.com/images/StockPictures/list.php',

		// General options
		theme : "advanced",
		theme_advanced_resizing : true,
		remove_script_host : 0,
		convert_urls : 0,
		plugins : "autolink,lists,pagebreak,style,layer,table,save,advhr,advimage,advlink,emotions,iespell,inlinepopups,insertdatetime,preview,media,searchreplace,print,contextmenu,paste,directionality,fullscreen,noneditable,visualchars,nonbreaking,xhtmlxtras,template,advlist",
		
	});
		</script>
		{/literal}
	
		<div class="row">
			<div class="col-md-12">
				<div class="form-group">
				<button type="submit" name="Go" class="btn btn-primary form-inline pull-right">Save</button>
				</div>
			</div>
		</div>
	
	</form>	
	<form id='RemGroup{$myGroup.GroupID}' name='RemGroup{$myGroup.GroupID}' onsubmit='return doHelper("RemGroup{$myGroup.GroupID}","SearchListingGroup","outer_2",1,"",0);'>
		<input type='hidden' id='Action' name='Action' value='delete' />
		<input type='hidden' name='SearchListingID' value='{$listingDetails.SearchListingID}' />
		<input type='hidden' name='GroupID' value='{$myGroup.GroupID}' />
		<div class="row">
			<div class="col-md-12">
				<div class="form-group" style='margin-top:10px;'>
				<button type="submit" name="Go" class="btn btn-default form-inline pull-right">Remove</button>
				</div>
			</div>
		</div>
	</form>
{/foreach}
<form id='ViewAddGroup' name='ViewAddGroup' onsubmit='return doHelper("ViewAddGroup","SearchListingGroup","addgroup",1,"",0);'>
	<input type='hidden' id='Action' name='Action' value='viewadd' />
	<input type='hidden' name='SearchListingID' value='{$listingDetails.SearchListingID}' />
	
	<div class="row">
		<div class="col-md-12">
			<div class="form-group">
			<button type="submit" name="Go" class="btn btn-default form-inline pull-left" style='margin-right:10px;'>+</button> Add Group
			<br />
			<span style='font-size:12px;color:red;'>(Click the plus sign to add a Group)</span>
			</div>
		</div>
	</div>
</form>

<div id='addgroup'></div>