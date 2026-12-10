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

								<h3 class="login-heading">Change My Password</h3>
								<div class="login-form">
									<p class="reset fntsz17">Complete the form below to<br />change your password.</p>
									<form id="loginform2" class="login-form" action="{$THEFULLURL}changepass/" method="post">
										<input type="hidden" name="ui" value="{$ui}" />
										<input type="hidden" name="sp" value="{$sp}" />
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