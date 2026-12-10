<?php

class ToDoAjaxController extends YunkAjaxController 
{

	protected $toDo;
	protected $user;
	protected $lead;
	protected $client;

	public function __construct() {
	
		// get model
		$this->toDo = Yunk::getModel('ToDoData');
		$this->user = Yunk::getModel('UserData');
		$this->lead = Yunk::getModel('LeadData');
		$this->client = Yunk::getModel('ClientData');
		
	}

	public function add() {
	
		$userList = $this->user->searchUserByCompany($_SESSION['User']['CompanyID']);
	
		// add the to do item
		$toDoID = $this->toDo->addToDo(Yunk::getPostVar('UserID'),Yunk::getPostVar('ReminderDate'),Yunk::getPostVar('ToDoText'));
		
		$this->search();
	
	}
	
	public function addtoclient() {
	
		$userList = $this->user->searchUserByCompany($_SESSION['User']['CompanyID']);
	
		// add the to do item
		$toDoID = $this->toDo->addToDo(Yunk::getPostVar('UserID'),Yunk::getPostVar('ReminderDate'),Yunk::getPostVar('ToDoText'));
		
		$this->toDo->setInfo('ClientID',Yunk::getPostVar('ClientID'),$toDoID);
		
		// do the search
		$toDoList = $this->toDo->getToDoByClient(Yunk::getPostVar('ClientID'),Yunk::getPostVar('UserID'));

		// assign search results to template variables
		$this->arguments['toDoList'] = $toDoList;
		$this->arguments['userID'] = Yunk::getPostVar('UserID');
		$this->arguments['clientID'] = Yunk::getPostVar('ClientID');
		$this->arguments['coUserList'] = $userList;

		// set the template
		$this->template = "/core/back/viewclienttodolist.tpl";
		
		// display the template
		Yunk::displayView($this->template,$this->arguments);
	
	}
	
	public function addtolead() {
	
		$userList = $this->user->searchUserByCompany($_SESSION['User']['CompanyID']);
	
		// add the to do item
		$toDoID = $this->toDo->addToDo(Yunk::getPostVar('UserID'),Yunk::getPostVar('ReminderDate'),Yunk::getPostVar('ToDoText'));
		
		$this->toDo->setInfo('LeadID',Yunk::getPostVar('LeadID'),$toDoID);
		
		// do the search
		$toDoList = $this->toDo->getToDoByLead(Yunk::getPostVar('LeadID'),Yunk::getPostVar('UserID'));

		// assign search results to template variables
		$this->arguments['toDoList'] = $toDoList;
		$this->arguments['userID'] = Yunk::getPostVar('UserID');
		$this->arguments['leadID'] = Yunk::getPostVar('LeadID');
		$this->arguments['coUserList'] = $userList;

		// set the template
		$this->template = "/core/back/viewleadtodolist.tpl";
		
		// display the template
		Yunk::displayView($this->template,$this->arguments);
	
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
		echo $this->toDo->setInfoArray($updateArray,Yunk::getPostVar('ToDoID'));
		
	}
	
	public function done() {
	
		$userList = $this->user->searchUserByCompany($_SESSION['User']['CompanyID']);
		
		$this->toDo->markDone(Yunk::getPostVar('ToDoID'));
		
		$this->search();
		
	}
	
	public function clientdone() {
	
		$userList = $this->user->searchUserByCompany($_SESSION['User']['CompanyID']);
		
		$this->toDo->markDone(Yunk::getPostVar('ToDoID'));
		
		// do the search
		$toDoList = $this->toDo->getToDoByClient(Yunk::getPostVar('ClientID'),Yunk::getPostVar('UserID'));

		// assign search results to template variables
		$this->arguments['toDoList'] = $toDoList;
		$this->arguments['userID'] = Yunk::getPostVar('UserID');
		$this->arguments['leadID'] = Yunk::getPostVar('LeadID');
		$this->arguments['coUserList'] = $userList;

		// set the template
		$this->template = "/core/back/viewclienttodolist.tpl";
		
		// display the template
		Yunk::displayView($this->template,$this->arguments);
			
	}
	
