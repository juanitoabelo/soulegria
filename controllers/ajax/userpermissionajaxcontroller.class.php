<?php

class UserPermissionAjaxController extends YunkAjaxController 
{

	protected $user;
	protected $userPermission;
	protected $webLog;
	protected $company;
	protected $permission;
	protected $department;

	public function __construct() {
	
		// get model
		$this->user = Yunk::getModel('UserData');
		$this->userPermission = Yunk::getModel('UserPermissionData');
		$this->webLog = Yunk::getModel('WebLogData');
		$this->company = Yunk::getModel('CompanyData');
		$this->permission = Yunk::getModel('PermissionData');
		$this->department = Yunk::getModel('DepartmentData');
		
	}

	public function add() {
	
		// add the user permission
		$userPermissionID = $this->userPermission->addUserPermission(Yunk::getPostVar('UserID'),Yunk::getPostVar('PermissionID'));
		
		// get user information
		$userDetails = $this->user->getInfoAll(Yunk::getPostVar('UserID'));
		$userPermissionList = $this->userPermission->getUserPermissions(Yunk::getPostVar('UserID'));
		$webLogList = $this->webLog->getWebLogListByUser(Yunk::getPostVar('UserID'));
		$companyList = $this->company->getCompanyList();
		$permissionList = $this->userPermission->getUserPermissions(Yunk::getSessionUserVar('UserID'));
		$departmentList = $this->department->getDepartmentList();
		
		// assign user details to template variables
		$this->arguments['userDetails'] = $userDetails;
		$this->arguments['userPermissionList'] = $userPermissionList;
		$this->arguments['webLogList'] = $webLogList;
		$this->arguments['companyList'] = $companyList;
		$this->arguments['permissionList'] = $permissionList;
		$this->arguments['departmentList'] = $departmentList;
	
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
		echo $this->userPermission->setInfoArray($updateArray,Yunk::getPostVar('UserPermissionID'));
		
	}
	
	public function clear() {
	
		$this->userPermission->clearUserPermissions(Yunk::getPostVar('UserID'));
		
		echo 1;
		
	}
	
	public function remove() {
		
		$this->userPermission->removeUserPermission(Yunk::getPostVar('UserID'),Yunk::getPostVar('PermissionID'));
		
		// get user information
		$userDetails = $this->user->getInfoAll(Yunk::getPostVar('UserID'));
		$userPermissionList = $this->userPermission->getUserPermissions(Yunk::getPostVar('UserID'));
		$webLogList = $this->webLog->getWebLogListByUser(Yunk::getPostVar('UserID'));
		$companyList = $this->company->getCompanyList();
		$permissionList = $this->userPermission->getUserPermissions(Yunk::getSessionUserVar('UserID'));
		$departmentList = $this->department->getDepartmentList();
		
		// assign user details to template variables
		$this->arguments['userDetails'] = $userDetails;
		$this->arguments['userPermissionList'] = $userPermissionList;
		$this->arguments['webLogList'] = $webLogList;
		$this->arguments['companyList'] = $companyList;
		$this->arguments['permissionList'] = $permissionList;
		$this->arguments['departmentList'] = $departmentList;

		// set the template
		$this->template = "/core/back/viewuser.tpl";
		
		// display the template
		Yunk::displayView($this->template,$this->arguments);
		
	}
		
	public function search() {
		
		// do the search
		$userPermissionList = $this->userPermission->getUserPermissions(Yunk::getPostVar('UserID'));
		$permissionList = $this->userPermission->getUserPermissions(Yunk::getSessionUserVar('UserID'));
		$userDetails = $this->user->getInfoAll(Yunk::getPostVar('UserID'));
		
		// assign search results to template variable
		$this->arguments['userPermissionList'] = $userPermissionList;
		$this->arguments['userDetails'] = $userDetails;
		$this->arguments['permissionList'] = $permissionList;
		
		// set the template
		$this->template = "/core/back/viewuserpermissionlist.tpl";
		
		// display the template
		Yunk::displayView($this->template,$this->arguments);
		
	}
	
}

?>