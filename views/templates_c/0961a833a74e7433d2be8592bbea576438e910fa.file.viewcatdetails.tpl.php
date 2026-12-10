<?php /* Smarty version Smarty3-RC3, created on 2019-05-01 14:26:53
         compiled from "/var/www/html/cdp/views/templates//core/back/viewcatdetails.tpl" */ ?>
<?php /*%%SmartyHeaderCode:6009322365cca010d9228e4-58153818%%*/if(!defined('SMARTY_DIR')) exit('no direct access allowed');
$_smarty_tpl->decodeProperties(array (
  'file_dependency' => 
  array (
    '0961a833a74e7433d2be8592bbea576438e910fa' => 
    array (
      0 => '/var/www/html/cdp/views/templates//core/back/viewcatdetails.tpl',
      1 => 1554925899,
    ),
  ),
  'nocache_hash' => '6009322365cca010d9228e4-58153818',
  'function' => 
  array (
  ),
  'has_nocache_code' => false,
)); /*/%%SmartyHeaderCode%%*/?>
<div id='gcTop' class="content-box row">
	<div class="<?php echo $_smarty_tpl->getVariable('Columns12')->value;?>
">

    <!--Top Page SubNav-->
    <div class="row">
      <div class='<?php echo $_smarty_tpl->getVariable('Columns12')->value;?>
 mgb20'>
        <div class='dashButtons pdl0 pdr1'><a class='dashButton btn btn-default fntsz14 lnhgt1 mgb2 pdt6 pdb6 pdl10 pdr10' href='/protected/categoryadmin/#gcState' title='Go to GeoCategory State' target=''>Go to GeoCategory State
        &nbsp;<i class="fa fa-caret-down" aria-hidden="true"></i></a></div>
        <div class='dashButtons pdl0 pdr1'><a class='dashButton btn btn-default fntsz14 lnhgt1 mgb2 pdt6 pdb6 pdl10 pdr10' href='/protected/categoryadmin/#gcCity' title='Go to GeoCategory City' target=''>Go to GeoCategory City
        &nbsp;<i class="fa fa-caret-down" aria-hidden="true"></i></a></div>
        <div class='dashButtons pdl0 pdr1'><a class='dashButton btn btn-default fntsz14 lnhgt1 mgb2 pdt6 pdb6 pdl10 pdr10' href='/protected/categoryadmin/#gcAlt' title='Go to Alternate Intros' target=''>Go to Alternate Intros
        &nbsp;<i class="fa fa-caret-down" aria-hidden="true"></i></a></div>
        <div class='dashButtons pdl0 pdr1'><a class='dashButton btn btn-default fntsz14 lnhgt1 mgb2 pdt6 pdb6 pdl10 pdr10' href='/protected/categoryadmin/#gcSec' title='Go to Section List' target=''>Go to Section List
        &nbsp;<i class="fa fa-caret-down" aria-hidden="true"></i></a></div>
      </div>
    </div>
    <h3 id='mn-subhd-h3' class='fntsz21'>Edit: <span class='clr-primary'><?php echo $_smarty_tpl->getVariable('catDetails')->value['CategoryName'];?>
<?php echo $_smarty_tpl->getVariable('TipLinkSEOTips')->value;?>
</span></h3>
	</div>
	<div class="content-box-content <?php echo $_smarty_tpl->getVariable('Columns12')->value;?>
">
		<div style='position:relative;' id='CatDetails'>
			<form id='EditForm' name='EditForm' onsubmit='return doHelper("EditForm","searchcategory","outer_content",1,"",0);'>
				<input form='EditForm' type='hidden' id='SearchCategoryID' name='SearchCategoryID' value='<?php echo $_smarty_tpl->getVariable('catDetails')->value['SearchCategoryID'];?>
' />
				<input form='EditForm' type='hidden' id='Action' name='Action' value='edit' />

				<!--GEOCATEGORY URL-->
				<div class="row">
					<div class="<?php echo $_smarty_tpl->getVariable('Columns12')->value;?>
">
						<div class="form-group">
							<label form='EditForm' for="GeoCategoryURL" class='hidden-xs hidden-sm'>GeoCategory URL</label>
              <label form='EditForm' for="GeoCategoryURL" class='hidden-md hidden-lg'>View Your GeoCategory</label>
							<span class='fntsz14 form-control hidden-xs hidden-sm'><?php echo $_smarty_tpl->getVariable('THEFULLURL')->value;?>
g/<?php echo $_smarty_tpl->getVariable('catDetails')->value['DomainKey'];?>
/<span class='pdl6 pdr6'>&ndash;</span><i class='fntsz13 pdr1'>Preview GeoCategory</i><a href='<?php echo $_smarty_tpl->getVariable('THEFULLURL')->value;?>
g/<?php echo $_smarty_tpl->getVariable('catDetails')->value['DomainKey'];?>
/' target='_blank' class='faHlp fa-eye'></a></span>
							<span class='fntsz14 form-control hidden-md hidden-lg'>Preview GeoCategory Page <a href='<?php echo $_smarty_tpl->getVariable('THEFULLURL')->value;?>
g/<?php echo $_smarty_tpl->getVariable('catDetails')->value['DomainKey'];?>
/' target='_blank' class='faHlp fa-eye'></a></span>
						</div>
					</div>
				</div>

				<!--GEOCATEGORY TITLE-->
				<div class="row">
					<div class="<?php echo $_smarty_tpl->getVariable('Columns12')->value;?>
