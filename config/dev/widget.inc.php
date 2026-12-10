<?php

// Default FORM variables
define('RFC_WIDG_FORM_NAME', 'contact-us'); // {$FormName}
//define('RFC_WIDG_FORM_ACTION_URL', 'https://apexnotes.com/api/newleadform/'); // {$FormActionURL}
define('RFC_WIDG_FORM_ACTION_URL', 'https://apex.touchstone.care/api/newleadform/'); // {$FormActionURL}
define('RFC_WIDG_FORM_THANKS_URL', THEFULLURL.'thanks/'); // {$FormReturnURL}
define('RFC_WIDG_FORM_CAMPAIGN_ID', '40'); // {$FormCampaignID}
define('RFC_WIDG_FORM_FIRST_NAME', 'FirstName'); // {$FormFirstName}
define('RFC_WIDG_FORM_LAST_NAME', 'LastName'); // {$FormLastName}
define('RFC_WIDG_FORM_EMAIL_ADDRESS', 'EmailAddress'); // {$FormEmail}
define('RFC_WIDG_FORM_TELEPHONE', 'CellPhone'); // {$FormPhone}
define('RFC_WIDG_FORM_COMMENT', 'GoalAchieve'); // {$FormComment}
define('RFC_WIDG_FORM_SUBMIT', 'Submit'); // {$FormSubmit}
// Also, {$RecaptchaKey} and {$RecaptchaSecret} - defined below at bottom of page


/*****************************************
# Home page settings          .................... Line 31
# Article page settings          .................... Line 53
# Foundation page settings .................... Line 111
# Geo Parent page settings .................... Line 168
# Geo State page settings    .................... Line 226
# Geo City page settings      .................... Line 284
# Topic page settings           .................... Line 342
# Subtopic page settings     .................... Line 404
# Author page settings        .................... Line 461
# Footer widget settings     .................... Line 481
*****************************************/


// CONFIGURE *HOME PAGE* BLOG POST WIDGET

// * Page Widget Display
// Use "d-none" or "d-block" to have widget display or not display

define('HOME_PAGE_WIDGET_DISPLAY','d-block'); // {$HomePageWidgetDisplay}

// * Sectionlist Feed ID
// Here we have the required section/feed ID#
// Choose the section/feed to display based on its ID# (leave as "00" if no display)

define('HOME_PAGE_WIDGET_ID','4'); // {$HomePageWidgetID}

// * Sectionlist Iteration
// Use base "articleList" + "Random" or "Recent" for list of two (articleListRandom/articleListRecent)
// Use base "articleList" + "RandomThree" or "RecentThree" for list of three (articleListRandomThree/articleListRecentThree)
// Use base "articleList" + "RandomFour" or "RecentFour" for list of four (articleListRandomFour/articleListRecentFour)
// Use base "articleList" + "RandomFive" or "RecentFive" for list of five (articleListRandomFive/articleListRecentFive)

define('HOME_PAGE_WIDGET_TYPE','articleListRecentThree'); // {$HomePageWidgetType}


// CONFIGURE *ARTICLE PAGE* SIDEBAR WIDGETS

// * Sidebar Widget Display
// Use "d-none" or "d-block" to have widget types display or not display

define('ARTICLE_FORM_DISPLAY','d-none'); // {$ArticleFormDisplay}
define('ARTICLE_CTA_DISPLAY','d-none'); // {$ArticleCTADisplay}
define('ARTICLE_SECTION_DISPLAY','d-block'); // {$ArticleSectionDisplay}
define('LATEST_BY_AUTHOR_DISPLAY','d-block'); // {$LatestByAuthorDisplay}
define('ARTICLE_CARD_LG_DISPLAY','d-none'); // {$ArticleCardLgDisplay}
define('ARTICLE_CAROUSEL_DISPLAY','d-block'); // {$ArticleCarouselDisplay}
define('ARTICLE_CARD_SM_DISPLAY','d-block'); // {$ArticleCardSmDisplay}
define('ARTICLE_TWITTER_DISPLAY','d-none'); // {$ArticleTwitterDisplay}

// * Sectionlist Feed ID
// Here we have three types of widgets (lg, carousel, sm) that require a section/feed ID#
// Choose the section/feed to display based on its ID#
// Each has three "stacked" widgets available (top, middle, bottom), leave as "00" for no display

define('ARTICLE_CARD_LG_TOP_ID','00'); // {$ArticleCardLgTopID}
define('ARTICLE_CARD_LG_MID_ID','00'); // {$ArticleCardLgMidID}
define('ARTICLE_CARD_LG_BOT_ID','00'); // {$ArticleCardLgBotID}

