{*!-- Author Page - Schema Structured Data Markup --!*}
{literal}
<script type="application/ld+json">
	{
		"@context":"https://schema.org",
		"@graph": [
			{
				"@type":"WebSite",
				"@id":"{/literal}{$THEFULLURL}{literal}#website",
				"url":"{/literal}{$THEFULLURL}{literal}",
				"name":"{/literal}{$CompanyName}{literal}"
			},
			{
				"@type":"ProfilePage",
				"@id":"{/literal}{$FullUrlNoSlash}{$userURL}{literal}#profilepage",
				"url":"{/literal}{$FullUrlNoSlash}{$userURL}{literal}",
				"name":"{/literal}{$userFullName}{literal}",
				"inLanguage":"en-US",
				"relatedLink":"{/literal}{$THEFULLURL}{literal}staff/",
				"specialty":[
					"{/literal}{$CompanySpecialty1}{literal}",
					"{/literal}{$CompanySpecialty2}{literal}",
					"{/literal}{$CompanySpecialty3}{literal}"
				],
				"about":{
					"@type":"Person",
					"url":"{/literal}{$FullUrlNoSlash}{$userURL}{literal}",
					"givenName":"{/literal}{$userFullName}{literal}",
					"jobTitle":"{/literal}{$userJobTitle|default:'Content writer'}{literal}",
					"description":"{/literal}{$userBio|strip|strip_tags:false|truncate:160}{literal}",
					"sameAs": [
						"{/literal}{$userFacebook}{literal}",
						"{/literal}{$userTwitter}{literal}",
						"{/literal}{$userInstagram}{literal}",
						"{/literal}{$userLinkedIn}{literal}"
					],
					"image":{
						"@type":"ImageObject",
						"url":"{/literal}{$userImage}{literal}",
						"width": 500,
						"height": 500
					},
					"worksFor":"{/literal}{$CompanyName}{literal}"
				},
				"isPartOf":{
					"@id":"{/literal}{$THEFULLURL}{literal}#website"
				},
				"publisher":{
					"@id":"{/literal}{$THEFULLURL}{literal}#organization"
				},
				"breadcrumb":{
					"@id":"{/literal}{$FullUrlNoSlash}{$userURL}{literal}#breadcrumblist"
				}
			},
			{
				"@type":"BreadcrumbList",
				"@id":"{/literal}{$FullUrlNoSlash}{$userURL}{literal}#breadcrumblist",
				"itemListElement":[
					{
						"@type":"ListItem",
						"position":1,
						"item":{
							"@type":"Organization",
							"@id":"{/literal}{$THEFULLURL}{literal}#organization",
							"url":"{/literal}{$THEFULLURL}{literal}",
							"name":"{/literal}{$CompanyName}{literal}",
							"logo":{
								"@type":"ImageObject",
								"url":[
									"{/literal}{$Logo1x1}{literal}",
									"{/literal}{$Logo4x3}{literal}",
									"{/literal}{$Logo16x9}{literal}"
								]
							}
						}
					},
					{
						"@type":"ListItem",
						"position":2,
						"item":{
							"@id":"{/literal}{$FullUrlNoSlash}{$userURL}{literal}",
							"name":"{/literal}{$userFullName}{literal}"
						}
					}
				]
			}
		]
	}
</script>
{/literal}

{*!-- OG/Facebook Structured Data Markup --!*}
<meta property="og:site_name" content="{$CompanyName}"/>
<meta property="og:locale" content="en_US"/>
<meta property="og:type" content="profile"/>
<meta property="og:url" content="{$FullUrlNoSlash}{$userURL}"/>
<meta property="og:title" content="{$userFullName}"/>
<meta property="profile:first_name" content="{$userFirstName}"/>
<meta property="profile:last_name" content="{$userLastName}"/>
<meta property="og:image" content="{$FullUrlNoSlash}{$userImage}"/>
<meta property="og:image:secure_url" content="{$FullUrlNoSlash}{$userImage}"/>
<meta property="og:image:width" content="500"/>
<meta property="og:image:height" content="500"/>
<meta property="og:image:type" content="image/jpeg" />
<meta property="og:image:alt" content="{$userFullName}"/>
<meta property="og:description" content="{$userBio|strip_tags:false|truncate:160|default:'Currently, this user has not published any biographical information.'}"/>
{*!-- Facebook App ID can be edited in /config/configs/structureddata.inc.php --!*}
<meta property="fb:app_id" content="{$FacebookAppID}" />

{*!-- Twitter Card Structured Data Markup --!*}
<meta name="twitter:card" content="summary"/>
<meta name="twitter:site:id" content="{$userTwitter|replace:'https://twitter.com/':'@'}"/>
<meta name="twitter:title" content="{$userFullName}"/>
<meta name="twitter:description" content="{$userBio|strip_tags:false|truncate:160|default:'Currently, this user has not published any biographical information.'}"/>
<meta name="twitter:image" content="{$FullUrlNoSlash}{$userImage}"/>
<meta name="twitter:image:alt" content="{$userFullName}"/>