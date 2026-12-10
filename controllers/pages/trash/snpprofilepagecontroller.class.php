<?php

class SNPProfilePageController extends YunkPageController 
{
	
	/* Page specific code */
	public function makePage() {
		
		$this->arguments['title_append'] = 'Student and Parent Profile';
		
		$meta_desc = 'Student and Parent Profile';
		
		$this->arguments['meta_desc'] = $meta_desc;
		$this->arguments['meta_key'] = 'student, parent, profile,Therapy Insider';
		
		if (isset($_REQUEST['thanks'])) {
			$this->arguments['thanks'] = 1;
		} else {
			$this->arguments['thanks'] = 0;
		}
		
		// set template
		$this->template = 'bodysnpprofile.tpl';
		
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