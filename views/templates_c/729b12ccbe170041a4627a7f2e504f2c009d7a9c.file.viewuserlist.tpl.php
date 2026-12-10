<?php /* Smarty version Smarty3-RC3, created on 2019-05-02 15:41:59
         compiled from "/var/www/html/cdp/views/templates//core/back/viewuserlist.tpl" */ ?>
<?php /*%%SmartyHeaderCode:15331100075ccb64272cf163-15205385%%*/if(!defined('SMARTY_DIR')) exit('no direct access allowed');
$_smarty_tpl->decodeProperties(array (
  'file_dependency' => 
  array (
    '729b12ccbe170041a4627a7f2e504f2c009d7a9c' => 
    array (
      0 => '/var/www/html/cdp/views/templates//core/back/viewuserlist.tpl',
      1 => 1554925899,
    ),
  ),
  'nocache_hash' => '15331100075ccb64272cf163-15205385',
  'function' => 
  array (
  ),
  'has_nocache_code' => false,
)); /*/%%SmartyHeaderCode%%*/?>
<table id='sorttable' cellspacing='1' class='table table-striped table-hover table-sm tablesorter'>
  <thead class='thead-default'>
    <tr class='fntsz14'>
      <th>Edit User</th>
      <th>Name</th>
      <th>Email</th>
      <th>User Profile</th>
      <th>User Articles</th>
      <th>Social Media</th>
    </tr>
  </thead>
  <tbody class="view_list">
    <?php  $_smarty_tpl->tpl_vars['myUser'] = new Smarty_Variable;
 $_from = $_smarty_tpl->getVariable('userList')->value; if (!is_array($_from) && !is_object($_from)) { settype($_from, 'array');}
if (count($_from) > 0){
    foreach ($_from as $_smarty_tpl->tpl_vars['myUser']->key => $_smarty_tpl->tpl_vars['myUser']->value){
?>
    <tr>
      <!-- edit user -->
      <td>
        <a href='#' onclick='return doHelper("ViewUser<?php echo $_smarty_tpl->tpl_vars['myUser']->value['UserID'];?>
","User","outer_content",1,"",0);'>
        <img src='<?php if ($_smarty_tpl->tpl_vars['myUser']->value['ImageURL']!=''){?><?php echo $_smarty_tpl->tpl_vars['myUser']->value['ImageURL'];?>
<?php }else{ ?>/rfimg/profile-avatar.png<?php }?>' <?php if ($_smarty_tpl->tpl_vars['myUser']->value['ImageURL']==''){?>style='border:1px solid #bcbcbc'<?php }?> alt='profile image' />
        <span class="edit"><i class="fa fa-pencil-square-o"></i> Edit</span></a>
        <form id='ViewUser<?php echo $_smarty_tpl->tpl_vars['myUser']->value['UserID'];?>
' name='ViewUser<?php echo $_smarty_tpl->tpl_vars['myUser']->value['UserID'];?>
'>
        <input type='hidden' id='Action' name='Action' value='view' />
        <input type='hidden' id='UserID' name='UserID' value='<?php echo $_smarty_tpl->tpl_vars['myUser']->value['UserID'];?>
' />
        </form>
      </td>
      <!-- name -->
      <td><?php echo $_smarty_tpl->tpl_vars['myUser']->value['FirstName'];?>
 <?php echo $_smarty_tpl->tpl_vars['myUser']->value['LastName'];?>
</td>
      <!-- email -->
      <td><?php echo $_smarty_tpl->tpl_vars['myUser']->value['EmailAddress'];?>
</td>
      <!-- webpage -->
      <td><a href='<?php echo $_smarty_tpl->tpl_vars['myUser']->value['AuthorURL'];?>
' title="View <?php echo $_smarty_tpl->tpl_vars['myUser']->value['FirstName'];?>
's Profile (front-end)" target='_blank'>Profile <i class="fa fa-external-link"></i></a></td>
      <!-- articles -->
      <td><a href='<?php echo $_smarty_tpl->tpl_vars['myUser']->value['AuthorURL'];?>
Articles/' title="View <?php echo $_smarty_tpl->tpl_vars['myUser']->value['FirstName'];?>
's Articles (front-end)" target='_blank'>Articles <i class="fa fa-external-link"></i></a></td>
      <!-- social -->
      <td>
        <?php if ($_smarty_tpl->tpl_vars['myUser']->value['FacebookURL']!=''){?><a href='<?php echo $_smarty_tpl->tpl_vars['myUser']->value['FacebookURL'];?>
' target='_blank' class='fa fa-facebook-square'></a><?php }else{ ?><?php }?>
        <?php if ($_smarty_tpl->tpl_vars['myUser']->value['TwitterURL']!=''){?><a href='<?php echo $_smarty_tpl->tpl_vars['myUser']->value['TwitterURL'];?>
' target='_blank' class='fa fa-twitter-square'></a><?php }else{ ?><?php }?>
        <?php if ($_smarty_tpl->tpl_vars['myUser']->value['InstaURL']!=''){?><a href='<?php echo $_smarty_tpl->tpl_vars['myUser']->value['InstaURL'];?>
' target='_blank' class='fa fa-instagram'></a><?php }else{ ?><?php }?>
        <?php if ($_smarty_tpl->tpl_vars['myUser']->value['LinkedURL']!=''){?><a href='<?php echo $_smarty_tpl->tpl_vars['myUser']->value['LinkedURL'];?>
' target='_blank' class='fa fa-linkedin-square'></a><?php }else{ ?><?php }?>
      </td>
          </tr>
    <?php }} ?>
  </tbody>
</table>
<div id='pager' class='pager'>
  <form class='form-inline'>
    <img src='<?php echo $_smarty_tpl->getVariable('THEFULLURL')->value;?>
img/pager/first.png' class='first' />
    <img src='<?php echo $_smarty_tpl->getVariable('THEFULLURL')->value;?>
img/pager/prev.png' class='prev' />
    <input type='text' class='pagedisplay form-control wdt100' />
    <img src='<?php echo $_smarty_tpl->getVariable('THEFULLURL')->value;?>
img/pager/next.png' class='next' />
    <img src='<?php echo $_smarty_tpl->getVariable('THEFULLURL')->value;?>
img/pager/last.png' class='last' />
    <select class='pagesize form-control wdt100'>
      <option selected='selected'  value='10'>10</option>
      <option value='20'>20</option>
      <option value='30'>30</option>
      <option  value='40'>40</option>
    </select>
  </form>
</div>