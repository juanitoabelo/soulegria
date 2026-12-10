<?php /* Smarty version Smarty3-RC3, created on 2019-05-02 13:05:34
         compiled from "/var/www/html/cdp/views/templates//core/back/viewleadlist.tpl" */ ?>
<?php /*%%SmartyHeaderCode:53556885ccb3f7e7fc422-44858895%%*/if(!defined('SMARTY_DIR')) exit('no direct access allowed');
$_smarty_tpl->decodeProperties(array (
  'file_dependency' => 
  array (
    '17671e9d22ef7625555b9495e087546c8a3276ff' => 
    array (
      0 => '/var/www/html/cdp/views/templates//core/back/viewleadlist.tpl',
      1 => 1554925899,
    ),
  ),
  'nocache_hash' => '53556885ccb3f7e7fc422-44858895',
  'function' => 
  array (
  ),
  'has_nocache_code' => false,
)); /*/%%SmartyHeaderCode%%*/?>
<?php if (!is_callable('smarty_modifier_date_format')) include '/var/www/html/cdp/views/libs/plugins/modifier.date_format.php';
?><!--=== LEAD SEARCH RESULTS LIST ===-->
<table id='sorttable' cellspacing='1' class='table table-striped table-hover table-sm tablesorter'>
  <thead class='thead-default'>
    <tr>
      <th>View <br class="vis_md" />Lead</th>
      <th><span class="hide_md">Disposition</span><span class="vis_md">Dispo-<br />sition</span></th>
      <th>First <br class="vis_md" />Name</th>
      <th>Last <br class="vis_md" />Name</th>
      <th>Email</th>
      <th>Phone</th>
      <th class="service">Service</th>
      <th class="created">Created</th>
      <th>Modified</th>
    </tr>
  </thead>
  
  <tbody>
    <?php  $_smarty_tpl->tpl_vars['myLead'] = new Smarty_Variable;
 $_from = $_smarty_tpl->getVariable('leadList')->value; if (!is_array($_from) && !is_object($_from)) { settype($_from, 'array');}
if (count($_from) > 0){
    foreach ($_from as $_smarty_tpl->tpl_vars['myLead']->key => $_smarty_tpl->tpl_vars['myLead']->value){
?>
    <tr>
    
      <!-- View Lead -->
      <td>
        <a style='color:#337ab7' href='#' onclick='return doLeadHelper("ViewLead<?php echo $_smarty_tpl->tpl_vars['myLead']->value['LeadID'];?>
","Lead","outer_content",1,"",0);'>
        View/Edit
        </a>
      </td>
      <!-- Disposition -->
      <td>
        <?php if ($_smarty_tpl->tpl_vars['myLead']->value['Disposition']==1){?>
          <span class="clr-hot">High</span>
        <?php }elseif($_smarty_tpl->tpl_vars['myLead']->value['Disposition']==2){?>
          <span class="clr-warm">HPL</span>
        <?php }elseif($_smarty_tpl->tpl_vars['myLead']->value['Disposition']==3){?>
          <span class="clr-warning">Low</span>
        <?php }elseif($_smarty_tpl->tpl_vars['myLead']->value['Disposition']==4){?>
          <span class="clr-warm">Miss-Call</span>
        <?php }elseif($_smarty_tpl->tpl_vars['myLead']->value['Disposition']==5){?>
          <span class="clr-warm">Web-Form</span>
        <?php }elseif($_smarty_tpl->tpl_vars['myLead']->value['Disposition']==6){?>
          <span class="clr-warm">Phone Call</span>
        <?php }elseif($_smarty_tpl->tpl_vars['myLead']->value['Disposition']==7){?>
          <span class="clr-warm">YOQ</span>
        <?php }else{ ?>
          <span class="clr-dgry">X</span>
        <?php }?>
      </td>
      <!-- First Name -->
      <td>
        <?php echo $_smarty_tpl->tpl_vars['myLead']->value['FirstName'];?>

        <form id='ViewLead<?php echo $_smarty_tpl->tpl_vars['myLead']->value['LeadID'];?>
' name='ViewLead<?php echo $_smarty_tpl->tpl_vars['myLead']->value['LeadID'];?>
'>
          <input type='hidden' id='Action' name='Action' value='view' />
          <input type='hidden' id='LeadID' name='LeadID' value='<?php echo $_smarty_tpl->tpl_vars['myLead']->value['LeadID'];?>
' />
        </form>
      </td>
      <!-- Last Name -->
      <td>
        <?php echo $_smarty_tpl->tpl_vars['myLead']->value['LastName'];?>

      </td>
      <!-- Email -->
      <td>
        <?php echo $_smarty_tpl->tpl_vars['myLead']->value['EmailAddress'];?>

      </td>
      <!-- Phone -->
      <td>
        <?php echo $_smarty_tpl->tpl_vars['myLead']->value['HomePhone'];?>

      </td>
      <!-- Service -->
      <td class="service">
        <?php  $_smarty_tpl->tpl_vars['myProduct'] = new Smarty_Variable;
 $_from = $_smarty_tpl->getVariable('productList')->value; if (!is_array($_from) && !is_object($_from)) { settype($_from, 'array');}
if (count($_from) > 0){
    foreach ($_from as $_smarty_tpl->tpl_vars['myProduct']->key => $_smarty_tpl->tpl_vars['myProduct']->value){
?>
          <?php if ($_smarty_tpl->tpl_vars['myProduct']->value['ProductID']==$_smarty_tpl->tpl_vars['myLead']->value['ProductID']){?>
            <?php echo $_smarty_tpl->tpl_vars['myProduct']->value['ProductName'];?>

          <?php }?>
        <?php }} ?>
      </td>
      <!-- Created -->
      <td class="created">
        <?php echo smarty_modifier_date_format($_smarty_tpl->tpl_vars['myLead']->value['CreatedDate'],"%D");?>

      </td>
      <!-- Modified -->
      <td>
        <?php echo smarty_modifier_date_format($_smarty_tpl->tpl_vars['myLead']->value['LastModifiedDate'],"%D");?>

      </td>
    </tr>
    <?php }} ?>
  </tbody>
</table>

<div id='pager' class='pager'>
  <form class='form-inline'>
    <img src='<?php echo $_smarty_tpl->getVariable('THEFULLURL')->value;?>
img/pager/first.png' class='first' title='Go to first page' />
    <img src='<?php echo $_smarty_tpl->getVariable('THEFULLURL')->value;?>
img/pager/prev.png' class='prev' title='Go to previous page' />
    <input type='text' class='pagedisplay form-control wdt100' />
    <img src='<?php echo $_smarty_tpl->getVariable('THEFULLURL')->value;?>
img/pager/next.png' class='next' title='Go to next page' />
    <img src='<?php echo $_smarty_tpl->getVariable('THEFULLURL')->value;?>
img/pager/last.png' class='last' title='Go to last page' />
    <select class='pagesize form-control wdt100'>
      <option selected='selected'  value='10'>10</option>
      <option value='20'>20</option>
      <option value='30'>30</option>
      <option  value='40'>40</option>
    </select>
  </form>
</div>