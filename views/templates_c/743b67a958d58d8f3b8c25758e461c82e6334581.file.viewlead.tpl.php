<?php /* Smarty version Smarty3-RC3, created on 2019-05-02 13:05:40
         compiled from "/var/www/html/cdp/views/templates//core/back/viewlead.tpl" */ ?>
<?php /*%%SmartyHeaderCode:20603719925ccb3f8429ce18-70727316%%*/if(!defined('SMARTY_DIR')) exit('no direct access allowed');
$_smarty_tpl->decodeProperties(array (
  'file_dependency' => 
  array (
    '743b67a958d58d8f3b8c25758e461c82e6334581' => 
    array (
      0 => '/var/www/html/cdp/views/templates//core/back/viewlead.tpl',
      1 => 1554925899,
    ),
  ),
  'nocache_hash' => '20603719925ccb3f8429ce18-70727316',
  'function' => 
  array (
  ),
  'has_nocache_code' => false,
)); /*/%%SmartyHeaderCode%%*/?>
<?php if (!is_callable('smarty_modifier_date_format')) include '/var/www/html/cdp/views/libs/plugins/modifier.date_format.php';
?><!--=== EDIT LEAD PAGE ===-->
<form id='ReferLeadForm'>
	<input type='hidden' id='Action' name='Action' value='viewrefer' />
	<input type='hidden' id='LeadID' name='LeadID' value='<?php echo $_smarty_tpl->getVariable('leadDetails')->value['LeadID'];?>
' />
</form>
<form id='ConvertLeadForm'>
	<input type='hidden' id='Action' name='Action' value='viewconvert' />
	<input type='hidden' id='LeadID' name='LeadID' value='<?php echo $_smarty_tpl->getVariable('leadDetails')->value['LeadID'];?>
' />
</form>
<form id='MergeLeadForm'>
	<input type='hidden' id='Action' name='Action' value='domerge' />
	<input type='hidden' id='LeadID' name='LeadID' value='<?php echo $_smarty_tpl->getVariable('leadDetails')->value['LeadID'];?>
' />
	<input type='hidden' id='FromLeadID' name='FromLeadID' value='0' />
</form>

<!-- Begin Edit Lead -->
<div class="content-box row">

  <!-- Lead Header -->
  <header class="col-md-12 col-lg-8">
    <div class="row">
      <!-- Back Button -->
      <div class="col-md-12 back_btn">
        <span class='btn btn-outline-primary'>
          <a href='<?php echo $_smarty_tpl->getVariable('THEFULLURL')->value;?>
protected/lead/&back=1' title='Go back to lead search'><i class="fa fa-arrow-left"></i></a>
          <a href='<?php echo $_smarty_tpl->getVariable('THEFULLURL')->value;?>
protected/lead/&back=1' title='Go back to lead search'>Back</a>
        </span>
      </div><!-- /col -->
    </div><!-- /col -->

    <!-- Header Components -->
    <div class="row">
      <div class="col-md-12 head_wrap">
        <h3 class='mn-subhd-h3'>View/Edit: <?php echo $_smarty_tpl->getVariable('leadDetails')->value['FirstName'];?>
 <?php echo $_smarty_tpl->getVariable('leadDetails')->value['LastName'];?>
</h3>

        <!-- PatientName -->
        <?php if ($_smarty_tpl->getVariable('leadDetails')->value['PatientName']!=''){?>
        <div class="form-group lead_info">
          <label form="EditLead" class="">Child:
            <i><?php echo $_smarty_tpl->getVariable('leadDetails')->value['PatientName'];?>
</i><br />
            <i>
              <!-- Patient Attributes -->
              <?php if ($_smarty_tpl->getVariable('leadDetails')->value['PatientGender']!=''){?><?php echo $_smarty_tpl->getVariable('leadDetails')->value['PatientGender'];?>
, age<?php }else{ ?>Age<?php }?> <?php if ($_smarty_tpl->getVariable('leadDetails')->value['PatientAge']>=1){?><?php echo $_smarty_tpl->getVariable('leadDetails')->value['PatientAge'];?>
, <?php }else{ ?>n/a, <?php }?><?php if ($_smarty_tpl->getVariable('leadDetails')->value['IsAdopted']==1){?>adopted<?php }else{ ?>not adopted<?php }?><br />
              <?php if ($_smarty_tpl->getVariable('leadDetails')->value['IsDrugUse']==1){?><i class="clr-danger">Drugs/alcohol</i><?php }else{ ?><i class="clr-success">No drugs/alcohol</i><?php }?>, <?php if ($_smarty_tpl->getVariable('leadDetails')->value['IsSexuallyActive']==1){?><i class="clr-danger">sexually active</i><?php }else{ ?><i class="clr-success">not sexually active</i><?php }?>,<br />
              <?php if ($_smarty_tpl->getVariable('leadDetails')->value['IsViolent']==1){?><i class="clr-danger">Displayed violence</i><?php }else{ ?><i class="clr-success">Not displayed violence</i><?php }?>, <?php if ($_smarty_tpl->getVariable('leadDetails')->value['IsCourtOrdered']==1){?><i class="clr-danger">court ordered</i><?php }else{ ?><i class="clr-success">not court ordered</i><?php }?>
            </i>
          </label>
        </div>
        <?php }else{ ?><?php }?>

        <!-- Lead Status -->
        <div class="row status">
          <div class="hidden-xs col-sm-2"></div>
          <div class="col-xs-6 col-sm-4">
            <div class="form-group">
              <label form="EditLead" for="EditStatus" class="">Status:</label>
              <select form='EditLead' class="form-control" name="EditStatus">
              <option value='Active' <?php if ($_smarty_tpl->getVariable('leadDetails')->value['Status']=='Active'){?>SELECTED<?php }?>>Active</option>
              <option value='Assigned' <?php if ($_smarty_tpl->getVariable('leadDetails')->value['Status']=='Assigned'){?>SELECTED<?php }?>>Assigned</option>
              <option value='Prospect' <?php if ($_smarty_tpl->getVariable('leadDetails')->value['Status']=='Prospect'){?>SELECTED<?php }?>>Prospect</option>
              <option value='Applicant' <?php if ($_smarty_tpl->getVariable('leadDetails')->value['Status']=='Applicant'){?>SELECTED<?php }?>>Applicant</option>
              <option value='Enrolled' <?php if ($_smarty_tpl->getVariable('leadDetails')->value['Status']=='Enrolled'){?>SELECTED<?php }?>>Enrolled</option>
              <option value='Buyer' <?php if ($_smarty_tpl->getVariable('leadDetails')->value['Status']=='Buyer'){?>SELECTED<?php }?>>Buyer</option>
              <option value='Filed' <?php if ($_smarty_tpl->getVariable('leadDetails')->value['Status']=='Filed'){?>SELECTED<?php }?>>Filed</option>
              <option value='Deactivated' <?php if ($_smarty_tpl->getVariable('leadDetails')->value['Status']=='Deactivated'){?>SELECTED<?php }?>>Deactivated</option>
              <option value='Referred' <?php if ($_smarty_tpl->getVariable('leadDetails')->value['Status']=='Referred'){?>SELECTED<?php }?>>Referred</option>
              </select>
            </div>
          </div><!-- /col -->
          
          <div class="col-xs-6 col-sm-4">
            <div class="form-group">
              <label for="EditDisposition" class="">Disposition</label>
              <select form='EditLead' class="form-control" name="EditDisposition">
                <option value='0'>None</option>
                <option <?php if ($_smarty_tpl->getVariable('leadDetails')->value['Disposition']==1){?>SELECTED<?php }?> value='1'>High Priority</option>
                <option <?php if ($_smarty_tpl->getVariable('leadDetails')->value['Disposition']==2){?>SELECTED<?php }?> value='2'>HPL</option>
                <option <?php if ($_smarty_tpl->getVariable('leadDetails')->value['Disposition']==3){?>SELECTED<?php }?> value='3'>Low Priority</option>
                <?php if ($_smarty_tpl->getVariable('leadDetails')->value['Disposition']==4){?>
                <option <?php if ($_smarty_tpl->getVariable('leadDetails')->value['Disposition']==4){?>SELECTED<?php }?> value='4'>Missed Call</option>
                <?php }?>
                <?php if ($_smarty_tpl->getVariable('leadDetails')->value['Disposition']==5){?>
                <option <?php if ($_smarty_tpl->getVariable('leadDetails')->value['Disposition']==5){?>SELECTED<?php }?> value='5'>Web-Form</option>
                <?php }?>
                <?php if ($_smarty_tpl->getVariable('leadDetails')->value['Disposition']==6){?>
                <option <?php if ($_smarty_tpl->getVariable('leadDetails')->value['Disposition']==6){?>SELECTED<?php }?> value='6'>Phone Call</option>
                <?php }?>
                <option <?php if ($_smarty_tpl->getVariable('leadDetails')->value['Disposition']==7){?>SELECTED<?php }?> value='7'>YOQ</option>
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
                <?php  $_smarty_tpl->tpl_vars['myUser'] = new Smarty_Variable;
 $_from = $_smarty_tpl->getVariable('coUserList')->value; if (!is_array($_from) && !is_object($_from)) { settype($_from, 'array');}
