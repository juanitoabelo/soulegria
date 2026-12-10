<?php /* Smarty version Smarty3-RC3, created on 2024-08-07 16:17:41
         compiled from "/var/www/html/soulegria/views/templates//core/back/viewtopicgrouplistinglist.tpl" */ ?>
<?php /*%%SmartyHeaderCode:18960370566b3f2857d8752-23317057%%*/if(!defined('SMARTY_DIR')) exit('no direct access allowed');
$_smarty_tpl->decodeProperties(array (
  'file_dependency' => 
  array (
    'c4c84b9ba4ab1c153e4a39683b36cedb390a18eb' => 
    array (
      0 => '/var/www/html/soulegria/views/templates//core/back/viewtopicgrouplistinglist.tpl',
      1 => 1696912374,
    ),
  ),
  'nocache_hash' => '18960370566b3f2857d8752-23317057',
  'function' => 
  array (
  ),
  'has_nocache_code' => false,
)); /*/%%SmartyHeaderCode%%*/?>
<div class='row mgb30'>
	<div class='<?php echo $_smarty_tpl->getVariable('Columns12')->value;?>
 clearfix'>
		<hr class='mgt20 mgb20' />
		<h3 id='mn-subhd-h3' class='fntsz21 mgb10'>Topic List
			<?php echo $_smarty_tpl->getVariable('TipAdminSectionChoose')->value;?>

		</h3>
	</div>

	<!--Content Box-->
	<div class='content-box-content <?php echo $_smarty_tpl->getVariable('Columns12')->value;?>
' id='TopicGroupListingList'>
		<!--Inner Listing List-->
		<div id='InnerTopicGroupListingList'>

			<!--Section Dropdown List-->
			<div class='row'>
				<div class='<?php echo $_smarty_tpl->getVariable('Columns12')->value;?>
 clearfix'>
					<form class='form form-inline' id='AddTopicGroupListing' name='AddTopicGroupListing'>
						<input form='AddTopicGroupListing' type='hidden' id='Action' name='Action' value='addgroup' />
						<input form='AddTopicGroupListing' type='hidden' name='ArticleID' value='<?php echo $_smarty_tpl->getVariable('articleID')->value;?>
' />
						<input form='AddTopicGroupListing' type='hidden' name='TopicID' value='<?php echo $_smarty_tpl->getVariable('topicID')->value;?>
' />
						<input form='AddTopicGroupListing' type='hidden' name='ListingID' value='<?php echo $_smarty_tpl->getVariable('listingID')->value;?>
' />
						<input form='AddTopicGroupListing' type='hidden' name='TestimonialID' value='<?php echo $_smarty_tpl->getVariable('testimonialID')->value;?>
' />
						<input form='AddTopicGroupListing' type='hidden' name='ListingType' value='<?php echo $_smarty_tpl->getVariable('listingType')->value;?>
' />
						<select form='AddTopicGroupListing' class='form-control form-inline mgt5 mgb5 mgr8 wdtp35' name='SearchTopicGroupID'>
							<option value='0'>--Select Topic--</option>
							<?php  $_smarty_tpl->tpl_vars['myTopic'] = new Smarty_Variable;
 $_from = $_smarty_tpl->getVariable('topicGroupList')->value; if (!is_array($_from) && !is_object($_from)) { settype($_from, 'array');}
if (count($_from) > 0){
    foreach ($_from as $_smarty_tpl->tpl_vars['myTopic']->key => $_smarty_tpl->tpl_vars['myTopic']->value){
?>
							<option value='<?php echo $_smarty_tpl->tpl_vars['myTopic']->value['TopicGroupID'];?>
'><?php echo $_smarty_tpl->tpl_vars['myTopic']->value['GroupName'];?>
</option>
							<?php }} ?>
						</select>
						<input form='AddTopicGroupListing' type='button' class='btn btn-default mgt5 mgb5' onclick='return doHelper("AddTopicGroupListing","TopicListing","TopicGroupListingList",1,"InnerTopicGroupListingList",0);' value='add to topic' />
					</form>
				</div>
			</div><!--/section dropdown-->

			<!--Included in Section-->
			<div class='row'>
				<div class='<?php echo $_smarty_tpl->getVariable('UserFormColumns')->value;?>
 pdl0'>
					<!--Section Wrap-->
					<div class='sectionWrap'>
						<div class='sectionIncludes'>Page is Included in Topic(s) below:</div>
						<?php  $_smarty_tpl->tpl_vars['myListing'] = new Smarty_Variable;
 $_from = $_smarty_tpl->getVariable('topicListingList')->value; if (!is_array($_from) && !is_object($_from)) { settype($_from, 'array');}
