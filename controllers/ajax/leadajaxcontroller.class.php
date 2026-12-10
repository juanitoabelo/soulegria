<?php	 	

class LeadAjaxController extends YunkAjaxController 
{

	protected $lead;
	protected $leadField;
	protected $leadNote;
	protected $campaign;
	protected $product;
	protected $publisher;
	protected $company;
	protected $companyType;
	protected $toDo;
	protected $user;

	public function __construct() {
	
		// get model
		$this->lead = Yunk::getModel('LeadData');
		$this->leadField = Yunk::getModel('LeadFieldData');
		$this->leadNote = Yunk::getModel('LeadNoteData');
		$this->campaign = Yunk::getModel('CampaignData');
		$this->product = Yunk::getModel('ProductData');
		$this->publisher = Yunk::getModel('PublisherData');
		$this->company = Yunk::getModel('CompanyData');
		$this->companyType = Yunk::getModel('CompanyTypeData');
		$this->toDo = Yunk::getModel('ToDoData');
		$this->user = Yunk::getModel('UserData');
		
	}

	public function add() {
	
		// add the lead
		$leadID = $this->lead->addLead(Yunk::getPostVar('FirstName'),Yunk::getPostVar('LastName'),Yunk::getPostVar('EmailAddress'),Yunk::getPostVar('ProductID'));
		
		// return the client id
		echo $leadID;
	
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
		
		// check to see if we need to add a todo item 
		if (isset($updateArray['CSUserID']) && $updateArray['CSUserID'] != 0) {
			$csUserID = $this->lead->getInfo('CSUserID',Yunk::getPostVar('LeadID'));
			if ($csUserID != $updateArray['CSUserID']) {
				$toDo = Yunk::getModel('ToDoData');	
				$myDate = Yunk::getObject('Date');
			
				$reminderDate = $myDate->formatFromString(FMT_DATEMYSQL,'+1 day');
				
				$toDo->addLeadToDo($updateArray['CSUserID'],$reminderDate,'Follow up with '.$updateArray['FirstName'].' '.$updateArray['LastName'],Yunk::getPostVar('LeadID'));	
			}
		}
		if (isset($updateArray['CloseUserID']) && $updateArray['CloseUserID'] != 0) {
			$closeUserID = $this->lead->getInfo('CloseUserID',Yunk::getPostVar('LeadID'));
			if ($closeUserID != $updateArray['CloseUserID']) {
				$toDo = Yunk::getModel('ToDoData');	
				$myDate = Yunk::getObject('Date');
			
				$reminderDate = $myDate->formatFromString(FMT_DATEMYSQL,'+1 day');
				
				$toDo->addLeadToDo($updateArray['CloseUserID'],$reminderDate,'Follow up with '.$updateArray['FirstName'].' '.$updateArray['LastName'],Yunk::getPostVar('LeadID'));	
			}
		}
		
		// send array to object
		echo $this->lead->setInfoArray($updateArray,Yunk::getPostVar('LeadID'));
		
	}
		
	public function search() {
	
		// get product list
		$productList = $this->product->getProductList();
		$publisherList = $this->publisher->getPublisherList();
	
		// do the search
		$leadList = $this->lead->searchLeadList(Yunk::getPostVar('SearchVal'),Yunk::getPostVar('SearchBy'),Yunk::getPostVar('SearchVal2'),Yunk::getPostVar('SearchBy2'),Yunk::getPostVar('SearchVal3'),Yunk::getPostVar('SearchBy3'),Yunk::getPostVar('CompanyID'));

		// assign search results to template variables
		$this->arguments['leadList'] = $leadList;
		$this->arguments['productList'] = $productList;
		$this->arguments['publisherList'] = $publisherList;

		// display the template
		$this->template = "/core/back/viewleadlist.tpl";
		
		// display the template
		Yunk::displayView($this->template,$this->arguments);
		
	}
	
	public function searchnorep() {
	
		// get product list
		$productList = $this->product->getProductList();
		$publisherList = $this->publisher->getPublisherList();
	
		// do the search
		$leadList = $this->lead->searchLeadsNoRep(Yunk::getPostVar('CompanyID'));

		// assign search results to template variables
		$this->arguments['leadList'] = $leadList;
		$this->arguments['productList'] = $productList;
		$this->arguments['publisherList'] = $publisherList;

		// display the template
		$this->template = "/core/back/viewleadlist.tpl";
		
		// display the template
		Yunk::displayView($this->template,$this->arguments);
		
	}
	
