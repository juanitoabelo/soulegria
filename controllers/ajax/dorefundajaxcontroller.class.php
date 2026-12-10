<?php

class DoRefundAjaxController extends YunkAjaxController 
{

	protected $invoice;
	protected $merchant;
	protected $clientPayment;
	protected $gateway;
	protected $emailResponder;

	public function __construct() {
	
		// get model
		$this->invoice = Yunk::getModel('ClientInvoiceData');
		$this->merchant = Yunk::getModel('MerchantData');
		$this->clientPayment = Yunk::getModel('ClientPaymentData');
		$this->gateway = Yunk::getModel('GatewayData');
		$this->emailResponder = Yunk::getModel('EmailResponderData');
		
	}

	public function refund() {
	
		// get the invoice and merchant id
		$invoiceID = Yunk::getPostVar('InvoiceID');
		$merchantID = Yunk::getPostVar('MerchantID');
		
		// now lets get all the details
		$invoiceDetails = $this->invoice->getInfoAll($invoiceID);
		$merchantDetails = $this->merchant->getInfoAll($merchantID);
		
		// include the plugin code for our merchant gateway
		$gatewayPlugin = $this->gateway->getInfo('PluginName',$merchantDetails['GatewayID']);
		$paymentGateway = Yunk::getObject($gatewayPlugin);
	
		// get the card number
		$payDetails = $this->clientPayment->getClientPaymentRecord($invoiceDetails['ClientID']);
		$invoiceDetails['Amount'] = $invoiceDetails['InvoiceAmount'];
		$invoiceDetails['CardNum'] = $payDetails['CardNum'];
		
		// process refund
		$responseCode = $paymentGateway->doRefund($invoiceDetails,$merchantDetails);
		$myResult = $responseCode['Result'];
		$myResultDesc = $responseCode['ResultText'];
		
		if ($myResult == 'Approved') {
			// get the current date
			$myDate = Yunk::getObject('Date');
			$mysqlNow = $myDate->formatFromString(FMT_DATEMYSQL,"Now");
			
			// update invoice record
			$updateFields = array();
			$updateFields['IsRefund'] = 1;
			$updateFields['RefundAmount'] = $invoiceDetails['InvoiceAmount'];
			$updateFields['RefundDate'] = $mysqlNow;
			$updateFields['RefundBy'] = Yunk::getPostVar('RefundBy');
			$updateFields['RefundTransactionID'] = $responseCode['TransactionID'];
			$updateFields['RefundResponse'] = $responseCode['FullResponse'];
			
			$this->invoice->setInfoArray($updateFields,$invoiceID);
			
			// send refund email
			$this->emailResponder->sendRefundEmail($invoiceDetails['ProductID'],$invoiceDetails['ClientID'],$invoiceID);
			
		}
		
		echo $myResult;
	
	}
	
}

?>