<?php

class SystemData extends YunkData
{	
	/*********************************************************
	**************Start Abstract Methods**********************
	**********************************************************/
	
	/* Get a piece of data from a to do */
	public function getInfo($fieldName,$rowID) {
		$row = TblsystemQuery::create()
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
	
	/* Get a piece of data from a to do */
	public function getInfoAll($rowID) {
		$row = TblsystemQuery::create()
			->setFormatter('PropelArrayFormatter')
			->findPK($rowID);
		return $row;
	}
	
	/* Set a piece of data for a to do */
	public function setInfo($fieldName,$fieldValue,$rowID) {
		TblsystemQuery::create()
		  ->filterBySystemID($rowID)
		  ->update(array($fieldName => $fieldValue));
		  
		return 1;	
	}
	
	/* set multiple values for a to do */
	public function setInfoArray($data,$rowID) {
		TblsystemQuery::create()
		  ->filterBySystemID($rowID)
		  ->update($data);
		  
		return 1;
	}

	/********************************************************
	*************** End Abstract Methods ********************
	*********************************************************/
	
	/*********************************************************
	**************Start to do Methods*******************
	**********************************************************/
	
	public function find() {
		$res = TblsystemQuery::create()
			->setFormatter('PropelArrayFormatter')
			->find();
		
		return $res;
	}
	
	
	/********************************************************
	*************** End to do Methods *****************
	*********************************************************/
	
}
?>