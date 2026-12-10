<?php /* Smarty version Smarty3-RC3, created on 2019-06-27 17:22:50
         compiled from "/var/www/html/cdp/views/templates//core/front/bodysearchresults.tpl" */ ?>
<?php /*%%SmartyHeaderCode:14963590315d154fca5962a1-33075767%%*/if(!defined('SMARTY_DIR')) exit('no direct access allowed');
$_smarty_tpl->decodeProperties(array (
  'file_dependency' => 
  array (
    '3c3674693584309516f7c51995d96f604fdf3cad' => 
    array (
      0 => '/var/www/html/cdp/views/templates//core/front/bodysearchresults.tpl',
      1 => 1554925899,
    ),
  ),
  'nocache_hash' => '14963590315d154fca5962a1-33075767',
  'function' => 
  array (
  ),
  'has_nocache_code' => false,
)); /*/%%SmartyHeaderCode%%*/?>
<?php if (!is_callable('smarty_modifier_strip_tags')) include '/var/www/html/cdp/views/libs/plugins/modifier.strip_tags.php';
if (!is_callable('smarty_modifier_wordwrap')) include '/var/www/html/cdp/views/libs/plugins/modifier.wordwrap.php';
if (!is_callable('smarty_modifier_truncate')) include '/var/www/html/cdp/views/libs/plugins/modifier.truncate.php';
?><?php $_template = new Smarty_Internal_Template("/custom/front/header.tpl", $_smarty_tpl->smarty, $_smarty_tpl, $_smarty_tpl->cache_id, $_smarty_tpl->compile_id, null, null);
 echo $_template->getRenderedTemplate();?><?php $_template->updateParentVariables(0);?><?php unset($_template);?>
