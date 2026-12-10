<?php

class LeadNoteAjaxController extends YunkAjaxController 
{

	protected $leadNote;
	protected $lead;

	public function __construct() {
	
		// get model
		$this->leadNote = Yunk::getModel('LeadNoteData');
		$this->lead = Yunk::getModel('LeadData');
		
	}

	public function add() {
	
		// add the lead note
		$leadNoteID = $this->leadNote->addLeadNote(Yunk::getPostVar('LeadID'),Yunk::getPostVar('NoteText'),Yunk::getPostVar('EnteredBy'),Yunk::getPostVar('NoteType'));
		
		// do the search
		$leadNoteList = $this->leadNote->getLeadNotes(Yunk::getPostVar('LeadID'));
		$leadDetails = $this->lead->getInfoAll(Yunk::getPostVar('LeadID'));

		// assign search results to template variables
		$this->arguments['leadNoteList'] = $leadNoteList;
		$this->arguments['leadID'] = Yunk::getPostVar('LeadID');
		$this->arguments['leadDetails'] = $leadDetails;
		$this->arguments['userID'] = Yunk::getSessionUserVar('UserID');

		// set the template
		$this->template = "viewleadnotelist.tpl";
		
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
		echo $this->leadNote->setInfoArray($updateArray,Yunk::getPostVar('LeadNoteID'));
		
	}
		
	public function search() {
		
		// do the search
		$leadNoteList = $this->leadNote->getLeadNotes(Yunk::getPostVar('LeadID'));
		$leadDetails = $this->lead->getInfoAll(Yunk::getPostVar('LeadID'));

		// assign search results to template variables
		$this->arguments['leadNoteList'] = $leadNoteList;
		$this->arguments['leadID'] = Yunk::getPostVar('LeadID');
		$this->arguments['leadDetails'] = $leadDetails;
		$this->arguments['userID'] = Yunk::getSessionUserVar('UserID');

		// display the template
		$this->template = "viewleadnotelist.tpl";
		
		// display the template
		Yunk::displayView($this->template,$this->arguments);
		
	}
	
}

?>