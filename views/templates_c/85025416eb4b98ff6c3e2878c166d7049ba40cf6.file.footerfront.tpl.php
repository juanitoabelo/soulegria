<?php /* Smarty version Smarty3-RC3, created on 2018-09-25 18:17:11
         compiled from "/var/www/html/canopy/views/templates//custom/front/footerfront.tpl" */ ?>
<?php /*%%SmartyHeaderCode:20117681375baad007e36147-58051987%%*/if(!defined('SMARTY_DIR')) exit('no direct access allowed');
$_smarty_tpl->decodeProperties(array (
  'file_dependency' => 
  array (
    '85025416eb4b98ff6c3e2878c166d7049ba40cf6' => 
    array (
      0 => '/var/www/html/canopy/views/templates//custom/front/footerfront.tpl',
      1 => 1537921005,
    ),
  ),
  'nocache_hash' => '20117681375baad007e36147-58051987',
  'function' => 
  array (
  ),
  'has_nocache_code' => false,
)); /*/%%SmartyHeaderCode%%*/?>
<?php if (!is_callable('smarty_modifier_date_format')) include '/var/www/html/canopy/views/libs/plugins/modifier.date_format.php';
if (!is_callable('smarty_modifier_truncate')) include '/var/www/html/canopy/views/libs/plugins/modifier.truncate.php';
if (!is_callable('smarty_modifier_strip_tags')) include '/var/www/html/canopy/views/libs/plugins/modifier.strip_tags.php';
?><!-- Begin Main Footer --><footer itemscope="" itemtype="https://schema.org/WPFooter"><meta itemprop="name" content="<?php echo $_smarty_tpl->getVariable('CompanyName')->value;?>
 Site Footer" /><!-- Footer Top --><div id="footer"><div class="container"><div class="row"><!-- Col 4 --><section class="col-sm-4"><div class="widget widget-contact"><h5 class="widget-title">Our Location</h5><!-- map widget --><div class="google_map"><iframe src="https://www.google.com/maps/embed?pb=!1m14!1m8!1m3!1d12728.005728708355!2d-113.5566249!3d37.1050834!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x0%3A0xe990b6ddd948621!2sRed+Frog+SEO!5e0!3m2!1sen!2sus!4v1537920936721" name="<?php echo $_smarty_tpl->getVariable('CompanyName')->value;?>
 Google Map" frameborder="0" webkitallowfullscreen mozallowfullscreen allowfullscreen></iframe></div></div></section><!-- /col 4 --><!-- Col 4 --><section class="col-sm-4"><!-- Front Footer Widget --><?php if (count($_smarty_tpl->getVariable('sectionLists')->value[$_smarty_tpl->getVariable('FrontFooterSliderSecListNum')->value]['articleList'])==0){?><?php }else{ ?><div class="widget widget-recent-posts wow fadeInRight"><a href="<?php echo $_smarty_tpl->getVariable('THEFULLURL')->value;?>
Feed/<?php echo $_smarty_tpl->getVariable('sectionLists')->value[$_smarty_tpl->getVariable('FrontFooterSliderSecListNum')->value]['url'];?>
" title="<?php echo $_smarty_tpl->getVariable('sectionLists')->value[$_smarty_tpl->getVariable('FrontFooterSliderSecListNum')->value]['name'];?>
"><h5 class="widget-title" itemprop="name"><?php echo $_smarty_tpl->getVariable('sectionLists')->value[$_smarty_tpl->getVariable('FrontFooterSliderSecListNum')->value]['name'];?>
</h5></a><!-- SectionName --><ul id="footer_slider" class="owl-carousel latest-posts-slider"><?php  $_smarty_tpl->tpl_vars['myMenuItem'] = new Smarty_Variable;
 $_from = $_smarty_tpl->getVariable('sectionLists')->value[$_smarty_tpl->getVariable('FrontFooterSliderSecListNum')->value][$_smarty_tpl->getVariable('FrontFooterSliderSecListType')->value]; if (!is_array($_from) && !is_object($_from)) { settype($_from, 'array');}
