<?php

class MerchantData extends YunkData
{	
	/*********************************************************
	**************Start Abstract Methods**********************
	**********************************************************/
	
	/* Get a piece of data from a merchant */
	public function getInfo($fieldName,$rowID) {
		$row = TblmerchantsQuery::create()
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
	
	/* Get a piece of data from a merchant */
	public function getInfoAll($rowID) {
		$row = TblmerchantsQuery::create()
			->setFormatter('PropelArrayFormatter')
			->findPK($rowID);
		return $row;
	}
	
	/* Set a piece of data for a merchant */
	public function setInfo($fieldName,$fieldValue,$rowID) {
		TblmerchantsQuery::create()
		  ->filterByMerchantID($rowID)
		  ->update(array($fieldName => map_entities($fieldValue)));
		  
		return 1;	
	}
	
	/* set multiple values for a merchant */
	public function setInfoArray($data,$rowID) {
		TblmerchantsQuery::create()
		  ->filterByMerchantID($rowID)
		  ->update(array_map('map_entities',$data));
		  
		return 1;
	}

	/********************************************************
	*************** End Abstract Methods ********************
	*********************************************************/
	
	/*********************************************************
	**************Start Merchant Methods**********************
	**********************************************************/
	
	/* Get Merchant List */
	public function getMerchantList() {
		$merchantList = TblmerchantsQuery::create()
			->setFormatter('PropelArrayFormatter')
			->find();
			
		$gateway = new GatewayData();
		foreach ($merchantList as $myKey => $myValue) {
			$merchantList[$myKey]['Gateway'] = $gateway->getInfoAll($myValue['GatewayID']);
		}
		
		return $merchantList;
	}
	
	/* Get Merchant List by Owner */
	public function getMerchantListByOwner($ownerID) {
		$merchantList = TblmerchantsQuery::create()
			->filterByOwnerID($ownerID)
			->setFormatter('PropelArrayFormatter')
			->find();
			
		$gateway = new GatewayData();
		$invoice = new ClientInvoiceData();
		foreach ($merchantList as $myKey => $myValue) {
			$merchantList[$myKey]['Gateway'] = $gateway->getInfoAll($myValue['GatewayID']);
			$merchantList[$myKey]['ChargedAmount'] = $invoice->getMerchantInvoiceAmount($myValue['MerchantID']);
			$merchantList[$myKey]['RefundAmount'] = $invoice->getMerchantInvoiceRefundAmount($myValue['MerchantID'],1);
			$merchantList[$myKey]['ChargebackAmount'] = $invoice->getMerchantInvoiceChargeBackAmount($myValue['MerchantID'],1);
		}
		
		return $merchantList;
	}
	
	/* Get Merchant List by Rating */
	public function getMerchantListByRating($ratingID) {
		$merchantList = TblmerchantsQuery::create()
			->filterByRatingID($ratingID)
			->setFormatter('PropelArrayFormatter')
			->find();
			
		$gateway = new GatewayData();
		foreach ($merchantList as $myKey => $myValue) {
			$merchantList[$myKey]['Gateway'] = $gateway->getInfoAll($myValue['GatewayID']);
		}
		
		return $merchantList;
	}
	
	/* Get UnHealthy Merchant List by Rating */
	public function getUnHealthyMerchantListByRating($ratingID) {
		$merchantList = TblmerchantsQuery::create()
			->condition('cond1', 'Tblmerchants.RatingID = ?', $ratingID)     
			->condition('cond2', 'Tblmerchants.MerchantHealth = ?', 'C')     
  			->condition('cond3', 'Tblmerchants.MerchantHealth = ?', 'D')
  			->combine(array('cond2', 'cond3'), 'or', 'cond23')   
			->where(array('cond1', 'cond23'), 'and')
			->setFormatter('PropelArrayFormatter')
			->find();
			
		$gateway = new GatewayData();
		foreach ($merchantList as $myKey => $myValue) {
			$merchantList[$myKey]['Gateway'] = $gateway->getInfoAll($myValue['GatewayID']);
		}
		
		return $merchantList;
	}
	
	/* Get Healthy Merchant List by Rating */
	public function getHealthyMerchantListByRating($ratingID) {
		$merchantList = TblmerchantsQuery::create()
			->condition('cond1', 'Tblmerchants.RatingID = ?', $ratingID)     
			->condition('cond2', 'Tblmerchants.MerchantHealth = ?', 'A')     
  			->condition('cond3', 'Tblmerchants.MerchantHealth = ?', 'B')
  			->combine(array('cond2', 'cond3'), 'or', 'cond23')   
			->where(array('cond1', 'cond23'), 'and')
			->setFormatter('PropelArrayFormatter')
			->find();
			
		$gateway = new GatewayData();
		foreach ($merchantList as $myKey => $myValue) {
			$merchantList[$myKey]['Gateway'] = $gateway->getInfoAll($myValue['GatewayID']);
		}
		
		return $merchantList;
	}
	
	/* add merchant */
	public function addMerchant($merchantName,$gatewayID,$ownerID,$limitAmount,$buffer) {
		// create merchant record
		$Tblmerchants = new Tblmerchants();
			$Tblmerchants->setMerchantName(map_entities($merchantName));
			$Tblmerchants->setGatewayID($gatewayID);
			$Tblmerchants->setOwnerID($ownerID);
			$Tblmerchants->setLimitAmount($limitAmount);
			$Tblmerchants->setBuffer($buffer);
			$Tblmerchants->save();
		
		// fetch and return new merchantid
		return $Tblmerchants->getMerchantID();
	}

	/********************************************************
	*************** End Merchant Methods ********************
	*********************************************************/
	
}
?>