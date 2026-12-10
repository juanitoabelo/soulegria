<?php /* Smarty version Smarty3-RC3, created on 2023-10-31 10:08:51
         compiled from "/var/www/html/soulegria/views/templates//core/back/viewmenudetails.tpl" */ ?>
<?php /*%%SmartyHeaderCode:1601865468654126930e19c9-29926519%%*/if(!defined('SMARTY_DIR')) exit('no direct access allowed');
$_smarty_tpl->decodeProperties(array (
  'file_dependency' => 
  array (
    'f0d7196070113697e0a84064e3ff384959700975' => 
    array (
      0 => '/var/www/html/soulegria/views/templates//core/back/viewmenudetails.tpl',
      1 => 1696912454,
    ),
  ),
  'nocache_hash' => '1601865468654126930e19c9-29926519',
  'function' => 
  array (
  ),
  'has_nocache_code' => false,
)); /*/%%SmartyHeaderCode%%*/?>
<div class="content-box row"><div class="col-sm-12"><h3 id='mn-subhd-h3' class='fntsz20'>Edit Item: <span class='clr-primary'><?php echo $_smarty_tpl->getVariable('menuDetails')->value['DisplayText'];?>
</span></h3><?php if ($_smarty_tpl->getVariable('permissions')->value['deletelisting']==1){?><div style='position:absolute;right:15px;top:20px;'><form class="form form-inline" id='DeleteForm' name='DeleteForm' onsubmit='return doHelper("DeleteForm","menubuilder","outer_content",1,"",0);'><input form='DeleteForm' type='hidden' name='MenuBuilderID' value='<?php echo $_smarty_tpl->getVariable('menuDetails')->value['MenuBuilderID'];?>
' /><input form='DeleteForm' type='password' name='DelPass' class='form-control form-inline mgb0' style='width:230px' placeholder='password = DELETEMENUBUILDER' value='' /><input form='DeleteForm' type='hidden' name='Action' value='delete' /><input form='DeleteForm' type='submit' class='btn btn-danger' value='Delete' title='password = DELETEMENUBUILDER' /></form></div><?php }?></div><!-- /.col --><div class="content-box-content col-sm-12"><form id='EditMenu' name='EditMenu' onsubmit='return doHelper("EditMenu","menubuilder","outer_content",1,"",0);'><input form='EditMenu' type='hidden' name='Action' value='edit' /><input form='EditMenu' type='hidden' name='MenuBuilderID' value='<?php echo $_smarty_tpl->getVariable('menuDetails')->value['MenuBuilderID'];?>
' /><!-- Item Parent/Dropdown --><div class="row"><div class="col-sm-12"><div class="form-group"><label form='EditMenu' for="EditParentID" class="mgb10"><span class="emph vertalignm">Item Parent/Dropdown</span></label><select name="EditParentID" class='form-control mgl0' style='max-width:300px'><option <?php if ($_smarty_tpl->getVariable('menuDetails')->value['ParentID']==0){?>selected<?php }?> value="0">Root (top level)</option><?php  $_smarty_tpl->tpl_vars['myItem'] = new Smarty_Variable;
 $_from = $_smarty_tpl->getVariable('menuList')->value; if (!is_array($_from) && !is_object($_from)) { settype($_from, 'array');}
if (count($_from) > 0){
    foreach ($_from as $_smarty_tpl->tpl_vars['myItem']->key => $_smarty_tpl->tpl_vars['myItem']->value){
?><option <?php if ($_smarty_tpl->getVariable('menuDetails')->value['ParentID']==$_smarty_tpl->tpl_vars['myItem']->value['MenuBuilderID']){?>selected<?php }?> value="<?php echo $_smarty_tpl->tpl_vars['myItem']->value['MenuBuilderID'];?>
"><?php echo $_smarty_tpl->tpl_vars['myItem']->value['DisplayText'];?>
</option><?php }} ?></select></div></div></div><!-- Type --><div class="row"><div class="col-sm-12"><div class="form-group"><label form='EditMenu' for="EditMenuType" class="mgb10"><span class="emph vertalignm">Item Type</span><?php if ($_smarty_tpl->getVariable('menuDetails')->value['MenuType']!='FEED'){?> <i>*Choose "Feed" if you want automated, dynamic links from an article category/section.</i><?php }?></label><select name="EditMenuType" class='form-control mgl0' style='max-width:300px'><option <?php if ($_smarty_tpl->getVariable('menuDetails')->value['MenuType']=='LINK'){?>SELECTED<?php }?> value="LINK">Link</option><option <?php if ($_smarty_tpl->getVariable('menuDetails')->value['MenuType']=='FEED'){?>SELECTED<?php }?> value="FEED">Feed</option></select></div></div></div><!-- Display Text --><div class="row"><div class="col-sm-12"><div class="form-group"><label form='EditMenu' for="EditDisplayText" class="mgb10"><span class="emph vertalignm">Item Text</span> <i class="fntsz13 clr-primary">*For best front-end display, try to keep this at 20 characters or less.</i></label><input form='EditMenu' type='text' class='text-input form-control' id='EditDisplayText' name='EditDisplayText' value='<?php echo $_smarty_tpl->getVariable('menuDetails')->value['DisplayText'];?>
' placeholder='Meet the Team' pattern="[A-Za-z0-9-:\s]{2,30}" title="This field can only contain letters, numbers, hyphens, colons & spaces (min 2 - max 30 characters)." /></div></div></div><!-- Link --><div class="row"><div class="col-sm-12"><div class="form-group"><label form='EditMenu' for="EditLink" class="mgb10"><span class="emph vertalignm">Item Link/URL</span></label><input form='EditMenu' type='text' class='text-input form-control' id='EditLink' name='EditLink' value='<?php echo $_smarty_tpl->getVariable('menuDetails')->value['Link'];?>
' placeholder='/f/meet-our-team/' /></div></div></div><!-- Sort Order --><div class="row"><div class="col-sm-12"><div class="form-group"><label form='EditMenu' for="EditSort" class=""><span class="fntsz16 vertalignm">Sort Order <i class="fntsz13 clr-primary"> Order of display.</i></span></label><input form='EditMenu' type='number' class='text-input form-control mgl0' id='EditSort' name='EditSort' min="0" max="10" placeholder="*numbers 0-10" value='<?php echo $_smarty_tpl->getVariable('menuDetails')->value['Sort'];?>
' style="max-width:135px" /></div></div></div><?php if ($_smarty_tpl->getVariable('menuDetails')->value['MenuType']=='FEED'){?><!-- Section --><div class="row"><div class="col-sm-12"><div class="form-group"><label form='EditMenu' for="EditFeedID" class="mgb10"><span class="emph vertalignm">Article Section/Category</span></label><select name="EditFeedID" class='form-control mgl0' style='max-width:300px'><option <?php if ($_smarty_tpl->getVariable('menuDetails')->value['FeedID']==0){?>SELECTED<?php }?> value="0">None</option><?php  $_smarty_tpl->tpl_vars['myItem'] = new Smarty_Variable;
 $_from = $_smarty_tpl->getVariable('feedList')->value; if (!is_array($_from) && !is_object($_from)) { settype($_from, 'array');}
if (count($_from) > 0){
    foreach ($_from as $_smarty_tpl->tpl_vars['myItem']->key => $_smarty_tpl->tpl_vars['myItem']->value){
?><option <?php if ($_smarty_tpl->getVariable('menuDetails')->value['FeedID']==$_smarty_tpl->tpl_vars['myItem']->value['FeedID']){?>SELECTED<?php }?> value="<?php echo $_smarty_tpl->tpl_vars['myItem']->value['FeedID'];?>
"><?php echo $_smarty_tpl->tpl_vars['myItem']->value['FeedName'];?>
</option><?php }} ?></select></div></div></div><!-- Article Count --><div class="row"><div class="col-sm-12"><div class="form-group"><label form='EditMenu' for="EditFeedCount" class="mgb10"><span class="emph vertalignm">Number of Article Items?</span> <i>*How many automated links to each article would you like? (maximum 5)</i></label><input form='EditMenu' type='number' class='text-input form-control mgl0' id='EditFeedCount' name='EditFeedCount' value='<?php echo $_smarty_tpl->getVariable('menuDetails')->value['FeedCount'];?>
' max='5' placeholder='3' style='max-width:300px' /></div></div></div><?php }?><!-- Save --><div class="row mgt10 mgb10"><div class="col-sm-12"><div class="form-group"><button form='EditMenu' class="<?php echo $_smarty_tpl->getVariable('ButtonSaveClasses')->value;?>
" type="submit" name="save" value="Save" onclick=\'$("#submitbtn").val("save");\'>UPDATE/SAVE MENU ITEM</button></div></div></div></form><?php echo $_smarty_tpl->getVariable('WordCounterEmbed')->value;?>
</div><!-- /.content-box-content.col --></div><!-- /.content-box.row -->