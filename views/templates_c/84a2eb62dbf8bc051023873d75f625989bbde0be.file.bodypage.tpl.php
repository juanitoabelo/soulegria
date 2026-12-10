<?php /* Smarty version Smarty3-RC3, created on 2019-05-02 12:24:43
         compiled from "/var/www/html/cdp/views/templates//core/front/bodypage.tpl" */ ?>
<?php /*%%SmartyHeaderCode:11234164715ccb35eb16e035-94417980%%*/if(!defined('SMARTY_DIR')) exit('no direct access allowed');
$_smarty_tpl->decodeProperties(array (
  'file_dependency' => 
  array (
    '84a2eb62dbf8bc051023873d75f625989bbde0be' => 
    array (
      0 => '/var/www/html/cdp/views/templates//core/front/bodypage.tpl',
      1 => 1554925899,
    ),
  ),
  'nocache_hash' => '11234164715ccb35eb16e035-94417980',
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
<!-- Foundation Page Parameters --><div style="display:none"><?php echo $_smarty_tpl->getVariable('YExtraMeta')->value;?>
</div><?php echo $_smarty_tpl->getVariable('FoundationPage')->value;?>
<main id="page-content" class="pages"><!-- Page Header --><div id="page-header" class="pages parallax lazyBack" style="background-image:url(<?php if ($_smarty_tpl->getVariable('HeaderImgPages')->value!=''){?><?php echo $_smarty_tpl->getVariable('HeaderImgPages')->value;?>
<?php }else{ ?><?php echo $_smarty_tpl->getVariable('HeaderImgAll')->value;?>
<?php }?>)"><div class="full-section-overlay-color animated fadeInOpaque5 duration_1_5"></div><div class="container"><div class="row"><div class="col-12 animated fadeInUp delay_5ms duration_1_5"><h1><a href="/f/<?php echo $_smarty_tpl->getVariable('pageDetails')->value['DomainKey'];?>
/" title="<?php echo $_smarty_tpl->getVariable('pageDetails')->value['PageTitle'];?>
"><?php echo $_smarty_tpl->getVariable('pageDetails')->value['PageTitle'];?>
</a></h1><h2 class="headline-2"><?php echo smarty_modifier_truncate(smarty_modifier_wordwrap(smarty_modifier_strip_tags($_smarty_tpl->getVariable('pageDetails')->value['PageHTML'],true)),160);?>
</h2></div><!-- /.col --></div><!-- /.row --></div><!-- /.container --><a class="go-to-section" href="/f/<?php echo $_smarty_tpl->getVariable('pageDetails')->value['DomainKey'];?>
/#go-to-section"><i class="fal fa-angle-down"></i></a></div><!-- /#page-header --><!-- featured image mobile --><?php if ($_smarty_tpl->getVariable('pageDetails')->value['HeadImage']!=''){?><div class="container-fluid px-0 hides_992"><div class="row no-gutters"><div class="col-12"><div class="blog-article-thumbnail"><img class="img_object_fit_featured" src="<?php echo $_smarty_tpl->getVariable('pageDetails')->value['HeadImage'];?>
" alt="<?php echo $_smarty_tpl->getVariable('pageDetails')->value['PageTitle'];?>
" title="<?php echo $_smarty_tpl->getVariable('pageDetails')->value['PageTitle'];?>
" /></div></div><!-- /.col --></div><!-- /.row --></div><!-- /.container --><?php }else{ ?><?php }?><!--== Page Container ==--><div class="container"><div class="row"><div class="col-12 col-lg-9"><div id="go-to-section">go-to-section</div><!-- begin article --><article class="blog-article animated fadeInUp duration_1_4"><!-- featured image desktop --><?php if ($_smarty_tpl->getVariable('pageDetails')->value['HeadImage']!=''){?><div class="blog-article-thumbnail shows_992"><img class="img_object_fit_featured" src="<?php echo $_smarty_tpl->getVariable('pageDetails')->value['HeadImage'];?>
" alt="<?php echo $_smarty_tpl->getVariable('pageDetails')->value['PageTitle'];?>
" title="<?php echo $_smarty_tpl->getVariable('pageDetails')->value['PageTitle'];?>
" /></div><?php }else{ ?><?php }?><!-- article details --><div class="blog-article-details"><!-- heading --><p class="post-title"><?php echo $_smarty_tpl->getVariable('pageDetails')->value['PageTitle'];?>
</p><!-- main content --><section class="mgb30 clearfix"><?php echo $_smarty_tpl->getVariable('pageDetails')->value['PageHTML'];?>
</section></div><!-- /.blog-article-details --></article><!-- /.blog-article --></div><!-- /.col --><!--== Sidebar ==--><aside class="col-12 col-lg-3" itemscope="" itemtype="https://schema.org/WPSideBar"><div style="display:<?php echo $_smarty_tpl->getVariable('PagesFormWidgDisplay')->value;?>
"><?php $_template = new Smarty_Internal_Template("/custom/front/viewsidebarcapturewidget_formcontact.tpl", $_smarty_tpl->smarty, $_smarty_tpl, $_smarty_tpl->cache_id, $_smarty_tpl->compile_id, null, null);
 echo $_template->getRenderedTemplate();?><?php $_template->updateParentVariables(0);?><?php unset($_template);?></div><div><?php $_template = new Smarty_Internal_Template("/custom/front/viewsidebardisplaywidget_sections.tpl", $_smarty_tpl->smarty, $_smarty_tpl, $_smarty_tpl->cache_id, $_smarty_tpl->compile_id, null, null);
 echo $_template->getRenderedTemplate();?><?php $_template->updateParentVariables(0);?><?php unset($_template);?></div><div style="display:none"><?php $_template = new Smarty_Internal_Template("/custom/front/viewsidebardisplaywidget_ctacontact.tpl", $_smarty_tpl->smarty, $_smarty_tpl, $_smarty_tpl->cache_id, $_smarty_tpl->compile_id, null, null);
 echo $_template->getRenderedTemplate();?><?php $_template->updateParentVariables(0);?><?php unset($_template);?></div><div><?php $_template = new Smarty_Internal_Template("/custom/front/viewsidebardisplaywidget_foundation.tpl", $_smarty_tpl->smarty, $_smarty_tpl, $_smarty_tpl->cache_id, $_smarty_tpl->compile_id, null, null);
 echo $_template->getRenderedTemplate();?><?php $_template->updateParentVariables(0);?><?php unset($_template);?></div><div style="display:none"><?php $_template = new Smarty_Internal_Template("/custom/front/viewsidebardisplaywidget_sm_foundation.tpl", $_smarty_tpl->smarty, $_smarty_tpl, $_smarty_tpl->cache_id, $_smarty_tpl->compile_id, null, null);
 echo $_template->getRenderedTemplate();?><?php $_template->updateParentVariables(0);?><?php unset($_template);?></div><div style="display:none"><?php $_template = new Smarty_Internal_Template("/custom/front/viewsidebardisplaywidget_twotabs_slider.tpl", $_smarty_tpl->smarty, $_smarty_tpl, $_smarty_tpl->cache_id, $_smarty_tpl->compile_id, null, null);
 echo $_template->getRenderedTemplate();?><?php $_template->updateParentVariables(0);?><?php unset($_template);?></div><div style="display:<?php echo $_smarty_tpl->getVariable('PagesQuoteWidgDisplay')->value;?>
"><?php $_template = new Smarty_Internal_Template("/custom/front/viewsidebardisplaywidget_dailyquote.tpl", $_smarty_tpl->smarty, $_smarty_tpl, $_smarty_tpl->cache_id, $_smarty_tpl->compile_id, null, null);
 echo $_template->getRenderedTemplate();?><?php $_template->updateParentVariables(0);?><?php unset($_template);?></div></aside></div><!-- /.row --></div><!-- /.container --></main><!-- /#page-content -->
<?php $_template = new Smarty_Internal_Template("/custom/front/footer.tpl", $_smarty_tpl->smarty, $_smarty_tpl, $_smarty_tpl->cache_id, $_smarty_tpl->compile_id, null, null);
 echo $_template->getRenderedTemplate();?><?php $_template->updateParentVariables(0);?><?php unset($_template);?>