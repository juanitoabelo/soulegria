<?php

class MerchantRatingData extends YunkData
{	
	
	/*********************************************************
	**************Start Abstract Methods**********************
	**********************************************************/
	
	/* Get a piece of data from a merchant rating */
	public function getInfo($fieldName,$rowID) {
		$row = TblmerchantratingQuery::create()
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
	
	/* Get a piece of data from a merchant rating */
	public function getInfoAll($rowID) {
		$row = TblmerchantratingQuery::create()
			->setFormatter('PropelArrayFormatter')
			->findPK($rowID);
		return $row;
	}
	
	/* Set a piece of data for a merchant rating */
	public function setInfo($fieldName,$fieldValue,$rowID) {
		TblmerchantratingQuery::create()
		  ->filterByMerchantRatingID($rowID)
		  ->update(array($fieldName => map_entities($fieldValue)));
		  
		return 1;	
	}
	
	/* set multiple values for a merchant rating */
	public function setInfoArray($data,$rowID) {
		TblmerchantratingQuery::create()
		  ->filterByMerchantRatingID($rowID)
		  ->update(array_map('map_entities',$data));
		  
		return 1;
	}

	/********************************************************
	*************** End Abstract Methods ********************
	*********************************************************/
	
	/*********************************************************
	**************Start Merchant Rating Methods***************
	**********************************************************/
	
	/* Get Merchant Rating List */
	public function getMerchantRatingList() {
		// run the query
		$merchantRatingList = TblmerchantratingQuery::create()
			->setFormatter('PropelArrayFormatter')
			->find();
		
		return $merchantRatingList;
	}
	
	/* add merchant rating */
	public function addMerchantRating($ratingName,$loadPercent) {
			
		// create merchant rating record
		$Tblmerchantrating = new Tblmerchantratings();
			$Tblmerchantrating->setRatingName(map_entities($ratingName));
			$Tblmerchantrating->setLoadPercent($loadPercent);
			$Tblmerchantrating->save();
			
		// fetch and return new merchantratingid
		return $Tblmerchantrating->getMerchantRatingID();

	}

	/********************************************************
	*************** End Merchant Rating Methods *************
	*********************************************************/
	
}
?>