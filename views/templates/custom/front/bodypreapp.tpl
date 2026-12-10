{include file="custom/front/header.tpl"}
{strip}

	<!--== Begin {$PreAppPage} ==-->
  <article id="page-content" class="pre_app">
		<div class="container-fluid px-0">

			<!-- Header/Title -->
			<header class="banner bg-light shadow-sm">
				<div class="container section flush">
					<div class="row justify-content-center">
						<div class="col-12 align-self-center text-center">
							<h1 class="">
								<span class="d-block h2 my-0 text-uppercase">{$CompanyNameShort} Pre-Application</span>
							</h1>
							<p class="font-md-18">
								To serve you much faster, please complete our <br class="d-none d-sm-block" />"FAST TRACK" Pre-Application below.
							</p>
							<p class="italic mb-0">
								The more information you provide, the better we can process <br class="d-sm-block-only" />your pre-app... <br class="d-none d-md-block" />and help you with your child's path to success!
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
								<div class="d-inline-block text-secondary">
									<i class="d-block fal fa-horizontal-rule"></i>
									<i class="d-block far fa-horizontal-rule"></i>
									<i class="d-block fas fa-horizontal-rule"></i>
								</div>
								<h4 class="d-inline-block mb-0 italic text-secondary">FAST TRACK</h4>
								<h5 class="text-gray-s2 font-600">Pre-Application</h5>
							</div>

							<!-- Pre-App Form -->
							<form id="pre_app" name="{$FormName}" action="https://apex.touchstone.care/api/newleadformpreapp/" method="post">
								<div class="d-none">
									<input type="hidden" name="LeadID" id="LeadID" value="{$leadID}" />
									<input name="CampaignID" type="hidden" value="40" />
									<input type="hidden" name="EditPreAppFilePath" value="1" />
									<input type="hidden" name="LandingPageID" value="0" />
									<input type="hidden" name="ReturnURL" value="{$FormReturnURL}" />
									<input type="hidden" name="DoRecaptcha" value="{$RecaptchaSecret}" />
									<input type="hidden" name="EditGuardName" value="{$leadFirstName} {$leadLastName}" />
									<input type="hidden" name="PatientName" value="{$leadChildName}" />
								</div>

								{literal}
											<script type="text/javascript">
											// Get URL Paremeters
											function get_query(){
												var url = document.location.href;
												var qs = url.substring(url.indexOf('?') + 1).split('&');
												for(var i = 0, result = {}; i < qs.length; i++){
													qs[i] = qs[i].split('=');
													result[qs[i][0]] = decodeURIComponent(qs[i][1]);
												}
												return result;
											}
												var result = get_query();
											// Update LeadID value of Hidden Field
												$('form#pre_app #LeadID').val(result.LeadID);
											</script>
											{/literal}
											
								<!-- Tabbed content -->
								<div class="tab-content mb-40">

									<!-- TAB PANE -->
									<div class="tab-pane fade show active" id="tab_1" aria-labelledby="tab-1" role="tabpanel">

										<!--== PERSONAL INFO ==-->
										<div class="row gutters-half gutters-lg-10">

											<!-- Section separator -->
											<div class="col-12">
												<h6 class="separator">Personal Info</h6>
												<hr class="" />
											</div>

											<!-- first name -->
											<div class="col-12 col-md-6">
												<input class="" type="text" name="EditFirstName" placeholder="First name" value="{$leadDetails.FirstName}" required />
											</div>

											<!-- last name -->
											<div class="col-12 col-md-6">
												<input class="" type="text" name="EditLastName" placeholder="Last name" value="{$leadDetails.LastName}" required />
											</div>

											<!-- email address -->
											<div class="col-12 col-md-6">
												<input class="" type="email" name="EditEmailAddress" placeholder="Email address" value="{$leadDetails.EmailAddress}" required />
											</div><!-- /.col -->

											<!-- phone number -->
											<div class="col-12 col-md-6">
												<input class="" type="tel" name="EditCellPhone" placeholder="Phone number" value="{$leadDetails.CellPhone}" required />
											</div><!-- /.col -->

											<!-- employer -->
											<div class="col-12 col-md-6">
												<label class="">Employer</label>
												<input class="" type="text" name="EditGuardEmployer" placeholder="type 'n/a' if not applicable" value="{$leadDetails.GuardEmployer}" required />
											</div>

											<!-- job title -->
											<div class="col-12 col-md-6">
												<label class="">Job Title</label>
												<input class="" type="text" name="EditGuardJobTitle" placeholder="type 'n/a' if not applicable" value="{$leadDetails.GuardJobTitle}" required />
											</div>

											<!-- parent/guardian birth date -->
											<div class="col-12 col-md-6">
												<label class="">Your date of birth?</label>
												{math assign="maxYear" equation="{$smarty.now|date_format:'%Y'} - 30"}
												<input class="" type="date" name="EditGuardDOB" value="{$leadDetails.GuardDOB}" max="{$maxYear}-{$smarty.now|date_format:'%m-%d'}" required />
											</div>

											<!-- best contact -->
											<div class="col-12 col-md-6">
												<label class="">Best contact method?</label>
												<select class="" name="EditGuardMethod" required>
													<option value="">– Select –</option>
													<option {if $leadContactMethod eq "Phone"}selected {/if}value="Phone">Phone</option>
													<option {if $leadContactMethod eq "Email"}selected {/if}value="Email">Email</option>
													<option {if $leadContactMethod eq "Text"}selected {/if}value="Text">Text Message</option>
												</select>
											</div>

										</div><!-- /.row -->


										<!--== PARENT/GUARDIAN INFO ==-->
										<div class="row gutters-half gutters-lg-10">

											<!-- Section separator -->
											<div class="col-12">
												<h6 class="separator">Parent/Guardian Info</h6>
												<hr class="" />
											</div>

											<!-- patient/child's name -->
											<div class="col-12">
												<label class="">Patient/Child's name</label>
												<input class="" type="text" name="EditChildName" placeholder="Full name" value="{$leadDetails.ChildName}" autocomplete="off" required />
											</div><!-- /.col -->

											<!-- relationship to patient/child -->
											<div class="col-12 col-md-5 col-lg-4">
												<label class="">Relationship to <br class="d-none d-md-block" />{$leadChildName}?</label>
												<select class="" name="EditGuardRelationship" required>
													<option value="">– Select –</option>
													<option {if $leadRelationToChild eq "Biological parent"}selected {/if}value="Biological parent">Parent (biological)</option>
													<option {if $leadRelationToChild eq "Adoptive parent"}selected {/if}value="Adoptive parent">Parent (adoptive)</option>
													<option {if $leadRelationToChild eq "Step-parent"}selected {/if}value="Step-parent">Parent (step/marriage)</option>
													<option {if $leadRelationToChild eq "Professional consultant"}selected {/if}value="Professional consultant">Professional (consultant)</option>
													<option {if $leadRelationToChild eq "Professional counselor"}selected {/if}value="Professional counselor">Professional (counselor)</option>
													<option {if $leadRelationToChild eq "Other"}selected {/if}value="Other">Guardian/other</option>
												</select>
											</div><!-- /.col -->

											<!-- have legal custudy? -->
											<div class="col-6 col-md-3-half col-lg-4">
												<label class="">Do you have <br class="" />legal custudy?</label>
												<select class="" name="EditGuardLegalCust" required>
													<option value="">– Select –</option>
													<option value="1">Yes</option>
													<option value="0">No</option>
												</select>
											</div><!-- /.col -->

											<!-- both parents involved? -->
											<div class="col-6 col-md-3-half col-lg-4">
												<label class="">Are both <br class="" />parents involved?</label>
												<select class="" name="EditBothParents" required>
													<option value="">– Select –</option>
													<option value="1">Yes</option>
													<option value="0">No</option>
												</select>
											</div><!-- /.col -->

											<!-- relationship description -->
											<div class="col-12">
												<label class="">Relationship description/details</label>
												<textarea class="" name="EditGuardRelDesc" rows="4" placeholder="e.g., I am the mother/father of {$leadChildName}. My spouse has little involvement.. (500 character max)" maxlength="500" value="{$leadDetails.GuardRelDesc}" required></textarea>
											</div><!-- /.col -->

										</div><!-- /.row -->


										<!--== INSURANCE INFO ==-->
										<div class="row gutters-half gutters-lg-10">

											<!-- Section separator -->
											<div class="col-12">
												<h6 class="separator">Insurance Info</h6>
												<hr class="" />
											</div>

											<!-- insurance provider -->
											<div class="col-12 col-md-6">
												<label class="">Insurance provider?</label>
												<input class="" type="text" name="EditInsuranceProvider" placeholder="Insurance provider" value="{$leadDetails.InsuranceProvider}" required />
											</div><!-- /.col -->

											<!-- insurance type -->
											<div class="col-12 col-md-6">
												<label class="">Insurance type</label>
												<input class="" type="text" name="EditInsuranceType" placeholder="Insurance type" value="{$leadDetails.InsuranceType}" required />
											</div>

											<!-- policy ID -->
											<div class="col-6">
												<label class="">Policy ID</label>
												<input class="" type="text" name="EditInsurancePolicyID" placeholder="policy ID" value="{$leadDetails.InsurancePolicyID}" required />
											</div>

											<!-- member ID -->
											<div class="col-6">
												<label class="">Member ID</label>
												<input class="" type="text" name="EditInsuranceMemberID" placeholder="type 'n/a' if not applicable" value="{$leadDetails.InsuranceMemberID}" required />
											</div>

											<!-- group ID -->
											<div class="col-6">
												<label class="">Group ID</label>
												<input class="" type="text" name="EditInsuranceGroupID" placeholder="type 'n/a' if not applicable" value="{$leadDetails.InsuranceGroupID}" required />
											</div>

											<!-- insurance phone -->
											<div class="col-6">
												<label class="">Insurance phone</label>
												<input class="" type="tel" name="EditInsurancePhone" placeholder="xxx-xxx-xxxx" value="{$leadDetails.InsurancePhone}" required />
											</div>

										</div><!-- /.row -->

									</div><!-- /.tab-pane -->


									<!-- TAB PANE -->
									<div class="tab-pane fade" id="tab_2" aria-labelledby="tab-2" role="tabpanel">

										<!--== PATIENT/CHILD INFO ==-->
										<div class="row gutters-half gutters-lg-10">

											<!-- Section separator -->
											<div class="col-12">
												<h6 class="separator">Patient/Child Info</h6>
												<hr class="" />
											</div>

											<!-- patient/child's name -->
											<div class="col-12">
												<label class="">Patient/Child's name</label>
												<input class="" type="text" name="EditChildName" placeholder="Full name" value="{$leadDetails.ChildName}" autocomplete="off" required />
											</div><!-- /.col -->

											<!-- age -->
											<div class="col-12 col-md-6">
												<label class="">Age?</label>
												<input class="" type="number" name="EditPatientAge" placeholder="Age" value="{$leadDetails.PatientAge}" required />
											</div>

											<!-- date of birth -->
											<div class="col-12 col-md-6">
												<label class="">Date of birth?</label>
												<input class="" type="date" name="EditPatientDOB" value="{$leadDetails.PatientDOB}" required />
											</div>

											<!-- gender -->
											<div class="col-12 col-md-6">
												<label class="">Gender?</label>
												<select class="" name="EditPatientGender" required>
													<option value="">– Select –</option>
													<option value="Male">Male</option>
													<option value="Female">Female</option>
													<option value="Transgender">Transgender</option>
												</select>
											</div><!-- /.col -->

											<!-- adopted -->
											<div class="col-12 col-md-6">
												<label class="">Adopted?</label>
												<select class="" name="EditIsAdopted" required>
													<option value="">– Select –</option>
													<option value="0">No</option>
													<option value="1">Yes</option>
												</select>
											</div><!-- /.col -->

											<!-- height -->
											<div class="col-12 col-md-6">
												<label class="">Height?</label>
												<select class="" name="EditHeight" required>
													<option value="">– Select –</option>
													<option value="4ft 8in">4' 8"</option>
													<option value="4ft 9in">4' 9"</option>
													<option value="4ft 10in">4' 10"</option>
													<option value="4ft 11in">4' 11"</option>
													<option value="5ft">5' 0"</option>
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
													<option value="6ft">6' 0"</option>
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
											</div><!-- /.col -->

											<!-- weight -->
											<div class="col-12 col-md-6">
												<label class="">Weight</label>
												<input class="" type="number" name="EditWeight" placeholder="Weight" min="80" value="{$leadDetails.Weight}" required />
											</div>

											<!-- religion/faith -->
											<div class="col-12 col-md-6">
												<label class="">Religion/Faith?</label>
												<select class="" name="EditReligion" required>
													<option value="">– Select –</option>
													<option value="Christian">Christian</option>
													<option value="Mormon">Mormon</option>
													<option value="Jewish">Jewish</option>
													<option value="Buddhist">Buddhist</option>
													<option value="Hindu">Hindu</option>
													<option value="Islam">Islam</option>
													<option value="Agnostic">Agnostic</option>
													<option value="Atheist">Atheist</option>
													<option value="Other">Other</option>
												</select>
											</div><!-- /.col -->

											<!-- date expected to enroll -->
											<div class="col-12 col-md-6">
												<label class="">Date expected to enroll?</label>
												<select class="" name="EditExpectToEnrollDate" required>
													<option value="">– Select –</option>
													<option value="1">1-2 weeks</option>
													<option value="2">3-4 weeks</option>
													<option value="3">5+ weeks</option>
												</select>
												{*<input class="" type="date" name="EditExpectToEnrollDate" min="{$smarty.now|date_format:'%Y-%m-%d'}" value="{$leadDetails.ExpectToEnrollDate}" required />*}
											</div>

										</div><!-- /.row -->


										<!--== MENTAL HEALTH INFO ==-->
										<div class="row gutters-half gutters-lg-10">

											<!-- Section separator -->
											<div class="col-12">
												<h6 class="separator">Mental Health Info</h6>
												<hr class="" />
											</div>

											<!-- mental health issues -->
											<div class="col-12 col-md-6">
												<label class="">Has mental health issues? <a class="fas fa-question-circle bottom-5" data-toggle="popover" data-trigger="focus" data-placement="top" tabindex="0" data-content="These may include past trauma, sexual or physical abuse, addiction (to substance or activity), or other illnesses/disorders, such as depression, anxiety, bipolar, personality, etc."></a></label>
												<select class="" id="IsMentalHealth" name="EditIsMentalHealth" required>
													<option value="">– Select –</option>
													<option value="1">Yes</option>
													<option value="0">No</option>
												</select>
											</div><!-- /.col -->

											<!-- been diagnosed -->
											<div class="col-12 col-md-6">
												<label class="">Has been diagnosed?</label>
												<select class="" id="Diagnosis" name="EditDiagnosis" required>
													<option value="">– Select –</option>
													<option value="1">Yes</option>
													<option value="0">No</option>
												</select>
											</div><!-- /.col -->

											<!-- description of mental illness(es) -->
											<div class="col-12">
												<div class="mental_illness">
													<label class="">Description of mental illness(es)/disorder(s)</label>
													<textarea class="" id="DiagnosisDesc" name="EditDiagnosisDesc" rows="4" placeholder="Description.. (500 character max)" maxlength="500" value="{$leadDetails.DiagnosisDesc}"></textarea>
												</div><!-- /.mental_illness -->
											</div><!-- /.col -->

											<!-- any past trauma -->
											<div class="col-12">
												<div class="mental_illness">
													<label class="">Any past trauma? (if yes, please describe)</label>
													<textarea class="" name="EditPastTrauma" rows="4" placeholder="Description.. (255 character max)" maxlength="255" value="{$leadDetails.PastTrauma}"></textarea>
												</div><!-- /.mental_illness -->
											</div><!-- /.col -->

											<!-- therapy/treatment history -->
											<div class="col-12">
												<label class="">Description of therapy/treatment history (if any)</label>
												<textarea class="" name="EditTherapyDesc" rows="4" placeholder="Description.. (500 character max)" maxlength="500" value="{$leadDetails.TherapyDesc}"></textarea>
											</div><!-- /.col -->

											<!-- response to therapy/treatment -->
											<div class="col-12">
												<label class="">Response to therapy/treatment (if any)</label>
												<textarea class="" name="EditTreatmentResponse" rows="4" placeholder="Description.. (255 character max)" maxlength="255" value="{$leadDetails.TreatmentResponse}"></textarea>
											</div><!-- /.col -->

											{literal}
											<script type="text/javascript">
												// script to show/hide form fields on change
												$(function() {
													$(".mental_illness").hide();
												});
												$("form#pre_app").change(function() {
													var isMH = $("select#IsMentalHealth").val();
													var isDiag = $("select#Diagnosis").val();
													if ((isMH == 1) || (isDiag == 1)) {
														$(".mental_illness").show();
														$("#DiagnosisDesc").attr('required', true);
													}
													if ((isMH == 0) && (isDiag == 0)) {
														$(".mental_illness").hide();
														$("#DiagnosisDesc").removeAttr('required');
													}
												}).trigger("change");
											</script>
											{/literal}

											<div class="col-12"><hr class="" /></div>

											<!-- currently suicidal? -->
											<div class="col-12 col-md-6">
												<label class="">Currently suicidal?</label>
												<select class="" id="Suicidal" name="EditSuicidal" required>
													<option value="">– Select –</option>
													<option value="1">Yes</option>
													<option value="0">No</option>
												</select>
											</div><!-- /.col -->

											<!-- suicide attempt(s)? -->
											<div class="col-12">
												<div class="suicide_attempt">
													<label class="">Suicide attempt(s)? (if yes, please describe)</label>
													<textarea class="" id="SuicideAttemptDesc" name="EditSuicideAttemptDesc" rows="4" placeholder="Description.. (500 character max)" maxlength="500" value="{$leadDetails.SuicideAttemptDesc}"></textarea>
												</div><!-- /.col -->
											</div><!-- /.col -->

											<!-- physical harm to self? -->
											<div class="col-12">
												<label class="">Shown physical harm to self? (if yes, please describe) <a class="fas fa-question-circle bottom-5" data-toggle="popover" data-trigger="focus" data-placement="top" tabindex="0" data-content="This may include various types of cutting, bulimia, anorexia, or other eating disorders"></a></label>
												<textarea class="" name="EditSelfHarmDesc" rows="4" placeholder="Comment.. (500 character max)" maxlength="500" value="{$leadDetails.SelfHarmDesc}"></textarea>
											</div><!-- /.col -->

											{literal}
											<script type="text/javascript">
												// script to show/hide form fields on change
												$(function() {
													$(".suicide_attempt").hide();
												});
												$("form#pre_app").change(function() {
													var isSucidal = $("select#Suicidal").val();
													if (isSucidal == 1) {
														$(".suicide_attempt").show();
														$("#SuicideAttemptDesc").attr('required', true);
													}
													if (isSucidal == 0) {
														$(".suicide_attempt").hide();
														$("#SuicideAttemptDesc").removeAttr('required');
													}
												}).trigger("change");
											</script>
											{/literal}

										</div><!-- /.row -->


										<!--== PHYSICAL HEALTH/SUBSTANCE ABUSE ==-->
										<div class="row gutters-half gutters-lg-10">

											<!-- Section separator -->
											<div class="col-12">
												<h6 class="separator">Physical Health/Substance Abuse</h6>
												<hr class="" />
											</div>

											<!-- physical health issues? -->
											<div class="col-12 col-md-6">
												<label class="">Has physical health issues?</label>
												<select class="" id="Health" name="EditHealth" required>
													<option value="">– Select –</option>
													<option value="1">Yes</option>
													<option value="0">No</option>
												</select>
											</div><!-- /.col -->

											<!-- description of physical health issues -->
											<div class="col-12">
												<div class="physical_health">
													<label class="">Description of physical health issues</label>
													<textarea class="" id="HealthIssues" name="EditHealthIssues" rows="4" placeholder="Description.. (500 character max)" maxlength="500" value="{$leadDetails.HealthIssues}"></textarea>
												</div><!-- /.physical_health -->
											</div><!-- /.col -->

											<!-- allergies -->
											<div class="col-12">
												<label class="">Allergies? (if yes, please describe)</label>
												<textarea class="" name="EditAllergyHistory" rows="4" placeholder="Description.. (500 character max)" maxlength="500" value="{$leadDetails.AllergyHistory}"></textarea>
											</div><!-- /.col -->

											<!-- medications -->
											<div class="col-12">
												<label class="">Medications? (if yes, please describe)</label>
												<textarea class="" name="EditMedDesc" rows="4" placeholder="Description.. (500 character max)" maxlength="500" value="{$leadDetails.MedDesc}"></textarea>
											</div><!-- /.col -->

											<!-- IQ (if less than 85) -->
											<div class="col-12 col-md-6">
												<label class="">IQ (if less than 85)</label>
												<input class="" type="number" name="EditIQ" min="50" max="85" value="{$leadDetails.IQ}" />
											</div>

											{literal}
											<script type="text/javascript">
												// script to show/hide form fields on change
												$(function() {
													$(".physical_health").hide();
												});
												$("form#pre_app").change(function() {
													var isNotHealth = $("select#Health").val();
													if (isNotHealth == 1) {
														$(".physical_health").show();
														$("#HealthIssues").attr('required', true);
													}
													if (isNotHealth == 0) {
														$(".physical_health").hide();
														$("#HealthIssues").removeAttr('required');
													}
												}).trigger("change");
											</script>
											{/literal}

											<div class="col-12"><hr class="" /></div>

											<!-- participated in alcohol/drug use -->
											<div class="col-12 col-md-6">
												<label class="">Has participated in alcohol/drug use?</label>
												<select class="" id="IsDrugUse" name="EditIsDrugUse" required>
													<option value="">– Select –</option>
													<option value="1">Yes</option>
													<option value="0">No</option>
												</select>
											</div><!-- /.col -->

											<!-- experimental or abuse? -->
											<div class="col-12 col-md-6">
												<div class="substance_use">
													<label class="">Is/Was "experimental" or abuse?</label>
													<select class="" id="ExperimentOrAbuse" name="EditExperimentOrAbuse">
														<option value="">– Select –</option>
														<option value="Experimental">Experimental</option>
														<option value="Abuse">Abuse</option>
													</select>
												</div><!-- /.substance_use -->
											</div><!-- /.col -->

											<!-- substance use history -->
											<div class="col-12">
												<div class="substance_use">
													<label class="">Description of substance use history</label>
													<textarea class="" id="DrugHistory" name="EditDrugHistory" rows="4" placeholder="Description.. (500 character max)" maxlength="500" value="{$leadDetails.DrugHistory}"></textarea>
												</div><!-- /.substance_use -->
											</div><!-- /.col -->

											{literal}
											<script type="text/javascript">
												// script to show/hide form fields on change
												$(function() {
													$(".substance_use").hide();
												});
												$("form#pre_app").change(function() {
													var isDrug = $("select#IsDrugUse").val();
													if (isDrug == 1) {
														$(".substance_use").show();
														$("#ExperimentOrAbuse").attr('required', true);
														$("#DrugHistory").attr('required', true);
													}
													if (isDrug == 0) {
														$(".substance_use").hide();
														$("#ExperimentOrAbuse").removeAttr('required');
														$("#ExperimentOrAbuse").attr('value', '');
														$("#DrugHistory").removeAttr('required');
													}
												}).trigger("change");
											</script>
											{/literal}

										</div><!-- /.row -->


										<!--== BEHAVIOR, SCHOOL/ACADEMICS ==-->
										<div class="row gutters-half gutters-lg-10">

											<!-- Section separator -->
											<div class="col-12">
												<h6 class="separator">Behavior, School/Academics</h6>
												<hr class="" />
											</div>

											<!-- behaviors causing parents to seek help? -->
											<div class="col-12">
												<label class="">Behaviors causing parents to seek help?</label>
												<textarea class="" name="EditBehaviors" rows="4" placeholder="Description.. (255 character max)" maxlength="255" value="{$leadDetails.Behaviors}" required></textarea>
											</div><!-- /.col -->

											<!-- timeline of at-risk behaviors? -->
											<div class="col-12">
												<label class="">Timeline of at-risk behaviors? (please describe)</label>
												<textarea class="" name="EditRiskTimeline" rows="4" placeholder="Description.. (500 character max)" maxlength="500" value="{$leadDetails.RiskTimeline}" required></textarea>
											</div><!-- /.col -->

											<!-- runaway? -->
											<div class="col-12 col-md-6">
												<label class="">Is a (or has) Runaway?</label>
												<select class="" name="EditIsRunaway" required>
													<option value="">– Select –</option>
													<option value="1">Yes</option>
													<option value="0">No</option>
												</select>
											</div><!-- /.col -->

											<div class="w-100"></div>

											<!-- school/academic performance? -->
											<div class="col-12">
												<label class="">School/Academic performance? (please describe)</label>
												<textarea class="" name="EditGrades" rows="4" placeholder="Description.. (255 character max)" maxlength="255" value="{$leadDetails.Grades}" required></textarea>
											</div><!-- /.col -->

											<!-- on-track or behind in school? (please describe) -->
											<div class="col-12">
												<label class="">On-track or behind in school? (please describe)</label>
												<textarea class="" name="EditSchoolOnTrack" rows="4" placeholder="Description.. (500 character max)" maxlength="500" value="{$leadDetails.SchoolOnTrack}" required></textarea>
											</div><!-- /.col -->

											<!-- additional help required in school? -->
											<div class="col-12 col-md-6">
												<label class="">Additional help required in school?</label>
												<select class="" id="SchoolHelp" name="EditSchoolHelp" required>
													<option value="">– Select –</option>
													<option value="1">Yes</option>
													<option value="0">No</option>
												</select>
											</div><!-- /.col -->

											<!-- IEP or 504? -->
											<div class="col-12 col-md-6">
												<label class="">IEP or 504?</label>
												<select class="" name="EditIEPOr504" required>
													<option value="">– Select –</option>
													<option value="1">Yes</option>
													<option value="0">No</option>
												</select>
											</div><!-- /.col -->

											<!-- areas requiring help? (please describe) -->
											<div class="col-12">
												<div class="requiring_help">
													<label class="">Areas requiring help? (please describe)</label>
													<textarea class="" id="AreasRequiringHelp" name="EditAreasRequiringHelp" rows="4" placeholder="Description.. (500 character max)" maxlength="500" value="{$leadDetails.AreasRequiringHelp}"></textarea>
												</div><!-- /.requiring_help -->
											</div><!-- /.col -->

											<!-- expelled from schools/facilities? -->
											<div class="col-12">
												<label class="">Expelled from schools/facilities? (if yes, please describe)</label>
												<textarea class="" name="EditExpelHistory" rows="4" placeholder="Description.. (500 character max)" maxlength="500" value="{$leadDetails.ExpelHistory}"></textarea>
											</div><!-- /.col -->

											{literal}
											<script type="text/javascript">
												// script to show/hide form fields on change
												$(function() {
													$(".requiring_help").hide();
												});
												$("form#pre_app").change(function() {
													var needHelp = $("select#SchoolHelp").val();
													if (needHelp == 1) {
														$(".requiring_help").show();
														$("#AreasRequiringHelp").attr('required', true);
													}
													if (needHelp == 0) {
														$(".requiring_help").hide();
														$("#AreasRequiringHelp").removeAttr('required');
													}
												}).trigger("change");
											</script>
											{/literal}

										</div><!-- /.row -->


										<!--== BEHAVIOR, CRIMINAL/VIOLENCE, SEXUAL ==-->
										<div class="row gutters-half gutters-lg-10">

											<!-- Section separator -->
											<div class="col-12">
												<h6 class="separator">Behavior, Criminal/Violence, Sexual</h6>
												<hr class="" />
											</div>

											<!-- History of legal issues? -->
											<div class="col-12">
												<label class="">History of legal issues? (if any)</label>
												<textarea class="" name="EditLegalDesc" rows="4" placeholder="Description.. (500 character max)" maxlength="500" value="{$leadDetails.LegalDesc}"></textarea>
											</div><!-- /.col -->

											<!-- has court appointment? -->
											<div class="col-12 col-md-6">
												<label class="">Has court appointment?</label>
												<select class="" id="IsCourtOrdered" name="EditIsCourtOrdered" required>
													<option value="">– Select –</option>
													<option value="1">Yes</option>
													<option value="0">No</option>
												</select>
											</div><!-- /.col -->

											<!-- next court date? -->
											<div class="col-12 col-md-6 court_date">
												<div class="">
													<label class="">Next court date?</label>
													<input class="" id="NextCourtDate" type="date" name="EditNextCourtDate" placeholder="" min="{$smarty.now|date_format:'%Y-%m-%d'}" value="{$leadDetails.NextCourtDate}" />
												</div><!-- /.court_date -->
											</div><!-- /.col -->

											{literal}
											<script type="text/javascript">
												// script to show/hide form fields on change
												$(function() {
													$(".court_date").hide();
												});
												$("form#pre_app").change(function() {
													var hasCourt = $("select#IsCourtOrdered").val();
													if (hasCourt == 1) {
														$(".court_date").show();
														$("#NextCourtDate").attr('required', true);
													}
													if (hasCourt == 0) {
														$(".court_date").hide();
														$("#NextCourtDate").removeAttr('required');
													}
												}).trigger("change");
											</script>
											{/literal}

											<!-- has displayed violence/bullying? -->
											<div class="col-12 col-md-6">
												<label class="">Has displayed violence/bullying?</label>
												<select class="" id="IsViolent" name="EditIsViolent" required>
													<option value="">– Select –</option>
													<option value="1">Yes</option>
													<option value="0">No</option>
												</select>
											</div><!-- /.col -->

											<div class="w-100"></div>

											<!-- has history of Arson? -->
											<div class="col-12 col-md-6">
												<div class="violence_history">
													<label class="">Has history of Arson?</label>
													<select class="" id="ArsonHistory" name="EditArsonHistory" required->
														<option value="">– Select –</option>
														<option value="1">Yes</option>
														<option value="0">No</option>
													</select>
												</div><!-- /.violence_history -->
											</div><!-- /.col -->

											<!-- history of violence -->
											<div class="col-12">
												<div class="violence_history">
													<label class="">History of violence (please describe)</label>
													<textarea class="" id="HistoryViolence" name="EditHistoryViolence" rows="4" placeholder="Description.. (500 character max)" maxlength="500" value="{$leadDetails.HistoryViolence}"></textarea>
												</div><!-- /.violence_history -->
											</div><!-- /.col -->

											{literal}
											<script type="text/javascript">
												// script to show/hide form fields on change
												$(function() {
													$(".violence_history").hide();
												});
												$("form#pre_app").change(function() {
													var IsViol = $("select#IsViolent").val();
													var isPyro = $("select#ArsonHistory").val();
													if ((IsViol == 1) || (isPyro == 1)) {
														$(".violence_history").show();
														$("#HistoryViolence").attr('required', true);
													}
													if ((IsViol == 0) && (isPyro == 0)) {
														$(".violence_history").hide();
														$("#HistoryViolence").removeAttr('required');
													}
												}).trigger("change");
											</script>
											{/literal}

											<div class="col-12"><hr class="" /></div>

											<!-- sexually active? -->
											<div class="col-12 col-md-6">
												<label class="">Is sexually active?</label>
												<select class="" id="IsSexuallyActive" name="EditIsSexuallyActive" required>
													<option value="">– Select –</option>
													<option value="1">Yes</option>
													<option value="0">No</option>
												</select>
											</div><!-- /.col -->

											<!-- sexual internet/pornography? -->
											<div class="col-12 col-md-6">
												<label class="">Sexual internet/pornography? (if any)</label>
												<select class="" id="InternetHistory" name="EditInternetHistory" required>
													<option value="">– Select –</option>
													<option value="1">Yes</option>
													<option value="0">No</option>
												</select>
											</div><!-- /.col -->

											<!-- sexual relationship history -->
											<div class="col-12">
												<div class="sexual_history">
													<label class="">Sexual relationship history (please describe)</label>
													<textarea class="" id="RelHistory" name="EditRelHistory" rows="4" placeholder="Description.. (500 character max)" maxlength="500" value="{$leadDetails.RelHistory}"></textarea>
												</div><!-- /.sexual_history -->
											</div><!-- /.col -->

											<!-- sexual deviance? -->
											<div class="col-12">
												<div class="sexual_deviance">
													<label class="">Sexual deviance? (if any) <a class="fas fa-question-circle bottom-5" data-toggle="popover" data-trigger="focus" data-placement="top" tabindex="0" data-content="The sexual arousal (or preference) directed towards objects or activities outside of societal 'norms.' Examples may include a) nonhuman objects (fetishism), b) nonliving objects, c) pain, suffering or humiliation, or d) children or other nonconsenting persons.."></a></label>
													<textarea class="" id="DevianceHistory" name="EditDevianceHistory" rows="4" placeholder="Description.. (500 character max)" maxlength="500" value="{$leadDetails.DevianceHistory}"></textarea>
												</div><!-- /.sexual_history -->
											</div><!-- /.col -->

											{literal}
											<script type="text/javascript">
												// script to show/hide form fields on change
												$(function() {
													$(".sexual_history").hide();
													$(".sexual_deviance").hide();
												});
												$("form#pre_app").change(function() {
													var isSexActive = $("select#IsSexuallyActive").val();
													var isPornActive = $("select#InternetHistory").val();
													if ((isSexActive == 0) && (isPornActive == 0)) {
														$(".sexual_history").hide();
														$(".sexual_deviance").hide();
														$("#RelHistory").removeAttr('required');
														$("#DevianceHistory").removeAttr('required');
													}
													if ((isSexActive == 0) && (isPornActive == 1)) {
														$(".sexual_history").hide();
														$(".sexual_deviance").show();
														$("#RelHistory").removeAttr('required');
														$("#DevianceHistory").attr('required', true);
													}
													if (isSexActive == 1) {
														$(".sexual_history").show();
														$(".sexual_deviance").show();
														$("#RelHistory").attr('required', true);
														$("#DevianceHistory").attr('required', true);
													}
												}).trigger("change");
											</script>
											{/literal}

										</div><!-- /.row -->


										<!--== PRIVACY, RECAPTCHA, SUBMIT ==-->
										<div class="row gutters-half gutters-lg-10">

											<div class="col-12"><hr class="" /></div>

											<!-- privacy policy -->
											<div class="col-12 my-20">
												<input class="" type="checkbox" name="Privacy" required />
												<label class="font-md-16">
													I have read and accept {$CompanyNameShort}'s <a class="font-600 text-underline text-primary" href="#privacyModal" data-toggle="modal">Privacy Policy</a>
												</label>
											</div>
											<!-- recaptcha -->
											<div class="col-12 my-20">
												<div class="g-recaptcha" data-sitekey="{$RecaptchaKey}" data-theme="light"></div>
											</div>
											<!-- submit btn -->
											<div class="col-12 mt-15">
												<button class="btn btn-md btn-primary bg-success-hover rounded-0" type="submit" name="Submit">
													Submit Pre-App
												</button>
											</div>

										</div><!-- /.row -->

									</div><!-- /.tab-pane -->

								</div><!-- /.tab-content -->


								<!-- Nav Pills -->
								<ul class="nav nav-pills justify-content-center" title="pre-application form" role="tablist">
									<li class="nav-item mt-30">
										<a class="nav-link active" href="#tab_1" id="tab-1" data-toggle="pill" aria-controls="tab 1" aria-selected="false" role="tab">
											<i class="far fa-chevron-double-left mr-3"></i> Back to Parent/Guardian Info
										</a>
									</li>
									<li class="nav-item">
										<a class="nav-link" href="#tab_2" id="tab-2" data-toggle="pill" aria-controls="tab 2" aria-selected="true" role="tab">
											<span class="d-md-none">Go</span><span class="d-none d-md-inline">Continue</span> to Patient/Child Info <i class="far fa-chevron-double-right ml-3"></i>
										</a>
									</li>
								</ul><!-- /.nav-pills -->

							</form><!-- /#pre_app -->

						</div><!-- /.pre_app_wrap -->

					</section><!-- /.col -->

				</div><!-- /.row -->
			</div><!-- /#page-content.container -->
		</div><!-- /.container-fluid -->
	</article><!-- /.pre_app -->

	{literal}
	<script type="text/javascript">
		// script for form element styles
		$(function(){var a=$("#pre_app select").val();if(a===0){$("#pre_app select").val("")}});
		$("#pre_app input").change(function(){
			var a=$(this).val().length;if(a!=0){$(this).addClass("bg-gray-t8");$(this).removeClass("border border-primary")}else{$(this).removeClass("bg-gray-t8");$(this).not('[name="EditIQ"]').addClass("border border-primary")}
		}).trigger("change");
		$("#pre_app select").change(function(){
			var a=$(this).val();if(a!=""){$(this).addClass("bg-gray-t8");$(this).removeClass("border border-primary")}else{$(this).removeClass("bg-gray-t8");$(this).addClass("border border-primary")}
		}).trigger("change");
		$("#pre_app textarea").change(function(){
			var a=$(this).val();if(a!=""){$(this).addClass("bg-gray-t8");$(this).removeClass("border border-primary")}else{$(this).removeClass("bg-gray-t8");$(this).addClass("border border-primary")}
		}).trigger("change");
	</script>
	<script type="text/javascript">
		// script for popovers and popover dismiss trigger
		$(function(){$('[data-toggle="popover"]').popover();$(".popover-dismiss").popover({trigger:"focus"})});
		// script for scroll animation
		$('.nav-pills .nav-link').click(function(){$('html, body').animate({scrollTop: $('#pre_app').offset().top -67},'slow');});
		// script for alert popup on submit
		$('form#pre_app').submit(function(){var c = confirm('Your input has been submitted, a representative from {/literal}{$CompanyName}{literal} will be in contact, thank you!');return c;});
	</script>
	{/literal}

