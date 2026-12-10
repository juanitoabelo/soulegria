<?php

class ClientAjaxController extends YunkAjaxController 
{

	protected $client;
	protected $clientInvoice;
	protected $clientActivity;
	protected $clientCampaign;
	protected $clientField;
	protected $clientNote;
	protected $clientPayment;
	protected $campaign;
	protected $product;
	protected $publisher;
	protected $company;
	protected $toDo;
	protected $user;

	public function __construct() {
	
		// get model
		$this->client = Yunk::getModel('ClientData');
		$this->clientInvoice = Yunk::getModel('ClientInvoiceData');
		$this->clientActivity = Yunk::getModel('ClientActivityData');
		$this->clientCampaign = Yunk::getModel('ClientCampaignData');
		$this->clientField = Yunk::getModel('ClientFieldData');
		$this->clientNote = Yunk::getModel('ClientNoteData');
		$this->clientPayment = Yunk::getModel('ClientPaymentData');
		$this->campaign = Yunk::getModel('CampaignData');
		$this->product = Yunk::getModel('ProductData');
		$this->publisher = Yunk::getModel('PublisherData');
		$this->company = Yunk::getModel('CompanyData');
		$this->toDo = Yunk::getModel('ToDoData');
		$this->user = Yunk::getModel('UserData');
		
	}

	public function add() {
	
		// add the client
		$clientID = $this->client->addClient(Yunk::getPostVar('FirstName'),Yunk::getPostVar('LastName'),Yunk::getPostVar('EmailAddress'),Yunk::getPostVar('ProductID'));
		
		// return the client id
		echo $clientID;
	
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
		echo $this->client->setInfoArray($updateArray,Yunk::getPostVar('ClientID'));
		
	}
		
	public function search() {
	
		// get product list
		$productList = $this->product->getProductList();
		$publisherList = $this->publisher->getPublisherList();
		
	
		// do the search
		$clientList = $this->client->searchClientListSales(Yunk::getPostVar('SearchVal'),Yunk::getPostVar('SearchBy'),Yunk::getPostVar('SearchVal2'),Yunk::getPostVar('SearchBy2'),Yunk::getPostVar('SearchVal3'),Yunk::getPostVar('SearchBy3'),Yunk::getPostVar('CompanyID'));
		
		

		// assign search results to template variables
		$this->arguments['clientList'] = $clientList;
		$this->arguments['productList'] = $productList;
		$this->arguments['publisherList'] = $publisherList;

		// display the template
		$this->template = "/core/back/viewclientlist.tpl";
		
		// display the template
		Yunk::displayView($this->template,$this->arguments);
		
	}
	
	public function view() {
		
		// get client information
		$clientDetails = $this->client->getInfoAll(Yunk::getPostVar('ClientID'));
		$clientInvoiceList = $this->clientInvoice->getClientInvoiceList(Yunk::getPostVar('ClientID'));
		$clientActivityList = $this->clientActivity->getClientActivity(Yunk::getPostVar('ClientID'));
		$clientCampaignList = $this->clientCampaign->getClientCampaignList(Yunk::getPostVar('ClientID'));
		$clientFieldList = $this->clientField->getClientFieldListAll(Yunk::getPostVar('ClientID'));
		$clientNoteList = $this->clientNote->getClientNotes(Yunk::getPostVar('ClientID'));
		$clientPaymentRecord = $this->clientPayment->getClientPaymentRecord(Yunk::getPostVar('ClientID'));
		$referCompanyName = $this->company->getInfo('CompanyName',$clientDetails['ReferCompanyID']);
		$toDoList = $this->toDo->getToDoByClient(Yunk::getPostVar('ClientID'),Yunk::getSessionUserVar('UserID'));
		
		if ($_SESSION['User']['Permissions']['allcompanies'] == 1) {
			$userList = $this->user->searchUserList('',0);
		} else {
			$userList = $this->user->searchUserByCompany($_SESSION['User']['CompanyID']);
		}
		
		//$userList = $this->user->searchUserByCompany($_SESSION['User']['CompanyID']);
		if ($clientDetails['CSUserID'] != '' && $clientDetails['CSUserID'] != 0) {
			$userList[] = $this->user->getInfoAll($clientDetails['CSUserID']);
		}
 		
		// get campaign list for drop down
		$campaignList = $this->campaign->getCampaignList();

		// assign client info to template variable
		$this->arguments['clientDetails'] = $clientDetails;
		$this->arguments['clientInvoiceList'] = $clientInvoiceList;
		$this->arguments['clientActivityList'] = $clientActivityList;
		$this->arguments['clientCampaignList'] = $clientCampaignList;
		$this->arguments['clientFieldList'] = $clientFieldList;
		$this->arguments['clientNoteList'] = $clientNoteList;
		$this->arguments['clientPaymentRecord'] = $clientPaymentRecord;
		$this->arguments['campaignList'] = $campaignList;
		$this->arguments['referCompanyName'] = $referCompanyName;
		$this->arguments['toDoList'] = $toDoList;
		$this->arguments['clientID'] = Yunk::getPostVar('ClientID');
		$this->arguments['userID'] = Yunk::getSessionUserVar('UserID');
		
		$this->arguments['coUserList'] = $userList;

		// set the template
		$this->template = "/core/back/viewclient.tpl";
		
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
		
		$this->template = "/core/back/viewclientadd.tpl";
		
		// display the template
		Yunk::displayView($this->template,$this->arguments);
	}
	
	public function viewtelesale() {
		
		// get client information
		$clientDetails = $this->client->getInfoAll(Yunk::getPostVar('ClientID'));
		$clientPaymentRecord = $this->clientPayment->getClientPaymentRecord(Yunk::getPostVar('ClientID'));

		// assign client info to template variable		
		$this->arguments['clientDetails'] = $clientDetails;
		$this->arguments['clientPaymentRecord'] = $clientPaymentRecord;

		// display the template
		$this->template = "/core/back/viewtelesaleform.tpl";
		
		// display the template
		Yunk::displayView($this->template,$this->arguments);
		
	}
	
}

?>