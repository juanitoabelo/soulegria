{strip}
<!-- Listings page post/widgets -->
{if $showStates == false}
  {if $resultList|count == 0}{else}
		{if $myResult.ListingTitle != ''}
    <!-- Listings Heading -->
    <div class="widget widget-recent-posts animated fadeInUp delay_5ms">
      <h6 class="widget-title" itemprop="name">Additional Topic Resources</h6>
      
      <div class="row">
        <div class="col-12">
          <!-- Free Listings Wrapper -->
          <ul class="">
            {foreach from=$resultList item=myResult}
            {if $myResult.IsLandingPage == 1}{else}
            <li class="">
              <div class="row">
                <div class="col-12 col-md-4 col-lg-12">
                  <!-- Listings Featured Image -->
                  {if $myResult.FeedImage != ''}
                  <img class="img_object_fit_widget_side bdr1-lgry lazyload" data-src="{$myResult.FeedImage}" alt="{$myResult.ListingTitle}" title="{$myResult.ListingTitle}" />
                  {else}
                  <img class="img_object_fit_widget_side lazyload" data-src="/local/rfimg/image-placeholder.png" alt="{$myResult.ListingTitle}" title="{$myResult.ListingTitle}" />
                  {/if}<!-- /if $myResult.FeedImage != '' -->
                </div>
                <div class="col-12 col-md-8 col-lg-12">
                  <!-- Listings Title -->
                  <h4 class="">
                    <a class="post-title" href="{$myResult.ListingURL}" title="{$myResult.ListingTitle}">{$myResult.ListingTitle}</a>
                  </h4>
                  <p class="">{$myResult.ListingDesc|wordwrap|strip_tags|substr:0:165}..</p>
                </div>
              </div>
              <a class="btn-link" href="{$myResult.ListingURL}" title="{$myResult.ListingTitle}">Read more..</a>
            </li>
            {/if}<!-- /if $myResult.IsLandingPage == 1 -->
            {/foreach}
          </ul>
        </div><!-- /col -->
      </div><!-- /row -->
    </div>
		{/if}<!-- /if $myResult.ListingTitle != '' -->
  {/if}<!-- /if $resultList|count == 0 -->
{/if}<!-- /if $showStates == false -->
{/strip}