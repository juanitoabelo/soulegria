<?php	 	

class LeadData extends YunkData
{	
	/* Override Constructer. Initialize all objects */
	public function __construct() {
		if (!isset($_SESSION)) {
		    session_start();
		}
		$this->createLogin();
		$this->createDate();
		$this->createMail();  
		$this->createCache();
	}
	
	/*********************************************************
	**************Start Abstract Methods**********************
	**********************************************************/
	
	/* Get a piece of data from a Lead */
	public function getInfo($fieldName,$rowID) {
		$row = TblleadsQuery::create()
			->setFormatter('PropelArrayFormatter')
			->findPK($rowID);
		
		if ($row) {
			switch ($fieldName) {
			case "fullname":
				$tempData = $row['FirstName'] . " " . $row['LastName'];
			break;
			default:
				if (array_key_exists($fieldName,$row)) {
					$tempData = $row[$fieldName];
				} else {
					$tempData = "";
				}
			break;
			}
		} else {
			$tempData = "";
		}
		return $tempData;
	}
	
	/* Get a piece of data from a Lead */
	public function getInfoAll($rowID) {
		$row = TblleadsQuery::create()
			->setFormatter('PropelArrayFormatter')
			->findPK($rowID);
		return $row;
	}
	
	/* Set a piece of data for a Lead */
	public function setInfo($fieldName,$fieldValue,$rowID) {
		if ($fieldName == 'Status') {
			$mysqlNow = $this->myDate->formatFromString(FMT_DATEMYSQL,"Now");
			$this->setInfo('StatusDate',$mysqlNow,$rowID);
		}
		if ($fieldName != 'LastModifiedDate') {
			$mysqlNow = $this->myDate->formatFromString(FMT_DATEMYSQL,"Now");
			$this->setInfo('LastModifiedDate',$mysqlNow,$rowID);
		}
	
		TblleadsQuery::create()
		  ->filterByLeadID($rowID)
		  ->update(array($fieldName => map_entities($fieldValue)));
		  
		return 1;	
	}
	
	/* set multiple values for a Lead */
	public function setInfoArray($data,$rowID) {
		// check to see if we are updating status
		// if we are then check to see if it is changed
		// if it has changed then we need to update the status date
		if (isset($data['Status'])) {
			$testStatus = $this->getInfo('Status',$rowID);
			if ($testStatus != $data['Status']) {
				$mysqlNow = $this->myDate->formatFromString(FMT_DATEMYSQL,"Now");
				
				if (!isset($data['StatusDate'])) {
					$data['StatusDate'] = $mysqlNow;
				}
			}
		}
		if (!isset($data['LastModifiedDate'])) {
			$mysqlNow = $this->myDate->formatFromString(FMT_DATEMYSQL,"Now");
			$data['LastModifiedDate'] = $mysqlNow;
		}
	
		TblleadsQuery::create()
		  ->filterByLeadID($rowID)
		  ->update(array_map('map_entities',$data));
		  
		return 1;
	}

	/********************************************************
	*************** End Abstract Methods ********************
	*********************************************************/
	
	/*********************************************************
	**************Start Lead Methods************************
	**********************************************************/
	
	/* Search Lead List */
	public function searchLeadList($searchVal,$searchBy,$searchVal2,$searchBy2,$searchVal3,$searchBy3,$companyID) {
		// create the method name we need to call for our filter
		$searchBy = 'filterBy'.$searchBy;
		$searchBy2 = 'filterBy'.$searchBy2;
		$searchBy3 = 'filterBy'.$searchBy3;
		
		if (isset($_SESSION['User']['Permissions']['allleads']) && $_SESSION['User']['Permissions']['allleads'] == 1) {
		
			// run the query
			$LeadList = TblleadsQuery::create()
				->_if($searchBy3 != 'filterBy')
					->$searchBy3($searchVal3)
				->_endif()
				->$searchBy($searchVal.'%')
				->_if($searchBy2 != 'filterBy')
					->$searchBy2($searchVal2.'%')
				->_endif()
				->_if($companyID != 0)
					->filterByCompanyID($companyID)
				->_endif()
				->orderByLeadID('desc')
				->setFormatter('PropelArrayFormatter')
				->find();
			
		} else {
		
			// run the query
			$LeadList = TblleadsQuery::create()
				->_if($searchBy3 != 'filterBy')
					->$searchBy3($searchVal3)
				->_endif()
				->$searchBy($searchVal.'%')
				->_if($searchBy2 != 'filterBy')
					->$searchBy2($searchVal2.'%')
				->_endif()
				->_if($companyID != 0)
					->filterByCompanyID($companyID)
				->_endif()
				->filterByCSUserID($_SESSION['User']['UserID'])
				->orderByLeadID('desc')
				->setFormatter('PropelArrayFormatter')
				->find();
			
		}
		
		return $LeadList;
	}
	
