<?php /* Smarty version Smarty3-RC3, created on 2023-10-15 09:15:02
         compiled from "/var/www/html/soulegria/views/templates/custom/front/view_foreach_feed_assigned_variables.tpl" */ ?>
<?php /*%%SmartyHeaderCode:523593624652c01f6eff0d8-32040589%%*/if(!defined('SMARTY_DIR')) exit('no direct access allowed');
$_smarty_tpl->decodeProperties(array (
  'file_dependency' => 
  array (
    'c02e1833f69cd2b4e345aa5fad9670f01570b3d4' => 
    array (
      0 => '/var/www/html/soulegria/views/templates/custom/front/view_foreach_feed_assigned_variables.tpl',
      1 => 1696912492,
    ),
  ),
  'nocache_hash' => '523593624652c01f6eff0d8-32040589',
  'function' => 
  array (
  ),
  'has_nocache_code' => false,
)); /*/%%SmartyHeaderCode%%*/?>
<?php if (!is_callable('smarty_modifier_default')) include '/var/www/html/soulegria/views/libs/plugins/modifier.default.php';
if (!is_callable('smarty_modifier_replace')) include '/var/www/html/soulegria/views/libs/plugins/modifier.replace.php';
if (!is_callable('smarty_modifier_strip_tags')) include '/var/www/html/soulegria/views/libs/plugins/modifier.strip_tags.php';
?><?php $_smarty_tpl->tpl_vars["postItemTitle"] = new Smarty_variable($_smarty_tpl->getVariable('myFeed')->value['FeedItemTitle'], null, 2);?>
<?php $_smarty_tpl->tpl_vars["postItemURL"] = new Smarty_variable($_smarty_tpl->getVariable('myFeed')->value['FeedItemURL'], null, 2);?>
<?php ob_start();?><?php echo $_smarty_tpl->getVariable('ImgPlaceholder')->value;?>
<?php $_tmp1=ob_get_clean();?><?php $_smarty_tpl->tpl_vars["postItemImage"] = new Smarty_variable(smarty_modifier_default($_smarty_tpl->getVariable('myFeed')->value['FeedImage'],$_tmp1), null, 2);?>
<?php $_smarty_tpl->tpl_vars["postItemDate"] = new Smarty_variable($_smarty_tpl->getVariable('myFeed')->value['FeedItem']['PostDate'], null, 2);?>
<?php ob_start();?><?php echo smarty_modifier_strip_tags($_smarty_tpl->getVariable('myFeed')->value['FeedItemDesc'],false);?>
<?php $_tmp2=ob_get_clean();?><?php $_smarty_tpl->tpl_vars["postItemDescription"] = new Smarty_variable(smarty_modifier_default(smarty_modifier_replace($_smarty_tpl->getVariable('myFeed')->value['FeedItem']['MetaDesc'],'"','&quot;'),$_tmp2), null, 2);?>
<?php $_smarty_tpl->tpl_vars["authorName"] = new Smarty_variable(smarty_modifier_default($_smarty_tpl->getVariable('myFeed')->value['AuthorName'],'Admin User'), null, 2);?>
<?php $_smarty_tpl->tpl_vars["authorURL"] = new Smarty_variable(smarty_modifier_default($_smarty_tpl->getVariable('myFeed')->value['AuthorURL'],'/Author/Admin-User-99/'), null, 2);?>
<?php $_smarty_tpl->tpl_vars["authorImage"] = new Smarty_variable(smarty_modifier_default($_smarty_tpl->getVariable('myFeed')->value['AuthorImage'],'/img/staff-avatar.svg'), null, 2);?>