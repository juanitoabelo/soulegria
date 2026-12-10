<?php

class MenuBuilderAjaxController extends YunkAjaxController 
{

	protected $menu;
	protected $user;
	protected $feed;

	public function __construct() {
	
		// get model
		$this->menu = Yunk::getModel('MenuBuilderData');
		$this->user = Yunk::getModel('UserData');
		$this->feed = Yunk::getModel('FeedData');
		
	}

	public function add() {

		$menuID = $this->menu->add(Yunk::getPostVar('ParentID'),Yunk::getPostVar('DisplayText'),Yunk::getPostVar('Link'));
		
		$_REQUEST['MenuBuilderID'] = $menuID;
		
		$this->view();
	
	}
	
	public function edit() {
		
		$thePost = Yunk::getPost();
	
		// build update array based on post variables passed
		$updateArray = array();
		
		if ($thePost != NOTSET) {
			foreach ($thePost as $myKey => $myValue) {
				if (substr($myKey,0,4) == 'Edit') {
					$updateArray[substr($myKey,4)] = $myValue;	
				}
			}
		}

		// send array to object
		$this->menu->setInfoArray($updateArray,Yunk::getPostVar('MenuBuilderID'));
		
		$_REQUEST['MenuBuilderID'] = Yunk::getPostVar('MenuBuilderID');
		
		$this->view();
		
	}
		
	public function search() {
	
		//$menuList = $this->menu->getByParent(Yunk::getPostVar('ParentID'));
		$menuList = $this->menu->getAll();
		
		// assign search results to template variables
		$this->arguments['menuList'] = $menuList;
		
		// set the template
		$this->template = "/core/back/viewmenulist.tpl";
		
		// display the template
		Yunk::displayView($this->template,$this->arguments);
		
	}
	
	public function viewadd() {
		
		$menuList = $this->menu->getAll();
		
		// assign search results to template variables
		$this->arguments['menuList'] = $menuList;
		
		// set the template
		$this->template = "/core/back/viewmenuadd.tpl";
		
		// display the template
		Yunk::displayView($this->template,$this->arguments);
		
	}

	public function view() {
		
		$menuDetails = $this->menu->getInfoAll(Yunk::getRequestVar('MenuBuilderID'));
		
		$menuChildren = $this->menu->getByParent(Yunk::getRequestVar('MenuBuilderID'));
		
		$menuList = $this->menu->getAll();
		
		$menuID = Yunk::getRequestVar('MenuBuilderID');
		
		$feedList = $this->feed->getFeedList('Active');
		
		// assign search results to template variables
		$this->arguments['menuBuilderID'] = $menuID;
		$this->arguments['menuDetails'] = $menuDetails;
		$this->arguments['menuChildren'] = $menuChildren;
		$this->arguments['menuList'] = $menuList;
		$this->arguments['feedList'] = $feedList;
		
		// set the template
		$this->template = "/core/back/viewmenudetails.tpl";
		
		// display the template
		Yunk::displayView($this->template,$this->arguments);
		 
	}
	
	public function delete() {
		
		if (Yunk::getRequestVar('DelPass') == 'DELETEMENUBUILDER') {
			$this->menu->deleteMenu(Yunk::getRequestVar('MenuBuilderID'));
		
			$this->search();
		} else {
			echo 'Invalid Pass';
		}
		
	}
	
}

?>