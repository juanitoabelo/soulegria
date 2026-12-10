<div class="content-box row" >
        				
    <div class="col-md-12">
		<h3 id='mn-subhd-h3'>View/Edit Merchant Account Owner</h3>
	</div>

	<div class="content-box-content col-md-12">

		<div style='position:relative;' id='OwnerDetails'>
			<form id='EditOwner' name='EditOwner' onsubmit='return doHelper("EditOwner","MerchantOwner","",0,"",0);'>
		    	<input type='hidden' id='Action' name='Action' value='edit' />
		    	<input type='hidden' name='MerchantOwnerID' value='{$merchantOwnerDetails.MerchantOwnerID}' />
		    	
		    	<div class="row">
					<div class="col-md-12">
						<div class="form-group">
			        		<label for="EditFirstName" class="">First Name</label>
			        		<input type='text' class='text-input form-control' name='EditFirstName' value='{$merchantOwnerDetails.FirstName}' />
						</div>
					</div>
				</div>
				<div class="row">
					<div class="col-md-12">
						<div class="form-group">
			        		<label for="EditLastName" class="">Last Name</label>
			        		<input type='text' class='text-input form-control' name='EditLastName' value='{$merchantOwnerDetails.LastName}' />
						</div>
					</div>
				</div>
		    	<div class="row">
					<div class="col-md-12">
						<div class="form-group">
			        		<label for="EditEmailAddress" class="">Email</label>
			        		<input type='text' class='text-input form-control' name='EditEmailAddress' value='{$merchantOwnerDetails.EmailAddress}' />
						</div>
					</div>
				</div>

				<div class="row">
					<div class="col-md-12">
						<div class="form-group">
		            	<label for="EditStatus" class="">Status</label>
		                <select name='EditStatus' class='form-control'>
		        			<option value='Active' {if $merchantOwnerDetails.Status == 'Active'}SELECTED{/if}>Active</option>
		        			<option value='InActive' {if $merchantOwnerDetails.Status == 'InActive'}SELECTED{/if}>InActive</option>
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
	</div>
</div>

<div style='position:relative;clear:both;'></div>

{include file="/core/back/viewmerchantlist.tpl"}

