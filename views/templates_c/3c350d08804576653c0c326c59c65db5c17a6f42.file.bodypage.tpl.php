<?php /* Smarty version Smarty3-RC3, created on 2023-10-15 09:15:05
         compiled from "/var/www/html/soulegria/views/templates/core/front/bodypage.tpl" */ ?>
<?php /*%%SmartyHeaderCode:122076894652c01f920e2b3-62146851%%*/if(!defined('SMARTY_DIR')) exit('no direct access allowed');
$_smarty_tpl->decodeProperties(array (
  'file_dependency' => 
  array (
    '3c350d08804576653c0c326c59c65db5c17a6f42' => 
    array (
      0 => '/var/www/html/soulegria/views/templates/core/front/bodypage.tpl',
      1 => 1696912471,
    ),
  ),
  'nocache_hash' => '122076894652c01f920e2b3-62146851',
  'function' => 
  array (
  ),
  'has_nocache_code' => false,
)); /*/%%SmartyHeaderCode%%*/?>
<?php if (!is_callable('smarty_modifier_truncate')) include '/var/www/html/soulegria/views/libs/plugins/modifier.truncate.php';
?><?php $_template = new Smarty_Internal_Template("custom/front/header.tpl", $_smarty_tpl->smarty, $_smarty_tpl, $_smarty_tpl->cache_id, $_smarty_tpl->compile_id, null, null);
 echo $_template->getRenderedTemplate();?><?php $_template->updateParentVariables(0);?><?php unset($_template);?>
<!--== Begin <?php echo $_smarty_tpl->getVariable('FoundationPage')->value;?>
 ==--><article class="pages"><div class="container-fluid px-0"><!-- Page header --><header class="page-header section-tall flush"><div class="container"><div class="row justify-content-center"><div class="col-12 align-self-center"><h1 class="text-center mb-10"><?php echo $_smarty_tpl->getVariable('pageTitle')->value;?>
