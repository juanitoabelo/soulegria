<div class="content-box row" >
        				
    <div class="col-md-12">
		<h3 id='mn-subhd-h3'>View/Edit Email</h3>
	</div>

	<div class="content-box-content col-md-12">

		<form id='ViewEmail' name='ViewEmail'>
			<input type='hidden' id='Action' name='Action' value='view' />
			<input type='hidden' id='EmailResponderID' name='EmailResponderID' value='{$emailDetails.EmailResponderID}' />
		</form>
		<div style='position:relative;' id='EmailDetails'>
			<form id='EditEmail' name='EditEmail' onsubmit='return doHelper("EditEmail","EmailResponder","",0,"",0);'>
		    	<input type='hidden' id='Action' name='Action' value='edit' />
		    	<input type='hidden' name='EmailResponderID' value='{$emailDetails.EmailResponderID}' />
		    	
		    	<div class="row">
					<div class="col-md-12">
						<div class="form-group">
			            	<label for="EditEmailType" class="">Type</label>
			                <select class="form-control" name='EditEmailType'>
			            		<option value='RECEIPT' {if $emailDetails.EmailType == 'RECEIPT'}SELECTED{/if}>Receipt</option>
			            		<option value='REFUND' {if $emailDetails.EmailType == 'REFUND'}SELECTED{/if}>Refund</option>
			            		<option value='WELCOME' {if $emailDetails.EmailType == 'WELCOME'}SELECTED{/if}>Welcome</option>
			            		<option value='CANCEL' {if $emailDetails.EmailType == 'CANCEL'}SELECTED{/if}>Cancel</option>
			            		<option value='CUSTOM' {if $emailDetails.EmailType == 'CUSTOM'}SELECTED{/if}>Custom</option>
			            	</select>
						</div>
	                </div>
				</div>
				
				<div class="row">
					<div class="col-md-12">
						<div class="form-group">
			            	<label for="EditCompanyID" class="">Company</label>
			                <select class="form-control" name='EditCompanyID'>
			            		{foreach from=$companyList item=myCompany}
			            			<option value='{$myCompany.CompanyID}' {if $emailDetails.CompanyID == $myCompany.CompanyID}SELECTED{/if}>{$myCompany.CompanyName}</option>
				            	{/foreach}
			            	</select>
						</div>
	                </div>
				</div>
				
				<div class="row">
					<div class="col-md-12">
						<div class="form-group">
			            	<label for="EditProductID" class="">Service</label>
			                <select class="form-control" name='EditProductID'>
			            		{foreach from=$productList item=myProduct}
			            			<option value='{$myProduct.ProductID}' {if $emailDetails.ProductID == $myProduct.ProductID}SELECTED{/if}>{$myProduct.ProductName}</option>
				            	{/foreach}
			            	</select>
						</div>
	                </div>
				</div>
				
		        <div class="row">
					<div class="col-md-12">
						<div class="form-group">
		            		<label for="EditEmailSubject" class="">Email Subject</label>
		            		<input type='text' class='text-input form-control' name='EditEmailSubject' value='{$emailDetails.EmailSubject}' />
						</div>
	            	</div>	
				</div>
				
				<div class="row">
					<div class="col-md-12">
						<div class="form-group">
		            		<label for="EditEmailText" class="">Email Text</label>
		            		<textarea class='text-input form-control' style='height:400px;' name='EditEmailText'>{$emailDetails.EmailText}</textarea>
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