<?php

class LeadFieldData extends YunkData
{	
	/*********************************************************
	**************Start Abstract Methods**********************
	**********************************************************/
	
	/* Get a piece of data from a Lead field */
	public function getInfo($fieldName,$rowID) {
		$row = TblleadfieldsQuery::create()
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
	
	/* Get a piece of data from a Lead field */
	public function getInfoAll($rowID) {
		$row = TblleadfieldsQuery::create()
			->setFormatter('PropelArrayFormatter')
			->findPK($rowID);
		return $row;
	}
	
	/* Set a piece of data for a Lead field */
	public function setInfo($fieldName,$fieldValue,$rowID) {
		TblleadfieldsQuery::create()
		  ->filterByLeadFieldID($rowID)
		  ->update(array($fieldName => map_entities($fieldValue)));
		  
		return 1;	
	}
	
	/* set multiple values for a Lead field */
	public function setInfoArray($data,$rowID) {
		TblleadfieldsQuery::create()
		  ->filterByLeadFieldID($rowID)
		  ->update(array_map('map_entities',$data));
		  
		return 1;
	}

	/********************************************************
	*************** End Abstract Methods ********************
	*********************************************************/
	
	/*********************************************************
	**************Start Lead Field Methods******************
	**********************************************************/
	
	/* Get Lead Field List */
	public function getLeadFieldList($LeadID) {
		$LeadFieldList = TblleadfieldsQuery::create()
			->filterByLeadID($LeadID)
			->setFormatter('PropelArrayFormatter')
			->find();
			
		$campaignField = Yunk::getModel('CampaignFieldData');
		foreach ($LeadFieldList as $myKey => $myValue) {
			$LeadFieldList[$myKey]['CampaignField'] = $campaignField->getInfoAll($myValue['FieldID']);
		}
		
		return $LeadFieldList;
	}
	
	/* Get Lead Field List */
	public function getLeadFieldListAll($LeadID) {
		$campaignField = Yunk::getModel('CampaignFieldData');
		$lead = Yunk::getModel('LeadData');
		
		$campaignID = $lead->getInfo('CampaignID',$LeadID);	
		
		$fieldList = $campaignField->getCampaignFieldList($campaignID);
		
		foreach ($fieldList as $myKey => $myField) {
			$fieldList[$myKey]['FieldValue'] = $this->getLeadFieldValue($LeadID,$myField['CampaignFieldID']);
		}
		
		return $fieldList; 
	
	}
	
	public function getLeadFieldValue($leadID,$fieldID) {
		// first we check to see if this field already exists
		$LeadFieldList = TblleadfieldsQuery::create()
			->filterByLeadID($leadID)
			->filterByFieldID($fieldID)
			->setFormatter('PropelArrayFormatter')
			->find();
			
		foreach ($LeadFieldList as $myKey => $myValue) {
			return $myValue['FieldValue'];
		}
		
		return '';
	}
	
	/* Add Lead Field */
	public function addLeadField($LeadID,$fieldID,$fieldValue) {
		// first we check to see if this field already exists
		$LeadFieldList = TblleadfieldsQuery::create()
			->filterByLeadID($LeadID)
			->filterByFieldID($fieldID)
			->setFormatter('PropelArrayFormatter')
			->find();
		
		$found = false;
			
		foreach ($LeadFieldList as $myKey => $myValue) {
			$this->setInfo('FieldValue',$fieldValue,$myValue['LeadFieldID']);
			
			return $myValue['LeadFieldID'];
		}
		
		$Tblleadfields = new Tblleadfields();
			$Tblleadfields->setLeadID($LeadID);
			$Tblleadfields->setFieldID($fieldID);
			$Tblleadfields->setFieldValue(map_entities($fieldValue));
			$Tblleadfields->save();
			
		return $Tblleadfields->getLeadFieldID();
		
	}
	
	/* Remove Lead Field */
	public function removeLeadField($LeadFieldID) {
		TblleadfieldsQuery::create()
		  ->filterByLeadFieldID($LeadFieldID)
		  ->delete();
		
		return 1;
	}

	/********************************************************
	*************** End Lead Field Methods ****************
	*********************************************************/
	
}
?>