define('ARTICLE_CAROUSEL_TOP_ID','4'); // {$ArticleCarouselTopID}
define('ARTICLE_CAROUSEL_MID_ID','00'); // {$ArticleCarouselMidID}
define('ARTICLE_CAROUSEL_BOT_ID','00'); // {$ArticleCarouselBotID}

define('ARTICLE_CARD_SM_TOP_ID','5'); // {$ArticleCardSmTopID}
define('ARTICLE_CARD_SM_MID_ID','6'); // {$ArticleCardSmMidID}
define('ARTICLE_CARD_SM_BOT_ID','00'); // {$ArticleCardSmBotID}

// * Sectionlist Iteration
// Use base "articleList" + "Random" or "Recent" for list of two (articleListRandom/articleListRecent)
// Use base "articleList" + "RandomThree" or "RecentThree" for list of three (articleListRandomThree/articleListRecentThree)
// Use base "articleList" + "RandomFour" or "RecentFour" for list of four (articleListRandomFour/articleListRecentFour)
// Use base "articleList" + "RandomFive" or "RecentFive" for list of five (articleListRandomFive/articleListRecentFive)

define('ARTICLE_CARD_LG_TOP_TYPE','articleList'); // {$ArticleCardLgTopType}
define('ARTICLE_CARD_LG_MID_TYPE','articleList'); // {$ArticleCardLgMidType}
define('ARTICLE_CARD_LG_BOT_TYPE','articleList'); // {$ArticleCardLgBotType}

define('ARTICLE_CAROUSEL_TOP_TYPE','articleListRandomThree'); // {$ArticleCarouselTopType}
define('ARTICLE_CAROUSEL_MID_TYPE','articleList'); // {$ArticleCarouselMidType}
define('ARTICLE_CAROUSEL_BOT_TYPE','articleList'); // {$ArticleCarouselBotType}

define('ARTICLE_CARD_SM_TOP_TYPE','articleListRandomFive'); // {$ArticleCardSmTopType}
define('ARTICLE_CARD_SM_MID_TYPE','articleListRandomFive'); // {$ArticleCardSmMidType}
define('ARTICLE_CARD_SM_BOT_TYPE','articleList'); // {$ArticleCardSmBotType}

// * Carousel Speed
// Here you can control the slide speed with milliseconds (3000, 6000, 8000, etc..)
// Use "false" for no auto slide, default speed is 5000 ms.

define('ARTICLE_CAROUSEL_TOP_SPEED','6000'); // {$ArticleCarouselTopSpeed}
define('ARTICLE_CAROUSEL_MID_SPEED','5000'); // {$ArticleCarouselMidSpeed}
define('ARTICLE_CAROUSEL_BOT_SPEED','5000'); // {$ArticleCarouselBotSpeed}


// CONFIGURE *FOUNDATION PAGE* SIDEBAR WIDGETS

// * Sidebar Widget Display
// Use "d-none" or "d-block" to have widget types display or not display

define('PAGE_FORM_DISPLAY','d-block'); // {$PageFormDisplay}
define('PAGE_CTA_DISPLAY','d-block'); // {$PageCTADisplay}
define('PAGE_SECTION_DISPLAY','d-block'); // {$PageSectionDisplay}
define('PAGE_CARD_LG_DISPLAY','d-none'); // {$PageCardLgDisplay}
define('PAGE_CAROUSEL_DISPLAY','d-none'); // {$PageCarouselDisplay}
define('PAGE_CARD_SM_DISPLAY','d-block'); // {$PageCardSmDisplay}
define('PAGE_TWITTER_DISPLAY','d-block'); // {$PageTwitterDisplay}

// * Sectionlist Feed ID
// Here we have three types of widgets (lg, carousel, sm) that require a section/feed ID#
// Choose the section/feed to display based on its ID#
// Each has three "stacked" widgets available (top, middle, bottom), leave as "00" for no display

define('PAGE_CARD_LG_TOP_ID','00'); // {$PageCardLgTopID}
define('PAGE_CARD_LG_MID_ID','00'); // {$PageCardLgMidID}
define('PAGE_CARD_LG_BOT_ID','00'); // {$PageCardLgBotID}

define('PAGE_CAROUSEL_TOP_ID','00'); // {$PageCarouselTopID}
define('PAGE_CAROUSEL_MID_ID','00'); // {$PageCarouselMidID}
define('PAGE_CAROUSEL_BOT_ID','00'); // {$PageCarouselBotID}

define('PAGE_CARD_SM_TOP_ID','4'); // {$PageCardSmTopID}
define('PAGE_CARD_SM_MID_ID','00'); // {$PageCardSmMidID}
define('PAGE_CARD_SM_BOT_ID','00'); // {$PageCardSmBotID}

