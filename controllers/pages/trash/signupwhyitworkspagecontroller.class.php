<?php

class SignupWhyItWorksPageController extends YunkPageController 
{
	
	/* Page specific code */
	public function makePage() {
	
		$this->arguments['title_append'] = 'Therapy Insider Signup - Why It Works';
		
		$meta_desc = 'Signup - Why It Works';
		
		
		
		$this->arguments['aboutActive'] = 'btn-link';
		$this->arguments['howitworksActive'] = 'btn-link';
		$this->arguments['whyitworksActive'] = 'active';
		$this->arguments['learnmoreActive'] = 'btn-link';
		
		$this->arguments['meta_desc'] = $meta_desc;
		$this->arguments['meta_key'] = 'signup, why it works';
		$this->arguments['THEFULLURL'] = 'https://www.therapyinsider.com/';
		
		// set template
		$this->template = 'bodysignupwhyitworks.tpl';
		
		
	}	
	
	public function makeJS() {
		
		// time based hash to protect against caching
		$tempHash = time();

		// here we set any javascript specific to this page - this javascript interacts with our ajax components
		$headJS = "
					
					
					";
		
		// pack the javascript 
		$packer = Yunk::getObject('JavaScriptPacker',array($headJS, 62, true, false));
		
		$packed = $packer->pack();
		
		$headJS = $packed;
		
		$this->arguments['headJS'] = $headJS;
		
	}

}

?>