<?php

class SearchCompanyListPageController extends YunkPageController 
{
	
	/* Page specific code */
	public function makePage() {
		
		$searchListing = Yunk::getModel('SearchListingData');
		$searchCategory = Yunk::getModel('SearchCategoryData');
		$searchListingRegion = Yunk::getModel('SearchListingRegionData');
		$region = Yunk::getModel('RegionData');
		
		$resultList = $searchListing->searchListingsLanding('');
		
		$this->arguments['resultList'] = $resultList;
		
		// set template
		$this->template = '/core/front/bodysearchallcompanies.tpl';
		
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