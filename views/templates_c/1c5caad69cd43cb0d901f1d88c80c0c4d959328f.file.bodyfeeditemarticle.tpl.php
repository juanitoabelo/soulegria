<?php /* Smarty version Smarty3-RC3, created on 2023-10-15 09:15:02
         compiled from "/var/www/html/soulegria/views/templates/core/front/bodyfeeditemarticle.tpl" */ ?>
<?php /*%%SmartyHeaderCode:17926864652c01f673f372-26511398%%*/if(!defined('SMARTY_DIR')) exit('no direct access allowed');
$_smarty_tpl->decodeProperties(array (
  'file_dependency' => 
  array (
    '1c5caad69cd43cb0d901f1d88c80c0c4d959328f' => 
    array (
      0 => '/var/www/html/soulegria/views/templates/core/front/bodyfeeditemarticle.tpl',
      1 => 1696912473,
    ),
  ),
  'nocache_hash' => '17926864652c01f673f372-26511398',
  'function' => 
  array (
  ),
  'has_nocache_code' => false,
)); /*/%%SmartyHeaderCode%%*/?>
<?php if (!is_callable('smarty_modifier_truncate')) include '/var/www/html/soulegria/views/libs/plugins/modifier.truncate.php';
?><?php $_template = new Smarty_Internal_Template("custom/front/header.tpl", $_smarty_tpl->smarty, $_smarty_tpl, $_smarty_tpl->cache_id, $_smarty_tpl->compile_id, null, null);
 echo $_template->getRenderedTemplate();?><?php $_template->updateParentVariables(0);?><?php unset($_template);?>
<?php if (($_smarty_tpl->getVariable('approved')->value==0)||$_smarty_tpl->getVariable('rejected')->value==1){?><!-- article has "noindex" with status of "unapproved" or "rejected" --><div><meta name="robots" content="noindex" /></div><?php }?><!--== Begin <?php echo $_smarty_tpl->getVariable('ArticlePage')->value;?>
 ==--><article class="article"><div class="container-fluid px-0"><!-- Page header --><header id="page-header" class="section section-lg-tall"><div class="container"><div class="row"><div class="col-12"><!-- Breadcrumb --><nav aria-label="breadcrumb"><ol class="breadcrumb"><li class="breadcrumb-item"><a href="/"  name="home page link">Home</a></li><li class="breadcrumb-item<?php if ($_smarty_tpl->getVariable('pageNum')->value==1){?> active<?php }?>"<?php if ($_smarty_tpl->getVariable('pageNum')->value==1){?> aria-current="page"<?php }?> name="<?php echo $_smarty_tpl->getVariable('pageTitle')->value;?>
