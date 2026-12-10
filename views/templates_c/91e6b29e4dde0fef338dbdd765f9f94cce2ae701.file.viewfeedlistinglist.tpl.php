<?php /* Smarty version Smarty3-RC3, created on 2019-05-01 14:21:51
         compiled from "/var/www/html/cdp/views/templates//core/back/viewfeedlistinglist.tpl" */ ?>
<?php /*%%SmartyHeaderCode:5756398485cc9ffdf0fca90-00274451%%*/if(!defined('SMARTY_DIR')) exit('no direct access allowed');
$_smarty_tpl->decodeProperties(array (
  'file_dependency' => 
  array (
    '91e6b29e4dde0fef338dbdd765f9f94cce2ae701' => 
    array (
      0 => '/var/www/html/cdp/views/templates//core/back/viewfeedlistinglist.tpl',
      1 => 1554925899,
    ),
  ),
  'nocache_hash' => '5756398485cc9ffdf0fca90-00274451',
  'function' => 
  array (
  ),
  'has_nocache_code' => false,
)); /*/%%SmartyHeaderCode%%*/?>
<?php if (!is_callable('smarty_modifier_replace')) include '/var/www/html/cdp/views/libs/plugins/modifier.replace.php';
?><div class='row mgt10 mgb20'>
	<div class='<?php echo $_smarty_tpl->getVariable('Columns12')->value;?>
 clearfix'>
		<hr class='mgt20 mgb20' />
		<h3 id='mn-subhd-h3' class='fntsz21 mgb10'>Section List
			<?php echo $_smarty_tpl->getVariable('TipAdminSectionChoose')->value;?>

		</h3>
	</div>
	<!--Content Box-->
	<div class='content-box-content <?php echo $_smarty_tpl->getVariable('Columns12')->value;?>
' id='FeedListingList'>
		<!--Inner Listing List-->
		<div id='InnerListingList'>
    
			<!--Section Dropdown List-->
			<div class='row'>
				<div class='<?php echo $_smarty_tpl->getVariable('Columns12')->value;?>
 clearfix'>
					<form class='form form-inline' id='AddFeedListing' name='AddFeedListing'>
						<input form='AddFeedListing' type='hidden' id='Action' name='Action' value='add' />
						<input form='AddFeedListing' type='hidden' name='ArticleID' value='<?php echo $_smarty_tpl->getVariable('articleID')->value;?>
' />
						<input form='AddFeedListing' type='hidden' name='TopicID' value='<?php echo $_smarty_tpl->getVariable('topicID')->value;?>
' />
						<input form='AddFeedListing' type='hidden' name='ListingID' value='<?php echo $_smarty_tpl->getVariable('listingID')->value;?>
' />
						<input form='AddFeedListing' type='hidden' name='TestimonialID' value='<?php echo $_smarty_tpl->getVariable('testimonialID')->value;?>
' />
						<input form='AddFeedListing' type='hidden' name='ListingType' value='<?php echo $_smarty_tpl->getVariable('listingType')->value;?>
' />
						<select form='AddFeedListing' class='form-control form-inline mgt5 mgb5 mgr8 wdtp35' name='FeedID'>
							<option value='0'>--Select Section--</option>
							<?php  $_smarty_tpl->tpl_vars['myFeed'] = new Smarty_Variable;
 $_from = $_smarty_tpl->getVariable('feedList')->value; if (!is_array($_from) && !is_object($_from)) { settype($_from, 'array');}
if (count($_from) > 0){
    foreach ($_from as $_smarty_tpl->tpl_vars['myFeed']->key => $_smarty_tpl->tpl_vars['myFeed']->value){
?>
							<option value='<?php echo $_smarty_tpl->tpl_vars['myFeed']->value['FeedID'];?>
'><?php echo $_smarty_tpl->tpl_vars['myFeed']->value['FeedName'];?>
</option>
							<?php }} ?>
						</select>
						<input form='AddFeedListing' type='button' class='btn btn-default mgt5 mgb5' onclick='return doHelper("AddFeedListing","FeedListing","FeedListingList",1,"InnerListingList",0);' value='add to section' />
					</form>
				</div>
			</div><!--/section dropdown-->
      
			<!--Included in Section-->
			<div class='row'>
				<div class='<?php echo $_smarty_tpl->getVariable('UserFormColumns')->value;?>
 pdl0'>
					<!--Section Wrap-->
					<div class='sectionWrap'>
						<div class='sectionIncludes'>Page is included in Section(s) below:</div>
						<?php  $_smarty_tpl->tpl_vars['myListing'] = new Smarty_Variable;
 $_from = $_smarty_tpl->getVariable('feedListingList')->value; if (!is_array($_from) && !is_object($_from)) { settype($_from, 'array');}
