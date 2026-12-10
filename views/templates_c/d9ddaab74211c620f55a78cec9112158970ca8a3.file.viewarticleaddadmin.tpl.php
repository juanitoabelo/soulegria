<?php /* Smarty version Smarty3-RC3, created on 2019-05-01 14:21:08
         compiled from "/var/www/html/cdp/views/templates//core/back/viewarticleaddadmin.tpl" */ ?>
<?php /*%%SmartyHeaderCode:4894271345cc9ffb4056e20-13892341%%*/if(!defined('SMARTY_DIR')) exit('no direct access allowed');
$_smarty_tpl->decodeProperties(array (
  'file_dependency' => 
  array (
    'd9ddaab74211c620f55a78cec9112158970ca8a3' => 
    array (
      0 => '/var/www/html/cdp/views/templates//core/back/viewarticleaddadmin.tpl',
      1 => 1554925899,
    ),
  ),
  'nocache_hash' => '4894271345cc9ffb4056e20-13892341',
  'function' => 
  array (
  ),
  'has_nocache_code' => false,
)); /*/%%SmartyHeaderCode%%*/?>
<div class="content-box row">
	<div class="col-md-12">
		<h3 id='mn-subhd-h3'>Add New Article <?php echo $_smarty_tpl->getVariable('TipAdminArticleAdd')->value;?>
<?php echo $_smarty_tpl->getVariable('TipLinkSEOTips')->value;?>
</h3>
	</div>
	<div class="col-md-12">
		<form id='AddArticle' name='AddArticle' onsubmit='return doHelper("AddArticle","SearchArticle","outer_content",1,"",0);'>
			<input form='AddArticle' type='hidden' id='Action' name='Action' value='add' />
			<input form='AddArticle' type='hidden' name='ListingID' value='0' />
			<input form='AddArticle' type='hidden' name='UserID' value='<?php echo $_smarty_tpl->getVariable('userID')->value;?>
' />
			<input form='AddArticle' type='hidden' name='IsAdmin' value='1' />
			<input form='AddArticle' type='hidden' id='submitbtn' name='submitbtn' value='publish' />
      
      <!--=====PAGE TITLE=====-->
			<div class="row">
				<div class="col-md-12">
					<div class="form-group">
						<label form='AddArticle' for="ArticleTitle" class="mgb10"><span class="emph vertalignm">New Article Title/URL: <i class='fntsz14 fntwgt4 clr-dgry pdl2'>See Tooltip before saving!</i></span>
              <?php echo $_smarty_tpl->getVariable('TipAdminArticleAddTitle')->value;?>

            </label>
						<input pattern='[^\x22\x27~!@#$%&*()_={}[\]:;,\.<>?/|]+' required='' form='AddArticle' type='text' class='text-input form-control' name='ArticleTitle' title='If you get this error message, it&rsquo;s because you included special characters (not allowed)' value='' maxlength='75' minlength='10' />
					</div>
				</div>
			</div>
      
      <!--=====PAGE CONTENT=====-->
			<div class="row">
				<div class="col-md-12">
					<div class="form-group mgb30">
            <hr class="mgt15 mgb15" />
						<label form='AddArticle' for="ArticleText" class="mgb10"><span class="emph vertalignm">New Article Content</span>
              <?php echo $_smarty_tpl->getVariable('TipAdminArticleAddContent')->value;?>

            </label>
						<textarea form='AddArticle' name='ArticleText' id='ArticleText' class='tinymce form-control hgt300'></textarea>
					</div>
				</div>
			</div>
      
			<div class="row">
				<div class="col-md-12">
					<div class="form-group">
						<button form='AddArticle' class="<?php echo $_smarty_tpl->getVariable('ButtonSaveClasses')->value;?>
" type="submit" name="save" value="Save" onclick=\'$("#submitbtn").val("save");\'>SAVE NEW ARTICLE</button>
            <!--
						<button form='AddArticle' type='submit' class="btn btn-primary form-inline pull-right mgr6" name='preview' value='Preview' onclick='$("#submitbtn").val("preview");' >Preview</button>
						<button form='AddArticle' type='submit' class="btn btn-primary form-inline pull-right mgr6" name='publish' value='Publish' onclick='$("#submitbtn").val("publish");' >Publish</button>
            -->
					</div>
				</div>
			</div>
		</form>
    <?php echo $_smarty_tpl->getVariable('WordCounterEmbed')->value;?>

	</div>
</div>