<?php	 	

class SearchListingAjaxController extends YunkAjaxController 
{

	protected $searchListing;
	protected $searchListingParent;
	protected $searchCategory;
	protected $company;
	protected $region;
	protected $searchListingRegion;
	protected $topic;
	protected $topicGroup;
	protected $user;
	protected $feedListing;
	protected $topicListing;
	protected $feed;

	public function __construct() {
	
		// get model
		$this->searchListing = Yunk::getModel('SearchListingData');
		$this->searchCategory = Yunk::getModel('SearchCategoryData');
		$this->company = Yunk::getModel('CompanyData');
		$this->searchListingParent = Yunk::getModel('SearchListingParentData');
		$this->region = Yunk::getModel('RegionData');
		$this->searchListingRegion = Yunk::getModel('SearchListingRegionData');
		$this->topic = Yunk::getModel('SearchTopicData');
		$this->topicGroup = Yunk::getModel('SearchTopicGroupData');
		$this->user = Yunk::getModel('UserData');
		$this->feedListing = Yunk::getModel('FeedListingData');
		$this->topicListing = Yunk::getModel('TopicListingData');
		$this->feed = Yunk::getModel('FeedData');
		
	}
	
	public function viewadd() {
		
		$companyList = $this->company->getCompanyList();
		
		// get list of category groups
		$catGroups = $this->searchCategory->getCategoryGroupList();
		
		// first build parent list
		$parentList = array();
		
		// to start out we are only going to be allowing 1, 2 and 3 as parents of categories .. this will change someday
		$catList = $this->searchCategory->getCategoriesByParent(1,'');
		foreach ($catList as $myCat) {
			$parent1List[] = $myCat;
		}
		$catList = $this->searchCategory->getCategoriesByParent(2,'');
		foreach ($catList as $myCat) {
			$parent2List[] = $myCat;
		}
		$catList = $this->searchCategory->getCategoriesByParent(3,'');
		foreach ($catList as $myCat) {
			$parent3List[] = $myCat;
		}
		
		$regionList = array();
		
		$regionList = $this->region->getRegionList();
		
		$this->arguments['companyList'] = $companyList;
		
		$this->arguments['catGroups'] = $catGroups;
		
		$this->arguments['parent1List'] = $parent1List;
		$this->arguments['parent2List'] = $parent2List;
		$this->arguments['parent3List'] = $parent3List;
		
		$this->arguments['regionList'] = $regionList;
		
		// set the template
		$this->template = "/core/back/viewsearchaddlisting.tpl";
		
		// display the template
		Yunk::displayView($this->template,$this->arguments);
		
	}
	
	public function viewaddlanding() {
		
		$companyList = $this->company->getCompanyList();
		
		// get list of category groups
		$catGroups = $this->searchCategory->getCategoryGroupList();
		
		// first build parent list
		$parentList = array();
		
		// to start out we are only going to be allowing 1, 2 and 3 as parents of categories .. this will change someday
		$catList = $this->searchCategory->getCategoriesByParent(1,'');
		foreach ($catList as $myCat) {
			$parent1List[] = $myCat;
		}
		$catList = $this->searchCategory->getCategoriesByParent(2,'');
		foreach ($catList as $myCat) {
			$parent2List[] = $myCat;
		}
		$catList = $this->searchCategory->getCategoriesByParent(3,'');
		foreach ($catList as $myCat) {
			$parent3List[] = $myCat;
		}
		
		$regionList = array();
		
		$regionList = $this->region->getRegionList();
		
		$this->arguments['companyList'] = $companyList;
		
		$this->arguments['catGroups'] = $catGroups;
		
		$this->arguments['parent1List'] = $parent1List;
		$this->arguments['parent2List'] = $parent2List;
		$this->arguments['parent3List'] = $parent3List;
		
		$this->arguments['regionList'] = $regionList;
		
		// set the template
		$this->template = "/core/back/viewsearchaddlandinglisting.tpl";
		
		// display the template
		Yunk::displayView($this->template,$this->arguments);
		
	}
	
	public function viewaddtopic() {
		
		// get list of topic groups
		$groupList = $this->topicGroup->searchGroup('');
		
		$this->arguments['groupList'] = $groupList;
		
		// set the template
		$this->template = "/core/back/viewsearchaddtopic.tpl";
		
		// display the template
		Yunk::displayView($this->template,$this->arguments);
	}
	
