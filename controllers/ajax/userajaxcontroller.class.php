<?php

class UserAjaxController extends YunkAjaxController 
{

	protected $user;
	protected $userPermission;
	protected $webLog;
	protected $company;
	protected $permission;
	protected $department;
	protected $publisher;

	public function __construct() {
	
		// get model
		$this->user = Yunk::getModel('UserData');
		$this->userPermission = Yunk::getModel('UserPermissionData');
		$this->webLog = Yunk::getModel('WebLogData');
		$this->company = Yunk::getModel('CompanyData');
		$this->permission = Yunk::getModel('PermissionData');
		$this->department = Yunk::getModel('DepartmentData');
		$this->publisher = Yunk::getModel('PublisherData');
		
	}

	public function add() {
	
		// add the user 
		$userID = $this->user->addUser(Yunk::getPostVar('FirstName'),Yunk::getPostVar('LastName'),Yunk::getPostVar('EmailAddress'),Yunk::getPostVar('Password'),Yunk::getPostVar('DepartmentID'),Yunk::getPostVar('CompanyID'));	
		
		if ($userID == 0) {
			die('<br /><br />Error: User already exists!');
		} 
		
		// get user information
		$userDetails = $this->user->getInfoAll($userID);
		$userPermissionList = $this->userPermission->getUserPermissions($userID);
		$webLogList = $this->webLog->getWebLogListByUser($userID);
		$companyList = $this->company->getCompanyList();
		$permissionList = $this->userPermission->getUserPermissions(Yunk::getSessionUserVar('UserID'));
		$departmentList = $this->department->getDepartmentList();
		$publisherList = $this->publisher->getPublisherList();
		
		// assign user details to template variables
		$this->arguments['userDetails'] = $userDetails;
		$this->arguments['userPermissionList'] = $userPermissionList;
		$this->arguments['webLogList'] = $webLogList;
		$this->arguments['companyList'] = $companyList;
		$this->arguments['permissionList'] = $permissionList;
		$this->arguments['departmentList'] = $departmentList;
		$this->arguments['publisherList'] = $publisherList;
	
		// set the template
		$this->template = "/core/back/viewuser.tpl";
		
		// display the template
		Yunk::displayView($this->template,$this->arguments);
	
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
		$this->user->setInfoArray($updateArray,Yunk::getPostVar('UserID'));
		
		$_REQUEST['UserID'] = Yunk::getPostVar('UserID');
		
		$this->view();
		
	}
	
	public function setpass() {
	
		$this->user->doChangePassword(Yunk::getPostVar('UserID'),Yunk::getPostVar('MyPassword'));
		
		echo 1;
		
	}
		
	public function search() {
	
		// do the search
		$userList = $this->user->searchUserList(Yunk::getPostVar('SearchVal'),Yunk::getPostVar('DepartmentID'));
		$companyList = $this->company->getCompanyList();
		
		// assign search results to template variable
		$this->arguments['userList'] = $userList;
		$this->arguments['companyList'] = $companyList;
		
		// set the template
		$this->template = "/core/back/viewuserlist.tpl";
		
		// display the template
		Yunk::displayView($this->template,$this->arguments);
		
	}
	
	public function view() {
	
		// get user information
		$userDetails = $this->user->getInfoAll(Yunk::getPostVar('UserID'));
		$userPermissionList = $this->userPermission->getUserPermissions(Yunk::getPostVar('UserID'));
		$webLogList = $this->webLog->getWebLogListByUser(Yunk::getPostVar('UserID'));
		$companyList = $this->company->getCompanyList();
		$permissionList = $this->userPermission->getUserPermissions(Yunk::getSessionUserVar('UserID'));
		$departmentList = $this->department->getDepartmentList();
		$publisherList = $this->publisher->getPublisherList();
		
		// assign user details to template variables
		$this->arguments['userDetails'] = $userDetails;
		$this->arguments['userPermissionList'] = $userPermissionList;
		$this->arguments['webLogList'] = $webLogList;
		$this->arguments['companyList'] = $companyList;
		$this->arguments['permissionList'] = $permissionList;
		$this->arguments['departmentList'] = $departmentList;
		$this->arguments['publisherList'] = $publisherList;

		// set the template
		$this->template = "/core/back/viewuser.tpl";
		
		// display the template
		Yunk::displayView($this->template,$this->arguments);
	
	}
	
	public function viewadd() {
	
		// get info
		$companyList = $this->company->getCompanyList();
		$departmentList = $this->department->getDepartmentList();
		
		// assign to template variables
		$this->arguments['companyList'] = $companyList;
		$this->arguments['departmentList'] = $departmentList;
	
		// set the template
		$this->template = "/core/back/viewuseradd.tpl";
		
		// display the template
		Yunk::displayView($this->template,$this->arguments);
	
	}
	
}

?>