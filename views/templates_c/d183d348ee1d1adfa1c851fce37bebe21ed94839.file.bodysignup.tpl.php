<?php /* Smarty version Smarty3-RC3, created on 2017-12-27 13:34:49
         compiled from "/var/www/html/canopy/views/templates/bodysignup.tpl" */ ?>
<?php /*%%SmartyHeaderCode:4488382815a4403e9d22fd2-16098595%%*/if(!defined('SMARTY_DIR')) exit('no direct access allowed');
$_smarty_tpl->decodeProperties(array (
  'file_dependency' => 
  array (
    'd183d348ee1d1adfa1c851fce37bebe21ed94839' => 
    array (
      0 => '/var/www/html/canopy/views/templates/bodysignup.tpl',
      1 => 1514406145,
    ),
  ),
  'nocache_hash' => '4488382815a4403e9d22fd2-16098595',
  'function' => 
  array (
  ),
  'has_nocache_code' => false,
)); /*/%%SmartyHeaderCode%%*/?>
<?php $_template = new Smarty_Internal_Template("headersignup.tpl", $_smarty_tpl->smarty, $_smarty_tpl, $_smarty_tpl->cache_id, $_smarty_tpl->compile_id, null, null);
 echo $_template->getRenderedTemplate();?><?php $_template->updateParentVariables(0);?><?php unset($_template);?>


