<?php

class SearchCategoryAjaxController extends YunkAjaxController 
{

	protected $searchCategory;
	protected $searchCategoryRegionContent;
	protected $searchCategoryRegionFeed;
	protected $region;
	protected $feed;

	public function __construct() {
	
		// get model
		$this->searchCategory = Yunk::getModel('SearchCategoryData');
		$this->searchCategoryRegionContent = Yunk::getModel('SearchCategoryRegionContentData');
		$this->searchCategoryRegionFeed = Yunk::getModel('SearchCategoryRegionFeedData');
		$this->region = Yunk::getModel('RegionData');
		$this->feed = Yunk::getModel('FeedData');
		
	}

	public function add() {
	
		// first build parent list
		$parentList = array();
		
		// to start out we are only going to be allowing 1, 2 and 3 as parents of categories .. this will change someday
		//if (Yunk::getPostVar('SelParent1') != NOTSET) {
			$parentList[] = '1';
		//}
		//if (Yunk::getPostVar('SelParent2') != NOTSET) {
		//	$parentList[] = '2';
		//}
		//if (Yunk::getPostVar('SelParent3') != NOTSET) {
		//	$parentList[] = '3';
		//}
	
		$catID = $this->searchCategory->addCategory(Yunk::getPostVar('CatName'),Yunk::getPostVar('CatDesc'),Yunk::getPostVar('CatImage'),1,$parentList);
		
		$_REQUEST['CatID'] = $catID;
		
		$this->searchCategory->setInfo('StateDesc',Yunk::getPostVar('StateDesc'),$catID);
		$this->searchCategory->setInfo('CityDesc',Yunk::getPostVar('CityDesc'),$catID);
		$this->searchCategory->setInfo('StateInit',Yunk::getPostVar('StateInit'),$catID);
		$this->searchCategory->setInfo('CityInit',Yunk::getPostVar('CityInit'),$catID);
		$this->searchCategory->setInfo('SubCatInit',Yunk::getPostVar('SubCatInit'),$catID);
		
		$this->view();
	
	}
	
	public function addContent() {
	
		$catID = Yunk::getPostVar('SearchCategoryID');
		
		$_REQUEST['CatID'] = $catID;
		
		$this->searchCategoryRegionContent->addContent($catID,Yunk::getPostVar('RegionState'),Yunk::getPostVar('RegionStatePart'),Yunk::getPostVar('CustomText'));
		
		$this->view();
	
	}
	
	public function addFeed() {
	
		$catID = Yunk::getPostVar('SearchCategoryID');
		
		$_REQUEST['CatID'] = $catID;
		
		$this->searchCategoryRegionFeed->add($catID,Yunk::getPostVar('RegionState'),Yunk::getPostVar('RegionStatePart'),Yunk::getPostVar('FeedID'));
		
		$this->view();
	
	}
	
	
	public function delFeed() {
		
		$catID = Yunk::getPostVar('SearchCategoryID');
		
		$_REQUEST['CatID'] = $catID;
		
		$this->searchCategoryRegionFeed->deleteFeed(Yunk::getPostVar('CategoryRegionFeedID'));
		
		$this->view();

	}
	
	public function edit() {
		
		$thePost = Yunk::getPost();
	
		// build update array based on post variables passed
		$updateArray = array();
		
		if ($thePost != NOTSET) {
			foreach ($thePost as $myKey => $myValue) {
				if (substr($myKey,0,4) == 'Edit') {
					$updateArray[substr($myKey,4)] = $myValue;	
				}
			}
		}

		// send array to object
		$this->searchCategory->setInfoArray($updateArray,Yunk::getPostVar('SearchCategoryID'));
		
		$_REQUEST['CatID'] = Yunk::getPostVar('SearchCategoryID');
		
		$this->view();
		
	}
	
	public function viewEditContent() {
		$catDetails = $this->searchCategory->getInfoAll(Yunk::getRequestVar('CatID'));
		
		$contentList = $this->searchCategoryRegionContent->getContentByCategory(Yunk::getRequestVar('CatID'));
		
		$contentDetails = $this->searchCategoryRegionContent->getInfoAll(Yunk::getRequestVar('ContentID'));
		
		$catFeedList = $this->searchCategoryRegionFeed->getFeedByCategory(Yunk::getRequestVar('CatID'));
		$feedList = $this->feed->getFeedList('Active');
		
		$tstateList = $this->region->getBaseStateList();
		$stateList = array();
		
		foreach ($tstateList as $state) {
			$stateList[] = $state[0];
		}
		
		$this->arguments['stateList'] = $stateList;
		
		$this->arguments['catDetails'] = $catDetails;
		$this->arguments['contentList'] = $contentList;
		
		$this->arguments['catFeedList'] = $catFeedList;
		$this->arguments['feedList'] = $feedList;
		
		$this->arguments['contentDetails'] = $contentDetails;
		
		// set the template
		$this->template = "/core/back/viewcatcontentdetails.tpl";
		
		// display the template
		Yunk::displayView($this->template,$this->arguments);
	}
	
