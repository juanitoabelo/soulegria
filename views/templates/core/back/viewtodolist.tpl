{literal}
<style type="text/css">
[class*="datepicker"]{display:none!important}
</style>
{/literal}

<div class="content-box row" id="to_do_dash">
  <div class="col-sm-12">
    <h3 class="mn-subhd-h3">To Do Items
      <!--<i class="faTxt fa-info-circle" data-title="<p class='tipContent'>
        <span>HF</span> = Has Funding<br />
        <span>NF</span> = No Funding<br />
        <span>NFU</span> = Needs Follow Up<br />
        <span>RL</span> = Revisit Later<br />
        <span>TY</span> = Too Young<br />
        <span>TO</span> = Too Old<br />
        <span>MO</span> = Medicaid Only<br />
        <span>IO</span> = Insurance Only<br />
        <span>L</span> = Location
      </p>" data-location="right" data-opacity="1" data-backcolor="#8cd2e7" data-textcolor="#333" data-textalign="left" data-margin="3" data-padding="6" data-width="500" data-shadow="1" data-delay="500" data-trigger="click"></i>-->
    </h3>
  </div>
  
  <div class="content-box-content col-sm-12">
    <div id="ToDoList">
      <div id="InnerNoteToDoList">
      
        <form id='ViewNoteToDoD' name='ViewNoteToDoD'>
          <input type='hidden' id='Action' name='Action' value='search' />
          <input type='hidden' id='Disposition-View' name='Disposition' value='{$disposition}' />
          <input type='hidden' name='UserID' value='{$toDoUserID}' />
        </form>
        
        <div class='disposition_buttons'>
          <button class='btn btn-outline-primary {if $disposition == 0}active{/if}' id='SelD0' onclick='return selDisp("0");' href='#'>All</button>
          <button class='btn btn-outline-primary {if $disposition == 1}active{/if}' id='SelD1' onclick='return selDisp("1");' href='#'>High Priority</button>
          <button class='btn btn-outline-primary {if $disposition == 3}active{/if}' id='SelD3' onclick='return selDisp("3");' href='#'>Low Priority</button>
          <button class='btn btn-outline-primary {if $disposition == 4}active{/if}' id='SelD4' onclick='return selDisp("4");' href='#'>Missed Calls</button>
          <button class='btn btn-outline-primary {if $disposition == 5}active{/if}' id='SelD5' onclick='return selDisp("5");' href='#'>Form Fills</button>
        </div>
        
        <!-- ViewNoteToDo Form -->
        {if $permissions.alltodo == 1}
        <form class="form form-inline" id='ViewNoteToDo' name='ViewNoteToDo'>
          <div class="form-group">
            <input type='hidden' id='Action' name='Action' value='search' />
            <input type='hidden' id='Disposition-View' name='Disposition' value='{$disposition}' />
            
            <select id="form-control-6" class="form-control" name="UserID">
              {foreach from=$coUserList item=myUser}
              <option value='{$myUser.UserID}' {if $myUser.UserID == $userID}SELECTED{/if}>{$myUser.FirstName} {$myUser.LastName}</option>
              {/foreach}
            </select>
          </div>
          <input type='button' class='btn btn-default' onclick='return doDashHelper("ViewNoteToDo","ToDo","ToDoList",1,"InnerNoteToDoList",1);' value='View To Do List' />
        </form>
        {/if}<!-- /viewnotetodo form -->
    
        <h4 class='mn-subhd-h4'>To Do Items List</h4>
        
        <!-- To Do List Table -->
        <table id='sorttable' cellspacing='1' class='table table-striped table-hover table-sm tablesorter'>
          <thead class='thead-default'>
            <tr>
              <th>To Do Item</th>
              <th>Disposition</th>
              <th>Date Created</th>
              <th>Due Date</th>
              <th>Last Mod</th>
              <th>Status</th>
            </tr>
          </thead>
          
          <tbody>
            {foreach from=$toDoList item=myToDo}
            <tr>
              <td><!-- Text -->
                <div  class='break-word'>
                  {if $myToDo.LeadID != 0}
                    <a class='{if $myToDo.IsRead == 0}clr-info fntwgt4{else}clr-default{/if}' href='#' onclick='return doLeadHelper("ViewLead{$myToDo.LeadID}","Lead","outer_content",1,"",0);'>
                    {$myToDo.ToDoText|wordwrap:80:'<br />'}
                    </a>
                    <form id='ViewLead{$myToDo.LeadID}' name='ViewLead{$myToDo.LeadID}'>
                      <input type='hidden' id='Action' name='Action' value='viewfromtodo' />
                      <input type='hidden' id='LeadID' name='LeadID' value='{$myToDo.LeadID}' />
                      <input type='hidden' id='ToDoID' name='ToDoID' value='{$myToDo.ToDoID}' />
                    </form>
                    {elseif $myToDo.ClientID != 0}
                    {$myToDo.ToDoText|wordwrap:80:'<br />'}
                    {else}
                    {$myToDo.ToDoText|wordwrap:80:'<br />'}
                  {/if}
                </div>
              </td>
              
              <td><!-- Disposition -->
                {if $myToDo.Disposition == 1}
                High
                {elseif $myToDo.Disposition == 2}
                HPL
                {elseif $myToDo.Disposition == 3}
                Low
                {elseif $myToDo.Disposition == 4}
                Missed Call
                {elseif $myToDo.Disposition == 5}
                Form Fill
                {else}
                X
                {/if}
              </td>
              
              <!-- Created -->
              <td>{$myToDo.CreatedDate|date_format:"%D %l:%M%p"}</td>
              
              <!-- Due -->
              <td {if $myToDo.ReminderDate|date_format:'%m%d' lte $smarty.now|date_format:'%m%d'}class='clr-danger'{else}{/if}>{$myToDo.ReminderDate|date_format:"%D"}</td>
              
              <!-- Modified -->
              <td>{$myToDo.LastModifiedDate|date_format:"%D"}</td>
              
              <td><!-- Done -->
                <form id='ToDoDone{$myToDo.ToDoID}' name='ToDoDone{$myToDo.ToDoID}'>
                  <input type='hidden' id='Action' name='Action' value='done' />
                  <input type='hidden' name='ToDoID' value='{$myToDo.ToDoID}' />
                  <input type='hidden' name='UserID' value='{$myToDo.UserID}' />
                  <input type='hidden' name='Disposition' value='{$disposition}' />
                  <a href='#' onclick='return doDashHelper("ToDoDone{$myToDo.ToDoID}","ToDo","ToDoList",1,"InnerNoteToDoList",0);'>
                  <i class="fa fa-square-o box"></i>
                  <i class="fa fa-check-square-o check" data-popup="Mark as complete"></i>
                  </a>
                </form>
              </td>
            </tr>
            {/foreach}
          </tbody>
        </table><!-- /to do list table -->
    
        <!-- Pager -->
        <div id="pager" class="pager">
          <form class="form form-inline">
            <img src="{$THEFULLURL}img/pager/first.png" class="first" />
            <img src="{$THEFULLURL}img/pager/prev.png" class="prev" />
            <input type="text" class="pagedisplay form-control wdt100" />
            <img src="{$THEFULLURL}img/pager/next.png" class="next" />
            <img src="{$THEFULLURL}img/pager/last.png" class="last" />
            <select class="pagesize form-control wdt100">
              <option selected="selected"  value="10">10</option>
              <option value="20">20</option>
              <option value="30">30</option>
              <option  value="40">40</option>
            </select>
          </form>
        </div><!-- /pager -->

        <!-- AddToDo Form -->
        <h3 class='mn-subhd-h3'>Add a New To-Do Item</h3>
      
        <form class="" id='AddNoteToDo' name='AddNoteToDo'>
          <input type='hidden' id='Action' name='Action' value='add' />
          <input type='hidden' name='Disposition' value='{$disposition}' />
        
          <div class="row">
            <div class="col-sm-12 to_do_wrap">
              <!-- ToDoText -->
              <input type='text' class='text-input form-control form-inline' name='ToDoText' placeholder='Follow up with Jane by phone; then by email if unavailable.' />
              
              <div class="col-xs-12 col-sm-4">
                <!-- ReminderDate -->
                <label for="ReminderDate">Reminder Date</label>
                <input type='date' class='text-input form-control form-inline' id='ReminderDate' name='ReminderDate' />
              </div><!-- /col 4 -->
              
              <div class="col-xs-12 col-sm-4">
                {if $permissions.alltodo == 1}
                <!-- coUserList -->
                <label form="AddNoteToDo" for="UserID">User</label>
                <select form='AddNoteToDo' class='form-control form-inline' name="UserID">
                  {foreach from=$coUserList item=myUser}
                    <option value='{$myUser.UserID}' {if $myUser.UserID == $userID}SELECTED{/if}>
                    {$myUser.FirstName} {$myUser.LastName}
                    </option>
                  {/foreach}
                </select>
                {else}
                <input form='AddNoteToDo' type='hidden' name='UserID' value='{$userID}' />
                {/if}
              </div><!-- /col 4 -->
              
              <div class="col-xs-12 col-sm-4">
                <!-- Add To Do Button -->
                <input form='AddNoteToDo' type='button' class='btn btn-warning' onclick='return doDashHelper("AddNoteToDo","ToDo","ToDoList",1,"InnerNoteToDoList",1);' value='+ Add To Do' />
              </div><!-- /col 4 -->
              
            </div><!-- /col 8 -->
          </div><!-- /row -->
        </form>
      </div><!-- /innernotetodolist -->
    </div><!-- /todolist -->
  </div><!-- /col - to do list -->
</div><!-- /to do list -->
<div class='clear clearboth'></div>