if (count($_from) > 0){
    foreach ($_from as $_smarty_tpl->tpl_vars['myUser']->key => $_smarty_tpl->tpl_vars['myUser']->value){
?>
                <?php if ($_smarty_tpl->tpl_vars['myUser']->value['IsRep']==1){?>
                <?php if ($_smarty_tpl->tpl_vars['myUser']->value['UserStatus']=='Active'){?>
                <option <?php if ($_smarty_tpl->tpl_vars['myUser']->value['UserID']==$_smarty_tpl->getVariable('leadDetails')->value['CSUserID']){?>SELECTED<?php }?> value='<?php echo $_smarty_tpl->tpl_vars['myUser']->value['UserID'];?>
'>
                <?php echo $_smarty_tpl->tpl_vars['myUser']->value['FirstName'];?>
 <?php echo $_smarty_tpl->tpl_vars['myUser']->value['LastName'];?>

                </option>
                <?php }?>
                <?php }elseif($_smarty_tpl->tpl_vars['myUser']->value['UserID']==$_smarty_tpl->getVariable('leadDetails')->value['CSUserID']){?>
                <option <?php if ($_smarty_tpl->tpl_vars['myUser']->value['UserID']==$_smarty_tpl->getVariable('leadDetails')->value['CSUserID']){?>SELECTED<?php }?> value='<?php echo $_smarty_tpl->tpl_vars['myUser']->value['UserID'];?>
'>
                <?php echo $_smarty_tpl->tpl_vars['myUser']->value['FirstName'];?>
 <?php echo $_smarty_tpl->tpl_vars['myUser']->value['LastName'];?>

                </option>
                <?php }?>
                <?php }} ?>
              </select>
            </div>
          </div><!-- /col -->

          <!-- Unique to permissions.backlinklms == 0 -->
          <div class="col-xs-6 col-sm-4">
            <div class="form-group">
              <label for="EditCloseUserID" class="">Assigned Closer</label>
              <select form='EditLead' class="form-control" name="EditCloseUserID">
                <option value='0'>None</option>
                <?php  $_smarty_tpl->tpl_vars['myUser'] = new Smarty_Variable;
 $_from = $_smarty_tpl->getVariable('coUserList')->value; if (!is_array($_from) && !is_object($_from)) { settype($_from, 'array');}
if (count($_from) > 0){
    foreach ($_from as $_smarty_tpl->tpl_vars['myUser']->key => $_smarty_tpl->tpl_vars['myUser']->value){
?>
                <?php if ($_smarty_tpl->tpl_vars['myUser']->value['IsCloser']==1){?>
                <?php if ($_smarty_tpl->tpl_vars['myUser']->value['UserStatus']=='Active'){?>
                <option <?php if ($_smarty_tpl->tpl_vars['myUser']->value['UserID']==$_smarty_tpl->getVariable('leadDetails')->value['CloseUserID']){?>SELECTED<?php }?> value='<?php echo $_smarty_tpl->tpl_vars['myUser']->value['UserID'];?>
'>
                <?php echo $_smarty_tpl->tpl_vars['myUser']->value['FirstName'];?>
 <?php echo $_smarty_tpl->tpl_vars['myUser']->value['LastName'];?>

                </option>
                <?php }?>
                <?php }elseif($_smarty_tpl->tpl_vars['myUser']->value['UserID']==$_smarty_tpl->getVariable('leadDetails')->value['CloseUserID']){?>
                <option <?php if ($_smarty_tpl->tpl_vars['myUser']->value['UserID']==$_smarty_tpl->getVariable('leadDetails')->value['CloseUserID']){?>SELECTED<?php }?> value='<?php echo $_smarty_tpl->tpl_vars['myUser']->value['UserID'];?>
'>
                <?php echo $_smarty_tpl->tpl_vars['myUser']->value['FirstName'];?>
 <?php echo $_smarty_tpl->tpl_vars['myUser']->value['LastName'];?>

                </option>
                <?php }?>
                <?php }} ?>
              </select>
            </div>
          </div><!-- /col -->
          <div class="hidden-xs col-sm-2"></div>
        </div><!-- /row -->
              </div><!-- /col - head_wrap -->
    </div><!-- /row -->
	</header><!-- /lead header -->


  <!-- Edit Lead Content - Main Column -->
	<div id="main_col" class="content-box-content col-md-12 col-lg-8">

		<form id='ViewLead' name='ViewLead'>
			<input type='hidden' id='Action' name='Action' value='view' />
			<input type='hidden' id='LeadID' name='LeadID' value='<?php echo $_smarty_tpl->getVariable('leadDetails')->value['LeadID'];?>
