<?php /* Smarty version Smarty3-RC3, created on 2019-07-10 11:55:08
         compiled from "/var/www/html/cdp/views/templates//custom/front/footerdemo.tpl" */ ?>
<?php /*%%SmartyHeaderCode:18337284695d26267c292b60-60877187%%*/if(!defined('SMARTY_DIR')) exit('no direct access allowed');
$_smarty_tpl->decodeProperties(array (
  'file_dependency' => 
  array (
    'ea18a6fcb20930cdf13fab360b2fa2073817b93f' => 
    array (
      0 => '/var/www/html/cdp/views/templates//custom/front/footerdemo.tpl',
      1 => 1562781294,
    ),
  ),
  'nocache_hash' => '18337284695d26267c292b60-60877187',
  'function' => 
  array (
  ),
  'has_nocache_code' => false,
)); /*/%%SmartyHeaderCode%%*/?>
<?php if (!is_callable('smarty_modifier_date_format')) include '/var/www/html/cdp/views/libs/plugins/modifier.date_format.php';
?><!--== Main Footer ==--><footer itemscope="" itemtype="https://schema.org/WPFooter"><meta itemprop="name" content="<?php echo $_smarty_tpl->getVariable('CompanyName')->value;?>
 Site Footer" /><!-- Footer Top --><div id="footer"><div class="container"><div class="row"><!-- links/contact section --><section class="col-12 col-md-8"><!-- footer nav --><nav class="widget widget-pages" itemscope="" itemtype="https://schema.org/SiteNavigationElement"><meta itemprop="name" content="<?php echo $_smarty_tpl->getVariable('CompanyName')->value;?>
 footer navigation" /><h5 class="widget-title">Useful Links</h5><ul><li><a href="#">About Us</a></li><li><a href="#">Contact Us</a></li><li><a href="#">Privacy Policy</a></li><li><a href="#">Terms/Conditions</a></li></ul></nav><!-- /footer nav --><!-- contact info --><div class="widget widget-contact"><h5 class="widget-title">Get in Touch</h5><ul><li class="phone"><span><i class="fas fa-mobile-alt hides_992"></i><i class="fal fa-phone shows_992_inlineblock"></i> Phone</span><a href="tel:<?php echo $_smarty_tpl->getVariable('CompanyPhoneLink')->value;?>
" title="Call <?php echo $_smarty_tpl->getVariable('CompanyName')->value;?>
 Today"><?php echo $_smarty_tpl->getVariable('CompanyPhone')->value;?>
</a></li><li class="email"><span><i class="fal fa-paper-plane"></i> Email</span><a href="#contactModal" data-toggle="modal">Contact Us/Get Help</a></li><li class="address"><span><i class="fal fa-map-marker-alt"></i> Locations</span><a href="javascript:void(0)">Phoenix | Las Vegas | Burbank | Denver | St. George</a></li></ul></div><!-- /contact info --></section><!-- /links/contact .col -->              <!-- article feed/widget --><section class="col-12 col-md-4"><!-- footer slider widget --><?php if ($_smarty_tpl->getVariable('HomePage')->value!=''){?><?php $_template = new Smarty_Internal_Template("/custom/front/viewfooterdisplaywidget_home.tpl", $_smarty_tpl->smarty, $_smarty_tpl, $_smarty_tpl->cache_id, $_smarty_tpl->compile_id, null, null);
 echo $_template->getRenderedTemplate();?><?php $_template->updateParentVariables(0);?><?php unset($_template);?><?php }else{ ?><?php $_template = new Smarty_Internal_Template("/custom/front/viewfooterdisplaywidget.tpl", $_smarty_tpl->smarty, $_smarty_tpl, $_smarty_tpl->cache_id, $_smarty_tpl->compile_id, null, null);
 echo $_template->getRenderedTemplate();?><?php $_template->updateParentVariables(0);?><?php unset($_template);?><?php }?>
                <script type="text/javascript">
									// Script for latest posts slider
                  $(document).ready(function() {
                    $("#footer_slider.owl-carousel.latest-posts-slider").owlCarousel( {
                      singleItem:true,autoPlay:6000,slideSpeed:400,lazyLoad:true,stopOnHover:true,mouseDrag:true,touchDrag:true,
											pagination:false,paginationNumbers:false,navigation:false,navigationText:false,transitionStyle:"fade"
                    });
                  });
                </script>
                </section><!-- /feed/widget .col --></div><!-- /row --></div><!-- /container --></div><!-- /footer top --><!-- Footer Bottom --><div id="footer-bottom"><div class="container"><div class="row align-items-center"><!-- col 3 --><div class="col-md-12 col-lg-3"><!-- footer logo --><div class="widget widget-text"><div><a class="" href="/" title="<?php echo $_smarty_tpl->getVariable('HomePageTitle')->value;?>
"><!-- edited in /config/configs/pagedataconfig.inc.php --><img class="lazyload" data-src="<?php echo $_smarty_tpl->getVariable('CompanyBannerWhiteSVG')->value;?>
" alt="<?php echo $_smarty_tpl->getVariable('CompanyLogoAlt')->value;?>
" /></a></div></div><!-- /footer logo --></div><!-- /col 3 --><!-- col 9 --><div class="col-md-12 col-lg-9"><!-- links/copyright --><div class="widget widget-pages"><ul><li><span class="copyright"><?php echo $_smarty_tpl->getVariable('CompanyName')->value;?>
 &copy; <?php echo smarty_modifier_date_format(time(),'%Y');?>
