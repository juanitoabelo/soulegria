<?php

class ProductAjaxController extends YunkAjaxController 
{

	protected $product;
	protected $productMerchant;
	protected $productService;
	protected $campaign;
	protected $company;
	protected $merchant;
	protected $merchantRating;

	public function __construct() {
	
		// get model
		$this->product = Yunk::getModel('ProductData');
		$this->productMerchant = Yunk::getModel('ProductMerchantData');
		$this->productService = Yunk::getModel('ProductServiceData');
		$this->campaign = Yunk::getModel('CampaignData');
		$this->company = Yunk::getModel('CompanyData');
		$this->merchant = Yunk::getModel('MerchantData');
		$this->merchantRating = Yunk::getModel('MerchantRatingData');
		
	}

	public function add() {
	
		// add the product
		$productID = $this->product->addProduct(Yunk::getPostVar('ProductName'),Yunk::getPostVar('CompanyID'),Yunk::getPostVar('Thumbnail'),Yunk::getPostVar('ProductDescription'),Yunk::getPostVar('ProductHealth'));

		// get product information
		$productDetails = $this->product->getInfoAll($productID);
		$productMerchantList = $this->productMerchant->getProductMerchantList($productID);
		$productServiceList = $this->productService->getProductServiceList($productID);
		$campaignList = $this->campaign->getCampaignListByProduct($productID);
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
		echo $this->product->setInfoArray($updateArray,Yunk::getPostVar('ProductID'));
		
	}
		
	public function search() {
	
		// get list of companies 
		$companyList = $this->company->getCompanyList();
		
		// do the search
		$productList = $this->product->searchProductList(Yunk::getPostVar('SearchBy'),Yunk::getPostVar('SearchVal'));
		
		// assign search results to template variable
		$this->arguments['productList'] = $productList;
		$this->arguments['companyList'] = $companyList;
		
		// set the template
		$this->template = "/core/back/viewproductlist.tpl";
		
		// display the template
		Yunk::displayView($this->template,$this->arguments);
		
	}
	
	public function view() {
	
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
	
	public function viewadd() {
	
		// get product information
		$companyList = $this->company->getCompanyList();
		
		// assign product info to template variable
		$this->arguments['companyList'] = $companyList;

		// set the template
		$this->template = "/core/back/viewproductadd.tpl";
		
		// display the template
		Yunk::displayView($this->template,$this->arguments);
	
	}
	
}

?>