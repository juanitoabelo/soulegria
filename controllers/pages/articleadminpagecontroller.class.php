<?php

class ArticleAdminPageController extends YunkPageController 
{

	public $permission = 'articleadminpage';
	
	/* Page specific code */
	public function makePage() {
		
		$searchArticle = Yunk::getModel('SearchArticleData');
		
		$articleList = $searchArticle->getPendingArticles();
		
		$this->arguments['articleList'] = $articleList;
		
		$this->arguments['pagename'] = 'Article Admin'; // name of current page
		$this->arguments['articleadminactive'] = '_active'; // active nav item
		
		// set template
		$this->template = 'bodyarticleadmin.tpl';
		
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