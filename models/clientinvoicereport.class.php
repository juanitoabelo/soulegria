<?php

class ClientInvoiceReport extends ClientInvoiceData
{	
	
	/*********************************************************
	**************Start Invoice Methods***********************
	**********************************************************/
	
	/* billing report data */
	/* limit by is the limiting field (ie. by product), limit val is the value to limit by
	*  chargenum is which charge we are reporting on, and startdate, enddate are self explanitory */
	public function getBillingReportData($limitBy,$limitVal,$chargeNum,$startDate,$endDate) {
		// prepare dates for query
		$endDate = strtotime($endDate);
		$endDate = $endDate + 86400;
		$endDate = date("m/d/Y",$endDate);
		
		$startDate = $this->myDate->formatFromString(FMT_DATEMYSQL,$startDate);
		$endDate = $this->myDate->formatFromString(FMT_DATEMYSQL,$endDate);
	
		$billReport = array();
	
		// first get attempted # and $
		$result = TblclientinvoicesQuery::create()
			->_if($limitBy != '')
				->where('Tblclientinvoices.'.$limitBy.' = ?', $limitVal)
			->_endif()
  			->where('Tblclientinvoices.IsAttempt = ?', 1)
  			->where('Tblclientinvoices.ChargeDate > ?', $startDate)
  			->where('Tblclientinvoices.ChargeDate < ?', $endDate)
			->_if($chargeNum == 1)
				->where('Tblclientinvoices.ChargeNum = ?', $chargeNum)
			->_endif()
			->_if($chargeNum == 2)
				->where('Tblclientinvoices.ChargeNum = ?', $chargeNum)
			->_endif()
			->_if($chargeNum == 3)
				->where('Tblclientinvoices.ChargeNum > ?', 2)
			->_endif()   
			->where('Tblclientinvoices.TransactionID <> ?', 'Test')
			->withColumn('count(Tblclientinvoices.ClientInvoiceID)', 'CountInvoice')
			->select(array('CountInvoice'))
			->find();
			
		$billReport['Attempt']['Number'] = 0;
		foreach ($result as $myResult) {
			$billReport['Attempt']['Number'] = $myResult;
		}
		
		$result = TblclientinvoicesQuery::create()
			->_if($limitBy != '')
				->where('Tblclientinvoices.'.$limitBy.' = ?', $limitVal)
			->_endif()
  			->where('Tblclientinvoices.IsAttempt = ?', 1)
  			->where('Tblclientinvoices.ChargeDate > ?', $startDate)
  			->where('Tblclientinvoices.ChargeDate < ?', $endDate)
			->_if($chargeNum == 1)
				->where('Tblclientinvoices.ChargeNum = ?', $chargeNum)
			->_endif()
			->_if($chargeNum == 2)
				->where('Tblclientinvoices.ChargeNum = ?', $chargeNum)
			->_endif()
			->_if($chargeNum == 3)
				->where('Tblclientinvoices.ChargeNum > ?', 2)
			->_endif()   
			->where('Tblclientinvoices.TransactionID <> ?', 'Test')
			->withColumn('sum(Tblclientinvoices.InvoiceAmount)', 'SumInvoice')
			->select(array('SumInvoice'))
			->find();
			
		$billReport['Attempt']['Amount'] = 0;
		foreach ($result as $myResult) {
			$billReport['Attempt']['Amount'] = $myResult;
		}
		
		// get approved #, $ and %
		$result = TblclientinvoicesQuery::create()
			->_if($limitBy != '')
				->where('Tblclientinvoices.'.$limitBy.' = ?', $limitVal)
			->_endif()
  			->where('Tblclientinvoices.IsApproved = ?', 1)
  			->where('Tblclientinvoices.ChargeDate > ?', $startDate)
  			->where('Tblclientinvoices.ChargeDate < ?', $endDate)
			->_if($chargeNum == 1)
				->where('Tblclientinvoices.ChargeNum = ?', $chargeNum)
			->_endif()
			->_if($chargeNum == 2)
				->where('Tblclientinvoices.ChargeNum = ?', $chargeNum)
			->_endif()
			->_if($chargeNum == 3)
				->where('Tblclientinvoices.ChargeNum > ?', 2)
			->_endif()   
			->where('Tblclientinvoices.TransactionID <> ?', 'Test')
			->withColumn('count(Tblclientinvoices.ClientInvoiceID)', 'CountInvoice')
			->select(array('CountInvoice'))
			->find();
			
		$billReport['Approved']['Number'] = 0;
		foreach ($result as $myResult) {
			$billReport['Approved']['Number'] = $myResult;
		}
		
		$result = TblclientinvoicesQuery::create()
			->_if($limitBy != '')
				->where('Tblclientinvoices.'.$limitBy.' = ?', $limitVal)
			->_endif()
  			->where('Tblclientinvoices.IsApproved = ?', 1)
  			->where('Tblclientinvoices.ChargeDate > ?', $startDate)
  			->where('Tblclientinvoices.ChargeDate < ?', $endDate)
			->_if($chargeNum == 1)
				->where('Tblclientinvoices.ChargeNum = ?', $chargeNum)
			->_endif()
			->_if($chargeNum == 2)
				->where('Tblclientinvoices.ChargeNum = ?', $chargeNum)
			->_endif()
			->_if($chargeNum == 3)
				->where('Tblclientinvoices.ChargeNum > ?', 2)
			->_endif()   
			->where('Tblclientinvoices.TransactionID <> ?', 'Test')
			->withColumn('sum(Tblclientinvoices.InvoiceAmount)', 'SumInvoice')
			->select(array('SumInvoice'))
			->find();
		
		$billReport['Approved']['Amount'] = 0;
		foreach ($result as $myResult) {
			$billReport['Approved']['Amount'] = $myResult;
		}
		
		$billReport['Approved']['Percent'] = round(($billReport['Approved']['Number'] / $billReport['Attempt']['Number']) * 100,2);
		
		// get declined #, $ and %
		$billReport['Declined']['Number'] = $billReport['Attempt']['Number'] - $billReport['Approved']['Number'];
		$billReport['Declined']['Amount'] = $billReport['Attempt']['Amount'] - $billReport['Approved']['Amount'];
		$billReport['Declined']['Percent'] = 100 - $billReport['Approved']['Percent'];
		
		// get refund #, $
		$result = TblclientinvoicesQuery::create()
			->_if($limitBy != '')
				->where('Tblclientinvoices.'.$limitBy.' = ?', $limitVal)
			->_endif()
  			->where('Tblclientinvoices.IsRefund = ?', 1)
  			->where('Tblclientinvoices.ChargeDate > ?', $startDate)
  			->where('Tblclientinvoices.ChargeDate < ?', $endDate)
			->_if($chargeNum == 1)
				->where('Tblclientinvoices.ChargeNum = ?', $chargeNum)
			->_endif()
			->_if($chargeNum == 2)
				->where('Tblclientinvoices.ChargeNum = ?', $chargeNum)
			->_endif()
			->_if($chargeNum == 3)
				->where('Tblclientinvoices.ChargeNum > ?', 2)
			->_endif()   
			->where('Tblclientinvoices.TransactionID <> ?', 'Test')
			->withColumn('count(Tblclientinvoices.ClientInvoiceID)', 'CountInvoice')
			->select(array('CountInvoice'))
			->find();
			
		$billReport['Refund']['Number'] = 0;
		foreach ($result as $myResult) {
			$billReport['Refund']['Number'] = $myResult;
		}
		
		$result = TblclientinvoicesQuery::create()
			->_if($limitBy != '')
				->where('Tblclientinvoices.'.$limitBy.' = ?', $limitVal)
			->_endif()
  			->where('Tblclientinvoices.IsRefund = ?', 1)
  			->where('Tblclientinvoices.ChargeDate > ?', $startDate)
  			->where('Tblclientinvoices.ChargeDate < ?', $endDate)
			->_if($chargeNum == 1)
				->where('Tblclientinvoices.ChargeNum = ?', $chargeNum)
			->_endif()
			->_if($chargeNum == 2)
				->where('Tblclientinvoices.ChargeNum = ?', $chargeNum)
			->_endif()
			->_if($chargeNum == 3)
				->where('Tblclientinvoices.ChargeNum > ?', 2)
			->_endif()   
			->where('Tblclientinvoices.TransactionID <> ?', 'Test')
			->withColumn('sum(Tblclientinvoices.RefundAmount)', 'SumInvoice')
			->select(array('SumInvoice'))
			->find();
			
		$billReport['Refund']['Amount'] = 0;
		foreach ($result as $myResult) {
			$billReport['Refund']['Amount'] = $myResult;
		}
		
		// get chargeback #, $
		$result = TblclientinvoicesQuery::create()
			->_if($limitBy != '')
				->where('Tblclientinvoices.'.$limitBy.' = ?', $limitVal)
			->_endif()
  			->where('Tblclientinvoices.IsChargeback = ?', 1)
  			->where('Tblclientinvoices.ChargeDate > ?', $startDate)
  			->where('Tblclientinvoices.ChargeDate < ?', $endDate)
			->_if($chargeNum == 1)
				->where('Tblclientinvoices.ChargeNum = ?', $chargeNum)
			->_endif()
			->_if($chargeNum == 2)
				->where('Tblclientinvoices.ChargeNum = ?', $chargeNum)
			->_endif()
			->_if($chargeNum == 3)
				->where('Tblclientinvoices.ChargeNum > ?', 2)
			->_endif()   
			->where('Tblclientinvoices.TransactionID <> ?', 'Test')
			->withColumn('count(Tblclientinvoices.ClientInvoiceID)', 'CountInvoice')
			->select(array('CountInvoice'))
			->find();
			
		$billReport['Chargeback']['Number'] = 0;
		foreach ($result as $myResult) {
			$billReport['Chargeback']['Number'] = $myResult;
		}
		
		$result = TblclientinvoicesQuery::create()
			->_if($limitBy != '')
				->where('Tblclientinvoices.'.$limitBy.' = ?', $limitVal)
			->_endif()
  			->where('Tblclientinvoices.IsChargeback = ?', 1)
  			->where('Tblclientinvoices.ChargeDate > ?', $startDate)
  			->where('Tblclientinvoices.ChargeDate < ?', $endDate)
			->_if($chargeNum == 1)
				->where('Tblclientinvoices.ChargeNum = ?', $chargeNum)
			->_endif()
			->_if($chargeNum == 2)
				->where('Tblclientinvoices.ChargeNum = ?', $chargeNum)
			->_endif()
			->_if($chargeNum == 3)
				->where('Tblclientinvoices.ChargeNum > ?', 2)
			->_endif()   
			->where('Tblclientinvoices.TransactionID <> ?', 'Test')
			->withColumn('sum(Tblclientinvoices.RefundAmount)', 'SumInvoice')
			->select(array('SumInvoice'))
			->find();
			
		$billReport['Chargeback']['Amount'] = 0;
		foreach ($result as $myResult) {
			$billReport['Chargeback']['Amount'] = $myResult;
		}
		
		return $billReport;
	}
	
