<?php	 	

class FeedListingData extends YunkData
{	
	/*********************************************************
	**************Start Abstract Methods**********************
	**********************************************************/
	
	/* Get a piece of data from a record */
	public function getInfo($fieldName,$rowID) {
		$row = TblfeedlistingsQuery::create()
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
		$row = TblfeedlistingsQuery::create()
			->setFormatter('PropelArrayFormatter')
			->findPK($rowID);
		return $row;
	}
	
	/* Set a piece of data for a record */
	public function setInfo($fieldName,$fieldValue,$rowID) {
		TblfeedlistingsQuery::create()
		  ->filterByFeedListingID($rowID)
		  ->update(array($fieldName => $fieldValue));
		  
		return 1;	
	}
	
	/* set multiple values for a record */
	public function setInfoArray($data,$rowID) {
		TblfeedlistingsQuery::create()
		  ->filterByFeedListingID($rowID)
		  ->update($data);
		  
		return 1;
	}

	/********************************************************
	*************** End Abstract Methods ********************
	*********************************************************/
	
	/*********************************************************
	*****************Start feed Methods***********************
	**********************************************************/
	
	/* Add feed */
	public function addFeed($feedID,$articleID,$listingID,$testimonialID,$topicID,$listingType) {
	
		$mysqlNow = $this->myDate->formatFromString(FMT_DATEMYSQL,'now');
		
		$Tblfeedlistings = new Tblfeedlistings();
			$Tblfeedlistings->setFeedID($feedID);
			$Tblfeedlistings->setSearchArticleID($articleID);
			$Tblfeedlistings->setSearchListingID($listingID);
			$Tblfeedlistings->setTestimonialID($testimonialID);
			$Tblfeedlistings->setSearchTopicID($topicID);
			$Tblfeedlistings->setListingType($listingType);
			$Tblfeedlistings->setCreatedDate($mysqlNow);
			$Tblfeedlistings->save();
			
		$feedListingID = $Tblfeedlistings->getFeedListingID();
		
		return $feedListingID;
	}
	
	// get list of feed listings 
	public function getListByType($type,$limit,$offset) {
		
		$results = TblfeedlistingsQuery::create()
			->filterByListingType($type)
			->setFormatter('PropelArrayFormatter')
			->limit($limit)
			->offset($offset)
			->find();
		
		return $results;
	
	}
	
