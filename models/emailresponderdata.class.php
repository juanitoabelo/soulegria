<?php

class EmailResponderData extends YunkData
{	
	
	/*********************************************************
	**************Start Abstract Methods**********************
	**********************************************************/
	
	/* Get a piece of data from an email responder */
	public function getInfo($fieldName,$rowID) {
		$row = TblemailresponderQuery::create()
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
	
	/* Get a piece of data from an email responder */
	public function getInfoAll($rowID) {
		$row = TblemailresponderQuery::create()
			->setFormatter('PropelArrayFormatter')
			->findPK($rowID);
		return $row;
	}
	
	/* Set a piece of data for an email responder */
	public function setInfo($fieldName,$fieldValue,$rowID) {
		TblemailresponderQuery::create()
		  ->filterByEmailResponderID($rowID)
		  ->update(array($fieldName => map_entities($fieldValue)));
		  
		return 1;	
	}
	
	/* set multiple values for an email responder */
	public function setInfoArray($data,$rowID) {
		TblemailresponderQuery::create()
		  ->filterByEmailResponderID($rowID)
		  ->update(array_map('map_entities',$data));
		  
		return 1;
	}

	/********************************************************
	*************** End Abstract Methods ********************
	*********************************************************/
	
	/*********************************************************
	**************Start Email Responder Methods***************
	**********************************************************/
	
	/* Get Email Responder List */
	public function getEmailResponderList() {
		// run the query
		$emailList = TblemailresponderQuery::create()
			->setFormatter('PropelArrayFormatter')
			->find();
		
		return $emailList;
	}
	
	public function getEmailResponderListByCompany($companyID) {
		// run the query
		$emailList = TblemailresponderQuery::create()
			->filterByCompanyID($companyID)
			->setFormatter('PropelArrayFormatter')
			->find();
		
		return $emailList;
	}
	
	/* add email responder */
	public function addEmailResponder($type,$company,$product,$subject,$text) {
			
		// create email responder record
		$Tblemailresponder = new Tblemailresponder();
			$Tblemailresponder->setEmailType(map_entities($type));
			$Tblemailresponder->setCompanyID($company);
			$Tblemailresponder->setProductID($product);
			$Tblemailresponder->setEmailSubject(map_entities($subject));
			$Tblemailresponder->setEmailText(map_entities($text));
			$Tblemailresponder->save();
			
		// fetch and return new email responder id
		return $Tblemailresponder->getEmailResponderID();

	}
	
	/* send receipt e-mail */
	public function sendReceiptEmail($productID,$clientID,$invoiceID) {
	
		// create needed objects to get data
		$product = new ProductData();
		$client = new ClientData();
		$invoice = new ClientInvoiceData();
		$clientPayment = new ClientPaymentData();
		
		$emailList = TblemailresponderQuery::create()
			->filterByEmailType('RECEIPT')
			->filterByProductID($productID)
			->setFormatter('PropelArrayFormatter')
			->find();
		
		// get details
		$clientDetails = $client->getInfoAll($clientID);
		$productDetails = $product->getInfoAll($productID);
		$invoiceDetails = $invoice->getInfoAll($invoiceID);
		$payDetails = $clientPayment->getClientPaymentRecord($clientID);
		$myDate = new Date();
		$myNow = $myDate->formatFromString(FMT_DATEUS,"Now");
		
		foreach ($emailList as $myEmail) {
		
			$emailSubject = $myEmail['EmailSubject'];
			$emailText = $myEmail['EmailText'];
			
			// populate fields in email text
			$emailSubject= str_ireplace('~~ClientInvoiceID~~',$invoiceDetails['ClientInvoiceID'],$emailSubject);
			$emailText= str_ireplace('~~ClientInvoiceID~~',$invoiceDetails['ClientInvoiceID'],$emailText);
			$emailText= str_ireplace('~~FirstName~~',$clientDetails['FirstName'],$emailText);
			$emailText= str_ireplace('~~LastName~~',$clientDetails['LastName'],$emailText);
			$emailText= str_ireplace('~~BillAddress~~',$payDetails['BillAddress1'],$emailText);
			$emailText= str_ireplace('~~BillCity~~',$payDetails['BillCity'],$emailText);
			$emailText= str_ireplace('~~BillState~~',$payDetails['BillState'],$emailText);
			$emailText= str_ireplace('~~BillZip~~',$payDetails['BillZip'],$emailText);
			$emailText= str_ireplace('~~ClientID~~',$clientDetails['ClientID'],$emailText);
			$emailText= str_ireplace('~~Date~~',$myNow,$emailText);
			$emailText= str_ireplace('~~OrderDesc~~',$productDetails['ProductName'],$emailText);
			$emailText= str_ireplace('~~ClientInvoiceAmount~~',$invoiceDetails['InvoiceAmount'],$emailText);
			$emailText= str_ireplace('~~CardType~~',$payDetails['BillCardType'],$emailText);
			$emailText= str_ireplace('~~MaskedCard~~',$payDetails['MaskedCard'],$emailText);
			$emailText= str_ireplace('~~SupportNum~~',$productDetails['SupportNum'],$emailText);
			$emailText= str_ireplace('~~SupportEmail~~',$productDetails['SupportEmail'],$emailText);
			
			$this->createMail();
			$this->myMail->AddReplyTo(DefaultEmailFromEmail,"Customer Support");
			$this->myMail->SetFrom(DefaultEmailFromEmail, 'Customer Support');
			$this->myMail->AddAddress($clientDetails['EmailAddress'], "");
			$this->myMail->Subject = $emailSubject;
			$this->myMail->IsHTML(false);
    		$this->myMail->Body = $emailText;
			$this->myMail->Send();
    		$this->myMail = NULL;
    		
    		return true;
			
		}
		
		$emailList = TblemailresponderQuery::create()
			->filterByEmailType('RECEIPT')
			->filterByProductID(0)
			->setFormatter('PropelArrayFormatter')
			->find();
		
		foreach ($emailList as $myEmail) {
		
			$emailSubject = $myEmail['EmailSubject'];
			$emailText = $myEmail['EmailText'];
			
			// populate fields in email text
			$emailSubject= str_ireplace('~~ClientInvoiceID~~',$invoiceDetails['ClientInvoiceID'],$emailSubject);
			$emailText= str_ireplace('~~ClientInvoiceID~~',$invoiceDetails['ClientInvoiceID'],$emailText);
			$emailText= str_ireplace('~~FirstName~~',$clientDetails['FirstName'],$emailText);
			$emailText= str_ireplace('~~LastName~~',$clientDetails['LastName'],$emailText);
			$emailText= str_ireplace('~~BillAddress~~',$payDetails['BillAddress1'],$emailText);
			$emailText= str_ireplace('~~BillCity~~',$payDetails['BillCity'],$emailText);
			$emailText= str_ireplace('~~BillState~~',$payDetails['BillState'],$emailText);
			$emailText= str_ireplace('~~BillZip~~',$payDetails['BillZip'],$emailText);
			$emailText= str_ireplace('~~ClientID~~',$clientDetails['ClientID'],$emailText);
			$emailText= str_ireplace('~~Date~~',$myNow,$emailText);
			$emailText= str_ireplace('~~OrderDesc~~',$productDetails['ProductName'],$emailText);
			$emailText= str_ireplace('~~ClientInvoiceAmount~~',$invoiceDetails['InvoiceAmount'],$emailText);
			$emailText= str_ireplace('~~CardType~~',$payDetails['BillCardType'],$emailText);
			$emailText= str_ireplace('~~MaskedCard~~',$payDetails['MaskedCard'],$emailText);
			$emailText= str_ireplace('~~SupportNum~~',$productDetails['SupportNum'],$emailText);
			$emailText= str_ireplace('~~SupportEmail~~',$productDetails['SupportEmail'],$emailText);
			
			$this->createMail();
			$this->myMail->AddReplyTo(DefaultEmailFromEmail,"Customer Support");
			$this->myMail->SetFrom(DefaultEmailFromEmail, 'Customer Support');
			$this->myMail->AddAddress($clientDetails['EmailAddress'], "");
			$this->myMail->Subject = $emailSubject;
			$this->myMail->IsHTML(false);
    		$this->myMail->Body = $emailText;
			$this->myMail->Send();
    		$this->myMail = NULL;
    		
    		return true;
			
		}
		
		return false;
		
	}
	
	/* send refund e-mail */
	public function sendRefundEmail($productID,$clientID,$invoiceID) {
	
		// create needed objects to get data
		$product = new ProductData();
		$client = new ClientData();
		$invoice = new ClientInvoiceData();
		
		$emailList = TblemailresponderQuery::create()
			->filterByEmailType('REFUND')
			->filterByProductID($productID)
			->setFormatter('PropelArrayFormatter')
			->find();
			
		if (!$emailList) {
			$emailList = TblemailresponderQuery::create()
				->filterByEmailType('REFUND')
				->filterByProductID(0)
				->setFormatter('PropelArrayFormatter')
				->find();
		}
		
		// get details
		$clientDetails = $client->getInfoAll($clientID);
		$productDetails = $product->getInfoAll($productID);
		$invoiceDetails = $invoice->getInfoAll($invoiceID);
		$myDate = new Date();
		$myNow = $myDate->formatFromString(FMT_DATEUS,"Now");
		
		foreach ($emailList as $myEmail) {
			$emailSubject = $myEmail['EmailSubject'];
			$emailText = $myEmail['EmailText'];
			
			// populate fields in email text
			$emailSubject= str_ireplace('~~ClientInvoiceID~~',$invoiceDetails['ClientInvoiceID'],$emailSubject);
			$emailText= str_ireplace('~~ClientInvoiceID~~',$invoiceDetails['ClientInvoiceID'],$emailText);
			$emailText= str_ireplace('~~FirstName~~',$clientDetails['FirstName'],$emailText);
			$emailText= str_ireplace('~~LastName~~',$clientDetails['LastName'],$emailText);
			$emailText= str_ireplace('~~ClientID~~',$clientDetails['ClientID'],$emailText);
			$emailText= str_ireplace('~~Date~~',$myNow,$emailText);
			$emailText= str_ireplace('~~RefundAmount~~',$invoiceDetails['RefundAmount'],$emailText);
			$emailText= str_ireplace('~~RefundDate~~',$invoiceDetails['RefundDate'],$emailText);
			$emailText= str_ireplace('~~SupportNum~~',$productDetails['SupportNum'],$emailText);
			$emailText= str_ireplace('~~SupportEmail~~',$productDetails['SupportEmail'],$emailText);
			
			$this->createMail();
			$this->myMail->AddReplyTo(DefaultEmailFromEmail,"Customer Support");
			$this->myMail->SetFrom(DefaultEmailFromEmail, 'Customer Support');
			$this->myMail->AddAddress($clientDetails['EmailAddress'], "");
			$this->myMail->Subject = $emailSubject;
			$this->myMail->IsHTML(false);
    		$this->myMail->Body = $emailText;
			$this->myMail->Send();
    		$this->myMail = NULL;
    		
    		return true;
			
		}
		
		return false;
		
	}
	
	/* send de-activation e-mail */
	public function sendCancelEmail($productID,$clientID) {
	
		// create needed objects to get data
		$product = new ProductData();
		$client = new ClientData();
		
		$emailList = TblemailresponderQuery::create()
			->filterByEmailType('CANCEL')
			->filterByProductID($productID)
			->setFormatter('PropelArrayFormatter')
			->find();
			
		if (!$emailList) {
			$emailList = TblemailresponderQuery::create()
				->filterByEmailType('CANCEL')
				->filterByProductID(0)
				->setFormatter('PropelArrayFormatter')
				->find();
		}
		
		// get details
		$clientDetails = $client->getInfoAll($clientID);
		$productDetails = $product->getInfoAll($productID);
		$myDate = new Date();
		$myNow = $myDate->formatFromString(FMT_DATEUS,"Now");
		
		foreach ($emailList as $myEmail) {
			$emailSubject = $myEmail['EmailSubject'];
			$emailText = $myEmail['EmailText'];
			
			// populate fields in email text
			$emailText= str_ireplace('~~FirstName~~',$clientDetails['FirstName'],$emailText);
			$emailText= str_ireplace('~~LastName~~',$clientDetails['LastName'],$emailText);
			$emailText= str_ireplace('~~ClientID~~',$clientDetails['ClientID'],$emailText);
			$emailText= str_ireplace('~~Date~~',$myNow,$emailText);
			$emailText= str_ireplace('~~SupportNum~~',$productDetails['SupportNum'],$emailText);
			$emailText= str_ireplace('~~SupportEmail~~',$productDetails['SupportEmail'],$emailText);
			
			$this->createMail();
			$this->myMail->AddReplyTo(DefaultEmailFromEmail,"Customer Support");
			$this->myMail->SetFrom(DefaultEmailFromEmail, 'Customer Support');
			$this->myMail->AddAddress($clientDetails['EmailAddress'], "");
			$this->myMail->Subject = $emailSubject;
			$this->myMail->IsHTML(false);
    		$this->myMail->Body = $emailText;
			$this->myMail->Send();
    		$this->myMail = NULL;
    		
    		return true;
			
		}
		
		return false;
		
	}
	
	public function sendTestEmail() {
	
		$text = "test";
		
		$this->createMail();
		$this->myMail->AddReplyTo(DefaultEmailFromEmail,"Customer Support");
		$this->myMail->SetFrom(DefaultEmailFromEmail, 'Customer Support');

		$this->myMail->Subject = 'Welcome to '.TAGSITENAME;
		$this->myMail->IsHTML(false);
		$this->myMail->Body = $text;
		$this->myMail->Send();
		$this->myMail = NULL;
	}

	/********************************************************
	*************** End Email Responder Methods *************
	*********************************************************/
	
}
?>