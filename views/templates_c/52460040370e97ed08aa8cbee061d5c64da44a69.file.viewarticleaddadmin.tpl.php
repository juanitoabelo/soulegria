<?php /* Smarty version Smarty3-RC3, created on 2024-05-27 10:35:27
         compiled from "/var/www/html/soulegria/views/templates//core/back/viewarticleaddadmin.tpl" */ ?>
<?php /*%%SmartyHeaderCode:961439916654b64f1829b0-64617604%%*/if(!defined('SMARTY_DIR')) exit('no direct access allowed');
$_smarty_tpl->decodeProperties(array (
  'file_dependency' => 
  array (
    '52460040370e97ed08aa8cbee061d5c64da44a69' => 
    array (
      0 => '/var/www/html/soulegria/views/templates//core/back/viewarticleaddadmin.tpl',
      1 => 1696912419,
    ),
  ),
  'nocache_hash' => '961439916654b64f1829b0-64617604',
  'function' => 
  array (
  ),
  'has_nocache_code' => false,
)); /*/%%SmartyHeaderCode%%*/?>
<div class="content-box row"><div class="col-md-12"><h3 id='mn-subhd-h3'>Add New Article <?php echo $_smarty_tpl->getVariable('TipAdminArticleAdd')->value;?>
<?php echo $_smarty_tpl->getVariable('TipLinkSEOTips')->value;?>
</h3></div><div class="col-md-12"><form id='AddArticle' name='AddArticle' onsubmit='return doHelper("AddArticle","SearchArticle","outer_content",1,"",0);'><input form='AddArticle' type='hidden' id='Action' name='Action' value='add' /><input form='AddArticle' type='hidden' name='ListingID' value='0' /><input form='AddArticle' type='hidden' name='UserID' value='<?php echo $_smarty_tpl->getVariable('userID')->value;?>
' /><input form='AddArticle' type='hidden' name='IsAdmin' value='1' /><input form='AddArticle' type='hidden' id='submitbtn' name='submitbtn' value='publish' /><!-- PAGE TITLE --><div class="row"><div class="col-md-12"><div class="form-group"><label form='AddArticle' for="ArticleTitle" class="mgb10"><span class="emph vertalignm">New Article Title/URL: <i class='fntsz14 fntwgt4 clr-dgry pdl2'>See Tooltip before saving!</i></span><?php echo $_smarty_tpl->getVariable('TipAdminArticleAddTitle')->value;?>
</label><input required='' form='AddArticle' type='text' class='text-input form-control' name='ArticleTitle' value='' pattern="[A-Za-z0-9-\s]{10,75}" title="This field can only contain letters, numbers, hyphens, & spaces (min 10 - max 75 characters)." /></div></div></div><!-- PAGE CONTENT --><div class="row"><div class="col-md-12"><div class="form-group mgb30"><hr class="mgt15 mgb15" /><label form='AddArticle' for="ArticleText" class="mgb10"><span class="emph vertalignm">New Article Content</span><?php echo $_smarty_tpl->getVariable('TipAdminArticleAddContent')->value;?>
</label><textarea form='AddArticle' name='ArticleText' id='ArticleText' class='tinymce form-control hgt300'></textarea></div></div></div><div class="row"><div class="col-md-12"><div class="form-group"><button form='AddArticle' class="<?php echo $_smarty_tpl->getVariable('ButtonSaveClasses')->value;?>
" type="submit" name="save" value="Save" onclick=\'$("#submitbtn").val("save");\'>SAVE NEW ARTICLE</button></div></div></div></form><?php echo $_smarty_tpl->getVariable('WordCounterEmbed')->value;?>
</div></div>