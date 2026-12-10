<?php

class SearchProfilePageController extends YunkPageController 
{

	public $permission = 'searchprofilepage';
	public $params;
	public $large_image_location;
	public $large_photo_exists;
	public $thumb_width;
	public $thumb_height;
	
	/* Page specific code */
	public function makePage() {
		
		// get category list 
		$searchListing = Yunk::getModel('SearchListingData');
		
		$listingDetails = $searchListing->getInfoAll(Yunk::getSessionUserVar('SearchListingID'));
		
		$params = explode('/',Yunk::getGetVar('var'));
		
		if (!isset($params[1]) || $params[1] == '') {
			$params[1] = 'personal';
		}
		$this->params = $params;
		
		$this->arguments['subPage'] = $params[1];
		
		$this->arguments['listingDetails'] = $listingDetails;
		$this->arguments['pagename'] = 'Company Profile'; // name of current page
		
		switch ($params[1]) {
			case 'company':
				$this->arguments['searchprofileactivecompany'] = '_active'; // active nav item
			break;
			case 'location':
				$this->arguments['searchprofileactivelocation'] = '_active'; // active nav item
			break;
			case 'image':
				$error = "";
			
				$this->arguments['searchprofileactiveimage'] = '_active'; // active nav item
				
				if (!isset($_SESSION['random_key']) || strlen($_SESSION['random_key'])==0){
				    $_SESSION['random_key'] = strtotime(date('Y-m-d H:i:s')); //assign the timestamp to the session variable
					$_SESSION['user_file_ext']= "";
				}
				#########################################################################################################
				# CONSTANTS																								#
				# You can alter the options below																		#
				#########################################################################################################
				
				$mylen = strlen($_SESSION['User']['UserID']);
				if ($mylen < 4) {
					$suid = '0';	
				} else {
					$mylen = $mylen - 3;
					$suid = substr($_SESSION['User']['UserID'], $mylen);
				}
				
				$upload_dir = "/srv/www/masternet/html/img/colp/HSKDF/".$suid; 	// The directory for the images to be saved in
				$upload_path = $upload_dir."/";				// The path to where the image will be saved
				$upload_url = THEFULLURL."img/colp/HSKDF/".$suid.'/';
				$large_image_prefix = "resize_"; 			// The prefix name to large image
				$thumb_image_prefix = "thumbnail_";			// The prefix name to the thumb image
				$large_image_name = $large_image_prefix.$_SESSION['random_key']."_".$_SESSION['User']['UserID'];     // New name of the large image (append the timestamp to the filename)
				$thumb_image_name = $thumb_image_prefix.$_SESSION['random_key']."_".$_SESSION['User']['UserID'];     // New name of the thumbnail image (append the timestamp to the filename)
				$max_file = "6"; 		// Maximum file size in MB
				$max_width = "1500";	// Max width allowed for the large image
				$this->thumb_width = "350";	// Width of thumbnail image
				$this->thumb_height = "350";	// Height of thumbnail image
				// Only one of these image types should be allowed for upload
				$allowed_image_types = array('image/pjpeg'=>"jpg",'image/jpeg'=>"jpg",'image/jpg'=>"jpg",'image/png'=>"png",'image/x-png'=>"png",'image/gif'=>"gif");
				$allowed_image_ext = array_unique($allowed_image_types); // do not change this
				$image_ext = "";	// initialise variable, do not change this.
				foreach ($allowed_image_ext as $mime_type => $ext) {
				    $image_ext.= strtoupper($ext)." ";
				}
				
				//Image Locations
				$this->large_image_location = $upload_path.$large_image_name.$_SESSION['user_file_ext'];
				$thumb_image_location = $upload_path.$thumb_image_name.$_SESSION['user_file_ext'];
				
				//Create the upload directory with the right permissions if it doesn't exist
				if(!is_dir($upload_dir)){
					mkdir($upload_dir, 0777);
					chmod($upload_dir, 0777);
				}
				
				//Check to see if any images with the same name already exist
				if (file_exists($this->large_image_location)){
					if(file_exists($thumb_image_location)){
						$thumb_photo_exists = "<img src=\"".$upload_url.$thumb_image_name.$_SESSION['user_file_ext']."\" alt=\"Thumbnail Image\"/>";
					}else{
						$thumb_photo_exists = "";
					}
				   	$this->large_photo_exists = "<img src=\"".$upload_url.$large_image_name.$_SESSION['user_file_ext']."\" alt=\"Large Image\"/>";
				} else {
				   	$this->large_photo_exists = "";
					$thumb_photo_exists = "";
				}
				
				if (isset($_POST["upload"])) { 
					//Get the file information
					$userfile_name = $_FILES['image']['name'];
					$userfile_tmp = $_FILES['image']['tmp_name'];
					$userfile_size = $_FILES['image']['size'];
					$userfile_type = $_FILES['image']['type'];
					$filename = basename($_FILES['image']['name']);
					$file_ext = strtolower(substr($filename, strrpos($filename, '.') + 1));
					
					//Only process if the file is a JPG, PNG or GIF and below the allowed limit
					if((!empty($_FILES["image"])) && ($_FILES['image']['error'] == 0)) {
						
						foreach ($allowed_image_types as $mime_type => $ext) {
							//loop through the specified image types and if they match the extension then break out
							//everything is ok so go and check file size
							if($file_ext==$ext && $userfile_type==$mime_type){
								$error = "";
								break;
							}else{
								$error = "Only <strong>".$image_ext."</strong> images accepted for upload<br />";
							}
						}
						//check if the file size is above the allowed limit
						if ($userfile_size > ($max_file*1048576)) {
							$error.= "Images must be under ".$max_file."MB in size";
						}
						
					}else{
						$error= "Select an image for upload";
					}
					//Everything is ok, so we can upload the image.
					if (strlen($error)==0){
						
						if (isset($_FILES['image']['name'])){
							//this file could now has an unknown file extension (we hope it's one of the ones set above!)
							
							if (strpos($this->large_image_location, '.')) {
								$this->large_image_location = $this->large_image_location;
							} else {
								$this->large_image_location = $this->large_image_location.".".$file_ext;
							}
							
							if (strpos($thumb_image_location, '.')) {
								$thumb_image_location = $thumb_image_location;
							} else {
								$thumb_image_location = $thumb_image_location.".".$file_ext;
							}
							
							//put the file ext in the session so we know what file to look for once its uploaded
							$_SESSION['user_file_ext']=".".$file_ext;
							
							move_uploaded_file($userfile_tmp, $this->large_image_location);
							chmod($this->large_image_location, 0777);
							
							$width = getWidthIC($this->large_image_location);
							$height = getHeightIC($this->large_image_location);
							//Scale the image if it is greater than the width set above
							if ($width > $max_width){
								$scale = $max_width/$width;
								$uploaded = resizeImageIC($this->large_image_location,$width,$height,$scale);
							}else{
								$scale = 1;
								$uploaded = resizeImageIC($this->large_image_location,$width,$height,$scale);
							}
							//Delete the thumbnail file so the user can create a new one
							if (file_exists($thumb_image_location)) {
								unlink($thumb_image_location);
							}
						}
						//Refresh the page to show the new uploaded image
						header("location:".THEFULLURL."protected/searchprofile/image/");
						exit();
					}
				}
				
				if (isset($_POST["upload_thumbnail"]) && strlen($this->large_photo_exists)>0) {
					//Get the new coordinates to crop the image.
					$x1 = $_POST["x1"];
					$y1 = $_POST["y1"];
					$x2 = $_POST["x2"];
					$y2 = $_POST["y2"];
					$w = $_POST["w"];
					$h = $_POST["h"];
					//Scale the image to the thumb_width set above
					$scale = $this->thumb_width/$w;
					$cropped = resizeThumbnailImageIC($thumb_image_location, $this->large_image_location,$w,$h,$x1,$y1,$scale);
					//Reload the page again to view the thumbnail
					header("location:".THEFULLURL."protected/searchprofile/image/");
					exit();
				}
				
				
				if (isset($_GET['a']) && $_GET['a']=="delete" && strlen($_GET['t'])>0){
				//get the file locations 
					$this->large_image_location = $upload_path.$large_image_prefix.$_GET['t'];
					$thumb_image_location = $upload_path.$thumb_image_prefix.$_GET['t'];
					if (file_exists($this->large_image_location)) {
						unlink($this->large_image_location);
					}
					if (file_exists($thumb_image_location)) {
						unlink($thumb_image_location);
					}
					header("location:".THEFULLURL."protected/searchprofile/image/");
					exit(); 
				}
				
				if(strlen($error)>0){
					$error = "<ul><li><strong>Error!</strong></li><li>".$error."</li></ul>";
				}
				
				$this->arguments['errormsg'] = $error;
				
				$image_content = "";
				
				if(strlen($this->large_photo_exists)>0 && strlen($thumb_photo_exists)>0){
				
					$searchListing->setInfo('CompanyImage',$upload_url.$thumb_image_name.$_SESSION['user_file_ext'],Yunk::getSessionUserVar('SearchListingID'));
					
					$_SESSION['User']['SearchListingImage'] = $upload_url.$thumb_image_name.$_SESSION['user_file_ext'];
				
					$image_content .= $this->large_photo_exists."&nbsp;".$thumb_photo_exists;
					
					$image_content .= "<p><a href=\"".THEFULLURL."protected/searchprofile/image/\">Upload another</a></p>";
					//Clear the time stamp session and user file extension
					$_SESSION['random_key']= "";
					$_SESSION['user_file_ext']= "";
				} else {
					if (strlen($this->large_photo_exists)>0) {
						
						$image_content .= "<h3 id='mn-subhd-h3'>Crop Image</h3>
						<p style='margin-bottom:10px;'>Click and drag on the image to select an area.</p>
						<div class='row'>
							<div class='col-md-12'>
								<div style='display:inline-block;background: #fff;padding: 0.8em;border: solid 2px #ddd;margin-bottom:10px;' align='center'>
									<img src='".$upload_url.$large_image_name.$_SESSION['user_file_ext']."' style='float: left;width:inherit; ' id='ththumbnail' alt='Crop Image' />
									
									<br style='clear:both;'/>
								</div>
							</div>
							<div class='col-md-12'>
							<h3 id='mn-subhd-h3'>Preview</h3>
							</div>
							<div class='col-md-12'>
								<div style='display:inline-block;background: #fff;padding: 0.8em;border: solid 2px #ddd;margin-bottom:20px;' align='center'>
									<div  style='border:1px #e5e5e5 solid; float:left; position:relative; overflow:hidden; width:".$this->thumb_width."px; height:".$this->thumb_height."px;'>
										<img id='thpreview' src='".$upload_url.$large_image_name.$_SESSION['user_file_ext']."' style='position: relative;' alt='Thumbnail Preview' />
									</div>
									<div style='clear:both;'></div>
								</div>
							</div>
						</div>
						
						
						
						<form name='thumbnail' action='".THEFULLURL."protected/searchprofile/image/' method='post'>
							<input type='hidden' name='x1' value='' id='x1' />
							<input type='hidden' name='y1' value='' id='y1' />
							<input type='hidden' name='x2' value='' id='x2' />
							<input type='hidden' name='y2' value='' id='y2' />
							<input type='hidden' name='w' value='' id='w' />
							<input type='hidden' name='h' value='' id='h' />
							<input type='submit' class='btn btn-default btn-warning form-inline' name='upload_thumbnail' value='Save Thumbnail' id='save_thumb' />
						</form>
						<hr />";
					}
					
					$image_content .= "<form name='photo' enctype='multipart/form-data' action='".THEFULLURL."protected/searchprofile/image/' method='post'>
											<br />
											Upload a Photo 
											<br /><br />
											<input type='file' name='image' size='30' />
											<br /> 
											<input type='submit' class='btn btn-default btn-warning form-inline' name='upload' value='Upload' />
										</form>";
				} 
				$this->arguments['image_content'] = $image_content;
				
			break;
			case 'pass':
				$this->arguments['searchprofileactivepass'] = '_active'; // active nav item
			break;
			default:
				$this->arguments['searchprofileactive'] = '_active'; // active nav item
			break;
		}
		
		
		
		// set template
		$this->template = '/core/back/bodysearchprofile.tpl';
		
	}	
	
