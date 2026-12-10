<?php /* Smarty version Smarty3-RC3, created on 2020-09-10 05:18:28
         compiled from "/var/www/html/canopy/views/templates//custom/front/footer.tpl" */ ?>
<?php /*%%SmartyHeaderCode:10650224255f5a0b84dbe435-63861919%%*/if(!defined('SMARTY_DIR')) exit('no direct access allowed');
$_smarty_tpl->decodeProperties(array (
  'file_dependency' => 
  array (
    '39f7465c94d35cdd4d6303bab23d46c6178df862' => 
    array (
      0 => '/var/www/html/canopy/views/templates//custom/front/footer.tpl',
      1 => 1599701925,
    ),
  ),
  'nocache_hash' => '10650224255f5a0b84dbe435-63861919',
  'function' => 
  array (
  ),
  'has_nocache_code' => false,
)); /*/%%SmartyHeaderCode%%*/?>
<?php if (!is_callable('smarty_modifier_date_format')) include '/var/www/html/canopy/views/libs/plugins/modifier.date_format.php';
if (!is_callable('smarty_modifier_default')) include '/var/www/html/canopy/views/libs/plugins/modifier.default.php';
if (!is_callable('smarty_modifier_truncate')) include '/var/www/html/canopy/views/libs/plugins/modifier.truncate.php';
if (!is_callable('smarty_modifier_strip')) include '/var/www/html/canopy/views/libs/plugins/modifier.strip.php';
if (!is_callable('smarty_modifier_strip_tags')) include '/var/www/html/canopy/views/libs/plugins/modifier.strip_tags.php';
if (!is_callable('smarty_modifier_substring')) include '/var/www/html/canopy/views/libs/plugins/modifier.substring.php';
if (!is_callable('smarty_modifier_cat')) include '/var/www/html/canopy/views/libs/plugins/modifier.cat.php';
?>			<?php if ($_smarty_tpl->getVariable('HomePage')->value!=''){?><!-- Nav Tabs --><ul id="footer-tabs" class="nav nav-tabs footer-tabs px-5 px-sm-dynamic footer-dark" title="for choices of footer styles" role="tablist"><li class="nav-item flex-fill"><a class="nav-link active" href="#footer_tab_1" id="footer-tab-1" data-toggle="tab" aria-controls="footer-tab-1" aria-selected="true" role="tab"><span class="d-block">Footer</span><em>Style-1</em></a></li><li class="nav-item flex-fill"><a class="nav-link" href="#footer_tab_2" id="footer-tab-2" data-toggle="tab" aria-controls="footer-tab-2" aria-selected="false" role="tab"><span class="d-block">Footer</span><em>Style-2</em></a></li><li class="nav-item flex-fill"><a class="nav-link" href="#footer_tab_3" id="footer-tab-3" data-toggle="tab" aria-controls="footer-tab-3" aria-selected="false" role="tab"><span class="d-block">Footer</span><em>Style-3</em></a></li><li class="nav-item flex-fill"><a class="nav-link" href="#footer_tab_4" id="footer-tab-4" data-toggle="tab" aria-controls="footer-tab-4" aria-selected="false" role="tab"><span class="d-block">Footer</span><em>Style-4</em></a></li></ul><!-- /.nav-tabs --><?php }else{ ?><div id="footer-tabs"></div><?php }?><!-- Tab Content --><div class="tab-content">				<div class="mode-wrap right-15 right-sm-0 pr-sm-dynamic"><a id="light-mode" class="mode-switch d-block btn-light rounded-pill" href="javascript:void(0)">View "light"</a><a id="dark-mode" class="mode-switch d-none btn-gray rounded-pill" href="javascript:void(0)">View "dark"</a></div>
				<script type="text/javascript">
					// for footer options btn clicks
					$("#footer-tabs .nav-link").click(function () {
						$("#footer-tabs").addClass("footer-dark");
						$("#footer-tabs").removeClass("footer-light");
						$("section.footer").addClass("footer-dark");
						$("section.footer").removeClass("footer-light");
						$("#light-mode").removeClass("d-none");
						$("#light-mode").addClass("d-block");
						$("#dark-mode").removeClass("d-block");
						$("#dark-mode").addClass("d-none")
					});
					$("#light-mode").click(function () {
						$(this).removeClass("d-block");
						$(this).addClass("d-none");
						$("#dark-mode").removeClass("d-none");
						$("#dark-mode").addClass("d-block");
						$("#footer-tabs").removeClass("footer-dark");
						$("#footer-tabs").addClass("footer-light");
						$("section.footer").removeClass("footer-dark");
						$("section.footer").addClass("footer-light")
					});
					$("#dark-mode").click(function () {
						$(this).removeClass("d-block");
						$(this).addClass("d-none");
						$("#light-mode").removeClass("d-none");
						$("#light-mode").addClass("d-block");
						$("#footer-tabs").removeClass("footer-light");
						$("#footer-tabs").addClass("footer-dark");
						$("section.footer").removeClass("footer-light");
						$("section.footer").addClass("footer-dark")
					});
				</script>
				<!-- Tab Pane - Footer style-1 --><div class="tab-pane fade show active" id="footer_tab_1" aria-labelledby="footer-tab-1" role="tabpanel">					<!--== Begin Footer (style-1) ==--><footer class=""><!-- footer - footer-1 --><section class="footer footer-1 container-fluid py-40 px-0 pt-lg-60 pb-lg-50 footer-dark"><div class="container"><div class="row"><!-- footer contact --><div class="col-12 col-md-6 col-lg-4 bg-dynamic-left"><h6 class="title w-100 font-600">Get in Touch</h6><ul class="nav icon-list flex-column mb-10 mb-lg-0"><li class="nav-item phone">Phone<a class="nav-link" href="tel:<?php echo $_smarty_tpl->getVariable('CompanyPhoneLink')->value;?>
" title="phone link"><?php echo $_smarty_tpl->getVariable('CompanyPhone')->value;?>
</a></li><li class="nav-item email">Email<a class="nav-link" href="#contactModal" data-toggle="modal" title="contact link"><i class="far fa-at"></i>Contact</a></li><li class="nav-item address">Address<a class="nav-link" href="<?php echo $_smarty_tpl->getVariable('CompanyMapLink')->value;?>
" title="location map link" target="_blank"><?php echo $_smarty_tpl->getVariable('CompanyStreet')->value;?>
 <br class="" /><?php echo $_smarty_tpl->getVariable('CompanyCity')->value;?>
, <?php echo $_smarty_tpl->getVariable('CompanyState')->value;?>
 <?php echo $_smarty_tpl->getVariable('CompanyZip')->value;?>
</a></li><li class="nav-item hours mb-30 mb-lg-0" data-toggle="collapse" data-target="#hoursRow" aria-expanded="false" aria-controls="hoursRow">Hours <i class="click">(click to view)</i><div class="collapse row gutters-0" id="hoursRow"><ul class="col-3-half col-lg-4-half li-none ml-0"><li class="nav-li">Monday:</li><li class="nav-li">Tuesday:</li><li class="nav-li">Wednesday:</li><li class="nav-li">Thursday:</li><li class="nav-li">Friday:</li><li class="nav-li">Saturday:</li><li class="nav-li">Sunday:</li></ul><ul class="col-8-half col-lg-7-half li-none ml-0"><li class=""><a class="nav-li" href="<?php echo $_smarty_tpl->getVariable('CompanyMapLink')->value;?>
" target="_blank"><?php if ($_smarty_tpl->getVariable('monOpens')->value==''){?><i>Closed</i><?php }elseif($_smarty_tpl->getVariable('monOpens')->value==0){?>Open 24 hours<?php }else{ ?><?php echo smarty_modifier_date_format($_smarty_tpl->getVariable('monOpens')->value,'%l:%M %p');?>
 - <?php echo smarty_modifier_date_format($_smarty_tpl->getVariable('monCloses')->value,'%l:%M %p');?>
<?php }?></a></li><li class=""><a class="nav-li" href="<?php echo $_smarty_tpl->getVariable('CompanyMapLink')->value;?>
" target="_blank"><?php if ($_smarty_tpl->getVariable('tueOpens')->value==''){?><i>Closed</i><?php }elseif($_smarty_tpl->getVariable('tueOpens')->value==0){?>Open 24 hours<?php }else{ ?><?php echo smarty_modifier_date_format($_smarty_tpl->getVariable('tueOpens')->value,'%l:%M %p');?>
 - <?php echo smarty_modifier_date_format($_smarty_tpl->getVariable('tueCloses')->value,'%l:%M %p');?>
<?php }?></a></li><li class=""><a class="nav-li" href="<?php echo $_smarty_tpl->getVariable('CompanyMapLink')->value;?>
" target="_blank"><?php if ($_smarty_tpl->getVariable('wedOpens')->value==''){?><i>Closed</i><?php }elseif($_smarty_tpl->getVariable('wedOpens')->value==0){?>Open 24 hours<?php }else{ ?><?php echo smarty_modifier_date_format($_smarty_tpl->getVariable('wedOpens')->value,'%l:%M %p');?>
 - <?php echo smarty_modifier_date_format($_smarty_tpl->getVariable('wedCloses')->value,'%l:%M %p');?>
<?php }?></a></li><li class=""><a class="nav-li" href="<?php echo $_smarty_tpl->getVariable('CompanyMapLink')->value;?>
" target="_blank"><?php if ($_smarty_tpl->getVariable('thuOpens')->value==''){?><i>Closed</i><?php }elseif($_smarty_tpl->getVariable('thuOpens')->value==0){?>Open 24 hours<?php }else{ ?><?php echo smarty_modifier_date_format($_smarty_tpl->getVariable('thuOpens')->value,'%l:%M %p');?>
 - <?php echo smarty_modifier_date_format($_smarty_tpl->getVariable('thuCloses')->value,'%l:%M %p');?>
<?php }?></a></li><li class=""><a class="nav-li" href="<?php echo $_smarty_tpl->getVariable('CompanyMapLink')->value;?>
" target="_blank"><?php if ($_smarty_tpl->getVariable('friOpens')->value==''){?><i>Closed</i><?php }elseif($_smarty_tpl->getVariable('friOpens')->value==0){?>Open 24 hours<?php }else{ ?><?php echo smarty_modifier_date_format($_smarty_tpl->getVariable('friOpens')->value,'%l:%M %p');?>
 - <?php echo smarty_modifier_date_format($_smarty_tpl->getVariable('friCloses')->value,'%l:%M %p');?>
<?php }?></a></li><li class=""><a class="nav-li" href="<?php echo $_smarty_tpl->getVariable('CompanyMapLink')->value;?>
" target="_blank"><?php if ($_smarty_tpl->getVariable('satOpens')->value==''){?><i>Closed</i><?php }elseif($_smarty_tpl->getVariable('satOpens')->value==0){?>Open 24 hours<?php }else{ ?><?php echo smarty_modifier_date_format($_smarty_tpl->getVariable('satOpens')->value,'%l:%M %p');?>
 - <?php echo smarty_modifier_date_format($_smarty_tpl->getVariable('satCloses')->value,'%l:%M %p');?>
