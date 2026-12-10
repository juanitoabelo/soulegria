<?php /* Smarty version Smarty3-RC3, created on 2019-04-15 14:54:20
         compiled from "/var/www/html/cdp/views/templates//core/front/bodyfeeditemarticle.tpl" */ ?>
<?php /*%%SmartyHeaderCode:13163978885cb4ef7ca50191-47481255%%*/if(!defined('SMARTY_DIR')) exit('no direct access allowed');
$_smarty_tpl->decodeProperties(array (
  'file_dependency' => 
  array (
    'c8e7b74199d3327aff9118549d27c281207e03bc' => 
    array (
      0 => '/var/www/html/cdp/views/templates//core/front/bodyfeeditemarticle.tpl',
      1 => 1554925899,
    ),
  ),
  'nocache_hash' => '13163978885cb4ef7ca50191-47481255',
  'function' => 
  array (
  ),
  'has_nocache_code' => false,
)); /*/%%SmartyHeaderCode%%*/?>
<?php if (!is_callable('smarty_modifier_strip_tags')) include '/var/www/html/cdp/views/libs/plugins/modifier.strip_tags.php';
if (!is_callable('smarty_modifier_wordwrap')) include '/var/www/html/cdp/views/libs/plugins/modifier.wordwrap.php';
if (!is_callable('smarty_modifier_truncate')) include '/var/www/html/cdp/views/libs/plugins/modifier.truncate.php';
if (!is_callable('smarty_modifier_date_format')) include '/var/www/html/cdp/views/libs/plugins/modifier.date_format.php';
?><?php $_template = new Smarty_Internal_Template("/custom/front/header.tpl", $_smarty_tpl->smarty, $_smarty_tpl, $_smarty_tpl->cache_id, $_smarty_tpl->compile_id, null, null);
 echo $_template->getRenderedTemplate();?><?php $_template->updateParentVariables(0);?><?php unset($_template);?>
