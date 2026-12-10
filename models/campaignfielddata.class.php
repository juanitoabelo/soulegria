<?php

class CampaignFieldData extends YunkData
{	
	
	/*********************************************************
	**************Start Abstract Methods**********************
	**********************************************************/
	
	/* Get a piece of data from a campaign field */
	public function getInfo($fieldName,$rowID) {
		$row = TblcampaignfieldsQuery::create()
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
	
	/* Get a piece of data from a campaign field */
	public function getInfoAll($rowID) {
		$row = TblcampaignfieldsQuery::create()
			->setFormatter('PropelArrayFormatter')
			->findPK($rowID);
		return $row;
	}
	
	/* Set a piece of data for a campaign field */
	public function setInfo($fieldName,$fieldValue,$rowID) {
		TblcampaignfieldsQuery::create()
		  ->filterByCampaignFieldID($rowID)
		  ->update(array($fieldName => map_entities($fieldValue)));
		  
		return 1;	
	}
	
	/* set multiple values for a campaign field */
	public function setInfoArray($data,$rowID) {
		TblcampaignfieldsQuery::create()
		  ->filterByCampaignFieldID($rowID)
		  ->update(array_map('map_entities',$data));
		  
		return 1;
	}

	/********************************************************
	*************** End Abstract Methods ********************
	*********************************************************/
	
	/*********************************************************
	**************Start Campaign Field Methods****************
	**********************************************************/
	
	/* Get Campaign Field List */
	public function getCampaignFieldList($campaignID) {
		// run the query
		$campaignFieldList = TblcampaignfieldsQuery::create()
			->filterByCampaignID($campaignID)
			->setFormatter('PropelArrayFormatter')
			->find();
		
		return $campaignFieldList;
	}
	
	/* add campaign field */
	public function addCampaignField($campaignID,$fieldName,$displayName) {
		// create user record
		$Tblcampaignfields = new Tblcampaignfields();
			$Tblcampaignfields->setCampaignID($campaignID);
			$Tblcampaignfields->setFieldName(map_entities($fieldName));
			$Tblcampaignfields->setFieldDisplayName(map_entities($displayName));
			$Tblcampaignfields->save();
			
		// fetch and return new campaignfieldid
		return $Tblcampaignfields->getCampaignFieldID();
	}

	/********************************************************
	*************** End Campaign Field Methods **************
	*********************************************************/
	
}
?>