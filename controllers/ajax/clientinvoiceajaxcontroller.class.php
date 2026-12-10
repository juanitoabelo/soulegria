<?php

class ClientInvoiceAjaxController extends YunkAjaxController 
{

	protected $clientInvoice;
	protected $myDate;

	public function __construct() {
	
		// get model
		$this->clientInvoice = Yunk::getModel('ClientInvoiceData');
		
		// get date object
		$this->myDate = Yunk::getObject('Date');
		
	}

	public function add() {
	
		// add the client invoice
		$clientInvoiceID = $this->clientInvoice->addInvoice(Yunk::getPostVar('ClientID'),Yunk::getPostVar('CampaignID'),Yunk::getPostVar('PublisherID'),Yunk::getPostVar('SubID'),Yunk::getPostVar('InvoiceAmount'),Yunk::getPostVar('ChargeNum'));
		
		// return the client invoice id
		echo $clientInvoiceID;
	
	}
	
	public function edit() {
		
		$thePost = Yunk::getPost();
	
		// build update array based on post variables passed
		$updateArray = array();
		
		if ($thePost != NOTSET) {
			foreach ($thePost as $myKey => $myValue) {
				if (substr($myKey,0,4) == 'Edit') {
					if ($myKey == 'EditCreatedDate' || $myKey == 'EditChargebackDate') {
						$myValue = $this->myDate->formatFromString(FMT_DATEMYSQL,$myValue);
					}
					$updateArray[substr($myKey,4)] = $myValue;	
				}
			}
		}
	
		// send array to object
		echo $this->clientInvoice->setInfoArray($updateArray,Yunk::getPostVar('ClientInvoiceID'));
		
	}
		
	public function search() {
	
		// do the search
		$clientInvoiceList = $this->clientInvoice->getClientInvoiceList(Yunk::getPostVar('ClientID'));

		// assign search results to template variables
		$this->arguments['clientInvoiceList'] = $clientInvoiceList;

		// display the template
		$this->template = "/core/back/viewclientinvoicelist.tpl";
		
		// display the template
		Yunk::displayView($this->template,$this->arguments);
		
	}
	
}

?>