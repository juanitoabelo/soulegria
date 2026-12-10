<?php

class SearchFramePageController extends YunkPageController 
{
	
	/* Page specific code */
	public function makePage() {
		
		// get category list 
		$categoryList = Yunk::getModel('SearchCategoryData');
		$region = Yunk::getModel('RegionData');
		
		$tab1List = $categoryList->getCategoriesByParent(1,'');
		
		// Obtain a list of columns
		foreach ($tab1List as $key => $row) {
		    $categoryName[$key]  = $row['CategoryName'];
		    $domainKey[$key] = $row['DomainKey'];
		}
		
		// Sort the data with volume descending, edition ascending
		// Add $data as the last parameter, to sort by the common key
		array_multisort($categoryName, SORT_ASC, $domainKey, SORT_ASC, $tab1List);
								
		$regionList = $region->getRegionList();
		
		$tempRegionList = array();
		foreach ($regionList as $myRegion) {
			if (!in_array($myRegion['RegionState'],$tempRegionList) && $myRegion['RegionState'] != 'ALL') {
				$tempRegionList[] = $myRegion['RegionState'];
			}
		}
		
		$this->arguments['tab1CatList'] = $tab1List;
		
		$this->arguments['regionList'] = $tempRegionList;
		
		// set template
		$this->template = 'bodysearchframe.tpl';
		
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