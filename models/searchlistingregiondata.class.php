<?php

class SearchListingRegionData extends YunkData
{	
	/*********************************************************
	**************Start Abstract Methods**********************
	**********************************************************/
	
	/* Get a piece of data from a record */
	public function getInfo($fieldName,$rowID) {
		$row = TblsearchlistingregionQuery::create()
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
		$row = TblsearchlistingregionQuery::create()
			->setFormatter('PropelArrayFormatter')
			->findPK($rowID);
		return $row;
	}
	
	/* Set a piece of data for a record */
	public function setInfo($fieldName,$fieldValue,$rowID) {
		TblsearchlistingregionQuery::create()
		  ->filterBySearchListingRegionID($rowID)
		  ->update(array($fieldName => map_entities($fieldValue)));
		  
		return 1;	
	}
	
	/* set multiple values for a record */
	public function setInfoArray($data,$rowID) {
		TblsearchlistingregionQuery::create()
		  ->filterBySearchListingRegionID($rowID)
		  ->update(array_map('map_entities',$data));
		  
		return 1;
	}

	/********************************************************
	*************** End Abstract Methods ********************
	*********************************************************/
	
	/*********************************************************
	**************Start listing parent Methods****************
	**********************************************************/
	
	/* Add listing region */
	public function addRegion($listingID,$regionID) {
		
		$Tblsearchlistingregion = new Tblsearchlistingregion();
			$Tblsearchlistingregion->setSearchListingID($listingID);
			$Tblsearchlistingregion->setRegionID($regionID);
			$Tblsearchlistingregion->save();
			
		$theID = $Tblsearchlistingregion->getSearchListingRegionID();
		
		return $theID;
	}
	
	/* clear all region data for a listing */
	public function clearRegions($listingID) {
		
		TblsearchlistingregionQuery::create()
		  ->filterBySearchListingID($listingID)
		  ->delete();
		  
		return true;
		
	}
	
	// get list of listings by region id
	public function getListingList($regionID) {
		
		$listingList = TblsearchlistingregionQuery::create()
  				->filterByRegionID($regionID)
				->setFormatter('PropelArrayFormatter')
  				->find();
		
		return $listingList;
	
	}
	
	// get list of listings by region id
	public function getListingLandingPageList($regionID) {
		
		$listingList = TblsearchlistingregionQuery::create()
  				->filterByRegionID($regionID)
				->setFormatter('PropelArrayFormatter')
  				->find();
		
		return $listingList;
	
	}
	
	// get list of region id's for a listing
	public function getListingRegionList($listingID) {
		
		$regionList = TblsearchlistingregionQuery::create()
				->filterBySearchListingID($listingID)
				->setFormatter('PropelArrayFormatter')
				->find();
				
		return $regionList;
		
	}
	
	public function checkListingForRegion($listingID,$regionID) {
		
		$regionList = TblsearchlistingregionQuery::create()
				->filterBySearchListingID($listingID)
				->filterByRegionID($regionID)
				->setFormatter('PropelArrayFormatter')
				->find();
				
		$found = false;
		
		foreach ($regionList as $myRegion) {
			$found = true;
		}
				
		return $found;
		
	}
	
	/********************************************************
	*************** End listing region Methods **************
	*********************************************************/
	
}
?>