<?php /* Smarty version Smarty3-RC3, created on 2020-03-10 14:36:43
         compiled from "/var/www/html/canopy/views/templates/custom/front/view_foreach_feed_assigned_variables.tpl" */ ?>
<?php /*%%SmartyHeaderCode:14662692035e67fa5b09b621-81066405%%*/if(!defined('SMARTY_DIR')) exit('no direct access allowed');
$_smarty_tpl->decodeProperties(array (
  'file_dependency' => 
  array (
    'e454fc5b9e938bd1367174b0d210272670a40834' => 
    array (
      0 => '/var/www/html/canopy/views/templates/custom/front/view_foreach_feed_assigned_variables.tpl',
      1 => 1583872595,
    ),
  ),
  'nocache_hash' => '14662692035e67fa5b09b621-81066405',
  'function' => 
  array (
  ),
  'has_nocache_code' => false,
)); /*/%%SmartyHeaderCode%%*/?>
<?php if (!is_callable('smarty_modifier_default')) include '/var/www/html/canopy/views/libs/plugins/modifier.default.php';
if (!is_callable('smarty_modifier_replace')) include '/var/www/html/canopy/views/libs/plugins/modifier.replace.php';
if (!is_callable('smarty_modifier_strip_tags')) include '/var/www/html/canopy/views/libs/plugins/modifier.strip_tags.php';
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