<?php

// **Edit/Modify This File During Install/Development.**
// Here's your Structured Data Properies that populate the Google Knowledge Graph found in /config/markup.inc.php.

$company = Yunk::getModel('CompanyData');

$companyDetails = $company->getInfoAll(1);

$orgType = $companyDetails['TypeCompany'];

if (strlen($companyDetails['TypeCompanyLevel2']) > 0) {
	$orgType = $companyDetails['TypeCompanyLevel2'];
}

if (strlen($companyDetails['TypeCompanyLevel3']) > 0) {
	$orgType = $companyDetails['TypeCompanyLevel3'];
}

////////////////// STRUCTURED DATA MARKUP \\\\\\\\\\\\\\\\\\

// ======== COMPANY INFO PROPERTIES ======== //

/*
# For the audience "Type" value below, you can use universal "Audience"; or for more specific types, each with more
# specific associated properties.. you can use any one of the following "approved" Type values (ARE case sensitive):
# PeopleAudience, ParentAudience, MedicalAudience, Patient, BusinessAudience, EducationalAudience
# For documentation, go to https://schema.org/ and append url with audience type, e.g., https://schema.org/Audience
*/
define('TYPE_SCHEMA_AUD','ParentAudience'); // {$AudienceType}

/*
# Specialy values should be client's products, services or other specialities applicable to website (also, you should know that 
# specialty1 is used as company "category" in the RSS feed).
*/
define('PROP_SPECIALTY1','Counseling services for young adults'); // {$CompanySpecialty1}
define('PROP_SPECIALTY2','Mental health treatment for young adults'); // {$CompanySpecialty2}
define('PROP_SPECIALTY3','Addiction treatment for young adults'); // {$CompanySpecialty3}