	public function viewaddtopicgroup() {
		// set the template
		$this->template = "/core/back/viewsearchaddtopicgroup.tpl";
		
		// display the template
		Yunk::displayView($this->template,$this->arguments);
	}
	
	public function addtopic() {
		$topicID = $this->topic->addTopic(Yunk::getRequestVar('TopicName'),Yunk::getRequestVar('TopicDesc'));
		
		$updateArray = array();
		$updateArray['TopicGroup'] = $_REQUEST['TopicGroup'];	
		$updateArray['UserID'] = $_SESSION['User']['UserID'];
		$this->topic->setInfoArray($updateArray,$topicID);
		
		$_REQUEST['SearchTopicID'] = $topicID;
		
		$this->viewtopic();
	}
	
	public function addtopicgroup() {
		$topicID = $this->topicGroup->add(Yunk::getRequestVar('GroupName'),Yunk::getRequestVar('GroupDesc'));
		
		$updateArray = array();
		$updateArray['UserID'] = $_SESSION['User']['UserID'];
		$this->topicGroup->setInfoArray($updateArray,$topicID);
		
		$_REQUEST['TopicGroupID'] = $topicID;
		
		$this->viewtopicgroup();
	}
	
	public function edittopic() {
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
		$this->topic->setInfoArray($updateArray,Yunk::getPostVar('SearchTopicID'));
		
		$this->viewtopic();
	}
	
	public function edittopicgroup() {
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
		$this->topicGroup->setInfoArray($updateArray,Yunk::getPostVar('TopicGroupID'));
		
		$this->viewtopicgroup();
	}
	
	public function viewtopic() {
		$topicDetails = $this->topic->getInfoAll(Yunk::getRequestVar('SearchTopicID'));
		
		if ($_SESSION['User']['Permissions']['allcompanies'] == 1) {
			$userList = $this->user->searchUserList('',0);
		} else {
			$userList = $this->user->searchUserByCompany($_SESSION['User']['CompanyID']);
		}
		
		
		
		$articleID = 0;
		$listingID = 0;
		$testimonialID = 0;
		$topicID = 0;
		
		$topicID = Yunk::getRequestVar('SearchTopicID');
		
		$feedListingList = $this->feedListing->getListByItem($articleID,$listingID,$testimonialID,$topicID);
		$feedList = $this->feed->getFeedList('Active');
		
		// get list of topic groups
		$groupList = $this->topicGroup->searchGroup('');
		
		$this->arguments['groupList'] = $groupList;

		// assign search results to template variables
		$this->arguments['feedListingList'] = $feedListingList;
		$this->arguments['listingType'] = 'TOPIC';
		$this->arguments['articleID'] = $articleID;
		$this->arguments['topicID'] = $topicID;
		$this->arguments['testimonialID'] = $testimonialID;
		$this->arguments['listingID'] = $listingID;
		$this->arguments['feedList'] = $feedList;
		
		
		
		$this->arguments['topicDetails'] = $topicDetails;
		$this->arguments['coUserList'] = $userList;
		
		// set the template
		$this->template = "/core/back/viewsearchtopic.tpl";
		
		// display the template
		Yunk::displayView($this->template,$this->arguments);
	}
	
	public function viewtopicgroup() {
		$groupDetails = $this->topicGroup->getInfoAll(Yunk::getRequestVar('TopicGroupID'));
		
		if ($_SESSION['User']['Permissions']['allcompanies'] == 1) {
			$userList = $this->user->searchUserList('',0);
		} else {
			$userList = $this->user->searchUserByCompany($_SESSION['User']['CompanyID']);
		}

		$articleID = 0;
		$listingID = 0;
		$testimonialID = 0;
		$topicID = 0;
		
		$groupID = Yunk::getRequestVar('TopicGroupID');
		
		// get category list
		$catList = $this->searchCategory->getCategoriesByParent(1);

		// assign search results to template variables
		$this->arguments['groupID'] = $groupID;
		
		$this->arguments['groupDetails'] = $groupDetails;
		$this->arguments['coUserList'] = $userList;
		
		$this->arguments['catList'] = $catList;
		
		// set the template
		$this->template = "/core/back/viewsearchtopicgroup.tpl";
		
		// display the template
		Yunk::displayView($this->template,$this->arguments);
	}
	
