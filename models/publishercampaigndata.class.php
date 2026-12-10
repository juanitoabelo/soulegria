<?php

class PublisherCampaignData extends YunkData
{	
	/*********************************************************
	**************Start Abstract Methods**********************
	**********************************************************/
	
	/* Get a piece of data from a publisher campaign */
	public function getInfo($fieldName,$rowID) {
		$row = TblpublishercampaignsQuery::create()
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
	
	/* Get a piece of data from a publisher campaign */
	public function getInfoAll($rowID) {
		$row = TblpublishercampaignsQuery::create()
			->setFormatter('PropelArrayFormatter')
			->findPK($rowID);
		return $row;
	}
	
	/* Set a piece of data for a publisher campaign */
	public function setInfo($fieldName,$fieldValue,$rowID) {
		TblpublishercampaignsQuery::create()
		  ->filterByPublisherCampaignID($rowID)
		  ->update(array($fieldName => map_entities($fieldValue)));
		  
		return 1;	
	}
	
	/* set multiple values for a publisher campaign */
	public function setInfoArray($data,$rowID) {
		TblpublishercampaignsQuery::create()
		  ->filterByPublisherCampaignID($rowID)
		  ->update(array_map('map_entities',$data));
		  
		return 1;
	}

	/********************************************************
	*************** End Abstract Methods ********************
	*********************************************************/
	
	/*********************************************************
	**************Start Client Campaign Methods***************
	**********************************************************/
	
	/* Get Publisher Campaign List */
	public function getPublisherCampaignList($publisherID) {
		$publisherCampaignList = TblpublishercampaignsQuery::create()
			->filterByPublisherID($publisherID)
			->setFormatter('PropelArrayFormatter')
			->find();
			
		$campaign = new CampaignData();
		$landingPage = new LandingPageData();
		$product = new ProductData();
		foreach ($publisherCampaignList as $myKey => $myValue) {
			$publisherCampaignList[$myKey]['Campaign'] = $campaign->getInfoAll($myValue['CampaignID']);
			$publisherCampaignList[$myKey]['Product'] = $product->getInfoAll($publisherCampaignList[$myKey]['Campaign']['ProductID']);
			$publisherCampaignList[$myKey]['LandingPage'] = $landingPage->getInfoAll($myValue['LandingPageID']);
		}
		
		return $publisherCampaignList;
	}
	
	/* Check to see if a publisher currently is signed up for a campaign */
	public function checkPublisherCampaign($publisherID,$campaignID) {
		$publisherCampaignList = TblpublishercampaignsQuery::create()
			->filterByPublisherID($publisherID)
			->filterByCampaignID($campaignID)
			->filterByStatus('Active')
			->setFormatter('PropelArrayFormatter')
			->find();
			
		foreach ($publisherCampaignList as $myPub) {
			return true;
		}
			
		return false;
		
	}
	
	/* Add Publisher Campaign */
	public function addPublisherCampaign($publisherID,$campaignID,$landingPageID) {
		// first check to see if we can re-activate an inactive campaign
		$publisherCampaignList = TblpublishercampaignsQuery::create()
			->filterByPublisherID($publisherID)
			->filterByCampaignID($campaignID)
			->filterByLandingPageID($landingPageID)
			->filterByStatus('Inactive')
			->setFormatter('PropelArrayFormatter')
			->find();
		
		foreach ($publisherCampaignList as $myPub) {
			$this->setInfo('Status','Active',$myPub['PublisherCampaignID']);
			return $myPub['PublisherCampaignID'];
		}
	
		$mysqlNow = $this->myDate->formatFromString(FMT_DATEMYSQL,"Now");
		
		$Tblpublishercampaigns = new Tblpublishercampaigns();
			$Tblpublishercampaigns->setCampaignID($campaignID);
			$Tblpublishercampaigns->setPublisherID($publisherID);
			$Tblpublishercampaigns->setCreatedDate($mysqlNow);
			$Tblpublishercampaigns->setLandingPageID($landingPageID);
			$Tblpublishercampaigns->save();
		
		return $Tblpublishercampaigns->getPublisherCampaignID();
	}
	
	/* Remove Publisher Campaign */
	public function removePublisherCampaign($publisherCampaignID) {
		TblPublisherCampaignQuery::create()
		  ->filterByPublisherCampaignID($publisherCampaignID)
		  ->delete();
		
		return 1;
	}
	
	public function deActivatePublisherCampaign($publisherID,$campaignID,$landingPageID) {
		TblpublishercampaignsQuery::create()
			->filterByPublisherID($publisherID)
			->filterByCampaignID($campaignID)
			->filterByLandingPageID($landingPageID)
			->update(array('Status' => map_entities('Inactive')));
			
		return true;
	}
	
	/********************************************************
	*************** End Publisher Campaign Methods **********
	*********************************************************/
	
}
?>