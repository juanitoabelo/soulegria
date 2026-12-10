<?php	 	

class SearchListingData extends YunkData
{	
	/*********************************************************
	**************Start Abstract Methods**********************
	**********************************************************/
	
	/* Get a piece of data from a record */
	public function getInfo($fieldName,$rowID) {
		$row = TblsearchlistingQuery::create()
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
	
	/* Get a piece of data from a record */
	public function getInfoAll($rowID) {
		$row = TblsearchlistingQuery::create()
			->setFormatter('PropelArrayFormatter')
			->findPK($rowID);
		return $row;
	}
	
	/* Set a piece of data for a record */
	public function setInfo($fieldName,$fieldValue,$rowID) {
		TblsearchlistingQuery::create()
		  ->filterBySearchListingID($rowID)
		  ->update(array($fieldName => $fieldValue));
		  
		return 1;	
	}
	
	/* set multiple values for a record */
	public function setInfoArray($data,$rowID) {
		TblsearchlistingQuery::create()
		  ->filterBySearchListingID($rowID)
		  ->update($data);
		  
		return 1;
	}

	/********************************************************
	*************** End Abstract Methods ********************
	*********************************************************/
	
	/*********************************************************
	**************Start listing Methods***********************
	**********************************************************/
	
	public function getListingByDomainKey($dkey) {
		$row = TblsearchlistingQuery::create()
			->filterByDomainKey($dkey)
			->setFormatter('PropelArrayFormatter')
			->findOne();
		return $row;
	}
	
	public function checkListingByDomainKey($dkey) {
		$row = TblsearchlistingQuery::create()
			->filterByDomainKey($dkey)
			->setFormatter('PropelArrayFormatter')
			->find();
		foreach ($row as $item) {
			return true;
		}
		return false;
	}
	
	public function getListingIDForUserID($userID) {
		$row = TblsearchlistingQuery::create()
			->filterByUserID($userID)
			->setFormatter('PropelArrayFormatter')
			->find();
		foreach ($row as $item) {
			return $item['SearchListingID'];
		}
		return 0;
	}
	
	/* Add listing */
	public function addListing($listingTitle,$listingContent,$listingKeywords,$listingURL,$companyID,$landingPageID,$listingDesc,$parentList,$isLandingPage=0,$companyAddress='',$companyCity='',$companyState='',$companyZip='',$companyURL='') {
		
		//$listingDate = strtotime('now');
		
		$listingTitle = trim($listingTitle);
		
		$listingDate = $this->myDate->formatFromString(FMT_DATEMYSQL,'now');
		
		$regionCode = $companyState.' '.$companyCity;
		
		if ($isLandingPage) {
			$listingURL = THEFULLURL.'LandingPage/'.str_ireplace(' ','-',$listingTitle).'/';
		}
		
		$Tblsearchlisting = new Tblsearchlisting();
			$Tblsearchlisting->setListingTitle(map_entities($listingTitle));
			$Tblsearchlisting->setListingContent($listingContent);
			$Tblsearchlisting->setListingKeywords(map_entities($listingKeywords));
			$Tblsearchlisting->setListingDate($listingDate);
			$Tblsearchlisting->setListingURL(map_entities($listingURL));
			$Tblsearchlisting->setCompanyID($companyID);
			$Tblsearchlisting->setLandingPageID($landingPageID);
			$Tblsearchlisting->setListingDesc($listingDesc);
			$Tblsearchlisting->setIsLandingPage($isLandingPage);
			$Tblsearchlisting->setCompanyAddress(map_entities($companyAddress));
			$Tblsearchlisting->setCompanyCity(map_entities($companyCity));
			$Tblsearchlisting->setCompanyState(map_entities($companyState));
			$Tblsearchlisting->setCompanyZip(map_entities($companyZip));
			$Tblsearchlisting->setCompanyURL(map_entities($companyURL));
			$Tblsearchlisting->setRegionCode(map_entities($regionCode));
			$Tblsearchlisting->save();
			
		$listingID = $Tblsearchlisting->getSearchListingID();
		
		if ($isLandingPage) {
			$safeForURL = $listingTitle;
			$safeForURL = str_ireplace('&', '', $safeForURL);
			$safeForURL = str_ireplace('(', '', $safeForURL);
			$safeForURL = str_ireplace(')', '', $safeForURL);
			$safeForURL = str_ireplace('/', '', $safeForURL);
			$safeForURL = str_ireplace('\\', '', $safeForURL);
			$safeForURL = str_ireplace('|', '', $safeForURL);
			$safeForURL = str_ireplace('.', '', $safeForURL);
			$safeForURL = str_ireplace(',', '', $safeForURL);
			$safeForURL = str_ireplace(' ', '-', $safeForURL);
			$safeForURL = str_ireplace('--', '-', $safeForURL);
			
			$baseSafeForURL = $safeForURL;
			
			// check to make sure domain key doesnt exist
			$x = 1;
			while ($this->checkListingByDomainKey($safeForURL)) {
				$x++;
				$safeForURL = $baseSafeForURL.'-'.$x;
			}
		
			$listingURL = THEFULLURL.'LandingPage/'.$safeForURL.'/';
			$Tblsearchlisting->setListingURL(map_entities($listingURL));
			$Tblsearchlisting->setDomainKey(map_entities($safeForURL));
			$Tblsearchlisting->save();
		}
		
		$searchListingParent = Yunk::getModel('SearchListingParentData');
		
		foreach ($parentList as $myParent) {
			$searchListingParent->addParent($listingID,$myParent);
		}
		
		return $listingID;
	}
	
	public function deleteListing($listingID) {
		TblsearchlistingQuery::create()
			->filterBySearchListingID($listingID)
			->delete();
			
		return true;
	}
	
	// get list of listing by parent id 
	public function getListingsByParent($parentID) {
		
		$searchListingParent = Yunk::getModel('SearchListingParentData');
		
		$pageList = $searchListingParent->getListingList($parentID);
		
		$finalList = array();
		
		foreach ($pageList as $myPage) {
			
			$listingID = $myPage['ListingID'];
			
			$listingDetails = $this->getInfoAll($listingID);
			
			$finalList[] = $listingDetails;
			
		}
		
		return $finalList;
	
	}
	
	public function getListingsByParentAndRegion($parentID,$regionID) {
		
		$searchListingParent = Yunk::getModel('SearchListingParentData');
		
		$pageList = TblsearchlistingparentQuery::create()
  				->filterByParentID($parentID)
				->setFormatter('PropelArrayFormatter')
  				->find();
  				
  		$con = Propel::getConnection('zyndio');
  		
  		if ($regionID) {
	  		$sql = "SELECT DISTINCTROW tblSearchListing.* FROM tblSearchListingParent INNER JOIN tblSearchListing ON tblSearchListing.SearchListingID = tblSearchListingParent.ListingID INNER JOIN tblSearchListingRegion ON tblSearchListing.SearchListingID=tblSearchListingRegion.SearchListingID WHERE tblSearchListingParent.ParentID = :ParentID AND tblSearchListingRegion.RegionID = :RegionID AND IsLandingPage=1 ORDER BY tblSearchListing.IsPremium DESC";
	  		$stmt = $con->prepare($sql);
	  		$res = $stmt->execute(array(':ParentID' => $parentID, ':RegionID' => $regionID));
  		} else {
	  		$sql = "SELECT DISTINCTROW tblSearchListing.* FROM tblSearchListingParent INNER JOIN tblSearchListing ON tblSearchListing.SearchListingID = tblSearchListingParent.ListingID WHERE tblSearchListingParent.ParentID = :ParentID AND IsLandingPage=1  ORDER BY tblSearchListing.IsPremium DESC";
	  		$stmt = $con->prepare($sql);
	  		$res = $stmt->execute(array(':ParentID' => $parentID));
  		}
		
		
		
		return $stmt;
	
	}
	
	public function getNoLandingListingsByParentAndRegion($parentID,$regionID) {
		
		$searchListingParent = Yunk::getModel('SearchListingParentData');
		
		$pageList = TblsearchlistingparentQuery::create()
  				->filterByParentID($parentID)
				->setFormatter('PropelArrayFormatter')
  				->find();
  				
  		$con = Propel::getConnection('zyndio');
  		
  		if ($regionID) {
	  		$sql = "SELECT DISTINCTROW tblSearchListing.* FROM tblSearchListingParent INNER JOIN tblSearchListing ON tblSearchListing.SearchListingID = tblSearchListingParent.ListingID INNER JOIN tblSearchListingRegion ON tblSearchListing.SearchListingID=tblSearchListingRegion.SearchListingID WHERE tblSearchListingParent.ParentID = :ParentID AND tblSearchListingRegion.RegionID = :RegionID AND IsLandingPage=0 ORDER BY tblSearchListing.IsPremium DESC";
	  		$stmt = $con->prepare($sql);
	  		$res = $stmt->execute(array(':ParentID' => $parentID, ':RegionID' => $regionID));
  		} else {
	  		$sql = "SELECT DISTINCTROW tblSearchListing.* FROM tblSearchListingParent INNER JOIN tblSearchListing ON tblSearchListing.SearchListingID = tblSearchListingParent.ListingID WHERE tblSearchListingParent.ParentID = :ParentID AND IsLandingPage=0  ORDER BY tblSearchListing.IsPremium DESC";
	  		$stmt = $con->prepare($sql);
	  		$res = $stmt->execute(array(':ParentID' => $parentID));
  		}
		
		
		
		return $stmt;
	
	}
	
	public function searchListingsLanding($search) {
		$results = TblsearchlistingQuery::create()
			->filterByListingTitle($search.'%')
			->filterByIsLandingPage(1)
			->setFormatter('PropelArrayFormatter')
			->find();
		
		return $results;
	} 
	
	public function searchListingsNoLanding($search) {
		$results = TblsearchlistingQuery::create()
			->filterByListingTitle($search.'%')
			->filterByIsLandingPage(0)
			->setFormatter('PropelArrayFormatter')
			->find();
		
		return $results;
	} 
	
	public function searchListings($parentID = 4) {
		
		// this is temporary code until I implement sphinx or some other search software
		$result = $this->getListingsByParent($parentID);
		
		return $result;
		
	}
	
	public function searchListingsByNameNoPremium($name) {
		
		// this is temporary code until I implement sphinx or some other search software
		$results = TblsearchlistingQuery::create()
			->filterByListingTitle($name.'%')
			->filterByIsLandingPage(1)
			->filterByIsPremium(0)
			->setFormatter('PropelArrayFormatter')
			->find();
		
		return $results;
		
	}
	
	public function getAllPremiumListings() {
		
		$results = TblsearchlistingQuery::create()
			->filterByIsLandingPage(1)
			->filterByIsPremium(1)
			->setFormatter('PropelArrayFormatter')
			->find();
		
		return $results;
	}
	
	public function getAllLandingFreeListings() {
		
		$results = TblsearchlistingQuery::create()
			->filterByIsLandingPage(1)
			->filterByIsPremium(0)
			->setFormatter('PropelArrayFormatter')
			->find();
		
		return $results;
	}
	
	public function doSearch($searchTerm) {

		$cl = new SphinxClient ();

		$q = $searchTerm;
		$sql = "";
		$mode = SPH_MATCH_ALL;
		$host = "localhost";
		$port = 9312;
		$index = "*";
		$groupby = "";
		$groupsort = "@group desc";
		$filter = "group_id";
		$filtervals = array();
		$distinct = "";
		$sortby = "";
		$sortexpr = "";
		$limit = 500;
		$ranker = SPH_RANK_PROXIMITY_BM25;
		$select = "";
		
		
		////////////
		// do query
		////////////
		
		$cl->SetServer ( $host, $port );
		$cl->SetConnectTimeout ( 1 );
		$cl->SetArrayResult ( true );
		$cl->SetWeights ( array ( 100, 1 ) );
		$cl->SetMatchMode ( $mode );
		if ( count($filtervals) )	$cl->SetFilter ( $filter, $filtervals );
		if ( $groupby )				$cl->SetGroupBy ( $groupby, SPH_GROUPBY_ATTR, $groupsort );
		if ( $sortby )				$cl->SetSortMode ( SPH_SORT_EXTENDED, $sortby );
		if ( $sortexpr )			$cl->SetSortMode ( SPH_SORT_EXPR, $sortexpr );
		if ( $distinct )			$cl->SetGroupDistinct ( $distinct );
		if ( $select )				$cl->SetSelect ( $select );
		if ( $limit )				$cl->SetLimits ( 0, $limit, ( $limit>1000 ) ? $limit : 1000 );
		$cl->SetRankingMode ( $ranker );
		$res = $cl->Query ( $q, $index );
		
		////////////////
		// print me out
		////////////////
		
		if ( $res===false )
		{
			$result = false;
		
		} else {
		
			//print "Query '$q' retrieved $res[total] of $res[total_found] matches in $res[time] sec.\n";
			//print "Query stats:\n";
			//if ( is_array($res["words"]) )
			//	foreach ( $res["words"] as $word => $info )
			//		print "    '$word' found $info[hits] times in $info[docs] documents\n";
			//print "\n";
		
			if ( is_array($res["matches"]) )
			{
				$n = 1;
				//print "Matches:\n";
				foreach ( $res["matches"] as $docinfo )
				{
					$result[] = $this->getInfoAll($docinfo['id']);
					
					$n++;
				}
			}
		}
		
		return $result;
		
	}
	
	/********************************************************
	*************** End listing Methods *********************
	*********************************************************/
	
}
?>