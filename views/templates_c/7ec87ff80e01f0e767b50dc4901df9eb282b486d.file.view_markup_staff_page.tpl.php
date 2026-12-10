<?php /* Smarty version Smarty3-RC3, created on 2023-10-15 09:15:03
         compiled from "/var/www/html/soulegria/views/templates/custom/front/markup/view_markup_staff_page.tpl" */ ?>
<?php /*%%SmartyHeaderCode:252371467652c01f7798934-46447928%%*/if(!defined('SMARTY_DIR')) exit('no direct access allowed');
$_smarty_tpl->decodeProperties(array (
  'file_dependency' => 
  array (
    '7ec87ff80e01f0e767b50dc4901df9eb282b486d' => 
    array (
      0 => '/var/www/html/soulegria/views/templates/custom/front/markup/view_markup_staff_page.tpl',
      1 => 1696914983,
    ),
  ),
  'nocache_hash' => '252371467652c01f7798934-46447928',
  'function' => 
  array (
  ),
  'has_nocache_code' => false,
)); /*/%%SmartyHeaderCode%%*/?>
<?php if (!is_callable('smarty_modifier_default')) include '/var/www/html/soulegria/views/libs/plugins/modifier.default.php';
if (!is_callable('smarty_modifier_replace')) include '/var/www/html/soulegria/views/libs/plugins/modifier.replace.php';
?>
<script type="application/ld+json">
	{
		"@context":"https://schema.org",
		"@graph": [
			{
				"@type":"WebSite",
				"@id":"<?php echo $_smarty_tpl->getVariable('THEFULLURL')->value;?>
#website",
				"url":"<?php echo $_smarty_tpl->getVariable('THEFULLURL')->value;?>
",
				"name":"<?php echo $_smarty_tpl->getVariable('CompanyName')->value;?>
"
			},
			{
				"@type":"AboutPage",
				"@id":"<?php echo $_smarty_tpl->getVariable('THEFULLURL')->value;?>
staff/#aboutpage",
				"url":"<?php echo $_smarty_tpl->getVariable('THEFULLURL')->value;?>
staff/",
				"name":"<?php echo $_smarty_tpl->getVariable('CompanyName')->value;?>
 Staff",
				"inLanguage":"en-US",
				"description":"Meet the <?php echo $_smarty_tpl->getVariable('CompanyName')->value;?>
 team. Here you will find the company contributors who make it all happen!",
				"specialty":[
					"<?php echo $_smarty_tpl->getVariable('CompanySpecialty1')->value;?>
","<?php echo $_smarty_tpl->getVariable('CompanySpecialty2')->value;?>
","<?php echo $_smarty_tpl->getVariable('CompanySpecialty3')->value;?>
"
				],
				"isPartOf":{
					"@id":"<?php echo $_smarty_tpl->getVariable('THEFULLURL')->value;?>
#website"
				},
				"hasPart":[
					
					<?php  $_smarty_tpl->tpl_vars['staffMember'] = new Smarty_Variable;
 $_from = $_smarty_tpl->getVariable('staffList')->value; if (!is_array($_from) && !is_object($_from)) { settype($_from, 'array');}
 $_smarty_tpl->tpl_vars['staffMember']->total=($_from instanceof Traversable)?iterator_count($_from):count($_from);
 $_smarty_tpl->tpl_vars['staffMember']->iteration=0;
if (count($_from) > 0){
    foreach ($_from as $_smarty_tpl->tpl_vars['staffMember']->key => $_smarty_tpl->tpl_vars['staffMember']->value){
 $_smarty_tpl->tpl_vars['staffMember']->iteration++;
 $_smarty_tpl->tpl_vars['staffMember']->last = $_smarty_tpl->tpl_vars['staffMember']->iteration === $_smarty_tpl->tpl_vars['staffMember']->total;
?>
					<?php $_smarty_tpl->tpl_vars["hasSocial"] = new Smarty_variable(($_smarty_tpl->tpl_vars['staffMember']->value['TwitterURL']!='')||$_smarty_tpl->tpl_vars['staffMember']->value['InstaURL']!=''||$_smarty_tpl->tpl_vars['staffMember']->value['FacebookURL']!=''||$_smarty_tpl->tpl_vars['staffMember']->value['LinkedURL']!='', null, null);?>
					<?php ob_start();?><?php echo $_smarty_tpl->getVariable('SocMedFacebookFull')->value;?>
<?php $_tmp1=ob_get_clean();?><?php $_smarty_tpl->tpl_vars["userFacebook"] = new Smarty_variable(smarty_modifier_default($_smarty_tpl->tpl_vars['staffMember']->value['FacebookURL'],$_tmp1), null, null);?>
					<?php $_smarty_tpl->tpl_vars["userTwitter"] = new Smarty_variable($_smarty_tpl->tpl_vars['staffMember']->value['TwitterURL'], null, null);?>
					<?php $_smarty_tpl->tpl_vars["userInstagram"] = new Smarty_variable($_smarty_tpl->tpl_vars['staffMember']->value['InstaURL'], null, null);?>
					<?php $_smarty_tpl->tpl_vars["userLinkedIn"] = new Smarty_variable($_smarty_tpl->tpl_vars['staffMember']->value['LinkedURL'], null, null);?>
					
					{
						"@type":"ProfilePage",
						"url":"<?php echo $_smarty_tpl->tpl_vars['staffMember']->value['AuthorURL'];?>
",
						"about":{
							"@type":"Person",
							"name":"<?php echo $_smarty_tpl->tpl_vars['staffMember']->value['FirstName'];?>
 <?php echo $_smarty_tpl->tpl_vars['staffMember']->value['LastName'];?>
",
							"jobTitle":"<?php echo smarty_modifier_default($_smarty_tpl->tpl_vars['staffMember']->value['JobTitle'],'Employee');?>
",
							"image":{
								"@type":"ImageObject",
								"url":"<?php echo smarty_modifier_default($_smarty_tpl->tpl_vars['staffMember']->value['ImageURL'],'/img/staff-avatar.svg');?>
",
								"width": 500,
								"height": 500
							},
							"worksFor":"<?php echo $_smarty_tpl->getVariable('CompanyName')->value;?>
"
							<?php if ($_smarty_tpl->getVariable('hasSocial')->value){?>,
							"sameAs":["<?php echo $_smarty_tpl->getVariable('userFacebook')->value;?>
","<?php echo $_smarty_tpl->getVariable('userTwitter')->value;?>
","<?php echo $_smarty_tpl->getVariable('userInstagram')->value;?>
","<?php echo $_smarty_tpl->getVariable('userLinkedIn')->value;?>
"]
							<?php }?>
						}
					}<?php if ($_smarty_tpl->tpl_vars['staffMember']->last){?><?php }else{ ?>,<?php }?>
					<?php }} ?>
				],
				"publisher":{
					"@id":"<?php echo $_smarty_tpl->getVariable('THEFULLURL')->value;?>
#organization"
				},
				"breadcrumb":{
					"@id":"<?php echo $_smarty_tpl->getVariable('THEFULLURL')->value;?>
staff/#breadcrumblist"
				}
			},
			{
				"@type":"BreadcrumbList",
				"@id":"<?php echo $_smarty_tpl->getVariable('THEFULLURL')->value;?>
staff/#breadcrumblist",
				"itemListElement":[
					{
						"@type":"ListItem",
						"position":1,
						"item":{
							"@type":"Organization",
							"@id":"<?php echo $_smarty_tpl->getVariable('THEFULLURL')->value;?>
#organization",
							"url":"<?php echo $_smarty_tpl->getVariable('THEFULLURL')->value;?>
",
							"name":"<?php echo $_smarty_tpl->getVariable('CompanyName')->value;?>
",
							"logo":{
								"@type":"ImageObject",
								"url":[
									"<?php echo $_smarty_tpl->getVariable('Logo1x1')->value;?>
",
									"<?php echo $_smarty_tpl->getVariable('Logo4x3')->value;?>
",
									"<?php echo $_smarty_tpl->getVariable('Logo16x9')->value;?>
"
								]
							}
						}
					},
					{
						"@type":"ListItem",
						"position":2,
						"item":{
							"@id":"<?php echo $_smarty_tpl->getVariable('THEFULLURL')->value;?>
staff/",
							"name":"<?php echo $_smarty_tpl->getVariable('CompanyName')->value;?>
 Staff"
						}
					}
				]
			}
		]
	}
</script>


<meta property="og:site_name" content="<?php echo $_smarty_tpl->getVariable('CompanyName')->value;?>
"/>
<meta property="og:locale" content="en_US"/>
<meta property="og:type" content="website"/>
<meta property="og:url" content="<?php echo $_smarty_tpl->getVariable('THEFULLURL')->value;?>
staff/"/>
<meta property="og:title" content="<?php echo $_smarty_tpl->getVariable('CompanyName')->value;?>
 Staff"/>
<meta property="og:image" content="<?php echo $_smarty_tpl->getVariable('ImgPlaceholder')->value;?>
"/>
<meta property="og:image:secure_url" content="<?php echo $_smarty_tpl->getVariable('ImgPlaceholder')->value;?>
"/>
<meta property="og:image:width" content="850"/>
<meta property="og:image:height" content="475"/>
<meta property="og:image:type" content="image/jpeg" />
<meta property="og:image:alt" content="<?php echo $_smarty_tpl->getVariable('CompanyName')->value;?>
 Staff"/>
<meta property="og:description" content="Meet the <?php echo $_smarty_tpl->getVariable('CompanyName')->value;?>
 team. Here you will find the company contributors who make it all happen!"/>
<meta property="fb:app_id" content="<?php echo $_smarty_tpl->getVariable('FacebookAppID')->value;?>
" />

<meta name="twitter:card" content="summary"/>
<meta name="twitter:site" content="<?php echo smarty_modifier_replace($_smarty_tpl->getVariable('SocMedTwitterFull')->value,'https://twitter.com/','@');?>
"/>
<meta name="twitter:title" content="<?php echo $_smarty_tpl->getVariable('CompanyName')->value;?>
 Staff"/>
<meta name="twitter:image" content="<?php echo $_smarty_tpl->getVariable('ImgPlaceholder')->value;?>
"/>
<meta name="twitter:image:alt" content="<?php echo $_smarty_tpl->getVariable('CompanyName')->value;?>
 Staff"/>
<meta name="twitter:description" content="Meet the <?php echo $_smarty_tpl->getVariable('CompanyName')->value;?>
 team. Here you will find the company contributors who make it all happen!"/>