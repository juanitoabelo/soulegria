{strip}
      <!--== Main Footer ==-->
      <footer itemscope="" itemtype="https://schema.org/WPFooter">
        <meta itemprop="name" content="{$CompanyName} Site Footer" />
				{*
        <!-- Footer Top -->
        <div id="footer">
          <div class="container">
            <div class="row">

              <!-- links/contact section -->
              <section class="col-12 col-md-4">
								<!-- footer nav -->
                <nav class="widget widget-pages" itemscope="" itemtype="https://schema.org/SiteNavigationElement">
									<meta itemprop="name" content="{$CompanyName} footer navigation" />
                  <h5 class="widget-title">Useful Links</h5>
                  <ul>
                    <li><a href="#">About Us</a></li>
                    <li><a href="#">Contact Us</a></li>
                    <li><a href="#">Privacy Policy</a></li>
                    <li><a href="#">Terms/Conditions</a></li>
                  </ul>
                </nav><!-- /footer nav -->

								<!-- contact info -->
                <div class="widget widget-contact">
                  <h5 class="widget-title">Get in Touch</h5>
                  <ul>
                    <li class="phone">
                      <span>
												<i class="fas fa-mobile-alt hides_992"></i><i class="fal fa-phone shows_992_inlineblock"></i> Phone
											</span>
                      <a href="tel:{$CompanyPhoneLink}" title="Call {$CompanyName} Today">{$CompanyPhone}</a>
                    </li>
                    <li class="email">
                      <span>
												<i class="fal fa-paper-plane"></i> Email
											</span>
                      <a href="#contactModal" data-toggle="modal">Contact Us/Get Help</a>
                    </li>
                    <li class="address">
                      <span>
												<i class="fal fa-map-marker-alt"></i> Address
											</span>
                      <a href="javascript:void(0)">{$CompanyStreet}<br />{$CompanyCity}, {$CompanyState} {$CompanyZip}</a>
                    </li>
                  </ul>
                </div><!-- /contact info -->
              </section><!-- /links/contact .col -->

              <!-- location/map section -->
              <section class="col-12 col-md-4">
                <div class="widget widget-contact">
                  <h5 class="widget-title">Our Location</h5>
                  <!-- map widget -->
                  <div class="google_map">
                    <iframe class="lazy" data-src="{$CompanyMap}" name="{$CompanyName} Google Map" frameborder="0" webkitallowfullscreen mozallowfullscreen allowfullscreen></iframe>
                  </div>
                </div>
              </section><!-- /location/map .col -->

              <!-- article feed/widget -->
              <section class="col-12 col-md-4">
                <!-- front footer widget -->
                {if $sectionLists.$FrontFooterSliderSecListNum.articleList|count == 0}
                {else}
                <div class="widget widget-recent-posts">
                  <a href="{$THEFULLURL}Feed/{$sectionLists.$FrontFooterSliderSecListNum.url}" title="{$sectionLists.$FrontFooterSliderSecListNum.name}">
                  <h5 class="widget-title" itemprop="name">{$sectionLists.$FrontFooterSliderSecListNum.name}</h5></a><!-- SectionName -->
                  <ul id="footer_slider" class="owl-carousel latest-posts-slider">
                    {foreach from=$sectionLists.$FrontFooterSliderSecListNum.$FrontFooterSliderSecListType item=myMenuItem}
                    <li>
                      <figure>
                        <img class="img_object_fit_widget_side lazyOwl" data-src="{$myMenuItem.FeedImage}" alt="{$myMenuItem.FeedItemTitle}" />
                        <div class="date">{$myMenuItem.CreatedDate|date_format:"%d"}
                          <small>{$myMenuItem.CreatedDate|date_format:"%B"}</small>
                        </div>
                      </figure>
                      <h4 class="">
                      <a class="post-title" href="{$myMenuItem.FeedItemURL}" title="{$myMenuItem.FeedItemTitle}">
                      {$myMenuItem.FeedItemTitle|truncate:60}</a>
                      </h4>
                      <p class="">{$myMenuItem.FeedItemDesc|strip_tags|substr:0:165}..</p>
                      <a class="btn-link" href="{$myMenuItem.FeedItemURL}" title="{$myMenuItem.FeedItemTitle}">Read more</a>
                    </li>
                    {/foreach}
                  </ul>
                  <!-- slider nav -->
                  <div class="latest-posts-slider-navigation">
                    <span class="prev"><i class="fal fa-chevron-left"></i> Prev</span>
                    <span class="next">Next <i class="fal fa-chevron-right"></i></span>
                  </div>
                </div><!-- /slider -->
                {/if}<!-- /footer widget -->
              </section><!-- /feed/widget .col -->

            </div><!-- /row -->
          </div><!-- /container -->
        </div><!-- /footer top -->
				*}

        <!-- Footer Bottom -->
        <div id="footer-bottom">
          <div class="container">
            <div class="row align-items-center">

              <!-- col 3 -->
              <div class="col-md-12 col-lg-3">
                <!-- footer logo -->
                <div class="widget widget-text">
                  <div>
                    <a class="" href="/" title="{$HomePageTitle}">
                    <!-- edited in /config/configs/pagedataconfig.inc.php -->
                    <img class="lazyload" data-src="{$CompanyBannerWhiteSVG}" alt="{$CompanyLogoAlt}" /></a>
                  </div>
                </div><!-- /footer logo -->
              </div><!-- /col 3 -->

              <!-- col 9 -->
              <div class="col-md-12 col-lg-9">
                <!-- links/copyright -->
                <div class="widget widget-pages">
                  <ul>
                    <li>
											<span class="copyright">
												{$CompanyName} &copy; {if $FoundingYear != ''}{$FoundingYear} - {/if}{$smarty.now|date_format:'%Y'}
											</span>
											<em class="shows_768_inline"> | </em>
											<span class="location hides_768">
												{$CompanyStreet}, <br class="shows_375" />{$CompanyCity}, {$CompanyState} {$CompanyZip}
											</span>
											<span class="powered shows_768_inlineblock">
												Powered by <a href="{$OurCompanyURL}" title="{$OurCompanyName}" rel="nofollow" target="_blank">
												<img class="lazyload" data-src="{$OurCompanyLogo}" alt="{$OurCompanyName} logo" /> {$OurCompanyName}</a>
											</span>
										</li>
                  </ul>
                </div><!-- /links/copyright -->
              </div><!-- /col 9 -->

            </div><!-- /row -->
          </div><!-- /container -->
        </div><!-- /footer bottom -->
      </footer><!-- /main footer -->
    </div><!-- /main container -->

    <!-- go to top -->
    <a id="scroll-up"><i class="fal fa-angle-up"></i></a>

    <!-- Linked CSS -->
    <link href="https://fonts.googleapis.com/css?family=
    Open+Sans:300,300i,400,400i,600,600i,700,700i,800,800i|
    Roboto:300,300i,400,400i,500,500i,700,700i,900,900i|
		Montserrat:400,400i,500,500i,600,600i,700,700i,800,800i|
    Volkhov:400,400i,700,700i|
    Lusitana:400,700&display=swap" rel="stylesheet" />
    <!-- Fontawesome kit -->
    <script src="https://kit.fontawesome.com/a811e8ed39.js"></script>

    <!-- Linked javascript -->
    <script type="text/javascript" src="/assets/js/vendor.bundle.footer.js"></script>
    <script type="text/javascript" src="/assets/js/custom.js" async></script>

    <!-- Inline javascript -->
    {literal}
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
    {/literal}
	</body>
</html>
{/strip}