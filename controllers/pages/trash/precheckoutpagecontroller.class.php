<?php

class PreCheckoutPageController extends YunkPageController 
{
	
	/* Page specific code */
	public function makePage() {
		
		$this->arguments['title_append'] = 'Therapy Insider Checkout';
		
		$meta_desc = 'Pre Checkout page';
		
		$this->arguments['meta_desc'] = $meta_desc;
		$this->arguments['meta_key'] = 'precheckout';
		
		// temporary till we get phone numbers rotating
		$this->arguments['phone'] = '866-439-0775';

		
		$this->arguments['SLID'] = Yunk::getRequestVar('SLID');
		
		if (Yunk::getRequestVar('ListingTitle') != NOTSET) {
			$this->arguments['ListingTitle'] = Yunk::getRequestVar('ListingTitle');
		} else {
			$this->arguments['ListingTitle'] = 'NOTSET';
		}
		
		
		
		
		$this->arguments['THEFULLURL'] = 'https://www.therapyinsider.com/';
		
		// set template
		$this->template = 'bodypresignupstep.tpl';
		
	}	
	
	public function makeJS() {
		
		// time based hash to protect against caching
		$tempHash = time();

		// here we set any javascript specific to this page - this javascript interacts with our ajax components
		$headJS = "
					$(window).load(function() { 
						jQuery.fx.off = true;
					});
					
					";
		
		// pack the javascript 
		$packer = Yunk::getObject('JavaScriptPacker',array($headJS, 62, true, false));
		
		$packed = $packer->pack();
		
		$headJS = $packed;
		
		$this->arguments['headJS'] = $headJS;
		
	}

}

?>