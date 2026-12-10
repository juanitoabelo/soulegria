<div class="content-box row" >
        				
    <div class="col-md-12">
		<h3 id='mn-subhd-h3'>View/Edit Company ({$companyDetails.CompanyID})</h3>
	</div>

	<div class="content-box-content col-md-12">

		<form id='ViewCompany' name='ViewCompany'>
			<input type='hidden' id='Action' name='Action' value='view' />
			<input type='hidden' id='CompanyID' name='CompanyID' value='{$companyDetails.CompanyID}' />
		</form>
		<script type='text/javascript'>
			//initProfileUploader({$companyDetails.CompanyID});
		</script>
		<div style='position:relative;' id='CompanyDetails'>
			<form id='EditCompany' name='EditCompany' onsubmit='return doHelper("EditCompany","Company","",0,"",0);'>
		    	<input type='hidden' id='Action' name='Action' value='edit' />
		    	<input type='hidden' name='CompanyID' value='{$companyDetails.CompanyID}' />

		    	<div class="row">
					<div class="col-md-12">
						<div class="form-group">
		        		<label for="EditCompanyName" class="">Company Name</label>
		        		<input type='text' class='text-input form-control' name='EditCompanyName' value='{$companyDetails.CompanyName}' />
		        		</div>
					</div>
				</div>
				
		        <div class="row">
					<div class="col-md-12">
						<div class="form-group">
			        		<label for="EditCompanyType" class="">Company Type</label>
			        		
			        		<select class="form-control" name='EditCompanyType'>
			        			{foreach from=$typeList item=myType}
			        				<option value='{$myType.CompanyTypeID}' {if $companyDetails.CompanyType == $myType.CompanyTypeID}SELECTED{/if}>{$myType.CompanyTypeDesc}</option>
			        			{/foreach}
			        		</select>
		        		</div>
					</div>
				</div>
				
				<div class="row">
					<div class="col-md-12">
						<div class="form-group">
			            	<label for="EditInfluencerOrAdvocate" class="">Influencer or Advocate</label>
			                <select class="form-control" name='EditInfluencerOrAdvocate'>
			            		<option value='Influencer' {if $companyDetails.InfluencerOrAdvocate == 'Influencer'}SELECTED{/if}>Influencer</option>
			            		<option value='Advocate' {if $companyDetails.InfluencerOrAdvocate == 'Advocate'}SELECTED{/if}>Advocate</option>
			            	</select>
	                	</div>
					</div>
				</div>
				
				<div class="row">
					<div class="col-md-12">
						<div class="form-group">
		            	<label for="EditThumbnail" class="">Logo or Company Photo</label>
		            	<div id='upload_thumb' style='position:relative;height:150px;'>
			            	<div id='pickprofilehold'>
			            		{if $companyDetails.CompanyLogo != ''}
			            			<img id='thumbnailpic' style='position:absolute;bottom:0px;left:0px;' width=150 height=150 src='{$THEFULLURL}thumbnails/{$companyDetails.CompanyLogo}' />
			            		{else}
			            			<img id='thumbnailpic' style='position:absolute;bottom:0px;left:0px;' width=150 height=150 src='{$THEFULLURL}img/clear.png' />
			            		{/if}
			            		<a href='#' style='display:block;position:absolute;bottom:0px;left:0px;width:150px;height:150px;z-index:2;' id='pickprofile'></a>
			            	</div>
			        		<div id='picprogress' style='position:absolute;top:50px;left:20px;font-size:10px;color:#b2830d;'></div>
			            </div>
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

<div style='position:relative;clear:both;'></div>

<script type='text/javascript'>
	initProfileUploader({$companyDetails.CompanyID});
</script>