	public function searchLeadsNoRep($companyID) {
		// run the query
		$LeadList = TblleadsQuery::create()
			->_if($companyID != 0)
				->filterByCompanyID($companyID)
			->_endif()
			->filterByCSUserID(0)
			->orderByLeadID('desc')
			->setFormatter('PropelArrayFormatter')
			->limit(2000)
			->find();
				
		return $LeadList;
	}
	
	public function searchLeadListAdmin($searchVal,$searchBy,$searchVal2,$searchBy2,$searchVal3,$searchBy3,$companyID) {
		// create the method name we need to call for our filter
		$searchBy = 'filterBy'.$searchBy;
		$searchBy2 = 'filterBy'.$searchBy2;
		$searchBy3 = 'filterBy'.$searchBy3;
		
		if (isset($_SESSION['User']['Permissions']['allleads']) && $_SESSION['User']['Permissions']['allleads'] == 1) {
		
			// run the query
			$LeadList = TblleadsQuery::create()
				->_if($searchBy3 != 'filterBy')
					->$searchBy3($searchVal3)
				->_endif()
				->$searchBy($searchVal.'%')
				->_if($searchBy2 != 'filterBy')
					->$searchBy2($searchVal2.'%')
				->_endif()
				->orderByLeadID('desc')
				->setFormatter('PropelArrayFormatter')
				->find();
			
		} else {
		
			// run the query
			$LeadList = TblleadsQuery::create()
				->_if($searchBy3 != 'filterBy')
					->$searchBy3($searchVal3)
				->_endif()
				->$searchBy($searchVal.'%')
				->_if($searchBy2 != 'filterBy')
					->$searchBy2($searchVal2.'%')
				->_endif()
				->filterByCSUserID($_SESSION['User']['UserID'])
				->orderByLeadID('desc')
				->setFormatter('PropelArrayFormatter')
				->find();
			
		}
		
		return $LeadList;
	}
	
	/* check lead count */
	public function checkLeadCountByStatus($productID,$status,$startDate,$endDate) {
		// date processing first
		$endDate = strtotime($endDate);
		$endDate = $endDate + 86400;
		$endDate = date("m/d/Y",$endDate);
		
		$startDate = $this->myDate->formatFromString(FMT_DATEMYSQL_START,$startDate);
		$endDate = $this->myDate->formatFromString(FMT_DATEMYSQL_START,$endDate);
		
		// run the query
		$LeadList = TblleadsQuery::create()
			->where('Tblleads.ProductID = ?', $productID)
			->where('Tblleads.StatusDate >= ?', $startDate)     
  			->where('Tblleads.StatusDate <= ?', $endDate)
  			->where('Tblleads.Status = ?', $status)
			->setFormatter('PropelArrayFormatter')
			->find();
			
		return count($LeadList);
	}
	
	public function checkLeadCountBySource($productID,$source,$startDate,$endDate) {
		// date processing first
		$endDate = strtotime($endDate);
		$endDate = $endDate + 86400;
		$endDate = date("m/d/Y",$endDate);
		
		$startDate = $this->myDate->formatFromString(FMT_DATEMYSQL_START,$startDate);
		$endDate = $this->myDate->formatFromString(FMT_DATEMYSQL_START,$endDate);
		
		// run the query
		$LeadList = TblleadsQuery::create()
			->where('Tblleads.ProductID = ?', $productID)
			->where('Tblleads.StatusDate >= ?', $startDate)     
  			->where('Tblleads.StatusDate <= ?', $endDate)
  			->where('Tblleads.InitialDisposition = ?', $source)
			->setFormatter('PropelArrayFormatter')
			->find();
			
		return count($LeadList);
	}
	
	/* check lead count */
	public function checkLeadCountByStatusAndCampaign($campaignID,$status,$startDate,$endDate) {
		// date processing first
		$endDate = strtotime($endDate);
		$endDate = $endDate + 86400;
		$endDate = date("m/d/Y",$endDate);
		
		$startDate = $this->myDate->formatFromString(FMT_DATEMYSQL_START,$startDate);
		$endDate = $this->myDate->formatFromString(FMT_DATEMYSQL_START,$endDate);
		
		// run the query
		$LeadList = TblleadsQuery::create()
			->where('Tblleads.CampaignID = ?', $campaignID)
			->where('Tblleads.StatusDate >= ?', $startDate)     
  			->where('Tblleads.StatusDate <= ?', $endDate)
  			->where('Tblleads.Status = ?', $status)
			->setFormatter('PropelArrayFormatter')
			->find();
			
		return count($LeadList);
	}
	
