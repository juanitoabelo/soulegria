<?php

class AdCategoryData extends YunkData
{	
	
	/*********************************************************
	**************Start Abstract Methods**********************
	**********************************************************/
	
	/* Get a piece of data from an item */
	public function getInfo($fieldName,$rowID) {
		$row = TbladcategoriesQuery::create()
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
		$row = TbladcategoriesQuery::create()
			->setFormatter('PropelArrayFormatter')
			->findPK($rowID);
		return $row;
	}
	
	/* Set a piece of data for an item */
	public function setInfo($fieldName,$fieldValue,$rowID) {
		TbladcategoriesQuery::create()
		  ->filterByAdCategoryID($rowID)
		  ->update(array($fieldName => map_entities($fieldValue)));
		  
		return 1;	
	}
	
	/* set multiple values for an item */
	public function setInfoArray($data,$rowID) {
		TbladcategoriesQuery::create()
		  ->filterByAdCategoryID($rowID)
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
	public function getAdListByCat($categoryID,$slotID = 0) {
		
		$ad = Yunk::getModel('AdData');
		
		// run the query
		$adList = TbladcategoriesQuery::create()
			->filterByCategoryID($categoryID)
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
	public function pickAd($categoryID,$slotID,$isRotate) {
	
		$tempList = $this->getAdListByCat($categoryID,$slotID);
		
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
	public function pickAdWithRegion($categoryID,$regionID,$slotID,$isRotate) {
	
		$tempList = $this->getAdListByCat($categoryID,$slotID);
		
		$adRegion = Yunk::getModel('AdRegionData');
		
		$adList = array();
		
		foreach ($tempList as $myAd) {
			if ($adRegion->checkAdRegion($myAd['AdID'],$regionID)) {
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
	
	public function checkAdCategory($adID,$categoryID) {
		$result = TbladcategoriesQuery::create()
		  		->filterByAdID($adID)
		  		->filterByCategoryID($categoryID)
		  		->find();
		  		
		foreach ($result as $row) {
			// found return true
			return true;
		} 
		  
		// not found return false
		return false;
	}
	
	/* add ad category */
	public function addAdCategory($adID,$catID) {
		// create record
		$Tbladcategories = new Tbladcategories();
			$Tbladcategories->setAdID($adID);
			$Tbladcategories->setCategoryID($catID);
			$Tbladcategories->save();
			
		// fetch and return new id
		return $Tbladcategories->getAdCategoryID();
	}
	
	/* remove ad category */
	public function removeAdCategory($adID,$categoryID) {
		TbladcategoriesQuery::create()
		  ->filterByAdID($adID)
		  ->filterByCategoryID($categoryID)
		  ->delete();
		  
		return 1;
	}
	
	/* remove ad categories */
	public function clearParents($adID) {
		TbladcategoriesQuery::create()
		  ->filterByAdID($adID)
		  ->delete();
		  
		return 1;
	}
	
	// get list of categories by parent id
	public function getCategoryList($adID) {
		
		$catList = TbladcategoriesQuery::create()
  				->filterByAdID($adID)
				->setFormatter('PropelArrayFormatter')
  				->find();
		
		return $catList;
	
	}

	/********************************************************
	*************** End Ad Methods **************************
	*********************************************************/
	
}
?>