	public function editContent() {
		
		$thePost = Yunk::getPost();
	
		// build update array based on post variables passed
		$updateArray = array();
		
		if ($thePost != NOTSET) {
			foreach ($thePost as $myKey => $myValue) {
				if (substr($myKey,0,4) == 'Edit') {
					$updateArray[substr($myKey,4)] = $myValue;	
				}
			}
		}

		// send array to object
		$this->searchCategoryRegionContent->setInfoArray($updateArray,Yunk::getPostVar('ContentID'));
		
		$_REQUEST['CatID'] = Yunk::getPostVar('EditSearchCategoryID');
		
		$this->viewEditContent();
		
	}
	
	public function viewBulkAddContent() {
		$catDetails = $this->searchCategory->getInfoAll(Yunk::getRequestVar('CatID'));

		$tstateList = $this->region->getBaseStateList();
		$stateList = array();
		
		foreach ($tstateList as $state) {
			$stateList[] = $state[0];
		}
		
		$this->arguments['stateList'] = $stateList;
		
		$this->arguments['catDetails'] = $catDetails;
		
		// set the template
		$this->template = "/core/back/viewbulkaddcontent.tpl";
		
		// display the template
		Yunk::displayView($this->template,$this->arguments);
	}
	
	public function bulkAddContent() {
		
		$contentList = array();
		
		$contentList['Northern'] = Yunk::getRequestVar('ContentNorth');
		$contentList['Southern'] = Yunk::getRequestVar('ContentSouth');
		$contentList['Eastearn'] = Yunk::getRequestVar('ContentEast');
		$contentList['Western'] = Yunk::getRequestVar('ContentWest');
		$contentList['Central'] = Yunk::getRequestVar('ContentCentral');
		
		$catID = Yunk::getPostVar('SearchCategoryID');
		$_REQUEST['CatID'] = $catID;
		
		$tstateList = $this->region->getBaseStateList();
		$stateList = array();
		
		foreach ($tstateList as $state) {
			$stateList[] = $state[0];
		}
		
		foreach ($contentList as $key => $val) {
			
			// loop through each state
			foreach ($stateList as $state) {
				// if content does not exist for this region content, then add
				if (!$this->searchCategoryRegionContent->checkContentByCategoryAndStateAndPart($catID,$state,$key)) {
					$this->searchCategoryRegionContent->addContent($catID,$state,$key,$val);
				}
			}
			
		}
		
		$this->view();
		
	}
		
	public function search() {
	
		// override if they pass a group of letters
		switch (Yunk::getPostVar('Letter')) {
			case 'A-E':
				$catList = array_merge(	$this->searchCategory->getCategoriesByParent(Yunk::getPostVar('ParentID'),'A'),
										$this->searchCategory->getCategoriesByParent(Yunk::getPostVar('ParentID'),'B'),
										$this->searchCategory->getCategoriesByParent(Yunk::getPostVar('ParentID'),'C'),
										$this->searchCategory->getCategoriesByParent(Yunk::getPostVar('ParentID'),'D'),
										$this->searchCategory->getCategoriesByParent(Yunk::getPostVar('ParentID'),'E'));
			break;
			case 'F-J':
				$catList = array_merge(	$this->searchCategory->getCategoriesByParent(Yunk::getPostVar('ParentID'),'F'),
										$this->searchCategory->getCategoriesByParent(Yunk::getPostVar('ParentID'),'G'),
										$this->searchCategory->getCategoriesByParent(Yunk::getPostVar('ParentID'),'H'),
										$this->searchCategory->getCategoriesByParent(Yunk::getPostVar('ParentID'),'I'),
										$this->searchCategory->getCategoriesByParent(Yunk::getPostVar('ParentID'),'J'));
			break;
			case 'K-O':
				$catList = array_merge(	$this->searchCategory->getCategoriesByParent(Yunk::getPostVar('ParentID'),'K'),
										$this->searchCategory->getCategoriesByParent(Yunk::getPostVar('ParentID'),'L'),
										$this->searchCategory->getCategoriesByParent(Yunk::getPostVar('ParentID'),'M'),
										$this->searchCategory->getCategoriesByParent(Yunk::getPostVar('ParentID'),'N'),
										$this->searchCategory->getCategoriesByParent(Yunk::getPostVar('ParentID'),'O'));
			break;
			case 'P-T':
				$catList = array_merge(	$this->searchCategory->getCategoriesByParent(Yunk::getPostVar('ParentID'),'P'),
										$this->searchCategory->getCategoriesByParent(Yunk::getPostVar('ParentID'),'Q'),
										$this->searchCategory->getCategoriesByParent(Yunk::getPostVar('ParentID'),'R'),
										$this->searchCategory->getCategoriesByParent(Yunk::getPostVar('ParentID'),'S'),
										$this->searchCategory->getCategoriesByParent(Yunk::getPostVar('ParentID'),'T'));
			break;
			case 'U-Z':
				$catList = array_merge(	$this->searchCategory->getCategoriesByParent(Yunk::getPostVar('ParentID'),'U'),
										$this->searchCategory->getCategoriesByParent(Yunk::getPostVar('ParentID'),'V'),
										$this->searchCategory->getCategoriesByParent(Yunk::getPostVar('ParentID'),'W'),
										$this->searchCategory->getCategoriesByParent(Yunk::getPostVar('ParentID'),'X'),
										$this->searchCategory->getCategoriesByParent(Yunk::getPostVar('ParentID'),'Y'),
										$this->searchCategory->getCategoriesByParent(Yunk::getPostVar('ParentID'),'Z'));
			break;
			default:
				$catList = $this->searchCategory->getCategoriesByParent(Yunk::getPostVar('ParentID'),Yunk::getPostVar('Letter'));
			break;
		}
		
		if (Yunk::getRequestVar('State') != NOTSET) {
			$state = Yunk::getRequestVar('State');
		} else {
			$state = 'ALL';
		}
		
		if (Yunk::getRequestVar('City') != NOTSET) {
			$city = Yunk::getRequestVar('City');
		} else {
			$city = 'ALL';
		}

		// assign search results to template variables
		$this->arguments['catList'] = $catList;
		$this->arguments['state'] = $state;
		$this->arguments['city'] = $city;
		
		// set the template
		$this->template = "/core/back/viewsearchcatlist.tpl";
		
		// display the template
		Yunk::displayView($this->template,$this->arguments);
		
	}
	
