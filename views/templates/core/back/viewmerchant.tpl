<div class="content-box row" >
        				
    <div class="col-md-12">
		<h3 id='mn-subhd-h3'>View/Edit Merchant Account</h3>
	</div>

	<div class="content-box-content col-md-12">

		<form id='ViewOwner' name='ViewOwner'>
			<input type='hidden' id='Action' name='Action' value='view' />
			<input type='hidden' name='MerchantOwnerID' value='{$merchantDetails.OwnerID}' />
		</form>
		<div style='position:relative;' id='MerchantDetails'>
			<form id='EditMerchant' name='EditMerchant' onsubmit='return doHelper("EditMerchant","Merchant","",0,"",0);'>
		    	<input type='hidden' id='Action' name='Action' value='edit' />
		    	<input type='hidden' name='MerchantID' value='{$merchantDetails.MerchantID}' />
		    	<input type='hidden' name='EditMerchantHealth' value='A' />
		    	<input type='hidden' name='EditRatingID' value='1' />
		    	
		    	
				
				
				
				
		    	<div class="row">
					<div class="col-md-12">
						<div class="form-group">
			        	<label for="EditCampaignName" class="">Account Owner</label>
			        	<a href='#' onclick='return doHelper("ViewOwner","MerchantOwner","outer_content",1,"",0);'>{$merchantOwnerDetails.FirstName} {$merchantOwnerDetails.LastName}</a>
		        	</div>
					</div>
				</div>
		    	
		    	<div class="row">
					<div class="col-md-12">
						<div class="form-group">
			        	<label for="EditMerchantName" class="">Account Name</label>
			        	<input type='text' class='text-input form-control' name='EditMerchantName' value='{$merchantDetails.MerchantName}' />
		        	</div>
					</div>
				</div>
		    	
		        <div class="row">
					<div class="col-md-12">
						<div class="form-group">
		            	<label for="EditGatewayID" class="">Gateway</label>
		            
		                <select class="form-control" name='EditGatewayID'>
		        			{foreach from=$gatewayList item=myGateway}
								<option value='{$myGateway.GatewayID}' {if $merchantDetails.GatewayID == $myGateway.GatewayID}SELECTED{/if}>{$myGateway.GatewayName}</option>
							{/foreach}
		        		</select>
		            </div>
					</div>
				</div>
				
				<div class="row">
					<div class="col-md-12">
						<div class="form-group">
			        	<label for="EditLimitAmount" class="">Limit</label>
			        	<input type='text' class='text-input form-control' name='EditLimitAmount' value='{$merchantDetails.LimitAmount}' />
		        	</div>
					</div>
				</div>
		        
		        <div class="row">
					<div class="col-md-12">
						<div class="form-group">
		            	<label for="EditMerchantStatus" class="">Status</label>
		            
		                <select class="form-control" name='EditMerchantStatus'>
		        			<option value='Active' {if $merchantDetails.MerchantStatus == 'Active'}SELECTED{/if}>Active</option>
		        			<option value='InActive' {if $merchantDetails.MerchantStatus == 'InActive'}SELECTED{/if}>InActive</option>
		        		</select>
		            </div>
					</div>
				</div>
		        
		        <div class="row">
					<div class="col-md-12">
						<div class="form-group">
			        	<label for="EditSiteLogin" class="">Site Login</label>
			        	<input type='text' class='text-input form-control' name='EditSiteLogin' value='{$merchantDetails.SiteLogin}' />
		        	</div>
					</div>
				</div>
				
				<div class="row">
					<div class="col-md-12">
						<div class="form-group">
			        	<label for="EditSitePass" class="">Site Pass</label>
			        	<input type='text' class='text-input form-control' name='EditSitePass' value='{$merchantDetails.SitePass}' />
		        	</div>
					</div>
				</div>
				
				<div class="row">
					<div class="col-md-12">
						<div class="form-group">
			        	<label for="EditLoginID" class="">Login ID</label>
			        	<input type='text' class='text-input form-control' name='EditLoginID' value='{$merchantDetails.LoginID}' />
		        	</div>
					</div>
				</div>
		        
		        <div class="row">
					<div class="col-md-12">
						<div class="form-group">
			        	<label for="EditTransKey" class="">Transaction Key</label>
			        	<input type='text' class='text-input form-control' name='EditTransKey' value='{$merchantDetails.TransKey}' />
		        	</div>
					</div>
				</div>
		        
		        <div class="row">
					<div class="col-md-12">
						<div class="form-group">
			        	<label for="EditDescriptor" class="">Descriptor</label>
			        	<input type='text' class='text-input form-control' name='EditDescriptor' value='{$merchantDetails.Descriptor}' />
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

<div style='clear:both;'></div>

<div class="content-box row" >
        				
    <div class="col-md-12">
		<h3 id='mn-subhd-h3'>Health</h3>
	</div>

	<div class="content-box-content col-md-12">
		
		<div class="row" id='MerchantHealth'>
			<div class="col-md-4">
		    	<div>Approved:</div>
		    	<div>{$chargedAmount}</div>
		    </div>
		    <div class="col-md-4">
		    	<div>Refunds:</div>
		    	<div>{$refundAmount}</div>
		    </div>
		    <div class="col-md-4">
		    	<div>Chargebacks:</div>
		    	<div>{$chargebackAmount}</div>
		    </div>
		</div>
		
	</div>
</div>

<div style='position:relative;clear:both;'></div>

{include file="/core/back/viewmerchantproductlist.tpl"}