	/* retention report */
	public function getRetentionReportData($publisherList,$productID,$startDate,$endDate) {
		// prepare dates for query
		$endDate = strtotime($endDate);
		$endDate = $endDate + 86400;
		$endDate = date("m/d/Y",$endDate);
		
		$startDate = $this->myDate->formatFromString(FMT_DATEMYSQL,$startDate);
		$endDate = $this->myDate->formatFromString(FMT_DATEMYSQL,$endDate);
		
		$retentionReport = array();
		
		foreach ($publisherList as $myPub) {
			// create array record for publisher
			$retentionReport[$myPub['PublisherID']]['PubName'] = $myPub['PubName'];
			
			// get # of attempts for each charge number
			for ($x = 1;$x < 7;$x++) {
				// get # of attempts
				$result = TblclientinvoicesQuery::create()
					->condition('cond0', 'Tblclientinvoices.ProductID = ?', $productID)
					->condition('cond1', 'Tblclientinvoices.PublisherID = ?', $myPub['PublisherID'])
  					->condition('cond2', 'Tblclientinvoices.IsAttempt = ?', 1)
  					->condition('cond3', 'Tblclientinvoices.ChargeDate > ?', $startDate)
  					->condition('cond4', 'Tblclientinvoices.ChargeDate < ?', $endDate)
					->condition('cond5', 'Tblclientinvoices.ChargeNum = ?', 1)
					->where(array('cond0', 'cond1', 'cond2', 'cond3', 'cond4', 'cond5'), 'and')
					->withColumn('count(Tblclientinvoices.ClientInvoiceID)', 'CountInvoice')
					->select(array('CountInvoice'))
					->find();
				if ($result) {
					$retentionReport[$myPub['PublisherID']][$x]['Attempt']['Number'] = $result[0];
				} else {
					$retentionReport[$myPub['PublisherID']][$x]['Attempt']['Number'] = 0;
				}
				
				// get # of approvals
				$result = TblclientinvoicesQuery::create()
					->condition('cond0', 'Tblclientinvoices.ProductID = ?', $productID)
					->condition('cond1', 'Tblclientinvoices.PublisherID = ?', $myPub['PublisherID'])
  					->condition('cond2', 'Tblclientinvoices.IsApproved = ?', 1)
  					->condition('cond3', 'Tblclientinvoices.ChargeDate > ?', $startDate)
  					->condition('cond4', 'Tblclientinvoices.ChargeDate < ?', $endDate)
					->condition('cond5', 'Tblclientinvoices.ChargeNum = ?', 1)
					->where(array('cond0', 'cond1', 'cond2', 'cond3', 'cond4', 'cond5'), 'and')
					->withColumn('count(Tblclientinvoices.ClientInvoiceID)', 'CountInvoice')
					->select(array('CountInvoice'))
					->find();
				if ($result) {
					$retentionReport[$myPub['PublisherID']][$x]['Approved']['Number'] = $result[0];
				} else {
					$retentionReport[$myPub['PublisherID']][$x]['Approved']['Number'] = 0;
				}
				
				// get % of approvals
				$retentionReport[$myPub['PublisherID']][$x]['Approved']['Percent'] = ($retentionReport[$myPub['PublisherID']][$x]['Approved']['Number'] / $retentionReport[$myPub['PublisherID']][$x]['Attempt']['Number']) * 100;
			}
			
			
		}
		
		return $retentionReport;
	}
	