	public function getListByFeed($feedID,$limit,$offset) {
		
		$results = TblfeedlistingsQuery::create()
			->filterByFeedID($feedID)
			->orderByFeedListingID('desc')
			->setFormatter('PropelArrayFormatter')
			->limit($limit)
			->offset($offset)
			->find();
		
		$returnList = array();
		$x = 0;
		
		$article = Yunk::getModel('SearchArticleData');
		$listing = Yunk::getModel('SearchListingData');
		$topic = Yunk::getModel('SearchTopicData');
		$testimonial = Yunk::getModel('SearchListingTestimonialData');
		$user = Yunk::getModel('UserData');
		
		foreach ($results as $row) {
			$returnList[$x] = $row;
			$returnList[$x]['FeedQuote'] = '';
			$returnList[$x]['AuthorName'] = '';
			$returnList[$x]['AuthorURL'] = '';
			$returnList[$x]['AuthorImage'] = '';
			$returnList[$x]['BGC'] = '#FFFFFF';
			switch ($row['ListingType']) {
				case 'ARTICLE':
					$returnList[$x]['FeedItem'] = $article->getInfoAll($row['SearchArticleID']);
					$userDetails = $user->getInfoAll($returnList[$x]['FeedItem']['UserID']);
					
					if ($returnList[$x]['FeedItem']['SearchListingID'] != 0) {
						$listingDetails = $listing->getInfoAll($returnList[$x]['FeedItem']['SearchListingID']);
						$returnList[$x]['FeedItemURL'] = THEFULLURL.'Article/'.$listingDetails['DomainKey'].'/'.$returnList[$x]['FeedItem']['DomainKey'].'/';
						$returnList[$x]['AuthorURL'] = THEFULLURL.'LandingPage/'.$listingDetails['DomainKey'].'/';
						$returnList[$x]['AuthorName'] = $listingDetails['ListingTitle'];
						$returnList[$x]['AuthorImage'] = '';
						$returnList[$x]['BGC'] = '#FDF6E5';
					} else {
						$returnList[$x]['FeedItemURL'] = THEFULLURL.'FeedItem/'.$returnList[$x]['FeedItem']['DomainKey'].'/';
						$returnList[$x]['AuthorURL'] = $userDetails['AuthorURL'];
						$returnList[$x]['AuthorName'] = $userDetails['FirstName'].' '.$userDetails['LastName'];
						$returnList[$x]['AuthorImage'] = $userDetails['ImageURL'];
					}
					
					
					
					$returnList[$x]['FeedItemTitle'] = $returnList[$x]['FeedItem']['ArticleTitle'];
					$returnList[$x]['FeedQuote'] = $returnList[$x]['FeedItem']['FeedQuote'];
					
					
					
					$returnList[$x]['FeedImage'] = $returnList[$x]['FeedItem']['FeedImage'];
					
					$returnList[$x]['FeedThumb'] = $returnList[$x]['FeedItem']['FeedImage'];
					
					$tempThumb = $returnList[$x]['FeedImage'];
					if (strpos($tempThumb, 'search/articles/')) {
						$tempThumb = str_ireplace('search/articles/', 'search/articles/tn/', $tempThumb);
						if (file_exists(THEFULLPATH.'html/'.$tempThumb)) {
							$returnList[$x]['FeedThumb'] = $tempThumb;
						} else {
							// convert file
							makeSEOThumbnail(THEFULLPATH.'html/'.$returnList[$x]['FeedImage'], THEFULLPATH.'html/'.$tempThumb, 300, 400, 60);
							
							// check again
							if (file_exists(THEFULLPATH.'html/'.$tempThumb)) {
								// assign if successfull
								$returnList[$x]['FeedThumb'] = $tempThumb;
							}	
						}
					}
					
					if (USER_MOBILE) {
						$returnList[$x]['FeedImage'] = $returnList[$x]['FeedThumb'];
					}
					
					$returnList[$x]['FeedItemDesc'] = strip_tags($returnList[$x]['FeedItem']['ArticleText']);
					$returnList[$x]['FeedItemDesc'] = substr($returnList[$x]['FeedItemDesc'],0,440);
				break;
				case 'LISTING':
					$returnList[$x]['FeedItem'] = $listing->getInfoAll($row['SearchListingID']);
					$returnList[$x]['FeedItemURL'] = $returnList[$x]['FeedItem']['ListingURL'];
					$returnList[$x]['FeedItemTitle'] = $returnList[$x]['FeedItem']['ListingTitle'];
					$returnList[$x]['FeedImage'] = $returnList[$x]['FeedItem']['FeedImage'];
					
					$userDetails = $user->getInfoAll($returnList[$x]['FeedItem']['UserID']);
					
					$returnList[$x]['AuthorURL'] = $userDetails['AuthorURL'];
					$returnList[$x]['AuthorName'] = $userDetails['FirstName'].' '.$userDetails['LastName'];
					$returnList[$x]['AuthorImage'] = $userDetails['ImageURL'];
					
					$returnList[$x]['FeedThumb'] = $returnList[$x]['FeedItem']['FeedImage'];
					
					$tempThumb = $returnList[$x]['FeedImage'];
					if (strpos($tempThumb, 'search/listings/')) {
						$tempThumb = str_ireplace('search/listings/', 'search/listings/tn/', $tempThumb);
						if (file_exists(THEFULLPATH.'html/'.$tempThumb)) {
							$returnList[$x]['FeedThumb'] = $tempThumb;
						} else {
							// convert file
							makeSEOThumbnail(THEFULLPATH.'html/'.$returnList[$x]['FeedImage'], THEFULLPATH.'html/'.$tempThumb, 300, 400, 60);
							
							// check again
							if (file_exists(THEFULLPATH.'html/'.$tempThumb)) {
								// assign if successfull
								$returnList[$x]['FeedThumb'] = $tempThumb;
							}	
						}
					}
					
					if (USER_MOBILE) {
						$returnList[$x]['FeedImage'] = $returnList[$x]['FeedThumb'];
					}
					
					$returnList[$x]['FeedItemDesc'] = strip_tags($returnList[$x]['FeedItem']['ListingDesc']);
					$returnList[$x]['FeedItemDesc'] = substr($returnList[$x]['FeedItemDesc'],0,440);
				break;
				case 'TESTIMONIAL':
					$returnList[$x]['FeedItem'] = $testimonial->getInfoAll($row['TestimonialID']);
					$listingDetails = $listing->getInfoAll($returnList[$x]['FeedItem']['SearchListingID']);
					$returnList[$x]['FeedItemURL'] = str_ireplace('LandingPage', 'Testimonials', $listingDetails['ListingURL']);
					$returnList[$x]['FeedItemTitle'] = '';
					$returnList[$x]['AuthorName'] = $returnList[$x]['FeedItem']['TestimonialSubject'];
					$returnList[$x]['FeedImage'] = $returnList[$x]['FeedItem']['FeedImage'];
					$returnList[$x]['FeedThumb'] = $returnList[$x]['FeedItem']['FeedImage'];
					$returnList[$x]['FeedItemDesc'] = $returnList[$x]['FeedItem']['TestimonialText'];
				break;
				case 'TOPIC':

					$returnList[$x]['FeedItem'] = $topic->getInfoAll($row['SearchTopicID']);
					
					$userDetails = $user->getInfoAll($returnList[$x]['FeedItem']['UserID']);
					
					$returnList[$x]['AuthorURL'] = $userDetails['AuthorURL'];
					$returnList[$x]['AuthorName'] = $userDetails['FirstName'].' '.$userDetails['LastName'];
					$returnList[$x]['AuthorImage'] = $userDetails['ImageURL'];
					
					$returnList[$x]['FeedItemURL'] = THEFULLURL.'SearchResult/q/'.str_ireplace(' ', '-', $returnList[$x]['FeedItem']['TopicName']);
					$returnList[$x]['FeedItemTitle'] = $returnList[$x]['FeedItem']['TopicName'];
					$returnList[$x]['FeedImage'] = $returnList[$x]['FeedItem']['FeedImage'];
					$returnList[$x]['FeedThumb'] = $returnList[$x]['FeedItem']['FeedImage'];
					$returnList[$x]['FeedItemDesc'] = strip_tags($returnList[$x]['FeedItem']['TopicDesc']);
					$returnList[$x]['FeedItemDesc'] = substr($returnList[$x]['FeedItemDesc'],0,440);
					
				break;
			}
			$x++;
		}
		
		return $returnList;
	
	}
	
