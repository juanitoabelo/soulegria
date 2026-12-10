<?php

class MyCompanyPageController extends YunkPageController 
{
	
	public $permission = 'mycompanypage';
	
	/* Page specific code */
	public function makePage() {
		
		$company = Yunk::getModel('CompanyData');
		$companyType = Yunk::getModel('CompanyTypeData');
		
		$companyDetails = $company->getInfoAll(Yunk::getSessionUserVar('CompanyID'));
		$typeList = $companyType->getCompanyTypeList();
		
		// now we assign smarty variables
		$this->arguments['pagename'] = 'MyCompany'; // name of current page
		$this->arguments['mycompanyactive'] = '_active'; // active nav item
		$this->arguments['companyDetails'] = $companyDetails;
		$this->arguments['typeList'] = $typeList;
	
		// set template
		$this->template = '/core/back/bodymycompany.tpl';
		
	}	
	
	public function makeJS() {
	
		$tempHash = time();

		// here we set any javascript specific to this page - this javascript interacts with our ajax components
		$headJS = "
					$(window).load(function() { 
						jQuery.fx.off = true;
					});
					
					
					function addCompany() {
						var formdata = $('#AddACompanyForm').serialize();
						formdata = formdata+'&TheHash={$tempHash}&key=".APIKEY."&token=".Yunk::getSessionVar('YunkToken')."';
						
						var tempsection = '<div align=center><br><br><br><br><br><br><img src=\"".THEFULLURL."img/f-loading.gif\" /><br><br><br><br><br><br></div>';
		
						$('#submit-wrapper').html(tempsection);
						
						$.ajax({
							type: 'POST',
							url: '".THEFULLURL."ajax/Company/',
							data: formdata,
							timeout: 20000000,
							error: function (XMLHttpRequest, textStatus, errorThrown) {},
							success: function (data) {
								
								if (data == 0) {
									
									var tempsection = '<input class=\"button\" value=\"Submit\" id=\"rush\" name=\"continue\" type=\"submit\" ><br />';
		
									$('#submit-wrapper').html(tempsection);
									
								} else {
									
									viewCompany(data);
									
								}
								
							}
						});
						
						return false;
					}
					
					function viewCompany(companyID) {
						
						var formdata = 'Action=view&CompanyID='+companyID+'&TheHash={$tempHash}&key=".APIKEY."&token=".$_SESSION['YunkToken']."';
						
						var tempsection = '<div align=center><br><br><br><br><br><br><img src=\"".THEFULLURL."img/f-loading.gif\" /><br><br><br><br><br><br></div>';
						
						$('#outer_content').html(tempsection);
						
						$.ajax({
							type: 'POST',
							url: '".THEFULLURL."ajax/Company/',
							data: formdata,
							timeout: 20000000,
							error: function (XMLHttpRequest, textStatus, errorThrown) {},
							success: function (data) {
								$('#outer_content').html(data);
							}
						});
						return false;
					}
					
					// this function initializes the uploader for the company logo pic on all pages
					function initProfileUploader(companyID) {
						var picuploader = new plupload.Uploader({
							runtimes : 'html4',
							browse_button : 'pickprofile',
							container : 'upload_thumb',
							max_file_size : '10mb',
							multipart_params: {'mycompany' : companyID},
							multi_selection:false,
							url : '".THEFULLURL."ajax/uploadthumbnail.php',
							filters : [ {title : 'Image files', extensions : 'jpg,JPG,Jpg,gif,GIF,Gif,png,PNG,Png'}, ], 
							resize : {width : 150, height : 150, quality : 100}
						});
						picuploader.init();
						picuploader.bind('FilesAdded', function(up, files) {picuploader.start();up.refresh(); });
						picuploader.bind('UploadProgress', function(up, file) {\$('#picprogress').html(file.percent + '%');});
						picuploader.bind('Error', function(up, err) {alert('There was an error uploading your image.');up.refresh(); });
						picuploader.bind('FileUploaded', function(up, file) {
							alert(file.name);
							var myext = file.name.split('.').pop();
							\$('#picprogress').html('');
							\$('#EditThumbnail').val(companyID+'.jpg');
							\$('#thumbnailpic').attr('src','".THEFULLURL."thumbnails/'+companyID+'.jpg');
						});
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