"><?php if ($_smarty_tpl->getVariable('pageNum')->value==2){?><a class="d-sm-none" href="/FeedItem/<?php echo $_smarty_tpl->getVariable('domainKey')->value;?>
/"><?php echo smarty_modifier_truncate($_smarty_tpl->getVariable('pageTitle')->value,24,'..',true);?>
</a><a class="d-none d-sm-inline" href="/FeedItem/<?php echo $_smarty_tpl->getVariable('domainKey')->value;?>
/"><?php echo $_smarty_tpl->getVariable('pageTitle')->value;?>
</a><?php }else{ ?><span class="d-sm-none"><?php echo smarty_modifier_truncate($_smarty_tpl->getVariable('pageTitle')->value,30,'..',true);?>
</span><span class="d-none d-sm-inline"><?php echo $_smarty_tpl->getVariable('pageTitle')->value;?>
</span><?php }?></li><?php if ($_smarty_tpl->getVariable('pageNum')->value==2){?><li class="breadcrumb-item active" aria-current="page" name="<?php echo $_smarty_tpl->getVariable('pageTitle')->value;?>
 page 2"><span class="">Page 2</span></li><?php }?></ol></nav><!-- /.breadcrumb --></div><!-- /.col --><div class="col-12"><!-- Section link --><div class="text-box shadow-sm"><p class="read letter-spacing-1-0 text-muted">Read more like this in</p><p class="feed"><span class="font-heading font-700 text-dark">Our </span><span class="font-300"><?php if ($_smarty_tpl->getVariable('articleSection')->value!=''){?><a class="text-dark text-primary-hover" href="/Feed/<?php echo $_smarty_tpl->getVariable('feedDetails')->value['DomainKey'];?>
/" name="blog link"><?php echo $_smarty_tpl->getVariable('articleSection')->value;?>
</a><?php }else{ ?><a class="text-dark text-primary-hover" href="/Feed/<?php echo $_smarty_tpl->getVariable('sectionLists')->value[5]['url'];?>
/" name="blog link"><?php echo $_smarty_tpl->getVariable('sectionLists')->value[5]['name'];?>
</a><?php }?></span></p></div><!-- /.text-box --></div><!-- /.col --></div><!-- /.row --></div><!-- /.container --></header><!-- /#page-header --><!-- Page Content --><div id="page-content" class="container section-tall flush"><div class="row"><!-- Page content column --><section class="col"><div class="page-content"><?php if ($_smarty_tpl->getVariable('approved')->value==0){?><!-- message to user with article status of "unapproved" --><div class="text-box section-dark shadow mb-40"><p class="">Here's a preview of your article. You haven't "approved" your article yet, so this article won't be indexed in search results until it is approved. However, you will be able to edit your article title and url. Once approved, the article url will be set, although you will still be able to modify the title.</p><?php if (($_smarty_tpl->getVariable('featuredImage')->value=='')||$_smarty_tpl->getVariable('pageDescription')->value==''||$_smarty_tpl->getVariable('pageContent2')->value==''){?><p class="mb-10">Also, in order to get the best results and user experience from your article, don't forget:</p><ul class="mb-0"><?php if ($_smarty_tpl->getVariable('pageDescription')->value==''){?><li>Provide a riveting description of your article in the "meta description" field.</li><?php }?><?php if ($_smarty_tpl->getVariable('pageContent2')->value==''){?><li>Tempt your readers and get more clicks by writing a 2nd page in the "Page Two" area.</li><?php }?><?php if ($_smarty_tpl->getVariable('featuredImage')->value==''){?><li>Once approved, upload a "featured" image for your publication!</li><?php }?></ul><?php }?></div><!-- /.text-box --><?php }?><!-- meta section --><div class="meta"><!-- featured image --><?php if ($_smarty_tpl->getVariable('approved')->value==0){?><img class="img-featured" src="/img/placeholder.svg" /><?php }else{ ?><img class="img-featured lazyload" src="/img/1px.png" data-src="<?php echo $_smarty_tpl->getVariable('featuredImage')->value;?>
" alt="<?php echo $_smarty_tpl->getVariable('pageTitle')->value;?>
" /><?php }?><h1><a class="text-dark" href="/FeedItem/<?php echo $_smarty_tpl->getVariable('domainKey')->value;?>
/"><?php echo $_smarty_tpl->getVariable('pageTitle')->value;?>
<?php if ($_smarty_tpl->getVariable('pageNum')->value==2){?> <small>(page 2)</small><?php }?></a></h1><ul class="separator-list"><!-- author --><li><a class="text-muted" href="<?php echo $_smarty_tpl->getVariable('authorURL')->value;?>
" name="author <?php echo $_smarty_tpl->getVariable('authorName')->value;?>
"><img class="d-inline-block position-relative bottom-2 cover w-30px h-30px border rounded-circle mr-4 lazyload" src="/img/1px.png" data-src="<?php echo $_smarty_tpl->getVariable('authorImage')->value;?>
" alt="author <?php echo $_smarty_tpl->getVariable('authorName')->value;?>
" /><span class="d-sm-none"><?php echo smarty_modifier_truncate($_smarty_tpl->getVariable('authorName')->value,19,'..',true);?>
</span><span class="d-none d-sm-inline"><?php echo $_smarty_tpl->getVariable('authorName')->value;?>
</span></a></li><!-- publish date --><li><i class="fad fa-calendar-alt mr-5"></i><a class="text-muted" href="javascript:void(0)" name="publish date"><?php echo $_smarty_tpl->getVariable('postDate')->value;?>
</a></li><!-- modified date --><li class="d-none d-md-inline-block"><i class="fad fa-calendar-check mr-5"></i><a class="text-muted" href="javascript:void(0)" name="modified date">Updated <span class="italic"><?php echo $_smarty_tpl->getVariable('modifiedDate')->value;?>
</span></a></li></ul></div><!-- /.meta --><!-- content from editor --><div class="clearfix"><?php if ($_smarty_tpl->getVariable('pageNum')->value==2){?><?php echo $_smarty_tpl->getVariable('pageContent2')->value;?>
<?php }else{ ?><?php echo $_smarty_tpl->getVariable('pageContent')->value;?>
<?php }?><?php if ($_smarty_tpl->getVariable('tagLinks')->value!=''){?><!-- Post Tags Widget --><div class="section sidebar-content border-top border-bottom"><h6 class="title"><a href="javascript:void(0)" title="Tag category">View other posts related to:</a></h6><?php echo $_smarty_tpl->getVariable('tagLinks')->value;?>
</div><!-- /.section --><?php }?></div><!-- /$pageContent --><!-- Pagination --><?php if ($_smarty_tpl->getVariable('isPaged')->value==1){?><nav class="section bg-light" aria-label="Blog post page navigation"><h6 class="text-uppercase text-center font-600 mb-10"><?php if ($_smarty_tpl->getVariable('pageNum')->value==2){?>Previous<?php }else{ ?>View More<?php }?></h6><ul class="pagination justify-content-center mb-0"><li class="page-item<?php if ($_smarty_tpl->getVariable('pageNum')->value==1){?> disabled<?php }else{ ?> active<?php }?>"><a class="page-link" href="<?php if ($_smarty_tpl->getVariable('pageNum')->value==2){?>/FeedItem/<?php echo $_smarty_tpl->getVariable('domainKey')->value;?>
/<?php }else{ ?>javascript:void(0)<?php }?>"<?php if ($_smarty_tpl->getVariable('pageNum')->value==1){?> tabindex="-1" aria-disabled="true"<?php }?>><i class="fad fa-chevron-double-left"></i> Prev Page</a></li><li class="page-item<?php if ($_smarty_tpl->getVariable('pageNum')->value==1){?> active<?php }else{ ?> disabled<?php }?>"><a class="page-link" href="<?php if ($_smarty_tpl->getVariable('pageNum')->value==2){?>javascript:void(0)<?php }else{ ?>/FeedItem/<?php echo $_smarty_tpl->getVariable('domainKey')->value;?>
/page/2/<?php }?>"<?php if ($_smarty_tpl->getVariable('pageNum')->value==2){?> tabindex="-1" aria-disabled="true"<?php }?>>Next Page <i class="fad fa-chevron-double-right"></i></a></li></ul></nav><?php }?><?php if ($_smarty_tpl->getVariable('pageNum')->value==1){?><!-- Social Share --><div class="share">
								<script type="text/javascript">
									// twitter share button
									window.twttr=(function(f,b,g){var e,c=f.getElementsByTagName(b)[0],a=window.twttr||{};if(f.getElementById(g)){return a}e=f.createElement(b);e.id=g;e.src="https://platform.twitter.com/widgets.js";c.parentNode.insertBefore(e,c);a._e=[];a.ready=function(d){a._e.push(d)};return a}(document,"script","twitter-wjs"));
								</script>
								<script>
									// skype share button
									(function(b,e,a){b.loadSkypeWebSdkAsync=b.loadSkypeWebSdkAsync||function(f){var d,g=e.getElementsByTagName(a)[0];if(e.getElementById(f.id)){return}d=e.createElement(a);d.id=f.id;d.src=f.scriptToLoad;d.onload=f.callback;g.parentNode.insertBefore(d,g)};var c={scriptToLoad:"https://swx.cdn.skype.com/shared/v/latest/skypewebsdk.js",id:"skype_web_sdk"};b.loadSkypeWebSdkAsync(c)})(window,document,"script");
								</script>
								<h6 class="mb-15">Share this page:</h6><!-- facebook --><iframe data-src="https://www.facebook.com/plugins/share_button.php?href=<?php echo $_smarty_tpl->getVariable('THEFULLURL')->value;?>
