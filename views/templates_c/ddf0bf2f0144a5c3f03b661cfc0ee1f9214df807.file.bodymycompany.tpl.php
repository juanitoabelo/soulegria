<?php /* Smarty version Smarty3-RC3, created on 2019-07-10 13:48:12
         compiled from "/var/www/html/cdp/views/templates//core/back/bodymycompany.tpl" */ ?>
<?php /*%%SmartyHeaderCode:21425716605d2640fc5b8ff5-48851638%%*/if(!defined('SMARTY_DIR')) exit('no direct access allowed');
$_smarty_tpl->decodeProperties(array (
  'file_dependency' => 
  array (
    'ddf0bf2f0144a5c3f03b661cfc0ee1f9214df807' => 
    array (
      0 => '/var/www/html/cdp/views/templates//core/back/bodymycompany.tpl',
      1 => 1561675001,
    ),
  ),
  'nocache_hash' => '21425716605d2640fc5b8ff5-48851638',
  'function' => 
  array (
  ),
  'has_nocache_code' => false,
)); /*/%%SmartyHeaderCode%%*/?>
<?php $_template = new Smarty_Internal_Template("/core/back/backheader.tpl", $_smarty_tpl->smarty, $_smarty_tpl, $_smarty_tpl->cache_id, $_smarty_tpl->compile_id, null, null);
 echo $_template->getRenderedTemplate();?><?php $_template->updateParentVariables(0);?><?php unset($_template);?>
<div style='padding-left:20px;'><div class="clear"></div><div id='outer_content'><div class="content-box"><div class="content-box-header"><h3><?php echo $_smarty_tpl->getVariable('companyDetails')->value['CompanyName'];?>
</h3></div><div class="content-box-content"><form id='ViewCompany' name='ViewCompany'><input type='hidden' id='Action' name='Action' value='view' /><input type='hidden' id='CompanyID' name='CompanyID' value='<?php echo $_smarty_tpl->getVariable('companyDetails')->value['CompanyID'];?>
' /></form><div class="row"><div class="col-sm-12 col-md-9 "><div id="LeadDetails" class="demo-form-wrapper"><form id='EditCompany' onsubmit='return doHelper("EditCompany","Company","",0,"",1);' class="form"><input type='hidden' id='Action' name='Action' value='edit' /><input type='hidden' name='CompanyID' value='<?php echo $_smarty_tpl->getVariable('companyDetails')->value['CompanyID'];?>
' /><div id="accordion"><details class="accordion"><summary class="heading">Company Information</summary><div class="form-group"><label for="EditCompanyName">Company Name</label><input id="form-control-3" class="form-control" placeholder="Company Name" name="EditCompanyName" type="text" value="<?php echo $_smarty_tpl->getVariable('companyDetails')->value['CompanyName'];?>
"></div><div class="form-group"><label for="EditCompanyType">Company Type</label><select id="form-control-6" class="form-control" name="EditCompanyType"><?php  $_smarty_tpl->tpl_vars['myType'] = new Smarty_Variable;
 $_from = $_smarty_tpl->getVariable('typeList')->value; if (!is_array($_from) && !is_object($_from)) { settype($_from, 'array');}
