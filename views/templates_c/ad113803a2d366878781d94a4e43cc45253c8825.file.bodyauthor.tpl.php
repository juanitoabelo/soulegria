<?php /* Smarty version Smarty3-RC3, created on 2019-12-13 18:09:17
         compiled from "/var/www/html/canopy/views/templates//core/front/bodyauthor.tpl" */ ?>
<?php /*%%SmartyHeaderCode:14870874075df4363d764338-17681394%%*/if(!defined('SMARTY_DIR')) exit('no direct access allowed');
$_smarty_tpl->decodeProperties(array (
  'file_dependency' => 
  array (
    'ad113803a2d366878781d94a4e43cc45253c8825' => 
    array (
      0 => '/var/www/html/canopy/views/templates//core/front/bodyauthor.tpl',
      1 => 1576285746,
    ),
  ),
  'nocache_hash' => '14870874075df4363d764338-17681394',
  'function' => 
  array (
  ),
  'has_nocache_code' => false,
)); /*/%%SmartyHeaderCode%%*/?>
<?php if (!is_callable('smarty_modifier_default')) include '/var/www/html/canopy/views/libs/plugins/modifier.default.php';
if (!is_callable('smarty_modifier_truncate')) include '/var/www/html/canopy/views/libs/plugins/modifier.truncate.php';
?><?php $_smarty_tpl->tpl_vars["pagetype"] = new Smarty_variable("Author page", null, null);?>
<?php $_smarty_tpl->tpl_vars["userID"] = new Smarty_variable($_smarty_tpl->getVariable('authorDetails')->value['UserID'], null, null);?>
<?php $_smarty_tpl->tpl_vars["userFirstName"] = new Smarty_variable($_smarty_tpl->getVariable('authorDetails')->value['FirstName'], null, null);?>
<?php $_smarty_tpl->tpl_vars["userFullName"] = new Smarty_variable(($_smarty_tpl->getVariable('authorDetails')->value['FirstName'])." ".($_smarty_tpl->getVariable('authorDetails')->value['LastName']), null, null);?>
<?php $_smarty_tpl->tpl_vars["userURL"] = new Smarty_variable($_smarty_tpl->getVariable('authorDetails')->value['AuthorURL'], null, null);?>
<?php $_smarty_tpl->tpl_vars["userImage"] = new Smarty_variable(smarty_modifier_default($_smarty_tpl->getVariable('authorDetails')->value['ImageURL'],'/img/search/authors/profile-avatar.png'), null, null);?>
<?php $_smarty_tpl->tpl_vars["userThumb"] = new Smarty_variable(smarty_modifier_default($_smarty_tpl->getVariable('authorDetails')->value['FeedThumb'],'/img/search/authors/profile-avatar.png'), null, null);?>
<?php $_smarty_tpl->tpl_vars["userJobTitle"] = new Smarty_variable($_smarty_tpl->getVariable('authorDetails')->value['JobTitle'], null, null);?>
<?php $_smarty_tpl->tpl_vars["userPhone"] = new Smarty_variable($_smarty_tpl->getVariable('authorDetails')->value['Phone'], null, null);?>
<?php $_smarty_tpl->tpl_vars["userEmail"] = new Smarty_variable($_smarty_tpl->getVariable('authorDetails')->value['EmailAddress'], null, null);?>
<?php $_smarty_tpl->tpl_vars["userBio"] = new Smarty_variable($_smarty_tpl->getVariable('authorDetails')->value['AuthorBio'], null, null);?>
<?php ob_start();?><?php echo $_smarty_tpl->getVariable('SocMedFacebookFull')->value;?>
<?php $_tmp1=ob_get_clean();?><?php $_smarty_tpl->tpl_vars["userFacebook"] = new Smarty_variable(smarty_modifier_default($_smarty_tpl->getVariable('authorDetails')->value['FacebookURL'],$_tmp1), null, null);?>
<?php ob_start();?><?php echo $_smarty_tpl->getVariable('SocMedTwitterFull')->value;?>
<?php $_tmp2=ob_get_clean();?><?php $_smarty_tpl->tpl_vars["userTwitter"] = new Smarty_variable(smarty_modifier_default($_smarty_tpl->getVariable('authorDetails')->value['TwitterURL'],$_tmp2), null, null);?>
<?php ob_start();?><?php echo $_smarty_tpl->getVariable('SocMedInstagram')->value;?>
<?php $_tmp3=ob_get_clean();?><?php $_smarty_tpl->tpl_vars["userInstagram"] = new Smarty_variable(smarty_modifier_default($_smarty_tpl->getVariable('authorDetails')->value['InstaURL'],$_tmp3), null, null);?>
<?php ob_start();?><?php echo $_smarty_tpl->getVariable('SocMedLinkedin')->value;?>
<?php $_tmp4=ob_get_clean();?><?php $_smarty_tpl->tpl_vars["userLinkedIn"] = new Smarty_variable(smarty_modifier_default($_smarty_tpl->getVariable('authorDetails')->value['LinkedURL'],$_tmp4), null, null);?>
<?php $_template = new Smarty_Internal_Template("/custom/front/header.tpl", $_smarty_tpl->smarty, $_smarty_tpl, $_smarty_tpl->cache_id, $_smarty_tpl->compile_id, null, null);
 echo $_template->getRenderedTemplate();?><?php $_template->updateParentVariables(0);?><?php unset($_template);?>
