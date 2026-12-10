<?php

class SearchListingCredentialData extends YunkData
{	
	/*********************************************************
	**************Start Abstract Methods**********************
	**********************************************************/
	
	/* Get a piece of data from a record */
	public function getInfo($fieldName,$rowID) {
		$row = TblsearchlistingcredentialsQuery::create()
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
		$row = TblsearchlistingcredentialsQuery::create()
			->setFormatter('PropelArrayFormatter')
			->findPK($rowID);
		return $row;
	}
	
	/* Set a piece of data for a record */
	public function setInfo($fieldName,$fieldValue,$rowID) {
		TblsearchlistingcredentialsQuery::create()
		  ->filterByCredentialID($rowID)
		  ->update(array($fieldName => $fieldValue));
		  
		return 1;	
	}
	
	/* set multiple values for a record */
	public function setInfoArray($data,$rowID) {
		TblsearchlistingcredentialsQuery::create()
		  ->filterByCredentialID($rowID)
		  ->update($data);
		  
		return 1;
	}

	/********************************************************
	*************** End Abstract Methods ********************
	*********************************************************/
	
	/*********************************************************
	**************Start Credential Methods**********************
	**********************************************************/
	
	/* Add  */
	public function add($listingID,$type,$licenseNum,$licenseState,$licenseExpire,$institution,$licenseDate,$years) {
	
		$licenseExpire = $this->myDate->formatFromString(FMT_DATEMYSQL,$licenseExpire);
		$licenseDate = $this->myDate->formatFromString(FMT_DATEMYSQL,$licenseDate);
		
		$Tblsearchlistingcredentials = new Tblsearchlistingcredentials();
			$Tblsearchlistingcredentials->setSearchListingID($listingID);
			$Tblsearchlistingcredentials->setCredentialType($type);
			$Tblsearchlistingcredentials->setLicenseNumber($licenseNum);
			$Tblsearchlistingcredentials->setLicenseState($licenseState);
			$Tblsearchlistingcredentials->setLicenseExpire($licenseExpire);
			$Tblsearchlistingcredentials->setInstitution($institution);
			$Tblsearchlistingcredentials->setLicenseDate($licenseDate);
			$Tblsearchlistingcredentials->setYearsInBusiness($years);
			$Tblsearchlistingcredentials->save();
			
		$credID = $Tblsearchlistingcredentials->getCredentialID();
		
		return $articleID;
	}
	
	public function getCredentialsByListing($listingID) {
		
		$row = TblsearchlistingcredentialsQuery::create()
			->filterBySearchListingID($listingID)
			->setFormatter('PropelArrayFormatter')
			->find();
			
		return $row;
	
	}
	
	public function deleteCredential($credentialID) {
		TblsearchlistingcredentialsQuery::create()
			->filterByCredentialID($credentialID)
			->delete();
			
		return true;
	}
	
	
	/********************************************************
	*************** End Credential Methods ********************
	*********************************************************/
	
}
?>