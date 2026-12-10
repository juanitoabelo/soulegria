<?php /* Smarty version Smarty3-RC3, created on 2017-10-12 15:41:03
         compiled from "/var/www/html/canopy/views/templates//core/back/viewcatadd.tpl" */ ?>
<?php /*%%SmartyHeaderCode:83298921659dfe16ff39775-47354778%%*/if(!defined('SMARTY_DIR')) exit('no direct access allowed');
$_smarty_tpl->decodeProperties(array (
  'file_dependency' => 
  array (
    '49da3535afa561e8e40788a38378b073abcc3c11' => 
    array (
      0 => '/var/www/html/canopy/views/templates//core/back/viewcatadd.tpl',
      1 => 1506120370,
    ),
  ),
  'nocache_hash' => '83298921659dfe16ff39775-47354778',
  'function' => 
  array (
  ),
  'has_nocache_code' => false,
)); /*/%%SmartyHeaderCode%%*/?>
<div class="content-box row">
	<div class="<?php echo $_smarty_tpl->getVariable('Columns12')->value;?>
">
		<h3 id='mn-subhd-h3'>Add New GeoCategory <?php echo $_smarty_tpl->getVariable('TipAdminGeoCategoryAdd')->value;?>
<?php echo $_smarty_tpl->getVariable('TipLinkSEOTips')->value;?>
</h3>
	</div>
	<div class="<?php echo $_smarty_tpl->getVariable('Columns12')->value;?>
">
		<div class='pos-rel' id='CatDetails'>
			<form id='EditForm' name='EditForm' onsubmit='return doHelper("EditForm","searchcategory","outer_content",1,"",0);'>
				<input form='EditForm' type='hidden' id='CatImage' name='CatImage' value='' />
				<input form='EditForm' type='hidden' id='Action' name='Action' value='add' />
        
				<!--NEW GEOCATEGORY NAME-->
				<div class="row">
					<div class="<?php echo $_smarty_tpl->getVariable('Columns12')->value;?>
">
						<div class="form-group">
							<label form='EditForm' for="CatName" class=""><span class="emph vertalignm">New GeoCategory Title/URL: <i class='fntsz14 fntwgt4 clr-dgry pdl2'>See Tooltip before saving!</i></span>
                <?php echo $_smarty_tpl->getVariable('TipAdminGeoCategoryAddTitle')->value;?>

              </label>
              <input form='EditForm' name='CatName' pattern='[^\x22\x27~!@#$%&*()_={}[\]:;,\.<>?/|]+' required='' type='text' class='text-input form-control' title='If you get this error message, it&rsquo;s because you included special characters (not allowed)' maxlength='60' minlength='6' value='' />
						</div>
					</div>
				</div><!--/GeoCategory Name-->
        <hr class="mgt15 mgb20" />
        
				<!--=====GEOCATEGORY PARENT PAGE=====-->
				<div class="row">
					<div class="<?php echo $_smarty_tpl->getVariable('Columns12')->value;?>
">
						<div class="form-group mgb30">
							<label form='EditForm' for="CatDesc" class="mgb10"><span class="fntsz16 lnhgt8 fntwgt5 vertalignm">New Category Content (Parent Page)</span>
                <?php echo $_smarty_tpl->getVariable('TipAdminGeoCategoryAddContent')->value;?>

							</label>
							<textarea form='EditForm' name='CatDesc' id='CatDesc' class='tinymce form-control hgt250' ></textarea>
						</div>
					</div>
				</div><!--/GeoCategory Parent Page-->
        				<!--=====GEOCATEGORY STATE PAGE (INTRO)=====-->
				<div class="row">
					<div class="<?php echo $_smarty_tpl->getVariable('Columns12')->value;?>
">
						<div class="form-group">
              <hr class="mgt40 mgb10" />
							<label form='EditForm' for="StateInit" class="mgb2"><span class="fntsz16 lnhgt8 fntwgt5 vertalignm">GeoCategory State Page (Intro):</span>
              
							</label>
							<textarea form='EditForm' name='StateInit' id='StateInit' class='tinymce form-control' ></textarea>
						</div>
					</div>
				</div><!--/GeoCategory State Page (Intro)-->
        
				<!--=====GEOCATEGORY STATE PAGE (STATIC)=====-->
				<div class="row">
					<div class="<?php echo $_smarty_tpl->getVariable('Columns12')->value;?>
">
						<div class="form-group">
              <hr class="mgt10 mgb10" />
							<label form='EditForm' for="StateDesc" class="mgb10"><span class="fntsz15 lnhgt8 fntwgt5 vertalignm">GeoCategory State Page (Static):</span>
              
							</label>
							<textarea form='EditForm' name='StateDesc' id='StateDesc' class='tinymce form-control' ></textarea>
						</div>
					</div>
				</div><!--/GeoCategory State Page (Static)-->
        
				<!--=====GEOCATEGORY CITY PAGE (INTRO)=====-->
				<div class="row">
					<div class="<?php echo $_smarty_tpl->getVariable('Columns12')->value;?>
">
						<div class="form-group">
              <hr class="mgt40 mgb10" />
							<label form='EditForm' for="CityInit" class="mgb2"><span class="fntsz16 lnhgt8 fntwgt5 vertalignm">GeoCategory City Page (Intro):</span>
              
							</label>
							<textarea form='EditForm' name='CityInit' id='CityInit' class='tinymce form-control' ></textarea>
						</div>
					</div>
				</div><!--/GeoCategory City Page (Intro)-->
        
				<!--=====GEOCATEGORY CITY PAGE (STATIC)=====-->
				<div class="row">
					<div class="<?php echo $_smarty_tpl->getVariable('Columns12')->value;?>
">
						<div class="form-group">
            <hr class="mgt10 mgb10" />
							<label form='EditForm' for="CityDesc" class="mgb10"><span class="fntsz15 lnhgt8 fntwgt5 vertalignm">GeoCategory City Page (Static):</span>
              
							</label>
							<textarea form='EditForm' name='CityDesc' id='CityDesc' class='tinymce form-control' ></textarea>
						</div>
					</div>
				</div><!--/GeoCategory City Page (Static)-->
        				<div class="row">
					<div class="<?php echo $_smarty_tpl->getVariable('Columns12')->value;?>
">
						<div class="form-group">
							<button form='EditForm' class='<?php echo $_smarty_tpl->getVariable('ButtonSaveClasses')->value;?>
' type='submit' name='save' value='Save'>SAVE NEW GEOCATEGORY</button>
						</div>
					</div>
				</div>
			</form>
      <?php echo $_smarty_tpl->getVariable('WordCounterEmbed')->value;?>

		</div>
	</div>
</div>