<?php /* Smarty version Smarty3-RC3, created on 2020-01-12 03:23:42
         compiled from "/var/www/html/canopy/views/templates/custom/front/markup/view_markup_foundation_page.tpl" */ ?>
<?php /*%%SmartyHeaderCode:19058683635e1af3aeeb6405-33727614%%*/if(!defined('SMARTY_DIR')) exit('no direct access allowed');
$_smarty_tpl->decodeProperties(array (
  'file_dependency' => 
  array (
    '7b2421974dab2b470366a73644e1c8d041fa04dd' => 
    array (
      0 => '/var/www/html/canopy/views/templates/custom/front/markup/view_markup_foundation_page.tpl',
      1 => 1578594932,
    ),
  ),
  'nocache_hash' => '19058683635e1af3aeeb6405-33727614',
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
				"@type":"AboutPage",
				"@id":"<?php echo $_smarty_tpl->getVariable('THEFULLURL')->value;?>
f/<?php echo $_smarty_tpl->getVariable('domainKey')->value;?>
/#aboutpage",
				"url":"<?php echo $_smarty_tpl->getVariable('THEFULLURL')->value;?>
f/<?php echo $_smarty_tpl->getVariable('domainKey')->value;?>
/",
				"name":"<?php echo $_smarty_tpl->getVariable('pageTitle')->value;?>
",
				<?php if ($_smarty_tpl->getVariable('pageSubtitle')->value!=''){?>
				"alternativeHeadline":"<?php echo $_smarty_tpl->getVariable('pageSubtitle')->value;?>
",
				<?php }?>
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
				"datePublished":"<?php echo $_smarty_tpl->getVariable('postDateMarkup')->value;?>
",
				"dateModified":"<?php echo $_smarty_tpl->getVariable('modifiedDateMarkup')->value;?>
",
				"lastReviewed":"<?php echo $_smarty_tpl->getVariable('modifiedDateMarkup')->value;?>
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
f/<?php echo $_smarty_tpl->getVariable('domainKey')->value;?>
/#breadcrumblist"
				}
			},
			{
				"@type":"BreadcrumbList",
				"@id":"<?php echo $_smarty_tpl->getVariable('THEFULLURL')->value;?>
f/<?php echo $_smarty_tpl->getVariable('domainKey')->value;?>
/#breadcrumblist",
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
f/<?php echo $_smarty_tpl->getVariable('domainKey')->value;?>
/",
							"name":"<?php echo $_smarty_tpl->getVariable('pageTitle')->value;?>
"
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
<meta property="og:type" content="article"/>
<meta property="og:url" content="<?php echo $_smarty_tpl->getVariable('THEFULLURL')->value;?>
f/<?php echo $_smarty_tpl->getVariable('domainKey')->value;?>
/"/>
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