<?php /* Smarty version Smarty3-RC3, created on 2019-12-13 16:24:19
         compiled from "/var/www/html/canopy/views/templates//custom/front/view_side_subtopic_card_lg.tpl" */ ?>
<?php /*%%SmartyHeaderCode:10016732145df41da36e2046-99225663%%*/if(!defined('SMARTY_DIR')) exit('no direct access allowed');
$_smarty_tpl->decodeProperties(array (
  'file_dependency' => 
  array (
    'b78e6f1ec04cab8cba6a1f093278cf57201e8dec' => 
    array (
      0 => '/var/www/html/canopy/views/templates//custom/front/view_side_subtopic_card_lg.tpl',
      1 => 1576270902,
    ),
  ),
  'nocache_hash' => '10016732145df41da36e2046-99225663',
  'function' => 
  array (
  ),
  'has_nocache_code' => false,
)); /*/%%SmartyHeaderCode%%*/?>
<!-- card-lg top widget --><?php if (count($_smarty_tpl->getVariable('sectionLists')->value[$_smarty_tpl->getVariable('SubtopicCardLgTopID')->value]['articleList'])>=1){?><div class="sidebar-content"><h5 class="title"><a href="/Feed/<?php echo $_smarty_tpl->getVariable('sectionLists')->value[$_smarty_tpl->getVariable('SubtopicCardLgTopID')->value]['url'];?>
/" title="<?php echo $_smarty_tpl->getVariable('sectionLists')->value[$_smarty_tpl->getVariable('SubtopicCardLgTopID')->value]['name'];?>
"><?php echo $_smarty_tpl->getVariable('sectionLists')->value[$_smarty_tpl->getVariable('SubtopicCardLgTopID')->value]['name'];?>
</a></h5><div class="card-deck flex-column"><?php  $_smarty_tpl->tpl_vars['blogPostItem'] = new Smarty_Variable;
 $_from = $_smarty_tpl->getVariable('sectionLists')->value[$_smarty_tpl->getVariable('SubtopicCardLgTopID')->value][$_smarty_tpl->getVariable('SubtopicCardLgTopType')->value]; if (!is_array($_from) && !is_object($_from)) { settype($_from, 'array');}
if (count($_from) > 0){
    foreach ($_from as $_smarty_tpl->tpl_vars['blogPostItem']->key => $_smarty_tpl->tpl_vars['blogPostItem']->value){
?><?php if ($_smarty_tpl->getVariable('postItemTitle')->value!=$_smarty_tpl->getVariable('currentName')->value){?><?php $_template = new Smarty_Internal_Template("/custom/front/view_side_all_card_lg.tpl", $_smarty_tpl->smarty, $_smarty_tpl, $_smarty_tpl->cache_id, $_smarty_tpl->compile_id, null, null);
 echo $_template->getRenderedTemplate();?><?php $_template->updateParentVariables(0);?><?php unset($_template);?><?php }?><!-- /neq $currentName --><?php }} ?></div><!-- /.card-deck --></div><!-- /.sidebar-content --><?php }?><!-- /$sectionLists|count gte 1 --><!-- card-lg middle widget --><?php if (count($_smarty_tpl->getVariable('sectionLists')->value[$_smarty_tpl->getVariable('SubtopicCardLgMidID')->value]['articleList'])>=1){?><div class="sidebar-content"><h5 class="title"><a href="/Feed/<?php echo $_smarty_tpl->getVariable('sectionLists')->value[$_smarty_tpl->getVariable('SubtopicCardLgMidID')->value]['url'];?>
/" title="<?php echo $_smarty_tpl->getVariable('sectionLists')->value[$_smarty_tpl->getVariable('SubtopicCardLgMidID')->value]['name'];?>
"><?php echo $_smarty_tpl->getVariable('sectionLists')->value[$_smarty_tpl->getVariable('SubtopicCardLgMidID')->value]['name'];?>
</a></h5><div class="card-deck flex-column"><?php  $_smarty_tpl->tpl_vars['blogPostItem'] = new Smarty_Variable;
 $_from = $_smarty_tpl->getVariable('sectionLists')->value[$_smarty_tpl->getVariable('SubtopicCardLgMidID')->value][$_smarty_tpl->getVariable('SubtopicCardLgMidType')->value]; if (!is_array($_from) && !is_object($_from)) { settype($_from, 'array');}
if (count($_from) > 0){
    foreach ($_from as $_smarty_tpl->tpl_vars['blogPostItem']->key => $_smarty_tpl->tpl_vars['blogPostItem']->value){
?><?php if ($_smarty_tpl->getVariable('postItemTitle')->value!=$_smarty_tpl->getVariable('currentName')->value){?><?php $_template = new Smarty_Internal_Template("/custom/front/view_side_all_card_lg.tpl", $_smarty_tpl->smarty, $_smarty_tpl, $_smarty_tpl->cache_id, $_smarty_tpl->compile_id, null, null);
 echo $_template->getRenderedTemplate();?><?php $_template->updateParentVariables(0);?><?php unset($_template);?><?php }?><!-- /neq $currentName --><?php }} ?></div><!-- /.card-deck --></div><!-- /.sidebar-content --><?php }?><!-- /$sectionLists|count gte 1 --><!-- card-lg bottom widget --><?php if (count($_smarty_tpl->getVariable('sectionLists')->value[$_smarty_tpl->getVariable('SubtopicCardLgBotID')->value]['articleList'])>=1){?><div class="sidebar-content"><h5 class="title"><a href="/Feed/<?php echo $_smarty_tpl->getVariable('sectionLists')->value[$_smarty_tpl->getVariable('SubtopicCardLgBotID')->value]['url'];?>
/" title="<?php echo $_smarty_tpl->getVariable('sectionLists')->value[$_smarty_tpl->getVariable('SubtopicCardLgBotID')->value]['name'];?>
"><?php echo $_smarty_tpl->getVariable('sectionLists')->value[$_smarty_tpl->getVariable('SubtopicCardLgBotID')->value]['name'];?>
</a></h5><div class="card-deck flex-column"><?php  $_smarty_tpl->tpl_vars['blogPostItem'] = new Smarty_Variable;
 $_from = $_smarty_tpl->getVariable('sectionLists')->value[$_smarty_tpl->getVariable('SubtopicCardLgBotID')->value][$_smarty_tpl->getVariable('SubtopicCardLgBotType')->value]; if (!is_array($_from) && !is_object($_from)) { settype($_from, 'array');}
if (count($_from) > 0){
    foreach ($_from as $_smarty_tpl->tpl_vars['blogPostItem']->key => $_smarty_tpl->tpl_vars['blogPostItem']->value){
?><?php if ($_smarty_tpl->getVariable('postItemTitle')->value!=$_smarty_tpl->getVariable('currentName')->value){?><?php $_template = new Smarty_Internal_Template("/custom/front/view_side_all_card_lg.tpl", $_smarty_tpl->smarty, $_smarty_tpl, $_smarty_tpl->cache_id, $_smarty_tpl->compile_id, null, null);
 echo $_template->getRenderedTemplate();?><?php $_template->updateParentVariables(0);?><?php unset($_template);?><?php }?><!-- /neq $currentName --><?php }} ?></div><!-- /.card-deck --></div><!-- /.sidebar-content --><?php }?><!-- /$sectionLists|count gte 1 -->