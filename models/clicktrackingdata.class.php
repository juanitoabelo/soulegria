<?php

class ClickTrackingData extends YunkData
{	
	/*********************************************************
	**************Start Abstract Methods**********************
	**********************************************************/
	
	/* Get a piece of data from a click tracking item */
	public function getInfo($fieldName,$rowID) {
		$row = TblclicktrackingQuery::create()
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
	
	/* Get a piece of data from a click tracking item */
	public function getInfoAll($rowID) {
		$row = TblclicktrackingQuery::create()
			->setFormatter('PropelArrayFormatter')
			->findPK($rowID);
		return $row;
	}
	
	/* Set a piece of data for a click tracking item */
	public function setInfo($fieldName,$fieldValue,$rowID) {
		TblclicktrackingQuery::create()
		  ->filterByClickID($rowID)
		  ->update(array($fieldName => map_entities($fieldValue)));
		  
		return 1;	
	}
	
	/* set multiple values for a click tracking item */
	public function setInfoArray($data,$rowID) {
		TblclicktrackingQuery::create()
		  ->filterByClickID($rowID)
		  ->update(array_map('map_entities',$data));
		  
		return 1;
	}

	/********************************************************
	*************** End Abstract Methods ********************
	*********************************************************/
	
	/*********************************************************
	**************Start Click Tracking Methods****************
	**********************************************************/
	
	/* Get Click Data */
	public function getClickData($searchBy,$searchVal,$startDate,$endDate) {
		// date processing first
		$endDate = strtotime($endDate);
		$endDate = $endDate + 86400;
		$endDate = date("m/d/Y",$endDate);
		
		$startDate = $this->myDate->formatFromString(FMT_DATEMYSQL,$startDate);
		$endDate = $this->myDate->formatFromString(FMT_DATEMYSQL,$endDate);
	
		// run the query
		$clickTrackingList = TblclicktrackingQuery::create()
			->condition('cond1', 'Tblclicktracking.'+searchBy+' = ?', $searchVal)     
			->condition('cond2', 'Tblclicktracking.ClickDate >= ?', $startDate)     
  			->condition('cond3', 'Tblclicktracking.ClickDate <= ?', $endDate)
  			->where(array('cond1', 'cond2', 'cond3'), 'and')  
			->setFormatter('PropelArrayFormatter')
			->find();
		
		return $clickTrackingList;
	}
	
	/* add click data */
	public function addClickData($campaignID,$publisherID,$subID,$subID2,$landingPageID,$productID,$companyID,$ipAddress) {
		$mysqlNow = $this->myDate->formatFromString(FMT_DATEMYSQL,"Now");
		
		// create click record
		$Tblclicktracking = new Tblclicktracking();
			$Tblclicktracking->setCampaignID($campaignID);
			$Tblclicktracking->setPublisherID($publisherID);
			$Tblclicktracking->setSubID($subID);
			$Tblclicktracking->setSubID2($subID2);
			$Tblclicktracking->setLandingPageID($landingPageID);
			$Tblclicktracking->setProductID($productID);
			$Tblclicktracking->setCompanyID($companyID);
			$Tblclicktracking->setClickDate($mysqlNow);
			$Tblclicktracking->setIPAddress(map_entities($ipAddress));
			$Tblclicktracking->save();	
			
		// fetch and return new fulfillmentid
		return $Tblclicktracking->getClickID();
	}

	/********************************************************
	*************** End Click Tracking Methods **************
	*********************************************************/
	
}
?>