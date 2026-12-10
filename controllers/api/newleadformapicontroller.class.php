<?php

class NewLeadFormAPIController extends YunkAPIController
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
		
		if ($_REQUEST['PreApp'] == '1') {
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

		// did they send from spammy name?
		if (stripos(Yunk::getPostVar('FirstName'), 'http') !== false) {$this->doReturn("MyResult=Error&MyResultDesc=Spammy FirstName&LeadID=0&FFID=0");}
		if (stripos(Yunk::getPostVar('LastName'), 'http') !== false) {$this->doReturn("MyResult=Error&MyResultDesc=Spammy LastName&LeadID=0&FFID=0");}
		if (stripos(Yunk::getPostVar('FirstName'), 'porn') !== false) {$this->doReturn("MyResult=Error&MyResultDesc=Spammy FirstName&LeadID=0&FFID=0");}
		if (stripos(Yunk::getPostVar('LastName'), 'porn') !== false) {$this->doReturn("MyResult=Error&MyResultDesc=Spammy LastName&LeadID=0&FFID=0");}

		// did they send a valid email address?
		if (!validEmail(Yunk::getPostVar('EmailAddress'))) {
			$this->doReturn("MyResult=Error&MyResultDesc=Invalid Email&LeadID=0&FFID=0");
		}
		// did they send from spammy tld email address?
		if (stripos(Yunk::getPostVar('EmailAddress'), 'porn') !== false) {$this->doReturn("MyResult=Error&MyResultDesc=Spammy EmailPORN&LeadID=0&FFID=0");}
		if (stripos(Yunk::getPostVar('EmailAddress'), '.ru') !== false) {$this->doReturn("MyResult=Error&MyResultDesc=Spammy EmaildotRU&LeadID=0&FFID=0");}
		if (stripos(Yunk::getPostVar('EmailAddress'), '.su') !== false) {$this->doReturn("MyResult=Error&MyResultDesc=Spammy EmaildotSU&LeadID=0&FFID=0");}
		if (stripos(Yunk::getPostVar('EmailAddress'), '.ua') !== false) {$this->doReturn("MyResult=Error&MyResultDesc=Spammy EmaildotUA&LeadID=0&FFID=0");}
		if (stripos(Yunk::getPostVar('EmailAddress'), '.pl') !== false) {$this->doReturn("MyResult=Error&MyResultDesc=Spammy EmaildotPL&LeadID=0&FFID=0");}
		if (stripos(Yunk::getPostVar('EmailAddress'), '.ro') !== false) {$this->doReturn("MyResult=Error&MyResultDesc=Spammy EmaildotRO&LeadID=0&FFID=0");}
		if (stripos(Yunk::getPostVar('EmailAddress'), '.de') !== false) {$this->doReturn("MyResult=Error&MyResultDesc=Spammy EmaildotDE&LeadID=0&FFID=0");}
		if (stripos(Yunk::getPostVar('EmailAddress'), '.fr') !== false) {$this->doReturn("MyResult=Error&MyResultDesc=Spammy EmaildotFR&LeadID=0&FFID=0");}
		if (stripos(Yunk::getPostVar('EmailAddress'), '.xyz') !== false) {$this->doReturn("MyResult=Error&MyResultDesc=Spammy EmaildotXYZ&LeadID=0&FFID=0");}
		
		// did they send invalid phone format (with 11 digits)?
		if (preg_match('/\d{11}/', Yunk::getPostVar('CellPhone') ) ) {
			$this->doReturn("MyResult=Error&MyResultDesc=Invalid Phone&LeadID=0&FFID=0");
		}
		
		// did they send spam in the comments field?
		if (stripos(Yunk::getPostVar('GoalAchieve'), 'porn') !== false) {$this->doReturn("MyResult=Error&MyResultDesc=Spammy CommentPorn&LeadID=0&FFID=0");}
		if (stripos(Yunk::getPostVar('GoalAchieve'), 'http') !== false) {$this->doReturn("MyResult=Error&MyResultDesc=Spammy CommentLinks&LeadID=0&FFID=0");}
		if (stripos(Yunk::getPostVar('GoalAchieve'), '&lt;') !== false) {$this->doReturn("MyResult=Error&MyResultDesc=Spammy CommentLinks&LeadID=0&FFID=0");}
		if (stripos(Yunk::getPostVar('GoalAchieve'), '&gt;') !== false) {$this->doReturn("MyResult=Error&MyResultDesc=Spammy CommentLinks&LeadID=0&FFID=0");}
		if (stripos(Yunk::getPostVar('GoalAchieve'), '.com') !== false) {$this->doReturn("MyResult=Error&MyResultDesc=Spammy CommentLinks&LeadID=0&FFID=0");}
		if (stripos(Yunk::getPostVar('GoalAchieve'), '.net') !== false) {$this->doReturn("MyResult=Error&MyResultDesc=Spammy CommentLinks&LeadID=0&FFID=0");}
		
		if (Yunk::getPostVar('CampaignID') != NOTSET) {
			// is the campaign they are signing up for still active?
			$campaignDetails = $campaign->getInfoAll(Yunk::getPostVar('CampaignID'));
			if ($campaignDetails['CampaignStatus'] == "INACTIVE") {
				$this->doReturn("MyResult=Error&MyResultDesc=InActive Campaign&LeadID=0&FFID=0");
			}
		} else {
			$campaignDetails['ProductID'] = Yunk::getPostVar('ProductID');
		}
		
		// is the product for this campaign still active?
		$productDetails = $product->getInfoAll($campaignDetails['ProductID']);
		if ($productDetails['ProductStatus'] == "INACTIVE") {
			$this->doReturn("MyResult=Error&MyResultDesc=InActive Product&LeadID=0&FFID=0");
		}
		
		if (Yunk::getPostVar('captcha_code') != NOTSET) {
			$securimage = new Securimage();
			if ($securimage->check(Yunk::getPostVar('captcha_code')) == false) {
				die('Invalid Captcha Code, please click the back button in your browser and try again.');
				$this->doReturn("MyResult=Error&MyResultDesc=Bad Captcha&LeadID=0&FFID=0");
			}
		}
		
		// recaptcha
		if (Yunk::getPostVar('DoRecaptcha') != NOTSET) {
			
			$postVarList = 'secret='.RFC_WIDG_FORM_RECAPTCHA_SECRETKEY.'&response='.Yunk::getPostVar('g-recaptcha-response');
			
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
				die('Invalid Captcha Code, please click the back button in your browser and try again.');
			}
			
		}
		
		// add the lead
		$leadID = $lead->addLead(Yunk::getPostVar('FirstName'),Yunk::getPostVar('LastName'),Yunk::getPostVar('EmailAddress'),$campaignDetails['ProductID']);
		
		if ($leadID != 0) { // was the lead successfully created
			
			$_SESSION['LeadID'] = $leadID;
			
			// now build an array with fields to update
			$lFields = array();
			$lFields['AllergyHistory'] = (Yunk::getPostVar('AllergyHistory') != NOTSET) ? Yunk::getPostVar('AllergyHistory') : '';
			$lFields['AreasRequiringHelp'] = (Yunk::getPostVar('AreasRequiringHelp') != NOTSET) ? Yunk::getPostVar('AreasRequiringHelp') : '';
			$lFields['ArrestedDesc'] = (Yunk::getPostVar('ArrestedDesc') != NOTSET) ? Yunk::getPostVar('ArrestedDesc') : '';
			$lFields['ArsonHistory'] = (Yunk::getPostVar('ArsonHistory') != NOTSET) ? Yunk::getPostVar('ArsonHistory') : '';
			$lFields['BacklinkDate'] = (Yunk::getPostVar('BacklinkDate') != NOTSET) ? Yunk::getPostVar('BacklinkDate') : '';
			$lFields['Behaviors'] = (Yunk::getPostVar('Behaviors') != NOTSET) ? Yunk::getPostVar('Behaviors') : '';
			$lFields['BestContact'] = (Yunk::getPostVar('BestContact') != NOTSET) ? Yunk::getPostVar('BestContact') : '';
			$lFields['BillAddress1'] = (Yunk::getPostVar('BillAddress1') != NOTSET) ? Yunk::getPostVar('BillAddress1') : '';
			$lFields['BillAddress2'] = (Yunk::getPostVar('BillAddress2') != NOTSET) ? Yunk::getPostVar('BillAddress2') : '';
			$lFields['BillCity'] = (Yunk::getPostVar('BillCity') != NOTSET) ? Yunk::getPostVar('BillCity') : '';
			$lFields['BillState'] = (Yunk::getPostVar('BillState') != NOTSET) ? Yunk::getPostVar('BillState') : '';
			$lFields['BillZip'] = (Yunk::getPostVar('BillZip') != NOTSET) ? Yunk::getPostVar('BillZip') : '';
			$lFields['BothParents'] = (Yunk::getPostVar('BothParents') != NOTSET) ? Yunk::getPostVar('BothParents') : '';
			$lFields['CellPhone'] = (Yunk::getPostVar('CellPhone') != NOTSET) ? Yunk::getPostVar('CellPhone') : '';
			$lFields['ChildName'] = (Yunk::getPostVar('ChildName') != NOTSET) ? Yunk::getPostVar('ChildName') : '';
			$lFields['ChildReadingLevel'] = (Yunk::getPostVar('ChildReadingLevel') != NOTSET) ? Yunk::getPostVar('ChildReadingLevel') : '';
			$lFields['CompanyName'] = (Yunk::getPostVar('CompanyName') != NOTSET) ? Yunk::getPostVar('CompanyName') : '';
			$lFields['CourtOrderDesc'] = (Yunk::getPostVar('CourtOrderDesc') != NOTSET) ? Yunk::getPostVar('CourtOrderDesc') : '';
			$lFields['CriminalRecord'] = (Yunk::getPostVar('CriminalRecord') != NOTSET) ? Yunk::getPostVar('CriminalRecord') : '';
			$lFields['DesiredTreatment'] = (Yunk::getPostVar('DesiredTreatment') != NOTSET) ? Yunk::getPostVar('DesiredTreatment') : '';
			$lFields['DevianceHistory'] = (Yunk::getPostVar('DevianceHistory') != NOTSET) ? Yunk::getPostVar('DevianceHistory') : '';
			$lFields['Diagnosis'] = (Yunk::getPostVar('Diagnosis') != NOTSET) ? Yunk::getPostVar('Diagnosis') : '';
			$lFields['DiagnosisDesc'] = (Yunk::getPostVar('DiagnosisDesc') != NOTSET) ? Yunk::getPostVar('DiagnosisDesc') : '';
			$lFields['DrugHistory'] = (Yunk::getPostVar('DrugHistory') != NOTSET) ? Yunk::getPostVar('DrugHistory') : '';
			$lFields['ECAddress'] = (Yunk::getPostVar('ECAddress') != NOTSET) ? Yunk::getPostVar('ECAddress') : '';
			$lFields['ECCity'] = (Yunk::getPostVar('ECCity') != NOTSET) ? Yunk::getPostVar('ECCity') : '';
			$lFields['ECName'] = (Yunk::getPostVar('ECName') != NOTSET) ? Yunk::getPostVar('ECName') : '';
			$lFields['ECPhone'] = (Yunk::getPostVar('ECPhone') != NOTSET) ? Yunk::getPostVar('ECPhone') : '';
			$lFields['ECRelationship'] = (Yunk::getPostVar('ECRelationship') != NOTSET) ? Yunk::getPostVar('ECRelationship') : '';
			$lFields['ECState'] = (Yunk::getPostVar('ECState') != NOTSET) ? Yunk::getPostVar('ECState') : '';
			$lFields['ECZip'] = (Yunk::getPostVar('ECZip') != NOTSET) ? Yunk::getPostVar('ECZip') : '';
			$lFields['Ethinicity'] = (Yunk::getPostVar('Ethinicity') != NOTSET) ? Yunk::getPostVar('Ethinicity') : '';
			$lFields['ExpectToEnrollDate'] = (Yunk::getPostVar('ExpectToEnrollDate') != NOTSET) ? Yunk::getPostVar('ExpectToEnrollDate') : '';
			$lFields['ExpelHistory'] = (Yunk::getPostVar('ExpelHistory') != NOTSET) ? Yunk::getPostVar('ExpelHistory') : '';
			$lFields['ExperimentOrAbuse'] = (Yunk::getPostVar('ExperimentOrAbuse') != NOTSET) ? Yunk::getPostVar('ExperimentOrAbuse') : '';
			$lFields['ExternalID'] = (Yunk::getPostVar('ExternalID') != NOTSET) ? Yunk::getPostVar('ExternalID') : '';
			$lFields['EyeColor'] = (Yunk::getPostVar('EyeColor') != NOTSET) ? Yunk::getPostVar('EyeColor') : '';
			$lFields['FinancialStatus'] = (Yunk::getPostVar('FinancialStatus') != NOTSET) ? Yunk::getPostVar('FinancialStatus') : '';
			$lFields['GoalAchieve'] = (Yunk::getPostVar('GoalAchieve') != NOTSET) ? Yunk::getPostVar('GoalAchieve') : '';
			$lFields['Grades'] = (Yunk::getPostVar('Grades') != NOTSET) ? Yunk::getPostVar('Grades') : '';
			$lFields['GuardAddress'] = (Yunk::getPostVar('GuardAddress') != NOTSET) ? Yunk::getPostVar('GuardAddress') : '';
			$lFields['GuardCity'] = (Yunk::getPostVar('GuardCity') != NOTSET) ? Yunk::getPostVar('GuardCity') : '';
			$lFields['GuardDOB'] = (Yunk::getPostVar('GuardDOB') != NOTSET) ? Yunk::getPostVar('GuardDOB') : '';
			$lFields['GuardEmail'] = (Yunk::getPostVar('GuardEmail') != NOTSET) ? Yunk::getPostVar('GuardEmail') : '';
			$lFields['GuardEmployer'] = (Yunk::getPostVar('GuardEmployer') != NOTSET) ? Yunk::getPostVar('GuardEmployer') : '';
			$lFields['GuardFax'] = (Yunk::getPostVar('GuardFax') != NOTSET) ? Yunk::getPostVar('GuardFax') : '';
			$lFields['GuardHomePhone'] = (Yunk::getPostVar('GuardHomePhone') != NOTSET) ? Yunk::getPostVar('GuardHomePhone') : '';
			$lFields['GuardJobTitle'] = (Yunk::getPostVar('GuardJobTitle') != NOTSET) ? Yunk::getPostVar('GuardJobTitle') : '';
			$lFields['GuardMethod'] = (Yunk::getPostVar('GuardMethod') != NOTSET) ? Yunk::getPostVar('GuardMethod') : '';
			$lFields['GuardMobilePhone'] = (Yunk::getPostVar('GuardMobilePhone') != NOTSET) ? Yunk::getPostVar('GuardMobilePhone') : '';
			$lFields['GuardName'] = (Yunk::getPostVar('GuardName') != NOTSET) ? Yunk::getPostVar('GuardName') : '';
			$lFields['GuardRelDesc'] = (Yunk::getPostVar('GuardRelDesc') != NOTSET) ? Yunk::getPostVar('GuardRelDesc') : '';
			$lFields['GuardRelationship'] = (Yunk::getPostVar('GuardRelationship') != NOTSET) ? Yunk::getPostVar('GuardRelationship') : '';
			$lFields['GuardReligion'] = (Yunk::getPostVar('GuardReligion') != NOTSET) ? Yunk::getPostVar('GuardReligion') : '';
			$lFields['GuardSSN'] = (Yunk::getPostVar('GuardSSN') != NOTSET) ? Yunk::getPostVar('GuardSSN') : '';
			$lFields['GuardState'] = (Yunk::getPostVar('GuardState') != NOTSET) ? Yunk::getPostVar('GuardState') : '';
			$lFields['GuardWorkEmail'] = (Yunk::getPostVar('GuardWorkEmail') != NOTSET) ? Yunk::getPostVar('GuardWorkEmail') : '';
			$lFields['GuardWorkFax'] = (Yunk::getPostVar('GuardWorkFax') != NOTSET) ? Yunk::getPostVar('GuardWorkFax') : '';
			$lFields['GuardWorkPhone'] = (Yunk::getPostVar('GuardWorkPhone') != NOTSET) ? Yunk::getPostVar('GuardWorkPhone') : '';
			$lFields['GuardZip'] = (Yunk::getPostVar('GuardZip') != NOTSET) ? Yunk::getPostVar('GuardZip') : '';
			$lFields['HairColor'] = (Yunk::getPostVar('HairColor') != NOTSET) ? Yunk::getPostVar('HairColor') : '';
			$lFields['Health'] = (Yunk::getPostVar('Health') != NOTSET) ? Yunk::getPostVar('Health') : '';
			$lFields['HealthIssues'] = (Yunk::getPostVar('HealthIssues') != NOTSET) ? Yunk::getPostVar('HealthIssues') : '';
			$lFields['Height'] = (Yunk::getPostVar('Height') != NOTSET) ? Yunk::getPostVar('Height') : '';
			$lFields['HistoryViolence'] = (Yunk::getPostVar('HistoryViolence') != NOTSET) ? Yunk::getPostVar('HistoryViolence') : '';
			$lFields['HomePhone'] = (Yunk::getPostVar('HomePhone') != NOTSET) ? Yunk::getPostVar('HomePhone') : '';
			$lFields['HowHear'] = (Yunk::getPostVar('HowHear') != NOTSET) ? Yunk::getPostVar('HowHear') : '';
			$lFields['IEPOr504'] = (Yunk::getPostVar('IEPOr504') != NOTSET) ? Yunk::getPostVar('IEPOr504') : '';
			$lFields['IPAddress'] = (Yunk::getPostVar('IPAddress') != NOTSET) ? Yunk::getPostVar('IPAddress') : '';
			$lFields['IQ'] = (Yunk::getPostVar('IQ') != NOTSET) ? Yunk::getPostVar('IQ') : '';
			$lFields['InquiryReason'] = (Yunk::getPostVar('InquiryReason') != NOTSET) ? Yunk::getPostVar('InquiryReason') : '';
			$lFields['InsuranceGroupID'] = (Yunk::getPostVar('InsuranceGroupID') != NOTSET) ? Yunk::getPostVar('InsuranceGroupID') : '';
			$lFields['InsuranceMemberID'] = (Yunk::getPostVar('InsuranceMemberID') != NOTSET) ? Yunk::getPostVar('InsuranceMemberID') : '';
			$lFields['InsurancePhone'] = (Yunk::getPostVar('InsurancePhone') != NOTSET) ? Yunk::getPostVar('InsurancePhone') : '';
			$lFields['InsurancePolicyID'] = (Yunk::getPostVar('InsurancePolicyID') != NOTSET) ? Yunk::getPostVar('InsurancePolicyID') : '';
			$lFields['InsuranceProvider'] = (Yunk::getPostVar('InsuranceProvider') != NOTSET) ? Yunk::getPostVar('InsuranceProvider') : '';
			$lFields['InsuranceType'] = (Yunk::getPostVar('InsuranceType') != NOTSET) ? Yunk::getPostVar('InsuranceType') : '';
			$lFields['InternetHistory'] = (Yunk::getPostVar('InternetHistory') != NOTSET) ? Yunk::getPostVar('InternetHistory') : '';
			$lFields['LeadPassword'] = (Yunk::getPostVar('LeadPassword') != NOTSET) ? Yunk::getPostVar('LeadPassword') : '';
			$lFields['LeadSource'] = (Yunk::getPostVar('LeadSource') != NOTSET) ? Yunk::getPostVar('LeadSource') : '';
			$lFields['LegalDesc'] = (Yunk::getPostVar('LegalDesc') != NOTSET) ? Yunk::getPostVar('LegalDesc') : '';
			$lFields['MedDesc'] = (Yunk::getPostVar('MedDesc') != NOTSET) ? Yunk::getPostVar('MedDesc') : '';
			$lFields['Medications'] = (Yunk::getPostVar('Medications') != NOTSET) ? Yunk::getPostVar('Medications') : '';
			$lFields['MentalIllnessDesc'] = (Yunk::getPostVar('MentalIllnessDesc') != NOTSET) ? Yunk::getPostVar('MentalIllnessDesc') : '';
			$lFields['MonthlyBudget'] = (Yunk::getPostVar('MonthlyBudget') != NOTSET) ? Yunk::getPostVar('MonthlyBudget') : '';
			$lFields['NextCourtDate'] = (Yunk::getPostVar('NextCourtDate') != NOTSET) ? Yunk::getPostVar('NextCourtDate') : '';
			$lFields['PassCode'] = (Yunk::getPostVar('PassCode') != NOTSET) ? Yunk::getPostVar('PassCode') : '';
			$lFields['PassCodeDate'] = (Yunk::getPostVar('PassCodeDate') != NOTSET) ? Yunk::getPostVar('PassCodeDate') : '';
			$lFields['PastSuicidalDesc'] = (Yunk::getPostVar('PastSuicidalDesc') != NOTSET) ? Yunk::getPostVar('PastSuicidalDesc') : '';
			$lFields['PastTrauma'] = (Yunk::getPostVar('PastTrauma') != NOTSET) ? Yunk::getPostVar('PastTrauma') : '';
			$lFields['PastTreatments'] = (Yunk::getPostVar('PastTreatments') != NOTSET) ? Yunk::getPostVar('PastTreatments') : '';
			$lFields['PatientAge'] = (Yunk::getPostVar('PatientAge') != NOTSET) ? Yunk::getPostVar('PatientAge') : '';
			$lFields['PatientDOB'] = (Yunk::getPostVar('PatientDOB') != NOTSET) ? Yunk::getPostVar('PatientDOB') : '';
			$lFields['PatientGender'] = (Yunk::getPostVar('PatientGender') != NOTSET) ? Yunk::getPostVar('PatientGender') : '';
			$lFields['PatientName'] = (Yunk::getPostVar('PatientName') != NOTSET) ? Yunk::getPostVar('PatientName') : '';
			$lFields['PhysicalLimits'] = (Yunk::getPostVar('PhysicalLimits') != NOTSET) ? Yunk::getPostVar('PhysicalLimits') : '';
			$lFields['PreAppFilePath'] = (Yunk::getPostVar('PreAppFilePath') != NOTSET) ? Yunk::getPostVar('PreAppFilePath') : '';
			$lFields['ProbationDesc'] = (Yunk::getPostVar('ProbationDesc') != NOTSET) ? Yunk::getPostVar('ProbationDesc') : '';
			$lFields['RefReason'] = (Yunk::getPostVar('RefReason') != NOTSET) ? Yunk::getPostVar('RefReason') : '';
			$lFields['RefSource'] = (Yunk::getPostVar('RefSource') != NOTSET) ? Yunk::getPostVar('RefSource') : '';
			$lFields['RelHistory'] = (Yunk::getPostVar('RelHistory') != NOTSET) ? Yunk::getPostVar('RelHistory') : '';
			$lFields['Religion'] = (Yunk::getPostVar('Religion') != NOTSET) ? Yunk::getPostVar('Religion') : '';
			$lFields['ResourcePlan'] = (Yunk::getPostVar('ResourcePlan') != NOTSET) ? Yunk::getPostVar('ResourcePlan') : '';
			$lFields['RiskTimeline'] = (Yunk::getPostVar('RiskTimeline') != NOTSET) ? Yunk::getPostVar('RiskTimeline') : '';
			$lFields['RunawayOutcome'] = (Yunk::getPostVar('RunawayOutcome') != NOTSET) ? Yunk::getPostVar('RunawayOutcome') : '';
			$lFields['SSN'] = (Yunk::getPostVar('SSN') != NOTSET) ? Yunk::getPostVar('SSN') : '';
			$lFields['SchoolGrade'] = (Yunk::getPostVar('SchoolGrade') != NOTSET) ? Yunk::getPostVar('SchoolGrade') : '';
			$lFields['SchoolHelp'] = (Yunk::getPostVar('SchoolHelp') != NOTSET) ? Yunk::getPostVar('SchoolHelp') : '';
			$lFields['SchoolOnTrack'] = (Yunk::getPostVar('SchoolOnTrack') != NOTSET) ? Yunk::getPostVar('SchoolOnTrack') : '';
			$lFields['SelfHarmDesc'] = (Yunk::getPostVar('SelfHarmDesc') != NOTSET) ? Yunk::getPostVar('SelfHarmDesc') : '';
			$lFields['ServicesPrefered'] = (Yunk::getPostVar('ServicesPrefered') != NOTSET) ? Yunk::getPostVar('ServicesPrefered') : '';
			$lFields['ShippingAddress1'] = (Yunk::getPostVar('ShippingAddress1') != NOTSET) ? Yunk::getPostVar('ShippingAddress1') : '';
			$lFields['ShippingAddress2'] = (Yunk::getPostVar('ShippingAddress2') != NOTSET) ? Yunk::getPostVar('ShippingAddress2') : '';
			$lFields['ShippingCity'] = (Yunk::getPostVar('ShippingCity') != NOTSET) ? Yunk::getPostVar('ShippingCity') : '';
			$lFields['ShippingCountry'] = (Yunk::getPostVar('ShippingCountry') != NOTSET) ? Yunk::getPostVar('ShippingCountry') : '';
			$lFields['ShippingState'] = (Yunk::getPostVar('ShippingState') != NOTSET) ? Yunk::getPostVar('ShippingState') : '';
			$lFields['ShippingZip'] = (Yunk::getPostVar('ShippingZip') != NOTSET) ? Yunk::getPostVar('ShippingZip') : '';
			$lFields['ShirtSize'] = (Yunk::getPostVar('ShirtSize') != NOTSET) ? Yunk::getPostVar('ShirtSize') : '';
			$lFields['ShoeSize'] = (Yunk::getPostVar('ShoeSize') != NOTSET) ? Yunk::getPostVar('ShoeSize') : '';
			$lFields['Source800Num'] = (Yunk::getPostVar('Source800Num') != NOTSET) ? Yunk::getPostVar('Source800Num') : '';
			$lFields['SourceURL'] = (Yunk::getPostVar('SourceURL') != NOTSET) ? Yunk::getPostVar('SourceURL') : '';
			$lFields['SubID'] = (Yunk::getPostVar('SubID') != NOTSET) ? Yunk::getPostVar('SubID') : '';
			$lFields['Suicidal'] = (Yunk::getPostVar('Suicidal') != NOTSET) ? Yunk::getPostVar('Suicidal') : '';
			$lFields['SuicideAttemptDesc'] = (Yunk::getPostVar('SuicideAttemptDesc') != NOTSET) ? Yunk::getPostVar('SuicideAttemptDesc') : '';
			$lFields['SuicideDocNotes'] = (Yunk::getPostVar('SuicideDocNotes') != NOTSET) ? Yunk::getPostVar('SuicideDocNotes') : '';
			$lFields['TermsApprovedBy'] = (Yunk::getPostVar('TermsApprovedBy') != NOTSET) ? Yunk::getPostVar('TermsApprovedBy') : '';
			$lFields['TermsApprovedDate'] = (Yunk::getPostVar('TermsApprovedDate') != NOTSET) ? Yunk::getPostVar('TermsApprovedDate') : '';
			$lFields['TermsApprovedMethod'] = (Yunk::getPostVar('TermsApprovedMethod') != NOTSET) ? Yunk::getPostVar('TermsApprovedMethod') : '';
			$lFields['TherapyDesc'] = (Yunk::getPostVar('TherapyDesc') != NOTSET) ? Yunk::getPostVar('TherapyDesc') : '';
			$lFields['TreatmentResponse'] = (Yunk::getPostVar('TreatmentResponse') != NOTSET) ? Yunk::getPostVar('TreatmentResponse') : '';
			$lFields['WaistSize'] = (Yunk::getPostVar('WaistSize') != NOTSET) ? Yunk::getPostVar('WaistSize') : '';
			$lFields['Website'] = (Yunk::getPostVar('Website') != NOTSET) ? Yunk::getPostVar('Website') : '';
			$lFields['Weight'] = (Yunk::getPostVar('Weight') != NOTSET) ? Yunk::getPostVar('Weight') : '';
			$lFields['WorkPhone'] = (Yunk::getPostVar('WorkPhone') != NOTSET) ? Yunk::getPostVar('WorkPhone') : '';

			$lFields['AlcoholOrMarijuana'] = (Yunk::getPostVar('AlcoholOrMarijuana') != NOTSET) ? Yunk::getPostVar('AlcoholOrMarijuana') : 0;
			$lFields['AwareOfTreatmentCosts'] = (Yunk::getPostVar('AwareOfTreatmentCosts') != NOTSET) ? Yunk::getPostVar('AwareOfTreatmentCosts') : 0;
			$lFields['CampaignID'] = (Yunk::getPostVar('CampaignID') != NOTSET) ? Yunk::getPostVar('CampaignID') : 0;
			$lFields['ChristianProgram'] = (Yunk::getPostVar('ChristianProgram') != NOTSET) ? Yunk::getPostVar('ChristianProgram') : 0;
			$lFields['ClickID'] = (Yunk::getPostVar('ClickID') != NOTSET) ? Yunk::getPostVar('ClickID') : 0;
			$lFields['GenderSpecific'] = (Yunk::getPostVar('GenderSpecific') != NOTSET) ? Yunk::getPostVar('GenderSpecific') : 0;
			$lFields['GuardEC'] = (Yunk::getPostVar('GuardEC') != NOTSET) ? Yunk::getPostVar('GuardEC') : 0;
			$lFields['GuardLegalCust'] = (Yunk::getPostVar('GuardLegalCust') != NOTSET) ? Yunk::getPostVar('GuardLegalCust') : 0;
			$lFields['GuardPG'] = (Yunk::getPostVar('GuardPG') != NOTSET) ? Yunk::getPostVar('GuardPG') : 0;
			$lFields['GuardPhysCust'] = (Yunk::getPostVar('GuardPhysCust') != NOTSET) ? Yunk::getPostVar('GuardPhysCust') : 0;
			$lFields['GuardSponsor'] = (Yunk::getPostVar('GuardSponsor') != NOTSET) ? Yunk::getPostVar('GuardSponsor') : 0;
			$lFields['IsAdopted'] = (Yunk::getPostVar('IsAdopted') != NOTSET) ? Yunk::getPostVar('IsAdopted') : 0;
			$lFields['IsCourtOrdered'] = (Yunk::getPostVar('IsCourtOrdered') != NOTSET) ? Yunk::getPostVar('IsCourtOrdered') : 0;
			$lFields['IsDD'] = (Yunk::getPostVar('IsDD') != NOTSET) ? Yunk::getPostVar('IsDD') : 0;
			$lFields['IsDrugUse'] = (Yunk::getPostVar('IsDrugUse') != NOTSET) ? Yunk::getPostVar('IsDrugUse') : 0;
			$lFields['IsEmergency'] = (Yunk::getPostVar('IsEmergency') != NOTSET) ? Yunk::getPostVar('IsEmergency') : 0;
			$lFields['IsMentalHealth'] = (Yunk::getPostVar('IsMentalHealth') != NOTSET) ? Yunk::getPostVar('IsMentalHealth') : 0;
			$lFields['IsRunaway'] = (Yunk::getPostVar('IsRunaway') != NOTSET) ? Yunk::getPostVar('IsRunaway') : 0;
			$lFields['IsSexuallyActive'] = (Yunk::getPostVar('IsSexuallyActive') != NOTSET) ? Yunk::getPostVar('IsSexuallyActive') : 0;
			$lFields['IsViolent'] = (Yunk::getPostVar('IsViolent') != NOTSET) ? Yunk::getPostVar('IsViolent') : 0;
			$lFields['KnowChildRight'] = (Yunk::getPostVar('KnowChildRight') != NOTSET) ? Yunk::getPostVar('KnowChildRight') : 0;
			$lFields['LandingPageID'] = (Yunk::getPostVar('LandingPageID') != NOTSET) ? Yunk::getPostVar('LandingPageID') : 0;
			$lFields['PublisherID'] = (Yunk::getPostVar('PublisherID') != NOTSET) ? Yunk::getPostVar('PublisherID') : 0;
			$lFields['ReferCompanyID'] = (Yunk::getPostVar('ReferCompanyID') != NOTSET) ? Yunk::getPostVar('ReferCompanyID') : 0;

			if (Yunk::getPostVar('Status') != NOTSET) {
				$lFields['Status'] = Yunk::getPostVar('Status');
			}
			
			$lFields['CompanyID'] = $productDetails['CompanyID'];
			
			$lFields['Disposition'] = '5';
			$lFields['InitialDisposition'] = '5';
			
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
			
			$myResult = 'Approved';
			$myResultDesc = 'New Lead';	
			
			
			//echo 'mail ';
			
			//echo mail('ericyunker@gmail.com','subject','message');
			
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
			
			// send e-mail for new lead
			$myMail = Yunk::getObject('PHPMailer');
		
			$emailSubject = 'Online Inquiry from '.Yunk::getPostVar('FirstName').' '.Yunk::getPostVar('LastName').' - '.RFC_CO_NAME;
			
			if (isset($_REQUEST['country'])) {
				$extraCountry = '
			Country: '.$_REQUEST['country'];
			} else {
				$extraCountry = '';
			}
			
			$emailText = '

Online Form Inquiry - '.RFC_CO_NAME.'

-------------------------------
Contact Information:
-------------------------------

Name '.Yunk::getPostVar('FirstName').' '.Yunk::getPostVar('LastName').' 
Email: '.Yunk::getPostVar('EmailAddress').'
Phone: '.$lFields['CellPhone'].' 
Comment: '.$lFields['GoalAchieve'].' 

--------------------------------------
More details can be found by logging into
your account at '.THEFULLWEBURL.'login/
______________________________________

Thanks,
The '.OUR_COMPANY_NAME.' Team

			';
	
			$myMail->AddReplyTo('delivery@'.RFC_DOMAIN_NAME, RFC_CO_NAME.' LMS');
			$myMail->SetFrom('delivery@'.RFC_DOMAIN_NAME, RFC_CO_NAME.' LMS');

			$myMail->AddAddress(RFC_CO_EMAIL, '');
			$myMail->AddBcc(Yunk::getPostVar('EmailAddress'), '');
			$myMail->AddBcc('craig@redfrogseo.com', '');

			$myMail->Subject = $emailSubject;
			$myMail->IsHTML(false);
			$myMail->Body = $emailText;
			$myMail->Send();
			$myMail = NULL;


			// send auto responder
			// $myMail = Yunk::getObject('PHPMailer');
			// $emailSubject = 'Thank You for your submission';
			// $emailText = 'This is your autoresponder, now you know we are alive.';
			// $myMail = NULL;


			// auto assign code
			$companyID = $productDetails['CompanyID'];
			$assignToUser = WIDG_FORM_ASSIGNTO_USERID;
			
			if ($assignToUser != 0) {
				$toDo = Yunk::getModel('ToDoData');
				$csUserID = $lead->getInfo('CSUserID',$leadID);
				if ($csUserID == 0) {
					$toDo->addLeadToDo($assignToUser,'+1 day','Assign Rep to '.Yunk::getPostVar('FirstName').' '.Yunk::getPostVar('LastName'),$leadID);
				}
			}
			if (Yunk::getPostVar('Status') == 'Backlink') {
				$toDo->addLeadToDo(235,'+1 day','Follow up with '.Yunk::getPostVar('FirstName').' '.Yunk::getPostVar('LastName'),$leadID);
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