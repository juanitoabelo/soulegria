<?php

class HelpDeskAjaxController extends YunkAjaxController 
{

	protected $user;
	protected $userPermission;
	protected $webLog;
	protected $company;
	protected $permission;
	protected $department;
	protected $publisher;

	public function __construct() {
	
		// get model
		$this->user = Yunk::getModel('UserData');
		$this->userPermission = Yunk::getModel('UserPermissionData');
		$this->webLog = Yunk::getModel('WebLogData');
		$this->company = Yunk::getModel('CompanyData');
		$this->permission = Yunk::getModel('PermissionData');
		$this->department = Yunk::getModel('DepartmentData');
		$this->publisher = Yunk::getModel('PublisherData');
		
	}

	public function send() {
	
		$name = Yunk::getPostVar('Name');
		$email = Yunk::getPostVar('Email');
		$comment = Yunk::getPostVar('Comment');
	
		$myMail = Yunk::getObject('PHPMailer');
		
		$myMail->AddReplyTo($email,$name);
		$myMail->SetFrom($email, $name);
		$myMail->AddAddress('dan@redfrogseo.com', "");
		//$myMail->AddAddress('ericy15@hotmail.com', "");
		
		$myMail->Subject = 'Red Frog Support Request';
		$myMail->IsHTML(false);
		$myMail->Body = $comment;
		$myMail->Send();
		$myMail = NULL;
	
	}
	
	
	
}

?>