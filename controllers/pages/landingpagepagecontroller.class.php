<?php

class LandingPagePageController extends YunkPageController
{

	public function showInfo() {

		if (stripos($this->arguments['listingDetails']['CompanyURL'], 'http') === false && !empty($this->arguments['listingDetails']['CompanyURL'])) {

			$this->arguments['listingDetails']['CompanyURL'] = 'http://'.$this->arguments['listingDetails']['CompanyURL'];

		}

		if ($this->arguments['listingDetails']['IsPremium']) {

			// Schema Structured Data Markup ** moved to template **
			$this->arguments['ScriptSchemaLandingPrem'] = SCRIPT_SCHEMA_LANDING_PREM.'';

      $this->arguments['ListingPagePrem'] = LISTING_PAGE_PREM;

			$this->template = '/core/front/bodysearchlandingpageinfo.tpl';

		} else {

			// Schema Structured Data Markup ** moved to template **
			$this->arguments['ScriptSchemaLandingFree'] = SCRIPT_SCHEMA_LANDING_FREE.'';

      $this->arguments['ListingPageFree'] = LISTING_PAGE_FREE;

			$this->template = '/core/front/bodysearchlandingpage.tpl';

		}
		
		$this->arguments['listingPlaceholder'] = THEFULLURL.'img/search/listings/local-seo-services.jpg';
		
	}

  // Premium Landing Page Social Media
	public function showSocial() {
		$this->template = '/core/front/bodysearchlandingpagesocial.tpl';
		$this->arguments['title_append'] = 'Social Networking for '.$this->arguments['title_append'];
		$this->arguments['meta_desc'] = 'Come network with our Social Media outlets! '.$this->arguments['meta_desc'];

	}

	public function showInfoTest() {

		$this->template = '/core/front/bodysearchlandingpageinfo.tpl';

	}

  // Premium Landing Page Groups
	public function showGroups() {
		$this->template = '/core/front/bodysearchlandingpagegroup.tpl';
		$this->arguments['title_append'] = 'Groups for '.$this->arguments['title_append'];
		$this->arguments['meta_desc'] = 'Come join our Groups! '.$this->arguments['meta_desc'];

	}

  // Premium Landing Page Additional Locations
	public function showLocations() {
		$this->template = '/core/front/bodysearchlandingpagelocation.tpl';
		$this->arguments['title_append'] = 'Additional locations for '.$this->arguments['title_append'];
		$this->arguments['meta_desc'] = 'See our additional locations! '.$this->arguments['meta_desc'];

	}

  // Premium Landing Page Testimonials
	public function showTestimonials() {
		$this->template = '/core/front/bodysearchlandingpagetestimonial.tpl';
		$this->arguments['title_append'] = 'Reviews for '.$this->arguments['title_append'];
		$this->arguments['meta_desc'] = 'Leave a review for '.$this->arguments['listingDetails']['ListingTitle'].'! '.$this->arguments['meta_desc'];

	}

  // Premium Landing Page Articles
	public function showArticles() {
		$this->template = '/core/front/bodysearchlandingpagearticlelist.tpl';
		$this->arguments['title_append'] = 'Articles by '.$this->arguments['title_append'];
		$this->arguments['meta_desc'] = 'Articles published by '.$this->arguments['listingDetails']['ListingTitle'].'. '.$this->arguments['meta_desc'];

	}

