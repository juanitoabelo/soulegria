<?php

class SignupFirstPageController extends YunkPageController 
{
	
	/* Page specific code */
	public function makePage() {
		
		$this->arguments['title_append'] = 'Therapy Insider Signup';
		
		$meta_desc = 'Signup page';
		
		$this->arguments['meta_desc'] = $meta_desc;
		$this->arguments['meta_key'] = 'signup';
		
		// temporary till we get phone numbers rotating
		$this->arguments['phone'] = '866-439-0775';
		
		$listingID = 0;
		$listingName = 'New Listing';
		
		if (Yunk::getRequestVar('EmailAddress') != NOTSET) {
			$_SESSION['Checkout']['FirstName'] = '';
			$_SESSION['Checkout']['LastName'] = '';
			$_SESSION['Checkout']['EmailAddress'] = Yunk::getPostVar('EmailAddress');
			$_SESSION['Checkout']['HomePhone'] = '';
			$_SESSION['Checkout']['CampaignID'] = 55;
			$_SESSION['Checkout']['CardNum'] = '';
			$_SESSION['Checkout']['BillAddress'] = '';
			$_SESSION['Checkout']['BillCity'] = '';
			$_SESSION['Checkout']['BillState'] = '';
			$_SESSION['Checkout']['BillZip'] = '';
			$_SESSION['Checkout']['CardType'] = '';
			$_SESSION['Checkout']['ExpMonth'] = '';
			$_SESSION['Checkout']['ExpYear'] = '';
			$_SESSION['Checkout']['Pass'] = Yunk::getPostVar('pass');
		}
		
		
		if (Yunk::getRequestVar('CardNum') != NOTSET) {
			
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
			$argList['SubID2'] = '';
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
					
					$login = new Login;
					
					// log user in
					$username = Yunk::getPostVar('EmailAddress');
					$password = Yunk::getPostVar('Pass');
						
					$login->verifyLogin($username, $password);
					
					// redirect to backend
					header("Location: ".SEARCHPROFILEPAGE);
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
			
			echo $resultArray['ClientID'].'-'.$resultArray['MyResult'].'-'.$resultArray['MyResultDesc'].'-'.$Rec_Data;
			
			
		} elseif (Yunk::getRequestVar('SLID') != NOTSET && Yunk::getRequestVar('SLID') != 0) {
			$listingID = Yunk::getRequestVar('SLID');
		
			$searchListing = Yunk::getModel('SearchListingData');
			$listingName = $searchListing->getInfo('ListingTitle',Yunk::getRequestVar('SLID'));
		}
		
		$this->arguments['searchListingID'] = $listingID;
		$this->arguments['searchListingName'] = $listingName;
		
		// set template
		$this->template = 'bodysignupfirst.tpl';
		
		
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