">
						<div class="form-group">
							<label form='EditForm' for="EditCategoryName" class=""><span class="emph vertalignm">GeoCategory Title</span>
							<?php echo $_smarty_tpl->getVariable('TipAdminGeoCatTitle')->value;?>

							</label>
              <input form='EditForm' name='EditCategoryName' pattern='[^\x22~@#$%&*()_={}[\];\.<>/|]+' required='' type='text' class='text-input form-control' title='If you get this error message, it&rsquo;s because you included special characters (not allowed)' maxlength='60' minlength='6' value='<?php echo $_smarty_tpl->getVariable('catDetails')->value['CategoryName'];?>
' />
						</div>
					</div>
				</div>
        <hr class="mgt20 mgb20" />

				<!--=====GEOCATEGORY PARENT PAGE=====-->
				<div class="row">
					<div class="<?php echo $_smarty_tpl->getVariable('Columns12')->value;?>
">
						<div class="form-group mgb40">
							<h3 id='mn-subhd-h3'>Category Parent Page</h3>
							<label form='EditForm' for="EditCategoryDesc" class="mgb10"><span class="emph vertalignm">Category Parent Content</span>
							<?php echo $_smarty_tpl->getVariable('TipAdminGeoCatParentContent')->value;?>

							</label>
							<textarea form='EditForm' name='EditCategoryDesc' id='EditCategoryDesc' class='tinymce form-control hgt250'><?php echo $_smarty_tpl->getVariable('catDetails')->value['CategoryDesc'];?>
