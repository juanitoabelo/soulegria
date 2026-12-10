<?php /* Smarty version Smarty3-RC3, created on 2024-08-07 16:17:41
         compiled from "/var/www/html/soulegria/views/templates//core/back/viewtopiclistinglist.tpl" */ ?>
<?php /*%%SmartyHeaderCode:191828875566b3f2857bfb45-46659043%%*/if(!defined('SMARTY_DIR')) exit('no direct access allowed');
$_smarty_tpl->decodeProperties(array (
  'file_dependency' => 
  array (
    'ca3f8892de4f3e46ec91decfd08b5a23b60da7c0' => 
    array (
      0 => '/var/www/html/soulegria/views/templates//core/back/viewtopiclistinglist.tpl',
      1 => 1696912408,
    ),
  ),
  'nocache_hash' => '191828875566b3f2857bfb45-46659043',
  'function' => 
  array (
  ),
  'has_nocache_code' => false,
)); /*/%%SmartyHeaderCode%%*/?>
<div class='row mgb30'>
	<div class='<?php echo $_smarty_tpl->getVariable('Columns12')->value;?>
 clearfix'>
		<hr class='mgt20 mgb20' />
		<h3 id='mn-subhd-h3' class='fntsz21 mgb10'>SubTopic List
			<?php echo $_smarty_tpl->getVariable('TipAdminSectionChoose')->value;?>

		</h3>
	</div>
  
	<!--Content Box-->
	<div class='content-box-content <?php echo $_smarty_tpl->getVariable('Columns12')->value;?>
' id='TopicListingList'>
		<!--Inner Listing List-->
		<div id='InnerTopicListingList'>
    
			<!--Section Dropdown List-->
			<div class='row'>
				<div class='<?php echo $_smarty_tpl->getVariable('Columns12')->value;?>
 clearfix'>
					<form class='form form-inline' id='AddTopicListing' name='AddTopicListing'>
						<input form='AddTopicListing' type='hidden' id='Action' name='Action' value='add' />
						<input form='AddTopicListing' type='hidden' name='ArticleID' value='<?php echo $_smarty_tpl->getVariable('articleID')->value;?>
' />
						<input form='AddTopicListing' type='hidden' name='TopicID' value='<?php echo $_smarty_tpl->getVariable('topicID')->value;?>
' />
						<input form='AddTopicListing' type='hidden' name='ListingID' value='<?php echo $_smarty_tpl->getVariable('listingID')->value;?>
' />
						<input form='AddTopicListing' type='hidden' name='TestimonialID' value='<?php echo $_smarty_tpl->getVariable('testimonialID')->value;?>
' />
						<input form='AddTopicListing' type='hidden' name='ListingType' value='<?php echo $_smarty_tpl->getVariable('listingType')->value;?>
' />
						<select form='AddTopicListing' class='form-control form-inline mgt5 mgb5 mgr8 wdtp35' name='SearchTopicID'>
							<option value='0'>--Select SubTopic--</option>
							<?php  $_smarty_tpl->tpl_vars['myTopic'] = new Smarty_Variable;
 $_from = $_smarty_tpl->getVariable('topicList')->value; if (!is_array($_from) && !is_object($_from)) { settype($_from, 'array');}
if (count($_from) > 0){
    foreach ($_from as $_smarty_tpl->tpl_vars['myTopic']->key => $_smarty_tpl->tpl_vars['myTopic']->value){
?>
							<option value='<?php echo $_smarty_tpl->tpl_vars['myTopic']->value['SearchTopicID'];?>
'><?php echo $_smarty_tpl->tpl_vars['myTopic']->value['TopicName'];?>
</option>
							<?php }} ?>
						</select>
						<input form='AddTopicListing' type='button' class='btn btn-default mgt5 mgb5' onclick='return doHelper("AddTopicListing","TopicListing","TopicListingList",1,"InnerTopicListingList",0);' value='add to subtopic' />
					</form>
				</div>
			</div><!--/section dropdown-->
      
			<!--Included in Section-->
			<div class='row'>
				<div class='<?php echo $_smarty_tpl->getVariable('UserFormColumns')->value;?>
 pdl0'>
					<!--Section Wrap-->
					<div class='sectionWrap'>
						<div class='sectionIncludes'>Page is Included in SubTopic(s) below:</div>
						<?php  $_smarty_tpl->tpl_vars['myListing'] = new Smarty_Variable;
 $_from = $_smarty_tpl->getVariable('topicListingList')->value; if (!is_array($_from) && !is_object($_from)) { settype($_from, 'array');}
