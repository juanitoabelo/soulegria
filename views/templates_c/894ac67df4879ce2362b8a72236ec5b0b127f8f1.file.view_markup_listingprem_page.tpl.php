<?php /* Smarty version Smarty3-RC3, created on 2020-01-17 10:18:28
         compiled from "/var/www/html/canopy/views/templates/custom/front/markup/view_markup_listingprem_page.tpl" */ ?>
<?php /*%%SmartyHeaderCode:2753508675e21ec64e848d3-62535168%%*/if(!defined('SMARTY_DIR')) exit('no direct access allowed');
$_smarty_tpl->decodeProperties(array (
  'file_dependency' => 
  array (
    '894ac67df4879ce2362b8a72236ec5b0b127f8f1' => 
    array (
      0 => '/var/www/html/canopy/views/templates/custom/front/markup/view_markup_listingprem_page.tpl',
      1 => 1578979335,
    ),
  ),
  'nocache_hash' => '2753508675e21ec64e848d3-62535168',
  'function' => 
  array (
  ),
  'has_nocache_code' => false,
)); /*/%%SmartyHeaderCode%%*/?>
<?php if (!is_callable('smarty_modifier_replace')) include '/var/www/html/canopy/views/libs/plugins/modifier.replace.php';
if (!is_callable('smarty_modifier_default')) include '/var/www/html/canopy/views/libs/plugins/modifier.default.php';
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
				"@type":"ProfilePage",
				"@id":"<?php echo $_smarty_tpl->getVariable('FullUrlNoSlash')->value;?>
<?php echo $_smarty_tpl->getVariable('listingURL')->value;?>
#profilepage",
				"url":"<?php echo $_smarty_tpl->getVariable('FullUrlNoSlash')->value;?>
<?php echo $_smarty_tpl->getVariable('listingURL')->value;?>
",
				"name":"<?php echo $_smarty_tpl->getVariable('listingTitle')->value;?>
",
				"inLanguage":"en-US",
				"description":"<?php echo $_smarty_tpl->getVariable('listingDescription')->value;?>
",
				"about":{
					"@type":"Thing",
					"name":[
						"aviation jobs and careers",
						"flight training",
						"pilot licensure"
					]
				},
				"provider":{
					"@type":"School",
					"name":"<?php echo $_smarty_tpl->getVariable('listingTitle')->value;?>
",
					"url":"<?php echo $_smarty_tpl->getVariable('listingWebsite')->value;?>
",
					<?php if ($_smarty_tpl->getVariable('hasSocial')->value){?>
					"sameAs":[
						"<?php echo $_smarty_tpl->getVariable('listingFacebook')->value;?>
",
						"<?php echo $_smarty_tpl->getVariable('listingInstagram')->value;?>
",
						"<?php echo $_smarty_tpl->getVariable('listingTwitter')->value;?>
",
						"<?php echo $_smarty_tpl->getVariable('listingYouTube')->value;?>
",
						"<?php echo $_smarty_tpl->getVariable('listingLinkedIn')->value;?>
"
					],
					<?php }?>
					"telephone":"<?php echo $_smarty_tpl->getVariable('listingPhone')->value;?>
",
					"logo":{
						"@type":"ImageObject",
						"@id":"<?php echo $_smarty_tpl->getVariable('FullUrlNoSlash')->value;?>
<?php echo $_smarty_tpl->getVariable('listingURL')->value;?>
#logo",
						"url":"<?php echo $_smarty_tpl->getVariable('FullUrlNoSlash')->value;?>
<?php echo $_smarty_tpl->getVariable('listingLogo')->value;?>
",
						"width": 500,
						"height": 500
					},
					"location":{
						"@type":"Place",
						"@id":"<?php echo $_smarty_tpl->getVariable('FullUrlNoSlash')->value;?>
<?php echo $_smarty_tpl->getVariable('listingURL')->value;?>
#place",
						"hasMap":"https://www.google.com/maps/place/<?php echo smarty_modifier_replace($_smarty_tpl->getVariable('listingStreet')->value,' ','+');?>
,<?php echo smarty_modifier_replace($_smarty_tpl->getVariable('listingCity')->value,' ','+');?>
,<?php echo smarty_modifier_replace($_smarty_tpl->getVariable('listingState')->value,' ','+');?>
+<?php echo $_smarty_tpl->getVariable('listingZip')->value;?>
",
						"address":{
							"@type":"PostalAddress",
							"streetAddress":"<?php echo $_smarty_tpl->getVariable('listingStreet')->value;?>
",
							"addressLocality":"<?php echo $_smarty_tpl->getVariable('listingCity')->value;?>
",
							"addressRegion":"<?php echo $_smarty_tpl->getVariable('listingState')->value;?>
",
							"postalCode":"<?php echo $_smarty_tpl->getVariable('listingZip')->value;?>
",
							"addressCountry":"USA"
						}
					},
					"areaServed":{
						"@type":"AdministrativeArea",
						"name":"<?php echo $_smarty_tpl->getVariable('listingState')->value;?>
"
					}
				},
				"contentLocation":{
					"@id":"<?php echo $_smarty_tpl->getVariable('FullUrlNoSlash')->value;?>
<?php echo $_smarty_tpl->getVariable('listingURL')->value;?>
#place"
				},
				<?php echo $_smarty_tpl->getVariable('AudienceScript')->value;?>
