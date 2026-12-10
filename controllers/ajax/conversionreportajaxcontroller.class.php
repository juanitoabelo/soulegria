<?php

class ConversionReportAjaxController extends YunkAjaxController 
{

	protected $publisher;
	protected $campaign;
	protected $product;
	protected $click;
	protected $clientCampaign;
	protected $client;
	
	protected $conversionDetails;

	public function __construct() {
	
		// get model
		$this->publisher = Yunk::getModel('PublisherData');
		$this->campaign = Yunk::getModel('CampaignData');
		$this->product = Yunk::getModel('ProductData');
		$this->click = Yunk::getModel('ClickTrackingReport');
		$this->clientCampaign = Yunk::getModel('ClientCampaignReport');
		$this->client = Yunk::getModel('ClientReport');
		
		// create objects
		$this->conversionDetails = array();
		$this->conversionDetails['Total']['Clicks'] = 0;
		$this->conversionDetails['Total']['Partials'] = 0;
		$this->conversionDetails['Total']['Sales'] = 0; 
		
	}
	
	public function campaignBreakdown() {
		// get list of campaigns
		$campaignList = $this->campaign->getCampaignListByProduct(Yunk::getPostVar('ProductID'));
		
		// loop through campaigns to build report
		foreach ($campaignList as $myCampaign) {
			// get publisher click count
			$this->conversionDetails[$myCampaign['CampaignName']]['Clicks'] = $this->click->getClickCountByCampaign($myCampaign['CampaignID'],Yunk::getPostVar('StartDate'),Yunk::getPostVar('EndDate'));
			// get publisher partial count
			$this->conversionDetails[$myCampaign['CampaignName']]['Partials'] = $this->client->getPartialCountByCampaign($myCampaign['CampaignID'],Yunk::getPostVar('StartDate'),Yunk::getPostVar('EndDate'));
			// get publisher sale count
			$this->conversionDetails[$myCampaign['CampaignName']]['Sales'] = $this->clientCampaign->getSaleCountByCampaign($myCampaign['CampaignID'],Yunk::getPostVar('StartDate'),Yunk::getPostVar('EndDate'));
			
			// increment totals
			$this->conversionDetails['Total']['Clicks'] += $this->conversionDetails[$myCampaign['CampaignName']]['Clicks'];
			$this->conversionDetails['Total']['Partials'] += $this->conversionDetails[$myCampaign['CampaignName']]['Partials'];
			$this->conversionDetails['Total']['Sales'] += $this->conversionDetails[$myCampaign['CampaignName']]['Sales'];
		}
	}
	
	public function publisherCampaignBreakdown() {
		// get list of campaigns
		$campaignList = $this->campaign->getCampaignListByProduct(Yunk::getPostVar('ProductID'));
		
		// loop through campaigns to build report
		foreach ($campaignList as $myCampaign) {
			// get publisher click count
			$this->conversionDetails[$myCampaign['CampaignName']]['Clicks'] = $this->click->getClickCountByCampaignPublisher(Yunk::getSessionUserVar('PublisherID'),$myCampaign['CampaignID'],Yunk::getPostVar('StartDate'),Yunk::getPostVar('EndDate'));
			// get publisher partial count
			$this->conversionDetails[$myCampaign['CampaignName']]['Partials'] = $this->client->getPartialCountByCampaignAndPublisher($myCampaign['CampaignID'],Yunk::getSessionUserVar('PublisherID'),Yunk::getPostVar('StartDate'),Yunk::getPostVar('EndDate'));
			// get publisher sale count
			$this->conversionDetails[$myCampaign['CampaignName']]['Sales'] = $this->clientCampaign->getSaleCountByCampaignAndPublisher($myCampaign['CampaignID'],Yunk::getSessionUserVar('PublisherID'),Yunk::getPostVar('StartDate'),Yunk::getPostVar('EndDate'));
			
			// increment totals
			$conversionDetails['Total']['Clicks'] += $conversionDetails[$myCampaign['CampaignName']]['Clicks'];
			$conversionDetails['Total']['Partials'] += $conversionDetails[$myCampaign['CampaignName']]['Partials'];
			$conversionDetails['Total']['Sales'] += $conversionDetails[$myCampaign['CampaignName']]['Sales'];
		}
	}
	
