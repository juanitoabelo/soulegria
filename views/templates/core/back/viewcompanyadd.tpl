<div class="content-box row" >
        				
    <div class="col-md-12">
		<h3 id='mn-subhd-h3'>Add Company</h3>
	</div>

	<div class="content-box-content col-md-12">
		
		<div style='position:relative;' id='CompanyDetails'>
			<form id='AddACompanyForm' name='AddACompanyForm' onsubmit='return addCompany();'>
				<input type='hidden' name='Action' value='add' />
				<input type='hidden' name='CompanyLogo' value='' />
		    	
		        <div class="row">
					<div class="col-md-12">
						<div class="form-group">
			            	<label for="CompanyType" class="">Type</label>
			                <select class="form-control" name='CompanyType'>
			            		{foreach from=$typeList item=myType}
			            			<option value='{$myType.CompanyTypeID}'>{$myType.CompanyTypeDesc}</option>
				            	{/foreach}
			            	</select>
	                	</div>
					</div>
				</div>
				<div class="row">
					<div class="col-md-12">
						<div class="form-group">
			            	<label for="InfluencerOrAdvocate" class="">Influencer or Advocate</label>
			                <select class="form-control" name='InfluencerOrAdvocate'>
			            		<option value='Influencer'>Influencer</option>
			            		<option value='Advocate'>Advocate</option>
			            	</select>
	                	</div>
					</div>
				</div>
		        <div class="row">
					<div class="col-md-12">
						<div class="form-group">
		            		<label for="CompanyName" class="">Company Name</label>
		            		<input type='text' class='text-input form-control' name='CompanyName' value='' />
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
		</div>
		
	</div>
</div>