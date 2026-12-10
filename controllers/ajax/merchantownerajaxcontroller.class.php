<?php

class MerchantOwnerAjaxController extends YunkAjaxController 
{

	protected $gateway;
	protected $merchant;
	protected $merchantRating;
	protected $merchantOwner;

	public function __construct() {
	
		// get model
		$this->gateway = Yunk::getModel('GatewayData');
		$this->merchant = Yunk::getModel('MerchantData');
		$this->merchantRating = Yunk::getModel('MerchantRatingData');
		$this->merchantOwner = Yunk::getModel('MerchantOwnerData');

	}

	public function add() {
	
		// add the merchant owner 
		$merchantOwnerID = $this->merchantOwner->addMerchantOwner(Yunk::getPostVar('FirstName'),Yunk::getPostVar('LastName'),Yunk::getPostVar('EmailAddress'));
		
		// get merchant owner information
		$merchantOwnerDetails = $this->merchantOwner->getInfoAll($merchantOwnerID);
		$merchantList = $this->merchant->getMerchantListByOwner($merchantOwnerID);
		$ratingList = $this->merchantRating->getMerchantRatingList();
		$gatewayList = $this->gateway->getGatewayList();

		// assign client info to template variable
		$this->arguments['merchantOwnerDetails'] = $merchantOwnerDetails;
		$this->arguments['merchantList'] = $merchantList;
		$this->arguments['ratingList'] = $ratingList;
		$this->arguments['gatewayList'] = $gatewayList;

		// set the template
		$this->template = "/core/back/viewmerchantowner.tpl";
		
		// display the template
		Yunk::displayView($this->template,$this->arguments);
	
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
		echo $this->merchantOwner->setInfoArray($updateArray,Yunk::getPostVar('MerchantOwnerID'));
		
	}
		
	public function search() {
	
		// do the search
		$merchantOwnerList = $this->merchantOwner->searchMerchantOwnerList(Yunk::getPostVar('SearchVal'),Yunk::getPostVar('SearchBy'));
		$ratingList = $this->merchantRating->getMerchantRatingList();
		
		// assign search results to template variable
		$this->arguments['merchantOwnerList'] = $merchantOwnerList;
		$this->arguments['ratingList'] = $ratingList;

		// set the template
		$this->template = "/core/back/viewmerchantownerlist.tpl";
		
		// display the template
		Yunk::displayView($this->template,$this->arguments);
		
	}
	
	public function view() {
	
		// get merchant owner information
		$merchantOwnerDetails = $this->merchantOwner->getInfoAll(Yunk::getPostVar('MerchantOwnerID'));
		$merchantList = $this->merchant->getMerchantListByOwner(Yunk::getPostVar('MerchantOwnerID'));
		$ratingList = $this->merchantRating->getMerchantRatingList();
		$gatewayList = $this->gateway->getGatewayList();

		// assign client info to template variable
		$this->arguments['merchantOwnerDetails'] = $merchantOwnerDetails;
		$this->arguments['merchantList'] = $merchantList;
		$this->arguments['ratingList'] = $ratingList;
		$this->arguments['gatewayList'] = $gatewayList;

		// set the template
		$this->template = "/core/back/viewmerchantowner.tpl";
		
		// display the template
		Yunk::displayView($this->template,$this->arguments);
	
	}
	
	public function viewadd() {
	
		// set the template
		$this->template = "/core/back/viewmerchantowneradd.tpl";
		
		// display the template
		Yunk::displayView($this->template,$this->arguments);
	
	}
	
}

?>