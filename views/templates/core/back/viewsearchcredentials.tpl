{foreach from=$credentialList item=myCred}
	<form id='EditCred{$myCred.CredentialID}' name='EditCred{$myCred.CredentialID}' onsubmit='return doHelper("EditCred{$myCred.CredentialID}","SearchListingCredential","outer_2",1,"",0);'>
		<input type='hidden' id='Action' name='Action' value='edit' />
		<input type='hidden' name='SearchListingID' value='{$listingDetails.SearchListingID}' />
		<input type='hidden' name='CredentialID' value='{$myCred.CredentialID}' />

		<div class="row">
			<div class="col-md-12">
				<div class="form-group">
	        		<label for="EditCredentialType" class="">Type</label>
	        		<input type='text' class='text-input form-control' name='EditCredentialType' value='{$myCred.CredentialType}' />
				</div>
			</div>
		</div>
		
		<div class="row">
			<div class="col-md-12">
				<div class="form-group">
	        		<label for="EditInstitution" class="">Accrediting Institution, Membership Organization or Licenseing Authority</label>
	        		<input type='text' class='text-input form-control' name='EditInstitution' value='{$myCred.Institution}' />
				</div>
			</div>
		</div>
		
		<div class="row">
			<div class="col-md-12">
				<div class="form-group">
	        		<label for="EditLicenseNumber" class="">Diploma/Certificate Type or License/Membership Number</label>
	        		<input type='text' class='text-input form-control' name='EditLicenseNumber' value='{$myCred.LicenseNumber}' />        		
				</div>
			</div>
		</div>
		
		<div class="row">
			<div class="col-md-12">
				<div class="form-group">
        			<label for="EditLicenseDate" class="">Date</label>
					<input type='text' class='text-input form-control' id='LicenseDate{$myCred.CredentialID}' name='EditLicenseDate' value='{$myCred.LicenseDate}' />
				</div>
			</div>
		</div>
		
		{literal}
		<script type='text/javascript'>
		$('#LicenseDate{/literal}{$myCred.CredentialID}{literal}').datepicker({ dateFormat: 'MM d, yy' });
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
	<form id='RemCred{$myCred.CredentialID}' name='RemCred{$myCred.CredentialID}' onsubmit='return doHelper("RemCred{$myCred.CredentialID}","SearchListingCredential","outer_2",1,"",0);'>
		<input type='hidden' id='Action' name='Action' value='delete' />
		<input type='hidden' name='SearchListingID' value='{$listingDetails.SearchListingID}' />
		<input type='hidden' name='CredentialID' value='{$myCred.CredentialID}' />
		
		<div class="row">
			<div class="col-md-12">
				<div class="form-group" style='margin-top:10px;'>
				<button type="submit" name="Go" class="btn btn-default form-inline pull-right">Remove</button>
				</div>
			</div>
		</div>

	</form>
{/foreach}
<form id='ViewAddCred' name='ViewAddCred' onsubmit='return doHelper("ViewAddCred","SearchListingCredential","addcred",1,"",0);'>
	<input type='hidden' id='Action' name='Action' value='viewadd' />
	<input type='hidden' name='SearchListingID' value='{$listingDetails.SearchListingID}' />
	
	<div class="row">
		<div class="col-md-12">
			<div class="form-group">
			<button type="submit" name="Go" class="btn btn-default form-inline pull-left" style='margin-right:10px;'>+</button> Add Credentials/Association
			<br />
			<span style='font-size:12px;color:red;'>(Click the plus sign to add Credentials)</span>
			</div>
		</div>
	</div>
	
</form>
<script type='text/javascript'>
doHelper("ViewAddCred","SearchListingCredential","addcred",1,"",0);
</script>

<div id='addcred'>
	
	
</div>