<?php

class SearchListingGroupData extends YunkData
{	
	/*********************************************************
	**************Start Abstract Methods**********************
	**********************************************************/
	
	/* Get a piece of data from a record */
	public function getInfo($fieldName,$rowID) {
		$row = TblsearchlistinggroupsQuery::create()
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
		$row = TblsearchlistinggroupsQuery::create()
			->setFormatter('PropelArrayFormatter')
			->findPK($rowID);
		return $row;
	}
	
	/* Set a piece of data for a record */
	public function setInfo($fieldName,$fieldValue,$rowID) {
		TblsearchlistinggroupsQuery::create()
		  ->filterByGroupID($rowID)
		  ->update(array($fieldName => $fieldValue));
		  
		return 1;	
	}
	
	/* set multiple values for a record */
	public function setInfoArray($data,$rowID) {
		TblsearchlistinggroupsQuery::create()
		  ->filterByGroupID($rowID)
		  ->update($data);
		  
		return 1;
	}

	/********************************************************
	*************** End Abstract Methods ********************
	*********************************************************/
	
	/*********************************************************
	*****************Start Group Methods**********************
	**********************************************************/
	
	/* Add  */
	public function add($listingID,$name,$address,$city,$state,$zip,$groupDate,$groupTime,$attendees,$summary) {
		
		$Tblsearchlistinggroups = new Tblsearchlistinggroups();
			$Tblsearchlistinggroups->setSearchListingID($listingID);
			$Tblsearchlistinggroups->setGroupName($name);
			$Tblsearchlistinggroups->setAddress($address);
			$Tblsearchlistinggroups->setCity($city);
			$Tblsearchlistinggroups->setState($state);
			$Tblsearchlistinggroups->setZip($zip);
			$Tblsearchlistinggroups->setGroupDate($groupDate);
			$Tblsearchlistinggroups->setGroupTime($groupTime);
			$Tblsearchlistinggroups->setAttendees($attendees);
			$Tblsearchlistinggroups->setSummary($summary);
			$Tblsearchlistinggroups->save();
			
		$groupID = $Tblsearchlistinggroups->getGroupID();
		
		return $groupID;
	}
	
	public function getGroupsByListing($listingID) {
		
		$row = TblsearchlistinggroupsQuery::create()
			->filterBySearchListingID($listingID)
			->setFormatter('PropelArrayFormatter')
			->find();
			
		return $row;
	
	}
	
	public function deleteGroup($groupID) {
		TblsearchlistinggroupsQuery::create()
			->filterByGroupID($groupID)
			->delete();
			
		return true;
	}
	
	
	/********************************************************
	****************** End Group Methods ********************
	*********************************************************/
	
}
?>