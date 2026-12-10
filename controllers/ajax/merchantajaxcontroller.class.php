<?php

class MerchantAjaxController extends YunkAjaxController 
{

	protected $gateway;
	protected $merchant;
	protected $productMerchant;
	protected $merchantRating;
	protected $merchantOwner;
	protected $product;
	protected $invoice;

	public function __construct() {
	
		// get model
		$this->gateway = Yunk::getModel('GatewayData');
		$this->merchant = Yunk::getModel('MerchantData');
		$this->productMerchant = Yunk::getModel('ProductMerchantData');
		$this->merchantRating = Yunk::getModel('MerchantRatingData');
		$this->merchantOwner = Yunk::getModel('MerchantOwnerData');
		$this->product = Yunk::getModel('ProductData');
		$this->invoice = Yunk::getModel('ClientInvoiceData');

	}

	public function add() {
	
		// add the merchant account
		$merchantID = $this->merchant->addMerchant(Yunk::getPostVar('MerchantName'),Yunk::getPostVar('GatewayID'),Yunk::getPostVar('OwnerID'),Yunk::getPostVar('LimitAmount'),Yunk::getPostVar('Buffer'));

		// get info
		$merchantDetails = $this->merchant->getInfoAll($merchantID);
		$merchantProductList = $this->productMerchant->getMerchantProductList($merchantID);
		$ratingList = $this->merchantRating->getMerchantRatingList();
		$gatewayList = $this->gateway->getGatewayList();
		$merchantOwnerDetails = $this->merchantOwner->getInfoAll($merchantDetails['OwnerID']);
		$productList = $this->product->getProductList();
		
		// assign template variables
		$this->arguments['merchantDetails'] = $merchantDetails;
		$this->arguments['merchantProductList'] = $merchantProductList;
		$this->arguments['gatewayList'] = $gatewayList;
		$this->arguments['ratingList'] = $ratingList;
		$this->arguments['merchantOwnerDetails'] = $merchantOwnerDetails;
		$this->arguments['chargedAmount'] = 0;
		$this->arguments['refundAmount'] = 0;
		$this->arguments['chargebackAmount'] = 0;
		$this->arguments['productList'] = $productList;
		
		// set the template
		$this->template = "/core/back/viewmerchant.tpl";
		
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
		echo $this->merchant->setInfoArray($updateArray,Yunk::getPostVar('MerchantID'));
		
	}
		
	public function search() {
	
		// do the search
		$merchantList = $this->merchant->getMerchantListByOwner(Yunk::getPostVar('OwnerID'));
		$ratingList = $this->merchantRating->getMerchantRatingList();
		$gatewayList = $this->gateway->getGatewayList();
		$merchantOwnerDetails = $this->merchantOwner->getInfoAll(Yunk::getPostVar('OwnerID'));
		
		// assign search results to template variable
		$this->arguments['merchantList'] = $merchantList;
		$this->arguments['gatewayList'] = $gatewayList;
		$this->arguments['ratingList'] = $ratingList;
		$this->arguments['merchantOwnerDetails'] = $merchantOwnerDetails;

		// set the template
		$this->template = "/core/back/viewmerchantlist.tpl";
		
		// display the template
		Yunk::displayView($this->template,$this->arguments);
		
	}
	
	public function view() {
	
		// get info
		$merchantDetails = $this->merchant->getInfoAll(Yunk::getPostVar('MerchantID'));
		$merchantProductList = $this->productMerchant->getMerchantProductList(Yunk::getPostVar('MerchantID'));
		$ratingList = $this->merchantRating->getMerchantRatingList();
		$gatewayList = $this->gateway->getGatewayList();
		$merchantOwnerDetails = $this->merchantOwner->getInfoAll($merchantDetails['OwnerID']);
		$chargedAmount = $this->invoice->getMerchantInvoiceAmount(Yunk::getPostVar('MerchantID'));
		$refundAmount = $this->invoice->getMerchantInvoiceRefundAmount(Yunk::getPostVar('MerchantID'),1);
		$chargebackAmount = $this->invoice->getMerchantInvoiceChargeBackAmount(Yunk::getPostVar('MerchantID'),1);
		$productList = $this->product->getProductList();
		
		// assign template variables
		$this->arguments['merchantDetails'] = $merchantDetails;
		$this->arguments['merchantProductList'] = $merchantProductList;
		$this->arguments['gatewayList'] = $gatewayList;
		$this->arguments['ratingList'] = $ratingList;
		$this->arguments['merchantOwnerDetails'] = $merchantOwnerDetails;
		$this->arguments['chargedAmount'] = $chargedAmount;
		$this->arguments['refundAmount'] = $refundAmount;
		$this->arguments['chargebackAmount'] = $chargebackAmount;
		$this->arguments['productList'] = $productList;
		
		// set the template
		$this->template = "/core/back/viewmerchant.tpl";
		
		// display the template
		Yunk::displayView($this->template,$this->arguments);
	
	}
	
}

?>