<?php }?></a></li><li class=""><a class="nav-li" href="<?php echo $_smarty_tpl->getVariable('CompanyMapLink')->value;?>
" target="_blank"><?php if ($_smarty_tpl->getVariable('sunOpens')->value==''){?><i>Closed</i><?php }elseif($_smarty_tpl->getVariable('sunOpens')->value==0){?>Open 24 hours<?php }else{ ?><?php echo smarty_modifier_date_format($_smarty_tpl->getVariable('sunOpens')->value,'%l:%M %p');?>
 - <?php echo smarty_modifier_date_format($_smarty_tpl->getVariable('sunCloses')->value,'%l:%M %p');?>
<?php }?></a></li></ul></div></li><!-- /.hours --></ul><!-- /.nav --></div><!-- /.col --><!-- footer nav --><div class="col-12 col-md-6 col-lg-4"><h6 class="title w-100 font-600">Useful Links</h6><nav id="foot-1" itemscope="" itemtype="https://schema.org/SiteNavigationElement"><meta itemprop="name" content="Footer navigation" /><ul class="nav arrow-list flex-column mb-10 mb-lg-0"><li class="nav-item"><a class="nav-link" href="#" title="navigation link">About Us</a></li><li class="nav-item"><a class="nav-link" href="/contact/" title="navigation link">Contact Us</a></li><li class="nav-item"><a class="nav-link" href="#privacyModal" data-toggle="modal" title="navigation link">Privacy Policy</a></li><li class="nav-item"><a class="nav-link" href="/login/" title="navigation link" target="_blank">Login</a></li></ul><!-- /.nav --><!-- social icons --><div class="btn-group social mb-30 mt-lg-20 mb-lg-0" aria-label="social media icons" role="group"><?php if ($_smarty_tpl->getVariable('FacebookURL')->value!=''){?><a class="btn" href="<?php echo $_smarty_tpl->getVariable('FacebookURL')->value;?>
" title="facebook link" type="button" target="_blank" rel="noopener noreferrer"><i class="fab fa-facebook"></i></a><?php }?><?php if ($_smarty_tpl->getVariable('TwitterURL')->value!=''){?><a class="btn" href="<?php echo $_smarty_tpl->getVariable('TwitterURL')->value;?>
" title="twitter link" type="button" target="_blank" rel="noopener noreferrer"><i class="fab fa-twitter"></i></a><?php }?><?php if ($_smarty_tpl->getVariable('InstagramURL')->value!=''){?><a class="btn" href="<?php echo $_smarty_tpl->getVariable('InstagramURL')->value;?>
" title="instagram link" type="button" target="_blank" rel="noopener noreferrer"><i class="fab fa-instagram"></i></a><?php }?><?php if ($_smarty_tpl->getVariable('YouTubeURL')->value!=''){?><a class="btn" href="<?php echo $_smarty_tpl->getVariable('YouTubeURL')->value;?>
" title="youtube link" type="button" target="_blank" rel="noopener noreferrer"><i class="fab fa-youtube"></i></a><?php }?><?php if ($_smarty_tpl->getVariable('PinterestURL')->value!=''){?><a class="btn" href="<?php echo $_smarty_tpl->getVariable('PinterestURL')->value;?>
" title="pinterest link" type="button" target="_blank" rel="noopener noreferrer"><i class="fab fa-pinterest"></i></a><?php }?><?php if ($_smarty_tpl->getVariable('LinkedinURL')->value!=''){?><a class="btn" href="<?php echo $_smarty_tpl->getVariable('LinkedinURL')->value;?>
" title="linkedin link" type="button" target="_blank" rel="noopener noreferrer"><i class="fab fa-linkedin-in"></i></a><?php }?></div><!-- /.btn-group.social --></nav></div><!-- /.col --><!-- footer blog post widget --><div class="col-12 col-lg-4"><h6 class="title w-100 font-600"><?php echo $_smarty_tpl->getVariable('sectionLists')->value[$_smarty_tpl->getVariable('FooterWidgetID')->value]['name'];?>
</h6><!-- blog post carousel | data-interval="5000" --><div id="postCarousel-1" class="carousel slide mb-50 mb-lg-30" data-ride="carousel"><!-- carousel indicators --><ol class="carousel-indicators bottom-n50 bottom-lg-n30 mb-0"><?php  $_smarty_tpl->tpl_vars['blogPostItem'] = new Smarty_Variable;
 $_from = $_smarty_tpl->getVariable('sectionLists')->value[$_smarty_tpl->getVariable('FooterWidgetID')->value][$_smarty_tpl->getVariable('FooterWidgetType')->value]; if (!is_array($_from) && !is_object($_from)) { settype($_from, 'array');}
 $_smarty_tpl->tpl_vars['blogPostItem']->index=-1;
if (count($_from) > 0){
    foreach ($_from as $_smarty_tpl->tpl_vars['blogPostItem']->key => $_smarty_tpl->tpl_vars['blogPostItem']->value){
 $_smarty_tpl->tpl_vars['blogPostItem']->index++;
 $_smarty_tpl->tpl_vars['blogPostItem']->first = $_smarty_tpl->tpl_vars['blogPostItem']->index === 0;
?><li class="<?php if ($_smarty_tpl->tpl_vars['blogPostItem']->first){?>active<?php }?>" data-target="#postCarousel-1" data-slide-to="<?php echo $_smarty_tpl->tpl_vars['blogPostItem']->index;?>
"></li><?php }} ?></ol><div class="carousel-inner"><!-- carousel item --><?php  $_smarty_tpl->tpl_vars['blogPostItem'] = new Smarty_Variable;
 $_from = $_smarty_tpl->getVariable('sectionLists')->value[$_smarty_tpl->getVariable('FooterWidgetID')->value][$_smarty_tpl->getVariable('FooterWidgetType')->value]; if (!is_array($_from) && !is_object($_from)) { settype($_from, 'array');}
 $_smarty_tpl->tpl_vars['blogPostItem']->index=-1;
if (count($_from) > 0){
    foreach ($_from as $_smarty_tpl->tpl_vars['blogPostItem']->key => $_smarty_tpl->tpl_vars['blogPostItem']->value){
 $_smarty_tpl->tpl_vars['blogPostItem']->index++;
 $_smarty_tpl->tpl_vars['blogPostItem']->first = $_smarty_tpl->tpl_vars['blogPostItem']->index === 0;
?><?php $_smarty_tpl->tpl_vars["postItemTitle"] = new Smarty_variable($_smarty_tpl->tpl_vars['blogPostItem']->value['FeedItemTitle'], null, null);?><?php $_smarty_tpl->tpl_vars["postItemURL"] = new Smarty_variable($_smarty_tpl->tpl_vars['blogPostItem']->value['FeedItemURL'], null, null);?><?php ob_start();?><?php echo $_smarty_tpl->getVariable('ImgPlaceholder')->value;?>
<?php $_tmp1=ob_get_clean();?><?php $_smarty_tpl->tpl_vars["postItemImage"] = new Smarty_variable(smarty_modifier_default($_smarty_tpl->tpl_vars['blogPostItem']->value['FeedImage'],$_tmp1), null, null);?><?php ob_start();?><?php echo $_smarty_tpl->tpl_vars['blogPostItem']->value['CreatedDate'];?>
<?php $_tmp2=ob_get_clean();?><?php $_smarty_tpl->tpl_vars["postItemDate"] = new Smarty_variable(smarty_modifier_default($_smarty_tpl->tpl_vars['blogPostItem']->value['FeedItem']['PostDate'],$_tmp2), null, null);?><div class="carousel-item<?php if ($_smarty_tpl->tpl_vars['blogPostItem']->first){?> active<?php }?>"><div class="card"><img class="lazyload cover card-img-top h-200px h-sm-275px h-md-350px h-lg-175px h-xl-200px rounded" src="/img/1px.png" data-src="<?php echo $_smarty_tpl->getVariable('postItemImage')->value;?>
" alt="<?php echo $_smarty_tpl->getVariable('postItemTitle')->value;?>
" /><div class="section-overlay-2 rounded"></div><div class="card-img-overlay d-flex py-10 px-15 p-md-25 p-lg-15 rounded bg-gradient-top-25-100"><div class="align-self-end text-center mx-auto"><h6 class="card-title mb-5 font-heading--13 font-heading-md--6 font-heading-lg--14 font-heading-xl--12"><a class="d-block tap-target-12" href="<?php echo $_smarty_tpl->getVariable('postItemURL')->value;?>
" title="blog post link"><?php echo smarty_modifier_truncate($_smarty_tpl->getVariable('postItemTitle')->value,50);?>
</a></h6><p class="card-text font-body--1 font-body-md-2 font-body-lg--1 italic mb-5">Published <span class=""><?php echo smarty_modifier_date_format($_smarty_tpl->getVariable('postItemDate')->value,'%b %e, %Y');?>
</span></p><p class="card-text mb-0"><a class="d-block btn-link-md hover-arrow-center tap-target-15 font-600" href="<?php echo $_smarty_tpl->getVariable('postItemURL')->value;?>
" title="blog post link">Read More</a></p></div></div><!-- /.card-body --></div><!-- /.card --></div><!-- /.carousel-item --><?php }} ?></div><!-- /.carousel-inner --></div><!-- /.carousel --></div><!-- /.col --></div><!-- /.row --></div><!-- /.container --></section><!-- /#footer --><!-- footer-1 bottom --><section class="footer-bottom container-fluid py-20 px-0"><div class="container"><div class="row align-items-center"><!-- footer logo --><div class="offset-3 col-6 offset-sm-4 col-sm-4 offset-lg-0 col-lg-4 bg-dynamic-left"><a class="d-block mb-15 mb-lg-0 px-md-20 px-lg-0" href="/" title="<?php echo $_smarty_tpl->getVariable('CompanyName')->value;?>
 home page"><img class="logo-light lazyload position-relative w-100 h-auto w-lg-200px" src="/img/1px.png" data-src="<?php echo $_smarty_tpl->getVariable('BannerLogoWhite')->value;?>
" alt="<?php echo $_smarty_tpl->getVariable('CompanyName')->value;?>
 logo" /><img class="logo-color lazyload position-relative w-100 h-auto w-lg-200px" src="/img/1px.png" data-src="<?php echo $_smarty_tpl->getVariable('BannerLogoColor')->value;?>
" alt="<?php echo $_smarty_tpl->getVariable('CompanyName')->value;?>
 logo" /></a></div><!-- /.col --><!-- footer links/copyright --><div class="col-12 col-lg-8"><ul class="nav flex-column flex-lg-row align-items-center separator-lg-list bullet justify-content-lg-end mb-0 text-center text-lg-right"><li class="nav-item"><?php echo $_smarty_tpl->getVariable('CompanyName')->value;?>
 &copy; <?php echo smarty_modifier_date_format(time(),'%Y');?>
</li><?php if ($_smarty_tpl->getVariable('HomePage')->value!=''){?><li class="nav-item powered transition">Powered by <a class="d-inline-block tap-target-12" href="<?php echo $_smarty_tpl->getVariable('OurCompanyURL')->value;?>
" title="<?php echo $_smarty_tpl->getVariable('OurCompanyName')->value;?>
" target="_blank"><img class="lazyload" src="/img/1px.png" data-src="<?php echo $_smarty_tpl->getVariable('OurCompanyLogo')->value;?>
" alt="<?php echo $_smarty_tpl->getVariable('OurCompanyName')->value;?>
 logo" /> <?php echo $_smarty_tpl->getVariable('OurCompanyName')->value;?>
</a></li><?php }else{ ?><li class="nav-item d-none d-lg-list-item">All Rights Reserved</li><?php }?></ul><!-- /.nav --></div><!-- /.col --></div><!-- /.row --></div><!-- /.container --></section><!-- /#footer-bottom --></footer><!-- /main footer --></div><!-- /.tab-pane --><!-- Tab Pane - Footer style-2 --><div class="tab-pane fade" id="footer_tab_2" aria-labelledby="footer-tab-2" role="tabpanel">					<!--== Begin Footer (style-2) ==--><footer class=""><!-- footer - footer-2 --><section class="footer footer-2 container-fluid py-40 px-0 pt-lg-60 pb-lg-50 footer-dark"><div class="container"><div class="row"><!-- footer contact --><div class="col-12 col-md-6 col-lg-4"><h6 class="title w-100 font-600">Get in Touch</h6><ul class="nav icon-list flex-column mb-10 mb-lg-0"><li class="nav-item logo"><a class="d-block" href="/" title="<?php echo $_smarty_tpl->getVariable('CompanyName')->value;?>
 home page"><img class="logo-light lazyload w-50 w-sm-175px w-lg-65 w-xl-60 h-auto" src="/img/1px.png" data-src="<?php echo $_smarty_tpl->getVariable('BannerLogoWhite')->value;?>
" alt="<?php echo $_smarty_tpl->getVariable('CompanyName')->value;?>
 logo" /><img class="logo-color lazyload w-50 w-sm-175px w-lg-65 w-xl-60 h-auto" src="/img/1px.png" data-src="<?php echo $_smarty_tpl->getVariable('BannerLogoColor')->value;?>
" alt="<?php echo $_smarty_tpl->getVariable('CompanyName')->value;?>
 logo" /></a><a class="nav-link company" href="/" title="home page link"><?php echo $_smarty_tpl->getVariable('CompanyName')->value;?>
</a></li><li class="nav-item phone">Phone<a class="nav-link" href="tel:<?php echo $_smarty_tpl->getVariable('CompanyPhoneLink')->value;?>
" title="phone link"><?php echo $_smarty_tpl->getVariable('CompanyPhone')->value;?>
</a></li><li class="nav-item email">Email<a class="nav-link" href="#contactModal" data-toggle="modal" title="contact link"><i class="far fa-at"></i>Contact</a></li><li class="nav-item hours mb-30 mb-lg-0" data-toggle="collapse" data-target="#hoursRow" aria-expanded="false" aria-controls="hoursRow">Hours <i class="click">(click to view)</i><div class="collapse row gutters-0" id="hoursRow"><ul class="col-3-half col-lg-4-half li-none ml-0"><li class="nav-li">Monday:</li><li class="nav-li">Tuesday:</li><li class="nav-li">Wednesday:</li><li class="nav-li">Thursday:</li><li class="nav-li">Friday:</li><li class="nav-li">Saturday:</li><li class="nav-li">Sunday:</li></ul><ul class="col-8-half col-lg-7-half li-none ml-0"><li class=""><a class="nav-li" href="<?php echo $_smarty_tpl->getVariable('CompanyMapLink')->value;?>
" target="_blank"><?php if ($_smarty_tpl->getVariable('monOpens')->value==''){?><i>Closed</i><?php }elseif($_smarty_tpl->getVariable('monOpens')->value==0){?>Open 24 hours<?php }else{ ?><?php echo smarty_modifier_date_format($_smarty_tpl->getVariable('monOpens')->value,'%l:%M %p');?>
 - <?php echo smarty_modifier_date_format($_smarty_tpl->getVariable('monCloses')->value,'%l:%M %p');?>
<?php }?></a></li><li class=""><a class="nav-li" href="<?php echo $_smarty_tpl->getVariable('CompanyMapLink')->value;?>
" target="_blank"><?php if ($_smarty_tpl->getVariable('tueOpens')->value==''){?><i>Closed</i><?php }elseif($_smarty_tpl->getVariable('tueOpens')->value==0){?>Open 24 hours<?php }else{ ?><?php echo smarty_modifier_date_format($_smarty_tpl->getVariable('tueOpens')->value,'%l:%M %p');?>
 - <?php echo smarty_modifier_date_format($_smarty_tpl->getVariable('tueCloses')->value,'%l:%M %p');?>
<?php }?></a></li><li class=""><a class="nav-li" href="<?php echo $_smarty_tpl->getVariable('CompanyMapLink')->value;?>
" target="_blank"><?php if ($_smarty_tpl->getVariable('wedOpens')->value==''){?><i>Closed</i><?php }elseif($_smarty_tpl->getVariable('wedOpens')->value==0){?>Open 24 hours<?php }else{ ?><?php echo smarty_modifier_date_format($_smarty_tpl->getVariable('wedOpens')->value,'%l:%M %p');?>
 - <?php echo smarty_modifier_date_format($_smarty_tpl->getVariable('wedCloses')->value,'%l:%M %p');?>
<?php }?></a></li><li class=""><a class="nav-li" href="<?php echo $_smarty_tpl->getVariable('CompanyMapLink')->value;?>
" target="_blank"><?php if ($_smarty_tpl->getVariable('thuOpens')->value==''){?><i>Closed</i><?php }elseif($_smarty_tpl->getVariable('thuOpens')->value==0){?>Open 24 hours<?php }else{ ?><?php echo smarty_modifier_date_format($_smarty_tpl->getVariable('thuOpens')->value,'%l:%M %p');?>
 - <?php echo smarty_modifier_date_format($_smarty_tpl->getVariable('thuCloses')->value,'%l:%M %p');?>
<?php }?></a></li><li class=""><a class="nav-li" href="<?php echo $_smarty_tpl->getVariable('CompanyMapLink')->value;?>
" target="_blank"><?php if ($_smarty_tpl->getVariable('friOpens')->value==''){?><i>Closed</i><?php }elseif($_smarty_tpl->getVariable('friOpens')->value==0){?>Open 24 hours<?php }else{ ?><?php echo smarty_modifier_date_format($_smarty_tpl->getVariable('friOpens')->value,'%l:%M %p');?>
 - <?php echo smarty_modifier_date_format($_smarty_tpl->getVariable('friCloses')->value,'%l:%M %p');?>
<?php }?></a></li><li class=""><a class="nav-li" href="<?php echo $_smarty_tpl->getVariable('CompanyMapLink')->value;?>
" target="_blank"><?php if ($_smarty_tpl->getVariable('satOpens')->value==''){?><i>Closed</i><?php }elseif($_smarty_tpl->getVariable('satOpens')->value==0){?>Open 24 hours<?php }else{ ?><?php echo smarty_modifier_date_format($_smarty_tpl->getVariable('satOpens')->value,'%l:%M %p');?>
 - <?php echo smarty_modifier_date_format($_smarty_tpl->getVariable('satCloses')->value,'%l:%M %p');?>
