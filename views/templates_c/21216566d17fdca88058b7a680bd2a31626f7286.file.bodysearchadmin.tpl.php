<?php /* Smarty version Smarty3-RC3, created on 2024-03-15 23:35:23
         compiled from "/var/www/html/soulegria/views/templates//core/back/bodysearchadmin.tpl" */ ?>
<?php /*%%SmartyHeaderCode:182161155365f52f9b85b3c5-39563638%%*/if(!defined('SMARTY_DIR')) exit('no direct access allowed');
$_smarty_tpl->decodeProperties(array (
  'file_dependency' => 
  array (
    '21216566d17fdca88058b7a680bd2a31626f7286' => 
    array (
      0 => '/var/www/html/soulegria/views/templates//core/back/bodysearchadmin.tpl',
      1 => 1696912426,
    ),
  ),
  'nocache_hash' => '182161155365f52f9b85b3c5-39563638',
  'function' => 
  array (
  ),
  'has_nocache_code' => false,
)); /*/%%SmartyHeaderCode%%*/?>
  <?php $_template = new Smarty_Internal_Template("/core/back/backheader.tpl", $_smarty_tpl->smarty, $_smarty_tpl, $_smarty_tpl->cache_id, $_smarty_tpl->compile_id, null, null);
 echo $_template->getRenderedTemplate();?><?php $_template->updateParentVariables(0);?><?php unset($_template);?>
  <form id='AddListingForm' name='AddListingForm'><input type='hidden' id='Action' name='Action' value='viewadd' /></form><form id='AddLandingForm' name='AddLandingForm'><input type='hidden' id='Action' name='Action' value='viewaddlanding' /></form><form id='AddTopicForm' name='AddTopicForm'><input type='hidden' id='Action' name='Action' value='viewaddtopic' /></form><form id='AddTopicGroupForm' name='AddTopicGroupForm'><input type='hidden' id='Action' name='Action' value='viewaddtopicgroup' /></form><div id='outer_content' class=''><div class="panel"><!--Companies--><?php if ($_smarty_tpl->getVariable('subpage')->value=='landing'||$_smarty_tpl->getVariable('subpage')->value=='no'){?><div class="row mgb0"><div class="<?php echo $_smarty_tpl->getVariable('Columns12')->value;?>
"><h3 id='mn-subhd-h3'>Companies</h3></div></div><form id='SearchForm' name='SearchForm' onsubmit='return doHelper("SearchForm","SearchListing","main_view",1,"",1);'><div class="panel-body"><input type='hidden' id='Action' name='Action' value='searchlandingadmin' /><div class="row"><div class="<?php echo $_smarty_tpl->getVariable('Columns12')->value;?>
"><div class="form-group"><label for="search" class="">Search Companies</label><input type='text' class='textbox form-control' name='search' /></div></div></div></div><div class="panel-footer clearfix"><button type="submit" name="Go" class="btn btn-default form-inline pull-left">View Companies</button></div></form><?php }?><!-- Widgets (Listings) --><?php if ($_smarty_tpl->getVariable('subpage')->value=='listing'||$_smarty_tpl->getVariable('subpage')->value=='no'){?><div class="row mgb0"><div class="<?php echo $_smarty_tpl->getVariable('Columns12')->value;?>
"><h3 id='mn-subhd-h3'>Widgets</h3></div></div><form id='SearchForm2' name='SearchForm2' onsubmit='return doHelper("SearchForm2","SearchListing","main_view",1,"",1);'><div class="panel-body"><input type='hidden' id='Action' name='Action' value='searchnolandingadmin' /><div class="row"><div class="<?php echo $_smarty_tpl->getVariable('Columns12')->value;?>
"><div class="form-group"><label for="search" class="">Search Widgets</label><input type='text' class='textbox form-control' name='search' /></div></div></div></div><div class="panel-footer clearfix"><button type="submit" name="Go" class="btn btn-default form-inline pull-left">View Widgets</button></div></form><?php }?><!--Topics--><?php if ($_smarty_tpl->getVariable('subpage')->value=='topicgroup'||$_smarty_tpl->getVariable('subpage')->value=='no'){?><div class="row mgb0"><div class="<?php echo $_smarty_tpl->getVariable('Columns12')->value;?>
"><h3 id='mn-subhd-h3'>Topics</h3></div></div><form id='SearchForm4' name='SearchForm4' onsubmit='return doHelper("SearchForm4","SearchListing","main_view",1,"",1);'><div class="panel-body"><input type='hidden' id='Action' name='Action' value='searchtopicgroup' /><div class="row"><div class="<?php echo $_smarty_tpl->getVariable('Columns12')->value;?>
"><div class="form-group"><label for="search" class="">Search Topics</label><input type='text' class='textbox form-control' name='search' /></div></div></div></div><div class="panel-footer clearfix"><button type="submit" name="Go" class="btn btn-default form-inline pull-left">View Topics</button></div></form><?php }?><!--SubTopics--><?php if ($_smarty_tpl->getVariable('subpage')->value=='topic'||$_smarty_tpl->getVariable('subpage')->value=='no'){?><div class="row mgb0"><div class="<?php echo $_smarty_tpl->getVariable('Columns12')->value;?>
"><h3 id='mn-subhd-h3'>SubTopics</h3></div></div><form id='SearchForm3' name='SearchForm3' onsubmit='return doHelper("SearchForm3","SearchListing","main_view",1,"",1);'><div class="panel-body"><input type='hidden' id='Action' name='Action' value='searchtopic' /><div class="row"><div class="<?php echo $_smarty_tpl->getVariable('Columns12')->value;?>
"><div class="form-group"><label for="search" class="">Search SubTopics</label><input type='text' class='textbox form-control' name='search' /></div></div></div></div><div class="panel-footer clearfix"><button type="submit" name="Go" class="btn btn-default form-inline pull-left">View SubTopics</button></div></form><?php }?></div><div class='row mgb0'><div class='<?php echo $_smarty_tpl->getVariable('Columns12')->value;?>
'><h3 id='mn-subhd-h3' class='fntsz20'>Results</h3></div></div><div id="main_view"></div></div>
<?php $_template = new Smarty_Internal_Template("/core/back/backfooter.tpl", $_smarty_tpl->smarty, $_smarty_tpl, $_smarty_tpl->cache_id, $_smarty_tpl->compile_id, null, null);
 echo $_template->getRenderedTemplate();?><?php $_template->updateParentVariables(0);?><?php unset($_template);?>