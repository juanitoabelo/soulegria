<?php

class SearchArticleData extends YunkData
{	
	/*********************************************************
	**************Start Abstract Methods**********************
	**********************************************************/
	
	/* Get a piece of data from a record */
	public function getInfo($fieldName,$rowID) {
		$row = TblsearcharticlesQuery::create()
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
		
		$row = TblsearcharticlesQuery::create()
			->setFormatter('PropelArrayFormatter')
			->findPK($rowID);
		
		$tempThumb = $row['FeedImage'];
		
		$row['FeedThumb'] = $tempThumb;
		
		if (strpos($tempThumb, 'search/articles/')) {
			$tempThumb = str_ireplace('search/articles/', 'search/articles/tn/', $tempThumb);
			if (file_exists(THEFULLPATH.'html/'.$tempThumb)) {
				$row['FeedThumb'] = $tempThumb;
			} else {
				// convert file
				makeSEOThumbnail(THEFULLPATH.'html/'.$row['FeedImage'], THEFULLPATH.'html/'.$tempThumb, 300, 400, 60);
				
				// check again
				if (file_exists(THEFULLPATH.'html/'.$tempThumb)) {
					// assign if successfull
					$row['FeedThumb'] = $tempThumb;
				}	
			}
		}
		
		return $row;
	
	}
	
	/* Set a piece of data for a record */
	public function setInfo($fieldName,$fieldValue,$rowID) {
		
		$mysqlNow = $this->myDate->formatFromString(FMT_DATEMYSQL,'now');

		TblsearcharticlesQuery::create()
		  ->filterBySearchArticleID($rowID)
		  ->update(array($fieldName => $fieldValue,'ModDate' => $mysqlNow));
		  
		return 1;	
	}
	
	/* set multiple values for a record */
	public function setInfoArray($data,$rowID) {
		
		$mysqlNow = $this->myDate->formatFromString(FMT_DATEMYSQL,'now');
		$data['ModDate'] = $mysqlNow;
		
		TblsearcharticlesQuery::create()
		  ->filterBySearchArticleID($rowID)
		  ->update($data);
		  
		return 1;
	}

	/********************************************************
	*************** End Abstract Methods ********************
	*********************************************************/
	
	/*********************************************************
	**************Start article Methods**********************
	**********************************************************/
	
	/* Add  */
	public function add($listingID,$userID,$title,$text) {
	
		$title = trim($title);
	
		$safeForURL = $title;
		
		$safeForURL = str_ireplace('&', '', $safeForURL);
		$safeForURL = str_ireplace('/', '', $safeForURL);
		$safeForURL = str_ireplace('\\', '', $safeForURL);
		$safeForURL = str_ireplace('|', '', $safeForURL);
		$safeForURL = str_ireplace('.', '', $safeForURL);
		$safeForURL = str_ireplace(',', '', $safeForURL);
		$safeForURL = str_ireplace(' ', '-', $safeForURL);
		$safeForURL = str_ireplace('--', '-', $safeForURL);
		$safeForURL = str_ireplace('?', '', $safeForURL);
		$safeForURL = str_ireplace(':', '', $safeForURL);
		$safeForURL = str_ireplace("'", '', $safeForURL);
		$safeForURL = str_ireplace('"', '', $safeForURL);
		$safeForURL = str_ireplace('(', '', $safeForURL);
		$safeForURL = str_ireplace(')', '', $safeForURL);
		$safeForURL = str_ireplace(';', '', $safeForURL);
		$safeForURL = str_ireplace('`', '', $safeForURL);
		$safeForURL = str_ireplace('*', '', $safeForURL);
		$safeForURL = str_ireplace('â', '', $safeForURL);
		
		$safeForURL = trim($safeForURL);
		
		$baseSafeForURL = $safeForURL;
			
		// check to make sure domain key doesnt exist
		$x = 1;
		while ($this->checkArticleByDomainKey($safeForURL,$listingID)) {
			$x++;
			$safeForURL = $baseSafeForURL.'-'.$x;
		}
	
		$mysqlNow = $this->myDate->formatFromString(FMT_DATEMYSQL,'now');
		
		$Tblsearcharticles = new Tblsearcharticles();
			$Tblsearcharticles->setArticleTitle(map_entities($title));
			$Tblsearcharticles->setArticleText($text);
			$Tblsearcharticles->setSearchListingID($listingID);
			$Tblsearcharticles->setUserID($userID);
			$Tblsearcharticles->setDomainKey($safeForURL);
			$Tblsearcharticles->setPostDate($mysqlNow);
			$Tblsearcharticles->setModDate($mysqlNow);
			$Tblsearcharticles->save();
			
		$articleID = $Tblsearcharticles->getSearchArticleID();
		
		return $articleID;
	}
	