<?php }?></a></li><li class=""><a class="nav-li" href="<?php echo $_smarty_tpl->getVariable('CompanyMapLink')->value;?>
" target="_blank"><?php if ($_smarty_tpl->getVariable('sunOpens')->value==''){?><i>Closed</i><?php }elseif($_smarty_tpl->getVariable('sunOpens')->value==0){?>Open 24 hours<?php }else{ ?><?php echo smarty_modifier_date_format($_smarty_tpl->getVariable('sunOpens')->value,'%l:%M %p');?>
 - <?php echo smarty_modifier_date_format($_smarty_tpl->getVariable('sunCloses')->value,'%l:%M %p');?>
<?php }?></a></li></ul></div></li><!-- /.hours --></ul><!-- /.nav --><!-- footer cta button --><p class="mb-40 mt-lg-35 mb-lg-0"><a class="btn btn-md btn-cta" href="#" title="call-to-action link">Call-to-action Button</a></p></div><!-- /.col --><!-- footer nav --><div class="col-12 col-md-6 col-lg-4"><h6 class="title w-100 font-600">Useful Links</h6><nav id="foot-2" itemscope="" itemtype="https://schema.org/SiteNavigationElement"><meta itemprop="name" content="Footer navigation" /><ul class="nav arrow-list flex-column mb-10 mb-lg-0"><li class="nav-item"><a class="nav-link" href="#" title="navigation link">About Us</a></li><li class="nav-item"><a class="nav-link" href="/contact/" title="navigation link">Contact Us</a></li><li class="nav-item"><a class="nav-link" href="#privacyModal" data-toggle="modal" title="navigation link">Privacy Policy</a></li><li class="nav-item"><a class="nav-link" href="/login/" title="navigation link" target="_blank">Login</a></li></ul><!-- /.nav --><!-- social icons --><div class="btn-group social mb-20 mt-lg-20 mb-lg-0" aria-label="social media icons" role="group"><?php if ($_smarty_tpl->getVariable('FacebookURL')->value!=''){?><a class="btn" href="<?php echo $_smarty_tpl->getVariable('FacebookURL')->value;?>
" title="facebook link" type="button" target="_blank" rel="noopener noreferrer"><i class="fab fa-facebook"></i></a><?php }?><?php if ($_smarty_tpl->getVariable('TwitterURL')->value!=''){?><a class="btn" href="<?php echo $_smarty_tpl->getVariable('TwitterURL')->value;?>
" title="twitter link" type="button" target="_blank" rel="noopener noreferrer"><i class="fab fa-twitter"></i></a><?php }?><?php if ($_smarty_tpl->getVariable('InstagramURL')->value!=''){?><a class="btn" href="<?php echo $_smarty_tpl->getVariable('InstagramURL')->value;?>
" title="instagram link" type="button" target="_blank" rel="noopener noreferrer"><i class="fab fa-instagram"></i></a><?php }?><?php if ($_smarty_tpl->getVariable('YouTubeURL')->value!=''){?><a class="btn" href="<?php echo $_smarty_tpl->getVariable('YouTubeURL')->value;?>
" title="youtube link" type="button" target="_blank" rel="noopener noreferrer"><i class="fab fa-youtube"></i></a><?php }?><?php if ($_smarty_tpl->getVariable('PinterestURL')->value!=''){?><a class="btn" href="<?php echo $_smarty_tpl->getVariable('PinterestURL')->value;?>
" title="pinterest link" type="button" target="_blank" rel="noopener noreferrer"><i class="fab fa-pinterest"></i></a><?php }?><?php if ($_smarty_tpl->getVariable('LinkedinURL')->value!=''){?><a class="btn" href="<?php echo $_smarty_tpl->getVariable('LinkedinURL')->value;?>
" title="linkedin link" type="button" target="_blank" rel="noopener noreferrer"><i class="fab fa-linkedin-in"></i></a><?php }?></div><!-- /.btn-group.social --></nav><!-- footer sign-up news --><form class="mb-40 mt-lg-25 mb-lg-0" title="<?php echo $_smarty_tpl->getVariable('FormName')->value;?>
" action="<?php echo $_smarty_tpl->getVariable('FormActionURL')->value;?>
" method="post" autocomplete="on"><div class="d-none"><input type="hidden" name="ReturnURL" value="<?php echo $_smarty_tpl->getVariable('FormReturnURL')->value;?>
" /><input type="hidden" name="CampaignID" value="<?php echo $_smarty_tpl->getVariable('FormCampaignID')->value;?>
" /><input type="hidden" name="DoRecaptcha" value="<?php echo $_smarty_tpl->getVariable('RecaptchaSecret')->value;?>
" /><input type="hidden" name="pagetype" value="<?php echo $_smarty_tpl->getVariable('pagetype')->value;?>
 footer" /><input type="hidden" name="pageurl" value="<?php echo $_smarty_tpl->getVariable('PageURL')->value;?>
" /></div><h6 class="title w-100 font-600">Sign up for our news!</h6><div class="input-group mb-15 mb-lg-n1"><div class="input-group-prepend"><span class="input-group-text">@</span></div><input class="form-control" type="email" name="<?php echo $_smarty_tpl->getVariable('FormEmail')->value;?>
" placeholder="Email address" required /></div><!-- /.input-group --><div class="g-recaptcha d-none" data-sitekey="<?php echo $_smarty_tpl->getVariable('RecaptchaKey')->value;?>
" data-theme="light"></div><button class="d-block btn btn-lg mx-auto tap-target-12" type="submit" name="<?php echo $_smarty_tpl->getVariable('FormSubmit')->value;?>
">Submit</button></form><!-- /form --></div><!-- /.col --><!-- footer blog post widget --><div class="col-12 col-lg-4"><h6 class="title w-100 font-600"><?php echo $_smarty_tpl->getVariable('sectionLists')->value[$_smarty_tpl->getVariable('FooterWidgetID')->value]['name'];?>
</h6><!-- blog post carousel | data-interval="5000" --><div id="postCarousel-2" class="carousel slide mb-50 mb-lg-30" data-ride="carousel"><!-- carousel indicators --><ol class="carousel-indicators bottom-n50 bottom-lg-n30 mb-0"><?php  $_smarty_tpl->tpl_vars['blogPostItem'] = new Smarty_Variable;
 $_from = $_smarty_tpl->getVariable('sectionLists')->value[$_smarty_tpl->getVariable('FooterWidgetID')->value][$_smarty_tpl->getVariable('FooterWidgetType')->value]; if (!is_array($_from) && !is_object($_from)) { settype($_from, 'array');}
 $_smarty_tpl->tpl_vars['blogPostItem']->index=-1;
if (count($_from) > 0){
    foreach ($_from as $_smarty_tpl->tpl_vars['blogPostItem']->key => $_smarty_tpl->tpl_vars['blogPostItem']->value){
 $_smarty_tpl->tpl_vars['blogPostItem']->index++;
 $_smarty_tpl->tpl_vars['blogPostItem']->first = $_smarty_tpl->tpl_vars['blogPostItem']->index === 0;
?><li class="<?php if ($_smarty_tpl->tpl_vars['blogPostItem']->first){?>active<?php }?>" data-target="#postCarousel-2" data-slide-to="<?php echo $_smarty_tpl->tpl_vars['blogPostItem']->index;?>
"></li><?php }} ?></ol><div class="carousel-inner"><!-- carousel item --><?php  $_smarty_tpl->tpl_vars['blogPostItem'] = new Smarty_Variable;
 $_from = $_smarty_tpl->getVariable('sectionLists')->value[$_smarty_tpl->getVariable('FooterWidgetID')->value][$_smarty_tpl->getVariable('FooterWidgetType')->value]; if (!is_array($_from) && !is_object($_from)) { settype($_from, 'array');}
 $_smarty_tpl->tpl_vars['blogPostItem']->index=-1;
if (count($_from) > 0){
    foreach ($_from as $_smarty_tpl->tpl_vars['blogPostItem']->key => $_smarty_tpl->tpl_vars['blogPostItem']->value){
 $_smarty_tpl->tpl_vars['blogPostItem']->index++;
 $_smarty_tpl->tpl_vars['blogPostItem']->first = $_smarty_tpl->tpl_vars['blogPostItem']->index === 0;
?><?php $_smarty_tpl->tpl_vars["postItemTitle"] = new Smarty_variable($_smarty_tpl->tpl_vars['blogPostItem']->value['FeedItemTitle'], null, null);?><?php $_smarty_tpl->tpl_vars["postItemURL"] = new Smarty_variable($_smarty_tpl->tpl_vars['blogPostItem']->value['FeedItemURL'], null, null);?><?php ob_start();?><?php echo $_smarty_tpl->getVariable('ImgPlaceholder')->value;?>
<?php $_tmp3=ob_get_clean();?><?php $_smarty_tpl->tpl_vars["postItemImage"] = new Smarty_variable(smarty_modifier_default($_smarty_tpl->tpl_vars['blogPostItem']->value['FeedImage'],$_tmp3), null, null);?><?php ob_start();?><?php echo $_smarty_tpl->tpl_vars['blogPostItem']->value['CreatedDate'];?>
<?php $_tmp4=ob_get_clean();?><?php $_smarty_tpl->tpl_vars["postItemDate"] = new Smarty_variable(smarty_modifier_default($_smarty_tpl->tpl_vars['blogPostItem']->value['FeedItem']['PostDate'],$_tmp4), null, null);?><?php ob_start();?><?php echo smarty_modifier_strip_tags($_smarty_tpl->tpl_vars['blogPostItem']->value['FeedItemDesc'],false);?>
<?php $_tmp5=ob_get_clean();?><?php $_smarty_tpl->tpl_vars["postItemDescription"] = new Smarty_variable(smarty_modifier_default(smarty_modifier_strip($_smarty_tpl->tpl_vars['blogPostItem']->value['FeedItem']['MetaDesc']),$_tmp5), null, null);?><div class="carousel-item<?php if ($_smarty_tpl->tpl_vars['blogPostItem']->first){?> active<?php }?>"><div class="card"><a class="position-relative d-block" href="<?php echo $_smarty_tpl->getVariable('postItemURL')->value;?>
" title="<?php echo $_smarty_tpl->getVariable('postItemTitle')->value;?>
"><img class="lazyload cover card-img-top h-200px h-sm-275px h-md-325px h-lg-175px h-xl-200px" src="/img/1px.png" data-src="<?php echo $_smarty_tpl->getVariable('postItemImage')->value;?>
" alt="<?php echo $_smarty_tpl->getVariable('postItemTitle')->value;?>
" /><div class="date rounded-3 rounded-bottom-0 rounded-top-left-0"><span class="day"><?php echo smarty_modifier_date_format($_smarty_tpl->getVariable('postItemDate')->value,'%d');?>
</span><span class="month"><?php echo smarty_modifier_date_format($_smarty_tpl->getVariable('postItemDate')->value,'%B');?>
</span></div></a><div class="card-body"><h6 class="card-title font-heading-md--13 font-heading-lg--14 font-heading-xl--13"><a class="d-block tap-target-12" href="<?php echo $_smarty_tpl->getVariable('postItemURL')->value;?>
" title="blog post link"><?php echo smarty_modifier_truncate($_smarty_tpl->getVariable('postItemTitle')->value,50);?>
</a></h6><p class="card-text d-lg-none font-body-md--2"><?php echo smarty_modifier_truncate($_smarty_tpl->getVariable('postItemDescription')->value,160);?>
</p><p class="card-text mb-0"><a class="d-block btn-link hover-arrow tap-target-15 font-600" href="<?php echo $_smarty_tpl->getVariable('postItemURL')->value;?>
" title="blog post link">Read More</a></p></div><!-- /.card-body --></div><!-- /.card --></div><!-- /.carousel-item --><?php }} ?></div><!-- /.carousel-inner --></div><!-- /.carousel --></div><!-- /.col --></div><!-- /.row --></div><!-- /.container --></section><!-- /#footer --><!-- footer-2 bottom --><section class="footer-bottom container-fluid py-20 px-0"><div class="container"><div class="row align-items-center"><!-- footer copyright --><div class="col-12<?php if ($_smarty_tpl->getVariable('HomePage')->value!=''){?> col-lg-9<?php }else{ ?><?php }?>"><ul class="nav flex-column flex-lg-row align-items-center<?php if ($_smarty_tpl->getVariable('HomePage')->value!=''){?> separator-lg-list bullet<?php }else{ ?> justify-content-lg-between<?php }?> mb-0 text-center text-lg-left"><li class="nav-item"><?php echo $_smarty_tpl->getVariable('CompanyName')->value;?>
 &copy; <?php echo smarty_modifier_date_format(time(),'%Y');?>
</li><li class="nav-item address"><a class="nav-link pt-0 p-lg-0" href="<?php echo $_smarty_tpl->getVariable('CompanyMapLink')->value;?>
" title="location map link" target="_blank"><?php echo $_smarty_tpl->getVariable('CompanyStreet')->value;?>
, <br class="<?php if ($_smarty_tpl->getVariable('HomePage')->value!=''){?>d-lg-none<?php }else{ ?>d-md-none<?php }?>" /><?php echo $_smarty_tpl->getVariable('CompanyCity')->value;?>
, <?php echo $_smarty_tpl->getVariable('CompanyState')->value;?>
 <?php echo $_smarty_tpl->getVariable('CompanyZip')->value;?>
</a></li></ul><!-- /.nav --></div><!-- /.col --><!-- footer links --><?php if ($_smarty_tpl->getVariable('HomePage')->value!=''){?><div class="col-12 col-lg-3"><ul class="nav flex-column flex-lg-row align-items-center justify-content-lg-end mb-0 text-center"><li class="nav-item powered transition">Powered by <a class="d-inline-block tap-target-12" href="<?php echo $_smarty_tpl->getVariable('OurCompanyURL')->value;?>
" title="<?php echo $_smarty_tpl->getVariable('OurCompanyName')->value;?>
" target="_blank"><img class="lazyload" src="/img/1px.png" data-src="<?php echo $_smarty_tpl->getVariable('OurCompanyLogo')->value;?>
" alt="<?php echo $_smarty_tpl->getVariable('OurCompanyName')->value;?>
 logo" /> <?php echo $_smarty_tpl->getVariable('OurCompanyName')->value;?>
</a></li></ul><!-- /.nav --></div><!-- /.col --><?php }?></div><!-- /.row --></div><!-- /.container --></section><!-- /#footer-bottom --></footer><!-- /main footer --></div><!-- /.tab-pane --><!-- Tab Pane - Footer style-3 --><div class="tab-pane fade" id="footer_tab_3" aria-labelledby="footer-tab-3" role="tabpanel">					<!--== Begin Footer (style-3) ==--><footer class=""><!-- footer - footer-3 --><section class="footer footer-3 container-fluid py-40 px-0 pt-lg-60 pb-lg-50 footer-dark"><div class="container"><div class="row"><!-- footer (about) --><div class="col-12 col-md-4 mb-40"><h6 class="title w-100 font-600">Our Mission</h6><div class="about"><p class="">Pharetra convallis posuere morbi leo urna molestie. Quis hendrerit dolor magna eget est lorem ipsum dolor. Et pharetra pharetra massa massa ultricies mi quis.</p><p class="">Sed adipiscing diam donec adipiscing tristique risus nec. Vel pharetra vel turpis nunc eget lorem dolor sed viverra. Rhoncus dolor purus non enim. Ut placerat orci nulla pellentesque dignissim enim.</p></div><!-- footer cta button --><p class="mb-0"><a class="btn btn-md btn-cta" href="#" title="call-to-action link">Call-to-action Button</a></p></div><!-- /.col --><!-- footer nav (links) --><div class="col-12 col-md-4"><h6 class="title w-100 font-600">Useful Links</h6><nav id="foot-3" itemscope="" itemtype="https://schema.org/SiteNavigationElement"><meta itemprop="name" content="Footer navigation" /><ul class="nav arrow-list flex-column mb-10 mb-lg-40"><li class="nav-item"><a class="nav-link" href="#" title="navigation link">About Us</a></li><li class="nav-item"><a class="nav-link" href="/contact/" title="navigation link">Contact Us</a></li><li class="nav-item"><a class="nav-link" href="#privacyModal" data-toggle="modal" title="navigation link">Privacy Policy</a></li><li class="nav-item"><a class="nav-link" href="/login/" title="navigation link" target="_blank">Login</a></li></ul><!-- /.nav --></nav><!-- footer sign-up news --><form class="mb-40 mt-lg-n15 mb-lg-30" name="<?php echo $_smarty_tpl->getVariable('FormName')->value;?>
" action="<?php echo $_smarty_tpl->getVariable('FormActionURL')->value;?>
" method="post" autocomplete="on"><div class="d-none"><input type="hidden" name="ReturnURL" value="<?php echo $_smarty_tpl->getVariable('FormReturnURL')->value;?>
" /><input type="hidden" name="CampaignID" value="<?php echo $_smarty_tpl->getVariable('FormCampaignID')->value;?>
" /><input type="hidden" name="DoRecaptcha" value="<?php echo $_smarty_tpl->getVariable('RecaptchaSecret')->value;?>
" /><input type="hidden" name="pagetype" value="<?php echo $_smarty_tpl->getVariable('pagetype')->value;?>
 footer" /><input type="hidden" name="pageurl" value="<?php echo $_smarty_tpl->getVariable('PageURL')->value;?>
" /></div><h6 class="title w-100 font-600">Sign up for our news!</h6><div class="input-group mb-15 mb-lg-n1"><div class="input-group-prepend"><span class="input-group-text">@</span></div><input class="form-control" type="email" name="<?php echo $_smarty_tpl->getVariable('FormEmail')->value;?>
" placeholder="Email address" required /></div><!-- /.input-group --><div class="g-recaptcha d-none" data-sitekey="<?php echo $_smarty_tpl->getVariable('RecaptchaKey')->value;?>
" data-theme="light"></div><button class="d-block btn btn-lg mx-auto tap-target-12" type="submit" name="<?php echo $_smarty_tpl->getVariable('FormSubmit')->value;?>
">Submit</button></form><!-- /form --></div><!-- /.col --><!-- footer contact --><div class="col-12 col-md-4"><h6 class="title w-100 font-600">Get in Touch</h6><ul class="nav icon-list flex-column mb-10 mb-lg-30"><li class="nav-item logo"><a class="d-block ml-n3 mb-30 mb-lg-20 mb-xl-25" href="/" title="<?php echo $_smarty_tpl->getVariable('CompanyName')->value;?>
 home page"><img class="logo-light lazyload w-50 w-sm-175px w-lg-60 h-auto" src="/img/1px.png" data-src="<?php echo $_smarty_tpl->getVariable('BannerLogoWhite')->value;?>
" alt="<?php echo $_smarty_tpl->getVariable('CompanyName')->value;?>
 logo" /><img class="logo-color lazyload w-50 w-sm-175px w-lg-60 h-auto" src="/img/1px.png" data-src="<?php echo $_smarty_tpl->getVariable('BannerLogoColor')->value;?>
" alt="<?php echo $_smarty_tpl->getVariable('CompanyName')->value;?>
 logo" /></a></li><li class="nav-item phone">Phone<a class="nav-link" href="tel:<?php echo $_smarty_tpl->getVariable('CompanyPhoneLink')->value;?>
" title="phone link"><?php echo $_smarty_tpl->getVariable('CompanyPhone')->value;?>
</a></li><li class="nav-item email">Email<a class="nav-link" href="#contactModal" data-toggle="modal" title="contact link"><i class="far fa-at"></i>Contact</a></li><li class="nav-item address">Address<a class="nav-link" href="<?php echo $_smarty_tpl->getVariable('CompanyMapLink')->value;?>
" title="location map link" target="_blank"><?php echo $_smarty_tpl->getVariable('CompanyStreet')->value;?>
 <br class="" /><?php echo $_smarty_tpl->getVariable('CompanyCity')->value;?>
, <?php echo $_smarty_tpl->getVariable('CompanyState')->value;?>
 <?php echo $_smarty_tpl->getVariable('CompanyZip')->value;?>
</a></li><li class="nav-item hours mb-30 mb-lg-0" data-toggle="collapse" data-target="#hoursRow" aria-expanded="false" aria-controls="hoursRow">Hours <i class="click">(click to view)</i><div class="collapse row gutters-0" id="hoursRow"><ul class="col-3-half col-lg-4-half li-none ml-0"><li class="nav-li">Monday:</li><li class="nav-li">Tuesday:</li><li class="nav-li">Wednesday:</li><li class="nav-li">Thursday:</li><li class="nav-li">Friday:</li><li class="nav-li">Saturday:</li><li class="nav-li">Sunday:</li></ul><ul class="col-8-half col-lg-7-half li-none ml-0"><li class=""><a class="nav-li" href="<?php echo $_smarty_tpl->getVariable('CompanyMapLink')->value;?>
" target="_blank"><?php if ($_smarty_tpl->getVariable('monOpens')->value==''){?><i>Closed</i><?php }elseif($_smarty_tpl->getVariable('monOpens')->value==0){?>Open 24 hours<?php }else{ ?><?php echo smarty_modifier_date_format($_smarty_tpl->getVariable('monOpens')->value,'%l:%M %p');?>
 - <?php echo smarty_modifier_date_format($_smarty_tpl->getVariable('monCloses')->value,'%l:%M %p');?>
<?php }?></a></li><li class=""><a class="nav-li" href="<?php echo $_smarty_tpl->getVariable('CompanyMapLink')->value;?>
" target="_blank"><?php if ($_smarty_tpl->getVariable('tueOpens')->value==''){?><i>Closed</i><?php }elseif($_smarty_tpl->getVariable('tueOpens')->value==0){?>Open 24 hours<?php }else{ ?><?php echo smarty_modifier_date_format($_smarty_tpl->getVariable('tueOpens')->value,'%l:%M %p');?>
 - <?php echo smarty_modifier_date_format($_smarty_tpl->getVariable('tueCloses')->value,'%l:%M %p');?>
<?php }?></a></li><li class=""><a class="nav-li" href="<?php echo $_smarty_tpl->getVariable('CompanyMapLink')->value;?>
" target="_blank"><?php if ($_smarty_tpl->getVariable('wedOpens')->value==''){?><i>Closed</i><?php }elseif($_smarty_tpl->getVariable('wedOpens')->value==0){?>Open 24 hours<?php }else{ ?><?php echo smarty_modifier_date_format($_smarty_tpl->getVariable('wedOpens')->value,'%l:%M %p');?>
 - <?php echo smarty_modifier_date_format($_smarty_tpl->getVariable('wedCloses')->value,'%l:%M %p');?>
<?php }?></a></li><li class=""><a class="nav-li" href="<?php echo $_smarty_tpl->getVariable('CompanyMapLink')->value;?>
" target="_blank"><?php if ($_smarty_tpl->getVariable('thuOpens')->value==''){?><i>Closed</i><?php }elseif($_smarty_tpl->getVariable('thuOpens')->value==0){?>Open 24 hours<?php }else{ ?><?php echo smarty_modifier_date_format($_smarty_tpl->getVariable('thuOpens')->value,'%l:%M %p');?>
 - <?php echo smarty_modifier_date_format($_smarty_tpl->getVariable('thuCloses')->value,'%l:%M %p');?>
<?php }?></a></li><li class=""><a class="nav-li" href="<?php echo $_smarty_tpl->getVariable('CompanyMapLink')->value;?>
" target="_blank"><?php if ($_smarty_tpl->getVariable('friOpens')->value==''){?><i>Closed</i><?php }elseif($_smarty_tpl->getVariable('friOpens')->value==0){?>Open 24 hours<?php }else{ ?><?php echo smarty_modifier_date_format($_smarty_tpl->getVariable('friOpens')->value,'%l:%M %p');?>
 - <?php echo smarty_modifier_date_format($_smarty_tpl->getVariable('friCloses')->value,'%l:%M %p');?>
<?php }?></a></li><li class=""><a class="nav-li" href="<?php echo $_smarty_tpl->getVariable('CompanyMapLink')->value;?>
" target="_blank"><?php if ($_smarty_tpl->getVariable('satOpens')->value==''){?><i>Closed</i><?php }elseif($_smarty_tpl->getVariable('satOpens')->value==0){?>Open 24 hours<?php }else{ ?><?php echo smarty_modifier_date_format($_smarty_tpl->getVariable('satOpens')->value,'%l:%M %p');?>
 - <?php echo smarty_modifier_date_format($_smarty_tpl->getVariable('satCloses')->value,'%l:%M %p');?>
