<?php

class SearchArticleAjaxController extends YunkAjaxController 
{

	protected $searchArticle;
	protected $feedListing;
	protected $feed;
	protected $user;

	public function __construct() {
	
		// get model
		$this->searchArticle = Yunk::getModel('SearchArticleData');
		$this->feedListing = Yunk::getModel('FeedListingData');
		$this->searchListing = Yunk::getModel('SearchListingData');
		$this->feed = Yunk::getModel('FeedData');
		$this->user = Yunk::getModel('UserData');
		
	}

	public function add() {

		$articleID = $this->searchArticle->add(Yunk::getPostVar('ListingID'),Yunk::getPostVar('UserID'),Yunk::getPostVar('ArticleTitle'),Yunk::getPostVar('ArticleText'));
		
		$_REQUEST['ArticleID'] = $articleID;
		
		if (Yunk::getRequestVar('IsAdmin') != NOTSET && Yunk::getPostVar('FeedImage') != NOTSET) {
			$this->searchArticle->setInfo('FeedImage',Yunk::getPostVar('FeedImage'),$articleID);
		} 
		
		if (isset($_REQUEST['submitbtn'])) {
			$checkRecord = $this->searchArticle->getInfoAll($articleID);
			$checkListingRecord = $this->searchListing->getInfoAll($checkRecord['SearchListingID']);
			switch ($_REQUEST['submitbtn']) {
				case 'save':
					//$this->searchArticle->setInfo('IsRejected',1,$articleID);
				break;
				case 'preview':
					// output javascript to redirect to page
					if ($checkListingRecord && $checkRecord['SearchListingID'] != 0) {
						echo '<script type="text/javascript">window.open("'.THEFULLURL.'Article/'.$checkListingRecord['DomainKey'].'/'.$checkRecord['DomainKey'].'/","_blank");</script>';
					} else {
						echo '<script type="text/javascript">window.open("'.THEFULLURL.'FeedItem/'.$checkRecord['DomainKey'].'/","_blank");</script>';
					}
					//$this->searchArticle->setInfo('IsRejected',1,$articleID);
				break;
				case 'publish':
					if ($checkRecord['ReviewedBy'] == 0) {
						$this->searchArticle->setInfo('IsRejected',0,$articleID);
					}
				break;
			}
		}
		
		$this->view();
	
	}
	
	public function edit() {
		
		$thePost = Yunk::getPost();
		//var_dump($_POST);
	
		// build update array based on post variables passed
		$updateArray = array();
		
		if ($thePost != NOTSET) {
			foreach ($thePost as $myKey => $myValue) {
				if (substr($myKey,0,4) == 'Edit') {
					$updateArray[substr($myKey,4)] = $myValue;	
				}
			}
		}
		
		if (isset($updateArray['ArticleTitle'])) {
			$updateArray['ArticleTitle'] = map_entities($updateArray['ArticleTitle']);	
		}
		
		if (isset($thePost['submitbtn'])) {
			$checkRecord = $this->searchArticle->getInfoAll(Yunk::getPostVar('SearchArticleID'));
			$checkListingRecord = $this->searchListing->getInfoAll($checkRecord['SearchListingID']);
			switch ($thePost['submitbtn']) {
				case 'save':
				
				break;
				case 'preview':
					// output javascript to redirect to page
					if ($checkListingRecord && $checkRecord['SearchListingID'] != 0) {
						echo '<script type="text/javascript">window.open("'.THEFULLURL.'Article/'.$checkListingRecord['DomainKey'].'/'.$checkRecord['DomainKey'].'/","_blank");</script>';
					} else {
						echo '<script type="text/javascript">window.open("'.THEFULLURL.'FeedItem/'.$checkRecord['DomainKey'].'/","_blank");</script>';
					}
				break;
				case 'publish':
					if ($checkRecord['ReviewedBy'] == 0) {
						$updateArray['IsRejected'] = 0;
					}
					$dkey = $this->searchArticle->redoDomainKey(Yunk::getPostVar('SearchArticleID'),$_POST['EditArticleTitle'],$checkRecord['SearchListingID']);
					$updateArray['DomainKey'] = $dkey;
				break;
				case 'applied':
					$updateArray['IsApplied'] = 1;
				break;
			}
		}

		// send array to object
		$this->searchArticle->setInfoArray($updateArray,Yunk::getPostVar('SearchArticleID'));
		
		$_REQUEST['ArticleID'] = Yunk::getPostVar('SearchArticleID');
		
		$this->view();
		
	}
		
	public function search() {
	
		$articleList = $this->searchArticle->getArticlesByListing(Yunk::getPostVar('ListingID'));
		
		
		// assign search results to template variables
		$this->arguments['articleList'] = $articleList;
		
		// set the template
		$this->template = "/core/back/viewsearcharticles.tpl";
		
		// display the template
		Yunk::displayView($this->template,$this->arguments);
		
	}
	
