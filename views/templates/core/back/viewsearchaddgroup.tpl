<form id='AddGroup' name='AddGroup' onsubmit='return doHelper("AddGroup","SearchListingGroup","outer_2",1,"",0);'>
	<input type='hidden' id='Action' name='Action' value='add' />
	<input type='hidden' name='SearchListingID' value='{$searchListingID}' />

	<div class="row">
		<div class="col-md-12">
			<div class="form-group">
        		<label for="GroupName" class="">Group Name</label>
        		<input type='text' class='text-input form-control' name='GroupName' value='' />
			</div>
		</div>
	</div>
	<div class="row">
		<div class="col-md-12">
			<div class="form-group">
        		<label for="Address" class="">Address</label>
        		<input type='text' class='text-input form-control' name='Address' value='' />
			</div>
		</div>
	</div>
	<div class="row">
		<div class="col-md-12">
			<div class="form-group">
        		<label for="City" class="">City</label>
        		<input type='text' class='text-input form-control' name='City' value='' />
			</div>
		</div>
	</div>
	<div class="row">
		<div class="col-md-12">
			<div class="form-group">
        		<label for="State" class="">State</label>
        		<input type='text' class='text-input form-control' name='State' value='' />
			</div>
		</div>
	</div>
	<div class="row">
		<div class="col-md-12">
			<div class="form-group">
        		<label for="Zip" class="">Zip</label>
        		<input type='text' class='text-input form-control' name='Zip' value='' />
			</div>
		</div>
	</div>
	<div class="row">
		<div class="col-md-12">
			<div class="form-group">
        		<label for="GroupDate" class="">Date</label>
        		<input type='text' class='text-input form-control' id='GroupDate' name='GroupDate' value='' />
			</div>
		</div>
	</div>
	<div class="row">
		<div class="col-md-12">
			<div class="form-group">
        		<label for="GroupTime" class="">Time</label>
        		<input type='text' class='text-input form-control' name='GroupTime' value='' />
			</div>
		</div>
	</div>
	<div class="row">
		<div class="col-md-12">
			<div class="form-group">
        		<label for="Attendees" class="">Attendees</label>
        		<input type='text' class='text-input form-control' name='Attendees' value='' />
			</div>
		</div>
	</div>
	<div class="row">
		<div class="col-md-12">
			<div class="form-group">
        		<label for="Summary" class="">Group Summary</label>
        		<textarea name='Summary' id='Summary' class='tinymce form-control' style='height:300px;'></textarea>
			</div>
		</div>
	</div>

	{literal}
	<script type='text/javascript'>
	$('#GroupDate').datepicker({ dateFormat: 'MM d, yy' });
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