<?php

class RegionAdminPageController extends YunkPageController 
{

	public $permission = 'searchadminpage';
	
	/* Page specific code */
	public function makePage() {
		
		// get category list 
		$region = Yunk::getModel('RegionData');
		
		$tstateList = $region->getBaseStateList();
		$stateList = array();
		
		foreach ($tstateList as $state) {
			$stateList[] = $state[0];
		}
		
		$this->arguments['stateList'] = $stateList;
		$this->arguments['pagename'] = 'Region Admin'; // name of current page
		$this->arguments['regionadminactive'] = '_active'; // active nav item
		
		// set template
		$this->template = '/core/back/bodyregionadmin.tpl';
		
	}	
	
	public function makeJS() {
		
		$category = Yunk::getModel('SearchCategoryData');
		
				
		// time based hash to protect against caching
		$tempHash = time();

		// here we set any javascript specific to this page - this javascript interacts with our ajax components
		$headJS = "
					$(window).load(function() { 
						jQuery.fx.off = true;
					});
					
					
					
					
					";
		
		// pack the javascript 
		//$packer = Yunk::getObject('JavaScriptPacker',array($headJS, 62, true, false));
		
		//$packed = $packer->pack();
		
		//$headJS = $packed;
		
		$this->arguments['headJS'] = $headJS;
		
	}

}

?>