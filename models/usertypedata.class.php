<?php

class UserTypeData extends YunkData
{	
	
	/*********************************************************
	**************Start Abstract Methods**********************
	**********************************************************/
	
	/* Get a piece of data from an User type */
	public function getInfo($fieldName,$rowID) {
		$row = TblusertypeQuery::create()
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
	
	/* Get a piece of data from an User type */
	public function getInfoAll($rowID) {
		$row = TblusertypeQuery::create()
			->setFormatter('PropelArrayFormatter')
			->findPK($rowID);
		return $row;
	}
	
	/* Set a piece of data for an User type */
	public function setInfo($fieldName,$fieldValue,$rowID) {
		TblusertypeQuery::create()
		  ->filterByUserTypeID($rowID)
		  ->update(array($fieldName => map_entities($fieldValue)));
		  
		return 1;	
	}
	
	/* set multiple values for an User type */
	public function setInfoArray($data,$rowID) {
		TblusertypeQuery::create()
		  ->filterByUserTypeID($rowID)
		  ->update(array_map('map_entities',$data));
		  
		return 1;
	}

	/********************************************************
	*************** End Abstract Methods ********************
	*********************************************************/
	
	/*********************************************************
	**************Start User Type Methods*****************
	**********************************************************/
	
	/* Get User Type List */
	public function getUserTypeList() {
		// run the query
		$UserTypeList = TblusertypeQuery::create()
			->setFormatter('PropelArrayFormatter')
			->find();
		
		return $UserTypeList;
	}
	
	/* add User type */
	public function addUserType($UserType) {
		// create user record
		$Tblusertype = new Tblusertype();
			$Tblusertype->setUserTypeDesc(map_entities($UserType));
			$Tblusertype->save();
			
		// fetch and return new userid
		return $Tblusertype->getUserTypeID();
	}

	/********************************************************
	*************** End User Type Methods ***************
	*********************************************************/
	
}
?>