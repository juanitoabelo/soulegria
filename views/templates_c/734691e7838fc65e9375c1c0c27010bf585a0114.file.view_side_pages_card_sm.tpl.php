<?php /* Smarty version Smarty3-RC3, created on 2019-12-13 12:12:17
         compiled from "/var/www/html/canopy/views/templates//custom/front/view_side_pages_card_sm.tpl" */ ?>
<?php /*%%SmartyHeaderCode:12021488645df3e2916084a7-28126369%%*/if(!defined('SMARTY_DIR')) exit('no direct access allowed');
$_smarty_tpl->decodeProperties(array (
  'file_dependency' => 
  array (
    '734691e7838fc65e9375c1c0c27010bf585a0114' => 
    array (
      0 => '/var/www/html/canopy/views/templates//custom/front/view_side_pages_card_sm.tpl',
      1 => 1576264296,
    ),
  ),
  'nocache_hash' => '12021488645df3e2916084a7-28126369',
  'function' => 
  array (
  ),
  'has_nocache_code' => false,
)); /*/%%SmartyHeaderCode%%*/?>
<!-- card-sm top widget --><?php if (count($_smarty_tpl->getVariable('sectionLists')->value[$_smarty_tpl->getVariable('PageCardSmTopID')->value]['articleList'])>=1){?><div class="sidebar-content"><h5 class="title"><a href="/Feed/<?php echo $_smarty_tpl->getVariable('sectionLists')->value[$_smarty_tpl->getVariable('PageCardSmTopID')->value]['url'];?>
/" title="<?php echo $_smarty_tpl->getVariable('sectionLists')->value[$_smarty_tpl->getVariable('PageCardSmTopID')->value]['name'];?>
"><?php echo $_smarty_tpl->getVariable('sectionLists')->value[$_smarty_tpl->getVariable('PageCardSmTopID')->value]['name'];?>
</a></h5><div class="card-deck flex-column"><?php  $_smarty_tpl->tpl_vars['blogPostItem'] = new Smarty_Variable;
 $_from = $_smarty_tpl->getVariable('sectionLists')->value[$_smarty_tpl->getVariable('PageCardSmTopID')->value][$_smarty_tpl->getVariable('PageCardSmTopType')->value]; if (!is_array($_from) && !is_object($_from)) { settype($_from, 'array');}
if (count($_from) > 0){
    foreach ($_from as $_smarty_tpl->tpl_vars['blogPostItem']->key => $_smarty_tpl->tpl_vars['blogPostItem']->value){
?><?php $_template = new Smarty_Internal_Template("/custom/front/view_side_all_card_sm.tpl", $_smarty_tpl->smarty, $_smarty_tpl, $_smarty_tpl->cache_id, $_smarty_tpl->compile_id, null, null);
 echo $_template->getRenderedTemplate();?><?php $_template->updateParentVariables(0);?><?php unset($_template);?><?php }} ?></div><!-- /.card-deck --></div><!-- /.sidebar-content --><?php }?><!-- /$sectionLists|count gte 1 --><!-- card-sm middle widget --><?php if (count($_smarty_tpl->getVariable('sectionLists')->value[$_smarty_tpl->getVariable('PageCardSmMidID')->value]['articleList'])>=1){?><div class="sidebar-content"><h5 class="title"><a href="/Feed/<?php echo $_smarty_tpl->getVariable('sectionLists')->value[$_smarty_tpl->getVariable('PageCardSmMidID')->value]['url'];?>
/" title="<?php echo $_smarty_tpl->getVariable('sectionLists')->value[$_smarty_tpl->getVariable('PageCardSmMidID')->value]['name'];?>
"><?php echo $_smarty_tpl->getVariable('sectionLists')->value[$_smarty_tpl->getVariable('PageCardSmMidID')->value]['name'];?>
</a></h5><div class="card-deck flex-column"><?php  $_smarty_tpl->tpl_vars['blogPostItem'] = new Smarty_Variable;
 $_from = $_smarty_tpl->getVariable('sectionLists')->value[$_smarty_tpl->getVariable('PageCardSmMidID')->value][$_smarty_tpl->getVariable('PageCardSmMidType')->value]; if (!is_array($_from) && !is_object($_from)) { settype($_from, 'array');}
if (count($_from) > 0){
    foreach ($_from as $_smarty_tpl->tpl_vars['blogPostItem']->key => $_smarty_tpl->tpl_vars['blogPostItem']->value){
?><?php $_template = new Smarty_Internal_Template("/custom/front/view_side_all_card_sm.tpl", $_smarty_tpl->smarty, $_smarty_tpl, $_smarty_tpl->cache_id, $_smarty_tpl->compile_id, null, null);
 echo $_template->getRenderedTemplate();?><?php $_template->updateParentVariables(0);?><?php unset($_template);?><?php }} ?></div><!-- /.card-deck --></div><!-- /.sidebar-content --><?php }?><!-- /$sectionLists|count gte 1 --><!-- card-sm bottom widget --><?php if (count($_smarty_tpl->getVariable('sectionLists')->value[$_smarty_tpl->getVariable('PageCardSmBotID')->value]['articleList'])>=1){?><div class="sidebar-content"><h5 class="title"><a href="/Feed/<?php echo $_smarty_tpl->getVariable('sectionLists')->value[$_smarty_tpl->getVariable('PageCardSmBotID')->value]['url'];?>
/" title="<?php echo $_smarty_tpl->getVariable('sectionLists')->value[$_smarty_tpl->getVariable('PageCardSmBotID')->value]['name'];?>
"><?php echo $_smarty_tpl->getVariable('sectionLists')->value[$_smarty_tpl->getVariable('PageCardSmBotID')->value]['name'];?>
</a></h5><div class="card-deck flex-column"><?php  $_smarty_tpl->tpl_vars['blogPostItem'] = new Smarty_Variable;
 $_from = $_smarty_tpl->getVariable('sectionLists')->value[$_smarty_tpl->getVariable('PageCardSmBotID')->value][$_smarty_tpl->getVariable('PageCardSmBotType')->value]; if (!is_array($_from) && !is_object($_from)) { settype($_from, 'array');}
if (count($_from) > 0){
    foreach ($_from as $_smarty_tpl->tpl_vars['blogPostItem']->key => $_smarty_tpl->tpl_vars['blogPostItem']->value){
?><?php $_template = new Smarty_Internal_Template("/custom/front/view_side_all_card_sm.tpl", $_smarty_tpl->smarty, $_smarty_tpl, $_smarty_tpl->cache_id, $_smarty_tpl->compile_id, null, null);
 echo $_template->getRenderedTemplate();?><?php $_template->updateParentVariables(0);?><?php unset($_template);?><?php }} ?></div><!-- /.card-deck --></div><!-- /.sidebar-content --><?php }?><!-- /$sectionLists|count gte 1 -->