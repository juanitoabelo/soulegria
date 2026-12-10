<?php

class FAQPageController extends YunkPageController 
{
	
	// Page specific code
	public function makePage() {
		
		$params = explode('/',Yunk::getGetVar('var'));
    if (isset($params[1]) && strlen($params[1]) > 0) {
      header("HTTP/1.1 301 Moved Permanently"); 
      header('Location: '.THEFULLURL.'FAQ/');
      die();
		}
		
		$this->arguments['title_append'] = PAGE_FAQ_TITLE;
		$this->arguments['meta_desc'] = PAGE_FAQ_DESCRIP;
		$this->arguments['meta_key'] = PAGE_FAQ_KEYWORDS;
    $this->arguments['companyName'] = RFC_CO_NAME;
    
		// set template
		$this->template = 'bodyfaq.tpl';
		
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