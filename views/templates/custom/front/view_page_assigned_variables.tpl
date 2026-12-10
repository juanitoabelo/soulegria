
{*<!--======================================
	# Global Variables ...
	# Home Page Variables ...
	# Foundation Page Variables ...
	# Article Page Variables ...
	# Geocategory Page Variables ...
	# Topic (Group) Page Variables ...
	# Subtopic Page Variables ...
	# Feed/Author Feed/Tag Page Variables ...
	# Author Page Variables ...
	# Listing/Landing Page Variables ...
	# Staff Page Variables ...
	# Contact Page Variables ...
	# PreApp Page Variables ...
======================================-->*}

{*<!-- GLOBAL ASSIGNED VARIABLES -->*}
{assign var="FacebookURL" value="$SocMedFacebookFull" scope=root}
{assign var="TwitterURL" value=$SocMedTwitterFull scope=root}
{assign var="InstagramURL" value=$SocMedInstagram scope=root}
{assign var="YouTubeURL" value=$SocMedYouTube scope=root}
{assign var="PinterestURL" value=$SocMedPinterest scope=root}
{assign var="LinkedinURL" value=$SocMedLinkedin scope=root}

{*<!-- HOME PAGE ASSIGNED VARIABLES -->*}
{if $HomePage neq ''}
	{assign var="pagetype" value=$HomePage scope=root}
	{assign var="pageTitle" value=$pageDetails.PageTitle scope=root}
	{assign var="featuredImage" value=$pageDetails.HeadImage|default:{$ImgPlaceholder} scope=root}
	{assign var="pageDescription" value=$pageDetails.MetaDesc|replace:'"':'&quot;'|default:{$pageDetails.PageHTML|strip|strip_tags:false|truncate:160} scope=root}
	{assign var="modifiedDate" value=$pageDetails.ModifiedDate|date_format:'%Y-%m-%d' scope=root}
{/if}{*<!-- /$HomePage -->*}

{*<!-- FOUNDATION PAGE ASSIGNED VARIABLES -->*}
{if $FoundationPage neq ''}
	{assign var="pagetype" value=$FoundationPage scope=root}
	{assign var="pageID" value=$pageDetails.PageID scope=root}
	{assign var="pageTitle" value=$pageDetails.PageTitle scope=root}
	{assign var="pageSubtitle" value=$pageDetails.HeadText1|strip|truncate:38 scope=root}
	{assign var="domainKey" value=$pageDetails.DomainKey scope=root}
	{assign var="modifiedDate" value=$pageDetails.ModifiedDate|relative_date scope=root}
	{assign var="postDateMarkup" value=$pageDetails.CreatedDate|date_format:'%Y-%m-%d' scope=root}
	{assign var="modifiedDateMarkup" value=$pageDetails.ModifiedDate|date_format:'%Y-%m-%d' scope=root}
	{assign var="featuredImage" value=$pageDetails.HeadImage|default:{$ImgPlaceholder} scope=root}
	{assign var="pageDescription" value=$pageDetails.MetaDesc|replace:'"':'&quot;'|default:{$pageDetails.PageHTML|strip|strip_tags:false|truncate:160} scope=root}
	{assign var="pageContent1" value=$pageDetails.PageHTML scope=root}
	{assign var="pageContent2" value=$pageDetails.Block2 scope=root}
	{assign var="ctaStatement" value=$pageDetails.HeadText2|strip|truncate:76 scope=root}
	{assign var="ctaButtonText" value=$pageDetails.Block3|strip|truncate:22:'' scope=root}
	{assign var="ctaButtonURL" value=$pageDetails.Block4 scope=root}
	{assign var="sidebarRight" value=$pageDetails.RightContent scope=root}
{/if}{*<!-- /$FoundationPage -->*}

