{assign var="pagetype" value="Glossary Page"}
{include file="custom/front/header.tpl"}
{strip}

	<!--== Begin {$GlossaryPage} ==-->
  <article class="glossary">
		<div class="container-fluid px-0">

			<!-- Page header -->
			<header class="page-header section section-md-tall flush">
				<div class="container">
					<div class="row justify-content-center">
						<div class="col-12 align-self-center">
							<h1 class="text-center mb-10">
								{if $glossaryLetter neq ''}
								<a class="text-dark-hover" href="/Glossary/{$glossaryLetter}"  name="glossary terms: letter {$glossaryLetter}">Glossary terms: {$glossaryLetter}</a>
								{else}
								<a class="text-dark-hover" href="/Glossary/"  name="glossary terms">Glossary terms</a>
								{/if}
							</h1>
							<!-- Breadcrumb -->
							<nav aria-label="breadcrumb">
								<ol class="breadcrumb justify-content-center">
									<li class="breadcrumb-item"><a href="/"  name="home page link">Home</a></li>
									<li class="breadcrumb-item active" aria-current="page" name="glossary terms">
										{if $glossaryLetter neq ''}
										<span class="">Glossary terms: {$glossaryLetter}</span>
										{else}
										<span class="">Glossary terms</span>
										{/if}
									</li>
								</ol>
							</nav><!-- /.breadcrumb -->
						</div><!-- /.col -->
					</div><!-- /.row -->
				</div><!-- /.container -->
			</header><!-- /.page-header -->

			<!-- Page Content -->
			<div id="page-content" class="container section-tall flush">
				<div class="row">

					<!-- Page content column -->
					<section class="col">
						<div class="page-content">

							<nav>
								<div class="nav nav-pills nav-justified" title="glossary terms navigation" role="tablist">
									<a class="nav-item nav-link active" href="#tab_1" id="tab-1"
									data-toggle="pill" aria-controls="tab 1" aria-selected="true" role="tab">A - C</a>
									<a class="nav-item nav-link" href="#tab_2" id="tab-2"
									data-toggle="pill" aria-controls="tab 2" aria-selected="false" role="tab">D - H</a>
									<a class="nav-item nav-link" href="#tab_3" id="tab-3"
									data-toggle="pill" aria-controls="tab 3" aria-selected="false" role="tab">I - M</a>
									<a class="nav-item nav-link" href="#tab_4" id="tab-4"
									data-toggle="pill" aria-controls="tab 4" aria-selected="false" role="tab">N - R</a>
									<a class="nav-item nav-link" href="#tab_5" id="tab-5"
									data-toggle="pill" aria-controls="tab 5" aria-selected="false" role="tab">S - Z</a>
								</div>
							</nav>

							<!-- Tabbed content (glossary terms) -->
							<div class="tab-content py-40 px-20 pb-lg-0">

								<!-- tab pane -->
								<div class="tab-pane fade show active" id="tab_1" aria-labelledby="tab-1" role="tabpanel">

									<!-- glossary terms list (A - C) -->
									<ul class="row gutters-lg-half">
										{foreach from=$glossaryList item=myGlossary}
											{if ($myGlossary.GlossaryWord|substring:0:1 eq 'A') or
											$myGlossary.GlossaryWord|substring:0:1 eq 'B' or
											$myGlossary.GlossaryWord|substring:0:1 eq 'C'}
											<li class="col-12 col-sm-6 col-md-4">
												<a class="py-5" href="/Glossary/{$myGlossary.GlossaryWord|replace:' ':'-'}/">{$myGlossary.GlossaryWord}</a>
											</li><!-- /.col -->
											{/if}
										{/foreach}
									</ul><!-- /.row -->

								</div><!-- /.tab-pane -->

								<!-- tab pane -->
								<div class="tab-pane fade" id="tab_2" aria-labelledby="tab-2" role="tabpanel">

									<!-- glossary terms list (D - H) -->
									<ul class="row gutters-lg-half">
										{foreach from=$glossaryList item=myGlossary}
											{if ($myGlossary.GlossaryWord|substring:0:1 eq 'D') or
											$myGlossary.GlossaryWord|substring:0:1 eq 'E' or
											$myGlossary.GlossaryWord|substring:0:1 eq 'F' or
											$myGlossary.GlossaryWord|substring:0:1 eq 'G' or
											$myGlossary.GlossaryWord|substring:0:1 eq 'H'}
											<li class="col-12 col-sm-6 col-md-4">
												<a class="py-5" href="/Glossary/{$myGlossary.GlossaryWord|replace:' ':'-'}/">{$myGlossary.GlossaryWord}</a>
											</li><!-- /.col -->
											{/if}
										{/foreach}
									</ul><!-- /.row -->

								</div><!-- /.tab-pane -->

								<!-- tab pane -->
								<div class="tab-pane fade" id="tab_3" aria-labelledby="tab-3" role="tabpanel">

									<!-- glossary terms list (I - M) -->
									<ul class="row gutters-lg-half">
										{foreach from=$glossaryList item=myGlossary}
											{if ($myGlossary.GlossaryWord|substring:0:1 eq 'I') or
											$myGlossary.GlossaryWord|substring:0:1 eq 'J' or
											$myGlossary.GlossaryWord|substring:0:1 eq 'K' or
											$myGlossary.GlossaryWord|substring:0:1 eq 'L' or
											$myGlossary.GlossaryWord|substring:0:1 eq 'M'}
											<li class="col-12 col-sm-6 col-md-4">
												<a class="py-5" href="/Glossary/{$myGlossary.GlossaryWord|replace:' ':'-'}/">{$myGlossary.GlossaryWord}</a>
											</li><!-- /.col -->
											{/if}
										{/foreach}
									</ul><!-- /.row -->

								</div><!-- /.tab-pane -->

								<!-- tab pane -->
								<div class="tab-pane fade" id="tab_4" aria-labelledby="tab-4" role="tabpanel">

									<!-- glossary terms list (N - R) -->
									<ul class="row gutters-lg-half">
										{foreach from=$glossaryList item=myGlossary}
											{if ($myGlossary.GlossaryWord|substring:0:1 eq 'N') or
											$myGlossary.GlossaryWord|substring:0:1 eq 'O' or
											$myGlossary.GlossaryWord|substring:0:1 eq 'P' or
											$myGlossary.GlossaryWord|substring:0:1 eq 'Q' or
											$myGlossary.GlossaryWord|substring:0:1 eq 'R'}
											<li class="col-12 col-sm-6 col-md-4">
												<a class="py-5" href="/Glossary/{$myGlossary.GlossaryWord|replace:' ':'-'}/">{$myGlossary.GlossaryWord}</a>
											</li><!-- /.col -->
											{/if}
										{/foreach}
									</ul><!-- /.row -->

								</div><!-- /.tab-pane -->

								<!-- tab pane -->
								<div class="tab-pane fade" id="tab_5" aria-labelledby="tab-5" role="tabpanel">

									<!-- glossary terms list (S - Z) -->
									<ul class="row gutters-lg-half">
										{foreach from=$glossaryList item=myGlossary}
											{if ($myGlossary.GlossaryWord|substring:0:1 eq 'S') or
											$myGlossary.GlossaryWord|substring:0:1 eq 'T' or
											$myGlossary.GlossaryWord|substring:0:1 eq 'U' or
											$myGlossary.GlossaryWord|substring:0:1 eq 'V' or
											$myGlossary.GlossaryWord|substring:0:1 eq 'W' or
											$myGlossary.GlossaryWord|substring:0:1 eq 'X' or
											$myGlossary.GlossaryWord|substring:0:1 eq 'Y' or
											$myGlossary.GlossaryWord|substring:0:1 eq 'Z'}
											<li class="col-12 col-sm-6 col-md-4">
												<a class="py-5" href="/Glossary/{$myGlossary.GlossaryWord|replace:' ':'-'}/">{$myGlossary.GlossaryWord}</a>
											</li><!-- /.col -->
											{/if}
										{/foreach}
									</ul><!-- /.row -->

								</div><!-- /.tab-pane -->

							</div><!-- /.tab-content -->

						</div><!-- /.page-content -->
					</section><!-- /.col -->

					<!-- Sidebar content column -->
					<aside class="col-auto col-lg-w-300px">
						<div class="">{include file="custom/front/aside/view_side_all_form.tpl"}</div>
					</aside><!-- /.col-auto -->

				</div><!-- /.row -->
			</div><!-- /#page-content.container -->
		</div><!-- /.container-fluid -->
	</article><!-- /.glossary -->
{/strip}
{include file="custom/front/footer.tpl"}