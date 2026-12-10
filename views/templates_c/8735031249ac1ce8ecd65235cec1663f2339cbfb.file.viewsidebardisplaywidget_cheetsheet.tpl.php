<?php /* Smarty version Smarty3-RC3, created on 2019-07-27 14:17:19
         compiled from "/var/www/html/canopy/views/templates//custom/front/viewsidebardisplaywidget_cheetsheet.tpl" */ ?>
<?php /*%%SmartyHeaderCode:5097446745c3bbf166cf5e0-02575263%%*/if(!defined('SMARTY_DIR')) exit('no direct access allowed');
$_smarty_tpl->decodeProperties(array (
  'file_dependency' => 
  array (
    '8735031249ac1ce8ecd65235cec1663f2339cbfb' => 
    array (
      0 => '/var/www/html/canopy/views/templates//custom/front/viewsidebardisplaywidget_cheetsheet.tpl',
      1 => 1554925899,
    ),
  ),
  'nocache_hash' => '5097446745c3bbf166cf5e0-02575263',
  'function' => 
  array (
  ),
  'has_nocache_code' => false,
)); /*/%%SmartyHeaderCode%%*/?>

<style type="text/css">
#page-content.article .widget#cheet_sheet ul li span.fntwgt6,
#page-content.article .widget#cheet_sheet ul li ul li span.fntwgt6{position: relative;font-size:14px;line-height:1.2;bottom: 4px}
#page-content.article .widget#cheet_sheet ul li,
#page-content.article .widget#cheet_sheet ul li ul li{font-size:13px;font-style:italic;line-height:1.2;padding-bottom:10px}
#page-content.article .widget#cheet_sheet ul.sample li.codes{position:relative;font-size:15px;font-weight:400;padding:2px 0;bottom:0;color:#777}
#page-content.article .widget#cheet_sheet ul.sample i.code{position:relative;font-size:12px;font-weight:400;padding:6px 1px;bottom:0;color:#337ab7}
#page-content.article .widget#cheet_sheet i.parent,
#page-content.article .widget#cheet_sheet i.state,
#page-content.article .widget#cheet_sheet i.city{display:inline!important;position:relative;font-size:12px!important;font-weight:600;color:#fff;border-radius:75px;margin:0 auto 0;padding:3px 8px;top:-3px}
#page-content.article .widget#cheet_sheet i.parent{background-color:#f0ad4e}
#page-content.article .widget#cheet_sheet i.state{background-color:#337ab7}
#page-content.article .widget#cheet_sheet i.city{background-color:#5cb85c}
</style>
<!--=== Cheat Sheet Widget ===--><div class="widget widget-recent-posts" id="cheet_sheet"><h6 class="textalignc widget-title" itemprop="name">GeoCategory <br class="hidden-xs hidden-sm" />Shortcodes <br class="hidden-xs hidden-sm" />Cheat-Sheet</h6><div class="row"><div class="col-12"><p class="">Because of the nature of Canopy's GeoCategory pages, and how it's programmed for <i class="emph">'automated'</i> replication, there are certain 'limitations' with the <span class="emph">regional</span> (state and city) pages. These limitations caused an inability to have <span class="emph">unique content</span> on one region page (that wouldn't display on all other regional pages).</p><p class="">These limitations called for additional programming to allow the author to have more <i class="emph">control</i> over content and links desirable for one regional page, but not other regional pages. Hence, the <span class="emph">'shortcodes'</span> (or variable tags) seen below.</p><ul class="li-none"><li><i class="parent">P</i> = <i class="">Functional on 'parent' page</i></li><li><i class="state">S</i> = <i class="">Functional on 'state' page</i></li><li><i class="city">C</i> = <i class="">Functional on 'city' page</i></li></ul><hr class="" /><p class=""><span class="emph">You may use any of the shortcodes below in the text editor of the GeoCategory pages admin.</span></p><ul class="li-none"><li><span class="fntwgt6">~region~ <i class="mgl5 state">S</i> <i class="city">C</i></span><ul class=""><li>This shortcode tag functions as a variable for any state or city within your region database (such as California or Denver).</li><li>This shortcode <i class="fntwgt6">can be used in headings</i>, <i class="fntwgt6">text content</i>, as well as <i class="fntwgt6">within html meta/attribute values</i> (such as title, name, or alt attributes) as a substitute for any mention of the corresponding state or city.</li></ul></li><li><span class="fntwgt6">~seoimage~ <i class="mgl5 parent">P</i> <i class="state">S</i> <i class="city">C</i></span><ul class=""><li>This shortcode tag is <i class="clr-danger">required</i> for all geocategory pages (parent, state, and city) in order to have your 'Featured Image' display.</li><li>You may place this shortcode anywhere in the text editor you see fit. Although, in most applications, having this at the top of the page looks best.</li><li><i class="emph">*Sidenote:</i> For variety among your state and/or city geocategory pages, you can overwrite the “Featured Image” for specific state or city pages. This can be done in the 'GeoCategory Images' section of your admin. You can overwrite images individually via the 'Add Image' tool.</li></ul></li><li><span class="fntwgt6">~region2inject~ <i class="mgl5 state">S</i> <i class="city">C</i></span><ul class=""><li>This shortcode tag causes the 'Region Content Box 2' (from the Region admin) to display wherever this shortcode is placed within the 'GeoCategory admin' text editor.</li><li>This gives you more control over where the 'region' content displays, versus at the bottom of the page.</li></ul></li><li><span class="fntwgt6">~statelink~ <i class="mgl5 city">C</i></span><ul class="li-none sample"><li>This shortcode tag, used as the 'href' value in an anchor tag, makes it so you can <a href="/g/Book-Stores/Anaheim-California-CA/#statelink" title="Example of ~statelink~" target="_blank">link from a city page</a> to its corresponding state page.</li><li class="codes">Example: <i class="code fal fa-chevron-left"></i>a <i class="fntwgt6">href="~statelink~"</i> title="See our state page" <i class="code fal fa-chevron-right"></i>State page<i class="code fal fa-chevron-left"></i>/a<i class="code fal fa-chevron-right"></i></li></ul></li><li><span class="fntwgt6">~regionurlpart~ <i class="mgl5 state">S</i> <i class="city">C</i></span><ul class="li-none sample"><li>This shortcode tag, used at the end of a GeoCategory url in an anchor tag, makes it so you can <a href="/g/Book-Stores/Anaheim-California-CA/#regionurlpart" title="Example of ~regionurlpart~" target="_blank">cross-link from Geo-topic to another Geo-topic</a>, while staying within the corresponding region (state or city page).</li><li class="codes">Example: <i class="code fal fa-chevron-left"></i>a <i class="fntwgt6">href="/g/my-other-geocat/~regionurlpart~"</i> title="See our other ~region~ GeoCat" <i class="code fal fa-chevron-right"></i>Our other ~region~ GeoCat<i class="code fal fa-chevron-left"></i>/a<i class="code fal fa-chevron-right"></i></li></ul></li></ul></div><!-- /col 12 --></div><!-- /row --></div><!-- /widget -->