<?php

class GlossaryAjaxController extends YunkAjaxController 
{

	protected $glossary;

	public function __construct() {
	
		// get model
		$this->glossary = Yunk::getModel('GlossaryData');
		
	}

	public function add() {
	
		$dkey = str_ireplace(' ', '-', Yunk::getPostVar('GlossaryWord'));
	
		// add the lead note
		$glossaryID = $this->glossary->add(Yunk::getPostVar('GlossaryWord'),Yunk::getPostVar('GlossaryDef'),$dkey);
		
		$_POST['GlossaryID'] = $glossaryID;
		
		$this->view();
	
	}
	
	public function viewadd() {
	
		// display the template
		$this->template = "/core/back/viewglossaryadd.tpl";
		
		// display the template
		Yunk::displayView($this->template,$this->arguments);
	
	}
	
	public function remove() {
	
		
	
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
		echo $this->glossary->setInfoArray($updateArray,Yunk::getPostVar('GlossaryID'));
		
	}
		
	public function searchadmin() {
		
		$glossaryList = $this->glossary->getWordList('');

		// assign search results to template variables
		$this->arguments['glossaryList'] = $glossaryList;

		// display the template
		$this->template = "/core/back/viewglossarylist.tpl";
		
		// display the template
		Yunk::displayView($this->template,$this->arguments);
		
	}
	
	public function view() {
		
		$glossaryDetail = $this->glossary->getInfoAll(Yunk::getPostVar('GlossaryID'));
		
		$this->arguments['glossaryDetails'] = $glossaryDetail;
		
		// display the template
		$this->template = "/core/back/viewglossarydetail.tpl";
		
		// display the template
		Yunk::displayView($this->template,$this->arguments);
		
	}
	
}

?>