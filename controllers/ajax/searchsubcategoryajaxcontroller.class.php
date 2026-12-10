<?php

class SearchSubCategoryAjaxController extends YunkAjaxController 
{

	protected $subcat;

	public function __construct() {
	
		// get model
		$this->subcat = Yunk::getModel('SearchSubCategoryData');
		
	}
	
	public function search() {
	
		$subCatList = $this->subcat->getList();
		
		$this->arguments['subCatList'] = $subCatList;

		// set the template
		$this->template = "/core/back/viewsearchsubcatlistadmin.tpl";
		
		// display the template
		Yunk::displayView($this->template,$this->arguments);
		
	}
	
	public function view() {
	
		$subCatDetails = $this->subcat->getInfoAll(Yunk::getRequestVar('SubCategoryID'));
		
		$this->arguments['subCatDetails'] = $subCatDetails;
				
		// set the template
		$this->template = "/core/back/viewsubcat.tpl";
		
		// display the template
		Yunk::displayView($this->template,$this->arguments);
	}
	
	public function viewadd() {
	
		// set the template
		$this->template = "/core/back/viewsubcatadd.tpl";
		
		// display the template
		Yunk::displayView($this->template,$this->arguments);
		
	}
	
	public function add() {
	
		$subCatID = $this->subcat->add(Yunk::getPostVar('SubCategoryName'),Yunk::getPostVar('Par1'),Yunk::getPostVar('Par2'));
		
		$_REQUEST['SubCategoryID'] = $subCatID;
		
		$this->view();
		
	}
	
	public function edit() {
		
		$updateDetails = array();
		$updateDetails['SubCategoryName'] = Yunk::getRequestVar('SubCategoryName');
		$updateDetails['Par1'] = Yunk::getRequestVar('Par1');
		$updateDetails['Par2'] = Yunk::getRequestVar('Par2');
		
		$this->subcat->setInfoArray($updateDetails,Yunk::getRequestVar('SubCategoryID'));
		
		$this->view();
		
	}
	
}

?>