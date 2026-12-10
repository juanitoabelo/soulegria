<?php

class PageAdminPageController extends YunkPageController 
{

	public $permission = 'searchadminpage';
	
	/* Page specific code */
	public function makePage() {
	
		$page = Yunk::getModel('PageData');
		$company = Yunk::getModel('CompanyData');
		$user = Yunk::getModel('UserData');
		
		$companyList = $company->getCompanyList();
		
		$pageList = $page->getPagesByStatus('Active');
		
		$userList = $user->searchUserList('',0);
		
		$this->arguments['pageList'] = $pageList;
		$this->arguments['companyList'] = $companyList;
		$this->arguments['userList'] = $userList;
		
		//$this->arguments['articleList'] = $articleList;
		
		$this->arguments['pagename'] = 'Pages'; // name of current page
		$this->arguments['pageactive'] = '_active'; // active nav item
		
		// set template
		$this->template = '/core/back/bodypagesadmin.tpl';
		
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