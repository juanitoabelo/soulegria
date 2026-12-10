{include file="custom/back/view_lead_assigned_variables.tpl"}
{strip}

	<!--=== EDIT LEAD PAGE ===-->
	<form id='ReferLeadForm'>
		<input type='hidden' id='Action' name='Action' value='viewrefer' />
		<input type='hidden' id='LeadID' name='LeadID' value='{$leadDetails.LeadID}' />
	</form>
	<form id='ConvertLeadForm'>
		<input type='hidden' id='Action' name='Action' value='viewconvert' />
		<input type='hidden' id='LeadID' name='LeadID' value='{$leadDetails.LeadID}' />
	</form>
	<form id='MergeLeadForm'>
		<input type='hidden' id='Action' name='Action' value='domerge' />
		<input type='hidden' id='LeadID' name='LeadID' value='{$leadDetails.LeadID}' />
		<input type='hidden' id='FromLeadID' name='FromLeadID' value='0' />
	</form>

	{literal}
	<style>
	@media print {
	/* your stylesheet for printing, eg.: */
	}
	</style>
	{/literal}

	<!-- Begin Edit Lead -->
	<div class="content-box row">

		<!-- Lead Header -->
		<header class="col-md-12 col-lg-8">
			<div class="row">
				<!-- Back Button -->
				<div class="col-md-12 back_btn">
					<span class='btn btn-outline-primary'>
						<a href='{$THEFULLURL}protected/lead/&back=1' title='Go back to lead search'><i class="fa fa-arrow-left"></i></a>
						<a href='{$THEFULLURL}protected/lead/&back=1' title='Go back to lead search'>Back</a>
					</span>
				</div><!-- /col -->
			</div><!-- /col -->

			<!-- Header Components -->
			<div class="row">
				<div class="col-md-12 head_wrap">
					<h3 class='mn-subhd-h3'>View/Edit: {$leadDetails.FirstName} {$leadDetails.LastName}</h3>

					<!-- PatientName -->
					{if $leadDetails.PatientName != ''}
					<div class="form-group lead_info">
						<label form="EditLead" class="">Child:
							<i> {$leadDetails.PatientName}</i><br />
							<i>
								<!-- Patient Attributes -->
								{if $leadDetails.PatientGender != ''}{$leadDetails.PatientGender}, age{else}Age{/if} {if $leadDetails.PatientAge >= 1}{$leadDetails.PatientAge}, {else}n/a, {/if}{if $leadDetails.IsAdopted == 1}adopted{else}not adopted{/if}<br />
								{if $leadDetails.IsDrugUse == 1}<i class="clr-danger">Drugs/alcohol</i>{else}<i class="clr-success">No drugs/alcohol</i>{/if}, {if $leadDetails.IsSexuallyActive == 1}<i class="clr-danger">sexually active</i>{else}<i class="clr-success">not sexually active</i>{/if}, {if $leadDetails.IsViolent == 1}<i class="clr-danger">Displayed violence</i>{else}<i class="clr-success">Not displayed violence</i>{/if}
							</i>
						</label>
					</div>
					{else}{/if}

					<!-- Lead Status -->
					<div class="row status">
						<div class="hidden-xs col-sm-2"></div>
						<div class="col-xs-6 col-sm-4">
							<div class="form-group">
								<label form="EditLead" for="EditStatus" class="">Status:</label>
								<select form='EditLead' class="form-control" name="EditStatus">
									<option {if $leadStatus == 'Active'}selected {/if}value='Active'>Active</option>
									{if $leadStatus1 neq ''}
									<option {if $leadStatus eq '{$leadStatus1}'}selected {/if}value='{$leadStatus1}'>{$leadStatus1}</option>
									{/if}
									{if $leadStatus2 neq ''}
									<option {if $leadStatus == '{$leadStatus2}'}selected {/if}value='{$leadStatus2}'>{$leadStatus2}</option>
									{/if}
									{if $leadStatus3 neq ''}
									<option {if $leadStatus == '{$leadStatus3}'}selected {/if}value='{$leadStatus3}'>{$leadStatus3}</option>
									{/if}
									{if $leadStatus4 neq ''}
									<option {if $leadStatus == '{$leadStatus4}'}selected {/if}value='{$leadStatus4}'>{$leadStatus4}</option>
									{/if}
									{if $leadStatus5 neq ''}
									<option {if $leadStatus == '{$leadStatus5}'}selected {/if}value='{$leadStatus5}'>{$leadStatus5}</option>
									{/if}
									{if $leadStatus6 neq ''}
									<option {if $leadStatus == '{$leadStatus6}'}selected {/if}value='{$leadStatus6}'>{$leadStatus6}</option>
									{/if}
									{if $leadStatus7 neq ''}
									<option {if $leadStatus == '{$leadStatus7}'}selected {/if}value='{$leadStatus7}'>{$leadStatus7}</option>
									{/if}
									{if $leadStatus8 neq ''}
									<option {if $leadStatus == '{$leadStatus8}'}selected {/if}value='{$leadStatus8}'>{$leadStatus8}</option>
									{/if}
								</select>
							</div>
						</div><!-- /col -->
						
						<div class="col-xs-6 col-sm-4">
							<div class="form-group">
								<label for="EditDisposition" class="">Disposition</label>
								<select form='EditLead' class="form-control" name="EditDisposition">
									<option value="0">Unassigned</option>
									{if $leadDisposition1 neq ''}<option {if $leadDisposition eq 1}selected {/if}value="1">{$leadDisposition1}</option>{/if}
									{if $leadDisposition2 neq ''}<option {if $leadDisposition eq 2}selected {/if}value="2">{$leadDisposition2}</option>{/if}
									{if $leadDisposition3 neq ''}<option {if $leadDisposition eq 3}selected {/if}value="3">{$leadDisposition3}</option>{/if}
									{if $leadDisposition4 neq ''}<option {if $leadDisposition eq 4}selected {/if}value="4">{$leadDisposition4}</option>{/if}
									{if $leadDisposition5 neq ''}<option {if $leadDisposition eq 5}selected {/if}value="5">{$leadDisposition5}</option>{/if}
									{if $leadDisposition6 neq ''}<option {if $leadDisposition eq 6}selected {/if}value="6">{$leadDisposition6}</option>{/if}
									{if $leadDisposition7 neq ''}<option {if $leadDisposition eq 7}selected {/if}value="7">{$leadDisposition7}</option>{/if}
									{if $leadDisposition8 neq ''}<option {if $leadDisposition eq 8}selected {/if}value="8">{$leadDisposition8}</option>{/if}
								</select>
							</div>
						</div><!-- /col -->
						<div class="hidden-xs col-sm-2"></div>
					</div><!-- /row -->
					
					<!-- Lead Status -->
					<div class="row status">
						<div class="hidden-xs col-sm-2"></div>
						<div class="col-xs-6 col-sm-4">
							<div class="form-group">
								<label for="EditCSUserID" class="">Assigned Rep</label>
								<select form='EditLead' class="form-control" name="EditCSUserID">
									<option value='0'>None</option>
									{foreach from=$coUserList item=myUser}
									{if $myUser.IsRep == 1}
									{if $myUser.UserStatus == 'Active'}
									<option {if $myUser.UserID == $leadDetails.CSUserID}selected{/if} value='{$myUser.UserID}'>
									{$myUser.FirstName} {$myUser.LastName}
									</option>
									{/if}
									{elseif $myUser.UserID == $leadDetails.CSUserID}
									<option {if $myUser.UserID == $leadDetails.CSUserID}selected{/if} value='{$myUser.UserID}'>
									{$myUser.FirstName} {$myUser.LastName}
									</option>
									{/if}
									{/foreach}
								</select>
							</div>
						</div><!-- /col -->

						<!-- Unique to permissions.backlinklms == 0 -->
						<div class="col-xs-6 col-sm-4">
							<div class="form-group">
								<label for="EditCloseUserID" class="">Assigned Closer</label>
								<select form='EditLead' class="form-control" name="EditCloseUserID">
									<option value='0'>None</option>
									{foreach from=$coUserList item=myUser}
									{if $myUser.IsCloser == 1}
									{if $myUser.UserStatus == 'Active'}
									<option {if $myUser.UserID == $leadDetails.CloseUserID}selected{/if} value='{$myUser.UserID}'>
									{$myUser.FirstName} {$myUser.LastName}
									</option>
									{/if}
									{elseif $myUser.UserID == $leadDetails.CloseUserID}
									<option {if $myUser.UserID == $leadDetails.CloseUserID}selected{/if} value='{$myUser.UserID}'>
									{$myUser.FirstName} {$myUser.LastName}
									</option>
									{/if}
									{/foreach}
								</select>
							</div>
						</div><!-- /col -->
						<div class="hidden-xs col-sm-2"></div>
					</div><!-- /row -->
					
					{*!------ blocked content ---------
					<!-- Refer/Convert Lead Buttons -->
					<button form='ReferLeadForm' class='btn btn-primary'
						onclick='return doHelper("ReferLeadForm","Lead","outer_content",1,"",0);'>
						<i class="fa fa-paper-plane-o"></i> Refer {$leadDetails.FirstName}
					</button>
					<button form='ConvertLeadForm' class='btn btn-primary'
						onclick='return doHelper("ConvertLeadForm","Lead","outer_content",1,"",0);'>
						<i class="fa fa-share-square-o"></i> Convert {$leadDetails.FirstName}
					</button>
					---- /end blocked content ----!*}
					
				</div><!-- /col - head_wrap -->
			</div><!-- /row -->
		</header><!-- /lead header -->


		<!-- Edit Lead Content - Main Column -->
		<div id="main_col" class="content-box-content col-md-12 col-lg-8">

			<form id='ViewLead' name='ViewLead'>
				<input type='hidden' id='Action' name='Action' value='view' />
				<input type='hidden' id='LeadID' name='LeadID' value='{$leadDetails.LeadID}' />
			</form>

			<!-- Lead Details -->
			<div id='LeadDetails'>
				<form id='EditLead' name='EditLead' onsubmit='return doHelper("EditLead","Lead","",0,"",0);' autocomplete='on'>
					<input form='EditLead' type='hidden' id='Action' name='Action' value='edit' />
					<input form='EditLead' type='hidden' name='LeadID' value='{$leadDetails.LeadID}' />

					{if $permissions.backlinklms == 0}
					<!-- if $permissions.backlinklms == 0 -->

					<div id="accordion">
						<details class="accordion mgb10" open>
							<summary class="heading">Lead Information</summary>

							<div class="row">
								<div class="col-xs-12 col-sm-6">
									<div class="form-group">
										<label class="">First name</label>
										<input form='EditLead' type='text' class='text-input form-control' name='EditFirstName' value='{$leadDetails.FirstName}' />
									</div>
								</div>
								<div class="col-xs-12 col-sm-6">
									<div class="form-group">
										<label class="">Last name</label>
										<input form='EditLead' type='text' class='text-input form-control' name='EditLastName' value='{$leadDetails.LastName}' />
									</div>
								</div>
							</div>

							<div class="row">
								<div class="col-xs-12 col-sm-6">
									<div class="form-group">
										<label class="">Email address</label>
										<input class="text-input form-control" type="email" name="EditEmailAddress" value="{$leadDetails.EmailAddress}" />
									</div>
								</div>
								<div class="col-xs-12 col-sm-6">
									<div class="form-group">
										<label class="">Phone number</label>
										<input class="text-input form-control" type="tel" name="EditCellPhone" value="{$leadDetails.CellPhone}" />
									</div>
								</div>
							</div>

							<div class="row">
								<div class="col-xs-12 col-sm-6">
									<div class="form-group">
										<label class="">Best contact method?</label>
										<select class="form-control" name="EditGuardMethod">
											<option value="">– Select –</option>
											<option {if $leadContactMethod eq "Phone"}selected {/if}value="Phone">Phone</option>
											<option {if $leadContactMethod eq "Email"}selected {/if}value="Email">Email</option>
											<option {if $leadContactMethod eq "Text"}selected {/if}value="Text">Text Message</option>
										</select>
									</div>
								</div>
								<div class="col-xs-12 col-sm-6">
									<div class="form-group">
										<label class="">Best time to contact?</label>
										<select class="form-control" name="EditBestContact">
											<option value="">– Select –</option>
											<option {if $leadContactTime eq "Weekday mornings"}selected {/if}value="Weekday mornings">Weekday mornings</option>
											<option {if $leadContactTime eq "Weekday evenings"}selected {/if}value="Weekday evenings">Weekday evenings</option>
											<option {if $leadContactTime eq "Weekend mornings"}selected {/if}value="Weekend mornings">Weekend mornings</option>
											<option {if $leadContactTime eq "Weekend evenings"}selected {/if}value="Weekend evenings">Weekend evenings</option>
											<option {if $leadContactTime eq "Anytime"}selected {/if}value="Anytime">Anytime</option>
										</select>
									</div>
								</div>
							</div>

							<div class="row">
								<div class="col-xs-12 col-sm-6">
									<div class="form-group">
										<label class="">Additional phone #1</label>
										<input class="text-input form-control" type="tel" name="EditHomePhone" value="{$leadDetails.HomePhone}" />
									</div>
								</div>
								<div class="col-xs-12 col-sm-6">
									<div class="form-group">
										<label class="">Date of birth</label>
										<input class="text-input form-control" type="date" name="EditGuardDOB" value="{$leadDetails.GuardDOB}" />
									</div>
								</div>
							</div>

							<div class="row">
								<div class="col-xs-12">
									<div class="form-group">
										<label class="">Street Address</label>
										<input class="text-input form-control" type="text" name="EditShippingAddress1" value="{$leadDetails.ShippingAddress1}" />
									</div>
								</div>
							</div>

							<div class="row">
								<div class="col-xs-12 col-md-6">
									<div class="form-group">
										<label class="">City</label>
										<input class="text-input form-control" type="text" name="EditShippingCity" value="{$leadDetails.ShippingCity}" />
									</div>
								</div>
								<div class="col-xs-12 col-sm-6 col-md-3">
									<div class="form-group">
										<label class="">State</label>
										<select class="form-control" name="EditShippingState">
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
									</div>
								</div>
								<div class="col-xs-12 col-sm-6 col-md-3">
									<div class="form-group">
										<label class="">Zip Code</label>
										<input class="text-input form-control" type="text" name="EditShippingZip" value="{$leadDetails.ShippingZip}" />
									</div>
								</div>
							</div>

							<div class="row">
								<div class="col-xs-12 col-sm-6">
									<div class="form-group">
										<label class="">Employer</label>
										<input class="text-input form-control" type="text" name="EditGuardEmployer" value="{$leadDetails.GuardEmployer}" />
									</div>
								</div>
								<div class="col-xs-12 col-sm-6">
									<div class="form-group">
										<label class="">Job Title</label>
										<input class="text-input form-control" type="text" name="EditGuardJobTitle" value="{$leadDetails.GuardJobTitle}" />
									</div>
								</div>
							</div>

							<div class="row">
								<div class="col-xs-12">
									<hr class="mgt15 mgb25" />
								</div>
							</div>

							<div class="row">
								<div class="col-xs-12 col-sm-6">
									<div class="form-group">
										<label class="">Is parent/guardian?</label>
										<select class="form-control" name="EditGuardPG">
											<option value="">– Select –</option>
											<option {if $leadDetails.GuardPG eq 1}selected {/if}value="1">Yes</option>
											<option {if $leadDetails.GuardPG eq 0}selected {/if}value="0">No</option>
										</select>
									</div>
								</div>
								<div class="col-xs-12 col-sm-6">
									<div class="form-group">
										<label class="">Has legal custudy?</label>
										<select class="form-control" name="EditGuardLegalCust">
											<option value="">– Select –</option>
											<option {if $leadDetails.GuardLegalCust eq 1}selected {/if}value="1">Yes</option>
											<option {if $leadDetails.GuardLegalCust eq 0}selected {/if}value="0">No</option>
										</select>
									</div>
								</div>
								<div class="col-xs-12 col-sm-6">
									<div class="form-group">
										<label class="">Both parents involved?</label>
										<select class="form-control" name="EditBothParents">
											<option value="">– Select –</option>
											<option {if $leadDetails.BothParents eq 1}selected {/if}value="1">Yes</option>
											<option {if $leadDetails.BothParents eq 0}selected {/if}value="0">No</option>
										</select>
									</div>
								</div>
								<div class="col-xs-12 col-sm-6">
									<div class="form-group">
										<label class="">Relationship to patient/child?</label>
										<input class="text-input form-control" type="text" name="EditGuardRelationship" value="{$leadDetails.GuardRelationship}" />
									</div>
								</div>
								<div class="col-xs-12">
									<div class="form-group">
										<label class="">Relationship description/details</label>
										<textarea class="form-control" name="EditGuardRelDesc" rows="4">{$leadDetails.GuardRelDesc}</textarea>
									</div>
								</div>
							</div>

							<div class="row">
								<div class="col-xs-12">
									<hr class="mgt15 mgb25" />
								</div>
							</div>

							<div class="row">
								<div class="col-xs-12 col-sm-6">
									<div class="form-group">
										<label class="">Insurance provider</label>
										<input class="text-input form-control" type="text" name="EditInsuranceProvider" value="{$leadDetails.InsuranceProvider}" />
									</div>
								</div>
								<div class="col-xs-12 col-sm-6">
									<div class="form-group">
										<label class="">Insurance type</label>
										<input class="text-input form-control" type="text" name="EditInsuranceType" value="{$leadDetails.InsuranceType}" />
									</div>
								</div>

								<div class="col-xs-12 col-sm-6">
									<div class="form-group">
										<label class="">Policy ID</label>
										<input class="text-input form-control" type="text" name="EditInsurancePolicyID" value="{$leadDetails.InsurancePolicyID}" />
									</div>
								</div>
								<div class="col-xs-12 col-sm-6">
									<div class="form-group">
										<label class="">Member ID</label>
										<input class="text-input form-control" type="text" name="EditInsuranceMemberID" value="{$leadDetails.InsuranceMemberID}" />
									</div>
								</div>

								<div class="col-xs-12 col-sm-6">
									<div class="form-group">
										<label class="">Group ID</label>
										<input class="text-input form-control" type="text" name="EditInsuranceGroupID" value="{$leadDetails.InsuranceGroupID}" />
									</div>
								</div>
								<div class="col-xs-12 col-sm-6">
									<div class="form-group">
										<label class="">Insurance phone</label>
										<input class="text-input form-control" type="tel" name="EditInsurancePhone" value="{$leadDetails.InsurancePhone}" />
									</div>
								</div>
							</div>

							<div class="row">
								<div class="col-xs-12">
									<hr class="mgt15 mgb25" />
								</div>
							</div>

							<div class="row">
								<div class="col-xs-12 col-sm-6">
									<div class="form-group">
										<label class="">Monthly budget for treatment</label>
										<input class="text-input form-control" type="text" name="EditMonthlyBudget" value="{$leadDetails.MonthlyBudget}" />
									</div>
								</div>
								<div class="col-xs-12 col-sm-6">
									<div class="form-group">
										<label class="">How they heard about us</label>
										<input class="text-input form-control" type="text" name="EditHowHear" value="{$leadDetails.HowHear}" />
									</div>
								</div>
							</div>


							<!-- Save Button -->
							<div class="row">
								<div class="col-md-12">
									<div class="form-group save_btn">
										<button form='EditLead' class="{$ButtonSaveClasses}" type="submit" name="save" value="Save">
											<i class="fa fa-floppy-o"></i> UPDATE/SAVE {$leadDetails.FirstName} {$leadDetails.LastName}
										</button>
									</div>
								</div>
							</div>

						</details><!-- /lead information details -->


						<!--=== BEGIN PATIENT/CHILD PROFILE ===-->
						<details class="accordion">
							<summary class="heading">Patient/Child Profile</summary>

							<div class="row">
								<div class="col-xs-12 col-sm-6">
									<div class="form-group">
										<label class="">Full Name</label>
										<input class="text-input form-control" type="text" name="EditChildName" value="{$leadDetails.ChildName}" />
									</div>
								</div>
								<div class="col-xs-12 col-sm-3">
									<div class="form-group">
										<label class="">Age</label>
										<input class="text-input form-control" type="text" name="EditPatientAge" value="{$leadDetails.PatientAge}" />
									</div>
								</div>
								<div class="col-xs-12 col-sm-3">
									<div class="form-group">
										<label class="">Date of birth</label>
										<input class="text-input form-control" type="date" name="EditPatientDOB" value="{$leadDetails.PatientDOB}" />
									</div>
								</div>
							</div>

							<div class="row">
								<div class="col-xs-12 col-sm-6">
									<div class="form-group">
										<label class="">Gender</label>
										<input class="text-input form-control" type="text" name="EditPatientGender" value="{$leadDetails.PatientGender}" />
									</div>
								</div>
								<div class="col-xs-12 col-sm-6">
									<div class="form-group">
										<label class="">Adopted?</label>
										<select class="form-control" name="EditIsAdopted">
											<option value="">– Select –</option>
											<option {if $leadDetails.IsAdopted eq 1}selected {/if}value="1">Yes</option>
											<option {if $leadDetails.IsAdopted eq 0}selected {/if}value="0">No</option>
										</select>
									</div>
								</div>
								<div class="col-xs-12 col-sm-6">
									<div class="form-group">
										<label class="">Height</label>
										<input class="text-input form-control" type="text" name="EditHeight" value="{$leadDetails.Height}" />
									</div>
								</div>
								<div class="col-xs-12 col-sm-6">
									<div class="form-group">
										<label class="">Weight</label>
										<input class="text-input form-control" type="text" name="EditWeight" value="{$leadDetails.Weight}" />
									</div>
								</div>
								<div class="col-xs-12 col-sm-6">
									<div class="form-group">
										<label class="">Religion/Faith</label>
										<input class="text-input form-control" type="text" name="EditReligion" value="{$leadDetails.Religion}" />
									</div>
								</div>
								<div class="col-xs-12 col-sm-6">
									<div class="form-group">
										<label class="">When expected to enroll</label>
										<select class="form-control" name="EditExpectToEnrollDate">
											<option value="">– Select –</option>
											<option {if $leadDetails.ExpectToEnrollDate eq 1}selected {/if}value="1">1-2 weeks</option>
											<option {if $leadDetails.ExpectToEnrollDate eq 2}selected {/if}value="2">3-4 weeks</option>
											<option {if $leadDetails.ExpectToEnrollDate eq 3}selected {/if}value="3">5+ weeks</option>
										</select>
									</div>
								</div>
							</div>

							<div class="row">
								<div class="col-xs-12">
									<hr class="mgt15 mgb25" />
								</div>
							</div>

							<div class="row">
								<div class="col-xs-12 col-sm-6">
									<div class="form-group">
										<label class="">Has mental health issues?</label>
										<select class="form-control" name="EditIsMentalHealth">
											<option value="">– Select –</option>
											<option {if $leadDetails.IsMentalHealth eq 1}selected {/if}value="1">Yes</option>
											<option {if $leadDetails.IsMentalHealth eq 0}selected {/if}value="0">No</option>
										</select>
									</div>
								</div>
								<div class="col-xs-12 col-sm-6">
									<div class="form-group">
										<label class="">Has been diagnosed?</label>
										<select class="form-control" name="EditDiagnosis">
											<option value="">– Select –</option>
											<option {if $leadDetails.Diagnosis eq 1}selected {/if}value="1">Yes</option>
											<option {if $leadDetails.Diagnosis eq 0}selected {/if}value="0">No</option>
										</select>
									</div>
								</div>
								<div class="col-xs-12">
									<div class="form-group">
										<label class="">Description of mental illness(es)/disorder(s)</label>
										<textarea class="form-control" name="EditDiagnosisDesc" rows="4">{$leadDetails.DiagnosisDesc}</textarea>
									</div>
								</div>
								<div class="col-xs-12">
									<div class="form-group">
										<label class="">Description of any past trauma</label>
										<textarea class="form-control" name="EditPastTrauma" rows="4">{$leadDetails.PastTrauma}</textarea>
									</div>
								</div>
								<div class="col-xs-12">
									<div class="form-group">
										<label class="">Description of therapy/treatment history</label>
										<textarea class="form-control" name="EditTherapyDesc" rows="4">{$leadDetails.TherapyDesc}</textarea>
									</div>
								</div>
								<div class="col-xs-12">
									<div class="form-group">
										<label class="">Response to therapy/treatment</label>
										<textarea class="form-control" name="EditTreatmentResponse" rows="4">{$leadDetails.TreatmentResponse}</textarea>
									</div>
								</div>
							</div>

							<div class="row">
								<div class="col-xs-12">
									<hr class="mgt15 mgb25" />
								</div>
							</div>

							<div class="row">
								<div class="col-xs-12 col-sm-6">
									<div class="form-group">
										<label class="">Currently suicidal?</label>
										<select class="form-control" name="EditSuicidal">
											<option value="">– Select –</option>
											<option {if $leadDetails.Suicidal eq 1}selected {/if}value="1">Yes</option>
											<option {if $leadDetails.Suicidal eq 0}selected {/if}value="0">No</option>
										</select>
									</div>
								</div>
							</div>

							<div class="row">
								<div class="col-xs-12">
									<div class="form-group">
										<label class="">Description of suicide attempt(s)</label>
										<textarea class="form-control" name="EditSuicideAttemptDesc" rows="4">{$leadDetails.SuicideAttemptDesc}</textarea>
									</div>
								</div>
								<div class="col-xs-12">
									<div class="form-group">
										<label class="">Description of physical harm to self</label>
										<textarea class="form-control" name="EditSelfHarmDesc" rows="4">{$leadDetails.SelfHarmDesc}</textarea>
									</div>
								</div>
							</div>

							<div class="row">
								<div class="col-xs-12">
									<hr class="mgt15 mgb25" />
								</div>
							</div>

							<div class="row">
								<div class="col-xs-12 col-sm-6">
									<div class="form-group">
										<label class="">Physical health issues?</label>
										<select class="form-control" name="EditHealth">
											<option value="">– Select –</option>
											<option {if $leadDetails.Health eq 1}selected {/if}value="1">Yes</option>
											<option {if $leadDetails.Health eq 0}selected {/if}value="0">No</option>
										</select>
									</div>
								</div>
								<div class="col-xs-12 col-sm-6">
									<div class="form-group">
										<label class="">IQ</label>
										<input class="text-input form-control" type="text" name="EditIQ" value="{$leadDetails.IQ}" />
									</div>
								</div>
								<div class="col-xs-12">
									<div class="form-group">
										<label class="">Description of physical health issues</label>
										<textarea class="form-control" name="EditHealthIssues" rows="4">{$leadDetails.HealthIssues}</textarea>
									</div>
								</div>
								<div class="col-xs-12">
									<div class="form-group">
										<label class="">Description of allergies</label>
										<textarea class="form-control" name="EditAllergyHistory" rows="4">{$leadDetails.AllergyHistory}</textarea>
									</div>
								</div>
								<div class="col-xs-12">
									<div class="form-group">
										<label class="">Description of medications</label>
										<textarea class="form-control" name="EditMedDesc" rows="4">{$leadDetails.MedDesc}</textarea>
									</div>
								</div>
							</div>

							<div class="row">
								<div class="col-xs-12">
									<hr class="mgt15 mgb25" />
								</div>
							</div>

							<div class="row">
								<div class="col-xs-12 col-sm-6">
									<div class="form-group">
										<label class="">Participated in alcohol/drug use?</label>
										<select class="form-control" name="EditIsDrugUse">
											<option value="">– Select –</option>
											<option {if $leadDetails.IsDrugUse eq 1}selected {/if}value="1">Yes</option>
											<option {if $leadDetails.IsDrugUse eq 0}selected {/if}value="0">No</option>
										</select>
									</div>
								</div>
								<div class="col-xs-12 col-sm-6">
									<div class="form-group">
										<label class="">Was "experimental" or abuse?</label>
										<select class="form-control" name="EditExperimentOrAbuse">
											<option value="">– Select –</option>
											<option {if $leadDetails.ExperimentOrAbuse eq "Experimental"}selected {/if}value="Experimental">Experimental</option>
											<option {if $leadDetails.ExperimentOrAbuse eq "Abuse"}selected {/if}value="Abuse">Abuse</option>
										</select>
									</div>
								</div>
								<div class="col-xs-12">
									<div class="form-group">
										<label class="">Description of substance use history</label>
										<textarea class="form-control" name="EditDrugHistory" rows="4">{$leadDetails.DrugHistory}</textarea>
									</div>
								</div>
							</div>

							<div class="row">
								<div class="col-xs-12 col-sm-6">
									<div class="form-group">
										<label class="">Is a (or has) runaway?</label>
										<select class="form-control" name="EditIsRunaway">
											<option value="">– Select –</option>
											<option {if $leadDetails.IsRunaway eq 1}selected {/if}value="1">Yes</option>
											<option {if $leadDetails.IsRunaway eq 0}selected {/if}value="0">No</option>
										</select>
									</div>
								</div>
								<div class="col-xs-12">
									<div class="form-group">
										<label class="">Behaviors causing parents to seek help</label>
										<textarea class="form-control" name="EditBehaviors" rows="4">{$leadDetails.Behaviors}</textarea>
									</div>
								</div>
								<div class="col-xs-12">
									<div class="form-group">
										<label class="">Timeline of at-risk behaviors</label>
										<textarea class="form-control" name="EditRiskTimeline" rows="4">{$leadDetails.RiskTimeline}</textarea>
									</div>
								</div>
							</div>

							<div class="row">
								<div class="col-xs-12">
									<hr class="mgt15 mgb25" />
								</div>
							</div>

							<div class="row">
								<div class="col-xs-12">
									<div class="form-group">
										<label class="">Description of school/academic performance</label>
										<textarea class="form-control" name="EditGrades" rows="4">{$leadDetails.Grades}</textarea>
									</div>
								</div>
								<div class="col-xs-12">
									<div class="form-group">
										<label class="">On-track or behind in school?</label>
										<textarea class="form-control" name="EditSchoolOnTrack" rows="4">{$leadDetails.SchoolOnTrack}</textarea>
									</div>
								</div>
								<div class="col-xs-12 col-sm-6">
									<div class="form-group">
										<label class="">Additional help required in school?</label>
										<select class="form-control" name="EditSchoolHelp">
											<option value="">– Select –</option>
											<option {if $leadDetails.SchoolHelp eq 1}selected {/if}value="1">Yes</option>
											<option {if $leadDetails.SchoolHelp eq 0}selected {/if}value="0">No</option>
										</select>
									</div>
								</div>
								<div class="col-xs-12 col-sm-6">
									<div class="form-group">
										<label class="">IEP or 504?</label>
										<select class="form-control" name="EditIEPOr504">
											<option value="">– Select –</option>
											<option {if $leadDetails.IEPOr504 eq 1}selected {/if}value="1">Yes</option>
											<option {if $leadDetails.IEPOr504 eq 0}selected {/if}value="0">No</option>
										</select>
									</div>
								</div>
								<div class="col-xs-12">
									<div class="form-group">
										<label class="">Description of areas requiring help</label>
										<textarea class="form-control" name="EditAreasRequiringHelp" rows="4">{$leadDetails.AreasRequiringHelp}</textarea>
									</div>
								</div>
								<div class="col-xs-12">
									<div class="form-group">
										<label class="">Description/history of being expelled</label>
										<textarea class="form-control" name="EditExpelHistory" rows="4">{$leadDetails.ExpelHistory}</textarea>
									</div>
								</div>
							</div>

							<div class="row">
								<div class="col-xs-12">
									<hr class="mgt15 mgb25" />
								</div>
							</div>

							<div class="row">
								<div class="col-xs-12">
									<div class="form-group">
										<label class="">Description/history of legal issues</label>
										<textarea class="form-control" name="EditLegalDesc" rows="4">{$leadDetails.LegalDesc}</textarea>
									</div>
								</div>
								<div class="col-xs-12 col-sm-6">
									<div class="form-group">
										<label class="">Has court appointment?</label>
										<select class="form-control" name="EditIsCourtOrdered">
											<option value="">– Select –</option>
											<option {if $leadDetails.IsCourtOrdered eq 1}selected {/if}value="1">Yes</option>
											<option {if $leadDetails.IsCourtOrdered eq 0}selected {/if}value="0">No</option>
										</select>
									</div>
								</div>
								<div class="col-xs-12 col-sm-6">
									<div class="form-group">
										<label class="">Next court date</label>
										<input class="text-input form-control" type="date" name="EditNextCourtDate" value="{$leadDetails.NextCourtDate}" />
									</div>
								</div>
								<div class="col-xs-12 col-sm-6">
									<div class="form-group">
										<label class="">Has displayed violence/bullying?</label>
										<select class="form-control" name="EditIsViolent">
											<option value="">– Select –</option>
											<option {if $leadDetails.IsViolent eq 1}selected {/if}value="1">Yes</option>
											<option {if $leadDetails.IsViolent eq 0}selected {/if}value="0">No</option>
										</select>
									</div>
								</div>
								<div class="col-xs-12 col-sm-6">
									<div class="form-group">
										<label class="">Has history of arson?</label>
										<select class="form-control" name="EditArsonHistory">
											<option value="">– Select –</option>
											<option {if $leadDetails.ArsonHistory eq 1}selected {/if}value="1">Yes</option>
											<option {if $leadDetails.ArsonHistory eq 0}selected {/if}value="0">No</option>
										</select>
									</div>
								</div>
								<div class="col-xs-12">
									<div class="form-group">
										<label class="">Description/history of violence</label>
										<textarea class="form-control" name="EditHistoryViolence" rows="4">{$leadDetails.HistoryViolence}</textarea>
									</div>
								</div>
							</div>

							<div class="row">
								<div class="col-xs-12">
									<hr class="mgt15 mgb25" />
								</div>
							</div>

							<div class="row">
								<div class="col-xs-12 col-sm-6">
									<div class="form-group">
										<label class="">Is sexually active?</label>
										<select class="form-control" name="EditIsSexuallyActive">
											<option value="">– Select –</option>
											<option {if $leadDetails.IsSexuallyActive eq 1}selected {/if}value="1">Yes</option>
											<option {if $leadDetails.IsSexuallyActive eq 0}selected {/if}value="0">No</option>
										</select>
									</div>
								</div>
								<div class="col-xs-12 col-sm-6">
									<div class="form-group">
										<label class="">Is viewing pornography?</label>
										<select class="form-control" name="EditInternetHistory">
											<option value="">– Select –</option>
											<option {if $leadDetails.InternetHistory eq 1}selected {/if}value="1">Yes</option>
											<option {if $leadDetails.InternetHistory eq 0}selected {/if}value="0">No</option>
										</select>
									</div>
								</div>
								<div class="col-xs-12">
									<div class="form-group">
										<label class="">Description/history of sexual relationships</label>
										<textarea class="form-control" name="EditRelHistory" rows="4">{$leadDetails.RelHistory}</textarea>
									</div>
								</div>
								<div class="col-xs-12">
									<div class="form-group">
										<label class="">Description/history of sexual deviance</label>
										<textarea class="form-control" name="EditDevianceHistory" rows="4">{$leadDetails.DevianceHistory}</textarea>
									</div>
								</div>
							</div>


							<!-- Save Button -->
							<div class="row">
								<div class="col-md-12">
									<div class="form-group save_btn">
										<button form='EditLead' class="{$ButtonSaveClasses}" type="submit" name="save" value="Save">
											<i class="fa fa-floppy-o"></i> UPDATE/SAVE {$leadDetails.LastName} PATIENT/CHILD PROFILE
										</button>
									</div>
								</div>
							</div>

						</details><!-- /patient/child profile details -->

					</div><!-- /accordion container -->

					{else}<!-- /if $permissions.backlinklms == 0 -->

					<div id="accordion">
						<details class="accordion">
							<summary class="heading">Lead Information</summary>

							<div class="row">
								<div class="col-xs-12 col-sm-6 col-md-6 col-lg-6">
									<div class="form-group">
										<label for="EditFirstName" class="">First Name</label>
										<input form='EditLead' type='text' class='text-input form-control' name='EditFirstName' value='{$leadDetails.FirstName}' />
									</div>
								</div>

								<div class="col-xs-12 col-sm-6 col-md-6 col-lg-6">
									<div class="form-group">
										<label for="EditLastName" class="">Last Name</label>
										<input form='EditLead' type='text' class='text-input form-control' name='EditLastName' value='{$leadDetails.LastName}' />
									</div>
								</div>
							</div>

							<div class="row">
								<div class="col-xs-12 col-sm-6 col-md-6 col-lg-12">
									<div class="form-group">
										<label for="EditCompanyName" class="">Company Name</label>
										<input form='EditLead' type='text' class='text-input form-control' name='EditCompanyName' value='{$leadDetails.CompanyName}' />
									</div>
								</div>
							</div>

							<div class="row">
								<div class="col-md-12 col-lg-12">
									<div class="form-group">
										<label for="EditBestContact" class="">Best time to contact</label>
										<input form='EditLead' type='text' class='text-input form-control' name='EditBestContact' value='{$leadDetails.BestContact}' placeholder='weekdays after 6:00pm' />
									</div>
								</div>
							</div>

							<div class="row">
								<div class="col-xs-12 col-sm-6 col-md-6 col-lg-6">
									<div class="form-group">
										<label for="EditCellPhone" class="">Cell Phone</label>
										<input form='EditLead' type='text' class='text-input form-control' name='EditCellPhone' value='{$leadDetails.CellPhone}' />
									</div>
								</div>

								<div class="col-xs-12 col-sm-6 col-md-6 col-lg-6">
									<div class="form-group">
										<label for="EditHomePhone" class="">Home Phone</label>
										<input form='EditLead' type='text' class='text-input form-control' name='EditHomePhone' value='{$leadDetails.HomePhone}' />
									</div>
								</div>
							</div>

							<div class="row">
								<div class="col-xs-12 col-sm-6 col-md-6 col-lg-12">
									<div class="form-group">
										<label for="EditWorkPhone" class="">Work Phone</label>
										<input form='EditLead' type='text' class='text-input form-control' name='EditWorkPhone' value='{$leadDetails.WorkPhone}' />
									</div>
								</div>
							</div>

							<div class="row">
								<div class="col-xs-12 col-sm-6 col-md-6 col-lg-12">
									<div class="form-group">
										<label for="EditEmailAddress" class="">Email</label>
										<input form='EditLead' type='email' class='text-input form-control' name='EditEmailAddress' value='{$leadDetails.EmailAddress}' />
									</div>
								</div>
							</div>

							<div class="row">
								<div class="col-xs-12 col-sm-6 col-md-6 col-lg-12">
									<div class="form-group">
										<label for="EditShippingAddress1" class="">Street Address</label>
										<input form='EditLead' type='text' class='text-input form-control' name='EditShippingAddress1' value='{$leadDetails.ShippingAddress1}' placeholder='123 Main St' />
									</div>
								</div>
							</div>

							<div class="row">
								<div class="col-xs-12 col-sm-6 col-md-6 col-lg-6">
									<div class="form-group">
										<label for="EditShippingCity" class="">City</label>
										<input form='EditLead' type='text' class='text-input form-control form-inline' name='EditShippingCity' value='{$leadDetails.ShippingCity}' placeholder='San Diego' />
									</div>
								</div>

								<div class="col-xs-12 col-sm-6 col-md-6 col-lg-6">
									<div class="form-group">
										<label for="EditShippingState" class="">State</label>
										<input form='EditLead' type='text' class='text-input form-control form-inline' name='EditShippingState' value='{$leadDetails.ShippingState}' placeholder='CA' />
									</div>
								</div>
							</div>

							<div class="row">
								<div class="col-xs-12 col-sm-6 col-md-6 col-lg-6">
									<div class="form-group">
										<label for="EditShippingZip" class="">Zip Code</label>
										<input form='EditLead' type='text' class='text-input form-control form-inline' name='EditShippingZip' value='{$leadDetails.ShippingZip}' placeholder='94120' />
									</div>
								</div>
							</div>

							<div class="row">
								<div class="col-xs-12 col-sm-6 col-md-6 col-lg-6">
									<div class="form-group">
										<label for="EditShippingCountry" class="">Country</label>
										<input form='EditLead' type='text' class='text-input form-control' name='EditShippingCountry' value='{$leadDetails.ShippingCountry}' placeholder='United States' placeholder='United States' />
									</div>
								</div>
							</div>

							<!-- Unique to permissions.backlinklms == 1 -->
							<div class="row">
								<div class="col-xs-12 col-sm-7 col-md-7 col-lg-7">
									<div class="form-group">
										<label for="EditWebsite" class="">Website</label>
										<input form='EditLead' type='url' class='text-input form-control' name='EditWebsite' value='{$leadDetails.Website}' placeholder='http://www.example.com' />
									</div>
								</div>

								<!-- Unique to permissions.backlinklms == 1 -->
								<div class="col-xs-12 col-sm-5 col-md-5 col-lg-5">
									<div class="form-group">
										<label for="EditIsBacklinked" class="">Have they linked to our site?</label>
										<select form='EditLead' class="form-control" name="EditIsBacklinked">
										<option {if $leadDetails.IsBacklinked == 0}selected{/if} value='0'>No</option>
										<option {if $leadDetails.IsBacklinked == 1}selected{/if} value='1'>Yes</option>
										</select>
									</div>
								</div>
							</div>

						</details><!-- /lead information details -->
					
						<!-- Save Button -->
						<div class="row">
							<div class="col-md-12">
								<div class="form-group save_btn">
									<button form='EditLead' class="{$ButtonSaveClasses}" type="submit" name="save" value="Save">
										<i class="fa fa-floppy-o"></i> SAVE {$leadDetails.FirstName} {$leadDetails.LastName}'S LEAD PROFILE
									</button>
								</div>
							</div>
						</div>

					</div><!-- /accordion container -->

					{/if}<!-- /if $permissions.backlinklms == 1 -->

					<!-- Lead Information -->
					<div class="form-group lead_info source">
						<!-- CampaignName -->
						{if $campaignList|count == 0}{else}
						<label class="">Campaign:
							<i>
							{foreach from=$campaignList item=myCampaign}
							{if $myCampaign.CampaignID == $leadDetails.CampaignID}
							&nbsp;{$myCampaign.CampaignName},&nbsp;
							{/if}
							{/foreach}
							</i>
						</label>
						{/if}
						<!-- LeadSource -->
						{if $leadDetails.LeadSource != ''}
						<label class="">Source:
							<i>&nbsp;{$leadDetails.LeadSource},&nbsp;</i>
						</label>
						{else}{/if}
						
						<!-- CreatedDate -->
						{if $leadDetails.CreatedDate != ''}
						<label class="">Date:
							<i>&nbsp;{$leadDetails.CreatedDate|date_format:'%b %e, %Y'},&nbsp;</i>
						</label>
						{else}{/if}

						<!-- Lead ID -->
						{if $leadDetails.LeadID != ''}
						<label class="">Lead ID:
							<i>&nbsp;{$leadDetails.LeadID}</i>
						</label>
						{else}{/if}
					</div><!-- /lead information -->
						
				</form><!-- /editlead form -->
			</div><!-- /lead details -->
		</div><!-- /main col - lead content -->
	</div><!-- /main row - edit lead -->

	{literal}
	 <script type='text/javascript'>
		$(function() {
			$( "#accordion" ).accordion({
				collapsible: true,
				autoHeight: false,
				heightStyle: "content"
			});
		});
		</script>
	{/literal}

