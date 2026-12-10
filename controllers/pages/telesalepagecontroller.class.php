<?php

class TelesalePageController extends YunkPageController 
{
	
	public $permission = 'telesalepage';
	
	/* Page specific code */
	public function makePage() {
	
		// create objects
		$campaign = Yunk::getModel('CampaignData');
		$publisher = Yunk::getModel('PublisherData');
		
		// get campaign list
		$campaignList = $campaign->getCampaignList();
		
		// get publisher list
		$publisherList = $publisher->getPublisherList();
		
		// now we assign smarty variables
		$this->arguments['pagename'] = 'Telesale'; // name of current page
		$this->arguments['telesaleactive'] = '_active'; // active nav item
		$this->arguments['campaignList'] = $campaignList;
		$this->arguments['publisherList'] = $publisherList;
		$this->arguments['IPAddress'] = $_SERVER['REMOTE_ADDR'];
		$this->arguments['SubID'] = Yunk::getSessionUserVar('FirstName').' '.Yunk::getSessionUserVar('LastName');

		// set template
		$this->template = 'bodytelesale.tpl';
		
	}
	
	public function makeJS() {
	
		$tempHash = time();

		// here we set any javascript specific to this page - this javascript interacts with our ajax components
		$headJS = "
			$(window).load(function() { 
				jQuery.fx.off = true;
			});
			
			function addClient() {
				var formdata = $('#AddForm').serialize();
				formdata = formdata+'&TheHash={$tempHash}&apikey=".APIKEY."&token=".Yunk::getSessionVar('YunkToken')."';
				
				var tempsection = '<div align=center><br><br><br><br><br><br><img src=\"".THEFULLURL."img/f-loading.gif\" /><br><br><br><br><br><br></div>';

				$('#load_btn').html(tempsection);
				
				$.ajax({
					type: 'POST',
					url: '".THEFULLURL."api/newclientsimple/',
					data: formdata,
					timeout: 20000000,
					error: function (XMLHttpRequest, textStatus, errorThrown) {},
					success: function (data) {
						//showData = decode64(data);
						
						//parse_str(showData,myArr);
						
						alert(data);
						
						var tempsection = '<input class=\"button\" value=\"Submit\" id=\"rush\" name=\"continue\" type=\"submit\" ><br />';

						$('#load_btn').html(tempsection);
					}
				});
				
				return false;
			}

			";
		

		// pack the javascript 
		$packer = Yunk::getObject('JavaScriptPacker',array($headJS, 62, true, false));

		$packed = $packer->pack();
		
		$headJS = $packed;
		
		$this->arguments['headJS'] = $headJS;
		
	}

}

?>