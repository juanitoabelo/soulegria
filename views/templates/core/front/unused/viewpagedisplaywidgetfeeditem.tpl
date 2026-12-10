
  <div class='widgetPage main-sidebar wow fadeInLeft {$Columns12}' data-wow-delay='0.2s' itemscope='' itemtype='https://schema.org/WebPageElement'>
    <div class='widget mgb0'>
      <h6 class='heading-alt-style12 widget-title'><a class='' href='{$THEFULLURL}Feed/{$sectionLists.5.url}' title='{$sectionLists.5.name} Feed'>
        <span class='' itemprop='name'>{$sectionLists.5.name}</span></a>
      </h6>
        {foreach from=$sectionLists.5.articleListRandom item=myMenuItem}
          <!--Widget Box-->
          <a class='' href='{$myMenuItem.FeedItemURL}' title='{$myMenuItem.FeedItemTitle}' target=''>
            <div class='widgetPage-wrap {$Columns12}'>
              <!--Widget Image-->
              <img src='{$FullUrlNoSlash}{$myMenuItem.FeedImage}' longdesc='{$myMenuItem.FeedItemURL}' alt='{$myMenuItem.FeedItemTitle}' class='img_object_fit_widget_page' />
              <!--Widget Content-->
              <div class='widgetPage-content'>
                <h4 class='widgetPage-title-lg'>{$myMenuItem.FeedItemTitle|truncate:56}</h4>
                <h4 class='widgetPage-title-md'>{$myMenuItem.FeedItemTitle|truncate:42}</h4>
                <h4 class='widgetPage-title-sm'>{$myMenuItem.FeedItemTitle|truncate:48}</h4>
                <h4 class='widgetPage-title-xs'>{$myMenuItem.FeedItemTitle|truncate:45}</h4>
                <h4 class='widgetPage-title-xxs'>{$myMenuItem.FeedItemTitle|truncate:30}</h4>
                <!--Widget Description-->
                <p class='widgetPage-descrip-lg'>{$myMenuItem.FeedItemDesc|strip_tags|substr:0:270}..</p>
                <p class='widgetPage-descrip-md'>{$myMenuItem.FeedItemDesc|strip_tags|substr:0:260}..</p>
                <p class='widgetPage-descrip-sm'>{$myMenuItem.FeedItemDesc|strip_tags|substr:0:266}..</p>
                <p class='widgetPage-descrip-xs'>{$myMenuItem.FeedItemDesc|strip_tags|substr:0:160}..</p>
                <p class='widgetPage-descrip-xxs'>{$myMenuItem.FeedItemDesc|strip_tags|substr:0:226}..</p>
                <p class='widgetPage-descrip-xxxs'>{$myMenuItem.FeedItemDesc|strip_tags|substr:0:264}..</p>
                <p class='widgetPage-descrip-xxxxs'>{$myMenuItem.FeedItemDesc|strip_tags|substr:0:248}..</p>
              </div>
            </div>
          </a><!--/widget box-->
        {/foreach}
    </div>
  </div>
