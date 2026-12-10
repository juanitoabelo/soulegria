<?php /* Smarty version Smarty3-RC3, created on 2019-12-16 14:52:25
         compiled from "/var/www/html/canopy/views/templates//core/front/bodypage.tpl" */ ?>
<?php /*%%SmartyHeaderCode:1530022415df7fc995ef712-14678462%%*/if(!defined('SMARTY_DIR')) exit('no direct access allowed');
$_smarty_tpl->decodeProperties(array (
  'file_dependency' => 
  array (
    '3a7eb18de06b2d200458cf0d68efd6d004a6b37a' => 
    array (
      0 => '/var/www/html/canopy/views/templates//core/front/bodypage.tpl',
      1 => 1576533071,
    ),
  ),
  'nocache_hash' => '1530022415df7fc995ef712-14678462',
  'function' => 
  array (
  ),
  'has_nocache_code' => false,
)); /*/%%SmartyHeaderCode%%*/?>
<?php if (!is_callable('smarty_modifier_strip')) include '/var/www/html/canopy/views/libs/plugins/modifier.strip.php';
if (!is_callable('smarty_modifier_truncate')) include '/var/www/html/canopy/views/libs/plugins/modifier.truncate.php';
if (!is_callable('smarty_modifier_relative_date')) include '/var/www/html/canopy/views/libs/plugins/modifier.relative_date.php';
if (!is_callable('smarty_modifier_default')) include '/var/www/html/canopy/views/libs/plugins/modifier.default.php';
if (!is_callable('smarty_modifier_strip_tags')) include '/var/www/html/canopy/views/libs/plugins/modifier.strip_tags.php';
?><?php $_smarty_tpl->tpl_vars["pagetype"] = new Smarty_variable("Foundation page", null, null);?>
<?php $_smarty_tpl->tpl_vars["pageID"] = new Smarty_variable($_smarty_tpl->getVariable('pageDetails')->value['PageID'], null, null);?><?php $_smarty_tpl->tpl_vars["pageTitle"] = new Smarty_variable($_smarty_tpl->getVariable('pageDetails')->value['PageTitle'], null, null);?><?php $_smarty_tpl->tpl_vars["pageSubtitle"] = new Smarty_variable(smarty_modifier_truncate(smarty_modifier_strip($_smarty_tpl->getVariable('pageDetails')->value['HeadText1']),38), null, null);?><?php $_smarty_tpl->tpl_vars["domainKey"] = new Smarty_variable($_smarty_tpl->getVariable('pageDetails')->value['DomainKey'], null, null);?><?php $_smarty_tpl->tpl_vars["modifiedDate"] = new Smarty_variable(smarty_modifier_relative_date($_smarty_tpl->getVariable('pageDetails')->value['ModifiedDate']), null, null);?><?php ob_start();?><?php echo $_smarty_tpl->getVariable('ImgPlaceholder')->value;?>
<?php $_tmp1=ob_get_clean();?><?php $_smarty_tpl->tpl_vars["featuredImage"] = new Smarty_variable(smarty_modifier_default($_smarty_tpl->getVariable('pageDetails')->value['HeadImage'],$_tmp1), null, null);?><?php ob_start();?><?php echo $_smarty_tpl->getVariable('ImgPlaceholderThumb')->value;?>
<?php $_tmp2=ob_get_clean();?><?php $_smarty_tpl->tpl_vars["featuredThumb"] = new Smarty_variable(smarty_modifier_default($_smarty_tpl->getVariable('pageDetails')->value['FeedThumb'],$_tmp2), null, null);?><?php ob_start();?><?php echo smarty_modifier_truncate(smarty_modifier_strip_tags(smarty_modifier_strip($_smarty_tpl->getVariable('pageDetails')->value['PageHTML']),false),160);?>
<?php $_tmp3=ob_get_clean();?><?php $_smarty_tpl->tpl_vars["pageDescription"] = new Smarty_variable(smarty_modifier_default($_smarty_tpl->getVariable('pageDetails')->value['MetaDesc'],$_tmp3), null, null);?><?php $_smarty_tpl->tpl_vars["pageContent1"] = new Smarty_variable($_smarty_tpl->getVariable('pageDetails')->value['PageHTML'], null, null);?><?php $_smarty_tpl->tpl_vars["pageContent2"] = new Smarty_variable($_smarty_tpl->getVariable('pageDetails')->value['Block2'], null, null);?><?php $_smarty_tpl->tpl_vars["ctaStatement"] = new Smarty_variable(smarty_modifier_truncate(smarty_modifier_strip($_smarty_tpl->getVariable('pageDetails')->value['HeadText2']),76), null, null);?><?php $_smarty_tpl->tpl_vars["ctaButtonText"] = new Smarty_variable(smarty_modifier_truncate(smarty_modifier_strip($_smarty_tpl->getVariable('pageDetails')->value['Block3']),22,''), null, null);?><?php $_smarty_tpl->tpl_vars["ctaButtonURL"] = new Smarty_variable($_smarty_tpl->getVariable('pageDetails')->value['Block4'], null, null);?><?php $_smarty_tpl->tpl_vars["sidebarRight"] = new Smarty_variable($_smarty_tpl->getVariable('pageDetails')->value['RightContent'], null, null);?>
<?php $_template = new Smarty_Internal_Template("custom/front/header.tpl", $_smarty_tpl->smarty, $_smarty_tpl, $_smarty_tpl->cache_id, $_smarty_tpl->compile_id, null, null);
 echo $_template->getRenderedTemplate();?><?php $_template->updateParentVariables(0);?><?php unset($_template);?>
