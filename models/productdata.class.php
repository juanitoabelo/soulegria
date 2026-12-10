<?php

class ProductData extends YunkData
{	
	/*********************************************************
	**************Start Abstract Methods**********************
	**********************************************************/
	
	/* Get a piece of data from a product */
	public function getInfo($fieldName,$rowID) {
		$row = TblproductsQuery::create()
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
	
	/* Get a piece of data from a product */
	public function getInfoAll($rowID) {
		$row = TblproductsQuery::create()
			->setFormatter('PropelArrayFormatter')
			->findPK($rowID);
		return $row;
	}
	
	/* Set a piece of data for a product */
	public function setInfo($fieldName,$fieldValue,$rowID) {
		TblproductsQuery::create()
		  ->filterByProductID($rowID)
		  ->update(array($fieldName => map_entities($fieldValue)));
		  
		return 1;	
	}
	
	/* set multiple values for a product */
	public function setInfoArray($data,$rowID) {
		TblproductsQuery::create()
		  ->filterByProductID($rowID)
		  ->update(array_map('map_entities',$data));
		  
		return 1;
	}

	/********************************************************
	*************** End Abstract Methods ********************
	*********************************************************/
	
	/*********************************************************
	**************Start Product Methods***********************
	**********************************************************/
	
	/* Get Product List */
	public function getProductList() {
		$tempList = TblproductsQuery::create()
			->setFormatter('PropelArrayFormatter')
			->find();
			
		if (isset($_SESSION['User']['Permissions']['allcompanies']) && $_SESSION['User']['Permissions']['allcompanies'] == 1) {
			return $tempList;
		}
		
		$productList = array();
		foreach ($tempList as $myKey => $myVal) {
			if ($myVal['CompanyID'] == $_SESSION['User']['CompanyID']) {
				$productList[$myKey] = $myVal;
			}
		}
		
		return $productList;
	}
	
	/* Get Product List */
	public function getProductListAll() {
		$tempList = TblproductsQuery::create()
			->setFormatter('PropelArrayFormatter')
			->find();
			
		return $tempList;
		
	}
	
	public function getProductListByCompany($companyID) {
		$tempList = TblproductsQuery::create()
			->filterByCompanyID($companyID)
			->filterByProductStatus('Active')
			->setFormatter('PropelArrayFormatter')
			->find();
			
		return $tempList;
	}
	
	/* Get Product List, including default campaign and landing page */
	public function getProductListWithDefaults() {
		$tempList = TblproductsQuery::create()
			->setFormatter('PropelArrayFormatter')
			->find();
			
		// default array init
		$productList = array();
		
		// create needed objects
		$campaign = new CampaignData();
			
		$x = 0;
			
		foreach ($tempList as $myProduct) {
			// get default campaign
			$myCampaign = $campaign->getDefaultCampaignForProduct($myProduct['ProductID']);
			
			if ($myCampaign) {
				$productList[$x] = $myProduct;
				$productList[$x]['Campaign'] = $myCampaign;
				$x++;
			}
		}
		
		return $productList;
	}
	
	/* Get Product List, including default campaign and landing page */
	public function getProductListWithDefaultsByPublisher($publisherID) {
		$tempList = TblproductsQuery::create()
			->setFormatter('PropelArrayFormatter')
			->find();
			
		// default array init
		$productList = array();
		
		// create needed objects
		$campaign = new CampaignData();
			
		$x = 0;
			
		foreach ($tempList as $myProduct) {
			// get default campaign
			$myCampaign = $campaign->getDefaultCampaignForProduct($myProduct['ProductID']);
			
			if ($myCampaign) {
				$productList[$x] = $myProduct;
				$productList[$x]['Campaign'] = $myCampaign;
				
				// now lets see if this publisher is currently signed up for this product
				if ($campaign->checkPublisherCampaignsForProduct($myProduct['ProductID'],$publisherID)) {
					$productList[$x]['PubProduct'] = '1'; 
				} else {
					$productList[$x]['PubProduct'] = '0';
				}
				
				$x++;
			}
		}
		
		return $productList;
	}
	
	/* get product list, by publisher */
	public function getProductListByPublisher($publisherID) {
		$tempList = TblproductsQuery::create()
			->setFormatter('PropelArrayFormatter')
			->find();
			
		// default array init
		$productList = array();
		
		// create needed objects
		$campaign = new CampaignData();
			
		foreach ($tempList as $myProduct) {
							
			// now lets see if this publisher is currently signed up for this product
			if ($campaign->checkPublisherCampaignsForProduct($myProduct['ProductID'],$publisherID)) {
				$productList[] = $myProduct;
			} 

		}
		
		return $productList;
	}
	
	/* Search Product List */
	public function searchProductList($searchBy,$searchVal) {
		// create the method name we need to call for our filter
		$searchBy = 'filterBy'.$searchBy;
		// run the query
		$tempList = TblproductsQuery::create()
			->$searchBy($searchVal.'%')
			->setFormatter('PropelArrayFormatter')
			->find();
			
		// do i have access to view all companies
		if (isset($_SESSION['User']['Permissions']['allcompanies']) && $_SESSION['User']['Permissions']['allcompanies'] == 1) {
			return $tempList;
		}
		
		$productList = array();
		foreach ($tempList as $myKey => $myVal) {
			if ($myVal['CompanyID'] == $_SESSION['User']['CompanyID']) {
				$productList[$myKey] = $myVal;
			}
		}
		
		return $productList;
	}
	
	/* add product */
	public function addProduct($productName,$companyID,$thumbnail,$productDescription,$productHealth) {
		// create product record
		$Tblproducts = new Tblproducts();
			$Tblproducts->setProductName(map_entities($productName));
			$Tblproducts->setCompanyID($companyID);
			$Tblproducts->setThumbnail($thumbnail);
			$Tblproducts->setProductDescription(map_entities($productDescription));
			$Tblproducts->setProductStatus('Active');
			$Tblproducts->setProductHealth($productHealth);
			$Tblproducts->save();	
			
		$productID = $Tblproducts->getProductID();

		// fetch and return new productid
		return $productID;
	}

	/********************************************************
	*************** End Product Methods *********************
	*********************************************************/
	
}
?>