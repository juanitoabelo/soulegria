{strip}

{*<!--======================================
	# Global Styles ...
	# System Tools CSS Parameters ...
	# Home Page Styles ...
	# Home Page/Foundation Page Styles ...
	# Sidebar Widget Styles (not home page) ...
	# Foundation Page Styles (including full-width) ...
	# Article Page Styles ...
	# Geocategory Page Styles ...
	# Topic (Group) Page Styles ...
	# Subtopic Page Styles ...
	# Feed/Author Feed Page Styles ...
	# Author Page Styles ...
	# Staff Page Styles ...
	# Contact Page Styles ...
	# PreApp Page Styles ...
	# Glossary/Glossary Word Page Styles ...
======================================-->*}

<!-- Global styles -->
{literal}
<style type="text/css">
@-webkit-keyframes fadeIn{0%{opacity:0}to{opacity:1}}@keyframes fadeIn{0%{opacity:0}to{opacity:1}}
.animated{-webkit-animation-duration:1s;-webkit-animation-fill-mode:both;animation-duration:1s;animation-fill-mode:both}
.fadeIn{-webkit-animation-name:fadeIn;animation-name:fadeIn}
.delay-1s{-webkit-animation-delay:1s;animation-delay:1s}.delay-5ms{-webkit-animation-delay:.5s;animation-delay:.5s}
</style>
{/literal}

<!-- System tools css parameters (from admin area) -->
<style type="text/css">
{$ycss}
</style>

