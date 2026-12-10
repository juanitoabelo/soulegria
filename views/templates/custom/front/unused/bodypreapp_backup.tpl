{include file="/custom/front/header.tpl"}
{strip}

	{literal}
	<style type="text/css">
		#pre_app .banner{padding:4rem 1.5rem}
		@media (min-width:768px){#pre_app .banner{padding:4rem 3rem}}
		@media (min-width:992px){#pre_app .banner{padding:5rem 3rem}}
		@media (min-width:1200px){#pre_app .banner{padding:6rem 3rem}}
		.pre_app_wrap{border:1px solid var(--gray_t5);padding:3rem 2rem}
		.pre_app_wrap .fa-horizontal-rule{top:.4rem;line-height:.35}
		.pre_app_wrap .fal.fa-horizontal-rule{right:.075rem;font-size:1.4rem}
		.pre_app_wrap .far.fa-horizontal-rule{right:.25rem;font-size:1.5rem}
		.pre_app_wrap .fas.fa-horizontal-rule{right:.4rem;font-size:1.6rem}
		.pre_app_wrap hr{margin:2rem 0 3rem;border-top:2px solid var(--gray_t5)}
		#pre_app input:not([type="checkbox"]),#pre_app select{height:44px}
		#pre_app input,#pre_app select,#pre_app textarea{margin-bottom:2rem}
		#pre_app input[type="checkbox"]{margin:0 .5rem 0 0}
		#pre_app input[type="checkbox"]+label{display:inline;margin:0;font-size:1.45rem;font-style:italic}
		#pre_app h6.separator{margin:2rem 0 0;font-size:1.8rem;font-weight:700;text-transform:uppercase;letter-spacing:.05rem;color:var(--primary)}
		#pre_app .separator+hr{margin:0 0 3rem;border-top-color:var(--primary_t3)}
		#pre_app .btn.bg-success-hover:hover{border-color:var(--success);background-color:var(--success)}
		@media (min-width:576px){#pre_app input[type="checkbox"]{margin-right:1rem}}
	</style>
	{/literal}

	<!-- Begin PreApp Page -->
  <article id="page-content" class="pre_app">
		<div class="container-fluid px-0">

			<!-- Header/Title -->
			<header class="banner bg-light-2 shadow-sm">
				<div class="container section flush">
					<div class="row justify-content-center">
						<div class="col-12 align-self-center text-center">
							<h1 class="">
								<span class="d-block h2 my-0 font-script text-uppercase">{$CompanyNameShort} Pre-Application</span>
							</h1>
							<p class="font-18 font-md-20 text-underline">Thank you for your interest {$leadDetails.FirstName}!</p>
							<p class="font-md-18">
								To serve you much faster, please complete our <br class="d-none d-sm-block" />"FAST TRACK" Pre-Application below.
							</p>
							<p class="italic mb-0">
								The more information you provide, the better we can process <br class="d-sm-block-only" />your pre-app... <br class="d-none d-md-block" />and help fulfill your aviation career dreams!
							</p>
						</div><!-- /.col -->
					</div><!-- /.row -->
				</div><!-- /.container -->
			</header><!-- /.banner -->

			<!-- Page Content -->
			<div class="container section">
				<div class="row">

					<section class="col-12 offset-lg-half col-lg-11 offset-xl-1 col-xl-10">

						<!-- Begin Pre-App -->
						<div class="pre_app_wrap shadow-sm">

							<div class="mb-30 mb-lg-40 text-center">
								<div class="d-inline-block text-primary">
									<i class="d-block fal fa-horizontal-rule"></i>
									<i class="d-block far fa-horizontal-rule"></i>
									<i class="d-block fas fa-horizontal-rule"></i>
								</div>
								<h4 class="d-inline-block mb-0 italic text-primary">FAST TRACK</h4>
								<h5 class="text-gray-s3 font-600">Pre-Application</h5>
							</div>

							<!-- Pre-App Form -->
							<form id="pre_app" name="{$FormName}" action="/api/newleadformpreapp/" method="post">
								<div class="d-none">
									<input type="hidden" name="LeadID" value="{$leadID}" />
									<input type="hidden" name="LandingPageID" value="0" />
									<input type="hidden" name="ReturnURL" value="/thanks/" />
									<input type="hidden" name="DoRecaptcha" value="{$RecaptchaSecret}" />
								</div>

								<div class="row gutters-half gutters-lg-10">

									<!--== PERSONAL INFO ==-->
									<div class="col-12">
										<h6 class="separator">Personal Info</h6>
										<hr class="" />
									</div>

									<!-- First name -->
									<div class="col-12 col-md-6">
										<label class="">First Name *</label>
										<input class="bg-white" type="text" name="EditFirstName" title="'First Name' field is required." value="{$leadDetails.FirstName}" required />
									</div>
									<!-- Last name -->
									<div class="col-12 col-md-6">
										<label class="">Last Name *</label>
										<input class="bg-white" type="text" name="EditLastName" title="'Last Name' field is required." value="{$leadDetails.LastName}" required />
									</div>
									<!-- Street Address -->
									<div class="col-12">
										<label class="">Street Address</label>
										<input class="bg-white" type="text" name="EditShippingAddress1" placeholder="123 Main St" value="{$leadDetails.ShippingAddress1}" />
									</div>
									<!-- City -->
									<div class="col-12 col-md-6">
										<label class="">City *</label>
										<input class="bg-white" type="text" name="EditShippingCity" title="'City' field is required." value="{$leadDetails.ShippingCity}" required />
									</div><!-- /.col -->
									<!-- State -->
									<div class="col-12 col-md-6 col-lg-3">
										<label class="">State *</label>
											<select class="bg-white" name="EditShippingState" title="'State' field is required." required>
												<option value="">– Select –</option>
												<option {if $leadDetails.ShippingState eq 'Alabama'}selected {/if}value="Alabama">Alabama</option><option {if $leadDetails.ShippingState eq 'Alaska'}selected {/if}value="Alaska">Alaska</option><option {if $leadDetails.ShippingState eq 'Arizona'}selected {/if}value="Arizona">Arizona</option><option {if $leadDetails.ShippingState eq 'Arkansas'}selected {/if}value="Arkansas">Arkansas</option><option {if $leadDetails.ShippingState eq 'California'}selected {/if}value="California">California</option><option {if $leadDetails.ShippingState eq 'Colorado'}selected {/if}value="Colorado">Colorado</option><option {if $leadDetails.ShippingState eq 'Connecticut'}selected {/if}value="Connecticut">Connecticut</option><option {if $leadDetails.ShippingState eq 'Delaware'}selected {/if}value="Delaware">Delaware</option><option {if $leadDetails.ShippingState eq 'Washington DC'}selected {/if}value="Washington DC">DC Area</option><option {if $leadDetails.ShippingState eq 'Florida'}selected {/if}value="Florida">Florida</option><option {if $leadDetails.ShippingState eq 'Georgia'}selected {/if}value="Georgia">Georgia</option><option {if $leadDetails.ShippingState eq 'Hawaii'}selected {/if}value="Hawaii">Hawaii</option><option {if $leadDetails.ShippingState eq 'Idaho'}selected {/if}value="Idaho">Idaho</option><option {if $leadDetails.ShippingState eq 'Illinois'}selected {/if}value="Illinois">Illinois</option><option {if $leadDetails.ShippingState eq 'Indiana'}selected {/if}value="Indiana">Indiana</option><option {if $leadDetails.ShippingState eq 'Iowa'}selected {/if}value="Iowa">Iowa</option><option {if $leadDetails.ShippingState eq 'Kansas'}selected {/if}value="Kansas">Kansas</option><option {if $leadDetails.ShippingState eq 'Kentucky'}selected {/if}value="Kentucky">Kentucky</option><option {if $leadDetails.ShippingState eq 'Louisiana'}selected {/if}value="Louisiana">Louisiana</option><option {if $leadDetails.ShippingState eq 'Maine'}selected {/if}value="Maine">Maine</option><option {if $leadDetails.ShippingState eq 'Maryland'}selected {/if}value="Maryland">Maryland</option><option {if $leadDetails.ShippingState eq 'Massachusetts'}selected {/if}value="Massachusetts">Massachusetts</option><option {if $leadDetails.ShippingState eq 'Michigan'}selected {/if}value="Michigan">Michigan</option><option {if $leadDetails.ShippingState eq 'Minnesota'}selected {/if}value="Minnesota">Minnesota</option><option {if $leadDetails.ShippingState eq 'Mississippi'}selected {/if}value="Mississippi">Mississippi</option><option {if $leadDetails.ShippingState eq 'Missouri'}selected {/if}value="Missouri">Missouri</option><option {if $leadDetails.ShippingState eq 'Montana'}selected {/if}value="Montana">Montana</option><option {if $leadDetails.ShippingState eq 'Nebraska'}selected {/if}value="Nebraska">Nebraska</option><option {if $leadDetails.ShippingState eq 'Nevada'}selected {/if}value="Nevada">Nevada</option><option {if $leadDetails.ShippingState eq 'New Hampshire'}selected {/if}value="New Hampshire">New Hampshire</option><option {if $leadDetails.ShippingState eq 'New Jersey'}selected {/if}value="New Jersey">New Jersey</option><option {if $leadDetails.ShippingState eq 'New Mexico'}selected {/if}value="New Mexico">New Mexico</option><option {if $leadDetails.ShippingState eq 'New York'}selected {/if}value="New York">New York</option><option {if $leadDetails.ShippingState eq 'North Carolina'}selected {/if}value="North Carolina">North Carolina</option><option {if $leadDetails.ShippingState eq 'North Dakota'}selected {/if}value="North Dakota">North Dakota</option><option {if $leadDetails.ShippingState eq 'Ohio'}selected {/if}value="Ohio">Ohio</option><option {if $leadDetails.ShippingState eq 'Oklahoma'}selected {/if}value="Oklahoma">Oklahoma</option><option {if $leadDetails.ShippingState eq 'Oregon'}selected {/if}value="Oregon">Oregon</option><option {if $leadDetails.ShippingState eq 'Pennsylvania'}selected {/if}value="Pennsylvania">Pennsylvania</option><option {if $leadDetails.ShippingState eq 'Rhode Island'}selected {/if}value="Rhode Island">Rhode Island</option><option {if $leadDetails.ShippingState eq 'South Carolina'}selected {/if}value="South Carolina">South Carolina</option><option {if $leadDetails.ShippingState eq 'South Dakota'}selected {/if}value="South Dakota">South Dakota</option><option {if $leadDetails.ShippingState eq 'Tennessee'}selected {/if}value="Tennessee">Tennessee</option><option {if $leadDetails.ShippingState eq 'Texas'}selected {/if}value="Texas">Texas</option><option {if $leadDetails.ShippingState eq 'Utah'}selected {/if}value="Utah">Utah</option><option {if $leadDetails.ShippingState eq 'Vermont'}selected {/if}value="Vermont">Vermont</option><option {if $leadDetails.ShippingState eq 'Virginia'}selected {/if}value="Virginia">Virginia</option><option {if $leadDetails.ShippingState eq 'Washington'}selected {/if}value="Washington">Washington</option><option {if $leadDetails.ShippingState eq 'West Virginia'}selected {/if}value="West Virginia">West Virginia</option><option {if $leadDetails.ShippingState eq 'Wisconsin'}selected {/if}value="Wisconsin">Wisconsin</option><option {if $leadDetails.ShippingState eq 'Wyoming'}selected {/if}value="Wyoming">Wyoming</option>
											</select>
									</div><!-- /.col -->
									<!-- Zip Code -->
									<div class="col-12 col-md-6 col-lg-3">
										<label class="">Zip Code *</label>
										<input class="bg-white" type="text" name="EditShippingZip" title="'Zip Code' field is required." value="{$leadDetails.ShippingZip}" required />
									</div><!-- /.col -->
									<!-- Country -->
									<div class="col-12 col-md-6">
										<label class="">Country</label>
										<select class="bg-white" name="EditShippingCountry">
											<option value="">– Select –</option><option {if $leadDetails.ShippingCountry eq 'US'}selected {/if}value="US">United States</option><option value="AF">Afghanistan</option><option value="AL">Albania</option><option value="DZ">Algeria</option><option value="AS">American Samoa</option><option value="AD">Andorra</option><option value="AO">Angola</option><option value="AI">Anguilla</option><option value="AQ">Antarctica</option><option value="AG">Antigua</option><option value="AN">Antilles</option><option value="AR">Argentina</option><option value="AM">Armenia</option><option value="AW">Aruba</option><option value="AU">Australia</option><option value="AT">Austria</option><option value="AZ">Azerbaijan</option><option value="BS">Bahamas</option><option value="BH">Bahrain</option><option value="BD">Bangladesh</option><option value="BB">Barbados</option><option value="AG">Barbuda</option><option value="BY">Belarus</option><option value="BE">Belgium</option><option value="BZ">Belize</option><option value="BJ">Benin</option><option value="BM">Bermuda</option><option value="BT">Bhutan</option><option value="BO">Bolivia</option><option value="BA">Bosnia</option><option value="BW">Botswana</option><option value="BV">Bouvet Island</option><option value="BR">Brazil</option><option value="IO">British Indian Ocean Territory</option><option value="VG">British Virgin Islands</option><option value="BN">Brunei</option><option value="BG">Bulgaria</option><option value="BF">Burkina Faso</option><option value="BI">Burundi</option><option value="TC">Caicos islands</option><option value="KH">Cambodia</option><option value="CM">Cameroon</option><option value="CA">Canada</option><option value="CV">CapeVerde</option><option value="KY">Cayman Islands</option><option value="CF">Central African Republic</option><option value="TD">Chad</option><option value="CL">Chile</option><option value="CN">China</option><option value="CX">Christmas Island</option><option value="CC">Cocos (Keeling) Islands</option><option value="CO">Colombia</option><option value="KM">Comoros</option><option value="CG">Congo</option><option value="CK">Cook Islands</option><option value="CR">Costa Rica</option><option value="CI">Côte d'Ivoire</option><option value="HR">Croatia</option><option value="CU">Cuba</option><option value="CY">Cyprus</option><option value="CZ">Czech Republic</option><option value="DK">Denmark</option><option value="DJ">Djibouti</option><option value="DM">Dominica</option><option value="DO">Dominican Republic</option><option value="EC">Ecuador</option><option value="EG">Egypt</option><option value="SV">El Salvador</option><option value="GQ">Equatorial Guinea</option><option value="ER">Eritrea</option><option value="EE">Estonia</option><option value="ET">Ethiopia</option><option value="FK">Falkland Islands</option><option value="FJ">Fiji</option><option value="FI">Finland</option><option value="FO">Faroe Islands</option><option value="FR">France</option><option value="TF">French Southern Territories</option><option value="GF">French Guiana</option><option value="PF">French Polynesia</option><option value="WF">Futuna</option><option value="GA">Gabon</option><option value="GM">Gambia</option><option value="GE">Georgia</option><option value="DE">Germany</option><option value="GH">Ghana</option><option value="GI">Gibraltar</option><option value="GR">Greece</option><option value="GL">Greenland</option><option value="GD">Grenada</option><option value="VC">Grenadines</option><option value="GP">Guadeloupe</option><option value="GU">Guam</option><option value="GT">Guatemala</option><option value="VE">Guatire, Venezuela</option><option value="GG">Guernsey</option><option value="GN">Guinea</option><option value="GW">Guinea-Bissau</option><option value="GY">Guyana</option><option value="HT">Haiti</option><option value="HM">Heard Island and McDonald Islands</option><option value="BA">Herzegovina</option><option value="HN">Honduras</option><option value="HK">Hong kong</option><option value="HU">Hungary</option><option value="IS">Iceland</option><option value="IN">India</option><option value="ID">Indonesia</option><option value="IR">Iran</option><option value="IQ">Iraq</option><option value="IE">Ireland</option><option value="IM">Isle of Man</option><option value="IL">Israel</option><option value="IT">Italy</option><option value="JM">Jamaica</option><option value="JP">Japan</option><option value="JE">Jersey</option><option value="JO">Jordan</option><option value="KZ">Kazakhstan</option><option value="KE">Kenya</option><option value="KI">Kiribati</option><option value="KV">Kosovo</option><option value="KW">Kuwait</option><option value="KG">Kyrgyzstan</option><option value="LA">Laos</option><option value="LV">Latvia</option><option value="LB">Lebanon</option><option value="LS">Lesotho</option><option value="LR">Liberia</option><option value="LY">Libya</option><option value="LI">Liechtenstein</option><option value="LT">Lithuania</option><option value="LU">Luxembourg</option><option value="MO">Macau</option><option value="MK">Macedonia</option><option value="MG">Madagascar</option><option value="MW">Malawi</option><option value="MY">Malaysia</option><option value="MV">Maldives</option><option value="ML">Mali</option><option value="MT">Malta</option><option value="MH">Marshall Islands</option><option value="MQ">Martinique</option><option value="MR">Mauritania</option><option value="MU">Mauritius</option><option value="YT">Mayotte</option><option value="MX">Mexico</option><option value="FM">Micronesia</option><option value="PM">Miguelón</option><option value="MD">Moldova</option><option value="MC">Monaco</option><option value="MN">Mongolia</option><option value="ME">Montenegro</option><option value="MS">Montserrat</option><option value="MA">Morocco</option><option value="MZ">Mozambique</option><option value="MM">Myanmar</option><option value="NA">Namibia</option><option value="NR">Nauru</option><option value="NP">Nepal</option><option value="NL">Netherlands</option><option value="AN">Netherlands Antilles</option><option value="NC">New Caledonia</option><option value="NZ">New Zealand</option><option value="NI">Nicaragua</option><option value="NE">Niger</option><option value="NG">Nigeria</option><option value="NU">Niue</option><option value="NF">Norfolk Island</option><option value="KP">North Korea</option><option value="CY">North Cyprus</option><option value="MP">Northern Mariana Islands</option><option value="NO">Norway</option><option value="OM">Oman</option><option value="PK">Pakistan</option><option value="PW">Palau</option><option value="PS">Palestinian Territories</option><option value="PA">Panama</option><option value="PG">Papua New Guinea</option><option value="PY">Paraguay</option><option value="PE">Peru</option><option value="PH">Philippines</option><option value="PN">Pitcairn</option><option value="PL">Poland</option><option value="PT">Portugal</option><option value="PR">Puerto Rico</option><option value="QA">Qatar</option><option value="RE">Reunion</option><option value="RO">Romania</option><option value="RU">Russia</option><option value="RW">Rwanda</option><option value="BL">Saint Barthélemy</option><option value="SH">Saint Helena</option><option value="MF">Saint Martin</option><option value="KN">Saint Kitts and Nevis</option><option value="LC">Saint Lucia</option><option value="PM">Saint Pierre</option><option value="VC">Saint Vincent</option><option value="SM">San Marino</option><option value="ST">Sao Tome and Principe</option><option value="SA">Saudi Arabia</option><option value="SN">Senegal</option><option value="RS">Serbia</option><option value="SC">Seychelles</option><option value="SL">Sierra Leone</option><option value="SG">Singapore</option><option value="SX">Sint Maarten</option><option value="SK">Slovakia</option><option value="SI">Slovenia</option><option value="SB">Solomon Islands</option><option value="SO">Somalia</option><option value="GS">South Georgia and the South Sandwich Islands</option><option value="ZA">South Africa</option><option value="KR">South Korea</option><option value="ES">Spain</option><option value="LK">SriLanka</option><option value="SD">Sudan</option><option value="SR">Suriname</option><option value="SJ">Svalbard and Jan Mayen</option><option value="SZ">Swaziland</option><option value="SE">Sweden</option><option value="CH">Switzerland</option><option value="SY">Syria</option><option value="SY">Syrian Arab Republic</option><option value="TW">Taiwan</option><option value="TJ">Tajikistan</option><option value="TZ">Tanzania</option><option value="TH">Thailand</option><option value="TL">Timor-Leste (formerly East Timor)</option><option value="TG">Togo</option><option value="TK">Tokelau</option><option value="TO">Tonga</option><option value="TT">Trinidad</option><option value="TT">Trinidad and Tobago</option><option value="TN">Tunisia</option><option value="TR">Turkey</option><option value="TM">Turkmenistan</option><option value="TV">Tuvalu</option><option value="UG">Uganda</option><option value="UA">Ukraine</option><option value="UM">United States Minor Outlying Islands</option><option value="AE">United Arab Emirates</option><option value="GB">United Kingdom</option><option value="UY">Uruguay</option><option value="US">United States</option><option value="VI">US Virgin Islands</option><option value="UZ">Uzbekistan</option><option value="VU">Vanuatu</option><option value="VA">Vatican City</option><option value="VE">Venezuela</option><option value="VN">Vietnam</option><option value="WF">Wallis</option><option value="EH">Western Sahara</option><option value="WS">Western Samoa</option><option value="XW">West Indies</option><option value="YE">Yemen</option><option value="CD">Zaire</option><option value="ZM">Zambia</option><option value="ZW">Zimbabwe</option>
										</select>
									</div>
									<!-- Birth Country -->
									<div class="col-12 col-md-6">
										<label class="">Country born in?</label>
										<input class="" type="text" name="EditBirthCountry" placeholder="United States" />
									</div>

									<div class="col-12"><hr class="" /></div>

									<!-- Birth Date -->
									{math assign="minYear" equation="{$smarty.now|date_format:'%Y'} - 70"}
									{math assign="maxYear" equation="{$smarty.now|date_format:'%Y'} - 18"}
									<div class="col-12 col-md-6">
										<label class="">Date of Birth?</label>
										<input class="" type="date" name="EditPatientDOB" min="{$minYear}-{$smarty.now|date_format:'%m-%d'}" max="{$maxYear}-{$smarty.now|date_format:'%m-%d'}" />
									</div>
									<!-- Height -->
									<div class="col-6 col-md-3">
										<label class="">Height</label>
										<select class="" name="EditHeight">
											<option value="">– Select –</option>
											<option value="5ft">5'</option>
											<option value="5ft 1in">5' 1"</option>
											<option value="5ft 2in">5' 2"</option>
											<option value="5ft 3in">5' 3"</option>
											<option value="5ft 4in">5' 4"</option>
											<option value="5ft 5in">5' 5"</option>
											<option value="5ft 6in">5' 6"</option>
											<option value="5ft 7in">5' 7"</option>
											<option value="5ft 8in">5' 8"</option>
											<option value="5ft 9in">5' 9"</option>
											<option value="5ft 10in">5' 10"</option>
											<option value="5ft 11in">5' 11"</option>
											<option value="6ft">6'</option>
											<option value="6ft 1in">6' 1"</option>
											<option value="6ft 2in">6' 2"</option>
											<option value="6ft 3in">6' 3"</option>
											<option value="6ft 4in">6' 4"</option>
											<option value="6ft 5in">6' 5"</option>
											<option value="6ft 6in">6' 6"</option>
											<option value="6ft 7in">6' 7"</option>
											<option value="6ft 8in">6' 8"</option>
											<option value="6ft 9in">6' 9"</option>
											<option value="6ft 10in">6' 10"</option>
											<option value="6ft 11in">6' 11"</option>
											<option value="7+ft">7+'</option>
										</select>
									</div>
									<!-- Weight -->
									<div class="col-6 col-md-3">
										<label class="">Weight</label>
										<input class="" type="number" name="EditWeight" min="100" max="300" />
									</div>
									<!-- Internet Access -->
									<div class="col-12 col-md-6">
										<label class="">Access to computer with Internet?</label>
										<select class="bg-white" name="EditDailyInternetAccess">
											<option value="">– Select –</option>
											<option {if $leadDetails.DailyInternetAccess eq 1}selected {/if}value="1">Yes</option>
											<option {if $leadDetails.DailyInternetAccess eq 0}selected {/if}value="0">No</option>
										</select>
									</div>
									<!-- Relocate -->
									<div class="col-12 col-md-6">
										<label class="">Willing to relocate?</label>
										<select class="" name="EditIsWillRelocate">
											<option value="">– Select –</option>
											<option {if $leadDetails.IsWillRelocate eq 0}selected {/if}value="0">No</option>
											<option {if $leadDetails.IsWillRelocate eq 1}selected {/if}value="1">Yes</option>
										</select>
									</div>
									
									<div class="w-100"></div>
									
									<!-- Best Contact -->
									<div class="col-12 col-md-6">
										<label class="">Best contact method?</label>
										<select class="" name="EditBestContact">
											<option value="">– Select –</option>
											<option {if $leadDetails.BestContact eq 1}selected {/if}value="1">Phone</option>
											<option {if $leadDetails.BestContact eq 2}selected {/if}value="2">Text</option>
											<option {if $leadDetails.BestContact eq 3}selected {/if}value="3">Email</option>
										</select>
									</div>

									<!-- Best Contact Time -->
									<div class="col-12 col-md-6">
										<label class="">Best time to contact?</label>
										<select class="" name="EditDesiredTreatment">
											<option value="">– Select –</option>
											<option {if $leadDetails.DesiredTreatment eq 'Weekday mornings'}selected {/if}value="Weekday mornings">Weekday mornings</option>
											<option {if $leadDetails.DesiredTreatment eq 'Weekday evenings'}selected {/if}value="Weekday evenings">Weekday evenings</option>
											<option {if $leadDetails.DesiredTreatment eq 'Weekend mornings'}selected {/if}value="Weekend mornings">Weekend mornings</option>
											<option {if $leadDetails.DesiredTreatment eq 'Weekend evenings'}selected {/if}value="Weekend evenings">Weekend evenings</option>
											<option {if $leadDetails.DesiredTreatment eq 'Anytime'}selected {/if}value="Anytime">Anytime</option>
										</select>
									</div>

									<div class="w-100"></div>

									<!--== EDUCATION ==-->
									<div class="col-12">
										<h6 class="separator">Education</h6>
										<hr class="" />
									</div>
									<!-- Education -->
									<div class="col-12 col-md-6">
										<label class="">Highest Level of Education</label>
										<select class="bg-white" name="EditHighestEducation">
											<option value="">– Select –</option>
											<option {if $leadDetails.HighestEducation eq 'High School'}selected {/if}value="High School">High School</option><option {if $leadDetails.HighestEducation eq 'Some college'}selected {/if}value="Some college">Some college</option><option {if $leadDetails.HighestEducation eq "Associates Degree"}selected {/if}value="Associates Degree">Associate's Degree</option><option {if $leadDetails.HighestEducation eq 'RN (Diploma nurse)'}selected {/if}value="RN (Diploma nurse)">RN (Diploma nurse)</option><option {if $leadDetails.HighestEducation eq 'RN (ADN)'}selected {/if}value="RN (ADN)">RN (ADN)</option><option {if $leadDetails.HighestEducation eq "Bachelors Degree"}selected {/if}value="Bachelors Degree">Bachelor's Degree</option><option {if $leadDetails.HighestEducation eq 'BSN (nursing)'}selected {/if}value="BSN (nursing)">BSN (nursing)</option><option {if $leadDetails.HighestEducation eq "Masters Degree"}selected {/if}value="Masters Degree">Master's Degree</option><option {if $leadDetails.HighestEducation eq 'MSN (nursing)'}selected {/if}value="MSN (nursing)">MSN (nursing)</option><option {if $leadDetails.HighestEducation eq 'Doctorate (or equivalent)'}selected {/if}value="Doctorate (or equivalent)">Doctorate (or equivalent)</option>
										</select>
									</div>
									<!-- Specialization -->
									<div class="col-12 col-md-6">
										<label class="">Aviation Specialization</label>
										<select class="" name="EditSpecialization">
											<option value="">– Select –</option>
											<option value="Fixed Wing">Fixed Wing</option>
											<option value="Rotor Wing">Rotor Wing</option>
											<option value="Aviation Sciences">Aviation Sciences</option>
											<option value="Aviation Management">Aviation Management</option>
											<option value="Undetermined">Undetermined</option>
										</select>
									</div>
									<!-- Ratings/Certificates -->
									<div class="col-12">
										<label class="">Ratings/Certificates <i>(<i class="d-none d-sm-inline">if multiple, </i>separate with comma)</i></label>
										<input class="" type="text" name="EditRatings" placeholder="IFR, VFR" />
									</div>

									<div class="w-100"></div>

									<!--== MILITARY SECTION ==-->
									<div class="col-12">
										<h6 class="separator">Military</h6>
										<hr class="" />
									</div>

									<!-- Military Member? -->
									<div class="col-12 col-md-6">
										<label class="">Military/U.S. Armed Forces member?</label>
										<select id="is_military" name="IsMilitary">
											<option value="0">No</option>
											<option value="1">Yes</option>
										</select>
									</div>
									<!-- Military Status -->
									<div class="col-12 col-md-6 military_relationship">
										<label class="">Military affiliation</label>
										<select id="military_relationship" name="EditMilitaryRelationship">
											<option value="">– Select –</option>
											<option value="Servicemember (active)">Active Duty</option>
											<option value="Servicemember (reserve)">Reserve/Guard Forces</option>
											<option value="Spouse (of service member)">Spouse (of service member)</option>
											<option value="Dependent">Dependent</option>
											<option value="Veteran/Retiree">Veteran/Retiree</option>
										</select>
									</div>
									<!-- Military Branch -->
									<div class="col-12 col-md-6 military_branch">
										<label class="">Military branch</label>
										<select name="EditMilitaryBranch">
											<option value="">– Select –</option>
											<option value="Air Force">Air Force</option>
											<option value="Air Force Reserve">Air Force Reserve</option>
											<option value="Air National Guard">Air National Guard</option>
											<option value="Army">Army</option>
											<option value="Army Reserve">Army Reserve</option>
											<option value="Army National Guard">Army National Guard</option>
											<option value="Coast Guard">Coast Guard</option>
											<option value="Coast Guard Reserve">Coast Guard Reserve</option>
											<option value="Marine Corps">Marine Corps</option>
											<option value="Marine Corps Reserve">Marine Corps Reserve</option>
											<option value="Navy">Navy</option>
											<option value="Navy Reserve">Navy Reserve</option>
											<option value="Space Force">Space Force</option>
										</select>
									</div>
									<!-- Military Base -->
									<div class="col-12 col-md-6 military_base">
										<label class="">Military base</label>
										<input type="text" name="EditMilitaryBase" placeholder="Hill Air Force Base" />
									</div>
									<!-- Separation Date -->
									<div class="col-12 col-md-4 separation_date">
										<label class="">Separation Date</label>
										<input type="date" name="EditSeparationDate" />
									</div>
									<!-- VA Percent -->
									<div class="col-12 col-md-2 va_percent">
										<label class="">VA Percent</label>
										<input type="number" name="EditVAPercent" min="0" max="100" />
									</div>

									{literal}
									<script type="text/javascript">
										// script to show/hide form fields on change
										$('div.military_relationship').hide();
										$('div.military_branch').hide();
										$('div.military_base').hide();
										$('div.separation_date').hide();
										$('div.va_percent').hide();
										
										$("form#pre_app").change(function() {
											var isMilitary = $("select#is_military").val();
											var milRelation = $("select#military_relationship").val();
											
											if (isMilitary == 1) {
												$('div.military_relationship').show();
												$('div.military_branch').show();
												$('div.military_base').show();
											}
											
											if (milRelation == "Veteran/Retiree") {
												$('div.military_base').hide();
												$('div.separation_date').show();
												$('div.va_percent').show();
											} else {
												$('div.separation_date').hide();
												$('div.va_percent').hide();
											}
										}).trigger("change");
									</script>
									{/literal}

									<div class="w-100"></div>

									<!--== MEDICAL SECTION ==-->
									<div class="col-12">
										<h6 class="separator">Medical</h6>
										<hr class="" />
									</div>
									<!-- FAA Medical Certificate -->
									<div class="col-12 col-md-6">
										<label class="">FAA Medical Certificate</label>
										<select class="" name="EditMedCertificate">
											<option value="">– Select –</option>
											<option value="First-class">First-class</option>
											<option value="Second-class">Second-class</option>
											<option value="Third-class">Third-class</option>
											<option value="N/A">Not applicable</option>
										</select>
									</div>
									<!-- Date of Issue -->
									<div class="col-12 col-md-6">
										<label class="">Date of Issue <i>(Certificate)</i></label>
										<input class="" type="date" name="EditMedCertificateDate" max="{$smarty.now|date_format:'%Y-%m-%d'}" />
									</div>
									
									<div class="w-100"></div>

									<!--== IDENTIFICATION ==-->
									<div class="col-12">
										<h6 class="separator">Identification</h6>
										<hr class="" />
									</div>

									<!-- Birth Certificate? -->
									<div class="col-12 col-md-6">
										<label class="">Have Birth Certificate?</label>
										<select class="" name="EditHasBirthCertificate">
											<option value="">– Select –</option>
											<option value="1">Yes</option>
											<option value="0">No</option>
										</select>
									</div>
									<!-- Passport? -->
									<div class="col-12 col-md-6">
										<label class="">Have Passport?</label>
										<select class="" name="EditHasPassport">
											<option value="">– Select –</option>
											<option value="1">Yes</option>
											<option value="0">No</option>
										</select>
									</div>
									<!-- Visa? -->
									<div class="col-12 col-md-6">
										<label class="">Have Visa?</label>
										<select class="" name="EditHasVisa">
											<option value="">– Select –</option>
											<option value="1">Yes</option>
											<option value="0">No</option>
										</select>
									</div>
									<!-- Visa Type -->
									<div class="col-12 col-md-6">
										<label class="">Visa Type</label>
										<input class="" type="text" name="EditVisaType" title="max characters is 20" maxlength="20" />
									</div>
									<!-- F1 Visa? -->
									<div class="col-12 col-md-6">
										<label class="">Have F1 Visa <i>(Non-U.S. citizen)</i></label>
										<select class="" name="EditHasF1Visa">
											<option value="">– Select –</option>
											<option value="1">Yes</option>
											<option value="0">No</option>
										</select>
									</div>
									<!-- Duration of Stay -->
									<div class="col-12 col-md-6">
										<label class="">Duration of Stay <i>(Non-U.S. citizen)</i></label>
										<input class="" type="text" name="EditF1VisaDuration" title="max characters is 20" maxlength="20" placeholder="5 years" />
									</div>
									<!-- Fluent English -->
									<div class="col-12 col-md-6">
										<label class="">Fluent in English?</label>
										<select class="" name="EditIsFluentEnglish">
											<option value="1">Yes</option>
											<option value="0">No</option>
										</select>
									</div>
									<!-- Citizen of EU -->
									<div class="col-12 col-md-6">
										<label class="">Citizen of the EU? *</label>
										<select class="bg-white" name="EditEUStatus">
											<option value="">– Select –</option>
											<option value="No">No</option>
											<option value="Yes">Yes</option>
										</select>
									</div>

									<!-- Privacy Policy -->
									<div class="col-12 my-20">
										<input class="" type="checkbox" name="Privacy" required />
										<label class="font-md-16">
											I have read and accept {$CompanyNameShort}'s <a class="font-600 text-underline text-primary" href="#privacyModal" data-toggle="modal">Privacy Policy</a>
										</label>
									</div>
									<!-- ReCaptcha -->
									<div class="col-12 my-20">
										<div class="g-recaptcha" data-sitekey="{$RecaptchaKey}" data-theme="light"></div>
									</div>
									<!-- Submit Btn -->
									<div class="col-12 mt-15">
										<button class="btn btn-md btn-primary bg-success-hover rounded-0" type="submit" name="Submit">
											Submit Pre-App
										</button>
									</div>

								</div><!-- /.row -->

							</form>
						</div><!-- /.pre_app_wrap -->

					</section><!-- /.col -->

				</div><!-- /.row -->
			</div><!-- /#page-content.container -->
		</div><!-- /.container-fluid -->
	</article><!-- /.pre_app -->

	{literal}
	<script type="text/javascript">
		// script for alert popup and same page refresh on form submit
		$('form#pre_app').submit(function(){var c = confirm('Your input has been submitted, a representative from {/literal}{$CompanyName}{literal} will be in contact, thank you!');return c;});
	</script>
	{/literal}

{*!------ blocked content ---------
	{literal}
	<script type="text/javascript">$(window).load(function(){$('#preAppModal').modal('show');});</script>
	<style type="text/css">
		#preAppModal button.close::after{font-family:'Cinzel',serif;font-size:60px}#preAppModal .modal-body{padding:0 5%}#preAppModal .modal-body img{width:60%;height:auto;float:none;border:0;border-radius:0;padding:0;margin:0 auto;-webkit-animation-delay:2s;-moz-animation-delay:2s;animation-delay:2s}#preAppModal .modal-body .preapp_wrap{position:absolute;width:50%;text-align:center;top:24%;left:0;right:0;margin:0 auto}#preAppModal .modal-body .preapp_wrap *{text-align:center;color:#fff}#preAppModal .modal-body .preapp_wrap h3.modal-title{font-size:30px;margin:0 auto 20px;line-height:1.2;-webkit-animation-delay:1s;-moz-animation-delay:1s;animation-delay:1s}#preAppModal .modal-body .preapp_wrap h4{position:relative;font-family:'Volkhov',serif;font-size:24px;font-weight:400;font-style:italic;margin:0 auto 15px;-webkit-animation-delay:1.2s;-moz-animation-delay:1.2s;animation-delay:1.2s}#preAppModal .modal-body .preapp_wrap h4::after{display:block;width:50%;border-bottom:1px solid;padding-top:15px;margin:0 auto;content:""}#preAppModal .modal-body .preapp_wrap p{font-size:16px;font-weight:500;margin-bottom:20px;-webkit-animation-delay:1.4s;-moz-animation-delay:1.4s;animation-delay:1.4s}#preAppModal .modal-body .preapp_wrap p.strong{font-size:18px;font-weight:600;font-style:italic;-webkit-animation-delay:1.6s;-moz-animation-delay:1.6s;animation-delay:1.6s}#preAppModal .modal-body .preapp_wrap a{display:inline-block;font-size:15px;font-weight:700;text-transform:uppercase;color:#753117;background-color:transparent;background-repeat:no-repeat;background-position:center;background-size:cover;border:none;padding:22px 42px 26px;margin:0 auto;-webkit-animation-delay:1.8s;-moz-animation-delay:1.8s;animation-delay:1.8s}#preAppModal .modal-body .preapp_wrap a:hover{text-shadow:1px 2px 6px rgba(0,0,0,.25)}#preAppModal .modal-footer button{display:none}
		#contact *,#accordionForm *{border-radius:0;-webkit-transition:all .4s;-moz-transition:all .4s;transition:all .4s}#contact h2.title{font-size:28px;font-weight:600;margin:0 auto 30px}#contact h2.title::after{display:block;width:25%;border-bottom:2px solid #d35c28;margin:10px auto 0;content:""}#accordionForm .card{border:1px solid #ccc;margin:0 auto}#accordionForm .card-header{text-align:center;padding:0}#accordionForm h5{margin:0 auto}#accordionForm button{display:block;width:100%;font-weight:500;color:#fff;background-color:#753117;padding:14px 3%;margin:0 auto}#accordionForm button.collapsed{color:#333;background-color:#eaeaea}#accordionForm button:hover{background-color:#5d2712}#accordionForm button.collapsed:hover{color:#000;background-color:#e5e5e5}#accordionForm button i.fa{position:relative;font-size:18px;color:#fff;top:1px;padding-left:10px;margin:0}#accordionForm button.collapsed i.fa{color:#777}#accordionForm button i[class*="down"],#accordionForm button.collapsed i[class*="up"]{display:none}#accordionForm button i[class*="up"],#accordionForm button.collapsed i[class*="down"]{display:inline-block}#accordionForm button::after{display:none}#accordionForm button:focus,#accordionForm button:active{-webkit-box-shadow:none!important;box-shadow:none!important}#accordionForm .card-body{background-color:#f9f9f9}#accordionForm .card .card-body:hover{background-color:#f4f4f4}#contact button.btn.btn-success{font-weight:500;color:#fff;background-color:#5cb85c;padding:12px 24px;margin-bottom:0}
		@media (min-width:1200px) and (max-width:1499.98px){#preAppModal .modal-body img{width:74%}}@media (min-width:992px) and (max-width:1199.98px){#preAppModal .modal-body img{width:90%}#preAppModal .modal-body .preapp_wrap{width:58%}}@media (min-width:768px) and (max-width:991.98px){#preAppModal .modal-body img{width:100%;top:65px}#preAppModal .modal-body .preapp_wrap{width:68%}}@media (max-width:767.98px){#preAppModal .modal-body img{position:absolute;width:100%;top:12%;left:1%}#preAppModal .modal-body .preapp_wrap{width:92%}#preAppModal .modal-body .preapp_wrap h3.modal-title{font-size:26px}#preAppModal .modal-body .preapp_wrap h4{font-size:20px}#preAppModal .modal-body .preapp_wrap p{font-size:14px}}@media (max-width:575.98px){#preAppModal .modal-body img{height:460px;left:3%;object-position:50% 50%}#preAppModal .modal-body .preapp_wrap h3.modal-title{font-size:24px}#preAppModal .modal-body .preapp_wrap h4{font-size:18px}}@media (max-width:359.98px){#preAppModal .modal-body img{top:6%}#preAppModal .modal-body .preapp_wrap{top:10%}#preAppModal .modal-body .preapp_wrap p.strong{font-size:16px}}
	</style>
	{/literal}

	<div id="accordionForm" class="accordion">

		<!-- collapse card #1 | Insurance Provider -->
		<div class="card">
			<div id="heading_01" class="card-header">
				<h5 class="mgb0">
					<button class="btn collapsed" type="button" data-toggle="collapse" data-target="#collapse_01" aria-expanded="false" aria-controls="collapse_01">
					Insurance Provider
					<i class="fa fa-caret-down" aria-hidden="true"></i>
					<i class="fa fa-caret-up" aria-hidden="true"></i>
					</button>
				</h5>
			</div>
			<div id="collapse_01" class="collapse" aria-labelledby="heading_01" data-parent="#accordionForm">
				<div class="card-body">
					<label for="" class="one_half">
						Insurance Provider
						<select class="form-control" name="EditInsuranceProvider">
							<option value="">-Select-</option>
							<option value="2">Aetna (U&amp;C)</option>
							<option value="3">Boon-Chapman Benefit Administrators Inc</option>
							<option value="4">Compsych (U&amp;C)</option>
							<option value="5">Core Source</option>
							<option value="6">Florida Health Care Plan</option>
							<option value="7">GHI New York Group Health</option>
							<option value="8">Health Partners</option>
							<option value="9">Healthnet (U&amp;C)</option>
							<option value="10">Kaiser Permamente (Except CA)</option>
							<option value="11">Mayo Clinic</option>
							<option value="12">Memorial Healthcare System</option>
							<option value="13">Meridian (U&amp;C)</option>
							<option value="14">Meritain Health</option>
							<option value="15">Multiplan</option>
							<option value="16">Optum (U&amp;C)</option>
							<option value="17">Oxford Health Plans (U&amp;C)</option>
							<option value="18">PHCS</option>
							<option value="19">UHC (U&amp;C)</option>
							<option value="20">UMR (U&amp;C)</option>
							<option value="21">Anthem BCBS (U&amp;C)</option>
							<option value="22">Anthem BCBS GA</option>
							<option value="23">BCBS FL</option>
							<option value="24">BCBS DC</option>
							<option value="25">BCBS NC</option>
							<option value="26">BCBS NJ</option>
							<option value="27">BCBS PA</option>
							<option value="28">Beacon Health Options (U&amp;C)</option>
							<option value="29">Highmark BCBS PA</option>
							<option value="30">Humana (U&amp;C)</option>
							<option value="31">Med Center Health</option>
							<option value="32">Medical Mutual of Ohio</option>
							<option value="33">Planned Administrators Inc.</option>
							<option value="34">Primary Physiciancare Inc.</option>
							<option value="35">Zellus Health Solutions</option>
							<option value="36">Inetico Inc.</option>
							<option value="37">Ameriben Solutions</option>
							<option value="38">Amerihealth Administrators </option>
							<option value="39">Avmed Inc</option>
							<option value="40">Compsych (Allowable)</option>
							<option value="41">Healthnet (Allowable)</option>
							<option value="42">John Hopkins Healthcare</option>
							<option value="43">Magellan Behavioral Health</option>
							<option value="44">Meridian (Allowable)</option>
							<option value="45">Regence Blue Cross</option>
							<option value="46">UHC Farmers Insurance</option>
							<option value="47">BCBS FED</option>
							<option value="48">Beacon Health Options (Allowable)</option>
							<option value="49">Humana (Allowable)</option>
							<option value="50">Seminole Tribe of Florida</option>
							<option value="51">Anthem BCBS (Allowable)</option>
							<option value="52">Empire BCBS</option>
							<option value="53">Highmark </option>
							<option value="0">Other</option>
						</select>
					</label>
					<label for="" class="one_half last">
						Insurance Type
						<select class="form-control" name="EditInsuranceType">
							<option value="">- Select -</option>
							<option value="Employer Insurance">Employer Insurance</option>
							<option value="State Insurance">State Insurance</option>
						</select>
					</label>
					<label for="" class="one_half">Insurance Phone
					<input type="tel" name="EditInsurancePhone" />
					</label>
					<label for="" class="one_half last">Insurance Member ID
					<input type="text" name="EditInsuranceMemberID" />
					</label>
					<label for="" class="one_half">Insurance Group ID
					<input type="text" name="EditInsuranceGroupID" />
					</label>
					<label for="" class="one_half last">Insurance Policy ID
					<input type="text" name="EditInsurancePolicyID" />
					</label>
				</div>
			</div>
		</div>

		<!-- collapse card #2 | Adolescent/Young Adult Profile -->
		<div class="card">
			<div id="heading_02" class="card-header">
				<h5 class="mgb0">
					<button class="btn collapsed" type="button" data-toggle="collapse" data-target="#collapse_02" aria-expanded="false" aria-controls="collapse_02">
					Adolescent/Young Adult Profile
					<i class="fa fa-caret-down" aria-hidden="true"></i>
					<i class="fa fa-caret-up" aria-hidden="true"></i>
					</button>
				</h5>
			</div>
			<div id="collapse_02" class="collapse" aria-labelledby="heading_02" data-parent="#accordionForm">
				<div class="card-body">
					<label for="" class="one_half">Full Name
					<input type="text" name="EditPatientName" placeholder="Child&rsquo;s Name" />
					</label>
					<label for="" class="one_half last">Date of Birth
					<input type="date" name="EditPatientDOB" />
					</label>
					<label for="" class="one_third">
						Age
						<select name="EditPatientAge">
							<option value="">- Select -</option>
							<option value="10">10</option>
							<option value="11">11</option>
							<option value="12">12</option>
							<option value="13">13</option>
							<option value="14">14</option>
							<option value="15">15</option>
							<option value="16">16</option>
							<option value="17">17</option>
							<option value="18">18</option>
							<option value="19">19</option>
							<option value="20">20</option>
							<option value="21">21</option>
							<option value="22">22</option>
							<option value="23">23</option>
							<option value="24">24</option>
							<option value="25">25</option>
							<option value="26">26</option>
							<option value="27">27</option>
							<option value="28">28</option>
						</select>
					</label>
					<label for="" class="one_third">
						Gender
						<select name="EditPatientGender">
							<option value="">- Select -</option>
							<option value="Male">Male</option>
							<option value="Female">Female</option>
							<option value="Transgender">Transgender</option>
						</select>
					</label>
					<label for="" class="one_third last">
						Adopted?
						<select name="EditIsAdopted">
							<option value="">- Select -</option>
							<option value="0">No</option>
							<option value="1">Yes</option>
						</select>
					</label>
					<label for="" class="one_third">Expect To Enroll
					<input type="date" id="ExpectToEnrollDate" name="EditExpectToEnrollDate" />
					</label>
					<label for="" class="two_third last">Ethinicity
					<input type="text" name="EditEthinicity" />
					</label>
					<label for="" class="one_quarter">Height
					<input type="text" name="EditHeight" placeholder="5&rsquo;10&rdquo;" />
					</label>
					<label for="" class="one_quarter">Weight
					<input type="text" name="EditWeight" placeholder="185 lbs" />
					</label>
					<label for="" class="one_quarter">Eye Color
					<input type="text" name="EditEyeColor" placeholder="blue" />
					</label>
					<label for="" class="one_quarter last">Hair Color
					<input type="text" name="EditHairColor" placeholder="brown" />
					</label>
					<label for="" class="one_quarter">Shoe Size
					<input type="text" name="EditShoeSize" placeholder="10" />
					</label>
					<label for="" class="one_quarter">Shirt Size
					<input type="text" name="EditShirtSize" placeholder="large" />
					</label>
					<label for="" class="one_quarter">Waist Size
					<input type="text" name="EditWaistSize" placeholder="32" />
					</label>
					<label for="" class="one_quarter last">IQ (if < 85)
					<input type="text" name="EditIQ" />
					</label>
					<label for="" class="two_third">
						Religion/Faith
						<select name="EditReligion">
							<option value="">- Select -</option>
							<option value="Christian">Christian</option>
							<option value="Jewish">Jewish</option>
							<option value="Mormon">Mormon</option>
							<option value="Buddhist">Buddhist</option>
							<option value="Hindu">Hindu</option>
							<option value="Islam">Islam</option>
							<option value="Other">Other</option>
						</select>
					</label>
					<label for="" class="one_third last">
						Runaway?
						<select name="EditIsRunaway">
							<option value="0">No</option>
							<option value="1">Yes</option>
						</select>
					</label>
					<label id="runaway_outcome" for="" class="full">Runaway Outcome
					<textarea rows="4" name="EditRunawayOutcome" placeholder="Please explain.."></textarea>
					</label>
					<label for="" class="full">Timeline of at Risk Behaviors
					<textarea rows="4" name="EditRiskTimeline" placeholder="Please explain.."></textarea>
					</label>
					<label for="" class="full">Health Issues (if any)
					<textarea rows="4" name="EditHealthIssues" placeholder="Please explain.."></textarea>
					</label>
					<label for="" class="full">Allergy History
					<textarea rows="4" name="EditAllergyHistory" placeholder="Please explain.."></textarea>
					</label>
					<label for="" class="full">Physical Limitations
					<textarea rows="4" name="EditPhysicalLimits" placeholder="Please explain.."></textarea>
					</label>
				</div>
			</div>
		</div>

		<!-- collapse card #3 | Self Harm History -->
		<div class="card">
			<div id="heading_03" class="card-header">
				<h5 class="mgb0">
					<button class="btn collapsed" type="button" data-toggle="collapse" data-target="#collapse_03" aria-expanded="false" aria-controls="collapse_03">
					Self Harm History
					<i class="fa fa-caret-down" aria-hidden="true"></i>
					<i class="fa fa-caret-up" aria-hidden="true"></i>
					</button>
				</h5>
			</div>
			<div id="collapse_03" class="collapse" aria-labelledby="heading_03" data-parent="#accordionForm">
				<div class="card-body">
					<label for="" class="full">
						Currently Suicidal?
						<select name="EditSuicidal">
							<option value="No">No</option>
							<option value="Yes">Yes</option>
						</select>
					</label>
					<label id="past_suicidal" for="" class="full">Past Verbal Expressions of Suicide?
					<textarea name="EditPastSuicidalDesc" rows="4" placeholder="Please explain.."></textarea>
					</label>
					<label id="suicide_attempt" for="" class="full">Suicide Attempt(s)?
					<textarea name="EditSuicideAttemptDesc" rows="4" placeholder="Please explain.."></textarea>
					</label>
					<label for="" class="full">Physical Harm to Self (e.g., cutting, eating disorder)?
					<textarea name="EditSelfHarmDesc" rows="4" placeholder="Please explain.."></textarea>
					</label>
					<label for="" class="full">Doctor(s) Report (If admitted to hospital)?
					<textarea name="EditSuicideDocNotes" rows="4" placeholder="Please explain.."></textarea>
					</label>
				</div>
			</div>
		</div>

		<!-- collapse card #4 | Violence History -->
		<div class="card">
			<div id="heading_04" class="card-header">
				<h5 class="mgb0">
					<button class="btn collapsed" type="button" data-toggle="collapse" data-target="#collapse_04" aria-expanded="false" aria-controls="collapse_04">
					Violence History
					<i class="fa fa-caret-down" aria-hidden="true"></i>
					<i class="fa fa-caret-up" aria-hidden="true"></i>
					</button>
				</h5>
			</div>
			<div id="collapse_04" class="collapse" aria-labelledby="heading_04" data-parent="#accordionForm">
				<div class="card-body">
					<label for="" class="full">
						Issues with Violence?
						<select name="EditIsViolent">
							<option value="0">No</option>
							<option value="1">Yes</option>
						</select>
					</label>
					<label id="history_violence" for="" class="full">History of Violence?
					<textarea name="EditHistoryViolence" rows="4" placeholder="Please explain.."></textarea>
					</label>
					<label for="" class="full">Arson History (if any)?
					<textarea name="EditArsonHistory" rows="4" placeholder="Please explain.."></textarea>
					</label>
				</div>
			</div>
		</div>

		<!-- collapse card #5 | Legal History -->
		<div class="card">
			<div id="heading_05" class="card-header">
				<h5 class="mgb0">
					<button class="btn collapsed" type="button" data-toggle="collapse" data-target="#collapse_05" aria-expanded="false" aria-controls="collapse_05">
					Legal History
					<i class="fa fa-caret-down" aria-hidden="true"></i>
					<i class="fa fa-caret-up" aria-hidden="true"></i>
					</button>
				</h5>
			</div>
			<div id="collapse_05" class="collapse" aria-labelledby="heading_05" data-parent="#accordionForm">
				<div class="card-body">
					<label for="" class="full">History of Legal Issues (if any)?
					<textarea name="EditLegalDesc" rows="4" placeholder="Please explain.."></textarea>
					</label>
					<label for="" class="full">Arrest History (if any)?
					<textarea name="EditArrestedDesc" rows="4" placeholder="Please explain.."></textarea>
					</label>
					<label for="" class="full">Probation History?
					<textarea name="EditProbationDesc" rows="4" placeholder="Please explain.."></textarea>
					</label>
					<label for="" class="one_half">
						Is Court Ordered?
						<select name="EditIsCourtOrdered">
							<option value="0">No</option>
							<option value="1">Yes</option>
						</select>
					</label>
					<label id="nada_1" class="one_half last d-none"></label>
					<label id="court_date" for="" class="one_half last">Next Court Date?
					<input type="date" name="EditNextCourtDate" />
					</label>
					<label id="court_order" for="" class="full">Court Order History
					<textarea name="EditCourtOrderDesc" rows="4" placeholder="Please explain.."></textarea>
					</label>
				</div>
			</div>
		</div>

		<!-- collapse card #6 | Therapy History -->
		<div class="card">
			<div id="heading_06" class="card-header">
				<h5 class="mgb0">
					<button class="btn collapsed" type="button" data-toggle="collapse" data-target="#collapse_06" aria-expanded="false" aria-controls="collapse_06">
					Therapy History
					<i class="fa fa-caret-down" aria-hidden="true"></i>
					<i class="fa fa-caret-up" aria-hidden="true"></i>
					</button>
				</h5>
			</div>
			<div id="collapse_06" class="collapse" aria-labelledby="heading_06" data-parent="#accordionForm">
				<div class="card-body">
					<label for="" class="full">Therapy History (if any)?
					<textarea name="EditTherapyDesc" rows="4" placeholder="Please explain.."></textarea>
					</label>
					<label for="" class="full">Diagnosis History (if any)?
					<textarea name="EditDiagnosisDesc" rows="4" placeholder="Please explain.."></textarea>
					</label>
					<label for="" class="full">Mental Illness History (if any)?
					<textarea name="EditMentalIllnessDesc" rows="4" placeholder="Please explain.."></textarea>
					</label>
					<label for="" class="full">Medications Prescribed?
					<textarea name="EditMedDesc" rows="4"></textarea>
					</label>
				</div>
			</div>
		</div>

		<!-- collapse card #7 | School History -->
		<div class="card">
			<div id="heading_07" class="card-header">
				<h5 class="mgb0">
					<button class="btn collapsed" type="button" data-toggle="collapse" data-target="#collapse_07" aria-expanded="false" aria-controls="collapse_07">
					School History
					<i class="fa fa-caret-down" aria-hidden="true"></i>
					<i class="fa fa-caret-up" aria-hidden="true"></i>
					</button>
				</h5>
			</div>
			<div id="collapse_07" class="collapse" aria-labelledby="heading_07" data-parent="#accordionForm">
				<div class="card-body">
					<label for="" class="one_half">
						School Grades (GPA)?
						<select name="EditSchoolGrade">
							<option value="">- Select -</option>
							<option value="3.5-4.0">3.5-4.0</option>
							<option value="3.0-3.5">3.0-3.5</option>
							<option value="2.5-3.0">2.5-3.0</option>
							<option value="2.0-2.5">2.0-2.5</option>
							<option value="1.5-2.0">1.5-2.0</option>
							<option value="1.0-1.5">1.0-1.5</option>
							<option value="Not Sure">Not Sure</option>
						</select>
					</label>
					<label for="" class="one_half last">
						Reading Level
						<select name="EditChildReadingLevel">
							<option value="">- Select -</option>
							<option value="On Target">On Target</option>
							<option value="Below">Below</option>
							<option value="Above">Above</option>
						</select>
					</label>
					<label for="" class="full">
						On Track or Behind in School?
						<select name="EditSchoolOnTrack">
							<option value="">- Select -</option>
							<option value="On Track in School">On Track in School</option>
							<option value="Behind in School">Behind in School</option>
						</select>
					</label>
					<label for="" class="full">
						Additional Help Required in School?
						<select name="EditSchoolHelp">
							<option value="No help required">No help required</option>
							<option value="Yes help is required">Yes, help is required</option>
						</select>
					</label>
					<label id="requiring_help" for="" class="full">Areas Requiring Help?
					<textarea name="EditAreasRequiringHelp" rows="4" placeholder="Please explain.."></textarea>
					</label>
					<label for="" class="full">IEP or 504?
					<textarea name="EditIEPOr504" rows="4" placeholder="Please explain.."></textarea>
					</label>
					<label for="" class="full">Expelled from Schools/Facilities (if any)?
					<textarea name="EditExpelHistory" rows="4" placeholder="Please explain.."></textarea>
					</label>
				</div>
			</div>
		</div>

		<!-- collapse card #8 | Substance Abuse History -->
		<div class="card">
			<div id="heading_08" class="card-header">
				<h5 class="mgb0">
					<button class="btn collapsed" type="button" data-toggle="collapse" data-target="#collapse_08" aria-expanded="false" aria-controls="collapse_08">
					Substance Abuse History
					<i class="fa fa-caret-down" aria-hidden="true"></i>
					<i class="fa fa-caret-up" aria-hidden="true"></i>
					</button>
				</h5>
			</div>
			<div id="collapse_08" class="collapse" aria-labelledby="heading_08" data-parent="#accordionForm">
				<div class="card-body">
					<label for="" class="full">
						Alcohol or Marijuana Use?
						<select name="EditAlcoholOrMarijuana">
							<option value="0">Has NOT used Alcohol/Marijuana</option>
							<option value="1">HAS used Alcohol/Marijuana</option>
						</select>
					</label>
					<label id="experiment_abuse" for="" class="full">
						Is/Was Use Experimental or Abuse?
						<select name="EditExperimentOrAbuse">
							<option value="">- Select -</option>
							<option value="Use Was Experimental">Alcohol/Marijuana use was experimental</option>
							<option value="Use Is/Was Occasional">Alcohol/Marijuana use is/was occasional</option>
							<option value="Use Is/Was Abuse (frequent)">Alcohol/Marijuana use is/was abuse (frequent)</option>
							<option value="Not Sure">Not Sure of Alcohol/Marijuana use/experience</option>
						</select>
					</label>
					<label for="" class="full">
						Illicit Drug Use or Prescription Pill Abuse?
						<select name="EditIsDrugUse">
							<option value="0">Has NOT used illicit drugs/abused prescriptions</option>
							<option value="1">HAS used illicit drugs/abused prescriptions</option>
						</select>
					</label>
					<label id="drug_history" for="" class="full">Drug Abuse History?
					<textarea name="EditDrugHistory" rows="4" placeholder="Please explain.."></textarea>
					</label>
				</div>
			</div>
		</div>

		<!-- collapse card #9 | Sexual History -->
		<div class="card">
			<div id="heading_09" class="card-header">
				<h5 class="mgb0">
					<button class="btn collapsed" type="button" data-toggle="collapse" data-target="#collapse_09" aria-expanded="false" aria-controls="collapse_09">
					Sexual History
					<i class="fa fa-caret-down" aria-hidden="true"></i>
					<i class="fa fa-caret-up" aria-hidden="true"></i>
					</button>
				</h5>
			</div>
			<div id="collapse_09" class="collapse" aria-labelledby="heading_09" data-parent="#accordionForm">
				<div class="card-body">
					<label for="" class="full">
						Sexually Active?
						<select name="EditIsSexuallyActive">
							<option value="0">Not sexually active</option>
							<option value="1">IS sexually active</option>
						</select>
					</label>
					<label id="rel_history" for="" class="full">Sexual Relationship History
					<textarea name="EditRelHistory" rows="4" placeholder="Please explain.."></textarea>
					</label>
					<label id="deviance_history" for="" class="full">Sexual Deviance (if any)?
					<textarea name="EditDevianceHistory" rows="4" placeholder="Please explain.."></textarea>
					</label>
					<label for="" class="full">Sexual Internet/Pornography (if any)?
					<textarea name="EditInternetHistory" rows="4" placeholder="Please explain.."></textarea>
					</label>
				</div>
			</div>
		</div>

		<!-- collapse card #10 | Parent/Guardian/Sponsor Info -->
		<div class="card">
			<div id="heading_10" class="card-header">
				<h5 class="mgb0">
					<button class="btn collapsed" type="button" data-toggle="collapse" data-target="#collapse_10" aria-expanded="false" aria-controls="collapse_10">
					Parent/Guardian/Sponsor Info
					<i class="fa fa-caret-down" aria-hidden="true"></i>
					<i class="fa fa-caret-up" aria-hidden="true"></i>
					</button>
				</h5>
			</div>
			<div id="collapse_10" class="collapse" aria-labelledby="heading_10" data-parent="#accordionForm">
				<div class="card-body">
					<label for="" class="one_half">Full Name
					<input type="text" name="EditGuardName" />
					</label>
					<label for="" class="one_half last">Relationship
					<input type="text" name="EditGuardRelationship" />
					</label>
					<label for="" class="full">Street Address
					<input type="text" name="EditGuardAddress" />
					</label>
					<label for="" class="one_half">City
					<input type="text" name="EditGuardCity" />
					</label>
					<label for="" class="one_quarter">State
					<input type="text" name="EditGuardState" />
					</label>
					<label for="" class="one_quarter last">Zip
					<input type="text" name="EditGuardZip" />
					</label>
					<label for="" class="one_half">Mobile Phone
					<input type="tel" name="EditGuardMobilePhone" />
					</label>
					<label for="" class="one_half last">Home Phone
					<input type="tel" name="EditGuardHomePhone" />
					</label>
					<label for="" class="one_half">Email
					<input type="email" name="EditGuardEmail" />
					</label>
					<label for="" class="one_half last">Fax
					<input type="tel" name="EditGuardFax" />
					</label>
					<label for="" class="full">
						Preferred Contact Method
						<select name="EditGuardMethod">
							<option value="">- Select -</option>
							<option value="Call mobile phone">Call mobile phone</option>
							<option value="Call home phone">Call home phone</option>
							<option value="Text mobile phone">Text mobile phone</option>
							<option value="Email">Email</option>
						</select>
					</label>
					<label for="" class="one_half">
						Are You Parent/Guardian?
						<select name="EditGuardPG">
							<option value="1">Yes</option>
							<option value="0">No</option>
						</select>
					</label>
					<label id="nada_2" for="" class="one_half last d-none"></label>
					<label id="guard_sponsor" for="" class="one_half last">
						Are You a Sponsor?
						<select name="EditGuardSponsor">
							<option value="1">Yes</option>
							<option value="0">No</option>
						</select>
					</label>
					<label id="guard_relationship" for="" class="full">Relationship Description
					<textarea name="EditGuardRelDesc" rows="4" placeholder="Please explain.."></textarea>
					</label>
					<label for="" class="one_half">
						Have Legal Custudy?
						<select name="EditGuardLegalCust">
							<option value="">- Select -</option>
							<option value="0">No</option>
							<option value="1">Yes</option>
						</select>
					</label>
					<label for="" class="one_half last">
						Have Physical Custody?
						<select name="EditGuardPhysCust">
							<option value="">- Select -</option>
							<option value="0">No</option>
							<option value="1">Yes</option>
						</select>
					</label>
					<label for="" class="one_half">Your DOB?
					<input type="date" id="EditGuardDOB" name="EditGuardDOB" />
					</label>
					<label for="" class="one_half last">Your SSN?
					<input type="text" id="socialSecurity" name="EditGuardSSN" />
					</label>
					<label for="" class="full">
						* Are You the Emergency Contact?
						<select name="EditGuardEC">
							<option value="0">No, I am NOT the emergency contact</option>
							<option value="1">Yes, I AM the emergency contact</option>
						</select>
					</label>
					<label for="" class="one_half">Employer
					<input type="text" name="EditGuardEmployer" />
					</label>
					<label for="" class="one_half last">Job Title
					<input type="text" name="EditGuardJobTitle" />
					</label>
					<label for="" class="one_half">Work Phone
					<input type="tel" name="EditGuardWorkPhone" />
					</label>
					<label for="" class="one_half last">Work Email
					<input type="email" name="EditGuardWorkEmail" />
					</label>
					<label for="" class="full">Work Fax
					<input type="tel" name="EditGuardWorkFax" />
					</label>
					<label for="" class="full">
						Religious/Faith Preference
						<select name="EditGuardReligion">
							<option value="">- Select -</option>
							<option value="Christian">Christian</option>
							<option value="Jewish">Jewish</option>
							<option value="Mormon">Mormon</option>
							<option value="Buddhist">Buddhist</option>
							<option value="Hindu">Hindu</option>
							<option value="Islam">Islam</option>
							<option value="Other">Other</option>
						</select>
					</label>
					<label for="" class="full">
						* Is This an Emergency?
						<select name="EditIsEmergency">
							<option value="">- Select -</option>
							<option value="0">No</option>
							<option value="1">Yes</option>
						</select>
					</label>
				</div>
			</div>
		</div>

		<!-- collapse card #11 | Emergency Contact -->
		<div id="emergency_contact" class="card">
			<div id="heading_11" class="card-header">
				<h5 class="mgb0">
					<button class="btn collapsed" type="button" data-toggle="collapse" data-target="#collapse_11" aria-expanded="false" aria-controls="collapse_11">
					Emergency Contact
					<i class="fa fa-caret-down" aria-hidden="true"></i>
					<i class="fa fa-caret-up" aria-hidden="true"></i>
					</button>
				</h5>
			</div>
			<div id="collapse_11" class="collapse" aria-labelledby="heading_11" data-parent="#accordionForm">
				<div class="card-body">
					<label for="" class="one_half">Contact Name
					<input type="text" name="EditECName" />
					</label>
					<label for="" class="one_half last">Relationship
					<input type="text" name="EditECRelationship" />
					</label>
					<label for="" class="full">Contact Phone
					<input type="tel" name="EditECPhone" />
					</label>
					<label for="" class="one_half">Street Address
					<input type="text" name="EditECAddress" />
					</label>
					<label for="" class="one_half last">City
					<input type="text" name="EditECCity" />
					</label>
					<label for="" class="one_half">State
					<input type="text" name="EditECState" />
					</label>
					<label for="" class="one_half last">Zip
					<input type="text" name="EditECZip" />
					</label>
				</div>
			</div>
		</div>

		<!-- collapse card #12 | Referral Information -->
		<div class="card">
			<div id="heading_12" class="card-header">
				<h5 class="mgb0">
					<button class="btn collapsed" type="button" data-toggle="collapse" data-target="#collapse_12" aria-expanded="false" aria-controls="collapse_12">
					Referral Information
					<i class="fa fa-caret-down" aria-hidden="true"></i>
					<i class="fa fa-caret-up" aria-hidden="true"></i>
					</button>
				</h5>
			</div>
			<div id="collapse_12" class="collapse" aria-labelledby="heading_12" data-parent="#accordionForm">
				<div class="card-body">
					<label for="" class="full">How did you hear about us?
					<textarea name="EditHowHear" rows="4"></textarea>
					</label>
					<label for="" class="full">Referral Source?
					<textarea name="EditRefSource" rows="4"></textarea>
					</label>
					<label for="" class="full">Reason for Referral?
					<textarea name="EditRefReason" rows="4"></textarea>
					</label>
				</div>
			</div>
		</div>

	</div>

	{literal}
	<script type="text/javascript">
		// Script for show/hide form elements
		$('select[name="EditIsRunaway"]').change(function() {
			$('#runaway_outcome').toggleClass('d-none');
		}).trigger('change');
		$('select[name="EditSuicidal"]').change(function() {
			$('#past_suicidal').toggleClass('d-none');
			$('#suicide_attempt').toggleClass('d-none');
		}).trigger('change');
		$('select[name="EditIsViolent"]').change(function() {
			$('#history_violence').toggleClass('d-none');
		}).trigger('change');
		$('select[name="EditIsCourtOrdered"]').change(function() {
			$('#nada_1').toggleClass('d-none');
			$('#court_date').toggleClass('d-none');
			$('#court_order').toggleClass('d-none');
		}).trigger('change');
		$('select[name="EditSchoolHelp"]').change(function() {
			$('#requiring_help').toggleClass('d-none');
		}).trigger('change');
		$('select[name="EditAlcoholOrMarijuana"]').change(function() {
			$('#experiment_abuse').toggleClass('d-none');
		}).trigger('change');
		$('select[name="EditIsDrugUse"]').change(function() {
			$('#drug_history').toggleClass('d-none');
		}).trigger('change');
		$('select[name="EditIsSexuallyActive"]').change(function() {
			$('#rel_history').toggleClass('d-none');
			$('#deviance_history').toggleClass('d-none');
		}).trigger('change');
		$('select[name="EditGuardPG"]').change(function() {
			$('#nada_2').toggleClass('d-none');
			$('#guard_sponsor').toggleClass('d-none');
			$('#guard_relationship').toggleClass('d-none');
		}).trigger('change');
		$('select[name="EditGuardEC"]').change(function() {
			$('#emergency_contact').toggleClass('d-none');
		}).trigger('change');
	</script>
	<script type="text/javascript">
		// Script to pass parent/guardian data to emercency contact
		$('select[name="EditGuardEC"]').change(function() {
			$('input[name="EditECName"]').val($('input[name="EditGuardName"]').val());
			$('input[name="EditECRelationship"]').val($('input[name="EditGuardRelationship"]').val());
			$('input[name="EditECPhone"]').val($('input[name="EditGuardMobilePhone"]').val());
			$('input[name="EditECAddress"]').val($('input[name="EditGuardAddress"]').val());
			$('input[name="EditECCity"]').val($('input[name="EditGuardCity"]').val());
			$('input[name="EditECState"]').val($('input[name="EditGuardState"]').val());
			$('input[name="EditECZip"]').val($('input[name="EditGuardZip"]').val());
		}).trigger('change');
	</script>
	<script type="text/javascript">
		// Script for social security # format
		$('#socialSecurity').keyup(function(){var val = this.value.replace(/\D/g, '');var newVal = '';if (val.length > 4){this.value = val;}if ((val.length > 3) && (val.length < 6)){newVal += val.substr(0, 3) + '-';val = val.substr(3);}if (val.length > 5){newVal += val.substr(0, 3) + '-';newVal += val.substr(3, 2) + '-';val = val.substr(5);}newVal += val;this.value = newVal.substring(0, 11);});
	</script>
	{/literal}
---- /end blocked content ----!*}

{/strip}
{include file="/custom/front/footer.tpl"}