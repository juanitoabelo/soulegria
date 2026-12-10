<?php

class PublisherData extends YunkData
{	
	
	/*********************************************************
	**************Start Abstract Methods**********************
	**********************************************************/
	
	/* Get a piece of data from a publisher */
	public function getInfo($fieldName,$rowID) {
		$row = TblpublishersQuery::create()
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
	
	/* Get a piece of data from a publisher */
	public function getInfoAll($rowID) {
		$row = TblpublishersQuery::create()
			->setFormatter('PropelArrayFormatter')
			->findPK($rowID);
		return $row;
	}
	
	/* Set a piece of data for a publisher */
	public function setInfo($fieldName,$fieldValue,$rowID) {
		TblpublishersQuery::create()
		  ->filterByPublisherID($rowID)
		  ->update(array($fieldName => map_entities($fieldValue)));
		  
		return 1;	
	}
	
	/* set multiple values for a publisher */
	public function setInfoArray($data,$rowID) {
		TblpublishersQuery::create()
		  ->filterByPublisherID($rowID)
		  ->update(array_map('map_entities',$data));
		  
		return 1;
	}

	/********************************************************
	*************** End Abstract Methods ********************
	*********************************************************/
	
	/*********************************************************
	**************Start Publisher Methods*********************
	**********************************************************/
	
	/* Search Publisher List */
	public function searchPublisherList($searchVal,$searchBy) {
		// create the method name we need to call for our filter
		$searchBy = 'filterBy'.$searchBy;
		// run the query
		$publisherList = TblpublishersQuery::create()
			->$searchBy($searchVal.'%')
			->_if(!isset($_SESSION['User']['Permissions']['allcompanies']))
				->filterByCompanyID($_SESSION['User']['CompanyID'])
			->_endif()
			->setFormatter('PropelArrayFormatter')
			->find();
		
		return $publisherList;
	}
	
	/* get all publishers */
	public function getPublisherList() {
		// run the query
		$publisherList = TblpublishersQuery::create()
			->_if(!isset($_SESSION['User']['Permissions']['allcompanies']))
				->filterByCompanyID($_SESSION['User']['CompanyID'])
			->_endif()
			->setFormatter('PropelArrayFormatter')
			->find();
		
		return $publisherList;
	}
	
	/* add publisher */
	public function addPublisher($pubName,$emailAddress,$password,$companyID) {
		// does this publisher already exist
		$checkPub = $this->getPubByName($pubName);
		 
		if (!$checkPub) {
			// get the current date
			$mysqlNow = $this->myDate->formatFromString(FMT_DATEMYSQL,"Now");
			
			// create user record
			$Tblpublishers = new Tblpublishers();
				$Tblpublishers->setPubName(map_entities($pubName));
				$Tblpublishers->setEmailAddress(map_entities($emailAddress));
				$Tblpublishers->setPassword(map_entities($password));
				$Tblpublishers->setCreatedDate($mysqlNow);
				$Tblpublishers->setCompanyID($companyID);
				$Tblpublishers->save();
			
			// fetch and return new userid
			return $Tblpublishers->getPublisherID();
		} else {
			$this->errorMessage = 'Error: User already exists for this email address.';
			return 0;	
		}
	}
	
	/* get a publisherid from a provided name */
	public function getPubByName($pubName) {
		$row = TblpublishersQuery::create()
			->filterByPubName($pubName)
			->setFormatter('PropelArrayFormatter')
			->findOne();
		if ($row) {
			return $row['PublisherID'];
		} else {
			return 0;
		}
	}

	/********************************************************
	*************** End Publisher Methods *******************
	*********************************************************/
	
}
?>