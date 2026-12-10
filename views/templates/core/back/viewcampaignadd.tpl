<div class="content-box row" >
	
	<div class="col-md-12">
		<h3 id='mn-subhd-h3'>Add Campaign</h3>
	</div>

	<div class="content-box-content col-md-12">
		<div style='position:relative;' id='CampaignDetails'>
			<form id='EditCampaign' name='EditCampaign' onsubmit='return doHelper("EditCampaign","Campaign","outer_content",1,"",0);'>
		    	<input type='hidden' id='Action' name='Action' value='add' />
		    	<input type='hidden' id='ProductID' name='ProductID' value='{$productID}' />
		    	<input type='hidden' id='CompanyID' name='CompanyID' value='{$companyID}' />
		    	
		    	<div class="row">
					<div class="col-md-12">
						<div class="form-group">
			        		<label for="CampaignName" class="">Campaign Name</label>
			        		<input type='text' class='text-input form-control' name='CampaignName' value='' />
						</div>
					</div>
				</div>
		    	
		    	<div class="row">
					<div class="col-md-12">
						<div class="form-group">
			        		<label for="CampaignType" class="">Type</label>
			        		<select name='CampaignType' class="form-control">
			        			<option value='1'>One Time Billing</option>
			        			<option value='2'>Recurring Billing</option>
			        			<option value='3'>No Billing</option>
			        		</select>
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
		
		<div style='position:relative;clear:both;'></div>
	</div>
</div>