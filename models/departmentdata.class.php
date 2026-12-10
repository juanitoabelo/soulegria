<?php

class DepartmentData extends YunkData
{	
	
	/*********************************************************
	**************Start Abstract Methods**********************
	**********************************************************/
	
	/* Get a piece of data from a department */
	public function getInfo($fieldName,$rowID) {
		$row = TbldepartmentsQuery::create()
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
	
	/* Get a piece of data from a department */
	public function getInfoAll($rowID) {
		$row = TbldepartmentsQuery::create()
			->setFormatter('PropelArrayFormatter')
			->findPK($rowID);
		return $row;
	}
	
	/* Set a piece of data for a department */
	public function setInfo($fieldName,$fieldValue,$rowID) {
		TbldepartmentsQuery::create()
		  ->filterByDepartmentID($rowID)
		  ->update(array($fieldName => map_entities($fieldValue)));
		  
		return 1;	
	}
	
	/* set multiple values for a department */
	public function setInfoArray($data,$rowID) {
		TbldepartmentsQuery::create()
		  ->filterByDepartmentID($rowID)
		  ->update(array_map('map_entities',$data));
		  
		return 1;
	}

	/********************************************************
	*************** End Abstract Methods ********************
	*********************************************************/
	
	/*********************************************************
	**************Start Department Methods********************
	**********************************************************/
	
	/* Get Department List */
	public function getDepartmentList() {
		// run the query
		$departmentList = TbldepartmentsQuery::create()
			->setFormatter('PropelArrayFormatter')
			->find();
		
		return $departmentList;
	}
	
	/* add department */
	public function addDepartment($departmentName) {
			
		// create department record
		$Tbldepartments = new Tbldepartments();
			$Tbldepartments->setDepartmentName(map_entities($departmentName));
			$Tbldepartments->save();
			
		// fetch and return new departmentid
		return $Tbldepartments->getDepartmentID();

	}

	/********************************************************
	*************** End Department Methods ******************
	*********************************************************/
	
}
?>