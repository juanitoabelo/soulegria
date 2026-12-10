<?php

class FeedAdminPageController extends YunkPageController 
{

	public $permission = 'searchadminpage';
	
	/* Page specific code */
	public function makePage() {
	
		$feed = Yunk::getModel('FeedData');
		$company = Yunk::getModel('CompanyData');
		$user = Yunk::getModel('UserData');
		
		$companyList = $company->getCompanyList();
		
		$feedList = $feed->getFeedList('Active');
		
		$userList = $user->searchUserList('',0);
		
		$this->arguments['feedList'] = $feedList;
		$this->arguments['companyList'] = $companyList;
		$this->arguments['userList'] = $userList;
		
		//$this->arguments['articleList'] = $articleList;
		
		$this->arguments['pagename'] = 'Feeds'; // name of current page
		$this->arguments['feedactive'] = '_active'; // active nav item
		
		// set template
		$this->template = '/core/back/bodyfeedsadmin.tpl';
		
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