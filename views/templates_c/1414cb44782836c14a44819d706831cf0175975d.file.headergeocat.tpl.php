<?php /* Smarty version Smarty3-RC3, created on 2018-01-11 14:08:19
         compiled from "/var/www/html/canopy/views/templates//custom/front/headergeocat.tpl" */ ?>
<?php /*%%SmartyHeaderCode:14620264175a57d2434cfea8-50725164%%*/if(!defined('SMARTY_DIR')) exit('no direct access allowed');
$_smarty_tpl->decodeProperties(array (
  'file_dependency' => 
  array (
    '1414cb44782836c14a44819d706831cf0175975d' => 
    array (
      0 => '/var/www/html/canopy/views/templates//custom/front/headergeocat.tpl',
      1 => 1514910620,
    ),
  ),
  'nocache_hash' => '14620264175a57d2434cfea8-50725164',
  'function' => 
  array (
  ),
  'has_nocache_code' => false,
)); /*/%%SmartyHeaderCode%%*/?>
<!doctype html><html class="no-js" lang="en-us"><head><!-- Meta Tags --><meta charset="utf-8"/><meta http-equiv="x-ua-compatible" content="ie=edge"/><meta name="viewport" content="width=device-width, initial-scale=1, user-scalable=yes"/><?php echo $_smarty_tpl->getVariable('DNSPrefetch')->value;?>
<!--==Edited in /config/dev/headerfooter.inc.php==--><base href="/" /><meta http-equiv="content-type" content="text/html; charset=utf-8" /><!--==Titles, Meta Descrip's, & Meta Keywords Edited in /controllers/pages/*controller.class.php==--><title><?php echo $_smarty_tpl->getVariable('title_append')->value;?>
</title><!-- Page Title --><?php if ($_smarty_tpl->getVariable('meta_desc')->value!=''){?><meta name="description" content="<?php echo $_smarty_tpl->getVariable('meta_desc')->value;?>
" /><?php }?><!-- Meta Description --><?php if ($_smarty_tpl->getVariable('meta_key')->value!=''){?><meta name="keywords" content="<?php echo $_smarty_tpl->getVariable('meta_key')->value;?>
" /><?php }?><!-- Meta Keywords --><?php echo $_smarty_tpl->getVariable('canonical')->value;?>
<!-- Page Canonical URL --><!--Place favicon.ico in the root html directory--><link rel="icon" id="favicon" type="image/x-icon" href="favicon.ico" /><!--==Inline CSS==-->
    <style type="text/css">
      <!-- From custom.css -->
      .social-media{margin-bottom:20px}
      .social-media a{display:inline-block;width:32px;height:32px;border:2px solid #333/*gray-dark*/;border-radius:50%;border-radius:50%;margin:5px 10px 5px 0;color:#333/*gray-dark*/;font-size:14px;line-height:28px;text-align:center;text-decoration:none;-webkit-transition:all .3s;transition:all .3s}
      .social-media a:last-child{margin-right:0}
      .social-media a:hover{color:#fff}
      
      .social-media a.email:hover{background-color:#689c49!important;border-color:#689c49!important}
      .social-media a.facebook:hover{background-color:#0e59a0!important;border-color:#0e59a0!important}
      .social-media a.google:hover{background-color:#da4835!important;border-color:#da4835!important}
      .social-media a.instagram:hover{background-color:#82685a!important;border-color:#82685a!important}
      .social-media a.linkedin:hover{background-color:#018faf!important;border-color:#018faf!important}
      .social-media a.pinterest:hover{background-color:#d73532!important;border-color:#d73532!important}
      .social-media a.rss:hover{background-color:#f79638!important;border-color:#f79638!important}
      .social-media a.twitter:hover{background-color:#0ea4ff!important;border-color:#0ea4ff!important}
      .social-media a.vimeo:hover{background-color:#4cb2d9!important;border-color:#4cb2d9!important}
      .social-media a.youtube:hover{background-color:#cc181e!important;border-color:#cc181e!important}
      .social-media.default-color a:hover{background-color:#a8a9ad/*tertiary*/!important;border-color:#a8a9ad/*tertiary*/!important}
      
      .widget-contact ul{margin-bottom:0;list-style:none}
      .widget-contact ul li{position:relative;margin-bottom:25px}
      .widget-contact ul li:last-child{margin-bottom:0}
      .widget-contact ul li span{display:block;padding-left:25px;margin-bottom:10px;font-family:"Montserrat",Arial,sans-serif}
      .widget-contact ul li a{color:#525252}
      .widget-contact ul li.email:before,.widget-contact ul li.phone:before,.widget-contact ul li.address:before{position:absolute;top:-1px;left:0;margin-right:5px;color:#fff;font-family:"FontAwesome";font-size:18px}
      .widget-contact ul li.email:before{content:"\f003"}
      .widget-contact ul li.phone:before{font-size:24px;content:"\f10b"}
      .widget-contact ul li.address:before{font-size:20px;content:"\f041"}
      .widget-social .social-media{margin-bottom:0}
      #main-container{overflow:hidden;background-color:#fff}
      .boxed{background:#fff repeat top left}
      .boxed #main-container{position:relative;max-width:1200px;margin:0 auto;box-shadow:0 0 5px #525252}
      .boxed #header-sticky{max-width:1200px}
      #header-top{padding:10px 0;background-color:#1c1d1d/*dark-primary*/;color:#fff}
      #header-top a,#header-top h1,#header-top h2,#header-top h3,#header-top h4,#header-top h5,#header-top h6{color:inherit;-webkit-transition:all .3s linear;-moz-transition:all .3s linear;-o-transition:all .3s linear;transition:all .3s linear}
      #header-top a:hover{color:#a8a9ad/*gray-medium*/;text-decoration:none}
      #header-top .widget:last-child{margin-bottom:0}
      #header-top .widget-archives ul li:after,#header-top .widget-categories ul li:after{color:#fff}
      #header-top .widget-tags a:after{background-color:#333/*gray-dark*/}
      #header-top .widget-tags a{color:#333/*gray-dark*/}
      #header-top .widget-tags a:hover{color:#fff}
      #header-top .widget-social .social-media a{border-color:transparent/*#fff*/}
      #header-top .widget-social .social-media a:hover{color:#fff}
      #header-top .widget-social .social-media{margin:-5px 0;text-align:right}
      #header-top .widget-social .social-media a{width: 30px;height:30px;font-size:16px;line-height:26px}
      #header-top .widget-contact ul{margin:-8px 0}
      #header-top .widget-contact ul li{display:inline-block;font-size:12px;padding:10px 15px 10px 0;margin-bottom:0}
      #header-top .widget-contact ul li:first-of-type{font-size:13px;font-weight:600}
      #header-top .widget-contact ul li.phone{padding-left:30px}
      #header-top .widget-contact ul li.address{padding-left:30px}
      #header-top .widget-contact ul li.email{padding-left:40px}
      #header-top .widget-contact ul li:before{top:10px;left:10px;color:#fff}
      #header-top .widget-contact ul li span{padding-left:0;margin-bottom:0;font-family:"Open Sans",Arial,sans-serif;font-weight:400}
      #header{position:relative}
      #header [class^="col-"]{position:static}
      #header .container{position:relative}
      .menu,.menu ul{padding:0;margin:0;list-style:none}
      .menu{float:right;margin-top:35px}
      .menu > li{float:left}
      .menu li.dropdown ul li,
      #mobile-menu li.dropdown ul li{font-style:normal}
      .menu li a{display:block;padding:10px 25px;color:#a8a9ad/*gray-medium*/;font-family:"Open Sans",Arial,sans-serif;font-size:13px;line-height:24px;-webkit-transition:all .3s;transition:all .3s}
      .menu > li > a{position:relative;padding:10px 10px 42px;margin-right:10px;color:#333/*gray-dark*/;font-family:"Montserrat",Arial,sans-serif;font-size:13.5px;line-height:20px;text-transform:uppercase}
      .menu > li > a:after{display:block;width:0;border-bottom:2px solid #e1213e/*secondary*/;content:"";-webkit-transition:all .3s;transition:all .3s}
      .menu > li:last-child > a{margin-right:0}
      .menu li.dropdown ul{position:absolute;z-index:2000;top:100%;left:0;display:none;width:225px;border:1px solid #555;background-color:#1c1d1d/*dark-primary*/}
      .menu li.dropdown ul#solutions{width:250px}
      .menu li.dropdown ul#blog_left{left:-187px;width:225px}
      .menu li.dropdown ul#blog_right{left:38px;width:225px}
      .menu li.dropdown ul li > a{border-bottom:1px solid #555}
      .menu li.dropdown ul li:last-child > a{border-bottom:none}
      .menu li.dropdown ul li a,.megamenu-container .section ul li a{position:relative}
      .menu li.dropdown ul li a:after,.megamenu-container .section ul li a:after{position:absolute;top:50%;left:0;color:#e1213e/*secondary*/;font-family:"FontAwesome";opacity:0;content:"\f105";-webkit-transform:translateY(-50%);-ms-transform:translateY(-50%);transform:translateY(-50%);-webkit-transition:all .3s;transition:all .3s}
      .menu li.dropdown ul li a:hover:after,.menu li.dropdown ul li.sfHover > a:after,.megamenu-container .section ul li a:hover:after{left:10px;opacity:1}
      .menu li.dropdown ul ul{top:-1px;left:100%}
      .menu li.dropdown:hover > ul{display:block}
      .menu li.megamenu .megamenu-container{position:absolute;z-index:2000;top:100%;left:0;display:none;width:100%;border:1px solid #525252;background-color:#333/*gray-dark*/}
      .megamenu-container .section{float:left;width:25%;padding:10px 0;border-right:1px dashed #525252}
      .megamenu-container.col-2 .section{width:50%}
      .megamenu-container.col-3 .section{width:33.33333333%}
      .megamenu-container.col-4 .section{width:25%}
      .megamenu-container.col-5 .section{width:20%}
      .menu li.megamenu:hover > .megamenu-container{display:block}
      .sf-arrows .sf-with-ul:before{position:absolute;top:50%;right:0;width:0;height:0;display:none;border:5px solid transparent;border-top-color:#333/*gray-dark*/;margin-top:-20px;content:"";-webkit-transition:all .3s;transition:all .3s}
      .sf-arrows > li:hover > .sf-with-ul:before{border-top-color:#a8a9ad/*gray-medium*/}
      .sf-arrows ul .sf-with-ul:before{display:block;border-color:transparent;border-left-color:#a8a9ad/*gray-medium*/;margin-top:-5px;margin-right:10px}
      .sf-arrows ul li:hover > .sf-with-ul:before{border-left-color:#fff}
      .menu li a:hover{text-decoration:none}
      .menu > li > a:hover:after,.menu > li.sfHover > a:after,.menu > li.active > a:after{width:100%}
      .menu li.dropdown ul li a:hover,.menu li.dropdown ul li.sfHover > a,.menu li.megamenu .megamenu-container a:hover{color:#fff} #mobile-menu-button{float:right;display:none;width:48px;height:48px;border-radius:3px;background-color:#e1213e/*secondary*/;color:#fff;font-size:24px;line-height:48px;text-align:center;text-decoration:none}
      #mobile-menu,#mobile-menu ul{list-style:none;display:none;margin:0;background-color:#1c1d1d/*dark-primary*/}
      #mobile-menu{border-bottom:1px solid #fff}
      #mobile-menu li a{display:block;padding:10px 20px;border-top:1px solid #fff;color:#fff;text-decoration:none}
      #mobile-menu > li > a{text-transform:uppercase;font-weight:700;font-family:"Montserrat",Arial,sans-serif}
      #mobile-menu ul a{padding-left:40px}
      #mobile-menu ul ul a{padding-left:60px}
      #mobile-menu .megamenu-container{display:none;margin-left:0}
      #mobile-menu .megamenu-container .section{float:none;width:100%;margin-bottom:-1px;padding:0 20px 20px}
      #mobile-menu .megamenu-container .section ul{display:block;margin:0 -25px -20px}
      #mobile-menu .megamenu-container .section ul a{padding-left:40px}
      #mobile-menu .megamenu-container .section > ul li a:before{display:none}
      #mobile-menu .megamenu-container .section ul li:last-child a{border-bottom:1px solid #fff}
      #mobile-menu li.dropdown > a,#mobile-menu li.megamenu > a{position:relative}
      #mobile-menu li.dropdown > a:after,#mobile-menu li.megamenu > a:after{position:absolute;top:50%;right:20px;width:0;height:0;border:5px solid transparent;border-top-color:#fff;margin-top:-2px;content:""}
      #mobile-menu li.dropdown > a.open:after,#mobile-menu li.megamenu > a.open:after{border-top-color:transparent;border-bottom-color:#fff;margin-top:-6px}
      #mobile-menu li.search a{display:none}
      #mobile-menu #search-form-container{position:relative;z-index:1;display:block;padding:15px 20px;border-top:1px solid #fff;background:transparent;text-align:left}
      #mobile-menu #search-form{position:relative;top:0;-webkit-transform:translateY(0);-ms-transform:translateY(0);transform:translateY(0)}
      #mobile-menu #search-form #search{width:100%;height:40px}
      #mobile-menu #search-submit{position:absolute;top:0;right:15px}
      #mobile-menu #search-form-container a.search-form-close{display:none}
      .menu li.search{position:relative}
      .menu li.search a{position:relative;top:-2px;font-size:16px;text-decoration:none}
      .menu li.search a:hover{color:#1c1d1d/*primary*/}
      .menu li.search a:hover:after,.menu li.search.sfHover a:after{display:none}
      #search-form{position:absolute;top:50%;width:100%;-webkit-transform:translateY(-50%);-ms-transform:translateY(-50%);transform:translateY(-50%)}
      #search-form-container{position:fixed;top:0;right:0;bottom:0;left:0;display:none;padding:30px 0 20px;background-color:rgba(0,148,224,0.98);text-align:center}
      #search-form-container.open-search-form{z-index:9999}
      #search-form #search{display:inline-block;width:50%;height:50px;padding:10px 45px 10px 20px;margin:0 auto;border-color:#fff;background-color:#fff;color:#525252}
      #search-submit{display:inline-block;padding:8px;border:none;margin-bottom:0;margin-left:-40px;background:url(../images/search.png) no-repeat center center;vertical-align:middle}
      #search-form #s:focus{border-color:#a1a1a1}
      #search-form-container a.search-form-close{position:absolute;top:50px;right:50px;display:block;width:32px;height:32px;padding:0;border:2px solid #fff;border-radius:50%;color:#fff;font-size:18px;font-weight:700;line-height:25px;text-align:center;-webkit-transition:all .3s;transition:all .3s}
      #search-form-container a.search-form-close:hover{border-color:#fff;background-color:#fff;color:#383838}
      #header-sticky [class^="col-"]{position:static}
      #header-sticky .container{position:relative}
      #header-sticky{position:fixed;z-index:8000;top:0;right:0;left:0;display:none;width:100%;margin:0 auto;background-color:#fff;box-shadow:0 4px 10px 0 rgba(0,0,0,0.06)}
      #header-sticky .menu{margin-top:20px}
      #header-sticky .menu > li > a{padding-bottom:27px}
      #header-sticky .sf-arrows .sf-with-ul:before{margin-top:-13px}
      #header-sticky .sf-arrows ul .sf-with-ul:before{margin-top:-5px}
      #page-content{padding-bottom:50px}
      #page-header{position:relative;padding:120px 0;margin-bottom:100px;background:no-repeat center center;text-align:center;z-index:1}
      #page-header h3{margin-bottom:0;color:#fff;font-family:"Volkhov",Arial,sans-serif;font-style:italic;text-transform:capitalize}
      #page-header .go-to-section{position:absolute;z-index:2;bottom:0;left:50%;display:block;width:44px;height:44px;border:3px solid #fff;border-radius:50%;margin-bottom:-22px;margin-left:-22px;background-color:#1c1d1d/*dark-primary*/;color:#fff;font-size:20px;line-height:38px}
      #page-header .go-to-section:hover i{position:relative;-webkit-animation:icon-animation .3s linear;animation:icon-animation .3s linear}
      @-webkit-keyframes icon-animation {
      0% {top: -10px;}
      50% {top: 0;}
      100% {top: 10px;}
      }
      @keyframes icon-animation {
      0% {top: -10px;}
      50% {top: 0;}
      100% {top: 10px;}
      }
      #header-top .widget-social .social-media a{width: 30px;height:30px;font-size:16px;line-height:26px}
      #logo{max-width:100%}
      #logo a{display:inline-block;max-width:100%;text-align:center}
      #logo img{float:left}
      #header #logo,#header-sticky #logo{margin:16px auto 10px}
      #header #logo img{height:75px}
      #header-sticky #logo img{height:45px}
      #page-content .widget-social .social-media a{width: 30px;height:30px;font-size:16px;line-height:26px}
      #page-content .widget-social .social-media a{border-color:inherit}
      #page-content .widget-social .social-media a:hover{color:#fff}
      #page-content .widget-social .social-media{margin:0 auto 30px;text-align:left}
      #page-content .widget-social .social-media a{width: 30px;height:30px;font-size:16px;line-height:26px}
      .headline{position:relative;padding-bottom:10px;margin-bottom:70px;text-align:center;visibility:visible!important}
      .headline:after{position:absolute;top:100%;left:50%;display:block;width:0;height:0;border-left:2px solid #a8a9ad/*tertiary*/;margin-left:-1px;content:"";-webkit-transition:all .5s;transition:all .5s}
      .headline p,.headline h2{margin-bottom:0}
      .headline h2{font-weight:700}
      .headline p{color:#a8a9ad/*gray-medium*/;font-family:"Volkhov",Arial,sans-serif;font-style:italic}
      .headline.headline-animation:after{height:20px}
      .headline.text-left{text-align:left}
      .headline.text-left:after{left:0;margin-left:0}
      .headline-2{margin-bottom:40px}
      .headline-2:after{display:block;width:60px;border-bottom:2px solid #333/*gray-dark*/;margin-top:30px;content:""}
      .headline-2 h1{margin-bottom:20px;line-height:36px;font-weight:700;letter-spacing:1px}
      h2.headline-2,
      .headline-2 p{margin-bottom:0;font-family:"Volkhov",Arial,sans-serif;font-size:18px;line-height:27px;font-style:italic}
      .headline-2.text-center:after{margin:30px auto 0}
      .full-section.dark-section .headline-2:after{border-color:inherit}
      .full-section.dark-section .social-media a{border-color:inherit}
      .full-section.dark-section .social-media a:hover{color:#fff}
      #page-content.home #company_info .headline{margin-bottom:50px}
      #page-content.home div#company_info .headline h3{font-size: 26px;font-weight: 600}
      #page-content.home div#company_info .headline h3 span{color:#1c1d1d/*primary*/}
      #page-content.home div#company_info .headline p{font-size: 18px;font-weight: 500}
      #page-content.home .service-box-content h4 a:hover,
      #page-content.home .service-box-content h4 a:focus{outline:0;color:#1c1d1d/*primary*/}
      #page-content.home section.full-section.dark-section#cta_row{background-color:#a8a9ad/*tertiary*/;margin-top:0;margin-bottom:0}
      #page-content.home section#cta_row .headline{text-align:center;margin-top:12px;margin-bottom:0;padding-bottom:0;vertical-align:middle}
      #page-content.home section#cta_row .headline.headline-animation:after{height:0!important}
      #page-content.home section#cta_row .headline:after{display:none;border-left:none}
      #page-content.home section#cta_row .headline h3{margin:0 auto;font-size:22px;font-weight:500;line-height:1;text-shadow:1px 1px 0 rgba(100,100,100,.5)}
      #page-content.home div#tabs.headline{margin:70px auto 70px}
      #page-header.article,#page-header.geocat,#page-header.topic,#page-header.subtopic,#page-header.feed{position:relative;padding:120px 0;margin-bottom:100px;background:no-repeat center center;text-align:center;z-index:1}
      #page-header.article h1,
      #page-header.geocat h2,
      #page-header.topic h1,
      #page-header.subtopic h1,
      #page-header.feed h1{font-family:"Volkhov",Arial,sans-serif;font-size:32px;font-style:italic;text-transform:capitalize;line-height:1.2;color:#fff;margin-bottom:0}
      #page-header div.full-section-overlay-color{position:absolute;background-color:#1c1d1d/*dark-primary*/;top:0;right:0;bottom:0;left:0;z-index:0}
      .pages div.full-section-overlay-color{opacity:.60}
      .article div.full-section-overlay-color,
      .topic div.full-section-overlay-color,
      .subtopic div.full-section-overlay-color{opacity:.80}
      .geocat div.full-section-overlay-color{opacity:.80}
      .linkedH1,.linkedH1:hover{text-decoration:none;color:inherit;outline:none}
      #page-header.article h2.headline-2,
      #page-header.subtopic h2.headline-2,
      #page-header.pages h2.headline-2,
      #page-header.pages_full h2.headline-2{width:50%;font-family:"Volkhov",Arial,sans-serif;font-size:17px;font-style:italic;text-transform:none;line-height:1.4;color:#fff;margin:20px auto 0;padding:0}
      #page-header.article h2.headline-2::after,
      #page-header.subtopic h2.headline-2::after,
      #page-header.pages h2.headline-2::after,
      #page-header.pages_full h2.headline-2::after,
      #page-header.pages_full .text-center::after{display:none}
      #page-header.article h1::after,
      #page-header.subtopic h1::after,
      #page-header.pages h1::after,
      #page-header.pages_full h1::after{display:block;position:relative;width:30%;border-bottom:2px solid #fff;margin:auto;padding-bottom:20px;content:"";-webkit-transition:all .5s;transition:all .5s;z-index:1}
      #page-header.article:hover h1::after,
      #page-header.subtopic:hover h1::after,
      #page-header.pages:hover h1::after,
      #page-header.pages_full:hover h1::after{position:relative;width:30%;border-bottom:2px solid #e1213e/*secondary*/;animation:h1_border .5s linear;animation-direction:normal;-webkit-animation-iteration-count:1;animation-iteration-count:1;z-index:2}
      @-webkit-keyframes h1_border {
        0% {border-bottom-color:#fff;width:30%}
        100% {border-bottom-color:#e1213e/*secondary*/}
        from {border-bottom-color:#e1213e/*secondary*/;width:0}
        to {border-bottom-color:#e1213e/*secondary*/;width:30%}
      }
      @-moz-keyframes h1_border {
        0% {border-bottom-color:#fff;width:30%}
        100% {border-bottom-color:#e1213e/*secondary*/}
        from {border-bottom-color:#e1213e/*secondary*/;width:0}
        to {border-bottom-color:#e1213e/*secondary*/;width:30%}
      }
      @keyframes h1_border {
        0% {border-bottom-color:#fff;width:30%}
        100% {border-bottom-color:#e1213e/*secondary*/}
        from {border-bottom-color:#e1213e/*secondary*/;width:0}
        to {border-bottom-color:#e1213e/*secondary*/;width:30%}
      }
      @media (min-width: 1400px) {
      .boxed #main-container,.boxed #header-sticky{max-width:1350px}
      }
      @media (max-width: 1199px) and (min-width: 992px) {
      .menu > li > a{padding:10px 6px 42px;margin-right:6px}
      #page-content.home section#cta_row .headline h3{font-size:21px}
      #page-content.home section#cta_row span a.btn-lg{font-size:13px;padding:15px 25px}
      }
      @media (max-width: 991px) {
      .menu li.dropdown ul#blog_right{display:block}
      #header-top .widget-contact ul li:first-of-type{font-size:14px;font-weight:600}
      #header-top .widget-contact ul li.phone,
      #header-top .widget-contact ul li.email,
      #header-top .widget-contact ul li.address{font-size:13px;font-weight:600}
      }
      @media (max-width: 991px) and (min-width: 768px) {
      .menu{display:none}
      #mobile-menu-button{display:block;margin-top:27px}
      #header-sticky{visibility:hidden}
      #header-top .widget-contact ul{margin:4px auto 5px}
      #header-top .widget-contact ul li{padding:0 15px 0 0}
      #header-top .widget-contact ul li.phone{line-height:1.2;border-right:2px solid #fff;padding-left:0;padding-right:10px;margin-right:10px}
      #header-top .widget-contact ul li.email,
      #header-top .widget-contact ul li.address{padding-left:0}
      #header-top .widget-contact ul li:before{display:none}
      }
      @media (max-width: 767px) {
      .menu{display:none}
      #mobile-menu-button{position:absolute;top:24px;right:15px;display:block}
      #header-sticky{visibility:hidden}
      #header-top [class^="col-"] + [class^="col-"]{margin-top:2px}
      #header-top .widget-contact ul{text-align:center;margin:0}
      #header-top .widget-contact ul li{display:block;font-weight:400 !important;text-align:center;margin-bottom:5px;padding:0}
      #header-top .widget-contact ul li.phone,
      #header-top .widget-contact ul li.email{display:inline-block;text-align:center;line-height:1.2;padding-left:0}
      #header-top .widget-contact ul li.phone{border-right:2px solid #fff;padding-right:10px;margin-right:10px}
      #header-top .widget-contact ul li:before{display:none}
      #header-top .widget-contact ul li:last-child{margin-bottom:0}
      #header-top .widget-social .social-media{margin:0;text-align:center}
      #page-content .widget-social .social-media{margin:0;text-align:center}
      }
      @media (max-width:767px) and (min-width:560px) {
      #header #logo{width:100%;margin:20px auto}
      }
      @media (max-width:559px) and (min-width:480px) {
      #header #logo{width:100%;margin:10px auto}
      }
    </style>
    <!--==System Tools CSS Parameters (From Admin Area)==--><?php echo $_smarty_tpl->getVariable('ycss')->value;?>
<!--==CSS Edited in /config/dev/headerfooter.inc.php==--><?php echo $_smarty_tpl->getVariable('HeaderCSS')->value;?>
<!--==FAVICONS==--><!--Place the following icons in /html/favicons/ directory--><link rel="icon" type="image/png" sizes="16x16" href="/favicons/favicon-16x16.png" /><link rel="icon" type="image/png" sizes="32x32" href="/favicons/favicon-32x32.png" /><link rel="icon" type="image/png" sizes="96x96" href="/favicons/favicon-96x96.png" /><link rel="icon" type="image/png" sizes="192x192"  href="/favicons/android-icon-192x192.png" /><link rel="apple-touch-icon" sizes="57x57" href="/favicons/apple-icon-57x57.png" /><link rel="apple-touch-icon" sizes="72x72" href="/favicons/apple-icon-72x72.png" /><link rel="apple-touch-icon" sizes="76x76" href="/favicons/apple-icon-76x76.png" /><link rel="apple-touch-icon" sizes="114x114" href="/favicons/apple-icon-114x114.png" /><link rel="apple-touch-icon" sizes="120x120" href="/favicons/apple-icon-120x120.png" /><link rel="apple-touch-icon" sizes="144x144" href="/favicons/apple-icon-144x144.png" /><link rel="apple-touch-icon" sizes="152x152" href="/favicons/apple-icon-152x152.png" /><link rel="apple-touch-icon" sizes="180x180" href="/favicons/apple-icon-180x180.png" /><link rel="mask-icon" href="/favicons/safari-pinned-tab.svg" color="#5bbad5" /><link rel="manifest" href="/favicons/manifest.json" /><meta name="msapplication-TileColor" content="#ffffff" /><meta name="msapplication-TileImage" content="/favicons/ms-icon-144x144.png" /><meta name="theme-color" content="#222222" /><!-- Android 5.0 Tab Color --><!--==System Tools Script Parameters (From Admin Area)==--><?php echo $_smarty_tpl->getVariable('ypixel')->value;?>
<!--==Javascript Edited in /config/dev/headerfooter.inc.php==--><?php echo $_smarty_tpl->getVariable('HeaderJavascript')->value;?>
<!--==Webmaster Tools Edited in /config/dev/headerfooter.inc.php==--><?php echo $_smarty_tpl->getVariable('GoogleSearchConsoleKey')->value;?>
<!--==Structured Data Markup (Schema) for All Pages==--><?php echo $_smarty_tpl->getVariable('ScriptSchemaGKG')->value;?>
<?php echo $_smarty_tpl->getVariable('ScriptSchemaHome')->value;?>
<?php echo $_smarty_tpl->getVariable('ScriptOGHome')->value;?>
<?php echo $_smarty_tpl->getVariable('ScriptTWCardHome')->value;?>
<?php echo $_smarty_tpl->getVariable('ScriptSchemaPages')->value;?>
<?php echo $_smarty_tpl->getVariable('ScriptOGPages')->value;?>
<?php echo $_smarty_tpl->getVariable('ScriptTWCardPages')->value;?>
<?php echo $_smarty_tpl->getVariable('ScriptSchemaArticle')->value;?>
<?php echo $_smarty_tpl->getVariable('ScriptOGArticle')->value;?>
<?php echo $_smarty_tpl->getVariable('ScriptTWCardArticle')->value;?>
<?php echo $_smarty_tpl->getVariable('ScriptSchemaGeoCat')->value;?>
<?php echo $_smarty_tpl->getVariable('ScriptOGGeoCat')->value;?>
<?php echo $_smarty_tpl->getVariable('ScriptTWCardGeoCat')->value;?>
<?php echo $_smarty_tpl->getVariable('ScriptSchemaTopicGroup')->value;?>
<?php echo $_smarty_tpl->getVariable('ScriptOGTopicGroup')->value;?>
<?php echo $_smarty_tpl->getVariable('ScriptTWCardTopicGroup')->value;?>
<?php echo $_smarty_tpl->getVariable('ScriptSchemaTopic')->value;?>
<?php echo $_smarty_tpl->getVariable('ScriptOGTopic')->value;?>
<?php echo $_smarty_tpl->getVariable('ScriptTWCardTopic')->value;?>
<?php echo $_smarty_tpl->getVariable('ScriptOGFeed')->value;?>
<?php echo $_smarty_tpl->getVariable('ScriptTWCardFeed')->value;?>
<?php echo $_smarty_tpl->getVariable('ScriptSchemaGlossary')->value;?>
<!-- /schema --></head><!-- ================================================== * ================================================== ///*** FOR ANY INSTANCE OF CLIENT NAME, PHONE#, EMAIL, OR STREET ADDRESS - PLEASE USE THE FOLLOWING DATA TAGS ***<?php echo $_smarty_tpl->getVariable('CompanyName')->value;?>
 <?php echo $_smarty_tpl->getVariable('CompanyPhone')->value;?>
 <?php echo $_smarty_tpl->getVariable('CompanyEmail')->value;?>
 <?php echo $_smarty_tpl->getVariable('CompanyStreet')->value;?>
 <?php echo $_smarty_tpl->getVariable('CompanyCity')->value;?>
 <?php echo $_smarty_tpl->getVariable('CompanyState')->value;?>
 <?php echo $_smarty_tpl->getVariable('CompanyZip')->value;?>
/// =================================================== * ================================================= --><body class=""><!--[if lt IE 10]><p class="browsehappy">You are using an <strong>outdated</strong> browser. Please <a href="http://browsehappy.com/">upgrade your browser</a> to improve your experience.</p><![endif]--><div id="main-container"><!-- Main Header --><header itemscope="" itemtype="https://schema.org/WPHeader"><meta itemprop="name" content="<?php echo $_smarty_tpl->getVariable('CompanyName')->value;?>
 Site Header" /><!-- Header Top --><div id="header-top"><div class="container"><div class="row"><!-- Col 8 --><div class="col-sm-8"><div class="widget widget-contact"><ul><li><strong><?php echo $_smarty_tpl->getVariable('CompanyName')->value;?>
 - <i class="fntwgt4"><?php echo $_smarty_tpl->getVariable('CompanySlogan')->value;?>
</i></strong></li><br class="visible-sm" /><li class="phone"><span class="hidden-xs hidden-sm"><?php echo $_smarty_tpl->getVariable('CompanyPhone')->value;?>
</span><a class="visible-xs visible-sm" href="tel:<?php echo $_smarty_tpl->getVariable('CompanyPhoneLink')->value;?>
" title="Call <?php echo $_smarty_tpl->getVariable('CompanyName')->value;?>
 Today"><?php echo $_smarty_tpl->getVariable('CompanyPhone')->value;?>
</a></li><li class="email"><a href="mailto:<?php echo $_smarty_tpl->getVariable('CompanyEmail')->value;?>
"><?php echo $_smarty_tpl->getVariable('CompanyEmail')->value;?>
</a></li></ul></div></div><!-- /col 8 --><!-- Col 4 --><div class="col-sm-4"><!-- Social Media Icons --><div class="widget widget-social"><div class="social-media"><a href="<?php echo $_smarty_tpl->getVariable('SocMedFacebookFull')->value;?>
" rel="nofollow" target="_blank" class="facebook"><i class="fa fa-facebook"></i></a><a href="<?php echo $_smarty_tpl->getVariable('SocMedTwitterFull')->value;?>
" rel="nofollow" target="_blank" class="twitter"><i class="fa fa-twitter"></i></a><a href="<?php echo $_smarty_tpl->getVariable('SocMedGoogle')->value;?>
" rel="nofollow" target="_blank" class="google"><i class="fa fa-google-plus"></i></a><a href="<?php echo $_smarty_tpl->getVariable('SocMedYouTube')->value;?>
" rel="nofollow" target="_blank" class="youtube"><i class="fa fa-youtube-play"></i></a><a href="<?php echo $_smarty_tpl->getVariable('SocMedLinkedin')->value;?>
" rel="nofollow" target="_blank" class="linkedin"><i class="fa fa-linkedin"></i></a></div></div><!-- /social icons --></div><!-- /col 4 --></div><!-- /row --></div><!-- /container --></div><!-- /header top --><!-- Header Bottom --><div id="header"><div class="container"><div class="row"><!-- Col 3 --><div class="col-xs-6 col-sm-4 col-md-3 col-lg-3"><!-- Logo --><div id="logo"><a href="/"><img src="<?php echo $_smarty_tpl->getVariable('HeaderLogoSVG')->value;?>
" alt="<?php echo $_smarty_tpl->getVariable('HeaderLogoAlt')->value;?>
" /></a></a></div></div><!-- /col 3 --><!-- Col 9 --><div class="col-xs-6 col-sm-8 col-md-9 col-lg-9"><!-- Main Navigation --><?php $_template = new Smarty_Internal_Template("/custom/front/menugeocat.tpl", $_smarty_tpl->smarty, $_smarty_tpl, $_smarty_tpl->cache_id, $_smarty_tpl->compile_id, null, null);
 echo $_template->getRenderedTemplate();?><?php $_template->updateParentVariables(0);?><?php unset($_template);?></div><!-- /col 9 --></div><!-- /row --></div><!-- /container --></div><!-- /header bottom --></header><!-- /main header -->