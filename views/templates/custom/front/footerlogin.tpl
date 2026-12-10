{strip}
			<!--== Footer ==-->
			<footer class="" itemscope="" itemtype="https://schema.org/WPFooter">
				<meta itemprop="name" content="{$CompanyName} Site Footer" />

				<!-- footer bottom -->
				<section class="footer-bottom container-fluid py-20 px-0">
					<div class="container">
						<div class="row align-items-center">

							<!-- footer logo -->
							<div class="offset-3 col-6 offset-sm-4 col-sm-4 offset-lg-0 col-lg-4">
								<a class="d-block mb-15 mb-lg-0 px-md-20 px-lg-0" href="/" title="{$CompanyName} home page">
									<img class="logo-light lazyload position-relative w-100 h-auto w-lg-200px" data-src="{$BannerLogoWhite}" alt="{$CompanyName} logo" />
								</a>
							</div><!-- /.col -->

							<!-- footer links/copyright -->
							<div class="col-12 col-lg-8">
								<ul class="nav flex-column flex-lg-row align-items-center separator-lg-list bullet justify-content-lg-end mb-0 text-center text-lg-right">
									<li class="nav-item">
										{$CompanyName} &copy; {$smarty.now|date_format:'%Y'}
									</li>
									<li class="nav-item powered transition">
										Powered by <a class="d-inline-block tap-target-12" href="{$OurCompanyURL}" title="{$OurCompanyName}" 
										name="developer's link" target="_blank">
										<img class="lazyload" data-src="{$OurCompanyLogo}" alt="{$OurCompanyName} logo" />
										</a>
									</li>
								</ul><!-- /.nav -->
							</div><!-- /.col -->

						</div><!-- /.row -->
					</div><!-- /.container -->
				</section><!-- /#footer-bottom -->
			</footer><!-- /main footer -->

		</section><!-- /#login.container -->

    <!-- Linked javascript -->
    <script type="text/javascript" src="/assets/js/vendor.bundle.min.js" async></script>
    <script type="text/javascript" src="https://kit.fontawesome.com/a811e8ed39.js" async></script>

    <!-- Inline javascript -->
    {literal}
    <script type="text/javascript">
      // Script for lazyloading backround image
      document.addEventListener("DOMContentLoaded", function() {var lazyBackgrounds = [].slice.call(document.querySelectorAll(".lazyback"));
      if ("IntersectionObserver" in window) {let lazyBackgroundObserver = new IntersectionObserver(function(entries, observer) {
      entries.forEach(function(entry) {if (entry.isIntersecting) {entry.target.classList.add("visible");lazyBackgroundObserver.unobserve(entry.target);}});}); lazyBackgrounds.forEach(function(lazyBackground) {lazyBackgroundObserver.observe(lazyBackground);});}});
    </script>
    {/literal}

  </body>
</html>
{/strip}