// * Sectionlist Iteration
// Use base "articleList" + "Random" or "Recent" for list of two (articleListRandom/articleListRecent)
// Use base "articleList" + "RandomThree" or "RecentThree" for list of three (articleListRandomThree/articleListRecentThree)
// Use base "articleList" + "RandomFour" or "RecentFour" for list of four (articleListRandomFour/articleListRecentFour)
// Use base "articleList" + "RandomFive" or "RecentFive" for list of five (articleListRandomFive/articleListRecentFive)

define('PAGE_CARD_LG_TOP_TYPE','articleList'); // {$PageCardLgTopType}
define('PAGE_CARD_LG_MID_TYPE','articleList'); // {$PageCardLgMidType}
define('PAGE_CARD_LG_BOT_TYPE','articleList'); // {$PageCardLgBotType}

define('PAGE_CAROUSEL_TOP_TYPE','articleList'); // {$PageCarouselTopType}
define('PAGE_CAROUSEL_MID_TYPE','articleList'); // {$PageCarouselMidType}
define('PAGE_CAROUSEL_BOT_TYPE','articleList'); // {$PageCarouselBotType}

define('PAGE_CARD_SM_TOP_TYPE','articleListRecentThree'); // {$PageCardSmTopType}
define('PAGE_CARD_SM_MID_TYPE','articleList'); // {$PageCardSmMidType}
define('PAGE_CARD_SM_BOT_TYPE','articleList'); // {$PageCardSmBotType}

// * Carousel Speed
// Here you can control the slide speed with milliseconds (3000, 6000, 8000, etc..)
// Use "false" for no auto slide, default speed is 5000 ms.

define('PAGE_CAROUSEL_TOP_SPEED','5000'); // {$PageCarouselTopSpeed}
define('PAGE_CAROUSEL_MID_SPEED','5000'); // {$PageCarouselMidSpeed}
define('PAGE_CAROUSEL_BOT_SPEED','5000'); // {$PageCarouselBotSpeed}


// CONFIGURE *GEOCAT PARENT PAGE* SIDEBAR WIDGETS

// * Sidebar Widget Display
// Use "d-none" or "d-block" to have widget types display or not display

define('GEO_PARENT_FORM_DISPLAY','d-block'); // {$GeoParentFormDisplay}
define('GEO_PARENT_CTA_DISPLAY','d-block'); // {$GeoParentCTADisplay}
define('GEO_PARENT_SECTION_DISPLAY','d-none'); // {$GeoParentSectionDisplay}
define('GEO_PARENT_LINKS_DISPLAY','d-block'); // {$GeoParentLinksDisplay}
define('GEO_PARENT_CARD_LG_DISPLAY','d-none'); // {$GeoParentCardLgDisplay}
define('GEO_PARENT_CAROUSEL_DISPLAY','d-none'); // {$GeoParentCarouselDisplay}
define('GEO_PARENT_CARD_SM_DISPLAY','d-block'); // {$GeoParentCardSmDisplay}
define('GEO_PARENT_TWITTER_DISPLAY','d-none'); // {$GeoParentTwitterDisplay}

// * Sectionlist Feed ID
// Here we have three types of widgets (lg, carousel, sm) that require a section/feed ID#
// Choose the section/feed to display based on its ID#
// Each has three "stacked" widgets available (top, middle, bottom), leave as "00" for no display

define('GEO_PARENT_CARD_LG_TOP_ID','00'); // {$GeoParentCardLgTopID}
define('GEO_PARENT_CARD_LG_MID_ID','00'); // {$GeoParentCardLgMidID}
define('GEO_PARENT_CARD_LG_BOT_ID','00'); // {$GeoParentCardLgBotID}

define('GEO_PARENT_CAROUSEL_TOP_ID','00'); // {$GeoParentCarouselTopID}
define('GEO_PARENT_CAROUSEL_MID_ID','00'); // {$GeoParentCarouselMidID}
define('GEO_PARENT_CAROUSEL_BOT_ID','00'); // {$GeoParentCarouselBotID}

define('GEO_PARENT_CARD_SM_TOP_ID','5'); // {$GeoParentCardSmTopID}
define('GEO_PARENT_CARD_SM_MID_ID','6'); // {$GeoParentCardSmMidID}
define('GEO_PARENT_CARD_SM_BOT_ID','7'); // {$GeoParentCardSmBotID}