/*
# NAICS (North American Industry Classification System), is a numeric code used to classify the industry type of an organization/business.
# Below, you can add a single code value (inside quotes), or an array of values separated by a comma (no comma on last value of array).
# e.g., "12345","23456","34567" [ see: https://siccode.com/naics-code-lookup-directory for industry codes ]
*/
define('NAICS','
"623220"
');

// *Required for OG/Facebook markup; current ID value is a generic, provided by Facebook so markup renders properly //
define('PROP_SOCMED_FACEBOOK_APPID','966242223397117'); // {$FacebookAppID}


// ======== PROPERTIES FOUND IN MYCOMPANY ADMIN ======== //
define('PROP_SOCMED_FACEBOOK_FULLURL',$companyDetails['FacebookURL']); // {$SocMedFacebookFull}
define('PROP_SOCMED_TWITTER_FULLURL',$companyDetails['TwitterURL']); // {$SocMedTwitterFull}
define('PROP_SOCMED_YOUTUBE',$companyDetails['YoutubeURL']); // {$SocMedYouTube}
define('PROP_SOCMED_INSTAGRAM',$companyDetails['InstagramURL']); // {$SocMedInstagram}
define('PROP_SOCMED_LINKEDIN',$companyDetails['LinkedInURL']); // {$SocMedLinkedin}
define('PROP_SOCMED_PINTEREST',$companyDetails['PinterestURL']); // {$SocMedPinterest}
define('PROP_AUDIENCE_CONTENT_TYPE1',$companyDetails['ContentAudience1']); // {$ContentAudience1}
define('PROP_AUDIENCE_CONTENT_TYPE2',$companyDetails['ContentAudience2']); // {$ContentAudience2}
define('PROP_AUDIENCE_CONTENT_TYPE3',$companyDetails['ContentAudience3']); // {$ContentAudience3}


// ======== PROPERTIES CURRENTLY NOT BEING USED ======== //
// time format for business hours is military appended with time zone, //
// e.g., "09:00:00-07:00" or "17:00:00-07:00" (open 9AM to 5PM MST) //
define('PROP_OPEN_HRS_WKDAY','');
define('PROP_CLOSE_HRS_WKDAY','');
define('PROP_OPEN_HRS_FRI','');
define('PROP_CLOSE_HRS_FRI','');
define('PROP_OPEN_HRS_SAT','');
define('PROP_CLOSE_HRS_SAT','');
define('PROP_OPEN_HRS_SUN','');
define('PROP_CLOSE_HRS_SUN','');
define('PROP_LOGO_WD','250');
define('PROP_LOGO_HT','250');
define('PROP_FOUND_YEAR','2012'); // {$FoundingYear}


////////////////////// DEPRICATED VARIABLES \\\\\\\\\\\\\\\\\\\\\\
define('TYPE_SCHEMA_ORG',''); // #!! DON'T NEED !!#
define('TYPE_SCHEMA_LOC_BUS',''); // #!! DON'T NEED !!#
define('PROP_ALT_NAME',''); // #!! DON'T NEED !!#
define('PROP_LEGAL_NAME',''); // #!! DON'T NEED !!#
define('PROP_FOUNDER1',''); // #!! DON'T NEED !!#
define('PROP_FOUNDER2',''); // #!! DON'T NEED !!#
define('PROP_FOUNDER3',''); // #!! DON'T NEED !!#
define('PROP_FOUND_DATE',''); // #!! DON'T NEED !!#
define('PROP_FOUND_LOC',''); // #!! DON'T NEED !!#
define('PROP_MAIN_ENT',''); // #!! DON'T NEED !!#
define('PROP_MEMBEROF_ORG1',''); // #!! DON'T NEED !!#
define('PROP_MEMBEROF_ORG1_URL',''); // #!! DON'T NEED !!#
define('PROP_MEMBEROF_ORG2',''); // #!! DON'T NEED !!#
define('PROP_MEMBEROF_ORG2_URL',''); // #!! DON'T NEED !!#
define('PROP_MEMBEROF_ORG3',''); // #!! DON'T NEED !!#
define('PROP_MEMBEROF_ORG3_URL',''); // #!! DON'T NEED !!#
define('PROP_MEMBEROF_ORG4',''); // #!! DON'T NEED !!#
define('PROP_MEMBEROF_ORG4_URL',''); // #!! DON'T NEED !!#
define('PROP_SOCMED_GOOGLE',''); // #!! DON'T NEED !!#
define('PROP_SOCMED_FACEBOOK_SHORTURL',''); // #!! DON'T NEED !!#
define('PROP_SOCMED_FACEBOOK_OGIMAGE',''); // #!! DON'T NEED !!#
define('PROP_SOCMED_TWITTER_SHORTURL',''); // #!! DON'T NEED !!#
define('PROP_SOCMED_TWITTER_HANDLE',''); // #!! DON'T NEED !!#
define('PROP_SOCMED_TWITTER_USER',''); // #!! DON'T NEED !!#
define('PROP_SOCMED_TWITTER_CARD_IMAGE',''); // #!! DON'T NEED !!#
define('PROP_SOCMED_TWITTER_CARD_IMAGE_ALT',''); // #!! DON'T NEED !!#
// ======== markup types for page types ======== //
define('TYPE_SCHEMA_PG_WEBPAGE','WebPage');
define('TYPE_SCHEMA_PG_ABOUT','AboutPage');
define('TYPE_SCHEMA_PG_CONTACT','ContactPage');
define('TYPE_SCHEMA_PG_PROFILE','ProfilePage');
define('TYPE_SCHEMA_PG_FAQ','QAPage');
define('TYPE_SCHEMA_PG_SRCH_RES','WebPage');
define('TYPE_SCHEMA_PG_ARTICLE','Article');
define('TYPE_SCHEMA_PG_FEED','CollectionPage');
define('TYPE_SCHEMA_GEOCAT_PG','WebPage');
define('TYPE_SCHEMA_TOPICGROUP_PG','WebPage');
define('TYPE_SCHEMA_TOPIC_PG','WebPage');
define('TYPE_SCHEMA_ARTICLE_PG','Article');
define('TYPE_SCHEMA_FEED_PG','WebPage');
define('TYPE_SCHEMA_AUTHOR_PG','ProfilePage');
define('TYPE_SCHEMA_AUTHOR_FEED_PG','WebPage');
define('TYPE_SCHEMA_LANDING_PROFILE','ProfilePage');

define('TYPE_SCHEMA_CONTENT_AUD', TYPE_SCHEMA_AUD);
define('PROP_AUDIENCE_TYPE1', PROP_AUDIENCE_CONTENT_TYPE1);
define('PROP_AUDIENCE_TYPE2', PROP_AUDIENCE_CONTENT_TYPE2);
define('PROP_AUDIENCE_TYPE3', PROP_AUDIENCE_CONTENT_TYPE3);

?>
