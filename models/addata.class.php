<?php

class AdData extends YunkData
{	
	
	/*********************************************************
	**************Start Abstract Methods**********************
	**********************************************************/
	
	/* Get a piece of data from an item */
	public function getInfo($fieldName,$rowID) {
		$row = TbladsQuery::create()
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
		$row = TbladsQuery::create()
			->setFormatter('PropelArrayFormatter')
			->findPK($rowID);
		return $row;
	}
	
	/* Set a piece of data for an item */
	public function setInfo($fieldName,$fieldValue,$rowID) {
		TbladsQuery::create()
		  ->filterByAdID($rowID)
		  ->update(array($fieldName => map_entities($fieldValue)));
		  
		return 1;	
	}
	
	/* set multiple values for an item */
	public function setInfoArray($data,$rowID) {
		TbladsQuery::create()
		  ->filterByAdID($rowID)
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
	public function getAdListBySlot($slotID,$status='Active') {
		
		// run the query
		$adList = TbladsQuery::create()
			->filterByAdSlotID($slotID)
			->filterByAdStatus($status)
			->setFormatter('PropelArrayFormatter')
			->find();
		
		return $adList;
		
	}
	
	/* Get List */
	public function getAdListByCompany($companyID) {
		
		// run the query
		$adList = TbladsQuery::create()
			->filterByAdCompanyID($companyID)
			->setFormatter('PropelArrayFormatter')
			->find();
		
		return $adList;
		
	}
	
	/* pick an ad for display on a slot */
	public function pickAd($slotID,$isRotate) {
		
		$tempList = $this->getAdListBySlot($slotID,'Active');
		
		$adList = array();
		
		foreach ($tempList as $myAd) {
			$adList[] = $myAd;
		}
		
		//if (is_array($adList)) {
			shuffle($adList);
			//$randKey = array_rand($adList);
			$randKey = 0;
			
			return $adList[$randKey];
		//} else {
		//	return false;
		//}
		
		
	}
	
	/* add activity */
	public function addAd($slotID,$imageURL,$linkURL,$companyID) {
		$mysqlNow = $this->myDate->formatFromString(FMT_DATEMYSQL,"Now");
	
		// create user record
		$Tblads = new Tblads();
			$Tblads->setAdSlotID($slotID);
			$Tblads->setAdImageURL($imageURL);
			$Tblads->setAdLinkURL($linkURL);
			$Tblads->setAdCompanyID($companyID);
			$Tblads->setAdStatus('Active');
			$Tblads->save();
			
		// fetch and return new id
		return $Tblads->getAdID();
	}

	/********************************************************
	*************** End Ad Methods **************************
	*********************************************************/
	
}
?>