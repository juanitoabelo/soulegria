<?php /* Smarty version Smarty3-RC3, created on 2017-11-06 22:17:53
         compiled from "/var/www/html/canopy/views/templates//custom/front/frontfooter.tpl" */ ?>
<?php /*%%SmartyHeaderCode:18954405025a0142015b7953-90088097%%*/if(!defined('SMARTY_DIR')) exit('no direct access allowed');
$_smarty_tpl->decodeProperties(array (
  'file_dependency' => 
  array (
    'd356b2e46e4d20c827f80875456209fd876a48f6' => 
    array (
      0 => '/var/www/html/canopy/views/templates//custom/front/frontfooter.tpl',
      1 => 1510031865,
    ),
  ),
  'nocache_hash' => '18954405025a0142015b7953-90088097',
  'function' => 
  array (
  ),
  'has_nocache_code' => false,
)); /*/%%SmartyHeaderCode%%*/?>
<?php if (!is_callable('smarty_modifier_date_format')) include '/var/www/html/canopy/views/libs/plugins/modifier.date_format.php';
if (!is_callable('smarty_modifier_truncate')) include '/var/www/html/canopy/views/libs/plugins/modifier.truncate.php';
if (!is_callable('smarty_modifier_strip_tags')) include '/var/www/html/canopy/views/libs/plugins/modifier.strip_tags.php';
?><!-- ================================================== * ================================================== ///*** FOR ANY INSTANCE OF CLIENT NAME, PHONE#, EMAIL, OR STREET ADDRESS - PLEASE USE THE FOLLOWING DATA TAGS ***<?php echo $_smarty_tpl->getVariable('CompanyName')->value;?>
 <?php echo $_smarty_tpl->getVariable('CompanyPhone')->value;?>
 <?php echo $_smarty_tpl->getVariable('CompanyEmail')->value;?>
 <?php echo $_smarty_tpl->getVariable('CompanyStreet')->value;?>
 <?php echo $_smarty_tpl->getVariable('CompanyCity')->value;?>
 <?php echo $_smarty_tpl->getVariable('CompanyState')->value;?>
 <?php echo $_smarty_tpl->getVariable('CompanyZip')->value;?>
/// =================================================== * ================================================= --><!-- Begin Main Footer --><footer itemscope="" itemtype="https://schema.org/WPFooter"><meta itemprop="name" content="<?php echo $_smarty_tpl->getVariable('CompanyName')->value;?>
 Site Footer" /><!-- Footer Top --><div id="footer"><div class="container"><div class="row"><!-- Col 3 --><div class="col-xs-12 col-sm-6 col-md-3 col-lg-3"><!-- Google+ Badge --><div class="widget widget-contact"><h5 class="widget-title">Follow Us</h5><div class=""><?php echo $_smarty_tpl->getVariable('GoogleBadge')->value;?>
<!-- Edited in /config/dev/headerfooter.inc.php --></div></div><!-- /google+ badge --></div><!-- /col 3 --><!-- Col 3 --><div class="col-xs-12 col-sm-6 col-md-3 col-lg-3"><div class="widget widget-pages"><h5 class="widget-title">Useful Links</h5><ul><li><a href="#">Support Center (FAQ)</a></li><li><a href="#">Pricing</a></li><li><a href="#">Features</a></li><li><a href="#">Welcome Page</a></li><li><a href="#">Under Maintenance</a></li><li><a href="#">Testimonials</a></li></ul></div><!-- Social Media Icons --><div class="widget widget-social"><div class="social-media"><a href="<?php echo $_smarty_tpl->getVariable('SocMedFacebookFull')->value;?>
" rel="nofollow" target="_blank" class="facebook"><i class="fa fa-facebook"></i></a><a href="<?php echo $_smarty_tpl->getVariable('SocMedTwitterFull')->value;?>
" rel="nofollow" target="_blank" class="twitter"><i class="fa fa-twitter"></i></a><a href="<?php echo $_smarty_tpl->getVariable('SocMedGoogle')->value;?>
" rel="nofollow" target="_blank" class="google"><i class="fa fa-google-plus"></i></a><a href="<?php echo $_smarty_tpl->getVariable('SocMedYouTube')->value;?>
" rel="nofollow" target="_blank" class="youtube"><i class="fa fa-youtube-play"></i></a><a href="<?php echo $_smarty_tpl->getVariable('SocMedLinkedin')->value;?>
" rel="nofollow" target="_blank" class="linkedin"><i class="fa fa-linkedin"></i></a></div></div><!-- /social icons --></div><!-- /col 3 --><!-- Col 3 --><div class="col-xs-12 col-sm-6 col-md-3 col-lg-3"><div class="widget widget-contact"><h5 class="widget-title">Get in Touch</h5><ul><li class="address"><span>Address</span><?php echo $_smarty_tpl->getVariable('CompanyStreet')->value;?>
<br class="" /><?php echo $_smarty_tpl->getVariable('CompanyCity')->value;?>
, <?php echo $_smarty_tpl->getVariable('CompanyState')->value;?>
 <?php echo $_smarty_tpl->getVariable('CompanyZip')->value;?>
