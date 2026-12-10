<form id='AddCred' name='AddCred' onsubmit='return doHelper("AddCred","SearchListingCredential","outer_2",1,"",0);'>
	<input type='hidden' id='Action' name='Action' value='add' />
	<input type='hidden' name='SearchListingID' value='{$searchListingID}' />

	<div class="row">
		<div class="col-md-12">
			<div class="form-group">
    			<label for="Type" class="">Type</label>
				<input type='text' class='text-input form-control' name='Type' value='' />
			</div>
		</div>
	</div>
	<div class="row">
		<div class="col-md-12">
			<div class="form-group">
    			<label for="Institution" class="">Accrediting Institution, Membership Organization or Licenseing Authority</label>
				<input type='text' class='text-input form-control' name='Institution' value='' />
			</div>
		</div>
	</div>
	<div class="row">
		<div class="col-md-12">
			<div class="form-group">
    			<label for="LicenseNum" class="">Diploma/Certificate Type or License/Membership Number</label>
				<input type='text' class='text-input form-control' name='LicenseNum' value='' />
			</div>
		</div>
	</div>
	<div class="row">
		<div class="col-md-12">
			<div class="form-group">
    			<label for="LicenseDate" class="">Date</label>
				<input type='text' class='text-input form-control' id='LicenseDate' name='LicenseDate' value='' />
			</div>
		</div>
	</div>
	
	{literal}
	<script type='text/javascript'>
	$('#LicenseDate').datepicker({ dateFormat: 'MM d, yy' });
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