<?php

class CompanyTypeAjaxController extends YunkAjaxController 
{

	protected $companyType;

	public function __construct() {
	
		// get model
		$this->companyType = Yunk::getModel('CompanyTypeData');
		
	}

	public function add() {
	
		// add company type
		$companyTypeID = $this->companyType->addCompanyType(Yunk::getPostVar('TypeName'));
		
		// return the activity type id
		echo $companyTypeID;
		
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
		echo $this->companyType->setInfoArray($updateArray,Yunk::getPostVar('CompanyTypeID'));
		
	}
	
	public function search() {
		// do the search
		$companyTypeList = $this->companyType->getCompanyTypeList();

		// assign search results to template variables
		$this->arguments['companyTypeList'] = $companyTypeList;

		// set template
		$this->template = "/core/back/viewcompanytypelist.tpl";
		
		// display the template
		Yunk::displayView($this->template,$this->arguments);
	}
	
}

?>