<?php }?></a></li><li class=""><a class="nav-li" href="<?php echo $_smarty_tpl->getVariable('CompanyMapLink')->value;?>
" target="_blank"><?php if ($_smarty_tpl->getVariable('sunOpens')->value==''){?><i>Closed</i><?php }elseif($_smarty_tpl->getVariable('sunOpens')->value==0){?>Open 24 hours<?php }else{ ?><?php echo smarty_modifier_date_format($_smarty_tpl->getVariable('sunOpens')->value,'%l:%M %p');?>
 - <?php echo smarty_modifier_date_format($_smarty_tpl->getVariable('sunCloses')->value,'%l:%M %p');?>
<?php }?></a></li></ul></div></li><!-- /.hours --></ul><!-- /.nav --><!-- social icons --><div class="btn-group social mb-30 mb-lg-40" aria-label="social media icons" role="group"><?php if ($_smarty_tpl->getVariable('FacebookURL')->value!=''){?><a class="btn" href="<?php echo $_smarty_tpl->getVariable('FacebookURL')->value;?>
" title="facebook link" type="button" target="_blank" rel="noopener noreferrer"><i class="fab fa-facebook"></i></a><?php }?><?php if ($_smarty_tpl->getVariable('TwitterURL')->value!=''){?><a class="btn" href="<?php echo $_smarty_tpl->getVariable('TwitterURL')->value;?>
" title="twitter link" type="button" target="_blank" rel="noopener noreferrer"><i class="fab fa-twitter"></i></a><?php }?><?php if ($_smarty_tpl->getVariable('InstagramURL')->value!=''){?><a class="btn" href="<?php echo $_smarty_tpl->getVariable('InstagramURL')->value;?>
" title="instagram link" type="button" target="_blank" rel="noopener noreferrer"><i class="fab fa-instagram"></i></a><?php }?><?php if ($_smarty_tpl->getVariable('YouTubeURL')->value!=''){?><a class="btn" href="<?php echo $_smarty_tpl->getVariable('YouTubeURL')->value;?>
" title="youtube link" type="button" target="_blank" rel="noopener noreferrer"><i class="fab fa-youtube"></i></a><?php }?><?php if ($_smarty_tpl->getVariable('PinterestURL')->value!=''){?><a class="btn" href="<?php echo $_smarty_tpl->getVariable('PinterestURL')->value;?>
" title="pinterest link" type="button" target="_blank" rel="noopener noreferrer"><i class="fab fa-pinterest"></i></a><?php }?><?php if ($_smarty_tpl->getVariable('LinkedinURL')->value!=''){?><a class="btn" href="<?php echo $_smarty_tpl->getVariable('LinkedinURL')->value;?>
" title="linkedin link" type="button" target="_blank" rel="noopener noreferrer"><i class="fab fa-linkedin-in"></i></a><?php }?></div><!-- /.btn-group.social --></div><!-- /.col --><!-- footer blog post widget --><div class="col-12 offset-lg-1 col-lg-10 offset-xl-2 col-xl-8"><h6 class="title w-100 font-600"><?php echo $_smarty_tpl->getVariable('sectionLists')->value[$_smarty_tpl->getVariable('FooterWidgetID')->value]['name'];?>
</h6><!-- blog post carousel | data-interval="5000" --><div id="postCarousel-3" class="carousel slide mb-50 mb-lg-30" data-ride="carousel"><!-- carousel indicators --><ol class="carousel-indicators bottom-n50 bottom-lg-n30 mb-0"><?php  $_smarty_tpl->tpl_vars['blogPostItem'] = new Smarty_Variable;
 $_from = $_smarty_tpl->getVariable('sectionLists')->value[$_smarty_tpl->getVariable('FooterWidgetID')->value][$_smarty_tpl->getVariable('FooterWidgetType')->value]; if (!is_array($_from) && !is_object($_from)) { settype($_from, 'array');}
 $_smarty_tpl->tpl_vars['blogPostItem']->index=-1;
if (count($_from) > 0){
    foreach ($_from as $_smarty_tpl->tpl_vars['blogPostItem']->key => $_smarty_tpl->tpl_vars['blogPostItem']->value){
 $_smarty_tpl->tpl_vars['blogPostItem']->index++;
 $_smarty_tpl->tpl_vars['blogPostItem']->first = $_smarty_tpl->tpl_vars['blogPostItem']->index === 0;
?><li class="<?php if ($_smarty_tpl->tpl_vars['blogPostItem']->first){?>active<?php }?>" data-target="#postCarousel-3" data-slide-to="<?php echo $_smarty_tpl->tpl_vars['blogPostItem']->index;?>
"></li><?php }} ?></ol><div class="carousel-inner"><!-- carousel item --><?php  $_smarty_tpl->tpl_vars['blogPostItem'] = new Smarty_Variable;
 $_from = $_smarty_tpl->getVariable('sectionLists')->value[$_smarty_tpl->getVariable('FooterWidgetID')->value][$_smarty_tpl->getVariable('FooterWidgetType')->value]; if (!is_array($_from) && !is_object($_from)) { settype($_from, 'array');}
 $_smarty_tpl->tpl_vars['blogPostItem']->index=-1;
if (count($_from) > 0){
    foreach ($_from as $_smarty_tpl->tpl_vars['blogPostItem']->key => $_smarty_tpl->tpl_vars['blogPostItem']->value){
 $_smarty_tpl->tpl_vars['blogPostItem']->index++;
 $_smarty_tpl->tpl_vars['blogPostItem']->first = $_smarty_tpl->tpl_vars['blogPostItem']->index === 0;
?><?php $_smarty_tpl->tpl_vars["postItemTitle"] = new Smarty_variable($_smarty_tpl->tpl_vars['blogPostItem']->value['FeedItemTitle'], null, null);?><?php $_smarty_tpl->tpl_vars["postItemURL"] = new Smarty_variable($_smarty_tpl->tpl_vars['blogPostItem']->value['FeedItemURL'], null, null);?><?php ob_start();?><?php echo $_smarty_tpl->getVariable('ImgPlaceholder')->value;?>
<?php $_tmp6=ob_get_clean();?><?php $_smarty_tpl->tpl_vars["postItemImage"] = new Smarty_variable(smarty_modifier_default($_smarty_tpl->tpl_vars['blogPostItem']->value['FeedImage'],$_tmp6), null, null);?><?php ob_start();?><?php echo $_smarty_tpl->tpl_vars['blogPostItem']->value['CreatedDate'];?>
<?php $_tmp7=ob_get_clean();?><?php $_smarty_tpl->tpl_vars["postItemDate"] = new Smarty_variable(smarty_modifier_default($_smarty_tpl->tpl_vars['blogPostItem']->value['FeedItem']['PostDate'],$_tmp7), null, null);?><?php ob_start();?><?php echo smarty_modifier_strip_tags($_smarty_tpl->tpl_vars['blogPostItem']->value['FeedItemDesc'],false);?>
<?php $_tmp8=ob_get_clean();?><?php $_smarty_tpl->tpl_vars["postItemDescription"] = new Smarty_variable(smarty_modifier_default(smarty_modifier_strip($_smarty_tpl->tpl_vars['blogPostItem']->value['FeedItem']['MetaDesc']),$_tmp8), null, null);?><div class="carousel-item<?php if ($_smarty_tpl->tpl_vars['blogPostItem']->first){?> active<?php }?>"><div class="card"><div class="row gutters-0"><div class="col-12 col-md-4"><a class="position-relative d-block h-md-100" href="<?php echo $_smarty_tpl->getVariable('postItemURL')->value;?>
" title="<?php echo $_smarty_tpl->getVariable('postItemTitle')->value;?>
"><img class="lazyload cover-full h-200px h-sm-275px h-md-100 h-lg-150px h-xl-200px rounded-top rounded-md-top-right-0" src="/img/1px.png" data-src="<?php echo $_smarty_tpl->getVariable('postItemImage')->value;?>
"alt="<?php echo $_smarty_tpl->getVariable('postItemTitle')->value;?>
" /><div class="date bottom-md-n1 left-md-n1 rounded-top rounded-top-left-0 border-md-top border-md-right"><span class="day"><?php echo smarty_modifier_date_format($_smarty_tpl->getVariable('postItemDate')->value,'%d');?>
</span><span class="month"><?php echo smarty_modifier_date_format($_smarty_tpl->getVariable('postItemDate')->value,'%B');?>
</span></div></a></div><!-- /.col --><div class="col-12 col-md-8 align-self-center"><div class="card-body"><h6 class="card-title font-heading-md--14 font-heading-lg--13 font-heading-xl--12"><a class="d-block tap-target-12" href="<?php echo $_smarty_tpl->getVariable('postItemURL')->value;?>
" title="blog post link"><?php echo smarty_modifier_truncate($_smarty_tpl->getVariable('postItemTitle')->value,50);?>
</a></h6><p class="d-xl-none card-text font-body-md--2 font-body-lg--1 font-body-xl-0 mb-md-10"><?php echo smarty_modifier_truncate($_smarty_tpl->getVariable('postItemDescription')->value,130,'..',false);?>
</p><p class="d-none d-xl-block card-text font-body-xl-0 mb-md-10"><?php echo smarty_modifier_truncate($_smarty_tpl->getVariable('postItemDescription')->value,160,'..',false);?>
</p><p class="card-text mb-0"><a class="d-block btn-link hover-arrow tap-target-15 font-600" href="<?php echo $_smarty_tpl->getVariable('postItemURL')->value;?>
" title="blog post link">Read More</a></p></div><!-- /.card-body --></div><!-- /.col --></div><!-- /.row --></div><!-- /.card --></div><!-- /.carousel-item --><?php }} ?></div><!-- /.carousel-inner --></div><!-- /.carousel --></div><!-- /.col --></div><!-- /.row --></div><!-- /.container --></section><!-- /#footer --><!-- footer-3 bottom --><section class="footer-bottom container-fluid py-20 px-0"><div class="container"><div class="row align-items-center"><!-- footer links --><div class="col-12 col-lg-6 mb-8 mb-lg-0"><ul class="nav flex-row align-items-center separator-list justify-content-center justify-content-lg-start"><li class="nav-item"><a class="nav-link" href="#" title="navigation link">Site Link 1</a></li><li class="nav-item"><a class="nav-link" href="#" title="navigation link">Site Link 2</a></li><li class="nav-item"><a class="nav-link" href="#" title="navigation link">Site Link 3</a></li></ul><!-- /.nav --></div><!-- /.col --><!-- footer copyright --><div class="col-12 col-lg-6 text-center"><ul class="nav flex-column flex-md-row align-items-center separator-md-list justify-content-center justify-content-lg-end"><li class="nav-item"><?php echo $_smarty_tpl->getVariable('CompanyName')->value;?>
 &copy; <?php echo smarty_modifier_date_format(time(),'%Y');?>
</li><?php if ($_smarty_tpl->getVariable('HomePage')->value!=''){?><li class="nav-item powered transition">Powered by <a class="d-inline-block tap-target-12" href="<?php echo $_smarty_tpl->getVariable('OurCompanyURL')->value;?>
" title="<?php echo $_smarty_tpl->getVariable('OurCompanyName')->value;?>
" target="_blank"><img class="lazyload" src="/img/1px.png" data-src="<?php echo $_smarty_tpl->getVariable('OurCompanyLogo')->value;?>
" alt="<?php echo $_smarty_tpl->getVariable('OurCompanyName')->value;?>
 logo" /> <?php echo $_smarty_tpl->getVariable('OurCompanyName')->value;?>
</a></li><?php }else{ ?><li class="nav-item">All Rights Reserved</li><?php }?></ul><!-- /.nav --></div><!-- /.col --></div><!-- /.row --></div><!-- /.container --></section><!-- /#footer-bottom --></footer><!-- /main footer --></div><!-- /.tab-pane --><!-- Tab Pane - Footer style-4 --><div class="tab-pane fade" id="footer_tab_4" aria-labelledby="footer-tab-4" role="tabpanel">					<!--== Begin Footer (style-4) ==--><footer class=""><!-- footer - footer-4 --><section class="footer footer-4 container-fluid py-40 px-0 pt-lg-60 pb-lg-50 footer-dark"><div class="container"><div class="row"><!-- footer blog post widget --><div class="col-12 mb-20 mb-sm-35"><h6 class="title w-100 mb-sm-15 font-600"><?php echo $_smarty_tpl->getVariable('sectionLists')->value[$_smarty_tpl->getVariable('FooterWidgetID')->value]['name'];?>
</h6><!-- begin widget --><div class="card-deck flex-column flex-lg-row"><?php  $_smarty_tpl->tpl_vars['blogPostItem'] = new Smarty_Variable;
 $_from = $_smarty_tpl->getVariable('sectionLists')->value[$_smarty_tpl->getVariable('FooterWidgetID')->value][smarty_modifier_cat(smarty_modifier_substring($_smarty_tpl->getVariable('FooterWidgetType')->value,0,17),'Three')]; if (!is_array($_from) && !is_object($_from)) { settype($_from, 'array');}
 $_smarty_tpl->tpl_vars['blogPostItem']->index=-1;
if (count($_from) > 0){
    foreach ($_from as $_smarty_tpl->tpl_vars['blogPostItem']->key => $_smarty_tpl->tpl_vars['blogPostItem']->value){
 $_smarty_tpl->tpl_vars['blogPostItem']->index++;
 $_smarty_tpl->tpl_vars['blogPostItem']->first = $_smarty_tpl->tpl_vars['blogPostItem']->index === 0;
?><?php $_smarty_tpl->tpl_vars["postItemTitle"] = new Smarty_variable($_smarty_tpl->tpl_vars['blogPostItem']->value['FeedItemTitle'], null, null);?><?php $_smarty_tpl->tpl_vars["postItemURL"] = new Smarty_variable($_smarty_tpl->tpl_vars['blogPostItem']->value['FeedItemURL'], null, null);?><?php ob_start();?><?php echo $_smarty_tpl->getVariable('ImgPlaceholder')->value;?>
<?php $_tmp9=ob_get_clean();?><?php $_smarty_tpl->tpl_vars["postItemImage"] = new Smarty_variable(smarty_modifier_default($_smarty_tpl->tpl_vars['blogPostItem']->value['FeedImage'],$_tmp9), null, null);?><div class="card mt-sm-15"><div class="row gutters-0"><div class="col-4 col-lg-12"><a class="position-relative d-block h-100" href="<?php echo $_smarty_tpl->getVariable('postItemURL')->value;?>
" title="<?php echo $_smarty_tpl->getVariable('postItemTitle')->value;?>
"><img class="lazyload cover-full rounded-left h-100 h-sm-100px h-md-125px h-lg-150px h-xl-175px rounded-lg-top rounded-lg-bottom-left-0" src="/img/1px.png" data-src="<?php echo $_smarty_tpl->getVariable('postItemImage')->value;?>
" alt="<?php echo $_smarty_tpl->getVariable('postItemTitle')->value;?>
" /></a></div><!-- /.col --><div class="col-8 col-lg-12 align-self-center"><div class="card-body"><h6 class="card-title mb-0 font-heading--15 font-heading-md--14 text-lg-center"><a class="d-block tap-target-12" href="<?php echo $_smarty_tpl->getVariable('postItemURL')->value;?>
" title="blog post link"><?php echo smarty_modifier_truncate($_smarty_tpl->getVariable('postItemTitle')->value,50);?>
</a></h6></div><!-- /.card-body --></div><!-- /.col --></div><!-- /.row --></div><!-- /.card --><?php }} ?></div><!-- /.card-deck --></div><!-- /.col --><!-- footer contact --><div class="col-12 col-md-4"><h6 class="title w-100 font-600">Get in Touch</h6><ul class="nav icon-list flex-column mb-10 mb-lg-0"><li class="nav-item logo"><a class="d-block ml-n3 mb-30 mb-lg-20 mb-xl-25" href="/" title="<?php echo $_smarty_tpl->getVariable('CompanyName')->value;?>
 home page"><img class="logo-light lazyload w-50 w-sm-175px w-lg-60 h-auto" src="/img/1px.png" data-src="<?php echo $_smarty_tpl->getVariable('BannerLogoWhite')->value;?>
" alt="<?php echo $_smarty_tpl->getVariable('CompanyName')->value;?>
 logo" /><img class="logo-color lazyload w-50 w-sm-175px w-lg-60 h-auto" src="/img/1px.png" data-src="<?php echo $_smarty_tpl->getVariable('BannerLogoColor')->value;?>
" alt="<?php echo $_smarty_tpl->getVariable('CompanyName')->value;?>
 logo" /></a></li><li class="nav-item phone">Phone<a class="nav-link" href="tel:<?php echo $_smarty_tpl->getVariable('CompanyPhoneLink')->value;?>
" title="phone link"><?php echo $_smarty_tpl->getVariable('CompanyPhone')->value;?>
</a></li><li class="nav-item email">Email<a class="nav-link" href="#contactModal" data-toggle="modal" title="contact link"><i class="far fa-at"></i>Contact</a></li><li class="nav-item hours mb-30 mb-lg-0" data-toggle="collapse" data-target="#hoursRow" aria-expanded="false" aria-controls="hoursRow">Hours <i class="click">(click to view)</i><div class="collapse row gutters-0" id="hoursRow"><ul class="col-3-half col-lg-4-half li-none ml-0"><li class="nav-li">Monday:</li><li class="nav-li">Tuesday:</li><li class="nav-li">Wednesday:</li><li class="nav-li">Thursday:</li><li class="nav-li">Friday:</li><li class="nav-li">Saturday:</li><li class="nav-li">Sunday:</li></ul><ul class="col-8-half col-lg-7-half li-none ml-0"><li class=""><a class="nav-li" href="<?php echo $_smarty_tpl->getVariable('CompanyMapLink')->value;?>
" target="_blank"><?php if ($_smarty_tpl->getVariable('monOpens')->value==''){?><i>Closed</i><?php }elseif($_smarty_tpl->getVariable('monOpens')->value==0){?>Open 24 hours<?php }else{ ?><?php echo smarty_modifier_date_format($_smarty_tpl->getVariable('monOpens')->value,'%l:%M %p');?>
 - <?php echo smarty_modifier_date_format($_smarty_tpl->getVariable('monCloses')->value,'%l:%M %p');?>
<?php }?></a></li><li class=""><a class="nav-li" href="<?php echo $_smarty_tpl->getVariable('CompanyMapLink')->value;?>
" target="_blank"><?php if ($_smarty_tpl->getVariable('tueOpens')->value==''){?><i>Closed</i><?php }elseif($_smarty_tpl->getVariable('tueOpens')->value==0){?>Open 24 hours<?php }else{ ?><?php echo smarty_modifier_date_format($_smarty_tpl->getVariable('tueOpens')->value,'%l:%M %p');?>
 - <?php echo smarty_modifier_date_format($_smarty_tpl->getVariable('tueCloses')->value,'%l:%M %p');?>
<?php }?></a></li><li class=""><a class="nav-li" href="<?php echo $_smarty_tpl->getVariable('CompanyMapLink')->value;?>
" target="_blank"><?php if ($_smarty_tpl->getVariable('wedOpens')->value==''){?><i>Closed</i><?php }elseif($_smarty_tpl->getVariable('wedOpens')->value==0){?>Open 24 hours<?php }else{ ?><?php echo smarty_modifier_date_format($_smarty_tpl->getVariable('wedOpens')->value,'%l:%M %p');?>
 - <?php echo smarty_modifier_date_format($_smarty_tpl->getVariable('wedCloses')->value,'%l:%M %p');?>
<?php }?></a></li><li class=""><a class="nav-li" href="<?php echo $_smarty_tpl->getVariable('CompanyMapLink')->value;?>
" target="_blank"><?php if ($_smarty_tpl->getVariable('thuOpens')->value==''){?><i>Closed</i><?php }elseif($_smarty_tpl->getVariable('thuOpens')->value==0){?>Open 24 hours<?php }else{ ?><?php echo smarty_modifier_date_format($_smarty_tpl->getVariable('thuOpens')->value,'%l:%M %p');?>
 - <?php echo smarty_modifier_date_format($_smarty_tpl->getVariable('thuCloses')->value,'%l:%M %p');?>
<?php }?></a></li><li class=""><a class="nav-li" href="<?php echo $_smarty_tpl->getVariable('CompanyMapLink')->value;?>
" target="_blank"><?php if ($_smarty_tpl->getVariable('friOpens')->value==''){?><i>Closed</i><?php }elseif($_smarty_tpl->getVariable('friOpens')->value==0){?>Open 24 hours<?php }else{ ?><?php echo smarty_modifier_date_format($_smarty_tpl->getVariable('friOpens')->value,'%l:%M %p');?>
 - <?php echo smarty_modifier_date_format($_smarty_tpl->getVariable('friCloses')->value,'%l:%M %p');?>
<?php }?></a></li><li class=""><a class="nav-li" href="<?php echo $_smarty_tpl->getVariable('CompanyMapLink')->value;?>
" target="_blank"><?php if ($_smarty_tpl->getVariable('satOpens')->value==''){?><i>Closed</i><?php }elseif($_smarty_tpl->getVariable('satOpens')->value==0){?>Open 24 hours<?php }else{ ?><?php echo smarty_modifier_date_format($_smarty_tpl->getVariable('satOpens')->value,'%l:%M %p');?>
 - <?php echo smarty_modifier_date_format($_smarty_tpl->getVariable('satCloses')->value,'%l:%M %p');?>
