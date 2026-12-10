<?php

class NewClickAPIController extends YunkAPIController
{

	protected $click;

	public function doAPI() {
		
		// create needed objects
		$this->click = Yunk::getModel('ClickTrackingData');
		
		// check to see if there is already a cookie set
		if (isset($_COOKIE['ClickCRM'.Yunk::getPostVar('CampaignID').':'.Yunk::getPostVar('PublisherID').':'.Yunk::getPostVar('LandingPageID')])) {
			echo $_COOKIE['ClickCRM'.Yunk::getPostVar('CampaignID').':'.Yunk::getPostVar('PublisherID').':'.Yunk::getPostVar('LandingPageID')];
		} else {
			// add the click tracking item
			$clickID = $this->click->addClickData(Yunk::getPostVar('CampaignID'),Yunk::getPostVar('PublisherID'),Yunk::getPostVar('SubID'),Yunk::getPostVar('SubID2'),Yunk::getPostVar('LandingPageID'),Yunk::getPostVar('ProductID'),Yunk::getPostVar('CompanyID'),Yunk::getPostVar('IPAddress'));
				
			setcookie('ClickCRM'.Yunk::getPostVar('CampaignID').':'.Yunk::getPostVar('PublisherID').':'.Yunk::getPostVar('LandingPageID'),$clickID,time()+3600,'/');
				
			// return the click id
			echo $clickID;
		}
		
	}
	
}

?>