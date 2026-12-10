<?php

class ClientCampaignReport extends ClientCampaignData
{	
	
	/*********************************************************
	**************Start Client Campaign Methods***************
	**********************************************************/
	
	/* get cancel report */
	public function getCancelReport($publisherList,$productID,$startDate,$endDate) {
		// prepare dates for query
		$endDate = strtotime($endDate);
		$endDate = $endDate + 86400;
		$endDate = date("m/d/Y",$endDate);
		
		$startDate = $this->myDate->formatFromString(FMT_DATEMYSQL_START,$startDate);
		$endDate = $this->myDate->formatFromString(FMT_DATEMYSQL_START,$endDate);
	
		$cancelReport = array();
		$cancelReport['Active'] = 0;
		$cancelReport['Cancel'] = 0;
		$cancelReport['InActive'] = 0;
		
		foreach ($publisherList as $myPub) {
			// create array record for publisher
			$cancelReport[$myPub['PublisherID']]['PubName'] = $myPub['PubName'];
			
			// get number of sales
			$result = TblclientcampaignsQuery::create()
				->condition('cond0', 'Tblclientcampaigns.ProductID = ?', $productID)
				->condition('cond1', 'Tblclientcampaigns.PublisherID = ?', $myPub['PublisherID'])
				->condition('cond2', 'Tblclientcampaigns.CreatedDate > ?', $startDate)
				->condition('cond3', 'Tblclientcampaigns.CreatedDate < ?', $endDate)
				->where(array('cond0', 'cond1', 'cond2', 'cond3'), 'and')
				->withColumn('count(Tblclientcampaigns.ClientCampaignID)', 'CountCampaign')
				->select(array('CountCampaign'))
				->find();
			if ($result) {
				$cancelReport[$myPub['PublisherID']]['Sale'] = $result[0];
			} else {
				$cancelReport[$myPub['PublisherID']]['Sale'] = 0;
			}
			
			// get number of cancel
			$result = TblclientcampaignsQuery::create()
				->condition('cond0', 'Tblclientcampaigns.ProductID = ?', $productID)
				->condition('cond1', 'Tblclientcampaigns.PublisherID = ?', $myPub['PublisherID'])
				->condition('cond2', 'Tblclientcampaigns.CreatedDate > ?', $startDate)
				->condition('cond3', 'Tblclientcampaigns.CreatedDate < ?', $endDate)
				->condition('cond4', 'Tblclientcampaigns.Status = ?', 'Cancel')
				->where(array('cond0', 'cond1', 'cond2', 'cond3', 'cond4'), 'and')
				->withColumn('count(Tblclientcampaigns.ClientCampaignID)', 'CountCampaign')
				->select(array('CountCampaign'))
				->find();
			if ($result) {
				$cancelReport[$myPub['PublisherID']]['Cancel'] = $result[0];
			} else {
				$cancelReport[$myPub['PublisherID']]['Cancel'] = 0;
			}
			$cancelReport['Cancel'] += $cancelReport[$myPub['PublisherID']]['Cancel'];
			
			// get number of inactive
			$result = TblclientcampaignsQuery::create()
				->condition('cond0', 'Tblclientcampaigns.ProductID = ?', $productID)
				->condition('cond1', 'Tblclientcampaigns.PublisherID = ?', $myPub['PublisherID'])
				->condition('cond2', 'Tblclientcampaigns.CreatedDate > ?', $startDate)
				->condition('cond3', 'Tblclientcampaigns.CreatedDate < ?', $endDate)
				->condition('cond4', 'Tblclientcampaigns.Status = ?', 'InActive')
				->where(array('cond0', 'cond1', 'cond2', 'cond3', 'cond4'), 'and')
				->withColumn('count(Tblclientcampaigns.ClientCampaignID)', 'CountCampaign')
				->select(array('CountCampaign'))
				->find();
			if ($result) {
				$cancelReport[$myPub['PublisherID']]['InActive'] = $result[0];
			} else {
				$cancelReport[$myPub['PublisherID']]['InActive'] = 0;
			}
			$cancelReport['InActive'] += $cancelReport[$myPub['PublisherID']]['InActive'];
			
			// get number of active
			$cancelReport[$myPub['PublisherID']]['Active'] = $cancelReport[$myPub['PublisherID']]['Sale'] - $cancelReport[$myPub['PublisherID']]['Cancel'] - $cancelReport[$myPub['PublisherID']]['InActive'];
			$cancelReport['Active'] += $cancelReport[$myPub['PublisherID']]['Active'];
			
		}
		
		return $cancelReport;
	}
	
