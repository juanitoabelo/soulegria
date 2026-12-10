<?php

class AdActivityData extends YunkData
{	
	
	/*********************************************************
	**************Start Abstract Methods**********************
	**********************************************************/
	
	/* Get a piece of data from an item */
	public function getInfo($fieldName,$rowID) {
		$row = TbladactivityQuery::create()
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
		$row = TbladactivityQuery::create()
			->setFormatter('PropelArrayFormatter')
			->findPK($rowID);
		return $row;
	}
	
	/* Set a piece of data for an item */
	public function setInfo($fieldName,$fieldValue,$rowID) {
		TbladactivityQuery::create()
		  ->filterByAdActivityID($rowID)
		  ->update(array($fieldName => map_entities($fieldValue)));
		  
		return 1;	
	}
	
	/* set multiple values for an item */
	public function setInfoArray($data,$rowID) {
		TbladactivityQuery::create()
		  ->filterByAdActivityID($rowID)
		  ->update(array_map('map_entities',$data));
		  
		return 1;
	}

	/********************************************************
	*************** End Abstract Methods ********************
	*********************************************************/
	
	/*********************************************************
	**************Start Ad Activity Methods*******************
	**********************************************************/
	
	/* Get List */
	public function getAdActivityList($adID,$isView,$isClick,$startDate='',$endDate='') {
		if ($startDate != '' && $endDate != '') {
			// prepare dates for query
			$endDate = strtotime($endDate);
			$endDate = $endDate + 86400;
			$endDate = date("m/d/Y",$endDate);
			
			$startDate = $this->myDate->formatFromString(FMT_DATEMYSQL_START,$startDate);
			$endDate = $this->myDate->formatFromString(FMT_DATEMYSQL_START,$endDate);
				
			// run the query
			$activityTypeList = TblclientcampaignsQuery::create()
				->condition('cond0', 'Tbladactivity.AdID = ?', $adID)
				->condition('cond1', 'Tbladactivity.IsView = ?', $isView)
				->condition('cond2', 'Tbladactivity.IsClick = ?', $isClick)
				->condition('cond3', 'Tbladactivity.ActivityDate > ?', $startDate)
				->condition('cond4', 'Tbladactivity.ActivityDate < ?', $endDate)
				->where(array('cond0', 'cond1', 'cond2', 'cond3', 'cond4'), 'and')
				->setFormatter('PropelArrayFormatter')
				->find();
		} else {
			// run the query
			$activityTypeList = TbladactivityQuery::create()
				->filterByAdID($adID)
				->filterByIsView($isView)
				->filterByIsClick($isClick)
				->setFormatter('PropelArrayFormatter')
				->find();
		}
		
		return $activityTypeList;
	}
	
	/* add activity */
	public function addAdActivity($adID,$isView,$isClick,$ipAddress) {
		$mysqlNow = $this->myDate->formatFromString(FMT_DATEMYSQL,"Now");
	
		// create user record
		$Tbladactivity = new Tbladactivity();
			$Tbladactivity->setAdID($adID);
			$Tbladactivity->setIsView($isView);
			$Tbladactivity->setIsClick($isClick);
			$Tbladactivity->setIPAddress($ipAddress);
			$Tbladactivity->setActivityDate($mysqlNow);
			$Tbladactivity->save();
			
		// fetch and return new id
		return $Tbladactivity->getAdActivityID();
	}

	/********************************************************
	*************** End Ad Activity Methods *****************
	*********************************************************/
	
}
?>