	public function redoDomainKey($articleID,$dkey,$listingID) {
	
		$title = trim($dkey);
	
		$safeForURL = $title;
		
		$safeForURL = str_ireplace('&', '', $safeForURL);
		$safeForURL = str_ireplace('/', '', $safeForURL);
		$safeForURL = str_ireplace('\\', '', $safeForURL);
		$safeForURL = str_ireplace('|', '', $safeForURL);
		$safeForURL = str_ireplace('.', '', $safeForURL);
		$safeForURL = str_ireplace(',', '', $safeForURL);
		$safeForURL = str_ireplace(' ', '-', $safeForURL);
		$safeForURL = str_ireplace('--', '-', $safeForURL);
		$safeForURL = str_ireplace('?', '', $safeForURL);
		$safeForURL = str_ireplace(':', '', $safeForURL);
		$safeForURL = str_ireplace("'", '', $safeForURL);
		$safeForURL = str_ireplace('"', '', $safeForURL);
		$safeForURL = str_ireplace('(', '', $safeForURL);
		$safeForURL = str_ireplace(')', '', $safeForURL);
		$safeForURL = str_ireplace(';', '', $safeForURL);
		$safeForURL = str_ireplace('`', '', $safeForURL);
		$safeForURL = str_ireplace('*', '', $safeForURL);
		$safeForURL = str_ireplace('â', '', $safeForURL);
		
		$safeForURL = trim($safeForURL);	
		
		$dkey = $safeForURL;	

			
		$x = 0;
		$baseSafeForURL = $dkey;
		
		$x = 1;
		while ($this->checkArticleByDomainKeyNotArticle($dkey,$listingID,$articleID)) {
			$x++;
			$dkey = $baseSafeForURL.'-'.$x;
		}
		
		return $dkey;
		//$this->setInfo('DomainKey',$dkey,$articleID);
	}
	
	public function getArticleByDomainKey($dkey,$listingID) {
		$row = TblsearcharticlesQuery::create()
			->filterByDomainKey($dkey)
			->filterBySearchListingID($listingID)
			->setFormatter('PropelArrayFormatter')
			->findOne();
		return $row;
	}
	
	public function checkArticleByDomainKey($dkey,$listingID) {
		$row = TblsearcharticlesQuery::create()
			->filterByDomainKey($dkey)
			->filterBySearchListingID($listingID)
			->setFormatter('PropelArrayFormatter')
			->find();
		foreach ($row as $item) {
			return true;
		}
		return false;
	}
	
	public function checkArticleByGUID($guid) {
		
		$guid = trim($guid);
		
		$row = TblsearcharticlesQuery::create()
			->filterByGUID($guid)
			->setFormatter('PropelArrayFormatter')
			->find();
		foreach ($row as $item) {
			return true;
		}
		return false;
	}
	
	public function checkArticleByDomainKeyNotArticle($dkey,$listingID,$articleID) {
		$row = TblsearcharticlesQuery::create()
			->filterByDomainKey($dkey)
			->filterBySearchListingID($listingID)
			->setFormatter('PropelArrayFormatter')
			->find();
		foreach ($row as $item) {
			if ($item['SearchArticleID'] != $articleID) {
				return true;
			}
		}
		return false;
	}
	
	public function getArticlesByListing($listingID) {
		
		$row = TblsearcharticlesQuery::create()
			->filterBySearchListingID($listingID)
			->orderBySearchArticleID('desc')
			->setFormatter('PropelArrayFormatter')
			->find();
			
		return $row;
	
	}
	
