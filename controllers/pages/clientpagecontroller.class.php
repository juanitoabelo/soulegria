<?php	 	

class ClientPageController extends YunkPageController 
{
	
	public $permission = 'clientpage';
	
	/* Page specific code */
	public function makePage() {
		
		// create needed objects
		$product = Yunk::getModel('ProductData');
		$company = Yunk::getModel('CompanyData');
		
		$productList = $product->getProductList();
		$companyList = $company->getCompanyList();
		
		// now we assign smarty variables
		$this->arguments['pagename'] = 'Clients'; 
		$this->arguments['clientactive'] = '_active'; // active nav item
		$this->arguments['productList'] = $productList;
		$this->arguments['companyList'] = $companyList;
	
		// set template
		$this->template = '/core/back/bodyclient.tpl';
		
	}
	
	public function makeJS() {
	
		$tempHash = time();
		
		if (Yunk::getGetVar('LVC') != NOTSET) {
			$extraJavascript = "
			viewClient(".Yunk::getGetVar('LVC').");
			";
		}
		
		$extraJS = '';
		if (Yunk::getRequestVar('back') == 1) {
			$extraJS = 'doHelper("BackForm","Back","main_view",1,"",1);';
		}

		// here we set any javascript specific to this page - this javascript interacts with our ajax components
		$headJS = "
					$(window).load(function() { 
						jQuery.fx.off = true;
						
						{$extraJavascript}
						{$extraJS}
					});
					
					function doChargeback(formID,ajaxName) {
						var formdata = $('#'+formID).serialize();
						formdata = formdata+'&TheHash={$tempHash}&key=".APIKEY."&token=".Yunk::getSessionVar('YunkToken')."';
						
						var tempsection = '<div align=center><br><br><br><br><br><br><img style=\"width:120px;\" src=\"".THEFULLURL."img/f-loading.gif\" /><br><br><br><br><br><br></div>';
						$('#ClientInvoiceList').html(tempsection);
						$.ajax({
							type: 'POST',
							url: '".THEFULLURL."ajax/'+ajaxName+'/',
							data: formdata,
							timeout: 20000000,
							error: function (XMLHttpRequest, textStatus, errorThrown) {},
							success: function (data) {
								var n = noty({text: 'success',type: 'success',timeout: 3000,}); 
								// loading the client details
								doHelper('ViewClient','client','main_view',1,'',0);
							}
						});
						return false;
					
					}
					
					function doRefund(formID,clientID) {
						var formdata = $('#'+formID).serialize();
						formdata = formdata+'&TheHash={$tempHash}&key=".APIKEY."&token=".Yunk::getSessionVar('YunkToken')."';
		
						var tempsection = '<div align=center><br><br><br><br><br><br><img style=\"width:120px;\" src=\"".THEFULLURL."img/f-loading.gif\" /><br><br><br><br><br><br></div>';
						$('#ClientInvoiceList').html(tempsection);
						
						$.ajax({
							type: 'POST',
							url: '".THEFULLURL."ajax/DoRefund/',
							data: formdata,
							timeout: 20000000,
							error: function (XMLHttpRequest, textStatus, errorThrown) {},
							success: function (data) {
								alert(data);
								// loading the client details
								doHelper('ViewClient','client','main_view',1,'',0);
							}
						});
						return false;
					}
					
					function doVoid(formID,clientID) {
						var formdata = $('#'+formID).serialize();
						formdata = formdata+'&TheHash={$tempHash}&key=".APIKEY."&token=".Yunk::getSessionVar('YunkToken')."';
						
						$.ajax({
							type: 'POST',
							url: '".THEFULLURL."ajax/DoVoid/',
							data: formdata,
							timeout: 20000000,
							error: function (XMLHttpRequest, textStatus, errorThrown) {},
							success: function (data) {
								if (data != 'Approved') {
									doRefund(formID,clientID);
								} else {
									alert(data);
									// loading the client details
									doHelper('ViewClient','client','main_view',1,'',0);
								}
							}
						});
						return false;
					}
					
					function addClient() {
						var formdata = $('#AddAClientForm').serialize();
						formdata = formdata+'&TheHash={$tempHash}&apikey=".APIKEY."&token=".Yunk::getSessionVar('YunkToken')."';
						
						var tempsection = '<div align=center><br><br><br><br><br><br><img style=\"width:120px;\" src=\"".THEFULLURL."img/f-loading.gif\" /><br><br><br><br><br><br></div>';
		
						$('#submit-wrapper').html(tempsection);
						
						$.ajax({
							type: 'POST',
							url: '".THEFULLURL."api/NewClientSimple/',
							data: formdata,
							timeout: 20000000,
							error: function (XMLHttpRequest, textStatus, errorThrown) {},
							success: function (data) {
								
								var dataArray = data.split('-');
								
								if (dataArray[0] == 0) {
									alert(dataArray[2]);
									
									var tempsection = '<input class=\"button\" value=\"Submit\" id=\"rush\" name=\"continue\" type=\"submit\" ><br />';
		
									$('#submit-wrapper').html(tempsection);
									
								} else {
									
									viewClient(dataArray[0]);
									
								}
								
							}
						});
						
						return false;
					}
					
					function viewClient(clientID) {
						
						var formdata = 'Action=view&ClientID='+clientID+'&TheHash={$tempHash}&key=".APIKEY."&token=".$_SESSION['YunkToken']."';
						
						var tempsection = '<div align=center><br><br><br><br><br><br><img style=\"width:120px;\" src=\"".THEFULLURL."img/f-loading.gif\" /><br><br><br><br><br><br></div>';
						
						$('#outer_content').html(tempsection);
						
						$.ajax({
							type: 'POST',
							url: '".THEFULLURL."ajax/Client/',
							data: formdata,
							timeout: 20000000,
							error: function (XMLHttpRequest, textStatus, errorThrown) {},
							success: function (data) {
								$('#outer_content').html(data);
								
								$('#ReminderDate').datepicker({ dateFormat: 'MM d, yy' });
							}
						});
						return false;
					}
					
					function doClientHelper(formID,ajaxName,viewDiv,isView,showID,isPage) {
						var formdata = $('#'+formID).serialize();
						formdata = formdata+'&TheHash={$tempHash}&key=".APIKEY."&token=".$_SESSION['YunkToken']."';
						
						var tempsection = '<div align=center><br><br><br><br><br><br><img style=\"width:120px;\" src=\"".THEFULLURL."img/f-loading.gif\" /><br><br><br><br><br><br></div>';
						if (isView) {
							$('#'+viewDiv).html(tempsection);
						}
						$.ajax({
							type: 'POST',
							url: '".THEFULLURL."ajax/'+ajaxName+'/',
							data: formdata,
							timeout: 20000000,
							error: function (XMLHttpRequest, textStatus, errorThrown) {},
							success: function (data) {
								if (isView) {
									(showID != '') ? $('#'+viewDiv).html('<div id=\''+showID+'\'>'+$(data).find('#'+showID).html()+'</div>') : $('#'+viewDiv).html(data);
									if (isPage) {
										doPage();
									}
									$('#ReminderDate').datepicker({ dateFormat: 'MM d, yy' });
								} else {
									var n = noty({text: 'Done',type: 'success',timeout: 3000,}); 
								}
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