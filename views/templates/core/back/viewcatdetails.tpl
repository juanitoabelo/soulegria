{strip}

	<div id='gcTop' class="content-box row">
		<div class="col-sm-12">

			<!-- Top Page SubNav -->
			<div class="row">
				<div class='col-sm-12 mgb20'>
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

			<h3 id='mn-subhd-h3' class='fntsz21'>Edit: <span class='clr-primary'>{$catDetails.CategoryName}{$TipLinkSEOTips}</span></h3>

		</div>

		<div class="content-box-content col-sm-12">
			<div style='position:relative;' id='CatDetails'>
				<form id='EditForm' name='EditForm' onsubmit='return doHelper("EditForm","searchcategory","outer_content",1,"",0);'>
					<input form='EditForm' type='hidden' id='SearchCategoryID' name='SearchCategoryID' value='{$catDetails.SearchCategoryID}' />
					<input form='EditForm' type='hidden' id='Action' name='Action' value='edit' />

					<!-- GEOCATEGORY URL -->
					<div class="row">
						<div class="col-sm-12">
							<div class="form-group">
								<label form='EditForm' for="GeoCategoryURL" class='hidden-xs hidden-sm'>GeoCategory URL</label>
								<label form='EditForm' for="GeoCategoryURL" class='hidden-md hidden-lg'>View Your GeoCategory</label>
								<span class='fntsz14 form-control hidden-xs hidden-sm'>{$THEFULLURL}g/{$catDetails.DomainKey}/<span class='pdl6 pdr6'>&ndash;</span><i class='fntsz13 pdr1'>Preview GeoCategory</i><a href='{$THEFULLURL}g/{$catDetails.DomainKey}/' target='_blank' class='faHlp fa-eye'></a></span>
								<span class='fntsz14 form-control hidden-md hidden-lg'>Preview GeoCategory Page <a href='{$THEFULLURL}g/{$catDetails.DomainKey}/' target='_blank' class='faHlp fa-eye'></a></span>
							</div>
						</div>
					</div>

					<!-- GEOCATEGORY TITLE -->
					<div class="row">
						<div class="col-sm-12">
							<div class="form-group">
								<label form='EditForm' for="EditCategoryName" class=""><span class="emph vertalignm">GeoCategory Title</span>
								{$TipAdminGeoCatTitle}
								</label>
								<input form='EditForm' name='EditCategoryName' required='' type='text' class='text-input form-control' minlength='6' maxlength='60' value='{$catDetails.CategoryName}' />
							</div>
						</div>
					</div>
					<hr class="mgt20 mgb20" />

					<!-- GEOCATEGORY PARENT PAGE -->
					<div class="row">
						<div class="col-sm-12">
							<div class="form-group mgb40">
								<h3 id='mn-subhd-h3'>Category Parent Page</h3>
								<label form='EditForm' for="EditCategoryDesc" class="mgb10"><span class="emph vertalignm">Category Parent Content</span>
								{$TipAdminGeoCatParentContent}
								</label>
								<textarea form='EditForm' name='EditCategoryDesc' id='EditCategoryDesc' class='tinymce form-control hgt250'>{$catDetails.CategoryDesc}</textarea>
							</div>
						</div>
					</div>

					<!-- FEATURED IMAGE -->
					{$FeaturedImageUploadGeoP}

					{literal}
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
						data: {customname: "{/literal}{$catDetails.SearchCategoryID}{literal}", dirname: "geos"},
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
					{/literal}

					<div class="row">
						<div class="col-sm-12">
							<div class="form-group">
								<label form='EditForm' for="EditCategoryDesc" class="mgb20 disp-b">
								<span class="fntsz13 vertalignm fntsty-i">Use <span class="emph">~seoimage~</span> variable tag for image placement!</span>
								{$TipAdminGeoCatVariableSEOImagePt}
								</label>
								<label for="EditFeedImageParent" class="">Featured Image (for Parent Page)</label>
								<input type='text' class='text-input form-control' id='EditFeedImageParent' name='EditFeedImageParent' value='{$catDetails.FeedImageParent}' />
							</div>
						</div>
					</div>

					<div class='row'>
						<div class='col-xs-9 col-sm-9 col-md-11 col-lg-11'>
							{if $catDetails.FeedImageParent == ''}{$GeocatImagePreviewLabel}{else}{$ImagePreviewLabel}{/if}
						</div>
						<div class='col-xs-4 col-sm-4 col-md-2 col-lg-2'>
							<a class='' href='{if $catDetails.FeedImageParent == ''}/rfimg/image-placeholder.png{else}{$catDetails.FeedImageParent}{/if}' title='' target='_blank'>
							<img class='featImgPreview' src='{if $catDetails.FeedImageParent == ''}/rfimg/image-placeholder.png{else}{$catDetails.FeedImageParent}{/if}' alt='{$catDetails.CategoryName} Image' title='{$catDetails.CategoryName} Image' /></a>
						</div>
					</div><!-- /Featured image -->

					<div class="row">
						<div class="col-sm-12">
							<div class="form-group">
								<button form='EditForm' class='{$ButtonSaveClasses} fntsz12' type='submit' name='save' value='Save'>UPDATE IMAGE</button>
							</div>
						</div>
					</div>

					<div class="row">
						<div class="col-sm-12">
							<div class="form-group mgt30">
								<button form='EditForm' class='{$ButtonSaveClasses}' type='submit' name='save' value='Save'>SAVE GEOCATEGORY PARENT PAGE</button>
							</div>
						</div>
					</div>

					<hr id='gcState' class="mgt40 mgb20" />

					<!-- GEOCATEGORY STATE PAGE (INTRO) -->
					<div class="row">
						<div class="col-sm-12">
							<div class="form-group">
								<h3 id='mn-subhd-h3' class=''>GeoCategory State Page</h3>
								<label form='EditForm' for="EditStateInit" class=""><span class="emph vertalignm">GeoCategory State Content (Intro)</span>
								{$TipAdminGeoCatStateContent1}
								</label>
								<label form='EditForm' for="EditStateInit" class="mgb20 disp-b"><span class="fntsz13 vertalignm fntsty-i">Use ~region~ variable tag</span>
								{$TipAdminGeoCatVariableRegionSt}
								</label>
								<textarea form='EditForm' name='EditStateInit' id='EditStateInit' class='tinymce form-control hgt250'>{$catDetails.StateInit}</textarea>
							</div>
						</div>
					</div>

					<!-- GEOCATEGORY STATE PAGE (STATIC) -->
					<div class="row">
						<div class="col-sm-12">
							<div class="form-group mgb40">
								<label form='EditForm' for="EditStateDesc" class="mgt10 mgb10"><span class="emph vertalignm">GeoCategory State Content (Static)</span>
								{$TipAdminGeoCatStateContent2}
								</label>
								<textarea form='EditForm' name='EditStateDesc' id='EditStateDesc' class='tinymce form-control hgt250'>{$catDetails.StateDesc}</textarea>
							</div>
						</div>
					</div>

					<!-- FEATURED IMAGE -->
					{$FeaturedImageUploadGeoS}

					{literal}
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
						data: {customname: "{/literal}{$catDetails.SearchCategoryID}{literal}", dirname: "geos"},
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
					{/literal}

					<div class="row">
						<div class="col-sm-12">
							<div class="form-group">
								<label form='EditForm' for="EditStateInit" class="mgb20 disp-b">
								<span class="fntsz13 vertalignm fntsty-i">Use <span class="emph">~seoimage~</span> variable tag for image placement!</span>
								{$TipAdminGeoCatVariableSEOImageSt}
								</label>
								<label for="EditFeedImageState" class="">Featured Image (for State Page)</label>
								<input type='text' class='text-input form-control' id='EditFeedImageState' name='EditFeedImageState' value='{$catDetails.FeedImageState}' />
							</div>
						</div>
					</div>

					<div class='row'>
						<div class='col-xs-9 col-sm-9 col-md-11 col-lg-11'>
							{if $catDetails.FeedImageState == ''}{$GeocatImagePreviewLabel}{else}{$ImagePreviewLabel}{/if}
						</div>
						<div class='col-xs-4 col-sm-4 col-md-2 col-lg-2'>
							<a class='' href='{if $catDetails.FeedImageState == ''}/rfimg/image-placeholder.png{else}{$catDetails.FeedImageState}{/if}' title='' target='_blank'>
							<img class='featImgPreview' src='{if $catDetails.FeedImageState == ''}/rfimg/image-placeholder.png{else}{$catDetails.FeedImageState}{/if}' alt='{$catDetails.CategoryName} Image' title='{$catDetails.CategoryName} Image' /></a>
						</div>
					</div><!-- /Featured image -->

					<div class="row">
						<div class="col-sm-12">
							<div class="form-group">
								<button form='EditForm' class='{$ButtonSaveClasses} fntsz12' type='submit' name='save' value='Save'>UPDATE IMAGE</button>
							</div>
						</div>
					</div>

					<div class="row">
						<div class="col-sm-12">
							<div class="form-group mgt30">
								<button form='EditForm' class='{$ButtonSaveClasses}' type='submit' name='save' value='Save'>SAVE GEOCATEGORY STATE PAGE</button>
							</div>
						</div>
					</div>

					<hr id='gcCity' class="mgt40 mgb20" />

					<!-- GEOCATEGORY CITY PAGE (INTRO) -->
					<div class="row">
						<div class="col-sm-12">
							<div class="form-group">
								<h3 id='mn-subhd-h3' class='mgt40'>GeoCategory City Page</h3>
								<label form='EditForm' for="EditCityInit" class=""><span class="emph vertalignm">GeoCategory City Content (Intro)</span>
								{$TipAdminGeoCatCityContent1}
								</label>
								<label form='EditForm' for="EditCityInit" class="mgb20 disp-b"><span class="fntsz13 vertalignm fntsty-i">Use ~region~ variable tag</span>
								{$TipAdminGeoCatVariableRegionCt}
								</label>
								<textarea form='EditForm' name='EditCityInit' id='EditCityInit' class='tinymce form-control hgt250'>{$catDetails.CityInit}</textarea>
							</div>
						</div>
					</div>

					<!-- GEOCATEGORY CITY PAGE (STATIC) -->
					<div class="row">
						<div class="col-sm-12">
							<div class="form-group mgb40">
								<label form='EditForm' for="EditCityDesc" class="mgt10 mgb10"><span class="emph vertalignm">GeoCategory City Content (Static)</span>
								{$TipAdminGeoCatCityContent2}
								</label>
								<textarea form='EditForm' name='EditCityDesc' id='EditCityDesc' class='tinymce form-control hgt250'>{$catDetails.CityDesc}</textarea>
							</div>
						</div>
					</div>

					<!-- FEATURED IMAGE -->
					{$FeaturedImageUploadGeoC}

					{literal}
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
						data: {customname: "{/literal}{$catDetails.SearchCategoryID}{literal}", dirname: "geos"},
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
					{/literal}

					<div class="row">
						<div class="col-sm-12">
							<div class="form-group">
								<label form='EditForm' for="EditCityInit" class="mgb20 disp-b">
								<span class="fntsz13 vertalignm fntsty-i">Use <span class="emph">~seoimage~</span> variable tag for image placement!</span>
								{$TipAdminGeoCatVariableSEOImageCt}
								</label>
								<label for="EditFeedImageCity" class="">Featured Image (for City Page)</label>
								<input type='text' class='text-input form-control' id='EditFeedImageCity' name='EditFeedImageCity' value='{$catDetails.FeedImageCity}' />
							</div>
						</div>
					</div>

					<div class='row'>
						<div class='col-xs-9 col-sm-9 col-md-11 col-lg-11'>
							{if $catDetails.FeedImageCity == ''}{$GeocatImagePreviewLabel}{else}{$ImagePreviewLabel}{/if}
						</div>
						<div class='col-xs-4 col-sm-4 col-md-2 col-lg-2'>
							<a class='' href='{if $catDetails.FeedImageCity == ''}/rfimg/image-placeholder.png{else}{$catDetails.FeedImageCity}{/if}' title='' target='_blank'>
							<img class='featImgPreview' src='{if $catDetails.FeedImageCity == ''}/rfimg/image-placeholder.png{else}{$catDetails.FeedImageCity}{/if}' alt='{$catDetails.CategoryName} Image' title='{$catDetails.CategoryName} Image' /></a>
						</div>
					</div><!-- /Featured image -->

					<div class="row">
						<div class="col-sm-12">
							<div class="form-group">
								<button form='EditForm' class='{$ButtonSaveClasses} fntsz12' type='submit' name='save' value='Save'>UPDATE IMAGE</button>
							</div>
						</div>
					</div>

					<div class="row">
						<div class="col-sm-12">
							<div class="form-group mgt30">
								<button form='EditForm' class='{$ButtonSaveClasses}' type='submit' name='save' value='Save'>SAVE GEOCATEGORY CITY PAGE</button>
							</div>
						</div>
					</div>

					{*!----- blocked content -------
					<!-- SUBCATEGORY PARENT PAGE 
						<div class="row">
						<div class="col-sm-12">
						<div class="form-group">
						<h3 id='mn-subhd-h3' class='mgt40'>SubCategory Parent Page</h3>
						<hr class="mgt15 mgb10" />
						<label form='EditForm' for="EditSubCatInit" class="mgb2"><span class="fntsz16 lnhgt8 fntwgt5 vertalignm">SubCategory Parent Page</span>
						<span id="ngcSubCat" data-templatename="helpfulTip" data-title="
						<div class='template'>
						<h4>The SubCategory Parent Page</h4>
						<p class=''>The subcategory page, like the GeoCategory pages, can also be reproduced with <i class='fntsty-i'>countless pages</i> on the <i class='emph-i'>same category topic</i>. However, instead of targeting geo-locations (e.g., states, cities, counties), the subcategory page will target <i class='emph-i'>&ldquo;sub-topical&rdquo;</i> terms and keywords being searched online. And the number of <i class='fntsty-i'>&ldquo;subcategories&rdquo;</i> you can create from this subcategory <i class='fntsty-i'>&ldquo;parent page&rdquo;</i> are essentially limitless!</p>
						<p class=''>For example, if your category topic is <i class='fntsty-i'>&ldquo;Where to Buy an iPhone,&rdquo;</i> a subcategory (published from the <a href='/protected/subcatadmin/#subCatAdmin' title='See SubCategory Admin Section' target='' class='clr-primary'>SubCategory Admin section</a>) might be <i class='fntsty-i'>&ldquo;Where to Buy an iPhone <span class='emph'>Case</span>&rdquo;</i> (<i class='emph'>Case</i> being the sub-topic, or the <i class='fntsty-i'>subcategory</i>).</p>
						<p class=''>So in essence, the geographical region (such as San Diego, CA) is simply replaced by the sub-topic <i class='fntsty-i'>&ldquo;Case.&rdquo;</i> What&rsquo;s more, you might continue reproducing this page with additional subcategories such as, <i class='fntsty-i'>&ldquo;Screen Protector,&rdquo;</i> <i class='fntsty-i'>&ldquo;Sync Cable,&rdquo;</i> <i class='fntsty-i'>&ldquo;7 Plus,&rdquo;</i> so on and so forth. As you can see, the sky's the limit.</p>
						</div>
						" data-location="top-right" data-opacity="1" data-textalign="left" data-margin="3" data-padding="4" data-width="700" data-shadow="1" data-delay="1" data-trigger="click" class="faTxt fa-info-circle">
						</span>
						<script type="text/javascript">$("#ngcSubCat").LiteTooltip();</script>
						</label>
						<label form='EditForm' for="EditSubCatInit" class="mgb10 disp-b"><span class="fntsz13 vertalignm fntsty-i">Use the ~subcat~ &amp; ~subcattext~ variable tags (functional ONLY in Non-Geo SubCategory pages).</span>
						<span id="subcatTag" data-templatename="stickyNote" data-title="
						<div class='template'>
						<h4>Heading</h4>
						<p class=''>TooltipContent</p>
						<p class=''>TooltipContent</p>
						<p class=''>TooltipContent</p>
						</div>
						" data-location="right" data-opacity="1" data-textalign="left" data-margin="3" data-padding="4" data-width="700" data-shadow="1" data-delay="1" data-trigger="click" class="faNote fa-sticky-note-o"></span>
						<script type="text/javascript">$("#subcatTag").LiteTooltip();</script>
						</label>
						<textarea form='EditForm' name='EditSubCatInit' id='EditSubCatInit' class='tinymce form-control'>{$catDetails.SubCatInit}</textarea>
						</div>
						</div>
						</div> /SubCategory Parent Page-->
					-------------------------------------!*}

				</form>
				{$WordCounterEmbed}
			</div>
		</div>
	</div>

	<hr id='gcAlt' class="mgt40 mgb40" />

	<div class='pos-rel clearboth'></div>

	<!-- ALT INTRO'S FOR GEOCATEGORY CITY PAGES -->
	<div class="content-box row" style=''>
		<div class="col-sm-12">

			<h3 id='mn-subhd-h3' class='mgt20 mgb20'>Alternate Intros for GeoCategory City Pages {$TipAdminGeoCatAltIntros}</h3>

			<form id='BulkForm' name='BulkForm' onsubmit='return doHelper("BulkForm","searchcategory","outer_content",1,"",0);'>
				<input form='BulkForm' type='hidden' name='Action' value='viewBulkAddContent' />
				<input form='BulkForm' type='hidden' name='CatID' value='{$catDetails.SearchCategoryID}' />
			</form>

			<a form='BulkForm' href='/protected/categoryadmin/' onclick="{literal}$('#BulkForm').submit();return false;{/literal}" class="btn btn-default mgb30">Add Alternate Intros in Bulk</a>
		</div>

		<div class="content-box-content col-sm-12">
			<div style='position:relative;' id='ContentList'>
				<form id='AddContentForm' name='AddContentForm' onsubmit='return doHelper("AddContentForm","searchcategory","outer_content",1,"",0);'>
					<input form='AddContentForm' type='hidden' name='Action' value='addContent' />
					<input form='AddContentForm' type='hidden' name='SearchCategoryID' value='{$catDetails.SearchCategoryID}' />

					<div class="row">
						<div class="col-sm-12">
							<div class="form-group">
								<label form='AddContentForm' for="RegionState" class="">Alternate Intro for City Pages of Which State?</label>
								<select form='AddContentForm' name='RegionState' class='form-control' required=''>
									<option value=''>--Select State--</option>
									{foreach from=$stateList item=myState}
									<option value='{$myState}'>{$myState}</option>
									{/foreach}
								</select>
							</div>
						</div>
					</div>

					<div class="row">
						<div class="col-sm-12">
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
						<div class="col-sm-12">
							<div class="form-group mgb20">
								<label form='AddContentForm' for="CustomText" class="mgb10 mgt10"><span class="emph vertalignm">Alternate Intro Content</span></label>
								<textarea form='AddContentForm' name='CustomText' class='tinymce form-control hgt250'></textarea>
							</div>
						</div>
					</div>

					<div class="row">
						<div class="col-sm-12">
							<div class="form-group">
								<button form='AddContentForm' class='{$ButtonSaveClasses}' type='submit' name='save' value='Save'>UPDATE/SAVE ALTERNATE INTRO</button>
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
						{foreach from=$contentList item=myContent}
						<tr>
							<td>
								<form id='ViewContentForm{$myContent.ContentID}' name='ViewContentForm{$myContent.ContentID}' onsubmit='return doHelper("ViewContentForm{$myContent.ContentID}","searchcategory","outer_content",1,"",0);'>
									<input form='ViewContentForm{$myContent.ContentID}' type='hidden' name='Action' value='viewEditContent' />
									<input form='ViewContentForm{$myContent.ContentID}' type='hidden' name='ContentID' value='{$myContent.ContentID}' />
									<input form='ViewContentForm{$myContent.ContentID}' type='hidden' name='CatID' value='{$myContent.SearchCategoryID}' />
								</form>
								<a href='#' onclick="{literal}$('#ViewContentForm{/literal}{$myContent.ContentID}{literal}').submit();return false;{/literal}">View/Edit</a>
							</td>
							<td>{$myContent.RegionState}</td>
							<td>{$myContent.RegionStatePart}</td>
						</tr>
						{/foreach}
					</tbody>
				</table>

			</div>
		</div>
	</div>

	<hr id='gcSec' class="mgt20 mgb40" />

	<div class='pos-rel clearboth'></div>

	<!--Article Sections/Feeds-->
	<div class='content-box row'>

		<div class='col-sm-12'>
			<h3 id='mn-subhd-h3' class='fntsz21 mgb10'>Section List
				{$TipAdminSectionChoose}
			</h3>
		</div>

		<div class='content-box-content col-sm-12 mgb30'>
			<div style='position:relative;' id='FeedList'>

				<form id='AddFeedForm' name='AddFeedForm' onsubmit='return doHelper("AddFeedForm","searchcategory","outer_content",1,"",0);'>
					<input form='AddFeedForm' type='hidden' name='Action' value='addFeed' />
					<input form='AddFeedForm' type='hidden' name='SearchCategoryID' value='{$catDetails.SearchCategoryID}' />
					<input form='AddFeedForm' type='hidden' name='RegionState' value='' />
					<input form='AddFeedForm' type='hidden' name='RegionStatePart' value='' />

					<div class="row">
						<div class="col-sm-12">
							<div class="form-group">
								<label form='AddFeedForm' for="FeedID" class="">Choose Section to Include this GeoCategory</label>
								<div class="form-inline">
									<select form='AddFeedForm' name='FeedID' class='form-control form-inline mgt5 mgb5 mgr8 wdt200'>
										<option value='0'>--Select Section--</option>
										{foreach from=$feedList item=myFeed}
										<option value='{$myFeed.FeedID}'>{$myFeed.FeedName}</option>
										{/foreach}
									</select>
									<input form='AddFeedForm' type='button' class='btn btn-default mgt5 mgb5' onclick='return doHelper("AddFeedForm","searchcategory","outer_content",1,"",0);' value='add to section'/>
								</div>
							</div>
						</div>
					</div>

				</form>

				<div class="sectionIncludes mgb5">GeoCategory is Included in Section(s)</div>

				{foreach from=$catFeedList item=myCatFeed}
				<div class='pos-rel clearboth'></div>

				<form id='EditFeedForm{$myCatFeed.CategoryRegionFeedID}' name='EditFeedForm{$myCatFeed.CategoryRegionFeedID}' onsubmit='return doHelper("EditFeedForm{$myCatFeed.CategoryRegionFeedID}","searchcategory","outer_content",1,"",0);'>
					<input form='EditFeedForm{$myCatFeed.CategoryRegionFeedID}' type='hidden' name='Action' value='delFeed' />
					<input form='EditFeedForm{$myCatFeed.CategoryRegionFeedID}' type='hidden' name='CategoryRegionFeedID' value='{$myCatFeed.CategoryRegionFeedID}' />
					<input form='EditFeedForm{$myCatFeed.CategoryRegionFeedID}' type='hidden' name='SearchCategoryID' value='{$myContent.SearchCategoryID}' />
					<input form='EditFeedForm{$myCatFeed.CategoryRegionFeedID}' type='hidden' name='EditRegionState' value='' />
					<input form='EditFeedForm{$myCatFeed.CategoryRegionFeedID}' type='hidden' name='RegionStatePart' value='' />
					<div class="row">
						<div class="col-sm-12">
							<div class="form-group mgb5">
								<div class="form-inline">
									<select form='EditFeedForm{$myCatFeed.CategoryRegionFeedID}' name='FeedID' class='form-control form-inline mgb0 mgt5 mgr8 wdtp35'>
										<option value='0'>--Select Feed--</option>
										{foreach from=$feedList item=myFeed}
										<option {if $myFeed.FeedID == $myCatFeed.FeedID}SELECTED{/if} value='{$myFeed.FeedID}'>{$myFeed.FeedName}</option>
										{/foreach}
									</select>
									<button form='EditFeedForm{$myCatFeed.CategoryRegionFeedID}' class='btn btn-danger mgb0 mgt5' type='submit' name='remove' value='Save'>REMOVE FROM SECTION</button>
								</div>
							</div>
						</div>
					</div>
				</form>
				{/foreach}
			</div>

			<!--Bottom Page SubNav-->
			<div class="row">
				<div class='col-sm-12 mgt40'>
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
{/strip}