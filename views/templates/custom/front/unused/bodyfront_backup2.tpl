{include file="/custom/front/header.tpl"}
{strip}

  {$HomePage}
  <div id="page-content" class="home">

		<!--== Top Slider Wrap Image Slider ==-->
		<section id="top_slider_wrap" class="container-fluid">
			<div class="row no-gutters align-items-center">
				<div class="col-12">

					<!--== Top Slider ==-->
					<div id="top_slider" class="owl-carousel owl-theme images-slider">

						<!-- Item #1 -->
						<div class="item item_1">
							<!-- text wrap -->
              <div class="text_wrap animated fadeIn delay_1">
                <h3 class="animated fadeInUp delay_1">Mobile Responsive and FAST!</h3>
                <p class="animated fadeInUp delay_1_4">Our Canopy CMS is built "mobile first." That means responsive, fast page loading, and easily indexed.</p>
                <a class="btn btn-secondary animated fadeInUp delay_1_8" href="javascript:void(0)">Read more..</a>
              </div><!-- /.text wrap -->
							{/strip}
							<!-- slider image -->
							<picture>
								<source srcset="/images/portfolio/slider/image-desktop-01.jpg"
									media="(min-width:1200px)" />
								<source srcset="/images/portfolio/slider/image-tablet-01.jpg"
									media="(min-width:576px) and (max-width:1199.98px)" />
								<img src="/images/portfolio/slider/image-mobile-01-thumb.jpg"
								data-src="/images/portfolio/slider/image-mobile-01.jpg" class="lazyOwl" alt="slider image 1" />
							</picture><!-- /slider image -->
							{strip}
						</div><!-- /.item -->

						<!-- Item #2 -->
						<div class="item item_2">
							<!-- text wrap -->
              <div class="text_wrap animated fadeIn delay_7">
                <h3 class="animated fadeInUp delay_7">Easily Manageable Admin</h3>
                <p class="animated fadeInUp delay_7_4">Login to your CMS from anywhere to manage your pages and content. Great for businesses on the go!</p>
                <a class="btn btn-secondary animated fadeInUp delay_7_8" href="javascript:void(0)">Read more..</a>
              </div><!-- /.text wrap -->
							{/strip}
							<!-- slider image -->
							<picture>
								<source srcset="/images/portfolio/slider/image-desktop-02.jpg"
									media="(min-width:1200px)" />
								<source srcset="/images/portfolio/slider/image-tablet-02.jpg"
									media="(min-width:576px) and (max-width:1199.98px)" />
								<img src="/images/portfolio/slider/image-mobile-02-thumb.jpg"
								data-src="/images/portfolio/slider/image-mobile-02.jpg" class="lazyOwl" alt="slider image 2" />
							</picture><!-- /slider image -->
							{strip}
						</div><!-- /.item -->

						<!-- Item #3 -->
						<div class="item item_3">
							<!-- text wrap -->
              <div class="text_wrap animated fadeIn delay_13">
                <h3 class="animated fadeInUp delay_13">Automated Search Engine Optimization</h3>
                <p class="animated fadeInUp delay_13_4">The Canopy platform is built for SEO! This includes key page optimization and structured data markup.</p>
                <a class="btn btn-secondary animated fadeInUp delay_13_8" href="javascript:void(0)">Read more..</a>
              </div><!-- /.text wrap -->
							{/strip}
							<!-- slider image -->
							<picture>
								<source srcset="/images/portfolio/slider/image-desktop-03.jpg"
									media="(min-width:1200px)" />
								<source srcset="/images/portfolio/slider/image-tablet-03.jpg"
									media="(min-width:576px) and (max-width:1199.98px)" />
								<img src="/images/portfolio/slider/image-mobile-03-thumb.jpg"
								data-src="/images/portfolio/slider/image-mobile-03.jpg" class="lazyOwl" alt="slider image 3" />
							</picture><!-- /slider image -->
							{strip}
						</div><!-- /.item -->

					</div><!-- /.top_slider -->

				</div><!-- /col -->
			</div><!-- /slider row -->
		</section><!-- /#top_slider_wrap -->
		{literal}
		<script type="text/javascript">
			// Script for images slider
			$(document).ready(function() {
				$("#top_slider.owl-carousel.images-slider").owlCarousel( {
					singleItem: true,
					autoPlay: false,
					slideSpeed: 400,
					paginationSpeed: 800,
					lazyLoad: true,
					stopOnHover: true,
					mouseDrag: true,
					touchDrag: true,
					pagination: false,
					paginationNumbers: false,
					navigation: false,
					navigationText: false,
					transitionStyle: "fade"
				});
			});
		</script>
		{/literal}


		<!--== Service Boxes Section ==-->
		<div id="service_boxes" class="section container">
			<div class="row justify-content-around">

				<!-- service box #1 -->
				<div class="col-12 col-md-4">
					<div class="service-box style-1 animated wow fadeInUp">
						<i class="far fa-tachometer-alt-fast"></i>
						<div class="service-box-content">
							<h4><a href="javascript:void(0)">Mobile Responsive and FAST!</a></h4>
							<p>Our Canopy CMS is built "mobile first." That means responsive, fast page loading, and easily indexed.</p>
						</div><!-- /service-box-content -->
					</div><!-- /service-box -->
				</div><!-- /col -->

				<!-- service box #2 -->
				<div class="col-12 col-md-4">
					<div class="service-box style-1 animated wow fadeInUp">
						<i class="far fa-tools"></i>
						<div class="service-box-content">
							<h4><a href="javascript:void(0)">Easily Managable Admin</a></h4>
							<p>Login to your CMS from anywhere to manage your pages and content. Great for businesses on the go!</p>
						</div><!-- /service-box-content -->
					</div><!-- /service-box -->
				</div><!-- /col -->

				<!-- service box #3 -->
				<div class="col-12 col-md-4">
					<div class="service-box style-1 animated wow fadeInUp">
						<i class="far fa-search-dollar"></i>
						<div class="service-box-content">
							<h4><a href="javascript:void(0)">Search Engine Optimization</a></h4>
							<p>The Canopy platform is built for SEO! This includes key page optimization and structured data markup.</p>
						</div><!-- /service-box-content -->
					</div><!-- /service-box -->
				</div><!-- /col -->

			</div><!-- /row -->
		</div><!-- /container -->


		<!--== Nav Tabs Section ==-->
		<div class="section container">
			<div class="row">
				<div class="col-12">
					<div class="tabs style-2 animated wow fadeInUp">

						<!-- nav tabs -->
						<ul class="nav nav-tabs">
							<li class="nav-item"><a class="nav-link active" href="#tab_1" data-toggle="tab">Optimal Design</a></li>
							<li class="nav-item"><a class="nav-link" href="#tab_2" data-toggle="tab">Mobile Responsive</a></li>
							<li class="nav-item"><a class="nav-link" href="#tab_3" data-toggle="tab">Admin Tools</a></li>
							<li class="nav-item"><a class="nav-link" href="#tab_4" data-toggle="tab">Automated SEO</a></li>
						</ul><!-- /.nav-tabs -->

						<div class="tab-content">

							<!-- tab pane #1 -->
							<div class="tab-pane fade show active" id="tab_1">
								<div class="row">
									<div class="col-12 col-md-6">
										<img class="lazyload" src="/images/index/tabs/nav-tab-01-thumb.jpg" data-src="/images/index/tabs/nav-tab-01.jpg" alt="nav-tab image 1" />
									</div>
									<div class="col-12 col-md-6">
										<div class="title">
											<h4>Optimal Viewing and Pleasurable Experience.</h4>
										</div>
										<p>Lorem ipsum dolor sit amet, consectetur adipiscing elit. Cras hendrerit odio quis viverra tristique. Donec non nisl venenatis arcu consequat lacinia ut in lorem. Vestibulum tincidunt molestie nibh ut cursus. Aenean non maximus turpis. Lorem ipsum dolor sit amet, consectetur adipiscing elit. Cras hendrerit odio quis viverra.</p>
										<p>Maecenas eu pretium lorem. Integer quam arcu, maximus non condimentum sit amet, rutrum a sapien. Curabitur vel nunc posuere, aliquam odio ac, suscipit eros. Vestibulum finibus llamcorper justo et iaculis. Donec sodales id sem at faucibus. Praesent est nisi, bibendum non pellentesque sit amet, gravida id ligula tristique.</p>
										<a class="btn btn-primary" href="javascript:void(0)">Read more</a>
									</div><!-- /col -->
								</div><!-- /row -->
							</div><!-- /tab-pane -->

							<!-- tab pane #2 -->
							<div class="tab-pane fade" id="tab_2">
								<div class="row">
									<div class="col-12 col-md-6">
										<img class="lazyload" src="/images/index/tabs/nav-tab-02-thumb.jpg" data-src="/images/index/tabs/nav-tab-02.jpg" alt="nav-tab image 2" />
									</div>
									<div class="col-12 col-md-6">
										<div class="title">
											<h4>Fast and Responsive for Optimal Cheerfulness.</h4>
										</div>
										<p>Maecenas eu pretium lorem. Integer quam arcu, maximus non condimentum sit amet, rutrum a sapien. Curabitur vel nunc posuere, aliquam odio ac, suscipit eros. Vestibulum finibus llamcorper justo et iaculis. Donec sodales id sem at faucibus. Praesent est nisi, bibendum non pellentesque sit amet, gravida id ligula tristique.</p>
										<p>Donec sodales id sem at faucibus. Praesent est nisi, bibendum non pellentesque sit amet, gravida id ligula. Nulla sit amet tristique diam. In pharetra et nisi quis tristique. Curabitur mattis eros at risus pulvinar, vitae cursus nunc pretium. Cras pellentesque, nibh eu efficitur imperdiet, nibh metus tempor eros, eu porttitor erat odio sit.</p>
										<a class="btn btn-primary" href="javascript:void(0)">Read more</a>
									</div><!-- /col -->
								</div><!-- /row -->
							</div><!-- /tab-pane -->

							<!-- tab pane #3 -->
							<div class="tab-pane fade" id="tab_3">
								<div class="row">
									<div class="col-12 col-md-6">
										<img class="lazyload" src="/images/index/tabs/nav-tab-03-thumb.jpg" data-src="/images/index/tabs/nav-tab-03.jpg" alt="nav-tab image 3" />
									</div>
									<div class="col-12 col-md-6">
										<div class="title">
											<h4>Administrative Tools Providing Much Happiness.</h4>
										</div>
										<p>Donec sodales id sem at faucibus. Praesent est nisi, bibendum non pellentesque sit amet, gravida id ligula. Nulla sit amet tristique diam. In pharetra et nisi quis tristique. Curabitur mattis eros at risus pulvinar, vitae cursus nunc pretium. Cras pellentesque, nibh eu efficitur imperdiet, nibh metus tempor eros, eu porttitor erat odio sit.</p>
										<p>Aenean pretium mi felis, quis eleifend purus sodales dapibus. Donec maximus sollicitudin commodo. Fusce commodo consectetur tortor, et vehicula felis iaculis eu. Vestibulum ante ipsum primis in faucibus orci luctus et ultrices posuere cubilia Curae. Class aptent taciti sociosqu ad litora torquent per conubia nostra.</p>
										<a class="btn btn-primary" href="javascript:void(0)">Read more</a>
									</div><!-- /col -->
								</div><!-- /row -->
							</div><!-- /tab-pane -->

							<!-- tab pane #4 -->
							<div class="tab-pane fade" id="tab_4">
								<div class="row">
									<div class="col-12 col-md-6">
										<img class="lazyload" src="/images/index/tabs/nav-tab-04-thumb.jpg" data-src="/images/index/tabs/nav-tab-04.jpg" alt="nav-tab image 4" />
									</div>
									<div class="col-12 col-md-6">
										<div class="title">
											<h4>Search Engine Optimization for the Ages.</h4>
										</div>
										<p>Aenean pretium mi felis, quis eleifend purus sodales dapibus. Donec maximus sollicitudin commodo. Fusce commodo consectetur tortor, et vehicula felis iaculis eu. Vestibulum ante ipsum primis in faucibus orci luctus et ultrices posuere cubilia Curae. Class aptent taciti sociosqu ad litora torquent per conubia nostra.</p>
										<p>Lorem ipsum dolor sit amet, consectetur adipiscing elit. Cras hendrerit odio quis viverra tristique. Donec non nisl venenatis arcu consequat lacinia ut in lorem. Vestibulum tincidunt molestie nibh ut cursus. Aenean non maximus turpis. Lorem ipsum dolor sit amet, consectetur adipiscing elit. Cras hendrerit odio quis viverra.</p>
										<a class="btn btn-primary" href="javascript:void(0)">Read more</a>
									</div><!-- /col -->
								</div><!-- /row -->
							</div><!-- /tab-pane -->

						</div><!-- /tab-content -->
					</div><!-- /tabs -->
				</div><!-- /col -->
			</div><!-- /row -->
		</div><!-- /container -->


		<!--== Testimonials Section ==-->
		<section id="testimonials" class="section_tall dark-section parallax lazyBack container-fluid">
			<div class="full-section-overlay-color"></div>
				<div class="row">
					<div class="col-12 offset-md-2 col-md-8">
						<div class="testimonials-slider-container animated wow fadeInUp">
							<div class="owl-carousel testimonials-slider">

								<!-- testimonial 1 -->
								<div class="item">
									<div class="testimonial">
										<img class="lazyOwl" data-src="/img/search/authors/craig-rogers-profile.jpg" alt="craig rogers profile" />
										<blockquote>
											<p>Lorem ipsum dolor sit amet, consectetur adipiscing elit. Nunc ut imperdiet purus. Donec ac pretium nunc. Vestibulum id aliquam urna. Proin sed convallis dui. Maecenas eget massa quis mi fringilla porta. Sed ut augue at orci posuere tempor. Aenean feugiat odio est, eget tristique lectus ullamcorper sit amet.</p>
										</blockquote>
										<h4>Craig Rogers, Red Frog</h4>
										<p>Project Manager</p>
									</div><!-- /.testimonial -->
								</div><!-- /.item -->

								<!-- testimonial 2 -->
								<div class="item">
									<div class="testimonial">
										<img class="lazyOwl" data-src="/img/search/authors/eric-yunker-profile.jpg" alt="eric yunker profile" />
										<blockquote>
											<p>Aenean rhoncus dolor justo, eu varius diam fermentum id. Aliquam in ullamcorper purus. Phasellus eleifend, sem quis ullamcorper fringilla, massa nisl pulvinar tellus, a ultricies nisi elit interdum nisl. Duis eu laoreet odio. Nam eu felis eget augue gravida laoreet et tincidunt sem. Aliquam imperdiet, purus id iaculis tincidunt.</p>
										</blockquote>
										<h4>Eric Yunker, Red Frog</h4>
										<p>Lead Programmer</p>
									</div><!-- /.testimonial -->
								</div><!-- /.item -->

								<!-- testimonial 3 -->
								<div class="item">
									<div class="testimonial">
										<img class="lazyOwl" data-src="/img/search/authors/curtis-reed-profile.jpg" alt="curtis reed profile" />
										<blockquote>
											<p>Integer eget sapien sed ante vehicula fringilla. In gravida tellus erat, vel sagittis massa accumsan eget. Nullam egestas pharetra felis, eget gravida neque tincidunt quis. Aliquam erat volutpat. Phasellus et felis mollis, scelerisque urna quis, tempor felis. Aenean tortor sem, efficitur nec molestie dictum, pulvinar vel justo.</p>
										</blockquote>
										<h4>Curtis Reed, Red Frog</h4>
										<p>Brand Manager</p>
									</div><!-- /.testimonial -->
								</div><!-- /.item -->

								<!-- testimonial 4 -->
								<div class="item">
									<div class="testimonial">
										<img class="lazyOwl" data-src="/img/search/authors/mark-sampson-profile.jpg" alt="mark sampson profile" />
										<blockquote>
											<p>Integer eget sapien sed ante vehicula fringilla. In gravida tellus erat, vel sagittis massa accumsan eget. Nullam egestas pharetra felis, eget gravida neque tincidunt quis. Aliquam erat volutpat. Phasellus et felis mollis, scelerisque urna quis, tempor felis. Aenean tortor sem, efficitur nec molestie dictum, pulvinar vel justo.</p>
										</blockquote>
										<h4>Mark Sampson, Red Frog</h4>
										<p>Web Developer</p>
									</div><!-- /.testimonial -->
								</div><!-- /.item -->

							</div><!-- /.testimonials-slider -->

							<!-- testimonials slider nav -->
							<div class="testimonials-slider-navigation">
								<span class="prev hides_992">Prev</span>
								<span class="next hides_992">Next</span>
								<span class="prev shows_992"><i class="fal fa-chevron-left"></i></span>
								<span class="next shows_992"><i class="fal fa-chevron-right"></i></span>
							</div>

						</div><!-- /testimonials-slider-container -->
					</div><!-- /.col -->
				</div><!-- /.row -->
		</section><!-- /#testimonials.section -->
		{literal}
		<script type="text/javascript">
			// Script for testimonials slider
			$(document).ready(function() {
				$("#testimonials .owl-carousel.testimonials-slider").owlCarousel( {
					singleItem: true,
					autoPlay: 8000,
					slideSpeed: 400,
					paginationSpeed: 800,
					lazyLoad: true
				});
			});
		</script>
		{/literal}


		<!--== Full-Width Call To Action ==-->
		<section id="call_to_action" class="section_tall dark-section container-fluid animated wow fadeIn duration_1_5">
			<div class="row">
				<div class="col-12 text-center animated wow fadeInUp delay_5ms">
					<h3>Are you ready for the time of your life?</h3>
					<h2>Buy Canopy Now!</h2>
					<a href="#contactModal" data-toggle="modal" title="Contact Us" target="_blank">Contact Us Today!</a>
				</div><!-- /col -->
			</div><!-- /row -->
		</section><!-- /#call_to_action.section -->


		<!--== Article Feed Display Widget ==-->
		{if $sectionLists.5.articleList|count == 0}{else}
		<div id="page_article_widget" class="section_short container">
			<div class="row">
 
				<!-- article feed title -->
				<div class="col-12">
					<div class="headline">
						<h2 class="animated wow fadeInUp">
						<a href="{$THEFULLURL}Feed/{$sectionLists.5.url}" title="{$sectionLists.5.name}">{$sectionLists.5.name}</a>
						</h2>
						<p class="animated wow fadeInUp">Latest From {$sectionLists.5.name}</p>
					</div>
				</div><!-- /.col -->

				<!-- begin article feed -->
				{foreach from=$sectionLists.5.articleListRandomThree item=myMenuItem}
				<div class="col-12 col-md-4 animated wow fadeInUp delay_5ms">
					<div class="blog-article widget">
						<!-- img thumbnail/date -->
						<div class="blog-article-thumbnail">
							<a class="post-title" href="{$myMenuItem.FeedItemURL}" title="{$myMenuItem.FeedItemTitle}">
							<img class="lazyload" src="/images/placeholder.svg" data-src="{$myMenuItem.FeedImage}" alt="{$myMenuItem.FeedItemTitle}" /></a>
							<div class="date">
								{$myMenuItem.CreatedDate|date_format:"%d"}
								<small>{$myMenuItem.CreatedDate|date_format:"%B"}</small>
							</div>
						</div>
						<!-- article details -->
						<div class="blog-article-details">
							<h4>
								<a class="post-title" href="{$myMenuItem.FeedItemURL}" title="{$myMenuItem.FeedItemTitle}">{$myMenuItem.FeedItemTitle|wordwrap|truncate:46}</a>
							</h4>
							<p>{$myMenuItem.FeedItemDesc|strip_tags|wordwrap|truncate:146}</p>
							<a href="{$myMenuItem.FeedItemURL}" title="{$myMenuItem.FeedItemTitle}">Read More</a>
						</div><!-- /.blog-article-details -->
					</div><!-- /.blog-article -->
				</div><!-- /.col 4 -->
				{/foreach}

			</div><!-- /.row -->
		</div><!-- /.container -->
		{/if}

	</div><!-- /home page content -->

	{*
	<script type="text/javascript">
		// Script for page scroll animation
		$('#features_overview').click(function() {
			$('html, body').animate( {
				scrollTop: $('#target_3').offset().top
			}, 1500,'swing');
		});

		$('#business_demos').click(function() {
			$('html, body').animate( {
				scrollTop: $('#target_2').offset().top
			}, 1250,'swing');
		});

		$('#start_now').click(function() {
			$('html, body').animate( {
				scrollTop: $('#target_1').offset().top
			}, 1000,'swing');
		});
	</script>
	*}

{/strip}
{include file="/custom/front/footer.tpl"}