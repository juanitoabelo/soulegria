<?php

class SendWelcomeAPIController extends YunkAPIController
{

	public function doAPI() {
		
		$email = Yunk::getPostVar('email');
		$url = Yunk::getPostVar('url');
		$login = Yunk::getPostVar('login');
		$pass = Yunk::getPostVar('pass');
		$campaignName = Yunk::getPostVar('campaign');
		
		// send welcome e-mail
		$myMail = Yunk::getObject('PHPMailer');
		
		$emailSubject = 'Welcome to '.$campaignName;
		
		$emailText = '
		Welcome to '.$campaignName.'! 
		
		-------------------------------------  
		Your Membership Log In Information
		-------------------------------------  
		Log In to the Members area at '.$url.' 
		Your user name is: '.$login.'
		Your password is: '.$pass.' ';

							
		$myMail->AddReplyTo("delivery@therapyinsider.com","Customer Support");
		$myMail->SetFrom('delivery@therapyinsider.com', 'Customer Support');
		$myMail->AddAddress($email, "");
		$myMail->Subject = $emailSubject;
		$myMail->IsHTML(false);
		$myMail->Body = $emailText;
		$myMail->Send();
		$myMail = NULL;
		
	}
	
}

?>