</textarea>
						</div>
					</div>
				</div>

				<!--=====FEATURED IMAGE=====-->
        <?php echo $_smarty_tpl->getVariable('FeaturedImageUploadGeoP')->value;?>


        
        <script>
          function safe_tags( str ) {
          return String( str )
          .replace( /&/g, '&amp;' )
          .replace( /"/g, '&quot;' )
          .replace( /'/g, '&#39;' )
          .replace( /</g, '&lt;' )
          .replace( />/g, '&gt;' );
          }
          var btn = document.getElementById('upload-btn'),
          wrap = document.getElementById('pic-progress-wrap'),
          picBox = document.getElementById('picbox'),
          errBox = document.getElementById('errormsg'),
          feedImage = document.getElementById('EditFeedImageParent');
          var uploader = new ss.SimpleUpload({
          button: btn,
          url: '/ajax/adminuploader.php',
          progressUrl: '/ajax/adminuploadprogress.php',
          name: 'uploadfile',
          data: {customname: "<?php echo $_smarty_tpl->getVariable('catDetails')->value['SearchCategoryID'];?>
", dirname: "geos"},
          multiple: true,
          maxUploads: 2,
          maxSize: 210,
          allowedExtensions: ['jpg', 'jpeg', 'png', 'gif'],
          accept: 'image/*',
          hoverClass: 'btn-hover',
          focusClass: 'active',
          disabledClass: 'disabled',
          responseType: 'json',
          onExtError: function(filename, extension) {
          alert(filename + ' is not a permitted file type.'+"\n\n"+' Only png, jpg, and gif files are allowed.');
          },
          onSizeError: function(filename, fileSize) {
          alert(filename + ' has a file size that is too big. 200KB is the max file size for a featured geocategory image. Reduce the file size of your image and try again. Thanks!');
          },
          onSubmit: function(filename, ext) {
          var prog = document.createElement('div'),
          outer = document.createElement('div'),
          bar = document.createElement('div'),
          size = document.createElement('div');
          prog.className = 'prog';
          size.className = 'size';
          outer.className = 'progress progress-striped active';
          bar.className = 'progress-bar progress-bar-success';
          outer.appendChild(bar);
          prog.innerHTML = '<span style="vertical-align:middle;">'+safe_tags(filename)+' - </span>';
          prog.appendChild(size);
          prog.appendChild(outer);
          wrap.appendChild(prog); // 'wrap' is an element on the page
          this.setProgressBar(bar);
          this.setProgressContainer(prog);
          this.setFileSizeBox(size);
          errBox.innerHTML = '';
          btn.value = 'Choose feed image';
          },
          startXHR: function() {
          // Dynamically add a "Cancel" button to be displayed when upload begins
          // By doing it here ensures that it will only be added in browses which
          // support cancelling uploads
          var abort = document.createElement('button');
          wrap.appendChild(abort);
          abort.className = 'btn btn-small btn-info';
          abort.innerHTML = 'Cancel';
          // Adds click event listener that will cancel the upload
          // The second argument is whether the button should be removed after the upload
          // true = yes, remove abort button after upload
          // false/default = do not remove
          this.setAbortBtn(abort, true);
          },
          onComplete: function(filename, response) {
          if (!response) {
          errBox.innerHTML = 'Unable to upload file';
          return;
          }
          if (response.success === true) {
          feedImage.value = '/img/search/geos/'+response.file;
          } else {
          if (response.msg)  {
          errBox.innerHTML = response.msg;
          } else {
          errBox.innerHTML = 'Unable to upload file';
          }
          }
          }
          });
        </script>
        

        <div class="row">
          <div class="<?php echo $_smarty_tpl->getVariable('Columns12')->value;?>
">
            <div class="form-group">
							<label form='EditForm' for="EditCategoryDesc" class="mgb20 disp-b">
              <span class="fntsz13 vertalignm fntsty-i">Use <span class="emph">~seoimage~</span> variable tag for image placement!</span>
							<?php echo $_smarty_tpl->getVariable('TipAdminGeoCatVariableSEOImagePt')->value;?>

							</label>
              <label for="EditFeedImageParent" class="">Featured Image (for Parent Page)</label>
              <input type='text' class='text-input form-control' id='EditFeedImageParent' name='EditFeedImageParent' value='<?php echo $_smarty_tpl->getVariable('catDetails')->value['FeedImageParent'];?>
' />
            </div>
          </div>
        </div>

        <div class='row'>
          <div class='col-xs-9 col-sm-9 col-md-11 col-lg-11'>
            <?php if ($_smarty_tpl->getVariable('catDetails')->value['FeedImageParent']==''){?><?php echo $_smarty_tpl->getVariable('GeocatImagePreviewLabel')->value;?>
<?php }else{ ?><?php echo $_smarty_tpl->getVariable('ImagePreviewLabel')->value;?>
<?php }?>
          </div>
          <div class='col-xs-4 col-sm-4 col-md-2 col-lg-2'>
            <a class='' href='<?php if ($_smarty_tpl->getVariable('catDetails')->value['FeedImageParent']==''){?>/rfimg/image-placeholder.png<?php }else{ ?><?php echo $_smarty_tpl->getVariable('catDetails')->value['FeedImageParent'];?>
<?php }?>' title='' target='_blank'>
            <img class='featImgPreview' src='<?php if ($_smarty_tpl->getVariable('catDetails')->value['FeedImageParent']==''){?>/rfimg/image-placeholder.png<?php }else{ ?><?php echo $_smarty_tpl->getVariable('catDetails')->value['FeedImageParent'];?>
<?php }?>' alt='<?php echo $_smarty_tpl->getVariable('catDetails')->value['CategoryName'];?>
 Image' title='<?php echo $_smarty_tpl->getVariable('catDetails')->value['CategoryName'];?>
 Image' /></a>
          </div>
        </div><!-- /Featured image -->

				<div class="row">
					<div class="<?php echo $_smarty_tpl->getVariable('Columns12')->value;?>
">
						<div class="form-group">
							<button form='EditForm' class='<?php echo $_smarty_tpl->getVariable('ButtonSaveClasses')->value;?>
 fntsz12' type='submit' name='save' value='Save'>UPDATE IMAGE</button>
						</div>
					</div>
				</div>
        
				<div class="row">
					<div class="<?php echo $_smarty_tpl->getVariable('Columns12')->value;?>
">
						<div class="form-group mgt30">
							<button form='EditForm' class='<?php echo $_smarty_tpl->getVariable('ButtonSaveClasses')->value;?>
' type='submit' name='save' value='Save'>SAVE GEOCATEGORY PARENT PAGE</button>
						</div>
					</div>
				</div>
        <hr id='gcState' class="mgt40 mgb20" />

				<!--=====GEOCATEGORY STATE PAGE (INTRO)=====-->
				<div class="row">
					<div class="<?php echo $_smarty_tpl->getVariable('Columns12')->value;?>
">
						<div class="form-group">
							<h3 id='mn-subhd-h3' class=''>GeoCategory State Page</h3>
							<label form='EditForm' for="EditStateInit" class=""><span class="emph vertalignm">GeoCategory State Content (Intro)</span>
							<?php echo $_smarty_tpl->getVariable('TipAdminGeoCatStateContent1')->value;?>

							</label>
							<label form='EditForm' for="EditStateInit" class="mgb20 disp-b"><span class="fntsz13 vertalignm fntsty-i">Use ~region~ variable tag</span>
							<?php echo $_smarty_tpl->getVariable('TipAdminGeoCatVariableRegionSt')->value;?>

							</label>
							<textarea form='EditForm' name='EditStateInit' id='EditStateInit' class='tinymce form-control hgt250'><?php echo $_smarty_tpl->getVariable('catDetails')->value['StateInit'];?>
</textarea>
						</div>
					</div>
				</div>

				<!--=====GEOCATEGORY STATE PAGE (STATIC)=====-->
				<div class="row">
					<div class="<?php echo $_smarty_tpl->getVariable('Columns12')->value;?>
">
						<div class="form-group mgb40">
							<label form='EditForm' for="EditStateDesc" class="mgt10 mgb10"><span class="emph vertalignm">GeoCategory State Content (Static)</span>
							<?php echo $_smarty_tpl->getVariable('TipAdminGeoCatStateContent2')->value;?>

							</label>
							<textarea form='EditForm' name='EditStateDesc' id='EditStateDesc' class='tinymce form-control hgt250'><?php echo $_smarty_tpl->getVariable('catDetails')->value['StateDesc'];?>
</textarea>
						</div>
					</div>
				</div>

				<!--=====FEATURED IMAGE=====-->
        <?php echo $_smarty_tpl->getVariable('FeaturedImageUploadGeoS')->value;?>


        
        <script>

          var btn2 = document.getElementById('upload-btn2'),
          wrap2 = document.getElementById('pic-progress-wrap2'),
          picBox2 = document.getElementById('picbox2'),
          errBox2 = document.getElementById('errormsg2'),
          feedImage2 = document.getElementById('EditFeedImageState');
          var uploader2 = new ss.SimpleUpload({
          button: btn2,
          url: '/ajax/adminuploader.php',
          progressUrl: '/ajax/adminuploadprogress.php',
          name: 'uploadfile',
          data: {customname: "<?php echo $_smarty_tpl->getVariable('catDetails')->value['SearchCategoryID'];?>
", dirname: "geos"},
          multiple: true,
          maxUploads: 2,
          maxSize: 210,
          allowedExtensions: ['jpg', 'jpeg', 'png', 'gif'],
          accept: 'image/*',
          hoverClass: 'btn-hover',
          focusClass: 'active',
          disabledClass: 'disabled',
          responseType: 'json',
          onExtError: function(filename, extension) {
          alert(filename + ' is not a permitted file type.'+"\n\n"+' Only png, jpg, and gif files are allowed.');
          },
          onSizeError: function(filename, fileSize) {
          alert(filename + ' has a file size that is too big. 200KB is the max file size for a featured geocategory image. Reduce the file size of your image and try again. Thanks!');
          },
          onSubmit: function(filename, ext) {
          var prog2 = document.createElement('div'),
          outer2 = document.createElement('div'),
          bar2 = document.createElement('div'),
          size2 = document.createElement('div');
          prog2.className = 'prog';
          size2.className = 'size';
          outer2.className = 'progress progress-striped active';
          bar2.className = 'progress-bar progress-bar-success';
          outer2.appendChild(bar2);
          prog2.innerHTML = '<span style="vertical-align:middle;">'+safe_tags(filename)+' - </span>';
          prog2.appendChild(size2);
          prog2.appendChild(outer2);
          wrap2.appendChild(prog2); // 'wrap' is an element on the page
          this.setProgressBar(bar2);
          this.setProgressContainer(prog2);
          this.setFileSizeBox(size2);
          errBox2.innerHTML = '';
          btn2.value = 'Choose feed image';
          },
          startXHR: function() {
          // Dynamically add a "Cancel" button to be displayed when upload begins
          // By doing it here ensures that it will only be added in browses which
          // support cancelling uploads
          var abort2 = document.createElement('button');
          wrap2.appendChild(abort2);
          abort2.className = 'btn btn-small btn-info';
          abort2.innerHTML = 'Cancel';
          // Adds click event listener that will cancel the upload
          // The second argument is whether the button should be removed after the upload
          // true = yes, remove abort button after upload
          // false/default = do not remove
          this.setAbortBtn(abort2, true);
          },
          onComplete: function(filename, response) {
          if (!response) {
          errBox2.innerHTML = 'Unable to upload file';
          return;
          }
          if (response.success === true) {
          feedImage2.value = '/img/search/geos/'+response.file;
          } else {
          if (response.msg)  {
          errBox2.innerHTML = response.msg;
          } else {
          errBox2.innerHTML = 'Unable to upload file';
          }
          }
          }
          });
        </script>
        

        <div class="row">
          <div class="<?php echo $_smarty_tpl->getVariable('Columns12')->value;?>
">
            <div class="form-group">
							<label form='EditForm' for="EditStateInit" class="mgb20 disp-b">
              <span class="fntsz13 vertalignm fntsty-i">Use <span class="emph">~seoimage~</span> variable tag for image placement!</span>
							<?php echo $_smarty_tpl->getVariable('TipAdminGeoCatVariableSEOImageSt')->value;?>

							</label>
              <label for="EditFeedImageState" class="">Featured Image (for State Page)</label>
              <input type='text' class='text-input form-control' id='EditFeedImageState' name='EditFeedImageState' value='<?php echo $_smarty_tpl->getVariable('catDetails')->value['FeedImageState'];?>
' />
            </div>
          </div>
        </div>

        <div class='row'>
          <div class='col-xs-9 col-sm-9 col-md-11 col-lg-11'>
            <?php if ($_smarty_tpl->getVariable('catDetails')->value['FeedImageState']==''){?><?php echo $_smarty_tpl->getVariable('GeocatImagePreviewLabel')->value;?>
<?php }else{ ?><?php echo $_smarty_tpl->getVariable('ImagePreviewLabel')->value;?>
<?php }?>
          </div>
          <div class='col-xs-4 col-sm-4 col-md-2 col-lg-2'>
            <a class='' href='<?php if ($_smarty_tpl->getVariable('catDetails')->value['FeedImageState']==''){?>/rfimg/image-placeholder.png<?php }else{ ?><?php echo $_smarty_tpl->getVariable('catDetails')->value['FeedImageState'];?>
<?php }?>' title='' target='_blank'>
            <img class='featImgPreview' src='<?php if ($_smarty_tpl->getVariable('catDetails')->value['FeedImageState']==''){?>/rfimg/image-placeholder.png<?php }else{ ?><?php echo $_smarty_tpl->getVariable('catDetails')->value['FeedImageState'];?>
<?php }?>' alt='<?php echo $_smarty_tpl->getVariable('catDetails')->value['CategoryName'];?>
 Image' title='<?php echo $_smarty_tpl->getVariable('catDetails')->value['CategoryName'];?>
 Image' /></a>
          </div>
        </div><!-- /Featured image -->

				<div class="row">
					<div class="<?php echo $_smarty_tpl->getVariable('Columns12')->value;?>
