{include file="custom/back/view_lead_assigned_variables.tpl"}
{strip}

	<form id='ReferLeadForm'>
		<input type='hidden' id='Action' name='Action' value='viewrefer' />
		<input type='hidden' id='LeadID' name='LeadID' value='0' />
	</form>
	<form id='ConvertLeadForm'>
		<input type='hidden' id='Action' name='Action' value='viewconvert' />
		<input type='hidden' id='LeadID' name='LeadID' value='0' />
	</form>
	<div class="content-box row">
		<div class="col-md-12">
			<h3 id='mn-subhd-h3'>Add Lead</h3>
		</div>
		<div class="col-md-12">
			<div class='pos-rel' id='ClientDetails'>
				<form id='AddALeadForm' name='AddALeadForm' onsubmit='return addLead();'>
					<input type='hidden' name='PublisherID' value='0' />
					<input type='hidden' id='IPAddress' name='IPAddress' value='{$IPAddress}' />
					<input type='hidden' id='OrderURL' name='OrderURL' value='{$THEFULLURL}protected/client/' />
					<input type='hidden' name='ClickID' value='0' />
					<input type='hidden' name='ReferCompanyID' value='0' />
					<input type='hidden' name='LandingPageID' value='0' />

					<div class="row">
						<div class="col-md-12">
							<div class="form-group">
								<label for="CampaignID" class="">Where is lead from?</label>
								<select class="form-control" name='CampaignID'>
									{foreach from=$campaignList item=myCampaign}
									<option value='{$myCampaign.CampaignID}'>{$myCampaign.CampaignName}</option>
									{/foreach}
								</select>
							</div>
						</div>
					</div>

					{if $permissions.backlinklms == 1}
					<input type='hidden' name='Status' value='Backlink' />
					{else}
					<div class="row">
						<div class="col-md-12">
							<div class="form-group">
								<label for="Status" class="">Status</label>
								<select class="form-control" name="Status">
									<option value='Active' selected>Active</option>
									{if $leadStatus1 neq ''}<option value='{$leadStatus1}'>{$leadStatus1}</option>{/if}
									{if $leadStatus2 neq ''}<option value='{$leadStatus2}'>{$leadStatus2}</option>{/if}
									{if $leadStatus3 neq ''}<option value='{$leadStatus3}'>{$leadStatus3}</option>{/if}
									{if $leadStatus4 neq ''}<option value='{$leadStatus4}'>{$leadStatus4}</option>{/if}
									{if $leadStatus5 neq ''}<option value='{$leadStatus5}'>{$leadStatus5}</option>{/if}
									{if $leadStatus6 neq ''}<option value='{$leadStatus6}'>{$leadStatus6}</option>{/if}
									{if $leadStatus7 neq ''}<option value='{$leadStatus7}'>{$leadStatus7}</option>{/if}
									{if $leadStatus8 neq ''}<option value='{$leadStatus8}'>{$leadStatus8}</option>{/if}
								</select>
							</div>
						</div>
					</div>
					{/if}

					<div class="row">
						<div class="col-md-12">
							<div class="form-group">
								<label for="BestContact" class="">Best time to contact</label>
								<input type='text' class='text-input form-control' name='BestContact' value='' />
							</div>
						</div>
					</div>

					<div class="row">
						<div class="col-md-12">
							<div class="form-group">
								<label for="FirstName" class="">First Name</label>
								<input type='text' class='text-input form-control' name='FirstName' value='' />
							</div>
						</div>
					</div>

					<div class="row">
						<div class="col-md-12">
							<div class="form-group">
								<label for="LastName" class="">Last Name</label>
								<input type='text' class='text-input form-control' name='LastName' value='' />
							</div>
						</div>
					</div>

					<div class="row">
						<div class="col-md-12">
							<div class="form-group">
								<label for="EmailAddress" class="">Email</label>
								<input type='text' class='text-input form-control' name='EmailAddress' value='' />
							</div>
						</div>
					</div>

					<div class="row">
						<div class="col-md-12">
							<div class="form-group">
								<label for="HomePhone" class="">Home Phone</label>
								<input type='text' class='text-input form-control' name='HomePhone' value='' />
							</div>
						</div>
					</div>

					<div class="row">
						<div class="col-md-12">
							<div class="form-group">
								<label for="ShippingState" class="">State</label>
								<input type='text' class='text-input form-control' name='ShippingState' value='' />
							</div>
						</div>
					</div>

					<div class="row">
						<div class="col-md-12">
							<div class="form-group">
								<label for="CSUserID" class="">Assigned Representative</label>
								<select class="form-control" name="CSUserID">
									<option value='0'>None</option>
									{foreach from=$coUserList item=myUser}
									{if $myUser.IsRep == 1}
									{if $myUser.UserStatus == 'Active'}
									<option value='{$myUser.UserID}'>{$myUser.FirstName} {$myUser.LastName}</option>
									{/if}
									{else}
									{if $permissions.backlinklms == 1}
									{if $myUser.UserID == $userID}
									<option selected value='{$myUser.UserID}'>{$myUser.FirstName} {$myUser.LastName}</option>
									{/if}
									{/if}
									{/if}
									{/foreach}
								</select>
							</div>
						</div>
					</div>
					
					{if $permissions.backlinklms == 1}
					<div class="row">
						<div class="col-md-12">
							<div class="form-group">
								<label for="CompanyName" class="">Company Name</label>
								<input type='text' class='text-input form-control' name='CompanyName' value='' />
							</div>
						</div>
					</div>

					<div class="row">
						<div class="col-md-12">
							<div class="form-group">
								<label for="Website" class="">Website</label>
								<input type='text' class='text-input form-control' name='Website' value='' />
							</div>
						</div>
					</div>

					{else}

					<div class="row">
						<div class="col-md-12">
							<div class="form-group">
								<a onclick='$("#the_pcpro").show();return false;' href='#'>Show Parent/Child Profile</a>
							</div>
						</div>
					</div>
					{/if}

					<span id='the_pcpro' class='disp-n'>
						<div class="col-md-12">
							<h3 id='mn-subhd-h3'>Patient/Child Profile</h3>
						</div>

						<div class="row">
							<div class="col-md-12">
								<div class="form-group">
									<label class="">Name</label>
									<input type='text' class='text-input form-control' name='PatientName' value='' />
								</div>
							</div>
						</div>

						<div class="row">
							<div class="col-md-12">
								<div class="form-group">
									<label class="">Date of Birth</label>
									<input type='text' class='text-input form-control' name='PatientDOB' value='' />
								</div>
							</div>
						</div>

						<div class="row">
							<div class="col-md-12">
								<div class="form-group">
									<label class="">Age</label>
									<select class="form-control" name="PatientAge">
										<option value='0'>--Select Age--</option>
										<option value='8'>8</option>
										<option value='9'>9</option>
										<option value='10'>10</option>
										<option value='11'>11</option>
										<option value='12'>12</option>
										<option value='13'>13</option>
										<option value='14'>14</option>
										<option value='15'>15</option>
										<option value='16'>16</option>
										<option value='17'>17</option>
										<option value='18'>18</option>
										<option value='19'>19</option>
										<option value='20'>20</option>
										<option value='21'>21</option>
										<option value='22'>22</option>
										<option value='23'>23</option>
										<option value='24'>24</option>
										<option value='25'>25</option>
										<option value='26'>26</option>
										<option value='27'>27</option>
										<option value='28'>28</option>
									</select>
								</div>
							</div>
						</div>

						<div class="row">
							<div class="col-md-12">
								<div class="form-group">
									<label class="">Gender</label>
									<input type='text' class='text-input form-control' name='PatientGender' value='' />
								</div>
							</div>
						</div>

						<div class="row">
							<div class="col-md-12">
								<div class="form-group">
									<label class="">Insurance Provider</label>
									<input type='text' class='text-input form-control' name='InsuranceProvider' value='' />
								</div>
							</div>
						</div>

						<div class="row">
							<div class="col-md-12">
								<div class="form-group">
									<label class="">Adopted</label>
									<select class="form-control" name="IsAdopted">
										<option value='0'>No</option>
										<option value='1'>Yes</option>
									</select>
								</div>
							</div>
						</div>

						<div class="row">
							<div class="col-md-12">
								<div class="form-group">
									<label class="">Medications</label>
									<input type='text' class='text-input form-control' name='Medications' value='' />
								</div>
							</div>
						</div>

						<div class="row">
							<div class="col-md-12">
								<div class="form-group">
									<label class="">Diagnosis</label>
									<input type='text' class='text-input form-control' name='Diagnosis' value='' />
								</div>
							</div>
						</div>

						<div class="row">
							<div class="col-md-12">
								<div class="form-group">
									<label class="">Behaviors causing parents to seek help</label>
									<input type='text' class='text-input form-control' name='Behaviors' value='' />
								</div>
							</div>
						</div>

						<div class="row">
							<div class="col-md-12">
								<div class="form-group">
									<label class="">Past Treatments</label>
									<input type='text' class='text-input form-control' name='PastTreatments' value='' />
								</div>
							</div>
						</div>

						<div class="row">
							<div class="col-md-12">
								<div class="form-group">
									<label class="">Childs response to past treatments</label>
									<input type='text' class='text-input form-control' name='TreatmentResponse' value='' />
								</div>
							</div>
						</div>

						<div class="row">
							<div class="col-md-12">
								<div class="form-group">
									<label class="">Past Trauma</label>
									<input type='text' class='text-input form-control' name='PastTrauma' value='' />
								</div>
							</div>
						</div>

						<div class="row">
							<div class="col-md-12">
								<div class="form-group">
									<label class="">Grades/School Performance</label>
									<input type='text' class='text-input form-control' name='Grades' value='' />
								</div>
							</div>
						</div>

						<div class="row">
							<div class="col-md-12">
								<div class="form-group">
									<label class="">Drug or alcohol use</label>
									<select class="form-control" name="IsDrugUse">
										<option value='0'>No</option>
										<option value='1'>Yes</option>
									</select>
								</div>
							</div>
						</div>

						<div class="row">
							<div class="col-md-12">
								<div class="form-group">
									<label class="">Sexually active</label>
									<select class="form-control" name="IsSexuallyActive">
										<option value='0'>No</option>
										<option value='1'>Yes</option>
									</select>
								</div>
							</div>
						</div>

						<div class="row">
							<div class="col-md-12">
								<div class="form-group">
									<label class="">Criminal record/past arrests</label>
									<input type='text' class='text-input form-control' name='CriminalRecord' value='' />
								</div>
							</div>
						</div>

						<div class="col-md-12">
							<h3 id='mn-subhd-h3'>Parent Profile</h3>
						</div>

						<div class="row">
							<div class="col-md-12">
								<div class="form-group">
									<label class="">What do you wish to achieve through treatment?</label>
									<input type='text' class='text-input form-control' name='GoalAchieve' value='' />
								</div>
							</div>
						</div>

						<div class="row">
							<div class="col-md-12">
								<div class="form-group">
									<label class="">Financial Status?</label>
									<input type='text' class='text-input form-control' name='FinancialStatus' value='' />
								</div>
							</div>
						</div>

						<div class="row">
							<div class="col-md-12">
								<div class="form-group">
									<label class="">Do you know the difference in a child right and parent right state?</label>
									<select class="form-control" name="KnowChildRight">
										<option value='0'>No</option>
										<option value='1'>Yes</option>
									</select>
								</div>
							</div>
						</div>

						<div class="row">
							<div class="col-md-12">
								<div class="form-group">
									<label class="">Comments</label>
									<textarea class='text-input form-control' name='comments' ></textarea>
								</div>
							</div>
						</div>

					</span>

					<div class="row">
						<div class="col-md-12">
							<div class="form-group">
								<button class='btn btn-warning mgt10 pull-left' type='submit' name='Go' value='Save'>SAVE</button>
							</div>
						</div>
					</div>

				</form>

			</div>
		</div>
	</div>
{/strip}

