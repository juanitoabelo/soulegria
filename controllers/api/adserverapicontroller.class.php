<?php

class AdServerAPIController extends YunkAPIController
{

	protected $click;

	public function doAPI() {
	
		$ad = Yunk::getModel('AdData');
		$adRegion = Yunk::getModel('AdRegionData');
		$adCategory = Yunk::getModel('AdCategoryData');
		$adActivity = Yunk::getModel('AdActivityData');
		
		$cat = Yunk::getRequestVar('cat');
		$reg = Yunk::getRequestVar('reg');
		
		if ($cat != NOTSET && $cat != 0 && $cat != 'auto') {
			
			if ($reg != NOTSET && $reg != 0 && $reg != 'auto') {
				$adDetails = $adCategory->pickAdWithRegion($cat,$reg,Yunk::getGetVar('pos'),0);
			} else {
				$adDetails = $adCategory->pickAd($cat,Yunk::getGetVar('pos'),0);
			}
			
			if (!$adDetails) {
				$adDetails = $ad->pickAd(Yunk::getGetVar('pos'),false);
			}
			
		} else if ($reg != NOTSET && $reg != 0 && $reg != 'auto') {
		
			$adDetails = $adRegion->pickAd($reg,Yunk::getGetVar('pos'),0);
		
			if (!$adDetails) {
				$adDetails = $ad->pickAd(Yunk::getGetVar('pos'),false);
			}
			
		} else {
		
			$adDetails = $ad->pickAd(Yunk::getGetVar('pos'),false);
			
		}
		
		$adActivity->addAdActivity($adDetails['AdID'],1,0,$_SERVER['REMOTE_ADDR']);
		
		$ad_url = "http://www.therapyinsider.com/api/AdLink/&a=".$adDetails['AdID'];
		$img_url = $adDetails['AdImageURL'];
		
		echo "<html><head></head><body style=\"margin:0\" marginwidth=\"0\" marginheight=\"0\"><a target=\"_blank\" href=\"{$ad_url}\"><img src=\"{$img_url}\" border=\"0\"></a></body></html>";
		
	}
	
}

?>