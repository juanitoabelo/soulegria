<?php

class YunkPageController
{

	protected $arguments = array();

	protected $template;

	public $permission = 'homepage';

	/* Page specific code */
	public function makePage() {

		$params = explode('/',Yunk::getGetVar('var'));
		$dkey = $params[0];

		$page = Yunk::getModel('PageData');
		$pageSlider = Yunk::getModel('PageSliderData');

		$pageDetails = $page->getPageByDomainKey($dkey);
		$pageSliderList = $pageSlider->getSlidersByPageAndType($pageDetails['PageID'], 'HERO');
		$this->arguments['pageSliderList'] = $pageSliderList;

		if (!isset($pageDetails['PageStatus']) || $pageDetails['PageStatus'] == '404') {
			header("HTTP/1.1 404 Not Found");
			$this->arguments['404URL'] = 'http://'.$_SERVER["SERVER_NAME"].$_SERVER["REQUEST_URI"];
			$this->arguments['title_append'] = '404';
			$this->template = '/core/front/body404.tpl';
			return;
		}

		if (substr($_SERVER['REQUEST_URI'], 0, 3) == '/f/') {

			// check to see if we have an exact match
			if ($pageDetails['DomainKey'] !== $dkey) {
				header("HTTP/1.1 301 Moved Permanently");

				header('Location: '.THEFULLURL.'f/'.$pageDetails['DomainKey'].'/');

				die();
			}

		} else {
			header("HTTP/1.1 301 Moved Permanently");

			header('Location: '.THEFULLURL.'f/'.$pageDetails['DomainKey'].'/');

			die();
		}

		// list($imgwidth, $imgheight, $imgtype, $imgattr) = getimagesize($noSlashURL.$pageDetails['HeadImage']);

		$this->arguments['pageDetails'] = $pageDetails;
		$this->arguments['title_append'] = $pageDetails['PageTitle'].' | '.RFC_CO_NAME;
		$this->arguments['meta_desc'] = $pageDetails['MetaDesc'];
		$this->arguments['meta_key'] = PAGE_PAGES_KEYWORDS;
		$this->arguments['YExtraMeta'] = $pageDetails['OtherTags'];

		$tmpDate = explode(' ', $pageDetails['PostDate']);
		$noSlashURL = substr(THEFULLURL, 0, strlen(THEFULLURL)-1);

		$imgwidth = '850';
		$imgheight = '475';

		// Schema Structured Data Markup script ** HAS BEEN MOVED TO TEMPLATE **
		$this->arguments['ScriptSchemaPages'] = '';

    $company = Yunk::getModel('CompanyData');
		$companyDetails = $company->getInfoAll(1);

		// OG/Facebook Structured Data Markup ** HAS BEEN MOVED TO TEMPLATE **
		$this->arguments['ScriptOGPages'] = '';

		$twitterHandle = str_ireplace('https://twitter.com/', '@', $companyDetails['TwitterURL']);

		// Twitter Card Structured Data Markup ** HAS BEEN MOVED TO TEMPLATE **
		$this->arguments['ScriptTWCardPages'] = '';

		$this->arguments['FoundationPage'] = FOUNDATION_PAGE;

		// set template
		$this->template = 'core/front/'.$pageDetails['Layout'];

	}

	public function makeJS() {

		// time based hash to protect against caching
		$tempHash = time();

		// here we set any javascript specific to this page - this javascript interacts with our ajax components
		$headJS = "
					$(window).load(function() {
						jQuery.fx.off = true;
					});

					";

		// pack the javascript
		$packer = Yunk::getObject('JavaScriptPacker',array($headJS, 62, true, false));

		$packed = $packer->pack();

		$headJS = $packed;

		$this->arguments['headJS'] = $headJS;

	}

