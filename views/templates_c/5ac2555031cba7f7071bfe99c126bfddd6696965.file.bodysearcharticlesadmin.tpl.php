<?php /* Smarty version Smarty3-RC3, created on 2023-12-20 09:41:55
         compiled from "/var/www/html/soulegria/views/templates//core/back/bodysearcharticlesadmin.tpl" */ ?>
<?php /*%%SmartyHeaderCode:108905792665831953df0e06-98649633%%*/if(!defined('SMARTY_DIR')) exit('no direct access allowed');
$_smarty_tpl->decodeProperties(array (
  'file_dependency' => 
  array (
    '5ac2555031cba7f7071bfe99c126bfddd6696965' => 
    array (
      0 => '/var/www/html/soulegria/views/templates//core/back/bodysearcharticlesadmin.tpl',
      1 => 1696912433,
    ),
  ),
  'nocache_hash' => '108905792665831953df0e06-98649633',
  'function' => 
  array (
  ),
  'has_nocache_code' => false,
)); /*/%%SmartyHeaderCode%%*/?>
<?php $_template = new Smarty_Internal_Template("/core/back/backheader.tpl", $_smarty_tpl->smarty, $_smarty_tpl, $_smarty_tpl->cache_id, $_smarty_tpl->compile_id, null, null);
 echo $_template->getRenderedTemplate();?><?php $_template->updateParentVariables(0);?><?php unset($_template);?>
<form id='ViewAddArticle' name='ViewAddArticle' ><input type='hidden' id='Action' name='Action' value='viewaddadmin' /></form><form id='ViewPendingArticle' name='ViewPendingArticle' ><input type='hidden' id='Action' name='Action' value='searchadminpending' /></form><form id='ViewAppliedArticle' name='ViewAppliedArticle' ><input type='hidden' id='Action' name='Action' value='searchadminapplied' /></form><form id='ViewRejectArticle' name='ViewRejectArticle' ><input type='hidden' id='Action' name='Action' value='searchadminreject' /></form><div id='outer_content' class=''><div class='row mgb0'><div class='<?php echo $_smarty_tpl->getVariable('Columns12')->value;?>
'><h3 id='mn-subhd-h3'>Articles</h3></div></div><div class="panel " style=""><form id='SearchForm' name='SearchForm' onsubmit='return doHelper("SearchForm","SearchArticle","main_view",1,"",1);'><input type='hidden' id='Action' name='Action' value='searchadmin' /><div class="panel-body"><div class="row"><div class="<?php echo $_smarty_tpl->getVariable('Columns12')->value;?>
"><div class="form-group"><label for="search" class="">Search Articles</label><input type='text' class='textbox form-control mgb25' name='search' /><label for="AuthorID" class="">Limit to Author</label><select name='AuthorID' class='form-control mgb25'><option value='0'>--Select Author--</option><?php  $_smarty_tpl->tpl_vars['myUser'] = new Smarty_Variable;
 $_from = $_smarty_tpl->getVariable('userList')->value; if (!is_array($_from) && !is_object($_from)) { settype($_from, 'array');}
if (count($_from) > 0){
    foreach ($_from as $_smarty_tpl->tpl_vars['myUser']->key => $_smarty_tpl->tpl_vars['myUser']->value){
?><option value='<?php echo $_smarty_tpl->tpl_vars['myUser']->value['UserID'];?>
'><?php echo $_smarty_tpl->tpl_vars['myUser']->value['FirstName'];?>
 <?php echo $_smarty_tpl->tpl_vars['myUser']->value['LastName'];?>
</option><?php }} ?></select><label for="SearchPending" class="">Limit to Pending?</label><select name='SearchPending' class='form-control mgb25'><option value='0'>No</option><option value='1'>Yes</option></select></div></div></div></div><div class="panel-footer clearfix"><?php echo $_smarty_tpl->getVariable('ButtonViewO')->value;?>
View Articles<?php echo $_smarty_tpl->getVariable('ButtonViewC')->value;?>
</div></form></div><div class='row mgb0'><div class='<?php echo $_smarty_tpl->getVariable('Columns12')->value;?>
'><h3 id='mn-subhd-h3' class='fntsz20'>Results</h3></div></div><div id="main_view" style=''></div></div>
<?php $_template = new Smarty_Internal_Template("/core/back/backfooter.tpl", $_smarty_tpl->smarty, $_smarty_tpl, $_smarty_tpl->cache_id, $_smarty_tpl->compile_id, null, null);
 echo $_template->getRenderedTemplate();?><?php $_template->updateParentVariables(0);?><?php unset($_template);?>