// * Sectionlist Iteration
// Use base "articleList" + "Random" or "Recent" for list of two (articleListRandom/articleListRecent)
// Use base "articleList" + "RandomThree" or "RecentThree" for list of three (articleListRandomThree/articleListRecentThree)
// Use base "articleList" + "RandomFour" or "RecentFour" for list of four (articleListRandomFour/articleListRecentFour)
// Use base "articleList" + "RandomFive" or "RecentFive" for list of five (articleListRandomFive/articleListRecentFive)

define('GEO_PARENT_CARD_LG_TOP_TYPE','articleList'); // {$GeoParentCardLgTopType}
define('GEO_PARENT_CARD_LG_MID_TYPE','articleList'); // {$GeoParentCardLgMidType}
define('GEO_PARENT_CARD_LG_BOT_TYPE','articleList'); // {$GeoParentCardLgBotType}

define('GEO_PARENT_CAROUSEL_TOP_TYPE','articleList'); // {$GeoParentCarouselTopType}
define('GEO_PARENT_CAROUSEL_MID_TYPE','articleList'); // {$GeoParentCarouselMidType}
define('GEO_PARENT_CAROUSEL_BOT_TYPE','articleList'); // {$GeoParentCarouselBotType}

define('GEO_PARENT_CARD_SM_TOP_TYPE','articleListRandomThree'); // {$GeoParentCardSmTopType}
define('GEO_PARENT_CARD_SM_MID_TYPE','articleListRandomThree'); // {$GeoParentCardSmMidType}
define('GEO_PARENT_CARD_SM_BOT_TYPE','articleListRandomThree'); // {$GeoParentCardSmBotType}

// * Carousel Speed
// Here you can control the slide speed with milliseconds (3000, 6000, 8000, etc..)
// Use "false" for no auto slide, default speed is 5000 ms.

define('GEO_PARENT_CAROUSEL_TOP_SPEED','5000'); // {$GeoParentCarouselTopSpeed}
define('GEO_PARENT_CAROUSEL_MID_SPEED','5000'); // {$GeoParentCarouselMidSpeed}
define('GEO_PARENT_CAROUSEL_BOT_SPEED','5000'); // {$GeoParentCarouselBotSpeed}


// CONFIGURE *GEOCAT STATE PAGE* SIDEBAR WIDGETS

// * Sidebar Widget Display
// Use "d-none" or "d-block" to have widget types display or not display

define('GEO_STATE_FORM_DISPLAY','d-block'); // {$GeoStateFormDisplay}
define('GEO_STATE_CTA_DISPLAY','d-block'); // {$GeoStateCTADisplay}
define('GEO_STATE_SECTION_DISPLAY','d-none'); // {$GeoStateSectionDisplay}
define('GEO_STATE_LINKS_DISPLAY','d-block'); // {$GeoStateLinksDisplay}
define('GEO_STATE_CARD_LG_DISPLAY','d-none'); // {$GeoStateCardLgDisplay}
define('GEO_STATE_CAROUSEL_DISPLAY','d-none'); // {$GeoStateCarouselDisplay}
define('GEO_STATE_CARD_SM_DISPLAY','d-block'); // {$GeoStateCardSmDisplay}
define('GEO_STATE_TWITTER_DISPLAY','d-none'); // {$GeoStateTwitterDisplay}

// * Sectionlist Feed ID
// Here we have three types of widgets (lg, carousel, sm) that require a section/feed ID#
// Choose the section/feed to display based on its ID#
// Each has three "stacked" widgets available (top, middle, bottom), leave as "00" for no display

define('GEO_STATE_CARD_LG_TOP_ID','00'); // {$GeoStateCardLgTopID}
define('GEO_STATE_CARD_LG_MID_ID','00'); // {$GeoStateCardLgMidID}
define('GEO_STATE_CARD_LG_BOT_ID','00'); // {$GeoStateCardLgBotID}

define('GEO_STATE_CAROUSEL_TOP_ID','00'); // {$GeoStateCarouselTopID}
define('GEO_STATE_CAROUSEL_MID_ID','00'); // {$GeoStateCarouselMidID}
define('GEO_STATE_CAROUSEL_BOT_ID','00'); // {$GeoStateCarouselBotID}

define('GEO_STATE_CARD_SM_TOP_ID','4'); // {$GeoStateCardSmTopID}
define('GEO_STATE_CARD_SM_MID_ID','5'); // {$GeoStateCardSmMidID}
define('GEO_STATE_CARD_SM_BOT_ID','6'); // {$GeoStateCardSmBotID}

// * Sectionlist Iteration
// Use base "articleList" + "Random" or "Recent" for list of two (articleListRandom/articleListRecent)
// Use base "articleList" + "RandomThree" or "RecentThree" for list of three (articleListRandomThree/articleListRecentThree)
// Use base "articleList" + "RandomFour" or "RecentFour" for list of four (articleListRandomFour/articleListRecentFour)
// Use base "articleList" + "RandomFive" or "RecentFive" for list of five (articleListRandomFive/articleListRecentFive)