	public function searchframe() {
	
		// override if they pass a group of letters
		
				
		$catList = $this->searchCategory->getCategoriesByParent(Yunk::getPostVar('ParentID'),'');
		$region = Yunk::getModel('RegionData');
		
	
		// Obtain a list of columns
		foreach ($catList as $key => $row) {
		    $categoryName[$key]  = $row['CategoryName'];
		    $domainKey[$key] = $row['DomainKey'];
		}
		
		// Sort the data with volume descending, edition ascending
		// Add $data as the last parameter, to sort by the common key
		array_multisort($categoryName, SORT_ASC, $domainKey, SORT_ASC, $catList);

		
		if (Yunk::getRequestVar('State') != NOTSET) {
			$state = Yunk::getRequestVar('State');
		} else {
			$state = 'ALL';
		}
		
		if (Yunk::getRequestVar('City') != NOTSET) {
			$city = Yunk::getRequestVar('City');
			if ($city != 'ALL') {
				$theRegion = $region->getRegionByStateAndCity($state,$city);
			} else {
				$theRegion = $region->getRegionByStateAndCity($state,'');
			}
			
		} else {
			$city = 'ALL';
			$theRegion = $region->getRegionByStateAndCity($state,'');
		}
		
		
		
		if ($theRegion) {
			$domainKey = $theRegion['DomainKey'];
		} else {
			$domainKey = '';
		}

		// assign search results to template variables
		$this->arguments['catList'] = $catList;
		$this->arguments['state'] = $state;
		$this->arguments['city'] = $city;
		$this->arguments['domainKey'] = $domainKey;
		
		// set the template
		$this->template = "/core/back/viewsearchcatlistframe.tpl";
		
		// display the template
		Yunk::displayView($this->template,$this->arguments);
		
	}
	
	public function searchadmin() {
		
		// do the search
		if (Yunk::getRequestVar('MostRecent') == 'y') {
			$catList = $this->searchCategory->getCategoriesByParentRecent(Yunk::getPostVar('ParentID'),Yunk::getPostVar('Letter'));
		} else {
			$catList = $this->searchCategory->getCategoriesByParent(Yunk::getPostVar('ParentID'),Yunk::getPostVar('Letter'));
		}

		// assign search results to template variables
		$this->arguments['catList'] = $catList;

		// set the template
		$this->template = "/core/back/viewsearchcatlistadmin.tpl";
		
		// display the template
		Yunk::displayView($this->template,$this->arguments);
		
	}
	
	public function viewsearch() {
		
		// set the template
		$this->template = "/core/back/viewsearchcat.tpl";
			
		// display the template
		Yunk::displayView($this->template,$this->arguments);
		
	}
	
	public function viewadd() {
		
		// set the template
		$this->template = "/core/back/viewcatadd.tpl";
		
		// display the template
		Yunk::displayView($this->template,$this->arguments);
		
	}
	
	public function view() {
		$catDetails = $this->searchCategory->getInfoAll(Yunk::getRequestVar('CatID'));
		
		$contentList = $this->searchCategoryRegionContent->getContentByCategory(Yunk::getRequestVar('CatID'));
		
		$catFeedList = $this->searchCategoryRegionFeed->getFeedByCategory(Yunk::getRequestVar('CatID'));
		$feedList = $this->feed->getFeedList('Active');
		
		$tstateList = $this->region->getBaseStateList();
		$stateList = array();
		
		foreach ($tstateList as $state) {
			$stateList[] = $state[0];
		}
		
		$this->arguments['stateList'] = $stateList;
		
		$this->arguments['catDetails'] = $catDetails;
		$this->arguments['contentList'] = $contentList;
		
		$this->arguments['catFeedList'] = $catFeedList;
		$this->arguments['feedList'] = $feedList;
		
		// set the template
		$this->template = "/core/back/viewcatdetails.tpl";
		
		// display the template
		Yunk::displayView($this->template,$this->arguments);
		 
	}
	
}

?>