{if $HomePage neq ''}
	<!--== HOME PAGE styles ==-->
	{literal}
	<style type="text/css">
	.home a.arrow{position:absolute;width:50px;font-size:2.5rem;bottom:0;left:0;right:0;padding:1.5rem;margin:0 auto;opacity:.5;z-index:1}@media (min-width:992px){.home a.arrow:hover{opacity:1}}
	</style>
	{/literal}
	<!-- Service Box settings (home page) -->
	{literal}
	<style type="text/css">
	/*----- service box style 1 -----*/
	.service-box.style-1{position:relative;z-index:1;padding:3.5rem 1.5rem;text-align:center}
	.service-box.style-1>i{display:block;margin-bottom:2rem;font-size:calc(var(--heading_font_size) + 10px);line-height:1}
	.service-box.style-1 .service-title{display:inline-block;margin:0 auto 2rem}
	.service-box.style-1 .service-title::after{content:"";position:relative;display:block;bottom:-1rem;margin:0 auto;width:0;border-bottom:2px solid}
	</style>
	{/literal}
	<!-- Testimonial settings (home page) -->
	{literal}
	<style type="text/css">
	/*----- testimonial style 2 -----*/
	#testimonial-2{width:100%;min-height:575px;background-image:url(/img/1px.png);background-repeat:no-repeat;background-size:cover;background-position:center top}
	#testimonial-2.visible{background-image:url(/images/backgrounds/soulegria-testimonial-bg-xs.jpg)}
	#testimonial-2 .carousel-caption .caption-text:not(:last-of-type){margin:0 auto 3rem}
	#testimonial-2 .carousel-caption .caption-title{font-size:calc(var(--hfs) - 12px)}
	#testimonial-2 .carousel-caption .company{font-family:var(--font_family_heading);font-size:calc(var(--hfs) - 12px);font-weight:300;text-transform:uppercase;letter-spacing:.15rem}
	@media (min-width:768px) and (max-width:991.98px) {
	#testimonial-2{min-height:480px}
	#testimonial-2.visible{background-image:url(/images/backgrounds/soulegria-testimonial-bg-md.jpg)}
	}
	@media (min-width:992px) {
	#testimonial-2{min-height:490px}
	#testimonial-2 .carousel-caption .caption-title,#testimonial-2 .carousel-caption .company{font-size:calc(var(--hfs) - 11px)}
	}
	@media (min-width:992px) and (max-width:1199.98px) {
	#testimonial-2.visible{background-image:url(/images/backgrounds/soulegria-testimonial-bg-lg.jpg)}
	}
	@media (min-width:1200px) {
	#testimonial-2.visible{background-image:url(/images/backgrounds/soulegria-testimonial-bg-xl.jpg)}
	}
	</style>
	{/literal}
	<!-- Call-to-action settings (home page) -->
	{literal}
	<style type="text/css">
	/*----- cta style 4 -----*/
	#cta_4.visible{background-image:url(/images/backgrounds/soulegria-cta-bg-xs.jpg)}
	@media (min-width:768px) and (max-width:991.98px) {
	#cta_4.visible{background-image:url(/images/backgrounds/soulegria-cta-bg-md.jpg)}
	}
	@media (min-width:992px) and (max-width:1199.98px) {
	#cta_4.visible{background-image:url(/images/backgrounds/soulegria-cta-bg-lg.jpg)}
	}
	@media (min-width:1200px) {
	#cta_4.visible{background-image:url(/images/backgrounds/soulegria-cta-bg-xl.jpg)}
	}
	@media (min-width:1600px) {
	#cta_4{height:575px!important}
	}
	</style>
	{/literal}
	<!-- Blog post widget styles (home page) -->
	{literal}
	<style type="text/css">
	/*----- blog post widget style 4 -----*/
	@media (min-width:576px) {
	.card-deck.widget-4 .card{margin-bottom:.3rem}
	}
	@media (min-width:768px) and (max-width:991.98px) {
	.card-deck.widget-4{margin-right:-2rem;margin-left:-2rem}
	.card-deck.widget-4 .card{margin-right:3rem;margin-left:3rem}
	}
	@media (min-width:992px) {
	.card-deck.widget-4{margin-right:-.2rem;margin-left:-.2rem}
	.card-deck.widget-4 .card{margin-right:.2rem;margin-left:.2rem}
	}
	</style>
	{/literal}
	<!-- Cookies notification (home page only) -->
	{literal}
	<style type="text/css">
	body{--cookie_wrap_height:60px}#cookies_notification{position:fixed;width:100%;height:var(--cookie_wrap_height); background-color:var(--dark);border:1px solid var(--dark);bottom:0;left:0;right:0;padding:1.2rem 1.5rem;margin:0 auto;z-index:8001}#cookies_notification .left{position:relative;padding-right:1.5rem}#cookies_notification .left::after{position:absolute;height:var(--cookie_wrap_height);border-right:1px solid var(--gray);top:-1.4rem;right:0;content:""} #cookies_notification .left i{font-size:3rem}#cookies_notification .middle-left{padding:0 .75rem 0 0}#cookies_notification .middle-left p{font-size:calc(var(--body_font_size) - 3px);line-height:1.2}#cookies_notification .middle-left p>a{text-decoration:underline}#cookies_notification .middle-right{padding:0 0 0 .75rem}#cookies_notification .middle-right .btn{font-size:calc(var(--body_font_size) - 4px);font-weight:700;border-radius:.5rem;padding:.8rem 2rem}#cookies_notification .right{padding-left:1.5rem}#cookies_notification .right i{font-size:2.2rem}@media (min-width:576px){#cookies_notification{padding:1rem 1.5rem}#cookies_notification .middle-right .btn{padding:1rem 2rem}}@media (min-width:576px) and (max-width:767.98px){#cookies_notification .middle-left,#cookies_notification .middle-right{padding:0 1.5rem}#cookies_notification .middle-left p>span{display:block;font-size:calc(var(--body_font_size) - 1px);margin:-.1rem auto .2rem}}@media (min-width:768px){#cookies_notification .middle-left p{font-size:calc(var(--body_font_size) - 2px)}}@media (min-width:768px) and (max-width:991.98px){#cookies_notification .middle-left,#cookies_notification .middle-right{padding:0 1.2rem}}@media (min-width:992px){#cookies_notification .middle-left,#cookies_notification .middle-right{padding:0 1.5rem}#cookies_notification{width:-webkit-fit-content;width:-moz-fit-content;width:fit-content}}
	</style>
	{/literal}
{/if}{*<!-- /$HomePage neq '' -->*}

{if ($HomePage neq '') or $FoundationPage neq ''}
	<!--== HOME PAGE/FOUNDATION PAGES (css parameters from admin area) ==-->
	<style type="text/css">
	{$pageDetails.OtherTags}
	</style>
{/if}

{if $HomePage eq ''}
	<!--== SIDEBAR WIDGET STYLES (for all templates; NOT home page) ==-->
	{literal}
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
	{/literal}
{/if}

