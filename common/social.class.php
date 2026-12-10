<?php
class Social{
	public function getFacebookKeys(){
		$facebookKeys = array();
		$facebookKeys['appId'] ='432664356822514';
		$facebookKeys['channelUrl'] = '//www.therapyinsider.com/channel.html';
		return $facebookKeys;
	}
	public function getTwitterkeys(){
		$twitterKeys = array();
		$twitterKeys['key'] = "TyFZ9aVitddr1wSJkBTA";
		$twitterKeys['secret'] = "3CLnalWoRnNgVkTEJYg8RENtqM87tnhLc5592t01M";
		return $twitterKeys;
	}
	public function getYoutubeDeveloperKey(){
		return 'AI39si73BKJXGq9Eo-8o1N0mngZW_s8eniuf_Ve0lD5dHk6iYm7nkooO7czGJyaHBIul1n3-N7NjHbiVizKMDmkz4Spi_bggtA';
	}
	public function uploadStatus($status, $code = null, $videoId = null){
	    switch ($status) {
	        case $status < 400:
	            echo  'Success ! Entry created (id: '. $videoId .
	                  ') <a href="#" onclick=" ytVideoApp.checkUploadDetails(\''.
	                  $videoId .'\'); ">(check details)</a>';
	            break;
	        default:
	            echo 'There seems to have been an error: '. $code .
	                 '<a href="#" onclick=" ytVideoApp.checkUploadDetails(\''.
	                 $videoId . '\'); ">(check details)</a>';
	    }
	}
	 /**
	 * Helper function to check whether a session token has been set
	 *
	 * @return boolean Returns true if a session token has been set
	 */
	public function authenticated()
	{
	    if (isset($_SESSION['sessionToken'])) {
	        return true;
	    }
	}
		public /**
	 * Helper function to print a list of authenticated actions for a user.
	 */
	function printAuthenticatedActions(){
	  
	   return '<div id="actions">
	        <ul>
	       
	        <li>
	        
	        <script type="text/javascript">
	        $(window).load(function() { 
				ytVideoApp.prepareUploadForm();
			});
	        
	        </script>
	        <div id="syndicatedUploadDiv"></div><div id="syndicatedUploadStatusDiv">
	        </div></li>
	        
	        </ul></div>';
	}
}
?>