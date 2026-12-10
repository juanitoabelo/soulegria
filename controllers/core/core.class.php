<?php

// get the configuration file
require(realpath(dirname(__FILE__))."/../../config/config.inc.php");


/**
 * Main Yunk hub class
 *
 * @author      Eric Yunker
 */
final class Yunk {
    /**
     * Registry collection
     *
     * @var array
     */
    static private $_registry = array();

    static private $_useCache = array();

    static private $_objects;

    static private $_isDeveloperMode = true;

    public static $headersSentThrowsException = true;
    
    public static $login;

    public static function getVersion()
    {
        return '2.0';
    }

    /**
     * Set all my static data to defaults
     *
     */
    public static function reset()
    {
        self::$_registry = array();
        self::$_useCache = array();
        self::$_objects  = null;
        self::$_isDeveloperMode = false;
        // do not reset $headersSentThrowsException
    }

    /**
     * Register a new variable
     *
     * @param string $key
     * @param mixed $value
     * @param bool $graceful
     */
    public static function register($key, $value, $graceful = false)
    {
        if(isset(self::$_registry[$key])) {
            if ($graceful) {
                return;
            }
            Yunk::throwException('Yunk registry key "'.$key.'" already exists');
        }
        self::$_registry[$key] = $value;
    }

    public static function unregister($key)
    {
        if (isset(self::$_registry[$key])) {
            if (is_object(self::$_registry[$key]) && (method_exists(self::$_registry[$key],'__destruct'))) {
                self::$_registry[$key]->__destruct();
            }
            unset(self::$_registry[$key]);
        }
    }

    /**
     * Retrieve a value from registry by a key
     *
     * @param string $key
     * @return mixed
     */
    public static function registry($key)
    {
        if (isset(self::$_registry[$key])) {
            return self::$_registry[$key];
        }
        return null;
    }

    /**
     * Set application root absolute path
     *
     * @param string $appRoot
     */
    public static function setRoot($appRoot='')
    {
        if (self::registry('appRoot')) {
            return ;
        }
        
        if (''===$appRoot) {
            // use constant set in config.inc.php
            $appRoot = THEFULLPATH;
        }

        $appRoot = realpath($appRoot);

        if (is_dir($appRoot) and is_readable($appRoot)) {
            Yunk::register('appRoot', $appRoot);
        } else {
            Yunk::throwException($appRoot.' is not a directory or not readable by this user');
        }
    }

    /**
     * Get application root absolute path
     *
     * @return string
     */

    public static function getRoot()
    {
        return Yunk::registry('appRoot');
    }

    /**
     * Retrieve application root absolute path
     *
     * @return string
     */
    public static function getBaseDir()
    {
        return THEFULLPATH;
    }

    /**
     * Get base URL path by type
     *
     * @param string $type
     * @return string
     */
    public static function getBaseUrl()
    {
        return THEFULLURL;
    }

    /**
     * Generate url by type, class and parameters
     *
     * @param   string $type
     * @param 	string $class
     * @param   array $params
     * @return  string
     */
    public static function getUrl($type, $class, $params=array())
    {
    	$query_string = http_build_query($params);
    	$firstSlash = ('' == $type) ? '' : '/';
    	$url = THEFULLURL.$type.$firstSlash.$class.'/q='.base64_encode($query_string);
        return $url;
    }

    /**
     * Get view singleton
     *
     * @return Smarty
     */
    public static function getView()
    {
    	$view = Yunk::getSingleton('Smarty');
    	
	
    	$view->template_dir = Yunk::getBaseDir().'views/templates/';
		$view->compile_dir  = Yunk::getBaseDir().'views/templates_c/';
		$view->config_dir   = Yunk::getBaseDir().'views/configs/';
		$view->cache_dir    = Yunk::getBaseDir().'views/cache/';
	
	
	
    
        return $view;
    }
    
    /**
     * Display a view template
     *
     *
     */
    public static function displayView($template,$arguments=array())
    {
    	// get the smarty view object
    	$view = Yunk::getView();
    	
    	// assign arguments to view
    	foreach ($arguments as $myKey => $myVal) {
    		$view->assign($myKey,$myVal); 
    	}

		// display the template
		
		// check to see if custom version exists and change if it does
		if (stripos($template, 'core') !== false) {
			
			$tmpTemplate = str_ireplace('/core/', '/custom/', $template);
			
			if (file_exists(THEFULLPATH.'views/templates/'.$tmpTemplate)) {
				$template = $tmpTemplate;
			}
			
		}
		
		$view->display($template);
		
		return true;
    }

