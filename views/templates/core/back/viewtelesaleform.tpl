<div class='page_head'>Telesale</div>
<div style='position:relative;float:left;width:500px;height:20px;'></div>
<div style='position:relative;float:left;width:250px;'>
	First Name* :<br /> 
	<input name="FirstName" maxlength="42" value="{$clientDetails.FirstName}" class='textbox'>
</div>
<div style='position:relative;float:left;width:250px;'>
	Last Name* :<br />
	<input name="LastName" maxlength="42" value="{$clientDetails.LastName}" class='textbox'>
</div>
<div style='position:relative;float:left;width:500px;height:20px;'></div>
<div style='position:relative;float:left;width:250px;'>
	Phone Number* :<br />
	<input name="HomePhone" maxlength="38" value="{$clientDetails.HomePhone}"  class='textbox'>
</div>
<div style='position:relative;float:left;width:250px;'>
	Email* :<br />
	<input name="EmailAddress" maxlength="100" value="{$clientDetails.EmailAddress}" class='textbox'>
</div>
<div style='position:relative;float:left;width:500px;height:20px;'></div>
<div style='position:relative;float:left;width:250px;'>
	Address* :<br />
	<input name="BillAddress" maxlength="42" value="{$clientPaymentRecord.BillAddress1}" class='textbox'>
</div>
<div style='position:relative;float:left;width:250px;'>
	City* :<br />
	<input name="BillCity" maxlength="44" value="{$clientPaymentRecord.BillCity}" class='textbox'>
