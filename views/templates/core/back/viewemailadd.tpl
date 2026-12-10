<div class="content-box row" >
        				
    <div class="col-md-12">
		<h3 id='mn-subhd-h3'>Add Email</h3>
	</div>

	<div class="content-box-content col-md-12" >
		
		<div style='position:relative;' id='EmailDetails'>
			<form id='AddAEmailForm' name='AddAEmailForm' onsubmit='return addEmail();'>
				<input type='hidden' name='Action' value='add' />
		    	
		        <div class="row">
					<div class="col-md-12">
						<div class="form-group">
			            	<label for="EmailType" class="">Type</label>
			                <select class="form-control" name='EmailType'>
			            		<option value='RECEIPT'>Receipt</option>
			            		<option value='REFUND'>Refund</option>
			            		<option value='WELCOME'>Welcome</option>
			            		<option value='CANCEL'>Cancel</option>
			            		<option value='CUSTOM'>Custom</option>
			            	</select>
						</div>
	                </div>
				</div>
				
				<div class="row">
					<div class="col-md-12">
						<div class="form-group">
			            	<label for="CompanyID" class="">Company</label>
			                <select class="form-control" name='CompanyID'>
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
			            	<label for="ProductID" class="">Service</label>
			                <select class="form-control" name='ProductID'>
			            		{foreach from=$productList item=myProduct}
			            			<option value='{$myProduct.ProductID}'>{$myProduct.ProductName}</option>
				            	{/foreach}
			            	</select>
						</div>
	                </div>
				</div>
				
		        <div class="row">
					<div class="col-md-12">
						<div class="form-group">
		            		<label for="EmailSubject" class="">Email Subject</label>
		            		<input type='text' class='text-input form-control' name='EmailSubject' value='' />
						</div>
	            	</div>	
				</div>
				
				<div class="row">
					<div class="col-md-12">
						<div class="form-group">
		            		<label for="EmailText" class="">Email Text</label>
		            		<textarea class='text-input form-control' style='height:400px;' name='EmailText'></textarea>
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