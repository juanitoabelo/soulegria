<?php	 	

class FeedData extends YunkData
{	
	/*********************************************************
	**************Start Abstract Methods**********************
	**********************************************************/
	
	/* Get a piece of data from a record */
	public function getInfo($fieldName,$rowID) {
		$row = TblfeedsQuery::create()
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
		$row = TblfeedsQuery::create()
			->setFormatter('PropelArrayFormatter')
			->findPK($rowID);
		return $row;
	}
	
	/* Set a piece of data for a record */
	public function setInfo($fieldName,$fieldValue,$rowID) {
		TblfeedsQuery::create()
		  ->filterByFeedID($rowID)
		  ->update(array($fieldName => $fieldValue));
		  
		return 1;	
	}
	
	/* set multiple values for a record */
	public function setInfoArray($data,$rowID) {
		TblfeedsQuery::create()
		  ->filterByFeedID($rowID)
		  ->update($data);
		  
		return 1;
	}

	/********************************************************
	*************** End Abstract Methods ********************
	*********************************************************/
	
	/*********************************************************
	*****************Start feed Methods***********************
	**********************************************************/
	
	/* Add feed */
	public function addFeed($feedName) {
		
		$feedName = trim($feedName);
	
		$safeForURL = $this->filterForURL($feedName);
		
		$baseSafeForURL = $safeForURL;
			
		// check to make sure domain key doesnt exist
		$x = 1;
		while ($this->checkFeedByDomainKey($safeForURL)) {
			$x++;
			$safeForURL = $baseSafeForURL.'-'.$x;
		}
		
		$Tblfeeds = new Tblfeeds();
			$Tblfeeds->setFeedName(map_entities($feedName));
			$Tblfeeds->setDomainKey($safeForURL);
			$Tblfeeds->save();
			
		$feedID = $Tblfeeds->getFeedID();
		
		return $feedID;
	}
	
	// get list of feeds 
	public function getFeedList($status) {
		
		if ($status != '') {
			$results = TblfeedsQuery::create()
				->filterByFeedStatus($status)
				->setFormatter('PropelArrayFormatter')
				->find();
		} else {
			$results = TblfeedsQuery::create()
				->setFormatter('PropelArrayFormatter')
				->find();
		}
		
		return $results;
	
	}
	
	public function getFeedByDomainKey($key) {
				
		$results = TblfeedsQuery::create()
			->filterByDomainKey($key)
			->setFormatter('PropelArrayFormatter')
			->findOne();
		
		return $results;
	
	}
	
	public function checkFeedByDomainKey($dkey) {
		
		$row = TblfeedsQuery::create()
			->filterByDomainKey($dkey)
			->setFormatter('PropelArrayFormatter')
			->find();
			
		foreach ($row as $item) {
			return true;
		}
		
		return false;
		
	}
	
	/********************************************************
	****************** End feed Methods *********************
	*********************************************************/
	
}
?>