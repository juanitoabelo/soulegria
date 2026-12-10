<?php /* Smarty version Smarty3-RC3, created on 2024-03-15 23:35:15
         compiled from "/var/www/html/soulegria/views/templates//core/back/bodysystem.tpl" */ ?>
<?php /*%%SmartyHeaderCode:6841185865f52f93106c57-84986572%%*/if(!defined('SMARTY_DIR')) exit('no direct access allowed');
$_smarty_tpl->decodeProperties(array (
  'file_dependency' => 
  array (
    '9dbd5447b763f617b2dbadc312998b6cd3703d18' => 
    array (
      0 => '/var/www/html/soulegria/views/templates//core/back/bodysystem.tpl',
      1 => 1696912411,
    ),
  ),
  'nocache_hash' => '6841185865f52f93106c57-84986572',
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