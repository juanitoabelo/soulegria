<?php /* Smarty version Smarty3-RC3, created on 2019-12-23 16:27:11
         compiled from "/var/www/html/canopy/views/templates//core/back/bodyseoimageadmin.tpl" */ ?>
<?php /*%%SmartyHeaderCode:775734475e014d4f0d0d90-89277953%%*/if(!defined('SMARTY_DIR')) exit('no direct access allowed');
$_smarty_tpl->decodeProperties(array (
  'file_dependency' => 
  array (
    '478543c59374767fd4ded84b0e2e08f53ecceca4' => 
    array (
      0 => '/var/www/html/canopy/views/templates//core/back/bodyseoimageadmin.tpl',
      1 => 1577143428,
    ),
  ),
  'nocache_hash' => '775734475e014d4f0d0d90-89277953',
  'function' => 
  array (
  ),
  'has_nocache_code' => false,
)); /*/%%SmartyHeaderCode%%*/?>
<?php $_template = new Smarty_Internal_Template("/core/back/backheader.tpl", $_smarty_tpl->smarty, $_smarty_tpl, $_smarty_tpl->cache_id, $_smarty_tpl->compile_id, null, null);
 echo $_template->getRenderedTemplate();?><?php $_template->updateParentVariables(0);?><?php unset($_template);?>
<form id='AddImageForm' name='AddImageForm'><input type='hidden' id='Action' name='Action' value='viewadd' /></form><form id='AddImageBulkForm' name='AddImageBulkForm'><input type='hidden' id='Action' name='Action' value='viewaddbulk' /></form><div id='outer_content' class=''><?php $_template = new Smarty_Internal_Template("/core/back/viewsearchimage.tpl", $_smarty_tpl->smarty, $_smarty_tpl, $_smarty_tpl->cache_id, $_smarty_tpl->compile_id, null, null);
 echo $_template->getRenderedTemplate();?><?php $_template->updateParentVariables(0);?><?php unset($_template);?></div>
<?php $_template = new Smarty_Internal_Template("/core/back/backfooter.tpl", $_smarty_tpl->smarty, $_smarty_tpl, $_smarty_tpl->cache_id, $_smarty_tpl->compile_id, null, null);
 echo $_template->getRenderedTemplate();?><?php $_template->updateParentVariables(0);?><?php unset($_template);?>