define('GEO_STATE_CARD_LG_TOP_TYPE','articleList'); // {$GeoStateCardLgTopType}
define('GEO_STATE_CARD_LG_MID_TYPE','articleList'); // {$GeoStateCardLgMidType}
define('GEO_STATE_CARD_LG_BOT_TYPE','articleList'); // {$GeoStateCardLgBotType}

define('GEO_STATE_CAROUSEL_TOP_TYPE','articleList'); // {$GeoStateCarouselTopType}
define('GEO_STATE_CAROUSEL_MID_TYPE','articleList'); // {$GeoStateCarouselMidType}
define('GEO_STATE_CAROUSEL_BOT_TYPE','articleList'); // {$GeoStateCarouselBotType}

define('GEO_STATE_CARD_SM_TOP_TYPE','articleListRandomThree'); // {$GeoStateCardSmTopType}
define('GEO_STATE_CARD_SM_MID_TYPE','articleListRandomThree'); // {$GeoStateCardSmMidType}
define('GEO_STATE_CARD_SM_BOT_TYPE','articleListRandomThree'); // {$GeoStateCardSmBotType}

// * Carousel Speed
// Here you can control the slide speed with milliseconds (3000, 6000, 8000, etc..)
// Use "false" for no auto slide, default speed is 5000 ms.

define('GEO_STATE_CAROUSEL_TOP_SPEED','5000'); // {$GeoStateCarouselTopSpeed}
define('GEO_STATE_CAROUSEL_MID_SPEED','5000'); // {$GeoStateCarouselMidSpeed}
define('GEO_STATE_CAROUSEL_BOT_SPEED','5000'); // {$GeoStateCarouselBotSpeed}


// CONFIGURE *GEOCAT CITY PAGE* SIDEBAR WIDGETS

// * Sidebar Widget Display
// Use "d-none" or "d-block" to have widget types display or not display

define('GEO_CITY_FORM_DISPLAY','d-block'); // {$GeoCityFormDisplay}
define('GEO_CITY_CTA_DISPLAY','d-block'); // {$GeoCityCTADisplay}
define('GEO_CITY_SECTION_DISPLAY','d-none'); // {$GeoCitySectionDisplay}
define('GEO_CITY_LINKS_DISPLAY','d-block'); // {$GeoCityLinksDisplay}
define('GEO_CITY_CARD_LG_DISPLAY','d-none'); // {$GeoCityCardLgDisplay}
define('GEO_CITY_CAROUSEL_DISPLAY','d-none'); // {$GeoCityCarouselDisplay}
define('GEO_CITY_CARD_SM_DISPLAY','d-block'); // {$GeoCityCardSmDisplay}
define('GEO_CITY_TWITTER_DISPLAY','d-none'); // {$GeoCityTwitterDisplay}

// * Sectionlist Feed ID
// Here we have three types of widgets (lg, carousel, sm) that require a section/feed ID#
// Choose the section/feed to display based on its ID#
// Each has three "stacked" widgets available (top, middle, bottom), leave as "00" for no display

define('GEO_CITY_CARD_LG_TOP_ID','00'); // {$GeoCityCardLgTopID}
define('GEO_CITY_CARD_LG_MID_ID','00'); // {$GeoCityCardLgMidID}
define('GEO_CITY_CARD_LG_BOT_ID','00'); // {$GeoCityCardLgBotID}

define('GEO_CITY_CAROUSEL_TOP_ID','00'); // {$GeoCityCarouselTopID}
define('GEO_CITY_CAROUSEL_MID_ID','00'); // {$GeoCityCarouselMidID}
define('GEO_CITY_CAROUSEL_BOT_ID','00'); // {$GeoCityCarouselBotID}

define('GEO_CITY_CARD_SM_TOP_ID','5'); // {$GeoCityCardSmTopID}
define('GEO_CITY_CARD_SM_MID_ID','6'); // {$GeoCityCardSmMidID}
define('GEO_CITY_CARD_SM_BOT_ID','7'); // {$GeoCityCardSmBotID}

// * Sectionlist Iteration
// Use base "articleList" + "Random" or "Recent" for list of two (articleListRandom/articleListRecent)
// Use base "articleList" + "RandomThree" or "RecentThree" for list of three (articleListRandomThree/articleListRecentThree)
// Use base "articleList" + "RandomFour" or "RecentFour" for list of four (articleListRandomFour/articleListRecentFour)
// Use base "articleList" + "RandomFive" or "RecentFive" for list of five (articleListRandomFive/articleListRecentFive)

