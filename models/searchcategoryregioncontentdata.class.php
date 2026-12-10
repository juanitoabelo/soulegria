<?php

class SearchCategoryRegionContentData extends YunkData
{	
	/*********************************************************
	**************Start Abstract Methods**********************
	**********************************************************/
	
	/* Get a piece of data from a record */
	public function getInfo($fieldName,$rowID) {
		$row = TblsearchcategoryregioncontentQuery::create()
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
		$row = TblsearchcategoryregioncontentQuery::create()
			->setFormatter('PropelArrayFormatter')
			->findPK($rowID);
		return $row;
	}
	
	/* Set a piece of data for a record */
	public function setInfo($fieldName,$fieldValue,$rowID) {
		TblsearchcategoryregioncontentQuery::create()
		  ->filterByContentID($rowID)
		  ->update(array($fieldName => $fieldValue));
		  
		return 1;	
	}
	
	/* set multiple values for a record */
	public function setInfoArray($data,$rowID) {
		TblsearchcategoryregioncontentQuery::create()
		  ->filterByContentID($rowID)
		  ->update($data);
		  
		return 1;
	}

	/********************************************************
	*************** End Abstract Methods ********************
	*********************************************************/
	
	/*********************************************************
	**************Start content Methods**********************
	**********************************************************/
	
	/* Add content */
	public function addContent($catID,$regionState,$regionStatePart,$customText) {
		
		$Tblsearchcategoryregioncontent = new Tblsearchcategoryregioncontent();
			$Tblsearchcategoryregioncontent->setSearchCategoryID($catID);
			$Tblsearchcategoryregioncontent->setRegionState($regionState);
			$Tblsearchcategoryregioncontent->setRegionStatePart($regionStatePart);
			$Tblsearchcategoryregioncontent->setCustomText($customText);
			$Tblsearchcategoryregioncontent->save();
			
		$contentID = $Tblsearchcategoryregioncontent->getContentID();
				
		return $contentID;
	}
	
	public function getContentByCategory($catID) {
		$row = TblsearchcategoryregioncontentQuery::create()
			->filterBySearchCategoryID($catID)
			->setFormatter('PropelArrayFormatter')
			->find();
		return $row;
	}
	
	public function getContentByCategoryAndState($catID,$regionState) {
		$result = TblsearchcategoryregioncontentQuery::create()
			->filterBySearchCategoryID($catID)
			->filterByRegionState($regionState)
			->filterByRegionStatePart('')
			->setFormatter('PropelArrayFormatter')
			->find();
			
		foreach ($result as $row) {
			return $row['CustomText'];
		}
		
		$searchCategory = Yunk::getModel('SearchCategoryData');
		$catDetails = $searchCategory->getInfoAll($catID);
		
		$desc = $catDetails['CategoryDesc'];
		if (strlen($catDetails['StateInit'])) { 
			$desc = $catDetails['StateInit'];
		}
		
		return $desc;
	}
	
	public function getContentByCategoryAndStateAndPart($catID,$regionState,$regionStatePart) {
		$result = TblsearchcategoryregioncontentQuery::create()
			->filterBySearchCategoryID($catID)
			->filterByRegionState($regionState)
			->filterByRegionStatePart($regionStatePart)
			->setFormatter('PropelArrayFormatter')
			->find();
			
		foreach ($result as $row) {
			return $row['CustomText'];
		}
			
		$searchCategory = Yunk::getModel('SearchCategoryData');
		$catDetails = $searchCategory->getInfoAll($catID);
		
		$desc = $catDetails['CategoryDesc'];
		if (strlen($catDetails['CityInit'])) { 
			$desc = $catDetails['CityInit'];
		}
		
		return $desc;
	}
	
	public function checkContentByCategoryAndStateAndPart($catID,$regionState,$regionStatePart) {
		$result = TblsearchcategoryregioncontentQuery::create()
			->filterBySearchCategoryID($catID)
			->filterByRegionState($regionState)
			->filterByRegionStatePart($regionStatePart)
			->setFormatter('PropelArrayFormatter')
			->find();
			
		foreach ($result as $row) {
			return true;
		}
			
		return false;
	}
	
	/********************************************************
	*************** End content Methods ********************
	*********************************************************/
	
}
?>