</span><em class="shows_768_inline"> | </em><span class="location hides_768"><?php echo $_smarty_tpl->getVariable('CompanyStreet')->value;?>
, <br class="shows_375" /><?php echo $_smarty_tpl->getVariable('CompanyCity')->value;?>
, <?php echo $_smarty_tpl->getVariable('CompanyState')->value;?>
 <?php echo $_smarty_tpl->getVariable('CompanyZip')->value;?>
</span><span class="powered shows_768_inlineblock">Powered by <a href="<?php echo $_smarty_tpl->getVariable('OurCompanyURL')->value;?>
" title="<?php echo $_smarty_tpl->getVariable('OurCompanyName')->value;?>
" rel="nofollow" target="_blank"><img class="lazyload" data-src="<?php echo $_smarty_tpl->getVariable('OurCompanyLogo')->value;?>
" alt="<?php echo $_smarty_tpl->getVariable('OurCompanyName')->value;?>
 logo" /> <?php echo $_smarty_tpl->getVariable('OurCompanyName')->value;?>
</a></span></li></ul></div><!-- /links/copyright --></div><!-- /col 9 --></div><!-- /row --></div><!-- /container --></div><!-- /footer bottom --></footer><!-- /main footer --></div><!-- /main container --><!-- go to top --><a id="scroll-up"><i class="fal fa-angle-up"></i></a><!-- Linked CSS --><link href="https://fonts.googleapis.com/css?family=Open+Sans:300,300i,400,400i,600,600i,700,700i|Montserrat:500,500i,600,600i,700,700i,800,800i|Volkhov:400,400i,700,700i|Lusitana:400,700&display=swap" rel="stylesheet" /><?php if ($_smarty_tpl->getVariable('TopicPage')->value!=''){?><link href="https://fonts.googleapis.com/css?family=Roboto:300,300i,400,400i,500,500i,700,700i" rel="stylesheet" /><?php }?><!-- Fontawesome kit --><script src="https://kit.fontawesome.com/a811e8ed39.js"></script><!-- Linked javascript --><script type="text/javascript" src="/assets/js/vendor.bundle.footer.js"></script><script type="text/javascript" src="/assets/js/custom.js" async></script><?php if ($_smarty_tpl->getVariable('GeocatPage')->value!=''){?><script type="text/javascript" src="/assets/js/jquery.5listnav.min-2.1.js"></script><?php }?><!-- Inline javascript -->
    <script type="text/javascript">
      // Trigger for lazyloading images
      $("img.lazyload").lazyload();
    </script>
    <script type="text/javascript">
      // Trigger for modal videos
      $(".video_modal_trigger").modalVideo();
    </script>
    <script type="text/javascript">
      // Script for lazyloading iframe
      $("iframe.lazy").recliner({attrib:"data-src",throttle:200,threshold:300,printable:true,live:true});
    </script>
    <script type="text/javascript">
      // Script for lazyloading backround image
      document.addEventListener("DOMContentLoaded", function() {var lazyBackgrounds = [].slice.call(document.querySelectorAll(".lazyBack"));
      if ("IntersectionObserver" in window) {let lazyBackgroundObserver = new IntersectionObserver(function(entries, observer) {
      entries.forEach(function(entry) {if (entry.isIntersecting) {entry.target.classList.add("visible");lazyBackgroundObserver.unobserve(entry.target);}});}); lazyBackgrounds.forEach(function(lazyBackground) {lazyBackgroundObserver.observe(lazyBackground);});}});
    </script>
    <script type="text/javascript">
      // Script for lazyloading local video
      document.addEventListener("DOMContentLoaded", function() {var lazyVideos = [].slice.call(document.querySelectorAll("video.lazyVid"));
      if ("IntersectionObserver" in window) {var lazyVideoObserver = new IntersectionObserver(function(entries, observer) {
      entries.forEach(function(video) {if (video.isIntersecting) {for (var source in video.target.children) {var videoSource = video.target.children[source]; if (typeof videoSource.tagName === "string" && videoSource.tagName === "SOURCE") {videoSource.src = videoSource.dataset.src;}} video.target.load();video.target.classList.remove("lazyVid");lazyVideoObserver.unobserve(video.target);}});});
      lazyVideos.forEach(function(lazyVideo) {lazyVideoObserver.observe(lazyVideo);});}});
    </script>
		<script>
			// Script for smooth scroll
			$('a[href^="#"]').not('[href="#"]').not('[data-toggle="collapse"]').not('a.nav-link').click(function(event) {
			if (location.pathname.replace(/^\//, '') == this.pathname.replace(/^\//, '') && location.hostname == this.hostname) {
			var target = $(this.hash); target = target.length ? target : $('[name=' + this.hash.slice(1) + ']');
			if (target.length) {event.preventDefault(); $('html,body').animate( {scrollTop: target.offset().top -120}, 1000, 'swing', function() {
			var $target = $(target); $target.focus(); if ($target.is(":focus")) {return false;} else {$target.attr('tabindex','-1'); $target.focus();};});}}});
		</script>
    <script type="text/javascript">
      // Script for phone# form input format
      $('input[type="tel"]').keyup(function() {$(this).val(function(i, val) {return val.replace(/(\d{3})(\d{3})(\d{4})/, '$1-$2-$3');});}).trigger('keyup');
    </script>
    </body></html>