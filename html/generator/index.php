<?php
	
// get core include files, this includes all classes and configuration needed to run
require_once("../../controllers/core/core.class.php");

// initialize objects
$page = Yunk::getModel('PageData');
$cat = Yunk::getModel('SearchCategoryData');
$region = Yunk::getModel('RegionData');
$searchListing = Yunk::getModel('SearchListingData');
$group = Yunk::getModel('SearchTopicGroupData');
$searchTopic = Yunk::getModel('SearchTopicData');
$feed = Yunk::getModel('FeedData');
$article = Yunk::getModel('SearchArticleData');

// initialize array to hold all sitemaps as well as iterator
$p = 0;

$urlList = array();

$urlList[$p] = array();

// home page - 1.0000 priority
$urlList[$p][] = array('loc' => THEFULLURL,'lastmod' => date('Y-m-d\TH:i:s+00:00'),'changefreq' => 'daily','priority' => '1.0000');

// geo pages - 0.9000 priority
$catList = $cat->getCategoriesByParent(1);

foreach ($catList as $myCat) {
	
	$urlList[$p][] = array('loc' => THEFULLURL.'g/'.$myCat['DomainKey'].'/','lastmod' => date('Y-m-d\TH:i:s+00:00'),'changefreq' => 'daily','priority' => '0.9000');
	
	// if (count($urlList[$p]) > 39999) {
	// 	$p++;
	// }
	
}

// geo states - 0.8667 priority
$catList = $cat->getCategoriesByParent(1);

$stateList = $region->getRegionStateList();

foreach ($catList as $myCat) {
	
	// do each state
	foreach ($stateList as $myRegion) {
		
		$urlList[$p][] = array('loc' => THEFULLURL.'g/'.$myCat['DomainKey'].'/'.$myRegion['DomainKey'].'/','lastmod' => date('Y-m-d\TH:i:s+00:00'),'changefreq' => 'daily','priority' => '0.8667');
		
		// if (count($urlList[$p]) > 39999) {
		// 	$p++;
		// }
		
	}
	
}

// geo cities - 0.8334 priority
foreach ($catList as $myCat) {
	
	// do each state
	foreach ($stateList as $myRegion) {
		
		$cityList = $region->getRegionListByState($myRegion['RegionState']);
		
		foreach ($cityList as $myCity) {
			
			if (strlen($myCity['RegionCity']) > 0 && $myCity['RegionCity'] != '') {
				
				$urlList[$p][] = array('loc' => THEFULLURL.'g/'.$myCat['DomainKey'].'/'.$myCity['DomainKey'].'/','lastmod' => date('Y-m-d\TH:i:s+00:00'),'changefreq' => 'daily','priority' => '0.8334');
		
				// if (count($urlList[$p]) > 39999) {
				// 	$p++;
				// }
				
			}
			
		}

	}
	
}

// get premium listings - 0.8000 priority

$premListings = $searchListing->getAllPremiumListings();

foreach ($premListings as $myListing) {
	
	$urlList[$p][] = array('loc' => $myListing['ListingURL'],'lastmod' => date('Y-m-d\TH:i:s+00:00'),'changefreq' => 'daily','priority' => '0.8000');

	// if (count($urlList[$p]) > 39999) {
	// 	$p++;
	// }
	
}

// get free listings - 0.7500 priority
$otherListings = $searchListing->getAllLandingFreeListings();

foreach ($otherListings as $myListing) {
	
	$urlList[$p][] = array('loc' => $myListing['ListingURL'],'lastmod' => date('Y-m-d\TH:i:s+00:00'),'changefreq' => 'daily','priority' => '0.7500');

	// if (count($urlList[$p]) > 39999) {
	// 	$p++;
	// }
	
}

// Other foundational pages - 0.7000 priority
$pageList = $page->getPagesByStatus('Active');

