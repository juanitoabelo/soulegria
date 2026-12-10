<?php

class ProductServiceToData extends YunkData
{	
	/*********************************************************
	**************Start Abstract Methods**********************
	**********************************************************/
	
	/* Get a piece of data from a product service to */
	public function getInfo($fieldName,$rowID) {
		$row = TblproductservicetoQuery::create()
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
	
	/* Get a piece of data from a product service to */
	public function getInfoAll($rowID) {
		$row = TblproductservicetoQuery::create()
			->setFormatter('PropelArrayFormatter')
			->findPK($rowID);
		return $row;
	}
	
	/* Set a piece of data for a product service to */
	public function setInfo($fieldName,$fieldValue,$rowID) {
		TblproductservicetoQuery::create()
		  ->filterByProductServiceToID($rowID)
		  ->update(array($fieldName => map_entities($fieldValue)));
		  
		return 1;	
	}
	
	/* set multiple values for a product service to */
	public function setInfoArray($data,$rowID) {
		TblproductservicetoQuery::create()
		  ->filterByProductServiceToID($rowID)
		  ->update(array_map('map_entities',$data));
		  
		return 1;
	}

	/********************************************************
	*************** End Abstract Methods ********************
	*********************************************************/
	
	/*********************************************************
	**************Start Product Service Methods***************
	**********************************************************/
	
	/* Get Product Service To List */
	public function getProductServiceToList($productServiceID) {
		$productServiceToList = TblproductservicetoQuery::create()
			->filterByProductServiceID($productServiceID)
			->setFormatter('PropelArrayFormatter')
			->find();
		
		return $productServiceToList;
	}
	
	/* Add Product Service To */
	public function addProductServiceTo($productServiceID,$emailAddress) {
		$Tblproductserviceto = new Tblproductserviceto();
			$Tblproductserviceto->setProductServiceID($productServiceID);
			$Tblproductserviceto->setEmailAddress(map_entities($emailAddress));
			$Tblproductserviceto->save();
		
		$productServiceToID = $Tblproductserviceto->getProductServiceToID();
		
		return $productServiceToID;
	}
	
	/* Remove Product Service To */
	public function removeProductServiceTo($productServiceToID) {		
		// remove product service to
		TblproductservicetoQuery::create()
		  ->filterByProductServiceToID($productServiceToID)
		  ->delete();
		
		return 1;
	}

	/********************************************************
	*************** End Product Service Methods *************
	*********************************************************/
	
}
?>