<?php }?></a></li><li class=""><a class="nav-li" href="<?php echo $_smarty_tpl->getVariable('CompanyMapLink')->value;?>
" target="_blank"><?php if ($_smarty_tpl->getVariable('sunOpens')->value==''){?><i>Closed</i><?php }elseif($_smarty_tpl->getVariable('sunOpens')->value==0){?>Open 24 hours<?php }else{ ?><?php echo smarty_modifier_date_format($_smarty_tpl->getVariable('sunOpens')->value,'%l:%M %p');?>
 - <?php echo smarty_modifier_date_format($_smarty_tpl->getVariable('sunCloses')->value,'%l:%M %p');?>
<?php }?></a></li></ul></div></li><!-- /.hours --></ul><!-- /.nav --></div><!-- /.col --><!-- footer nav (links) --><div class="col-12 col-md-4"><h6 class="title w-100 font-600">Useful Links</h6><nav id="foot-4a" itemscope="" itemtype="https://schema.org/SiteNavigationElement"><meta itemprop="name" content="Footer links navigation" /><ul class="nav arrow-list flex-column mb-10 mb-lg-0"><li class="nav-item"><a class="nav-link" href="#" title="navigation link">About Us</a></li><li class="nav-item"><a class="nav-link" href="/contact/" title="navigation link">Contact Us</a></li><li class="nav-item"><a class="nav-link" href="#privacyModal" data-toggle="modal" title="navigation link">Privacy Policy</a></li><li class="nav-item"><a class="nav-link" href="/login/" title="navigation link" target="_blank">Login</a></li></ul><!-- /.nav --></nav></div><!-- /.col --><!-- footer nav (feeds) --><div class="col-12 col-md-4"><h6 class="title w-100 font-600">Blog Categories</h6><nav id="foot-4b" itemscope="" itemtype="https://schema.org/SiteNavigationElement"><meta itemprop="name" content="Footer categories navigation" /><ul class="nav arrow-list flex-column mb-10 mb-lg-0"><?php  $_smarty_tpl->tpl_vars['feedSubnav'] = new Smarty_Variable;
 $_from = array_slice($_smarty_tpl->getVariable('sectionLists')->value,0,6); if (!is_array($_from) && !is_object($_from)) { settype($_from, 'array');}
