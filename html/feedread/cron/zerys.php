<?php
// Start counting time for the page load
$starttime = explode(' ', microtime());
$starttime = $starttime[1] + $starttime[0];

// Include SimplePie
// Located in the parent directory
include_once('../autoloader.php');
include_once('../idn/idna_convert.class.php');
require '../../../controllers/core/core.class.php';

$articleInsertMax = 19;
$insertCount = 0;

$myDate = new Date();

//$feed->force_fsockopen(true);

$feedURL = ZERYSARTICLEFEED;




// Create a new instance of the SimplePie object
$feed = new SimplePie();

// Strip slashes if magic quotes is enabled (which automatically escapes certain characters)
if (function_exists('get_magic_quotes_gpc') && get_magic_quotes_gpc())
{
	$feedURL = stripslashes($feedURL);
}

// Use the URL that was passed to the page in SimplePie
$feed->set_feed_url($feedURL);
$feed->enable_order_by_date(false);

// Initialize the whole SimplePie object.  Read the feed, process it, parse it, cache it, and
// all that other good stuff.  The feed's information will not be available to SimplePie before
// this is called.
$success = $feed->init();

// We'll make sure that the right content type and character encoding gets set automatically.
// This function will grab the proper character encoding, as well as set the content type to text/html.
$feed->handle_content_type();

// When we end our PHP block, we want to make sure our DOCTYPE is on the top line to make
// sure that the browser snaps into Standards Mode.

// Check to see if there are more than zero errors (i.e. if there are any errors at all)
if ($feed->error())
{
	// If so, start a <div> element with a classname so we can style it.
	echo '<div class="sp_errors">' . "\r\n";

		// ... and display it.
		echo '<p>' . htmlspecialchars($feed->error()) . "</p>\r\n";

	// Close the <div> element we opened.
	echo '</div>' . "\r\n";
	die();
}
if ($success) {
	foreach($feed->get_items() as $item) {
		if ($item->get_description() && $item->get_title() && $item->get_date('j M Y, g:i a')) {
			
			$content = $item->get_description();
			
			$articleDetails = array(
				'ArticleText' => $content,
				'ArticleTitle' => $item->get_title(),
				'PostDate' => $item->get_date('Y-m-d H:i:s')
			);
			
			//$canon = '<link rel="canonical" href="'.$item->get_permalink().'" />';
			$domainKey = $item->get_title();
			$domainKey = str_ireplace('&amp;', '', $domainKey);
			$domainKey = str_ireplace('&nbsp;', '', $domainKey);
			$domainKey = str_ireplace('&', '', $domainKey);
			$domainKey = str_ireplace('/', '', $domainKey);
			$domainKey = str_ireplace('\\', '', $domainKey);
			$domainKey = str_ireplace('|', '', $domainKey);
			$domainKey = str_ireplace('.', '', $domainKey);
			$domainKey = str_ireplace(',', '', $domainKey);
			$domainKey = str_ireplace(' ', '-', $domainKey);
			$domainKey = str_ireplace('--', '-', $domainKey);
			$domainKey = str_ireplace('?', '', $domainKey);
			$domainKey = str_ireplace(':', '', $domainKey);
			$domainKey = str_ireplace("'", '', $domainKey);
			$domainKey = str_ireplace('"', '', $domainKey);
			$domainKey = str_ireplace('(', '', $domainKey);
			$domainKey = str_ireplace(')', '', $domainKey);
			$domainKey = str_ireplace(';', '', $domainKey);
			$domainKey = str_ireplace('`', '', $domainKey);
			$domainKey = str_ireplace('*', '', $domainKey);
			$domainKey = str_ireplace('â', '', $domainKey);
			$domainKey = str_ireplace('‘', '', $domainKey);
			$domainKey = str_ireplace('’', '', $domainKey);
			
			$articleDetails['DomainKey'] = $domainKey;
			
			// check to see if article has already been loaded
			$row = TblsearcharticlesQuery::create()
				->filterByDomainKey($domainKey)
				->setFormatter('PropelArrayFormatter')
				->findOne();
				
			$sa = Yunk::getModel('SearchArticleData');
			$guid = $item->data['child']['']['guid'][0]['data'];
			
			if (!$guid) {
				continue;
			}
				
			$check = $sa->checkArticleByGUID($guid);
			
			if (!$row && !$check) {
				// if not then load it
				$mysqlNow = $myDate->formatFromString(FMT_DATEMYSQL,'now');
	
				$Tblsearcharticles = new Tblsearcharticles();
					$Tblsearcharticles->setArticleTitle(map_entities($articleDetails['ArticleTitle']));
					$Tblsearcharticles->setArticleText($articleDetails['ArticleText']);
					$Tblsearcharticles->setSearchListingID(0);
					$Tblsearcharticles->setUserID(0);
					$Tblsearcharticles->setDomainKey($domainKey);
					$Tblsearcharticles->setPostDate($mysqlNow);
					$Tblsearcharticles->setIsApproved(0);
					$Tblsearcharticles->setIsRejected(0);
					$Tblsearcharticles->setGUID(trim($guid));
					$Tblsearcharticles->save();
			
				
				//var_dump($articleDetails);
				echo $domainKey.'<br /><br />';
			}
			
			
			
		}
	}
}


	
?>
	