	/* get merchant invoice amount */
	public function getMerchantInvoiceApprovedAmount($merchantID,$startDate,$endDate) {
		// prepare dates for query
		$endDate = strtotime($endDate);
		$endDate = $endDate + 86400;
		$endDate = date("m/d/Y",$endDate);
		
		$startDate = $this->myDate->formatFromString(FMT_DATEMYSQL,$startDate);
		$endDate = $this->myDate->formatFromString(FMT_DATEMYSQL,$endDate);
		
		$result = TblclientinvoicesQuery::create()
			->condition('cond1', 'Tblclientinvoices.MerchantID = ?', $merchantID)       
  			->condition('cond2', 'Tblclientinvoices.ChargeDate > ?', $startDate)
  			->condition('cond3', 'Tblclientinvoices.ChargeDate < ?', $endDate)  
  			->condition('cond4', 'Tblclientinvoices.IsApproved = ?', 1) 
			->where(array('cond1', 'cond2', 'cond3', 'cond4'), 'and')
			->withColumn('sum(Tblclientinvoices.InvoiceAmount)', 'SumAmount')
			->select(array('SumAmount'))
			->find();

		if ($result) {
			return $result[0];
		} else {
			return 0;
		}		
		
	}
	
	/* get number of merchant invoices */
	public function getMerchantInvoiceApprovedCount($merchantID,$startDate,$endDate) {
		// prepare dates for query
		$endDate = strtotime($endDate);
		$endDate = $endDate + 86400;
		$endDate = date("m/d/Y",$endDate);
		
		$startDate = $this->myDate->formatFromString(FMT_DATEMYSQL,$startDate);
		$endDate = $this->myDate->formatFromString(FMT_DATEMYSQL,$endDate);
	
		$result = TblclientinvoicesQuery::create()
			->condition('cond1', 'Tblclientinvoices.MerchantID = ?', $merchantID)       
  			->condition('cond2', 'Tblclientinvoices.ChargeDate > ?', $startDate)
  			->condition('cond3', 'Tblclientinvoices.ChargeDate < ?', $endDate)   
  			->condition('cond4', 'Tblclientinvoices.IsApproved = ?', 1)
			->where(array('cond1', 'cond2', 'cond3', 'cond4'), 'and')
			->withColumn('count(Tblclientinvoices.ClientInvoiceID)', 'CountInvoice')
			->select(array('CountInvoice'))
			->find();
			
		if ($result) {
			return $result[0];
		} else {
			return 0;
		}	
	}
	