</div>
<div style='position:relative;float:left;width:500px;height:20px;'></div>
<div style='position:relative;float:left;width:250px;'>
	State* :<br />
			<select name='BillState'>
			<option value="" >--Please select--</option>
			<option value="AL" {if $clientPaymentRecord.BillState == 'AL'}SELECTED{/if}>Alabama</option>
			<option value="AK" {if $clientPaymentRecord.BillState == 'AK'}SELECTED{/if}>Alaska</option>
			<option value="AZ" {if $clientPaymentRecord.BillState == 'AZ'}SELECTED{/if}>Arizona</option>
			<option value="AR" {if $clientPaymentRecord.BillState == 'AR'}SELECTED{/if}>Arkansas</option>
			<option value="CA" {if $clientPaymentRecord.BillState == 'CA'}SELECTED{/if}>California</option>
			<option value="CO" {if $clientPaymentRecord.BillState == 'CO'}SELECTED{/if}>Colorado</option>
			<option value="CT" {if $clientPaymentRecord.BillState == 'CT'}SELECTED{/if}>Connecticut</option>
			<option value="DE" {if $clientPaymentRecord.BillState == 'DE'}SELECTED{/if}>Delaware</option>
			<option value="DC" {if $clientPaymentRecord.BillState == 'DC'}SELECTED{/if}>Dist of Columbia</option>
			<option value="FL" {if $clientPaymentRecord.BillState == 'FL'}SELECTED{/if}>Florida</option>
			<option value="GA" {if $clientPaymentRecord.BillState == 'GA'}SELECTED{/if}>Georgia</option>
			<option value="HI" {if $clientPaymentRecord.BillState == 'HI'}SELECTED{/if}>Hawaii</option>
			<option value="ID" {if $clientPaymentRecord.BillState == 'ID'}SELECTED{/if}>Idaho</option>
			<option value="IL" {if $clientPaymentRecord.BillState == 'IL'}SELECTED{/if}>Illinois</option>
			<option value="IN" {if $clientPaymentRecord.BillState == 'IN'}SELECTED{/if}>Indiana</option>
			<option value="IA" {if $clientPaymentRecord.BillState == 'IA'}SELECTED{/if}>Iowa</option>
			<option value="KS" {if $clientPaymentRecord.BillState == 'KS'}SELECTED{/if}>Kansas</option>
			<option value="KY" {if $clientPaymentRecord.BillState == 'KY'}SELECTED{/if}>Kentucky</option>
			<option value="LA" {if $clientPaymentRecord.BillState == 'LA'}SELECTED{/if}>Louisiana</option>
			<option value="ME" {if $clientPaymentRecord.BillState == 'ME'}SELECTED{/if}>Maine</option>
			<option value="MD" {if $clientPaymentRecord.BillState == 'MD'}SELECTED{/if}>Maryland</option>
			<option value="MA" {if $clientPaymentRecord.BillState == 'MA'}SELECTED{/if}>Massachusetts</option>
			<option value="MI" {if $clientPaymentRecord.BillState == 'MI'}SELECTED{/if}>Michigan</option>
			<option value="MN" {if $clientPaymentRecord.BillState == 'MN'}SELECTED{/if}>Minnesota</option>
			<option value="MS" {if $clientPaymentRecord.BillState == 'MS'}SELECTED{/if}>Mississippi</option>
			<option value="MO" {if $clientPaymentRecord.BillState == 'MO'}SELECTED{/if}>Missouri</option>
			<option value="MT" {if $clientPaymentRecord.BillState == 'MT'}SELECTED{/if}>Montana</option>
			<option value="NE" {if $clientPaymentRecord.BillState == 'NE'}SELECTED{/if}>Nebraska</option>
			<option value="NV" {if $clientPaymentRecord.BillState == 'NV'}SELECTED{/if}>Nevada</option>
			<option value="NH" {if $clientPaymentRecord.BillState == 'NH'}SELECTED{/if}>New Hampshire</option>
			<option value="NJ" {if $clientPaymentRecord.BillState == 'NJ'}SELECTED{/if}>New Jersey</option>
			<option value="NM" {if $clientPaymentRecord.BillState == 'NM'}SELECTED{/if}>New Mexico</option>
			<option value="NY" {if $clientPaymentRecord.BillState == 'NY'}SELECTED{/if}>New York</option>
			<option value="NC" {if $clientPaymentRecord.BillState == 'NC'}SELECTED{/if}>North Carolina</option>
			<option value="ND" {if $clientPaymentRecord.BillState == 'ND'}SELECTED{/if}>North Dakota</option>
			<option value="OH" {if $clientPaymentRecord.BillState == 'OH'}SELECTED{/if}>Ohio</option>
			<option value="OK" {if $clientPaymentRecord.BillState == 'OK'}SELECTED{/if}>Oklahoma</option>
			<option value="OR" {if $clientPaymentRecord.BillState == 'OR'}SELECTED{/if}>Oregon</option>
			<option value="PA" {if $clientPaymentRecord.BillState == 'PA'}SELECTED{/if}>Pennsylvania</option>
			<option value="RI" {if $clientPaymentRecord.BillState == 'RI'}SELECTED{/if}>Rhode Island</option>
			<option value="SC" {if $clientPaymentRecord.BillState == 'SC'}SELECTED{/if}>South Carolina</option>
			<option value="SD" {if $clientPaymentRecord.BillState == 'SD'}SELECTED{/if}>South Dakota</option>
			<option value="TN" {if $clientPaymentRecord.BillState == 'TN'}SELECTED{/if}>Tennessee</option>
			<option value="TX" {if $clientPaymentRecord.BillState == 'TX'}SELECTED{/if}>Texas</option>
			<option value="UT" {if $clientPaymentRecord.BillState == 'UT'}SELECTED{/if}>Utah</option>
			<option value="VT" {if $clientPaymentRecord.BillState == 'VT'}SELECTED{/if}>Vermont</option>
			<option value="VA" {if $clientPaymentRecord.BillState == 'VA'}SELECTED{/if}>Virginia</option>
			<option value="WA" {if $clientPaymentRecord.BillState == 'WA'}SELECTED{/if}>Washington</option>
			<option value="WV" {if $clientPaymentRecord.BillState == 'WV'}SELECTED{/if}>West Virginia</option>
			<option value="WI" {if $clientPaymentRecord.BillState == 'WI'}SELECTED{/if}>Wisconsin</option>
			<option value="WY" {if $clientPaymentRecord.BillState == 'WY'}SELECTED{/if}>Wyoming</option>
			</select> 
