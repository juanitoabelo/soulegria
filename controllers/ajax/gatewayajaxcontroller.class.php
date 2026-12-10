<?php

class GatewayAjaxController extends YunkAjaxController 
{

	protected $gateway;

	public function __construct() {
	
		// get model
		$this->gateway = Yunk::getModel('GatewayData');
		
	}

	public function add() {
	
		// add the gateway
		$gatewayID = $this->gateway->addGateway(Yunk::getPostVar('GatewayName'),Yunk::getPostVar('PluginName'));
		
		// return gateway id
		echo $gatewayID;
	
	}
	
	public function edit() {
		
		$thePost = Yunk::getPost();
	
		// build update array based on post variables passed
		$updateArray = array();
		
		if ($thePost != NOTSET) {
			foreach ($thePost as $myKey => $myValue) {
				if (substr($myKey,0,4) == 'Edit') {
					$updateArray[substr($myKey,4)] = $myValue;	
				}
			}
		}
	
		// send array to object
		echo $this->gateway->setInfoArray($updateArray,Yunk::getPostVar('GatewayID'));
		
	}
		
	public function search() {
	
		// do the search
		$gatewayList = $this->gateway->getGatewayList();
		
		// assign search results to template variable
		$this->arguments['gatewayList'] = $gatewayList;
		
		// set the template
		$this->template = "viewgatewaylist.tpl";
		
		// display the template
		Yunk::displayView($this->template,$this->arguments);
		
	}
	
}

?>