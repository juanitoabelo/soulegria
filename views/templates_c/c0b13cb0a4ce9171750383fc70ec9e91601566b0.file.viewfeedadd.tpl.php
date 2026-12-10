<?php /* Smarty version Smarty3-RC3, created on 2021-01-27 10:27:47
         compiled from "/srv/www/soulegria/views/templates//core/back/viewfeedadd.tpl" */ ?>
<?php /*%%SmartyHeaderCode:688047316011a29387f221-97168018%%*/if(!defined('SMARTY_DIR')) exit('no direct access allowed');
$_smarty_tpl->decodeProperties(array (
  'file_dependency' => 
  array (
    'c0b13cb0a4ce9171750383fc70ec9e91601566b0' => 
    array (
      0 => '/srv/www/soulegria/views/templates//core/back/viewfeedadd.tpl',
      1 => 1608605624,
    ),
  ),
  'nocache_hash' => '688047316011a29387f221-97168018',
  'function' => 
  array (
  ),
  'has_nocache_code' => false,
)); /*/%%SmartyHeaderCode%%*/?>
<div class="content-box row"><div class="col-md-12"><h3 id='mn-subhd-h3'>Add New Section/Category <?php echo $_smarty_tpl->getVariable('TipAdminSectionAdd')->value;?>
</h3></div><div class="col-md-12"><form id='AddFeed' name='AddFeed' onsubmit='return doHelper("AddFeed","Feed","outer_content",1,"",0);'><input form='AddFeed' type='hidden' id='Action' name='Action' value='add' /><div class="row"><div class="col-md-12"><div class="form-group"><label form='AddFeed' for="FeedName"><span class="emph vertalignm">New Section/Category Title: <i class='fntsz14 fntwgt4 clr-dgry pdl2'>See Tooltip before saving!</i></span><?php echo $_smarty_tpl->getVariable('TipAdminSectionAddTitle')->value;?>
</label><input form='AddFeed' name='FeedName' required='' type='text' class='text-input form-control' value='' pattern="[A-Za-z0-9-\s]{3,25}" title="This field can only contain letters, numbers, hyphens, & spaces (min 3 - max 25 characters)." /></div></div></div><div class="row"><div class="col-md-12"><div class="form-group"><button form='AddFeed' class="<?php echo $_smarty_tpl->getVariable('ButtonSaveClasses')->value;?>
" type="submit" name="save" value="Save">SAVE NEW SECTION</button></div></div></div></form></div></div>