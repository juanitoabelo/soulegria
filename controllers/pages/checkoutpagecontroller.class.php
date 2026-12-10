<?php

class CheckoutPageController extends YunkPageController 
{
	
	/* Page specific code */
	public function makePage() {
		
		$this->arguments['title_append'] = 'Therapy Insider Checkout';
		
		$meta_desc = 'Checkout page';
		
		$this->arguments['meta_desc'] = $meta_desc;
		$this->arguments['meta_key'] = 'checkout';
		
		// temporary till we get phone numbers rotating
		$this->arguments['phone'] = '866-439-0775';
		
		$listingID = 0;
		$listingName = 'New Listing';
		
		if (Yunk::getRequestVar('Phone') == '123456') {
			unset($_REQUEST['CardNum']);
			$this->arguments['error'] = 'Invalid Phone Number';
		}
		if (!is_numeric(Yunk::getRequestVar('CardNum')) && Yunk::getRequestVar('CardNum') != NOTSET) {
			unset($_REQUEST['CardNum']);
			$this->arguments['error'] = 'Invalid Card Number';
		}
		$this->arguments['confirm'] = false;
		
		if (isset($_SESSION['Checkout'])) {
			$this->arguments['CheckoutFirstName'] = $_SESSION['Checkout']['FirstName'];
			$this->arguments['CheckoutLastName'] = $_SESSION['Checkout']['LastName'];
			$this->arguments['CheckoutEmailAddress'] = $_SESSION['Checkout']['EmailAddress'];
			$this->arguments['CheckoutHomePhone'] = $_SESSION['Checkout']['HomePhone'];
			$this->arguments['CheckoutBillAddress'] = $_SESSION['Checkout']['BillAddress'];
			$this->arguments['CheckoutBillCity'] = $_SESSION['Checkout']['BillCity'];
			$this->arguments['CheckoutBillState'] = $_SESSION['Checkout']['BillState'];
			$this->arguments['CheckoutBillZip'] = $_SESSION['Checkout']['BillZip'];
			$this->arguments['CheckoutCardType'] = $_SESSION['Checkout']['CardType'];
			$this->arguments['CheckoutExpMonth'] = $_SESSION['Checkout']['ExpMonth'];
			$this->arguments['CheckoutExpYear'] = $_SESSION['Checkout']['ExpYear'];
			$this->arguments['CheckoutPass'] = $_SESSION['Checkout']['Pass'];
		} else {
			$this->arguments['CheckoutFirstName'] = '';
			$this->arguments['CheckoutLastName'] = '';
			$this->arguments['CheckoutEmailAddress'] = '';
			$this->arguments['CheckoutHomePhone'] = '';
			$this->arguments['CheckoutBillAddress'] = '';
			$this->arguments['CheckoutBillCity'] = '';
			$this->arguments['CheckoutBillState'] = '';
			$this->arguments['CheckoutBillZip'] = '';
			$this->arguments['CheckoutCardType'] = '';
			$this->arguments['CheckoutExpMonth'] = '';
			$this->arguments['CheckoutExpYear'] = '';
			$this->arguments['CheckoutPass'] = '';
		}
		$this->arguments['CheckoutCardNum'] = '';
		$this->arguments['CheckoutCardCode'] = '';
		
		if (Yunk::getRequestVar('CardNumFirst') != NOTSET) {
			$_SESSION['Checkout']['FirstName'] = Yunk::getPostVar('FirstName');
			$_SESSION['Checkout']['LastName'] = Yunk::getPostVar('LastName');
			$_SESSION['Checkout']['EmailAddress'] = Yunk::getPostVar('EmailAddress');
			$_SESSION['Checkout']['HomePhone'] = Yunk::getPostVar('Phone');
			$_SESSION['Checkout']['CampaignID'] = Yunk::getPostVar('CampaignID');
			$_SESSION['Checkout']['CardNum'] = Yunk::getPostVar('CardNumFirst');
			$_SESSION['Checkout']['BillAddress'] = Yunk::getPostVar('Address');
			$_SESSION['Checkout']['BillCity'] = Yunk::getPostVar('City');
			$_SESSION['Checkout']['BillState'] = Yunk::getPostVar('State');
			$_SESSION['Checkout']['BillZip'] = Yunk::getPostVar('Zip');
			$_SESSION['Checkout']['CardType'] = Yunk::getPostVar('CardType');
			$_SESSION['Checkout']['ExpMonth'] = Yunk::getPostVar('CardMonth');
			$_SESSION['Checkout']['ExpYear'] = Yunk::getPostVar('CardYear');
			$_SESSION['Checkout']['Pass'] = Yunk::getPostVar('Pass');
			
			
			$this->arguments['CheckoutFirstName'] = $_SESSION['Checkout']['FirstName'];
			$this->arguments['CheckoutLastName'] = $_SESSION['Checkout']['LastName'];
			$this->arguments['CheckoutEmailAddress'] = $_SESSION['Checkout']['EmailAddress'];
			$this->arguments['CheckoutHomePhone'] = $_SESSION['Checkout']['HomePhone'];
			$this->arguments['CheckoutBillAddress'] = $_SESSION['Checkout']['BillAddress'];
			$this->arguments['CheckoutBillCity'] = $_SESSION['Checkout']['BillCity'];
			$this->arguments['CheckoutBillState'] = $_SESSION['Checkout']['BillState'];
			$this->arguments['CheckoutBillZip'] = $_SESSION['Checkout']['BillZip'];
			$this->arguments['CheckoutCardType'] = $_SESSION['Checkout']['CardType'];
			$this->arguments['CheckoutExpMonth'] = $_SESSION['Checkout']['ExpMonth'];
			$this->arguments['CheckoutExpYear'] = $_SESSION['Checkout']['ExpYear'];
			$this->arguments['CheckoutCardNum'] = Yunk::getRequestVar('CardNumFirst');
			$this->arguments['CheckoutPass'] = $_SESSION['Checkout']['Pass'];
			$this->arguments['CheckoutCardCode'] = Yunk::getRequestVar('CardCode');
			$this->arguments['CheckoutLastFour'] = substr(Yunk::getRequestVar('CardNumFirst'), -4);
			
			$this->arguments['confirm'] = true;
			$listingID = Yunk::getRequestVar('SearchListingID');
	
			$searchListing = Yunk::getModel('SearchListingData');
			$listingName = $searchListing->getInfo('ListingTitle',Yunk::getRequestVar('SearchListingID'));
			
			if (Yunk::getRequestVar('AcceptTerms') == NOTSET) {
				$this->arguments['error'] = 'Please Accept Terms';
				$this->arguments['confirm'] = false;
			}
		} elseif (Yunk::getRequestVar('CardNum') != NOTSET) {
			
			// this is a post web service for a sale, lets run it now
			$postURL = THEFULLURL.'api/newclient/';
			
			$billCountry = 'US';
			
			$argList['FirstName'] = Yunk::getPostVar('FirstName');
			$argList['LastName'] = Yunk::getPostVar('LastName');
			$argList['EmailAddress'] = Yunk::getPostVar('EmailAddress');
			$argList['HomePhone'] = Yunk::getPostVar('Phone');
			$argList['CampaignID'] = Yunk::getPostVar('CampaignID');
			$argList['CardNum'] = Yunk::getPostVar('CardNum');
			$argList['PublisherID'] = 0;
			$argList['ClickID'] = 0;
			$argList['ReferCompanyID'] = 0;
			$argList['LeadID'] = 0;
			$argList['LandingPageID'] = 0;
			$argList['CompanyID'] = 1;
			$argList['BillAddress'] = Yunk::getPostVar('Address');
			$argList['BillCity'] = Yunk::getPostVar('City');
			$argList['BillState'] = Yunk::getPostVar('State');
			$argList['BillZip'] = Yunk::getPostVar('Zip');
			$argList['BillCountry'] = $billCountry;
			$argList['CardType'] = Yunk::getPostVar('CardType');
			$argList['ExpMonth'] = Yunk::getPostVar('CardMonth');
			$argList['ExpYear'] = Yunk::getPostVar('CardYear');
			$argList['SubID'] = '';
			//$argList['SubID2'] = '';
			$argList['CardCode'] = Yunk::getPostVar('CardCode');
			$argList['IPAddress'] = $_SERVER['REMOTE_ADDR'];
			$argList['apikey'] = APIKEY;
			$argList['OrderURL'] = 'therapyinsider.com';
			$argList['CSUserID'] = 0;
			
			$Rec_Data = Yunk::doCURL($postURL,$argList);
			
			$varString = base64_decode($Rec_Data);
			
			parse_str($varString,$resultArray);
			
			if ($resultArray['MyResult'] == 'Approved') {
			
				$user = Yunk::getModel('UserData');
				$userPermission = Yunk::getModel('UserPermissionData');
			
				// add user
				$userID = $user->addUser(Yunk::getPostVar('FirstName'),Yunk::getPostVar('LastName'),Yunk::getPostVar('EmailAddress'),Yunk::getPostVar('Pass'),1,1);	
				
				if ($userID) {
					// add permissions
					$userPermission->addUserPermission($userID,28);
					$userPermission->addUserPermission($userID,29);
					$userPermission->addUserPermission($userID,30);
					$userPermission->addUserPermission($userID,31);
					$userPermission->addUserPermission($userID,32);
					
					// assign userid to search listing
					$searchListing = Yunk::getModel('SearchListingData');
					$searchListing->setInfo('UserID',$userID,Yunk::getRequestVar('SearchListingID'));
					
					$clientCampaign = Yunk::getModel('ClientCampaignData');
					$clientCampaignID = $clientCampaign->getClientCampaignID($resultArray['ClientID'],55);
					if ($clientCampaignID) {
						$clientCampaign->setInfo('FulfillmentID',$userID,$clientCampaignID);
					}
					
					$login = new Login;
					
					// log user in
					$username = Yunk::getPostVar('EmailAddress');
					$password = Yunk::getPostVar('Pass');
						
					$login->verifyLogin($username, $password);
					
					// redirect to backend
					header("Location: ".THEFULLURL.'thankyou/');
					die();
				} else {
					$listingID = Yunk::getRequestVar('SearchListingID');
			
					$searchListing = Yunk::getModel('SearchListingData');
					$listingName = $searchListing->getInfo('ListingTitle',Yunk::getRequestVar('SearchListingID'));
	
					$error = 'There was an error creating your user account.  Please contact customer service.';
					$this->arguments['error'] = $error;
				}
				
				
				
			} else {
				
				$listingID = Yunk::getRequestVar('SearchListingID');
			
				$searchListing = Yunk::getModel('SearchListingData');
				$listingName = $searchListing->getInfo('ListingTitle',Yunk::getRequestVar('SearchListingID'));

				$error = $resultArray['MyResultDesc'];
				$this->arguments['error'] = $error;
				
			}
			
			//echo $resultArray['ClientID'].'-'.$resultArray['MyResult'].'-'.$resultArray['MyResultDesc'].'-'.$Rec_Data;
			
			
		} elseif (Yunk::getRequestVar('SLID') != NOTSET && Yunk::getRequestVar('SLID') != 0) {
			$listingID = Yunk::getRequestVar('SLID');
		
			$searchListing = Yunk::getModel('SearchListingData');
			$listingName = $searchListing->getInfo('ListingTitle',Yunk::getRequestVar('SLID'));
		} elseif (Yunk::getRequestVar('SLID') != NOTSET && Yunk::getRequestVar('SLID') == 0) {
			
			$searchListing = Yunk::getModel('SearchListingData');
			$listingName = Yunk::getRequestVar('ListingTitle');
			$listingID = $searchListing->addListing($listingName,'','','',37,0,'',array(),1,'','','','','');
			
		}
		
		$this->arguments['THEFULLURL'] = 'https://www.therapyinsider.com/';
		$this->arguments['searchListingID'] = $listingID;
		$this->arguments['searchListingName'] = $listingName;
		if (Yunk::getRequestVar('CampaignID') != NOTSET) {
			$this->arguments['CampaignID'] = Yunk::getRequestVar('CampaignID');
		} else {
			$this->arguments['CampaignID'] = 55;
		}
		
		
		// set template
		$this->template = 'bodysignupstep1.tpl';
		
		
	}	
	
	public function makeJS() {
		
		// time based hash to protect against caching
		$tempHash = time();

		// here we set any javascript specific to this page - this javascript interacts with our ajax components
		$headJS = "
					$(window).load(function() { 
						jQuery.fx.off = true;
					});
					
					";
		
		// pack the javascript 
		$packer = Yunk::getObject('JavaScriptPacker',array($headJS, 62, true, false));
		
		$packed = $packer->pack();
		
		$headJS = $packed;
		
		$this->arguments['headJS'] = $headJS;
		
	}

}

?>