<?php /* Smarty version Smarty3-RC3, created on 2024-03-15 23:35:25
         compiled from "/var/www/html/soulegria/views/templates//core/back/viewlistinglistbyparentadmin.tpl" */ ?>
<?php /*%%SmartyHeaderCode:149628772765f52f9dafe8e3-40365465%%*/if(!defined('SMARTY_DIR')) exit('no direct access allowed');
$_smarty_tpl->decodeProperties(array (
  'file_dependency' => 
  array (
    'b55062cb4f45d8043be49ff3aa6e38b396f8bcf5' => 
    array (
      0 => '/var/www/html/soulegria/views/templates//core/back/viewlistinglistbyparentadmin.tpl',
      1 => 1696912459,
    ),
  ),
  'nocache_hash' => '149628772765f52f9dafe8e3-40365465',
  'function' => 
  array (
  ),
  'has_nocache_code' => false,
)); /*/%%SmartyHeaderCode%%*/?>
<?php if (!is_callable('smarty_modifier_truncate')) include '/var/www/html/soulegria/views/libs/plugins/modifier.truncate.php';
if (!is_callable('smarty_modifier_regex_replace')) include '/var/www/html/soulegria/views/libs/plugins/modifier.regex_replace.php';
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