	public function showArticle($name,$listingID) {

		$searchArticle = Yunk::getModel('SearchArticleData');
		$user = Yunk::getModel('UserData');
		$feedListing = Yunk::getModel('FeedListingData');

		$articleDetails = $searchArticle->getArticleByDomainKey($name,$listingID);

		if (!$articleDetails) {
			header("HTTP/1.1 404 Not Found");
			$this->arguments['404URL'] = 'http://'.$_SERVER["SERVER_NAME"].$_SERVER["REQUEST_URI"];
			$this->arguments['title_append'] = '404';
			$this->template = '/core/front/body404.tpl';
			return;
		}

		// get featured articles
		$featuredList = $feedListing->getListByFeed(1,1,0);

		// get related articles
		// get a feed this article is in
		$relatedFeedID = 22;

		// pull 3 articles from this feed
		$relatedList = $feedListing->getListByFeedRandom($relatedFeedID,5,0);

		// get more by this author
		$latestList = $feedListing->getListByFeedRandom(2,5,0);

		// parse tag list
		$tagList = explode(',', $articleDetails['Tags']);
		$tagLinks = '';
		foreach ($tagList as $tag) {
			if ($tag != '') {
				if ($tagLinks != '') {
				$tagLinks .= ', ';
			}

			$urlTag = trim(strtolower($tag));
			$urlTag = str_ireplace(' ', '-', $urlTag);
			$displayTag = ucwords($tag);
			$tagLinks .= '<a class="taglink" style="color: #62727a;text-decoration: none;border-bottom: 1px dotted #b3bdc2;" href="'.THEFULLURL.'Tag/'.$urlTag.'/">'.$displayTag.'</a>';
			}
		}

		$this->arguments['tagLinks'] = $tagLinks;


		$this->arguments['articleDetails'] = $articleDetails;
		$this->arguments['name'] = $name;
		$this->arguments['listingID'] = $listingID;
		$this->arguments['featuredList'] = $featuredList;
		$this->arguments['relatedList'] = $relatedList;
		$this->arguments['latestList'] = $latestList;

		$meta_desc = strip_tags($articleDetails['ArticleText']);
		$meta_desc = substr($meta_desc,0,165);


		$this->arguments['meta_desc'] = $meta_desc;
		$this->arguments['meta_key'] = '';

		$this->arguments['title_append'] = $articleDetails['ArticleTitle'].' | '.$this->arguments['title_append'];

		$tmpDate = explode(' ', $articleDetails['PostDate']);

		$noSlashURL = substr(THEFULLURL, 0, strlen(THEFULLURL)-1);

		// list($imgwidth, $imgheight, $imgtype, $imgattr) = getimagesize($noSlashURL.$articleDetails['FeedImage']);

		$imgwidth = '850';
		$imgheight = '475';

		$baseURL = THEFULLURL.'Article/'.$this->arguments['listingDetails']['DomainKey'].'/'.$articleDetails['DomainKey'].'/';

		$this->arguments['AutoSchema'] = AUTOSCHEMA.' <script type="application/ld+json">
			{
			"@context": "http://schema.org",
			"@type": "Article",
			"mainEntityOfPage":{
			    "@id":"'.$baseURL.'"
			  },
			"headline": "'.$articleDetails['ArticleTitle'].'",
			"description": "'.$meta_desc.'",
			"image":
			{
			"@type": "ImageObject",
			"url": "'.$noSlashURL.$articleDetails['FeedImage'].'",
			"height": '.$imgheight.',
			"width": '.$imgwidth.'
			},
			"isFamilyFriendly": "True",
			"datePublished": "'.$tmpDate[0].'",
			"author": {
			    "@type": "Organization",
			    "name": "'.$this->arguments['listingDetails']['ListingTitle'].'",
			    "legalName": "'.$this->arguments['listingDetails']['ListingTitle'].'"
			  },
			   '.PUBLISHERSCHEMA.'
			}
			</script>';

		$this->template = '/core/front/bodysearchlandingpagearticle.tpl';

	}

