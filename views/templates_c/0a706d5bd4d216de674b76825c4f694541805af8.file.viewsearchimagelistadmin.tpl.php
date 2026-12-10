<?php /* Smarty version Smarty3-RC3, created on 2024-05-13 11:28:09
         compiled from "/var/www/html/soulegria/views/templates//core/back/viewsearchimagelistadmin.tpl" */ ?>
<?php /*%%SmartyHeaderCode:41694000166424da9bf1c24-10888341%%*/if(!defined('SMARTY_DIR')) exit('no direct access allowed');
$_smarty_tpl->decodeProperties(array (
  'file_dependency' => 
  array (
    '0a706d5bd4d216de674b76825c4f694541805af8' => 
    array (
      0 => '/var/www/html/soulegria/views/templates//core/back/viewsearchimagelistadmin.tpl',
      1 => 1696912434,
    ),
  ),
  'nocache_hash' => '41694000166424da9bf1c24-10888341',
  'function' => 
  array (
  ),
  'has_nocache_code' => false,
)); /*/%%SmartyHeaderCode%%*/?>
<table id='sorttable' cellspacing='1' class='table table-striped table-hover table-sm tablesorter'><thead class='thead-default'><tr class='fntsz14'><th>Select Image</th><th>GeoCategory</th><th>Region</th></tr></thead><tbody class="view_list"><?php  $_smarty_tpl->tpl_vars['myImage'] = new Smarty_Variable;
 $_from = $_smarty_tpl->getVariable('imageList')->value; if (!is_array($_from) && !is_object($_from)) { settype($_from, 'array');}
if (count($_from) > 0){
    foreach ($_from as $_smarty_tpl->tpl_vars['myImage']->key => $_smarty_tpl->tpl_vars['myImage']->value){
?><tr><td><a href='#' onclick='return doHelper("ViewImage<?php echo $_smarty_tpl->tpl_vars['myImage']->value['SEOImageID'];?>
","SEOImage","outer_content",1,"",0);'><i class="fa fa-pencil-square-o"></i> Edit</a><form id='ViewImage<?php echo $_smarty_tpl->tpl_vars['myImage']->value['SEOImageID'];?>
' name='ViewImage<?php echo $_smarty_tpl->tpl_vars['myImage']->value['SEOImageID'];?>
'><input type='hidden' id='Action' name='Action' value='view' /><input type='hidden' id='SEOImageID' name='SEOImageID' value='<?php echo $_smarty_tpl->tpl_vars['myImage']->value['SEOImageID'];?>
' /></form></td><td><?php echo $_smarty_tpl->getVariable('categoryName')->value;?>
</td><td><?php echo $_smarty_tpl->tpl_vars['myImage']->value['RegionName'];?>
</td></tr><?php }} ?></tbody></table><div id='pager' class='pager'><form class='form-inline'><img src='<?php echo $_smarty_tpl->getVariable('THEFULLURL')->value;?>
img/pager/first.png' class='first' /><img src='<?php echo $_smarty_tpl->getVariable('THEFULLURL')->value;?>
img/pager/prev.png' class='prev' /><input type='text' class='pagedisplay form-control wdt100' /><img src='<?php echo $_smarty_tpl->getVariable('THEFULLURL')->value;?>
img/pager/next.png' class='next' /><img src='<?php echo $_smarty_tpl->getVariable('THEFULLURL')->value;?>
img/pager/last.png' class='last' /><select class='pagesize form-control wdt100'><option selected='selected'  value='10'>10</option><option value='20'>20</option><option value='30'>30</option><option  value='40'>40</option></select></form></div>