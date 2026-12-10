<?php /* Smarty version Smarty3-RC3, created on 2023-10-15 09:15:02
         compiled from "/var/www/html/soulegria/views/templates/custom/front/markup/view_markup_article_page.tpl" */ ?>
<?php /*%%SmartyHeaderCode:2014455861652c01f6791e15-33544413%%*/if(!defined('SMARTY_DIR')) exit('no direct access allowed');
$_smarty_tpl->decodeProperties(array (
  'file_dependency' => 
  array (
    '23590d310b56ae0792342deebb6191974a934222' => 
    array (
      0 => '/var/www/html/soulegria/views/templates/custom/front/markup/view_markup_article_page.tpl',
      1 => 1696914979,
    ),
  ),
  'nocache_hash' => '2014455861652c01f6791e15-33544413',
  'function' => 
  array (
  ),
  'has_nocache_code' => false,
)); /*/%%SmartyHeaderCode%%*/?>
<?php if (!is_callable('smarty_modifier_count_words')) include '/var/www/html/soulegria/views/libs/plugins/modifier.count_words.php';
if (!is_callable('smarty_modifier_replace')) include '/var/www/html/soulegria/views/libs/plugins/modifier.replace.php';
if (!is_callable('smarty_modifier_default')) include '/var/www/html/soulegria/views/libs/plugins/modifier.default.php';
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
				"@type":"Article",
				"@id":"<?php echo $_smarty_tpl->getVariable('THEFULLURL')->value;?>
FeedItem/<?php echo $_smarty_tpl->getVariable('domainKey')->value;?>
/<?php if ($_smarty_tpl->getVariable('pageNum')->value==2){?>page/2/<?php }?>#article",
				"url":"<?php echo $_smarty_tpl->getVariable('THEFULLURL')->value;?>
FeedItem/<?php echo $_smarty_tpl->getVariable('domainKey')->value;?>
/<?php if ($_smarty_tpl->getVariable('pageNum')->value==2){?>page/2/<?php }?>",
				"mainEntityOfPage":"<?php echo $_smarty_tpl->getVariable('THEFULLURL')->value;?>
FeedItem/<?php echo $_smarty_tpl->getVariable('domainKey')->value;?>
/",
				"name":"<?php echo $_smarty_tpl->getVariable('pageTitle')->value;?>
<?php if ($_smarty_tpl->getVariable('pageNum')->value==2){?> - Page 2<?php }?>",
				"headline":"<?php echo $_smarty_tpl->getVariable('pageTitle')->value;?>
<?php if ($_smarty_tpl->getVariable('pageNum')->value==2){?> - Page 2<?php }?>",
				"inLanguage":"en-US",
				"description":"<?php echo $_smarty_tpl->getVariable('pageDescription')->value;?>
",
				"datePublished":"<?php echo $_smarty_tpl->getVariable('postDateMarkup')->value;?>
",
				"dateModified":"<?php echo $_smarty_tpl->getVariable('modifiedDateMarkup')->value;?>
",
				<?php echo $_smarty_tpl->getVariable('AudienceScript')->value;?>
,
				"image":{
					"@type":"ImageObject",
					"url":"<?php echo $_smarty_tpl->getVariable('FullUrlNoSlash')->value;?>
<?php echo $_smarty_tpl->getVariable('featuredImage')->value;?>
",
					"width": 850,
					"height": 475
				},
				"author":{
				"@type":"Person",
				"name":"<?php echo $_smarty_tpl->getVariable('authorName')->value;?>
",
				"url":"<?php echo $_smarty_tpl->getVariable('FullUrlNoSlash')->value;?>
<?php echo $_smarty_tpl->getVariable('authorURL')->value;?>
",
				"image":"<?php echo $_smarty_tpl->getVariable('FullUrlNoSlash')->value;?>
<?php echo $_smarty_tpl->getVariable('authorImage')->value;?>
"
				},
				"articleSection":"<?php echo $_smarty_tpl->getVariable('articleSection')->value;?>
",
				"wordCount":"<?php echo smarty_modifier_count_words($_smarty_tpl->getVariable('pageContent')->value);?>