	public function view() {
		
		// get lead information
		$leadDetails = $this->lead->getInfoAll(Yunk::getPostVar('LeadID'));
		$leadFieldList = $this->leadField->getLeadFieldListAll(Yunk::getPostVar('LeadID'));
		$leadNoteList = $this->leadNote->getLeadNotes(Yunk::getPostVar('LeadID'));
		$referCompanyName = $this->company->getInfo('CompanyName',$leadDetails['ReferCompanyID']);
		$toDoList = $this->toDo->getToDoByLead(Yunk::getPostVar('LeadID'),Yunk::getSessionUserVar('UserID'));
		
		
		if ($_SESSION['User']['Permissions']['allcompanies'] == 1) {
			$userList = $this->user->searchUserList('',0);
		} else {
			$userList = $this->user->searchUserByCompany($_SESSION['User']['CompanyID']);
		}
		//$userList = $this->user->searchUserByCompany($_SESSION['User']['CompanyID']);
		
		if ($leadDetails['CSUserID'] != '' && $leadDetails['CSUserID'] != 0) {
			$userList[] = $this->user->getInfoAll($leadDetails['CSUserID']);
		}
		
		// get campaign list for drop down
		$campaignList = $this->campaign->getCampaignListByProduct($leadDetails['ProductID']);

		// assign client info to template variable
		$this->arguments['leadDetails'] = $leadDetails;
		$this->arguments['leadFieldList'] = $leadFieldList;
		$this->arguments['leadNoteList'] = $leadNoteList;
		$this->arguments['campaignList'] = $campaignList;
		$this->arguments['referCompanyName'] = $referCompanyName;
		$this->arguments['toDoList'] = $toDoList;
		$this->arguments['leadID'] = Yunk::getPostVar('LeadID');
		$this->arguments['userID'] = Yunk::getSessionUserVar('UserID');
		
		$this->arguments['coUserList'] = $userList;

		// set the template
		$this->template = "/core/back/viewlead.tpl";
		
		// display the template
		Yunk::displayView($this->template,$this->arguments);
		
	}
	
	public function viewfromtodo() {
	
		$this->toDo->setInfo('IsRead',1,Yunk::getPostVar('ToDoID'));
		
		// get lead information
		$leadDetails = $this->lead->getInfoAll(Yunk::getPostVar('LeadID'));
		$leadFieldList = $this->leadField->getLeadFieldListAll(Yunk::getPostVar('LeadID'));
		$leadNoteList = $this->leadNote->getLeadNotes(Yunk::getPostVar('LeadID'));
		$referCompanyName = $this->company->getInfo('CompanyName',$leadDetails['ReferCompanyID']);
		$toDoList = $this->toDo->getToDoByLead(Yunk::getPostVar('LeadID'),Yunk::getSessionUserVar('UserID'));
		
		if ($_SESSION['User']['Permissions']['allcompanies'] == 1) {
			$userList = $this->user->searchUserList('',0);
		} else {
			$userList = $this->user->searchUserByCompany($_SESSION['User']['CompanyID']);
		}
		//$userList = $this->user->searchUserByCompany($_SESSION['User']['CompanyID']);
		
		if ($leadDetails['CSUserID'] != '' && $leadDetails['CSUserID'] != 0) {
			$userList[] = $this->user->getInfoAll($leadDetails['CSUserID']);
		}
		
		// get campaign list for drop down
		$campaignList = $this->campaign->getCampaignListByProduct($leadDetails['ProductID']);

		// assign client info to template variable
		$this->arguments['leadDetails'] = $leadDetails;
		$this->arguments['leadFieldList'] = $leadFieldList;
		$this->arguments['leadNoteList'] = $leadNoteList;
		$this->arguments['campaignList'] = $campaignList;
		$this->arguments['referCompanyName'] = $referCompanyName;
		$this->arguments['toDoList'] = $toDoList;
		$this->arguments['leadID'] = Yunk::getPostVar('LeadID');
		$this->arguments['userID'] = Yunk::getSessionUserVar('UserID');
		
		$this->arguments['coUserList'] = $userList;

		// set the template
		$this->template = "/core/back/viewlead.tpl";
		
		// display the template
		Yunk::displayView($this->template,$this->arguments);
		
	}
	
	public function viewadd() {
		$campaignList = $this->campaign->getCampaignList();
		
		//$userList = $this->user->searchUserByCompany($_SESSION['User']['CompanyID']);
		if ($_SESSION['User']['Permissions']['allcompanies'] == 1) {
			$userList = $this->user->searchUserList('',0);
		} else {
			$userList = $this->user->searchUserByCompany($_SESSION['User']['CompanyID']);
		}
		
		$this->arguments['campaignList'] = $campaignList;
		$this->arguments['IPAddress'] = $_SERVER['REMOTE_ADDR'];
		
		$this->arguments['coUserList'] = $userList;
		
		$this->template = "/core/back/viewleadadd.tpl";
		
		// display the template
		Yunk::displayView($this->template,$this->arguments);
	}
	
	public function viewaddmedicaid() {
		$campaignList = $this->campaign->getCampaignList();
		
		//$userList = $this->user->searchUserByCompany($_SESSION['User']['CompanyID']);
		if ($_SESSION['User']['Permissions']['allcompanies'] == 1) {
			$userList = $this->user->searchUserList('',0);
		} else {
			$userList = $this->user->searchUserByCompany($_SESSION['User']['CompanyID']);
		}
		
		$this->arguments['campaignList'] = $campaignList;
		$this->arguments['IPAddress'] = $_SERVER['REMOTE_ADDR'];
		
		$this->arguments['coUserList'] = $userList;
		
		$this->template = "/core/back/viewleadaddmedicaid.tpl";
		
		// display the template
		Yunk::displayView($this->template,$this->arguments);
	}
	
