<?php /* Smarty version Smarty3-RC3, created on 2019-05-01 14:28:46
         compiled from "/var/www/html/cdp/views/templates//core/back/bodyseoimageadmin.tpl" */ ?>
<?php /*%%SmartyHeaderCode:21099769585cca017e4bf236-48596465%%*/if(!defined('SMARTY_DIR')) exit('no direct access allowed');
$_smarty_tpl->decodeProperties(array (
  'file_dependency' => 
  array (
    '601c44bbe5c36823a57b0d695299740b77f4123c' => 
    array (
      0 => '/var/www/html/cdp/views/templates//core/back/bodyseoimageadmin.tpl',
      1 => 1554925899,
    ),
  ),
  'nocache_hash' => '21099769585cca017e4bf236-48596465',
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