<?php

class SEOImageData extends YunkData
{	
	/*********************************************************
	**************Start Abstract Methods**********************
	**********************************************************/
	
	/* Get a piece of data from a record */
	public function getInfo($fieldName,$rowID) {
		$row = TblseoimageQuery::create()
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
		$row = TblseoimageQuery::create()
			->setFormatter('PropelArrayFormatter')
			->findPK($rowID);
		return $row;
	}
	
	/* Set a piece of data for a record */
	public function setInfo($fieldName,$fieldValue,$rowID) {
		TblseoimageQuery::create()
		  ->filterBySEOImageID($rowID)
		  ->update(array($fieldName => $fieldValue));
		  
		return 1;	
	}
	
	/* set multiple values for a record */
	public function setInfoArray($data,$rowID) {
		TblseoimageQuery::create()
		  ->filterBySEOImageID($rowID)
		  ->update($data);
		  
		return 1;
	}

	/********************************************************
	*************** End Abstract Methods ********************
	*********************************************************/
	
	/*********************************************************
	**************Start SEO Image Methods*********************
	**********************************************************/
	
	/* Add image */
	public function add($catID,$regionID,$imageHTML) {
		
		$Tblseoimage = new Tblseoimage();
			$Tblseoimage->setCategoryID($catID);
			$Tblseoimage->setRegionID($regionID);
			$Tblseoimage->setImageHTML($imageHTML);
			$Tblseoimage->save();
			
		$seoImageID = $Tblseoimage->getSEOImageID();
		
		return $seoImageID;
	}
	
	public function getHTMLByCatAndRegion($catID,$regionID) {
		$result = TblseoimageQuery::create()
			->filterByCategoryID($catID)
			->filterByRegionID($regionID)
			->setFormatter('PropelArrayFormatter')
			->find();
			
		foreach ($result as $row) {
			return $row['ImageHTML'];
		}
			
		return '';
	}
	
	public function searchByCat($catID) {
		
		$result = TblseoimageQuery::create()
			->filterByCategoryID($catID)
			->setFormatter('PropelArrayFormatter')
			->find();
			
		$finalList = array();
		
		$region = Yunk::getModel('RegionData');
		
		foreach ($result as $row) {
			$regionName = $region->getInfo('RegionCode',$row['RegionID']);
			$finalList[] = array('SEOImageID' => $row['SEOImageID'],'CategoryID' => $row['CategoryID'], 'RegionID' => $row['RegionID'], 'ImageHTML' => $row['ImageHTML'], 'RegionName' => $regionName);	
		}
		
		return $finalList;
	
	}
	
	/********************************************************
	*************** End SEO Image Methods *******************
	*********************************************************/
	
}
?>