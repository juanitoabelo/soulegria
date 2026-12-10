<?php

class ClickTrackingReport extends ClickTrackingData
{	
	
	/*********************************************************
	**************Start Click Tracking Methods****************
	**********************************************************/
	
	/* Get Click Data */
	public function getClickCountByProductPublisher($publisherID,$productID,$startDate,$endDate) {
		// date processing first
		$endDate = strtotime($endDate);
		$endDate = $endDate + 86400;
		$endDate = date("m/d/Y",$endDate);
		
		$startDate = $this->myDate->formatFromString(FMT_DATEMYSQL_START,$startDate);
		$endDate = $this->myDate->formatFromString(FMT_DATEMYSQL_START,$endDate);
	
		// run the query
		$clickTrackingList = TblclicktrackingQuery::create()
			->condition('cond0', 'Tblclicktracking.ProductID = ?', $productID)
			->condition('cond1', 'Tblclicktracking.PublisherID = ?', $publisherID)     
			->condition('cond2', 'Tblclicktracking.ClickDate >= ?', $startDate)     
  			->condition('cond3', 'Tblclicktracking.ClickDate <= ?', $endDate)
  			->where(array('cond0', 'cond1', 'cond2', 'cond3'), 'and')  
			->setFormatter('PropelArrayFormatter')
			->find();
		
		return count($clickTrackingList);
	}
	
	/* Get Click Data */
	public function getClickCountByProduct($productID,$startDate,$endDate) {
		// date processing first
		$endDate = strtotime($endDate);
		$endDate = $endDate + 86400;
		$endDate = date("m/d/Y",$endDate);
		
		$startDate = $this->myDate->formatFromString(FMT_DATEMYSQL_START,$startDate);
		$endDate = $this->myDate->formatFromString(FMT_DATEMYSQL_START,$endDate);
	
		// run the query
		$clickTrackingList = TblclicktrackingQuery::create()
			->condition('cond0', 'Tblclicktracking.ProductID = ?', $productID)    
			->condition('cond1', 'Tblclicktracking.ClickDate >= ?', $startDate)     
  			->condition('cond2', 'Tblclicktracking.ClickDate <= ?', $endDate)
  			->where(array('cond0', 'cond1', 'cond2'), 'and')  
			->setFormatter('PropelArrayFormatter')
			->find();
		
		return count($clickTrackingList);
	}
	
	/* Get Click Data */
	public function getClickCountByCampaignPublisher($publisherID,$campaignID,$startDate,$endDate) {
		// date processing first
		$endDate = strtotime($endDate);
		$endDate = $endDate + 86400;
		$endDate = date("m/d/Y",$endDate);
		
		$startDate = $this->myDate->formatFromString(FMT_DATEMYSQL_START,$startDate);
		$endDate = $this->myDate->formatFromString(FMT_DATEMYSQL_START,$endDate);
	
		// run the query
		$clickTrackingList = TblclicktrackingQuery::create()
			->condition('cond0', 'Tblclicktracking.CampaignID = ?', $campaignID)
			->condition('cond1', 'Tblclicktracking.PublisherID = ?', $publisherID)     
			->condition('cond2', 'Tblclicktracking.ClickDate >= ?', $startDate)     
  			->condition('cond3', 'Tblclicktracking.ClickDate <= ?', $endDate)
  			->where(array('cond0', 'cond1', 'cond2', 'cond3'), 'and')  
			->setFormatter('PropelArrayFormatter')
			->find();
		
		return count($clickTrackingList);
	}
	
