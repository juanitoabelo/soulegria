<?php /* Smarty version Smarty3-RC3, created on 2025-03-04 13:08:57
         compiled from "/var/www/html/soulegria/views/templates/custom/front/bodycontact.tpl" */ ?>
<?php /*%%SmartyHeaderCode:180637274767c75dd90cab72-62569101%%*/if(!defined('SMARTY_DIR')) exit('no direct access allowed');
$_smarty_tpl->decodeProperties(array (
  'file_dependency' => 
  array (
    '48b7a5083402d6515ebde8e4564e97cb7937cb8c' => 
    array (
      0 => '/var/www/html/soulegria/views/templates/custom/front/bodycontact.tpl',
      1 => 1741118918,
    ),
  ),
  'nocache_hash' => '180637274767c75dd90cab72-62569101',
  'function' => 
  array (
  ),
  'has_nocache_code' => false,
)); /*/%%SmartyHeaderCode%%*/?>
<?php $_template = new Smarty_Internal_Template("custom/front/header.tpl", $_smarty_tpl->smarty, $_smarty_tpl, $_smarty_tpl->cache_id, $_smarty_tpl->compile_id, null, null);
 echo $_template->getRenderedTemplate();?><?php $_template->updateParentVariables(0);?><?php unset($_template);?>
<!--== Begin <?php echo $_smarty_tpl->getVariable('ContactPage')->value;?>
 ==--><article class="contact"><div class="container-fluid px-0"><!-- Page header --><header class="page-header section-tall flush"><div class="container"><div class="row justify-content-center h-xl-125px"><div class="col-12 align-self-center"><h1 class="text-center mb-10"><a class="text-dark-hover" href="/contact/" title="contact page link">Contact Us</a></h1><!-- Breadcrumb --><nav aria-label="breadcrumb"><ol class="breadcrumb justify-content-center"><li class="breadcrumb-item"><a href="/" title="home page link">Home</a></li><li class="breadcrumb-item active" aria-current="page" title="contact page">Contact</li></ol></nav><!-- /.breadcrumb --></div><!-- /.col --></div><!-- /.row --></div><!-- /.container --></header><!-- /.page-header --><!-- Page Content --><div id="page-content" class="container section-tall flush"><div class="row"><!-- Page content column --><section class="col"><div class="page-content mb-0"><div class="border shadow-sm py-30 px-20"><iframe src="https://link.godappr.io/widget/form/Wsy59kt7q4ZGIIMKrNng" style="width:100%;height:100%;border:none;border-radius:4px" id="inline-Wsy59kt7q4ZGIIMKrNng" data-trigger-type="alwaysShow" data-trigger-value="" data-activation-type="alwaysActivated" data-activation-value="" data-deactivation-type="neverDeactivate" data-deactivation-value="" data-form-name="Contact Us Form - Soulegria" data-height="692" data-layout-iframe-id="inline-Wsy59kt7q4ZGIIMKrNng" data-form-id="Wsy59kt7q4ZGIIMKrNng" title="Contact Us Form - Soulegria"> </iframe><!-- Begin form --></div><!-- /.border --></div><!-- /.page-content --></section><!-- /.col --><!-- Sidebar content column --><aside class="col-auto w-100 col-lg-w-300px"><div class="d-none d-lg-block"><h5 class="title"><a href="javascript:void(0)" title="Get in touch">Get in touch</a></h5><ul class="nav icon-list flex-column mb-10 mb-lg-0"><li class="nav-item phone">Phone<a class="nav-link" href="tel:<?php echo $_smarty_tpl->getVariable('CompanyPhoneLink')->value;?>
" title="phone link"><?php echo $_smarty_tpl->getVariable('CompanyPhone')->value;?>
</a></li><li class="nav-item address">Address<a class="nav-link" href="<?php echo $_smarty_tpl->getVariable('CompanyMapLink')->value;?>
" title="location map link" target="_blank"><?php echo $_smarty_tpl->getVariable('CompanyStreet')->value;?>
 <br class="" /><?php echo $_smarty_tpl->getVariable('CompanyCity')->value;?>
, <?php echo $_smarty_tpl->getVariable('CompanyState')->value;?>
 <?php echo $_smarty_tpl->getVariable('CompanyZip')->value;?>
</a></li></ul><!-- /.nav --><!-- social icons --><div class="btn-group social mt-30" aria-label="social media icons" role="group"><?php if ($_smarty_tpl->getVariable('FacebookURL')->value!=''){?><a class="btn text-white-hover bg-facebook-hover" href="<?php echo $_smarty_tpl->getVariable('FacebookURL')->value;?>
" title="facebook link" type="button"target="_blank" rel="noopener noreferrer"><i class="fab fa-facebook"></i></a><?php }?><?php if ($_smarty_tpl->getVariable('TwitterURL')->value!=''){?><a class="btn text-white-hover bg-twitter-hover" href="<?php echo $_smarty_tpl->getVariable('TwitterURL')->value;?>
" title="twitter link" type="button"target="_blank" rel="noopener noreferrer"><i class="fab fa-twitter"></i></a><?php }?><?php if ($_smarty_tpl->getVariable('InstagramURL')->value!=''){?><a class="btn text-white-hover bg-instagram-gradient-hover" href="<?php echo $_smarty_tpl->getVariable('InstagramURL')->value;?>
" title="instagram link" type="button"target="_blank" rel="noopener noreferrer"><i class="fab fa-instagram"></i></a><?php }?><?php if ($_smarty_tpl->getVariable('YouTubeURL')->value!=''){?><a class="btn text-white-hover bg-youtube-hover" href="<?php echo $_smarty_tpl->getVariable('YouTubeURL')->value;?>
" title="youtube link" type="button"target="_blank" rel="noopener noreferrer"><i class="fab fa-youtube"></i></a><?php }?><?php if ($_smarty_tpl->getVariable('PinterestURL')->value!=''){?><a class="btn text-white-hover bg-pinterest-hover" href="<?php echo $_smarty_tpl->getVariable('PinterestURL')->value;?>
" title="pinterest link" type="button"target="_blank" rel="noopener noreferrer"><i class="fab fa-pinterest"></i></a><?php }?><?php if ($_smarty_tpl->getVariable('LinkedinURL')->value!=''){?><a class="btn text-white-hover bg-linkedin-hover" href="<?php echo $_smarty_tpl->getVariable('LinkedinURL')->value;?>
" title="linkedin link" type="button"target="_blank" rel="noopener noreferrer"><i class="fab fa-linkedin-in"></i></a><?php }?></div><!-- /.btn-group.social --></div><!-- /.sidebar-content --></aside><!-- /.col-auto --></div><!-- /.row --></div><!-- /#page-content.container --><!-- Page map --><div class="bg-gray-s6"><!-- map widget --><div class="sidebar-map h-400px h-xl-500px"><iframe class="lazyload d-block w-100 h-100" data-src="<?php echo $_smarty_tpl->getVariable('CompanyMap')->value;?>
" title="<?php echo $_smarty_tpl->getVariable('CompanyName')->value;?>
 Google Map" frameborder="0" webkitallowfullscreen allowfullscreen></iframe></div></div><!-- /.sidebar-content --></div><!-- /.container-fluid --></article><!-- /.contact -->
<?php $_template = new Smarty_Internal_Template("custom/front/footer.tpl", $_smarty_tpl->smarty, $_smarty_tpl, $_smarty_tpl->cache_id, $_smarty_tpl->compile_id, null, null);
 echo $_template->getRenderedTemplate();?><?php $_template->updateParentVariables(0);?><?php unset($_template);?>