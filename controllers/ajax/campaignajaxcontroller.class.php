<?php

class CampaignAjaxController extends YunkAjaxController 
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
	
		// add the campaign
		$campaignID = $this->campaign->addCampaign(Yunk::getPostVar('CampaignName'),Yunk::getPostVar('CampaignType'),Yunk::getPostVar('ProductID'),Yunk::getPostVar('CompanyID'));
	
		// get campaign information
		$campaignDetails = $this->campaign->getInfoAll($campaignID);
		$productDetails = $this->product->getInfoAll($campaignDetails['ProductID']);
		$campaignFieldList = $this->campaignField->getCampaignFieldList($campaignID);
		$landingPageList = $this->landingPage->getLandingPageList($campaignID);
		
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
		echo $this->campaign->setInfoArray($updateArray,Yunk::getPostVar('CampaignID'));
		
	}
	
	public function search() {
	
		// do the search
		$campaignList = $this->campaign->getCampaignListByProduct(Yunk::getPostVar('ProductID'));
		$productDetails = $this->product->getInfoAll(Yunk::getPostVar('ProductID'));

		// assign search results to template variables
		$this->arguments['campaignList'] = $campaignList;
		$this->arguments['productDetails'] = $productDetails;

		// display the template
		$this->template = "/core/back/viewcampaignlist.tpl";
		
		// display the template
		Yunk::displayView($this->template,$this->arguments);
		
	}
	
	public function view() {
	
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
	
	public function viewadd() {
		
		// assign campaign info to template variable
		$this->arguments['productID'] = Yunk::getPostVar('ProductID');
		$this->arguments['companyID'] = Yunk::getPostVar('CompanyID');

		// display the template
		$this->template = "/core/back/viewcampaignadd.tpl";
		
		// display the template
		Yunk::displayView($this->template,$this->arguments);
		
	}
	
}

?>