<?php

class ClientActivityData extends YunkData
{	
	/*********************************************************
	**************Start Abstract Methods**********************
	**********************************************************/
	
	/* Get a piece of data from a client activity */
	public function getInfo($fieldName,$rowID) {
		$row = TblclientactivityQuery::create()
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
	
	/* Get a piece of data from a client activity */
	public function getInfoAll($rowID) {
		$row = TblclientactivityQuery::create()
			->setFormatter('PropelArrayFormatter')
			->findPK($rowID);
		return $row;
	}
	
	/* Set a piece of data for a client activity */
	public function setInfo($fieldName,$fieldValue,$rowID) {
		TblclientactivityQuery::create()
		  ->filterByClientActivityID($rowID)
		  ->update(array($fieldName => map_entities($fieldValue)));
		  
		return 1;	
	}
	
	/* set multiple values for a client activity */
	public function setInfoArray($data,$rowID) {
		TblclientactivityQuery::create()
		  ->filterByClientActivityID($rowID)
		  ->update(array_map('map_entities',$data));
		  
		return 1;
	}

	/********************************************************
	*************** End Abstract Methods ********************
	*********************************************************/
	
	/*********************************************************
	**************Start Client Activity Methods***************
	**********************************************************/
	
	/* Add Client Activity */
	public function addClientActivity($clientID,$activityType) {
		$mysqlNow = $this->myDate->formatFromString(FMT_DATEMYSQL,"Now");
		
		$Tblclientactivity = new Tblclientactivity();
			$Tblclientactivity->setClientID($clientID);
			$Tblclientactivity->setActivityType($activityType);
			$Tblclientactivity->setActivityDate($mysqlNow);
			$Tblclientactivity->save();
		
		return 1;
	}
	
	/* Get Client Activity List */
	public function getClientActivity($clientID) {
		$activityType = new ActivityTypeData();
		
		$theType = array();
		$typeList = $activityType->getActivityTypeList();
		foreach ($typeList as $myType) {
			$theType[$myType['ActivityTypeID']] = $myType['ActivityName'];
		}
	
		$clientActivityList = TblclientactivityQuery::create()
  				->filterByClientID($clientID)
				->setFormatter('PropelArrayFormatter')
  				->find();
  				
  		foreach ($clientActivityList as $myKey => $myVal) {
  			$clientActivityList[$myKey]['TypeName'] = $theType[$myVal['ActivityType']];
  		}
		
		return $clientActivityList;
	}
	
	/********************************************************
	*************** End Client Activity Methods *************
	*********************************************************/
	
}
?>