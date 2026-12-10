<div class="content-box row" >
        				
    <div class="col-md-12">
		<h3 id='mn-subhd-h3'>View/Edit Client ({$clientDetails.ClientID}) - <a href='{$THEFULLURL}protected/client/&back=1'>Back to Search</a></h3>
	</div>

	<div class="content-box-content col-md-12">

		<form id='ViewClient' name='ViewClient'>
			<input type='hidden' id='Action' name='Action' value='view' />
			<input type='hidden' id='ClientID' name='ClientID' value='{$clientDetails.ClientID}' />
		</form>
		<div style='position:relative;' id='ClientDetails'>
			<form id='EditClient' name='EditClient' onsubmit='return doHelper("EditClient","Client","",0,"",0);'>
		    	<input type='hidden' id='Action' name='Action' value='edit' />
		    	<input type='hidden' name='ClientID' value='{$clientDetails.ClientID}' />
		    	
		    	<div class="row">
					<div class="col-md-12">
						<div class="form-group">
		        		<label for="EditFirstName" class="">First Name</label>
		        		<input type='text' class='text-input form-control' name='EditFirstName' value='{$clientDetails.FirstName}' />
						</div>
					</div>
		    	</div>
				<div class="row">
					<div class="col-md-12">
						<div class="form-group">
		        		<label for="EditLastName" class="">Last Name</label>
		        		<input type='text' class='text-input form-control' name='EditLastName' value='{$clientDetails.LastName}' />
		        	</div>
					</div>
		    	</div>
				<div class="row">
					<div class="col-md-12">
						<div class="form-group">
		        		<label for="EditEmailAddress" class="">Email</label>
		        		<input type='text' class='text-input form-control' name='EditEmailAddress' value='{$clientDetails.EmailAddress}' />
		        	</div>
					</div>
		    	</div>
		    	<div class="row">
					<div class="col-md-12">
						<div class="form-group">
		        		<label for="EditHomePhone" class="">Home Phone</label>
		        		<input type='text' class='text-input form-control' name='EditHomePhone' value='{$clientDetails.HomePhone}' />
		        	</div>
					</div>
		    	</div>
				<div class="row">
					<div class="col-md-12">
						<div class="form-group">
		        		<label for="EditWorkPhone" class="">Work Phone</label>
		        		<input type='text' class='text-input form-control' name='EditWorkPhone' value='{$clientDetails.WorkPhone}' />
		        	</div>
					</div>
		    	</div>
				<div class="row">
					<div class="col-md-12">
						<div class="form-group">
		        		<label for="EditCellPhone" class="">Cell Phone</label>
		        		<input type='text' class='text-input form-control' name='EditCellPhone' value='{$clientDetails.CellPhone}' />
		        	</div>
					</div>
		    	</div>
		        <div class="row">
					<div class="col-md-12">
						<div class="form-group">
		        		<label for="EditShippingAddress1" class="">Shipping Address</label>
		        		<input type='text' class='text-input form-control' name='EditShippingAddress1' value='{$clientDetails.ShippingAddress1}' />
		        	</div>
					</div>
		    	</div>
		        <div class="row">
					<div class="col-md-12">
						<div class="form-group">
		        		<label class="">Shipping City/State/Zip</label>
		        		<input type='text' class='text-input form-control form-inline' name='EditShippingCity' style='width:100px !important;' value='{$clientDetails.ShippingCity}' />
		        		<input type='text' class='text-input form-control form-inline' name='EditShippingState' style='width:100px !important;' value='{$clientDetails.ShippingState}' />
		        		<input type='text' class='text-input form-control form-inline' name='EditShippingZip' style='width:100px !important;' value='{$clientDetails.ShippingZip}' />
		        	</div>
					</div>
		    	</div>
		        <div class="row">
					<div class="col-md-12">
						<div class="form-group">
		        		<label for="EditShippingCountry" class="">Shipping Country</label>
		        		<input type='text' class='text-input form-control' name='EditShippingCountry' value='{$clientDetails.ShippingCountry}' />
		        	</div>
					</div>
		    	</div>
				<div class="row">
					<div class="col-md-12">
						<div class="form-group">
						<label for="EditCSUserID" class="">Assigned Representative</label>
						<select class="form-control" name="EditCSUserID">
							<option value='0'>None</option>
							{foreach from=$coUserList item=myUser}
								<option {if $myUser.UserID == $clientDetails.CSUserID}SELECTED{/if} value='{$myUser.UserID}'>{$myUser.FirstName} {$myUser.LastName}</option>
							{/foreach}
						</select>
					</div>
					</div>
		    	</div>
		        <div class="row">
					<div class="col-md-12">
						<div class="form-group">
		        		<label class="">IP Address</label>
		        		{$clientDetails.IPAddress}
		        	</div>
					</div>
		    	</div>
		        <div class="row">
					<div class="col-md-12">
						<div class="form-group">
		        		<label class="">Signup Date</label>
		        		{$clientDetails.CreatedDate}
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
		
{include file="/core/back/viewclientfieldlist.tpl"}

<div style='position:relative;clear:both;'></div>

{include file="/core/back/viewclientpaymentrecord.tpl"}

<div style='position:relative;clear:both;'></div>

{include file="/core/back/viewclientcampaignlist.tpl"}

{include file="/core/back/viewclientnotelist.tpl"}

{include file="/core/back/viewclienttodolist.tpl"}

{include file="/core/back/viewclientinvoicelist.tpl"}

{include file="/core/back/viewclientactivitylist.tpl"}