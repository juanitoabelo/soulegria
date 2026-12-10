<?php

class SearchListingStaffData extends YunkData
{	
	/*********************************************************
	**************Start Abstract Methods**********************
	**********************************************************/
	
	/* Get a piece of data from a record */
	public function getInfo($fieldName,$rowID) {
		$row = TblsearchlistingstaffQuery::create()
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
		$row = TblsearchlistingstaffQuery::create()
			->setFormatter('PropelArrayFormatter')
			->findPK($rowID);
		return $row;
	}
	
	/* Set a piece of data for a record */
	public function setInfo($fieldName,$fieldValue,$rowID) {
		TblsearchlistingstaffQuery::create()
		  ->filterByStaffID($rowID)
		  ->update(array($fieldName => $fieldValue));
		  
		return 1;	
	}
	
	/* set multiple values for a record */
	public function setInfoArray($data,$rowID) {
		TblsearchlistingstaffQuery::create()
		  ->filterByStaffID($rowID)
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
	public function add($listingID,$name,$title,$bio) {
		
		$Tblsearchlistingstaff = new Tblsearchlistingstaff();
			$Tblsearchlistingstaff->setSearchListingID($listingID);
			$Tblsearchlistingstaff->setStaffName($name);
			$Tblsearchlistingstaff->setStaffTitle($title);
			$Tblsearchlistingstaff->setStaffBio($bio);
			$Tblsearchlistingstaff->save();
			
		$staffID = $Tblsearchlistingstaff->getStaffID();
		
		return $staffID;
	}
	
	public function getStaffByListing($listingID) {
		
		$row = TblsearchlistingstaffQuery::create()
			->filterBySearchListingID($listingID)
			->setFormatter('PropelArrayFormatter')
			->find();
			
		return $row;
	
	}
	
	public function delete($staffID) {
		TblsearchlistingstaffQuery::create()
			->filterByStaffID($staffID)
			->delete();
			
		return true;
	}
	
	
	/********************************************************
	***************** End Specialty Methods *****************
	*********************************************************/
	
}
?>