<?php /* Smarty version Smarty3-RC3, created on 2018-01-25 20:12:39
         compiled from "/var/www/html/canopy/views/templates//core/back/viewleadaddmedicaid.tpl" */ ?>
<?php /*%%SmartyHeaderCode:5306358765a6a9ca7e6eed0-43140880%%*/if(!defined('SMARTY_DIR')) exit('no direct access allowed');
$_smarty_tpl->decodeProperties(array (
  'file_dependency' => 
  array (
    '37562cc271f8187ce2d369febd689fe81d3b6e46' => 
    array (
      0 => '/var/www/html/canopy/views/templates//core/back/viewleadaddmedicaid.tpl',
      1 => 1506120372,
    ),
  ),
  'nocache_hash' => '5306358765a6a9ca7e6eed0-43140880',
  'function' => 
  array (
  ),
  'has_nocache_code' => false,
)); /*/%%SmartyHeaderCode%%*/?>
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
				<input type='hidden' id='IPAddress' name='IPAddress' value='<?php echo $_smarty_tpl->getVariable('IPAddress')->value;?>
' />
				<input type='hidden' id='OrderURL' name='OrderURL' value='<?php echo $_smarty_tpl->getVariable('THEFULLURL')->value;?>
protected/client/' />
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
								<?php  $_smarty_tpl->tpl_vars['myCampaign'] = new Smarty_Variable;
 $_from = $_smarty_tpl->getVariable('campaignList')->value; if (!is_array($_from) && !is_object($_from)) { settype($_from, 'array');}
if (count($_from) > 0){
    foreach ($_from as $_smarty_tpl->tpl_vars['myCampaign']->key => $_smarty_tpl->tpl_vars['myCampaign']->value){
?>
								<option value='<?php echo $_smarty_tpl->tpl_vars['myCampaign']->value['CampaignID'];?>
'><?php echo $_smarty_tpl->tpl_vars['myCampaign']->value['CampaignName'];?>
</option>
								<?php }} ?>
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
								<?php  $_smarty_tpl->tpl_vars['myUser'] = new Smarty_Variable;
 $_from = $_smarty_tpl->getVariable('coUserList')->value; if (!is_array($_from) && !is_object($_from)) { settype($_from, 'array');}
if (count($_from) > 0){
    foreach ($_from as $_smarty_tpl->tpl_vars['myUser']->key => $_smarty_tpl->tpl_vars['myUser']->value){
?>
								<?php if ($_smarty_tpl->tpl_vars['myUser']->value['IsRep']==1){?>
								<?php if ($_smarty_tpl->tpl_vars['myUser']->value['UserStatus']=='Active'){?>
								<option value='<?php echo $_smarty_tpl->tpl_vars['myUser']->value['UserID'];?>
'><?php echo $_smarty_tpl->tpl_vars['myUser']->value['FirstName'];?>
 <?php echo $_smarty_tpl->tpl_vars['myUser']->value['LastName'];?>
</option>
								<?php }?>
								<?php }else{ ?>
								<?php if ($_smarty_tpl->getVariable('permissions')->value['backlinklms']==1){?>
								<?php if ($_smarty_tpl->tpl_vars['myUser']->value['UserID']==$_smarty_tpl->getVariable('userID')->value){?>
								<option SELECTED value='<?php echo $_smarty_tpl->tpl_vars['myUser']->value['UserID'];?>
'><?php echo $_smarty_tpl->tpl_vars['myUser']->value['FirstName'];?>
 <?php echo $_smarty_tpl->tpl_vars['myUser']->value['LastName'];?>
</option>
								<?php }?>
								<?php }?>
								<?php }?>
								<?php }} ?>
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