{strip}

					<!--== Begin Footer (style-1) ==-->
					<footer class="">

						<!-- footer - footer-1 -->
						<section class="footer footer-1 container-fluid py-40 px-0 pt-lg-60 pb-lg-50 footer-dark">
							<div class="container">
								<div class="row">

									<!-- footer contact -->
									<div class="col-12 col-md-6 col-lg-4 bg-dynamic-left">
										<h6 class="title w-100 font-600">Get in Touch</h6>
										<ul class="nav icon-list flex-column mb-10 mb-lg-0">
											<li class="nav-item phone">Phone
												<a class="nav-link" href="tel:{$CompanyPhoneLink}" title="phone link">{$CompanyPhone}</a>
											</li>
											<li class="nav-item email">Email
												<a class="nav-link" href="#contactModal" data-toggle="modal" title="contact link"><i class="far fa-at"></i>Contact</a>
											</li>
											<li class="nav-item address">Address
												<a class="nav-link" href="{$CompanyMapLink}" title="location map link" target="_blank">
													{$CompanyStreet} <br class="" />
													{$CompanyCity}, {$CompanyState} {$CompanyZip}
												</a>
											</li>
											<li class="nav-item hours mb-30 mb-lg-0" data-toggle="collapse" data-target="#hoursRow" aria-expanded="false" aria-controls="hoursRow">Hours <i class="click">(click to view)</i>
												<div class="collapse row gutters-0" id="hoursRow">
													<ul class="col-3-half col-lg-4-half li-none ml-0">
														<li class="nav-li">Monday:</li>
														<li class="nav-li">Tuesday:</li>
														<li class="nav-li">Wednesday:</li>
														<li class="nav-li">Thursday:</li>
														<li class="nav-li">Friday:</li>
														<li class="nav-li">Saturday:</li>
														<li class="nav-li">Sunday:</li>
													</ul>
													<ul class="col-8-half col-lg-7-half li-none ml-0">
														<li class="">
															<a class="nav-li" href="{$CompanyMapLink}" target="_blank">
															{if $monOpens eq ''}<i>Closed</i>{elseif $monOpens eq 0}Open 24 hours{else}{$monOpens|date_format:'%l:%M %p'} - {$monCloses|date_format:'%l:%M %p'}{/if}
															</a>
														</li>
														<li class="">
															<a class="nav-li" href="{$CompanyMapLink}" target="_blank">
															{if $tueOpens eq ''}<i>Closed</i>{elseif $tueOpens eq 0}Open 24 hours{else}{$tueOpens|date_format:'%l:%M %p'} - {$tueCloses|date_format:'%l:%M %p'}{/if}
															</a>
														</li>
														<li class="">
															<a class="nav-li" href="{$CompanyMapLink}" target="_blank">
															{if $wedOpens eq ''}<i>Closed</i>{elseif $wedOpens eq 0}Open 24 hours{else}{$wedOpens|date_format:'%l:%M %p'} - {$wedCloses|date_format:'%l:%M %p'}{/if}
															</a>
														</li>
														<li class="">
															<a class="nav-li" href="{$CompanyMapLink}" target="_blank">
															{if $thuOpens eq ''}<i>Closed</i>{elseif $thuOpens eq 0}Open 24 hours{else}{$thuOpens|date_format:'%l:%M %p'} - {$thuCloses|date_format:'%l:%M %p'}{/if}
															</a>
														</li>
														<li class="">
															<a class="nav-li" href="{$CompanyMapLink}" target="_blank">
															{if $friOpens eq ''}<i>Closed</i>{elseif $friOpens eq 0}Open 24 hours{else}{$friOpens|date_format:'%l:%M %p'} - {$friCloses|date_format:'%l:%M %p'}{/if}
															</a>
														</li>
														<li class="">
															<a class="nav-li" href="{$CompanyMapLink}" target="_blank">
															{if $satOpens eq ''}<i>Closed</i>{elseif $satOpens eq 0}Open 24 hours{else}{$satOpens|date_format:'%l:%M %p'} - {$satCloses|date_format:'%l:%M %p'}{/if}
															</a>
														</li>
														<li class="">
															<a class="nav-li" href="{$CompanyMapLink}" target="_blank">
															{if $sunOpens eq ''}<i>Closed</i>{elseif $sunOpens eq 0}Open 24 hours{else}{$sunOpens|date_format:'%l:%M %p'} - {$sunCloses|date_format:'%l:%M %p'}{/if}
															</a>
														</li>
													</ul>
												</div>
											</li><!-- /.hours -->
										</ul><!-- /.nav -->
									</div><!-- /.col -->

									<!-- footer nav -->
									<div class="col-12 col-md-6 col-lg-4">
										<h6 class="title w-100 font-600">Useful Links</h6>
										<nav id="foot-1" itemscope="" itemtype="https://schema.org/SiteNavigationElement">
											<meta itemprop="name" content="Footer navigation" />
											<ul class="nav arrow-list flex-column mb-10 mb-lg-0">
												<li class="nav-item"><a class="nav-link" href="/program/" title="navigation link">About Us</a></li>
												<li class="nav-item"><a class="nav-link" href="/contact/" title="navigation link">Contact Us</a></li>
												<li class="nav-item">
												<a class="nav-link" href="#privacyModal" data-toggle="modal" title="navigation link">Privacy Policy</a>
												</li>
												<li class="nav-item"><a class="nav-link" href="/login/" title="navigation link" target="_blank">Login</a></li>
											</ul><!-- /.nav -->

											<!-- social icons -->
											<div class="btn-group social mb-30 mt-lg-20 mb-lg-0" aria-label="social media icons" role="group">
												{if $FacebookURL neq ''}
												<a class="btn" href="{$FacebookURL}" title="facebook link" type="button" target="_blank" rel="noopener noreferrer">
												<i class="fab fa-facebook"></i></a>
												{/if}
												{if $TwitterURL neq ''}
												<a class="btn" href="{$TwitterURL}" title="twitter link" type="button" target="_blank" rel="noopener noreferrer">
												<i class="fab fa-twitter"></i></a>
												{/if}
												{if $InstagramURL neq ''}
												<a class="btn" href="{$InstagramURL}" title="instagram link" type="button" target="_blank" rel="noopener noreferrer">
												<i class="fab fa-instagram"></i></a>
												{/if}
												{if $YouTubeURL neq ''}
												<a class="btn" href="{$YouTubeURL}" title="youtube link" type="button" target="_blank" rel="noopener noreferrer">
												<i class="fab fa-youtube"></i></a>
												{/if}
												{if $PinterestURL neq ''}
												<a class="btn" href="{$PinterestURL}" title="pinterest link" type="button" target="_blank" rel="noopener noreferrer">
												<i class="fab fa-pinterest"></i></a>
												{/if}
												{if $LinkedinURL neq ''}
												<a class="btn" href="{$LinkedinURL}" title="linkedin link" type="button" target="_blank" rel="noopener noreferrer">
												<i class="fab fa-linkedin-in"></i></a>
												{/if}
											</div><!-- /.btn-group.social -->
										</nav>
									</div><!-- /.col -->

									<!-- footer blog post widget -->
									<div class="col-12 col-lg-4">
										<h6 class="title w-100 font-600">{$sectionLists.$FooterWidgetID.name}</h6>
										<!-- blog post carousel | data-interval="5000" -->
										<div id="postCarousel-1" class="carousel slide mb-50 mb-lg-30" data-ride="carousel">

											<!-- carousel indicators -->
											<ol class="carousel-indicators bottom-n50 bottom-lg-n30 mb-0">
												{foreach from=$sectionLists.$FooterWidgetID.$FooterWidgetType item=blogPostItem}
												<li class="{if $blogPostItem@first}active{/if}" data-target="#postCarousel-1" data-slide-to="{$blogPostItem@index}"></li>
												{/foreach}
											</ol>

											<div class="carousel-inner">
												<!-- carousel item -->
												{foreach from=$sectionLists.$FooterWidgetID.$FooterWidgetType item=blogPostItem}
													{assign var="postItemTitle" value=$blogPostItem.FeedItemTitle}
													{assign var="postItemURL" value=$blogPostItem.FeedItemURL}
													{assign var="postItemImage" value=$blogPostItem.FeedImage|default:{$ImgPlaceholder}}
													{assign var="postItemDate" value=$blogPostItem.FeedItem.PostDate|default:{$blogPostItem.CreatedDate}}
													<div class="carousel-item{if $blogPostItem@first} active{/if}">
														<div class="card">
															<img class="lazyload cover card-img-top h-200px h-sm-275px h-md-350px h-lg-175px h-xl-200px rounded" src="/img/1px.png" data-src="{$postItemImage}" alt="{$postItemTitle}" />
															<div class="section-overlay-2 rounded"></div>
															<div class="card-img-overlay d-flex py-10 px-15 p-md-25 p-lg-15 rounded bg-gradient-top-25-100">
																<div class="align-self-end text-center mx-auto">
																	<h6 class="card-title mb-5 font-heading--13 font-heading-md--6 font-heading-lg--14 font-heading-xl--12">
																		<a class="d-block tap-target-12" href="{$postItemURL}" title="blog post link">{$postItemTitle|truncate:50}</a>
																	</h6>
																	<p class="card-text font-body--1 font-body-md-2 font-body-lg--1 italic mb-5">
																		Published <span class="">{$postItemDate|date_format:'%b %e, %Y'}</span>
																	</p>
																	{*<p class="card-text mb-0">
																		<a class="d-block btn-link-md hover-arrow-center tap-target-15 font-600" href="{$postItemURL}" title="blog post link">Read More</a>
																	</p>*}
																</div>
															</div><!-- /.card-body -->
														</div><!-- /.card -->
													</div><!-- /.carousel-item -->
												{/foreach}
											</div><!-- /.carousel-inner -->
										</div><!-- /.carousel -->
									</div><!-- /.col -->

								</div><!-- /.row -->
							</div><!-- /.container -->
						</section><!-- /#footer -->


						<!-- footer-1 bottom -->
						<section class="footer-bottom container-fluid py-20 px-0">
							<div class="container">
								<div class="row align-items-center">

									<!-- footer logo -->
									<div class="offset-3 col-6 offset-sm-4 col-sm-4 offset-lg-0 col-lg-4 bg-dynamic-left">
										<a class="d-block mb-15 mb-lg-0 px-md-20 px-lg-0" href="/" title="{$CompanyName} home page">
											<img class="logo-light lazyload position-relative w-100 h-auto w-lg-200px" src="/img/1px.png" data-src="{$BannerLogoWhite}" alt="{$CompanyName} logo" />
											<img class="logo-color lazyload position-relative w-100 h-auto w-lg-200px" src="/img/1px.png" data-src="{$BannerLogoColor}" alt="{$CompanyName} logo" />
										</a>
									</div><!-- /.col -->

									<!-- footer links/copyright -->
									<div class="col-12 col-lg-8">
										<ul class="nav flex-column flex-lg-row align-items-center separator-lg-list bullet justify-content-lg-end mb-0 text-center text-lg-right">
											<li class="nav-item">
												{$CompanyName} &copy; {$smarty.now|date_format:'%Y'}
											</li>
											{if $HomePage neq ''}
											<li class="nav-item powered transition">
												Powered by <a class="d-inline-block tap-target-12" href="{$OurCompanyURL}" title="{$OurCompanyName}" target="_blank"><img class="lazyload" src="/img/1px.png" data-src="{$OurCompanyLogo}" alt="{$OurCompanyName} logo" /> {$OurCompanyName}</a>
											</li>
											{else}
											<li class="nav-item d-none d-lg-list-item">All Rights Reserved</li>
											{/if}
										</ul><!-- /.nav -->
									</div><!-- /.col -->

								</div><!-- /.row -->
							</div><!-- /.container -->
						</section><!-- /#footer-bottom -->

					</footer><!-- /main footer -->

			<!--[if lte IE 9]>
			<div style="position:fixed;width:100%;height:auto;font-size:12px;text-align:center;color:#fff;background-color:#000;left:0;right:0; bottom:0;padding:10px 20px;margin:0 auto;z-index:999">This site uses "newer" development tools that are not compatible with older browsers (like yours). For a better browsing experience, try using a newer browser, such as <a style="color:#ffc107" href="https://www.google.com/chrome/" target="_blank" rel="noopener noreferrer" title="chrome download link">Chrome</a>, <a style="color:#ffc107" href="https://support.apple.com/downloads/safari" target="_blank" rel="noopener noreferrer" title="safari download link">Safari</a>, or <a style="color:#ffc107" href="https://www.mozilla.org/en-US/firefox/new/" target="_blank" rel="noopener noreferrer" title="firefox download link">Firefox</a>. Thank you.</div>
			<![endif]-->
    </main><!-- /#main-container -->

		{*!-- Below is the "cookies" notification popup. When ready to go live, remove the comment braces surrounding the container. --!*}

		{*!----- blocked content -------
		{if $HomePage neq ''}
		<!-- cookies notification -->
		<div id="cookies_notification" class="cookie_wrap animated fadeInUp delay-3-5s duration-1s">
			<div class="d-flex align-items-center">
				<div class="left d-none d-sm-block text-center">
					<i class="fas fa-user-lock text-secondary"></i>
				</div>
				<div class="middle-left flex-grow-1 text-md-center">
					<p class="text-white mb-0"><span>This website uses cookies. </span>By using our website, you agree to our <a class="text-white" href="#cookieModal" data-toggle="modal" data-dismiss="cookies_notification" title="cookie policy">cookie policy</a>.</p>
				</div>
				<div class="middle-right text-center">
					<a class="btn btn-warning mb-0" data-dismiss="cookies_notification" href="javascript:void(0)" title="dismiss notification">Got It</a>
				</div>
				<div class="right d-none d-sm-block text-center">
					<a class="text-white" data-dismiss="cookies_notification" href="javascript:void(0)" title="dismiss notification"><i class="far fa-times"></i></a>
				</div>
			</div>
		</div><!-- /#cookies_notification -->
		{literal}
		<script type="text/javascript">$('a[data-dismiss="cookies_notification"]').on('click', function() {$('#cookies_notification').hide();});</script>
		{/literal}
		{include file="/custom/front/view_modal_cookie.tpl"}
		{/if}<!-- /$HomePage neq '' -->
		-------------------------------------*}

		{include file="/custom/front/view_modal_contact.tpl"}
		{include file="/custom/front/view_modal_privacy.tpl"}

    <!-- #scroll-up button -->
    <a id="scroll-up" class="" href="javascript:void(0)" title="scroll-up button"><i class="fal fa-angle-up"></i></a>

    <!-- Linked javascript -->
		{*!-- The contents of "vendor.bundle.min.js" include bootstrap v4.3.1 & lazysizes v5.1.2 (lazyloading media) --!*}
    <script type="text/javascript" src="/assets/js/vendor.bundle.min.js" async></script>
    <script type="text/javascript" src="https://kit.fontawesome.com/a811e8ed39.js" async></script>
	<script type="text/javascript" src="https://www.google.com/recaptcha/api.js" async defer></script>


