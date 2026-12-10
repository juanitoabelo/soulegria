<?php

class SearchListingTestimonialData extends YunkData
{	
	/*********************************************************
	**************Start Abstract Methods**********************
	**********************************************************/
	
	/* Get a piece of data from a record */
	public function getInfo($fieldName,$rowID) {
		$row = TblsearchlistingtestimonialQuery::create()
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
		$row = TblsearchlistingtestimonialQuery::create()
			->setFormatter('PropelArrayFormatter')
			->findPK($rowID);
		return $row;
	}
	
	/* Set a piece of data for a record */
	public function setInfo($fieldName,$fieldValue,$rowID) {
		TblsearchlistingtestimonialQuery::create()
		  ->filterByTestimonialID($rowID)
		  ->update(array($fieldName => $fieldValue));
		  
		return 1;	
	}
	
	/* set multiple values for a record */
	public function setInfoArray($data,$rowID) {
		TblsearchlistingtestimonialQuery::create()
		  ->filterByTestimonialID($rowID)
		  ->update($data);
		  
		return 1;
	}

	/********************************************************
	*************** End Abstract Methods ********************
	*********************************************************/
	
	/*********************************************************
	***************Start Testimonial Methods******************
	**********************************************************/
	
	/* Add  */
	public function add($listingID,$subject,$text,$date) {
		
		$Tblsearchlistingtestimonial = new Tblsearchlistingtestimonial();
			$Tblsearchlistingtestimonial->setSearchListingID($listingID);
			$Tblsearchlistingtestimonial->setTestimonialSubject($subject);
			$Tblsearchlistingtestimonial->setTestimonialText($text);
			$Tblsearchlistingtestimonial->setTestimonialDate($date);
			$Tblsearchlistingtestimonial->save();
			
		$testimonialID = $Tblsearchlistingtestimonial->getTestimonialID();
		
		return $testimonialID;
	}
	
	public function getTestimonialByListing($listingID) {
		
		$row = TblsearchlistingtestimonialQuery::create()
			->filterBySearchListingID($listingID)
			->setFormatter('PropelArrayFormatter')
			->find();
			
		return $row;
	
	}
	
	public function getTestimonialPending() {
		
		$row = TblsearchlistingtestimonialQuery::create()
			->filterByIsApproved(0)
			->filterByIsRejected(0)
			->setFormatter('PropelArrayFormatter')
			->find();
			
		return $row;
	
	}
	
	public function getTestimonialSearch($search) {
		
		$row = TblsearchlistingtestimonialQuery::create()
			->filterByTestimonialSubject($search.'%')
			->setFormatter('PropelArrayFormatter')
			->find();
			
		return $row;
	
	}
	
	public function getLast3Testimonials() {
		
		$results = TblsearchlistingtestimonialQuery::create()
			->filterByIsApproved(1)
			->orderByTestimonialID('desc')
			->setFormatter('PropelArrayFormatter')
			->limit(3)
			->offset(0)
			->find();
			
		$searchListing = Yunk::getModel('SearchListingData');
			
		$returnList = array();
		$x = 0;
			
		foreach ($results as $row) {
			$returnList[$x] = $row;
			$returnList[$x]['ListingDetail'] = $searchListing->getInfoAll($row['SearchListingID']);
			$returnList[$x]['key'] = $x;
			$returnList[$x]['FeedItemURL'] = str_ireplace('LandingPage', 'Testimonials', $returnList[$x]['ListingDetail']["ListingURL"]);
			$x++;
		}
			
		return $returnList;
	
	}
	
	
	/********************************************************
	**************** End Testimonial Methods ****************
	*********************************************************/
	
}
?>