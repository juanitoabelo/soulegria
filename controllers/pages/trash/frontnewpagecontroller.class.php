<?php

class FrontNewPageController extends YunkPageController 
{
	
	/* Page specific code */
	public function makePage() {
	
		if ($_SERVER['REQUEST_URI'] == '/Front/') {
			header("HTTP/1.1 301 Moved Permanently"); 
			header("Location: ".THEFULLURL); 
			die();
		}
	
		// create needed objects
		$feedListing = Yunk::getModel('FeedListingData');
		$testimonial = Yunk::getModel('SearchListingTestimonialData');
		
		// get main content
		$featuredList = $feedListing->getListByFeed(1,9,0);
		
		// 2 feed items
		$column1Top = array();
		
		// 2 feed items
		$column2Top = array();
		
		// 1 feed item
		$column3Top = array();
		
		// 1 feed item
		$column1Bottom = array();
		
		// 2 feed items
		$column2Bottom = array();
		
		// 1 feed item
		$column3Bottom = array();
		
		// parse content into columns
		foreach ($featuredList as $myFeat) {
			if (!isset($column1Top[0])) {
				$column1Top[0] = $myFeat;
			} elseif (!isset($column1Top[1])) {
				$column1Top[1] = $myFeat;
			} elseif (!isset($column2Top[0])) {
				$column2Top[0] = $myFeat;
			} elseif (!isset($column2Top[1])) {
				$column2Top[1] = $myFeat;
			} elseif (!isset($column3Top[0])) {
				$column3Top[0] = $myFeat;
			} elseif (!isset($column1Bottom[0])) {
				$column1Bottom[0] = $myFeat;
			} elseif (!isset($column2Bottom[0])) {
				$column2Bottom[0] = $myFeat;
			} elseif (!isset($column2Bottom[1])) {
				$column2Bottom[1] = $myFeat;
			} elseif (!isset($column3Bottom[0])) {
				$column3Bottom[0] = $myFeat;
			}
		}
		
		// most recent two hero feed items
		$hero = $feedListing->getListByFeed(9,2,0);
		
		// most recent 3 testimonials
		$testimonial = $testimonial->getLast3Testimonials();
		
		$this->arguments['column1Top'] = $column1Top;
		$this->arguments['column2Top'] = $column2Top;
		$this->arguments['column3Top'] = $column3Top;
		
		$this->arguments['column1Bottom'] = $column1Bottom;
		$this->arguments['column2Bottom'] = $column2Bottom;
		$this->arguments['column3Bottom'] = $column3Bottom;
		
		$this->arguments['hero'] = $hero;
		
		$this->arguments['testimonial'] = $testimonial;
		
		$this->arguments['title_append'] = 'Therapeutic Schools &amp; Programs For Troubled Teens | Young Adults';
		
		$this->arguments['meta_key'] = 'therapeutic schools, therapeutic programs, troubled teens, young adults';
		$this->arguments['meta_desc'] = 'Therapeutic schools and programs for troubled teens and struggling young adults; therapeutic boarding schools, wilderness therapy programs, residential treatment centers, substance abuse treatment, drug rehabs, transitional living, sober homes, and aftercare recovery';
		
		$this->template = 'bodyfrontnew.tpl';
		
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