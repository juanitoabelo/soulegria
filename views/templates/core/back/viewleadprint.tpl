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
            <i>{$leadDetails.PatientName}</i><br />
            <i>
              <!-- Patient Attributes -->
              {if $leadDetails.PatientGender != ''}{$leadDetails.PatientGender}, age{else}Age{/if} {if $leadDetails.PatientAge >= 1}{$leadDetails.PatientAge}, {else}n/a, {/if}{if $leadDetails.IsAdopted == 1}adopted{else}not adopted{/if}<br />
              {if $leadDetails.IsDrugUse == 1}<i class="clr-danger">Drugs/alcohol</i>{else}<i class="clr-success">No drugs/alcohol</i>{/if}, {if $leadDetails.IsSexuallyActive == 1}<i class="clr-danger">sexually active</i>{else}<i class="clr-success">not sexually active</i>{/if},<br />
              {if $leadDetails.IsViolent == 1}<i class="clr-danger">Displayed violence</i>{else}<i class="clr-success">Not displayed violence</i>{/if}, {if $leadDetails.IsCourtOrdered == 1}<i class="clr-danger">court ordered</i>{else}<i class="clr-success">not court ordered</i>{/if}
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
              <option value='Active' {if $leadDetails.Status == 'Active'}SELECTED{/if}>Active</option>
              <option value='Assigned' {if $leadDetails.Status == 'Assigned'}SELECTED{/if}>Assigned</option>
              <option value='Prospect' {if $leadDetails.Status == 'Prospect'}SELECTED{/if}>Prospect</option>
              <option value='Applicant' {if $leadDetails.Status == 'Applicant'}SELECTED{/if}>Applicant</option>
              <option value='Enrolled' {if $leadDetails.Status == 'Enrolled'}SELECTED{/if}>Enrolled</option>
              <option value='Buyer' {if $leadDetails.Status == 'Buyer'}SELECTED{/if}>Buyer</option>
              <option value='Filed' {if $leadDetails.Status == 'Filed'}SELECTED{/if}>Filed</option>
              <option value='Deactivated' {if $leadDetails.Status == 'Deactivated'}SELECTED{/if}>Deactivated</option>
              <option value='Referred' {if $leadDetails.Status == 'Referred'}SELECTED{/if}>Referred</option>
              </select>
            </div>
          </div><!-- /col -->
          
          <div class="col-xs-6 col-sm-4">
            <div class="form-group">
              <label for="EditDisposition" class="">Disposition</label>
              <select form='EditLead' class="form-control" name="EditDisposition">
                <option value='0'>None</option>
                <option {if $leadDetails.Disposition == 1}SELECTED{/if} value='1'>High Priority</option>
                <option {if $leadDetails.Disposition == 2}SELECTED{/if} value='2'>HPL</option>
                <option {if $leadDetails.Disposition == 3}SELECTED{/if} value='3'>Low Priority</option>
                {if $leadDetails.Disposition == 4}
                <option {if $leadDetails.Disposition == 4}SELECTED{/if} value='4'>Missed Call</option>
                {/if}
                {if $leadDetails.Disposition == 5}
                <option {if $leadDetails.Disposition == 5}SELECTED{/if} value='5'>Web-Form</option>
                {/if}
                {if $leadDetails.Disposition == 6}
                <option {if $leadDetails.Disposition == 6}SELECTED{/if} value='6'>Phone Call</option>
                {/if}
                <option {if $leadDetails.Disposition == 7}SELECTED{/if} value='7'>YOQ</option>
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
                <option {if $myUser.UserID == $leadDetails.CSUserID}SELECTED{/if} value='{$myUser.UserID}'>
                {$myUser.FirstName} {$myUser.LastName}
                </option>
                {/if}
                {elseif $myUser.UserID == $leadDetails.CSUserID}
                <option {if $myUser.UserID == $leadDetails.CSUserID}SELECTED{/if} value='{$myUser.UserID}'>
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
                <option {if $myUser.UserID == $leadDetails.CloseUserID}SELECTED{/if} value='{$myUser.UserID}'>
                {$myUser.FirstName} {$myUser.LastName}
                </option>
                {/if}
                {elseif $myUser.UserID == $leadDetails.CloseUserID}
                <option {if $myUser.UserID == $leadDetails.CloseUserID}SELECTED{/if} value='{$myUser.UserID}'>
                {$myUser.FirstName} {$myUser.LastName}
                </option>
                {/if}
                {/foreach}
              </select>
            </div>
          </div><!-- /col -->
          <div class="hidden-xs col-sm-2"></div>
        </div><!-- /row -->
        {*
        <!-- Refer/Convert Lead Buttons -->
        <button form='ReferLeadForm' class='btn btn-primary'
          onclick='return doHelper("ReferLeadForm","Lead","outer_content",1,"",0);'>
          <i class="fa fa-paper-plane-o"></i> Refer {$leadDetails.FirstName}
        </button>

        <button form='ConvertLeadForm' class='btn btn-primary'
          onclick='return doHelper("ConvertLeadForm","Lead","outer_content",1,"",0);'>
          <i class="fa fa-share-square-o"></i> Convert {$leadDetails.FirstName}
        </button>
        *}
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
          <details class="accordion" open>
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
                  <input form='EditLead' type='text' class='text-input form-control' name='EditShippingCountry' value='{$leadDetails.ShippingCountry}' placeholder='United States' />
                </div>
              </div>
            </div>

            <!-- Unique to permissions.backlinklms == 0 -->
            <div class="row">
              <div class="col-xs-12 col-sm-6 col-md-6 col-lg-6">
                <div class="form-group">
                  <label for="EditInsuranceType" class="">Insurance Type</label>
                  <input form='EditLead' type='text' class='text-input form-control' name='EditInsuranceType' value='{$leadDetails.InsuranceType}' />
                </div>
              </div>
              
              <!-- Unique to permissions.backlinklms == 0 -->
              <div class="col-xs-12 col-sm-6 col-md-6 col-lg-6">
                <div class="form-group">
                  <label for="EditInsuranceProvider" class="">Insurance Company</label>
                  <input form='EditLead' type='text' class='text-input form-control' name='EditInsuranceProvider' value='{$leadDetails.InsuranceProvider}' />
                </div>
              </div>
            </div>

            <div class="row">
              <div class="col-xs-12 col-sm-6 col-md-6 col-lg-6">
                <div class="form-group">
                  <label for="EditInitialDisposition" class="">Source</label>
                  <select form='EditLead' class="form-control" name="EditInitialDisposition">
                    <option value='0'>None</option>
                    {if $leadDetails.InitialDisposition == 1}
                    <option {if $leadDetails.InitialDisposition == 1}SELECTED{/if} value='1'>High Priority</option>
                    {/if}
                    {if $leadDetails.InitialDisposition == 2}
                    <option {if $leadDetails.InitialDisposition == 2}SELECTED{/if} value='2'>HPL</option>
                    {/if}
                    {if $leadDetails.InitialDisposition == 3}
                    <option {if $leadDetails.InitialDisposition == 3}SELECTED{/if} value='3'>Low Priority</option>
                    {/if}
                    <option {if $leadDetails.InitialDisposition == 4}SELECTED{/if} value='4'>Missed Call</option>
                    <option {if $leadDetails.InitialDisposition == 5}SELECTED{/if} value='5'>Web-Form</option>
                    <option {if $leadDetails.InitialDisposition == 6}SELECTED{/if} value='6'>Phone Call</option>
                  </select>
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
          <details class="accordion" open>
            <summary class="heading">Patient/Child Profile</summary>

            <div class="row">
              <div class="col-xs-12 col-sm-6 col-md-6 col-lg-6">
                <div class="form-group">
                  <label for="EditPatientName" class="">Full Name</label>
                  <input form='EditLead' type='text' class='text-input form-control' name='EditPatientName' value='{$leadDetails.PatientName}' placeholder='Child&rsquo;s Name' />
                </div>
              </div>

              <div class="col-xs-12 col-sm-6 col-md-6 col-lg-6">
                <div class="form-group">
                  <label for="EditPatientDOB" class="">Date of Birth</label>
                  <input form='EditLead' type='date' class='text-input form-control' name='EditPatientDOB' value='{$leadDetails.PatientDOB}' />
                </div>
              </div>
            </div>

            <div class="row">
              <div class="col-xs-12 col-sm-6 col-md-6 col-lg-6">
                <div class="form-group">
                  <label for="EditPatientAge" class="">Age</label>
                  <select form='EditLead' class="form-control" name="EditPatientAge">
                    <option value='{$leadDetails.PatientAge}'>{$leadDetails.PatientAge}</option>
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

              <div class="col-xs-12 col-sm-6 col-md-6 col-lg-6">
                <div class="form-group">
                  <label for="EditPatientGender" class="">Gender</label>
                  <select form='EditLead' class="form-control" name="EditPatientGender">
                    <option value=''></option>
                    <option {if $leadDetails.PatientGender == 'Male'}SELECTED{/if} value='Male'>Male</option>
                    <option {if $leadDetails.PatientGender == 'Female'}SELECTED{/if} value='Female'>Female</option>
                    <option {if $leadDetails.PatientGender == 'Transgender'}SELECTED{/if} value='Transgender'>Transgender</option>
                  </select>
                </div>
              </div>
            </div>

            <div class="row">
              <div class="col-xs-12 col-sm-6 col-md-6 col-lg-12">
                <div class="form-group">
                  <label for="EditIsAdopted" class="">Adopted</label>
                  <select form='EditLead' class="form-control" name="EditIsAdopted">
                  <option {if $leadDetails.IsAdopted == 0}SELECTED{/if} value='0'>No</option>
                  <option {if $leadDetails.IsAdopted == 1}SELECTED{/if} value='1'>Yes</option>
                  </select>
                </div>
              </div>
            </div>

            <div class="row">
              <div class="col-md-12 col-lg-12">
                <div class="form-group">
                  <label for="EditInsuranceProvider" class="">Insurance Provider</label>
                  <input form='EditLead' type='text' class='text-input form-control' name='EditInsuranceProvider' value='{$leadDetails.InsuranceProvider}' placeholder='{$leadDetails.InsuranceProvider}' />
                </div>
              </div>
            </div>

            <div class="row">
              <div class="col-md-12 col-lg-12">
                <div class="form-group">
                  <label for="EditMedications" class="">Medications</label>
                  <input form='EditLead' type='text' class='text-input form-control' name='EditMedications' value='{$leadDetails.Medications}' />
                </div>
              </div>
            </div>

            <div class="row">
              <div class="col-md-12 col-lg-12">
                <div class="form-group">
                  <label for="EditDiagnosis" class="">Diagnosis</label>
                  <input form='EditLead' type='text' class='text-input form-control' name='EditDiagnosis' value='{$leadDetails.Diagnosis}' />
                </div>
              </div>
            </div>

            <div class="row">
              <div class="col-md-12 col-lg-12">
                <div class="form-group">
                  <label for="EditBehaviors" class="">Behaviors causing parents to seek help</label>
                  <textarea form="EditLead" class="form-control" name="EditBehaviors">{$leadDetails.Behaviors}</textarea>
                </div>
              </div>
            </div>

            <div class="row">
              <div class="col-md-12 col-lg-12">
                <div class="form-group">
                  <label for="EditPastTreatments" class="">Past Treatments</label>
                  <textarea form="EditLead" class="form-control" name="EditPastTreatments">{$leadDetails.PastTreatments}</textarea>
                </div>
              </div>
            </div>

            <div class="row">
              <div class="col-md-12 col-lg-12">
                <div class="form-group">
                  <label for="EditTreatmentResponse" class="">Childs response to past treatments</label>
                  <textarea form="EditLead" class="form-control" name="EditTreatmentResponse">{$leadDetails.TreatmentResponse}</textarea>
                </div>
              </div>
            </div>

            <div class="row">
              <div class="col-md-12 col-lg-12">
                <div class="form-group">
                  <label for="EditGrades" class="">Grades/School Performance</label>
                  <textarea form="EditLead" class="form-control" name="EditGrades">{$leadDetails.Grades}</textarea>
                </div>
              </div>
            </div>

            <div class="row">
              <div class="col-xs-12 col-sm-6 col-md-6 col-lg-6">
                <div class="form-group">
                  <label for="EditIsDrugUse" class="">Drug or alcohol use?</label>
                  <select form='EditLead' class="form-control" name="EditIsDrugUse">
                  <option {if $leadDetails.IsDrugUse == 0}SELECTED{/if} value='0'>No</option>
                  <option {if $leadDetails.IsDrugUse == 1}SELECTED{/if} value='1'>Yes</option>
                  </select>
                </div>
              </div>

              <div class="col-xs-12 col-sm-6 col-md-6 col-lg-6">
                <div class="form-group">
                  <label for="EditIsSexuallyActive" class="">Sexually active?</label>
                  <select form='EditLead' class="form-control" name="EditIsSexuallyActive">
                  <option {if $leadDetails.IsSexuallyActive == 0}SELECTED{/if} value='0'>No</option>
                  <option {if $leadDetails.IsSexuallyActive == 1}SELECTED{/if} value='1'>Yes</option>
                  </select>
                </div>
              </div>
            </div>

            <div class="row">
              <div class="col-xs-12 col-sm-6 col-md-6 col-lg-6">
                <div class="form-group">
                  <label for="EditIsViolent" class="">Has child displayed violence/bullying?</label>
                  <select form='EditLead' class="form-control" name="EditIsViolent">
                  <option {if $leadDetails.IsViolent == 0}SELECTED{/if} value='0'>No</option>
                  <option {if $leadDetails.IsViolent == 1}SELECTED{/if} value='1'>Yes</option>
                  </select>
                </div>
              </div>

              <div class="col-xs-12 col-sm-6 col-md-6 col-lg-6">
                <div class="form-group">
                  <label for="EditIsCourtOrdered" class="">Is the child court ordered?</label>
                  <select form='EditLead' class="form-control" name="EditIsCourtOrdered">
                  <option {if $leadDetails.IsCourtOrdered == 0}SELECTED{/if} value='0'>No</option>
                  <option {if $leadDetails.IsCourtOrdered == 1}SELECTED{/if} value='1'>Yes</option>
                  </select>
                </div>
              </div>
            </div>

            <div class="row">
              <div class="col-md-12 col-lg-12">
                <div class="form-group">
                  <label for="EditCriminalRecord" class="">Criminal record/past arrests</label>
                  <textarea form="EditLead" class="form-control" name="EditCriminalRecord">{$leadDetails.CriminalRecord}</textarea>
                </div>
              </div>
            </div>

            <div class="row">
              <div class="col-md-12 col-lg-12">
                <div class="form-group">
                  <label for="EditNextCourtDate" class="">If so, when is the next court date?</label>
                  <input form='EditLead' type='date' class='text-input form-control' name='EditNextCourtDate' value='{$leadDetails.NextCourtDate}' />
                </div>
              </div>
            </div><!--/patient/child profile -->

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


          <!--=== BEGIN PARENT PROFILE ===-->
          <details class="accordion" open>
            <summary class="heading">Parent Profile</summary>

            <div class="row">
              <div class="col-md-12 col-lg-12">
                <div class="form-group">
                  <label for="EditGoalAchieve" class="">What do you wish to achieve through treatment?</label>
                  <textarea form="EditLead" class="form-control" name="EditGoalAchieve">{$leadDetails.GoalAchieve}</textarea>
                </div>
              </div>
            </div>

            <div class="row">
              <div class="col-md-12 col-lg-12">
                <div class="form-group">
                  <label for="EditBothParents" class="">Are both parents involved? Who has parental rights to send child?</label>
                  <textarea form="EditLead" class="form-control" name="EditBothParents">{$leadDetails.BothParents}</textarea>
                </div>
              </div>
            </div>

            <div class="row">
              <div class="col-md-12 col-lg-12">
                <div class="form-group">
                  <label for="EditDesiredTreatment" class="">What type of treatment would you like to see your child receive?</label>
                  <textarea form="EditLead" class="form-control" name="EditDesiredTreatment">{$leadDetails.DesiredTreatment}</textarea>
                </div>
              </div>
            </div>

            <div class="row">
              <div class="col-md-12 col-lg-12">
                <div class="form-group">
                  <label for="EditFinancialStatus" class="">Financial Status?</label>
                  <input form='EditLead' type='text' class='text-input form-control' name='EditFinancialStatus' value='{$leadDetails.FinancialStatus}' />
                </div>
              </div>
            </div>

            <div class="row">
              <div class="col-md-12 col-lg-12">
                <div class="form-group">
                  <label for="EditKnowChildRight" class="">Do you know the difference between a 'children's rights' state vs a 'parental rights' state?</label>
                  <select form='EditLead' class="form-control" name="EditKnowChildRight">
                  <option {if $leadDetails.KnowChildRight == 0}SELECTED{/if} value='0'>No</option>
                  <option {if $leadDetails.KnowChildRight == 1}SELECTED{/if} value='1'>Yes</option>
                  </select>
                </div>
              </div>
            </div>

            <div class="row">
              <div class="col-xs-12 col-sm-6 col-md-6 col-lg-6">
                <div class="form-group">
                  <label for="EditGenderSpecific" class="">Gender specific program?</label>
                  <select form='EditLead' class="form-control" name="EditGenderSpecific">
                  <option {if $leadDetails.GenderSpecific == 0}SELECTED{/if} value='0'>No</option>
                  <option {if $leadDetails.GenderSpecific == 1}SELECTED{/if} value='1'>Yes</option>
                  </select>
                </div>
              </div>

              <div class="col-xs-12 col-sm-6 col-md-6 col-lg-6">
                <div class="form-group">
                  <label for="EditChristianProgram" class="">Christian based program?</label>
                  <select form='EditLead' class="form-control" name="EditChristianProgram">
                  <option {if $leadDetails.ChristianProgram == 0}SELECTED{/if} value='0'>No</option>
                  <option {if $leadDetails.ChristianProgram == 1}SELECTED{/if} value='1'>Yes</option>
                  </select>
                </div>
              </div>
            </div><!--/parent profile -->

            <!-- Save Button -->
            <div class="row">
              <div class="col-md-12">
                <div class="form-group save_btn">
                  <button form='EditLead' class="{$ButtonSaveClasses}" type="submit" name="save" value="Save">
                    <i class="fa fa-floppy-o"></i> UPDATE/SAVE {$leadDetails.LastName} PARENT PROFILE
                  </button>
                </div>
              </div>
            </div>

          </details><!-- /parent profile details -->

        </div><!-- /accordion container -->

        {else}<!-- /if $permissions.backlinklms == 0 -->

        <div id="accordion">
          <details class="accordion" open>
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
                  <option {if $leadDetails.IsBacklinked == 0}SELECTED{/if} value='0'>No</option>
                  <option {if $leadDetails.IsBacklinked == 1}SELECTED{/if} value='1'>Yes</option>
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
                  <option {if $leadDetails.InitialDisposition == 1}SELECTED{/if} value='1'>High Priority</option>
                  {/if}
                  {if $leadDetails.InitialDisposition == 2}
                  <option {if $leadDetails.InitialDisposition == 2}SELECTED{/if} value='2'>HPL</option>
                  {/if}
                  {if $leadDetails.InitialDisposition == 3}
                  <option {if $leadDetails.InitialDisposition == 3}SELECTED{/if} value='3'>Low Priority</option>
                  {/if}
                  <option {if $leadDetails.InitialDisposition == 4}SELECTED{/if} value='4'>Missed Call</option>
                  <option {if $leadDetails.InitialDisposition == 5}SELECTED{/if} value='5'>Web-Form</option>
                  <option {if $leadDetails.InitialDisposition == 6}SELECTED{/if} value='6'>Phone Call</option>
                </select>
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
          <label form="EditLead" for="CampaignID" class="">Campaign:
            <i>
            {foreach from=$campaignList item=myCampaign}
            {if $myCampaign.CampaignID == $leadDetails.CampaignID}
            {$myCampaign.CampaignName},&nbsp;
            {/if}
            {/foreach}
            </i>
          </label>
          {/if}
          <!-- LeadSource -->
          {if $leadDetails.LeadSource != ''}
          <label form="EditLead" for="LeadSource" class="">Source:
            <i>{$leadDetails.LeadSource},&nbsp;</i>
          </label>
          {else}{/if}
          
          <!-- CreatedDate -->
          {if $leadDetails.CreatedDate != ''}
          <label form="EditLead" for="CreatedDate" class="">Signup Date:
            <i>{$leadDetails.CreatedDate|date_format:'%b %e, %Y %l:%M%p'},&nbsp;</i>
          </label>
          {else}{/if}
          
          <!-- LastModifiedDate -->
          {if $leadDetails.LastModifiedDate != ''}
          <label form="EditLead" for="LastModifiedDate" class="">Modified Date:
            <i>{$leadDetails.LastModifiedDate|date_format:'%b %e, %Y %l:%M%p'},&nbsp;</i>
          </label>
          {else}{/if}
          
          <!-- IPAddress -->
          {if $leadDetails.IPAddress != ''}
          <label form="EditLead" for="IPAddress" class="">IP Address:
            <i>{$leadDetails.IPAddress}</i>
          </label>
          {else}{/if}
        </div><!-- /lead information -->
          
      </form><!-- /editlead form -->
    </div><!-- /lead details -->
  </div><!-- /main col - lead content -->
</div><!-- /main row - edit lead -->

{include file="/core/back/viewleadfieldlist.tpl"}
<div style='position:relative;clear:both;'></div>
{include file="/core/back/viewleadnotelist.tpl"}
{include file="/core/back/viewleadtodolist.tpl"}

{*
<!--=== DEMOGRAPHICS ===-->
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
*}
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