<?php /* Smarty version Smarty3-RC3, created on 2019-11-26 13:55:54
         compiled from "/var/www/html/canopy/views/templates//core/back/bodypagesadmin.tpl" */ ?>
<?php /*%%SmartyHeaderCode:16737176225ddd915ad4bc20-52634189%%*/if(!defined('SMARTY_DIR')) exit('no direct access allowed');
$_smarty_tpl->decodeProperties(array (
  'file_dependency' => 
  array (
    '1186860feaabe7680b5569592e66dba4e6541b99' => 
    array (
      0 => '/var/www/html/canopy/views/templates//core/back/bodypagesadmin.tpl',
      1 => 1574801312,
    ),
  ),
  'nocache_hash' => '16737176225ddd915ad4bc20-52634189',
  'function' => 
  array (
  ),
  'has_nocache_code' => false,
)); /*/%%SmartyHeaderCode%%*/?>
<?php $_template = new Smarty_Internal_Template("/core/back/backheader.tpl", $_smarty_tpl->smarty, $_smarty_tpl, $_smarty_tpl->cache_id, $_smarty_tpl->compile_id, null, null);
 echo $_template->getRenderedTemplate();?><?php $_template->updateParentVariables(0);?><?php unset($_template);?>
<form id='ViewAddPage' name='ViewAddPage'><input type='hidden' id='Action' name='Action' value='viewadd' /></form><div id='outer_content' class=''><div class='row mgb0'><div class='<?php echo $_smarty_tpl->getVariable('Columns12')->value;?>
'><h3 id='mn-subhd-h3'>Pages</h3></div></div><div class="panel"><form id='SearchForm' name='SearchForm' onsubmit='return doHelper("SearchForm","Page","main_view",1,"",1);'><input type='hidden' id='Action' name='Action' value='search' /><div class="panel-body"><div class="row"><div class="<?php echo $_smarty_tpl->getVariable('Columns12')->value;?>
"><div class="form-group"><label for="search" class="">Search Pages</label><select name='Status' class="form-control"><option value='Active'>Active</option><option value='404'>404</option></select></div></div></div></div><div class="panel-footer clearfix"><button type="submit" name="Go" class="btn btn-default form-inline pull-left">View Pages</button></div></form></div><div class='row mgb0'><div class='<?php echo $_smarty_tpl->getVariable('Columns12')->value;?>
'><h3 id='mn-subhd-h3' class='fntsz20'>Results</h3></div></div><div id="main_view"><?php $_template = new Smarty_Internal_Template("/core/back/viewpagelist.tpl", $_smarty_tpl->smarty, $_smarty_tpl, $_smarty_tpl->cache_id, $_smarty_tpl->compile_id, null, null);
 echo $_template->getRenderedTemplate();?><?php $_template->updateParentVariables(0);?><?php unset($_template);?></div></div>
<?php $_template = new Smarty_Internal_Template("/core/back/backfooter.tpl", $_smarty_tpl->smarty, $_smarty_tpl, $_smarty_tpl->cache_id, $_smarty_tpl->compile_id, null, null);
 echo $_template->getRenderedTemplate();?><?php $_template->updateParentVariables(0);?><?php unset($_template);?>