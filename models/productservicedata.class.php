<?php

class ProductServiceData extends YunkData
{	
	/*********************************************************
	**************Start Abstract Methods**********************
	**********************************************************/
	
	/* Get a piece of data from a product service */
	public function getInfo($fieldName,$rowID) {
		$row = TblproductserviceQuery::create()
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
	
	/* Get a piece of data from a product service */
	public function getInfoAll($rowID) {
		$row = TblproductserviceQuery::create()
			->setFormatter('PropelArrayFormatter')
			->findPK($rowID);
		return $row;
	}
	
	/* Set a piece of data for a product service */
	public function setInfo($fieldName,$fieldValue,$rowID) {
		TblproductserviceQuery::create()
		  ->filterByProductServiceID($rowID)
		  ->update(array($fieldName => map_entities($fieldValue)));
		  
		return 1;	
	}
	
	/* set multiple values for a product service */
	public function setInfoArray($data,$rowID) {
		TblproductserviceQuery::create()
		  ->filterByProductServiceID($rowID)
		  ->update(array_map('map_entities',$data));
		  
		return 1;
	}

	/********************************************************
	*************** End Abstract Methods ********************
	*********************************************************/
	
	/*********************************************************
	**************Start Product Service Methods***************
	**********************************************************/
	
	/* Get Product Service List */
	public function getProductServiceList($productID) {
		$productServiceList = TblproductserviceQuery::create()
			->filterByProductID($productID)
			->setFormatter('PropelArrayFormatter')
			->find();
		
		return $productServiceList;
	}
	
	/* Add Product Service */
	public function addProductService($productID,$serviceType) {
		$Tblproductservice = new Tblproductservice();
			$Tblproductservice->setProductID($productID);
			$Tblproductservice->setServiceType(map_entities($serviceType));
			$Tblproductservice->save();
		
		$productServiceID = $Tblproductservice->getProductServiceID();
		
		return $productServiceID;
	}
	
	/* Remove Product Service */
	public function removeProductService($productServiceID) {		
		// remove actual product service now
		TblproductserviceQuery::create()
		  ->filterByProductServiceID($productServiceID)
		  ->delete();
		
		return 1;
	}
	
	/* Get Service List By Type */
	public function getServiceListByType($serviceType) {
		$productServiceList = TblproductserviceQuery::create()
			->filterByServiceType($serviceType)
			->setFormatter('PropelArrayFormatter')
			->find();
		
		return $productServiceList;
	}

	/********************************************************
	*************** End Product Service Methods *************
	*********************************************************/
	
}
?>