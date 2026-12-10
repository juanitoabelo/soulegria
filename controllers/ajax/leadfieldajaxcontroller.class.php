<?php

class LeadFieldAjaxController extends YunkAjaxController 
{

	protected $leadField;

	public function __construct() {
	
		// get model
		$this->leadField = Yunk::getModel('LeadFieldData');
		
	}

	public function add() {
	
		// add the lead field item
		$leadFieldID = $this->leadField->addLeadField(Yunk::getPostVar('LeadID'),Yunk::getPostVar('FieldID'),Yunk::getPostVar('FieldValue'));
		
		// return the client field id
		echo $leadFieldID;
	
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
		echo $this->leadField->setInfoArray($updateArray,Yunk::getPostVar('LeadFieldID'));
		
	}
	
	public function editmulti() {
	
		$campaignField = Yunk::getModel('CampaignFieldData');
		
		$fieldList = $campaignField->getCampaignFieldList(Yunk::getPostVar('CampaignID'));
		foreach ($fieldList as $myField) {
			if (Yunk::getPostVar($myField['FieldName']) != NOTSET) {
				$this->leadField->addLeadField(Yunk::getPostVar('LeadID'),$myField['CampaignFieldID'],Yunk::getPostVar($myField['FieldName']));
			}
		}
		
		echo 1;
		
	}
	
	public function remove() {
	
		// remove the field
		$this->leadField->removeLeadField(Yunk::getPostVar('LeadFieldID'));
		
		echo 1;

	}
		
	public function search() {
	
		$leadDetails['LeadID'] = Yunk::getPostVar('LeadID');
	
		// do the search
		$leadFieldList = $this->leadField->getLeadFieldList(Yunk::getPostVar('LeadID'));

		// assign search results to template variables
		$this->arguments['leadFieldList'] = $leadFieldList;
		$this->arguments['leadDetails'] = $leadDetails;

		// set the template
		$this->template = "viewleadfieldlist.tpl";
		
		// display the template
		Yunk::displayView($this->template,$this->arguments);
		
	}
	
}

?>