' />
		</form>

    <!-- Lead Details -->
		<div id='LeadDetails'>
      <form id='EditLead' name='EditLead' onsubmit='return doHelper("EditLead","Lead","",0,"",0);' autocomplete='on'>
        <input form='EditLead' type='hidden' id='Action' name='Action' value='edit' />
        <input form='EditLead' type='hidden' name='LeadID' value='<?php echo $_smarty_tpl->getVariable('leadDetails')->value['LeadID'];?>
' />

        <?php if ($_smarty_tpl->getVariable('permissions')->value['backlinklms']==0){?>
        <!-- if $permissions.backlinklms == 0 -->

        <div id="accordion">
          <details class="accordion">
            <summary class="heading">Lead Information</summary>

            <div class="row">
              <div class="col-xs-12 col-sm-6 col-md-6 col-lg-6">
                <div class="form-group">
                  <label for="EditFirstName" class="">First Name</label>
                  <input form='EditLead' type='text' class='text-input form-control' name='EditFirstName' value='<?php echo $_smarty_tpl->getVariable('leadDetails')->value['FirstName'];?>
' />
                </div>
              </div>

              <div class="col-xs-12 col-sm-6 col-md-6 col-lg-6">
                <div class="form-group">
                  <label for="EditLastName" class="">Last Name</label>
                  <input form='EditLead' type='text' class='text-input form-control' name='EditLastName' value='<?php echo $_smarty_tpl->getVariable('leadDetails')->value['LastName'];?>
' />
                </div>
              </div>
            </div>

            <div class="row">
              <div class="col-xs-12 col-sm-6 col-md-6 col-lg-12">
                <div class="form-group">
                  <label for="EditCompanyName" class="">Company Name</label>
                  <input form='EditLead' type='text' class='text-input form-control' name='EditCompanyName' value='<?php echo $_smarty_tpl->getVariable('leadDetails')->value['CompanyName'];?>
' />
                </div>
              </div>
            </div>

            <div class="row">
              <div class="col-md-12 col-lg-12">
                <div class="form-group">
                  <label for="EditBestContact" class="">Best time to contact</label>
                  <input form='EditLead' type='text' class='text-input form-control' name='EditBestContact' value='<?php echo $_smarty_tpl->getVariable('leadDetails')->value['BestContact'];?>
' placeholder='weekdays after 6:00pm' />
                </div>
              </div>
            </div>

            <div class="row">
              <div class="col-xs-12 col-sm-6 col-md-6 col-lg-6">
                <div class="form-group">
                  <label for="EditCellPhone" class="">Cell Phone</label>
                  <input form='EditLead' type='text' class='text-input form-control' name='EditCellPhone' value='<?php echo $_smarty_tpl->getVariable('leadDetails')->value['CellPhone'];?>
' />
                </div>
              </div>

              <div class="col-xs-12 col-sm-6 col-md-6 col-lg-6">
                <div class="form-group">
                  <label for="EditHomePhone" class="">Home Phone</label>
                  <input form='EditLead' type='text' class='text-input form-control' name='EditHomePhone' value='<?php echo $_smarty_tpl->getVariable('leadDetails')->value['HomePhone'];?>
' />
                </div>
              </div>
            </div>

            <div class="row">
              <div class="col-xs-12 col-sm-6 col-md-6 col-lg-12">
                <div class="form-group">
                  <label for="EditWorkPhone" class="">Work Phone</label>
                  <input form='EditLead' type='text' class='text-input form-control' name='EditWorkPhone' value='<?php echo $_smarty_tpl->getVariable('leadDetails')->value['WorkPhone'];?>
' />
                </div>
              </div>
            </div>

            <div class="row">
              <div class="col-xs-12 col-sm-6 col-md-6 col-lg-12">
                <div class="form-group">
                  <label for="EditEmailAddress" class="">Email</label>
                  <input form='EditLead' type='email' class='text-input form-control' name='EditEmailAddress' value='<?php echo $_smarty_tpl->getVariable('leadDetails')->value['EmailAddress'];?>
' />
                </div>
              </div>
            </div>

            <div class="row">
              <div class="col-xs-12 col-sm-6 col-md-6 col-lg-12">
                <div class="form-group">
                  <label for="EditShippingAddress1" class="">Street Address</label>
                  <input form='EditLead' type='text' class='text-input form-control' name='EditShippingAddress1' value='<?php echo $_smarty_tpl->getVariable('leadDetails')->value['ShippingAddress1'];?>
' placeholder='123 Main St' />
                </div>
              </div>
            </div>

            <div class="row">
              <div class="col-xs-12 col-sm-6 col-md-6 col-lg-6">
                <div class="form-group">
                  <label for="EditShippingCity" class="">City</label>
                  <input form='EditLead' type='text' class='text-input form-control form-inline' name='EditShippingCity' value='<?php echo $_smarty_tpl->getVariable('leadDetails')->value['ShippingCity'];?>
' placeholder='San Diego' />
                </div>
              </div>

              <div class="col-xs-12 col-sm-6 col-md-6 col-lg-6">
                <div class="form-group">
                  <label for="EditShippingState" class="">State</label>
                  <input form='EditLead' type='text' class='text-input form-control form-inline' name='EditShippingState' value='<?php echo $_smarty_tpl->getVariable('leadDetails')->value['ShippingState'];?>
' placeholder='CA' />
                </div>
              </div>
            </div>

            <div class="row">
              <div class="col-xs-12 col-sm-6 col-md-6 col-lg-6">
                <div class="form-group">
                  <label for="EditShippingZip" class="">Zip Code</label>
                  <input form='EditLead' type='text' class='text-input form-control form-inline' name='EditShippingZip' value='<?php echo $_smarty_tpl->getVariable('leadDetails')->value['ShippingZip'];?>
' placeholder='94120' />
                </div>
              </div>
            </div>

            <div class="row">
              <div class="col-xs-12 col-sm-6 col-md-6 col-lg-6">
                <div class="form-group">
                  <label for="EditShippingCountry" class="">Country</label>
                  <input form='EditLead' type='text' class='text-input form-control' name='EditShippingCountry' value='<?php echo $_smarty_tpl->getVariable('leadDetails')->value['ShippingCountry'];?>
' placeholder='United States' />
                </div>
              </div>
            </div>

            <!-- Unique to permissions.backlinklms == 0 -->
            <div class="row">
              <div class="col-xs-12 col-sm-6 col-md-6 col-lg-6">
                <div class="form-group">
                  <label for="EditInsuranceType" class="">Insurance Type</label>
                  <input form='EditLead' type='text' class='text-input form-control' name='EditInsuranceType' value='<?php echo $_smarty_tpl->getVariable('leadDetails')->value['InsuranceType'];?>
' />
                </div>
              </div>
              
              <!-- Unique to permissions.backlinklms == 0 -->
              <div class="col-xs-12 col-sm-6 col-md-6 col-lg-6">
                <div class="form-group">
                  <label for="EditInsuranceProvider" class="">Insurance Company</label>
                  <input form='EditLead' type='text' class='text-input form-control' name='EditInsuranceProvider' value='<?php echo $_smarty_tpl->getVariable('leadDetails')->value['InsuranceProvider'];?>
' />
                </div>
              </div>
            </div>

            <div class="row">
              <div class="col-xs-12 col-sm-6 col-md-6 col-lg-6">
                <div class="form-group">
                  <label for="EditInitialDisposition" class="">Source</label>
                  <select form='EditLead' class="form-control" name="EditInitialDisposition">
                    <option value='0'>None</option>
                    <?php if ($_smarty_tpl->getVariable('leadDetails')->value['InitialDisposition']==1){?>
                    <option <?php if ($_smarty_tpl->getVariable('leadDetails')->value['InitialDisposition']==1){?>SELECTED<?php }?> value='1'>High Priority</option>
                    <?php }?>
                    <?php if ($_smarty_tpl->getVariable('leadDetails')->value['InitialDisposition']==2){?>
                    <option <?php if ($_smarty_tpl->getVariable('leadDetails')->value['InitialDisposition']==2){?>SELECTED<?php }?> value='2'>HPL</option>
                    <?php }?>
                    <?php if ($_smarty_tpl->getVariable('leadDetails')->value['InitialDisposition']==3){?>
                    <option <?php if ($_smarty_tpl->getVariable('leadDetails')->value['InitialDisposition']==3){?>SELECTED<?php }?> value='3'>Low Priority</option>
                    <?php }?>
                    <option <?php if ($_smarty_tpl->getVariable('leadDetails')->value['InitialDisposition']==4){?>SELECTED<?php }?> value='4'>Missed Call</option>
                    <option <?php if ($_smarty_tpl->getVariable('leadDetails')->value['InitialDisposition']==5){?>SELECTED<?php }?> value='5'>Web-Form</option>
                    <option <?php if ($_smarty_tpl->getVariable('leadDetails')->value['InitialDisposition']==6){?>SELECTED<?php }?> value='6'>Phone Call</option>
                  </select>
                </div>
              </div>
            </div>

            <!-- Save Button -->
            <div class="row">
              <div class="col-md-12">
                <div class="form-group save_btn">
                  <button form='EditLead' class="<?php echo $_smarty_tpl->getVariable('ButtonSaveClasses')->value;?>
" type="submit" name="save" value="Save">
                    <i class="fa fa-floppy-o"></i> UPDATE/SAVE <?php echo $_smarty_tpl->getVariable('leadDetails')->value['FirstName'];?>
 <?php echo $_smarty_tpl->getVariable('leadDetails')->value['LastName'];?>

                  </button>
                </div>
              </div>
            </div>

          </details><!-- /lead information details -->


          <!--=== BEGIN PATIENT/CHILD PROFILE ===-->
          <details class="accordion">
            <summary class="heading">Patient/Child Profile</summary>

            <div class="row">
              <div class="col-xs-12 col-sm-6 col-md-6 col-lg-6">
                <div class="form-group">
                  <label for="EditPatientName" class="">Full Name</label>
                  <input form='EditLead' type='text' class='text-input form-control' name='EditPatientName' value='<?php echo $_smarty_tpl->getVariable('leadDetails')->value['PatientName'];?>
' placeholder='Child&rsquo;s Name' />
                </div>
              </div>

              <div class="col-xs-12 col-sm-6 col-md-6 col-lg-6">
                <div class="form-group">
                  <label for="EditPatientDOB" class="">Date of Birth</label>
                  <input form='EditLead' type='date' class='text-input form-control' name='EditPatientDOB' value='<?php echo $_smarty_tpl->getVariable('leadDetails')->value['PatientDOB'];?>
' />
                </div>
              </div>
            </div>

            <div class="row">
              <div class="col-xs-12 col-sm-6 col-md-6 col-lg-6">
                <div class="form-group">
                  <label for="EditPatientAge" class="">Age</label>
                  <select form='EditLead' class="form-control" name="EditPatientAge">
                    <option value='<?php echo $_smarty_tpl->getVariable('leadDetails')->value['PatientAge'];?>
'><?php echo $_smarty_tpl->getVariable('leadDetails')->value['PatientAge'];?>
</option>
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
                    <option <?php if ($_smarty_tpl->getVariable('leadDetails')->value['PatientGender']=='Male'){?>SELECTED<?php }?> value='Male'>Male</option>
                    <option <?php if ($_smarty_tpl->getVariable('leadDetails')->value['PatientGender']=='Female'){?>SELECTED<?php }?> value='Female'>Female</option>
                    <option <?php if ($_smarty_tpl->getVariable('leadDetails')->value['PatientGender']=='Transgender'){?>SELECTED<?php }?> value='Transgender'>Transgender</option>
                  </select>
                </div>
              </div>
            </div>

            <div class="row">
              <div class="col-xs-12 col-sm-6 col-md-6 col-lg-12">
                <div class="form-group">
                  <label for="EditIsAdopted" class="">Adopted</label>
                  <select form='EditLead' class="form-control" name="EditIsAdopted">
                  <option <?php if ($_smarty_tpl->getVariable('leadDetails')->value['IsAdopted']==0){?>SELECTED<?php }?> value='0'>No</option>
                  <option <?php if ($_smarty_tpl->getVariable('leadDetails')->value['IsAdopted']==1){?>SELECTED<?php }?> value='1'>Yes</option>
                  </select>
                </div>
              </div>
            </div>

            <div class="row">
              <div class="col-md-12 col-lg-12">
                <div class="form-group">
                  <label for="EditInsuranceProvider" class="">Insurance Provider</label>
                  <input form='EditLead' type='text' class='text-input form-control' name='EditInsuranceProvider' value='<?php echo $_smarty_tpl->getVariable('leadDetails')->value['InsuranceProvider'];?>
' placeholder='<?php echo $_smarty_tpl->getVariable('leadDetails')->value['InsuranceProvider'];?>
' />
                </div>
              </div>
            </div>

            <div class="row">
              <div class="col-md-12 col-lg-12">
                <div class="form-group">
                  <label for="EditMedications" class="">Medications</label>
                  <input form='EditLead' type='text' class='text-input form-control' name='EditMedications' value='<?php echo $_smarty_tpl->getVariable('leadDetails')->value['Medications'];?>
' />
                </div>
              </div>
            </div>

            <div class="row">
              <div class="col-md-12 col-lg-12">
                <div class="form-group">
                  <label for="EditDiagnosis" class="">Diagnosis</label>
                  <input form='EditLead' type='text' class='text-input form-control' name='EditDiagnosis' value='<?php echo $_smarty_tpl->getVariable('leadDetails')->value['Diagnosis'];?>
' />
                </div>
              </div>
            </div>

            <div class="row">
              <div class="col-md-12 col-lg-12">
                <div class="form-group">
                  <label for="EditBehaviors" class="">Behaviors causing parents to seek help</label>
                  <textarea form="EditLead" class="form-control" name="EditBehaviors"><?php echo $_smarty_tpl->getVariable('leadDetails')->value['Behaviors'];?>
</textarea>
                </div>
              </div>
            </div>

            <div class="row">
              <div class="col-md-12 col-lg-12">
                <div class="form-group">
                  <label for="EditPastTreatments" class="">Past Treatments</label>
                  <textarea form="EditLead" class="form-control" name="EditPastTreatments"><?php echo $_smarty_tpl->getVariable('leadDetails')->value['PastTreatments'];?>
</textarea>
                </div>
              </div>
            </div>

            <div class="row">
              <div class="col-md-12 col-lg-12">
                <div class="form-group">
                  <label for="EditTreatmentResponse" class="">Childs response to past treatments</label>
                  <textarea form="EditLead" class="form-control" name="EditTreatmentResponse"><?php echo $_smarty_tpl->getVariable('leadDetails')->value['TreatmentResponse'];?>
</textarea>
                </div>
              </div>
            </div>

            <div class="row">
              <div class="col-md-12 col-lg-12">
                <div class="form-group">
                  <label for="EditGrades" class="">Grades/School Performance</label>
                  <textarea form="EditLead" class="form-control" name="EditGrades"><?php echo $_smarty_tpl->getVariable('leadDetails')->value['Grades'];?>
</textarea>
                </div>
              </div>
            </div>

            <div class="row">
              <div class="col-xs-12 col-sm-6 col-md-6 col-lg-6">
                <div class="form-group">
                  <label for="EditIsDrugUse" class="">Drug or alcohol use?</label>
                  <select form='EditLead' class="form-control" name="EditIsDrugUse">
                  <option <?php if ($_smarty_tpl->getVariable('leadDetails')->value['IsDrugUse']==0){?>SELECTED<?php }?> value='0'>No</option>
                  <option <?php if ($_smarty_tpl->getVariable('leadDetails')->value['IsDrugUse']==1){?>SELECTED<?php }?> value='1'>Yes</option>
                  </select>
                </div>
              </div>

              <div class="col-xs-12 col-sm-6 col-md-6 col-lg-6">
                <div class="form-group">
                  <label for="EditIsSexuallyActive" class="">Sexually active?</label>
                  <select form='EditLead' class="form-control" name="EditIsSexuallyActive">
                  <option <?php if ($_smarty_tpl->getVariable('leadDetails')->value['IsSexuallyActive']==0){?>SELECTED<?php }?> value='0'>No</option>
                  <option <?php if ($_smarty_tpl->getVariable('leadDetails')->value['IsSexuallyActive']==1){?>SELECTED<?php }?> value='1'>Yes</option>
                  </select>
                </div>
              </div>
            </div>

            <div class="row">
              <div class="col-xs-12 col-sm-6 col-md-6 col-lg-6">
                <div class="form-group">
                  <label for="EditIsViolent" class="">Has child displayed violence/bullying?</label>
                  <select form='EditLead' class="form-control" name="EditIsViolent">
                  <option <?php if ($_smarty_tpl->getVariable('leadDetails')->value['IsViolent']==0){?>SELECTED<?php }?> value='0'>No</option>
                  <option <?php if ($_smarty_tpl->getVariable('leadDetails')->value['IsViolent']==1){?>SELECTED<?php }?> value='1'>Yes</option>
                  </select>
                </div>
              </div>

              <div class="col-xs-12 col-sm-6 col-md-6 col-lg-6">
                <div class="form-group">
                  <label for="EditIsCourtOrdered" class="">Is the child court ordered?</label>
                  <select form='EditLead' class="form-control" name="EditIsCourtOrdered">
                  <option <?php if ($_smarty_tpl->getVariable('leadDetails')->value['IsCourtOrdered']==0){?>SELECTED<?php }?> value='0'>No</option>
                  <option <?php if ($_smarty_tpl->getVariable('leadDetails')->value['IsCourtOrdered']==1){?>SELECTED<?php }?> value='1'>Yes</option>
                  </select>
                </div>
              </div>
            </div>

            <div class="row">
              <div class="col-md-12 col-lg-12">
                <div class="form-group">
                  <label for="EditCriminalRecord" class="">Criminal record/past arrests</label>
                  <textarea form="EditLead" class="form-control" name="EditCriminalRecord"><?php echo $_smarty_tpl->getVariable('leadDetails')->value['CriminalRecord'];?>
</textarea>
                </div>
              </div>
            </div>

            <div class="row">
              <div class="col-md-12 col-lg-12">
                <div class="form-group">
                  <label for="EditNextCourtDate" class="">If so, when is the next court date?</label>
                  <input form='EditLead' type='date' class='text-input form-control' name='EditNextCourtDate' value='<?php echo $_smarty_tpl->getVariable('leadDetails')->value['NextCourtDate'];?>
' />
                </div>
              </div>
            </div><!--/patient/child profile -->

            <!-- Save Button -->
            <div class="row">
              <div class="col-md-12">
                <div class="form-group save_btn">
                  <button form='EditLead' class="<?php echo $_smarty_tpl->getVariable('ButtonSaveClasses')->value;?>
" type="submit" name="save" value="Save">
                    <i class="fa fa-floppy-o"></i> UPDATE/SAVE <?php echo $_smarty_tpl->getVariable('leadDetails')->value['LastName'];?>
 PATIENT/CHILD PROFILE
                  </button>
                </div>
              </div>
            </div>

          </details><!-- /patient/child profile details -->


          <!--=== BEGIN PARENT PROFILE ===-->
          <details class="accordion">
            <summary class="heading">Parent Profile</summary>

            <div class="row">
              <div class="col-md-12 col-lg-12">
                <div class="form-group">
                  <label for="EditGoalAchieve" class="">What do you wish to achieve through treatment?</label>
                  <textarea form="EditLead" class="form-control" name="EditGoalAchieve"><?php echo $_smarty_tpl->getVariable('leadDetails')->value['GoalAchieve'];?>
</textarea>
                </div>
              </div>
            </div>

            <div class="row">
              <div class="col-md-12 col-lg-12">
                <div class="form-group">
                  <label for="EditBothParents" class="">Are both parents involved? Who has parental rights to send child?</label>
                  <textarea form="EditLead" class="form-control" name="EditBothParents"><?php echo $_smarty_tpl->getVariable('leadDetails')->value['BothParents'];?>
</textarea>
                </div>
              </div>
            </div>

            <div class="row">
              <div class="col-md-12 col-lg-12">
                <div class="form-group">
                  <label for="EditDesiredTreatment" class="">What type of treatment would you like to see your child receive?</label>
                  <textarea form="EditLead" class="form-control" name="EditDesiredTreatment"><?php echo $_smarty_tpl->getVariable('leadDetails')->value['DesiredTreatment'];?>
</textarea>
                </div>
              </div>
            </div>

            <div class="row">
              <div class="col-md-12 col-lg-12">
                <div class="form-group">
                  <label for="EditFinancialStatus" class="">Financial Status?</label>
                  <input form='EditLead' type='text' class='text-input form-control' name='EditFinancialStatus' value='<?php echo $_smarty_tpl->getVariable('leadDetails')->value['FinancialStatus'];?>
' />
                </div>
              </div>
            </div>

            <div class="row">
              <div class="col-md-12 col-lg-12">
                <div class="form-group">
                  <label for="EditKnowChildRight" class="">Do you know the difference between a 'children's rights' state vs a 'parental rights' state?</label>
                  <select form='EditLead' class="form-control" name="EditKnowChildRight">
                  <option <?php if ($_smarty_tpl->getVariable('leadDetails')->value['KnowChildRight']==0){?>SELECTED<?php }?> value='0'>No</option>
                  <option <?php if ($_smarty_tpl->getVariable('leadDetails')->value['KnowChildRight']==1){?>SELECTED<?php }?> value='1'>Yes</option>
                  </select>
                </div>
              </div>
            </div>

            <div class="row">
              <div class="col-xs-12 col-sm-6 col-md-6 col-lg-6">
                <div class="form-group">
                  <label for="EditGenderSpecific" class="">Gender specific program?</label>
                  <select form='EditLead' class="form-control" name="EditGenderSpecific">
                  <option <?php if ($_smarty_tpl->getVariable('leadDetails')->value['GenderSpecific']==0){?>SELECTED<?php }?> value='0'>No</option>
                  <option <?php if ($_smarty_tpl->getVariable('leadDetails')->value['GenderSpecific']==1){?>SELECTED<?php }?> value='1'>Yes</option>
                  </select>
                </div>
              </div>

              <div class="col-xs-12 col-sm-6 col-md-6 col-lg-6">
                <div class="form-group">
                  <label for="EditChristianProgram" class="">Christian based program?</label>
                  <select form='EditLead' class="form-control" name="EditChristianProgram">
                  <option <?php if ($_smarty_tpl->getVariable('leadDetails')->value['ChristianProgram']==0){?>SELECTED<?php }?> value='0'>No</option>
                  <option <?php if ($_smarty_tpl->getVariable('leadDetails')->value['ChristianProgram']==1){?>SELECTED<?php }?> value='1'>Yes</option>
                  </select>
                </div>
              </div>
            </div><!--/parent profile -->

            <!-- Save Button -->
            <div class="row">
              <div class="col-md-12">
                <div class="form-group save_btn">
                  <button form='EditLead' class="<?php echo $_smarty_tpl->getVariable('ButtonSaveClasses')->value;?>
" type="submit" name="save" value="Save">
                    <i class="fa fa-floppy-o"></i> UPDATE/SAVE <?php echo $_smarty_tpl->getVariable('leadDetails')->value['LastName'];?>
 PARENT PROFILE
                  </button>
                </div>
              </div>
            </div>

          </details><!-- /parent profile details -->

        </div><!-- /accordion container -->

        <?php }else{ ?><!-- /if $permissions.backlinklms == 0 -->

        <div id="accordion">
          <details class="accordion">
            <summary class="heading">Lead Information</summary>

            <div class="row">
              <div class="col-xs-12 col-sm-6 col-md-6 col-lg-6">
                <div class="form-group">
                  <label for="EditFirstName" class="">First Name</label>
                  <input form='EditLead' type='text' class='text-input form-control' name='EditFirstName' value='<?php echo $_smarty_tpl->getVariable('leadDetails')->value['FirstName'];?>
' />
                </div>
              </div>

              <div class="col-xs-12 col-sm-6 col-md-6 col-lg-6">
                <div class="form-group">
                  <label for="EditLastName" class="">Last Name</label>
                  <input form='EditLead' type='text' class='text-input form-control' name='EditLastName' value='<?php echo $_smarty_tpl->getVariable('leadDetails')->value['LastName'];?>
' />
                </div>
              </div>
            </div>

            <div class="row">
              <div class="col-xs-12 col-sm-6 col-md-6 col-lg-12">
                <div class="form-group">
                  <label for="EditCompanyName" class="">Company Name</label>
                  <input form='EditLead' type='text' class='text-input form-control' name='EditCompanyName' value='<?php echo $_smarty_tpl->getVariable('leadDetails')->value['CompanyName'];?>
' />
                </div>
              </div>
            </div>

            <div class="row">
              <div class="col-md-12 col-lg-12">
                <div class="form-group">
                  <label for="EditBestContact" class="">Best time to contact</label>
                  <input form='EditLead' type='text' class='text-input form-control' name='EditBestContact' value='<?php echo $_smarty_tpl->getVariable('leadDetails')->value['BestContact'];?>
' placeholder='weekdays after 6:00pm' />
                </div>
              </div>
            </div>

            <div class="row">
              <div class="col-xs-12 col-sm-6 col-md-6 col-lg-6">
                <div class="form-group">
                  <label for="EditCellPhone" class="">Cell Phone</label>
                  <input form='EditLead' type='text' class='text-input form-control' name='EditCellPhone' value='<?php echo $_smarty_tpl->getVariable('leadDetails')->value['CellPhone'];?>
' />
                </div>
              </div>

              <div class="col-xs-12 col-sm-6 col-md-6 col-lg-6">
                <div class="form-group">
                  <label for="EditHomePhone" class="">Home Phone</label>
                  <input form='EditLead' type='text' class='text-input form-control' name='EditHomePhone' value='<?php echo $_smarty_tpl->getVariable('leadDetails')->value['HomePhone'];?>
' />
                </div>
              </div>
            </div>

            <div class="row">
              <div class="col-xs-12 col-sm-6 col-md-6 col-lg-12">
                <div class="form-group">
                  <label for="EditWorkPhone" class="">Work Phone</label>
                  <input form='EditLead' type='text' class='text-input form-control' name='EditWorkPhone' value='<?php echo $_smarty_tpl->getVariable('leadDetails')->value['WorkPhone'];?>
' />
                </div>
              </div>
            </div>

            <div class="row">
              <div class="col-xs-12 col-sm-6 col-md-6 col-lg-12">
                <div class="form-group">
                  <label for="EditEmailAddress" class="">Email</label>
                  <input form='EditLead' type='email' class='text-input form-control' name='EditEmailAddress' value='<?php echo $_smarty_tpl->getVariable('leadDetails')->value['EmailAddress'];?>
' />
                </div>
              </div>
            </div>

            <div class="row">
              <div class="col-xs-12 col-sm-6 col-md-6 col-lg-12">
                <div class="form-group">
                  <label for="EditShippingAddress1" class="">Street Address</label>
                  <input form='EditLead' type='text' class='text-input form-control' name='EditShippingAddress1' value='<?php echo $_smarty_tpl->getVariable('leadDetails')->value['ShippingAddress1'];?>
' placeholder='123 Main St' />
                </div>
              </div>
            </div>

            <div class="row">
              <div class="col-xs-12 col-sm-6 col-md-6 col-lg-6">
                <div class="form-group">
                  <label for="EditShippingCity" class="">City</label>
                  <input form='EditLead' type='text' class='text-input form-control form-inline' name='EditShippingCity' value='<?php echo $_smarty_tpl->getVariable('leadDetails')->value['ShippingCity'];?>
' placeholder='San Diego' />
                </div>
              </div>

              <div class="col-xs-12 col-sm-6 col-md-6 col-lg-6">
                <div class="form-group">
                  <label for="EditShippingState" class="">State</label>
                  <input form='EditLead' type='text' class='text-input form-control form-inline' name='EditShippingState' value='<?php echo $_smarty_tpl->getVariable('leadDetails')->value['ShippingState'];?>
' placeholder='CA' />
                </div>
              </div>
            </div>

            <div class="row">
              <div class="col-xs-12 col-sm-6 col-md-6 col-lg-6">
                <div class="form-group">
                  <label for="EditShippingZip" class="">Zip Code</label>
                  <input form='EditLead' type='text' class='text-input form-control form-inline' name='EditShippingZip' value='<?php echo $_smarty_tpl->getVariable('leadDetails')->value['ShippingZip'];?>
' placeholder='94120' />
                </div>
              </div>
            </div>

            <div class="row">
              <div class="col-xs-12 col-sm-6 col-md-6 col-lg-6">
                <div class="form-group">
                  <label for="EditShippingCountry" class="">Country</label>
                  <input form='EditLead' type='text' class='text-input form-control' name='EditShippingCountry' value='<?php echo $_smarty_tpl->getVariable('leadDetails')->value['ShippingCountry'];?>
' placeholder='United States' placeholder='United States' />
                </div>
              </div>
            </div>

            <!-- Unique to permissions.backlinklms == 1 -->
            <div class="row">
              <div class="col-xs-12 col-sm-7 col-md-7 col-lg-7">
                <div class="form-group">
                  <label for="EditWebsite" class="">Website</label>
                  <input form='EditLead' type='url' class='text-input form-control' name='EditWebsite' value='<?php echo $_smarty_tpl->getVariable('leadDetails')->value['Website'];?>
' placeholder='http://www.example.com' />
                </div>
              </div>

              <!-- Unique to permissions.backlinklms == 1 -->
              <div class="col-xs-12 col-sm-5 col-md-5 col-lg-5">
                <div class="form-group">
                  <label for="EditIsBacklinked" class="">Have they linked to our site?</label>
                  <select form='EditLead' class="form-control" name="EditIsBacklinked">
                  <option <?php if ($_smarty_tpl->getVariable('leadDetails')->value['IsBacklinked']==0){?>SELECTED<?php }?> value='0'>No</option>
                  <option <?php if ($_smarty_tpl->getVariable('leadDetails')->value['IsBacklinked']==1){?>SELECTED<?php }?> value='1'>Yes</option>
                  </select>
                </div>
              </div>
            </div>

            <div class="col-xs-12 col-sm-6 col-md-6 col-lg-6">
              <div class="form-group">
                <label for="EditInitialDisposition" class="">Source</label>
                <select form='EditLead' class="form-control" name="EditInitialDisposition">
                  <option value='0'>None</option>
                  <?php if ($_smarty_tpl->getVariable('leadDetails')->value['InitialDisposition']==1){?>
                  <option <?php if ($_smarty_tpl->getVariable('leadDetails')->value['InitialDisposition']==1){?>SELECTED<?php }?> value='1'>High Priority</option>
                  <?php }?>
                  <?php if ($_smarty_tpl->getVariable('leadDetails')->value['InitialDisposition']==2){?>
                  <option <?php if ($_smarty_tpl->getVariable('leadDetails')->value['InitialDisposition']==2){?>SELECTED<?php }?> value='2'>HPL</option>
                  <?php }?>
                  <?php if ($_smarty_tpl->getVariable('leadDetails')->value['InitialDisposition']==3){?>
                  <option <?php if ($_smarty_tpl->getVariable('leadDetails')->value['InitialDisposition']==3){?>SELECTED<?php }?> value='3'>Low Priority</option>
                  <?php }?>
                  <option <?php if ($_smarty_tpl->getVariable('leadDetails')->value['InitialDisposition']==4){?>SELECTED<?php }?> value='4'>Missed Call</option>
                  <option <?php if ($_smarty_tpl->getVariable('leadDetails')->value['InitialDisposition']==5){?>SELECTED<?php }?> value='5'>Web-Form</option>
                  <option <?php if ($_smarty_tpl->getVariable('leadDetails')->value['InitialDisposition']==6){?>SELECTED<?php }?> value='6'>Phone Call</option>
                </select>
              </div>
            </div>

          </details><!-- /lead information details -->
        
          <!-- Save Button -->
          <div class="row">
            <div class="col-md-12">
              <div class="form-group save_btn">
                <button form='EditLead' class="<?php echo $_smarty_tpl->getVariable('ButtonSaveClasses')->value;?>
" type="submit" name="save" value="Save">
                  <i class="fa fa-floppy-o"></i> SAVE <?php echo $_smarty_tpl->getVariable('leadDetails')->value['FirstName'];?>
 <?php echo $_smarty_tpl->getVariable('leadDetails')->value['LastName'];?>
'S LEAD PROFILE
                </button>
              </div>
            </div>
          </div>

        </div><!-- /accordion container -->

        <?php }?><!-- /if $permissions.backlinklms == 1 -->

        <!-- Lead Information -->
        <div class="form-group lead_info source">
          <!-- CampaignName -->
          <?php if (count($_smarty_tpl->getVariable('campaignList')->value)==0){?><?php }else{ ?>
          <label form="EditLead" for="CampaignID" class="">Campaign:
            <i>
            <?php  $_smarty_tpl->tpl_vars['myCampaign'] = new Smarty_Variable;
 $_from = $_smarty_tpl->getVariable('campaignList')->value; if (!is_array($_from) && !is_object($_from)) { settype($_from, 'array');}
if (count($_from) > 0){
    foreach ($_from as $_smarty_tpl->tpl_vars['myCampaign']->key => $_smarty_tpl->tpl_vars['myCampaign']->value){
?>
            <?php if ($_smarty_tpl->tpl_vars['myCampaign']->value['CampaignID']==$_smarty_tpl->getVariable('leadDetails')->value['CampaignID']){?>
            <?php echo $_smarty_tpl->tpl_vars['myCampaign']->value['CampaignName'];?>
,&nbsp;
            <?php }?>
            <?php }} ?>
            </i>
          </label>
          <?php }?>
          <!-- LeadSource -->
          <?php if ($_smarty_tpl->getVariable('leadDetails')->value['LeadSource']!=''){?>
          <label form="EditLead" for="LeadSource" class="">Source:
            <i><?php echo $_smarty_tpl->getVariable('leadDetails')->value['LeadSource'];?>
,&nbsp;</i>
          </label>
          <?php }else{ ?><?php }?>
          
          <!-- CreatedDate -->
          <?php if ($_smarty_tpl->getVariable('leadDetails')->value['CreatedDate']!=''){?>
          <label form="EditLead" for="CreatedDate" class="">Signup Date:
            <i><?php echo smarty_modifier_date_format($_smarty_tpl->getVariable('leadDetails')->value['CreatedDate'],'%b %e, %Y %l:%M%p');?>
,&nbsp;</i>
          </label>
          <?php }else{ ?><?php }?>
          
          <!-- LastModifiedDate -->
          <?php if ($_smarty_tpl->getVariable('leadDetails')->value['LastModifiedDate']!=''){?>
          <label form="EditLead" for="LastModifiedDate" class="">Modified Date:
            <i><?php echo smarty_modifier_date_format($_smarty_tpl->getVariable('leadDetails')->value['LastModifiedDate'],'%b %e, %Y %l:%M%p');?>
,&nbsp;</i>
          </label>
          <?php }else{ ?><?php }?>
          
          <!-- IPAddress -->
          <?php if ($_smarty_tpl->getVariable('leadDetails')->value['IPAddress']!=''){?>
          <label form="EditLead" for="IPAddress" class="">IP Address:
            <i><?php echo $_smarty_tpl->getVariable('leadDetails')->value['IPAddress'];?>
</i>
          </label>
          <?php }else{ ?><?php }?>
        </div><!-- /lead information -->
          
      </form><!-- /editlead form -->
    </div><!-- /lead details -->
  </div><!-- /main col - lead content -->
