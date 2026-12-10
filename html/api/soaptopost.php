<?php

// get core include files, this includes all classes and configuration needed to run
require_once("../../config/config.inc.php");

class SoapToPost {

	private function curPageURL() {
		$pageURL = 'http';
		if (isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] == "on") {$pageURL .= "s";}
		$pageURL .= "://".$_SERVER['SERVER_NAME'].$_SERVER['REQUEST_URI'];		
		
		return $pageURL;
	}
	
	public function doCURL($postURL,$postVarList) {
		// INITIALIZE ALL VARS
		$ch='';
		$Rec_Data='';
		$Temp_Output='';
		
		$ch = curl_init($postURL);
		curl_setopt($ch, CURLOPT_HEADER,0);  // DO NOT RETURN HTTP HEADERS
		curl_setopt($ch, CURLOPT_RETURNTRANSFER,1);  // RETURN THE CONTENTS OF THE CALL
		curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
		curl_setopt($ch, CURLOPT_POST,1);
		curl_setopt($ch, CURLOPT_POSTFIELDS,$postVarList);
		$Rec_Data = curl_exec($ch);
		 
		return $Rec_Data;
	}
	
	public function PostAPI($myData,$myAPI) {
		$postVarList = '';
		foreach ($myData as $myKey => $myVal) {
			if ($postVarList != '') {
				$postVarList .= '&';
			}
			$postVarList .= sprintf("%s=%s",
							urlencode($myKey),
							urlencode($myVal));
		}
		
		$postURL = THEFULLURL.'api/'.$myAPI.'/';
		 
		$Rec_Data = $this->doCURL($postURL,$postVarList);
		
		return $Rec_Data;
	}
	
}

ini_set("soap.wsdl_cache_enabled", "0"); // disabling WSDL cache
$soap = new SoapServer(THEFULLURL."api/soaptopost.wsdl");
$soap->setClass('SoapToPost');
$soap->handle();

?>