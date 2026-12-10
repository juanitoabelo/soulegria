<?php

class ClientActivityAjaxController extends YunkAjaxController 
{

	protected $clientActivity;

	public function __construct() {
	
		// get model
		$this->clientActivity = Yunk::getModel('ClientActivityData');
		
	}

	public function add() {
	
		// add the client activity item
		$clientActivityID = $this->clientActivity->addClientActivity(Yunk::getPostVar('ClientID'),Yunk::getPostVar('ActivityType'));
		
		// return the client activity id
		echo $clientActivityID;
		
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
		echo $this->clientActivity->setInfoArray($updateArray,Yunk::getPostVar('ClientActivityID'));
		
	}
	
	public function search() {
	
		// do the search
		$clientActivityList = $this->clientActivity->getClientActivity(Yunk::getPostVar('ClientID'));
		
		// assign template variables
		$this->arguments['clientActivityList'] = $clientActivityList;
		
		// set template
		$this->template = "/core/back/viewclientactivitylist.tpl";
		
		// display the template
		Yunk::displayView($this->template,$this->arguments);
		
	}
	
}

?>