<?php	 	

class EmployeeReportAjaxController extends YunkAjaxController 
{

	protected $publisher;
	protected $campaign;
	protected $product;
	protected $lead;
	protected $user;
	protected $leadnote;
	protected $todo;
	
	protected $leadDetails;

	public function __construct() {
	
		// get model
		$this->publisher = Yunk::getModel('PublisherData');
		$this->campaign = Yunk::getModel('CampaignData');
		$this->product = Yunk::getModel('ProductData');
		$this->lead = Yunk::getModel('LeadData');
		$this->user = Yunk::getModel('UserData');
		$this->leadnote = Yunk::getModel('LeadNoteData');
		$this->todo = Yunk::getModel('ToDoData');
		
		// create objects
		$this->leadDetails = array();
		
	}
	
	public function report() {
		
		// get user id and dates
		$userID = $_POST['LimitVal'];
		$startDate = Yunk::getPostVar('StartDate');
		$endDate = Yunk::getPostVar('EndDate');
		
		$userDetails = $this->user->getInfoAll($userID);
		
		// get todo stats
		$toDoData = $this->todo->getToDoStatsByDate($userID,$startDate,$endDate);
		
		// get lead counts by status and campaign (by created date)
		$leadData['New'] = $this->lead->checkLeadCountByStatusAndDateAndUser('ALL',$startDate,$endDate,$userID);
		
		$leadData['Assigned'] = $this->lead->checkLeadCountByStatusAndDateAndUser('Assigned',$startDate,$endDate,$userID);
			
		$leadData['Prospect'] = $this->lead->checkLeadCountByStatusAndDateAndUser('Prospect',$startDate,$endDate,$userID);
			
		$leadData['Applicant'] = $this->lead->checkLeadCountByStatusAndDateAndUser('Applicant',$startDate,$endDate,$userID);
			
		$leadData['Referred'] = $this->lead->checkLeadCountByStatusAndDateAndUser('Referred',$startDate,$endDate,$userID);
			
		$leadData['Enrolled'] = $this->lead->checkLeadCountByStatusAndDateAndUser('Enrolled',$startDate,$endDate,$userID);
			
		$leadData['Filed'] = $this->lead->checkLeadCountByStatusAndDateAndUser('Filed',$startDate,$endDate,$userID);
			
		$leadData['Buyer'] = $this->lead->checkLeadCountByStatusAndDateAndUser('Buyer',$startDate,$endDate,$userID);
			
		$leadData['Deactivated'] = $this->lead->checkLeadCountByStatusAndDateAndUser('Deactivated',$startDate,$endDate,$userID);
		
		
		// get lead counts by status and campaign (by status date)
		
		// get lead counts by status and source (by created date)
		
		// get lead counts by status and source (by status date)
		
		// number of notes during that date range
		$leadNoteData = $this->leadnote->getUserLeadNoteStatsByDate($userID,$startDate,$endDate);

		// get list of products
		$productList = $this->product->getProductList();


				
		// assign template variables
		$this->arguments['employeeName'] = $userDetails['FirstName'].' '.$userDetails['LastName'];
		$this->arguments['toDoData'] = $toDoData;
		$this->arguments['leadNoteData'] = $leadNoteData;
		$this->arguments['leadData'] = $leadData;
		$this->arguments['startDate'] = Yunk::getPostVar('StartDate');
		$this->arguments['endDate'] = Yunk::getPostVar('EndDate');

		// set template
		$this->template = "/core/back/viewemployeereport.tpl";
		
		// display the template
		Yunk::displayView($this->template,$this->arguments);

	}
	
	
	
}

?>