    /**
     * Get a config object
     *
     * @return config
     */
    public static function getConfig()
    {
        return Yunk::registry('config');
    }

    /**
     * Retrieve model object
     *
     * @param   string $modelClass
     * @return  Model Object
     */
    public static function getModel($modelClass='')
    {
        return Yunk::getSingleton($modelClass);
    }
    
    /**
     * Retrieve model object
     *
     * 
     * @param   string $modelClass
     * @param   array $arguments
     * @return  object
     */
    public static function getObject($type,$arguments=false)
    {
    	
    	if (is_array($arguments)) {
    		$reflector = new ReflectionClass($type);
			$instance = $reflector->newInstanceArgs($arguments);
    	} else {
    		$class = $type;
	        if (!class_exists($class)) {
	            Yunk::throwException('Missing class.');
	        }
	        $instance = new $class;
    	}
    	
        return $instance;
    }

    /**
     * Retrieve model object singleton
     *
     * @param   string $modelClass
     * @param   array $arguments
     * @return  object
     */
    public static function getSingleton($modelClass='')
    {
        $registryKey = '_singleton/'.$modelClass;
        if (!Yunk::registry($registryKey)) {
            Yunk::register($registryKey, Yunk::getObject($modelClass));
        }
        return Yunk::registry($registryKey);
    }

    public static function throwException($message, $messageStorage=null)
    {
        throw new Exception($message);
    }
    
    public static function pageController()
    {
    
    	// get the page to be displayed from the var get variable
		if (self::getGetVar('var') != NOTSET) {
				
			$params = explode('/',self::getGetVar('var'));
			
			$myPageClass = $params[0].'PageController';
			
			if (!class_exists($myPageClass)) {
				
				$myPageClass = 'YunkPageController';

			}
			
		} else { // no var get parameter, use default
		
			$myPageClass = 'LoginPageController';

		}
		
		$controller = new $myPageClass;
		
		
		$pageWhiteList = array('YunkPageController','yunkPageController','FrontPageController','Y404PageController','AboutPageController','aboutPageController','AuthorPageController','authorPageController','BriefPageController','briefPageController','CatPageController','catPageController','ChangePassPageController','changepassPageController','CheckoutPageController','checkoutPageController','ContactPageController','contactPageController','DemoPageController','demoPageController','FeedPageController','feedPageController','FeedItemPageController','feeditemPageController','GlossaryPageController','glossaryPageController','LandingPagePageController','landingpagePageController','LoginPageController','loginPageController','PreAppPageController','preappPageController','RecoverPassPageController','recoverpassPageController','RSSPageController','rssPageController','RSSNewsletterPageController','rssnewsletterPageController','SearchPageController','searchPageController','SearchCompanyListPageController','searchcompanylistPageController','SearchFramePageController','searchframePageController','SearchResultPageController','searchresultPageController','SearchTopicGroupPageController','searchtopicgroupPageController','SignupPageController','signupPageController','StaffPageController','staffPageController','TagPageController','tagPageController','ThanksPageController','thanksPageController','TopicListPageController','topiclistPageController','ApproachPageController','approachPageController','StoryPageController','storyPageController','ProgramPageController','programPageController','FacilityPageController','facilityPageController','LifeSkillsPageController','lifeskillsPageController','AdmissionsPageController','admissionsPageController','PreadmitPageController','preadmitPageController');
		
		// security check
		if (!in_array($myPageClass,$pageWhiteList)) {
			
			// check authentication, if user does not have access then log them out
			if (self::getSessionUserVar('UserID') == NOTSET || (self::getSessionUserVar('UserID') == 0)) {
				self::doExpire(true);
			}
			
			if (!self::$login->getHasAccess($controller->permission)) {
				self::doExpire(true);
			}
			
		}
		
		// execute controller
		$controller->run();
    }
    
