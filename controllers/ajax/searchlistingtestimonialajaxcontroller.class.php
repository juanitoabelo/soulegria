<?php	 	

class SearchListingTestimonialAjaxController extends YunkAjaxController 
{

	protected $searchListing;
	protected $searchListingTestimonial;
	protected $feedListing;
	protected $feed;

	public function __construct() {
	
		// get model
		$this->searchListing = Yunk::getModel('SearchListingData');
		$this->searchListingTestimonial = Yunk::getModel('SearchListingTestimonialData');
		$this->feedListing = Yunk::getModel('FeedListingData');
		$this->feed = Yunk::getModel('FeedData');
		
	}
	
	public function add() {
	
		$myDate = new Date();
		$mysqlNow = $myDate->formatFromString(FMT_DATEMYSQL,'now');
	
		$this->searchListingTestimonial->add(Yunk::getSessionUserVar('SearchListingID'),Yunk::getPostVar('Subject'),Yunk::getPostVar('Text'),$mysqlNow);
		
		echo '<script type="text/javascript">location.reload();</script>';
		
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
		$this->searchListingTestimonial->setInfoArray($updateArray,Yunk::getPostVar('TestimonialID'));
		
		$this->search();
		
	}
	
	public function editadmin() {
		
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
		$this->searchListingTestimonial->setInfoArray($updateArray,Yunk::getPostVar('TestimonialID'));
		
		$this->viewadmin();
		
	}
		
	public function search() {
		
		$listingDetails = $this->searchListing->getInfoAll(Yunk::getPostVar('SearchListingID'));
		$testList = $this->searchListingTestimonial->getTestimonialByListing(Yunk::getPostVar('SearchListingID'));
		
		$this->arguments['listingDetails'] = $listingDetails;
		$this->arguments['testList'] = $testList;
	
		// set template
		$this->template = '/core/back/viewsearchtestimonials.tpl';
		
		// display the template
		Yunk::displayView($this->template,$this->arguments);
		
	}
	
	public function searchadmin() {
		
		$testList = $this->searchListingTestimonial->getTestimonialSearch(Yunk::getPostVar('search'));
		
		$this->arguments['testList'] = $testList;
	
		// set template
		$this->template = '/core/back/viewsearchtestimonialsadmin.tpl';
		
		// display the template
		Yunk::displayView($this->template,$this->arguments);
		
	}
	
	public function searchadminpending() {
		
		$testList = $this->searchListingTestimonial->getTestimonialPending();
		
		$this->arguments['testList'] = $testList;
	
		// set template
		$this->template = '/core/back/viewsearchtestimonialsadmin.tpl';
		
		// display the template
		Yunk::displayView($this->template,$this->arguments);
		
	}
	
	public function viewadmin() {
		$testDetails = $this->searchListingTestimonial->getInfoAll(Yunk::getRequestVar('TestimonialID'));
		$listingDetails = $this->searchListing->getInfoAll($testDetails['SearchListingID']);
		
		$this->arguments['testDetails'] = $testDetails;
		$this->arguments['listingDetails'] = $listingDetails;
		
		$articleID = 0;
		$listingID = 0;
		$testimonialID = 0;
		$topicID = 0;
		
		$testimonialID = Yunk::getRequestVar('TestimonialID');
		
		$feedListingList = $this->feedListing->getListByItem($articleID,$listingID,$testimonialID,$topicID);
		$feedList = $this->feed->getFeedList('Active');

		// assign search results to template variables
		$this->arguments['feedListingList'] = $feedListingList;
		$this->arguments['listingType'] = 'TESTIMONIAL';
		$this->arguments['articleID'] = $articleID;
		$this->arguments['topicID'] = $topicID;
		$this->arguments['testimonialID'] = $testimonialID;
		$this->arguments['listingID'] = $listingID;
		$this->arguments['feedList'] = $feedList;
		
		
		
		$this->template = "/core/back/viewtestimonialdetailsadmin.tpl";
		
		
		// display the template
		Yunk::displayView($this->template,$this->arguments);
		 
	}
	
}

?>