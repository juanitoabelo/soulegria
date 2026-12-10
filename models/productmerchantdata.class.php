<?php

class ProductMerchantData extends YunkData
{	
	/*********************************************************
	**************Start Abstract Methods**********************
	**********************************************************/
	
	/* Get a piece of data from a product merchant */
	public function getInfo($fieldName,$rowID) {
		$row = TblproductmerchantsQuery::create()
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
	
	/* Get a piece of data from a product merchant */
	public function getInfoAll($rowID) {
		$row = TblproductmerchantsQuery::create()
			->setFormatter('PropelArrayFormatter')
			->findPK($rowID);
		return $row;
	}
	
	/* Set a piece of data for a product merchant */
	public function setInfo($fieldName,$fieldValue,$rowID) {
		TblproductmerchantsQuery::create()
		  ->filterByProductMerchantID($rowID)
		  ->update(array($fieldName => map_entities($fieldValue)));
		  
		return 1;	
	}
	
	/* set multiple values for a product merchant */
	public function setInfoArray($data,$rowID) {
		TblproductmerchantsQuery::create()
		  ->filterByProductMerchantID($rowID)
		  ->update(array_map('map_entities',$data));
		  
		return 1;
	}

	/********************************************************
	*************** End Abstract Methods ********************
	*********************************************************/
	
	/*********************************************************
	**************Start Product Merchant Methods**************
	**********************************************************/
	
	/* Get Product Merchant List */
	public function getProductMerchantList($productID) {
		$productMerchantList = TblproductmerchantsQuery::create()
			->filterByProductID($productID)
			->setFormatter('PropelArrayFormatter')
			->find();
			
		$merchant = new MerchantData();
		$invoice = new ClientInvoiceData();
		foreach ($productMerchantList as $myKey => $myValue) {
			$productMerchantList[$myKey]['Merchant'] = $merchant->getInfoAll($myValue['MerchantID']);
			$productMerchantList[$myKey]['Merchant']['ChargedAmount'] = $invoice->getMerchantInvoiceAmount($myValue['MerchantID']);
		}
		
		return $productMerchantList;
	}
	
	/* Get Product Balance Merchant List */
	public function getProductBalanceMerchantList($productID) {
		$productMerchantList = TblproductmerchantsQuery::create()
			->filterByProductID($productID)
			->setFormatter('PropelArrayFormatter')
			->find();
			
		$merchant = new MerchantData();
		$merchantList = array();
		foreach ($productMerchantList as $myKey => $myValue) {
			// is this merchant account available for processing?
			if ($productID == 15  && $myValue['MerchantID'] == 2) {
			
			} else {
				$tempVal = array();
				$tempVal = $myValue;
				$tempVal['Merchant'] = $merchant->getInfoAll($myValue['MerchantID']);
				if ($tempVal['Merchant']['MerchantStatus'] != 'INACTIVE') {
					$merchantList[$tempVal['Merchant']['RatingID']][$tempVal['Merchant']['MerchantHealth']][] = $tempVal;
				}
			}
	
		}
		
		return $merchantList;
	}
	
	/* Get UnHealthy Product Merchant List */
	public function getUnHealthyProductMerchantListByRating($productID,$ratingID) {
		$productMerchantList = TblproductmerchantsQuery::create()
			->filterByProductID($productID)
			->setFormatter('PropelArrayFormatter')
			->find();
			
		$merchant = new MerchantData();
		$x = 0;
		foreach ($productMerchantList as $myKey => $myValue) {
			$merchantDetails = $merchant->getInfoAll($myValue['MerchantID']);
			
			if ($merchantDetails['RatingID'] == $ratingID) {
				if ($merchantDetails['MerchantHealth'] == 'C' || $merchantDetails['MerchantHealth'] == 'D') {
					$tempList[$x] = $myValue;
					$tempList[$x]['Merchant'] = $merchantDetails;
				}
			}
		
		}
		
		return $tempList;
	}
	
	/* Get Healthy Product Merchant List */
	public function getHealthyProductMerchantListByRating($productID,$ratingID) {
		$productMerchantList = TblproductmerchantsQuery::create()
			->filterByProductID($productID)
			->setFormatter('PropelArrayFormatter')
			->find();
			
		$merchant = new MerchantData();
		$x = 0;
		foreach ($productMerchantList as $myKey => $myValue) {
			$merchantDetails = $merchant->getInfoAll($myValue['MerchantID']);
			
			if ($merchantDetails['RatingID'] == $ratingID) {
				if ($merchantDetails['MerchantHealth'] == 'A' || $merchantDetails['MerchantHealth'] == 'B') {
					$tempList[$x] = $myValue;
					$tempList[$x]['Merchant'] = $merchantDetails;
				}
			}
		
		}
		
		return $tempList;
	}
	
	/* Get Merchant Product List */
	public function getMerchantProductList($merchantID) {
		$productMerchantList = TblproductmerchantsQuery::create()
			->filterByMerchantID($merchantID)
			->setFormatter('PropelArrayFormatter')
			->find();
			
		$product = new ProductData();
		foreach ($productMerchantList as $myKey => $myValue) {
			$productMerchantList[$myKey]['Product'] = $product->getInfoAll($myValue['ProductID']);
		}
		
		return $productMerchantList;
	}
	
	/* Add Product Merchant */
	public function addProductMerchant($productID,$merchantID) {
		$Tblproductmerchants = new Tblproductmerchants();
			$Tblproductmerchants->setProductID($productID);
			$Tblproductmerchants->setMerchantID($merchantID);
			$Tblproductmerchants->save();
		
		return 1;
	}
	
	/* Remove Product Merchant */
	public function removeProductMerchant($productMerchantID) {
		TblproductmerchantsQuery::create()
		  ->filterByProductMerchantID($productMerchantID)
		  ->delete();
		
		return 1;
	}

	/********************************************************
	*************** End Product Merchant Methods ************
	*********************************************************/
	
}
?>