<?php

class LoginPageController extends YunkPageController
{

	/* Page specific code */
	public function makePage() {

		// process login
		if (Yunk::getGetVar('logout') == NOTSET) {

			if (Yunk::getSessionUserVar('UserID') != NOTSET) {

				if (Yunk::$login->getHasAccess('dashboardpage')) {
					header("Location: ".DASHPAGE);
				} elseif (Yunk::$login->getHasAccess('clientpage')) {
					header("Location: ".CLIENTPAGE);
				} elseif (Yunk::$login->getHasAccess('reportpage')) {
					header("Location: ".REPORTPAGE);
				} elseif (Yunk::$login->getHasAccess('productpage')) {
					header("Location: ".PRODUCTPAGE);
				} elseif (Yunk::$login->getHasAccess('merchantpage')) {
					header("Location: ".MERCHANTPAGE);
				} elseif (Yunk::$login->getHasAccess('userpage')) {
					header("Location: ".USERPAGE);
				} elseif (Yunk::$login->getHasAccess('publisherpage')) {
					header("Location: ".PUBLISHERPAGE);
				} elseif (Yunk::$login->getHasAccess('telesalepage')) {
					header("Location: ".TELESALEPAGE);
				} elseif (Yunk::$login->getHasAccess('searchadminpage')) {
					header("Location: ".SEARCHADMINPAGE);
				} elseif (Yunk::$login->getHasAccess('leadpage')) {
					header("Location: ".LEADPAGE);
				} elseif (Yunk::$login->getHasAccess('contentpage')) {
					header("Location: ".CONTENTPAGE);
				} elseif (Yunk::$login->getHasAccess('searchprofilepage')) {
					header("Location: ".SEARCHPROFILEPAGE);
				} else {
					//var_dump($_SESSION);
					die('Forbidden');
				}
				die();

			} else {

				if (isset($_SESSION)) {
					session_destroy();
				}
			}
		}

		$this->arguments['title_append'] = 'Login to '.OUR_COMPANY_PLATFORM.' Admin | '.RFC_CO_NAME;

		// set template
		$this->template = 'core/front/bodylogin.tpl';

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