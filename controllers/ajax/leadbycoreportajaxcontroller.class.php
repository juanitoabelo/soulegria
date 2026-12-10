<?php	 	

class LeadByCoReportAjaxController extends YunkAjaxController 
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
		
		$this->leadDetails['Total']['Active'] = 0;
		$this->leadDetails['Total']['Prospect'] = 0;
		$this->leadDetails['Total']['Enrolled'] = 0;
		$this->leadDetails['Total']['PastStudent'] = 0;
		$this->leadDetails['Total']['Filed'] = 0;
		$this->leadDetails['Total']['Deactivated'] = 0;
		$this->leadDetails['Total']['Referred'] = 0;
		
	}
	
	public function report() {
	
		$leadListPhone = $this->lead->exportLeadsByCampaign(Yunk::getRequestVar('CampaignID'),Yunk::getRequestVar('StartDate'),Yunk::getRequestVar('EndDate'),'6','InitialDisposition',0);
		$leadListMissed = $this->lead->exportLeadsByCampaign(Yunk::getRequestVar('CampaignID'),Yunk::getRequestVar('StartDate'),Yunk::getRequestVar('EndDate'),'4','InitialDisposition',0);
		$leadListForm = $this->lead->exportLeadsByCampaign(Yunk::getRequestVar('CampaignID'),Yunk::getRequestVar('StartDate'),Yunk::getRequestVar('EndDate'),'5','InitialDisposition',0);
		
		$leadListOther = $this->lead->exportLeadsByCampaign(Yunk::getRequestVar('CampaignID'),Yunk::getRequestVar('StartDate'),Yunk::getRequestVar('EndDate'),'0','InitialDisposition',0);
		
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
		echo "Phone Calls\t";
		echo "\n";
		echo "UserID\tEmail\tDate\tFirstName\tLastName\tPhone\tRep\tCloser\tStatus\tLast Note\t";
		echo "\n";
		
		// now we populate the content
		foreach ($leadListPhone as $myUser) {
			echo "{$myUser['LeadID']}\t{$myUser['EmailAddress']}\t{$myUser['CreatedDate']}\t{$myUser['FirstName']}\t{$myUser['LastName']}\t{$myUser['HomePhone']}\t";
			
			if (isset($repList[$myUser['CSUserID']])) {
				echo $repList[$myUser['CSUserID']];
			} 
			
			echo "\t";
			
			if (isset($repList[$myUser['CloseUserID']])) {
				echo $repList[$myUser['CloseUserID']];
			} 
			
			echo "\t{$myUser['Status']}";
			
			echo "\t";
			
			$noteDetails = $this->leadnote->getLastLeadNote($myUser['LeadID']);
			
			echo $noteDetails['NoteText'];
			
			echo "\t";
			
			echo "\n";
		}
		
		// start building the header line, does not yet have field name details
		echo "\n";
		echo "Missed Calls\t";
		echo "\n";
		echo "UserID\tEmail\tDate\tFirstName\tLastName\tPhone\tRep\tCloser\tStatus\tLast Note\t";
		echo "\n";
		
		// now we populate the content
		foreach ($leadListMissed as $myUser) {
			echo "{$myUser['LeadID']}\t{$myUser['EmailAddress']}\t{$myUser['CreatedDate']}\t{$myUser['FirstName']}\t{$myUser['LastName']}\t{$myUser['HomePhone']}\t";
			
			if (isset($repList[$myUser['CSUserID']])) {
				echo $repList[$myUser['CSUserID']];
			} 
			
			echo "\t";
			
			if (isset($repList[$myUser['CloseUserID']])) {
				echo $repList[$myUser['CloseUserID']];
			} 
			
			echo "\t{$myUser['Status']}";
			
			echo "\t";
			
			$noteDetails = $this->leadnote->getLastLeadNote($myUser['LeadID']);
			
			echo $noteDetails['NoteText'];
			
			echo "\t";
			
			echo "\n";
		}
		
		// start building the header line, does not yet have field name details
		echo "\n";
		echo "Form Fills\t";
		echo "\n";
		echo "UserID\tEmail\tDate\tFirstName\tLastName\tPhone\tRep\tCloser\tStatus\tLast Note\t";
		echo "\n";
		
		// now we populate the content
		foreach ($leadListForm as $myUser) {
			echo "{$myUser['LeadID']}\t{$myUser['EmailAddress']}\t{$myUser['CreatedDate']}\t{$myUser['FirstName']}\t{$myUser['LastName']}\t{$myUser['HomePhone']}\t";
			
			if (isset($repList[$myUser['CSUserID']])) {
				echo $repList[$myUser['CSUserID']];
			} 
			
			echo "\t";
			
			if (isset($repList[$myUser['CloseUserID']])) {
				echo $repList[$myUser['CloseUserID']];
			} 
			
			echo "\t{$myUser['Status']}";
			
			echo "\t";
			
			$noteDetails = $this->leadnote->getLastLeadNote($myUser['LeadID']);
			
			echo $noteDetails['NoteText'];
			
			echo "\t";
			
			echo "\n";
		}
		
		// start building the header line, does not yet have field name details
		echo "\n";
		echo "Other\t";
		echo "\n";
		echo "UserID\tEmail\tDate\tFirstName\tLastName\tPhone\tRep\tCloser\tStatus\tLast Note\t";
		echo "\n";
		
		// now we populate the content
		foreach ($leadListOther as $myUser) {
			echo "{$myUser['LeadID']}\t{$myUser['EmailAddress']}\t{$myUser['CreatedDate']}\t{$myUser['FirstName']}\t{$myUser['LastName']}\t{$myUser['HomePhone']}\t";
			
			if (isset($repList[$myUser['CSUserID']])) {
				echo $repList[$myUser['CSUserID']];
			} 
			
			echo "\t";
			
			if (isset($repList[$myUser['CloseUserID']])) {
				echo $repList[$myUser['CloseUserID']];
			} 
			
			echo "\t{$myUser['Status']}";
			
			echo "\t";
			
			$noteDetails = $this->leadnote->getLastLeadNote($myUser['LeadID']);
			
			echo $noteDetails['NoteText'];
			
			echo "\t";
			
			echo "\n";
		}

	}
	
	
	
}

?>