if (count($_from) > 0){
    foreach ($_from as $_smarty_tpl->tpl_vars['myListing']->key => $_smarty_tpl->tpl_vars['myListing']->value){
?>
            <?php if ($_smarty_tpl->tpl_vars['myListing']->value['TopicID']>0){?>
						<!--Section List-->
						<div class='<?php echo $_smarty_tpl->getVariable('Columns12')->value;?>
 pdl0 pdr0'>
							<div class='sectionIncluded'>
								<div class='<?php echo $_smarty_tpl->getVariable('Columns8')->value;?>
 bg-trans pdl0 pdr0'>
									<?php echo $_smarty_tpl->tpl_vars['myListing']->value['Topic']['TopicName'];?>

								</div>
								<div class='<?php echo $_smarty_tpl->getVariable('Columns4')->value;?>
 bg-trans pdl0 pdr0'>
									<form class='form form-inline disp-ib' id='RemoveT<?php echo $_smarty_tpl->tpl_vars['myListing']->value['TopicListingID'];?>
' name='RemoveT<?php echo $_smarty_tpl->tpl_vars['myListing']->value['TopicListingID'];?>
' onsubmit='return doHelper("RemoveT<?php echo $_smarty_tpl->tpl_vars['myListing']->value['TopicListingID'];?>
","TopicListing","TopicListingList",1,"InnerTopicListingList",0);'>
										<input form='RemoveT<?php echo $_smarty_tpl->tpl_vars['myListing']->value['TopicListingID'];?>
' type='hidden' id='Action' name='Action' value='remove' />
										<input form='RemoveT<?php echo $_smarty_tpl->tpl_vars['myListing']->value['TopicListingID'];?>
' type='hidden' name='ArticleID' value='<?php echo $_smarty_tpl->getVariable('articleID')->value;?>
' />
										<input form='RemoveT<?php echo $_smarty_tpl->tpl_vars['myListing']->value['TopicListingID'];?>
' type='hidden' name='TopicID' value='<?php echo $_smarty_tpl->getVariable('topicID')->value;?>
' />
										<input form='RemoveT<?php echo $_smarty_tpl->tpl_vars['myListing']->value['TopicListingID'];?>
' type='hidden' name='ListingID' value='<?php echo $_smarty_tpl->getVariable('listingID')->value;?>
' />
										<input form='RemoveT<?php echo $_smarty_tpl->tpl_vars['myListing']->value['TopicListingID'];?>
' type='hidden' name='TestimonialID' value='<?php echo $_smarty_tpl->getVariable('testimonialID')->value;?>
' />
										<input form='RemoveT<?php echo $_smarty_tpl->tpl_vars['myListing']->value['TopicListingID'];?>
' type='hidden' name='ListingType' value='<?php echo $_smarty_tpl->getVariable('listingType')->value;?>
' />
										<input form='RemoveT<?php echo $_smarty_tpl->tpl_vars['myListing']->value['TopicListingID'];?>
' type='hidden' name='TopicListingID' value='<?php echo $_smarty_tpl->tpl_vars['myListing']->value['TopicListingID'];?>
' />
										<input form='RemoveT<?php echo $_smarty_tpl->tpl_vars['myListing']->value['TopicListingID'];?>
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