<?php /* Smarty version Smarty3-RC3, created on 2023-10-15 09:15:02
         compiled from "/var/www/html/soulegria/views/templates/custom/front/markup/view_markup_contact_page.tpl" */ ?>
<?php /*%%SmartyHeaderCode:569783526652c01f62452d3-33494030%%*/if(!defined('SMARTY_DIR')) exit('no direct access allowed');
$_smarty_tpl->decodeProperties(array (
  'file_dependency' => 
  array (
    '11f1e66ef8978ad33c61941b269182ead0e3909f' => 
    array (
      0 => '/var/www/html/soulegria/views/templates/custom/front/markup/view_markup_contact_page.tpl',
      1 => 1696914986,
    ),
  ),
  'nocache_hash' => '569783526652c01f62452d3-33494030',
  'function' => 
  array (
  ),
  'has_nocache_code' => false,
)); /*/%%SmartyHeaderCode%%*/?>
<?php if (!is_callable('smarty_modifier_replace')) include '/var/www/html/soulegria/views/libs/plugins/modifier.replace.php';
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
				"@type":"ContactPage",
				"@id":"<?php echo $_smarty_tpl->getVariable('THEFULLURL')->value;?>
contact/#contactpage",
				"url":"<?php echo $_smarty_tpl->getVariable('THEFULLURL')->value;?>
contact/",
				"name":"Contact Us",
				"inLanguage":"en-US",
				"description":"Contact <?php echo $_smarty_tpl->getVariable('CompanyName')->value;?>
 today with any of your questions, feedback or concerns. If you prefer talking to a representative, call us at <?php echo $_smarty_tpl->getVariable('CompanyPhone')->value;?>
.",
				"specialty":[
					"<?php echo $_smarty_tpl->getVariable('CompanySpecialty1')->value;?>
",
					"<?php echo $_smarty_tpl->getVariable('CompanySpecialty2')->value;?>
",
					"<?php echo $_smarty_tpl->getVariable('CompanySpecialty3')->value;?>
"
				],
				<?php echo $_smarty_tpl->getVariable('AudienceScript')->value;?>
,
				"contentLocation":{
					"@type":"Place",
					"telephone":"<?php echo $_smarty_tpl->getVariable('CompanyPhoneLink')->value;?>
",
					"address":{
						"@type":"PostalAddress",
						"streetAddress":"<?php echo $_smarty_tpl->getVariable('CompanyStreet')->value;?>
",
						"addressLocality":"<?php echo $_smarty_tpl->getVariable('CompanyCity')->value;?>
",
						"addressRegion":"<?php echo $_smarty_tpl->getVariable('CompanyState')->value;?>
",
						"postalCode":"<?php echo $_smarty_tpl->getVariable('CompanyZip')->value;?>
",
						"addressCountry":{
							"@type":"Country",
							"name":"<?php echo $_smarty_tpl->getVariable('CompanyCountry')->value;?>
"
						}
					},
					"hasMap":{
						"@type":"Map",
						"url":"<?php echo $_smarty_tpl->getVariable('CompanyMapLink')->value;?>
"
					}
				},
				"mainContentOfPage":{
					"@type":"WebPageElement",
					"url":"<?php echo $_smarty_tpl->getVariable('THEFULLURL')->value;?>
contact/#<?php echo $_smarty_tpl->getVariable('FormName')->value;?>
",
					"name":"<?php echo $_smarty_tpl->getVariable('FormName')->value;?>
 form"
				},
				"potentialAction":{
					"@type":"InteractAction",
					"url":"<?php echo $_smarty_tpl->getVariable('THEFULLURL')->value;?>
contact/#<?php echo $_smarty_tpl->getVariable('FormName')->value;?>
",
					"target":{
						"@type":"EntryPoint",
						"urlTemplate":"<?php echo $_smarty_tpl->getVariable('FormName')->value;?>
 form"
					}
				},
				"publisher":{
					"@id":"<?php echo $_smarty_tpl->getVariable('THEFULLURL')->value;?>
#organization"
				},
				"isPartOf":{
					"@id":"<?php echo $_smarty_tpl->getVariable('THEFULLURL')->value;?>
#website"
				},
				"copyrightHolder":{
					"@id":"<?php echo $_smarty_tpl->getVariable('THEFULLURL')->value;?>
#website"
				},
				"breadcrumb":{
					"@id":"<?php echo $_smarty_tpl->getVariable('THEFULLURL')->value;?>
contact/#breadcrumblist"
				}
			},
			{
				"@type":"BreadcrumbList",
				"@id":"<?php echo $_smarty_tpl->getVariable('THEFULLURL')->value;?>
contact/#breadcrumblist",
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
contact/",
							"name":"Contact Us"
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
contact/"/>
<meta property="og:title" content="Contact Us"/>
<meta property="og:image" content="<?php echo $_smarty_tpl->getVariable('ImgPlaceholder')->value;?>
"/>
<meta property="og:image:secure_url" content="<?php echo $_smarty_tpl->getVariable('ImgPlaceholder')->value;?>
"/>
<meta property="og:image:width" content="850"/>
<meta property="og:image:height" content="475"/>
<meta property="og:image:type" content="image/jpeg" />
<meta property="og:image:alt" content="Contact Us"/>
<meta property="og:description" content="Contact <?php echo $_smarty_tpl->getVariable('CompanyName')->value;?>
 today with any of your questions, feedback or concerns. If you prefer talking to a representative, call us at <?php echo $_smarty_tpl->getVariable('CompanyPhone')->value;?>
."/>
<meta property="fb:app_id" content="<?php echo $_smarty_tpl->getVariable('FacebookAppID')->value;?>
" />

<meta name="twitter:card" content="summary"/>
<meta name="twitter:site" content="<?php echo smarty_modifier_replace($_smarty_tpl->getVariable('SocMedTwitterFull')->value,'https://twitter.com/','@');?>
"/>
<meta name="twitter:title" content="Contact Us"/>
<meta name="twitter:image" content="<?php echo $_smarty_tpl->getVariable('ImgPlaceholder')->value;?>
"/>
<meta name="twitter:image:alt" content="Contact Us"/>
<meta name="twitter:description" content="Contact <?php echo $_smarty_tpl->getVariable('CompanyName')->value;?>
 today with any of your questions, feedback or concerns. If you prefer talking to a representative, call us at <?php echo $_smarty_tpl->getVariable('CompanyPhone')->value;?>
."/>