<?php	 	

class GlossaryData extends YunkData
{	
	/*********************************************************
	**************Start Abstract Methods**********************
	**********************************************************/
	
	/* Get a piece of data from a record */
	public function getInfo($fieldName,$rowID) {
		$row = TblglossaryQuery::create()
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
		$row = TblglossaryQuery::create()
			->setFormatter('PropelArrayFormatter')
			->findPK($rowID);
		return $row;
	}
	
	/* Set a piece of data for a record */
	public function setInfo($fieldName,$fieldValue,$rowID) {
		TblglossaryQuery::create()
		  ->filterByGlossaryID($rowID)
		  ->update(array($fieldName => $fieldValue));
		  
		return 1;	
	}
	
	/* set multiple values for a record */
	public function setInfoArray($data,$rowID) {
		TblglossaryQuery::create()
		  ->filterByGlossaryID($rowID)
		  ->update($data);
		  
		return 1;
	}

	/********************************************************
	*************** End Abstract Methods ********************
	*********************************************************/
	
	/*********************************************************
	*****************Start glossary Methods*******************
	**********************************************************/
	
	/* Add */
	public function add($word,$def,$domainKey) {
		
		$Tblglossary = new Tblglossary();
			$Tblglossary->setGlossaryWord(map_entities($word));
			$Tblglossary->setGlossaryDef(map_entities($def));
			$Tblglossary->setDomainKey($domainKey);
			$Tblglossary->save();
			
		$glossaryID = $Tblglossary->getGlossaryID();
		
		return $glossaryID;
	}
	
	// get list
	public function getWordList($start) {
		
		if ($start != '') {
			$results = TblglossaryQuery::create()
				->filterByGlossaryWord($start.'%')
				->orderByGlossaryWord()
				->setFormatter('PropelArrayFormatter')
				->find();
		} else {
			$results = TblglossaryQuery::create()
				->orderByGlossaryWord()
				->setFormatter('PropelArrayFormatter')
				->find();
		}
		
		return $results;
	
	}
	
	public function getWordByDomainKey($key) {
				
		$results = TblglossaryQuery::create()
			->filterByDomainKey($key)
			->setFormatter('PropelArrayFormatter')
			->findOne();
		
		return $results;
	
	}
	
	/********************************************************
	****************** End glossary Methods *****************
	*********************************************************/
	
}
?>