if (count($_from) > 0){
    foreach ($_from as $_smarty_tpl->tpl_vars['feedSubnav']->key => $_smarty_tpl->tpl_vars['feedSubnav']->value){
?><?php if (($_smarty_tpl->tpl_vars['feedSubnav']->value['id']!=3)&&$_smarty_tpl->tpl_vars['feedSubnav']->value['id']!=$_smarty_tpl->getVariable('currentID')->value){?><li class="nav-item"><a class="nav-link" href="/Feed/<?php echo $_smarty_tpl->tpl_vars['feedSubnav']->value['url'];?>
/" title="blog link"><?php echo $_smarty_tpl->tpl_vars['feedSubnav']->value['name'];?>
</a></li><?php }?><?php }} ?></ul><!-- /.nav --></nav></div><!-- /.col --></div><!-- /.row --></div><!-- /.container --></section><!-- /#footer --><!-- footer-4 bottom --><section class="footer-bottom container-fluid py-20 px-0"><div class="container"><div class="row align-items-center"><!-- footer social/address --><div class="col-12 text-center mb-lg-8"><!-- social icons --><div class="btn-group social float-lg-left mb-8 mb-lg-0" aria-label="social media icons" role="group"><?php if ($_smarty_tpl->getVariable('FacebookURL')->value!=''){?><a class="btn" href="<?php echo $_smarty_tpl->getVariable('FacebookURL')->value;?>
" title="facebook link" type="button" target="_blank" rel="noopener noreferrer"><i class="fab fa-facebook"></i></a><?php }?><?php if ($_smarty_tpl->getVariable('TwitterURL')->value!=''){?><a class="btn" href="<?php echo $_smarty_tpl->getVariable('TwitterURL')->value;?>
" title="twitter link" type="button" target="_blank" rel="noopener noreferrer"><i class="fab fa-twitter"></i></a><?php }?><?php if ($_smarty_tpl->getVariable('InstagramURL')->value!=''){?><a class="btn" href="<?php echo $_smarty_tpl->getVariable('InstagramURL')->value;?>
" title="instagram link" type="button" target="_blank" rel="noopener noreferrer"><i class="fab fa-instagram"></i></a><?php }?><?php if ($_smarty_tpl->getVariable('YouTubeURL')->value!=''){?><a class="btn" href="<?php echo $_smarty_tpl->getVariable('YouTubeURL')->value;?>
" title="youtube link" type="button" target="_blank" rel="noopener noreferrer"><i class="fab fa-youtube"></i></a><?php }?><?php if ($_smarty_tpl->getVariable('PinterestURL')->value!=''){?><a class="btn" href="<?php echo $_smarty_tpl->getVariable('PinterestURL')->value;?>
" title="pinterest link" type="button" target="_blank" rel="noopener noreferrer"><i class="fab fa-pinterest"></i></a><?php }?><?php if ($_smarty_tpl->getVariable('LinkedinURL')->value!=''){?><a class="btn" href="<?php echo $_smarty_tpl->getVariable('LinkedinURL')->value;?>
" title="linkedin link" type="button" target="_blank" rel="noopener noreferrer"><i class="fab fa-linkedin-in"></i></a><?php }?></div><!-- /.btn-group.social --><ul class="nav flex-column flex-lg-row align-items-center justify-content-lg-end mb-8 mb-lg-0 py-lg-6 text-center"><li class="nav-item address"><a class="nav-link pt-0 p-lg-0" href="<?php echo $_smarty_tpl->getVariable('CompanyMapLink')->value;?>
" title="location map link" target="_blank"><?php echo $_smarty_tpl->getVariable('CompanyStreet')->value;?>
, <br class="d-sm-none" /><?php echo $_smarty_tpl->getVariable('CompanyCity')->value;?>
, <?php echo $_smarty_tpl->getVariable('CompanyState')->value;?>
 <?php echo $_smarty_tpl->getVariable('CompanyZip')->value;?>
