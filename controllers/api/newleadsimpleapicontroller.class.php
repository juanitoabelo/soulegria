<?php

class NewLeadSimpleAPIController extends YunkAPIController
{

	public function doAPI() {
		
		// this is a post web service for a sale, lets run it now
		$postURL = THEFULLURL.'api/newlead/';
		
		$campaign = Yunk::getModel('CampaignData');
		$campaignDetails = $campaign->getInfoAll(Yunk::getPostVar('CampaignID'));
		
		$billCountry = (Yunk::getPostVar('BillCountry') != NOTSET) ? Yunk::getPostVar('BillCountry') : 'US';
		
		$argList['FirstName'] = Yunk::getPostVar('FirstName');
		$argList['LastName'] = Yunk::getPostVar('LastName');
		$argList['EmailAddress'] = Yunk::getPostVar('EmailAddress');
		$argList['HomePhone'] = Yunk::getPostVar('HomePhone');
		$argList['CampaignID'] = Yunk::getPostVar('CampaignID');
		$argList['PublisherID'] = Yunk::getPostVar('PublisherID');
		$argList['ClickID'] = Yunk::getPostVar('ClickID');
		$argList['ReferCompanyID'] = Yunk::getPostVar('ReferCompanyID');
		$argList['LandingPageID'] = Yunk::getPostVar('LandingPageID');
		$argList['CompanyID'] = $campaignDetails['CompanyID'];
		$argList['ShippingAddress1'] = Yunk::getPostVar('ShippingAddress1');
		$argList['ShippingCity'] = Yunk::getPostVar('ShippingCity');
		$argList['ShippingState'] = Yunk::getPostVar('ShippingState');
		$argList['ShippingZip'] = Yunk::getPostVar('ShippingZip');
		$argList['ShippingCountry'] = $billCountry;
		$argList['CompanyName'] = Yunk::getPostVar('CompanyName');
		$argList['SubID'] = Yunk::getSessionUserVar('FirstName').' '.Yunk::getSessionUserVar('LastName');
		$argList['IPAddress'] = Yunk::getPostVar('IPAddress');
		$argList['apikey'] = Yunk::getPostVar('apikey');
		$argList['OrderURL'] = Yunk::getPostVar('OrderURL');
		$argList['CSUserID'] = Yunk::getPostVar('CSUserID');
		$argList['InitialDisposition'] = (Yunk::getPostVar('InitialDisposition') != NOTSET) ? Yunk::getPostVar('InitialDisposition') : 0;
		if (Yunk::getPostVar('Status') != NOTSET) {
			$argList['Status'] = Yunk::getPostVar('Status');
		}
		
		$argList['PatientName'] = (Yunk::getPostVar('PatientName') != NOTSET) ? Yunk::getPostVar('PatientName') : '';
		$argList['PatientDOB'] = (Yunk::getPostVar('PatientDOB') != NOTSET) ? Yunk::getPostVar('PatientDOB') : '';
		$argList['PatientGender'] = (Yunk::getPostVar('PatientGender') != NOTSET) ? Yunk::getPostVar('PatientGender') : '';
		$argList['InsuranceProvider'] = (Yunk::getPostVar('InsuranceProvider') != NOTSET) ? Yunk::getPostVar('InsuranceProvider') : '';
		$argList['InsuranceType'] = (Yunk::getPostVar('InsuranceType') != NOTSET) ? Yunk::getPostVar('InsuranceType') : '';
		$argList['Medications'] = (Yunk::getPostVar('Medications') != NOTSET) ? Yunk::getPostVar('Medications') : '';
		$argList['Diagnosis'] = (Yunk::getPostVar('Diagnosis') != NOTSET) ? Yunk::getPostVar('Diagnosis') : '';
		$argList['Behaviors'] = (Yunk::getPostVar('Behaviors') != NOTSET) ? Yunk::getPostVar('Behaviors') : '';
		$argList['PastTreatments'] = (Yunk::getPostVar('PastTreatments') != NOTSET) ? Yunk::getPostVar('PastTreatments') : '';
		$argList['TreatmentResponse'] = (Yunk::getPostVar('TreatmentResponse') != NOTSET) ? Yunk::getPostVar('TreatmentResponse') : '';
		$argList['PastTrauma'] = (Yunk::getPostVar('PastTrauma') != NOTSET) ? Yunk::getPostVar('PastTrauma') : '';
		$argList['Grades'] = (Yunk::getPostVar('Grades') != NOTSET) ? Yunk::getPostVar('Grades') : '';
		$argList['CriminalRecord'] = (Yunk::getPostVar('CriminalRecord') != NOTSET) ? Yunk::getPostVar('CriminalRecord') : '';
		$argList['NextCourtDate'] = (Yunk::getPostVar('NextCourtDate') != NOTSET) ? Yunk::getPostVar('NextCourtDate') : '';
		$argList['LeadSource'] = (Yunk::getPostVar('LeadSource') != NOTSET) ? Yunk::getPostVar('LeadSource') : '';
		$argList['FinancialStatus'] = (Yunk::getPostVar('FinancialStatus') != NOTSET) ? Yunk::getPostVar('FinancialStatus') : '';
		$argList['GoalAchieve'] = (Yunk::getPostVar('GoalAchieve') != NOTSET) ? Yunk::getPostVar('GoalAchieve') : '';
		$argList['DesiredTreatment'] = (Yunk::getPostVar('DesiredTreatment') != NOTSET) ? Yunk::getPostVar('DesiredTreatment') : '';
		$argList['BothParents'] = (Yunk::getPostVar('BothParents') != NOTSET) ? Yunk::getPostVar('BothParents') : '';
		$argList['BestContact'] = (Yunk::getPostVar('BestContact') != NOTSET) ? Yunk::getPostVar('BestContact') : '';
		
		$argList['PatientAge'] = (Yunk::getPostVar('PatientAge') != NOTSET) ? Yunk::getPostVar('PatientAge') : 0;
		$argList['IsAdopted'] = (Yunk::getPostVar('IsAdopted') != NOTSET) ? Yunk::getPostVar('IsAdopted') : 0;
		$argList['IsDrugUse'] = (Yunk::getPostVar('IsDrugUse') != NOTSET) ? Yunk::getPostVar('IsDrugUse') : 0;
		$argList['IsSexuallyActive'] = (Yunk::getPostVar('IsSexuallyActive') != NOTSET) ? Yunk::getPostVar('IsSexuallyActive') : 0;
		$argList['IsViolent'] = (Yunk::getPostVar('IsViolent') != NOTSET) ? Yunk::getPostVar('IsViolent') : 0;
		$argList['IsCourtOrdered'] = (Yunk::getPostVar('IsCourtOrdered') != NOTSET) ? Yunk::getPostVar('IsCourtOrdered') : 0;
		$argList['KnowChildRight'] = (Yunk::getPostVar('KnowChildRight') != NOTSET) ? Yunk::getPostVar('KnowChildRight') : 0;
		$argList['GenderSpecific'] = (Yunk::getPostVar('GenderSpecific') != NOTSET) ? Yunk::getPostVar('GenderSpecific') : 0;
		$argList['ChristianProgram'] = (Yunk::getPostVar('ChristianProgram') != NOTSET) ? Yunk::getPostVar('ChristianProgram') : 0;
		
		$argList['Website'] = (Yunk::getPostVar('Website') != NOTSET) ? Yunk::getPostVar('Website') : '';
		
		if (Yunk::getPostVar('comments') != NOTSET) {
			$argList['comments'] = Yunk::getPostVar('comments');
		}
		
		$Rec_Data = Yunk::doCURL($postURL,$argList);
		
		$varString = base64_decode($Rec_Data);
		
		parse_str($varString,$resultArray);
		
		echo $resultArray['LeadID'].'-'.$resultArray['MyResult'].'-'.$resultArray['MyResultDesc'].'-'.$Rec_Data;
		
	}
	
}

?>