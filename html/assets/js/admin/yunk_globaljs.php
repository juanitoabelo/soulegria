<?php

// get core include files, this includes all classes and configuration needed to run
require_once("../../../../controllers/core/core.class.php");

Yunk::auth();

$tempHash = time();

$yunkToken = '';
if (isset($_SESSION['YunkToken'])) {
	$yunkToken = $_SESSION['YunkToken'];
}

// here we set any global javascript functions
$myJS = "

	function ynotify( input ) {
      var msg = input;
      $( \"<div>\" )
        .appendTo( document.body )
        .text( msg )
        .addClass( \"notification ui-state-default ui-corner-bottom\" )
        .position({
          my: \"center top\",
          at: \"center top\",
          of: window
        })
        .show({
          effect: \"blind\"
        })
        .delay( 1000 )
        .hide({
          effect: \"blind\",
          duration: \"slow\"
        }, function() {
          $( this ).remove();
        });
    }

			function doHelper(formID,ajaxName,viewDiv,isView,showID,isPage) {
				tinyMCE.triggerSave(true,true);
				var formdata = $('#'+formID).serialize();
				formdata = formdata+'&TheHash={$tempHash}&key=".APIKEY."&token=".$yunkToken."';
				
				var tempsection = '<div align=center><br><br><br><br><br><br><img style=\"width:120px;\" width=\"120\" src=\"".THEFULLURL."img/f-loading.gif\" /><br><br><br><br><br><br></div>';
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
							if (ajaxName == 'SearchListing' || ajaxName == 'searchlisting') {
								tinymce.remove();
								$('textarea.tinymce').tinymce({
						            plugins: [
										'advlist autolink lists link image imagetools charmap print preview anchor',
										'wordcount searchreplace visualblocks code fullscreen',
										'insertdatetime media table paste emoticons save autosave'
									],
						            menubar: 'file edit view insert format tools table help',
									imagetools_toolbar: 'rotateleft rotateright | flipv fliph | editimage imageoptions',
									toolbar: 'insertfile undo redo | styleselect | bold italic | alignleft aligncenter alignright alignjustify | bullist numlist outdent indent | link unlink image media | forecolor backcolor emoticons save',
									image_advtab: true,
									contextmenu: 'link image imagetools table',
									convert_urls: 0,
									remove_script_host : 0,
									relative_urls: false,
									resize: 'both',
									image_caption: true,
									images_upload_url: '/ajax/adminuploader5.php',
									image_uploadtab: true,
									extended_valid_elements: '".TMCEAE."',
									valid_children : '".TMCEAC."',
									rel_list: [
									    {title: 'Lightbox', value: 'lightbox'},
									    {title: 'Table of contents', value: 'toc'},
									    {title: 'Start', value: 'start'},
									    {title: 'Next', value: 'next'},
									    {title: 'Prev', value: 'prev'},
									    {title: 'No Follow', value: 'nofollow'}
									  ]
						        });
							}
							if (ajaxName == 'SearchCategory' || ajaxName == 'searchcategory') {
								tinymce.remove();
								$('textarea.tinymce').tinymce({
						            plugins: [
										'advlist autolink lists link image imagetools charmap print preview anchor',
										'wordcount searchreplace visualblocks code fullscreen',
										'insertdatetime media table paste emoticons save autosave'
									],
						            menubar: 'file edit view insert format tools table help',
									imagetools_toolbar: 'rotateleft rotateright | flipv fliph | editimage imageoptions',
									toolbar: 'insertfile undo redo | styleselect | bold italic | alignleft aligncenter alignright alignjustify | bullist numlist outdent indent | link unlink image media | forecolor backcolor emoticons save',
									image_advtab: true,
									contextmenu: 'link image imagetools table',
									convert_urls: 0,
									remove_script_host : 0,
									relative_urls: false,
									resize: 'both',
									image_caption: true,
									images_upload_url: '/ajax/adminuploader5.php',
									image_uploadtab: true,
									extended_valid_elements: '".TMCEAE."',
									valid_children : '".TMCEAC."',
									rel_list: [
									    {title: 'Lightbox', value: 'lightbox'},
									    {title: 'Table of contents', value: 'toc'},
									    {title: 'Start', value: 'start'},
									    {title: 'Next', value: 'next'},
									    {title: 'Prev', value: 'prev'},
									    {title: 'No Follow', value: 'nofollow'}
									  ]
						        });
							}
							if (ajaxName == 'Region' || ajaxName == 'region') {
								tinymce.remove();
								$('textarea.tinymce').tinymce({
						            plugins: [
										'advlist autolink lists link image imagetools charmap print preview anchor',
										'wordcount searchreplace visualblocks code fullscreen',
										'insertdatetime media table paste emoticons save autosave'
									],
						            menubar: 'file edit view insert format tools table help',
									imagetools_toolbar: 'rotateleft rotateright | flipv fliph | editimage imageoptions',
									toolbar: 'insertfile undo redo | styleselect | bold italic | alignleft aligncenter alignright alignjustify | bullist numlist outdent indent | link unlink image media | forecolor backcolor emoticons save',
									image_advtab: true,
									contextmenu: 'link image imagetools table',
									convert_urls: 0,
									remove_script_host : 0,
									relative_urls: false,
									resize: 'both',
									image_caption: true,
									images_upload_url: '/ajax/adminuploader5.php',
									image_uploadtab: true,
									extended_valid_elements: '".TMCEAE."',
									valid_children : '".TMCEAC."',
									rel_list: [
									    {title: 'Lightbox', value: 'lightbox'},
									    {title: 'Table of contents', value: 'toc'},
									    {title: 'Start', value: 'start'},
									    {title: 'Next', value: 'next'},
									    {title: 'Prev', value: 'prev'},
									    {title: 'No Follow', value: 'nofollow'}
									  ]
						        });
							}
							if (ajaxName == 'SEOImage' || ajaxName == 'seoimage') {
								tinymce.remove();
								$('textarea.tinymce').tinymce({
						            plugins: [
										'advlist autolink lists link image imagetools charmap print preview anchor',
										'wordcount searchreplace visualblocks code fullscreen',
										'insertdatetime media table paste emoticons save autosave'
									],
						            menubar: 'file edit view insert format tools table help',
									imagetools_toolbar: 'rotateleft rotateright | flipv fliph | editimage imageoptions',
									toolbar: 'insertfile undo redo | styleselect | bold italic | alignleft aligncenter alignright alignjustify | bullist numlist outdent indent | link unlink image media | forecolor backcolor emoticons save',
									image_advtab: true,
									contextmenu: 'link image imagetools table',
									convert_urls: 0,
									remove_script_host : 0,
									relative_urls: false,
									resize: 'both',
									image_caption: true,
									images_upload_url: '/ajax/adminuploader5.php',
									image_uploadtab: true,
									extended_valid_elements: '".TMCEAE."',
									valid_children : '".TMCEAC."',
									rel_list: [
									    {title: 'Lightbox', value: 'lightbox'},
									    {title: 'Table of contents', value: 'toc'},
									    {title: 'Start', value: 'start'},
									    {title: 'Next', value: 'next'},
									    {title: 'Prev', value: 'prev'},
									    {title: 'No Follow', value: 'nofollow'}
									  ]
						        });
							}
							if (ajaxName == 'SearchArticle' || ajaxName == 'searcharticle') {
								tinymce.remove();
								$('textarea.tinymce').tinymce({
						            plugins: [
										'advlist autolink lists link image imagetools charmap print preview anchor',
										'wordcount searchreplace visualblocks code fullscreen',
										'insertdatetime media table paste emoticons save autosave'
									],
						            menubar: 'file edit view insert format tools table help',
									imagetools_toolbar: 'rotateleft rotateright | flipv fliph | editimage imageoptions',
									toolbar: 'insertfile undo redo | styleselect | bold italic | alignleft aligncenter alignright alignjustify | bullist numlist outdent indent | link unlink image media | forecolor backcolor emoticons save',
									image_advtab: true,
									contextmenu: 'link image imagetools table',
									convert_urls: 0,
									remove_script_host : 0,
									relative_urls: false,
									resize: 'both',
									image_caption: true,
									images_upload_url: '/ajax/adminuploader5.php',
									image_uploadtab: true,
									extended_valid_elements: '".TMCEAE."',
									valid_children : '".TMCEAC."',
									rel_list: [
									    {title: 'Lightbox', value: 'lightbox'},
									    {title: 'Table of contents', value: 'toc'},
									    {title: 'Start', value: 'start'},
									    {title: 'Next', value: 'next'},
									    {title: 'Prev', value: 'prev'},
									    {title: 'No Follow', value: 'nofollow'}
									  ]
						        });
							}
							if (ajaxName == 'Page' || ajaxName == 'page') {
								tinymce.remove();
								$('textarea.tinymce').tinymce({
						            plugins: [
										'advlist autolink lists link image imagetools charmap print preview anchor',
										'wordcount searchreplace visualblocks code fullscreen',
										'insertdatetime media table paste emoticons save autosave'
									],
						            menubar: 'file edit view insert format tools table help',
									imagetools_toolbar: 'rotateleft rotateright | flipv fliph | editimage imageoptions',
									toolbar: 'insertfile undo redo | styleselect | bold italic | alignleft aligncenter alignright alignjustify | bullist numlist outdent indent | link unlink image media | forecolor backcolor emoticons save',
									image_advtab: true,
									contextmenu: 'link image imagetools table',
									convert_urls: 0,
									remove_script_host : 0,
									relative_urls: false,
									resize: 'both',
									image_caption: true,
									images_upload_url: '/ajax/adminuploader5.php',
									image_uploadtab: true,
									extended_valid_elements: '".TMCEAE."',
									valid_children : '".TMCEAC."',
									rel_list: [
									    {title: 'Lightbox', value: 'lightbox'},
									    {title: 'Table of contents', value: 'toc'},
									    {title: 'Start', value: 'start'},
									    {title: 'Next', value: 'next'},
									    {title: 'Prev', value: 'prev'},
									    {title: 'No Follow', value: 'nofollow'}
									  ]
						        });

							}
							if (ajaxName == 'User' || ajaxName == 'user') {
								tinymce.remove();
								$('textarea.tinymce').tinymce({
						            plugins: [
										'advlist autolink lists link image imagetools charmap print preview anchor',
										'wordcount searchreplace visualblocks code fullscreen',
										'insertdatetime media table paste emoticons save autosave'
									],
						            menubar: 'file edit view insert format tools table help',
									imagetools_toolbar: 'rotateleft rotateright | flipv fliph | editimage imageoptions',
									toolbar: 'insertfile undo redo | styleselect | bold italic | alignleft aligncenter alignright alignjustify | bullist numlist outdent indent | link unlink image media | forecolor backcolor emoticons save',
									image_advtab: true,
									contextmenu: 'link image imagetools table',
									convert_urls: 0,
									remove_script_host : 0,
									relative_urls: false,
									resize: 'both',
									image_caption: true,
									images_upload_url: '/ajax/adminuploader5.php',
									image_uploadtab: true,
									extended_valid_elements: '".TMCEAE."',
									valid_children : '".TMCEAC."',
									rel_list: [
									    {title: 'Lightbox', value: 'lightbox'},
									    {title: 'Table of contents', value: 'toc'},
									    {title: 'Start', value: 'start'},
									    {title: 'Next', value: 'next'},
									    {title: 'Prev', value: 'prev'},
									    {title: 'No Follow', value: 'nofollow'}
									  ]
						        });

							}
							if (ajaxName == 'SearchSubCategory' || ajaxName == 'searchsubcategory') {
								tinymce.remove();
								$('textarea.tinymce').tinymce({
						            plugins: [
										'advlist autolink lists link image imagetools charmap print preview anchor',
										'wordcount searchreplace visualblocks code fullscreen',
										'insertdatetime media table paste emoticons save autosave'
									],
						            menubar: 'file edit view insert format tools table help',
									imagetools_toolbar: 'rotateleft rotateright | flipv fliph | editimage imageoptions',
									toolbar: 'insertfile undo redo | styleselect | bold italic | alignleft aligncenter alignright alignjustify | bullist numlist outdent indent | link unlink image media | forecolor backcolor emoticons save',
									image_advtab: true,
									contextmenu: 'link image imagetools table',
									convert_urls: 0,
									remove_script_host : 0,
									relative_urls: false,
									resize: 'both',
									image_caption: true,
									images_upload_url: '/ajax/adminuploader5.php',
									image_uploadtab: true,
									extended_valid_elements: '".TMCEAE."',
									valid_children : '".TMCEAC."',
									rel_list: [
									    {title: 'Lightbox', value: 'lightbox'},
									    {title: 'Table of contents', value: 'toc'},
									    {title: 'Start', value: 'start'},
									    {title: 'Next', value: 'next'},
									    {title: 'Prev', value: 'prev'},
									    {title: 'No Follow', value: 'nofollow'}
									  ]
						        });
							}
							if (ajaxName == 'Glossary' || ajaxName == 'glossary') {
								tinymce.remove();
								$('textarea.tinymce').tinymce({
						            plugins: [
										'advlist autolink lists link image imagetools charmap print preview anchor',
										'wordcount searchreplace visualblocks code fullscreen',
										'insertdatetime media table paste emoticons save autosave'
									],
						            menubar: 'file edit view insert format tools table help',
									imagetools_toolbar: 'rotateleft rotateright | flipv fliph | editimage imageoptions',
									toolbar: 'insertfile undo redo | styleselect | bold italic | alignleft aligncenter alignright alignjustify | bullist numlist outdent indent | link unlink image media | forecolor backcolor emoticons save',
									image_advtab: true,
									contextmenu: 'link image imagetools table',
									convert_urls: 0,
									remove_script_host : 0,
									relative_urls: false,
									resize: 'both',
									image_caption: true,
									images_upload_url: '/ajax/adminuploader5.php',
									image_uploadtab: true,
									extended_valid_elements: '".TMCEAE."',
									valid_children : '".TMCEAC."',
									rel_list: [
									    {title: 'Lightbox', value: 'lightbox'},
									    {title: 'Table of contents', value: 'toc'},
									    {title: 'Start', value: 'start'},
									    {title: 'Next', value: 'next'},
									    {title: 'Prev', value: 'prev'},
									    {title: 'No Follow', value: 'nofollow'}
									  ]
						        });
							}
						} else {
							var n = noty({text: 'Done',type: 'success',timeout: 3000,}); 
						}
					}
				});
				return false;
			}
			
			function doReport(formID,viewDiv,isView,showID,isPage,isFlash) {
				var formdata = $('#'+formID).serialize();
				formdata = formdata+'&TheHash={$tempHash}&key=".APIKEY."&token=".$yunkToken."';
				
				var ajaxName = $('#RunReport').val();
				
				if (ajaxName == 'leadexport' || ajaxName == 'leadbyco' || ajaxName == 'clientbyco' || ajaxName == 'leadexportcustom') {
					forward_url = '".THEFULLURL."ajax/'+ajaxName+'report/&'+formdata;
					window.location = forward_url;
				} else {
				
					var tempsection = '<div align=center><br><br><br><br><br><br><img style=\"width:120px;\" width=\"120\" src=\"".THEFULLURL."img/f-loading.gif\" /><br><br><br><br><br><br></div>';
					if (isView) {
						$('#'+viewDiv).html(tempsection);
					}
					$.ajax({
						type: 'POST',
						url: '".THEFULLURL."ajax/'+ajaxName+'report/',
						data: formdata,
						timeout: 20000000,
						error: function (XMLHttpRequest, textStatus, errorThrown) {},
						success: function (data) {
							if (isView) {
								(showID != '') ? $('#'+viewDiv).html('<div id=\''+showID+'\'>'+$(data).find('#'+showID).html()+'</div>') : $('#'+viewDiv).html(data);
								if (isPage) {
									doPage();
								}
								
								if (isFlash) {
									var flashname = $('#FlashName').val();
									var flashwidth = $('#FlashWidth').val();
									var flashheight = $('#FlashHeight').val();
									var flashdata = $('#FlashData').val();
									$('#FlashHolder').flash({
										swf: flashname,
										width: flashwidth,
										height: flashheight,
										// these arguments will be passed into the flash document
										flashvars: {dataXML: flashdata}
									});
								}
							}
						}
					});
				
				}
				return false;
			}
			
			function doAction(formID,viewDiv,isView,showID,isPage) {
				var formdata = $('#'+formID).serialize();
				formdata = formdata+'&TheHash={$tempHash}&key=".APIKEY."&token=".$yunkToken."';
				
				var tempsection = '<div align=center><br><br><br><br><br><br><img style=\"width:120px;\" width=\"120\" src=\"".THEFULLURL."img/f-loading.gif\" /><br><br><br><br><br><br></div>';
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
						}
					}
				});
				return false;
			}
			
			function selCat(catNum) {
				$('#SelCatVal').val(catNum);
				
				switch (catNum) {
					case 1:
						$('#btn_2').removeClass('button-active').addClass('button');
						$('#btn_3').removeClass('button-active').addClass('button');
						$('#btn_1').removeClass('button').addClass('button-active');
					
						$('#cathead2').hide();
						$('#cathead3').hide();
						$('#cathead1').show();
					break;
					case 2:
						$('#btn_1').removeClass('button-active').addClass('button');
						$('#btn_3').removeClass('button-active').addClass('button');
						$('#btn_2').removeClass('button').addClass('button-active');
					
						$('#cathead1').hide();
						$('#cathead3').hide();
						$('#cathead2').show();
					break;
					case 3:
						$('#btn_1').removeClass('button-active').addClass('button');
						$('#btn_2').removeClass('button-active').addClass('button');
						$('#btn_3').removeClass('button').addClass('button-active');
					
						$('#cathead1').hide();
						$('#cathead2').hide();
						$('#cathead3').show();
					break;
				}
				
				selCatLetter('A-E');
				
				return false;
			}
			
			function updateAfterRegionSel(isState) {
				
				if (isState) {
					var regionState = $('#RegionState').val();
					
					var formdata = 'Action=getsel&State='+regionState+'&TheHash={$tempHash}&key=".APIKEY."&token=".$yunkToken."';
					
					$.ajax({
						type: 'POST',
						url: '".THEFULLURL."ajax/region/',
						data: formdata,
						timeout: 20000000,
						error: function (XMLHttpRequest, textStatus, errorThrown) {},
						success: function (data) {
							
							$('#CityHolder').html(data);
							
							var cat1 = $('#SaveLetter1').val();
							var cat2 = $('#SaveLetter2').val();
							var cat3 = $('#SaveLetter3').val();
							
							selCatLetter(cat1,1);
							selCatLetter(cat2,2);
							selCatLetter(cat3,3);
	
						}
					});
					
					return false;
					
				} else {
					var cat1 = $('#SaveLetter1').val();
					var cat2 = $('#SaveLetter2').val();
					var cat3 = $('#SaveLetter3').val();
					
					selCatLetter(cat1,1);
					selCatLetter(cat2,2);
					selCatLetter(cat3,3);
				}
			}
			
			function updateAfterRegionSelFrame(isState) {
				
				if (isState) {
					var regionState = jQuery('#RegionStateFH').val();
					
					var formdata = 'Action=getselframe&State='+regionState+'&TheHash={$tempHash}&key=".APIKEY."&token=".$yunkToken."';
					
					jQuery.ajax({
						type: 'POST',
						url: '".THEFULLURL."ajax/region/',
						data: formdata,
						timeout: 20000000,
						error: function (XMLHttpRequest, textStatus, errorThrown) {},
						success: function (data) {
							
							jQuery('#CityHolder').html(data);
							
							var cat1 = jQuery('#SaveLetter1').val();
							
							selCatLetterFrame(cat1,1);
	
						}
					});
					
					return false;
					
				} else {
					var cat1 = jQuery('#SaveLetter1').val();
					
					selCatLetterFrame(cat1,1);
				}
			}
			
			function selCatLetter(catLetter,catNum) {
				
				//var catNum = $('#SelCatVal').val();
				var regionState = $('#RegionState').val();
				var regionCity = $('#RegionCity').val();
				
				$('#LetterTitle'+catNum).html(catLetter);
				$('#SaveLetter'+catNum).val(catLetter);
				
				var formdata = 'Action=search&ParentID='+catNum+'&Letter='+catLetter+'&State='+regionState+'&City='+regionCity+'&TheHash={$tempHash}&key=".APIKEY."&token=".$yunkToken."';
				
				var tempsection = '<div align=center><br><br><br><br><br><br><img style=\"width:120px;\" width=\"120\" src=\"".THEFULLURL."img/f-loading.gif\" /><br><br><br><br><br><br></div>';
				
				$('#CatLinkList'+catNum).html(tempsection);
				
				$.ajax({
					type: 'POST',
					url: '".THEFULLURL."ajax/searchcategory/',
					data: formdata,
					timeout: 20000000,
					error: function (XMLHttpRequest, textStatus, errorThrown) {},
					success: function (data) {
						
						$('#CatLinkList'+catNum).html(data);

					}
				});
				
				return false;
			}
			
			function selCatLetterFrame(catLetter,catNum) {
				
				//var catNum = $('#SelCatVal').val();
				var regionState = jQuery('#RegionStateFH').val();
				var regionCity = jQuery('#RegionCityFH').val();
				
				jQuery('#LetterTitle'+catNum).html(catLetter);
				jQuery('#SaveLetter'+catNum).val(catLetter);
				
				var formdata = 'Action=searchframe&ParentID='+catNum+'&Letter='+catLetter+'&State='+regionState+'&City='+regionCity+'&TheHash={$tempHash}&key=".APIKEY."&token=".$yunkToken."';
				
				var tempsection = '<div align=center><br /><br /><img src=\"".THEFULLURL."img/f-loading.gif\" /><br /></div>';
				
				jQuery('#CatLinkList'+catNum).html(tempsection);
				
				jQuery.ajax({
					type: 'POST',
					url: '".THEFULLURL."ajax/searchcategory/',
					data: formdata,
					timeout: 20000000,
					error: function (XMLHttpRequest, textStatus, errorThrown) {},
					success: function (data) {
						
						jQuery('#CatLinkList'+catNum).html(data);

					}
				});
				
				return false;
			}
			
			function doHelperNoConflict(formID,ajaxName,viewDiv,isView,showID,isPage) {
				var formdata = jQuery('#'+formID).serialize();
				formdata = formdata+'&TheHash={$tempHash}&key=".APIKEY."&token=".$yunkToken."';
				
				var tempsection = '<div align=center><br><br><br><br><br><br><img style=\"width:120px;\" width=\"120\" src=\"".THEFULLURL."img/f-loading.gif\" /><br><br><br><br><br><br></div>';
				if (isView) {
					jQuery('#'+viewDiv).html(tempsection);
				}
				jQuery.ajax({
					type: 'POST',
					url: '".THEFULLURL."ajax/'+ajaxName+'/',
					data: formdata,
					timeout: 20000000,
					error: function (XMLHttpRequest, textStatus, errorThrown) {},
					success: function (data) {
						if (isView) {
							(showID != '') ? jQuery('#'+viewDiv).html('<div id=\''+showID+'\'>'+jQuery(data).find('#'+showID).html()+'</div>') : jQuery('#'+viewDiv).html(data);
							if (isPage) {
								doPage();
							}
							if (ajaxName == 'SearchListing' || ajaxName == 'searchlisting') {
								tinymce.remove();
								jQuery('textarea.tinymce').tinymce({
						            plugins: [
										'advlist autolink lists link image imagetools charmap print preview anchor',
										'wordcount searchreplace visualblocks code fullscreen',
										'insertdatetime media table contextmenu paste jbimages emoticons textcolor'
									],
									toolbar: 'insertfile undo redo | styleselect | bold italic | alignleft aligncenter alignright alignjustify | bullist numlist outdent indent | link unlink image media | forecolor backcolor emoticons',
									convert_urls: 0,
									remove_script_host : 0,
									relative_urls: false,
									resize: 'both',
									extended_valid_elements: '".TMCEAE."',
									valid_children : '".TMCEAC."',
									rel_list: [
									    {title: 'Lightbox', value: 'lightbox'},
									    {title: 'Table of contents', value: 'toc'},
									    {title: 'Start', value: 'start'},
									    {title: 'Next', value: 'next'},
									    {title: 'Prev', value: 'prev'},
									    {title: 'No Follow', value: 'nofollow'}
									  ]
						        });
							}
							if (ajaxName == 'SearchCategory' || ajaxName == 'searchcategory') {
								tinymce.remove();
								jQuery('textarea.tinymce').tinymce({
						            plugins: [
										'advlist autolink lists link image imagetools charmap print preview anchor',
										'wordcount searchreplace visualblocks code fullscreen',
										'insertdatetime media table contextmenu paste jbimages emoticons textcolor'
									],
									toolbar: 'insertfile undo redo | styleselect | bold italic | alignleft aligncenter alignright alignjustify | bullist numlist outdent indent | link unlink image media | forecolor backcolor emoticons',
									convert_urls: 0,
									remove_script_host : 0,
									relative_urls: false,
									resize: 'both',
									extended_valid_elements: '".TMCEAE."',
									valid_children : '".TMCEAC."',
									rel_list: [
									    {title: 'Lightbox', value: 'lightbox'},
									    {title: 'Table of contents', value: 'toc'},
									    {title: 'Start', value: 'start'},
									    {title: 'Next', value: 'next'},
									    {title: 'Prev', value: 'prev'},
									    {title: 'No Follow', value: 'nofollow'}
									  ]
						        });
							}
							if (ajaxName == 'Region' || ajaxName == 'region') {
								tinymce.remove();
								jQuery('textarea.tinymce').tinymce({
						            plugins: [
										'advlist autolink lists link image imagetools charmap print preview anchor',
										'wordcount searchreplace visualblocks code fullscreen',
										'insertdatetime media table contextmenu paste jbimages emoticons textcolor'
									],
									toolbar: 'insertfile undo redo | styleselect | bold italic | alignleft aligncenter alignright alignjustify | bullist numlist outdent indent | link unlink image media | forecolor backcolor emoticons',
									convert_urls: 0,
									remove_script_host : 0,
									relative_urls: false,
									resize: 'both',
									extended_valid_elements: '".TMCEAE."',
									valid_children : '".TMCEAC."',
									rel_list: [
									    {title: 'Lightbox', value: 'lightbox'},
									    {title: 'Table of contents', value: 'toc'},
									    {title: 'Start', value: 'start'},
									    {title: 'Next', value: 'next'},
									    {title: 'Prev', value: 'prev'},
									    {title: 'No Follow', value: 'nofollow'}
									  ]
						        });
							}
						} else {
							var n = noty({text: 'Done',type: 'success',timeout: 3000,}); 
						}
					}
				});
				return false;
			}
			
			";

// pack the javascript 
//$packer = Yunk::getObject('JavaScriptPacker',array($myJS, 62, true, false));
//$packed = $packer->pack();
//$myJS = $packed;

echo $myJS;
?>