<!--== Begin <?php echo $_smarty_tpl->getVariable('FoundationPage')->value;?>
 ==--><article class="pages"><div class="container-fluid px-0"><!-- Page header --><header class="page-header section-tall flush"><div class="container"><div class="row justify-content-center"><div class="col-12 align-self-center"><h1 class="text-center mb-10"><?php echo $_smarty_tpl->getVariable('pageTitle')->value;?>
</h1><!-- Breadcrumb --><nav aria-label="breadcrumb"><ol class="breadcrumb justify-content-center"><li class="breadcrumb-item"><a href="/"  name="home page link">Home</a></li><li class="breadcrumb-item active" aria-current="page" name="<?php echo $_smarty_tpl->getVariable('pageTitle')->value;?>
"><span class="d-sm-none"><?php echo smarty_modifier_truncate($_smarty_tpl->getVariable('pageTitle')->value,30,'..',true);?>
</span><span class="d-none d-sm-inline"><?php echo $_smarty_tpl->getVariable('pageTitle')->value;?>
</span></li></ol></nav><!-- /.breadcrumb --></div><!-- /.col --></div><!-- /.row --></div><!-- /.container --></header><!-- /.page-header --><!-- Page Content --><div id="page-content" class="container section-tall flush"><div class="row"><!-- Page content column --><section class="col"><div class="page-content"><!-- meta section --><div class="meta"><img class="img-featured lazyload" src="<?php echo $_smarty_tpl->getVariable('featuredThumb')->value;?>
" data-src="<?php echo $_smarty_tpl->getVariable('featuredImage')->value;?>
" alt="<?php echo $_smarty_tpl->getVariable('pageTitle')->value;?>
" /><?php if ($_smarty_tpl->getVariable('pageSubtitle')->value!=''){?><p class="mb-3 font-14 font-lg-15 text-uppercase text-muted"><?php echo $_smarty_tpl->getVariable('pageSubtitle')->value;?>
</p><?php }?><p class="h2 mt-0 title mb-25"><a class="text-dark" href="/f/<?php echo $_smarty_tpl->getVariable('domainKey')->value;?>
/"><?php echo $_smarty_tpl->getVariable('pageTitle')->value;?>
</a></p><ul class="separator-list"><li><i class="fad fa-calendar-alt mr-4"></i><a class="text-muted" href="javascript:void(0)" name="publish date">Updated <?php echo $_smarty_tpl->getVariable('modifiedDate')->value;?>
</a></li></ul></div><!-- /.meta --><div class="row"><!-- content from editor (block #1) --><?php if ($_smarty_tpl->getVariable('pageContent1')->value!=''){?><section class="col-12"><div class="block-1 clearfix"><?php echo $_smarty_tpl->getVariable('pageContent1')->value;?>
</div></section><!-- /.col --><?php }?><!-- Page call-to-action --><?php if (($_smarty_tpl->getVariable('ctaStatement')->value=='')||$_smarty_tpl->getVariable('ctaButtonText')->value==''||$_smarty_tpl->getVariable('ctaButtonURL')->value==''){?><?php }else{ ?><section class="col-12"><div class="section section-cta px-15"><div class="d-flex flex-column align-items-center flex-lg-row justify-content-lg-between"><h5 class="cta-text"><?php echo $_smarty_tpl->getVariable('ctaStatement')->value;?>
</h5><a class="btn btn-outline" href="<?php echo $_smarty_tpl->getVariable('ctaButtonURL')->value;?>
" name="call-to-action button link"><?php echo $_smarty_tpl->getVariable('ctaButtonText')->value;?>
</a></div></div><!-- /.section-cta --></section><!-- /.section-cta.col --><?php }?><!-- content from editor (block #2) --><?php if ($_smarty_tpl->getVariable('pageContent2')->value!=''){?><section class="col-12"><div class="block-2 clearfix"><?php echo $_smarty_tpl->getVariable('pageContent2')->value;?>
</div></section><!-- /.col --><?php }?></div><!-- /.row --></div><!-- /.page-content --></section><!-- /.col --><!-- Sidebar content column -->					<aside class="col-auto col-lg-w-300px<?php if ($_smarty_tpl->getVariable('sidebarRight')->value==0){?> order-lg-first<?php }?>"><?php if ($_smarty_tpl->getVariable('PageFormDisplay')->value!='d-none'){?><!-- Form widget --><div class="<?php echo $_smarty_tpl->getVariable('PageFormDisplay')->value;?>
"><?php $_template = new Smarty_Internal_Template("/custom/front/view_side_all_form.tpl", $_smarty_tpl->smarty, $_smarty_tpl, $_smarty_tpl->cache_id, $_smarty_tpl->compile_id, null, null);
 echo $_template->getRenderedTemplate();?><?php $_template->updateParentVariables(0);?><?php unset($_template);?></div><?php }?><?php if ($_smarty_tpl->getVariable('PageCTADisplay')->value!='d-none'){?><!-- CTA widget --><div class="<?php echo $_smarty_tpl->getVariable('PageCTADisplay')->value;?>
"><?php $_template = new Smarty_Internal_Template("/custom/front/view_side_all_cta_widget.tpl", $_smarty_tpl->smarty, $_smarty_tpl, $_smarty_tpl->cache_id, $_smarty_tpl->compile_id, null, null);
 echo $_template->getRenderedTemplate();?><?php $_template->updateParentVariables(0);?><?php unset($_template);?></div><?php }?><?php if ($_smarty_tpl->getVariable('PageSectionDisplay')->value!='d-none'){?><!-- Section/feed list widget --><div class="<?php echo $_smarty_tpl->getVariable('PageSectionDisplay')->value;?>
"><?php $_template = new Smarty_Internal_Template("/custom/front/view_side_all_section_categories.tpl", $_smarty_tpl->smarty, $_smarty_tpl, $_smarty_tpl->cache_id, $_smarty_tpl->compile_id, null, null);
 echo $_template->getRenderedTemplate();?><?php $_template->updateParentVariables(0);?><?php unset($_template);?></div><?php }?><?php if ($_smarty_tpl->getVariable('PageCardLgDisplay')->value!='d-none'){?><!-- Card-lg widgets --><div class="<?php echo $_smarty_tpl->getVariable('PageCardLgDisplay')->value;?>
"><?php $_template = new Smarty_Internal_Template("/custom/front/view_side_pages_card_lg.tpl", $_smarty_tpl->smarty, $_smarty_tpl, $_smarty_tpl->cache_id, $_smarty_tpl->compile_id, null, null);
 echo $_template->getRenderedTemplate();?><?php $_template->updateParentVariables(0);?><?php unset($_template);?></div><?php }?><?php if ($_smarty_tpl->getVariable('PageCarouselDisplay')->value!='d-none'){?><!-- Carousel widgets --><div class="<?php echo $_smarty_tpl->getVariable('PageCarouselDisplay')->value;?>
"><?php $_template = new Smarty_Internal_Template("/custom/front/view_side_pages_carousel.tpl", $_smarty_tpl->smarty, $_smarty_tpl, $_smarty_tpl->cache_id, $_smarty_tpl->compile_id, null, null);
 echo $_template->getRenderedTemplate();?><?php $_template->updateParentVariables(0);?><?php unset($_template);?></div><?php }?><?php if ($_smarty_tpl->getVariable('PageCardSmDisplay')->value!='d-none'){?><!-- Card-sm widgets --><div class="<?php echo $_smarty_tpl->getVariable('PageCardSmDisplay')->value;?>
"><?php $_template = new Smarty_Internal_Template("/custom/front/view_side_pages_card_sm.tpl", $_smarty_tpl->smarty, $_smarty_tpl, $_smarty_tpl->cache_id, $_smarty_tpl->compile_id, null, null);
 echo $_template->getRenderedTemplate();?><?php $_template->updateParentVariables(0);?><?php unset($_template);?></div><?php }?><?php if ($_smarty_tpl->getVariable('PageTwitterDisplay')->value!='d-none'){?><!-- Twitter feed widget --><div class="<?php echo $_smarty_tpl->getVariable('PageTwitterDisplay')->value;?>
"><?php $_template = new Smarty_Internal_Template("/custom/front/view_side_all_twitter_feed.tpl", $_smarty_tpl->smarty, $_smarty_tpl, $_smarty_tpl->cache_id, $_smarty_tpl->compile_id, null, null);
 echo $_template->getRenderedTemplate();?><?php $_template->updateParentVariables(0);?><?php unset($_template);?></div><?php }?></aside><!-- /.col-auto --></div><!-- /.row --></div><!-- /#page-content.container --></div><!-- /.container-fluid --></article><!-- /.pages -->
<?php $_template = new Smarty_Internal_Template("custom/front/footer.tpl", $_smarty_tpl->smarty, $_smarty_tpl, $_smarty_tpl->cache_id, $_smarty_tpl->compile_id, null, null);
 echo $_template->getRenderedTemplate();?><?php $_template->updateParentVariables(0);?><?php unset($_template);?>