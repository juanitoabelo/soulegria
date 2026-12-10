<?php

class ClientFieldAjaxController extends YunkAjaxController 
{

	protected $clientField;

	public function __construct() {
	
		// get model
		$this->clientField = Yunk::getModel('ClientFieldData');
		
	}

	public function add() {
	
		// add the client field item
		$clientFieldID = $this->clientField->addClientField(Yunk::getPostVar('ClientID'),Yunk::getPostVar('FieldID'),Yunk::getPostVar('FieldValue'));
		
		// return the client field id
		echo $clientFieldID;
	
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
		echo $this->clientField->setInfoArray($updateArray,Yunk::getPostVar('ClientFieldID'));
		
	}
	
	public function editmulti() {
		
		$fieldList = $this->clientField->getClientFieldList(Yunk::getPostVar('ClientID'));
		foreach ($fieldList as $myField) {
			if (Yunk::getPostVar('Edit'.$myField['ClientFieldID']) != NOTSET) {
				$this->clientField->setInfo('FieldValue',Yunk::getPostVar('Edit'.$myField['ClientFieldID']),$myField['ClientFieldID']);
			}
		}
		
		echo 1;
		
	}
	
	public function remove() {
	
		// remove the field
		$this->clientField->removeClientField(Yunk::getPostVar('ClientFieldID'));
		
		echo 1;

	}
		
	public function search() {
	
		$clientDetails['ClientID'] = Yunk::getPostVar('ClientID');
	
		// do the search
		$clientFieldList = $this->clientField->getClientFieldList(Yunk::getPostVar('ClientID'));

		// assign search results to template variables
		$this->arguments['clientFieldList'] = $clientFieldList;
		$this->arguments['clientDetails'] = $clientDetails;

		// set the template
		$this->template = "/core/back/viewclientfieldlist.tpl";
		
		// display the template
		Yunk::displayView($this->template,$this->arguments);
		
	}
	
}

?>