">
						<div class="form-group">
							<button form='EditForm' class='<?php echo $_smarty_tpl->getVariable('ButtonSaveClasses')->value;?>
 fntsz12' type='submit' name='save' value='Save'>UPDATE IMAGE</button>
						</div>
					</div>
				</div>
        
				<div class="row">
					<div class="<?php echo $_smarty_tpl->getVariable('Columns12')->value;?>
">
						<div class="form-group mgt30">
							<button form='EditForm' class='<?php echo $_smarty_tpl->getVariable('ButtonSaveClasses')->value;?>
' type='submit' name='save' value='Save'>SAVE GEOCATEGORY STATE PAGE</button>
						</div>
					</div>
				</div>
        <hr id='gcCity' class="mgt40 mgb20" />

				<!--=====GEOCATEGORY CITY PAGE (INTRO)=====-->
				<div class="row">
					<div class="<?php echo $_smarty_tpl->getVariable('Columns12')->value;?>
">
						<div class="form-group">
							<h3 id='mn-subhd-h3' class='mgt40'>GeoCategory City Page</h3>
							<label form='EditForm' for="EditCityInit" class=""><span class="emph vertalignm">GeoCategory City Content (Intro)</span>
							<?php echo $_smarty_tpl->getVariable('TipAdminGeoCatCityContent1')->value;?>

							</label>
							<label form='EditForm' for="EditCityInit" class="mgb20 disp-b"><span class="fntsz13 vertalignm fntsty-i">Use ~region~ variable tag</span>
							<?php echo $_smarty_tpl->getVariable('TipAdminGeoCatVariableRegionCt')->value;?>

							</label>
							<textarea form='EditForm' name='EditCityInit' id='EditCityInit' class='tinymce form-control hgt250'><?php echo $_smarty_tpl->getVariable('catDetails')->value['CityInit'];?>
