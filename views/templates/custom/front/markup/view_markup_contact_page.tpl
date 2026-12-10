{*!-- Contact Page - Schema Structured Data Markup --!*}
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
				"@type":"ContactPage",
				"@id":"{/literal}{$THEFULLURL}{literal}contact/#contactpage",
				"url":"{/literal}{$THEFULLURL}{literal}contact/",
				"name":"Contact Us",
				"inLanguage":"en-US",
				"description":"Contact {/literal}{$CompanyName}{literal} today with any of your questions, feedback or concerns. If you prefer talking to a representative, call us at {/literal}{$CompanyPhone}{literal}.",
				"specialty":[
					"{/literal}{$CompanySpecialty1}{literal}",
					"{/literal}{$CompanySpecialty2}{literal}",
					"{/literal}{$CompanySpecialty3}{literal}"
				],
				{/literal}{$AudienceScript}{literal},
				"contentLocation":{
					"@type":"Place",
					"telephone":"{/literal}{$CompanyPhoneLink}{literal}",
					"address":{
						"@type":"PostalAddress",
						"streetAddress":"{/literal}{$CompanyStreet}{literal}",
						"addressLocality":"{/literal}{$CompanyCity}{literal}",
						"addressRegion":"{/literal}{$CompanyState}{literal}",
						"postalCode":"{/literal}{$CompanyZip}{literal}",
						"addressCountry":{
							"@type":"Country",
							"name":"{/literal}{$CompanyCountry}{literal}"
						}
					},
					"hasMap":{
						"@type":"Map",
						"url":"{/literal}{$CompanyMapLink}{literal}"
					}
				},
				"mainContentOfPage":{
					"@type":"WebPageElement",
					"url":"{/literal}{$THEFULLURL}{literal}contact/#{/literal}{$FormName}{literal}",
					"name":"{/literal}{$FormName}{literal} form"
				},
				"potentialAction":{
					"@type":"InteractAction",
					"url":"{/literal}{$THEFULLURL}{literal}contact/#{/literal}{$FormName}{literal}",
					"target":{
						"@type":"EntryPoint",
						"urlTemplate":"{/literal}{$FormName}{literal} form"
					}
				},
				"publisher":{
					"@id":"{/literal}{$THEFULLURL}{literal}#organization"
				},
				"isPartOf":{
					"@id":"{/literal}{$THEFULLURL}{literal}#website"
				},
				"copyrightHolder":{
					"@id":"{/literal}{$THEFULLURL}{literal}#website"
				},
				"breadcrumb":{
					"@id":"{/literal}{$THEFULLURL}{literal}contact/#breadcrumblist"
				}
			},
			{
				"@type":"BreadcrumbList",
				"@id":"{/literal}{$THEFULLURL}{literal}contact/#breadcrumblist",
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
							"@id":"{/literal}{$THEFULLURL}{literal}contact/",
							"name":"Contact Us"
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
<meta property="og:url" content="{$THEFULLURL}contact/"/>
<meta property="og:title" content="Contact Us"/>
<meta property="og:image" content="{$ImgPlaceholder}"/>
<meta property="og:image:secure_url" content="{$ImgPlaceholder}"/>
<meta property="og:image:width" content="850"/>
<meta property="og:image:height" content="475"/>
<meta property="og:image:type" content="image/jpeg" />
<meta property="og:image:alt" content="Contact Us"/>
<meta property="og:description" content="Contact {$CompanyName} today with any of your questions, feedback or concerns. If you prefer talking to a representative, call us at {$CompanyPhone}."/>
{*!-- Facebook App ID can be edited in /config/configs/structureddata.inc.php --!*}
<meta property="fb:app_id" content="{$FacebookAppID}" />

{*!-- Twitter Card Structured Data Markup --!*}
<meta name="twitter:card" content="summary"/>
<meta name="twitter:site" content="{$SocMedTwitterFull|replace:'https://twitter.com/':'@'}"/>
<meta name="twitter:title" content="Contact Us"/>
<meta name="twitter:image" content="{$ImgPlaceholder}"/>
<meta name="twitter:image:alt" content="Contact Us"/>
<meta name="twitter:description" content="Contact {$CompanyName} today with any of your questions, feedback or concerns. If you prefer talking to a representative, call us at {$CompanyPhone}."/>