{strip}

{if $tgCount > 0}
<!--== Topic Group Widget (for GeoPage) ==-->
<div id="tg_widget" class="widget widget-recent-posts animated fadeInUp delay_5ms">
  <h6 class="widget-title" itemprop="name">{$WidgTopicGroupTitle}</h6>

  <div class="row">
    <div class="col-12">
      <ul id="tg_slider" class="owl-carousel latest-posts-slider">

        {foreach from=$tgList item=myMenuItem}
        <li>
          <div class="row">
            <div class="col-12 col-md-4 col-lg-12">
              <a href="/SearchTopicGroup/{$myMenuItem.DomainKey}/" title="{$myMenuItem.GroupName}">
								<img class="img_object_fit_widget_side lazyOwl" data-src="{$myMenuItem.FeedImage}" alt="{$myMenuItem.GroupName}" />
							</a>
            </div><!-- /.col -->

            <div class="col-12 col-md-8 col-lg-12">
              <h4>
                <a class="post-title" href="/SearchTopicGroup/{$myMenuItem.DomainKey}/" title="{$myMenuItem.GroupName}">{$myMenuItem.GroupName|truncate:60}</a>
              </h4>
              <p>{$myMenuItem.GroupDesc|strip_tags|wordwrap|truncate:165}</p>
            </div><!-- /.col -->
          </div><!-- /.row -->
          <a class="btn-link" href="/SearchTopicGroup/{$myMenuItem.DomainKey}/" title="{$myMenuItem.GroupName}">Read more</a>
        </li>
        {/foreach}
      </ul><!--/.latest-posts-slider-->

			{if $tgCount > 1}
      <!-- slider nav -->
      <div class="latest-posts-slider-navigation">
        <span class="prev"><i class="fal fa-chevron-left"></i> Prev</span>
        <span class="next">Next <i class="fal fa-chevron-right"></i></span>
      </div>
			{/if}
      {literal}
      <script type="text/javascript">
				// Script for slider widget
        $(document).ready(function() {
          $("#tg_slider.owl-carousel.latest-posts-slider").owlCarousel({
            singleItem: true,
            autoPlay: 5500,
            slideSpeed: 350,
            stopOnHover: true,
						lazyLoad: true,
            mouseDrag: true,
            touchDrag: true,
            navigation: false,
            navigationText: false,
            pagination: false,
            paginationNumbers: false,
            transitionStyle: false
          });
        });
      </script>
      {/literal}
    </div><!-- /.col -->
  </div><!-- /.row -->
</div><!-- /.widget-recent-posts -->
{/if}

{/strip}