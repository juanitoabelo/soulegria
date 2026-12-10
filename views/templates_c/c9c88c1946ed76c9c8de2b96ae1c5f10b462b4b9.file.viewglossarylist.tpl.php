<?php /* Smarty version Smarty3-RC3, created on 2018-05-04 23:50:34
         compiled from "/var/www/html/canopy/views/templates//core/back/viewglossarylist.tpl" */ ?>
<?php /*%%SmartyHeaderCode:13350668145aed462a27ed20-26987628%%*/if(!defined('SMARTY_DIR')) exit('no direct access allowed');
$_smarty_tpl->decodeProperties(array (
  'file_dependency' => 
  array (
    'c9c88c1946ed76c9c8de2b96ae1c5f10b462b4b9' => 
    array (
      0 => '/var/www/html/canopy/views/templates//core/back/viewglossarylist.tpl',
      1 => 1525499426,
    ),
  ),
  'nocache_hash' => '13350668145aed462a27ed20-26987628',
  'function' => 
  array (
  ),
  'has_nocache_code' => false,
)); /*/%%SmartyHeaderCode%%*/?>
<?php if (!is_callable('smarty_modifier_replace')) include '/var/www/html/canopy/views/libs/plugins/modifier.replace.php';
?><table id='sorttable' cellspacing='1' class='table table-striped table-hover table-sm tablesorter'>
  <thead class='thead-default'>
    <tr class='fntsz14'>
			<th>Edit Term</th>
			<th>Glossary Term</th>
      <th>Glossary Page</th>
    </tr>
  </thead>
  <tbody class="view_list">
    <?php  $_smarty_tpl->tpl_vars['myItem'] = new Smarty_Variable;
 $_from = $_smarty_tpl->getVariable('glossaryList')->value; if (!is_array($_from) && !is_object($_from)) { settype($_from, 'array');}
if (count($_from) > 0){
    foreach ($_from as $_smarty_tpl->tpl_vars['myItem']->key => $_smarty_tpl->tpl_vars['myItem']->value){
?>
    <tr>
      <td>
        <a href='#' onclick='return doHelper("ViewWord<?php echo $_smarty_tpl->tpl_vars['myItem']->value['GlossaryID'];?>
","Glossary","outer_content",1,"",0);'><i class="fa fa-pencil-square-o"></i> Edit</a>
        <form id='ViewWord<?php echo $_smarty_tpl->tpl_vars['myItem']->value['GlossaryID'];?>
' name='ViewWord<?php echo $_smarty_tpl->tpl_vars['myItem']->value['GlossaryID'];?>
'>
        <input type='hidden' id='Action' name='Action' value='view' />
        <input type='hidden' id='GlossaryID' name='GlossaryID' value='<?php echo $_smarty_tpl->tpl_vars['myItem']->value['GlossaryID'];?>
' />
        </form>
      </td>
      <td class='fntsz13 fntwgt6'><?php echo $_smarty_tpl->tpl_vars['myItem']->value['GlossaryWord'];?>
</td>
      <td>
        <a href='/Glossary/<?php echo smarty_modifier_replace($_smarty_tpl->tpl_vars['myItem']->value['GlossaryWord'],' ','-');?>
/' title="View <?php echo $_smarty_tpl->tpl_vars['myItem']->value['GlossaryWord'];?>
 Page (front-end)" target='_blank'>Webpage <i class="fa fa-external-link"></i></a>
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