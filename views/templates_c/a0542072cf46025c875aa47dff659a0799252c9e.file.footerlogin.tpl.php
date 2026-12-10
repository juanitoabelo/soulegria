<?php /* Smarty version Smarty3-RC3, created on 2023-10-23 02:06:52
         compiled from "/var/www/html/soulegria/views/templates//custom/front/footerlogin.tpl" */ ?>
<?php /*%%SmartyHeaderCode:14596440956536299c566782-08833939%%*/if(!defined('SMARTY_DIR')) exit('no direct access allowed');
$_smarty_tpl->decodeProperties(array (
  'file_dependency' => 
  array (
    'a0542072cf46025c875aa47dff659a0799252c9e' => 
    array (
      0 => '/var/www/html/soulegria/views/templates//custom/front/footerlogin.tpl',
      1 => 1696912509,
    ),
  ),
  'nocache_hash' => '14596440956536299c566782-08833939',
  'function' => 
  array (
  ),
  'has_nocache_code' => false,
)); /*/%%SmartyHeaderCode%%*/?>
<?php if (!is_callable('smarty_modifier_date_format')) include '/var/www/html/soulegria/views/libs/plugins/modifier.date_format.php';
?><!--== Footer ==--><footer class="" itemscope="" itemtype="https://schema.org/WPFooter"><meta itemprop="name" content="<?php echo $_smarty_tpl->getVariable('CompanyName')->value;?>
 Site Footer" /><!-- footer bottom --><section class="footer-bottom container-fluid py-20 px-0"><div class="container"><div class="row align-items-center"><!-- footer logo --><div class="offset-3 col-6 offset-sm-4 col-sm-4 offset-lg-0 col-lg-4"><a class="d-block mb-15 mb-lg-0 px-md-20 px-lg-0" href="/" title="<?php echo $_smarty_tpl->getVariable('CompanyName')->value;?>
 home page"><img class="logo-light lazyload position-relative w-100 h-auto w-lg-200px" data-src="<?php echo $_smarty_tpl->getVariable('BannerLogoWhite')->value;?>
" alt="<?php echo $_smarty_tpl->getVariable('CompanyName')->value;?>
 logo" /></a></div><!-- /.col --><!-- footer links/copyright --><div class="col-12 col-lg-8"><ul class="nav flex-column flex-lg-row align-items-center separator-lg-list bullet justify-content-lg-end mb-0 text-center text-lg-right"><li class="nav-item"><?php echo $_smarty_tpl->getVariable('CompanyName')->value;?>
 &copy; <?php echo smarty_modifier_date_format(time(),'%Y');?>
</li><li class="nav-item powered transition">Powered by <a class="d-inline-block tap-target-12" href="<?php echo $_smarty_tpl->getVariable('OurCompanyURL')->value;?>
" title="<?php echo $_smarty_tpl->getVariable('OurCompanyName')->value;?>
"name="developer's link" target="_blank"><img class="lazyload" data-src="<?php echo $_smarty_tpl->getVariable('OurCompanyLogo')->value;?>
" alt="<?php echo $_smarty_tpl->getVariable('OurCompanyName')->value;?>
 logo" /></a></li></ul><!-- /.nav --></div><!-- /.col --></div><!-- /.row --></div><!-- /.container --></section><!-- /#footer-bottom --></footer><!-- /main footer --></section><!-- /#login.container --><!-- Linked javascript --><script type="text/javascript" src="/assets/js/vendor.bundle.min.js" async></script><script type="text/javascript" src="https://kit.fontawesome.com/a811e8ed39.js" async></script><!-- Inline javascript -->
    <script type="text/javascript">
      // Script for lazyloading backround image
      document.addEventListener("DOMContentLoaded", function() {var lazyBackgrounds = [].slice.call(document.querySelectorAll(".lazyback"));
      if ("IntersectionObserver" in window) {let lazyBackgroundObserver = new IntersectionObserver(function(entries, observer) {
      entries.forEach(function(entry) {if (entry.isIntersecting) {entry.target.classList.add("visible");lazyBackgroundObserver.unobserve(entry.target);}});}); lazyBackgrounds.forEach(function(lazyBackground) {lazyBackgroundObserver.observe(lazyBackground);});}});
    </script>
    </body></html>