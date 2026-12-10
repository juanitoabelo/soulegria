<?php

class LandingPageAjaxController extends YunkAjaxController 
{

	protected $landingPage;
	protected $product;
	protected $campaignField;
	protected $campaign;

	public function __construct() {
	
		// get model
		$this->landingPage = Yunk::getModel('LandingPageData');
		$this->product = Yunk::getModel('ProductData');
		$this->campaignField = Yunk::getModel('CampaignFieldData');
		$this->campaign = Yunk::getModel('CampaignData');
		
	}

	public function add() {
	
		// add the landing page
		$landingPageID = $this->landingPage->addLandingPage(Yunk::getPostVar('CampaignID'),Yunk::getPostVar('PageURL'));
	
		// get campaign information
		$campaignDetails = $this->campaign->getInfoAll(Yunk::getPostVar('CampaignID'));
		$productDetails = $this->product->getInfoAll($campaignDetails['ProductID']);
		$campaignFieldList = $this->campaignField->getCampaignFieldList(Yunk::getPostVar('CampaignID'));
		$landingPageList = $this->landingPage->getLandingPageList(Yunk::getPostVar('CampaignID'));

		// assign campaign info to template variable
		$this->arguments['campaignDetails'] = $campaignDetails;
		$this->arguments['productDetails'] = $productDetails;
		$this->arguments['campaignFieldList'] = $campaignFieldList;
		$this->arguments['landingPageList'] = $landingPageList;
		
		// set the template
		$this->template = "viewcampaign.tpl";
		
		// display the template
		Yunk::displayView($this->template,$this->arguments);
	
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
		echo $this->landingPage->setInfoArray($updateArray,Yunk::getPostVar('LandingPageID'));
		
	}
		
	public function search() {
	
		// do the search
		$landingPageList = $this->landingPage->getLandingPageList(Yunk::getPostVar('CampaignID'));
		$campaignDetails = $this->campaign->getInfoAll(Yunk::getPostVar('CampaignID'));
		
		// assign search results to template variable
		$this->arguments['landingPageList'] = $landingPageList;
		$this->arguments['campaignDetails'] = $campaignDetails;
		
		// display the template
		$smarty->display("viewlandingpagelist.tpl");
		
		// set the template
		$this->template = "viewlandingpagelist.tpl";
		
		// display the template
		Yunk::displayView($this->template,$this->arguments);
		
	}
	
	public function combo() {
		
		$landingPageList = $this->landingPage->getLandingPageList(Yunk::getPostVar('CampaignID'));
		
		$myCombo = "Landing Page: <select name='LandingPageID'>";
		
		foreach ($landingPageList as $myPage) {
			$myCombo .= "<option value='{$myPage['LandingPageID']}'>{$myPage['PageURL']}</option>";
		}
		
		$myCombo .= "</select>";
		
		echo $myCombo;
	}
	
}

?>