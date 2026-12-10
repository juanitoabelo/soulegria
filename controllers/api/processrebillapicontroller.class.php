<?php

class ProcessRebillAPIController extends YunkAPIController
{

	public function doAPI() {
		
		// create needed objects
		$client = Yunk::getModel('ClientData');
		$product = Yunk::getModel('ProductData');
		$campaign = Yunk::getModel('CampaignData');
		$clientPayment = Yunk::getModel('ClientPaymentData');
		$clientCampaign = Yunk::getModel('ClientCampaignData');
		$invoice = Yunk::getModel('ClientInvoiceData');
		$myDate = Yunk::getObject('Date');
		$productMerchant = Yunk::getModel('ProductMerchantData');
		$merchant = Yunk::getModel('MerchantData');
		$gateway = Yunk::getModel('GatewayData');
		
		// include the plugin code for our merchant gateway
		//$paymentGateway = new MyPlugin();
		
		// get the list of all products in the system
		$productList = $product->getProductListAll();
		
		foreach ($productList as $myProduct) {
		
			echo 'Checking '.$myProduct['ProductName'].'<br />';
		
			// only process charges for active products
			if ($myProduct['ProductStatus'] == 'Active') {
				echo '... its active<br />';
				// get list of merchant accounts for this product
				$merchantList = $productMerchant->getProductBalanceMerchantList($myProduct['ProductID']);
				
				// now we need to loop through all campaigns for this product
				$campaignList = $campaign->getCampaignListByProduct($myProduct['ProductID']);
				
				foreach ($campaignList as $myCampaign) {
					echo '... checking campaign '.$myCampaign['CampaignName'].' <br />';
					echo '... ... '.$myCampaign['BillInterval'].' <br />';
					// does this campaign need recurring billing run?
					if ($myCampaign['CampaignType'] == 2 && $myCampaign['BillInterval'] != 'One Time') {
					
						/*************************************************************
						*** first we run initial rebills following the trial period***
						*************************************************************/
					
						echo '... ... Running Trial Charges for '.$myCampaign['BillTrialDays'].' days on '.$myProduct['ProductName'].'<br />';
					
						// now we need to get the cut off date for processing this products invoices
						$beforeDate = $myDate->formatFromString(FMT_DATEMYSQL,"-{$myCampaign['BillTrialDays']} days");
						echo '... ... ... fetching invoices created before '.$beforeDate.'<br />';
						
						// get the invoice list to process now
						$processInvoiceList = $invoice->getProcessInvoiceList($myCampaign['CampaignID'],$beforeDate,true);
						foreach ($processInvoiceList as $myInvoice) {
							echo '... ... ... is client '.$myInvoice['ClientID'].' still subscribed? <br />';
							// make sure client is still subscribed to this product
							if ($clientCampaign->checkClientCampaign($myInvoice['ClientID'],$myInvoice['CampaignID'])) {
								echo '... ... ... yes <br />';
								// before doing load balancing lets see if we can re-use the last merchant account used
								$lastMerchantID = $invoice->getLastInvoiceMerchantID($myInvoice['ClientID'],$myInvoice['CampaignID'],$myInvoice['ChargeNum']);
								
								// make sure that lastmerchantid is not 0 and that the merchant account is not at its limit
								if ($lastMerchantID != 0 && check_merchant_limit($lastMerchantID)) {
									$useMerchant = $merchant->getInfoAll($lastMerchantID);
								} else {
									// if needed, we pick the merchant that we need to use for this transaction
									$useMerchant = pick_merchant($merchantList,$myProduct['ProductID'],true);
								}
								
								// get client payment info
								$payDetails = $clientPayment->getClientPaymentRecord($myInvoice['ClientID']);
								echo '... ... ... charging client '.$myInvoice['InvoiceAmount'].' using '.$useMerchant['MerchantName'].'<br />';
								//var_dump($payDetails);
								//var_dump($myInvoice);
								echo '<br /><br />';
								
								// initiate the gateway object
								$gatewayPlugin = $gateway->getInfo('PluginName',$useMerchant['GatewayID']);
								$paymentGateway = new $gatewayPlugin();
								
								// create our payment array to send to the gateway
								$paymentInfo = array();
								$paymentInfo['CardNum'] = $payDetails['CardNum'];
								$paymentInfo['ExpDate'] = $payDetails['BillExpMonth'].'/'.$payDetails['BillExpYear'];
								$paymentInfo['Description'] = $myInvoice['CampaignID'].' - '.$myInvoice['ClientID'];
								$paymentInfo['Amount'] = $myInvoice['InvoiceAmount'];
								$paymentInfo['FirstName'] = $payDetails['BillFirstName'];
								$paymentInfo['LastName'] = $payDetails['BillLastName'];
								$paymentInfo['Address'] = $payDetails['BillAddress1'];
								$paymentInfo['City'] = $payDetails['BillCity'];
								$paymentInfo['State'] = $payDetails['BillState'];
								$paymentInfo['Zip'] = $payDetails['BillZip'];
								$paymentInfo['Country'] = $payDetails['BillCountry'];
		
								// now we process the initial payment
								$responseCode = $paymentGateway->doCharge($paymentInfo,$useMerchant);
								$myResult = $responseCode['Result'];
								$myResultDesc = $responseCode['ResultText'];
									
								// save the result
								switch ($responseCode['Result']) {
									case 'Approved':
										$invoice->setInvoicePaid($myInvoice['ClientInvoiceID'],$responseCode['ResultText'],$responseCode['TransactionID'],$responseCode['FullResponse'],$useMerchant['MerchantID'],$useMerchant['RatingID']);
										
										// perform any required web service calls
										ws_bill($myInvoice['ClientID'],$myProduct['ProductID']);
									break;
									case 'Declined':
										$invoice->setInvoiceDeclined($myInvoice['ClientInvoiceID'],$responseCode['ResultText'],$responseCode['TransactionID'],$responseCode['FullResponse'],$useMerchant['MerchantID'],$useMerchant['RatingID']);
									break;
									case 'Error':
									default:
										$invoice->setInvoiceError($myInvoice['ClientInvoiceID'],$responseCode['ResultText'],$responseCode['TransactionID'],$responseCode['FullResponse'],$useMerchant['MerchantID'],$useMerchant['RatingID']);
									break;
								}
							 	echo '... ... ... '.$responseCode['Result'].'<br />';
								
					
								// set up recurring billing if campaign type=2 and we have a correct interval set up
								if ($myCampaign['CampaignType'] == 2 && $myCampaign['BillInterval'] != 'One Time' && $myResult == 'Approved' && $myCampaign['BillAmountRecur'] > 0) {
									// add new invoice for recurring billing
									$newInvoiceID = $invoice->addInvoice($myInvoice['ClientID'],$myCampaign['CampaignID'],$myInvoice['PublisherID'],$myInvoice['SubID'],$myCampaign['BillAmountRecur'],3);
									// update sub id if available
							//		$invoice->setInfo('SubID2',$myInvoice['SubID2'],$newInvoiceID);
									echo '... ... ... new invoice added<br />';
								} elseif ($myResult != 'Approved' && $myCampaign['RetryNum'] > 0) {
									// add retry invoice
									$invoiceID = $invoice->addInvoice($myInvoice['ClientID'],$myCampaign['CampaignID'],$myInvoice['PublisherID'],$myInvoice['SubID'],$myInvoice['InvoiceAmount'],2);
									// mark this as a retry
									$updateArray = array('IsRetry' => 1,'RetryNum' => 1);
									$invoice->setInfoArray($updateArray,$invoiceID);
									echo '... ... ... retry invoice added<br />';
								} elseif ($myResult != 'Approved') {
									// de-activate the campaign for this client
									
									// get the client campaign id
									$clientCampaignID = $clientCampaign->getClientCampaignID($myInvoice['ClientID'],$myCampaign['CampaignID']);
									
									// remove the client campaign
									$clientCampaign->removeClientCampaign($clientCampaignID);
					
									// perform any required web service calls
									ws_cancel($myInvoice['ClientID'],$myProduct['ProductID'],$clientCampaignID);
									echo '... ... ... client campaign canceled<br />';
								}
								
							}
						}
						
						/***********************************************
						******* then we run our regular schedule *******
						***********************************************/
						
						echo '... ... Running Rebill for '.$myCampaign['BillInterval'].' on '.$myProduct['ProductName'].'<br />';
						// now we need to get the cut off date for processing this products invoices
						$beforeDate = $myDate->formatFromString(FMT_DATEMYSQL,"-{$myCampaign['BillInterval']}");
						echo '... ... ... fetching invoices created before '.$beforeDate.'<br />';
						
						// get the invoice list to process now
						$processInvoiceList = $invoice->getProcessInvoiceList($myCampaign['CampaignID'],$beforeDate,false);
						foreach ($processInvoiceList as $myInvoice) {
							echo '... ... ...  is client still subscribed? <br />';
							// make sure client is still subscribed to this product
							if ($clientCampaign->checkClientCampaign($myInvoice['ClientID'],$myInvoice['CampaignID'])) {
								echo '... ... ... yes <br />';
								// before doing load balancing lets see if we can re-use the last merchant account used
								$lastMerchantID = $invoice->getLastInvoiceMerchantID($myInvoice['ClientID'],$myInvoice['CampaignID'],$myInvoice['ChargeNum']);
								
								// make sure that lastmerchantid is not 0 and that the merchant account is not at its limit
								if ($lastMerchantID != 0 && check_merchant_limit($lastMerchantID)) {
									$useMerchant = $merchant->getInfoAll($lastMerchantID);
								} else {
									// if needed, we pick the merchant that we need to use for this transaction
									$useMerchant = pick_merchant($merchantList,$myProduct['ProductID'],true);
								}
								
								// get client payment info
								$payDetails = $clientPayment->getClientPaymentRecord($myInvoice['ClientID']);
								echo '... ... ... charging client '.$myInvoice['InvoiceAmount'].' using '.$useMerchant['MerchantName'].'<br />';
								//var_dump($payDetails);
								//var_dump($myInvoice);
								echo '<br /><br />';
								
								// initiate the gateway object
								$gatewayPlugin = $gateway->getInfo('PluginName',$useMerchant['GatewayID']);
								$paymentGateway = new $gatewayPlugin();
								
								// create our payment array to send to the gateway
								$paymentInfo = array();
								$paymentInfo['CardNum'] = $payDetails['CardNum'];
								$paymentInfo['ExpDate'] = $payDetails['BillExpMonth'].'/'.$payDetails['BillExpYear'];
								$paymentInfo['Description'] = $myInvoice['CampaignID'].' - '.$myInvoice['ClientID'];
								$paymentInfo['Amount'] = $myInvoice['InvoiceAmount'];
								$paymentInfo['FirstName'] = $payDetails['BillFirstName'];
								$paymentInfo['LastName'] = $payDetails['BillLastName'];
								$paymentInfo['Address'] = $payDetails['BillAddress1'];
								$paymentInfo['City'] = $payDetails['BillCity'];
								$paymentInfo['State'] = $payDetails['BillState'];
								$paymentInfo['Zip'] = $payDetails['BillZip'];
								$paymentInfo['Country'] = $payDetails['BillCountry'];
								
																		
								// now we process the initial payment
								$responseCode = $paymentGateway->doCharge($paymentInfo,$useMerchant);
								$myResult = $responseCode['Result'];
								$myResultDesc = $responseCode['ResultText'];
						
								// save the result
								switch ($responseCode['Result']) {
									case 'Approved':
										$invoice->setInvoicePaid($myInvoice['ClientInvoiceID'],$responseCode['ResultText'],$responseCode['TransactionID'],$responseCode['FullResponse'],$useMerchant['MerchantID'],$useMerchant['RatingID']);
										
										// perform any required web service calls
										ws_bill($myInvoice['ClientID'],$myProduct['ProductID']);
									break;
									case 'Declined':
										$invoice->setInvoiceDeclined($myInvoice['ClientInvoiceID'],$responseCode['ResultText'],$responseCode['TransactionID'],$responseCode['FullResponse'],$useMerchant['MerchantID'],$useMerchant['RatingID']);
									break;
									case 'Error':
									default:
										$invoice->setInvoiceError($myInvoice['ClientInvoiceID'],$responseCode['ResultText'],$responseCode['TransactionID'],$responseCode['FullResponse'],$useMerchant['MerchantID'],$useMerchant['RatingID']);
									break;
								}
								echo '... ... ... '.$responseCode['Result'].'<br />';
								
					
								// set up recurring billing if campaign type=2 and we have a correct interval set up
								if ($myCampaign['CampaignType'] == 2 && $myCampaign['BillInterval'] != 'One Time' && $myResult == 'Approved') {
									// add new invoice for recurring billing
									$newInvoiceID = $invoice->addInvoice($myInvoice['ClientID'],$myCampaign['CampaignID'],$myInvoice['PublisherID'],$myInvoice['SubID'],$myInvoice['InvoiceAmount'],$myInvoice['ChargeNum']+1);
									// update sub id if available
				//					$invoice->setInfo('SubID2',$myInvoice['SubID2'],$newInvoiceID);
									echo '... ... ... new invoice added <br />';
								} elseif ($myResult != 'Approved' && $myCampaign['RetryNum'] > 0) {
									// add retry invoice
									$invoiceID = $invoice->addInvoice($myInvoice['ClientID'],$myCampaign['CampaignID'],$myInvoice['PublisherID'],$myInvoice['SubID'],$myInvoice['InvoiceAmount'],$myInvoice['ChargeNum']);
									// mark this as a retry
									$updateArray = array('IsRetry' => 1,'RetryNum' => 1);
									$invoice->setInfoArray($updateArray,$invoiceID);
									echo '... ... ... retry invoice added <br />';
								} elseif ($myResult != 'Approved') {
									// de-activate the campaign for this client
									
									// get the client campaign id
									$clientCampaignID = $clientCampaign->getClientCampaignID($myInvoice['ClientID'],$myCampaign['CampaignID']);
									
									// remove the client campaign
									$clientCampaign->removeClientCampaign($clientCampaignID);
					
									// perform any required web service calls
									ws_cancel($myInvoice['ClientID'],$myProduct['ProductID'],$clientCampaignID);
									echo '... ... ... client campaign canceled <br />';
								}
								
							}
						}
						
						/*********************************************
						*********process retry invoices***************
						*********************************************/
						
						echo '... ... Running Retry for '.$myCampaign['BillInterval'].' on '.$myProduct['ProductName'].'<br />';
						// now we need to get the cut off date for processing this products invoices
						$beforeDate = $myDate->formatFromString(FMT_DATEMYSQL,"-{$myCampaign['RetryIntervalDays']} Days");
						echo '... ... ... fetching invoices created before '.$beforeDate.'<br />';
						
						// get the invoice list to process now
						$processInvoiceList = $invoice->getProcessInvoiceRetryList($myCampaign['CampaignID'],$beforeDate);
						foreach ($processInvoiceList as $myInvoice) {
							echo '... ... ... is client still subscribed? <br />';
							// make sure client is still subscribed to this product
							if ($clientCampaign->checkClientCampaign($myInvoice['ClientID'],$myInvoice['CampaignID'])) {
								echo '... ... ...  yes <br />';
								// before doing load balancing lets see if we can re-use the last merchant account used
								$lastMerchantID = $invoice->getLastInvoiceMerchantID($myInvoice['ClientID'],$myInvoice['CampaignID'],$myInvoice['ChargeNum']);
								
								// make sure that lastmerchantid is not 0 and that the merchant account is not at its limit
								if ($lastMerchantID != 0 && check_merchant_limit($lastMerchantID)) {
									$useMerchant = $merchant->getInfoAll($lastMerchantID);
								} else {
									// if needed, we pick the merchant that we need to use for this transaction
									$useMerchant = pick_merchant($merchantList,$myProduct['ProductID'],true);
								}
								
								// get client payment info
								$payDetails = $clientPayment->getClientPaymentRecord($myInvoice['ClientID']);
								echo '... ... ... charging client '.$myInvoice['InvoiceAmount'].' using '.$useMerchant['MerchantName'].'<br />';
								//var_dump($payDetails);
								//var_dump($myInvoice);
								echo '<br /><br />';
								
								// initiate the gateway object
								$gatewayPlugin = $gateway->getInfo('PluginName',$useMerchant['GatewayID']);
								$paymentGateway = new $gatewayPlugin();
								
								// create our payment array to send to the gateway
								$paymentInfo = array();
								$paymentInfo['CardNum'] = $payDetails['CardNum'];
								$paymentInfo['ExpDate'] = $payDetails['BillExpMonth'].'/'.$payDetails['BillExpYear'];
								$paymentInfo['Description'] = $myInvoice['CampaignID'].' - '.$myInvoice['ClientID'];
								$paymentInfo['Amount'] = $myInvoice['InvoiceAmount'];
								$paymentInfo['FirstName'] = $payDetails['BillFirstName'];
								$paymentInfo['LastName'] = $payDetails['BillLastName'];
								$paymentInfo['Address'] = $payDetails['BillAddress1'];
								$paymentInfo['City'] = $payDetails['BillCity'];
								$paymentInfo['State'] = $payDetails['BillState'];
								$paymentInfo['Zip'] = $payDetails['BillZip'];
								$paymentInfo['Country'] = $payDetails['BillCountry'];
								
								// now we process the initial payment
								$responseCode = $paymentGateway->doCharge($paymentInfo,$useMerchant);
								$myResult = $responseCode['Result'];
								$myResultDesc = $responseCode['ResultText'];
						
								// save the result
								switch ($responseCode['Result']) {
									case 'Approved':
										$invoice->setInvoicePaid($myInvoice['ClientInvoiceID'],$responseCode['ResultText'],$responseCode['TransactionID'],$responseCode['FullResponse'],$useMerchant['MerchantID'],$useMerchant['RatingID']);
										
										// perform any required web service calls
										ws_bill($myInvoice['ClientID'],$myProduct['ProductID']);
									break;
									case 'Declined':
										$invoice->setInvoiceDeclined($myInvoice['ClientInvoiceID'],$responseCode['ResultText'],$responseCode['TransactionID'],$responseCode['FullResponse'],$useMerchant['MerchantID'],$useMerchant['RatingID']);
									break;
									case 'Error':
									default:
										$invoice->setInvoiceError($myInvoice['ClientInvoiceID'],$responseCode['ResultText'],$responseCode['TransactionID'],$responseCode['FullResponse'],$useMerchant['MerchantID'],$useMerchant['RatingID']);
									break;
								}
								echo '... ... ... '.$responseCode['Result'].' <br />';
							
								// set up recurring billing if campaign type=2 and we have a correct interval set up
								if ($myCampaign['CampaignType'] == 2 && $myCampaign['BillInterval'] != 'One Time' && $myResult == 'Approved') {
									// add new invoice for recurring billing
									if ($myInvoice['ChargeNum'] == 2) {
										$newInvoiceID = $invoice->addInvoice($myInvoice['ClientID'],$myCampaign['CampaignID'],$myInvoice['PublisherID'],$myInvoice['SubID'],$myCampaign['BillAmountRecur'],3);
									} else {
										$newInvoiceID = $invoice->addInvoice($myInvoice['ClientID'],$myCampaign['CampaignID'],$myInvoice['PublisherID'],$myInvoice['SubID'],$myInvoice['InvoiceAmount'],$myInvoice['ChargeNum']+1);
									}
									// update sub id if available
							//		$invoice->setInfo('SubID2',$myInvoice['SubID2'],$newInvoiceID);
									echo '... ... ... new invoice added <br />';
								} elseif ($myResult != 'Approved' && $myCampaign['RetryNum'] > $myInvoice['RetryNum']) {
									// add retry invoice
									$invoiceID = $invoice->addInvoice($myInvoice['ClientID'],$myCampaign['CampaignID'],$myInvoice['PublisherID'],$myInvoice['SubID'],$myInvoice['InvoiceAmount'],$myInvoice['ChargeNum']);
									// mark this as a retry
									$updateArray = array('IsRetry' => 1,'RetryNum' => $myInvoice['RetryNum'] + 1);
									$invoice->setInfoArray($updateArray,$invoiceID);
									echo '... ... ... retry invoice added <br />';
								} elseif ($myResult != 'Approved') {
									// de-activate the campaign for this client
									
									// get the client campaign id
									$clientCampaignID = $clientCampaign->getClientCampaignID($myInvoice['ClientID'],$myCampaign['CampaignID']);
									
									// remove the client campaign
									$clientCampaign->removeClientCampaign($clientCampaignID);
					
									// perform any required web service calls
									ws_cancel($myInvoice['ClientID'],$myProduct['ProductID'],$clientCampaignID);
									echo '... ... ... cancel client campaign <br />';
								}
								
							}
						}
						
					}	
				}
			}
		}
			
		
		echo 'done';
		die();
		
	}
	
}

?>