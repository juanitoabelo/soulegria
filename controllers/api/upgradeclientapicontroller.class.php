<?php

class UpgradeClientAPIController extends YunkAPIController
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
		echo $queryString;
		die();
		
	}

	public function doAPI() {
		
		// create needed objects
		$client = Yunk::getModel('ClientData');
		$campaign = Yunk::getModel('CampaignData');
		$clientCampaign = Yunk::getModel('ClientCampaignData');
		$product = Yunk::getModel('ProductData');
		$campaignField = Yunk::getModel('CampaignFieldData');
		$clientField = Yunk::getModel('ClientFieldData');
		$clientPayment = Yunk::getModel('ClientPaymentData');
		$myDate = Yunk::getObject('Date');
		
		// set up a list of campaign types that 
		// need to have a charge processed
		$campaignCharge = array();
		$campaignCharge[] = 1;
		$campaignCharge[] = 2;
		
		/*****************************************
		******Preliminary Validation**************
		*****************************************/
		
		// did they send a valid client id?
		if (Yunk::getPostVar('ClientID') == NOTSET) {
			$this->doReturn("MyResult=Error&MyResultDesc=Invalid ClientID&ClientID=0&FFID=0");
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
		
		// set default descriptor
		$merchantDescriptor = '';
		
		$clientID = Yunk::getPostVar('ClientID');
		
		if ($clientID != 0) { // is this a valid client id?
			// now add payment info or process charge if applicable?
			if (in_array($campaignDetails['CampaignType'], $campaignCharge)) {
				// get payment details
				$payDetails = $clientPayment->getClientPaymentRecord($clientID);
				
				// get list of merchant accounts for this product
				$productMerchant = Yunk::getModel('ProductMerchantData');
				$merchantList = $productMerchant->getProductBalanceMerchantList($campaignDetails['ProductID']);
				
				// now we pick the merchant that we need to use for this transaction
				// if there is more than one merchant we need to balance
				$useMerchant = pick_merchant($merchantList,$campaignDetails['ProductID'],true);
					
				// get payment information from campaign
				$billAmount = $campaignDetails['BillAmount'];
				
				// create invoice object
				$invoice = Yunk::getModel('ClientInvoiceData');
				
				// make sure we are supposed to be running an initial charge
				if ($billAmount > 0) {
					// first we create the initial invoice
					$invoiceID = $invoice->addInvoice($clientID,Yunk::getPostVar('CampaignID'),Yunk::getPostVar('PublisherID'),Yunk::getPostVar('SubID'),$billAmount,1);
					
					// update sub id if available
					if (Yunk::getPostVar('SubID2') != NOTSET) {
						$invoice->setInfo('SubID2',Yunk::getPostVar('SubID2'),$invoiceID);
					}
					
					// include the plugin code for our merchant gateway
					$gateway = Yunk::getModel('GatewayData');
					$gatewayPlugin = $gateway->getInfo('PluginName',$useMerchant['GatewayID']);
					
					$paymentGateway = Yunk::getObject($gatewayPlugin);
					
					// create our payment array to send to the gateway
					$paymentInfo = array();
					$paymentInfo['CardNum'] = $payDetails['CardNum'];
					$paymentInfo['ExpDate'] = $payDetails['BillExpMonth'].'/'.$payDetails['BillExpYear'];
					$paymentInfo['Description'] = Yunk::getPostVar('CampaignID').' - '.$clientID;
					$paymentInfo['Amount'] = $billAmount;
					$paymentInfo['FirstName'] = $payDetails['BillFirstName'];
					$paymentInfo['LastName'] = $payDetails['BillLastName'];
					$paymentInfo['Address'] = $payDetails['BillAddress1'];
					$paymentInfo['City'] = $payDetails['BillCity'];
					$paymentInfo['State'] = $payDetails['BillState'];
					$paymentInfo['Zip'] = $payDetails['BillZip'];
					$paymentInfo['Country'] = $payDetails['BillCountry'];
					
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
				$myResult = 'Approved';
				$myResultDesc = 'Free Transaction';	
			}
			
			// add campaign if approved?
			if ($myResult == 'Approved') {
				// get client details
				$clientDetails = $client->getInfoAll($clientID);
				
				$clientDetails['BillAddress'] = $payDetails['BillAddress1'];
				$clientDetails['BillCity'] = $payDetails['BillCity'];
				$clientDetails['BillState'] = $payDetails['BillState'];
				$clientDetails['BillZip'] = $payDetails['BillZip'];
				$clientDetails['BillCountry'] = $payDetails['BillCountry'];
				$clientDetails['OrderURL'] = Yunk::getPostVar('OrderURL');
			
				// add the campaign
				$clientCampaignID = $clientCampaign->addClientCampaign($clientID,Yunk::getPostVar('CampaignID'),1);
				
				// now build an array with fields to update
				$cFields = array();
				
				$cFields['PublisherID'] = (Yunk::getPostVar('PublisherID') != NOTSET) ? Yunk::getPostVar('PublisherID') : 0;
				$cFields['SubID'] = (Yunk::getPostVar('SubID') != NOTSET) ? Yunk::getPostVar('SubID') : 0;
				$cFields['SubID2'] = (Yunk::getPostVar('SubID2') != NOTSET) ? Yunk::getPostVar('SubID2') : 0;
				$cFields['ClickID'] = $clientDetails['ClickID'];
				$cFields['LandingPageID'] = $clientDetails['LandingPageID'];
				$cFields['ProductID'] = $campaignDetails['ProductID'];
				
				$clientCampaign->setInfoArray($cFields,$clientCampaignID);
				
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
						
						if ($postURL != 'https://www.therapyinsider.com/api/sendwelcome/') {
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
			
			$queryString = 'ClientID='.$clientID.'&MyResult='.$myResult.'&MyResultDesc='.$myResultDesc.'&FFID='.$ffID.'&MerchantDescriptor='.$merchantDescriptor;
			$this->doReturn($queryString);
			
		} else {
			
			// get error message
			$myError = 'Invalid ClientID';
			// return data
			$queryString = 'MyResult=Error&MyResultDesc='.$myError.'&ClientID=0&FFID=0';
			$this->doReturn($queryString);
			
		}
		
	}
	
}

?>