</textarea>
						</div>
					</div>
				</div>

				<!--=====GEOCATEGORY CITY PAGE (STATIC)=====-->
				<div class="row">
					<div class="<?php echo $_smarty_tpl->getVariable('Columns12')->value;?>
">
						<div class="form-group mgb40">
							<label form='EditForm' for="EditCityDesc" class="mgt10 mgb10"><span class="emph vertalignm">GeoCategory City Content (Static)</span>
							<?php echo $_smarty_tpl->getVariable('TipAdminGeoCatCityContent2')->value;?>

							</label>
							<textarea form='EditForm' name='EditCityDesc' id='EditCityDesc' class='tinymce form-control hgt250'><?php echo $_smarty_tpl->getVariable('catDetails')->value['CityDesc'];?>
</textarea>
						</div>
					</div>
				</div>

				<!--=====FEATURED IMAGE=====-->
        <?php echo $_smarty_tpl->getVariable('FeaturedImageUploadGeoC')->value;?>


        
        <script>

          var btn3 = document.getElementById('upload-btn3'),
          wrap3 = document.getElementById('pic-progress-wrap3'),
          picBox3 = document.getElementById('picbox3'),
          errBox3 = document.getElementById('errormsg3'),
          feedImage3 = document.getElementById('EditFeedImageCity');
          var uploader3 = new ss.SimpleUpload({
          button: btn3,
          url: '/ajax/adminuploader.php',
          progressUrl: '/ajax/adminuploadprogress.php',
          name: 'uploadfile',
          data: {customname: "<?php echo $_smarty_tpl->getVariable('catDetails')->value['SearchCategoryID'];?>
", dirname: "geos"},
          multiple: true,
          maxUploads: 2,
          maxSize: 210,
          allowedExtensions: ['jpg', 'jpeg', 'png', 'gif'],
          accept: 'image/*',
          hoverClass: 'btn-hover',
          focusClass: 'active',
          disabledClass: 'disabled',
          responseType: 'json',
          onExtError: function(filename, extension) {
          alert(filename + ' is not a permitted file type.'+"\n\n"+' Only png, jpg, and gif files are allowed.');
          },
          onSizeError: function(filename, fileSize) {
          alert(filename + ' has a file size that is too big. 200KB is the max file size for a featured geocategory image. Reduce the file size of your image and try again. Thanks!');
          },
          onSubmit: function(filename, ext) {
          var prog3 = document.createElement('div'),
          outer3 = document.createElement('div'),
          bar3 = document.createElement('div'),
          size3 = document.createElement('div');
          prog3.className = 'prog';
          size3.className = 'size';
          outer3.className = 'progress progress-striped active';
          bar3.className = 'progress-bar progress-bar-success';
          outer3.appendChild(bar3);
          prog3.innerHTML = '<span style="vertical-align:middle;">'+safe_tags(filename)+' - </span>';
          prog3.appendChild(size3);
          prog3.appendChild(outer3);
          wrap3.appendChild(prog3); // 'wrap' is an element on the page
          this.setProgressBar(bar3);
          this.setProgressContainer(prog3);
          this.setFileSizeBox(size3);
          errBox3.innerHTML = '';
          btn3.value = 'Choose feed image';
          },
          startXHR: function() {
          // Dynamically add a "Cancel" button to be displayed when upload begins
          // By doing it here ensures that it will only be added in browses which
          // support cancelling uploads
          var abort3 = document.createElement('button');
          wrap3.appendChild(abort3);
          abort3.className = 'btn btn-small btn-info';
          abort3.innerHTML = 'Cancel';
          // Adds click event listener that will cancel the upload
          // The second argument is whether the button should be removed after the upload
          // true = yes, remove abort button after upload
          // false/default = do not remove
          this.setAbortBtn(abort3, true);
          },
          onComplete: function(filename, response) {
          if (!response) {
          errBox3.innerHTML = 'Unable to upload file';
          return;
          }
          if (response.success === true) {
          feedImage3.value = '/img/search/geos/'+response.file;
          } else {
          if (response.msg)  {
          errBox3.innerHTML = response.msg;
          } else {
          errBox3.innerHTML = 'Unable to upload file';
          }
          }
          }
          });
        </script>
        

        <div class="row">
          <div class="<?php echo $_smarty_tpl->getVariable('Columns12')->value;?>
">
            <div class="form-group">
							<label form='EditForm' for="EditCityInit" class="mgb20 disp-b">
              <span class="fntsz13 vertalignm fntsty-i">Use <span class="emph">~seoimage~</span> variable tag for image placement!</span>
							<?php echo $_smarty_tpl->getVariable('TipAdminGeoCatVariableSEOImageCt')->value;?>

							</label>
              <label for="EditFeedImageCity" class="">Featured Image (for City Page)</label>
              <input type='text' class='text-input form-control' id='EditFeedImageCity' name='EditFeedImageCity' value='<?php echo $_smarty_tpl->getVariable('catDetails')->value['FeedImageCity'];?>
' />
            </div>
          </div>
        </div>

        <div class='row'>
          <div class='col-xs-9 col-sm-9 col-md-11 col-lg-11'>
            <?php if ($_smarty_tpl->getVariable('catDetails')->value['FeedImageCity']==''){?><?php echo $_smarty_tpl->getVariable('GeocatImagePreviewLabel')->value;?>
<?php }else{ ?><?php echo $_smarty_tpl->getVariable('ImagePreviewLabel')->value;?>
<?php }?>
          </div>
          <div class='col-xs-4 col-sm-4 col-md-2 col-lg-2'>
            <a class='' href='<?php if ($_smarty_tpl->getVariable('catDetails')->value['FeedImageCity']==''){?>/rfimg/image-placeholder.png<?php }else{ ?><?php echo $_smarty_tpl->getVariable('catDetails')->value['FeedImageCity'];?>
<?php }?>' title='' target='_blank'>
            <img class='featImgPreview' src='<?php if ($_smarty_tpl->getVariable('catDetails')->value['FeedImageCity']==''){?>/rfimg/image-placeholder.png<?php }else{ ?><?php echo $_smarty_tpl->getVariable('catDetails')->value['FeedImageCity'];?>
