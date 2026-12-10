<?php

class BacklinkReportAjaxController extends YunkAjaxController 
{

	protected $leadNote;

	public function __construct() {
	
		// get model
		$this->leadNote = Yunk::getModel('LeadNoteData');
		
	}
	
	public function report() {
		
		$backlinks = $this->leadNote->getBacklinksByDateRange(Yunk::getPostVar('StartDate'),Yunk::getPostVar('EndDate'));
		
		// assign template variables
		$this->arguments['backLinks'] = $backlinks;

		// set template
		$this->template = "/core/back/viewbacklinkreport.tpl";
		
		// display the template
		Yunk::displayView($this->template,$this->arguments);

	}
	
}

?>