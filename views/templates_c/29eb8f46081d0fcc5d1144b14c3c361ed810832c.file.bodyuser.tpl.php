<?php /* Smarty version Smarty3-RC3, created on 2023-11-21 17:46:31
         compiled from "/var/www/html/soulegria/views/templates//core/back/bodyuser.tpl" */ ?>
<?php /*%%SmartyHeaderCode:1902426684655d4f67a2b3f6-74334554%%*/if(!defined('SMARTY_DIR')) exit('no direct access allowed');
$_smarty_tpl->decodeProperties(array (
  'file_dependency' => 
  array (
    '29eb8f46081d0fcc5d1144b14c3c361ed810832c' => 
    array (
      0 => '/var/www/html/soulegria/views/templates//core/back/bodyuser.tpl',
      1 => 1696912415,
    ),
  ),
  'nocache_hash' => '1902426684655d4f67a2b3f6-74334554',
  'function' => 
  array (
  ),
  'has_nocache_code' => false,
)); /*/%%SmartyHeaderCode%%*/?>
<?php ob_start();?><?php echo ($_smarty_tpl->getVariable('userID')->value==1)||$_smarty_tpl->getVariable('userID')->value==2||$_smarty_tpl->getVariable('userID')->value==5||$_smarty_tpl->getVariable('userID')->value==9||$_smarty_tpl->getVariable('userID')->value==49;?>
<?php $_tmp1=ob_get_clean();?><?php $_smarty_tpl->tpl_vars["devUserLoggedin"] = new Smarty_variable($_tmp1, null, null);?>
<?php ob_start();?><?php echo ($_smarty_tpl->getVariable('userID')->value!=1)||$_smarty_tpl->getVariable('userID')->value!=2||$_smarty_tpl->getVariable('userID')->value!=5||$_smarty_tpl->getVariable('userID')->value!=9||$_smarty_tpl->getVariable('userID')->value!=49;?>
<?php $_tmp2=ob_get_clean();?><?php $_smarty_tpl->tpl_vars["notDevUserLoggedin"] = new Smarty_variable($_tmp2, null, null);?>
<?php $_template = new Smarty_Internal_Template("core/back/backheader.tpl", $_smarty_tpl->smarty, $_smarty_tpl, $_smarty_tpl->cache_id, $_smarty_tpl->compile_id, null, null);
 echo $_template->getRenderedTemplate();?><?php $_template->updateParentVariables(0);?><?php unset($_template);?>
<form id='AddUserForm' name='AddUserForm'><input type='hidden' id='Action' name='Action' value='viewadd' /></form><div id='outer_content' class=''><div class='row mgb0'><div class='col-md-12'><h3 id='mn-subhd-h3'>Users</h3></div></div><div class="panel"><form id='SearchForm' name='SearchForm' onsubmit='return doHelper("SearchForm","User","main_view",1,"",1);'><input type='hidden' id='Action' name='Action' value='search' /><div class="panel-body"><div class="row"><div class="col-md-6"><div class="form-group"><label for="SearchVal" class="">Search Users</label><input type='text' class='text-input form-control' name='SearchVal' value='' /></div></div><!-- /.col --><div class="col-md-6"><div class="form-group"><label for="SearchBy" class="">Department</label><select class="form-control" name='DepartmentID'><option value="">All</option><?php  $_smarty_tpl->tpl_vars['myDepartment'] = new Smarty_Variable;
 $_from = $_smarty_tpl->getVariable('departmentList')->value; if (!is_array($_from) && !is_object($_from)) { settype($_from, 'array');}
if (count($_from) > 0){
    foreach ($_from as $_smarty_tpl->tpl_vars['myDepartment']->key => $_smarty_tpl->tpl_vars['myDepartment']->value){
?><?php $_smarty_tpl->tpl_vars["deptID"] = new Smarty_variable($_smarty_tpl->tpl_vars['myDepartment']->value['DepartmentID'], null, null);?><?php $_smarty_tpl->tpl_vars["deptName"] = new Smarty_variable($_smarty_tpl->tpl_vars['myDepartment']->value['DepartmentName'], null, null);?><option value="<?php echo $_smarty_tpl->getVariable('deptID')->value;?>
"><?php echo $_smarty_tpl->getVariable('deptName')->value;?>
</option><?php }} ?></select></div></div><!-- /.col --></div><!-- /.row --></div><!-- /.panel-body --><div class="panel-footer clearfix"><?php echo $_smarty_tpl->getVariable('ButtonViewO')->value;?>
View Users<?php echo $_smarty_tpl->getVariable('ButtonViewC')->value;?>
</div></form></div><div class='row mgb0'><div class='col-md-12'><h3 id='mn-subhd-h3' class='fntsz20'>Results</h3></div></div><div id="main_view"></div></div>
<?php $_template = new Smarty_Internal_Template("core/back/backfooter.tpl", $_smarty_tpl->smarty, $_smarty_tpl, $_smarty_tpl->cache_id, $_smarty_tpl->compile_id, null, null);
 echo $_template->getRenderedTemplate();?><?php $_template->updateParentVariables(0);?><?php unset($_template);?>