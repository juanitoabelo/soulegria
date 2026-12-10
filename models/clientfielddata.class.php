<?php

class ClientFieldData extends YunkData
{	
	/*********************************************************
	**************Start Abstract Methods**********************
	**********************************************************/
	
	/* Get a piece of data from a client field */
	public function getInfo($fieldName,$rowID) {
		$row = TblclientfieldsQuery::create()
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
	
	/* Get a piece of data from a client field */
	public function getInfoAll($rowID) {
		$row = TblclientfieldsQuery::create()
			->setFormatter('PropelArrayFormatter')
			->findPK($rowID);
		return $row;
	}
	
	/* Set a piece of data for a client field */
	public function setInfo($fieldName,$fieldValue,$rowID) {
		TblclientfieldsQuery::create()
		  ->filterByClientFieldID($rowID)
		  ->update(array($fieldName => map_entities($fieldValue)));
		  
		return 1;	
	}
	
	/* set multiple values for a client field */
	public function setInfoArray($data,$rowID) {
		TblclientfieldsQuery::create()
		  ->filterByClientFieldID($rowID)
		  ->update(array_map('map_entities',$data));
		  
		return 1;
	}

	/********************************************************
	*************** End Abstract Methods ********************
	*********************************************************/
	
	/*********************************************************
	**************Start Client Field Methods******************
	**********************************************************/
	
	/* Get Client Field List */
	public function getClientFieldList($clientID) {
		$clientFieldList = TblclientfieldsQuery::create()
			->filterByClientID($clientID)
			->setFormatter('PropelArrayFormatter')
			->find();
			
		$campaignField = new CampaignFieldData();
		foreach ($clientFieldList as $myKey => $myValue) {
			$clientFieldList[$myKey]['CampaignField'] = $campaignField->getInfoAll($myValue['FieldID']);
		}
		
		return $clientFieldList;
	}
	
	/* Get Lead Field List */
	public function getClientFieldListAll($clientID) {
		$campaignField = Yunk::getModel('CampaignFieldData');
		$client = Yunk::getModel('ClientData');
		
		$campaignID = $client->getInfo('CampaignID',$clientID);	
		//echo 'campaign id: '.$clientID;
		$fieldList = $campaignField->getCampaignFieldList($campaignID);
		
		foreach ($fieldList as $myKey => $myField) {
			$fieldList[$myKey]['FieldValue'] = $this->getClientFieldValue($clientID,$myField['CampaignFieldID']);
		}
		
		return $fieldList; 
	
	}
	
	public function getClientFieldValue($clientID,$fieldID) {
		// first we check to see if this field already exists
		$clientFieldList = TblclientfieldsQuery::create()
			->filterByClientID($clientID)
			->filterByFieldID($fieldID)
			->setFormatter('PropelArrayFormatter')
			->find();
			
		foreach ($clientFieldList as $myKey => $myValue) {
			return $myValue['FieldValue'];
		}
		
		return '';
	}
	
	/* Add Client Field */
	public function addClientField($clientID,$fieldID,$fieldValue) {
		// first we check to see if this field already exists
		$clientFieldList = TblclientfieldsQuery::create()
			->filterByClientID($clientID)
			->filterByFieldID($fieldID)
			->setFormatter('PropelArrayFormatter')
			->find();
		
		$didFind = 0;
			
		foreach ($clientFieldList as $myKey => $myValue) {
			$didFind = 1;
			
			$this->setInfo('FieldValue',$fieldValue,$myValue['ClientFieldID']);
			
			return $myValue['ClientFieldID'];
		}
			
		if (!$didFind) {
			$Tblclientfields = new Tblclientfields();
				$Tblclientfields->setClientID($clientID);
				$Tblclientfields->setFieldID($fieldID);
				$Tblclientfields->setFieldValue(map_entities($fieldValue));
				$Tblclientfields->save();
				
			return $Tblclientfields->getClientFieldID();
		}
		
	}
	
	/* Remove Client Field */
	public function removeClientField($clientFieldID) {
		TblclientfieldsQuery::create()
		  ->filterByClientFieldID($clientFieldID)
		  ->delete();
		
		return 1;
	}

	/********************************************************
	*************** End Client Field Methods ****************
	*********************************************************/
	
}
?>