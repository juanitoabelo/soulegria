{*!-- Home Page - Schema Structured Data Markup --!*}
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
				"@type":"WebPage",
				"@id":"{/literal}{$THEFULLURL}{literal}#webpage",
				"url":"{/literal}{$THEFULLURL}{literal}",
				"name":"{/literal}{$pageTitle}{literal}",
				"inLanguage":"en-US",
				"specialty":[
					"{/literal}{$CompanySpecialty1}{literal}",
					"{/literal}{$CompanySpecialty2}{literal}",
					"{/literal}{$CompanySpecialty3}{literal}"
				],
				"description":"{/literal}{$pageDescription}{literal}",
				"lastReviewed":"{/literal}{$modifiedDate}{literal}",
				{/literal}{$AudienceScript}{literal},
				"primaryImageOfPage":{
					"@type":"ImageObject",
					"url":"{/literal}{$FullUrlNoSlash}{$featuredImage}{literal}",
					"width": 850,
					"height": 475
				},
				"isPartOf":{
					"@id":"{/literal}{$THEFULLURL}{literal}#website"
				},
				"publisher":{
					"@id":"{/literal}{$THEFULLURL}{literal}#website"
				},
				"copyrightHolder":{
					"@id":"{/literal}{$THEFULLURL}{literal}#website"
				}
			}
		]
	}
</script>
{/literal}

{*!-- OG/Facebook Structured Data Markup --!*}
<meta property="og:site_name" content="{$CompanyName}"/>
<meta property="og:locale" content="en_US"/>
<meta property="og:type" content="website"/>
<meta property="og:url" content="{$THEFULLURL}"/>
<meta property="og:title" content="{$pageTitle}"/>
<meta property="og:image" content="{$FullUrlNoSlash}{$featuredImage}"/>
<meta property="og:image:secure_url" content="{$FullUrlNoSlash}{$featuredImage}"/>
<meta property="og:image:width" content="850"/>
<meta property="og:image:height" content="475"/>
<meta property="og:image:type" content="image/jpeg" />
<meta property="og:image:alt" content="{$pageTitle}"/>
<meta property="og:description" content="{$pageDescription}"/>
{*!-- Facebook App ID can be edited in /config/configs/structureddata.inc.php --!*}
<meta property="fb:app_id" content="{$FacebookAppID}" />

{*!-- Twitter Card Structured Data Markup --!*}
<meta name="twitter:card" content="summary"/>
<meta name="twitter:site" content="{$SocMedTwitterFull|replace:'https://twitter.com/':'@'}"/>
<meta name="twitter:title" content="{$pageTitle}"/>
<meta name="twitter:description" content="{$pageDescription}"/>
<meta name="twitter:image" content="{$FullUrlNoSlash}{$featuredImage}"/>
<meta name="twitter:image:alt" content="{$pageTitle}"/>