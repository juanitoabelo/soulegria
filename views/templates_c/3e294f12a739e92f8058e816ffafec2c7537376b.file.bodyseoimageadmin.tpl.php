<?php /* Smarty version Smarty3-RC3, created on 2024-05-13 11:28:06
         compiled from "/var/www/html/soulegria/views/templates//core/back/bodyseoimageadmin.tpl" */ ?>
<?php /*%%SmartyHeaderCode:105183877166424da695ada0-78058115%%*/if(!defined('SMARTY_DIR')) exit('no direct access allowed');
$_smarty_tpl->decodeProperties(array (
  'file_dependency' => 
  array (
    '3e294f12a739e92f8058e816ffafec2c7537376b' => 
    array (
      0 => '/var/www/html/soulegria/views/templates//core/back/bodyseoimageadmin.tpl',
      1 => 1696912383,
    ),
  ),
  'nocache_hash' => '105183877166424da695ada0-78058115',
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