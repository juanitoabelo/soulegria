<?php /* Smarty version Smarty3-RC3, created on 2023-10-15 09:38:08
         compiled from "/var/www/html/soulegria/views/templates/custom/front/markup/view_markup_tag_feed_page.tpl" */ ?>
<?php /*%%SmartyHeaderCode:66606373652c07606a18a9-03287183%%*/if(!defined('SMARTY_DIR')) exit('no direct access allowed');
$_smarty_tpl->decodeProperties(array (
  'file_dependency' => 
  array (
    'a766410887bc80b23d3727b712ada483fc7d821b' => 
    array (
      0 => '/var/www/html/soulegria/views/templates/custom/front/markup/view_markup_tag_feed_page.tpl',
      1 => 1696914982,
    ),
  ),
  'nocache_hash' => '66606373652c07606a18a9-03287183',
  'function' => 
  array (
  ),
  'has_nocache_code' => false,
)); /*/%%SmartyHeaderCode%%*/?>
<?php if (!is_callable('smarty_modifier_date_format')) include '/var/www/html/soulegria/views/libs/plugins/modifier.date_format.php';
if (!is_callable('smarty_modifier_default')) include '/var/www/html/soulegria/views/libs/plugins/modifier.default.php';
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
				"@type":"Blog",
				"@id":"<?php echo $_smarty_tpl->getVariable('THEFULLURL')->value;?>
Tag/<?php echo $_smarty_tpl->getVariable('domainKey')->value;?>
/<?php if ($_smarty_tpl->getVariable('prevPage')->value>=1){?>page/<?php echo $_smarty_tpl->getVariable('nextPage')->value-1;?>
/<?php }?>#blog",
				"url":"<?php echo $_smarty_tpl->getVariable('THEFULLURL')->value;?>
Tag/<?php echo $_smarty_tpl->getVariable('domainKey')->value;?>
/<?php if ($_smarty_tpl->getVariable('prevPage')->value>=1){?>page/<?php echo $_smarty_tpl->getVariable('nextPage')->value-1;?>
/<?php }?>",
				"mainEntityOfPage":"<?php echo $_smarty_tpl->getVariable('THEFULLURL')->value;?>
Tag/<?php echo $_smarty_tpl->getVariable('domainKey')->value;?>
/",
				"name":"Posts tagged <?php echo $_smarty_tpl->getVariable('pageTitle')->value;?>
",
				"inLanguage":"en-US",
				"description":"Enjoy the engaging article content <?php echo $_smarty_tpl->getVariable('CompanyName')->value;?>
 offers on their posts tagged '<?php echo $_smarty_tpl->getVariable('pageTitle')->value;?>
' content feed.",
				<?php echo $_smarty_tpl->getVariable('AudienceScript')->value;?>
,
				"publisher":{
					"@id":"<?php echo $_smarty_tpl->getVariable('THEFULLURL')->value;?>
#organization"
				},
				"copyrightHolder":{
					"@id":"<?php echo $_smarty_tpl->getVariable('THEFULLURL')->value;?>
#website"
				},
				"isPartOf":{
					<?php if ($_smarty_tpl->getVariable('prevPage')->value>=1){?>
					"@id":"<?php echo $_smarty_tpl->getVariable('THEFULLURL')->value;?>
Tag/<?php echo $_smarty_tpl->getVariable('domainKey')->value;?>
/#blog"
					<?php }else{ ?>
					"@id":"<?php echo $_smarty_tpl->getVariable('THEFULLURL')->value;?>
#website"
					<?php }?>
				},
				<?php if ($_smarty_tpl->getVariable('hasNext')->value){?>
				"hasPart":"<?php echo $_smarty_tpl->getVariable('THEFULLURL')->value;?>
Tag/<?php echo $_smarty_tpl->getVariable('domainKey')->value;?>
/page/<?php echo $_smarty_tpl->getVariable('nextPage')->value;?>
/",
				<?php }?>
				"blogPost":[
					<?php  $_smarty_tpl->tpl_vars['myFeed'] = new Smarty_Variable;
 $_from = $_smarty_tpl->getVariable('feedList')->value; if (!is_array($_from) && !is_object($_from)) { settype($_from, 'array');}
 $_smarty_tpl->tpl_vars['myFeed']->total=($_from instanceof Traversable)?iterator_count($_from):count($_from);
 $_smarty_tpl->tpl_vars['myFeed']->iteration=0;
if (count($_from) > 0){
    foreach ($_from as $_smarty_tpl->tpl_vars['myFeed']->key => $_smarty_tpl->tpl_vars['myFeed']->value){
 $_smarty_tpl->tpl_vars['myFeed']->iteration++;
 $_smarty_tpl->tpl_vars['myFeed']->last = $_smarty_tpl->tpl_vars['myFeed']->iteration === $_smarty_tpl->tpl_vars['myFeed']->total;
?>
					{
						"@type":"BlogPosting",
						"url":"<?php echo $_smarty_tpl->tpl_vars['myFeed']->value['FeedItemURL'];?>
",
						"mainEntityOfPage":"<?php echo $_smarty_tpl->tpl_vars['myFeed']->value['FeedItemURL'];?>
",
						"name":"<?php echo $_smarty_tpl->tpl_vars['myFeed']->value['FeedItemTitle'];?>
",
						"headline":"<?php echo $_smarty_tpl->tpl_vars['myFeed']->value['FeedItemTitle'];?>
",
						"inLanguage":"en-US",
						"datePublished":"<?php echo smarty_modifier_date_format($_smarty_tpl->tpl_vars['myFeed']->value['FeedItem']['PostDate'],'%Y-%m-%d');?>
",
						"dateModified":"<?php echo smarty_modifier_date_format($_smarty_tpl->tpl_vars['myFeed']->value['FeedItem']['ModDate'],'%Y-%m-%d');?>
",
						"image":{
							"@type":"ImageObject",
							"url":"<?php echo $_smarty_tpl->getVariable('FullUrlNoSlash')->value;?>
<?php echo $_smarty_tpl->tpl_vars['myFeed']->value['FeedImage'];?>
",
							"width": 850,
							"height": 475
						},
						"publisher":{
							"@id":"<?php echo $_smarty_tpl->getVariable('THEFULLURL')->value;?>
#organization"
						},
						"author":{
						"@type":"Person",
						"name":"<?php echo smarty_modifier_default($_smarty_tpl->tpl_vars['myFeed']->value['AuthorName'],'Admin User');?>
",
						"url":"<?php echo $_smarty_tpl->getVariable('FullUrlNoSlash')->value;?>
<?php echo smarty_modifier_default($_smarty_tpl->tpl_vars['myFeed']->value['AuthorURL'],'/Author/Admin-User-99/');?>
"
						}
					}<?php if ($_smarty_tpl->tpl_vars['myFeed']->last){?><?php }else{ ?>,<?php }?>
					<?php }} ?>
				]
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
Tag/<?php echo $_smarty_tpl->getVariable('domainKey')->value;?>
/",
							"name":"Posts tagged <?php echo $_smarty_tpl->getVariable('pageTitle')->value;?>
