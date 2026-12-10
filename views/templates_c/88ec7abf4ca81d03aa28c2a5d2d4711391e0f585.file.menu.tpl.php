<?php /* Smarty version Smarty3-RC3, created on 2023-10-22 06:20:39
         compiled from "/var/www/html/soulegria/views/templates//custom/front/menu.tpl" */ ?>
<?php /*%%SmartyHeaderCode:56830097565351397682e67-27725638%%*/if(!defined('SMARTY_DIR')) exit('no direct access allowed');
$_smarty_tpl->decodeProperties(array (
  'file_dependency' => 
  array (
    '88ec7abf4ca81d03aa28c2a5d2d4711391e0f585' => 
    array (
      0 => '/var/www/html/soulegria/views/templates//custom/front/menu.tpl',
      1 => 1696912508,
    ),
  ),
  'nocache_hash' => '56830097565351397682e67-27725638',
  'function' => 
  array (
  ),
  'has_nocache_code' => false,
)); /*/%%SmartyHeaderCode%%*/?>
<?php if (!is_callable('smarty_modifier_sortby')) include '/var/www/html/soulegria/views/libs/plugins/modifier.sortby.php';
?><!-- Begin navbar --><ul class="navbar-nav mr-auto"><?php  $_smarty_tpl->tpl_vars['menuItem'] = new Smarty_Variable;
 $_from = smarty_modifier_sortby($_smarty_tpl->getVariable('menuData')->value,'#Sort'); if (!is_array($_from) && !is_object($_from)) { settype($_from, 'array');}
if (count($_from) > 0){
    foreach ($_from as $_smarty_tpl->tpl_vars['menuItem']->key => $_smarty_tpl->tpl_vars['menuItem']->value){
?><?php $_smarty_tpl->tpl_vars["rootID"] = new Smarty_variable($_smarty_tpl->tpl_vars['menuItem']->value['Details']['MenuBuilderID'], null, null);?><?php if ($_smarty_tpl->tpl_vars['menuItem']->value['HasChildren']){?><!-- nav-item dropdown --><li class="nav-item dropdown"><a id="dropdown-<?php echo $_smarty_tpl->getVariable('rootID')->value;?>
" class="nav-link dropdown-toggle" href="#" title="navigation dropdown" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false" role="button"><?php echo $_smarty_tpl->tpl_vars['menuItem']->value['Details']['DisplayText'];?>
</a><!-- dropdown-menu --><div class="dropdown-menu" aria-labelledby="dropdown-<?php echo $_smarty_tpl->getVariable('rootID')->value;?>
"><?php  $_smarty_tpl->tpl_vars['menuItemChild'] = new Smarty_Variable;
 $_from = smarty_modifier_sortby($_smarty_tpl->tpl_vars['menuItem']->value['Children'],'#Sort'); if (!is_array($_from) && !is_object($_from)) { settype($_from, 'array');}
if (count($_from) > 0){
    foreach ($_from as $_smarty_tpl->tpl_vars['menuItemChild']->key => $_smarty_tpl->tpl_vars['menuItemChild']->value){
?><!-- dropdown-item --><a class="dropdown-item" href="<?php echo $_smarty_tpl->tpl_vars['menuItemChild']->value['Details']['Link'];?>
" title="navigation link"><?php echo $_smarty_tpl->tpl_vars['menuItemChild']->value['Details']['DisplayText'];?>
</a><?php }} ?><!-- /$menuItem.Children menuItemChild --></div><!-- /.dropdown-menu --></li><!-- /.nav-item.dropdown --><?php }else{ ?><!-- nav-item --><li class="nav-item"><a class="nav-link" href="<?php echo $_smarty_tpl->tpl_vars['menuItem']->value['Details']['Link'];?>
" title="navigation link"><?php echo $_smarty_tpl->tpl_vars['menuItem']->value['Details']['DisplayText'];?>
</a></li><?php }?>		<?php }} ?><!-- /$menuData menuItem --></ul><!-- /.navbar-nav -->