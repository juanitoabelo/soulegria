<?php /* Smarty version Smarty3-RC3, created on 2019-05-02 12:25:54
         compiled from "/var/www/html/cdp/views/templates//core/back/bodymenuadmin.tpl" */ ?>
<?php /*%%SmartyHeaderCode:2966915285ccb3632c2e732-66177962%%*/if(!defined('SMARTY_DIR')) exit('no direct access allowed');
$_smarty_tpl->decodeProperties(array (
  'file_dependency' => 
  array (
    '72d94d4d335c0cbefb73b7cdc7f58c4664990ec5' => 
    array (
      0 => '/var/www/html/cdp/views/templates//core/back/bodymenuadmin.tpl',
      1 => 1554925899,
    ),
  ),
  'nocache_hash' => '2966915285ccb3632c2e732-66177962',
  'function' => 
  array (
  ),
  'has_nocache_code' => false,
)); /*/%%SmartyHeaderCode%%*/?>
<?php $_template = new Smarty_Internal_Template("/core/back/backheader.tpl", $_smarty_tpl->smarty, $_smarty_tpl, $_smarty_tpl->cache_id, $_smarty_tpl->compile_id, null, null);
 echo $_template->getRenderedTemplate();?><?php $_template->updateParentVariables(0);?><?php unset($_template);?>

<form id='ViewAddMenu' name='ViewAddMenu'><input type='hidden' id='Action' name='Action' value='viewadd' /></form><div id='outer_content' class=''><div class='row mgb0'><div class='<?php echo $_smarty_tpl->getVariable('Columns12')->value;?>
'><h3 id='mn-subhd-h3'>Menu</h3></div></div><div class="panel"><form id='SearchForm' name='SearchForm' onsubmit='return doHelper("SearchForm","menubuilder","main_view",1,"",1);'><input type='hidden' id='Action' name='Action' value='search' /><div class="panel-body"><div class="row"><div class="<?php echo $_smarty_tpl->getVariable('Columns12')->value;?>
"><div class="form-group"><label for="search" class="">Search Menu Items</label></div></div></div></div><div class="panel-footer clearfix"><button type="submit" name="Go" class="btn btn-default form-inline pull-left">View Menu Items</button></div></form></div><div class='row mgb0'><div class='<?php echo $_smarty_tpl->getVariable('Columns12')->value;?>
'><h3 id='mn-subhd-h3' class='fntsz20'>Results</h3></div></div><div id="main_view"><?php $_template = new Smarty_Internal_Template("/core/back/viewmenulist.tpl", $_smarty_tpl->smarty, $_smarty_tpl, $_smarty_tpl->cache_id, $_smarty_tpl->compile_id, null, null);
 echo $_template->getRenderedTemplate();?><?php $_template->updateParentVariables(0);?><?php unset($_template);?></div></div>
<?php $_template = new Smarty_Internal_Template("/core/back/backfooter.tpl", $_smarty_tpl->smarty, $_smarty_tpl, $_smarty_tpl->cache_id, $_smarty_tpl->compile_id, null, null);
 echo $_template->getRenderedTemplate();?><?php $_template->updateParentVariables(0);?><?php unset($_template);?>