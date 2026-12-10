<?php /* Smarty version Smarty3-RC3, created on 2019-06-28 10:53:02
         compiled from "/var/www/html/cdp/views/templates//core/back/viewsearchcatlistadmin.tpl" */ ?>
<?php /*%%SmartyHeaderCode:14096148005d1645ee624e23-39868358%%*/if(!defined('SMARTY_DIR')) exit('no direct access allowed');
$_smarty_tpl->decodeProperties(array (
  'file_dependency' => 
  array (
    'b7ea3eaf34e979a9f9dbf5d07549946dbf0857aa' => 
    array (
      0 => '/var/www/html/cdp/views/templates//core/back/viewsearchcatlistadmin.tpl',
      1 => 1561740767,
    ),
  ),
  'nocache_hash' => '14096148005d1645ee624e23-39868358',
  'function' => 
  array (
  ),
  'has_nocache_code' => false,
)); /*/%%SmartyHeaderCode%%*/?>
<?php if (!is_callable('smarty_modifier_truncate')) include '/var/www/html/cdp/views/libs/plugins/modifier.truncate.php';
?><table id='sorttable' cellspacing='1' class='table table-striped table-hover table-sm tablesorter'>
  <thead class='thead-default'>
    <tr class='fntsz14'>
			<th>Edit GeoCat</th>
			<th>GeoCat Title</th>
			<th>Parent Image?</th>
			<th>State Image?</th>
			<th>City Image?</th>
			<th>Category ID</th>
    </tr>
  </thead>
  <tbody class="view_list">
    <?php  $_smarty_tpl->tpl_vars['myCat'] = new Smarty_Variable;
 $_from = $_smarty_tpl->getVariable('catList')->value; if (!is_array($_from) && !is_object($_from)) { settype($_from, 'array');}
if (count($_from) > 0){
    foreach ($_from as $_smarty_tpl->tpl_vars['myCat']->key => $_smarty_tpl->tpl_vars['myCat']->value){
?>
    <tr>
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
      <td class='fntsz13 fntwgt6'>
        <a href="/g/<?php echo $_smarty_tpl->tpl_vars['myCat']->value['DomainKey'];?>
/" title="View <?php echo smarty_modifier_truncate($_smarty_tpl->tpl_vars['myCat']->value['CategoryName'],60);?>
... Page (front-end)" target="_blank"><?php echo $_smarty_tpl->tpl_vars['myCat']->value['CategoryName'];?>
</a>
      </td>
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