foreach ($pageList as $myPage) {
	
	if ($myPage['DomainKey'] != 'Front') {
		
		$tmpMod = strtotime($myPage['ModifiedDate']);
		
		$urlList[$p][] = array('loc' => THEFULLURL.'f/'.$myPage['DomainKey'].'/','lastmod' => date('Y-m-d\TH:i:s+00:00',$tmpMod),'changefreq' => 'daily','priority' => '0.7000');

		// if (count($urlList[$p]) > 39999) {
		// 	$p++;
		// }
		
	}
	
}

// Topic Group Pages - 0.6000 priority
$groupList = $group->searchGroup('');

foreach ($groupList as $myGroup) {
	
	$urlList[$p][] = array('loc' => THEFULLURL.'SearchTopicGroup/'.$myGroup['DomainKey'].'/','lastmod' => date('Y-m-d\TH:i:s+00:00'),'changefreq' => 'daily','priority' => '0.6000');

	// if (count($urlList[$p]) > 39999) {
	// 	$p++;
	// }
	
	// get topic pages 
	$topicList = $searchTopic->searchTopicByGroup($myGroup['TopicGroupID']);
	
	foreach ($topicList as $myTopic) {
		
		$domainKey = str_ireplace(' ', '-', $myTopic['TopicName']);
		
		$urlList[$p][] = array('loc' => THEFULLURL.'SearchResult/q/'.$domainKey.'/','lastmod' => date('Y-m-d\TH:i:s+00:00'),'changefreq' => 'daily','priority' => '0.6000');

		// if (count($urlList[$p]) > 39999) {
		// 	$p++;
		// }
		
	}
	
}

// Feed pages - 0.5000 priority
$feedList = $feed->getFeedList('Active');

foreach ($feedList as $myFeed) {
	
	$urlList[$p][] = array('loc' => THEFULLURL.'Feed/'.$myFeed['DomainKey'].'/','lastmod' => date('Y-m-d\TH:i:s+00:00'),'changefreq' => 'daily','priority' => '0.5000');

	// if (count($urlList[$p]) > 39999) {
	// 	$p++;
	// }
	
}

// Article pages - 0.4000 priority
$articleList = $article->getApprovedArticles();

foreach ($articleList as $myArticle) {
	
	$urlList[$p][] = array('loc' => THEFULLURL.'FeedItem/'.$myArticle['DomainKey'].'/','lastmod' => date('Y-m-d\TH:i:s+00:00'),'changefreq' => 'daily','priority' => '0.4000');

	// if (count($urlList[$p]) > 39999) {
	// 	$p++;
	// }
	
}





// New Way of getting the count of pages 
$initialSitemapPageCount = count($urlList[$p]) / 20000;
$urlListSiteMapFileCount = array();
if($initialSitemapPageCount > 0){

	for ($x = 0; $x <= $initialSitemapPageCount; $x++) {
		 //echo "The number is: $x <br>";
		 $urlListSiteMapFileCount[$x] = $x;
		$p++;
	  }
} // end of else