FeedItem%2F<?php echo $_smarty_tpl->getVariable('domainKey')->value;?>
%2F&layout=button&size=large&width=77&height=28" class="lazyload facebook" width="77" height="28" frameborder="0" title="Facebook Share Button" scrolling="no" allowTransparency="true" allow="encrypted-media"></iframe><!-- twitter --><iframe data-src="https://platform.twitter.com/widgets/tweet_button.2d991e3dfc9abb2549972ce8b64c5d85.en.html#dnt=false&amp;id=twitter-widget-0&amp;lang=en&amp;original_referer=<?php echo $_smarty_tpl->getVariable('THEFULLURL')->value;?>
FeedItem%2F<?php echo $_smarty_tpl->getVariable('domainKey')->value;?>
%2F&amp;size=l&amp;type=share&amp;url=<?php echo $_smarty_tpl->getVariable('THEFULLURL')->value;?>
FeedItem%2F<?php echo $_smarty_tpl->getVariable('domainKey')->value;?>
%2F&amp;text=<?php echo $_smarty_tpl->getVariable('pageTitle')->value;?>
" id="twitter-wjs" class="lazyload twitter twitter-share-button twitter-share-button-rendered twitter-tweet-button" title="Twitter Tweet Button" frameborder="0" scrolling="no" allowtransparency="true"></iframe><!-- pinterest --><a data-pin-do="buttonBookmark" href="https://www.pinterest.com/pin/create/button/" rel="noopener noreferrer"></a><!-- skype --><div class="d-inline-block skype-share" data-href="" data-lang="en-US" data-text="Check out this website!" data-style="large"></div><!-- email --><a class="email d-none d-md-inline-block rounded" href="mailto:?subject=Check%20out%20this%20website%20|%20<?php echo smarty_modifier_truncate($_smarty_tpl->getVariable('pageTitle')->value,50);?>
&amp;body=Here's%20the%20link:%20<?php echo $_smarty_tpl->getVariable('THEFULLURL')->value;?>
FeedItem%2F<?php echo $_smarty_tpl->getVariable('domainKey')->value;?>
%2F" target="_blank" rel="noopener noreferrer"><i class="fas fa-paper-plane mr-2"></i> Email</a></div><!-- /.share --><?php }?><!-- Author Box --><div class="author-box mt-40"><h6 class="">About the Author:</h6><div class="row gutters-half align-items-center"><div class="col-4 col-sm-3 col-md-2 col-lg-2-half col-xl-2"><a class="" href="<?php echo $_smarty_tpl->getVariable('authorURL')->value;?>
"><img class="lazyload cover-full border" src="/img/1px.png" data-src="<?php echo $_smarty_tpl->getVariable('authorImage')->value;?>
" alt="<?php echo $_smarty_tpl->getVariable('authorName')->value;?>
" /></a></div><!-- /.col --><div class="col-8 col-sm-9 col-md-10 col-lg-9-half col-xl-10"><h6 class="mb-5 font-600 font-heading-xl--10"><a class="" href="<?php echo $_smarty_tpl->getVariable('authorURL')->value;?>
"><?php echo $_smarty_tpl->getVariable('authorName')->value;?>
</a></h6><p class="mb-10 mb-xl-15 font-body-xl-1 font-600 text-muted italic"><?php echo $_smarty_tpl->getVariable('authorJobTitle')->value;?>
</p><p class="d-lg-none mb-0 font-body--2 italic"><?php echo smarty_modifier_truncate($_smarty_tpl->getVariable('authorBio')->value,60);?>
</p><p class="d-none d-lg-block mb-0 pr-xl-30 font-body--1 font-body-xl-0 italic"><?php echo smarty_modifier_truncate($_smarty_tpl->getVariable('authorBio')->value,140);?>
</p></div><!-- /.col --></div><!-- /.row --></div><!-- /.author-box --></div><!-- /.page-content --></section><!-- /.col --><!-- Sidebar content column -->					<aside class="col-auto col-lg-w-300px"><?php if ($_smarty_tpl->getVariable('ArticleFormDisplay')->value!='d-none'){?><!-- Form widget --><div class="<?php echo $_smarty_tpl->getVariable('ArticleFormDisplay')->value;?>
"><?php $_template = new Smarty_Internal_Template("custom/front/aside/view_side_all_form.tpl", $_smarty_tpl->smarty, $_smarty_tpl, $_smarty_tpl->cache_id, $_smarty_tpl->compile_id, null, null);
 echo $_template->getRenderedTemplate();?><?php $_template->updateParentVariables(0);?><?php unset($_template);?></div><?php }?><?php if ($_smarty_tpl->getVariable('ArticleCTADisplay')->value!='d-none'){?><!-- CTA widget --><div class="<?php echo $_smarty_tpl->getVariable('ArticleCTADisplay')->value;?>
"><?php $_template = new Smarty_Internal_Template("custom/front/aside/view_side_all_cta_widget.tpl", $_smarty_tpl->smarty, $_smarty_tpl, $_smarty_tpl->cache_id, $_smarty_tpl->compile_id, null, null);
 echo $_template->getRenderedTemplate();?><?php $_template->updateParentVariables(0);?><?php unset($_template);?></div><?php }?><?php if ($_smarty_tpl->getVariable('ArticleSectionDisplay')->value!='d-none'){?><!-- Section/feed list widget --><div class="<?php echo $_smarty_tpl->getVariable('ArticleSectionDisplay')->value;?>
"><?php $_template = new Smarty_Internal_Template("custom/front/aside/view_side_all_section_categories.tpl", $_smarty_tpl->smarty, $_smarty_tpl, $_smarty_tpl->cache_id, $_smarty_tpl->compile_id, null, null);
 echo $_template->getRenderedTemplate();?><?php $_template->updateParentVariables(0);?><?php unset($_template);?></div><?php }?><?php if ($_smarty_tpl->getVariable('LatestByAuthorDisplay')->value!='d-none'){?><!-- Latest by author widget --><div class="<?php echo $_smarty_tpl->getVariable('LatestByAuthorDisplay')->value;?>
"><?php $_template = new Smarty_Internal_Template("custom/front/aside/view_side_latestby_author.tpl", $_smarty_tpl->smarty, $_smarty_tpl, $_smarty_tpl->cache_id, $_smarty_tpl->compile_id, null, null);
 echo $_template->getRenderedTemplate();?><?php $_template->updateParentVariables(0);?><?php unset($_template);?></div><?php }?><?php if ($_smarty_tpl->getVariable('ArticleCardLgDisplay')->value!='d-none'){?><!-- Card-lg widgets --><div class="<?php echo $_smarty_tpl->getVariable('ArticleCardLgDisplay')->value;?>
"><?php $_template = new Smarty_Internal_Template("custom/front/aside/view_side_article_card_lg.tpl", $_smarty_tpl->smarty, $_smarty_tpl, $_smarty_tpl->cache_id, $_smarty_tpl->compile_id, null, null);
 echo $_template->getRenderedTemplate();?><?php $_template->updateParentVariables(0);?><?php unset($_template);?></div><?php }?><?php if ($_smarty_tpl->getVariable('ArticleCarouselDisplay')->value!='d-none'){?><!-- Carousel widgets --><div class="<?php echo $_smarty_tpl->getVariable('ArticleCarouselDisplay')->value;?>
"><?php $_template = new Smarty_Internal_Template("custom/front/aside/view_side_article_carousel.tpl", $_smarty_tpl->smarty, $_smarty_tpl, $_smarty_tpl->cache_id, $_smarty_tpl->compile_id, null, null);
 echo $_template->getRenderedTemplate();?><?php $_template->updateParentVariables(0);?><?php unset($_template);?></div><?php }?><?php if ($_smarty_tpl->getVariable('ArticleCardSmDisplay')->value!='d-none'){?><!-- Card-sm widgets --><div class="<?php echo $_smarty_tpl->getVariable('ArticleCardSmDisplay')->value;?>
"><?php $_template = new Smarty_Internal_Template("custom/front/aside/view_side_article_card_sm.tpl", $_smarty_tpl->smarty, $_smarty_tpl, $_smarty_tpl->cache_id, $_smarty_tpl->compile_id, null, null);
 echo $_template->getRenderedTemplate();?><?php $_template->updateParentVariables(0);?><?php unset($_template);?></div><?php }?><?php if ($_smarty_tpl->getVariable('ArticleTwitterDisplay')->value!='d-none'){?><!-- Twitter feed widget --><div class="<?php echo $_smarty_tpl->getVariable('ArticleTwitterDisplay')->value;?>
"><?php $_template = new Smarty_Internal_Template("custom/front/aside/view_side_all_twitter_feed.tpl", $_smarty_tpl->smarty, $_smarty_tpl, $_smarty_tpl->cache_id, $_smarty_tpl->compile_id, null, null);
 echo $_template->getRenderedTemplate();?><?php $_template->updateParentVariables(0);?><?php unset($_template);?></div><?php }?></aside><!-- /.col-auto --></div><!-- /.row --></div><!-- /#page-content.container --></div><!-- /.container-fluid --></article><!-- /.article --><!-- social widget scripts --><script type="text/javascript" src="https://platform.twitter.com/widgets.js" async charset="utf-8"></script><script type="text/javascript" src="https://assets.pinterest.com/js/pinit.js" async defer></script>
<?php $_template = new Smarty_Internal_Template("custom/front/footer.tpl", $_smarty_tpl->smarty, $_smarty_tpl, $_smarty_tpl->cache_id, $_smarty_tpl->compile_id, null, null);
 echo $_template->getRenderedTemplate();?><?php $_template->updateParentVariables(0);?><?php unset($_template);?>