	public function publisherBreakdown() {
		// get list of publishers
		$publisherList = $this->publisher->getPublisherList();
		
		// loop through publishers to build report
		foreach ($publisherList as $myPub) {
			// get publisher click count
			$this->conversionDetails[$myPub['PubName']]['Clicks'] = $this->click->getClickCountByProductPublisher($myPub['PublisherID'],Yunk::getPostVar('ProductID'),Yunk::getPostVar('StartDate'),Yunk::getPostVar('EndDate'));
			// get publisher partial count
			$this->conversionDetails[$myPub['PubName']]['Partials'] = $this->client->getPartialCountByProductAndPublisher(Yunk::getPostVar('ProductID'),$myPub['PublisherID'],Yunk::getPostVar('StartDate'),Yunk::getPostVar('EndDate'));
			// get publisher sale count
			$this->conversionDetails[$myPub['PubName']]['Sales'] = $this->clientCampaign->getSaleCountByProductAndPublisher(Yunk::getPostVar('ProductID'),$myPub['PublisherID'],Yunk::getPostVar('StartDate'),Yunk::getPostVar('EndDate'));
			
			// increment totals
			$this->conversionDetails['Total']['Clicks'] += $this->conversionDetails[$myPub['PubName']]['Clicks'];
			$this->conversionDetails['Total']['Partials'] += $this->conversionDetails[$myPub['PubName']]['Partials'];
			$this->conversionDetails['Total']['Sales'] += $this->conversionDetails[$myPub['PubName']]['Sales'];
		}
	}
	
	public function subIDBreakdown() {
		// get list of publishers
		$publisherList = $this->publisher->getPublisherList();
		
		// loop through publishers to build report
		foreach ($publisherList as $myPub) {
			// first lets get click data
			$clickDetails = $this->click->getClicksByProductPublisherForSubID($myPub['PublisherID'],Yunk::getPostVar('ProductID'),Yunk::getPostVar('StartDate'),Yunk::getPostVar('EndDate'));
			foreach ($clickDetails as $subName => $subCount) {
				$this->conversionDetails['Pub: '.$myPub['PubName'].' '.$subName]['Clicks'] = $subCount;
				$this->conversionDetails['Total']['Clicks'] += $subCount;
			}
			
			// next lets get partial data
			$partialDetails = $this->client->getPartialByProductAndPublisherForSubID(Yunk::getPostVar('ProductID'),$myPub['PublisherID'],Yunk::getPostVar('StartDate'),Yunk::getPostVar('EndDate'));
			foreach ($partialDetails as $subName => $subCount) {
				$this->conversionDetails['Pub: '.$myPub['PubName'].' '.$subName]['Partials'] = $subCount;
				$this->conversionDetails['Total']['Partials'] += $subCount;
			}
			
			// next lets get sale data
			$saleDetails = $clientCampaign->getSaleCountByProductAndPublisherForSubID(Yunk::getPostVar('ProductID'),$myPub['PublisherID'],Yunk::getPostVar('StartDate'),Yunk::getPostVar('EndDate'));
			foreach ($saleDetails as $subName => $subCount) {
				$this->conversionDetails['Pub: '.$myPub['PubName'].' '.$subName]['Sales'] = $subCount;
				$this->conversionDetails['Total']['Sales'] += $subCount;
			}
		}
	}
	
	public function subIDLimitBreakdown() {
		$myPub = $this->publisher->getInfoAll(Yunk::getSessionUserVar('PublisherID'));
		
		// first lets get click data
		$clickDetails = $this->click->getClicksByProductPublisherForSubID($myPub['PublisherID'],Yunk::getPostVar('ProductID'),Yunk::getPostVar('StartDate'),Yunk::getPostVar('EndDate'));
		foreach ($clickDetails as $subName => $subCount) {
			$this->conversionDetails['Pub: '.$myPub['PubName'].' '.$subName]['Clicks'] = $subCount;
			$this->conversionDetails['Total']['Clicks'] += $subCount;
		}
		
		// next lets get partial data
		$partialDetails = $this->client->getPartialByProductAndPublisherForSubID(Yunk::getPostVar('ProductID'),$myPub['PublisherID'],Yunk::getPostVar('StartDate'),Yunk::getPostVar('EndDate'));
		foreach ($partialDetails as $subName => $subCount) {
			$this->conversionDetails['Pub: '.$myPub['PubName'].' '.$subName]['Partials'] = $subCount;
			$this->conversionDetails['Total']['Partials'] += $subCount;
		}
		
		// next lets get sale data
		$saleDetails = $this->clientCampaign->getSaleCountByProductAndPublisherForSubID(Yunk::getPostVar('ProductID'),$myPub['PublisherID'],Yunk::getPostVar('StartDate'),Yunk::getPostVar('EndDate'));
		foreach ($saleDetails as $subName => $subCount) {
			$this->conversionDetails['Pub: '.$myPub['PubName'].' '.$subName]['Sales'] = $subCount;
			$this->conversionDetails['Total']['Sales'] += $subCount;
		}
	}
	