define('GEO_CITY_CARD_LG_TOP_TYPE','articleList'); // {$GeoCityCardLgTopType}
define('GEO_CITY_CARD_LG_MID_TYPE','articleList'); // {$GeoCityCardLgMidType}
define('GEO_CITY_CARD_LG_BOT_TYPE','articleList'); // {$GeoCityCardLgBotType}

define('GEO_CITY_CAROUSEL_TOP_TYPE','articleList'); // {$GeoCityCarouselTopType}
define('GEO_CITY_CAROUSEL_MID_TYPE','articleList'); // {$GeoCityCarouselMidType}
define('GEO_CITY_CAROUSEL_BOT_TYPE','articleList'); // {$GeoCityCarouselBotType}

define('GEO_CITY_CARD_SM_TOP_TYPE','articleListRandomFour'); // {$GeoCityCardSmTopType}
define('GEO_CITY_CARD_SM_MID_TYPE','articleListRandomFour'); // {$GeoCityCardSmMidType}
define('GEO_CITY_CARD_SM_BOT_TYPE','articleListRandomFour'); // {$GeoCityCardSmBotType}

// * Carousel Speed
// Here you can control the slide speed with milliseconds (3000, 6000, 8000, etc..)
// Use "false" for no auto slide, default speed is 5000 ms.

define('GEO_CITY_CAROUSEL_TOP_SPEED','5000'); // {$GeoCityCarouselTopSpeed}
define('GEO_CITY_CAROUSEL_MID_SPEED','5000'); // {$GeoCityCarouselMidSpeed}
define('GEO_CITY_CAROUSEL_BOT_SPEED','5000'); // {$GeoCityCarouselBotSpeed}


// CONFIGURE *TOPIC (GROUP) PAGE* SIDEBAR WIDGETS

// * Sidebar Widget Display
// Use "d-none" or "d-block" to have widget types display or not display

/*! ################################################################
the Topic (group) side bar is unique in that it's already using Subtopic listings in the sidebar.
For this reason, you will choose only ONE widget, which will display at the top, in the sidebar.
################################################################! */

define('TOPIC_FORM_DISPLAY','d-none'); // {$TopicFormDisplay}
define('TOPIC_CTA_DISPLAY','d-block'); // {$TopicCTADisplay}
define('TOPIC_SECTION_DISPLAY','d-none'); // {$TopicSectionDisplay}
define('TOPIC_CAROUSEL_DISPLAY','d-none'); // {$TopicCarouselDisplay}
define('TOPIC_CARD_SM_DISPLAY','d-none'); // {$TopicCardSmDisplay}
define('TOPIC_TWITTER_DISPLAY','d-none'); // {$TopicTwitterDisplay}
// define('TOPIC_CARD_LG_DISPLAY','d-none'); // {$TopicCardLgDisplay}

// * Sectionlist Feed ID
// Here we have three types of widgets (lg, carousel, sm) that require a section/feed ID#
// Choose the section/feed to display based on its ID#
// Each has three "stacked" widgets available (top, middle, bottom), leave as "00" for no display

// define('TOPIC_CARD_LG_TOP_ID','00'); // {$TopicCardLgTopID}
// define('TOPIC_CARD_LG_MID_ID','00'); // {$TopicCardLgMidID}
// define('TOPIC_CARD_LG_BOT_ID','00'); // {$TopicCardLgBotID}

define('TOPIC_CAROUSEL_TOP_ID','00'); // {$TopicCarouselTopID}
// define('TOPIC_CAROUSEL_MID_ID','00'); // {$TopicCarouselMidID}
// define('TOPIC_CAROUSEL_BOT_ID','00'); // {$TopicCarouselBotID}

define('TOPIC_CARD_SM_TOP_ID','00'); // {$TopicCardSmTopID}
// define('TOPIC_CARD_SM_MID_ID','00'); // {$TopicCardSmMidID}
// define('TOPIC_CARD_SM_BOT_ID','00'); // {$TopicCardSmBotID}

// * Sectionlist Iteration
// Use base "articleList" + "Random" or "Recent" for list of two (articleListRandom/articleListRecent)
// Use base "articleList" + "RandomThree" or "RecentThree" for list of three (articleListRandomThree/articleListRecentThree)
// Use base "articleList" + "RandomFour" or "RecentFour" for list of four (articleListRandomFour/articleListRecentFour)
// Use base "articleList" + "RandomFive" or "RecentFive" for list of five (articleListRandomFive/articleListRecentFive)

