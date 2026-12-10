<?php

class CatPageController extends YunkPageController
{

  // GeoCategory Page Titles/Meta .............................. Line 669 //
  // GeoCategory Structured Data *Parent ................ Line 709 //
  // GeoCategory Structured Data *State ................... Line 786 //
  // GeoCategory Structured Data *City ..................... Line 876 //

	/* Page specific code */
	public function makePage() {

		$searchListing = Yunk::getModel('SearchListingData');
		$searchCategory = Yunk::getModel('SearchCategoryData');
		$searchCategoryParent = Yunk::getModel('SearchCategoryParentData');
		$searchListingRegion = Yunk::getModel('SearchListingRegionData');
		$searchTopic = Yunk::getModel('SearchTopicData');
		$region = Yunk::getModel('RegionData');
		$searchSubCategory = Yunk::getModel('SearchSubCategoryData');
		$searchTopicGroup = Yunk::getModel('SearchTopicGroupData');

		$translateNum = 1;

		$hasNextPage = false;
		$prevPage = 0;
		$thePage = 1;

		$params = explode('/',Yunk::getGetVar('var'));

		if (substr($_SERVER['REQUEST_URI'], 0, 3) == '/g/') {
			$this->arguments['CatFullURL'] = THEFULLURL.'g/';
		} else {
			$this->arguments['CatFullURL'] = THEFULLURL;
		}

		// create full cat url argument based upon presense of 'g' in URL

		// params[1] = cat
		// params[2] = region code if it exists

		$catDK = $params[1];
		$subcatDK = '';
		$subCatDetails = false;

		$subcat_custom1 = '';
		$subcat_custom2 = '';
		$subCatName = '';

		if (isset($params[2]) && $params[2] != 'page' && $params[2] != '') {
			// check first to make sure we aren't dealing with a subcat
			$subCatDetails = $searchSubCategory->getByDomainKey($params[2]);
			if ($subCatDetails) {
				$regDK = 'ALL';
				$subcatDK = $params[2];
				$subcat_custom1 = $subCatDetails['Par1'];
				$subcat_custom2 = $subCatDetails['Par2'];
				$subCatName = $subCatDetails['SubCategoryName'];
			} else {
				$regDK = $params[2];
			}
		} else {
			$regDK = 'ALL';
		}

		if ($regDK == '') {
			$regDK = 'ALL';
		}

		if (substr($_SERVER['REQUEST_URI'], 0, 3) == '/g/') {

		} else {
			header("HTTP/1.1 301 Moved Permanently");
			if ($regDK == 'ALL') {
				header('Location: '.THEFULLURL.'g/'.$catDK.'/');
			} else {
				header('Location: '.THEFULLURL.'g/'.$catDK.'/'.$regDK.'/');
			}
			die();
		}

		$catDetails = $searchCategory->getCategoryByDomainKey($catDK);
		if ($catDK == '') {
			$catDetails = false;
		}

		/**
			* PLACE CATEGORY REDIRECTS HERE *

			* Sample Cat-to-Cat Redirect *

			// Redirected by Mark, on 6/30/20
			if ($catDK == 'Redirected-Domain-Key') {
				header("HTTP/1.1 301 Moved Permanently"); 
				if ($regDK == 'ALL') {
					header('Location: '.THEFULLURL.'g/Destination-Domain-Key/');
				} else {
					header('Location: '.THEFULLURL.'g/Destination-Domain-Key/'.$regDK.'/');
				}
				die();
			}

			* Sample Region-to-Region Redirect *

			// Redirected by Mark, on 6/30/20
			if ($regDK == 'Misspelled-Region-Domain-Key') {
				header("HTTP/1.1 301 Moved Permanently"); 
					header('Location: '.THEFULLURL.'g/'.$catDK.'/Destination-Region-Domain-Key/');
				die();
			}

			* Sample Cat-to-Foundation Redirect *

			// Redirected by Mark, on 6/30/20
			if ($catDK == 'Redirected-Domain-Key') {
				header("HTTP/1.1 301 Moved Permanently");
				header('Location: '.THEFULLURL.'f/Destination-Foundation-Page/');
			}

		**/

		if (!$catDetails) {
			header("HTTP/1.1 404 Not Found");
			$this->arguments['404URL'] = 'http://'.$_SERVER["SERVER_NAME"].$_SERVER["REQUEST_URI"];
			$this->arguments['title_append'] = '404';
			$this->template = '/core/front/body404.tpl';
			return;
		}

		if ($catDetails['DomainKey'] !== $catDK) {
			header("HTTP/1.1 301 Moved Permanently");
			if ($regDK == 'ALL') {
				header('Location: '.THEFULLURL.'g/'.$catDetails['DomainKey'].'/');
			} else {
				header('Location: '.THEFULLURL.'g/'.$catDetails['DomainKey'].'/'.$regDK.'/');
			}
			die();
		}

		$catID = $catDetails['SearchCategoryID'];
		if (isset($params[4]) && $params[3] == 'page') {
			$thePage = $params[4];
			$prevPage = $thePage - 1;
		} elseif (isset($params[3]) && $params[2] == 'page') {
			$thePage = $params[3];
			$prevPage = $thePage - 1;
		}
		$countEnd = $thePage * 20;
		$countStart = $countEnd - 20;
		if ($regDK == 'ALL') {

			if (substr($_SERVER['REQUEST_URI'], 0, 3) == '/g/') {
				$baseURL = THEFULLURL.'g/'.$catDK.'/';
			} else {
				$baseURL = THEFULLURL.$catDK.'/';
			}

		} else {

			if (substr($_SERVER['REQUEST_URI'], 0, 3) == '/g/') {
				$baseURL = THEFULLURL.'g/'.$catDK.'/'.$regDK.'/';
			} else {
				$baseURL = THEFULLURL.$catDK.'/'.$regDK.'/';
			}

		}

		$translateNum += $catID;

		if (substr($_SERVER['REQUEST_URI'], 0, 3) == '/g/') {
			$stateLink = THEFULLURL.'g/'.$catDK.'/';
		} else {
			$stateLink = THEFULLURL.$catDK.'/';
		}

		// get the region
		$myRegion = $region->getRegionByKey($regDK);

		$t_region_name = '';
		$custom_region_name = '';
		$region_custom1 = '';
		$region_custom2 = '';
		$listCount = 0;

		$showStates = false;
		$stateList = array();
		$showCities = false;
		$cityList = array();

		// create an array to sort out dups
		$blackList = array();

		if ($myRegion) {

			$translateNum += $myRegion['RegionID'];

			$testCity = trim($myRegion['RegionCity']);

			if ($testCity != '') {
				$t_region_name = ' | '.$myRegion['RegionState'].' '.$myRegion['RegionCity'];
				$custom_region_name = $myRegion['RegionCity'].', '.$myRegion['RegionState'];
			} else {
				$t_region_name = ' | '.$myRegion['RegionState'];
				$custom_region_name = $myRegion['RegionState'];
				$stateList = $region->getBaseStateList();
				foreach ($stateList as $myState) {
					if ($myState[0] == $myRegion['RegionState']) {
						$custom_region_name = $myState[1];
					}
				}
				$showCities = true;
			}

			$stateRegion = $region->getRegionByStateAndCity($myRegion['RegionState'],'');

			if ($stateRegion) {
				$stateLink .= $stateRegion['DomainKey'].'/';
			}

			$region_custom1 = $myRegion['Custom1'];
			$region_custom2 = $myRegion['Custom2'];

			$tempList = $searchListing->getListingsByParentAndRegion($catID,$myRegion['RegionID']);



			$isItThere = false;
			foreach ($tempList as $myTemp) {

				//var_dump($myTemp);
				$tempList = $searchListing->getListingsByParentAndRegion($catID,$myRegion['RegionID']);

				$isItThere = true;
				break;
			}

			if (!$isItThere) {
				$tempList = $searchListing->getNoLandingListingsByParentAndRegion($catID,$myRegion['RegionID']);
			}



		} else {
			if ($regDK == 'ALL') {
				$showStates = true;
				$tempList = $searchListing->getListingsByParentAndRegion($catID,false);

				$isItThere = false;
				foreach ($tempList as $myTemp) {
					$isItThere = true;
					break;
				}
				if (!$isItThere) {
					$tempList = $searchListing->getNoLandingListingsByParentAndRegion($catID,false);
				}

				$t_region_name = ' | ALL';
				$custom_region_name = 'ALL';
			} else {
				header("HTTP/1.1 404 Not Found");
				$this->arguments['404URL'] = 'http://'.$_SERVER["SERVER_NAME"].$_SERVER["REQUEST_URI"];
				$this->arguments['title_append'] = '404';
				$this->template = 'body404.tpl';
				return;
			}
		}

		$resultList = array();



		foreach ($tempList as $myResult) {

			//var_dump($myResult);

			if (!in_array($myResult['SearchListingID'], $blackList)) {

				if ($listCount >= $countStart && $listCount < $countEnd) {
					$blackList[] = $myResult['SearchListingID'];
					$resultList[] = $myResult;
				} elseif ($listCount >= $countEnd) {
					$hasNextPage = true;
					break;
				}

				$listCount++;

			}

		}



		if ($showStates == true) {
			$tempRegionList = $region->getRegionStateList();
			$stateList = $region->getBaseStateList();
			$regionList = array();
			$filterregionList = array();
			foreach ($tempRegionList as $theRegion) {
				if (!in_array($theRegion['RegionState'],$filterregionList) && $theRegion['RegionState'] != 'ALL') {
					if ($theRegion['Custom1'] != '' || $theRegion['Custom2'] != '') {
						$sArray = array();
						$sArray['RegionState'] = $theRegion['RegionState'];
						$sArray['DomainKey'] = $theRegion['DomainKey'];
						foreach ($stateList as $myState) {
							if ($myState[0] == $theRegion['RegionState']) {
								$sArray['FullState'] = $myState[1];
							}
						}
						$filterregionList[] = $theRegion['RegionState'];
						$regionList[] = $sArray;
					}
				}
			}
		} else {
			$regionList = array();
			$tempRegionList = $region->getRegionListByState($myRegion['RegionState']);
			foreach ($tempRegionList as $theRegion) {
				if ($theRegion['Custom1'] != '' || $theRegion['Custom2'] != '') {
					$regionList[] = $theRegion;
				}
			}
		}


		$seoImage = Yunk::getModel('SEOImageData');
		if ($myRegion) {
			$imageHTML = $seoImage->getHTMLByCatAndRegion($catID,$myRegion['RegionID']);
		} else {



			$imageHTML = '';
		}

		if ($imageHTML == '') {
			// do we have a featured image?
			if ($showCities == true) { // state

				if (!empty($catDetails['FeedImageState'])) {
					$imageHTML = '<img src="/img/1px.png" data-src="'.$catDetails['FeedImageState'].'" title="'.$catDetails['CategoryName'].' '.str_ireplace('-', ' ', $regDK).'" alt="'.$catDetails['CategoryName'].' '.str_ireplace('-', ' ', $regDK).'" class="lazyload img-featured" />';
				}

			} elseif ($showStates == true) { // parent

				if (!empty($catDetails['FeedImageParent'])) {
					$imageHTML = '<img src="/img/1px.png" data-src="'.$catDetails['FeedImageParent'].'" title="'.$catDetails['CategoryName'].'" alt="'.$catDetails['CategoryName'].'" class="lazyload img-featured" />';
				}

			} else { // city

				if (!empty($catDetails['FeedImageCity'])) {
					$imageHTML = '<img src="/img/1px.png" data-src="'.$catDetails['FeedImageCity'].'" title="'.$catDetails['CategoryName'].' '.str_ireplace('-', ' ', $regDK).'" alt="'.$catDetails['CategoryName'].' '.str_ireplace('-', ' ', $regDK).'" class="lazyload img-featured" />';
				}

			}
		}

		$parentID = $searchCategoryParent->getParent($catID);
		$parentName = $searchCategory->getInfo('CategoryName',$parentID);

		$tgList = $searchTopicGroup->searchGroupByCat($catID);

		// get topic list as well
		$tCount = 0;
		$tList = false;
		foreach ($tgList as $myTG) {
			$tList = $searchTopic->searchTopicByGroupRandom3($myTG['TopicGroupID']);

			if ($tCount == 0 && $showStates == true) {
				break;
			} elseif ($tCount == 1 && $showCities == true) {
				break;
			} elseif ($tCount > 1) {
				break;
			}

			$tCount++;
		}



		$c = $catDetails['CategoryName'];
		$desc = $catDetails['CategoryDesc'];
		$descS = $catDetails['StateDesc'];
		$descC = $catDetails['CityDesc'];

		$stateInit = $catDetails['StateInit'];
		$cityInit = $catDetails['CityInit'];

		$searchCategoryRegionContent = Yunk::getModel('SearchCategoryRegionContentData');
		$stateInit = $searchCategoryRegionContent->getContentByCategoryAndState($catID,$myRegion['RegionState']);
		$cityInit = $searchCategoryRegionContent->getContentByCategoryAndStateAndPart($catID,$myRegion['RegionState'],$myRegion['RegionStatePart']);

		if ($showCities == true && strlen($stateInit)) { // state page
			$desc = $stateInit;
		} elseif ($showStates == false && $showCities == false && strlen($cityInit)) {
			$desc = $cityInit;
			$desc = str_ireplace('~statelink~', $stateLink, $desc);
			$descC = str_ireplace('~statelink~', $stateLink, $descC);
		}

		$hasFeed = 0;
		$searchCategoryRegionFeed = Yunk::getModel('SearchCategoryRegionFeedData');
		$stateFeedList = $searchCategoryRegionFeed->getFeedByCategoryAndState($catID,$myRegion['RegionState']);
		$cityFeedList = $searchCategoryRegionFeed->getFeedByCategoryAndStateAndPart($catID,$myRegion['RegionState'],$myRegion['RegionStatePart']);
		$mainFeedList = $searchCategoryRegionFeed->getFeedByCategoryNoRegion($catID);

		$feedList = array();

		if ($showCities == true && count($stateFeedList)) { // state page
			$feedList = $stateFeedList;
			if (is_iterable($feedList)) {
				foreach ($feedList as $myFeedItem) {
					$hasFeed = 1;
				}
			}

		} elseif ($showStates == false && $showCities == false && count($cityFeedList)) {
			$feedList = $cityFeedList;
			if (is_iterable($feedList)) {
				foreach ($feedList as $myFeedItem) {
					$hasFeed = 1;
				}
			}
		}

		if (count($mainFeedList) && $hasFeed == 0) {
			$feedList = $mainFeedList;
			if (is_iterable($feedList)) {
				foreach ($feedList as $myFeedItem) {
					$hasFeed = 1;
				}
			}

		}

		if ($subCatName != '' && strlen($catDetails['SubCatInit'])) {
			$desc = $catDetails['SubCatInit'];
		}

		$desc = str_ireplace('~seoimage~', $imageHTML, $desc);

		if ($subcat_custom1 != '' || $subcat_custom2 != '') {
			$subcat_custom1 = str_ireplace('~seoimage~', $imageHTML, $subcat_custom1);
			$subcat_custom2 = str_ireplace('~seoimage~', $imageHTML, $subcat_custom2);

			$subcat_custom1 = str_ireplace('~in catname~', 'in '.$catDetails['CategoryName'], $subcat_custom1);
			$subcat_custom1 = str_ireplace('~for catname~', 'for '.$catDetails['CategoryName'], $subcat_custom1);
			$subcat_custom1 = str_ireplace('~around catname~', 'around '.$catDetails['CategoryName'], $subcat_custom1);
			$subcat_custom1 = str_ireplace('~catname~', $catDetails['CategoryName'], $subcat_custom1);
			$subcat_custom2 = str_ireplace('~in catname~', 'in '.$catDetails['CategoryName'], $subcat_custom2);
			$subcat_custom2 = str_ireplace('~for catname~', 'for '.$catDetails['CategoryName'], $subcat_custom2);
			$subcat_custom2 = str_ireplace('~around catname~', 'around '.$catDetails['CategoryName'], $subcat_custom2);
			$subcat_custom2 = str_ireplace('~catname~', $catDetails['CategoryName'], $subcat_custom2);
		}



		if ($subCatName == '') {
			$desc = str_ireplace(' ~for subcat~', '', $desc);
			$desc = str_ireplace(' ~subcat~', '', $desc);
			$desc = str_ireplace(' ~subcattext~', '', $desc);
			$desc = str_ireplace('~for subcat~ ', '', $desc);
			$desc = str_ireplace('~subcat~ ', '', $desc);
			$desc = str_ireplace('~subcattext~ ', '', $desc);
			$desc = str_ireplace('~for subcat~', '', $desc);
			$desc = str_ireplace('~subcat~', '', $desc);
			$desc = str_ireplace('~subcattext~', '', $desc);
		} else {
			$desc = str_ireplace('~for subcat~', 'for '.$subCatName, $desc);
			$desc = str_ireplace('~subcat~', $subCatName, $desc);
			$desc = str_ireplace('~subcattext~', '<p>'.$subcat_custom1.'</p><p>'.$subcat_custom2.'</p>', $desc);
		}

		if ($custom_region_name == '' || $custom_region_name == 'ALL') {
			$desc = str_ireplace(' ~in region~', '', $desc);
			$desc = str_ireplace(' ~around region~', '', $desc);
			$desc = str_ireplace(' ~region~', '', $desc);
			$desc = str_ireplace(' ~near region~', '', $desc);
			$desc = str_ireplace(' ~of region~', '', $desc);
			$desc = str_ireplace(' ~from region~', '', $desc);
			$desc = str_ireplace(' ~in the region area~', '', $desc);
			$desc = str_ireplace(' ~from the region area~', '', $desc);

			$desc = str_ireplace('~in region~ ', '', $desc);
			$desc = str_ireplace('~around region~ ', '', $desc);
			$desc = str_ireplace('~region~ ', '', $desc);
			$desc = str_ireplace('~near region~ ', '', $desc);
			$desc = str_ireplace('~of region~ ', '', $desc);
			$desc = str_ireplace('~from region~ ', '', $desc);
			$desc = str_ireplace('~in the region area~ ', '', $desc);
			$desc = str_ireplace('~from the region area~ ', '', $desc);

			$desc = str_ireplace('~in region~', '', $desc);
			$desc = str_ireplace('~around region~', '', $desc);
			$desc = str_ireplace('~region~', '', $desc);
			$desc = str_ireplace('~near region~', '', $desc);
			$desc = str_ireplace('~of region~', '', $desc);
			$desc = str_ireplace('~from region~', '', $desc);
			$desc = str_ireplace('~in the region area~', '', $desc);
			$desc = str_ireplace('~from the region area~', '', $desc);

			$descS = str_ireplace(' ~in region~', '', $descS);
			$descS = str_ireplace(' ~around region~', '', $descS);
			$descS = str_ireplace(' ~region~', '', $descS);
			$descS = str_ireplace(' ~near region~', '', $descS);
			$descS = str_ireplace(' ~of region~', '', $descS);
			$descS = str_ireplace(' ~from region~', '', $descS);
			$descS = str_ireplace(' ~in the region area~', '', $descS);
			$descS = str_ireplace(' ~from the region area~', '', $descS);

			$descS = str_ireplace('~in region~ ', '', $descS);
			$descS = str_ireplace('~around region~ ', '', $descS);
			$descS = str_ireplace('~region~ ', '', $descS);
			$descS = str_ireplace('~near region~ ', '', $descS);
			$descS = str_ireplace('~of region~ ', '', $descS);
			$descS = str_ireplace('~from region~ ', '', $descS);
			$descS = str_ireplace('~in the region area~ ', '', $descS);
			$descS = str_ireplace('~from the region area~ ', '', $descS);

			$descS = str_ireplace('~in region~', '', $descS);
			$descS = str_ireplace('~around region~', '', $descS);
			$descS = str_ireplace('~region~', '', $descS);
			$descS = str_ireplace('~near region~', '', $descS);
			$descS = str_ireplace('~of region~', '', $descS);
			$descS = str_ireplace('~from region~', '', $descS);
			$descS = str_ireplace('~in the region area~', '', $descS);
			$descS = str_ireplace('~from the region area~', '', $descS);

			$descC = str_ireplace(' ~in region~', '', $descC);
			$descC = str_ireplace(' ~around region~', '', $descC);
			$descC = str_ireplace(' ~region~', '', $descC);
			$descC = str_ireplace(' ~near region~', '', $descC);
			$descC = str_ireplace(' ~of region~', '', $descC);
			$descC = str_ireplace(' ~from region~', '', $descC);
			$descC = str_ireplace(' ~in the region area~', '', $descC);
			$descC = str_ireplace(' ~from the region area~', '', $descC);

			$descC = str_ireplace('~in region~ ', '', $descC);
			$descC = str_ireplace('~around region~ ', '', $descC);
			$descC = str_ireplace('~region~ ', '', $descC);
			$descC = str_ireplace('~near region~ ', '', $descC);
			$descC = str_ireplace('~of region~ ', '', $descC);
			$descC = str_ireplace('~from region~ ', '', $descC);
			$descC = str_ireplace('~in the region area~ ', '', $descC);
			$descC = str_ireplace('~from the region area~ ', '', $descC);

			$descC = str_ireplace('~in region~', '', $descC);
			$descC = str_ireplace('~around region~', '', $descC);
			$descC = str_ireplace('~region~', '', $descC);
			$descC = str_ireplace('~near region~', '', $descC);
			$descC = str_ireplace('~of region~', '', $descC);
			$descC = str_ireplace('~from region~', '', $descC);
			$descC = str_ireplace('~in the region area~', '', $descC);
			$descC = str_ireplace('~from the region area~', '', $descC);


			$region_custom1 = str_ireplace(' ~in region~', '', $region_custom1);
			$region_custom1 = str_ireplace(' ~around region~', '', $region_custom1);
			$region_custom1 = str_ireplace(' ~region~', '', $region_custom1);
			$region_custom1 = str_ireplace(' ~near region~', '', $region_custom1);
			$region_custom1 = str_ireplace(' ~of region~', '', $region_custom1);
			$region_custom1 = str_ireplace(' ~from region~', '', $region_custom1);
			$region_custom1 = str_ireplace(' ~in the region area~', '', $region_custom1);
			$region_custom1 = str_ireplace(' ~from the region area~', '', $region_custom1);

			$region_custom1 = str_ireplace('~in region~ ', '', $region_custom1);
			$region_custom1 = str_ireplace('~around region~ ', '', $region_custom1);
			$region_custom1 = str_ireplace('~region~ ', '', $region_custom1);
			$region_custom1 = str_ireplace('~near region~ ', '', $region_custom1);
			$region_custom1 = str_ireplace('~of region~ ', '', $region_custom1);
			$region_custom1 = str_ireplace('~from region~ ', '', $region_custom1);
			$region_custom1 = str_ireplace('~in the region area~ ', '', $region_custom1);
			$region_custom1 = str_ireplace('~from the region area~ ', '', $region_custom1);

			$region_custom1 = str_ireplace('~in region~', '', $region_custom1);
			$region_custom1 = str_ireplace('~around region~', '', $region_custom1);
			$region_custom1 = str_ireplace('~region~', '', $region_custom1);
			$region_custom1 = str_ireplace('~near region~', '', $region_custom1);
			$region_custom1 = str_ireplace('~of region~', '', $region_custom1);
			$region_custom1 = str_ireplace('~from region~', '', $region_custom1);
			$region_custom1 = str_ireplace('~in the region area~', '', $region_custom1);
			$region_custom1 = str_ireplace('~from the region area~', '', $region_custom1);

			$region_custom2 = str_ireplace(' ~in region~', '', $region_custom2);
			$region_custom2 = str_ireplace(' ~around region~', '', $region_custom2);
			$region_custom2 = str_ireplace(' ~region~', '', $region_custom2);
			$region_custom2 = str_ireplace(' ~near region~', '', $region_custom2);
			$region_custom2 = str_ireplace(' ~of region~', '', $region_custom2);
			$region_custom2 = str_ireplace(' ~from region~', '', $region_custom2);
			$region_custom2 = str_ireplace(' ~in the region area~', '', $region_custom2);
			$region_custom2 = str_ireplace(' ~from the region area~', '', $region_custom2);

			$region_custom2 = str_ireplace('~in region~ ', '', $region_custom2);
			$region_custom2 = str_ireplace('~around region~ ', '', $region_custom2);
			$region_custom2 = str_ireplace('~region~ ', '', $region_custom2);
			$region_custom2 = str_ireplace('~near region~ ', '', $region_custom2);
			$region_custom2 = str_ireplace('~of region~ ', '', $region_custom2);
			$region_custom2 = str_ireplace('~from region~ ', '', $region_custom2);
			$region_custom2 = str_ireplace('~in the region area~ ', '', $region_custom2);
			$region_custom2 = str_ireplace('~from the region area~ ', '', $region_custom2);

			$region_custom2 = str_ireplace('~in region~', '', $region_custom2);
			$region_custom2 = str_ireplace('~around region~', '', $region_custom2);
			$region_custom2 = str_ireplace('~region~', '', $region_custom2);
			$region_custom2 = str_ireplace('~near region~', '', $region_custom2);
			$region_custom2 = str_ireplace('~of region~', '', $region_custom2);
			$region_custom2 = str_ireplace('~from region~', '', $region_custom2);
			$region_custom2 = str_ireplace('~in the region area~', '', $region_custom2);
			$region_custom2 = str_ireplace('~from the region area~', '', $region_custom2);
		} else {
			$desc = str_ireplace('~in region~', 'in '.$custom_region_name, $desc);
			$desc = str_ireplace('~around region~', 'around '.$custom_region_name, $desc);
			$desc = str_ireplace('~region~', $custom_region_name, $desc);
			$desc = str_ireplace('~near region~', 'near '.$custom_region_name, $desc);
			$desc = str_ireplace('~of region~', 'of '.$custom_region_name, $desc);
			$desc = str_ireplace('~from region~', 'from '.$custom_region_name, $desc);
			$desc = str_ireplace('~in the region area~', 'in the '.$custom_region_name.' area', $desc);
			$desc = str_ireplace('~from the region area~', 'from the '.$custom_region_name.' area', $desc);

			$descS = str_ireplace('~in region~', 'in '.$custom_region_name, $descS);
			$descS = str_ireplace('~around region~', 'around '.$custom_region_name, $descS);
			$descS = str_ireplace('~region~', $custom_region_name, $descS);
			$descS = str_ireplace('~near region~', 'near '.$custom_region_name, $descS);
			$descS = str_ireplace('~of region~', 'of '.$custom_region_name, $descS);
			$descS = str_ireplace('~from region~', 'from '.$custom_region_name, $descS);
			$descS = str_ireplace('~in the region area~', 'in the '.$custom_region_name.' area', $descS);
			$descS = str_ireplace('~from the region area~', 'from the '.$custom_region_name.' area', $descS);

			$descC = str_ireplace('~in region~', 'in '.$custom_region_name, $descC);
			$descC = str_ireplace('~around region~', 'around '.$custom_region_name, $descC);
			$descC = str_ireplace('~region~', $custom_region_name, $descC);
			$descC = str_ireplace('~near region~', 'near '.$custom_region_name, $descC);
			$descC = str_ireplace('~of region~', 'of '.$custom_region_name, $descC);
			$descC = str_ireplace('~from region~', 'from '.$custom_region_name, $descC);
			$descC = str_ireplace('~in the region area~', 'in the '.$custom_region_name.' area', $descC);
			$descC = str_ireplace('~from the region area~', 'from the '.$custom_region_name.' area', $descC);

			$region_custom1 = str_ireplace('~in region~', 'in '.$custom_region_name, $region_custom1);
			$region_custom1 = str_ireplace('~around region~', 'around '.$custom_region_name, $region_custom1);
			$region_custom1 = str_ireplace('~region~', $custom_region_name, $region_custom1);
			$region_custom1 = str_ireplace('~near region~', 'near '.$custom_region_name, $region_custom1);
			$region_custom1 = str_ireplace('~of region~', 'of '.$custom_region_name, $region_custom1);
			$region_custom1 = str_ireplace('~from region~', 'from '.$custom_region_name, $region_custom1);
			$region_custom1 = str_ireplace('~in the region area~', 'in the '.$custom_region_name.' area', $region_custom1);
			$region_custom1 = str_ireplace('~from the region area~', 'from the '.$custom_region_name.' area', $region_custom1);

			$region_custom2 = str_ireplace('~in region~', 'in '.$custom_region_name, $region_custom2);
			$region_custom2 = str_ireplace('~around region~', 'around '.$custom_region_name, $region_custom2);
			$region_custom2 = str_ireplace('~region~', $custom_region_name, $region_custom2);
			$region_custom2 = str_ireplace('~near region~', 'near '.$custom_region_name, $region_custom2);
			$region_custom2 = str_ireplace('~of region~', 'of '.$custom_region_name, $region_custom2);
			$region_custom2 = str_ireplace('~from region~', 'from '.$custom_region_name, $region_custom2);
			$region_custom2 = str_ireplace('~in the region area~', 'in the '.$custom_region_name.' area', $region_custom2);
			$region_custom2 = str_ireplace('~from the region area~', 'from the '.$custom_region_name.' area', $region_custom2);
		}

		// cleanup any more seoimage tags
		$descS = str_ireplace('~seoimage~', $imageHTML, $descS);
		$descC = str_ireplace('~seoimage~', $imageHTML, $descC);

		if ($regDK == 'ALL') {
			$desc = str_ireplace('~regionurlpart~', '', $desc);
			$descS = str_ireplace('~regionurlpart~', '', $descS);
			$descC = str_ireplace('~regionurlpart~', '', $descC);
			$region_custom1 = str_ireplace('~regionurlpart~', '', $region_custom1);
			$region_custom2 = str_ireplace('~regionurlpart~', '', $region_custom2);
		} else {
			$desc = str_ireplace('~regionurlpart~', $regDK.'/', $desc);
			$descS = str_ireplace('~regionurlpart~', $regDK.'/', $descS);
			$descC = str_ireplace('~regionurlpart~', $regDK.'/', $descC);
			$region_custom1 = str_ireplace('~regionurlpart~', $regDK.'/', $region_custom1);
			$region_custom2 = str_ireplace('~regionurlpart~', $regDK.'/', $region_custom2);
		}

		$meta_desc = strip_tags($desc);
		$meta_desc = substr($meta_desc,0,165);

		$canonPage = '';

		if ($thePage > 1) {
			$meta_desc .= ' - Page '.$thePage;

			if ($prevPage > 1) {
				$canonPage = '<link rel="prev" href="'.$baseURL.'page/'.$prevPage.'/" />';
			} elseif ($prevPage == 1) {
				$canonPage = '<link rel="prev" href="'.$baseURL.'" />';
			}

			if ($hasNextPage) {
				$nextPage = $thePage + 1;
				$canonPage .= '<link rel="next" href="'.$baseURL.'page/'.$nextPage.'/" />';
			}

			//$this->arguments['canonical'] = '<link rel="canonical" href="'.$baseURL.'" />';
			$this->arguments['canonical'] = $canonPage;
		} elseif ($thePage == 1) {
			if ($hasNextPage) {
				$nextPage = $thePage + 1;
				$canonPage .= '<link rel="next" href="'.$baseURL.'page/'.$nextPage.'/" />';
			}
			$this->arguments['canonical'] = $canonPage;
		}

		if ($thePage > 1) {
			$desc = '';
			$descC = '';
			$descS = '';
			$meta_desc = 'Page '.$thePage.' - '.$meta_desc;
		}

		$subCatList = array();
		if ($subcatDK == '') {
			if ($regDK == 'ALL') {
				$subCatList = $searchSubCategory->getList();
			}
		}

		$this->arguments['subCatList'] = $subCatList;

		$this->arguments['subCatDK'] = $subcatDK;
		$this->arguments['subCatDetails'] = $subCatDetails;

		$this->arguments['c'] = $c;

		if (strpos($desc, '~region2inject~') !== false || strpos($descS, '~region2inject~') !== false || strpos($descC, '~region2inject~') !== false) {
			$desc = str_ireplace('~region2inject~', $region_custom2, $desc);
			$descS = str_ireplace('~region2inject~', $region_custom2, $descS);
			$descC = str_ireplace('~region2inject~', $region_custom2, $descC);
			$region_custom2 = '';
		}

		$this->arguments['cdesc'] = $desc;
		$this->arguments['cdescs'] = $descS;
		$this->arguments['cdescc'] = $descC;
		$this->arguments['rcustom1'] = $region_custom1;
		$this->arguments['rcustom2'] = $region_custom2;

		$this->arguments['subcatcustom1'] = $subcat_custom1;
		$this->arguments['subcatcustom2'] = $subcat_custom2;

		$this->arguments['tgList'] = $tgList;
		$this->arguments['tgCount'] = count($tgList);

		$this->arguments['tList'] = $tList;
		$this->arguments['tCount'] = count($tList);

    // GeoCategory Page Titles
		if ($t_region_name != ' | ALL') {
			if ($thePage > 1) {
				$this->arguments['title_append'] = $c.' in '.$custom_region_name.' | '.$myRegion['RegionState'].' - Page '.$thePage;
			} else {
				$this->arguments['title_append'] = $c.' - '.$custom_region_name.' - '.$myRegion['RegionState'].' | '.RFC_CO_NAME;
			}

		} else {
			if ($thePage > 1) {
				$this->arguments['title_append'] = $c.' - Page '.$thePage;
			} else {
				$this->arguments['title_append'] = $c.' | '.RFC_CO_NAME;
			}
		}

    // GeoCategory Page Meta Descrip & Keywords
		$this->arguments['meta_desc'] = $meta_desc;
		$this->arguments['meta_key'] = $c.', '.$custom_region_name.', '.PAGE_GEOCAT_KEYWORDS;

		$this->arguments['regionList'] = $regionList;
		$this->arguments['showStates'] = $showStates;
		$this->arguments['showCities'] = $showCities;
		$this->arguments['catDK'] = $catDK;
		$this->arguments['myCurrentRegion'] = $myRegion;
		$this->arguments['resultList'] = $resultList;
		$this->arguments['feedList'] = $feedList;
		$this->arguments['hasFeed'] = $hasFeed;
		$this->arguments['thePage'] = $thePage;
		$this->arguments['prevPage'] = $prevPage;
		$this->arguments['hasNextPage'] = $hasNextPage;
		$this->arguments['nextPage'] = $thePage + 1;
		$this->arguments['baseURL'] = $baseURL;
		$this->arguments['catID'] = $catID;

		//$tmpDate = explode(' ', $catDetails['PostDate']);
		$noSlashURL = substr(THEFULLURL, 0, strlen(THEFULLURL)-1);
		$imgwidth = '850';
		$imgheight = '475';

		// GeoCategory Page Structured Data Markup
		if ($showStates) { // Parent Page

			$seoimageTmp = SEO_IMAGE;
			$seoimageTmp = str_ireplace('~seoimage~', $imageHTML, $seoimageTmp);

			// Schema Structured Data Markup script ** HAS BEEN MOVED TO TEMPLATE **
      $this->arguments['ScriptSchemaGeoCat'] = '';

			// OG/Facebook Structured Data Markup ** HAS BEEN MOVED TO TEMPLATE **
      $this->arguments['ScriptOGGeoCat'] = '';

      $company = Yunk::getModel('CompanyData');
			$companyDetails = $company->getInfoAll(1);
			$twitterHandle = str_ireplace('https://twitter.com/', '@', $companyDetails['TwitterURL']);

			// Twitter Card Structured Data Markup ** HAS BEEN MOVED TO TEMPLATE **
      $this->arguments['ScriptTWCardGeoCat'] = '';

      // SEOImage defined on parent pages
      $this->arguments['seoimage'] = $seoimageTmp;

      // SEOImage URL defined on parent pages
      $this->arguments['seoImageUrl'] = $catDetails['FeedImageParent'];

      // GeoCategory Page Structured Data Markup
		} elseif ($showCities) { // State Page

			$audienceTmp = SCRIPT_AUDIENCE_WITHREGION;
			$audienceTmp = str_ireplace('~region~', $custom_region_name, $audienceTmp);

      $coverageTmp = SCRIPT_SPATIAL_COV_REGION;
      $coverageTmp = str_ireplace('~region~', $custom_region_name, $coverageTmp);

      $localeTmp = OG_LOCALE;
      $localeTmp = str_ireplace('~region~', $custom_region_name, $localeTmp);

      $regionTmp = REGION;
      $regionTmp = str_ireplace('~region~', $custom_region_name, $regionTmp);

      $urlpartTmp = REGION_URL_PART;
      $urlpartTmp = str_ireplace('~regionurlpart~', $regDK, $urlpartTmp);

			$seoimageTmp = SEO_IMAGE;
			$seoimageTmp = str_ireplace('~seoimage~', $imageHTML, $seoimageTmp);

			// Schema Structured Data Markup script ** HAS BEEN MOVED TO TEMPLATE **
      $this->arguments['ScriptSchemaGeoCat'] = '';

			// OG/Facebook Structured Data Markup ** HAS BEEN MOVED TO TEMPLATE **
      $this->arguments['ScriptOGGeoCat'] = '';

			$company = Yunk::getModel('CompanyData');
			$companyDetails = $company->getInfoAll(1);
			$twitterHandle = str_ireplace('https://twitter.com/', '@', $companyDetails['TwitterURL']);

      // Twitter Card Data
      $this->arguments['ScriptTWCardGeoCat'] = '';

      // Region defined on state pages
      $this->arguments['region'] = $regionTmp;

      // RegionURLPart defined on state pages
      $this->arguments['regionurlpart'] = $urlpartTmp;

      // SEOImage defined on state pages
      $this->arguments['seoimage'] = $seoimageTmp;

      // SEOImage URL defined on state pages
      $this->arguments['seoImageUrl'] = $catDetails['FeedImageState'];

      // GeoCategory Page Structured Data Markup
		} else { // City Page

			$audienceTmp = SCRIPT_AUDIENCE_WITHREGION;
			$audienceTmp = str_ireplace('~region~', $custom_region_name, $audienceTmp);

      $coverageTmp = SCRIPT_SPATIAL_COV_REGION;
      $coverageTmp = str_ireplace('~region~', $custom_region_name, $coverageTmp);

      $localeTmp = OG_LOCALE;
      $localeTmp = str_ireplace('~region~', $custom_region_name, $localeTmp);

      $regionTmp = REGION;
      $regionTmp = str_ireplace('~region~', $custom_region_name, $regionTmp);

      $urlpartTmp = REGION_URL_PART;
      $urlpartTmp = str_ireplace('~regionurlpart~', $regDK, $urlpartTmp);

      $statelinkTmp = STATE_LINK;
      $statelinkTmp = str_ireplace('~statelink~', $stateLink, $statelinkTmp);

			$seoimageTmp = SEO_IMAGE;
			$seoimageTmp = str_ireplace('~seoimage~', $imageHTML, $seoimageTmp);

			$custom_region_nameTmp = $myRegion['RegionState'];
			$stateList = $region->getBaseStateList();
			foreach ($stateList as $myState) {
				if ($myState[0] == $myRegion['RegionState']) {
					$custom_region_nameTmp = $myState[1];
				}
			}

			$stateTitle = $c.' - '.$custom_region_nameTmp;
			$stateRegionTmp = $region->getRegionListByStateNoCity($myRegion['RegionState']);

			// Schema Structured Data Markup script ** HAS BEEN MOVED TO TEMPLATE **
      $this->arguments['ScriptSchemaGeoCat'] = '';

			// OG/Facebook Structured Data Markup ** HAS BEEN MOVED TO TEMPLATE **
      $this->arguments['ScriptOGGeoCat'] = '';

      $company = Yunk::getModel('CompanyData');
			$companyDetails = $company->getInfoAll(1);
			$twitterHandle = str_ireplace('https://twitter.com/', '@', $companyDetails['TwitterURL']);

			// Twitter Card Structured Data Markup ** HAS BEEN MOVED TO TEMPLATE **
      $this->arguments['ScriptTWCardGeoCat'] = '';

      // Region defined on city pages
      $this->arguments['region'] = $regionTmp;

      // RegionURLPart defined on city pages
      $this->arguments['regionurlpart'] = $urlpartTmp;

      // StateLink defined on city pages
      $this->arguments['statelink'] = $statelinkTmp;

      // SEOImage defined on city pages
      $this->arguments['seoimage'] = $seoimageTmp;

      // SEOImage URL defined on city pages
      $this->arguments['seoImageUrl'] = $catDetails['FeedImageCity'];

		}

		$yTranslate = Yunk::getModel('YTranslateEngine');
		$this->arguments = $yTranslate->setIndex($translateNum)->filterArguments($this->arguments);

		// glossary was hurting priority in SEO, disabled after optimizations
		//if (isset($_GET['dogloss'])) {
		//$this->doGloss();
		//}

    $this->arguments['GeocatPage'] = GEOCAT_PAGE;

		// set template
		$this->template = 'core/front/bodycat.tpl';

	}

