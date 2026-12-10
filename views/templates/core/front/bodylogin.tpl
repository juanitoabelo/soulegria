{include file="custom/front/headerlogin.tpl"}
{strip}

			<!-- Login wrapper -->
			<div class="login-wrapper">
				<div class="row no-gutters align-items-center">

					<div class="col-12">
						<div class="login-body rounded">
							<div class="login-wrap rounded">
								<a class="login-brand" href="/" title="Go to home page">
									<img src="{$BannerLogoColor}" alt="{$CompanyLogoAlt}" />
								</a>

								<h3 class="login-heading">
									<span class="d-block text-uppercase">Sign in</span>
									<span class="d-block admin text-uppercase">To {$OurCompanyPlatform} Admin</span>
								</h3>
								<div class="login-form">
									<form id="login_form" class="login-form" action="{$THEFULLURL}login/" method="post">
										<div class="form-group position-relative">
											<label class="control-label" for="username">Username</label>
											<input class="form-control" id="username" name="user" type="text" required />
											<i class="fas fa-user"></i>
										</div>
										<div class="form-group position-relative">
											<label class="control-label" for="password">Password</label>
											<input class="form-control" id="password" name="pass" type="password" required />
											<i class="fas fa-lock-alt"></i>
										</div>
										<div class="form-group">
											<button class="btn btn-success btn-block hover-arrow-center" type="submit">Login</button>
										</div>
									</form><!-- /form -->
									
									<p class="forgot mb-0">
										<a class="font-400" href="/recoverpass/" title="Recover your password">Forgot your password?</a>
									</p>
								</div><!-- /.login-form -->

							</div><!-- /.login-wrapper -->
						</div><!-- /.login-body -->

					</div><!-- /.col -->

				</div><!-- /.row -->
			</div><!-- /.login-wrapper -->
{strip}
{include file="custom/front/footerlogin.tpl"}