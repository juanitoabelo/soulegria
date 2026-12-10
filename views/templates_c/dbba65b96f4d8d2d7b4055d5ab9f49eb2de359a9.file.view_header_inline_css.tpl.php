<?php /* Smarty version Smarty3-RC3, created on 2020-11-04 11:50:07
         compiled from "/var/www/html/canopy/views/templates/custom/front/view_header_inline_css.tpl" */ ?>
<?php /*%%SmartyHeaderCode:6869623555fa2f7df34be60-08953268%%*/if(!defined('SMARTY_DIR')) exit('no direct access allowed');
$_smarty_tpl->decodeProperties(array (
  'file_dependency' => 
  array (
    'dbba65b96f4d8d2d7b4055d5ab9f49eb2de359a9' => 
    array (
      0 => '/var/www/html/canopy/views/templates/custom/front/view_header_inline_css.tpl',
      1 => 1604515382,
    ),
  ),
  'nocache_hash' => '6869623555fa2f7df34be60-08953268',
  'function' => 
  array (
  ),
  'has_nocache_code' => false,
)); /*/%%SmartyHeaderCode%%*/?>
<!-- Global styles -->
<style type="text/css">
@-webkit-keyframes fadeIn{0%{opacity:0}to{opacity:1}}@keyframes fadeIn{0%{opacity:0}to{opacity:1}}
.animated{-webkit-animation-duration:1s;-webkit-animation-fill-mode:both;animation-duration:1s;animation-fill-mode:both}
.fadeIn{-webkit-animation-name:fadeIn;animation-name:fadeIn}
.delay-1s{-webkit-animation-delay:1s;animation-delay:1s}.delay-5ms{-webkit-animation-delay:.5s;animation-delay:.5s}
</style>
<!-- System tools css parameters (from admin area) --><style type="text/css"><?php echo $_smarty_tpl->getVariable('ycss')->value;?>
</style><?php if ($_smarty_tpl->getVariable('HomePage')->value!=''){?><!--== HOME PAGE styles ==-->
	<style type="text/css">
	.hero-wrap{position:relative}
	.hero-wrap .hero-text{position:absolute;z-index:2;right:0;left:0;margin:0 auto}
	.hero-wrap .hero-img-wrap{position:absolute;z-index:1;right:0;left:0;margin:0 auto}
	.hero-wrap .hero-img-wrap img{position:relative;z-index:1;width:100%;height:auto;margin:0 auto}
	/*----- custom hero-1 styles -----*/
	.hero-wrap.hero-1{background:-webkit-gradient(linear,left top, left bottom,from(rgba(var(--cyan_rgb),0.8)),to(rgba(var(--cyan_rgb),1)));background:-o-linear-gradient(top,rgba(var(--cyan_rgb),0.8),rgba(var(--cyan_rgb),1));background:linear-gradient(to bottom,rgba(var(--cyan_rgb),0.8),rgba(var(--cyan_rgb),1))}
	.hero-1 .hero-text{bottom:3rem}
	.hero-1 .hero-text h5 span:nth-child(1){margin-bottom:7rem}
	.hero-1 .hero-text h5 span:nth-child(2){margin-bottom:1rem}
	.hero-1 .hero-img-wrap{bottom:10rem}
	.hero-1 .hero-img-shadow{position:relative;top:-6rem}
	.hero-1 .hero-img-shadow .img-shadow{position:absolute;z-index:0;width:80%;height:60px;background:-o-radial-gradient(rgba(var(--dark_rgb),0.7) 20%,rgba(var(--dark_rgb),0) 74%);background:radial-gradient(rgba(var(--dark_rgb),0.7) 20%,rgba(var(--dark_rgb),0) 74%)}
	.hero-1 .hero-img-shadow .shadow-left{left:0;-webkit-transform:rotate(-12deg);-ms-transform:rotate(-12deg);transform:rotate(-12deg)}
	.hero-1 .hero-img-shadow .shadow-right{right:0;-webkit-transform:rotate(12deg);-ms-transform:rotate(12deg);transform:rotate(12deg)}
	/*----- custom hero-2 styles -----*/
	.hero-wrap.hero-2{background:-webkit-gradient(linear,left top, left bottom,from(rgba(var(--purple_rgb),0.8)),to(rgba(var(--purple_rgb),1)));background:-o-linear-gradient(top,rgba(var(--purple_rgb),0.8),rgba(var(--purple_rgb),1));background:linear-gradient(to bottom,rgba(var(--purple_rgb),0.8),rgba(var(--purple_rgb),1))}
	.hero-2 .hero-img-wrap{bottom:0}
	.hero-2 .hero-text{bottom:3rem}
	.hero-2 .hero-text h5 span{text-shadow:0.1rem 0.1rem 0.5rem #000}
	.hero-2 .hero-text h5 span:nth-child(1){margin-bottom:2rem}
	.hero-2 .hero-text h5 span:nth-child(2){margin-bottom:2rem}
	/*----- responsive styles -----*/
	@media (min-width:768px) and (max-width:991.98px) {
	.hero-wrap .hero-img-wrap img{width:82%}
	}
	@media (min-width:992px) {
	.hero-wrap .hero-text,
	.hero-wrap[class*="hero-"] .hero-text,
	.hero-wrap .hero-img-wrap,
	.hero-wrap[class*="hero-"] .hero-img-wrap{position:relative;bottom:unset}
	}
	/*----- custom responsive styles -----*/
	@media (min-width:768px) and (max-width:991.98px) {
	.hero-1 .hero-text h5 span:nth-child(1){margin-bottom:14rem}
	.hero-1 .hero-img-wrap{bottom:12rem}
	.hero-1 .hero-img-shadow{top:-10rem}
	.hero-1 .hero-img-shadow .img-shadow{width:68%;height:90px}
	.hero-1 .hero-img-shadow .shadow-left{left:4rem}
	.hero-1 .hero-img-shadow .shadow-right{right:4rem}
	.hero-2 .hero-img-wrap img{width:74%}
	.hero-2 .hero-text{bottom:10rem}
	}
	@media (min-width:992px) {
	.hero-1 .hero-text h5 span:nth-child(1),
	.hero-1 .hero-text h5 span:nth-child(2){margin-bottom:3rem}
	.hero-2 .hero-img-wrap img{width:88%}
	.hero-2 .hero-text h5 span{text-shadow:none}
	}
	.home a.arrow{position:absolute;width:50px;font-size:2.5rem;bottom:0;left:0;right:0;padding:1.5rem;margin:0 auto;opacity:.5;z-index:1}@media (min-width:992px){.home a.arrow:hover{opacity:1}}
	</style>
	<!-- Service Box settings (home page) -->
	<style type="text/css">

	</style>
	<!-- Testimonial settings (home page) -->
	<style type="text/css">

	</style>
	<!-- Call-to-action settings (home page) -->
	<style type="text/css">

	</style>
	<!-- Blog post widget styles (home page) -->
	<style type="text/css">

	</style>
	<!-- Cookies notification (home page only) -->
	<style type="text/css">
	body{--cookie_wrap_height:60px}#cookies_notification{position:fixed;width:100%;height:var(--cookie_wrap_height); background-color:var(--dark);border:1px solid var(--dark);bottom:0;left:0;right:0;padding:1.2rem 1.5rem;margin:0 auto;z-index:8001}#cookies_notification .left{position:relative;padding-right:1.5rem}#cookies_notification .left::after{position:absolute;height:var(--cookie_wrap_height);border-right:1px solid var(--gray);top:-1.4rem;right:0;content:""} #cookies_notification .left i{font-size:3rem}#cookies_notification .middle-left{padding:0 .75rem 0 0}#cookies_notification .middle-left p{font-size:calc(var(--body_font_size) - 3px);line-height:1.2}#cookies_notification .middle-left p>a{text-decoration:underline}#cookies_notification .middle-right{padding:0 0 0 .75rem}#cookies_notification .middle-right .btn{font-size:calc(var(--body_font_size) - 4px);font-weight:700;border-radius:.5rem;padding:.8rem 2rem}#cookies_notification .right{padding-left:1.5rem}#cookies_notification .right i{font-size:2.2rem}@media (min-width:576px){#cookies_notification{padding:1rem 1.5rem}#cookies_notification .middle-right .btn{padding:1rem 2rem}}@media (min-width:576px) and (max-width:767.98px){#cookies_notification .middle-left,#cookies_notification .middle-right{padding:0 1.5rem}#cookies_notification .middle-left p>span{display:block;font-size:calc(var(--body_font_size) - 1px);margin:-.1rem auto .2rem}}@media (min-width:768px){#cookies_notification .middle-left p{font-size:calc(var(--body_font_size) - 2px)}}@media (min-width:768px) and (max-width:991.98px){#cookies_notification .middle-left,#cookies_notification .middle-right{padding:0 1.2rem}}@media (min-width:992px){#cookies_notification .middle-left,#cookies_notification .middle-right{padding:0 1.5rem}#cookies_notification{width:-webkit-fit-content;width:-moz-fit-content;width:fit-content}}
	</style>
	<?php }?><?php if (($_smarty_tpl->getVariable('HomePage')->value!='')||$_smarty_tpl->getVariable('FoundationPage')->value!=''){?><!--== HOME PAGE/FOUNDATION PAGES (css parameters from admin area) ==--><style type="text/css"><?php echo $_smarty_tpl->getVariable('pageDetails')->value['OtherTags'];?>
</style><?php }?><?php if ($_smarty_tpl->getVariable('HomePage')->value==''){?><!--== SIDEBAR WIDGET STYLES (for all templates; NOT home page) ==-->
	<style type="text/css">
	.sidebar-content .card.card-lg{margin-bottom:1.5rem}
	@media (min-width:768px) and (max-width:991.98px) {
	.sidebar-content .date{left:-.1rem;bottom:-.1rem}
	.sidebar-content .card.card-lg .card-title{font-size:calc(var(--heading_font_size) - 14px)}
	.sidebar-content .card.card-lg .card-text{font-size:calc(var(--body_font_size) - 2px)}
	}
	@media (min-width:992px) {
	.sidebar-content .carousel-item .card.card-lg .card-body{height:245px}
	.sidebar-content .card.card-lg .card-title{font-size:calc(var(--heading_font_size) - 13px)}
	.sidebar-content .card.card-lg .card-text{font-size:calc(var(--body_font_size) - 1px)}
	}
	.sidebar-content .card.card-sm{margin-bottom:1.5rem}
	.sidebar-content .card.card-sm .card-body{padding:0 1.5rem}
	.sidebar-content .card.card-sm .card-title{font-size:calc(var(--heading_font_size) - 15px)}
	.sidebar-content .card.card-sm .card-text{font-size:calc(var(--body_font_size) - 3px)}
	@media (min-width:992px) {
	.sidebar-content .card.card-sm .card-title{overflow:hidden;max-height:38px;margin-bottom:0.5rem;font-size:calc(var(--heading_font_size) - 16px)}
	}
	</style>
	<?php }?><?php if ($_smarty_tpl->getVariable('FoundationPage')->value!=''){?><!--== FOUNDATION PAGE styles (including full-width) ==-->
	<style type="text/css">
	.pages .page-content .meta .title::after{border-bottom-color:var(--gray_t5)}
	.pages .page-content .section-cta .cta-text{text-align:center}
	.pages .page-content .section-cta .btn{margin:0 auto}
	@media (min-width:768px) {
	.pages .page-content .section-cta .cta-text{max-width:90%}
	.pages-full .page-content .section-cta .cta-text{max-width:90%}
	}
	@media (min-width:992px) {
	.pages .page-content .section-cta .cta-text{max-width:60%;margin-bottom:0;text-align:left}
	.pages-full .page-content .section-cta .cta-text{max-width:74%}
	}
	.pages .page-content .section-cta{background-color:var(--blue_dark)}
	.pages .page-content .section-cta .cta-text{color:var(--white)}
	.pages .page-content .section-cta .btn{border-color:var(--white);color:var(--white)}
	.pages .page-content .section-cta .btn:hover{background-color:var(--white);color:var(--blue_dark)}
	</style>
	<?php }?><?php if ($_smarty_tpl->getVariable('ArticlePage')->value!=''){?><!--== ARTICLE PAGE styles ==-->
	<style type="text/css">
	.article #page-header{border-bottom-color:rgba(var(--blue_rgb),0.125)!important;background-color:var(--blue_light)!important}
	.article #page-header .text-box{border-color:rgba(var(--blue_rgb),0.15)!important}
	.article #page-header .text-box::after{border-bottom-color:rgba(var(--blue_rgb),0.35)!important}
	.article .page-content .meta .separator-list i{color:var(--blue_dark)!important}
	.article .sidebar-content [class^="title"]::after{border-color:rgba(var(--blue_rgb),0.35)!important}
	.article .sidebar-content .card-sm .author i{color:var(--blue_dark)!important}
	.article .sidebar-cta .card{background-color:var(--blue_light)!important}
	.article .sidebar-cta .social:not(:hover) .btn{border-color:var(--blue_light)!important}
	.article .sidebar-form .btn:not(:hover){background-color:var(--blue)!important;border-color:var(--blue)!important}
	.article .sidebar-content .carousel-indicators li{background-color:var(--blue_dark)!important}
	.article .sidebar-categories .badge-pill{background-color:var(--blue_dark)!important}
	.page-content .pagination .page-link{padding:.8rem 1.2rem;text-align:center}
	.page-content .pagination .page-link{border-color:var(--gray_t5);background-color:var(--white);color:var(--primary)}
	.page-content .pagination .page-link:hover{border-color:var(--gray_t5);color:var(--primary_s3);z-index:unset}
	.page-content .pagination .page-item.disabled .page-link{color:var(--gray)}
	.page-content .pagination .page-item.active .page-link{border-color:var(--primary);background-color:var(--primary);color:var(--white)}
	.article .page-content .pagination .page-link{padding:1rem 2rem}
	.page-content .share{margin-top:4rem}
	.page-content .share iframe.facebook{display:inline-block;overflow:hidden;margin-right:.3rem;border:none}
	.page-content .share iframe.twitter{position:static;display:inline-block;visibility:visible;margin-right:.3rem;width:77px;height:28px}
	.page-content .share [data-pin-href]{top:-.9rem;width:77px!important;height:28px!important;margin-right:.3rem;border-radius:4px!important;background-size:36px 17px!important;background-position:center left!important;padding:.6rem 1.2rem!important;font-size:1.3rem!important;font-weight:500!important;text-align:left!important;text-indent:22px!important;line-height:18px!important}
	.page-content .share .skype-share{position:relative;top:-1rem}
	.page-content .share .skypeShare.large{float:none!important;width:77px;border-radius:.4rem!important;margin:0 0.3rem 0 0!important;-webkit-transition:all .3s linear;-o-transition:all .3s linear;transition:all .3s linear}
	.page-content .share .email{position:relative;top:-.9rem;display:inline-block;width:77px;height:28px;padding:.5rem;margin-top:.2rem;background-color:var(--gray);font-size:1.3rem;font-weight:500;text-align:center;color:var(--white)}
	.page-content .share .email i{color:var(--white)}
	@media (min-width:576px){.page-content .share .email{margin-top:0}}
	</style>
	<?php }?><?php if ($_smarty_tpl->getVariable('GeocatPage')->value!=''){?><!--== GEOCATEGORY PAGE styles ==-->
	<style type="text/css">
	.geocat #page-header .breadcrumb-item{padding-left:.5rem;font-size:calc(var(--body_font_size) - 1px);line-height:1.3}
	.geocat #page-header .breadcrumb-item.active{max-height:calc( (var(--body_font_size) - 1px) * 1.3)}
	.geocat #page-header .breadcrumb-item+.breadcrumb-item::before{padding-right:.5rem}
	.geocat #page-header .breadcrumb-item a{color:var(--blue)}
	.geocat #page-header .text-box.tgcount_gte_1{width:90%;max-width:90%;text-align:center}
	@media (min-width:576px) {
	.geocat #page-header .text-box.tgcount_gte_1{width:80%;max-width:80%}
	}
	@media (min-width:768px) {
	.geocat #page-header .text-box.tgcount_gte_1{width:70%;max-width:70%}
	}
	@media (min-width:992px) {
	.geocat #page-header .text-box.tgcount_gte_1{width:550px;max-width:550px}
	}
	</style>
	<!-- Geocategory region navigation -->
	<style type="text/css">
	.page-content [class*="title"].region-nav::after{border-bottom-color:var(--gray_t5)}
	.nav-regions .nav-tabs .nav-link{padding-right:.8rem;padding-left:.8rem;font-size:1.45rem}
	.nav-regions .tab-content{border:1px solid var(--gray_t4);border-top:none;border-radius:0 0 .4rem .4rem;padding:2rem 2.5rem}
	.nav-regions .tab-content ul li{list-style:none;font-size:var(--body_font_size)}
	.nav-regions .tab-content ul li a{display:block;margin:-.75rem 0;padding:1.25rem 0;color:var(--blue)}
	#stateNav .tab-content .tab-pane{min-height:230px}
	#cityNav .tab-content .tab-pane{min-height:100px}
	@media (min-width:576px) {
	#stateNav .tab-content .tab-pane{min-height:130px}
	#cityNav .tab-content ul li{overflow:hidden;max-height:calc(var(--body_font_size) * 2)}
	}
	@media (min-width:768px) {
	#stateNav .tab-content .tab-pane{min-height:80px}
	.nav-regions .tab-content ul li a{margin:0;padding:.25rem 0}
	}
	@media (min-width:992px) {
	.nav-regions .tab-content ul li a:hover{color:var(--dark_blue)}
	}
	</style>
	<?php }?><?php if ($_smarty_tpl->getVariable('TopicPage')->value!=''){?><!--== TOPIC (GROUP) PAGE styles ==-->
	<style type="text/css">
	.topic #page-header{border-bottom-color:rgba(var(--cyan_rgb),0.125)!important;background-color:var(--cyan_light)!important}
	.topic #page-header .text-box{border-color:rgba(var(--cyan_rgb),0.15)!important}
	.topic #page-header .text-box::after{border-bottom-color:rgba(var(--cyan_rgb),0.35)!important}
	.topic .page-content .meta .separator-list i{color:var(--cyan_dark)!important}
	.topic .sidebar-content [class^="title"]::after{border-color:rgba(var(--cyan_rgb),0.35)!important}
	.topic .sidebar-content .card-sm .author i{color:var(--cyan_dark)!important}
	.topic .sidebar-cta .card{background-color:var(--cyan_light)!important}
	.topic .sidebar-cta .social:not(:hover) .btn{border-color:var(--cyan_light)!important}
	.topic .sidebar-form .btn:not(:hover){background-color:var(--cyan)!important;border-color:var(--cyan)!important}
	.topic .sidebar-content .carousel-indicators li{background-color:var(--cyan_dark)!important}
	.topic .sidebar-categories .badge-pill{background-color:var(--cyan_dark)!important}
	.topic .page-content .meta .separator-list{margin-bottom:2rem}
	.topic .sidebar-content .card.card-sm .card-title{font-weight:600}
	@media (min-width:992px) {
	.topic .page-content h2:first-of-type,.topic .page-content h3:first-of-type,.topic .page-content h4:first-of-type{margin-top:0}
	.topic .sidebar-content .title:not(.mt-n5):first-of-type{margin-top:0}
	}
	.page-content .share{margin-top:4rem}
	.page-content .share iframe.facebook{display:inline-block;overflow:hidden;margin-right:.3rem;border:none}
	.page-content .share iframe.twitter{position:static;display:inline-block;visibility:visible;margin-right:.3rem;width:77px;height:28px}
	.page-content .share [data-pin-href]{top:-.9rem;width:77px!important;height:28px!important;margin-right:.3rem;border-radius:4px!important;background-size:36px 17px!important;background-position:center left!important;padding:.6rem 1.2rem!important;font-size:1.3rem!important;font-weight:500!important;text-align:left!important;text-indent:22px!important;line-height:18px!important}
	.page-content .share .skype-share{position:relative;top:-1rem}
	.page-content .share .skypeShare.large{float:none!important;width:77px;border-radius:.4rem!important;margin:0 0.3rem 0 0!important;-webkit-transition:all .3s linear;-o-transition:all .3s linear;transition:all .3s linear}
	.page-content .share .email{position:relative;top:-.9rem;display:inline-block;width:77px;height:28px;padding:.5rem;margin-top:.2rem;background-color:var(--gray);font-size:1.3rem;font-weight:500;text-align:center;color:var(--white)}
	.page-content .share .email i{color:var(--white)}
	@media (min-width:576px){.page-content .share .email{margin-top:0}}
	</style>
	<!-- subtopic card-sm widget styles -->
	<style type="text/css">
	.sidebar-content .card.card-sm{margin-bottom:1.5rem}
	.sidebar-content .card.card-sm .card-body{padding:0 1.5rem}
	.sidebar-content .card.card-sm .card-title{font-size:calc(var(--heading_font_size) - 15px)}
	.sidebar-content .card.card-sm .card-text{font-size:calc(var(--body_font_size) - 3px)}
	@media (min-width:992px) {
	.sidebar-content .card.card-sm .card-title{overflow:hidden;max-height:38px;margin-bottom:0.5rem;font-size:calc(var(--heading_font_size) - 16px)}
	}
	</style>
	<?php }?><?php if ($_smarty_tpl->getVariable('SubtopicPage')->value!=''){?><!--== SUBTOPIC PAGE styles ==-->
	<style type="text/css">
	.subtopic #page-header{border-bottom-color:rgba(var(--teal_rgb),0.125)!important;background-color:var(--teal_light)!important}
	.subtopic #page-header .text-box{border-color:rgba(var(--teal_rgb),0.15)!important}
	.subtopic #page-header .text-box::after{border-bottom-color:rgba(var(--teal_rgb),0.35)!important}
	.subtopic .page-content .meta .separator-list i{color:var(--teal_dark)!important}
	.subtopic .sidebar-content [class^="title"]::after{border-color:rgba(var(--teal_rgb),0.35)!important}
	.subtopic .sidebar-content .card-sm .author i{color:var(--teal_dark)!important}
	.subtopic .sidebar-cta .card{background-color:var(--teal_light)!important}
	.subtopic .sidebar-cta .social:not(:hover) .btn{border-color:var(--teal_light)!important}
	.subtopic .sidebar-form .btn:not(:hover){background-color:var(--teal_dark)!important;border-color:var(--teal_dark)!important}
	.subtopic .sidebar-content .carousel-indicators li{background-color:var(--teal_dark)!important}
	.subtopic .sidebar-categories .badge-pill{background-color:var(--teal_dark)!important}
	.page-content .share{margin-top:4rem}
	.page-content .share iframe.facebook{display:inline-block;overflow:hidden;margin-right:.3rem;border:none}
	.page-content .share iframe.twitter{position:static;display:inline-block;visibility:visible;margin-right:.3rem;width:77px;height:28px}
	.page-content .share [data-pin-href]{top:-.9rem;width:77px!important;height:28px!important;margin-right:.3rem;border-radius:4px!important;background-size:36px 17px!important;background-position:center left!important;padding:.6rem 1.2rem!important;font-size:1.3rem!important;font-weight:500!important;text-align:left!important;text-indent:22px!important;line-height:18px!important}
	.page-content .share .skype-share{position:relative;top:-1rem}
	.page-content .share .skypeShare.large{float:none!important;width:77px;border-radius:.4rem!important;margin:0 0.3rem 0 0!important;-webkit-transition:all .3s linear;-o-transition:all .3s linear;transition:all .3s linear}
	.page-content .share .email{position:relative;top:-.9rem;display:inline-block;width:77px;height:28px;padding:.5rem;margin-top:.2rem;background-color:var(--gray);font-size:1.3rem;font-weight:500;text-align:center;color:var(--white)}
	.page-content .share .email i{color:var(--white)}
	@media (min-width:576px){.page-content .share .email{margin-top:0}}
	</style>
	<?php }?><?php if ($_smarty_tpl->getVariable('FeedPage')->value!=''){?><!--== FEED PAGE styles (includes author feed) ==-->
	<style type="text/css">
	#feed-nav ul{-webkit-box-shadow:.4rem .4rem .6rem rgba(0,0,0,.1);box-shadow:.4rem .4rem .6rem rgba(0,0,0,.1)}
	.feed .page-content .card-deck .card{margin-bottom:2.5rem}
	@media (min-width:768px) {
	.feed .page-content .card-deck{margin-right:-1.5rem;margin-left:-1.5rem}
	.feed .page-content .card-deck .card{min-width:calc(50% - (1.5rem * 2));max-width:calc(50% - (1.5rem * 2));margin:1.5rem}
	}
	@media (min-width:1200px) {
	.feed .page-content .card-deck .card{min-width:calc(33.33333% - (1.5rem * 2));max-width:calc(33.33333% - (1.5rem * 2))}
	.feed .page-content .card-deck .card.first-two,
	.feed .page-content .card-deck .card.last-two{max-width:unset}
	}
	</style>
<!-- Pagination button styles -->
	<style type="text/css">
	.page-content .pagination .page-link{padding:.8rem 1.2rem;text-align:center}
	.page-content .pagination .page-link{border-color:var(--gray_t5);background-color:var(--white);color:var(--primary)}
	.page-content .pagination .page-link:hover{border-color:var(--gray_t5);color:var(--primary_s3);z-index:unset}
	.page-content .pagination .page-item.disabled .page-link{color:var(--gray)}
	.page-content .pagination .page-item.active .page-link{border-color:var(--primary);background-color:var(--primary);color:var(--white)}
	</style>
	<?php }?><?php if ($_smarty_tpl->getVariable('AuthorPage')->value!=''){?><!--== AUTHOR PAGE styles ==-->
	<style type="text/css">
	.sidebar-content .card.card-lg{margin-bottom:1.5rem}
	@media (min-width:768px) and (max-width:991.98px) {
	.sidebar-content .date{left:-.1rem;bottom:-.1rem}
	.sidebar-content .card.card-lg .card-title{font-size:calc(var(--heading_font_size) - 14px)}
	.sidebar-content .card.card-lg .card-text{font-size:calc(var(--body_font_size) - 2px)}
	}
	@media (min-width:992px) {
	.sidebar-content .card.card-lg .card-title{font-size:calc(var(--heading_font_size) - 13px)}
	.sidebar-content .card.card-lg .card-text{font-size:calc(var(--body_font_size) - 1px)}
	}
	</style>
	<?php }?><?php if ($_smarty_tpl->getVariable('StaffPage')->value!=''){?><!--== STAFF PAGE styles ==-->
	<style type="text/css">
	.staff .card-deck .card{margin-bottom:3rem}
	.staff .card .social-icons{position:absolute;bottom:-2.4rem;text-align:center}
	.staff .card .social-icon{display:inline-block;opacity:.92;width:48px;height:48px;border-radius:50%;padding:1.2rem;text-align:center;line-height:1.3;color:var(--white)}
	.staff .card .social-icons>.social-icon:not(:first-child){margin-left:1rem}
	.staff .card .social-icon i{font-size:2rem}
	.staff .card .social-icon:hover{opacity:1}
	.staff .card .card-footer .profile-link::before{content:"";display:block;width:100%;border-top:1px solid var(--gray_t5);margin:1.5rem auto}
	@media (max-width:767.98px) {
	.staff .card-deck .card:last-child{margin-bottom:0}
	}
	@media (min-width:768px) {
	.staff .card-deck{margin-right:-1.5rem;margin-left:-1.5rem}
	.staff .card-deck .card{min-width:calc(50% - (1.5rem * 2));max-width:calc(50% - (1.5rem * 2));margin:1.5rem}
	}
	@media (min-width:1200px) {
	.staff .card-deck .card{min-width:calc(33.33333% - (1.5rem * 2));max-width:calc(33.33333% - (1.5rem * 2))}
	}
	</style>
	<?php }?><?php if ($_smarty_tpl->getVariable('ContactPage')->value!=''){?><!--== CONTACT PAGE styles ==-->
	<style type="text/css">
	.nav .nav-item{position:relative;width:-webkit-fit-content;width:-moz-fit-content;width:fit-content}
	.nav .nav-item::before{position:relative;top:-0.1rem;font-family:var(--font_family_awesome);-webkit-transition:all .3s linear;-o-transition:all .3s linear;transition:all .3s linear}
	.nav.icon-list .nav-link{margin-bottom:1.5rem;padding:1rem 0}
	.nav.icon-list .nav-item:last-child .nav-link{margin-bottom:0;padding-bottom:0}
	.nav.icon-list .nav-item::before{font-weight:600}
	.nav.icon-list .nav-item.phone::before{content:"\f3cd"}
	.nav.icon-list .nav-item.email::before{content:"\f1d8"}
	.nav.icon-list .nav-item.address::before{content:"\f3c5"}
	</style>
	<?php }?><?php if ($_smarty_tpl->getVariable('PreAppPage')->value!=''){?><!--== PREAPP PAGE styles ==-->
	<style type="text/css">
	.pre_app .banner{padding:4rem 1.5rem}
	@media (min-width:768px){.pre_app .banner{padding:4rem 3rem}}
	@media (min-width:992px){.pre_app .banner{padding:5rem 3rem}}
	@media (min-width:1200px){.pre_app .banner{padding:6rem 3rem}}
	.pre_app_wrap{border:1px solid var(--gray_t5);padding:3rem 2rem}
	.pre_app_wrap .fa-horizontal-rule{top:.4rem;line-height:.35}
	.pre_app_wrap .fal.fa-horizontal-rule{right:.075rem;font-size:1.4rem}
	.pre_app_wrap .far.fa-horizontal-rule{right:.25rem;font-size:1.5rem}
	.pre_app_wrap .fas.fa-horizontal-rule{right:.4rem;font-size:1.6rem}
	.pre_app_wrap hr{margin:2rem 0 3rem;border-top:2px solid var(--gray_t5)}
	.pre_app_wrap .nav-pills .nav-link{opacity:0;-webkit-transition:all .3s linear;-o-transition:all .3s linear;transition:all .3s linear}.pre_app_wrap .nav-pills .nav-link.active{display:none}.pre_app_wrap .nav-pills .nav-item .nav-link:not(.active){opacity:1;border:2px solid var(--primary);padding-right:2rem;padding-left:2rem;color:var(--primary)}.pre_app_wrap .nav-pills .nav-item:first-child .nav-link:not(.active){border:2px solid var(--gray_s1);color:var(--gray_s5)}
	#pre_app input:not([type="checkbox"]),#pre_app select{height:44px}
	#pre_app input,#pre_app select,#pre_app textarea{margin-bottom:2rem}
	#pre_app input[type="checkbox"]{margin:0 .5rem 0 0}
	#pre_app input[type="checkbox"]+label{display:inline;margin:0;font-size:1.45rem;font-style:italic}
	#pre_app h6.separator{margin:2rem 0 0;font-size:1.8rem;font-weight:700;text-transform:uppercase;letter-spacing:.05rem;color:var(--primary)}
	#pre_app .separator+hr{margin:0 0 3rem;border-top-color:var(--primary_t3)}
	#pre_app .btn.bg-success-hover:hover{border-color:var(--success);background-color:var(--success)}
	@media (min-width:576px){#pre_app input[type="checkbox"]{margin-right:1rem}}
	</style>
	<?php }?><?php if ($_smarty_tpl->getVariable('GlossaryPage')->value!=''){?><!--== GLOSSARY PAGE styles (includes glossary word) ==-->
	<style type="text/css">
	.glossary .nav-pills .nav-link:not(.active){border:1px solid var(--gray_t5)}
	.glossary .nav-pills:not(.style-1) .nav-link{border-radius:0}
	.glossary .nav-pills .nav-link:not(:first-child){margin-left:-.1rem;padding-left:1.6rem}
	.glossary .nav-pills .nav-link:first-child{border-radius:.4rem 0 0 .4rem}
	.glossary .nav-pills .nav-link:last-child{border-radius:0 .4rem .4rem 0}
	.glossary .nav-pills .nav-link .active{border:1px solid var(--primary);background-color:var(--primary);color:var(--white)}
	</style>
	<?php }?>