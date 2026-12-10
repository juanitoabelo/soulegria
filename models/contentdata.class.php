<?php	 	

class ContentData extends YunkData
{	
	
	/*********************************************************
	**************Start Abstract Methods**********************
	**********************************************************/
	
	/* Get a piece of data from a record */
	public function getInfo($fieldName,$rowID) {
		$row = TblcontentQuery::create()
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
	
	/* Get a piece of data from a record */
	public function getInfoAll($rowID) {
		$row = TblcontentQuery::create()
			->setFormatter('PropelArrayFormatter')
			->findPK($rowID);
		return $row;
	}
	
	/* Set a piece of data for a record */
	public function setInfo($fieldName,$fieldValue,$rowID) {
		TblcontentQuery::create()
		  ->filterByContentID($rowID)
		  ->update(array($fieldName => map_entities($fieldValue)));
		  
		return 1;	
	}
	
	/* set multiple values for a record */
	public function setInfoArray($data,$rowID) {
		TblcontentQuery::create()
		  ->filterByContentID($rowID)
		  ->update(array_map('map_entities',$data));
		  
		return 1;
	}

	/********************************************************
	*************** End Abstract Methods ********************
	*********************************************************/
	
	/*********************************************************
	**************Start Content Methods***********************
	**********************************************************/
	
	/* Get Company List */
	public function getContentList() {
		// run the query
		$tempList = TblcontentQuery::create()
			->setFormatter('PropelArrayFormatter')
			->find();
			
		return $tempList;
	}
	
	public function searchContent($searchBy,$searchVal,$searchBy2,$searchVal2,$limitStart,$limitEnd) {
		$searchBy = 'filterBy'.$searchBy;
		$searchBy2 = 'filterBy'.$searchBy2;
		
		if (!isset($_SESSION['ContentSearch']['OrderBy'])) {
			$_SESSION['ContentSearch']['OrderBy'] = 'ContentID';
			$_SESSION['ContentSearch']['TheOrder'] = 'asc';
		}
		
		if ($_SESSION['User']['CompanyID'] != 1) {
			// run the query
			$tempList = TblcontentQuery::create()
				->_if($searchBy != 'filterBy')
					->$searchBy($searchVal.'%')
				->_endif()
				->_if($searchBy2 != 'filterBy')
					->$searchBy2($searchVal2.'%')
				->_endif()
				->filterByCompanyID($_SESSION['User']['CompanyID'])
				->orderBy($_SESSION['ContentSearch']['OrderBy'],$_SESSION['ContentSearch']['TheOrder'])
				->setFormatter('PropelArrayFormatter')
				->offset($limitStart)
				->limit($limitEnd)
				->find();
		} elseif (!isset($_SESSION['User']['Permissions']['contentadmin'])) {
			// run the query
			$tempList = TblcontentQuery::create()
				->_if($searchBy != 'filterBy')
					->$searchBy($searchVal.'%')
				->_endif()
				->_if($searchBy2 != 'filterBy')
					->$searchBy2($searchVal2.'%')
				->_endif()
				->filterByAssignedTo($_SESSION['User']['UserID'])
				->orderBy($_SESSION['ContentSearch']['OrderBy'],$_SESSION['ContentSearch']['TheOrder'])
				->setFormatter('PropelArrayFormatter')
				->offset($limitStart)
				->limit($limitEnd)
				->find();
		} else {
			// run the query
			$tempList = TblcontentQuery::create()
				->_if($searchBy != 'filterBy')
					->$searchBy($searchVal.'%')
				->_endif()
				->_if($searchBy2 != 'filterBy')
					->$searchBy2($searchVal2.'%')
				->_endif()
				->orderBy($_SESSION['ContentSearch']['OrderBy'],$_SESSION['ContentSearch']['TheOrder'])
				->setFormatter('PropelArrayFormatter')
				->offset($limitStart)
				->limit($limitEnd)
				->find();	
		}
		
		return $tempList;
	}
	
	public function searchContentBySchool($companyID,$startDate,$endDate) {
		
		$endDate = strtotime($endDate);
		$endDate = $endDate + 86400;
		$endDate = date("m/d/Y",$endDate);
		
		$startDate = $this->myDate->formatFromString(FMT_DATEMYSQL,$startDate);
		$endDate = $this->myDate->formatFromString(FMT_DATEMYSQL,$endDate);
		
		// run the query
		$tempList = TblcontentQuery::create()
			->condition('cond1', 'Tblcontent.CompanyID = ?', $companyID)       
  			->condition('cond2', 'Tblcontent.EnteredDate > ?', $startDate)
  			->condition('cond3', 'Tblcontent.EnteredDate < ?', $endDate)   
			->where(array('cond1', 'cond2', 'cond3'), 'and')
			->setFormatter('PropelArrayFormatter')
			->find();	
		
		return $tempList;
	}
	
	/* add content */
	public function addContent($companyID,$assignedTo,$contentType,$contentTitle,$frontEndURL,$backEndURL,$status,$dateCompleted,$submitted,$managerNotes,$writerNotes) {
			
		$mysqlNow = $this->myDate->formatFromString(FMT_DATEMYSQL,"Now");
			
		// create company record
		$Tblcontent = new Tblcontent();
			$Tblcontent->setCompanyID($companyID);
			$Tblcontent->setEnteredBy(Yunk::getSessionUserVar('UserID'));
			$Tblcontent->setAssignedTo($assignedTo);
			$Tblcontent->setContentType($contentType);
			$Tblcontent->setContentTitle($contentTitle);
			$Tblcontent->setFrontEndURL($frontEndURL);
			$Tblcontent->setBackEndURL($backEndURL);
			$Tblcontent->setStatus($status);
			$Tblcontent->setEnteredDate($mysqlNow);
			$Tblcontent->setIsSubmitted($submitted);
			$Tblcontent->setContentManagerNotes($managerNotes);
			$Tblcontent->setContentWriterNotes($writerNotes);
			
			if ($dateCompleted != '') {
				$dateCompleted = $this->myDate->formatFromString(FMT_DATEMYSQL,$dateCompleted);
				
				$Tblcontent->setCompletedDate($dateCompleted);
			}
			
			$Tblcontent->save();
			
		// fetch and return new contentid
		return $Tblcontent->getContentID();

	}
	
	public function deleteContent($contentID) {
		TblcontentQuery::create()
			->filterByContentID($contentID)
			->delete();
			
		return true;
	}
	
	public function addContentImport($companyID,$assignedTo,$contentType,$contentTitle,$frontEndURL,$backEndURL,$status,$enteredDate,$dateCompleted,$submitted,$managerNotes,$writerNotes,$enteredBy) {
			
		$enteredDate = $this->myDate->formatFromString(FMT_DATEMYSQL,$enteredDate);
			
		// create company record
		$Tblcontent = new Tblcontent();
			$Tblcontent->setCompanyID($companyID);
			$Tblcontent->setEnteredBy($enteredBy);
			$Tblcontent->setAssignedTo($assignedTo);
			$Tblcontent->setMatchUserID($matchUserID);
			$Tblcontent->setContentType($contentType);
			$Tblcontent->setContentTitle($contentTitle);
			$Tblcontent->setFrontEndURL($frontEndURL);
			$Tblcontent->setBackEndURL($backEndURL);
			$Tblcontent->setStatus($status);
			$Tblcontent->setEnteredDate($enteredDate);
			$Tblcontent->setContentManagerNotes($managerNotes);
			$Tblcontent->setContentWriterNotes($writerNotes);
			
		if ($dateCompleted != '') {
			$dateCompleted = $this->myDate->formatFromString(FMT_DATEMYSQL,$dateCompleted);
			
			$Tblcontent->setCompletedDate($dateCompleted);
		}
		
		if ($submitted == 'Yes') {
			$Tblcontent->setIsSubmitted(1);
		} else {
			$Tblcontent->setIsSubmitted(0);
		}
			
			$Tblcontent->save();
			
		// fetch and return new contentid
		return $Tblcontent->getContentID();

	}

	/********************************************************
	*************** End Content Methods *********************
	*********************************************************/
	
}
?>