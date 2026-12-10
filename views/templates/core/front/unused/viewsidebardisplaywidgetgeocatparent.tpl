{if $tgCount > 0}
  <div class='main-sidebar widgetSide {$WidgetColumns} wow fadeInLeft' data-wow-delay='0.2s' itemscope='' itemtype='https://schema.org/WebPageElement'>
    <div class='widget'>
      <h6 class='heading-alt-style12 widget-title'><a class='' href='{$WidgGeoCatParentFeedLink}' title='{$WidgGeoCatParentFeedLinkTitle}'>
      <span class='' itemprop='name'>{$WidgGeoCatParentTitle}</span></a>
      </h6>
      {foreach from=$tgList item=myMenuItem}
        <!--Widget Box-->
        <a class='' href='{$THEFULLURL}SearchTopicGroup/{$myMenuItem.DomainKey}/' title='{$myMenuItem.GroupName}' target=''>
          <div class='widgetwrap {$Columns12}'>
            <!--Widget Image-->
            <img src='{$FullUrlNoSlash}{$myMenuItem.FeedImage}' longdesc='{$THEFULLURL}SearchTopicGroup/{$myMenuItem.DomainKey}/' alt='{$myMenuItem.GroupName}' class='img_object_fit_widget_side' />
            <!--Widget Content-->
            <div class='widgetcontent'>
              <h4 class='widgettitle-lg'>{$myMenuItem.GroupName|truncate:58}</h4>
              <h4 class='widgettitle-md'>{$myMenuItem.GroupName|truncate:44}</h4>
              <h4 class='widgettitle-sm'>{$myMenuItem.GroupName|truncate:48}</h4>
              <h4 class='widgettitle-xs'>{$myMenuItem.GroupName|truncate:45}</h4>
              <h4 class='widgettitle-xxs'>{$myMenuItem.GroupName|truncate:30}</h4>
              <!--Widget Description-->
              <p class='widgetdescrip-lg'>{$myMenuItem.GroupDesc|strip_tags|substr:0:165}..</p>
              <p class='widgetdescrip-md'>{$myMenuItem.GroupDesc|strip_tags|substr:0:168}..</p>
              <p class='widgetdescrip-sm'>{$myMenuItem.GroupDesc|strip_tags|substr:0:260}..</p>
              <p class='widgetdescrip-xs'>{$myMenuItem.GroupDesc|strip_tags|substr:0:276}..</p>
              <p class='widgetdescrip-xxs'>{$myMenuItem.GroupDesc|strip_tags|substr:0:226}..</p>
              <p class='widgetdescrip-xxxs'>{$myMenuItem.GroupDesc|strip_tags|substr:0:242}..</p>
              <p class='widgetdescrip-xxxxs'>{$myMenuItem.GroupDesc|strip_tags|substr:0:216}..</p>
            </div>
          </div>
        </a><!--/widget box-->
      {/foreach}
    </div>
  </div>
{/if}
