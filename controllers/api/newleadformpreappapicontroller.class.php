<?php

class NewLeadFormPreAppAPIController extends YunkAPIController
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
		
		if ($_REQUEST['CampaignID'] == 3) {
			$finisher = '&LeadID='.$_SESSION['LeadID'];
		} else if ($_REQUEST['CampaignID'] == 19) {
			$finisher = '&LeadID='.$_SESSION['LeadID'];
		} else if ($_REQUEST['CampaignID'] == 38) {
			$finisher = '&LeadID='.$_SESSION['LeadID'];
		} else if ($_REQUEST['CampaignID'] == 39) {
			$finisher = '&LeadID='.$_SESSION['LeadID'];
		} else if ($_REQUEST['CampaignID'] == 40) {
			$finisher = '&LeadID='.$_SESSION['LeadID'];
		} else {
			$finisher = '';
		}
		
		header('Location: '.$returnURL.$finisher);
		
		die();
		
	}

	public function doAPI() {
		
		// create needed objects
		$lead = Yunk::getModel('LeadData');
		$campaign = Yunk::getModel('CampaignData');
		$product = Yunk::getModel('ProductData');
		$campaignField = Yunk::getModel('CampaignFieldData');
		$leadField = Yunk::getModel('LeadFieldData');
		$myDate = Yunk::getObject('Date');
		$searchListing = Yunk::getModel('SearchListingData');
		$user = Yunk::getModel('UserData');
		
		/*****************************************
		******Preliminary Validation**************
		*****************************************/
		
		
		if (Yunk::getPostVar('captcha_code') != NOTSET) {
			$securimage = new Securimage();
			if ($securimage->check(Yunk::getPostVar('captcha_code')) == false) {
				die('Invalid Captcha Code, please click the back button in your browser and try again.');
				$this->doReturn("MyResult=Error&MyResultDesc=Bad Captcha&LeadID=0&FFID=0");
			}
		}
		
		// recaptcha
		if (Yunk::getPostVar('DoRecaptcha') != NOTSET) {
			
			$postVarList = 'secret='.Yunk::getPostVar('DoRecaptcha').'&response='.Yunk::getPostVar('g-recaptcha-response');
			
			// post
			$ch='';
			$Rec_Data='';
			$Temp_Output='';
	
			$ch = curl_init('https://www.google.com/recaptcha/api/siteverify');
			curl_setopt($ch, CURLOPT_FOLLOWLOCATION,1);
			curl_setopt($ch, CURLOPT_HEADER,0);  // DO NOT RETURN HTTP HEADERS
			curl_setopt($ch, CURLOPT_RETURNTRANSFER,1);  // RETURN THE CONTENTS OF THE CALL
			curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
			curl_setopt($ch, CURLOPT_POST,1);
			curl_setopt($ch, CURLOPT_POSTFIELDS,$postVarList);
			$Rec_Data = curl_exec($ch);

			curl_close($ch);
			
			$re_result = json_decode($Rec_Data);
			
			if ($re_result->success) {
				
			} else {
				//var_dump($Rec_Data);
				//var_dump($_POST);
				//die('Invalid Captcha Code, please click the back button in your browser and try again.');
			}
			
		}
		
		// add the lead
		$leadID = Yunk::getPostVar('LeadID');
		
		if ($leadID != 0) { // was the lead successfully created
			
			$_SESSION['LeadID'] = $leadID;
			
			// now build an array with fields to update
			$lFields = array();
			
			// loop through edit
			
			$updateArray = array();
			
			$thePost = Yunk::getPost();
		
			if ($thePost != NOTSET) {
				foreach ($thePost as $myKey => $myValue) {
					if (substr($myKey,0,4) == 'Edit') {
						$lFields[substr($myKey,4)] = $myValue;	
					}
				}
			}
			
			
			
			
			
			//if (Yunk::getPostVar('Status') != NOTSET) {
			//	$lFields['Status'] = Yunk::getPostVar('Status');
			//}
			
			$lead->setInfoArray($lFields,$leadID);
				
			
			$myResult = 'Approved';
			$myResultDesc = 'New Lead';	
			
			
			
			
			
			// send e-mail for new lead
			//$myMail = Yunk::getObject('PHPMailer');
		
			//$emailSubject = 'New Lead for Campaign: '.$campaignDetails['CampaignName'];
			
			if (isset($_REQUEST['country'])) {
				$extraCountry = '
			Country: '.$_REQUEST['country'];
			} else {
				$extraCountry = '';
			}
			
			/*$emailText = '
			New Website Form Lead for Campaign: '.$campaignDetails['CampaignName'].'! 
			
			-------------------------------------  
			Lead Information
			-------------------------------------  
			Name '.Yunk::getPostVar('FirstName').' '.Yunk::getPostVar('LastName').' 
			Email: '.Yunk::getPostVar('EmailAddress').'
			Home Phone: '.$lFields['HomePhone'].' 
			Work Phone: '.$lFields['WorkPhone'].'
			Cell Phone: '.$lFields['CellPhone'].$extraCountry.'
			Insurance Type: '.$lFields['InsuranceType'].'
			Insurance Provider: '.$lFields['InsuranceProvider'].'
			Comment: '.$temp_comment.'
			
			--------------------------------------
			More details can be found by logging 
			into your account at www.therapyinsider.com
			______________________________________
			
			Thanks,
			The Therapy Insider Team
			
			';
	
			$myMail->AddReplyTo("delivery@apexnotes.com","Apex Notes LMS");
			$myMail->SetFrom('delivery@apexnotes.com', 'Apex Notes LMS');
			//$myMail->AddBcc('ericyunker@gmail.com', "");
			//$myMail->AddBcc('ericy15@hotmail.com', "");
			$myMail->AddBcc('craig@zioneducationalsystems.com', "");*/
			
		
			
			/*switch ($productDetails['CompanyID']) {
				case 2: // wingate
					//$myMail->AddAddress('shayne@wingatetherapy.com', "");
					$myMail->AddAddress('sheri@wingatetherapy.com', "");
					//$myMail->AddAddress('kevin.debbie.j@gmail.com', "");
					$myMail->AddAddress('frankozes@gmail.com', "");
					$myMail->AddAddress('ghitchcock@wingatetherapy.com', "");
					$myMail->AddAddress('paula@wingatetherapy.com', "");
					//$myMail->AddAddress('Robin@thegoodefam.com',"");
					//$myMail->AddAddress('millie@wingatetherapy.com', "");
					//$myMail->AddAddress('robin@wingatetherapy.com', "");
				break;
				case 3: // cedar ridge
					$myMail->AddAddress('wes@cedaridge.net', "");
					//$myMail->AddAddress('buckshot@xpressweb.com', "");
					//$myMail->AddAddress('frankozes@gmail.com', "");
					$myMail->AddAddress('admissions@cedaridge.net', "");
					$myMail->AddAddress('mycedaridge1@gmail.com', "");
					//$myMail->AddAddress('nielsonp11@gmail.com', "");
					//$myMail->AddAddress('kevin@zyndio.com', "");
					//$myMail->AddAddress('debbie@zyndio.com', "");
					//$myMail->AddAddress('madi.zyndio@gmail.com', "");
					//$myMail->AddAddress('dawn@cedaridge.net', "");
					//$myMail->AddAddress('cedarridgeadmissions@gmail.com', "");
					//$myMail->AddAddress('kevin.debbie.j@gmail.com', "");
					//$myMail->AddAddress('jennifer@zyndio.com', "");
				break;
				case 4: // mibospi
					$myMail->AddAddress('jess.benson8640@gmail.com', "");
				break;
				default:
			
					//$myMail->AddAddress('buckshot@xpressweb.com', "");
					$myMail->AddAddress('frankozes@gmail.com', "");
					//$myMail->AddAddress('jennifer@zyndio.com', "");
					//$myMail->AddAddress('kevin.debbie.j@gmail.com', "");
					$myMail->AddAddress('debbie@zyndio.com', "");
					$myMail->AddAddress('kevin@zyndio.com', "");
					//$myMail->AddAddress('madi.zyndio@gmail.com', "");
					//$myMail->AddAddress('donica@zyndio.com', "");
				
				
				break;
			}*/
	
			//$myMail->Subject = $emailSubject;
			//$myMail->IsHTML(false);
			//$myMail->Body = $emailText;
			//$myMail->Send();
			//$myMail = NULL;
			
			// send auto responder
			//$myMail = Yunk::getObject('PHPMailer');
		
			//$emailSubject = 'Thank You!';

			//$myMail->AddBcc('ericyunker@gmail.com', "");
			//$myMail->AddBcc('craig@zioneducationalsystems.com', "");
			//$myMail->AddAddress(Yunk::getPostVar('EmailAddress'), "");
			/*switch ($productDetails['CompanyID']) {
				case 2: // wingate
					
					$myMail->AddReplyTo("paula@wingatetherapy.com","Paula Riggs");
					$myMail->SetFrom('delivery@therapyinsider.com', 'Paula Riggs');
					
					
					$emailText = 'Hello '.Yunk::getPostVar('FirstName').',
 
Thank you for your interest in WinGate wilderness therapy.  For many families, this is a challenging time full of uncertainty.  We often hear from parents concerned about the path their child is on, concerned that their family dynamic is broken, and concerned that behaviors are beyond the parents control.  Parents often feel lost.
 
The good news is WinGate can help.  We have helped hundreds of families like yours find balance, peace, and harmony by helping teens and young adults develop healthier habits and skills for success.
 
I am available now to learn more about your concerns and help you assess the right course of action.  Please feel free to contact me directly via phone or email.  If I don?t hear from you I will be in touch in the next 24 - 48 hours.
 
Warm Regards,
Paula Riggs
Admissions Counselor
Toll Free: 800-560-1599.
paula@wingatetherapy.com
					';
					
					$myMail->Subject = $emailSubject;
					$myMail->IsHTML(false);
					$myMail->Body = $emailText;
					$myMail->Send();
					
				break;
			}
	
			
			$myMail = NULL;*/

			$assignToUser = 0;

			
			$queryString = 'LeadID='.$leadID.'&MyResult='.$myResult.'&MyResultDesc='.$myResultDesc;
			$this->doReturn($queryString);
			
		} else {
		
			// get error message
			$myError = $client->errorMessage;
			// return data
			$queryString = 'MyResult=Error&MyResultDesc='.$myError.'&LeadID=0';
			$this->doReturn($queryString);
			
		}
		
	}
	
}

?>