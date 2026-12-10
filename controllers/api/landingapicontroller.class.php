<?php

class LandingAPIController extends YunkAPIController
{

	protected $click;
	protected $publisherCampaign;
	protected $product;
	protected $campaign;
	protected $landingPage;

	public function doAPI() {
		
		// create needed objects
		$this->click = Yunk::getModel('ClickTrackingData');
		$this->publisherCampaign = Yunk::getModel('PublisherCampaignData');
		$this->product = Yunk::getModel('ProductData');
		$this->campaign = Yunk::getModel('CampaignData');
		$this->landingPage = Yunk::getModel('LandingPageData');
		
		$pcDetails = $this->publisherCampaign->getInfoAll(Yunk::getRequestVar('pc'));
		
		// check for sid and sid2
		if (Yunk::getRequestVar('sid') != NOTSET) {
			$sid = Yunk::getRequestVar('sid');
		} else {
			$sid = '';
		}
		
		if (Yunk::getRequestVar('sid2') != NOTSET) {
			$sid2 = Yunk::getRequestVar('sid2');
		} else {
			$sid2 = '';
		}
		
		
		// check to see if there is already a cookie set
		if (isset($_COOKIE['ClickCRM'.$pcDetails['CampaignID'].':'.$pcDetails['PublisherID'].':'.$pcDetails['LandingPageID']])) {
			
		} else {
			$campaignDetails = $this->campaign->getInfoAll($pcDetails['CampaignID']);
		
			// add the click tracking item
			$clickID = $this->click->addClickData($pcDetails['CampaignID'],$pcDetails['PublisherID'],$sid,$sid2,$pcDetails['LandingPageID'],$campaignDetails['ProductID'],$campaignDetails['CompanyID'],$_SERVER['REMOTE_ADDR']);
				
			setcookie('ClickCRM'.$pcDetails['CampaignID'].':'.$pcDetails['PublisherID'].':'.$pcDetails['LandingPageID'],$clickID,time()+3600,'/');
				
			setcookie("CampaignID", $pcDetails['CampaignID'], time()+36000);
			setcookie("PublisherID", $pcDetails['PublisherID'], time()+36000);
			setcookie("LandingPageID", $pcDetails['LandingPageID'], time()+36000);
			setcookie("SubID", $sid, time()+36000);
			setcookie("SubID2", $sid2, time()+36000);
			setcookie("pc", Yunk::getRequestVar('pc'), time()+36000);
			setcookie("ClickID", $clickID, time()+36000);
			
		}
		
		$pageDetails = $this->landingPage->getInfoAll($pcDetails['LandingPageID']);
		
		$pageDetails['PageURL'] = str_ireplace('&amp;','&',$pageDetails['PageURL']);
		$pageDetails['PageURL'] = str_ireplace('~CampaignID~',$pcDetails['CampaignID'],$pageDetails['PageURL']);
		$pageDetails['PageURL'] = str_ireplace('~ClickID~',$clickID,$pageDetails['PageURL']);
		$pageDetails['PageURL'] = str_ireplace('~ProductID~',$campaignDetails['ProductID'],$pageDetails['PageURL']);
		$pageDetails['PageURL'] = str_ireplace('~PublisherID~',$pcDetails['PublisherID'],$pageDetails['PageURL']);
		$pageDetails['PageURL'] = str_ireplace('~SubID~',$sid,$pageDetails['PageURL']);
		$pageDetails['PageURL'] = str_ireplace('~SubID2~',$sid2,$pageDetails['PageURL']);
		$pageDetails['PageURL'] = str_ireplace('~LandingPageID~',$pcDetails['LandingPageID'],$pageDetails['PageURL']);
		
		header("Location: {$pageDetails['PageURL']}");
		
	}
	
}

?>