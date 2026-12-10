<?php

class FeedPageController extends YunkPageController
{

	/* Page specific code */
	public function makePage() {

		$params = explode('/',Yunk::getGetVar('var'));

		$feedDomainKey = $params[1];

		if (isset($params[3])) {
			$initPage = (int)$params[3];
		} else {
			$initPage = 1;
		}


		if ($initPage == 0) {
			$initPage = 1;
		}

		$hasNext = 1;

		$offset = ($initPage * 8) - 8;
		$nextPage = $initPage + 1;
		$prevPage = $initPage - 1;

		$feed = Yunk::getModel('FeedData');
		$feedListing = Yunk::getModel('FeedListingData');

		$feedDetails = $feed->getFeedByDomainKey($feedDomainKey);

		$feedList = $feedListing->getListByFeed($feedDetails['FeedID'],8,$offset);

		if (count($feedList) == 0) {
			// 404
			header("HTTP/1.1 404 Not Found");
			$this->arguments['404URL'] = 'http://'.$_SERVER["SERVER_NAME"].$_SERVER["REQUEST_URI"];
			$this->arguments['title_append'] = '404';
			$this->template = '/core/front/body404.tpl';
			return;
		}

		if (count($feedList) < 8) {
			$hasNext = 0;
		} else {
			$feedListPage = $feedListing->getListByFeed($feedDetails['FeedID'],8,($offset+8));
			if (!count($feedListPage)) {
				$hasNext = 0;
			}
		}

		// 3 feed items
		$column1 = array();

		// 3 feed items
		$column2 = array();

		// 2 feed items
		$column3 = array();

		// parse content into columns
		foreach ($feedList as $myFeat) {
			if (!isset($column1[0])) {
				$column1[0] = $myFeat;
			} elseif (!isset($column1[1])) {
				$column1[1] = $myFeat;
			} elseif (!isset($column1[2])) {
				$column1[2] = $myFeat;
			} elseif (!isset($column2[0])) {
				$column2[0] = $myFeat;
			} elseif (!isset($column2[1])) {
				$column2[1] = $myFeat;
			} elseif (!isset($column2[2])) {
				$column2[2] = $myFeat;
			} elseif (!isset($column3[0])) {
				$column3[0] = $myFeat;
			} elseif (!isset($column3[1])) {
				$column3[1] = $myFeat;
			} elseif (!isset($column3[2])) {
				$column3[2] = $myFeat;
			}
		}


		// latest feed item in both current and hero feed
		$hero = array();

		if ($initPage == 1) {
			$hero = $feedListing->getListByFeed($feedDetails['FeedID'],3,0);
		}

		$this->arguments['feedList'] = $feedList;

		$this->arguments['column1'] = $column1;
		$this->arguments['column2'] = $column2;
		$this->arguments['column3'] = $column3;

		$this->arguments['hero'] = $hero;
		$this->arguments['heroCount'] = count($hero);

		$this->arguments['nextPage'] = $nextPage;
		$this->arguments['prevPage'] = $prevPage;

		$this->arguments['hasNext'] = $hasNext;

		$this->arguments['feedDetails'] = $feedDetails;

		if ($initPage > 1) {
			$this->arguments['title_append'] = $feedDetails['FeedName'].' Category Posts - Page '.$initPage.' | '.RFC_CO_NAME;

			$this->arguments['meta_key'] = $feedDetails['FeedName'];
			$this->arguments['meta_desc'] = 'Take a look at the additional article content '.RFC_CO_NAME.' offers on page '.$initPage.' of their '.$feedDetails['FeedName'].' feed.';
		} else {
			$this->arguments['title_append'] = $feedDetails['FeedName'].' Category Posts | '.RFC_CO_NAME;

			$this->arguments['meta_key'] = $feedDetails['FeedName'];
			$this->arguments['meta_desc'] = 'Enjoy the engaging article content '.RFC_CO_NAME.' offers on their '.$feedDetails['FeedName'].' category content feed.';
		}

		$noSlashURL = substr(THEFULLURL, 0, strlen(THEFULLURL)-1);


		// OG/Facebook Structured Data Markup ** HAS BEEN MOVED TO TEMPLATE **
    $this->arguments['ScriptOGFeed'] = '';

		$company = Yunk::getModel('CompanyData');
		$companyDetails = $company->getInfoAll(1);
		$twitterHandle = str_ireplace('https://twitter.com/', '@', $companyDetails['TwitterURL']);

		// Twitter Card Structured Data Markup ** HAS BEEN MOVED TO TEMPLATE **
    $this->arguments['ScriptTWCardFeed'] = '';

    $this->arguments['FeedPage'] = FEED_PAGE;

		$this->template = 'core/front/bodyfeed.tpl';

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