,
				"primaryImageOfPage":{
					"@id":"<?php echo $_smarty_tpl->getVariable('FullUrlNoSlash')->value;?>
<?php echo $_smarty_tpl->getVariable('listingURL')->value;?>
#logo"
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
					"@id":"<?php echo $_smarty_tpl->getVariable('FullUrlNoSlash')->value;?>
<?php echo $_smarty_tpl->getVariable('listingURL')->value;?>
#breadcrumblist"
				}
			},
			{
				"@type":"BreadcrumbList",
				"@id":"<?php echo $_smarty_tpl->getVariable('FullUrlNoSlash')->value;?>
<?php echo $_smarty_tpl->getVariable('listingURL')->value;?>
#breadcrumblist",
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
							"@id":"<?php echo $_smarty_tpl->getVariable('FullUrlNoSlash')->value;?>
<?php echo $_smarty_tpl->getVariable('listingURL')->value;?>
",
							"name":"<?php echo $_smarty_tpl->getVariable('listingTitle')->value;?>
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
<meta property="og:url" content="<?php echo $_smarty_tpl->getVariable('FullUrlNoSlash')->value;?>
<?php echo $_smarty_tpl->getVariable('listingURL')->value;?>
"/>
<meta property="og:title" content="<?php echo $_smarty_tpl->getVariable('listingTitle')->value;?>
"/>
<meta property="og:image" content="<?php echo $_smarty_tpl->getVariable('FullUrlNoSlash')->value;?>
<?php echo $_smarty_tpl->getVariable('listingLogo')->value;?>
"/>
<meta property="og:image:secure_url" content="<?php echo $_smarty_tpl->getVariable('FullUrlNoSlash')->value;?>
<?php echo $_smarty_tpl->getVariable('listingLogo')->value;?>
"/>
<meta property="og:image:width" content="500"/>
<meta property="og:image:height" content="500"/>
<meta property="og:image:type" content="image/jpeg" />
<meta property="og:image:alt" content="<?php echo $_smarty_tpl->getVariable('listingTitle')->value;?>
"/>
<meta property="og:description" content="<?php echo $_smarty_tpl->getVariable('pageDescription')->value;?>
"/>
<meta property="fb:app_id" content="<?php echo $_smarty_tpl->getVariable('FacebookAppID')->value;?>
" />

<meta name="twitter:card" content="summary"/>
<meta name="twitter:site" content="<?php ob_start();?><?php echo $_smarty_tpl->getVariable('SocMedTwitterFull')->value;?>
<?php $_tmp1=ob_get_clean();?><?php echo smarty_modifier_default(smarty_modifier_replace($_smarty_tpl->getVariable('listingTwitter')->value,'https://twitter.com/','@'),$_tmp1);?>
"/>
<meta name="twitter:title" content="<?php echo $_smarty_tpl->getVariable('listingTitle')->value;?>
"/>
<meta name="twitter:description" content="<?php echo $_smarty_tpl->getVariable('pageDescription')->value;?>
"/>
<meta name="twitter:image" content="<?php echo $_smarty_tpl->getVariable('FullUrlNoSlash')->value;?>
<?php echo $_smarty_tpl->getVariable('listingLogo')->value;?>
"/>
<meta name="twitter:image:alt" content="<?php echo $_smarty_tpl->getVariable('listingTitle')->value;?>
"/>