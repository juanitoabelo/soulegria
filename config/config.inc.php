<?php

// ini_set('display_errors', 1);
// ini_set('display_startup_errors', 1);
// error_reporting(E_ALL);

// **Edit/Modify This File During Install/Development.** Here's your basic database info for the client - and constants for Red Frog SEO. //
date_default_timezone_set('America/Los_Angeles');

// Database server
define('DB_HOST', 'localhost');

// Database name
define('DB_NAME','soulegria');

// Database login name
define('DB_USER', 'root');

// Database login password
define('DB_PASS', '@Tyler Goes to the rollerblading conference!243 at noon on a Thursday evening');

// Memcache server
define('CACHE_HOST', '121.0.0.1');
define('CACHE_PORT', '11211');

/////////////////// DATABASE RELATED \\\\\\\\\\\\\\\\\\\\
define('THEFULLWEBURL','https://soulegria.com/');
// This "no-slash" variable should be as "THEFULLWEBURL" (above) without trailing slash "/"
define('THEFULLURL_NO_SLASH','https://soulegria.com'); // {$FullUrlNoSlash}
/* This "primary domain" url variable is to establish domain name vs subdomain,
** particularly in cases where "THEFULLWEBURL" (above) is a subdomain */
define('PRIMARY_DOMAIN_URL','https://www.soulegria.com'); // {$PrimaryDomainURL}
/* This "domain name" variable is used for company email address in various locations;
** so the value MUST be as "PRIMARY_DOMAIN_URL" (above) WITHOUT "https://", "http://", "www." or trailing slash "/" */
define('RFC_DOMAIN_NAME','soulegria.com'); // {$DomainName}

define('THEFULLPATH','/var/www/html/soulegria/');
define('THEFULLWEBPATH','/var/www/html/soulegria/');

// First we define our constants
$currentDir = getcwd();
$currentDir = substr($currentDir,0,20);
define('THEFULLURL', 'https://'.$_SERVER['HTTP_HOST'].'/');
define('DIRURL', 'https://'.$_SERVER['HTTP_HOST'].'/');

define('YUNKDELIM', '~~~y###k^^^');
define('NOTSET', '~~~y###knotset^^^');
define('JSCOOKIEEXPIRE', 86400);
define('MCEXPIRE', 604800);

// SOULEGRIA CANOPY COMPANY VARIABLES
define('COMPANY_NAME','Soulegria'); // {$CompanyName}
define('COMPANY_NAME_SHORT','Soulegria'); // {$CompanyNameShort}
define('COMPANY_PHONE','(855) 768-5808'); // {$CompanyPhone}
define('COMPANY_PHONE_LINK','+1-855-768-5808'); // {$CompanyPhoneLink}
define('COMPANY_URL','https://www.soulegria.com/'); // {$CompanyURL}

// RED FROG/CANOPY COMPANY VARIABLES
define('OUR_COMPANY_NAME','Kingdom Empowered'); // {$OurCompanyName}
define('OUR_COMPANY_NAME_SHORT','Kingdom Empowered'); // {$OurCompanyNameShort}
define('OUR_COMPANY_PHONE','(888) 984-68795'); // {$OurCompanyPhone}
define('OUR_COMPANY_PHONE_LINK','+1-888-984-6879'); // {$OurCompanyPhoneLink}
define('OUR_COMPANY_URL','https://www.kingdomempowered.org/'); // {$OurCompanyURL}
define('OUR_COMPANY_LOGO',OUR_COMPANY_URL.'img/logos/banner-logo-white.svg'); // {$OurCompanyLogo}
define('OUR_COMPANY_LOGO_ALT',OUR_COMPANY_NAME.' logo'); // {$OurCompanyLogoAlt}
define('OUR_COMPANY_PLATFORM','Canopy'); // {$OurCompanyPlatform}
define('OUR_COMPANY_CDP_VERSION','Version 2.0.9'); // {$OurCompanyCDPVersion}

