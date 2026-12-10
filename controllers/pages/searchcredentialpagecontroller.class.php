<?php

class SearchCredentialPageController extends YunkPageController 
{

	public $permission = 'searchaboutpage';
	
	/* Page specific code */
	public function makePage() {
		
		// get category list 
		$searchListing = Yunk::getModel('SearchListingData');
		$searchCredential = Yunk::getModel('SearchListingCredentialData');
		
		$listingDetails = $searchListing->getInfoAll(Yunk::getSessionUserVar('SearchListingID'));
		$credentialList = $searchCredential->getCredentialsByListing(Yunk::getSessionUserVar('SearchListingID'));
		
		
		$params = explode('/',Yunk::getGetVar('var'));
		
		//if (!isset($params[1]) || $params[1] == '') {
		//	$params[1] = 'description';
		//}
		
		//$this->arguments['subPage'] = $params[1];
		
		$this->arguments['listingDetails'] = $listingDetails;
		$this->arguments['credentialList'] = $credentialList;
		$this->arguments['pagename'] = 'Credentials'; // name of current page
		
	
		$this->arguments['searchcredentialactive'] = '_active'; // active nav item
	
		
		
		// set template
		$this->template = '/core/back/bodysearchcredentials.tpl';
		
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