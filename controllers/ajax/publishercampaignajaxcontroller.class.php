<?php

class PublisherCampaignAjaxController extends YunkAjaxController 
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
	
		// add the publisher campaign
		$publisherCampaignID = $this->publisherCampaign->addPublisherCampaign(Yunk::getPostVar('PublisherID'),Yunk::getPostVar('CampaignID'),Yunk::getPostVar('LandingPageID'));
		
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
		echo $this->publisherCampaign->setInfoArray($updateArray,Yunk::getPostVar('PublisherCampaignID'));
		
	}
	
	public function remove() {
	
		$this->publisherCampaign->removePublisherCampaign(Yunk::getPostVar('PublisherCampaignID'));
	
		echo 1;
	
	}
		
	public function search() {
		
		// do the search
		$publisherCampaignList = $this->publisherCampaign->getPublisherCampaignList(Yunk::getPostVar('PublisherID'));
		$publisherDetails = $this->publisher->getInfoAll(Yunk::getPostVar('PublisherID'));
		
		// assign search results to template variable
		$this->arguments['publisherCampaignList'] = $publisherCampaignList;
		$this->arguments['publisherDetails'] = $publisherDetails;
		
		// set the template
		$this->template = "/core/back/viewpublishercampaignlist.tpl";
		
		// display the template
		Yunk::displayView($this->template,$this->arguments);
		
	}
	
}

?>