</li><li class="phone"><span>Phone</span><span class="hidden-xs hidden-sm"><?php echo $_smarty_tpl->getVariable('CompanyPhone')->value;?>
</span><a class="visible-xs visible-sm" href="tel:<?php echo $_smarty_tpl->getVariable('CompanyPhoneLink')->value;?>
" title="Call <?php echo $_smarty_tpl->getVariable('CompanyName')->value;?>
 Today"><?php echo $_smarty_tpl->getVariable('CompanyPhone')->value;?>
</a></li><li class="email"><span>Email</span><a href="mailto:<?php echo $_smarty_tpl->getVariable('CompanyEmail')->value;?>
"><?php echo $_smarty_tpl->getVariable('CompanyEmail')->value;?>
</a></li></ul></div></div><!-- /col 3 --><!-- Col 3 --><div class="col-xs-12 col-sm-6 col-md-3 col-lg-3"><!-- Front Footer Widget --><?php if (count($_smarty_tpl->getVariable('sectionLists')->value[$_smarty_tpl->getVariable('FrontFooterSliderSecListNum')->value]['articleList'])==0){?><?php }else{ ?><div class="widget widget-recent-posts wow fadeInRight"><a href="<?php echo $_smarty_tpl->getVariable('THEFULLURL')->value;?>
Feed/<?php echo $_smarty_tpl->getVariable('sectionLists')->value[$_smarty_tpl->getVariable('FrontFooterSliderSecListNum')->value]['url'];?>
" title="<?php echo $_smarty_tpl->getVariable('sectionLists')->value[$_smarty_tpl->getVariable('FrontFooterSliderSecListNum')->value]['name'];?>
"><h5 class="widget-title" itemprop="name"><?php echo $_smarty_tpl->getVariable('sectionLists')->value[$_smarty_tpl->getVariable('FrontFooterSliderSecListNum')->value]['name'];?>
</h5></a><!-- SectionName --><ul class="owl-carousel latest-posts-slider"><?php  $_smarty_tpl->tpl_vars['myMenuItem'] = new Smarty_Variable;
 $_from = $_smarty_tpl->getVariable('sectionLists')->value[$_smarty_tpl->getVariable('FrontFooterSliderSecListNum')->value][$_smarty_tpl->getVariable('FrontFooterSliderSecListType')->value]; if (!is_array($_from) && !is_object($_from)) { settype($_from, 'array');}
if (count($_from) > 0){
    foreach ($_from as $_smarty_tpl->tpl_vars['myMenuItem']->key => $_smarty_tpl->tpl_vars['myMenuItem']->value){
?><li><figure><img src="<?php echo $_smarty_tpl->getVariable('FullUrlNoSlash')->value;?>
<?php echo $_smarty_tpl->tpl_vars['myMenuItem']->value['FeedImage'];?>
" longdesc="<?php echo $_smarty_tpl->tpl_vars['myMenuItem']->value['FeedItemURL'];?>
" alt="<?php echo $_smarty_tpl->tpl_vars['myMenuItem']->value['FeedItemTitle'];?>
" class="img_object_fit_widget_side" /><div class="date"><?php echo smarty_modifier_date_format($_smarty_tpl->tpl_vars['myMenuItem']->value['CreatedDate'],"%d");?>
<small><?php echo smarty_modifier_date_format($_smarty_tpl->tpl_vars['myMenuItem']->value['CreatedDate'],"%B");?>
</small></div></figure><h4 class=""><a class="post-title" href="<?php echo $_smarty_tpl->tpl_vars['myMenuItem']->value['FeedItemURL'];?>
" title="<?php echo $_smarty_tpl->tpl_vars['myMenuItem']->value['FeedItemTitle'];?>
"><?php echo smarty_modifier_truncate($_smarty_tpl->tpl_vars['myMenuItem']->value['FeedItemTitle'],60);?>
</a></h4><p class=""><?php echo substr(smarty_modifier_strip_tags($_smarty_tpl->tpl_vars['myMenuItem']->value['FeedItemDesc']),0,165);?>
..</p><a class="btn-link" href="<?php echo $_smarty_tpl->tpl_vars['myMenuItem']->value['FeedItemURL'];?>
" title="<?php echo $_smarty_tpl->tpl_vars['myMenuItem']->value['FeedItemTitle'];?>
">Read more</a></li><?php }} ?></ul><!-- Slider Nav --><div class="latest-posts-slider-navigation"><span class="prev"><i class="fa fa-chevron-circle-left"></i> Prev</span><span class="next">Next <i class="fa fa-chevron-circle-right"></i></span></div></div><!-- /slider --><?php }?><!-- /footer widget --></div><!-- /col 3 --></div><!-- /row --></div><!-- /container --></div><!-- /footer top --><!-- Footer Bottom --><div id="footer-bottom"><div class="container"><div class="row"><!-- Col 3 --><div class="col-xs-12 col-sm-12 col-md-3 col-lg-3"><!-- Footer Logo --><div class="widget widget-text"><div><a class="" href="/" title="<?php echo $_smarty_tpl->getVariable('HomePageTitle')->value;?>
"><!-- Edited in /config/configs/pagedataconfig.inc.php --><img src="<?php echo $_smarty_tpl->getVariable('FooterLogo')->value;?>
" alt="<?php echo $_smarty_tpl->getVariable('FooterLogoAlt')->value;?>
" /></a><!-- Edited in /config/dev/headerfooter.inc.php --></div></div><!-- /footer logo --></div><!-- /col 3 --><!-- Col 9 --><div class="col-xs-12 col-sm-12 col-md-9 col-lg-9"><!-- Links/Copyright --><div class="widget widget-pages"><ul><li><a href="#" title="Contact <?php echo $_smarty_tpl->getVariable('CompanyName')->value;?>
">Contact Us</a></li><li><a href="#" title="<?php echo $_smarty_tpl->getVariable('CompanyName')->value;?>
 Help Center">Help Center</a></li><li><a href="<?php echo $_smarty_tpl->getVariable('SitemapURL')->value;?>
" title="<?php echo $_smarty_tpl->getVariable('CompanyName')->value;?>
 Sitemap" target="_blank">Sitemap</a></li><li><?php echo $_smarty_tpl->getVariable('CompanyName')->value;?>
&nbsp;<span style="display:inline-block" id="<?php echo $_smarty_tpl->getVariable('CopyrightID')->value;?>
"></span> &copy; All Rights Reserved</li><!-- Edited in /config/dev/headerfooter.inc.php --></ul></div><!-- /links/copyright --></div><!-- /col 9 --></div><!-- /row --></div><!-- /container --></div><!-- /footer bottom --></footer><!-- /main footer --></div><!-- /main container --><!-- Go to Top --><a id="scroll-up"><i class="fa fa-angle-up"></i></a><!--==Javascript Edited in /config/dev/headerfooter.inc.php==--><?php echo $_smarty_tpl->getVariable('FooterFrontJavascript')->value;?>
<!--==Pixel ID Edited in /config/dev/headerfooter.inc.php==--><?php echo $_smarty_tpl->getVariable('FBPixelScript')->value;?>
<!--==GA Tracking ID Edited in /config/dev/headerfooter.inc.php==--><?php echo $_smarty_tpl->getVariable('GATrackingScript')->value;?>
<!--==Twitter share button==--><script async="" defer="" type="text/javascript">window.twttr = (function(d, s, id) {var js, fjs = d.getElementsByTagName(s)[0],t = window.twttr || {};if (d.getElementById(id)) return t;js = d.createElement(s);js.id = id;js.src = "https://platform.twitter.com/widgets.js";fjs.parentNode.insertBefore(js, fjs);t._e = [];t.ready = function(f) {t._e.push(f);};return t;}(document, "script", "twitter-wjs"));</script><!--==Google+ Badge==--><script type="text/javascript">(function() {var po = document.createElement('script'); po.type = 'text/javascript'; po.async = true;po.src = 'https://apis.google.com/js/platform.js';var s = document.getElementsByTagName('script')[0]; s.parentNode.insertBefore(po, s);})();</script><!--==Script for Current Year Only==--><div style="display:none"><script type='text/javascript'>var date = new Date();var year = date.getFullYear();document.write(year);$('#yearOnly').html(year);</script></div><!--==Script for Founding Year + Current Year==--><div style="display:none"><script type='text/javascript'>var foundingDate = <?php echo $_smarty_tpl->getVariable('FoundingYear')->value;?>
;var year = new Date();if (foundingDate == year.getFullYear()) year = year.getFullYear();else year = foundingDate + ' - ' + year.getFullYear();document.write(year);$('#foundYearCurYear').html(year);</script></div><?php echo $_smarty_tpl->getVariable('BodyLitetooltipJS')->value;?>
<!--==Edited in /config/dev/headerfooter.inc.php==--></body></html>