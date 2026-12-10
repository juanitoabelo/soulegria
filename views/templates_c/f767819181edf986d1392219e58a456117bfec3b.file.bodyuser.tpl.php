<?php /* Smarty version Smarty3-RC3, created on 2019-05-02 15:41:57
         compiled from "/var/www/html/cdp/views/templates//core/back/bodyuser.tpl" */ ?>
<?php /*%%SmartyHeaderCode:16398921025ccb6425192ad6-14122667%%*/if(!defined('SMARTY_DIR')) exit('no direct access allowed');
$_smarty_tpl->decodeProperties(array (
  'file_dependency' => 
  array (
    'f767819181edf986d1392219e58a456117bfec3b' => 
    array (
      0 => '/var/www/html/cdp/views/templates//core/back/bodyuser.tpl',
      1 => 1554925899,
    ),
  ),
  'nocache_hash' => '16398921025ccb6425192ad6-14122667',
  'function' => 
  array (
  ),
  'has_nocache_code' => false,
)); /*/%%SmartyHeaderCode%%*/?>
<?php $_template = new Smarty_Internal_Template("/core/back/backheader.tpl", $_smarty_tpl->smarty, $_smarty_tpl, $_smarty_tpl->cache_id, $_smarty_tpl->compile_id, null, null);
 echo $_template->getRenderedTemplate();?><?php $_template->updateParentVariables(0);?><?php unset($_template);?>
<form id='AddUserForm' name='AddUserForm'><input type='hidden' id='Action' name='Action' value='viewadd' /></form><div id='outer_content' class=''><div class='row mgb0'><div class='col-md-12'><h3 id='mn-subhd-h3'>Users</h3></div></div><div class="panel"><form id='SearchForm' name='SearchForm' onsubmit='return doHelper("SearchForm","User","main_view",1,"",1);'><input type='hidden' id='Action' name='Action' value='search' /><div class="panel-body"><div class="row"><div class="col-md-6"><div class="form-group"><label for="SearchVal" class="">Search Users</label><input type='text' class='text-input form-control' name='SearchVal' value='' /></div></div><div class="col-md-6"><div class="form-group"><label for="SearchBy" class="">Department</label><select class="form-control" name='DepartmentID'><?php  $_smarty_tpl->tpl_vars['myDepartment'] = new Smarty_Variable;
 $_from = $_smarty_tpl->getVariable('departmentList')->value; if (!is_array($_from) && !is_object($_from)) { settype($_from, 'array');}
if (count($_from) > 0){
    foreach ($_from as $_smarty_tpl->tpl_vars['myDepartment']->key => $_smarty_tpl->tpl_vars['myDepartment']->value){
?><option value='<?php echo $_smarty_tpl->tpl_vars['myDepartment']->value['DepartmentID'];?>
'><?php echo $_smarty_tpl->tpl_vars['myDepartment']->value['DepartmentName'];?>
</option><?php }} ?></select></div></div></div></div><div class="panel-footer clearfix"><?php echo $_smarty_tpl->getVariable('ButtonViewO')->value;?>
View Users<?php echo $_smarty_tpl->getVariable('ButtonViewC')->value;?>
</div></form></div><div class='row mgb0'><div class='col-md-12'><h3 id='mn-subhd-h3' class='fntsz20'>Results</h3></div></div><div id="main_view"></div></div>
<?php $_template = new Smarty_Internal_Template("/core/back/backfooter.tpl", $_smarty_tpl->smarty, $_smarty_tpl, $_smarty_tpl->cache_id, $_smarty_tpl->compile_id, null, null);
 echo $_template->getRenderedTemplate();?><?php $_template->updateParentVariables(0);?><?php unset($_template);?>