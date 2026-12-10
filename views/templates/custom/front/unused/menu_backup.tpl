{strip}
      <nav itemscope="" itemtype="https://schema.org/SiteNavigationElement">
        <meta itemprop="name" content="{$CompanyName} main navigation" />
        <a id="mobile-menu-button" class="mobile-menu-button" href="#"><i class="far fa-bars"></i></a>

        <!--== Begin Menu ==-->
        <ul class="menu clearfix" id="menu">

          <!-- GeoCategory Pages -->
          <li class="dropdown geocat">
            <a href="javascript:void(0)">GeoTargeting</a>
            <ul class="geocategory">
              <!-- state page -->
              <li><a href="/g/Book-Stores/California-CA/">Sample State Page</a></li>
              <!-- city page -->
              <li><a href="/g/Book-Stores/San-Diego-California-CA/">Sample City Page</a></li>
            </ul><!-- /.geocategory -->
          </li><!-- /.dropdown -->

          <!-- Articles -->
          <li class="dropdown article">
            <a href="javascript:void(0)">Articles</a>
            <ul class="articles">
              <!-- blog posts -->
              {if $sectionLists.5.articleList|count >= 2}
              <li class="dropdown">
                <a href="javascript:void(0)">Blog Posts</a>
                <ul class="blog_posts">
                  {foreach from=$sectionLists.5.articleListRecentThree item=myMenuItem}
                  <li><a href="{$myMenuItem.FeedItemURL}">{$myMenuItem.FeedItemTitle|truncate:32}</a></li>
                  {/foreach}
                </ul>
              </li>
              {else}{/if}
              <!-- subtopic posts -->
              {if $sectionLists.4.articleList|count >= 2}
              <li class="dropdown subtopic">
                <a href="javascript:void(0)">SubTopic Posts</a>
                <ul class="subtopic_posts">
                  {foreach from=$sectionLists.4.articleListRandomThree item=myMenuItem}
                  <li><a href="{$myMenuItem.FeedItemURL}">{$myMenuItem.FeedItemTitle|truncate:32}</a></li>
                  {/foreach}
                </ul>
              </li>
              {else}{/if}
              <!-- topic pages -->
              <li class="dropdown topic">
                <a href="javascript:void(0)">Topic Pages</a>
                <ul class="topic_pages">
                  <li><a href="/SearchTopicGroup/Sample-Topic-One/">Sample Topic One</a></li>
                  <li><a href="/SearchTopicGroup/Sample-Topic-Two/">Sample Topic Two</a></li>
                  <li><a href="/SearchTopicGroup/Sample-Topic-Three/">Sample Topic Three</a></li>
                </ul>
              </li>
            </ul><!-- /ul.articles -->
          </li><!-- /.dropdown -->

          <!-- Other Pages -->
          <li class="dropdown page">
            <a href="javascript:void(0)">Pages</a>
            <ul class="pages">
              <!-- article feed -->
              <li><a href="/Feed/Latest-Articles/">Feed Blog Page</a></li>
              <!-- author feed -->
              <li><a href="/Author/Mark-Sampson-199/">Author Blog Page</a></li>
              <!-- glossary page -->
              <li><a href="/Glossary/Jargon/">Glossary Page</a></li>
            </ul><!-- /ul.pages -->
          </li><!-- /.dropdown -->

          <!-- Contact -->
          <li class="contact"><a href="/Contact/">Contact</a></li>

          <!-- Login -->
          <li class="login hides_992"><a href="/login/" target="_blank">
          <i class="far fa-sign-in" aria-hidden="true"></i> Login</a></li>

          {*
          <!-- Sample MenuItem -->
          <li><a href="pageURL">MenuItem</a></li>

          <!-- Sample ListTitle -->
          <li class="dropdown">
            <a href="javascript:void(0)">ListTitle</a>
            <ul class="ListTitle">
              <!-- listitem -->
              <li><a href="pageURL">ListItem</a></li>
              <!-- listitem -->
              <li><a href="pageURL">ListItem</a></li>
              <!-- listitem -->
              <li><a href="pageURL">ListItem</a></li>
              <!-- listitem -->
              <li><a href="pageURL">ListItem</a></li>
              <!-- listitem -->
              <li><a href="pageURL">ListItem</a></li>
            </ul>
          </li><!-- /.dropdown -->
          *}

          {*
          <li class="search">
            <a href="#"><i class="far fa-search"></i></a>
            <div id="search-form-container">
              <form id="search-form" action="#">
                <input id="search" type="search" name="search" placeholder="Enter keywords..." />
                <input id="search-submit" type="submit" value="" />
              </form>
            </div>
          </li>
          *}

        </ul>
      </nav><!-- /main navigation -->
{/strip}