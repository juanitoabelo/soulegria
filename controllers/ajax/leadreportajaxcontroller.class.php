<?php	 	

class LeadReportAjaxController extends YunkAjaxController 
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
		
		$this->leadDetails['Total']['Active'] = 0;
		$this->leadDetails['Total']['Assigned'] = 0;
		$this->leadDetails['Total']['Prospect'] = 0;
		$this->leadDetails['Total']['Applicant'] = 0;
		$this->leadDetails['Total']['Enrolled'] = 0;
		$this->leadDetails['Total']['Buyer'] = 0;
		$this->leadDetails['Total']['Filed'] = 0;
		$this->leadDetails['Total']['Deactivated'] = 0;
		$this->leadDetails['Total']['Referred'] = 0;
		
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
		
			$this->leadDetails[$myProduct['ProductName']]['Active'] = $this->lead->checkLeadCountByStatus($myProduct['ProductID'],'Active',Yunk::getPostVar('StartDate'),Yunk::getPostVar('EndDate'));
			$this->leadDetails[$myProduct['ProductName']]['Assigned'] = $this->lead->checkLeadCountByStatus($myProduct['ProductID'],'Assigned',Yunk::getPostVar('StartDate'),Yunk::getPostVar('EndDate'));
			$this->leadDetails[$myProduct['ProductName']]['Prospect'] = $this->lead->checkLeadCountByStatus($myProduct['ProductID'],'Prospect',Yunk::getPostVar('StartDate'),Yunk::getPostVar('EndDate'));
			$this->leadDetails[$myProduct['ProductName']]['Applicant'] = $this->lead->checkLeadCountByStatus($myProduct['ProductID'],'Applicant',Yunk::getPostVar('StartDate'),Yunk::getPostVar('EndDate'));
			$this->leadDetails[$myProduct['ProductName']]['Enrolled'] = $this->lead->checkLeadCountByStatus($myProduct['ProductID'],'Enrolled',Yunk::getPostVar('StartDate'),Yunk::getPostVar('EndDate'));
			$this->leadDetails[$myProduct['ProductName']]['Buyer'] = $this->lead->checkLeadCountByStatus($myProduct['ProductID'],'Buyer',Yunk::getPostVar('StartDate'),Yunk::getPostVar('EndDate'));
			$this->leadDetails[$myProduct['ProductName']]['Filed'] = $this->lead->checkLeadCountByStatus($myProduct['ProductID'],'Filed',Yunk::getPostVar('StartDate'),Yunk::getPostVar('EndDate'));
			$this->leadDetails[$myProduct['ProductName']]['Deactivated'] = $this->lead->checkLeadCountByStatus($myProduct['ProductID'],'Deactivated',Yunk::getPostVar('StartDate'),Yunk::getPostVar('EndDate'));
			$this->leadDetails[$myProduct['ProductName']]['Referred'] = $this->lead->checkLeadCountByStatus($myProduct['ProductID'],'Referred',Yunk::getPostVar('StartDate'),Yunk::getPostVar('EndDate'));
		
			
			// increment totals
			$this->leadDetails['Total']['Active'] += $this->leadDetails[$myProduct['ProductName']]['Active'];
			$this->leadDetails['Total']['Assigned'] += $this->leadDetails[$myProduct['ProductName']]['Assigned'];
			$this->leadDetails['Total']['Prospect'] += $this->leadDetails[$myProduct['ProductName']]['Prospect'];
			$this->leadDetails['Total']['Applicant'] += $this->leadDetails[$myProduct['ProductName']]['Applicant'];
			$this->leadDetails['Total']['Enrolled'] += $this->leadDetails[$myProduct['ProductName']]['Enrolled'];
			$this->leadDetails['Total']['Buyer'] += $this->leadDetails[$myProduct['ProductName']]['Buyer'];
			$this->leadDetails['Total']['Filed'] += $this->leadDetails[$myProduct['ProductName']]['Filed'];
			$this->leadDetails['Total']['Deactivated'] += $this->leadDetails[$myProduct['ProductName']]['Deactivated'];
			$this->leadDetails['Total']['Referred'] += $this->leadDetails[$myProduct['ProductName']]['Referred'];
		}
	}
	
	public function report() {
		
		$this->productBreakdown();
		
		// assign template variables
		$this->arguments['leadDetails'] = $this->leadDetails;

		// set template
		$this->template = "/core/back/viewleadreport.tpl";
		
		// display the template
		Yunk::displayView($this->template,$this->arguments);

	}
	
}

?>