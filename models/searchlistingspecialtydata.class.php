<?php

class SearchListingSpecialtyData extends YunkData
{	
	/*********************************************************
	**************Start Abstract Methods**********************
	**********************************************************/
	
	/* Get a piece of data from a record */
	public function getInfo($fieldName,$rowID) {
		$row = TblsearchlistingspecialtyQuery::create()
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
	
	/* Get a piece of data from a record */
	public function getInfoAll($rowID) {
		$row = TblsearchlistingspecialtyQuery::create()
			->setFormatter('PropelArrayFormatter')
			->findPK($rowID);
		return $row;
	}
	
	/* Set a piece of data for a record */
	public function setInfo($fieldName,$fieldValue,$rowID) {
		TblsearchlistingspecialtyQuery::create()
		  ->filterBySpecialtyID($rowID)
		  ->update(array($fieldName => $fieldValue));
		  
		return 1;	
	}
	
	/* set multiple values for a record */
	public function setInfoArray($data,$rowID) {
		TblsearchlistingspecialtyQuery::create()
		  ->filterBySpecialtyID($rowID)
		  ->update($data);
		  
		return 1;
	}

	/********************************************************
	*************** End Abstract Methods ********************
	*********************************************************/
	
	/*********************************************************
	****************Start Specialty Methods*******************
	**********************************************************/
	
	/* Add  */
	public function add($listingID,$type,$name) {
		
		$Tblsearchlistingspecialty = new Tblsearchlistingspecialty();
			$Tblsearchlistingspecialty->setSearchListingID($listingID);
			$Tblsearchlistingspecialty->setSpecialtyType($type);
			$Tblsearchlistingspecialty->setSpecialtyName($name);
			$Tblsearchlistingspecialty->save();
			
		$specialtyID = $Tblsearchlistingspecialty->getSpecialtyID();
		
		return $specialtyID;
	}
	
	public function getSpecialtyByListing($listingID) {
		
		$row = TblsearchlistingspecialtyQuery::create()
			->filterBySearchListingID($listingID)
			->setFormatter('PropelArrayFormatter')
			->find();
			
		return $row;
	
	}
	
	
	/********************************************************
	***************** End Specialty Methods *****************
	*********************************************************/
	
}
?>