	/* get sale count by product */
	public function getSaleCountByProduct($productID,$startDate,$endDate) {
		// date processing first
		$endDate = strtotime($endDate);
		$endDate = $endDate + 86400;
		$endDate = date("m/d/Y",$endDate);
		
		$startDate = $this->myDate->formatFromString(FMT_DATEMYSQL_START,$startDate);
		$endDate = $this->myDate->formatFromString(FMT_DATEMYSQL_START,$endDate);
	
		// run the query			
		$result = TblclientcampaignsQuery::create()
				->condition('cond0', 'Tblclientcampaigns.ProductID = ?', $productID)
				->condition('cond1', 'Tblclientcampaigns.CreatedDate > ?', $startDate)
				->condition('cond2', 'Tblclientcampaigns.CreatedDate < ?', $endDate)
				->where(array('cond0', 'cond1', 'cond2'), 'and')
				->withColumn('count(Tblclientcampaigns.ClientCampaignID)', 'CountCampaign')
				->select(array('CountCampaign'))
				->find();
				
		foreach ($result as $myResult) {
			return $myResult;
		}
		return 0;

	}
	
	/* get sale count by product / publisher */
	public function getSaleCountByProductAndPublisher($productID,$publisherID,$startDate,$endDate) {
		// date processing first
		$endDate = strtotime($endDate);
		$endDate = $endDate + 86400;
		$endDate = date("m/d/Y",$endDate);
		
		$startDate = $this->myDate->formatFromString(FMT_DATEMYSQL_START,$startDate);
		$endDate = $this->myDate->formatFromString(FMT_DATEMYSQL_START,$endDate);
	
		// run the query
		$result = TblclientcampaignsQuery::create()
			->condition('cond0', 'Tblclientcampaigns.ProductID = ?', $productID)
			->condition('cond1', 'Tblclientcampaigns.PublisherID = ?', $publisherID)
			->condition('cond2', 'Tblclientcampaigns.CreatedDate > ?', $startDate)
			->condition('cond3', 'Tblclientcampaigns.CreatedDate < ?', $endDate)
			->where(array('cond0', 'cond1', 'cond2', 'cond3'), 'and')
			->withColumn('count(Tblclientcampaigns.ClientCampaignID)', 'CountCampaign')
			->select(array('CountCampaign'))
			->find();
		
		if (isset($result[0])) {
			return $result[0];
		} else {
			return 0;
		}
	}
	
	/* get sale count by product / publisher */
	public function getSaleCountByProductAndPublisherForSubID($productID,$publisherID,$startDate,$endDate) {
		// date processing first
		$endDate = strtotime($endDate);
		$endDate = $endDate + 86400;
		$endDate = date("m/d/Y",$endDate);
		
		$startDate = $this->myDate->formatFromString(FMT_DATEMYSQL_START,$startDate);
		$endDate = $this->myDate->formatFromString(FMT_DATEMYSQL_START,$endDate);
	
		// run the query
		$result = TblclientcampaignsQuery::create()
			->condition('cond0', 'Tblclientcampaigns.ProductID = ?', $productID)
			->condition('cond1', 'Tblclientcampaigns.PublisherID = ?', $publisherID)
			->condition('cond2', 'Tblclientcampaigns.CreatedDate > ?', $startDate)
			->condition('cond3', 'Tblclientcampaigns.CreatedDate < ?', $endDate)
			->where(array('cond0', 'cond1', 'cond2', 'cond3'), 'and')
			->setFormatter('PropelArrayFormatter')
			->find();
		
		$returnList = array();
		
		foreach ($result as $mySale) {
			if (is_null($mySale['SubID'])) {
				$subID = '';
			} else {
				$subID = $mySale['SubID'];
			}
			if (isset($returnList['SubID: '.$subID])) {
				$returnList['SubID: '.$subID]++;
			} else {
				$returnList['SubID: '.$subID] = 1;
			}
		}
		
		return $returnList;
	}
	
