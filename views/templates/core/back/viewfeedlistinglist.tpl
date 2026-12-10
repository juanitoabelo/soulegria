{strip}

	<div class='row mgt10 mgb20'>
		<div class='{$Columns12} clearfix'>
			<hr class='mgt20 mgb20' />
			<h3 id='mn-subhd-h3' class='fntsz21 mgb10'>Section List
				{$TipAdminSectionChoose}
			</h3>
		</div>
		<!--Content Box-->
		<div class='content-box-content {$Columns12}' id='FeedListingList'>
			<!--Inner Listing List-->
			<div id='InnerListingList'>
			
				<!--Section Dropdown List-->
				<div class='row'>
					<div class='{$Columns12} clearfix'>
						<form class='form form-inline' id='AddFeedListing' name='AddFeedListing'>
							<input form='AddFeedListing' type='hidden' id='Action' name='Action' value='add' />
							<input form='AddFeedListing' type='hidden' name='ArticleID' value='{$articleID}' />
							<input form='AddFeedListing' type='hidden' name='TopicID' value='{$topicID}' />
							<input form='AddFeedListing' type='hidden' name='ListingID' value='{$listingID}' />
							<input form='AddFeedListing' type='hidden' name='TestimonialID' value='{$testimonialID}' />
							<input form='AddFeedListing' type='hidden' name='ListingType' value='{$listingType}' />
							<select form='AddFeedListing' class='form-control form-inline mgt5 mgb5 mgr8 wdtp35' name='FeedID'>
								<option value='0'>--Select Section--</option>
								{foreach from=$feedList item=myFeed}
									{if $myFeed.FeedID neq 3}
									<option value='{$myFeed.FeedID}'>{$myFeed.FeedName}</option>
									{/if}
								{/foreach}
							</select>
							<input form='AddFeedListing' type='button' class='btn btn-default mgt5 mgb5' onclick='return doHelper("AddFeedListing","FeedListing","FeedListingList",1,"InnerListingList",0);' value='add to section' />
						</form>
					</div>
				</div><!--/section dropdown-->
				
				<!--Included in Section-->
				<div class='row'>
					<div class='{$UserFormColumns} pdl0'>
						<!--Section Wrap-->
						<div class='sectionWrap'>
							<div class='sectionIncludes'>Page is included in Section(s) below:</div>
							{foreach from=$feedListingList item=myListing}
							<!--Section List-->
							<div class='{$Columns12} pdl0 pdr0'>
								<div class='sectionIncluded'>
									<div class='{$Columns8} bg-trans pdl0 pdr0'>
										<a class="clr-primary" href="{$FullUrlNoSlash}/Feed/{$myListing.Feed.FeedName|replace:' ':'-'}/" title="Preview {$myListing.Feed.FeedName} Feed Page" target="_blank">{$myListing.Feed.FeedName}</a>
									</div>
									<div class='{$Columns4} bg-trans pdl0 pdr0'>
										<form class='form form-inline disp-ib' id='Remove{$myListing.FeedListingID}' name='Remove{$myListing.FeedListingID}' onsubmit='return doHelper("Remove{$myListing.FeedListingID}","FeedListing","FeedListingList",1,"InnerListingList",0);'>
											<input form='Remove{$myListing.FeedListingID}' type='hidden' id='Action' name='Action' value='remove' />
											<input form='Remove{$myListing.FeedListingID}' type='hidden' name='ArticleID' value='{$articleID}' />
											<input form='Remove{$myListing.FeedListingID}' type='hidden' name='TopicID' value='{$topicID}' />
											<input form='Remove{$myListing.FeedListingID}' type='hidden' name='ListingID' value='{$listingID}' />
											<input form='Remove{$myListing.FeedListingID}' type='hidden' name='TestimonialID' value='{$testimonialID}' />
											<input form='Remove{$myListing.FeedListingID}' type='hidden' name='ListingType' value='{$listingType}' />
											<input form='Remove{$myListing.FeedListingID}' type='hidden' name='FeedListingID' value='{$myListing.FeedListingID}' />
											<input form='Remove{$myListing.FeedListingID}' type='submit' class='btn btn-danger removeButton' value='remove' />
										</form>
									</div>
								</div>
							</div><!--/section list-->
							{/foreach}
						</div><!--/section wrap-->
					</div>
				</div><!--/included in section-->
			</div><!--/inner listing list-->
		</div><!--/content box-->
	</div>
{/strip}