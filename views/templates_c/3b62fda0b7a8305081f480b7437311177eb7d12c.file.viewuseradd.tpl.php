<?php /* Smarty version Smarty3-RC3, created on 2023-12-20 09:33:42
         compiled from "/var/www/html/soulegria/views/templates//core/back/viewuseradd.tpl" */ ?>
<?php /*%%SmartyHeaderCode:19880295796583176656cff7-97659872%%*/if(!defined('SMARTY_DIR')) exit('no direct access allowed');
$_smarty_tpl->decodeProperties(array (
  'file_dependency' => 
  array (
    '3b62fda0b7a8305081f480b7437311177eb7d12c' => 
    array (
      0 => '/var/www/html/soulegria/views/templates//core/back/viewuseradd.tpl',
      1 => 1696912392,
    ),
  ),
  'nocache_hash' => '19880295796583176656cff7-97659872',
  'function' => 
  array (
  ),
  'has_nocache_code' => false,
)); /*/%%SmartyHeaderCode%%*/?>
<div class="content-box row mgb40"><div class="col-sm-12"><h3 id='mn-subhd-h3'>Add User <?php echo $_smarty_tpl->getVariable('TipAdminUserAdd')->value;?>
</h3></div><div id='main_view' class="col-sm-12"><div class='pos-rel' id='UserDetails'><form id='EditUser' name='EditUser' onsubmit='return doHelper("EditUser","User","outer_content",1,"",0);' autocomplete='on'><input form='EditUser' type='hidden' id='Action' name='Action' value='add' /><div class="row"><div class="col-sm-12 col-lg-6"><div class="form-group"><label form='EditUser' for="FirstName" class="">First Name</label><input required='' form='EditUser' type='text' class='text-input form-control' name='FirstName' value='' pattern="[A-Za-z0-9-\s]{1,15}" title="This field can only contain letters, numbers, hyphens, & spaces (15 characters or less)." /></div></div><div class="col-sm-12 col-lg-6"><div class="form-group"><label form='EditUser' for="LastName" class="">Last Name</label><input required='' form='EditUser' type='text' class='text-input form-control' name='LastName' value='' pattern="[A-Za-z0-9-\s]{1,20}" title="This field can only contain letters, numbers, hyphens, & spaces (20 characters or less)." /></div></div></div><div class="row"><div class="col-sm-12 col-lg-6"><div class="form-group"><label form='EditUser' for="EmailAddress" class="">Email Address</label><input required='' form='EditUser' type='email' class='text-input form-control' name='EmailAddress' value='' /></div></div><div class="col-sm-12 col-lg-6"><div class="form-group"><label form='EditUser' for="Password" class="">Password</label><input required='' form='EditUser' type='password' class='text-input form-control' name='Password' value='' minlength='4' title="Password must be at least 4 characters." /></div></div></div><div class="row"><div class="col-sm-12 col-lg-6"><div class="form-group"><label form='EditUser' for="CompanyID" class="">Company</label><select form='EditUser' class="form-control" name='CompanyID'><?php  $_smarty_tpl->tpl_vars['myCompany'] = new Smarty_Variable;
 $_from = $_smarty_tpl->getVariable('companyList')->value; if (!is_array($_from) && !is_object($_from)) { settype($_from, 'array');}
if (count($_from) > 0){
    foreach ($_from as $_smarty_tpl->tpl_vars['myCompany']->key => $_smarty_tpl->tpl_vars['myCompany']->value){
?><option value='<?php echo $_smarty_tpl->tpl_vars['myCompany']->value['CompanyID'];?>
'><?php echo $_smarty_tpl->tpl_vars['myCompany']->value['CompanyName'];?>
</option><?php }} ?></select></div></div><div class="col-sm-12 col-lg-6"><div class="form-group mgb20"><label for="DepartmentID" class="">Department</label><select class="form-control" name="Department"><?php  $_smarty_tpl->tpl_vars['myDepartment'] = new Smarty_Variable;
 $_from = $_smarty_tpl->getVariable('departmentList')->value; if (!is_array($_from) && !is_object($_from)) { settype($_from, 'array');}
if (count($_from) > 0){
    foreach ($_from as $_smarty_tpl->tpl_vars['myDepartment']->key => $_smarty_tpl->tpl_vars['myDepartment']->value){
?><?php $_smarty_tpl->tpl_vars["deptID"] = new Smarty_variable($_smarty_tpl->tpl_vars['myDepartment']->value['DepartmentID'], null, null);?><?php $_smarty_tpl->tpl_vars["deptName"] = new Smarty_variable($_smarty_tpl->tpl_vars['myDepartment']->value['DepartmentName'], null, null);?><option value="<?php echo $_smarty_tpl->getVariable('deptID')->value;?>
"><?php echo $_smarty_tpl->getVariable('deptName')->value;?>
</option><?php }} ?></select></div></div></div><div class="row mgb20"><div class="col-sm-12"><div class="form-group"><button form='EditUser' class="<?php echo $_smarty_tpl->getVariable('ButtonSaveClasses')->value;?>
" type="submit" name="save" value="Save">SAVE NEW USER</button></div></div></div></form></div><div class='pos-rel clearboth'></div></div></div>