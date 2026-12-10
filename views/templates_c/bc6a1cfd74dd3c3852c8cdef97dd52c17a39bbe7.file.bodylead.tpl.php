<?php /* Smarty version Smarty3-RC3, created on 2023-11-20 09:14:27
         compiled from "/var/www/html/soulegria/views/templates//core/back/bodylead.tpl" */ ?>
<?php /*%%SmartyHeaderCode:1538071825655b85e34b69e4-40968008%%*/if(!defined('SMARTY_DIR')) exit('no direct access allowed');
$_smarty_tpl->decodeProperties(array (
  'file_dependency' => 
  array (
    'bc6a1cfd74dd3c3852c8cdef97dd52c17a39bbe7' => 
    array (
      0 => '/var/www/html/soulegria/views/templates//core/back/bodylead.tpl',
      1 => 1696912390,
    ),
  ),
  'nocache_hash' => '1538071825655b85e34b69e4-40968008',
  'function' => 
  array (
  ),
  'has_nocache_code' => false,
)); /*/%%SmartyHeaderCode%%*/?>
<?php $_template = new Smarty_Internal_Template("core/back/backheader.tpl", $_smarty_tpl->smarty, $_smarty_tpl, $_smarty_tpl->cache_id, $_smarty_tpl->compile_id, null, null);
 echo $_template->getRenderedTemplate();?><?php $_template->updateParentVariables(0);?><?php unset($_template);?>
