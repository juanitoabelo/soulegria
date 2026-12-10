<?php /* Smarty version Smarty3-RC3, created on 2024-05-13 11:01:20
         compiled from "/var/www/html/soulegria/views/templates//core/back/viewsearchtopicgrouplist.tpl" */ ?>
<?php /*%%SmartyHeaderCode:211526514666424760d921f0-32702800%%*/if(!defined('SMARTY_DIR')) exit('no direct access allowed');
$_smarty_tpl->decodeProperties(array (
  'file_dependency' => 
  array (
    '7441687a45295ee573898150a1eadb51a589f5f7' => 
    array (
      0 => '/var/www/html/soulegria/views/templates//core/back/viewsearchtopicgrouplist.tpl',
      1 => 1696912454,
    ),
  ),
  'nocache_hash' => '211526514666424760d921f0-32702800',
  'function' => 
  array (
  ),
  'has_nocache_code' => false,
)); /*/%%SmartyHeaderCode%%*/?>
<table id='sorttable' cellspacing='1' class='table table-striped table-hover table-sm tablesorter'>
  <thead class='thead-default'>
    <tr class='fntsz14'>
			<th>Edit Topic</th>
			<th>Topic Title</th>
			<th>View Page</th>
			<th>Author</th>
			<th>Image?</th>
			<th>ID#</th>
    </tr>
  </thead>
	<tbody class="view_list">
		<?php  $_smarty_tpl->tpl_vars['myGroup'] = new Smarty_Variable;
 $_from = $_smarty_tpl->getVariable('groupList')->value; if (!is_array($_from) && !is_object($_from)) { settype($_from, 'array');}
if (count($_from) > 0){
    foreach ($_from as $_smarty_tpl->tpl_vars['myGroup']->key => $_smarty_tpl->tpl_vars['myGroup']->value){
?>
		<tr>
      <!-- edit -->
			<td>
				<a href='#' onclick='return doHelper("ViewGroup<?php echo $_smarty_tpl->tpl_vars['myGroup']->value['TopicGroupID'];?>
","SearchListing","outer_content",1,"",0);'><i class="fa fa-pencil-square-o"></i> Edit</a>
				<form id='ViewGroup<?php echo $_smarty_tpl->tpl_vars['myGroup']->value['TopicGroupID'];?>
' name='ViewGroup<?php echo $_smarty_tpl->tpl_vars['myGroup']->value['TopicGroupID'];?>
'>
					<input type='hidden' id='Action' name='Action' value='viewtopicgroup' />
					<input type='hidden' id='TopicGroupID' name='TopicGroupID' value='<?php echo $_smarty_tpl->tpl_vars['myGroup']->value['TopicGroupID'];?>
' />
				</form>
			</td>
      <!-- title -->
			<td class='fntsz13 fntwgt6'>
        <?php echo $_smarty_tpl->tpl_vars['myGroup']->value['GroupName'];?>

      </td>
      <!-- view page -->
			<td>
        <a href="/SearchTopicGroup/<?php echo $_smarty_tpl->tpl_vars['myGroup']->value['DomainKey'];?>
/" title="View <?php echo $_smarty_tpl->tpl_vars['myGroup']->value['GroupName'];?>
 Page (front-end)" target="_blank">View page <i class="fa fa-external-link"></i></a>
      </td>
      <!-- author -->
			<td>
				<?php  $_smarty_tpl->tpl_vars['myUser'] = new Smarty_Variable;
 $_from = $_smarty_tpl->getVariable('userList')->value; if (!is_array($_from) && !is_object($_from)) { settype($_from, 'array');}
if (count($_from) > 0){
    foreach ($_from as $_smarty_tpl->tpl_vars['myUser']->key => $_smarty_tpl->tpl_vars['myUser']->value){
?>
				<?php if ($_smarty_tpl->tpl_vars['myUser']->value['UserID']==$_smarty_tpl->tpl_vars['myGroup']->value['UserID']){?>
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
        <?php if ($_smarty_tpl->tpl_vars['myGroup']->value['FeedImage']!=''){?>
        <a href="<?php echo $_smarty_tpl->tpl_vars['myGroup']->value['FeedImage'];?>
" title="View Featured Image" target="_blank">
        <img class="article_img" src="<?php echo $_smarty_tpl->tpl_vars['myGroup']->value['FeedImage'];?>
" title="Has a Featured Image!" /></a>
        <?php }else{ ?>
        <a href="#" onclick='return doHelper("ViewGroup<?php echo $_smarty_tpl->tpl_vars['myGroup']->value['TopicGroupID'];?>
","SearchListing","outer_content",1,"",0);' title="Create Featured Image">
        <span class="no_article_img">has no<br />image</span></a>
        <?php }?>
      </td>
      <!-- ID# -->
			<td><?php echo $_smarty_tpl->tpl_vars['myGroup']->value['TopicGroupID'];?>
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