</h1><!-- Breadcrumb --><nav aria-label="breadcrumb"><ol class="breadcrumb justify-content-center"><li class="breadcrumb-item"><a href="/"  name="home page link">Home</a></li><li class="breadcrumb-item active" aria-current="page" name="<?php echo $_smarty_tpl->getVariable('pageTitle')->value;?>
"><span class="d-sm-none"><?php echo smarty_modifier_truncate($_smarty_tpl->getVariable('pageTitle')->value,30,'..',true);?>
</span><span class="d-none d-sm-inline"><?php echo $_smarty_tpl->getVariable('pageTitle')->value;?>
</span></li></ol></nav><!-- /.breadcrumb --></div><!-- /.col --></div><!-- /.row --></div><!-- /.container --></header><!-- /.page-header --><!-- Page Content --><div id="page-content" class="container section-tall flush"><div class="row"><!-- Page content column --><section class="col"><div class="page-content"><!-- meta section --><div class="meta"><img class="img-featured lazyload" src="/img/1px.png" data-src="<?php echo $_smarty_tpl->getVariable('featuredImage')->value;?>
" alt="<?php echo $_smarty_tpl->getVariable('pageTitle')->value;?>
" /><?php if ($_smarty_tpl->getVariable('pageSubtitle')->value!=''){?><p class="mb-3 font-body--2 font-body-lg--1 text-uppercase text-muted"><?php echo $_smarty_tpl->getVariable('pageSubtitle')->value;?>
</p><?php }?><p class="h2 mt-0 title mb-25"><a class="text-dark" href="/f/<?php echo $_smarty_tpl->getVariable('domainKey')->value;?>
/"><?php echo $_smarty_tpl->getVariable('pageTitle')->value;?>
</a></p><ul class="separator-list"><li><i class="fad fa-calendar-check mr-5"></i><a class="text-muted" href="javascript:void(0)" name="publish date">Updated <span class="italic"><?php echo $_smarty_tpl->getVariable('modifiedDate')->value;?>
</span></a></li></ul></div><!-- /.meta --><div class="row"><!-- content from editor (block #1) --><?php if ($_smarty_tpl->getVariable('pageContent1')->value!=''){?><section class="col-12"><div class="block-1 clearfix"><?php echo $_smarty_tpl->getVariable('pageContent1')->value;?>
</div></section><!-- /.col --><?php }?><!-- Page call-to-action --><?php if (($_smarty_tpl->getVariable('ctaStatement')->value=='')||$_smarty_tpl->getVariable('ctaButtonText')->value==''||$_smarty_tpl->getVariable('ctaButtonURL')->value==''){?><?php }else{ ?><section class="col-12"><div class="section section-cta px-15"><div class="d-flex flex-column align-items-center flex-lg-row justify-content-lg-between"><h5 class="cta-text"><?php echo $_smarty_tpl->getVariable('ctaStatement')->value;?>
</h5><a class="btn btn-outline" href="<?php echo $_smarty_tpl->getVariable('ctaButtonURL')->value;?>
" name="call-to-action button link"><?php echo $_smarty_tpl->getVariable('ctaButtonText')->value;?>
</a></div></div><!-- /.section-cta --></section><!-- /.section-cta.col --><?php }?><!-- content from editor (block #2) --><?php if ($_smarty_tpl->getVariable('pageContent2')->value!=''){?><section class="col-12"><div class="block-2 clearfix"><?php echo $_smarty_tpl->getVariable('pageContent2')->value;?>
</div></section><!-- /.col --><?php }?></div><!-- /.row --></div><!-- /.page-content --></section><!-- /.col --><!-- Sidebar content column -->					<aside class="col-auto col-lg-w-300px<?php if ($_smarty_tpl->getVariable('sidebarRight')->value==0){?> order-lg-first<?php }?>"><?php if ($_smarty_tpl->getVariable('PageFormDisplay')->value!='d-none'){?><!-- Form widget --><div class="<?php echo $_smarty_tpl->getVariable('PageFormDisplay')->value;?>
"><?php $_template = new Smarty_Internal_Template("custom/front/aside/view_side_all_form.tpl", $_smarty_tpl->smarty, $_smarty_tpl, $_smarty_tpl->cache_id, $_smarty_tpl->compile_id, null, null);
 echo $_template->getRenderedTemplate();?><?php $_template->updateParentVariables(0);?><?php unset($_template);?></div><?php }?><?php if ($_smarty_tpl->getVariable('PageCTADisplay')->value!='d-none'){?><!-- CTA widget --><div class="<?php echo $_smarty_tpl->getVariable('PageCTADisplay')->value;?>
"><?php $_template = new Smarty_Internal_Template("custom/front/aside/view_side_all_cta_widget.tpl", $_smarty_tpl->smarty, $_smarty_tpl, $_smarty_tpl->cache_id, $_smarty_tpl->compile_id, null, null);
 echo $_template->getRenderedTemplate();?><?php $_template->updateParentVariables(0);?><?php unset($_template);?></div><?php }?><?php if ($_smarty_tpl->getVariable('PageSectionDisplay')->value!='d-none'){?><!-- Section/feed list widget --><div class="<?php echo $_smarty_tpl->getVariable('PageSectionDisplay')->value;?>
"><?php $_template = new Smarty_Internal_Template("custom/front/aside/view_side_all_section_categories.tpl", $_smarty_tpl->smarty, $_smarty_tpl, $_smarty_tpl->cache_id, $_smarty_tpl->compile_id, null, null);
 echo $_template->getRenderedTemplate();?><?php $_template->updateParentVariables(0);?><?php unset($_template);?></div><?php }?><?php if ($_smarty_tpl->getVariable('PageCardLgDisplay')->value!='d-none'){?><!-- Card-lg widgets --><div class="<?php echo $_smarty_tpl->getVariable('PageCardLgDisplay')->value;?>
"><?php $_template = new Smarty_Internal_Template("custom/front/aside/view_side_pages_card_lg.tpl", $_smarty_tpl->smarty, $_smarty_tpl, $_smarty_tpl->cache_id, $_smarty_tpl->compile_id, null, null);
 echo $_template->getRenderedTemplate();?><?php $_template->updateParentVariables(0);?><?php unset($_template);?></div><?php }?><?php if ($_smarty_tpl->getVariable('PageCarouselDisplay')->value!='d-none'){?><!-- Carousel widgets --><div class="<?php echo $_smarty_tpl->getVariable('PageCarouselDisplay')->value;?>
"><?php $_template = new Smarty_Internal_Template("custom/front/aside/view_side_pages_carousel.tpl", $_smarty_tpl->smarty, $_smarty_tpl, $_smarty_tpl->cache_id, $_smarty_tpl->compile_id, null, null);
 echo $_template->getRenderedTemplate();?><?php $_template->updateParentVariables(0);?><?php unset($_template);?></div><?php }?><?php if ($_smarty_tpl->getVariable('PageCardSmDisplay')->value!='d-none'){?><!-- Card-sm widgets --><div class="<?php echo $_smarty_tpl->getVariable('PageCardSmDisplay')->value;?>
"><?php $_template = new Smarty_Internal_Template("custom/front/aside/view_side_pages_card_sm.tpl", $_smarty_tpl->smarty, $_smarty_tpl, $_smarty_tpl->cache_id, $_smarty_tpl->compile_id, null, null);
 echo $_template->getRenderedTemplate();?><?php $_template->updateParentVariables(0);?><?php unset($_template);?></div><?php }?><?php if ($_smarty_tpl->getVariable('PageTwitterDisplay')->value!='d-none'){?><!-- Twitter feed widget --><div class="<?php echo $_smarty_tpl->getVariable('PageTwitterDisplay')->value;?>
"><?php $_template = new Smarty_Internal_Template("custom/front/aside/view_side_all_twitter_feed.tpl", $_smarty_tpl->smarty, $_smarty_tpl, $_smarty_tpl->cache_id, $_smarty_tpl->compile_id, null, null);
 echo $_template->getRenderedTemplate();?><?php $_template->updateParentVariables(0);?><?php unset($_template);?></div><?php }?></aside><!-- /.col-auto --></div><!-- /.row --></div><!-- /#page-content.container --></div><!-- /.container-fluid --></article><!-- /.pages -->
<?php $_template = new Smarty_Internal_Template("custom/front/footer.tpl", $_smarty_tpl->smarty, $_smarty_tpl, $_smarty_tpl->cache_id, $_smarty_tpl->compile_id, null, null);
 echo $_template->getRenderedTemplate();?><?php $_template->updateParentVariables(0);?><?php unset($_template);?>