	public function viewrefer() {
	
		$leadID = Yunk::getPostVar('LeadID');
		
		if ($leadID == 0) {
			echo 'No Lead To Send';
			die();
		}
	
		$companyTypeList = $this->companyType->getCompanyTypeList();
		
		$this->arguments['companyTypeList'] = $companyTypeList;
		$this->arguments['leadID'] = $leadID;
	
		$this->template = "/core/back/viewleadrefer.tpl";
		
		// display the template
		Yunk::displayView($this->template,$this->arguments);
	
	}
	
	public function viewconvert() {
	
		$leadID = Yunk::getPostVar('LeadID');
		
		if ($leadID == 0) {
			echo 'No Lead To Convert';
			die();
		}
		
		$campaignList = $this->campaign->getCampaignList();
		$leadDetails = $this->lead->getInfoAll(Yunk::getPostVar('LeadID'));
		
		$this->arguments['campaignList'] = $campaignList;
		$this->arguments['IPAddress'] = $_SERVER['REMOTE_ADDR'];
		$this->arguments['leadID'] = $leadID;
		$this->arguments['leadDetails'] = $leadDetails;
		
		$this->template = "/core/back/viewleadconvert.tpl";
		
		// display the template
		Yunk::displayView($this->template,$this->arguments);
	
	}
	
	public function getrefercompanybytype() {
		
		$companyList = $this->company->getReferCompanyList(Yunk::getPostVar('CompanyType'),Yunk::getSessionUserVar('CompanyID'));
		
		$this->arguments['companyList'] = $companyList;
		
		$this->template = '/core/back/viewrefercolist.tpl';
		
		// display the template
		Yunk::displayView($this->template,$this->arguments);
		
	}
	
	public function dorefer() {
	
		// get lead information
		$leadDetails = $this->lead->getInfoAll(Yunk::getPostVar('LeadID'));
		$leadFieldList = $this->leadField->getLeadFieldList(Yunk::getPostVar('LeadID'));
		$leadNoteList = $this->leadNote->getLeadNotes(Yunk::getPostVar('LeadID'));
		
		//$userList = $this->user->searchUserByCompany($_SESSION['User']['CompanyID']);
		if ($_SESSION['User']['Permissions']['allcompanies'] == 1) {
			$userList = $this->user->searchUserList('',0);
		} else {
			$userList = $this->user->searchUserByCompany($_SESSION['User']['CompanyID']);
		}
		
		if ($leadDetails['CSUserID'] != '' && $leadDetails['CSUserID'] != 0) {
			$userList[] = $this->user->getInfoAll($leadDetails['CSUserID']);
		}
		
		$companyID = Yunk::getPostVar('CompanyID');
		
		// get default program id from company?
		$productID = 0;
	
		// add the lead
		$leadID = $this->lead->addLead($leadDetails['FirstName'],$leadDetails['LastName'],$leadDetails['EmailAddress'],Yunk::getPostVar('ProductID'));
		
		$updateArray = array();
		
		// edit lead details
		foreach ($leadDetails as $fieldName => $fieldValue) {
			if ($fieldName != 'LeadID' && $fieldName != 'ReferCompanyID' && $fieldName != 'CompanyID') {
				$updateArray[$fieldName] = $fieldValue;
			}
		}
		
		// move lead notes
		foreach ($leadNoteList as $myNote) {
			$leadNoteID = $this->leadNote->addLeadNote($leadID,$myNote['NoteText'],$myNote['EnteredBy'],$myNote['NoteType']);		
		}
		
		// do the search
		$leadNoteList = $this->leadNote->getLeadNotes($leadID);
		
		// move lead fields
		foreach ($leadFieldList as $myField) {
			$leadFieldID = $this->leadField->addLeadField($leadID,$myField['FieldID'],$myField['FieldValue']);
		}
		
		$leadFieldList = $this->leadField->getLeadFieldList($leadID);
		
		// mark new company
		$updateArray['CompanyID'] = Yunk::getPostVar('CompanyID');
		
		// mark refer company
		$updateArray['ReferCompanyID'] = $leadDetails['CompanyID'];
		
		$this->lead->setInfoArray($updateArray,$leadID);
		
		$this->lead->setInfo('Status','Referred',Yunk::getPostVar('LeadID'));
		
		// get other lead info
		$referCompanyName = $this->company->getInfo('CompanyName',$leadDetails['ReferCompanyID']);
		
		// get campaign list for drop down
		$campaignList = $this->campaign->getCampaignListByProduct($leadDetails['ProductID']);

		// assign client info to template variable
		$this->arguments['leadDetails'] = $leadDetails;
		$this->arguments['leadFieldList'] = $leadFieldList;
		$this->arguments['leadNoteList'] = $leadNoteList;
		$this->arguments['campaignList'] = $campaignList;
		$this->arguments['referCompanyName'] = $referCompanyName;
		
		$this->arguments['coUserList'] = $userList;

		// set the template
		$this->template = "/core/back/viewlead.tpl";
		
		// display the template
		Yunk::displayView($this->template,$this->arguments);
		
	
	}
	
}

?>