// global functions for autoload and xss protection
function class_autoload($class_name) 
{
	//class directories
	$directories = array(
		THEFULLPATH.'common/',
		THEFULLPATH.'models/',
		THEFULLPATH.'controllers/ajax/',
		THEFULLPATH.'controllers/api/',
		THEFULLPATH.'controllers/core/',
		THEFULLPATH.'controllers/pages/',
		THEFULLPATH.'controllers/plugins/',
	);
	
	$class_name = strtolower($class_name);
	
	//for each directory
	foreach($directories as $directory)
	{
		//see if the file exsists
		if(file_exists($directory.$class_name.'.class.php'))
		{
			require($directory.$class_name.'.class.php');
			//only require the class once, so quit after to save effort if you have more, then name them something else 
			return;
		}
	}
	
	// if we are dealing with another class that had a different naming convention we add it here
	if ($class_name == 'phpmailer') {
		require(THEFULLPATH."common/PHPMailer/class.phpmailer.php");
	}
}

// here we include our standard library
require(THEFULLPATH."common/yunk.lib.php");

// include sphinx api
require(THEFULLPATH."common/sphinx/sphinx-2.0.3-release/api/sphinxapi.php");

include(THEFULLPATH."html/securimage/securimage.php");

/*****************************
*********** MODEL ***********
*****************************/
// now we set the autoinclude function for our controllers
spl_autoload_register('class_autoload');

/*****************************
************ VIEW ************
*****************************/
require(THEFULLPATH."views/libs/Smarty.class.php");

/*****************************
*********** MODEL ***********
*****************************/
// now we include the dao objects
// Include the main Propel script
require(THEFULLPATH.'common/propel/runtime/lib/Propel.php');

// Initialize Propel with the runtime configuration
Propel::init(THEFULLPATH."models/dao/build/conf/zyndio-conf.php");

// Add the generated 'classes' directory to the include path
set_include_path(THEFULLPATH."models/dao/build/classes" . PATH_SEPARATOR . get_include_path());

$feedURLList = array();
//$feedURLList[] = 'http://www.example.com/blog/';
define('FEEDURLLIST',serialize($feedURLList));
define('METAFBAPPID','');
define('ZERYSARTICLEFEED', '');
// RSSSITENAME moved to config/clientconstants.inc.php
// REGION moved to config/clientconstants.inc.php
// REGION_URL_PART moved to config/clientconstants.inc.php
// RFC_SITEMAP moved to config/configs/client.inc.php

/*************************************
	CLIENT VARIABLES THAT NEED UPDATING
**************************************/

// Client Related Data
require('configs/client.inc.php');

// Structured Data Markup
require('configs/structureddata.inc.php');

// Page Related Data
require('configs/pagedataconfig.inc.php');
require('dev/pagedatadev.inc.php');

// Page Widgets
require('dev/widget.inc.php');

// Header/Footer Data
require('dev/headerfooter.inc.php');
// #End Variables That Need Updating#

// Markup Scripts
require('markup.inc.php');

// Client Constants
require('clientconstants.inc.php');

// Backheader - Backfooter Data
require('backheaderfooter.inc.php');

// Admin Pages And Tooltips
require('tooltipsandadmin.inc.php');

// Admin Pages
require('adminlinks.inc.php');

// Bootstrap CSS Classes/Rules
require('bootstrap.inc.php');

// TinyMCE HTML Valid Tag/Attribute Elements
require('tinymce.inc.php');

$useragent=$_SERVER['HTTP_USER_AGENT'];
$is_mobile = false;

