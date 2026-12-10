<?php

class SignupPageController extends YunkPageController 
{
	
	/* Page specific code */
	public function makePage() {
	
		$this->arguments['title_append'] = 'Therapy Insider Signup';
		
		$meta_desc = 'Signup';
		
		$errorMessage = '';
		
		if (Yunk::getRequestVar('EmailAddress') != NOTSET) {
			
			$email = Yunk::getRequestVar('EmailAddress');
			$pass = Yunk::getRequestVar('pass');
			$categoryID = Yunk::getRequestVar('CategoryID');
			
			$is_post = true;
			
			// is this a valid e-mail?
			if (!validEmail($email)) {
				$is_post = false;
				$errorMessage = 'Invalid E-mail';
			}
			
			// did they enter a valid password?
			if (strlen($pass) < 3) {
				$is_post = false;
				$errorMessage = 'Invalid Password';
			}
			
			// did they select a category?
			if (!$categoryID) {
				$is_post = false;
				$errorMessage = 'Invalid Category';
			}
			
			if ($is_post) {
				// post partial data
				// this is a post web service for partial data, lets run it now
				$argList['FirstName'] = 'none';
				$argList['LastName'] = 'none';
				$argList['PhoneNumber'] = '';
				$argList['EmailAddress'] = $email;
				$argList['HomePhone'] = '';
				$argList['ShippingAddress1'] = '';
				$argList['ShippingCity'] = '';
				$argList['ShippingState'] = '';
				$argList['ShippingZip'] = '';
				$argList['ShippingCountry'] = 'US';
				$argList['BillAddress'] = '';
				$argList['BillCity'] = '';
				$argList['BillState'] = '';
				$argList['BillZip'] = '';
				$argList['BillCountry'] = 'US';
			    $argList['CampaignID'] = 3898;
				$argList['CampaignGroupID'] = 334;
				$argList['PublisherID'] = 552;
				$argList['ClickID'] = $_SESSION['ClickID'];
				$argList['LandingPageID'] = 825;
				$argList['SubID'] = 'signup';
				$argList['SubID2'] = '';
				$argList['IPAddress'] = $_SERVER['REMOTE_ADDR'];
				$argList['apikey'] = '2b899dea7fa654634dca0eb0d0411d83a4e99d64';
			
				
				$client = new SoapClient('https://www.phenomcrm.com/api/soaptopost.wsdl');
				$Rec_Data = $client->PostAPI($argList,'newpartial');
				
				$varString = base64_decode($Rec_Data);
				
				parse_str($varString,$resultArray);
				
				$clientID = $resultArray['ClientID'];
				
				// store needed data in the session
				$_SESSION['SignupS1Data']['EmailAddress'] = $email;
				$_SESSION['SignupS1Data']['Password'] = $pass;
				$_SESSION['SignupS1Data']['CategoryID'] = $categoryID;
				$_SESSION['SignupS1Data']['ClientID'] = $clientID;
				
				// redirect to page 2
				header('Location: https://www.therapyinsider.com/SignupS2/');	
			}
			
		} else {
			$_SESSION['PubID'] = 552;
	
			$_SESSION['SID'] = 'signup';
			$_SESSION['SID2'] = '';
			$_SESSION['LPID'] = 825;
			$_SESSION['PC'] = 1854;
			
		
			$argList['PublisherID'] = $_SESSION['PubID'];
			$argList['SubID'] = $_SESSION['SID'];
			$argList['SubID2'] = $_SESSION['SID2'];
			$argList['LandingPageID'] = $_SESSION['LPID'];
			$argList['ProductID'] = 494;
			$argList['CompanyID'] = 42;
			$argList['IPAddress'] = $_SERVER['REMOTE_ADDR'];
			$argList['CampaignID'] = 3898;
			$argList['CampaignGroupID'] = 334;
			$argList['Country'] = 'US';
			$argList['apikey'] = '2b899dea7fa654634dca0eb0d0411d83a4e99d64';
			
			$click = new SoapClient('https://www.phenomcrm.com/api/soaptopost.wsdl');
			$clickID = $click->PostAPI($argList,'newclick');
			$_SESSION['ClickID'] = $clickID;
		}
		
		$this->arguments['errorMessage'] = $errorMessage;
		
		$this->arguments['aboutActive'] = 'btn-link';
		$this->arguments['howitworksActive'] = 'btn-link';
		$this->arguments['whyitworksActive'] = 'btn-link';
		$this->arguments['learnmoreActive'] = 'btn-link';
		
		$this->arguments['meta_desc'] = $meta_desc;
		$this->arguments['meta_key'] = 'signup';
		$this->arguments['THEFULLURL'] = 'https://www.therapyinsider.com/';
		
		// set template
		$this->template = 'bodysignup.tpl';
		
		
	}	
	