	public function leaddone() {
	
		$userList = $this->user->searchUserByCompany($_SESSION['User']['CompanyID']);
		
		$this->toDo->markDone(Yunk::getPostVar('ToDoID'));
		
		// do the search
		$toDoList = $this->toDo->getToDoByLead(Yunk::getPostVar('LeadID'),Yunk::getPostVar('UserID'));

		// assign search results to template variables
		$this->arguments['toDoList'] = $toDoList;
		$this->arguments['userID'] = Yunk::getPostVar('UserID');
		$this->arguments['leadID'] = Yunk::getPostVar('LeadID');
		$this->arguments['coUserList'] = $userList;

		// set the template
		$this->template = "/core/back/viewleadtodolist.tpl";
		
		// display the template
		Yunk::displayView($this->template,$this->arguments);
			
	}
		
	public function search() {
	
		if (Yunk::getPostVar('Disposition') == NOTSET) {
			$disposition = 0;
		} else {
			$disposition = Yunk::getPostVar('Disposition');
		}
		
		$userList = $this->user->searchUserByCompany($_SESSION['User']['CompanyID']);
		
		// do the search
		$tempList = $this->toDo->getToDo(Yunk::getPostVar('UserID'));
		
		$toDoList = array();
		
		if ($disposition) {
			foreach ($tempList as $toDoItem) {
				
				if ($toDoItem['LeadID']) {
					$leadDisposition = $this->lead->getInfo('Disposition',$toDoItem['LeadID']);
					if ($leadDisposition == $disposition) {
						$toDoItem['LastModifiedDate'] = $this->lead->getInfo('LastModifiedDate',$toDoItem['LeadID']);
						
						$toDoItem['Disposition'] = $disposition;
						$toDoList[] = $toDoItem;
					}
				}
				
			}
		} else {
			foreach ($tempList as $toDoItem) {
				
				if ($toDoItem['LeadID']) {
					$leadDisposition = $this->lead->getInfo('Disposition',$toDoItem['LeadID']);
					
					$toDoItem['Disposition'] = $leadDisposition;
					$toDoItem['LastModifiedDate'] = $this->lead->getInfo('LastModifiedDate',$toDoItem['LeadID']);
					
					$toDoList[] = $toDoItem;
					
				} else {
					$toDoItem['Disposition'] = 0;
					$toDoItem['LastModifiedDate'] = '';
					$toDoList[] = $toDoItem;
				}
				
			}
			//$toDoList = $tempList;
		}

		// assign search results to template variables
		$this->arguments['toDoList'] = $toDoList;
		$this->arguments['coUserList'] = $userList;
		$this->arguments['disposition'] = $disposition;
		$this->arguments['toDoUserID'] = Yunk::getPostVar('UserID');

		// set the template
		$this->template = "/core/back/viewtodolist.tpl";
		
		// display the template
		Yunk::displayView($this->template,$this->arguments);
		
	}
	
	public function searchclient() {
	
		$userList = $this->user->searchUserByCompany($_SESSION['User']['CompanyID']);
		
		// do the search
		$toDoList = $this->toDo->getToDoByClient(Yunk::getPostVar('ClientID'),Yunk::getPostVar('UserID'));

		// assign search results to template variables
		$this->arguments['toDoList'] = $toDoList;
		$this->arguments['coUserList'] = $userList;

		// set the template
		$this->template = "/core/back/viewclienttodolist.tpl";
		
		// display the template
		Yunk::displayView($this->template,$this->arguments);
	
	}
	
	public function searchlead() {
	
		$userList = $this->user->searchUserByCompany($_SESSION['User']['CompanyID']);
		
		// do the search
		$toDoList = $this->toDo->getToDoByLead(Yunk::getPostVar('LeadID'),Yunk::getPostVar('UserID'));

		// assign search results to template variables
		$this->arguments['toDoList'] = $toDoList;
		$this->arguments['coUserList'] = $userList;

		// set the template
		$this->template = "/core/back/viewleadtodolist.tpl";
		
		// display the template
		Yunk::displayView($this->template,$this->arguments);
	
	}
	
}

?>