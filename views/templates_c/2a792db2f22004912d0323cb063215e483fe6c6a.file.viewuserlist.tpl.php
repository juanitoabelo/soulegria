<?php /* Smarty version Smarty3-RC3, created on 2019-12-23 15:57:48
         compiled from "/var/www/html/canopy/views/templates//core/back/viewuserlist.tpl" */ ?>
<?php /*%%SmartyHeaderCode:20918526635e01466c84d881-07280101%%*/if(!defined('SMARTY_DIR')) exit('no direct access allowed');
$_smarty_tpl->decodeProperties(array (
  'file_dependency' => 
  array (
    '2a792db2f22004912d0323cb063215e483fe6c6a' => 
    array (
      0 => '/var/www/html/canopy/views/templates//core/back/viewuserlist.tpl',
      1 => 1577141847,
    ),
  ),
  'nocache_hash' => '20918526635e01466c84d881-07280101',
  'function' => 
  array (
  ),
  'has_nocache_code' => false,
)); /*/%%SmartyHeaderCode%%*/?>
<?php ob_start();?><?php echo ($_smarty_tpl->getVariable('userID')->value==1)||$_smarty_tpl->getVariable('userID')->value==2||$_smarty_tpl->getVariable('userID')->value==5||$_smarty_tpl->getVariable('userID')->value==9||$_smarty_tpl->getVariable('userID')->value==49;?>
<?php $_tmp1=ob_get_clean();?><?php $_smarty_tpl->tpl_vars["devUserLoggedin"] = new Smarty_variable($_tmp1, null, null);?>
<?php ob_start();?><?php echo ($_smarty_tpl->getVariable('userID')->value!=1)||$_smarty_tpl->getVariable('userID')->value!=2||$_smarty_tpl->getVariable('userID')->value!=5||$_smarty_tpl->getVariable('userID')->value!=9||$_smarty_tpl->getVariable('userID')->value!=49;?>
<?php $_tmp2=ob_get_clean();?><?php $_smarty_tpl->tpl_vars["notDevUserLoggedin"] = new Smarty_variable($_tmp2, null, null);?>
<table id='sorttable' cellspacing='1' class='table table-striped table-hover table-sm tablesorter'><thead class='thead-default'><tr class='fntsz14'><th>Edit User</th><th>User Name</th>				<th>User Page</th><th>User Articles</th><th>Social Media</th><th>Staff Page?</th><th>ID#</th></tr></thead><style type="text/css">.table>tbody.view_list>tr.darker>td{background-color:#e7e8e9}</style><tbody class="view_list"><?php  $_smarty_tpl->tpl_vars['myUser'] = new Smarty_Variable;
 $_from = $_smarty_tpl->getVariable('userList')->value; if (!is_array($_from) && !is_object($_from)) { settype($_from, 'array');}