	/* check lead count */
	public function checkLeadCount($productID,$isPartial,$startDate,$endDate,$searchVal,$searchBy,$leadHealth) {
		// date processing first
		$endDate = strtotime($endDate);
		$endDate = $endDate + 86400;
		$endDate = date("m/d/Y",$endDate);
		
		$startDate = $this->myDate->formatFromString(FMT_DATEMYSQL_START,$startDate);
		$endDate = $this->myDate->formatFromString(FMT_DATEMYSQL_START,$endDate);
		
		// run the query
		$LeadList = TblleadsQuery::create()
			->where('Tblleads.ProductID = ?', $productID)
			->where('Tblleads.IsPartial = ?', $isPartial)
			->where('Tblleads.CreatedDate >= ?', $startDate)     
  			->where('Tblleads.CreatedDate <= ?', $endDate)
  			->where('Tblleads.LeadHealth = ?', $leadHealth)
  			->where('Tblleads.FirstName != ?', 'test')
			->_if($searchBy != '')
				->where('Tblleads.'.$searchBy.' Like ?', $searchVal.'%')
			->_endif()
			->setFormatter('PropelArrayFormatter')
			->find();
			
		return count($LeadList);
	}
	
	/* export leads */
	public function exportLeads($companyID,$startDate,$endDate,$searchVal,$searchBy,$limitNum) {
		// create needed objects
		//$LeadField = Yunk::getModel('LeadFieldData');
		//$leadBatch = Yunk::getModel('ExportBatchData');
		//$leadBatchLead = Yunk::getModel('ExportBatchItemData');
		
		// date processing first
		$endDate = strtotime($endDate);
		$endDate = $endDate + 86400;
		$endDate = date("m/d/Y",$endDate);
		
		$startDate = $this->myDate->formatFromString(FMT_DATEMYSQL_START,$startDate);
		$endDate = $this->myDate->formatFromString(FMT_DATEMYSQL_START,$endDate);
		
		// run the query
		$LeadList = TblleadsQuery::create()
			->where('Tblleads.CreatedDate >= ?', $startDate)     
  			->where('Tblleads.CreatedDate <= ?', $endDate)
  			->where('Tblleads.CompanyID = ?', $companyID)
  			->where('Tblleads.FirstName != ?', 'test')
			->_if($searchBy != '')
				->where('Tblleads.'.$searchBy.' Like ?', $searchVal.'%')
			->_endif()
			->_if($limitNum > 0)
				->limit($limitNum)
			->_endif()
			->setFormatter('PropelArrayFormatter')
			->find();
		
		return $LeadList;
	}
	
	public function exportLeadsByCampaign($campaignID,$startDate,$endDate,$searchVal,$searchBy,$limitNum) {
		// create needed objects
		//$LeadField = Yunk::getModel('LeadFieldData');
		//$leadBatch = Yunk::getModel('ExportBatchData');
		//$leadBatchLead = Yunk::getModel('ExportBatchItemData');
		
		// date processing first
		$endDate = strtotime($endDate);
		$endDate = $endDate + 86400;
		$endDate = date("m/d/Y",$endDate);
		
		$startDate = $this->myDate->formatFromString(FMT_DATEMYSQL_START,$startDate);
		$endDate = $this->myDate->formatFromString(FMT_DATEMYSQL_START,$endDate);
		
		// run the query
		$LeadList = TblleadsQuery::create()
			->where('Tblleads.CreatedDate >= ?', $startDate)     
  			->where('Tblleads.CreatedDate <= ?', $endDate)
  			->where('Tblleads.CampaignID = ?', $campaignID)
  			->where('Tblleads.FirstName != ?', 'test')
			->_if($searchBy != '')
				->where('Tblleads.'.$searchBy.' Like ?', $searchVal.'%')
			->_endif()
			->_if($limitNum > 0)
				->limit($limitNum)
			->_endif()
			->setFormatter('PropelArrayFormatter')
			->find();
		
		return $LeadList;
	}
	
