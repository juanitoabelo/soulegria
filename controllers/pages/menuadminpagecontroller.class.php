<?php

class MenuAdminPageController extends YunkPageController 
{

	public $permission = 'searchadminpage';
	
	/* Page specific code */
	public function makePage() {
	
		$menu = Yunk::getModel('MenuBuilderData');
		
		//$menuList = $menu->getByParent(0);
		$menuList = $menu->getAll();
		
		// assign search results to template variables
		$this->arguments['menuList'] = $menuList;
		
		//$this->arguments['articleList'] = $articleList;
		
		$this->arguments['pagename'] = 'Menu'; // name of current page
		$this->arguments['menuactive'] = '_active'; // active nav item
		
		// set template
		$this->template = '/core/back/bodymenuadmin.tpl';
		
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