<?php /* Smarty version Smarty3-RC3, created on 2021-01-27 10:27:28
         compiled from "/srv/www/soulegria/views/templates//core/back/bodyfeedsadmin.tpl" */ ?>
<?php /*%%SmartyHeaderCode:6057670386011a280521e48-48192372%%*/if(!defined('SMARTY_DIR')) exit('no direct access allowed');
$_smarty_tpl->decodeProperties(array (
  'file_dependency' => 
  array (
    '030eb3bdc1f6a9efb08fef27249ffe0b7d10f512' => 
    array (
      0 => '/srv/www/soulegria/views/templates//core/back/bodyfeedsadmin.tpl',
      1 => 1608605619,
    ),
  ),
  'nocache_hash' => '6057670386011a280521e48-48192372',
  'function' => 
  array (
  ),
  'has_nocache_code' => false,
)); /*/%%SmartyHeaderCode%%*/?>
<?php $_template = new Smarty_Internal_Template("/core/back/backheader.tpl", $_smarty_tpl->smarty, $_smarty_tpl, $_smarty_tpl->cache_id, $_smarty_tpl->compile_id, null, null);
 echo $_template->getRenderedTemplate();?><?php $_template->updateParentVariables(0);?><?php unset($_template);?>
<form id='ViewAddFeed' name='ViewAddFeed'><input type='hidden' id='Action' name='Action' value='viewadd' /></form><div id='outer_content' class=''><div class='row mgb0'><div class='col-md-12'><h3 id='mn-subhd-h3'>Sections</h3></div></div><div class="panel"><form id='SearchForm' name='SearchForm' onsubmit='return doHelper("SearchForm","Feed","main_view",1,"",1);'><input type='hidden' id='Action' name='Action' value='search' /><div class="panel-body"><div class="row"><div class="col-md-12"><div class="form-group"><label for="search" class="">Search Sections</label><select name='Status' class="form-control"><option value='Active'>Active</option></select></div></div></div></div><div class="panel-footer clearfix"><button type="submit" name="Go" class="btn btn-default form-inline pull-left">View Sections</button></div></form></div><div class='row mgb0'><div class='col-md-12'><h3 id='mn-subhd-h3' class='fntsz20'>Results</h3></div></div><div id="main_view"><?php $_template = new Smarty_Internal_Template("/core/back/viewfeedlist.tpl", $_smarty_tpl->smarty, $_smarty_tpl, $_smarty_tpl->cache_id, $_smarty_tpl->compile_id, null, null);
 echo $_template->getRenderedTemplate();?><?php $_template->updateParentVariables(0);?><?php unset($_template);?></div></div>
<?php $_template = new Smarty_Internal_Template("/core/back/backfooter.tpl", $_smarty_tpl->smarty, $_smarty_tpl, $_smarty_tpl->cache_id, $_smarty_tpl->compile_id, null, null);
 echo $_template->getRenderedTemplate();?><?php $_template->updateParentVariables(0);?><?php unset($_template);?>