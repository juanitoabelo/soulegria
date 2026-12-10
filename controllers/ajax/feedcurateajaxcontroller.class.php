<?php

class FeedCurateAjaxController extends YunkAjaxController 
{

	protected $feedCurate;

	public function __construct() {
	
		// get model
		$this->feedCurate = Yunk::getModel('FeedCurateData');
		
	}
	
	public function search() {
	
		$feedList = $this->feedCurate->find();
		
		$this->arguments['feedList'] = $feedList;

		// set the template
		$this->template = "/core/back/viewfeedcuratelistadmin.tpl";
		
		// display the template
		Yunk::displayView($this->template,$this->arguments);
		
	}
	
	public function view() {
	
		$feedDetails = $this->feedCurate->getInfoAll(Yunk::getRequestVar('FeedCurateID'));
		
		$this->arguments['feedDetails'] = $feedDetails;
				
		// set the template
		$this->template = "/core/back/viewfeedcurate.tpl";
		
		// display the template
		Yunk::displayView($this->template,$this->arguments);
	}
	
	public function viewadd() {
	
		// set the template
		$this->template = "/core/back/viewfeedcurateadd.tpl";
		
		// display the template
		Yunk::displayView($this->template,$this->arguments);
		
	}
	
	public function add() {
	
		$feedCurateID = $this->feedCurate->add(Yunk::getPostVar('RSSURL'),Yunk::getPostVar('Keywords'),Yunk::getPostVar('MinChar'),Yunk::getPostVar('Status'));
		
		$_REQUEST['FeedCurateID'] = $feedCurateID;
		
		$this->view();
		
	}
	
	public function edit() {
		
		$updateDetails = array();
		$updateDetails['RSSURL'] = Yunk::getRequestVar('EditRSSURL');
		$updateDetails['Keywords'] = Yunk::getRequestVar('EditKeywords');
		$updateDetails['MinChar'] = Yunk::getRequestVar('EditMinChar');
		$updateDetails['Status'] = Yunk::getRequestVar('EditStatus');
		
		$this->feedCurate->setInfoArray($updateDetails,Yunk::getRequestVar('FeedCurateID'));
		
		$this->view();
		
	}
	
}

?>