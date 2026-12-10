<?php

class ClientNoteAjaxController extends YunkAjaxController 
{

	protected $clientNote;
	protected $client;

	public function __construct() {
	
		// get model
		$this->clientNote = Yunk::getModel('ClientNoteData');
		$this->client = Yunk::getModel('ClientData');
		
	}

	public function add() {
	
		// add the client note
		$clientNoteID = $this->clientNote->addClientNote(Yunk::getPostVar('ClientID'),Yunk::getPostVar('NoteText'),Yunk::getPostVar('EnteredBy'),Yunk::getPostVar('NoteType'));
		
		// do the search
		$clientNoteList = $this->clientNote->getClientNotes(Yunk::getPostVar('ClientID'));
		$clientDetails = $this->client->getInfoAll(Yunk::getPostVar('ClientID'));

		// assign search results to template variables
		$this->arguments['clientNoteList'] = $clientNoteList;
		$this->arguments['clientDetails'] = $clientDetails;
		$this->arguments['clientID'] = Yunk::getPostVar('ClientID');
		$this->arguments['userID'] = Yunk::getSessionUserVar('UserID');

		// set the template
		$this->template = "/core/back/viewclientnotelist.tpl";
		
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
		echo $this->clientNote->setInfoArray($updateArray,Yunk::getPostVar('ClientNoteID'));
		
	}
		
	public function search() {
		
		// do the search
		$clientNoteList = $this->clientNote->getClientNotes(Yunk::getPostVar('ClientID'));
		$clientDetails = $this->client->getInfoAll(Yunk::getPostVar('ClientID'));

		// assign search results to template variables
		$this->arguments['clientNoteList'] = $clientNoteList;
		$this->arguments['clientDetails'] = $clientDetails;
		$this->arguments['clientID'] = Yunk::getPostVar('ClientID');
		$this->arguments['userID'] = Yunk::getSessionUserVar('UserID');

		// display the template
		$this->template = "/core/back/viewclientnotelist.tpl";
		
		// display the template
		Yunk::displayView($this->template,$this->arguments);
		
	}
	
}

?>