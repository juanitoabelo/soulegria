<?php

class MerchantPageController extends YunkPageController 
{
	
	public $permission = 'merchantpage';
	
	/* Page specific code */
	public function makePage() {
	
		$gateway = Yunk::getModel('GatewayData');
		$gatewayList = $gateway->getGatewayList();
		
		// now we assign smarty variables
		$this->arguments['pagename'] = 'Merchants'; // name of current page
		$this->arguments['merchantactive'] = '_active'; // active nav item
		$this->arguments['gatewayList'] = $gatewayList;
		
		// set the template
		$this->template = '/core/back/bodymerchant.tpl';
		
	}

}

?>