// do we have multiple pages ? if so main file is an index
if ($p > 0) {
	
	$tmpInnerCtr = 0;

	$xml = '<?xml version="1.0" encoding="UTF-8"?>
<?xml-stylesheet type="text/xsl" href="'.THEFULLURL.'generator/style/mods/sitemap.xsl"?>
<sitemapindex
      xmlns="http://www.sitemaps.org/schemas/sitemap/0.9"
      xmlns:xsi="http://www.w3.org/2001/XMLSchema-instance"
      xsi:schemaLocation="
            http://www.sitemaps.org/schemas/sitemap/0.9
            http://www.sitemaps.org/schemas/sitemap/0.9/siteindex.xsd">
            ';
        
			// First Loop according to the number of XML File to generate
			foreach ($urlListSiteMapFileCount as $uKey => $uVal) {
				
				$tmp = $uKey + 1;
				
				$tmpFileName = 'sitemap'.$tmp.'.xml';
				$tmpLastMod = date('Y-m-d\TH:i:s+00:00');
				$pageCount = 0;
				$totalPageLinks = 0;


					// create each page now : 2nd Loop
					foreach ($urlList[$uKey] as $myURL) {
						$totalPageLinks++;
						if($pageCount < 20000){
							$pageCount++;

							if($pageCount==1){
								// Start of generating the inner sitemap files like sitemap1.xml and on
								$xmlTmp = '<?xml version="1.0" encoding="UTF-8"?>
								<?xml-stylesheet type="text/xsl" href="'.THEFULLURL.'generator/style/mods/sitemap.xsl"?>
								<urlset
									xmlns="http://www.sitemaps.org/schemas/sitemap/0.9"
									xmlns:xsi="http://www.w3.org/2001/XMLSchema-instance"
									xmlns:xhtml="http://www.w3.org/1999/xhtml"
									xsi:schemaLocation="
											http://www.sitemaps.org/schemas/sitemap/0.9
											http://www.sitemaps.org/schemas/sitemap/0.9/sitemap.xsd">';
							}
							
							// List all 20000 page links on the sitemap
							$xmlTmp .= '<url>
											<loc>'.$myURL['loc'].'</loc>
											<lastmod>'.$myURL['lastmod'].'</lastmod>
											<changefreq>'.$myURL['changefreq'].'</changefreq>
											<priority>'.$myURL['priority'].'</priority>
										</url>
										';

							// Reset the content of xmlTemp
							if( $pageCount == 20000 || count($urlList[$uKey]) == $totalPageLinks ){	
								$xmlTmp .= '</urlset>';
								$tmpInnerCtr++;
								$tmpInnerFileName = 'sitemap'.$tmpInnerCtr.'.xml';
								$fp = fopen('../sitemaps/'.$tmpInnerFileName, 'wb');
								fwrite($fp, $xmlTmp);
								fclose($fp);
								chmod('../sitemaps/'.$tmpInnerFileName, 0777);  //changed to add the zero
								// End of generating the inner sitemap files like sitemap1.xml and on
								$xmlTmp = "";	
								$pageCount = 0;
								//break;
							}
						} // end of the First If condition

					} // End of 2nd Loop

							
					// Listing the numbers of sitemap on the main sitemap.xml
					$xml .= '<sitemap>
								<loc>'.THEFULLURL.'sitemaps/'.$tmpFileName.'</loc>
								<lastmod>'.$tmpLastMod.'</lastmod>
							</sitemap>
							';   
			} // end of First Loop
	
    
    $xml .= '</sitemapindex>';
    
    $fp = fopen('../sitemap.xml', 'wb');
	fwrite($fp, $xml);
	fclose($fp);
	chmod('../sitemap.xml', 0777);  //changed to add the zero
} else {
	
	$xml = '<?xml version="1.0" encoding="UTF-8"?>
<?xml-stylesheet type="text/xsl" href="'.THEFULLURL.'generator/style/mods/sitemap.xsl"?>
<urlset
      xmlns="http://www.sitemaps.org/schemas/sitemap/0.9"
      xmlns:xsi="http://www.w3.org/2001/XMLSchema-instance"
      xmlns:xhtml="http://www.w3.org/1999/xhtml"
      xsi:schemaLocation="
            http://www.sitemaps.org/schemas/sitemap/0.9
            http://www.sitemaps.org/schemas/sitemap/0.9/sitemap.xsd">
            ';
	
	// create each page now
	foreach ($urlList[0] as $myURL) {
		
		$xml .= '<url>
					<loc>'.$myURL['loc'].'</loc>
					<lastmod>'.$myURL['lastmod'].'</lastmod>
					<changefreq>'.$myURL['changefreq'].'</changefreq>
					<priority>'.$myURL['priority'].'</priority>
				</url>
				';
		
	}
	
	$xml .= '</urlset>';
	
	$fp = fopen('../sitemap.xml', 'wb');
	fwrite($fp, $xml);
	fclose($fp);
	
}

echo '<div>success</div><div><a href="../sitemap.xml">View Sitemap</a></div><div><a href="/protected/dashboard/">Back to Dashboard</a></div>';
?>