	public function getArticlesByUser($userID) {
		
		$row = TblsearcharticlesQuery::create()
			->filterByUserID($userID)
			->orderBySearchArticleID('desc')
			->setFormatter('PropelArrayFormatter')
			->find();
			
		return $row;
	
	}
	
	public function getArticlesByAuthor($userID,$limit,$offset) {
		
		$row = TblsearcharticlesQuery::create()
			->filterByUserID($userID)
			->filterByIsApproved(1)
			->orderBySearchArticleID('desc')
			->limit($limit)
			->offset($offset)
			->setFormatter('PropelArrayFormatter')
			->find();
			
		$listing = Yunk::getModel('SearchListingData');
		$user = Yunk::getModel('UserData');
			
		$itemList = array();
		$x = 0;
			
		foreach ($row as $item) {
			$itemList[$x]['FeedItem'] = $item;
					
			if ($itemList[$x]['FeedItem']['SearchListingID'] != 0) {
				$listingDetails = $listing->getInfoAll($itemList[$x]['FeedItem']['SearchListingID']);
				$itemList[$x]['FeedItemURL'] = THEFULLURL.'Article/'.$listingDetails['DomainKey'].'/'.$itemList[$x]['FeedItem']['DomainKey'].'/';
			} else {
				$itemList[$x]['FeedItemURL'] = THEFULLURL.'FeedItem/'.$itemList[$x]['FeedItem']['DomainKey'].'/';
			}		
					
			$itemList[$x]['FeedItemTitle'] = $itemList[$x]['FeedItem']['ArticleTitle'];
			$itemList[$x]['FeedQuote'] = $itemList[$x]['FeedItem']['FeedQuote'];
			$userDetails = $user->getInfoAll($itemList[$x]['FeedItem']['UserID']);
			$itemList[$x]['AuthorName'] = $userDetails['FirstName'].' '.$userDetails['LastName'];
			$itemList[$x]['AuthorURL'] = $userDetails['AuthorURL'];
			$itemList[$x]['FeedImage'] = $itemList[$x]['FeedItem']['FeedImage'];
			$itemList[$x]['FeedItemDesc'] = strip_tags($itemList[$x]['FeedItem']['ArticleText']);
			$itemList[$x]['FeedItemDesc'] = substr($itemList[$x]['FeedItemDesc'],0,440);
			$x++;
		}
			
		return $itemList;
	
	}
	
	public function getListByTag($tag,$limit,$offset) {
		
		// prepare tag
		$searchTag = str_ireplace('-', ' ', $tag);
		$searchTag = strtolower($searchTag);
		
		$results = TblsearcharticlesQuery::create()
			->filterByTags('%'.$searchTag.'%')
			->filterByIsApproved(1)
			->orderBySearchArticleID('desc')
			->limit($limit)
			->offset($offset)
			->setFormatter('PropelArrayFormatter')
			->find();
		
		$returnList = array();
		$x = 0;
		
		$listing = Yunk::getModel('SearchListingData');
		$user = Yunk::getModel('UserData');
		
		foreach ($results as $row) {
			$returnList[$x]['FeedItem'] = $row;
			$returnList[$x]['FeedQuote'] = '';
			$returnList[$x]['AuthorName'] = '';
			$returnList[$x]['AuthorURL'] = '';
			$returnList[$x]['BGC'] = '#FFFFFF';

			$userDetails = $user->getInfoAll($returnList[$x]['FeedItem']['UserID']);
			
			if ($returnList[$x]['FeedItem']['SearchListingID'] != 0) {
				$listingDetails = $listing->getInfoAll($returnList[$x]['FeedItem']['SearchListingID']);
				$returnList[$x]['FeedItemURL'] = THEFULLURL.'Article/'.$listingDetails['DomainKey'].'/'.$returnList[$x]['FeedItem']['DomainKey'].'/';
				$returnList[$x]['AuthorURL'] = THEFULLURL.'LandingPage/'.$listingDetails['DomainKey'].'/';
				$returnList[$x]['AuthorName'] = $listingDetails['ListingTitle'];
				$returnList[$x]['BGC'] = '#FDF6E5';
			} else {
				$returnList[$x]['FeedItemURL'] = THEFULLURL.'FeedItem/'.$returnList[$x]['FeedItem']['DomainKey'].'/';
				$returnList[$x]['AuthorURL'] = $userDetails['AuthorURL'];
				$returnList[$x]['AuthorName'] = $userDetails['FirstName'].' '.$userDetails['LastName'];
			}
			
			$returnList[$x]['FeedItemTitle'] = $returnList[$x]['FeedItem']['ArticleTitle'];
			$returnList[$x]['FeedQuote'] = $returnList[$x]['FeedItem']['FeedQuote'];

			$returnList[$x]['FeedImage'] = $returnList[$x]['FeedItem']['FeedImage'];
			$returnList[$x]['FeedItemDesc'] = strip_tags($returnList[$x]['FeedItem']['ArticleText']);
			$returnList[$x]['FeedItemDesc'] = substr($returnList[$x]['FeedItemDesc'],0,440);
			
			$x++;
		}
		
		return $returnList;
	
	}
	