    public static function ajaxController()
    {
    	
    	$ajaxWhiteList = array('companyAjaxController','searchcategoryAjaxController','regionAjaxController','searchlistingAjaxController','SearchListingAjaxController','HelpDeskAjaxController');
    
    	// get the page to be displayed from the var get variable
		if (self::getGetVar('var') != NOTSET) {
			
			$params = explode('/',self::getGetVar('var'));
			
			$myAjaxClass = $params[0].'AjaxController';
			
		} else { // no var get parameter, check to see if we are dealing with one of our store url's
			
			$myAjaxClass = 'YunkAjaxController';
			
		}
		
		if ($myAjaxClass == 'BackAjaxController') {
			$myAjaxClass = $_SESSION['BackAjaxClass'];
			$_POST = $_SESSION['BackPost'];
			$_GET = $_SESSION['BackGet'];
			$_REQUEST = $_SESSION['BackRequest'];
		}
		
		// security check
		if (!in_array($myAjaxClass,$ajaxWhiteList)) {

			// check authentication, if user does not have access then log them out
			if (self::getSessionUserVar('UserID') == NOTSET || (self::getSessionUserVar('UserID') == 0)) {
				self::doExpire();
			}
			
			// we use an api key to protect from outside access
			$apikey = APIKEY;
			$passkey = self::getRequestVar('key');
			if ($apikey != $passkey) {
				self::doExpire();	
			}
			
			// we use a token just for extra security, this token is unique to this session
			if (self::getRequestVar('token') != self::getSessionVar('YunkToken')) {
				self::doExpire();
			}
		
		}
		
		if (Yunk::getRequestVar('Action') == 'search' || Yunk::getRequestVar('Action') == 'searchnorep') {
			$_SESSION['BackAjaxClass'] = $myAjaxClass;
			$_SESSION['BackPost'] = $_POST;
			$_SESSION['BackGet'] = $_GET;
			$_SESSION['BackRequest'] = $_REQUEST;
		}
    
    	// execute controller
    	$controller = new $myAjaxClass;
			
		$controller->run();
    
    }
    
    public static function apiController()
    {
    	// get the page to be displayed from the var get variable
		if (self::getGetVar('var') != NOTSET) {
			
			$params = explode('/',self::getGetVar('var'));
			
			$myAPIClass = $params[0].'APIController';
			
		} else { // no var get parameter
			
			$myAPIClass = 'YunkAPIController';
			
		}
		
		$apiWhiteList = array('AdServerAPIController','adserverAPIController','AdLinkAPIController','adlinkAPIController','SearchBoxAPIController','searchboxAPIController','NewLeadFormAPIController','newleadformAPIController','NewTestimonialAPIController','newtestimonialAPIController','NewClientFormAPIController','newclientformAPIController','processrebillAPIController','ProcessRebillAPIController','CFWebHookAPIController','NewLeadFormPreAppAPIController','newleadformpreappAPIController');
		
		// security check
		if (!in_array($myAPIClass,$apiWhiteList)) {
			
			// we use an api key to protect from outside access
			$apikey = APIKEY;
			$passkey = self::getRequestVar('apikey');
			if ($apikey != $passkey) {
				die(base64_encode('MyResult=Authentication Failed'));	
			}
		
		}
    
    	// execute controller
    	$controller = new $myAPIClass;
			
		$controller->run();
    }
    
    public static function pluginController()
    {
    	// get the page to be displayed from the var get variable
		if (self::getGetVar('var') != NOTSET) {
			
			$params = explode('/',self::getGetVar('var'));
			
			$myPluginClass = $params[0];
			
		} else { // no var get parameter, check to see if we are dealing with one of our store url's
			
			$myPluginClass = 'PluginController';
			
		}
    
    	// execute controller
    	$controller = new $myPluginClass;
			
		$controller->run();
    }
    
    public static function doExpire($redirect=false)
    {
    	if ($redirect) {
    		header("Location: ".THEFULLURL."loginexpire/");
    	} else {
    		self::displayView('/core/front/bodyexpire.tpl');
    	}
		die();
    }
    
    public static function doCURL($postURL,$arguments)
    {
    
    	$postVarList = '';
    
    	foreach ($arguments as $myKey => $myVal) {
			if ($postVarList != '') {
				$postVarList .= '&';
			}
			
			$postVarList .= "{$myKey}=".$myVal;
		}
    				
		// actually do the curl post now that we have the url and post arguments
		// INITIALIZE ALL VARS
		$ch='';
		$Rec_Data='';
		$Temp_Output='';

		$ch = curl_init($postURL);
		curl_setopt($ch, CURLOPT_FOLLOWLOCATION,1);
		curl_setopt($ch, CURLOPT_HEADER,0);  // DO NOT RETURN HTTP HEADERS
		curl_setopt($ch, CURLOPT_RETURNTRANSFER,1);  // RETURN THE CONTENTS OF THE CALL
		curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
		curl_setopt($ch, CURLOPT_POST,1);
		curl_setopt($ch, CURLOPT_POSTFIELDS,$postVarList);
		$Rec_Data = curl_exec($ch);

		curl_close($ch);
		
		return $Rec_Data;
		
    }

