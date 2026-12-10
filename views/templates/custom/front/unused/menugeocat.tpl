{strip}
      <nav itemscope="" itemtype="https://schema.org/SiteNavigationElement">
        <a id="mobile-menu-button" href="#"><i class="fa fa-bars"></i></a>

        <!--== BEGIN MENU ==-->
        <ul class="menu clearfix" id="menu">
          <li class="active"><a href="/" itemprop="url">
          <span itemprop="name">Home</span></a></li>

          <!--=== BEGIN MEGAMENU LIST COLUMN ===-->
          <li class="dropdown">
            <a href="javascript:void0">Dropdown</a>
            <ul id="mega_menu" class="sections_3">
            
              <!--== Latest Articles ==-->
              {if $sectionLists.5.articleList|count >= 1}
              <li class="dropdown">
                <a href="Feed/{$sectionLists.5.url}/" itemprop="url">
                <span itemprop="name">Latest {$sectionLists.5.name}</span>
                </a>
                
                {if $sectionLists.5.articleList|count == 0}{else}
                <ul class="mega_menu items_3 list_1">
                
                  <!-- Feature Boxes 3 -->
                  {foreach from=$sectionLists.5.articleListRecentThree item=myMenuItem}
                  <li>
                    <a href="{$myMenuItem.FeedItemURL}">
                      <div class="img_wrap">
                        <img src="{$myMenuItem.FeedImage}" alt="{$myMenuItem.FeedItemTitle}" />
                      </div>
                      <h5>{$myMenuItem.FeedItemTitle|truncate:22}</h5>
                    </a>
                  </li><!-- /feature boxes loop -->
                  {/foreach}
                  
                </ul><!-- /mega_menu flyout -->
                {/if}<!-- /if articleList|count == 0 -->
              </li><!-- /latest articles dropdown -->
              {else}{/if}<!-- /if articleList|count >= 1 -->


              <!--== Latest Articles ==-->
              {if $sectionLists.5.articleList|count >= 1}
              <li class="dropdown">
                <a href="Feed/{$sectionLists.5.url}/" itemprop="url">
                <span itemprop="name">Latest {$sectionLists.5.name}</span>
                </a>
                
                {if $sectionLists.5.articleList|count == 0}{else}
                <ul class="mega_menu items_3 list_2">
                
                  <!-- Feature Boxes 3 -->
                  {foreach from=$sectionLists.5.articleListRandomThree item=myMenuItem}
                  <li>
                    <a href="{$myMenuItem.FeedItemURL}">
                      <div class="img_wrap">
                        <img src="{$myMenuItem.FeedImage}" alt="{$myMenuItem.FeedItemTitle}" />
                      </div>
                      <h5>{$myMenuItem.FeedItemTitle|truncate:22}</h5>
                    </a>
                  </li><!-- /feature boxes loop -->
                  {/foreach}
                  
                </ul><!-- /mega_menu flyout -->
                {/if}<!-- /if articleList|count == 0 -->
              </li><!-- /latest articles dropdown -->
              {else}{/if}<!-- /if articleList|count >= 1 -->


              <!--== Latest Articles ==-->
              {if $sectionLists.5.articleList|count >= 1}
              <li class="dropdown">
                <a href="Feed/{$sectionLists.5.url}/" itemprop="url">
                <span itemprop="name">Latest {$sectionLists.5.name}</span>
                </a>
                
                {if $sectionLists.5.articleList|count == 0}{else}
                <ul class="mega_menu items_3 list_3">
                
                  <!-- Feature Boxes 3 -->
                  {foreach from=$sectionLists.5.articleListRecentThree item=myMenuItem}
                  <li>
                    <a href="{$myMenuItem.FeedItemURL}">
                      <div class="img_wrap">
                        <img src="{$myMenuItem.FeedImage}" alt="{$myMenuItem.FeedItemTitle}" />
                      </div>
                      <h5>{$myMenuItem.FeedItemTitle|truncate:22}</h5>
                    </a>
                  </li><!-- /feature boxes loop -->
                  {/foreach}
                  
                </ul><!-- /mega_menu flyout -->
                {/if}<!-- /if articleList|count == 0 -->
              </li><!-- /latest articles dropdown -->
              {else}{/if}<!-- /if articleList|count >= 1 -->

            </ul><!-- /mega_menu sections_3 -->
          </li><!-- /mega_menu list column -->
          

          
          
          <li class="dropdown">
            <!--== ListTitle ==-->
            <a href="javascript:void0">Pages</a>
            <ul>
              <li><a href="about-us.html" itemprop="url">
              <span itemprop="name">About us</span></a></li>
              <li><a href="services.html" itemprop="url">
              <span itemprop="name">Services</span></a></li>
              <li><a href="single-service.html" itemprop="url">
              <span itemprop="name">Single service</span></a></li>
              <li class="dropdown">
                <a href="#" itemprop="url">
                <span itemprop="name">Special pages</span></a>
                <ul>
                  <li><a href="error-404.html" itemprop="url">
                  <span itemprop="name">Error 404</span></a></li>
                  <li><a href="maintenance.html" itemprop="url">
                  <span itemprop="name">Maintenance</span></a></li>
                  <li><a href="coming-soon.html" itemprop="url">
                  <span itemprop="name">Coming soon</span></a></li>
                  <li><a href="faq.html" itemprop="url">
                  <span itemprop="name">FAQ</span></a></li>
                  <li><a href="search-results.html" itemprop="url">
                  <span itemprop="name">Search results</span></a></li>
                </ul>
              </li>
              <li class="dropdown">
                <a href="#" itemprop="url">
                <span itemprop="name">Samples pages</span></a>
                <ul>
                  <li><a href="no-sidebar.html" itemprop="url">
                  <span itemprop="name">No sidebar</span></a></li>
                  <li><a href="right-sidebar.html" itemprop="url">
                  <span itemprop="name">Right sidebar</span></a></li>
                  <li><a href="left-sidebar.html" itemprop="url">
                  <span itemprop="name">Left sidebar</span></a></li>
                  <li><a href="fluid-page.html" itemprop="url">
                  <span itemprop="name">Fluid page</span></a></li>
                  <li><a href="boxed-page.html" itemprop="url">
                  <span itemprop="name">Boxed page</span></a></li>
                </ul>
              </li>
            </ul>
          </li>
          <li class="dropdown">

            <!--== ListTitle ==-->
            <a href="javascript:void0">Resources</a>
            <ul>

              {if $showStates == true}
              <li class="dropdown">
                <a href="/g/Example-GeoCategory/" itemprop="url">
                <span itemprop="name">Example GeoCategory One</span></a>
              </li>

              <li class="dropdown">
                <a href="/g/Example-GeoCategory-Two/" itemprop="url">
                <span itemprop="name">Example GeoCategory Two</span></a>
              </li>
              {else}
              <li class="dropdown">
                <a href="/g/Example-GeoCategory/{$regionurlpart}/" itemprop="url">
                <span itemprop="name">Example GeoCategory One</span></a>
              </li>

              <li class="dropdown">
                <a href="/g/Example-GeoCategory-Two/{$regionurlpart}/" itemprop="url">
                <span itemprop="name">Example GeoCategory Two</span></a>
              </li>
              {/if}
            </ul>
          </li>
          <li class="dropdown">

            <!--== ListTitle ==-->
            <a href="javascript:void0">Blog</a>
            <ul>
              <li><a href="blog-right-sidebar.html" itemprop="url">
              <span itemprop="name">Blog right sidebar</span></a></li>
              <li><a href="blog-left-sidebar.html" itemprop="url">
              <span itemprop="name">Blog left sidebar</span></a></li>
              <li><a href="blog-no-sidebar.html" itemprop="url">
              <span itemprop="name">Blog no sidebar</span></a></li>
              <li class="dropdown">
                <a href="#" itemprop="url">
                <span itemprop="name">Blog post</span></a>
                <ul>
                  <li><a href="blog-post-right-sidebar.html" itemprop="url">
                  <span itemprop="name">Blog post right sidebar</span></a></li>
                  <li><a href="blog-post-left-sidebar.html" itemprop="url">
                  <span itemprop="name">Blog post left sidebar</span></a></li>
                  <li><a href="blog-post-no-sidebar.html" itemprop="url">
                  <span itemprop="name">Blog post no sidebar</span></a></li>
                </ul>
              </li>
            </ul>
          </li>
          <li class="dropdown">

            <!--== ListTitle ==-->
            <a href="javascript:void0">Contact</a>
            <ul>
              <li><a href="contact.html" itemprop="url">
              <span itemprop="name">Contact 1</span></a></li>
              <li><a href="contact-2.html" itemprop="url">
              <span itemprop="name">Contact 2</span></a></li>
            </ul>
          </li>

          <li class="search">
            <a href="#"><i class="fa fa-search"></i></a>
            <div id="search-form-container">
              <form id="search-form" action="#">
                <input id="search" type="search" name="search" placeholder="Enter keywords..." />
                <input id="search-submit" type="submit" value="" />
              </form>
            </div>
          </li>
        </ul>
      </nav><!-- /main navigation -->
{/strip}