<?php echo $_smarty_tpl->getVariable('SubtopicPage')->value;?>
<main id="page-content" class="subtopic"><!-- Page Header --><div id="page-header" class="subtopic parallax lazyBack" style="background-image:url(<?php if ($_smarty_tpl->getVariable('HeaderImgSubtopic')->value!=''){?><?php echo $_smarty_tpl->getVariable('HeaderImgSubtopic')->value;?>
<?php }else{ ?><?php echo $_smarty_tpl->getVariable('HeaderImgAll')->value;?>
<?php }?>)"><div class="full-section-overlay-color animated fadeInOpaque5 duration_1_5"></div><div class="container"><div class="row"><div class="col-12 animated fadeInUp delay_5ms duration_1_5"><h1><a href="<?php echo $_smarty_tpl->getVariable('baseURL')->value;?>
" title="<?php echo $_smarty_tpl->getVariable('topicDetails')->value['TopicName'];?>
"><?php echo $_smarty_tpl->getVariable('topicDetails')->value['TopicName'];?>
</a></h1><h2 class="headline-2"><?php echo smarty_modifier_truncate(smarty_modifier_wordwrap(smarty_modifier_strip_tags($_smarty_tpl->getVariable('topicDetails')->value['TopicDesc'],true)),180);?>
</h2></div><!-- /.col --></div><!-- /.row --></div><!-- /.container --><a class="go-to-section" href="<?php echo $_smarty_tpl->getVariable('baseURL')->value;?>
#go-to-section"><i class="fal fa-angle-down"></i></a></div><!-- /#page-header --><!-- featured image mobile --><?php if ($_smarty_tpl->getVariable('topicDetails')->value['FeedImage']!=''){?><div class="container-fluid px-0 hides_992"><div class="row no-gutters"><div class="col-12"><div class="blog-article-thumbnail"><img class="img_object_fit_featured" src="<?php echo $_smarty_tpl->getVariable('topicDetails')->value['FeedImage'];?>
" alt="<?php echo $_smarty_tpl->getVariable('topicDetails')->value['TopicName'];?>
" title="<?php echo $_smarty_tpl->getVariable('topicDetails')->value['TopicName'];?>
" /></div></div><!-- /.col --></div><!-- /.row --></div><!-- /.container --><?php }else{ ?><?php }?><!--== Page Container ==--><div class="container"><div class="row"><div class="col-12 col-lg-9"><div id="go-to-section"></div><!-- begin article --><article class="blog-article animated fadeInUp duration_1_4"><!-- featured image desktop --><?php if ($_smarty_tpl->getVariable('topicDetails')->value['FeedImage']!=''){?><div class="blog-article-thumbnail shows_992"><img class="img_object_fit_featured" src="<?php echo $_smarty_tpl->getVariable('topicDetails')->value['FeedImage'];?>
" alt="<?php echo $_smarty_tpl->getVariable('topicDetails')->value['TopicName'];?>
" title="<?php echo $_smarty_tpl->getVariable('topicDetails')->value['TopicName'];?>
" /></div><?php }else{ ?><?php }?><!-- page details --><div class="blog-article-details"><?php if ($_smarty_tpl->getVariable('TopicDesc')->value!=''){?><!--main heading--><header><p class="post-title"><?php echo $_smarty_tpl->getVariable('topicDetails')->value['TopicName'];?>
</p><!--social sharing--><div class="socialButtons"><div class="addthis_inline_share_toolbox"></div></div></header><!-- page content from admin/editor section --><section class=" mgb30 clearfix"><?php echo $_smarty_tpl->getVariable('TopicDesc')->value;?>
</section><?php }?></div><!-- /.blog-article-details --></article><!-- /.blog-article --><footer class=""><!-- share this post --><div class="socialButtons share_bottom_page"><p class="sharePost"><i class="fal fa-share-square"></i> Share This Post<div class="disp-ib vertalignm addthis_inline_share_toolbox_jomu"></div></p></div></footer></div><!-- /page body column 9 --><!--== Sidebar Widget ==--><aside class="col-12 col-lg-3" itemscope="" itemtype="https://schema.org/WPSideBar"><div style="display:<?php echo $_smarty_tpl->getVariable('SubTopicFormWidgDisplay')->value;?>
"><?php $_template = new Smarty_Internal_Template("/custom/front/viewsidebarcapturewidget_formcontact.tpl", $_smarty_tpl->smarty, $_smarty_tpl, $_smarty_tpl->cache_id, $_smarty_tpl->compile_id, null, null);
 echo $_template->getRenderedTemplate();?><?php $_template->updateParentVariables(0);?><?php unset($_template);?></div><div style="display:none"><?php $_template = new Smarty_Internal_Template("/custom/front/viewsidebardisplaywidget_ctacontact.tpl", $_smarty_tpl->smarty, $_smarty_tpl, $_smarty_tpl->cache_id, $_smarty_tpl->compile_id, null, null);
 echo $_template->getRenderedTemplate();?><?php $_template->updateParentVariables(0);?><?php unset($_template);?></div><div><?php $_template = new Smarty_Internal_Template("/custom/front/viewsidebardisplaywidget_subtopic.tpl", $_smarty_tpl->smarty, $_smarty_tpl, $_smarty_tpl->cache_id, $_smarty_tpl->compile_id, null, null);
 echo $_template->getRenderedTemplate();?><?php $_template->updateParentVariables(0);?><?php unset($_template);?></div><div style="display:none"><?php $_template = new Smarty_Internal_Template("/custom/front/viewsidebardisplaywidget_sm_subtopic.tpl", $_smarty_tpl->smarty, $_smarty_tpl, $_smarty_tpl->cache_id, $_smarty_tpl->compile_id, null, null);
 echo $_template->getRenderedTemplate();?><?php $_template->updateParentVariables(0);?><?php unset($_template);?></div><div style="display:<?php echo $_smarty_tpl->getVariable('SubTopicQuoteWidgDisplay')->value;?>
"><?php $_template = new Smarty_Internal_Template("/custom/front/viewsidebardisplaywidget_dailyquote.tpl", $_smarty_tpl->smarty, $_smarty_tpl, $_smarty_tpl->cache_id, $_smarty_tpl->compile_id, null, null);
 echo $_template->getRenderedTemplate();?><?php $_template->updateParentVariables(0);?><?php unset($_template);?></div></aside><!-- /.col --></div><!-- /.row --></div><!-- /.container --></main><!-- /#page-content -->
<?php $_template = new Smarty_Internal_Template("/custom/front/footer.tpl", $_smarty_tpl->smarty, $_smarty_tpl, $_smarty_tpl->cache_id, $_smarty_tpl->compile_id, null, null);
 echo $_template->getRenderedTemplate();?><?php $_template->updateParentVariables(0);?><?php unset($_template);?>