<?php /* Smarty version Smarty3-RC3, created on 2026-10-11 14:08:16
         compiled from "/var/www/html/soulegria/views/templates//core/back/viewleadtodolist.tpl" */ ?>
<?php /*%%SmartyHeaderCode:14761023576acbecb0a8d777-80094044%%*/if(!defined('SMARTY_DIR')) exit('no direct access allowed');
$_smarty_tpl->decodeProperties(array (
  'file_dependency' => 
  array (
    '348e134396fa3994f3ac3932394e1ae5a00beec6' => 
    array (
      0 => '/var/www/html/soulegria/views/templates//core/back/viewleadtodolist.tpl',
      1 => 1696912406,
    ),
  ),
  'nocache_hash' => '14761023576acbecb0a8d777-80094044',
  'function' => 
  array (
  ),
  'has_nocache_code' => false,
)); /*/%%SmartyHeaderCode%%*/?>
<?php if (!is_callable('smarty_modifier_date_format')) include '/var/www/html/soulegria/views/libs/plugins/modifier.date_format.php';
if (!is_callable('smarty_modifier_wordwrap')) include '/var/www/html/soulegria/views/libs/plugins/modifier.wordwrap.php';
?><!--=== TO DO LIST ===-->
<div class="content-box row" id="to_do">
	<div class="col-md-12 col-lg-8">
		<h3 class='mn-subhd-h3'>To Do Items</h3>
	</div>

	<!-- To Do List - Main Column -->
	<div class="content-box-content col-md-12 col-lg-8">
		<div style='position:relative;' id='ToDoList'>
			<div id='InnerNoteToDoList'>

        <!-- AddToDo Form -->
        <label form="AddToDo" for="AddToDo" class="add_new">
          Add a new to-do item for <?php echo $_smarty_tpl->getVariable('leadDetails')->value['FirstName'];?>
 <?php echo $_smarty_tpl->getVariable('leadDetails')->value['LastName'];?>

        </label>
        
        <form id='AddToDo' name='AddToDo'>
          <input form='AddToDo' type='hidden' id='Action' name='Action' value='addtolead' />
          <input form='AddToDo' type='hidden' name='LeadID' value='<?php echo $_smarty_tpl->getVariable('leadID')->value;?>
' />
          
          <div class="row">
            <div class="col-md-12 to_do_wrap">
              <!-- ToDoText -->
              <input form='AddToDo' type='text' class='text-input form-control form-inline' name='ToDoText' placeholder='Follow up with <?php echo $_smarty_tpl->getVariable('leadDetails')->value['FirstName'];?>
 by phone; then by email if unavailable.' />
              
              <div class="col-xs-12 col-sm-4 col-md-4 col-lg-4">
                <!-- ReminderDate -->
                <label form="AddToDo" for="ReminderDate">Reminder Date</label>
                <input form='AddToDo' type='date' class='text-input form-control form-inline' id='ReminderDate' name='ReminderDate' />
              </div><!-- /col 4 -->
              
              <div class="col-xs-12 col-sm-4 col-md-4 col-lg-4">
                <?php if ($_smarty_tpl->getVariable('permissions')->value['alltodo']==1){?>
                <!-- coUserList -->
                <label form="AddToDo" for="UserID">User</label>
                <select form='AddToDo' class='form-control form-inline' name="UserID">
                  <?php  $_smarty_tpl->tpl_vars['myUser'] = new Smarty_Variable;
 $_from = $_smarty_tpl->getVariable('coUserList')->value; if (!is_array($_from) && !is_object($_from)) { settype($_from, 'array');}
if (count($_from) > 0){
    foreach ($_from as $_smarty_tpl->tpl_vars['myUser']->key => $_smarty_tpl->tpl_vars['myUser']->value){
?>
                    <option value='<?php echo $_smarty_tpl->tpl_vars['myUser']->value['UserID'];?>
' <?php if ($_smarty_tpl->tpl_vars['myUser']->value['UserID']==$_smarty_tpl->getVariable('userID')->value){?>SELECTED<?php }?>>
                    <?php echo $_smarty_tpl->tpl_vars['myUser']->value['FirstName'];?>
 <?php echo $_smarty_tpl->tpl_vars['myUser']->value['LastName'];?>

                    </option>
                  <?php }} ?>
                </select>
                <?php }else{ ?>
                <input form='AddToDo' type='hidden' name='UserID' value='<?php echo $_smarty_tpl->getVariable('userID')->value;?>
' />
                <?php }?>
              </div><!-- /col 4 -->
              
              <div class="col-xs-12 col-sm-4 col-md-4 col-lg-4">
                <!-- Add To Do Button -->
                <input form='AddToDo' type='button' class='btn btn-warning' onclick='return doLeadHelper("AddToDo","ToDo","ToDoList",1,"InnerNoteToDoList",0);' value='+ Add To Do' />
              </div><!-- /col 4 -->
              
            </div><!-- /col 8 -->
          </div><!-- /row -->
        </form>

        <h4 class='mn-subhd-h4'>To Do Items List</h4>
        
        <!-- To Do List - Table -->
				<table id='sorttable_two' cellspacing='1' class='table table-striped table-hover table-sm tablesorter'>
					<thead class='thead-default'>
						<tr>
							<th>To Do Item</th>
							<th>Date Created</th>
							<th>Due Date</th>
							<th>Status</th>
						</tr>
					</thead>

					<tbody>
						<?php  $_smarty_tpl->tpl_vars['myToDo'] = new Smarty_Variable;
 $_from = $_smarty_tpl->getVariable('toDoList')->value; if (!is_array($_from) && !is_object($_from)) { settype($_from, 'array');}
