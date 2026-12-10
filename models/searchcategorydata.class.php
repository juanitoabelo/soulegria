<?php

class SearchCategoryData extends YunkData
{	
	/*********************************************************
	**************Start Abstract Methods**********************
	**********************************************************/
	
	/* Get a piece of data from a record */
	public function getInfo($fieldName,$rowID) {
		$row = TblsearchcategoryQuery::create()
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
		$row = TblsearchcategoryQuery::create()
			->setFormatter('PropelArrayFormatter')
			->findPK($rowID);
		return $row;
	}
	
	/* Set a piece of data for a record */
	public function setInfo($fieldName,$fieldValue,$rowID) {
		TblsearchcategoryQuery::create()
		  ->filterBySearchCategoryID($rowID)
		  ->update(array($fieldName => $fieldValue));
		  
		return 1;	
	}
	
	/* set multiple values for a record */
	public function setInfoArray($data,$rowID) {
		TblsearchcategoryQuery::create()
		  ->filterBySearchCategoryID($rowID)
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
	public function addCategory($catName,$catDesc,$catImage,$catLevel,$parentList) {
	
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
	
		
		$Tblsearchcategory = new Tblsearchcategory();
			$Tblsearchcategory->setCategoryName(map_entities($catName));
			$Tblsearchcategory->setCategoryDesc($catDesc);
			$Tblsearchcategory->setCategoryImage($catImage);
			$Tblsearchcategory->setCategoryLevel($catLevel);
			$Tblsearchcategory->setDomainKey($safeForURL);
			$Tblsearchcategory->save();
			
		$catID = $Tblsearchcategory->getSearchCategoryID();
		
		$searchCategoryParent = Yunk::getModel('SearchCategoryParentData');
		
		foreach ($parentList as $myParent) {
			$searchCategoryParent->addParent($catID,$myParent);
		}
		
		return $catID;
	}
	
	public function getCategoryByDomainKey($dkey) {
		$row = TblsearchcategoryQuery::create()
			->filterByDomainKey($dkey)
			->setFormatter('PropelArrayFormatter')
			->findOne();
		return $row;
	}
	
	public function updateDK($catID) {
	
		$searchCategoryParent = Yunk::getModel('SearchCategoryParentData');
	
		$parentID = $searchCategoryParent->getParent($catID);
		
		$safeForURL = '';
	
		if ($parentID) {
			$listingTitle = $this->getInfo('CategoryName',$parentID);
			$safeForURL .= $listingTitle.'-';
		}
		
		$catName = $this->getInfo('CategoryName',$catID);
		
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
	
	public function updateAllDKs() {
		$catList = TblsearchcategoryQuery::create()
			->filterByCategoryLevel(1)
			->setFormatter('PropelArrayFormatter')
  			->find();
  			
  		foreach ($catList as $myCat) {
	  		$this->updateDK($myCat['SearchCategoryID']);
  		}
	}
	
	// get list of categories by parent id .. allows for limit by first letter of category
	public function getCategoriesByParent($parentID,$startLetter = '') {
		
		$searchCategoryParent = Yunk::getModel('SearchCategoryParentData');
		
		$catList = $searchCategoryParent->getCategoryList($parentID);
		
		$finalList = array();
		
		foreach ($catList as $myCat) {
			
			$catID = $myCat['CategoryID'];
			
			$catDetails = $this->getInfoAll($catID);
			
			if ($startLetter == '') {
				$finalList[] = $catDetails;
			} elseif (substr($catDetails['CategoryName'], 0, 1) == $startLetter) {
				$finalList[] = $catDetails;
			}
		}
		
		return $finalList;
	
	}
	
	public function getCategoriesByParentRecent($parentID,$startLetter = '') {
		
		$searchCategoryParent = Yunk::getModel('SearchCategoryParentData');
		
		$catList = $searchCategoryParent->getCategoryListRecent($parentID);
		
		$finalList = array();
		
		foreach ($catList as $myCat) {
			
			$catID = $myCat['CategoryID'];
			
			$catDetails = $this->getInfoAll($catID);
			
			if ($startLetter == '') {
				$finalList[] = $catDetails;
			} elseif (substr($catDetails['CategoryName'], 0, 1) == $startLetter) {
				$finalList[] = $catDetails;
			}
		}
		
		return $finalList;
	
	}
	
	public function getCategoryGroupList() {
		
		$groupList = TblsearchcategorygroupsQuery::create()
			->orderByGroupName()
			->setFormatter('PropelArrayFormatter')
  			->find();
  			
  		return $groupList;
  		
	} 
	
	/********************************************************
	*************** End category Methods ********************
	*********************************************************/
	
}
?>