<?php

class ChangePassPageController extends YunkPageController 
{
	
	/* Page specific code */
	public function makePage() {
		
		
		if (Yunk::getRequestVar('pass1') != NOTSET) {
			
			$user = Yunk::getModel('UserData');
			
			$testp = $user->getInfo('MyPassword',Yunk::getRequestVar('ui'));
			
			if ($testp == Yunk::getRequestVar('sp')) {
				$user->doChangePassword(Yunk::getRequestVar('ui'),Yunk::getRequestVar('pass1'));
				$this->arguments['viewstuff'] = "
					<p class='reset fntsz17 fntwgt5 mgt15'><i class='success'>Your password has been reset!</i></p>
					<p class='reset fntsz16'>Go to <a class='fntwgt5' href='/login/'><i class='primary'>Login</i></a> screen.</p>
				";
			} else {
				$this->arguments['viewstuff'] = "
				<p class='reset fntsz17 fntwgt5 danger mgt15 mgb5'>
					<i class='danger'>Oops, there has been an error..</i> <i class='fad fa-sad-tear'></i><br />Please contact support for help.
				</p>
				<p class='reset fntsz17 fntwgt5'>
					<a class='danger' href='tel:".OUR_COMPANY_PHONE_LINK."'><i class='far fa-life-ring danger top1'></i> ".OUR_COMPANY_PHONE."</a>
				</p>
				";
			}
			
		} elseif (Yunk::getRequestVar('ui') != NOTSET) {
			$this->arguments['ui'] = Yunk::getRequestVar('ui');
			$this->arguments['sp'] = Yunk::getRequestVar('sp');
			$this->arguments['viewstuff'] = "
			<div class='form-group'>
				<label class='control-label' for='pass1'></label>
				<input class='form-control' id='pass1' name='pass1' type='password' placeholder='New Password' value='' required />
			</div>
			<div class='form-group'>
				<button class='btn btn-primary btn-block' type='submit'>Reset</button>
			</div>
			";
		} else {
			$this->arguments['viewstuff'] = "
			<p class='reset fntsz17 fntwgt5 danger mgt15 mgb5'>
				<i class='danger'>Oops, there has been an error..</i> <i class='fad fa-sad-tear'></i><br />Please contact support for help.
			</p>
			<p class='reset fntsz17 fntwgt5'>
				<a class='danger' href='tel:".OUR_COMPANY_PHONE_LINK."'><i class='far fa-life-ring danger top1'></i> ".OUR_COMPANY_PHONE."</a>
			</p>
			";
		}
		
		$this->arguments['title_append'] = 'Change Password for '.OUR_COMPANY_PLATFORM.' Admin | '.RFC_CO_NAME;
		
		// set template
		$this->template = '/core/front/bodychangepass.tpl';
		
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