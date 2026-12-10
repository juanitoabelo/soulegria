<?php	 	

class LeadExportReportAjaxController extends YunkAjaxController 
{

	protected $publisher;
	protected $campaign;
	protected $product;
	protected $lead;
	protected $user;
	
	protected $leadDetails;

	public function __construct() {
	
		// get model
		$this->publisher = Yunk::getModel('PublisherData');
		$this->campaign = Yunk::getModel('CampaignData');
		$this->product = Yunk::getModel('ProductData');
		$this->lead = Yunk::getModel('LeadData');
		$this->user = Yunk::getModel('UserData');
		
		// create objects
		$this->leadDetails = array();
		
		$this->leadDetails['Total']['Active'] = 0;
		$this->leadDetails['Total']['Assigned'] = 0;
		$this->leadDetails['Total']['Prospect'] = 0;
		$this->leadDetails['Total']['Enrolled'] = 0;
		$this->leadDetails['Total']['Buyer'] = 0;
		$this->leadDetails['Total']['Applicant'] = 0;
		$this->leadDetails['Total']['Filed'] = 0;
		$this->leadDetails['Total']['Deactivated'] = 0;
		$this->leadDetails['Total']['Referred'] = 0;
		
	}
	
	public function report() {
	
		$leadList = $this->lead->exportLeads($_SESSION['User']['CompanyID'],Yunk::getRequestVar('StartDate'),Yunk::getRequestVar('EndDate'),'','',0);
		$userList = $this->user->searchUserByCompany($_SESSION['User']['CompanyID']);
		
		$repList = array();
		foreach ($userList as $myUser) {
			$repList[$myUser['UserID']] = $myUser['FirstName'].' '.$myUser['LastName'];
		}
		
		$contentsHead = '';
		$contentsBody = '';
		$filename = "leadexport.xls";
		
		$createList = array();
		
		// output results to browser as excel file
		
		//header('Content-type: application/ms-excel');
		header("Content-type: application/vnd.ms-excel; name='Excel'");
		//header('Content-Type: application/force-download');
		header('Content-Disposition: attachment; filename='.$filename);
		
		// start building the header line, does not yet have field name details
		echo "UserID\tEmail\tDate\tFirstName\tLastName\tPhone\tCampaign\tRep\tCloser\tStatus\tAdopted\tAge\t";
		echo "\n";
		
		// now we populate the content
		foreach ($leadList as $myUser) {
			
			if (isset($_REQUEST['LimitAdopt']) && $myUser['IsAdopted'] == 0) {
				continue;
			}
			
			if (isset($_REQUEST['LimitAdult']) && $myUser['PatientAge'] < 18) {
				continue;
			}
			
			
			echo "{$myUser['LeadID']}\t{$myUser['EmailAddress']}\t{$myUser['CreatedDate']}\t{$myUser['FirstName']}\t{$myUser['LastName']}\t{$myUser['HomePhone']}\t";
			
			$campaignName = $this->campaign->getInfo('CampaignName',$myUser['CampaignID']);
			
			echo $campaignName;
			
			echo "\t";
			
			if (isset($repList[$myUser['CSUserID']])) {
				echo $repList[$myUser['CSUserID']];
			} 
			
			echo "\t";
			
			if (isset($repList[$myUser['CloseUserID']])) {
				echo $repList[$myUser['CloseUserID']];
			} 
			
			echo "\t{$myUser['Status']}";
			
			echo "\t{$myUser['IsAdopted']}";
			
			echo "\t{$myUser['PatientAge']}";
			
			echo "\t";
			
			echo "\n";
		}

	}
	
}

?>