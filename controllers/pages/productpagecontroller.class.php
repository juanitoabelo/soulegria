<?php

class ProductPageController extends YunkPageController 
{
	
	public $permission = 'productpage';
	
	/* Page specific code */
	public function makePage() {
		
		// now we assign smarty variables
		$this->arguments['pagename'] = 'Products'; // name of current page
		$this->arguments['productactive'] = '_active'; // active nav item
		
		// set template
		$this->template = '/core/back/bodyproduct.tpl';
		
	}
	
	public function makeJS() {
	
		$tempHash = time();

		// here we set any javascript specific to this page - this javascript interacts with our ajax components
		$headJS = "
					$(window).load(function() { 
						jQuery.fx.off = true;
					});
					
					// this function initializes the uploader for the profile pic on all pages
					function initProfileUploader(productID) {
						var picuploader = new plupload.Uploader({
							runtimes : 'html5,browserplus',
							browse_button : 'pickprofile',
							container : 'upload_thumb',
							max_file_size : '10mb',
							multipart_params: {'myproduct' : productID},
							multi_selection:false,
							url : 'https://www.mediahub.bz/ajax/uploadthumbnail.php',
							filters : [ {title : 'Image files', extensions : 'jpg,JPG,Jpg,gif,GIF,Gif,png,PNG,Png'}, ], 
							resize : {width : 150, height : 150, quality : 100}
						});
						picuploader.init();
						picuploader.bind('FilesAdded', function(up, files) {picuploader.start();up.refresh(); });
						picuploader.bind('UploadProgress', function(up, file) {\$('#picprogress').html(file.percent + '%');});
						picuploader.bind('Error', function(up, err) {alert('There was an error uploading your image.');up.refresh(); });
						picuploader.bind('FileUploaded', function(up, file) {
							var myext = file.name.split('.').pop();
							\$('#picprogress').html('');
							\$('#EditThumbnail').val(productID+'.jpg');
							\$('#thumbnailpic').attr('src','".THEFULLURL."/thumbnails/'+productID+'.jpg');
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