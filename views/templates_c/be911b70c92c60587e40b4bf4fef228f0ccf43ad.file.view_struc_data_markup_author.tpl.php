<?php /* Smarty version Smarty3-RC3, created on 2020-01-03 19:17:38
         compiled from "/var/www/html/canopy/views/templates/custom/front/view_struc_data_markup_author.tpl" */ ?>
<?php /*%%SmartyHeaderCode:13474380345e0ff5c28436e0-47819721%%*/if(!defined('SMARTY_DIR')) exit('no direct access allowed');
$_smarty_tpl->decodeProperties(array (
  'file_dependency' => 
  array (
    'be911b70c92c60587e40b4bf4fef228f0ccf43ad' => 
    array (
      0 => '/var/www/html/canopy/views/templates/custom/front/view_struc_data_markup_author.tpl',
      1 => 1578104246,
    ),
  ),
  'nocache_hash' => '13474380345e0ff5c28436e0-47819721',
  'function' => 
  array (
  ),
  'has_nocache_code' => false,
)); /*/%%SmartyHeaderCode%%*/?>
<?php if (!is_callable('smarty_modifier_default')) include '/var/www/html/canopy/views/libs/plugins/modifier.default.php';
if (!is_callable('smarty_modifier_strip_tags')) include '/var/www/html/canopy/views/libs/plugins/modifier.strip_tags.php';
if (!is_callable('smarty_modifier_truncate')) include '/var/www/html/canopy/views/libs/plugins/modifier.truncate.php';
if (!is_callable('smarty_modifier_replace')) include '/var/www/html/canopy/views/libs/plugins/modifier.replace.php';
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
",
				"publisher":{
					"@id":"<?php echo $_smarty_tpl->getVariable('THEFULLURL')->value;?>
#organization"
				}
			},
			{
				"@type":"ProfilePage",
				"@id":"<?php echo $_smarty_tpl->getVariable('userURL')->value;?>
#profilepage",
				"url":"<?php echo $_smarty_tpl->getVariable('userURL')->value;?>
",
				"name":"<?php echo $_smarty_tpl->getVariable('userFullName')->value;?>
",
				"about":{
					"@type":"Person",
					"url":"<?php echo $_smarty_tpl->getVariable('userURL')->value;?>
",
					"givenName":"<?php echo $_smarty_tpl->getVariable('userFullName')->value;?>
",
					"jobTitle":"<?php echo smarty_modifier_default($_smarty_tpl->getVariable('userJobTitle')->value,'Content writer');?>
",
					"description":"<?php echo smarty_modifier_default(smarty_modifier_truncate(smarty_modifier_strip_tags($_smarty_tpl->getVariable('userBio')->value,false),160),'Currently, this user has not published any biographical information.');?>
",
					"image":{
						"@type":"ImageObject",
						"url":"<?php echo $_smarty_tpl->getVariable('userImage')->value;?>
",
						"width": 500,
						"height": 500
					},
					"worksFor":"<?php echo $_smarty_tpl->getVariable('CompanyName')->value;?>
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
					]
				}
			},
			{
				"@type":"BreadcrumbList",
				"itemListElement":
				[
					{
						"@type":"ListItem",
						"position":1,
						"item":
						{
							"@id":"<?php echo $_smarty_tpl->getVariable('THEFULLURL')->value;?>
#organization",
							"name":"<?php echo $_smarty_tpl->getVariable('CompanyName')->value;?>
"
						}
					},
					{
						"@type":"ListItem",
						"position":2,
						"item":
						{
							"@id":"<?php echo $_smarty_tpl->getVariable('userURL')->value;?>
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
<meta property="fb:app_id" content="966242223397117" />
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