<?php

class PublisherAjaxController extends YunkAjaxController 
{

	protected $publisherCampaign;
	protected $publisher;
	protected $campaign;
	protected $company;

	public function __construct() {
	
		// get model
		$this->publisherCampaign = Yunk::getModel('PublisherCampaignData');
		$this->publisher = Yunk::getModel('PublisherData');
		$this->campaign = Yunk::getModel('CampaignData');
		$this->company = Yunk::getModel('CompanyData');
		
	}

	public function add() {
	
		// add the publisher 
		$publisherID = $this->publisher->addPublisher(Yunk::getPostVar('PubName'),Yunk::getPostVar('EmailAddress'),Yunk::getPostVar('Password'),Yunk::getPostVar('CompanyID'));
		
		// get publisher information
		$publisherDetails = $this->publisher->getInfoAll($publisherID);
		$publisherCampaignList = $this->publisherCampaign->getPublisherCampaignList($publisherID);
		$campaignList = $this->campaign->getCampaignList();
		$companyList = $this->company->getCompanyList();
		
		// assign publisher details to template variables
		$this->arguments['publisherDetails'] = $publisherDetails;
		$this->arguments['publisherCampaignList'] = $publisherCampaignList;
		$this->arguments['campaignList'] = $campaignList;
		$this->arguments['companyList'] = $companyList;
	
		// set the template
		$this->template = "/core/back/viewpublisher.tpl";
		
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
		echo $this->publisher->setInfoArray($updateArray,Yunk::getPostVar('PublisherID'));
		
	}
		
	public function search() {
	
		// do the search
		$publisherList = $this->publisher->searchPublisherList(Yunk::getPostVar('SearchVal'),Yunk::getPostVar('SearchBy'));
		$companyList = $this->company->getCompanyList();
		
		// assign search results to template variable
		$this->arguments['publisherList'] = $publisherList;
		$this->arguments['companyList'] = $companyList;
		
		// set the template
		$this->template = "/core/back/viewpublisherlist.tpl";
		
		// display the template
		Yunk::displayView($this->template,$this->arguments);
		
	}
	
	public function view() {
	
		// get publisher information
		$publisherDetails = $this->publisher->getInfoAll(Yunk::getPostVar('PublisherID'));
		$publisherCampaignList = $this->publisherCampaign->getPublisherCampaignList(Yunk::getPostVar('PublisherID'));
		$campaignList = $this->campaign->getCampaignList();
		$companyList = $this->company->getCompanyList();
		
		// assign publisher details to template variables
		$this->arguments['publisherDetails'] = $publisherDetails;
		$this->arguments['publisherCampaignList'] = $publisherCampaignList;
		$this->arguments['campaignList'] = $campaignList;
		$this->arguments['companyList'] = $companyList;

		// set the template
		$this->template = "/core/back/viewpublisher.tpl";
		
		// display the template
		Yunk::displayView($this->template,$this->arguments);
	
	}
	
	public function viewadd() {
	
		// get product information
		$companyList = $this->company->getCompanyList();
		
		// assign product info to template variable
		$this->arguments['companyList'] = $companyList;
		
		// set the template
		$this->template = "/core/back/viewpublisheradd.tpl";
		
		// display the template
		Yunk::displayView($this->template,$this->arguments);
	
	}
	
}

?>