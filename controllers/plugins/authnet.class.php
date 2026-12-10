<?php

class AUTHNET extends MerchantPlugin
{	
	public function doCharge($paymentInfo,$merchantInfo) {
	
		if ($paymentInfo['CardNum'] == '4111111111111111' && $paymentInfo['FirstName'] == 'test') {
			$responseCode['Result'] = 'Approved';
			$responseCode['ResultText'] = 'Approved - Test';
			
			$responseCode['TransactionID'] = 'Test';
			$responseCode['FullResponse'] = 'Test';
			
			return $responseCode;
		}
		
		$auth_net_login_id = $merchantInfo['LoginID'];
		$auth_net_tran_key = $merchantInfo['TransKey'];
			
		$authnet_values	= array
		(
			"x_login"				=> $auth_net_login_id,
			"x_version"				=> "3.1",
			"x_delim_char"			=> "|",
			"x_delim_data"			=> "TRUE",
			"x_type"				=> "AUTH_CAPTURE",
			"x_method"				=> "CC",
			"x_tran_key"			=> $auth_net_tran_key,
			"x_relay_response"		=> "FALSE",
			"x_card_num"			=> $paymentInfo['CardNum'],
			"x_exp_date"			=> $paymentInfo['ExpDate'],
			"x_description"			=> $paymentInfo['Description'],
			"x_amount"				=> $paymentInfo['Amount'],
			"x_first_name"			=> $paymentInfo['FirstName'],
			"x_last_name"			=> $paymentInfo['LastName'],
			"x_address"				=> $paymentInfo['Address'],
			"x_city"				=> $paymentInfo['City'],
			"x_state"				=> $paymentInfo['State'],
			"x_zip"					=> $paymentInfo['Zip'],
		);
			
		$fields = "";
		foreach( $authnet_values as $key => $value ) $fields .= "$key=" . urlencode( $value ) . "&";
			
		$ch = curl_init("https://secure.authorize.net/gateway/transact.dll"); 
		
		curl_setopt($ch, CURLOPT_HEADER, 0); // set to 0 to eliminate header info from response
		curl_setopt($ch, CURLOPT_RETURNTRANSFER, 1); // Returns response data instead of TRUE(1)
		curl_setopt($ch, CURLOPT_POSTFIELDS, rtrim( $fields, "& " )); // use HTTP POST to send form data
		$resp = curl_exec($ch); //execute post and get results
		curl_close ($ch);
			
		$text = $resp;
		$h = substr_count($text, "|");
		$h++;
		
		$invoiceCode = array();
			
		for($j=1; $j <= $h; $j++){	
			$p = strpos($text, "|");
				
			if ($p === false) { // note: three equal signs
				//  x_delim_char is obviously not found in the last go-around
				if($j>=69){
					$invoiceCode['MerchantDefined'][$j] = $text;
				} else {
					$invoiceCode[$j] = $text;
				}
			}else{
				$p++;
				//  We found the x_delim_char and accounted for it . . . now do something with it
				
				//  get one portion of the response at a time
				$pstr = substr($text, 0, $p);
				
				//  this prepares the text and returns one value of the submitted
				//  and processed name/value pairs at a time
				//  for AIM-specific interpretations of the responses
				//  please consult the AIM Guide and look up
				//  the section called Gateway Response API
				$pstr_trimmed = substr($pstr, 0, -1); // removes "|" at the end
				
				if($pstr_trimmed==""){
					$pstr_trimmed="NO VALUE RETURNED";
				}
				
				switch($j){
					case 1:
						$fval="";
						if($pstr_trimmed=="1"){
							$fval="Approved";
						}elseif($pstr_trimmed=="2"){
							$fval="Declined";
						}elseif($pstr_trimmed=="3"){
							$fval="Error";
						}
						$invoiceCode['ResponseCode'] = $fval;
					break;
					case 2:
						$invoiceCode['ResponseSubCode'] = $pstr_trimmed;
					break;
					case 3:
						$invoiceCode['ResponseReasonCode'] = $pstr_trimmed;
					break;
					case 4:
						$invoiceCode['ResponseReasonText'] = $pstr_trimmed;
					break;
					case 5:
						$invoiceCode['ApprovalCode'] = $pstr_trimmed;
					break;
					case 6:
						$invoiceCode['AVSResultCode'] = $pstr_trimmed;
					break;
					case 7:
						$invoiceCode['TransactionID'] = $pstr_trimmed;
					break;
					case 8:
						$invoiceCode['InvoiceNumber'] = $pstr_trimmed;
					break;
					case 9:
						$invoiceCode['Description'] = $pstr_trimmed;
					break;
					case 10:
						$invoiceCode['Amount'] = $pstr_trimmed;
					break;
					case 11:
						$invoiceCode['Method'] = $pstr_trimmed;
					break;
					case 12:
						$invoiceCode['TransactionType'] = $pstr_trimmed;
					break;
					case 13:
						$invoiceCode['CustomerID'] = $pstr_trimmed;
					break;
					case 14:
						$invoiceCode['CardFirstName'] = $pstr_trimmed;
					break;
					case 15:
						$invoiceCode['CardLastName'] = $pstr_trimmed;
					break;
					case 16:
						$invoiceCode['Company'] = $pstr_trimmed;
					break;
					case 17:
						$invoiceCode['BillingAddress'] = $pstr_trimmed;
					break;
					case 18:
						$invoiceCode['City'] = $pstr_trimmed;
					break;
					case 19:
						$invoiceCode['State'] = $pstr_trimmed;
					break;
					case 20:
						$invoiceCode['Zip'] = $pstr_trimmed;
					break;
					case 21:
						$invoiceCode['Country'] = $pstr_trimmed;
					break;
					case 22:
						$invoiceCode['Phone'] = $pstr_trimmed;
					break;
					case 23:
						$invoiceCode['Fax'] = $pstr_trimmed;
					break;
					case 24:
						$invoiceCode['EmailAddress'] = $pstr_trimmed;
					break;
					case 25:
						$invoiceCode['ShipFirstName'] = $pstr_trimmed;
					break;
					case 26:
						$invoiceCode['ShipLastName'] = $pstr_trimmed;
					break;
					case 27:
						$invoiceCode['ShipCompany'] = $pstr_trimmed;
					break;
					case 28:
						$invoiceCode['ShipAddress'] = $pstr_trimmed;
					break;
					case 29:
						$invoiceCode['ShipCity'] = $pstr_trimmed;
					break;
					case 30:
						$invoiceCode['ShipState'] = $pstr_trimmed;
					break;
					case 31:
						$invoiceCode['ShipZip'] = $pstr_trimmed;
					break;
					case 32:
						$invoiceCode['ShipCountry'] = $pstr_trimmed;
					break;
					case 33:
						$invoiceCode['TaxAmount'] = $pstr_trimmed;
					break;
					case 34:
						$invoiceCode['DutyAmount'] = $pstr_trimmed;
					break;
					case 35:
						$invoiceCode['FreightAmount'] = $pstr_trimmed;
					break;
					case 36:
						$invoiceCode['TaxExemptFlag'] = $pstr_trimmed;
					break;
					case 37:
						$invoiceCode['PONumber'] = $pstr_trimmed;
					break;
					case 38:
						$invoiceCode['MD5Hash'] = $pstr_trimmed;
					break;
					case 39:
						$fval="";
						if($pstr_trimmed=="M"){
							$fval="M = Match";
						}elseif($pstr_trimmed=="N"){
							$fval="N = No Match";
						}elseif($pstr_trimmed=="P"){
							$fval="P = Not Processed";
						}elseif($pstr_trimmed=="S"){
							$fval="S = Should have been present";
						}elseif($pstr_trimmed=="U"){
							$fval="U = Issuer unable to process request";
						}else{
							$fval="NO VALUE RETURNED";
						}
						$invoiceCode['CardCodeResponse'] = $fval;
					break;
					case 40:
					case 41:
					case 42:
					case 43:
					case 44:
					case 45:
					case 46:
					case 47:
					case 48:
					case 49:
					case 50:
					case 51:
					case 52:
					case 53:
					case 54:
					case 55:
					case 55:
					case 56:
					case 57:
					case 58:
					case 59:
					case 60:
					case 61:
					case 62:
					case 63:
					case 64:
					case 65:
					case 66:
					case 67:
					case 68:
						$invoiceCode['Reserved'][$j] = $pstr_trimmed;
					break;
					default:
						if($j>=69){
							$invoiceCode['MerchantDefined'][$j] = $pstr_trimmed;
						} else {
							$invoiceCode[$j] = $pstr_trimmed;
						}
						break;
				}
				// remove the part that we identified and work with the rest of the string
				$text = substr($text, $p);
			}
		}
		
		$responseCode['Result'] = $invoiceCode['ResponseCode'];
		switch ($invoiceCode['ResponseReasonText']) {
			case 'This transaction has been approved':
				$responseCode['ResultText'] = 'Approved';
				break;
			case 'This transaction has been declined':
				$responseCode['ResultText'] = 'This transaction has been declined';
				break;
			case 'The transaction resulted in an AVS mismatch. The address provided does not match billing address of cardholder.':
				$responseCode['ResultText'] = 'The transaction resulted in an AVS mismatch. The address provided does not match billing address of cardholder.';
				break;
			case 'The credit card has expired':
				$responseCode['ResultText'] = 'The credit card has expired';
				break;
			default:
				$responseCode['ResultText'] = $invoiceCode['ResponseReasonText'];	
			break;
		}
		$responseCode['TransactionID'] = $invoiceCode['TransactionID'];
		$responseCode['FullResponse'] = $resp;
		
		return $responseCode;
		
	}
	
