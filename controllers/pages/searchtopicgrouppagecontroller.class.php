<?php

class SearchTopicGroupPageController extends YunkPageController
{

	/* Page specific code */
	public function makePage() {

		$searchListing = Yunk::getModel('SearchListingData');
		$searchCategory = Yunk::getModel('SearchCategoryData');
		$searchCategoryParent = Yunk::getModel('SearchCategoryParentData');
		$searchListingRegion = Yunk::getModel('SearchListingRegionData');
		$searchTopic = Yunk::getModel('SearchTopicData');
		$region = Yunk::getModel('RegionData');
		$group = Yunk::getModel('SearchTopicGroupData');
		$topicListing = Yunk::getModel('TopicListingData');
		$user = Yunk::getModel('UserData');

		$params = explode('/',Yunk::getGetVar('var'));

		$baseURL = THEFULLURL.'SearchTopicGroup/'.$params[1].'/';

		$groupDetails = $group->getByDomainKey($params[1]);
		if ($groupDetails) {
			$topicGroup = $groupDetails['TopicGroupID'];
			$topicName = $groupDetails['GroupName'];
		}
		
		

		// check to make sure we are case sensitive
		if ($groupDetails['DomainKey'] !== $params[1]) {
			header("HTTP/1.1 301 Moved Permanently");

			header('Location: '.THEFULLURL.'SearchTopicGroup/'.$groupDetails['DomainKey'].'/');

			die();
		}
		
		$userDetails = $user->getInfoAll($groupDetails['UserID']);

		$dupList = array();

		// get latest 3
		$latest3 = $searchTopic->searchTopicByGroupLatest($topicGroup);

		foreach ($latest3 as $tmpDup) {
			$dupList[] = $tmpDup['SearchTopicID'];
		}

		// get 3 random
		$random3 = $searchTopic->searchTopicByGroupRandom3($topicGroup);

		foreach ($random3 as $tmpDup) {
			$dupList[] = $tmpDup['SearchTopicID'];
		}

		$tmpResultList = $searchTopic->searchTopicByGroup($topicGroup);
		$resultList1 = $searchTopic->searchTopicByGroupAndSection($topicGroup,1);

		foreach ($resultList1 as $tmpDup) {
			$dupList[] = $tmpDup['SearchTopicID'];
		}

		$resultList2 = $searchTopic->searchTopicByGroupAndSection($topicGroup,2);

		foreach ($resultList2 as $tmpDup) {
			$dupList[] = $tmpDup['SearchTopicID'];
		}

		$resultList3 = $searchTopic->searchTopicByGroupAndSection($topicGroup,3);

		foreach ($resultList3 as $tmpDup) {
			$dupList[] = $tmpDup['SearchTopicID'];
		}

		$resultList4 = $searchTopic->searchTopicByGroupAndSection($topicGroup,4);

		foreach ($resultList4 as $tmpDup) {
			$dupList[] = $tmpDup['SearchTopicID'];
		}

		$resultList5 = $searchTopic->searchTopicByGroupAndSection($topicGroup,5);

		foreach ($resultList5 as $tmpDup) {
			$dupList[] = $tmpDup['SearchTopicID'];
		}

		$resultList = array();

		// rebuild resultList, remove duplicate items
		foreach ($tmpResultList as $tmpResult) {

			// is this item in list?
			if (in_array($tmpResult['SearchTopicID'], $dupList)) {
				continue;
			}

			$resultList[] = $tmpResult;
		}

		// get 5 premium professionals (random for now)
		$proList = $topicListing->getListByTopicGroupAndRegionRandom($topicGroup,0,5);

		if (isset($groupDetails['GroupDesc'])) {
			$meta_desc = strip_tags($groupDetails['GroupDesc']);
			$meta_desc = substr($meta_desc,0,165);
		} else {
			$meta_desc = $topicName;
		}
		$meta_desc = str_ireplace('"', '', $meta_desc);
		$meta_desc = trim($meta_desc);
		$meta_desc = str_replace(array("\r", "\n"), ' ', $meta_desc);
		//preg_replace( "/\r|\n/", "", $meta_desc );
		$this->arguments['groupDetails'] = $groupDetails;
		
		// get cat details
		$catDetails = $searchCategory->getInfoAll($groupDetails['SearchCategoryID']);
		
		$this->arguments['catDetails'] = $catDetails;
		
		$userDetails['AuthorBio'] = strip_tags($userDetails['AuthorBio']);
		//$meta_desc = substr($meta_desc,0,160);

		$this->arguments['authorDetails'] = $userDetails;

    // TopicGroup Page Title & Meta Data
		$this->arguments['topic_name'] = $topicName;
		$this->arguments['title_append'] = $topicName.' | '.RFC_CO_NAME;
		$this->arguments['meta_desc'] = $meta_desc;
		$this->arguments['meta_key'] = $topicName.', '.PAGE_TOPICGROUP_KEYWORDS;

		//var_dump($resultList1);

		$this->arguments['resultList'] = $resultList;

		// results section 1 through 5
		$this->arguments['resultList1'] = $resultList1;
		$this->arguments['resultList2'] = $resultList2;
		$this->arguments['resultList3'] = $resultList3;
		$this->arguments['resultList4'] = $resultList4;
		$this->arguments['resultList5'] = $resultList5;

		// latest and random
		$this->arguments['latest3'] = $latest3;
		$this->arguments['random3'] = $random3;

		//var_dump($proList);

		// professionals
		$this->arguments['proList'] = $proList;
		$this->arguments['proListCount'] = count($proList);

		$noSlashURL = substr(THEFULLURL, 0, strlen(THEFULLURL)-1);
		//list($imgwidth, $imgheight, $imgtype, $imgattr) = getimagesize($noSlashURL.$groupDetails['FeedImage']);
		$imgwidth = '850';
		$imgheight = '475';

    $company = Yunk::getModel('CompanyData');
		$companyDetails = $company->getInfoAll(1);
		$twitterHandle = str_ireplace('https://twitter.com/', '@', $companyDetails['TwitterURL']);

		// Schema Structured Data Markup script ** HAS BEEN MOVED TO TEMPLATE **
    $this->arguments['ScriptSchemaTopicGroup'] = '';

		// OG/Facebook Structured Data Markup ** HAS BEEN MOVED TO TEMPLATE **
    $this->arguments['ScriptOGTopicGroup'] = '';

		// Twitter Card Structured Data Markup ** HAS BEEN MOVED TO TEMPLATE **
    $this->arguments['ScriptTWCardTopicGroup'] = '';

    $this->arguments['TopicPage'] = TOPIC_PAGE;

		// set template
		$this->template = 'core/front/bodytopicgroup.tpl';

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