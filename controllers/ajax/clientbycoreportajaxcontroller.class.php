<?php	 	

class ClientByCoReportAjaxController extends YunkAjaxController 
{

	protected $publisher;
	protected $campaign;
	protected $product;
	protected $lead;
	protected $client;
	protected $user;
	protected $leadnote;
	protected $clientnote;
	
	protected $leadDetails;

	public function __construct() {
	
		// get model
		$this->publisher = Yunk::getModel('PublisherData');
		$this->campaign = Yunk::getModel('CampaignData');
		$this->product = Yunk::getModel('ProductData');
		$this->lead = Yunk::getModel('LeadData');
		$this->client = Yunk::getModel('ClientData');
		$this->user = Yunk::getModel('UserData');
		$this->leadnote = Yunk::getModel('LeadNoteData');
		$this->clientnote = Yunk::getModel('ClientNoteData');
		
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
	
		$clientList = $this->client->exportLeadsByCampaign(Yunk::getRequestVar('CampaignID'),Yunk::getRequestVar('StartDate'),Yunk::getRequestVar('EndDate'),'','',0);
		
		$userList = $this->user->searchUserByCompany($_SESSION['User']['CompanyID']);
		
		$repList = array();
		foreach ($userList as $myUser) {
			$repList[$myUser['UserID']] = $myUser['FirstName'].' '.$myUser['LastName'];
		}
		
		$contentsHead = '';
		$contentsBody = '';
		$filename = "clientexport.xls";
		
		$createList = array();
		
		// output results to browser as excel file
		
		//header('Content-type: application/ms-excel');
		header("Content-type: application/vnd.ms-excel; name='Excel'");
		//header('Content-Type: application/force-download');
		header('Content-Disposition: attachment; filename='.$filename);
		
		// start building the header line, does not yet have field name details
		//echo "Phone Calls\t";
		//echo "\n";
		echo "ID\tEmail\tDate\tFirstName\tLastName\tPhone\tRep\tLast Note\t";
		echo "\n";
		
		// now we populate the content
		foreach ($clientList as $myUser) {
			echo "{$myUser['ClientID']}\t{$myUser['EmailAddress']}\t{$myUser['CreatedDate']}\t{$myUser['FirstName']}\t{$myUser['LastName']}\t{$myUser['HomePhone']}\t";
			
			if (isset($repList[$myUser['CSUserID']])) {
				echo $repList[$myUser['CSUserID']];
			}  
			
			echo "\t";
			
			$noteDetails = $this->clientnote->getLastClientNote($myUser['ClientID']);
			
			echo $noteDetails['NoteText'];
			
			echo "\t";
			
			echo "\n";
		}

	}
	
	
	
}

?>