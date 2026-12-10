<?php

class SearchSubCategoryData extends YunkData
{	
	/*********************************************************
	**************Start Abstract Methods**********************
	**********************************************************/
	
	/* Get a piece of data from a record */
	public function getInfo($fieldName,$rowID) {
		$row = TblsearchsubcategoryQuery::create()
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
		$row = TblsearchsubcategoryQuery::create()
			->setFormatter('PropelArrayFormatter')
			->findPK($rowID);
		return $row;
	}
	
	/* Set a piece of data for a record */
	public function setInfo($fieldName,$fieldValue,$rowID) {
		TblsearchsubcategoryQuery::create()
		  ->filterBySubCategoryID($rowID)
		  ->update(array($fieldName => $fieldValue));
		  
		return 1;	
	}
	
	/* set multiple values for a record */
	public function setInfoArray($data,$rowID) {
		TblsearchsubcategoryQuery::create()
		  ->filterBySubCategoryID($rowID)
		  ->update($data);
		  
		return 1;
	}

	/********************************************************
	*************** End Abstract Methods ********************
	*********************************************************/
	
	/*********************************************************
	**************Start category Methods**********************
	**********************************************************/
	
	/* Add category */
	public function add($catName,$par1,$par2) {
	
		$catName = trim($catName);
	
		$safeForURL = $catName;
		
		$safeForURL = str_ireplace('&', '', $safeForURL);
		$safeForURL = str_ireplace('/', '', $safeForURL);
		$safeForURL = str_ireplace('\\', '', $safeForURL);
		$safeForURL = str_ireplace('|', '', $safeForURL);
		$safeForURL = str_ireplace('.', '', $safeForURL);
		$safeForURL = str_ireplace(',', '', $safeForURL);
		$safeForURL = str_ireplace(' ', '-', $safeForURL);
		$safeForURL = str_ireplace('--', '-', $safeForURL);
	
		
		$Tblsearchsubcategory = new Tblsearchsubcategory();
			$Tblsearchsubcategory->setSubCategoryName(map_entities($catName));
			$Tblsearchsubcategory->setPar1($par1);
			$Tblsearchsubcategory->setPar2($par2);
			$Tblsearchsubcategory->setDomainKey($safeForURL);
			$Tblsearchsubcategory->save();
			
		$catID = $Tblsearchsubcategory->getSubCategoryID();
		
		return $catID;
	}
	
	public function getByDomainKey($dkey) {
		$row = TblsearchsubcategoryQuery::create()
			->filterByDomainKey($dkey)
			->setFormatter('PropelArrayFormatter')
			->findOne();
		return $row;
	}
	
	public function updateDK($catID) {
		
		$safeForURL = '';
		
		$catName = $this->getInfo('SubCategoryName',$catID);
		
		$safeForURL .= $catName;
		
		$safeForURL = str_ireplace('&', '', $safeForURL);
		$safeForURL = str_ireplace('(', '', $safeForURL);
		$safeForURL = str_ireplace(')', '', $safeForURL);
		$safeForURL = str_ireplace('/', '', $safeForURL);
		$safeForURL = str_ireplace('\\', '', $safeForURL);
		$safeForURL = str_ireplace('|', '', $safeForURL);
		$safeForURL = str_ireplace('.', '', $safeForURL);
		$safeForURL = str_ireplace(',', '', $safeForURL);
		$safeForURL = str_ireplace(' ', '-', $safeForURL);
		$safeForURL = str_ireplace('--', '-', $safeForURL);
		
		$this->setInfo('DomainKey',$safeForURL,$catID);
		
	}
	
	public function getList() {
		
		$groupList = TblsearchsubcategoryQuery::create()
			->orderBySubCategoryName()
			->setFormatter('PropelArrayFormatter')
  			->find();
  			
  		return $groupList;
  		
	} 
	
	/********************************************************
	*************** End category Methods ********************
	*********************************************************/
	
}
?>