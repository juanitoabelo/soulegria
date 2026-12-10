<?php

class UserPageController extends YunkPageController 
{
	
	public $permission = 'userpage';
	
	/* Page specific code */
	public function makePage() {
		
		// get department list
		$department = Yunk::getModel('DepartmentData');
		$departmentList = $department->getDepartmentList();
		
		// now we assign smarty variables
		$this->arguments['pagename'] = 'Users'; // name of current page
		$this->arguments['useractive'] = '_active'; // active nav item
		$this->arguments['departmentList'] = $departmentList;
	
		// set template
		$this->template = '/core/back/bodyuser.tpl';
		
	}	

}

?>