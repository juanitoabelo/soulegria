<?php

class NewTestimonialAPIController extends YunkAPIController
{

	private function doReturn($queryString) {
		
		// set up a list of fields that should 
		// never be returned for security reasons
		$doNotReturn = array();
		$doNotReturn[] = 'CardNum';
		
		foreach (Yunk::getPost() as $pKey => $pVal) {
			if (!in_array($pKey, $doNotReturn)) {
				$pKey = urlencode($pKey);
				$pVal = urlencode($pVal);
				$queryString .= "&{$pKey}={$pVal}";	
			}
		}
		$queryString = base64_encode($queryString);
		
		$returnURL = Yunk::getRequestVar('ReturnURL');
		
		header('Location: '.$returnURL);
		
		die();
		
	}

	public function doAPI() {
		
		// create needed objects
		$testimonial = Yunk::getModel('SearchListingTestimonialData');
		$myDate = Yunk::getObject('Date');
		
		/*****************************************
		******Preliminary Validation**************
		*****************************************/
		
		$date = $myDate->formatFromString(FMT_DATEMYSQL,"Now");
		
		$testimonial->add(Yunk::getPostVar('SearchListingID'),Yunk::getPostVar('Subject'),Yunk::getPostVar('Testimonial'),$date);
			
		$queryString = 'ListingID='.Yunk::getPostVar('SearchListingID').'&MyResult=Success&MyResultDesc=Success';
		$this->doReturn($queryString);
		
	}
	
}

?>