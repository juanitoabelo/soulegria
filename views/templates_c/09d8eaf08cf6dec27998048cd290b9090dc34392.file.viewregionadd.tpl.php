<?php /* Smarty version Smarty3-RC3, created on 2024-11-21 14:14:44
         compiled from "/var/www/html/soulegria/views/templates//core/back/viewregionadd.tpl" */ ?>
<?php /*%%SmartyHeaderCode:1793461875673fa2c4cb37c7-02699568%%*/if(!defined('SMARTY_DIR')) exit('no direct access allowed');
$_smarty_tpl->decodeProperties(array (
  'file_dependency' => 
  array (
    '09d8eaf08cf6dec27998048cd290b9090dc34392' => 
    array (
      0 => '/var/www/html/soulegria/views/templates//core/back/viewregionadd.tpl',
      1 => 1696912448,
    ),
  ),
  'nocache_hash' => '1793461875673fa2c4cb37c7-02699568',
  'function' => 
  array (
  ),
  'has_nocache_code' => false,
)); /*/%%SmartyHeaderCode%%*/?>
<div class="content-box row mgt20"><div class="<?php echo $_smarty_tpl->getVariable('Columns12')->value;?>
"><h3 id='mn-subhd-h3'>Add New Region <?php echo $_smarty_tpl->getVariable('TipAdminRegionAdd')->value;?>
<?php echo $_smarty_tpl->getVariable('TipLinkSEOTips')->value;?>
</h3></div><div class="<?php echo $_smarty_tpl->getVariable('Columns12')->value;?>
" style='min-height:700px;'><div class='pos-rel' id='RegionDetails'><form id='EditForm' name='EditForm' onsubmit='return doHelper("EditForm","region","outer_content",1,"",0);'><input form='EditForm' type='hidden' id='Action' name='Action' value='add' /><div class="row"><div class="<?php echo $_smarty_tpl->getVariable('Columns12')->value;?>
"><div class="form-group"><label form='EditForm' for="State" class="">Choose Region State</label><select form='EditForm' name='State' class="form-control"><?php  $_smarty_tpl->tpl_vars['myState'] = new Smarty_Variable;
 $_from = $_smarty_tpl->getVariable('stateList')->value; if (!is_array($_from) && !is_object($_from)) { settype($_from, 'array');}
if (count($_from) > 0){
    foreach ($_from as $_smarty_tpl->tpl_vars['myState']->key => $_smarty_tpl->tpl_vars['myState']->value){
?><option value='<?php echo $_smarty_tpl->tpl_vars['myState']->value;?>
'><?php echo $_smarty_tpl->tpl_vars['myState']->value;?>
</option><?php }} ?></select></div></div></div><div class="row"><div class="<?php echo $_smarty_tpl->getVariable('Columns12')->value;?>
"><div class="form-group mgt10"><label form='EditForm' for="City" class="">Add Region: City, Community, or County <span class='fntsz13 clr-danger'>(Double-check to be sure you spell the new region correctly, as this will generate both the <span class="emph">page title</span> and <span class="emph">page url</span> [web address])</span></label><input form='EditForm' type='text' class='textbox form-control' id='City' name='City' value='' pattern="[A-Za-z-\s]{2,30}" title="This field can only contain 2-30 characters of letters, hyphens or spaces (periods can be added later, in subsequent page/form)." /></div></div></div><div class="row"><div class="<?php echo $_smarty_tpl->getVariable('Columns12')->value;?>
"><div class="form-group"><hr class="mgt20 mgb20" /><label form='EditForm' for="Custom1" class="mgb10"><span class="emph vertalignm">Region Content Box 1</span><?php echo $_smarty_tpl->getVariable('TipAdminRegionAddContent1')->value;?>
</label><textarea form='EditForm' name='Custom1' id='Custom1' class='tinymce form-control hgt200'></textarea></div></div></div><div class="row"><div class="<?php echo $_smarty_tpl->getVariable('Columns12')->value;?>
"><div class="form-group"><label form='EditForm' for="Custom2" class="mgb10"><span class="emph vertalignm">Region Content Box 2</span><?php echo $_smarty_tpl->getVariable('TipAdminRegionAddContent2')->value;?>
</label><textarea form='EditForm' name='Custom2' id='Custom2' class='tinymce form-control hgt200'></textarea></div></div></div><div class="row"><div class="<?php echo $_smarty_tpl->getVariable('Columns12')->value;?>
"><div class="form-group"><button form='EditForm' class='<?php echo $_smarty_tpl->getVariable('ButtonSaveClasses')->value;?>
' type='submit' name='save' value='Save'>SAVE NEW REGION</button></div></div></div></form><?php echo $_smarty_tpl->getVariable('WordCounterEmbed')->value;?>
</div></div></div>