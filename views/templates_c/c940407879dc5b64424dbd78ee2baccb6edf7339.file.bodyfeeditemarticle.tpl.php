<?php /* Smarty version Smarty3-RC3, created on 2019-12-15 17:22:01
         compiled from "/var/www/html/canopy/views/templates//core/front/bodyfeeditemarticle.tpl" */ ?>
<?php /*%%SmartyHeaderCode:17494594095df6ce29cbf659-01764626%%*/if(!defined('SMARTY_DIR')) exit('no direct access allowed');
$_smarty_tpl->decodeProperties(array (
  'file_dependency' => 
  array (
    'c940407879dc5b64424dbd78ee2baccb6edf7339' => 
    array (
      0 => '/var/www/html/canopy/views/templates//core/front/bodyfeeditemarticle.tpl',
      1 => 1576285747,
    ),
  ),
  'nocache_hash' => '17494594095df6ce29cbf659-01764626',
  'function' => 
  array (
  ),
  'has_nocache_code' => false,
)); /*/%%SmartyHeaderCode%%*/?>
<?php if (!is_callable('smarty_modifier_date_format')) include '/var/www/html/canopy/views/libs/plugins/modifier.date_format.php';
if (!is_callable('smarty_modifier_default')) include '/var/www/html/canopy/views/libs/plugins/modifier.default.php';
if (!is_callable('smarty_modifier_strip')) include '/var/www/html/canopy/views/libs/plugins/modifier.strip.php';
if (!is_callable('smarty_modifier_strip_tags')) include '/var/www/html/canopy/views/libs/plugins/modifier.strip_tags.php';
if (!is_callable('smarty_modifier_truncate')) include '/var/www/html/canopy/views/libs/plugins/modifier.truncate.php';
?><?php $_smarty_tpl->tpl_vars["pagetype"] = new Smarty_variable("Article page", null, null);?>
<?php $_smarty_tpl->tpl_vars["currentName"] = new Smarty_variable($_smarty_tpl->getVariable('articleDetails')->value['ArticleTitle'], null, null);?>
<?php $_smarty_tpl->tpl_vars["pageID"] = new Smarty_variable($_smarty_tpl->getVariable('articleDetails')->value['SearchArticleID'], null, null);?>
<?php $_smarty_tpl->tpl_vars["pageTitle"] = new Smarty_variable($_smarty_tpl->getVariable('articleDetails')->value['ArticleTitle'], null, null);?>
<?php $_smarty_tpl->tpl_vars["domainKey"] = new Smarty_variable($_smarty_tpl->getVariable('articleDetails')->value['DomainKey'], null, null);?>
<?php $_smarty_tpl->tpl_vars["postDate"] = new Smarty_variable(smarty_modifier_date_format($_smarty_tpl->getVariable('articleDetails')->value['PostDate'],'%b %d, %Y'), null, null);?>
<?php ob_start();?><?php echo $_smarty_tpl->getVariable('ImgPlaceholder')->value;?>
<?php $_tmp1=ob_get_clean();?><?php $_smarty_tpl->tpl_vars["featuredImage"] = new Smarty_variable(smarty_modifier_default($_smarty_tpl->getVariable('articleDetails')->value['FeedImage'],$_tmp1), null, null);?>
<?php ob_start();?><?php echo $_smarty_tpl->getVariable('ImgPlaceholderThumb')->value;?>
<?php $_tmp2=ob_get_clean();?><?php $_smarty_tpl->tpl_vars["featuredThumb"] = new Smarty_variable(smarty_modifier_default($_smarty_tpl->getVariable('articleDetails')->value['FeedThumb'],$_tmp2), null, null);?>
<?php ob_start();?><?php echo smarty_modifier_truncate(smarty_modifier_strip_tags(smarty_modifier_strip($_smarty_tpl->getVariable('articleDetails')->value['ArticleText']),false),160);?>
<?php $_tmp3=ob_get_clean();?><?php $_smarty_tpl->tpl_vars["pageDescription"] = new Smarty_variable(smarty_modifier_default($_smarty_tpl->getVariable('articleDetails')->value['MetaDesc'],$_tmp3), null, null);?>
<?php $_smarty_tpl->tpl_vars["pageContent"] = new Smarty_variable($_smarty_tpl->getVariable('articleDetails')->value['ArticleText'], null, null);?>
<?php $_smarty_tpl->tpl_vars["pageContent2"] = new Smarty_variable($_smarty_tpl->getVariable('articleDetails')->value['Page2'], null, null);?>
<?php $_smarty_tpl->tpl_vars["approved"] = new Smarty_variable($_smarty_tpl->getVariable('articleDetails')->value['IsApproved'], null, null);?>
<?php $_smarty_tpl->tpl_vars["rejected"] = new Smarty_variable($_smarty_tpl->getVariable('articleDetails')->value['IsRejected'], null, null);?>
<?php $_smarty_tpl->tpl_vars["authorName"] = new Smarty_variable(((smarty_modifier_default($_smarty_tpl->getVariable('authorDetails')->value['FirstName'],'Admin')))." ".((smarty_modifier_default($_smarty_tpl->getVariable('authorDetails')->value['LastName'],'user'))), null, null);?>
<?php $_smarty_tpl->tpl_vars["authorURL"] = new Smarty_variable(smarty_modifier_default($_smarty_tpl->getVariable('authorDetails')->value['AuthorURL'],'javascript:void(0)'), null, null);?>
<?php $_smarty_tpl->tpl_vars["authorImage"] = new Smarty_variable(smarty_modifier_default($_smarty_tpl->getVariable('authorDetails')->value['ImageURL'],'/img/staff-avatar.svg'), null, null);?>
<?php $_template = new Smarty_Internal_Template("/custom/front/header.tpl", $_smarty_tpl->smarty, $_smarty_tpl, $_smarty_tpl->cache_id, $_smarty_tpl->compile_id, null, null);
 echo $_template->getRenderedTemplate();?><?php $_template->updateParentVariables(0);?><?php unset($_template);?>
