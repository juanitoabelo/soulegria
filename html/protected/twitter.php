<?php

require_once("../../controllers/core/core.class.php");

Yunk::setRoot();
            
// auth here
Yunk::auth();


$social = Yunk::getObject('Social');

//Send Tweet
if($_REQUEST['oauth_verifier']){
	$_SESSION['twitter']['oauth_verifier'] = $_REQUEST['oauth_verifier'];
}
if($_SESSION['twitter']['oauth_verifier']){
	//app keys and user tokens
	$twitterKeys = $social->getTwitterkeys();
	$consumerKey = $twitterKeys['key'];
	$consumerSecret = $twitterKeys['secret'];
	$oAuthToken = $_SESSION['twitter']['oauth_token'];
	$oAuthSecret = $_SESSION['twitter']['oauth_token_secret'];
	//establish
	$tweet = new TwitterOAuth($consumerKey, $consumerSecret, $oAuthToken, $oAuthSecret);

	$verify = $tweet->getAccessToken($_SESSION['twitter']['oauth_verifier']);

	$message = $_SESSION['twitter']['tweet'];
	var_dump($message);
	
	if(isset($message)){
		$retu = $tweet->post('statuses/update', array('status' => trim($message)));
		print_r($retu);
		//die();
		unset($_SESSION['twitter']);
		
	}
}

header('Location: /protected/searchsocial/&twitterdone=1');
		
?>