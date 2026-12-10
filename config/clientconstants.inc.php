<?php

// **NO NEED to Edit/Modify This File During Install/Development.**
// **FYI, Don't Edit/Modify Constant Keys that are ALL_CAPS_WITH_UNDERSCORES**

//////////////////// CLIENT CONSTANTS \\\\\\\\\\\\\\\\\\\\

define('PROP_COMPANY_NAME',RFC_CO_NAME); // Defined in client.inc.php
define('PROP_WEBSITE_URL',THEFULLWEBURL); // Defined in config.inc.php
define('PROP_DESCRIPTION',PAGE_HOME_DESCRIP); // Defined in pagedataconfig.inc.php
define('PROP_ADDRESS_STREET',RFC_CO_STREET); // Defined in client.inc.php
define('PROP_ADDRESS_CITY',RFC_CO_CITY); // Defined in client.inc.php
define('PROP_ADDRESS_STATE',RFC_CO_STATE); // Defined in client.inc.php
define('PROP_ADDRESS_ZIP',RFC_CO_ZIP); // Defined in client.inc.php
define('PROP_PHONE',RFC_CO_PHONE); // Defined in client.inc.php
define('PROP_LOGO_URL',RFC_CO_LOGO_URL); // Defined in client.inc.php
define('RSSSITENAME',RFC_CO_NAME); // Defined in client.inc.php
define('TAGSITENAME',RFC_CO_NAME); // Defined in client.inc.php
define('RFC_CO_LOGO_ALT',RFC_CO_NAME.' Logo'); // {$CompanyLogoAlt}
define('RFC_FOOTER_LOGO_ALT',RFC_CO_LOGO_ALT); // {$FooterLogoAlt}
define('RFC_HEADER_LOGO_ALT',RFC_CO_LOGO_ALT); // {$HeaderLogoAlt}
define('REGION_URL_PART', '~regionurlpart~'); // {$regionurlpart}
define('SEO_IMAGE', '~seoimage~'); // {$seoimage}
define('STATE_LINK', '~statelink~'); // {$statelink}
define('REGION', '~region~'); // {$region}
define('OG_LOCALE','~region~');
define('STANDARD_CHARACTERS','ABCDEFGHIJKLMNOPQRSTUVWXYZabcdefghijklmnopqrstuvwxyz1234567890‘?’“!”(%)[#]{@}/&\<-+÷×=>®©$:;,.*'); // {$StandardCharacters}

define('RFC_FACEBOOK_PIXEL_SCRIPT','
<script>
!function(f,b,e,v,n,t,s){if(f.fbq)return;n=f.fbq=function(){n.callMethod?
n.callMethod.apply(n,arguments):n.queue.push(arguments)};if(!f._fbq)f._fbq=n;
n.push=n;n.loaded=!0;n.version=\'2.0\';n.queue=[];t=b.createElement(e);t.async=!0;
t.src=v;s=b.getElementsByTagName(e)[0];s.parentNode.insertBefore(t,s)}(window,
document,\'script\',\'https://connect.facebook.net/en_US/fbevents.js\');
fbq(\'init\', \''.RFC_FACEBOOK_PIXEL_ID.'\');
fbq(\'track\', \'PageView\');
</script>
<noscript><img height=\'1\' width=\'1\' style=\'display:none\'
src=\'https://www.facebook.com/tr?id='.RFC_FACEBOOK_PIXEL_ID.'&ev=PageView&noscript=1\'
/></noscript>
'); // {$FBPixelScript} Defined in headerfooter.inc.php
define('RFC_GOOGLE_ANALYTICS_TRACKING_SCRIPT','
<script src="https://www.googletagmanager.com/gtag/js?id='.RFC_GOOGLE_ANALYTICS_TRACKING_ID.'" async></script>
<script>
  window.dataLayer = window.dataLayer || [];
  function gtag(){dataLayer.push(arguments);}
  gtag(\'js\', new Date());
  gtag(\'config\', \''.RFC_GOOGLE_ANALYTICS_TRACKING_ID.'\');
</script>
'); // {$GATrackingScript} **Tracking ID is defined in config/dev/headerfooter.inc.php

?>