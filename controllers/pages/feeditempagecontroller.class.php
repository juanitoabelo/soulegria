<?php

class FeedItemPageController extends YunkPageController
{

	public function showArticle($name,$listingID) {

		$searchArticle = Yunk::getModel('SearchArticleData');
		$user = Yunk::getModel('UserData');
		$feedListing = Yunk::getModel('FeedListingData');
		$feed = Yunk::getModel('FeedData');


		$articleDetails = $searchArticle->getArticleByDomainKey($name,$listingID);
		$userDetails = $user->getInfoAll($articleDetails['UserID']);

		if (stripos($_SERVER["REQUEST_URI"], '?var=')) {
			$reqparts = explode('?', $_SERVER["REQUEST_URI"]);
			header("HTTP/1.1 301 Moved Permanently");
			header('Location: '.THEFULLURL.substr($reqparts[0], 1));
			die();
		}

		//var_dump($_SERVER["REQUEST_URI"]);

		if (!$articleDetails) {
			header("HTTP/1.1 404 Not Found");
			$this->arguments['404URL'] = 'http://'.$_SERVER["SERVER_NAME"].$_SERVER["REQUEST_URI"];
			$this->arguments['title_append'] = '404';
			$this->template = '/core/front/body404.tpl';
			return;
		}

		// get pagination info
		$this->arguments['isPaged'] = 0;
		$this->arguments['pageNum'] = 1;
		if (strlen($articleDetails['Page2'])) {
			$params = explode('/',Yunk::getGetVar('var'));
			$this->arguments['pageNum'] = 1;
			if (isset($params[2]) && $params[2] == 'page') {
				if ($params[3] == '2') {
					// indicate that this is page 2
					$this->arguments['pageNum'] = 2;
				} else {
					// 301 redirect to main page
					header("HTTP/1.1 301 Moved Permanently");
					header("Location: ".THEFULLURL.'FeedItem/'.$name.'/');
					die();
				}
			}
			$this->arguments['isPaged'] = 1;
		} else {
			$params = explode('/',Yunk::getGetVar('var'));
			if (isset($params[2]) && $params[2] == 'page') {
				// 301 redirect to main page
				header("HTTP/1.1 301 Moved Permanently");
				header("Location: ".THEFULLURL.'FeedItem/'.$name.'/');
				die();
			}
		}

		// get featured articles
		$featuredList = $feedListing->getListByFeed(1,1,0);

		// get related articles
		// get a feed this article is in
		$relatedFeedID = 0;
		$tempList = $feedListing->getListByItem($articleDetails['SearchArticleID'],0,0,0);
		foreach ($tempList as $myTempFeed) {
			$relatedFeedID = $myTempFeed['FeedID'];
		}

		$feedDetails = $feed->getInfoAll($relatedFeedID);
		$this->arguments['feedDetails'] = $feedDetails;

		// pull 3 articles from this feed
		$relatedList = $feedListing->getListByFeedRandom($relatedFeedID,1,0);

		// get more by this author
		$authorList = $searchArticle->getArticlesByAuthor($articleDetails['UserID'],3,0);

		// parse tag list
		$tagList = explode(',', $articleDetails['Tags']);
		$tagLinks = '';
		foreach ($tagList as $tag) {
			if ($tag != '') {
				if ($tagLinks != '') {
					$tagLinks .= '';
				}
				$urlTag = trim(strtolower($tag));
				$urlTag = str_ireplace(' ', '-', $urlTag);
				$displayTag = ucwords($tag);
				$tagLinks .= '<a class="btn btn-sm btn-info mr-5 mb-5" href="'.THEFULLURL.'Tag/'.$urlTag.'/">'.$displayTag.'</a>';
			}
		}

		$this->arguments['tagLinks'] = $tagLinks;


		$userDetails['AuthorBio'] = strip_tags($userDetails['AuthorBio']);
		//$meta_desc = substr($meta_desc,0,160);

		$this->arguments['authorDetails'] = $userDetails;
		$this->arguments['articleDetails'] = $articleDetails;
		$this->arguments['name'] = $name;
		$this->arguments['listingID'] = $listingID;
		$this->arguments['featuredList'] = $featuredList;
		$this->arguments['authorList'] = $authorList;
		$this->arguments['relatedList'] = $relatedList;

    // Article Page Title & Meta Data
		$this->arguments['title_append'] = $articleDetails['ArticleTitle'].' | '.RFC_CO_NAME;

		if (strlen($articleDetails['MetaDesc']) > 0) {
			$meta_desc = $articleDetails['MetaDesc'];
		} else {
			$meta_desc = strip_tags($articleDetails['ArticleText']);
			$meta_desc = substr($meta_desc,0,165);
		}
		$this->arguments['meta_key'] = PAGE_ARTICLE_KEYWORDS;

		$baseURL = THEFULLURL.'FeedItem/'.$name.'/';
		$canonPage = '';

		if ($this->arguments['pageNum'] > 1) {
			$meta_desc .= ' - Page '.$this->arguments['pageNum'];

			$canonPage = '<link rel="prev" href="'.$baseURL.'" />';

			$this->arguments['canonical'] = $canonPage;
		} elseif ($this->arguments['pageNum'] == 1) {
			if ($this->arguments['isPaged']) {
				$nextPage = 2;
				$canonPage .= '<link rel="next" href="'.$baseURL.'page/'.$nextPage.'/" />';
			}
			$this->arguments['canonical'] = $canonPage;
		}

		if (strlen($articleDetails['Canon']) > 0) {
			$this->arguments['canonical'] = $articleDetails['Canon'];
		}

		if ($this->arguments['pageNum']  > 1) {
			$meta_desc = 'Page '.$this->arguments['pageNum'].' - '.$meta_desc;
		}

		if ($this->arguments['pageNum'] > 1) {
			$this->arguments['title_append'] = $this->arguments['title_append'].' - Page '.$this->arguments['pageNum'];
		}

		$this->arguments['meta_desc'] = $meta_desc;

		$tmpDate = explode(' ', $articleDetails['PostDate']);
		$modDate = explode(' ', $articleDetails['ModDate']);

		$noSlashURL = substr(THEFULLURL, 0, strlen(THEFULLURL)-1);

		//list($imgwidth, $imgheight, $imgtype, $imgattr) = getimagesize($noSlashURL.$articleDetails['FeedImage']);
		$imgwidth = '850';
		$imgheight = '475';

		// Schema Structured Data Markup script ** HAS BEEN MOVED TO TEMPLATE **
		$this->arguments['ScriptSchemaArticle'] = '';

		// OG/Facebook Structured Data Markup ** HAS BEEN MOVED TO TEMPLATE **
    $this->arguments['ScriptOGArticle'] = '';

		$company = Yunk::getModel('CompanyData');
		$companyDetails = $company->getInfoAll(1);
		$twitterHandle = str_ireplace('https://twitter.com/', '@', $companyDetails['TwitterURL']);
		$twitterUserHandle = str_ireplace('https://twitter.com/', '@', $userDetails['TwitterURL']);

		// Twitter Card Structured Data Markup ** HAS BEEN MOVED TO TEMPLATE **
    $this->arguments['ScriptTWCardArticle'] = '';

    $this->arguments['ArticlePage'] = ARTICLE_PAGE;

		$this->template = 'core/front/bodyfeeditemarticle.tpl';
	}

	/* Page specific code */
	public function makePage() {

		$searchListing = Yunk::getModel('SearchListingData');
		$searchListingParent = Yunk::getModel('SearchListingParentData');
		$region = Yunk::getModel('RegionData');
		$searchCat = Yunk::getModel('SearchCategoryData');
		$searchListingRegion = Yunk::getModel('SearchListingRegionData');
		$searchListingCredential = Yunk::getModel('SearchListingCredentialData');
		$searchListingInsurance = Yunk::getModel('SearchListingInsuranceData');
		$searchListingGroup = Yunk::getModel('SearchListingGroupData');
		$searchListingTestimonial = Yunk::getModel('SearchListingTestimonialData');
		$searchArticle = Yunk::getModel('SearchArticleData');
		$user = Yunk::getModel('UserData');
		$company = Yunk::getModel('CompanyData');


		$params = explode('/',Yunk::getGetVar('var'));

		$this->showArticle($params[1],0);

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