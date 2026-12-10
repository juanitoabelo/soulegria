<?php /* Smarty version Smarty3-RC3, created on 2019-05-02 15:42:03
         compiled from "/var/www/html/cdp/views/templates//core/back/viewuseradd.tpl" */ ?>
<?php /*%%SmartyHeaderCode:12492226525ccb642b491a08-63586517%%*/if(!defined('SMARTY_DIR')) exit('no direct access allowed');
$_smarty_tpl->decodeProperties(array (
  'file_dependency' => 
  array (
    '55e7c6e44c2615d7cd64b510f89e8cf09950ef3f' => 
    array (
      0 => '/var/www/html/cdp/views/templates//core/back/viewuseradd.tpl',
      1 => 1554925899,
    ),
  ),
  'nocache_hash' => '12492226525ccb642b491a08-63586517',
  'function' => 
  array (
  ),
  'has_nocache_code' => false,
)); /*/%%SmartyHeaderCode%%*/?>
<div class="content-box row mgb40">
	<div class="<?php echo $_smarty_tpl->getVariable('Columns12')->value;?>
">
		<h3 id='mn-subhd-h3'>Add User <?php echo $_smarty_tpl->getVariable('TipAdminUserAdd')->value;?>
</h3>
	</div>
  
	<div id='main_view' class="<?php echo $_smarty_tpl->getVariable('Columns12')->value;?>
">
		<div class='pos-rel' id='UserDetails'>
			<form id='EditUser' name='EditUser' onsubmit='return doHelper("EditUser","User","outer_content",1,"",0);'>
				<input form='EditUser' type='hidden' id='Action' name='Action' value='add' />
        
				<div class="row">
					<div class="<?php echo $_smarty_tpl->getVariable('Columns12')->value;?>
">
						<div class="form-group">
							<label form='EditUser' for="FirstName" class="">First Name</label>
							<input autocomplete='on' required='' form='EditUser' type='text' class='text-input form-control' name='FirstName' value='' />
						</div>
					</div>
				</div>
        
				<div class="row">
					<div class="<?php echo $_smarty_tpl->getVariable('Columns12')->value;?>
">
						<div class="form-group">
							<label form='EditUser' for="LastName" class="">Last Name</label>
							<input autocomplete='on' required='' form='EditUser' type='text' class='text-input form-control' name='LastName' value='' />
						</div>
					</div>
				</div>
        
				<div class="row">
					<div class="<?php echo $_smarty_tpl->getVariable('Columns12')->value;?>
">
						<div class="form-group">
							<label form='EditUser' for="EmailAddress" class="">Email</label>
							<input autocomplete='on' required='' form='EditUser' type='email' class='text-input form-control' name='EmailAddress' value='' />
						</div>
					</div>
				</div>
        
				<div class="row">
					<div class="<?php echo $_smarty_tpl->getVariable('Columns12')->value;?>
">
						<div class="form-group">
							<label form='EditUser' for="Password" class="">Password</label>
							<input required='' form='EditUser' type='password' class='text-input form-control' name='Password' minlength='4' value='' />
						</div>
					</div>
				</div>
        
				<div class="row">
					<div class="<?php echo $_smarty_tpl->getVariable('Columns12')->value;?>
">
						<div class="form-group">
							<label form='EditUser' for="CompanyID" class="">Company</label>
							<select form='EditUser' class="form-control" name='CompanyID'>
								<?php  $_smarty_tpl->tpl_vars['myCompany'] = new Smarty_Variable;
 $_from = $_smarty_tpl->getVariable('companyList')->value; if (!is_array($_from) && !is_object($_from)) { settype($_from, 'array');}
if (count($_from) > 0){
    foreach ($_from as $_smarty_tpl->tpl_vars['myCompany']->key => $_smarty_tpl->tpl_vars['myCompany']->value){
?>
								<option value='<?php echo $_smarty_tpl->tpl_vars['myCompany']->value['CompanyID'];?>
'><?php echo $_smarty_tpl->tpl_vars['myCompany']->value['CompanyName'];?>
</option>
								<?php }} ?>
							</select>
						</div>
					</div>
				</div>
        
				<div class="row">
					<div class="<?php echo $_smarty_tpl->getVariable('Columns12')->value;?>
">
						<div class="form-group mgb20">
							<label form='EditUser' for="DepartmentID" class="">Department</label>
							<select form='EditUser' class="form-control" name='DepartmentID'>
								<?php  $_smarty_tpl->tpl_vars['myDepartment'] = new Smarty_Variable;
 $_from = $_smarty_tpl->getVariable('departmentList')->value; if (!is_array($_from) && !is_object($_from)) { settype($_from, 'array');}
if (count($_from) > 0){
    foreach ($_from as $_smarty_tpl->tpl_vars['myDepartment']->key => $_smarty_tpl->tpl_vars['myDepartment']->value){
?>
								<option value='<?php echo $_smarty_tpl->tpl_vars['myDepartment']->value['DepartmentID'];?>
'><?php echo $_smarty_tpl->tpl_vars['myDepartment']->value['DepartmentName'];?>
</option>
								<?php }} ?>
							</select>
						</div>
					</div>
				</div>

				<div class="row mgb20">
					<div class="<?php echo $_smarty_tpl->getVariable('Columns12')->value;?>
">
						<div class="form-group">
							<button form='EditUser' class="<?php echo $_smarty_tpl->getVariable('ButtonSaveClasses')->value;?>
" type="submit" name="save" value="Save">SAVE NEW USER</button>
						</div>
					</div>
				</div>
			</form>
		</div>
		<div class='pos-rel clearboth'></div>
	</div>
</div>