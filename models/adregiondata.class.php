<?php

class AdRegionData extends YunkData
{	
	
	/*********************************************************
	**************Start Abstract Methods**********************
	**********************************************************/
	
	/* Get a piece of data from an item */
	public function getInfo($fieldName,$rowID) {
		$row = TbladregionsQuery::create()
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
	
	/* Get a piece of data from an item */
	public function getInfoAll($rowID) {
		$row = TbladregionsQuery::create()
			->setFormatter('PropelArrayFormatter')
			->findPK($rowID);
		return $row;
	}
	
	/* Set a piece of data for an item */
	public function setInfo($fieldName,$fieldValue,$rowID) {
		TbladregionsQuery::create()
		  ->filterByAdRegionID($rowID)
		  ->update(array($fieldName => map_entities($fieldValue)));
		  
		return 1;	
	}
	
	/* set multiple values for an item */
	public function setInfoArray($data,$rowID) {
		TbladregionsQuery::create()
		  ->filterByAdRegionID($rowID)
		  ->update(array_map('map_entities',$data));
		  
		return 1;
	}

	/********************************************************
	*************** End Abstract Methods ********************
	*********************************************************/
	
	/*********************************************************
	**************Start Ad Methods****************************
	**********************************************************/
	
	/* Get List */
	public function getAdListByRegion($regionID,$slotID = 0) {
		
		$ad = Yunk::getModel('AdData');
		
		// run the query
		$adList = TbladregionsQuery::create()
			->filterByRegionID($regionID)
			->setFormatter('PropelArrayFormatter')
			->find();
		
		// get info for each ad, and filter so we only get relevant ad's	
		foreach ($adList as $myKey => $myAd) {
			$adDetails = $ad->getInfoAll($myAd['AdID']);
			
			if ((!$slotID || $adDetails['AdSlotID'] == $slotID) && $adDetails['AdStatus'] == 'Active') {
				$adList[$myKey]['Ad'] = $adDetails;
			}
		
		}
		
		return $adList;
		
	}
	
	/* pick an ad for display on a slot */
	public function pickAd($regionID,$slotID,$isRotate) {
		
		$tempList = $this->getAdListByRegion($regionID,$slotID);
		
		$adList = array();
		
		foreach ($tempList as $myAd) {
			$adList[] = $myAd;
		}

		if (is_array($adList) && count($adList)) {
			shuffle($adList);
			
			$randKey = 0;
			
			return $adList[$randKey];
		} else {
			return false;
		}
		
	}
	
	/* pick an ad for display on a slot */
	public function pickAdWithCategory($regionID,$categoryID,$slotID,$isRotate) {
	
		$tempList = $this->getAdListByRegion($regionID,$slotID);
		
		$adCategory = Yunk::getModel('AdCategoryData');
		
		$adList = array();
		
		foreach ($tempList as $myAd) {
			if ($adCategory->checkAdCategory($myAd['AdID'],$categoryID)) {
				$adList[] = $myAd;
			}
		}
		
		if (is_array($adList) && count($adList)) {
			shuffle($adList);
			
			$randKey = 0;
			
			return $adList[$randKey];
		} else {
			return false;
		}
		
	}
	
	public function checkAdRegion($adID,$regionID) {
		$result = TbladregionsQuery::create()
		  		->filterByAdID($adID)
		  		->filterByRegionID($regionID)
		  		->find();
		  		
		foreach ($result as $row) {
			// found return true
			return true;
		} 
		  
		// not found return false
		return false;
	}
	
	/* add ad region */
	public function addAdRegion($adID,$regionID) {
		// create record
		$Tbladregions = new Tbladregions();
			$Tbladregions->setAdID($adID);
			$Tbladregions->setRegionID($regionID);
			$Tbladregions->save();
			
		// fetch and return new id
		return $Tbladregions->getAdRegionID();
	}
	
	/* remove ad category */
	public function removeAdRegion($adID,$regionID) {
		TbladregionsQuery::create()
		  ->filterByAdID($adID)
		  ->filterByRegionID($regionID)
		  ->delete();
		  
		return 1;
	}
	
	/* remove ad category */
	public function clearRegions($adID) {
		TbladregionsQuery::create()
		  ->filterByAdID($adID)
		  ->delete();
		  
		return 1;
	}
	
	// get list of region id's for ad
	public function getAdRegionList($adID) {
		
		$regionList = TbladregionsQuery::create()
				->filterByAdID($adID)
				->setFormatter('PropelArrayFormatter')
				->find();
				
		return $regionList;
		
	}

	/********************************************************
	*************** End Ad Methods **************************
	*********************************************************/
	
}
?>