<?php echo $_smarty_tpl->getVariable('ArticlePage')->value;?>
<main id="page-content" class="article"><!-- Article Header --><div id="page-header" class="article parallax lazyBack" style="background-image:url(<?php if ($_smarty_tpl->getVariable('HeaderImgArticle')->value!=''){?><?php echo $_smarty_tpl->getVariable('HeaderImgArticle')->value;?>
<?php }else{ ?><?php echo $_smarty_tpl->getVariable('HeaderImgAll')->value;?>
<?php }?>)"><div class="full-section-overlay-color animated fadeInOpaque5 duration_1_5"></div><div class="container"><div class="row"><div class="col-12 animated fadeInUp delay_5ms duration_1_5"><?php if ($_smarty_tpl->getVariable('pageNum')->value==2){?><h1><a href="/FeedItem/<?php echo $_smarty_tpl->getVariable('articleDetails')->value['DomainKey'];?>
/page/2/" title="<?php echo $_smarty_tpl->getVariable('articleDetails')->value['ArticleTitle'];?>
"><?php echo $_smarty_tpl->getVariable('articleDetails')->value['ArticleTitle'];?>
 - page 2</a></h1><?php }else{ ?><h1><a href="/FeedItem/<?php echo $_smarty_tpl->getVariable('articleDetails')->value['DomainKey'];?>
/" title="<?php echo $_smarty_tpl->getVariable('articleDetails')->value['ArticleTitle'];?>
"><?php echo $_smarty_tpl->getVariable('articleDetails')->value['ArticleTitle'];?>
</a></h1><h2 class="headline-2"><?php echo smarty_modifier_truncate(smarty_modifier_wordwrap(smarty_modifier_strip_tags($_smarty_tpl->getVariable('articleDetails')->value['ArticleText'],true)),180);?>
</h2><?php }?></div><!-- /.col --></div><!-- /.row --></div><!-- /.container --><a class="go-to-section" href="<?php if ($_smarty_tpl->getVariable('pageNum')->value==2){?>/FeedItem/<?php echo $_smarty_tpl->getVariable('articleDetails')->value['DomainKey'];?>
/page/2/#go-to-section<?php }else{ ?><?php echo $_smarty_tpl->getVariable('THEFULLURL')->value;?>
FeedItem/<?php echo $_smarty_tpl->getVariable('articleDetails')->value['DomainKey'];?>
/#go-to-section<?php }?>"><i class="fal fa-angle-down"></i></a></div><!-- /#page-header --><!-- featured image mobile --><?php if ($_smarty_tpl->getVariable('articleDetails')->value['FeedImage']!=''){?><?php if ($_smarty_tpl->getVariable('pageNum')->value!=2){?><div class="container-fluid px-0 hides_992"><div class="row no-gutters"><div class="col-12"><div class="blog-article-thumbnail"><img class="img_object_fit_featured" src="<?php echo $_smarty_tpl->getVariable('articleDetails')->value['FeedImage'];?>
" alt="<?php echo $_smarty_tpl->getVariable('articleDetails')->value['ArticleTitle'];?>
" title="<?php echo $_smarty_tpl->getVariable('articleDetails')->value['ArticleTitle'];?>
" /><div class="date"><?php echo smarty_modifier_date_format($_smarty_tpl->getVariable('articleDetails')->value['PostDate'],"%d");?>
<small><?php echo smarty_modifier_date_format($_smarty_tpl->getVariable('articleDetails')->value['PostDate'],"%B");?>
</small></div></div></div><!-- /.col --></div><!-- /.row --></div><!-- /.container --><?php }?><?php }else{ ?><?php }?><!--== Article Container ==--><div class="container"><div class="row"><div class="col-12 col-lg-9"><div id="go-to-section"></div><!-- begin article --><article class="blog-article animated fadeInUp duration_1_4"><!-- featured image desktop --><?php if ($_smarty_tpl->getVariable('articleDetails')->value['FeedImage']!=''){?><?php if ($_smarty_tpl->getVariable('pageNum')->value!=2){?><div class="blog-article-thumbnail shows_992"><img class="img_object_fit_featured" src="<?php echo $_smarty_tpl->getVariable('articleDetails')->value['FeedImage'];?>
" alt="<?php echo $_smarty_tpl->getVariable('articleDetails')->value['ArticleTitle'];?>
" title="<?php echo $_smarty_tpl->getVariable('articleDetails')->value['ArticleTitle'];?>
" /><div class="date"><?php echo smarty_modifier_date_format($_smarty_tpl->getVariable('articleDetails')->value['PostDate'],"%d");?>
<small><?php echo smarty_modifier_date_format($_smarty_tpl->getVariable('articleDetails')->value['PostDate'],"%B");?>
</small></div></div><?php }?><?php }else{ ?><?php }?><!-- /image --><!-- article details --><div class="blog-article-details<?php if ($_smarty_tpl->getVariable('pageNum')->value==2){?> pdl0<?php }else{ ?><?php }?>"><!-- heading --><p class="post-title<?php if ($_smarty_tpl->getVariable('pageNum')->value==2){?> fntsz22<?php }?>"><?php echo $_smarty_tpl->getVariable('articleDetails')->value['ArticleTitle'];?>
<?php if ($_smarty_tpl->getVariable('pageNum')->value==2){?> (Continued)<?php }?></p><!-- article meta --><h6 class=""><!-- author -->Written by <a href="<?php echo $_smarty_tpl->getVariable('authorDetails')->value['AuthorURL'];?>
" title="Author <?php echo $_smarty_tpl->getVariable('authorDetails')->value['FirstName'];?>
 <?php echo $_smarty_tpl->getVariable('authorDetails')->value['LastName'];?>
"><?php echo $_smarty_tpl->getVariable('authorDetails')->value['FirstName'];?>
 <?php echo $_smarty_tpl->getVariable('authorDetails')->value['LastName'];?>