	public function subID2Breakdown() {
		// get list of publishers
		$publisherList = $this->publisher->getPublisherList();
		
		// loop through publishers to build report
		foreach ($publisherList as $myPub) {
			// first lets get click data
			$clickDetails = $this->click->getClicksByProductPublisherForSubID2($myPub['PublisherID'],Yunk::getPostVar('ProductID'),Yunk::getPostVar('StartDate'),Yunk::getPostVar('EndDate'));
			foreach ($clickDetails as $subName => $subCount) {
				$this->conversionDetails['Pub: '.$myPub['PubName'].' '.$subName]['Clicks'] = $subCount;
				$this->conversionDetails['Total']['Clicks'] += $subCount;
			}
			
			// next lets get partial data
			$partialDetails = $this->client->getPartialByProductAndPublisherForSubID2(Yunk::getPostVar('ProductID'),$myPub['PublisherID'],Yunk::getPostVar('StartDate'),Yunk::getPostVar('EndDate'));
			foreach ($partialDetails as $subName => $subCount) {
				$this->conversionDetails['Pub: '.$myPub['PubName'].' '.$subName]['Partials'] = $subCount;
				$this->conversionDetails['Total']['Partials'] += $subCount;
			}
			
			// next lets get sale data
			$saleDetails = $this->clientCampaign->getSaleCountByProductAndPublisherForSubID2(Yunk::getPostVar('ProductID'),$myPub['PublisherID'],Yunk::getPostVar('StartDate'),Yunk::getPostVar('EndDate'));
			foreach ($saleDetails as $subName => $subCount) {
				$this->conversionDetails['Pub: '.$myPub['PubName'].' '.$subName]['Sales'] = $subCount;
				$this->conversionDetails['Total']['Sales'] += $subCount;
			}
		}
	}
	
	public function subID2LimitBreakdown() {
		$myPub = $this->publisher->getInfoAll(Yunk::getSessionUserVar('PublisherID'));
			
		// first lets get click data
		$clickDetails = $this->click->getClicksByProductPublisherForSubID2($myPub['PublisherID'],Yunk::getPostVar('ProductID'),Yunk::getPostVar('StartDate'),Yunk::getPostVar('EndDate'));
		foreach ($clickDetails as $subName => $subCount) {
			$this->conversionDetails['Pub: '.$myPub['PubName'].' '.$subName]['Clicks'] = $subCount;
			$this->conversionDetails['Total']['Clicks'] += $subCount;
		}
		
		// next lets get partial data
		$partialDetails = $this->client->getPartialByProductAndPublisherForSubID2(Yunk::getPostVar('ProductID'),$myPub['PublisherID'],Yunk::getPostVar('StartDate'),Yunk::getPostVar('EndDate'));
		foreach ($partialDetails as $subName => $subCount) {
			$this->conversionDetails['Pub: '.$myPub['PubName'].' '.$subName]['Partials'] = $subCount;
			$this->conversionDetails['Total']['Partials'] += $subCount;
		}
		
		// next lets get sale data
		$saleDetails = $this->clientCampaign->getSaleCountByProductAndPublisherForSubID2(Yunk::getPostVar('ProductID'),$myPub['PublisherID'],Yunk::getPostVar('StartDate'),Yunk::getPostVar('EndDate'));
		foreach ($saleDetails as $subName => $subCount) {
			$this->conversionDetails['Pub: '.$myPub['PubName'].' '.$subName]['Sales'] = $subCount;
			$this->conversionDetails['Total']['Sales'] += $subCount;
		}
	}
	
