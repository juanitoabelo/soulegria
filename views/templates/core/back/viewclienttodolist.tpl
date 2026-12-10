<div class="content-box row" >
        				
    <div class="col-md-12">
		<h3 id='mn-subhd-h3'>To Do</h3>
	</div>

	<div class="content-box-content col-md-12">

		<div style='position:relative;' id='ToDoList'>
			<div id='InnerNoteToDoList'>
			<table id='sorttable' cellspacing='1' class='tablesorter table table-condensed table-striped'>
		        <thead>
		            <tr>
		                <th>Text</th>
		                <th>Deadline</th>
		                <th>Created</th>
		                <th>Done</th>
		            </tr>
		        </thead>
		        <tbody>
		        {foreach from=$toDoList item=myToDo}
		            <tr>
		                <td><div class='break-word'>{$myToDo.ToDoText}</div></td>
		                <td>{$myToDo.CreatedDate}</td>
		                <td>{$myToDo.ReminderDate}</td>
		                <td>
		                	<form id='ToDoDone{$myToDo.ToDoID}' name='ToDoDone{$myToDo.ToDoID}'>
		                		<input type='hidden' id='Action' name='Action' value='clientdone' />
		                    	<input type='hidden' name='ToDoID' value='{$myToDo.ToDoID}' />
		                    	<input type='hidden' name='UserID' value='{$userID}' />
		                    	<input type='hidden' name='ClientID' value='{$clientID}' />
		                    	
		                    	<a href='#' onclick='return doClientHelper("ToDoDone{$myToDo.ToDoID}","ToDo","ToDoList",1,"InnerNoteToDoList",0);'>Mark Done</a>
		                    	<!--<input type='button' class='button' onclick='return doDashHelper("ToDoDone{$myToDo.ToDoID}","ToDo","ToDoList",1,"InnerNoteList",0);' value='Done' />-->
		                	</form>
		                </td>
		            </tr>
		        {/foreach}
		        <tr>
		            <td colspan=4>
		            	<form id='AddToDo' name='AddToDo'>
		                    <input type='hidden' id='Action' name='Action' value='addtoclient' />
		                    <input type='hidden' name='ClientID' value='{$clientID}' />
		                    {if $permissions.alltodo == 1}
		                    <select class='form-control form-inline' style='width:130px !important;' name="UserID">
		                    	{foreach from=$coUserList item=myUser}
		                    	<option value='{$myUser.UserID}' {if $myUser.UserID == $userID}SELECTED{/if}>{$myUser.FirstName} {$myUser.LastName}</option>
		                    	{/foreach}
		                    </select>
		                    {else}
		                    <input type='hidden' name='UserID' value='{$userID}' />
		                    {/if}
		                    <input type='text' class='text-input form-control form-inline' style='width:330px !important;' name='ToDoText' />
		                    <input type='text' class='text-input form-control form-inline' style='width:100px !important;' id='ReminderDate' name='ReminderDate' /> 
		                    <input type='button' class='button' onclick='return doClientHelper("AddToDo","ToDo","ToDoList",1,"InnerNoteToDoList",0);' value='Add To Do' />
		                </form>
		            </td>
		        </tr>
		        </tbody>
		    </table>
		    </div>
		</div>
		<div class='clear'></div>
		
	</div>
</div>



