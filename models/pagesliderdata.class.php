<?php

class PageSliderData extends YunkData
{	
	/*********************************************************
	**************Start Abstract Methods**********************
	**********************************************************/
	
	/* Get a piece of data from a record */
	public function getInfo($fieldName,$rowID) {
		$row = TblpagesliderQuery::create()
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
		$row = TblpagesliderQuery::create()
			->setFormatter('PropelArrayFormatter')
			->findPK($rowID);
		return $row;
	}
	
	/* Set a piece of data for a record */
	public function setInfo($fieldName,$fieldValue,$rowID) {
		
		TblpagesliderQuery::create()
		  ->filterByPageSliderID($rowID)
		  ->update(array($fieldName => $fieldValue));
		  
		return 1;
			
	}
	
	/* set multiple values for a record */
	public function setInfoArray($data,$rowID) {
		
		$mysqlNow = $this->myDate->formatFromString(FMT_DATEMYSQL,'now');
		$data['ModifiedDate'] = $mysqlNow;
		
		TblpagesliderQuery::create()
		  ->filterByPageSliderID($rowID)
		  ->update($data);
		  
		return 1;
		
	}

	/********************************************************
	*************** End Abstract Methods ********************
	*********************************************************/
	
	/*********************************************************
	******************Start page slider Methods***************
	**********************************************************/
	
	/* Add  */
	public function add($pageID, $sliderType, $imageSrc, $imageTitle, $imageSub, $imageLink, $imageSort) {
		
		$Tblpageslider = new Tblpageslider();
			$Tblpageslider->setSliderType(map_entities($sliderType));
			$Tblpageslider->setPageID($pageID);
			$Tblpageslider->setImageSrc(map_entities($imageSrc));
			
			$Tblpageslider->setImageTitle(map_entities($imageTitle));
			$Tblpageslider->setImageSub(map_entities($imageSub));
			$Tblpageslider->setImageLink(map_entities($imageLink));
			$Tblpageslider->setImageSort($imageSort);

			$Tblpageslider->save();
			
		$pageSliderID = $Tblpageslider->getPageID();
		
		return $pageSliderID;
		
	}
	
	public function getSlidersByPage($pageID) {
		
		$row = TblpagesliderQuery::create()
			->filterByPageID($pageID)
			->orderByImageSort()
			->setFormatter('PropelArrayFormatter')
			->find();
			
		return $row;
	
	}
	
	public function getSlidersByPageAndType($pageID, $type) {
		
		$row = TblpagesliderQuery::create()
			->filterByPageID($pageID)
			->filterBySliderType($type)
			->orderByImageSort()
			->setFormatter('PropelArrayFormatter')
			->find();
			
		return $row;
	
	}

	public function deleteSlider($pageSliderID) {
		
		TblpagesliderQuery::create()
			->filterByPageSliderID($pageSliderID)
			->delete();
			
		return true;
	}
	
	
	/********************************************************
	*************** End page slider Methods *****************
	*********************************************************/
	
}
?>