</div>
<div style='position:relative;float:left;width:250px;'>
	Zip* :<br />
	<input name="BillZip" maxlength="50" value="{$clientPaymentRecord.BillZip}" class='textbox'> 
</div>
<div style='position:relative;float:left;width:500px;height:20px;'></div>
	<div style='position:relative;float:left;width:250px;'>
		Card Number* :<br />
	<input name="CardNum" id="CardNum" value='{$clientPaymentRecord.CardNum}'  maxlength="16" autocomplete="off" class='textbox'>
	</div>
	<div style='position:relative;float:left;width:250px;'>
		Card Company* :<br />
	<select name="CardType" >
	  <option value="VISA" {if $clientPaymentRecord.BillCardType == 'VISA'}SELECTED{/if}>Visa</option>
	  <option value="MASTERCARD" {if $clientPaymentRecord.BillCardType == 'MASTERCARD'}SELECTED{/if}>Master Card</option>
	</select>
</div>
<div style='position:relative;float:left;width:500px;height:20px;'></div>
<div style='position:relative;float:left;width:500px;'>
	Expiration Date* :<br />
			<select name="ExpMonth" style='width:80px;'>
				<option value="01" {if $clientPaymentRecord.BillExpMonth == '01'}SELECTED{/if}>01</option>
				<option value="02" {if $clientPaymentRecord.BillExpMonth == '02'}SELECTED{/if}>02</option>
				<option value="03" {if $clientPaymentRecord.BillExpMonth == '03'}SELECTED{/if}>03</option>
				<option value="04" {if $clientPaymentRecord.BillExpMonth == '04'}SELECTED{/if}>04</option>
				<option value="05" {if $clientPaymentRecord.BillExpMonth == '05'}SELECTED{/if}>05</option>
				<option value="06" {if $clientPaymentRecord.BillExpMonth == '06'}SELECTED{/if}>06</option>
				<option value="07" {if $clientPaymentRecord.BillExpMonth == '07'}SELECTED{/if}>07</option>
				<option value="08" {if $clientPaymentRecord.BillExpMonth == '08'}SELECTED{/if}>08</option>
				<option value="09" {if $clientPaymentRecord.BillExpMonth == '09'}SELECTED{/if}>09</option>
				<option value="10" {if $clientPaymentRecord.BillExpMonth == '10'}SELECTED{/if}>10</option>
				<option value="11" {if $clientPaymentRecord.BillExpMonth == '11'}SELECTED{/if}>11</option>
				<option value="12" {if $clientPaymentRecord.BillExpMonth == '12'}SELECTED{/if}>12</option>
			</select>
			<select name="ExpYear" style='width:80px;'>
				<option value="2011" {if $clientPaymentRecord.BillExpYear == '2011'}SELECTED{/if}>2011</option>
				<option value="2012" {if $clientPaymentRecord.BillExpYear == '2012'}SELECTED{/if}>2012</option>
				<option value="2013" {if $clientPaymentRecord.BillExpYear == '2013'}SELECTED{/if}>2013</option>
				<option value="2014" {if $clientPaymentRecord.BillExpYear == '2014'}SELECTED{/if}>2014</option>
				<option value="2015" {if $clientPaymentRecord.BillExpYear == '2015'}SELECTED{/if}>2015</option>
				<option value="2016" {if $clientPaymentRecord.BillExpYear == '2016'}SELECTED{/if}>2016</option>
				<option value="2017" {if $clientPaymentRecord.BillExpYear == '2017'}SELECTED{/if}>2017</option>
				<option value="2018" {if $clientPaymentRecord.BillExpYear == '2018'}SELECTED{/if}>2018</option>
				<option value="2019" {if $clientPaymentRecord.BillExpYear == '2019'}SELECTED{/if}>2019</option>
				<option value="2020" {if $clientPaymentRecord.BillExpYear == '2020'}SELECTED{/if}>2020</option>
			</select>
</div>
	<div style='clear:both;'></div>
		

<br />
<div id='load_btn'>
<input class="rushbutton" value="Submit" id="rush" name="continue" type="submit" ><br />
</div>