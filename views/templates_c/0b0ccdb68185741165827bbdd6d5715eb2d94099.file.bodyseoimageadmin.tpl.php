<?php /* Smarty version Smarty3-RC3, created on 2021-02-08 13:26:26
         compiled from "/srv/www/soulegria/views/templates//core/back/bodyseoimageadmin.tpl" */ ?>
<?php /*%%SmartyHeaderCode:84075877260219e72bc68c3-76291161%%*/if(!defined('SMARTY_DIR')) exit('no direct access allowed');
$_smarty_tpl->decodeProperties(array (
  'file_dependency' => 
  array (
    '0b0ccdb68185741165827bbdd6d5715eb2d94099' => 
    array (
      0 => '/srv/www/soulegria/views/templates//core/back/bodyseoimageadmin.tpl',
      1 => 1608605623,
    ),
  ),
  'nocache_hash' => '84075877260219e72bc68c3-76291161',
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