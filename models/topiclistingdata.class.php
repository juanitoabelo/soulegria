<?php	 	

class TopicListingData extends YunkData
{	
	/*********************************************************
	**************Start Abstract Methods**********************
	**********************************************************/
	
	/* Get a piece of data from a record */
	public function getInfo($fieldName,$rowID) {
		$row = TbltopiclistingsQuery::create()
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
		$row = TbltopiclistingsQuery::create()
			->setFormatter('PropelArrayFormatter')
			->findPK($rowID);
		return $row;
	}
	
	/* Set a piece of data for a record */
	public function setInfo($fieldName,$fieldValue,$rowID) {
		TbltopiclistingsQuery::create()
		  ->filterByTopicListingID($rowID)
		  ->update(array($fieldName => $fieldValue));
		  
		return 1;	
	}
	
	/* set multiple values for a record */
	public function setInfoArray($data,$rowID) {
		TbltopiclistingsQuery::create()
		  ->filterByTopicListingID($rowID)
		  ->update($data);
		  
		return 1;
	}

	/********************************************************
	*************** End Abstract Methods ********************
	*********************************************************/
	
	/*********************************************************
	*****************Start topic Methods**********************
	**********************************************************/
	
	/* Add topic */
	public function addTopic($toTopicID,$articleID,$listingID,$testimonialID,$topicID,$listingType) {
	
		$mysqlNow = $this->myDate->formatFromString(FMT_DATEMYSQL,'now');
		
		$Tbltopiclistings = new Tbltopiclistings();
			$Tbltopiclistings->setTopicID($toTopicID);
			$Tbltopiclistings->setSearchArticleID($articleID);
			$Tbltopiclistings->setSearchListingID($listingID);
			$Tbltopiclistings->setTestimonialID($testimonialID);
			$Tbltopiclistings->setSearchTopicID($topicID);
			$Tbltopiclistings->setListingType($listingType);
			$Tbltopiclistings->setCreatedDate($mysqlNow);
			$Tbltopiclistings->save();
			
		$topicListingID = $Tbltopiclistings->getTopicListingID();
		
		return $topicListingID;
	}
	
	public function addTopicGroup($toTopicGroupID,$articleID,$listingID,$testimonialID,$topicID,$listingType) {
	
		$mysqlNow = $this->myDate->formatFromString(FMT_DATEMYSQL,'now');
		
		$Tbltopiclistings = new Tbltopiclistings();
			$Tbltopiclistings->setTopicGroupID($toTopicGroupID);
			$Tbltopiclistings->setSearchArticleID($articleID);
			$Tbltopiclistings->setSearchListingID($listingID);
			$Tbltopiclistings->setTestimonialID($testimonialID);
			$Tbltopiclistings->setSearchTopicID($topicID);
			$Tbltopiclistings->setListingType($listingType);
			$Tbltopiclistings->setCreatedDate($mysqlNow);
			$Tbltopiclistings->save();
			
		$topicListingID = $Tbltopiclistings->getTopicListingID();
		
		return $topicListingID;
	}
	
	// get list of topic listings 
	public function getListByType($type,$limit,$offset) {
		
		$results = TbltopiclistingsQuery::create()
			->filterByListingType($type)
			->setFormatter('PropelArrayFormatter')
			->limit($limit)
			->offset($offset)
			->find();
		
		return $results;
	
	}
	
	public function getListByTopic($topicID,$limit,$offset) {
		
		$results = TbltopiclistingsQuery::create()
			->filterByTopicID($topicID)
			->orderByTopicListingID('desc')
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
			
			switch ($row['ListingType']) {
				case 'ARTICLE':
					
				break;
				case 'LISTING':
					$returnList[$x] = $listing->getInfoAll($row['SearchListingID']);
					
				break;
				case 'TESTIMONIAL':
					
				break;
				case 'TOPIC':
					
				break;
			}
			$x++;
		}
		
