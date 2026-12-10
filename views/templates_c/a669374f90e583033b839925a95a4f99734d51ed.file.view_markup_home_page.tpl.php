<?php /* Smarty version Smarty3-RC3, created on 2020-01-17 14:45:03
         compiled from "/var/www/html/canopy/views/templates/custom/front/markup/view_markup_home_page.tpl" */ ?>
<?php /*%%SmartyHeaderCode:11634568565e222adfbab694-92538907%%*/if(!defined('SMARTY_DIR')) exit('no direct access allowed');
$_smarty_tpl->decodeProperties(array (
  'file_dependency' => 
  array (
    'a669374f90e583033b839925a95a4f99734d51ed' => 
    array (
      0 => '/var/www/html/canopy/views/templates/custom/front/markup/view_markup_home_page.tpl',
      1 => 1579297497,
    ),
  ),
  'nocache_hash' => '11634568565e222adfbab694-92538907',
  'function' => 
  array (
  ),
  'has_nocache_code' => false,
)); /*/%%SmartyHeaderCode%%*/?>
<?php if (!is_callable('smarty_modifier_replace')) include '/var/www/html/canopy/views/libs/plugins/modifier.replace.php';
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
				"@type":"WebPage",
				"@id":"<?php echo $_smarty_tpl->getVariable('THEFULLURL')->value;?>
#webpage",
				"url":"<?php echo $_smarty_tpl->getVariable('THEFULLURL')->value;?>
",
				"name":"<?php echo $_smarty_tpl->getVariable('pageTitle')->value;?>
",
				"inLanguage":"en-US",
				"specialty":[
					"<?php echo $_smarty_tpl->getVariable('CompanySpecialty1')->value;?>
",
					"<?php echo $_smarty_tpl->getVariable('CompanySpecialty2')->value;?>
",
					"<?php echo $_smarty_tpl->getVariable('CompanySpecialty3')->value;?>
"
				],
				"description":"<?php echo $_smarty_tpl->getVariable('pageDescription')->value;?>
",
				"lastReviewed":"<?php echo $_smarty_tpl->getVariable('modifiedDate')->value;?>
",
				<?php echo $_smarty_tpl->getVariable('AudienceScript')->value;?>
,
				"primaryImageOfPage":{
					"@type":"ImageObject",
					"url":"<?php echo $_smarty_tpl->getVariable('FullUrlNoSlash')->value;?>
<?php echo $_smarty_tpl->getVariable('featuredImage')->value;?>
",
					"width": 850,
					"height": 475
				},
				"isPartOf":{
					"@id":"<?php echo $_smarty_tpl->getVariable('THEFULLURL')->value;?>
#website"
				},
				"publisher":{
					"@id":"<?php echo $_smarty_tpl->getVariable('THEFULLURL')->value;?>
#website"
				},
				"copyrightHolder":{
					"@id":"<?php echo $_smarty_tpl->getVariable('THEFULLURL')->value;?>
#website"
				}
			}
		]
	}
</script>


<meta property="og:site_name" content="<?php echo $_smarty_tpl->getVariable('CompanyName')->value;?>
"/>
<meta property="og:locale" content="en_US"/>
<meta property="og:type" content="website"/>
<meta property="og:url" content="<?php echo $_smarty_tpl->getVariable('THEFULLURL')->value;?>
"/>
<meta property="og:title" content="<?php echo $_smarty_tpl->getVariable('pageTitle')->value;?>
"/>
<meta property="og:image" content="<?php echo $_smarty_tpl->getVariable('FullUrlNoSlash')->value;?>
<?php echo $_smarty_tpl->getVariable('featuredImage')->value;?>
"/>
<meta property="og:image:secure_url" content="<?php echo $_smarty_tpl->getVariable('FullUrlNoSlash')->value;?>
<?php echo $_smarty_tpl->getVariable('featuredImage')->value;?>
"/>
<meta property="og:image:width" content="850"/>
<meta property="og:image:height" content="475"/>
<meta property="og:image:type" content="image/jpeg" />
<meta property="og:image:alt" content="<?php echo $_smarty_tpl->getVariable('pageTitle')->value;?>
"/>
<meta property="og:description" content="<?php echo $_smarty_tpl->getVariable('pageDescription')->value;?>
"/>
<meta property="fb:app_id" content="<?php echo $_smarty_tpl->getVariable('FacebookAppID')->value;?>
" />

<meta name="twitter:card" content="summary"/>
<meta name="twitter:site" content="<?php echo smarty_modifier_replace($_smarty_tpl->getVariable('SocMedTwitterFull')->value,'https://twitter.com/','@');?>
"/>
<meta name="twitter:title" content="<?php echo $_smarty_tpl->getVariable('pageTitle')->value;?>
"/>
<meta name="twitter:description" content="<?php echo $_smarty_tpl->getVariable('pageDescription')->value;?>
"/>
<meta name="twitter:image" content="<?php echo $_smarty_tpl->getVariable('FullUrlNoSlash')->value;?>
<?php echo $_smarty_tpl->getVariable('featuredImage')->value;?>
"/>
<meta name="twitter:image:alt" content="<?php echo $_smarty_tpl->getVariable('pageTitle')->value;?>
"/>