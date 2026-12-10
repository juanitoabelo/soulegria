<?php

class FeedCurateData extends YunkData
{	
	/*********************************************************
	**************Start Abstract Methods**********************
	**********************************************************/
	
	/* Get a piece of data from a to do */
	public function getInfo($fieldName,$rowID) {
		$row = TblfeedcurateQuery::create()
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
	
	/* Get a piece of data from a to do */
	public function getInfoAll($rowID) {
		$row = TblfeedcurateQuery::create()
			->setFormatter('PropelArrayFormatter')
			->findPK($rowID);
		return $row;
	}
	
	/* Set a piece of data for a to do */
	public function setInfo($fieldName,$fieldValue,$rowID) {
		TblfeedcurateQuery::create()
		  ->filterByFeedCurateID($rowID)
		  ->update(array($fieldName => $fieldValue));
		  
		return 1;	
	}
	
	/* set multiple values for a to do */
	public function setInfoArray($data,$rowID) {
		TblfeedcurateQuery::create()
		  ->filterByFeedCurateID($rowID)
		  ->update($data);
		  
		return 1;
	}

	/********************************************************
	*************** End Abstract Methods ********************
	*********************************************************/
	
	/*********************************************************
	*************************Start Methods********************
	**********************************************************/
	
	public function add($rssURL,$keywords,$minChar,$status) {
		
		$Tblfeedcurate = new Tblfeedcurate();
			$Tblfeedcurate->setRSSURL($rssURL);
			$Tblfeedcurate->setKeywords($keywords);
			$Tblfeedcurate->setMinChar($minChar);
			$Tblfeedcurate->setStatus($status);
			$Tblfeedcurate->save();
			
		$feedCurateID = $Tblfeedcurate->getFeedCurateID();
		
		return $feedCurateID;
	}
	
	public function find() {
		
		$res = TblfeedcurateQuery::create()
			->setFormatter('PropelArrayFormatter')
			->find();
		
		return $res;
		
	}
	
	public function findRandom() {
		
		$res = TblfeedcurateQuery::create()
			->addAscendingOrderByColumn("rand()")
			->setFormatter('PropelArrayFormatter')
			->find();
		
		return $res;
		
	}
	
	/********************************************************
	********************* End to do Methods *****************
	*********************************************************/
	
}
?>