	public function productBreakdown() {
		// get list of products
		$productList = $this->product->getProductList();
		
		// loop through products to build report
		foreach ($productList as $myProduct) {
			// get publisher click count
			$this->conversionDetails[$myProduct['ProductName']]['Clicks'] = $this->click->getClickCountByProduct($myProduct['ProductID'],Yunk::getPostVar('StartDate'),Yunk::getPostVar('EndDate'));
			// get publisher partial count
			$this->conversionDetails[$myProduct['ProductName']]['Partials'] = $this->client->getPartialCountByProduct($myProduct['ProductID'],Yunk::getPostVar('StartDate'),Yunk::getPostVar('EndDate'));
			// get publisher sale count
			$this->conversionDetails[$myProduct['ProductName']]['Sales'] = $this->clientCampaign->getSaleCountByProduct($myProduct['ProductID'],Yunk::getPostVar('StartDate'),Yunk::getPostVar('EndDate'));
			
			// increment totals
			$this->conversionDetails['Total']['Clicks'] += $this->conversionDetails[$myProduct['ProductName']]['Clicks'];
			$this->conversionDetails['Total']['Partials'] += $this->conversionDetails[$myProduct['ProductName']]['Partials'];
			$this->conversionDetails['Total']['Sales'] += $this->conversionDetails[$myProduct['ProductName']]['Sales'];
		}
	}
	
	public function publisherProductBreakdown() {
		// get list of products
		$productList = $this->product->getProductListByPublisher(Yunk::getSessionUserVar('PublisherID'));
		
		// loop through products to build report
		foreach ($productList as $myProduct) {
			// get publisher click count
			$this->conversionDetails[$myProduct['ProductName']]['Clicks'] = $this->click->getClickCountByProductPublisher(Yunk::getSessionUserVar('PublisherID'),$myProduct['ProductID'],Yunk::getPostVar('StartDate'),Yunk::getPostVar('EndDate'));
			// get publisher partial count
			$this->conversionDetails[$myProduct['ProductName']]['Partials'] = $this->client->getPartialCountByProductAndPublisher($myProduct['ProductID'],Yunk::getSessionUserVar('PublisherID'),Yunk::getPostVar('StartDate'),Yunk::getPostVar('EndDate'));
			// get publisher sale count
			$this->conversionDetails[$myProduct['ProductName']]['Sales'] = $this->clientCampaign->getSaleCountByProductAndPublisher($myProduct['ProductID'],Yunk::getSessionUserVar('PublisherID'),Yunk::getPostVar('StartDate'),Yunk::getPostVar('EndDate'));
			
			// increment totals
			$this->conversionDetails['Total']['Clicks'] += $this->conversionDetails[$myProduct['ProductName']]['Clicks'];
			$this->conversionDetails['Total']['Partials'] += $this->conversionDetails[$myProduct['ProductName']]['Partials'];
			$this->conversionDetails['Total']['Sales'] += $this->conversionDetails[$myProduct['ProductName']]['Sales'];
		}
	}
	
	public function report() {
		
		switch (Yunk::getPostVar('Breakdown')) {
			case 'Campaign':
				$this->campaignBreakdown();
			break;
			case 'PublisherCampaign':
				$this->publisherCampaignBreakdown();
			break;
			case 'Publisher':
				$this->publisherBreakdown();
			break;
			case 'SubID':
				$this->subIDBreakdown();
			break;
			case 'SubIDLimit':
				$this->subIDLimitBreakdown();
			break;
			case 'SubID2':
				$this->subID2Breakdown();
			break;
			case 'SubID2Limit':
				$this->subID2LimitBreakdown();
			break;
			case 'Product':
				$this->productBreakdown();
			break;
			case 'PublisherProduct':
				$this->publisherProductBreakdown();
			break;
		}
		
		// assign template variables
		$this->arguments['conversionDetails'] = $conversionDetails;

		// set template
		$this->template = "/core/back/viewconversionreport.tpl";
		
		// display the template
		Yunk::displayView($this->template,$this->arguments);

	}
	
}

?>