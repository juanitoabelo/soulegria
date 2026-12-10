<?php	 	

class SearchListingStaffAjaxController extends YunkAjaxController 
{

	protected $searchListing;
	protected $searchListingStaff;

	public function __construct() {
	
		// get model
		$this->searchListing = Yunk::getModel('SearchListingData');
		$this->searchListingStaff = Yunk::getModel('SearchListingStaffData');
		
	}
	
	public function viewadd() {
		
		$this->arguments['searchListingID'] = Yunk::getPostVar('SearchListingID');
		
		// set the template
		$this->template = "/core/back/viewsearchaddstaff.tpl";
		
		// display the template
		Yunk::displayView($this->template,$this->arguments);
		
	}
	
	public function add() {
		
		$staffID = $this->searchListingStaff->add(Yunk::getPostVar('SearchListingID'),Yunk::getRequestVar('StaffName'),Yunk::getRequestVar('StaffTitle'),Yunk::getRequestVar('StaffBio'));
		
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
		$this->searchListingStaff->setInfoArray($updateArray,Yunk::getPostVar('StaffID'));
		
		$this->search();
		
	}
		
	public function search() {
	
		// get category list 
		$searchListing = Yunk::getModel('SearchListingData');
		$searchStaff = Yunk::getModel('SearchListingStaffData');
		
		$listingDetails = $this->searchListing->getInfoAll(Yunk::getPostVar('SearchListingID'));
		$staffList = $this->searchListingStaff->getStaffByListing(Yunk::getPostVar('SearchListingID'));
		
		$this->arguments['listingDetails'] = $listingDetails;
		$this->arguments['staffList'] = $staffList;
	
		// set template
		$this->template = '/core/back/viewsearchstaff.tpl';
		
		// display the template
		Yunk::displayView($this->template,$this->arguments);
		
	}
	
	public function delete() {
		
		$this->searchListingStaff->delete(Yunk::getPostVar('StaffID'));
		
		$this->search();
		
	}
	
}

?>