    /**
     * Front end main entry point
     *
     * @param string $code
     * @param string $type
     * @param string|array $options
     */
    public static function run($type)
    {
        try {
        	
        	Yunk::setRoot();
            
            // auth here
            self::auth();
            
            // controller dispatch here
            switch ($type) {
            case 'page':
            	self::pageController();
            break;
            case 'ajax':
            	self::ajaxController();
            break;
            case 'api':
            	self::apiController();
            break;
            case 'plugin':
            	self::pluginController();
            break;
            default:
            	Yunk::throwException('Forbidden');
            break;
            }
            
            
        }
        catch (Exception $e) {
            
            self::printException($e);
            exit();

        }
    }
    
    public static function getGetVar($varName)
    {
    
    	if (!isset($_GET[$varName])) {
    		return NOTSET;
    	} else {
   			return $_GET[$varName]; 	
    	}
    }
    
    public static function getPostVar($varName)
    {
    
    	if (!isset($_POST[$varName])) {
    		return NOTSET;
    	} else {
   			return $_POST[$varName]; 	
    	}
    }
    
    public static function getPost()
    {
    	if (!isset($_POST)) {
    		return NOTSET;
    	} else {
   			return $_POST; 	
    	}
    }
    
    public static function getRequestVar($varName)
    {
    
    	if (!isset($_REQUEST[$varName])) {
    		return NOTSET;
    	} else {
   			return $_REQUEST[$varName]; 	
    	}
    }
    
    public static function getSession()
    {
    
    	if (!isset($_SESSION)) {
    		return NOTSET;
    	} else {
   			return $_SESSION; 	
    	}
    }
    
    public static function getSessionVar($varName)
    {
    	if (!isset($_SESSION[$varName])) {
    		return NOTSET;
    	} else {
   			return $_SESSION[$varName]; 	
    	}
    }
    
    public static function getSessionUserVar($varName)
    {
    	if (!isset($_SESSION['User'][$varName])) {
    		return NOTSET;
    	} else {
   			return $_SESSION['User'][$varName]; 	
    	}
    }
    
    public static function auth()
    {
    	// initiate authentication class
		try {
			self::$login = new Login;
		}
		catch (Exception $e) {
            self::printException($e);
            exit();
        }
		
		// now we check for login or logout
		if (self::getGetVar('logout') != NOTSET){
			try {
			    self::$login->logout();
			}
			catch(Exception $error) {
			    header("Location: ".THEFULLURL."login/&ErrorMessage={$error->getMessage()}");
			    exit();
			}
		} else {
			//No cookie so Check for POST variables
			if (self::getPostVar('user') != NOTSET && self::getPostVar('pass') != NOTSET){
							
				try {
					
					$username = self::getPostVar('user');
					$password = self::getPostVar('pass');
					
					self::$login->verifyLogin($username, $password);
						
					if(isset($_POST['saveMe'])){
						setcookie("savecookieusername", $username, time()+60*60*24*100, "/", false);
						setcookie("savecookieuserpass", $password, time()+60*60*24*100, "/", false);
					}
				}
				catch(Exception $error) {
					header("Location: ".THEFULLURL."login/&ErrorMessage={$error->getMessage()}");
					exit();
				}
					
			}
		}
    }

    /**
     * Set enabled developer mode
     *
     * @param bool $mode
     * @return bool
     */
    public static function setIsDeveloperMode($mode)
    {
        self::$_isDeveloperMode = (bool)$mode;
        return self::$_isDeveloperMode;
    }

    /**
     * Retrieve enabled developer mode
     *
     * @return bool
     */
    public static function getIsDeveloperMode()
    {
        return self::$_isDeveloperMode;
    }

    /**
     * Display exception
     *
     * @param Exception $e
     */
    public static function printException(Exception $e, $extra = '')
    {
        if (self::$_isDeveloperMode) {
            print '<pre>';

            if (!empty($extra)) {
                print $extra . "\n\n";
            }

            print $e->getMessage() . "\n\n";
            print $e->getTraceAsString();
            print '</pre>';
        }
        else {
        	header('Location: ' . Yunk::getBaseUrl());
            die();
        }

        die();
    }

}


?>