if (count($_from) > 0){
    foreach ($_from as $_smarty_tpl->tpl_vars['myListing']->key => $_smarty_tpl->tpl_vars['myListing']->value){
?>
						<!--Section List-->
						<div class='<?php echo $_smarty_tpl->getVariable('Columns12')->value;?>
 pdl0 pdr0'>
							<div class='sectionIncluded'>
								<div class='<?php echo $_smarty_tpl->getVariable('Columns8')->value;?>
 bg-trans pdl0 pdr0'>
									<a class="clr-primary" href="<?php echo $_smarty_tpl->getVariable('FullUrlNoSlash')->value;?>
/Feed/<?php echo smarty_modifier_replace($_smarty_tpl->tpl_vars['myListing']->value['Feed']['FeedName'],' ','-');?>
/" title="Preview <?php echo $_smarty_tpl->tpl_vars['myListing']->value['Feed']['FeedName'];?>
 Feed Page" target="_blank"><?php echo $_smarty_tpl->tpl_vars['myListing']->value['Feed']['FeedName'];?>
</a>
								</div>
								<div class='<?php echo $_smarty_tpl->getVariable('Columns4')->value;?>
 bg-trans pdl0 pdr0'>
									<form class='form form-inline disp-ib' id='Remove<?php echo $_smarty_tpl->tpl_vars['myListing']->value['FeedListingID'];?>
' name='Remove<?php echo $_smarty_tpl->tpl_vars['myListing']->value['FeedListingID'];?>
' onsubmit='return doHelper("Remove<?php echo $_smarty_tpl->tpl_vars['myListing']->value['FeedListingID'];?>
","FeedListing","FeedListingList",1,"InnerListingList",0);'>
										<input form='Remove<?php echo $_smarty_tpl->tpl_vars['myListing']->value['FeedListingID'];?>
' type='hidden' id='Action' name='Action' value='remove' />
										<input form='Remove<?php echo $_smarty_tpl->tpl_vars['myListing']->value['FeedListingID'];?>
' type='hidden' name='ArticleID' value='<?php echo $_smarty_tpl->getVariable('articleID')->value;?>
' />
										<input form='Remove<?php echo $_smarty_tpl->tpl_vars['myListing']->value['FeedListingID'];?>
' type='hidden' name='TopicID' value='<?php echo $_smarty_tpl->getVariable('topicID')->value;?>
' />
										<input form='Remove<?php echo $_smarty_tpl->tpl_vars['myListing']->value['FeedListingID'];?>
' type='hidden' name='ListingID' value='<?php echo $_smarty_tpl->getVariable('listingID')->value;?>
' />
										<input form='Remove<?php echo $_smarty_tpl->tpl_vars['myListing']->value['FeedListingID'];?>
' type='hidden' name='TestimonialID' value='<?php echo $_smarty_tpl->getVariable('testimonialID')->value;?>
' />
										<input form='Remove<?php echo $_smarty_tpl->tpl_vars['myListing']->value['FeedListingID'];?>
' type='hidden' name='ListingType' value='<?php echo $_smarty_tpl->getVariable('listingType')->value;?>
' />
										<input form='Remove<?php echo $_smarty_tpl->tpl_vars['myListing']->value['FeedListingID'];?>
' type='hidden' name='FeedListingID' value='<?php echo $_smarty_tpl->tpl_vars['myListing']->value['FeedListingID'];?>
' />
										<input form='Remove<?php echo $_smarty_tpl->tpl_vars['myListing']->value['FeedListingID'];?>
' type='submit' class='btn btn-danger removeButton' value='remove' />
									</form>
								</div>
							</div>
						</div><!--/section list-->
						<?php }} ?>
					</div><!--/section wrap-->
				</div>
			</div><!--/included in section-->
		</div><!--/inner listing list-->
	</div><!--/content box-->
</div>