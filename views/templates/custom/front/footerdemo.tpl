{strip}

			<!--== Begin Footer (style-1) ==-->
			<footer class="" itemscope="" itemtype="https://schema.org/WPFooter">
				<meta itemprop="name" content="{$CompanyName} Site Footer" />

				<!-- footer - footer-1 -->
				<section class="footer footer-1 container-fluid py-40 px-0 pt-lg-60 pb-lg-50 footer-dark">
					<div class="container">
						<div class="row">

							<!-- footer contact -->
							<div class="col-12 col-md-6 col-lg-4 bg-dynamic-left">
								<h6 class="title w-100 font-600">Get in Touch</h6>
								<ul class="nav icon-list flex-column mb-10 mb-lg-0">
									<li class="nav-item phone">Phone
										<a class="nav-link" href="tel:{$CompanyPhoneLink}" name="phone link">{$CompanyPhone}</a>
									</li>
									<li class="nav-item email">Email
										<a class="nav-link" href="#contactModal" data-toggle="modal" name="contact link"><i class="far fa-at"></i>Contact</a>
									</li>
									<li class="nav-item address">Address
										<a class="nav-link" href="{$CompanyMapLink}" name="location map link" target="_blank">
											{$CompanyStreet} <br class="" />
											{$CompanyCity}, {$CompanyState} {$CompanyZip}
										</a>
									</li>
								</ul><!-- /.nav -->
							</div><!-- /.col -->

							<!-- footer nav -->
							<div class="col-12 col-md-6 col-lg-4">
								<h6 class="title w-100 font-600">Useful Links</h6>
								<nav class="" itemscope="" itemtype="https://schema.org/SiteNavigationElement">
									<meta itemprop="name" content="{$CompanyName} footer navigation" />
									<ul class="nav arrow-list flex-column mb-10 mb-lg-0">
										<li class="nav-item"><a class="nav-link" href="#" name="navigation link">About Us</a></li>
										<li class="nav-item"><a class="nav-link" href="/contact/" name="navigation link">Contact Us</a></li>
										<li class="nav-item">
										<a class="nav-link" href="#privacyModal" data-toggle="modal" name="navigation link">Privacy Policy</a>
										</li>
										<li class="nav-item"><a class="nav-link" href="/login/" name="navigation link" target="_blank">Login</a></li>
									</ul><!-- /.nav -->

									<!-- social icons -->
									<div class="btn-group social mb-30 mt-lg-20 mb-lg-0" aria-label="social media icons" role="group">
										{if $FacebookURL neq ''}
										<a class="btn" href="{$FacebookURL}" name="facebook link" type="button" target="_blank" rel="noopener noreferrer">
										<i class="fab fa-facebook"></i></a>
										{/if}
										{if $TwitterURL neq ''}
										<a class="btn" href="{$TwitterURL}" name="twitter link" type="button" target="_blank" rel="noopener noreferrer">
										<i class="fab fa-twitter"></i></a>
										{/if}
										{if $InstagramURL neq ''}
										<a class="btn" href="{$InstagramURL}" name="instagram link" type="button" target="_blank" rel="noopener noreferrer">
										<i class="fab fa-instagram"></i></a>
										{/if}
										{if $YouTubeURL neq ''}
										<a class="btn" href="{$YouTubeURL}" name="youtube link" type="button" target="_blank" rel="noopener noreferrer">
										<i class="fab fa-youtube"></i></a>
										{/if}
										{if $PinterestURL neq ''}
										<a class="btn" href="{$PinterestURL}" name="pinterest link" type="button" target="_blank" rel="noopener noreferrer">
										<i class="fab fa-pinterest"></i></a>
										{/if}
										{if $LinkedinURL neq ''}
										<a class="btn" href="{$LinkedinURL}" name="linkedin link" type="button" target="_blank" rel="noopener noreferrer">
										<i class="fab fa-linkedin-in"></i></a>
										{/if}
									</div><!-- /.btn-group.social -->
								</nav>
							</div><!-- /.col -->

							<!-- footer blog post widget -->
							<div class="col-12 col-lg-4">
								<h6 class="title w-100 font-600">{$sectionLists.5.name}</h6>
								<!-- blog post carousel | data-interval="5000" -->
								<div id="postCarousel-1" class="carousel slide mb-50 mb-lg-30" data-ride="false">

									<!-- carousel indicators -->
									<ol class="carousel-indicators bottom-n50 bottom-lg-n30 mb-0">
										{foreach from=$sectionLists.5.articleListRecentThree item=blogPostItem}
										<li class="{if $blogPostItem@first}active{/if}" data-target="#postCarousel-1" data-slide-to="{$blogPostItem@index}"></li>
										{/foreach}
									</ol>

									<div class="carousel-inner">
										<!-- carousel item -->
										{foreach from=$sectionLists.5.articleListRecentThree item=blogPostItem}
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
															<h6 class="card-title mb-5 font-17 font-md-24 font-lg-16 font-xl-18">
																<a class="d-block tap-target-12" href="{$postItemURL}" name="blog post link">
																	{$postItemTitle|strip|truncate:50}
																</a>
															</h6>
															<p class="card-text font-15 font-md-18 font-lg-15 italic mb-5">
																Published <span class="">{$postItemDate|date_format:'%b %e, %Y'}</span>
															</p>
															<p class="card-text mb-0">
																<a class="d-block btn-link-md hover-arrow-center tap-target-15 font-600" href="{$postItemURL}" name="blog post link">Read More</a>
															</p>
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
										Powered by <a class="d-inline-block tap-target-12" href="{$OurCompanyURL}" title="{$OurCompanyName}" name="developer's link" target="_blank">
										<img class="lazyload" src="/img/1px.png" data-src="{$OurCompanyLogo}" alt="{$OurCompanyName} logo" />
										</a>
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

    </main><!-- /#main-container -->

    <!-- #scroll-up button -->
    <a id="scroll-up" class="" href="javascript:void(0)" name="scroll-up button"><i class="fal fa-angle-up"></i></a>

    <!-- Linked javascript -->
		{*!-- The contents of "vendor.bundle.min.js" include bootstrap v4.3.1 & lazysizes v5.1.2 (lazyloading media) --!*}
    <script type="text/javascript" src="/assets/js/vendor.bundle.min.js" async></script>
    <script type="text/javascript" src="https://kit.fontawesome.com/a811e8ed39.js" async></script>
		<script type="text/javascript" src="https://www.google.com/recaptcha/api.js" async defer></script>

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