	public function getListByFeedRecent($feedID,$limit,$offset) {
		
		$results = TblfeedlistingsQuery::create()
			->filterByFeedID($feedID)
			->orderByCreatedDate('desc')
			->setFormatter('PropelArrayFormatter')
			->limit($limit)
			->offset($offset)
			->find();
		
		$returnList = array();
		$x = 0;
		
		$article = Yunk::getModel('SearchArticleData');
		$listing = Yunk::getModel('SearchListingData');
		$topic = Yunk::getModel('SearchTopicData');
		$testimonial = Yunk::getModel('SearchListingTestimonialData');
		$user = Yunk::getModel('UserData');
		
		foreach ($results as $row) {
			$returnList[$x] = $row;
			$returnList[$x]['FeedQuote'] = '';
			$returnList[$x]['AuthorName'] = '';
			$returnList[$x]['AuthorURL'] = '';
			$returnList[$x]['AuthorImage'] = '';
			$returnList[$x]['BGC'] = '#FFFFFF';
			switch ($row['ListingType']) {
				case 'ARTICLE':
					$returnList[$x]['FeedItem'] = $article->getInfoAll($row['SearchArticleID']);
					$userDetails = $user->getInfoAll($returnList[$x]['FeedItem']['UserID']);
					
					if ($returnList[$x]['FeedItem']['SearchListingID'] != 0) {
						$listingDetails = $listing->getInfoAll($returnList[$x]['FeedItem']['SearchListingID']);
						$returnList[$x]['FeedItemURL'] = THEFULLURL.'Article/'.$listingDetails['DomainKey'].'/'.$returnList[$x]['FeedItem']['DomainKey'].'/';
						$returnList[$x]['AuthorURL'] = THEFULLURL.'LandingPage/'.$listingDetails['DomainKey'].'/';
						$returnList[$x]['AuthorName'] = $listingDetails['ListingTitle'];
						$returnList[$x]['AuthorImage'] = '';
						$returnList[$x]['BGC'] = '#FDF6E5';
					} else {
						$returnList[$x]['FeedItemURL'] = THEFULLURL.'FeedItem/'.$returnList[$x]['FeedItem']['DomainKey'].'/';
						$returnList[$x]['AuthorURL'] = $userDetails['AuthorURL'];
						$returnList[$x]['AuthorName'] = $userDetails['FirstName'].' '.$userDetails['LastName'];
						$returnList[$x]['AuthorImage'] = $userDetails['ImageURL'];
					}
					
					
					
					$returnList[$x]['FeedItemTitle'] = $returnList[$x]['FeedItem']['ArticleTitle'];
					$returnList[$x]['FeedQuote'] = $returnList[$x]['FeedItem']['FeedQuote'];
					
					
					
					$returnList[$x]['FeedImage'] = $returnList[$x]['FeedItem']['FeedImage'];
					
					$returnList[$x]['FeedThumb'] = $returnList[$x]['FeedItem']['FeedImage'];
					
					$tempThumb = $returnList[$x]['FeedImage'];
					if (strpos($tempThumb, 'search/articles/')) {
						$tempThumb = str_ireplace('search/articles/', 'search/articles/tn/', $tempThumb);
						if (file_exists(THEFULLPATH.'html/'.$tempThumb)) {
							$returnList[$x]['FeedThumb'] = $tempThumb;
						} else {
							// convert file
							makeSEOThumbnail(THEFULLPATH.'html/'.$returnList[$x]['FeedImage'], THEFULLPATH.'html/'.$tempThumb, 300, 400, 60);
							
							// check again
							if (file_exists(THEFULLPATH.'html/'.$tempThumb)) {
								// assign if successfull
								$returnList[$x]['FeedThumb'] = $tempThumb;
							}	
						}
					}
					
					if (USER_MOBILE) {
						$returnList[$x]['FeedImage'] = $returnList[$x]['FeedThumb'];
					}
					
					$returnList[$x]['FeedItemDesc'] = strip_tags($returnList[$x]['FeedItem']['ArticleText']);
					$returnList[$x]['FeedItemDesc'] = substr($returnList[$x]['FeedItemDesc'],0,440);
				break;
				case 'LISTING':
					$returnList[$x]['FeedItem'] = $listing->getInfoAll($row['SearchListingID']);
					$returnList[$x]['FeedItemURL'] = $returnList[$x]['FeedItem']['ListingURL'];
					$returnList[$x]['FeedItemTitle'] = $returnList[$x]['FeedItem']['ListingTitle'];
					$returnList[$x]['FeedImage'] = $returnList[$x]['FeedItem']['FeedImage'];
					
					$userDetails = $user->getInfoAll($returnList[$x]['FeedItem']['UserID']);
					
					$returnList[$x]['AuthorURL'] = $userDetails['AuthorURL'];
					$returnList[$x]['AuthorName'] = $userDetails['FirstName'].' '.$userDetails['LastName'];
					$returnList[$x]['AuthorImage'] = $userDetails['ImageURL'];
					
					$returnList[$x]['FeedThumb'] = $returnList[$x]['FeedItem']['FeedImage'];
					
					$tempThumb = $returnList[$x]['FeedImage'];
					if (strpos($tempThumb, 'search/listings/')) {
						$tempThumb = str_ireplace('search/listings/', 'search/listings/tn/', $tempThumb);
						if (file_exists(THEFULLPATH.'html/'.$tempThumb)) {
							$returnList[$x]['FeedThumb'] = $tempThumb;
						} else {
							// convert file
							makeSEOThumbnail(THEFULLPATH.'html/'.$returnList[$x]['FeedImage'], THEFULLPATH.'html/'.$tempThumb, 300, 400, 60);
							
							// check again
							if (file_exists(THEFULLPATH.'html/'.$tempThumb)) {
								// assign if successfull
								$returnList[$x]['FeedThumb'] = $tempThumb;
							}	
						}
					}
					
					if (USER_MOBILE) {
						$returnList[$x]['FeedImage'] = $returnList[$x]['FeedThumb'];
					}
					
					$returnList[$x]['FeedItemDesc'] = strip_tags($returnList[$x]['FeedItem']['ListingDesc']);
					$returnList[$x]['FeedItemDesc'] = substr($returnList[$x]['FeedItemDesc'],0,440);
				break;
				case 'TESTIMONIAL':
					$returnList[$x]['FeedItem'] = $testimonial->getInfoAll($row['TestimonialID']);
					$listingDetails = $listing->getInfoAll($returnList[$x]['FeedItem']['SearchListingID']);
					$returnList[$x]['FeedItemURL'] = str_ireplace('LandingPage', 'Testimonials', $listingDetails['ListingURL']);
					$returnList[$x]['FeedItemTitle'] = '';
					$returnList[$x]['AuthorName'] = $returnList[$x]['FeedItem']['TestimonialSubject'];
					$returnList[$x]['FeedImage'] = $returnList[$x]['FeedItem']['FeedImage'];
					$returnList[$x]['FeedThumb'] = $returnList[$x]['FeedItem']['FeedImage'];
					$returnList[$x]['FeedItemDesc'] = $returnList[$x]['FeedItem']['TestimonialText'];
				break;
				case 'TOPIC':
					$returnList[$x]['FeedItem'] = $topic->getInfoAll($row['SearchTopicID']);
					
					$userDetails = $user->getInfoAll($returnList[$x]['FeedItem']['UserID']);
					
					$returnList[$x]['AuthorURL'] = $userDetails['AuthorURL'];
					$returnList[$x]['AuthorName'] = $userDetails['FirstName'].' '.$userDetails['LastName'];
					$returnList[$x]['AuthorImage'] = $userDetails['ImageURL'];
					
					$returnList[$x]['FeedItemURL'] = THEFULLURL.'SearchResult/q/'.str_ireplace(' ', '-', $returnList[$x]['FeedItem']['TopicName']);
					$returnList[$x]['FeedItemTitle'] = $returnList[$x]['FeedItem']['TopicName'];
					$returnList[$x]['FeedImage'] = $returnList[$x]['FeedItem']['FeedImage'];
					$returnList[$x]['FeedThumb'] = $returnList[$x]['FeedItem']['FeedImage'];
					$returnList[$x]['FeedItemDesc'] = strip_tags($returnList[$x]['FeedItem']['TopicDesc']);
					$returnList[$x]['FeedItemDesc'] = substr($returnList[$x]['FeedItemDesc'],0,440);
				break;
			}
			$x++;
		}
		
		return $returnList;
	
	}
	
