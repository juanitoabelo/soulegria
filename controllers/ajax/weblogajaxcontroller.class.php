<?php

class WebLogAjaxController extends YunkAjaxController 
{

	protected $webLog;

	public function __construct() {
	
		// get model
		$this->webLog = Yunk::getModel('WebLogData');
		
	}

	public function add() {
	
		// add the web log
		$webLogID = $this->webLog->addWebLog(Yunk::getPostVar('UserID'),Yunk::getPostVar('LogText'),Yunk::getPostVar('IPAddress'));
		
		// return web log id
		echo $webLogID;
	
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
		echo $this->webLog->setInfoArray($updateArray,Yunk::getPostVar('WebLogID'));
		
	}
		
	public function search() {
	
		// do the search
		$webLogList = $this->webLog->getWebLogListByUser(Yunk::getPostVar('UserID'));
		
		// assign search results to template variable
		$this->arguments['webLogList'] = $webLogList;
			
		// set the template
		$this->template = "/core/back/viewwebloglist.tpl";
		
		// display the template
		Yunk::displayView($this->template,$this->arguments);
		
	}
	
}

?>