if (count($_from) > 0){
    foreach ($_from as $_smarty_tpl->tpl_vars['myUser']->key => $_smarty_tpl->tpl_vars['myUser']->value){
?><tr<?php ob_start();?><?php echo $_smarty_tpl->tpl_vars['myUser']->value['UserID'];?>
<?php $_tmp3=ob_get_clean();?><?php if ($_smarty_tpl->getVariable('userID')->value==$_tmp3){?> class="darker"<?php }?>><!-- edit user --><td><a href='#' onclick='return doHelper("ViewUser<?php echo $_smarty_tpl->tpl_vars['myUser']->value['UserID'];?>
","User","outer_content",1,"",0);'><img src='<?php if ($_smarty_tpl->tpl_vars['myUser']->value['ImageURL']!=''){?><?php echo $_smarty_tpl->tpl_vars['myUser']->value['ImageURL'];?>
<?php }else{ ?>/rfimg/profile-avatar.png<?php }?>' <?php if ($_smarty_tpl->tpl_vars['myUser']->value['ImageURL']==''){?>style='border:1px solid #bcbcbc'<?php }?> alt='profile image' /><span class="edit"><i class="fa fa-pencil-square-o"></i> Edit</span></a><form id='ViewUser<?php echo $_smarty_tpl->tpl_vars['myUser']->value['UserID'];?>
' name='ViewUser<?php echo $_smarty_tpl->tpl_vars['myUser']->value['UserID'];?>
'><input type='hidden' id='Action' name='Action' value='view' /><input type='hidden' id='UserID' name='UserID' value='<?php echo $_smarty_tpl->tpl_vars['myUser']->value['UserID'];?>
' /></form></td><!-- name --><td<?php ob_start();?><?php echo $_smarty_tpl->tpl_vars['myUser']->value['UserID'];?>
<?php $_tmp4=ob_get_clean();?><?php if ($_smarty_tpl->getVariable('userID')->value==$_tmp4){?> class="fntwgt5"<?php }?>><?php echo $_smarty_tpl->tpl_vars['myUser']->value['FirstName'];?>
 <?php echo $_smarty_tpl->tpl_vars['myUser']->value['LastName'];?>
</td>				<!-- user page --><td><a href='<?php echo $_smarty_tpl->tpl_vars['myUser']->value['AuthorURL'];?>
' title="View <?php echo $_smarty_tpl->tpl_vars['myUser']->value['FirstName'];?>
's Profile (front-end)" target='_blank'>Profile <i class="fa fa-external-link"></i></a></td><!-- user articles --><td><a href='<?php echo $_smarty_tpl->tpl_vars['myUser']->value['AuthorURL'];?>
Articles/' title="View <?php echo $_smarty_tpl->tpl_vars['myUser']->value['FirstName'];?>
's Articles (front-end)" target='_blank'>Articles <i class="fa fa-external-link"></i></a></td><!-- social media --><td><?php if ($_smarty_tpl->tpl_vars['myUser']->value['FacebookURL']!=''){?><a href='<?php echo $_smarty_tpl->tpl_vars['myUser']->value['FacebookURL'];?>
' target='_blank' class='fa fa-facebook-square'></a><?php }else{ ?><?php }?><?php if ($_smarty_tpl->tpl_vars['myUser']->value['TwitterURL']!=''){?><a href='<?php echo $_smarty_tpl->tpl_vars['myUser']->value['TwitterURL'];?>
' target='_blank' class='fa fa-twitter-square'></a><?php }else{ ?><?php }?><?php if ($_smarty_tpl->tpl_vars['myUser']->value['InstaURL']!=''){?><a href='<?php echo $_smarty_tpl->tpl_vars['myUser']->value['InstaURL'];?>
' target='_blank' class='fa fa-instagram'></a><?php }else{ ?><?php }?><?php if ($_smarty_tpl->tpl_vars['myUser']->value['LinkedURL']!=''){?><a href='<?php echo $_smarty_tpl->tpl_vars['myUser']->value['LinkedURL'];?>
' target='_blank' class='fa fa-linkedin-square'></a><?php }else{ ?><?php }?></td><!-- Staff Page? --><td><?php if ($_smarty_tpl->tpl_vars['myUser']->value['StaffPage']==1){?><span class="clr-success">Yes</span><?php }else{ ?>No<?php }?></td><!-- ID# --><td><?php echo $_smarty_tpl->tpl_vars['myUser']->value['UserID'];?>
</td></tr><?php }} ?></tbody></table><div id='pager' class='pager'><form class='form-inline'><img src='<?php echo $_smarty_tpl->getVariable('THEFULLURL')->value;?>
img/pager/first.png' class='first' /><img src='<?php echo $_smarty_tpl->getVariable('THEFULLURL')->value;?>
img/pager/prev.png' class='prev' /><input type='text' class='pagedisplay form-control wdt100' /><img src='<?php echo $_smarty_tpl->getVariable('THEFULLURL')->value;?>
img/pager/next.png' class='next' /><img src='<?php echo $_smarty_tpl->getVariable('THEFULLURL')->value;?>
img/pager/last.png' class='last' /><select class='pagesize form-control wdt100'><option selected='selected'  value='10'>10</option><option value='20'>20</option><option value='30'>30</option><option  value='40'>40</option></select></form></div>