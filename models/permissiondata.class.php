<?php

class PermissionData extends YunkData
{	

	/*********************************************************
	**************Start Abstract Methods**********************
	**********************************************************/
	
	/* Get a piece of data from a permission */
	public function getInfo($fieldName,$rowID) {
		$row = TblpermissionsQuery::create()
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
		$row = TblpermissionsQuery::create()
			->setFormatter('PropelArrayFormatter')
			->findPK($rowID);
		return $row;
	}
	
	/* Set a piece of data for a permission */
	public function setInfo($fieldName,$fieldValue,$rowID) {
		TblpermissionsQuery::create()
		  ->filterByPermissionID($rowID)
		  ->update(array($fieldName => map_entities($fieldValue)));
		  
		return 1;	
	}
	
	/* set multiple values for a permission */
	public function setInfoArray($data,$rowID) {
		TblpermissionsQuery::create()
		  ->filterByPermissionID($rowID)
		  ->update(array_map('map_entities',$data));
		  
		return 1;
	}

	/********************************************************
	*************** End Abstract Methods ********************
	*********************************************************/
	
	/*********************************************************
	**************Start Permission Methods********************
	**********************************************************/
	
	/* get list of permissions */
	public function getPermissions() {
		$data = TblpermissionsQuery::create()
			->setFormatter('PropelArrayFormatter')
			->find();
		
		return $data;
	}
	
	/* add a permission */
	public function addPermission($permissionName) {
		$Tblpermissions = new Tblpermissions();
			$Tblpermissions->setPermissionName(map_entities($permissionName));
			$TblUserPermissions->save();
		
		return $Tblpermissions->getPermissionID();
	}
	
	/* remove a single permission */
	public function removePermission($permissionID) {
		TblpermissionsQuery::create()
		  ->filterByPermissionID($permissionID)
		  ->delete();
		  
		return 1;
	}

	/********************************************************
	*************** End Permission Methods ******************
	*********************************************************/
	
}
?>