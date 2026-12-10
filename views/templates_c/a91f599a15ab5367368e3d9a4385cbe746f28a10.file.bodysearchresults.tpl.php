<?php /* Smarty version Smarty3-RC3, created on 2019-12-13 18:09:24
         compiled from "/var/www/html/canopy/views/templates//core/front/bodysearchresults.tpl" */ ?>
<?php /*%%SmartyHeaderCode:1694987765df43644a16ef9-31969858%%*/if(!defined('SMARTY_DIR')) exit('no direct access allowed');
$_smarty_tpl->decodeProperties(array (
  'file_dependency' => 
  array (
    'a91f599a15ab5367368e3d9a4385cbe746f28a10' => 
    array (
      0 => '/var/www/html/canopy/views/templates//core/front/bodysearchresults.tpl',
      1 => 1576285750,
    ),
  ),
  'nocache_hash' => '1694987765df43644a16ef9-31969858',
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
if (!is_callable('smarty_function_math')) include '/var/www/html/canopy/views/libs/plugins/function.math.php';
?><?php $_smarty_tpl->tpl_vars["pagetype"] = new Smarty_variable("Subtopic page", null, null);?>
<?php $_smarty_tpl->tpl_vars["currentName"] = new Smarty_variable($_smarty_tpl->getVariable('topicDetails')->value['TopicName'], null, null);?>
<?php $_smarty_tpl->tpl_vars["pageID"] = new Smarty_variable($_smarty_tpl->getVariable('topicDetails')->value['SearchTopicID'], null, null);?>
<?php $_smarty_tpl->tpl_vars["pageTitle"] = new Smarty_variable($_smarty_tpl->getVariable('topicDetails')->value['TopicName'], null, null);?>
<?php $_smarty_tpl->tpl_vars["pageURL"] = new Smarty_variable($_smarty_tpl->getVariable('baseURL')->value, null, null);?>
<?php $_smarty_tpl->tpl_vars["postDate"] = new Smarty_variable(smarty_modifier_date_format($_smarty_tpl->getVariable('topicDetails')->value['PostDate'],'%b %d, %Y'), null, null);?>
<?php $_smarty_tpl->tpl_vars["authorName"] = new Smarty_variable(((smarty_modifier_default($_smarty_tpl->getVariable('authorDetails')->value['FirstName'],'Admin')))." ".((smarty_modifier_default($_smarty_tpl->getVariable('authorDetails')->value['LastName'],'user'))), null, null);?>
<?php $_smarty_tpl->tpl_vars["authorURL"] = new Smarty_variable(smarty_modifier_default($_smarty_tpl->getVariable('authorDetails')->value['AuthorURL'],'javascript:void(0)'), null, null);?>
<?php ob_start();?><?php echo $_smarty_tpl->getVariable('ImgPlaceholder')->value;?>
<?php $_tmp1=ob_get_clean();?><?php $_smarty_tpl->tpl_vars["featuredImage"] = new Smarty_variable(smarty_modifier_default($_smarty_tpl->getVariable('topicDetails')->value['FeedImage'],$_tmp1), null, null);?>
<?php ob_start();?><?php echo $_smarty_tpl->getVariable('ImgPlaceholderThumb')->value;?>
<?php $_tmp2=ob_get_clean();?><?php $_smarty_tpl->tpl_vars["featuredThumb"] = new Smarty_variable(smarty_modifier_default($_smarty_tpl->getVariable('topicDetails')->value['FeedThumb'],$_tmp2), null, null);?>
<?php $_smarty_tpl->tpl_vars["pageDescription"] = new Smarty_variable(smarty_modifier_truncate(smarty_modifier_strip_tags(smarty_modifier_strip($_smarty_tpl->getVariable('topicDetails')->value['TopicDesc']),false),160), null, null);?>
<?php $_smarty_tpl->tpl_vars["pageContent"] = new Smarty_variable($_smarty_tpl->getVariable('topicDetails')->value['TopicDesc'], null, null);?>
<?php $_template = new Smarty_Internal_Template("/custom/front/header.tpl", $_smarty_tpl->smarty, $_smarty_tpl, $_smarty_tpl->cache_id, $_smarty_tpl->compile_id, null, null);
 echo $_template->getRenderedTemplate();?><?php $_template->updateParentVariables(0);?><?php unset($_template);?>
<!--== Begin <?php echo $_smarty_tpl->getVariable('SubtopicPage')->value;?>
 ==--><article class="subtopic"><div class="container-fluid px-0"><!-- Page header --><header id="page-header" class="section section-lg-tall"><div class="container"><div class="row"><div class="col-12"><!-- Breadcrumb --><nav aria-label="breadcrumb"><ol class="breadcrumb"><li class="breadcrumb-item"><a href="/"  name="home page link">Home</a></li><li class="breadcrumb-item active" aria-current="page" name="<?php echo $_smarty_tpl->getVariable('pageTitle')->value;?>
"><span class="d-sm-none"><?php echo smarty_modifier_truncate($_smarty_tpl->getVariable('pageTitle')->value,30,'..',true);?>
</span><span class="d-none d-sm-inline"><?php echo $_smarty_tpl->getVariable('pageTitle')->value;?>
</span></li></ol></nav><!-- /.breadcrumb --></div><!-- /.col --><div class="col-12"><!-- Related link --><div class="text-box shadow-sm"><p class="read letter-spacing-1-0 text-muted">Read more about this in</p><p class="feed"><span class="font-700 text-dark">Our </span><span class="font-300"><?php if ($_smarty_tpl->getVariable('feedDetails')->value['FeedName']!=''){?><a class="text-dark text-primary-hover" href="/Feed/<?php echo $_smarty_tpl->getVariable('feedDetails')->value['DomainKey'];?>
/" name="blog link"><?php echo $_smarty_tpl->getVariable('feedDetails')->value['FeedName'];?>
</a><?php }else{ ?><a class="text-dark text-primary-hover" href="/Feed/Latest-Articles/" name="blog link">Latest Articles</a><?php }?></span></p></div><!-- /.text-box --></div><!-- /.col --></div><!-- /.row --></div><!-- /.container --></header><!-- /#page-header --><!-- Page Content --><div id="page-content" class="container section-tall flush"><div class="row"><!-- Page content column --><section class="col"><div class="page-content"><!-- meta section --><div class="meta"><!-- featured image --><img class="img-featured lazyload" src="<?php echo $_smarty_tpl->getVariable('featuredThumb')->value;?>
" data-src="<?php echo $_smarty_tpl->getVariable('featuredImage')->value;?>
" alt="<?php echo $_smarty_tpl->getVariable('pageTitle')->value;?>
" /><h1><a class="text-dark" href="<?php echo $_smarty_tpl->getVariable('pageURL')->value;?>
"><?php echo $_smarty_tpl->getVariable('pageTitle')->value;?>
</a></h1><ul class="separator-list"><!-- author --><li><i class="fad fa-user-edit mr-4"></i><?php if ($_smarty_tpl->getVariable('authorDetails')->value['FirstName']!=''){?><a class="text-muted" href="<?php echo $_smarty_tpl->getVariable('authorDetails')->value['AuthorURL'];?>
" name="author <?php echo $_smarty_tpl->getVariable('authorDetails')->value['FirstName'];?>
 <?php echo $_smarty_tpl->getVariable('authorDetails')->value['LastName'];?>
"><?php echo $_smarty_tpl->getVariable('authorDetails')->value['FirstName'];?>
 <?php echo $_smarty_tpl->getVariable('authorDetails')->value['LastName'];?>
</a><?php }else{ ?><a class="text-muted" href="javascript:void(0)" name="author unknown">Administrator</a><?php }?></li><!-- date --><li><i class="fad fa-calendar-alt mr-3"></i> <a class="text-muted" href="javascript:void(0)" name="publish date"><?php echo smarty_modifier_date_format(time(),'%b %d');?>
, <?php echo smarty_function_math(array('equation'=>'y - v','y'=>smarty_modifier_date_format(time(),'%Y'),'v'=>1),$_smarty_tpl->smarty,$_smarty_tpl);?>
 </a></li></ul></div><!-- /.meta --><!-- content from editor --><div class="clearfix"><?php echo $_smarty_tpl->getVariable('pageContent')->value;?>
</div><!-- Social Share --><div class="share">
								<script type="text/javascript">
									// twitter share button
									window.twttr=(function(f,b,g){var e,c=f.getElementsByTagName(b)[0],a=window.twttr||{};if(f.getElementById(g)){return a}e=f.createElement(b);e.id=g;e.src="https://platform.twitter.com/widgets.js";c.parentNode.insertBefore(e,c);a._e=[];a.ready=function(d){a._e.push(d)};return a}(document,"script","twitter-wjs"));
								</script>
								<script>
									// skype share button
									(function(b,e,a){b.loadSkypeWebSdkAsync=b.loadSkypeWebSdkAsync||function(f){var d,g=e.getElementsByTagName(a)[0];if(e.getElementById(f.id)){return}d=e.createElement(a);d.id=f.id;d.src=f.scriptToLoad;d.onload=f.callback;g.parentNode.insertBefore(d,g)};var c={scriptToLoad:"https://swx.cdn.skype.com/shared/v/latest/skypewebsdk.js",id:"skype_web_sdk"};b.loadSkypeWebSdkAsync(c)})(window,document,"script");
								</script>
								<p class="font-18 font-600 mb-10">Share this page:</p><!-- facebook --><iframe data-src="https://www.facebook.com/plugins/share_button.php?href=<?php echo $_smarty_tpl->getVariable('pageURL')->value;?>
&layout=button&size=large&width=77&height=28" class="lazyload facebook" width="77" height="28" frameborder="0" title="Facebook Share Button" scrolling="no" allowTransparency="true" allow="encrypted-media"></iframe><!-- twitter --><iframe data-src="https://platform.twitter.com/widgets/tweet_button.2d991e3dfc9abb2549972ce8b64c5d85.en.html#dnt=false&amp;id=twitter-widget-0&amp;lang=en&amp;original_referer=<?php echo $_smarty_tpl->getVariable('pageURL')->value;?>
&amp;size=l&amp;type=share&amp;url=<?php echo $_smarty_tpl->getVariable('pageURL')->value;?>
&amp;text=<?php echo $_smarty_tpl->getVariable('pageTitle')->value;?>
" id="twitter-wjs" class="lazyload twitter twitter-share-button twitter-share-button-rendered twitter-tweet-button" title="Twitter Tweet Button" frameborder="0" scrolling="no" allowtransparency="true"></iframe><!-- pinterest --><a data-pin-do="buttonBookmark" href="https://www.pinterest.com/pin/create/button/"></a><!-- skype --><div class="d-inline-block skype-share" data-href="" data-lang="en-US" data-text="Check out this website!" data-style="large"></div><!-- email --><a class="email d-none d-md-inline-block rounded" href="mailto:?subject=Check%20out%20this%20website%20|%20<?php echo smarty_modifier_truncate($_smarty_tpl->getVariable('pageTitle')->value,50);?>
&amp;body=Here's%20the%20link:%20<?php echo $_smarty_tpl->getVariable('pageURL')->value;?>
" target="_blank"><i class="fas fa-paper-plane mr-2"></i> Email</a></div><!-- /.share --></div><!-- /.page-content --></section><!-- /.col --><!-- Sidebar content column -->					<aside class="col-auto col-lg-w-300px"><?php if ($_smarty_tpl->getVariable('SubtopicFormDisplay')->value!='d-none'){?><!-- Form widget --><div class="<?php echo $_smarty_tpl->getVariable('SubtopicFormDisplay')->value;?>
"><?php $_template = new Smarty_Internal_Template("/custom/front/view_side_all_form.tpl", $_smarty_tpl->smarty, $_smarty_tpl, $_smarty_tpl->cache_id, $_smarty_tpl->compile_id, null, null);
 echo $_template->getRenderedTemplate();?><?php $_template->updateParentVariables(0);?><?php unset($_template);?></div><?php }?><?php if ($_smarty_tpl->getVariable('SubtopicCTADisplay')->value!='d-none'){?><!-- CTA widget --><div class="<?php echo $_smarty_tpl->getVariable('SubtopicCTADisplay')->value;?>
"><?php $_template = new Smarty_Internal_Template("/custom/front/view_side_all_cta_widget.tpl", $_smarty_tpl->smarty, $_smarty_tpl, $_smarty_tpl->cache_id, $_smarty_tpl->compile_id, null, null);
 echo $_template->getRenderedTemplate();?><?php $_template->updateParentVariables(0);?><?php unset($_template);?></div><?php }?><?php if ($_smarty_tpl->getVariable('SubtopicSectionDisplay')->value!='d-none'){?><!-- Section/feed list widget --><div class="<?php echo $_smarty_tpl->getVariable('SubtopicSectionDisplay')->value;?>
"><?php $_template = new Smarty_Internal_Template("/custom/front/view_side_all_section_categories.tpl", $_smarty_tpl->smarty, $_smarty_tpl, $_smarty_tpl->cache_id, $_smarty_tpl->compile_id, null, null);
 echo $_template->getRenderedTemplate();?><?php $_template->updateParentVariables(0);?><?php unset($_template);?></div><?php }?><?php if ($_smarty_tpl->getVariable('SubtopicCardLgDisplay')->value!='d-none'){?><!-- Card-lg widgets --><div class="<?php echo $_smarty_tpl->getVariable('SubtopicCardLgDisplay')->value;?>
"><?php $_template = new Smarty_Internal_Template("/custom/front/view_side_subtopic_card_lg.tpl", $_smarty_tpl->smarty, $_smarty_tpl, $_smarty_tpl->cache_id, $_smarty_tpl->compile_id, null, null);
 echo $_template->getRenderedTemplate();?><?php $_template->updateParentVariables(0);?><?php unset($_template);?></div><?php }?><?php if ($_smarty_tpl->getVariable('SubtopicCarouselDisplay')->value!='d-none'){?><!-- Carousel widgets --><div class="<?php echo $_smarty_tpl->getVariable('SubtopicCarouselDisplay')->value;?>
"><?php $_template = new Smarty_Internal_Template("/custom/front/view_side_subtopic_carousel.tpl", $_smarty_tpl->smarty, $_smarty_tpl, $_smarty_tpl->cache_id, $_smarty_tpl->compile_id, null, null);
 echo $_template->getRenderedTemplate();?><?php $_template->updateParentVariables(0);?><?php unset($_template);?></div><?php }?><?php if ($_smarty_tpl->getVariable('SubtopicCardSmDisplay')->value!='d-none'){?><!-- Card-sm widgets --><div class="<?php echo $_smarty_tpl->getVariable('SubtopicCardSmDisplay')->value;?>
"><?php $_template = new Smarty_Internal_Template("/custom/front/view_side_subtopic_card_sm.tpl", $_smarty_tpl->smarty, $_smarty_tpl, $_smarty_tpl->cache_id, $_smarty_tpl->compile_id, null, null);
 echo $_template->getRenderedTemplate();?><?php $_template->updateParentVariables(0);?><?php unset($_template);?></div><?php }?><?php if ($_smarty_tpl->getVariable('SubtopicTwitterDisplay')->value!='d-none'){?><!-- Twitter feed widget --><div class="<?php echo $_smarty_tpl->getVariable('SubtopicTwitterDisplay')->value;?>
"><?php $_template = new Smarty_Internal_Template("/custom/front/view_side_all_twitter_feed.tpl", $_smarty_tpl->smarty, $_smarty_tpl, $_smarty_tpl->cache_id, $_smarty_tpl->compile_id, null, null);
 echo $_template->getRenderedTemplate();?><?php $_template->updateParentVariables(0);?><?php unset($_template);?></div><?php }?></aside><!-- /.col-auto --></div><!-- /.row --></div><!-- /#page-content.container --></div><!-- /.container-fluid --></article><!-- /.subtopic --><!-- social widget scripts --><script type="text/javascript" src="https://platform.twitter.com/widgets.js" async charset="utf-8"></script><script type="text/javascript" src="https://assets.pinterest.com/js/pinit.js" async defer></script>
<?php $_template = new Smarty_Internal_Template("/custom/front/footer.tpl", $_smarty_tpl->smarty, $_smarty_tpl, $_smarty_tpl->cache_id, $_smarty_tpl->compile_id, null, null);
 echo $_template->getRenderedTemplate();?><?php $_template->updateParentVariables(0);?><?php unset($_template);?>