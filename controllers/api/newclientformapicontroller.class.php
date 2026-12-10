<?php

class NewClientFormAPIController extends YunkAPIController
{

	private function doReturn($queryString) {
		
		// set up a list of fields that should 
		// never be returned for security reasons
		$doNotReturn = array();
		$doNotReturn[] = 'CardNum';
		
		foreach (Yunk::getPost() as $pKey => $pVal) {
			if (!in_array($pKey, $doNotReturn)) {
				$pKey = urlencode($pKey);
				$pVal = urlencode($pVal);
				$queryString .= "&{$pKey}={$pVal}";	
			}
		}
		$queryString = base64_encode($queryString);
		
		$returnURL = Yunk::getRequestVar('ReturnURL');
		$campaignID = Yunk::getRequestVar('CampaignID');
		
		if ($returnURL == 'http://www.upperlimitaviation.edu' && $campaignID == 31) {
			$returnURL = 'http://www.upperlimitaviation.edu/enrollment-thank-you.html';
		}
		
		header('Location: '.$returnURL);
		
		die();
		
	}

	public function doAPI() {
		
		// create needed objects
		$client = Yunk::getModel('ClientData');
		$clientNote = Yunk::getModel('ClientNoteData');
		$lead = Yunk::getModel('LeadData');
		$leadNote = Yunk::getModel('LeadNoteData');
		$campaign = Yunk::getModel('CampaignData');
		$clientCampaign = Yunk::getModel('ClientCampaignData');
		$product = Yunk::getModel('ProductData');
		$campaignField = Yunk::getModel('CampaignFieldData');
		$clientField = Yunk::getModel('ClientFieldData');
		$myDate = new Date();
		
		
		/*****************************************
		******Preliminary Validation**************
		*****************************************/
		
		// did they send a valid email address?
		if (!validEmail(Yunk::getPostVar('EmailAddress'))) {
			$this->doReturn("MyResult=Error&MyResultDesc=Invalid Email&ClientID=0&FFID=0");
		}
		
		// is the campaign they are signing up for still active?
		$campaignDetails = $campaign->getInfoAll(Yunk::getPostVar('CampaignID'));
		if ($campaignDetails['CampaignStatus'] == "INACTIVE") {
			$this->doReturn("MyResult=Error&MyResultDesc=InActive Campaign&ClientID=0&FFID=0");
		}
		
		// is the product for this campaign still active?
		$productDetails = $product->getInfoAll($campaignDetails['ProductID']);
		if ($productDetails['ProductStatus'] == "INACTIVE") {
			$this->doReturn("MyResult=Error&MyResultDesc=InActive Product&ClientID=0&FFID=0");
		}
		
		// now we check to see if this is a conversion from partial data or a fresh client
		if (Yunk::getPostVar('ClientID') != NOTSET) {
			$clientID = Yunk::getPostVar('ClientID');
		} else {
			// then add the client
			$clientID = $client->addClient(Yunk::getPostVar('FirstName'),Yunk::getPostVar('LastName'),Yunk::getPostVar('EmailAddress'),$campaignDetails['ProductID']);
		}
		
		// set default descriptor
		$merchantDescriptor = '';
		
		if ($clientID != 0) { // was the client successfully created
			// now build an array with fields to update
			$cFields = array();
			$cFields['HomePhone'] = (Yunk::getPostVar('HomePhone') != NOTSET) ? Yunk::getPostVar('HomePhone') : '';
			$cFields['WorkPhone'] = (Yunk::getPostVar('WorkPhone') != NOTSET) ? Yunk::getPostVar('WorkPhone') : '';
			$cFields['CellPhone'] = (Yunk::getPostVar('CellPhone') != NOTSET) ? Yunk::getPostVar('CellPhone') : '';
			$cFields['ShippingAddress1'] = (Yunk::getPostVar('ShippingAddress1') != NOTSET) ? Yunk::getPostVar('ShippingAddress1') : Yunk::getPostVar('BillAddress');
			$cFields['ShippingAddress2'] = (Yunk::getPostVar('ShippingAddress2') != NOTSET) ? Yunk::getPostVar('ShippingAddress2') : '';
			$cFields['ShippingCity'] = (Yunk::getPostVar('ShippingCity') != NOTSET) ? Yunk::getPostVar('ShippingCity') : Yunk::getPostVar('BillCity');
			$cFields['ShippingState'] = (Yunk::getPostVar('ShippingState') != NOTSET) ? Yunk::getPostVar('ShippingState') : Yunk::getPostVar('BillState');
			$cFields['ShippingZip'] = (Yunk::getPostVar('ShippingZip') != NOTSET) ? Yunk::getPostVar('ShippingZip') : Yunk::getPostVar('BillZip');
			$cFields['ShippingCountry'] = (Yunk::getPostVar('ShippingCountry') != NOTSET) ? Yunk::getPostVar('ShippingCountry') : Yunk::getPostVar('BillCountry');
			$cFields['IPAddress'] = (Yunk::getPostVar('IPAddress') != NOTSET) ? Yunk::getPostVar('IPAddress') : '';
			$cFields['ReferCompanyID'] = (Yunk::getPostVar('ReferCompanyID') != NOTSET) ? Yunk::getPostVar('ReferCompanyID') : '0';
			$cFields['LeadID'] = (Yunk::getPostVar('LeadID') != NOTSET) ? Yunk::getPostVar('LeadID') : '0';
			$cFields['LastName'] = Yunk::getPostVar('LastName');
			$cFields['CampaignID'] = Yunk::getPostVar('CampaignID');
			
			// we need to mask the card number and get 1st and last 4 if it has been sent
			if (Yunk::getPostVar('CardNum') != NOTSET) {
				// first get 1st and last 4
				$cFields['First4'] = substr(Yunk::getPostVar('CardNum'),0,4);
				$cFields['Last4'] = substr(Yunk::getPostVar('CardNum'),-4,4);
				// now we build the masked num
				$cFields['MaskedCard'] = $cFields['First4'].'****'.$cFields['Last4'];
			}
			
			$cFields['PublisherID'] = (Yunk::getPostVar('PublisherID') != NOTSET) ? Yunk::getPostVar('PublisherID') : 0;
			$cFields['SubID'] = (Yunk::getPostVar('SubID') != NOTSET) ? Yunk::getPostVar('SubID') : 0;
			$cFields['ClickID'] = (Yunk::getPostVar('ClickID') != NOTSET) ? Yunk::getPostVar('ClickID') : 0;
			$cFields['LandingPageID'] = (Yunk::getPostVar('LandingPageID') != NOTSET) ? Yunk::getPostVar('LandingPageID') : 0;
			
			$cFields['CompanyID'] = $productDetails['CompanyID'];
			
			$client->setInfoArray($cFields,$clientID);
			
			// convert lead data
			if ($cFields['LeadID'] != 0) {
			
			 	// move notes
			 	$leadNoteList = $leadNote->moveLeadNotesToClient($cFields['LeadID'],$clientID);
			 	
			 	// change lead status
			 	$lead->setInfoArray(array('Status' => 'Enrolled'),$cFields['LeadID']);
			 	
			}
			
			// now we update any campaign fields
			$fieldList = $campaignField->getCampaignFieldList(Yunk::getPostVar('CampaignID'));
			foreach ($fieldList as $myField) {
				// did they send over this field?
				if (Yunk::getPostVar($myField['FieldName']) != NOTSET) {
					$clientField->addClientField($clientID,$myField['CampaignFieldID'],Yunk::getPostVar($myField['FieldName']));
				}
			}
			
			
			
			if (Yunk::getPostVar('CardNum') != NOTSET && Yunk::getPostVar('CardNum') != '') {
					$billCountry = (Yunk::getPostVar('BillCountry') != NOTSET) ? Yunk::getPostVar('BillCountry') : 'US';
			
					// save payment info
					$clientPayment = Yunk::getModel('ClientPaymentData');
					$clientPayment->addClientPaymentRecord($clientID,Yunk::getPostVar('FirstName').' '.Yunk::getPostVar('LastName'),Yunk::getPostVar('FirstName'),Yunk::getPostVar('LastName'),Yunk::getPostVar('BillAddress'),Yunk::getPostVar('BillCity'),Yunk::getPostVar('BillState'),Yunk::getPostVar('BillZip'),$billCountry,Yunk::getPostVar('CardType'),Yunk::getPostVar('ExpMonth'),Yunk::getPostVar('ExpYear'),Yunk::getPostVar('CardNum'));
					
			}
			
			// now add payment info or process charge if applicable?
			if (in_array($campaignDetails['CampaignType'], $campaignCharge)) {
				// make sure card number was sent
				if (Yunk::getPostVar('CardNum') != NOTSET) {
					
					// get list of merchant accounts for this product
					$productMerchant = Yunk::getModel('ProductMerchantData');
					$merchantList = $productMerchant->getProductBalanceMerchantList($campaignDetails['ProductID']);
					
					// now we pick the merchant that we need to use for this transaction
					// if there is more than one merchant we need to balance
					$useMerchant = pick_merchant($merchantList,$campaignDetails['ProductID'],true);
					
					if (!$useMerchant) {
						$this->doReturn("MyResult=Error&MyResultDesc=Merchant Not Found&ClientID={$clientID}&FFID=0");
					}
					
					// get payment information from campaign
					$billAmount = $campaignDetails['BillAmount'];
					
					// create invoice object
					$invoice = Yunk::getModel('ClientInvoiceData');
					
					// make sure we are supposed to be running an initial charge
					if ($billAmount > 0) {
						// first we create the initial invoice
						$invoiceID = $invoice->addInvoice($clientID,Yunk::getPostVar('CampaignID'),Yunk::getPostVar('PublisherID'),Yunk::getPostVar('SubID'),$billAmount,1);
			
						// include the plugin code for our merchant gateway
						$gateway = Yunk::getModel('GatewayData');
						$gatewayPlugin = $gateway->getInfo('PluginName',$useMerchant['GatewayID']);
						
						$paymentGateway = Yunk::getObject($gatewayPlugin);
						
						$billCountry = (Yunk::getPostVar('BillCountry') != NOTSET) ? Yunk::getPostVar('BillCountry') : 'US';
						
						// create our payment array to send to the gateway
						$paymentInfo = array();
						$paymentInfo['CardNum'] = Yunk::getPostVar('CardNum');
						$paymentInfo['ExpDate'] = Yunk::getPostVar('ExpMonth').'/'.Yunk::getPostVar('ExpYear');
						$paymentInfo['Description'] = Yunk::getPostVar('CampaignID').' - '.$clientID;
						$paymentInfo['Amount'] = $billAmount;
						$paymentInfo['FirstName'] = Yunk::getPostVar('FirstName');
						$paymentInfo['LastName'] = Yunk::getPostVar('LastName');
						$paymentInfo['Address'] = Yunk::getPostVar('BillAddress');
						$paymentInfo['City'] = Yunk::getPostVar('BillCity');
						$paymentInfo['State'] = Yunk::getPostVar('BillState');
						$paymentInfo['Zip'] = Yunk::getPostVar('BillZip');
						$paymentInfo['Country'] = $billCountry;
						
						// create our merchant array to send to the gateway
						$merchantInfo = array();
						$merchantInfo = $useMerchant;
						
						
								
						// now we process the initial payment
						$responseCode = $paymentGateway->doCharge($paymentInfo,$merchantInfo);
						$myResult = $responseCode['Result'];
						$myResultDesc = $responseCode['ResultText'];
						
						// save the result
						switch ($responseCode['Result']) {
							case 'Approved':
								$invoice->setInvoicePaid($invoiceID,$responseCode['ResultText'],$responseCode['TransactionID'],$responseCode['FullResponse'],$merchantInfo['MerchantID'],$merchantInfo['RatingID']);
							break;
							case 'Declined':
								$invoice->setInvoiceDeclined($invoiceID,$responseCode['ResultText'],$responseCode['TransactionID'],$responseCode['FullResponse'],$merchantInfo['MerchantID'],$merchantInfo['RatingID']);
							break;
							case 'Error':
							default:
								$invoice->setInvoiceError($invoiceID,$responseCode['ResultText'],$responseCode['TransactionID'],$responseCode['FullResponse'],$merchantInfo['MerchantID'],$merchantInfo['RatingID']);
							break;
						}
						
						$merchantDescriptor = $merchantInfo['Descriptor'];
						
						
					} else {
						$myResult = 'Approved';
						$myResultDesc = 'No Initial Charge';
					}
					
					// set up recurring billing if campaign type=1 and we have a correct interval set up
					if ($campaignDetails['CampaignType'] == 2 && $campaignDetails['BillInterval'] != 'One Time' && $myResult == 'Approved' && $campaignDetails['BillAmountFirstRecur'] > 0) {
						// add new invoice for recurring billing
						$newInvoiceID = $invoice->addInvoice($clientID,Yunk::getPostVar('CampaignID'),Yunk::getPostVar('PublisherID'),Yunk::getPostVar('SubID'),$campaignDetails['BillAmountFirstRecur'],2);
						// update sub id if available
						if (Yunk::getPostVar('SubID2') != NOTSET) {
							$invoice->setInfo('SubID2',Yunk::getPostVar('SubID2'),$newInvoiceID);
						}
					}
				} else {
					$myResult = 'Declined';
					$myResultDesc = 'No Payment Details Sent';
				}
			} else {
				$myResult = 'Approved';
				$myResultDesc = 'Free Transaction';	
			}
			
			// add campaign if approved?
			if ($myResult == 'Approved') {
				// now we set some fields to indicate the conversion
				$cFields = array();
				$cFields['IsPartial'] = '0';
				$cFields['CreatedDate'] = $myDate->formatFromString(FMT_DATEMYSQL,"Now");
				$client->setInfoArray($cFields,$clientID);	
			
				// add the campaign
				$clientCampaignID = $clientCampaign->addClientCampaign($clientID,Yunk::getPostVar('CampaignID'),0);
				
				// now build an array with fields to update
				$cFields = array();
				
				$cFields['PublisherID'] = (Yunk::getPostVar('PublisherID') != NOTSET) ? Yunk::getPostVar('PublisherID') : 0;
				$cFields['SubID'] = (Yunk::getPostVar('SubID') != NOTSET) ? Yunk::getPostVar('SubID') : 0;
				$cFields['ClickID'] = (Yunk::getPostVar('ClickID') != NOTSET) ? Yunk::getPostVar('ClickID') : 0;
				$cFields['LandingPageID'] = (Yunk::getPostVar('LandingPageID') != NOTSET) ? Yunk::getPostVar('LandingPageID') : 0;
				
				$cFields['ProductID'] = $campaignDetails['ProductID'];
				
				$clientCampaign->setInfoArray($cFields,$clientCampaignID);
				
				// get client details
				$clientDetails = $client->getInfoAll($clientID);
				
				$billCountry = (Yunk::getPostVar('BillCountry') != NOTSET) ? Yunk::getPostVar('BillCountry') : 'US';
				
				$clientDetails['BillAddress'] = Yunk::getPostVar('BillAddress');
				$clientDetails['BillCity'] = Yunk::getPostVar('BillCity');
				$clientDetails['BillState'] = Yunk::getPostVar('BillState');
				$clientDetails['BillZip'] = Yunk::getPostVar('BillZip');
				$clientDetails['BillCountry'] = $billCountry;
				$clientDetails['OrderURL'] = (Yunk::getPostVar('OrderURL') != NOTSET) ? Yunk::getPostVar('OrderURL') : '';
				$clientDetails['CardCode'] = (Yunk::getPostVar('CardCode') != NOTSET) ? Yunk::getPostVar('CardCode') : '';
				
				if (Yunk::getPostVar('CampaignID') == 31) {
					$myMail = Yunk::getObject('PHPMailer');
		
					$emailSubject = 'Welcome to Upper Limit Aviation';
					
					$emailText = '<img src="http://www.upperlimitaviation.edu/templates/motion/images/logo.png" />
					
					<p>My name is Danielle Bourdeaux and I am with student services at Upper Limit Aviation.  I am excited to introduce myself to you and extend my assistance in any way that you may need.  I will be following you throughout your enrollment and educational endeavor here at ULA.  I am available to assist you and your spouse with anything that pops up.  Some services are:</p>
		
		<ul>
		<li>Locating housing/accommodations</li>
		<li>Locating Childcare </li>
		<li>Finding community resources</li>
		<li>Resume writing</li>
		<li>Budgeting</li>
		<li>Job search assistance</li>
		<li>Answering questions/addressing concerns</li>
		<li>Campus tours</li>
		<li>Goal setting</li>
		</ul>
		
		<p>I have many resources available.  All I ask is that if things start to get hard, come to me as soon as possible.    It is my goal to help you achieve your goals.</p>
		<p>Feel free to contact me via email at danielle@upperlimitaviation.edu or call 801-746-1565 with any questions.</p>
		
		<p>If you have not already registered at Salt Lake Community College, or Mid-South Community College, please immediately go to www.slcc.edu and click on apply now on the right side or www.midsouthcc.edu and click apply here.  You will create an account and do an enrollment form.  If you have not done FAFSA, go to www.fafsa.ed.gov and start a new FAFSA.</p>
		
		<p>For the GI Bill or FAFSA, you will need the following information:</p>
		
		<p>Salt Lake Community College<br />
		4600 South Redwood Rd<br />
		Salt Lake City, UT 84123<br />
		801-957-7522<br />
		SLCC School Code:  005220</p>
			
		<p>Or </p>
		
		<p>Mid-South Community College<br />
		2000 West Broadway Ave<br />
		West Memphis, AR 72301<br />
		870-733-6740<br />
		MSCC School Code:  015862</p>
		
		<p>Please send me back an email with your weight and shirt size so that I can send out your welcome packet.</p>
		
		
		<p>Best Regards,<br />
		
		Danielle Bourdeaux</p>
					';
			
					$myMail->AddReplyTo("danielle@upperlimitaviation.edu","Upper Limit Aviation");
					$myMail->SetFrom('danielle@upperlimitaviation.edu', 'Upper Limit Aviation');
					$myMail->AddAddress(Yunk::getPostVar('EmailAddress'), "");
					
					
					$myMail->Subject = $emailSubject;
					$myMail->IsHTML(true);
					$myMail->Body = $emailText;
					$myMail->Send();
					$myMail = NULL;
				}
				
				// create objects
				$productService = Yunk::getModel('ProductServiceData');
				$productServiceArg = Yunk::getModel('ProductServiceArgData');
				
				// get list of services for this product
				$productServiceList = $productService->getProductServiceList($campaignDetails['ProductID']);
				
				$ffID = 0;
				
				// loop through product services
				foreach ($productServiceList as $myService) {
					if ($myService['ServiceType'] == 'POSTSIGNUP') {
						// this is a post web service for canceling a product, lets run it now
						$postURL = $myService['ServiceURL'];
							
						$postVarList = array();
							
						// get the argument list
						$argList = $productServiceArg->getProductServiceArgList($myService['ProductServiceID']);
						foreach ($argList as $myArg) {
							if ($myArg['ValFieldName'] == 'Custom') {
								$postVarList[$myArg['ArgName']] = $myArg['ValCustom'];
							} else {
								$postVarList[$myArg['ArgName']] = $clientDetails[$myArg['ValFieldName']];
							}
						}
						
						$Rec_Data = Yunk::doCURL($postURL,$postVarList);
						
						if ($postURL != 'http://www.therapyinsider.com/api/sendwelcome/') {
							$ffID = $Rec_Data;
						}
					} elseif ($myService['ServiceType'] == 'CSVSIGNUP') {
						// add to the queue
						$serviceQueue = Yunk::getModel('ServiceQueueData');
						$serviceQueue->addQueue($myService['ProductServiceID'],$clientDetails['ClientID'],$campaignDetails['ProductID']);
					}
				}
				
				// update campaign record to display fulfillment id
				$clientCampaign->setInfo('FulfillmentID',$ffID,$clientCampaignID);
			}
			
			// send e-mail for new lead
			$myMail = Yunk::getObject('PHPMailer');
		
			$emailSubject = 'New Client for Campaign: '.$campaignDetails['CampaignName'];
			
			$emailText = '
			New LMS Client for Campaign: '.$campaignDetails['CampaignName'].'! 
			
			-------------------------------------  
			Client Information
			-------------------------------------  
			Name '.Yunk::getPostVar('FirstName').' '.Yunk::getPostVar('LastName').' 
			Email: '.Yunk::getPostVar('EmailAddress').'
			Home Phone: '.$cFields['HomePhone'].' 
			Work Phone: '.$cFields['WorkPhone'].'
			Cell Phone: '.$cFields['CellPhone'].'
			
			--------------------------------------
			More details can be found by logging 
			into your account at www.therapyinsider.com
			______________________________________
			
			Thanks,
			The Therapy Insider Team
			
			';
	
			$myMail->AddReplyTo("delivery@therapyinsider.com","Therapy Insider LMS");
			$myMail->SetFrom('delivery@therapyinsider.com', 'Therapy Insider LMS');
			$myMail->AddAddress('ericyunker@gmail.com', "");
			$myMail->AddAddress('craig@zioneducationalsystems.com', "");
			
			switch ($productDetails['CompanyID']) {
				case 29: // upper limit aviation
					$myMail->AddAddress('mesha@upperlimitaviation.edu', "");
					$myMail->AddAddress('archie@upperlimitaviation.edu', "");
					$myMail->AddAddress('leads@upperlimitaviation.edu', "");
					$myMail->AddAddress('regan@upperlimitaviation.edu', "");
					
					$myMail->Subject = $emailSubject;
					$myMail->IsHTML(false);
					$myMail->Body = $emailText;
					$myMail->Send();
				break;
			}
			
			
			$myMail = NULL;
			
			$queryString = 'ClientID='.$clientID.'&MyResult='.$myResult.'&MyResultDesc='.$myResultDesc.'&FFID='.$ffID.'&MerchantDescriptor='.$merchantDescriptor;
			$this->doReturn($queryString);
		
		} else {
			
			// get error message
			//$myError = $client->errorMessage;
			// return data
			$queryString = 'MyResult=Error&MyResultDesc=Error&ClientID=0&FFID=0';
			$this->doReturn($queryString);
			
		}
		
	}
	
}

?>