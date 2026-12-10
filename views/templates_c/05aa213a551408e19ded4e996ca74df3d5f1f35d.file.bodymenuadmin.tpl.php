<?php /* Smarty version Smarty3-RC3, created on 2019-12-17 14:57:00
         compiled from "/var/www/html/canopy/views/templates//core/back/bodymenuadmin.tpl" */ ?>
<?php /*%%SmartyHeaderCode:8346866235df94f2c5e2708-72337235%%*/if(!defined('SMARTY_DIR')) exit('no direct access allowed');
$_smarty_tpl->decodeProperties(array (
  'file_dependency' => 
  array (
    '05aa213a551408e19ded4e996ca74df3d5f1f35d' => 
    array (
      0 => '/var/www/html/canopy/views/templates//core/back/bodymenuadmin.tpl',
      1 => 1576619813,
    ),
  ),
  'nocache_hash' => '8346866235df94f2c5e2708-72337235',
  'function' => 
  array (
  ),
  'has_nocache_code' => false,
)); /*/%%SmartyHeaderCode%%*/?>
<?php $_template = new Smarty_Internal_Template("/core/back/backheader.tpl", $_smarty_tpl->smarty, $_smarty_tpl, $_smarty_tpl->cache_id, $_smarty_tpl->compile_id, null, null);
 echo $_template->getRenderedTemplate();?><?php $_template->updateParentVariables(0);?><?php unset($_template);?>
<form id='ViewAddMenu' name='ViewAddMenu'><input type='hidden' id='Action' name='Action' value='viewadd' /></form><div id='outer_content' class=''><div class='row mgb0'><div class='col-sm-12'><h3 id='mn-subhd-h3'>Main Navigation Menu</h3></div></div><div class="panel"><form id='SearchForm' name='SearchForm' onsubmit='return doHelper("SearchForm","menubuilder","main_view",1,"",1);'><input type='hidden' id='Action' name='Action' value='search' /><div class="panel-body"><div class="row"><div class="col-sm-12"><div class="form-group"><label for="search" class="">Search Menu Items</label></div></div></div></div><!-- /.panel-body --><div class="panel-footer clearfix"><button type="submit" name="Go" class="btn btn-default form-inline pull-left">View Menu Items</button></div></form></div><!-- /.panel --><div class='row mgb0'><div class='col-sm-12'><h3 id='mn-subhd-h3' class='fntsz20'>Results</h3></div></div><div id="main_view"><?php $_template = new Smarty_Internal_Template("/core/back/viewmenulist.tpl", $_smarty_tpl->smarty, $_smarty_tpl, $_smarty_tpl->cache_id, $_smarty_tpl->compile_id, null, null);
 echo $_template->getRenderedTemplate();?><?php $_template->updateParentVariables(0);?><?php unset($_template);?></div></div><!-- /#outer_content -->
<?php $_template = new Smarty_Internal_Template("/core/back/backfooter.tpl", $_smarty_tpl->smarty, $_smarty_tpl, $_smarty_tpl->cache_id, $_smarty_tpl->compile_id, null, null);
 echo $_template->getRenderedTemplate();?><?php $_template->updateParentVariables(0);?><?php unset($_template);?>