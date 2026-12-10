<?php

class ClientReport extends ClientData
{	
	
	/*********************************************************
	**************Start Client Methods************************
	**********************************************************/
	
	/* get partial count by product */
	public function getPartialCountByProduct($productID,$startDate,$endDate) {
		// date processing first
		$endDate = strtotime($endDate);
		$endDate = $endDate + 86400;
		$endDate = date("m/d/Y",$endDate);
		
		$startDate = $this->myDate->formatFromString(FMT_DATEMYSQL_START,$startDate);
		$endDate = $this->myDate->formatFromString(FMT_DATEMYSQL_START,$endDate);
	
		// run the query
		$partialList = TblclientsQuery::create()
			->condition('cond0', 'Tblclients.ProductID = ?', $productID)    
			->condition('cond1', 'Tblclients.IsPartial = ?', 1)
			->condition('cond2', 'Tblclients.CreatedDate >= ?', $startDate)     
  			->condition('cond3', 'Tblclients.CreatedDate <= ?', $endDate)
  			->where(array('cond0', 'cond1', 'cond2', 'cond3'), 'and')  
			->setFormatter('PropelArrayFormatter')
			->find();
		
		return count($partialList);
	}
	
	/* get partial count by product / publisher */
	public function getPartialCountByProductAndPublisher($productID,$publisherID,$startDate,$endDate) {
		// date processing first
		$endDate = strtotime($endDate);
		$endDate = $endDate + 86400;
		$endDate = date("m/d/Y",$endDate);
		
		$startDate = $this->myDate->formatFromString(FMT_DATEMYSQL_START,$startDate);
		$endDate = $this->myDate->formatFromString(FMT_DATEMYSQL_START,$endDate);
	
		// run the query
		$partialList = TblclientsQuery::create()
			->condition('cond0', 'Tblclients.ProductID = ?', $productID)   
			->condition('cond1', 'Tblclients.PublisherID = ?', $publisherID)   
			->condition('cond2', 'Tblclients.IsPartial = ?', 1)
			->condition('cond3', 'Tblclients.CreatedDate >= ?', $startDate)     
  			->condition('cond4', 'Tblclients.CreatedDate <= ?', $endDate)
  			->where(array('cond0', 'cond1', 'cond2', 'cond3', 'cond4'), 'and')  
			->setFormatter('PropelArrayFormatter')
			->find();
		
		return count($partialList);
	}
	
	/* get partial count by product / publisher */
	public function getPartialByProductAndPublisherForSubID($productID,$publisherID,$startDate,$endDate) {
		// date processing first
		$endDate = strtotime($endDate);
		$endDate = $endDate + 86400;
		$endDate = date("m/d/Y",$endDate);
		
		$startDate = $this->myDate->formatFromString(FMT_DATEMYSQL_START,$startDate);
		$endDate = $this->myDate->formatFromString(FMT_DATEMYSQL_START,$endDate);
	
		// run the query
		$partialList = TblclientsQuery::create()
			->condition('cond0', 'Tblclients.ProductID = ?', $productID)   
			->condition('cond1', 'Tblclients.PublisherID = ?', $publisherID)   
			->condition('cond2', 'Tblclients.IsPartial = ?', 1)
			->condition('cond3', 'Tblclients.CreatedDate >= ?', $startDate)     
  			->condition('cond4', 'Tblclients.CreatedDate <= ?', $endDate)
  			->where(array('cond0', 'cond1', 'cond2', 'cond3', 'cond4'), 'and')  
			->setFormatter('PropelArrayFormatter')
			->find();
		
		$returnList = array();
		
		foreach ($partialList as $myPartial) {
			if (is_null($myPartial['SubID'])) {
				$subID = '';
			} else {
				$subID = $myPartial['SubID'];
			}
			if (isset($returnList['SubID: '.$subID])) {
				$returnList['SubID: '.$subID]++;
			} else {
				$returnList['SubID: '.$subID] = 1;
			}
		}
		
		return $returnList;
	}
	
