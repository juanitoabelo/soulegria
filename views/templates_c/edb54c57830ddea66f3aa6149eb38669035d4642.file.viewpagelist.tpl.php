<?php /* Smarty version Smarty3-RC3, created on 2019-04-11 01:03:00
         compiled from "/var/www/html/cdp/views/templates//core/back/viewpagelist.tpl" */ ?>
<?php /*%%SmartyHeaderCode:19852082265caee6a4422199-03064170%%*/if(!defined('SMARTY_DIR')) exit('no direct access allowed');
$_smarty_tpl->decodeProperties(array (
  'file_dependency' => 
  array (
    'edb54c57830ddea66f3aa6149eb38669035d4642' => 
    array (
      0 => '/var/www/html/cdp/views/templates//core/back/viewpagelist.tpl',
      1 => 1554925899,
    ),
  ),
  'nocache_hash' => '19852082265caee6a4422199-03064170',
  'function' => 
  array (
  ),
  'has_nocache_code' => false,
)); /*/%%SmartyHeaderCode%%*/?>
<?php if (!is_callable('smarty_modifier_truncate')) include '/var/www/html/cdp/views/libs/plugins/modifier.truncate.php';
if (!is_callable('smarty_modifier_date_format')) include '/var/www/html/cdp/views/libs/plugins/modifier.date_format.php';
?><table id='sorttable' cellspacing='1' class='table table-striped table-hover table-sm tablesorter'>
	<thead class='thead-default'>
		<tr class='fntsz14'>
      <th>Edit Page</th>
			<th>Page Title</th>
			<th>Date</th>
			<th>Author</th>
			<th>Page ID#</th>
		</tr>
	</thead>
	<tbody class="view_list">
		<?php  $_smarty_tpl->tpl_vars['myPage'] = new Smarty_Variable;
 $_from = $_smarty_tpl->getVariable('pageList')->value; if (!is_array($_from) && !is_object($_from)) { settype($_from, 'array');}
if (count($_from) > 0){
    foreach ($_from as $_smarty_tpl->tpl_vars['myPage']->key => $_smarty_tpl->tpl_vars['myPage']->value){
?>
		<tr>
    
			<td>
				<form id='ViewPage<?php echo $_smarty_tpl->tpl_vars['myPage']->value['PageID'];?>
' name='ViewPage<?php echo $_smarty_tpl->tpl_vars['myPage']->value['PageID'];?>
'>
					<input type='hidden' id='Action' name='Action' value='view' />
					<input type='hidden' name='PageID' value='<?php echo $_smarty_tpl->tpl_vars['myPage']->value['PageID'];?>
' />
					<a onclick='return doHelper("ViewPage<?php echo $_smarty_tpl->tpl_vars['myPage']->value['PageID'];?>
","Page","outer_content",1,"",0);' href='#'><i class="fa fa-pencil-square-o"></i> Edit</a>
				</form>
			</td>
      
			<td class='fntsz13 fntwgt6'>
        <a href="/f/<?php echo $_smarty_tpl->tpl_vars['myPage']->value['DomainKey'];?>
/" title="View <?php echo smarty_modifier_truncate($_smarty_tpl->tpl_vars['myPage']->value['PageTitle'],50);?>
 Page (front-end)" target="_blank"><?php echo $_smarty_tpl->tpl_vars['myPage']->value['PageTitle'];?>
</a>
      </td>
      
			<td><?php echo smarty_modifier_date_format($_smarty_tpl->tpl_vars['myPage']->value['CreatedDate'],'%b %e, %Y');?>
</td>
      
			<td>
				<?php  $_smarty_tpl->tpl_vars['myUser'] = new Smarty_Variable;
 $_from = $_smarty_tpl->getVariable('userList')->value; if (!is_array($_from) && !is_object($_from)) { settype($_from, 'array');}
if (count($_from) > 0){
    foreach ($_from as $_smarty_tpl->tpl_vars['myUser']->key => $_smarty_tpl->tpl_vars['myUser']->value){
?>
				<?php if ($_smarty_tpl->tpl_vars['myUser']->value['UserID']==$_smarty_tpl->tpl_vars['myPage']->value['CreatedBy']){?>
				<a href='<?php echo $_smarty_tpl->tpl_vars['myUser']->value['AuthorURL'];?>
' title="View <?php echo $_smarty_tpl->tpl_vars['myUser']->value['FirstName'];?>
's Author Profile (front-end)" target='_blank'><?php echo $_smarty_tpl->tpl_vars['myUser']->value['FirstName'];?>
 <?php echo $_smarty_tpl->tpl_vars['myUser']->value['LastName'];?>
</a>
				<?php }?>
				<?php }} ?>
			</td>
      
			<td><?php echo $_smarty_tpl->tpl_vars['myPage']->value['PageID'];?>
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
<div id='addpage'></div>