<?php /* Smarty version Smarty3-RC3, created on 2017-12-27 13:26:50
         compiled from "/var/www/html/canopy/views/templates/bodysignupfirst.tpl" */ ?>
<?php /*%%SmartyHeaderCode:17806598905a44020a3de469-69975436%%*/if(!defined('SMARTY_DIR')) exit('no direct access allowed');
$_smarty_tpl->decodeProperties(array (
  'file_dependency' => 
  array (
    '745fa3a027adc918d0297ab69ab67318fd537bdd' => 
    array (
      0 => '/var/www/html/canopy/views/templates/bodysignupfirst.tpl',
      1 => 1514406273,
    ),
  ),
  'nocache_hash' => '17806598905a44020a3de469-69975436',
  'function' => 
  array (
  ),
  'has_nocache_code' => false,
)); /*/%%SmartyHeaderCode%%*/?>
<?php $_template = new Smarty_Internal_Template("/custom/front/header.tpl", $_smarty_tpl->smarty, $_smarty_tpl, $_smarty_tpl->cache_id, $_smarty_tpl->compile_id, null, null);
 echo $_template->getRenderedTemplate();?><?php $_template->updateParentVariables(0);?><?php unset($_template);?>
<div class="mh-el page-sidebar single-regular">
	<div class="container">		
		<div class="row">
			<div class="col-sm-12">
				<div class="main-content">
					<div class="maha-crumbs"><span itemscope itemtype="http://data-vocabulary.org/Breadcrumb"><a href="/"  itemprop="url"><span itemprop="title">Home</span></a></span> <i class="icon-right-open-mini"></i> <span class="current">Sign Up</span></div><!-- .breadcrumbs -->
					<article id="post-2729" class="main-content single-post-box">
						<div class="text-content">
							<div style='width:100%;min-height:460px;text-align:center;top:20px;position:relative;'>
									
								<div class="fullwhiteboxcontent">
								
									<div style='width:615px;margin:auto;'>
									<h2 style='font-size:20px;'>If you are a Practitioner or a Program in the Behavioral or Mental Health Industries and would like to be listed in the <?php echo $_smarty_tpl->getVariable('CompanyName')->value;?>
 Directory, please follow the easy sign up process.</h2>
									</div><br /> 
								
								
									<div id='step1box' style='position:relative;background-color:#f1efec;width:615px;height:258px;border:1px solid #e5e5e5;border-radius:10px;-moz-border-radius:10px;-webkit-border-radius:10px;margin:auto;'>
										<div style='position:absolute;width:110px;height:110px;top:-1px;left:0px;background-image:url(<?php echo $_smarty_tpl->getVariable('THEFULLURL')->value;?>
img/mn_step1.png);'></div>
										
										
<br />
<div style="font-size: 14pt; color: #254d5f;margin:auto;width:292px;">Enter your name in the box to see <br />if you are already in our database.</div>
								
										<?php if ($_smarty_tpl->getVariable('error')->value!=''){?>
											<h2 style='color:red;'><?php echo $_smarty_tpl->getVariable('error')->value;?>
</h2>
										<?php }?>
	
										
										<div style='position:relative;margin:auto;top:20px;width:400px;text-align:center;'>
										<form id='CompanyForm' name='CompanyForm' onsubmit='return doHelperNoConflict("CompanyForm","SearchListing","ShowResults",1,"",0);'>
											<input type='hidden' id='Action' name='Action' value='signupcheck' />
											<label><b>Name</b> (Enter the name you use for your service):</label><br />
											<input type='text' name='co_name' style='width:300px;' /><br />
											<input type='submit' class='button' value='' style='background:url(<?php echo $_smarty_tpl->getVariable('THEFULLURL')->value;?>
img/mn_check_btn.png);width:101px;height:49px;border:none;' />
										</form>
										</div>
										
										
									</div><br /><br />
									
									<style>
									.becomeamemberbtn {cursor:pointer;border:none;width:216px;height:49px;background-color:transparent;background:none;background-image:url({$THEFULLURL}img/mn_becomeamember_btn.png);background-position:-0px -0px;}
									.becomeamemberbtn:hover {background-position:-0px -67px;}
									.becomeamemberbtn:active {background-position:-0px -134px;}
									.getstartedbtn {cursor:pointer;border:none;width:143px;height:49px;background-color:transparent;background:none;background-image:url({$THEFULLURL}img/mn_getstarted_btn.png);background-position:-0px -0px;}
									.getstartedbtn:hover {background-position:-170px -0px;}
									.getstartedbtn:active {background-position:-340px -0px;width:141px;}
									.selectbtn {cursor:pointer;border:none;width:105px;height:48px;background-image:url({$THEFULLURL}img/mn_select.png);background-color: #ffffff;background-position:-0px -0px;}
									.selectbtn:hover {background-position:-113px -0px;}
									.selectbtn:active {background-position:-226px -0px;width:100px;}
									
									.placeorderbtn {cursor:pointer;border:none;width:145px;height:48px;background-image:url({$THEFULLURL}img/mn_placeorder.png);background-color: #ffffff;background-position:-0px -0px;}
									.placeorderbtn:hover {background-position:-160px -0px;}
									.placeorderbtn:active {background-position:-320px -0px;width:143px;}
									
									.continuebtn {cursor:pointer;border:none;width:125px;height:48px;background-image:url({$THEFULLURL}img/mn_continue.png);background-color: #ffffff;background-position:-0px -0px;}
									.continuebtn:hover {background-position:-130px -0px;}
									.continuebtn:active {background-position:-266px -0px;width:110px;}
									</style>
									
									
									<div id='ShowResults' >
										
										
									</div><br />
									<div style='clear:both;'></div>
									
								</div>	
							</div>
						</div>
					</article> 					
				</div>
			</div>
		</div>
	</div>
</div>
<?php $_template = new Smarty_Internal_Template("/custom/front/footer.tpl", $_smarty_tpl->smarty, $_smarty_tpl, $_smarty_tpl->cache_id, $_smarty_tpl->compile_id, null, null);
 echo $_template->getRenderedTemplate();?><?php $_template->updateParentVariables(0);?><?php unset($_template);?>