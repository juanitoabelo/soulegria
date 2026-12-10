<?php

class ClientInvoiceData extends YunkData
{	
	/*********************************************************
	**************Start Abstract Methods**********************
	**********************************************************/
	
	/* Get a piece of data from an invoice */
	public function getInfo($fieldName,$rowID) {
		$row = TblclientinvoicesQuery::create()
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
	
	/* Get a piece of data from an invoice */
	public function getInfoAll($rowID) {
		$row = TblclientinvoicesQuery::create()
			->setFormatter('PropelArrayFormatter')
			->findPK($rowID);
		return $row;
	}
	
	/* Set a piece of data for an invoice */
	public function setInfo($fieldName,$fieldValue,$rowID) {
		TblclientinvoicesQuery::create()
		  ->filterByClientInvoiceID($rowID)
		  ->update(array($fieldName => map_entities($fieldValue)));
		  
		return 1;	
	}
	
	/* set multiple values for an invoice */
	public function setInfoArray($data,$rowID) {
		TblclientinvoicesQuery::create()
		  ->filterByClientInvoiceID($rowID)
		  ->update(array_map('map_entities',$data));
		  
		return 1;
	}

	/********************************************************
	*************** End Abstract Methods ********************
	*********************************************************/
	
	/*********************************************************
	**************Start Invoice Methods***********************
	**********************************************************/
	
	/* add an invoice */
	public function addInvoice($clientID,$campaignID,$publisherID,$subID,$invoiceAmount,$chargeNum) {
		// prepare a variable with the current date
		$myDate = new Date();
		$mysqlNow = $myDate->formatFromString(FMT_DATEMYSQL,"Now");
		
		// get product id and company id from the campaign id
		$campaign = new CampaignData();
		$product = new ProductData();
		
		$productID = $campaign->getInfo('ProductID',$campaignID);
		$companyID = $product->getInfo('CompanyID',$productID);
				
		// create invoice record
		$Tblclientinvoices = new Tblclientinvoices();
			$Tblclientinvoices->setClientID($clientID);
			$Tblclientinvoices->setCampaignID($campaignID);
			$Tblclientinvoices->setProductID($productID);
			$Tblclientinvoices->setCompanyID($companyID);
			$Tblclientinvoices->setPublisherID($publisherID);
			$Tblclientinvoices->setSubID($subID);
			$Tblclientinvoices->setInvoiceAmount($invoiceAmount);
			$Tblclientinvoices->setChargeNum($chargeNum);
			$Tblclientinvoices->setCreatedDate($mysqlNow);
			$Tblclientinvoices->save();
			
		// return the invoice id
		return $Tblclientinvoices->getClientInvoiceID();
	}
	
	/* get last merchant account used for a client invoice */
	public function getLastInvoiceMerchantID($clientID,$campaignID,$chargeNum) {
		// lets get what the last charge num would be
		$lastChargeNum = $chargeNum - 1;
		
		// now we can query for the last invoice for this client, in 
		// this campaign, using the correct sequence number
		$result = TblclientinvoicesQuery::create()
			->filterByClientID($clientID)
			->filterByCampaignID($campaignID)
			->filterByChargeNum($lastChargeNum)
			->filterByIsApproved(1)
			->setFormatter('PropelArrayFormatter')
			->find();
			
		// if we find a result it will return the first merchant id found
		foreach ($result as $myInvoice) {
			return $myInvoice['MerchantID'];
		}
		
		// otherwise we return 0, indicating no merchant id found
		return 0;
		
	}
	
	/* get last charge num for a client invoice */
	public function getLastInvoiceChargeNum($clientID,$campaignID) {
		// lets get what the last charge num would be
		$lastChargeNum = $chargeNum - 1;
		
		// now we can query for the last invoice for this client, in 
		// this campaign, using the correct sequence number
		$result = TblclientinvoicesQuery::create()
			->filterByClientID($clientID)
			->filterByCampaignID($campaignID)
			->filterByIsApproved(1)
			->setFormatter('PropelArrayFormatter')
			->find();
			
		$tempChargeNum = 1;
			
		// if we find a result it will return the first merchant id found
		foreach ($result as $myInvoice) {
			if ($myInvoice['ChargeNum'] > $tempChargeNum) {
				$tempChargeNum = $myInvoice['ChargeNum'];
			}
		}
		
		return $tempChargeNum;
	}
	
	/* get invoices to process */
	public function getProcessInvoiceList($campaignID,$beforeDate,$isTrial) {
		$result = TblclientinvoicesQuery::create()
			->condition('cond1', 'Tblclientinvoices.CampaignID = ?', $campaignID)     
			->condition('cond2', 'Tblclientinvoices.IsAttempt = ?', 0)     
  			->condition('cond3', 'Tblclientinvoices.CreatedDate < ?', $beforeDate)
  			->_if($isTrial)
				->condition('cond4', 'Tblclientinvoices.ChargeNum = ?', 2)
			->_endif()
			->_if(!$isTrial)
				->condition('cond4', 'Tblclientinvoices.ChargeNum > ?', 2)
			->_endif()   
			->condition('cond5', 'Tblclientinvoices.IsRetry = ?', 0)
			->where(array('cond1', 'cond2', 'cond3', 'cond4', 'cond5'), 'and')
			->setFormatter('PropelArrayFormatter')
			->find();
		
		return $result;
	}
	
	/* get retry invoices to process */
	public function getProcessInvoiceRetryList($campaignID,$beforeDate) {
		$result = TblclientinvoicesQuery::create()
			->condition('cond1', 'Tblclientinvoices.CampaignID = ?', $campaignID) 
			->condition('cond2', 'Tblclientinvoices.IsRetry = ?', 1)    
			->condition('cond3', 'Tblclientinvoices.IsAttempt = ?', 0)     
  			->condition('cond4', 'Tblclientinvoices.CreatedDate < ?', $beforeDate)
			->where(array('cond1', 'cond2', 'cond3', 'cond4'), 'and')
			->setFormatter('PropelArrayFormatter')
			->find();
		
		return $result;
	}
	
	/* search invoices */
	public function searchInvoiceList($searchBy,$searchVal,$startDate,$endDate) {
		$result = TblclientinvoicesQuery::create()
			->condition('cond1', 'Tblclientinvoices.'.$searchBy.' = ?', $searchVal)     
			->condition('cond2', 'Tblclientinvoices.CreatedDate >= ?', $startDate)     
  			->condition('cond3', 'Tblclientinvoices.CreatedDate <= ?', $endDate)   
			->where(array('cond1', 'cond2', 'cond3'), 'and')
			->setFormatter('PropelArrayFormatter')
			->find();
			
		return $result;
	}
	
	/* get product rating invoice amount */
	public function getProductRatingInvoiceAmount($productID,$ratingID) {
		$myYear = date('Y');
		$myMonth = date('m');
		$myDate = $myYear.'-'.$myMonth.'-1';
		
		$result = TblclientinvoicesQuery::create()
			->condition('cond1', 'Tblclientinvoices.ProductID = ?', $productID)     
			->condition('cond2', 'Tblclientinvoices.RatingID = ?', $ratingID)     
  			->condition('cond3', 'Tblclientinvoices.ChargeDate > ?', $myDate)
  			->condition('cond4', 'Tblclientinvoices.IsApproved = ?', 1)   
			->where(array('cond1', 'cond2', 'cond3', 'cond4'), 'and')
			->withColumn('sum(Tblclientinvoices.InvoiceAmount)', 'SumAmount')
			->select(array('SumAmount'))
			->find();

		if ($result) {
			foreach ($result as $myResult) {
				return $myResult;
			}
		} else {
			return 0;
		}		
		
	}
	
	/* get product invoice amount */
	public function getProductInvoiceAmount($productID) {
		$myYear = date('Y');
		$myMonth = date('m');
		$myDate = $myYear.'-'.$myMonth.'-1';
		
		$result = TblclientinvoicesQuery::create()
			->condition('cond1', 'Tblclientinvoices.ProductID = ?', $productID)         
  			->condition('cond2', 'Tblclientinvoices.ChargeDate > ?', $myDate)
  			->condition('cond3', 'Tblclientinvoices.IsApproved = ?', 1)   
			->where(array('cond1', 'cond2', 'cond3'), 'and')
			->withColumn('sum(Tblclientinvoices.InvoiceAmount)', 'SumAmount')
			->select(array('SumAmount'))
			->find();

		if ($result) {
			foreach ($result as $myResult) {
				return $myResult;
			}
			return 0;
		} else {
			return 0;
		}		
		
	}
	
	/* get merchant invoice amount */
	public function getMerchantInvoiceAmount($merchantID) {
		$myYear = date('Y');
		$myMonth = date('m');
		$myDate = $myYear.'-'.$myMonth.'-01';
		
		$result = TblclientinvoicesQuery::create()
			->where('Tblclientinvoices.MerchantID = ?', $merchantID)       
  			->where('Tblclientinvoices.ChargeDate > ?', $myDate)  
  			->where('Tblclientinvoices.IsApproved = ?', 1) 
			->withColumn('sum(Tblclientinvoices.InvoiceAmount)', 'SumAmount')
			->select(array('SumAmount'))
			->find();

		if ($result) {
			foreach ($result as $myResult) {
				return $myResult;
			}
			return 0;
		} else {
			return 0;
		}		
		
	}
	
	/* get number of merchant invoices */
	public function getMerchantInvoiceCount($merchantID,$isMonthly) {
		if ($isMonthly) {
			$myYear = date('Y');
			$myMonth = date('m');
			$myDate = $myYear.'-'.$myMonth.'-1';
		} else {
			$myDate = '2010-01-01';
		}
	
		$result = TblclientinvoicesQuery::create()
			->condition('cond1', 'Tblclientinvoices.MerchantID = ?', $merchantID)       
  			->condition('cond2', 'Tblclientinvoices.ChargeDate > ?', $myDate)  
  			->condition('cond3', 'Tblclientinvoices.IsApproved = ?', 1) 
			->where(array('cond1', 'cond2', 'cond3'), 'and')
			->withColumn('count(Tblclientinvoices.ClientInvoiceID)', 'CountInvoice')
			->select(array('CountInvoice'))
			->find();
			
		if ($result) {
			foreach ($result as $myResult) {
				return $myResult;
			}
			return 0;
		} else {
			return 0;
		}	
	}
	
	/* get number of merchant chargebacks */
	public function getMerchantInvoiceChargeBackCount($merchantID,$isMonthly) {
		if ($isMonthly) {
			$myYear = date('Y');
			$myMonth = date('m');
			$myDate = $myYear.'-'.$myMonth.'-1';
		} else {
			$myDate = '2010-01-01';
		}
	
		$result = TblclientinvoicesQuery::create()
			->condition('cond1', 'Tblclientinvoices.MerchantID = ?', $merchantID)       
  			->condition('cond2', 'Tblclientinvoices.IsChargeback = ?', 1)
  			->condition('cond3', 'Tblclientinvoices.ChargeDate > ?', $myDate)   
			->where(array('cond1', 'cond2', 'cond3'), 'and')
			->withColumn('count(Tblclientinvoices.ClientInvoiceID)', 'CountInvoice')
			->select(array('CountInvoice'))
			->find();
			
		if ($result) {
			foreach ($result as $myResult) {
				return $myResult;
			}
			return 0;
		} else {
			return 0;
		}	
	}
	
	/* get amount of merchant chargebacks */
	public function getMerchantInvoiceChargeBackAmount($merchantID,$isMonthly) {
		if ($isMonthly) {
			$myYear = date('Y');
			$myMonth = date('m');
			$myDate = $myYear.'-'.$myMonth.'-1';
		} else {
			$myDate = '2010-01-01';
		}
	
		$result = TblclientinvoicesQuery::create()
			->condition('cond1', 'Tblclientinvoices.MerchantID = ?', $merchantID)       
  			->condition('cond2', 'Tblclientinvoices.IsChargeback = ?', 1)
  			->condition('cond3', 'Tblclientinvoices.ChargeDate > ?', $myDate)   
			->where(array('cond1', 'cond2', 'cond3'), 'and')
			->withColumn('sum(Tblclientinvoices.InvoiceAmount)', 'SumAmount')
			->select(array('SumAmount'))
			->find();
			
		if ($result) {
			foreach ($result as $myResult) {
				return $myResult;
			}
			return 0;
		} else {
			return 0;
		}	
	}
	
	/* get amount of merchant refunds */
	public function getMerchantInvoiceRefundAmount($merchantID,$isMonthly) {
		if ($isMonthly) {
			$myYear = date('Y');
			$myMonth = date('m');
			$myDate = $myYear.'-'.$myMonth.'-1';
		} else {
			$myDate = '2010-01-01';
		}
	
		$result = TblclientinvoicesQuery::create()
			->condition('cond1', 'Tblclientinvoices.MerchantID = ?', $merchantID)       
  			->condition('cond2', 'Tblclientinvoices.IsRefund = ?', 1)
  			->condition('cond3', 'Tblclientinvoices.ChargeDate > ?', $myDate)   
			->where(array('cond1', 'cond2', 'cond3'), 'and')
			->withColumn('sum(Tblclientinvoices.InvoiceAmount)', 'SumAmount')
			->select(array('SumAmount'))
			->find();
			
		if ($result) {
			foreach ($result as $myResult) {
				return $myResult;
			}
			return 0;
		} else {
			return 0;
		}	
	}
	
	/* get number of product invoices */
	public function getProductInvoiceCount($productID,$isMonthly) {
		if ($isMonthly) {
			$myYear = date('Y');
			$myMonth = date('m');
			$myDate = $myYear.'-'.$myMonth.'-1';
		} else {
			$myDate = '2010-01-01';
		}
	
		$result = TblclientinvoicesQuery::create()
			->condition('cond1', 'Tblclientinvoices.ProductID = ?', $productID)       
  			->condition('cond2', 'Tblclientinvoices.ChargeDate > ?', $myDate)   
			->where(array('cond1', 'cond2'), 'and')
			->withColumn('count(Tblclientinvoices.ClientInvoiceID)', 'CountInvoice')
			->select(array('CountInvoice'))
			->find();
			
		if ($result) {
			foreach ($result as $myResult) {
				return $myResult;
			}
			return 0;
		} else {
			return 0;
		}	
	}
	
	/* get number of product chargebacks */
	public function getProductInvoiceChargeBackCount($productID,$isMonthly) {
		if ($isMonthly) {
			$myYear = date('Y');
			$myMonth = date('m');
			$myDate = $myYear.'-'.$myMonth.'-1';
		} else {
			$myDate = '2010-01-01';
		}
	
		$result = TblclientinvoicesQuery::create()
			->condition('cond1', 'Tblclientinvoices.ProductID = ?', $productID)       
  			->condition('cond2', 'Tblclientinvoices.IsChargeBack = ?', 1)
  			->condition('cond3', 'Tblclientinvoices.ChargeDate > ?', $myDate)   
			->where(array('cond1', 'cond2', 'cond3'), 'and')
			->withColumn('count(Tblclientinvoices.ClientInvoiceID)', 'CountInvoice')
			->select(array('CountInvoice'))
			->find();
			
		if ($result) {
			foreach ($result as $myResult) {
				return $myResult;
			}
			return 0;
		} else {
			return 0;
		}	
	}
	
	/* get invoices by client */
	public function getClientInvoiceList($clientID) {
		$result = TblclientinvoicesQuery::create()
			->filterByClientID($clientID)
			->setFormatter('PropelArrayFormatter')
			->find();
			
		return $result;
	}
	
	/* mark an invoice as paid/approved */
	public function setInvoicePaid($invoiceID,$myResultText,$transactionID,$fullResponse,$merchantID,$ratingID) {
		$updateData = array();
		$updateData['IsAttempt'] = 1;
		$updateData['IsApproved'] = 1;
		
		$myDate = new Date();
		$updateData['ChargeDate'] = $myDate->formatFromString(FMT_DATEMYSQL,"Now");
		
		$updateData['ResponseMessage'] = $myResultText;
		$updateData['TransactionID'] = $transactionID;
		$updateData['EntireResponse'] = $fullResponse;
		$updateData['MerchantID'] = $merchantID;
		$updateData['RatingID'] = $ratingID;
		
		$this->setInfoArray($updateData,$invoiceID);
		
		// send email if available
		$invoiceDetails = $this->getInfoAll($invoiceID);
		$emailResponder = new EmailResponderData();
		$emailResponder->sendReceiptEmail($invoiceDetails['ProductID'],$invoiceDetails['ClientID'],$invoiceID);
		
		return $this;
	}
	
	/* mark an invoice as declined */
	public function setInvoiceDeclined($invoiceID,$myResultText,$transactionID,$fullResponse,$merchantID,$ratingID) {
		$updateData = array();
		$updateData['IsAttempt'] = 1;
		$updateData['IsDeclined'] = 1;
		
		$myDate = new Date();
		$updateData['ChargeDate'] = $myDate->formatFromString(FMT_DATEMYSQL,"Now");
		
		$updateData['ResponseMessage'] = $myResultText;
		$updateData['TransactionID'] = $transactionID;
		$updateData['EntireResponse'] = $fullResponse;
		$updateData['MerchantID'] = $merchantID;
		$updateData['RatingID'] = $ratingID;
		
		$this->setInfoArray($updateData,$invoiceID);
		return $this;
	}
	
	/* mark an invoice as error */
	public function setInvoiceError($invoiceID,$myResultText,$transactionID,$fullResponse,$merchantID,$ratingID) {
		$updateData = array();
		$updateData['IsAttempt'] = 1;
		$updateData['IsError'] = 1;
		
		$myDate = new Date();
		$updateData['ChargeDate'] = $myDate->formatFromString(FMT_DATEMYSQL,"Now");
		
		$updateData['ResponseMessage'] = $myResultText;
		$updateData['TransactionID'] = $transactionID;
		$updateData['EntireResponse'] = $fullResponse;
		$updateData['MerchantID'] = $merchantID;
		$updateData['RatingID'] = $ratingID;
		
		$this->setInfoArray($updateData,$invoiceID);
		return $this;
	}
	
	/* get merchant payment amount */
	public function getMerchantPaymentDetails($merchantID) {
		// D or F = 10%
		// C = 8%
		// B = 6%
		// A = 4%
		$percentF = .1;
		$percentD = .1;
		$percentC = .08;
		$percentB = .06;
		$percentA = .04;
		
		// get product list for merchant 
		$productMerchant = new ProductMerchantData();
		$productList = $productMerchant->getMerchantProductList($merchantID);
		
		$productHealth = array();
		// loop through list of products
		foreach ($productList as $myProduct) {
			$productHealth[$myProduct['ProductID']] = $myProduct['Product']['ProductHealth'];
		}
		
		// only pay on charges older than 45 days
		$beforeDate = $this->myDate->formatFromString(FMT_DATEMYSQL,'-45 days');
		
		// first mark the queue
		TblclientinvoicesQuery::create()
			->condition('cond1', 'Tblclientinvoices.MerchantID = ?', $merchantID)  
			->condition('cond2', 'Tblclientinvoices.IsApproved = ?', 1)     
  			->condition('cond3', 'Tblclientinvoices.MerchantPaymentID = ?', 0)
  			->condition('cond4', 'Tblclientinvoices.IsRefund = ?', 0)
  			->condition('cond5', 'Tblclientinvoices.IsChargeback = ?', 0)
  			->condition('cond6', 'Tblclientinvoices.ChargeDate < ?', $beforeDate)
  			->where(array('cond1', 'cond2', 'cond3', 'cond4', 'cond5', 'cond6'), 'and')
  			->update(array('MerchantPayQueue' => 1));
  			
  		// now get the data
  		$result = TblclientinvoicesQuery::create()
			->condition('cond1', 'Tblclientinvoices.MerchantID = ?', $merchantID)  
			->condition('cond2', 'Tblclientinvoices.IsApproved = ?', 1)     
  			->condition('cond3', 'Tblclientinvoices.MerchantPaymentID = ?', 0)
  			->condition('cond4', 'Tblclientinvoices.IsRefund = ?', 0)
  			->condition('cond5', 'Tblclientinvoices.IsChargeback = ?', 0)
  			->condition('cond6', 'Tblclientinvoices.ChargeDate < ?', $beforeDate)
  			->condition('cond7', 'Tblclientinvoices.MerchantPayQueue = ?', 1)
  			->where(array('cond1', 'cond2', 'cond3', 'cond4', 'cond5', 'cond6', 'cond7'), 'and')
  			->setFormatter('PropelArrayFormatter')
			->find();
			
		// loop through the data and create our payment details array
		$payDetails = array();
		$payDetails['Charges'] = 0;
		$payDetails['Payment'] = 0;
		foreach ($result as $myInvoice) {
			$payDetails['Charges'] += $myInvoice['InvoiceAmount'];
			switch ($productHealth[$myInvoice['ProductID']]) {
				case 'A':
					$payDetails['Payment'] += round(($myInvoice['InvoiceAmount'] * $percentA),2); 
				break;
				case 'B':
					$payDetails['Payment'] += round(($myInvoice['InvoiceAmount'] * $percentB),2); 
				break;
				case 'C':
					$payDetails['Payment'] += round(($myInvoice['InvoiceAmount'] * $percentC),2); 
				break;
				case 'D':
					$payDetails['Payment'] += round(($myInvoice['InvoiceAmount'] * $percentD),2); 
				break;
				case 'F':
					$payDetails['Payment'] += round(($myInvoice['InvoiceAmount'] * $percentF),2);
				break;
				default:
					$payDetails['Payment'] += round(($myInvoice['InvoiceAmount'] * $percentA),2); 
				break;
			}
		}
		
		return $payDetails;
  			
	}

	/********************************************************
	*************** End Invoice Methods *********************
	*********************************************************/
	
}
?>