</a>,&nbsp;<br class="hides_576" /><?php if ($_smarty_tpl->getVariable('pageNum')->value==2){?><!-- date -->Posted on <a href="<?php echo $_smarty_tpl->getVariable('authorDetails')->value['AuthorURL'];?>
" title="Author <?php echo $_smarty_tpl->getVariable('authorDetails')->value['FirstName'];?>
 <?php echo $_smarty_tpl->getVariable('authorDetails')->value['LastName'];?>
"><time datetime="<?php echo $_smarty_tpl->getVariable('articleDetails')->value['PostDate'];?>
"><?php echo smarty_modifier_date_format($_smarty_tpl->getVariable('articleDetails')->value['PostDate'],"%B %e, %Y");?>
</time></a>,&nbsp;<?php }?><!-- section/feed -->in Section <a href="<?php echo $_smarty_tpl->getVariable('THEFULLURL')->value;?>
Feed/<?php echo $_smarty_tpl->getVariable('feedDetails')->value['DomainKey'];?>
/" title="<?php echo $_smarty_tpl->getVariable('feedDetails')->value['FeedName'];?>
"><?php echo $_smarty_tpl->getVariable('feedDetails')->value['FeedName'];?>
</a></h6><!-- /meta --><?php if ($_smarty_tpl->getVariable('pageNum')->value==2){?><div class="mgb30"></div><?php }else{ ?><!-- social sharing --><div class="socialButtons"><div class="addthis_inline_share_toolbox"></div></div><?php }?><!-- article text/content --><section class=" mgb60 clearfix"><?php if ($_smarty_tpl->getVariable('pageNum')->value==2){?><?php echo $_smarty_tpl->getVariable('articleDetails')->value['Page2'];?>
<?php }else{ ?><?php echo $_smarty_tpl->getVariable('articleDetails')->value['ArticleText'];?>
<?php }?></section><!-- pagination --><?php if ($_smarty_tpl->getVariable('isPaged')->value==1){?><?php if ($_smarty_tpl->getVariable('pageNum')->value==2){?><div class="pagInation"><a class="btn btn-danger pageOther mgr20" href="<?php echo $_smarty_tpl->getVariable('THEFULLURL')->value;?>
FeedItem/<?php echo $_smarty_tpl->getVariable('articleDetails')->value['DomainKey'];?>
/"><i class="fal fa-chevron-left pdr3" aria-hidden="true"></i> back to page 1</a><span class="btn pageIndicator">page 2</span></div><?php }else{ ?><p class="is_paged"><i class="fal fa-chevron-down" aria-hidden="true"></i> To continue reading this article scroll down and click on the "View Page 2" button below.</p><div class="pagInation"><span class="btn pageIndicator mgr20">page 1</span><a class="btn btn-danger pageOther" href="<?php echo $_smarty_tpl->getVariable('THEFULLURL')->value;?>
FeedItem/<?php echo $_smarty_tpl->getVariable('articleDetails')->value['DomainKey'];?>
/page/2/">view page 2 <i class="fal fa-chevron-right pdl8" aria-hidden="true"></i></a></div><?php }?><?php }?><!-- /pagination --></div><!-- /.blog-article-details --><!-- author_box --><div class="author_box animated wow fadeInUp"><div class="row no-gutters"><div class="col-3 left"><a href="<?php echo $_smarty_tpl->getVariable('authorDetails')->value['AuthorURL'];?>
" title="<?php echo $_smarty_tpl->getVariable('authorDetails')->value['FirstName'];?>
 <?php echo $_smarty_tpl->getVariable('authorDetails')->value['LastName'];?>
"><img class="lazyload" data-src="<?php echo $_smarty_tpl->getVariable('authorDetails')->value['ImageURL'];?>
" alt="<?php echo $_smarty_tpl->getVariable('authorDetails')->value['FirstName'];?>
 <?php echo $_smarty_tpl->getVariable('authorDetails')->value['LastName'];?>
 profile image" /></a></div><!-- /.col --><div class="col-9 right"><h4><a href="<?php echo $_smarty_tpl->getVariable('authorDetails')->value['AuthorURL'];?>
" title="<?php echo $_smarty_tpl->getVariable('authorDetails')->value['FirstName'];?>
 <?php echo $_smarty_tpl->getVariable('authorDetails')->value['LastName'];?>
">Author: <span><?php echo $_smarty_tpl->getVariable('authorDetails')->value['FirstName'];?>
 <?php echo $_smarty_tpl->getVariable('authorDetails')->value['LastName'];?>
</span></a></h4><div class="social_wrap">Social:<?php if ($_smarty_tpl->getVariable('authorDetails')->value['TwitterURL']!=''){?><a class="twitter" href="<?php echo $_smarty_tpl->getVariable('authorDetails')->value['TwitterURL'];?>
" target="_blank" rel="nofollow" title="Follow <?php echo $_smarty_tpl->getVariable('authorDetails')->value['FirstName'];?>
 <?php echo $_smarty_tpl->getVariable('authorDetails')->value['LastName'];?>
 on Twitter"><i class="fab fa-twitter-square"></i></a><?php }?><?php if ($_smarty_tpl->getVariable('authorDetails')->value['InstaURL']!=''){?><a class="instagram" href="<?php echo $_smarty_tpl->getVariable('authorDetails')->value['InstaURL'];?>
" target="_blank" rel="nofollow" title="Follow <?php echo $_smarty_tpl->getVariable('authorDetails')->value['FirstName'];?>
 <?php echo $_smarty_tpl->getVariable('authorDetails')->value['LastName'];?>
 on instagram"><i class="fab fa-instagram"></i></a><?php }?><?php if ($_smarty_tpl->getVariable('authorDetails')->value['FacebookURL']!=''){?><a class="facebook" href="<?php echo $_smarty_tpl->getVariable('authorDetails')->value['FacebookURL'];?>
" target="_blank" rel="nofollow" title="Follow <?php echo $_smarty_tpl->getVariable('authorDetails')->value['FirstName'];?>
 <?php echo $_smarty_tpl->getVariable('authorDetails')->value['LastName'];?>
 on Facebook"><i class="fab fa-facebook-square"></i></a><?php }?><?php if ($_smarty_tpl->getVariable('authorDetails')->value['LinkedURL']!=''){?><a class="linkedin" href="<?php echo $_smarty_tpl->getVariable('authorDetails')->value['LinkedURL'];?>
" target="_blank" rel="nofollow" title="Follow <?php echo $_smarty_tpl->getVariable('authorDetails')->value['FirstName'];?>
 <?php echo $_smarty_tpl->getVariable('authorDetails')->value['LastName'];?>
 on Linkedin"><i class="fab fa-linkedin"></i></a><?php }?></div><p class="show_576 show_768"><?php if ($_smarty_tpl->getVariable('authorDetails')->value['AuthorBio']!=''){?><?php echo smarty_modifier_truncate(smarty_modifier_wordwrap(smarty_modifier_strip_tags($_smarty_tpl->getVariable('authorDetails')->value['AuthorBio'])),150);?>
<?php }else{ ?>Currently, <?php echo $_smarty_tpl->getVariable('authorDetails')->value['FirstName'];?>
 has published no biographical information about themselves. Feel free to view their <a href="<?php echo $_smarty_tpl->getVariable('authorDetails')->value['AuthorURL'];?>
" title="<?php echo $_smarty_tpl->getVariable('authorDetails')->value['FirstName'];?>
 <?php echo $_smarty_tpl->getVariable('authorDetails')->value['LastName'];?>
">profile</a> or social media pages for more info.<?php }?></p><p class="shows_992"><?php if ($_smarty_tpl->getVariable('authorDetails')->value['AuthorBio']!=''){?><?php echo smarty_modifier_truncate(smarty_modifier_wordwrap(smarty_modifier_strip_tags($_smarty_tpl->getVariable('authorDetails')->value['AuthorBio'])),210);?>
<?php }else{ ?>Currently, <?php echo $_smarty_tpl->getVariable('authorDetails')->value['FirstName'];?>
 has published no biographical information about themselves. Feel free to view their <a href="<?php echo $_smarty_tpl->getVariable('authorDetails')->value['AuthorURL'];?>
" title="<?php echo $_smarty_tpl->getVariable('authorDetails')->value['FirstName'];?>
 <?php echo $_smarty_tpl->getVariable('authorDetails')->value['LastName'];?>
">profile</a> or social media pages for more info.<?php }?></p></div><!-- /.col --></div><!-- /.row --></div><!-- /.author_box --></article><!-- /.blog-article --></div><!-- /.col --><!--== Sidebar Widget ==--><aside class="col-12 col-lg-3" itemscope="" itemtype="https://schema.org/WPSideBar"><?php if ($_smarty_tpl->getVariable('articleDetails')->value['SearchArticleID']==78){?><?php $_template = new Smarty_Internal_Template("/custom/front/viewsidebardisplaywidget_cheetsheet.tpl", $_smarty_tpl->smarty, $_smarty_tpl, $_smarty_tpl->cache_id, $_smarty_tpl->compile_id, null, null);
 echo $_template->getRenderedTemplate();?><?php $_template->updateParentVariables(0);?><?php unset($_template);?><?php }else{ ?><div style="display:<?php echo $_smarty_tpl->getVariable('ArticleFormWidgDisplay')->value;?>
"><?php $_template = new Smarty_Internal_Template("/custom/front/viewsidebarcapturewidget_formcontact.tpl", $_smarty_tpl->smarty, $_smarty_tpl, $_smarty_tpl->cache_id, $_smarty_tpl->compile_id, null, null);
 echo $_template->getRenderedTemplate();?><?php $_template->updateParentVariables(0);?><?php unset($_template);?></div><div><?php $_template = new Smarty_Internal_Template("/custom/front/viewsidebardisplaywidget_sections.tpl", $_smarty_tpl->smarty, $_smarty_tpl, $_smarty_tpl->cache_id, $_smarty_tpl->compile_id, null, null);
 echo $_template->getRenderedTemplate();?><?php $_template->updateParentVariables(0);?><?php unset($_template);?></div><div style="display:<?php echo $_smarty_tpl->getVariable('ArticleLatestByAuthDisplay')->value;?>
"><?php $_template = new Smarty_Internal_Template("/custom/front/viewsidebardisplaywidget_latestbyauthor.tpl", $_smarty_tpl->smarty, $_smarty_tpl, $_smarty_tpl->cache_id, $_smarty_tpl->compile_id, null, null);
 echo $_template->getRenderedTemplate();?><?php $_template->updateParentVariables(0);?><?php unset($_template);?></div><div style="display:none"><?php $_template = new Smarty_Internal_Template("/custom/front/viewsidebardisplaywidget_article.tpl", $_smarty_tpl->smarty, $_smarty_tpl, $_smarty_tpl->cache_id, $_smarty_tpl->compile_id, null, null);
 echo $_template->getRenderedTemplate();?><?php $_template->updateParentVariables(0);?><?php unset($_template);?></div><div><?php $_template = new Smarty_Internal_Template("/custom/front/viewsidebardisplaywidget_sm_article.tpl", $_smarty_tpl->smarty, $_smarty_tpl, $_smarty_tpl->cache_id, $_smarty_tpl->compile_id, null, null);
 echo $_template->getRenderedTemplate();?><?php $_template->updateParentVariables(0);?><?php unset($_template);?></div><div style="display:none"><?php $_template = new Smarty_Internal_Template("/custom/front/viewsidebardisplaywidget_ctacontact.tpl", $_smarty_tpl->smarty, $_smarty_tpl, $_smarty_tpl->cache_id, $_smarty_tpl->compile_id, null, null);
 echo $_template->getRenderedTemplate();?><?php $_template->updateParentVariables(0);?><?php unset($_template);?></div><div style="display:<?php echo $_smarty_tpl->getVariable('ArticleQuoteWidgDisplay')->value;?>
"><?php $_template = new Smarty_Internal_Template("/custom/front/viewsidebardisplaywidget_dailyquote.tpl", $_smarty_tpl->smarty, $_smarty_tpl, $_smarty_tpl->cache_id, $_smarty_tpl->compile_id, null, null);
 echo $_template->getRenderedTemplate();?><?php $_template->updateParentVariables(0);?><?php unset($_template);?></div><?php }?></aside></div><!-- /.row --></div><!-- /.container --></main><!-- /#page-content.article -->
<?php $_template = new Smarty_Internal_Template("/custom/front/footer.tpl", $_smarty_tpl->smarty, $_smarty_tpl, $_smarty_tpl->cache_id, $_smarty_tpl->compile_id, null, null);
 echo $_template->getRenderedTemplate();?><?php $_template->updateParentVariables(0);?><?php unset($_template);?>