{if $FoundationPage neq ''}
	<!--== FOUNDATION PAGE styles (including full-width) ==-->
	{literal}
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
	{/literal}
{/if}{*<!-- /$FoundationPage neq '' -->*}

{if $ArticlePage neq ''}
	<!--== ARTICLE PAGE styles ==-->
	{literal}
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
	{/literal}
{/if}{*<!-- /$ArticlePage neq '' -->*}

{if $GeocatPage neq ''}
	<!--== GEOCATEGORY PAGE styles ==-->
	{literal}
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
	{/literal}
	<!-- Geocategory region navigation -->
	{literal}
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
	{/literal}
{/if}{*<!-- /$GeocatPage neq '' -->*}

{if $TopicPage neq ''}
	<!--== TOPIC (GROUP) PAGE styles ==-->
	{literal}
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
	{/literal}
	<!-- subtopic card-sm widget styles -->
	{literal}
	<style type="text/css">
	.sidebar-content .card.card-sm{margin-bottom:1.5rem}
	.sidebar-content .card.card-sm .card-body{padding:0 1.5rem}
	.sidebar-content .card.card-sm .card-title{font-size:calc(var(--heading_font_size) - 15px)}
	.sidebar-content .card.card-sm .card-text{font-size:calc(var(--body_font_size) - 3px)}
	@media (min-width:992px) {
	.sidebar-content .card.card-sm .card-title{overflow:hidden;max-height:38px;margin-bottom:0.5rem;font-size:calc(var(--heading_font_size) - 16px)}
	}
	</style>
	{/literal}
{/if}{*<!-- /$TopicPage neq '' -->*}

{if $SubtopicPage neq ''}
	<!--== SUBTOPIC PAGE styles ==-->
	{literal}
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
	{/literal}
{/if}{*<!-- /$SubtopicPage neq '' -->*}

{if $FeedPage neq ''}
	<!--== FEED PAGE styles (includes author feed) ==-->
	{literal}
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
{/literal}
	<!-- Pagination button styles -->
	{literal}
	<style type="text/css">
	.page-content .pagination .page-link{padding:.8rem 1.2rem;text-align:center}
	.page-content .pagination .page-link{border-color:var(--gray_t5);background-color:var(--white);color:var(--primary)}
	.page-content .pagination .page-link:hover{border-color:var(--gray_t5);color:var(--primary_s3);z-index:unset}
	.page-content .pagination .page-item.disabled .page-link{color:var(--gray)}
	.page-content .pagination .page-item.active .page-link{border-color:var(--primary);background-color:var(--primary);color:var(--white)}
	</style>
	{/literal}
{/if}{*<!-- /$FeedPage neq '' -->*}

{if $AuthorPage neq ''}
	<!--== AUTHOR PAGE styles ==-->
	{literal}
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
	{/literal}
{/if}{*<!-- /$AuthorPage neq '' -->*}

{if $StaffPage neq ''}
	<!--== STAFF PAGE styles ==-->
	{literal}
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
	{/literal}
{/if}{*<!-- /$StaffPage neq '' -->*}

{if $ContactPage neq ''}
	<!--== CONTACT PAGE styles ==-->
	{literal}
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
	{/literal}
{/if}{*<!-- /$ContactPage neq '' -->*}

{if $PreAppPage neq ''}
	<!--== PREAPP PAGE styles ==-->
	{literal}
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
	{/literal}
{/if}{*<!-- /$PreAppPage neq '' -->*}

{if $GlossaryPage neq ''}
	<!--== GLOSSARY PAGE styles (includes glossary word) ==-->
	{literal}
	<style type="text/css">
	.glossary .nav-pills .nav-link:not(.active){border:1px solid var(--gray_t5)}
	.glossary .nav-pills:not(.style-1) .nav-link{border-radius:0}
	.glossary .nav-pills .nav-link:not(:first-child){margin-left:-.1rem;padding-left:1.6rem}
	.glossary .nav-pills .nav-link:first-child{border-radius:.4rem 0 0 .4rem}
	.glossary .nav-pills .nav-link:last-child{border-radius:0 .4rem .4rem 0}
	.glossary .nav-pills .nav-link .active{border:1px solid var(--primary);background-color:var(--primary);color:var(--white)}
	</style>
	{/literal}
{/if}{*<!-- /$GlossaryPage neq '' -->*}

{/strip}