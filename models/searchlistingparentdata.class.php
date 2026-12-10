<?php

class SearchListingParentData extends YunkData
{	
	/*********************************************************
	**************Start Abstract Methods**********************
	**********************************************************/
	
	/* Get a piece of data from a record */
	public function getInfo($fieldName,$rowID) {
		$row = TblsearchlistingparentQuery::create()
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
		$row = TblsearchlistingparentQuery::create()
			->setFormatter('PropelArrayFormatter')
			->findPK($rowID);
		return $row;
	}
	
	/* Set a piece of data for a record */
	public function setInfo($fieldName,$fieldValue,$rowID) {
		TblsearchlistingparentQuery::create()
		  ->filterBySearchListingParentID($rowID)
		  ->update(array($fieldName => map_entities($fieldValue)));
		  
		return 1;	
	}
	
	/* set multiple values for a record */
	public function setInfoArray($data,$rowID) {
		TblsearchlistingparentQuery::create()
		  ->filterBySearchListingParentID($rowID)
		  ->update(array_map('map_entities',$data));
		  
		return 1;
	}

	/********************************************************
	*************** End Abstract Methods ********************
	*********************************************************/
	
	/*********************************************************
	**************Start listing parent Methods****************
	**********************************************************/
	
	/* Add listing parent */
	public function addParent($listingID,$parentID) {
		
		$Tblsearchlistingparent = new Tblsearchlistingparent();
			$Tblsearchlistingparent->setListingID($listingID);
			$Tblsearchlistingparent->setParentID($parentID);
			$Tblsearchlistingparent->save();
			
		$theID = $Tblsearchlistingparent->getSearchListingParentID();
		
		return $theID;
	}
	
	/* clear all parent data for a listing */
	public function clearParents($listingID) {
		
		TblsearchlistingparentQuery::create()
		  ->filterByListingID($listingID)
		  ->delete();
		  
		return true;
		
	}
	
	// get list of listings by parent id
	public function getListingList($parentID) {
		
		$listingList = TblsearchlistingparentQuery::create()
  				->filterByParentID($parentID)
				->setFormatter('PropelArrayFormatter')
  				->find();
		
		return $listingList;
	
	}
	
	// get list of listings by parent id
	public function getListingLandingPageList($parentID) {
		
		$listingList = TblsearchlistingparentQuery::create()
  				->filterByParentID($parentID)
				->setFormatter('PropelArrayFormatter')
  				->find();
		
		return $listingList;
	
	}
	
	// get list of parent id's for a listing
	public function getListingParentList($listingID) {
		
		$parentList = TblsearchlistingparentQuery::create()
				->filterByListingID($listingID)
				->setFormatter('PropelArrayFormatter')
				->find();
				
		return $parentList;
		
	}
	
	/********************************************************
	*************** End listing parent Methods **************
	*********************************************************/
	
}
?>