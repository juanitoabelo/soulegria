<?php /* Smarty version Smarty3-RC3, created on 2019-05-01 14:30:58
         compiled from "/var/www/html/cdp/views/templates//core/back/bodysystem.tpl" */ ?>
<?php /*%%SmartyHeaderCode:3649819865cca0202449f62-21097182%%*/if(!defined('SMARTY_DIR')) exit('no direct access allowed');
$_smarty_tpl->decodeProperties(array (
  'file_dependency' => 
  array (
    'ebee6129af5e592d470c21805bb25eaeb39100a3' => 
    array (
      0 => '/var/www/html/cdp/views/templates//core/back/bodysystem.tpl',
      1 => 1554925899,
    ),
  ),
  'nocache_hash' => '3649819865cca0202449f62-21097182',
  'function' => 
  array (
  ),
  'has_nocache_code' => false,
)); /*/%%SmartyHeaderCode%%*/?>
<?php $_template = new Smarty_Internal_Template("/core/back/backheader.tpl", $_smarty_tpl->smarty, $_smarty_tpl, $_smarty_tpl->cache_id, $_smarty_tpl->compile_id, null, null);
 echo $_template->getRenderedTemplate();?><?php $_template->updateParentVariables(0);?><?php unset($_template);?>
<div id='outer_content' class=''><div class='row mgb0'><div class='<?php echo $_smarty_tpl->getVariable('Columns12')->value;?>
'><h3 id='mn-subhd-h3'>Header Options</h3></div></div><div class="panel " ><form id='SearchForm' name='SearchForm' onsubmit='return doHelper("SearchForm","System","main_view",1,"",1);'><input type='hidden' id='Action' name='Action' value='search' /><div class="panel-body"></div><div class="panel-footer clearfix"><button type="submit" name="Go" class="btn btn-default form-inline pull-left">View System Tools</button></div></form></div><div class='row mgb0'><div class='<?php echo $_smarty_tpl->getVariable('Columns12')->value;?>
'><h3 id='mn-subhd-h3' class='fntsz20'>Results</h3></div></div><div id="main_view" ></div></div>
<?php $_template = new Smarty_Internal_Template("/core/back/backfooter.tpl", $_smarty_tpl->smarty, $_smarty_tpl, $_smarty_tpl->cache_id, $_smarty_tpl->compile_id, null, null);
 echo $_template->getRenderedTemplate();?><?php $_template->updateParentVariables(0);?><?php unset($_template);?>