<?php /* Smarty version Smarty3-RC3, created on 2021-02-24 15:26:53
         compiled from "/srv/www/soulegria/views/templates//core/back/viewsearchregionlistadmin.tpl" */ ?>
<?php /*%%SmartyHeaderCode:13650780736036d2ad7df699-44577796%%*/if(!defined('SMARTY_DIR')) exit('no direct access allowed');
$_smarty_tpl->decodeProperties(array (
  'file_dependency' => 
  array (
    '8122aab1606f0afb995ef538f920ce1a6e34ab15' => 
    array (
      0 => '/srv/www/soulegria/views/templates//core/back/viewsearchregionlistadmin.tpl',
      1 => 1608605626,
    ),
  ),
  'nocache_hash' => '13650780736036d2ad7df699-44577796',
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