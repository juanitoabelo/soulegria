<?php /* Smarty version Smarty3-RC3, created on 2023-11-21 17:46:24
         compiled from "/var/www/html/soulegria/views/templates//core/back/viewpagelist.tpl" */ ?>
<?php /*%%SmartyHeaderCode:172323848655d4f60d4e972-11166798%%*/if(!defined('SMARTY_DIR')) exit('no direct access allowed');
$_smarty_tpl->decodeProperties(array (
  'file_dependency' => 
  array (
    'e3f16dfff228363527115cfbc869524b17de81c4' => 
    array (
      0 => '/var/www/html/soulegria/views/templates//core/back/viewpagelist.tpl',
      1 => 1696912389,
    ),
  ),
  'nocache_hash' => '172323848655d4f60d4e972-11166798',
  'function' => 
  array (
  ),
  'has_nocache_code' => false,
)); /*/%%SmartyHeaderCode%%*/?>
<?php if (!is_callable('smarty_modifier_date_format')) include '/var/www/html/soulegria/views/libs/plugins/modifier.date_format.php';
?><table id='sorttable' cellspacing='1' class='table table-striped table-hover table-sm tablesorter'>
	<thead class='thead-default'>
		<tr class='fntsz14'>
      <th>Edit Page</th>
			<th>Page Title</th>
			<th>View Page</th>
			<th>Published</th>
			<th>Author</th>
			<th>Image?</th>
			<th>ID#</th>
		</tr>
	</thead>
	<tbody class="view_list">
		<?php  $_smarty_tpl->tpl_vars['myPage'] = new Smarty_Variable;
 $_from = $_smarty_tpl->getVariable('pageList')->value; if (!is_array($_from) && !is_object($_from)) { settype($_from, 'array');}
if (count($_from) > 0){
    foreach ($_from as $_smarty_tpl->tpl_vars['myPage']->key => $_smarty_tpl->tpl_vars['myPage']->value){
?>
		<tr>
      <!-- edit -->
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
      <!-- title -->
			<td class='fntsz13 fntwgt6'>
        <?php if ($_smarty_tpl->tpl_vars['myPage']->value['PageID']==8){?>Home | <?php }?><?php echo $_smarty_tpl->tpl_vars['myPage']->value['PageTitle'];?>

      </td>
      <!-- view page -->
      <td>
				<a href='<?php if ($_smarty_tpl->tpl_vars['myPage']->value['PageID']==8){?>/<?php }else{ ?>/f/<?php echo $_smarty_tpl->tpl_vars['myPage']->value['DomainKey'];?>
/<?php }?>' title="View <?php echo $_smarty_tpl->tpl_vars['myPage']->value['PageTitle'];?>
 (front-end)" target='_blank'>View page <i class="fa fa-external-link"></i></a>
			</td>
      <!-- published -->
			<td><?php echo smarty_modifier_date_format($_smarty_tpl->tpl_vars['myPage']->value['CreatedDate'],'%b %e, %Y');?>
</td>
      <!-- author -->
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
      <!-- image -->
			<td>
        <?php if ($_smarty_tpl->tpl_vars['myPage']->value['HeadImage']!=''){?>
        <a href="<?php echo $_smarty_tpl->tpl_vars['myPage']->value['HeadImage'];?>
" title="View Featured Image" target="_blank">
        <img class="article_img" src="<?php echo $_smarty_tpl->tpl_vars['myPage']->value['HeadImage'];?>
" title="Has a Featured Image!" /></a>
        <?php }else{ ?>
        <a href="#" onclick='return doHelper("ViewPage<?php echo $_smarty_tpl->tpl_vars['myPage']->value['PageID'];?>
","Page","outer_content",1,"",0);' title="Create Featured Image">
        <span class="no_article_img">has no<br />image</span></a>
        <?php }?>
      </td>
      <!-- ID# -->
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