{/strip}

{include file="/core/back/viewleadfieldlist.tpl"}
<div style='position:relative;clear:both;'></div>
{include file="/core/back/viewleadnotelist.tpl"}
{include file="/core/back/viewleadtodolist.tpl"}


{*!------ blocked content ---------

	<!-- initial disposition -->
	<div class="row">
		<div class="col-xs-12 col-sm-6 col-md-6 col-lg-6">
			<div class="form-group">
				<label for="EditInitialDisposition" class="">Source</label>
				<select form='EditLead' class="form-control" name="EditInitialDisposition">
					<option value='0'>None</option>
					{if $leadDetails.InitialDisposition == 1}
					<option {if $leadDetails.InitialDisposition == 1}selected{/if} value='1'>High Priority</option>
					{/if}
					{if $leadDetails.InitialDisposition == 2}
					<option {if $leadDetails.InitialDisposition == 2}selected{/if} value='2'>HPL</option>
					{/if}
					{if $leadDetails.InitialDisposition == 3}
					<option {if $leadDetails.InitialDisposition == 3}selected{/if} value='3'>Low Priority</option>
					{/if}
					<option {if $leadDetails.InitialDisposition == 4}selected{/if} value='4'>Missed Call</option>
					<option {if $leadDetails.InitialDisposition == 5}selected{/if} value='5'>Web-Form</option>
					<option {if $leadDetails.InitialDisposition == 6}selected{/if} value='6'>Phone Call</option>
				</select>
			</div>
		</div>
	</div>
	
	<div class="col-xs-12 col-sm-6 col-md-6 col-lg-6">
		<div class="form-group">
			<label for="EditInitialDisposition" class="">Source</label>
			<select form='EditLead' class="form-control" name="EditInitialDisposition">
				<option value='0'>None</option>
				{if $leadDetails.InitialDisposition == 1}
				<option {if $leadDetails.InitialDisposition == 1}selected{/if} value='1'>High Priority</option>
				{/if}
				{if $leadDetails.InitialDisposition == 2}
				<option {if $leadDetails.InitialDisposition == 2}selected{/if} value='2'>HPL</option>
				{/if}
				{if $leadDetails.InitialDisposition == 3}
				<option {if $leadDetails.InitialDisposition == 3}selected{/if} value='3'>Low Priority</option>
				{/if}
				<option {if $leadDetails.InitialDisposition == 4}selected{/if} value='4'>Missed Call</option>
				<option {if $leadDetails.InitialDisposition == 5}selected{/if} value='5'>Web-Form</option>
				<option {if $leadDetails.InitialDisposition == 6}selected{/if} value='6'>Phone Call</option>
			</select>
		</div>
	</div>

	<!-- demographics -->
	<div class="content-box row" id="demographic">
			<div class="col-md-12">
			<h3 class='mn-subhd-h3'>Demographics</h3>
		</div>
		<div class="content-box-content col-md-12">
			<div id='Demographics'>
				<div xmlns="http://www.w3.org/1999/xhtml" class="pretty-print">
					<iframe class="lead" src="https://api.datafinder.com/qdf.php?k2=cstcc25nksum5fyscehqveld&service=demograph&&d_first={$leadDetails.FirstName}&d_last={$leadDetails.LastName}&d_fulladdr={$leadDetails.ShippingAddress1}&d_city={$leadDetails.ShippingCity}&d_state={$leadDetails.ShippingState}&d_zip={$leadDetails.ShippingZip}&cfg_mc=L,AS;ACSZ&output=xml"></iframe>
				</div>
				<iframe src="https://www.census.gov/2010census/data/embedstate.html?state={$leadDetails.ShippingState}"></iframe>
				<iframe class="zip" src="https://www.therapyinsider.com/api/demographics.php?zip={$leadDetails.ShippingZip}"
				name="therapyinsider Area Data" title="therapyinsider Area Data"></iframe>
			</div>
		</div>
	</div>

---- /end blocked content ----!*}