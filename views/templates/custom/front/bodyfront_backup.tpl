{include file="custom/front/header.tpl"}
{strip}

	<!--== Begin {$HomePage} ==-->
  <article id="page-content" class="home">

		<!-- Hero carousel -->
		<div id="heroCarousel" class="carousel slide carousel-fade" data-ride="carousel" data-interval="7500">
			<div class="carousel-inner">

				<!-- carousel item -->
				<div class="carousel-item active">

					{*!-- * BEGIN HERE if moving "hero wrap" outside of the "carousel slide" container to permanent location during development * --!*}
					<!--== Top Hero Wrap ==-->
					<section id="hero-wrap-2" class="hero-wrap hero-2 container-fluid h-above-fold overflow-hidden px-0 mb-0">
						<div class="container">
							<div class="row h-above-fold align-items-center">
								<!-- hero img wrap -->
								<div class="col-12 col-lg-6 col-xl-5 hero-img-wrap align-self-lg-end">
									<img class="lazyload d-block d-md-none animated fadeIn delay-5ms" alt="image" src="/img/1px.png" data-src="/images/portfolio/slider/cropped-standing-girl-on-phone-sm.png" />
									<img class="lazyload d-none d-md-block d-lg-none animated fadeIn delay-5ms" alt="image" src="/img/1px.png" data-src="/images/portfolio/slider/cropped-standing-girl-on-phone-md.png" />
									<img class="lazyload d-none d-lg-block animated fadeIn delay-5ms" alt="image" src="/img/1px.png" data-src="/images/portfolio/slider/cropped-standing-girl-on-phone-lg.png" />
								</div><!-- /.hero-img-wrap -->
								<!-- hero text -->
								<div class="col-12 col-lg-6 col-xl-7 hero-text">
									<h5 class="mb-0 text-center text-lg-left text-white">
										<span class="d-block font-heading--8 font-heading-md--2">
											The full gamut of <br class="d-md-none" />marketing solutions..
										</span>
										<span class="d-block font-heading-md--4">Lead management + CRM + eCommerce..</span>
										<span class="d-block font-heading-md--4">SEARCH ENGINE OPTIMIZED.</span>
									</h5>
								</div><!-- /.hero-text -->
							</div><!-- /.row -->
						</div><!-- /.container -->
						<!-- scroll arrow -->
						<a class="d-none d-lg-block arrow text-center text-white text-white-hover" href="#service_boxes" title="scroll button">
							<i class="far fa-long-arrow-down"></i>
						</a>
					</section><!-- /#top-hero-wrap -->

				</div><!-- /.carousel-item -->

				<!-- carousel item -->
				<div class="carousel-item">

					{*!-- * BEGIN HERE if moving "hero wrap" outside of the "carousel slide" container to permanent location during development * --!*}
					<!--== Top Hero Wrap ==-->
					<section id="hero-wrap-1" class="hero-wrap hero-1 container-fluid h-above-fold overflow-hidden px-0 mb-0">
						<div class="container">
							<div class="row h-above-fold align-items-center">
								<!-- hero text -->
								<div class="col-12 col-lg-6 col-xl-7 hero-text">
									<h5 class="mb-0 text-center text-lg-left text-white">
										<span class="d-block font-heading--8 font-heading-md--2">A complete content management system..</span>
										<span class="d-block font-heading-md--4">And content delivery platform..</span>
										<span class="d-block font-heading-md--4">BUILT MOBILE FIRST.</span>
									</h5>
								</div><!-- /.hero-text -->
								<!-- hero img wrap -->
								<div class="col-12 col-lg-6 col-xl-5 hero-img-wrap">
									<img class="lazyload d-block d-md-none animated fadeIn delay-5ms" alt="image" src="/img/1px.png" data-src="/images/portfolio/slider/cropped-sitting-girl-on-phone-sm.png" />
									<img class="lazyload d-none d-md-block d-lg-none animated fadeIn delay-5ms" alt="image" src="/img/1px.png" data-src="/images/portfolio/slider/cropped-sitting-girl-on-phone-md.png" />
									<img class="lazyload d-none d-lg-block animated fadeIn delay-5ms" alt="image" src="/img/1px.png" data-src="/images/portfolio/slider/cropped-sitting-girl-on-phone-lg.png" />
									<div class="hero-img-shadow animated fadeIn delay-8ms">
										<span class="img-shadow shadow-left"></span>
										<span class="img-shadow shadow-right"></span>
									</div>
								</div><!-- /.hero-img-wrap -->
							</div><!-- /.row -->
						</div><!-- /.container -->
						<!-- scroll arrow -->
						<a class="d-none d-lg-block arrow text-center text-white text-white-hover" href="#service_boxes" title="scroll button">
							<i class="far fa-long-arrow-down"></i>
						</a>
					</section><!-- /#top-hero-wrap -->

				{*!-- # ALTERNATIVE HERO - for a full-width cover image with text, use the "hero-wrap" container template below (no css included).
								# Also, be sure to remove the unneeded existing css (beginning with .hero-wrap) in /custom/front/view_header_inline_css.tpl.
					<!--== Top Hero Wrap ==-->
					<section id="hero-wrap" class="hero-wrap position-relative container-fluid h-above-fold px-0 mb-0">
						<!-- hero img wrap -->
						<div class="hero-img-wrap">
							<img class="lazyload d-block d-md-none cover-full h-above-fold" src="/img/1px.png" data-src="/images/portfolio/slider/image-mobile.jpg" alt="Girl with horse mobile" />
							<img class="lazyload d-none d-md-block d-lg-none cover-full h-above-fold" src="/img/1px.png" data-src="/images/portfolio/slider/image-tablet.jpg" alt="Girl with horse tablet" />
							<img class="lazyload d-none d-lg-block d-xl-none cover-full h-above-fold" src="/img/1px.png" data-src="/images/portfolio/slider/image-laptop.jpg" alt="Girl with horse laptop" />
							<img class="lazyload d-none d-xl-block cover-full h-above-fold" src="/img/1px.png" data-src="/images/portfolio/slider/image-desktop.jpg" alt="Girl with horse desktop" />
						</div><!-- /.hero-img-wrap -->
						<div class="section-overlay bg-gradient-top-33-100"></div>
						<div class="container position-absolute absolute-center top-0">
							<div class="row h-above-fold">
								<!-- hero text -->
								<div class="hero-text-wrap col-12 align-self-end mb-80 text-center text-white">
									<h1 class="h5 font-heading-sm--6 font-heading-xl--2">Here at Red Frog, we love horses</h1>
									<p class="mb-0 font-body-4 font-body-xl-8">
										Don't ask why.. We should love frogs, but they're gross. <br class="d-none d-lg-block" />
										Horses are cool because they don't cause warts.
									</p>
								</div><!-- /.hero-text -->
							</div><!-- /.row -->
						</div><!-- /.container -->
						<!-- scroll arrow -->
						<a class="d-none d-lg-block arrow text-center text-white text-white-hover" href="#service_boxes" title="scroll button">
							<i class="far fa-long-arrow-down"></i>
						</a>
					</section><!-- /#top-hero-wrap -->
				-------------------------------------------------------------------------------------------------------------------------------------------------------------------------------!*}

				</div><!-- /.carousel-item -->

			</div><!-- /.carousel-inner -->
		</div><!-- /.carousel -->

		{*!-- # This banner can be included in the "hero-wrap" above, as an alternative feature (otherwise, remove during development).
			<!-- Bottom banner -->
			<div class="col-12 align-self-end animated slideInUp delay-2s">
				<div class="banner bg-light py-10 px-20">
					<div class="container text-center">
						<h2 class="font-heading--8 font-heading-md--6 font-heading-lg--4 mt-0 mb-3">Get Red Frog's Canopy today!</h2>
						<p class="font-body italic font-body-2 font-body-md-3 font-body-lg-4 font-600 mb-0">
						Helping businesses across America <br class="d-xs-block-only" />for over 8 years!
						</p>
					</div><!-- /.container -->
				</div><!-- /.banner -->
			</div><!-- /.col -->
		---------------------------------------------------------------------------------------------------------------------*}

		<!--== Service Boxes Tabs ==-->
		<section id="service_boxes" class="container-fluid section px-0">
			<div class="container">

				<div class="row">
					<div class="col-12 mb-20">
						<h3 class="title-center">Service Box Feature Widgets</h3>
					</div><!-- /.col -->
				</div><!-- /.row -->

				<div class="row">
					<div class="col-12">

						{*!-- * REMOVE nav-pills (and all tab-content) once service box style is chosen during development * --!*}
						<!-- nav tabs -->
						<ul class="nav nav-pills style-1" title="for choices of service box feature widgets" role="tablist">
							<li class="nav-item flex-md-fill">
								<a class="nav-link active rounded-6 rounded-bottom-0 rounded-md-bottom" href="#service_box_tab_1" id="service-box-tab-1" data-toggle="pill" aria-controls="service-box-tab-1" aria-selected="true" role="tab">Style-1</a>
							</li>
							<li class="nav-item flex-md-fill">
								<a class="nav-link rounded-6 rounded-bottom-0 rounded-md-bottom" href="#service_box_tab_2" id="service-box-tab-2" data-toggle="pill" aria-controls="service-box-tab-2" aria-selected="false" role="tab">Style-2</a>
							</li>
							<li class="nav-item flex-md-fill">
								<a class="nav-link rounded-6 rounded-bottom-0 rounded-md-bottom" href="#service_box_tab_3" id="service-box-tab-3" data-toggle="pill" aria-controls="service-box-tab-3" aria-selected="false" role="tab">Style-3</a>
							</li>
							<li class="nav-item flex-md-fill">
								<a class="nav-link rounded-6 rounded-bottom-0 rounded-md-bottom" href="#service_box_tab_4" id="service-box-tab-4" data-toggle="pill" aria-controls="service-box-tab-4" aria-selected="false" role="tab">Style-4</a>
							</li>
						</ul><!-- /.nav-pills.style-1 -->

						<!-- Tab Content -->
						<div class="tab-content rounded-bottom rounded-md-top shadow-sm mt-md-8">

							<!-- Tab Pane - service-box style-1 -->
							<div class="tab-pane fade show active" id="service_box_tab_1" aria-labelledby="service-box-tab-1" role="tabpanel">

								{*!-- * BEGIN HERE if moving "service box" container/content to permanent location during development * --!*}
								<!--== Begin Service Box Style-1 ==-->
								<div class="row justify-content-around gutters-md-half">

									<!-- service box #1 -->
									<div class="col-12 col-md-4">
										<div class="service-box style-1">
											<i class="text-primary far fa-tachometer-alt-fast"></i>
											<div class="service-box-content">
												<h6 class="service-title transition-after">
													<a class="d-block tap-target-12" href="#" title="service link">Mobile Responsive</a>
												</h6>
												<p>Lorem ipsum dolor sit amet, consectetur adipiscing elit, sed do eiusmod tempor incididunt ut labore et dolore.</p>
											</div><!-- /.service-box-content -->
										</div><!-- /.service-box -->
									</div><!-- /.col -->

									<!-- service box #2 -->
									<div class="col-12 col-md-4">
										<div class="service-box style-1">
											<i class="text-primary far fa-tools"></i>
											<div class="service-box-content">
												<h6 class="service-title transition-after">
													<a class="d-block tap-target-12" href="#" title="service link">Admin Dashboard</a>
												</h6>
												<p>Nec dui nunc mattis enim ut tellus elementum sagittis. Purus gravida quis blandit turpis fermentum iaculis.</p>
											</div><!-- /.service-box-content -->
										</div><!-- /.service-box -->
									</div><!-- /.col -->

									<!-- service box #3 -->
									<div class="col-12 col-md-4">
										<div class="service-box style-1">
											<i class="text-primary far fa-search-dollar"></i>
											<div class="service-box-content">
												<h6 class="service-title transition-after">
													<a class="d-block tap-target-12" href="#" title="service link">Search Results</a>
												</h6>
												<p>Libero id faucibus nisl tincidunt eget nullam non nisi. Sed faucibus turpis in eu mi bibendum tortor neque.</p>
											</div><!-- /.service-box-content -->
										</div><!-- /.service-box -->
									</div><!-- /.col -->

								</div><!-- /.row -->

							</div><!-- /.tab-pane -->

							<!-- Tab Pane - service-box style-2 -->
							<div class="tab-pane fade" id="service_box_tab_2" aria-labelledby="service-box-tab-2" role="tabpanel">

								{*!-- * BEGIN HERE if moving "service box" container/content to permanent location during development * --!*}
								<!--== Begin Service Box Style-2 ==-->
								<div class="row justify-content-around gutters-md-half gutters-lg-10">

									<!-- service box #1 -->
									<div class="col-12 col-md-4 d-flex mb-20 mb-md-0">
										<div class="service-box style-2 border bg-gray-t9">
											<i class="text-secondary far fa-tachometer-alt-fast"></i>
											<div class="service-box-content">
												<h6 class="service-title transition-after">
													<a class="d-block tap-target-12" href="#" title="service link">Mobile Responsive</a>
												</h6>
												<p>Lorem ipsum dolor sit amet, consectetur adipiscing elit, sed do eiusmod tempor incididunt ut labore et dolore.</p>
											</div><!-- /.service-box-content -->
										</div><!-- /.service-box -->
									</div><!-- /.col -->

									<!-- service box #2 -->
									<div class="col-12 col-md-4 d-flex mb-20 mb-md-0">
										<div class="service-box style-2 border bg-gray-t9">
											<i class="text-secondary far fa-tools"></i>
											<div class="service-box-content">
												<h6 class="service-title transition-after">
													<a class="d-block tap-target-12" href="#" title="service link">Admin Dashboard</a>
												</h6>
												<p>Nec dui nunc mattis enim ut tellus elementum sagittis. Purus gravida quis blandit turpis fermentum iaculis.</p>
											</div><!-- /.service-box-content -->
										</div><!-- /.service-box -->
									</div><!-- /.col -->

									<!-- service box #3 -->
									<div class="col-12 col-md-4 d-flex mb-20 mb-md-0">
										<div class="service-box style-2 border bg-gray-t9">
											<i class="text-secondary far fa-search-dollar"></i>
											<div class="service-box-content">
												<h6 class="service-title transition-after">
													<a class="d-block tap-target-12" href="#" title="service link">Search Results</a>
												</h6>
												<p>Libero id faucibus nisl tincidunt eget nullam non nisi. Sed faucibus turpis in eu mi bibendum tortor neque.</p>
											</div><!-- /.service-box-content -->
										</div><!-- /.service-box -->
									</div><!-- /.col -->

								</div><!-- /.row -->

							</div><!-- /.tab-pane -->

							<!-- Tab Pane - service-box style-3 -->
							<div class="tab-pane fade" id="service_box_tab_3" aria-labelledby="service-box-tab-3" role="tabpanel">

								{*!-- * BEGIN HERE if moving "service box" container/content to permanent location during development * --!*}
								<!--== Begin Service Box Style-3 ==-->
								<div class="row style-3 justify-content-around py-lg-20">

									<!-- service box #1 -->
									<div class="col-12 col-md-4 d-md-flex">
										<div class="service-box style-3 d-md-flex flex-md-column align-self-md-stretch px-md-15">
											<div class="d-flex align-items-center mb-20">
												<i class="far fa-tachometer-alt-fast text-primary"></i>
												<h6 class="service-title ml-0 mb-0"><a class="d-block tap-target-12" href="#">Mobile Responsive</a></h6>
											</div>
											<div class="service-box-content">
												<p class="mb-5">Lorem ipsum dolor sit amet, consectetur adipiscing elit, sed do eiusmod tempor incididunt ut labore et dolore.</p>
											</div><!-- /.service-box-content -->
											<a class="hover-arrow text-primary mt-md-auto" href="#" title="service link">Read More</a>
										</div><!-- /.service-box -->
									</div><!-- /.col -->

									<!-- service box #2 -->
									<div class="col-12 col-md-4 d-md-flex">
										<div class="service-box style-3 d-md-flex flex-md-column align-self-md-stretch px-md-15">
											<div class="d-flex align-items-center mb-20">
												<i class="far fa-tools text-primary"></i>
												<h6 class="service-title ml-0 mb-0"><a class="d-block tap-target-12" href="#">Admin Dashboard</a></h6>
											</div>
											<div class="service-box-content">
												<p class="mb-5">Nec dui nunc mattis enim ut tellus elementum sagittis. Purus gravida quis blandit turpis fermentum iaculis.</p>
											</div><!-- /.service-box-content -->
											<a class="hover-arrow text-primary mt-md-auto" href="#" title="service link">Read More</a>
										</div><!-- /.service-box -->
									</div><!-- /.col -->

									<!-- service box #3 -->
									<div class="col-12 col-md-4 d-md-flex">
										<div class="service-box style-3 d-md-flex flex-md-column align-self-md-stretch px-md-15">
											<div class="d-flex align-items-center mb-20">
												<i class="far fa-search-dollar text-primary"></i>
												<h6 class="service-title ml-0 mb-0"><a class="d-block tap-target-12" href="#">Search Results</a></h6>
											</div>
											<div class="service-box-content">
												<p class="mb-5">Libero id faucibus nisl tincidunt eget nullam non nisi. Sed faucibus turpis in eu mi bibendum tortor neque.</p>
											</div><!-- /.service-box-content -->
											<a class="hover-arrow text-primary mt-md-auto" href="#" title="service link">Read More</a>
										</div><!-- /.service-box -->
									</div><!-- /.col -->

								</div><!-- /.row -->

							</div><!-- /.tab-pane -->

							<!-- Tab Pane - service-box style-4 -->
							<div class="tab-pane fade px-md-30" id="service_box_tab_4" aria-labelledby="service-box-tab-4" role="tabpanel">

								{*!-- * BEGIN HERE if moving "service box" container/content to permanent location during development * --!*}
								<!--== Begin Service Box Style-4 ==-->
								<div class="row py-20 py-md-0 gutters-md-half gutters-lg-15">

									<!-- Service boxes left -->
									<div class="col-12 col-md-5 col-xl-4 align-self-md-center">

										<!-- service box #1 -->
										<div class="service-box style-4 mb-40 text-md-right">
											<div class="d-flex flex-row-reverse align-items-center mb-15">
												<i class="fal fa-tachometer-alt-fast mr-auto mr-md-0"></i>
												<h6 class="service-title m-0 mr-20">
													<a class="d-block tap-target-12" href="#" title="service link">Mobile Responsive</a>
												</h6>
											</div>
											<div class="service-box-content">
												<p>Lorem ipsum dolor sit amet, consectetur adipiscing elit, sed do eiusmod tempor incididunt ut labore et dolore.</p>
											</div><!-- /.service-box-content -->
										</div><!-- /.service-box -->

										<!-- service box #2 -->
										<div class="service-box style-4 mb-40 mb-md-0 text-md-right">
											<div class="d-flex flex-row-reverse align-items-center mb-15">
												<i class="fal fa-tools mr-auto mr-md-0"></i>
												<h6 class="service-title m-0 mr-20">
													<a class="d-block tap-target-12" href="#" title="service link">Admin Dashboard</a>
												</h6>
											</div>
											<div class="service-box-content">
												<p>Nec dui nunc mattis enim ut tellus elementum sagittis. Purus gravida quis blandit turpis fermentum iaculis.</p>
											</div><!-- /.service-box-content -->
										</div><!-- /.service-box -->

									</div><!-- /.col -->

									<!-- Service box middle (image) -->
									<div class="col-12 col-md-2 col-xl-4 align-self-center mb-20 mb-md-0">
										<img class="lazyload cover-full style-4" src="/img/1px.png" data-src="/images/portfolio/image-style-4.jpg" alt="image" />
									</div><!-- /.col -->

									<!-- Service boxes right -->
									<div class="col-12 col-md-5 col-xl-4 align-self-md-center ">

										<!-- service box #3 -->
										<div class="service-box style-4 text-right text-md-left mb-40">
											<div class="d-flex flex-row align-items-center mb-15">
												<i class="fal fa-search-dollar ml-auto ml-md-0"></i>
												<h6 class="service-title m-0 ml-20">
													<a class="d-block tap-target-12" href="#" title="service link">Search Results</a>
												</h6>
											</div>
											<div class="service-box-content">
												<p>Libero id faucibus nisl tincidunt eget nullam non nisi. Sed faucibus turpis in eu mi bibendum tortor neque.</p>
											</div><!-- /.service-box-content -->
										</div><!-- /.service-box -->

										<!-- service box #4 -->
										<div class="service-box style-4 text-right text-md-left">
											<div class="d-flex flex-row align-items-center mb-15">
												<i class="fal fa-megaphone ml-auto ml-md-0"></i>
												<h6 class="service-title m-0 ml-20">
													<a class="d-block tap-target-12" href="#" title="service link">Marketing Experts</a>
												</h6>
											</div>
											<div class="service-box-content">
												<p>Vel pharetra vel turpis nunc eget lorem. Euismod lacinia at quis risus sed vulputate. Auctor elit vul putate.</p>
											</div><!-- /.service-box-content -->
										</div><!-- /.service-box -->

									</div><!-- /.col -->
								</div><!-- /.row -->

							</div><!-- /.tab-pane -->

						</div><!-- /.tab-content -->

					</div><!-- /.col -->
				</div><!-- /.row -->
			</div><!-- /.container -->
		</section><!-- /.container-fluid -->


		<!--== Testimonial Widget Tabs ==-->
		<section class="container-fluid pt-40 px-0">

			<div class="container">
				<div class="row">
					<div class="col-12 mb-20">
						<h3 class="title-center">Testimonial Feature Widgets</h3>
					</div><!-- /.col -->
				</div><!-- /.row -->

				<div class="row">
					<div class="col-12">

						{*!-- * REMOVE nav-pills (and all tab-content) once testimonial widget style is chosen during development * --!*}
						<!-- nav tabs -->
						<ul class="nav nav-pills style-1" title="for choices of testimonial feature widgets" role="tablist">
							<li class="nav-item flex-md-fill">
								<a class="nav-link active rounded-6 rounded-bottom-0 rounded-md-bottom" href="#testimonial_tab_1" id="testimonial-tab-1" data-toggle="pill" aria-controls="testimonial-tab-1" aria-selected="true" role="tab">Style-1</a>
							</li>
							<li class="nav-item flex-md-fill">
								<a class="nav-link rounded-6 rounded-bottom-0 rounded-md-bottom" href="#testimonial_tab_2" id="testimonial-tab-2" data-toggle="pill" aria-controls="testimonial-tab-2" aria-selected="false" role="tab">Style-2</a>
							</li>
							<li class="nav-item flex-md-fill">
								<a class="nav-link rounded-6 rounded-bottom-0 rounded-md-bottom" href="#testimonial_tab_3" id="testimonial-tab-3" data-toggle="pill" aria-controls="testimonial-tab-3" aria-selected="false" role="tab">Style-3</a>
							</li>
							<li class="nav-item flex-md-fill">
								<a class="nav-link rounded-6 rounded-bottom-0 rounded-md-bottom" href="#testimonial_tab_4" id="testimonial-tab-4" data-toggle="pill" aria-controls="testimonial-tab-4" aria-selected="false" role="tab">Style-4</a>
							</li>
						</ul><!-- /.nav-pills.style-1 -->

					</div><!-- /.col -->
				</div><!-- /.row -->
			</div><!-- /.container -->

			<!-- Tab Content -->
			<div class="tab-content">

				<!-- Tab Pane - testimonial widget style-1 -->
				<div class="tab-pane fade show active pt-10" id="testimonial_tab_1" aria-labelledby="testimonial-tab-1" role="tabpanel">

					{*!-- * BEGIN HERE if moving "testimonial" container/content to permanent location during development * --!*}
					<!--== Testimonials Section ==-->
					<section id="testimonial-1" class="container-fluid section-tall flush section-dark lazyback bg-attachment-md-fixed shadow-sm px-0">
						<div class="section-overlay-2"></div>
						<div class="container">
							<div class="row align-items-center py-40">
								<div class="col-12 offset-lg-1 col-lg-10 offset-xl-1-half col-xl-9">

									{*!-- * when ready to go live, be sure to change data-interval="false" to integer for slide interval - or remove for default (5000). * --!*}
									<!-- Testimonial carousel -->
									<div id="testimonialCarousel-1" class="carousel slide" data-ride="carousel" data-interval="false">
										<div class="carousel-inner">

											<!-- carousel item -->
											<div class="carousel-item active">
												<!-- carousel caption -->
												<div class="carousel-caption">
													<p class="caption-text testimonial text-shadow-dark-md">
														Lorem ipsum dolor sit amet, consectetur adipiscing elit. Nunc ut imperdiet purus. Donec ac pretium nunc. Vestibulum id aliquam urna. Proin sed convallis dui. Maecenas eget massa quis mi fringilla porta. Sed ut augue at orci posuere tempor. Aenean feugiat odio est, eget tristique lectus ullamcorper sit amet.
													</p>
													<h5 class="caption-title text-shadow-dark-md">Craig Rogers</h5>
													<p class="caption-text role text-shadow-dark-md">Project Manager, Red Frog</p>
												</div>
											</div><!-- /.carousel-item -->

											<!-- carousel item -->
											<div class="carousel-item">
												<!-- carousel caption -->
												<div class="carousel-caption">
													<p class="caption-text testimonial text-shadow-dark-md">
														Lorem ipsum dolor sit amet, consectetur adipiscing elit. Nunc ut imperdiet purus. Donec ac pretium nunc. Vestibulum id aliquam urna. Proin sed convallis dui. Maecenas eget massa quis mi fringilla porta. Sed ut augue at orci posuere tempor. Aenean feugiat odio est, eget tristique lectus ullamcorper sit amet.
													</p>
													<h5 class="caption-title text-shadow-dark-md">Eric Yunker</h5>
													<p class="caption-text role text-shadow-dark-md">Lead Programmer, Red Frog</p>
												</div>
											</div><!-- /.carousel-item -->

											<!-- carousel item -->
											<div class="carousel-item">
												<!-- carousel caption -->
												<div class="carousel-caption">
													<p class="caption-text testimonial text-shadow-dark-md">
														Lorem ipsum dolor sit amet, consectetur adipiscing elit. Nunc ut imperdiet purus. Donec ac pretium nunc. Vestibulum id aliquam urna. Proin sed convallis dui. Maecenas eget massa quis mi fringilla porta. Sed ut augue at orci posuere tempor. Aenean feugiat odio est, eget tristique lectus ullamcorper sit amet.
													</p>
													<h5 class="caption-title text-shadow-dark-md">Mark Sampson</h5>
													<p class="caption-text role text-shadow-dark-md">Sr. Web Developer, Red Frog</p>
												</div>
											</div><!-- /.carousel-item -->

											<!-- carousel item -->
											<div class="carousel-item">
												<!-- carousel caption -->
												<div class="carousel-caption">
													<p class="caption-text testimonial text-shadow-dark-md">
														Lorem ipsum dolor sit amet, consectetur adipiscing elit. Nunc ut imperdiet purus. Donec ac pretium nunc. Vestibulum id aliquam urna. Proin sed convallis dui. Maecenas eget massa quis mi fringilla porta. Sed ut augue at orci posuere tempor. Aenean feugiat odio est, eget tristique lectus ullamcorper sit amet.
													</p>
													<h5 class="caption-title text-shadow-dark-md">Logan Mazzettia</h5>
													<p class="caption-text role text-shadow-dark-md">Developer/SEO Tech, Red Frog</p>
												</div>
											</div><!-- /.carousel-item -->

										</div><!-- /.carousel-inner -->

										<!-- carousel navigation -->
										<a class="carousel-control-prev d-none d-sm-flex" href="#testimonialCarousel-1" title="carousel navigation link" data-slide="prev" role="button">
											<span class="carousel-control-prev-icon" aria-hidden="true"></span>
											<span class="sr-only">Previous</span>
										</a>
										<a class="carousel-control-next d-none d-sm-flex" href="#testimonialCarousel-1" title="carousel navigation link" data-slide="next" role="button">
											<span class="carousel-control-next-icon" aria-hidden="true"></span>
											<span class="sr-only">Next</span>
										</a>

									</div><!-- /.carousel -->

								</div><!-- /.col -->
							</div><!-- /.row -->
						</div><!-- /.container -->
					</section><!-- /#testimonial-1 -->

				</div><!-- /.tab-pane -->


				<!-- Tab Pane - testimonial widget style-2 -->
				<div class="tab-pane fade pt-10" id="testimonial_tab_2" aria-labelledby="testimonial-tab-2" role="tabpanel">

					{*!-- * BEGIN HERE if moving "testimonial" container/content to permanent location during development * --!*}
					<!--== Testimonials Section ==-->
					<section id="testimonial-2" class="container-fluid section-tall flush section-dark lazyback bg-attachment-md-fixed shadow-sm px-0">
						<div class="section-overlay-2"></div>
						<div class="container">
							<div class="row align-items-center py-40">
								<div class="col-12 offset-lg-1 col-lg-10 offset-xl-1-half col-xl-9">

									{*!-- * when ready to go live, be sure to change data-interval="false" to integer for slide interval - or remove for default (5000). * --!*}
									<!-- Testimonial carousel -->
									<div id="testimonialCarousel-2" class="carousel slide" data-ride="carousel" data-interval="false">
										<div class="carousel-inner">

											<!-- carousel item -->
											<div class="carousel-item active">
												<!-- carousel caption -->
												<div class="carousel-caption">
													<p class="mb-n10 font-awesome font-60 font-600 line-height-1 text-shadow-md text-info">&ldquo;</p>
													<p class="caption-text testimonial text-shadow-dark-md">
														Lorem ipsum dolor sit amet, consectetur adipiscing elit. Nunc ut imperdiet purus. Donec ac pretium nunc. Vestibulum id aliquam urna. Proin sed convallis dui. Maecenas eget massa quis mi fringilla porta. Sed ut augue at orci posuere tempor. Aenean feugiat odio est, eget tristique lectus ullamcorper sit amet.
													</p>
													<h6 class="caption-title text-shadow-md">
														Craig Rogers, <span class="text-info">Project Manager</span>
													</h6>
													<p class="caption-text company text-shadow-dark-md">Red Frog SEO</p>
												</div>
											</div><!-- /.carousel-item -->

											<!-- carousel item -->
											<div class="carousel-item">
												<!-- carousel caption -->
												<div class="carousel-caption">
													<p class="mb-n10 font-awesome font-60 font-600 line-height-1 text-shadow-md text-info">&ldquo;</p>
													<p class="caption-text testimonial text-shadow-dark-md">
														Lorem ipsum dolor sit amet, consectetur adipiscing elit. Nunc ut imperdiet purus. Donec ac pretium nunc. Vestibulum id aliquam urna. Proin sed convallis dui. Maecenas eget massa quis mi fringilla porta. Sed ut augue at orci posuere tempor. Aenean feugiat odio est, eget tristique lectus ullamcorper sit amet.
													</p>
													<h6 class="caption-title text-shadow-md">
														Eric Yunker, <span class="text-info">Lead Programmer</span>
													</h6>
													<p class="caption-text company text-shadow-dark-md">Red Frog SEO</p>
												</div>
											</div><!-- /.carousel-item -->

											<!-- carousel item -->
											<div class="carousel-item">
												<!-- carousel caption -->
												<div class="carousel-caption">
													<p class="mb-n10 font-awesome font-60 font-600 line-height-1 text-shadow-md text-info">&ldquo;</p>
													<p class="caption-text testimonial text-shadow-dark-md">
														Lorem ipsum dolor sit amet, consectetur adipiscing elit. Nunc ut imperdiet purus. Donec ac pretium nunc. Vestibulum id aliquam urna. Proin sed convallis dui. Maecenas eget massa quis mi fringilla porta. Sed ut augue at orci posuere tempor. Aenean feugiat odio est, eget tristique lectus ullamcorper sit amet.
													</p>
													<h6 class="caption-title text-shadow-md">
														Mark Sampson, <span class="text-info">Sr. Web Developer</span>
													</h6>
													<p class="caption-text company text-shadow-dark-md">Red Frog SEO</p>
												</div>
											</div><!-- /.carousel-item -->

											<!-- carousel item -->
											<div class="carousel-item">
												<!-- carousel caption -->
												<div class="carousel-caption">
													<p class="mb-n10 font-awesome font-60 font-600 line-height-1 text-shadow-md text-info">&ldquo;</p>
													<p class="caption-text testimonial text-shadow-dark-md">
														Lorem ipsum dolor sit amet, consectetur adipiscing elit. Nunc ut imperdiet purus. Donec ac pretium nunc. Vestibulum id aliquam urna. Proin sed convallis dui. Maecenas eget massa quis mi fringilla porta. Sed ut augue at orci posuere tempor. Aenean feugiat odio est, eget tristique lectus ullamcorper sit amet.
													</p>
													<h6 class="caption-title text-shadow-md">
														Logan Mazzettia, <span class="text-info">Developer/SEO Tech</span>
													</h6>
													<p class="caption-text company text-shadow-dark-md">Red Frog SEO</p>
												</div>
											</div><!-- /.carousel-item -->

										</div><!-- /.carousel-inner -->

										<!-- carousel navigation -->
										<a class="carousel-control-prev d-none d-sm-flex" href="#testimonialCarousel-2" title="carousel navigation link" data-slide="prev" role="button">
											<span class="carousel-control-prev-icon" aria-hidden="true"></span>
											<span class="sr-only">Previous</span>
										</a>
										<a class="carousel-control-next d-none d-sm-flex" href="#testimonialCarousel-2" title="carousel navigation link" data-slide="next" role="button">
											<span class="carousel-control-next-icon" aria-hidden="true"></span>
											<span class="sr-only">Next</span>
										</a>

									</div><!-- /.carousel -->

								</div><!-- /.col -->
							</div><!-- /.row -->
						</div><!-- /.container -->
					</section><!-- /#testimonial-2 -->

				</div><!-- /.tab-pane -->


				<!-- Tab Pane - testimonial widget style-3 -->
				<div class="tab-pane fade" id="testimonial_tab_3" aria-labelledby="testimonial-tab-3" role="tabpanel">

					{*!-- * BEGIN HERE if moving "testimonial" container/content to permanent location during development * --!*}
					<!--== Testimonials Section ==-->
					<section id="testimonial-3" class="container-fluid section flush px-0">
						<div class="container">
							<div class="row align-items-center">
								<div class="col-12 offset-lg-1 col-lg-10 offset-xl-1-half col-xl-9">

									{*!-- * when ready to go live, be sure to change data-interval="false" to integer for slide interval - or remove for default (5000). * --!*}
									<!-- Testimonial carousel -->
									<div id="testimonialCarousel-3" class="carousel slide" data-ride="carousel" data-interval="false">
										<div class="carousel-inner">

											<!-- carousel item -->
											<div class="carousel-item active">
												<!-- carousel caption -->
												<div class="carousel-caption border rounded text-dark">
													<img class="lazyload d-block w-125px h-125px mx-auto mb-25 rounded-circle shadow-sm" src="/img/1px.png" data-src="/img/search/authors/craig-rogers-profile.jpg" alt="craig rogers profile" />
													<p class="caption-text testimonial">
														<i class="font-awesome font-25 font-600 line-height-1 text-muted">&ldquo; </i>
														Lorem ipsum dolor sit amet, consectetur adipiscing elit. Nunc ut imperdiet purus. Donec ac pretium nunc. Vestibulum id aliquam urna. Proin sed convallis dui. Maecenas eget massa quis mi fringilla porta. Sed ut augue at orci posuere tempor. Aenean feugiat odio est, eget tristique lectus ullamcorper sit amet.
														<i class="font-awesome font-25 font-600 line-height-1 text-muted"> &rdquo;</i>
													</p>
													<h6 class="caption-title">Craig Rogers, <span class="text-muted">Project Manager</span></h6>
													<p class="caption-text company text-info">Red Frog SEO</p>
												</div>
											</div><!-- /.carousel-item -->

											<!-- carousel item -->
											<div class="carousel-item">
												<!-- carousel caption -->
												<div class="carousel-caption border rounded text-dark">
													<img class="lazyload d-block w-125px h-125px mx-auto mb-25 rounded-circle shadow-sm" src="/img/1px.png" data-src="/img/search/authors/eric-yunker-profile.jpg" alt="eric yunker profile" />
													<p class="caption-text testimonial">
														<i class="font-awesome font-25 font-600 line-height-1 text-muted">&ldquo; </i>
														Lorem ipsum dolor sit amet, consectetur adipiscing elit. Nunc ut imperdiet purus. Donec ac pretium nunc. Vestibulum id aliquam urna. Proin sed convallis dui. Maecenas eget massa quis mi fringilla porta. Sed ut augue at orci posuere tempor. Aenean feugiat odio est, eget tristique lectus ullamcorper sit amet.
														<i class="font-awesome font-25 font-600 line-height-1 text-muted"> &rdquo;</i>
													</p>
													<h6 class="caption-title">Eric Yunker, <span class="text-muted">Lead Programmer</span></h6>
													<p class="caption-text company text-info">Red Frog SEO</p>
												</div>
											</div><!-- /.carousel-item -->

											<!-- carousel item -->
											<div class="carousel-item">
												<!-- carousel caption -->
												<div class="carousel-caption border rounded text-dark">
													<img class="lazyload d-block w-125px h-125px mx-auto mb-25 rounded-circle shadow-sm" src="/img/1px.png" data-src="/img/search/authors/mark-sampson-profile.jpg" alt="mark sampson profile" />
													<p class="caption-text testimonial">
														<i class="font-awesome font-25 font-600 line-height-1 text-muted">&ldquo; </i>
														Lorem ipsum dolor sit amet, consectetur adipiscing elit. Nunc ut imperdiet purus. Donec ac pretium nunc. Vestibulum id aliquam urna. Proin sed convallis dui. Maecenas eget massa quis mi fringilla porta. Sed ut augue at orci posuere tempor. Aenean feugiat odio est, eget tristique lectus ullamcorper sit amet.
														<i class="font-awesome font-25 font-600 line-height-1 text-muted"> &rdquo;</i>
													</p>
													<h6 class="caption-title">Mark Sampson, <span class="text-muted">Sr. Web Developer</span></h6>
													<p class="caption-text company text-info">Red Frog SEO</p>
												</div>
											</div><!-- /.carousel-item -->

											<!-- carousel item -->
											<div class="carousel-item">
												<!-- carousel caption -->
												<div class="carousel-caption border rounded text-dark">
													<img class="lazyload d-block w-125px h-125px mx-auto mb-25 rounded-circle shadow-sm" src="/img/1px.png" data-src="/img/search/authors/logan-mazzettia-profile.jpg" alt="logan mazzettia profile" />
													<p class="caption-text testimonial">
														<i class="font-awesome font-25 font-600 line-height-1 text-muted">&ldquo; </i>
														Lorem ipsum dolor sit amet, consectetur adipiscing elit. Nunc ut imperdiet purus. Donec ac pretium nunc. Vestibulum id aliquam urna. Proin sed convallis dui. Maecenas eget massa quis mi fringilla porta. Sed ut augue at orci posuere tempor. Aenean feugiat odio est, eget tristique lectus ullamcorper sit amet.
														<i class="font-awesome font-25 font-600 line-height-1 text-muted"> &rdquo;</i>
													</p>
													<h6 class="caption-title">Logan Mazzettia, <span class="text-muted">Developer/SEO Tech</span></h6>
													<p class="caption-text company text-info">Red Frog SEO</p>
												</div>
											</div><!-- /.carousel-item -->

										</div><!-- /.carousel-inner -->

										<!-- carousel navigation -->
										<a class="carousel-control-prev d-none d-sm-flex text-dark" href="#testimonialCarousel-3" title="carousel navigation link" data-slide="prev" role="button">
											<span class="fas fa-chevron-left font-25" aria-hidden="true"></span>
											<span class="sr-only">Previous</span>
										</a>
										<a class="carousel-control-next d-none d-sm-flex text-dark" href="#testimonialCarousel-3" title="carousel navigation link" data-slide="next" role="button">
											<span class="fas fa-chevron-right font-25" aria-hidden="true"></span>
											<span class="sr-only">Next</span>
										</a>

									</div><!-- /.carousel -->

								</div><!-- /.col -->
							</div><!-- /.row -->
						</div><!-- /.container -->
					</section><!-- /#testimonial-3 -->

				</div><!-- /.tab-pane -->


				<!-- Tab Pane - testimonial widget style-4 -->
				<div class="tab-pane fade pt-10" id="testimonial_tab_4" aria-labelledby="testimonial-tab-4" role="tabpanel">

					{*!-- * BEGIN HERE if moving "testimonial" container/content to permanent location during development * --!*}
					<!--== Testimonials Section ==-->
					<section id="testimonial-4" class="container-fluid section-tall flush border-top border-bottom px-0">
						<div class="container">
							<div class="row align-items-center">
								<div class="col-12 offset-lg-1 col-lg-10 offset-xl-1-half col-xl-9">

									{*!-- * when ready to go live, be sure to change data-interval="false" to integer for slide interval - or remove for default (5000). * --!*}
									<!-- Testimonial carousel -->
									<div id="testimonialCarousel-4" class="carousel slide" data-ride="carousel" data-interval="false">
										<div class="carousel-inner">

											<!-- carousel item -->
											<div class="carousel-item active">
												<!-- carousel caption -->
												<div class="carousel-caption text-dark">
													<p class="caption-text testimonial">
														<i class="position-relative bottom-n3 font-awesome font-30 font-600 line-height-1 text-info" style="line-height:0.5">&ldquo; </i>
														Lorem ipsum dolor sit amet, consectetur adipiscing elit. Nunc ut imperdiet purus. Donec ac pretium nunc. Vestibulum id aliquam urna. Proin sed convallis dui. Maecenas eget massa quis mi fringilla porta. Sed ut augue at orci posuere tempor. Aenean feugiat odio est, eget tristique lectus ullamcorper sit amet.
														<i class="position-relative bottom-n3 font-awesome font-30 font-600 line-height-1 text-info" style="line-height:0.5"> &rdquo;</i>
													</p>
													<img class="lazyload d-block w-100px h-100px mx-auto mt-30 rounded-circle shadow-sm" src="/img/1px.png" data-src="/img/search/authors/craig-rogers-profile.jpg" alt="craig rogers profile" />
													<p class="caption-title font-800 text-uppercase">
														Craig Rogers, <span class="text-muted font-600">Project Manager</span>
													</p>
													<h5 class="caption-text company text-info">Red Frog SEO</h5>
												</div>
											</div><!-- /.carousel-item -->

											<!-- carousel item -->
											<div class="carousel-item">
												<!-- carousel caption -->
												<div class="carousel-caption text-dark">
													<p class="caption-text testimonial">
														<i class="position-relative bottom-n3 font-awesome font-30 font-600 line-height-1 text-info" style="line-height:0.5">&ldquo; </i>
														Lorem ipsum dolor sit amet, consectetur adipiscing elit. Nunc ut imperdiet purus. Donec ac pretium nunc. Vestibulum id aliquam urna. Proin sed convallis dui. Maecenas eget massa quis mi fringilla porta. Sed ut augue at orci posuere tempor. Aenean feugiat odio est, eget tristique lectus ullamcorper sit amet.
														<i class="position-relative bottom-n3 font-awesome font-30 font-600 line-height-1 text-info" style="line-height:0.5"> &rdquo;</i>
													</p>
													<img class="lazyload d-block w-100px h-100px mx-auto mt-30 rounded-circle shadow-sm" src="/img/1px.png" data-src="/img/search/authors/eric-yunker-profile.jpg" alt="eric yunker profile" />
													<p class="caption-title font-800 text-uppercase">
														Eric Yunker, <span class="text-muted font-600">Lead Programmer</span>
													</p>
													<h5 class="caption-text company text-info">Red Frog SEO</h5>
												</div>
											</div><!-- /.carousel-item -->

											<!-- carousel item -->
											<div class="carousel-item">
												<!-- carousel caption -->
												<div class="carousel-caption text-dark">
													<p class="caption-text testimonial">
														<i class="position-relative bottom-n3 font-awesome font-30 font-600 line-height-1 text-info" style="line-height:0.5">&ldquo; </i>
														Lorem ipsum dolor sit amet, consectetur adipiscing elit. Nunc ut imperdiet purus. Donec ac pretium nunc. Vestibulum id aliquam urna. Proin sed convallis dui. Maecenas eget massa quis mi fringilla porta. Sed ut augue at orci posuere tempor. Aenean feugiat odio est, eget tristique lectus ullamcorper sit amet.
														<i class="position-relative bottom-n3 font-awesome font-30 font-600 line-height-1 text-info" style="line-height:0.5"> &rdquo;</i>
													</p>
													<img class="lazyload d-block w-100px h-100px mx-auto mt-30 rounded-circle shadow-sm" src="/img/1px.png" data-src="/img/search/authors/mark-sampson-profile.jpg" alt="mark sampson profile" />
													<p class="caption-title font-800 text-uppercase">
														Mark Sampson, <span class="text-muted font-600">Sr. Web Developer</span>
													</p>
													<h5 class="caption-text company text-info">Red Frog SEO</h5>
												</div>
											</div><!-- /.carousel-item -->

											<!-- carousel item -->
											<div class="carousel-item">
												<!-- carousel caption -->
												<div class="carousel-caption text-dark">
													<p class="caption-text testimonial">
														<i class="position-relative bottom-n3 font-awesome font-30 font-600 line-height-1 text-info" style="line-height:0.5">&ldquo; </i>
														Lorem ipsum dolor sit amet, consectetur adipiscing elit. Nunc ut imperdiet purus. Donec ac pretium nunc. Vestibulum id aliquam urna. Proin sed convallis dui. Maecenas eget massa quis mi fringilla porta. Sed ut augue at orci posuere tempor. Aenean feugiat odio est, eget tristique lectus ullamcorper sit amet.
														<i class="position-relative bottom-n3 font-awesome font-30 font-600 line-height-1 text-info" style="line-height:0.5"> &rdquo;</i>
													</p>
													<img class="lazyload d-block w-100px h-100px mx-auto mt-30 rounded-circle shadow-sm" src="/img/1px.png" data-src="/img/search/authors/logan-mazzettia-profile.jpg" alt="logan mazzettia profile" />
													<p class="caption-title font-800 text-uppercase">
														Logan Mazzettia, <span class="text-muted font-600">Developer/SEO Tech</span>
													</p>
													<h5 class="caption-text company text-info">Red Frog SEO</h5>
												</div>
											</div><!-- /.carousel-item -->

										</div><!-- /.carousel-inner -->

										<!-- carousel navigation -->
										<a class="carousel-control-prev d-none d-sm-flex text-dark" href="#testimonialCarousel-4" title="carousel navigation link" data-slide="prev" role="button">
											<span class="fas fa-chevron-left font-25" aria-hidden="true"></span>
											<span class="sr-only">Previous</span>
										</a>
										<a class="carousel-control-next d-none d-sm-flex text-dark" href="#testimonialCarousel-4" title="carousel navigation link" data-slide="next" role="button">
											<span class="fas fa-chevron-right font-25" aria-hidden="true"></span>
											<span class="sr-only">Next</span>
										</a>

									</div><!-- /.carousel -->

								</div><!-- /.col -->
							</div><!-- /.row -->
						</div><!-- /.container -->
					</section><!-- /#testimonial-4 -->

				</div><!-- /.tab-pane -->

			</div><!-- /.tab-content -->

		</section><!-- /.container-fluid -->


		<!--== Call-to-Action Section Tabs ==-->
		<section class="container-fluid pt-100 px-0">

			<div class="container">
				<div class="row">
					<div class="col-12 mb-20">
						<h3 class="title-center">Call-to-Action Section</h3>
					</div><!-- /.col -->
				</div><!-- /.row -->

				<div class="row">
					<div class="col-12">

						{*!-- * REMOVE nav-pills (and all tab-content) once call-to-action style is chosen during development * --!*}
						<!-- nav tabs -->
						<ul class="nav nav-pills style-1" title="for choices of call-to-action widgets" role="tablist">
							<li class="nav-item flex-md-fill">
								<a class="nav-link active rounded-6 rounded-bottom-0 rounded-md-bottom" href="#cta_tab_1" id="cta-tab-1" data-toggle="pill" aria-controls="cta-tab-1" aria-selected="true" role="tab">Style-1</a>
							</li>
							<li class="nav-item flex-md-fill">
								<a class="nav-link rounded-6 rounded-bottom-0 rounded-md-bottom" href="#cta_tab_2" id="cta-tab-2" data-toggle="pill" aria-controls="cta-tab-2" aria-selected="false" role="tab">Style-2</a>
							</li>
							<li class="nav-item flex-md-fill">
								<a class="nav-link rounded-6 rounded-bottom-0 rounded-md-bottom" href="#cta_tab_3" id="cta-tab-3" data-toggle="pill" aria-controls="cta-tab-3" aria-selected="false" role="tab">Style-3</a>
							</li>
							<li class="nav-item flex-md-fill">
								<a class="nav-link rounded-6 rounded-bottom-0 rounded-md-bottom" href="#cta_tab_4" id="cta-tab-4" data-toggle="pill" aria-controls="cta-tab-4" aria-selected="false" role="tab">Style-4</a>
							</li>
						</ul><!-- /.nav-pills.style-1 -->

					</div><!-- /.col -->
				</div><!-- /.row -->
			</div><!-- /.container -->

			<!-- Tab Content -->
			<div class="tab-content">

				<!-- Tab Pane - call-to-action widget style-1 -->
				<div class="tab-pane fade show active pt-10" id="cta_tab_1" aria-labelledby="cta-tab-1" role="tabpanel">
				
					{*!-- * BEGIN HERE if moving "call-to-action" container/content to permanent location during development * --!*}
					<!--== Call To Action (Style-1) ==-->
					<section id="cta_1" class="container-fluid section section-dark mt-0 h-md-350px shadow-sm px-0">
						<div class="container h-100">
							<div class="row align-items-md-center h-100">
							
								<div class="col_left offset-3 col-7 offset-md-0 col-md-4">
									<ul class="arrow-list mb-30 mb-md-0">
										<li>Our specialty #1</li>
										<li>Our specialty #2</li>
										<li>Our specialty #3</li>
										<li>Our specialty #4</li>
										<li>Our specialty #5</li>
									</ul>
								</div><!-- /.col -->
								
								<div class="col_right zindex-1 col-12 col-md-8 text-center text-md-left pl-md-30">
									<h4 class="mb-30 font-600 font-heading-md--9 font-heading-lg--6 italic">
										We want to help <br class="d-md-none" />drive your business <br class="d-xl-none" />to the next level!
									</h4>
									<h2 class="mb-40 font-heading-md--6 font-heading-lg--2">
										Schedule a <br class="d-md-none" />Demo Today!
									</h2>
									{if $HasLMS}
									<a class="btn btn-md btn-outline-white border-w-2 text-white-hover" href="#contactModal" data-toggle="modal" title="Contact Us">Contact Us</a>
									{else}
									<a class="btn btn-md btn-outline-white border-w-2 text-white-hover" href="/contact/" title="Contact Us">Contact Us</a>
									{/if}
									<p class="mt-20 mb-0">
										Or Call <i class="fal fa-phone ml-5"></i> <a class="text-white-hover" href="tel:{$CompanyPhoneLink}">{$CompanyPhone}</a>
									</p>
								</div><!-- /.col -->
								
							</div><!-- /.row -->
						</div><!-- /.container -->
					</section><!-- /.container-fluid -->

				</div><!-- /.tab-pane -->

				<!-- Tab Pane - call-to-action widget style-2 -->
				<div class="tab-pane fade pt-10" id="cta_tab_2" aria-labelledby="cta-tab-2" role="tabpanel">

					{*!-- * BEGIN HERE if moving "call-to-action" container/content to permanent location during development * --!*}
					<!--== Call To Action (Style-2) ==-->
					<section id="cta_2" class="container-fluid section mt-0 lazyback h-450px h-md-475px bg-position-cc bg-position-xl-ct shadow-sm px-0">
						<div class="container h-100">
							<div class="row h-100">
							
								<div class="col-12 align-self-start text-center">
									<h4 class="font-600 font-heading-lg--6">
										We have a spot waiting <br class="d-lg-none" />for you too.
									</h4>
								</div><!-- /.col -->
								
								<div class="col-12 align-self-end text-center">
									<a class="btn btn-primary shadow-sm mr-40" href="#contactModal" data-toggle="modal" title="Contact Us">Appointment</a>
									<a class="btn btn-warning shadow-sm" href="/contact/" title="Contact Us">Contact Us</a>
								</div><!-- /.col -->
								
							</div><!-- /.row -->
						</div><!-- /.container -->
					</section><!-- /.container-fluid -->

				</div><!-- /.tab-pane -->

				<!-- Tab Pane - call-to-action widget style-3 -->
				<div class="tab-pane fade pt-10" id="cta_tab_3" aria-labelledby="cta-tab-3" role="tabpanel">

					{*!-- * BEGIN HERE if moving "call-to-action" container/content to permanent location during development * --!*}
					<!--== Call To Action (Style-3) ==-->
					<section id="cta_3" class="container-fluid section section-dark mt-0 lazyback h-550px h-md-450px h-lg-475px shadow-sm px-0">
						<div class="container h-100">
							<div class="row h-100">
							
								<div class="col-12 align-self-start text-center">
									<h2 class="mb-15 font-600 text-uppercase text-shadow-dark font-heading-md-6 font-heading-lg-8 font-heading-xl-10">
										Pick one of our <br class="d-md-none" />products <br class="d-none d-md-block" />that <br class="d-md-none" />best suits you
									</h2>
									<p class="font-body-md-2 font-body-xl-3 italic text-shadow-dark">
										But don't worry - <br class="d-md-none" />You can come back and try them all!
									</p>
								</div><!-- /.col -->
								
								<div class="col-12 offset-lg-1 col-lg-10 offset-xl-2 col-xl-8 align-self-end text-center">
									<div class="row">

										<div class="col-6 col-md-3 mb-20 mb-md-0 text-center">
											<i class="fal fa-beer mb-10"></i>
											<p class="mb-0 font-500 text-uppercase text-shadow-md">Product #1</p>
										</div><!-- /.col -->

										<div class="col-6 col-md-3 mb-20 mb-md-0 text-center">
											<i class="fal fa-cocktail mb-10"></i>
											<p class="mb-0 font-500 text-uppercase text-shadow-md">Product #2</p>
										</div><!-- /.col -->

										<div class="col-6 col-md-3 text-center">
											<i class="fal fa-wine-glass-alt mb-10"></i>
											<p class="mb-0 font-500 text-uppercase text-shadow-md">Product #3</p>
										</div><!-- /.col -->

										<div class="col-6 col-md-3 text-center">
											<i class="fal fa-glass-citrus mb-10"></i>
											<p class="mb-0 font-500 text-uppercase text-shadow-md">Product #4</p>
										</div><!-- /.col -->

									</div><!-- /.row -->
								</div><!-- /.col -->
								
							</div><!-- /.row -->
						</div><!-- /.container -->
					</section><!-- /.container-fluid -->

				</div><!-- /.tab-pane -->

				<!-- Tab Pane - call-to-action widget style-4 -->
				<div class="tab-pane fade pt-10" id="cta_tab_4" aria-labelledby="cta-tab-4" role="tabpanel">

					{*!-- * BEGIN HERE if moving "call-to-action" container/content to permanent location during development * --!*}
					<!--== Call To Action (Style-4) ==-->
					<section id="cta_4" class="container-fluid section section-dark mt-0 lazyback h-550px h-md-525px h-lg-475px bg-position-ct shadow-sm px-0">
						<div class="container h-100">
							<div class="row align-items-center h-100">
							
								<div class="col-12 top-60 top-lg-80 top-xl-100 text-center">
									<h2 class="font-600 text-uppercase text-shadow font-heading-md-6 font-heading-lg-8 font-heading-xl-10">
										<span class="d-block mb-10 mb-xl-0 font-heading--1 font-heading-lg-4">
											You Have a <span class="text-warning">Vision</span>
										</span>
										<span class="d-block font-heading--3 font-heading-lg-0">
											We Have a Way to <br class="d-lg-none" />Get You There.
										</span>
									</h2>
									<p class="mb-30 text-shadow font-body-lg-1">
										Our approach to widgets is unique. <br class="d-lg-none" />See how we help people just like you.
									</p>
									<a class="btn btn-md btn-outline-white font-400 text-white-hover" href="#" title="What We Do">What We Do</a>
								</div><!-- /.col -->
								
							</div><!-- /.row -->
						</div><!-- /.container -->
					</section><!-- /.container-fluid -->

				</div><!-- /.tab-pane -->

			</div><!-- /.tab-content -->

		</section><!-- /.container-fluid -->


		<!--== Blog Post Widget Tabs ==-->
		<section class="container-fluid section px-0">
			<div class="container">

				<div class="row">
					<div class="col-12 mb-20">
						<h3 class="title-center">Blog Post Feature Widgets</h3>
					</div><!-- /.col -->
				</div><!-- /.row -->

				<div class="row">
					<div class="col-12">

						{*!-- * REMOVE nav-pills (and all tab-content) once blog post widget style is chosen during development * --!*}
						<!-- nav tabs -->
						<ul class="nav nav-pills style-1" title="for choices of blog post feature widgets" role="tablist">
							<li class="nav-item flex-md-fill">
								<a class="nav-link active rounded-6 rounded-bottom-0 rounded-md-bottom" href="#post_widget_tab_1" id="post-widget-tab-1" data-toggle="pill" aria-controls="post-widget-tab-1" aria-selected="true" role="tab">Style-1</a>
							</li>
							<li class="nav-item flex-md-fill">
								<a class="nav-link rounded-6 rounded-bottom-0 rounded-md-bottom" href="#post_widget_tab_2" id="post-widget-tab-2" data-toggle="pill" aria-controls="post-widget-tab-2" aria-selected="false" role="tab">Style-2</a>
							</li>
							<li class="nav-item flex-md-fill">
								<a class="nav-link rounded-6 rounded-bottom-0 rounded-md-bottom" href="#post_widget_tab_3" id="post-widget-tab-3" data-toggle="pill" aria-controls="post-widget-tab-3" aria-selected="false" role="tab">Style-3</a>
							</li>
							<li class="nav-item flex-md-fill">
								<a class="nav-link rounded-6 rounded-bottom-0 rounded-md-bottom" href="#post_widget_tab_4" id="post-widget-tab-4" data-toggle="pill" aria-controls="post-widget-tab-4" aria-selected="false" role="tab">Style-4</a>
							</li>
						</ul><!-- /.nav-pills.style-1 -->

						<!-- Tab Content -->
						<div class="tab-content rounded-bottom rounded-md-top shadow-sm mt-md-8">

							<!-- Tab Pane - blog post widget style-1 -->
							<div class="tab-pane fade show active" id="post_widget_tab_1" aria-labelledby="post-widget-tab-1" role="tabpanel">

								{*!-- * BEGIN HERE if moving "post widget" container/content to permanent location during development * --!*}
								<!--== Begin Blog Post Widget Style-1 ==-->
								{if $sectionLists.$HomePageWidgetID.articleList|count gte 1}
								<div class="row gutters-0">

									<div class="col-12">
										<h3 class="title-center mb-20">
											<a href="/Feed/{$sectionLists.$HomePageWidgetID.url}/" title="{$sectionLists.$HomePageWidgetID.name}">{$sectionLists.$HomePageWidgetID.name}</a>
										</h3>
										<p class="font-body-2 text-muted italic text-center mb-30">View our {$sectionLists.$HomePageWidgetID.name} blog.</p>
									</div><!-- /.col -->

									<div class="col-12">
										<div class="card-deck widget-1 flex-column flex-md-row">
											{foreach from=$sectionLists.$HomePageWidgetID.$HomePageWidgetType item=blogPostItem}
												{assign var="postItemTitle" value=$blogPostItem.FeedItemTitle}
												{assign var="postItemURL" value=$blogPostItem.FeedItemURL}
												{assign var="postItemImage" value=$blogPostItem.FeedImage|default:{$ImgPlaceholder}}
												{assign var="postItemDate" value=$blogPostItem.FeedItem.PostDate|default:{$blogPostItem.CreatedDate}}
												{assign var="postItemDescription" value=$blogPostItem.FeedItem.MetaDesc|strip|default:{$blogPostItem.FeedItemDesc|strip_tags:false}}
												<div class="card">
													<a class="position-relative d-block" href="{$postItemURL}" title="{$postItemTitle}">
														<img class="lazyload cover card-img-top h-200px h-sm-275px h-md-150px h-lg-175px h-xl-200px" src="/img/1px.png" data-src="{$postItemImage}" alt="{$postItemTitle}" />
														<div class="date rounded-3 rounded-bottom-0 rounded-top-left-0 bg-white">
															<span class="day text-gray-t1">{$postItemDate|date_format:'%d'}</span>
															<span class="month text-gray-t1">{$postItemDate|date_format:'%B'}</span>
														</div>
													</a>
													<div class="card-body">
														<h6 class="card-title font-heading-md--13 font-heading-lg--12">
															<a class="d-block tap-target-12" href="{$postItemURL}" title="blog post link">{$postItemTitle|truncate:50}</a>
														</h6>
														<p class="card-text font-body-md--2 font-body-lg-0">{$postItemDescription|truncate:140}</p>
														<p class="card-text mb-0">
															<a class="d-block btn-link hover-arrow tap-target-15" href="{$postItemURL}" title="blog post link">Read More</a>
														</p>
													</div><!-- /.card-body -->
												</div><!-- /.card -->
											{/foreach}
										</div><!-- /.card-deck -->
									</div><!-- /.col -->

								</div><!-- /.row -->
								{/if}<!-- /$sectionLists.articleList|count gte 1 -->

							</div><!-- /.tab-pane -->

							<!-- Tab Pane - blog post widget style-2 -->
							<div class="tab-pane fade" id="post_widget_tab_2" aria-labelledby="post-widget-tab-2" role="tabpanel">

								{*!-- * BEGIN HERE if moving "post widget" container/content to permanent location during development * --!*}
								<!--== Begin Blog Post Widget Style-2 ==-->
								{if $sectionLists.$HomePageWidgetID.articleList|count gte 1}
								<div class="row gutters-0">

									<div class="col-12">
										<h3 class="title-center mb-20">
											<a href="/Feed/{$sectionLists.$HomePageWidgetID.url}/" title="{$sectionLists.$HomePageWidgetID.name}">{$sectionLists.$HomePageWidgetID.name}</a>
										</h3>
										<p class="font-body-2 text-muted italic text-center mb-30">View our {$sectionLists.$HomePageWidgetID.name} blog.</p>
									</div><!-- /.col -->

									<div class="col-12">
										<div class="card-deck widget-2 flex-column flex-md-row">
											{foreach from=$sectionLists.$HomePageWidgetID.$HomePageWidgetType item=blogPostItem}
												{assign var="postItemTitle" value=$blogPostItem.FeedItemTitle}
												{assign var="postItemURL" value=$blogPostItem.FeedItemURL}
												{assign var="postItemImage" value=$blogPostItem.FeedImage|default:{$ImgPlaceholder}}
												{assign var="postItemDate" value=$blogPostItem.FeedItem.PostDate|default:{$blogPostItem.CreatedDate}}
												{assign var="postItemDescription" value=$blogPostItem.FeedItem.MetaDesc|strip|default:{$blogPostItem.FeedItemDesc|strip_tags:false}}
												<div class="card">
													<a class="d-inline-block" href="{$postItemURL}" title="{$postItemTitle}">
													<img class="lazyload cover card-img-top h-200px h-sm-275px h-md-150px h-lg-175px h-xl-200px" src="/img/1px.png" data-src="{$postItemImage}" alt="{$postItemTitle}" /></a>
													<div class="card-body">
														<p class="card-text text-muted italic mb-10">
															<span class="d-inline-block mr-8 mb-3">{$postItemDate|date_format:'%b %e, %Y'},</span>
															<span class="d-inline-block">
																In <a class="d-inline-block tap-target-12" href="/Feed/{$sectionLists.$HomePageWidgetID.url}/" title="{$sectionLists.$HomePageWidgetID.name}">{$sectionLists.$HomePageWidgetID.name}</a>
															</span>
														</p>
														<h6 class="card-title">
															<a class="d-block tap-target-12" href="{$postItemURL}" title="blog post link">{$postItemTitle|truncate:50}</a>
														</h6>
														<p class="card-text">{$postItemDescription|truncate:140}</p>
														<p class="card-text mb-0">
															<a class="btn btn-sm btn-primary" href="{$postItemURL}" title="blog post link">Read More</a>
														</p>
													</div><!-- /.card-body -->
												</div><!-- /.card -->
											{/foreach}
										</div><!-- /.card-deck -->
									</div><!-- /.col -->

								</div><!-- /.row -->
								{/if}<!-- /$sectionLists.articleList|count gte 1 -->

							</div><!-- /.tab-pane -->

							<!-- Tab Pane - blog post widget style-3 -->
							<div class="tab-pane fade" id="post_widget_tab_3" aria-labelledby="post-widget-tab-3" role="tabpanel">

								{*!-- * BEGIN HERE if moving "post widget" container/content to permanent location during development * --!*}
								<!--== Begin Blog Post Widget Style-3 ==-->
								{if $sectionLists.$HomePageWidgetID.articleList|count gte 1}
								<div class="row gutters-0">

									<div class="col-12">
										<h3 class="title-center mb-20">
											<a href="/Feed/{$sectionLists.$HomePageWidgetID.url}/" title="{$sectionLists.$HomePageWidgetID.name}">{$sectionLists.$HomePageWidgetID.name}</a>
										</h3>
										<p class="font-body-2 text-muted italic text-center mb-30">View our {$sectionLists.$HomePageWidgetID.name} blog.</p>
									</div><!-- /.col -->

									<div class="col-12">
										<div class="card-deck widget-3 flex-column">
											{foreach from=$sectionLists.$HomePageWidgetID.$HomePageWidgetType item=blogPostItem}
												{assign var="postItemTitle" value=$blogPostItem.FeedItemTitle}
												{assign var="postItemURL" value=$blogPostItem.FeedItemURL}
												{assign var="postItemImage" value=$blogPostItem.FeedImage|default:{$ImgPlaceholder}}
												{assign var="postItemDate" value=$blogPostItem.FeedItem.PostDate|default:{$blogPostItem.CreatedDate}}
												{assign var="postItemDescription" value=$blogPostItem.FeedItem.MetaDesc|strip|default:{$blogPostItem.FeedItemDesc|strip_tags:false}}
												<div class="card">
													<div class="row gutters-0">
														<div class="col-12 col-md-4">
															<a class="position-relative d-block h-md-100" href="{$postItemURL}" title="{$postItemTitle}">
																<img class="lazyload cover-full h-200px h-sm-275px h-md-100 h-lg-175px h-xl-200px" src="/img/1px.png" data-src="{$postItemImage}" alt="{$postItemTitle}" />
																<div class="date rounded-3 rounded-bottom-0 rounded-top-left-0 rounded-md-0 bg-white">
																	<span class="day text-gray-t1">{$postItemDate|date_format:'%d'}</span>
																	<span class="month text-gray-t1">{$postItemDate|date_format:'%B'}</span>
																</div>
															</a>
														</div><!-- /.col -->
														<div class="col-12 col-md-8 align-self-center">
															<div class="card-body">
																<h6 class="card-title font-heading-md--14 font-heading-lg--13 font-heading-xl--12">
																	<a class="d-block tap-target-12" href="{$postItemURL}" title="blog post link">
																		{$postItemTitle|wordwrap|truncate:50}
																	</a>
																</h6>
																<p class="card-text font-body-md--2 font-body-lg--1 font-body-xl-0 mb-md-10">{$postItemDescription|truncate:120}</p>
																<p class="card-text mb-0">
																	<a class="d-block btn-link hover-arrow tap-target-15" href="{$postItemURL}" title="blog post link">Read More</a>
																</p>
															</div><!-- /.card-body -->
														</div><!-- /.col -->
													</div><!-- /.row -->
												</div><!-- /.card -->
											{/foreach}
										</div><!-- /.card-deck -->
									</div><!-- /.col -->

								</div><!-- /.row -->
								{/if}<!-- /$sectionLists.articleList|count gte 1 -->

							</div><!-- /.tab-pane -->

							<!-- Tab Pane - blog post widget style-4 -->
							<div class="tab-pane fade" id="post_widget_tab_4" aria-labelledby="post-widget-tab-4" role="tabpanel">

								{*!-- * BEGIN HERE if moving "post widget" container/content to permanent location during development * --!*}
								<!--== Begin Blog Post Widget Style-4 ==-->
								{if $sectionLists.$HomePageWidgetID.articleList|count gte 1}
								<div class="row gutters-0">

									<div class="col-12">
										<h3 class="title-center mb-20">
											<a href="/Feed/{$sectionLists.$HomePageWidgetID.url}/" title="{$sectionLists.$HomePageWidgetID.name}">{$sectionLists.$HomePageWidgetID.name}</a>
										</h3>
										<p class="font-body-2 text-muted italic text-center mb-30">View our {$sectionLists.$HomePageWidgetID.name} blog.</p>
									</div><!-- /.col -->

									<div class="col-12">
										<div class="card-deck widget-4 flex-column flex-lg-row">
											{foreach from=$sectionLists.$HomePageWidgetID.$HomePageWidgetType item=blogPostItem}
												{assign var="postItemTitle" value=$blogPostItem.FeedItemTitle}
												{assign var="postItemURL" value=$blogPostItem.FeedItemURL}
												{assign var="postItemImage" value=$blogPostItem.FeedImage|default:{$ImgPlaceholder}}
												{assign var="postItemDate" value=$blogPostItem.FeedItem.PostDate|default:{$blogPostItem.CreatedDate}}
												<div class="card section-dark">
													<img class="lazyload cover card-img-top h-200px h-sm-275px h-md-325px h-lg-200px" src="/img/1px.png" data-src="{$postItemImage}" alt="{$postItemTitle}" />
													<div class="section-overlay-1"></div>
													<div class="card-img-overlay d-flex py-10 px-15 p-md-25 p-lg-15 bg-gradient-top-0-100">
														<div class="align-self-end text-center mx-auto">
															<h6 class="card-title font-heading--13 font-heading-md--10 font-heading-lg--13 font-heading-xl--12 mb-10">
																<a class="d-block tap-target-12 text-light-hover" href="{$postItemURL}" title="blog post link">{$postItemTitle|truncate:50}</a>
															</h6>
															<p class="card-text font-body--1 font-body-md-0 font-body-lg--1 italic text-gray-t4 mb-10">
																Published <span class="text-info font-600">{$postItemDate|date_format:'%b %e, %Y'}</span>
															</p>
															<p class="card-text mb-0">
																<a class="d-block btn-link-md hover-arrow-center tap-target-15 text-white text-light-hover" href="{$postItemURL}" title="blog post link">Read More</a>
															</p>
														</div>
													</div><!-- /.card-body -->
												</div><!-- /.card -->
											{/foreach}
										</div><!-- /.card-deck -->
									</div><!-- /.col -->

								</div><!-- /.row -->
								{/if}<!-- /$sectionLists.articleList|count gte 1 -->

							</div><!-- /.tab-pane -->

						</div><!-- /.tab-content -->

					</div><!-- /.col -->
				</div><!-- /.row -->
			</div><!-- /.container -->
		</section><!-- /.container-fluid -->

	</article><!-- /#page-content -->
{/strip}
{include file="custom/front/footer.tpl"}