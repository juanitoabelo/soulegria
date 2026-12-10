<?php /* Smarty version Smarty3-RC3, created on 2019-04-10 15:45:55
         compiled from "/var/www/html/cdp/views/templates//custom/front/menu.tpl" */ ?>
<?php /*%%SmartyHeaderCode:9453150125cae6413f37403-93675304%%*/if(!defined('SMARTY_DIR')) exit('no direct access allowed');
$_smarty_tpl->decodeProperties(array (
  'file_dependency' => 
  array (
    '1e1568aa58adaef7ec51c650f5852c6c9d5f895f' => 
    array (
      0 => '/var/www/html/cdp/views/templates//custom/front/menu.tpl',
      1 => 1554925899,
    ),
  ),
  'nocache_hash' => '9453150125cae6413f37403-93675304',
  'function' => 
  array (
  ),
  'has_nocache_code' => false,
)); /*/%%SmartyHeaderCode%%*/?>
<nav itemscope="" itemtype="https://schema.org/SiteNavigationElement"><meta itemprop="name" content="<?php echo $_smarty_tpl->getVariable('CompanyName')->value;?>
 main navigation" /><a id="mobile-menu-button" class="mobile-menu-button" href="#"><i class="far fa-bars"></i></a><!--== Begin Menu ==--><ul class="menu clearfix" id="menu"><?php  $_smarty_tpl->tpl_vars['menuItem'] = new Smarty_Variable;
 $_from = $_smarty_tpl->getVariable('menuData')->value; if (!is_array($_from) && !is_object($_from)) { settype($_from, 'array');}
if (count($_from) > 0){
    foreach ($_from as $_smarty_tpl->tpl_vars['menuItem']->key => $_smarty_tpl->tpl_vars['menuItem']->value){
?><?php if ($_smarty_tpl->tpl_vars['menuItem']->value['HasChildren']){?><li class="dropdown"><a href="<?php echo $_smarty_tpl->tpl_vars['menuItem']->value['Details']['Link'];?>
"><?php echo $_smarty_tpl->tpl_vars['menuItem']->value['Details']['DisplayText'];?>
</a><ul><?php  $_smarty_tpl->tpl_vars['menuItemChild'] = new Smarty_Variable;
 $_from = $_smarty_tpl->tpl_vars['menuItem']->value['Children']; if (!is_array($_from) && !is_object($_from)) { settype($_from, 'array');}
if (count($_from) > 0){
    foreach ($_from as $_smarty_tpl->tpl_vars['menuItemChild']->key => $_smarty_tpl->tpl_vars['menuItemChild']->value){
?><?php if ($_smarty_tpl->tpl_vars['menuItemChild']->value['HasChildren']){?><li class="dropdown"><a href="<?php echo $_smarty_tpl->tpl_vars['menuItemChild']->value['Details']['Link'];?>
"><?php echo $_smarty_tpl->tpl_vars['menuItemChild']->value['Details']['DisplayText'];?>
</a><ul><?php  $_smarty_tpl->tpl_vars['menuItemGrandChild'] = new Smarty_Variable;
 $_from = $_smarty_tpl->tpl_vars['menuItemChild']->value['Children']; if (!is_array($_from) && !is_object($_from)) { settype($_from, 'array');}
if (count($_from) > 0){
    foreach ($_from as $_smarty_tpl->tpl_vars['menuItemGrandChild']->key => $_smarty_tpl->tpl_vars['menuItemGrandChild']->value){
?><li><a href="<?php echo $_smarty_tpl->tpl_vars['menuItemGrandChild']->value['Details']['Link'];?>
"><?php echo $_smarty_tpl->tpl_vars['menuItemGrandChild']->value['Details']['DisplayText'];?>
</a></li><?php }} ?></ul></li><?php }else{ ?><li><a href="<?php echo $_smarty_tpl->tpl_vars['menuItemChild']->value['Details']['Link'];?>
"><?php echo $_smarty_tpl->tpl_vars['menuItemChild']->value['Details']['DisplayText'];?>
</a></li><?php }?><?php }} ?></ul></li><!-- /.dropdown --><?php }else{ ?><li><a href="<?php echo $_smarty_tpl->tpl_vars['menuItem']->value['Details']['Link'];?>
"><?php echo $_smarty_tpl->tpl_vars['menuItem']->value['Details']['DisplayText'];?>
</a></li><?php }?><?php }} ?><!-- Login --><li class="login hides_992"><a href="/login/" target="_blank"><i class="far fa-sign-in" aria-hidden="true"></i> Login</a></li></ul></nav><!-- /main navigation -->