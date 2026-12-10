<?php

class PrivacyPageController extends YunkPageController 
{
	
	/* Page specific code */
	public function makePage() {
			
		$this->arguments['title_append'] = 'Therapy Insider Privacy Policy';
		
		$this->arguments['meta_key'] = 'privacy policy';
		$this->arguments['meta_desc'] = 'Therapy Insider Privacy Policy';
		
		$this->template = 'bodyprivacy.tpl';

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