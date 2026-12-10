<?php

class ProductServiceAjaxController extends YunkAjaxController 
{

	protected $product;
	protected $productService;
	protected $productServiceArg;
	protected $productServiceTo;

	public function __construct() {
	
		// get model
		$this->product = Yunk::getModel('ProductData');
		$this->productService = Yunk::getModel('ProductServiceData');
		$this->productServiceArg = Yunk::getModel('ProductServiceArgData');
		$this->productServiceTo = Yunk::getModel('ProductServiceToData');
		
	}

	public function add() {
	
		// add the product service
		$productServiceID = $this->productService->addProductService(Yunk::getPostVar('ProductID'),Yunk::getPostVar('ServiceType'));
		
		// check to see if we need to update the url
		if (Yunk::getPostVar('ServiceURL') != NOTSET) {
			$this->productService->setInfo('ServiceURL',Yunk::getPostVar('ServiceURL'),$productServiceID);
		}
		
		// get product information
		$productServiceDetails = $this->productService->getInfoAll($productServiceID);
		$productServiceArgList = $this->productServiceArg->getProductServiceArgList($productServiceID);
		$productServiceToList = $this->productServiceTo->getProductServiceToList($productServiceID);
		$productDetails = $this->product->getInfoAll($productServiceDetails['ProductID']);
		
		// assign product info to template variable
		$this->arguments['productServiceDetails'] = $productServiceDetails;
		$this->arguments['productServiceArgList'] = $productServiceArgList;
		$this->arguments['productServiceToList'] = $productServiceToList;
		$this->arguments['productDetails'] = $productDetails;

		// set the template
		$this->template = "/core/back/viewproductservice.tpl";
		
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
		echo $this->productService->setInfoArray($updateArray,Yunk::getPostVar('ProductServiceID'));
		
	}
	
	public function remove() {
	
		$this->productService->removeProductService(Yunk::getPostVar('ProductServiceID'));
		
		echo 1;
	
	}
		
	public function search() {
		
		// do the search
		$productServiceList = $this->productService->getProductServiceList(Yunk::getPostVar('ProductID'));
		$productDetails = $this->product->getInfoAll(Yunk::getPostVar('ProductID'));
		
		// assign search results to template variable
		$this->arguments['productServiceList'] = $productServiceList;
		$this->arguments['productDetails'] = $productDetails;

		// set the template
		$this->template = "/core/back/viewproductservicelist.tpl";
		
		// display the template
		Yunk::displayView($this->template,$this->arguments);
		
	}
	
	public function view() {
	
		// get product information
		$productServiceDetails = $this->productService->getInfoAll(Yunk::getPostVar('ProductServiceID'));
		$productServiceArgList = $this->productServiceArg->getProductServiceArgList(Yunk::getPostVar('ProductServiceID'));
		$productServiceToList = $this->productServiceTo->getProductServiceToList(Yunk::getPostVar('ProductServiceID'));
		$productDetails = $this->product->getInfoAll($productServiceDetails['ProductID']);
		
		// assign product info to template variable
		$this->arguments['productServiceDetails'] = $productServiceDetails;
		$this->arguments['productServiceArgList'] = $productServiceArgList;
		$this->arguments['productServiceToList'] = $productServiceToList;
		$this->arguments['productDetails'] = $productDetails;
		
		// set the template
		$this->template = "/core/back/viewproductservice.tpl";
		
		// display the template
		Yunk::displayView($this->template,$this->arguments);
	
	}
	
}

?>