	public function makeJS() {
		
		// time based hash to protect against caching
		$tempHash = time();

		// here we set any javascript specific to this page - this javascript interacts with our ajax components
		$headJS = "
					//<![CDATA[ 

				    var padlocks_desc = new Array(
				    '6+ characters including 2 types e.g. PPpp66!!',
				    'Your password is too weak',    
				    'Your password is poor',    
				    'Your\xa0password\xa0is\xa0almost\xa0good',
				    'Your password is good'
				    );
				
				    // Adds eventhandler to given object
				    function addEvent(obj, evType, fn) {
				    if (obj.addEventListener) {
				        // This is the W3C standard
				        obj.addEventListener(evType, fn, false);
				        return true;
				    } else if (obj.attachEvent) {
				        // IE or course does not follow the standard
				            // so fall back to non-standard crap
				        var r = obj.attachEvent(\"on\"+evType, fn);
				        return r;
				    } else {
				        return false;
				    }
				    }
				
				    function updatePassMatch() {
				    var password_desc = document.getElementById(\"password1_hint\");
				    var pw = document.getElementById('password').value;
				    var pw1 = document.getElementById('password1').value;
				
				    if (password_desc === null ) return;
				    if (pw === null ) return;
				    if (pw1 === null ) return;
				    var pwlength=(pw.length);
				    //alert ( pw + ' '  + pw1 );
				    if (0 == pwlength ) {
				        password_desc.innerHTML = '&nbsp;';
				        password_desc.style.color = 'green';
				    } else if (pw == pw1 ) {
				        password_desc.innerHTML = 'Your passwords match';
				        password_desc.style.color = 'green';
				    } else {
				        password_desc.innerHTML = 'Passwords do not match';
				        password_desc.style.color = '#F00';
				    }
				        
				    }
				    // Careful!  As simple as this seems, it shows up many bugs in Safari and
				    // IE6. Test and test changes!
				    //add Elements to qualitymeter div
				    function initPassMatch()
				    {
				    var container = document.getElementById(\"password1_hint\");
				    if (container) {
				        currentStyle = container.style;
				        if (currentStyle != null) {
				            currentStyle.display = \"inline\";
				        }
				        container.innerHTML = '\xa0';
				    }
				    }
				
				    function updateQualityMeter() {
				    var quality = getPasswordStrength();
				    setQualityMeter(quality);
				    updatePassMatch();
				    }
				
				    function getPasswordStrength()
				    {
				    // Here is how we weigh the quality of the password
				    // number of characters
				    // numbers
				    // non-alpha-numeric chars
				    // upper and lower case characters
				
				    var pw = document.getElementById('password').value;
				    var user = document.getElementById('user_name').value;
				    //alert(\"password='\" + pw +\"', user_name='\" + user + '\"');
				
				    pwsame = 0;
				    //length of the password, want 6
				    var pwlength=(pw.length);
				    if (pwlength>6)
				        pwlength=6;
				
				        // username == password is bad
				    if( (3 < pwlength) && (user==pw))
				        return -1;
				
				    //use of numbers in the password
				    // one is enough
				    var numnumeric = pw.replace (/[0-9]/g, \"\");
				    var numeric=(pw.length - numnumeric.length);
				    if (numeric>0)
				        numeric=1;
				
				    //use of symbols in the password
				    // one is enough
				    var symbols = pw.replace (/\W/g, \"\");
				    var numsymbols=(pw.length - symbols.length);
				    if (numsymbols>0)
				        numsymbols=1;
				
				    //use of lowercase in the password
				    // one is enough
				    var numlower = pw.replace (/[a-z]/g, \"\");
				    var lower=(pw.length - numlower.length);
				    if (lower>1)
				        lower=1;
				
				    //use of uppercase in the password
				    // one is enough
				    var numupper = pw.replace (/[A-Z]/g, \"\");
				    var upper=(pw.length - numupper.length);
				    if (upper>1)
				        upper=1;
				
				    // 8 is good enough, scale to 0-100
				    var pwstrength = pwlength + numeric + numsymbols + upper + lower;
				    pwstrength += pwsame;
				    pwstrength *= 12.5;
				
				    // make sure we're give a value between 0 and 100
				    if ( pwstrength < 0 ) {
				        pwstrength = 0;
				    } else if ( pwstrength > 100 ) {
				        pwstrength = 100;
				    }
				
				    //alert(\"pwstrength='\" + pwstrength + \"', pwlength='\" + pwlength + \"'\");
				    return pwstrength;
				    }
				
				    // Careful!  As simple as this seems, it shows up many bugs in Safari and
				    // IE6. Test and test changes!
				    //add Elements to qualitymeter div
				    function initProgressBar()
				    {
				    var container = document.getElementById(\"password_hint\");
				    if (container) {
				        currentStyle = container.style;
				        if (currentStyle != null) {
				            currentStyle.display = \"inline\";
				        }
				        
				        container.NodeValue = padlocks_desc[0];
				        container.style.color = 'red';
				    }
				    }
				
				    function setQualityMeter(quality)
				    {
				    var value = parseInt(quality);
				    var padlock_desc = document.getElementById(\"password_hint\");
				
				    if ( isNaN(value) ) {
				        value = 0;
				    } else if ( 0 > value) {
				        value = -1;
				    } else if (100 < value) {
				        value = 100;
				    }
				    if (padlock_desc) {
				        if ( 0 > value ) {
				            padlock_desc.innerHTML = 'Password can not match username';
				            padlock_desc.style.color = '#F00';
				        } else if ( 0 == value ) {
				            padlock_desc.innerHTML = padlocks_desc[0];
				            padlock_desc.style.color = '#999999';
				        } else if ( 33 > value ) {
				            padlock_desc.innerHTML = padlocks_desc[1];
				            padlock_desc.style.color = 'red';
				        } else if ( 66 > value ) {
				            padlock_desc.innerHTML = padlocks_desc[2];
				            // orange
				            padlock_desc.style.color = '#ff9900';
				        } else if ( 99 > value ) {
				            padlock_desc.innerHTML = padlocks_desc[3];
				            padlock_desc.style.color = 'green';
				        } else {
				            padlock_desc.innerHTML = padlocks_desc[4];
				            padlock_desc.style.color = 'green';
				        }
				        
				    }       
				    }
				
				    //init 
				    function initQualityMeter() {
				    preload_image_object = new Image();
				    image_url = new Array();
				
				    var pwd = document.getElementById('password');
				    if (pwd) {
				    //22Feb13 no more pw quality
				        // alert('got password');
				    //      addEvent(pwd, \"keyup\", updateQualityMeter);
				    //      initProgressBar();
				    //      updateQualityMeter();
				    }
				    var pwd1 = document.getElementById('password1');
				    if (pwd1) {
				        // alert('got password1');
				        addEvent(pwd1, \"keyup\", updatePassMatch);
				        initPassMatch();
				        updatePassMatch();
				    }
				    }
				
				    // On start up, initialize the quality meter
				    addEvent(window, \"load\", initQualityMeter);
				
				
				    //]]> 
					
					";
		
		// pack the javascript 
		$packer = Yunk::getObject('JavaScriptPacker',array($headJS, 62, true, false));
		
		$packed = $packer->pack();
		
		$headJS = $packed;
		
		$this->arguments['headJS'] = $headJS;
		
	}

}

?>