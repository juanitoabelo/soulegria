<?php

class UserPermissionData extends YunkData
{	

	/*********************************************************
	**************Start Abstract Methods**********************
	**********************************************************/
	
	/* Get a piece of data from a user permission */
	public function getInfo($fieldName,$rowID) {
		$row = TbluserpermissionsQuery::create()
			->setFormatter('PropelArrayFormatter')
			->findPK($rowID);
		
		if ($row) {
			if (array_key_exists($fieldName,$row)) {
				$tempData = $row[$fieldName];
			} else {
				$tempData = "";
			}
		} else {
			$tempData = "";
		}
		return $tempData;
	}
	
	/* Get a piece of data from a permission */
	public function getInfoAll($rowID) {
		$row = TbluserpermissionsQuery::create()
			->setFormatter('PropelArrayFormatter')
			->findPK($rowID);
		return $row;
	}
	
	/* Set a piece of data for a permission */
	public function setInfo($fieldName,$fieldValue,$rowID) {
		TbluserpermissionsQuery::create()
		  ->filterByUserPermissionID($rowID)
		  ->update(array($fieldName => map_entities($fieldValue)));
		  
		return 1;	
	}
	
	/* set multiple values for a permission */
	public function setInfoArray($data,$rowID) {
		TbluserpermissionsQuery::create()
		  ->filterByUserPermissionID($rowID)
		  ->update(array_map('map_entities',$data));
		  
		return 1;
	}

	/********************************************************
	*************** End Abstract Methods ********************
	*********************************************************/
	
	/*********************************************************
	**************Start User Permission Methods***************
	**********************************************************/
	
	/* get list of user permissions */
	public function getUserPermissions($userID) {
		$data = TbluserpermissionsQuery::create()
			->filterByUserID($userID)
			->setFormatter('PropelArrayFormatter')
			->find();
	
		$permission = new PermissionData();
		
		foreach ($data as $key => $myRow) {
			$myPermission = $permission->getInfoAll($myRow['PermissionID']);
			
			$returnData[$key]['PermissionID'] = $myPermission['PermissionID'];
			$returnData[$key]['PermissionName'] = $myPermission['PermissionName'];
		}
		
		return $returnData;
	}
	
	/* add a user permission */
	public function addUserPermission($userID,$permissionID) {
		$Tbluserpermissions = new Tbluserpermissions();
			$Tbluserpermissions->setUserID($userID);
			$Tbluserpermissions->setPermissionID($permissionID);
			$Tbluserpermissions->save();
		
		return 1;
	}
	
	/* remove a single user permission */
	public function removeUserPermission($userID,$permissionID) {
		TbluserpermissionsQuery::create()
		  ->filterByUserID($userID)
		  ->filterByPermissionID($permissionID)
		  ->delete();
		  
		return 1;
	}
	
	/* clear all user permissions */
	public function clearUserPermissions($userID) {
		TbluserpermissionsQuery::create()
		  ->filterByUserID($userID)
		  ->delete();
		
		return 1;
	}

	/********************************************************
	*************** End User Permission Methods *************
	*********************************************************/
	
}
?>