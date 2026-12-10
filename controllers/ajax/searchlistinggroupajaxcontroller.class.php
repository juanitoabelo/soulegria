<?php	 	

class SearchListingGroupAjaxController extends YunkAjaxController 
{

	protected $searchListing;
	protected $searchListingGroup;

	public function __construct() {
	
		// get model
		$this->searchListing = Yunk::getModel('SearchListingData');
		$this->searchListingGroup = Yunk::getModel('SearchListingGroupData');
		
	}
	
	public function viewadd() {
		
		$this->arguments['searchListingID'] = Yunk::getPostVar('SearchListingID');
		
		// set the template
		$this->template = "/core/back/viewsearchaddgroup.tpl";
		
		// display the template
		Yunk::displayView($this->template,$this->arguments);
		
	}
	
	public function add() {
		
		$groupID = $this->searchListingGroup->add(Yunk::getPostVar('SearchListingID'),Yunk::getRequestVar('GroupName'),Yunk::getRequestVar('Address'),Yunk::getRequestVar('City'),Yunk::getRequestVar('State'),Yunk::getRequestVar('Zip'),Yunk::getRequestVar('GroupDate'),Yunk::getRequestVar('GroupTime'),Yunk::getRequestVar('Attendees'),Yunk::getRequestVar('Summary'));
		
		$this->search();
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
		$this->searchListingGroup->setInfoArray($updateArray,Yunk::getPostVar('GroupID'));
		
		$this->search();
		
	}
		
	public function search() {
	
		// get category list 
		$searchListing = Yunk::getModel('SearchListingData');
		$searchGroup = Yunk::getModel('SearchListingGroupData');
		
		$listingDetails = $this->searchListing->getInfoAll(Yunk::getPostVar('SearchListingID'));
		$groupList = $this->searchListingGroup->getGroupsByListing(Yunk::getPostVar('SearchListingID'));
		
		$this->arguments['listingDetails'] = $listingDetails;
		$this->arguments['groupList'] = $groupList;
	
		// set template
		$this->template = '/core/back/viewsearchgroups.tpl';
		
		// display the template
		Yunk::displayView($this->template,$this->arguments);
		
	}
	
	public function delete() {
		
		$this->searchListingGroup->deleteGroup(Yunk::getPostVar('GroupID'));
		
		$this->search();
		
	}
	
}

?>