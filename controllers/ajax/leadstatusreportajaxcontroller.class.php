<?php	 	

class LeadStatusReportAjaxController extends YunkAjaxController 
{

	protected $publisher;
	protected $campaign;
	protected $product;
	protected $lead;
	protected $user;
	protected $leadnote;
	
	protected $leadDetails;

	public function __construct() {
	
		// get model
		$this->publisher = Yunk::getModel('PublisherData');
		$this->campaign = Yunk::getModel('CampaignData');
		$this->product = Yunk::getModel('ProductData');
		$this->lead = Yunk::getModel('LeadData');
		$this->user = Yunk::getModel('UserData');
		$this->leadnote = Yunk::getModel('LeadNoteData');
		
		// create objects
		$this->leadDetails = array();
		

		
	}
	
	public function report() {
	
		// get list of products
		$productList = $this->product->getProductList();
		
		$userList = $this->user->searchUserByCompany(1);
		
		foreach ($userList as $myUser) {
			$goodUser = false;
		
			// loop through products to build report
			$this->leadDetails[$myUser['FirstName'].' '.$myUser['LastName']]['Start'] = $this->lead->checkLeadCountByStatusAndDateAndUser('ALL',Yunk::getPostVar('StartDate'),Yunk::getPostVar('EndDate'),$myUser['UserID']);
			
			$this->leadDetails[$myUser['FirstName'].' '.$myUser['LastName']]['Prospect'] = $this->lead->checkLeadCountByStatusAndDateAndUser('Prospect',Yunk::getPostVar('StartDate'),Yunk::getPostVar('EndDate'),$myUser['UserID']);
			
			$this->leadDetails[$myUser['FirstName'].' '.$myUser['LastName']]['Applicant'] = $this->lead->checkLeadCountByStatusAndDateAndUser('Applicant',Yunk::getPostVar('StartDate'),Yunk::getPostVar('EndDate'),$myUser['UserID']);
			
			$this->leadDetails[$myUser['FirstName'].' '.$myUser['LastName']]['Referred'] = $this->lead->checkLeadCountByStatusAndDateAndUser('Referred',Yunk::getPostVar('StartDate'),Yunk::getPostVar('EndDate'),$myUser['UserID']);
			
			$this->leadDetails[$myUser['FirstName'].' '.$myUser['LastName']]['Enrolled'] = $this->lead->checkLeadCountByStatusAndDateAndUser('Enrolled',Yunk::getPostVar('StartDate'),Yunk::getPostVar('EndDate'),$myUser['UserID']);
			
			$this->leadDetails[$myUser['FirstName'].' '.$myUser['LastName']]['Filed'] = $this->lead->checkLeadCountByStatusAndDateAndUser('Filed',Yunk::getPostVar('StartDate'),Yunk::getPostVar('EndDate'),$myUser['UserID']);
			
			$this->leadDetails[$myUser['FirstName'].' '.$myUser['LastName']]['Buyer'] = $this->lead->checkLeadCountByStatusAndDateAndUser('Buyer',Yunk::getPostVar('StartDate'),Yunk::getPostVar('EndDate'),$myUser['UserID']);
			
			$this->leadDetails[$myUser['FirstName'].' '.$myUser['LastName']]['Deactivated'] = $this->lead->checkLeadCountByStatusAndDateAndUser('Deactivated',Yunk::getPostVar('StartDate'),Yunk::getPostVar('EndDate'),$myUser['UserID']);
			


			
			
			if ($this->leadDetails[$myUser['FirstName'].' '.$myUser['LastName']]['Deactivated'] || $this->leadDetails[$myUser['FirstName'].' '.$myUser['LastName']]['Enrolled'] || $this->leadDetails[$myUser['FirstName'].' '.$myUser['LastName']]['Applicant'] || $this->leadDetails[$myUser['FirstName'].' '.$myUser['LastName']]['Prospect'] || $this->leadDetails[$myUser['FirstName'].' '.$myUser['LastName']]['Start']) {
				$goodUser = true;
			}
		
			$this->leadDetails[$myUser['FirstName'].' '.$myUser['LastName']]['UserID'] = $myUser['UserID'];
			
			if (!$goodUser) {
				unset($this->leadDetails[$myUser['FirstName'].' '.$myUser['LastName']]);
			}
		}
		
				
		$this->leadDetails['Unassigned']['Start'] = $this->lead->checkLeadCountByStatusAndDateNoUser('ALL',Yunk::getPostVar('StartDate'),Yunk::getPostVar('EndDate'));
		
		$this->leadDetails['Unassigned']['Prospect'] = $this->lead->checkLeadCountByStatusAndDateNoUser('Prospect',Yunk::getPostVar('StartDate'),Yunk::getPostVar('EndDate'));
		
		$this->leadDetails['Unassigned']['Applicant'] = $this->lead->checkLeadCountByStatusAndDateNoUser('Applicant',Yunk::getPostVar('StartDate'),Yunk::getPostVar('EndDate'));
		
		$this->leadDetails['Unassigned']['Referred'] = $this->lead->checkLeadCountByStatusAndDateNoUser('Referred',Yunk::getPostVar('StartDate'),Yunk::getPostVar('EndDate'));
		
		$this->leadDetails['Unassigned']['Enrolled'] = $this->lead->checkLeadCountByStatusAndDateNoUser('Enrolled',Yunk::getPostVar('StartDate'),Yunk::getPostVar('EndDate'));
		
		$this->leadDetails['Unassigned']['Buyer'] = $this->lead->checkLeadCountByStatusAndDateNoUser('Buyer',Yunk::getPostVar('StartDate'),Yunk::getPostVar('EndDate'));
		
		$this->leadDetails['Unassigned']['Filed'] = $this->lead->checkLeadCountByStatusAndDateNoUser('Filed',Yunk::getPostVar('StartDate'),Yunk::getPostVar('EndDate'));
		
		$this->leadDetails['Unassigned']['Deactivated'] = $this->lead->checkLeadCountByStatusAndDateNoUser('Deactivated',Yunk::getPostVar('StartDate'),Yunk::getPostVar('EndDate'));
			

				
		// assign template variables
		$this->arguments['leadDetails'] = $this->leadDetails;
		$this->arguments['startDate'] = Yunk::getPostVar('StartDate');
		$this->arguments['endDate'] = Yunk::getPostVar('EndDate');

		// set template
		$this->template = "/core/back/viewleadstatusreport.tpl";
		
		// display the template
		Yunk::displayView($this->template,$this->arguments);

	}
	
	
	
}

?>