	public function run() {

		if (isset($_COOKIE['FirstVisitPop'])) {
			$this->arguments['FirstVisitPop'] = 1;
		} else {
			$this->arguments['FirstVisitPop'] = 0;
			setcookie('FirstVisitPop',1,0,'/');
		}

		// assign smarty template variables
		$this->arguments['THEFULLURL'] = THEFULLURL;
		$this->arguments['DIRURL'] = DIRURL;
		$this->arguments['FullUrlNoSlash'] = THEFULLURL_NO_SLASH;
		$this->arguments['PrimaryDomainURL'] = PRIMARY_DOMAIN_URL;
		$this->arguments['DomainName'] = RFC_DOMAIN_NAME;
		$this->arguments['SitemapURL'] = RFC_SITEMAP;
		$this->arguments['token'] = Yunk::getSessionVar('YunkToken');
		$this->arguments['permissions'] = Yunk::getSessionUserVar('Permissions');
		$this->arguments['YExtraMeta'] = '';
		$this->arguments['canonical'] = '';

		// admin pages
		$this->arguments['AdAdminPage'] = ADADMINPAGE;
		$this->arguments['CategoryAdminPage'] = CATEGORYADMINPAGE;
		$this->arguments['ClientPage'] = CLIENTPAGE;
		$this->arguments['CompanyPage'] = COMPANYPAGE;
		$this->arguments['ContentPage'] = CONTENTPAGE;
		$this->arguments['DashPage'] = DASHPAGE;
		$this->arguments['EmailPage'] = EMAILPAGE;
		$this->arguments['FeedAdminPage'] = FEEDADMINPAGE;
		$this->arguments['FeedCuratePage'] = FEEDCURATEPAGE;
		$this->arguments['GlossaryAdminPage'] = GLOSSARYADMINPAGE;
		$this->arguments['LeadPage'] = LEADPAGE;
		$this->arguments['MerchantPage'] = MERCHANTPAGE;
		$this->arguments['PageAdminPage'] = PAGEADMINPAGE;
		$this->arguments['MenuAdminPage'] = MENUADMINPAGE;
		$this->arguments['ProductPage'] = PRODUCTPAGE;
		$this->arguments['PublisherPage'] = PUBLISHERPAGE;
		$this->arguments['RegionAdminPage'] = REGIONADMINPAGE;
		$this->arguments['ReportPage'] = REPORTPAGE;
		$this->arguments['SEOImageAdminPage'] = SEOIMAGEADMINPAGE;
		$this->arguments['SRSPage'] = SRSPAGE;
		$this->arguments['SearchAboutPage'] = SEARCHABOUTPAGE;
		$this->arguments['SearchAdminPage'] = SEARCHADMINPAGE;
		$this->arguments['SearchArticleAdminPage'] = SEARCHARTICLEADMINPAGE;
		$this->arguments['SearchArticlePage'] = SEARCHARTICLEPAGE;
		$this->arguments['SearchCategoryPage'] = SEARCHCATEGORYPAGE;
		$this->arguments['SearchCredentialPage'] = SEARCHCREDENTIALPAGE;
		$this->arguments['SearchGroupPage'] = SEARCHGROUPPAGE;
		$this->arguments['SearchProfilePage'] = SEARCHPROFILEPAGE;
		$this->arguments['SearchRegionPage'] = SEARCHREGIONPAGE;
		$this->arguments['SearchSocialPage'] = SEARCHSOCIALPAGE;
		$this->arguments['SearchStaffPage'] = SEARCHSTAFFPAGE;
		$this->arguments['SearchTestimonialAdminPage'] = SEARCHTESTIMONIALADMINPAGE;
		$this->arguments['SearchTestimonialPage'] = SEARCHTESTIMONIALPAGE;
		$this->arguments['SubCategoryAdminPage'] = SUBCATEGORYADMINPAGE;
		$this->arguments['SystemPage'] = SYSTEMPAGE;
		$this->arguments['UserPage'] = USERPAGE;

		$this->arguments['CategoryAdminPageAdd'] = CATEGORYADMINPAGE_ADD;
		$this->arguments['FeedAdminPageAdd'] = FEEDADMINPAGE_ADD;
		$this->arguments['GlossaryAdminPageAdd'] = GLOSSARYADMINPAGE_ADD;
		$this->arguments['LeadPageAdd'] = LEADPAGE_ADD;
		$this->arguments['LeadPageMedAdd'] = LEADPAGEMED_ADD;
		$this->arguments['PageAdminPageAdd'] = PAGEADMINPAGE_ADD;
		$this->arguments['RegionAdminPageAdd'] = REGIONADMINPAGE_ADD;
		$this->arguments['SearchAdminListingAdd'] = SEARCHADMINPAGE_LISTING_ADD;
		$this->arguments['SearchAdminTopicAdd'] = SEARCHADMINPAGE_TOPIC_ADD;
		$this->arguments['SearchAdminTopicGroupAdd'] = SEARCHADMINPAGE_TOPICGROUP_ADD;
		$this->arguments['ArticleAdminPageAdd'] = SEARCHARTICLEADMINPAGE_ADD;
		$this->arguments['TestimonialAdminPageAdd'] = SEARCHTESTIMONIALADMINPAGE_ADD;
		$this->arguments['SEOImagePageAdd'] = SEOIMAGEADMINPAGE_ADD;
		$this->arguments['SEOImagePageBulkAdd'] = SEOIMAGEADMINPAGE_BULK_ADD;
		$this->arguments['SubCategoryAdminPageAdd'] = SUBCATEGORYADMINPAGE_ADD;
		$this->arguments['UserPageAdd'] = USERPAGE_ADD;

		// RED FROG COMPANY VARIABLES //
		$this->arguments['OurCompanyName'] = OUR_COMPANY_NAME;
		$this->arguments['OurCompanyNameShort'] = OUR_COMPANY_NAME_SHORT;
		$this->arguments['OurCompanyURL'] = OUR_COMPANY_URL;
		$this->arguments['OurCompanyPhone'] = OUR_COMPANY_PHONE;
		$this->arguments['OurCompanyPhoneLink'] = OUR_COMPANY_PHONE_LINK;
		$this->arguments['OurCompanyLogo'] = OUR_COMPANY_LOGO;
		$this->arguments['OurCompanyLogoAlt'] = OUR_COMPANY_LOGO_ALT;
		$this->arguments['OurCompanyPlatform'] = OUR_COMPANY_PLATFORM;
		$this->arguments['OurCompanyCDPVersion'] = OUR_COMPANY_CDP_VERSION;

		// CLIENT RELATED VARIABLES //
		$this->arguments['CompanyName'] = RFC_CO_NAME;
		$this->arguments['CompanyNameShort'] = RFC_CO_NAME_SHORT;
		$this->arguments['CompanySlogan'] = RFC_CO_SLOGAN;
		$this->arguments['CompanyDescription'] = RFC_CO_DESCRIP;
		$this->arguments['CompanyPhone'] = RFC_CO_PHONE;
		$this->arguments['CompanyPhoneLink'] = RFC_CO_PHONE_LINK;
		$this->arguments['CompanyEmail'] = RFC_CO_EMAIL;
		$this->arguments['CompanyStreet'] = RFC_CO_STREET;
		$this->arguments['CompanyCity'] = RFC_CO_CITY;
		$this->arguments['CompanyState'] = RFC_CO_STATE;
		$this->arguments['CompanyZip'] = RFC_CO_ZIP;
		$this->arguments['CompanyCountry'] = RFC_CO_COUNTRY;
		$this->arguments['monOpens'] = RFC_CO_MON_OPEN;
		$this->arguments['monCloses'] = RFC_CO_MON_CLOSE;
		$this->arguments['tueOpens'] = RFC_CO_TUE_OPEN;
		$this->arguments['tueCloses'] = RFC_CO_TUE_CLOSE;
		$this->arguments['wedOpens'] = RFC_CO_WED_OPEN;
		$this->arguments['wedCloses'] = RFC_CO_WED_CLOSE;
		$this->arguments['thuOpens'] = RFC_CO_THU_OPEN;
		$this->arguments['thuCloses'] = RFC_CO_THU_CLOSE;
		$this->arguments['friOpens'] = RFC_CO_FRI_OPEN;
		$this->arguments['friCloses'] = RFC_CO_FRI_CLOSE;
		$this->arguments['satOpens'] = RFC_CO_SAT_OPEN;
		$this->arguments['satCloses'] = RFC_CO_SAT_CLOSE;
		$this->arguments['sunOpens'] = RFC_CO_SUN_OPEN;
		$this->arguments['sunCloses'] = RFC_CO_SUN_CLOSE;
		$this->arguments['CompanyMap'] = RFC_CO_MAP_EMBED_URL;
		$this->arguments['CompanyMapLink'] = RFC_CO_MAP_LINK_URL;
		$this->arguments['CompanyEmailFrom'] = RFC_CO_EMAIL_FROM;
		$this->arguments['DomainName'] = RFC_DOMAIN_NAME;

		// CLIENT IMAGE VARIABLES //
		$this->arguments['CompanyLogo'] = RFC_CO_LOGO_URL;
		$this->arguments['BoxLogoColor'] = RFC_CO_BOX_LOGO_SVG;
		$this->arguments['BoxLogoWhite'] = RFC_CO_BOX_WHITE_SVG;
		$this->arguments['BannerLogoColor'] = RFC_CO_BANNER_COLOR_SVG;
		$this->arguments['BannerLogoWhite'] = RFC_CO_BANNER_WHITE_SVG;
		$this->arguments['BoxLogoColorPNG'] = RFC_CO_BOX_LOGO_PNG;
		$this->arguments['BoxLogoWhitePNG'] = RFC_CO_BOX_WHITE_PNG;
		$this->arguments['BannerLogoColorPNG'] = RFC_CO_BANNER_COLOR_PNG;
		$this->arguments['BannerLogoWhitePNG'] = RFC_CO_BANNER_WHITE_PNG;
		$this->arguments['ImgPlaceholder'] = FEATURED_IMG_PLACEHOLDER;
		$this->arguments['ImgPlaceholderThumb'] = FEATURED_THUMB_PLACEHOLDER;
		$this->arguments['CompanyLogoAlt'] = RFC_CO_LOGO_ALT;
		$this->arguments['HeaderLogoAlt'] = RFC_HEADER_LOGO_ALT;
		$this->arguments['FooterLogoAlt'] = RFC_FOOTER_LOGO_ALT;
		// for structured data markup //
		$this->arguments['Logo1x1'] = LOGO_1X1;
		$this->arguments['Logo4x3'] = LOGO_4X3;
		$this->arguments['Logo16x9'] = LOGO_16X9;

		// PAGE HEADER IMAGES //
		$this->arguments['HeaderImgAuthFeed'] = HEADER_IMG_AUTH_FEED;
		$this->arguments['HeaderImgGeo'] = HEADER_IMG_GEO;
		$this->arguments['HeaderImgFeed'] = HEADER_IMG_FEED;
		$this->arguments['HeaderImgArticle'] = HEADER_IMG_ARTICLE;
		$this->arguments['HeaderImgGloss'] = HEADER_IMG_GLOSS;
		$this->arguments['HeaderImgPages'] = HEADER_IMG_PAGES;
		$this->arguments['HeaderImgPagesFull'] = HEADER_IMG_PAGES_FULL;
		$this->arguments['HeaderImgTopic'] = HEADER_IMG_TOPIC;
		$this->arguments['HeaderImgSubtopic'] = HEADER_IMG_SUBTOPIC;
		$this->arguments['HeaderImgAll'] = HEADER_IMG_ALL;

		// *depricated image variables*
		$this->arguments['CompanyLogoInv'] = RFC_COMPANY_LOGO_INVERTED;
		$this->arguments['HeaderLogoSM'] = RFC_HEADER_LOGO_SM;
		$this->arguments['HeaderLogoLG'] = RFC_HEADER_LOGO_LG;
		$this->arguments['HeaderLogoSVG'] = RFC_HEADER_LOGO_SVG;
		$this->arguments['FooterLogo'] = RFC_FOOTER_LOGO;

		// CLIENT SOCIAL MEDIA //
		$this->arguments['SocMedFacebookFull'] = PROP_SOCMED_FACEBOOK_FULLURL;
		$this->arguments['SocMedTwitterFull'] = PROP_SOCMED_TWITTER_FULLURL;
		$this->arguments['SocMedYouTube'] = PROP_SOCMED_YOUTUBE;
		$this->arguments['SocMedInstagram'] = PROP_SOCMED_INSTAGRAM;
		$this->arguments['SocMedLinkedin'] = PROP_SOCMED_LINKEDIN;
		$this->arguments['SocMedPinterest'] = PROP_SOCMED_PINTEREST;
		$this->arguments['SocMedGoogle'] = PROP_SOCMED_GOOGLE; // #!! DON'T NEED !!#
		$this->arguments['SocMedFacebookShort'] = PROP_SOCMED_FACEBOOK_SHORTURL; // #!! DON'T NEED !!#
		$this->arguments['SocMedTwitterShort'] = PROP_SOCMED_TWITTER_SHORTURL; // #!! DON'T NEED !!#
		$this->arguments['SocMedTwitterHandle'] = PROP_SOCMED_TWITTER_HANDLE; // #!! DON'T NEED !!#

		// CLIENT MARKUP TYPES & PROPERTIES //
		$this->arguments['orgType'] = SCRIPT_ORG_TYPE;
		$this->arguments['AudienceType'] = TYPE_SCHEMA_AUD;
		$this->arguments['ContentAudience1'] = PROP_AUDIENCE_CONTENT_TYPE1;
		$this->arguments['ContentAudience2'] = PROP_AUDIENCE_CONTENT_TYPE2;
		$this->arguments['ContentAudience3'] = PROP_AUDIENCE_CONTENT_TYPE3;
		$this->arguments['AudienceScript'] = SCRIPT_AUDIENCE;
		$this->arguments['AudienceScriptRegion'] = SCRIPT_AUDIENCE_WITHREGION;
		$this->arguments['CompanySpecialty1'] = PROP_SPECIALTY1;
		$this->arguments['CompanySpecialty2'] = PROP_SPECIALTY2;
		$this->arguments['CompanySpecialty3'] = PROP_SPECIALTY3;
		$this->arguments['HomePageTitle'] = PAGE_HOME_TITLE;
		$this->arguments['PropMainEntity'] = PROP_MAIN_ENT; // #!! DON'T NEED !!#
		$this->arguments['MemberOfOrgOne'] = PROP_MEMBEROF_ORG1; // #!! DON'T NEED !!#
		$this->arguments['MemberOfOrgOneURL'] = PROP_MEMBEROF_ORG1_URL; // #!! DON'T NEED !!#
		$this->arguments['MemberOfOrgTwo'] = PROP_MEMBEROF_ORG2; // #!! DON'T NEED !!#
		$this->arguments['MemberOfOrgTwoURL'] = PROP_MEMBEROF_ORG2_URL; // #!! DON'T NEED !!#
		$this->arguments['MemberOfOrgThree'] = PROP_MEMBEROF_ORG3; // #!! DON'T NEED !!#
		$this->arguments['MemberOfOrgThreeURL'] = PROP_MEMBEROF_ORG3_URL; // #!! DON'T NEED !!#
		$this->arguments['MemberOfOrgFour'] = PROP_MEMBEROF_ORG4; // #!! DON'T NEED !!#
		$this->arguments['MemberOfOrgFourURL'] = PROP_MEMBEROF_ORG4_URL; // #!! DON'T NEED !!#

		// CLIENT HEADER/FOOTER DATA //
		$this->arguments['AssignedTemplateVariables'] = ASSIGNED_VARIABLES;
		$this->arguments['ScriptSchemaGKG'] = SCRIPT_SCHEMA_GKG;
		$this->arguments['GoogleSearchConsoleKey'] = RFC_GOOGLE_SEARCH_CONSOLE_KEY;
		$this->arguments['GATrackingID'] = RFC_GOOGLE_ANALYTICS_TRACKING_ID;
		$this->arguments['GATrackingScript'] = RFC_GOOGLE_ANALYTICS_TRACKING_SCRIPT;
		$this->arguments['AnalyticsAPIID'] = RFC_GOOGLE_ANALYTICS_API_ID;
		$this->arguments['FacebookAppID'] = PROP_SOCMED_FACEBOOK_APPID;
		$this->arguments['FBPixelID'] = RFC_FACEBOOK_PIXEL_ID;
		$this->arguments['FBPixelScript'] = RFC_FACEBOOK_PIXEL_SCRIPT;
		$this->arguments['DNSPrefetch'] = RFC_DNS_PREFETCH;
		$this->arguments['FoundingYear'] = PROP_FOUND_YEAR;
		$this->arguments['StandardCharacters'] = STANDARD_CHARACTERS;
		$this->arguments['GoogleBadge'] = RFC_GOOGLE_BADGE; // #!! DON'T NEED !!#

		// PAGE WIDGET VARIABLES //
		// home widget
		$this->arguments['HomePageWidgetDisplay'] = HOME_PAGE_WIDGET_DISPLAY;
		$this->arguments['HomePageWidgetID'] = HOME_PAGE_WIDGET_ID;
		$this->arguments['HomePageWidgetType'] = HOME_PAGE_WIDGET_TYPE;
		// article widgets
		$this->arguments['ArticleFormDisplay'] = ARTICLE_FORM_DISPLAY;
		$this->arguments['ArticleCTADisplay'] = ARTICLE_CTA_DISPLAY;
		$this->arguments['ArticleSectionDisplay'] = ARTICLE_SECTION_DISPLAY;
		$this->arguments['LatestByAuthorDisplay'] = LATEST_BY_AUTHOR_DISPLAY;
		$this->arguments['ArticleCardLgDisplay'] = ARTICLE_CARD_LG_DISPLAY;
		$this->arguments['ArticleCarouselDisplay'] = ARTICLE_CAROUSEL_DISPLAY;
		$this->arguments['ArticleCardSmDisplay'] = ARTICLE_CARD_SM_DISPLAY;
		$this->arguments['ArticleTwitterDisplay'] = ARTICLE_TWITTER_DISPLAY;
		$this->arguments['ArticleCardLgTopID'] = ARTICLE_CARD_LG_TOP_ID;
		$this->arguments['ArticleCardLgMidID'] = ARTICLE_CARD_LG_MID_ID;
		$this->arguments['ArticleCardLgBotID'] = ARTICLE_CARD_LG_BOT_ID;
		$this->arguments['ArticleCarouselTopID'] = ARTICLE_CAROUSEL_TOP_ID;
		$this->arguments['ArticleCarouselMidID'] = ARTICLE_CAROUSEL_MID_ID;
		$this->arguments['ArticleCarouselBotID'] = ARTICLE_CAROUSEL_BOT_ID;
		$this->arguments['ArticleCardSmTopID'] = ARTICLE_CARD_SM_TOP_ID;
		$this->arguments['ArticleCardSmMidID'] = ARTICLE_CARD_SM_MID_ID;
		$this->arguments['ArticleCardSmBotID'] = ARTICLE_CARD_SM_BOT_ID;
		$this->arguments['ArticleCardLgTopType'] = ARTICLE_CARD_LG_TOP_TYPE;
		$this->arguments['ArticleCardLgMidType'] = ARTICLE_CARD_LG_MID_TYPE;
		$this->arguments['ArticleCardLgBotType'] = ARTICLE_CARD_LG_BOT_TYPE;
		$this->arguments['ArticleCarouselTopType'] = ARTICLE_CAROUSEL_TOP_TYPE;
		$this->arguments['ArticleCarouselMidType'] = ARTICLE_CAROUSEL_MID_TYPE;
		$this->arguments['ArticleCarouselBotType'] = ARTICLE_CAROUSEL_BOT_TYPE;
		$this->arguments['ArticleCardSmTopType'] = ARTICLE_CARD_SM_TOP_TYPE;
		$this->arguments['ArticleCardSmMidType'] = ARTICLE_CARD_SM_MID_TYPE;
		$this->arguments['ArticleCardSmBotType'] = ARTICLE_CARD_SM_BOT_TYPE;
		$this->arguments['ArticleCarouselTopSpeed'] = ARTICLE_CAROUSEL_TOP_SPEED;
		$this->arguments['ArticleCarouselMidSpeed'] = ARTICLE_CAROUSEL_MID_SPEED;
		$this->arguments['ArticleCarouselBotSpeed'] = ARTICLE_CAROUSEL_BOT_SPEED;
		// foundation page widgets
		$this->arguments['PageFormDisplay'] = PAGE_FORM_DISPLAY;
		$this->arguments['PageCTADisplay'] = PAGE_CTA_DISPLAY;
		$this->arguments['PageSectionDisplay'] = PAGE_SECTION_DISPLAY;
		$this->arguments['PageCardLgDisplay'] = PAGE_CARD_LG_DISPLAY;
		$this->arguments['PageCarouselDisplay'] = PAGE_CAROUSEL_DISPLAY;
		$this->arguments['PageCardSmDisplay'] = PAGE_CARD_SM_DISPLAY;
		$this->arguments['PageTwitterDisplay'] = PAGE_TWITTER_DISPLAY;
		$this->arguments['PageCardLgTopID'] = PAGE_CARD_LG_TOP_ID;
		$this->arguments['PageCardLgMidID'] = PAGE_CARD_LG_MID_ID;
		$this->arguments['PageCardLgBotID'] = PAGE_CARD_LG_BOT_ID;
		$this->arguments['PageCarouselTopID'] = PAGE_CAROUSEL_TOP_ID;
		$this->arguments['PageCarouselMidID'] = PAGE_CAROUSEL_MID_ID;
		$this->arguments['PageCarouselBotID'] = PAGE_CAROUSEL_BOT_ID;
		$this->arguments['PageCardSmTopID'] = PAGE_CARD_SM_TOP_ID;
		$this->arguments['PageCardSmMidID'] = PAGE_CARD_SM_MID_ID;
		$this->arguments['PageCardSmBotID'] = PAGE_CARD_SM_BOT_ID;
		$this->arguments['PageCardLgTopType'] = PAGE_CARD_LG_TOP_TYPE;
		$this->arguments['PageCardLgMidType'] = PAGE_CARD_LG_MID_TYPE;
		$this->arguments['PageCardLgBotType'] = PAGE_CARD_LG_BOT_TYPE;
		$this->arguments['PageCarouselTopType'] = PAGE_CAROUSEL_TOP_TYPE;
		$this->arguments['PageCarouselMidType'] = PAGE_CAROUSEL_MID_TYPE;
		$this->arguments['PageCarouselBotType'] = PAGE_CAROUSEL_BOT_TYPE;
		$this->arguments['PageCardSmTopType'] = PAGE_CARD_SM_TOP_TYPE;
		$this->arguments['PageCardSmMidType'] = PAGE_CARD_SM_MID_TYPE;
		$this->arguments['PageCardSmBotType'] = PAGE_CARD_SM_BOT_TYPE;
		$this->arguments['PageCarouselTopSpeed'] = PAGE_CAROUSEL_TOP_SPEED;
		$this->arguments['PageCarouselMidSpeed'] = PAGE_CAROUSEL_MID_SPEED;
		$this->arguments['PageCarouselBotSpeed'] = PAGE_CAROUSEL_BOT_SPEED;
		// geocat parent widgets
		$this->arguments['GeoParentFormDisplay'] = GEO_PARENT_FORM_DISPLAY;
		$this->arguments['GeoParentCTADisplay'] = GEO_PARENT_CTA_DISPLAY;
		$this->arguments['GeoParentSectionDisplay'] = GEO_PARENT_SECTION_DISPLAY;
		$this->arguments['GeoParentLinksDisplay'] = GEO_PARENT_LINKS_DISPLAY;
		$this->arguments['GeoParentCardLgDisplay'] = GEO_PARENT_CARD_LG_DISPLAY;
		$this->arguments['GeoParentCarouselDisplay'] = GEO_PARENT_CAROUSEL_DISPLAY;
		$this->arguments['GeoParentCardSmDisplay'] = GEO_PARENT_CARD_SM_DISPLAY;
		$this->arguments['GeoParentTwitterDisplay'] = GEO_PARENT_TWITTER_DISPLAY;
		$this->arguments['GeoParentCardLgTopID'] = GEO_PARENT_CARD_LG_TOP_ID;
		$this->arguments['GeoParentCardLgMidID'] = GEO_PARENT_CARD_LG_MID_ID;
		$this->arguments['GeoParentCardLgBotID'] = GEO_PARENT_CARD_LG_BOT_ID;
		$this->arguments['GeoParentCarouselTopID'] = GEO_PARENT_CAROUSEL_TOP_ID;
		$this->arguments['GeoParentCarouselMidID'] = GEO_PARENT_CAROUSEL_MID_ID;
		$this->arguments['GeoParentCarouselBotID'] = GEO_PARENT_CAROUSEL_BOT_ID;
		$this->arguments['GeoParentCardSmTopID'] = GEO_PARENT_CARD_SM_TOP_ID;
		$this->arguments['GeoParentCardSmMidID'] = GEO_PARENT_CARD_SM_MID_ID;
		$this->arguments['GeoParentCardSmBotID'] = GEO_PARENT_CARD_SM_BOT_ID;
		$this->arguments['GeoParentCardLgTopType'] = GEO_PARENT_CARD_LG_TOP_TYPE;
		$this->arguments['GeoParentCardLgMidType'] = GEO_PARENT_CARD_LG_MID_TYPE;
		$this->arguments['GeoParentCardLgBotType'] = GEO_PARENT_CARD_LG_BOT_TYPE;
		$this->arguments['GeoParentCarouselTopType'] = GEO_PARENT_CAROUSEL_TOP_TYPE;
		$this->arguments['GeoParentCarouselMidType'] = GEO_PARENT_CAROUSEL_MID_TYPE;
		$this->arguments['GeoParentCarouselBotType'] = GEO_PARENT_CAROUSEL_BOT_TYPE;
		$this->arguments['GeoParentCardSmTopType'] = GEO_PARENT_CARD_SM_TOP_TYPE;
		$this->arguments['GeoParentCardSmMidType'] = GEO_PARENT_CARD_SM_MID_TYPE;
		$this->arguments['GeoParentCardSmBotType'] = GEO_PARENT_CARD_SM_BOT_TYPE;
		$this->arguments['GeoParentCarouselTopSpeed'] = GEO_PARENT_CAROUSEL_TOP_SPEED;
		$this->arguments['GeoParentCarouselMidSpeed'] = GEO_PARENT_CAROUSEL_MID_SPEED;
		$this->arguments['GeoParentCarouselBotSpeed'] = GEO_PARENT_CAROUSEL_BOT_SPEED;
		// geocat state widgets
		$this->arguments['GeoStateFormDisplay'] = GEO_STATE_FORM_DISPLAY;
		$this->arguments['GeoStateCTADisplay'] = GEO_STATE_CTA_DISPLAY;
		$this->arguments['GeoStateSectionDisplay'] = GEO_STATE_SECTION_DISPLAY;
		$this->arguments['GeoStateLinksDisplay'] = GEO_STATE_LINKS_DISPLAY;
		$this->arguments['GeoStateCardLgDisplay'] = GEO_STATE_CARD_LG_DISPLAY;
		$this->arguments['GeoStateCarouselDisplay'] = GEO_STATE_CAROUSEL_DISPLAY;
		$this->arguments['GeoStateCardSmDisplay'] = GEO_STATE_CARD_SM_DISPLAY;
		$this->arguments['GeoStateTwitterDisplay'] = GEO_STATE_TWITTER_DISPLAY;
		$this->arguments['GeoStateCardLgTopID'] = GEO_STATE_CARD_LG_TOP_ID;
		$this->arguments['GeoStateCardLgMidID'] = GEO_STATE_CARD_LG_MID_ID;
		$this->arguments['GeoStateCardLgBotID'] = GEO_STATE_CARD_LG_BOT_ID;
		$this->arguments['GeoStateCarouselTopID'] = GEO_STATE_CAROUSEL_TOP_ID;
		$this->arguments['GeoStateCarouselMidID'] = GEO_STATE_CAROUSEL_MID_ID;
		$this->arguments['GeoStateCarouselBotID'] = GEO_STATE_CAROUSEL_BOT_ID;
		$this->arguments['GeoStateCardSmTopID'] = GEO_STATE_CARD_SM_TOP_ID;
		$this->arguments['GeoStateCardSmMidID'] = GEO_STATE_CARD_SM_MID_ID;
		$this->arguments['GeoStateCardSmBotID'] = GEO_STATE_CARD_SM_BOT_ID;
		$this->arguments['GeoStateCardLgTopType'] = GEO_STATE_CARD_LG_TOP_TYPE;
		$this->arguments['GeoStateCardLgMidType'] = GEO_STATE_CARD_LG_MID_TYPE;
		$this->arguments['GeoStateCardLgBotType'] = GEO_STATE_CARD_LG_BOT_TYPE;
		$this->arguments['GeoStateCarouselTopType'] = GEO_STATE_CAROUSEL_TOP_TYPE;
		$this->arguments['GeoStateCarouselMidType'] = GEO_STATE_CAROUSEL_MID_TYPE;
		$this->arguments['GeoStateCarouselBotType'] = GEO_STATE_CAROUSEL_BOT_TYPE;
		$this->arguments['GeoStateCardSmTopType'] = GEO_STATE_CARD_SM_TOP_TYPE;
		$this->arguments['GeoStateCardSmMidType'] = GEO_STATE_CARD_SM_MID_TYPE;
		$this->arguments['GeoStateCardSmBotType'] = GEO_STATE_CARD_SM_BOT_TYPE;
		$this->arguments['GeoStateCarouselTopSpeed'] = GEO_STATE_CAROUSEL_TOP_SPEED;
		$this->arguments['GeoStateCarouselMidSpeed'] = GEO_STATE_CAROUSEL_MID_SPEED;
		$this->arguments['GeoStateCarouselBotSpeed'] = GEO_STATE_CAROUSEL_BOT_SPEED;
		// geocat city widgets
		$this->arguments['GeoCityFormDisplay'] = GEO_CITY_FORM_DISPLAY;
		$this->arguments['GeoCityCTADisplay'] = GEO_CITY_CTA_DISPLAY;
		$this->arguments['GeoCitySectionDisplay'] = GEO_CITY_SECTION_DISPLAY;
		$this->arguments['GeoCityLinksDisplay'] = GEO_CITY_LINKS_DISPLAY;
		$this->arguments['GeoCityCardLgDisplay'] = GEO_CITY_CARD_LG_DISPLAY;
		$this->arguments['GeoCityCarouselDisplay'] = GEO_CITY_CAROUSEL_DISPLAY;
		$this->arguments['GeoCityCardSmDisplay'] = GEO_CITY_CARD_SM_DISPLAY;
		$this->arguments['GeoCityTwitterDisplay'] = GEO_CITY_TWITTER_DISPLAY;
		$this->arguments['GeoCityCardLgTopID'] = GEO_CITY_CARD_LG_TOP_ID;
		$this->arguments['GeoCityCardLgMidID'] = GEO_CITY_CARD_LG_MID_ID;
		$this->arguments['GeoCityCardLgBotID'] = GEO_CITY_CARD_LG_BOT_ID;
		$this->arguments['GeoCityCarouselTopID'] = GEO_CITY_CAROUSEL_TOP_ID;
		$this->arguments['GeoCityCarouselMidID'] = GEO_CITY_CAROUSEL_MID_ID;
		$this->arguments['GeoCityCarouselBotID'] = GEO_CITY_CAROUSEL_BOT_ID;
		$this->arguments['GeoCityCardSmTopID'] = GEO_CITY_CARD_SM_TOP_ID;
		$this->arguments['GeoCityCardSmMidID'] = GEO_CITY_CARD_SM_MID_ID;
		$this->arguments['GeoCityCardSmBotID'] = GEO_CITY_CARD_SM_BOT_ID;
		$this->arguments['GeoCityCardLgTopType'] = GEO_CITY_CARD_LG_TOP_TYPE;
		$this->arguments['GeoCityCardLgMidType'] = GEO_CITY_CARD_LG_MID_TYPE;
		$this->arguments['GeoCityCardLgBotType'] = GEO_CITY_CARD_LG_BOT_TYPE;
		$this->arguments['GeoCityCarouselTopType'] = GEO_CITY_CAROUSEL_TOP_TYPE;
		$this->arguments['GeoCityCarouselMidType'] = GEO_CITY_CAROUSEL_MID_TYPE;
		$this->arguments['GeoCityCarouselBotType'] = GEO_CITY_CAROUSEL_BOT_TYPE;
		$this->arguments['GeoCityCardSmTopType'] = GEO_CITY_CARD_SM_TOP_TYPE;
		$this->arguments['GeoCityCardSmMidType'] = GEO_CITY_CARD_SM_MID_TYPE;
		$this->arguments['GeoCityCardSmBotType'] = GEO_CITY_CARD_SM_BOT_TYPE;
		$this->arguments['GeoCityCarouselTopSpeed'] = GEO_CITY_CAROUSEL_TOP_SPEED;
		$this->arguments['GeoCityCarouselMidSpeed'] = GEO_CITY_CAROUSEL_MID_SPEED;
		$this->arguments['GeoCityCarouselBotSpeed'] = GEO_CITY_CAROUSEL_BOT_SPEED;
		// topic (group) widgets
		$this->arguments['TopicFormDisplay'] = TOPIC_FORM_DISPLAY;
		$this->arguments['TopicCTADisplay'] = TOPIC_CTA_DISPLAY;
		$this->arguments['TopicSectionDisplay'] = TOPIC_SECTION_DISPLAY;
		// $this->arguments['TopicCardLgDisplay'] = TOPIC_CARD_LG_DISPLAY;
		$this->arguments['TopicCarouselDisplay'] = TOPIC_CAROUSEL_DISPLAY;
		$this->arguments['TopicCardSmDisplay'] = TOPIC_CARD_SM_DISPLAY;
		$this->arguments['TopicTwitterDisplay'] = TOPIC_TWITTER_DISPLAY;
		// $this->arguments['TopicCardLgTopID'] = TOPIC_CARD_LG_TOP_ID;
		// $this->arguments['TopicCardLgMidID'] = TOPIC_CARD_LG_MID_ID;
		// $this->arguments['TopicCardLgBotID'] = TOPIC_CARD_LG_BOT_ID;
		$this->arguments['TopicCarouselTopID'] = TOPIC_CAROUSEL_TOP_ID;
		// $this->arguments['TopicCarouselMidID'] = TOPIC_CAROUSEL_MID_ID;
		// $this->arguments['TopicCarouselBotID'] = TOPIC_CAROUSEL_BOT_ID;
		$this->arguments['TopicCardSmTopID'] = TOPIC_CARD_SM_TOP_ID;
		// $this->arguments['TopicCardSmMidID'] = TOPIC_CARD_SM_MID_ID;
		// $this->arguments['TopicCardSmBotID'] = TOPIC_CARD_SM_BOT_ID;
		// $this->arguments['TopicCardLgTopType'] = TOPIC_CARD_LG_TOP_TYPE;
		// $this->arguments['TopicCardLgMidType'] = TOPIC_CARD_LG_MID_TYPE;
		// $this->arguments['TopicCardLgBotType'] = TOPIC_CARD_LG_BOT_TYPE;
		$this->arguments['TopicCarouselTopType'] = TOPIC_CAROUSEL_TOP_TYPE;
		// $this->arguments['TopicCarouselMidType'] = TOPIC_CAROUSEL_MID_TYPE;
		// $this->arguments['TopicCarouselBotType'] = TOPIC_CAROUSEL_BOT_TYPE;
		$this->arguments['TopicCardSmTopType'] = TOPIC_CARD_SM_TOP_TYPE;
		// $this->arguments['TopicCardSmMidType'] = TOPIC_CARD_SM_MID_TYPE;
		// $this->arguments['TopicCardSmBotType'] = TOPIC_CARD_SM_BOT_TYPE;
		$this->arguments['TopicCarouselTopSpeed'] = TOPIC_CAROUSEL_TOP_SPEED;
		// $this->arguments['TopicCarouselMidSpeed'] = TOPIC_CAROUSEL_MID_SPEED;
		// $this->arguments['TopicCarouselBotSpeed'] = TOPIC_CAROUSEL_BOT_SPEED;
		// subtopic widgets
		$this->arguments['SubtopicFormDisplay'] = SUBTOPIC_FORM_DISPLAY;
		$this->arguments['SubtopicCTADisplay'] = SUBTOPIC_CTA_DISPLAY;
		$this->arguments['SubtopicSectionDisplay'] = SUBTOPIC_SECTION_DISPLAY;
		$this->arguments['SubtopicCardLgDisplay'] = SUBTOPIC_CARD_LG_DISPLAY;
		$this->arguments['SubtopicCarouselDisplay'] = SUBTOPIC_CAROUSEL_DISPLAY;
		$this->arguments['SubtopicCardSmDisplay'] = SUBTOPIC_CARD_SM_DISPLAY;
		$this->arguments['SubtopicTwitterDisplay'] = SUBTOPIC_TWITTER_DISPLAY;
		$this->arguments['SubtopicCardLgTopID'] = SUBTOPIC_CARD_LG_TOP_ID;
		$this->arguments['SubtopicCardLgMidID'] = SUBTOPIC_CARD_LG_MID_ID;
		$this->arguments['SubtopicCardLgBotID'] = SUBTOPIC_CARD_LG_BOT_ID;
		$this->arguments['SubtopicCarouselTopID'] = SUBTOPIC_CAROUSEL_TOP_ID;
		$this->arguments['SubtopicCarouselMidID'] = SUBTOPIC_CAROUSEL_MID_ID;
		$this->arguments['SubtopicCarouselBotID'] = SUBTOPIC_CAROUSEL_BOT_ID;
		$this->arguments['SubtopicCardSmTopID'] = SUBTOPIC_CARD_SM_TOP_ID;
		$this->arguments['SubtopicCardSmMidID'] = SUBTOPIC_CARD_SM_MID_ID;
		$this->arguments['SubtopicCardSmBotID'] = SUBTOPIC_CARD_SM_BOT_ID;
		$this->arguments['SubtopicCardLgTopType'] = SUBTOPIC_CARD_LG_TOP_TYPE;
		$this->arguments['SubtopicCardLgMidType'] = SUBTOPIC_CARD_LG_MID_TYPE;
		$this->arguments['SubtopicCardLgBotType'] = SUBTOPIC_CARD_LG_BOT_TYPE;
		$this->arguments['SubtopicCarouselTopType'] = SUBTOPIC_CAROUSEL_TOP_TYPE;
		$this->arguments['SubtopicCarouselMidType'] = SUBTOPIC_CAROUSEL_MID_TYPE;
		$this->arguments['SubtopicCarouselBotType'] = SUBTOPIC_CAROUSEL_BOT_TYPE;
		$this->arguments['SubtopicCardSmTopType'] = SUBTOPIC_CARD_SM_TOP_TYPE;
		$this->arguments['SubtopicCardSmMidType'] = SUBTOPIC_CARD_SM_MID_TYPE;
		$this->arguments['SubtopicCardSmBotType'] = SUBTOPIC_CARD_SM_BOT_TYPE;
		$this->arguments['SubtopicCarouselTopSpeed'] = SUBTOPIC_CAROUSEL_TOP_SPEED;
		$this->arguments['SubtopicCarouselMidSpeed'] = SUBTOPIC_CAROUSEL_MID_SPEED;
		$this->arguments['SubtopicCarouselBotSpeed'] = SUBTOPIC_CAROUSEL_BOT_SPEED;
		// author page widgets
		$this->arguments['AuthorTwitterDisplay'] = AUTHOR_TWITTER_DISPLAY;
		$this->arguments['AuthorCarouselID'] = AUTHOR_CAROUSEL_ID;
		$this->arguments['AuthorCarouselType'] = AUTHOR_CAROUSEL_TYPE;
		// footer widget
		$this->arguments['FooterWidgetDisplay'] = FOOTER_WIDGET_DISPLAY;
		$this->arguments['FooterWidgetID'] = FOOTER_WIDGET_ID;
		$this->arguments['FooterWidgetType'] = FOOTER_WIDGET_TYPE;
		// form variables
		$this->arguments['FormName'] = RFC_WIDG_FORM_NAME;
		$this->arguments['FormActionURL'] = RFC_WIDG_FORM_ACTION_URL;
		$this->arguments['FormReturnURL'] = RFC_WIDG_FORM_THANKS_URL;
		$this->arguments['FormCampaignID'] = RFC_WIDG_FORM_CAMPAIGN_ID;
		$this->arguments['FormFirstName'] = RFC_WIDG_FORM_FIRST_NAME;
		$this->arguments['FormLastName'] = RFC_WIDG_FORM_LAST_NAME;
		$this->arguments['FormEmail'] = RFC_WIDG_FORM_EMAIL_ADDRESS;
		$this->arguments['FormPhone'] = RFC_WIDG_FORM_TELEPHONE;
		$this->arguments['FormComment'] = RFC_WIDG_FORM_COMMENT;
		$this->arguments['FormSubmit'] = RFC_WIDG_FORM_SUBMIT;
		$this->arguments['RecaptchaKey'] = RFC_WIDG_FORM_RECAPTCHA_KEY;
		$this->arguments['RecaptchaSecret'] = RFC_WIDG_FORM_RECAPTCHA_SECRETKEY;
		// widget variables
		$this->arguments['WidgTopicGroupTitle'] = RFC_WIDG_TOPIC_GROUP_TITLE;
		$this->arguments['WidgFormTitle'] = RFC_WIDG_FORM_TITLE;
		$this->arguments['RFFF_RECAPTCHA_KEY'] = RFFF_RECAPTCHA_KEY;
		$this->arguments['RFFF_THANKS_URL'] = RFFF_THANKS_URL;
		$this->arguments['RFFF_WIDGET_TITLE'] = RFFF_WIDGET_TITLE;

		// RED FROG HEADER/FOOTER DATA //
		$this->arguments['BackHeaderCSS'] = BACK_HEADER_CSS;
		$this->arguments['BackHeaderJavascript'] = BACK_HEADER_JAVASCRIPT;
		$this->arguments['BackFooterJavascript'] = BACK_FOOTER_JAVASCRIPT;
		$this->arguments['PageHeaderTemplate'] = PAGE_HEADER_TEMPLATE;
		$this->arguments['BodyLitetooltipJS'] = BODY_LITETOOLTIP_JAVASCRIPT;

		// RED FROG ADMIN PAGES VARIABLES //
    $this->arguments['GoogleSheetsKeywordsLink'] = GOOGLE_SHEETS_KEYWORDS_LINK;
    $this->arguments['GoogleSheetsContentPlan'] = GOOGLE_SHEETS_CONTENT_PLAN;
		$this->arguments['WordCounterEmbed'] = WORD_COUNTER_EMBED;
		$this->arguments['FeaturedImageUploadButton'] = FEATURED_IMAGE_UPLOAD_BUTTON;
		$this->arguments['FeaturedImageUploadGeoP'] = FEATURED_IMAGE_UPLOAD_GEO_PARENT;
		$this->arguments['FeaturedImageUploadGeoS'] = FEATURED_IMAGE_UPLOAD_GEO_STATE;
		$this->arguments['FeaturedImageUploadGeoC'] = FEATURED_IMAGE_UPLOAD_GEO_CITY;

		// RED FROG ADMIN BUTTONS //
		$this->arguments['ButtonViewO'] = BUTTON_VIEWO;
		$this->arguments['ButtonSaveUpdateO'] = BUTTON_SAVE_UPDATEO;
		$this->arguments['ButtonSaveUpdateGeo'] = BUTTON_SAVE_UPDATE_GEO;
		$this->arguments['ButtonSaveUpdateIntro'] = BUTTON_SAVE_UPDATE_INTRO;
		$this->arguments['ButtonSaveUpdateDefaultO'] = BUTTON_SAVE_UPDATE_DEFAULTO;
		$this->arguments['ButtonSaveUpdateExtO'] = BUTTON_SAVE_UPDATE_EXTO;
		$this->arguments['ButtonSaveNewO'] = BUTTON_SAVE_NEWO;
		$this->arguments['ButtonSaveNewExtO'] = BUTTON_SAVE_NEW_EXTO;
		$this->arguments['ButtonClose'] = BUTTON_CLOSE;

		// RED FROG TOOLTIPS FOR ADMIN PAGES //
		$this->arguments['TipLinkSEOTips'] = TIP_LINK_SEOTIPS;
		$this->arguments['TipAdminUploadImage'] = TIP_ADMIN_UPLOAD_IMAGE;
		$this->arguments['TipAdminUploadImage2'] = TIP_ADMIN_UPLOAD_IMAGE_TWO;
		$this->arguments['TipAdminUploadImage3'] = TIP_ADMIN_UPLOAD_IMAGE_THREE;
		$this->arguments['TipAdminSectionChoose'] = TIP_ADMIN_SECTION_CHOOSE;
		$this->arguments['TipAdminSubTopicChoose'] = TIP_ADMIN_SUBTOPIC_CHOOSE;
		$this->arguments['TipAdminArticleTitle'] = TIP_ADMIN_ARTICLE_TITLE;
		$this->arguments['TipAdminArticleContentOne'] = TIP_ADMIN_ARTICLE_CONTENT_ONE;
		$this->arguments['TipAdminArticleContentTwo'] = TIP_ADMIN_ARTICLE_CONTENT_TWO;
		$this->arguments['TipAdminArticleTags'] = TIP_ADMIN_ARTICLE_TAGS;
		$this->arguments['TipAdminArticleCanon'] = TIP_ADMIN_ARTICLE_CANON;
		$this->arguments['TipAdminPagesTitle'] = TIP_ADMIN_PAGES_TITLE;
		$this->arguments['TipAdminPagesContent'] = TIP_ADMIN_PAGES_CONTENT;
		$this->arguments['TipAdminPagesDescrip'] = TIP_ADMIN_PAGES_DESCRIP;
		$this->arguments['TipAdminPagesParam'] = TIP_ADMIN_PAGES_PARAM;
		$this->arguments['TipAdminTopicTitle'] = TIP_ADMIN_TOPIC_TITLE;
		$this->arguments['TipAdminTopicContent'] = TIP_ADMIN_TOPIC_CONTENT;
		$this->arguments['TipAdminTopicGeo'] = TIP_ADMIN_TOPIC_GEO;
		$this->arguments['TipAdminSubtopicTitle'] = TIP_ADMIN_SUBTOPIC_TITLE;
		$this->arguments['TipAdminSubtopicContent'] = TIP_ADMIN_SUBTOPIC_CONTENT;
		$this->arguments['TipAdminSubtopicTopic'] = TIP_ADMIN_SUBTOPIC_TOPIC;
		$this->arguments['TipAdminListing'] = TIP_ADMIN_LISTING;
		$this->arguments['TipAdminGeoCatTitle'] = TIP_ADMIN_GEOCAT_TITLE;
		$this->arguments['TipAdminGeoCatParentContent'] = TIP_ADMIN_GEOCAT_PARENT_CONTENT;
		$this->arguments['TipAdminGeoCatStateContent1'] = TIP_ADMIN_GEOCAT_STATE_CONTENT_ONE;
		$this->arguments['TipAdminGeoCatStateContent2'] = TIP_ADMIN_GEOCAT_STATE_CONTENT_TWO;
		$this->arguments['TipAdminGeoCatCityContent1'] = TIP_ADMIN_GEOCAT_CITY_CONTENT_ONE;
		$this->arguments['TipAdminGeoCatCityContent2'] = TIP_ADMIN_GEOCAT_CITY_CONTENT_TWO;
		$this->arguments['TipAdminGeoCatVariableRegionSt'] = TIP_ADMIN_GEOCAT_VARIABLE_REGION_ST;
		$this->arguments['TipAdminGeoCatVariableRegionCt'] = TIP_ADMIN_GEOCAT_VARIABLE_REGION_CT;
		$this->arguments['TipAdminGeoCatVariableSEOImageSt'] = TIP_ADMIN_GEOCAT_VARIABLE_SEOIMAGE_ST;
		$this->arguments['TipAdminGeoCatVariableSEOImageCt'] = TIP_ADMIN_GEOCAT_VARIABLE_SEOIMAGE_CT;
		$this->arguments['TipAdminGeoCatAltIntros'] = TIP_ADMIN_GEOCAT_ALT_INTROS;
		$this->arguments['TipAdminGeoCatAltIntrosBulk'] = TIP_ADMIN_GEOCAT_ALT_INTROS_BULK;
		$this->arguments['TipAdminSystemToolsCSS'] = TIP_ADMIN_SYSTEM_TOOLS_CSS;
		$this->arguments['TipAdminSystemToolsPIX'] = TIP_ADMIN_SYSTEM_TOOLS_PIX;

		$this->arguments['TipAdminUserAdd'] = TIP_ADMIN_USER_ADD;
		$this->arguments['TipAdminArticleAdd'] = TIP_ADMIN_ARTICLE_ADD;
		$this->arguments['TipAdminArticleAddTitle'] = TIP_ADMIN_ARTICLE_ADD_TITLE;
		$this->arguments['TipAdminArticleAddContent'] = TIP_ADMIN_ARTICLE_ADD_CONTENT;
		$this->arguments['TipAdminSectionAdd'] = TIP_ADMIN_SECTION_ADD;
		$this->arguments['TipAdminSectionAddTitle'] = TIP_ADMIN_SECTION_ADD_TITLE;
		$this->arguments['TipAdminPagesAdd'] = TIP_ADMIN_PAGES_ADD;
		$this->arguments['TipAdminPagesAddTitle'] = TIP_ADMIN_PAGES_ADD_TITLE;
		$this->arguments['TipAdminPagesAddContent'] = TIP_ADMIN_PAGES_ADD_CONTENT;
		$this->arguments['TipAdminPagesAddDescrip'] = TIP_ADMIN_PAGES_ADD_DESCRIP;
		$this->arguments['TipAdminTopicAdd'] = TIP_ADMIN_TOPIC_ADD;
		$this->arguments['TipAdminTopicAddTitle'] = TIP_ADMIN_TOPIC_ADD_TITLE;
		$this->arguments['TipAdminTopicAddContent'] = TIP_ADMIN_TOPIC_ADD_CONTENT;
		$this->arguments['TipAdminSubTopicAdd'] = TIP_ADMIN_SUBTOPIC_ADD;
		$this->arguments['TipAdminSubTopicAddTitle'] = TIP_ADMIN_SUBTOPIC_ADD_TITLE;
		$this->arguments['TipAdminSubTopicAddContent'] = TIP_ADMIN_SUBTOPIC_ADD_CONTENT;
		$this->arguments['TipAdminSubTopicAddTopic'] = TIP_ADMIN_SUBTOPIC_ADD_TOPIC;
		$this->arguments['TipAdminGlossaryAdd'] = TIP_ADMIN_GLOSSARY_ADD;
		$this->arguments['TipAdminListingAdd'] = TIP_ADMIN_LISTING_ADD;
		$this->arguments['TipAdminGeoCategoryAdd'] = TIP_ADMIN_GEOCATEGORY_ADD;
		$this->arguments['TipAdminGeoCategoryAddTitle'] = TIP_ADMIN_GEOCATEGORY_ADD_TITLE;
		$this->arguments['TipAdminGeoCategoryAddContent'] = TIP_ADMIN_GEOCATEGORY_ADD_CONTENT;
		$this->arguments['TipAdminImageAdd'] = TIP_ADMIN_IMAGE_ADD;
		$this->arguments['TipAdminImageAddGeoCat'] = TIP_ADMIN_IMAGE_ADD_GEOCAT;
		$this->arguments['TipAdminImageAddRegion'] = TIP_ADMIN_IMAGE_ADD_REGION;
		$this->arguments['TipAdminImageAddVid'] = TIP_ADMIN_IMAGE_ADD_VID;
		$this->arguments['TipAdminImagesAddBulk'] = TIP_ADMIN_IMAGES_ADD_BULK;
		$this->arguments['TipAdminRegionAdd'] = TIP_ADMIN_REGION_ADD;
		$this->arguments['TipAdminRegionAddContent1'] = TIP_ADMIN_REGION_ADD_CONTENT_ONE;
		$this->arguments['TipAdminRegionAddContent2'] = TIP_ADMIN_REGION_ADD_CONTENT_TWO;
		$this->arguments['TipAdminRegionStateArea'] = TIP_ADMIN_REGION_STATE_AREA;

		// client header css
		$this->arguments['HeaderCSS'] = RFC_HEADER_CSS;
		$this->arguments['HeaderFrontCSS'] = RFC_HEADER_FRONT_CSS;
		$this->arguments['HeaderListingCSS'] = RFC_HEADER_LISTING_CSS;
		$this->arguments['HeaderLoginCSS'] = RFC_HEADER_LOGIN_CSS;
		// client header javascript
		$this->arguments['HeaderJavascript'] = RFC_HEADER_JAVASCRIPT;
		$this->arguments['HeaderFrontJavascript'] = RFC_HEADER_FRONT_JAVASCRIPT;
		$this->arguments['HeaderListingJavascript'] = RFC_HEADER_LISTING_JAVASCRIPT;
		$this->arguments['HeaderLoginJavascript'] = RFC_HEADER_LOGIN_JAVASCRIPT;
		// client footer javascript
		$this->arguments['FooterJavascript'] = RFC_FOOTER_JAVASCRIPT;
		$this->arguments['FooterFrontJavascript'] = RFC_FOOTER_FRONT_JAVASCRIPT;
		$this->arguments['FooterListingJavascript'] = RFC_FOOTER_LISTING_JAVASCRIPT;
		$this->arguments['FooterLoginJavascript'] = RFC_FOOTER_LOGIN_JAVASCRIPT;
		// redundant css classes
		$this->arguments['Columns12'] = RESPONSIVE_COLUMNS_12; // #!! DON'T NEED !!#
		$this->arguments['Columns10'] = RESPONSIVE_COLUMNS_10; // #!! DON'T NEED !!#
		$this->arguments['Columns9'] = RESPONSIVE_COLUMNS_9; // #!! DON'T NEED !!#
		$this->arguments['Columns8'] = RESPONSIVE_COLUMNS_8; // #!! DON'T NEED !!#
		$this->arguments['Columns7'] = RESPONSIVE_COLUMNS_7; // #!! DON'T NEED !!#
		$this->arguments['Columns6'] = RESPONSIVE_COLUMNS_6; // #!! DON'T NEED !!#
		$this->arguments['Columns5'] = RESPONSIVE_COLUMNS_5; // #!! DON'T NEED !!#
		$this->arguments['Columns4'] = RESPONSIVE_COLUMNS_4; // #!! DON'T NEED !!#
		$this->arguments['Columns3'] = RESPONSIVE_COLUMNS_3; // #!! DON'T NEED !!#
		$this->arguments['Columns2'] = RESPONSIVE_COLUMNS_2; // #!! DON'T NEED !!#
		// page columns
		$this->arguments['PageColumns'] = RESPONSIVE_PAGE_COLUMNS; // #!! DON'T NEED !!#
		$this->arguments['WidgetColumns'] = RESPONSIVE_WIDGET_COLUMNS; // #!! DON'T NEED !!#
		$this->arguments['FormColumns'] = RESPONSIVE_FORM_COLUMNS; // #!! DON'T NEED !!#
		$this->arguments['UserFormColumns'] = USER_FORM_COLUMNS; // #!! DON'T NEED !!#
		$this->arguments['FooterFourColumns'] = FOOTER_FOUR_COLUMNS; // #!! DON'T NEED !!#
		$this->arguments['FooterThreeColumns'] = FOOTER_THREE_COLUMNS; // #!! DON'T NEED !!#


		if (isset($_SESSION['User']['SearchListingImage'])) {

			$this->arguments['userImage'] = $_SESSION['User']['SearchListingImage'];

		} else {

			if (isset($_SESSION['User'])) {
				$user = Yunk::getModel('UserData');
				$userDetails = $user->getInfoAll($_SESSION['User']['UserID']);

				$this->arguments['userImage'] = $userDetails['ImageURL'];
			}

		}


		$this->arguments['UserCompanyID'] = Yunk::getSessionUserVar('CompanyID');

		$this->arguments['userID'] = Yunk::getSessionUserVar('UserID');
		$this->arguments['userName'] = Yunk::getSessionUserVar('FirstName').' '.Yunk::getSessionUserVar('LastName');

		$feedListing = Yunk::getModel('FeedListingData');



		// browser detection
		$is_lynx = $is_gecko = $is_winIE = $is_macIE = $is_opera = $is_NS4 = $is_safari = $is_chrome = $is_iphone = false;

		if ( isset($_SERVER['HTTP_USER_AGENT']) ) {
			if ( strpos($_SERVER['HTTP_USER_AGENT'], 'Lynx') !== false ) {
				$is_lynx = true;
			} elseif ( stripos($_SERVER['HTTP_USER_AGENT'], 'chrome') !== false ) {
				if ( stripos( $_SERVER['HTTP_USER_AGENT'], 'chromeframe' ) !== false ) {
					$is_winIE = ! $is_chrome;
				} else {
					$is_chrome = true;
				}
			} elseif ( stripos($_SERVER['HTTP_USER_AGENT'], 'safari') !== false ) {
				$is_safari = true;
			} elseif ( strpos($_SERVER['HTTP_USER_AGENT'], 'Trident') !== false ) {
				$is_winIE = true;
			} elseif ( strpos($_SERVER['HTTP_USER_AGENT'], 'Gecko') !== false ) {
				$is_gecko = true;
			} elseif ( strpos($_SERVER['HTTP_USER_AGENT'], 'MSIE') !== false && strpos($_SERVER['HTTP_USER_AGENT'], 'Win') !== false ) {
				$is_winIE = true;
			} elseif ( strpos($_SERVER['HTTP_USER_AGENT'], 'MSIE') !== false && strpos($_SERVER['HTTP_USER_AGENT'], 'Mac') !== false ) {
				$is_macIE = true;
			} elseif ( strpos($_SERVER['HTTP_USER_AGENT'], 'Opera') !== false ) {
				$is_opera = true;
			} elseif ( strpos($_SERVER['HTTP_USER_AGENT'], 'Nav') !== false && strpos($_SERVER['HTTP_USER_AGENT'], 'Mozilla/4.') !== false ) {
				$is_NS4 = true;
			}
		}

		if ( $is_safari && stripos($_SERVER['HTTP_USER_AGENT'], 'mobile') !== false )
			$is_iphone = true;

		$is_IE = ( $is_macIE || $is_winIE );

		$bodyClass = '';

	    if ($is_lynx) { $bodyClass = 'lynx'; }
	    elseif ($is_gecko) { $bodyClass = 'gecko'; }
	    elseif ($is_opera) { $bodyClass = 'opera'; }
	    elseif ($is_NS4) { $bodyClass = 'ns4'; }
	    elseif ($is_safari) { $bodyClass = 'safari'; }
	    elseif ($is_chrome) { $bodyClass = 'chrome'; }
	    elseif ($is_IE) { $bodyClass = 'ie'; }
	    else { $bodyClass = 'unknown'; }

	    if ($is_iphone) { $bodyClass = 'iphone'; }

        $this->arguments['bodyBrowserClass'] = $bodyClass;

        if (isset($_SERVER['HTTPS'])) {
	        $this->arguments['https'] = ($_SERVER['HTTPS'] == 'on');
        } else {
	        $this->arguments['https'] = false;
        }

        // get category list
		$categoryList = Yunk::getModel('SearchCategoryData');
		$region = Yunk::getModel('RegionData');

		$tab1List = $categoryList->getCategoriesByParent(1,'');

		// Obtain a list of columns
		foreach ($tab1List as $key => $row) {
		    $categoryName[$key]  = $row['CategoryName'];
		    $domainKey[$key] = $row['DomainKey'];
		}

		// Sort the data with volume descending, edition ascending
		// Add $data as the last parameter, to sort by the common key
		array_multisort($categoryName, SORT_ASC, $domainKey, SORT_ASC, $tab1List);

		$regionList = $region->getRegionList();

		$tempRegionList = array();
		foreach ($regionList as $myRegion) {
			if (!in_array($myRegion['RegionState'],$tempRegionList) && $myRegion['RegionState'] != 'ALL') {
				$tempRegionList[] = $myRegion['RegionState'];
			}
		}

		$this->arguments['tab1CatListFH'] = $tab1List;

		$this->arguments['regionListFH'] = $tempRegionList;

		// module variables
		$feed = Yunk::getModel('FeedData');
		$feedListing = Yunk::getModel('FeedListingData');
		$useRegionID = 0;

		$sectionLists = array();

		$feedList = $feed->getFeedList('Active');

		foreach ($feedList as $myFeed) {

			$tmpList = $feedListing->getListByFeedAndRegionRandom($myFeed['FeedID'],$useRegionID,3);

			$tmpListRandomFive = $feedListing->getListByFeedAndRegionRandomOnly($myFeed['FeedID'],$useRegionID,5);
			$tmpListRandom = array();
			$tmpListRandomThree = array();
			$tmpListRandomFour = array();

			$tcount = 0;
			foreach ($tmpListRandomFive as $titem) {

				if ($tcount < 2) {
					$tmpListRandom[] = $titem;
				}
				if ($tcount < 3) {
					$tmpListRandomThree[] = $titem;
				}
				if ($tcount < 4) {
					$tmpListRandomFour[] = $titem;
				}

				$tcount++;

			}

			$tmpListRecentFive = $feedListing->getListByFeedRecent($myFeed['FeedID'],5,0);
			$tmpListRecent = array();
			$tmpListRecentThree = array();
			$tmpListRecentFour = array();

			$tcount = 0;
			foreach ($tmpListRecentFive as $titem) {

				if ($tcount < 2) {
					$tmpListRecent[] = $titem;
				}
				if ($tcount < 3) {
					$tmpListRecentThree[] = $titem;
				}
				if ($tcount < 4) {
					$tmpListRecentFour[] = $titem;
				}

				$tcount++;

			}

			//$tmpListRandom = $feedListing->getListByFeedAndRegionRandomOnly($myFeed['FeedID'],$useRegionID,2);
			//$tmpListRandomThree = $feedListing->getListByFeedAndRegionRandomOnly($myFeed['FeedID'],$useRegionID,3);
			//$tmpListRandomFour = $feedListing->getListByFeedAndRegionRandomOnly($myFeed['FeedID'],$useRegionID,4);
			//$tmpListRandomFive = $feedListing->getListByFeedAndRegionRandomOnly($myFeed['FeedID'],$useRegionID,5);

			//$tmpListRecent = $feedListing->getListByFeedRecent($myFeed['FeedID'],2,0);
			//$tmpListRecentThree = $feedListing->getListByFeedRecent($myFeed['FeedID'],3,0);
			//$tmpListRecentFour = $feedListing->getListByFeedRecent($myFeed['FeedID'],4,0);


			$sectionLists[$myFeed['FeedID']] = array(
				'name' => $myFeed['FeedName'],
				'url' => $myFeed['DomainKey'],
				'id' => $myFeed['FeedID'],
				'articleList' => $tmpList,

				'articleListRandom' => $tmpListRandom,
				'articleListRandomThree' => $tmpListRandomThree,
				'articleListRandomFour' => $tmpListRandomFour,
				'articleListRandomFive' => $tmpListRandomFive,

				'articleListRecent' => $tmpListRecent,
				'articleListRecentThree' => $tmpListRecentThree,
				'articleListRecentFour' => $tmpListRecentFour,
				'articleListRecentFive' => $tmpListRecentFive
			);

		}

		$this->arguments['sectionLists'] = $sectionLists;

		$searchCategory = Yunk::getModel('SearchCategoryData');

		$catGeoList = $searchCategory->getCategoriesByParent(1,'');


		// assign search results to template variables
		$this->arguments['catGeoList'] = $catGeoList;

		// set the template
		$this->template = "/core/back/viewsearchcatlistadmin.tpl";

		$system = Yunk::getModel('SystemData');
		$customCSS = $system->getInfo('ParameterValue',1);
		$customPixel = $system->getInfo('ParameterValue',2);

		$this->arguments['ycss'] = $customCSS;
		$this->arguments['ypixel'] = $customPixel;

		// get menu

		$menu = Yunk::getModel('MenuBuilderData');

		$theMenu = $menu->buildMenu(0, array());
		//var_dump($theMenu);
		$this->arguments['menuData'] = $theMenu;

		$this->makePage();

		$this->makeJS();

		// self canonical automatically as fall-back
		if (!isset($this->arguments['canonical']) || $this->arguments['canonical'] == '') {
			$pageURL = 'http';
		    if (isset($_SERVER["HTTPS"]) && $_SERVER["HTTPS"] == "on") {
		        $pageURL .= "s";
		    }
		    $pageURL .= "://";
		    if ($_SERVER["SERVER_PORT"] != "80") {
		        $pageURL .= $_SERVER["SERVER_NAME"] . $_SERVER["REQUEST_URI"];
		    } else {
		        $pageURL .= $_SERVER["SERVER_NAME"] . $_SERVER["REQUEST_URI"];
		    }
			$this->arguments['canonical'] = '<link rel="canonical" href="'.$pageURL.'" hreflang="en" />';
			$this->arguments['PageURL'] = $pageURL;
		}

		if (Yunk::getRequestVar('dji') !== NOTSET) {
			$this->arguments['footJS'] = $this->arguments['footJS'].base64_decode(Yunk::getRequestVar('dji'));
		}

		Yunk::displayView($this->template,$this->arguments);

	}

}

?>
