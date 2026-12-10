<?php /* Smarty version Smarty3-RC3, created on 2021-02-24 06:08:15
         compiled from "/srv/www/soulegria/views/templates//core/back/viewpageadd.tpl" */ ?>
<?php /*%%SmartyHeaderCode:191753471260364fbfe6f061-59895562%%*/if(!defined('SMARTY_DIR')) exit('no direct access allowed');
$_smarty_tpl->decodeProperties(array (
  'file_dependency' => 
  array (
    '4bfee3de2f5ab4b7fea10863245596f0518ed48a' => 
    array (
      0 => '/srv/www/soulegria/views/templates//core/back/viewpageadd.tpl',
      1 => 1608605625,
    ),
  ),
  'nocache_hash' => '191753471260364fbfe6f061-59895562',
  'function' => 
  array (
  ),
  'has_nocache_code' => false,
)); /*/%%SmartyHeaderCode%%*/?>
<div class="content-box row"><div class="<?php echo $_smarty_tpl->getVariable('Columns12')->value;?>
"><h3 id='mn-subhd-h3'>Add New Page <?php echo $_smarty_tpl->getVariable('TipAdminPagesAdd')->value;?>
<?php echo $_smarty_tpl->getVariable('TipLinkSEOTips')->value;?>
</h3></div><div class="<?php echo $_smarty_tpl->getVariable('Columns12')->value;?>
"><form id='AddPage' name='AddPage' onsubmit='return doHelper("AddPage","Page","outer_content",1,"",0);'><input form='AddPage' type='hidden' id='Action' name='Action' value='add' /><input form='AddPage' type='hidden' name="MetaDesc" value='' /><input form='AddPage' type='hidden' name='OtherTags' value='' /><!--== PAGE TITLE ==--><div class="row"><div class="<?php echo $_smarty_tpl->getVariable('Columns12')->value;?>
"><div class="form-group"><label form='AddPage' for="PageTitle" class="mgb10"><span class="emph vertalignm">New Page Title/URL: <i class='fntsz14 fntwgt4 clr-dgry pdl2'>See Tooltip before saving!</i></span><?php echo $_smarty_tpl->getVariable('TipAdminPagesAddTitle')->value;?>
</label><input form='AddPage' name='PageTitle' required='' type='text' class='text-input form-control' value='' pattern="[A-Za-z0-9-\s]{4,75}" title="This field can only contain letters, numbers, hyphens, & spaces (min 4 - max 75 characters)." /></div></div></div><!--/Page Title--><!--== PAGE CONTENT ==--><div class="row"><div class="<?php echo $_smarty_tpl->getVariable('Columns12')->value;?>
"><div class="form-group mgb10"><hr class="mgt15 mgb15" /><label form='AddPage' for="PageHTML" class="mgb10"><span class="emph vertalignm">New Page Content</span><?php echo $_smarty_tpl->getVariable('TipAdminPagesAddContent')->value;?>
</label><textarea form='AddPage' name='PageHTML' id='PageHTML' class='tinymce form-control hgt300'></textarea></div></div></div><!--/Page Content--><div class="row mgt20"><div class="<?php echo $_smarty_tpl->getVariable('Columns12')->value;?>
"><div class="form-group"><button form='AddPage' class='<?php echo $_smarty_tpl->getVariable('ButtonSaveClasses')->value;?>
' type='submit' name='save' value='Save'>SAVE NEW PAGE</button></div></div></div></form><?php echo $_smarty_tpl->getVariable('WordCounterEmbed')->value;?>
</div></div>