<?php

class EmailResponderPageController extends YunkPageController 
{
	
	public $permission = 'emailresponderpage';
	
	/* Page specific code */
	public function makePage() {
		
		// now we assign smarty variables
		$this->arguments['pagename'] = 'Email Responder System'; // name of current page
		$this->arguments['emailactive'] = '_active'; // active nav item

		// set template
		$this->template = '/core/back/bodyemailresponder.tpl';
		
	}	
	
	public function makeJS() {
	
		$tempHash = time();

		// here we set any javascript specific to this page - this javascript interacts with our ajax components
		$headJS = "
					$(window).load(function() { 
						jQuery.fx.off = true;
					});
					
					
					function addEmail() {
						var formdata = $('#AddAEmailForm').serialize();
						formdata = formdata+'&TheHash={$tempHash}&key=".APIKEY."&token=".Yunk::getSessionVar('YunkToken')."';
						
						var tempsection = '<div align=center><br><br><br><br><br><br><img src=\"".THEFULLURL."img/f-loading.gif\" /><br><br><br><br><br><br></div>';
		
						$('#submit-wrapper').html(tempsection);
						
						$.ajax({
							type: 'POST',
							url: '".THEFULLURL."ajax/EmailResponder/',
							data: formdata,
							timeout: 20000000,
							error: function (XMLHttpRequest, textStatus, errorThrown) {},
							success: function (data) {
								
								if (data == 0) {
									
									var tempsection = '<input class=\"button\" value=\"Submit\" id=\"rush\" name=\"continue\" type=\"submit\" ><br />';
		
									$('#submit-wrapper').html(tempsection);
									
								} else {
									
									viewEmail(data);
									
								}
								
							}
						});
						
						return false;
					}
					
					function viewEmail(emailID) {
						
						var formdata = 'Action=view&EmailResponderID='+emailID+'&TheHash={$tempHash}&key=".APIKEY."&token=".$_SESSION['YunkToken']."';
						
						var tempsection = '<div align=center><br><br><br><br><br><br><img src=\"".THEFULLURL."img/f-loading.gif\" /><br><br><br><br><br><br></div>';
						
						$('#outer_content').html(tempsection);
						
						$.ajax({
							type: 'POST',
							url: '".THEFULLURL."ajax/EmailResponder/',
							data: formdata,
							timeout: 20000000,
							error: function (XMLHttpRequest, textStatus, errorThrown) {},
							success: function (data) {
								$('#outer_content').html(data);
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