	/* get sale count by product / publisher */
	public function getSaleCountByProductAndPublisherForSubID2($productID,$publisherID,$startDate,$endDate) {
		// date processing first
		$endDate = strtotime($endDate);
		$endDate = $endDate + 86400;
		$endDate = date("m/d/Y",$endDate);
		
		$startDate = $this->myDate->formatFromString(FMT_DATEMYSQL_START,$startDate);
		$endDate = $this->myDate->formatFromString(FMT_DATEMYSQL_START,$endDate);
	
		// run the query
		$result = TblclientcampaignsQuery::create()
			->condition('cond0', 'Tblclientcampaigns.ProductID = ?', $productID)
			->condition('cond1', 'Tblclientcampaigns.PublisherID = ?', $publisherID)
			->condition('cond2', 'Tblclientcampaigns.CreatedDate > ?', $startDate)
			->condition('cond3', 'Tblclientcampaigns.CreatedDate < ?', $endDate)
			->where(array('cond0', 'cond1', 'cond2', 'cond3'), 'and')
			->setFormatter('PropelArrayFormatter')
			->find();
		
		$returnList = array();
		
		foreach ($result as $mySale) {
			if (is_null($mySale['SubID'])) {
				$subID = '';
			} else {
				$subID = $mySale['SubID'];
			}
			if (is_null($mySale['SubID2'])) {
				$subID2 = '';
			} else {
				$subID2 = $mySale['SubID2'];
			}
			if (isset($returnList['SubID: '.$subID.' SubID2: '.$subID2])) {
				$returnList['SubID: '.$subID.' SubID2: '.$subID2]++;
			} else {
				$returnList['SubID: '.$subID.' SubID2: '.$subID2] = 1;
			}
		}
		
		return $returnList;
	}
	
	/* get sale count by campaign / publisher */
	public function getSaleCountByCampaignAndPublisher($campaignID,$publisherID,$startDate,$endDate) {
		// date processing first
		$endDate = strtotime($endDate);
		$endDate = $endDate + 86400;
		$endDate = date("m/d/Y",$endDate);
		
		$startDate = $this->myDate->formatFromString(FMT_DATEMYSQL_START,$startDate);
		$endDate = $this->myDate->formatFromString(FMT_DATEMYSQL_START,$endDate);
	
		// run the query
		$result = TblclientcampaignsQuery::create()
			->condition('cond0', 'Tblclientcampaigns.CampaignID = ?', $campaignID)
			->condition('cond1', 'Tblclientcampaigns.PublisherID = ?', $publisherID)
			->condition('cond2', 'Tblclientcampaigns.CreatedDate > ?', $startDate)
			->condition('cond3', 'Tblclientcampaigns.CreatedDate < ?', $endDate)
			->where(array('cond0', 'cond1', 'cond2', 'cond3'), 'and')
			->withColumn('count(Tblclientcampaigns.ClientCampaignID)', 'CountCampaign')
			->select(array('CountCampaign'))
			->find();
		
		if (isset($result[0])) {
			return $result[0];
		} else {
			return 0;
		}
	}
	
	/* get sale count by campaign */
	public function getSaleCountByCampaign($campaignID,$startDate,$endDate) {
		// date processing first
		$endDate = strtotime($endDate);
		$endDate = $endDate + 86400;
		$endDate = date("m/d/Y",$endDate);
		
		$startDate = $this->myDate->formatFromString(FMT_DATEMYSQL_START,$startDate);
		$endDate = $this->myDate->formatFromString(FMT_DATEMYSQL_START,$endDate);
	
		// run the query
		$result = TblclientcampaignsQuery::create()
				->condition('cond0', 'Tblclientcampaigns.CampaignID = ?', $campaignID)
				->condition('cond1', 'Tblclientcampaigns.CreatedDate > ?', $startDate)
				->condition('cond2', 'Tblclientcampaigns.CreatedDate < ?', $endDate)
				->where(array('cond0', 'cond1', 'cond2'), 'and')
				->withColumn('count(Tblclientcampaigns.ClientCampaignID)', 'CountCampaign')
				->select(array('CountCampaign'))
				->find();
				
		if ($result) {
			return $result[0];
		} else {
			return 0;
		}
	}

	/********************************************************
	*************** End Client Campaign Methods **************
	*********************************************************/
	
}
?>