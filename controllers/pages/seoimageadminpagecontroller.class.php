<?php

class SEOImageAdminPageController extends YunkPageController 
{

	public $permission = 'searchadminpage';
	
	/* Page specific code */
	public function makePage() {
		
		$region = Yunk::getModel('RegionData');
		$category = Yunk::getModel('SearchCategoryData');
		
		$regionList = $region->getRegionList();
		
		// first build parent list
		$parentList = array();
		
		// to start out we are only going to be allowing 1, 2 and 3 as parents of categories .. this will change someday
		$catList = $category->getCategoriesByParent(1,'');
		$x = 0;
		foreach ($catList as $myCat) {
			$parentList[$x] = $myCat;
			$x++;
		}
		$catList = $category->getCategoriesByParent(2,'');
		foreach ($catList as $myCat) {
			$parentList[$x] = $myCat;
			$x++;
		}
		$catList = $category->getCategoriesByParent(3,'');
		foreach ($catList as $myCat) {
			$parentList[$x] = $myCat;
			$x++;
		}
		
		$this->arguments['regionList'] = $regionList;
		$this->arguments['categoryList'] = $parentList;
		
		
		$this->arguments['pagename'] = 'SEO Image Admin'; // name of current page
		$this->arguments['seoimageadminactive'] = '_active'; // active nav item
		
		// set template
		$this->template = '/core/back/bodyseoimageadmin.tpl';
		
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