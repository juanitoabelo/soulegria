<form id='AddStaff' name='AddStaff' onsubmit='return doHelper("AddStaff","SearchListingStaff","outer_2",1,"",0);'>
	<input type='hidden' id='Action' name='Action' value='add' />
	<input type='hidden' name='SearchListingID' value='{$searchListingID}' />

	<div class="row">
		<div class="col-md-12">
			<div class="form-group">
        		<label for="StaffName" class="">Name</label>
        		<input type='text' class='text-input form-control' name='StaffName' value='' />
			</div>
		</div>
	</div>
	<div class="row">
		<div class="col-md-12">
			<div class="form-group">
        		<label for="StaffTitle" class="">Title</label>
        		<input type='text' class='text-input form-control' name='StaffTitle' value='' />
			</div>
		</div>
	</div>
	<div class="row">
		<div class="col-md-12">
			<div class="form-group">
        		<label for="StaffBio" class="">Bio</label>
        		<textarea name="StaffBio" class='form-control'></textarea>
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