	public function searchtopic() {
		// do the search
		$topicList = $this->topic->searchTopic(Yunk::getRequestVar('search'));
		$userList = $this->user->searchUserList('',0);
		
		// assign search results to template variables
		$this->arguments['topicList'] = $topicList;
		$this->arguments['userList'] = $userList;

		// set the template
		$this->template = "/core/back/viewsearchtopiclist.tpl";
		
		// display the template
		Yunk::displayView($this->template,$this->arguments);
	}
	
	public function searchtopicgroup() {
		// do the search
		$groupList = $this->topicGroup->searchGroup(Yunk::getRequestVar('search'));
		$userList = $this->user->searchUserList('',0);
		
		// assign search results to template variables
		$this->arguments['groupList'] = $groupList;
		$this->arguments['userList'] = $userList;

		// set the template
		$this->template = "/core/back/viewsearchtopicgrouplist.tpl";
		
		// display the template
		Yunk::displayView($this->template,$this->arguments);
	}

	public function add() {
	
		// first build parent list
		$parentList = array();
		
		// to start out we are only going to be allowing 1, 2 and 3 as parents of categories .. this will change someday
		$catList = $this->searchCategory->getCategoriesByParent(1,'');
		foreach ($catList as $myCat) {
			if (Yunk::getPostVar('selParent'.$myCat['SearchCategoryID']) != NOTSET) {
				$parentList[] = $myCat['SearchCategoryID'];
			}
		}
		$catList = $this->searchCategory->getCategoriesByParent(2,'');
		foreach ($catList as $myCat) {
			if (Yunk::getPostVar('selParent'.$myCat['SearchCategoryID']) != NOTSET) {
				$parentList[] = $myCat['SearchCategoryID'];
			}
		}
		$catList = $this->searchCategory->getCategoriesByParent(3,'');
		foreach ($catList as $myCat) {
			if (Yunk::getPostVar('selParent'.$myCat['SearchCategoryID']) != NOTSET) {
				$parentList[] = $myCat['SearchCategoryID'];
			}
		}
		if (Yunk::getPostVar('selParent1') != NOTSET) {
			$parentList[] = '1';
		}

		
		if (Yunk::getPostVar('IgnoreContent') == NOTSET) {
			$ignoreContent = 0;
		} else {
			$ignoreContent = 1;
		}
		
		if (Yunk::getPostVar('IsPremium') == NOTSET) {
			$isPremium = 0;
		} else {
			$isPremium = 1;
		}
		
		if (Yunk::getPostVar('ListingContent') == NOTSET) {
			if (Yunk::getPostVar('IgnoreContent') == NOTSET) {
				$listingContent = file_get_contents(Yunk::getPostVar('ListingURL'));
			} else {
				$listingContent = '';
			}
		} else {
			$listingContent = Yunk::getPostVar('ListingContent');
		}
		
		$regionList = array();
		$mRegionList = $this->region->getRegionList();
		foreach ($mRegionList as $myRegion) {
			if (Yunk::getPostVar('selRegion'.$myRegion['RegionID']) != NOTSET) {
				$regionList[] = $myRegion['RegionID'];
			}
		}
			
		if (Yunk::getPostVar('IsLandingPage') != NOTSET) {
			$listingID = $this->searchListing->addListing(Yunk::getPostVar('ListingTitle'),$listingContent,Yunk::getPostVar('ListingKeywords'),Yunk::getPostVar('ListingURL'),Yunk::getPostVar('CompanyID'),Yunk::getPostVar('LandingPageID'),Yunk::getPostVar('ListingDesc'),$parentList,1,Yunk::getPostVar('CompanyAddress'),Yunk::getPostVar('CompanyCity'),Yunk::getPostVar('CompanyState'),Yunk::getPostVar('CompanyZip'),Yunk::getPostVar('CompanyURL'));
			
			
			
			foreach ($regionList as $myRegion) {
				$this->searchListingRegion->addRegion($listingID,$myRegion);
			}
			
			$this->searchListing->setInfoArray(array('IsPremium' => $isPremium,'IgnoreContent' => $ignoreContent,'Staff' => Yunk::getPostVar('Staff'),'ClientFocus' => Yunk::getPostVar('ClientFocus'),'CompanyPhone' => Yunk::getPostVar('ContactPhone'),'SubTitle' => Yunk::getPostVar('SubTitle')),$listingID);
			
			// send lead
			$nameSplit = explode(' ',Yunk::getPostVar('ContactName'),2);
			
			
			$lead = Yunk::getModel('LeadData');
			$leadField = Yunk::getModel('LeadFieldData');
			$campaignField = Yunk::getModel('CampaignFieldData');

			// add the lead
			$leadID = $lead->addLead($nameSplit[0],$nameSplit[1],Yunk::getPostVar('ContactEmail'),3);

			// now build an array with fields to update
			$lFields = array();
			$lFields['WorkPhone'] = (Yunk::getPostVar('ContactPhone') != NOTSET) ? Yunk::getPostVar('ContactPhone') : '';
			$lFields['ShippingAddress1'] = (Yunk::getPostVar('CompanyAddress') != NOTSET) ? Yunk::getPostVar('CompanyAddress') : '';
			$lFields['ShippingCity'] = (Yunk::getPostVar('CompanyCity') != NOTSET) ? Yunk::getPostVar('CompanyCity') : '';
			$lFields['ShippingState'] = (Yunk::getPostVar('CompanyState') != NOTSET) ? Yunk::getPostVar('CompanyState') : '';
			$lFields['ShippingZip'] = (Yunk::getPostVar('CompanyZip') != NOTSET) ? Yunk::getPostVar('CompanyZip') : '';
			$lFields['ShippingCountry'] = (Yunk::getPostVar('CompanyCountry') != NOTSET) ? Yunk::getPostVar('CompanyCountry') : '';
			$lFields['ReferCompanyID'] = '0';
			
			$lFields['PublisherID'] = 0;
			$lFields['SubID'] = '';
			$lFields['ClickID'] = 0;
			$lFields['LandingPageID'] = 0;
			$lFields['CampaignID'] = 2;
			
			$lFields['CompanyID'] = 1;
			
			$lead->setInfoArray($lFields,$leadID);
			
			
			// now we update any campaign fields
			$fieldList = $campaignField->getCampaignFieldList(2);
			foreach ($fieldList as $myField) {
				// did they send over this field?
				switch ($myField['FieldName']) {
					case 'page_id':
						$leadField->addLeadField($leadID,$myField['CampaignFieldID'],$listingID);
					break;
					case 'page_url':
						$leadField->addLeadField($leadID,$myField['CampaignFieldID'],THEFULLURL.'LandingPage/&lid='.$listingID);
					break;
					case 'company_name':
						$leadField->addLeadField($leadID,$myField['CampaignFieldID'],Yunk::getPostVar('ListingTitle'));
					break;
				}
			}
			
			$_POST['SearchListingID'] = $listingID;
			
			$this->view();
		} else {
			$listingID = $this->searchListing->addListing(Yunk::getPostVar('ListingTitle'),$listingContent,Yunk::getPostVar('ListingKeywords'),Yunk::getPostVar('ListingURL'),Yunk::getPostVar('CompanyID'),Yunk::getPostVar('LandingPageID'),Yunk::getPostVar('ListingDesc'),$parentList);
			
			foreach ($regionList as $myRegion) {
				$this->searchListingRegion->addRegion($listingID,$myRegion);
			}
			
			$this->searchListing->setInfoArray(array('IsPremium' => $isPremium,'IgnoreContent' => $ignoreContent),$listingID);
			
			$_POST['SearchListingID'] = $listingID;
			
			
			$this->view();
		}	

		
	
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
		
		if (Yunk::getPostVar('IgnoreContent') == NOTSET) {
			$updateArray['IgnoreContent'] = 0;
		} else {
			$updateArray['IgnoreContent'] = 1;
		}
		
		if (Yunk::getPostVar('IsPremium') == NOTSET) {
			$updateArray['IsPremium'] = 0;
		} else {
			$updateArray['IsPremium'] = 1;
		}
	
		// send array to object
		$this->searchListing->setInfoArray($updateArray,Yunk::getPostVar('SearchListingID'));
		
		$this->searchListingParent->clearParents(Yunk::getPostVar('SearchListingID'));
		$this->searchListingRegion->clearRegions(Yunk::getPostVar('SearchListingID'));
		
		// now add selected categories
		// first build parent list
		$parentList = array();
		
		// to start out we are only going to be allowing 1, 2 and 3 as parents of categories .. this will change someday
		$catList = $this->searchCategory->getCategoriesByParent(1,'');
		foreach ($catList as $myCat) {
			if (Yunk::getPostVar('selParent'.$myCat['SearchCategoryID']) != NOTSET) {
				$parentList[] = $myCat['SearchCategoryID'];
			}
		}
		$catList = $this->searchCategory->getCategoriesByParent(2,'');
		foreach ($catList as $myCat) {
			if (Yunk::getPostVar('selParent'.$myCat['SearchCategoryID']) != NOTSET) {
				$parentList[] = $myCat['SearchCategoryID'];
			}
		}
		$catList = $this->searchCategory->getCategoriesByParent(3,'');
		foreach ($catList as $myCat) {
			if (Yunk::getPostVar('selParent'.$myCat['SearchCategoryID']) != NOTSET) {
				$parentList[] = $myCat['SearchCategoryID'];
			}
		}
		if (Yunk::getPostVar('selParent1') != NOTSET) {
			$parentList[] = '1';
		}
		//if (Yunk::getPostVar('selParent2') != NOTSET) {
		//	$parentList[] = '2';
		//}
		//if (Yunk::getPostVar('selParent3') != NOTSET) {
		//	$parentList[] = '3';
		//}
		
		$searchListingParent = Yunk::getModel('SearchListingParentData');
		
		foreach ($parentList as $myParent) {
			$searchListingParent->addParent(Yunk::getPostVar('SearchListingID'),$myParent);
		}
		
		$regionList = array();
		$mRegionList = $this->region->getRegionList();
		foreach ($mRegionList as $myRegion) {
			if (Yunk::getPostVar('selRegion'.$myRegion['RegionID']) != NOTSET) {
				$regionList[] = $myRegion['RegionID'];
			}
		}
		
		foreach ($regionList as $myRegion) {
			$this->searchListingRegion->addRegion(Yunk::getPostVar('SearchListingID'),$myRegion);
		}
		
		$this->view();
		
	}
	
