<?php

// COMPANY IMAGE/LOGO VARIABLES //

// SVG image files: two box/square images, two banner/rectangle images, primarily used in header/footer //

// ** DURING INITIAL SETUP/DEVELOPMENT, REPLACE LOGOS FILENAME by removing '-generic' from svg's **
define('RFC_CO_BOX_LOGO_SVG',THEFULLURL.'img/logos/soulegria-box-logo-black.svg'); // {$BoxLogoColor}
define('RFC_CO_BOX_WHITE_SVG',THEFULLURL.'img/logos/soulegria-box-logo-white.svg'); // {$BoxLogoWhite}
define('RFC_CO_BANNER_COLOR_SVG',THEFULLURL.'img/logos/soulegria-banner-logo-black.svg'); // {$BannerLogoColor}
define('RFC_CO_BANNER_WHITE_SVG',THEFULLURL.'img/logos/soulegria-banner-logo-white.svg'); // {$BannerLogoWhite}

// PNG image files: two box/square images, two banner/rectangle images, primarily used when svg's don't work //
define('RFC_CO_BOX_LOGO_PNG',THEFULLURL.'img/logos/soulegria-box-logo-black.png'); // {$BoxLogoColorPNG}
define('RFC_CO_BOX_WHITE_PNG',THEFULLURL.'img/logos/soulegria-box-logo-white.png'); // {$BoxLogoWhitePNG}
define('RFC_CO_BANNER_COLOR_PNG',THEFULLURL.'img/logos/soulegria-banner-logo-black.png'); // {$BannerLogoColorPNG}
define('RFC_CO_BANNER_WHITE_PNG',THEFULLURL.'img/logos/soulegria-banner-logo-white.png'); // {$BannerLogoWhitePNG}

// PAGE HEADER IMAGES (currently not being used)
define('HEADER_IMG_AUTH_FEED',''); // {$HeaderImgAuthFeed}
define('HEADER_IMG_GEO',''); // {$HeaderImgGeo}
define('HEADER_IMG_FEED',''); // {$HeaderImgFeed}
define('HEADER_IMG_ARTICLE',''); // {$HeaderImgArticle}
define('HEADER_IMG_GLOSS',''); // {$HeaderImgGloss}
define('HEADER_IMG_PAGES',''); // {$HeaderImgPages}
define('HEADER_IMG_PAGES_FULL',''); // {$HeaderImgPagesFull}
define('HEADER_IMG_TOPIC',''); // {$HeaderImgTopic}
define('HEADER_IMG_SUBTOPIC',''); // {$HeaderImgSubtopic}
define('HEADER_IMG_ALL',THEFULLURL.'images/backgrounds/page-header.png'); // {$HeaderImgAll}

// FEATURED IMAGE PLACEHOLDERS (fallback images)
define('FEATURED_IMG_PLACEHOLDER',THEFULLURL.'img/search/articles/featured-img-placeholder.jpg'); // {$ImgPlaceholder}
define('FEATURED_THUMB_PLACEHOLDER',THEFULLURL.'img/search/articles/tn/featured-img-placeholder.jpg'); // {$ImgPlaceholderThumb}

// *DEPRICATED IMAGE VARIABLES* //
define('RFC_CO_LOGO_URL', RFC_CO_BOX_LOGO_PNG); // {$CompanyLogo}
define('RFC_HEADER_LOGO_LG',THEFULLURL.'img/logos/banner-logo-color.png'); // {$HeaderLogoLG}
define('RFC_HEADER_LOGO_SM',THEFULLURL.'img/logos/box-logo-color.svg'); // {$HeaderLogoSM}
define('RFC_HEADER_LOGO_SVG',THEFULLURL.'img/logos/banner-logo-color.svg'); // {$HeaderLogoSVG}
define('RFC_FOOTER_LOGO',THEFULLURL.'img/logos/banner-logo-white.svg'); // {$FooterLogo}
define('RFC_COMPANY_LOGO_INVERTED',THEFULLURL.'img/logos/banner-logo-white.svg'); // {$CompanyLogoInv} Admin client logo (top-left)

define('HOME_PAGE','Home Page'); // {$HomePage}
define('AUTHOR_PAGE','Author Page'); // {$AuthorPage}
define('ARTICLE_PAGE','Article Page'); // {$ArticlePage}
define('FOUNDATION_PAGE','Foundation Page'); // {$FoundationPage}
define('GEOCAT_PAGE','Geocat Page'); // {$GeocatPage}
define('TOPIC_PAGE','Topic Page'); // {$TopicPage}
define('SUBTOPIC_PAGE','Subtopic Page'); // {$SubtopicPage}
define('GLOSSARY_PAGE','Glossary Page'); // {$GlossaryPage}
define('FEED_PAGE','Feed Page'); // {$FeedPage}
define('CONTACT_PAGE','Contact Page'); // {$ContactPage}
define('STAFF_PAGE','Staff Page'); // {$StaffPage}
define('PREAPP_PAGE','PreApp Page'); // {$PreAppPage}
define('LISTING_PAGE_FREE','Free Listing/Landing Page'); // {$ListingPageFree}
define('LISTING_PAGE_PREM','Premium Listing/Landing Page'); // {$ListingPagePrem}

// ======== pages template header ======== // **FYI, Don't edit/modify constant keys that are ALL_CAPS_WITH_UNDERSCORES**
define('PAGE_HEADER_TEMPLATE',''); // {$PageHeaderTemplate}

?>