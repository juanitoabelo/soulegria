<?php /* Smarty version Smarty3-RC3, created on 2026-09-02 20:29:26
         compiled from "/var/www/html/soulegria/views/templates//core/back/viewimageaddbulk.tpl" */ ?>
<?php /*%%SmartyHeaderCode:18001077646a98db869c7b01-69578758%%*/if(!defined('SMARTY_DIR')) exit('no direct access allowed');
$_smarty_tpl->decodeProperties(array (
  'file_dependency' => 
  array (
    '96333f6eab6c856f4f11127398af6177a5fa0546' => 
    array (
      0 => '/var/www/html/soulegria/views/templates//core/back/viewimageaddbulk.tpl',
      1 => 1696912452,
    ),
  ),
  'nocache_hash' => '18001077646a98db869c7b01-69578758',
  'function' => 
  array (
  ),
  'has_nocache_code' => false,
)); /*/%%SmartyHeaderCode%%*/?>
<div class="content-box row mgt20"><div class="<?php echo $_smarty_tpl->getVariable('Columns12')->value;?>
"><h3 id='mn-subhd-h3'>Add Images in Bulk <?php echo $_smarty_tpl->getVariable('TipAdminImagesAddBulk')->value;?>
</h3></div><div class="content-box-content <?php echo $_smarty_tpl->getVariable('Columns12')->value;?>
"><?php echo $_smarty_tpl->getVariable('FreeStockImages')->value;?>
<hr class='mgt15 mgb25' /><div class='pos-rel' id='CatDetails'><form id='EditForm' name='EditForm' onsubmit='return doHelper("EditForm","seoimage","outer_content",1,"",0);'><input form='EditForm' type='hidden' id='Action' name='Action' value='addbulk' /><div class="row"><div class="<?php echo $_smarty_tpl->getVariable('Columns12')->value;?>
"><div class="form-group mgb20"><label form='EditForm' for="CategoryID" class="">For Which GeoCategory Topic?</label><select form='EditForm' class="form-control" name='CategoryID'><option value='0'>None</option><?php  $_smarty_tpl->tpl_vars['myCat'] = new Smarty_Variable;
 $_from = $_smarty_tpl->getVariable('categoryList')->value; if (!is_array($_from) && !is_object($_from)) { settype($_from, 'array');}
