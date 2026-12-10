{strip}
      <!-- Main Footer -->
      <footer itemscope="" itemtype="https://schema.org/WPFooter">
        <meta itemprop="name" content="{$CompanyName} Site Footer" />

        <!-- footer top -->
        <div id="footer">
          <div class="container">
            <div class="row">

              <!-- col 4 -->
              <section class="col-md-4">
                <div class="widget widget-contact">
                  <h5 class="widget-title">Our Location</h5>
                  <!-- map widget -->
                  <div class="google_map">
                    <iframe class="lazy" data-src="https://www.google.com/maps/embed?pb=!1m14!1m8!1m3!1d12728.005728708355!2d-113.5566249!3d37.1050834!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x0%3A0xe990b6ddd948621!2sRed+Frog+SEO!5e0!3m2!1sen!2sus!4v1537920936721" name="{$CompanyName} Google Map" frameborder="0" webkitallowfullscreen mozallowfullscreen allowfullscreen></iframe>
                  </div>
                </div>
              </section><!-- /col 4 -->

              <!-- col 4 -->
              <section class="col-md-4">
                <!-- front footer widget -->
                {if $sectionLists.$FrontFooterSliderSecListNum.articleList|count == 0}
                {else}
                <div class="widget widget-recent-posts fadeInUp">
                  <a href="{$THEFULLURL}Feed/{$sectionLists.$FrontFooterSliderSecListNum.url}" title="{$sectionLists.$FrontFooterSliderSecListNum.name}">
                  <h5 class="widget-title" itemprop="name">{$sectionLists.$FrontFooterSliderSecListNum.name}</h5></a><!-- SectionName -->
                  <ul id="footer_slider" class="owl-carousel latest-posts-slider">
                    {foreach from=$sectionLists.$FrontFooterSliderSecListNum.$FrontFooterSliderSecListType item=myMenuItem}
                    <li>
                      <figure>
                        <img src="{$FullUrlNoSlash}{$myMenuItem.FeedImage}" data-src="{$FullUrlNoSlash}{$myMenuItem.FeedImage}" alt="{$myMenuItem.FeedItemTitle}" class="lazyOwl img_object_fit_widget_side" />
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
                    <span class="prev"><i class="fa fa-chevron-left"></i> Prev</span>
                    <span class="next">Next <i class="fa fa-chevron-right"></i></span>
                  </div>
                </div><!-- /slider -->
                {/if}<!-- /footer widget -->

                <!-- script for latest posts slider -->
                {literal}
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
                {/literal}

              </section><!-- /col 4 -->

              <!-- col 4 -->
              <section class="col-md-4">

                <div class="widget widget-pages">
                  <h5 class="widget-title">Useful Links</h5>
                  <ul>
                    <li><a href="#">Contact Us</a></li>
                    <li><a href="#">Privacy Policy</a></li>
                    <li><a href="#">Terms/Conditions</a></li>
                  </ul>
                </div>

                <div class="widget widget-contact">
                  <h5 class="widget-title">Get in Touch</h5>
                  <ul>
                    <li class="phone">
                      <span>Phone</span>
                      <a href="tel:{$CompanyPhoneLink}" title="Call {$CompanyName} Today">{$CompanyPhone}</a>
                    </li>
                    <li class="email">
                      <span>Email</span>
                      <a href="mailto:{$CompanyEmail}">{$CompanyEmail}</a>
                    </li>
                  </ul>
                </div>

                <!-- Social media icons -->
                <div class="widget widget-social">
                  <div class="social-media">
                    <!-- facebook -->
                    {if $SocMedFacebookFull != ''}<a href="{$SocMedFacebookFull}" rel="nofollow" target="_blank" class="facebook">
                    <i class="fab fa-facebook-f"></i></a>{/if}
                    <!-- twitter -->
                    {if $SocMedTwitterFull != ''}<a href="{$SocMedTwitterFull}" rel="nofollow" target="_blank" class="twitter">
                    <i class="fab fa-twitter"></i></a>{/if}
                    <!-- instagram -->
                    {if $SocMedInstagram != ''}<a href="{$SocMedInstagram}" rel="nofollow" target="_blank" class="instagram">
                    <i class="fab fa-instagram"></i></a>{/if}
                    <!-- youtube -->
                    {if $SocMedYouTube != ''}<a href="{$SocMedYouTube}" rel="nofollow" target="_blank" class="youtube">
                    <i class="fab fa-youtube"></i></a>{/if}
                    <!-- linkedin -->
                    {if $SocMedLinkedin != ''}<a href="{$SocMedLinkedin}" rel="nofollow" target="_blank" class="linkedin">
                    <i class="fab fa-linkedin-in"></i></a>{/if}
                  </div>
                </div><!-- /social icons -->
              </section><!-- /col 4 -->

            </div><!-- /row -->
          </div><!-- /container -->
        </div><!-- /footer top -->

        <!-- Footer Bottom -->
        <div id="footer-bottom">
          <div class="container">
            <div class="row">

              <!-- col 3 -->
              <div class="col-md-12 col-lg-3">
                <!-- footer logo -->
                <div class="widget widget-text">
                  <div>
                    <a class="" href="/" title="{$HomePageTitle}">
                    <!-- edited in /config/configs/pagedataconfig.inc.php -->
                    <img src="{$CompanyBannerWhiteSVG}" alt="{$CompanyLogoAlt}" /></a>
                  </div>
                </div><!-- /footer logo -->
              </div><!-- /col 3 -->

              <!-- col 9 -->
              <div class="col-md-12 col-lg-9">
                <!-- links/copyright -->
                <div class="widget widget-pages">
                  <ul>
                    {*
                    <li><a href="#">Contact Us</a></li>
                    <li><a href="#">Help Center</a></li>
                    *}
                    <li><span class="disp-ib">{$CompanyName} &copy; {if $FoundingYear != ''}{$FoundingYear} - {/if}{$smarty.now|date_format:'%Y'}</span>
                    <span class="hides_559"> | </span><br class="shows_559" />
                    <span class="disp-ib">{$CompanyStreet}, <br class="shows_379" />{$CompanyCity}, {$CompanyState} {$CompanyZip}</span></li>
                  </ul>
                </div><!-- /links/copyright -->
              </div><!-- /col 9 -->
            </div><!-- /row -->
          </div><!-- /container -->
        </div><!-- /footer bottom -->
      </footer><!-- /main footer -->
    </div><!-- /main container -->

    <!-- go to top -->
    <a id="scroll-up"><i class="fa fa-angle-up"></i></a>

    <!-- Linked CSS -->
    <link href="https://fonts.googleapis.com/css?family=
    Open+Sans:400,400i,600,600i,700,700i,800,800i|
    Roboto:400,400i,500,500i,700,700i|Montserrat:400,400i,500,500i,600,600i,700,700i,800,800i|
    Volkhov:400,400i,700,700i|
    Lusitana:400,700&display=swap" rel="stylesheet" />
    <!-- Fontawesome kit -->
    <script src="https://kit.fontawesome.com/a811e8ed39.js"></script>

    <!-- Linked javascript -->
    <script type="text/javascript" src="/assets/js/vendor.bundle.footer.js"></script>
    <script type="text/javascript" src="/assets/js/custom.js" async=""></script>
    {if ($ScriptSchemaArticle != '') or $ScriptSchemaTopicGroup != '' or $ScriptSchemaTopic != ''}
    <script type="text/javascript" src="//s7.addthis.com/js/300/addthis_widget.js#pubid=ra-59a6428f14e74fc9"></script>
    {/if}
    <!-- Page specific js (edited in /config/dev/pagedatadev.inc.php) -->
    {$HomePageJS}
    {$FoundationPageJS}
    {$ArticlePageJS}
    {$GeoCatPageJS}
    {$TopicPageJS}
    {$SubTopicPageJS}
    {$AuthorPageJS}
    {$FeedPageJS}
    {$GlossaryPageJS}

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
      $("iframe.lazy").recliner( {attrib: "data-src", throttle: 200, threshold: 200, printable: true, live: true});
    </script>
    <script type="text/javascript">
      // Script for phone# form input format
      $('input[type="tel"]').keyup(function() {$(this).val(function(i, val) {return val.replace(/(\d{3})(\d{3})(\d{4})/, '$1-$2-$3');});}).trigger('keyup');
    </script>
    {/literal}
    <script type="text/javascript">
      // Trigger for lazyloading images
      $("img.lazyload").lazyload();
    </script>
    <script type="text/javascript">
      // Trigger for modal videos
      $(".video_modal_trigger").modalVideo();
    </script>
	</body>
</html>
{/strip}