{*<!-- ARTICLE PAGE ASSIGNED VARIABLES -->*}
{if $ArticlePage neq ''}
	{assign var="pagetype" value=$ArticlePage scope=root}
	{assign var="currentName" value=$articleDetails.ArticleTitle scope=root}
	{assign var="pageID" value=$articleDetails.SearchArticleID scope=root}
	{assign var="pageTitle" value=$articleDetails.ArticleTitle scope=root}
	{assign var="domainKey" value=$articleDetails.DomainKey scope=root}
	{assign var="postDate" value=$articleDetails.PostDate|date_format:'%b %d, %Y' scope=root}
	{assign var="modifiedDate" value=$articleDetails.ModDate|relative_date scope=root}
	{assign var="postDateMarkup" value=$articleDetails.PostDate|date_format:'%Y-%m-%d' scope=root}
	{assign var="modifiedDateMarkup" value=$articleDetails.ModDate|date_format:'%Y-%m-%d' scope=root}
	{assign var="featuredImage" value=$articleDetails.FeedImage|default:{$ImgPlaceholder} scope=root}
	{assign var="pageDescription" value=$articleDetails.MetaDesc|replace:'"':'&quot;'|default:{$articleDetails.ArticleText|strip|strip_tags:false|truncate:160} scope=root}
	{assign var="pageContent" value=$articleDetails.ArticleText scope=root}
	{assign var="pageContent2" value=$articleDetails.Page2 scope=root}
	{assign var="approved" value=$articleDetails.IsApproved scope=root}
	{assign var="rejected" value=$articleDetails.IsRejected scope=root}
	{assign var="authorName" value="{$authorDetails.FirstName|default:'Admin'} {$authorDetails.LastName|default:'User'}" scope=root}
	{assign var="authorURL" value=$authorDetails.AuthorURL|default:'/Author/Admin-User-99/' scope=root}
	{assign var="authorImage" value=$authorDetails.ImageURL|default:'/img/staff-avatar.svg' scope=root}
	{assign var="authorJobTitle" value=$authorDetails.JobTitle|default:'Content writer' scope=root}
	{assign var="authorBio" value=$authorDetails.AuthorBio|strip_tags:false|strip scope=root}
	{assign var="articleSection" value=$feedDetails.FeedName scope=root}
{/if}{*<!-- /$ArticlePage -->*}

{*<!-- GEOCATEGORY PAGE ASSIGNED VARIABLES -->*}
{if $GeocatPage neq ''}
	{assign var="pagetype" value="Geocategory{if $region neq ''} $region{/if} Page" scope=root}
	{assign var="currentName" value=$c scope=root}
	{assign var="pageID" value=$catID scope=root}
	{assign var="pageTitle" value=$c scope=root}
	{assign var="domainKey" value=$catDK scope=root}
	{assign var="pageDescription" value=$cdesc|strip|strip_tags:false|replace:'"':'&quot;'|truncate:160 scope=root}
	{assign var="featuredImage" value=$seoImageUrl|default:{$ImgPlaceholder} scope=root}
	{assign var="parentPage" value=$showStates scope=root}
	{assign var="pageContentAll" value=$cdesc scope=root}
	{assign var="statePage" value=$showCities scope=root}
	{assign var="pageContentState" value=$cdescs scope=root}
	{assign var="cityPage" value="{if ($showStates eq '') and $showCities eq ''}1{else}{/if}" scope=root}
	{assign var="pageContentCity" value=$cdescc scope=root}
	{assign var="pageContentRegion1" value=$rcustom1 scope=root}
	{assign var="pageContentRegion2" value=$rcustom2 scope=root}
	{assign var="regionID" value=$myCurrentRegion.RegionID scope=root}
	{assign var="regionDomainKey" value=$myCurrentRegion.DomainKey scope=root}
	{assign var="regionStateAbbrev" value=$myCurrentRegion.RegionState scope=root}
	{assign var="regionCityOnly" value=$myCurrentRegion.RegionCity scope=root}
	{assign var="regionArea" value=$myCurrentRegion.RegionStatePart scope=root}
{/if}{*<!-- /$GeocatPage -->*}

{*<!-- TOPIC (GROUP) PAGE ASSIGNED VARIABLES -->*}
{if $TopicPage neq ''}
	{assign var="pagetype" value=$TopicPage scope=root}
	{assign var="pageID" value=$groupDetails.TopicGroupID scope=root}
	{assign var="pageTitle" value=$groupDetails.GroupName scope=root}
	{assign var="domainKey" value=$groupDetails.DomainKey scope=root}
	{assign var="postDate" value=$groupDetails.PostDate|date_format:'%b %d, %Y' scope=root}
	{assign var="modifiedDate" value=$groupDetails.ModDate|relative_date scope=root}
	{assign var="postDateMarkup" value=$groupDetails.PostDate|date_format:'%Y-%m-%d' scope=root}
	{assign var="modifiedDateMarkup" value=$groupDetails.ModDate|date_format:'%Y-%m-%d' scope=root}
	{assign var="featuredImage" value=$groupDetails.FeedImage|default:{$ImgPlaceholder} scope=root}
	{assign var="authorName" value="{$authorDetails.FirstName|default:'Admin'} {$authorDetails.LastName|default:'User'}" scope=root}
	{assign var="authorURL" value=$authorDetails.AuthorURL|default:'/Author/Admin-User-99/' scope=root}
	{assign var="authorImage" value=$authorDetails.ImageURL|default:'/img/staff-avatar.svg' scope=root}
	{assign var="pageDescription" value=$groupDetails.GroupDesc|strip|strip_tags:false|replace:'"':'&quot;'|truncate:160 scope=root}
	{assign var="pageContent1" value=$groupDetails.GroupDesc scope=root}
	{assign var="pageContent2" value=$groupDetails.Section2 scope=root}
	{assign var="pageContent3" value=$groupDetails.Section3 scope=root}
	{assign var="pageContent4" value=$groupDetails.Section4 scope=root}
	{assign var="pageContent5" value=$groupDetails.Section5 scope=root}
{/if}{*<!-- /$TopicPage -->*}

