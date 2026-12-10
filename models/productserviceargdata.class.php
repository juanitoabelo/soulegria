<?php

class ProductServiceArgData extends YunkData
{	
	/*********************************************************
	**************Start Abstract Methods**********************
	**********************************************************/
	
	/* Get a piece of data from a product service arg */
	public function getInfo($fieldName,$rowID) {
		$row = TblproductserviceargsQuery::create()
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
	
	/* Get a piece of data from a product service arg */
	public function getInfoAll($rowID) {
		$row = TblproductserviceargsQuery::create()
			->setFormatter('PropelArrayFormatter')
			->findPK($rowID);
		return $row;
	}
	
	/* Set a piece of data for a product service arg */
	public function setInfo($fieldName,$fieldValue,$rowID) {
		TblproductserviceargsQuery::create()
		  ->filterByProductServiceArgID($rowID)
		  ->update(array($fieldName => map_entities($fieldValue)));
		  
		return 1;	
	}
	
	/* set multiple values for a product service arg */
	public function setInfoArray($data,$rowID) {
		TblproductserviceargsQuery::create()
		  ->filterByProductServiceArgID($rowID)
		  ->update(array_map('map_entities',$data));
		  
		return 1;
	}

	/********************************************************
	*************** End Abstract Methods ********************
	*********************************************************/
	
	/*********************************************************
	**************Start Product Service Methods***************
	**********************************************************/
	
	/* Get Product Service Args List */
	public function getProductServiceArgList($productServiceID) {
		$productServiceArgsList = TblproductserviceargsQuery::create()
			->filterByProductServiceID($productServiceID)
			->setFormatter('PropelArrayFormatter')
			->find();
		
		return $productServiceArgsList;
	}
	
	/* Add Product Service Arg */
	public function addProductServiceArg($productServiceID,$argName,$valFieldName,$valCustom) {
		$Tblproductserviceargs = new Tblproductserviceargs();
			$Tblproductserviceargs->setProductServiceID($productServiceID);
			$Tblproductserviceargs->setArgName(map_entities($argName));
			$Tblproductserviceargs->setValFieldName(map_entities($valFieldName));
			$Tblproductserviceargs->setValCustom(map_entities($valCustom));
			$Tblproductserviceargs->save();
		
		$productServiceArgID = $Tblproductserviceargs->getProductServiceArgID();
		
		return $productServiceArgID;
	}
	
	/* Remove Product Service Arg */
	public function removeProductServiceArg($productServiceArgID) {		
		// remove product service arg
		TblproductserviceargsQuery::create()
		  ->filterByProductServiceArgID($productServiceArgID)
		  ->delete();
		
		return 1;
	}

	/********************************************************
	*************** End Product Service Methods *************
	*********************************************************/
	
}
?>