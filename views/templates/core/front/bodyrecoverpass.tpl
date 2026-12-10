{include file="/custom/front/headerlogin.tpl"}
{strip}

			<!-- Recover Password -->
			<div id="recover_pass" class="login-wrapper">
				<div class="row no-gutters align-items-center">

					<div class="col-12">
						<div class="login-body rounded">
							<div class="login-wrap rounded">
								<a class="login-brand" href="/" title="Go to home page">
									<img src="{$BannerLogoColor}" alt="{$CompanyLogoAlt}" />
								</a>

								<h3 class="login-heading">Reset My Password</h3>
								<div class="login-form">
									<p class="reset">Complete the form below to receive an email to verify the reset of your password.</p>
									<p class="reset">Once you receive the email, follow the instructions provided. Thank you!</p>
									<form id="loginform2" class="login-form" action="{$THEFULLURL}recoverpass/" method="post">
										{$viewstuff}
									</form>
								</div><!-- /.login-form -->

							</div><!-- /.login-wrapper -->
						</div><!-- /.login-body -->

					</div><!-- /.col -->

				</div><!-- /.row -->
			</div><!-- /#recover_pass.login-wrapper -->
{strip}
{include file="/custom/front/footerlogin.tpl"}