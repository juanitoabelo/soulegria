<?php /* Smarty version Smarty3-RC3, created on 2023-10-15 09:14:59
         compiled from "/var/www/html/soulegria/views/templates/custom/front/markup/view_markup_geocategory_page.tpl" */ ?>
<?php /*%%SmartyHeaderCode:1694518685652c01f3088dc1-52004857%%*/if(!defined('SMARTY_DIR')) exit('no direct access allowed');
$_smarty_tpl->decodeProperties(array (
  'file_dependency' => 
  array (
    'b5d275760d022dc08cd52a3712442a5ec0607adc' => 
    array (
      0 => '/var/www/html/soulegria/views/templates/custom/front/markup/view_markup_geocategory_page.tpl',
      1 => 1696914981,
    ),
  ),
  'nocache_hash' => '1694518685652c01f3088dc1-52004857',
  'function' => 
  array (
  ),
  'has_nocache_code' => false,
)); /*/%%SmartyHeaderCode%%*/?>
<?php if (!is_callable('smarty_modifier_replace')) include '/var/www/html/soulegria/views/libs/plugins/modifier.replace.php';
?><?php if ($_smarty_tpl->getVariable('parentPage')->value){?>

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
g/<?php echo $_smarty_tpl->getVariable('domainKey')->value;?>
/#webpage",
				"url":"<?php echo $_smarty_tpl->getVariable('THEFULLURL')->value;?>
g/<?php echo $_smarty_tpl->getVariable('domainKey')->value;?>
/",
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
				<?php echo $_smarty_tpl->getVariable('AudienceScript')->value;?>
,
				"primaryImageOfPage":{
					"@type":"ImageObject",
					"url":"<?php echo $_smarty_tpl->getVariable('FullUrlNoSlash')->value;?>
<?php echo $_smarty_tpl->getVariable('seoImageUrl')->value;?>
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
g/<?php echo $_smarty_tpl->getVariable('domainKey')->value;?>
/#breadcrumblist"
				}
			},
			{
				"@type":"BreadcrumbList",
				"@id":"<?php echo $_smarty_tpl->getVariable('THEFULLURL')->value;?>
g/<?php echo $_smarty_tpl->getVariable('domainKey')->value;?>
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
g/<?php echo $_smarty_tpl->getVariable('domainKey')->value;?>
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
<meta property="og:type" content="website"/>
<meta property="og:url" content="<?php echo $_smarty_tpl->getVariable('THEFULLURL')->value;?>
g/<?php echo $_smarty_tpl->getVariable('domainKey')->value;?>
/"/>
<meta property="og:title" content="<?php echo $_smarty_tpl->getVariable('pageTitle')->value;?>
"/>
<meta property="og:image" content="<?php echo $_smarty_tpl->getVariable('FullUrlNoSlash')->value;?>
<?php echo $_smarty_tpl->getVariable('seoImageUrl')->value;?>
"/>
<meta property="og:image:secure_url" content="<?php echo $_smarty_tpl->getVariable('FullUrlNoSlash')->value;?>
<?php echo $_smarty_tpl->getVariable('seoImageUrl')->value;?>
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
<?php echo $_smarty_tpl->getVariable('seoImageUrl')->value;?>
"/>
<meta name="twitter:image:alt" content="<?php echo $_smarty_tpl->getVariable('pageTitle')->value;?>
"/>

<?php }else{ ?>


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
g/<?php echo $_smarty_tpl->getVariable('domainKey')->value;?>
/<?php echo $_smarty_tpl->getVariable('regionDomainKey')->value;?>
/#webpage",
				"url":"<?php echo $_smarty_tpl->getVariable('THEFULLURL')->value;?>
g/<?php echo $_smarty_tpl->getVariable('domainKey')->value;?>
/<?php echo $_smarty_tpl->getVariable('regionDomainKey')->value;?>
/",
				"name":"<?php echo $_smarty_tpl->getVariable('pageTitle')->value;?>
 <?php echo $_smarty_tpl->getVariable('region')->value;?>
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
				<?php echo $_smarty_tpl->getVariable('AudienceScriptRegion')->value;?>
,
				"primaryImageOfPage":{
					"@type":"ImageObject",
					"url":"<?php echo $_smarty_tpl->getVariable('FullUrlNoSlash')->value;?>
<?php echo $_smarty_tpl->getVariable('seoImageUrl')->value;?>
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
g/<?php echo $_smarty_tpl->getVariable('domainKey')->value;?>
/<?php echo $_smarty_tpl->getVariable('regionDomainKey')->value;?>
/#breadcrumblist"
				}
			},
			{
				"@type":"BreadcrumbList",
				"@id":"<?php echo $_smarty_tpl->getVariable('THEFULLURL')->value;?>
g/<?php echo $_smarty_tpl->getVariable('domainKey')->value;?>
/<?php echo $_smarty_tpl->getVariable('regionDomainKey')->value;?>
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
g/<?php echo $_smarty_tpl->getVariable('domainKey')->value;?>
/",
							"name":"<?php echo $_smarty_tpl->getVariable('pageTitle')->value;?>
"
						}
					},
					{
						"@type":"ListItem",
						"position":3,
						"item":{
							<?php if ($_smarty_tpl->getVariable('cityPage')->value){?>
							"@id":"<?php echo $_smarty_tpl->getVariable('statelink')->value;?>
",
							"name":"<?php echo $_smarty_tpl->getVariable('pageTitle')->value;?>
 <?php echo $_smarty_tpl->getVariable('regionStateAbbrev')->value;?>
 State"
							<?php }else{ ?>
							"@id":"<?php echo $_smarty_tpl->getVariable('THEFULLURL')->value;?>
g/<?php echo $_smarty_tpl->getVariable('domainKey')->value;?>
/<?php echo $_smarty_tpl->getVariable('regionDomainKey')->value;?>
/",
							"name":"<?php echo $_smarty_tpl->getVariable('pageTitle')->value;?>
 <?php echo $_smarty_tpl->getVariable('region')->value;?>
"
							<?php }?>
						}
					}<?php if ($_smarty_tpl->getVariable('cityPage')->value){?>,
					{
						"@type":"ListItem",
						"position":4,
						"item":{
							"@id":"<?php echo $_smarty_tpl->getVariable('THEFULLURL')->value;?>
g/<?php echo $_smarty_tpl->getVariable('domainKey')->value;?>
/<?php echo $_smarty_tpl->getVariable('regionDomainKey')->value;?>
/",
							"name":"<?php echo $_smarty_tpl->getVariable('pageTitle')->value;?>
 <?php echo $_smarty_tpl->getVariable('region')->value;?>
"
						}
					}<?php }?>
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
g/<?php echo $_smarty_tpl->getVariable('domainKey')->value;?>
/<?php echo $_smarty_tpl->getVariable('regionDomainKey')->value;?>
/"/>
<meta property="og:title" content="<?php echo $_smarty_tpl->getVariable('pageTitle')->value;?>
 <?php echo $_smarty_tpl->getVariable('region')->value;?>