if (count($_from) > 0){
    foreach ($_from as $_smarty_tpl->tpl_vars['myToDo']->key => $_smarty_tpl->tpl_vars['myToDo']->value){
?>
						<tr <?php if (smarty_modifier_date_format($_smarty_tpl->tpl_vars['myToDo']->value['ReminderDate'],'%m%d')<=smarty_modifier_date_format(time(),'%m%d')){?>class='clr-danger'<?php }else{ ?><?php }?>>
              
              <!-- Text -->
							<td><?php echo smarty_modifier_wordwrap($_smarty_tpl->tpl_vars['myToDo']->value['ToDoText'],80,'<br />');?>
</td>
              
              <!-- Created -->
							<td><?php echo smarty_modifier_date_format($_smarty_tpl->tpl_vars['myToDo']->value['CreatedDate'],'%m/%d/%y %l:%M%p');?>
</td>
              
              <!-- Deadline -->
							<td><?php echo smarty_modifier_date_format($_smarty_tpl->tpl_vars['myToDo']->value['ReminderDate'],'%m/%d/%y');?>
</td>
              
              <!-- Done -->
							<td>
								<form id='ToDoDone<?php echo $_smarty_tpl->tpl_vars['myToDo']->value['ToDoID'];?>
' name='ToDoDone<?php echo $_smarty_tpl->tpl_vars['myToDo']->value['ToDoID'];?>
'>
									<input form='ToDoDone<?php echo $_smarty_tpl->tpl_vars['myToDo']->value['ToDoID'];?>
' type='hidden' id='Action' name='Action' value='leaddone' />
									<input form='ToDoDone<?php echo $_smarty_tpl->tpl_vars['myToDo']->value['ToDoID'];?>
' type='hidden' name='ToDoID' value='<?php echo $_smarty_tpl->tpl_vars['myToDo']->value['ToDoID'];?>
' />
									<input form='ToDoDone<?php echo $_smarty_tpl->tpl_vars['myToDo']->value['ToDoID'];?>
' type='hidden' name='UserID' value='<?php echo $_smarty_tpl->getVariable('userID')->value;?>
' />
									<input form='ToDoDone<?php echo $_smarty_tpl->tpl_vars['myToDo']->value['ToDoID'];?>
' type='hidden' name='LeadID' value='<?php echo $_smarty_tpl->getVariable('leadID')->value;?>
' />
									<a href='#' onclick='return doLeadHelper("ToDoDone<?php echo $_smarty_tpl->tpl_vars['myToDo']->value['ToDoID'];?>
","ToDo","ToDoList",1,"InnerNoteToDoList",0);'>
                    <i class="fa fa-square-o box"></i>
                    <i class="fa fa-check-square-o check" data-title="Mark as complete"></i>
                  </a>
								</form>
							</td>
						</tr>
						<?php }} ?>
					</tbody>
				</table><!-- /table -->
			</div><!-- /innernotetodolist -->
		</div><!-- /todolist -->
              
              
    <!-- Save Button -->
    <div class="row">
      <div class="col-md-12">
        <div class="form-group save_btn">
          <button form='EditLead' class="<?php echo $_smarty_tpl->getVariable('ButtonSaveClasses')->value;?>
" type="submit" name="save" value="Save">
            <i class="fa fa-floppy-o"></i> UPDATE/SAVE To Do's
          </button>
        </div>
      </div>
    </div>
	</div><!-- /col - to do list -->
</div><!-- /to do list -->