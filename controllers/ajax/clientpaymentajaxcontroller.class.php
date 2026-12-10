<?php

class ClientPaymentAjaxController extends YunkAjaxController 
{

	protected $clientPayment;
	protected $client;

	public function __construct() {
	
		// get model
		$this->clientPayment = Yunk::getModel('ClientPaymentData');
		$this->client = Yunk::getModel('ClientData');
		
	}

	public function add() {
	
	
		// add the client payment
		$this->clientPayment->addClientPaymentRecord(Yunk::getPostVar('ClientID'),Yunk::getPostVar('FullName'),Yunk::getPostVar('FirstName'),Yunk::getPostVar('LastName'),Yunk::getPostVar('Address'),Yunk::getPostVar('City'),Yunk::getPostVar('State'),Yunk::getPostVar('Zip'),Yunk::getPostVar('Country'),Yunk::getPostVar('CardType'),Yunk::getPostVar('ExpMonth'),Yunk::getPostVar('ExpYear'),Yunk::getPostVar('CardNum'));
		
		$cFields = array();
		// first get 1st and last 4
		$cFields['First4'] = substr(Yunk::getPostVar('CardNum'),0,4);
		$cFields['Last4'] = substr(Yunk::getPostVar('CardNum'),-4,4);
		// now we build the masked num
		$cFields['MaskedCard'] = $cFields['First4'].'****'.$cFields['Last4'];
		$this->client->setInfoArray($cFields,Yunk::getPostVar('ClientID'));
		
		echo 1;
	
	}
	
	public function edit() {
		
		$thePost = Yunk::getPost();
		
		if ($thePost != NOTSET) {
		
			if (isset($thePost['CardNum']) && $thePost['CardNum'] != '') {
				$this->clientPayment->addClientPaymentRecord(Yunk::getPostVar('ClientID'),Yunk::getPostVar('EditBillFullName'),Yunk::getPostVar('EditBillFirstName'),Yunk::getPostVar('EditBillLastName'),Yunk::getPostVar('EditBillAddress1'),Yunk::getPostVar('EditBillCity'),Yunk::getPostVar('EditBillState'),Yunk::getPostVar('EditBillZip'),Yunk::getPostVar('EditBillCountry'),Yunk::getPostVar('EditBillCardType'),Yunk::getPostVar('EditBillExpMonth'),Yunk::getPostVar('EditBillExpYear'),Yunk::getPostVar('CardNum'));
				
				$cFields = array();
				// first get 1st and last 4
				$cFields['First4'] = substr(Yunk::getPostVar('CardNum'),0,4);
				$cFields['Last4'] = substr(Yunk::getPostVar('CardNum'),-4,4);
				// now we build the masked num
				$cFields['MaskedCard'] = $cFields['First4'].'****'.$cFields['Last4'];
				
				$this->client->setInfoArray($cFields,Yunk::getPostVar('ClientID'));
				
				echo 1;
			} else {
				// build update array based on post variables passed
				$updateArray = array();
				foreach ($thePost as $myKey => $myValue) {
					if (substr($myKey,0,4) == 'Edit') {
						$updateArray[substr($myKey,4)] = $myValue;	
					}
				}
		
				// send array to object
				echo $this->clientPayment->setInfoArray($updateArray,Yunk::getPostVar('ClientPaymentID'));	
			}
			
		}
		
	}
		
	public function view() {
	
		// get the payment record
		$clientPaymentRecord = $this->clientPayment->getClientPaymentRecord(Yunk::getPostVar('ClientID'));

		// assign template variables
		$this->arguments['clientPaymentRecord'] = $clientPaymentRecord;

		// set the template
		$this->template = "/core/back/viewclientpaymentrecord.tpl";
				
		// display the template
		Yunk::displayView($this->template,$this->arguments);
		
	}
	
}

?>