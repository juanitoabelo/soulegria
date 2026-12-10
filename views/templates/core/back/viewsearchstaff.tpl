{foreach from=$staffList item=myStaff}
	<form id='EditStaff{$myStaff.StaffID}' name='EditStaff{$myStaff.StaffID}' onsubmit='return doHelper("EditStaff{$myStaff.StaffID}","SearchListingStaff","outer_2",1,"",0);'>
		<input type='hidden' id='Action' name='Action' value='edit' />
		<input type='hidden' name='SearchListingID' value='{$listingDetails.SearchListingID}' />
		<input type='hidden' name='StaffID' value='{$myStaff.StaffID}' />
	
		<div class="row">
			<div class="col-md-12">
				<div class="form-group">
	        		<label for="EditStaffName" class="">Name</label>
	        		<input type='text' class='text-input form-control' name='EditStaffName' value='{$myStaff.StaffName}' />
				</div>
			</div>
		</div>
		<div class="row">
			<div class="col-md-12">
				<div class="form-group">
	        		<label for="EditStaffTitle" class="">Title</label>
	        		<input type='text' class='text-input form-control' name='EditStaffTitle' value='{$myStaff.StaffTitle}' />
				</div>
			</div>
		</div>
		<div class="row">
			<div class="col-md-12">
				<div class="form-group">
	        		<label for="EditStaffBio" class="">Bio</label>
	        		<textarea name='EditStaffBio' class='form-control' >{$myStaff.StaffBio}</textarea>
				</div>
			</div>
		</div>
		<div class="row">
			<div class="col-md-12">
				<div class="form-group">
				<button type="submit" name="Go" class="btn btn-primary form-inline pull-right">Save</button>
				</div>
			</div>
		</div>
	
	</form>	
	<form id='RemStaff{$myStaff.StaffID}' name='RemStaff{$myStaff.StaffID}' onsubmit='return doHelper("RemStaff{$myStaff.StaffID}","SearchListingStaff","outer_2",1,"",0);'>
		<input type='hidden' id='Action' name='Action' value='delete' />
		<input type='hidden' name='SearchListingID' value='{$listingDetails.SearchListingID}' />
		<input type='hidden' name='StaffID' value='{$myStaff.StaffID}' />
		<div class="row">
			<div class="col-md-12">
				<div class="form-group" style='margin-top:10px;'>
				<button type="submit" name="Go" class="btn btn-default form-inline pull-right">Remove</button>
				</div>
			</div>
		</div>
	</form>
{/foreach}
<form id='ViewAddStaff' name='ViewAddStaff' onsubmit='return doHelper("ViewAddStaff","SearchListingStaff","addstaff",1,"",0);'>
	<input type='hidden' id='Action' name='Action' value='viewadd' />
	<input type='hidden' name='SearchListingID' value='{$listingDetails.SearchListingID}' />
	
	<div class="row">
		<div class="col-md-12">
			<div class="form-group">
			<button type="submit" name="Go" class="btn btn-default form-inline pull-left" style='margin-right:10px;'>+</button> Add Staff
			<br />
			<span style='font-size:12px;color:red;'>(Click the plus sign to add Staff)</span>
			</div>
		</div>
	</div>
</form>
<script type='text/javascript'>
doHelper("ViewAddStaff","SearchListingStaff","addstaff",1,"",0);
</script>

<div id='addstaff'>
	
	
</div>