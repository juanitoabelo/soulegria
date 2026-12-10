<?php

class FeedListingAjaxController extends YunkAjaxController 
{

	protected $feedListing;
	protected $feed;

	public function __construct() {
	
		// get model
		$this->feedListing = Yunk::getModel('FeedListingData');
		$this->feed = Yunk::getModel('FeedData');
		
	}

	public function add() {
	
		// add the lead note
		$feedListingID = $this->feedListing->addFeed(Yunk::getPostVar('FeedID'),Yunk::getPostVar('ArticleID'),Yunk::getPostVar('ListingID'),Yunk::getPostVar('TestimonialID'),Yunk::getPostVar('TopicID'),Yunk::getPostVar('ListingType'));
		
		$this->searchitem();
	
	}
	
	public function remove() {
	
		// add the lead note
		$feedListingID = $this->feedListing->removeItem(Yunk::getPostVar('FeedListingID'));
		
		$this->searchitem();
	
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
		echo $this->feedListing->setInfoArray($updateArray,Yunk::getPostVar('FeedListingID'));
		
	}
		
	public function searchitem() {
	
		$articleID = 0;
		$listingID = 0;
		$testimonialID = 0;
		$topicID = 0;
	
		switch (Yunk::getPostVar('ListingType')) {
			case 'ARTICLE':
				$articleID = Yunk::getPostVar('ArticleID');
			break;
			case 'LISTINGCOMPANY':
			case 'LISTING':
				$listingID = Yunk::getPostVar('ListingID');
			break;
			case 'TOPIC':
				$topicID = Yunk::getPostVar('TopicID');
			break;
			case 'TESTIMONIAL':
				$testimonialID = Yunk::getPostVar('TestimonialID');
			break;
		}
		
		$feedListingList = $this->feedListing->getListByItem($articleID,$listingID,$testimonialID,$topicID);
		$feedList = $this->feed->getFeedList('Active');

		// assign search results to template variables
		$this->arguments['feedListingList'] = $feedListingList;
		$this->arguments['listingType'] = Yunk::getPostVar('ListingType');
		$this->arguments['articleID'] = $articleID;
		$this->arguments['topicID'] = $topicID;
		$this->arguments['testimonialID'] = $testimonialID;
		$this->arguments['listingID'] = $listingID;
		$this->arguments['feedList'] = $feedList;

		// display the template
		$this->template = "/core/back/viewfeedlistinglist.tpl";
		
		// display the template
		Yunk::displayView($this->template,$this->arguments);
		
	}
	
}

?>