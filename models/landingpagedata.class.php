<?php

class LandingPageData extends YunkData
{	
	/*********************************************************
	**************Start Abstract Methods**********************
	**********************************************************/
	
	/* Get a piece of data from a landing page */
	public function getInfo($fieldName,$rowID) {
		$row = TbllandingpageQuery::create()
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
	
	/* Get a piece of data from a landing page */
	public function getInfoAll($rowID) {
		$row = TbllandingpageQuery::create()
			->setFormatter('PropelArrayFormatter')
			->findPK($rowID);
		return $row;
	}
	
	/* Set a piece of data for a landing page */
	public function setInfo($fieldName,$fieldValue,$rowID) {
		TbllandingpageQuery::create()
		  ->filterByLandingPageID($rowID)
		  ->update(array($fieldName => map_entities($fieldValue)));
		  
		return 1;	
	}
	
	/* set multiple values for a landing page */
	public function setInfoArray($data,$rowID) {
		TbllandingpageQuery::create()
		  ->filterByLandingPageID($rowID)
		  ->update(array_map('map_entities',$data));
		  
		return 1;
	}

	/********************************************************
	*************** End Abstract Methods ********************
	*********************************************************/
	
	/*********************************************************
	**************Start Landing Page Methods******************
	**********************************************************/
	
	/* Get Landing Page List for a Campaign */
	public function getLandingPageList($campaignID) {
		$landingPageList = TbllandingpageQuery::create()
			->filterByCampaignID($campaignID)
			->setFormatter('PropelArrayFormatter')
			->find();
		
		return $landingPageList;
	}
	
	/* get default landing page for a campaign */
	public function getDefaultLandingPage($campaignID) {
		$landingPageList = TbllandingpageQuery::create()
			->filterByCampaignID($campaignID)
			->filterByIsDefault(1)
			->setFormatter('PropelArrayFormatter')
			->find();
		
		// just return the first record found
		foreach ($landingPageList as $myPage) {
			return $myPage;
		}
		
		// return false if nothing found
		return false;
	}
	
	/* add landing page */
	public function addLandingPage($campaignID,$pageURL) {
		// create landing page record
		$Tbllandingpage = new Tbllandingpage();
			$Tbllandingpage->setCampaignID($campaignID);
			$Tbllandingpage->setPageURL(map_entities($pageURL));
			$Tbllandingpage->save();
		
		// fetch and return new landingpageid
		return $Tbllandingpage->getLandingPageID();
	}

	/********************************************************
	*************** End Landing Page Methods ****************
	*********************************************************/
	
}
?>