<!--== Begin <?php echo $_smarty_tpl->getVariable('AuthorPage')->value;?>
 ==--><article class="author"><div class="container-fluid px-0"><!-- Page header --><header class="page-header section section-md-tall flush"><div class="container"><div class="row justify-content-center"><div class="col-12 align-self-center"><h1 class="text-center mb-10"><a class="text-dark-hover" href="<?php echo $_smarty_tpl->getVariable('userURL')->value;?>
"  name="page link">About <?php echo $_smarty_tpl->getVariable('userFullName')->value;?>
</a></h1><!-- Breadcrumb --><nav aria-label="breadcrumb"><ol class="breadcrumb justify-content-center"><li class="breadcrumb-item"><a href="/"  name="home page link">Home</a></li><li class="breadcrumb-item active" aria-current="page" name="<?php echo $_smarty_tpl->getVariable('userFullName')->value;?>
"><span class="d-sm-none"><?php echo smarty_modifier_truncate($_smarty_tpl->getVariable('userFullName')->value,30,'..',true);?>
</span><span class="d-none d-sm-inline"><?php echo $_smarty_tpl->getVariable('userFullName')->value;?>
</span></li></ol></nav><!-- /.breadcrumb --></div><!-- /.col --></div><!-- /.row --></div><!-- /.container --></header><!-- /#page-header --><!-- Page Content --><div id="page-content" class="container section-tall flush"><div class="row"><!-- Page content column --><section class="col"><div class="page-content"><div class="row align-items-md-stretch"><!-- user profile image --><div class="col-12 col-md-4 col-xl-3-half mb-30"><img class="lazyload cover-full border border-w-3 h-325px h-sm-475px h-md-200px" src="<?php echo $_smarty_tpl->getVariable('userThumb')->value;?>
" data-src="<?php echo $_smarty_tpl->getVariable('userImage')->value;?>
" alt="<?php echo $_smarty_tpl->getVariable('userFullName')->value;?>
" /></div><!-- /.col --><!-- meta content --><div class="col-12 col-md-8 col-xl-8-half mb-30 d-md-flex flex-md-column align-items-md-stretch"><div class="meta"><h5 class="text-uppercase mt-0 mb-5"><?php echo $_smarty_tpl->getVariable('userFullName')->value;?>
</h5><p class="font-17 font-600 italic text-muted mb-0"><?php if ($_smarty_tpl->getVariable('userJobTitle')->value!=''){?><?php echo $_smarty_tpl->getVariable('userJobTitle')->value;?>
<?php }else{ ?><?php if (count($_smarty_tpl->getVariable('authorList')->value)>=1){?>Content Writer<?php }else{ ?>Website User<?php }?><?php }?><!-- /$userJobTitle neq '' --></p><!-- social icons --><div class="btn-group social mt-10" aria-label="social media icons" role="group"><!-- twitter --><a class="btn bg-twitter-hover" href="<?php echo $_smarty_tpl->getVariable('userTwitter')->value;?>
" name="twitter link" type="button" target="_blank" rel="noopener noreferrer"><i class="fab fa-twitter"></i></a><!-- instagram --><a class="btn bg-instagram-gradient-hover" href="<?php echo $_smarty_tpl->getVariable('userInstagram')->value;?>
" name="instagram link" type="button" target="_blank" rel="noopener noreferrer"><i class="fab fa-instagram"></i></a><!-- facebook --><a class="btn bg-facebook-hover" href="<?php echo $_smarty_tpl->getVariable('userFacebook')->value;?>
" name="facebook link" type="button" target="_blank" rel="noopener noreferrer"><i class="fab fa-facebook"></i></a><!-- linkedin --><a class="btn bg-linkedin-hover" href="<?php echo $_smarty_tpl->getVariable('userLinkedIn')->value;?>
" name="linkedin link" type="button" target="_blank" rel="noopener noreferrer"><i class="fab fa-linkedin-in"></i></a><!-- email --><a class="btn bg-email-hover" href="mailto:<?php echo $_smarty_tpl->getVariable('userEmail')->value;?>
?subject=Hello <?php echo $_smarty_tpl->getVariable('userFullName')->value;?>
" name="email link" type="button" target="_blank" ><i class="fas fa-paper-plane"></i></a></div><!-- /.btn-group.social --></div><!-- /.meta --><?php if (count($_smarty_tpl->getVariable('authorList')->value)>=1){?><!-- text box --><div class="text-box d-none d-md-block mt-auto mr-15 mb-0 p-20 text-center bg-light"><h5 class="my-0 font-18 font-600"><a class="" href="<?php echo $_smarty_tpl->getVariable('userURL')->value;?>
Articles/" title="Latest by <?php echo $_smarty_tpl->getVariable('userFullName')->value;?>
">View <?php echo $_smarty_tpl->getVariable('userFirstName')->value;?>
's latest articles</a></h5></div><!-- /.text-box --><?php }?></div><!-- /.col --><!-- content from text-editor --><div class="col-12"><div class="clearfix"><?php if ($_smarty_tpl->getVariable('userBio')->value!=''){?><?php echo $_smarty_tpl->getVariable('userBio')->value;?>
<?php }else{ ?><p class="">Currently, <?php echo $_smarty_tpl->getVariable('userFullName')->value;?>
 has not published any biographical information. Check back later for any updates. Thanks!</p><?php }?></div></div><!-- /.col --></div><!-- /.row --></div><!-- /.page-content --></section><!-- /.col --><!-- Sidebar content column --><aside class="col-auto col-lg-w-300px"><!-- Sidebar latest by author (carousel, card-lg) --><?php if (count($_smarty_tpl->getVariable('authorList')->value)>=1){?><div class="sidebar-content"><h5 class="title"><a href="<?php echo $_smarty_tpl->getVariable('userURL')->value;?>
Articles/" name="Latest by <?php echo $_smarty_tpl->getVariable('userFullName')->value;?>
">Latest by <?php echo $_smarty_tpl->getVariable('userFullName')->value;?>
</a></h5><div id="sidebarCarousel-1" class="carousel slide mb-70" data-ride="carousel"><!-- carousel indicators --><ol class="carousel-indicators bottom-n30 mb-0"><?php  $_smarty_tpl->tpl_vars['blogPostItem'] = new Smarty_Variable;
 $_from = $_smarty_tpl->getVariable('authorList')->value; if (!is_array($_from) && !is_object($_from)) { settype($_from, 'array');}
 $_smarty_tpl->tpl_vars['blogPostItem']->index=-1;
if (count($_from) > 0){
    foreach ($_from as $_smarty_tpl->tpl_vars['blogPostItem']->key => $_smarty_tpl->tpl_vars['blogPostItem']->value){
 $_smarty_tpl->tpl_vars['blogPostItem']->index++;
 $_smarty_tpl->tpl_vars['blogPostItem']->first = $_smarty_tpl->tpl_vars['blogPostItem']->index === 0;
?><li class="<?php if ($_smarty_tpl->tpl_vars['blogPostItem']->first){?>active<?php }?>" data-target="#sidebarCarousel-1" data-slide-to="<?php echo $_smarty_tpl->tpl_vars['blogPostItem']->index;?>
"></li><?php }} ?></ol><div class="carousel-inner"><?php  $_smarty_tpl->tpl_vars['blogPostItem'] = new Smarty_Variable;
 $_from = $_smarty_tpl->getVariable('authorList')->value; if (!is_array($_from) && !is_object($_from)) { settype($_from, 'array');}
 $_smarty_tpl->tpl_vars['blogPostItem']->index=-1;
if (count($_from) > 0){
    foreach ($_from as $_smarty_tpl->tpl_vars['blogPostItem']->key => $_smarty_tpl->tpl_vars['blogPostItem']->value){
 $_smarty_tpl->tpl_vars['blogPostItem']->index++;
 $_smarty_tpl->tpl_vars['blogPostItem']->first = $_smarty_tpl->tpl_vars['blogPostItem']->index === 0;
?><?php $_template = new Smarty_Internal_Template("/custom/front/view_side_all_carousel.tpl", $_smarty_tpl->smarty, $_smarty_tpl, $_smarty_tpl->cache_id, $_smarty_tpl->compile_id, null, null);
 echo $_template->getRenderedTemplate();?><?php $_template->updateParentVariables(0);?><?php unset($_template);?><?php }} ?></div><!-- /.carousel-inner --></div><!-- /.carousel --></div><!-- /.sidebar-content --><?php }else{ ?><?php $_template = new Smarty_Internal_Template("/custom/front/view_side_author_carousel.tpl", $_smarty_tpl->smarty, $_smarty_tpl, $_smarty_tpl->cache_id, $_smarty_tpl->compile_id, null, null);
 echo $_template->getRenderedTemplate();?><?php $_template->updateParentVariables(0);?><?php unset($_template);?><?php }?><!-- /$authorList|count gte 1 --><?php if ($_smarty_tpl->getVariable('AuthorTwitterDisplay')->value!='d-none'){?><!-- Twitter feed widget --><div class="<?php echo $_smarty_tpl->getVariable('AuthorTwitterDisplay')->value;?>
 sidebar"><?php $_template = new Smarty_Internal_Template("/custom/front/view_side_author_twitter_feed.tpl", $_smarty_tpl->smarty, $_smarty_tpl, $_smarty_tpl->cache_id, $_smarty_tpl->compile_id, null, null);
 echo $_template->getRenderedTemplate();?><?php $_template->updateParentVariables(0);?><?php unset($_template);?></div><?php }?></aside><!-- /.col-auto --></div><!-- /.row --></div><!-- /#page-content.container --></div><!-- /.container-fluid --></article><!-- /.author -->
<?php $_template = new Smarty_Internal_Template("/custom/front/footer.tpl", $_smarty_tpl->smarty, $_smarty_tpl, $_smarty_tpl->cache_id, $_smarty_tpl->compile_id, null, null);
 echo $_template->getRenderedTemplate();?><?php $_template->updateParentVariables(0);?><?php unset($_template);?>