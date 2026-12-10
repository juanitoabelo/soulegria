<?php

class ContentReportAjaxController extends YunkAjaxController 
{

	protected $content;

	public function __construct() {
	
		// get model
		$this->content = Yunk::getModel('ContentData');
		
	}
	
	public function report() {
	
		$contentList = $this->content->searchContentBySchool(Yunk::getPostVar('LimitVal'),Yunk::getPostVar('StartDate'),Yunk::getPostVar('EndDate'));
	
		// assign template variables
		$this->arguments = array(
			'contentList' => $contentList
		);

		// set template
		$this->template = "/core/back/viewcontentreport.tpl";
		
		// display the template
		Yunk::displayView($this->template,$this->arguments);

	}
	
}

?>