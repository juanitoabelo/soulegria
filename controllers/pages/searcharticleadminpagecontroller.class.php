<?php

class SearchArticleAdminPageController extends YunkPageController 
{

	public $permission = 'searchadminpage';
	
	/* Page specific code */
	public function makePage() {
	
		$searchListing = Yunk::getModel('SearchListingData');
		$searchCategory = Yunk::getModel('SearchCategoryData');
		$company = Yunk::getModel('CompanyData');
		$searchListingParent = Yunk::getModel('SearchListingParentData');
		$region = Yunk::getModel('RegionData');
		$searchListingRegion = Yunk::getModel('SearchListingRegionData');
		$topic = Yunk::getModel('SearchTopicData');
		$user = Yunk::getModel('UserData');
		
		$searchArticle = Yunk::getModel('SearchArticleData');
		
		/*if (Yunk::getRequestVar('SearchText') !== NOTSET) {
			$articleList = $searchArticle->searchAdminArticles(Yunk::getRequestVar('SearchText'));
		} else {
			$articleList = $searchArticle->getArticlesByUser(Yunk::getSessionUserVar('UserID'));
		}*/
		
		$companyList = $company->getCompanyList();
		$userList = $user->searchAllActive();
		
		
		$this->arguments['userList'] = $userList;
		$this->arguments['companyList'] = $companyList;
		
		//$this->arguments['articleList'] = $articleList;
		
		$this->arguments['pagename'] = 'Articles'; // name of current page
		$this->arguments['searcharticleactive'] = '_active'; // active nav item
		
		// set template
		$this->template = '/core/back/bodysearcharticlesadmin.tpl';
		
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
		//$packer = Yunk::getObject('JavaScriptPacker',array($headJS, 62, true, false));
		
		//$packed = $packer->pack();
		
		//$headJS = $packed;
		
		$this->arguments['headJS'] = $headJS;
		
	}

}

?>