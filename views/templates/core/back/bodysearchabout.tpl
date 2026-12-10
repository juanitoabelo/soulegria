{include file="/core/back/backheader.tpl"}
	{strip}
	
	<div class="row" style='margin-bottom:0px;padding-left:35px;'>
		<div class="col-md-12">
			<h3 id='mn-subhd-h3'>
				{if $subPage == 'description'}
					Marketing Statement
				{elseif $subPage == 'staff'}
					Staff
				{elseif $subPage == 'insurance'}
					Finances
				{elseif $subPage == 'clientfocus'}
					Client Focus
				{else}
					About My Company
				{/if}
			</h3>
		</div>
		<div class="col-md-11" style='font-size:13px;'>
		
			{if $subPage == 'insurance'}
				Please complete the following information concerning finances  
			{/if}
			{if $subPage == 'description'}
				Depending upon who asks you what you do for a living, you might have one of several different responses. This is your opportunity to provide the definitive explanation for who you are. You have the chance to brand yourself however you would like others to see you. You can talk about your professional vision, how and why you got started, or where you want to go. Here you can explain your professional values and state your commitment to your practice. We recommend you focus on your potential client's needs, the factors that make you unique, and how you can help.
			{/if}
			{if $subPage == 'staff'}
				Your staff page is a place for you to paint a bigger picture of what your practice or program really is by talking about the individuals who work for your organization.
			{/if}
		
		</div>
	</div>
	

	
	<div id="outer_2" style='padding:35px;'>
	
		<form id='EditListing' name='EditListing' onsubmit='return doHelper("EditListing","SearchListing","",0,"",0);'>
    		<input type='hidden' id='Action' name='Action' value='editprofile' />
    		<input type='hidden' name='SearchListingID' value='{$listingDetails.SearchListingID}' />
		
    		{if $subPage == 'description'}
    		
    			<div class="row">
					<div class="col-md-12">
						<div class="form-group">
							
							<textarea name='EditListingDesc' id='EditListingDesc' class='tinymce form-control' style='height:300px;'>{$listingDetails.ListingDesc}</textarea>
						</div>
					</div>
				</div>
				
				
			
			{elseif $subPage == 'staff'}
			
				<div class="row">
					<div class="col-md-12">
						<div class="form-group">
							<label for="EditStaff" class="">Talk about your staff here</label>
							<textarea name='EditStaff' id='EditStaff' class='tinymce form-control' style='height:300px;'>{$listingDetails.Staff}</textarea>
						</div>
					</div>
				</div>
			
			{elseif $subPage == 'insurance'}
				<input type='hidden' name='EditAcceptACH' id='EditAcceptACH' value='{$listingDetails.AcceptACH}' />
				<input type='hidden' name='EditAcceptAmex' id='EditAcceptAmex' value='{$listingDetails.AcceptAmex}' />
				<input type='hidden' name='EditAcceptCash' id='EditAcceptCash' value='{$listingDetails.AcceptCash}' />
				<input type='hidden' name='EditAcceptCheck' id='EditAcceptCheck' value='{$listingDetails.AcceptCheck}' />
				<input type='hidden' name='EditAcceptDiscover' id='EditAcceptDiscover' value='{$listingDetails.AcceptDiscover}' />
				<input type='hidden' name='EditAcceptMastercard' id='EditAcceptMastercard' value='{$listingDetails.AcceptMastercard}' />
				<input type='hidden' name='EditAcceptVisa' id='EditAcceptVisa' value='{$listingDetails.AcceptVisa}' />
				<input type='hidden' name='EditAcceptPaypal' id='EditAcceptPaypal' value='{$listingDetails.AcceptPaypal}' />
				<input type='hidden' name='EditAcceptWire' id='EditAcceptWire' value='{$listingDetails.AcceptWire}' />
				
				<div class="row">
					<div class="col-md-12">
						<div class="form-group">
							<label for="EditIsSlidingScale" class=""><b>Do you accept sliding scale payments?</b></label>
			        		<select name="EditIsSlidingScale" class="form-control">
			        			<option {if $listingDetails.IsSlidingScale == '0'}SELECTED{/if} value="0">No</option>
			        			<option {if $listingDetails.IsSlidingScale == '1'}SELECTED{/if} value="1">Yes</option>
			        		</select>
						</div>
					</div>
				</div>
				
				<div class="row">
					<div class="col-md-12">
						<div class="form-group">
							<label for="EditFreeInitial" class=""><b>Do you offer free initial face to face consultations?</b></label>
			        		<select name="EditFreeInitial" class="form-control">
			        			<option {if $listingDetails.FreeInitial == '0'}SELECTED{/if} value="0">No</option>
			        			<option {if $listingDetails.FreeInitial == '1'}SELECTED{/if} value="1">Yes</option>
			        		</select>
						</div>
					</div>
				</div>
				
				<div class="row">
					<div class="col-md-12">
						<div class="form-group">
							<label for="EditFreePhone" class=""><b>Do you offer free phone consultations?</b></label>
			        		<select name="EditFreePhone" class="form-control">
			        			<option {if $listingDetails.FreePhone == '0'}SELECTED{/if} value="0">No</option>
			        			<option {if $listingDetails.FreePhone == '1'}SELECTED{/if} value="1">Yes</option>
			        		</select>
						</div>
					</div>
				</div>
				
				<div class="row">
					<div class="col-md-12">
						<div class="form-group">
							<label class=""><b>I accept the following payment methods</b></label>
						</div>
					</div>
				</div>
				
				<div class="row">
					<div class="col-md-4">
						<div class="form-group" style='font-size:12px;margin-top:0px;margin-bottom:0px;'>
							<input type='checkbox' class='' onclick="{literal}if($('#selAcceptACH').attr('checked')) { $('#EditAcceptACH').val(1); } else { $('#EditAcceptACH').val(0); }{/literal}" id='selAcceptACH' name='selAcceptACH' {if $listingDetails.AcceptACH == 1}CHECKED{/if} /> ACH Bank Transfer
						</div>
					</div>
					<div class="col-md-4">
						<div class="form-group" style='font-size:12px;margin-top:0px;margin-bottom:0px;'>
							<input type='checkbox' class='' onclick="{literal}if($('#selAcceptAmex').attr('checked')) { $('#EditAcceptAmex').val(1); } else { $('#EditAcceptAmex').val(0); }{/literal}" id='selAcceptAmex' name='selAcceptAmex' {if $listingDetails.AcceptAmex == 1}CHECKED{/if} /> American Express
						</div>
					</div>
					<div class="col-md-4">
						<div class="form-group" style='font-size:12px;margin-top:0px;margin-bottom:0px;'>
							<input type='checkbox' class='' onclick="{literal}if($('#selAcceptCash').attr('checked')) { $('#EditAcceptCash').val(1); } else { $('#EditAcceptCash').val(0); }{/literal}" id='selAcceptCash' name='selAcceptCash' {if $listingDetails.AcceptCash == 1}CHECKED{/if} /> Cash
						</div>
					</div>
					<div class="col-md-4">
						<div class="form-group" style='font-size:12px;margin-top:0px;margin-bottom:0px;'>
							<input type='checkbox' class='' onclick="{literal}if($('#selAcceptCheck').attr('checked')) { $('#EditAcceptCheck').val(1); } else { $('#EditAcceptCheck').val(0); }{/literal}" id='selAcceptCheck' name='selAcceptCheck' {if $listingDetails.AcceptCheck == 1}CHECKED{/if} /> Check
						</div>
					</div>
					<div class="col-md-4">
						<div class="form-group" style='font-size:12px;margin-top:0px;margin-bottom:0px;'>
							<input type='checkbox' class='' onclick="{literal}if($('#selAcceptDiscover').attr('checked')) { $('#EditAcceptDiscover').val(1); } else { $('#EditAcceptDiscover').val(0); }{/literal}" id='selAcceptDiscover' name='selAcceptDiscover' {if $listingDetails.AcceptDiscover == 1}CHECKED{/if} /> Discover
						</div>
					</div>
					<div class="col-md-4">
						<div class="form-group" style='font-size:12px;margin-top:0px;margin-bottom:0px;'>
							<input type='checkbox' class='' onclick="{literal}if($('#selAcceptMastercard').attr('checked')) { $('#EditAcceptMastercard').val(1); } else { $('#EditAcceptMastercard').val(0); }{/literal}" id='selAcceptMastercard' name='selAcceptMastercard' {if $listingDetails.AcceptMastercard == 1}CHECKED{/if} /> Mastercard
						</div>
					</div>
					<div class="col-md-4">
						<div class="form-group" style='font-size:12px;margin-top:0px;margin-bottom:0px;'>
							<input type='checkbox' class='' onclick="{literal}if($('#selAcceptVisa').attr('checked')) { $('#EditAcceptVisa').val(1); } else { $('#EditAcceptVisa').val(0); }{/literal}" id='selAcceptVisa' name='selAcceptVisa' {if $listingDetails.AcceptVisa == 1}CHECKED{/if} /> Visa
						</div>
					</div>
					<div class="col-md-4">
						<div class="form-group" style='font-size:12px;margin-top:0px;margin-bottom:0px;'>
							<input type='checkbox' class='' onclick="{literal}if($('#selAcceptPaypal').attr('checked')) { $('#EditAcceptPaypal').val(1); } else { $('#EditAcceptPaypal').val(0); }{/literal}" id='selAcceptPaypal' name='selAcceptPaypal' {if $listingDetails.AcceptPaypal == 1}CHECKED{/if} /> Paypal
						</div>
					</div>
					<div class="col-md-4">
						<div class="form-group" style='font-size:12px;margin-top:0px;margin-bottom:0px;'>
							<input type='checkbox' class='' onclick="{literal}if($('#selAcceptWire').attr('checked')) { $('#EditAcceptWire').val(1); } else { $('#EditAcceptWire').val(0); }{/literal}" id='selAcceptWire' name='selAcceptWire' {if $listingDetails.AcceptWire == 1}CHECKED{/if} /> Wire Transfer
						</div>
					</div>
				</div>
				
				<div class="row">
				<div class="col-md-12">
					<h3 id='mn-subhd-h3' >
						Insurance
					</h3>
				</div>
				</div>
				
				<div class="row">
					<div class="col-md-12">
						<div class="form-group">
							<label for="EditAcceptInsurance" class=""><b>Do you accept some insurance plans?</b></label>
			        		<select name="EditAcceptInsurance" class="form-control">
			        			<option {if $listingDetails.AcceptInsurance == '0'}SELECTED{/if} value="0">No</option>
			        			<option {if $listingDetails.AcceptInsurance == '1'}SELECTED{/if} value="1">Yes</option>
			        		</select>
						</div>
					</div>
				</div>
				
				<div class="row">
					<div class="col-md-12">
						<div class="form-group">
							<label class=""><b>Insurance Provider</b><br />If you accept some insurance plans, please tell us the companies you are credentialed or in network with.<br /><span style='color:red;'>(Check the maximum of 15)</span></label>
						</div>
					</div>
				</div>
				
				<div class="row">
					
				{foreach from=$insuranceList key=InsName item=IsIns}
				
					<div class="col-md-4">
						<div class="form-group" style='font-size:10px;margin-top:0px;margin-bottom:0px;'>
							<input type='checkbox' class='' id='selIns{$InsName}' name='selIns{$InsName}' {if $IsIns == 1}CHECKED{/if} /> {$InsName}
						</div>
					</div>
				
				{/foreach}
				
				</div>
				
				<div class="row">
					<div class="col-md-12">
						<div class="form-group" style='margin-top:20px;'>
							<label for="EditAcceptOON" class=""><b>Out of Network</b><br />I accept clients claiming on their OON benefits</label>
			        		<select name="EditAcceptOON" class="form-control">
			        			<option {if $listingDetails.AcceptOON == '0'}SELECTED{/if} value="0">No</option>
			        			<option {if $listingDetails.AcceptOON == '1'}SELECTED{/if} value="1">Yes</option>
			        		</select>
						</div>
					</div>
				</div>

				<div class="row">
					<div class="col-md-12">
						<div class="form-group">
							<label for="EditHasMalpractice" class=""><b>Do you have Malpractice Insurance?</b></label>
			        		<select name="EditHasMalpractice" class="form-control">
			        			<option {if $listingDetails.HasMalpractice == '0'}SELECTED{/if} value="0">No</option>
			        			<option {if $listingDetails.HasMalpractice == '1'}SELECTED{/if} value="1">Yes</option>
			        		</select>
						</div>
					</div>
				</div>
							
			{elseif $subPage == 'clientfocus'}
				<input type='hidden' name='EditAgeChildren' id='EditAgeChildren' value='{$listingDetails.AgeChildren}' />
				<input type='hidden' name='EditAgePreteen' id='EditAgePreteen' value='{$listingDetails.AgePreteen}' />
				<input type='hidden' name='EditAgeTeen' id='EditAgeTeen' value='{$listingDetails.AgeTeen}' />
				<input type='hidden' name='EditAgeAdult' id='EditAgeAdult' value='{$listingDetails.AgeAdult}' />
				<input type='hidden' name='EditAgeElderly' id='EditAgeElderly' value='{$listingDetails.AgeElderly}' />
				<input type='hidden' name='EditAgeToddler' id='EditAgeToddler' value='{$listingDetails.AgeToddler}' />
				
				<input type='hidden' name='EditClientEthnicity1' id='EditClientEthnicity1' value='{$listingDetails.ClientEthnicity1}' />
				<input type='hidden' name='EditClientEthnicity2' id='EditClientEthnicity2' value='{$listingDetails.ClientEthnicity2}' />
	
				
				<div class="row">
					<div class="col-md-12">
						<div class="form-group">
							<label  class=""><b>Age Specialty</b><br /><span style='color:red;'>(Check as many as you like)</span></label>
						</div>
					</div>
				</div>
				
				<div class="row">
					<div class="col-md-4">
						<div class="form-group" style='font-size:12px;margin-top:0px;margin-bottom:0px;'>
							<input type='checkbox' class='' onclick="{literal}if($('#selAgeTeen').attr('checked')) { $('#EditAgeTeen').val(1); } else { $('#EditAgeTeen').val(0); }{/literal}" id='selAgeTeen' name='selAgeTeen' {if $listingDetails.AgeTeen == 1}CHECKED{/if} /> Adolescents / Teenagers (14-19)
						</div>
					</div>
					<div class="col-md-4">
						<div class="form-group" style='font-size:12px;margin-top:0px;margin-bottom:0px;'>
							<input type='checkbox' class='' onclick="{literal}if($('#selAgeChildren').attr('checked')) { $('#EditAgeChildren').val(1); } else { $('#EditAgeChildren').val(0); }{/literal}" id='selAgeChildren' name='selAgeChildren' {if $listingDetails.AgeChildren == 1}CHECKED{/if} /> Children (6-10)
						</div>
					</div>
					<div class="col-md-4">
						<div class="form-group" style='font-size:12px;margin-top:0px;margin-bottom:0px;'>
							<input type='checkbox' class='' onclick="{literal}if($('#selAgePreteen').attr('checked')) { $('#EditAgePreteen').val(1); } else { $('#EditAgePreteen').val(0); }{/literal}" id='selAgePreteen' name='selAgePreteen' {if $listingDetails.AgePreteen == 1}CHECKED{/if} /> Preteen / Tweens (11-13)
						</div>
					</div>
					<div class="col-md-4">
						<div class="form-group" style='font-size:12px;margin-top:0px;margin-bottom:0px;'>
							<input type='checkbox' class='' onclick="{literal}if($('#selAgeAdult').attr('checked')) { $('#EditAgeAdult').val(1); } else { $('#EditAgeAdult').val(0); }{/literal}" id='selAgeAdult' name='selAgeAdult' {if $listingDetails.AgeAdult == 1}CHECKED{/if} /> Adults
						</div>
					</div>
					<div class="col-md-4">
						<div class="form-group" style='font-size:12px;margin-top:0px;margin-bottom:0px;'>
							<input type='checkbox' class='' onclick="{literal}if($('#selAgeElderly').attr('checked')) { $('#EditAgeElderly').val(1); } else { $('#EditAgeElderly').val(0); }{/literal}" id='selAgeElderly' name='selAgeElderly' {if $listingDetails.AgeElderly == 1}CHECKED{/if} /> Elderly (65+) 
						</div>
					</div>
					<div class="col-md-4">
						<div class="form-group" style='font-size:12px;margin-top:0px;margin-bottom:0px;'>
							<input type='checkbox' class='' onclick="{literal}if($('#selAgeToddler').attr('checked')) { $('#EditAgeToddler').val(1); } else { $('#EditAgeToddler').val(0); }{/literal}" id='selAgeToddler' name='selAgeToddler' {if $listingDetails.AgeToddler == 1}CHECKED{/if} /> Toddlers / Preschoolers (0-6)
						</div>
					</div>
				</div>
				
				<div class="row">
					<div class="col-md-12">
						<div class="form-group" style='margin-top:20px;'>
							<label for="EditClientGender" class=""><b>Client's Gender</b><br /><span>(Select your preference)</span></label>
			        		<select name="EditClientGender" class='form-control'>
			        			<option {if $listingDetails.ClientGender == 'All'}SELECTED{/if} value="All">All</option>
			        			<option {if $listingDetails.ClientGender == 'Male'}SELECTED{/if} value="Male">Male</option>
			        			<option {if $listingDetails.ClientGender == 'Female'}SELECTED{/if} value="Female">Female</option>
			        		</select>
						</div>
					</div>
				</div>
				
				<div class="row">
					<div class="col-md-12">
						<div class="form-group">
							<label for="EditReligion" class=""><b>Religious Orientation</b><br />Do you offer special insight for clients of the following religion?</label>
							<input type='text' class='text-input form-control' name='EditReligion' value='{$listingDetails.Religion}' />
						</div>
					</div>
				</div>
				
				<div class="row">
					<div class="col-md-12">
						<div class="form-group">
							<label class=""><b>Ethnicicty of Your Clients</b><br /><span >Do you offer special insight for clients of the following ethnicity?</span><br /><span style='color:red;'>(Check the maximum of 2)</span></label>
						</div>
					</div>
				</div>
				
				<div class="row">
					<div class="col-md-4">
						<div class="form-group" style='font-size:12px;margin-top:0px;margin-bottom:0px;'>
							<input type='checkbox' class='' onclick="ethinicitySel();" id='selEthAfrican' name='selEthAfrican' {if $listingDetails.ClientEthnicity1 == 'African American'}CHECKED{/if}{if $listingDetails.ClientEthnicity2 == 'African American'}CHECKED{/if} /> African American
						</div>
					</div>
					<div class="col-md-4">
						<div class="form-group" style='font-size:12px;margin-top:0px;margin-bottom:0px;'>
							<input type='checkbox' class='' onclick="ethinicitySel();" id='selEthLatino' name='selEthLatino' {if $listingDetails.ClientEthnicity1 == 'Latino'}CHECKED{/if}{if $listingDetails.ClientEthnicity2 == 'Latino'}CHECKED{/if} /> Latino
						</div>
					</div>
					<div class="col-md-4">
						<div class="form-group" style='font-size:12px;margin-top:0px;margin-bottom:0px;'>
							<input type='checkbox' class='' onclick="ethinicitySel();" id='selEthPacific' name='selEthPacific' {if $listingDetails.ClientEthnicity1 == 'Pacific Islander'}CHECKED{/if}{if $listingDetails.ClientEthnicity2 == 'Pacific Islander'}CHECKED{/if} /> Pacific Islander
						</div>
					</div>
					<div class="col-md-4">
						<div class="form-group" style='font-size:12px;margin-top:0px;margin-bottom:0px;'>
							<input type='checkbox' class='' onclick="ethinicitySel();" id='selEthAsian' name='selEthAsian' {if $listingDetails.ClientEthnicity1 == 'Asian'}CHECKED{/if}{if $listingDetails.ClientEthnicity2 == 'Asian'}CHECKED{/if} /> Asian
						</div>
					</div>
					<div class="col-md-4">
						<div class="form-group" style='font-size:12px;margin-top:0px;margin-bottom:0px;'>
							<input type='checkbox' class='' onclick="ethinicitySel();" id='selEthNative' name='selEthNative' {if $listingDetails.ClientEthnicity1 == 'Native American'}CHECKED{/if}{if $listingDetails.ClientEthnicity2 == 'Native American'}CHECKED{/if} /> Native American 
						</div>
					</div>
					<div class="col-md-4">
						<div class="form-group" style='font-size:12px;margin-top:0px;margin-bottom:0px;'>
							<input type='checkbox' class='' onclick="ethinicitySel();" id='selEthOther' name='selEthOther' {if $listingDetails.ClientEthnicity1 == 'Other'}CHECKED{/if}{if $listingDetails.ClientEthnicity2 == 'Other'}CHECKED{/if} /> Other
						</div>
					</div>
				</div>
				
				<div class="row">
					<div class="col-md-12">
						<div class="form-group" style='margin-top:20px;'>
							<label class=""><b>Languages Spoken (Besides English)</b><br /><span style='color:red;'>(Select a maximum of 2)</span></label>
						</div>
					</div>
				</div>
				
				
				
				<div class="row">
					<div class="col-md-12">
						<div class="form-group">
							<select name="EditLanguage1" class='form-control'>
			        			<option value=''>--Select Language--</option>
			        			<option {if $listingDetails.Language1 == 'American Sign Language'}SELECTED{/if} value="American Sign Language">American Sign Language</option>
			        			<option {if $listingDetails.Language1 == 'Arabic'}SELECTED{/if} value="Arabic">Arabic</option>
			        			<option {if $listingDetails.Language1 == 'Bengali'}SELECTED{/if} value="Bengali">Bengali</option>
			        			<option {if $listingDetails.Language1 == 'German'}SELECTED{/if} value="German">German</option>
			        			<option {if $listingDetails.Language1 == 'Hindi'}SELECTED{/if} value="Hindi">Hindi</option>
			        			<option {if $listingDetails.Language1 == 'Japanese'}SELECTED{/if} value="Japanese">Japanese</option>
			        			<option {if $listingDetails.Language1 == 'Mandarin'}SELECTED{/if} value="Mandarin">Mandarin</option>
			        			<option {if $listingDetails.Language1 == 'Portuguese'}SELECTED{/if} value="Portuguese">Portuguese</option>
			        			<option {if $listingDetails.Language1 == 'Russian'}SELECTED{/if} value="Russian">Russian</option>
			        			<option {if $listingDetails.Language1 == 'Spanish'}SELECTED{/if} value="Spanish">Spanish</option>
			        			<option {if $listingDetails.Language1 == 'Telugu'}SELECTED{/if} value="Telugu">Telugu</option>
			        			<option {if $listingDetails.Language1 == 'Vietnamese'}SELECTED{/if} value="Vietnamese">Vietnamese</option>
			        			<option {if $listingDetails.Language1 == 'Korean'}SELECTED{/if} value="Korean">Korean</option>
			        			<option {if $listingDetails.Language1 == 'French'}SELECTED{/if} value="French">French</option>
			        			<option {if $listingDetails.Language1 == 'Urdu'}SELECTED{/if} value="Urdu">Urdu</option>
			        			<option {if $listingDetails.Language1 == 'Persian'}SELECTED{/if} value="Persian">Persian</option>
			        			<option {if $listingDetails.Language1 == 'Turkish'}SELECTED{/if} value="Turkish">Turkish</option>
			        			<option {if $listingDetails.Language1 == 'Italian'}SELECTED{/if} value="Italian">Italian</option>
			        			<option {if $listingDetails.Language1 == 'Cantonese'}SELECTED{/if} value="Cantonese">Cantonese</option>
			        			<option {if $listingDetails.Language1 == 'Thai'}SELECTED{/if} value="Thai">Thai</option>
			        			<option {if $listingDetails.Language1 == 'Polish'}SELECTED{/if} value="Polish">Polish</option>
			        			<option {if $listingDetails.Language1 == 'Hausa'}SELECTED{/if} value="Hausa">Hausa</option>
			        			<option {if $listingDetails.Language1 == 'Oriya'}SELECTED{/if} value="Oriya">Oriya</option>
			        			<option {if $listingDetails.Language1 == 'Burmese'}SELECTED{/if} value="Burmese">Burmese</option>
			        			<option {if $listingDetails.Language1 == 'Ukrainian'}SELECTED{/if} value="Ukrainian">Ukrainian</option>
			        			<option {if $listingDetails.Language1 == 'Tagalog'}SELECTED{/if} value="Tagalog">Tagalog</option>
			        			<option {if $listingDetails.Language1 == 'Amharic'}SELECTED{/if} value="Amharic">Amharic</option>
			        			<option {if $listingDetails.Language1 == 'Romanian'}SELECTED{/if} value="Romanian">Romanian</option>
			        			<option {if $listingDetails.Language1 == 'Oromo'}SELECTED{/if} value="Oromo">Oromo</option>
			        			<option {if $listingDetails.Language1 == 'Igbo'}SELECTED{/if} value="Igbo">Igbo</option>
			        			<option {if $listingDetails.Language1 == 'Cebuano'}SELECTED{/if} value="Cebuano">Cebuano</option>
			        			<option {if $listingDetails.Language1 == 'Dutch'}SELECTED{/if} value="Dutch">Dutch</option>
			        			<option {if $listingDetails.Language1 == 'Kurdish'}SELECTED{/if} value="Kurdish">Kurdish</option>
			        			<option {if $listingDetails.Language1 == 'Nepali'}SELECTED{/if} value="Nepali">Nepali</option>
			        			<option {if $listingDetails.Language1 == 'Somali'}SELECTED{/if} value="Somali">Somali</option>
			        			<option {if $listingDetails.Language1 == 'Hungarian'}SELECTED{/if} value="Hungarian">Hungarian</option>
			        			<option {if $listingDetails.Language1 == 'Greek'}SELECTED{/if} value="Greek">Greek</option>
			        		</select>
						</div>
					</div>
				</div>
				
				
				<div class="row">
					<div class="col-md-12">
						<div class="form-group">
							<select name="EditLanguage2" class='form-control'>
			        			<option value=''>--Select Language--</option>
			        			<option {if $listingDetails.Language2 == 'American Sign Language'}SELECTED{/if} value="American Sign Language">American Sign Language</option>
			        			<option {if $listingDetails.Language2 == 'Arabic'}SELECTED{/if} value="Arabic">Arabic</option>
			        			<option {if $listingDetails.Language2 == 'Bengali'}SELECTED{/if} value="Bengali">Bengali</option>
			        			<option {if $listingDetails.Language2 == 'German'}SELECTED{/if} value="German">German</option>
			        			<option {if $listingDetails.Language2 == 'Hindi'}SELECTED{/if} value="Hindi">Hindi</option>
			        			<option {if $listingDetails.Language2 == 'Japanese'}SELECTED{/if} value="Japanese">Japanese</option>
			        			<option {if $listingDetails.Language2 == 'Mandarin'}SELECTED{/if} value="Mandarin">Mandarin</option>
			        			<option {if $listingDetails.Language2 == 'Portuguese'}SELECTED{/if} value="Portuguese">Portuguese</option>
			        			<option {if $listingDetails.Language2 == 'Russian'}SELECTED{/if} value="Russian">Russian</option>
			        			<option {if $listingDetails.Language2 == 'Spanish'}SELECTED{/if} value="Spanish">Spanish</option>
			        			<option {if $listingDetails.Language2 == 'Telugu'}SELECTED{/if} value="Telugu">Telugu</option>
			        			<option {if $listingDetails.Language2 == 'Vietnamese'}SELECTED{/if} value="Vietnamese">Vietnamese</option>
			        			<option {if $listingDetails.Language2 == 'Korean'}SELECTED{/if} value="Korean">Korean</option>
			        			<option {if $listingDetails.Language2 == 'French'}SELECTED{/if} value="French">French</option>
			        			<option {if $listingDetails.Language2 == 'Urdu'}SELECTED{/if} value="Urdu">Urdu</option>
			        			<option {if $listingDetails.Language2 == 'Persian'}SELECTED{/if} value="Persian">Persian</option>
			        			<option {if $listingDetails.Language2 == 'Turkish'}SELECTED{/if} value="Turkish">Turkish</option>
			        			<option {if $listingDetails.Language2 == 'Italian'}SELECTED{/if} value="Italian">Italian</option>
			        			<option {if $listingDetails.Language2 == 'Cantonese'}SELECTED{/if} value="Cantonese">Cantonese</option>
			        			<option {if $listingDetails.Language2 == 'Thai'}SELECTED{/if} value="Thai">Thai</option>
			        			<option {if $listingDetails.Language2 == 'Polish'}SELECTED{/if} value="Polish">Polish</option>
			        			<option {if $listingDetails.Language2 == 'Hausa'}SELECTED{/if} value="Hausa">Hausa</option>
			        			<option {if $listingDetails.Language2 == 'Oriya'}SELECTED{/if} value="Oriya">Oriya</option>
			        			<option {if $listingDetails.Language2 == 'Burmese'}SELECTED{/if} value="Burmese">Burmese</option>
			        			<option {if $listingDetails.Language2 == 'Ukrainian'}SELECTED{/if} value="Ukrainian">Ukrainian</option>
			        			<option {if $listingDetails.Language2 == 'Tagalog'}SELECTED{/if} value="Tagalog">Tagalog</option>
			        			<option {if $listingDetails.Language2 == 'Amharic'}SELECTED{/if} value="Amharic">Amharic</option>
			        			<option {if $listingDetails.Language2 == 'Romanian'}SELECTED{/if} value="Romanian">Romanian</option>
			        			<option {if $listingDetails.Language2 == 'Oromo'}SELECTED{/if} value="Oromo">Oromo</option>
			        			<option {if $listingDetails.Language2 == 'Igbo'}SELECTED{/if} value="Igbo">Igbo</option>
			        			<option {if $listingDetails.Language2 == 'Cebuano'}SELECTED{/if} value="Cebuano">Cebuano</option>
			        			<option {if $listingDetails.Language2 == 'Dutch'}SELECTED{/if} value="Dutch">Dutch</option>
			        			<option {if $listingDetails.Language2 == 'Kurdish'}SELECTED{/if} value="Kurdish">Kurdish</option>
			        			<option {if $listingDetails.Language2 == 'Nepali'}SELECTED{/if} value="Nepali">Nepali</option>
			        			<option {if $listingDetails.Language2 == 'Somali'}SELECTED{/if} value="Somali">Somali</option>
			        			<option {if $listingDetails.Language2 == 'Hungarian'}SELECTED{/if} value="Hungarian">Hungarian</option>
			        			<option {if $listingDetails.Language2 == 'Greek'}SELECTED{/if} value="Greek">Greek</option>
			        		</select>
						</div>
					</div>
				</div>
			
			{/if}
			
			
			<div class="row">
				<div class="col-md-12">
					<div class="form-group">
					<button type="submit" name="Go" class="btn btn-default btn-warning form-inline pull-right">Save</button>
					</div>
				</div>
			</div>
		
		</form>	
	
	</div>
	
    {/strip}
{include file="/core/back/backfooter.tpl"}