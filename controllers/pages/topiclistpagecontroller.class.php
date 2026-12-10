<?php

class TopicListPageController extends YunkPageController 
{
	
	/* Page specific code */
	public function makePage() {

		$searchListing = Yunk::getModel('SearchListingData');
		$searchCategory = Yunk::getModel('SearchCategoryData');
		$searchCategoryParent = Yunk::getModel('SearchCategoryParentData');
		$searchListingRegion = Yunk::getModel('SearchListingRegionData');
		$searchTopic = Yunk::getModel('SearchTopicData');
		$region = Yunk::getModel('RegionData');
		
		// check to see if we have custom content
		$topicList = $searchTopic->searchTopic('');
		
		$this->arguments['topicList'] = $topicList;
	
		$this->arguments['title_append'] = 'Topic List';
	
		$resultList = $searchListing->doSearch($searchTerm);
		
		$this->arguments['resultList'] = $resultList;
		
		// set template
		$this->template = '/core/front/bodytopiclist.tpl';
		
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