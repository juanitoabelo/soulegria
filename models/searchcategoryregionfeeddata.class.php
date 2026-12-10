<?php

class SearchCategoryRegionFeedData extends YunkData
{	
	/*********************************************************
	**************Start Abstract Methods**********************
	**********************************************************/
	
	/* Get a piece of data from a record */
	public function getInfo($fieldName,$rowID) {
		$row = TblsearchcategoryregionfeedsQuery::create()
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
		$row = TblsearchcategoryregionfeedsQuery::create()
			->setFormatter('PropelArrayFormatter')
			->findPK($rowID);
		return $row;
	}
	
	/* Set a piece of data for a record */
	public function setInfo($fieldName,$fieldValue,$rowID) {
		TblsearchcategoryregionfeedsQuery::create()
		  ->filterByCategoryRegionFeedID($rowID)
		  ->update(array($fieldName => $fieldValue));
		  
		return 1;	
	}
	
	/* set multiple values for a record */
	public function setInfoArray($data,$rowID) {
		TblsearchcategoryregionfeedsQuery::create()
		  ->filterByCategoryRegionFeedID($rowID)
		  ->update($data);
		  
		return 1;
	}

	/********************************************************
	*************** End Abstract Methods ********************
	*********************************************************/
	
	/*********************************************************
	******************Start Feed Methods**********************
	**********************************************************/
	
	/* Add  */
	public function add($catID,$regionState,$regionStatePart,$feedID) {
		
		$Tblsearchcategoryregionfeeds = new Tblsearchcategoryregionfeeds();
			$Tblsearchcategoryregionfeeds->setSearchCategoryID($catID);
			$Tblsearchcategoryregionfeeds->setRegionState($regionState);
			$Tblsearchcategoryregionfeeds->setRegionStatePart($regionStatePart);
			$Tblsearchcategoryregionfeeds->setFeedID($feedID);
			$Tblsearchcategoryregionfeeds->save();
			
		$CategoryRegionFeedID = $Tblsearchcategoryregionfeeds->getCategoryRegionFeedID();
				
		return $CategoryRegionFeedID;
	}
	
	public function deleteFeed($feedID) {
		TblsearchcategoryregionfeedsQuery::create()
			->filterByCategoryRegionFeedID($feedID)
			->delete();
			
		return true;
	}
	
	public function getFeedByCategory($catID) {
		$row = TblsearchcategoryregionfeedsQuery::create()
			->filterBySearchCategoryID($catID)
			->setFormatter('PropelArrayFormatter')
			->find();
		return $row;
	}
	
	public function getFeedByCategoryNoRegion($catID) {
		$result = TblsearchcategoryregionfeedsQuery::create()
			->filterBySearchCategoryID($catID)
			->setFormatter('PropelArrayFormatter')
			->find();
			
		$feed = new FeedListingData();
			
		foreach ($result as $row) {
			return $feed->getListByFeedRandom($row['FeedID'],6,0);
		}
		return $feed->getListByFeedRandom(1,6,0);	
		return 0;
	}
	
	public function getFeedByCategoryAndState($catID,$regionState) {
		$result = TblsearchcategoryregionfeedsQuery::create()
			->filterBySearchCategoryID($catID)
			->filterByRegionState($regionState)
			->filterByRegionStatePart('')
			->setFormatter('PropelArrayFormatter')
			->find();
			
		$feed = new FeedListingData();
		
			
		foreach ($result as $row) {
			return $feed->getListByFeedRandom($row['FeedID'],6,0);
		}
		return $feed->getListByFeedRandom(1,6,0);	
		return 0;
	}
	
	public function getFeedByCategoryAndStateAndPart($catID,$regionState,$regionStatePart) {
		$result = TblsearchcategoryregionfeedsQuery::create()
			->filterBySearchCategoryID($catID)
			->filterByRegionState($regionState)
			->filterByRegionStatePart($regionStatePart)
			->setFormatter('PropelArrayFormatter')
			->find();
			
		$feed = new FeedListingData();
			
		foreach ($result as $row) {
			return $feed->getListByFeedRandom($row['FeedID'],6,0);
		}
		return $feed->getListByFeedRandom(1,6,0);	
		return 0;
	}
	
	/********************************************************
	******************* End feed Methods ********************
	*********************************************************/
	
}
?>