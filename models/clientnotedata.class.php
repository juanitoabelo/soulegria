<?php

class ClientNoteData extends YunkData
{	
	/*********************************************************
	**************Start Abstract Methods**********************
	**********************************************************/
	
	/* Get a piece of data from a client note */
	public function getInfo($fieldName,$rowID) {
		$row = TblclientnotesQuery::create()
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
	
	/* Get a piece of data from a client note */
	public function getInfoAll($rowID) {
		$row = TblclientnotesQuery::create()
			->setFormatter('PropelArrayFormatter')
			->findPK($rowID);
		return $row;
	}
	
	/* Set a piece of data for a client note */
	public function setInfo($fieldName,$fieldValue,$rowID) {
		TblclientnotesQuery::create()
		  ->filterByClientNoteID($rowID)
		  ->update(array($fieldName => map_entities($fieldValue)));
		  
		return 1;	
	}
	
	/* set multiple values for a client note */
	public function setInfoArray($data,$rowID) {
		TblclientnotesQuery::create()
		  ->filterByClientNoteID($rowID)
		  ->update(array_map('map_entities',$data));
		  
		return 1;
	}

	/********************************************************
	*************** End Abstract Methods ********************
	*********************************************************/
	
	/*********************************************************
	**************Start Client Note Methods*******************
	**********************************************************/
	
	/* Add Client Note */
	public function addClientNote($clientID,$noteText,$enteredBy,$noteType) {
		$mysqlNow = $this->myDate->formatFromString(FMT_DATEMYSQL,"Now");
		
		$Tblclientnotes = new Tblclientnotes();
			$Tblclientnotes->setClientID($clientID);
			$Tblclientnotes->setNoteText(map_entities($noteText));
			$Tblclientnotes->setEnteredDate($mysqlNow);
			$Tblclientnotes->setEnteredBy($enteredBy);
			$Tblclientnotes->setNoteType($noteType);
			$Tblclientnotes->save();
		
		return 1;
	}
	
	/* Get Client Notes */
	public function getClientNotes($clientID) {
		$clientNotes = TblclientnotesQuery::create()
  				->filterByClientID($clientID)
				->setFormatter('PropelArrayFormatter')
  				->find();
		
		$clientNote = array();
		$x = 0;
		
		$user = Yunk::getModel('UserData');
		
		foreach ($clientNotes as $row) {
			$clientNote[$x]['ClientNoteID'] = $row['ClientNoteID'];
			$clientNote[$x]['ClientID'] = $row['ClientID'];
			$clientNote[$x]['NoteText'] = $row['NoteText'];
			$clientNote[$x]['EnteredDate'] = $this->myDate->formatFromString(FMT_DATEUS,$row['EnteredDate']);
			$clientNote[$x]['EnteredBy'] = $row['EnteredBy'];
			$clientNote[$x]['EnteredByName'] = $user->getInfo("fullname",$row['EnteredBy']);
			$clientNote[$x]['NoteType'] = $row['NoteType'];
			
			$x++;
		}
		return $clientNote;
	}
	
	public function getLastClientNote($clientID) {
		$clientNote = TblclientnotesQuery::create()
  				->filterByClientID($clientID)
  				->orderByClientNoteID('desc')
				->setFormatter('PropelArrayFormatter')
  				->findOne();
		
		return $clientNote;
	}
	
	/********************************************************
	*************** End Client Note Methods *****************
	*********************************************************/
	
}
?>