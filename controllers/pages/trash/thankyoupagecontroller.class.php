<?php

class ThankYouPageController extends YunkPageController 
{
	
	/* Page specific code */
	public function makePage() {
		
		//var_dump($_REQUEST);
		
		$this->arguments['title_append'] = 'Thank You';
		
		$meta_desc = 'Checkout page';
		
		$this->arguments['meta_desc'] = $meta_desc;
		$this->arguments['meta_key'] = 'checkout';
		
		// temporary till we get phone numbers rotating
		$this->arguments['phone'] = '866-439-0775';
		
		$this->arguments['THEFULLURL'] = 'https://www.therapyinsider.com/';
		
		$this->arguments['aboutActive'] = 'btn-link';
		$this->arguments['howitworksActive'] = 'btn-link';
		$this->arguments['whyitworksActive'] = 'btn-link';
		$this->arguments['learnmoreActive'] = 'btn-link';
		
		// set template
		$this->template = 'bodythankyou.tpl';
		
		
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