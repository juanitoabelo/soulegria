<?php	 	

class SearchListingCredentialAjaxController extends YunkAjaxController 
{

	protected $searchListing;
	protected $searchListingCredential;

	public function __construct() {
	
		// get model
		$this->searchListing = Yunk::getModel('SearchListingData');
		$this->searchListingCredential = Yunk::getModel('SearchListingCredentialData');
		
	}
	
	public function viewadd() {
		
		$this->arguments['searchListingID'] = Yunk::getPostVar('SearchListingID');
		
		// set the template
		$this->template = "/core/back/viewsearchaddcredential.tpl";
		
		// display the template
		Yunk::displayView($this->template,$this->arguments);
		
	}
	
	public function add() {
		
		$credentialID = $this->searchListingCredential->add(Yunk::getPostVar('SearchListingID'),Yunk::getRequestVar('Type'),Yunk::getRequestVar('LicenseNum'),'','',Yunk::getRequestVar('Institution'),Yunk::getRequestVar('LicenseDate'),'');
		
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
		$this->searchListingCredential->setInfoArray($updateArray,Yunk::getPostVar('CredentialID'));
		
		$this->search();
		
	}
		
	public function search() {
	
		// get category list 
		$searchListing = Yunk::getModel('SearchListingData');
		$searchCredential = Yunk::getModel('SearchListingCredentialData');
		
		$listingDetails = $this->searchListing->getInfoAll(Yunk::getPostVar('SearchListingID'));
		$credentialList = $this->searchListingCredential->getCredentialsByListing(Yunk::getPostVar('SearchListingID'));
		
		$this->arguments['listingDetails'] = $listingDetails;
		$this->arguments['credentialList'] = $credentialList;
	
		// set template
		$this->template = 'viewsearchcredentials.tpl';
		
		// display the template
		Yunk::displayView($this->template,$this->arguments);
		
	}
	
	public function delete() {
		
		$this->searchListingCredential->deleteCredential(Yunk::getPostVar('CredentialID'));
		
		$this->search();
		
	}
	
}

?>