	public function getPendingArticles() {
		
		$row = TblsearcharticlesQuery::create()
			->filterByIsApproved(0)
			->filterByIsRejected(0)
			->orderBySearchArticleID('desc')
			->setFormatter('PropelArrayFormatter')
			->find();
			
		return $row;
	
	}
	
	public function getAppliedArticles() {
		
		$row = TblsearcharticlesQuery::create()
			->filterByIsApplied(1)
			->filterByIsRejected(0)
			->orderBySearchArticleID('desc')
			->setFormatter('PropelArrayFormatter')
			->find();
			
		return $row;
	
	}
	
	public function getRejectedArticles() {
		
		$row = TblsearcharticlesQuery::create()
			->filterByIsRejected(1)
			->orderBySearchArticleID('desc')
			->setFormatter('PropelArrayFormatter')
			->find();
			
		return $row;
	
	}
	
	public function searchAdminArticles($search) {
		
		$row = TblsearcharticlesQuery::create()
			->filterByArticleTitle($search.'%')
			->filterByIsApproved(1)
			->orderBySearchArticleID('desc')
			->setFormatter('PropelArrayFormatter')
			->find();
			
		return $row;
	
	}
	
	public function getApprovedArticles() {
		
		$row = TblsearcharticlesQuery::create()
			->filterByIsApproved(1)
			->filterBySearchListingID(0)
			->orderBySearchArticleID('desc')
			->setFormatter('PropelArrayFormatter')
			->find();
			
		return $row;
	
	}
	
	public function searchAdminArticlesPending($search) {
		
		$row = TblsearcharticlesQuery::create()
			->filterByArticleTitle($search.'%')
			->filterByIsApproved(0)
			->filterByIsRejected(0)
			->orderBySearchArticleID('desc')
			->setFormatter('PropelArrayFormatter')
			->find();
			
		return $row;
	
	}
	
	public function searchAdminArticlesByAuthor($search,$userID) {
		
		$row = TblsearcharticlesQuery::create()
			->filterByArticleTitle($search.'%')
			->filterByIsApproved(1)
			->filterByUserID($userID)
			->orderBySearchArticleID('desc')
			->setFormatter('PropelArrayFormatter')
			->find();
			
		return $row;
	
	}
	
	public function searchAdminArticlesByAuthorPending($search,$userID) {
		
		$row = TblsearcharticlesQuery::create()
			->filterByArticleTitle($search.'%')
			->filterByIsApproved(0)
			->filterByIsRejected(0)
			->filterByUserID($userID)
			->orderBySearchArticleID('desc')
			->setFormatter('PropelArrayFormatter')
			->find();
			
		return $row;
	
	}
	
	public function deleteArticle($articleID) {
		TblsearcharticlesQuery::create()
			->filterBySearchArticleID($articleID)
			->delete();
			
		return true;
	}
	
	
	/********************************************************
	*************** End article Methods ********************
	*********************************************************/
	
}
?>