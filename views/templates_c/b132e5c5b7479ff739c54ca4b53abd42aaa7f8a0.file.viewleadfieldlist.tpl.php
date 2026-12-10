<?php /* Smarty version Smarty3-RC3, created on 2026-10-11 14:08:16
         compiled from "/var/www/html/soulegria/views/templates//core/back/viewleadfieldlist.tpl" */ ?>
<?php /*%%SmartyHeaderCode:19992050566acbecb0a6d840-65525480%%*/if(!defined('SMARTY_DIR')) exit('no direct access allowed');
$_smarty_tpl->decodeProperties(array (
  'file_dependency' => 
  array (
    'b132e5c5b7479ff739c54ca4b53abd42aaa7f8a0' => 
    array (
      0 => '/var/www/html/soulegria/views/templates//core/back/viewleadfieldlist.tpl',
      1 => 1696912418,
    ),
  ),
  'nocache_hash' => '19992050566acbecb0a6d840-65525480',
  'function' => 
  array (
  ),
  'has_nocache_code' => false,
)); /*/%%SmartyHeaderCode%%*/?>
<?php if (count($_smarty_tpl->getVariable('leadFieldList')->value)==0){?><?php }else{ ?>
<!--=== CAMPAIGN SPECIFIC DATA ===-->
<div class="content-box row" id="campaign">
	<div class="col-md-12 col-lg-8">
		<h3 class='mn-subhd-h3'>Campaign Specific Data</h3>
	</div>
  
	<div class="content-box-content col-md-12 col-lg-8">
		<div style='position:relative;' id='LeadFields'>
    
      <!-- EditLeadFields Form -->
			<form id='EditLeadFields' name='EditLeadFields' onsubmit='return doHelper("EditLeadFields","LeadField","",0,"",0);'>
				<input form='EditLeadFields' type='hidden' id='Action' name='Action' value='editmulti' />
				<input form='EditLeadFields' type='hidden' name='LeadID' value='<?php echo $_smarty_tpl->getVariable('leadDetails')->value['LeadID'];?>
' />
				<input form='EditLeadFields' type='hidden' name='CampaignID' value='<?php echo $_smarty_tpl->getVariable('leadDetails')->value['CampaignID'];?>
' />
				<?php  $_smarty_tpl->tpl_vars['myField'] = new Smarty_Variable;
 $_from = $_smarty_tpl->getVariable('leadFieldList')->value; if (!is_array($_from) && !is_object($_from)) { settype($_from, 'array');}
if (count($_from) > 0){
    foreach ($_from as $_smarty_tpl->tpl_vars['myField']->key => $_smarty_tpl->tpl_vars['myField']->value){
?>
				<div class="row">
					<div class="col-md-12">
						<div class="form-group">
							<label for="<?php echo $_smarty_tpl->tpl_vars['myField']->value['FieldName'];?>
" class=""><?php echo $_smarty_tpl->tpl_vars['myField']->value['FieldDisplayName'];?>
</label>
							<input form='EditLeadFields' type='text' class='text-input form-control' name='<?php echo $_smarty_tpl->tpl_vars['myField']->value['FieldName'];?>
' value='<?php echo $_smarty_tpl->tpl_vars['myField']->value['FieldValue'];?>
' />
						</div>
					</div>
				</div>
				<?php }} ?>
			</form><!-- /editleadfields form -->
		</div>
    
    <!-- Save Button -->
    <div class="row">
      <div class="col-md-12">
        <div class="form-group save_btn">
          <button form='EditLead' class="<?php echo $_smarty_tpl->getVariable('ButtonSaveClasses')->value;?>
" type="submit" name="save" value="Save">
            <i class="fa fa-floppy-o"></i> UPDATE/SAVE <?php echo $_smarty_tpl->getVariable('myField')->value['FieldDisplayName'];?>
 Campaign Data
          </button>
        </div>
      </div>
    </div>
	</div><!-- /col - content-box-content -->
</div><!-- /campaign specific data -->
<?php }?>