<?php /* Smarty version Smarty3-RC3, created on 2019-04-15 14:53:54
         compiled from "/var/www/html/cdp/views/templates//core/front/bodyauthor.tpl" */ ?>
<?php /*%%SmartyHeaderCode:20001275415cb4ef62d51e26-35721904%%*/if(!defined('SMARTY_DIR')) exit('no direct access allowed');
$_smarty_tpl->decodeProperties(array (
  'file_dependency' => 
  array (
    '105fb855956d07f5d5a368d13971a0e6fb9c56c1' => 
    array (
      0 => '/var/www/html/cdp/views/templates//core/front/bodyauthor.tpl',
      1 => 1554925899,
    ),
  ),
  'nocache_hash' => '20001275415cb4ef62d51e26-35721904',
  'function' => 
  array (
  ),
  'has_nocache_code' => false,
)); /*/%%SmartyHeaderCode%%*/?>
<?php if (!is_callable('smarty_modifier_default')) include '/var/www/html/cdp/views/libs/plugins/modifier.default.php';
if (!is_callable('smarty_modifier_replace')) include '/var/www/html/cdp/views/libs/plugins/modifier.replace.php';
?><?php $_template = new Smarty_Internal_Template("/custom/front/header.tpl", $_smarty_tpl->smarty, $_smarty_tpl, $_smarty_tpl->cache_id, $_smarty_tpl->compile_id, null, null);
 echo $_template->getRenderedTemplate();?><?php $_template->updateParentVariables(0);?><?php unset($_template);?>
<?php echo $_smarty_tpl->getVariable('AuthorPage')->value;?>
<main id="page-content" class="author"><!-- Page Header --><div id="page-header" class="author parallax lazyBack" style="background-image:url(<?php if ($_smarty_tpl->getVariable('HeaderImgPages')->value!=''){?><?php echo $_smarty_tpl->getVariable('HeaderImgPages')->value;?>
<?php }else{ ?><?php echo $_smarty_tpl->getVariable('HeaderImgAll')->value;?>
<?php }?>)"><div class="full-section-overlay-color animated fadeInOpaque5 duration_1_5"></div><div class="container"><div class="row"><div class="col-12 animated fadeInUp delay_5ms duration_1_5"><h1><a href="<?php echo $_smarty_tpl->getVariable('authorDetails')->value['AuthorURL'];?>
" title="<?php echo $_smarty_tpl->getVariable('authorDetails')->value['FirstName'];?>
 <?php echo $_smarty_tpl->getVariable('authorDetails')->value['LastName'];?>
"><?php if (count($_smarty_tpl->getVariable('authorList')->value)==0){?>User<?php }else{ ?>Author<?php }?> Profile for <?php echo $_smarty_tpl->getVariable('authorDetails')->value['FirstName'];?>
 <?php echo $_smarty_tpl->getVariable('authorDetails')->value['LastName'];?>
</a></h1></div><!-- /.col --></div><!-- /.row --></div><!-- /.container --><a class="go-to-section" href="javascript:void(0)"><i class="fal fa-angle-down"></i></a></div><!-- /#page-header --><!--== Author Page Container ==--><div class="container"><div class="row"><div class="col-12 col-lg-9"><!-- begin page --><article class="blog-article animated fadeInUp delay_1 duration_1_4"><!-- page details --><div class="blog-article-details"><div class="row"><div class="col-12 col-md-6 left"><!-- author image --><div class="blog-article-thumbnail"><img class="img_object_fit_author_page_img" src="<?php echo smarty_modifier_default($_smarty_tpl->getVariable('authorDetails')->value['ImageURL'],'/rfimg/profile-avatar.png');?>
" alt="<?php echo $_smarty_tpl->getVariable('authorDetails')->value['FirstName'];?>
 <?php echo $_smarty_tpl->getVariable('authorDetails')->value['LastName'];?>
 profile image" /></div><!-- /.blog-article-thumbnail --></div><!-- /.col --><div class="col-12 col-md-6 right"><div class="author_details"><!-- author title --><h2 class="post-title"><?php if (count($_smarty_tpl->getVariable('authorList')->value)==0){?>User<?php }else{ ?>Author<?php }?> Profile for <br class="hide_480 hide_576" /><?php echo $_smarty_tpl->getVariable('authorDetails')->value['FirstName'];?>
 <?php echo $_smarty_tpl->getVariable('authorDetails')->value['LastName'];?>
