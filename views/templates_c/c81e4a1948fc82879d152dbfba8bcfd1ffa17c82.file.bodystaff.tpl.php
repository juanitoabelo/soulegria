<?php /* Smarty version Smarty3-RC3, created on 2020-09-28 04:25:41
         compiled from "/var/www/html/canopy/views/templates/custom/front/bodystaff.tpl" */ ?>
<?php /*%%SmartyHeaderCode:15090256675f71ba2584cfd4-12763781%%*/if(!defined('SMARTY_DIR')) exit('no direct access allowed');
$_smarty_tpl->decodeProperties(array (
  'file_dependency' => 
  array (
    'c81e4a1948fc82879d152dbfba8bcfd1ffa17c82' => 
    array (
      0 => '/var/www/html/canopy/views/templates/custom/front/bodystaff.tpl',
      1 => 1600970663,
    ),
  ),
  'nocache_hash' => '15090256675f71ba2584cfd4-12763781',
  'function' => 
  array (
  ),
  'has_nocache_code' => false,
)); /*/%%SmartyHeaderCode%%*/?>
<?php if (!is_callable('smarty_modifier_sortby')) include '/var/www/html/canopy/views/libs/plugins/modifier.sortby.php';
?><?php $_template = new Smarty_Internal_Template("custom/front/header.tpl", $_smarty_tpl->smarty, $_smarty_tpl, $_smarty_tpl->cache_id, $_smarty_tpl->compile_id, null, null);
 echo $_template->getRenderedTemplate();?><?php $_template->updateParentVariables(0);?><?php unset($_template);?>
<!--== Begin <?php echo $_smarty_tpl->getVariable('StaffPage')->value;?>
 ==--><article class="staff"><div class="container-fluid px-0"><!-- Page header --><header class="page-header section section-md-tall flush"><div class="container"><div class="row justify-content-center"><div class="col-12 align-self-center"><h1 class="text-center mb-10"><a class="text-dark-hover" href="/staff/"  title="staff page link"><?php echo $_smarty_tpl->getVariable('CompanyName')->value;?>
 Staff</a></h1><!-- Breadcrumb --><nav aria-label="breadcrumb"><ol class="breadcrumb justify-content-center"><li class="breadcrumb-item"><a href="/"  title="home page link">Home</a></li><li class="breadcrumb-item active" aria-current="page" title="staff page">Staff</li></ol></nav><!-- /.breadcrumb --></div><!-- /.col --></div><!-- /.row --></div><!-- /.container --></header><!-- /.page-header --><!-- Page Content --><div id="page-content" class="container section-tall flush"><div class="row"><!-- Page staff column --><section class="col-12"><div class="page-content"><!-- Begin feed widgets --><div class="card-deck widget-1 flex-column flex-md-row"><?php  $_smarty_tpl->tpl_vars['staffMember'] = new Smarty_Variable;
 $_from = smarty_modifier_sortby($_smarty_tpl->getVariable('staffList')->value,'#UserID'); if (!is_array($_from) && !is_object($_from)) { settype($_from, 'array');}
