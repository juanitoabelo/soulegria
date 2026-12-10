<?php

class WebLogData extends YunkData
{	
	
	/*********************************************************
	**************Start Abstract Methods**********************
	**********************************************************/
	
	/* Get a piece of data from a web log item */
	public function getInfo($fieldName,$rowID) {
		$row = TblweblogQuery::create()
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
	
	/* Get a piece of data from a web log item */
	public function getInfoAll($rowID) {
		$row = TblweblogQuery::create()
			->setFormatter('PropelArrayFormatter')
			->findPK($rowID);
		return $row;
	}
	
	/* Set a piece of data for a web log item */
	public function setInfo($fieldName,$fieldValue,$rowID) {
		TblweblogQuery::create()
		  ->filterByWebLogID($rowID)
		  ->update(array($fieldName => map_entities($fieldValue)));
		  
		return 1;	
	}
	
	/* set multiple values for a web log item */
	public function setInfoArray($data,$rowID) {
		TblweblogQuery::create()
		  ->filterByWebLogID($rowID)
		  ->update(array_map('map_entities',$data));
		  
		return 1;
	}

	/********************************************************
	*************** End Abstract Methods ********************
	*********************************************************/
	
	/*********************************************************
	**************Start Web Log Methods***********************
	**********************************************************/
	
	/* Get Web Log List */
	public function getWebLogList() {
		// run the query
		$webLogList = TblweblogQuery::create()
			->setFormatter('PropelArrayFormatter')
			->find();
		
		return $webLogList;
	}
	
	/* Get Web Log List for a User */
	public function getWebLogListByUser($userID) {
		// run the query
		$webLogList = TblweblogQuery::create()
			->filterByUserID($userID)
			->setFormatter('PropelArrayFormatter')
			->find();
		
		return $webLogList;
	}
	
	/* add web log entry */
	public function addWebLog($userID,$logText,$ipAddress) {
		// get current date for database entry
		$mysqlNow = $this->myDate->formatFromString(FMT_DATEMYSQL,"Now");
		
		// create web log record
		$Tblweblog = new Tblweblog();
			$Tblweblog->setUserID($userID);
			$Tblweblog->setLogText(map_entities($logText));
			$Tblweblog->setIPAddress(map_entities($ipAddress));
			$Tblweblog->setLogDate($mysqlNow);
			$Tblweblog->save();
			
		// fetch and return new departmentid
		return $Tblweblog->getWebLogID();

	}

	/********************************************************
	*************** End Web Log Methods *********************
	*********************************************************/
	
}
?>