<?php }?>' alt='<?php echo $_smarty_tpl->getVariable('catDetails')->value['CategoryName'];?>
 Image' title='<?php echo $_smarty_tpl->getVariable('catDetails')->value['CategoryName'];?>
 Image' /></a>
          </div>
        </div><!-- /Featured image -->

				<div class="row">
					<div class="<?php echo $_smarty_tpl->getVariable('Columns12')->value;?>
">
						<div class="form-group">
							<button form='EditForm' class='<?php echo $_smarty_tpl->getVariable('ButtonSaveClasses')->value;?>
 fntsz12' type='submit' name='save' value='Save'>UPDATE IMAGE</button>
						</div>
					</div>
				</div>
        
				<div class="row">
					<div class="<?php echo $_smarty_tpl->getVariable('Columns12')->value;?>
">
						<div class="form-group mgt30">
							<button form='EditForm' class='<?php echo $_smarty_tpl->getVariable('ButtonSaveClasses')->value;?>
' type='submit' name='save' value='Save'>SAVE GEOCATEGORY CITY PAGE</button>
						</div>
					</div>
				</div>
        
        			</form>
			<?php echo $_smarty_tpl->getVariable('WordCounterEmbed')->value;?>

		</div>
	</div>
</div>
<hr id='gcAlt' class="mgt40 mgb40" />
<div class='pos-rel clearboth'></div>

<!--=====ALT INTRO'S FOR GEOCATEGORY CITY PAGES=====-->
<div class="content-box row" style=''>
	<div class="<?php echo $_smarty_tpl->getVariable('Columns12')->value;?>
">
		<h3 id='mn-subhd-h3' class='mgt20 mgb20'>Alternate Intros for GeoCategory City Pages <?php echo $_smarty_tpl->getVariable('TipAdminGeoCatAltIntros')->value;?>
</h3>
		<form id='BulkForm' name='BulkForm' onsubmit='return doHelper("BulkForm","searchcategory","outer_content",1,"",0);'>
			<input form='BulkForm' type='hidden' name='Action' value='viewBulkAddContent' />
			<input form='BulkForm' type='hidden' name='CatID' value='<?php echo $_smarty_tpl->getVariable('catDetails')->value['SearchCategoryID'];?>
' />
		</form>
		<a form='BulkForm' href='/protected/categoryadmin/' onclick="$('#BulkForm').submit();return false;" class="btn btn-default mgb30">Add Alternate Intros in Bulk</a>
	</div>

	<div class="content-box-content <?php echo $_smarty_tpl->getVariable('Columns12')->value;?>
">
		<div style='position:relative;' id='ContentList'>
			<form id='AddContentForm' name='AddContentForm' onsubmit='return doHelper("AddContentForm","searchcategory","outer_content",1,"",0);'>
				<input form='AddContentForm' type='hidden' name='Action' value='addContent' />
				<input form='AddContentForm' type='hidden' name='SearchCategoryID' value='<?php echo $_smarty_tpl->getVariable('catDetails')->value['SearchCategoryID'];?>
' />
				<div class="row">
					<div class="<?php echo $_smarty_tpl->getVariable('Columns12')->value;?>
">
						<div class="form-group">
							<label form='AddContentForm' for="RegionState" class="">Alternate Intro for City Pages of Which State?</label>
							<select form='AddContentForm' name='RegionState' class='form-control' required=''>
								<option value=''>--Select State--</option>
								<?php  $_smarty_tpl->tpl_vars['myState'] = new Smarty_Variable;
 $_from = $_smarty_tpl->getVariable('stateList')->value; if (!is_array($_from) && !is_object($_from)) { settype($_from, 'array');}
if (count($_from) > 0){
    foreach ($_from as $_smarty_tpl->tpl_vars['myState']->key => $_smarty_tpl->tpl_vars['myState']->value){
?>
								<option value='<?php echo $_smarty_tpl->tpl_vars['myState']->value;?>
'><?php echo $_smarty_tpl->tpl_vars['myState']->value;?>
</option>
								<?php }} ?>
							</select>
						</div>
					</div>
				</div>

				<div class="row">
					<div class="<?php echo $_smarty_tpl->getVariable('Columns12')->value;?>
">
						<div class="form-group">
							<label form='AddContentForm' for="RegionStatePart" class="">For City Pages Within Which Geographical Area?</label>
							<select form='AddContentForm' name='RegionStatePart' class='form-control' required=''>
								<option value=''>--Geographical Area--</option>
								<option value='Northern'>Northern</option>
								<option value='Southern'>Southern</option>
								<option value='Eastern'>Eastern</option>
								<option value='Western'>Western</option>
								<option value='Central'>Central</option>
							</select>
						</div>
					</div>
				</div>

				<div class="row mgb10">
					<div class="<?php echo $_smarty_tpl->getVariable('Columns12')->value;?>
">
						<div class="form-group mgb20">
							<label form='AddContentForm' for="CustomText" class="mgb10 mgt10"><span class="emph vertalignm">Alternate Intro Content</span></label>
							<textarea form='AddContentForm' name='CustomText' class='tinymce form-control hgt250'></textarea>
						</div>
					</div>
				</div>

				<div class="row">
					<div class="<?php echo $_smarty_tpl->getVariable('Columns12')->value;?>
