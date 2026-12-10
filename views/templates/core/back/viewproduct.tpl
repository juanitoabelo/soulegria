<div class="content-box row" >
        				
    
	<div class="col-md-12">
		<h3 id='mn-subhd-h3'>View/Edit Product/Service</h3>
	</div>
	

	<div class="content-box-content col-md-12">
		<div style='position:relative;' id='ProductDetails'>
			<form id='EditProduct' name='EditProduct' onsubmit='return doHelper("EditProduct","Product","",0,"",0);'>
		    	<input type='hidden' id='Action' name='Action' value='edit' />
		    	<input type='hidden' name='ProductID' value='{$productDetails.ProductID}' />
		    	
		    	<div class="row">
					<div class="col-md-12">
						<div class="form-group">
			        		<label for="EditProductName" class="">Product/Service Name</label>
			        		<input type='text' class='text-input form-control' name='EditProductName' value='{$productDetails.ProductName}' />
						</div>
					</div>
				</div>
		    	<div class="row">
					<div class="col-md-12">
						<div class="form-group">
			        		<label for="EditProductStatus" class="">Status</label>
			        		 <select name='EditProductStatus' class="form-control">
			        			<option value='Active' {if $productDetails.ProductStatus == 'Active'}SELECTED{/if}>Active</option>
			        			<option value='InActive' {if $productDetails.ProductStatus == 'InActive'}SELECTED{/if}>InActive</option>
			        		</select>
						</div>
					</div>
				</div>
		        <div class="row">
					<div class="col-md-12">
						<div class="form-group">
			        		<label for="ProductDescription" class="">Product/Service Description</label>
			        		<textarea class="text-input textarea form-control" cols="75" rows="5" name="EditProductDescription">{$productDetails.ProductDescription}</textarea>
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

{include file="/core/back/viewcampaignlist.tpl"}

{include file="/core/back/viewproductservicelist.tpl"}

{include file="/core/back/viewproductmerchantlist.tpl"}