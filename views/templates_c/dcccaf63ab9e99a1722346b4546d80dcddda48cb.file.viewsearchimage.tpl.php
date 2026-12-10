<?php /* Smarty version Smarty3-RC3, created on 2021-02-08 13:26:26
         compiled from "/srv/www/soulegria/views/templates//core/back/viewsearchimage.tpl" */ ?>
<?php /*%%SmartyHeaderCode:209807433560219e72bfcb71-57674705%%*/if(!defined('SMARTY_DIR')) exit('no direct access allowed');
$_smarty_tpl->decodeProperties(array (
  'file_dependency' => 
  array (
    'dcccaf63ab9e99a1722346b4546d80dcddda48cb' => 
    array (
      0 => '/srv/www/soulegria/views/templates//core/back/viewsearchimage.tpl',
      1 => 1608605626,
    ),
  ),
  'nocache_hash' => '209807433560219e72bfcb71-57674705',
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