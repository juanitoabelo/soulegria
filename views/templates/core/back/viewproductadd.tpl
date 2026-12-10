<div class="content-box row" >
        				
    <div class="col-md-12">
		<h3 id='mn-subhd-h3'>Add Product/Service</h3>
	</div>

	<div id='main_view' class="content-box-content col-md-12">
		
		<div style='position:relative;' id='ProductDetails'>
			<form id='EditProduct' name='EditProduct' onsubmit='return doHelper("EditProduct","Product","outer_content",1,"",0);'>
		    	<input type='hidden' id='Action' name='Action' value='add' />
		    	<input type='hidden' id='Thumbnail' name='Thumbnail' value='' />
		    	<input type='hidden' id='ProductHealth' name='ProductHealth' value='A' />
		        
		        <div class="row">
					<div class="col-md-12">
						<div class="form-group">
			        		<label for="ProductName" class="">Product/Service Name</label>
			        		<input type='text' class='text-input form-control' name='ProductName' value='' />
						</div>
					</div>
				</div>
		        <div class="row">
					<div class="col-md-12">
						<div class="form-group">
			        		<label for="CompanyID" class="">Company</label>
			        		<select name='CompanyID' class="form-control">
			            		{foreach from=$companyList item=myCompany}
			            			<option value='{$myCompany.CompanyID}'>{$myCompany.CompanyName}</option>
				            	{/foreach}
			            	</select>
						</div>
					</div>
				</div>
		        <div class="row">
					<div class="col-md-12">
						<div class="form-group">
			        		<label for="ProductDescription" class="">Product/Service Description</label>
			        		<textarea class="text-input textarea form-control" cols="75" rows="5" name="ProductDescription" id="ProductDescription"></textarea>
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