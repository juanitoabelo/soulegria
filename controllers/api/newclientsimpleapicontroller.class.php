<?php

class NewClientSimpleAPIController extends YunkAPIController
{

	public function doAPI() {
		
		// this is a post web service for a sale, lets run it now
		$postURL = THEFULLURL.'api/newclient/';
		
		$campaign = Yunk::getModel('CampaignData');
		$campaignDetails = $campaign->getInfoAll(Yunk::getPostVar('CampaignID'));
		
		$billCountry = (Yunk::getPostVar('BillCountry') != NOTSET) ? Yunk::getPostVar('BillCountry') : 'US';
		
		$argList['FirstName'] = Yunk::getPostVar('FirstName');
		$argList['LastName'] = Yunk::getPostVar('LastName');
		$argList['EmailAddress'] = Yunk::getPostVar('EmailAddress');
		$argList['HomePhone'] = Yunk::getPostVar('HomePhone');
		$argList['CampaignID'] = Yunk::getPostVar('CampaignID');
		$argList['CardNum'] = Yunk::getPostVar('CardNum');
		$argList['PublisherID'] = Yunk::getPostVar('PublisherID');
		$argList['ClickID'] = Yunk::getPostVar('ClickID');
		$argList['ReferCompanyID'] = Yunk::getPostVar('ReferCompanyID');
		$argList['LeadID'] = Yunk::getPostVar('LeadID');
		$argList['LandingPageID'] = Yunk::getPostVar('LandingPageID');
		$argList['CompanyID'] = $campaignDetails['CompanyID'];
		$argList['BillAddress'] = Yunk::getPostVar('BillAddress');
		$argList['BillCity'] = Yunk::getPostVar('BillCity');
		$argList['BillState'] = Yunk::getPostVar('BillState');
		$argList['BillZip'] = Yunk::getPostVar('BillZip');
		$argList['BillCountry'] = $billCountry;
		$argList['CardType'] = Yunk::getPostVar('CardType');
		$argList['ExpMonth'] = Yunk::getPostVar('ExpMonth');
		$argList['ExpYear'] = Yunk::getPostVar('ExpYear');
		$argList['SubID'] = Yunk::getSessionUserVar('FirstName').' '.Yunk::getSessionUserVar('LastName');
		$argList['SubID2'] = '';
		$argList['CardCode'] = Yunk::getPostVar('CardCode');
		$argList['IPAddress'] = Yunk::getPostVar('IPAddress');
		$argList['apikey'] = Yunk::getPostVar('apikey');
		$argList['OrderURL'] = Yunk::getPostVar('OrderURL');
		$argList['CSUserID'] = Yunk::getPostVar('CSUserID');
		
		$Rec_Data = Yunk::doCURL($postURL,$argList);
		
		$varString = base64_decode($Rec_Data);
		
		parse_str($varString,$resultArray);
		
		echo $resultArray['ClientID'].'-'.$resultArray['MyResult'].'-'.$resultArray['MyResultDesc'].'-'.$Rec_Data;
		
	}
	
}

?>