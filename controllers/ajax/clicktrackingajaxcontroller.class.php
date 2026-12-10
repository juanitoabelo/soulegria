<?php

class ClickTrackingAjaxController extends YunkAjaxController 
{

	protected $clickTracking;

	public function __construct() {
	
		// get model
		$this->clickTracking = Yunk::getModel('ClickTrackingData');
		
	}

	public function add() {
	
		// add the click tracking item
		$clickID = $this->clickTracking->addClickData(Yunk::getPostVar('CampaignID'),Yunk::getPostVar('PublisherID'),Yunk::getPostVar('SubID'),Yunk::getPostVar('LandingPageID'),Yunk::getPostVar('ProductID'),Yunk::getPostVar('CompanyID'),Yunk::getPostVar('IPAddress'));
		
		// return the click id
		echo $clickID;
		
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
		echo $this->clickTracking->setInfoArray($updateArray,Yunk::getPostVar('ClickID'));
		
	}
	
}

?>