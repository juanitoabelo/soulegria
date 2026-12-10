<?php /* Smarty version Smarty3-RC3, created on 2019-05-02 15:42:08
         compiled from "/var/www/html/cdp/views/templates//core/back/viewuserpermissionlist.tpl" */ ?>
<?php /*%%SmartyHeaderCode:14315813575ccb64304f1d39-13354333%%*/if(!defined('SMARTY_DIR')) exit('no direct access allowed');
$_smarty_tpl->decodeProperties(array (
  'file_dependency' => 
  array (
    'cebfd23c8a391759b10c591607c031c436cbd391' => 
    array (
      0 => '/var/www/html/cdp/views/templates//core/back/viewuserpermissionlist.tpl',
      1 => 1554925899,
    ),
  ),
  'nocache_hash' => '14315813575ccb64304f1d39-13354333',
  'function' => 
  array (
  ),
  'has_nocache_code' => false,
)); /*/%%SmartyHeaderCode%%*/?>
<div class="content-box row">
	<div class="<?php echo $_smarty_tpl->getVariable('Columns12')->value;?>
">
		<h3 id='mn-subhd-h3'>Permission List</h3>
	</div>
  
	<div class="content-box-content <?php echo $_smarty_tpl->getVariable('Columns12')->value;?>
">
		<div style='position:relative;' id='MerchantList'>
			<form id='AddPForm' name='AddPForm' onsubmit='return doHelper("AddPForm","UserPermission","outer_content",1,"",0);'>
				<input form='AddPForm' type='hidden' id='Action' name='Action' value='add' />
				<input form='AddPForm' type='hidden' id='UserID' name='UserID' value='<?php echo $_smarty_tpl->getVariable('userDetails')->value['UserID'];?>
' />
        <span class='fntsz14 disp-b'>Select Permissions</span><br />
        
				<select form='AddPForm' id='PermissionID' class='form-control form-inline disp-ib mgb20' name='PermissionID' style="width:200px;">
					<?php  $_smarty_tpl->tpl_vars['myPermissions'] = new Smarty_Variable;
 $_from = $_smarty_tpl->getVariable('permissionList')->value; if (!is_array($_from) && !is_object($_from)) { settype($_from, 'array');}
if (count($_from) > 0){
    foreach ($_from as $_smarty_tpl->tpl_vars['myPermissions']->key => $_smarty_tpl->tpl_vars['myPermissions']->value){
?>
					<option value='<?php echo $_smarty_tpl->tpl_vars['myPermissions']->value['PermissionID'];?>
' class='disp-ib'><?php echo $_smarty_tpl->tpl_vars['myPermissions']->value['PermissionName'];?>
</option>
					<?php }} ?>
          <input form='AddPForm' type='submit' class='btn btn-default disp-ib mgl10 mgb20' value='Add' />
				</select>
			</form>
      
      <table id='sorttable' cellspacing='1' class='table table-striped table-hover table-sm tablesorter'>
        <thead class='thead-default'>
          <tr class='fntsz14'>
						<th>Permission Name</th>
						<th>Remove?</th>
					</tr>
				</thead>
				<tbody>
					<?php  $_smarty_tpl->tpl_vars['myPermission'] = new Smarty_Variable;
 $_from = $_smarty_tpl->getVariable('userPermissionList')->value; if (!is_array($_from) && !is_object($_from)) { settype($_from, 'array');}
if (count($_from) > 0){
    foreach ($_from as $_smarty_tpl->tpl_vars['myPermission']->key => $_smarty_tpl->tpl_vars['myPermission']->value){
?>
          <tr class='fntsz14'>
						<td>
							<?php echo $_smarty_tpl->tpl_vars['myPermission']->value['PermissionName'];?>

						</td>
						<td>
							<form id='Remove<?php echo $_smarty_tpl->tpl_vars['myPermission']->value['PermissionID'];?>
' name='Remove<?php echo $_smarty_tpl->tpl_vars['myPermission']->value['PermissionID'];?>
' onsubmit='return doHelper("Remove<?php echo $_smarty_tpl->tpl_vars['myPermission']->value['PermissionID'];?>
","UserPermission","outer_content",1,"",0);'>
								<input form='Remove<?php echo $_smarty_tpl->tpl_vars['myPermission']->value['PermissionID'];?>
' type='hidden' id='Action' name='Action' value='remove' />
								<input form='Remove<?php echo $_smarty_tpl->tpl_vars['myPermission']->value['PermissionID'];?>
' type='hidden' id='PermissionID' name='PermissionID' value='<?php echo $_smarty_tpl->tpl_vars['myPermission']->value['PermissionID'];?>
' />
								<input form='Remove<?php echo $_smarty_tpl->tpl_vars['myPermission']->value['PermissionID'];?>
' type='hidden' id='UserID' name='UserID' value='<?php echo $_smarty_tpl->getVariable('userDetails')->value['UserID'];?>
' />
								<input form='Remove<?php echo $_smarty_tpl->tpl_vars['myPermission']->value['PermissionID'];?>
' type='submit' class='btn btn-danger removeButton' value='delete' />
							</form>
						</td>
					</tr>
					<?php }} ?>
				</tbody>
			</table>
		</div>
	</div>
</div>