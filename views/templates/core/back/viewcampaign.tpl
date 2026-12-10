<div class="content-box row" >
	
	<div class="col-md-12">
		<h3 id='mn-subhd-h3'>View/Edit Campaign</h3>
	</div>

	<div class="content-box-content col-md-12">

		<form id='ViewProduct' name='ViewProduct'>
			<input type='hidden' id='Action' name='Action' value='view' />
			<input type='hidden' id='ProductID' name='ProductID' value='{$campaignDetails.ProductID}' />
		</form>
		
		<div style='position:relative;' id='CampaignDetails'>
		
			<form id='EditCampaign' name='EditCampaign' onsubmit='return doHelper("EditCampaign","Campaign","",0,"",0);'>
		    	<input type='hidden' id='Action' name='Action' value='edit' />
		    	<input type='hidden' name='CampaignID' value='{$campaignDetails.CampaignID}' />
		    	
		    	<div class="row">
					<div class="col-md-12">
						<div class="form-group">
			        		<label for="EditCampaignName" class="">Product/Service</label>
			        		<a href='#' onclick='return doHelper("ViewProduct","Product","outer_content",1,"",0);'>{$productDetails.ProductName}</a>
						</div>
					</div>
				</div>
		    	<div class="row">
					<div class="col-md-12">
						<div class="form-group">
			        		<label for="EditCampaignName" class="">Campaign Name</label>
			        		<input type='text' class='text-input form-control' name='EditCampaignName' value='{$campaignDetails.CampaignName}' />
						</div>
					</div>
				</div>
				
				<div class="row">
					<div class="col-md-12">
						<div class="form-group">
		            	<label for="EditCampaignType" class="">Type</label>
		            
		                <select name='EditCampaignType' class="form-control">
		        			<option value='1' {if $campaignDetails.CampaignType == '1'}SELECTED{/if}>One Time Billing</option>
		        			<option value='2' {if $campaignDetails.CampaignType == '2'}SELECTED{/if}>Recurring Billing</option>
		        			<option value='3' {if $campaignDetails.CampaignType == '3'}SELECTED{/if}>No Billing</option>
		        		</select>
		            </div>
					</div>
				</div>
				
				<div class="row">
					<div class="col-md-12">
						<div class="form-group">
		            	<label for="EditCampaignStatus" class="">Status</label>
		            
		                <select name='EditCampaignStatus' class="form-control">
		        			<option value='Active' {if $campaignDetails.ProductStatus == 'Active'}SELECTED{/if}>Active</option>
		        			<option value='InActive' {if $campaignDetails.ProductStatus == 'InActive'}SELECTED{/if}>InActive</option>
		        		</select>
		            </div>
					</div>
				</div>
		        
		        <h3>Billing</h3>
		        
		        <div class="row">
					<div class="col-md-12">
						<div class="form-group">
			        	<label for="EditBillAmount" class="">First Charge</label>
			        	<input type='text' class='text-input form-control' name='EditBillAmount' value='{$campaignDetails.BillAmount}' />
		        	</div>
					</div>
				</div>
				
				<div class="row">
					<div class="col-md-12">
						<div class="form-group">
			        	<label for="EditBillTrialDays" class="">Trial Length</label>
			        	<input type='text' class='text-input form-control' name='EditBillTrialDays' value='{$campaignDetails.BillTrialDays}' /> Days
		        	</div>
					</div>
				</div>
		        
		        <div class="row">
					<div class="col-md-12">
						<div class="form-group">
			        	<label for="EditBillAmountFirstRecur" class="">First Recur $</label>
			        	<input type='text' class='text-input form-control' name='EditBillAmountFirstRecur' value='{$campaignDetails.BillAmountFirstRecur}' />
		        	</div>
					</div>
				</div>
		        
		        <div class="row">
					<div class="col-md-12">
						<div class="form-group">
			        	<label for="EditBillAmountRecur" class="">Continuing Recur $</label>
			        	<input type='text' class='text-input form-control' name='EditBillAmountRecur' value='{$campaignDetails.BillAmountRecur}' />
		        	</div>
					</div>
				</div>
				
		        <div class="row">
					<div class="col-md-12">
						<div class="form-group">
		            	<label for="EditBillInterval" class="">Billing Interval:</label>
		            
		                <select name='EditBillInterval' class="form-control">
		            		<option value='One Time' {if $campaignDetails.BillInterval == 'One Time'}SELECTED{/if}>One Time</option>
		                	<option value='1 Month' {if $campaignDetails.BillInterval == '1 Month'}SELECTED{/if}>1 Month</option>
		                	<option value='3 Months' {if $campaignDetails.BillInterval == '3 Months'}SELECTED{/if}>3 Months</option>
		                	<option value='6 Months' {if $campaignDetails.BillInterval == '6 Months'}SELECTED{/if}>6 Months</option>
		                	<option value='1 Year' {if $campaignDetails.BillInterval == '1 Year'}SELECTED{/if}>1 Year</option>
		                	<option value='2 Years' {if $campaignDetails.BillInterval == '2 Years'}SELECTED{/if}>2 Years</option>
		            	</select>
		            </div>
					</div>
				</div>
		        
		        <div class="row">
					<div class="col-md-12">
						<div class="form-group">
			        	<label for="EditRetryIntervalDays" class="">Retry Interval</label>
			        	<input type='text' class='text-input form-control' name='EditRetryIntervalDays' value='{$campaignDetails.RetryIntervalDays}' /> Days
		        	</div>
					</div>
				</div>
		        
		        <div class="row">
					<div class="col-md-12">
						<div class="form-group">
			        	<label for="EditRetryNum" class=""># of Retries</label>
			        	<input type='text' class='text-input form-control' name='EditRetryNum' value='{$campaignDetails.RetryNum}' />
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

{include file="/core/back/viewcampaignfieldlist.tpl"}

{include file="/core/back/viewlandingpagelist.tpl"}