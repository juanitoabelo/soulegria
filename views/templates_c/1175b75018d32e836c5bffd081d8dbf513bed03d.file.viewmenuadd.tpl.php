<?php /* Smarty version Smarty3-RC3, created on 2023-10-31 10:08:19
         compiled from "/var/www/html/soulegria/views/templates//core/back/viewmenuadd.tpl" */ ?>
<?php /*%%SmartyHeaderCode:206632932065412673eacb89-13296910%%*/if(!defined('SMARTY_DIR')) exit('no direct access allowed');
$_smarty_tpl->decodeProperties(array (
  'file_dependency' => 
  array (
    '1175b75018d32e836c5bffd081d8dbf513bed03d' => 
    array (
      0 => '/var/www/html/soulegria/views/templates//core/back/viewmenuadd.tpl',
      1 => 1696912375,
    ),
  ),
  'nocache_hash' => '206632932065412673eacb89-13296910',
  'function' => 
  array (
  ),
  'has_nocache_code' => false,
)); /*/%%SmartyHeaderCode%%*/?>
<div class="content-box row"><div class="col-sm-12"><h3 id='mn-subhd-h3'>Add Menu Item</h3></div><div class="col-sm-12"><div id='CatDetails' class='pos-rel'><form id='EditForm' name='EditForm' onsubmit='return doHelper("EditForm","menubuilder","outer_content",1,"",0);'><input type='hidden' id='Action' name='Action' value='add' /><!-- Item Parent/Dropdown --><div class="row"><div class="col-sm-12"><div class="form-group"><label for="ParentID" class="mgb10"><span class="emph vertalignm">Item Parent/Dropdown</span> <i>*Choose an existing menu item or "Root" for a new item (or dropdown).</i></label><select name="ParentID" class='form-control mgl0' style='max-width:300px'><option value="0">Root</option><?php  $_smarty_tpl->tpl_vars['myItem'] = new Smarty_Variable;
 $_from = $_smarty_tpl->getVariable('menuList')->value; if (!is_array($_from) && !is_object($_from)) { settype($_from, 'array');}
if (count($_from) > 0){
    foreach ($_from as $_smarty_tpl->tpl_vars['myItem']->key => $_smarty_tpl->tpl_vars['myItem']->value){
?><option value="<?php echo $_smarty_tpl->tpl_vars['myItem']->value['MenuBuilderID'];?>
"><?php echo $_smarty_tpl->tpl_vars['myItem']->value['DisplayText'];?>
</option><?php }} ?></select></div></div></div><!-- Display Text --><div class="row"><div class="col-sm-12 col-lg-8"><div class="form-group"><label for="DisplayText" class="mgb10"><span class="emph vertalignm">Item Text</span> <i>*For best front-end display, try to keep this at 20 characters or less.</i></label><input type='text' class='textbox form-control' id='DisplayText' name='DisplayText' placeholder='Meet the Team' value='' pattern="[A-Za-z0-9-\s]{3,30}" title="This field can only contain letters, numbers, hyphens, & spaces (min 3 - max 30 characters)." /></div></div></div><!-- Link --><div class="row"><div class="col-sm-12 col-lg-8"><div class="form-group"><label for="Link" class="mgb10"><span class="emph vertalignm">Item Link/URL</span></label><input type='text' class='textbox form-control' id='Link' name='Link' value='' placeholder='/f/meet-our-team/' /></div></div></div><!-- Save --><div class="row"><div class="col-sm-12"><div class="form-group"><?php echo $_smarty_tpl->getVariable('ButtonSaveNewO')->value;?>
SAVE NEW MENU ITEM<?php echo $_smarty_tpl->getVariable('ButtonClose')->value;?>
</div></div></div></form></div><!-- /#CatDetails --><?php echo $_smarty_tpl->getVariable('WordCounterEmbed')->value;?>
</div><!-- /.col --></div><!-- /.content-box.row -->