if (count($_from) > 0){
    foreach ($_from as $_smarty_tpl->tpl_vars['myCat']->key => $_smarty_tpl->tpl_vars['myCat']->value){
?><option value='<?php echo $_smarty_tpl->tpl_vars['myCat']->value['SearchCategoryID'];?>
'><?php echo $_smarty_tpl->tpl_vars['myCat']->value['CategoryName'];?>
</option><?php }} ?></select></div></div></div><!--State Images - Bulk Add--><div class="row"><div class="<?php echo $_smarty_tpl->getVariable('Columns12')->value;?>
"><h3 class='fntsz21 disp-ib'>Images for GeoCategory State Pages <?php echo $_smarty_tpl->getVariable('TipAdminImagesAddClassBulk1')->value;?>
</h3></div></div><?php $_smarty_tpl->tpl_vars['inc'] = new Smarty_Variable;$_smarty_tpl->tpl_vars['inc']->step = ($_smarty_tpl->getVariable('addCount')->value - (1) < 0) ? -1 : 1;$_smarty_tpl->tpl_vars['inc']->total = (int)ceil(($_smarty_tpl->tpl_vars['inc']->step > 0 ? $_smarty_tpl->getVariable('addCount')->value+1 - 1 : 1-($_smarty_tpl->getVariable('addCount')->value)+1)/abs($_smarty_tpl->tpl_vars['inc']->step));
if ($_smarty_tpl->tpl_vars['inc']->total > 0){
for ($_smarty_tpl->tpl_vars['inc']->value = 1, $_smarty_tpl->tpl_vars['inc']->iteration = 1;$_smarty_tpl->tpl_vars['inc']->iteration <= $_smarty_tpl->tpl_vars['inc']->total;$_smarty_tpl->tpl_vars['inc']->value += $_smarty_tpl->tpl_vars['inc']->step, $_smarty_tpl->tpl_vars['inc']->iteration++){
$_smarty_tpl->tpl_vars['inc']->first = $_smarty_tpl->tpl_vars['inc']->iteration == 1;$_smarty_tpl->tpl_vars['inc']->last = $_smarty_tpl->tpl_vars['inc']->iteration == $_smarty_tpl->tpl_vars['inc']->total;?><div class="row"><div class="<?php echo $_smarty_tpl->getVariable('FormColumns')->value;?>
"><div class="form-group"><label form='EditForm' for="ImageURLState<?php echo $_smarty_tpl->tpl_vars['inc']->value;?>
" class="">Image URL</label><input form='EditForm' type='url' name='ImageURLState<?php echo $_smarty_tpl->tpl_vars['inc']->value;?>
' id='ImageURLState<?php echo $_smarty_tpl->tpl_vars['inc']->value;?>
' placeholder='http://www.example.com/my-state-page-image.jpg' class='form-control' autocomplete='on' required='' /></div></div><div class="<?php echo $_smarty_tpl->getVariable('FormColumns')->value;?>
"><div class="form-group"><label form='EditForm' for="DescriptionState<?php echo $_smarty_tpl->tpl_vars['inc']->value;?>
" class="">Title/Alt Description</label><input form='EditForm' type='text' name='DescriptionState<?php echo $_smarty_tpl->tpl_vars['inc']->value;?>
' id='DescriptionState<?php echo $_smarty_tpl->tpl_vars['inc']->value;?>
' placeholder='Image for my geocategory state page' class='form-control' required='' /></div></div><div class="<?php echo $_smarty_tpl->getVariable('FormColumns')->value;?>
"><div class="form-group"><label form='EditForm' for="StyleState<?php echo $_smarty_tpl->tpl_vars['inc']->value;?>
" class="">Class<i class='fntsz12'> - Use image class: <span class='emph'>img-full</span>, <span class='emph'>img-right</span>, or <span class='emph'>img-left</span> *See info tooltip</i></label><input form='EditForm' type='text' name='StyleState<?php echo $_smarty_tpl->tpl_vars['inc']->value;?>
' id='StyleState<?php echo $_smarty_tpl->tpl_vars['inc']->value;?>
' placeholder='img-full' class='form-control' required='' /></div></div></div><?php }} ?><hr class="mgt30 mgb10" /><!--City Images - Bulk Add--><div class="row"><div class="<?php echo $_smarty_tpl->getVariable('Columns12')->value;?>
"><h3 class='fntsz21 disp-ib'>Images for GeoCategory City Pages <?php echo $_smarty_tpl->getVariable('TipAdminImagesAddClassBulk2')->value;?>
</h3></div></div><?php $_smarty_tpl->tpl_vars['inc'] = new Smarty_Variable;$_smarty_tpl->tpl_vars['inc']->step = ($_smarty_tpl->getVariable('addCount')->value - (1) < 0) ? -1 : 1;$_smarty_tpl->tpl_vars['inc']->total = (int)ceil(($_smarty_tpl->tpl_vars['inc']->step > 0 ? $_smarty_tpl->getVariable('addCount')->value+1 - 1 : 1-($_smarty_tpl->getVariable('addCount')->value)+1)/abs($_smarty_tpl->tpl_vars['inc']->step));
if ($_smarty_tpl->tpl_vars['inc']->total > 0){
for ($_smarty_tpl->tpl_vars['inc']->value = 1, $_smarty_tpl->tpl_vars['inc']->iteration = 1;$_smarty_tpl->tpl_vars['inc']->iteration <= $_smarty_tpl->tpl_vars['inc']->total;$_smarty_tpl->tpl_vars['inc']->value += $_smarty_tpl->tpl_vars['inc']->step, $_smarty_tpl->tpl_vars['inc']->iteration++){
$_smarty_tpl->tpl_vars['inc']->first = $_smarty_tpl->tpl_vars['inc']->iteration == 1;$_smarty_tpl->tpl_vars['inc']->last = $_smarty_tpl->tpl_vars['inc']->iteration == $_smarty_tpl->tpl_vars['inc']->total;?><div class="row"><div class="<?php echo $_smarty_tpl->getVariable('FormColumns')->value;?>
"><div class="form-group"><label form='EditForm' for="ImageURLCity<?php echo $_smarty_tpl->tpl_vars['inc']->value;?>
" class="">Image URL</label><input form='EditForm' type='url' name='ImageURLCity<?php echo $_smarty_tpl->tpl_vars['inc']->value;?>
' id='ImageURLCity<?php echo $_smarty_tpl->tpl_vars['inc']->value;?>
' placeholder='http://www.example.com/my-city-page-image.jpg' class='form-control' autocomplete='on' required='' /></div></div><div class="<?php echo $_smarty_tpl->getVariable('FormColumns')->value;?>
"><div class="form-group"><label form='EditForm' for="DescriptionCity<?php echo $_smarty_tpl->tpl_vars['inc']->value;?>
" class="">Title/Alt Description</label><input form='EditForm' type='text' name='DescriptionCity<?php echo $_smarty_tpl->tpl_vars['inc']->value;?>
' id='DescriptionCity<?php echo $_smarty_tpl->tpl_vars['inc']->value;?>
' placeholder='Image for my geocategory city page' class='form-control' required='' /></div></div><div class="<?php echo $_smarty_tpl->getVariable('FormColumns')->value;?>
"><div class="form-group"><label form='EditForm' for="StyleCity<?php echo $_smarty_tpl->tpl_vars['inc']->value;?>
" class="">Class<i class='fntsz12'> - Use image class: <span class='emph'>img-full</span>, <span class='emph'>img-right</span>, or <span class='emph'>img-left</span> *See info tooltip</i></label><input form='EditForm' type='text' name='StyleCity<?php echo $_smarty_tpl->tpl_vars['inc']->value;?>
' id='StyleCity<?php echo $_smarty_tpl->tpl_vars['inc']->value;?>
' placeholder='img-right' class='form-control' required='' /></div></div></div><?php }} ?><div class="row mgb40"><div class="<?php echo $_smarty_tpl->getVariable('Columns12')->value;?>
"><div class="form-group"><button form='EditForm' class='<?php echo $_smarty_tpl->getVariable('ButtonSaveClasses')->value;?>
' type='submit' name='save' value='Save'>PROCESS BULK IMAGES</button></div></div></div></form></div></div></div>