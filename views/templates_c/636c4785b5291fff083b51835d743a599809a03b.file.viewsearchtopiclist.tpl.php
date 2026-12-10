<?php /* Smarty version Smarty3-RC3, created on 2024-03-15 23:38:00
         compiled from "/var/www/html/soulegria/views/templates//core/back/viewsearchtopiclist.tpl" */ ?>
<?php /*%%SmartyHeaderCode:126682177065f53038f3ef04-97564577%%*/if(!defined('SMARTY_DIR')) exit('no direct access allowed');
$_smarty_tpl->decodeProperties(array (
  'file_dependency' => 
  array (
    '636c4785b5291fff083b51835d743a599809a03b' => 
    array (
      0 => '/var/www/html/soulegria/views/templates//core/back/viewsearchtopiclist.tpl',
      1 => 1696912420,
    ),
  ),
  'nocache_hash' => '126682177065f53038f3ef04-97564577',
  'function' => 
  array (
  ),
  'has_nocache_code' => false,
)); /*/%%SmartyHeaderCode%%*/?>
<?php if (!is_callable('smarty_modifier_truncate')) include '/var/www/html/soulegria/views/libs/plugins/modifier.truncate.php';
if (!is_callable('smarty_modifier_replace')) include '/var/www/html/soulegria/views/libs/plugins/modifier.replace.php';
?><table id='sorttable' cellspacing='1' class='table table-striped table-hover table-sm tablesorter'>
  <thead class='thead-default'>
    <tr class='fntsz14'>
			<th>Edit Page</th>
			<th>SubTopic Title</th>
			<th>View Page</th>
			<th>Author</th>
			<th>Image?</th>
			<th>ID#</th>
    </tr>
  </thead>
	
	<tbody class="view_list">
		<?php  $_smarty_tpl->tpl_vars['myTopic'] = new Smarty_Variable;
 $_from = $_smarty_tpl->getVariable('topicList')->value; if (!is_array($_from) && !is_object($_from)) { settype($_from, 'array');}
if (count($_from) > 0){
    foreach ($_from as $_smarty_tpl->tpl_vars['myTopic']->key => $_smarty_tpl->tpl_vars['myTopic']->value){
?>
		<tr>
      <!-- edit -->
			<td>
				<a href='#' onclick='return doHelper("ViewTopic<?php echo $_smarty_tpl->tpl_vars['myTopic']->value['SearchTopicID'];?>
","SearchListing","outer_content",1,"",0);'><i class="fa fa-pencil-square-o"></i> Edit</a>
				<form id='ViewTopic<?php echo $_smarty_tpl->tpl_vars['myTopic']->value['SearchTopicID'];?>
' name='ViewTopic<?php echo $_smarty_tpl->tpl_vars['myTopic']->value['SearchTopicID'];?>
'>
					<input type='hidden' id='Action' name='Action' value='viewtopic' />
					<input type='hidden' id='SearchTopicID' name='SearchTopicID' value='<?php echo $_smarty_tpl->tpl_vars['myTopic']->value['SearchTopicID'];?>
' />
				</form>
			</td>
      <!-- title -->
			<td class='fntsz13 fntwgt6'>
        <?php echo smarty_modifier_truncate($_smarty_tpl->tpl_vars['myTopic']->value['TopicName'],50,'..',true);?>

      </td>
      <!-- view page -->
      <td>
				<a href="/SearchResult/q/<?php echo smarty_modifier_replace($_smarty_tpl->tpl_vars['myTopic']->value['TopicName'],' ','-');?>
/" title="View <?php echo smarty_modifier_truncate($_smarty_tpl->tpl_vars['myTopic']->value['TopicName'],50,'..',true);?>
 Page (front-end)" target="_blank">View page <i class="fa fa-external-link"></i></a>
			</td>
      <!-- author -->
			<td>
				<?php  $_smarty_tpl->tpl_vars['myUser'] = new Smarty_Variable;
 $_from = $_smarty_tpl->getVariable('userList')->value; if (!is_array($_from) && !is_object($_from)) { settype($_from, 'array');}
if (count($_from) > 0){
    foreach ($_from as $_smarty_tpl->tpl_vars['myUser']->key => $_smarty_tpl->tpl_vars['myUser']->value){
?>
				<?php if ($_smarty_tpl->tpl_vars['myUser']->value['UserID']==$_smarty_tpl->tpl_vars['myTopic']->value['UserID']){?>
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
        <?php if ($_smarty_tpl->tpl_vars['myTopic']->value['FeedImage']!=''){?>
        <a href="<?php echo $_smarty_tpl->tpl_vars['myTopic']->value['FeedImage'];?>
" title="View Featured Image" target="_blank">
        <img class="article_img" src="<?php echo $_smarty_tpl->tpl_vars['myTopic']->value['FeedImage'];?>
" title="Has a Featured Image!" /></a>
        <?php }else{ ?>
        <a href="#" onclick='return doHelper("ViewTopic<?php echo $_smarty_tpl->tpl_vars['myTopic']->value['SearchTopicID'];?>
","SearchListing","outer_content",1,"",0);' title="Create Featured Image">
        <span class="no_article_img">has no<br />image</span></a>
        <?php }?>
      </td>
      <!-- ID# -->
			<td><?php echo $_smarty_tpl->tpl_vars['myTopic']->value['SearchTopicID'];?>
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