<style>
.form-group{margin-bottom:15px}
label{display:inline-block;margin-bottom:5px;font-weight:700}
.container-full{width:100%}
.info-box{padding:15px;border:2px solid #00AEEF;border-radius:5px;overflow:auto}
.info-box h3{margin-top:0}
.border-gray{border:2px solid #777;border-radius:5px}
.bg-light-triangles{background:url(images/signup/bg-trianglify-background-blue.svg) no-repeat;background-size:cover}
.bg-white{background-color:#fff}
</style>




<div class="container-full bg-white" id="marketingbody">
	<div class="container" id="about">
		<div class="row">
			<div class="col-sm-6 col-md-7 col-md-offset-1">
				<h1 class="text-center" style='font-family: "Helvetica Neue Light","Helvetica Neue",Helvetica,Arial,sans-serif;
font-weight: 200;font-size: 46px;margin-top:125px !important;'>The <strong>#1</strong> Choice of Mental and Behavioral Health Professionals</h1>
				
			</div>
			<div class="col-sm-6 col-md-3 hidden-xs">
				<img class="img-responsive" title="Professionals" alt="Demo Video" style="margin-top:20px;" src="/images/signup/professional.jpg">
			</div>
		</div>
	</div>

	<div class='container'>
	<div class="row">
	<div class="col-sm-10 col-sm-offset-1">
	<div class=" border-gray" id="signup-box" style="padding-right:15px;padding-left:15px;">
		<div class="row">
			<div class="col-sm-6">
				<h3 style="font-size:26px;font-family: 'HelveticaNeue-Light',sans-serif;">Sign Up and Get Listed Today!</h3>
				<form autocomplete="on" enctype="multipart/form-data" name="prof_register" method="post" action="/Signup/">
				<div class="form-group">
					<label style="font-family: 'HelveticaNeue-Light',sans-serif;">Email</label>
					<input class="form-control" name="EmailAddress" id="email_addr" type="email" value=''>
				</div>
				<div class="form-group">
					<label style="font-family: 'HelveticaNeue-Light',sans-serif;">Password</label>
					<input class="form-control" name="pass" id="password" type="password" value="">
				</div>
				<div class="form-group">
					<label style="font-family: 'HelveticaNeue-Light',sans-serif;">Confirm Password</label><span id="password1_hint">&nbsp;</span>
					<input class="form-control" name="password1" id="password1" type="password" value=''>
				</div>
				<div class="form-group">
					<label style="font-family: 'HelveticaNeue-Light',sans-serif;">Therapist Type</label>
					<select class="form-control" name="CategoryID">
						<option value='379'>Academic Program for Troubled Teens & Young Adults</option>
						<option value='409'>ADD & ADHD School for Troubled Teens</option>
						<option value='423'>Addiction Healing Center for Adults</option>
						<option value='254'>Addiction Treatment Program</option>
						<option value='397'>Aftercare Recovery Program</option>
						<option value='361'>All Boys Boarding School</option>
						<option value='364'>All Girls Boarding School</option>
						<option value='410'>Autism, Aspergers, & Autistic Spectrum School</option>
						<option value='274'>Behavior Modification Program</option>
						<option value='358'>Boarding School</option>
						<option value='251'>Chemical Dependency Counselor</option>
						<option value='250'>Counseling Center</option>
						<option value='403'>Drug Detox Program</option>
						<option value='394'>Drug Rehab Program</option>
						<option value='247'>Eating Disorder Program</option>
						<option value='242'>Family Law Practice</option>
						<option value='241'>Family Medical Practice</option>
						<option value='385'>Gap Year Program</option>
						<option value='239'>Group Home</option>
						<option value='262'>Homeschool Curriculum Provider</option>
						<option value='404'>Inpatient Treatment Program</option>
						<option value='253'>Intense Outpatient Program</option>
						<option value='276'>Military Boarding School</option>
						<option value='412'>Online Life Coaching</option>
						<option value='411'>Online Therapy</option>
						<option value='263'>Online Virtual High Schools</option>
						<option value='240'>Pediatric Medical Practice</option>
						<option value='402'>Psychiatric Treatment Program</option>
						<option value='391'>Psychiatrist</option>
						<option value='389'>Psychologist</option>
						<option value='367'>Residential Treatment Center</option>
						<option value='401'>Sober Coach</option>
						<option value='396'>Sober Living Home</option>
						<option value='252'>Substance Abuse Treatment Center</option>
						<option value='405'>Summer Camp</option>
						<option value='260'>Therapeutic Boarding School</option>
						<option value='249'>Therapeutic Practice</option>
						<option SELECTED value='413'>Therapist</option>
						<option value='275'>Wilderness Therapy Program</option>
					</select>
				</div>
				<div class="form-group">
	      	<input class="btn btn-block btn-lg btn-warning" type="submit" value="Continue">
	      </div>	                     
	      </form>
	    </div>
	    <div class="col-sm-6">
				<h2 style='font-family: "Helvetica Neue Light","Helvetica Neue",Helvetica,Arial,sans-serif;
font-weight: 200;font-size: 26px;'>Why Do Leading Professionals Join <?php echo $_smarty_tpl->getVariable('CompanyName')->value;?>
?</h2>	
				<ul style="font-size: 12pt;font-family: 'HelveticaNeue-Light',sans-serif;">
					<li>You will increase your rankings and attract new customers with results from all the top search engines.</li>
	      	<li>You&#39;ll gain access to <?php echo $_smarty_tpl->getVariable('CompanyName')->value;?>
's monthly traffic flow of people looking for help.</li>
	      	<li>You&#39;ll be able to promote your business and grow your practice online.</li>
	      	<li>Potential clients will be able to contact you easily right from your profile listing.</li>	
	      	<li>You will gain legitimacy and be showcased as a premier practitioner in your field and in your area.</li>
	      </ul>
	    	<h2 class="text-center" style='font-size:26px;font-family: "Helvetica Neue Light","Helvetica Neue",Helvetica,Arial,sans-serif;'><img src="images/signup/icon-quality.png" width="60">100% Satisfaction Guaranteed</h2>
	    </div>
	  </div>
	</div>
	</div>
	</div>
	</div>
	
	<br><br>
	
	<div class="container">
		<div class="row">
			<div class="col-sm-4">
				<img class="img-responsive center-block" title="Profile" alt="profile" src="images/signup/masternet-display-profile.png">
				<h3 style="font-size:26px;font-family: 'HelveticaNeue-Light',sans-serif;">Creating a Great Looking Profile is Fast and Easy.</h3>
				<p style="font-family: 'HelveticaNeue-Light',sans-serif;">Our automated sign up process makes getting started quick and easy. Within minutes your profile is built and plugged into our local search database for immediate viewing.</p>  There has never been an easier way to gain maximum online exposure than with our proprietary search directory.</p>
			</div>
			<div class="col-sm-4">
				<img class="img-responsive center-block" title="Profile" alt="profile" src="images/signup/masternet-display-google.png">					
				<h3 style="font-size:26px;font-family: 'HelveticaNeue-Light',sans-serif;">Get Top Search Results For Your Practice</h3>	
	    	<p style="font-family: 'HelveticaNeue-Light',sans-serif;">Your <?php echo $_smarty_tpl->getVariable('CompanyName')->value;?>
 listing will be boosted by our proprietary content code for your area and expertise. This means your practice will be able to piggy back on our established traffic providing you instant recognition in designated area codes and targeted cities. You will quickly see why being a part of our directory is a powerful tool in your online arsenal.</p>
	    	<img title="Google" style="height: 16px; width: 45px;" src="/images/signup/google.png" class="span1"> <img class="span1" src="/images/signup/yahoo.png" style="width: 45px; height: 16px;" title="Yahoo!">
	    	<img class="span1" src="/images/signup/bing.png" style="width: 45px; height: 16px; alt=" title="bing"> <img class="span1" src="/images/signup/ask.png" style="width: 45px; height: 16px; alt=" title="Ask.com">
	    </div>	
	    <div class="col-sm-4">
	    	<img class="img-responsive center-block" title="Profile" alt="profile" src="images/signup/masternet-display-network.png">
				<h3 style="font-size:26px;font-family: 'HelveticaNeue-Light',sans-serif;">Professional Community</h3>	
				<p style="font-family: 'HelveticaNeue-Light',sans-serif;">Take part in our exclusive network with other clinicians like yourself.</p>	
				<p style="font-family: 'HelveticaNeue-Light',sans-serif;">Get referrals from trusted partners and collaborate with members inside our networks. This incredible resource is just another reason our directory service is a perfect fit for your business.</p><br>
	    </div>
		</div>
	</div>
	
	<div class="container">
		<div class="row">
			<div class="col-xs-12">
				<br><br>
				<h2 class="text-center" style="font-family: 'HelveticaNeue-Light',sans-serif;">Let <?php echo $_smarty_tpl->getVariable('CompanyName')->value;?>
 find new clients for your practice. <a href="/Signup/" class="btn btn-warning">Sign Up Now</a></h2>
				<br><br>
			</div>
		</div>
	</div>
	
	<div class="container" id="marketingbody">
		<div class="row">
			<div class="col-sm-3 col-sm-offset-2">
				<img class="img-responsive center-block" title="Professionals" alt="Demo Video" src="images/signup/graph.svg">
			</div>
			<div class="col-sm-5">
				<h4 style="font-size:30px;font-family: 'HelveticaNeue-Light',sans-serif;">How Effective are Listings?</h4>	
				<p style="font-family: 'HelveticaNeue-Light',sans-serif;">Being listed in Industry specific directories is a powerful way to build your website's domain authority. <?php echo $_smarty_tpl->getVariable('CompanyName')->value;?>
's directory listings will increase the number of backlinks to your website - resulting in higher search results.</p>		
				
				<a href="/Signup/" class="left" style="margin-top: 5px;text-decoration:none;">
			    <span class="more-info" style="background: url(images/signup/blue-carat.png) no-repeat 100% 50%;padding-right: 13px;color: #36a2c1;font-size: 18px;font-family: 'HelveticaNeue-Light',sans-serif;">Sign Up Today.</span>
			    </a>
			</div>
		</div>
	</div>

	<div class="container" id="marketingbody">
		<div class="row">						
			<div class="col-sm-5 col-sm-offset-2">
				<h4 style="font-size:30px;font-family: 'HelveticaNeue-Light',sans-serif;">Don't have a website? No problem!</h4>
				<p style="font-family: 'HelveticaNeue-Light',sans-serif;">Our high-quality profile listing acts as a mini-web page, and in many instances performs better in search results than your own website. Your profile will include a professional statement, an optional photo, and information on your practice, specialties, and qualifications.</p>		
				<a href="/Signup/" class="left" style="margin-top: 5px;text-decoration:none;">
			    <span class="more-info" style="background: url(images/signup/blue-carat.png) no-repeat 100% 50%;padding-right: 13px;color: #36a2c1;font-size: 18px;font-family: 'HelveticaNeue-Light',sans-serif;">Sign Up Today.</span>
			    </a>
			</div>
			<div class="col-sm-3">
				<img class="img-responsive center-block" title="Professionals" alt="Demo Video" src="images/signup/no-web.svg">
			</div>
		</div>
	</div>

	<div class="container" id="marketingbody">
		<div class="row">
			<div class="col-sm-3 col-sm-offset-2">
				<img class="img-responsive center-block" src="images/signup/process.svg" alt="Demo Video" title="Professionals">
			</div>
			<div class="col-sm-5">
				<h4 style="font-size:30px;font-family: 'HelveticaNeue-Light',sans-serif;">Simple, Fast, Effective.</h4>		
				<p style="font-family: 'HelveticaNeue-Light',sans-serif;">Setting up your profile is simple and easy. Our automated system walks you step by step through the process and gives you all the help you need to create a profile that is registered with all the major search engines.</p>		
				<a href="/Signup/" class="left" style="margin-top: 5px;text-decoration:none;">
			    <span class="more-info" style="background: url(images/signup/blue-carat.png) no-repeat 100% 50%;padding-right: 13px;color: #36a2c1;font-size: 18px;font-family: 'HelveticaNeue-Light',sans-serif;">Sign Up Today.</span>
			    </a>
			</div>
		</div>
	</div>

	<br><br>

	<div class="container" id="marketingbody">
		<div class="row">
			<div class="col-sm-5 col-sm-offset-2">
				<h4 style="font-size:30px;font-family: 'HelveticaNeue-Light',sans-serif;">A Flat Fee for Unlimited Leads.</h4>
				<p style="font-family: 'HelveticaNeue-Light',sans-serif;">Our proprietary directory system creates deep page content in all local areas across the US. As a result, you'll get highly qualified leads from customers who select you or your practice from targeted search results! With our flat rate listing fee of just $29.95 mo. You get unlimited leads with out paying a penny more... no matter how many leads you get.</p>	
				<a href="/Signup/" class="left" style="margin-top: 5px;text-decoration:none;">
			    <span class="more-info" style="background: url(images/signup/blue-carat.png) no-repeat 100% 50%;padding-right: 13px;color: #36a2c1;font-size: 18px;font-family: 'HelveticaNeue-Light',sans-serif;">Sign Up Today.</span>
			    </a>
			</div>
			<div class="col-sm-3">
				<img class="img-responsive center-block" title="Professionals" alt="Demo Video" src="images/signup/leeds.svg">
			</div>
		</div>
	</div>

	<div class="container" id="marketingbody">
		<div class="row">
			<div class="col-sm-3 col-sm-offset-2">
				<img class="img-responsive center-block" title="Professionals" alt="Demo Video" src="images/signup/satisfaction.svg">
			</div>
			<div class="col-sm-5">
				<h4 style="font-size:30px;font-family: 'HelveticaNeue-Light',sans-serif;">Risk Free</h4>	
				<p style="font-family: 'HelveticaNeue-Light',sans-serif;">At <?php echo $_smarty_tpl->getVariable('CompanyName')->value;?>
, we are so confident in the power of our directory, that we back up our listing service up with a 100% Satisfaction guarantee. If you are not satisfied, you may cancel your subscription at any time.</p>	
				<a href="/Signup/" class="left" style="margin-top: 5px;text-decoration:none;">
			    <span class="more-info" style="background: url(images/signup/blue-carat.png) no-repeat 100% 50%;padding-right: 13px;color: #36a2c1;font-size: 18px;font-family: 'HelveticaNeue-Light',sans-serif;">Sign Up Today.</span>
			    </a>
			</div>
		</div>
	</div>

	<div class="container" id="marketingbody">
		<div class="row">
			<div class="col-sm-5 col-sm-offset-2">
				<h4 style="font-size:30px;font-family: 'HelveticaNeue-Light',sans-serif;">Track Your Results</h4>
				<p style="font-family: 'HelveticaNeue-Light',sans-serif;">We provide you with safe tracking of traffic as a part of your listing. The system will show you exactly who is looking at your profile and give you stats on where most of your traffic is coming from, all for FREE. This way you'll know you're getting results.</p>
				<a href="/Signup/" class="left" style="margin-top: 5px;text-decoration:none;">
			    <span class="more-info" style="background: url(images/signup/blue-carat.png) no-repeat 100% 50%;padding-right: 13px;color: #36a2c1;font-size: 18px;font-family: 'HelveticaNeue-Light',sans-serif;">Sign Up Today.</span>
			    </a>
		 	</div>
			<div class="col-sm-3">
				<img class="img-responsive center-block" title="Professionals" alt="Demo Video" src="images/signup/tracking.svg">
			</div>
		</div>
	</div>

	<div class="container" id="marketingbody">
		<div class="row">
			<div class="col-sm-3 col-sm-offset-2">
				<img class="img-responsive center-block" title="Professionals" alt="Demo Video" src="images/signup/ti-verified.svg">
			</div>
			<div class="col-sm-5">
				<h4 style="font-size:30px;font-family: 'HelveticaNeue-Light',sans-serif;">Wondering about Credibility?</h4>
				<p style="font-family: 'HelveticaNeue-Light',sans-serif;">With your listing on <?php echo $_smarty_tpl->getVariable('CompanyName')->value;?>
, you will receive our trusted stamp of approval. Our "Verified" member status gives you instant online credibility with those searching for your expertise. In addition, your business will become a part of a Highly valued community that consumers trust.</p>
				<a href="/Signup/" class="left" style="margin-top: 5px;text-decoration:none;">
			    <span class="more-info" style="background: url(images/signup/blue-carat.png) no-repeat 100% 50%;padding-right: 13px;color: #36a2c1;font-size: 18px;font-family: 'HelveticaNeue-Light',sans-serif;">Sign Up Today.</span>
			    </a>
			</div>
		</div>
	</div>

	<div class="container" id="marketingbody">
		<div class="row">
			<div class="col-sm-5 col-sm-offset-2">
				<h4 style="font-size:30px;font-family: 'HelveticaNeue-Light',sans-serif;">Publish For FREE?</h4>
				<p style="font-family: 'HelveticaNeue-Light',sans-serif;">Want to write articles and become an expert in your area? As a valued member, you will gain access to our publishing platform and be able to write articles on topics of your choice. These articles will also show up in search results and add additional credibility to your business and your brand.</p>
				<a href="/Signup/" class="left" style="margin-top: 5px;text-decoration:none;">
			    <span class="more-info" style="background: url(images/signup/blue-carat.png) no-repeat 100% 50%;padding-right: 13px;color: #36a2c1;font-size: 18px;font-family: 'HelveticaNeue-Light',sans-serif;">Sign Up Today.</span>
			    </a>
							</div>
			<div class="col-sm-3">
				<img class="img-responsive center-block" title="Professionals" alt="Demo Video" src="images/signup/article.svg">
			</div>
		</div>
	</div>
	
</div>
	
	
<?php $_template = new Smarty_Internal_Template("footersignup.tpl", $_smarty_tpl->smarty, $_smarty_tpl, $_smarty_tpl->cache_id, $_smarty_tpl->compile_id, null, null);
 echo $_template->getRenderedTemplate();?><?php $_template->updateParentVariables(0);?><?php unset($_template);?>