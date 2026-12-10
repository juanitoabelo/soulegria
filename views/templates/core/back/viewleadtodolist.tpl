<!--=== TO DO LIST ===-->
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
          Add a new to-do item for {$leadDetails.FirstName} {$leadDetails.LastName}
        </label>
        
        <form id='AddToDo' name='AddToDo'>
          <input form='AddToDo' type='hidden' id='Action' name='Action' value='addtolead' />
          <input form='AddToDo' type='hidden' name='LeadID' value='{$leadID}' />
          
          <div class="row">
            <div class="col-md-12 to_do_wrap">
              <!-- ToDoText -->
              <input form='AddToDo' type='text' class='text-input form-control form-inline' name='ToDoText' placeholder='Follow up with {$leadDetails.FirstName} by phone; then by email if unavailable.' />
              
              <div class="col-xs-12 col-sm-4 col-md-4 col-lg-4">
                <!-- ReminderDate -->
                <label form="AddToDo" for="ReminderDate">Reminder Date</label>
                <input form='AddToDo' type='date' class='text-input form-control form-inline' id='ReminderDate' name='ReminderDate' />
              </div><!-- /col 4 -->
              
              <div class="col-xs-12 col-sm-4 col-md-4 col-lg-4">
                {if $permissions.alltodo == 1}
                <!-- coUserList -->
                <label form="AddToDo" for="UserID">User</label>
                <select form='AddToDo' class='form-control form-inline' name="UserID">
                  {foreach from=$coUserList item=myUser}
                    <option value='{$myUser.UserID}' {if $myUser.UserID == $userID}SELECTED{/if}>
                    {$myUser.FirstName} {$myUser.LastName}
                    </option>
                  {/foreach}
                </select>
                {else}
                <input form='AddToDo' type='hidden' name='UserID' value='{$userID}' />
                {/if}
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
						{foreach from=$toDoList item=myToDo}
						<tr {if $myToDo.ReminderDate|date_format:'%m%d' lte $smarty.now|date_format:'%m%d'}class='clr-danger'{else}{/if}>
              
              <!-- Text -->
							<td>{$myToDo.ToDoText|wordwrap:80:'<br />'}</td>
              
              <!-- Created -->
							<td>{$myToDo.CreatedDate|date_format:'%m/%d/%y %l:%M%p'}</td>
              
              <!-- Deadline -->
							<td>{$myToDo.ReminderDate|date_format:'%m/%d/%y'}</td>
              
              <!-- Done -->
							<td>
								<form id='ToDoDone{$myToDo.ToDoID}' name='ToDoDone{$myToDo.ToDoID}'>
									<input form='ToDoDone{$myToDo.ToDoID}' type='hidden' id='Action' name='Action' value='leaddone' />
									<input form='ToDoDone{$myToDo.ToDoID}' type='hidden' name='ToDoID' value='{$myToDo.ToDoID}' />
									<input form='ToDoDone{$myToDo.ToDoID}' type='hidden' name='UserID' value='{$userID}' />
									<input form='ToDoDone{$myToDo.ToDoID}' type='hidden' name='LeadID' value='{$leadID}' />
									<a href='#' onclick='return doLeadHelper("ToDoDone{$myToDo.ToDoID}","ToDo","ToDoList",1,"InnerNoteToDoList",0);'>
                    <i class="fa fa-square-o box"></i>
                    <i class="fa fa-check-square-o check" data-title="Mark as complete"></i>
                  </a>
								</form>
							</td>
						</tr>
						{/foreach}
					</tbody>
				</table><!-- /table -->
			</div><!-- /innernotetodolist -->
		</div><!-- /todolist -->
              
              
    <!-- Save Button -->
    <div class="row">
      <div class="col-md-12">
        <div class="form-group save_btn">
          <button form='EditLead' class="{$ButtonSaveClasses}" type="submit" name="save" value="Save">
            <i class="fa fa-floppy-o"></i> UPDATE/SAVE To Do's
          </button>
        </div>
      </div>
    </div>
	</div><!-- /col - to do list -->
</div><!-- /to do list -->