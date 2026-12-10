<?php

class ClientCampaignAjaxController extends YunkAjaxController 
{

	protected $clientCampaign;
	protected $client;
	protected $campaign;
	protected $emailResponder;

	public function __construct() {
	
		// get model
		$this->clientCampaign = Yunk::getModel('ClientCampaignData');
		$this->client = Yunk::getModel('ClientData');
		$this->campaign = Yunk::getModel('CampaignData');
		$this->emailResponder = Yunk::getModel('EmailResponderData');
		
	}

	public function add() {
	
		// this is a post web service for upgrading a user to a campaign
		$postURL = THEFULLURL.'api/upgradeclient/';
		
		$postArgs = array(
			'ClientID' => Yunk::getPostVar('ClientID'),
			'CampaignID' => Yunk::getPostVar('CampaignID'),
			'apikey' => Yunk::getPostVar('key')
		);
		
		$Rec_Data = Yunk::doCURL($postURL,$postArgs);
		
		// get client details
		$clientDetails = $this->client->getInfoAll(Yunk::getPostVar('ClientID'));
		
		// get campaign list for drop down
		$campaignList = $this->campaign->getCampaignListByProduct($clientDetails['ProductID']);
	
		// do the search
		$clientCampaignList = $this->clientCampaign->getClientCampaignList(Yunk::getPostVar('ClientID'));

		// assign search results to template variables
		$this->arguments = array(
			'clientCampaignList' => $clientCampaignList,
			'clientDetails' => $clientDetails,
			'campaignList' => $campaignList
		);

		// set the template
		$this->template = "/core/back/viewclientcampaignlist.tpl";
		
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
		echo $this->clientCampaign->setInfoArray($updateArray,Yunk::getPostVar('ClientCampaignID'));
		
	}
	
	public function remove() {

		// get campaign details
		$campaignDetails = $this->clientCampaign->getInfoAll(Yunk::getPostVar('ClientCampaignID'));
	
		// remove the client campaign
		$this->clientCampaign->removeClientCampaign(Yunk::getPostVar('ClientCampaignID'));
		
		// get product id
		$productID = $this->campaign->getInfo('ProductID',$campaignDetails['CampaignID']);
		
		// perform any required web service calls
		ws_cancel($campaignDetails['ClientID'],$productID,Yunk::getPostVar('ClientCampaignID'));
		
		echo 1;
	}
	
	public function cancel() {
	
		// get campaign details
		$campaignDetails = $this->clientCampaign->getInfoAll(Yunk::getPostVar('ClientCampaignID'));
	
		// remove the client campaign
		$this->clientCampaign->cancelClientCampaign(Yunk::getPostVar('ClientCampaignID'));
		
		// get product id
		$productID = $this->campaign->getInfo('ProductID',$campaignDetails['CampaignID']);
		
		// send cancel email
		$this->emailResponder->sendCancelEmail($productID,$campaignDetails['ClientID']);
		
		// perform any required web service calls
		ws_cancel($campaignDetails['ClientID'],$productID,Yunk::getPostVar('ClientCampaignID'));
		
		echo 1;
		
	}
	
	public function search() {
	
		// get client details
		$clientDetails = $this->client->getInfoAll(Yunk::getPostVar('ClientID'));
		
		// get campaign list for drop down
		$campaignList = $this->campaign->getCampaignListByProduct($clientDetails['ProductID']);
	
		// do the search
		$clientCampaignList = $this->clientCampaign->getClientCampaignList(Yunk::getPostVar('ClientID'));

		// assign search results to template variables
		$this->arguments = array(
			'clientCampaignList' => $clientCampaignList,
			'clientDetails' => $clientDetails,
			'campaignList' => $campaignList
		);

		// set the template
		$this->template = "/core/back/viewclientcampaignlist.tpl";
		
		// display the template
		Yunk::displayView($this->template,$this->arguments);
		
	}
	
}

?>