<?php

class ClientData extends YunkData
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
	
	/* Get a piece of data from a client */
	public function getInfo($fieldName,$rowID) {
		$row = TblclientsQuery::create()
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
	
	/* Get a piece of data from a client */
	public function getInfoAll($rowID) {
		$row = TblclientsQuery::create()
			->setFormatter('PropelArrayFormatter')
			->findPK($rowID);
		return $row;
	}
	
	/* Set a piece of data for a client */
	public function setInfo($fieldName,$fieldValue,$rowID) {
		TblclientsQuery::create()
		  ->filterByClientID($rowID)
		  ->update(array($fieldName => map_entities($fieldValue)));
		  
		return 1;	
	}
	
	/* set multiple values for a client */
	public function setInfoArray($data,$rowID) {
		TblclientsQuery::create()
		  ->filterByClientID($rowID)
		  ->update(array_map('map_entities',$data));
		  
		return 1;
	}

	/********************************************************
	*************** End Abstract Methods ********************
	*********************************************************/
	
	/*********************************************************
	**************Start Client Methods************************
	**********************************************************/
	
	/* Search Client List */
	public function searchClientList($searchVal,$searchBy,$searchVal2,$searchBy2,$searchVal3,$searchBy3) {
		// create the method name we need to call for our filter
		$searchBy = 'filterBy'.$searchBy;
		$searchBy2 = 'filterBy'.$searchBy2;
		$searchBy3 = 'filterBy'.$searchBy3;
		// run the query
		$clientList = TblclientsQuery::create()
			->_if($searchBy3 != '')
				->$searchBy3($searchVal3)
			->_endif()
			->$searchBy($searchVal.'%')
			->_if($searchBy2 != '')
				->$searchBy2($searchVal2.'%')
			->_endif()
			->_if(!isset($_SESSION['User']['Permissions']['allcompanies']))
				->filterByCompanyID($_SESSION['User']['CompanyID'])
			->_endif()
			->setFormatter('PropelArrayFormatter')
			->orderByClientID('desc')
			->find();
		
		return $clientList;
	}
	
	/* Search Client List */
	public function searchClientListSales($searchVal,$searchBy,$searchVal2,$searchBy2,$searchVal3,$searchBy3,$companyID) {
		// create the method name we need to call for our filter
		$searchBy = 'filterBy'.$searchBy;
		$searchBy2 = 'filterBy'.$searchBy2;
		$searchBy3 = 'filterBy'.$searchBy3;
		// run the query
		$clientList = TblclientsQuery::create()
			->$searchBy($searchVal.'%')
			->_if($searchBy2 != 'filterBy')
				->$searchBy2($searchVal2.'%')
			->_endif()
			->_if($searchBy3 != 'filterBy')
				->$searchBy3($searchVal3.'%')
			->_endif()
			->filterByCompanyID($companyID)
			->filterByIsPartial(0)
			->setFormatter('PropelArrayFormatter')
			->orderByClientID('desc')
			->find();
		
		return $clientList;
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
		$clientList = TblclientsQuery::create()
			->where('Tblclients.ProductID = ?', $productID)
			->where('Tblclients.IsPartial = ?', $isPartial)
			->where('Tblclients.CreatedDate >= ?', $startDate)     
  			->where('Tblclients.CreatedDate <= ?', $endDate)
  			->where('Tblclients.LeadHealth = ?', $leadHealth)
  			->where('Tblclients.FirstName != ?', 'test')
			->_if($searchBy != '')
				->where('Tblclients.'.$searchBy.' Like ?', $searchVal.'%')
			->_endif()
			->setFormatter('PropelArrayFormatter')
			->find();
			
		return count($clientList);
	}
	
	/* export leads */
	public function exportLeads($productID,$isPartial,$startDate,$endDate,$searchVal,$searchBy,$leadHealth,$limitNum,$sendTo) {
		// create needed objects
		$clientField = new ClientFieldData();
		$leadBatch = new LeadBatchData();
		$leadBatchClient = new LeadBatchClientData();
		
		// create lead batch and get id
		$batchID = $leadBatch->addLeadBatch($_SESSION['User']['UserID'],$sendTo,$limitNum,$productID,$isPartial);
		
		// date processing first
		$endDate = strtotime($endDate);
		$endDate = $endDate + 86400;
		$endDate = date("m/d/Y",$endDate);
		
		$startDate = $this->myDate->formatFromString(FMT_DATEMYSQL_START,$startDate);
		$endDate = $this->myDate->formatFromString(FMT_DATEMYSQL_START,$endDate);
		
		// get what the lead health will be updated to
		switch ($leadHealth) {
			case 'A':
				$newHealth = 'B';		
			break;
			case 'B':
				$newHealth = 'C';
			break;
			case 'C':
				$newHealth = 'D';
			break;
			default:
				$newHealth = 'F';
			break;
		}
		
		// run the query
		$clientList = TblclientsQuery::create()
			->where('Tblclients.ProductID = ?', $productID)
			->where('Tblclients.IsPartial = ?', $isPartial)
			->where('Tblclients.CreatedDate >= ?', $startDate)     
  			->where('Tblclients.CreatedDate <= ?', $endDate)
  			->where('Tblclients.LeadHealth = ?', $leadHealth)
  			->where('Tblclients.FirstName != ?', 'test')
			->_if($searchBy != '')
				->where('Tblclients.'.$searchBy.' Like ?', $searchVal.'%')
			->_endif()
			->limit($limitNum)
			->setFormatter('PropelArrayFormatter')
			->find();
		
		// now we need to build our export and mark the client records
		$tempList = array();
		foreach ($clientList as $myKey => $myClient) {
			// get extra fields
			$tempList[$myKey] = $myClient;
			$tempList[$myKey]['FieldList'] = $clientField->getClientFieldList($myClient['ClientID']);
			
			// load in batch
			$leadBatchClient->addLeadBatchClient($batchID,$myClient['ClientID']);
			
			// update health
			$this->setInfo('LeadHealth',$newHealth,$myClient['ClientID']);
		}
		
		return $tempList;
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
		$LeadList = TblclientsQuery::create()
			->where('Tblclients.CreatedDate >= ?', $startDate)     
  			->where('Tblclients.CreatedDate <= ?', $endDate)
  			->where('Tblclients.CampaignID = ?', $campaignID)
  			->where('Tblclients.FirstName != ?', 'test')
			->_if($searchBy != '')
				->where('Tblclients.'.$searchBy.' Like ?', $searchVal.'%')
			->_endif()
			->_if($limitNum > 0)
				->limit($limitNum)
			->_endif()
			->setFormatter('PropelArrayFormatter')
			->find();
		
		return $LeadList;
	}
	
	public function getClientByUID($UID) {
		$row = TblclientsQuery::create()
			->filterByUniqueID($UID)
			->setFormatter('PropelArrayFormatter')
			->findOne();
		if ($row) {
			return $row['ClientID'];
		} else {
			return 0;
		}
	}
	
	/* add client */
	public function addClient($firstName,$lastName,$emailAddress,$productID) {
		// currently not checking to see if client already exists ... to many bugs in that 
		// logic at the moment to have the code in effect...
		// does this client already exist for this product?
		
		//$checkClient = $this->getClientIDFromEmail($emailAddress,$productID);
		 
		//if (!$checkClient) {
			// get the current date
			$mysqlNow = $this->myDate->formatFromString(FMT_DATEMYSQL,"Now");
			
			// create user record
			$Tblclients = new Tblclients();
				$Tblclients->setFirstName(map_entities($firstName));
				$Tblclients->setLastName(map_entities($lastName));
				$Tblclients->setEmailAddress(map_entities($emailAddress));
				$Tblclients->setProductID($productID);
				$Tblclients->setCreatedDate($mysqlNow);
				$Tblclients->save();
			
			// fetch and return new userid
			return $Tblclients->getClientID();
		//} else {
		//	$this->errorMessage = 'Error: User already exists for this email address.';
		//	return 0;	
		//}
	}
	
	/* get a clientid from a provided email address */
	public function getClientIDFromEmail($emailAddress,$productID) {
		$row = TblclientsQuery::create()
			->filterByProductID($productID)
			->filterByEmailAddress($emailAddress)
			->setFormatter('PropelArrayFormatter')
			->findOne();
		if ($row) {
			return $row['ClientID'];
		} else {
			return 0;
		}
	}

	/********************************************************
	*************** End Client Methods **********************
	*********************************************************/
	
}
?>