{*<!-- SUBTOPIC PAGE ASSIGNED VARIABLES -->*}
{if $SubtopicPage neq ''}
	{assign var="pagetype" value=$SubtopicPage scope=root}
	{assign var="currentName" value=$topicDetails.TopicName scope=root}
	{assign var="pageID" value=$topicDetails.SearchTopicID scope=root}
	{assign var="pageTitle" value=$topicDetails.TopicName scope=root}
	{assign var="pageURL" value=$baseURL scope=root}
	{assign var="postDate" value=$topicDetails.PostDate|date_format:'%b %d, %Y' scope=root}
	{assign var="modifiedDate" value=$topicDetails.ModDate|relative_date scope=root}
	{assign var="postDateMarkup" value=$topicDetails.PostDate|date_format:'%Y-%m-%d' scope=root}
	{assign var="modifiedDateMarkup" value=$topicDetails.ModDate|date_format:'%Y-%m-%d' scope=root}
	{assign var="authorName" value="{$authorDetails.FirstName|default:'Admin'} {$authorDetails.LastName|default:'User'}" scope=root}
	{assign var="authorURL" value=$authorDetails.AuthorURL|default:'/Author/Admin-User-99/' scope=root}
	{assign var="featuredImage" value=$topicDetails.FeedImage|default:{$ImgPlaceholder} scope=root}
	{assign var="pageDescription" value=$topicDetails.TopicDesc|replace:'"':'&quot;'|strip|strip_tags:false|truncate:160 scope=root}
	{assign var="pageContent" value=$topicDetails.TopicDesc scope=root}
{/if}{*<!-- /$SubtopicPage -->*}

{*<!-- FEED/AUTHOR FEED/TAG PAGE ASSIGNED VARIABLES -->*}
{if $FeedPage neq ''}
	{if $pagetype eq 'Feed Page'}
		{assign var="currentID" value=$feedDetails.FeedID scope=root}
		{assign var="pageID" value=$feedDetails.FeedID scope=root}
		{assign var="pageTitle" value=$feedDetails.FeedName scope=root}
		{assign var="domainKey" value=$feedDetails.DomainKey scope=root}
		{assign var="path" value="Feed" scope=root}
	{elseif $pagetype eq 'Author Feed Page'}
		{assign var="authorID" value=$authorDetails.UserID scope=root}
		{assign var="authorName" value="{$authorDetails.FirstName} {$authorDetails.LastName}" scope=root}
		{assign var="authorURL" value=$authorDetails.AuthorURL scope=root}
	{elseif $pagetype eq 'Tag Page'}
		{assign var="pageTitle" value=$tagDisplay scope=root}
		{assign var="domainKey" value=$tag scope=root}
		{assign var="path" value="Tag" scope=root}
	{else}{/if}
{/if}{*<!-- /$FeedPage -->*}

{*<!-- AUTHOR PAGE ASSIGNED VARIABLES -->*}
{if $AuthorPage neq ''}
	{assign var="pagetype" value=$AuthorPage scope=root}
	{assign var="userID" value=$authorDetails.UserID scope=root}
	{assign var="userFirstName" value=$authorDetails.FirstName scope=root}
	{assign var="userLastName" value=$authorDetails.LastName scope=root}
	{assign var="userFullName" value="{$authorDetails.FirstName} {$authorDetails.LastName}" scope=root}
	{assign var="userURL" value=$authorDetails.AuthorURL scope=root}
	{assign var="userEmail" value=$authorDetails.EmailAddress scope=root}
	{assign var="userImage" value=$authorDetails.ImageURL|default:'/img/staff-avatar.svg' scope=root}
	{assign var="userJobTitle" value=$authorDetails.JobTitle scope=root}
	{assign var="userPhone" value=$authorDetails.Phone scope=root}
	{assign var="userBioDefault" value="Currently, {$userFullName} has not published any biographical information. Check back later for any updates. Thanks!" scope=root}
	{assign var="userBio" value=$authorDetails.AuthorBio|default:{$userBioDefault} scope=root}
	{assign var="userFacebook" value=$authorDetails.FacebookURL|default:{$SocMedFacebookFull} scope=root}
	{assign var="userTwitter" value=$authorDetails.TwitterURL|default:{$SocMedTwitterFull} scope=root}
	{assign var="userInstagram" value=$authorDetails.InstaURL|default:{$SocMedInstagram} scope=root}
	{assign var="userLinkedIn" value=$authorDetails.LinkedURL|default:{$SocMedLinkedin} scope=root}
{/if}{*<!-- /$AuthorPage -->*}

