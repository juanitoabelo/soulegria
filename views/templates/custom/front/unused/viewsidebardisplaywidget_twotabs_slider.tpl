{strip}
<div class="clearboth"></div>
<!-- Two Tabs Widget -->
<div class="widget tabs style-2">

  <!-- Tabs Navigation -->
  <ul class="nav nav-tabs">
    <li class="nav-item"><a class="nav-link active" id="left" href="#tab-1-1" data-toggle="tab">{$sectionLists.00.name|wordwrap:12:'<br />'}</a></li>
    <li class="nav-item"><a class="nav-link" id="right" href="#tab-1-2" data-toggle="tab">{$sectionLists.00.name|wordwrap:12:'<br />'}</a></li>
  </ul>
  
  <!-- Widget Tab Content -->
  <div class="tab-content">
  
    <!-- Widget #1 Tab Pane
    ========================================-->
    <div class="tab-pane fade show active" id="tab-1-1">
      <div class="row">
        <div class="col-12 col-lg-12">

          <!-- WIDGET #1-->
          {if $sectionLists.00.articleList|count == 0}{else}
          <div class="widget widget-recent-posts animated fadeInUp delay_5ms">
            <h5 class="widget-title" itemprop="name"><!-- SectionName -->
              <a href="/Feed/{$sectionLists.00.url}" title="{$sectionLists.00.name} Feed">{$sectionLists.00.name}</a>
            </h5>
            
            <!-- Slider Box -->
            <ul id="slider_nav1" class="owl-carousel latest-posts-slider">
              {foreach from=$sectionLists.00.articleListRandomThree item=myMenuItem}
              <li class="">
                <div class="row">
                  <div class="col-12 col-md-4 col-lg-12">
                    <a class="" href="{$myMenuItem.FeedItemURL}" title="{$myMenuItem.FeedItemTitle}">
                    <img data-src="{$myMenuItem.FeedImage}" alt="{$myMenuItem.FeedItemTitle}" class="img_object_fit_widget_side lazyOwl" /></a>
                    {if $articleDetails.PostDate == ''}{else}
                    <div class="date">{$myMenuItem.CreatedDate|date_format:"%d"}
                      <small>{$myMenuItem.CreatedDate|date_format:"%B"}</small>
                    </div>
                    {/if}
                  </div><!-- /col 4 -->
                  
                  <div class="col-12 col-md-8 col-lg-12">
                    <h4 class="">
                      <a class="post-title" href="{$myMenuItem.FeedItemURL}" title="{$myMenuItem.FeedItemTitle}">
                      {$myMenuItem.FeedItemTitle|truncate:60}</a>
                    </h4>
                    <p class="">{$myMenuItem.FeedItemDesc|wordwrap|truncate:165}</p>
                  </div><!-- /col 8 -->
                </div><!-- /row -->
                <a class="btn-link" href="{$myMenuItem.FeedItemURL}" title="{$myMenuItem.FeedItemTitle}">Read more</a>
              </li>
              {/foreach}
            </ul>
            
            <!-- Post Nav Slider -->
            <div class="latest-posts-slider-navigation">
              <span class="prev">Prev</span>
              <span class="next">Next</span>
            </div>
						{literal}
						<script type="text/javascript">
							// Script for slider widget
							$(document).ready(function() {
								$("#slider_nav1.owl-carousel.latest-posts-slider").owlCarousel({
									singleItem: true,
									autoPlay: 5500,
									slideSpeed: 300,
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
          </div><!-- /widget -->
          {/if}
        </div><!-- /col -->
      </div><!-- /row -->
    </div><!-- /widget #1 tab pane -->
    
    <!-- Widget #2 Tab Pane
    =================================-->
    <div class="tab-pane fade" id="tab-1-2">
      <div class="row">
        <div class="col-12">

          <!-- WIDGET #2 -->
          {if $sectionLists.00.articleList|count == 0}{else}
          <div class="widget widget-recent-posts animated fadeInUp delay_5ms">
            <h5 class="widget-title" itemprop="name"><!-- SectionName -->
              <a href="/Feed/{$sectionLists.00.url}" title="{$sectionLists.00.name} Feed">{$sectionLists.00.name}</a>
            </h5>
            
            <!-- Slider Box -->
            <ul id="slider_nav2" class="owl-carousel latest-posts-slider">
              {foreach from=$sectionLists.00.articleListRandomThree item=myMenuItem}
              <li class="">
                <div class="row">
                  <div class="col-12 col-md-4 col-lg-12">
                    <a class="" href="{$myMenuItem.FeedItemURL}" title="{$myMenuItem.FeedItemTitle}">
                    <img data-src="{$myMenuItem.FeedImage}" alt="{$myMenuItem.FeedItemTitle}" class="img_object_fit_widget_side lazyOwl" /></a>
                    {if $articleDetails.PostDate == ''}{else}
                    <div class="date">{$myMenuItem.CreatedDate|date_format:"%d"}
                      <small>{$myMenuItem.CreatedDate|date_format:"%B"}</small>
                    </div>
                    {/if}
                  </div><!-- /col 4 -->
                  
                  <div class="col-12 col-md-8 col-lg-12">
                    <h4 class="">
                      <a class="post-title" href="{$myMenuItem.FeedItemURL}" title="{$myMenuItem.FeedItemTitle}">
                      {$myMenuItem.FeedItemTitle|truncate:60}</a>
                    </h4>
                    <p class="">{$myMenuItem.FeedItemDesc|wordwrap|truncate:165}</p>
                  </div><!-- /col 8 -->
                </div><!-- /row -->
                <a class="btn-link" href="{$myMenuItem.FeedItemURL}" title="{$myMenuItem.FeedItemTitle}">Read more</a>
              </li>
              {/foreach}
            </ul>
            
            <!-- Post Nav Slider -->
            <div class="latest-posts-slider-navigation">
              <span class="prev">Prev</span>
              <span class="next">Next</span>
            </div>
						{literal}
						<script type="text/javascript">
							// Script for slider widget
							$(document).ready(function() {
								$("#slider_nav2.owl-carousel.latest-posts-slider").owlCarousel({
									singleItem: true,
									autoPlay: 5000,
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
          </div><!-- /widget -->
          {/if}
        </div><!-- /col -->
      </div><!-- /row -->
    </div><!-- /widget #2 tab pane -->
    
  </div><!-- /widget tab content -->
</div><!-- /widget nav tabs -->
{/strip}