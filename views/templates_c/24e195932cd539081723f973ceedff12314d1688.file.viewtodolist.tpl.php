<?php /* Smarty version Smarty3-RC3, created on 2018-03-27 16:33:59
         compiled from "/var/www/html/canopy/views/templates//core/back/viewtodolist.tpl" */ ?>
<?php /*%%SmartyHeaderCode:2456563355abac6d7b14126-28739018%%*/if(!defined('SMARTY_DIR')) exit('no direct access allowed');
$_smarty_tpl->decodeProperties(array (
  'file_dependency' => 
  array (
    '24e195932cd539081723f973ceedff12314d1688' => 
    array (
      0 => '/var/www/html/canopy/views/templates//core/back/viewtodolist.tpl',
      1 => 1522190034,
    ),
  ),
  'nocache_hash' => '2456563355abac6d7b14126-28739018',
  'function' => 
  array (
  ),
  'has_nocache_code' => false,
)); /*/%%SmartyHeaderCode%%*/?>
<?php if (!is_callable('smarty_modifier_wordwrap')) include '/var/www/html/canopy/views/libs/plugins/modifier.wordwrap.php';
if (!is_callable('smarty_modifier_date_format')) include '/var/www/html/canopy/views/libs/plugins/modifier.date_format.php';
?>
<style type="text/css">
[class*="datepicker"]{display:none!important}
</style>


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
          <input type='hidden' id='Disposition-View' name='Disposition' value='<?php echo $_smarty_tpl->getVariable('disposition')->value;?>
' />
          <input type='hidden' name='UserID' value='<?php echo $_smarty_tpl->getVariable('toDoUserID')->value;?>
' />
        </form>
        
        <div class='disposition_buttons'>
          <button class='btn btn-outline-primary <?php if ($_smarty_tpl->getVariable('disposition')->value==0){?>active<?php }?>' id='SelD0' onclick='return selDisp("0");' href='#'>All</button>
          <button class='btn btn-outline-primary <?php if ($_smarty_tpl->getVariable('disposition')->value==1){?>active<?php }?>' id='SelD1' onclick='return selDisp("1");' href='#'>High Priority</button>
          <button class='btn btn-outline-primary <?php if ($_smarty_tpl->getVariable('disposition')->value==3){?>active<?php }?>' id='SelD3' onclick='return selDisp("3");' href='#'>Low Priority</button>
          <button class='btn btn-outline-primary <?php if ($_smarty_tpl->getVariable('disposition')->value==4){?>active<?php }?>' id='SelD4' onclick='return selDisp("4");' href='#'>Missed Calls</button>
          <button class='btn btn-outline-primary <?php if ($_smarty_tpl->getVariable('disposition')->value==5){?>active<?php }?>' id='SelD5' onclick='return selDisp("5");' href='#'>Form Fills</button>
        </div>
        
        <!-- ViewNoteToDo Form -->
        <?php if ($_smarty_tpl->getVariable('permissions')->value['alltodo']==1){?>
        <form class="form form-inline" id='ViewNoteToDo' name='ViewNoteToDo'>
          <div class="form-group">
            <input type='hidden' id='Action' name='Action' value='search' />
            <input type='hidden' id='Disposition-View' name='Disposition' value='<?php echo $_smarty_tpl->getVariable('disposition')->value;?>
' />
            
            <select id="form-control-6" class="form-control" name="UserID">
              <?php  $_smarty_tpl->tpl_vars['myUser'] = new Smarty_Variable;
 $_from = $_smarty_tpl->getVariable('coUserList')->value; if (!is_array($_from) && !is_object($_from)) { settype($_from, 'array');}
if (count($_from) > 0){
    foreach ($_from as $_smarty_tpl->tpl_vars['myUser']->key => $_smarty_tpl->tpl_vars['myUser']->value){
?>
              <option value='<?php echo $_smarty_tpl->tpl_vars['myUser']->value['UserID'];?>
' <?php if ($_smarty_tpl->tpl_vars['myUser']->value['UserID']==$_smarty_tpl->getVariable('userID')->value){?>SELECTED<?php }?>><?php echo $_smarty_tpl->tpl_vars['myUser']->value['FirstName'];?>
 <?php echo $_smarty_tpl->tpl_vars['myUser']->value['LastName'];?>
</option>
              <?php }} ?>
            </select>
          </div>
          <input type='button' class='btn btn-default' onclick='return doDashHelper("ViewNoteToDo","ToDo","ToDoList",1,"InnerNoteToDoList",1);' value='View To Do List' />
        </form>
        <?php }?><!-- /viewnotetodo form -->
    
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
            <?php  $_smarty_tpl->tpl_vars['myToDo'] = new Smarty_Variable;
 $_from = $_smarty_tpl->getVariable('toDoList')->value; if (!is_array($_from) && !is_object($_from)) { settype($_from, 'array');}