	public function editprofile() {
		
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
		
		if (Yunk::getPostVar('EditUseCompanyName') != NOTSET) {
			if (Yunk::getPostVar('EditUseCompanyName')) {
				if ($thePost['EditCompanyName'] != '') {
					$updateArray['ListingTitle'] = $thePost['EditCompanyName'];
				}
			} else {
				$newTitle = $thePost['EditNameTitle'].' '.$thePost['EditFirstName'].' '.$thePost['EditMiddleName'];
				$newTitle = trim($newTitle);
				$newTitle = $newTitle.' '.$thePost['EditLastName'].' '.$thePost['EditCredentials'];
				$newTitle = trim($newTitle);
				if ($newTitle != '') {
					$updateArray['ListingTitle'] = $newTitle;
				}
			}
		}
		
		$updateArray['IsPremium'] = 1;
	
		// send array to object
		$this->searchListing->setInfoArray($updateArray,Yunk::getPostVar('SearchListingID'));
		
		if (Yunk::getPostVar('EditAcceptInsurance') != NOTSET) {
			$searchListingInsurance = Yunk::getModel('SearchListingInsuranceData');
			
			$searchListingInsurance->clear(Yunk::getPostVar('SearchListingID'));
			
			if ($thePost != NOTSET) {
				foreach ($thePost as $myKey => $myValue) {
					if (substr($myKey,0,6) == 'selIns') {
						$myKey = str_ireplace('_', ' ', $myKey);
						$searchListingInsurance->add(Yunk::getPostVar('SearchListingID'),substr($myKey,6));
					}
				}
			}
		}
		
	}
	
