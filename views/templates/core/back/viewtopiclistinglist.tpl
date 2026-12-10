<div class='row mgb30'>
	<div class='{$Columns12} clearfix'>
		<hr class='mgt20 mgb20' />
		<h3 id='mn-subhd-h3' class='fntsz21 mgb10'>SubTopic List
			{$TipAdminSectionChoose}
		</h3>
	</div>
  
	<!--Content Box-->
	<div class='content-box-content {$Columns12}' id='TopicListingList'>
		<!--Inner Listing List-->
		<div id='InnerTopicListingList'>
    
			<!--Section Dropdown List-->
			<div class='row'>
				<div class='{$Columns12} clearfix'>
					<form class='form form-inline' id='AddTopicListing' name='AddTopicListing'>
						<input form='AddTopicListing' type='hidden' id='Action' name='Action' value='add' />
						<input form='AddTopicListing' type='hidden' name='ArticleID' value='{$articleID}' />
						<input form='AddTopicListing' type='hidden' name='TopicID' value='{$topicID}' />
						<input form='AddTopicListing' type='hidden' name='ListingID' value='{$listingID}' />
						<input form='AddTopicListing' type='hidden' name='TestimonialID' value='{$testimonialID}' />
						<input form='AddTopicListing' type='hidden' name='ListingType' value='{$listingType}' />
						<select form='AddTopicListing' class='form-control form-inline mgt5 mgb5 mgr8 wdtp35' name='SearchTopicID'>
							<option value='0'>--Select SubTopic--</option>
							{foreach from=$topicList item=myTopic}
							<option value='{$myTopic.SearchTopicID}'>{$myTopic.TopicName}</option>
							{/foreach}
						</select>
						<input form='AddTopicListing' type='button' class='btn btn-default mgt5 mgb5' onclick='return doHelper("AddTopicListing","TopicListing","TopicListingList",1,"InnerTopicListingList",0);' value='add to subtopic' />
					</form>
				</div>
			</div><!--/section dropdown-->
      
			<!--Included in Section-->
			<div class='row'>
				<div class='{$UserFormColumns} pdl0'>
					<!--Section Wrap-->
					<div class='sectionWrap'>
						<div class='sectionIncludes'>Page is Included in SubTopic(s) below:</div>
						{foreach from=$topicListingList item=myListing}
            {if $myListing.TopicID > 0}
						<!--Section List-->
						<div class='{$Columns12} pdl0 pdr0'>
							<div class='sectionIncluded'>
								<div class='{$Columns8} bg-trans pdl0 pdr0'>
									{$myListing.Topic.TopicName}
								</div>
								<div class='{$Columns4} bg-trans pdl0 pdr0'>
									<form class='form form-inline disp-ib' id='RemoveT{$myListing.TopicListingID}' name='RemoveT{$myListing.TopicListingID}' onsubmit='return doHelper("RemoveT{$myListing.TopicListingID}","TopicListing","TopicListingList",1,"InnerTopicListingList",0);'>
										<input form='RemoveT{$myListing.TopicListingID}' type='hidden' id='Action' name='Action' value='remove' />
										<input form='RemoveT{$myListing.TopicListingID}' type='hidden' name='ArticleID' value='{$articleID}' />
										<input form='RemoveT{$myListing.TopicListingID}' type='hidden' name='TopicID' value='{$topicID}' />
										<input form='RemoveT{$myListing.TopicListingID}' type='hidden' name='ListingID' value='{$listingID}' />
										<input form='RemoveT{$myListing.TopicListingID}' type='hidden' name='TestimonialID' value='{$testimonialID}' />
										<input form='RemoveT{$myListing.TopicListingID}' type='hidden' name='ListingType' value='{$listingType}' />
										<input form='RemoveT{$myListing.TopicListingID}' type='hidden' name='TopicListingID' value='{$myListing.TopicListingID}' />
										<input form='RemoveT{$myListing.TopicListingID}' type='submit' class='btn btn-danger removeButton' value='remove' />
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