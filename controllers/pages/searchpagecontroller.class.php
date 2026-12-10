<?php

class SearchPageController extends YunkPageController 
{
	
	/* Page specific code */
	public function makePage() {
		
		// get category list 
		$categoryList = Yunk::getModel('SearchCategoryData');
		$region = Yunk::getModel('RegionData');
		
		$tab1List = array_merge($categoryList->getCategoriesByParent(1,'A'),
								$categoryList->getCategoriesByParent(1,'B'),
								$categoryList->getCategoriesByParent(1,'C'),
								$categoryList->getCategoriesByParent(1,'D'),
								$categoryList->getCategoriesByParent(1,'E'));
		$tab2List = array_merge($categoryList->getCategoriesByParent(2,'A'),
								$categoryList->getCategoriesByParent(2,'B'),
								$categoryList->getCategoriesByParent(2,'C'),
								$categoryList->getCategoriesByParent(2,'D'),
								$categoryList->getCategoriesByParent(2,'E'));
		$tab3List = array_merge($categoryList->getCategoriesByParent(3,'A'),
								$categoryList->getCategoriesByParent(3,'B'),
								$categoryList->getCategoriesByParent(3,'C'),
								$categoryList->getCategoriesByParent(3,'D'),
								$categoryList->getCategoriesByParent(3,'E'));
								
		$regionList = $region->getRegionList();
		
		$tempRegionList = array();
		foreach ($regionList as $myRegion) {
			if (!in_array($myRegion['RegionState'],$tempRegionList) && $myRegion['RegionState'] != 'ALL') {
				$tempRegionList[] = $myRegion['RegionState'];
			}
		}
		
		$this->arguments['tab1CatList'] = $tab1List;
		$this->arguments['tab2CatList'] = $tab2List;
		$this->arguments['tab3CatList'] = $tab3List;
		
		$this->arguments['regionList'] = $tempRegionList;
		
		// set template
		$this->template = 'bodysearch.tpl';
		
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