	public function searchadmin() {
		
		// do the search
		//$articleList = $this->searchArticle->getPendingArticles();
		
		if (isset($_REQUEST['SearchPending']) && $_REQUEST['SearchPending'] == 1) {
			if (isset($_REQUEST['AuthorID']) && $_REQUEST['AuthorID'] > 0) {
				$articleList = $this->searchArticle->searchAdminArticlesByAuthorPending(Yunk::getRequestVar('search'),Yunk::getRequestVar('AuthorID'));
			} else {
				$articleList = $this->searchArticle->searchAdminArticlesPending(Yunk::getRequestVar('search'));
			}
		} else {
			if (isset($_REQUEST['AuthorID']) && $_REQUEST['AuthorID'] > 0) {
				$articleList = $this->searchArticle->searchAdminArticlesByAuthor(Yunk::getRequestVar('search'),Yunk::getRequestVar('AuthorID'));
			} else {
				$articleList = $this->searchArticle->searchAdminArticles(Yunk::getRequestVar('search'));
			}
		}		
		
		$userList = $this->user->searchUserList('',0);
		$this->arguments['userList'] = $userList;

		// assign search results to template variables
		$this->arguments['articleList'] = $articleList;

		// set the template
		$this->template = "/core/back/viewsearcharticlesadmin.tpl";
		
		// display the template
		Yunk::displayView($this->template,$this->arguments);
		
	}
	
	public function searchadminpending() {
		
		// do the search
		$articleList = $this->searchArticle->getPendingArticles();
		
		$userList = $this->user->searchUserList('',0);
		
		$this->arguments['userList'] = $userList;

		// assign search results to template variables
		$this->arguments['articleList'] = $articleList;

		// set the template
		$this->template = "/core/back/viewsearcharticlesadmin.tpl";
		
		// display the template
		Yunk::displayView($this->template,$this->arguments);
		
	}
	
	public function searchadminapplied() {
		
		// do the search
		$articleList = $this->searchArticle->getAppliedArticles();
		
		$userList = $this->user->searchUserList('',0);
		
		$this->arguments['userList'] = $userList;

		// assign search results to template variables
		$this->arguments['articleList'] = $articleList;

		// set the template
		$this->template = "/core/back/viewsearcharticlesadmin.tpl";
		
		// display the template
		Yunk::displayView($this->template,$this->arguments);
		
	}
	
	public function searchadminreject() {
		
		// do the search
		$articleList = $this->searchArticle->getRejectedArticles();
		
		$userList = $this->user->searchUserList('',0);
		
		$this->arguments['userList'] = $userList;

		// assign search results to template variables
		$this->arguments['articleList'] = $articleList;

		// set the template
		$this->template = "/core/back/viewsearcharticlesadmin.tpl";
		
		// display the template
		Yunk::displayView($this->template,$this->arguments);
		
	}
	
	public function viewsearch() {
		
		// set the template
		$this->template = "/core/back/viewsearcharticles.tpl";
			
		// display the template
		Yunk::displayView($this->template,$this->arguments);
		
	}
	
	public function viewadd() {
		
		// set the template
		$this->template = "/core/back/viewarticleadd.tpl";
		$this->arguments['searchListingID'] = Yunk::getSessionUserVar('SearchListingID');
		
		// display the template
		Yunk::displayView($this->template,$this->arguments);
		
	}
	
	public function viewaddadmin() {
		
		// set the template
		$this->template = "/core/back/viewarticleaddadmin.tpl";
		$this->arguments['searchListingID'] = Yunk::getSessionUserVar('SearchListingID');
		
		// display the template
		Yunk::displayView($this->template,$this->arguments);
		
	}
	
	public function view() {
		$articleDetails = $this->searchArticle->getInfoAll(Yunk::getRequestVar('ArticleID'));
		
		$this->arguments['articleDetails'] = $articleDetails;
		
		$userList = $this->user->searchUserList('',0);
		
		$articleID = 0;
		$listingID = 0;
		$testimonialID = 0;
		$topicID = 0;
		
		$articleID = Yunk::getRequestVar('ArticleID');
		
		$feedListingList = $this->feedListing->getListByItem($articleID,$listingID,$testimonialID,$topicID);
		$feedList = $this->feed->getFeedList('Active');
		
		$listingList = $this->searchListing->getAllPremiumListings();
		
		$listingDetails = array();
		if ($articleDetails['SearchListingID'] != 0) {
			$listingDetails = $this->searchListing->getInfoAll($articleDetails['SearchListingID']);
		}

		// assign search results to template variables
		
		$this->arguments['feedListingCount'] = count($feedListingList);
		
		$this->arguments['feedListingList'] = $feedListingList;
		$this->arguments['listingType'] = 'ARTICLE';
		$this->arguments['articleID'] = $articleID;
		$this->arguments['topicID'] = $topicID;
		$this->arguments['testimonialID'] = $testimonialID;
		$this->arguments['listingID'] = $listingID;
		$this->arguments['feedList'] = $feedList;
		$this->arguments['userList'] = $userList;
		$this->arguments['listingList'] = $listingList;
		$this->arguments['listingDetails'] = $listingDetails;
		
		
		if (Yunk::getRequestVar('IsAdmin') != NOTSET) {
			// set the template
			$this->template = "/core/back/viewarticledetailsadmin.tpl";
		} else {
			// set the template
			$this->template = "/core/back/viewarticledetails.tpl";
		}
		
		// display the template
		Yunk::displayView($this->template,$this->arguments);
		 
	}
	
	public function delete() {
		
		if (Yunk::getRequestVar('DelPass') == 'DELETEARTICLE') {
			$this->searchArticle->deleteArticle(Yunk::getRequestVar('SearchArticleID'));
		
			echo 'Record Deleted';
		} else {
			echo 'Invalid Pass';
		}
		
	}
	
}

?>