<main id="lead_admin"><form id='AddLeadForm' name='AddLeadForm'><input type='hidden' id='Action' name='Action' value='viewadd' /></form><form id='AddLeadMedicaidForm' name='AddLeadMedicaidForm'><input type='hidden' id='Action' name='Action' value='viewaddmedicaid' /></form><form id='NoRepForm' name='NoRepForm'><input type='hidden' id='Action' name='Action' value='searchnorep' /><?php if ($_smarty_tpl->getVariable('permissions')->value['allcompanies']==1){?><input type='hidden' name='CompanyID' value='0' /><?php }else{ ?><?php  $_smarty_tpl->tpl_vars['myCompany'] = new Smarty_Variable;
 $_from = $_smarty_tpl->getVariable('companyList')->value; if (!is_array($_from) && !is_object($_from)) { settype($_from, 'array');}
if (count($_from) > 0){
    foreach ($_from as $_smarty_tpl->tpl_vars['myCompany']->key => $_smarty_tpl->tpl_vars['myCompany']->value){
?><input type='hidden' name='CompanyID' value='<?php echo $_smarty_tpl->tpl_vars['myCompany']->value['CompanyID'];?>
' /><?php }} ?><?php }?></form><form id='ReferLeadForm'><input type='hidden' id='Action' name='Action' value='viewrefer' /><input type='hidden' id='LeadID' name='LeadID' value='0' /></form><form id='ConvertLeadForm'><input type='hidden' id='Action' name='Action' value='viewconvert' /><input type='hidden' id='LeadID' name='LeadID' value='0' /></form><!-- Begin Lead Admin --><div id='outer_content' class=''><div class='row mgb0'><div class='col-md-12'><h3 class='mn-subhd-h3'>Lead Admin</h3></div></div><!-- Main Row --><div class="row"><!-- Main Column --><div class="col-md-12"><!-- Lead Search Panel --><div class="panel"><!-- SearchForm --><form id='SearchForm' name='SearchForm' onsubmit='return doHelper("SearchForm","Lead","main_view",1,"",1);'><input type='hidden' id='Action' name='Action' value='search' /><?php if ($_smarty_tpl->getVariable('permissions')->value['backlinklms']==1){?><input type='hidden' id='SearchVal2' name='SearchVal2' value='Backlink' /><?php }else{ ?><input type='hidden' id='SearchVal2' name='SearchVal2' value='Active' /><?php }?><input type='hidden' name='SearchBy2' value='Status' /><input type='hidden' name='SearchVal3' value='' /><input type='hidden' name='SearchBy3' value='' /><!-- Panel Body --><div class="panel-body"><?php if ($_smarty_tpl->getVariable('permissions')->value['backlinklms']==1){?><?php }else{ ?><div class="row"><div class="col-md-12 col-lg-6" id="left_top"><button class='btn btn-outline-primary active' id='SelActive' onclick='return selStatus("Active");'>Active</button><?php if ($_smarty_tpl->getVariable('leadStatus1')->value!=''){?><button class='btn btn-outline-primary' id='Sel<?php echo $_smarty_tpl->getVariable('leadStatus1')->value;?>
' onclick='return selStatus("<?php echo $_smarty_tpl->getVariable('leadStatus1')->value;?>
");'><?php echo $_smarty_tpl->getVariable('leadStatus1')->value;?>
</button><?php }?><?php if ($_smarty_tpl->getVariable('leadStatus2')->value!=''){?><button class='btn btn-outline-primary' id='Sel<?php echo $_smarty_tpl->getVariable('leadStatus2')->value;?>
' onclick='return selStatus("<?php echo $_smarty_tpl->getVariable('leadStatus2')->value;?>
");'><?php echo $_smarty_tpl->getVariable('leadStatus2')->value;?>
</button><?php }?><?php if ($_smarty_tpl->getVariable('leadStatus3')->value!=''){?><button class='btn btn-outline-primary' id='Sel<?php echo $_smarty_tpl->getVariable('leadStatus3')->value;?>
' onclick='return selStatus("<?php echo $_smarty_tpl->getVariable('leadStatus3')->value;?>
");'><?php echo $_smarty_tpl->getVariable('leadStatus3')->value;?>
</button><?php }?><?php if ($_smarty_tpl->getVariable('leadStatus4')->value!=''){?><button class='btn btn-outline-primary' id='Sel<?php echo $_smarty_tpl->getVariable('leadStatus4')->value;?>
' onclick='return selStatus("<?php echo $_smarty_tpl->getVariable('leadStatus4')->value;?>
");'><?php echo $_smarty_tpl->getVariable('leadStatus4')->value;?>
</button><?php }?></div><!-- /col --><div class="col-md-12 col-lg-6" id="right_bot"><?php if ($_smarty_tpl->getVariable('leadStatus5')->value!=''){?><button class='btn btn-outline-primary' id='Sel<?php echo $_smarty_tpl->getVariable('leadStatus5')->value;?>
' onclick='return selStatus("<?php echo $_smarty_tpl->getVariable('leadStatus5')->value;?>
");'><?php echo $_smarty_tpl->getVariable('leadStatus5')->value;?>
</button><?php }?><?php if ($_smarty_tpl->getVariable('leadStatus6')->value!=''){?><button class='btn btn-outline-primary' id='Sel<?php echo $_smarty_tpl->getVariable('leadStatus6')->value;?>
' onclick='return selStatus("<?php echo $_smarty_tpl->getVariable('leadStatus6')->value;?>
");'><?php echo $_smarty_tpl->getVariable('leadStatus6')->value;?>
</button><?php }?><?php if ($_smarty_tpl->getVariable('leadStatus7')->value!=''){?><button class='btn btn-outline-primary' id='Sel<?php echo $_smarty_tpl->getVariable('leadStatus7')->value;?>
' onclick='return selStatus("<?php echo $_smarty_tpl->getVariable('leadStatus7')->value;?>
");'><?php echo $_smarty_tpl->getVariable('leadStatus7')->value;?>
</button><?php }?><?php if ($_smarty_tpl->getVariable('leadStatus8')->value!=''){?><button class='btn btn-outline-primary' id='Sel<?php echo $_smarty_tpl->getVariable('leadStatus8')->value;?>
' onclick='return selStatus("<?php echo $_smarty_tpl->getVariable('leadStatus8')->value;?>
");'><?php echo $_smarty_tpl->getVariable('leadStatus8')->value;?>
</button><?php }?><button class='btn btn-outline-primary' id='SelAll' onclick='return selStatus("");'>All</button></div><!-- /col --></div><!-- /row --><?php }?><div class="row" id="lead_filter"><div class="col-sm-12 col-md-4"><div class="form-group"><label for="CompanyID" class="">Company</label><select class="form-control" name='CompanyID'><?php if ($_smarty_tpl->getVariable('permissions')->value['allcompanies']==1){?><option value='0'>All</option><?php }?><?php  $_smarty_tpl->tpl_vars['myCompany'] = new Smarty_Variable;
 $_from = $_smarty_tpl->getVariable('companyList')->value; if (!is_array($_from) && !is_object($_from)) { settype($_from, 'array');}
if (count($_from) > 0){
    foreach ($_from as $_smarty_tpl->tpl_vars['myCompany']->key => $_smarty_tpl->tpl_vars['myCompany']->value){
?><option value='<?php echo $_smarty_tpl->tpl_vars['myCompany']->value['CompanyID'];?>
'><?php echo $_smarty_tpl->tpl_vars['myCompany']->value['CompanyName'];?>
</option><?php }} ?></select></div></div><!-- /col --><!-- Search Criteria --><div class="col-sm-12 col-md-4"><div class="form-group"><label for="SearchBy" class="">Search By</label><select class="form-control" name="SearchBy" title="Disposition Search Parameters: <?php if ($_smarty_tpl->getVariable('leadDisposition1')->value!=''){?><?php echo $_smarty_tpl->getVariable('leadDisposition1')->value;?>
=1, <?php }?><?php if ($_smarty_tpl->getVariable('leadDisposition2')->value!=''){?><?php echo $_smarty_tpl->getVariable('leadDisposition2')->value;?>
=2, <?php }?><?php if ($_smarty_tpl->getVariable('leadDisposition3')->value!=''){?><?php echo $_smarty_tpl->getVariable('leadDisposition3')->value;?>
=3, <?php }?><?php if ($_smarty_tpl->getVariable('leadDisposition4')->value!=''){?><?php echo $_smarty_tpl->getVariable('leadDisposition4')->value;?>
=4, <?php }?><?php if ($_smarty_tpl->getVariable('leadDisposition5')->value!=''){?><?php echo $_smarty_tpl->getVariable('leadDisposition5')->value;?>
=5, <?php }?><?php if ($_smarty_tpl->getVariable('leadDisposition6')->value!=''){?><?php echo $_smarty_tpl->getVariable('leadDisposition6')->value;?>
=6, <?php }?><?php if ($_smarty_tpl->getVariable('leadDisposition7')->value!=''){?><?php echo $_smarty_tpl->getVariable('leadDisposition7')->value;?>
=7, <?php }?><?php if ($_smarty_tpl->getVariable('leadDisposition8')->value!=''){?><?php echo $_smarty_tpl->getVariable('leadDisposition8')->value;?>
=8, <?php }?>Unassigned=0"><option value='FirstName'>First Name</option><option value='LastName'>Last Name</option><option value='Disposition'>Disposition</option><option value='EmailAddress'>Email</option><option value='CompanyName'>Company</option><option value='HomePhone'>Home Phone</option><option value='WorkPhone'>Work Phone</option><option value='CellPhone'>Cell Phone</option></select></div></div><!-- /col --><!-- Search Details --><div class="col-sm-12 col-md-4"><div class="form-group"><label for="SearchVal" class="">Input Text</label><input type='text' class='text-input form-control' name='SearchVal' value='' /></div></div><!-- /col --></div><!-- /row --></div><!-- /panel body --><div class="row"><div class="col-md-12"><!-- View Leads Button --><div class="panel-footer clearfix"><button type="submit" name="Go" class="btn btn-default form-inline pull-left"><i class="fa fa-search" aria-hidden="true"></i>View Leads</button></div></div><!-- /col --></div><!-- /row --></form><!-- /searchform --></div><!-- /lead search panel --><!-- Lead Results --><div class="row"><div class="col-md-12"><h4 id='mn-subhd-h4' class=''>Results</h4></div><!-- /col --></div><!-- /row --><div id="main_view"></div></div><!-- /main col --></div><!-- /main row --></div><!-- /outer_content --></main><!-- /#lead_admin -->
<?php $_template = new Smarty_Internal_Template("core/back/backfooter.tpl", $_smarty_tpl->smarty, $_smarty_tpl, $_smarty_tpl->cache_id, $_smarty_tpl->compile_id, null, null);
 echo $_template->getRenderedTemplate();?><?php $_template->updateParentVariables(0);?><?php unset($_template);?>