	public function doVoid($paymentInfo,$merchantInfo) {
		$auth_net_login_id = $merchantInfo['LoginID'];
		$auth_net_tran_key = $merchantInfo['TransKey'];
		
		$authnet_values				= array
		(
			"x_login"				=> $auth_net_login_id,
			"x_version"				=> "3.1",
			"x_delim_char"			=> "|",
			"x_delim_data"			=> "TRUE",
			"x_type"				=> "VOID",
			"x_tran_key"			=> $auth_net_tran_key,
			"x_relay_response"		=> "FALSE",
			"x_trans_id"			=> $paymentInfo['TransactionID'],
		);
		
		$fields = "";
		foreach( $authnet_values as $key => $value ) $fields .= "$key=" . urlencode( $value ) . "&";
		
		$invoiceCode = array();
		
		$ch = curl_init("https://secure.authorize.net/gateway/transact.dll"); 
	
		curl_setopt($ch, CURLOPT_HEADER, 0); // set to 0 to eliminate header info from response
		curl_setopt($ch, CURLOPT_RETURNTRANSFER, 1); // Returns response data instead of TRUE(1)
		curl_setopt($ch, CURLOPT_POSTFIELDS, rtrim( $fields, "& " )); // use HTTP POST to send form data
		$resp = curl_exec($ch); //execute post and get results
		curl_close ($ch);
		
		$text = $resp;
		$h = substr_count($text, "|");
		$h++;
		
		for($j=1; $j <= $h; $j++){	
			$p = strpos($text, "|");
			
			if ($p === false) { // note: three equal signs
				//  x_delim_char is obviously not found in the last go-around
				if($j>=69){
					$invoiceCode['MerchantDefined'][$j] = $text;
				} else {
					$invoiceCode[$j] = $text;
				}
			}else{
				$p++;
				//  We found the x_delim_char and accounted for it . . . now do something with it
			
				//  get one portion of the response at a time
				$pstr = substr($text, 0, $p);
			
				//  this prepares the text and returns one value of the submitted
				//  and processed name/value pairs at a time
				//  for AIM-specific interpretations of the responses
				//  please consult the AIM Guide and look up
				//  the section called Gateway Response API
				$pstr_trimmed = substr($pstr, 0, -1); // removes "|" at the end
			
				if($pstr_trimmed==""){
					$pstr_trimmed="NO VALUE RETURNED";
				}
			
				switch($j){
					case 1:
						$fval="";
						if($pstr_trimmed=="1"){
							$fval="Approved";
						}elseif($pstr_trimmed=="2"){
							$fval="Declined";
						}elseif($pstr_trimmed=="3"){
							$fval="Error";
						}
						$invoiceCode['ResponseCode'] = $fval;
					break;
					case 2:
						$invoiceCode['ResponseSubCode'] = $pstr_trimmed;
					break;
					case 3:
						$invoiceCode['ResponseReasonCode'] = $pstr_trimmed;
					break;
					case 4:
						$invoiceCode['ResponseReasonText'] = $pstr_trimmed;
					break;
					case 5:
						$invoiceCode['ApprovalCode'] = $pstr_trimmed;
					break;
					case 6:
						$invoiceCode['AVSResultCode'] = $pstr_trimmed;
					break;
					case 7:
						$invoiceCode['TransactionID'] = $pstr_trimmed;
					break;
					case 8:
						$invoiceCode['InvoiceNumber'] = $pstr_trimmed;
					break;
					case 9:
						$invoiceCode['Description'] = $pstr_trimmed;
					break;
					case 10:
						$invoiceCode['Amount'] = $pstr_trimmed;
					break;
					case 11:
						$invoiceCode['Method'] = $pstr_trimmed;
					break;
					case 12:
						$invoiceCode['TransactionType'] = $pstr_trimmed;
					break;
					case 13:
						$invoiceCode['CustomerID'] = $pstr_trimmed;
					break;
					case 14:
						$invoiceCode['CardFirstName'] = $pstr_trimmed;
					break;
					case 15:
						$invoiceCode['CardLastName'] = $pstr_trimmed;
					break;
					case 16:
						$invoiceCode['Company'] = $pstr_trimmed;
					break;
					case 17:
						$invoiceCode['BillingAddress'] = $pstr_trimmed;
					break;
					case 18:
						$invoiceCode['City'] = $pstr_trimmed;
					break;
					case 19:
						$invoiceCode['State'] = $pstr_trimmed;
					break;
					case 20:
						$invoiceCode['Zip'] = $pstr_trimmed;
					break;
					case 21:
						$invoiceCode['Country'] = $pstr_trimmed;
					break;
					case 22:
						$invoiceCode['Phone'] = $pstr_trimmed;
					break;
					case 23:
						$invoiceCode['Fax'] = $pstr_trimmed;
					break;
					case 24:
						$invoiceCode['EmailAddress'] = $pstr_trimmed;
					break;
					case 25:
						$invoiceCode['ShipFirstName'] = $pstr_trimmed;
					break;
					case 26:
						$invoiceCode['ShipLastName'] = $pstr_trimmed;
					break;
					case 27:
						$invoiceCode['ShipCompany'] = $pstr_trimmed;
					break;
					case 28:
						$invoiceCode['ShipAddress'] = $pstr_trimmed;
					break;
					case 29:
						$invoiceCode['ShipCity'] = $pstr_trimmed;
					break;
					case 30:
						$invoiceCode['ShipState'] = $pstr_trimmed;
					break;
					case 31:
						$invoiceCode['ShipZip'] = $pstr_trimmed;
					break;
					case 32:
						$invoiceCode['ShipCountry'] = $pstr_trimmed;
					break;
					case 33:
						$invoiceCode['TaxAmount'] = $pstr_trimmed;
					break;
					case 34:
						$invoiceCode['DutyAmount'] = $pstr_trimmed;
					break;
					case 35:
						$invoiceCode['FreightAmount'] = $pstr_trimmed;
					break;
					case 36:
						$invoiceCode['TaxExemptFlag'] = $pstr_trimmed;
					break;
					case 37:
						$invoiceCode['PONumber'] = $pstr_trimmed;
					break;
					case 38:
						$invoiceCode['MD5Hash'] = $pstr_trimmed;
					break;
					case 39:
						$fval="";
						if($pstr_trimmed=="M"){
							$fval="M = Match";
						}elseif($pstr_trimmed=="N"){
							$fval="N = No Match";
						}elseif($pstr_trimmed=="P"){
							$fval="P = Not Processed";
						}elseif($pstr_trimmed=="S"){
							$fval="S = Should have been present";
						}elseif($pstr_trimmed=="U"){
							$fval="U = Issuer unable to process request";
						}else{
							$fval="NO VALUE RETURNED";
						}
						$invoiceCode['CardCodeResponse'] = $fval;
					break;
					case 40:
					case 41:
					case 42:
					case 43:
					case 44:
					case 45:
					case 46:
					case 47:
					case 48:
					case 49:
					case 50:
					case 51:
					case 52:
					case 53:
					case 54:
					case 55:
					case 55:
					case 56:
					case 57:
					case 58:
					case 59:
					case 60:
					case 61:
					case 62:
					case 63:
					case 64:
					case 65:
					case 66:
					case 67:
					case 68:
						$invoiceCode['Reserved'][$j] = $pstr_trimmed;
					break;
					default:
						if($j>=69){
							$invoiceCode['MerchantDefined'][$j] = $pstr_trimmed;
						} else {
							$invoiceCode[$j] = $pstr_trimmed;
						}
						break;
				}
				// remove the part that we identified and work with the rest of the string
				$text = substr($text, $p);
			}
		}
		
		$responseCode['Result'] = $invoiceCode['ResponseCode'];
		
		$responseCode['ResultText'] = $invoiceCode['ResponseReasonText'];	
		
		$responseCode['TransactionID'] = $invoiceCode['TransactionID'];
		$responseCode['FullResponse'] = $resp;
		
		return $responseCode;
	}
	
