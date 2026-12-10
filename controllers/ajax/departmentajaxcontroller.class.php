<?php

class DepartmentAjaxController extends YunkAjaxController 
{

	protected $department;

	public function __construct() {
	
		// get model
		$this->department = Yunk::getModel('DepartmentData');
		
	}

	public function add() {
	
		// add the department
		$this->department->addDepartment(Yunk::getPostVar('DepartmentName'));
		
		// return 1
		echo 1;
	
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
		echo $this->department->setInfoArray($updateArray,Yunk::getPostVar('DepartmentID'));
		
	}
		
	public function search() {
	
		// do the search
		$departmentList = $this->department->getDepartmentList();
		
		// assign search results to template variable
		$this->arguments['departmentList'] = $departmentList;		
		
		// set the template
		$this->template = "viewdepartmentlist.tpl";
		
		// display the template
		Yunk::displayView($this->template,$this->arguments);
		
	}
	
}

?>