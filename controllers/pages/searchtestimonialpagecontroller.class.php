<?php

class SearchTestimonialPageController extends YunkPageController 
{

	public $permission = 'searchaboutpage';
	
	/* Page specific code */
	public function makePage() {
	
		$searchListing = Yunk::getModel('SearchListingData');
		$searchCategory = Yunk::getModel('SearchCategoryData');
		$company = Yunk::getModel('CompanyData');
		$searchListingParent = Yunk::getModel('SearchListingParentData');
		$region = Yunk::getModel('RegionData');
		$searchListingRegion = Yunk::getModel('SearchListingRegionData');
		$topic = Yunk::getModel('SearchTopicData');
		$testimonial = Yunk::getModel('SearchListingTestimonialData');
		
		$searchArticle = Yunk::getModel('SearchArticleData');

		$testList = $testimonial->getTestimonialByListing(Yunk::getSessionUserVar('SearchListingID'));
		
		$companyList = $company->getCompanyList();
		
				
		$this->arguments['companyList'] = $companyList;
		
		$this->arguments['testList'] = $testList;
		
		$this->arguments['pagename'] = 'Testimonials'; // name of current page
		$this->arguments['searchtestimonialactive'] = '_active'; // active nav item
		
		// set template
		$this->template = '/core/back/bodysearchtestimonial.tpl';
		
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
		//$packer = Yunk::getObject('JavaScriptPacker',array($headJS, 62, true, false));
		
		//$packed = $packer->pack();
		
		//$headJS = $packed;
		
		$this->arguments['headJS'] = $headJS;
		
	}

}

?>