if (count($_from) > 0){
    foreach ($_from as $_smarty_tpl->tpl_vars['myMenuItem']->key => $_smarty_tpl->tpl_vars['myMenuItem']->value){
?><li><figure><img src="<?php echo $_smarty_tpl->getVariable('FullUrlNoSlash')->value;?>
<?php echo $_smarty_tpl->tpl_vars['myMenuItem']->value['FeedImage'];?>
" data-src="<?php echo $_smarty_tpl->getVariable('FullUrlNoSlash')->value;?>
<?php echo $_smarty_tpl->tpl_vars['myMenuItem']->value['FeedImage'];?>
" alt="<?php echo $_smarty_tpl->tpl_vars['myMenuItem']->value['FeedItemTitle'];?>
" class="lazyOwl img_object_fit_widget_side" /><div class="date"><?php echo smarty_modifier_date_format($_smarty_tpl->tpl_vars['myMenuItem']->value['CreatedDate'],"%d");?>
<small><?php echo smarty_modifier_date_format($_smarty_tpl->tpl_vars['myMenuItem']->value['CreatedDate'],"%B");?>
</small></div></figure><h4 class=""><a class="post-title" href="<?php echo $_smarty_tpl->tpl_vars['myMenuItem']->value['FeedItemURL'];?>
" title="<?php echo $_smarty_tpl->tpl_vars['myMenuItem']->value['FeedItemTitle'];?>
"><?php echo smarty_modifier_truncate($_smarty_tpl->tpl_vars['myMenuItem']->value['FeedItemTitle'],60);?>
</a></h4><p class=""><?php echo substr(smarty_modifier_strip_tags($_smarty_tpl->tpl_vars['myMenuItem']->value['FeedItemDesc']),0,165);?>
..</p><a class="btn-link" href="<?php echo $_smarty_tpl->tpl_vars['myMenuItem']->value['FeedItemURL'];?>
" title="<?php echo $_smarty_tpl->tpl_vars['myMenuItem']->value['FeedItemTitle'];?>
">Read more</a></li><?php }} ?></ul><!-- Slider Nav --><div class="latest-posts-slider-navigation"><span class="prev"><i class="fa fa-chevron-left"></i> Prev</span><span class="next">Next <i class="fa fa-chevron-right"></i></span></div></div><!-- /slider --><?php }?><!-- /footer widget --><!-- Script for Latest Posts Slider -->
                <script type="text/javascript">
                  $(document).ready(function() {
                    $("#footer_slider.owl-carousel.latest-posts-slider").owlCarousel( {
                      singleItem: true,
                      autoPlay: 6000,
                      slideSpeed: 400,
                      transitionStyle: "fade",
                      pagination: false,
                      paginationNumbers: false,
                      lazyLoad: true,
                      navigation: false,
                      navigationText: false,
                      stopOnHover: true,
                      mouseDrag: true,
                      touchDrag: true
                    });
                  });
                </script>
                </section><!-- /col 4 --><!-- Col 4 --><section class="col-sm-4"><div class="widget widget-pages"><h5 class="widget-title">Useful Links</h5><ul><li><a href="#">Contact Us</a></li><li><a href="#">Privacy Policy</a></li><li><a href="#">Terms/Conditions</a></li></ul></div><div class="widget widget-contact"><h5 class="widget-title">Get in Touch</h5><ul><li class="phone"><span>Phone</span><span class="hidden-xs hidden-sm"><?php echo $_smarty_tpl->getVariable('CompanyPhone')->value;?>
</span><a class="visible-xs visible-sm" href="tel:<?php echo $_smarty_tpl->getVariable('CompanyPhoneLink')->value;?>
" title="Call <?php echo $_smarty_tpl->getVariable('CompanyName')->value;?>
 Today"><?php echo $_smarty_tpl->getVariable('CompanyPhone')->value;?>
</a></li><li class="email"><span>Email</span><a href="mailto:<?php echo $_smarty_tpl->getVariable('CompanyEmail')->value;?>
"><?php echo $_smarty_tpl->getVariable('CompanyEmail')->value;?>
</a></li></ul></div><!-- Social Media Icons --><div class="widget widget-social"><div class="social-media"><!-- Facebook --><?php if ($_smarty_tpl->getVariable('SocMedFacebookFull')->value!=''){?><a href="<?php echo $_smarty_tpl->getVariable('SocMedFacebookFull')->value;?>
" rel="nofollow" target="_blank" class="facebook"><i class="fa fa-facebook"></i></a><?php }?><!-- Twitter --><?php if ($_smarty_tpl->getVariable('SocMedTwitterFull')->value!=''){?><a href="<?php echo $_smarty_tpl->getVariable('SocMedTwitterFull')->value;?>
" rel="nofollow" target="_blank" class="twitter"><i class="fa fa-twitter"></i></a><?php }?><!-- Instagram --><?php if ($_smarty_tpl->getVariable('SocMedInstagram')->value!=''){?><a href="<?php echo $_smarty_tpl->getVariable('SocMedInstagram')->value;?>
" rel="nofollow" target="_blank" class="instagram"><i class="fa fa-instagram"></i></a><?php }?><!-- YouTube --><?php if ($_smarty_tpl->getVariable('SocMedYouTube')->value!=''){?><a href="<?php echo $_smarty_tpl->getVariable('SocMedYouTube')->value;?>
" rel="nofollow" target="_blank" class="youtube"><i class="fa fa-youtube-play"></i></a><?php }?><!-- Google+ --><?php if ($_smarty_tpl->getVariable('SocMedGoogle')->value!=''){?><a href="<?php echo $_smarty_tpl->getVariable('SocMedGoogle')->value;?>
" rel="publisher nofollow" target="_blank" class="google"><i class="fa fa-google-plus"></i></a><?php }?><!-- Linkedin --><?php if ($_smarty_tpl->getVariable('SocMedLinkedin')->value!=''){?><a href="<?php echo $_smarty_tpl->getVariable('SocMedLinkedin')->value;?>
" rel="nofollow" target="_blank" class="linkedin"><i class="fa fa-linkedin"></i></a><?php }?></div></div><!-- /social icons --></section><!-- /col 4 --></div><!-- /row --></div><!-- /container --></div><!-- /footer top --><!--== FOOTER BOTTOM ==--><div id="footer-bottom"><div class="container"><div class="row"><!-- Col 3 --><div class="col-sm-12 col-md-3"><!-- Footer Logo --><div class="widget widget-text"><div><a class="" href="/" title="<?php echo $_smarty_tpl->getVariable('HomePageTitle')->value;?>
"><!-- Edited in /config/configs/pagedataconfig.inc.php --><img src="<?php echo $_smarty_tpl->getVariable('CompanyBannerWhiteSVG')->value;?>
" alt="<?php echo $_smarty_tpl->getVariable('CompanyLogoAlt')->value;?>
" /></a></div></div><!-- /footer logo --></div><!-- /col 3 --><!-- Col 9 --><div class="col-sm-12 col-md-9"><!-- Links/Copyright --><div class="widget widget-pages"><ul>                    <li><span class="disp-ib"><?php echo $_smarty_tpl->getVariable('CompanyName')->value;?>
 &copy; <?php if ($_smarty_tpl->getVariable('FoundingYear')->value!=''){?><?php echo $_smarty_tpl->getVariable('FoundingYear')->value;?>
 - <?php }?><?php echo smarty_modifier_date_format(time(),'%Y');?>
</span><span class="hides_559"> | </span><br class="shows_559" /><span class="disp-ib"><?php echo $_smarty_tpl->getVariable('CompanyStreet')->value;?>
, <br class="shows_379" /><?php echo $_smarty_tpl->getVariable('CompanyCity')->value;?>
, <?php echo $_smarty_tpl->getVariable('CompanyState')->value;?>
 <?php echo $_smarty_tpl->getVariable('CompanyZip')->value;?>
</span></li></ul></div><!-- /links/copyright --></div><!-- /col 9 --></div><!-- /row --></div><!-- /container --></div><!-- /footer bottom --></footer><!-- /main footer --></div><!-- /main container --><!-- Go to Top --><a id="scroll-up"><i class="fa fa-angle-up"></i></a><!--==Javascript Edited in /config/dev/headerfooter.inc.php==--><?php echo $_smarty_tpl->getVariable('FooterFrontJavascript')->value;?>
<!--== Page Javascript Edited in /config/dev/pagedatadev.inc.php==--><?php echo $_smarty_tpl->getVariable('HomePageJS')->value;?>
<!--==Pixel ID Edited in /config/dev/headerfooter.inc.php==--><?php echo $_smarty_tpl->getVariable('FBPixelScript')->value;?>
<?php echo $_smarty_tpl->getVariable('BodyLitetooltipJS')->value;?>
<!--==Edited in /config/dev/headerfooter.inc.php==--></body></html>