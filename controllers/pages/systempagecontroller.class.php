<?php	 	

class SystemPageController extends YunkPageController 
{
	
	public $permission = 'searchadminpage';
	
	/* Page specific code */
	public function makePage() {
		
	
		
		// now we assign smarty variables
		$this->arguments['pagename'] = 'System'; 
		$this->arguments['systemactive'] = '_active'; // active nav item
	
		// set template
		$this->template = '/core/back/bodysystem.tpl';
		
	}
	
	public function makeJS() {
	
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