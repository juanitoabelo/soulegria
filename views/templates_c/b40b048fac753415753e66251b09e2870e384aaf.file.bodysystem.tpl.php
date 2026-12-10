<?php /* Smarty version Smarty3-RC3, created on 2021-02-24 01:27:52
         compiled from "/srv/www/soulegria/views/templates//core/back/bodysystem.tpl" */ ?>
<?php /*%%SmartyHeaderCode:155300000460360e085e3732-13549048%%*/if(!defined('SMARTY_DIR')) exit('no direct access allowed');
$_smarty_tpl->decodeProperties(array (
  'file_dependency' => 
  array (
    'b40b048fac753415753e66251b09e2870e384aaf' => 
    array (
      0 => '/srv/www/soulegria/views/templates//core/back/bodysystem.tpl',
      1 => 1608605623,
    ),
  ),
  'nocache_hash' => '155300000460360e085e3732-13549048',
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