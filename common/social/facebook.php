<?
include('inc.header.php');
include('inc.menu.php');
include('class/class.social.php');
$Social = new Social();
$facebookKeys = $Social->getFacebookKeys();
?>
<script src="//ajax.googleapis.com/ajax/libs/jquery/1.9.1/jquery.min.js"></script>
<script type="text/javascript" src="js/facebook.js"></script>


<script>
//fbinit
var appId = <?=$facebookKeys['appId'];?>;
var channelUrl = <?=$facebookKeys['channelUrl'];?>;
//fb post
var name="Gary Schaugaard";
var link = "http://www.athletebarn.com";
var picture = "http://www.athletebarn.com/images/athletebarn-logo.png";
var caption = "Testing a new plugin";
var description = "Thanks for your support.";


</script>

<br/>
<a class="postItToFacebook" href="">Update your Facebook timeline.</a>