if (count($_from) > 0){
    foreach ($_from as $_smarty_tpl->tpl_vars['myToDo']->key => $_smarty_tpl->tpl_vars['myToDo']->value){
?>
            <tr>
              <td><!-- Text -->
                <div  class='break-word'>
                  <?php if ($_smarty_tpl->tpl_vars['myToDo']->value['LeadID']!=0){?>
                    <a class='<?php if ($_smarty_tpl->tpl_vars['myToDo']->value['IsRead']==0){?>clr-info fntwgt4<?php }else{ ?>clr-default<?php }?>' href='#' onclick='return doLeadHelper("ViewLead<?php echo $_smarty_tpl->tpl_vars['myToDo']->value['LeadID'];?>
","Lead","outer_content",1,"",0);'>
                    <?php echo smarty_modifier_wordwrap($_smarty_tpl->tpl_vars['myToDo']->value['ToDoText'],80,'<br />');?>

                    </a>
                    <form id='ViewLead<?php echo $_smarty_tpl->tpl_vars['myToDo']->value['LeadID'];?>
' name='ViewLead<?php echo $_smarty_tpl->tpl_vars['myToDo']->value['LeadID'];?>
'>
                      <input type='hidden' id='Action' name='Action' value='viewfromtodo' />
                      <input type='hidden' id='LeadID' name='LeadID' value='<?php echo $_smarty_tpl->tpl_vars['myToDo']->value['LeadID'];?>
' />
                      <input type='hidden' id='ToDoID' name='ToDoID' value='<?php echo $_smarty_tpl->tpl_vars['myToDo']->value['ToDoID'];?>
' />
                    </form>
                    <?php }elseif($_smarty_tpl->tpl_vars['myToDo']->value['ClientID']!=0){?>
                    <?php echo smarty_modifier_wordwrap($_smarty_tpl->tpl_vars['myToDo']->value['ToDoText'],80,'<br />');?>

                    <?php }else{ ?>
                    <?php echo smarty_modifier_wordwrap($_smarty_tpl->tpl_vars['myToDo']->value['ToDoText'],80,'<br />');?>

                  <?php }?>
                </div>
              </td>
              
              <td><!-- Disposition -->
                <?php if ($_smarty_tpl->tpl_vars['myToDo']->value['Disposition']==1){?>
                High
                <?php }elseif($_smarty_tpl->tpl_vars['myToDo']->value['Disposition']==2){?>
                HPL
                <?php }elseif($_smarty_tpl->tpl_vars['myToDo']->value['Disposition']==3){?>
                Low
                <?php }elseif($_smarty_tpl->tpl_vars['myToDo']->value['Disposition']==4){?>
                Missed Call
                <?php }elseif($_smarty_tpl->tpl_vars['myToDo']->value['Disposition']==5){?>
                Form Fill
                <?php }else{ ?>
                X
                <?php }?>
              </td>
              
              <!-- Created -->
              <td><?php echo smarty_modifier_date_format($_smarty_tpl->tpl_vars['myToDo']->value['CreatedDate'],"%D %l:%M%p");?>
</td>
              
              <!-- Due -->
              <td <?php if (smarty_modifier_date_format($_smarty_tpl->tpl_vars['myToDo']->value['ReminderDate'],'%m%d')<=smarty_modifier_date_format(time(),'%m%d')){?>class='clr-danger'<?php }else{ ?><?php }?>><?php echo smarty_modifier_date_format($_smarty_tpl->tpl_vars['myToDo']->value['ReminderDate'],"%D");?>
</td>
              
              <!-- Modified -->
              <td><?php echo smarty_modifier_date_format($_smarty_tpl->tpl_vars['myToDo']->value['LastModifiedDate'],"%D");?>
</td>
              
              <td><!-- Done -->
                <form id='ToDoDone<?php echo $_smarty_tpl->tpl_vars['myToDo']->value['ToDoID'];?>
' name='ToDoDone<?php echo $_smarty_tpl->tpl_vars['myToDo']->value['ToDoID'];?>
'>
                  <input type='hidden' id='Action' name='Action' value='done' />
                  <input type='hidden' name='ToDoID' value='<?php echo $_smarty_tpl->tpl_vars['myToDo']->value['ToDoID'];?>
' />
                  <input type='hidden' name='UserID' value='<?php echo $_smarty_tpl->tpl_vars['myToDo']->value['UserID'];?>
' />
                  <input type='hidden' name='Disposition' value='<?php echo $_smarty_tpl->getVariable('disposition')->value;?>
' />
                  <a href='#' onclick='return doDashHelper("ToDoDone<?php echo $_smarty_tpl->tpl_vars['myToDo']->value['ToDoID'];?>
","ToDo","ToDoList",1,"InnerNoteToDoList",0);'>
                  <i class="fa fa-square-o box"></i>
                  <i class="fa fa-check-square-o check" data-popup="Mark as complete"></i>
                  </a>
                </form>
              </td>
            </tr>
            <?php }} ?>
          </tbody>
        </table><!-- /to do list table -->
    
        <!-- Pager -->
        <div id="pager" class="pager">
          <form class="form form-inline">
            <img src="<?php echo $_smarty_tpl->getVariable('THEFULLURL')->value;?>
img/pager/first.png" class="first" />
            <img src="<?php echo $_smarty_tpl->getVariable('THEFULLURL')->value;?>
img/pager/prev.png" class="prev" />
            <input type="text" class="pagedisplay form-control wdt100" />
            <img src="<?php echo $_smarty_tpl->getVariable('THEFULLURL')->value;?>
img/pager/next.png" class="next" />
            <img src="<?php echo $_smarty_tpl->getVariable('THEFULLURL')->value;?>
img/pager/last.png" class="last" />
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
          <input type='hidden' name='Disposition' value='<?php echo $_smarty_tpl->getVariable('disposition')->value;?>
' />
        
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
                <?php if ($_smarty_tpl->getVariable('permissions')->value['alltodo']==1){?>
                <!-- coUserList -->
                <label form="AddNoteToDo" for="UserID">User</label>
                <select form='AddNoteToDo' class='form-control form-inline' name="UserID">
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
                <input form='AddNoteToDo' type='hidden' name='UserID' value='<?php echo $_smarty_tpl->getVariable('userID')->value;?>
' />
                <?php }?>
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