<?php /* Smarty version Smarty3-RC3, created on 2019-12-16 14:43:55
         compiled from "/var/www/html/canopy/views/templates//core/front/bodytopicgroup.tpl" */ ?>
<?php /*%%SmartyHeaderCode:20764495205df7fa9b386b18-13116525%%*/if(!defined('SMARTY_DIR')) exit('no direct access allowed');
$_smarty_tpl->decodeProperties(array (
  'file_dependency' => 
  array (
    '8e583152db462df1defc64255654c4fbfe82a55e' => 
    array (
      0 => '/var/www/html/canopy/views/templates//core/front/bodytopicgroup.tpl',
      1 => 1576285749,
    ),
  ),
  'nocache_hash' => '20764495205df7fa9b386b18-13116525',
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
?><?php $_smarty_tpl->tpl_vars["pagetype"] = new Smarty_variable("Topic (group) page", null, null);?>
<?php $_smarty_tpl->tpl_vars["pageID"] = new Smarty_variable($_smarty_tpl->getVariable('groupDetails')->value['TopicGroupID'], null, null);?>
<?php $_smarty_tpl->tpl_vars["pageTitle"] = new Smarty_variable($_smarty_tpl->getVariable('groupDetails')->value['GroupName'], null, null);?>
<?php $_smarty_tpl->tpl_vars["domainKey"] = new Smarty_variable($_smarty_tpl->getVariable('groupDetails')->value['DomainKey'], null, null);?>
<?php $_smarty_tpl->tpl_vars["postDate"] = new Smarty_variable(smarty_modifier_date_format($_smarty_tpl->getVariable('groupDetails')->value['PostDate'],'%b %d, %Y'), null, null);?>
<?php $_smarty_tpl->tpl_vars["authorName"] = new Smarty_variable(((smarty_modifier_default($_smarty_tpl->getVariable('authorDetails')->value['FirstName'],'Admin')))." ".((smarty_modifier_default($_smarty_tpl->getVariable('authorDetails')->value['LastName'],'user'))), null, null);?>
<?php $_smarty_tpl->tpl_vars["authorURL"] = new Smarty_variable(smarty_modifier_default($_smarty_tpl->getVariable('authorDetails')->value['AuthorURL'],'javascript:void(0)'), null, null);?>
<?php ob_start();?><?php echo $_smarty_tpl->getVariable('ImgPlaceholder')->value;?>
<?php $_tmp1=ob_get_clean();?><?php $_smarty_tpl->tpl_vars["featuredImage"] = new Smarty_variable(smarty_modifier_default($_smarty_tpl->getVariable('groupDetails')->value['FeedImage'],$_tmp1), null, null);?>
<?php ob_start();?><?php echo $_smarty_tpl->getVariable('ImgPlaceholderThumb')->value;?>
<?php $_tmp2=ob_get_clean();?><?php $_smarty_tpl->tpl_vars["featuredThumb"] = new Smarty_variable(smarty_modifier_default($_smarty_tpl->getVariable('groupDetails')->value['FeedThumb'],$_tmp2), null, null);?>
<?php $_smarty_tpl->tpl_vars["pageDescription"] = new Smarty_variable(smarty_modifier_truncate(smarty_modifier_strip_tags(smarty_modifier_strip($_smarty_tpl->getVariable('groupDetails')->value['GroupDesc']),false),160), null, null);?>
<?php $_smarty_tpl->tpl_vars["pageContent1"] = new Smarty_variable($_smarty_tpl->getVariable('groupDetails')->value['GroupDesc'], null, null);?>
<?php $_smarty_tpl->tpl_vars["pageContent2"] = new Smarty_variable($_smarty_tpl->getVariable('groupDetails')->value['Section2'], null, null);?>
<?php $_smarty_tpl->tpl_vars["pageContent3"] = new Smarty_variable($_smarty_tpl->getVariable('groupDetails')->value['Section3'], null, null);?>
<?php $_smarty_tpl->tpl_vars["pageContent4"] = new Smarty_variable($_smarty_tpl->getVariable('groupDetails')->value['Section4'], null, null);?>
<?php $_smarty_tpl->tpl_vars["pageContent5"] = new Smarty_variable($_smarty_tpl->getVariable('groupDetails')->value['Section5'], null, null);?>
<?php $_template = new Smarty_Internal_Template("/custom/front/header.tpl", $_smarty_tpl->smarty, $_smarty_tpl, $_smarty_tpl->cache_id, $_smarty_tpl->compile_id, null, null);
 echo $_template->getRenderedTemplate();?><?php $_template->updateParentVariables(0);?><?php unset($_template);?>
<!--== Begin <?php echo $_smarty_tpl->getVariable('TopicPage')->value;?>
 ==--><article class="topic"><div class="container-fluid px-0"><!-- Page header --><header id="page-header" class="section section-lg-tall"><div class="container"><div class="row"><div class="col-12"><!-- Breadcrumb --><nav aria-label="breadcrumb"><ol class="breadcrumb"><li class="breadcrumb-item"><a href="/"  name="home page link">Home</a></li><li class="breadcrumb-item active" aria-current="page" name="<?php echo $_smarty_tpl->getVariable('pageTitle')->value;?>
"><span class="d-sm-none"><?php echo smarty_modifier_truncate($_smarty_tpl->getVariable('pageTitle')->value,30,'..',true);?>
</span><span class="d-none d-sm-inline"><?php echo $_smarty_tpl->getVariable('pageTitle')->value;?>
</span></li></ol></nav><!-- /.breadcrumb --></div><!-- /.col --><div class="col-12"><!-- Related link --><div class="text-box shadow-sm"><p class="read letter-spacing-1-0 text-muted">Read more related content in</p><p class="feed"><span class="font-700 text-dark">Our </span><span class="font-300"><?php if ($_smarty_tpl->getVariable('feedDetails')->value['FeedName']!=''){?><a class="text-dark text-primary-hover" href="/Feed/<?php echo $_smarty_tpl->getVariable('feedDetails')->value['DomainKey'];?>
/" name="blog link"><?php echo $_smarty_tpl->getVariable('feedDetails')->value['FeedName'];?>
</a><?php }else{ ?><a class="text-dark text-primary-hover" href="/Feed/Latest-Articles/" name="blog link">Latest Articles</a><?php }?></span></p></div><!-- /.text-box --></div><!-- /.col --></div><!-- /.row --></div><!-- /.container --></header><!-- /#page-header --><!-- Page Content --><div id="page-content" class="container section-tall flush"><!-- Top Meta Section --><section class="row"><section class="col"><!-- page content --><div class="page-content"><!-- meta section --><div class="meta"><!-- featured image --><img class="img-featured lazyload" src="<?php echo $_smarty_tpl->getVariable('featuredThumb')->value;?>
" data-src="<?php echo $_smarty_tpl->getVariable('featuredImage')->value;?>
" alt="<?php echo $_smarty_tpl->getVariable('pageTitle')->value;?>
" /><h1><a class="text-dark" href="/SearchTopicGroup/<?php echo $_smarty_tpl->getVariable('domainKey')->value;?>
/"><?php echo $_smarty_tpl->getVariable('pageTitle')->value;?>
</a></h1><ul class="separator-list"><!-- author --><li><i class="fad fa-user-edit mr-4"></i><a class="text-muted" href="<?php echo $_smarty_tpl->getVariable('authorURL')->value;?>
" name="author <?php echo $_smarty_tpl->getVariable('authorName')->value;?>
"><?php echo $_smarty_tpl->getVariable('authorName')->value;?>
</a></li><!-- date --><li><i class="fad fa-calendar-alt mr-4"></i><a class="text-muted" href="javascript:void(0)" name="publish date"><?php echo $_smarty_tpl->getVariable('postDate')->value;?>
</a></li></ul></div><!-- /.meta --><!-- Social Share --><div class="share">
								<script type="text/javascript">
									// twitter share button
									window.twttr=(function(f,b,g){var e,c=f.getElementsByTagName(b)[0],a=window.twttr||{};if(f.getElementById(g)){return a}e=f.createElement(b);e.id=g;e.src="https://platform.twitter.com/widgets.js";c.parentNode.insertBefore(e,c);a._e=[];a.ready=function(d){a._e.push(d)};return a}(document,"script","twitter-wjs"));
								</script>
								<script>
									// skype share button
									(function(b,e,a){b.loadSkypeWebSdkAsync=b.loadSkypeWebSdkAsync||function(f){var d,g=e.getElementsByTagName(a)[0];if(e.getElementById(f.id)){return}d=e.createElement(a);d.id=f.id;d.src=f.scriptToLoad;d.onload=f.callback;g.parentNode.insertBefore(d,g)};var c={scriptToLoad:"https://swx.cdn.skype.com/shared/v/latest/skypewebsdk.js",id:"skype_web_sdk"};b.loadSkypeWebSdkAsync(c)})(window,document,"script");
								</script>
								<!-- facebook --><iframe data-src="https://www.facebook.com/plugins/share_button.php?href=<?php echo $_smarty_tpl->getVariable('THEFULLURL')->value;?>
SearchTopicGroup%2F<?php echo $_smarty_tpl->getVariable('domainKey')->value;?>
%2F&layout=button&size=large&width=77&height=28" class="lazyload facebook" width="77" height="28" frameborder="0" title="Facebook Share Button" scrolling="no" allowTransparency="true" allow="encrypted-media"></iframe><!-- twitter --><iframe data-src="https://platform.twitter.com/widgets/tweet_button.2d991e3dfc9abb2549972ce8b64c5d85.en.html#dnt=false&amp;id=twitter-widget-0&amp;lang=en&amp;original_referer=<?php echo $_smarty_tpl->getVariable('THEFULLURL')->value;?>
SearchTopicGroup%2F<?php echo $_smarty_tpl->getVariable('domainKey')->value;?>
%2F&amp;size=l&amp;type=share&amp;url=<?php echo $_smarty_tpl->getVariable('THEFULLURL')->value;?>
SearchTopicGroup%2F<?php echo $_smarty_tpl->getVariable('domainKey')->value;?>
%2F&amp;text=<?php echo $_smarty_tpl->getVariable('pageTitle')->value;?>
" id="twitter-wjs" class="lazyload twitter twitter-share-button twitter-share-button-rendered twitter-tweet-button" title="Twitter Tweet Button" frameborder="0" scrolling="no" allowtransparency="true"></iframe><!-- pinterest --><a data-pin-do="buttonBookmark" href="https://www.pinterest.com/pin/create/button/"></a><!-- skype --><div class="d-inline-block skype-share" data-href="" data-lang="en-US" data-text="Check out this website!" data-style="large"></div><!-- email --><a class="email d-none d-md-inline-block rounded" href="mailto:?subject=Check%20out%20this%20website%20|%20<?php echo smarty_modifier_truncate($_smarty_tpl->getVariable('pageTitle')->value,50);?>
&amp;body=Here's%20the%20link:%20<?php echo $_smarty_tpl->getVariable('THEFULLURL')->value;?>
SearchTopicGroup%2F<?php echo $_smarty_tpl->getVariable('domainKey')->value;?>
%2F" target="_blank"><i class="fas fa-paper-plane mr-2"></i> Email</a></div><!-- /.share --></div><!-- /.page-content --></section><!-- /.col --><!-- Sidebar content - top meta section -->					<aside class="col-auto col-lg-w-300px"><?php if ($_smarty_tpl->getVariable('TopicFormDisplay')->value!='d-none'){?><!-- Form widget --><div class="<?php echo $_smarty_tpl->getVariable('TopicFormDisplay')->value;?>
"><?php $_template = new Smarty_Internal_Template("/custom/front/view_side_all_form.tpl", $_smarty_tpl->smarty, $_smarty_tpl, $_smarty_tpl->cache_id, $_smarty_tpl->compile_id, null, null);
 echo $_template->getRenderedTemplate();?><?php $_template->updateParentVariables(0);?><?php unset($_template);?></div><?php }?><?php if ($_smarty_tpl->getVariable('TopicCTADisplay')->value!='d-none'){?><!-- CTA widget --><div class="<?php echo $_smarty_tpl->getVariable('TopicCTADisplay')->value;?>
"><?php $_template = new Smarty_Internal_Template("/custom/front/view_side_all_cta_widget.tpl", $_smarty_tpl->smarty, $_smarty_tpl, $_smarty_tpl->cache_id, $_smarty_tpl->compile_id, null, null);
 echo $_template->getRenderedTemplate();?><?php $_template->updateParentVariables(0);?><?php unset($_template);?></div><?php }?><?php if ($_smarty_tpl->getVariable('TopicSectionDisplay')->value!='d-none'){?><!-- Section/feed list widget --><div class="<?php echo $_smarty_tpl->getVariable('TopicSectionDisplay')->value;?>
"><?php $_template = new Smarty_Internal_Template("/custom/front/view_side_all_section_categories.tpl", $_smarty_tpl->smarty, $_smarty_tpl, $_smarty_tpl->cache_id, $_smarty_tpl->compile_id, null, null);
 echo $_template->getRenderedTemplate();?><?php $_template->updateParentVariables(0);?><?php unset($_template);?></div><?php }?><?php if ($_smarty_tpl->getVariable('TopicCardLgDisplay')->value!='d-none'){?><!-- Card-lg widgets --><div class="<?php echo $_smarty_tpl->getVariable('TopicCardLgDisplay')->value;?>
"><?php $_template = new Smarty_Internal_Template("/custom/front/view_side_topic_card_lg.tpl", $_smarty_tpl->smarty, $_smarty_tpl, $_smarty_tpl->cache_id, $_smarty_tpl->compile_id, null, null);
 echo $_template->getRenderedTemplate();?><?php $_template->updateParentVariables(0);?><?php unset($_template);?></div><?php }?><?php if ($_smarty_tpl->getVariable('TopicCarouselDisplay')->value!='d-none'){?><!-- Carousel widgets --><div class="<?php echo $_smarty_tpl->getVariable('TopicCarouselDisplay')->value;?>
"><?php $_template = new Smarty_Internal_Template("/custom/front/view_side_topic_carousel.tpl", $_smarty_tpl->smarty, $_smarty_tpl, $_smarty_tpl->cache_id, $_smarty_tpl->compile_id, null, null);
 echo $_template->getRenderedTemplate();?><?php $_template->updateParentVariables(0);?><?php unset($_template);?></div><?php }?><?php if ($_smarty_tpl->getVariable('TopicCardSmDisplay')->value!='d-none'){?><!-- Card-sm widgets --><div class="<?php echo $_smarty_tpl->getVariable('TopicCardSmDisplay')->value;?>
"><?php $_template = new Smarty_Internal_Template("/custom/front/view_side_topic_card_sm.tpl", $_smarty_tpl->smarty, $_smarty_tpl, $_smarty_tpl->cache_id, $_smarty_tpl->compile_id, null, null);
 echo $_template->getRenderedTemplate();?><?php $_template->updateParentVariables(0);?><?php unset($_template);?></div><?php }?><?php if ($_smarty_tpl->getVariable('TopicTwitterDisplay')->value!='d-none'){?><!-- Twitter feed widget --><div class="<?php echo $_smarty_tpl->getVariable('TopicTwitterDisplay')->value;?>
"><?php $_template = new Smarty_Internal_Template("/custom/front/view_side_all_twitter_feed.tpl", $_smarty_tpl->smarty, $_smarty_tpl, $_smarty_tpl->cache_id, $_smarty_tpl->compile_id, null, null);
 echo $_template->getRenderedTemplate();?><?php $_template->updateParentVariables(0);?><?php unset($_template);?></div><?php }?></aside><!-- /.col-auto --></section><!-- /.row --><?php if ($_smarty_tpl->getVariable('pageContent1')->value!=''){?><!-- Section #1 Page Content --><section class="row pb-lg-40"><div class="col"><!-- page content --><div class="page-content"><!-- content from editor --><div class="clearfix"><?php echo $_smarty_tpl->getVariable('pageContent1')->value;?>
</div></div><!-- /.page-content --></div><!-- /.col --><!-- Sidebar content - section #1 --><aside class="col-auto col-lg-w-300px"><?php if (count($_smarty_tpl->getVariable('resultList1')->value)>=1){?><div class="sidebar-content"><h5 class="title"><a href="javascript:void(0)" name="disabled link">More on this Topic</a></h5><div class="card-deck flex-column"><?php  $_smarty_tpl->tpl_vars['subTopics'] = new Smarty_Variable;
 $_from = $_smarty_tpl->getVariable('resultList1')->value; if (!is_array($_from) && !is_object($_from)) { settype($_from, 'array');}
if (count($_from) > 0){
    foreach ($_from as $_smarty_tpl->tpl_vars['subTopics']->key => $_smarty_tpl->tpl_vars['subTopics']->value){
?><?php $_template = new Smarty_Internal_Template("/custom/front/view_side_topic_subtopic_resultlist.tpl", $_smarty_tpl->smarty, $_smarty_tpl, $_smarty_tpl->cache_id, $_smarty_tpl->compile_id, null, null);
 echo $_template->getRenderedTemplate();?><?php $_template->updateParentVariables(0);?><?php unset($_template);?><?php }} ?></div><!-- /.card-deck --></div><!-- /.sidebar-content --><?php }else{ ?><!-- Sidebar card-sm fallback --><?php if (count($_smarty_tpl->getVariable('sectionLists')->value[4]['articleList'])>=1){?><div class="sidebar-content"><h5 class="title"><a href="/Feed/<?php echo $_smarty_tpl->getVariable('sectionLists')->value[4]['url'];?>
/" title="<?php echo $_smarty_tpl->getVariable('sectionLists')->value[4]['name'];?>
"><?php echo $_smarty_tpl->getVariable('sectionLists')->value[4]['name'];?>
</a></h5><div class="card-deck flex-column"><?php  $_smarty_tpl->tpl_vars['blogPostItem'] = new Smarty_Variable;
 $_from = $_smarty_tpl->getVariable('sectionLists')->value[4]['articleListRecentFive']; if (!is_array($_from) && !is_object($_from)) { settype($_from, 'array');}
if (count($_from) > 0){
    foreach ($_from as $_smarty_tpl->tpl_vars['blogPostItem']->key => $_smarty_tpl->tpl_vars['blogPostItem']->value){
?><?php $_template = new Smarty_Internal_Template("/custom/front/view_side_all_card_sm.tpl", $_smarty_tpl->smarty, $_smarty_tpl, $_smarty_tpl->cache_id, $_smarty_tpl->compile_id, null, null);
 echo $_template->getRenderedTemplate();?><?php $_template->updateParentVariables(0);?><?php unset($_template);?><?php }} ?></div><!-- /.card-deck --></div><!-- /.sidebar-content --><?php }?><!-- /$sectionLists|count gte 1 --><?php }?><!-- /$resultList1|count gte 1 --></aside><!-- /.col-auto --></section><!-- /.row --><?php }?><!-- /$pageContent1 neq '' --><?php if ($_smarty_tpl->getVariable('pageContent2')->value!=''){?><!-- Section #2 Page Content --><section class="row pb-lg-40"><div class="col"><!-- page content --><div class="page-content"><!-- content from editor --><div class="clearfix"><?php echo $_smarty_tpl->getVariable('pageContent2')->value;?>
</div></div><!-- /.page-content --></div><!-- /.col --><!-- Sidebar content - section #2 --><aside class="col-auto col-lg-w-300px"><?php if (count($_smarty_tpl->getVariable('resultList2')->value)>=1){?><div class="sidebar-content"><h5 class="title"><a href="javascript:void(0)" name="disabled link">More on this Topic</a></h5><div class="card-deck flex-column"><?php  $_smarty_tpl->tpl_vars['subTopics'] = new Smarty_Variable;
 $_from = $_smarty_tpl->getVariable('resultList2')->value; if (!is_array($_from) && !is_object($_from)) { settype($_from, 'array');}
if (count($_from) > 0){
    foreach ($_from as $_smarty_tpl->tpl_vars['subTopics']->key => $_smarty_tpl->tpl_vars['subTopics']->value){
?><?php $_template = new Smarty_Internal_Template("/custom/front/view_side_topic_subtopic_resultlist.tpl", $_smarty_tpl->smarty, $_smarty_tpl, $_smarty_tpl->cache_id, $_smarty_tpl->compile_id, null, null);
 echo $_template->getRenderedTemplate();?><?php $_template->updateParentVariables(0);?><?php unset($_template);?><?php }} ?></div><!-- /.card-deck --></div><!-- /.sidebar-content --><?php }else{ ?><!-- Sidebar card-sm fallback --><?php if (count($_smarty_tpl->getVariable('sectionLists')->value[5]['articleList'])>=1){?><div class="sidebar-content"><h5 class="title"><a href="/Feed/<?php echo $_smarty_tpl->getVariable('sectionLists')->value[5]['url'];?>
/" title="<?php echo $_smarty_tpl->getVariable('sectionLists')->value[5]['name'];?>
"><?php echo $_smarty_tpl->getVariable('sectionLists')->value[5]['name'];?>
</a></h5><div class="card-deck flex-column"><?php  $_smarty_tpl->tpl_vars['blogPostItem'] = new Smarty_Variable;
 $_from = $_smarty_tpl->getVariable('sectionLists')->value[5]['articleListRecentFive']; if (!is_array($_from) && !is_object($_from)) { settype($_from, 'array');}
if (count($_from) > 0){
    foreach ($_from as $_smarty_tpl->tpl_vars['blogPostItem']->key => $_smarty_tpl->tpl_vars['blogPostItem']->value){
?><?php $_template = new Smarty_Internal_Template("/custom/front/view_side_all_card_sm.tpl", $_smarty_tpl->smarty, $_smarty_tpl, $_smarty_tpl->cache_id, $_smarty_tpl->compile_id, null, null);
 echo $_template->getRenderedTemplate();?><?php $_template->updateParentVariables(0);?><?php unset($_template);?><?php }} ?></div><!-- /.card-deck --></div><!-- /.sidebar-content --><?php }?><!-- /$sectionLists|count gte 1 --><?php }?><!-- /$resultList2|count gte 1 --></aside><!-- /.col-auto --></section><!-- /.row --><?php }?><!-- /$pageContent2 neq '' --><?php if ($_smarty_tpl->getVariable('pageContent3')->value!=''){?><!-- Section #3 Page Content --><section class="row pb-lg-40"><div class="col"><!-- page content --><div class="page-content"><!-- content from editor --><div class="clearfix"><?php echo $_smarty_tpl->getVariable('pageContent3')->value;?>
</div></div><!-- /.page-content --></div><!-- /.col --><!-- Sidebar content - section #3 --><aside class="col-auto col-lg-w-300px"><?php if (count($_smarty_tpl->getVariable('resultList3')->value)>=1){?><div class="sidebar-content"><h5 class="title"><a href="javascript:void(0)" name="disabled link">More on this Topic</a></h5><div class="card-deck flex-column"><?php  $_smarty_tpl->tpl_vars['subTopics'] = new Smarty_Variable;
 $_from = $_smarty_tpl->getVariable('resultList3')->value; if (!is_array($_from) && !is_object($_from)) { settype($_from, 'array');}
if (count($_from) > 0){
    foreach ($_from as $_smarty_tpl->tpl_vars['subTopics']->key => $_smarty_tpl->tpl_vars['subTopics']->value){
?><?php $_template = new Smarty_Internal_Template("/custom/front/view_side_topic_subtopic_resultlist.tpl", $_smarty_tpl->smarty, $_smarty_tpl, $_smarty_tpl->cache_id, $_smarty_tpl->compile_id, null, null);
 echo $_template->getRenderedTemplate();?><?php $_template->updateParentVariables(0);?><?php unset($_template);?><?php }} ?></div><!-- /.card-deck --></div><!-- /.sidebar-content --><?php }else{ ?><!-- Sidebar card-sm fallback --><?php if (count($_smarty_tpl->getVariable('sectionLists')->value[6]['articleList'])>=1){?><div class="sidebar-content"><h5 class="title"><a href="/Feed/<?php echo $_smarty_tpl->getVariable('sectionLists')->value[6]['url'];?>
/" title="<?php echo $_smarty_tpl->getVariable('sectionLists')->value[6]['name'];?>
"><?php echo $_smarty_tpl->getVariable('sectionLists')->value[6]['name'];?>
</a></h5><div class="card-deck flex-column"><?php  $_smarty_tpl->tpl_vars['blogPostItem'] = new Smarty_Variable;
 $_from = $_smarty_tpl->getVariable('sectionLists')->value[6]['articleListRecentFive']; if (!is_array($_from) && !is_object($_from)) { settype($_from, 'array');}
if (count($_from) > 0){
    foreach ($_from as $_smarty_tpl->tpl_vars['blogPostItem']->key => $_smarty_tpl->tpl_vars['blogPostItem']->value){
?><?php $_template = new Smarty_Internal_Template("/custom/front/view_side_all_card_sm.tpl", $_smarty_tpl->smarty, $_smarty_tpl, $_smarty_tpl->cache_id, $_smarty_tpl->compile_id, null, null);
 echo $_template->getRenderedTemplate();?><?php $_template->updateParentVariables(0);?><?php unset($_template);?><?php }} ?></div><!-- /.card-deck --></div><!-- /.sidebar-content --><?php }?><!-- /$sectionLists|count gte 1 --><?php }?><!-- /$resultList3|count gte 1 --></aside><!-- /.col-auto --></section><!-- /.row --><?php }?><!-- /$pageContent3 neq '' --><?php if ($_smarty_tpl->getVariable('pageContent4')->value!=''){?><!-- Section #4 Page Content --><section class="row pb-lg-40"><div class="col"><!-- page content --><div class="page-content"><!-- content from editor --><div class="clearfix"><?php echo $_smarty_tpl->getVariable('pageContent4')->value;?>
</div></div><!-- /.page-content --></div><!-- /.col --><!-- Sidebar content - section #4 --><aside class="col-auto col-lg-w-300px"><?php if (count($_smarty_tpl->getVariable('resultList4')->value)>=1){?><div class="sidebar-content"><h5 class="title"><a href="javascript:void(0)" name="disabled link">More on this Topic</a></h5><div class="card-deck flex-column"><?php  $_smarty_tpl->tpl_vars['subTopics'] = new Smarty_Variable;
 $_from = $_smarty_tpl->getVariable('resultList4')->value; if (!is_array($_from) && !is_object($_from)) { settype($_from, 'array');}
if (count($_from) > 0){
    foreach ($_from as $_smarty_tpl->tpl_vars['subTopics']->key => $_smarty_tpl->tpl_vars['subTopics']->value){
?><?php $_template = new Smarty_Internal_Template("/custom/front/view_side_topic_subtopic_resultlist.tpl", $_smarty_tpl->smarty, $_smarty_tpl, $_smarty_tpl->cache_id, $_smarty_tpl->compile_id, null, null);
 echo $_template->getRenderedTemplate();?><?php $_template->updateParentVariables(0);?><?php unset($_template);?><?php }} ?></div><!-- /.card-deck --></div><!-- /.sidebar-content --><?php }else{ ?><!-- Sidebar card-sm fallback --><?php if (count($_smarty_tpl->getVariable('sectionLists')->value[7]['articleList'])>=1){?><div class="sidebar-content"><h5 class="title"><a href="/Feed/<?php echo $_smarty_tpl->getVariable('sectionLists')->value[7]['url'];?>
/" title="<?php echo $_smarty_tpl->getVariable('sectionLists')->value[7]['name'];?>
"><?php echo $_smarty_tpl->getVariable('sectionLists')->value[7]['name'];?>
</a></h5><div class="card-deck flex-column"><?php  $_smarty_tpl->tpl_vars['blogPostItem'] = new Smarty_Variable;
 $_from = $_smarty_tpl->getVariable('sectionLists')->value[7]['articleListRecentFive']; if (!is_array($_from) && !is_object($_from)) { settype($_from, 'array');}
if (count($_from) > 0){
    foreach ($_from as $_smarty_tpl->tpl_vars['blogPostItem']->key => $_smarty_tpl->tpl_vars['blogPostItem']->value){
?><?php $_template = new Smarty_Internal_Template("/custom/front/view_side_all_card_sm.tpl", $_smarty_tpl->smarty, $_smarty_tpl, $_smarty_tpl->cache_id, $_smarty_tpl->compile_id, null, null);
 echo $_template->getRenderedTemplate();?><?php $_template->updateParentVariables(0);?><?php unset($_template);?><?php }} ?></div><!-- /.card-deck --></div><!-- /.sidebar-content --><?php }?><!-- /$sectionLists|count gte 1 --><?php }?><!-- /$resultList4|count gte 1 --></aside><!-- /.col-auto --></section><!-- /.row --><?php }?><!-- /$pageContent4 neq '' --><?php if ($_smarty_tpl->getVariable('pageContent5')->value!=''){?><!-- Section #5 Page Content --><section class="row"><div class="col"><!-- page content --><div class="page-content"><!-- content from editor --><div class="clearfix"><?php echo $_smarty_tpl->getVariable('pageContent5')->value;?>
</div></div><!-- /.page-content --></div><!-- /.col --><!-- Sidebar content - section #5 --><aside class="col-auto col-lg-w-300px"><?php if (count($_smarty_tpl->getVariable('resultList5')->value)>=1){?><div class="sidebar-content"><h5 class="title"><a href="javascript:void(0)" name="disabled link">More on this Topic</a></h5><div class="card-deck flex-column"><?php  $_smarty_tpl->tpl_vars['subTopics'] = new Smarty_Variable;
 $_from = $_smarty_tpl->getVariable('resultList5')->value; if (!is_array($_from) && !is_object($_from)) { settype($_from, 'array');}
if (count($_from) > 0){
    foreach ($_from as $_smarty_tpl->tpl_vars['subTopics']->key => $_smarty_tpl->tpl_vars['subTopics']->value){
?><?php $_template = new Smarty_Internal_Template("/custom/front/view_side_topic_subtopic_resultlist.tpl", $_smarty_tpl->smarty, $_smarty_tpl, $_smarty_tpl->cache_id, $_smarty_tpl->compile_id, null, null);
 echo $_template->getRenderedTemplate();?><?php $_template->updateParentVariables(0);?><?php unset($_template);?><?php }} ?></div><!-- /.card-deck --></div><!-- /.sidebar-content --><?php }else{ ?><!-- Sidebar card-sm fallback --><?php if (count($_smarty_tpl->getVariable('sectionLists')->value[8]['articleList'])>=1){?><div class="sidebar-content"><h5 class="title"><a href="/Feed/<?php echo $_smarty_tpl->getVariable('sectionLists')->value[8]['url'];?>
/" title="<?php echo $_smarty_tpl->getVariable('sectionLists')->value[8]['name'];?>
"><?php echo $_smarty_tpl->getVariable('sectionLists')->value[8]['name'];?>
</a></h5><div class="card-deck flex-column"><?php  $_smarty_tpl->tpl_vars['blogPostItem'] = new Smarty_Variable;
 $_from = $_smarty_tpl->getVariable('sectionLists')->value[8]['articleListRecentFive']; if (!is_array($_from) && !is_object($_from)) { settype($_from, 'array');}
if (count($_from) > 0){
    foreach ($_from as $_smarty_tpl->tpl_vars['blogPostItem']->key => $_smarty_tpl->tpl_vars['blogPostItem']->value){
?><?php $_template = new Smarty_Internal_Template("/custom/front/view_side_all_card_sm.tpl", $_smarty_tpl->smarty, $_smarty_tpl, $_smarty_tpl->cache_id, $_smarty_tpl->compile_id, null, null);
 echo $_template->getRenderedTemplate();?><?php $_template->updateParentVariables(0);?><?php unset($_template);?><?php }} ?></div><!-- /.card-deck --></div><!-- /.sidebar-content --><?php }?><!-- /$sectionLists|count gte 1 --><?php }?><!-- /$resultList5|count gte 1 --></aside><!-- /.col-auto --></section><!-- /.row --><?php }?><!-- /$pageContent5 neq '' --></div><!-- /#page-content.container --></div><!-- /.container-fluid --></article><!-- /.topic --><!-- social widget scripts --><script type="text/javascript" src="https://platform.twitter.com/widgets.js" async charset="utf-8"></script><script type="text/javascript" src="https://assets.pinterest.com/js/pinit.js" async defer></script>
<?php $_template = new Smarty_Internal_Template("/custom/front/footer.tpl", $_smarty_tpl->smarty, $_smarty_tpl, $_smarty_tpl->cache_id, $_smarty_tpl->compile_id, null, null);
 echo $_template->getRenderedTemplate();?><?php $_template->updateParentVariables(0);?><?php unset($_template);?>