	public function getListByFeedAndRegionRandom($feedID,$regionID,$limit) {
		// is it state or city level?
		// query based upon city/state or just state combination
		
		$user = Yunk::getModel('UserData');
		
		$con = Propel::getConnection('zyndio');
		if ($regionID) {
	  		$sql = "SELECT DISTINCTROW tblSearchListing.* FROM tblFeedListings INNER JOIN tblSearchListing ON tblSearchListing.SearchListingID = tblFeedListings.SearchListingID INNER JOIN tblSearchListingRegion ON tblSearchListing.SearchListingID=tblSearchListingRegion.SearchListingID WHERE tblFeedListings.FeedID = :FeedID AND tblSearchListingRegion.RegionID = :RegionID ORDER BY tblSearchListing.IsPremium DESC LIMIT 0,".$limit;
	  		$stmt = $con->prepare($sql);
	  		$res = $stmt->execute(array(':FeedID' => $feedID, ':RegionID' => $regionID));
  		} else {
	  		$sql = "SELECT DISTINCTROW tblSearchListing.* FROM tblFeedListings INNER JOIN tblSearchListing ON tblSearchListing.SearchListingID = tblFeedListings.SearchListingID WHERE tblFeedListings.FeedID = :FeedID ORDER BY tblSearchListing.IsPremium DESC LIMIT 0,".$limit;
	  		$stmt = $con->prepare($sql);
	  		$res = $stmt->execute(array(':FeedID' => $feedID));
  		}
		
		$returnList = array();
		$x = 0;
		
		// add results to array
		foreach ($stmt as $row) {
			
			$returnList[$x] = $row;
			$returnList[$x]['FeedQuote'] = '';
			$returnList[$x]['AuthorName'] = '';
			$returnList[$x]['AuthorURL'] = '';
			$returnList[$x]['AuthorImage'] = '';
			$returnList[$x]['BGC'] = '#FFFFFF';
			
					$returnList[$x]['FeedItem'] = $row;
					
					if (isset($returnList[$x]['FeedItem']['UserID'])) {
						$userDetails = $user->getInfoAll($returnList[$x]['FeedItem']['UserID']);
						
						$returnList[$x]['AuthorURL'] = $userDetails['AuthorURL'];
						$returnList[$x]['AuthorName'] = $userDetails['FirstName'].' '.$userDetails['LastName'];
						$returnList[$x]['AuthorImage'] = $userDetails['ImageURL'];
					}
					
					$returnList[$x]['FeedItemURL'] = $returnList[$x]['FeedItem']['ListingURL'];
					$returnList[$x]['FeedItemTitle'] = $returnList[$x]['FeedItem']['ListingTitle'];
					$returnList[$x]['FeedImage'] = $returnList[$x]['FeedItem']['FeedImage'];
					
					$returnList[$x]['FeedThumb'] = $returnList[$x]['FeedItem']['FeedImage'];
					
					$tempThumb = $returnList[$x]['FeedImage'];
					if (strpos($tempThumb, 'search/listings/')) {
						$tempThumb = str_ireplace('search/listings/', 'search/listings/tn/', $tempThumb);
						if (file_exists(THEFULLPATH.'html/'.$tempThumb)) {
							$returnList[$x]['FeedThumb'] = $tempThumb;
						} else {
							clearstatcache();
							// convert file
							makeSEOThumbnail(THEFULLPATH.'html/'.$returnList[$x]['FeedImage'], THEFULLPATH.'html/'.$tempThumb, 300, 400, 60);
							
							// check again
							if (file_exists(THEFULLPATH.'html/'.$tempThumb)) {
								// assign if successfull
								$returnList[$x]['FeedThumb'] = $tempThumb;
							}	
						}
					}
					
					$tempThumb = $returnList[$x]['FeedImage'];
					if (strpos($tempThumb, 'search/articles/')) {
						$tempThumb = str_ireplace('search/articles/', 'search/articles/tn/', $tempThumb);
						if (file_exists(THEFULLPATH.'html/'.$tempThumb)) {
							$returnList[$x]['FeedThumb'] = $tempThumb;
						} else {
							clearstatcache();
							// convert file
							makeSEOThumbnail(THEFULLPATH.'html/'.$returnList[$x]['FeedImage'], THEFULLPATH.'html/'.$tempThumb, 300, 400, 60);
							
							// check again
							if (file_exists(THEFULLPATH.'html/'.$tempThumb)) {
								// assign if successfull
								$returnList[$x]['FeedThumb'] = $tempThumb;
							}	
						}
					}
					
					if (USER_MOBILE) {
						$returnList[$x]['FeedImage'] = $returnList[$x]['FeedThumb'];
					}
					
					$returnList[$x]['FeedItemDesc'] = strip_tags($returnList[$x]['FeedItem']['ListingDesc']);
					$returnList[$x]['FeedItemDesc'] = substr($returnList[$x]['FeedItemDesc'],0,440);
			
			$x++;
		}
		
		// pull the difference from straight random
		if (count($returnList) < $limit) {
			$diff = $limit - count($returnList);
			$tmp = $this->getListByFeedRandom($feedID,$diff,0);
			foreach ($tmp as $row) {
				$returnList[$x] = $row;
				$returnList[$x]['FeedQuote'] = '';
				$returnList[$x]['AuthorName'] = '';
				$returnList[$x]['AuthorURL'] = '';
				$returnList[$x]['AuthorImage'] = '';
				$returnList[$x]['BGC'] = '#FFFFFF';
				
				$returnList[$x]['FeedItem'] = $row['FeedItem'];
				
				if (isset($returnList[$x]['FeedItem']['UserID'])) {
					$userDetails = $user->getInfoAll($returnList[$x]['FeedItem']['UserID']);
					
					$returnList[$x]['AuthorURL'] = $userDetails['AuthorURL'];
					$returnList[$x]['AuthorName'] = $userDetails['FirstName'].' '.$userDetails['LastName'];
					$returnList[$x]['AuthorImage'] = $userDetails['ImageURL'];
				}
				
				$returnList[$x]['FeedItemURL'] = $row['FeedItemURL'];
				$returnList[$x]['FeedItemTitle'] = $row['FeedItemTitle'];
				$returnList[$x]['FeedImage'] =$row['FeedImage'];
				$returnList[$x]['FeedThumb'] = $row['FeedThumb'];
				$returnList[$x]['FeedItemDesc'] = $row['FeedItemDesc'];
					
				$x++;
			}
		}
		
		// return the results
		return $returnList;	
	}
	
