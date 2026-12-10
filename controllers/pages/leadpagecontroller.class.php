<?php	 

class LeadPageController extends YunkPageController 
{
	
	public $permission = 'leadpage';
	
	/* Page specific code */
	public function makePage() {
	
		// create needed objects
		$product = Yunk::getModel('ProductData');
		$company = Yunk::getModel('CompanyData');
		
		$companyList = $company->getCompanyList();
		$productList = $product->getProductList();

		// now we assign smarty variables
		$this->arguments['pagename'] = 'Leads'; // name of current page
		$this->arguments['leadactive'] = '_active'; // active nav item
		$this->arguments['productList'] = $productList;
		$this->arguments['companyList'] = $companyList;
	
		// set template
		$this->template = '/core/back/bodylead.tpl';
		
	}
	
	public function makeJS() {
	
		$tempHash = time();
		
		$extraJS = '';
		if (Yunk::getRequestVar('back') == 1) {
			$extraJS = 'doHelper("BackForm","Back","main_view",1,"",1);';
		}

		// here we set any javascript specific to this page - this javascript interacts with our ajax components
		$headJS = "
					$(window).load(function() { 
						jQuery.fx.off = true;
						$('#StartDate').datepicker({ dateFormat: 'MM d, yy' });
						$('#EndDate').datepicker({ dateFormat: 'MM d, yy' });
						$('#StartDate2').datepicker({ dateFormat: 'MM d, yy' });
						$('#EndDate2').datepicker({ dateFormat: 'MM d, yy' });
						{$extraJS}
					});
					
					function switchAction() {
						var myAction = $('#LeadAction').val();
						switch (myAction) {
							case 'Export':
								$('#StatsForm').css('display','none');
								$('#SearchForm').css('display','block');
							break;
							case 'Stats':
								$('#SearchForm').css('display','none');
								$('#StatsForm').css('display','block');
							break;
						}
						return false;
					}
					
					function selStatus(theStatus) {
						if ($('#SearchVal2').val() == 'Past Student') {
							$('#SelPastStudent').attr('class', 'button');
						} else if ($('#SearchVal2').val() == '') {
							$('#SelAll').attr('class', 'button');
						} else {
							$('#Sel'+$('#SearchVal2').val()).attr('class', 'button');
						}
					
						if (theStatus == '') {
							$('#SearchBy2').val('');
						} else {
							$('#SearchBy2').val('Status');
						}
						
						$('#SearchVal2').val(theStatus);
						
						if (theStatus == 'Past Student') {
							$('#SelPastStudent').attr('class', 'button btn btn-default');
						} else if (theStatus == '') {
							$('#SelAll').attr('class', 'button btn btn-default');
						} else {
							$('#Sel'+theStatus).attr('class', 'button btn btn-default');
						}
						
						return false;
					}
					
					function doDownload() {
						var formdata = $('#DownloadForm').serialize();
						formdata = formdata+'&TheHash={$tempHash}&key=".APIKEY."&token=".$_SESSION['YunkToken']."';
										
						var tempsection = '<div align=center><br><br><br><br><br><br>Downloading Leads<br><br><br><br><br><br></div>';
						
						$('#main_view').html(tempsection);
						
		    			var dourl = '".THEFULLURL."ajax/leadhelper/&'+formdata;
		    			location.href = dourl;
						
						return false;
					}
					
					function addLead() {
						var formdata = $('#AddALeadForm').serialize();
						formdata = formdata+'&TheHash={$tempHash}&apikey=".APIKEY."&token=".Yunk::getSessionVar('YunkToken')."';
						
						var tempsection = '<div align=center><br><br><br><br><br><br><img style=\"width:120px;\" src=\"".THEFULLURL."img/f-loading.gif\" /><br><br><br><br><br><br></div>';
		
						$('#submit-wrapper').html(tempsection);
						
						$.ajax({
							type: 'POST',
							url: '".THEFULLURL."api/NewLeadSimple/',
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
									
									viewLead(dataArray[0]);
									
									
								}
								
							}
						});
						
						return false;
					}
					
					function viewLead(leadID) {
						
						var formdata = 'Action=view&LeadID='+leadID+'&TheHash={$tempHash}&key=".APIKEY."&token=".$_SESSION['YunkToken']."';
						
						var tempsection = '<div align=center><br><br><br><br><br><br><img style=\"width:120px;\" src=\"".THEFULLURL."img/f-loading.gif\" /><br><br><br><br><br><br></div>';
						
						$('#outer_content').html(tempsection);
						
						$.ajax({
							type: 'POST',
							url: '".THEFULLURL."ajax/Lead/',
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
					
					function changeCoType() {
						
						var typeID = $('#ChangeCoTypeID').val();
						
						$('#CompanyType').val(typeID);
						
						return doHelper('GetReferCo','Lead','SelectCompanyHold',1,'',0);
						
					}
					
					function doRefer(companyID) {
						
						var productID = $('#ProductID'+companyID).val();
						
						$('#CompanyID').val(companyID);
						$('#ProductID').val(productID);
						
						return doHelper('DoRefer','Lead','outer_content',1,'',0);
						
					}
					
					function convertLead() {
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
								
								//alert(data);
								
								var dataArray = data.split('-');
								
								if (dataArray[0] == 0) {
									alert(dataArray[2]);
									
									var tempsection = '<input class=\"button\" value=\"Submit\" id=\"rush\" name=\"continue\" type=\"submit\" ><br />';
		
									$('#submit-wrapper').html(tempsection);
									
								} else {
									
									window.location = '".THEFULLURL."protected/client/&LVC='+dataArray[0];
									
								}
								
							}
						});
						
						return false;
					}
					
					function doLeadHelper(formID,ajaxName,viewDiv,isView,showID,isPage) {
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