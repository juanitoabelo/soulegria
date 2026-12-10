
  <div class='main-sidebar widgetSide {$WidgetColumns} wow fadeInLeft' data-wow-delay='0.2s' itemscope='' itemtype='https://schema.org/WebPageElement'>
    <div class='widget'>
      <h6 class='heading-alt-style12 widget-title'>
        <a class='' href='{$authorDetails.AuthorURL}Articles/' title='Latest by {$authorDetails.FirstName} {$authorDetails.LastName}'>
        <span class='' itemprop='name'>Latest by {$authorDetails.FirstName} {$authorDetails.LastName}</span></a>
      </h6>
      {foreach from=$authorList item=myMenuItem}
        <!--Widget Box-->
        <a class='' href='{$myMenuItem.FeedItemURL}' title='{$myMenuItem.FeedItemTitle}' target=''>
          <div class='widgetwrap {$Columns12}'>
            <!--Widget Image-->
            <img src='{$FullUrlNoSlash}{$myMenuItem.FeedImage}' longdesc='{$myMenuItem.FeedItemURL}' alt='{$myMenuItem.FeedItemTitle}' class='img_object_fit_widget_side' />
            <!--Widget Content-->
            <div class='widgetcontent'>
              <h4 class='widgettitle-lg'>{$myMenuItem.FeedItemTitle|truncate:58}</h4>
              <h4 class='widgettitle-md'>{$myMenuItem.FeedItemTitle|truncate:44}</h4>
              <h4 class='widgettitle-sm'>{$myMenuItem.FeedItemTitle|truncate:48}</h4>
              <h4 class='widgettitle-xs'>{$myMenuItem.FeedItemTitle|truncate:45}</h4>
              <h4 class='widgettitle-xxs'>{$myMenuItem.FeedItemTitle|truncate:30}</h4>
              <!--Widget Description-->
              <p class='widgetdescrip-lg'>{$myMenuItem.FeedItemDesc|strip_tags|substr:0:165}..</p>
              <p class='widgetdescrip-md'>{$myMenuItem.FeedItemDesc|strip_tags|substr:0:168}..</p>
              <p class='widgetdescrip-sm'>{$myMenuItem.FeedItemDesc|strip_tags|substr:0:260}..</p>
              <p class='widgetdescrip-xs'>{$myMenuItem.FeedItemDesc|strip_tags|substr:0:276}..</p>
              <p class='widgetdescrip-xxs'>{$myMenuItem.FeedItemDesc|strip_tags|substr:0:226}..</p>
              <p class='widgetdescrip-xxxs'>{$myMenuItem.FeedItemDesc|strip_tags|substr:0:242}..</p>
              <p class='widgetdescrip-xxxxs'>{$myMenuItem.FeedItemDesc|strip_tags|substr:0:216}..</p>
            </div>
          </div>
        </a><!--/widget box-->
      {/foreach}
    </div>
  </div>

