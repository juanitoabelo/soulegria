<?php /* Smarty version Smarty3-RC3, created on 2019-07-10 15:02:03
         compiled from "/var/www/html/cdp/views/templates//core/back/viewdashwelcome.tpl" */ ?>
<?php /*%%SmartyHeaderCode:16936052225d26524b553ec0-32922103%%*/if(!defined('SMARTY_DIR')) exit('no direct access allowed');
$_smarty_tpl->decodeProperties(array (
  'file_dependency' => 
  array (
    'a0fb2384bdfe7d5d893e9c905a9e2e0791ca2c94' => 
    array (
      0 => '/var/www/html/cdp/views/templates//core/back/viewdashwelcome.tpl',
      1 => 1562792309,
    ),
  ),
  'nocache_hash' => '16936052225d26524b553ec0-32922103',
  'function' => 
  array (
  ),
  'has_nocache_code' => false,
)); /*/%%SmartyHeaderCode%%*/?>

<div class="p-y-lg"></div>
  <div class="title-bar">
    <h1 class="title-bar-title mgb2" style="overflow: visible;">
      <span class="d-ib">Analytics</span>
    </h1>
    <p class="title-bar-description mgt0 mgb10">
      <span class="fntsz13">Authenticate to access your Analytics</span>
    </p>
  </div>

  <div>
	  
	  
	  <script>
(function(w,d,s,g,js,fs){
  g=w.gapi||(w.gapi={});g.analytics={q:[],ready:function(f){this.q.push(f);}};
  js=d.createElement(s);fs=d.getElementsByTagName(s)[0];
  js.src='https://apis.google.com/js/platform.js';
  fs.parentNode.insertBefore(js,fs);js.onload=function(){g.load('analytics');};
}(window,document,'script'));
</script>
	  
	  
	  <div class="row">
		  <div class="col-md-12">
		  	<div id="embed-api-auth-container"></div>
		  </div>
		  <div class="col-md-6">
		  	<div  id="chart-container"></div>
		  </div>
		  <div class="col-md-6">
		  	<div  id="chart-container-2"></div>
		  </div>
		  <div class="col-md-12">
		  	<div class="ViewSelector" id="view-selector-container"></div>
		  </div>

	  </div>
	  
	  
	  
	  <style>
		 .ViewSelector,.ViewSelector2{display:block}.ViewSelector2-item,.ViewSelector table{display:block;margin-bottom:1em;width:100%}.ViewSelector2-item>label,.ViewSelector td:first-child{font-weight:700;margin:0 .25em .25em 0;display:block}.ViewSelector2-item>select{width:100%}.ViewSelector table,.ViewSelector tbody,.ViewSelector td,.ViewSelector tr{display:block}.ViewSelector table{height:auto!important}.ViewSelector table,.ViewSelector td{width:auto!important}.ViewSelector td:last-child *{display:block;text-align:left}.ViewSelector td:last-child>div{font-weight:400;margin:0}@media (min-width:570px){.ViewSelector,.ViewSelector2{display:-webkit-box;display:-webkit-flex;display:-ms-flexbox;display:flex;margin:0 0 -1em -1em;width:-webkit-calc(100% + 1em);width:calc(100% + 1em)}.ViewSelector2-item,.ViewSelector table{-webkit-box-flex:1;-webkit-flex:1 1 -webkit-calc(100%/3 - 1em);-ms-flex:1 1 calc(100%/3 - 1em);flex:1 1 calc(100%/3 - 1em);margin-left:1em}}.ViewSelector2--stacked,.ViewSelector--stacked{display:block;margin:0;width:auto}.ViewSelector2--stacked .ViewSelector2-item,.ViewSelector--stacked table{margin-left:0}.u-visuallyHidden{border:0!important;clip:rect(1px,1px,1px,1px)!important;height:1px!important;overflow:hidden!important;padding:0!important;position:absolute!important;width:1px!important}.u-hidden{display:none}.u-block{display:block}@media (min-width:420px){.u-sm-hidden{display:none}.u-sm-block{display:block}}@media (min-width:570px){.u-md-hidden{display:none}.u-md-block{display:block}}@media (min-width:1024px){.u-lg-hidden{display:none}.u-lg-block{display:block}}.u-spaceDouble{margin:0 0 3em}
	</style>
	  
	  <script>

