<?php /* Smarty version Smarty3-RC3, created on 2019-12-12 12:23:26
         compiled from "/var/www/html/canopy/views/templates//custom/front/view_side_all_cta_widget.tpl" */ ?>
<?php /*%%SmartyHeaderCode:10102337825df293ae39e1b9-26571950%%*/if(!defined('SMARTY_DIR')) exit('no direct access allowed');
$_smarty_tpl->decodeProperties(array (
  'file_dependency' => 
  array (
    '6c667ae15c4839a2b638afc1815eb6c96f5319b8' => 
    array (
      0 => '/var/www/html/canopy/views/templates//custom/front/view_side_all_cta_widget.tpl',
      1 => 1576178601,
    ),
  ),
  'nocache_hash' => '10102337825df293ae39e1b9-26571950',
  'function' => 
  array (
  ),
  'has_nocache_code' => false,
)); /*/%%SmartyHeaderCode%%*/?>
<?php if (!is_callable('smarty_modifier_default')) include '/var/www/html/canopy/views/libs/plugins/modifier.default.php';
if (!is_callable('smarty_modifier_strip')) include '/var/www/html/canopy/views/libs/plugins/modifier.strip.php';
if (!is_callable('smarty_modifier_truncate')) include '/var/www/html/canopy/views/libs/plugins/modifier.truncate.php';
?>
<style type="text/css">
.sidebar-content .card.card-lg{margin-bottom:1.5rem}
@media (min-width:768px) and (max-width:991.98px) {
.sidebar-content .date{left:-.1rem;bottom:-.1rem}
.sidebar-content .card.card-lg .card-title{font-size:calc(var(--heading_font_size) - 14px)}
.sidebar-content .card.card-lg .card-text{font-size:calc(var(--body_font_size) - 2px)}
}
@media (min-width:992px) {
.sidebar-content .card.card-lg .card-title{font-size:calc(var(--heading_font_size) - 13px)}
.sidebar-content .card.card-lg .card-text{font-size:calc(var(--body_font_size) - 1px)}
}
.sidebar-content .sidebar-cta .card{background-color:var(--light)}
.sidebar-content .sidebar-cta .social:not(:hover) .btn{border-color:var(--light)}
.sidebar-content .sidebar-cta .social>.btn:nth-child(6){display:none}
@media (min-width:992px) {
.sidebar-content .sidebar-cta .social .btn{padding:1rem 1.2rem}
.sidebar-content .sidebar-cta .social .btn[class*="facebook"]:hover{border-color:var(--facebook)}
.sidebar-content .sidebar-cta .social .btn[class*="twitter"]:hover{border-color:var(--twitter)}
.sidebar-content .sidebar-cta .social .btn[class*="instagram"]:hover{border-color:var(--light_s3)}
.sidebar-content .sidebar-cta .social .btn[class*="youtube"]:hover{border-color:var(--youtube)}
.sidebar-content .sidebar-cta .social .btn[class*="pinterest"]:hover{border-color:var(--pinterest)}
.sidebar-content .sidebar-cta .social .btn[class*="linkedin"]:hover{border-color:var(--linkedin)}
.sidebar-content .sidebar-cta .social .btn:hover i{color:var(--white)}
}
</style>


	<!-- Sidebar cta widget -->
	<div class="sidebar-content">
		<div class="sidebar-cta">
			<div class="flex-column">
				<?php  $_smarty_tpl->tpl_vars['ctaWidget'] = new Smarty_Variable;
 $_from = array_slice($_smarty_tpl->getVariable('sectionLists')->value[3]['articleList'],0,1); if (!is_array($_from) && !is_object($_from)) { settype($_from, 'array');}
