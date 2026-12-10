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
              <div class="text_wrap animated delay_1 fadeIn">
                <h3 class="animated delay_1 fadeInUp">Mobile Responsive and FAST!</h3>
                <p class="animated delay_1_4 fadeInUp">Our Canopy CMS is built "mobile first." That means responsive, fast page loading, and easily indexed.</p>
                <a class="btn btn-secondary animated delay_1_8 fadeInUp" href="javascript:void(0)">Read more..</a>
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
              <div class="text_wrap animated delay_7 fadeIn">
                <h3 class="animated delay_7 fadeInUp">Easily Managable Admin</h3>
                <p class="animated delay_7_4 fadeInUp">Login to your CMS from anywhere to manage your pages and content. Great for businesses on the go!</p>
                <a class="btn btn-secondary animated delay_7_8 fadeInUp" href="javascript:void(0)">Read more..</a>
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
              <div class="text_wrap animated delay_13 fadeIn">
                <h3 class="animated delay_13 fadeInUp">Automated Search Engine Optimization</h3>
                <p class="animated delay_13_4 fadeInUp">The Canopy platform is built for SEO! This includes key page optimization and structured data markup.</p>
                <a class="btn btn-secondary animated delay_13_8 fadeInUp" href="javascript:void(0)">Read more..</a>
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
					autoPlay: 6000,
					slideSpeed: 400,
					paginationSpeed: 800,
					transitionStyle: "fade",
					pagination: false,
					paginationNumbers: false,
					lazyLoad: true,
					navigation: false,
					navigationText: false,
					stopOnHover: true,
					mouseDrag: true,
					touchDrag: true
				});
			});
		</script>
		{/literal}


		<!-- Service Boxes Container -->
		<div id="service_boxes" class="section container">
			<div class="row justify-content-around">
				<div class="col-12">

					<h2 class="service_boxes">Service Boxes to Feature Your Specialties</h2>
					<p class="service_info">Below you can see various styles of feature widgets we call "Service Boxes." Use the collapsable buttons to view the various options best suited for you.</p>

					<div class="collapse_buttons">
						<a class="btn btn-primary" href="#service_boxes_1" data-toggle="collapse" role="button" aria-expanded="false" aria-controls="service_boxes_1">Service Boxes #1</a>
						<a class="btn btn-primary" href="#service_boxes_2" data-toggle="collapse" role="button" aria-expanded="false" aria-controls="service_boxes_2">Service Boxes #2</a>
						<a class="btn btn-primary" href="#service_boxes_3" data-toggle="collapse" role="button" aria-expanded="false" aria-controls="service_boxes_3">Service Boxes #3</a>
						<a class="btn btn-primary" href="#service_boxes_4" data-toggle="collapse" role="button" aria-expanded="false" aria-controls="service_boxes_4">Service Boxes #4</a>
						<a class="btn btn-primary" href="#service_boxes_5" data-toggle="collapse" role="button" aria-expanded="false" aria-controls="service_boxes_5">Service Boxes #5</a>
					</div>

					<!-- Service Boxes Style #1 -->
					<div id="service_boxes_1" class="collapse">
						<div class="card card-body">

							<h3 class="service_style">Service Boxes Style #1</h3>

							<div class="row">
								<!-- service box #1 -->
								<div class="col-12 col-md-4">
									<div class="service-box style-1">
										<i class="fal fa-file-alt"></i>
										<div class="service-box-content">
											<h4><a href="javascript:void(0)">Features Overview</a></h4>
											<p>Vestibulum ante mauris, laoreet non tempus quis, vehicula nec massa.
												Cras consequat cursus sem ac ultrices.
											</p>
										</div><!-- /service-box-content -->
									</div><!-- /service-box -->
								</div><!-- /col -->
								<!-- service box #2 -->
								<div class="col-12 col-md-4">
									<div class="service-box style-1">
										<i class="far fa-chart-bar"></i>
										<div class="service-box-content">
											<h4><a href="javascript:void(0)">10 Business Demos</a></h4>
											<p>Cras consequat cursus sem ac ultrices. Pe llentesque scelerisque, eros
												sed porta lobo rtis, mauris turpis facilisis erat.
											</p>
										</div><!-- /service-box-content -->
									</div><!-- /service-box -->
								</div><!-- /col -->
								<!-- service box #3 -->
								<div class="col-12 col-md-4">
									<div class="service-box style-1">
										<i class="far fa-hourglass"></i>
										<div class="service-box-content">
											<h4><a href="javascript:void(0)">Start Subscription</a></h4>
											<p>Suspendisse nec ante tempor, lacinia nisi eu, posuere purus. In et ipsum
												sodales risus placerat tincidunt varius.
											</p>
										</div><!-- /service-box-content -->
									</div><!-- /service-box -->
								</div><!-- /col -->
							
							</div><!-- /.row -->
						</div><!-- /.card-body -->
					</div><!-- /#service_boxes_1 -->
					
					<!-- Service Boxes Style #2 -->
					<div id="service_boxes_2" class="collapse">
						<div class="card card-body">

							<h3 class="service_style">Service Boxes Style #2</h3>

							<div class="row">
								<!-- service box #1 -->
								<div class="col-12 col-md-4">
									<div class="service-box style-2">
										<i class="fal fa-file-alt"></i>
										<div class="service-box-content">
											<h5><a href="javascript:void(0)">Service Box 1</a></h5>
											<p>Vestibulum ante mauris, laoreet non tempus quis, vehicula nec massa.
												Cras consequat cursus sem ac ultrices.</p>
											<a href="javascript:void(0)">Read more</a>
										</div>
									</div>
								</div><!-- /col -->
								<!-- service box #2 -->
								<div class="col-12 col-md-4">
									<div class="service-box style-2">
										<i class="fal fa-star"></i>
										<div class="service-box-content">
											<h5><a href="javascript:void(0)">Service Box 2</a></h5>
											<p>Quisque in mi vestibulum, mattis neque sit amet, pulvinar mi. Nuncquis
												sem mo lestie, tincidunt purus.</p>
											<a href="javascript:void(0)">Read more</a>
										</div>
									</div>
								</div><!-- /col -->
								<!-- service box #3 -->
								<div class="col-12 col-md-4">
									<div class="service-box style-2">
										<i class="fal fa-tv"></i>
										<div class="service-box-content">
											<h5><a href="javascript:void(0)">Service Box 3</a></h5>
											<p>Suspendisse nec ante tempor, lacinia nisi eu, posuere purus. In et ipsum
												sodales risus placerat dolor amet.</p>
											<a href="javascript:void(0)">Read more</a>
										</div>
									</div>
								</div><!-- /col -->
							
							</div><!-- /.row -->
						</div><!-- /.card-body -->
					</div><!-- /#service_boxes_2 -->
					
					<!-- Service Boxes Style #3 -->
					<div id="service_boxes_3" class="collapse">
						<div class="card card-body">

							<h3 class="service_style">Service Boxes Style #3</h3>

							<div class="row">
								<div class="col-12 col-md-5">
									<!-- service box #1 -->
									<div class="service-box style-3 icon-right">
										<i class="fal fa-comment-dots"></i>
										<div class="service-box-content">
											<h4><a href="javascript:void(0)">Service Box 1</a></h4>
											<p>Vestibulum ante mauris, laoreet non tempus quis, vehicula nec massa. Cras consequat cursus sem ac ultrices.</p>
										</div>
									</div><!-- /service-box -->
									<!-- service box #2 -->
									<div class="service-box style-3 icon-right">
										<i class="fal fa-cog"></i>
										<div class="service-box-content">
											<h4><a href="javascript:void(0)">Service Box 2</a></h4>
											<p>Quisque in mi vestibulum, mattis neque sit amet, pulvinar mi. Nuncquis sem mo lestie, tincidunt purus.</p>
										</div>
									</div><!-- /service-box -->
								</div><!-- col -->

								<div class="col-12 offset-md-2 col-md-5">
									<!-- service box #3 -->
									<div class="service-box style-3 icon-left">
										<i class="fal fa-file-alt"></i>
										<div class="service-box-content">
											<h4><a href="javascript:void(0)">Service Box 3</a></h4>
											<p>Suspendisse nec ante tempor, lacinia nisi eu, posuere purus. In et ipsum sodales risus placerat dolor amet.</p>
										</div>
									</div><!-- /service-box -->
									<!-- service box #4 -->
									<div class="service-box style-3 icon-left">
										<i class="fal fa-tv"></i>
										<div class="service-box-content">
											<h4><a href="javascript:void(0)">Service Box 4</a></h4>
											<p>Sed ut perspiciatis unde omnis iste natus error sit voluptatem accusantium doloremque duis sem ac ultrices.</p>
										</div>
									</div><!-- /service-box -->
								</div><!-- /col -->
							
							</div><!-- /.row -->
						</div><!-- /.card-body -->
					</div><!-- /#service_boxes_3 -->
					
					<!-- Service Boxes Style #4 -->
					<div id="service_boxes_4" class="collapse">
						<div class="card card-body">

							<h3 class="service_style">Service Boxes Style #4</h3>

							<div class="row">
								<!-- service box #1 -->
								<div class="col-12 col-md-4">
									<div class="service-box style-4">
										<i class="fal fa-star"></i>
										<div class="service-box-content">
											<h4><a href="javascript:void(0)">Service Box 1</a></h4>
											<p>Lorem ipsum dolor sit amet, consectetur adipiscing elit. Nunc eu enim eget urna
											tincidunt ultrices. Ut tristique diam mauris, id vehicula velit posuere ut.</p>
										</div>
									</div>
								</div><!-- /col -->
								<!-- service box #2 -->
								<div class="col-12 col-md-4">
									<div class="service-box style-4">
										<i class="fas fa-wrench"></i>
										<div class="service-box-content">
											<h4><a href="javascript:void(0)">Service Box 2</a></h4>
											<p>Pellentesque fringilla ex sit amet odio rutrum, in tincidunt ligula mattis. Etiam
											eleifend auctor eleifend. Curabitur fermentum in elit quis faucibus.</p>
										</div>
									</div>
								</div><!-- /col -->
								<!-- service box #3 -->
								<div class="col-12 col-md-4">
									<div class="service-box style-4">
										<i class="fal fa-file-alt"></i>
										<div class="service-box-content">
											<h4><a href="javascript:void(0)">Service Box 3</a></h4>
											<p>Pellentesque fringilla ex sit amet odio rutrum, in tincidunt ligula mattis. Etiam
											eleifend auctor eleifend. Curabitur fermentum in elit quis faucibus.</p>
										</div>
									</div>
								</div><!-- /col -->
							
							</div><!-- /.row -->
						</div><!-- /.card-body -->
					</div><!-- /#service_boxes_4 -->
					
					<!-- Service Boxes Style #5 -->
					<div id="service_boxes_5" class="collapse">
						<div class="card card-body">

							<h3 class="service_style">Service Boxes Style #5</h3>

							<div class="row">
								<!-- service box #1 -->
								<div class="col-12 col-md-4">
									<div class="service-box style-5">
										<i class="fal fa-file-alt"></i>
										<h5><a href="javascript:void(0)">Service Box 1</a></h5>
										<div class="service-box-content">
											<p>Nullam fermentum mauris sit amet ligula condimentu m egestas. Nullam accumsan cursus dapibus.
											Pellentesque lacus dolor sit amet unde.</p>
											<a href="javascript:void(0)">Read more</a>
										</div>
									</div>
								</div><!-- /col -->
								<!-- service box #2 -->
								<div class="col-12 col-md-4">
									<div class="service-box style-5">
										<i class="far fa-calendar-alt"></i>
										<h5><a href="javascript:void(0)">Service Box 2</a></h5>
										<div class="service-box-content">
											<p>Proin faucibus laoreet urna, in venenatis enim porttitor a. Duis malesuada ullamcorper semper.
											Pellentesque sollicitudin pharetra.</p>
											<a href="javascript:void(0)">Read more</a>
										</div>
									</div>
								</div><!-- /col -->
								<!-- service box #3 -->
								<div class="col-12 col-md-4">
									<div class="service-box style-5">
										<i class="fas fa-trash-alt"></i>
										<h5><a href="javascript:void(0)">Service Box 3</a></h5>
										<div class="service-box-content">
											<p>Donec fringilla purus in eros ornare, sit amet lacinia nunc lacinia. Aenean rhoncus nulla
											vitae lorem finibus, vel congue risus cursus venenatis enim.</p>
											<a href="javascript:void(0)">Read more</a>
										</div>
									</div>
								</div><!-- /col -->
							
							</div><!-- /.row -->
						</div><!-- /.card-body -->
					</div><!-- /#service_boxes_5 -->

				</div><!-- /.col -->
			</div><!-- /row -->
		</div><!-- /container -->

		<div class="section_divider gullgray"></div>

		<!--===NAV TABS SECTION===-->
		<div class="section container">
			<div class="row">
				<div class="col-md-12">
					<div class="tabs style-1">

						<!-- Nav Tabs -->
						<ul class="nav nav-tabs">
							<li class="nav-item"><a class="nav-link active" href="#tab-1-1" data-toggle="tab">Animations</a></li>
							<li class="nav-item"><a class="nav-link" href="#tab-1-2" data-toggle="tab">Support</a></li>
							<li class="nav-item"><a class="nav-link" href="#tab-1-3" data-toggle="tab">Life &amp; Travel</a></li>
							<li class="nav-item"><a class="nav-link" href="#tab-1-4" data-toggle="tab">Music</a></li>
						</ul>

						<div class="tab-content">

							<!-- Tab Pane #1 -->
							<div class="tab-pane fade show active" id="tab-1-1">
								<div class="row">
									<div class="col-12 col-md-6">
										<p><img src="images/index/tabs/image-2.jpg" alt="image" /></p>
									</div>
									<div class="col-12 col-md-6">
										<div class="title">
											<h4>Optimal viewing <br class="" /> and interaction experience.</h4>
										</div>
										<p>Lorem ipsum dolor sit amet, consectetur adipiscing elit. Cras hendrerit odio quis
											viverra tristique. Donec non nisl venenatis arcu consequat lacinia ut in lorem. Vestibulum
											tincidunt molestie nibh ut cursus. Aenean non maximus turpis. Lorem ipsum dolor sit amet,
											consectetur adipiscing elit. Cras hendrerit odio quis viverra.</p>
										<a class="btn btn-lg" href="javascript:void(0)">Read more</a>
									</div><!-- /col -->
								</div><!-- /row -->
							</div><!-- /tab-pane -->

							<!-- Tab Pane #2 -->
							<div class="tab-pane fade" id="tab-1-2">
								<div class="row">
									<div class="col-12 col-md-6">
										<p><img class="lazyload" src="images/index/tabs/image-1.jpg" data-src="images/index/tabs/image-2.jpg" alt="image" /></p>
									</div>
									<div class="col-12 col-md-6">
										<div class="title">
											<h4>Lorem ipsum dolor sit amet <br class="" /> consectetur adipiscing.</h4>
										</div>
										<p>Maecenas eu pretium lorem. Integer quam arcu, maximus non condimentum sit amet, rutrum
											a sapien. Curabitur vel nunc posuere, aliquam odio ac, suscipit eros. Vestibulum finibus
											llamcorper justo et iaculis. Donec sodales id sem at faucibus. Praesent est nisi, bibendum
											non pellentesque sit amet, gravida id ligula tristique.</p>
										<a class="btn btn-lg" href="#">Read more</a>
									</div><!-- /col -->
								</div><!-- /row -->
							</div><!-- /tab-pane -->

							<!-- Tab Pane #3 -->
							<div class="tab-pane fade" id="tab-1-3">
								<div class="row">
									<div class="col-12 col-md-6">
										<p><img class="lazyload" src="images/index/tabs/image-2.jpg" data-src="images/index/tabs/image-3.jpg" alt="image" /></p>
									</div>
									<div class="col-12 col-md-6">
										<div class="title">
											<h4>Etiam euismod ex non <br class="" /> nunc finibus dignissim.</h4>
										</div>
										<p>Donec sodales id sem at faucibus. Praesent est nisi, bibendum non pellentesque
											sit amet, gravida id ligula. Nulla sit amet tristique diam. In pharetra et nisi
											quis tristique. Curabitur mattis eros at risus pulvinar, vitae cursus nunc pretium.
											Cras pellentesque, nibh eu efficitur imperdiet, nibh metus tempor eros, eu porttitor
											erat odio sit.</p>
										<a class="btn btn-lg" href="#">Read more</a>
									</div><!-- /col -->
								</div><!-- /row -->
							</div><!-- /tab-pane -->

							<!-- Tab Pane #4 -->
							<div class="tab-pane fade" id="tab-1-4">
								<div class="row">
									<div class="col-12 col-md-6">
										<p><img class="lazyload" src="images/index/tabs/image-3.jpg" data-src="images/index/tabs/image-4.jpg" alt="image" /></p>
									</div>
									<div class="col-12 col-md-6">
										<div class="title">
											<h4>Donec sodales id sem <br class="" /> efficitur imperdiet.</h4>
										</div>
										<p>Aenean pretium mi felis, quis eleifend purus sodales dapibus. Donec maximus
											sollicitudin commodo. Fusce commodo consectetur tortor, et vehicula felis iaculis
											eu. Vestibulum ante ipsum primis in faucibus orci luctus et ultrices posuere cubilia
											Curae. Class aptent taciti sociosqu ad litora torquent per conubia nostra.</p>
										<a class="btn btn-lg" href="#">Read more</a>
									</div><!-- /col -->
								</div><!-- /row -->
							</div><!-- /tab-pane -->

						</div><!-- /tab-content -->
					</div><!-- /tabs -->
				</div><!-- /col -->
			</div><!-- /row -->
		</div><!-- /container -->

		<div class="section_divider gullgray"></div>

		<!--===NAV TABS SECTION===-->
		<div class="section container">
			<div class="row">
				<div class="col-md-12">
					<div class="tabs style-2">

						<!-- Nav Tabs -->
						<ul class="nav nav-tabs">
							<li class="nav-item"><a class="nav-link active" href="#tab-2-1" data-toggle="tab">Animations</a></li>
							<li class="nav-item"><a class="nav-link" href="#tab-2-2" data-toggle="tab">Support</a></li>
							<li class="nav-item"><a class="nav-link" href="#tab-2-3" data-toggle="tab">Life &amp; Travel</a></li>
							<li class="nav-item"><a class="nav-link" href="#tab-2-4" data-toggle="tab">Music</a></li>
						</ul>

						<div class="tab-content">

							<!-- Tab Pane #1 -->
							<div class="tab-pane fade show active" id="tab-2-1">
								<div class="row">
									<div class="col-12 col-md-6">
										<iframe class="lazy" width="540" height="320" data-src="https://www.youtube.com/embed/584-21AyEtI" frameborder="0" allow="accelerometer; autoplay; encrypted-media; gyroscope; picture-in-picture" allowfullscreen></iframe>
									</div>
									<div class="col-12 col-md-6">
										<div class="title">
											<h4>Optimal viewing <br class="" /> and interaction experience.</h4>
										</div>
										<p>Lorem ipsum dolor sit amet, consectetur adipiscing elit. Cras hendrerit odio quis
											viverra tristique. Donec non nisl venenatis arcu consequat lacinia ut in lorem. Vestibulum
											tincidunt molestie nibh ut cursus. Aenean non maximus turpis. Lorem ipsum dolor sit amet,
											consectetur adipiscing elit. Cras hendrerit odio quis viverra.</p>
										<a id="weston_video" class="btn btn-lg video_modal_trigger" data-video-id="584-21AyEtI" href="javascript:void(0)">Read more</a>
									</div><!-- /col -->
								</div><!-- /row -->
							</div><!-- /tab-pane -->
							{literal}<script type="text/javascript">$("#weston_video").modalVideo({youtube:{autoplay:1}});</script>{/literal}

							<!-- Tab Pane #2 -->
							<div class="tab-pane fade" id="tab-2-2">
								<div class="row">
									<div class="col-12 col-md-6">
										<p><img src="images/index/tabs/image-2.jpg" alt="image" /></p>
									</div>
									<div class="col-12 col-md-6">
										<div class="title">
											<h4>Lorem ipsum dolor sit amet <br class="" /> consectetur adipiscing.</h4>
										</div>
										<p>Maecenas eu pretium lorem. Integer quam arcu, maximus non condimentum sit amet, rutrum
											a sapien. Curabitur vel nunc posuere, aliquam odio ac, suscipit eros. Vestibulum finibus
											llamcorper justo et iaculis. Donec sodales id sem at faucibus. Praesent est nisi, bibendum
											non pellentesque sit amet, gravida id ligula tristique.</p>
										<a class="btn btn-lg" href="#">Read more</a>
									</div><!-- /col -->
								</div><!-- /row -->
							</div><!-- /tab-pane -->

							<!-- Tab Pane #3 -->
							<div class="tab-pane fade" id="tab-2-3">
								<div class="row">
									<div class="col-12 col-md-6">
										<p><img src="images/index/tabs/image-3.jpg" alt="image" /></p>
									</div>
									<div class="col-12 col-md-6">
										<div class="title">
											<h4>Etiam euismod ex non <br class="" /> nunc finibus dignissim.</h4>
										</div>
										<p>Donec sodales id sem at faucibus. Praesent est nisi, bibendum non pellentesque
											sit amet, gravida id ligula. Nulla sit amet tristique diam. In pharetra et nisi
											quis tristique. Curabitur mattis eros at risus pulvinar, vitae cursus nunc pretium.
											Cras pellentesque, nibh eu efficitur imperdiet, nibh metus tempor eros, eu porttitor
											erat odio sit.</p>
										<a class="btn btn-lg" href="#">Read more</a>
									</div><!-- /col -->
								</div><!-- /row -->
							</div><!-- /tab-pane -->

							<!-- Tab Pane #4 -->
							<div class="tab-pane fade" id="tab-2-4">
								<div class="row">
									<div class="col-12 col-md-6">
										<p><img src="images/index/tabs/image-4.jpg" alt="image" /></p>
									</div>
									<div class="col-12 col-md-6">
										<div class="title">
											<h4>Donec sodales id sem <br class="" /> efficitur imperdiet.</h4>
										</div>
										<p>Aenean pretium mi felis, quis eleifend purus sodales dapibus. Donec maximus
											sollicitudin commodo. Fusce commodo consectetur tortor, et vehicula felis iaculis
											eu. Vestibulum ante ipsum primis in faucibus orci luctus et ultrices posuere cubilia
											Curae. Class aptent taciti sociosqu ad litora torquent per conubia nostra.</p>
										<a class="btn btn-lg" href="#">Read more</a>
									</div><!-- /col -->
								</div><!-- /row -->
							</div><!-- /tab-pane -->

						</div><!-- /tab-content -->
					</div><!-- /tabs -->
				</div><!-- /col -->
			</div><!-- /row -->
		</div><!-- /container -->

		<div class="section_divider gullgray"></div>

		<!--===NAV TABS SECTION===-->
		<div class="section container">
			<div class="row">
				<div class="col-md-12">
					<div class="tabs style-3">

						<!-- Nav Tabs -->
						<ul class="nav nav-tabs">
							<li class="nav-item"><a class="nav-link active" href="#tab-3-1" data-toggle="tab"><i class="far fa-image"></i> Photography</a></li>
							<li class="nav-item"><a class="nav-link" href="#tab-3-2" data-toggle="tab"><i class="far fa-chart-line"></i> Graphic Design</a></li>
							<li class="nav-item"><a class="nav-link" href="#tab-3-3" data-toggle="tab"><i class="fal fa-folder"></i> Corporate Identity</a></li>
							<li class="nav-item"><a class="nav-link" href="#tab-3-4" data-toggle="tab"><i class="fas fa-credit-card"></i> Business Card</a></li>
						</ul>

						<div class="tab-content">

							<!-- Tab Pane #1 -->
							<div class="tab-pane fade show active" id="tab-3-1">
								<div class="row">
									<div class="col-12 col-md-6">
										<p><img src="images/index/tabs/image-1.jpg" alt="image" /></p>
									</div>
									<div class="col-12 col-md-6">
										<div class="title">
											<h4>Optimal viewing <br class="" /> and interaction experience.</h4>
										</div>
										<p>Lorem ipsum dolor sit amet, consectetur adipiscing elit. Cras hendrerit odio quis
											viverra tristique. Donec non nisl venenatis arcu consequat lacinia ut in lorem. Vestibulum
											tincidunt molestie nibh ut cursus. Aenean non maximus turpis. Lorem ipsum dolor sit amet,
											consectetur adipiscing elit. Cras hendrerit odio quis viverra.</p>
										<a class="btn btn-lg" href="#">Read more</a>
									</div><!-- /col -->
								</div><!-- /row -->
							</div><!-- /tab-pane -->

							<!-- Tab Pane #2 -->
							<div class="tab-pane fade" id="tab-3-2">
								<div class="row">
									<div class="col-12 col-md-6">
										<p><img src="images/index/tabs/image-2.jpg" alt="image" /></p>
									</div>
									<div class="col-12 col-md-6">
										<div class="title">
											<h4>Lorem ipsum dolor sit amet <br class="" /> consectetur adipiscing.</h4>
										</div>
										<p>Maecenas eu pretium lorem. Integer quam arcu, maximus non condimentum sit amet, rutrum
											a sapien. Curabitur vel nunc posuere, aliquam odio ac, suscipit eros. Vestibulum finibus
											llamcorper justo et iaculis. Donec sodales id sem at faucibus. Praesent est nisi, bibendum
											non pellentesque sit amet, gravida id ligula tristique.</p>
										<a class="btn btn-lg" href="#">Read more</a>
									</div><!-- /col -->
								</div><!-- /row -->
							</div><!-- /tab-pane -->

							<!-- Tab Pane #3 -->
							<div class="tab-pane fade" id="tab-3-3">
								<div class="row">
									<div class="col-12 col-md-6">
										<p><img src="images/index/tabs/image-3.jpg" alt="image" /></p>
									</div>
									<div class="col-12 col-md-6">
										<div class="title">
											<h4>Etiam euismod ex non <br class="" /> nunc finibus dignissim.</h4>
										</div>
										<p>Donec sodales id sem at faucibus. Praesent est nisi, bibendum non pellentesque
											sit amet, gravida id ligula. Nulla sit amet tristique diam. In pharetra et nisi
											quis tristique. Curabitur mattis eros at risus pulvinar, vitae cursus nunc pretium.
											Cras pellentesque, nibh eu efficitur imperdiet, nibh metus tempor eros, eu porttitor
											erat odio sit.</p>
										<a class="btn btn-lg" href="#">Read more</a>
									</div><!-- /col -->
								</div><!-- /row -->
							</div><!-- /tab-pane -->

							<!-- Tab Pane #4 -->
							<div class="tab-pane fade" id="tab-3-4">
								<div class="row">
									<div class="col-12 col-md-6">
										<p><img src="images/index/tabs/image-4.jpg" alt="image" /></p>
									</div>
									<div class="col-12 col-md-6">
										<div class="title">
											<h4>Donec sodales id sem <br class="" /> efficitur imperdiet.</h4>
										</div>
										<p>Aenean pretium mi felis, quis eleifend purus sodales dapibus. Donec maximus
											sollicitudin commodo. Fusce commodo consectetur tortor, et vehicula felis iaculis
											eu. Vestibulum ante ipsum primis in faucibus orci luctus et ultrices posuere cubilia
											Curae. Class aptent taciti sociosqu ad litora torquent per conubia nostra.</p>
										<a class="btn btn-lg" href="#">Read more</a>
									</div><!-- /col -->
								</div><!-- /row -->
							</div><!-- /tab-pane -->

						</div><!-- /tab-content -->
					</div><!-- /tabs -->
				</div><!-- /col -->
			</div><!-- /row -->
		</div><!-- /container -->

		<div class="section_divider gullgray"></div>

		<!--===NAV TABS SECTION===-->
		<div class="section container">
			<div class="row">
				<div class="col-md-12">
					<div class="tabs style-4">

						<!-- Nav Tabs -->
						<ul class="nav nav-tabs">
							<li class="nav-item"><a class="nav-link active" href="#tab-4-1" data-toggle="tab">Animations</a></li>
							<li class="nav-item"><a class="nav-link" href="#tab-4-2" data-toggle="tab">Support</a></li>
							<li class="nav-item"><a class="nav-link" href="#tab-4-3" data-toggle="tab">Life &amp; Travel</a></li>
							<li class="nav-item"><a class="nav-link" href="#tab-4-4" data-toggle="tab">Music</a></li>
						</ul>

						<div class="tab-content">

							<!-- Tab Pane #1 -->
							<div class="tab-pane fade show active" id="tab-4-1">
								<div class="row">
									<div class="col-12 col-md-6">
										<p><img src="images/index/tabs/image-1.jpg" alt="image" /></p>
									</div>
									<div class="col-12 col-md-6">
										<div class="title">
											<h4>Optimal viewing <br class="" /> and interaction experience.</h4>
										</div>
										<p>Lorem ipsum dolor sit amet, consectetur adipiscing elit. Cras hendrerit odio quis
											viverra tristique. Donec non nisl venenatis arcu consequat lacinia ut in lorem. Vestibulum
											tincidunt molestie nibh ut cursus. Aenean non maximus turpis. Lorem ipsum dolor sit amet,
											consectetur adipiscing elit. Cras hendrerit odio quis viverra.</p>
										<a class="btn btn-lg" href="#">Read more</a>
									</div><!-- /col -->
								</div><!-- /row -->
							</div><!-- /tab-pane -->

							<!-- Tab Pane #2 -->
							<div class="tab-pane fade" id="tab-4-2">
								<div class="row">
									<div class="col-12 col-md-6">
										<p><img src="images/index/tabs/image-2.jpg" alt="image" /></p>
									</div>
									<div class="col-12 col-md-6">
										<div class="title">
											<h4>Lorem ipsum dolor sit amet <br class="" /> consectetur adipiscing.</h4>
										</div>
										<p>Maecenas eu pretium lorem. Integer quam arcu, maximus non condimentum sit amet, rutrum
											a sapien. Curabitur vel nunc posuere, aliquam odio ac, suscipit eros. Vestibulum finibus
											llamcorper justo et iaculis. Donec sodales id sem at faucibus. Praesent est nisi, bibendum
											non pellentesque sit amet, gravida id ligula tristique.</p>
										<a class="btn btn-lg" href="#">Read more</a>
									</div><!-- /col -->
								</div><!-- /row -->
							</div><!-- /tab-pane -->

							<!-- Tab Pane #3 -->
							<div class="tab-pane fade" id="tab-4-3">
								<div class="row">
									<div class="col-12 col-md-6">
										<p><img src="images/index/tabs/image-3.jpg" alt="image" /></p>
									</div>
									<div class="col-12 col-md-6">
										<div class="title">
											<h4>Etiam euismod ex non <br class="" /> nunc finibus dignissim.</h4>
										</div>
										<p>Donec sodales id sem at faucibus. Praesent est nisi, bibendum non pellentesque
											sit amet, gravida id ligula. Nulla sit amet tristique diam. In pharetra et nisi
											quis tristique. Curabitur mattis eros at risus pulvinar, vitae cursus nunc pretium.
											Cras pellentesque, nibh eu efficitur imperdiet, nibh metus tempor eros, eu porttitor
											erat odio sit.</p>
										<a class="btn btn-lg" href="#">Read more</a>
									</div><!-- /col -->
								</div><!-- /row -->
							</div><!-- /tab-pane -->

							<!-- Tab Pane #4 -->
							<div class="tab-pane fade" id="tab-4-4">
								<div class="row">
									<div class="col-12 col-md-6">
										<p><img src="images/index/tabs/image-4.jpg" alt="image" /></p>
									</div>
									<div class="col-12 col-md-6">
										<div class="title">
											<h4>Donec sodales id sem <br class="" /> efficitur imperdiet.</h4>
										</div>
										<p>Aenean pretium mi felis, quis eleifend purus sodales dapibus. Donec maximus
											sollicitudin commodo. Fusce commodo consectetur tortor, et vehicula felis iaculis
											eu. Vestibulum ante ipsum primis in faucibus orci luctus et ultrices posuere cubilia
											Curae. Class aptent taciti sociosqu ad litora torquent per conubia nostra.</p>
										<a class="btn btn-lg" href="#">Read more</a>
									</div><!-- /col -->
								</div><!-- /row -->
							</div><!-- /tab-pane -->

						</div><!-- /tab-content -->
					</div><!-- /tabs -->
				</div><!-- /col -->
			</div><!-- /row -->

		</div><!-- /container -->

		<!-- Full-Width Call To Action -->
		<section id="section-4" class="section full-section dark-section">
			<div class="full-section-container">
				<div class="container">
					<div class="row">
						<div class="col-md-12">
							<h2 class="text-center no-margin-bottom"><span class="clr-gullgray">Are you ready for the time of your life?</span> Buy Canopy now!</h2>
						</div><!-- /col -->
					</div><!-- /row -->
				</div><!-- /container -->
			</div>
		</section><!-- /call to action -->


		<!-- Video Section -->
		<section id="video" class="section full-section">
			<div class="full-section-container">
				<div class="container-fluid">
					<div class="row">
						<div class="col">

							<video class="lazyVid" autoplay="autoplay" muted="muted" loop="loop" poster="/media/business-startup-team.JPG" playsinline>
								<source data-src="/media/business-startup-team.mp4" type="video/mp4" />
								Your browser does not support the video tag.
							</video>

						</div><!-- /col -->
					</div><!-- /row -->
				</div><!-- /container -->
			</div>
		</section><!-- /call to action -->


		<!--===TESTIMONIALS SECTION===-->
		<section id="section-5" class="section full-section dark-section parallax lazyBack" data-stellar-background-ratio="0.1">
			<div class="full-section-overlay-color"></div>
			<div class="full-section-container">
				<div class="container">
					<div class="row">
						<div class="offset-md-1 col-md-10">
							<div class="testimonials-slider-container">
								<div class="owl-carousel testimonials-slider">

									<!-- Testimonial 1 -->
									<div class="item">
										<div class="testimonial">
											<img src="images/testimonials/image-1.jpg" alt="image" />
											<blockquote>
												<p>Lorem ipsum dolor sit amet, consectetur adipiscing elit. Nunc ut imperdiet purus. Donec ac
													pretium nunc. Vestibulum id aliquam urna. Proin sed convallis dui. Maecenas eget massa quis mi
													fringilla porta. Sed ut augue at orci posuere tempor. Aenean feugiat odio est, eget tristique
													lectus ullamcorper sit amet.
												</p>
											</blockquote>
											<h4>Eric Harris, Vertiqal</h4>
											<p>Project Manager</p>
										</div>
									</div><!-- /testimonial -->

									<!-- Testimonial 2 -->
									<div class="item">
										<div class="testimonial">
											<img src="images/testimonials/image-2.jpg" alt="image" />
											<blockquote>
												<p>Aenean rhoncus dolor justo, eu varius diam fermentum id. Aliquam in ullamcorper purus. Phasellus
													eleifend, sem quis ullamcorper fringilla, massa nisl pulvinar tellus, a ultricies nisi elit interdum
													nisl. Duis eu laoreet odio. Nam eu felis eget augue gravida laoreet et tincidunt sem. Aliquam imperdiet,
													purus id iaculis tincidunt.</p>
											</blockquote>
											<h4>Tanya Kearns, Vertiqal</h4>
											<p>Designer</p>
										</div>
									</div><!-- /testimonial -->

									<!-- Testimonial 3 -->
									<div class="item">
										<div class="testimonial">
											<img src="images/testimonials/image-3.jpg" alt="image" />
											<blockquote>
												<p>Integer eget sapien sed ante vehicula fringilla. In gravida tellus erat, vel sagittis massa accumsan
													eget. Nullam egestas pharetra felis, eget gravida neque tincidunt quis. Aliquam erat volutpat. Phasellus
													et felis mollis, scelerisque urna quis, tempor felis. Aenean tortor sem, efficitur nec molestie dictum,
													pulvinar vel justo.</p>
											</blockquote>
											<h4>Danny Bachand, Vertiqal</h4>
											<p>Developer</p>
										</div>
									</div><!-- /testimonial -->
								</div>

								<!-- Testimonials Slider Nav -->
								<div class="testimonials-slider-navigation">
									<span class="prev">Prev</span>
									<span class="next">Next</span>
								</div>

							</div><!-- /testimonials-slider-container -->
						</div><!-- /col -->
					</div><!-- /row -->
				</div><!-- /container -->
			</div><!-- /full-section-container -->
		</section><!-- /testimonials section -->


		{if $sectionLists.5.articleList|count == 0}{else}
		<!--===ARTICLE FEED DISPLAY WIDGET===-->
		<div class="section container">
			<div class="row">
				<div class="col-md-12">
					<div class="headline">

						<h2><!-- SectionFeedTitle -->
							<a href="{$THEFULLURL}Feed/{$sectionLists.5.url}" title="{$sectionLists.5.name}">{$sectionLists.5.name}</a>
						</h2>
						<p>Latest From {$sectionLists.5.name}</p>
					</div>
				</div><!-- /col -->
			</div><!-- /row 11 -->
		</div><!-- /container -->

		<!--===ARTICLE FEED CONTAINER===-->
		<div class="section container">
			<div class="row">

				{foreach from=$sectionLists.5.articleListRandomThree item=myMenuItem}
				<div class="col-12 col-md-4">
					<!-- Article Display 1 -->
					<div class="blog-article fadeInUp">
						<!-- Img Thumbnail/Date -->
						<div class="blog-article-thumbnail">
							<a class="post-title" href="{$myMenuItem.FeedItemURL}" title="{$myMenuItem.FeedItemTitle}">
							<img src="{$FullUrlNoSlash}{$myMenuItem.FeedImage}" longdesc="{$myMenuItem.FeedItemURL}" alt="{$myMenuItem.FeedItemTitle}" class="img_object_fit_widget_side" /></a>
							<div class="date">{$myMenuItem.CreatedDate|date_format:"%d"}
							<small>{$myMenuItem.CreatedDate|date_format:"%B"}</small></div>
						</div>
						<!-- Article Details -->
						<div class="blog-article-details">
							<h4>
								<a class="post-title" href="{$myMenuItem.FeedItemURL}" title="{$myMenuItem.FeedItemTitle}">
								{$myMenuItem.FeedItemTitle|wordwrap|truncate:50}</a>
							</h4>
							<h6>
								Written by <a href="{$authorDetails.AuthorURL}" title="Author {$authorDetails.FirstName} {$authorDetails.LastName}">
								{$authorDetails.FirstName} {$authorDetails.LastName}</a>,&nbsp;
								in <a href="{$THEFULLURL}Feed/{$feedDetails.DomainKey}/" title="{$feedDetails.FeedName}">
								{$feedDetails.FeedName}</a>
							</h6>
							<p>{$myMenuItem.FeedItemDesc|strip_tags|wordwrap|substr:0:132}..</p>
							<a href="{$myMenuItem.FeedItemURL}" title="{$myMenuItem.FeedItemTitle}">Read More</a>
						</div><!-- /article details -->
					</div><!-- /article display -->
				</div><!-- /col 4 -->
				{/foreach}

			</div><!-- /row 12 -->
		</div><!-- /article feed container -->

		<!-- Section/Feed Button -->
		<div class="section container">
			<div class="row">
				<div class="col-md-12">
					<p class="text-center">
						<a class="btn btn-lg" href="{$THEFULLURL}Feed/{$sectionLists.5.url}" title="Latest {$sectionLists.5.name}">
						{$sectionLists.5.name}</a>
					</p>
				</div><!-- /col -->
			</div><!-- /row 13 -->
		</div><!-- /article feed display widget -->
		{/if}


		<!--===CAROUSEL PORTFOLIOS SLIDER===-->
		<div class="section owl-carousel portfolios-slider">

			<!-- Item 1 -->
			<div class="item">
				<div class="portfolio-item">
					<div class="portfolio-item-thumbnail">
						<img src="images/portfolio/image-9.jpg" alt="image" />
						<div class="portfolio-item-hover">
							<div class="portfolio-item-description">
								<h4><a href="portfolio-single.html">Old Men on Bench</a></h4>
								<p>Photography</p>
							</div><!-- /portfolio-item-description -->
							<a class="fancybox zoom-action" data-fancybox-group="portfolio" href="images/portfolio/image-9.jpg">+</a>
						</div><!-- /portfolio-item-hover -->
					</div><!-- /portfolio-item-thumbnail -->
				</div><!-- /portfolio-item -->
			</div>

			<!-- Item 2 -->
			<div class="item">
				<div class="portfolio-item">
					<div class="portfolio-item-thumbnail">
						<img src="images/portfolio/image-10.jpg" alt="image" />
						<div class="portfolio-item-hover">
							<div class="portfolio-item-description">
								<h4><a href="portfolio-single.html">Travel Magazine</a></h4>
								<p>Advertising</p>
							</div><!-- /portfolio-item-description -->
							<a class="fancybox zoom-action" data-fancybox-group="portfolio" href="images/portfolio/image-10.jpg">+</a>
						</div><!-- /portfolio-item-hover -->
					</div><!-- /portfolio-item-thumbnail -->
				</div><!-- /portfolio-item -->
			</div>

			<!-- Item 3 -->
			<div class="item">
				<div class="portfolio-item">
					<div class="portfolio-item-thumbnail">
						<img src="images/portfolio/image-11.jpg" alt="image" />
						<div class="portfolio-item-hover">
							<div class="portfolio-item-description">
								<h4><a href="portfolio-single.html">A View Over the Bridge</a></h4>
								<p>Photography</p>
							</div><!-- /portfolio-item-description -->
							<a class="fancybox zoom-action" data-fancybox-group="portfolio" href="images/portfolio/image-11.jpg">+</a>
						</div><!-- /portfolio-item-hover -->
					</div><!-- /portfolio-item-thumbnail -->
				</div><!-- /portfolio-item -->
			</div>

			<!-- Item 4 -->
			<div class="item">
				<div class="portfolio-item">
					<div class="portfolio-item-thumbnail">
						<img src="images/portfolio/image-12.jpg" alt="image" />
						<div class="portfolio-item-hover">
							<div class="portfolio-item-description">
								<h4><a href="portfolio-single.html">Open Book</a></h4>
								<p>Web Design</p>
							</div><!-- /portfolio-item-description -->
							<a class="fancybox zoom-action" data-fancybox-group="portfolio" href="images/portfolio/image-12.jpg">+</a>
						</div><!-- /portfolio-item-hover -->
					</div><!-- /portfolio-item-thumbnail -->
				</div><!-- /portfolio-item -->
			</div>

			<!-- Item 5 -->
			<div class="item">
				<div class="portfolio-item">
					<div class="portfolio-item-thumbnail">
						<img src="images/portfolio/image-13.jpg" alt="image" />
						<div class="portfolio-item-hover">
							<div class="portfolio-item-description">
								<h4><a href="portfolio-single.html">Golden Gate</a></h4>
								<p>Photography</p>
							</div><!-- /portfolio-item-description -->
							<a class="fancybox zoom-action" data-fancybox-group="portfolio" href="images/portfolio/image-13.jpg">+</a>
						</div><!-- /portfolio-item-hover -->
					</div><!-- /portfolio-item-thumbnail -->
				</div><!-- /portfolio-item -->
			</div>

			<!-- Item 6 -->
			<div class="item">
				<div class="portfolio-item">
					<div class="portfolio-item-thumbnail">
						<img src="images/portfolio/image-14.jpg" alt="image" />
						<div class="portfolio-item-hover">
							<div class="portfolio-item-description">
								<h4><a href="portfolio-single.html">Book Covers</a></h4>
								<p>Logo</p>
							</div><!-- /portfolio-item-description -->
							<a class="fancybox zoom-action" data-fancybox-group="portfolio" href="images/portfolio/image-14.jpg">+</a>
						</div><!-- /portfolio-item-hover -->
					</div><!-- /portfolio-item-thumbnail -->
				</div><!-- /portfolio-item -->
			</div>

			<!-- Item 7 -->
			<div class="item">
				<div class="portfolio-item">
					<div class="portfolio-item-thumbnail">
						<img src="images/portfolio/image-15.jpg" alt="image" />
						<div class="portfolio-item-hover">
							<div class="portfolio-item-description">
								<h4><a href="portfolio-single.html">Statue of Liberty</a></h4>
								<p>Photography</p>
							</div><!-- /portfolio-item-description -->
							<a class="fancybox zoom-action" data-fancybox-group="portfolio" href="images/portfolio/image-15.jpg">+</a>
						</div><!-- /portfolio-item-hover -->
					</div><!-- /portfolio-item-thumbnail -->
				</div><!-- /portfolio-item -->
			</div>

			<!-- Item 8 -->
			<div class="item">
				<div class="portfolio-item">
					<div class="portfolio-item-thumbnail">
						<img src="images/portfolio/image-16.jpg" alt="image" />
						<div class="portfolio-item-hover">
							<div class="portfolio-item-description">
								<h4><a href="portfolio-single.html">Product Photography</a></h4>
								<p>Advertising</p>
							</div><!-- portfolio-item-description -->
							<a class="fancybox zoom-action" data-fancybox-group="portfolio" href="images/portfolio/image-16.jpg">+</a>
						</div><!-- portfolio-item-hover -->
					</div><!-- portfolio-item-thumbnail -->
				</div><!-- portfolio-item -->
			</div><!-- item -->
		</div><!-- portfolios-slider -->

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