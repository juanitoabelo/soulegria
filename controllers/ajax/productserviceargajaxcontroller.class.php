<?php

class ProductServiceArgAjaxController extends YunkAjaxController 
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
	
		// add the product service arguments
		$productServiceArgID = $this->productServiceArg->addProductServiceArg(Yunk::getPostVar('ProductServiceID'),Yunk::getPostVar('ArgName'),Yunk::getPostVar('ValFieldName'),Yunk::getPostVar('ValCustom'));
		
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
		echo $this->productServiceArg->setInfoArray($updateArray,Yunk::getPostVar('ProductServiceArgID'));
		
	}
	
	public function remove() {
	
		$this->productServiceArg->removeProductServiceArg(Yunk::getPostVar('ProductServiceArgID'));
		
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
		
	public function search() {
	
		// do the search
		$productServiceArgList = $this->productServiceArg->getProductServiceArgList(Yunk::getPostVar('ProductServiceID'));
		$productServiceDetails = $this->productService->getInfoAll(Yunk::getPostVar('ProductServiceID'));
		
		// assign search results to template variable
		$this->arguments['productServiceArgList'] = $productServiceArgList;
		
		// set the template
		$this->template = "/core/back/viewproductservicearglist.tpl";
		
		// display the template
		Yunk::displayView($this->template,$this->arguments);
		
	}
	
}

?>