	/* Get Click Data */
	public function getClickCountByCampaign($campaignID,$startDate,$endDate) {
		// date processing first
		$endDate = strtotime($endDate);
		$endDate = $endDate + 86400;
		$endDate = date("m/d/Y",$endDate);
		
		$startDate = $this->myDate->formatFromString(FMT_DATEMYSQL_START,$startDate);
		$endDate = $this->myDate->formatFromString(FMT_DATEMYSQL,$endDate);
	
		// run the query
		$clickTrackingList = TblclicktrackingQuery::create()
			->condition('cond0', 'Tblclicktracking.CampaignID = ?', $campaignID)   
			->condition('cond1', 'Tblclicktracking.ClickDate >= ?', $startDate)     
  			->condition('cond2', 'Tblclicktracking.ClickDate <= ?', $endDate)
  			->where(array('cond0', 'cond1', 'cond2'), 'and')  
			->setFormatter('PropelArrayFormatter')
			->find();
		
		return count($clickTrackingList);
	}
	
	/* Get Click Data */
	public function getClicksByProductPublisherForSubID($publisherID,$productID,$startDate,$endDate) {
		// date processing first
		$endDate = strtotime($endDate);
		$endDate = $endDate + 86400;
		$endDate = date("m/d/Y",$endDate);
		
		$startDate = $this->myDate->formatFromString(FMT_DATEMYSQL_START,$startDate);
		$endDate = $this->myDate->formatFromString(FMT_DATEMYSQL_START,$endDate);
	
		// run the query
		$clickTrackingList = TblclicktrackingQuery::create()
			->condition('cond0', 'Tblclicktracking.ProductID = ?', $productID)
			->condition('cond1', 'Tblclicktracking.PublisherID = ?', $publisherID)     
			->condition('cond2', 'Tblclicktracking.ClickDate >= ?', $startDate)     
  			->condition('cond3', 'Tblclicktracking.ClickDate <= ?', $endDate)
  			->where(array('cond0', 'cond1', 'cond2', 'cond3'), 'and')  
			->setFormatter('PropelArrayFormatter')
			->find();
			
		$returnList = array();
		
		foreach ($clickTrackingList as $myClick) {
			if (is_null($myClick['SubID'])) {
				$subID = '';
			} else {
				$subID = $myClick['SubID'];
			}
			if (isset($returnList['SubID: '.$subID])) {
				$returnList['SubID: '.$subID]++;
			} else {
				$returnList['SubID: '.$subID] = 1;
			}
		}
		
		return $returnList;
	}
	
	/* Get Click Data */
	public function getClicksByProductPublisherForSubID2($publisherID,$productID,$startDate,$endDate) {
		// date processing first
		$endDate = strtotime($endDate);
		$endDate = $endDate + 86400;
		$endDate = date("m/d/Y",$endDate);
		
		$startDate = $this->myDate->formatFromString(FMT_DATEMYSQL_START,$startDate);
		$endDate = $this->myDate->formatFromString(FMT_DATEMYSQL_START,$endDate);
	
		// run the query
		$clickTrackingList = TblclicktrackingQuery::create()
			->condition('cond0', 'Tblclicktracking.ProductID = ?', $productID)
			->condition('cond1', 'Tblclicktracking.PublisherID = ?', $publisherID)     
			->condition('cond2', 'Tblclicktracking.ClickDate >= ?', $startDate)     
  			->condition('cond3', 'Tblclicktracking.ClickDate <= ?', $endDate)
  			->where(array('cond0', 'cond1', 'cond2', 'cond3'), 'and')  
			->setFormatter('PropelArrayFormatter')
			->find();
			
		$returnList = array();
		
		foreach ($clickTrackingList as $myClick) {
			if (is_null($myClick['SubID'])) {
				$subID = '';
			} else {
				$subID = $myClick['SubID'];
			}
			if (is_null($myClick['SubID2'])) {
				$subID2 = '';
			} else {
				$subID2 = $myClick['SubID2'];
			}
			if (isset($returnList['SubID: '.$subID.' SubID2: '.$myClick['SubID2']])) {
				$returnList['SubID: '.$subID.' SubID2: '.$subID2]++;
			} else {
				$returnList['SubID: '.$subID.' SubID2: '.$subID2] = 1;
			}
		}
		
		return $returnList;
	}

	/********************************************************
	*************** End Click Tracking Methods **************
	*********************************************************/
	
}
?>