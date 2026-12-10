<?php

class TopicListingAjaxController extends YunkAjaxController 
{

	protected $topicListing;
	protected $topic;
	protected $topicGroup;

	public function __construct() {
	
		// get model
		$this->topicListing = Yunk::getModel('TopicListingData');
		$this->topic = Yunk::getModel('SearchTopicData');
		$this->topicGroup = Yunk::getModel('SearchTopicGroupData');
		
	}

	public function add() {
	
		// add the lead note
		$topicListingID = $this->topicListing->addTopic(Yunk::getPostVar('SearchTopicID'),Yunk::getPostVar('ArticleID'),Yunk::getPostVar('ListingID'),Yunk::getPostVar('TestimonialID'),Yunk::getPostVar('TopicID'),Yunk::getPostVar('ListingType'));
		
		$this->searchitem();
	
	}
	
	public function addgroup() {
	
		// add the lead note
		$topicListingID = $this->topicListing->addTopicGroup(Yunk::getPostVar('SearchTopicGroupID'),Yunk::getPostVar('ArticleID'),Yunk::getPostVar('ListingID'),Yunk::getPostVar('TestimonialID'),Yunk::getPostVar('TopicID'),Yunk::getPostVar('ListingType'));
		
		$this->searchitemgroup();
	
	}
	
	public function remove() {
	
		// add the lead note
		$topicListingID = $this->topicListing->removeItem(Yunk::getPostVar('TopicListingID'));
		
		$this->searchitem();
	
	}
	
	public function removegroup() {
	
		// add the lead note
		$topicListingID = $this->topicListing->removeItem(Yunk::getPostVar('TopicListingID'));
		
		$this->searchitemgroup();
	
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
		echo $this->topicListing->setInfoArray($updateArray,Yunk::getPostVar('TopicListingID'));
		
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
		
		$topicListingList = $this->topicListing->getListByItem($articleID,$listingID,$testimonialID,$topicID);
		$topicList = $this->topic->searchTopic('');

		// assign search results to template variables
		$this->arguments['topicListingList'] = $topicListingList;
		$this->arguments['listingType'] = Yunk::getPostVar('ListingType');
		$this->arguments['articleID'] = $articleID;
		$this->arguments['topicID'] = $topicID;
		$this->arguments['testimonialID'] = $testimonialID;
		$this->arguments['listingID'] = $listingID;
		$this->arguments['topicList'] = $topicList;

		// display the template
		$this->template = "/core/back/viewtopiclistinglist.tpl";
		
		// display the template
		Yunk::displayView($this->template,$this->arguments);
		
	}
	
	public function searchitemgroup() {
	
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
		
		$topicListingList = $this->topicListing->getListByItem($articleID,$listingID,$testimonialID,$topicID);
		$topicGroupList = $this->topicGroup->searchGroup('');

		// assign search results to template variables
		$this->arguments['topicListingList'] = $topicListingList;
		$this->arguments['listingType'] = Yunk::getPostVar('ListingType');
		$this->arguments['articleID'] = $articleID;
		$this->arguments['topicID'] = $topicID;
		$this->arguments['testimonialID'] = $testimonialID;
		$this->arguments['listingID'] = $listingID;
		$this->arguments['topicGroupList'] = $topicGroupList;

		// display the template
		$this->template = "/core/back/viewtopicgrouplistinglist.tpl";
		
		// display the template
		Yunk::displayView($this->template,$this->arguments);
		
	}
	
}

?>