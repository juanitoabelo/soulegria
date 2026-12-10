<?php

class NewLeadAPIController extends YunkAPIController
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
		$lead = Yunk::getModel('LeadData');
		$campaign = Yunk::getModel('CampaignData');
		$product = Yunk::getModel('ProductData');
		$campaignField = Yunk::getModel('CampaignFieldData');
		$leadField = Yunk::getModel('LeadFieldData');
		$myDate = Yunk::getObject('Date');
		
		/*****************************************
		******Preliminary Validation**************
		*****************************************/
		
		// did they send a valid email address?
		if (!validEmail(Yunk::getPostVar('EmailAddress'))) {
			$this->doReturn("MyResult=Error&MyResultDesc=Invalid Email&LeadID=0&FFID=0");
		}
		
		if (Yunk::getPostVar('CampaignID') != NOTSET) {
			// is the campaign they are signing up for still active?
			$campaignDetails = $campaign->getInfoAll(Yunk::getPostVar('CampaignID'));
			if ($campaignDetails['CampaignStatus'] == "INACTIVE") {
				$this->doReturn("MyResult=Error&MyResultDesc=InActive Campaign&LeadID=0&FFID=0");
			}
		} else {
			$campaignDetails['ProductID'] = Yunk::getPostVar('ProductID');
			$myMail = Yunk::getObject('PHPMailer');
		
			$emailSubject = 'New Lead with no Campaign';
			
			$emailText = $_SERVER['HTTP_REFERER'];
			
	
			$myMail->AddReplyTo("delivery@therapyinsider.com","Therapy Insider LMS");
			$myMail->SetFrom('delivery@therapyinsider.com', 'Therapy Insider LMS');
			$myMail->AddAddress('ericyunker@gmail.com', "");
			
			$myMail->Subject = $emailSubject;
			$myMail->IsHTML(false);
			$myMail->Body = $emailText;
			$myMail->Send();
			$myMail = NULL;
		}
		
		// is the product for this campaign still active?
		$productDetails = $product->getInfoAll($campaignDetails['ProductID']);
		if ($productDetails['ProductStatus'] == "INACTIVE") {
			$this->doReturn("MyResult=Error&MyResultDesc=InActive Product&LeadID=0&FFID=0");
		}
		
		// add the lead
		$leadID = $lead->addLead(Yunk::getPostVar('FirstName'),Yunk::getPostVar('LastName'),Yunk::getPostVar('EmailAddress'),$campaignDetails['ProductID']);
		
		if ($leadID != 0) { // was the lead successfully created
			// now build an array with fields to update
			$lFields = array();
			$lFields['HomePhone'] = (Yunk::getPostVar('HomePhone') != NOTSET) ? Yunk::getPostVar('HomePhone') : '';
			$lFields['WorkPhone'] = (Yunk::getPostVar('WorkPhone') != NOTSET) ? Yunk::getPostVar('WorkPhone') : '';
			$lFields['CellPhone'] = (Yunk::getPostVar('CellPhone') != NOTSET) ? Yunk::getPostVar('CellPhone') : '';
			$lFields['ShippingAddress1'] = (Yunk::getPostVar('ShippingAddress1') != NOTSET) ? Yunk::getPostVar('ShippingAddress1') : '';
			$lFields['ShippingAddress2'] = (Yunk::getPostVar('ShippingAddress2') != NOTSET) ? Yunk::getPostVar('ShippingAddress2') : '';
			$lFields['ShippingCity'] = (Yunk::getPostVar('ShippingCity') != NOTSET) ? Yunk::getPostVar('ShippingCity') : '';
			$lFields['ShippingState'] = (Yunk::getPostVar('ShippingState') != NOTSET) ? Yunk::getPostVar('ShippingState') : '';
			$lFields['ShippingZip'] = (Yunk::getPostVar('ShippingZip') != NOTSET) ? Yunk::getPostVar('ShippingZip') : '';
			$lFields['ShippingCountry'] = (Yunk::getPostVar('ShippingCountry') != NOTSET) ? Yunk::getPostVar('ShippingCountry') : '';
			$lFields['IPAddress'] = (Yunk::getPostVar('IPAddress') != NOTSET) ? Yunk::getPostVar('IPAddress') : '';
			$lFields['ReferCompanyID'] = (Yunk::getPostVar('ReferCompanyID') != NOTSET) ? Yunk::getPostVar('ReferCompanyID') : '0';
			
			$lFields['PublisherID'] = (Yunk::getPostVar('PublisherID') != NOTSET) ? Yunk::getPostVar('PublisherID') : 0;
			$lFields['SubID'] = (Yunk::getPostVar('SubID') != NOTSET) ? Yunk::getPostVar('SubID') : '';
			$lFields['ClickID'] = (Yunk::getPostVar('ClickID') != NOTSET) ? Yunk::getPostVar('ClickID') : 0;
			$lFields['LandingPageID'] = (Yunk::getPostVar('LandingPageID') != NOTSET) ? Yunk::getPostVar('LandingPageID') : 0;
			$lFields['CampaignID'] = (Yunk::getPostVar('CampaignID') != NOTSET) ? Yunk::getPostVar('CampaignID') : 0;
			$lFields['CompanyName'] = (Yunk::getPostVar('CompanyName') != NOTSET) ? Yunk::getPostVar('CompanyName') : '';
			$lFields['Website'] = (Yunk::getPostVar('Website') != NOTSET) ? Yunk::getPostVar('Website') : '';
			
			$lFields['PatientName'] = (Yunk::getPostVar('PatientName') != NOTSET) ? Yunk::getPostVar('PatientName') : '';
			$lFields['PatientDOB'] = (Yunk::getPostVar('PatientDOB') != NOTSET) ? Yunk::getPostVar('PatientDOB') : '';
			$lFields['PatientGender'] = (Yunk::getPostVar('PatientGender') != NOTSET) ? Yunk::getPostVar('PatientGender') : '';
			$lFields['InsuranceProvider'] = (Yunk::getPostVar('InsuranceProvider') != NOTSET) ? Yunk::getPostVar('InsuranceProvider') : '';
			
			$lFields['InsuranceType'] = (Yunk::getPostVar('InsuranceType') != NOTSET) ? Yunk::getPostVar('InsuranceType') : '';
			
			$lFields['Medications'] = (Yunk::getPostVar('Medications') != NOTSET) ? Yunk::getPostVar('Medications') : '';
			$lFields['Diagnosis'] = (Yunk::getPostVar('Diagnosis') != NOTSET) ? Yunk::getPostVar('Diagnosis') : '';
			$lFields['Behaviors'] = (Yunk::getPostVar('Behaviors') != NOTSET) ? Yunk::getPostVar('Behaviors') : '';
			$lFields['PastTreatments'] = (Yunk::getPostVar('PastTreatments') != NOTSET) ? Yunk::getPostVar('PastTreatments') : '';
			$lFields['TreatmentResponse'] = (Yunk::getPostVar('TreatmentResponse') != NOTSET) ? Yunk::getPostVar('TreatmentResponse') : '';
			$lFields['PastTrauma'] = (Yunk::getPostVar('PastTrauma') != NOTSET) ? Yunk::getPostVar('PastTrauma') : '';
			$lFields['Grades'] = (Yunk::getPostVar('Grades') != NOTSET) ? Yunk::getPostVar('Grades') : '';
			$lFields['CriminalRecord'] = (Yunk::getPostVar('CriminalRecord') != NOTSET) ? Yunk::getPostVar('CriminalRecord') : '';
			$lFields['NextCourtDate'] = (Yunk::getPostVar('NextCourtDate') != NOTSET) ? Yunk::getPostVar('NextCourtDate') : '';
			$lFields['LeadSource'] = (Yunk::getPostVar('LeadSource') != NOTSET) ? Yunk::getPostVar('LeadSource') : '';
			$lFields['FinancialStatus'] = (Yunk::getPostVar('FinancialStatus') != NOTSET) ? Yunk::getPostVar('FinancialStatus') : '';
			$lFields['GoalAchieve'] = (Yunk::getPostVar('GoalAchieve') != NOTSET) ? Yunk::getPostVar('GoalAchieve') : '';
			$lFields['DesiredTreatment'] = (Yunk::getPostVar('DesiredTreatment') != NOTSET) ? Yunk::getPostVar('DesiredTreatment') : '';
			$lFields['BothParents'] = (Yunk::getPostVar('BothParents') != NOTSET) ? Yunk::getPostVar('BothParents') : '';
			$lFields['BestContact'] = (Yunk::getPostVar('BestContact') != NOTSET) ? Yunk::getPostVar('BestContact') : '';
			
			$lFields['PatientAge'] = (Yunk::getPostVar('PatientAge') != NOTSET) ? Yunk::getPostVar('PatientAge') : 0;
			$lFields['IsAdopted'] = (Yunk::getPostVar('IsAdopted') != NOTSET) ? Yunk::getPostVar('IsAdopted') : 0;
			$lFields['IsDrugUse'] = (Yunk::getPostVar('IsDrugUse') != NOTSET) ? Yunk::getPostVar('IsDrugUse') : 0;
			$lFields['IsSexuallyActive'] = (Yunk::getPostVar('IsSexuallyActive') != NOTSET) ? Yunk::getPostVar('IsSexuallyActive') : 0;
			$lFields['IsViolent'] = (Yunk::getPostVar('IsViolent') != NOTSET) ? Yunk::getPostVar('IsViolent') : 0;
			$lFields['IsCourtOrdered'] = (Yunk::getPostVar('IsCourtOrdered') != NOTSET) ? Yunk::getPostVar('IsCourtOrdered') : 0;
			$lFields['KnowChildRight'] = (Yunk::getPostVar('KnowChildRight') != NOTSET) ? Yunk::getPostVar('KnowChildRight') : 0;
			$lFields['GenderSpecific'] = (Yunk::getPostVar('GenderSpecific') != NOTSET) ? Yunk::getPostVar('GenderSpecific') : 0;
			$lFields['ChristianProgram'] = (Yunk::getPostVar('ChristianProgram') != NOTSET) ? Yunk::getPostVar('ChristianProgram') : 0;
			
			$lFields['CSUserID'] = (Yunk::getPostVar('CSUserID') != NOTSET) ? Yunk::getPostVar('CSUserID') : '0';
			
			$lFields['Disposition'] = 0;
			$lFields['InitialDisposition'] = (Yunk::getPostVar('InitialDisposition') != NOTSET) ? Yunk::getPostVar('InitialDisposition') : 0;
			
			if (Yunk::getPostVar('Status') != NOTSET) {
				$lFields['Status'] = Yunk::getPostVar('Status');
			}
			
			$lFields['CompanyID'] = $productDetails['CompanyID'];
			
			$lead->setInfoArray($lFields,$leadID);
			
			if (Yunk::getPostVar('CampaignID') != NOTSET) {
				// now we update any campaign fields
				$fieldList = $campaignField->getCampaignFieldList(Yunk::getPostVar('CampaignID'));
				foreach ($fieldList as $myField) {
					// did they send over this field?
					if (Yunk::getPostVar($myField['FieldName']) != NOTSET) {
						$leadField->addLeadField($leadID,$myField['CampaignFieldID'],Yunk::getPostVar($myField['FieldName']));
					}
				}
			}	
			
			$temp_comment = '';
			if (Yunk::getPostVar('comment') != NOTSET) {
				$temp_comment = Yunk::getPostVar('comment');
			}
			if (Yunk::getPostVar('comments') != NOTSET) {
				$temp_comment = Yunk::getPostVar('comments');
			}
			
			// add lead note
			if ($temp_comment != '') {
				$leadNote = Yunk::getModel('LeadNoteData');
				$leadNote->addLeadNote($leadID,$temp_comment,0,1);
			}
			
			// check to see if we need to add a todo item 
			if ($lFields['CSUserID'] != 0) {
				$toDo = Yunk::getModel('ToDoData');	
				
				$reminderDate = $myDate->formatFromString(FMT_DATEMYSQL,'+1 day');
				
				$toDo->addLeadToDo($lFields['CSUserID'],$reminderDate,'Follow up with '.Yunk::getPostVar('FirstName').' '.Yunk::getPostVar('LastName'),$leadID);
			}
			
			$myResult = 'Approved';
			$myResultDesc = 'New Lead';	
			
			// send e-mail for new lead
			$myMail = Yunk::getObject('PHPMailer');
		
			$emailSubject = 'New Lead for Campaign: '.$campaignDetails['CampaignName'];
			
			$emailText = '
			New LMS Lead for Campaign: '.$campaignDetails['CampaignName'].'! 
			
			-------------------------------------  
			Lead Information
			-------------------------------------  
			Name '.Yunk::getPostVar('FirstName').' '.Yunk::getPostVar('LastName').' 
			Email: '.Yunk::getPostVar('EmailAddress').'
			Home Phone: '.$lFields['HomePhone'].' 
			Work Phone: '.$lFields['WorkPhone'].'
			Cell Phone: '.$lFields['CellPhone'].'
			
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
				case 30: // sunset bay academy
					$myMail->AddAddress('help@sunsetbayacademy.com', "");
					//$myMail->AddAddress('buckshot@xpressweb.com', "");
					//$myMail->AddAddress('kevin@zyndio.com', "");
					$myMail->AddAddress('frankozes@gmail.com', "");
				break;
				case 24: // sunset bay academy
					$myMail->AddAddress('help@sunsetbayacademy.com', "");
					//$myMail->AddAddress('buckshot@xpressweb.com', "");
					//$myMail->AddAddress('kevin@zyndio.com', "");
					$myMail->AddAddress('frankozes@gmail.com', "");
				break;
				case 15: // wingate
					//$myMail->AddAddress('shayne@wingatetherapy.com', "");
					$myMail->AddAddress('sheri@wingatetherapy.com', "");
					//$myMail->AddAddress('millie@wingatetherapy.com', "");
					$myMail->AddAddress('frankozes@gmail.com', "");
					$myMail->AddAddress('ghitchcock@wingatetherapy.com', "");
				break;
				case 26: // re-creation
					$myMail->AddAddress('rcr.randys@gmail.com', "");
					//$myMail->AddAddress('buckshot@xpressweb.com', "");
					//$myMail->AddAddress('kevin@zyndio.com', "");
					$myMail->AddAddress('frankozes@gmail.com', "");
				break;
				case 27: // ash creek
					$myMail->AddAddress('tjpbehr@gmail.com', "");
					$myMail->AddAddress('darren@ashcreekranchacademy.com', "");
					$myMail->AddAddress('dprince@ashcreekacademy.com', "");
					//$myMail->AddAddress('buckshot@xpressweb.com', "");
					//$myMail->AddAddress('kevin@zyndio.com', "");
					$myMail->AddAddress('frankozes@gmail.com', "");
				break;
				case 28: // cedar ridge
					$myMail->AddAddress('wes@cedaridge.net', "");
					//$myMail->AddAddress('buckshot@xpressweb.com', "");
					//$myMail->AddAddress('kevin@zyndio.com', "");
					//$myMail->AddAddress('frankozes@gmail.com', "");
					$myMail->AddAddress('admissions@cedaridge.net', "");
					//$myMail->AddAddress('nielsonp11@gmail.com', "");
				break;
				case 29: // upper limit aviation
					//$myMail->AddAddress('mesha@upperlimitaviation.edu', "");
					//$myMail->AddAddress('archie@upperlimitaviation.edu', "");
					//$myMail->AddAddress('leads@upperlimitaviation.edu', "");
				break;
				case 33: // mt carmel
					//$myMail->AddAddress('buckshot@xpressweb.com', "");
					//$myMail->AddAddress('kevin@zyndio.com', "");
					$myMail->AddAddress('frankozes@gmail.com', "");
					$myMail->AddAddress('all4trinity@gmail.com','');
				break;
				case 23: // lava heights
					//$myMail->AddAddress('kevin@zyndio.com', "");
					$myMail->AddAddress('frankozes@gmail.com', "");
					$myMail->AddAddress('logan@zyndio.com', "");
					$myMail->AddAddress('nate@careschools.org', "");
					$myMail->AddAddress('kara@lavaheightsacademy.com', "");
					$myMail->AddAddress('brian@careschools.org', "");
				break;
				case 41: // beartooth
					//$myMail->AddAddress('kevin@zyndio.com', "");
					$myMail->AddAddress('all4trinity@gmail.com', "");
					$myMail->AddAddress('beartoothmtnascent@gmail.com', "");
				break;
				case 43: // lions gate
					$myMail->AddAddress('frankozes@gmail.com', "");
					$myMail->AddAddress('danb@talbotrehab.com', "");
				break;
				case 77:
					$myMail->AddAddress('mtanzer@upperlimitaviation.edu', "");
				break;
				default:
					//$myMail->AddAddress('buckshot@xpressweb.com', "");
					//$myMail->AddAddress('kevin@zyndio.com', "");
					$myMail->AddAddress('frankozes@gmail.com', "");
					//$myMail->AddAddress('jennifer@zyndio.com', "");
				break;
			}
			
			$myMail->Subject = $emailSubject;
			$myMail->IsHTML(false);
			$myMail->Body = $emailText;
			$myMail->Send();
			$myMail = NULL;
			
			// auto assign code
			$companyID = $productDetails['CompanyID'];
			$assignToUser = 0;
			
			switch ($companyID) {
				case 1:
			//		$assignToUser = 56;
				break;
			}
			
			if ($assignToUser != 0) {
				$toDo = Yunk::getModel('ToDoData');
				$csUserID = $lead->getInfo('CSUserID',$leadID);
				if ($csUserID == 0) {
					$toDo->addLeadToDo($assignToUser,'+1 day','Assign Rep to '.Yunk::getPostVar('FirstName').' '.Yunk::getPostVar('LastName'),$leadID);
				}
			}
			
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