	public function getListByFeedAndRegionRandomOnly($feedID,$regionID,$limit) {
		// is it state or city level?
		// query based upon city/state or just state combination
		$con = Propel::getConnection('zyndio');
		
		$user = Yunk::getModel('UserData');
		
		$returnList = array();
		$x = 0;
		
		// pull the difference from straight random
		if (count($returnList) < $limit) {
			$diff = $limit - count($returnList);
			$tmp = $this->getListByFeedRandom($feedID,$diff,0);
			foreach ($tmp as $row) {
				$returnList[$x] = $row;
				$returnList[$x]['FeedQuote'] = '';
				$returnList[$x]['AuthorName'] = '';
				$returnList[$x]['AuthorURL'] = '';
				$returnList[$x]['AuthorImage'] = '';
				$returnList[$x]['BGC'] = '#FFFFFF';
				
				$returnList[$x]['FeedItem'] = $row['FeedItem'];
				
				if (isset($returnList[$x]['FeedItem']['UserID'])) {
					$userDetails = $user->getInfoAll($returnList[$x]['FeedItem']['UserID']);
					
					$returnList[$x]['AuthorURL'] = $userDetails['AuthorURL'];
					$returnList[$x]['AuthorName'] = $userDetails['FirstName'].' '.$userDetails['LastName'];
					$returnList[$x]['AuthorImage'] = $userDetails['ImageURL'];
				}				
				
				$returnList[$x]['FeedItemURL'] = $row['FeedItemURL'];
				$returnList[$x]['FeedItemTitle'] = $row['FeedItemTitle'];
				$returnList[$x]['FeedImage'] =$row['FeedImage'];
				$returnList[$x]['FeedThumb'] = $row['FeedThumb'];
				$returnList[$x]['FeedItemDesc'] = $row['FeedItemDesc'];
					
				$x++;
			}
		}
		
		// return the results
		return $returnList;	
	}
	
