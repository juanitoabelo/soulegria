<?php /* Smarty version Smarty3-RC3, created on 2023-10-16 02:32:01
         compiled from "/var/www/html/soulegria/views/templates/custom/front/markup/view_markup_author_page.tpl" */ ?>
<?php /*%%SmartyHeaderCode:1558089093652cf50199a027-08079723%%*/if(!defined('SMARTY_DIR')) exit('no direct access allowed');
$_smarty_tpl->decodeProperties(array (
  'file_dependency' => 
  array (
    'b5455bd6c75da2dd963ee2faad1f9652941361df' => 
    array (
      0 => '/var/www/html/soulegria/views/templates/custom/front/markup/view_markup_author_page.tpl',
      1 => 1696914979,
    ),
  ),
  'nocache_hash' => '1558089093652cf50199a027-08079723',
  'function' => 
  array (
  ),
  'has_nocache_code' => false,
)); /*/%%SmartyHeaderCode%%*/?>
<?php if (!is_callable('smarty_modifier_default')) include '/var/www/html/soulegria/views/libs/plugins/modifier.default.php';
if (!is_callable('smarty_modifier_strip')) include '/var/www/html/soulegria/views/libs/plugins/modifier.strip.php';
if (!is_callable('smarty_modifier_strip_tags')) include '/var/www/html/soulegria/views/libs/plugins/modifier.strip_tags.php';
if (!is_callable('smarty_modifier_truncate')) include '/var/www/html/soulegria/views/libs/plugins/modifier.truncate.php';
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
				"@type":"ProfilePage",
				"@id":"<?php echo $_smarty_tpl->getVariable('FullUrlNoSlash')->value;?>
<?php echo $_smarty_tpl->getVariable('userURL')->value;?>
#profilepage",
				"url":"<?php echo $_smarty_tpl->getVariable('FullUrlNoSlash')->value;?>
<?php echo $_smarty_tpl->getVariable('userURL')->value;?>
",
				"name":"<?php echo $_smarty_tpl->getVariable('userFullName')->value;?>
",
				"inLanguage":"en-US",
				"relatedLink":"<?php echo $_smarty_tpl->getVariable('THEFULLURL')->value;?>
staff/",
				"specialty":[
					"<?php echo $_smarty_tpl->getVariable('CompanySpecialty1')->value;?>
",
					"<?php echo $_smarty_tpl->getVariable('CompanySpecialty2')->value;?>
",
					"<?php echo $_smarty_tpl->getVariable('CompanySpecialty3')->value;?>
"
				],
				"about":{
					"@type":"Person",
					"url":"<?php echo $_smarty_tpl->getVariable('FullUrlNoSlash')->value;?>
<?php echo $_smarty_tpl->getVariable('userURL')->value;?>
",
					"givenName":"<?php echo $_smarty_tpl->getVariable('userFullName')->value;?>
",
					"jobTitle":"<?php echo smarty_modifier_default($_smarty_tpl->getVariable('userJobTitle')->value,'Content writer');?>
",
					"description":"<?php echo smarty_modifier_truncate(smarty_modifier_strip_tags(smarty_modifier_strip($_smarty_tpl->getVariable('userBio')->value),false),160);?>
",
					"sameAs": [
						"<?php echo $_smarty_tpl->getVariable('userFacebook')->value;?>
",
						"<?php echo $_smarty_tpl->getVariable('userTwitter')->value;?>
",
						"<?php echo $_smarty_tpl->getVariable('userInstagram')->value;?>
",
						"<?php echo $_smarty_tpl->getVariable('userLinkedIn')->value;?>
"
					],
					"image":{
						"@type":"ImageObject",
						"url":"<?php echo $_smarty_tpl->getVariable('userImage')->value;?>
",
						"width": 500,
						"height": 500
					},
					"worksFor":"<?php echo $_smarty_tpl->getVariable('CompanyName')->value;?>
"
				},
				"isPartOf":{
					"@id":"<?php echo $_smarty_tpl->getVariable('THEFULLURL')->value;?>
#website"
				},
				"publisher":{
					"@id":"<?php echo $_smarty_tpl->getVariable('THEFULLURL')->value;?>
#organization"
				},
				"breadcrumb":{
					"@id":"<?php echo $_smarty_tpl->getVariable('FullUrlNoSlash')->value;?>
<?php echo $_smarty_tpl->getVariable('userURL')->value;?>
#breadcrumblist"
				}
			},
			{
				"@type":"BreadcrumbList",
				"@id":"<?php echo $_smarty_tpl->getVariable('FullUrlNoSlash')->value;?>
<?php echo $_smarty_tpl->getVariable('userURL')->value;?>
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
<?php echo $_smarty_tpl->getVariable('userURL')->value;?>
",
							"name":"<?php echo $_smarty_tpl->getVariable('userFullName')->value;?>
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
<meta property="og:type" content="profile"/>
<meta property="og:url" content="<?php echo $_smarty_tpl->getVariable('FullUrlNoSlash')->value;?>
<?php echo $_smarty_tpl->getVariable('userURL')->value;?>
"/>
<meta property="og:title" content="<?php echo $_smarty_tpl->getVariable('userFullName')->value;?>
"/>
<meta property="profile:first_name" content="<?php echo $_smarty_tpl->getVariable('userFirstName')->value;?>
"/>
<meta property="profile:last_name" content="<?php echo $_smarty_tpl->getVariable('userLastName')->value;?>
"/>
<meta property="og:image" content="<?php echo $_smarty_tpl->getVariable('FullUrlNoSlash')->value;?>
<?php echo $_smarty_tpl->getVariable('userImage')->value;?>
"/>
<meta property="og:image:secure_url" content="<?php echo $_smarty_tpl->getVariable('FullUrlNoSlash')->value;?>
<?php echo $_smarty_tpl->getVariable('userImage')->value;?>
"/>
<meta property="og:image:width" content="500"/>
<meta property="og:image:height" content="500"/>
<meta property="og:image:type" content="image/jpeg" />
<meta property="og:image:alt" content="<?php echo $_smarty_tpl->getVariable('userFullName')->value;?>
"/>
<meta property="og:description" content="<?php echo smarty_modifier_default(smarty_modifier_truncate(smarty_modifier_strip_tags($_smarty_tpl->getVariable('userBio')->value,false),160),'Currently, this user has not published any biographical information.');?>
"/>
<meta property="fb:app_id" content="<?php echo $_smarty_tpl->getVariable('FacebookAppID')->value;?>
" />

<meta name="twitter:card" content="summary"/>
<meta name="twitter:site:id" content="<?php echo smarty_modifier_replace($_smarty_tpl->getVariable('userTwitter')->value,'https://twitter.com/','@');?>
"/>
<meta name="twitter:title" content="<?php echo $_smarty_tpl->getVariable('userFullName')->value;?>
"/>
<meta name="twitter:description" content="<?php echo smarty_modifier_default(smarty_modifier_truncate(smarty_modifier_strip_tags($_smarty_tpl->getVariable('userBio')->value,false),160),'Currently, this user has not published any biographical information.');?>
"/>
<meta name="twitter:image" content="<?php echo $_smarty_tpl->getVariable('FullUrlNoSlash')->value;?>
<?php echo $_smarty_tpl->getVariable('userImage')->value;?>
"/>
<meta name="twitter:image:alt" content="<?php echo $_smarty_tpl->getVariable('userFullName')->value;?>
"/>