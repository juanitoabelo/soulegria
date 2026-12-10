{if $tgCount > 0}
  <div class='widgetPage main-sidebar wow fadeInLeft {$Columns12}' data-wow-delay='0.2s' itemscope='' itemtype='https://schema.org/WebPageElement'>
    <div class='widget mgb0'>
      <h6 class='heading-alt-style12 widget-title'><a class='' href='{$WidgGeoCatParentFeedLink}' title='{$WidgGeoCatParentFeedLinkTitle}'>
      <span class='' itemprop='name'>{$WidgGeoCatParentTitle}</span></a>
      </h6>
        {foreach from=$tgList item=myMenuItem}
          <!--Widget Box-->
          <a class='' href='{$THEFULLURL}SearchTopicGroup/{$myMenuItem.DomainKey}/' title='{$myMenuItem.GroupName}' target=''>
            <div class='widgetPage-wrap {$Columns12}'>
              <!--Widget Image-->
              <img src='{$FullUrlNoSlash}{$myMenuItem.FeedImage}' longdesc='{$THEFULLURL}SearchTopicGroup/{$myMenuItem.DomainKey}/' alt='{$myMenuItem.GroupName}' class='img_object_fit_widget_page' />
              <!--Widget Content-->
              <div class='widgetPage-content'>
                <h4 class='widgetPage-title-lg'>{$myMenuItem.GroupName|truncate:56}</h4>
                <h4 class='widgetPage-title-md'>{$myMenuItem.GroupName|truncate:42}</h4>
                <h4 class='widgetPage-title-sm'>{$myMenuItem.GroupName|truncate:48}</h4>
                <h4 class='widgetPage-title-xs'>{$myMenuItem.GroupName|truncate:45}</h4>
                <h4 class='widgetPage-title-xxs'>{$myMenuItem.GroupName|truncate:30}</h4>
                <!--Widget Description-->
                <p class='widgetPage-descrip-lg'>{$myMenuItem.GroupDesc|strip_tags|substr:0:270}..</p>
                <p class='widgetPage-descrip-md'>{$myMenuItem.GroupDesc|strip_tags|substr:0:260}..</p>
                <p class='widgetPage-descrip-sm'>{$myMenuItem.GroupDesc|strip_tags|substr:0:266}..</p>
                <p class='widgetPage-descrip-xs'>{$myMenuItem.GroupDesc|strip_tags|substr:0:160}..</p>
                <p class='widgetPage-descrip-xxs'>{$myMenuItem.GroupDesc|strip_tags|substr:0:226}..</p>
                <p class='widgetPage-descrip-xxxs'>{$myMenuItem.GroupDesc|strip_tags|substr:0:264}..</p>
                <p class='widgetPage-descrip-xxxxs'>{$myMenuItem.GroupDesc|strip_tags|substr:0:248}..</p>
              </div>
            </div>
          </a><!--/widget box-->
        {/foreach}
    </div>
  </div>
{/if}