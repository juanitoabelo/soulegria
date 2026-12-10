<?php

class PermissionAjaxController extends YunkAjaxController 
{

	protected $permission;

	public function __construct() {
	
		// get model
		$this->permission = Yunk::getModel('PermissionData');
		
	}

	public function add() {
	
		// add the permission
		$permissionID = $this->permission->addPermission(Yunk::getPostVar('PermissionName'));
		
		// return permission id
		echo $permissionID;
	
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
		echo $this->permission->setInfoArray($updateArray,Yunk::getPostVar('PermissionID'));
		
	}
	
	public function remove() {
		
		// remove the permission
		$this->permission->removePermission(Yunk::getPostVar('PermissionID'));
		
		echo 1;
		
	}
		
	public function search() {
	
		// do the search
		$permissionList = $this->permission->getPermissions();
		
		// assign search results to template variable
		$this->arguments['permissionList'] = $permissionList;
		
		// set the template
		$this->template = "viewpermissionlist.tpl";
		
		// display the template
		Yunk::displayView($this->template,$this->arguments);
		
	}
	
}

?>