<?php

class BillingReportAjaxController extends YunkAjaxController 
{

	protected $invoice;

	public function __construct() {
	
		// get model
		$this->invoice = Yunk::getModel('ClientInvoiceReport');
		
	}
	
	public function report() {
		
		$billingDetails = $this->invoice->getBillingReportData(Yunk::getPostVar('LimitBy'),Yunk::getPostVar('LimitVal'),Yunk::getPostVar('ChargeNum'),Yunk::getPostVar('StartDate'),Yunk::getPostVar('EndDate'));
		
		$strXML = "<graph caption='' xAxisName='' yAxisName='' decimalPrecision='0' formatNumberScale='0' showValues='0' showNames='1'>";
		$strXML .= "<set name='Approved' value='{$billingDetails['Approved']['Number']}' color='00C654' />";
		$strXML .= "<set name='Declined' value='{$billingDetails['Declined']['Number']}' color='F8002B' />";
		$strXML .= "</graph>";
		
		$goodNum = $billingDetails['Approved']['Number'] - $billingDetails['Refund']['Number'] - $billingDetails['Chargeback']['Number'];
		
		$strXML2 = "<graph caption='' xAxisName='' yAxisName='' decimalPrecision='0' formatNumberScale='0' showValues='0'>";
		$strXML2 .= "<set name='Good' value='{$goodNum}' color='00C654' />";
		$strXML2 .= "<set name='Refunds' value='{$billingDetails['Refund']['Number']}' color='YELLOW' />";
		$strXML2 .= "<set name='Chargebacks' value='{$billingDetails['Chargeback']['Number']}' color='F8002B' />";
		$strXML2 .= "</graph>";
		
		// assign template variables
		$this->arguments = array(
			'billingDetails' => $billingDetails,
			'strXML' => $strXML,
			'strXML2' => $strXML2
		);

		// set template
		$this->template = "/core/back/viewbillingreport.tpl";
		
		// display the template
		Yunk::displayView($this->template,$this->arguments);

	}
	
}

?>