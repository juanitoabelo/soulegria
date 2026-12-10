<?php /* Smarty version Smarty3-RC3, created on 2023-10-31 10:08:19
         compiled from "/var/www/html/soulegria/views/templates//core/back/viewmenulist.tpl" */ ?>
<?php /*%%SmartyHeaderCode:167764825765412673829711-46276512%%*/if(!defined('SMARTY_DIR')) exit('no direct access allowed');
$_smarty_tpl->decodeProperties(array (
  'file_dependency' => 
  array (
    '0a724e5fa60f343bb20977e107511b8b9c9243c5' => 
    array (
      0 => '/var/www/html/soulegria/views/templates//core/back/viewmenulist.tpl',
      1 => 1696912393,
    ),
  ),
  'nocache_hash' => '167764825765412673829711-46276512',
  'function' => 
  array (
  ),
  'has_nocache_code' => false,
)); /*/%%SmartyHeaderCode%%*/?>
<?php if (!is_callable('smarty_modifier_substring')) include '/var/www/html/soulegria/views/libs/plugins/modifier.substring.php';
?><table id='sorttable' cellspacing='1' class='table table-hover table-sm tablesorter'><thead class='thead-default'><tr class='fntsz14'><th>Edit Item</th><th>Item Text</th><th>Item Link/URL</th><th>Item Type</th><th>Item ID</th></tr></thead><tbody class="view_list"><?php  $_smarty_tpl->tpl_vars['myItem'] = new Smarty_Variable;
 $_from = $_smarty_tpl->getVariable('menuList')->value; if (!is_array($_from) && !is_object($_from)) { settype($_from, 'array');}
if (count($_from) > 0){
    foreach ($_from as $_smarty_tpl->tpl_vars['myItem']->key => $_smarty_tpl->tpl_vars['myItem']->value){
?><tr<?php if ($_smarty_tpl->tpl_vars['myItem']->value['ParentID']==0){?> style="background-color:#f2f2f2"<?php }?>><!-- edit --><td><a href='#' onclick='return doHelper("ViewMenu<?php echo $_smarty_tpl->tpl_vars['myItem']->value['MenuBuilderID'];?>
","menubuilder","outer_content",1,"",0);'><i class="fa fa-pencil-square-o"></i> Edit</a><form id='ViewMenu<?php echo $_smarty_tpl->tpl_vars['myItem']->value['MenuBuilderID'];?>
' name='ViewMenu<?php echo $_smarty_tpl->tpl_vars['myItem']->value['MenuBuilderID'];?>
'><input type='hidden' id='Action' name='Action' value='view' /><input type='hidden' id='MenuBuilderID' name='MenuBuilderID' value='<?php echo $_smarty_tpl->tpl_vars['myItem']->value['MenuBuilderID'];?>
' /></form></td><!-- text --><td class='fntsz13 fntwgt6'><?php echo $_smarty_tpl->tpl_vars['myItem']->value['DisplayText'];?>
</td><!-- link --><td><?php if ((smarty_modifier_substring($_smarty_tpl->tpl_vars['myItem']->value['Link'],0,10)=='javascript')||smarty_modifier_substring($_smarty_tpl->tpl_vars['myItem']->value['Link'],0,1)=='#'){?><?php echo $_smarty_tpl->tpl_vars['myItem']->value['Link'];?>
<?php }else{ ?><a href="<?php echo $_smarty_tpl->tpl_vars['myItem']->value['Link'];?>
" title="View page" target="_blank"><?php echo $_smarty_tpl->tpl_vars['myItem']->value['Link'];?>
</a><?php }?></td><!-- type --><td><?php echo $_smarty_tpl->tpl_vars['myItem']->value['MenuType'];?>
<?php if ($_smarty_tpl->tpl_vars['myItem']->value['MenuType']=='FEED'){?><span style="font-size:88%"><i> (id: <?php echo $_smarty_tpl->tpl_vars['myItem']->value['FeedID'];?>
)</i></span><?php }?></td><!-- parent ID --><td><?php if ($_smarty_tpl->tpl_vars['myItem']->value['ParentID']==0){?><span class="fntwgt6"><?php echo $_smarty_tpl->tpl_vars['myItem']->value['MenuBuilderID'];?>
</span><?php }else{ ?><span style="font-size:88%"><i>nested (<?php echo $_smarty_tpl->tpl_vars['myItem']->value['ParentID'];?>
)</i></span><?php }?></td></tr><?php }} ?></tbody></table><div id='pager' class='pager'><form class='form-inline'><img src='<?php echo $_smarty_tpl->getVariable('THEFULLURL')->value;?>
img/pager/first.png' class='first' /><img src='<?php echo $_smarty_tpl->getVariable('THEFULLURL')->value;?>
img/pager/prev.png' class='prev' /><input type='text' class='pagedisplay form-control wdt100' /><img src='<?php echo $_smarty_tpl->getVariable('THEFULLURL')->value;?>
img/pager/next.png' class='next' /><img src='<?php echo $_smarty_tpl->getVariable('THEFULLURL')->value;?>
img/pager/last.png' class='last' /><select class='pagesize form-control wdt100'><option selected='selected'  value='10'>10</option><option value='20'>20</option><option value='30'>30</option><option  value='40'>40</option></select></form></div>