{include file="/core/back/backheader.tpl"}
{assign var="sunOpens" value=$companyDetails.SundayOpen}{assign var="sunCloses" value=$companyDetails.SundayClose}
{assign var="monOpens" value=$companyDetails.MondayOpen}{assign var="monCloses" value=$companyDetails.MondayClose}
{assign var="tueOpens" value=$companyDetails.TuesdayOpen}{assign var="tueCloses" value=$companyDetails.TuesdayClose}
{assign var="wedOpens" value=$companyDetails.WednesdayOpen}{assign var="wedCloses" value=$companyDetails.WednesdayClose}
{assign var="thuOpens" value=$companyDetails.ThursdayOpen}{assign var="thuCloses" value=$companyDetails.ThursdayClose}
{assign var="friOpens" value=$companyDetails.FridayOpen}{assign var="friCloses" value=$companyDetails.FridayClose}
{assign var="satOpens" value=$companyDetails.SaturdayOpen}{assign var="satCloses" value=$companyDetails.SaturdayClose}
{assign var="coType" value=$companyDetails.TypeCompany}
{assign var="coTypeL2" value=$companyDetails.TypeCompanyLevel2}
{assign var="coTypeL3" value=$companyDetails.TypeCompanyLevel3}
{literal}
<style type="text/css">
.subtitle{margin-top:40px;font-size:15px;text-transform:uppercase;text-decoration:underline}
.bg-gray-t4{background-color:var(--gray_color_t4)}
.biz_hours>[class*="col-"]:not(:last-child){margin-bottom:8px}
.biz_hours .day,.biz_hours .btn,.biz_hours label,.biz_hours input[type="time"]{display:inline-block;margin-bottom:0!important}
.biz_hours .day{width:100px;font-size:15px;font-weight:500}
.biz_hours label,.biz_hours input[type="time"]{height:30px}
.biz_hours label{font-size:14px;vertical-align:baseline}
.biz_hours input[type="time"]{position:relative;bottom:3px;padding:4px 6px}
@media (min-width:768px) {
.biz_hours .form-group{display:inline-block;margin-bottom:0}
.biz_hours label,.biz_hours input[name*="Open"]{margin-right:8px}
.biz_hours input[type="time"]{width:110px}
}
@media (max-width:767.98px) {
.biz_hours .form-group{margin:10px 0 0}
.biz_hours label,.biz_hours input[name*="Open"]{margin-right:4px}
.biz_hours input[type="time"]{width:90px}
}
</style>
{/literal}

