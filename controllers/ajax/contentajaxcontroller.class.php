<?php

class ContentAjaxController extends YunkAjaxController 
{

	protected $content;
	protected $user;
	protected $company;

	public function __construct() {
	
		// get model
		$this->content = Yunk::getModel('ContentData');
		$this->user = Yunk::getModel('UserData');
		$this->company = Yunk::getModel('CompanyData');
		
	}

	public function add() {
	
		// add the company
		$contentID = $this->content->addContent(Yunk::getPostVar('CompanyID'),Yunk::getPostVar('AssignedTo'),Yunk::getPostVar('ContentType'),Yunk::getPostVar('ContentTitle'),Yunk::getPostVar('FrontEndURL'),Yunk::getPostVar('BackEndURL'),Yunk::getPostVar('Status'),Yunk::getPostVar('CompletedDate'),Yunk::getPostVar('IsSubmitted'),Yunk::getPostVar('ContentManagerNotes'),Yunk::getPostVar('ContentWriterNotes'));
		
		$_POST['ContentID'] = $contentID;
		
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
		echo $this->content->setInfoArray($updateArray,Yunk::getPostVar('ContentID'));
		
	}
	
	public function delete() {
		
		$this->content->deleteContent(Yunk::getPostVar('ContentID'));
		
		echo 1;
		
	}
		
	public function search() {
	
		$contentList = $this->content->searchContent(Yunk::getPostVar('SearchBy'),Yunk::getPostVar('SearchVal'),Yunk::getPostVar('SearchBy2'),Yunk::getPostVar('SearchVal2'),Yunk::getPostVar('LimitStart'),Yunk::getPostVar('LimitEnd'));
		
		if ($_SESSION['User']['CompanyID'] != 1 && !isset($_SESSION['User']['Permissions']['contentadmin'])) {
			$companyList = $this->company->getCompanyList();
		} else {
			$companyList = $this->company->getCompanyListAll();	
		}
		$userList = $this->user->searchUserByCompany($_SESSION['User']['CompanyID']);
		
		$_SESSION['ContentSearch']['SearchBy'] = Yunk::getPostVar('SearchBy');
		$_SESSION['ContentSearch']['SearchVal'] = Yunk::getPostVar('SearchVal');
		$_SESSION['ContentSearch']['SearchBy2'] = Yunk::getPostVar('SearchBy2');
		$_SESSION['ContentSearch']['SearchVal2'] = Yunk::getPostVar('SearchVal2');
		$_SESSION['ContentSearch']['LimitStart'] = Yunk::getPostVar('LimitStart');
		$_SESSION['ContentSearch']['LimitEnd'] = Yunk::getPostVar('LimitEnd');
		
		if (Yunk::getPostVar('LimitStart') < 1) {
			$prevLimit = 0;
		} else {
			$prevLimit = Yunk::getPostVar('LimitStart') - 20;
		}
		$nextLimit = Yunk::getPostVar('LimitStart') + 20;
		
		// assign search results to template variable
		$this->arguments['contentList'] = $contentList;
		$this->arguments['searchBy'] = Yunk::getPostVar('SearchBy');
		$this->arguments['searchVal'] = Yunk::getPostVar('SearchVal');
		$this->arguments['searchBy2'] = Yunk::getPostVar('SearchBy2');
		$this->arguments['searchVal2'] = Yunk::getPostVar('SearchVal2');
		$this->arguments['limitStart'] = Yunk::getPostVar('LimitStart');
		$this->arguments['limitEnd'] = Yunk::getPostVar('LimitEnd');
		$this->arguments['prevLimit'] = $prevLimit;
		$this->arguments['nextLimit'] = $nextLimit;
		$this->arguments['companyList'] = $companyList;
		$this->arguments['userList'] = $userList;
		$pageNum  = $nextLimit / 20;
		$this->arguments['pageNum'] = $pageNum;
		
		$this->arguments['OrderBy'] = $_SESSION['ContentSearch']['OrderBy'];
		$this->arguments['TheOrder'] = $_SESSION['ContentSearch']['TheOrder'];
		
		// set the template
		$this->template = "/core/back/viewcontentlist.tpl";
		
		// display the template
		Yunk::displayView($this->template,$this->arguments);
		
	}
	
	public function viewadd() {
	
		if ($_SESSION['User']['CompanyID'] != 1 && !isset($_SESSION['User']['Permissions']['contentadmin'])) {
			$companyList = $this->company->getCompanyList();
		} else {
			$companyList = $this->company->getCompanyListAll();	
		}
	
		$userList = $this->user->searchUserByCompany($_SESSION['User']['CompanyID']);
		
		$this->arguments['companyList'] = $companyList;
		$this->arguments['userList'] = $userList;
		
		$this->template = "/core/back/viewcontentadd.tpl";
		
		// display the template
		Yunk::displayView($this->template,$this->arguments);
	}
	
	public function view() {
		
		// get client information
		$contentDetails = $this->content->getInfoAll(Yunk::getPostVar('ContentID'));
		if ($_SESSION['User']['CompanyID'] != 1 && !isset($_SESSION['User']['Permissions']['contentadmin'])) {
			$companyList = $this->company->getCompanyList();
		} else {
			$companyList = $this->company->getCompanyListAll();	
		}
		$userList = $this->user->searchUserByCompany($_SESSION['User']['CompanyID']);

		// assign client info to template variable
		$this->arguments['contentDetails'] = $contentDetails;
		$this->arguments['companyList'] = $companyList;
		$this->arguments['userList'] = $userList;

		// set the template
		$this->template = "/core/back/viewcontent.tpl";
		
		// display the template
		Yunk::displayView($this->template,$this->arguments);
		
	}
	
}

?>