"
						}
					}<?php if ($_smarty_tpl->getVariable('prevPage')->value==1){?>,
					{
						"@type":"ListItem",
						"position":3,
						"item":{
							"@id":"<?php echo $_smarty_tpl->getVariable('THEFULLURL')->value;?>
Tag/<?php echo $_smarty_tpl->getVariable('domainKey')->value;?>
/page/<?php echo $_smarty_tpl->getVariable('nextPage')->value-1;?>
/",
							"name":"Posts tagged <?php echo $_smarty_tpl->getVariable('pageTitle')->value;?>
 (2)"
						}
					}<?php }?><?php if ($_smarty_tpl->getVariable('prevPage')->value==2){?>,
					{
						"@type":"ListItem",
						"position":4,
						"item":{
							"@id":"<?php echo $_smarty_tpl->getVariable('THEFULLURL')->value;?>
Tag/<?php echo $_smarty_tpl->getVariable('domainKey')->value;?>
/page/<?php echo $_smarty_tpl->getVariable('nextPage')->value-1;?>
/",
							"name":"Posts tagged <?php echo $_smarty_tpl->getVariable('pageTitle')->value;?>
 (3)"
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
<meta property="og:title" content="Posts tagged <?php echo $_smarty_tpl->getVariable('pageTitle')->value;?>
"/>
<meta property="og:url" content="<?php echo $_smarty_tpl->getVariable('THEFULLURL')->value;?>
Tag/<?php echo $_smarty_tpl->getVariable('domainKey')->value;?>
/<?php if ($_smarty_tpl->getVariable('prevPage')->value>=1){?>page/<?php echo $_smarty_tpl->getVariable('nextPage')->value-1;?>
/<?php }?>"/>
<meta property="og:image" content="<?php echo $_smarty_tpl->getVariable('ImgPlaceholder')->value;?>
"/>
<meta property="og:image:secure_url" content="<?php echo $_smarty_tpl->getVariable('ImgPlaceholder')->value;?>
"/>
<meta property="og:image:width" content="850"/>
<meta property="og:image:height" content="475"/>
<meta property="og:image:type" content="image/jpeg" />
<meta property="og:image:alt" content="Posts tagged <?php echo $_smarty_tpl->getVariable('pageTitle')->value;?>
"/>
<meta property="og:description" content="Enjoy the engaging article content <?php echo $_smarty_tpl->getVariable('CompanyName')->value;?>
 offers on their posts tagged '<?php echo $_smarty_tpl->getVariable('pageTitle')->value;?>
' content feed."/>
<meta property="fb:app_id" content="<?php echo $_smarty_tpl->getVariable('FacebookAppID')->value;?>
" />

<meta name="twitter:card" content="summary"/>
<meta name="twitter:site" content="<?php echo smarty_modifier_replace($_smarty_tpl->getVariable('SocMedTwitterFull')->value,'https://twitter.com/','@');?>
"/>
<meta name="twitter:title" content="Posts tagged <?php echo $_smarty_tpl->getVariable('pageTitle')->value;?>
"/>
<meta name="twitter:description" content="Enjoy the engaging article content <?php echo $_smarty_tpl->getVariable('CompanyName')->value;?>
 offers on their posts tagged '<?php echo $_smarty_tpl->getVariable('pageTitle')->value;?>
' content feed."/>
<meta name="twitter:image" content="<?php echo $_smarty_tpl->getVariable('ImgPlaceholder')->value;?>
"/>
<meta name="twitter:image:alt" content="Posts tagged <?php echo $_smarty_tpl->getVariable('pageTitle')->value;?>
"/>