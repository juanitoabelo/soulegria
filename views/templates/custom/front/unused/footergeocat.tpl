{strip}
<!-- ================================================== * ================================================== ///
*** FOR ANY INSTANCE OF CLIENT NAME, PHONE#, EMAIL, OR STREET ADDRESS - PLEASE USE THE FOLLOWING DATA TAGS ***
{$CompanyName} {$CompanyPhone} {$CompanyEmail} {$CompanyStreet} {$CompanyCity} {$CompanyState} {$CompanyZip}
/// =================================================== * ================================================= -->
    <!-- Begin Main Footer -->
    <footer itemscope="" itemtype="https://schema.org/WPFooter">
      <meta itemprop="name" content="{$CompanyName} Site Footer" />
      
      <!-- Footer Top -->
      <div id="footer">
        <div class="container">
          <div class="row">
            <!-- Col 3 -->
            <div class="col-xs-12 col-sm-6 col-md-3 col-lg-3">
              <!-- Google+ Badge -->
              <div class="widget widget-contact">
                <h5 class="widget-title">Follow Us</h5>
                <div class="">
                  {$GoogleBadge}<!-- Edited in /config/dev/headerfooter.inc.php -->
                </div>
              </div><!-- /google+ badge -->
            </div><!-- /col 3 -->
            
            <!-- Col 3 -->
            <div class="col-xs-12 col-sm-6 col-md-3 col-lg-3">
              <div class="widget widget-pages">
                <h5 class="widget-title">Useful Links</h5>
                <ul>
                  <li><a href="#">Support Center (FAQ)</a></li>
                  <li><a href="#">Pricing</a></li>
                  <li><a href="#">Features</a></li>
                  <li><a href="#">Welcome Page</a></li>
                  <li><a href="#">Under Maintenance</a></li>
                  <li><a href="#">Testimonials</a></li>
                </ul>
              </div>
              
              <!-- Social Media Icons -->
              <div class="widget widget-social">
                <div class="social-media">
                  <a href="{$SocMedFacebookFull}" rel="nofollow" target="_blank" class="facebook">
                  <i class="fa fa-facebook"></i></a>
                  <a href="{$SocMedTwitterFull}" rel="nofollow" target="_blank" class="twitter">
                  <i class="fa fa-twitter"></i></a>
                  <a href="{$SocMedGoogle}" rel="nofollow" target="_blank" class="google">
                  <i class="fa fa-google-plus"></i></a>
                  <a href="{$SocMedYouTube}" rel="nofollow" target="_blank" class="youtube">
                  <i class="fa fa-youtube-play"></i></a>
                  <a href="{$SocMedLinkedin}" rel="nofollow" target="_blank" class="linkedin">
                  <i class="fa fa-linkedin"></i></a>
                </div>
              </div><!-- /social icons -->
            </div><!-- /col 3 -->
            
            <!-- Col 3 -->
            <div class="col-xs-12 col-sm-6 col-md-3 col-lg-3">
              <div class="widget widget-contact">
                <h5 class="widget-title">Get in Touch</h5>
                <ul>
                  <li class="address">
                    <span>Address</span>
                    {$CompanyStreet}<br class="" />
                    {$CompanyCity}, {$CompanyState} {$CompanyZip}
                  </li>
                  <li class="phone">
                    <span>Phone</span>
                    <span class="hidden-xs hidden-sm">{$CompanyPhone}</span>
                    <a class="visible-xs visible-sm" href="tel:{$CompanyPhoneLink}" title="Call {$CompanyName} Today">{$CompanyPhone}</a>
                  </li>
                  <li class="email">
                    <span>Email</span>
                    <a href="mailto:{$CompanyEmail}">{$CompanyEmail}</a>
                  </li>
                </ul>
              </div>
            </div><!-- /col 3 -->
            
            <!-- Col 3 -->
            <div class="col-xs-12 col-sm-6 col-md-3 col-lg-3">

              <!-- Footer Widget -->
                {if $sectionLists.$FooterSliderSecListNum.articleList|count == 0}
                {else}
                <div class="widget widget-recent-posts wow fadeInRight">
                  <a href="{$THEFULLURL}Feed/{$sectionLists.$FooterSliderSecListNum.url}" title="{$sectionLists.$FooterSliderSecListNum.name}">
                  <h5 class="widget-title" itemprop="name">{$sectionLists.$FooterSliderSecListNum.name}</h5></a><!-- SectionName -->
                  <ul class="owl-carousel latest-posts-slider">
                    {foreach from=$sectionLists.$FooterSliderSecListNum.$FooterSliderSecListType item=myMenuItem}
                    <li>
                      <figure>
                        <img src="{$FullUrlNoSlash}{$myMenuItem.FeedImage}" longdesc="{$myMenuItem.FeedItemURL}" alt="{$myMenuItem.FeedItemTitle}" class="img_object_fit_widget_side" />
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
                  <!-- Slider Nav -->
                  <div class="latest-posts-slider-navigation">
                    <span class="prev"><i class="fa fa-chevron-circle-left"></i> Prev</span>
                    <span class="next">Next <i class="fa fa-chevron-circle-right"></i></span>
                  </div>
                </div><!-- /slider -->
                {/if}<!-- /footer widget -->

            </div><!-- /col 3 -->
          </div><!-- /row -->
        </div><!-- /container -->
      </div><!-- /footer top -->
      
      <!-- Footer Bottom -->
      <div id="footer-bottom">
        <div class="container">
          <div class="row">
          
            <!-- Col 3 -->
            <div class="col-xs-12 col-sm-12 col-md-3 col-lg-3">
              <!-- Footer Logo -->
              <div class="widget widget-text">
                <div>
                  <a class="" href="/" title="{$HomePageTitle}"><!-- Edited in /config/configs/pagedataconfig.inc.php -->
                  <img src="{$FooterLogo}" alt="{$FooterLogoAlt}" /></a><!-- Edited in /config/dev/headerfooter.inc.php -->
                </div>
              </div><!-- /footer logo -->
            </div><!-- /col 3 -->
            
            <!-- Col 9 -->
            <div class="col-xs-12 col-sm-12 col-md-9 col-lg-9">
              <!-- Links/Copyright -->
              <div class="widget widget-pages">
                <ul>
                  <li><a href="#" title="Contact {$CompanyName}">Contact Us</a></li>
                  <li><a href="#" title="{$CompanyName} Help Center">Help Center</a></li>
                  <li><a href="{$SitemapURL}" title="{$CompanyName} Sitemap" target="_blank">Sitemap</a></li>
                  <li>{$CompanyName}&nbsp;
                  <span style="display:inline-block" id="{$CopyrightID}"></span> &copy; All Rights Reserved</li><!-- Edited in /config/dev/headerfooter.inc.php -->
                </ul>
              </div><!-- /links/copyright -->
            </div><!-- /col 9 -->
          </div><!-- /row -->
        </div><!-- /container -->
      </div><!-- /footer bottom -->
    </footer><!-- /main footer -->
  </div><!-- /main container -->

  <!-- Go to Top -->
  <a id="scroll-up"><i class="fa fa-angle-up"></i></a>
    
    <!--==Javascript Edited in /config/dev/headerfooter.inc.php==-->
    {$FooterJavascript}
    <!--==Pixel ID Edited in /config/dev/headerfooter.inc.php==-->
    {$FBPixelScript}
    <!--==GA Tracking ID Edited in /config/dev/headerfooter.inc.php==-->
    {$GATrackingScript}
    <!--==Twitter share button==-->
    <script async="" defer="" type="text/javascript">
      window.twttr = (function(d, s, id) {
        var js, fjs = d.getElementsByTagName(s)[0],
          t = window.twttr || {};
        if (d.getElementById(id)) return t;
        js = d.createElement(s);
        js.id = id;
        js.src = "https://platform.twitter.com/widgets.js";
        fjs.parentNode.insertBefore(js, fjs);
        t._e = [];
        t.ready = function(f) {
          t._e.push(f);
        };
        return t;
      }(document, "script", "twitter-wjs"));
    </script>
    <!--==Google+ Badge==-->
    <script type="text/javascript">
      (function() {
        var po = document.createElement('script'); po.type = 'text/javascript'; po.async = true;
        po.src = 'https://apis.google.com/js/platform.js';
        var s = document.getElementsByTagName('script')[0]; s.parentNode.insertBefore(po, s);
      })();
    </script>
    <!--==Script for Current Year Only==-->
    <div style="display:none">
      <script type='text/javascript'>
        var date = new Date();
        var year = date.getFullYear();
        document.write(year);
        $('#yearOnly').html(year);
      </script>
    </div>
    <!--==Script for Founding Year + Current Year==-->
    <div style="display:none">
      <script type='text/javascript'>
        var foundingDate = {$FoundingYear};
        var year = new Date();
        if (foundingDate == year.getFullYear()) year = year.getFullYear();
        else year = foundingDate + ' - ' + year.getFullYear();
        document.write(year);
        $('#foundYearCurYear').html(year);
      </script>
    </div>
    {$BodyLitetooltipJS}<!--==Edited in /config/dev/headerfooter.inc.php==-->
	</body>
</html>
{/strip}