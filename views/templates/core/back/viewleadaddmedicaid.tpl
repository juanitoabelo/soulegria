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
				<input type='hidden' name='InsuranceProvider' value='Medicaid' />
				<input type='hidden' name='InsuranceType' value='Medicaid' />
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
				<div class="row">
					<div class="col-md-12">
						<div class="form-group">
							<label for="Status" class="">Status</label>
							<select class="form-control" name="Status">
								<option value='Active' SELECTED>Active</option>
								<option value='Assigned'>Assigned</option>
								<option value='Prospect'>Prospect</option>
								<option value='Applicant'>Applicant</option>
								<option value='Enrolled'>Enrolled</option>
								<option value='Buyer'>Buyer</option>
								<option value='Filed'>Filed</option>
								<option value='Deactivated'>Deactivated</option>
								<option value='Referred'>Referred</option>
							</select>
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
								<option SELECTED value='{$myUser.UserID}'>{$myUser.FirstName} {$myUser.LastName}</option>
								{/if}
								{/if}
								{/if}
								{/foreach}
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