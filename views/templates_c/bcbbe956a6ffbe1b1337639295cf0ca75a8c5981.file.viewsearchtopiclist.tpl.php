<?php /* Smarty version Smarty3-RC3, created on 2019-05-01 14:24:14
         compiled from "/var/www/html/cdp/views/templates//core/back/viewsearchtopiclist.tpl" */ ?>
<?php /*%%SmartyHeaderCode:8278137235cca006e9a3184-99738954%%*/if(!defined('SMARTY_DIR')) exit('no direct access allowed');
$_smarty_tpl->decodeProperties(array (
  'file_dependency' => 
  array (
    'bcbbe956a6ffbe1b1337639295cf0ca75a8c5981' => 
    array (
      0 => '/var/www/html/cdp/views/templates//core/back/viewsearchtopiclist.tpl',
      1 => 1554925899,
    ),
  ),
  'nocache_hash' => '8278137235cca006e9a3184-99738954',
  'function' => 
  array (
  ),
  'has_nocache_code' => false,
)); /*/%%SmartyHeaderCode%%*/?>
<?php if (!is_callable('smarty_modifier_replace')) include '/var/www/html/cdp/views/libs/plugins/modifier.replace.php';
if (!is_callable('smarty_modifier_truncate')) include '/var/www/html/cdp/views/libs/plugins/modifier.truncate.php';
?><table id='sorttable' cellspacing='1' class='table table-striped table-hover table-sm tablesorter'>
  <thead class='thead-default'>
    <tr class='fntsz14'>
			<th>Edit SubTopic</th>
			<th>SubTopic Title</th>
			<th>Author</th>
			<th>Image?</th>
    </tr>
  </thead>
	<tbody class="view_list">
		<?php  $_smarty_tpl->tpl_vars['myTopic'] = new Smarty_Variable;
 $_from = $_smarty_tpl->getVariable('topicList')->value; if (!is_array($_from) && !is_object($_from)) { settype($_from, 'array');}
if (count($_from) > 0){
    foreach ($_from as $_smarty_tpl->tpl_vars['myTopic']->key => $_smarty_tpl->tpl_vars['myTopic']->value){
?>
		<tr>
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
			<td class='fntsz13 fntwgt6'>
        <a href="/SearchResult/q/<?php echo smarty_modifier_replace($_smarty_tpl->tpl_vars['myTopic']->value['TopicName'],' ','-');?>
/" title="View <?php echo smarty_modifier_truncate($_smarty_tpl->tpl_vars['myTopic']->value['TopicName'],50);?>
... Page (front-end)" target="_blank"><?php echo $_smarty_tpl->tpl_vars['myTopic']->value['TopicName'];?>
</a>
      </td>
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