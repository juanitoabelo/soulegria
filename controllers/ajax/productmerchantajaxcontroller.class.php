<?php

class ProductMerchantAjaxController extends YunkAjaxController 
{

	protected $product;
	protected $productMerchant;
	protected $productService;
	protected $campaign;
	protected $company;
	protected $merchant;
	protected $merchantRating;
	protected $gateway;
	protected $merchantOwner;
	protected $invoice;

	public function __construct() {
	
		// get model
		$this->product = Yunk::getModel('ProductData');
		$this->productMerchant = Yunk::getModel('ProductMerchantData');
		$this->productService = Yunk::getModel('ProductServiceData');
		$this->campaign = Yunk::getModel('CampaignData');
		$this->company = Yunk::getModel('CompanyData');
		$this->merchant = Yunk::getModel('MerchantData');
		$this->merchantRating = Yunk::getModel('MerchantRatingData');
		$this->gateway = Yunk::getModel('GatewayData');
		$this->merchantOwner = Yunk::getModel('MerchantOwnerData');
		$this->invoice = Yunk::getModel('ClientInvoiceData');
		
	}

	public function add() {
	
		// add the product merchant
		$productMerchantID = $this->productMerchant->addProductMerchant(Yunk::getPostVar('ProductID'),Yunk::getPostVar('MerchantID'));
		
		// get product information
		$productDetails = $this->product->getInfoAll(Yunk::getPostVar('ProductID'));
		$productMerchantList = $this->productMerchant->getProductMerchantList(Yunk::getPostVar('ProductID'));
		$productServiceList = $this->productService->getProductServiceList(Yunk::getPostVar('ProductID'));
		$campaignList = $this->campaign->getCampaignListByProduct(Yunk::getPostVar('ProductID'));
		$companyList = $this->company->getCompanyList();
		$merchantList = $this->merchant->getMerchantList();
		$ratingList = $this->merchantRating->getMerchantRatingList();
		
		// assign product info to template variable
		$this->arguments['productDetails'] = $productDetails;
		$this->arguments['productMerchantList'] = $productMerchantList;
		$this->arguments['productServiceList'] = $productServiceList;
		$this->arguments['campaignList'] = $campaignList;
		$this->arguments['companyList'] = $companyList;
		$this->arguments['merchantList'] = $merchantList;
		$this->arguments['ratingList'] = $ratingList;

		// set the template
		$this->template = "/core/back/viewproduct.tpl";
		
		// display the template
		Yunk::displayView($this->template,$this->arguments);
	
	}
	
	public function addproduct() {
	
		// add the product merchant
		$productMerchantID = $this->productMerchant->addProductMerchant(Yunk::getPostVar('ProductID'),Yunk::getPostVar('MerchantID'));
		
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
		echo $this->productMerchant->setInfoArray($updateArray,Yunk::getPostVar('ProductMerchantID'));
		
	}
	
	public function remove() {
	
		$this->productMerchant->removeProductMerchant(Yunk::getPostVar('ProductMerchantID'));
		
		// get product information
		$productDetails = $this->product->getInfoAll(Yunk::getPostVar('ProductID'));
		$productMerchantList = $this->productMerchant->getProductMerchantList(Yunk::getPostVar('ProductID'));
		$productServiceList = $this->productService->getProductServiceList(Yunk::getPostVar('ProductID'));
		$campaignList = $this->campaign->getCampaignListByProduct(Yunk::getPostVar('ProductID'));
		$companyList = $this->company->getCompanyList();
		$merchantList = $this->merchant->getMerchantList();
		$ratingList = $this->merchantRating->getMerchantRatingList();
		
		// assign product info to template variable
		$this->arguments['productDetails'] = $productDetails;
		$this->arguments['productMerchantList'] = $productMerchantList;
		$this->arguments['productServiceList'] = $productServiceList;
		$this->arguments['campaignList'] = $campaignList;
		$this->arguments['companyList'] = $companyList;
		$this->arguments['merchantList'] = $merchantList;
		$this->arguments['ratingList'] = $ratingList;
		
		// set the template
		$this->template = "/core/back/viewproduct.tpl";
		
		// display the template
		Yunk::displayView($this->template,$this->arguments);
	
	}
	
	public function removeproduct() {
	
		$this->productMerchant->removeProductMerchant(Yunk::getPostVar('ProductMerchantID'));
		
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
		
	public function search() {
	
		// do the search
		$productMerchantList = $this->productMerchant->getProductMerchantList(Yunk::getPostVar('ProductID'));
		
		// assign search results to template variable
		$this->arguments['productMerchantList'] = $productMerchantList;
		
		// set the template
		$this->template = "/core/back/viewproductmerchantlist.tpl";
		
		// display the template
		Yunk::displayView($this->template,$this->arguments);
		
	}
	
}

?>