">
						<div class="form-group">
							<button form='AddContentForm' class='<?php echo $_smarty_tpl->getVariable('ButtonSaveClasses')->value;?>
' type='submit' name='save' value='Save'>UPDATE/SAVE ALTERNATE INTRO</button>
						</div>
					</div>
				</div>
			</form>

			<!--List of Completed Alt Intro's-->
			<hr class="mgt40 mgb40" />
			<h3 id='mn-subhd-h3' class='mgt10 fntsz19'>List of Completed Alternate Intros</h3>
			<table id='sorttable' cellspacing='1' class='tablesorter table table-condensed table-striped'>
				<thead>
					<tr>
						<th>Select</th>
						<th>State</th>
						<th>State Area</th>
					</tr>
				</thead>
				<tbody>
					<?php  $_smarty_tpl->tpl_vars['myContent'] = new Smarty_Variable;
 $_from = $_smarty_tpl->getVariable('contentList')->value; if (!is_array($_from) && !is_object($_from)) { settype($_from, 'array');}
if (count($_from) > 0){
    foreach ($_from as $_smarty_tpl->tpl_vars['myContent']->key => $_smarty_tpl->tpl_vars['myContent']->value){
?>
					<tr>
						<td>
							<form id='ViewContentForm<?php echo $_smarty_tpl->tpl_vars['myContent']->value['ContentID'];?>
' name='ViewContentForm<?php echo $_smarty_tpl->tpl_vars['myContent']->value['ContentID'];?>
' onsubmit='return doHelper("ViewContentForm<?php echo $_smarty_tpl->tpl_vars['myContent']->value['ContentID'];?>
","searchcategory","outer_content",1,"",0);'>
								<input form='ViewContentForm<?php echo $_smarty_tpl->tpl_vars['myContent']->value['ContentID'];?>
' type='hidden' name='Action' value='viewEditContent' />
								<input form='ViewContentForm<?php echo $_smarty_tpl->tpl_vars['myContent']->value['ContentID'];?>
' type='hidden' name='ContentID' value='<?php echo $_smarty_tpl->tpl_vars['myContent']->value['ContentID'];?>
' />
								<input form='ViewContentForm<?php echo $_smarty_tpl->tpl_vars['myContent']->value['ContentID'];?>
' type='hidden' name='CatID' value='<?php echo $_smarty_tpl->tpl_vars['myContent']->value['SearchCategoryID'];?>
' />
							</form>
							<a href='#' onclick="$('#ViewContentForm<?php echo $_smarty_tpl->tpl_vars['myContent']->value['ContentID'];?>
').submit();return false;">View/Edit</a>
						</td>
						<td><?php echo $_smarty_tpl->tpl_vars['myContent']->value['RegionState'];?>
</td>
						<td><?php echo $_smarty_tpl->tpl_vars['myContent']->value['RegionStatePart'];?>
</td>
					</tr>
					<?php }} ?>
				</tbody>
			</table>
		</div>
	</div>
</div>
<hr id='gcSec' class="mgt20 mgb40" />
<div class='pos-rel clearboth'></div>

<!--Article Sections/Feeds-->
<div class='content-box row'>
	<div class='<?php echo $_smarty_tpl->getVariable('Columns12')->value;?>
'>
		<h3 id='mn-subhd-h3' class='fntsz21 mgb10'>Section List
			<?php echo $_smarty_tpl->getVariable('TipAdminSectionChoose')->value;?>

		</h3>
	</div>
	<div class='content-box-content <?php echo $_smarty_tpl->getVariable('Columns12')->value;?>
 mgb30'>
		<div style='position:relative;' id='FeedList'>

			<form id='AddFeedForm' name='AddFeedForm' onsubmit='return doHelper("AddFeedForm","searchcategory","outer_content",1,"",0);'>
				<input form='AddFeedForm' type='hidden' name='Action' value='addFeed' />
				<input form='AddFeedForm' type='hidden' name='SearchCategoryID' value='<?php echo $_smarty_tpl->getVariable('catDetails')->value['SearchCategoryID'];?>
' />
				<input form='AddFeedForm' type='hidden' name='RegionState' value='' />
				<input form='AddFeedForm' type='hidden' name='RegionStatePart' value='' />
				<div class="row">
					<div class="<?php echo $_smarty_tpl->getVariable('Columns12')->value;?>
">
						<div class="form-group">
							<label form='AddFeedForm' for="FeedID" class="">Choose Section to Include this GeoCategory</label>
							<div class="form-inline">
								<select form='AddFeedForm' name='FeedID' class='form-control form-inline mgt5 mgb5 mgr8 wdt200'>
									<option value='0'>--Select Section--</option>
									<?php  $_smarty_tpl->tpl_vars['myFeed'] = new Smarty_Variable;
 $_from = $_smarty_tpl->getVariable('feedList')->value; if (!is_array($_from) && !is_object($_from)) { settype($_from, 'array');}
if (count($_from) > 0){
    foreach ($_from as $_smarty_tpl->tpl_vars['myFeed']->key => $_smarty_tpl->tpl_vars['myFeed']->value){
?>
									<option value='<?php echo $_smarty_tpl->tpl_vars['myFeed']->value['FeedID'];?>
'><?php echo $_smarty_tpl->tpl_vars['myFeed']->value['FeedName'];?>
</option>
									<?php }} ?>
								</select>
								<input form='AddFeedForm' type='button' class='btn btn-default mgt5 mgb5' onclick='return doHelper("AddFeedForm","searchcategory","outer_content",1,"",0);' value='add to section'/>
							</div>
						</div>
					</div>
				</div>
			</form>

      <div class="sectionIncludes mgb5">GeoCategory is Included in Section(s)</div>
			<?php  $_smarty_tpl->tpl_vars['myCatFeed'] = new Smarty_Variable;
 $_from = $_smarty_tpl->getVariable('catFeedList')->value; if (!is_array($_from) && !is_object($_from)) { settype($_from, 'array');}
if (count($_from) > 0){
    foreach ($_from as $_smarty_tpl->tpl_vars['myCatFeed']->key => $_smarty_tpl->tpl_vars['myCatFeed']->value){
?>
			<div class='pos-rel clearboth'></div>
			<form id='EditFeedForm<?php echo $_smarty_tpl->tpl_vars['myCatFeed']->value['CategoryRegionFeedID'];?>
' name='EditFeedForm<?php echo $_smarty_tpl->tpl_vars['myCatFeed']->value['CategoryRegionFeedID'];?>
' onsubmit='return doHelper("EditFeedForm<?php echo $_smarty_tpl->tpl_vars['myCatFeed']->value['CategoryRegionFeedID'];?>
","searchcategory","outer_content",1,"",0);'>
				<input form='EditFeedForm<?php echo $_smarty_tpl->tpl_vars['myCatFeed']->value['CategoryRegionFeedID'];?>
' type='hidden' name='Action' value='delFeed' />
				<input form='EditFeedForm<?php echo $_smarty_tpl->tpl_vars['myCatFeed']->value['CategoryRegionFeedID'];?>
' type='hidden' name='CategoryRegionFeedID' value='<?php echo $_smarty_tpl->tpl_vars['myCatFeed']->value['CategoryRegionFeedID'];?>
' />
				<input form='EditFeedForm<?php echo $_smarty_tpl->tpl_vars['myCatFeed']->value['CategoryRegionFeedID'];?>
' type='hidden' name='SearchCategoryID' value='<?php echo $_smarty_tpl->getVariable('myContent')->value['SearchCategoryID'];?>
' />
				<input form='EditFeedForm<?php echo $_smarty_tpl->tpl_vars['myCatFeed']->value['CategoryRegionFeedID'];?>
' type='hidden' name='EditRegionState' value='' />
				<input form='EditFeedForm<?php echo $_smarty_tpl->tpl_vars['myCatFeed']->value['CategoryRegionFeedID'];?>
' type='hidden' name='RegionStatePart' value='' />
				<div class="row">
					<div class="<?php echo $_smarty_tpl->getVariable('Columns12')->value;?>
">
						<div class="form-group mgb5">
							<div class="form-inline">
								<select form='EditFeedForm<?php echo $_smarty_tpl->tpl_vars['myCatFeed']->value['CategoryRegionFeedID'];?>
' name='FeedID' class='form-control form-inline mgb0 mgt5 mgr8 wdtp35'>
									<option value='0'>--Select Feed--</option>
									<?php  $_smarty_tpl->tpl_vars['myFeed'] = new Smarty_Variable;
 $_from = $_smarty_tpl->getVariable('feedList')->value; if (!is_array($_from) && !is_object($_from)) { settype($_from, 'array');}
if (count($_from) > 0){
    foreach ($_from as $_smarty_tpl->tpl_vars['myFeed']->key => $_smarty_tpl->tpl_vars['myFeed']->value){
?>
									<option <?php if ($_smarty_tpl->tpl_vars['myFeed']->value['FeedID']==$_smarty_tpl->tpl_vars['myCatFeed']->value['FeedID']){?>SELECTED<?php }?> value='<?php echo $_smarty_tpl->tpl_vars['myFeed']->value['FeedID'];?>
'><?php echo $_smarty_tpl->tpl_vars['myFeed']->value['FeedName'];?>
</option>
									<?php }} ?>
								</select>
								<button form='EditFeedForm<?php echo $_smarty_tpl->tpl_vars['myCatFeed']->value['CategoryRegionFeedID'];?>
' class='btn btn-danger mgb0 mgt5' type='submit' name='remove' value='Save'>REMOVE FROM SECTION</button>
							</div>
						</div>
					</div>
				</div>
			</form>
			<?php }} ?>
		</div>

    <!--Bottom Page SubNav-->
    <div class="row">
      <div class='<?php echo $_smarty_tpl->getVariable('Columns12')->value;?>
 mgt40'>
        <div class='dashButtons pdl0 pdr1'><a class='dashButton btn btn-default fntsz14 lnhgt1 mgb2 pdt6 pdb6 pdl10 pdr10' href='/protected/categoryadmin/#gcTop' title='Go to Top of Page' target=''>Go to Top of Page
        &nbsp;<i class="fa fa-caret-up" aria-hidden="true"></i></a></div>
        <div class='dashButtons pdl0 pdr1'><a class='dashButton btn btn-default fntsz14 lnhgt1 mgb2 pdt6 pdb6 pdl10 pdr10' href='/protected/categoryadmin/#gcState' title='Go to GeoCategory State' target=''>Go to GeoCategory State
        &nbsp;<i class="fa fa-caret-up" aria-hidden="true"></i></a></div>
        <div class='dashButtons pdl0 pdr1'><a class='dashButton btn btn-default fntsz14 lnhgt1 mgb2 pdt6 pdb6 pdl10 pdr10' href='/protected/categoryadmin/#gcCity' title='Go to GeoCategory City' target=''>Go to GeoCategory City
        &nbsp;<i class="fa fa-caret-up" aria-hidden="true"></i></a></div>
        <div class='dashButtons pdl0 pdr1'><a class='dashButton btn btn-default fntsz14 lnhgt1 mgb2 pdt6 pdb6 pdl10 pdr10' href='/protected/categoryadmin/#gcAlt' title='Go to Alternate Intros' target=''>Go to Alternate Intros
        &nbsp;<i class="fa fa-caret-up" aria-hidden="true"></i></a></div>
      </div>
    </div>
	</div>
</div>
<div class='pos-rel clearboth'></div>
