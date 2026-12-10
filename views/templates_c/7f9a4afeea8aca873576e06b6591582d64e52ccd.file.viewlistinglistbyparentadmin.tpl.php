<?php /* Smarty version Smarty3-RC3, created on 2021-02-24 14:32:21
         compiled from "/srv/www/soulegria/views/templates//core/back/viewlistinglistbyparentadmin.tpl" */ ?>
<?php /*%%SmartyHeaderCode:14337514926036c5e5a6a4e9-08865668%%*/if(!defined('SMARTY_DIR')) exit('no direct access allowed');
$_smarty_tpl->decodeProperties(array (
  'file_dependency' => 
  array (
    '7f9a4afeea8aca873576e06b6591582d64e52ccd' => 
    array (
      0 => '/srv/www/soulegria/views/templates//core/back/viewlistinglistbyparentadmin.tpl',
      1 => 1608605625,
    ),
  ),
  'nocache_hash' => '14337514926036c5e5a6a4e9-08865668',
  'function' => 
  array (
  ),
  'has_nocache_code' => false,
)); /*/%%SmartyHeaderCode%%*/?>
<?php if (!is_callable('smarty_modifier_truncate')) include '/srv/www/soulegria/views/libs/plugins/modifier.truncate.php';
if (!is_callable('smarty_modifier_regex_replace')) include '/srv/www/soulegria/views/libs/plugins/modifier.regex_replace.php';
?><table id='sorttable' cellspacing='1' class='table table-striped table-hover table-sm tablesorter'>
  <thead class='thead-default'>

    <tr class='fntsz14'>
      <?php if ($_smarty_tpl->getVariable('listingDetails')->value['IsLandingPage']==1){?>
			<th>Edit Company</th>
			<th>Company Listing Title</th>
      <th>Company Landing Page</th>
      <?php }else{ ?>
			<th>Edit Widget</th>
			<th>Widget Title</th>
      <th>Widget URL</th>
      <th>Widget ID</th>
      <th>Featured Img?</th>
      <?php }?>
    </tr>
  </thead>

  <tbody class="view_list">
    <?php  $_smarty_tpl->tpl_vars['myListing'] = new Smarty_Variable;
 $_from = $_smarty_tpl->getVariable('listingList')->value; if (!is_array($_from) && !is_object($_from)) { settype($_from, 'array');}
if (count($_from) > 0){
    foreach ($_from as $_smarty_tpl->tpl_vars['myListing']->key => $_smarty_tpl->tpl_vars['myListing']->value){
?>
    <tr>
      <td>
        <a href='#' onclick='return doHelper("ViewListing<?php echo $_smarty_tpl->tpl_vars['myListing']->value['SearchListingID'];?>
","SearchListing","outer_content",1,"",0);'><i class="fa fa-pencil-square-o"></i> Edit</a>
        <form id='ViewListing<?php echo $_smarty_tpl->tpl_vars['myListing']->value['SearchListingID'];?>
' name='ViewListing<?php echo $_smarty_tpl->tpl_vars['myListing']->value['SearchListingID'];?>
'>
        <input type='hidden' id='Action' name='Action' value='view' />
        <input type='hidden' id='SearchListingID' name='SearchListingID' value='<?php echo $_smarty_tpl->tpl_vars['myListing']->value['SearchListingID'];?>
' />
        </form>
      </td>
      <td class='fntsz13 fntwgt6'>
				<?php echo $_smarty_tpl->tpl_vars['myListing']->value['ListingTitle'];?>
<?php if (($_smarty_tpl->tpl_vars['myListing']->value['SubTitle']!='')&&$_smarty_tpl->tpl_vars['myListing']->value['IsLandingPage']!=1){?> <?php echo $_smarty_tpl->tpl_vars['myListing']->value['SubTitle'];?>
<?php }?>
			</td>
      <td>
        <?php if ($_smarty_tpl->tpl_vars['myListing']->value['IsLandingPage']==1){?>
        <a href='<?php echo $_smarty_tpl->tpl_vars['myListing']->value['ListingURL'];?>
' title="View <?php echo smarty_modifier_truncate($_smarty_tpl->tpl_vars['myListing']->value['ListingTitle'],50);?>
.. Landing Page" target='_blank'>Webpage <i class="fa fa-external-link"></i></a>
        <?php }else{ ?>
        <a href='<?php echo $_smarty_tpl->tpl_vars['myListing']->value['ListingURL'];?>
' title="View <?php echo smarty_modifier_truncate($_smarty_tpl->tpl_vars['myListing']->value['ListingTitle'],50);?>
.. Page" target='_blank'><?php echo smarty_modifier_regex_replace($_smarty_tpl->tpl_vars['myListing']->value['ListingURL'],'/\w+:\/\//','');?>
 <i class="fa fa-external-link"></i></a>
        <?php }?>
      </td>
      <td><?php echo $_smarty_tpl->tpl_vars['myListing']->value['SearchListingID'];?>
</td>
      <td><?php if ($_smarty_tpl->tpl_vars['myListing']->value['FeedImage']!=''){?><span class="clr-success">YES</span><?php }else{ ?><span class="clr-danger">NO</span><?php }?></td>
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