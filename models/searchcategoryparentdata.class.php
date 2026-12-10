<?php

class SearchCategoryParentData extends YunkData
{	
	/*********************************************************
	**************Start Abstract Methods**********************
	**********************************************************/
	
	/* Get a piece of data from a record */
	public function getInfo($fieldName,$rowID) {
		$row = TblsearchcategoryparentQuery::create()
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
		$row = TblsearchcategoryparentQuery::create()
			->setFormatter('PropelArrayFormatter')
			->findPK($rowID);
		return $row;
	}
	
	/* Set a piece of data for a record */
	public function setInfo($fieldName,$fieldValue,$rowID) {
		TblsearchcategoryparentQuery::create()
		  ->filterBySearchCategoryParentID($rowID)
		  ->update(array($fieldName => map_entities($fieldValue)));
		  
		return 1;	
	}
	
	/* set multiple values for a record */
	public function setInfoArray($data,$rowID) {
		TblsearchcategoryparentQuery::create()
		  ->filterBySearchCategoryParentID($rowID)
		  ->update(array_map('map_entities',$data));
		  
		return 1;
	}

	/********************************************************
	*************** End Abstract Methods ********************
	*********************************************************/
	
	/*********************************************************
	**************Start category parent Methods***************
	**********************************************************/
	
	/* Add category parent */
	public function addParent($catID,$parentID) {
		
		$Tblsearchcategoryparent = new Tblsearchcategoryparent();
			$Tblsearchcategoryparent->setCategoryID($catID);
			$Tblsearchcategoryparent->setParentID($parentID);
			$Tblsearchcategoryparent->save();
			
		$theID = $Tblsearchcategoryparent->getCategoryParentID();
		
		return $theID;
	}
	
	// get list of categories by parent id
	public function getCategoryList($parentID) {
		
		$catList = TblsearchcategoryparentQuery::create()
  				->filterByParentID($parentID)
				->setFormatter('PropelArrayFormatter')
  				->find();
		
		return $catList;
	
	}
	
	public function getCategoryListRecent($parentID) {
		
		$catList = TblsearchcategoryparentQuery::create()
  				->filterByParentID($parentID)
  				->orderByCategoryID('desc')
  				->limit(5)
				->setFormatter('PropelArrayFormatter')
  				->find();
		
		return $catList;
	
	}
	
	// get list of categories by parent id
	public function getParent($catID) {
		
		$catList = TblsearchcategoryparentQuery::create()
  				->filterByCategoryID($catID)
				->setFormatter('PropelArrayFormatter')
  				->find();
  				
  		foreach ($catList as $myCat) {
	  		return $myCat['ParentID'];
  		}
		
		return false;
	
	}
	
	/********************************************************
	*************** End category parent Methods *************
	*********************************************************/
	
}
?>