	public function doGloss() {

		$glossary_terms = array();

		$glossary = Yunk::getModel('GlossaryData');

		$termList = $glossary->getWordList('');

		$x = 0;
		foreach ($termList as $word) {
			$glossary_terms[$x]['Word'] = $word['GlossaryWord'];
			$glossary_terms[$x]['Key'] = $word['DomainKey'];
			$glossary_terms[$x]['Def'] = $word['GlossaryDef'];
			$x++;
		}

		if (strlen($this->arguments['cdesc'])) {
			$dom = new DOMDocument;
			$dom->loadHTML($this->arguments['cdesc']);
			dom_link_glossary($dom, $glossary_terms);

			//$this->arguments['cdesc'] = $dom->saveHTML();
			$this->arguments['cdesc'] = preg_replace('/^<!DOCTYPE.+?>/', '', str_replace( array('<html>', '</html>', '<body>', '</body>'), array('', '', '', ''), $dom->saveHTML()));
		}

		if (strlen($this->arguments['cdescs'])) {
			$doms = new DOMDocument;
			$doms->loadHTML($this->arguments['cdescs']);
			dom_link_glossary($doms, $glossary_terms);
			$this->arguments['cdescs'] = preg_replace('/^<!DOCTYPE.+?>/', '', str_replace( array('<html>', '</html>', '<body>', '</body>'), array('', '', '', ''), $doms->saveHTML()));
		}

		if (strlen($this->arguments['cdescc'])) {
			$domc = new DOMDocument;
			$domc->loadHTML($this->arguments['cdescc']);
			dom_link_glossary($domc, $glossary_terms);
			$this->arguments['cdescc'] = preg_replace('/^<!DOCTYPE.+?>/', '', str_replace( array('<html>', '</html>', '<body>', '</body>'), array('', '', '', ''), $domc->saveHTML()));
		}

		if (strlen($this->arguments['rcustom1'])) {
			$domr1 = new DOMDocument;
			$domr1->loadHTML($this->arguments['rcustom1']);
			dom_link_glossary($domr1, $glossary_terms);
			$this->arguments['rcustom1'] = preg_replace('/^<!DOCTYPE.+?>/', '', str_replace( array('<html>', '</html>', '<body>', '</body>'), array('', '', '', ''), $domr1->saveHTML()));
		}

		if (strlen($this->arguments['rcustom2'])) {
			$domr2 = new DOMDocument;
			$domr2->loadHTML($this->arguments['rcustom2']);
			dom_link_glossary($domr2, $glossary_terms);
			$this->arguments['rcustom2'] = preg_replace('/^<!DOCTYPE.+?>/', '', str_replace( array('<html>', '</html>', '<body>', '</body>'), array('', '', '', ''), $domr2->saveHTML()));
		}

		if (strlen($this->arguments['subcatcustom1'])) {
			$domsc1 = new DOMDocument;
			$domsc1->loadHTML($this->arguments['subcatcustom1']);
			dom_link_glossary($domsc1, $glossary_terms);
			$this->arguments['subcatcustom1'] = preg_replace('/^<!DOCTYPE.+?>/', '', str_replace( array('<html>', '</html>', '<body>', '</body>'), array('', '', '', ''), $domsc1->saveHTML()));
		}

		if (strlen($this->arguments['subcatcustom2'])) {
			$domsc2 = new DOMDocument;
			$domsc2->loadHTML($this->arguments['subcatcustom2']);
			dom_link_glossary($domsc2, $glossary_terms);
			$this->arguments['subcatcustom2'] = preg_replace('/^<!DOCTYPE.+?>/', '', str_replace( array('<html>', '</html>', '<body>', '</body>'), array('', '', '', ''), $domsc2->saveHTML()));
		}


		/*$this->arguments['cdesc'] = $desc;
		$this->arguments['cdescs'] = $descS;
		$this->arguments['cdescc'] = $descC;
		$this->arguments['rcustom1'] = $region_custom1;
		$this->arguments['rcustom2'] = $region_custom2;

		$this->arguments['subcatcustom1'] = $subcat_custom1;
		$this->arguments['subcatcustom2'] = $subcat_custom2; */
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
