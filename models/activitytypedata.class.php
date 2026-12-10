<?php

class ActivityTypeData extends YunkData
{	
	
	/*********************************************************
	**************Start Abstract Methods**********************
	**********************************************************/
	
	/* Get a piece of data from an activity type */
	public function getInfo($fieldName,$rowID) {
		$row = TblactivitytypeQuery::create()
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
	
	/* Get a piece of data from an activity type */
	public function getInfoAll($rowID) {
		$row = TblactivitytypeQuery::create()
			->setFormatter('PropelArrayFormatter')
			->findPK($rowID);
		return $row;
	}
	
	/* Set a piece of data for an activity type */
	public function setInfo($fieldName,$fieldValue,$rowID) {
		TblactivitytypeQuery::create()
		  ->filterByActivityTypeID($rowID)
		  ->update(array($fieldName => map_entities($fieldValue)));
		  
		return 1;	
	}
	
	/* set multiple values for an activity type */
	public function setInfoArray($data,$rowID) {
		TblactivitytypeQuery::create()
		  ->filterByActivityTypeID($rowID)
		  ->update(array_map('map_entities',$data));
		  
		return 1;
	}

	/********************************************************
	*************** End Abstract Methods ********************
	*********************************************************/
	
	/*********************************************************
	**************Start Activity Type Methods*****************
	**********************************************************/
	
	/* Get Activity Type List */
	public function getActivityTypeList() {
		// run the query
		$activityTypeList = TblactivitytypeQuery::create()
			->setFormatter('PropelArrayFormatter')
			->find();
		
		return $activityTypeList;
	}
	
	/* add activity type */
	public function addActivityType($activityName) {
		// create user record
		$Tblactivitytype = new Tblactivitytype();
			$Tblactivitytype->setActivityName(map_entities($activityName));
			$Tblactivitytype->save();
			
		// fetch and return new userid
		return $Tblactivitytype->getActivityTypeID();
	}

	/********************************************************
	*************** End Activity Type Methods ***************
	*********************************************************/
	
}
?>