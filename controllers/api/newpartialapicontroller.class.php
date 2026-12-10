<?php

class NewPartialAPIController extends YunkAPIController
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
		$myDate = Yunk::getObject('Date');
		
		/*****************************************
		******Preliminary Validation**************
		*****************************************/
		
		// did they send a valid email address?
		if (!validEmail(Yunk::getPostVar('EmailAddress'))) {
			$this->doReturn("MyResult=Error&MyResultDesc=Invalid Email&ClientID=0&FFID=0");
		}
		
		if (Yunk::getPostVar('CampaignID') != NOTSET) {
			// is the campaign they are signing up for still active?
			$campaignDetails = $campaign->getInfoAll(Yunk::getPostVar('CampaignID'));
			if ($campaignDetails['CampaignStatus'] == "INACTIVE") {
				$this->doReturn("MyResult=Error&MyResultDesc=InActive Campaign&ClientID=0&FFID=0");
			}
		} else {
			$campaignDetails['ProductID'] = Yunk::getPostVar('ProductID');
		}
		
		// is the product for this campaign still active?
		$productDetails = $product->getInfoAll($campaignDetails['ProductID']);
		if ($productDetails['ProductStatus'] == "INACTIVE") {
			$this->doReturn("MyResult=Error&MyResultDesc=InActive Product&ClientID=0&FFID=0");
		}
		
		// add the client
		$clientID = $client->addClient(Yunk::getPostVar('FirstName'),Yunk::getPostVar('LastName'),Yunk::getPostVar('EmailAddress'),$campaignDetails['ProductID']);
		
		// now we set some fields to indicate that this is partial data
		$cFields = array();
		$cFields['IsPartial'] = '1';
		$cFields['PartialDate'] = $myDate->formatFromString(FMT_DATEMYSQL,"Now");
		$client->setInfoArray($cFields,$clientID);
		
		if ($clientID != 0) { // was the client successfully created
			// now build an array with fields to update
			$cFields = array();
			$cFields['HomePhone'] = (Yunk::getPostVar('HomePhone') != NOTSET) ? Yunk::getPostVar('HomePhone') : '';
			$cFields['WorkPhone'] = (Yunk::getPostVar('WorkPhone') != NOTSET) ? Yunk::getPostVar('WorkPhone') : '';
			$cFields['CellPhone'] = (Yunk::getPostVar('CellPhone') != NOTSET) ? Yunk::getPostVar('CellPhone') : '';
			$cFields['ShippingAddress1'] = (Yunk::getPostVar('ShippingAddress1') != NOTSET) ? Yunk::getPostVar('ShippingAddress1') : '';
			$cFields['ShippingAddress2'] = (Yunk::getPostVar('ShippingAddress2') != NOTSET) ? Yunk::getPostVar('ShippingAddress2') : '';
			$cFields['ShippingCity'] = (Yunk::getPostVar('ShippingCity') != NOTSET) ? Yunk::getPostVar('ShippingCity') : '';
			$cFields['ShippingState'] = (Yunk::getPostVar('ShippingState') != NOTSET) ? Yunk::getPostVar('ShippingState') : '';
			$cFields['ShippingZip'] = (Yunk::getPostVar('ShippingZip') != NOTSET) ? Yunk::getPostVar('ShippingZip') : '';
			$cFields['ShippingCountry'] = (Yunk::getPostVar('ShippingCountry') != NOTSET) ? Yunk::getPostVar('ShippingCountry') : '';
			$cFields['IPAddress'] = (Yunk::getPostVar('IPAddress') != NOTSET) ? Yunk::getPostVar('IPAddress') : '';
			$cFields['ReferCompanyID'] = (Yunk::getPostVar('ReferCompanyID') != NOTSET) ? Yunk::getPostVar('ReferCompanyID') : '0';
			$cFields['LeadID'] = (Yunk::getPostVar('LeadID') != NOTSET) ? Yunk::getPostVar('LeadID') : '0';
			
			// we need to mask the card number and get 1st and last 4 if it has been sent
			if (Yunk::getPostVar('CardNum') != NOTSET) {
				// first get 1st and last 4
				$cFields['First4'] = substr(Yunk::getPostVar('CardNum'),0,4);
				$cFields['Last4'] = substr(Yunk::getPostVar('CardNum'),-4,4);
				// now we build the masked num
				$cFields['MaskedCard'] = $cFields['First4'].'****'.$cFields['Last4'];
			}
			
			$cFields['PublisherID'] = (Yunk::getPostVar('PublisherID') != NOTSET) ? Yunk::getPostVar('PublisherID') : 0;
			$cFields['SubID'] = (Yunk::getPostVar('SubID') != NOTSET) ? Yunk::getPostVar('SubID') : '';
			$cFields['SubID2'] = (Yunk::getPostVar('SubID2') != NOTSET) ? Yunk::getPostVar('SubID2') : '';
			$cFields['ClickID'] = (Yunk::getPostVar('ClickID') != NOTSET) ? Yunk::getPostVar('ClickID') : 0;
			$cFields['LandingPageID'] = (Yunk::getPostVar('LandingPageID') != NOTSET) ? Yunk::getPostVar('LandingPageID') : 0;
			$cFields['CampaignID'] = (Yunk::getPostVar('CampaignID') != NOTSET) ? Yunk::getPostVar('CampaignID') : 0;
			
			$cFields['CompanyID'] = $productDetails['CompanyID'];
			
			$client->setInfoArray($cFields,$clientID);
			
			if (Yunk::getPostVar('CampaignID') != NOTSET) {
				// now we update any campaign fields
				$fieldList = $campaignField->getCampaignFieldList(Yunk::getPostVar('CampaignID'));
				foreach ($fieldList as $myField) {
					// did they send over this field?
					if (Yunk::getPostVar($myField['FieldName']) != NOTSET) {
						$clientField->addClientField($clientID,$myField['CampaignFieldID'],Yunk::getPostVar($myField['FieldName']));
					}
				}
			}	
			
			$myResult = 'Approved';
			$myResultDesc = 'Partial Transaction';	
			
			$queryString = 'ClientID='.$clientID.'&MyResult='.$myResult.'&MyResultDesc='.$myResultDesc.'&FFID=0';
			$this->doReturn($queryString);
			
		} else {
		
			// get error message
			$myError = $client->errorMessage;
			// return data
			$queryString = 'MyResult=Error&MyResultDesc='.$myError.'&ClientID=0&FFID=0';
			$this->doReturn($queryString);
			
		}
		
	}
	
}

?>