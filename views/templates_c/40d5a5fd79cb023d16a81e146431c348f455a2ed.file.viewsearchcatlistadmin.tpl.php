<?php /* Smarty version Smarty3-RC3, created on 2023-10-31 11:22:20
         compiled from "/var/www/html/soulegria/views/templates//core/back/viewsearchcatlistadmin.tpl" */ ?>
<?php /*%%SmartyHeaderCode:497289568654137cc223f89-82901823%%*/if(!defined('SMARTY_DIR')) exit('no direct access allowed');
$_smarty_tpl->decodeProperties(array (
  'file_dependency' => 
  array (
    '40d5a5fd79cb023d16a81e146431c348f455a2ed' => 
    array (
      0 => '/var/www/html/soulegria/views/templates//core/back/viewsearchcatlistadmin.tpl',
      1 => 1696912409,
    ),
  ),
  'nocache_hash' => '497289568654137cc223f89-82901823',
  'function' => 
  array (
  ),
  'has_nocache_code' => false,
)); /*/%%SmartyHeaderCode%%*/?>
<?php if (!is_callable('smarty_modifier_truncate')) include '/var/www/html/soulegria/views/libs/plugins/modifier.truncate.php';
?><table id='sorttable' cellspacing='1' class='table table-striped table-hover table-sm tablesorter'>
  <thead class='thead-default'>
    <tr class='fntsz14'>
			<th>Edit GeoCat</th>
			<th>GeoCat Title</th>
			<th>View Page</th>
			<th>Parent Img?</th>
			<th>State Img?</th>
			<th>City Img?</th>
			<th>ID#</th>
    </tr>
  </thead>
  <tbody class="view_list">
    <?php  $_smarty_tpl->tpl_vars['myCat'] = new Smarty_Variable;
 $_from = $_smarty_tpl->getVariable('catList')->value; if (!is_array($_from) && !is_object($_from)) { settype($_from, 'array');}
if (count($_from) > 0){
    foreach ($_from as $_smarty_tpl->tpl_vars['myCat']->key => $_smarty_tpl->tpl_vars['myCat']->value){
?>
    <tr>
      <!-- edit -->
      <td>
        <a href='#' onclick='return doHelper("ViewCat<?php echo $_smarty_tpl->tpl_vars['myCat']->value['SearchCategoryID'];?>
","SearchCategory","outer_content",1,"",0);'>
        <i class="fa fa-pencil-square-o"></i> Edit</a>
        <form id='ViewCat<?php echo $_smarty_tpl->tpl_vars['myCat']->value['SearchCategoryID'];?>
' name='ViewCat<?php echo $_smarty_tpl->tpl_vars['myCat']->value['SearchCategoryID'];?>
'>
          <input type='hidden' id='Action' name='Action' value='view' />
          <input type='hidden' id='CatID' name='CatID' value='<?php echo $_smarty_tpl->tpl_vars['myCat']->value['SearchCategoryID'];?>
' />
        </form>
      </td>
      <!-- title -->
      <td class='fntsz13 fntwgt6'>
        <?php echo smarty_modifier_truncate($_smarty_tpl->tpl_vars['myCat']->value['CategoryName'],50,'..',true);?>

      </td>
      <!-- view page -->
      <td>
				<a href="/g/<?php echo $_smarty_tpl->tpl_vars['myCat']->value['DomainKey'];?>
/" title="View <?php echo smarty_modifier_truncate($_smarty_tpl->tpl_vars['myCat']->value['CategoryName'],50,'..',true);?>
 Page (front-end)" target="_blank">View page <i class="fa fa-external-link"></i></a>
			</td>
      <!-- image parent -->
			<td>
        <?php if ($_smarty_tpl->tpl_vars['myCat']->value['FeedImageParent']!=''){?>
        <a href="<?php echo $_smarty_tpl->tpl_vars['myCat']->value['FeedImageParent'];?>
" title="View Featured Image" target="_blank">
        <img class="article_img" src="<?php echo $_smarty_tpl->tpl_vars['myCat']->value['FeedImageParent'];?>
" title="Has a Featured Image!" /></a>
        <?php }else{ ?>
        <a href="#" onclick='return doHelper("ViewCat<?php echo $_smarty_tpl->tpl_vars['myCat']->value['SearchCategoryID'];?>
","SearchCategory","outer_content",1,"",0);' title="Create Featured Image"><span class="no_article_img">has no<br />image</span></a>
        <?php }?>
      </td>
      <!-- image state -->
			<td>
        <?php if ($_smarty_tpl->tpl_vars['myCat']->value['FeedImageState']!=''){?>
        <a href="<?php echo $_smarty_tpl->tpl_vars['myCat']->value['FeedImageState'];?>
" title="View Featured Image" target="_blank">
        <img class="article_img" src="<?php echo $_smarty_tpl->tpl_vars['myCat']->value['FeedImageState'];?>
" title="Has a Featured Image!" /></a>
        <?php }else{ ?>
        <a href="#" onclick='return doHelper("ViewCat<?php echo $_smarty_tpl->tpl_vars['myCat']->value['SearchCategoryID'];?>
","SearchCategory","outer_content",1,"",0);' title="Create Featured Image"><span class="no_article_img">has no<br />image</span></a>
        <?php }?>
      </td>
      <!-- image city -->
			<td>
        <?php if ($_smarty_tpl->tpl_vars['myCat']->value['FeedImageCity']!=''){?>
        <a href="<?php echo $_smarty_tpl->tpl_vars['myCat']->value['FeedImageCity'];?>
" title="View Featured Image" target="_blank">
        <img class="article_img" src="<?php echo $_smarty_tpl->tpl_vars['myCat']->value['FeedImageCity'];?>
" title="Has a Featured Image!" /></a>
        <?php }else{ ?>
        <a href="#" onclick='return doHelper("ViewCat<?php echo $_smarty_tpl->tpl_vars['myCat']->value['SearchCategoryID'];?>
","SearchCategory","outer_content",1,"",0);' title="Create Featured Image"><span class="no_article_img">has no<br />image</span></a>
        <?php }?>
      </td>
      <!-- ID# -->
			<td><?php echo $_smarty_tpl->tpl_vars['myCat']->value['SearchCategoryID'];?>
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