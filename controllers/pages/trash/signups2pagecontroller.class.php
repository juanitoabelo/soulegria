<?php

class SignupS2PageController extends YunkPageController 
{
	
	/* Page specific code */
	public function makePage() {
	
		$this->arguments['title_append'] = 'Therapy Insider Signup Step 2';
		
		$meta_desc = 'Signup Step 2';
		
		$errorMessage = '';
		
		if (Yunk::getRequestVar('EditNameTitle') != NOTSET) {
		
			if (Yunk::getRequestVar('EditFirstName') == '' || Yunk::getRequestVar('EditLastName') == '') {
				$errorMessage = 'Please Enter Your First and Last Name';
			} else {
				// store needed data in the session
				$_SESSION['SignupS1Data']['NameTitle'] = Yunk::getRequestVar('EditNameTitle');
				$_SESSION['SignupS1Data']['FirstName'] = Yunk::getRequestVar('EditFirstName');
				$_SESSION['SignupS1Data']['MiddleName'] = Yunk::getRequestVar('EditMiddleName');
				$_SESSION['SignupS1Data']['LastName'] = Yunk::getRequestVar('EditLastName');
				
				$_SESSION['SignupS1Data']['CompanyName'] = Yunk::getRequestVar('EditCompanyName');
				$_SESSION['SignupS1Data']['UseCompanyName'] = Yunk::getRequestVar('EditUseCompanyName');
				$_SESSION['SignupS1Data']['Credentials'] = Yunk::getRequestVar('EditCredentials');
				$_SESSION['SignupS1Data']['SubTitle'] = Yunk::getRequestVar('EditSubTitle');
				$_SESSION['SignupS1Data']['Gender'] = Yunk::getRequestVar('EditGender');
				$_SESSION['SignupS1Data']['CompanyURL'] = Yunk::getRequestVar('EditCompanyURL');

				$username = '';
				$password = '';
				$_SESSION['Descriptor'] = $descriptor;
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
				$userID = $user->addUser(Yunk::getPostVar('EditFirstName'),Yunk::getPostVar('EditLastName'),$_SESSION['SignupS1Data']['EmailAddress'],$_SESSION['SignupS1Data']['Password'],1,1);	
				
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
						'IsPremium' => 0
					);
					
					$searchListing->setInfoArray($uSL,$listingID);
					
					$searchListingParent = Yunk::getModel('SearchListingParentData');
	
					$searchListingParent->addParent($listingID,$_SESSION['SignupS1Data']['CategoryID']);
	
					$login = new Login;
					
					// log user in
					$username = $_SESSION['SignupS1Data']['EmailAddress'];
					$password = $_SESSION['SignupS1Data']['Password'];
						
					$login->verifyLogin($username, $password);

					// redirect to page 2
					header('Location: https://gw303.infusionsoft.com/app/orderForms/Therapy-Insider?tiffid='.$listingID.'&fname='.$_SESSION['SignupS1Data']['FirstName'].'&lname='.$_SESSION['SignupS1Data']['LastName'].'&email='.$_SESSION['SignupS1Data']['EmailAddress']);
					die();
				} else {
	
					$errorMessage = 'There was an error creating your user account.  Please contact customer service.';
				}

				
				
			}
					
		}
		
		$this->arguments['errorMessage'] = $errorMessage;
		
		$this->arguments['aboutActive'] = 'btn-link';
		$this->arguments['howitworksActive'] = 'btn-link';
		$this->arguments['whyitworksActive'] = 'btn-link';
		$this->arguments['learnmoreActive'] = 'btn-link';
		
		$this->arguments['meta_desc'] = $meta_desc;
		$this->arguments['meta_key'] = 'signup';
		
		$this->arguments['THEFULLURL'] = 'https://www.therapyinsider.com/';
		
		// set template
		$this->template = 'bodysignups2.tpl';
		
		
	}	
	
	public function makeJS() {
		
		// time based hash to protect against caching
		$tempHash = time();

		// here we set any javascript specific to this page - this javascript interacts with our ajax components
		$headJS = "
					var padlocks = new Array(
	'images/padlock-none.gif',
	'images/padlock-weak.gif',
	'images/padlock-ok.gif',    
	'images/padlock-good.gif',
	'images/padlock-excellent.gif'
);

var padlocks_desc = new Array(
	' Choose a strong password',
	' Your password is too weak',    
	' Your password is poor',    
	' Your\xa0password\xa0is\xa0almost\xa0good',
	' Your password is OK'
);
					
					";
		
		// pack the javascript 
		$packer = Yunk::getObject('JavaScriptPacker',array($headJS, 62, true, false));
		
		$packed = $packer->pack();
		
		$headJS = $packed;
		
		$this->arguments['headJS'] = $headJS;
		
	}

}

?>