// define('TOPIC_CARD_LG_TOP_TYPE','articleList'); // {$TopicCardLgTopType}
// define('TOPIC_CARD_LG_MID_TYPE','articleList'); // {$TopicCardLgMidType}
// define('TOPIC_CARD_LG_BOT_TYPE','articleList'); // {$TopicCardLgBotType}

define('TOPIC_CAROUSEL_TOP_TYPE','articleList'); // {$TopicCarouselTopType}
// define('TOPIC_CAROUSEL_MID_TYPE','articleList'); // {$TopicCarouselMidType}
// define('TOPIC_CAROUSEL_BOT_TYPE','articleList'); // {$TopicCarouselBotType}

define('TOPIC_CARD_SM_TOP_TYPE','articleList'); // {$TopicCardSmTopType}
// define('TOPIC_CARD_SM_MID_TYPE','articleList'); // {$TopicCardSmMidType}
// define('TOPIC_CARD_SM_BOT_TYPE','articleList'); // {$TopicCardSmBotType}

// * Carousel Speed
// Here you can control the slide speed with milliseconds (3000, 6000, 8000, etc..)
// Use "false" for no auto slide, default speed is 5000 ms.

define('TOPIC_CAROUSEL_TOP_SPEED','5000'); // {$TopicCarouselTopSpeed}
// define('TOPIC_CAROUSEL_MID_SPEED','5000'); // {$TopicCarouselMidSpeed}
// define('TOPIC_CAROUSEL_BOT_SPEED','5000'); // {$TopicCarouselBotSpeed}


// CONFIGURE *SUBTOPIC PAGE* SIDEBAR WIDGETS

// * Sidebar Widget Display
// Use "d-none" or "d-block" to have widget types display or not display

define('SUBTOPIC_FORM_DISPLAY','d-none'); // {$SubtopicFormDisplay}
define('SUBTOPIC_CTA_DISPLAY','d-none'); // {$SubtopicCTADisplay}
define('SUBTOPIC_SECTION_DISPLAY','d-block'); // {$SubtopicSectionDisplay}
define('SUBTOPIC_CARD_LG_DISPLAY','d-block'); // {$SubtopicCardLgDisplay}
define('SUBTOPIC_CAROUSEL_DISPLAY','d-none'); // {$SubtopicCarouselDisplay}
define('SUBTOPIC_CARD_SM_DISPLAY','d-block'); // {$SubtopicCardSmDisplay}
define('SUBTOPIC_TWITTER_DISPLAY','d-block'); // {$SubtopicTwitterDisplay}

// * Sectionlist Feed ID
// Here we have three types of widgets (lg, carousel, sm) that require a section/feed ID#
// Choose the section/feed to display based on its ID#
// Each has three "stacked" widgets available (top, middle, bottom), leave as "00" for no display

define('SUBTOPIC_CARD_LG_TOP_ID','4'); // {$SubtopicCardLgTopID}
define('SUBTOPIC_CARD_LG_MID_ID','00'); // {$SubtopicCardLgMidID}
define('SUBTOPIC_CARD_LG_BOT_ID','00'); // {$SubtopicCardLgBotID}

define('SUBTOPIC_CAROUSEL_TOP_ID','00'); // {$SubtopicCarouselTopID}
define('SUBTOPIC_CAROUSEL_MID_ID','00'); // {$SubtopicCarouselMidID}
define('SUBTOPIC_CAROUSEL_BOT_ID','00'); // {$SubtopicCarouselBotID}

define('SUBTOPIC_CARD_SM_TOP_ID','5'); // {$SubtopicCardSmTopID}
define('SUBTOPIC_CARD_SM_MID_ID','00'); // {$SubtopicCardSmMidID}
define('SUBTOPIC_CARD_SM_BOT_ID','00'); // {$SubtopicCardSmBotID}

// * Sectionlist Iteration
// Use base "articleList" + "Random" or "Recent" for list of two (articleListRandom/articleListRecent)
// Use base "articleList" + "RandomThree" or "RecentThree" for list of three (articleListRandomThree/articleListRecentThree)
// Use base "articleList" + "RandomFour" or "RecentFour" for list of four (articleListRandomFour/articleListRecentFour)
// Use base "articleList" + "RandomFive" or "RecentFive" for list of five (articleListRandomFive/articleListRecentFive)

define('SUBTOPIC_CARD_LG_TOP_TYPE','articleListRecent'); // {$SubtopicCardLgTopType}
define('SUBTOPIC_CARD_LG_MID_TYPE','articleListRecent'); // {$SubtopicCardLgMidType}
define('SUBTOPIC_CARD_LG_BOT_TYPE','articleListRecent'); // {$SubtopicCardLgBotType}