	public function makeJS() {
		
		// time based hash to protect against caching
		$tempHash = time();
		$headJS = '';
		
		switch ($this->params[1]) {
			case 'image':
				//Only display the javacript if an image has been uploaded
				if(strlen($this->large_photo_exists)>0){
					$current_large_image_width = getWidthIC($this->large_image_location);
					$current_large_image_height = getHeightIC($this->large_image_location);
					
					$headJS = "

				function preview(img, selection) { 
					var scaleX = ".$this->thumb_width." / selection.width; 
					var scaleY = ".$this->thumb_height." / selection.height; 

					$('#thpreview').css({ 
						width: Math.round(scaleX * ".$current_large_image_width.") + 'px', 
						height: Math.round(scaleY * ".$current_large_image_height.") + 'px',
						marginLeft: '-' + Math.round(scaleX * selection.x1) + 'px', 
						marginTop: '-' + Math.round(scaleY * selection.y1) + 'px' 
					});
					$('#x1').val(selection.x1);
					$('#y1').val(selection.y1);
					$('#x2').val(selection.x2);
					$('#y2').val(selection.y2);
					$('#w').val(selection.width);
					$('#h').val(selection.height);
				} 
				
				$(document).ready(function () { 
					$('#save_thumb').click(function() {
						var x1 = $('#x1').val();
						var y1 = $('#y1').val();
						var x2 = $('#x2').val();
						var y2 = $('#y2').val();
						var w = $('#w').val();
						var h = $('#h').val();
						if(x1=='' || y1=='' || x2=='' || y2=='' || w=='' || h==''){
							alert('You must make a selection first');
							return false;
						}else{
							return true;
						}
					});
				}); 
				
				$(window).load(function () { 
					$('#ththumbnail').imgAreaSelect({ aspectRatio: '1:".$this->thumb_height/$this->thumb_width."', onSelectChange: preview });
				});";
			}
				
			break;
			default:
				// here we set any javascript specific to this page - this javascript interacts with our ajax components
				$headJS = "
					$(window).load(function() { 
						jQuery.fx.off = true;
						
						initProfileUploader('".Yunk::getSessionUserVar('SearchListingID')."','".Yunk::getSessionUserVar('UserID')."');
					});
					
					// this function initializes the uploader for the company logo pic on all pages
					function initProfileUploader(searchListingID,userID) {
						var picuploader = new plupload.Uploader({
							runtimes : 'html4',
							browse_button : 'pickprofile',
							container : 'upload_thumb',
							max_file_size : '10mb',
							multipart_params: {'SearchListingID' : searchListingID},
							multi_selection:false,
							url : '".THEFULLURL."ajax/uploadlandingimg.php',
							filters : [ {title : 'Image files', extensions : 'jpg,JPG,Jpg,gif,GIF,Gif,png,PNG,Png'}, ], 
							resize : {width : 216, height : 181, quality : 100}
						});
						picuploader.init();
						picuploader.bind('FilesAdded', function(up, files) {picuploader.start();up.refresh(); });
						picuploader.bind('UploadProgress', function(up, file) {\$('#picprogress').html(file.percent + '%');});
						picuploader.bind('Error', function(up, err) {alert('There was an error uploading your image.');up.refresh(); });
						picuploader.bind('FileUploaded', function(up, file) {
							
							var myext = file.name.split('.').pop();
							\$('#picprogress').html('');
							
							var mylen = userID.length;
							if (mylen < 4) {
								var suid = '0';	
							} else {
								mylen = mylen - 3;
								var suid = userID.substring(0,mylen);	
							}
							
							\$('#thumbnailpic').attr('src','".THEFULLURL."img/colp/HSKDF/'+suid+'/'+searchListingID+'_181.jpg');
						});
					}
					
					";
			break;
		}

		
					

		
		// pack the javascript 
		$packer = Yunk::getObject('JavaScriptPacker',array($headJS, 62, true, false));
		
		$packed = $packer->pack();
		
		$headJS = $packed;
		
		$this->arguments['headJS'] = $headJS;
		
	}

}

?>