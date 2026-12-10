<?php

class RecoverPassPageController extends YunkPageController 
{
	
	/* Page specific code */
	public function makePage() {
		
		
		if (Yunk::getRequestVar('set_email') != NOTSET) {
			$user = Yunk::getModel('UserData');
			
			$user->sendChangePasswordLink(Yunk::getRequestVar('set_email'));
			
			$this->arguments['viewstuff'] = "
			<div class='border rounded shadow mgt20'>
				<p class='reset'><i>An Email has been sent to <span class='primary'>".Yunk::getRequestVar('set_email')."</span>.</i></p>
				<p class='reset mgb0'><i>Check your <span class='fntwgt5'>Spam Folder</span> if you don't see it in your inbox. Subject line will read, <span class='fntwgt5'>\"".RFC_CO_NAME." Password Recovery\".</span></i></p>
			</div>
			";
		} else {
			$this->arguments['viewstuff'] = "
			<div class='form-group'>
				<label class='control-label' for='set_email'></label>
				<input class='form-control' id='set_email' name='set_email' type='email' placeholder='Email Address' required />
			</div>
			<div class='form-group'>
				<button class='btn btn-primary btn-block' type='submit'>Reset</button>
			</div>
			";
		}
		
		$this->arguments['title_append'] = 'Recover Password to '.OUR_COMPANY_PLATFORM.' Admin | '.RFC_CO_NAME;
		
		// set template
		$this->template = '/core/front/bodyrecoverpass.tpl';
		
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