<?php if (($_smarty_tpl->getVariable('approved')->value==0)||$_smarty_tpl->getVariable('rejected')->value==1){?><!-- article has "noindex" with status of "unapproved" or "rejected" --><div><meta name="robots" content="noindex" /></div><?php }?><!--== Begin <?php echo $_smarty_tpl->getVariable('ArticlePage')->value;?>
 ==--><article class="article"><div class="container-fluid px-0"><!-- Page header --><header id="page-header" class="section section-lg-tall"><div class="container"><div class="row"><div class="col-12"><!-- Breadcrumb --><nav aria-label="breadcrumb"><ol class="breadcrumb"><li class="breadcrumb-item"><a href="/"  name="home page link">Home</a></li><li class="breadcrumb-item active" aria-current="page" name="<?php echo $_smarty_tpl->getVariable('pageTitle')->value;?>
"><span class="d-sm-none"><?php echo smarty_modifier_truncate($_smarty_tpl->getVariable('pageTitle')->value,30,'..',true);?>
<?php if ($_smarty_tpl->getVariable('pageNum')->value==2){?> (page 2)<?php }?></span><span class="d-none d-sm-inline"><?php echo $_smarty_tpl->getVariable('pageTitle')->value;?>
<?php if ($_smarty_tpl->getVariable('pageNum')->value==2){?> (page 2)<?php }?></span></li></ol></nav><!-- /.breadcrumb --></div><!-- /.col --><div class="col-12"><!-- Section link --><div class="text-box shadow-sm"><p class="read letter-spacing-1-0 text-muted">Read more like this in</p><p class="feed"><span class="font-700 text-dark">Our </span><span class="font-300"><?php if ($_smarty_tpl->getVariable('feedDetails')->value['FeedName']!=''){?><a class="text-dark text-primary-hover" href="/Feed/<?php echo $_smarty_tpl->getVariable('feedDetails')->value['DomainKey'];?>
/" name="blog link"><?php echo $_smarty_tpl->getVariable('feedDetails')->value['FeedName'];?>
</a><?php }else{ ?><a class="text-dark text-primary-hover" href="/Feed/Latest-Articles/" name="blog link">Latest Articles</a><?php }?></span></p></div><!-- /.text-box --></div><!-- /.col --></div><!-- /.row --></div><!-- /.container --></header><!-- /#page-header --><!-- Page Content --><div id="page-content" class="container section-tall flush"><div class="row"><!-- Page content column --><section class="col"><div class="page-content"><?php if ($_smarty_tpl->getVariable('approved')->value==0){?><!-- message to user with article status of "unapproved" --><div class="text-box section-dark shadow mb-40"><p class="">Here's a preview of your article. You haven't "approved" your article yet, so this article won't be indexed in search results until it is approved. However, you will be able to edit your article title and url. Once approved, the article url will be set, although you will still be able to modify the title.</p><?php if (($_smarty_tpl->getVariable('featuredImage')->value=='')||$_smarty_tpl->getVariable('pageDescription')->value==''||$_smarty_tpl->getVariable('pageContent2')->value==''){?><p class="mb-10">Also, in order to get the best results and user experience from your article, don't forget:</p><ul class="mb-0"><?php if ($_smarty_tpl->getVariable('pageDescription')->value==''){?><li>Provide a riveting description of your article in the "meta description" field.</li><?php }?><?php if ($_smarty_tpl->getVariable('pageContent2')->value==''){?><li>Tempt your readers and get more clicks by writing a 2nd page in the "Page Two" area.</li><?php }?><?php if ($_smarty_tpl->getVariable('featuredImage')->value==''){?><li>Once approved, upload a "featured" image for your publication!</li><?php }?></ul><?php }?></div><!-- /.text-box --><?php }?><!-- meta section --><div class="meta"><!-- featured image --><?php if ($_smarty_tpl->getVariable('approved')->value==0){?><img class="img-featured" src="/img/placeholder.svg" /><?php }else{ ?><img class="img-featured lazyload" src="<?php echo $_smarty_tpl->getVariable('featuredThumb')->value;?>
" data-src="<?php echo $_smarty_tpl->getVariable('featuredImage')->value;?>
" alt="<?php echo $_smarty_tpl->getVariable('pageTitle')->value;?>
" /><?php }?><h1><a class="text-dark" href="/FeedItem/<?php echo $_smarty_tpl->getVariable('domainKey')->value;?>
/"><?php echo $_smarty_tpl->getVariable('pageTitle')->value;?>
<?php if ($_smarty_tpl->getVariable('pageNum')->value==2){?> <small>(page 2)</small><?php }?></a></h1><ul class="separator-list"><!-- author --><li><a class="text-muted" href="<?php echo $_smarty_tpl->getVariable('authorURL')->value;?>
" name="author <?php echo $_smarty_tpl->getVariable('authorName')->value;?>
"><img class="d-inline-block position-relative bottom-2 cover w-30px h-30px border rounded-circle mr-4 lazyload" src="/img/1px.png" data-src="<?php echo $_smarty_tpl->getVariable('authorImage')->value;?>
" alt="author <?php echo $_smarty_tpl->getVariable('authorName')->value;?>
" /><?php echo $_smarty_tpl->getVariable('authorName')->value;?>
</a></li><!-- date --><li><i class="fad fa-calendar-alt mr-3"></i> <a class="text-muted" href="javascript:void(0)" name="publish date"><?php echo $_smarty_tpl->getVariable('postDate')->value;?>
</a></li></ul></div><!-- /.meta --><!-- content from editor --><div class="clearfix"><?php if ($_smarty_tpl->getVariable('pageNum')->value==2){?><?php echo $_smarty_tpl->getVariable('pageContent2')->value;?>
<?php }else{ ?><?php echo $_smarty_tpl->getVariable('pageContent')->value;?>
<?php }?></div><!-- Pagination --><?php if ($_smarty_tpl->getVariable('isPaged')->value==1){?><nav class="section bg-light" aria-label="Blog post page navigation"><h6 class="text-uppercase text-center font-600 mb-10"><?php if ($_smarty_tpl->getVariable('pageNum')->value==2){?>Previous<?php }else{ ?>View More<?php }?></h6><ul class="pagination justify-content-center mb-0"><li class="page-item<?php if ($_smarty_tpl->getVariable('pageNum')->value==1){?> disabled<?php }else{ ?> active<?php }?>"><a class="page-link" href="<?php if ($_smarty_tpl->getVariable('pageNum')->value==2){?>/FeedItem/<?php echo $_smarty_tpl->getVariable('domainKey')->value;?>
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
								<p class="font-18 font-600 mb-10">Share this page:</p><!-- facebook --><iframe data-src="https://www.facebook.com/plugins/share_button.php?href=<?php echo $_smarty_tpl->getVariable('THEFULLURL')->value;?>
FeedItem%2F<?php echo $_smarty_tpl->getVariable('domainKey')->value;?>
%2F&layout=button&size=large&width=77&height=28" class="lazyload facebook" width="77" height="28" frameborder="0" title="Facebook Share Button" scrolling="no" allowTransparency="true" allow="encrypted-media"></iframe><!-- twitter --><iframe data-src="https://platform.twitter.com/widgets/tweet_button.2d991e3dfc9abb2549972ce8b64c5d85.en.html#dnt=false&amp;id=twitter-widget-0&amp;lang=en&amp;original_referer=<?php echo $_smarty_tpl->getVariable('THEFULLURL')->value;?>
FeedItem%2F<?php echo $_smarty_tpl->getVariable('domainKey')->value;?>
%2F&amp;size=l&amp;type=share&amp;url=<?php echo $_smarty_tpl->getVariable('THEFULLURL')->value;?>
FeedItem%2F<?php echo $_smarty_tpl->getVariable('domainKey')->value;?>
%2F&amp;text=<?php echo $_smarty_tpl->getVariable('pageTitle')->value;?>
" id="twitter-wjs" class="lazyload twitter twitter-share-button twitter-share-button-rendered twitter-tweet-button" title="Twitter Tweet Button" frameborder="0" scrolling="no" allowtransparency="true"></iframe><!-- pinterest --><a data-pin-do="buttonBookmark" href="https://www.pinterest.com/pin/create/button/" rel="noopener noreferrer"></a><!-- skype --><div class="d-inline-block skype-share" data-href="" data-lang="en-US" data-text="Check out this website!" data-style="large"></div><!-- email --><a class="email d-none d-md-inline-block rounded" href="mailto:?subject=Check%20out%20this%20website%20|%20<?php echo smarty_modifier_truncate($_smarty_tpl->getVariable('pageTitle')->value,50);?>
&amp;body=Here's%20the%20link:%20<?php echo $_smarty_tpl->getVariable('THEFULLURL')->value;?>
FeedItem%2F<?php echo $_smarty_tpl->getVariable('domainKey')->value;?>
%2F" target="_blank" rel="noopener noreferrer"><i class="fas fa-paper-plane mr-2"></i> Email</a></div><!-- /.share --><?php }?></div><!-- /.page-content --></section><!-- /.col --><!-- Sidebar content column -->					<aside class="col-auto col-lg-w-300px"><?php if ($_smarty_tpl->getVariable('ArticleFormDisplay')->value!='d-none'){?><!-- Form widget --><div class="<?php echo $_smarty_tpl->getVariable('ArticleFormDisplay')->value;?>
"><?php $_template = new Smarty_Internal_Template("/custom/front/view_side_all_form.tpl", $_smarty_tpl->smarty, $_smarty_tpl, $_smarty_tpl->cache_id, $_smarty_tpl->compile_id, null, null);
 echo $_template->getRenderedTemplate();?><?php $_template->updateParentVariables(0);?><?php unset($_template);?></div><?php }?><?php if ($_smarty_tpl->getVariable('ArticleCTADisplay')->value!='d-none'){?><!-- CTA widget --><div class="<?php echo $_smarty_tpl->getVariable('ArticleCTADisplay')->value;?>
"><?php $_template = new Smarty_Internal_Template("/custom/front/view_side_all_cta_widget.tpl", $_smarty_tpl->smarty, $_smarty_tpl, $_smarty_tpl->cache_id, $_smarty_tpl->compile_id, null, null);
 echo $_template->getRenderedTemplate();?><?php $_template->updateParentVariables(0);?><?php unset($_template);?></div><?php }?><?php if ($_smarty_tpl->getVariable('ArticleSectionDisplay')->value!='d-none'){?><!-- Section/feed list widget --><div class="<?php echo $_smarty_tpl->getVariable('ArticleSectionDisplay')->value;?>
"><?php $_template = new Smarty_Internal_Template("/custom/front/view_side_all_section_categories.tpl", $_smarty_tpl->smarty, $_smarty_tpl, $_smarty_tpl->cache_id, $_smarty_tpl->compile_id, null, null);
 echo $_template->getRenderedTemplate();?><?php $_template->updateParentVariables(0);?><?php unset($_template);?></div><?php }?><?php if ($_smarty_tpl->getVariable('LatestByAuthorDisplay')->value!='d-none'){?><!-- Latest by author widget --><div class="<?php echo $_smarty_tpl->getVariable('LatestByAuthorDisplay')->value;?>
"><?php $_template = new Smarty_Internal_Template("/custom/front/view_side_latestby_author.tpl", $_smarty_tpl->smarty, $_smarty_tpl, $_smarty_tpl->cache_id, $_smarty_tpl->compile_id, null, null);
 echo $_template->getRenderedTemplate();?><?php $_template->updateParentVariables(0);?><?php unset($_template);?></div><?php }?><?php if ($_smarty_tpl->getVariable('ArticleCardLgDisplay')->value!='d-none'){?><!-- Card-lg widgets --><div class="<?php echo $_smarty_tpl->getVariable('ArticleCardLgDisplay')->value;?>
"><?php $_template = new Smarty_Internal_Template("/custom/front/view_side_article_card_lg.tpl", $_smarty_tpl->smarty, $_smarty_tpl, $_smarty_tpl->cache_id, $_smarty_tpl->compile_id, null, null);
 echo $_template->getRenderedTemplate();?><?php $_template->updateParentVariables(0);?><?php unset($_template);?></div><?php }?><?php if ($_smarty_tpl->getVariable('ArticleCarouselDisplay')->value!='d-none'){?><!-- Carousel widgets --><div class="<?php echo $_smarty_tpl->getVariable('ArticleCarouselDisplay')->value;?>
"><?php $_template = new Smarty_Internal_Template("/custom/front/view_side_article_carousel.tpl", $_smarty_tpl->smarty, $_smarty_tpl, $_smarty_tpl->cache_id, $_smarty_tpl->compile_id, null, null);
 echo $_template->getRenderedTemplate();?><?php $_template->updateParentVariables(0);?><?php unset($_template);?></div><?php }?><?php if ($_smarty_tpl->getVariable('ArticleCardSmDisplay')->value!='d-none'){?><!-- Card-sm widgets --><div class="<?php echo $_smarty_tpl->getVariable('ArticleCardSmDisplay')->value;?>
"><?php $_template = new Smarty_Internal_Template("/custom/front/view_side_article_card_sm.tpl", $_smarty_tpl->smarty, $_smarty_tpl, $_smarty_tpl->cache_id, $_smarty_tpl->compile_id, null, null);
 echo $_template->getRenderedTemplate();?><?php $_template->updateParentVariables(0);?><?php unset($_template);?></div><?php }?><?php if ($_smarty_tpl->getVariable('ArticleTwitterDisplay')->value!='d-none'){?><!-- Twitter feed widget --><div class="<?php echo $_smarty_tpl->getVariable('ArticleTwitterDisplay')->value;?>
"><?php $_template = new Smarty_Internal_Template("/custom/front/view_side_all_twitter_feed.tpl", $_smarty_tpl->smarty, $_smarty_tpl, $_smarty_tpl->cache_id, $_smarty_tpl->compile_id, null, null);
 echo $_template->getRenderedTemplate();?><?php $_template->updateParentVariables(0);?><?php unset($_template);?></div><?php }?></aside><!-- /.col-auto --></div><!-- /.row --></div><!-- /#page-content.container --></div><!-- /.container-fluid --></article><!-- /.article --><!-- social widget scripts --><script type="text/javascript" src="https://platform.twitter.com/widgets.js" async charset="utf-8"></script><script type="text/javascript" src="https://assets.pinterest.com/js/pinit.js" async defer></script>
<?php $_template = new Smarty_Internal_Template("/custom/front/footer.tpl", $_smarty_tpl->smarty, $_smarty_tpl, $_smarty_tpl->cache_id, $_smarty_tpl->compile_id, null, null);
 echo $_template->getRenderedTemplate();?><?php $_template->updateParentVariables(0);?><?php unset($_template);?>