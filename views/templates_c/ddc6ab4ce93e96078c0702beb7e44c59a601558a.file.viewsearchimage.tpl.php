<?php /* Smarty version Smarty3-RC3, created on 2019-12-23 16:27:11
         compiled from "/var/www/html/canopy/views/templates//core/back/viewsearchimage.tpl" */ ?>
<?php /*%%SmartyHeaderCode:9945045205e014d4f113d53-71707945%%*/if(!defined('SMARTY_DIR')) exit('no direct access allowed');
$_smarty_tpl->decodeProperties(array (
  'file_dependency' => 
  array (
    'ddc6ab4ce93e96078c0702beb7e44c59a601558a' => 
    array (
      0 => '/var/www/html/canopy/views/templates//core/back/viewsearchimage.tpl',
      1 => 1577143429,
    ),
  ),
  'nocache_hash' => '9945045205e014d4f113d53-71707945',
  'function' => 
  array (
  ),
  'has_nocache_code' => false,
)); /*/%%SmartyHeaderCode%%*/?>
<div class='row mgb0'><div class='<?php echo $_smarty_tpl->getVariable('Columns12')->value;?>
'><h3 id='mn-subhd-h3'>GeoCategory Images</h3></div></div><div class="panel"><form id='SearchForm' name='SearchForm' onsubmit='return doHelper("SearchForm","SEOImage","main_view",1,"",1);'><input type='hidden' id='Action' name='Action' value='searchadmin' /><div class="panel-body"><div class="row"><div class="<?php echo $_smarty_tpl->getVariable('Columns12')->value;?>
"><div class="form-group"><label for="CategoryID" class="">From Which GeoCategory?</label><select class="form-control" name='CategoryID'><?php  $_smarty_tpl->tpl_vars['myCat'] = new Smarty_Variable;
 $_from = $_smarty_tpl->getVariable('categoryList')->value; if (!is_array($_from) && !is_object($_from)) { settype($_from, 'array');}
if (count($_from) > 0){
    foreach ($_from as $_smarty_tpl->tpl_vars['myCat']->key => $_smarty_tpl->tpl_vars['myCat']->value){
?><option value='<?php echo $_smarty_tpl->tpl_vars['myCat']->value['SearchCategoryID'];?>
'><?php echo $_smarty_tpl->tpl_vars['myCat']->value['CategoryName'];?>
</option><?php }} ?></select></div></div></div></div><div class="panel-footer clearfix"><button type="submit" name="Go" class="btn btn-default form-inline pull-left">View Images</button></div></form></div><div class='row mgb0'><div class='<?php echo $_smarty_tpl->getVariable('Columns12')->value;?>
'><h3 id='mn-subhd-h3' class='fntsz20'>Results</h3></div></div><div id="main_view" ></div>