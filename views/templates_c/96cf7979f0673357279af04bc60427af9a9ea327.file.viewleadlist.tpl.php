<?php /* Smarty version Smarty3-RC3, created on 2023-11-20 09:14:31
         compiled from "/var/www/html/soulegria/views/templates//core/back/viewleadlist.tpl" */ ?>
<?php /*%%SmartyHeaderCode:1215947394655b85e7dfa8f2-76806969%%*/if(!defined('SMARTY_DIR')) exit('no direct access allowed');
$_smarty_tpl->decodeProperties(array (
  'file_dependency' => 
  array (
    '96cf7979f0673357279af04bc60427af9a9ea327' => 
    array (
      0 => '/var/www/html/soulegria/views/templates//core/back/viewleadlist.tpl',
      1 => 1696912425,
    ),
  ),
  'nocache_hash' => '1215947394655b85e7dfa8f2-76806969',
  'function' => 
  array (
  ),
  'has_nocache_code' => false,
)); /*/%%SmartyHeaderCode%%*/?>
<?php if (!is_callable('smarty_modifier_date_format')) include '/var/www/html/soulegria/views/libs/plugins/modifier.date_format.php';
?><?php $_template = new Smarty_Internal_Template("custom/back/view_lead_assigned_variables.tpl", $_smarty_tpl->smarty, $_smarty_tpl, $_smarty_tpl->cache_id, $_smarty_tpl->compile_id, null, null);
 echo $_template->getRenderedTemplate();?><?php $_template->updateParentVariables(0);?><?php unset($_template);?>
<!--=== LEAD SEARCH RESULTS LIST ===--><table id='sorttable' cellspacing='1' class='table table-striped table-hover table-sm tablesorter'><thead class='thead-default'><tr><th>View <br class="vis_md" />Lead</th><th><span class="hide_md">Disposition</span><span class="vis_md">Dispo-<br />sition</span></th><th>First <br class="vis_md" />Name</th><th>Last <br class="vis_md" />Name</th><th>Email</th><th>Phone</th><th class="created">Created</th><th>Modified</th></tr></thead><tbody><?php  $_smarty_tpl->tpl_vars['myLead'] = new Smarty_Variable;
 $_from = $_smarty_tpl->getVariable('leadList')->value; if (!is_array($_from) && !is_object($_from)) { settype($_from, 'array');}
if (count($_from) > 0){
    foreach ($_from as $_smarty_tpl->tpl_vars['myLead']->key => $_smarty_tpl->tpl_vars['myLead']->value){
?><?php $_smarty_tpl->tpl_vars["leadDisposition"] = new Smarty_variable($_smarty_tpl->tpl_vars['myLead']->value['Disposition'], null, 2);?><tr><!-- View Lead --><td><a style='color:#337ab7' href='#' onclick='return doLeadHelper("ViewLead<?php echo $_smarty_tpl->tpl_vars['myLead']->value['LeadID'];?>
","Lead","outer_content",1,"",0);'>View/Edit</a></td><!-- Disposition --><td><?php if ($_smarty_tpl->getVariable('leadDisposition')->value==1){?><span class=""><?php echo $_smarty_tpl->getVariable('leadDisposition1')->value;?>
</span><?php }elseif($_smarty_tpl->getVariable('leadDisposition')->value==2){?><span class=""><?php echo $_smarty_tpl->getVariable('leadDisposition2')->value;?>
</span><?php }elseif($_smarty_tpl->getVariable('leadDisposition')->value==3){?><span class=""><?php echo $_smarty_tpl->getVariable('leadDisposition3')->value;?>
</span><?php }elseif($_smarty_tpl->getVariable('leadDisposition')->value==4){?><span class=""><?php echo $_smarty_tpl->getVariable('leadDisposition4')->value;?>
</span><?php }elseif($_smarty_tpl->getVariable('leadDisposition')->value==5){?><span class=""><?php echo $_smarty_tpl->getVariable('leadDisposition5')->value;?>
</span><?php }elseif($_smarty_tpl->getVariable('leadDisposition')->value==6){?><span class=""><?php echo $_smarty_tpl->getVariable('leadDisposition6')->value;?>
</span><?php }elseif($_smarty_tpl->getVariable('leadDisposition')->value==7){?><span class=""><?php echo $_smarty_tpl->getVariable('leadDisposition7')->value;?>
</span><?php }elseif($_smarty_tpl->getVariable('leadDisposition')->value==8){?><span class=""><?php echo $_smarty_tpl->getVariable('leadDisposition8')->value;?>
</span><?php }else{ ?><span class="clr-dgry">X</span><?php }?></td><!-- First Name --><td><?php echo $_smarty_tpl->tpl_vars['myLead']->value['FirstName'];?>
<form id='ViewLead<?php echo $_smarty_tpl->tpl_vars['myLead']->value['LeadID'];?>
' name='ViewLead<?php echo $_smarty_tpl->tpl_vars['myLead']->value['LeadID'];?>
'><input type='hidden' id='Action' name='Action' value='view' /><input type='hidden' id='LeadID' name='LeadID' value='<?php echo $_smarty_tpl->tpl_vars['myLead']->value['LeadID'];?>
' /></form></td><!-- Last Name --><td><?php echo $_smarty_tpl->tpl_vars['myLead']->value['LastName'];?>
</td><!-- Email --><td><?php echo $_smarty_tpl->tpl_vars['myLead']->value['EmailAddress'];?>
</td><!-- Phone --><td><?php echo $_smarty_tpl->tpl_vars['myLead']->value['HomePhone'];?>
</td><!-- Created --><td class="created"><?php echo smarty_modifier_date_format($_smarty_tpl->tpl_vars['myLead']->value['CreatedDate'],"%D");?>
</td><!-- Modified --><td><?php echo smarty_modifier_date_format($_smarty_tpl->tpl_vars['myLead']->value['LastModifiedDate'],"%D");?>
</td></tr><?php }} ?></tbody></table><div id='pager' class='pager'><form class='form-inline'><img src='/img/pager/first.png' class='first' title='Go to first page' /><img src='/img/pager/prev.png' class='prev' title='Go to previous page' /><input type='text' class='pagedisplay form-control wdt100' /><img src='/img/pager/next.png' class='next' title='Go to next page' /><img src='/img/pager/last.png' class='last' title='Go to last page' /><select class='pagesize form-control wdt100'><option selected='selected'  value='10'>10</option><option value='20'>20</option><option value='30'>30</option><option  value='40'>40</option></select></form></div>