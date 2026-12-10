<?php /* Smarty version Smarty3-RC3, created on 2021-01-06 12:19:06
         compiled from "/srv/www/soulegria/views/templates//core/back/bodymenuadmin.tpl" */ ?>
<?php /*%%SmartyHeaderCode:6822585635ff60d2a05bc19-22491430%%*/if(!defined('SMARTY_DIR')) exit('no direct access allowed');
$_smarty_tpl->decodeProperties(array (
  'file_dependency' => 
  array (
    '607838f206ce488a76c4e796b110c754c31d3032' => 
    array (
      0 => '/srv/www/soulegria/views/templates//core/back/bodymenuadmin.tpl',
      1 => 1608605623,
    ),
  ),
  'nocache_hash' => '6822585635ff60d2a05bc19-22491430',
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