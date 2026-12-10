<?php

class SearchSocialPageController extends YunkPageController 
{

	public $permission = 'searchsocialpage';
	
	/* Page specific code */
	public function makePage() {
		
		// get category list 
		$searchListing = Yunk::getModel('SearchListingData');
		
		$listingDetails = $searchListing->getInfoAll(Yunk::getSessionUserVar('SearchListingID'));
		
		$social = Yunk::getObject('Social');
		
		// get facebook keys
		$facebookKeys = $social->getFacebookKeys();
		
		
		
		// get twitter authentication
		if(isset($_POST['submitTwitter'])){
			$_SESSION['twitter']['tweet']= $_POST['tweet'];
			//app keys
			$twitterKeys = $social->getTwitterkeys();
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
			die();
		} 
		
		
		// youtube stuff goes here
		$_SESSION['developerKey'] = $social->getYoutubeDeveloperKey();


        // if $_GET['status'] is populated then we have a response
        // about a syndicated upload from YouTube's servers
        /*   if (isset($_GET['status'])) {
            (isset($_GET['code']) ? $code = $_GET['code'] : $code = null);
            (isset($_GET['id']) ? $id = $_GET['id'] : $id = null);
            print '<div id="generalStatus">' .
                   $Social->uploadStatus($_GET['status'], $code, $id) .
                  '<div id="detailedUploadStatus"></div></div>';
         }*/
    

        if ($social->authenticated()) {
      		$yt_authstatus = ' <b>Authenticated</b> <br />';
      	} else {
        	$yt_authstatus =  '<script type="text/javascript">
        	 $(window).load(function() { 
				ytVideoApp.presentAuthLink();
			});
        	</script><div id="generateAuthSubLink">
              </div>';
		
        }
        
      	$yt_action = '';
        if ($social->authenticated()){
           $yt_action = $social->printAuthenticatedActions();
        }

		$params = explode('/',Yunk::getGetVar('var'));
		
		if (!isset($params[1]) || $params[1] == '') {
			$params[1] = 'links';
		}
		
		$this->arguments['subPage'] = $params[1];
		
		$this->arguments['yt_authstatus'] = $yt_authstatus;
		$this->arguments['yt_action'] = $yt_action;
		$this->arguments['listingDetails'] = $listingDetails;
		$this->arguments['pagename'] = 'Social Networks'; // name of current page
		
		switch ($params[1]) {
			case 'facebook':
				$this->arguments['searchsocialactivefb'] = '_active'; // active nav item
			break;
			case 'twitter':
				$this->arguments['searchsocialactivetw'] = '_active'; // active nav item
			break;
			case 'youtube':
				$this->arguments['searchsocialactiveyt'] = '_active'; // active nav item
			break;
			default:
				$this->arguments['searchsocialactive'] = '_active'; // active nav item
			break;
		}
		
		
		
		$this->arguments['facebookKeys'] = $facebookKeys;
		
		// set template
		$this->template = '/core/back/bodysearchsocial.tpl';
		
	}	
	
	public function makeJS() {
		
		// time based hash to protect against caching
		$tempHash = time();

		// here we set any javascript specific to this page - this javascript interacts with our ajax components
		$headJS = "
					$(window).load(function() { 
						jQuery.fx.off = true;
					});
					
					";
		
		// pack the javascript 
		$packer = Yunk::getObject('JavaScriptPacker',array($headJS, 62, true, false));
		
		$packed = $packer->pack();
		
		$headJS = $packed;
		
		$this->arguments['headJS'] = $headJS;
		
	}

}

?>