	/* Page specific code */
	public function makePage() {

		$searchListing = Yunk::getModel('SearchListingData');
		$searchListingParent = Yunk::getModel('SearchListingParentData');
		$region = Yunk::getModel('RegionData');
		$searchCat = Yunk::getModel('SearchCategoryData');
		$searchListingRegion = Yunk::getModel('SearchListingRegionData');
		$searchListingCredential = Yunk::getModel('SearchListingCredentialData');
		$searchListingStaff = Yunk::getModel('SearchListingStaffData');
		$searchListingInsurance = Yunk::getModel('SearchListingInsuranceData');
		$searchListingGroup = Yunk::getModel('SearchListingGroupData');
		$searchListingTestimonial = Yunk::getModel('SearchListingTestimonialData');
		$searchArticle = Yunk::getModel('SearchArticleData');
		$user = Yunk::getModel('UserData');
		$company = Yunk::getModel('CompanyData');


		if (Yunk::getGetVar('lid') != NOTSET) {
			$listingID = Yunk::getGetVar('lid');
		} else {
			$params = explode('/',Yunk::getGetVar('var'));


			if (is_numeric($params[2])) {
				$listingID = $params[2];
			} else {
				$listingDetails = $searchListing->getListingByDomainKey($params[2]);
				$listingID = $listingDetails['SearchListingID'];

				if (!$listingDetails) {

					$this->redirect($params[2]);
				}
			}

		}

		$listingDetails = $searchListing->getInfoAll($listingID);

		if (!$listingDetails) {
			header("HTTP/1.1 404 Not Found");
			$this->arguments['404URL'] = 'http://'.$_SERVER["SERVER_NAME"].$_SERVER["REQUEST_URI"];
			$this->arguments['title_append'] = '404';
			$this->template = 'body404.tpl';
			return;
		}

		$catList = $searchListingParent->getListingParentList($listingID);

		$teenList = $searchCat->getCategoriesByParent(1,'');
		$marriageList = $searchCat->getCategoriesByParent(2,'');
		$adultList = $searchCat->getCategoriesByParent(3,'');

		$isTeen = 0;
		$isMarriage = 0;
		$isAdult = 0;

		$companyDetails = $company->getInfoAll($listingDetails['CompanyID']);


		if ($listingDetails['CompanyID'] != 1) {
			$employeeList = $user->searchUserByCompany($listingDetails['CompanyID']);
		} else {
			$employeeList = false;
		}


		foreach ($catList as $catKey => $catVal) {
			$catList[$catKey]['CatName'] = $searchCat->getInfo('CategoryName',$catVal['ParentID']);
			if (!$isTeen) {
				foreach ($teenList as $myTeen) {
					if ($myTeen['SearchCategoryID'] == $catVal['ParentID']) {
						$isTeen = 1;
						break;
					}
				}
			}
			if (!$isMarriage) {
				foreach ($marriageList as $myMarriage) {
					if ($myMarriage['SearchCategoryID'] == $catVal['ParentID']) {
						$isMarriage = 1;
						break;
					}
				}
			}
			if (!$isAdult) {
				foreach ($adultList as $myAdult) {
					if ($myAdult['SearchCategoryID'] == $catVal['ParentID']) {
						$isAdult = 1;
						break;
					}
				}
			}
		}

		$regionList = $searchListingRegion->getListingRegionList($listingID);

		foreach ($regionList as $regionKey => $regionVal) {
			$regionList[$regionKey]['RegionName'] = $region->getInfo('RegionCity',$regionVal['RegionID']).' '.$region->getInfo('RegionState',$regionVal['RegionID']);
		}

		$credList = $searchListingCredential->getCredentialsByListing($listingID);
		$insList = $searchListingInsurance->getInsuranceByListing($listingID);
		$groupList = $searchListingGroup->getGroupsByListing($listingID);
		$testList = $searchListingTestimonial->getTestimonialByListing($listingID);
		$articleList = $searchArticle->getArticlesByListing($listingID);
		$staffList = $searchListingStaff->getStaffByListing($listingID);

		$this->arguments['isTeen'] = $isTeen;
		$this->arguments['isMarriage'] = $isMarriage;
		$this->arguments['isAdult'] = $isAdult;

		$this->arguments['credList'] = $credList;
		$this->arguments['countCred'] = count($credList);
		$this->arguments['staffList'] = $staffList;
		$this->arguments['countStaff'] = count($staffList);
		$this->arguments['insList'] = $insList;
		$this->arguments['groupList'] = $groupList;
		$this->arguments['countGroup'] = count($groupList);
		$this->arguments['testList'] = $testList;
		$this->arguments['countTest'] = count($testList);
		$this->arguments['articleList'] = $articleList;
		$this->arguments['countArticle'] = count($articleList);

		$this->arguments['listingDetails'] = $listingDetails;
		$this->arguments['catList'] = $catList;
		$this->arguments['regionList'] = $regionList;
		$this->arguments['employeeList'] = $employeeList;
		$this->arguments['companyDetails'] = $companyDetails;

		$this->arguments['title_append'] = $listingDetails['ListingTitle'].' in '.$listingDetails['CompanyCity'].', '.$listingDetails['CompanyState'].' | Provided by '.RFC_CO_NAME;

		$meta_desc = strip_tags($listingDetails['ListingDesc']);
		$meta_desc = substr($meta_desc,0,165);

		$meta_desc = $listingDetails['ListingTitle'];

		if ($listingDetails['SubTitle'] != '') {
			$meta_desc .= ' is a '.$listingDetails['SubTitle'];

			if ($listingDetails['CompanyCity'] != '') {
				$meta_desc .= ' located in '.$listingDetails['CompanyCity'].' '.$listingDetails['CompanyState'];
				if ($listingDetails['CompanyPhone'] != '') {
					$meta_desc .= '. Contact '.$listingDetails['ListingTitle'].' at '.$listingDetails['CompanyPhone'].'.';
				}
			} else {
				if ($listingDetails['CompanyPhone'] != '') {
					$meta_desc .= '. Contact '.$listingDetails['ListingTitle'].' at '.$listingDetails['CompanyPhone'].'.';
				}
			}
		} else {
			if ($listingDetails['CompanyCity'] != '') {
				$meta_desc .= ' is located in '.$listingDetails['CompanyCity'].' '.$listingDetails['CompanyState'];
				if ($listingDetails['CompanyPhone'] != '') {
					$meta_desc .= '. Contact '.$listingDetails['ListingTitle'].' at '.$listingDetails['CompanyPhone'].'.';
				}
			} else {
				if ($listingDetails['CompanyPhone'] != '') {
					$meta_desc .= '. Phone: '.$listingDetails['CompanyPhone'].'.';
				}
			}
		}


		$this->arguments['meta_desc'] = $meta_desc;
		$this->arguments['meta_key'] = $listingDetails['ListingKeywords'];

		// temporary till we get phone numbers rotating
		if ($listingDetails['CompanyPhone'] != null) {
			$this->arguments['phone'] = $listingDetails['CompanyPhone'];
		} else {
			$this->arguments['phone'] = 'N/A';
		}

		switch ($params[1]) {
			case 'Social':
				$this->showSocial();
			break;
			case 'Groups':
				$this->showGroups();
			break;
			case 'Locations':
				$this->showLocations();
			break;
			case 'Testimonials':
				header("HTTP/1.1 301 Moved Permanently");
				header("Location: ".THEFULLURL.'Reviews/'.$params[2].'/');
				die();
			break;
			case 'Reviews':
				$this->showTestimonials();
			break;
			case 'Articles':
				$this->showArticles();
			break;
			case 'Info':
				$this->showInfoTest();
			break;
			case 'LandingPage':
				$this->showInfo();
			break;
			case 'Article':
				$this->showArticle($params[3],$listingID);
			break;
			default:
				header("HTTP/1.1 404 Not Found");
				$this->arguments['404URL'] = 'http://'.$_SERVER["SERVER_NAME"].$_SERVER["REQUEST_URI"];
				$this->arguments['title_append'] = '404';
				$this->template = '/core/front/body404.tpl';
				return;
			break;
		}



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

	public function redirect($name) {
		switch ($name) {
			case 'Oxford-House-Shadywood-Park-':
				header("HTTP/1.1 301 Moved Permanently");
				header("Location: ".THEFULLURL.'LandingPage/Oxford-House-Shadywood-Park/');
				die();
			break;
			default:

			break;
		}
	}

}

?>