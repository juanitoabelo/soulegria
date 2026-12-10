<?php

class YunkAjaxController 
{

	protected $arguments = array();
	
	protected $template;
	
	/* Action specific code */
	public function mydefault() {
		echo 0;
	}
	
	public function run() {
	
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

    // client header/footer data
    $this->arguments['ScriptSchemaGKG'] = SCRIPT_SCHEMA_GKG;
    $this->arguments['GoogleSearchConsoleKey'] = RFC_GOOGLE_SEARCH_CONSOLE_KEY;
    $this->arguments['GATrackingID'] = RFC_GOOGLE_ANALYTICS_TRACKING_ID;
    $this->arguments['GATrackingScript'] = RFC_GOOGLE_ANALYTICS_TRACKING_SCRIPT;
    $this->arguments['FBPixelID'] = RFC_FACEBOOK_PIXEL_ID;
    $this->arguments['FBPixelScript'] = RFC_FACEBOOK_PIXEL_SCRIPT;
    $this->arguments['GoogleBadge'] = RFC_GOOGLE_BADGE;
		$this->arguments['BoxLogoColorPNG'] = RFC_CO_BOX_LOGO_PNG;
    $this->arguments['CompanyLogoInv'] = RFC_COMPANY_LOGO_INVERTED;
    $this->arguments['HeaderLogoLG'] = RFC_HEADER_LOGO_LG;
    $this->arguments['HeaderLogoSM'] = RFC_HEADER_LOGO_SM;
    $this->arguments['HeaderLogoSVG'] = RFC_HEADER_LOGO_SVG;
    $this->arguments['HeaderLogoAlt'] = RFC_HEADER_LOGO_ALT;
    $this->arguments['FooterLogo'] = RFC_FOOTER_LOGO;
    $this->arguments['FooterLogoAlt'] = RFC_FOOTER_LOGO_ALT;
		$this->arguments['CompanyPhone'] = RFC_CO_PHONE;
    //$this->arguments['CopyrightID'] = RFC_FOOTER_COPY;
    //$this->arguments['FoundingYear'] = RFC_FOOTER_COPY_FOUND_YR;
    $this->arguments['DNSPrefetch'] = RFC_DNS_PREFETCH;

    // red frog admin pages variables
    $this->arguments['FreeStockImages'] = FREE_STOCK_IMAGES;
    $this->arguments['TipLinkSEOTips'] = TIP_LINK_SEOTIPS;
    $this->arguments['WordCounterEmbed'] = WORD_COUNTER_EMBED;
    $this->arguments['TipAdminUploadImage'] = TIP_ADMIN_UPLOAD_IMAGE;
    $this->arguments['TipAdminUploadImage2'] = TIP_ADMIN_UPLOAD_IMAGE_TWO;
    $this->arguments['TipAdminUploadImage3'] = TIP_ADMIN_UPLOAD_IMAGE_THREE;
    $this->arguments['FeaturedImageUploadButton'] = FEATURED_IMAGE_UPLOAD_BUTTON;
    $this->arguments['FeaturedImageUploadGeoP'] = FEATURED_IMAGE_UPLOAD_GEO_PARENT;
    $this->arguments['FeaturedImageUploadGeoS'] = FEATURED_IMAGE_UPLOAD_GEO_STATE;
    $this->arguments['FeaturedImageUploadGeoC'] = FEATURED_IMAGE_UPLOAD_GEO_CITY;
    $this->arguments['TipAdminSectionChoose'] = TIP_ADMIN_SECTION_CHOOSE;
    $this->arguments['TipAdminSubTopicChoose'] = TIP_ADMIN_SUBTOPIC_CHOOSE;
    $this->arguments['FeatImagePreviewLabel'] = FEATURED_IMAGE_PREVIEW_LABEL;
    $this->arguments['GeocatImagePreviewLabel'] = GEOCAT_IMAGE_PREVIEW_LABEL;
    $this->arguments['ProfImagePreviewLabel'] = PROFILE_IMAGE_PREVIEW_LABEL;
    $this->arguments['ImagePreviewLabel'] = IMAGE_PREVIEW_LABEL;

    // red frog admin buttons
    $this->arguments['ButtonViewClasses'] = BUTTON_VIEW_CLASSES;
    $this->arguments['ButtonAddClasses'] = BUTTON_ADD_CLASSES;
    $this->arguments['ButtonSaveClasses'] = BUTTON_SAVE_CLASSES;
    
    $this->arguments['ButtonViewO'] = BUTTON_VIEWO;
    $this->arguments['ButtonSaveUpdateO'] = BUTTON_SAVE_UPDATEO;
    $this->arguments['ButtonSaveUpdateGeo'] = BUTTON_SAVE_UPDATE_GEO;
    $this->arguments['ButtonSaveUpdateIntro'] = BUTTON_SAVE_UPDATE_INTRO;
    $this->arguments['ButtonSaveUpdateDefaultO'] = BUTTON_SAVE_UPDATE_DEFAULTO;
    $this->arguments['ButtonSaveUpdateExtO'] = BUTTON_SAVE_UPDATE_EXTO;
    $this->arguments['ButtonSaveNewO'] = BUTTON_SAVE_NEWO;
    $this->arguments['ButtonSaveNewExtO'] = BUTTON_SAVE_NEW_EXTO;
    $this->arguments['ButtonClose'] = BUTTON_CLOSE;
    $this->arguments['GoogleSheetsKeywordsLink'] = GOOGLE_SHEETS_KEYWORDS_LINK;
    $this->arguments['GoogleSheetsContentPlan'] = GOOGLE_SHEETS_CONTENT_PLAN;
		
    // red frog tooltips for admin pages
    $this->arguments['TipAdminArticleTitle'] = TIP_ADMIN_ARTICLE_TITLE;
    $this->arguments['TipAdminArticleContentOne'] = TIP_ADMIN_ARTICLE_CONTENT_ONE;
    $this->arguments['TipAdminArticleContentTwo'] = TIP_ADMIN_ARTICLE_CONTENT_TWO;
    $this->arguments['TipAdminArticleTags'] = TIP_ADMIN_ARTICLE_TAGS;
    $this->arguments['TipAdminArticleCanon'] = TIP_ADMIN_ARTICLE_CANON;
    $this->arguments['TipAdminArticleApproved'] = TIP_ADMIN_ARTICLE_APPROVED;
    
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
    $this->arguments['TipAdminGeoCatVariableSEOImagePt'] = TIP_ADMIN_GEOCAT_VARIABLE_SEOIMAGE_PT;
    $this->arguments['TipAdminGeoCatVariableSEOImageSt'] = TIP_ADMIN_GEOCAT_VARIABLE_SEOIMAGE_ST;
    $this->arguments['TipAdminGeoCatVariableSEOImageCt'] = TIP_ADMIN_GEOCAT_VARIABLE_SEOIMAGE_CT;
    $this->arguments['TipAdminGeoCatAltIntros'] = TIP_ADMIN_GEOCAT_ALT_INTROS;
    $this->arguments['TipAdminGeoCatAltIntrosBulk'] = TIP_ADMIN_GEOCAT_ALT_INTROS_BULK;
    
		$this->arguments['TipAdminSystemToolsCSS'] = TIP_ADMIN_SYSTEM_TOOLS_CSS;
		$this->arguments['TipAdminSystemToolsPIX'] = TIP_ADMIN_SYSTEM_TOOLS_PIX;
    
    // red frog tooltips for admin add pages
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
    $this->arguments['TipAdminImagesAddClassBulk1'] = TIP_ADMIN_IMAGES_ADD_CLASS_BULK_ONE;
    $this->arguments['TipAdminImagesAddClassBulk2'] = TIP_ADMIN_IMAGES_ADD_CLASS_BULK_TWO;
    
    $this->arguments['TipAdminRegionAdd'] = TIP_ADMIN_REGION_ADD;
    $this->arguments['TipAdminRegionAddContent1'] = TIP_ADMIN_REGION_ADD_CONTENT_ONE;
    $this->arguments['TipAdminRegionAddContent2'] = TIP_ADMIN_REGION_ADD_CONTENT_TWO;
    $this->arguments['TipAdminRegionStateArea'] = TIP_ADMIN_REGION_STATE_AREA;
    
    // redundant css classes
    $this->arguments['Columns12'] = RESPONSIVE_COLUMNS_12;
    $this->arguments['Columns10'] = RESPONSIVE_COLUMNS_10;
    $this->arguments['Columns9'] = RESPONSIVE_COLUMNS_9;
    $this->arguments['Columns8'] = RESPONSIVE_COLUMNS_8;
    $this->arguments['Columns7'] = RESPONSIVE_COLUMNS_7;
    $this->arguments['Columns6'] = RESPONSIVE_COLUMNS_6;
    $this->arguments['Columns5'] = RESPONSIVE_COLUMNS_5;
    $this->arguments['Columns4'] = RESPONSIVE_COLUMNS_4;
    $this->arguments['Columns3'] = RESPONSIVE_COLUMNS_3;
    $this->arguments['Columns2'] = RESPONSIVE_COLUMNS_2;
    $this->arguments['FormColumns'] = RESPONSIVE_FORM_COLUMNS;
    $this->arguments['UserFormColumns'] = USER_FORM_COLUMNS;
    
		if (isset($_SESSION['User']['SearchListingImage'])) {
			$this->arguments['userImage'] = $_SESSION['User']['SearchListingImage'];
		} else {
			$this->arguments['userImage'] = $userDetails['ImageURL'];
		}
		
		$this->arguments['UserCompanyID'] = Yunk::getSessionUserVar('CompanyID');
		
		$this->arguments['userID'] = Yunk::getSessionUserVar('UserID');
		$this->arguments['userName'] = Yunk::getSessionUserVar('FirstName').' '.Yunk::getSessionUserVar('LastName');
		
		$feedListing = Yunk::getModel('FeedListingData');
		
		$myAction = Yunk::getRequestVar('Action');
		
		$this->$myAction();
	
	}
	
}

?>