<?php /* Smarty version Smarty3-RC3, created on 2026-09-09 20:54:09
         compiled from "/var/www/html/soulegria/views/templates//core/back/viewsearchaddtopic.tpl" */ ?>
<?php /*%%SmartyHeaderCode:13909074356aa21bd15ec4f0-05305157%%*/if(!defined('SMARTY_DIR')) exit('no direct access allowed');
$_smarty_tpl->decodeProperties(array (
  'file_dependency' => 
  array (
    'dfdd019d3f8e0309beddf80c444aa6c12c845ad0' => 
    array (
      0 => '/var/www/html/soulegria/views/templates//core/back/viewsearchaddtopic.tpl',
      1 => 1696912409,
    ),
  ),
  'nocache_hash' => '13909074356aa21bd15ec4f0-05305157',
  'function' => 
  array (
  ),
  'has_nocache_code' => false,
)); /*/%%SmartyHeaderCode%%*/?>
<div class="content-box row"><div class="<?php echo $_smarty_tpl->getVariable('Columns12')->value;?>
"><h3 id='mn-subhd-h3'>Add New SubTopic <?php echo $_smarty_tpl->getVariable('TipAdminSubTopicAdd')->value;?>
<?php echo $_smarty_tpl->getVariable('TipLinkSEOTips')->value;?>
</h3></div><div class="<?php echo $_smarty_tpl->getVariable('Columns12')->value;?>
"><div class='pos-rel' id='TopicDetails'><form id='AddForm' name='AddForm' onsubmit='return doHelper("AddForm","searchlisting","outer_content",1,"",0);'><input form='AddForm' type='hidden' id='Action' name='Action' value='addtopic' /><!--=====PAGE TITLE=====--><div class="row"><div class="<?php echo $_smarty_tpl->getVariable('Columns12')->value;?>
"><div class="form-group"><label form='AddForm' for="TopicName"><span class="emph vertalignm">New SubTopic Title/URL: <i class='fntsz14 fntwgt4 clr-dgry pdl2'>See Tooltip before saving!</i></span><?php echo $_smarty_tpl->getVariable('TipAdminSubTopicAddTitle')->value;?>
</label><input form='AddForm' name='TopicName' id='TopicName' required='' type='text' class='text-input form-control' value='' pattern="[A-Za-z0-9-\s]{8,75}" title="This field can only contain letters, numbers, hyphens, & spaces (min 8 - max 75 characters)." /></div></div></div><!--/Page Title--><!--=====PAGE CONTENT=====--><div class="row"><div class="<?php echo $_smarty_tpl->getVariable('Columns12')->value;?>
"><div class="form-group mgb10"><hr class="mgt15 mgb15" /><label form='AddForm' for="TopicDesc" class="mgb10"><span class="fntsz16 lnhgt8 fntwgt5 vertalignm">New SubTopic Content</span><?php echo $_smarty_tpl->getVariable('TipAdminSubTopicAddContent')->value;?>
</label><textarea form='AddForm' id='TopicDesc' name='TopicDesc' class='tinymce form-control hgt300'><?php echo $_smarty_tpl->getVariable('topicDetails')->value['TopicDesc'];?>
</textarea></div></div></div><!--/Page Content--><!--=====CHOOSE TOPIC=====--><div class="row"><div class="<?php echo $_smarty_tpl->getVariable('Columns12')->value;?>
"><div class="form-group"><label form='AddForm' for="TopicGroup" class="mgb10"><span class="fntsz15 lnhgt8 fntwgt5 vertalignm">Choose Related Topic</span><?php echo $_smarty_tpl->getVariable('TipAdminSubTopicAddTopic')->value;?>
</label><select form='AddForm' name='TopicGroup' class="form-control"><option value='0'>None</option><?php  $_smarty_tpl->tpl_vars['myGroup'] = new Smarty_Variable;
 $_from = $_smarty_tpl->getVariable('groupList')->value; if (!is_array($_from) && !is_object($_from)) { settype($_from, 'array');}
if (count($_from) > 0){
    foreach ($_from as $_smarty_tpl->tpl_vars['myGroup']->key => $_smarty_tpl->tpl_vars['myGroup']->value){
?><option value='<?php echo $_smarty_tpl->tpl_vars['myGroup']->value['TopicGroupID'];?>
'><?php echo $_smarty_tpl->tpl_vars['myGroup']->value['GroupName'];?>
</option><?php }} ?></select></div></div></div><!--/Choose Topic--><div class="row"><div class="<?php echo $_smarty_tpl->getVariable('Columns12')->value;?>
"><div class="form-group mgt20"><button form='AddForm' class='<?php echo $_smarty_tpl->getVariable('ButtonSaveClasses')->value;?>
' type='submit' name='save' value='Save'>SAVE NEW SUBTOPIC PAGE</button></div></div></div></form></div><?php echo $_smarty_tpl->getVariable('WordCounterEmbed')->value;?>
</div></div>