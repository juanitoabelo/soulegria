<div class='row mgb30'>
	<div class='{$Columns12} clearfix'>
		<hr class='mgt20 mgb20' />
		<h3 id='mn-subhd-h3' class='fntsz21 mgb10'>Topic List
			{$TipAdminSectionChoose}
		</h3>
	</div>

	<!--Content Box-->
	<div class='content-box-content {$Columns12}' id='TopicGroupListingList'>
		<!--Inner Listing List-->
		<div id='InnerTopicGroupListingList'>

			<!--Section Dropdown List-->
			<div class='row'>
				<div class='{$Columns12} clearfix'>
					<form class='form form-inline' id='AddTopicGroupListing' name='AddTopicGroupListing'>
						<input form='AddTopicGroupListing' type='hidden' id='Action' name='Action' value='addgroup' />
						<input form='AddTopicGroupListing' type='hidden' name='ArticleID' value='{$articleID}' />
						<input form='AddTopicGroupListing' type='hidden' name='TopicID' value='{$topicID}' />
						<input form='AddTopicGroupListing' type='hidden' name='ListingID' value='{$listingID}' />
						<input form='AddTopicGroupListing' type='hidden' name='TestimonialID' value='{$testimonialID}' />
						<input form='AddTopicGroupListing' type='hidden' name='ListingType' value='{$listingType}' />
						<select form='AddTopicGroupListing' class='form-control form-inline mgt5 mgb5 mgr8 wdtp35' name='SearchTopicGroupID'>
							<option value='0'>--Select Topic--</option>
							{foreach from=$topicGroupList item=myTopic}
							<option value='{$myTopic.TopicGroupID}'>{$myTopic.GroupName}</option>
							{/foreach}
						</select>
						<input form='AddTopicGroupListing' type='button' class='btn btn-default mgt5 mgb5' onclick='return doHelper("AddTopicGroupListing","TopicListing","TopicGroupListingList",1,"InnerTopicGroupListingList",0);' value='add to topic' />
					</form>
				</div>
			</div><!--/section dropdown-->

			<!--Included in Section-->
			<div class='row'>
				<div class='{$UserFormColumns} pdl0'>
					<!--Section Wrap-->
					<div class='sectionWrap'>
						<div class='sectionIncludes'>Page is Included in Topic(s) below:</div>
						{foreach from=$topicListingList item=myListing}
						{if $myListing.TopicGroupID > 0}
						<!--Section List-->
						<div class='{$Columns12} pdl0 pdr0'>
							<div class='sectionIncluded'>
								<div class='{$Columns8} bg-trans pdl0 pdr0'>
									{$myListing.TopicGroup.GroupName}
								</div>
								<div class='{$Columns4} bg-trans pdl0 pdr0'>
									<form class='form form-inline disp-ib' id='RemoveTG{$myListing.TopicListingID}' name='Remove{$myListingTG.TopicListingID}' onsubmit='return doHelper("RemoveTG{$myListing.TopicListingID}","TopicListing","TopicGroupListingList",1,"InnerTopicGroupListingList",0);'>
										<input form='RemoveTG{$myListing.TopicListingID}' type='hidden' id='Action' name='Action' value='removegroup' />
										<input form='RemoveTG{$myListing.TopicListingID}' type='hidden' name='ArticleID' value='{$articleID}' />
										<input form='RemoveTG{$myListing.TopicListingID}' type='hidden' name='TopicID' value='{$topicID}' />
										<input form='RemoveTG{$myListing.TopicListingID}' type='hidden' name='ListingID' value='{$listingID}' />
										<input form='RemoveTG{$myListing.TopicListingID}' type='hidden' name='TestimonialID' value='{$testimonialID}' />
										<input form='RemoveTG{$myListing.TopicListingID}' type='hidden' name='ListingType' value='{$listingType}' />
										<input form='RemoveTG{$myListing.TopicListingID}' type='hidden' name='TopicListingID' value='{$myListing.TopicListingID}' />
										<input form='RemoveTG{$myListing.TopicListingID}' type='submit' class='btn btn-danger removeButton' value='remove' />
									</form>
								</div>
							</div>
						</div><!--/section list-->
            {/if}
						{/foreach}
					</div><!--/section wrap-->
				</div>
			</div><!--/included in section-->
		</div><!--/inner listing list-->
	</div><!--/content box-->
</div>