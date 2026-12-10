<?php	 	

class CampaignData extends YunkData
{	
	/*********************************************************
	**************Start Abstract Methods**********************
	**********************************************************/
	
	/* Get a piece of data from a campaign item */
	public function getInfo($fieldName,$rowID) {
		$row = TblcampaignsQuery::create()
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
	
	/* Get a piece of data from a campaign item */
	public function getInfoAll($rowID) {
		$row = TblcampaignsQuery::create()
			->setFormatter('PropelArrayFormatter')
			->findPK($rowID);
		return $row;
	}
	
	/* Set a piece of data for a campaign item */
	public function setInfo($fieldName,$fieldValue,$rowID) {
		TblcampaignsQuery::create()
		  ->filterByCampaignID($rowID)
		  ->update(array($fieldName => map_entities($fieldValue)));
		  
		return 1;	
	}
	
	/* set multiple values for a campaign item */
	public function setInfoArray($data,$rowID) {
		TblcampaignsQuery::create()
		  ->filterByCampaignID($rowID)
		  ->update(array_map('map_entities',$data));
		  
		return 1;
	}

	/********************************************************
	*************** End Abstract Methods ********************
	*********************************************************/
	
	/*********************************************************
	**************Start Campaign Methods**********************
	**********************************************************/
	
	/* Get Campaign List */
	public function getCampaignListByProduct($productID) {
		$campaignList = TblcampaignsQuery::create()
			->filterByProductID($productID)
			->setFormatter('PropelArrayFormatter')
			->find();
		
		return $campaignList;
	}
	
	/* Get Campaign List */
	public function getCampaignList() {
		
		if (isset($_SESSION['User']['Permissions']['backlinklms']) && $_SESSION['User']['Permissions']['backlinklms'] == 1) {
			$tempList = TblcampaignsQuery::create()
				->filterByCampaignName('%Backlink%')
				->orderByCampaignName()
				->setFormatter('PropelArrayFormatter')
				->find();
		} else {
			$tempList = TblcampaignsQuery::create()
				->orderByCampaignName()
				->setFormatter('PropelArrayFormatter')
				->find();
		}
			
		// do i have access to view all companies
		if (isset($_SESSION['User']['Permissions']['allcompanies']) && $_SESSION['User']['Permissions']['allcompanies'] == 1) {
			return $tempList;
		}
		
		$campaignList = array();
		foreach ($tempList as $myKey => $myVal) {
			if ($myVal['CompanyID'] == $_SESSION['User']['CompanyID']) {
				$campaignList[$myKey] = $myVal;
			}
		}
		
		return $campaignList;
	}
	
	/* Get Default Campaign for a product */
	public function getDefaultCampaignForProduct($productID) {
		$campaignList = TblcampaignsQuery::create()
			->filterByProductID($productID)
			->filterByIsDefault(1)
			->setFormatter('PropelArrayFormatter')
			->find();
			
		$landingPage = new LandingPageData();
			
		foreach ($campaignList as $myCampaign) {
			// get default landing page
			$myPage = $landingPage->getDefaultLandingPage($myCampaign['CampaignID']);
			if ($myPage) {
				$campaignDetails = array();
				$campaignDetails = $myCampaign;
				$campaignDetails['LandingPage'] = $myPage;
				
				return $campaignDetails;
			}
		}
		
		// didnt find anything return false
		return false;
	}
	
	/* Check on publisher campaigns for a product */
	public function checkPublisherCampaignsForProduct($productID,$publisherID) {
		$campaignList = TblcampaignsQuery::create()
			->filterByProductID($productID)
			->setFormatter('PropelArrayFormatter')
			->find();
			
		$publisherCampaign = new PublisherCampaignData();
			
		foreach ($campaignList as $myCampaign) {
			if ($publisherCampaign->checkPublisherCampaign($publisherID,$myCampaign['CampaignID'])) {
				return true;
			}
		}
		
		// didnt find anything return false
		return false;
	}
	
	/* add campaign */
	public function addCampaign($campaignName,$campaignType,$productID,$companyID) {
		// create campaign record
		$Tblcampaigns = new Tblcampaigns();
			$Tblcampaigns->setCampaignName(map_entities($campaignName));
			$Tblcampaigns->setCampaignType($campaignType);
			$Tblcampaigns->setCampaignStatus('Active');
			$Tblcampaigns->setProductID($productID);
			$Tblcampaigns->setCompanyID($companyID);
			$Tblcampaigns->save();	
			
		// fetch and return new fulfillmentid
		return $Tblcampaigns->getCampaignID();
	}

	/********************************************************
	*************** End Campaign Methods ********************
	*********************************************************/
	
}
?>