gapi.analytics.ready(function() {

  /**
   * Authorize the user immediately if the user has already granted access.
   * If no access has been created, render an authorize button inside the
   * element with the ID "embed-api-auth-container".
   */
  gapi.analytics.auth.authorize({
    container: 'embed-api-auth-container',
    clientid: '<?php echo $_smarty_tpl->getVariable('AnalyticsAPIID')->value;?>
'
  });


  /**
   * Create a new ViewSelector instance to be rendered inside of an
   * element with the id "view-selector-container".
   */
  var viewSelector = new gapi.analytics.ViewSelector({
    container: 'view-selector-container'
  });
  


  // Render the view selector to the page.
  viewSelector.execute();


  /**
   * Create a new DataChart instance with the given query parameters
   * and Google chart options. It will be rendered inside an element
   * with the id "chart-container".
   */
  var dataChart = new gapi.analytics.googleCharts.DataChart({
    query: {
      metrics: 'ga:sessions',
      dimensions: 'ga:date',
      'start-date': '30daysAgo',
      'end-date': 'yesterday'
    },
    chart: {
      container: 'chart-container',
      type: 'LINE',
      options: {
        width: '100%'
      }
    }
  });
  
  var dataChart2 = new gapi.analytics.googleCharts.DataChart({
    query: {
      metrics: 'ga:sessions',
      dimensions: 'ga:country',
      'start-date': '30daysAgo',
      'end-date': 'yesterday',
      'max-results': 6,
      sort: '-ga:sessions'
    },
    chart: {
      container: 'chart-container-2',
      type: 'PIE',
      options: {
        width: '100%',
        pieHole: 4/9
      }
    }
  });


  /**
   * Render the dataChart on the page whenever a new view is selected.
   */
  viewSelector.on('change', function(ids) {
    dataChart.set({query: {ids: ids}}).execute();
    dataChart2.set({query: {ids: ids}}).execute();
  });
  
  

});
</script>
	  
	  
	  
  </div>


  <div class="p-y-lg"></div>
  <div class="title-bar">
    <h1 class="title-bar-title mgb2" style="overflow: visible;">
      <span class="d-ib">Create/Add Content</span>
    </h1>
    <p class="title-bar-description mgt0 mgb10">
      <span class="fntsz13">This is where you create content that will flourish online</span>
    </p>
  </div>

  <div class="row gutter-xs">
    <div class="dashButtons">
      <a href="<?php echo $_smarty_tpl->getVariable('PageAdminPage')->value;?>
&dji=ZG9IZWxwZXIoIlZpZXdBZGRQYWdlIiwiUGFnZSIsIm91dGVyX2NvbnRlbnQiLDEsIiIsMCk7" class="dashButton btn btn-danger">Create a Page <i class="fa fa-plus" aria-hidden="true"></i></a>
    </div>
    <div class="dashButtons">
      <a href="<?php echo $_smarty_tpl->getVariable('SearchArticleAdminPage')->value;?>
&dji=ZG9IZWxwZXIoIlZpZXdBZGRBcnRpY2xlIiwiU2VhcmNoQXJ0aWNsZSIsIm91dGVyX2NvbnRlbnQiLDEsIiIsMCk7" class="dashButton btn btn-danger">Create an Article <i class="fa fa-plus" aria-hidden="true"></i></a>
    </div>
    <div class="dashButtons">
      <a href="<?php echo $_smarty_tpl->getVariable('SearchAdminPage')->value;?>
topicgroup/&dji=ZG9IZWxwZXIoIkFkZFRvcGljR3JvdXBGb3JtIiwiU2VhcmNoTGlzdGluZyIsIm91dGVyX2NvbnRlbnQiLDEsIiIsMCk7" class="dashButton btn btn-danger">Create a Topic Page <i class="fa fa-plus" aria-hidden="true"></i></a>
    </div>
    <div class="dashButtons">
      <a href="<?php echo $_smarty_tpl->getVariable('SearchAdminPage')->value;?>