	public function getListByFeedRandom($feedID,$limit,$offset) {
		
		$results = TblfeedlistingsQuery::create()
			->filterByFeedID($feedID)
			->addAscendingOrderByColumn("rand()")
			->setFormatter('PropelArrayFormatter')
			->limit($limit)
			->offset($offset)
			->find();
		
		$returnList = array();
		$x = 0;
		
		$article = Yunk::getModel('SearchArticleData');
		$listing = Yunk::getModel('SearchListingData');
		$topic = Yunk::getModel('SearchTopicData');
		$testimonial = Yunk::getModel('SearchListingTestimonialData');
		$user = Yunk::getModel('UserData');
		
		foreach ($results as $row) {
			$returnList[$x] = $row;
			$returnList[$x]['FeedQuote'] = '';
			$returnList[$x]['AuthorName'] = '';
			$returnList[$x]['AuthorURL'] = '';
			$returnList[$x]['AuthorImage'] = '';
			$returnList[$x]['BGC'] = '#FFFFFF';
			switch ($row['ListingType']) {
				case 'ARTICLE':
					$returnList[$x]['FeedItem'] = $article->getInfoAll($row['SearchArticleID']);
					$userDetails = $user->getInfoAll($returnList[$x]['FeedItem']['UserID']);
					if ($returnList[$x]['FeedItem']['SearchListingID'] != 0) {
						$listingDetails = $listing->getInfoAll($returnList[$x]['FeedItem']['SearchListingID']);
						$returnList[$x]['FeedItemURL'] = THEFULLURL.'Article/'.$listingDetails['DomainKey'].'/'.$returnList[$x]['FeedItem']['DomainKey'].'/';
						$returnList[$x]['AuthorURL'] = THEFULLURL.'LandingPage/'.$listingDetails['DomainKey'].'/';
						$returnList[$x]['AuthorName'] = $listingDetails['ListingTitle'];
						$returnList[$x]['BGC'] = '#FDF6E5';
						
					} else {
						$returnList[$x]['FeedItemURL'] = THEFULLURL.'FeedItem/'.$returnList[$x]['FeedItem']['DomainKey'].'/';
						$returnList[$x]['AuthorName'] = $userDetails['FirstName'].' '.$userDetails['LastName'];
						$returnList[$x]['AuthorURL'] = $userDetails['AuthorURL'];
						$returnList[$x]['AuthorImage'] = $userDetails['ImageURL'];
					}
					
					//$returnList[$x]['FeedItemURL'] = THEFULLURL.'FeedItem/'.$returnList[$x]['FeedItem']['DomainKey'].'/';
					$returnList[$x]['FeedItemTitle'] = $returnList[$x]['FeedItem']['ArticleTitle'];
					$returnList[$x]['FeedQuote'] = $returnList[$x]['FeedItem']['FeedQuote'];
					
					
					$returnList[$x]['FeedImage'] = $returnList[$x]['FeedItem']['FeedImage'];
					
					$returnList[$x]['FeedThumb'] = $returnList[$x]['FeedItem']['FeedImage'];
					
					$tempThumb = $returnList[$x]['FeedImage'];
					if (strpos($tempThumb, 'search/articles/')) {
						$tempThumb = str_ireplace('search/articles/', 'search/articles/tn/', $tempThumb);
						if (file_exists(THEFULLPATH.'html/'.$tempThumb)) {
							$returnList[$x]['FeedThumb'] = $tempThumb;
						} else {
							clearstatcache();
							// convert file
							makeSEOThumbnail(THEFULLPATH.'html/'.$returnList[$x]['FeedImage'], THEFULLPATH.'html/'.$tempThumb, 300, 400, 60);
							
							// check again
							if (file_exists(THEFULLPATH.'html/'.$tempThumb)) {
								// assign if successfull
								$returnList[$x]['FeedThumb'] = $tempThumb;
							}	
						}
					}
					
					if (USER_MOBILE) {
						$returnList[$x]['FeedImage'] = $returnList[$x]['FeedThumb'];
					}
					
					
					$returnList[$x]['FeedItemDesc'] = strip_tags($returnList[$x]['FeedItem']['ArticleText']);
					$returnList[$x]['FeedItemDesc'] = substr($returnList[$x]['FeedItemDesc'],0,440);
				break;
				case 'LISTING':
					$returnList[$x]['FeedItem'] = $listing->getInfoAll($row['SearchListingID']);
					$returnList[$x]['FeedItemURL'] = $returnList[$x]['FeedItem']['ListingURL'];
					$returnList[$x]['FeedItemTitle'] = $returnList[$x]['FeedItem']['ListingTitle'];
					$returnList[$x]['FeedImage'] = $returnList[$x]['FeedItem']['FeedImage'];
					
					$userDetails = $user->getInfoAll($returnList[$x]['FeedItem']['UserID']);
					
					$returnList[$x]['AuthorURL'] = $userDetails['AuthorURL'];
					$returnList[$x]['AuthorName'] = $userDetails['FirstName'].' '.$userDetails['LastName'];
					$returnList[$x]['AuthorImage'] = $userDetails['ImageURL'];
					
					$returnList[$x]['FeedThumb'] = $returnList[$x]['FeedItem']['FeedImage'];
					
					$tempThumb = $returnList[$x]['FeedImage'];
					if (strpos($tempThumb, 'search/listings/')) {
						$tempThumb = str_ireplace('search/listings/', 'search/listings/tn/', $tempThumb);
						if (file_exists(THEFULLPATH.'html/'.$tempThumb)) {
							$returnList[$x]['FeedThumb'] = $tempThumb;
						} else {
							clearstatcache();
							// convert file
							makeSEOThumbnail(THEFULLPATH.'html/'.$returnList[$x]['FeedImage'], THEFULLPATH.'html/'.$tempThumb, 300, 400, 60);
							
							// check again
							if (file_exists(THEFULLPATH.'html/'.$tempThumb)) {
								// assign if successfull
								$returnList[$x]['FeedThumb'] = $tempThumb;
							}	
						}
					}
					
					if (USER_MOBILE) {
						$returnList[$x]['FeedImage'] = $returnList[$x]['FeedThumb'];
					}
					
					$returnList[$x]['FeedItemDesc'] = strip_tags($returnList[$x]['FeedItem']['ListingDesc']);
					$returnList[$x]['FeedItemDesc'] = substr($returnList[$x]['FeedItemDesc'],0,440);
					
				break;
				case 'TESTIMONIAL':
					$returnList[$x]['FeedItem'] = $testimonial->getInfoAll($row['TestimonialID']);
					
					
					
					$listingDetails = $listing->getInfoAll($returnList[$x]['FeedItem']['SearchListingID']);
					$returnList[$x]['FeedItemURL'] = str_ireplace('LandingPage', 'Testimonials', $listingDetails['ListingURL']);
					$returnList[$x]['FeedItemTitle'] = '';
					$returnList[$x]['AuthorName'] = $returnList[$x]['FeedItem']['TestimonialSubject'];
					$returnList[$x]['FeedImage'] = $returnList[$x]['FeedItem']['FeedImage'];
					$returnList[$x]['FeedThumb'] = $returnList[$x]['FeedItem']['FeedImage'];
					$returnList[$x]['FeedItemDesc'] = $returnList[$x]['FeedItem']['TestimonialText'];
				break;
				case 'TOPIC':
					$returnList[$x]['FeedItem'] = $topic->getInfoAll($row['SearchTopicID']);
					
					$userDetails = $user->getInfoAll($returnList[$x]['FeedItem']['UserID']);
					
					$returnList[$x]['AuthorURL'] = $userDetails['AuthorURL'];
					$returnList[$x]['AuthorName'] = $userDetails['FirstName'].' '.$userDetails['LastName'];
					$returnList[$x]['AuthorImage'] = $userDetails['ImageURL'];
					
					$returnList[$x]['FeedItemURL'] = THEFULLURL.'SearchResult/q/'.str_ireplace(' ', '-', $returnList[$x]['FeedItem']['TopicName']);
					$returnList[$x]['FeedItemTitle'] = $returnList[$x]['FeedItem']['TopicName'];
					$returnList[$x]['FeedImage'] = $returnList[$x]['FeedItem']['FeedImage'];
					$returnList[$x]['FeedThumb'] = $returnList[$x]['FeedItem']['FeedImage'];
					$returnList[$x]['FeedItemDesc'] = strip_tags($returnList[$x]['FeedItem']['TopicDesc']);
					$returnList[$x]['FeedItemDesc'] = substr($returnList[$x]['FeedItemDesc'],0,440);
				break;
			}
			$x++;
		}
		
		return $returnList;
	
	}
	
	public function getListByItem($articleID,$listingID,$testimonialID,$topicID) {
		
		$results = TblfeedlistingsQuery::create()
			->filterBySearchArticleID($articleID)
			->filterBySearchListingID($listingID)
			->filterByTestimonialID($testimonialID)
			->filterBySearchTopicID($topicID)
			->setFormatter('PropelArrayFormatter')
			->find();
			
		$feedList = array();
		$x = 0;
		
		$feed = Yunk::getModel('FeedData');
			
		foreach ($results as $item) {
			$feedList[$x] = $item;
			$feedList[$x]['Feed'] = $feed->getInfoAll($item['FeedID']);
			$x++;
		}
		
		return $feedList;
	
	}
	
	public function removeItem($itemID) {
		TblfeedlistingsQuery::create()
		  ->filterByFeedListingID($itemID)
		  ->delete();
		
		return 1;
	}
	
	
	/********************************************************
	****************** End feed Methods *********************
	*********************************************************/
	
}
?>