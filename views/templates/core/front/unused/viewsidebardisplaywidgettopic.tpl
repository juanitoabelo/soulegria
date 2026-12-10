{if $tCount > 0}
  <div class='main-sidebar widgetSide {$WidgetColumns} wow fadeInLeft' data-wow-delay='0.2s' itemscope='' itemtype='https://schema.org/WebPageElement'>
    <div class='widget'>
      <h6 class='heading-alt-style12 widget-title'><a class='' href='{$WidgSubTopicFeedLink}' title='{$WidgSubTopicFeedLinkTitle}'>
      <span class='' itemprop='name'>{$WidgSubTopicTitle}</span></a>
      </h6>
      {foreach from=$tList item=myMenuItem}
        <!--Widget Box-->
        <a class='' href='{$THEFULLURL}SearchResult/q/{$myMenuItem.TopicName|replace:' ':'-'}/' title='{$myMenuItem.TopicName}' target=''>
          <div class='widgetwrap {$Columns12}'>
            <!--Widget Image-->
            <img src='{$FullUrlNoSlash}{$myMenuItem.FeedImage}' longdesc='{$THEFULLURL}SearchResult/q/{$myMenuItem.TopicName|replace:' ':'-'}/' alt='{$myMenuItem.TopicName}' class='img_object_fit_widget_side' />
            <!--Widget Content-->
            <div class='widgetcontent'>
              <h4 class='widgettitle-lg'>{$myMenuItem.TopicName|truncate:58}</h4>
              <h4 class='widgettitle-md'>{$myMenuItem.TopicName|truncate:44}</h4>
              <h4 class='widgettitle-sm'>{$myMenuItem.TopicName|truncate:48}</h4>
              <h4 class='widgettitle-xs'>{$myMenuItem.TopicName|truncate:45}</h4>
              <h4 class='widgettitle-xxs'>{$myMenuItem.TopicName|truncate:30}</h4>
              <!--Widget Description-->
              <p class='widgetdescrip-lg'>{$myMenuItem.TopicDesc|strip_tags|substr:0:165}..</p>
              <p class='widgetdescrip-md'>{$myMenuItem.TopicDesc|strip_tags|substr:0:168}..</p>
              <p class='widgetdescrip-sm'>{$myMenuItem.TopicDesc|strip_tags|substr:0:260}..</p>
              <p class='widgetdescrip-xs'>{$myMenuItem.TopicDesc|strip_tags|substr:0:276}..</p>
              <p class='widgetdescrip-xxs'>{$myMenuItem.TopicDesc|strip_tags|substr:0:226}..</p>
              <p class='widgetdescrip-xxxs'>{$myMenuItem.TopicDesc|strip_tags|substr:0:242}..</p>
              <p class='widgetdescrip-xxxxs'>{$myMenuItem.TopicDesc|strip_tags|substr:0:216}..</p>
            </div>
          </div>
        </a><!--/widget box-->
      {/foreach}
    </div>
  </div>
{/if}