if (count($_from) > 0){
    foreach ($_from as $_smarty_tpl->tpl_vars['staffMember']->key => $_smarty_tpl->tpl_vars['staffMember']->value){
?><?php $_template = new Smarty_Internal_Template("custom/front/view_foreach_staff_assigned_variables.tpl", $_smarty_tpl->smarty, $_smarty_tpl, $_smarty_tpl->cache_id, $_smarty_tpl->compile_id, null, null);
 echo $_template->getRenderedTemplate();?><?php $_template->updateParentVariables(0);?><?php unset($_template);?><div class="card mb-30 bg-light"><div class="position-relative<?php if ($_smarty_tpl->getVariable('hasSocial')->value){?> mb-30<?php }else{ ?> mb-20<?php }?>"><!-- image --><a class="d-block" href="<?php echo $_smarty_tpl->getVariable('userURL')->value;?>
" title="<?php echo $_smarty_tpl->getVariable('userFullName')->value;?>
"><img class="lazyload cover card-img-top h-325px h-lg-425px h-xl-350px" src="/img/1px.png" data-src="<?php echo $_smarty_tpl->getVariable('userImage')->value;?>
" alt="<?php echo $_smarty_tpl->getVariable('userFullName')->value;?>
" /></a><!-- social icons --><?php if ($_smarty_tpl->getVariable('hasSocial')->value){?><div class="social-icons absolute-center zindex-1" aria-label="social media icons"><?php if ($_smarty_tpl->getVariable('userTwitter')->value!=''){?><a class="social-icon bg-primary bg-twitter-hover shadow-sm" href="<?php echo $_smarty_tpl->getVariable('userTwitter')->value;?>
" title="twitter link" target="_blank" rel="noopener noreferrer"><i class="fab fa-twitter align-middle"></i></a><?php }?><?php if ($_smarty_tpl->getVariable('userInstagram')->value!=''){?><a class="social-icon bg-primary bg-instagram-gradient-hover shadow-sm" href="<?php echo $_smarty_tpl->getVariable('userInstagram')->value;?>
" title="instagram link" target="_blank" rel="noopener noreferrer"><i class="fab fa-instagram align-middle"></i></a><?php }?><?php if ($_smarty_tpl->getVariable('userFacebook')->value!=''){?><a class="social-icon bg-primary bg-facebook-hover shadow-sm" href="<?php echo $_smarty_tpl->getVariable('userFacebook')->value;?>
" title="facebook link" target="_blank" rel="noopener noreferrer"><i class="fab fa-facebook-f align-middle"></i></a><?php }?><?php if ($_smarty_tpl->getVariable('userLinkedIn')->value!=''){?><a class="social-icon bg-primary bg-linkedin-hover shadow-sm" href="<?php echo $_smarty_tpl->getVariable('userLinkedIn')->value;?>
" title="linkedin link" target="_blank" rel="noopener noreferrer"><i class="fab fa-linkedin-in align-middle"></i></a><?php }?></div><!-- /.btn-group.social --><?php }?><!-- /$hasSocial neq '' --></div><!-- /.position-relative --><!-- card body --><div class="card-body pt-10"><!-- staff member name --><h6 class="card-title mb-5"><a class="d-block tap-target-12" href="<?php echo $_smarty_tpl->getVariable('userURL')->value;?>
" title="staff member profile link"><?php echo $_smarty_tpl->getVariable('userFullName')->value;?>
</a></h6><!-- job title --><p class="card-text font-600 italic text-muted"><?php echo $_smarty_tpl->getVariable('userJobTitle')->value;?>
</p><!-- bio/description --><p class="card-text"><?php echo $_smarty_tpl->getVariable('userBio')->value;?>
</p></div><!-- /.card-body --><!-- card footer --><div class="card-footer section-dark bg-gray-t1 border-top-0"><ul class="d-flex list-inline align-items-center justify-content-around mb-0"><!-- phone --><li class="card-text"><a class="tap-target-12 text-white-hover" href="tel:<?php if ($_smarty_tpl->getVariable('userPhone')->value!=''){?>+1-<?php echo $_smarty_tpl->getVariable('userPhone')->value;?>
<?php }else{ ?><?php echo $_smarty_tpl->getVariable('CompanyPhoneLink')->value;?>
<?php }?>"><i class="fas fa-phone top-n2"></i> Call</a></li><!-- email --><li class="card-text"><a class="tap-target-12 text-white-hover" href="mailto:<?php echo $_smarty_tpl->getVariable('userEmail')->value;?>
?subject=Hello <?php echo $_smarty_tpl->getVariable('userFirstName')->value;?>
.. An email from your website's staff page." target="_blank"><i class="fas fa-paper-plane top-n2"></i> Email</a></li><?php if ($_smarty_tpl->getVariable('hasArticles')->value){?><!-- author feed/articles --><li class="card-text"><a class="tap-target-12 text-white-hover" href="<?php echo $_smarty_tpl->getVariable('userURL')->value;?>
Articles/"><i class="fas fa-user-edit top-n1"></i> Articles</a></li><?php }?></ul><!-- profile page link --><p class="card-text profile-link mb-0 text-center"><a class="d-block btn-link hover-arrow-center tap-target-15 font-body--1 text-white text-white-hover" href="<?php echo $_smarty_tpl->getVariable('userURL')->value;?>
" title="staff member profile link">View <?php echo $_smarty_tpl->getVariable('userFirstName')->value;?>
's profile page</a></p></div><!-- /.card-footer --></div><!-- /.card --><?php }} ?></div><!-- /.card-deck --></div><!-- /.page-content --></section><!-- /.col-12 --></div><!-- /.row --></div><!-- /#page-content.container --></div><!-- /.container-fluid --></article><!-- /.staff -->
<?php $_template = new Smarty_Internal_Template("custom/front/footer.tpl", $_smarty_tpl->smarty, $_smarty_tpl, $_smarty_tpl->cache_id, $_smarty_tpl->compile_id, null, null);
 echo $_template->getRenderedTemplate();?><?php $_template->updateParentVariables(0);?><?php unset($_template);?>