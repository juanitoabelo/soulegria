<?php

class MerchantRatingAjaxController extends YunkAjaxController 
{

	protected $merchantRating;

	public function __construct() {
	
		// get model
		$this->merchantRating = Yunk::getModel('MerchantRatingData');
		
	}

	public function add() {
	
		// add the merchant rating
		$merchantRatingID = $this->merchantRating->addMerchantRating(Yunk::getPostVar('RatingName'),Yunk::getPostVar('LoadPercent'));
		
		// return merchant owner rating id
		echo $merchantRatingID;
	
	}
	
	public function edit() {
		
		$thePost = Yunk::getPost();
	
		// build update array based on post variables passed
		$updateArray = array();
		
		if ($thePost != NOTSET) {
			foreach ($thePost as $myKey => $myValue) {
				if (substr($myKey,0,4) == 'Edit') {
					$updateArray[substr($myKey,4)] = $myValue;	
				}
			}
		}
	
		// send array to object
		echo $this->merchantRating->setInfoArray($updateArray,Yunk::getPostVar('MerchantRatingID'));
		
	}
		
	public function search() {
	
		// do the search
		$merchantRatingList = $this->merchantRating->getMerchantRatingList();
		
		// assign search results to template variable
		$this->arguments['merchantRatingList'] = $merchantRatingList;
		
		// set the template
		$this->template = "/core/back/viewmerchantratinglist.tpl";
		
		// display the template
		Yunk::displayView($this->template,$this->arguments);
		
	}
	
}

?>