<?php /* Smarty version Smarty3-RC3, created on 2023-10-24 09:39:49
         compiled from "/var/www/html/soulegria/views/templates/custom/back/view_lead_assigned_variables.tpl" */ ?>
<?php /*%%SmartyHeaderCode:9318331966537e545af5436-81401991%%*/if(!defined('SMARTY_DIR')) exit('no direct access allowed');
$_smarty_tpl->decodeProperties(array (
  'file_dependency' => 
  array (
    '8e0bc5ca9ad6f8f839f0cdd8fcef47d7c3fd5fa6' => 
    array (
      0 => '/var/www/html/soulegria/views/templates/custom/back/view_lead_assigned_variables.tpl',
      1 => 1696912489,
    ),
  ),
  'nocache_hash' => '9318331966537e545af5436-81401991',
  'function' => 
  array (
  ),
  'has_nocache_code' => false,
)); /*/%%SmartyHeaderCode%%*/?>

<?php $_smarty_tpl->tpl_vars["leadID"] = new Smarty_variable($_smarty_tpl->getVariable('leadDetails')->value['LeadID'], null, 2);?>
<?php $_smarty_tpl->tpl_vars["leadStatus"] = new Smarty_variable($_smarty_tpl->getVariable('leadDetails')->value['Status'], null, 2);?>
<?php $_smarty_tpl->tpl_vars["leadDisposition"] = new Smarty_variable($_smarty_tpl->getVariable('leadDetails')->value['Disposition'], null, 2);?>
<?php $_smarty_tpl->tpl_vars["leadFirstName"] = new Smarty_variable($_smarty_tpl->getVariable('leadDetails')->value['FirstName'], null, 2);?>
<?php $_smarty_tpl->tpl_vars["leadLastName"] = new Smarty_variable($_smarty_tpl->getVariable('leadDetails')->value['LastName'], null, 2);?>
<?php $_smarty_tpl->tpl_vars["leadState"] = new Smarty_variable($_smarty_tpl->getVariable('leadDetails')->value['ShippingState'], null, 2);?>
<?php $_smarty_tpl->tpl_vars["leadChildName"] = new Smarty_variable($_smarty_tpl->getVariable('leadDetails')->value['ChildName'], null, 2);?>
<?php $_smarty_tpl->tpl_vars["leadIsPG"] = new Smarty_variable($_smarty_tpl->getVariable('leadDetails')->value['GuardPG'], null, 2);?>
<?php $_smarty_tpl->tpl_vars["leadRelationToChild"] = new Smarty_variable($_smarty_tpl->getVariable('leadDetails')->value['GuardRelationship'], null, 2);?>
<?php $_smarty_tpl->tpl_vars["leadContactMethod"] = new Smarty_variable($_smarty_tpl->getVariable('leadDetails')->value['GuardMethod'], null, 2);?>
<?php $_smarty_tpl->tpl_vars["leadContactTime"] = new Smarty_variable($_smarty_tpl->getVariable('leadDetails')->value['BestContact'], null, 2);?>
<?php $_smarty_tpl->tpl_vars["leadMonthlyBudget"] = new Smarty_variable($_smarty_tpl->getVariable('leadDetails')->value['MonthlyBudget'], null, 2);?>
<?php $_smarty_tpl->tpl_vars["leadHowHear"] = new Smarty_variable($_smarty_tpl->getVariable('leadDetails')->value['HowHear'], null, 2);?>

<?php $_smarty_tpl->tpl_vars["leadStatus1"] = new Smarty_variable("Applicant", null, 2);?>
<?php $_smarty_tpl->tpl_vars["leadStatus2"] = new Smarty_variable("Assigned", null, 2);?>
<?php $_smarty_tpl->tpl_vars["leadStatus3"] = new Smarty_variable("Buyer", null, 2);?>
<?php $_smarty_tpl->tpl_vars["leadStatus4"] = new Smarty_variable("Deactivated", null, 2);?>
<?php $_smarty_tpl->tpl_vars["leadStatus5"] = new Smarty_variable("Enrolled", null, 2);?>
<?php $_smarty_tpl->tpl_vars["leadStatus6"] = new Smarty_variable("Filed", null, 2);?>
<?php $_smarty_tpl->tpl_vars["leadStatus7"] = new Smarty_variable("Prospect", null, 2);?>
<?php $_smarty_tpl->tpl_vars["leadStatus8"] = new Smarty_variable("Referred", null, 2);?>

<?php $_smarty_tpl->tpl_vars["leadDisposition1"] = new Smarty_variable("High Priority", null, 2);?>
<?php $_smarty_tpl->tpl_vars["leadDisposition2"] = new Smarty_variable("HPL", null, 2);?>
<?php $_smarty_tpl->tpl_vars["leadDisposition3"] = new Smarty_variable("Low Priority", null, 2);?>
<?php $_smarty_tpl->tpl_vars["leadDisposition4"] = new Smarty_variable("Missed Call", null, 2);?>
<?php $_smarty_tpl->tpl_vars["leadDisposition5"] = new Smarty_variable("Web-Form", null, 2);?>
<?php $_smarty_tpl->tpl_vars["leadDisposition6"] = new Smarty_variable("Phone Call", null, 2);?>
<?php $_smarty_tpl->tpl_vars["leadDisposition7"] = new Smarty_variable("YOQ", null, 2);?>
<?php $_smarty_tpl->tpl_vars["leadDisposition8"] = new Smarty_variable('', null, 2);?>




