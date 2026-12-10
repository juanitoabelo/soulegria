<?php

// **Edit/Modify This File During Install/Development.**
// Here's your page title, & meta data for various pages

// **FYI, Don't Edit/Modify Constant Keys that are ALL_CAPS_WITH_UNDERSCORES** //

$company = Yunk::getModel('CompanyData');

$companyDetails = $company->getInfoAll(1);

define('GOOGLE_SHEETS_KEYWORDS_LINK',''); // {$GoogleSheetsKeywordsLink} **Found in the DASHBOARD ADMIN..
define('GOOGLE_SHEETS_CONTENT_PLAN','https://docs.google.com/spreadsheets/d/1UudqjcDeUEVdPts-wIa2fHIL_CHX6mmPXU3eDuJODpA/edit#gid=1224417019'); // {$GoogleSheetsContentPlan} **Found in the DASHBOARD ADMIN..

// ======== CTA & formfill widget data ======== //
define('WIDG_CTA_TITLE', 'GIVE US A CALL'); // Title for CTA widget
define('WIDG_CTA_NUM_CLICK', RFC_CO_PHONE_LINK); // Phone number for the href tag *Defined in client.inc.php*
define('WIDG_CTA_NUM_DISPLAY', RFC_CO_PHONE); // Phone number that will display *Defined in client.inc.php*

define('WIDG_FORM_RECAPTCHA_KEY',$companyDetails['RecaptchaKey']); // Get re-captcha key: https://www.google.com/recaptcha/intro/
define('WIDG_FORM_RECAPTCHA_SECRETKEY',$companyDetails['RecaptchaSecret']); // Re-captcha secret key
define('WIDG_FORM_LEADSTOEMAIL',RFC_CO_EMAIL); // Email address where leads will be sent *Defined in client.inc.php*
define('WIDG_FORM_ASSIGNTO_USERID', 0); // User ID automatically assigned to leads in the LMS, default to 0 for now

// ======== home page data ======== //
define('PAGE_HOME_TITLE', 'Home | '.RFC_CO_NAME); // {$HomePageTitle} *Defined in client.inc.php*
define('PAGE_HOME_DESCRIP','');
$homeKeywords = array('','','');
$keywordsHome = implode(' ',$homeKeywords);
define('PAGE_HOME_KEYWORDS',$keywordsHome);

// ======== home page properties ======== //
define('PROP_HOME_HEADLINE','');
define('PROP_HOME_PRI_IMG','');
define('PROP_HOME_IMG_WD','');
define('PROP_HOME_IMG_HT','');
define('PROP_HOME_IMG_ALT','');

// ======== geocategory page data ======== // **Only modify 'Keywords' **
$geoCatKeywords = array('','','');
$keywordsGeoCat = implode(' ',$geoCatKeywords);
define('PAGE_GEOCAT_KEYWORDS',$keywordsGeoCat);
// ======== topicgroup page data ======== // **Only modify 'Keywords' **
$topicGroupKeywords = array('','','');
$keywordsTopicGroup = implode(' ',$topicGroupKeywords);
define('PAGE_TOPICGROUP_KEYWORDS',$keywordsTopicGroup);
// ======== topic page data ======== // **Only modify 'Keywords' **
$topicKeywords = array('','','');
$keywordsTopic = implode(' ',$topicKeywords);
define('PAGE_TOPIC_KEYWORDS',$keywordsTopic);
// ======== article page data ======== // **Only modify 'Keywords' **
$articleKeywords = array('','','');
$keywordsArticle = implode(' ',$articleKeywords);
define('PAGE_ARTICLE_KEYWORDS',$keywordsArticle);
// ======== pages (foundation) page data ======== // **Only modify 'Keywords' **
$pagesKeywords = array('','','');
$keywordsPages = implode(' ',$pagesKeywords);
define('PAGE_PAGES_KEYWORDS',$keywordsPages);

// ======== about page data ======== // 
define('PAGE_ABOUT_TITLE','About Us | '.RFC_CO_NAME); // *Defined in client.inc.php*
define('PAGE_ABOUT_DESCRIP','PageDescriptionInLessThan165Characters');
$aboutKeywords = array('','','');
$keywordsAbout = implode(' ',$aboutKeywords);
define('PAGE_ABOUT_KEYWORDS',$keywordsAbout);
// ======== contact page data ======== //
define('PAGE_CONTACT_TITLE',''); // *Defined in client.inc.php*
define('PAGE_CONTACT_DESCRIP','');
$contactKeywords = array('','','');
$keywordsContact = implode(' ',$contactKeywords);
define('PAGE_CONTACT_KEYWORDS',$keywordsContact);
// ======== faq page data ======== //
define('PAGE_FAQ_TITLE','FAQ | '.RFC_CO_NAME); // *Defined in client.inc.php*
define('PAGE_FAQ_DESCRIP','PageDescriptionInLessThan165Characters');
$faqKeywords = array('','','');
$keywordsFAQ = implode(' ',$faqKeywords);
define('PAGE_FAQ_KEYWORDS',$keywordsFAQ);

?>
