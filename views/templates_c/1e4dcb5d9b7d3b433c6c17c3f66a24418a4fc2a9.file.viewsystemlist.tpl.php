<?php /* Smarty version Smarty3-RC3, created on 2023-05-19 11:59:22
         compiled from "/srv/www/soulegria/views/templates//core/back/viewsystemlist.tpl" */ ?>
<?php /*%%SmartyHeaderCode:2959950686467b8fa2ec3e7-36739412%%*/if(!defined('SMARTY_DIR')) exit('no direct access allowed');
$_smarty_tpl->decodeProperties(array (
  'file_dependency' => 
  array (
    '1e4dcb5d9b7d3b433c6c17c3f66a24418a4fc2a9' => 
    array (
      0 => '/srv/www/soulegria/views/templates//core/back/viewsystemlist.tpl',
      1 => 1608605626,
    ),
  ),
  'nocache_hash' => '2959950686467b8fa2ec3e7-36739412',
  'function' => 
  array (
  ),
  'has_nocache_code' => false,
)); /*/%%SmartyHeaderCode%%*/?>
<table id='sorttable' cellspacing='1' class='table table-striped table-hover table-sm tablesorter'><thead class='thead-default'><tr class='fntsz14'><th>Select Parameter</th><th>Parameter Name</th></tr></thead><tbody><?php  $_smarty_tpl->tpl_vars['myParameter'] = new Smarty_Variable;
 $_from = $_smarty_tpl->getVariable('pList')->value; if (!is_array($_from) && !is_object($_from)) { settype($_from, 'array');}
if (count($_from) > 0){
    foreach ($_from as $_smarty_tpl->tpl_vars['myParameter']->key => $_smarty_tpl->tpl_vars['myParameter']->value){
?><tr><td><a href='#' onclick='return doHelper("ViewP<?php echo $_smarty_tpl->tpl_vars['myParameter']->value['SystemID'];?>
","System","outer_content",1,"",0);'>View/Edit</a></td><td><span class="fntsz14 fntwgt5"><?php echo $_smarty_tpl->tpl_vars['myParameter']->value['ParameterName'];?>
</span><form id='ViewP<?php echo $_smarty_tpl->tpl_vars['myParameter']->value['SystemID'];?>
' name='ViewP<?php echo $_smarty_tpl->tpl_vars['myParameter']->value['SystemID'];?>
'><input type='hidden' id='Action' name='Action' value='view' /><input type='hidden' id='SystemID' name='SystemID' value='<?php echo $_smarty_tpl->tpl_vars['myParameter']->value['SystemID'];?>
' /></form></td></tr><?php }} ?></tbody></table><div id='pager' class='pager'><form class='form-inline'><img src='<?php echo $_smarty_tpl->getVariable('THEFULLURL')->value;?>
img/pager/first.png' class='first' /><img src='<?php echo $_smarty_tpl->getVariable('THEFULLURL')->value;?>
img/pager/prev.png' class='prev' /><input type='text' class='pagedisplay form-control wdt100' /><img src='<?php echo $_smarty_tpl->getVariable('THEFULLURL')->value;?>
img/pager/next.png' class='next' /><img src='<?php echo $_smarty_tpl->getVariable('THEFULLURL')->value;?>
img/pager/last.png' class='last' /><select class='pagesize form-control wdt100'><option selected='selected'  value='10'>10</option><option value='20'>20</option><option value='30'>30</option><option  value='40'>40</option></select></form></div>