<?php

class ToDoData extends YunkData
{	
	/*********************************************************
	**************Start Abstract Methods**********************
	**********************************************************/
	
	/* Get a piece of data from a to do */
	public function getInfo($fieldName,$rowID) {
		$row = TbltodoQuery::create()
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
		$row = TbltodoQuery::create()
			->setFormatter('PropelArrayFormatter')
			->findPK($rowID);
		return $row;
	}
	
	/* Set a piece of data for a to do */
	public function setInfo($fieldName,$fieldValue,$rowID) {
		TbltodoQuery::create()
		  ->filterByToDoID($rowID)
		  ->update(array($fieldName => map_entities($fieldValue)));
		  
		return 1;	
	}
	
	/* set multiple values for a to do */
	public function setInfoArray($data,$rowID) {
		TbltodoQuery::create()
		  ->filterByToDoID($rowID)
		  ->update(array_map('map_entities',$data));
		  
		return 1;
	}

	/********************************************************
	*************** End Abstract Methods ********************
	*********************************************************/
	
	/*********************************************************
	**************Start to do Methods*******************
	**********************************************************/
	
	/* Add to do */
	public function addToDo($userID,$reminderDate,$toDoText) {
		$mysqlNow = $this->myDate->formatFromString(FMT_DATEMYSQL,"Now");
		$reminderDate = $this->myDate->formatFromString(FMT_DATEMYSQL,$reminderDate);
		
		$Tbltodo = new Tbltodo();
			$Tbltodo->setUserID($userID);
			$Tbltodo->setToDoText(map_entities($toDoText));
			$Tbltodo->setCreatedDate($mysqlNow);
			$Tbltodo->setReminderDate($reminderDate);
			$Tbltodo->setStatus('Active');
			$Tbltodo->save();
		
		return $Tbltodo->getToDoID();
	}
	
	public function addLeadToDo($userID,$reminderDate,$toDoText,$leadID) {
		$mysqlNow = $this->myDate->formatFromString(FMT_DATEMYSQL,"Now");
		$reminderDate = $this->myDate->formatFromString(FMT_DATEMYSQL,$reminderDate);
		
		$Tbltodo = new Tbltodo();
			$Tbltodo->setUserID($userID);
			$Tbltodo->setToDoText(map_entities($toDoText));
			$Tbltodo->setCreatedDate($mysqlNow);
			$Tbltodo->setReminderDate($reminderDate);
			$Tbltodo->setStatus('Active');
			$Tbltodo->setLeadID($leadID);
			$Tbltodo->save();
		
		return $Tbltodo->getToDoID();
	}
	
	public function addClientToDo($userID,$reminderDate,$toDoText,$clientID) {
		$mysqlNow = $this->myDate->formatFromString(FMT_DATEMYSQL,"Now");
		$reminderDate = $this->myDate->formatFromString(FMT_DATEMYSQL,$reminderDate);
		
		$Tbltodo = new Tbltodo();
			$Tbltodo->setUserID($userID);
			$Tbltodo->setToDoText(map_entities($toDoText));
			$Tbltodo->setCreatedDate($mysqlNow);
			$Tbltodo->setReminderDate($reminderDate);
			$Tbltodo->setStatus('Active');
			$Tbltodo->setClientID($clientID);
			$Tbltodo->save();
		
		return $Tbltodo->getToDoID();
	}
	
	public function markDone($toDoID) {
		$mysqlNow = $this->myDate->formatFromString(FMT_DATEMYSQL,"Now");
		
		$updateInfo['Status'] = 'Done';
		$updateInfo['FinishedDate'] = $mysqlNow;
		
		$this->setInfoArray($updateInfo,$toDoID);
		  
		return 1;
	}
	
	/* Get to dos */
	public function getToDo($userID) {
		$ToDo = TbltodoQuery::create()
  				->filterByUserID($userID)
  				->filterByStatus('Active')
				->setFormatter('PropelArrayFormatter')
  				->find();
		
		return $ToDo;
	}
	
	public function getToDoByClient($clientID,$userID) {
		$ToDo = TbltodoQuery::create()
				->filterByClientID($clientID)
  				->filterByUserID($userID)
  				->filterByStatus('Active')
				->setFormatter('PropelArrayFormatter')
  				->find();
		
		return $ToDo;
	}
	
	public function getToDoByLead($leadID,$userID) {
		$ToDo = TbltodoQuery::create()
				->filterByLeadID($leadID)
  				->filterByUserID($userID)
  				->filterByStatus('Active')
				->setFormatter('PropelArrayFormatter')
  				->find();
		
		return $ToDo;
	}
	
	public function getToDoStatsByDate($userID,$startDate,$endDate) {
		
		// date processing first
		$endDate = strtotime($endDate);
		$endDate = $endDate + 86400;
		$endDate = date("m/d/Y",$endDate);
		
		$startDate = $this->myDate->formatFromString(FMT_DATEMYSQL_START,$startDate);
		$endDate = $this->myDate->formatFromString(FMT_DATEMYSQL_START,$endDate);
		
		$nowDate = $this->myDate->formatFromString(FMT_DATEMYSQL_START,'now');
		
		$returnStats = array();
		
		$ToDo = TbltodoQuery::create()
  				->filterByUserID($userID)
  				->filterByStatus('Done')
  				->where('Tbltodo.FinishedDate >= ?', $startDate)     
  				->where('Tbltodo.FinishedDate <= ?', $endDate)
				->setFormatter('PropelArrayFormatter')
  				->find();
  				
  		$returnStats['DoneCount'] = count($ToDo);
  		
  		$ToDo = TbltodoQuery::create()
  				->filterByUserID($userID)
  				->filterByStatus('Active')
				->setFormatter('PropelArrayFormatter')
  				->find();
		
		$returnStats['ActiveCount'] = count($ToDo);
		
		$ToDo = TbltodoQuery::create()
  				->filterByUserID($userID)
  				->where('Tbltodo.CreatedDate >= ?', $startDate)     
  				->where('Tbltodo.CreatedDate <= ?', $endDate)
				->setFormatter('PropelArrayFormatter')
  				->find();
		
		$returnStats['NewCount'] = count($ToDo);
		
		$ToDo = TbltodoQuery::create()
  				->filterByUserID($userID)
  				->where('Tbltodo.ReminderDate < ?', $nowDate)     
  				->where('Tbltodo.FinishedDate Is Null')
				->setFormatter('PropelArrayFormatter')
  				->find();
  				
  		$returnStats['PastDueCount'] = count($ToDo);
  		
		return $returnStats;
	}
	
	/********************************************************
	*************** End to do Methods *****************
	*********************************************************/
	
}
?>