	public function editcat() {
		
		$thePost = Yunk::getPost();
	
		// build update array based on post variables passed
		$updateArray = array();
		
		$this->searchListingParent->clearParents(Yunk::getPostVar('SearchListingID'));
		
		// now add selected categories
		// first build parent list
		$parentList = array();
		
		// to start out we are only going to be allowing 1, 2 and 3 as parents of categories .. this will change someday
		$catList = $this->searchCategory->getCategoriesByParent(1,'');
		foreach ($catList as $myCat) {
			if (Yunk::getPostVar('selParent'.$myCat['SearchCategoryID']) != NOTSET) {
				$parentList[] = $myCat['SearchCategoryID'];
			}
		}
		$catList = $this->searchCategory->getCategoriesByParent(2,'');
		foreach ($catList as $myCat) {
			if (Yunk::getPostVar('selParent'.$myCat['SearchCategoryID']) != NOTSET) {
				$parentList[] = $myCat['SearchCategoryID'];
			}
		}
		$catList = $this->searchCategory->getCategoriesByParent(3,'');
		foreach ($catList as $myCat) {
			if (Yunk::getPostVar('selParent'.$myCat['SearchCategoryID']) != NOTSET) {
				$parentList[] = $myCat['SearchCategoryID'];
			}
		}
		if (Yunk::getPostVar('selParent1') != NOTSET) {
			$parentList[] = '1';
		}
		if (Yunk::getPostVar('selParent2') != NOTSET) {
			$parentList[] = '2';
		}
		if (Yunk::getPostVar('selParent3') != NOTSET) {
			$parentList[] = '3';
		}
		
		$searchListingParent = Yunk::getModel('SearchListingParentData');
		
		foreach ($parentList as $myParent) {
			$searchListingParent->addParent(Yunk::getPostVar('SearchListingID'),$myParent);
		}
		
	}
	
