<?php

class AutoAssignLeadToDoAPIController extends YunkAPIController
{

	public function doAPI() {
	
		$leadID = Yunk::getPostVar('LeadID');
		$companyID = Yunk::getPostVar('CompanyID');
		
		$assignToUser = 0;
		
		switch ($companyID) {
			case 1:
				$assignToUser = 56;
			break;
		}
		
		if ($assignToUser != 0) {
			
			$lead = Yunk::getModel('LeadData');
			$toDo = Yunk::getModel('ToDoData');
			
			$csUserID = $lead->getInfo('CSUserID',$leadID);
			
			if ($csUserID == 0) {
				$firstName = $lead->getInfo('FirstName',$leadID);
				$lastName = $lead->getInfo('LastName',$leadID);
				echo $toDo->addLeadToDo($assignToUser,'+1 day','Assign Rep to '.$firstName.' '.$lastName,$leadID);
			}
			
		}
		
	}
	
}

?>