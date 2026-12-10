<?php /* Smarty version Smarty3-RC3, created on 2020-04-28 17:18:40
         compiled from "/var/www/html/canopy/views/templates//core/back/bodysystem.tpl" */ ?>
<?php /*%%SmartyHeaderCode:13101962455ea8b9d01a8882-20375515%%*/if(!defined('SMARTY_DIR')) exit('no direct access allowed');
$_smarty_tpl->decodeProperties(array (
  'file_dependency' => 
  array (
    'ad06f74b68bbb4902cf033503ebaae5b4a3c089c' => 
    array (
      0 => '/var/www/html/canopy/views/templates//core/back/bodysystem.tpl',
      1 => 1581013745,
    ),
  ),
  'nocache_hash' => '13101962455ea8b9d01a8882-20375515',
  'function' => 
  array (
  ),
  'has_nocache_code' => false,
)); /*/%%SmartyHeaderCode%%*/?>
<?php $_template = new Smarty_Internal_Template("/core/back/backheader.tpl", $_smarty_tpl->smarty, $_smarty_tpl, $_smarty_tpl->cache_id, $_smarty_tpl->compile_id, null, null);
 echo $_template->getRenderedTemplate();?><?php $_template->updateParentVariables(0);?><?php unset($_template);?>
<div id='outer_content' class=''><div class='row mgb0'><div class='col-sm-12'><h3 id='mn-subhd-h3' class="mgb20">Header Options</h3><p class="mgb20 fntsz15"><i>* Here, you can include custom styles (css) or scripts to the <span class="clr-danger">&lt;head&gt;</span> section of the page.</i></p></div></div><div class="panel " ><form id='SearchForm' name='SearchForm' onsubmit='return doHelper("SearchForm","System","main_view",1,"",1);'><input type='hidden' id='Action' name='Action' value='search' /><div class="panel-body"></div><div class="panel-footer clearfix"><button type="submit" name="Go" class="btn btn-default form-inline pull-left">View System Tools</button></div></form></div><div class='row mgb0'><div class='col-sm-12'><h3 id='mn-subhd-h3' class='fntsz20'>Results</h3></div></div><div id="main_view" ></div></div>
<?php $_template = new Smarty_Internal_Template("/core/back/backfooter.tpl", $_smarty_tpl->smarty, $_smarty_tpl, $_smarty_tpl->cache_id, $_smarty_tpl->compile_id, null, null);
 echo $_template->getRenderedTemplate();?><?php $_template->updateParentVariables(0);?><?php unset($_template);?>