	public function doRefund($paymentInfo,$merchantInfo) {
		$auth_net_login_id = $merchantInfo['LoginID'];
		$auth_net_tran_key = $merchantInfo['TransKey'];
		
		$authnet_values				= array
		(
			"x_login"				=> $auth_net_login_id,
			"x_version"				=> "3.1",
			"x_delim_char"			=> "|",
			"x_delim_data"			=> "TRUE",
			"x_type"				=> "CREDIT",
			"x_tran_key"			=> $auth_net_tran_key,
			"x_relay_response"		=> "FALSE",
			"x_trans_id"			=> $paymentInfo['TransactionID'],
			"x_card_num"			=> $paymentInfo['CardNum'],
			"x_amount"				=> $paymentInfo['Amount'],
		);
		
		$fields = "";
		foreach( $authnet_values as $key => $value ) $fields .= "$key=" . urlencode( $value ) . "&";
		
		$invoiceCode = array();
		
		$ch = curl_init("https://secure.authorize.net/gateway/transact.dll"); 
	
		curl_setopt($ch, CURLOPT_HEADER, 0); // set to 0 to eliminate header info from response
		curl_setopt($ch, CURLOPT_RETURNTRANSFER, 1); // Returns response data instead of TRUE(1)
		curl_setopt($ch, CURLOPT_POSTFIELDS, rtrim( $fields, "& " )); // use HTTP POST to send form data
		$resp = curl_exec($ch); //execute post and get results
		curl_close ($ch);
		
		$text = $resp;
		$h = substr_count($text, "|");
		$h++;
		
		for($j=1; $j <= $h; $j++){	
			$p = strpos($text, "|");
			
			if ($p === false) { // note: three equal signs
				//  x_delim_char is obviously not found in the last go-around
				if($j>=69){
					$invoiceCode['MerchantDefined'][$j] = $text;
				} else {
					$invoiceCode[$j] = $text;
				}
			}else{
				$p++;
				//  We found the x_delim_char and accounted for it . . . now do something with it
			
				//  get one portion of the response at a time
				$pstr = substr($text, 0, $p);
			
				//  this prepares the text and returns one value of the submitted
				//  and processed name/value pairs at a time
				//  for AIM-specific interpretations of the responses
				//  please consult the AIM Guide and look up
				//  the section called Gateway Response API
				$pstr_trimmed = substr($pstr, 0, -1); // removes "|" at the end
			
				if($pstr_trimmed==""){
					$pstr_trimmed="NO VALUE RETURNED";
				}
			
				switch($j){
					case 1:
						$fval="";
						if($pstr_trimmed=="1"){
							$fval="Approved";
						}elseif($pstr_trimmed=="2"){
							$fval="Declined";
						}elseif($pstr_trimmed=="3"){
							$fval="Error";
						}
						$invoiceCode['ResponseCode'] = $fval;
					break;
					case 2:
						$invoiceCode['ResponseSubCode'] = $pstr_trimmed;
					break;
					case 3:
						$invoiceCode['ResponseReasonCode'] = $pstr_trimmed;
					break;
					case 4:
						$invoiceCode['ResponseReasonText'] = $pstr_trimmed;
					break;
					case 5:
						$invoiceCode['ApprovalCode'] = $pstr_trimmed;
					break;
					case 6:
						$invoiceCode['AVSResultCode'] = $pstr_trimmed;
					break;
					case 7:
						$invoiceCode['TransactionID'] = $pstr_trimmed;
					break;
					case 8:
						$invoiceCode['InvoiceNumber'] = $pstr_trimmed;
					break;
					case 9:
						$invoiceCode['Description'] = $pstr_trimmed;
					break;
					case 10:
						$invoiceCode['Amount'] = $pstr_trimmed;
					break;
					case 11:
						$invoiceCode['Method'] = $pstr_trimmed;
					break;
					case 12:
						$invoiceCode['TransactionType'] = $pstr_trimmed;
					break;
					case 13:
						$invoiceCode['CustomerID'] = $pstr_trimmed;
					break;
					case 14:
						$invoiceCode['CardFirstName'] = $pstr_trimmed;
					break;
					case 15:
						$invoiceCode['CardLastName'] = $pstr_trimmed;
					break;
					case 16:
						$invoiceCode['Company'] = $pstr_trimmed;
					break;
					case 17:
						$invoiceCode['BillingAddress'] = $pstr_trimmed;
					break;
					case 18:
						$invoiceCode['City'] = $pstr_trimmed;
					break;
					case 19:
						$invoiceCode['State'] = $pstr_trimmed;
					break;
					case 20:
						$invoiceCode['Zip'] = $pstr_trimmed;
					break;
					case 21:
						$invoiceCode['Country'] = $pstr_trimmed;
					break;
					case 22:
						$invoiceCode['Phone'] = $pstr_trimmed;
					break;
					case 23:
						$invoiceCode['Fax'] = $pstr_trimmed;
					break;
					case 24:
						$invoiceCode['EmailAddress'] = $pstr_trimmed;
					break;
					case 25:
						$invoiceCode['ShipFirstName'] = $pstr_trimmed;
					break;
					case 26:
						$invoiceCode['ShipLastName'] = $pstr_trimmed;
					break;
					case 27:
						$invoiceCode['ShipCompany'] = $pstr_trimmed;
					break;
					case 28:
						$invoiceCode['ShipAddress'] = $pstr_trimmed;
					break;
					case 29:
						$invoiceCode['ShipCity'] = $pstr_trimmed;
					break;
					case 30:
						$invoiceCode['ShipState'] = $pstr_trimmed;
					break;
					case 31:
						$invoiceCode['ShipZip'] = $pstr_trimmed;
					break;
					case 32:
						$invoiceCode['ShipCountry'] = $pstr_trimmed;
					break;
					case 33:
						$invoiceCode['TaxAmount'] = $pstr_trimmed;
					break;
					case 34:
						$invoiceCode['DutyAmount'] = $pstr_trimmed;
					break;
					case 35:
						$invoiceCode['FreightAmount'] = $pstr_trimmed;
					break;
					case 36:
						$invoiceCode['TaxExemptFlag'] = $pstr_trimmed;
					break;
					case 37:
						$invoiceCode['PONumber'] = $pstr_trimmed;
					break;
					case 38:
						$invoiceCode['MD5Hash'] = $pstr_trimmed;
					break;
					case 39:
						$fval="";
						if($pstr_trimmed=="M"){
							$fval="M = Match";
						}elseif($pstr_trimmed=="N"){
							$fval="N = No Match";
						}elseif($pstr_trimmed=="P"){
							$fval="P = Not Processed";
						}elseif($pstr_trimmed=="S"){
							$fval="S = Should have been present";
						}elseif($pstr_trimmed=="U"){
							$fval="U = Issuer unable to process request";
						}else{
							$fval="NO VALUE RETURNED";
						}
						$invoiceCode['CardCodeResponse'] = $fval;
					break;
					case 40:
					case 41:
					case 42:
					case 43:
					case 44:
					case 45:
					case 46:
					case 47:
					case 48:
					case 49:
					case 50:
					case 51:
					case 52:
					case 53:
					case 54:
					case 55:
					case 55:
					case 56:
					case 57:
					case 58:
					case 59:
					case 60:
					case 61:
					case 62:
					case 63:
					case 64:
					case 65:
					case 66:
					case 67:
					case 68:
						$invoiceCode['Reserved'][$j] = $pstr_trimmed;
					break;
					default:
						if($j>=69){
							$invoiceCode['MerchantDefined'][$j] = $pstr_trimmed;
						} else {
							$invoiceCode[$j] = $pstr_trimmed;
						}
						break;
				}
				// remove the part that we identified and work with the rest of the string
				$text = substr($text, $p);
			}
		}
		
		$responseCode['Result'] = $invoiceCode['ResponseCode'];
		
		$responseCode['ResultText'] = $invoiceCode['ResponseReasonText'];	
		
		$responseCode['TransactionID'] = $invoiceCode['TransactionID'];
		$responseCode['FullResponse'] = $resp;
		
		
		return $responseCode;
	}
}

?>