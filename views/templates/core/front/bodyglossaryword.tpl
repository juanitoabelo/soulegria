{assign var="pagetype" value="Glossary Term - {$wordDetail.GlossaryWord}"}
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
								<a class="text-dark-hover" href="/Glossary/{$wordDetail.GlossaryWord|replace:' ':'-'}/"  name="glossary term: {$wordDetail.GlossaryWord}">Glossary term: {$wordDetail.GlossaryWord}</a>
							</h1>
							<!-- Breadcrumb -->
							<nav aria-label="breadcrumb">
								<ol class="breadcrumb justify-content-center">
									<li class="breadcrumb-item"><a href="/"  name="home page link">Home</a></li>
									<li class="breadcrumb-item"><a href="/Glossary/"  name="glossary page link">Glossary</a></li>
									<li class="breadcrumb-item active" aria-current="page" name="glossary term: {$wordDetail.GlossaryWord}">
										<span class="d-sm-none">{$wordDetail.GlossaryWord|truncate:20:'..':true}</span>
										<span class="d-none d-sm-inline">{$wordDetail.GlossaryWord}</span>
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

							<!-- content from editor -->
							<div class="clearfix">
								<h5 class="glossary-term">{$wordDetail.GlossaryWord}</h5>
								<div class="glossary-def mb-40">
									{$wordDetail.GlossaryDef}
								</div>
								<div class="">
									<p class="">Go back to main <a class="btn-link" href="/Glossary/" title="Glossary page">GLOSSARY</a> page.</p>
								</div>
							</div>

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