if (count($_from) > 0){
    foreach ($_from as $_smarty_tpl->tpl_vars['myType']->key => $_smarty_tpl->tpl_vars['myType']->value){
?><option value='<?php echo $_smarty_tpl->tpl_vars['myType']->value['CompanyTypeID'];?>
' <?php if ($_smarty_tpl->getVariable('companyDetails')->value['CompanyType']==$_smarty_tpl->tpl_vars['myType']->value['CompanyTypeID']){?>SELECTED<?php }?>><?php echo $_smarty_tpl->tpl_vars['myType']->value['CompanyTypeDesc'];?>
</option><?php }} ?></select></div><div class="form-group"><label for="EditSlogan">Slogan/Description</label><input id="form-control-3" class="form-control" placeholder="Slogan" name="EditSlogan" type="text" value="<?php echo $_smarty_tpl->getVariable('companyDetails')->value['Slogan'];?>
"></div><div class="form-group"><label for="EditCompanyMap">Embed Map</label><input id="form-control-3" class="form-control" placeholder="Map" name="EditCompanyMap" type="text" value="<?php echo $_smarty_tpl->getVariable('companyDetails')->value['CompanyMap'];?>
"></div><div class="form-group"><button form='EditCompany' class="btn btn-warning mgt10 pull-left" type="submit">UPDATE/SAVE YOUR COMPANY</button><div style="clear:both;"></div></div></details><details class="accordion"><summary class="heading">Schema Type</summary><input type="hidden" id="EditTypeCompanyLevel2" name="EditTypeCompanyLevel2" value="<?php echo $_smarty_tpl->getVariable('companyDetails')->value['TypeCompanyLevel2'];?>
" /><input type="hidden" id="EditTypeCompanyLevel3" name="EditTypeCompanyLevel3" value="<?php echo $_smarty_tpl->getVariable('companyDetails')->value['TypeCompanyLevel3'];?>
" /><script>
										function schemaVisible() {
											
											$('#OrgBranch').hide();	
											$('#LBBranch').hide();	
											
											$('#OrgEduBranch').hide();
											$('#OrgMedBranch').hide();
											$('#OrgPerformBranch').hide();
											$('#OrgSportBranch').hide();
											
											$('#LBAutoBranch').hide();
											$('#LBEmergBranch').hide();
											$('#LBEntertainBranch').hide();
											$('#LBFinancialBranch').hide();
											$('#LBFoodBranch').hide();
											$('#LBGovtBranch').hide();
											$('#LBBeautyBranch').hide();
											$('#LBConstructBranch').hide();
											$('#LBLegalBranch').hide();
											$('#LBLodgingBranch').hide();
											$('#LBMedBranch').hide();
											$('#LBClinicBranch').hide();
											$('#LBSportBranch').hide();
											$('#LBStoreBranch').hide();
											
											if ($('#form-control-typecompany').val() == 'Organization') {
												
												$('#OrgBranch').show();	
												$('#EditTypeCompanyLevel2').val($('#TypeOrganization').val());
												
												if ($('#TypeOrganization').val() == 'EducationalOrganization') {
													$('#OrgEduBranch').show();
													$('#EditTypeCompanyLevel3').val($('#TypeEduOrganization').val());
												} else if ($('#TypeOrganization').val() == 'MedicalOrganization') {
													$('#OrgMedBranch').show();
													$('#EditTypeCompanyLevel3').val($('#TypeMedOrganization').val());
												} else if ($('#TypeOrganization').val() == 'PerformingGroup') {
													$('#OrgPerformBranch').show();
													$('#EditTypeCompanyLevel3').val($('#TypePerformOrganization').val());
												} else if ($('#TypeOrganization').val() == 'SportsOrganization') {
													$('#OrgSportBranch').show();
													$('#EditTypeCompanyLevel3').val($('#TypeSportOrganization').val());
												} else {
													$('#EditTypeCompanyLevel3').val('');
												}
	
											}
											
											if ($('#form-control-typecompany').val() == 'LocalBusiness') {
												$('#LBBranch').show();	
												$('#EditTypeCompanyLevel2').val($('#TypeLocalBusiness').val());
												
												if ($('#TypeLocalBusiness').val() == 'AutomotiveBusiness') {
													$('#LBAutoBranch').show();
													$('#EditTypeCompanyLevel3').val($('#TypeAutoBusiness').val());
												} else if ($('#TypeLocalBusiness').val() == 'EmergencyService') {
													$('#LBEmergBranch').show();
													$('#EditTypeCompanyLevel3').val($('#TypeEmergBusiness').val());
												} else if ($('#TypeLocalBusiness').val() == 'EntertainmentBusiness') {
													$('#LBEntertainBranch').show();
													$('#EditTypeCompanyLevel3').val($('#TypeEntertainBusiness').val());
												} else if ($('#TypeLocalBusiness').val() == 'FinancialService') {
													$('#LBFinancialBranch').show();
													$('#EditTypeCompanyLevel3').val($('#TypeFinancialBusiness').val());
												} else if ($('#TypeLocalBusiness').val() == 'FoodEstablishment') {
													$('#LBFoodBranch').show();
													$('#EditTypeCompanyLevel3').val($('#TypeFoodBusiness').val());
												} else if ($('#TypeLocalBusiness').val() == 'GovernmentOffice') {
													$('#LBGovtBranch').show();
													$('#EditTypeCompanyLevel3').val($('#TypeGovtBusiness').val());
												} else if ($('#TypeLocalBusiness').val() == 'HealthAndBeautyBusiness') {
													$('#LBBeautyBranch').show();
													$('#EditTypeCompanyLevel3').val($('#TypeBeautyBusiness').val());
												} else if ($('#TypeLocalBusiness').val() == 'HomeAndConstructionBusiness') {
													$('#LBConstructBranch').show();
													$('#EditTypeCompanyLevel3').val($('#TypeConstructBusiness').val());
												} else if ($('#TypeLocalBusiness').val() == 'LegalService') {
													$('#LBLegalBranch').show();
													$('#EditTypeCompanyLevel3').val($('#TypeLegalBusiness').val());
												} else if ($('#TypeLocalBusiness').val() == 'LodgingBusiness') {
													$('#LBLodgingBranch').show();
													$('#EditTypeCompanyLevel3').val($('#TypeLodgingBusiness').val());
												} else if ($('#TypeLocalBusiness').val() == 'MedicalBusiness') {
													$('#LBMedBranch').show();
													$('#EditTypeCompanyLevel3').val($('#TypeMedBusiness').val());
												} else if ($('#TypeLocalBusiness').val() == 'MedicalClinic') {
													$('#LBClinicBranch').show();
													$('#EditTypeCompanyLevel3').val($('#TypeClinicBusiness').val());
												} else if ($('#TypeLocalBusiness').val() == 'SportsActivityLocation') {
													$('#LBSportBranch').show();
													$('#EditTypeCompanyLevel3').val($('#TypeSportBusiness').val());
												} else if ($('#TypeLocalBusiness').val() == 'Store') {
													$('#LBStoreBranch').show();
													$('#EditTypeCompanyLevel3').val($('#TypeStoreBusiness').val());
												} else {
													$('#EditTypeCompanyLevel3').val('');
												}
												
												
											}
											
										}
										</script><!-- Organization is more suitable for brands or online businesses who typically do not have walk-ins or need for specific hours of operation. Local Business is more suitable for brick and mortar establishments with business hours for customers, patrons, or patients. --><div class="form-group"><label for="EditTypeCompany" class="">Select Your Type of Business</label><select id="form-control-typecompany" class="form-control" name="EditTypeCompany" onchange="schemaVisible();"><option value="">-- Select --</option><option <?php if ($_smarty_tpl->getVariable('companyDetails')->value['TypeCompany']=='Organization'){?>SELECTED<?php }?> value="Organization">Organization</option><option <?php if ($_smarty_tpl->getVariable('companyDetails')->value['TypeCompany']=='LocalBusiness'){?>SELECTED<?php }?> value="LocalBusiness">Local Business</option></select></div><div id='OrgBranch' <?php if ($_smarty_tpl->getVariable('companyDetails')->value['TypeCompany']!='Organization'){?>style="display: none;"<?php }?>><div class="form-group"><label for="TypeOrganization" class="">Choose More Specific Organization (If applicable)</label><select id="TypeOrganization" name="TypeOrganization" class="form-control" onchange="$('#EditTypeCompanyLevel2').val($('#TypeOrganization').val());schemaVisible();"><option value="">-- Select --</option><option <?php if ($_smarty_tpl->getVariable('companyDetails')->value['TypeCompanyLevel2']=='Organization'){?>SELECTED<?php }?> value="Organization">Organization</option><option <?php if ($_smarty_tpl->getVariable('companyDetails')->value['TypeCompanyLevel2']=='Airline'){?>SELECTED<?php }?> value="Airline">Airline</option><option <?php if ($_smarty_tpl->getVariable('companyDetails')->value['TypeCompanyLevel2']=='Consortium'){?>SELECTED<?php }?> value="Consortium">Consortium</option><option <?php if ($_smarty_tpl->getVariable('companyDetails')->value['TypeCompanyLevel2']=='Corporation'){?>SELECTED<?php }?> value="Corporation">Corporation</option><option <?php if ($_smarty_tpl->getVariable('companyDetails')->value['TypeCompanyLevel2']=='EducationalOrganization'){?>SELECTED<?php }?> value="EducationalOrganization">Educational Organization</option><option <?php if ($_smarty_tpl->getVariable('companyDetails')->value['TypeCompanyLevel2']=='GovernmentOrganization'){?>SELECTED<?php }?> value="GovernmentOrganization">Government Organization</option><option <?php if ($_smarty_tpl->getVariable('companyDetails')->value['TypeCompanyLevel2']=='LibrarySystem'){?>SELECTED<?php }?> value="LibrarySystem">Library System</option><option <?php if ($_smarty_tpl->getVariable('companyDetails')->value['TypeCompanyLevel2']=='MedicalOrganization'){?>SELECTED<?php }?> value="MedicalOrganization">Medical Organization</option><option <?php if ($_smarty_tpl->getVariable('companyDetails')->value['TypeCompanyLevel2']=='NewsMediaOrganization'){?>SELECTED<?php }?> value="NewsMediaOrganization">News Media Organization</option><option <?php if ($_smarty_tpl->getVariable('companyDetails')->value['TypeCompanyLevel2']=='NGO'){?>SELECTED<?php }?> value="NGO">NGO (Non-Gov't Organization)</option><option <?php if ($_smarty_tpl->getVariable('companyDetails')->value['TypeCompanyLevel2']=='PerformingGroup'){?>SELECTED<?php }?> value="PerformingGroup">Performing Group</option><option <?php if ($_smarty_tpl->getVariable('companyDetails')->value['TypeCompanyLevel2']=='SportsOrganization'){?>SELECTED<?php }?> value="SportsOrganization">Sports Organization</option><option <?php if ($_smarty_tpl->getVariable('companyDetails')->value['TypeCompanyLevel2']=='WorkersUnion'){?>SELECTED<?php }?> value="WorkersUnion">Workers Union</option></select></div><div id='OrgEduBranch' <?php if ($_smarty_tpl->getVariable('companyDetails')->value['TypeCompanyLevel2']!='EducationalOrganization'){?>style="display: none;"<?php }?>><div class="form-group"><!-- Organization Type Branch | if "EducationalOrganization" selected --><label for="TypeEduOrganization" class="">Choose More Specific Educational Organization (If applicable)</label><select id="TypeEduOrganization" name="TypeEduOrganization" class="form-control" onchange="$('#EditTypeCompanyLevel3').val($('#TypeEduOrganization').val());schemaVisible();"><option value="">-- Select --</option><option <?php if ($_smarty_tpl->getVariable('companyDetails')->value['TypeCompanyLevel3']=='EducationalOrganization'){?>SELECTED<?php }?> value="EducationalOrganization">Educational Organization</option><option <?php if ($_smarty_tpl->getVariable('companyDetails')->value['TypeCompanyLevel3']=='CollegeOrUniversity'){?>SELECTED<?php }?> value="CollegeOrUniversity">College/University</option><option <?php if ($_smarty_tpl->getVariable('companyDetails')->value['TypeCompanyLevel3']=='ElementarySchool'){?>SELECTED<?php }?> value="ElementarySchool">Elementary School</option><option <?php if ($_smarty_tpl->getVariable('companyDetails')->value['TypeCompanyLevel3']=='HighSchool'){?>SELECTED<?php }?> value="HighSchool">High School</option><option <?php if ($_smarty_tpl->getVariable('companyDetails')->value['TypeCompanyLevel3']=='MiddleSchool'){?>SELECTED<?php }?> value="MiddleSchool">Middle School</option><option <?php if ($_smarty_tpl->getVariable('companyDetails')->value['TypeCompanyLevel3']=='Preschool'){?>SELECTED<?php }?> value="Preschool">Preschool</option><option <?php if ($_smarty_tpl->getVariable('companyDetails')->value['TypeCompanyLevel3']=='School'){?>SELECTED<?php }?> value="School">School</option></select></div></div><div id='OrgMedBranch' <?php if ($_smarty_tpl->getVariable('companyDetails')->value['TypeCompanyLevel2']!='MedicalOrganization'){?>style="display: none;"<?php }?>><div class="form-group"><!-- Organization Type Branch | if "MedicalOrganization" selected --><label for="TypeMedOrganization" class="">Choose More Specific Medical Organization (If applicable)</label><select id="TypeMedOrganization" name="TypeMedOrganization" class="form-control" onchange="$('#EditTypeCompanyLevel3').val($('#TypeMedOrganization').val());schemaVisible();"><option value="">-- Select --</option><option <?php if ($_smarty_tpl->getVariable('companyDetails')->value['TypeCompanyLevel3']=='MedicalOrganization'){?>SELECTED<?php }?> value="MedicalOrganization">Medical Organization</option><option <?php if ($_smarty_tpl->getVariable('companyDetails')->value['TypeCompanyLevel3']=='DiagnosticLab'){?>SELECTED<?php }?> value="DiagnosticLab">Diagnostic Lab</option><option <?php if ($_smarty_tpl->getVariable('companyDetails')->value['TypeCompanyLevel3']=='VeterinaryCare'){?>SELECTED<?php }?> value="VeterinaryCare">Veterinary Care</option></select></div></div><div id='OrgPerformBranch' <?php if ($_smarty_tpl->getVariable('companyDetails')->value['TypeCompanyLevel2']!='PerformingGroup'){?>style="display: none;"<?php }?>><div class="form-group"><!-- Organization Type Branch | if "PerformingGroup" selected --><label for="TypePerformOrganization" class="">Choose More Specific Performing Group (If applicable)</label><select id="TypePerformOrganization" name="TypePerformOrganization" class="form-control" onchange="$('#EditTypeCompanyLevel3').val($('#TypePerformOrganization').val());schemaVisible();"><option value="">-- Select --</option><option <?php if ($_smarty_tpl->getVariable('companyDetails')->value['TypeCompanyLevel3']=='PerformingGroup'){?>SELECTED<?php }?> value="PerformingGroup">Performing Group</option><option <?php if ($_smarty_tpl->getVariable('companyDetails')->value['TypeCompanyLevel3']=='DanceGroup'){?>SELECTED<?php }?> value="DanceGroup">Dance Group</option><option <?php if ($_smarty_tpl->getVariable('companyDetails')->value['TypeCompanyLevel3']=='MusicGroup'){?>SELECTED<?php }?> value="MusicGroup">Music Group</option><option <?php if ($_smarty_tpl->getVariable('companyDetails')->value['TypeCompanyLevel3']=='TheaterGroup'){?>SELECTED<?php }?> value="TheaterGroup">Theater Group</option></select></div></div><div id='OrgSportBranch' <?php if ($_smarty_tpl->getVariable('companyDetails')->value['TypeCompanyLevel2']!='SportsOrganization'){?>style="display: none;"<?php }?>><div class="form-group"><!-- Organization Type Branch | if "SportsOrganization" selected --><label for="TypeSportOrganization" class="">Choose More Specific Sports Organization (If applicable)</label><select id="TypeSportOrganization" name="TypeSportOrganization" class="form-control" onchange="$('#EditTypeCompanyLevel3').val($('#TypeSportOrganization').val());schemaVisible();"><option value="">-- Select --</option><option <?php if ($_smarty_tpl->getVariable('companyDetails')->value['TypeCompanyLevel3']=='SportsOrganization'){?>SELECTED<?php }?> value="SportsOrganization">Sports Organization</option><option <?php if ($_smarty_tpl->getVariable('companyDetails')->value['TypeCompanyLevel3']=='SportsTeam'){?>SELECTED<?php }?> value="SportsTeam">Sports Team</option></select></div></div></div><div id='LBBranch' <?php if ($_smarty_tpl->getVariable('companyDetails')->value['TypeCompany']!='LocalBusiness'){?>style="display: none;"<?php }?>><div class="form-group"><!-- Local Business Type Branch | if "LocalBusiness" selected --><label for="TypeLocalBusiness" class="">Choose More Specific Local Business (If applicable)</label><select id="TypeLocalBusiness" name="TypeLocalBusiness" class="form-control" onchange="$('#EditTypeCompanyLevel2').val($('#TypeLocalBusiness').val());schemaVisible();"><option value="">-- Select --</option><option <?php if ($_smarty_tpl->getVariable('companyDetails')->value['TypeCompanyLevel2']=='LocalBusiness'){?>SELECTED<?php }?> value="LocalBusiness">Local Business</option><option <?php if ($_smarty_tpl->getVariable('companyDetails')->value['TypeCompanyLevel2']=='AnimalShelter'){?>SELECTED<?php }?> value="AnimalShelter">Animal Shelter</option><option <?php if ($_smarty_tpl->getVariable('companyDetails')->value['TypeCompanyLevel2']=='AutomotiveBusiness'){?>SELECTED<?php }?> value="AutomotiveBusiness">Automotive Business</option><option <?php if ($_smarty_tpl->getVariable('companyDetails')->value['TypeCompanyLevel2']=='ChildCare'){?>SELECTED<?php }?> value="ChildCare">Child Care</option><option <?php if ($_smarty_tpl->getVariable('companyDetails')->value['TypeCompanyLevel2']=='Dentist'){?>SELECTED<?php }?> value="Dentist">Dentist</option><option <?php if ($_smarty_tpl->getVariable('companyDetails')->value['TypeCompanyLevel2']=='DryCleaningOrLaundry'){?>SELECTED<?php }?> value="DryCleaningOrLaundry">Dry Cleaning/Laundry</option><option <?php if ($_smarty_tpl->getVariable('companyDetails')->value['TypeCompanyLevel2']=='EmergencyService'){?>SELECTED<?php }?> value="EmergencyService">Emergency Service</option><option <?php if ($_smarty_tpl->getVariable('companyDetails')->value['TypeCompanyLevel2']=='EmploymentAgency'){?>SELECTED<?php }?> value="EmploymentAgency">Employment Agency</option><option <?php if ($_smarty_tpl->getVariable('companyDetails')->value['TypeCompanyLevel2']=='EntertainmentBusiness'){?>SELECTED<?php }?> value="EntertainmentBusiness">Entertainment Business</option><option <?php if ($_smarty_tpl->getVariable('companyDetails')->value['TypeCompanyLevel2']=='FinancialService'){?>SELECTED<?php }?> value="FinancialService">Financial Service</option><option <?php if ($_smarty_tpl->getVariable('companyDetails')->value['TypeCompanyLevel2']=='FoodEstablishment'){?>SELECTED<?php }?> value="FoodEstablishment">Food Establishment</option><option <?php if ($_smarty_tpl->getVariable('companyDetails')->value['TypeCompanyLevel2']=='GovernmentOffice'){?>SELECTED<?php }?> value="GovernmentOffice">Government Office</option><option <?php if ($_smarty_tpl->getVariable('companyDetails')->value['TypeCompanyLevel2']=='HealthAndBeautyBusiness'){?>SELECTED<?php }?> value="HealthAndBeautyBusiness">Health/Beauty Business</option><option <?php if ($_smarty_tpl->getVariable('companyDetails')->value['TypeCompanyLevel2']=='HomeAndConstructionBusiness'){?>SELECTED<?php }?> value="HomeAndConstructionBusiness">Home/Construction Business</option><option <?php if ($_smarty_tpl->getVariable('companyDetails')->value['TypeCompanyLevel2']=='InternetCafe'){?>SELECTED<?php }?> value="InternetCafe">Internet Cafe</option><option <?php if ($_smarty_tpl->getVariable('companyDetails')->value['TypeCompanyLevel2']=='LegalService'){?>SELECTED<?php }?> value="LegalService">Legal Service</option><option <?php if ($_smarty_tpl->getVariable('companyDetails')->value['TypeCompanyLevel2']=='Library'){?>SELECTED<?php }?> value="Library">Library</option><option <?php if ($_smarty_tpl->getVariable('companyDetails')->value['TypeCompanyLevel2']=='LodgingBusiness'){?>SELECTED<?php }?> value="LodgingBusiness">Lodging Business</option><option <?php if ($_smarty_tpl->getVariable('companyDetails')->value['TypeCompanyLevel2']=='MedicalBusiness'){?>SELECTED<?php }?> value="MedicalBusiness">Medical Business</option><option <?php if ($_smarty_tpl->getVariable('companyDetails')->value['TypeCompanyLevel2']=='MedicalClinic'){?>SELECTED<?php }?> value="MedicalClinic">Medical Clinic</option><option <?php if ($_smarty_tpl->getVariable('companyDetails')->value['TypeCompanyLevel2']=='RadioStation'){?>SELECTED<?php }?> value="RadioStation">Radio Station</option><option <?php if ($_smarty_tpl->getVariable('companyDetails')->value['TypeCompanyLevel2']=='RealEstateAgent'){?>SELECTED<?php }?> value="RealEstateAgent">Real Estate Broker/Agent</option><option <?php if ($_smarty_tpl->getVariable('companyDetails')->value['TypeCompanyLevel2']=='RecyclingCenter'){?>SELECTED<?php }?> value="RecyclingCenter">Recycling Center</option><option <?php if ($_smarty_tpl->getVariable('companyDetails')->value['TypeCompanyLevel2']=='SelfStorage'){?>SELECTED<?php }?> value="SelfStorage">Self Storage</option><option <?php if ($_smarty_tpl->getVariable('companyDetails')->value['TypeCompanyLevel2']=='ShoppingCenter'){?>SELECTED<?php }?> value="ShoppingCenter">Shopping Center</option><option <?php if ($_smarty_tpl->getVariable('companyDetails')->value['TypeCompanyLevel2']=='SportsActivityLocation'){?>SELECTED<?php }?> value="SportsActivityLocation">Sports Activity Location</option><option <?php if ($_smarty_tpl->getVariable('companyDetails')->value['TypeCompanyLevel2']=='Store'){?>SELECTED<?php }?> value="Store">Store</option><option <?php if ($_smarty_tpl->getVariable('companyDetails')->value['TypeCompanyLevel2']=='TelevisionStation'){?>SELECTED<?php }?> value="TelevisionStation">Television Station</option><option <?php if ($_smarty_tpl->getVariable('companyDetails')->value['TypeCompanyLevel2']=='TouristInformationCenter'){?>SELECTED<?php }?> value="TouristInformationCenter">Tourist Information Center</option><option <?php if ($_smarty_tpl->getVariable('companyDetails')->value['TypeCompanyLevel2']=='TravelAgency'){?>SELECTED<?php }?> value="TravelAgency">Travel Agency</option></select></div><div id='LBAutoBranch' <?php if ($_smarty_tpl->getVariable('companyDetails')->value['TypeCompanyLevel2']!='AutomotiveBusiness'){?>style="display: none;"<?php }?>><div class="form-group"><!-- Local Business Type Branch | if "AutomotiveBusiness" selected --><label for="TypeAutoBusiness" class="">Choose More Specific Auto Business (If applicable)</label><select id="TypeAutoBusiness" name="TypeAutoBusiness" class="form-control" onchange="$('#EditTypeCompanyLevel3').val($('#TypeAutoBusiness').val());schemaVisible();"><option value="">-- Select --</option><option <?php if ($_smarty_tpl->getVariable('companyDetails')->value['TypeCompanyLevel3']=='AutomotiveBusiness'){?>SELECTED<?php }?> value="AutomotiveBusiness">Automotive Business</option><option <?php if ($_smarty_tpl->getVariable('companyDetails')->value['TypeCompanyLevel3']=='AutoBodyShop'){?>SELECTED<?php }?> value="AutoBodyShop">Auto Body Shop</option><option <?php if ($_smarty_tpl->getVariable('companyDetails')->value['TypeCompanyLevel3']=='AutoDealer'){?>SELECTED<?php }?> value="AutoDealer">Auto Dealer</option><option <?php if ($_smarty_tpl->getVariable('companyDetails')->value['TypeCompanyLevel3']=='AutoPartsStore'){?>SELECTED<?php }?> value="AutoPartsStore">Auto Parts Store</option><option <?php if ($_smarty_tpl->getVariable('companyDetails')->value['TypeCompanyLevel3']=='AutoRental'){?>SELECTED<?php }?> value="AutoRental">Auto Rental</option><option <?php if ($_smarty_tpl->getVariable('companyDetails')->value['TypeCompanyLevel3']=='AutoRepair'){?>SELECTED<?php }?> value="AutoRepair">Auto Repair</option><option <?php if ($_smarty_tpl->getVariable('companyDetails')->value['TypeCompanyLevel3']=='AutoWash'){?>SELECTED<?php }?> value="AutoWash">Auto Wash</option><option <?php if ($_smarty_tpl->getVariable('companyDetails')->value['TypeCompanyLevel3']=='GasStation'){?>SELECTED<?php }?> value="GasStation">Gas Station</option><option <?php if ($_smarty_tpl->getVariable('companyDetails')->value['TypeCompanyLevel3']=='MotorcycleDealer'){?>SELECTED<?php }?> value="MotorcycleDealer">Motorcycle Dealer</option><option <?php if ($_smarty_tpl->getVariable('companyDetails')->value['TypeCompanyLevel3']=='MotorcycleRepair'){?>SELECTED<?php }?> value="MotorcycleRepair">Motorcycle Repair</option></select></div></div><div id='LBEmergBranch' <?php if ($_smarty_tpl->getVariable('companyDetails')->value['TypeCompanyLevel2']!='EmergencyService'){?>style="display: none;"<?php }?>><div class="form-group"><!-- Local Business Type Branch | if "EmergencyService" selected --><label for="TypeEmergBusiness" class="">Choose More Specific Emergency Service (If applicable)</label><select id="TypeEmergBusiness" name="TypeEmergBusiness" class="form-control" onchange="$('#EditTypeCompanyLevel3').val($('#TypeEmergBusiness').val());schemaVisible();"><option value="">-- Select --</option><option <?php if ($_smarty_tpl->getVariable('companyDetails')->value['TypeCompanyLevel3']=='EmergencyService'){?>SELECTED<?php }?> value="EmergencyService">Emergency Service</option><option <?php if ($_smarty_tpl->getVariable('companyDetails')->value['TypeCompanyLevel3']=='FireStation'){?>SELECTED<?php }?> value="FireStation">Fire Station</option><option <?php if ($_smarty_tpl->getVariable('companyDetails')->value['TypeCompanyLevel3']=='Hospital'){?>SELECTED<?php }?> value="Hospital">Hospital</option><option <?php if ($_smarty_tpl->getVariable('companyDetails')->value['TypeCompanyLevel3']=='PoliceStation'){?>SELECTED<?php }?> value="PoliceStation">Police Station</option></select></div></div><div id='LBEntertainBranch' <?php if ($_smarty_tpl->getVariable('companyDetails')->value['TypeCompanyLevel2']!='EntertainmentBusiness'){?>style="display: none;"<?php }?>><div class="form-group"><!-- Local Business Type Branch | if "EntertainmentBusiness" selected --><label for="TypeEntertainBusiness" class="">Choose More Specific Entertainment Business (If applicable)</label><select id="TypeEntertainBusiness" name="TypeEntertainBusiness" class="form-control" onchange="$('#EditTypeCompanyLevel3').val($('#TypeEntertainBusiness').val());schemaVisible();"><option value="">-- Select --</option><option <?php if ($_smarty_tpl->getVariable('companyDetails')->value['TypeCompanyLevel3']=='EntertainmentBusiness'){?>SELECTED<?php }?> value="EntertainmentBusiness">Entertainment Business</option><option <?php if ($_smarty_tpl->getVariable('companyDetails')->value['TypeCompanyLevel3']=='AdultEntertainment'){?>SELECTED<?php }?> value="AdultEntertainment">Adult Entertainment</option><option <?php if ($_smarty_tpl->getVariable('companyDetails')->value['TypeCompanyLevel3']=='AmusementPark'){?>SELECTED<?php }?> value="AmusementPark">Amusement Park</option><option <?php if ($_smarty_tpl->getVariable('companyDetails')->value['TypeCompanyLevel3']=='ArtGallery'){?>SELECTED<?php }?> value="ArtGallery">Art Gallery</option><option <?php if ($_smarty_tpl->getVariable('companyDetails')->value['TypeCompanyLevel3']=='Casino'){?>SELECTED<?php }?> value="Casino">Casino</option><option <?php if ($_smarty_tpl->getVariable('companyDetails')->value['TypeCompanyLevel3']=='ComedyClub'){?>SELECTED<?php }?> value="ComedyClub">Comedy Club</option><option <?php if ($_smarty_tpl->getVariable('companyDetails')->value['TypeCompanyLevel3']=='MovieTheater'){?>SELECTED<?php }?> value="MovieTheater">Movie Theater</option><option <?php if ($_smarty_tpl->getVariable('companyDetails')->value['TypeCompanyLevel3']=='NightClub'){?>SELECTED<?php }?> value="NightClub">Night Club</option></select></div></div><div id='LBFinancialBranch' <?php if ($_smarty_tpl->getVariable('companyDetails')->value['TypeCompanyLevel2']!='FinancialService'){?>style="display: none;"<?php }?>><div class="form-group"><!-- Local Business Type Branch | if "FinancialService" selected --><label for="TypeFinancialBusiness" class="">Choose More Specific Financial Service (If applicable)</label><select id="TypeFinancialBusiness" name="TypeFinancialBusiness" class="form-control" onchange="$('#EditTypeCompanyLevel3').val($('#TypeFinancialBusiness').val());schemaVisible();"><option value="">-- Select --</option><option <?php if ($_smarty_tpl->getVariable('companyDetails')->value['TypeCompanyLevel3']=='FinancialService'){?>SELECTED<?php }?> value="FinancialService">Financial Service</option><option <?php if ($_smarty_tpl->getVariable('companyDetails')->value['TypeCompanyLevel3']=='AccountingService'){?>SELECTED<?php }?> value="AccountingService">Accounting Service</option><option <?php if ($_smarty_tpl->getVariable('companyDetails')->value['TypeCompanyLevel3']=='AutomatedTeller'){?>SELECTED<?php }?> value="AutomatedTeller">Automated Teller</option><option <?php if ($_smarty_tpl->getVariable('companyDetails')->value['TypeCompanyLevel3']=='BankOrCreditUnion'){?>SELECTED<?php }?> value="BankOrCreditUnion">Bank/Credit Union</option><option <?php if ($_smarty_tpl->getVariable('companyDetails')->value['TypeCompanyLevel3']=='InsuranceAgency'){?>SELECTED<?php }?> value="InsuranceAgency">Insurance Agency</option></select></div></div><div id='LBFoodBranch' <?php if ($_smarty_tpl->getVariable('companyDetails')->value['TypeCompanyLevel2']!='FoodEstablishment'){?>style="display: none;"<?php }?>><div class="form-group"><!-- Local Business Type Branch | if "FoodEstablishment" selected --><label for="TypeFoodBusiness" class="">Choose More Specific Food Establishment (If applicable)</label><select id="TypeFoodBusiness" name="TypeFoodBusiness" class="form-control" onchange="$('#EditTypeCompanyLevel3').val($('#TypeFoodBusiness').val());schemaVisible();"><option value="">-- Select --</option><option <?php if ($_smarty_tpl->getVariable('companyDetails')->value['TypeCompanyLevel3']=='FoodEstablishment'){?>SELECTED<?php }?> value="FoodEstablishment">Food Establishment</option><option <?php if ($_smarty_tpl->getVariable('companyDetails')->value['TypeCompanyLevel3']=='Bakery'){?>SELECTED<?php }?> value="Bakery">Bakery</option><option <?php if ($_smarty_tpl->getVariable('companyDetails')->value['TypeCompanyLevel3']=='BarOrPub'){?>SELECTED<?php }?> value="BarOrPub">Bar/Pub</option><option <?php if ($_smarty_tpl->getVariable('companyDetails')->value['TypeCompanyLevel3']=='Brewery'){?>SELECTED<?php }?> value="Brewery">Brewery</option><option <?php if ($_smarty_tpl->getVariable('companyDetails')->value['TypeCompanyLevel3']=='CafeOrCoffeeShop'){?>SELECTED<?php }?> value="CafeOrCoffeeShop">Cafe/Coffee Shop</option><option <?php if ($_smarty_tpl->getVariable('companyDetails')->value['TypeCompanyLevel3']=='FastFoodRestaurant'){?>SELECTED<?php }?> value="FastFoodRestaurant">Fast Food Restaurant</option><option <?php if ($_smarty_tpl->getVariable('companyDetails')->value['TypeCompanyLevel3']=='IceCreamShop'){?>SELECTED<?php }?> value="IceCreamShop">Ice Cream Shop</option><option <?php if ($_smarty_tpl->getVariable('companyDetails')->value['TypeCompanyLevel3']=='Restaurant'){?>SELECTED<?php }?> value="Restaurant">Restaurant</option><option <?php if ($_smarty_tpl->getVariable('companyDetails')->value['TypeCompanyLevel3']=='Winery'){?>SELECTED<?php }?> value="Winery">Winery</option></select></div></div><div id='LBGovtBranch' <?php if ($_smarty_tpl->getVariable('companyDetails')->value['TypeCompanyLevel2']!='GovernmentOffice'){?>style="display: none;"<?php }?>><div class="form-group"><!-- Local Business Type Branch | if "GovernmentOffice" selected --><label for="TypeGovtBusiness" class="">Choose More Specific Government Office (If applicable)</label><select id="TypeGovtBusiness" name="TypeGovtBusiness" class="form-control" onchange="$('#EditTypeCompanyLevel3').val($('#TypeGovtBusiness').val());schemaVisible();"><option value="">-- Select --</option><option <?php if ($_smarty_tpl->getVariable('companyDetails')->value['TypeCompanyLevel3']=='GovernmentOffice'){?>SELECTED<?php }?> value="GovernmentOffice">Government Office</option><option <?php if ($_smarty_tpl->getVariable('companyDetails')->value['TypeCompanyLevel3']=='PostOffice'){?>SELECTED<?php }?> value="PostOffice">Post Office</option></select></div></div><div id='LBBeautyBranch' <?php if ($_smarty_tpl->getVariable('companyDetails')->value['TypeCompanyLevel2']!='HealthAndBeautyBusiness'){?>style="display: none;"<?php }?>><div class="form-group"><!-- Local Business Type Branch | if "HealthAndBeautyBusiness" selected --><label for="TypeBeautyBusiness" class="">Choose More Specific Health/Beauty Business (If applicable)</label><select id="TypeBeautyBusiness" name="TypeBeautyBusiness" class="form-control" onchange="$('#EditTypeCompanyLevel3').val($('#TypeBeautyBusiness').val());schemaVisible();"><option value="">-- Select --</option><option <?php if ($_smarty_tpl->getVariable('companyDetails')->value['TypeCompanyLevel3']=='HealthAndBeautyBusiness'){?>SELECTED<?php }?> value="HealthAndBeautyBusiness">Health/Beauty Business</option><option <?php if ($_smarty_tpl->getVariable('companyDetails')->value['TypeCompanyLevel3']=='BeautySalon'){?>SELECTED<?php }?> value="BeautySalon">Beauty Salon</option><option <?php if ($_smarty_tpl->getVariable('companyDetails')->value['TypeCompanyLevel3']=='DaySpa'){?>SELECTED<?php }?> value="DaySpa">Day Spa</option><option <?php if ($_smarty_tpl->getVariable('companyDetails')->value['TypeCompanyLevel3']=='HairSalon'){?>SELECTED<?php }?> value="HairSalon">Hair Salon</option><option <?php if ($_smarty_tpl->getVariable('companyDetails')->value['TypeCompanyLevel3']=='HealthClub'){?>SELECTED<?php }?> value="HealthClub">Health Club</option><option <?php if ($_smarty_tpl->getVariable('companyDetails')->value['TypeCompanyLevel3']=='NailSalon'){?>SELECTED<?php }?> value="NailSalon">Nail Salon</option><option <?php if ($_smarty_tpl->getVariable('companyDetails')->value['TypeCompanyLevel3']=='TattooParlor'){?>SELECTED<?php }?> value="TattooParlor">Tattoo Parlor</option></select></div></div><div id='LBConstructBranch' <?php if ($_smarty_tpl->getVariable('companyDetails')->value['TypeCompanyLevel2']!='HomeAndConstructionBusiness'){?>style="display: none;"<?php }?>><div class="form-group"><!-- Local Business Type Branch | if "HomeAndConstructionBusiness" selected --><label for="TypeConstructBusiness" class="">Choose More Specific Home/Construction Business (If applicable)</label><select id="TypeConstructBusiness" name="TypeConstructBusiness" class="form-control" onchange="$('#EditTypeCompanyLevel3').val($('#TypeConstructBusiness').val());schemaVisible();"><option value="">-- Select --</option><option <?php if ($_smarty_tpl->getVariable('companyDetails')->value['TypeCompanyLevel3']=='HomeAndConstructionBusiness'){?>SELECTED<?php }?> value="HomeAndConstructionBusiness">Home/Construction Business</option><option <?php if ($_smarty_tpl->getVariable('companyDetails')->value['TypeCompanyLevel3']=='Electrician'){?>SELECTED<?php }?> value="Electrician">Electrician</option><option <?php if ($_smarty_tpl->getVariable('companyDetails')->value['TypeCompanyLevel3']=='GeneralContractor'){?>SELECTED<?php }?> value="GeneralContractor">General Contractor</option><option <?php if ($_smarty_tpl->getVariable('companyDetails')->value['TypeCompanyLevel3']=='HVACBusiness'){?>SELECTED<?php }?> value="HVACBusiness">HVAC Business</option><option <?php if ($_smarty_tpl->getVariable('companyDetails')->value['TypeCompanyLevel3']=='HousePainter'){?>SELECTED<?php }?> value="HousePainter">House Painter</option><option <?php if ($_smarty_tpl->getVariable('companyDetails')->value['TypeCompanyLevel3']=='Locksmith'){?>SELECTED<?php }?> value="Locksmith">Locksmith</option><option <?php if ($_smarty_tpl->getVariable('companyDetails')->value['TypeCompanyLevel3']=='MovingCompany'){?>SELECTED<?php }?> value="MovingCompany">Moving Company</option><option <?php if ($_smarty_tpl->getVariable('companyDetails')->value['TypeCompanyLevel3']=='Plumber'){?>SELECTED<?php }?> value="Plumber">Plumber</option><option <?php if ($_smarty_tpl->getVariable('companyDetails')->value['TypeCompanyLevel3']=='RoofingContractor'){?>SELECTED<?php }?> value="RoofingContractor">Roofing Contractor</option></select></div></div><div id='LBLegalBranch' <?php if ($_smarty_tpl->getVariable('companyDetails')->value['TypeCompanyLevel2']!='LegalService'){?>style="display: none;"<?php }?>><div class="form-group"><!-- Local Business Type Branch | if "LegalService" selected --><label for="TypeLegalBusiness" class="">Choose More Specific Legal Service (If applicable)</label><select id="TypeLegalBusiness" name="TypeLegalBusiness" class="form-control" onchange="$('#EditTypeCompanyLevel3').val($('#TypeLegalBusiness').val());schemaVisible();"><option value="">-- Select --</option><option <?php if ($_smarty_tpl->getVariable('companyDetails')->value['TypeCompanyLevel3']=='LegalService'){?>SELECTED<?php }?> value="LegalService">Legal Service</option><option <?php if ($_smarty_tpl->getVariable('companyDetails')->value['TypeCompanyLevel3']=='Notary'){?>SELECTED<?php }?> value="Notary">Notary</option></select></div></div><div id='LBLodgingBranch' <?php if ($_smarty_tpl->getVariable('companyDetails')->value['TypeCompanyLevel2']!='LodgingBusiness'){?>style="display: none;"<?php }?>><div class="form-group"><!-- Local Business Type Branch | if "LodgingBusiness" selected --><label for="TypeLodgingBusiness" class="">Choose More Specific Lodging Business (If applicable)</label><select id="TypeLodgingBusiness" name="TypeLodgingBusiness" class="form-control" onchange="$('#EditTypeCompanyLevel3').val($('#TypeLodgingBusiness').val());schemaVisible();"><option value="">-- Select --</option><option <?php if ($_smarty_tpl->getVariable('companyDetails')->value['TypeCompanyLevel3']=='LodgingBusiness'){?>SELECTED<?php }?> value="LodgingBusiness">Lodging Business</option><option <?php if ($_smarty_tpl->getVariable('companyDetails')->value['TypeCompanyLevel3']=='BedAndBreakfast'){?>SELECTED<?php }?> value="BedAndBreakfast">Bed and Breakfast</option><option <?php if ($_smarty_tpl->getVariable('companyDetails')->value['TypeCompanyLevel3']=='Campground'){?>SELECTED<?php }?> value="Campground">Campground</option><option <?php if ($_smarty_tpl->getVariable('companyDetails')->value['TypeCompanyLevel3']=='Hostel'){?>SELECTED<?php }?> value="Hostel">Hostel</option><option <?php if ($_smarty_tpl->getVariable('companyDetails')->value['TypeCompanyLevel3']=='Hotel'){?>SELECTED<?php }?> value="Hotel">Hotel</option><option <?php if ($_smarty_tpl->getVariable('companyDetails')->value['TypeCompanyLevel3']=='Motel'){?>SELECTED<?php }?> value="Motel">Motel</option><option <?php if ($_smarty_tpl->getVariable('companyDetails')->value['TypeCompanyLevel3']=='Resort'){?>SELECTED<?php }?> value="Resort">Resort</option></select></div></div><div id='LBMedBranch' <?php if ($_smarty_tpl->getVariable('companyDetails')->value['TypeCompanyLevel2']!='MedicalBusiness'){?>style="display: none;"<?php }?>><div class="form-group"><!-- Local Business Type Branch | if "MedicalBusiness" selected --><label for="TypeMedBusiness" class="">Choose More Specific Medical Business (If applicable)</label><select id="TypeMedBusiness" name="TypeMedBusiness" class="form-control" onchange="$('#EditTypeCompanyLevel3').val($('#TypeMedBusiness').val());schemaVisible();"><option value="">-- Select --</option><option <?php if ($_smarty_tpl->getVariable('companyDetails')->value['TypeCompanyLevel3']=='MedicalBusiness'){?>SELECTED<?php }?> value="MedicalBusiness">Medical Business</option><option <?php if ($_smarty_tpl->getVariable('companyDetails')->value['TypeCompanyLevel3']=='Dentist'){?>SELECTED<?php }?> value="Dentist">Dentist</option><option <?php if ($_smarty_tpl->getVariable('companyDetails')->value['TypeCompanyLevel3']=='Optician'){?>SELECTED<?php }?> value="Optician">Optician</option><option <?php if ($_smarty_tpl->getVariable('companyDetails')->value['TypeCompanyLevel3']=='Pharmacy'){?>SELECTED<?php }?> value="Pharmacy">Pharmacy</option></select></div></div><div id='LBClinicBranch' <?php if ($_smarty_tpl->getVariable('companyDetails')->value['TypeCompanyLevel2']!='MedicalClinic'){?>style="display: none;"<?php }?>><div class="form-group"><!-- Local Business Type Branch | if "MedicalClinic" selected --><label for="TypeClinicBusiness" class="">Choose More Specific Medical Clinic (If applicable)</label><select id="TypeClinicBusiness" name="TypeClinicBusiness" class="form-control" onchange="$('#EditTypeCompanyLevel3').val($('#TypeClinicBusiness').val());schemaVisible();"><option value="">-- Select --</option><option <?php if ($_smarty_tpl->getVariable('companyDetails')->value['TypeCompanyLevel3']=='MedicalClinic'){?>SELECTED<?php }?> value="MedicalClinic">Medical Clinic</option><option <?php if ($_smarty_tpl->getVariable('companyDetails')->value['TypeCompanyLevel3']=='Hospital'){?>SELECTED<?php }?> value="Hospital">Hospital</option><option <?php if ($_smarty_tpl->getVariable('companyDetails')->value['TypeCompanyLevel3']=='Physician'){?>SELECTED<?php }?> value="Physician">Physician</option></select></div></div><div id='LBSportBranch' <?php if ($_smarty_tpl->getVariable('companyDetails')->value['TypeCompanyLevel2']!='SportsActivityLocation'){?>style="display: none;"<?php }?>><div class="form-group"><!-- Local Business Type Branch | if "SportsActivityLocation" selected --><label for="TypeSportBusiness" class="">Choose More Specific Sports Activity Location (If applicable)</label><select id="TypeSportBusiness" name="TypeSportBusiness" class="form-control" onchange="$('#EditTypeCompanyLevel3').val($('#TypeSportBusiness').val());schemaVisible();"><option value="">-- Select --</option><option <?php if ($_smarty_tpl->getVariable('companyDetails')->value['TypeCompanyLevel3']=='SportsActivityLocation'){?>SELECTED<?php }?> value="SportsActivityLocation">Sports Activity Location</option><option <?php if ($_smarty_tpl->getVariable('companyDetails')->value['TypeCompanyLevel3']=='BowlingAlley'){?>SELECTED<?php }?> value="BowlingAlley">Bowling Alley</option><option <?php if ($_smarty_tpl->getVariable('companyDetails')->value['TypeCompanyLevel3']=='ExerciseGym'){?>SELECTED<?php }?> value="ExerciseGym">Exercise Gym</option><option <?php if ($_smarty_tpl->getVariable('companyDetails')->value['TypeCompanyLevel3']=='GolfCourse'){?>SELECTED<?php }?> value="GolfCourse">Golf Course</option><option <?php if ($_smarty_tpl->getVariable('companyDetails')->value['TypeCompanyLevel3']=='HealthClub'){?>SELECTED<?php }?> value="HealthClub">Health Club</option><option <?php if ($_smarty_tpl->getVariable('companyDetails')->value['TypeCompanyLevel3']=='PublicSwimmingPool'){?>SELECTED<?php }?> value="PublicSwimmingPool">Public Swimming Pool</option><option <?php if ($_smarty_tpl->getVariable('companyDetails')->value['TypeCompanyLevel3']=='SkiResort'){?>SELECTED<?php }?> value="SkiResort">Ski Resort</option><option <?php if ($_smarty_tpl->getVariable('companyDetails')->value['TypeCompanyLevel3']=='SportsClub'){?>SELECTED<?php }?> value="SportsClub">Sports Club</option><option <?php if ($_smarty_tpl->getVariable('companyDetails')->value['TypeCompanyLevel3']=='StadiumOrArena'){?>SELECTED<?php }?> value="StadiumOrArena">Stadium/Arena</option><option <?php if ($_smarty_tpl->getVariable('companyDetails')->value['TypeCompanyLevel3']=='TennisComplex'){?>SELECTED<?php }?> value="TennisComplex">Tennis Complex</option></select></div></div><div id='LBStoreBranch' <?php if ($_smarty_tpl->getVariable('companyDetails')->value['TypeCompanyLevel2']!='Store'){?>style="display: none;"<?php }?>><div class="form-group"><!-- Local Business Type Branch | if "Store" selected --><label for="TypeStoreBusiness" class="">Choose More Specific Store Business (If applicable)</label><select id="TypeStoreBusiness" name="TypeStoreBusiness" class="form-control" onchange="$('#EditTypeCompanyLevel3').val($('#TypeStoreBusiness').val());schemaVisible();"><option value="">-- Select --</option><option <?php if ($_smarty_tpl->getVariable('companyDetails')->value['TypeCompanyLevel3']=='Store'){?>SELECTED<?php }?> value="Store">Store</option><option <?php if ($_smarty_tpl->getVariable('companyDetails')->value['TypeCompanyLevel3']=='AutoPartsStore'){?>SELECTED<?php }?> value="AutoPartsStore">Auto Parts Store</option><option <?php if ($_smarty_tpl->getVariable('companyDetails')->value['TypeCompanyLevel3']=='BikeStore'){?>SELECTED<?php }?> value="BikeStore">Bicycle Shop</option><option <?php if ($_smarty_tpl->getVariable('companyDetails')->value['TypeCompanyLevel3']=='BookStore'){?>SELECTED<?php }?> value="BookStore">Book Store</option><option <?php if ($_smarty_tpl->getVariable('companyDetails')->value['TypeCompanyLevel3']=='ClothingStore'){?>SELECTED<?php }?> value="ClothingStore">Clothing Store</option><option <?php if ($_smarty_tpl->getVariable('companyDetails')->value['TypeCompanyLevel3']=='ComputerStore'){?>SELECTED<?php }?> value="ComputerStore">Computer Store</option><option <?php if ($_smarty_tpl->getVariable('companyDetails')->value['TypeCompanyLevel3']=='ConvenienceStore'){?>SELECTED<?php }?> value="ConvenienceStore">Convenience Store</option><option <?php if ($_smarty_tpl->getVariable('companyDetails')->value['TypeCompanyLevel3']=='DepartmentStore'){?>SELECTED<?php }?> value="DepartmentStore">Department Store</option><option <?php if ($_smarty_tpl->getVariable('companyDetails')->value['TypeCompanyLevel3']=='ElectronicsStore'){?>SELECTED<?php }?> value="ElectronicsStore">Electronics Store</option><option <?php if ($_smarty_tpl->getVariable('companyDetails')->value['TypeCompanyLevel3']=='Florist'){?>SELECTED<?php }?> value="Florist">Florist</option><option <?php if ($_smarty_tpl->getVariable('companyDetails')->value['TypeCompanyLevel3']=='FurnitureStore'){?>SELECTED<?php }?> value="FurnitureStore">Furniture Store</option><option <?php if ($_smarty_tpl->getVariable('companyDetails')->value['TypeCompanyLevel3']=='GardenStore'){?>SELECTED<?php }?> value="GardenStore">Garden Store</option><option <?php if ($_smarty_tpl->getVariable('companyDetails')->value['TypeCompanyLevel3']=='GroceryStore'){?>SELECTED<?php }?> value="GroceryStore">Grocery Store</option><option <?php if ($_smarty_tpl->getVariable('companyDetails')->value['TypeCompanyLevel3']=='HardwareStore'){?>SELECTED<?php }?> value="HardwareStore">Hardware Store</option><option <?php if ($_smarty_tpl->getVariable('companyDetails')->value['TypeCompanyLevel3']=='HobbyShop'){?>SELECTED<?php }?> value="HobbyShop">Hobby Shop</option><option <?php if ($_smarty_tpl->getVariable('companyDetails')->value['TypeCompanyLevel3']=='HomeGoodsStore'){?>SELECTED<?php }?> value="HomeGoodsStore">Home/Goods Store</option><option <?php if ($_smarty_tpl->getVariable('companyDetails')->value['TypeCompanyLevel3']=='JewelryStore'){?>SELECTED<?php }?> value="JewelryStore">Jewelry Store</option><option <?php if ($_smarty_tpl->getVariable('companyDetails')->value['TypeCompanyLevel3']=='LiquorStore'){?>SELECTED<?php }?> value="LiquorStore">Liquor Store</option><option <?php if ($_smarty_tpl->getVariable('companyDetails')->value['TypeCompanyLevel3']=='MensClothingStore'){?>SELECTED<?php }?> value="MensClothingStore">Mens Clothing Store</option><option <?php if ($_smarty_tpl->getVariable('companyDetails')->value['TypeCompanyLevel3']=='MobilePhoneStore'){?>SELECTED<?php }?> value="MobilePhoneStore">Mobile Phone Store</option><option <?php if ($_smarty_tpl->getVariable('companyDetails')->value['TypeCompanyLevel3']=='MovieRentalStore'){?>SELECTED<?php }?> value="MovieRentalStore">Movie Rental Store</option><option <?php if ($_smarty_tpl->getVariable('companyDetails')->value['TypeCompanyLevel3']=='MusicStore'){?>SELECTED<?php }?> value="MusicStore">Music Store</option><option <?php if ($_smarty_tpl->getVariable('companyDetails')->value['TypeCompanyLevel3']=='OfficeEquipmentStore'){?>SELECTED<?php }?> value="OfficeEquipmentStore">Office Supplies Store</option><option <?php if ($_smarty_tpl->getVariable('companyDetails')->value['TypeCompanyLevel3']=='OutletStore'){?>SELECTED<?php }?> value="OutletStore">Outlet Store</option><option <?php if ($_smarty_tpl->getVariable('companyDetails')->value['TypeCompanyLevel3']=='PawnShop'){?>SELECTED<?php }?> value="PawnShop">Pawn Shop</option><option <?php if ($_smarty_tpl->getVariable('companyDetails')->value['TypeCompanyLevel3']=='PetStore'){?>SELECTED<?php }?> value="PetStore">Pet Store</option><option <?php if ($_smarty_tpl->getVariable('companyDetails')->value['TypeCompanyLevel3']=='ShoeStore'){?>SELECTED<?php }?> value="ShoeStore">Shoe Store</option><option <?php if ($_smarty_tpl->getVariable('companyDetails')->value['TypeCompanyLevel3']=='SportingGoodsStore'){?>SELECTED<?php }?> value="SportingGoodsStore">Sporting Goods Store</option><option <?php if ($_smarty_tpl->getVariable('companyDetails')->value['TypeCompanyLevel3']=='TireShop'){?>SELECTED<?php }?> value="TireShop">Tire Shop</option><option <?php if ($_smarty_tpl->getVariable('companyDetails')->value['TypeCompanyLevel3']=='ToyStore'){?>SELECTED<?php }?> value="ToyStore">Toy Store</option><option <?php if ($_smarty_tpl->getVariable('companyDetails')->value['TypeCompanyLevel3']=='WholesaleStore'){?>SELECTED<?php }?> value="WholesaleStore">Wholesale Store</option></select></div></div></div><div class="form-group"><button form='EditCompany' class="btn btn-warning mgt10 pull-left" type="submit">UPDATE/SAVE YOUR COMPANY</button><div style="clear:both;"></div></div></details><details class="accordion"><summary class="heading">Audience</summary><div class="form-group"><label for="EditContentAudience1">Content Audience Type 1</label><input id="form-control-3" class="form-control" placeholder="Content Audience 1" name="EditContentAudience1" type="text" value="<?php echo $_smarty_tpl->getVariable('companyDetails')->value['ContentAudience1'];?>
"></div><div class="form-group"><label for="EditContentAudience2">Content Audience Type 2</label><input id="form-control-3" class="form-control" placeholder="Content Audience 2" name="EditContentAudience2" type="text" value="<?php echo $_smarty_tpl->getVariable('companyDetails')->value['ContentAudience2'];?>
"></div><div class="form-group"><label for="EditContentAudience3">Content Audience Type 3</label><input id="form-control-3" class="form-control" placeholder="Content Audience 3" name="EditContentAudience3" type="text" value="<?php echo $_smarty_tpl->getVariable('companyDetails')->value['ContentAudience3'];?>
"></div><div class="form-group"><button form='EditCompany' class="btn btn-warning mgt10 pull-left" type="submit">UPDATE/SAVE YOUR COMPANY</button><div style="clear:both;"></div></div></details><details class="accordion"><summary class="heading">Contact Info</summary><div class="form-group"><label for="EditAddress">Address</label><input id="form-control-3" class="form-control" placeholder="Address" name="EditAddress" type="text" value="<?php echo $_smarty_tpl->getVariable('companyDetails')->value['Address'];?>
"></div><div class="form-group"><label for="EditCity">City</label><input id="form-control-3" class="form-control" placeholder="City" name="EditCity" type="text" value="<?php echo $_smarty_tpl->getVariable('companyDetails')->value['City'];?>
"></div><div class="form-group"><label for="EditState">State</label><input id="form-control-3" class="form-control" placeholder="State" name="EditState" type="text" value="<?php echo $_smarty_tpl->getVariable('companyDetails')->value['State'];?>
"></div><div class="form-group"><label for="EditZip">Zip</label><input id="form-control-3" class="form-control" placeholder="Zip" name="EditZip" type="text" value="<?php echo $_smarty_tpl->getVariable('companyDetails')->value['Zip'];?>
"></div><div class="form-group"><label for="EditCountry">Country</label><input id="form-control-3" class="form-control" placeholder="Country" name="EditCountry" type="text" value="<?php echo $_smarty_tpl->getVariable('companyDetails')->value['Country'];?>
"></div><div class="form-group"><label for="EditPhone">Phone</label><input id="form-control-3" class="form-control" placeholder="Phone" name="EditPhone" type="text" value="<?php echo $_smarty_tpl->getVariable('companyDetails')->value['Phone'];?>
"></div><div class="form-group"><label for="EditPhoneLink">Phone (Link)</label><input id="form-control-3" class="form-control" placeholder="Phone (Link)" name="EditPhoneLink" type="text" value="<?php echo $_smarty_tpl->getVariable('companyDetails')->value['PhoneLink'];?>
"></div><div class="form-group"><label for="EditEmail">Email</label><input id="form-control-3" class="form-control" placeholder="Email" name="EditEmail" type="text" value="<?php echo $_smarty_tpl->getVariable('companyDetails')->value['Email'];?>
"></div><div class="form-group"><label for="EditFax">Fax</label><input id="form-control-3" class="form-control" placeholder="Fax" name="EditFax" type="text" value="<?php echo $_smarty_tpl->getVariable('companyDetails')->value['Fax'];?>
"></div><div class="form-group"><label for="EditContactPhone">Contact Phone</label><input id="form-control-3" class="form-control" placeholder="Contact Phone" name="EditContactPhone" type="text" value="<?php echo $_smarty_tpl->getVariable('companyDetails')->value['ContactPhone'];?>
"></div><div class="form-group"><label for="EditLanguage1">Language 1</label><input id="form-control-3" class="form-control" placeholder="Language 1" name="EditLanguage1" type="text" value="<?php echo $_smarty_tpl->getVariable('companyDetails')->value['Language1'];?>
"></div><div class="form-group"><label for="EditLanguage2">Language 2</label><input id="form-control-3" class="form-control" placeholder="Language 2" name="EditLanguage2" type="text" value="<?php echo $_smarty_tpl->getVariable('companyDetails')->value['Language2'];?>
"></div><div class="form-group"><button form='EditCompany' class="btn btn-warning mgt10 pull-left" type="submit">UPDATE/SAVE YOUR COMPANY</button><div style="clear:both;"></div></div></details><details class="accordion"><summary class="heading">Social Media</summary><div class="form-group"><label for="EditFacebookURL">Facebook URL</label><input id="form-control-3" class="form-control" placeholder="Facebook URL" name="EditFacebookURL" type="text" value="<?php echo $_smarty_tpl->getVariable('companyDetails')->value['FacebookURL'];?>
"></div><div class="form-group"><label for="EditTwitterURL">Twitter URL</label><input id="form-control-3" class="form-control" placeholder="Twitter URL" name="EditTwitterURL" type="text" value="<?php echo $_smarty_tpl->getVariable('companyDetails')->value['TwitterURL'];?>
"></div><div class="form-group"><label for="EditYoutubeURL">Youtube URL</label><input id="form-control-3" class="form-control" placeholder="Youtube URL" name="EditYoutubeURL" type="text" value="<?php echo $_smarty_tpl->getVariable('companyDetails')->value['YoutubeURL'];?>
"></div><div class="form-group"><label for="EditInstagramURL">Instagram URL</label><input id="form-control-3" class="form-control" placeholder="Instagram URL" name="EditInstagramURL" type="text" value="<?php echo $_smarty_tpl->getVariable('companyDetails')->value['InstagramURL'];?>
"></div><div class="form-group"><label for="EditLinkedInURL">LinkedIn URL</label><input id="form-control-3" class="form-control" placeholder="LinkedIn URL" name="EditLinkedInURL" type="text" value="<?php echo $_smarty_tpl->getVariable('companyDetails')->value['LinkedInURL'];?>
"></div><div class="form-group"><label for="EditPinterestURL">Pinterest URL</label><input id="form-control-3" class="form-control" placeholder="Pinterest URL" name="EditPinterestURL" type="text" value="<?php echo $_smarty_tpl->getVariable('companyDetails')->value['PinterestURL'];?>
"></div><div class="form-group"><button form='EditCompany' class="btn btn-warning mgt10 pull-left" type="submit">UPDATE/SAVE YOUR COMPANY</button><div style="clear:both;"></div></div></details><details class="accordion"><summary class="heading">Logo</summary><div><input type="button" id="upload-btn1" class="btn btn-default clearfix" value="UPLOAD 1x1 LOGO" /><span class="pdl8 vertalignm"><i>Must be .jpg, .png, or .gif (200KB max file size).</i></span><div id="errormsg1" class="clearfix redtext"></div><div id="pic-progress-wrap1" class="progress-wrap mgt10 mgb10"></div><div id="picbox1" class="clear pdt0 pdb10"></div></div>
								      <script>
								        function safe_tags( str ) {
								        return String( str )
								        .replace( /&/g, '&amp;' )
								        .replace( /"/g, '&quot;' )
								        .replace( /'/g, '&#39;' )
								        .replace( /</g, '&lt;' )
								        .replace( />/g, '&gt;' );
								        }
								        var btn1 = document.getElementById('upload-btn1'),
								        wrap1 = document.getElementById('pic-progress-wrap1'),
								        picBox1 = document.getElementById('picbox1'),
								        errBox1 = document.getElementById('errormsg1'),
								        feedImage1 = document.getElementById('EditLogoOneByOne');
								        var uploader1 = new ss.SimpleUpload({
								        button: btn1,
								        url: '/ajax/adminuploader.php',
								        progressUrl: '/ajax/adminuploadprogress.php',
								        name: 'uploadfile',
								        data: {customname: "<?php echo $_smarty_tpl->getVariable('companyDetails')->value['CompanyID'];?>
1x1", dirname: "company"},
								        multiple: true,
								        maxUploads: 2,
								        maxSize: 210,
								        allowedExtensions: ['jpg', 'jpeg', 'png', 'gif'],
								        accept: 'image/*',
								        hoverClass: 'btn-hover',
								        focusClass: 'active',
								        disabledClass: 'disabled',
								        responseType: 'json',
								        onExtError: function(filename, extension) {
								        alert(filename + ' is not a permitted file type.'+"\n\n"+' Only png, jpg, and gif files are allowed.');
								        },
								        onSizeError: function(filename, fileSize) {
								        alert(filename + ' has a file size that is too big. 200KB is the max file size for a featured article image. Reduce the file size of your image and try again... Thanks!');
								        },
								        onSubmit: function(filename, ext) {
								        var prog1 = document.createElement('div'),
								        outer1 = document.createElement('div'),
								        bar1 = document.createElement('div'),
								        size1 = document.createElement('div');
								        prog1.className = 'prog';
								        size1.className = 'size';
								        outer1.className = 'progress progress-striped active';
								        bar1.className = 'progress-bar progress-bar-success';
								        outer1.appendChild(bar1);
								        prog1.innerHTML = '<span style="vertical-align:middle;">'+safe_tags(filename)+' - </span>';
								        prog1.appendChild(size1);
								        prog1.appendChild(outer1);
								        wrap1.appendChild(prog1); // 'wrap' is an element on the page
								        this.setProgressBar(bar1);
								        this.setProgressContainer(prog1);
								        this.setFileSizeBox(size1);
								        errBox1.innerHTML = '';
								        btn1.value = 'UPLOAD 1x1 LOGO';
								        },
								        startXHR: function() {
								        // Dynamically add a "Cancel" button to be displayed when upload begins
								        // By doing it here ensures that it will only be added in browses which
								        // support cancelling uploads
								        var abort1 = document.createElement('button');
								        wrap1.appendChild(abort1);
								        abort1.className = 'btn btn-small btn-info';
								        abort1.innerHTML = 'Cancel';
								        // Adds click event listener that will cancel the upload
								        // The second argument is whether the button should be removed after the upload
								        // true = yes, remove abort button after upload
								        // false/default = do not remove
								        this.setAbortBtn(abort1, true);
								        },
								        onComplete: function(filename, response) {
								        if (!response) {
								        errBox1.innerHTML = 'Unable to upload file';
								        return;
								        }
								        if (response.success === true) {
									        //alert(response.file);
									        $('#EditLogoOneByOne').val('/img/search/company/'+response.file);
								        
								        } else {
								        if (response.msg)  {
								        errBox1.innerHTML = response.msg;
								        } else {
								        errBox1.innerHTML = 'Unable to upload file';
								        }
								        }
								        }
								        });
								      </script>
								      <div class="row"><div class="<?php echo $_smarty_tpl->getVariable('Columns12')->value;?>
"><div class="form-group"><label for="EditLogoOneByOne" class="">Logo 1x1</label><input type='text' class='text-input form-control' id='EditLogoOneByOne' name='EditLogoOneByOne' value='<?php echo $_smarty_tpl->getVariable('companyDetails')->value['LogoOneByOne'];?>
' /></div></div></div><div><input type="button" id="upload-btn2" class="btn btn-default clearfix" value="UPLOAD 4x3 LOGO" /><span class="pdl8 vertalignm"><i>Must be .jpg, .png, or .gif (200KB max file size).</i></span><div id="errormsg2" class="clearfix redtext"></div><div id="pic-progress-wrap2" class="progress-wrap mgt10 mgb10"></div><div id="picbox2" class="clear pdt0 pdb10"></div></div>
								      <script>
								        var btn2 = document.getElementById('upload-btn2'),
								        wrap2 = document.getElementById('pic-progress-wrap2'),
								        picBox2 = document.getElementById('picbox2'),
								        errBox2 = document.getElementById('errormsg2'),
								        feedImage2 = document.getElementById('EditLogoFourByThree');
								        var uploader2 = new ss.SimpleUpload({
								        button: btn2,
								        url: '/ajax/adminuploader.php',
								        progressUrl: '/ajax/adminuploadprogress.php',
								        name: 'uploadfile',
								        data: {customname: "<?php echo $_smarty_tpl->getVariable('companyDetails')->value['CompanyID'];?>
4x3", dirname: "company"},
								        multiple: true,
								        maxUploads: 2,
								        maxSize: 210,
								        allowedExtensions: ['jpg', 'jpeg', 'png', 'gif'],
								        accept: 'image/*',
								        hoverClass: 'btn-hover',
								        focusClass: 'active',
								        disabledClass: 'disabled',
								        responseType: 'json',
								        onExtError: function(filename, extension) {
								        alert(filename + ' is not a permitted file type.'+"\n\n"+' Only png, jpg, and gif files are allowed.');
								        },
								        onSizeError: function(filename, fileSize) {
								        alert(filename + ' has a file size that is too big. 200KB is the max file size for a featured article image. Reduce the file size of your image and try again... Thanks!');
								        },
								        onSubmit: function(filename, ext) {
								        var prog2 = document.createElement('div'),
								        outer2 = document.createElement('div'),
								        bar2 = document.createElement('div'),
								        size2 = document.createElement('div');
								        prog2.className = 'prog';
								        size2.className = 'size';
								        outer2.className = 'progress progress-striped active';
								        bar2.className = 'progress-bar progress-bar-success';
								        outer2.appendChild(bar2);
								        prog2.innerHTML = '<span style="vertical-align:middle;">'+safe_tags(filename)+' - </span>';
								        prog2.appendChild(size2);
								        prog2.appendChild(outer2);
								        wrap2.appendChild(prog2); // 'wrap' is an element on the page
								        this.setProgressBar(bar2);
								        this.setProgressContainer(prog2);
								        this.setFileSizeBox(size2);
								        errBox2.innerHTML = '';
								        btn2.value = 'UPLOAD 4x3 LOGO';
								        },
								        startXHR: function() {
								        // Dynamically add a "Cancel" button to be displayed when upload begins
								        // By doing it here ensures that it will only be added in browses which
								        // support cancelling uploads
								        var abort2 = document.createElement('button');
								        wrap2.appendChild(abort2);
								        abort2.className = 'btn btn-small btn-info';
								        abort2.innerHTML = 'Cancel';
								        // Adds click event listener that will cancel the upload
								        // The second argument is whether the button should be removed after the upload
								        // true = yes, remove abort button after upload
								        // false/default = do not remove
								        this.setAbortBtn(abort2, true);
								        },
								        onComplete: function(filename, response) {
								        if (!response) {
								        errBox2.innerHTML = 'Unable to upload file';
								        return;
								        }
								        if (response.success === true) {
								        //feedImage2.value = '/img/search/company/'+response.file;
								        	$('#EditLogoFourByThree').val('/img/search/company/'+response.file);
								        } else {
								        if (response.msg)  {
								        errBox2.innerHTML = response.msg;
								        } else {
								        errBox2.innerHTML = 'Unable to upload file';
								        }
								        }
								        }
								        });
								      </script>
								      <div class="row"><div class="<?php echo $_smarty_tpl->getVariable('Columns12')->value;?>
"><div class="form-group"><label for="EditLogoFourByThree" class="">Logo 4x3</label><input type='text' class='text-input form-control' id='EditLogoFourByThree' name='EditLogoFourByThree' value='<?php echo $_smarty_tpl->getVariable('companyDetails')->value['LogoFourByThree'];?>
' /></div></div></div><div><input type="button" id="upload-btn3" class="btn btn-default clearfix" value="UPLOAD 16x9 LOGO" /><span class="pdl8 vertalignm"><i>Must be .jpg, .png, or .gif (200KB max file size).</i></span><div id="errormsg3" class="clearfix redtext"></div><div id="pic-progress-wrap3" class="progress-wrap mgt10 mgb10"></div><div id="picbox3" class="clear pdt0 pdb10"></div></div>
										<script>
											var btn3 = document.getElementById('upload-btn3'),
											wrap3 = document.getElementById('pic-progress-wrap3'),
											picBox3 = document.getElementById('picbox3'),
											errBox3 = document.getElementById('errormsg3'),
											feedImage3 = document.getElementById('EditLogoSixteenByNine');
											var uploader3 = new ss.SimpleUpload({
											button: btn3,
											url: '/ajax/adminuploader.php',
											progressUrl: '/ajax/adminuploadprogress.php',
											name: 'uploadfile',
											data: {customname: "<?php echo $_smarty_tpl->getVariable('companyDetails')->value['CompanyID'];?>
16x9", dirname: "company"},
											multiple: true,
											maxUploads: 2,
											maxSize: 210,
											allowedExtensions: ['jpg', 'jpeg', 'png', 'gif'],
											accept: 'image/*',
											hoverClass: 'btn-hover',
											focusClass: 'active',
											disabledClass: 'disabled',
											responseType: 'json',
											onExtError: function(filename, extension) {
											alert(filename + ' is not a permitted file type.'+"\n\n"+' Only png, jpg, and gif files are allowed.');
											},
											onSizeError: function(filename, fileSize) {
											alert(filename + ' has a file size that is too big. 200KB is the max file size for a featured article image. Reduce the file size of your image and try again... Thanks!');
											},
											onSubmit: function(filename, ext) {
											var prog3 = document.createElement('div'),
											outer3 = document.createElement('div'),
											bar3 = document.createElement('div'),
											size3 = document.createElement('div');
											prog3.className = 'prog';
											size3.className = 'size';
											outer3.className = 'progress progress-striped active';
											bar3.className = 'progress-bar progress-bar-success';
											outer3.appendChild(bar3);
											prog3.innerHTML = '<span style="vertical-align:middle;">'+safe_tags(filename)+' - </span>';
											prog3.appendChild(size3);
											prog3.appendChild(outer3);
											wrap3.appendChild(prog3); // 'wrap' is an element on the page
											this.setProgressBar(bar3);
											this.setProgressContainer(prog3);
											this.setFileSizeBox(size3);
											errBox3.innerHTML = '';
											btn3.value = 'UPLOAD 16x9 LOGO';
											},
											startXHR: function() {
											// Dynamically add a "Cancel" button to be displayed when upload begins
											// By doing it here ensures that it will only be added in browses which
											// support cancelling uploads
											var abort3 = document.createElement('button');
											wrap3.appendChild(abort3);
											abort3.className = 'btn btn-small btn-info';
											abort3.innerHTML = 'Cancel';
											// Adds click event listener that will cancel the upload
											// The second argument is whether the button should be removed after the upload
											// true = yes, remove abort button after upload
											// false/default = do not remove
											this.setAbortBtn(abort3, true);
											},
											onComplete: function(filename, response) {
											if (!response) {
											errBox3.innerHTML = 'Unable to upload file';
											return;
											}
											if (response.success === true) {
												//feedImage3.value = '/img/search/company/'+response.file;
												$('#EditLogoSixteenByNine').val('/img/search/company/'+response.file);
											} else {
											if (response.msg)  {
											errBox3.innerHTML = response.msg;
											} else {
											errBox3.innerHTML = 'Unable to upload file';
											}
											}
											}
											});
										</script>
										<div class="row"><div class="<?php echo $_smarty_tpl->getVariable('Columns12')->value;?>
"><div class="form-group"><label for="EditLogoSixteenByNine" class="">Logo 16x9</label><input type='text' class='text-input form-control' id='EditLogoSixteenByNine' name='EditLogoSixteenByNine' value='<?php echo $_smarty_tpl->getVariable('companyDetails')->value['LogoSixteenByNine'];?>
' /></div></div></div><div class="form-group"><button form='EditCompany' class="btn btn-warning mgt10 pull-left" type="submit">UPDATE/SAVE YOUR COMPANY</button><div style="clear:both;"></div></div></details><details class="accordion"><summary class="heading">Tracking</summary><div class="form-group"><label for="EditGoogleVerification">Google Verification</label><input id="form-control-3" class="form-control" placeholder="Google Verification" name="EditGoogleVerification" type="text" value="<?php echo $_smarty_tpl->getVariable('companyDetails')->value['GoogleVerification'];?>
"></div><div class="form-group"><label for="EditAnalyticsID">Analytics Tracking ID</label><input id="form-control-3" class="form-control" placeholder="Analytics Tracking ID" name="EditAnalyticsID" type="text" value="<?php echo $_smarty_tpl->getVariable('companyDetails')->value['AnalyticsID'];?>
"></div><div class="form-group"><label for="EditAnalyticsAPIID">Analytics Google API ID</label><input id="form-control-3" class="form-control" placeholder="Analytics API ID" name="EditAnalyticsAPIID" type="text" value="<?php echo $_smarty_tpl->getVariable('companyDetails')->value['AnalyticsAPIID'];?>
"></div><div class="form-group"><label for="EditFacebookPixel">Facebook Pixel</label><input id="form-control-3" class="form-control" placeholder="Facebook Pixel" name="EditFacebookPixel" type="text" value="<?php echo $_smarty_tpl->getVariable('companyDetails')->value['FacebookPixel'];?>
"></div><div class="form-group"><label for="EditRecaptchaKey">Recaptcha Key</label><input id="form-control-3" class="form-control" placeholder="Recaptcha Key" name="EditRecaptchaKey" type="text" value="<?php echo $_smarty_tpl->getVariable('companyDetails')->value['RecaptchaKey'];?>
"></div><div class="form-group"><label for="EditRecaptchaSecret">Recaptcha Secret</label><input id="form-control-3" class="form-control" placeholder="Recaptcha Secret" name="EditRecaptchaSecret" type="text" value="<?php echo $_smarty_tpl->getVariable('companyDetails')->value['RecaptchaSecret'];?>
"></div><div class="form-group"><button form='EditCompany' class="btn btn-warning mgt10 pull-left" type="submit">UPDATE/SAVE YOUR COMPANY</button><div style="clear:both;"></div></div></details></div>						</form></div></div></div></div></div><div style='position:relative;clear:both;'></div></div>
<script type='text/javascript'>
	//initProfileUploader(<?php echo $_smarty_tpl->getVariable('companyDetails')->value['CompanyID'];?>
);
</script>

<script type='text/javascript'>

</script>

<?php $_template = new Smarty_Internal_Template("/core/back/backfooter.tpl", $_smarty_tpl->smarty, $_smarty_tpl, $_smarty_tpl->cache_id, $_smarty_tpl->compile_id, null, null);
 echo $_template->getRenderedTemplate();?><?php $_template->updateParentVariables(0);?><?php unset($_template);?>