<?php /* Smarty version Smarty3-RC3, created on 2019-07-27 14:17:07
         compiled from "/var/www/html/canopy/views/templates//custom/front/footercontact.tpl" */ ?>
<?php /*%%SmartyHeaderCode:275634005d3cb143548f98-60935202%%*/if(!defined('SMARTY_DIR')) exit('no direct access allowed');
$_smarty_tpl->decodeProperties(array (
  'file_dependency' => 
  array (
    '42935250a5e98cb3fe57f4ac6a2453bce5e6aa6a' => 
    array (
      0 => '/var/www/html/canopy/views/templates//custom/front/footercontact.tpl',
      1 => 1561680109,
    ),
  ),
  'nocache_hash' => '275634005d3cb143548f98-60935202',
  'function' => 
  array (
  ),
  'has_nocache_code' => false,
)); /*/%%SmartyHeaderCode%%*/?>
<?php if (!is_callable('smarty_modifier_date_format')) include '/var/www/html/canopy/views/libs/plugins/modifier.date_format.php';
?><!--== Main Footer ==--><footer itemscope="" itemtype="https://schema.org/WPFooter"><meta itemprop="name" content="<?php echo $_smarty_tpl->getVariable('CompanyName')->value;?>
 Site Footer" /><!-- Footer Bottom --><div id="footer-bottom"><div class="container"><div class="row align-items-center"><!-- col 3 --><div class="col-md-12 col-lg-3"><!-- footer logo --><div class="widget widget-text"><div><a class="" href="/" title="<?php echo $_smarty_tpl->getVariable('HomePageTitle')->value;?>
"><!-- edited in /config/configs/pagedataconfig.inc.php --><img class="lazyload" data-src="<?php echo $_smarty_tpl->getVariable('CompanyBannerWhiteSVG')->value;?>
" alt="<?php echo $_smarty_tpl->getVariable('CompanyLogoAlt')->value;?>
" /></a></div></div><!-- /footer logo --></div><!-- /col 3 --><!-- col 9 --><div class="col-md-12 col-lg-9"><!-- links/copyright --><div class="widget widget-pages"><ul><li><span class="copyright"><?php echo $_smarty_tpl->getVariable('CompanyName')->value;?>
 &copy; <?php if ($_smarty_tpl->getVariable('FoundingYear')->value!=''){?><?php echo $_smarty_tpl->getVariable('FoundingYear')->value;?>
 - <?php }?><?php echo smarty_modifier_date_format(time(),'%Y');?>
</span><em class="shows_768_inline"> | </em><span class="location hides_768"><?php echo $_smarty_tpl->getVariable('CompanyStreet')->value;?>
, <br class="shows_375" /><?php echo $_smarty_tpl->getVariable('CompanyCity')->value;?>
, <?php echo $_smarty_tpl->getVariable('CompanyState')->value;?>
 <?php echo $_smarty_tpl->getVariable('CompanyZip')->value;?>
</span><span class="powered shows_768_inlineblock">Powered by <a href="<?php echo $_smarty_tpl->getVariable('OurCompanyURL')->value;?>
" title="<?php echo $_smarty_tpl->getVariable('OurCompanyName')->value;?>
" rel="nofollow" target="_blank"><img class="lazyload" data-src="<?php echo $_smarty_tpl->getVariable('OurCompanyLogo')->value;?>
" alt="<?php echo $_smarty_tpl->getVariable('OurCompanyName')->value;?>
 logo" /> <?php echo $_smarty_tpl->getVariable('OurCompanyName')->value;?>
</a></span></li></ul></div><!-- /links/copyright --></div><!-- /col 9 --></div><!-- /row --></div><!-- /container --></div><!-- /footer bottom --></footer><!-- /main footer --></div><!-- /main container --><!-- go to top --><a id="scroll-up"><i class="fal fa-angle-up"></i></a><!-- Linked CSS --><link href="https://fonts.googleapis.com/css?family=Open+Sans:300,300i,400,400i,600,600i,700,700i,800,800i|Roboto:300,300i,400,400i,500,500i,700,700i,900,900i|Montserrat:400,400i,500,500i,600,600i,700,700i,800,800i|Volkhov:400,400i,700,700i|Lusitana:400,700&display=swap" rel="stylesheet" /><!-- Fontawesome kit --><script src="https://kit.fontawesome.com/a811e8ed39.js"></script><!-- Linked javascript --><script type="text/javascript" src="/assets/js/vendor.bundle.footer.js"></script><script type="text/javascript" src="/assets/js/custom.js" async></script><!-- Inline javascript -->
    <script type="text/javascript">
      // Script for lazyloading local video
      document.addEventListener("DOMContentLoaded", function() {var lazyVideos = [].slice.call(document.querySelectorAll("video.lazyVid"));
      if ("IntersectionObserver" in window) {var lazyVideoObserver = new IntersectionObserver(function(entries, observer) {
      entries.forEach(function(video) {if (video.isIntersecting) {for (var source in video.target.children) {var videoSource = video.target.children[source];
      if (typeof videoSource.tagName === "string" && videoSource.tagName === "SOURCE") {videoSource.src = videoSource.dataset.src;}}
      video.target.load();video.target.classList.remove("lazyVid");lazyVideoObserver.unobserve(video.target);}});});
      lazyVideos.forEach(function(lazyVideo) {lazyVideoObserver.observe(lazyVideo);});}});
    </script>
    <script type="text/javascript">
      // Script for lazyloading backround image
      document.addEventListener("DOMContentLoaded", function() {var lazyBackgrounds = [].slice.call(document.querySelectorAll(".lazyBack"));
      if ("IntersectionObserver" in window) {let lazyBackgroundObserver = new IntersectionObserver(function(entries, observer) {
      entries.forEach(function(entry) {if (entry.isIntersecting) {entry.target.classList.add("visible");lazyBackgroundObserver.unobserve(entry.target);}});});
      lazyBackgrounds.forEach(function(lazyBackground) {lazyBackgroundObserver.observe(lazyBackground);});}});
    </script>
    <script type="text/javascript">
      // Script for lazyloading iframe
      $("iframe.lazy").recliner({attrib:"data-src",throttle:200,threshold:300,printable:true,live:true});
    </script>
    <script type="text/javascript">
      // Script for phone# form input format
      $('input[type="tel"]').keyup(function() {$(this).val(function(i, val) {return val.replace(/(\d{3})(\d{3})(\d{4})/, '$1-$2-$3');});}).trigger('keyup');
    </script>
    <script type="text/javascript">
      // Trigger for lazyloading images
      $("img.lazyload").lazyload();
    </script>
    <script type="text/javascript">
      // Trigger for modal videos
      $(".video_modal_trigger").modalVideo();
    </script>
    </body></html>