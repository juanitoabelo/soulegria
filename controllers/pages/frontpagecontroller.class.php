<?php

class FrontPageController extends YunkPageController
{

	/* Page specific code */
	public function makePage() {

		if ($_SERVER['REQUEST_URI'] == '/Front/') {
			header("HTTP/1.1 301 Moved Permanently");
			header("Location: ".THEFULLURL);
			die();
		}

		// create needed objects
		$feedListing = Yunk::getModel('FeedListingData');
		//$testimonial = Yunk::getModel('SearchListingTestimonialData');
		$user = Yunk::getModel('UserData');
		$company = Yunk::getModel('CompanyData');

		$companyDetails = $company->getInfoAll(1);

		$page = Yunk::getModel('PageData');
		$pageSlider = Yunk::getModel('PageSliderData');

		$pageDetails = $page->getPageByDomainKey('Front');

		$pageSliderList = $pageSlider->getSlidersByPageAndType($pageDetails['PageID'], 'HERO');

		$this->arguments['pageSliderList'] = $pageSliderList;

		// most recent two hero feed items
		$hero = $feedListing->getListByFeed(9,2,0);

		// most recent 3 testimonials
		//$testimonial = $testimonial->getLast3Testimonials();

		$authorList = $user->getAuthorFeed();

		$this->arguments['hero'] = $hero;

		// $this->arguments['testimonial'] = $testimonial;

		$this->arguments['authorList'] = $authorList;

		$this->arguments['title_append'] = $pageDetails['PageTitle'].' | '.RFC_CO_NAME;
		$this->arguments['meta_desc'] = $pageDetails['MetaDesc'];

		// $this->arguments['title_append'] = PAGE_HOME_TITLE;
		// $this->arguments['meta_desc'] = PAGE_HOME_DESCRIP;
		// $this->arguments['ypixel'] = $this->arguments['ypixel'].OGHOME;
		// list($imgwidth, $imgheight, $imgtype, $imgattr) = getimagesize($noSlashURL.$pageDetails['HeadImage']);

		$this->arguments['meta_key'] = PAGE_HOME_KEYWORDS;
		$this->arguments['YExtraMeta'] = $pageDetails['OtherTags'];

		$imgwidth = '850';
		$imgheight = '475';

		// Schema Structured Data Markup script ** HAS BEEN MOVED TO TEMPLATE **
		$homeSchema = '';

		// OG/Facebook Structured Data Markup ** HAS BEEN MOVED TO TEMPLATE **
		$ogHome = '';

		$twitterHandle = str_ireplace('https://twitter.com/', '@', $companyDetails['TwitterURL']);

		// Twitter Card Structured Data Markup ** HAS BEEN MOVED TO TEMPLATE **
		$twHome = '';

		$this->arguments['ScriptSchemaHome'] = $homeSchema;
		$this->arguments['ScriptOGHome'] = $ogHome;
		$this->arguments['ScriptTWCardHome'] = $twHome;

		$this->arguments['HomePage'] = HOME_PAGE;

		$this->arguments['pageDetails'] = $pageDetails;

		$this->template = 'custom/front/bodyfront.tpl';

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

}

?>