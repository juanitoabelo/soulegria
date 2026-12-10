<?php

class SearchStaffPageController extends YunkPageController 
{

	public $permission = 'searchaboutpage';
	
	/* Page specific code */
	public function makePage() {
		
		// get category list 
		$searchListing = Yunk::getModel('SearchListingData');
		$searchStaff = Yunk::getModel('SearchListingStaffData');
		
		$listingDetails = $searchListing->getInfoAll(Yunk::getSessionUserVar('SearchListingID'));
		$staffList = $searchStaff->getStaffByListing(Yunk::getSessionUserVar('SearchListingID'));
		
		
		$params = explode('/',Yunk::getGetVar('var'));
		
		$this->arguments['listingDetails'] = $listingDetails;
		$this->arguments['staffList'] = $staffList;
		$this->arguments['pagename'] = 'Staff'; // name of current page
		
	
		$this->arguments['searchstaffactive'] = '_active'; // active nav item
	
		
		
		// set template
		$this->template = '/core/back/bodysearchstaff.tpl';
		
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