<?php /* Smarty version Smarty3-RC3, created on 2020-10-09 13:40:08
         compiled from "/var/www/html/canopy/views/templates/custom/front/view_foreach_staff_assigned_variables.tpl" */ ?>
<?php /*%%SmartyHeaderCode:15246895015f80bc98247f17-00304534%%*/if(!defined('SMARTY_DIR')) exit('no direct access allowed');
$_smarty_tpl->decodeProperties(array (
  'file_dependency' => 
  array (
    'b715ec40f784bbd043ac4600f208ccfc8e6d78f2' => 
    array (
      0 => '/var/www/html/canopy/views/templates/custom/front/view_foreach_staff_assigned_variables.tpl',
      1 => 1601656351,
    ),
  ),
  'nocache_hash' => '15246895015f80bc98247f17-00304534',
  'function' => 
  array (
  ),
  'has_nocache_code' => false,
)); /*/%%SmartyHeaderCode%%*/?>
<?php if (!is_callable('smarty_modifier_default')) include '/var/www/html/canopy/views/libs/plugins/modifier.default.php';
if (!is_callable('smarty_modifier_strip')) include '/var/www/html/canopy/views/libs/plugins/modifier.strip.php';
if (!is_callable('smarty_modifier_strip_tags')) include '/var/www/html/canopy/views/libs/plugins/modifier.strip_tags.php';
if (!is_callable('smarty_modifier_replace')) include '/var/www/html/canopy/views/libs/plugins/modifier.replace.php';
if (!is_callable('smarty_modifier_truncate')) include '/var/www/html/canopy/views/libs/plugins/modifier.truncate.php';
?><?php $_smarty_tpl->tpl_vars["hasSocial"] = new Smarty_variable(($_smarty_tpl->getVariable('staffMember')->value['TwitterURL']!='')||$_smarty_tpl->getVariable('staffMember')->value['InstaURL']!=''||$_smarty_tpl->getVariable('staffMember')->value['FacebookURL']!=''||$_smarty_tpl->getVariable('staffMember')->value['LinkedURL']!='', null, 2);?>
<?php ob_start();?><?php echo $_smarty_tpl->getVariable('staffMember')->value['articleCount']>=1;?>
<?php $_tmp1=ob_get_clean();?><?php $_smarty_tpl->tpl_vars["hasArticles"] = new Smarty_variable($_tmp1, null, 2);?>
<?php $_smarty_tpl->tpl_vars["userID"] = new Smarty_variable($_smarty_tpl->getVariable('staffMember')->value['UserID'], null, 2);?>
<?php $_smarty_tpl->tpl_vars["userFirstName"] = new Smarty_variable($_smarty_tpl->getVariable('staffMember')->value['FirstName'], null, 2);?>
<?php $_smarty_tpl->tpl_vars["userFullName"] = new Smarty_variable(($_smarty_tpl->getVariable('staffMember')->value['FirstName'])." ".($_smarty_tpl->getVariable('staffMember')->value['LastName']), null, 2);?>
<?php $_smarty_tpl->tpl_vars["userURL"] = new Smarty_variable($_smarty_tpl->getVariable('staffMember')->value['AuthorURL'], null, 2);?>
<?php $_smarty_tpl->tpl_vars["userImage"] = new Smarty_variable(smarty_modifier_default($_smarty_tpl->getVariable('staffMember')->value['ImageURL'],'/img/staff-avatar.svg'), null, 2);?>
<?php $_smarty_tpl->tpl_vars["userJobTitle"] = new Smarty_variable(smarty_modifier_default($_smarty_tpl->getVariable('staffMember')->value['JobTitle'],'Employee'), null, 2);?>
<?php $_smarty_tpl->tpl_vars["userPhone"] = new Smarty_variable($_smarty_tpl->getVariable('staffMember')->value['Phone'], null, 2);?>
<?php $_smarty_tpl->tpl_vars["userVideo"] = new Smarty_variable($_smarty_tpl->getVariable('staffMember')->value['VideoURL'], null, 2);?>
<?php $_smarty_tpl->tpl_vars["userEmail"] = new Smarty_variable($_smarty_tpl->getVariable('staffMember')->value['EmailAddress'], null, 2);?>
<?php $_smarty_tpl->tpl_vars["userBioDefault"] = new Smarty_variable("Currently, ".($_smarty_tpl->getVariable('userFullName')->value)." has not published any biographical information. Check back later for any updates.", null, 2);?>
<?php ob_start();?><?php echo $_smarty_tpl->getVariable('userBioDefault')->value;?>
<?php $_tmp2=ob_get_clean();?><?php $_smarty_tpl->tpl_vars["userBio"] = new Smarty_variable(smarty_modifier_default(smarty_modifier_truncate(smarty_modifier_replace(smarty_modifier_strip_tags(smarty_modifier_strip($_smarty_tpl->getVariable('staffMember')->value['AuthorBio']),false),'"','&quot;'),140),$_tmp2), null, 2);?>
<?php ob_start();?><?php echo $_smarty_tpl->getVariable('SocMedFacebookFull')->value;?>
<?php $_tmp3=ob_get_clean();?><?php $_smarty_tpl->tpl_vars["userFacebook"] = new Smarty_variable(smarty_modifier_default($_smarty_tpl->getVariable('staffMember')->value['FacebookURL'],$_tmp3), null, 2);?>
<?php $_smarty_tpl->tpl_vars["userTwitter"] = new Smarty_variable($_smarty_tpl->getVariable('staffMember')->value['TwitterURL'], null, 2);?>
<?php $_smarty_tpl->tpl_vars["userInstagram"] = new Smarty_variable($_smarty_tpl->getVariable('staffMember')->value['InstaURL'], null, 2);?>
<?php $_smarty_tpl->tpl_vars["userLinkedIn"] = new Smarty_variable($_smarty_tpl->getVariable('staffMember')->value['LinkedURL'], null, 2);?>