if (count($_from) > 0){
    foreach ($_from as $_smarty_tpl->tpl_vars['ctaWidget']->key => $_smarty_tpl->tpl_vars['ctaWidget']->value){
?>
				<?php if ($_smarty_tpl->tpl_vars['ctaWidget']->value['SearchListingID']==1){?>
				<div class="card card-lg">
					<div class="row gutters-0">
						<div class="col-12 col-md-6 col-lg-12">
							<a class="position-relative d-block" href="<?php echo $_smarty_tpl->tpl_vars['ctaWidget']->value['ListingURL'];?>
" name="<?php echo $_smarty_tpl->tpl_vars['ctaWidget']->value['ListingTitle'];?>
">
								<img class="lazyload cover cover-p-ct card-img-top h-350px h-lg-275px" src="<?php ob_start();?><?php echo $_smarty_tpl->getVariable('ImgPlaceholderThumb')->value;?>
<?php $_tmp1=ob_get_clean();?><?php echo smarty_modifier_default($_smarty_tpl->tpl_vars['ctaWidget']->value['FeedThumb'],$_tmp1);?>
" data-src="<?php ob_start();?><?php echo $_smarty_tpl->getVariable('ImgPlaceholder')->value;?>
<?php $_tmp2=ob_get_clean();?><?php echo smarty_modifier_default($_smarty_tpl->tpl_vars['ctaWidget']->value['FeedImage'],$_tmp2);?>
" alt="<?php echo $_smarty_tpl->tpl_vars['ctaWidget']->value['ListingTitle'];?>
" />
							</a>
						</div><!-- /.col -->
						<div class="col-12 col-md-6 col-lg-12">
							<div class="card-body pb-30 pb-md-10 pb-lg-30 text-center">
								<?php if ($_smarty_tpl->tpl_vars['ctaWidget']->value['Summary']!=''){?>
								<p class="card-text mb-10 italic font-19 font-md-17"><?php echo smarty_modifier_truncate(smarty_modifier_strip($_smarty_tpl->tpl_vars['ctaWidget']->value['Summary']),92);?>
</p>
								<?php }?>
								<?php if ($_smarty_tpl->tpl_vars['ctaWidget']->value['Misc1']!=''){?>
								<p class="card-text mb-10 font-heading font-17 font-md-16"><?php echo smarty_modifier_truncate(smarty_modifier_strip($_smarty_tpl->tpl_vars['ctaWidget']->value['Misc1']),62);?>
</p>
								<?php }?>
								<?php if ($_smarty_tpl->tpl_vars['ctaWidget']->value['Misc2']!=''){?>
								<p class="card-text mb-10 font-heading font-17 font-md-16"><?php echo smarty_modifier_truncate(smarty_modifier_strip($_smarty_tpl->tpl_vars['ctaWidget']->value['Misc2']),62);?>
</p>
								<?php }?>
								<p class="card-text mt-30 mb-0 mt-md-0 mt-lg-30">
									<a class="btn btn-primary font-15 font-md-14" name="<?php echo $_smarty_tpl->tpl_vars['ctaWidget']->value['ListingTitle'];?>
" href="<?php if ($_smarty_tpl->tpl_vars['ctaWidget']->value['FreePhone']==1){?>
										tel:<?php ob_start();?><?php echo $_smarty_tpl->getVariable('CompanyPhoneLink')->value;?>
<?php $_tmp3=ob_get_clean();?><?php echo smarty_modifier_default($_smarty_tpl->tpl_vars['ctaWidget']->value['CompanyPhone'],$_tmp3);?>
<?php }else{ ?><?php echo $_smarty_tpl->tpl_vars['ctaWidget']->value['ListingURL'];?>
<?php }?>">
										<?php echo $_smarty_tpl->tpl_vars['ctaWidget']->value['ListingContent'];?>

									</a>
								</p>
								<?php if ($_smarty_tpl->tpl_vars['ctaWidget']->value['FreePhone']==0){?>
								<p class="card-text mt-15 mb-0">
									Or call us at <a href="tel:<?php ob_start();?><?php echo $_smarty_tpl->getVariable('CompanyPhoneLink')->value;?>
<?php $_tmp4=ob_get_clean();?><?php echo smarty_modifier_default($_smarty_tpl->tpl_vars['ctaWidget']->value['CompanyPhone'],$_tmp4);?>
" name="Phone call link"> <?php ob_start();?><?php echo $_smarty_tpl->getVariable('CompanyPhone')->value;?>
<?php $_tmp5=ob_get_clean();?><?php echo smarty_modifier_default($_smarty_tpl->tpl_vars['ctaWidget']->value['CompanyPhone'],$_tmp5);?>
</a>
								</p>
								<?php }?>

								<!-- social icons -->
								<?php if (($_smarty_tpl->tpl_vars['ctaWidget']->value['FBURL']!='')||$_smarty_tpl->tpl_vars['ctaWidget']->value['TWURL']!=''||$_smarty_tpl->tpl_vars['ctaWidget']->value['IGURL']!=''||$_smarty_tpl->tpl_vars['ctaWidget']->value['YTURL']!=''||$_smarty_tpl->tpl_vars['ctaWidget']->value['PinterestURL']!=''||$_smarty_tpl->tpl_vars['ctaWidget']->value['LIURL']!=''){?>
								<div class="btn-group social mt-10" aria-label="social media icons" role="group">
									<?php if ($_smarty_tpl->tpl_vars['ctaWidget']->value['FBURL']!=''){?>
									<a class="btn bg-facebook-hover" href="<?php echo $_smarty_tpl->tpl_vars['ctaWidget']->value['FBURL'];?>
" name="facebook link" type="button" target="_blank" rel="noopener noreferrer"><i class="fab fa-facebook"></i></a>
									<?php }?>
									<?php if ($_smarty_tpl->tpl_vars['ctaWidget']->value['TWURL']!=''){?>
									<a class="btn bg-twitter-hover" href="<?php echo $_smarty_tpl->tpl_vars['ctaWidget']->value['TWURL'];?>
" name="twitter link" type="button" target="_blank" rel="noopener noreferrer"><i class="fab fa-twitter"></i></a>
									<?php }?>
									<?php if ($_smarty_tpl->tpl_vars['ctaWidget']->value['IGURL']!=''){?>
									<a class="btn bg-instagram-gradient-hover" href="<?php echo $_smarty_tpl->tpl_vars['ctaWidget']->value['IGURL'];?>
" name="instagram link" type="button" target="_blank" rel="noopener noreferrer"><i class="fab fa-instagram"></i></a>
									<?php }?>
									<?php if ($_smarty_tpl->tpl_vars['ctaWidget']->value['YTURL']!=''){?>
									<a class="btn bg-youtube-hover" href="<?php echo $_smarty_tpl->tpl_vars['ctaWidget']->value['YTURL'];?>
" name="youtube link" type="button" target="_blank" rel="noopener noreferrer"><i class="fab fa-youtube"></i></a>
									<?php }?>
									<?php if ($_smarty_tpl->tpl_vars['ctaWidget']->value['PinterestURL']!=''){?>
									<a class="btn bg-pinterest-hover" href="<?php echo $_smarty_tpl->tpl_vars['ctaWidget']->value['PinterestURL'];?>
" name="pinterest link" type="button" target="_blank" rel="noopener noreferrer"><i class="fab fa-pinterest"></i></a>
									<?php }?>
									<?php if ($_smarty_tpl->tpl_vars['ctaWidget']->value['LIURL']!=''){?>
									<a class="btn bg-linkedin-hover" href="<?php echo $_smarty_tpl->tpl_vars['ctaWidget']->value['LIURL'];?>
" name="linkedin link" type="button" target="_blank" rel="noopener noreferrer"><i class="fab fa-linkedin-in"></i></a>
									<?php }?>
								</div><!-- /.btn-group.social -->
								<?php }?>

							</div><!-- /.card-body -->
						</div><!-- /.col -->
					</div><!-- /.row -->
				</div><!-- /.card.card-lg -->
				<?php }?>
				<?php }} ?>
			</div><!-- /.card-deck -->
		</div><!-- /.sidebar-cta -->
	</div><!-- /.sidebar-content -->