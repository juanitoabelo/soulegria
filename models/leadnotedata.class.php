<?php

class LeadNoteData extends YunkData
{	
	/*********************************************************
	**************Start Abstract Methods**********************
	**********************************************************/
	
	/* Get a piece of data from a Lead note */
	public function getInfo($fieldName,$rowID) {
		$row = TblleadnotesQuery::create()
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
	
	/* Get a piece of data from a Lead note */
	public function getInfoAll($rowID) {
		$row = TblleadnotesQuery::create()
			->setFormatter('PropelArrayFormatter')
			->findPK($rowID);
		return $row;
	}
	
	/* Set a piece of data for a Lead note */
	public function setInfo($fieldName,$fieldValue,$rowID) {
		TblleadnotesQuery::create()
		  ->filterByLeadNoteID($rowID)
		  ->update(array($fieldName => map_entities($fieldValue)));
		  
		$mysqlNow = $this->myDate->formatFromString(FMT_DATEMYSQL,"Now");
		$lead = Yunk::getModel('LeadData');
		$lead->setInfo('LastModifiedDate',$mysqlNow,$rowID);
		  
		return 1;	
	}
	
	/* set multiple values for a Lead note */
	public function setInfoArray($data,$rowID) {
		TblleadnotesQuery::create()
		  ->filterByLeadNoteID($rowID)
		  ->update(array_map('map_entities',$data));
		  
		$mysqlNow = $this->myDate->formatFromString(FMT_DATEMYSQL,"Now");
		$lead = Yunk::getModel('LeadData');
		$lead->setInfo('LastModifiedDate',$mysqlNow,$rowID);
		  
		return 1;
	}

	/********************************************************
	*************** End Abstract Methods ********************
	*********************************************************/
	
	/*********************************************************
	**************Start Lead Note Methods*******************
	**********************************************************/
	
	/* Add Lead Note */
	public function addLeadNote($LeadID,$noteText,$enteredBy,$noteType) {
		$mysqlNow = $this->myDate->formatFromString(FMT_DATEMYSQL,"Now");
		
		$Tblleadnotes = new Tblleadnotes();
			$Tblleadnotes->setLeadID($LeadID);
			$Tblleadnotes->setNoteText(map_entities($noteText));
			$Tblleadnotes->setEnteredDate($mysqlNow);
			$Tblleadnotes->setEnteredBy($enteredBy);
			$Tblleadnotes->setNoteType($noteType);
			$Tblleadnotes->save();
			
		$lead = Yunk::getModel('LeadData');
		$lead->setInfo('LastModifiedDate',$mysqlNow,$LeadID);
		
		return 1;
	}
	
	/* Get Lead Notes */
	public function getLeadNotes($LeadID) {
		$LeadNotes = TblleadnotesQuery::create()
  				->filterByLeadID($LeadID)
				->setFormatter('PropelArrayFormatter')
  				->find();
		
		$LeadNote = array();
		$x = 0;
		
		$user = Yunk::getModel('UserData');
		
		foreach ($LeadNotes as $row) {
			$LeadNote[$x]['LeadNoteID'] = $row['LeadNoteID'];
			$LeadNote[$x]['LeadID'] = $row['LeadID'];
			$LeadNote[$x]['NoteText'] = $row['NoteText'];
			$LeadNote[$x]['EnteredDate'] = $this->myDate->formatFromString(FMT_DATEUS,$row['EnteredDate']);
			$LeadNote[$x]['EnteredBy'] = $row['EnteredBy'];
			$LeadNote[$x]['EnteredByName'] = $user->getInfo("fullname",$row['EnteredBy']);
			$LeadNote[$x]['NoteType'] = $row['NoteType'];
			
			$x++;
		}
		return $LeadNote;
	}
	
	public function getLastLeadNote($leadID) {
		$leadNote = TblleadnotesQuery::create()
  				->filterByLeadID($leadID)
  				->orderByLeadNoteID('desc')
				->setFormatter('PropelArrayFormatter')
  				->findOne();
		
		return $leadNote;
	}
	
	/* Get Lead Notes */
	public function moveLeadNotesToClient($LeadID,$clientID) {
		$LeadNotes = TblleadnotesQuery::create()
  				->filterByLeadID($LeadID)
				->setFormatter('PropelArrayFormatter')
  				->find();
		
		$LeadNote = array();
		$x = 0;
		
		$user = Yunk::getModel('UserData');
		
		foreach ($LeadNotes as $row) {
		
			$Tblclientnotes = new Tblclientnotes();
			$Tblclientnotes->setClientID($clientID);
			$Tblclientnotes->setNoteText(map_entities($row['NoteText']));
			$Tblclientnotes->setEnteredDate($row['EnteredDate']);
			$Tblclientnotes->setEnteredBy($row['EnteredBy']);
			$Tblclientnotes->setNoteType($row['NoteType']);
			$Tblclientnotes->save();
			
		}
		return true;
	}
	
	public function getUserLeadNoteStatsByDate($userID,$startDate,$endDate) {
		
		// date processing first
		$endDate = strtotime($endDate);
		$endDate = $endDate + 86400;
		$endDate = date("m/d/Y",$endDate);
		
		$startDate = $this->myDate->formatFromString(FMT_DATEMYSQL_START,$startDate);
		$endDate = $this->myDate->formatFromString(FMT_DATEMYSQL_START,$endDate);
		
		$result = TblleadnotesQuery::create()
  				->filterByEnteredBy($userID)
  				->where('Tblleadnotes.EnteredDate >= ?', $startDate)     
  				->where('Tblleadnotes.EnteredDate <= ?', $endDate)
				->setFormatter('PropelArrayFormatter')
  				->find();
  				
  		return count($result);
		
	}
	
	public function getBacklinksByDateRange($startDate,$endDate) {
		
		// date processing first
		$endDate = strtotime($endDate);
		$endDate = $endDate + 86400;
		$endDate = date("m/d/Y",$endDate);
		
		$startDate = $this->myDate->formatFromString(FMT_DATEMYSQL_START,$startDate);
		$endDate = $this->myDate->formatFromString(FMT_DATEMYSQL_START,$endDate);
		
		$result = TblleadnotesQuery::create()
  				->filterByNoteType(9)
  				->where('Tblleadnotes.EnteredDate >= ?', $startDate)     
  				->where('Tblleadnotes.EnteredDate <= ?', $endDate)
				->setFormatter('PropelArrayFormatter')
  				->find();
  			
  		$linkList = array();
  			
  		$lead = Yunk::getModel('LeadData');
  		$campaign = Yunk::getModel('CampaignData');
  		$user = Yunk::getModel('UserData');
  				
  		foreach ($result as $key => $val) {
	  		
	  		$leadDetails = $lead->getInfoAll($val['LeadID']);
	  		$userDetails = $user->getInfoAll($val['EnteredBy']);
	  		
	  		// get campaign name
	  		$campaignName = $campaign->getInfo('CampaignName',$leadDetails['CampaignID']);
	  		
	  		$linkList[$campaignName][] = array('Link' => $val['NoteText'], 'LinkDate' => $val['EnteredDate'], 'LinkBy' => $userDetails['FirstName'].' '.$userDetails['LastName']);
	  		
  		}
  		
  		return $linkList;
		
	}
	
	/********************************************************
	*************** End Lead Note Methods *****************
	*********************************************************/
	
}
?>