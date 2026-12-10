<?php

class NoteTypeAjaxController extends YunkAjaxController 
{

	protected $noteType;

	public function __construct() {
	
		// get model
		$this->noteType = Yunk::getModel('NoteTypeData');
		
	}

	public function add() {
	
		// add the note type
		$noteTypeID = $this->noteType->addNoteType(Yunk::getPostVar('NoteTypeDesc'));
		
		// return note type id
		echo $noteTypeID;
	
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
		echo $this->noteType->setInfoArray($updateArray,Yunk::getPostVar('NoteTypeID'));
		
	}
		
	public function search() {
	
		// do the search
		$noteTypeList = $this->noteType->getNoteTypeList();
		
		// assign search results to template variable
		$this->arguments['noteTypeList'] = $noteTypeList;
		
		// set the template
		$this->template = "viewnotetypelist.tpl";
		
		// display the template
		Yunk::displayView($this->template,$this->arguments);
		
	}
	
}

?>