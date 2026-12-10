<?php /* Smarty version Smarty3-RC3, created on 2019-05-01 14:22:34
         compiled from "/var/www/html/cdp/views/templates//core/back/viewfeedlist.tpl" */ ?>
<?php /*%%SmartyHeaderCode:9490401855cca000a33b876-04737191%%*/if(!defined('SMARTY_DIR')) exit('no direct access allowed');
$_smarty_tpl->decodeProperties(array (
  'file_dependency' => 
  array (
    '71cd8aaa23c8baf9fb5e62d81d21f1e7e0337e85' => 
    array (
      0 => '/var/www/html/cdp/views/templates//core/back/viewfeedlist.tpl',
      1 => 1554925899,
    ),
  ),
  'nocache_hash' => '9490401855cca000a33b876-04737191',
  'function' => 
  array (
  ),
  'has_nocache_code' => false,
)); /*/%%SmartyHeaderCode%%*/?>
<table id='sorttable' cellspacing='1' class='table table-striped table-hover table-sm tablesorter'>
  <thead class='thead-default'>
    <tr class='fntsz14'>
      <th>Edit Section</th>
      <th>Section Title</th>
      <th>Section Page</th>
      <th>Section ID</th>
      <th>Status</th>
    </tr>
  </thead>
	<tbody class="view_list">
		<?php  $_smarty_tpl->tpl_vars['myFeed'] = new Smarty_Variable;
 $_from = $_smarty_tpl->getVariable('feedList')->value; if (!is_array($_from) && !is_object($_from)) { settype($_from, 'array');}
if (count($_from) > 0){
    foreach ($_from as $_smarty_tpl->tpl_vars['myFeed']->key => $_smarty_tpl->tpl_vars['myFeed']->value){
?>
		<tr>
			<td>
				<form id='ViewFeed<?php echo $_smarty_tpl->tpl_vars['myFeed']->value['FeedID'];?>
' name='ViewFeed<?php echo $_smarty_tpl->tpl_vars['myFeed']->value['FeedID'];?>
' >
					<input type='hidden' id='Action' name='Action' value='view' />
					<input type='hidden' name='FeedID' value='<?php echo $_smarty_tpl->tpl_vars['myFeed']->value['FeedID'];?>
' />
					<a onclick='return doHelper("ViewFeed<?php echo $_smarty_tpl->tpl_vars['myFeed']->value['FeedID'];?>
","Feed","outer_content",1,"",0);' href='#'><i class="fa fa-pencil-square-o"></i> Edit</a>
				</form>
			</td>
			<td class='fntsz13 fntwgt6'><?php echo $_smarty_tpl->tpl_vars['myFeed']->value['FeedName'];?>
</td>
			<td><a href='/Feed/<?php echo $_smarty_tpl->tpl_vars['myFeed']->value['DomainKey'];?>
/' title="View <?php echo $_smarty_tpl->tpl_vars['myFeed']->value['FeedName'];?>
 Page (front-end)" target='_blank'>Webpage <i class="fa fa-external-link"></i></a></td>
			<td><?php echo $_smarty_tpl->tpl_vars['myFeed']->value['FeedID'];?>
</td>
			<td><?php echo $_smarty_tpl->tpl_vars['myFeed']->value['FeedStatus'];?>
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
<div id='addfeed'></div>