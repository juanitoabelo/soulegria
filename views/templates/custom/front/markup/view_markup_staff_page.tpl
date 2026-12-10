{*!-- Staff Page - Schema Structured Data Markup --!*}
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
				"@type":"AboutPage",
				"@id":"{/literal}{$THEFULLURL}{literal}staff/#aboutpage",
				"url":"{/literal}{$THEFULLURL}{literal}staff/",
				"name":"{/literal}{$CompanyName}{literal} Staff",
				"inLanguage":"en-US",
				"description":"Meet the {/literal}{$CompanyName}{literal} team. Here you will find the company contributors who make it all happen!",
				"specialty":[
					"{/literal}{$CompanySpecialty1}","{$CompanySpecialty2}","{$CompanySpecialty3}{literal}"
				],
				"isPartOf":{
					"@id":"{/literal}{$THEFULLURL}{literal}#website"
				},
				"hasPart":[
					{/literal}
					{foreach from=$staffList item=staffMember}
					{assign var="hasSocial" value=($staffMember.TwitterURL neq '') or $staffMember.InstaURL neq '' or $staffMember.FacebookURL neq '' or $staffMember.LinkedURL neq ''}
					{assign var="userFacebook" value=$staffMember.FacebookURL|default:{$SocMedFacebookFull}}
					{assign var="userTwitter" value=$staffMember.TwitterURL}
					{assign var="userInstagram" value=$staffMember.InstaURL}
					{assign var="userLinkedIn" value=$staffMember.LinkedURL}
					{literal}
					{
						"@type":"ProfilePage",
						"url":"{/literal}{$staffMember.AuthorURL}{literal}",
						"about":{
							"@type":"Person",
							"name":"{/literal}{$staffMember.FirstName} {$staffMember.LastName}{literal}",
							"jobTitle":"{/literal}{$staffMember.JobTitle|default:'Employee'}{literal}",
							"image":{
								"@type":"ImageObject",
								"url":"{/literal}{$staffMember.ImageURL|default:'/img/staff-avatar.svg'}{literal}",
								"width": 500,
								"height": 500
							},
							"worksFor":"{/literal}{$CompanyName}{literal}"
							{/literal}{if $hasSocial}{literal},
							"sameAs":["{/literal}{$userFacebook}","{$userTwitter}","{$userInstagram}","{$userLinkedIn}{literal}"]
							{/literal}{/if}{literal}
						}
					}{/literal}{if $staffMember@last}{else},{/if}{literal}
					{/literal}{/foreach}{literal}
				],
				"publisher":{
					"@id":"{/literal}{$THEFULLURL}{literal}#organization"
				},
				"breadcrumb":{
					"@id":"{/literal}{$THEFULLURL}{literal}staff/#breadcrumblist"
				}
			},
			{
				"@type":"BreadcrumbList",
				"@id":"{/literal}{$THEFULLURL}{literal}staff/#breadcrumblist",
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
							"@id":"{/literal}{$THEFULLURL}{literal}staff/",
							"name":"{/literal}{$CompanyName}{literal} Staff"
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
<meta property="og:type" content="website"/>
<meta property="og:url" content="{$THEFULLURL}staff/"/>
<meta property="og:title" content="{$CompanyName} Staff"/>
<meta property="og:image" content="{$ImgPlaceholder}"/>
<meta property="og:image:secure_url" content="{$ImgPlaceholder}"/>
<meta property="og:image:width" content="850"/>
<meta property="og:image:height" content="475"/>
<meta property="og:image:type" content="image/jpeg" />
<meta property="og:image:alt" content="{$CompanyName} Staff"/>
<meta property="og:description" content="Meet the {$CompanyName} team. Here you will find the company contributors who make it all happen!"/>
{*!-- Facebook App ID can be edited in /config/configs/structureddata.inc.php --!*}
<meta property="fb:app_id" content="{$FacebookAppID}" />

{*!-- Twitter Card Structured Data Markup --!*}
<meta name="twitter:card" content="summary"/>
<meta name="twitter:site" content="{$SocMedTwitterFull|replace:'https://twitter.com/':'@'}"/>
<meta name="twitter:title" content="{$CompanyName} Staff"/>
<meta name="twitter:image" content="{$ImgPlaceholder}"/>
<meta name="twitter:image:alt" content="{$CompanyName} Staff"/>
<meta name="twitter:description" content="Meet the {$CompanyName} team. Here you will find the company contributors who make it all happen!"/>