<?php

class SystemAjaxController extends YunkAjaxController 
{

	protected $system;

	public function __construct() {
	
		// get model
		$this->system = Yunk::getModel('SystemData');
		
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
		$this->system->setInfoArray($updateArray,Yunk::getPostVar('SystemID'));
		
		$this->view();
		
	}
		
	public function search() {
	
		// do the search
		$pList = $this->system->find();

		// assign search results to template variables
		$this->arguments['pList'] = $pList;

		// set the template
		$this->template = "/core/back/viewsystemlist.tpl";
		
		// display the template
		Yunk::displayView($this->template,$this->arguments);
		
	}
	
	public function view() {
	
		$pDetails = $this->system->getInfoAll(Yunk::getRequestVar('SystemID'));
		
		
		$this->arguments['pDetails'] = $pDetails;
				
		// set the template
		$this->template = "/core/back/viewsystemdetails.tpl";
		
		// display the template
		Yunk::displayView($this->template,$this->arguments);
	}
	
}

?>