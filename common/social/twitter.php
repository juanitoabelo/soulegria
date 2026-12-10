<?
include('inc.header.php');
include('inc.menu.php');
include('class/class.social.php');
$Social = new Social();
include "class/OAuth.php";
include "class/twitteroauth.php";

//Get authentication
if(isset($_POST['submitTwitter'])){
	$_SESSION['twitter']['tweet']= $_POST['tweet'];
	//app keys
	$twitterKeys = $Social->getTwitterkeys();
	$consumerKey = $twitterKeys['key'];
	$consumerSecret = $twitterKeys['secret'];

	$tweet = new TwitterOAuth($consumerKey, $consumerSecret);
	$autToken = $tweet->getRequestToken();
	$_SESSION['twitter']['oauth_token'] = $autToken['oauth_token'];
	$_SESSION['twitter']['oauth_token_secret'] = $autToken['oauth_token_secret'];
	$firstTime = (isset($_SESSION['twitter']['oauth_verifier']) ? TRUE : FALSE);
	
	$url = $tweet->getAuthorizeURL($_SESSION['twitter']['oauth_token'], $firstTime);
	//echo "url ".$url;
	header("location: $url");
} 

//Send Tweet
if($_REQUEST['oauth_verifier']){
	$_SESSION['twitter']['oauth_verifier'] = $_REQUEST['oauth_verifier'];
}
if($_SESSION['twitter']['oauth_verifier']){
	//app keys and user tokens
	$twitterKeys = $Social->getTwitterkeys();
	$consumerKey = $twitterKeys['key'];
	$consumerSecret = $twitterKeys['secret'];
	$oAuthToken = $_SESSION['twitter']['oauth_token'];
	$oAuthSecret = $_SESSION['twitter']['oauth_token_secret'];
	//establish
	$tweet = new TwitterOAuth($consumerKey, $consumerSecret, $oAuthToken, $oAuthSecret);

	$verify = $tweet->getAccessToken($_SESSION['twitter']['oauth_verifier']);

	$message = $_SESSION['twitter']['tweet'];
	if(isset($message)){
		$retu = $tweet->post('statuses/update', array('status' => trim($message)));
		print_r($retu);
		
		//unset($_SESSION['twitter']);
	}
}

?>
<br/>
Send a tweet.
<br/>
<form action="" method="post">
<textarea name='tweet'>
	
</textarea>
<input type="submit" name="submitTwitter" value="tweet"/>
</form>
