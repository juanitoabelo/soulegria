<?php /* Smarty version Smarty3-RC3, created on 2017-12-27 13:36:35
         compiled from "/var/www/html/canopy/views/templates/bodysignups2.tpl" */ ?>
<?php /*%%SmartyHeaderCode:5922836295a440453eefb47-65092276%%*/if(!defined('SMARTY_DIR')) exit('no direct access allowed');
$_smarty_tpl->decodeProperties(array (
  'file_dependency' => 
  array (
    'f8b3d5c597c210970b444e3b4677c189e28b7191' => 
    array (
      0 => '/var/www/html/canopy/views/templates/bodysignups2.tpl',
      1 => 1514406145,
    ),
  ),
  'nocache_hash' => '5922836295a440453eefb47-65092276',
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


<form role="form" action="<?php echo $_smarty_tpl->getVariable('THEFULLURL')->value;?>
SignupS2/" method="post">
<div class="container-full bg-white">
	<div class="container">
		<h1>Signup Step 2</h1>
		<div class="row border-gray bg-light-triangles">
			<p style='color:red;'><?php echo $_smarty_tpl->getVariable('errorMessage')->value;?>
</p>
			<div class="col-md-6">
	  		<div class="form-group">
			    <label for="EditNameTitle">Title (Dr., Mr., Mrs. etc)</label><br>  		
	    		<select class="form-control" name="EditNameTitle">
	    			<option value=""></option>
	    			<option value="Dr.">Dr.</option>
	    			<option value="Drs.">Drs.</option>
	    			<option value="Mr.">Mr.</option>
	    			<option value="Mrs.">Mrs.</option>
	    			<option value="Miss.">Miss.</option>
	    			<option value="Ms.">Ms.</option>
	    			<option value="Prof.">Prof.</option>
	    			<option value="Rev.">Rev.</option>
	    			<option value="Rabbi">Rabbi</option>
	    			<option value="Sister">Sister</option>
	    		</select>
	    	</div>
	
	  		<div class="form-group">
			    <label for="EditFirstName" class="">First Name</label>
			    <input class="form-control" type="text" name="EditFirstName" value="">
			  </div>
	
	  		<div class="form-group">
					<label for="EditMiddleName" class="">Middle Name (optional)</label>
					<input class="form-control" type="text" name="EditMiddleName" value="">
				</div>
	
	  		<div class="form-group">
					<label for="EditLastName" class="">Last Name</label>
					<input class="form-control" type="text" name="EditLastName" value="">
				</div>
	
	  		<div class="form-group">
					<label for="EditCompanyName" class="">Program Name (if applicable)</label>
					<input class="form-control" type="text" name="EditCompanyName" value="">
				</div>
	
	  		<div class="form-group">
					<label for="EditUseCompanyName" class="">Use Program Name instead of Contact Name for Profile</label>
					<select class="form-control" name="EditUseCompanyName">
						<option selected="" value="0">No</option>
						<option value="1">Yes</option>
					</select>
				</div>
			</div>
					
			<div class="col-md-6">
	  		<div class="form-group">
					<label for="EditFirstName" class="">Credentials (optional)<br><small><i>Specify the initials to be included after your name (PhD, MA, LCSW, etc.)</i></small></label>
					<input class="form-control" type="text" name="EditCredentials" value="">
				</div>
	
	  		<div class="form-group">
					<label for="EditSubTitle" class="">Short Description<br>(ie. Therapist, Psychologist, etc.)</label>
					<input class="form-control" type="text" name="EditSubTitle" value="">
				</div>
	
	  		<div class="form-group">
					<label for="EditGender" class="">Gender</label>
					<select class="form-control" name="EditGender">
						<option value="0"></option>
						<option value="Male">Male</option>
						<option value="Female">Female</option>
					</select>
				</div>
	
	  		<div class="form-group">
					<label for="EditCompanyURL" class="">Website<br><small><i>If you have a website include its address here</i></small></label>
					<input class="form-control" type="text" name="EditCompanyURL" value="">
				</div>
	
	  		<div class="form-group">
					<input class="btn btn-success btn-lg pull-right" type="submit" name="continue" value="Continue">
				</div>
			</div>			
		</div>
	</div>
	</form>
		
	<br><br>
	
	<div class="container">
		<div class="row">
			<div class="col-md-6">
				<div class="info-box">
					<h3>Cost-effective</h3>
					<p><img src="images/signup/icon-cost-effective.png" align="left"> Congratulations! You're on your way to being part of The <?php echo $_smarty_tpl->getVariable('CompanyName')->value;?>
 Directory. You'll quickly discover that your listing is an effective and affordable way to gain new clients.</p>
				</div>
			</div>
			<div class="col-md-6">
				<div class="info-box">			
					<h3>Quality &amp; Trust</h3>
		  		<p><img src="images/signup/icon-quality.png" align="left"> For one flat monthly fee you'll get unlimited leads from consumers who have chosen you! You'll also be part of a trusted resource as all directory members have credentials and licenses checked by <em><?php echo $_smarty_tpl->getVariable('CompanyName')->value;?>
</em></p>
				</div>
			</div>
		</div>
		<br><br>
	</div>
</div>



<?php $_template = new Smarty_Internal_Template("footersignup.tpl", $_smarty_tpl->smarty, $_smarty_tpl, $_smarty_tpl->cache_id, $_smarty_tpl->compile_id, null, null);
 echo $_template->getRenderedTemplate();?><?php $_template->updateParentVariables(0);?><?php unset($_template);?>