<?php /* Smarty version Smarty3-RC3, created on 2026-09-02 20:12:38
         compiled from "/var/www/html/soulegria/views/templates//core/back/viewsearchaddtopicgroup.tpl" */ ?>
<?php /*%%SmartyHeaderCode:3298242886a98d796631954-46774662%%*/if(!defined('SMARTY_DIR')) exit('no direct access allowed');
$_smarty_tpl->decodeProperties(array (
  'file_dependency' => 
  array (
    '17b6d83c75e9b82a3f9377f57d0db50e6c6d80cc' => 
    array (
      0 => '/var/www/html/soulegria/views/templates//core/back/viewsearchaddtopicgroup.tpl',
      1 => 1696912404,
    ),
  ),
  'nocache_hash' => '3298242886a98d796631954-46774662',
  'function' => 
  array (
  ),
  'has_nocache_code' => false,
)); /*/%%SmartyHeaderCode%%*/?>
<div class="content-box row"><div class="<?php echo $_smarty_tpl->getVariable('Columns12')->value;?>
"><h3 id='mn-subhd-h3'>Add New Topic <?php echo $_smarty_tpl->getVariable('TipAdminTopicAdd')->value;?>
<?php echo $_smarty_tpl->getVariable('TipLinkSEOTips')->value;?>
</h3></div><div class="<?php echo $_smarty_tpl->getVariable('Columns12')->value;?>
"><div class='pos-rel' id='TopicDetails'><form id='AddForm' name='AddForm' onsubmit='return doHelper("AddForm","searchlisting","outer_content",1,"",0);'><input form='AddForm' type='hidden' id='Action' name='Action' value='addtopicgroup' /><!--=====PAGE TITLE=====--><div class="row"><div class="<?php echo $_smarty_tpl->getVariable('Columns12')->value;?>
"><div class="form-group"><label form='AddForm' for="GroupName"><span class="emph vertalignm">New Topic Title/URL: <i class='fntsz14 fntwgt4 clr-dgry pdl2'>See Tooltip before saving!</i></span><?php echo $_smarty_tpl->getVariable('TipAdminTopicAddTitle')->value;?>
</label><input form='AddForm' name='GroupName' required='' type='text' class='text-input form-control' id='GroupName' value='' pattern="[A-Za-z0-9-\s]{8,75}" title="This field can only contain letters, numbers, hyphens, & spaces (min 8 to max 75 characters)." /></div></div></div><!--/Page Title--><!--=====PAGE CONTENT=====--><div class="row"><div class="<?php echo $_smarty_tpl->getVariable('Columns12')->value;?>
"><div class="form-group mgb30"><hr class="mgt15 mgb15" /><label form='AddForm' for="GroupDesc" class="mgb10"><span class="fntsz16 lnhgt8 fntwgt5 vertalignm">New Topic Content</span><?php echo $_smarty_tpl->getVariable('TipAdminTopicAddContent')->value;?>
</label><textarea form='AddForm' id='GroupDesc' name='GroupDesc' class='tinymce form-control hgt300'></textarea></div></div></div><!--/Page Content--><div class="row"><div class="<?php echo $_smarty_tpl->getVariable('Columns12')->value;?>
"><div class="form-group"><button form='AddForm' class='<?php echo $_smarty_tpl->getVariable('ButtonSaveClasses')->value;?>
' type='submit' name='save' value='Save'>SAVE NEW TOPIC</button></div></div></div></form></div><?php echo $_smarty_tpl->getVariable('WordCounterEmbed')->value;?>
</div></div>