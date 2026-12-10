<div class="content-box row" >
        				
    <div class="col-md-12">
		<h3 id='mn-subhd-h3'>Billing Info</h3>
	</div>

	<div class="content-box-content col-md-12">
	
		<div style='position:relative;' id='ClientBillingDetails'>

		{if $permissions.clienteditbilling == 1}
	
			<form id='EditClientBilling' name='EditClientBilling' onsubmit='return doHelper("EditClientBilling","ClientPayment","",0,"",0);'>
		    	<input type='hidden' id='Action' name='Action' value='edit' />
		    	<input type='hidden' name='ClientID' value='{$clientPaymentRecord.ClientID}' />
		    	<input type='hidden' name='ClientPaymentID' value='{$clientPaymentRecord.CD1ID}' />
		    	<input type='hidden' name='EditBillFirstName' value='{$clientPaymentRecord.BillFirstName}' />
		    	<input type='hidden' name='EditBillLastName' value='{$clientPaymentRecord.BillLastName}' />
		    	<input type='hidden' name='EditBillFullName' value='{$clientPaymentRecord.BillFullName}' />
		    	
		    	<div class="row">
					<div class="col-md-12">
						<div class="form-group">
		        		<label for="EditBillAddress1" class="">Billing Address</label>
		        		<input type='text' class='text-input form-control' name='EditBillAddress1' value='{$clientPaymentRecord.BillAddress1}' />
						</div>
					</div>
		    	</div>
						
				<div class="row">
					<div class="col-md-12">
						<div class="form-group">
		        		<label class="">City/State/Zip</label>
		        		<input type='text' class='text-input form-control form-inline' name='EditBillCity' style='width:100px !important;' value='{$clientPaymentRecord.BillCity}' />
		        		<input type='text' class='text-input form-control form-inline' name='EditBillState' style='width:100px !important;' value='{$clientPaymentRecord.BillState}' />
		        		<input type='text' class='text-input form-control form-inline' name='EditBillZip' style='width:100px !important;' value='{$clientPaymentRecord.BillZip}' />
		        	</div>
					</div>
		    	</div>
		    	<div class="row">
					<div class="col-md-12">
						<div class="form-group">
		        		<label for="EditBillCountry" class="">Billing Country</label>
		        		<input type='text' class='text-input form-control form-inline' name='EditBillCountry' value='{$clientPaymentRecord.BillCountry}' />
		        	</div>
					</div>
		    	</div>
				<div class="row">
					<div class="col-md-12">
						<div class="form-group">
		        		<label class="">Card Number</label>
		        		{$clientPaymentRecord.MaskedCard}
		        	</div>
					</div>
		    	</div>
		        <div class="row">
					<div class="col-md-12">
						<div class="form-group">
		        		<label for="CardNum" class="">Change Card Number</label>
		        		<input type='text' class='text-input form-control' name='CardNum' value='' />
		        	</div>
					</div>
		    	</div>
		        <div class="row">
					<div class="col-md-12">
						<div class="form-group">
		        		<label class="">Expiration Date</label>
		        		<input type='text' class='text-input form-control form-inline' name='EditBillExpMonth' style='width:100px !important;' value='{$clientPaymentRecord.BillExpMonth}' />
		        		<input type='text' class='text-input form-control form-inline' name='EditBillExpYear' style='width:100px !important;' value='{$clientPaymentRecord.BillExpYear}' />
		        	</div>
					</div>
		    	</div>
				<div class="row">
					<div class="col-md-12">
						<div class="form-group">
		        		<label for="EditBillCardType" class="">Card Type</label>
		        		<input type='text' class='text-input form-control' name='EditBillCardType' value='{$clientPaymentRecord.BillCardType}' />
		        	</div>
					</div>
		    	</div>
		        
		        <div class="row">
					<div class="col-md-12">
						<div class="form-group">
						<button type="submit" name="Go" class="btn btn-default btn-warning form-inline pull-right">Save</button>
						</div>
					</div>
				</div>
		        
		    </form>
	
		{else}

			<div class="row">
					<div class="col-md-12">
						<div class="form-group">
	        		<label class="">Billing Address</label>
	        		{$clientPaymentRecord.BillAddress1}
	        	</div>
					</div>
		    	</div>
			<div class="row">
					<div class="col-md-12">
						<div class="form-group">
	        		<label class="">City/State/Zip</label>
	        		{$clientPaymentRecord.BillCity}, {$clientPaymentRecord.BillState} {$clientPaymentRecord.BillZip}
	        	</div>
					</div>
		    	</div>
	    	<div class="row">
					<div class="col-md-12">
						<div class="form-group">
	        		<label class="">Billing Country</label>
	        		{$clientPaymentRecord.BillCountry}
	        	</div>
					</div>
		    	</div>
			<div class="row">
					<div class="col-md-12">
						<div class="form-group">
	        		<label class="">Card Number</label>
	        		{$clientPaymentRecord.MaskedCard}
	        	</div>
					</div>
		    	</div>
	        <div class="row">
					<div class="col-md-12">
						<div class="form-group">
	        		<label class="">Expiration Date</label>
	        		{$clientPaymentRecord.BillExpMonth}/{$clientPaymentRecord.BillExpYear}
	        	</div>
					</div>
		    	</div>
			<div class="row">
					<div class="col-md-12">
						<div class="form-group">
	        		<label class="">Card Type</label>
	        		{$clientPaymentRecord.BillCardType}
	        	</div>
					</div>
		    	</div>

		{/if}
		</div>
	</div>
</div>