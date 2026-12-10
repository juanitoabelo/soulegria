<?php

class NoteTypeData extends YunkData
{	
	
	/*********************************************************
	**************Start Abstract Methods**********************
	**********************************************************/
	
	/* Get a piece of data from a note type */
	public function getInfo($fieldName,$rowID) {
		$row = TblnotetypeQuery::create()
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
	
	/* Get a piece of data from a note type */
	public function getInfoAll($rowID) {
		$row = TblnotetypeQuery::create()
			->setFormatter('PropelArrayFormatter')
			->findPK($rowID);
		return $row;
	}
	
	/* Set a piece of data for a note type */
	public function setInfo($fieldName,$fieldValue,$rowID) {
		TblnotetypeQuery::create()
		  ->filterByNoteTypeID($rowID)
		  ->update(array($fieldName => map_entities($fieldValue)));
		  
		return 1;	
	}
	
	/* set multiple values for a note type */
	public function setInfoArray($data,$rowID) {
		TblnotetypeQuery::create()
		  ->filterByNoteTypeID($rowID)
		  ->update(array_map('map_entities',$data));
		  
		return 1;
	}

	/********************************************************
	*************** End Abstract Methods ********************
	*********************************************************/
	
	/*********************************************************
	**************Start Note Type Methods*********************
	**********************************************************/
	
	/* Get Note Type List */
	public function getNoteTypeList() {
		// run the query
		$noteTypeList = TblnotetypeQuery::create()
			->setFormatter('PropelArrayFormatter')
			->find();
		
		return $noteTypeList;
	}
	
	/* add note type */
	public function addNoteType($noteTypeDesc) {
			
		// create note type record
		$Tblnotetype = new Tblnotetype();
			$Tblnotetype->setNoteTypeDesc(map_entities($noteTypeDesc));
			$Tblnotetype->save();
			
		// fetch and return new notetypeid
		return $Tblnotetype->getNoteTypeID();

	}

	/********************************************************
	*************** End Note Type Methods *******************
	*********************************************************/
	
}
?>