topic/&dji=ZG9IZWxwZXIoIkFkZFRvcGljRm9ybSIsIlNlYXJjaExpc3RpbmciLCJvdXRlcl9jb250ZW50IiwxLCIiLDApOw==" class="dashButton btn btn-danger">Create a SubTopic Page <i class="fa fa-plus" aria-hidden="true"></i></a>
    </div>
    <div class="dashButtons">
      <a href="<?php echo $_smarty_tpl->getVariable('CategoryAdminPage')->value;?>
&dji=ZG9IZWxwZXIoIkFkZENhdEZvcm0iLCJTZWFyY2hDYXRlZ29yeSIsIm91dGVyX2NvbnRlbnQiLDEsIiIsMCk7" class="dashButton btn btn-danger">Create a GeoCategory <i class="fa fa-plus" aria-hidden="true"></i></a>
    </div>
    <div class="dashButtons">
      <a href="<?php echo $_smarty_tpl->getVariable('RegionAdminPage')->value;?>
&dji=ZG9IZWxwZXIoIkFkZFJlZ2lvbkZvcm0iLCJSZWdpb24iLCJvdXRlcl9jb250ZW50IiwxLCIiLDApOw==" class="dashButton btn btn-danger">Create a New Region <i class="fa fa-plus" aria-hidden="true"></i></a>
    </div>
    <div class="dashButtons">
      <a href="<?php echo $_smarty_tpl->getVariable('FeedAdminPage')->value;?>
&dji=ZG9IZWxwZXIoIlZpZXdBZGRGZWVkIiwiRmVlZCIsIm91dGVyX2NvbnRlbnQiLDEsIiIsMCk7" class="dashButton btn btn-danger">Create a Section <i class="fa fa-plus" aria-hidden="true"></i></a>
    </div>
    <div class="dashButtons">
      <a href="<?php echo $_smarty_tpl->getVariable('GlossaryAdminPage')->value;?>
&dji=ZG9IZWxwZXIoIkFkZEdsb3NzYXJ5Rm9ybSIsIkdsb3NzYXJ5Iiwib3V0ZXJfY29udGVudCIsMSwiIiwwKTs=" class="dashButton btn btn-danger">Create a Glossary Term <i class="fa fa-plus" aria-hidden="true"></i></a>
    </div>
  </div>

  <div class="p-y-lg"></div>
  <div class="title-bar">
    <h1 class="title-bar-title mgb2">
      <span class="d-ib">Administration</span>
    </h1>
    <p class="title-bar-description mgt0 mgb10">
      <span class="fntsz13">Change/update your profile page, add scripts or styles to the site, or view your keywords for content development.</span>
    </p>
  </div>

  <div class="row gutter-xs">
    <?php if ($_smarty_tpl->getVariable('permissions')->value['userpage']==1){?>
    <div class="dashButtons">
      <a href="<?php echo $_smarty_tpl->getVariable('UserPage')->value;?>
" class="dashButton btn btn-default">Manage Users <i class="fa fa-caret-right" aria-hidden="true"></i></a>
    </div>
    <div class="dashButtons">
      <a href="<?php echo $_smarty_tpl->getVariable('UserPage')->value;?>
&dji=ZG9IZWxwZXIoIkFkZFVzZXJGb3JtIiwiVXNlciIsIm91dGVyX2NvbnRlbnQiLDEsIiIsMCk7" class="dashButton btn btn-default">Add a User <i class="fa fa-caret-right" aria-hidden="true"></i></a>
    </div>
    <?php }?>
    <?php if ($_smarty_tpl->getVariable('GoogleSheetsContentPlan')->value!=''){?>
    <div class="dashButtons">
      <a href="<?php echo $_smarty_tpl->getVariable('GoogleSheetsContentPlan')->value;?>
" class="dashButton btn btn-default" target="_blank">View Content Plan <i class="fa fa-caret-right" aria-hidden="true"></i></a>
    </div>
    <?php }?>
    <?php if ($_smarty_tpl->getVariable('GoogleSheetsKeywordsLink')->value!=''){?>
    <div class="dashButtons">
      <a href="<?php echo $_smarty_tpl->getVariable('GoogleSheetsKeywordsLink')->value;?>
" class="dashButton btn btn-default" target="_blank">View My Keywords <i class="fa fa-caret-right" aria-hidden="true"></i></a>
    </div>
    <?php }?>
  </div>