</a></li></ul><!-- /.nav --></div><!-- /.col --><!-- footer links/copyright --><div class="col-12"><ul class="nav flex-column flex-lg-row align-items-center<?php if ($_smarty_tpl->getVariable('HomePage')->value!=''){?> justify-content-lg-between<?php }else{ ?> separator-lg-list<?php }?> mb-0 text-center"><li class="nav-item"><?php echo $_smarty_tpl->getVariable('CompanyName')->value;?>
 &copy; <?php echo smarty_modifier_date_format(time(),'%Y');?>
</li><?php if ($_smarty_tpl->getVariable('HomePage')->value!=''){?><li class="nav-item powered transition">Powered by <a class="d-inline-block tap-target-12" href="<?php echo $_smarty_tpl->getVariable('OurCompanyURL')->value;?>
" title="<?php echo $_smarty_tpl->getVariable('OurCompanyName')->value;?>
" target="_blank"><img class="lazyload" src="/img/1px.png" data-src="<?php echo $_smarty_tpl->getVariable('OurCompanyLogo')->value;?>
" alt="<?php echo $_smarty_tpl->getVariable('OurCompanyName')->value;?>
 logo" /> <?php echo $_smarty_tpl->getVariable('OurCompanyName')->value;?>
</a></li><?php }else{ ?><li class="nav-item d-none d-lg-list-item">All Rights Reserved</li><?php }?></ul><!-- /.nav --></div><!-- /.col --></div><!-- /.row --></div><!-- /.container --></section><!-- /#footer-bottom --></footer><!-- /main footer --></div><!-- /.tab-pane --></div><!-- /.tab-content --><!--[if lte IE 9]><div style="position:fixed;width:100%;height:auto;font-size:12px;text-align:center;color:#fff;background-color:#000;left:0;right:0; bottom:0;padding:10px 20px;margin:0 auto;z-index:999">This site uses "newer" development tools that are not compatible with older browsers (like yours). For a better browsing experience, try using a newer browser, such as <a style="color:#ffc107" href="https://www.google.com/chrome/" target="_blank" rel="noopener noreferrer" title="chrome download link">Chrome</a>, <a style="color:#ffc107" href="https://support.apple.com/downloads/safari" target="_blank" rel="noopener noreferrer" title="safari download link">Safari</a>, or <a style="color:#ffc107" href="https://www.mozilla.org/en-US/firefox/new/" target="_blank" rel="noopener noreferrer" title="firefox download link">Firefox</a>. Thank you.</div><![endif]--></main><!-- /#main-container --><?php $_template = new Smarty_Internal_Template("/custom/front/view_modal_contact.tpl", $_smarty_tpl->smarty, $_smarty_tpl, $_smarty_tpl->cache_id, $_smarty_tpl->compile_id, null, null);
 echo $_template->getRenderedTemplate();?><?php $_template->updateParentVariables(0);?><?php unset($_template);?><?php $_template = new Smarty_Internal_Template("/custom/front/view_modal_privacy.tpl", $_smarty_tpl->smarty, $_smarty_tpl, $_smarty_tpl->cache_id, $_smarty_tpl->compile_id, null, null);
 echo $_template->getRenderedTemplate();?><?php $_template->updateParentVariables(0);?><?php unset($_template);?><!-- #scroll-up button --><a id="scroll-up" class="" href="javascript:void(0)" title="scroll-up button"><i class="fal fa-angle-up"></i></a><!-- Linked javascript -->    <script type="text/javascript" src="/assets/js/vendor.bundle.min.js" async></script><script type="text/javascript" src="https://kit.fontawesome.com/a811e8ed39.js" async></script><script type="text/javascript" src="https://www.google.com/recaptcha/api.js" async defer></script><!-- Inline javascript -->
		<script type="text/javascript">
			// go back button - add onclick="goBack()" to link element
			function goBack(){window.history.back();}
		</script>
		<script type="text/javascript">
			// #scroll-up button
			function show_hide_scroll_top(){if($(window).scrollTop()>$(window).height()*2){$("#scroll-up").addClass("show")}else{$("#scroll-up").removeClass("show")}}$("#scroll-up").click(function(){$("html, body").animate({scrollTop:0},800)});$(document).ready(function(){show_hide_scroll_top()});$(window).scroll(function(){show_hide_scroll_top()});
		</script>
		<script type="text/javascript">
			// Script for smooth scroll
			$('a[href*="#"]').not('[href="#"]').not('a.nav-link').not('[data-toggle]').not('[data-dismiss]').not('[data-slide]').click(function(event) {
			if (location.pathname.replace(/^\//, '') == this.pathname.replace(/^\//, '') && location.hostname == this.hostname) {
			var target = $(this.hash); target = target.length ? target : $('[name=' + this.hash.slice(1) + ']');
			if (target.length) {event.preventDefault(); $('html,body').animate( {scrollTop: target.offset().top -60}, 1000, 'swing', function() {
			var $target = $(target); $target.focus(); if ($target.is(":focus")) {return false;} else {$target.attr('tabindex','-1'); $target.focus();};});}}});
		</script>
    <script type="text/javascript">
      // Script for lazyloading backround image
      document.addEventListener("DOMContentLoaded", function() {var lazyBackgrounds = [].slice.call(document.querySelectorAll(".lazyback"));if ("IntersectionObserver" in window) {let lazyBackgroundObserver = new IntersectionObserver(function(entries, observer) {entries.forEach(function(entry) {if (entry.isIntersecting) {entry.target.classList.add("visible");lazyBackgroundObserver.unobserve(entry.target);}});}); lazyBackgrounds.forEach(function(lazyBackground) {lazyBackgroundObserver.observe(lazyBackground);});}});
    </script>
    <script type="text/javascript">
      // Script for lazyloading local video
      document.addEventListener("DOMContentLoaded", function() {var lazyVideos = [].slice.call(document.querySelectorAll("video.lazyVid"));
      if ("IntersectionObserver" in window) {var lazyVideoObserver = new IntersectionObserver(function(entries, observer) {
      entries.forEach(function(video) {if (video.isIntersecting) {for (var source in video.target.children) {var videoSource = video.target.children[source]; if (typeof videoSource.tagName === "string" && videoSource.tagName === "SOURCE") {videoSource.src = videoSource.dataset.src;}} video.target.load();video.target.classList.remove("lazyVid");lazyVideoObserver.unobserve(video.target);}});});
      lazyVideos.forEach(function(lazyVideo) {lazyVideoObserver.observe(lazyVideo);});}});
    </script>
		<script type="text/javascript">
			// script for alert popup and same page refresh on form submit
			$('form.return_stay').submit(function(){var c = confirm('Your input will be submitted, thank you!');return c;});
		</script>
		<script type="text/javascript">
			// Script for phone# form input format
			$('input[type="tel"]').keyup(function(){$(this).val(function(a,b){return b.replace(/^(\+1-)|(\+1)/,"")});$(this).val(function(a,b){return b.replace(/\((\d{3})\)\s+(\d{3})-(\d{4})/,"$1-$2-$3")});$(this).val(function(a,b){return b.replace(/\((\d{3})\)(\d{3})-(\d{4})/,"$1-$2-$3")});$(this).val(function(a,b){return b.replace(/\((\d{3})\)(\d{3})(\d{4})/,"$1-$2-$3")});$(this).val(function(a,b){return b.replace(/(\d{3})-(\d{3})(\d{4})/,"$1-$2-$3")});$(this).val(function(a,b){return b.replace(/(\d{3})(\d{3})(\d{4})/,"$1-$2-$3")})}).trigger("keyup");
		</script>
		<script type="text/javascript">
			// script for required attribute on form fields
			$(function(){
				$('input:required').each(function(){var inputPlaceholder = $(this).attr('placeholder');var inputMaxlength = $(this).attr('maxlength');$(this).attr('placeholder', inputPlaceholder + ' *');if (inputMaxlength != undefined){$(this).attr('title', 'The ' + inputPlaceholder + ' field is required and has max of ' + inputMaxlength + ' characters');}else{$(this).attr('title', 'The ' + inputPlaceholder + ' field is required');}});
				$('select:required').each(function(){var selectName = $(this).attr('name');$(this).attr('title', 'The ' + selectName + ' field is required');});
				$('textarea').each(function(){var textareaMaxlength = $(this).attr('maxlength');if (textareaMaxlength != undefined) {$(this).attr('title', 'This field has max of ' + textareaMaxlength + ' characters');}});
			});
		</script>
    </body></html>