	/* get merchant invoice amount for chargebacks */
	public function getMerchantInvoiceChargeBackAmount($merchantID,$startDate,$endDate) {
		// prepare dates for query
		$endDate = strtotime($endDate);
		$endDate = $endDate + 86400;
		$endDate = date("m/d/Y",$endDate);
		
		$startDate = $this->myDate->formatFromString(FMT_DATEMYSQL,$startDate);
		$endDate = $this->myDate->formatFromString(FMT_DATEMYSQL,$endDate);
		
		$result = TblclientinvoicesQuery::create()
			->condition('cond1', 'Tblclientinvoices.MerchantID = ?', $merchantID)   
			->condition('cond2', 'Tblclientinvoices.IsChargeBack = ?', 1)    
  			->condition('cond3', 'Tblclientinvoices.ChargeDate > ?', $startDate)
  			->condition('cond4', 'Tblclientinvoices.ChargeDate < ?', $endDate)   
			->where(array('cond1', 'cond2', 'cond3', 'cond4'), 'and')
			->withColumn('sum(Tblclientinvoices.InvoiceAmount)', 'SumAmount')
			->select(array('SumAmount'))
			->find();

		if ($result) {
			return $result[0];
		} else {
			return 0;
		}		
		
	}
	
	/* get number of merchant chargebacks */
	public function getMerchantInvoiceChargeBackCount($merchantID,$startDate,$endDate) {
		// prepare dates for query
		$endDate = strtotime($endDate);
		$endDate = $endDate + 86400;
		$endDate = date("m/d/Y",$endDate);
		
		$startDate = $this->myDate->formatFromString(FMT_DATEMYSQL,$startDate);
		$endDate = $this->myDate->formatFromString(FMT_DATEMYSQL,$endDate);
	
		$result = TblclientinvoicesQuery::create()
			->condition('cond1', 'Tblclientinvoices.MerchantID = ?', $merchantID)       
  			->condition('cond2', 'Tblclientinvoices.IsChargeBack = ?', 1)
  			->condition('cond3', 'Tblclientinvoices.ChargeDate > ?', $startDate)
  			->condition('cond4', 'Tblclientinvoices.ChargeDate < ?', $endDate)   
			->where(array('cond1', 'cond2', 'cond3', 'cond4'), 'and')
			->withColumn('count(Tblclientinvoices.ClientInvoiceID)', 'CountInvoice')
			->select(array('CountInvoice'))
			->find();
			
		if ($result) {
			return $result[0];
		} else {
			return 0;
		}	
	}
	