	/* get partial count by product / publisher */
	public function getPartialByProductAndPublisherForSubID2($productID,$publisherID,$startDate,$endDate) {
		// date processing first
		$endDate = strtotime($endDate);
		$endDate = $endDate + 86400;
		$endDate = date("m/d/Y",$endDate);
		
		$startDate = $this->myDate->formatFromString(FMT_DATEMYSQL_START,$startDate);
		$endDate = $this->myDate->formatFromString(FMT_DATEMYSQL_START,$endDate);
	
		// run the query
		$partialList = TblclientsQuery::create()
			->condition('cond0', 'Tblclients.ProductID = ?', $productID)   
			->condition('cond1', 'Tblclients.PublisherID = ?', $publisherID)   
			->condition('cond2', 'Tblclients.IsPartial = ?', 1)
			->condition('cond3', 'Tblclients.CreatedDate >= ?', $startDate)     
  			->condition('cond4', 'Tblclients.CreatedDate <= ?', $endDate)
  			->where(array('cond0', 'cond1', 'cond2', 'cond3', 'cond4'), 'and')  
			->setFormatter('PropelArrayFormatter')
			->find();
		
		$returnList = array();
		
		foreach ($partialList as $myPartial) {
			if (is_null($myPartial['SubID'])) {
				$subID = '';
			} else {
				$subID = $myPartial['SubID'];
			}
			if (is_null($myPartial['SubID2'])) {
				$subID2 = '';
			} else {
				$subID2 = $myPartial['SubID2'];
			}
			if (isset($returnList['SubID: '.$subID.' SubID2: '.$subID2])) {
				$returnList['SubID: '.$subID.' SubID2: '.$subID2]++;
			} else {
				$returnList['SubID: '.$subID.' SubID2: '.$subID2] = 1;
			}
		}
		
		return $returnList;
	}
	
	/* get partial count by campaign */
	public function getPartialCountByCampaign($campaignID,$startDate,$endDate) {
		// date processing first
		$endDate = strtotime($endDate);
		$endDate = $endDate + 86400;
		$endDate = date("m/d/Y",$endDate);
		
		$startDate = $this->myDate->formatFromString(FMT_DATEMYSQL_START,$startDate);
		$endDate = $this->myDate->formatFromString(FMT_DATEMYSQL_START,$endDate);
	
		// run the query
		$partialList = TblclientsQuery::create()
			->condition('cond0', 'Tblclients.CampaignID = ?', $campaignID)    
			->condition('cond1', 'Tblclients.IsPartial = ?', 1)
			->condition('cond2', 'Tblclients.CreatedDate >= ?', $startDate)     
  			->condition('cond3', 'Tblclients.CreatedDate <= ?', $endDate)
  			->where(array('cond0', 'cond1', 'cond2', 'cond3'), 'and')  
			->setFormatter('PropelArrayFormatter')
			->find();
		
		return count($partialList);
	}
	
	/* get partial count by campaign / publisher */
	public function getPartialCountByCampaignAndPublisher($campaignID,$publisherID,$startDate,$endDate) {
		// date processing first
		$endDate = strtotime($endDate);
		$endDate = $endDate + 86400;
		$endDate = date("m/d/Y",$endDate);
		
		$startDate = $this->myDate->formatFromString(FMT_DATEMYSQL_START,$startDate);
		$endDate = $this->myDate->formatFromString(FMT_DATEMYSQL_START,$endDate);
	
		// run the query
		$partialList = TblclientsQuery::create()
			->condition('cond0', 'Tblclients.CampaignID = ?', $campaignID)   
			->condition('cond1', 'Tblclients.PublisherID = ?', $publisherID)   
			->condition('cond2', 'Tblclients.IsPartial = ?', 1)
			->condition('cond3', 'Tblclients.CreatedDate >= ?', $startDate)     
  			->condition('cond4', 'Tblclients.CreatedDate <= ?', $endDate)
  			->where(array('cond0', 'cond1', 'cond2', 'cond3', 'cond4'), 'and')  
			->setFormatter('PropelArrayFormatter')
			->find();
		
		return count($partialList);
	}
	
	/********************************************************
	*************** End Client Methods **********************
	*********************************************************/
	
}
?>