define('SUBTOPIC_CAROUSEL_TOP_TYPE','articleList'); // {$SubtopicCarouselTopType}
define('SUBTOPIC_CAROUSEL_MID_TYPE','articleList'); // {$SubtopicCarouselMidType}
define('SUBTOPIC_CAROUSEL_BOT_TYPE','articleList'); // {$SubtopicCarouselBotType}

define('SUBTOPIC_CARD_SM_TOP_TYPE','articleListRecentFive'); // {$SubtopicCardSmTopType}
define('SUBTOPIC_CARD_SM_MID_TYPE','articleList'); // {$SubtopicCardSmMidType}
define('SUBTOPIC_CARD_SM_BOT_TYPE','articleList'); // {$SubtopicCardSmBotType}

// * Carousel Speed
// Here you can control the slide speed with milliseconds (3000, 6000, 8000, etc..)
// Use "false" for no auto slide, default speed is 5000 ms.

define('SUBTOPIC_CAROUSEL_TOP_SPEED','5000'); // {$SubtopicCarouselTopSpeed}
define('SUBTOPIC_CAROUSEL_MID_SPEED','5000'); // {$SubtopicCarouselMidSpeed}
define('SUBTOPIC_CAROUSEL_BOT_SPEED','5000'); // {$SubtopicCarouselBotSpeed}


// CONFIGURE *AUTHOR PAGE* SIDEBAR WIDGET

// * Sidebar Widget Display
// Use "d-none" or "d-block" to have widget types display or not display

define('AUTHOR_TWITTER_DISPLAY','d-none'); // {$AuthorTwitterDisplay}

// * Sectionlist Feed ID
// Choose the section/feed to display based on its ID#

define('AUTHOR_CAROUSEL_ID','5'); // {$AuthorCarouselID}

// * Sectionlist Iteration
// Use base "articleList" + "RandomThree" or "RecentThree" for list of three (articleListRandomThree/articleListRecentThree)
// Use base "articleList" + "RandomFour" or "RecentFour" for list of four (articleListRandomFour/articleListRecentFour)
// Use base "articleList" + "RandomFive" or "RecentFive" for list of five (articleListRandomFive/articleListRecentFive)

define('AUTHOR_CAROUSEL_TYPE','articleListRecentThree'); // {$AuthorCarouselType}


// CONFIGURE *FOOTER* BLOG POST WIDGET

// * Page Widget Display
// Use "d-none" or "d-block" to have widget display or not display

define('FOOTER_WIDGET_DISPLAY','d-block'); // {$FooterWidgetDisplay}

// * Sectionlist Feed ID
// Here we have the required section/feed ID#
// Choose the section/feed to display based on its ID# (leave as "00" if no display)

define('FOOTER_WIDGET_ID','5'); // {$FooterWidgetID}

// * Sectionlist Iteration
// Use base "articleList" + "Random" or "Recent" for list of two (articleListRandom/articleListRecent)
// Use base "articleList" + "RandomThree" or "RecentThree" for list of three (articleListRandomThree/articleListRecentThree)
// Use base "articleList" + "RandomFour" or "RecentFour" for list of four (articleListRandomFour/articleListRecentFour)
// Use base "articleList" + "RandomFive" or "RecentFive" for list of five (articleListRandomFive/articleListRecentFive)

define('FOOTER_WIDGET_TYPE','articleListRandomFour'); // {$FooterWidgetType}


// ======== WIDGET TITLES and VARIABLES ======== //

// ======== formfill widget ======== //
define('RFC_WIDG_FORM_TITLE', 'CONTACT US TODAY'); // {$WidgFormTitle} Form title
define('RFC_WIDG_TOPIC_GROUP_TITLE', 'Related Resources'); // {$WidgTopicGroupTitle} Title for topicgroup widget

// ** FOLLOWING 4 CONSTANTS ARE PRE-DEFINED in pagedataconfig.inc.php ** Go there to edit **
define('RFC_WIDG_FORM_RECAPTCHA_KEY', WIDG_FORM_RECAPTCHA_KEY); // {$RecaptchaKey} Defined in pagedataconfig.inc.php
define('RFC_WIDG_FORM_RECAPTCHA_SECRETKEY', WIDG_FORM_RECAPTCHA_SECRETKEY); // {$RecaptchaSecret} Defined in pagedataconfig.inc.php

define('RFFF_WIDGET_TITLE',RFC_WIDG_FORM_TITLE.''); // Defined above
define('RFFF_THANKS_URL',RFC_WIDG_FORM_THANKS_URL.''); // Defined above
define('RFFF_RECAPTCHA_KEY',RFC_WIDG_FORM_RECAPTCHA_KEY.''); // Defined above

?>