{*!------ blocked content ---------

	<!-- street address -->
	<div class="col-12">
		<label class="">Street Address</label>
		<input class="" type="text" name="EditShippingAddress1" placeholder="Street address" value="{$leadDetails.ShippingAddress1}" required />
	</div>

	<!-- city -->
	<div class="col-12 col-md-6">
		<label class="">City</label>
		<input class="" type="text" name="EditShippingCity" placeholder="City" value="{$leadDetails.ShippingCity}" required />
	</div><!-- /.col -->

	<!-- state -->
	<div class="col-12 col-md-6 col-lg-3-half">
		<label class="">State</label>
			<select class="" name="EditShippingState" required>
				<option value="">– Select –</option>
				<option {if $leadState eq 'Alabama'}selected {/if}value="Alabama">Alabama</option>
				<option {if $leadState eq 'Alaska'}selected {/if}value="Alaska">Alaska</option>
				<option {if $leadState eq 'Arizona'}selected {/if}value="Arizona">Arizona</option>
				<option {if $leadState eq 'Arkansas'}selected {/if}value="Arkansas">Arkansas</option>
				<option {if $leadState eq 'California'}selected {/if}value="California">California</option>
				<option {if $leadState eq 'Colorado'}selected {/if}value="Colorado">Colorado</option>
				<option {if $leadState eq 'Connecticut'}selected {/if}value="Connecticut">Connecticut</option>
				<option {if $leadState eq 'Delaware'}selected {/if}value="Delaware">Delaware</option>
				<option {if $leadState eq 'Washington DC'}selected {/if}value="Washington DC">DC Area</option>
				<option {if $leadState eq 'Florida'}selected {/if}value="Florida">Florida</option>
				<option {if $leadState eq 'Georgia'}selected {/if}value="Georgia">Georgia</option>
				<option {if $leadState eq 'Hawaii'}selected {/if}value="Hawaii">Hawaii</option>
				<option {if $leadState eq 'Idaho'}selected {/if}value="Idaho">Idaho</option>
				<option {if $leadState eq 'Illinois'}selected {/if}value="Illinois">Illinois</option>
				<option {if $leadState eq 'Indiana'}selected {/if}value="Indiana">Indiana</option>
				<option {if $leadState eq 'Iowa'}selected {/if}value="Iowa">Iowa</option>
				<option {if $leadState eq 'Kansas'}selected {/if}value="Kansas">Kansas</option>
				<option {if $leadState eq 'Kentucky'}selected {/if}value="Kentucky">Kentucky</option>
				<option {if $leadState eq 'Louisiana'}selected {/if}value="Louisiana">Louisiana</option>
				<option {if $leadState eq 'Maine'}selected {/if}value="Maine">Maine</option>
				<option {if $leadState eq 'Maryland'}selected {/if}value="Maryland">Maryland</option>
				<option {if $leadState eq 'Massachusetts'}selected {/if}value="Massachusetts">Massachusetts</option>
				<option {if $leadState eq 'Michigan'}selected {/if}value="Michigan">Michigan</option>
				<option {if $leadState eq 'Minnesota'}selected {/if}value="Minnesota">Minnesota</option>
				<option {if $leadState eq 'Mississippi'}selected {/if}value="Mississippi">Mississippi</option>
				<option {if $leadState eq 'Missouri'}selected {/if}value="Missouri">Missouri</option>
				<option {if $leadState eq 'Montana'}selected {/if}value="Montana">Montana</option>
				<option {if $leadState eq 'Nebraska'}selected {/if}value="Nebraska">Nebraska</option>
				<option {if $leadState eq 'Nevada'}selected {/if}value="Nevada">Nevada</option>
				<option {if $leadState eq 'New Hampshire'}selected {/if}value="New Hampshire">New Hampshire</option>
				<option {if $leadState eq 'New Jersey'}selected {/if}value="New Jersey">New Jersey</option>
				<option {if $leadState eq 'New Mexico'}selected {/if}value="New Mexico">New Mexico</option>
				<option {if $leadState eq 'New York'}selected {/if}value="New York">New York</option>
				<option {if $leadState eq 'North Carolina'}selected {/if}value="North Carolina">North Carolina</option>
				<option {if $leadState eq 'North Dakota'}selected {/if}value="North Dakota">North Dakota</option>
				<option {if $leadState eq 'Ohio'}selected {/if}value="Ohio">Ohio</option>
				<option {if $leadState eq 'Oklahoma'}selected {/if}value="Oklahoma">Oklahoma</option>
				<option {if $leadState eq 'Oregon'}selected {/if}value="Oregon">Oregon</option>
				<option {if $leadState eq 'Pennsylvania'}selected {/if}value="Pennsylvania">Pennsylvania</option>
				<option {if $leadState eq 'Rhode Island'}selected {/if}value="Rhode Island">Rhode Island</option>
				<option {if $leadState eq 'South Carolina'}selected {/if}value="South Carolina">South Carolina</option>
				<option {if $leadState eq 'South Dakota'}selected {/if}value="South Dakota">South Dakota</option>
				<option {if $leadState eq 'Tennessee'}selected {/if}value="Tennessee">Tennessee</option>
				<option {if $leadState eq 'Texas'}selected {/if}value="Texas">Texas</option>
				<option {if $leadState eq 'Utah'}selected {/if}value="Utah">Utah</option>
				<option {if $leadState eq 'Vermont'}selected {/if}value="Vermont">Vermont</option>
				<option {if $leadState eq 'Virginia'}selected {/if}value="Virginia">Virginia</option>
				<option {if $leadState eq 'Washington'}selected {/if}value="Washington">Washington</option>
				<option {if $leadState eq 'West Virginia'}selected {/if}value="West Virginia">West Virginia</option>
				<option {if $leadState eq 'Wisconsin'}selected {/if}value="Wisconsin">Wisconsin</option>
				<option {if $leadState eq 'Wyoming'}selected {/if}value="Wyoming">Wyoming</option>
			</select>
	</div><!-- /.col -->

	<!-- zip code -->
	<div class="col-12 col-md-6 col-lg-2-half">
		<label class="">Zip Code</label>
		<input class="" type="text" name="EditShippingZip" placeholder="Zip code" value="{$leadDetails.ShippingZip}" required />
	</div><!-- /.col -->

	<!-- birth date -->
	{math assign="minYear" equation="{$smarty.now|date_format:'%Y'} - 30"}
	{math assign="maxYear" equation="{$smarty.now|date_format:'%Y'} - 10"}
	<div class="col-12 col-md-6">
		<label class="">Date of Birth?</label>
		<input class="" type="date" name="EditPatientDOB" min="{$minYear}-{$smarty.now|date_format:'%m-%d'}" max="{$maxYear}-{$smarty.now|date_format:'%m-%d'}" />
	</div>
	
	<!-- height -->
	<div class="col-6 col-md-3">
		<label class="">Height</label>
		<select class="" name="EditHeight">
			<option value="">– Select –</option>
			<option value="5ft">5' 0"</option>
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
			<option value="6ft">6' 0"</option>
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
	
	<!-- weight -->
	<div class="col-6 col-md-3">
		<label class="">Weight</label>
		<input class="" type="number" name="EditWeight" min="90" />
	</div>
	
	<!-- treatment costs -->
	<div class="col-12 col-md-6">
		<label class="">Aware of treatment costs?</label>
		<select class="" name="EditAwareOfTreatmentCosts">
			<option value="">– Select –</option>
			<option {if $leadDetails.AwareOfTreatmentCosts eq 1}selected {/if}value="1">Yes</option>
			<option {if $leadDetails.AwareOfTreatmentCosts eq 0}selected {/if}value="0">No</option>
		</select>
	</div>

	<div class="w-100"></div>

	{literal}
	<script type="text/javascript">
		// Script for social security # format
		$('#socialSecurity').keyup(function(){var val = this.value.replace(/\D/g, '');var newVal = '';if (val.length > 4){this.value = val;}if ((val.length > 3) && (val.length < 6)){newVal += val.substr(0, 3) + '-';val = val.substr(3);}if (val.length > 5){newVal += val.substr(0, 3) + '-';newVal += val.substr(3, 2) + '-';val = val.substr(5);}newVal += val;this.value = newVal.substring(0, 11);});
	</script>
	{/literal}

---- /end blocked content ----!*}

{/strip}
{include file="custom/front/footer.tpl"}