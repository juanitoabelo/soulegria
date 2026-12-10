<?php /* Smarty version Smarty3-RC3, created on 2026-10-11 14:08:16
         compiled from "/var/www/html/soulegria/views/templates//core/back/viewleadnotelist.tpl" */ ?>
<?php /*%%SmartyHeaderCode:1872350786acbecb0a79a80-94149375%%*/if(!defined('SMARTY_DIR')) exit('no direct access allowed');
$_smarty_tpl->decodeProperties(array (
  'file_dependency' => 
  array (
    'af4274063b77c2a5194a0c7762949503c9789a6f' => 
    array (
      0 => '/var/www/html/soulegria/views/templates//core/back/viewleadnotelist.tpl',
      1 => 1696912398,
    ),
  ),
  'nocache_hash' => '1872350786acbecb0a79a80-94149375',
  'function' => 
  array (
  ),
  'has_nocache_code' => false,
)); /*/%%SmartyHeaderCode%%*/?>
<?php if (!is_callable('smarty_modifier_date_format')) include '/var/www/html/soulegria/views/libs/plugins/modifier.date_format.php';
if (!is_callable('smarty_modifier_wordwrap')) include '/var/www/html/soulegria/views/libs/plugins/modifier.wordwrap.php';
?><!--=== LEAD NOTES LIST ===-->
<div class="content-box row" id="notes">
	<div class="col-md-12 col-lg-8">
		<h3 class='mn-subhd-h3'>Lead Notes</h3>
	</div>
  
	<div class="content-box-content col-md-12 col-lg-8">
		<div style='position:relative;' id='LeadNoteList'>
			<div id='InnerNoteList'>

        <!-- AddNote Form -->
        <label form="AddNote" for="NoteText" class="add_new">
          Add a new lead note for <?php echo $_smarty_tpl->getVariable('leadDetails')->value['FirstName'];?>
 <?php echo $_smarty_tpl->getVariable('leadDetails')->value['LastName'];?>

        </label>
        
        <form id='AddNote' name='AddNote'>
          <input form='AddNote' type='hidden' id='Action' name='Action' value='add' />
          <input form='AddNote' type='hidden' name='LeadID' value='<?php echo $_smarty_tpl->getVariable('leadDetails')->value['LeadID'];?>
' />
          <input form='AddNote' type='hidden' name='EnteredBy' value='<?php echo $_smarty_tpl->getVariable('userID')->value;?>
' />

          <?php if ($_smarty_tpl->getVariable('permissions')->value['backlinklms']==1){?>
          <input form='AddNote' type='hidden' name='NoteType' value='1' />
          <?php }else{ ?>
          <?php }?>
          
          <div class="row">
            <div class="col-xs-12 col-sm-9 col-md-9 col-lg-10">
              <?php if ($_smarty_tpl->getVariable('permissions')->value['backlinklms']==1){?>
              <input form='AddNote' type='text' class='text-input form-control form-inline' style='width:240px;' name='NoteText' />
              <select form='AddNote' name='NoteType'>
                <option value='1'>Note</option>
                <option value='9'>Link</option>
              </select>
              <input form='AddNote' type='button' class='button' onclick='return doHelper("AddNote","LeadNote","LeadNoteList",1,"InnerNoteList",0);' value='Add' />
              <?php }else{ ?>
              <!-- NoteText -->
              <input form='AddNote' type='text' class='note_text text-input form-control form-inline' name='NoteText' />
            </div><!-- /col -->
            
            <div class="col-xs-12 col-sm-3 col-md-3 col-lg-2">
              <!-- Add Note Button -->
              <input form='AddNote' type='button' class='btn btn-warning' onclick='return doHelper("AddNote","LeadNote","LeadNoteList",1,"InnerNoteList",0);' value='+ Add Note' />
              <?php }?>
            </div><!-- /col -->
          </div><!-- /row -->

        </form><!-- /addnote form -->

        <h4 class='mn-subhd-h4'>Lead Notes List</h4>
        
				<!-- Lead Notes Table -->
				<table id='sorttable_one' cellspacing='1' class='table table-striped table-hover table-sm tablesorter'>
					<thead class='thead-default'>
						<tr>
							<th>Entered By</th>
							<th>Date</th>
							<th>Note</th>
							<?php if ($_smarty_tpl->getVariable('permissions')->value['backlinklms']==1){?>
							<th>Link?</th>
							<?php }?>
						</tr>
					</thead>
          
					<tbody>
						<?php  $_smarty_tpl->tpl_vars['myLeadNote'] = new Smarty_Variable;
 $_from = $_smarty_tpl->getVariable('leadNoteList')->value; if (!is_array($_from) && !is_object($_from)) { settype($_from, 'array');}
if (count($_from) > 0){
    foreach ($_from as $_smarty_tpl->tpl_vars['myLeadNote']->key => $_smarty_tpl->tpl_vars['myLeadNote']->value){
?>
						<tr>
							<td><?php echo $_smarty_tpl->tpl_vars['myLeadNote']->value['EnteredByName'];?>
</td>
							<td><?php echo smarty_modifier_date_format($_smarty_tpl->tpl_vars['myLeadNote']->value['EnteredDate'],'%m/%d/%Y');?>
</td>
							<td><?php echo smarty_modifier_wordwrap($_smarty_tpl->tpl_vars['myLeadNote']->value['NoteText'],120,'<br />');?>
</td>
							<?php if ($_smarty_tpl->getVariable('permissions')->value['backlinklms']==1){?>
							<td><?php if ($_smarty_tpl->tpl_vars['myLeadNote']->value['NoteType']==9){?>Yes<?php }else{ ?>No<?php }?></td>
							<?php }?>
						</tr>
						<?php }} ?>
					</tbody>
				</table><!-- /lead notes table -->
        
			</div><!-- /innernotelist -->
		</div><!-- /leadnotelist -->
    
    <!-- Save Button -->
    <div class="row">
      <div class="col-md-12">
        <div class="form-group save_btn">
          <button form='EditLead' class="<?php echo $_smarty_tpl->getVariable('ButtonSaveClasses')->value;?>
" type="submit" name="save" value="Save">
            <i class="fa fa-floppy-o"></i> UPDATE/SAVE Lead Notes
          </button>
        </div>
      </div>
    </div>
	</div><!-- /col - content-box-content -->

</div><!-- /lead notes list -->