",
				"publisher":{
					"@id":"<?php echo $_smarty_tpl->getVariable('THEFULLURL')->value;?>
#organization"
				},
				"isPartOf":{
					<?php if ($_smarty_tpl->getVariable('pageNum')->value==2){?>
					"@type":"CreativeWork",
					"url":"<?php echo $_smarty_tpl->getVariable('THEFULLURL')->value;?>
FeedItem/<?php echo $_smarty_tpl->getVariable('domainKey')->value;?>
/",
					"name":"<?php echo $_smarty_tpl->getVariable('pageTitle')->value;?>
"
					<?php }else{ ?>
					"@id":"<?php echo $_smarty_tpl->getVariable('THEFULLURL')->value;?>
#website"
					<?php }?>
				},
				<?php if (($_smarty_tpl->getVariable('isPaged')->value==1)&&$_smarty_tpl->getVariable('pageNum')->value==1){?>
				"hasPart":{
					"@type":"CreativeWork",
					"url":"<?php echo $_smarty_tpl->getVariable('THEFULLURL')->value;?>
FeedItem/<?php echo $_smarty_tpl->getVariable('domainKey')->value;?>
/page/2/",
					"name":"<?php echo $_smarty_tpl->getVariable('pageTitle')->value;?>
 - Page 2"
				},<?php }?>
				"copyrightHolder":{
					"@id":"<?php echo $_smarty_tpl->getVariable('THEFULLURL')->value;?>
#website"
				}
			},
			{
				"@type":"BreadcrumbList",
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
								"url":"<?php echo $_smarty_tpl->getVariable('THEFULLURL')->value;?>
img/logos/wordmark-logo.png",
								"width": 600,
								"height": 60
							}
						}
					},
					{
						"@type":"ListItem",
						"position":2,
						"item":{
							"@id":"<?php echo $_smarty_tpl->getVariable('THEFULLURL')->value;?>
FeedItem/<?php echo $_smarty_tpl->getVariable('domainKey')->value;?>
/",
							"name":"<?php echo $_smarty_tpl->getVariable('pageTitle')->value;?>
"
						}
					}<?php if ($_smarty_tpl->getVariable('pageNum')->value==2){?>,
					{
						"@type":"ListItem",
						"position":3,
						"item":{
							"@id":"<?php echo $_smarty_tpl->getVariable('THEFULLURL')->value;?>
FeedItem/<?php echo $_smarty_tpl->getVariable('domainKey')->value;?>
/page/2/",
							"name":"<?php echo $_smarty_tpl->getVariable('pageTitle')->value;?>
 - Page 2"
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
<meta property="og:type" content="article"/>
<meta property="og:title" content="<?php echo $_smarty_tpl->getVariable('pageTitle')->value;?>
<?php if ($_smarty_tpl->getVariable('pageNum')->value==2){?> - Page 2<?php }?>"/>
<meta property="og:url" content="<?php echo $_smarty_tpl->getVariable('THEFULLURL')->value;?>
FeedItem/<?php echo $_smarty_tpl->getVariable('domainKey')->value;?>
/<?php if ($_smarty_tpl->getVariable('pageNum')->value==2){?>page/2/<?php }?>"/>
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
<meta property="article:published_time" content="<?php echo $_smarty_tpl->getVariable('postDateMarkup')->value;?>
"/>
<meta property="article:modified_time" content="<?php echo $_smarty_tpl->getVariable('modifiedDateMarkup')->value;?>
"/>
<meta property="article:author" content="<?php echo $_smarty_tpl->getVariable('FullUrlNoSlash')->value;?>
<?php echo $_smarty_tpl->getVariable('authorURL')->value;?>
"/>
<meta property="article:section" content="<?php echo $_smarty_tpl->getVariable('articleSection')->value;?>
"/>
<meta property="article:publisher" content="<?php echo $_smarty_tpl->getVariable('SocMedFacebookFull')->value;?>
"/>
<meta property="fb:app_id" content="<?php echo $_smarty_tpl->getVariable('FacebookAppID')->value;?>
" />

<meta name="twitter:card" content="summary_large_image"/>
<meta name="twitter:site" content="<?php echo smarty_modifier_replace($_smarty_tpl->getVariable('SocMedTwitterFull')->value,'https://twitter.com/','@');?>
"/>
<meta name="twitter:creator" content="<?php ob_start();?><?php echo $_smarty_tpl->getVariable('SocMedTwitterFull')->value;?>
<?php $_tmp1=ob_get_clean();?><?php echo smarty_modifier_replace(smarty_modifier_default($_smarty_tpl->getVariable('authorDetails')->value['TwitterURL'],$_tmp1),'https://twitter.com/','@');?>
"/>
<meta name="twitter:title" content="<?php echo $_smarty_tpl->getVariable('pageTitle')->value;?>
<?php if ($_smarty_tpl->getVariable('pageNum')->value==2){?> - Page 2<?php }?>"/>
<meta name="twitter:description" content="<?php echo $_smarty_tpl->getVariable('pageDescription')->value;?>
"/>
<meta name="twitter:image" content="<?php echo $_smarty_tpl->getVariable('FullUrlNoSlash')->value;?>
<?php echo $_smarty_tpl->getVariable('featuredImage')->value;?>
"/>
<meta name="twitter:image:alt" content="<?php echo $_smarty_tpl->getVariable('pageTitle')->value;?>
"/>