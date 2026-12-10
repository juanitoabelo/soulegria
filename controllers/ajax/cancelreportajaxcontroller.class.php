<?php

class CancelReportAjaxController extends YunkAjaxController 
{

	protected $clientCampaign;
	protected $publisher;

	public function __construct() {
		
		// get models
		$this->clientCampaign = Yunk::getModel('ClientCampaignReport');
		$this->publisher = Yunk::getModel('PublisherData');
		
	}
	
	public function report() {
	
		// get list of publishers
		$publisherList = $this->publisher->getPublisherList();
		
		// get report data
		$cancelDetails = $this->clientCampaign->getCancelReport($publisherList,Yunk::getPostVar('ProductID'),Yunk::getPostVar('StartDate'),Yunk::getPostVar('EndDate'));
		
		// build graph xml
		$strXML = "<graph caption='' xAxisName='' yAxisName='' decimalPrecision='0' formatNumberScale='0' showValues='0'>";
		$strXML .= "<set name='Active' value='{$cancelDetails['Active']}' color='GREEN' />";
		$strXML .= "<set name='Cancelled' value='{$cancelDetails['Cancel']}' color='RED' />";
		$strXML .= "<set name='InActive' value='{$cancelDetails['InActive']}' color='YELLOW' />";
		$strXML .= "</graph>";
		
		// assign template variables
		$this->arguments = array(
			'cancelDetails' => $cancelDetails,
			'strXML' => $strXML
		);
		
		// set template
		$this->template = "/core/back/viewcancelreport.tpl";
		
		// display the template
		Yunk::displayView($this->template,$this->arguments);

	}
	
}

?>