{*<!-- LISTING/LANDING PAGE ASSIGNED VARIABLES -->*}
{if ($ListingPageFree neq '') || $ListingPagePrem neq ''}
	{assign var="listingID" value=$listingDetails.SearchListingID scope=root}
	{assign var="listingURL" value=$listingDetails.ListingURL scope=root}
	{assign var="listingTitle" value=$listingDetails.ListingTitle scope=root}
	{assign var="listingSubTitle" value=$listingDetails.SubTitle scope=root}
	{assign var="listingLogo" value=$listingDetails.FeedImage|default:{$listingPlaceholder} scope=root}
	{assign var="listingStreet" value=$listingDetails.CompanyAddress scope=root}
	{assign var="listingCity" value=$listingDetails.CompanyCity scope=root}
	{assign var="listingState" value=$listingDetails.CompanyState scope=root}
	{assign var="listingZip" value=$listingDetails.CompanyZip scope=root}
	{assign var="listingAddress" value="{$listingDetails.CompanyAddress|replace:' ':'+'},{$listingDetails.CompanyCity|replace:' ':'+'}+{$listingDetails.CompanyState|replace:' ':'+'}" scope=root}
	{assign var="listingPhone" value=$listingDetails.CompanyPhone scope=root}
	{assign var="listingWebsite" value=$listingDetails.CompanyURL scope=root}
	{assign var="listingDescription" value=$listingDetails.ListingDesc|strip|strip_tags:false|truncate:160 scope=root}
	{assign var="listingContent" value=$listingDetails.ListingDesc scope=root}
	{assign var="listingVideo" value=$listingDetails.VideoURL scope=root}
	{assign var="listingFacebook" value=$listingDetails.FBURL scope=root}
	{assign var="listingInstagram" value=$listingDetails.IGURL scope=root}
	{assign var="listingTwitter" value=$listingDetails.TWURL scope=root}
	{assign var="listingYouTube" value=$listingDetails.YTURL scope=root}
	{assign var="listingLinkedIn" value=$listingDetails.LIURL scope=root}
	{assign var="hasSocial" value=($listingFacebook neq '') or $listingInstagram neq '' or $listingTwitter neq '' or $listingYouTube neq '' or $listingLinkedIn neq '' scope=root}
{/if}{*<!-- /$ListingPage -->*}

{*<!-- STAFF PAGE ASSIGNED VARIABLES -->*}
{if $StaffPage neq ''}
	{assign var="pagetype" value=$StaffPage scope=root}
{/if}

{*<!-- CONTACT PAGE ASSIGNED VARIABLES -->*}
{if $ContactPage neq ''}
	{assign var="pagetype" value=$ContactPage scope=root}
{/if}

{*<!-- PREAPP PAGE ASSIGNED VARIABLES -->*}
{if $PreAppPage neq ''}
	{assign var="pagetype" value=$PreAppPage scope=root}
	{assign var="leadID" value=$leadDetails.LeadID scope=root}
	{assign var="leadFirstName" value=$leadDetails.FirstName scope=root}
	{assign var="leadLastName" value=$leadDetails.LastName scope=root}
	{assign var="leadState" value=$leadDetails.ShippingState scope=root}
	{assign var="leadChildName" value=$leadDetails.ChildName scope=root}
	{assign var="leadIsPG" value=$leadDetails.GuardPG scope=root}
	{assign var="leadRelationToChild" value=$leadDetails.GuardRelationship scope=root}
	{assign var="leadContactMethod" value=$leadDetails.GuardMethod scope=root}
	{assign var="leadContactTime" value=$leadDetails.BestContact scope=root}
	{assign var="leadMonthlyBudget" value=$leadDetails.MonthlyBudget scope=root}
	{assign var="leadHowHear" value=$leadDetails.HowHear scope=root}
{/if}
