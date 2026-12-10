<?php /* Smarty version Smarty3-RC3, created on 2024-05-13 10:56:22
         compiled from "/var/www/html/soulegria/views/templates//core/back/viewsearcharticlesadmin.tpl" */ ?>
<?php /*%%SmartyHeaderCode:124709170766424636e6b131-16684397%%*/if(!defined('SMARTY_DIR')) exit('no direct access allowed');
$_smarty_tpl->decodeProperties(array (
  'file_dependency' => 
  array (
    '308f03e9206bf6fe74a41a5a2cfee25d15ec6d51' => 
    array (
      0 => '/var/www/html/soulegria/views/templates//core/back/viewsearcharticlesadmin.tpl',
      1 => 1696912444,
    ),
  ),
  'nocache_hash' => '124709170766424636e6b131-16684397',
  'function' => 
  array (
  ),
  'has_nocache_code' => false,
)); /*/%%SmartyHeaderCode%%*/?>
<?php if (!is_callable('smarty_modifier_escape')) include '/var/www/html/soulegria/views/libs/plugins/modifier.escape.php';
if (!is_callable('smarty_modifier_truncate')) include '/var/www/html/soulegria/views/libs/plugins/modifier.truncate.php';
if (!is_callable('smarty_modifier_date_format')) include '/var/www/html/soulegria/views/libs/plugins/modifier.date_format.php';
?><table id='sorttable' cellspacing='1' class='table table-striped table-hover table-sm tablesorter'>
  <thead class='thead-default'>
    <tr class='fntsz14'>
      <th>Edit Article</th>
			<th>
				Article Title
							</th>
			<th>View Page</th>
			<th>Published</th>
			<th>Author</th>
			<th>Image?</th>
			<th>ID#</th>
					</tr>
	</thead>
  
	<tbody class="view_list">
		<?php  $_smarty_tpl->tpl_vars['myArticle'] = new Smarty_Variable;
 $_from = $_smarty_tpl->getVariable('articleList')->value; if (!is_array($_from) && !is_object($_from)) { settype($_from, 'array');}
if (count($_from) > 0){
    foreach ($_from as $_smarty_tpl->tpl_vars['myArticle']->key => $_smarty_tpl->tpl_vars['myArticle']->value){
?>
		<tr>
      <!-- edit -->
      <td>
								<form id='ViewArticle<?php echo $_smarty_tpl->tpl_vars['myArticle']->value['SearchArticleID'];?>
' name='ViewArticle<?php echo $_smarty_tpl->tpl_vars['myArticle']->value['SearchArticleID'];?>
' >
					<input type='hidden' id='Action' name='Action' value='view' />
					<input type='hidden' id='IsAdmin' name='IsAdmin' value='1' />
					<input type='hidden' name='ArticleID' value='<?php echo $_smarty_tpl->tpl_vars['myArticle']->value['SearchArticleID'];?>
' />
					<a title="<?php echo smarty_modifier_escape($_smarty_tpl->tpl_vars['myArticle']->value['Canon'],'html');?>
" onclick='return doHelper("ViewArticle<?php echo $_smarty_tpl->tpl_vars['myArticle']->value['SearchArticleID'];?>
","SearchArticle","outer_content",1,"",0);' href='#'><i class="fa fa-pencil-square-o"></i> Edit</a>
				</form>
				      </td>
      <!-- title -->
			<td class='fntsz12 fntwgt6'>
        <?php echo smarty_modifier_truncate($_smarty_tpl->tpl_vars['myArticle']->value['ArticleTitle'],50,'..',true);?>

				      </td>
      <!-- view page -->
      <td>
				<a href='/FeedItem/<?php echo $_smarty_tpl->tpl_vars['myArticle']->value['DomainKey'];?>
/' title="View <?php echo smarty_modifier_truncate($_smarty_tpl->tpl_vars['myArticle']->value['ArticleTitle'],50,'..',true);?>
 (front-end)" target='_blank'>View page <i class="fa fa-external-link"></i></a>
			</td>
      <!-- published -->
			<td><?php echo smarty_modifier_date_format($_smarty_tpl->tpl_vars['myArticle']->value['PostDate'],'%b %e, %Y');?>
</td>
      <!-- author -->
			<td>
				<?php  $_smarty_tpl->tpl_vars['myUser'] = new Smarty_Variable;
 $_from = $_smarty_tpl->getVariable('userList')->value; if (!is_array($_from) && !is_object($_from)) { settype($_from, 'array');}
if (count($_from) > 0){
    foreach ($_from as $_smarty_tpl->tpl_vars['myUser']->key => $_smarty_tpl->tpl_vars['myUser']->value){
?>
				<?php if ($_smarty_tpl->tpl_vars['myUser']->value['UserID']==$_smarty_tpl->tpl_vars['myArticle']->value['UserID']){?>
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
        <?php if ($_smarty_tpl->tpl_vars['myArticle']->value['FeedImage']!=''){?>
        <a href="<?php echo $_smarty_tpl->tpl_vars['myArticle']->value['FeedImage'];?>
" title="View Featured Image" target="_blank">
        <img class="article_img" src="<?php echo $_smarty_tpl->tpl_vars['myArticle']->value['FeedImage'];?>
" title="Has a Featured Image!" /></a>
        <?php }else{ ?>
        <a href="#" onclick='return doHelper("ViewArticle<?php echo $_smarty_tpl->tpl_vars['myArticle']->value['SearchArticleID'];?>
","SearchArticle","outer_content",1,"",0);' title="Create Featured Image">
        <span class="no_article_img">has no<br />image</span></a>
        <?php }?>
      </td>
      <!-- ID# -->
			<td><?php echo $_smarty_tpl->tpl_vars['myArticle']->value['SearchArticleID'];?>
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
<div id='addarticle'></div>