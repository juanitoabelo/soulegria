<?php

class SearchListingInsuranceData extends YunkData
{	
	/*********************************************************
	**************Start Abstract Methods**********************
	**********************************************************/
	
	/* Get a piece of data from a record */
	public function getInfo($fieldName,$rowID) {
		$row = TblsearchlistinginsuranceQuery::create()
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
		$row = TblsearchlistinginsuranceQuery::create()
			->setFormatter('PropelArrayFormatter')
			->findPK($rowID);
		return $row;
	}
	
	/* Set a piece of data for a record */
	public function setInfo($fieldName,$fieldValue,$rowID) {
		TblsearchlistinginsuranceQuery::create()
		  ->filterByInsuranceID($rowID)
		  ->update(array($fieldName => $fieldValue));
		  
		return 1;	
	}
	
	/* set multiple values for a record */
	public function setInfoArray($data,$rowID) {
		TblsearchlistinginsuranceQuery::create()
		  ->filterByInsuranceID($rowID)
		  ->update($data);
		  
		return 1;
	}

	/********************************************************
	*************** End Abstract Methods ********************
	*********************************************************/
	
	/*********************************************************
	***************Start Insurance Methods********************
	**********************************************************/
	
	/* Add  */
	public function add($listingID,$name) {
		
		$Tblsearchlistinginsurance = new Tblsearchlistinginsurance();
			$Tblsearchlistinginsurance->setSearchListingID($listingID);
			$Tblsearchlistinginsurance->setInsuranceName($name);
			$Tblsearchlistinginsurance->save();
			
		$insuranceID = $Tblsearchlistinginsurance->getInsuranceID();
		
		return $insuranceID;
	}
	
	public function clear($listingID) {
		$row = TblsearchlistinginsuranceQuery::create()
			->filterBySearchListingID($listingID)
			->delete();
			
		return true;
	}
	
	public function getInsuranceByListing($listingID) {
		
		$row = TblsearchlistinginsuranceQuery::create()
			->filterBySearchListingID($listingID)
			->setFormatter('PropelArrayFormatter')
			->find();
			
		return $row;
	
	}
	
	
	/********************************************************
	**************** End Insurance Methods ******************
	*********************************************************/
	
}
?>