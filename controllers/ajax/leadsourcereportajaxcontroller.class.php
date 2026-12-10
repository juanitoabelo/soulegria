<?php	 	

class LeadSourceReportAjaxController extends YunkAjaxController 
{

	protected $publisher;
	protected $campaign;
	protected $product;
	protected $lead;
	
	protected $leadDetails;

	public function __construct() {
	
		// get model
		$this->publisher = Yunk::getModel('PublisherData');
		$this->campaign = Yunk::getModel('CampaignData');
		$this->product = Yunk::getModel('ProductData');
		$this->lead = Yunk::getModel('LeadData');
		
		// create objects
		$this->leadDetails = array();
		
		$this->leadDetails['Total']['Missed'] = 0;
		$this->leadDetails['Total']['Phone'] = 0;
		$this->leadDetails['Total']['Form'] = 0;
		$this->leadDetails['Total']['Other'] = 0;
		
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
	
	public function productBreakdown() {
		// get list of products
		$productList = $this->product->getProductList();
		
		// loop through products to build report
		foreach ($productList as $myProduct) {
		
			$this->leadDetails[$myProduct['ProductName']]['Missed'] = $this->lead->checkLeadCountBySource($myProduct['ProductID'],'4',Yunk::getPostVar('StartDate'),Yunk::getPostVar('EndDate'));
			$this->leadDetails[$myProduct['ProductName']]['Phone'] = $this->lead->checkLeadCountBySource($myProduct['ProductID'],'6',Yunk::getPostVar('StartDate'),Yunk::getPostVar('EndDate'));
			$this->leadDetails[$myProduct['ProductName']]['Form'] = $this->lead->checkLeadCountBySource($myProduct['ProductID'],'5',Yunk::getPostVar('StartDate'),Yunk::getPostVar('EndDate'));
			$this->leadDetails[$myProduct['ProductName']]['Other'] = $this->lead->checkLeadCountBySource($myProduct['ProductID'],'0',Yunk::getPostVar('StartDate'),Yunk::getPostVar('EndDate'));
		
			
			// increment totals
			$this->leadDetails['Total']['Missed'] += $this->leadDetails[$myProduct['ProductName']]['Missed'];
			$this->leadDetails['Total']['Phone'] += $this->leadDetails[$myProduct['ProductName']]['Phone'];
			$this->leadDetails['Total']['Form'] += $this->leadDetails[$myProduct['ProductName']]['Form'];
			$this->leadDetails['Total']['Other'] += $this->leadDetails[$myProduct['ProductName']]['Other'];
		}
	}
	
	public function report() {
		
		$this->productBreakdown();
		
		// assign template variables
		$this->arguments['leadDetails'] = $this->leadDetails;

		// set template
		$this->template = "/core/back/viewleadsourcereport.tpl";
		
		// display the template
		Yunk::displayView($this->template,$this->arguments);

	}
	
}

?>