	/* add Lead */
	public function addLead($firstName,$lastName,$emailAddress,$productID) {
		// currently not checking to see if Lead already exists ... to many bugs in that 
		// logic at the moment to have the code in effect...
		// does this Lead already exist for this product?
		
		//$checkLead = $this->getLeadIDFromEmail($emailAddress,$productID);
		 
		//if (!$checkLead) {
			// get the current date
			$mysqlNow = $this->myDate->formatFromString(FMT_DATEMYSQL,"Now");
			
			// create user record
			$Tblleads = new Tblleads();
				$Tblleads->setFirstName(map_entities($firstName));
				$Tblleads->setLastName(map_entities($lastName));
				$Tblleads->setEmailAddress(map_entities($emailAddress));
				$Tblleads->setProductID($productID);
				$Tblleads->setCreatedDate($mysqlNow);
				$Tblleads->setStatusDate($mysqlNow);
				$Tblleads->setLastModifiedDate($mysqlNow);
				$Tblleads->save();
			
			// fetch and return new userid
			return $Tblleads->getLeadID();
		//} else {
		//	$this->errorMessage = 'Error: User already exists for this email address.';
		//	return 0;	
		//}
	}
	
	/* get a Leadid from a provided email address */
	public function getLeadIDFromEmail($emailAddress,$productID) {
		$row = TblleadsQuery::create()
			->filterByProductID($productID)
			->filterByEmailAddress($emailAddress)
			->setFormatter('PropelArrayFormatter')
			->findOne();
		if ($row) {
			return $row['LeadID'];
		} else {
			return 0;
		}
	}
	
	public function checkLeadCountByStatusAndDateAndUser($status,$startDate,$endDate,$userID) {
		// date processing first
		$endDate = strtotime($endDate);
		$endDate = $endDate + 86400;
		$endDate = date("m/d/Y",$endDate);
		
		$startDate = $this->myDate->formatFromString(FMT_DATEMYSQL_START,$startDate);
		$endDate = $this->myDate->formatFromString(FMT_DATEMYSQL_START,$endDate);
		
		if ($status == 'ALL') {
			// run the query
			$LeadList = TblleadsQuery::create()
				->where('Tblleads.StatusDate >= ?', $startDate)     
	  			->where('Tblleads.StatusDate <= ?', $endDate)
	  			->condition('cond1', 'Tblleads.CSUserID = ?', $userID)
				->condition('cond2', 'Tblleads.CloseUserID = ?', $userID)
				->where(array('cond1', 'cond2'), 'or')
				->setFormatter('PropelArrayFormatter')
				->find();
		} else {
			// run the query
			$LeadList = TblleadsQuery::create()
				->where('Tblleads.StatusDate >= ?', $startDate)     
	  			->where('Tblleads.StatusDate <= ?', $endDate)
	  			->where('Tblleads.Status = ?', $status)
	  			->condition('cond1', 'Tblleads.CSUserID = ?', $userID)
				->condition('cond2', 'Tblleads.CloseUserID = ?', $userID)
				->where(array('cond1', 'cond2'), 'or')
				->setFormatter('PropelArrayFormatter')
				->find();
		}
		
		
			
		return count($LeadList);
	}
	
	public function checkLeadCountByStatusAndDateNoUser($status,$startDate,$endDate) {
		// date processing first
		$endDate = strtotime($endDate);
		$endDate = $endDate + 86400;
		$endDate = date("m/d/Y",$endDate);
		
		$startDate = $this->myDate->formatFromString(FMT_DATEMYSQL_START,$startDate);
		$endDate = $this->myDate->formatFromString(FMT_DATEMYSQL_START,$endDate);
		
		$userID = 0;
		
		if ($status == 'ALL') {
			// run the query
			$LeadList = TblleadsQuery::create()
				->where('Tblleads.StatusDate >= ?', $startDate)     
	  			->where('Tblleads.StatusDate <= ?', $endDate)
	  			->condition('cond1', 'Tblleads.CSUserID = ?', $userID)
				->condition('cond2', 'Tblleads.CloseUserID = ?', $userID)
				->where(array('cond1', 'cond2'), 'and')
				->setFormatter('PropelArrayFormatter')
				->find();
		} else {
			// run the query
			$LeadList = TblleadsQuery::create()
				->where('Tblleads.StatusDate >= ?', $startDate)     
	  			->where('Tblleads.StatusDate <= ?', $endDate)
	  			->where('Tblleads.Status = ?', $status)
	  			->condition('cond1', 'Tblleads.CSUserID = ?', $userID)
				->condition('cond2', 'Tblleads.CloseUserID = ?', $userID)
				->where(array('cond1', 'cond2'), 'and')
				->setFormatter('PropelArrayFormatter')
				->find();
		}
		
		
			
		return count($LeadList);
	}

	/********************************************************
	*************** End Lead Methods **********************
	*********************************************************/
	
}
?>