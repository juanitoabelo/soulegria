<?php

class AdLinkAPIController extends YunkAPIController
{

	protected $click;

	public function doAPI() {
	
		$ad = Yunk::getModel('AdData');
		$adActivity = Yunk::getModel('AdActivityData');
		
		$adDetails = $ad->getInfoAll(Yunk::getGetVar('a'));
		
		$adActivity->addAdActivity($adDetails['AdID'],0,1,$_SERVER['REMOTE_ADDR']);
		
		$ad_url = $adDetails['AdLinkURL'];
		
		$ad_url = str_ireplace('&amp;', '&', $ad_url);
		
		$img_url = $adDetails['AdImageURL'];
		
		header('Location: '.$ad_url);
	
		/*switch (Yunk::getGetVar('pos')) {
			case '1':
				$ad_url = 'http://thefamilyhopeline.com/';
				$img_url = 'http://www.therapyinsider.com/img/adserve/banner2.jpg';
			break;
			case '2':
				$ad_url = 'http://www.therapyinsider.com/LandingPage/&lid=14';
				$img_url = 'http://www.therapyinsider.com/img/adserve/vert-1-test.png';
			break;
			case '3':
				$ad_url = 'http://www.therapyinsider.com/LandingPage/&lid=15';
				$img_url = 'http://www.therapyinsider.com/img/adserve/vert-3-test.png';
			break;
		}*/
		
		//echo "<html><head></head><body style=\"margin:0\" marginwidth=\"0\" marginheight=\"0\"><a target=\"_blank\" href=\"{$ad_url}\"><img src=\"{$img_url}\" border=\"0\"></a></body></html>";
		
	}
	
}

?>