if (count($_from) > 0){
    foreach ($_from as $_smarty_tpl->tpl_vars['myListing']->key => $_smarty_tpl->tpl_vars['myListing']->value){
?>
						<?php if ($_smarty_tpl->tpl_vars['myListing']->value['TopicGroupID']>0){?>
						<!--Section List-->
						<div class='<?php echo $_smarty_tpl->getVariable('Columns12')->value;?>
 pdl0 pdr0'>
							<div class='sectionIncluded'>
								<div class='<?php echo $_smarty_tpl->getVariable('Columns8')->value;?>
 bg-trans pdl0 pdr0'>
									<?php echo $_smarty_tpl->tpl_vars['myListing']->value['TopicGroup']['GroupName'];?>

								</div>
								<div class='<?php echo $_smarty_tpl->getVariable('Columns4')->value;?>
 bg-trans pdl0 pdr0'>
									<form class='form form-inline disp-ib' id='RemoveTG<?php echo $_smarty_tpl->tpl_vars['myListing']->value['TopicListingID'];?>
' name='Remove<?php echo $_smarty_tpl->getVariable('myListingTG')->value['TopicListingID'];?>
' onsubmit='return doHelper("RemoveTG<?php echo $_smarty_tpl->tpl_vars['myListing']->value['TopicListingID'];?>
","TopicListing","TopicGroupListingList",1,"InnerTopicGroupListingList",0);'>
										<input form='RemoveTG<?php echo $_smarty_tpl->tpl_vars['myListing']->value['TopicListingID'];?>
' type='hidden' id='Action' name='Action' value='removegroup' />
										<input form='RemoveTG<?php echo $_smarty_tpl->tpl_vars['myListing']->value['TopicListingID'];?>
' type='hidden' name='ArticleID' value='<?php echo $_smarty_tpl->getVariable('articleID')->value;?>
' />
										<input form='RemoveTG<?php echo $_smarty_tpl->tpl_vars['myListing']->value['TopicListingID'];?>
' type='hidden' name='TopicID' value='<?php echo $_smarty_tpl->getVariable('topicID')->value;?>
' />
										<input form='RemoveTG<?php echo $_smarty_tpl->tpl_vars['myListing']->value['TopicListingID'];?>
' type='hidden' name='ListingID' value='<?php echo $_smarty_tpl->getVariable('listingID')->value;?>
' />
										<input form='RemoveTG<?php echo $_smarty_tpl->tpl_vars['myListing']->value['TopicListingID'];?>
' type='hidden' name='TestimonialID' value='<?php echo $_smarty_tpl->getVariable('testimonialID')->value;?>
' />
										<input form='RemoveTG<?php echo $_smarty_tpl->tpl_vars['myListing']->value['TopicListingID'];?>
' type='hidden' name='ListingType' value='<?php echo $_smarty_tpl->getVariable('listingType')->value;?>
' />
										<input form='RemoveTG<?php echo $_smarty_tpl->tpl_vars['myListing']->value['TopicListingID'];?>
' type='hidden' name='TopicListingID' value='<?php echo $_smarty_tpl->tpl_vars['myListing']->value['TopicListingID'];?>
' />
										<input form='RemoveTG<?php echo $_smarty_tpl->tpl_vars['myListing']->value['TopicListingID'];?>
' type='submit' class='btn btn-danger removeButton' value='remove' />
									</form>
								</div>
							</div>
						</div><!--/section list-->
            <?php }?>
						<?php }} ?>
					</div><!--/section wrap-->
				</div>
			</div><!--/included in section-->
		</div><!--/inner listing list-->
	</div><!--/content box-->
</div>