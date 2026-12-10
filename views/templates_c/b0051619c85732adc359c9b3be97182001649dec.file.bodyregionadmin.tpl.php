<?php /* Smarty version Smarty3-RC3, created on 2023-10-24 09:39:56
         compiled from "/var/www/html/soulegria/views/templates//core/back/bodyregionadmin.tpl" */ ?>
<?php /*%%SmartyHeaderCode:3919233066537e54ca7c754-27521797%%*/if(!defined('SMARTY_DIR')) exit('no direct access allowed');
$_smarty_tpl->decodeProperties(array (
  'file_dependency' => 
  array (
    'b0051619c85732adc359c9b3be97182001649dec' => 
    array (
      0 => '/var/www/html/soulegria/views/templates//core/back/bodyregionadmin.tpl',
      1 => 1696912394,
    ),
  ),
  'nocache_hash' => '3919233066537e54ca7c754-27521797',
  'function' => 
  array (
  ),
  'has_nocache_code' => false,
)); /*/%%SmartyHeaderCode%%*/?>
<?php $_template = new Smarty_Internal_Template("/core/back/backheader.tpl", $_smarty_tpl->smarty, $_smarty_tpl, $_smarty_tpl->cache_id, $_smarty_tpl->compile_id, null, null);
 echo $_template->getRenderedTemplate();?><?php $_template->updateParentVariables(0);?><?php unset($_template);?>
<form id='AddRegionForm' name='AddRegionForm'><input type='hidden' id='Action' name='Action' value='viewadd' /></form><div id='outer_content' class=''><div class='row mgb0'><div class='<?php echo $_smarty_tpl->getVariable('Columns12')->value;?>
'><h3 id='mn-subhd-h3'>Regions</h3></div></div><div class="panel " style=""><form id='SearchForm' name='SearchForm' onsubmit='return doHelper("SearchForm","Region","main_view",1,"",1);'><input type='hidden' id='Action' name='Action' value='search' /><div class="panel-body"><div class="row"><div class="<?php echo $_smarty_tpl->getVariable('Columns12')->value;?>
"><div class="form-group"><label for="ParentID" class="">In State</label><select class="form-control" name='State'><option value='ALL'>ALL</option><option value='MOSTRECENT'>RECENT</option><?php  $_smarty_tpl->tpl_vars['myState'] = new Smarty_Variable;
 $_from = $_smarty_tpl->getVariable('stateList')->value; if (!is_array($_from) && !is_object($_from)) { settype($_from, 'array');}
if (count($_from) > 0){
    foreach ($_from as $_smarty_tpl->tpl_vars['myState']->key => $_smarty_tpl->tpl_vars['myState']->value){
?><option value='<?php echo $_smarty_tpl->tpl_vars['myState']->value;?>
'><?php echo $_smarty_tpl->tpl_vars['myState']->value;?>
</option><?php }} ?></select></div></div></div></div><div class="panel-footer clearfix"><button type="submit" name="Go" class="btn btn-default form-inline pull-left">View Regions</button></div></form></div><div class='row mgb0'><div class='<?php echo $_smarty_tpl->getVariable('Columns12')->value;?>
'><h3 id='mn-subhd-h3' class='fntsz20'>Results</h3></div></div><div id="main_view" ></div></div>
<?php $_template = new Smarty_Internal_Template("/core/back/backfooter.tpl", $_smarty_tpl->smarty, $_smarty_tpl, $_smarty_tpl->cache_id, $_smarty_tpl->compile_id, null, null);
 echo $_template->getRenderedTemplate();?><?php $_template->updateParentVariables(0);?><?php unset($_template);?>