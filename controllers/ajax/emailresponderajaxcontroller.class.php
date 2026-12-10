<?php

class EmailResponderAjaxController extends YunkAjaxController 
{

	protected $emailResponder;
	protected $company;
	protected $product;

	public function __construct() {
	
		// get model
		$this->emailResponder = Yunk::getModel('EmailResponderData');
		$this->company = Yunk::getModel('CompanyData');
		$this->product = Yunk::getModel('ProductData');
		
	}

	public function add() {
	
		// add email responder
		$emailID = $this->emailResponder->addEmailResponder(Yunk::getPostVar('EmailType'),Yunk::getPostVar('CompanyID'),Yunk::getPostVar('ProductID'),Yunk::getPostVar('EmailSubject'),Yunk::getPostVar('EmailText'));
		
		echo $emailID;
	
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
		echo $this->emailResponder->setInfoArray($updateArray,Yunk::getPostVar('EmailResponderID'));
		
	}
		
	public function search() {
	
		$companyList = $this->company->getCompanyList();
		$productList = $this->product->getProductList();
		
		$this->arguments['companyList'] = $companyList;
		$this->arguments['productList'] = $productList;
	
		// do the search
		if (isset($_SESSION['User']['Permissions']['allcompanies']) && $_SESSION['User']['Permissions']['allcompanies'] == 1) {
			$emailResponderList = $this->emailResponder->getEmailResponderListByCompany(Yunk::getSessionUserVar('CompanyID'));
		} else {
			$emailResponderList = $this->emailResponder->getEmailResponderList();
		}
		
		// assign search results to template variable
		$this->arguments['emailResponderList'] = $emailResponderList;
		
		// set the template
		$this->template = "/core/back/viewemailresponderlist.tpl";
		
		// display the template
		Yunk::displayView($this->template,$this->arguments);
		
	}
	
	public function viewadd() {
		$companyList = $this->company->getCompanyList();
		$productList = $this->product->getProductList();
		
		$this->arguments['companyList'] = $companyList;
		$this->arguments['productList'] = $productList;
		
		$this->template = "/core/back/viewemailadd.tpl";
		
		// display the template
		Yunk::displayView($this->template,$this->arguments);
	}
	
	public function view() {
		
		// get email information
		$emailDetails = $this->emailResponder->getInfoAll(Yunk::getPostVar('EmailResponderID'));
		
		$companyList = $this->company->getCompanyList();
		$productList = $this->product->getProductList();
		
		$this->arguments['companyList'] = $companyList;
		$this->arguments['productList'] = $productList;
		$this->arguments['emailDetails'] = $emailDetails;

		// set the template
		$this->template = "/core/back/viewemail.tpl";
		
		// display the template
		Yunk::displayView($this->template,$this->arguments);
		
	}
	
}

?>