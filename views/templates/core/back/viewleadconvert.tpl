<div class="content-box row" >
        				
    <div class="col-md-12">
		<h3 id='mn-subhd-h3'>Convert Lead to Client</h3>
	</div>

	<div class="content-box-content col-md-12">
		
		<div style='position:relative;' id='ClientDetails'>
			<form id='AddAClientForm' name='AddAClientForm' onsubmit='return convertLead();'>
				<input type='hidden' name='PublisherID' value='{$leadDetails.PublisherID}' />
				<input type='hidden' id='IPAddress' name='IPAddress' value='{$IPAddress}' />
				<input type='hidden' id='OrderURL' name='OrderURL' value='{$THEFULLURL}protected/lead/' />
				<input type='hidden' name='ClickID' value='{$leadDetails.ClickID}' />
				<input type='hidden' name='ReferCompanyID' value='{$leadDetails.ReferCompanyID}' /> 
				<input type='hidden' name='LandingPageID' value='{$leadDetails.LandingPageID}' />
				<input type='hidden' name='LeadID' value='{$leadID}' />
		    	
		        <div class="row">
					<div class="col-md-12">
						<div class="form-group">
		            	<label for="CampaignID" class="">Campaign</label>
		                <select class="form-control" name='CampaignID'>
		            		{foreach from=$campaignList item=myCampaign}
		            			<option value='{$myCampaign.CampaignID}'>{$myCampaign.CampaignName}</option>
			            	{/foreach}
		            	</select>
						</div>
					</div>
		        </div>
		        <div class="row">
					<div class="col-md-12">
						<div class="form-group">
	            		<label for="FirstName" class="">First Name</label>
	            		<input type='text' class='text-input' name='FirstName' value='{$leadDetails.FirstName}' />
						</div>
					</div>
		        </div>
				<div class="row">
					<div class="col-md-12">
						<div class="form-group">
	            		<label for="LastName" class="">Last Name</label>
	            		<input type='text' class='text-input' name='LastName' value='{$leadDetails.LastName}' />
						</div>
					</div>
		        </div>
				<div class="row">
					<div class="col-md-12">
						<div class="form-group">
	            		<label for="EmailAddress" class="">Email</label>
	            		<input type='text' class='text-input' name='EmailAddress' value='{$leadDetails.EmailAddress}' />
						</div>
					</div>
		        </div>
				<div class="row">
					<div class="col-md-12">
						<div class="form-group">
	            		<label for="HomePhone" class="">Home Phone</label>
	            		<input type='text' class='text-input' name='HomePhone' value='{$leadDetails.HomePhone}' />
						</div>
					</div>
		        </div>
				
				<div class="row">
					<div class="col-md-12">
						<div class="form-group">
	            		<label for="BillAddress" class="">Billing Address</label>
	            		<input type='text' class='text-input' name='BillAddress' value='{$leadDetails.BillAddress}' />
						</div>
					</div>
		        </div>
				<div class="row">
					<div class="col-md-12">
						<div class="form-group">
	            		<label for="BillCity" class="">Billing City</label>
	            		<input type='text' class='text-input' name='BillCity' value='{$leadDetails.BillCity}' />
						</div>
					</div>
		        </div>
				<div class="row">
					<div class="col-md-12">
						<div class="form-group">
	            		<label for="BillState" class="">Billing State</label>
	            		<input type='text' class='text-input' name='BillState' value='{$leadDetails.BillState}' />
						</div>
					</div>
		        </div>
				<div class="row">
					<div class="col-md-12">
						<div class="form-group">
	            		<label for="BillZip" class="">Billing Zip</label>
	            		<input type='text' class='text-input' name='BillZip' value='{$leadDetails.BillZip}' />
						</div>
					</div>
		        </div>
				<div class="row">
					<div class="col-md-12">
						<div class="form-group">
	            		<label for="BillCountry" class="">Billing Country</label>
	            		<input type='text' class='text-input' name='BillCountry' value='{$leadDetails.BillCountry}' />
						</div>
					</div>
		        </div>
				<div class="row">
					<div class="col-md-12">
						<div class="form-group">
	            		<label for="CardType" class="">Card Type</label>
	            		<select name="CardType" >
						  <option value="VISA" selected="selected">Visa</option>
						  <option value="MASTERCARD">Master Card</option>
						  <option value="DISCOVER">Discover</option>
						  <option value="AMEX">American Express</option>
						</select>
						</div>
					</div>
		        </div>
				<div class="row">
					<div class="col-md-12">
						<div class="form-group">
	            		<label for="CardNum" class="">Card Number</label>
	            		<input type='text' class='text-input' name='CardNum' autocomplete="off" value='' />
						</div>
					</div>
		        </div>
				<div class="row">
					<div class="col-md-12">
						<div class="form-group">
	            		<label for="CardCode" class="">CVV</label>
	            		<input type='text' class='text-input' name='CardCode' value='' />
						</div>
					</div>
		        </div>
				<div class="row">
					<div class="col-md-12">
						<div class="form-group">
	            		<label class="">Expiration Date</label>
	            		<select name="ExpMonth" style='width:80px !important;'>
							<option value="01">01</option>
							<option value="02">02</option>
							<option value="03">03</option>
							<option value="04">04</option>
							<option value="05">05</option>
							<option value="06">06</option>
							<option value="07">07</option>
							<option value="08">08</option>
							<option value="09">09</option>
							<option value="10">10</option>
							<option value="11">11</option>
							<option value="12">12</option>
						</select>
						<select name="ExpYear" style='width:80px !important;'>
							<option value="2011">2011</option>
							<option value="2012">2012</option>
							<option value="2013">2013</option>
							<option value="2014">2014</option>
							<option value="2015">2015</option>
							<option value="2016">2016</option>
							<option value="2017">2017</option>
							<option value="2018">2018</option>
							<option value="2019">2019</option>
							<option value="2020">2020</option>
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