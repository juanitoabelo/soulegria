<?php

class MerchantOwnerData extends YunkData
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
	
	/* Get a piece of data from a merchant owner */
	public function getInfo($fieldName,$rowID) {
		$row = TblmerchantownersQuery::create()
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
	
	/* Get a piece of data from a merchant owner */
	public function getInfoAll($rowID) {
		$row = TblmerchantownersQuery::create()
			->setFormatter('PropelArrayFormatter')
			->findPK($rowID);
		return $row;
	}
	
	/* Set a piece of data for a merchant owner */
	public function setInfo($fieldName,$fieldValue,$rowID) {
		TblmerchantownersQuery::create()
		  ->filterByMerchantOwnerID($rowID)
		  ->update(array($fieldName => map_entities($fieldValue)));
		  
		return 1;	
	}
	
	/* set multiple values for a merchant owner */
	public function setInfoArray($data,$rowID) {
		TblmerchantownersQuery::create()
		  ->filterByMerchantOwnerID($rowID)
		  ->update(array_map('map_entities',$data));
		  
		return 1;
	}

	/********************************************************
	*************** End Abstract Methods ********************
	*********************************************************/
	
	/*********************************************************
	**************Start Merchant Owner Methods****************
	**********************************************************/
	
	/* Search Merchant Owner List */
	public function searchMerchantOwnerList($searchVal,$searchBy) {
		// create the method name we need to call for our filter
		$searchBy = 'filterBy'.$searchBy;
		// run the query
		$merchantOwnerList = TblmerchantownersQuery::create()
			->$searchBy($searchVal.'%')
			->setFormatter('PropelArrayFormatter')
			->find();
		
		return $merchantOwnerList;
	}
	
	/* add merchant owner */
	public function addMerchantOwner($firstName,$lastName,$emailAddress) {
		// does this merchant owner already exist?
		$checkMerchantOwner = $this->getMerchantOwnerIDFromEmail($emailAddress);
		 
		if (!$checkMerchantOwner) {
			// get the current date
			$mysqlNow = $this->myDate->formatFromString(FMT_DATEMYSQL,"Now");
			
			// create merchant owner record
			$Tblmerchantowners = new Tblmerchantowners();
				$Tblmerchantowners->setFirstName(map_entities($firstName));
				$Tblmerchantowners->setLastName(map_entities($lastName));
				$Tblmerchantowners->setEmailAddress(map_entities($emailAddress));
				$Tblmerchantowners->setCreatedDate($mysqlNow);
				$Tblmerchantowners->save();
			
			// fetch and return new merchantownerid
			return $Tblmerchantowners->getMerchantOwnerID();
		} else {
			return $checkMerchantOwner;	
		}
	}
	
	/* get a merchantownerid from a provided email address */
	public function getMerchantOwnerIDFromEmail($emailAddress) {
		$row = TblmerchantownersQuery::create()
			->filterByEmailAddress($emailAddress)
			->setFormatter('PropelArrayFormatter')
			->findOne();
		if ($row) {
			return $row['MerchantOwnerID'];
		} else {
			return 0;
		}
	}
	
	/* get a merchantowner from the url entered */
	public function getMerchantOwnerByURL($url) {
		// run the query
		$merchantOwner = TblmerchantownersQuery::create()
			->filterByStoreURL($url)
			->setFormatter('PropelArrayFormatter')
			->findOne();

		return $merchantOwner;
	}

	public function getMerchantOwnerByPub($publisherID) {
		// run the query
		$merchantOwner = TblmerchantownersQuery::create()
			->filterByPublisherID($publisherID)
			->setFormatter('PropelArrayFormatter')
			->findOne();

		return $merchantOwner;
	}

	/********************************************************
	*************** End Merchant Owner Methods **************
	*********************************************************/
	
}
?>