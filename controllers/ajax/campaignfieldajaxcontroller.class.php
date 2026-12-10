<?php

class CampaignFieldAjaxController extends YunkAjaxController 
{

	protected $campaignField;
	protected $product;
	protected $campaign;
	protected $landingPage;

	public function __construct() {
	
		// get model(s)
		$this->campaignField = Yunk::getModel('CampaignFieldData');
		$this->product = Yunk::getModel('ProductData');
		$this->campaign = Yunk::getModel('CampaignData');
		$this->landingPage = Yunk::getModel('LandingPageData');
		
	}

	public function add() {
	
		// add the campaign field
		$campaignFieldID = $this->campaignField->addCampaignField(Yunk::getPostVar('CampaignID'),Yunk::getPostVar('FieldName'),Yunk::getPostVar('DisplayName'));
	
		// get campaign information
		$campaignDetails = $this->campaign->getInfoAll(Yunk::getPostVar('CampaignID'));
		$productDetails = $this->product->getInfoAll($campaignDetails['ProductID']);
		$campaignFieldList = $this->campaignField->getCampaignFieldList(Yunk::getPostVar('CampaignID'));
		$landingPageList = $this->landingPage->getLandingPageList(Yunk::getPostVar('CampaignID'));
		
		// assign template variables
		$this->arguments = array(
			'campaignDetails' => $campaignDetails,
			'productDetails' => $productDetails,
			'campaignFieldList' => $campaignFieldList,
			'landingPageList' => $landingPageList
		);
		
		// set template
		$this->template = "/core/back/viewcampaign.tpl";
		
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
		echo $this->campaignField->setInfoArray($updateArray,Yunk::getPostVar('CampaignFieldID'));
		
	}
	
	public function search() {
	
		// do the search
		$campaignFieldList = $this->campaignField->getCampaignFieldList(Yunk::getPostVar('CampaignID'));
		$campaignDetails = $this->campaign->getInfoAll(Yunk::getPostVar('CampaignID'));

		// assign search results to template variables
		$this->arguments['campaignFieldList'] = $campaignFieldList;
		$this->arguments['campaignDetails'] = $campaignDetails;

		// display the template
		$this->template = "/core/back/viewcampaignfieldlist.tpl";
		
		// display the template
		Yunk::displayView($this->template,$this->arguments);
	}
	
}

?>