<?php /* Smarty version Smarty3-RC3, created on 2019-05-02 15:32:57
         compiled from "/var/www/html/cdp/views/templates//core/back/bodyfeedcurateadmin.tpl" */ ?>
<?php /*%%SmartyHeaderCode:15736931005ccb6209d2bd49-87466091%%*/if(!defined('SMARTY_DIR')) exit('no direct access allowed');
$_smarty_tpl->decodeProperties(array (
  'file_dependency' => 
  array (
    'b2e0a7c965e5fc678fa703d1ec728ffe2a969ce3' => 
    array (
      0 => '/var/www/html/cdp/views/templates//core/back/bodyfeedcurateadmin.tpl',
      1 => 1554925899,
    ),
  ),
  'nocache_hash' => '15736931005ccb6209d2bd49-87466091',
  'function' => 
  array (
  ),
  'has_nocache_code' => false,
)); /*/%%SmartyHeaderCode%%*/?>
<?php $_template = new Smarty_Internal_Template("/core/back/backheader.tpl", $_smarty_tpl->smarty, $_smarty_tpl, $_smarty_tpl->cache_id, $_smarty_tpl->compile_id, null, null);
 echo $_template->getRenderedTemplate();?><?php $_template->updateParentVariables(0);?><?php unset($_template);?>
<form id='AddCurateForm' name='AddCurateForm'><input type='hidden' id='Action' name='Action' value='viewadd' /></form><div id='outer_content'><div class='row mgb0'><div class='col-md-12'><h3 id='mn-subhd-h3'>Curate RSS Feed Search</h3></div></div><div class="panel"><form id='SearchForm' name='SearchForm' onsubmit='return doHelper("SearchForm","FeedCurate","main_view",1,"",1);'><input type='hidden' id='Action' name='Action' value='search'/><div class="panel-body"><div class="row"><div class="col-md-12"><div class="form-group"><label for="ParentID" class="">List Feeds</label></div></div></div></div><div class="panel-footer clearfix"><?php echo $_smarty_tpl->getVariable('ButtonViewO')->value;?>
View Feeds<?php echo $_smarty_tpl->getVariable('ButtonViewC')->value;?>
</div></form></div><div class='row mgb0'><div class='col-md-12'><h3 id='mn-subhd-h3' class='fntsz20'>Results</h3></div></div><div id="main_view" ></div></div>
<?php $_template = new Smarty_Internal_Template("/core/back/backfooter.tpl", $_smarty_tpl->smarty, $_smarty_tpl, $_smarty_tpl->cache_id, $_smarty_tpl->compile_id, null, null);
 echo $_template->getRenderedTemplate();?><?php $_template->updateParentVariables(0);?><?php unset($_template);?>