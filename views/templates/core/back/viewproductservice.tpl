<div class="content-box row" >
	
	<div class="col-md-12">
		<h3 id='mn-subhd-h3'>View/Edit Fulfillment</h3>
	</div>

	<div class="content-box-content col-md-12">
	
		<form id='ViewProduct' name='ViewProduct'>
			<input type='hidden' id='Action' name='Action' value='view' />
			<input type='hidden' id='ProductID' name='ProductID' value='{$productServiceDetails.ProductID}' />
		</form>
		<div style='position:relative;' id='ProductServiceDetails'>
			<form id='EditProductService' name='EditProductService' onsubmit='return doHelper("EditProductService","ProductService","",0,"",0);'>
		    	<input type='hidden' id='Action' name='Action' value='edit' />
		    	<input type='hidden' name='ProductServiceID' value='{$productServiceDetails.ProductServiceID}' />
		        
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
			        		<label for="EditServiceType" class="">Service Type</label>
			        		<select name='EditServiceType' class="form-control">
								<option value='POSTSIGNUP' {if $productServiceDetails.ServiceType == 'POSTSIGNUP'}SELECTED{/if}>Signup Web Service</option>
								<option value='POSTCANCEL' {if $productServiceDetails.ServiceType == 'POSTCANCEL'}SELECTED{/if}>Cancel Web Service</option>
								<option value='POSTBILLING' {if $productServiceDetails.ServiceType == 'POSTBILLING'}SELECTED{/if}>Billing Web Service</option>
								<option value='CSVSIGNUP' {if $productServiceDetails.ServiceType == 'CSVSIGNUP'}SELECTED{/if}>Signup Nightly Email</option>
								<option value='CSVCANCEL' {if $productServiceDetails.ServiceType == 'CSVCANCEL'}SELECTED{/if}>Cancel Nightly Email</option>
							</select>
						</div>
					</div>
				</div>
		        
		        <div class="row">
					<div class="col-md-12">
						<div class="form-group">
			        	<label for="EditServiceURL" class="">URL</label>
			        	<input type='text' class='text-input form-control' name='EditServiceURL' value='{$productServiceDetails.ServiceURL}' />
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

{include file="viewproductservicearglist.tpl"}

{include file="viewproductservicetolist.tpl"}