<?php

class SearchResultPageController extends YunkPageController
{

	/* Page specific code */
	public function makePage() {

		$catID = Yunk::getRequestVar('c');

		$regState = Yunk::getRequestVar('rs');

		$regCity = Yunk::getRequestVar('rc');

		$searchTerm = Yunk::getRequestVar('q');

		$resultList = array();

		$searchListing = Yunk::getModel('SearchListingData');
		$searchCategory = Yunk::getModel('SearchCategoryData');
		$searchCategoryParent = Yunk::getModel('SearchCategoryParentData');
		$searchListingRegion = Yunk::getModel('SearchListingRegionData');
		$searchTopic = Yunk::getModel('SearchTopicData');
		$group = Yunk::getModel('SearchTopicGroupData');
    $user = Yunk::getModel('UserData');
    $userDetails = $user->getInfoAll($topicDetails['UserID']);
		$region = Yunk::getModel('RegionData');

		if ($catID != NOTSET) {
			$catDetails = $searchCategory->getInfoAll($catID);
			header("HTTP/1.1 301 Moved Permanently");
			header("Location: ".THEFULLURL.'SearchResult/'.$regState.'/'.$regCity.'/'.$catDetails['DomainKey'].'/');
			die();
		}

		$hasNextPage = false;
		$prevPage = 0;
		$thePage = 1;

		if ($catID == NOTSET && $searchTerm == NOTSET) {

			$params = explode('/',Yunk::getGetVar('var'));
			if ($params[1] == 'q') {

				if (!isset($params[3])) {
					header("HTTP/1.1 301 Moved Permanently");
					header("Location: ".THEFULLURL.'SearchResult/q/'.$params[2].'/');
					die();
				}

				$searchTerm = $params[2];

				$searchTerm = str_ireplace('-', ' ', $searchTerm);
				$baseURL = THEFULLURL.'SearchResult/q/'.$params[2].'/';
				if (isset($params[4])) {
					$thePage = $params[4];
					$prevPage = $thePage - 1;
				} else {
					$thePage = 1;
				}
			} else {
				//$catID = $params[1];
				$regState = $params[1];
				$regCity = $params[2];
				$catDK = $params[3];

				// 301 redirects

				$catDetails = $searchCategory->getCategoryByDomainKey($catDK);
				if ($catDK == '') {
					$catDetails = false;
				}

				if (!$catDetails) {
					header("HTTP/1.1 404 Not Found");
					$this->arguments['404URL'] = 'http://'.$_SERVER["SERVER_NAME"].$_SERVER["REQUEST_URI"];
					$this->arguments['title_append'] = '404';
					$this->template = 'body404.tpl';
					return;
				}

				$catID = $catDetails['SearchCategoryID'];
				if (isset($params[5])) {
					$thePage = $params[5];
					$prevPage = $thePage - 1;
				} else {
					$thePage = 1;
				}
				$countEnd = $thePage * 20;
				$countStart = $countEnd - 20;
				$baseURL = THEFULLURL.'SearchResult/'.$regState.'/'.$regCity.'/'.$catDK.'/';
			}

		}

		if ($catID != NOTSET) {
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

			if ($regState != NOTSET && $regState !== 0 && $regState !== '0' && $regState !== 'auto') {
				if ($regCity != NOTSET && $regCity !== 0 && $regCity !== '0' && $regCity !== 'auto' && $regCity != 'ALL') {
					$myRegion = $region->getRegionByStateAndCity($regState,$regCity);
					$t_region_name = ' | '.$regState.' '.$regCity;
					$custom_region_name = $regCity.', '.$regState;
					$stateList = $region->getBaseStateList();
					foreach ($stateList as $myState) {
						if ($myState[0] == $regState) {
							$custom_region_name = $regCity.', '.$myState[1];
						}
					}

				} else {
					if ($regState == 'ALL') {
						$showStates = true;
					} else {
						$showCities = true;
					}


					$myRegion = $region->getRegionByStateAndCity($regState,'');
					$t_region_name = ' | '.$regState;

					$custom_region_name = $regState;

					$stateList = $region->getBaseStateList();
					foreach ($stateList as $myState) {
						if ($myState[0] == $regState) {
							$custom_region_name = $myState[1];
						}
					}
				}
				if ($myRegion) {
					$region_custom1 = $myRegion['Custom1'];
					$region_custom2 = $myRegion['Custom2'];
				} elseif ($regState != 'ALL') {
					header("HTTP/1.1 404 Not Found");
					$this->arguments['404URL'] = 'http://'.$_SERVER["SERVER_NAME"].$_SERVER["REQUEST_URI"];
					$this->arguments['title_append'] = '404';
					$this->template = 'body404.tpl';
					return;
				}

			} else {
				$myRegion = false;
			}

			if ($myRegion) {
				$tempList = $searchListing->getListingsByParentAndRegion($catID,$myRegion['RegionID']);
			} else {
				$tempList = $searchListing->getListingsByParentAndRegion($catID,false);
			}

			if ($regState != NOTSET && $regState !== 0 && $regState !== '0' && $regState !== 'auto') {

				$resultList = array();

				foreach ($tempList as $myResult) {

					if (empty($myRegion['RegionCity']) || $showCities == false) {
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

				}

				if ($showStates == true) {
					$tempRegionList = $region->getRegionList();
					$stateList = $region->getBaseStateList();
					$regionList = array();
					$filterregionList = array();
					foreach ($tempRegionList as $myRegion) {
						if (!in_array($myRegion['RegionState'],$filterregionList) && $myRegion['RegionState'] != 'ALL') {
							$sArray = array();
							$sArray['RegionState'] = $myRegion['RegionState'];
							foreach ($stateList as $myState) {
								if ($myState[0] == $myRegion['RegionState']) {
									$sArray['FullState'] = $myState[1];
								}
							}
							$filterregionList[] = $myRegion['RegionState'];
							$regionList[] = $sArray;
						}
					}
				} else {
					$regionList = $region->getRegionListByState($regState);
				}

			} else {

				//$regionList = $regState;

				$tempRegionList = $region->getRegionList();
				$stateList = $region->getBaseStateList();

				$regionList = array();
				$filterregionList = array();
				foreach ($tempRegionList as $myRegion) {
					if (!in_array($myRegion['RegionState'],$filterregionList) && $myRegion['RegionState'] != 'ALL') {
						$sArray = array();
						$sArray['RegionState'] = $myRegion['RegionState'];
						foreach ($stateList as $myState) {
							if ($myState[0] == $myRegion['RegionState']) {
								$sArray['FullState'] = $myState[1];
							}
						}
						$filterregionList[] = $myRegion['RegionState'];
						$regionList[] = $sArray;
					}
				}

				$showStates = true;

				$resultList = $tempList;

				$t_region_name = '';

			}

			$seoImage = Yunk::getModel('SEOImageData');
			if ($myRegion) {
				$imageHTML = $seoImage->getHTMLByCatAndRegion($catID,$myRegion['RegionID']);
			} else {
				$imageHTML = '';
			}

			$parentID = $searchCategoryParent->getParent($catID);
			$parentName = $searchCategory->getInfo('CategoryName',$parentID);

			$c = $searchCategory->getInfo('CategoryName',$catID);
			$desc = $searchCategory->getInfo('CategoryDesc',$catID);
			$descS = $searchCategory->getInfo('StateDesc',$catID);
			$descC = $searchCategory->getInfo('CityDesc',$catID);

			$desc = str_ireplace('~seoimage~', $imageHTML, $desc);

			if ($custom_region_name == '' || $custom_region_name == 'ALL') {
				$desc = str_ireplace(' ~in region~', '', $desc);
				$desc = str_ireplace(' ~around region~', '', $desc);
				$desc = str_ireplace(' ~region~', '', $desc);
				$desc = str_ireplace(' ~near region~', '', $desc);
				$desc = str_ireplace(' ~of region~', '', $desc);
				$desc = str_ireplace(' ~from region~', '', $desc);
				$desc = str_ireplace('~in region~ ', '', $desc);
				$desc = str_ireplace('~around region~ ', '', $desc);
				$desc = str_ireplace('~region~ ', '', $desc);
				$desc = str_ireplace('~near region~ ', '', $desc);
				$desc = str_ireplace('~of region~ ', '', $desc);
				$desc = str_ireplace('~from region~ ', '', $desc);
				$desc = str_ireplace('~in region~', '', $desc);
				$desc = str_ireplace('~around region~', '', $desc);
				$desc = str_ireplace('~region~', '', $desc);
				$desc = str_ireplace('~near region~', '', $desc);
				$desc = str_ireplace('~of region~', '', $desc);
				$desc = str_ireplace('~from region~', '', $desc);

				$descS = str_ireplace(' ~in region~', '', $descS);
				$descS = str_ireplace(' ~around region~', '', $descS);
				$descS = str_ireplace(' ~region~', '', $descS);
				$descS = str_ireplace(' ~near region~', '', $descS);
				$descS = str_ireplace(' ~of region~', '', $descS);
				$descS = str_ireplace(' ~from region~', '', $descS);
				$descS = str_ireplace('~in region~ ', '', $descS);
				$descS = str_ireplace('~around region~ ', '', $descS);
				$descS = str_ireplace('~region~ ', '', $descS);
				$descS = str_ireplace('~near region~ ', '', $descS);
				$descS = str_ireplace('~of region~ ', '', $descS);
				$descS = str_ireplace('~from region~ ', '', $descS);
				$descS = str_ireplace('~in region~', '', $descS);
				$descS = str_ireplace('~around region~', '', $descS);
				$descS = str_ireplace('~region~', '', $descS);
				$descS = str_ireplace('~near region~', '', $descS);
				$descS = str_ireplace('~of region~', '', $descS);
				$descS = str_ireplace('~from region~', '', $descS);

				$descC = str_ireplace(' ~in region~', '', $descC);
				$descC = str_ireplace(' ~around region~', '', $descC);
				$descC = str_ireplace(' ~region~', '', $descC);
				$descC = str_ireplace(' ~near region~', '', $descC);
				$descC = str_ireplace(' ~of region~', '', $descC);
				$descC = str_ireplace(' ~from region~', '', $descC);
				$descC = str_ireplace('~in region~ ', '', $descC);
				$descC = str_ireplace('~around region~ ', '', $descC);
				$descC = str_ireplace('~region~ ', '', $descC);
				$descC = str_ireplace('~near region~ ', '', $descC);
				$descC = str_ireplace('~of region~ ', '', $descC);
				$descC = str_ireplace('~from region~ ', '', $descC);
				$descC = str_ireplace('~in region~', '', $descC);
				$descC = str_ireplace('~around region~', '', $descC);
				$descC = str_ireplace('~region~', '', $descC);
				$descC = str_ireplace('~near region~', '', $descC);
				$descC = str_ireplace('~of region~', '', $descC);
				$descC = str_ireplace('~from region~', '', $descC);

				$region_custom1 = str_ireplace(' ~in region~', '', $region_custom1);
				$region_custom1 = str_ireplace(' ~around region~', '', $region_custom1);
				$region_custom1 = str_ireplace(' ~region~', '', $region_custom1);
				$region_custom1 = str_ireplace(' ~near region~', '', $region_custom1);
				$region_custom1 = str_ireplace(' ~of region~', '', $region_custom1);
				$region_custom1 = str_ireplace(' ~from region~', '', $region_custom1);
				$region_custom1 = str_ireplace('~in region~ ', '', $region_custom1);
				$region_custom1 = str_ireplace('~around region~ ', '', $region_custom1);
				$region_custom1 = str_ireplace('~region~ ', '', $region_custom1);
				$region_custom1 = str_ireplace('~near region~ ', '', $region_custom1);
				$region_custom1 = str_ireplace('~of region~ ', '', $region_custom1);
				$region_custom1 = str_ireplace('~from region~ ', '', $region_custom1);
				$region_custom1 = str_ireplace('~in region~', '', $region_custom1);
				$region_custom1 = str_ireplace('~around region~', '', $region_custom1);
				$region_custom1 = str_ireplace('~region~', '', $region_custom1);
				$region_custom1 = str_ireplace('~near region~', '', $region_custom1);
				$region_custom1 = str_ireplace('~of region~', '', $region_custom1);
				$region_custom1 = str_ireplace('~from region~', '', $region_custom1);

				$region_custom2 = str_ireplace(' ~in region~', '', $region_custom2);
				$region_custom2 = str_ireplace(' ~around region~', '', $region_custom2);
				$region_custom2 = str_ireplace(' ~region~', '', $region_custom2);
				$region_custom2 = str_ireplace(' ~near region~', '', $region_custom2);
				$region_custom2 = str_ireplace(' ~of region~', '', $region_custom2);
				$region_custom2 = str_ireplace(' ~from region~', '', $region_custom2);
				$region_custom2 = str_ireplace('~in region~ ', '', $region_custom2);
				$region_custom2 = str_ireplace('~around region~ ', '', $region_custom2);
				$region_custom2 = str_ireplace('~region~ ', '', $region_custom2);
				$region_custom2 = str_ireplace('~near region~ ', '', $region_custom2);
				$region_custom2 = str_ireplace('~of region~ ', '', $region_custom2);
				$region_custom2 = str_ireplace('~from region~ ', '', $region_custom2);
				$region_custom2 = str_ireplace('~in region~', '', $region_custom2);
				$region_custom2 = str_ireplace('~around region~', '', $region_custom2);
				$region_custom2 = str_ireplace('~region~', '', $region_custom2);
				$region_custom2 = str_ireplace('~near region~', '', $region_custom2);
				$region_custom2 = str_ireplace('~of region~', '', $region_custom2);
				$region_custom2 = str_ireplace('~from region~', '', $region_custom2);
			} else {
				$desc = str_ireplace('~in region~', 'in '.$custom_region_name, $desc);
				$desc = str_ireplace('~around region~', 'around '.$custom_region_name, $desc);
				$desc = str_ireplace('~region~', $custom_region_name, $desc);
				$desc = str_ireplace('~near region~', 'near '.$custom_region_name, $desc);
				$desc = str_ireplace('~of region~', 'of '.$custom_region_name, $desc);
				$desc = str_ireplace('~from region~', 'from '.$custom_region_name, $desc);

				$descS = str_ireplace('~in region~', 'in '.$custom_region_name, $descS);
				$descS = str_ireplace('~around region~', 'around '.$custom_region_name, $descS);
				$descS = str_ireplace('~region~', $custom_region_name, $descS);
				$descS = str_ireplace('~near region~', 'near '.$custom_region_name, $descS);
				$descS = str_ireplace('~of region~', 'of '.$custom_region_name, $descS);
				$descS = str_ireplace('~from region~', 'from '.$custom_region_name, $descS);

				$descC = str_ireplace('~in region~', 'in '.$custom_region_name, $descC);
				$descC = str_ireplace('~around region~', 'around '.$custom_region_name, $descC);
				$descC = str_ireplace('~region~', $custom_region_name, $descC);
				$descC = str_ireplace('~near region~', 'near '.$custom_region_name, $descC);
				$descC = str_ireplace('~of region~', 'of '.$custom_region_name, $descC);
				$descC = str_ireplace('~from region~', 'from '.$custom_region_name, $descC);

				$region_custom1 = str_ireplace('~in region~', 'in '.$custom_region_name, $region_custom1);
				$region_custom1 = str_ireplace('~around region~', 'around '.$custom_region_name, $region_custom1);
				$region_custom1 = str_ireplace('~region~', $custom_region_name, $region_custom1);
				$region_custom1 = str_ireplace('~near region~', 'near '.$custom_region_name, $region_custom1);
				$region_custom1 = str_ireplace('~of region~', 'of '.$custom_region_name, $region_custom1);
				$region_custom1 = str_ireplace('~from region~', 'from '.$custom_region_name, $region_custom1);

				$region_custom2 = str_ireplace('~in region~', 'in '.$custom_region_name, $region_custom2);
				$region_custom2 = str_ireplace('~around region~', 'around '.$custom_region_name, $region_custom2);
				$region_custom2 = str_ireplace('~region~', $custom_region_name, $region_custom2);
				$region_custom2 = str_ireplace('~near region~', 'near '.$custom_region_name, $region_custom2);
				$region_custom2 = str_ireplace('~of region~', 'of '.$custom_region_name, $region_custom2);
				$region_custom2 = str_ireplace('~from region~', 'from '.$custom_region_name, $region_custom2);
			}

			$meta_desc = strip_tags($desc);
			$meta_desc = substr($meta_desc,0,165);

			if ($thePage > 1) {
				$meta_desc .= ' - Page '.$thePage;
			}

			$baseURL = THEFULLURL.'SearchResult/'.$regState.'/'.$regCity.'/'.$catDK.'/';

			if ($thePage > 1) {
				$desc = '';
				$descC = '';
				$descS = '';
				$meta_desc = 'Page '.$thePage.' - '.$meta_desc;
			}

			$this->arguments['c'] = $c;
			$this->arguments['cdesc'] = $desc;
			$this->arguments['cdescs'] = $descS;
			$this->arguments['cdescc'] = $descC;
			$this->arguments['rcustom1'] = $region_custom1;
			$this->arguments['rcustom2'] = $region_custom2;

			if ($t_region_name != ' | ALL') {
				if ($thePage > 1) {
					$this->arguments['title_append'] = $c.' in '.$custom_region_name.' | '.$regState.' - Page '.$thePage;
				} else {
					$this->arguments['title_append'] = $c.' in '.$custom_region_name.' | '.$regState;
				}

			} else {
				if ($thePage > 1) {
					$this->arguments['title_append'] = $c.$t_region_name.' - Page '.$thePage.' | '.RFC_CO_NAME;
				} else {
					$this->arguments['title_append'] = $c.$t_region_name.' | '.RFC_CO_NAME;
				}
			}

			$this->arguments['meta_desc'] = $meta_desc;
			$this->arguments['meta_key'] = $c;
			$this->arguments['regionList'] = $regionList;
			$this->arguments['showStates'] = $showStates;
			$this->arguments['showCities'] = $showCities;
			$this->arguments['catDK'] = $catDK;

		} else {

			// check to see if we have custom content
			$topicDetails = $searchTopic->getTopicByName($searchTerm);
			
			$groupDetails = $group->getInfoAll($topicDetails['TopicGroup']);

			$user = Yunk::getModel('UserData');

			$authorDetails = $user->getInfoAll($topicDetails['UserID']);

			$authorTag = '<p>By ';

			if ($authorDetails) {
				$authorTag .= '<a href="'.$authorDetails['AuthorURL'].'" rel="author">'.$authorDetails['FirstName'].' '.$authorDetails['LastName'].'</a></p>';
			} else {
				$authorTag .= 'Anonymous</p>';
			}


			if (isset($topicDetails['TopicDesc'])) {
				$topicDesc = $topicDetails['TopicDesc'];
			} else {
				$topicDesc = '';
			}

			$this->arguments['authorDetails'] = $user::getInfoAll($topicDetails['UserID']);

			$topicDesc = str_ireplace('~author~', $authorTag, $topicDesc);

			$meta_desc = strip_tags($topicDesc);
			$meta_desc = substr($meta_desc,0,165);

			$baseURL = THEFULLURL.'SearchResult/q/'.str_ireplace(' ', '-', $searchTerm).'/';

			$this->arguments['TopicDesc'] = $topicDesc;

			$this->arguments['topicDetails'] = $topicDetails;

			$this->arguments['q'] = $searchTerm;

      // Topic Page Title & Meta Data
			if ($thePage > 1) {
				$this->arguments['title_append'] = $searchTerm.' - Page '.$thePage;
			} else {
				$this->arguments['title_append'] = $searchTerm.' | '.RFC_CO_NAME;
			}
			$this->arguments['meta_desc'] = $meta_desc;
			$this->arguments['meta_key'] = $searchTerm.', '.PAGE_TOPIC_KEYWORDS;

			$tempList = $searchListing->doSearch($searchTerm);

			// get topic listings
			$topicListing = Yunk::getModel('TopicListingData');
			$temp2List = $topicListing->getListByTopic($topicDetails['SearchTopicID'],9999,0);

			$listCount = 0;

			$countEnd = $thePage * 20;
			$countStart = $countEnd - 20;

			foreach ($temp2List as $myResult) {

				if ($listCount >= $countStart && $listCount < $countEnd) {
					$resultList[] = $myResult;
				} elseif ($listCount >= $countEnd) {
					$hasNextPage = true;
					break;
				}

				$listCount++;

			}

			foreach ($tempList as $myResult) {

				if ($listCount >= $countStart && $listCount < $countEnd) {
					$resultList[] = $myResult;
				} elseif ($listCount >= $countEnd) {
					$hasNextPage = true;
					break;
				}

				$listCount++;

			}

			//var_dump($resultList);

		}

		$tmpDate = explode(' ', $topicDetails['PostDate']);
		$noSlashURL = substr(THEFULLURL, 0, strlen(THEFULLURL)-1);
		//list($imgwidth, $imgheight, $imgtype, $imgattr) = getimagesize($noSlashURL.$topicDetails['FeedImage']);
		$imgwidth = '850';
		$imgheight = '475';

		$company = Yunk::getModel('CompanyData');
		$companyDetails = $company->getInfoAll(1);
		$twitterHandle = str_ireplace('https://twitter.com/', '@', $companyDetails['TwitterURL']);


		// Schema Structured Data Markup script ** HAS BEEN MOVED TO TEMPLATE **
		$this->arguments['ScriptSchemaTopic'] = '';

		// OG/Facebook Structured Data Markup ** HAS BEEN MOVED TO TEMPLATE **
		$this->arguments['ScriptOGTopic'] = '';

		// Twitter Card Structured Data Markup ** HAS BEEN MOVED TO TEMPLATE **
		$this->arguments['ScriptTWCardTopic'] = '';


		$this->arguments['groupDetails'] = $groupDetails;
		$this->arguments['resultList'] = $resultList;
		$this->arguments['thePage'] = $thePage;
		$this->arguments['prevPage'] = $prevPage;
		$this->arguments['hasNextPage'] = $hasNextPage;
		$this->arguments['nextPage'] = $thePage + 1;
		$this->arguments['baseURL'] = $baseURL;

    $this->arguments['SubtopicPage'] = SUBTOPIC_PAGE;

		// set template
		$this->template = 'core/front/bodysearchresults.tpl';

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