	public function editregion() {
		
		$thePost = Yunk::getPost();
	
		
		$this->searchListingRegion->clearRegions(Yunk::getPostVar('SearchListingID'));
		
		$regionList = array();
		$mRegionList = $this->region->getRegionList();
		foreach ($mRegionList as $myRegion) {
			if (Yunk::getPostVar('selRegion'.$myRegion['RegionID']) != NOTSET) {
				$regionList[] = $myRegion['RegionID'];
			}
		}
		
		foreach ($regionList as $myRegion) {
			$this->searchListingRegion->addRegion(Yunk::getPostVar('SearchListingID'),$myRegion);
		}
		
	}
		
	public function searchbyparent() {
		
		// do the search
		$listingList = $this->searchListing->getListingsByParent(Yunk::getPostVar('ParentID'));

		// assign search results to template variables
		$this->arguments['listingList'] = $listingList;

		// set the template
		$this->template = "/core/back/viewlistinglistbyparent.tpl";
		
		// display the template
		Yunk::displayView($this->template,$this->arguments);
		
	}
	
	public function searchbyparentadmin() {
		
		// do the search
		$listingList = $this->searchListing->getListingsByParent(Yunk::getPostVar('ParentID'));

		// assign search results to template variables
		$this->arguments['listingList'] = $listingList;

		// set the template
		$this->template = "/core/back/viewlistinglistbyparentadmin.tpl";
		
		// display the template
		Yunk::displayView($this->template,$this->arguments);
		
	}
	
	public function searchlandingadmin() {
		// do the search
		$listingList = $this->searchListing->searchListingsLanding(Yunk::getRequestVar('search'));
		
		// assign search results to template variables
		$this->arguments['listingList'] = $listingList;

		// set the template
		$this->template = "/core/back/viewlistinglistbyparentadmin.tpl";
		
		// display the template
		Yunk::displayView($this->template,$this->arguments);
	}
	
	public function searchnolandingadmin() {
		// do the search
		$listingList = $this->searchListing->searchListingsNoLanding(Yunk::getRequestVar('search'));
		
		// assign search results to template variables
		$this->arguments['listingList'] = $listingList;

		// set the template
		$this->template = "/core/back/viewlistinglistbyparentadmin.tpl";
		
		// display the template
		Yunk::displayView($this->template,$this->arguments);
	}
	
	public function searchadmin() {
		
		// do the search
		$listingList = $this->searchListing->searchListings();

		// assign search results to template variables
		$this->arguments['listingList'] = $listingList;

		// set the template
		$this->template = "/core/back/viewsearchlistinglistadmin.tpl";
		
		// display the template
		Yunk::displayView($this->template,$this->arguments);
		
	}
	
	public function search() {
		
		// do the search
		$listingList = $this->searchListing->searchListings();

		// assign search results to template variables
		$this->arguments['listingList'] = $listingList;

		// set the template
		$this->template = "/core/back/viewsearchlistinglist.tpl";
		
		// display the template
		Yunk::displayView($this->template,$this->arguments);
		
	}
	
	public function signupcheck() {
		
		$listingList = $this->searchListing->searchListingsByNameNoPremium(Yunk::getRequestVar('co_name'));
		
		// assign search results to template variables
		$this->arguments['listingList'] = $listingList;
		$this->arguments['listingCount'] = count($listingList);

		// set the template
		$this->template = "/core/front/viewsignupchecklistinglist.tpl";
		
		// display the template
		Yunk::displayView($this->template,$this->arguments);
		
	}
	