{strip}

	<div style='padding-left:20px'>
	<div class="clear"></div>
	<div id='outer_content'>
		<div class="content-box">

			<div class="content-box-header">
				<h4>Edit {$companyDetails.CompanyName} Information</h4>
			</div>

			<div class="content-box-content">
				<form id='ViewCompany' name='ViewCompany'>
					<input type='hidden' id='Action' name='Action' value='view' />
					<input type='hidden' id='CompanyID' name='CompanyID' value='{$companyDetails.CompanyID}' />
				</form>

				<div class="row">
					<div class="col-sm-12 col-md-9 ">

						<!-- Lead Details -->
						<div id="LeadDetails" class="demo-form-wrapper">
							<form id='EditCompany' onsubmit='return doHelper("EditCompany","Company","",0,"",1);' class="form">
								<input type='hidden' id='Action' name='Action' value='edit' />
								<input type='hidden' name='CompanyID' value='{$companyDetails.CompanyID}' />

								<!-- Begin #accordion -->
								<div id="accordion" class="company_data">

									<!-- Company Information -->
									<details class="accordion company" open>
										<summary class="heading">Company Information</summary>

										<div class="form-group">
											<label for="EditCompanyName">Company Name</label>
											<input id="form-control-1-1" class="form-control" name="EditCompanyName" type="text" value="{$companyDetails.CompanyName}" placeholder="Company Name" />
										</div>
										
										{*!------ blocked content ---------
										<div class="form-group">
											<label for="EditCompanyType">Company Type</label>
											<select id="form-control-1-2" class="form-control" name="EditCompanyType">
											{foreach from=$typeList item=myType}
											<option value='{$myType.CompanyTypeID}' {if $companyDetails.CompanyType == $myType.CompanyTypeID}selected{/if}>{$myType.CompanyTypeDesc}</option>
											{/foreach}
											</select>
										</div>
										---- /end blocked content ----!*}
										
										<div class="form-group">
											<label for="EditSlogan">Tagline/Slogan</label>
											<input id="form-control-1-3" class="form-control" name="EditSlogan" type="text" value="{$companyDetails.Slogan}" placeholder='Company tagline or "slogan"' />
										</div>

										<div class="form-group">
											<label for="EditCompanyDescription">Company Description</label>
											<textarea id="form-control-1-6" class="form-control" name="EditCompanyDescription" rows="3" placeholder="Company description goes here... (max characters = 255)" maxlength='255'>{$companyDetails.CompanyDescription}</textarea>
										</div>

										<h4 class="subtitle">Business Hours</h4>

										<p style="color:#bf1d18" class="mgb25">
											<i>*If closed, leave both opens/closes fields blank.<br />If open 24/hrs, set both opens/closes fields to midnight (12:00 AM).</i>
										</p>

										<!-- Business Hours -->
										<div class="row biz_hours">
											<!-- sunday -->
											<div class="col-md-12">
												<span class="day">Sunday:</span>
												<div class="form-group">
													<label class="opens">Opens:</label>
													<input name="EditSundayOpen" type="time" value="{$sunOpens}" class="form-control
													{if $sunOpens eq ''} bg-gray-t4{/if}" />
													<label class="closes">Closes:</label>
													<input name="EditSundayClose" type="time" value="{$sunCloses}" class="form-control
													{if $sunCloses eq ''} bg-gray-t4{/if}" />
												</div>
											</div><!-- /.col -->
											<!-- monday -->
											<div class="col-md-12">
												<span class="day">Monday:</span>
												<div class="form-group">
													<label class="opens">Opens:</label>
													<input name="EditMondayOpen" type="time" value="{$monOpens}" class="form-control{if $monOpens eq ''} bg-gray-t4{/if}" />
													<label class="closes">Closes:</label>
													<input name="EditMondayClose" type="time" value="{$monCloses}" class="form-control{if $monCloses eq ''} bg-gray-t4{/if}" />
												</div>
											</div><!-- /.col -->
											<!-- tuesday -->
											<div class="col-md-12">
												<span class="day">Tuesday:</span>
												<div class="form-group">
													<label class="opens">Opens:</label>
													<input name="EditTuesdayOpen" type="time" value="{$tueOpens}" class="form-control{if $tueOpens eq ''} bg-gray-t4{/if}" />
													<label class="closes">Closes:</label>
													<input name="EditTuesdayClose" type="time" value="{$tueCloses}" class="form-control{if $tueCloses eq ''} bg-gray-t4{/if}" />
												</div>
											</div><!-- /.col -->
											<!-- wednesday -->
											<div class="col-md-12">
												<span class="day">Wednesday:</span>
												<div class="form-group">
													<label class="opens">Opens:</label>
													<input name="EditWednesdayOpen" type="time" value="{$wedOpens}" class="form-control{if $wedOpens eq ''} bg-gray-t4{/if}" />
													<label class="closes">Closes:</label>
													<input name="EditWednesdayClose" type="time" value="{$wedCloses}" class="form-control{if $wedCloses eq ''} bg-gray-t4{/if}" />
												</div>
											</div><!-- /.col -->
											<!-- thursday -->
											<div class="col-md-12">
												<span class="day">Thursday:</span>
												<div class="form-group">
													<label class="opens">Opens:</label>
													<input name="EditThursdayOpen" type="time" value="{$thuOpens}" class="form-control{if $thuOpens eq ''} bg-gray-t4{/if}" />
													<label class="closes">Closes:</label>
													<input name="EditThursdayClose" type="time" value="{$thuCloses}" class="form-control{if $thuCloses eq ''} bg-gray-t4{/if}" />
												</div>
											</div><!-- /.col -->
											<!-- friday -->
											<div class="col-md-12">
												<span class="day">Friday:</span>
												<div class="form-group">
													<label class="opens">Opens:</label>
													<input name="EditFridayOpen" type="time" value="{$friOpens}" class="form-control{if $friOpens eq ''} bg-gray-t4{/if}" />
													<label class="closes">Closes:</label>
													<input name="EditFridayClose" type="time" value="{$friCloses}" class="form-control{if $friCloses eq ''} bg-gray-t4{/if}" />
												</div>
											</div><!-- /.col -->
											<!-- saturday -->
											<div class="col-md-12">
												<span class="day">Saturday:</span>
												<div class="form-group">
													<label class="opens">Opens:</label>
													<input name="EditSaturdayOpen" type="time" value="{$satOpens}" class="form-control{if $satOpens eq ''} bg-gray-t4{/if}" />
													<label class="closes">Closes:</label>
													<input name="EditSaturdayClose" type="time" value="{$satCloses}" class="form-control{if $satCloses eq ''} bg-gray-t4{/if}" />
												</div>
											</div><!-- /.col -->

										</div><!-- /.row -->


										<input type="hidden" id="EditTypeCompanyLevel2" name="EditTypeCompanyLevel2" value="{$coTypeL2}" />
										<input type="hidden" id="EditTypeCompanyLevel3" name="EditTypeCompanyLevel3" value="{$coTypeL3}" />
										
										<h4 class="subtitle">Industry Category - Structured Data</h4>
										
										<p style="color:#bf1d18" class="mgb25">
											<i>*Contact a {$OurCompanyName} associate if you need assistance with this section.</i>
										</p>
										
										{literal}
										<script>
											function schemaVisible() {
												$('#OrgBranch').hide();
												$('#LBBranch').hide();
												$('#OrgEduBranch').hide();
												$('#OrgMedBranch').hide();
												$('#OrgPerformBranch').hide();
												$('#OrgSportBranch').hide();
												$('#LBAutoBranch').hide();
												$('#LBEmergBranch').hide();
												$('#LBEntertainBranch').hide();
												$('#LBFinancialBranch').hide();
												$('#LBFoodBranch').hide();
												$('#LBGovtBranch').hide();
												$('#LBBeautyBranch').hide();
												$('#LBConstructBranch').hide();
												$('#LBLegalBranch').hide();
												$('#LBLodgingBranch').hide();
												$('#LBMedBranch').hide();
												$('#LBClinicBranch').hide();
												$('#LBSportBranch').hide();
												$('#LBStoreBranch').hide();

												if ($('#form-control-typecompany').val() == 'Organization') {

													$('#OrgBranch').show();
													$('#EditTypeCompanyLevel2').val($('#TypeOrganization').val());
													if ($('#TypeOrganization').val() == 'EducationalOrganization') {
														$('#OrgEduBranch').show();
														$('#EditTypeCompanyLevel3').val($('#TypeEduOrganization').val());
													} else if ($('#TypeOrganization').val() == 'MedicalOrganization') {
														$('#OrgMedBranch').show();
														$('#EditTypeCompanyLevel3').val($('#TypeMedOrganization').val());
													} else if ($('#TypeOrganization').val() == 'PerformingGroup') {
														$('#OrgPerformBranch').show();
														$('#EditTypeCompanyLevel3').val($('#TypePerformOrganization').val());
													} else if ($('#TypeOrganization').val() == 'SportsOrganization') {
														$('#OrgSportBranch').show();
														$('#EditTypeCompanyLevel3').val($('#TypeSportOrganization').val());
													} else {
														$('#EditTypeCompanyLevel3').val('');
													}

												}

												if ($('#form-control-typecompany').val() == 'LocalBusiness') {
													$('#LBBranch').show();
													$('#EditTypeCompanyLevel2').val($('#TypeLocalBusiness').val());
													if ($('#TypeLocalBusiness').val() == 'AutomotiveBusiness') {
														$('#LBAutoBranch').show();
														$('#EditTypeCompanyLevel3').val($('#TypeAutoBusiness').val());
													} else if ($('#TypeLocalBusiness').val() == 'EmergencyService') {
														$('#LBEmergBranch').show();
														$('#EditTypeCompanyLevel3').val($('#TypeEmergBusiness').val());
													} else if ($('#TypeLocalBusiness').val() == 'EntertainmentBusiness') {
														$('#LBEntertainBranch').show();
														$('#EditTypeCompanyLevel3').val($('#TypeEntertainBusiness').val());
													} else if ($('#TypeLocalBusiness').val() == 'FinancialService') {
														$('#LBFinancialBranch').show();
														$('#EditTypeCompanyLevel3').val($('#TypeFinancialBusiness').val());
													} else if ($('#TypeLocalBusiness').val() == 'FoodEstablishment') {
														$('#LBFoodBranch').show();
														$('#EditTypeCompanyLevel3').val($('#TypeFoodBusiness').val());
													} else if ($('#TypeLocalBusiness').val() == 'GovernmentOffice') {
														$('#LBGovtBranch').show();
														$('#EditTypeCompanyLevel3').val($('#TypeGovtBusiness').val());
													} else if ($('#TypeLocalBusiness').val() == 'HealthAndBeautyBusiness') {
														$('#LBBeautyBranch').show();
														$('#EditTypeCompanyLevel3').val($('#TypeBeautyBusiness').val());
													} else if ($('#TypeLocalBusiness').val() == 'HomeAndConstructionBusiness') {
														$('#LBConstructBranch').show();
														$('#EditTypeCompanyLevel3').val($('#TypeConstructBusiness').val());
													} else if ($('#TypeLocalBusiness').val() == 'LegalService') {
														$('#LBLegalBranch').show();
														$('#EditTypeCompanyLevel3').val($('#TypeLegalBusiness').val());
													} else if ($('#TypeLocalBusiness').val() == 'LodgingBusiness') {
														$('#LBLodgingBranch').show();
														$('#EditTypeCompanyLevel3').val($('#TypeLodgingBusiness').val());
													} else if ($('#TypeLocalBusiness').val() == 'MedicalBusiness') {
														$('#LBMedBranch').show();
														$('#EditTypeCompanyLevel3').val($('#TypeMedBusiness').val());
													} else if ($('#TypeLocalBusiness').val() == 'MedicalClinic') {
														$('#LBClinicBranch').show();
														$('#EditTypeCompanyLevel3').val($('#TypeClinicBusiness').val());
													} else if ($('#TypeLocalBusiness').val() == 'SportsActivityLocation') {
														$('#LBSportBranch').show();
														$('#EditTypeCompanyLevel3').val($('#TypeSportBusiness').val());
													} else if ($('#TypeLocalBusiness').val() == 'Store') {
														$('#LBStoreBranch').show();
														$('#EditTypeCompanyLevel3').val($('#TypeStoreBusiness').val());
													} else {
														$('#EditTypeCompanyLevel3').val('');
													}
												}
											}
										</script>
										{/literal}

										<!-- Organization is more suitable for brands or online businesses who typically do not have walk-ins or need for specific hours of operation. Local Business is more suitable for brick and mortar establishments with business hours for customers, patrons, or patients. -->
										<div class="form-group">
											<label for="EditTypeCompany" class="">Select Your Type of Business</label>
											<select id="form-control-typecompany" class="form-control" name="EditTypeCompany" onchange="schemaVisible();">
												<option value="">-- Select --</option>
												<option {if $coType == 'Organization'}selected{/if} value="Organization">Organization</option>
												<option {if $coType == 'LocalBusiness'}selected{/if} value="LocalBusiness">Local Business</option>
											</select>
										</div>

										<div id='OrgBranch' {if $coType != 'Organization'}style="display:none"{/if}>

											<div class="form-group">
												<label for="TypeOrganization" class="">Choose More Specific Organization (If applicable)</label>
												<select id="TypeOrganization" name="TypeOrganization" class="form-control" onchange="{literal}$('#EditTypeCompanyLevel2').val($('#TypeOrganization').val());schemaVisible();{/literal}">
													<option value="">-- Select --</option>
													<option {if $coTypeL2 == 'Organization'}selected{/if} value="Organization">Organization</option>
													<option {if $coTypeL2 == 'Airline'}selected{/if} value="Airline">Airline</option>
													<option {if $coTypeL2 == 'Consortium'}selected{/if} value="Consortium">Consortium</option>
													<option {if $coTypeL2 == 'Corporation'}selected{/if} value="Corporation">Corporation</option>
													<option {if $coTypeL2 == 'EducationalOrganization'}selected{/if} value="EducationalOrganization">Educational Organization</option>
													<option {if $coTypeL2 == 'GovernmentOrganization'}selected{/if} value="GovernmentOrganization">Government Organization</option>
													<option {if $coTypeL2 == 'LibrarySystem'}selected{/if} value="LibrarySystem">Library System</option>
													<option {if $coTypeL2 == 'MedicalOrganization'}selected{/if} value="MedicalOrganization">Medical Organization</option>
													<option {if $coTypeL2 == 'NewsMediaOrganization'}selected{/if} value="NewsMediaOrganization">News Media Organization</option>
													<option {if $coTypeL2 == 'NGO'}selected{/if} value="NGO">NGO (Non-Gov't Organization)</option>
													<option {if $coTypeL2 == 'PerformingGroup'}selected{/if} value="PerformingGroup">Performing Group</option>
													<option {if $coTypeL2 == 'SportsOrganization'}selected{/if} value="SportsOrganization">Sports Organization</option>
													<option {if $coTypeL2 == 'WorkersUnion'}selected{/if} value="WorkersUnion">Workers Union</option>
												</select>
											</div>

											<div id='OrgEduBranch' {if $coTypeL2 != 'EducationalOrganization'}style="display:none"{/if}>

												<div class="form-group">
													<!-- Organization Type Branch | if "EducationalOrganization" selected -->
													<label for="TypeEduOrganization" class="">Choose More Specific Educational Organization (If applicable)</label>
													<select id="TypeEduOrganization" name="TypeEduOrganization" class="form-control" onchange="{literal}$('#EditTypeCompanyLevel3').val($('#TypeEduOrganization').val());schemaVisible();{/literal}">
														<option value="">-- Select --</option>
														<option {if $coTypeL3 == 'EducationalOrganization'}selected{/if} value="EducationalOrganization">Educational Organization</option>
														<option {if $coTypeL3 == 'CollegeOrUniversity'}selected{/if} value="CollegeOrUniversity">College/University</option>
														<option {if $coTypeL3 == 'ElementarySchool'}selected{/if} value="ElementarySchool">Elementary School</option>
														<option {if $coTypeL3 == 'HighSchool'}selected{/if} value="HighSchool">High School</option>
														<option {if $coTypeL3 == 'MiddleSchool'}selected{/if} value="MiddleSchool">Middle School</option>
														<option {if $coTypeL3 == 'Preschool'}selected{/if} value="Preschool">Preschool</option>
														<option {if $coTypeL3 == 'School'}selected{/if} value="School">School</option>
													</select>
												</div>
											</div><!-- /#OrgEduBranch -->

											<div id='OrgMedBranch' {if $coTypeL2 != 'MedicalOrganization'}style="display:none"{/if}>

												<div class="form-group">
													<!-- Organization Type Branch | if "MedicalOrganization" selected -->
													<label for="TypeMedOrganization" class="">Choose More Specific Medical Organization (If applicable)</label>
													<select id="TypeMedOrganization" name="TypeMedOrganization" class="form-control" onchange="{literal}$('#EditTypeCompanyLevel3').val($('#TypeMedOrganization').val());schemaVisible();{/literal}">
														<option value="">-- Select --</option>
														<option {if $coTypeL3 == 'MedicalOrganization'}selected{/if} value="MedicalOrganization">Medical Organization</option>
														<option {if $coTypeL3 == 'DiagnosticLab'}selected{/if} value="DiagnosticLab">Diagnostic Lab</option>
														<option {if $coTypeL3 == 'VeterinaryCare'}selected{/if} value="VeterinaryCare">Veterinary Care</option>
													</select>
												</div>
											</div><!-- /#OrgMedBranch -->

											<div id='OrgPerformBranch' {if $coTypeL2 != 'PerformingGroup'}style="display:none"{/if}>

												<div class="form-group">
													<!-- Organization Type Branch | if "PerformingGroup" selected -->
													<label for="TypePerformOrganization" class="">Choose More Specific Performing Group (If applicable)</label>

													<select id="TypePerformOrganization" name="TypePerformOrganization" class="form-control" onchange="{literal}$('#EditTypeCompanyLevel3').val($('#TypePerformOrganization').val());schemaVisible();{/literal}">
														<option value="">-- Select --</option>
														<option {if $coTypeL3 == 'PerformingGroup'}selected{/if} value="PerformingGroup">Performing Group</option>
														<option {if $coTypeL3 == 'DanceGroup'}selected{/if} value="DanceGroup">Dance Group</option>
														<option {if $coTypeL3 == 'MusicGroup'}selected{/if} value="MusicGroup">Music Group</option>
														<option {if $coTypeL3 == 'TheaterGroup'}selected{/if} value="TheaterGroup">Theater Group</option>
													</select>
												</div>
											</div><!-- /#OrgPerformBranch -->

											<div id='OrgSportBranch' {if $coTypeL2 != 'SportsOrganization'}style="display:none"{/if}>

												<div class="form-group">
													<!-- Organization Type Branch | if "SportsOrganization" selected -->
													<label for="TypeSportOrganization" class="">Choose More Specific Sports Organization (If applicable)</label>
													<select id="TypeSportOrganization" name="TypeSportOrganization" class="form-control" onchange="{literal}$('#EditTypeCompanyLevel3').val($('#TypeSportOrganization').val());schemaVisible();{/literal}">
														<option value="">-- Select --</option>
														<option {if $coTypeL3 == 'SportsOrganization'}selected{/if} value="SportsOrganization">Sports Organization</option>
														<option {if $coTypeL3 == 'SportsTeam'}selected{/if} value="SportsTeam">Sports Team</option>
													</select>
												</div>
											</div><!-- /#OrgSportBranch -->

										</div><!-- /#OrgBranch -->


										<div id='LBBranch' {if $coType != 'LocalBusiness'}style="display:none"{/if}>

											<div class="form-group">
												<!-- Local Business Type Branch | if "LocalBusiness" selected -->
												<label for="TypeLocalBusiness" class="">Choose More Specific Local Business (If applicable)</label>
												<select id="TypeLocalBusiness" name="TypeLocalBusiness" class="form-control" onchange="{literal}$('#EditTypeCompanyLevel2').val($('#TypeLocalBusiness').val());schemaVisible();{/literal}">
													<option value="">-- Select --</option>
													<option {if $coTypeL2 == 'LocalBusiness'}selected{/if} value="LocalBusiness">Local Business</option>
													<option {if $coTypeL2 == 'AnimalShelter'}selected{/if} value="AnimalShelter">Animal Shelter</option>
													<option {if $coTypeL2 == 'AutomotiveBusiness'}selected{/if} value="AutomotiveBusiness">Automotive Business</option>
													<option {if $coTypeL2 == 'ChildCare'}selected{/if} value="ChildCare">Child Care</option>
													<option {if $coTypeL2 == 'Dentist'}selected{/if} value="Dentist">Dentist</option>
													<option {if $coTypeL2 == 'DryCleaningOrLaundry'}selected{/if} value="DryCleaningOrLaundry">Dry Cleaning/Laundry</option>
													<option {if $coTypeL2 == 'EmergencyService'}selected{/if} value="EmergencyService">Emergency Service</option>
													<option {if $coTypeL2 == 'EmploymentAgency'}selected{/if} value="EmploymentAgency">Employment Agency</option>
													<option {if $coTypeL2 == 'EntertainmentBusiness'}selected{/if} value="EntertainmentBusiness">Entertainment Business</option>
													<option {if $coTypeL2 == 'FinancialService'}selected{/if} value="FinancialService">Financial Service</option>
													<option {if $coTypeL2 == 'FoodEstablishment'}selected{/if} value="FoodEstablishment">Food Establishment</option>
													<option {if $coTypeL2 == 'GovernmentOffice'}selected{/if} value="GovernmentOffice">Government Office</option>
													<option {if $coTypeL2 == 'HealthAndBeautyBusiness'}selected{/if} value="HealthAndBeautyBusiness">Health/Beauty Business</option>
													<option {if $coTypeL2 == 'HomeAndConstructionBusiness'}selected{/if} value="HomeAndConstructionBusiness">Home/Construction Business</option>
													<option {if $coTypeL2 == 'InternetCafe'}selected{/if} value="InternetCafe">Internet Cafe</option>
													<option {if $coTypeL2 == 'LegalService'}selected{/if} value="LegalService">Legal Service</option>
													<option {if $coTypeL2 == 'Library'}selected{/if} value="Library">Library</option>
													<option {if $coTypeL2 == 'LodgingBusiness'}selected{/if} value="LodgingBusiness">Lodging Business</option>
													<option {if $coTypeL2 == 'MedicalBusiness'}selected{/if} value="MedicalBusiness">Medical Business</option>
													<option {if $coTypeL2 == 'MedicalClinic'}selected{/if} value="MedicalClinic">Medical Clinic</option>
													<option {if $coTypeL2 == 'RadioStation'}selected{/if} value="RadioStation">Radio Station</option>
													<option {if $coTypeL2 == 'RealEstateAgent'}selected{/if} value="RealEstateAgent">Real Estate Broker/Agent</option>
													<option {if $coTypeL2 == 'RecyclingCenter'}selected{/if} value="RecyclingCenter">Recycling Center</option>
													<option {if $coTypeL2 == 'SelfStorage'}selected{/if} value="SelfStorage">Self Storage</option>
													<option {if $coTypeL2 == 'ShoppingCenter'}selected{/if} value="ShoppingCenter">Shopping Center</option>
													<option {if $coTypeL2 == 'SportsActivityLocation'}selected{/if} value="SportsActivityLocation">Sports Activity Location</option>
													<option {if $coTypeL2 == 'Store'}selected{/if} value="Store">Store</option>
													<option {if $coTypeL2 == 'TelevisionStation'}selected{/if} value="TelevisionStation">Television Station</option>
													<option {if $coTypeL2 == 'TouristInformationCenter'}selected{/if} value="TouristInformationCenter">Tourist Information Center</option>
													<option {if $coTypeL2 == 'TravelAgency'}selected{/if} value="TravelAgency">Travel Agency</option>
												</select>
											</div>

											<div id='LBAutoBranch' {if $coTypeL2 != 'AutomotiveBusiness'}style="display:none"{/if}>

												<div class="form-group">
													<!-- Local Business Type Branch | if "AutomotiveBusiness" selected -->
													<label for="TypeAutoBusiness" class="">Choose More Specific Auto Business (If applicable)</label>
													<select id="TypeAutoBusiness" name="TypeAutoBusiness" class="form-control" onchange="{literal}$('#EditTypeCompanyLevel3').val($('#TypeAutoBusiness').val());schemaVisible();{/literal}">
														<option value="">-- Select --</option>
														<option {if $coTypeL3 == 'AutomotiveBusiness'}selected{/if} value="AutomotiveBusiness">Automotive Business</option>
														<option {if $coTypeL3 == 'AutoBodyShop'}selected{/if} value="AutoBodyShop">Auto Body Shop</option>
														<option {if $coTypeL3 == 'AutoDealer'}selected{/if} value="AutoDealer">Auto Dealer</option>
														<option {if $coTypeL3 == 'AutoPartsStore'}selected{/if} value="AutoPartsStore">Auto Parts Store</option>
														<option {if $coTypeL3 == 'AutoRental'}selected{/if} value="AutoRental">Auto Rental</option>
														<option {if $coTypeL3 == 'AutoRepair'}selected{/if} value="AutoRepair">Auto Repair</option>
														<option {if $coTypeL3 == 'AutoWash'}selected{/if} value="AutoWash">Auto Wash</option>
														<option {if $coTypeL3 == 'GasStation'}selected{/if} value="GasStation">Gas Station</option>
														<option {if $coTypeL3 == 'MotorcycleDealer'}selected{/if} value="MotorcycleDealer">Motorcycle Dealer</option>
														<option {if $coTypeL3 == 'MotorcycleRepair'}selected{/if} value="MotorcycleRepair">Motorcycle Repair</option>
													</select>
												</div>
											</div><!-- /#LBAutoBranch -->

											<div id='LBEmergBranch' {if $coTypeL2 != 'EmergencyService'}style="display:none"{/if}>

												<div class="form-group">
													<!-- Local Business Type Branch | if "EmergencyService" selected -->
													<label for="TypeEmergBusiness" class="">Choose More Specific Emergency Service (If applicable)</label>
													<select id="TypeEmergBusiness" name="TypeEmergBusiness" class="form-control" onchange="{literal}$('#EditTypeCompanyLevel3').val($('#TypeEmergBusiness').val());schemaVisible();{/literal}">
														<option value="">-- Select --</option>
														<option {if $coTypeL3 == 'EmergencyService'}selected{/if} value="EmergencyService">Emergency Service</option>
														<option {if $coTypeL3 == 'FireStation'}selected{/if} value="FireStation">Fire Station</option>
														<option {if $coTypeL3 == 'Hospital'}selected{/if} value="Hospital">Hospital</option>
														<option {if $coTypeL3 == 'PoliceStation'}selected{/if} value="PoliceStation">Police Station</option>
													</select>
												</div>
											</div><!-- /#LBEmergBranch -->

											<div id='LBEntertainBranch' {if $coTypeL2 != 'EntertainmentBusiness'}style="display:none"{/if}>

												<div class="form-group">
													<!-- Local Business Type Branch | if "EntertainmentBusiness" selected -->
													<label for="TypeEntertainBusiness" class="">Choose More Specific Entertainment Business (If applicable)</label>
													<select id="TypeEntertainBusiness" name="TypeEntertainBusiness" class="form-control" onchange="{literal}$('#EditTypeCompanyLevel3').val($('#TypeEntertainBusiness').val());schemaVisible();{/literal}">
														<option value="">-- Select --</option>
														<option {if $coTypeL3 == 'EntertainmentBusiness'}selected{/if} value="EntertainmentBusiness">Entertainment Business</option>
														<option {if $coTypeL3 == 'AdultEntertainment'}selected{/if} value="AdultEntertainment">Adult Entertainment</option>
														<option {if $coTypeL3 == 'AmusementPark'}selected{/if} value="AmusementPark">Amusement Park</option>
														<option {if $coTypeL3 == 'ArtGallery'}selected{/if} value="ArtGallery">Art Gallery</option>
														<option {if $coTypeL3 == 'Casino'}selected{/if} value="Casino">Casino</option>
														<option {if $coTypeL3 == 'ComedyClub'}selected{/if} value="ComedyClub">Comedy Club</option>
														<option {if $coTypeL3 == 'MovieTheater'}selected{/if} value="MovieTheater">Movie Theater</option>
														<option {if $coTypeL3 == 'NightClub'}selected{/if} value="NightClub">Night Club</option>
													</select>
												</div>
											</div><!-- /#LBEntertainBranch -->

											<div id='LBFinancialBranch' {if $coTypeL2 != 'FinancialService'}style="display:none"{/if}>

												<div class="form-group">
													<!-- Local Business Type Branch | if "FinancialService" selected -->
													<label for="TypeFinancialBusiness" class="">Choose More Specific Financial Service (If applicable)</label>
													<select id="TypeFinancialBusiness" name="TypeFinancialBusiness" class="form-control" onchange="{literal}$('#EditTypeCompanyLevel3').val($('#TypeFinancialBusiness').val());schemaVisible();{/literal}">
														<option value="">-- Select --</option>
														<option {if $coTypeL3 == 'FinancialService'}selected{/if} value="FinancialService">Financial Service</option>
														<option {if $coTypeL3 == 'AccountingService'}selected{/if} value="AccountingService">Accounting Service</option>
														<option {if $coTypeL3 == 'AutomatedTeller'}selected{/if} value="AutomatedTeller">Automated Teller</option>
														<option {if $coTypeL3 == 'BankOrCreditUnion'}selected{/if} value="BankOrCreditUnion">Bank/Credit Union</option>
														<option {if $coTypeL3 == 'InsuranceAgency'}selected{/if} value="InsuranceAgency">Insurance Agency</option>
													</select>
												</div>
											</div><!-- /#LBFinancialBranch -->

											<div id='LBFoodBranch' {if $coTypeL2 != 'FoodEstablishment'}style="display:none"{/if}>

												<div class="form-group">
													<!-- Local Business Type Branch | if "FoodEstablishment" selected -->
													<label for="TypeFoodBusiness" class="">Choose More Specific Food Establishment (If applicable)</label>
													<select id="TypeFoodBusiness" name="TypeFoodBusiness" class="form-control" onchange="{literal}$('#EditTypeCompanyLevel3').val($('#TypeFoodBusiness').val());schemaVisible();{/literal}">
														<option value="">-- Select --</option>
														<option {if $coTypeL3 == 'FoodEstablishment'}selected{/if} value="FoodEstablishment">Food Establishment</option>
														<option {if $coTypeL3 == 'Bakery'}selected{/if} value="Bakery">Bakery</option>
														<option {if $coTypeL3 == 'BarOrPub'}selected{/if} value="BarOrPub">Bar/Pub</option>
														<option {if $coTypeL3 == 'Brewery'}selected{/if} value="Brewery">Brewery</option>
														<option {if $coTypeL3 == 'CafeOrCoffeeShop'}selected{/if} value="CafeOrCoffeeShop">Cafe/Coffee Shop</option>
														<option {if $coTypeL3 == 'FastFoodRestaurant'}selected{/if} value="FastFoodRestaurant">Fast Food Restaurant</option>
														<option {if $coTypeL3 == 'IceCreamShop'}selected{/if} value="IceCreamShop">Ice Cream Shop</option>
														<option {if $coTypeL3 == 'Restaurant'}selected{/if} value="Restaurant">Restaurant</option>
														<option {if $coTypeL3 == 'Winery'}selected{/if} value="Winery">Winery</option>
													</select>
												</div>
											</div><!-- /#LBFoodBranch -->

											<div id='LBGovtBranch' {if $coTypeL2 != 'GovernmentOffice'}style="display:none"{/if}>

												<div class="form-group">
													<!-- Local Business Type Branch | if "GovernmentOffice" selected -->
													<label for="TypeGovtBusiness" class="">Choose More Specific Government Office (If applicable)</label>
													<select id="TypeGovtBusiness" name="TypeGovtBusiness" class="form-control" onchange="{literal}$('#EditTypeCompanyLevel3').val($('#TypeGovtBusiness').val());schemaVisible();{/literal}">
														<option value="">-- Select --</option>
														<option {if $coTypeL3 == 'GovernmentOffice'}selected{/if} value="GovernmentOffice">Government Office</option>
														<option {if $coTypeL3 == 'PostOffice'}selected{/if} value="PostOffice">Post Office</option>
													</select>
												</div>
											</div><!-- /#LBGovtBranch -->

											<div id='LBBeautyBranch' {if $coTypeL2 != 'HealthAndBeautyBusiness'}style="display:none"{/if}>

												<div class="form-group">
													<!-- Local Business Type Branch | if "HealthAndBeautyBusiness" selected -->
													<label for="TypeBeautyBusiness" class="">Choose More Specific Health/Beauty Business (If applicable)</label>
													<select id="TypeBeautyBusiness" name="TypeBeautyBusiness" class="form-control" onchange="{literal}$('#EditTypeCompanyLevel3').val($('#TypeBeautyBusiness').val());schemaVisible();{/literal}">
														<option value="">-- Select --</option>
														<option {if $coTypeL3 == 'HealthAndBeautyBusiness'}selected{/if} value="HealthAndBeautyBusiness">Health/Beauty Business</option>
														<option {if $coTypeL3 == 'BeautySalon'}selected{/if} value="BeautySalon">Beauty Salon</option>
														<option {if $coTypeL3 == 'DaySpa'}selected{/if} value="DaySpa">Day Spa</option>
														<option {if $coTypeL3 == 'HairSalon'}selected{/if} value="HairSalon">Hair Salon</option>
														<option {if $coTypeL3 == 'HealthClub'}selected{/if} value="HealthClub">Health Club</option>
														<option {if $coTypeL3 == 'NailSalon'}selected{/if} value="NailSalon">Nail Salon</option>
														<option {if $coTypeL3 == 'TattooParlor'}selected{/if} value="TattooParlor">Tattoo Parlor</option>
													</select>
												</div>
											</div><!-- /#LBBeautyBranch -->

											<div id='LBConstructBranch' {if $coTypeL2 != 'HomeAndConstructionBusiness'}style="display:none"{/if}>

												<div class="form-group">
													<!-- Local Business Type Branch | if "HomeAndConstructionBusiness" selected -->
													<label for="TypeConstructBusiness" class="">Choose More Specific Home/Construction Business (If applicable)</label>
													<select id="TypeConstructBusiness" name="TypeConstructBusiness" class="form-control" onchange="{literal}$('#EditTypeCompanyLevel3').val($('#TypeConstructBusiness').val());schemaVisible();{/literal}">
														<option value="">-- Select --</option>
														<option {if $coTypeL3 == 'HomeAndConstructionBusiness'}selected{/if} value="HomeAndConstructionBusiness">Home/Construction Business</option>
														<option {if $coTypeL3 == 'Electrician'}selected{/if} value="Electrician">Electrician</option>
														<option {if $coTypeL3 == 'GeneralContractor'}selected{/if} value="GeneralContractor">General Contractor</option>
														<option {if $coTypeL3 == 'HVACBusiness'}selected{/if} value="HVACBusiness">HVAC Business</option>
														<option {if $coTypeL3 == 'HousePainter'}selected{/if} value="HousePainter">House Painter</option>
														<option {if $coTypeL3 == 'Locksmith'}selected{/if} value="Locksmith">Locksmith</option>
														<option {if $coTypeL3 == 'MovingCompany'}selected{/if} value="MovingCompany">Moving Company</option>
														<option {if $coTypeL3 == 'Plumber'}selected{/if} value="Plumber">Plumber</option>
														<option {if $coTypeL3 == 'RoofingContractor'}selected{/if} value="RoofingContractor">Roofing Contractor</option>
													</select>
												</div>
											</div><!-- /#LBConstructBranch -->

											<div id='LBLegalBranch' {if $coTypeL2 != 'LegalService'}style="display:none"{/if}>

												<div class="form-group">
													<!-- Local Business Type Branch | if "LegalService" selected -->
													<label for="TypeLegalBusiness" class="">Choose More Specific Legal Service (If applicable)</label>
													<select id="TypeLegalBusiness" name="TypeLegalBusiness" class="form-control" onchange="{literal}$('#EditTypeCompanyLevel3').val($('#TypeLegalBusiness').val());schemaVisible();{/literal}">
														<option value="">-- Select --</option>
														<option {if $coTypeL3 == 'LegalService'}selected{/if} value="LegalService">Legal Service</option>
														<option {if $coTypeL3 == 'Notary'}selected{/if} value="Notary">Notary</option>
													</select>
												</div>
											</div><!-- /#LBLegalBranch -->

											<div id='LBLodgingBranch' {if $coTypeL2 != 'LodgingBusiness'}style="display:none"{/if}>

												<div class="form-group">
													<!-- Local Business Type Branch | if "LodgingBusiness" selected -->
													<label for="TypeLodgingBusiness" class="">Choose More Specific Lodging Business (If applicable)</label>
													<select id="TypeLodgingBusiness" name="TypeLodgingBusiness" class="form-control" onchange="{literal}$('#EditTypeCompanyLevel3').val($('#TypeLodgingBusiness').val());schemaVisible();{/literal}">
														<option value="">-- Select --</option>
														<option {if $coTypeL3 == 'LodgingBusiness'}selected{/if} value="LodgingBusiness">Lodging Business</option>
														<option {if $coTypeL3 == 'BedAndBreakfast'}selected{/if} value="BedAndBreakfast">Bed and Breakfast</option>
														<option {if $coTypeL3 == 'Campground'}selected{/if} value="Campground">Campground</option>
														<option {if $coTypeL3 == 'Hostel'}selected{/if} value="Hostel">Hostel</option>
														<option {if $coTypeL3 == 'Hotel'}selected{/if} value="Hotel">Hotel</option>
														<option {if $coTypeL3 == 'Motel'}selected{/if} value="Motel">Motel</option>
														<option {if $coTypeL3 == 'Resort'}selected{/if} value="Resort">Resort</option>
													</select>
												</div>
											</div><!-- /#LBLodgingBranch -->

											<div id='LBMedBranch' {if $coTypeL2 != 'MedicalBusiness'}style="display:none"{/if}>

												<div class="form-group">
													<!-- Local Business Type Branch | if "MedicalBusiness" selected -->
													<label for="TypeMedBusiness" class="">Choose More Specific Medical Business (If applicable)</label>
													<select id="TypeMedBusiness" name="TypeMedBusiness" class="form-control" onchange="{literal}$('#EditTypeCompanyLevel3').val($('#TypeMedBusiness').val());schemaVisible();{/literal}">
														<option value="">-- Select --</option>
														<option {if $coTypeL3 == 'MedicalBusiness'}selected{/if} value="MedicalBusiness">Medical Business</option>
														<option {if $coTypeL3 == 'Dentist'}selected{/if} value="Dentist">Dentist</option>
														<option {if $coTypeL3 == 'Optician'}selected{/if} value="Optician">Optician</option>
														<option {if $coTypeL3 == 'Pharmacy'}selected{/if} value="Pharmacy">Pharmacy</option>
													</select>
												</div>
											</div><!-- /#LBMedBranch -->

											<div id='LBClinicBranch' {if $coTypeL2 != 'MedicalClinic'}style="display:none"{/if}>

												<div class="form-group">
													<!-- Local Business Type Branch | if "MedicalClinic" selected -->
													<label for="TypeClinicBusiness" class="">Choose More Specific Medical Clinic (If applicable)</label>
													<select id="TypeClinicBusiness" name="TypeClinicBusiness" class="form-control" onchange="{literal}$('#EditTypeCompanyLevel3').val($('#TypeClinicBusiness').val());schemaVisible();{/literal}">
														<option value="">-- Select --</option>
														<option {if $coTypeL3 == 'MedicalClinic'}selected{/if} value="MedicalClinic">Medical Clinic</option>
														<option {if $coTypeL3 == 'Hospital'}selected{/if} value="Hospital">Hospital</option>
														<option {if $coTypeL3 == 'Physician'}selected{/if} value="Physician">Physician</option>
													</select>
												</div>
											</div><!-- /#LBClinicBranch -->

											<div id='LBSportBranch' {if $coTypeL2 != 'SportsActivityLocation'}style="display:none"{/if}>

												<div class="form-group">
													<!-- Local Business Type Branch | if "SportsActivityLocation" selected -->
													<label for="TypeSportBusiness" class="">Choose More Specific Sports Activity Location (If applicable)</label>
													<select id="TypeSportBusiness" name="TypeSportBusiness" class="form-control" onchange="{literal}$('#EditTypeCompanyLevel3').val($('#TypeSportBusiness').val());schemaVisible();{/literal}">
														<option value="">-- Select --</option>
														<option {if $coTypeL3 == 'SportsActivityLocation'}selected{/if} value="SportsActivityLocation">Sports Activity Location</option>
														<option {if $coTypeL3 == 'BowlingAlley'}selected{/if} value="BowlingAlley">Bowling Alley</option>
														<option {if $coTypeL3 == 'ExerciseGym'}selected{/if} value="ExerciseGym">Exercise Gym</option>
														<option {if $coTypeL3 == 'GolfCourse'}selected{/if} value="GolfCourse">Golf Course</option>
														<option {if $coTypeL3 == 'HealthClub'}selected{/if} value="HealthClub">Health Club</option>
														<option {if $coTypeL3 == 'PublicSwimmingPool'}selected{/if} value="PublicSwimmingPool">Public Swimming Pool</option>
														<option {if $coTypeL3 == 'SkiResort'}selected{/if} value="SkiResort">Ski Resort</option>
														<option {if $coTypeL3 == 'SportsClub'}selected{/if} value="SportsClub">Sports Club</option>
														<option {if $coTypeL3 == 'StadiumOrArena'}selected{/if} value="StadiumOrArena">Stadium/Arena</option>
														<option {if $coTypeL3 == 'TennisComplex'}selected{/if} value="TennisComplex">Tennis Complex</option>
													</select>
												</div>
											</div><!-- /#LBSportBranch -->

											<div id='LBStoreBranch' {if $coTypeL2 != 'Store'}style="display:none"{/if}>

												<div class="form-group">
													<!-- Local Business Type Branch | if "Store" selected -->
													<label for="TypeStoreBusiness" class="">Choose More Specific Store Business (If applicable)</label>
													<select id="TypeStoreBusiness" name="TypeStoreBusiness" class="form-control" onchange="{literal}$('#EditTypeCompanyLevel3').val($('#TypeStoreBusiness').val());schemaVisible();{/literal}">
														<option value="">-- Select --</option>
														<option {if $coTypeL3 == 'Store'}selected{/if} value="Store">Store</option>
														<option {if $coTypeL3 == 'AutoPartsStore'}selected{/if} value="AutoPartsStore">Auto Parts Store</option>
														<option {if $coTypeL3 == 'BikeStore'}selected{/if} value="BikeStore">Bicycle Shop</option>
														<option {if $coTypeL3 == 'BookStore'}selected{/if} value="BookStore">Book Store</option>
														<option {if $coTypeL3 == 'ClothingStore'}selected{/if} value="ClothingStore">Clothing Store</option>
														<option {if $coTypeL3 == 'ComputerStore'}selected{/if} value="ComputerStore">Computer Store</option>
														<option {if $coTypeL3 == 'ConvenienceStore'}selected{/if} value="ConvenienceStore">Convenience Store</option>
														<option {if $coTypeL3 == 'DepartmentStore'}selected{/if} value="DepartmentStore">Department Store</option>
														<option {if $coTypeL3 == 'ElectronicsStore'}selected{/if} value="ElectronicsStore">Electronics Store</option>
														<option {if $coTypeL3 == 'Florist'}selected{/if} value="Florist">Florist</option>
														<option {if $coTypeL3 == 'FurnitureStore'}selected{/if} value="FurnitureStore">Furniture Store</option>
														<option {if $coTypeL3 == 'GardenStore'}selected{/if} value="GardenStore">Garden Store</option>
														<option {if $coTypeL3 == 'GroceryStore'}selected{/if} value="GroceryStore">Grocery Store</option>
														<option {if $coTypeL3 == 'HardwareStore'}selected{/if} value="HardwareStore">Hardware Store</option>
														<option {if $coTypeL3 == 'HobbyShop'}selected{/if} value="HobbyShop">Hobby Shop</option>
														<option {if $coTypeL3 == 'HomeGoodsStore'}selected{/if} value="HomeGoodsStore">Home/Goods Store</option>
														<option {if $coTypeL3 == 'JewelryStore'}selected{/if} value="JewelryStore">Jewelry Store</option>
														<option {if $coTypeL3 == 'LiquorStore'}selected{/if} value="LiquorStore">Liquor Store</option>
														<option {if $coTypeL3 == 'MensClothingStore'}selected{/if} value="MensClothingStore">Mens Clothing Store</option>
														<option {if $coTypeL3 == 'MobilePhoneStore'}selected{/if} value="MobilePhoneStore">Mobile Phone Store</option>
														<option {if $coTypeL3 == 'MovieRentalStore'}selected{/if} value="MovieRentalStore">Movie Rental Store</option>
														<option {if $coTypeL3 == 'MusicStore'}selected{/if} value="MusicStore">Music Store</option>
														<option {if $coTypeL3 == 'OfficeEquipmentStore'}selected{/if} value="OfficeEquipmentStore">Office Supplies Store</option>
														<option {if $coTypeL3 == 'OutletStore'}selected{/if} value="OutletStore">Outlet Store</option>
														<option {if $coTypeL3 == 'PawnShop'}selected{/if} value="PawnShop">Pawn Shop</option>
														<option {if $coTypeL3 == 'PetStore'}selected{/if} value="PetStore">Pet Store</option>
														<option {if $coTypeL3 == 'ShoeStore'}selected{/if} value="ShoeStore">Shoe Store</option>
														<option {if $coTypeL3 == 'SportingGoodsStore'}selected{/if} value="SportingGoodsStore">Sporting Goods Store</option>
														<option {if $coTypeL3 == 'TireShop'}selected{/if} value="TireShop">Tire Shop</option>
														<option {if $coTypeL3 == 'ToyStore'}selected{/if} value="ToyStore">Toy Store</option>
														<option {if $coTypeL3 == 'WholesaleStore'}selected{/if} value="WholesaleStore">Wholesale Store</option>
													</select>
												</div>
											</div><!-- /#LBStoreBranch -->

										</div><!-- /#LBBranch -->

										<div class="form-group">
											<label for="EditContentAudience1">Your Audience (buyer persona) Type 1</label>
											<input id="form-control-3-1" class="form-control" placeholder="Business owners" name="EditContentAudience1" type="text" value="{$companyDetails.ContentAudience1}">
										</div>

										<div class="form-group">
											<label for="EditContentAudience2">Your Audience (buyer persona) Type 2</label>
											<input id="form-control-3-2" class="form-control" placeholder="Local store owners" name="EditContentAudience2" type="text" value="{$companyDetails.ContentAudience2}">
										</div>

										<div class="form-group">
											<label for="EditContentAudience3">Your Audience (buyer persona) Type 3</label>
											<input id="form-control-3-3" class="form-control" placeholder="Entrepreneurs" name="EditContentAudience3" type="text" value="{$companyDetails.ContentAudience3}">
										</div>

										<div class="form-group">
											<label for="EditLanguage1">Language Spoken</label>
											<input id="form-control-4-11" class="form-control" placeholder="English" name="EditLanguage1" type="text" value="{$companyDetails.Language1}">
										</div>

										<div class="form-group">
											<label for="EditLanguage2">Additional Language</label>
											<input id="form-control-4-12" class="form-control" placeholder="Spanish" name="EditLanguage2" type="text" value="{$companyDetails.Language2}">
										</div>

										<div class="form-group">
											<button form='EditCompany' class="btn btn-warning mgt10 pull-left" type="submit">UPDATE/SAVE YOUR COMPANY</button>
											<div style="clear:both;"></div>
										</div>

									</details><!-- /.accordion.company -->

									<!-- Contact Info -->
									<details class="accordion contact">
										<summary class="heading">Contact Info</summary>

										<div class="form-group">
											<label for="EditPhone">Phone</label>
											<input id="form-control-4-6" class="form-control" placeholder="Phone" name="EditPhone" type="tel" value="{$companyDetails.Phone}">
										</div>
										{literal}
										<script type="text/javascript">
											$('#form-control-4-6').keyup(function() {
												$(this).val(function(a,b){return b.replace(/\((\d{3})\)\s+(\d{3})-(\d{4})/,"($1) $2-$3")});
												$(this).val(function(a,b){return b.replace(/\((\d{3})\)(\d{3})-(\d{4})/,"($1) $2-$3")});
												$(this).val(function(a,b){return b.replace(/\((\d{3})\)(\d{3})(\d{4})/,"($1) $2-$3")});
												$(this).val(function(a,b){return b.replace(/(\d{3})-(\d{3})-(\d{4})/,"($1) $2-$3")});
												$(this).val(function(a,b){return b.replace(/(\d{3})-(\d{3})(\d{4})/,"($1) $2-$3")});
												$(this).val(function(a,b){return b.replace(/(\d{3})(\d{3})(\d{4})/,"($1) $2-$3")})
											}).trigger('keyup');
										</script>
										{/literal}
										
										<div class="form-group">
											<label for="EditPhoneLink">Phone (Link) <small class="fntsty-i">*Repeat phone number above</small></label>
											<input id="form-control-4-7" class="form-control" placeholder="Phone (Link)" name="EditPhoneLink" type="tel" value="{$companyDetails.PhoneLink}">
										</div>
										{literal}
										<script type="text/javascript">
											$('#form-control-4-7').keyup(function() {
												$(this).val(function(a,b){return b.replace(/^\((\d{3})\)\s+(\d{3})-(\d{4})/,"+1-$1-$2-$3")});
												$(this).val(function(a,b){return b.replace(/^\((\d{3})\)(\d{3})-(\d{4})/,"+1-$1-$2-$3")});
												$(this).val(function(a,b){return b.replace(/^\((\d{3})\)(\d{3})(\d{4})/,"+1-$1-$2-$3")});
												$(this).val(function(a,b){return b.replace(/^(\d{3})-(\d{3})-(\d{4})/,"+1-$1-$2-$3")});
												$(this).val(function(a,b){return b.replace(/^(\d{3})-(\d{3})(\d{4})/,"+1-$1-$2-$3")});
												$(this).val(function(a,b){return b.replace(/^(\d{3})(\d{3})(\d{4})/,"+1-$1-$2-$3")})
											}).trigger('keyup');
										</script>
										{/literal}
										
										<div class="form-group">
											<label for="EditContactPhone">Additional Phone <small class="fntsty-i">*If different phone number than above</small></label>
											<input id="form-control-4-10" class="form-control" placeholder="Additional Contact Phone" name="EditContactPhone" type="tel" value="{$companyDetails.ContactPhone}">
										</div>
										{literal}
										<script type="text/javascript">
											$('#form-control-4-10').keyup(function() {
												$(this).val(function(a,b){return b.replace(/^(\+1-)|(\+1)/,"")});
												$(this).val(function(a,b){return b.replace(/\((\d{3})\)\s+(\d{3})-(\d{4})/,"$1-$2-$3")});
												$(this).val(function(a,b){return b.replace(/\((\d{3})\)(\d{3})-(\d{4})/,"$1-$2-$3")});
												$(this).val(function(a,b){return b.replace(/\((\d{3})\)(\d{3})(\d{4})/,"$1-$2-$3")});
												$(this).val(function(a,b){return b.replace(/(\d{3})-(\d{3})(\d{4})/,"$1-$2-$3")});
												$(this).val(function(a,b){return b.replace(/(\d{3})(\d{3})(\d{4})/,"$1-$2-$3")})
											}).trigger('keyup');
										</script>
										{/literal}

										<div class="form-group">
											<label for="EditFax">Fax</label>
											<input id="form-control-4-9" class="form-control" placeholder="Fax" name="EditFax" type="tel" value="{$companyDetails.Fax}">
										</div>
										
										<div class="form-group">
											<label for="EditEmail">Email</label>
											<input id="form-control-4-8" class="form-control" placeholder="Email" name="EditEmail" type="email" value="{$companyDetails.Email}">
										</div>
										
										<h4 class="subtitle mgb20">Location Information</h4>
										
										<div class="form-group">
											<label for="EditAddress">Address</label>
											<input id="form-control-4-1" class="form-control" placeholder="Address" name="EditAddress" type="text" value="{$companyDetails.Address}">
										</div>

										<div class="form-group">
											<label for="EditCity">City</label>
											<input id="form-control-4-2" class="form-control" placeholder="City" name="EditCity" type="text" value="{$companyDetails.City}">
										</div>

										<div class="form-group">
											<label for="EditState">State</label>
											<input id="form-control-4-3" class="form-control" placeholder="State" name="EditState" type="text" value="{$companyDetails.State}" pattern="[A-Z]{ldelim}2{rdelim}" title="This field can only contain 2 uppercase letters (use state abbreviation please).">
										</div>

										<div class="form-group">
											<label for="EditZip">Zip</label>
											<input id="form-control-4-4" class="form-control" placeholder="Zip" name="EditZip" type="text" value="{$companyDetails.Zip}" pattern="[0-9-]{ldelim}5,{rdelim}" title="This field can only contain numbers & hyphens (min 5 characters).">
										</div>

										<div class="form-group">
											<label for="EditCountry">Country</label>
											<input id="form-control-4-5" class="form-control" placeholder="Country" name="EditCountry" type="text" value="{$companyDetails.Country}">
										</div>
										
										<h4 class="subtitle">Mapping Links</h4>
										
										<p style="color:#bf1d18" class="mgb25">
											<i>*Contact a {$OurCompanyName} associate if you need assistance with this section.</i>
										</p>
										
										<div class="form-group">
											<label for="EditCompanyMapLink">
												Map Link URL (business location) <small class="disp-b clr-primary"><i>Example: from your location on <a href="https://www.google.com/maps" title="Google Maps" target="_blank">Google Maps</a> "Share" icon, this is the url found in the "Send a link" area.</i></small>
											</label>
											<input id="form-control-1-4" class="form-control" name="EditCompanyMapLink" type="url" value="{$companyDetails.CompanyMapLink}" placeholder="Map link" />
										</div>

										<div class="form-group">
											<label for="EditCompanyMap">
												Map Embed URL (business location) <small class="disp-b clr-primary"><i>Example: from your location on <a href="https://www.google.com/maps" title="Google Maps" target="_blank">Google Maps</a> "Share" icon, this is the url found in the "Embed a map" iframe ("src" attribute).</i></small>
											</label>
											<input id="form-control-1-5" class="form-control" name="EditCompanyMap" type="url" value="{$companyDetails.CompanyMap}" placeholder="Map embed link" />
										</div>

										<div class="form-group">
											<button form='EditCompany' class="btn btn-warning mgt10 pull-left" type="submit">UPDATE/SAVE YOUR CONTACT INFO</button>
											<div style="clear:both;"></div>
										</div>

									</details><!-- /.accordion.contact -->

									<!-- Social Media -->
									<details class="accordion social">
										<summary class="heading">Social Media</summary>

										<div class="form-group">
											<label for="EditFacebookURL">Facebook URL</label>
											<input id="form-control-5-1" class="form-control" placeholder="https://www.facebook.com/userName/" name="EditFacebookURL" type="url" value="{$companyDetails.FacebookURL}">
										</div>

										<div class="form-group">
											<label for="EditTwitterURL">Twitter URL</label>
											<input id="form-control-5-2" class="form-control" placeholder="https://twitter.com/profileName" name="EditTwitterURL" type="url" value="{$companyDetails.TwitterURL}">
										</div>

										<div class="form-group">
											<label for="EditYoutubeURL">Youtube URL</label>
											<input id="form-control-5-3" class="form-control" placeholder="https://www.youtube.com/channel/channel" name="EditYoutubeURL" type="url" value="{$companyDetails.YoutubeURL}">
										</div>

										<div class="form-group">
											<label for="EditInstagramURL">Instagram URL</label>
											<input id="form-control-5-4" class="form-control" placeholder="https://www.instagram.com/profileName/" name="EditInstagramURL" type="url" value="{$companyDetails.InstagramURL}">
										</div>

										<div class="form-group">
											<label for="EditLinkedInURL">LinkedIn URL</label>
											<input id="form-control-5-5" class="form-control" placeholder="https://www.linkedin.com/company/company-name/" name="EditLinkedInURL" type="url" value="{$companyDetails.LinkedInURL}">
										</div>

										<div class="form-group">
											<label for="EditPinterestURL">Pinterest URL</label>
											<input id="form-control-5-6" class="form-control" placeholder="https://www.pinterest.com/user-name/" name="EditPinterestURL" type="url" value="{$companyDetails.PinterestURL}">
										</div>

										<div class="form-group">
											<button form='EditCompany' class="btn btn-warning mgt10 pull-left" type="submit">UPDATE/SAVE YOUR SOCIAL MEDIA</button>
											<div style="clear:both;"></div>
										</div>

									</details><!-- /.accordion.social -->

									{*!------ blocked content ---------
									<!-- Company Logo -->
									<details class="accordion logo">
										<summary class="heading">Logo</summary>

											<div>
												<input type="button" id="upload-btn1" class="btn btn-default clearfix" value="UPLOAD 1x1 LOGO" />
												<span class="pdl8 vertalignm"><i>Must be .jpg, .png, or .gif (200KB max file size).</i></span>
												<div id="errormsg1" class="clearfix redtext"></div>
												<div id="pic-progress-wrap1" class="progress-wrap mgt10 mgb10"></div>
												<div id="picbox1" class="clear pdt0 pdb10"></div>
											</div>

											{literal}
											<script>
												function safe_tags( str ) {
													return String( str )
													.replace( /&/g, '&amp;' )
													.replace( /"/g, '&quot;' )
													.replace( /'/g, '&#39;' )
													.replace( /</g, '&lt;' )
													.replace( />/g, '&gt;' );
												}
												var btn1 = document.getElementById('upload-btn1'),
												wrap1 = document.getElementById('pic-progress-wrap1'),
												picBox1 = document.getElementById('picbox1'),
												errBox1 = document.getElementById('errormsg1'),
												feedImage1 = document.getElementById('EditLogoOneByOne');
												var uploader1 = new ss.SimpleUpload({
													button: btn1,
													url: '/ajax/adminuploader.php',
													progressUrl: '/ajax/adminuploadprogress.php',
													name: 'uploadfile',
													data: {customname: "{/literal}{$companyDetails.CompanyID}{literal}1x1", dirname: "company"},
													multiple: true,
													maxUploads: 2,
													maxSize: 210,
													allowedExtensions: ['jpg', 'jpeg', 'png', 'gif'],
													accept: 'image/*',
													hoverClass: 'btn-hover',
													focusClass: 'active',
													disabledClass: 'disabled',
													responseType: 'json',
													onExtError: function(filename, extension) {
														alert(filename + ' is not a permitted file type.'+"\n\n"+' Only png, jpg, and gif files are allowed.');
													},
													onSizeError: function(filename, fileSize) {
														alert(filename + ' has a file size that is too big. 200KB is the max file size for a featured article image. Reduce the file size of your image and try again... Thanks!');
													},
													onSubmit: function(filename, ext) {
														var prog1 = document.createElement('div'),
														outer1 = document.createElement('div'),
														bar1 = document.createElement('div'),
														size1 = document.createElement('div');
														prog1.className = 'prog';
														size1.className = 'size';
														outer1.className = 'progress progress-striped active';
														bar1.className = 'progress-bar progress-bar-success';
														outer1.appendChild(bar1);
														prog1.innerHTML = '<span style="vertical-align:middle;">'+safe_tags(filename)+' - </span>';
														prog1.appendChild(size1);
														prog1.appendChild(outer1);
														wrap1.appendChild(prog1); // 'wrap' is an element on the page
														this.setProgressBar(bar1);
														this.setProgressContainer(prog1);
														this.setFileSizeBox(size1);
														errBox1.innerHTML = '';
														btn1.value = 'UPLOAD 1x1 LOGO';
													},
													startXHR: function() {
														// Dynamically add a "Cancel" button to be displayed when upload begins
														// By doing it here ensures that it will only be added in browses which
														// support cancelling uploads
														var abort1 = document.createElement('button');
														wrap1.appendChild(abort1);
														abort1.className = 'btn btn-small btn-info';
														abort1.innerHTML = 'Cancel';
														// Adds click event listener that will cancel the upload
														// The second argument is whether the button should be removed after the upload
														// true = yes, remove abort button after upload
														// false/default = do not remove
														this.setAbortBtn(abort1, true);
													},
													onComplete: function(filename, response) {
														if (!response) {
															errBox1.innerHTML = 'Unable to upload file';
															return;
														}
														if (response.success === true) {
															//alert(response.file);
															$('#EditLogoOneByOne').val('/img/search/company/'+response.file);
														} else {
															if (response.msg)  {
																errBox1.innerHTML = response.msg;
															} else {
																errBox1.innerHTML = 'Unable to upload file';
															}
														}
													}
												});
											</script>
											{/literal}

											<div class="row">
												<div class="{$Columns12}">
													<div class="form-group">
														<label for="EditLogoOneByOne" class="">Logo 1x1</label>
														<input type='text' class='text-input form-control' id='EditLogoOneByOne' name='EditLogoOneByOne' value='{$companyDetails.LogoOneByOne}' />
													</div>
												</div>
											</div>

											<div>
												<input type="button" id="upload-btn2" class="btn btn-default clearfix" value="UPLOAD 4x3 LOGO" />
												<span class="pdl8 vertalignm"><i>Must be .jpg, .png, or .gif (200KB max file size).</i></span>
												<div id="errormsg2" class="clearfix redtext"></div>
												<div id="pic-progress-wrap2" class="progress-wrap mgt10 mgb10"></div>
												<div id="picbox2" class="clear pdt0 pdb10"></div>
											</div>

											{literal}
											<script>
												var btn2 = document.getElementById('upload-btn2'),
												wrap2 = document.getElementById('pic-progress-wrap2'),
												picBox2 = document.getElementById('picbox2'),
												errBox2 = document.getElementById('errormsg2'),
												feedImage2 = document.getElementById('EditLogoFourByThree');
												var uploader2 = new ss.SimpleUpload({
													button: btn2,
													url: '/ajax/adminuploader.php',
													progressUrl: '/ajax/adminuploadprogress.php',
													name: 'uploadfile',
													data: {
														customname: "{/literal}{$companyDetails.CompanyID}{literal}4x3", 
														dirname: "company"
													},
													multiple: true,
													maxUploads: 2,
													maxSize: 210,
													allowedExtensions: ['jpg', 'jpeg', 'png', 'gif'],
													accept: 'image/*',
													hoverClass: 'btn-hover',
													focusClass: 'active',
													disabledClass: 'disabled',
													responseType: 'json',
													onExtError: function(filename, extension) {
														alert(filename + ' is not a permitted file type.'+"\n\n"+' Only png, jpg, and gif files are allowed.');
													},
													onSizeError: function(filename, fileSize) {
														alert(filename + ' has a file size that is too big. 200KB is the max file size for a featured article image. Reduce the file size of your image and try again... Thanks!');
													},
													onSubmit: function(filename, ext) {
														var prog2 = document.createElement('div'),
														outer2 = document.createElement('div'),
														bar2 = document.createElement('div'),
														size2 = document.createElement('div');
														prog2.className = 'prog';
														size2.className = 'size';
														outer2.className = 'progress progress-striped active';
														bar2.className = 'progress-bar progress-bar-success';
														outer2.appendChild(bar2);
														prog2.innerHTML = '<span style="vertical-align:middle;">'+safe_tags(filename)+' - </span>';
														prog2.appendChild(size2);
														prog2.appendChild(outer2);
														wrap2.appendChild(prog2); // 'wrap' is an element on the page
														this.setProgressBar(bar2);
														this.setProgressContainer(prog2);
														this.setFileSizeBox(size2);
														errBox2.innerHTML = '';
														btn2.value = 'UPLOAD 4x3 LOGO';
													},
													startXHR: function() {
														// Dynamically add a "Cancel" button to be displayed when upload begins
														// By doing it here ensures that it will only be added in browses which
														// support cancelling uploads
														var abort2 = document.createElement('button');
														wrap2.appendChild(abort2);
														abort2.className = 'btn btn-small btn-info';
														abort2.innerHTML = 'Cancel';
														// Adds click event listener that will cancel the upload
														// The second argument is whether the button should be removed after the upload
														// true = yes, remove abort button after upload
														// false/default = do not remove
														this.setAbortBtn(abort2, true);
													},
													onComplete: function(filename, response) {
														if (!response) {
															errBox2.innerHTML = 'Unable to upload file';
															return;
														}
														if (response.success === true) {
															//feedImage2.value = '/img/search/company/'+response.file;
															$('#EditLogoFourByThree').val('/img/search/company/'+response.file);
														} else {
															if (response.msg) {
																errBox2.innerHTML = response.msg;
															} else {
																errBox2.innerHTML = 'Unable to upload file';
															}
														}
													}
												});
											</script>
											{/literal}

											<div class="row">
											<div class="{$Columns12}">
												<div class="form-group">
													<label for="EditLogoFourByThree" class="">Logo 4x3</label>
													<input type='text' class='text-input form-control' id='EditLogoFourByThree' name='EditLogoFourByThree' value='{$companyDetails.LogoFourByThree}' />
												</div>
											</div>
										</div>

										<div>
											<input type="button" id="upload-btn3" class="btn btn-default clearfix" value="UPLOAD 16x9 LOGO" />
											<span class="pdl8 vertalignm"><i>Must be .jpg, .png, or .gif (200KB max file size).</i></span>
											<div id="errormsg3" class="clearfix redtext"></div>
											<div id="pic-progress-wrap3" class="progress-wrap mgt10 mgb10"></div>
											<div id="picbox3" class="clear pdt0 pdb10"></div>
										</div>

										{literal}
										<script>
											var btn3 = document.getElementById('upload-btn3'),
											wrap3 = document.getElementById('pic-progress-wrap3'),
											picBox3 = document.getElementById('picbox3'),
											errBox3 = document.getElementById('errormsg3'),
											feedImage3 = document.getElementById('EditLogoSixteenByNine');
											var uploader3 = new ss.SimpleUpload({
												button: btn3,
												url: '/ajax/adminuploader.php',
												progressUrl: '/ajax/adminuploadprogress.php',
												name: 'uploadfile',
												data: {
													customname: "{/literal}{$companyDetails.CompanyID}{literal}16x9", 
													dirname: "company"
												},
												multiple: true,
												maxUploads: 2,
												maxSize: 210,
												allowedExtensions: ['jpg', 'jpeg', 'png', 'gif'],
												accept: 'image/*',
												hoverClass: 'btn-hover',
												focusClass: 'active',
												disabledClass: 'disabled',
												responseType: 'json',
												onExtError: function(filename, extension) {
													alert(filename + ' is not a permitted file type.'+"\n\n"+' Only png, jpg, and gif files are allowed.');
												},
												onSizeError: function(filename, fileSize) {
													alert(filename + ' has a file size that is too big. 200KB is the max file size for a featured article image. Reduce the file size of your image and try again... Thanks!');
												},
												onSubmit: function(filename, ext) {
													var prog3 = document.createElement('div'),
													outer3 = document.createElement('div'),
													bar3 = document.createElement('div'),
													size3 = document.createElement('div');
													prog3.className = 'prog';
													size3.className = 'size';
													outer3.className = 'progress progress-striped active';
													bar3.className = 'progress-bar progress-bar-success';
													outer3.appendChild(bar3);
													prog3.innerHTML = '<span style="vertical-align:middle;">'+safe_tags(filename)+' - </span>';
													prog3.appendChild(size3);
													prog3.appendChild(outer3);
													wrap3.appendChild(prog3); // 'wrap' is an element on the page
													this.setProgressBar(bar3);
													this.setProgressContainer(prog3);
													this.setFileSizeBox(size3);
													errBox3.innerHTML = '';
													btn3.value = 'UPLOAD 16x9 LOGO';
												},
												startXHR: function() {
													// Dynamically add a "Cancel" button to be displayed when upload begins
													// By doing it here ensures that it will only be added in browses which
													// support cancelling uploads
													var abort3 = document.createElement('button');
													wrap3.appendChild(abort3);
													abort3.className = 'btn btn-small btn-info';
													abort3.innerHTML = 'Cancel';
													// Adds click event listener that will cancel the upload
													// The second argument is whether the button should be removed after the upload
													// true = yes, remove abort button after upload
													// false/default = do not remove
													this.setAbortBtn(abort3, true);
												},
												onComplete: function(filename, response) {
													if (!response) {
														errBox3.innerHTML = 'Unable to upload file';
														return;
													}
													if (response.success === true) {
														//feedImage3.value = '/img/search/company/'+response.file;
														$('#EditLogoSixteenByNine').val('/img/search/company/'+response.file);
													} else {
														if (response.msg)  {
															errBox3.innerHTML = response.msg;
														} else {
															errBox3.innerHTML = 'Unable to upload file';
														}
													}
												}
											});
										</script>
										{/literal}

										<div class="row">
											<div class="{$Columns12}">
												<div class="form-group">
													<label for="EditLogoSixteenByNine" class="">Logo 16x9</label>
													<input type='text' class='text-input form-control' id='EditLogoSixteenByNine' name='EditLogoSixteenByNine' value='{$companyDetails.LogoSixteenByNine}' />
												</div>
											</div>
										</div>

										<div class="form-group">
											<button form='EditCompany' class="btn btn-warning mgt10 pull-left" type="submit">UPDATE/SAVE YOUR LOGO</button>
											<div style="clear:both;"></div>
										</div>

									</details><!-- /.accordion.logo -->
									---- /end blocked content ----!*}

									{*!------ blocked content ---------
									<!-- Schema Type -->
									<details class="accordion schema">
										<summary class="heading">Schema Type</summary>

									</details><!-- /.accordion.schema -->
									---- /end blocked content ----!*}

									{*!------ blocked content ---------
									<!-- Audience -->
									<details class="accordion audience">
										<summary class="heading">Audience</summary>

									</details><!-- /.accordion.audience -->
									---- /end blocked content ----!*}


									<!-- Tracking Data -->
									<details class="accordion tracking">
										<summary class="heading">Tracking</summary>
										
										<div class="form-group">
											<label for="EditGoogleVerification">Google Verification</label>
											<input id="form-control-7-1" class="form-control" placeholder="Google Verification" name="EditGoogleVerification" type="text" value="{$companyDetails.GoogleVerification}">
										</div>
										
										<div class="form-group">
											<label for="EditAnalyticsID">Analytics Tracking ID</label>
											<input id="form-control-7-2" class="form-control" placeholder="Analytics Tracking ID" name="EditAnalyticsID" type="text" value="{$companyDetails.AnalyticsID}">
										</div>
										
										<div class="form-group">
											<label for="EditAnalyticsAPIID">Analytics Google API ID</label>
											<input id="form-control-7-3" class="form-control" placeholder="Analytics API ID" name="EditAnalyticsAPIID" type="text" value="{$companyDetails.AnalyticsAPIID}">
										</div>
										
										<div class="form-group">
											<label for="EditFacebookPixel">Facebook Pixel</label>
											<input id="form-control-7-4" class="form-control" placeholder="Facebook Pixel" name="EditFacebookPixel" type="text" value="{$companyDetails.FacebookPixel}">
										</div>
										
										<div class="form-group">
											<label for="EditRecaptchaKey">Recaptcha Key</label>
											<input id="form-control-7-5" class="form-control" placeholder="Recaptcha Key" name="EditRecaptchaKey" type="text" value="{$companyDetails.RecaptchaKey}">
										</div>

										<div class="form-group">
											<label for="EditRecaptchaSecret">Recaptcha Secret</label>
											<input id="form-control-7-6" class="form-control" placeholder="Recaptcha Secret" name="EditRecaptchaSecret" type="text" value="{$companyDetails.RecaptchaSecret}">
										</div>
										
										<div class="form-group">
											<button form='EditCompany' class="btn btn-warning mgt10 pull-left" type="submit">UPDATE/SAVE YOUR TRACKING DATA</button>
											<div style="clear:both;"></div>
										</div>

									</details><!-- /.accordion.tracking -->

								</div><!-- /#accordion -->


								{*!----- blocked content -------
								<div class="form-group">
									<label for="EditInfluencerOrAdvocatee">Influencer or Advocate</label>
									<select id="form-control-3" class="form-control" name="EditInfluencerOrAdvocate">
									<option value='Influencer' {if $companyDetails.InfluencerOrAdvocate == 'Influencer'}selected{/if}>Influencer</option>
									<option value='Advocate' {if $companyDetails.InfluencerOrAdvocate == 'Advocate'}selected{/if}>Advocate</option>
									</select>
								</div>

								<div class="form-group">
									<div class="col-sm-12">
										<label for="form-control-3">Custom file input</label>
									</div>
									<div class="col-sm-9">
										<p class="help-block">
											<small>Click the button to the right to upload a image.</small>
										</p>
									</div>
									<div class="col-sm-3">
										<div id='upload_thumb' style='position:relative;height:50px;'>
											<div id='pickprofilehold'>
												{if $companyDetails.CompanyLogo != ''}
												<img id='thumbnailpic' style='position:absolute;bottom:0px;left:0px;' width=50 height=50 src='{$THEFULLURL}thumbnails/{$companyDetails.CompanyLogo}' />
												{else}
												<img id='thumbnailpic' style='position:absolute;bottom:0px;left:0px;' width=50 height=50 src='{$THEFULLURL}img/clear.png' />
												{/if}
												<a href='#' style='display:block;position:absolute;bottom:0px;left:0px;width:50px;height:50px;z-index:2;' id='pickprofile'></a>
											</div>
											<div id='picprogress' style='position:absolute;top:50px;left:20px;font-size:10px;color:#b2830d;'></div>
										</div>
									</div>
								</div>

								<div class="form-group">
									<button form='EditCompany' class="btn btn-warning mgt10 pull-left" type="submit">UPDATE/SAVE YOUR COMPANY</button>
								</div>
								-------------------------------------!*}

							</form>
						</div><!-- /#LeadDetails -->

					</div>
				</div>
			</div>
		</div>

		<div style='position:relative;clear:both;'></div>

	</div>
{/strip}

{include file="/core/back/backfooter.tpl"}