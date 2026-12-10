<?php

class SearchGroupPageController extends YunkPageController 
{

	public $permission = 'searchaboutpage';
	
	/* Page specific code */
	public function makePage() {
		
		// get category list 
		$searchListing = Yunk::getModel('SearchListingData');
		$searchGroup = Yunk::getModel('SearchListingGroupData');
		
		$listingDetails = $searchListing->getInfoAll(Yunk::getSessionUserVar('SearchListingID'));
		$groupList = $searchGroup->getGroupsByListing(Yunk::getSessionUserVar('SearchListingID'));
		
		
		$params = explode('/',Yunk::getGetVar('var'));
		
		$this->arguments['listingDetails'] = $listingDetails;
		$this->arguments['groupList'] = $groupList;
		$this->arguments['pagename'] = 'Groups'; // name of current page
			
		$this->arguments['searchgroupactive'] = '_active'; // active nav item

		// set template
		$this->template = '/core/back/bodysearchgroups.tpl';
		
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