	public function view() {
	
		$listingDetails = $this->searchListing->getInfoAll(Yunk::getPostVar('SearchListingID'));
		$userList = $this->user->searchAllActive();
		
		if ($listingDetails['IsLandingPage']) {
			
			$companyList = $this->company->getCompanyList();
		
			// get list of category groups
			$catGroups = $this->searchCategory->getCategoryGroupList();
			
			// get list of parent cats for this listing
			$listingParentList = $this->searchListingParent->getListingParentList(Yunk::getPostVar('SearchListingID'));
			
			// first build parent list
			$parentList = array();
			
			// to start out we are only going to be allowing 1, 2 and 3 as parents of categories .. this will change someday
			$catList = $this->searchCategory->getCategoriesByParent(1,'');
			$x = 0;
			foreach ($catList as $myCat) {
				$parent1List[$x] = $myCat;
				$parent1List[$x]['IsSelected'] = 0;
				foreach ($listingParentList as $myParent) {
					if ($myParent['ParentID'] == $myCat['SearchCategoryID']) {
						$parent1List[$x]['IsSelected'] = 1;
					}
				}
				$x++;
			}
			$catList = $this->searchCategory->getCategoriesByParent(2,'');
			$x = 0;
			foreach ($catList as $myCat) {
				$parent2List[$x] = $myCat;
				$parent2List[$x]['IsSelected'] = 0;
				foreach ($listingParentList as $myParent) {
					if ($myParent['ParentID'] == $myCat['SearchCategoryID']) {
						$parent2List[$x]['IsSelected'] = 1;
					}
				}
				$x++;
			}
			$catList = $this->searchCategory->getCategoriesByParent(3,'');
			$x = 0;
			foreach ($catList as $myCat) {
				$parent3List[$x] = $myCat;
				$parent3List[$x]['IsSelected'] = 0;
				foreach ($listingParentList as $myParent) {
					if ($myParent['ParentID'] == $myCat['SearchCategoryID']) {
						$parent3List[$x]['IsSelected'] = 1;
					}
				}
				$x++;
			}
			
			$listingRegionList = $this->searchListingRegion->getListingRegionList(Yunk::getPostVar('SearchListingID'));
			$regionList = array();
			$mRegionList = $this->region->getRegionList();
			$x = 0;
			foreach ($mRegionList as $myRegion) {
				$regionList[$x] = $myRegion;
				$regionList[$x]['IsSelected'] = 0;
				foreach ($listingRegionList as $selListing) {
					if ($myRegion['RegionID'] == $selListing['RegionID']) {
						$regionList[$x]['IsSelected'] = 1;
					}
				}
				$x++;
			}
			
			$articleID = 0;
			$listingID = Yunk::getPostVar('SearchListingID');
			$testimonialID = 0;
			$topicID = 0;
			
			$feedListingList = $this->feedListing->getListByItem($articleID,$listingID,$testimonialID,$topicID);
			$feedList = $this->feed->getFeedList('Active');
			
			$topicListingList = $this->topicListing->getListByItem($articleID,$listingID,$testimonialID,$topicID);
			$topicList = $this->topic->searchTopic('');
			$topicGroupList = $this->topicGroup->searchGroup('');
			
			$this->arguments['feedListingList'] = $feedListingList;
			$this->arguments['listingType'] = 'LISTING';
			$this->arguments['articleID'] = $articleID;
			$this->arguments['topicID'] = $topicID;
			$this->arguments['testimonialID'] = $testimonialID;
			$this->arguments['listingID'] = $listingID;
			$this->arguments['feedList'] = $feedList;
			
			$this->arguments['listingDetails'] = $listingDetails;
			$this->arguments['companyList'] = $companyList;
			$this->arguments['catGroups'] = $catGroups;
			$this->arguments['parent1List'] = $parent1List;
			$this->arguments['parent2List'] = $parent2List;
			$this->arguments['parent3List'] = $parent3List;
			$this->arguments['regionList'] = $regionList;
			$this->arguments['userList'] = $userList;
			
			$this->arguments['topicListingList'] = $topicListingList;
			$this->arguments['topicList'] = $topicList;
			$this->arguments['topicGroupList'] = $topicGroupList;
			
			// set the template
			$this->template = "/core/back/viewsearchlandinglisting.tpl";
			
			// display the template
			Yunk::displayView($this->template,$this->arguments);
			
		} else {
			
			$companyList = $this->company->getCompanyList();
			
			// get list of category groups
			$catGroups = $this->searchCategory->getCategoryGroupList();
			
			// get list of parent cats for this listing
			$listingParentList = $this->searchListingParent->getListingParentList(Yunk::getPostVar('SearchListingID'));
			
			// first build parent list
			$parentList = array();
			
			// to start out we are only going to be allowing 1, 2 and 3 as parents of categories .. this will change someday
			$catList = $this->searchCategory->getCategoriesByParent(1,'');
			$x = 0;
			foreach ($catList as $myCat) {
				$parent1List[$x] = $myCat;
				$parent1List[$x]['IsSelected'] = 0;
				foreach ($listingParentList as $myParent) {
					if ($myParent['ParentID'] == $myCat['SearchCategoryID']) {
						$parent1List[$x]['IsSelected'] = 1;
					}
				}
				$x++;
			}
			$catList = $this->searchCategory->getCategoriesByParent(2,'');
			$x = 0;
			foreach ($catList as $myCat) {
				$parent2List[$x] = $myCat;
				$parent2List[$x]['IsSelected'] = 0;
				foreach ($listingParentList as $myParent) {
					if ($myParent['ParentID'] == $myCat['SearchCategoryID']) {
						$parent2List[$x]['IsSelected'] = 1;
					}
				}
				$x++;
			}
			$catList = $this->searchCategory->getCategoriesByParent(3,'');
			$x = 0;
			foreach ($catList as $myCat) {
				$parent3List[$x] = $myCat;
				$parent3List[$x]['IsSelected'] = 0;
				foreach ($listingParentList as $myParent) {
					if ($myParent['ParentID'] == $myCat['SearchCategoryID']) {
						$parent3List[$x]['IsSelected'] = 1;
					}
				}
				$x++;
			}
			
			$listingRegionList = $this->searchListingRegion->getListingRegionList(Yunk::getPostVar('SearchListingID'));
			$regionList = array();
			$mRegionList = $this->region->getRegionList();
			$x = 0;
			foreach ($mRegionList as $myRegion) {
				$regionList[$x] = $myRegion;
				$regionList[$x]['IsSelected'] = 0;
				foreach ($listingRegionList as $selListing) {
					if ($myRegion['RegionID'] == $selListing['RegionID']) {
						$regionList[$x]['IsSelected'] = 1;
					}
				}
				$x++;
			}
			
			$articleID = 0;
			$listingID = Yunk::getPostVar('SearchListingID');
			$testimonialID = 0;
			$topicID = 0;
			
			$feedListingList = $this->feedListing->getListByItem($articleID,$listingID,$testimonialID,$topicID);
			$feedList = $this->feed->getFeedList('Active');
			
			$topicListingList = $this->topicListing->getListByItem($articleID,$listingID,$testimonialID,$topicID);
			$topicList = $this->topic->searchTopic('');
			$topicGroupList = $this->topicGroup->searchGroup('');
			
			$this->arguments['feedListingList'] = $feedListingList;
			$this->arguments['listingType'] = 'LISTING';
			$this->arguments['articleID'] = $articleID;
			$this->arguments['topicID'] = $topicID;
			$this->arguments['testimonialID'] = $testimonialID;
			$this->arguments['listingID'] = $listingID;
			$this->arguments['feedList'] = $feedList;
			
			$this->arguments['listingDetails'] = $listingDetails;
			$this->arguments['companyList'] = $companyList;
			$this->arguments['catGroups'] = $catGroups;
			$this->arguments['parent1List'] = $parent1List;
			$this->arguments['parent2List'] = $parent2List;
			$this->arguments['parent3List'] = $parent3List;
			$this->arguments['regionList'] = $regionList;
			
			$this->arguments['topicListingList'] = $topicListingList;
			$this->arguments['topicList'] = $topicList;
			$this->arguments['topicGroupList'] = $topicGroupList;
			
			// set the template
			$this->template = "/core/back/viewsearchlisting.tpl";
			
			// display the template
			Yunk::displayView($this->template,$this->arguments);
			
		}
		
	}
	
	public function getmeta() {
	
		// get the metatags from a url and load into an array
		$array = get_meta_tags(Yunk::getPostVar('url'));

		// get the keywords if available
		$keywords = (isset($array['keywords'])) ? $array['keywords'] : '';

		// get the description if available
		$description = (isset($array['description'])) ? $array['description'] : '';

		// get the title if available
		$title = (isset($array['title'])) ? $array['title'] : '';
		
		// return json encoded array
		echo json_encode($array);
	
	}
	
	public function delete() {
		
		$this->searchListing->deleteListing(Yunk::getRequestVar('SearchListingID'));
		
		echo 'Record Deleted';
		
	}
	
}

?>