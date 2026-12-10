<?php /* Smarty version Smarty3-RC3, created on 2019-07-27 14:17:08
         compiled from "/var/www/html/canopy/views/templates//custom/front/viewsidebardisplaywidget_ctacontact.tpl" */ ?>
<?php /*%%SmartyHeaderCode:18000192835c36212345c642-04339702%%*/if(!defined('SMARTY_DIR')) exit('no direct access allowed');
$_smarty_tpl->decodeProperties(array (
  'file_dependency' => 
  array (
    '575240cd6537a99ef6a2079559e315be5f828b70' => 
    array (
      0 => '/var/www/html/canopy/views/templates//custom/front/viewsidebardisplaywidget_ctacontact.tpl',
      1 => 1554925899,
    ),
  ),
  'nocache_hash' => '18000192835c36212345c642-04339702',
  'function' => 
  array (
  ),
  'has_nocache_code' => false,
)); /*/%%SmartyHeaderCode%%*/?>

<style type="text/css">
  .cta_sidebar{width:100%;height:auto;margin:0 auto 50px}
  .cta_sidebar a,.cta_page.two p a{color:#fff}
  .cta_sidebar p{text-align:center;margin:0 0 15px}
  .cta_sidebar p span{font-weight:600}
  .cta_sidebar a{display:block;width:90%;font-size:16px;font-weight:600;text-align:center;margin:20px auto 10px;padding:8px 12px}
  .cta_sidebar.one{padding:30px 24px}
  .cta_sidebar.one p:first-of-type,
  .cta_sidebar.one p:nth-of-type(2){font-size:17px;font-weight:500}
  .cta_sidebar.one p:nth-of-type(2)::after{display:block;width:65%;border-top:2px solid #fff;margin:20px auto 0;content:''}
  .cta_sidebar.one p:last-of-type{font-size:15px;font-weight:400}
  .cta_sidebar.one img{display:block;width:175px;margin:15px auto 20px}
  .cta_sidebar.one a:hover{color:#fff;background-color:#333}
  .cta_sidebar.two{padding:0 0 25px}
  .cta_sidebar.two img{display:block;width:100%;margin:0 0 15px}
  .cta_sidebar.two .text_wrap{padding:0 20px}
  .cta_sidebar.two p{margin:0 auto 20px}
  .cta_sidebar.two p:first-of-type{font-size:19px;font-weight:500}
  .cta_sidebar.two p:nth-of-type(2){font-size:18px;font-weight:600;margin:0 auto 10px}
  .cta_sidebar.two p:last-of-type{font-size:17px;font-weight:600}
  .cta_sidebar.two a{width:75%;border:1px solid;margin:25px auto 5px}
  .cta_sidebar.two a:hover{color:#333;background-color:#fff;border-color:#333}
  .cta_page{width:100%;height:100px;margin:35px auto 40px;padding:15px 25px}
  .cta_page img{display:block;width:auto;height:70px;float:left;margin-right:30px}
  .cta_page p{font-size:18px;font-weight:500;text-align:left;line-height:1.7;margin:0;padding:4px 0}
  .cta_page p a{font-weight:600;color:#333}

  @media (max-width: 1199px) and (min-width: 992px) {
    .cta_sidebar.two p:first-of-type{font-size:18px}
    .cta_sidebar.two p:nth-of-type(2){font-size:17px}
    .cta_sidebar.two p:last-of-type{font-size:16px}
  }
  @media (max-width: 991px) {
    .cta_sidebar p,
    .cta_sidebar.one p:first-of-type,
    .cta_sidebar.one p:nth-of-type(2){font-size:18px;text-align:center;margin:0 auto 15px}
    .cta_sidebar.one p:last-of-type{font-size:16px}
    .cta_sidebar.one img{width:40%;height:auto;margin:25px auto}
    .cta_sidebar.two img{width:100%;object-fit:cover;object-position:50% 50%;margin:0 auto 20px}
    .cta_sidebar a,.cta_sidebar.two a{width:50%;padding:10px 12px}
  }
  @media (max-width: 991px) and (min-width: 768px) {
    .cta_sidebar.two img{height:420px}
    .cta_page{height:115px}
    .cta_page img{height:80px;margin:2px 30px 2px 0}
    .cta_page p{padding:10px 0}
  }
  @media (max-width: 767px) {
    .cta_page{height:auto}
  }
  @media (max-width: 767px) and (min-width: 640px) {
    .cta_sidebar.two img{height:360px}
    .cta_page img{height:80px}
    .cta_page p{font-size:17px;padding:10px 0}
  }
  @media (max-width: 639px) and (min-width: 560px) {
    .cta_sidebar.two img{height:320px}
    .cta_page img{height:84px;margin:8px 25px 8px 0}
    .cta_page p{font-size:17px;line-height:1.6;padding:8px 0}
  }
  @media (max-width: 559px) and (min-width: 480px) {
    .cta_sidebar.two img{height:280px}
    .cta_page img{height:80px;margin:3px 25px 3px 0}
    .cta_page p{font-size:15px;line-height:1.6;padding:8px 0}
  }
  @media (max-width: 479px) {
    .cta_sidebar p,
    .cta_sidebar.one p:first-of-type,
    .cta_sidebar.one p:nth-of-type(2),
    .cta_sidebar.two p:first-of-type,
    .cta_sidebar.two p:nth-of-type(2){font-size:17px}
    .cta_sidebar.one p:last-of-type,
    .cta_sidebar.two p:last-of-type{font-size:15px}
    .cta_sidebar.two img{height:240px}
    .cta_sidebar.one img,
    .cta_sidebar a,
    .cta_sidebar.two a,
    .cta_page img{width:55%}
    .cta_page img{height:auto;float:none;margin:0 auto 10px}
    .cta_page p{font-size:16px;text-align:center;line-height:1.6;padding:0}
  }
</style>

<?php if ($_smarty_tpl->getVariable('showStates')->value==true){?>
  <?php if ((!(1 & $_smarty_tpl->getVariable('catID')->value))&&!(1 & $_smarty_tpl->getVariable('regionID')->value)){?>
    <div class="cta_sidebar one bg-primary animated fadeInUp delay_5ms">
      <p class="clr-wht">Begin statement of emotion..</p>
      <p class="clr-wht">End statement of emotion.</p>
      <p class="clr-wht">Call-to-Action statement, use span for <span>emphasis</span>. Call <?php echo $_smarty_tpl->getVariable('CompanyName')->value;?>
 <span>today</span>!</p>
      <!-- for this image, 720w x 430h dimensions is best -->
      <img src="<?php echo $_smarty_tpl->getVariable('CompanyBoxWhiteSVG')->value;?>
" alt="<?php echo $_smarty_tpl->getVariable('CompanyName')->value;?>
 logo" />
      <a class="rf_btn light_primary bdr1-dgry" href="ctaURL" title="ctaTitle">CallToAction</a>
    </div>
  <?php }else{ ?>
    <div class="cta_sidebar two bg-secondary animated fadeInUp delay_5ms">
      <!-- for this image, 720w x 480h dimensions is best -->
      <img src="/img/cta_sidebar_two_image.jpg" alt="imageAlt" />
      <div class="text_wrap">
        <p>Begin statement of emotion..</p>
        <p>Call-to-Action statement #1</p>
        <p>Call-to-Action statement #2</p>
      </div>
      <a class="rf_btn dark_light bdr-secondary" href="ctaURL" title="ctaTitle">CallToAction</a>
    </div>
  <?php }?>
<?php }?>

<?php if ($_smarty_tpl->getVariable('showCities')->value==true){?>
  <?php if ((!(1 & $_smarty_tpl->getVariable('catID')->value))&&(1 & $_smarty_tpl->getVariable('regionID')->value)){?>
    <div class="cta_sidebar two bg-secondary animated fadeInUp delay_5ms">
      <!-- for this image, 720w x 480h dimensions is best -->
      <img src="/img/cta_sidebar_two_image.jpg" alt="imageAlt" />
      <div class="text_wrap">
        <p>Begin statement of emotion..</p>
        <p>Call-to-Action statement #1</p>
        <p>Call-to-Action statement #2</p>
      </div>
      <a class="rf_btn dark_light bdr-secondary" href="ctaURL" title="ctaTitle">CallToAction</a>
    </div>
  <?php }else{ ?>
    <div class="cta_sidebar one bg-primary animated fadeInUp delay_5ms">
      <p class="clr-wht">Begin statement of emotion..</p>
      <p class="clr-wht">End statement of emotion.</p>
      <p class="clr-wht">Call-to-Action statement, use span for <span>emphasis</span>. Call <?php echo $_smarty_tpl->getVariable('CompanyName')->value;?>
 <span>today</span>!</p>
      <!-- for this image, 720w x 430h dimensions is best -->
      <img src="<?php echo $_smarty_tpl->getVariable('CompanyBoxWhiteSVG')->value;?>
" alt="<?php echo $_smarty_tpl->getVariable('CompanyName')->value;?>
 logo" />
      <a class="rf_btn light_primary bdr1-dgry" href="ctaURL" title="ctaTitle">CallToAction</a>
    </div>
  <?php }?>
<?php }?>

<?php if ($_smarty_tpl->getVariable('showCities')->value==false){?>
  <?php if ($_smarty_tpl->getVariable('showStates')->value==false){?>
    <?php if (((1 & $_smarty_tpl->getVariable('catID')->value))&&!(1 & $_smarty_tpl->getVariable('regionID')->value)){?>
      <div class="cta_sidebar one bg-primary animated fadeInUp delay_5ms">
        <p class="clr-wht">Begin statement of emotion..</p>
        <p class="clr-wht">End statement of emotion.</p>
        <p class="clr-wht">Call-to-Action statement, use span for <span>emphasis</span>. Call <?php echo $_smarty_tpl->getVariable('CompanyName')->value;?>
 <span>today</span>!</p>
        <!-- for this image, 720w x 430h dimensions is best -->
        <img src="<?php echo $_smarty_tpl->getVariable('CompanyBoxWhiteSVG')->value;?>
" alt="<?php echo $_smarty_tpl->getVariable('CompanyName')->value;?>
 logo" />
        <a class="rf_btn light_primary bdr1-dgry" href="ctaURL" title="ctaTitle">CallToAction</a>
      </div>
    <?php }else{ ?>
      <div class="cta_sidebar two bg-secondary animated fadeInUp delay_5ms">
        <!-- for this image, 720w x 480h dimensions is best -->
        <img src="/img/cta_sidebar_two_image.jpg" alt="imageAlt" />
        <div class="text_wrap">
          <p>Begin statement of emotion..</p>
          <p>Call-to-Action statement #1</p>
          <p>Call-to-Action statement #2</p>
        </div>
        <a class="rf_btn dark_light bdr-secondary" href="ctaURL" title="ctaTitle">CallToAction</a>
      </div>
    <?php }?>
  <?php }?>
<?php }?>