{*!------ blocked content ---------

	<div class="row">
		<div class="col-md-12">
			<div class="form-group">
				<label for="InitialDisposition" class="">Source</label>
				<select class="form-control" name="InitialDisposition">
					<option value='6'>Phone Call</option>
					<option value='4'>Missed Call</option>
					<option value='5'>Form Fill</option>
				</select>
			</div>
		</div>
	</div>

	<div class="row">
		<div class="col-md-12">
			<div class="form-group">
				<label for="CompanyName" class="">Company Name</label>
				<input type='text' class='text-input form-control' name='CompanyName' value='' />
			</div>
		</div>
	</div>

	<div class="row">
		<div class="col-md-12">
			<div class="form-group">
				<label for="ShippingAddress1" class="">Address</label>
				<input type='text' class='text-input form-control' name='ShippingAddress1' value='' />
			</div>
		</div>
	</div>

	<div class="row">
		<div class="col-md-12">
			<div class="form-group">
				<label for="ShippingCity" class="">City</label>
				<input type='text' class='text-input form-control' name='ShippingCity' value='' />
			</div>
		</div>
	</div>

	<div class="row">
		<div class="col-md-12">
			<div class="form-group">
				<label for="ShippingZip" class="">Zip</label>
				<input type='text' class='text-input form-control' name='ShippingZip' value='' />
			</div>
		</div>
	</div>

	<div class="row">
		<div class="col-md-12">
			<div class="form-group">
				<label for="ShippingCountry" class="">Country</label>
				<input type='text' class='text-input form-control' name='ShippingCountry' value='US' />
			</div>
		</div>
	</div>

	<div class="row">
		<div class="col-md-12">
			<div class="form-group">
				<label class="">Has the child had violent behavior/bullying?</label>
				<select class="form-control" name="IsViolent">
					<option value='0'>No</option>
					<option value='1'>Yes</option>
				</select>
			</div>
		</div>
	</div>

	<div class="row">
		<div class="col-md-12">
			<div class="form-group">
				<label class="">Is the child court ordered?</label>
				<select class="form-control" name="IsCourtOrdered">
					<option value='0'>No</option>
					<option value='1'>Yes</option>
				</select>
			</div>
		</div>
	</div>

	<div class="row">
		<div class="col-md-12">
			<div class="form-group">
				<label class="">If so when is the next court date and do you need a plan in place by that date</label>
				<input type='text' class='text-input form-control' name='NextCourtDate' value='' />
			</div>
		</div>
	</div>

	<div class="row">
		<div class="col-md-12">
			<div class="form-group">
				<label class="">Are both parents involved? Who has parental rights to send child?</label>
				<input type='text' class='text-input form-control' name='BothParents' value='' />
			</div>
		</div>
	</div>

	<div class="row">
		<div class="col-md-12">
			<div class="form-group">
				<label class="">What type of treatment would you like to see your child in?</label>
				<input type='text' class='text-input form-control' name='DesiredTreatment' value='' />
			</div>
		</div>
	</div>

	<div class="row">
		<div class="col-md-12">
			<div class="form-group">
				<label class="">Are you looking for a gender specific program?</label>
				<select class="form-control" name="GenderSpecific">
					<option value='0'>No</option>
					<option value='1'>Yes</option>
				</select>
			</div>
		</div>
	</div>

	<div class="row">
		<div class="col-md-12">
			<div class="form-group">
				<label class="">Are you concerned if the program is a Christian based program?</label>
				<select class="form-control" name="ChristianProgram">
					<option value='0'>No</option>
					<option value='1'>Yes</option>
				</select>
			</div>
		</div>
	</div>

---- /end blocked content ----!*}