		return $returnList;
	
	}
	
	public function getListByTopicGroup($topicGroupID,$limit,$offset) {
		
		$results = TbltopiclistingsQuery::create()
			->filterByTopicGroupID($topicGroupID)
			->orderByTopicListingID('desc')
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
							makeSEOThumbnail(THEFULLPATH.'html/'.$returnList[$x]['FeedImage'], THEFULLPATH.'html/'.$tempThumb, 200, 400, 60);
							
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
					
					$returnList[$x]['FeedThumb'] = $returnList[$x]['FeedItem']['FeedImage'];
					
					$tempThumb = $returnList[$x]['FeedImage'];
					if (strpos($tempThumb, 'search/listings/')) {
						$tempThumb = str_ireplace('search/listings/', 'search/listings/tn/', $tempThumb);
						if (file_exists(THEFULLPATH.'html/'.$tempThumb)) {
							$returnList[$x]['FeedThumb'] = $tempThumb;
						} else {
							// convert file
							makeSEOThumbnail(THEFULLPATH.'html/'.$returnList[$x]['FeedImage'], THEFULLPATH.'html/'.$tempThumb, 200, 400, 60);
							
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
	
	public function getListByTopicAndRegionRandom($topicID,$regionID,$limit) {
		// is it state or city level?
		// query based upon city/state or just state combination
		$con = Propel::getConnection('zyndio');
		if ($regionID) {
	  		$sql = "SELECT DISTINCTROW tblSearchListing.* FROM tblFeedListings INNER JOIN tblSearchListing ON tblSearchListing.SearchListingID = tblTopicListings.SearchListingID INNER JOIN tblSearchListingRegion ON tblSearchListing.SearchListingID=tblSearchListingRegion.SearchListingID WHERE tblTopicListings.TopicID = :TopicID AND tblSearchListingRegion.RegionID = :RegionID ORDER BY tblSearchListing.IsPremium DESC LIMIT 0,".$limit;
	  		$stmt = $con->prepare($sql);
	  		$res = $stmt->execute(array(':TopicID' => $topicID, ':RegionID' => $regionID));
  		} else {
	  		$sql = "SELECT DISTINCTROW tblSearchListing.* FROM tblTopicListings INNER JOIN tblSearchListing ON tblSearchListing.SearchListingID = tblTopicListings.SearchListingID WHERE tblTopicListings.TopicID = :TopicID ORDER BY tblSearchListing.IsPremium DESC LIMIT 0,".$limit;
	  		$stmt = $con->prepare($sql);
	  		$res = $stmt->execute(array(':TopicID' => $topicID));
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
							makeSEOThumbnail(THEFULLPATH.'html/'.$returnList[$x]['FeedImage'], THEFULLPATH.'html/'.$tempThumb, 200, 400, 60);
							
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
							makeSEOThumbnail(THEFULLPATH.'html/'.$returnList[$x]['FeedImage'], THEFULLPATH.'html/'.$tempThumb, 200, 400, 60);
							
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
			$tmp = $this->getListByTopicRandom($topicID,$diff,0);
			foreach ($tmp as $row) {
				$returnList[$x] = $row;
				$returnList[$x]['FeedQuote'] = '';
				$returnList[$x]['AuthorName'] = '';
				$returnList[$x]['AuthorURL'] = '';
				$returnList[$x]['AuthorImage'] = '';
				$returnList[$x]['BGC'] = '#FFFFFF';
				
				$returnList[$x]['FeedItem'] = $row['FeedItem'];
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
	
	public function getListByTopicGroupAndRegionRandom($topicGroupID,$regionID,$limit) {
		// is it state or city level?
		// query based upon city/state or just state combination
		$con = Propel::getConnection('zyndio');
		if ($regionID) {
	  		$sql = "SELECT DISTINCTROW tblSearchListing.* FROM tblFeedListings INNER JOIN tblSearchListing ON tblSearchListing.SearchListingID = tblTopicListings.SearchListingID INNER JOIN tblSearchListingRegion ON tblSearchListing.SearchListingID=tblSearchListingRegion.SearchListingID WHERE tblTopicListings.TopicGroupID = :TopicID AND tblSearchListingRegion.RegionID = :RegionID ORDER BY tblSearchListing.IsPremium DESC LIMIT 0,".$limit;
	  		$stmt = $con->prepare($sql);
	  		$res = $stmt->execute(array(':TopicID' => $topicGroupID, ':RegionID' => $regionID));
  		} else {
	  		$sql = "SELECT DISTINCTROW tblSearchListing.* FROM tblTopicListings INNER JOIN tblSearchListing ON tblSearchListing.SearchListingID = tblTopicListings.SearchListingID WHERE tblTopicListings.TopicGroupID = :TopicID ORDER BY tblSearchListing.IsPremium DESC LIMIT 0,".$limit;
	  		$stmt = $con->prepare($sql);
	  		$res = $stmt->execute(array(':TopicID' => $topicGroupID));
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
							makeSEOThumbnail(THEFULLPATH.'html/'.$returnList[$x]['FeedImage'], THEFULLPATH.'html/'.$tempThumb, 200, 400, 60);
							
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
							makeSEOThumbnail(THEFULLPATH.'html/'.$returnList[$x]['FeedImage'], THEFULLPATH.'html/'.$tempThumb, 200, 400, 60);
							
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
		/*if (count($returnList) < $limit) {
			$diff = $limit - count($returnList);
			$tmp = $this->getListByTopicGroupRandom($topicGroupID,$diff,0);
			foreach ($tmp as $row) {
				$returnList[$x] = $row;
				$returnList[$x]['FeedQuote'] = '';
				$returnList[$x]['AuthorName'] = '';
				$returnList[$x]['AuthorURL'] = '';
				$returnList[$x]['AuthorImage'] = '';
				$returnList[$x]['BGC'] = '#FFFFFF';
				
				$returnList[$x]['FeedItem'] = $row['FeedItem'];
				$returnList[$x]['FeedItemURL'] = $row['FeedItemURL'];
				$returnList[$x]['FeedItemTitle'] = $row['FeedItemTitle'];
				$returnList[$x]['FeedImage'] =$row['FeedImage'];
				$returnList[$x]['FeedThumb'] = $row['FeedThumb'];
				$returnList[$x]['FeedItemDesc'] = $row['FeedItemDesc'];
					
				$x++;
			}
		}*/
		
		// return the results
		return $returnList;	
	}
	
	public function getListByTopicAndRegionRandomOnly($topicID,$regionID,$limit) {
		// is it state or city level?
		// query based upon city/state or just state combination
		$con = Propel::getConnection('zyndio');
		
		
		$returnList = array();
		$x = 0;
		
		// pull the difference from straight random
		if (count($returnList) < $limit) {
			$diff = $limit - count($returnList);
			$tmp = $this->getListByTopicRandom($topicID,$diff,0);
			foreach ($tmp as $row) {
				$returnList[$x] = $row;
				$returnList[$x]['FeedQuote'] = '';
				$returnList[$x]['AuthorName'] = '';
				$returnList[$x]['AuthorURL'] = '';
				$returnList[$x]['AuthorImage'] = '';
				$returnList[$x]['BGC'] = '#FFFFFF';
				
				$returnList[$x]['FeedItem'] = $row['FeedItem'];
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
	
	public function getListByTopicGroupAndRegionRandomOnly($topicGroupID,$regionID,$limit) {
		// is it state or city level?
		// query based upon city/state or just state combination
		$con = Propel::getConnection('zyndio');
		
		
		$returnList = array();
		$x = 0;
		
		// pull the difference from straight random
		if (count($returnList) < $limit) {
			$diff = $limit - count($returnList);
			$tmp = $this->getListByTopicGroupRandom($topicGroupID,$diff,0);
			foreach ($tmp as $row) {
				$returnList[$x] = $row;
				$returnList[$x]['FeedQuote'] = '';
				$returnList[$x]['AuthorName'] = '';
				$returnList[$x]['AuthorURL'] = '';
				$returnList[$x]['AuthorImage'] = '';
				$returnList[$x]['BGC'] = '#FFFFFF';
				
				$returnList[$x]['FeedItem'] = $row['FeedItem'];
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
	
	public function getListByTopicRandom($topicID,$limit,$offset) {
		
		$results = TbltopiclistingsQuery::create()
			->filterByTopicID($topicID)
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
							makeSEOThumbnail(THEFULLPATH.'html/'.$returnList[$x]['FeedImage'], THEFULLPATH.'html/'.$tempThumb, 200, 400, 60);
							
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
					
					$returnList[$x]['FeedThumb'] = $returnList[$x]['FeedItem']['FeedImage'];
					
					$tempThumb = $returnList[$x]['FeedImage'];
					if (strpos($tempThumb, 'search/listings/')) {
						$tempThumb = str_ireplace('search/listings/', 'search/listings/tn/', $tempThumb);
						if (file_exists(THEFULLPATH.'html/'.$tempThumb)) {
							$returnList[$x]['FeedThumb'] = $tempThumb;
						} else {
							clearstatcache();
							// convert file
							makeSEOThumbnail(THEFULLPATH.'html/'.$returnList[$x]['FeedImage'], THEFULLPATH.'html/'.$tempThumb, 200, 400, 60);
							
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
	
	public function getListByTopicGroupRandom($topicGroupID,$limit,$offset) {
		
		$results = TbltopiclistingsQuery::create()
			->filterByTopicGroupID($topicGroupID)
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
							makeSEOThumbnail(THEFULLPATH.'html/'.$returnList[$x]['FeedImage'], THEFULLPATH.'html/'.$tempThumb, 200, 400, 60);
							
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
					
					$returnList[$x]['FeedThumb'] = $returnList[$x]['FeedItem']['FeedImage'];
					
					$tempThumb = $returnList[$x]['FeedImage'];
					if (strpos($tempThumb, 'search/listings/')) {
						$tempThumb = str_ireplace('search/listings/', 'search/listings/tn/', $tempThumb);
						if (file_exists(THEFULLPATH.'html/'.$tempThumb)) {
							$returnList[$x]['FeedThumb'] = $tempThumb;
						} else {
							clearstatcache();
							// convert file
							makeSEOThumbnail(THEFULLPATH.'html/'.$returnList[$x]['FeedImage'], THEFULLPATH.'html/'.$tempThumb, 200, 400, 60);
							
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
		
		$results = TbltopiclistingsQuery::create()
			->filterBySearchArticleID($articleID)
			->filterBySearchListingID($listingID)
			->filterByTestimonialID($testimonialID)
			->filterBySearchTopicID($topicID)
			->setFormatter('PropelArrayFormatter')
			->find();
			
		$feedList = array();
		$x = 0;
		
		$topic = Yunk::getModel('SearchTopicData');
		$topicGroup = Yunk::getModel('SearchTopicGroupData');
			
		foreach ($results as $item) {
			$feedList[$x] = $item;
			$feedList[$x]['Topic'] = $topic->getInfoAll($item['TopicID']);
			$feedList[$x]['TopicGroup'] = $topicGroup->getInfoAll($item['TopicGroupID']);
			$x++;
		}
		
		return $feedList;
	
	}
	
	public function removeItem($itemID) {
		TbltopiclistingsQuery::create()
		  ->filterByTopicListingID($itemID)
		  ->delete();
		
		return 1;
	}
	
	
	/********************************************************
	****************** End topic Methods ********************
	*********************************************************/
	
}
?>