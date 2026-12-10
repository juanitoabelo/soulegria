<?php /* Smarty version Smarty3-RC3, created on 2023-10-16 02:31:21
         compiled from "/var/www/html/soulegria/views/templates/custom/front/aside/view_side_subtopic_card_sm.tpl" */ ?>
<?php /*%%SmartyHeaderCode:1959556642652cf4d9498a49-33579108%%*/if(!defined('SMARTY_DIR')) exit('no direct access allowed');
$_smarty_tpl->decodeProperties(array (
  'file_dependency' => 
  array (
    '285725820a8ff1ffbb603b86791eb22a41feb96e' => 
    array (
      0 => '/var/www/html/soulegria/views/templates/custom/front/aside/view_side_subtopic_card_sm.tpl',
      1 => 1696914998,
    ),
  ),
  'nocache_hash' => '1959556642652cf4d9498a49-33579108',
  'function' => 
  array (
  ),
  'has_nocache_code' => false,
)); /*/%%SmartyHeaderCode%%*/?>
<!-- card-sm top widget --><?php if (count($_smarty_tpl->getVariable('sectionLists')->value[$_smarty_tpl->getVariable('SubtopicCardSmTopID')->value]['articleList'])>=1){?><div class="sidebar-content"><h5 class="title"><a href="/Feed/<?php echo $_smarty_tpl->getVariable('sectionLists')->value[$_smarty_tpl->getVariable('SubtopicCardSmTopID')->value]['url'];?>
/" title="<?php echo $_smarty_tpl->getVariable('sectionLists')->value[$_smarty_tpl->getVariable('SubtopicCardSmTopID')->value]['name'];?>
"><?php echo $_smarty_tpl->getVariable('sectionLists')->value[$_smarty_tpl->getVariable('SubtopicCardSmTopID')->value]['name'];?>
</a></h5><div class="card-deck flex-column"><?php  $_smarty_tpl->tpl_vars['blogPostItem'] = new Smarty_Variable;
 $_from = $_smarty_tpl->getVariable('sectionLists')->value[$_smarty_tpl->getVariable('SubtopicCardSmTopID')->value][$_smarty_tpl->getVariable('SubtopicCardSmTopType')->value]; if (!is_array($_from) && !is_object($_from)) { settype($_from, 'array');}
if (count($_from) > 0){
    foreach ($_from as $_smarty_tpl->tpl_vars['blogPostItem']->key => $_smarty_tpl->tpl_vars['blogPostItem']->value){
?><?php $_smarty_tpl->tpl_vars["loopID"] = new Smarty_variable($_smarty_tpl->getVariable('SubtopicCardSmTopID')->value, null, null);?><?php if ($_smarty_tpl->getVariable('postItemTitle')->value!=$_smarty_tpl->getVariable('currentName')->value){?><?php $_template = new Smarty_Internal_Template("custom/front/aside/view_side_all_card_sm.tpl", $_smarty_tpl->smarty, $_smarty_tpl, $_smarty_tpl->cache_id, $_smarty_tpl->compile_id, null, null);
 echo $_template->getRenderedTemplate();?><?php $_template->updateParentVariables(0);?><?php unset($_template);?><?php }?><?php }} ?></div><!-- /.card-deck --></div><!-- /.sidebar-content --><?php }?><!-- /$sectionLists|count gte 1 --><!-- card-sm middle widget --><?php if (count($_smarty_tpl->getVariable('sectionLists')->value[$_smarty_tpl->getVariable('SubtopicCardSmMidID')->value]['articleList'])>=1){?><div class="sidebar-content"><h5 class="title"><a href="/Feed/<?php echo $_smarty_tpl->getVariable('sectionLists')->value[$_smarty_tpl->getVariable('SubtopicCardSmMidID')->value]['url'];?>
/" title="<?php echo $_smarty_tpl->getVariable('sectionLists')->value[$_smarty_tpl->getVariable('SubtopicCardSmMidID')->value]['name'];?>
"><?php echo $_smarty_tpl->getVariable('sectionLists')->value[$_smarty_tpl->getVariable('SubtopicCardSmMidID')->value]['name'];?>
</a></h5><div class="card-deck flex-column"><?php  $_smarty_tpl->tpl_vars['blogPostItem'] = new Smarty_Variable;
 $_from = $_smarty_tpl->getVariable('sectionLists')->value[$_smarty_tpl->getVariable('SubtopicCardSmMidID')->value][$_smarty_tpl->getVariable('SubtopicCardSmMidType')->value]; if (!is_array($_from) && !is_object($_from)) { settype($_from, 'array');}
if (count($_from) > 0){
    foreach ($_from as $_smarty_tpl->tpl_vars['blogPostItem']->key => $_smarty_tpl->tpl_vars['blogPostItem']->value){
?><?php $_smarty_tpl->tpl_vars["loopID"] = new Smarty_variable($_smarty_tpl->getVariable('SubtopicCardSmMidID')->value, null, null);?><?php if ($_smarty_tpl->getVariable('postItemTitle')->value!=$_smarty_tpl->getVariable('currentName')->value){?><?php $_template = new Smarty_Internal_Template("custom/front/aside/view_side_all_card_sm.tpl", $_smarty_tpl->smarty, $_smarty_tpl, $_smarty_tpl->cache_id, $_smarty_tpl->compile_id, null, null);
 echo $_template->getRenderedTemplate();?><?php $_template->updateParentVariables(0);?><?php unset($_template);?><?php }?><?php }} ?></div><!-- /.card-deck --></div><!-- /.sidebar-content --><?php }?><!-- /$sectionLists|count gte 1 --><!-- card-sm bottom widget --><?php if (count($_smarty_tpl->getVariable('sectionLists')->value[$_smarty_tpl->getVariable('SubtopicCardSmBotID')->value]['articleList'])>=1){?><div class="sidebar-content"><h5 class="title"><a href="/Feed/<?php echo $_smarty_tpl->getVariable('sectionLists')->value[$_smarty_tpl->getVariable('SubtopicCardSmBotID')->value]['url'];?>
/" title="<?php echo $_smarty_tpl->getVariable('sectionLists')->value[$_smarty_tpl->getVariable('SubtopicCardSmBotID')->value]['name'];?>
"><?php echo $_smarty_tpl->getVariable('sectionLists')->value[$_smarty_tpl->getVariable('SubtopicCardSmBotID')->value]['name'];?>
</a></h5><div class="card-deck flex-column"><?php  $_smarty_tpl->tpl_vars['blogPostItem'] = new Smarty_Variable;
 $_from = $_smarty_tpl->getVariable('sectionLists')->value[$_smarty_tpl->getVariable('SubtopicCardSmBotID')->value][$_smarty_tpl->getVariable('SubtopicCardSmBotType')->value]; if (!is_array($_from) && !is_object($_from)) { settype($_from, 'array');}
if (count($_from) > 0){
    foreach ($_from as $_smarty_tpl->tpl_vars['blogPostItem']->key => $_smarty_tpl->tpl_vars['blogPostItem']->value){
?><?php $_smarty_tpl->tpl_vars["loopID"] = new Smarty_variable($_smarty_tpl->getVariable('SubtopicCardSmBotID')->value, null, null);?><?php if ($_smarty_tpl->getVariable('postItemTitle')->value!=$_smarty_tpl->getVariable('currentName')->value){?><?php $_template = new Smarty_Internal_Template("custom/front/aside/view_side_all_card_sm.tpl", $_smarty_tpl->smarty, $_smarty_tpl, $_smarty_tpl->cache_id, $_smarty_tpl->compile_id, null, null);
 echo $_template->getRenderedTemplate();?><?php $_template->updateParentVariables(0);?><?php unset($_template);?><?php }?><?php }} ?></div><!-- /.card-deck --></div><!-- /.sidebar-content --><?php }?><!-- /$sectionLists|count gte 1 -->