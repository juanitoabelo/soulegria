<?php

class PageAjaxController extends YunkAjaxController 
{

	protected $page;
	protected $pageSlider;
	protected $user;

	public function __construct() {
	
		// get model
		$this->page = Yunk::getModel('PageData');
		$this->pageSlider = Yunk::getModel('PageSliderData');
		$this->user = Yunk::getModel('UserData');
		
	}

	public function add() {

		if (isset($_POST['OtherTags'])) {
			$_POST['OtherTags'] = str_ireplace('<p>', '', $_POST['OtherTags']);
			$_POST['OtherTags'] = str_ireplace('</p>', '', $_POST['OtherTags']);
		}

		$pageID = $this->page->add(Yunk::getPostVar('PageTitle'),Yunk::getSessionUserVar('UserID'),Yunk::getPostVar('MetaDesc'),Yunk::getPostVar('OtherTags'),Yunk::getPostVar('PageHTML'),'Active');
		
		$_REQUEST['PageID'] = $pageID;
		$_POST['PageID'] = $pageID;
		
		if (Yunk::getPostVar('EditHeadImage') != NOTSET && Yunk::getPostVar('EditHeadImage') != '') {
			$this->page->setInfo('HeadImage',Yunk::getPostVar('EditHeadImage'),$pageID);
		}
		
		$this->view();
	
	}
	
	public function addslider() {

		$pageSliderID = $this->pageSlider->add(Yunk::getPostVar('PageID'), Yunk::getPostVar('SliderType'), Yunk::getPostVar('ImageSrc'), Yunk::getPostVar('ImageTitle'), Yunk::getPostVar('ImageSub'), Yunk::getPostVar('ImageLink'), Yunk::getPostVar('ImageSort'));
		
		$_REQUEST['PageSliderID'] = $pageSliderID;
		$_POST['PageSliderID'] = $pageSliderID;
		
		$this->viewSlider();
	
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
		
		if (isset($updateArray['PageTitle'])) {
			$updateArray['PageTitle'] = map_entities($updateArray['PageTitle']);	
		}
		if (isset($updateArray['MetaDesc'])) {
			$updateArray['MetaDesc'] = map_entities($updateArray['MetaDesc']);	
		}
		if (isset($updateArray['OtherTags'])) {
			$updateArray['OtherTags'] = str_ireplace('<p>', '', $updateArray['OtherTags']);
			$updateArray['OtherTags'] = str_ireplace('</p>', '', $updateArray['OtherTags']);
		}

		// send array to object
		$this->page->setInfoArray($updateArray,Yunk::getPostVar('PageID'));
		
		$_REQUEST['PageID'] = Yunk::getPostVar('PageID');
		
		$this->view();
		
	}
	
	public function editSlider() {
		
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
		$this->pageSlider->setInfoArray($updateArray,Yunk::getPostVar('PageSliderID'));
		
		$_REQUEST['PageSliderID'] = Yunk::getPostVar('PageSliderID');
		
		$this->viewSlider();
		
	}
		
	public function search() {
	
		$pageList = $this->page->getPagesByStatus(Yunk::getPostVar('Status'));
		$userList = $this->user->searchUserList('',0);
		
		// assign search results to template variables
		$this->arguments['pageList'] = $pageList;
		$this->arguments['userList'] = $userList;
		
		// set the template
		$this->template = "/core/back/viewpagelist.tpl";
		
		// display the template
		Yunk::displayView($this->template,$this->arguments);
		
	}
	
	public function viewadd() {
		
		// set the template
		$this->template = "/core/back/viewpageadd.tpl";
		
		// display the template
		Yunk::displayView($this->template,$this->arguments);
		
	}

	public function view() {
		
		$pageDetails = $this->page->getInfoAll(Yunk::getRequestVar('PageID'));
		
		$this->arguments['pageDetails'] = $pageDetails;
		
		$userList = $this->user->searchUserList('',0);
		
		$pageID = 0;
		
		$pageID = Yunk::getRequestVar('PageID');
		
		$_SESSION['BuildPageID'] = $pageID;
		
		$sliderList = $this->pageSlider->getSlidersByPage($pageID);
		
		// assign search results to template variables
		$this->arguments['pageID'] = $pageID;
		$this->arguments['userList'] = $userList;
		$this->arguments['sliderList'] = $sliderList;
		
		// set the template
		$this->template = "/core/back/viewpagedetails.tpl";
		
		// display the template
		Yunk::displayView($this->template,$this->arguments);
		 
	}
	
	public function viewSlider() {
		
		$pageSliderDetails = $this->pageSlider->getInfoAll(Yunk::getRequestVar('PageSliderID'));
		
		$this->arguments['pageSliderDetails'] = $pageSliderDetails;
		
		$pageSliderID = Yunk::getRequestVar('PageSliderID');
		
		// assign search results to template variables
		$this->arguments['pageSliderID'] = $pageSliderID;
		
		// set the template
		$this->template = "/core/back/viewpagesliderdetails.tpl";
		
		// display the template
		Yunk::displayView($this->template,$this->arguments);
		 
	}
	
	public function delete() {
		
		if (Yunk::getRequestVar('DelPass') == 'DELETEPAGE') {
			$this->page->deletePage(Yunk::getRequestVar('PageID'));
		
			echo 'Record Deleted';
		} else {
			echo 'Invalid Pass';
		}
		
	}
	
	public function deleteSlider() {
		
		if (Yunk::getRequestVar('DelPass') == 'DELETEPAGESLIDER') {
			$this->pageSlider->deleteSlider(Yunk::getRequestVar('PageSliderID'));
		
			echo 'Record Deleted';
		} else {
			echo 'Invalid Pass';
		}
		
	}
	
}

?>