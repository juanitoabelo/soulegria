<?php /* Smarty version Smarty3-RC3, created on 2019-12-12 11:32:54
         compiled from "/var/www/html/canopy/views/templates//core/front/bodypagefullwidth.tpl" */ ?>
<?php /*%%SmartyHeaderCode:6112426715df287d6ecf294-76596911%%*/if(!defined('SMARTY_DIR')) exit('no direct access allowed');
$_smarty_tpl->decodeProperties(array (
  'file_dependency' => 
  array (
    '98416b12ff61acc4035b1cb3c3a6960acc1df4b3' => 
    array (
      0 => '/var/www/html/canopy/views/templates//core/front/bodypagefullwidth.tpl',
      1 => 1576175572,
    ),
  ),
  'nocache_hash' => '6112426715df287d6ecf294-76596911',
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
<?php $_smarty_tpl->tpl_vars["pageID"] = new Smarty_variable($_smarty_tpl->getVariable('pageDetails')->value['PageID'], null, null);?>
<?php $_smarty_tpl->tpl_vars["pageTitle"] = new Smarty_variable($_smarty_tpl->getVariable('pageDetails')->value['PageTitle'], null, null);?>
<?php $_smarty_tpl->tpl_vars["pageSubtitle"] = new Smarty_variable(smarty_modifier_truncate(smarty_modifier_strip($_smarty_tpl->getVariable('pageDetails')->value['HeadText1']),38), null, null);?>
<?php $_smarty_tpl->tpl_vars["domainKey"] = new Smarty_variable($_smarty_tpl->getVariable('pageDetails')->value['DomainKey'], null, null);?>
<?php $_smarty_tpl->tpl_vars["modifiedDate"] = new Smarty_variable(smarty_modifier_relative_date($_smarty_tpl->getVariable('pageDetails')->value['ModifiedDate']), null, null);?>
<?php ob_start();?><?php echo $_smarty_tpl->getVariable('ImgPlaceholder')->value;?>
<?php $_tmp1=ob_get_clean();?><?php $_smarty_tpl->tpl_vars["featuredImage"] = new Smarty_variable(smarty_modifier_default($_smarty_tpl->getVariable('pageDetails')->value['HeadImage'],$_tmp1), null, null);?>
<?php ob_start();?><?php echo $_smarty_tpl->getVariable('ImgPlaceholderThumb')->value;?>
<?php $_tmp2=ob_get_clean();?><?php $_smarty_tpl->tpl_vars["featuredThumb"] = new Smarty_variable(smarty_modifier_default($_smarty_tpl->getVariable('pageDetails')->value['FeedThumb'],$_tmp2), null, null);?>
<?php ob_start();?><?php echo smarty_modifier_truncate(smarty_modifier_strip_tags(smarty_modifier_strip($_smarty_tpl->getVariable('pageDetails')->value['PageHTML']),false),160);?>
<?php $_tmp3=ob_get_clean();?><?php $_smarty_tpl->tpl_vars["pageDescription"] = new Smarty_variable(smarty_modifier_default($_smarty_tpl->getVariable('pageDetails')->value['MetaDesc'],$_tmp3), null, null);?>
<?php $_smarty_tpl->tpl_vars["pageContent1"] = new Smarty_variable($_smarty_tpl->getVariable('pageDetails')->value['PageHTML'], null, null);?>
<?php $_smarty_tpl->tpl_vars["pageContent2"] = new Smarty_variable($_smarty_tpl->getVariable('pageDetails')->value['Block2'], null, null);?>
<?php $_smarty_tpl->tpl_vars["ctaStatement"] = new Smarty_variable(smarty_modifier_truncate(smarty_modifier_strip($_smarty_tpl->getVariable('pageDetails')->value['HeadText2']),76), null, null);?>
<?php $_smarty_tpl->tpl_vars["ctaButtonText"] = new Smarty_variable(smarty_modifier_truncate(smarty_modifier_strip($_smarty_tpl->getVariable('pageDetails')->value['Block3']),22,''), null, null);?>
<?php $_smarty_tpl->tpl_vars["ctaButtonURL"] = new Smarty_variable($_smarty_tpl->getVariable('pageDetails')->value['Block4'], null, null);?>
<?php $_smarty_tpl->tpl_vars["sidebarRight"] = new Smarty_variable($_smarty_tpl->getVariable('pageDetails')->value['RightContent'], null, null);?>
<?php $_template = new Smarty_Internal_Template("/custom/front/header.tpl", $_smarty_tpl->smarty, $_smarty_tpl, $_smarty_tpl->cache_id, $_smarty_tpl->compile_id, null, null);
 echo $_template->getRenderedTemplate();?><?php $_template->updateParentVariables(0);?><?php unset($_template);?>
<!--== Begin <?php echo $_smarty_tpl->getVariable('FoundationPage')->value;?>
 full-width ==--><article class="pages pages-full"><div class="container-fluid px-0"><!-- Page header --><header class="page-header section-tall flush"><div class="container"><div class="row justify-content-center"><div class="col-12 align-self-center"><h1 class="text-center mb-10"><?php echo $_smarty_tpl->getVariable('pageTitle')->value;?>
</h1><!-- Breadcrumb --><nav aria-label="breadcrumb"><ol class="breadcrumb justify-content-center"><li class="breadcrumb-item"><a href="/"  name="home page link">Home</a></li><li class="breadcrumb-item active" aria-current="page" name="<?php echo $_smarty_tpl->getVariable('pageTitle')->value;?>
"><span class="d-sm-none"><?php echo smarty_modifier_truncate($_smarty_tpl->getVariable('pageTitle')->value,30,'..',true);?>
</span><span class="d-none d-sm-inline"><?php echo $_smarty_tpl->getVariable('pageTitle')->value;?>
</span></li></ol></nav><!-- /.breadcrumb --></div><!-- /.col --></div><!-- /.row --></div><!-- /.container --></header><!-- /.page-header --><!-- Page Content --><div id="page-content" class="page-content section-tall flush"><section class="container"><div class="row"><div class="col-12 offset-xl-1 col-xl-10"><!-- meta section --><div class="meta"><img class="img-featured lazyload h-lg-525px" src="<?php echo $_smarty_tpl->getVariable('featuredThumb')->value;?>
" data-src="<?php echo $_smarty_tpl->getVariable('featuredImage')->value;?>
" alt="<?php echo $_smarty_tpl->getVariable('pageTitle')->value;?>
" /><?php if ($_smarty_tpl->getVariable('pageSubtitle')->value!=''){?><p class="mb-3 font-14 font-lg-15 text-uppercase text-muted"><?php echo $_smarty_tpl->getVariable('pageSubtitle')->value;?>
</p><?php }?><p class="h2 mt-0 title mb-25 mb-lg-35"><a class="text-dark" href="/f/<?php echo $_smarty_tpl->getVariable('domainKey')->value;?>
/"><?php echo $_smarty_tpl->getVariable('pageTitle')->value;?>
</a></p><ul class="separator-list"><li><i class="fad fa-calendar-alt mr-5"></i><a class="text-muted" href="javascript:void(0)" name="publish date">Updated <?php echo $_smarty_tpl->getVariable('modifiedDate')->value;?>
</a></li></ul></div><!-- /.meta --><!-- content from editor (block #1) --><?php if ($_smarty_tpl->getVariable('pageContent1')->value!=''){?><div class="block-1 clearfix"><?php echo $_smarty_tpl->getVariable('pageContent1')->value;?>
</div><?php }?></div><!-- /.col --></div><!-- /.row --></section><!-- /.container --><!-- Page call-to-action --><?php if (($_smarty_tpl->getVariable('ctaStatement')->value=='')||$_smarty_tpl->getVariable('ctaButtonText')->value==''||$_smarty_tpl->getVariable('ctaButtonURL')->value==''){?><?php }else{ ?><section class="container-fluid section section-cta section-lg-tall px-0"><div class="container"><div class="row"><div class="col-12 offset-xl-1 col-xl-10"><div class="d-flex flex-column align-items-center flex-lg-row justify-content-lg-between"><h5 class="cta-text"><?php echo $_smarty_tpl->getVariable('ctaStatement')->value;?>
</h5><a class="btn btn-outline" href="<?php echo $_smarty_tpl->getVariable('ctaButtonURL')->value;?>
" name="call-to-action button link"><?php echo $_smarty_tpl->getVariable('ctaButtonText')->value;?>
</a></div></div><!-- /.col --></div><!-- /.row --></div><!-- /.container --></section><!-- /.section-cta --><?php }?><!-- content from editor (block #2) --><?php if ($_smarty_tpl->getVariable('pageContent2')->value!=''){?><section class="container"><div class="row"><div class="col-12 offset-xl-1 col-xl-10"><div class="block-2 clearfix"><?php echo $_smarty_tpl->getVariable('pageContent2')->value;?>
</div></div><!-- /.col --></div><!-- /.row --></section><!-- /.container --><?php }?></div><!-- /#page-content --></div><!-- /.container-fluid --></article><!-- /.pages -->
<?php $_template = new Smarty_Internal_Template("/custom/front/footer.tpl", $_smarty_tpl->smarty, $_smarty_tpl, $_smarty_tpl->cache_id, $_smarty_tpl->compile_id, null, null);
 echo $_template->getRenderedTemplate();?><?php $_template->updateParentVariables(0);?><?php unset($_template);?>