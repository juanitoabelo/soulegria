<?php /* Smarty version Smarty3-RC3, created on 2020-02-02 09:46:10
         compiled from "/var/www/html/canopy/views/templates//core/back/viewleadadd.tpl" */ ?>
<?php /*%%SmartyHeaderCode:142403656659dfe13dab9cb4-05288850%%*/if(!defined('SMARTY_DIR')) exit('no direct access allowed');
$_smarty_tpl->decodeProperties(array (
  'file_dependency' => 
  array (
    '95241e0902a26edad7fbceb7cad86c91cca200ec' => 
    array (
      0 => '/var/www/html/canopy/views/templates//core/back/viewleadadd.tpl',
      1 => 1554925899,
    ),
  ),
  'nocache_hash' => '142403656659dfe13dab9cb4-05288850',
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
							<label for="InitialDisposition" class="">Source</label>
							<select class="form-control" name="InitialDisposition">
								<option value='6'>Phone Call</option>
								<option value='4'>Missed Call</option>
								<option value='5'>Form Fill</option>
							</select>
						</div>
					</div>
				</div>
				<?php if ($_smarty_tpl->getVariable('permissions')->value['backlinklms']==1){?>
				<input type='hidden' name='Status' value='Backlink' />
				<?php }else{ ?>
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
				<?php }?>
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
				<?php if ($_smarty_tpl->getVariable('permissions')->value['backlinklms']==1){?>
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
				<?php }else{ ?>
				<div class="row">
					<div class="col-md-12">
						<div class="form-group">
							<a onclick='$("#the_pcpro").show();return false;' href='#'>Show Parent/Child Profile</a>
						</div>
					</div>
				</div>
				<?php }?>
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