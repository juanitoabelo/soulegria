<?php

class SignupS3PageController extends YunkPageController 
{
	
	/* Page specific code */
	public function makePage() {
	
		$this->arguments['title_append'] = 'Therapy Insider Signup Step 3';
		
		$meta_desc = 'Signup Step 3';
		
		$errorMessage = '';
		
		if (Yunk::getRequestVar('CardNum') != NOTSET) {
			if (isset($_SESSION['SignupS1Data']['ClientID'])) {
				$argList['ClientID'] = $_SESSION['SignupS1Data']['ClientID'];
			}
			
			$argList['FirstName'] = Yunk::getRequestVar('FirstName');
			$argList['LastName'] = Yunk::getRequestVar('LastName');
			$argList['EmailAddress'] = $_SESSION['SignupS1Data']['EmailAddress'];
			$argList['HomePhone'] = Yunk::getRequestVar('HomePhone');
			$argList['CardNum'] = Yunk::getRequestVar('CardNum');
			$argList['PublisherID'] = 552;
			$argList['ClickID'] = $_SESSION['ClickID'];
			$argList['LandingPageID'] = 825;
			$argList['CompanyID'] = '42';
			$argList['BillAddress'] = Yunk::getRequestVar('BillAddress');
			$argList['BillCity'] = Yunk::getRequestVar('BillCity');
			$argList['BillState'] = Yunk::getRequestVar('BillState');
			$argList['BillZip'] = Yunk::getRequestVar('BillZip');
			$argList['BillCountry'] = 'US';
			$argList['CardType'] = Yunk::getRequestVar('CardType');
			$argList['ExpMonth'] = Yunk::getRequestVar('ExpMonth');
			$argList['ExpYear'] = Yunk::getRequestVar('ExpYear');
			$argList['SubID'] = $_SESSION['SID'];
			$argList['SubID2'] = $_SESSION['SID2'];
			$argList['CardCode'] = Yunk::getRequestVar('CardCode');
			$argList['IPAddress'] = $_SERVER['REMOTE_ADDR'];
			
			if (Yunk::getRequestVar('CampaignID1') != NOTSET) {
				if (Yunk::getRequestVar('CampaignID1') == 3894) {
					$argList['CampaignGroupID'] = 330;
				} else {
					$argList['CampaignGroupID'] = 334;
				}
				$argList['CampaignID'] = Yunk::getRequestVar('CampaignID1');
			} else if (Yunk::getRequestVar('CampaignID2') != NOTSET) {
				$argList['CampaignID'] = Yunk::getRequestVar('CampaignID2');
				$argList['CampaignGroupID'] = 332;
			} else {
				$argList['CampaignID'] = 3898;
				$argList['CampaignGroupID'] = 334;
			}
			 
			
			$argList['apikey'] = '2b899dea7fa654634dca0eb0d0411d83a4e99d64';
			$argList['OrderURL'] = '';
				
			if (!isset($_SESSION['TransactionApproved']) || $_SESSION['TransactionApproved'] != 1) {
				
				$client = new SoapClient('https://www.phenomcrm.com/api/soaptopost.wsdl');
				$Rec_Data = $client->PostAPI($argList,'newclient');
				
				$varString = base64_decode($Rec_Data);
				parse_str($varString,$resultArray);
				
				$ffID = $resultArray['FFID'];
				$clientID = $resultArray['ClientID'];
				$descriptor = $resultArray['MerchantDescriptor'];
				$merchantID = $resultArray['MerchantID'];
				
				if ($resultArray['MyResult'] == 'Approved') {
					$username = '';
					$password = '';
					$_SESSION['FFID'] = $ffID;
					$_SESSION['Descriptor'] = $descriptor;
					$_SESSION['MerchantID'] = $merchantID;
					$_SESSION['ClientID'] = $clientID;
					$_SESSION['TransactionApproved'] = 1;	
					$showPixel = 1;
					
					
					$user = Yunk::getModel('UserData');
					$userPermission = Yunk::getModel('UserPermissionData');
					$searchListing = Yunk::getModel('SearchListingData');
			
					if ($_SESSION['SignupS1Data']['UseCompanyName']) {
						$listingName = $_SESSION['SignupS1Data']['CompanyName'];
					} else {
						$listingName = $_SESSION['SignupS1Data']['FirstName'].' '.$_SESSION['SignupS1Data']['LastName'];
					}
					
					$listingID = $searchListing->addListing($listingName,'','','',37,0,'',array(),1,'','','','','');
				
					// add user
					$userID = $user->addUser(Yunk::getPostVar('FirstName'),Yunk::getPostVar('LastName'),$_SESSION['SignupS1Data']['EmailAddress'],$_SESSION['SignupS1Data']['Password'],1,1);	
					
					if ($userID) {
						// add permissions
						$userPermission->addUserPermission($userID,28);
						$userPermission->addUserPermission($userID,29);
						$userPermission->addUserPermission($userID,30);
						$userPermission->addUserPermission($userID,31);
						$userPermission->addUserPermission($userID,32);
						
						// assign userid to search listing
						$searchListing->setInfo('UserID',$userID,$listingID);
						
						$uSL = array(
							'UseCompanyName' => $_SESSION['SignupS1Data']['UseCompanyName'],
							'Gender' => $_SESSION['SignupS1Data']['Gender'],
							'Credentials' => $_SESSION['SignupS1Data']['Credentials'],
							'NameTitle' => $_SESSION['SignupS1Data']['NameTitle'],
							'LastName' => $_SESSION['SignupS1Data']['LastName'],
							'MiddleName' => $_SESSION['SignupS1Data']['MiddleName'],
							'FirstName' => $_SESSION['SignupS1Data']['FirstName'],
							'CompanyName' => $_SESSION['SignupS1Data']['CompanyName'],
							'SubTitle' => $_SESSION['SignupS1Data']['SubTitle'],
							'CompanyURL' => $_SESSION['SignupS1Data']['CompanyURL'],
							'IsPremium' => 1
						);
						
						$searchListing->setInfoArray($uSL,$listingID);
						
						$user->setInfo('CRMID',$clientID,$userID);
						
						$searchListingParent = Yunk::getModel('SearchListingParentData');
		
						$searchListingParent->addParent($listingID,$_SESSION['SignupS1Data']['CategoryID']);
		
						$login = new Login;
						
						// log user in
						$username = $_SESSION['SignupS1Data']['EmailAddress'];
						$password = $_SESSION['SignupS1Data']['Password'];
							
						$login->verifyLogin($username, $password);
						
						// redirect to backend
						header("Location: https://www.therapyinsider.com/thankyou/");
						die();
					} else {
		
						$errorMessage = 'There was an error creating your user account.  Please contact customer service.';
					}
					
					
					
				} else {
					$errorMessage = $resultArray['MyResultDesc'];
				}
			}
		}
		
		$this->arguments['meta_desc'] = $meta_desc;
		$this->arguments['meta_key'] = 'signup';
		
		$this->arguments['THEFULLURL'] = 'https://www.therapyinsider.com/';
		
		$this->arguments['aboutActive'] = 'btn-link';
		$this->arguments['howitworksActive'] = 'btn-link';
		$this->arguments['whyitworksActive'] = 'btn-link';
		$this->arguments['learnmoreActive'] = 'btn-link';
		
		$this->arguments['errorMessage'] = $errorMessage;
		
		// set template
		$this->template = 'bodysignups3.tpl';
		
		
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