<?php /* Smarty version Smarty3-RC3, created on 2019-12-18 15:35:16
         compiled from "/var/www/html/canopy/views/templates//core/back/viewfeedadd.tpl" */ ?>
<?php /*%%SmartyHeaderCode:15348131245dfaa9a45208c2-32740281%%*/if(!defined('SMARTY_DIR')) exit('no direct access allowed');
$_smarty_tpl->decodeProperties(array (
  'file_dependency' => 
  array (
    '676770d618017b382646011ccc2c731eb63c7da9' => 
    array (
      0 => '/var/www/html/canopy/views/templates//core/back/viewfeedadd.tpl',
      1 => 1576708501,
    ),
  ),
  'nocache_hash' => '15348131245dfaa9a45208c2-32740281',
  'function' => 
  array (
  ),
  'has_nocache_code' => false,
)); /*/%%SmartyHeaderCode%%*/?>
<div class="content-box row"><div class="col-md-12"><h3 id='mn-subhd-h3'>Add New Section/Category <?php echo $_smarty_tpl->getVariable('TipAdminSectionAdd')->value;?>
</h3></div><div class="col-md-12"><form id='AddFeed' name='AddFeed' onsubmit='return doHelper("AddFeed","Feed","outer_content",1,"",0);'><input form='AddFeed' type='hidden' id='Action' name='Action' value='add' /><div class="row"><div class="col-md-12"><div class="form-group"><label form='AddFeed' for="FeedName"><span class="emph vertalignm">New Section/Category Title: <i class='fntsz14 fntwgt4 clr-dgry pdl2'>See Tooltip before saving!</i></span><?php echo $_smarty_tpl->getVariable('TipAdminSectionAddTitle')->value;?>
</label><input form='AddFeed' name='FeedName' required='' type='text' class='text-input form-control' value='' pattern="[A-Za-z0-9-\s]{3,25}" title="This field can only contain letters, numbers, hyphens, & spaces (min 3 - max 25 characters)." /></div></div></div><div class="row"><div class="col-md-12"><div class="form-group"><button form='AddFeed' class="<?php echo $_smarty_tpl->getVariable('ButtonSaveClasses')->value;?>
" type="submit" name="save" value="Save">SAVE NEW SECTION</button></div></div></div></form></div></div>