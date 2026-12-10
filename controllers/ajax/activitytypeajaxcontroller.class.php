<?php

class ActivityTypeAjaxController extends YunkAjaxController 
{

	protected $activityType;

	public function __construct() {
	
		// get model
		$this->activityType = Yunk::getModel('ActivityTypeData');
		
	}

	public function add() {
	
		// add activity type
		$activityTypeID = $this->activityType->addActivityType(Yunk::getPostVar('ActivityName'));
		
		// return the activity type id
		echo $activityTypeID;
		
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
		echo $this->activityType->setInfoArray($updateArray,Yunk::getPostVar('ActivityTypeID'));
		
	}
	
	public function search() {
		// do the search
		$activityTypeList = $this->activityType->getActivityTypeList();

		// assign search results to template variables
		$this->arguments['activityTypeList'] = $activityTypeList;

		// set template
		$this->template = "viewactivitytypelist.tpl";
		
		// display the template
		Yunk::displayView($this->template,$this->arguments);
	}
	
}

?>