<chat-widget location-id="6aa1d83c7fe64bcd17d92ebc" style="--chat-widget-primary-color: #212529B0; --chat-widget-active-color:#212529B0 ;--chat-widget-bubble-color: #212529B0 ;" heading="Soulegria Team" sub-heading="Are You Interested In:
  
  •⁠  ⁠IOP
  (Intensive Outpatient Therapy Services)
  
  •⁠  ⁠COACHING
  (Meet Our Coaches)
  
  or
  
  •⁠  ⁠FAILURE TO LAUNCH
  (Young Adult Assisted Living)
  
  Please provide your answer in the message section:" prompt-msg="What are you interested in? Text us here." use-email-field="true" success-msg="Please check your phone or email for the next steps." thank-you-msg="Thank you for reaching out!" prompt-avatar="https://firebasestorage.googleapis.com/v0/b/highlevel-backend.appspot.com/o/locationPhotos%2FZNtYdMbGhT9goB8kFBvR%2Fchat-widget-person?alt=media&token=2f9b0fcc-0403-4ae9-bee2-799daec4995d" agency-name="dappr" agency-website="www.bedappr.com" primary-color="#212529B0" show-consent-checkbox="true"></chat-widget>
<script src="https://widgets.leadconnectorhq.com/loader.js" data-resources-url="https://widgets.leadconnectorhq.com/chat-widget/loader.js" data-widget-id="6aa1d83c7fe64bcd17d92ebc"></script>

	<script src="https://link.godappr.io/js/form_embed.js"></script>


    <!-- Inline javascript -->
    {literal}
		<script type="text/javascript">
			// go back button - add onclick="goBack()" to link element
			function goBack(){window.history.back();}
		</script>
		<script type="text/javascript">
			// #scroll-up button
			function show_hide_scroll_top(){if($(window).scrollTop()>$(window).height()*2){$("#scroll-up").addClass("show")}else{$("#scroll-up").removeClass("show")}}$("#scroll-up").click(function(){$("html, body").animate({scrollTop:0},800)});$(document).ready(function(){show_hide_scroll_top()});$(window).scroll(function(){show_hide_scroll_top()});
		</script>
		<script type="text/javascript">
			// Script for smooth scroll
			$('a[href*="#"]').not('[href="#"]').not('a.nav-link').not('[data-toggle]').not('[data-dismiss]').not('[data-slide]').click(function(event) {
			if (location.pathname.replace(/^\//, '') == this.pathname.replace(/^\//, '') && location.hostname == this.hostname) {
			var target = $(this.hash); target = target.length ? target : $('[name=' + this.hash.slice(1) + ']');
			if (target.length) {event.preventDefault(); $('html,body').animate( {scrollTop: target.offset().top -60}, 1000, 'swing', function() {
			var $target = $(target); $target.focus(); if ($target.is(":focus")) {return false;} else {$target.attr('tabindex','-1'); $target.focus();};});}}});
		</script>
    <script type="text/javascript">
      // Script for lazyloading backround image
      document.addEventListener("DOMContentLoaded", function() {var lazyBackgrounds = [].slice.call(document.querySelectorAll(".lazyback"));if ("IntersectionObserver" in window) {let lazyBackgroundObserver = new IntersectionObserver(function(entries, observer) {entries.forEach(function(entry) {if (entry.isIntersecting) {entry.target.classList.add("visible");lazyBackgroundObserver.unobserve(entry.target);}});}); lazyBackgrounds.forEach(function(lazyBackground) {lazyBackgroundObserver.observe(lazyBackground);});}});
    </script>
    <script type="text/javascript">
      // Script for lazyloading local video
      document.addEventListener("DOMContentLoaded", function() {var lazyVideos = [].slice.call(document.querySelectorAll("video.lazyVid"));
      if ("IntersectionObserver" in window) {var lazyVideoObserver = new IntersectionObserver(function(entries, observer) {
      entries.forEach(function(video) {if (video.isIntersecting) {for (var source in video.target.children) {var videoSource = video.target.children[source]; if (typeof videoSource.tagName === "string" && videoSource.tagName === "SOURCE") {videoSource.src = videoSource.dataset.src;}} video.target.load();video.target.classList.remove("lazyVid");lazyVideoObserver.unobserve(video.target);}});});
      lazyVideos.forEach(function(lazyVideo) {lazyVideoObserver.observe(lazyVideo);});}});
    </script>
		<script type="text/javascript">
			// script for alert popup and same page refresh on form submit
			$('form.return_stay').submit(function(){var c = confirm('Your input will be submitted, thank you!');return c;});
		</script>
		<script type="text/javascript">
			// Script for phone# form input format
			$('input[type="tel"]').keyup(function(){$(this).val(function(a,b){return b.replace(/^(\+1-)|(\+1)/,"")});$(this).val(function(a,b){return b.replace(/\((\d{3})\)\s+(\d{3})-(\d{4})/,"$1-$2-$3")});$(this).val(function(a,b){return b.replace(/\((\d{3})\)(\d{3})-(\d{4})/,"$1-$2-$3")});$(this).val(function(a,b){return b.replace(/\((\d{3})\)(\d{3})(\d{4})/,"$1-$2-$3")});$(this).val(function(a,b){return b.replace(/(\d{3})-(\d{3})(\d{4})/,"$1-$2-$3")});$(this).val(function(a,b){return b.replace(/(\d{3})(\d{3})(\d{4})/,"$1-$2-$3")})}).trigger("keyup");
		</script>
		<script type="text/javascript">
			// script for required attribute on form fields
			$(function(){
				$('input:required').each(function(){var inputPlaceholder = $(this).attr('placeholder');var inputMaxlength = $(this).attr('maxlength');$(this).attr('placeholder', inputPlaceholder + ' *');if (inputMaxlength != undefined){$(this).attr('title', 'The ' + inputPlaceholder + ' field is required and has max of ' + inputMaxlength + ' characters');}else{$(this).attr('title', 'The ' + inputPlaceholder + ' field is required');}});
				$('select:required').each(function(){var selectName = $(this).attr('name');$(this).attr('title', 'The ' + selectName + ' field is required');});
				$('textarea').each(function(){var textareaMaxlength = $(this).attr('maxlength');if (textareaMaxlength != undefined) {$(this).attr('title', 'This field has max of ' + textareaMaxlength + ' characters');}});
			});
		</script>
    {/literal}

		{*!------ Javascript currently unused ---------
		<script type="text/javascript">
			// script for click/toggle "view more"
			$(function(){$(".view.more").text("More")});
			$(".view-more").click(function(){
				$(".view-more .view").toggleClass("more");
				$(".view-more .view").toggleClass("less");
				$(".view.less").text("Less");
				$(".view.more").text("More");
				$(".view-more+.collapse").toggleClass("peek");
				$(".view-more+.collapse>.section-overlay").toggleClass("opacity-0")
			});
		</script>
		<script type="text/javascript">
			// script for popovers and popover dismiss trigger
			$(function(){$('[data-toggle="popover"]').popover();$(".popover-dismiss").popover({trigger:"focus"})});
		</script>
		--------- /end unused Javascript -------------!*}

	</body>
</html>
{/strip}