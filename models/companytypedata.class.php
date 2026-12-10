<?php

class CompanyTypeData extends YunkData
{	
	
	/*********************************************************
	**************Start Abstract Methods**********************
	**********************************************************/
	
	/* Get a piece of data from an Company type */
	public function getInfo($fieldName,$rowID) {
		$row = TblcompanytypeQuery::create()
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
	
	/* Get a piece of data from an Company type */
	public function getInfoAll($rowID) {
		$row = TblcompanytypeQuery::create()
			->setFormatter('PropelArrayFormatter')
			->findPK($rowID);
		return $row;
	}
	
	/* Set a piece of data for an Company type */
	public function setInfo($fieldName,$fieldValue,$rowID) {
		TblcompanytypeQuery::create()
		  ->filterByCompanyTypeID($rowID)
		  ->update(array($fieldName => map_entities($fieldValue)));
		  
		return 1;	
	}
	
	/* set multiple values for an Company type */
	public function setInfoArray($data,$rowID) {
		TblcompanytypeQuery::create()
		  ->filterByCompanyTypeID($rowID)
		  ->update(array_map('map_entities',$data));
		  
		return 1;
	}

	/********************************************************
	*************** End Abstract Methods ********************
	*********************************************************/
	
	/*********************************************************
	**************Start Company Type Methods*****************
	**********************************************************/
	
	/* Get Company Type List */
	public function getCompanyTypeList() {
		// run the query
		$CompanyTypeList = TblcompanytypeQuery::create()
			->setFormatter('PropelArrayFormatter')
			->find();
		
		return $CompanyTypeList;
	}
	
	/* add Company type */
	public function addCompanyType($CompanyType) {
		// create user record
		$Tblcompanytype = new Tblcompanytype();
			$Tblcompanytype->setCompanyTypeDesc(map_entities($CompanyType));
			$Tblcompanytype->save();
			
		// fetch and return new userid
		return $Tblcompanytype->getCompanyTypeID();
	}

	/********************************************************
	*************** End Company Type Methods ***************
	*********************************************************/
	
}
?>