	/* get merchant invoice amount for refunds */
	public function getMerchantInvoiceRefundAmount($merchantID,$startDate,$endDate) {
		// prepare dates for query
		$endDate = strtotime($endDate);
		$endDate = $endDate + 86400;
		$endDate = date("m/d/Y",$endDate);
		
		$startDate = $this->myDate->formatFromString(FMT_DATEMYSQL,$startDate);
		$endDate = $this->myDate->formatFromString(FMT_DATEMYSQL,$endDate);
		
		$result = TblclientinvoicesQuery::create()
			->condition('cond1', 'Tblclientinvoices.MerchantID = ?', $merchantID)    
			->condition('cond2', 'Tblclientinvoices.IsRefund = ?', 1)   
  			->condition('cond3', 'Tblclientinvoices.ChargeDate > ?', $startDate)
  			->condition('cond4', 'Tblclientinvoices.ChargeDate < ?', $endDate)   
			->where(array('cond1', 'cond2', 'cond3', 'cond4'), 'and')
			->withColumn('sum(Tblclientinvoices.InvoiceAmount)', 'SumAmount')
			->select(array('SumAmount'))
			->find();

		if ($result) {
			return $result[0];
		} else {
			return 0;
		}		
		
	}
	
	/* get number of merchant chargebacks */
	public function getMerchantInvoiceRefundCount($merchantID,$startDate,$endDate) {
		// prepare dates for query
		$endDate = strtotime($endDate);
		$endDate = $endDate + 86400;
		$endDate = date("m/d/Y",$endDate);
		
		$startDate = $this->myDate->formatFromString(FMT_DATEMYSQL,$startDate);
		$endDate = $this->myDate->formatFromString(FMT_DATEMYSQL,$endDate);
	
		$result = TblclientinvoicesQuery::create()
			->condition('cond1', 'Tblclientinvoices.MerchantID = ?', $merchantID)       
  			->condition('cond2', 'Tblclientinvoices.IsRefund = ?', 1)
  			->condition('cond3', 'Tblclientinvoices.ChargeDate > ?', $startDate)
  			->condition('cond4', 'Tblclientinvoices.ChargeDate < ?', $endDate)   
			->where(array('cond1', 'cond2', 'cond3', 'cond4'), 'and')
			->withColumn('count(Tblclientinvoices.ClientInvoiceID)', 'CountInvoice')
			->select(array('CountInvoice'))
			->find();
			
		if ($result) {
			return $result[0];
		} else {
			return 0;
		}	
	}

	/********************************************************
	*************** End Invoice Methods *********************
	*********************************************************/
	
}
?>