if(preg_match('/(android|bb\d+|meego).+mobile|avantgo|bada\/|blackberry|blazer|compal|elaine|fennec|hiptop|iemobile|ip(hone|od)|iris|kindle|lge |maemo|midp|mmp|netfront|opera m(ob|in)i|palm( os)?|phone|p(ixi|re)\/|plucker|pocket|psp|series(4|6)0|symbian|treo|up\.(browser|link)|vodafone|wap|windows (ce|phone)|xda|xiino/i',$useragent)||preg_match('/1207|6310|6590|3gso|4thp|50[1-6]i|770s|802s|a wa|abac|ac(er|oo|s\-)|ai(ko|rn)|al(av|ca|co)|amoi|an(ex|ny|yw)|aptu|ar(ch|go)|as(te|us)|attw|au(di|\-m|r |s )|avan|be(ck|ll|nq)|bi(lb|rd)|bl(ac|az)|br(e|v)w|bumb|bw\-(n|u)|c55\/|capi|ccwa|cdm\-|cell|chtm|cldc|cmd\-|co(mp|nd)|craw|da(it|ll|ng)|dbte|dc\-s|devi|dica|dmob|do(c|p)o|ds(12|\-d)|el(49|ai)|em(l2|ul)|er(ic|k0)|esl8|ez([4-7]0|os|wa|ze)|fetc|fly(\-|_)|g1 u|g560|gene|gf\-5|g\-mo|go(\.w|od)|gr(ad|un)|haie|hcit|hd\-(m|p|t)|hei\-|hi(pt|ta)|hp( i|ip)|hs\-c|ht(c(\-| |_|a|g|p|s|t)|tp)|hu(aw|tc)|i\-(20|go|ma)|i230|iac( |\-|\/)|ibro|idea|ig01|ikom|im1k|inno|ipaq|iris|ja(t|v)a|jbro|jemu|jigs|kddi|keji|kgt( |\/)|klon|kpt |kwc\-|kyo(c|k)|le(no|xi)|lg( g|\/(k|l|u)|50|54|\-[a-w])|libw|lynx|m1\-w|m3ga|m50\/|ma(te|ui|xo)|mc(01|21|ca)|m\-cr|me(rc|ri)|mi(o8|oa|ts)|mmef|mo(01|02|bi|de|do|t(\-| |o|v)|zz)|mt(50|p1|v )|mwbp|mywa|n10[0-2]|n20[2-3]|n30(0|2)|n50(0|2|5)|n7(0(0|1)|10)|ne((c|m)\-|on|tf|wf|wg|wt)|nok(6|i)|nzph|o2im|op(ti|wv)|oran|owg1|p800|pan(a|d|t)|pdxg|pg(13|\-([1-8]|c))|phil|pire|pl(ay|uc)|pn\-2|po(ck|rt|se)|prox|psio|pt\-g|qa\-a|qc(07|12|21|32|60|\-[2-7]|i\-)|qtek|r380|r600|raks|rim9|ro(ve|zo)|s55\/|sa(ge|ma|mm|ms|ny|va)|sc(01|h\-|oo|p\-)|sdk\/|se(c(\-|0|1)|47|mc|nd|ri)|sgh\-|shar|sie(\-|m)|sk\-0|sl(45|id)|sm(al|ar|b3|it|t5)|so(ft|ny)|sp(01|h\-|v\-|v )|sy(01|mb)|t2(18|50)|t6(00|10|18)|ta(gt|lk)|tcl\-|tdg\-|tel(i|m)|tim\-|t\-mo|to(pl|sh)|ts(70|m\-|m3|m5)|tx\-9|up(\.b|g1|si)|utst|v400|v750|veri|vi(rg|te)|vk(40|5[0-3]|\-v)|vm40|voda|vulc|vx(52|53|60|61|70|80|81|83|85|98)|w3c(\-| )|webc|whit|wi(g |nc|nw)|wmlb|wonu|x700|yas\-|your|zeto|zte\-/i',substr($useragent,0,4))) {
	$is_mobile = true;
}

define('USER_MOBILE',$is_mobile);
define('APIKEY',sha1("1g0B1zd0t34"));
date_default_timezone_set('America/Denver');
$ajaxWhiteList = array();
$apiWhiteList = array();
$pageWhiteList = array();

?>