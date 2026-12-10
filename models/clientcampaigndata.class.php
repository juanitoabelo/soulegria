<?php

class ClientCampaignData extends YunkData
{	
	/*********************************************************
	**************Start Abstract Methods**********************
	**********************************************************/
	
	/* Get a piece of data from a client campaign */
	public function getInfo($fieldName,$rowID) {
		$row = TblclientcampaignsQuery::create()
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
	
	/* Get a piece of data from a client campaign */
	public function getInfoAll($rowID) {
		$row = TblclientcampaignsQuery::create()
			->setFormatter('PropelArrayFormatter')
			->findPK($rowID);
		return $row;
	}
	
	/* Set a piece of data for a client campaign */
	public function setInfo($fieldName,$fieldValue,$rowID) {
		TblclientcampaignsQuery::create()
		  ->filterByClientCampaignID($rowID)
		  ->update(array($fieldName => map_entities($fieldValue)));
		  
		return 1;	
	}
	
	/* set multiple values for a client campaign */
	public function setInfoArray($data,$rowID) {
		TblclientcampaignsQuery::create()
		  ->filterByClientCampaignID($rowID)
		  ->update(array_map('map_entities',$data));
		  
		return 1;
	}

	/********************************************************
	*************** End Abstract Methods ********************
	*********************************************************/
	
	/*********************************************************
	**************Start Client Campaign Methods***************
	**********************************************************/
	
	/* Get Client Campaign List */
	public function getClientCampaignList($clientID) {
		$clientCampaignList = TblclientcampaignsQuery::create()
			->filterByClientID($clientID)
			->setFormatter('PropelArrayFormatter')
			->find();
			
		$campaign = new CampaignData();
		foreach ($clientCampaignList as $myKey => $myValue) {
			$clientCampaignList[$myKey]['Campaign'] = $campaign->getInfoAll($myValue['CampaignID']);
		}
		
		return $clientCampaignList;
	}
	
	/* get client campaign id */
	public function getClientCampaignID($clientID,$campaignID) {
		$result = TblclientcampaignsQuery::create()
			->filterByClientID($clientID)
			->filterByCampaignID($campaignID)
			->setFormatter('PropelArrayFormatter')
			->find();
			
		if ($result) {
			foreach ($result as $val) {
				return $val['ClientCampaignID'];
			}
		} else {
			return 0;
		}
	}
	
	/* check that a client is still subscribed to a campaign */
	public function checkClientCampaign($clientID,$campaignID) {
		$clientCampaignList = TblclientcampaignsQuery::create()
			->filterByClientID($clientID)
			->filterByCampaignID($campaignID)
			->filterByStatus('Active')
			->setFormatter('PropelArrayFormatter')
			->find();
			
		foreach ($clientCampaignList as $myCampaign) {
			return 1;
		}
		
		return 0;
	}
	
	/* Add Client Campaign */
	public function addClientCampaign($clientID,$campaignID,$isUpgrade) {
		$mysqlNow = $this->myDate->formatFromString(FMT_DATEMYSQL,"Now");
		
		$Tblclientcampaigns = new Tblclientcampaigns();
			$Tblclientcampaigns->setCampaignID($campaignID);
			$Tblclientcampaigns->setClientID($clientID);
			$Tblclientcampaigns->setCreatedDate($mysqlNow);
			$Tblclientcampaigns->setIsUpgrade($isUpgrade);
			$Tblclientcampaigns->save();
		
		return $Tblclientcampaigns->getClientCampaignID();
	}
	
	/* Remove Client Campaign */
	public function removeClientCampaign($clientCampaignID) {
		$myData = array();
		$myData['Status'] = 'InActive';
		$myData['StatusDate'] = $this->myDate->formatFromString(FMT_DATEMYSQL,"Now");
		
		$this->setInfoArray($myData,$clientCampaignID);
		
		return 1;
	}
	
	/* Cancel Client Campaign */
	public function cancelClientCampaign($clientCampaignID) {
		$myData = array();
		$myData['Status'] = 'Cancel';
		$myData['StatusDate'] = $this->myDate->formatFromString(FMT_DATEMYSQL,"Now");
		
		$this->setInfoArray($myData,$clientCampaignID);
		
		return 1;
	}
	
	/* get client id from ffid */
	public function getClientByFFID($ffID) {
		$row = 	TblclientcampaignsQuery::create()
			->filterByFulfillmentID($ffID)
			->setFormatter('PropelArrayFormatter')
			->findOne();
		
		if ($row) {
			return $row['ClientID'];
		} else {
			return 0;	
		}
	}
	
	/* inactivate existing campaigns for ffid and clientid */
	public function deactivateByFFandClient($ffID,$clientID) {
		// get todays date
		$mysqlNow = $this->myDate->formatFromString(FMT_DATEMYSQL,"Now");
		
		// update record
		TblclientcampaignsQuery::create()
		  ->filterByFulfillmentID($ffID)
		  ->filterByClientID($clientID)
		  ->update(array('Status' => 'InActive','StatusDate' => $mysqlNow));
		  
		return 1;
	}
	
	/* inactivate existing campaigns for ffid and clientid */
	public function cancelByFFandClient($ffID,$clientID) {
		// get todays date
		$mysqlNow = $this->myDate->formatFromString(FMT_DATEMYSQL,"Now");
		
		// update record
		TblclientcampaignsQuery::create()
		  ->filterByFulfillmentID($ffID)
		  ->filterByClientID($clientID)
		  ->update(array('Status' => 'Cancel','StatusDate' => $mysqlNow));
		  
		return 1;
	}

	/********************************************************
	*************** End Client Campaign Methods **************
	*********************************************************/
	
}
?>