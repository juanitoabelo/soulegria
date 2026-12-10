<?php

class FeedAjaxController extends YunkAjaxController 
{

	protected $feed;
	protected $user;

	public function __construct() {
	
		// get model
		$this->feed = Yunk::getModel('FeedData');
		$this->user = Yunk::getModel('UserData');
		
	}

	public function add() {

		$feedID = $this->feed->addFeed(Yunk::getPostVar('FeedName'));
		
		$_REQUEST['FeedID'] = $feedID;
		$_POST['FeedID'] = $feedID;
		
		$this->view();
	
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
		$this->feed->setInfoArray($updateArray,Yunk::getPostVar('FeedID'));
		
		$_REQUEST['FeedID'] = Yunk::getPostVar('FeedID');
		
		$this->view();
		
	}
		
	public function search() {
	
		$feedList = $this->feed->getFeedList('');
		
		// assign search results to template variables
		$this->arguments['feedList'] = $feedList;
		
		// set the template
		$this->template = "/core/back/viewfeedlist.tpl";
		
		// display the template
		Yunk::displayView($this->template,$this->arguments);
		
	}
	
	public function viewadd() {
		
		// set the template
		$this->template = "/core/back/viewfeedadd.tpl";
		
		// display the template
		Yunk::displayView($this->template,$this->arguments);
		
	}

	public function view() {
		
		$feedDetails = $this->feed->getInfoAll(Yunk::getRequestVar('FeedID'));
		
		$this->arguments['feedDetails'] = $feedDetails;
		
		$feedID = 0;
		
		$feedID = Yunk::getRequestVar('FeedID');
		
		// assign search results to template variables
		$this->arguments['feedID'] = $feedID;
		
		// set the template
		$this->template = "/core/back/viewfeeddetails.tpl";
		
		// display the template
		Yunk::displayView($this->template,$this->arguments);
		 
	}
	
	public function delete() {
		
		echo 'Not Allowed';
		
	}
	
}

?>