</div><!-- /main row - edit lead -->

<?php $_template = new Smarty_Internal_Template("/core/back/viewleadfieldlist.tpl", $_smarty_tpl->smarty, $_smarty_tpl, $_smarty_tpl->cache_id, $_smarty_tpl->compile_id, null, null);
 echo $_template->getRenderedTemplate();?><?php $_template->updateParentVariables(0);?><?php unset($_template);?>
<div style='position:relative;clear:both;'></div>
<?php $_template = new Smarty_Internal_Template("/core/back/viewleadnotelist.tpl", $_smarty_tpl->smarty, $_smarty_tpl, $_smarty_tpl->cache_id, $_smarty_tpl->compile_id, null, null);
 echo $_template->getRenderedTemplate();?><?php $_template->updateParentVariables(0);?><?php unset($_template);?>
<?php $_template = new Smarty_Internal_Template("/core/back/viewleadtodolist.tpl", $_smarty_tpl->smarty, $_smarty_tpl, $_smarty_tpl->cache_id, $_smarty_tpl->compile_id, null, null);
 echo $_template->getRenderedTemplate();?><?php $_template->updateParentVariables(0);?><?php unset($_template);?>


 <script type='text/javascript'>
  $(function() {
    $( "#accordion" ).accordion({
      collapsible: true,
      autoHeight: false,
      heightStyle: "content"
    });
  });
  </script>
