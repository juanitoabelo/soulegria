<?php

class AdSlotData extends YunkData
{	
	
	/*********************************************************
	**************Start Abstract Methods**********************
	**********************************************************/
	
	/* Get a piece of data from an item */
	public function getInfo($fieldName,$rowID) {
		$row = TbladslotsQuery::create()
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
	
	/* Get a piece of data from an item */
	public function getInfoAll($rowID) {
		$row = TbladslotsQuery::create()
			->setFormatter('PropelArrayFormatter')
			->findPK($rowID);
		return $row;
	}
	
	/* Set a piece of data for an item */
	public function setInfo($fieldName,$fieldValue,$rowID) {
		TbladslotsQuery::create()
		  ->filterByAdSlotID($rowID)
		  ->update(array($fieldName => map_entities($fieldValue)));
		  
		return 1;	
	}
	
	/* set multiple values for an item */
	public function setInfoArray($data,$rowID) {
		TbladslotsQuery::create()
		  ->filterByAdSlotID($rowID)
		  ->update(array_map('map_entities',$data));
		  
		return 1;
	}

	/********************************************************
	*************** End Abstract Methods ********************
	*********************************************************/
	
	/*********************************************************
	**************Start Ad Methods****************************
	**********************************************************/
	
	/* Get List */
	public function getSlotList() {
		
		// run the query
		$slotList = TbladslotsQuery::create()
			->setFormatter('PropelArrayFormatter')
			->find();
		
		return $slotList;
		
	}

	/********************************************************
	*************** End Ad Methods **************************
	*********************************************************/
	
}
?>