</h2><!-- author social --><div class="row"><!-- social_wrap twitter --><?php if ($_smarty_tpl->getVariable('authorDetails')->value['TwitterURL']!=''){?><div class="social_wrap col-12 col-md-6"><a class="twitter" href="<?php echo $_smarty_tpl->getVariable('authorDetails')->value['TwitterURL'];?>
" target="_blank" rel="nofollow" title="Follow <?php echo $_smarty_tpl->getVariable('authorDetails')->value['FirstName'];?>
 <?php echo $_smarty_tpl->getVariable('authorDetails')->value['LastName'];?>
 on Twitter"><i class="fab fa-twitter hides_768"></i><i class="fab fa-twitter-square shows_768"></i><span class="clr-primary">@<?php echo smarty_modifier_replace($_smarty_tpl->getVariable('authorDetails')->value['TwitterURL'],'https://twitter.com/','');?>
</span></a></div><?php }?><!-- social_wrap instagram --><?php if ($_smarty_tpl->getVariable('authorDetails')->value['InstaURL']!=''){?><div class="social_wrap col-12 col-md-6"><a class="instagram" href="<?php echo $_smarty_tpl->getVariable('authorDetails')->value['InstaURL'];?>
" target="_blank" rel="nofollow" title="Follow <?php echo $_smarty_tpl->getVariable('authorDetails')->value['FirstName'];?>
 <?php echo $_smarty_tpl->getVariable('authorDetails')->value['LastName'];?>
 on Instagram"><i class="fab fa-instagram"></i><span class="clr-primary">View my Instagram</span></a></div><?php }?><!-- social_wrap facebook --><?php if ($_smarty_tpl->getVariable('authorDetails')->value['FacebookURL']!=''){?><div class="social_wrap col-12 col-md-6"><a class="facebook" href="<?php echo $_smarty_tpl->getVariable('authorDetails')->value['FacebookURL'];?>
" target="_blank" rel="nofollow" title="Follow <?php echo $_smarty_tpl->getVariable('authorDetails')->value['FirstName'];?>
 <?php echo $_smarty_tpl->getVariable('authorDetails')->value['LastName'];?>
 on Facebook"><i class="fab fa-facebook-f hides_768"></i><i class="fab fa-facebook-square shows_768"></i><span class="clr-primary">View my Facebook</span></a></div><?php }?><!-- social_wrap linkedin --><?php if ($_smarty_tpl->getVariable('authorDetails')->value['LinkedURL']!=''){?><div class="social_wrap col-12 col-md-6"><a class="linkedin" href="<?php echo $_smarty_tpl->getVariable('authorDetails')->value['LinkedURL'];?>
" target="_blank" rel="nofollow" title="Follow <?php echo $_smarty_tpl->getVariable('authorDetails')->value['FirstName'];?>
 <?php echo $_smarty_tpl->getVariable('authorDetails')->value['LastName'];?>
 on Linkedin"><i class="fab fa-linkedin-in hides_768"></i><i class="fab fa-linkedin shows_768"></i><span class="clr-primary">View my Linkedin</span></a></div><?php }?><!-- author blog button --><?php if (count($_smarty_tpl->getVariable('authorList')->value)==0){?><?php }else{ ?><a class="btn-primary" href="<?php echo $_smarty_tpl->getVariable('authorDetails')->value['AuthorURL'];?>
Articles/" title="<?php echo $_smarty_tpl->getVariable('authorDetails')->value['FirstName'];?>
 <?php echo $_smarty_tpl->getVariable('authorDetails')->value['LastName'];?>
's Blog">View <?php echo $_smarty_tpl->getVariable('authorDetails')->value['FirstName'];?>
 <?php echo $_smarty_tpl->getVariable('authorDetails')->value['LastName'];?>
's Blog <i class="fal fa-chevron-right"></i></a><?php }?></div><!-- /.row --></div><!-- /.author_details --></div><!-- /.col --><!-- author bio section --><?php if ($_smarty_tpl->getVariable('authorDetails')->value['AuthorBio']!=''){?><div class="section_short col-12 bottom"><div class="author_bio"><p><?php echo $_smarty_tpl->getVariable('authorDetails')->value['AuthorBio'];?>
</p></div><!-- /.author_bio --></div><!-- /.col --><?php }?></div><!-- /.row --></div><!-- /.blog-article-details --></article><!-- /.blog-article --></div><!-- /.col --><!--== Sidebar Widget ==--><aside class="col-12 col-lg-3" itemscope="" itemtype="https://schema.org/WPSideBar"><?php if (count($_smarty_tpl->getVariable('authorList')->value)==0){?><div><?php $_template = new Smarty_Internal_Template("/custom/front/viewsidebardisplaywidget_author.tpl", $_smarty_tpl->smarty, $_smarty_tpl, $_smarty_tpl->cache_id, $_smarty_tpl->compile_id, null, null);
 echo $_template->getRenderedTemplate();?><?php $_template->updateParentVariables(0);?><?php unset($_template);?></div><?php }else{ ?><div><?php $_template = new Smarty_Internal_Template("/custom/front/viewsidebardisplaywidget_latestbyauthor.tpl", $_smarty_tpl->smarty, $_smarty_tpl, $_smarty_tpl->cache_id, $_smarty_tpl->compile_id, null, null);
 echo $_template->getRenderedTemplate();?><?php $_template->updateParentVariables(0);?><?php unset($_template);?></div><?php }?></aside></div><!-- /.row --></div><!-- /.container --></main><!-- /#page-content -->
<?php $_template = new Smarty_Internal_Template("/custom/front/footer.tpl", $_smarty_tpl->smarty, $_smarty_tpl, $_smarty_tpl->cache_id, $_smarty_tpl->compile_id, null, null);
 echo $_template->getRenderedTemplate();?><?php $_template->updateParentVariables(0);?><?php unset($_template);?>