"/>
<meta property="og:image" content="<?php echo $_smarty_tpl->getVariable('FullUrlNoSlash')->value;?>
<?php echo $_smarty_tpl->getVariable('seoImageUrl')->value;?>
"/>
<meta property="og:image:secure_url" content="<?php echo $_smarty_tpl->getVariable('FullUrlNoSlash')->value;?>
<?php echo $_smarty_tpl->getVariable('seoImageUrl')->value;?>
"/>
<meta property="og:image:width" content="850"/>
<meta property="og:image:height" content="475"/>
<meta property="og:image:type" content="image/jpeg" />
<meta property="og:image:alt" content="<?php echo $_smarty_tpl->getVariable('pageTitle')->value;?>
 <?php echo $_smarty_tpl->getVariable('region')->value;?>
"/>
<meta property="og:description" content="<?php echo $_smarty_tpl->getVariable('pageDescription')->value;?>
"/>
<meta property="fb:app_id" content="<?php echo $_smarty_tpl->getVariable('FacebookAppID')->value;?>
" />

<meta name="twitter:card" content="summary"/>
<meta name="twitter:site" content="<?php echo smarty_modifier_replace($_smarty_tpl->getVariable('SocMedTwitterFull')->value,'https://twitter.com/','@');?>
"/>
<meta name="twitter:title" content="<?php echo $_smarty_tpl->getVariable('pageTitle')->value;?>
 <?php echo $_smarty_tpl->getVariable('region')->value;?>
"/>
<meta name="twitter:description" content="<?php echo $_smarty_tpl->getVariable('pageDescription')->value;?>
"/>
<meta name="twitter:image" content="<?php echo $_smarty_tpl->getVariable('FullUrlNoSlash')->value;?>
<?php echo $_smarty_tpl->getVariable('seoImageUrl')->value;?>
"/>
<meta name="twitter:image:alt" content="<?php echo $_smarty_tpl->getVariable('pageTitle')->value;?>
 <?php echo $_smarty_tpl->getVariable('region')->value;?>
"/>
<?php }?>