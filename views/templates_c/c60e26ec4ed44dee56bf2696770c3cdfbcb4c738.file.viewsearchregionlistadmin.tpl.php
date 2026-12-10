<?php /* Smarty version Smarty3-RC3, created on 2023-10-24 09:39:58
         compiled from "/var/www/html/soulegria/views/templates//core/back/viewsearchregionlistadmin.tpl" */ ?>
<?php /*%%SmartyHeaderCode:9334316576537e54ea3af82-49955139%%*/if(!defined('SMARTY_DIR')) exit('no direct access allowed');
$_smarty_tpl->decodeProperties(array (
  'file_dependency' => 
  array (
    'c60e26ec4ed44dee56bf2696770c3cdfbcb4c738' => 
    array (
      0 => '/var/www/html/soulegria/views/templates//core/back/viewsearchregionlistadmin.tpl',
      1 => 1696912376,
    ),
  ),
  'nocache_hash' => '9334316576537e54ea3af82-49955139',
  'function' => 
  array (
  ),
  'has_nocache_code' => false,
)); /*/%%SmartyHeaderCode%%*/?>
<table id='sorttable' cellspacing='1' class='table table-striped table-hover table-sm tablesorter'>
  <span class="region_count">(Total of <span class="fntwgt6"><?php echo count($_smarty_tpl->getVariable('regionList')->value);?>
</span> Regions)</span>
  <thead class='thead-default'>
    <tr class='fntsz14'>
			<th>Edit Region</th>
			<th>Region State</th>
      <th>Region City</th>
      <th>Box 1 Content?</th>
      <th>Box 2 Content?</th>
    </tr>
  </thead>
  <tbody class="view_list">
    <?php  $_smarty_tpl->tpl_vars['myRegion'] = new Smarty_Variable;
 $_from = $_smarty_tpl->getVariable('regionList')->value; if (!is_array($_from) && !is_object($_from)) { settype($_from, 'array');}
if (count($_from) > 0){
    foreach ($_from as $_smarty_tpl->tpl_vars['myRegion']->key => $_smarty_tpl->tpl_vars['myRegion']->value){
?>
    <tr>
      <td>
        <a href='#' onclick='return doHelper("ViewRegion<?php echo $_smarty_tpl->tpl_vars['myRegion']->value['RegionID'];?>
","Region","outer_content",1,"",0);'><i class="fa fa-pencil-square-o"></i> Edit</a>
        <form id='ViewRegion<?php echo $_smarty_tpl->tpl_vars['myRegion']->value['RegionID'];?>
' name='ViewRegion<?php echo $_smarty_tpl->tpl_vars['myRegion']->value['RegionID'];?>
'>
        <input type='hidden' id='Action' name='Action' value='view' />
        <input type='hidden' id='RegionID' name='RegionID' value='<?php echo $_smarty_tpl->tpl_vars['myRegion']->value['RegionID'];?>
' />
        </form>
      </td>
      <td class='fntsz13 fntwgt6'><?php echo $_smarty_tpl->tpl_vars['myRegion']->value['RegionState'];?>
</td>
      <td><?php echo $_smarty_tpl->tpl_vars['myRegion']->value['RegionCity'];?>
</td>
      <td>
        <?php if ($_smarty_tpl->tpl_vars['myRegion']->value['Custom1']!=''){?>
        <i class="fa fa-check-square-o"></i>
        <?php }else{ ?>
        <i class="fa fa-window-close-o"></i>
        <?php }?>
      </td>
      <td>
        <?php if ($_smarty_tpl->tpl_vars['myRegion']->value['Custom2']!=''){?>
        <i class="fa fa-check-square-o"></i>
        <?php }else{ ?>
        <i class="fa fa-window-close-o"></i>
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