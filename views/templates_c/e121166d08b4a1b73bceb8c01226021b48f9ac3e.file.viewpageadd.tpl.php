<?php /* Smarty version Smarty3-RC3, created on 2019-08-21 08:49:04
         compiled from "/var/www/html/canopy/views/templates//core/back/viewpageadd.tpl" */ ?>
<?php /*%%SmartyHeaderCode:82857658959d5a23912cf28-73797734%%*/if(!defined('SMARTY_DIR')) exit('no direct access allowed');
$_smarty_tpl->decodeProperties(array (
  'file_dependency' => 
  array (
    'e121166d08b4a1b73bceb8c01226021b48f9ac3e' => 
    array (
      0 => '/var/www/html/canopy/views/templates//core/back/viewpageadd.tpl',
      1 => 1554925899,
    ),
  ),
  'nocache_hash' => '82857658959d5a23912cf28-73797734',
  'function' => 
  array (
  ),
  'has_nocache_code' => false,
)); /*/%%SmartyHeaderCode%%*/?>
<div class="content-box row">
	<div class="<?php echo $_smarty_tpl->getVariable('Columns12')->value;?>
">
		<h3 id='mn-subhd-h3'>Add New Page <?php echo $_smarty_tpl->getVariable('TipAdminPagesAdd')->value;?>
<?php echo $_smarty_tpl->getVariable('TipLinkSEOTips')->value;?>
</h3>
	</div>
	<div class="<?php echo $_smarty_tpl->getVariable('Columns12')->value;?>
">
  
		<form id='AddPage' name='AddPage' onsubmit='return doHelper("AddPage","Page","outer_content",1,"",0);'>
			<input form='AddPage' type='hidden' id='Action' name='Action' value='add' />
			<input form='AddPage' type='hidden' name="MetaDesc" value='' />
			<input form='AddPage' type='hidden' name='OtherTags' value='' />
      
      <!--=====PAGE TITLE=====-->
			<div class="row">
				<div class="<?php echo $_smarty_tpl->getVariable('Columns12')->value;?>
">
					<div class="form-group">
						<label form='AddPage' for="PageTitle" class="mgb10"><span class="emph vertalignm">New Page Title/URL: <i class='fntsz14 fntwgt4 clr-dgry pdl2'>See Tooltip before saving!</i></span>
              <?php echo $_smarty_tpl->getVariable('TipAdminPagesAddTitle')->value;?>

            </label>
            <input form='AddPage' name='PageTitle' pattern='[^\x22\x27~!@#$%&*()_={}[\]:;,\.<>?/|]+' required='' type='text' class='text-input form-control' title='If you get this error message, it&rsquo;s because you included special characters (not allowed)' value='' maxlength='75' minlength='4' />
					</div>
				</div>
			</div><!--/Page Title-->

      <!--=====PAGE CONTENT=====-->
			<div class="row">
				<div class="<?php echo $_smarty_tpl->getVariable('Columns12')->value;?>
">
					<div class="form-group mgb10">
            <hr class="mgt15 mgb15" />
						<label form='AddPage' for="PageHTML" class="mgb10"><span class="emph vertalignm">New Page Content</span>
              <?php echo $_smarty_tpl->getVariable('TipAdminPagesAddContent')->value;?>

            </label>
						<textarea form='AddPage' name='PageHTML' id='PageHTML' class='tinymce form-control hgt300'></textarea>
					</div>
				</div>
			</div><!--/Page Content-->
    
      <!--=====FEATURED IMAGE=====
      <?php echo $_smarty_tpl->getVariable('FeaturedImageUploadButton')->value;?>


      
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
        feedImage = document.getElementById('EditHeadImage');
        var uploader = new ss.SimpleUpload({
        button: btn,
        url: '/ajax/adminuploader.php',
        progressUrl: '/ajax/adminuploadprogress.php',
        name: 'uploadfile',
        data: {customname: "<?php echo $_smarty_tpl->getVariable('pageDetails')->value['PageID'];?>
", dirname: "pages"},
        multiple: true,
        maxUploads: 2,
        maxSize: 500,
        allowedExtensions: ['jpg', 'jpeg', 'png', 'gif'],
        accept: 'image/*',
        hoverClass: 'btn-hover',
        focusClass: 'active',
        disabledClass: 'disabled',
        responseType: 'json',
        onExtError: function(filename, extension) {
        alert(filename + ' is not a permitted file type.'+"\n\n"+'Only png, jpg, and gif files are allowed.');
        },
        onSizeError: function(filename, fileSize) {
        alert(filename + ' is too big. (500K max file size)');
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
        feedImage.value = '/img/search/pages/'+response.file;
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
            <label form='AddPage' for="EditFeedImage" class="">Featured Image URL</label>
            <input form='AddPage' type='text' class='text-input form-control' id='EditHeadImage' name='EditHeadImage' value='<?php echo $_smarty_tpl->getVariable('pageDetails')->value['HeadImage'];?>
' />
          </div>
        </div>
      </div>

      <div class='row'>
        <div class='col-xs-4 col-sm-4 col-md-2 col-lg-2'>
            <label form='AddPage' for='ImagePreview' class=''>Preview</label>
            <div class=''>
              <a class='' href='<?php echo $_smarty_tpl->getVariable('pageDetails')->value['HeadImage'];?>
' title='' target='_blank'><img class='featImgPreview' src='<?php if ($_smarty_tpl->getVariable('pageDetails')->value['HeadImage']==''){?>/rfimg/image-placeholder.png<?php }else{ ?><?php echo $_smarty_tpl->getVariable('pageDetails')->value['HeadImage'];?>
<?php }?>' alt='<?php echo $_smarty_tpl->getVariable('pageDetails')->value['PageTitle'];?>
 Image' title='<?php echo $_smarty_tpl->getVariable('pageDetails')->value['PageTitle'];?>
 Image' /></a>
            </div>
        </div>
      </div><!--/Featured Image-->
    
			<div class="row mgt20">
				<div class="<?php echo $_smarty_tpl->getVariable('Columns12')->value;?>
">
					<div class="form-group">
						<button form='AddPage' class='<?php echo $_smarty_tpl->getVariable('ButtonSaveClasses')->value;?>
' type='submit' name='save' value='Save'>SAVE NEW PAGE</button>
					</div>
				</div>
			</div>
		</form>
    <?php echo $_smarty_tpl->getVariable('WordCounterEmbed')->value;?>

	</div>
</div>