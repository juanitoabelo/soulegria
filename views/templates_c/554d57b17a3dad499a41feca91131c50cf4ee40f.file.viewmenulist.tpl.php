<?php /* Smarty version Smarty3-RC3, created on 2019-05-02 12:25:54
         compiled from "/var/www/html/cdp/views/templates//core/back/viewmenulist.tpl" */ ?>
<?php /*%%SmartyHeaderCode:12810480855ccb3632c6ec08-90655774%%*/if(!defined('SMARTY_DIR')) exit('no direct access allowed');
$_smarty_tpl->decodeProperties(array (
  'file_dependency' => 
  array (
    '554d57b17a3dad499a41feca91131c50cf4ee40f' => 
    array (
      0 => '/var/www/html/cdp/views/templates//core/back/viewmenulist.tpl',
      1 => 1554925899,
    ),
  ),
  'nocache_hash' => '12810480855ccb3632c6ec08-90655774',
  'function' => 
  array (
  ),
  'has_nocache_code' => false,
)); /*/%%SmartyHeaderCode%%*/?>
<table id='sorttable' cellspacing='1' class='table table-striped table-hover table-sm tablesorter'>
  <thead class='thead-default'>
    <tr class='fntsz14'>
	    <th></th>
			<th>Display Text</th>
			<th>Link</th>
			<th>Type</th>
    </tr>
  </thead>
  <tbody class="view_list">
    <?php  $_smarty_tpl->tpl_vars['myItem'] = new Smarty_Variable;
 $_from = $_smarty_tpl->getVariable('menuList')->value; if (!is_array($_from) && !is_object($_from)) { settype($_from, 'array');}
if (count($_from) > 0){
    foreach ($_from as $_smarty_tpl->tpl_vars['myItem']->key => $_smarty_tpl->tpl_vars['myItem']->value){
?>
    <tr>
      <td>
        <a href='#' onclick='return doHelper("ViewMenu<?php echo $_smarty_tpl->tpl_vars['myItem']->value['MenuBuilderID'];?>
","menubuilder","outer_content",1,"",0);'><i class="fa fa-pencil-square-o"></i> Edit</a>
        <form id='ViewMenu<?php echo $_smarty_tpl->tpl_vars['myItem']->value['MenuBuilderID'];?>
' name='ViewMenu<?php echo $_smarty_tpl->tpl_vars['myItem']->value['MenuBuilderID'];?>
'>
        <input type='hidden' id='Action' name='Action' value='view' />
        <input type='hidden' id='MenuBuilderID' name='MenuBuilderID' value='<?php echo $_smarty_tpl->tpl_vars['myItem']->value['MenuBuilderID'];?>
' />
        </form>
      </td>
      <td class='fntsz13 fntwgt6'><?php echo $_smarty_tpl->tpl_vars['myItem']->value['DisplayText'];?>
</td>
      <td>
        <?php echo $_smarty_tpl->tpl_vars['myItem']->value['Link'];?>

      </td>
      <td>
        <?php echo $_smarty_tpl->tpl_vars['myItem']->value['MenuType'];?>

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