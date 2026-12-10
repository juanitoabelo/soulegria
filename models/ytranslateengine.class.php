<?php

class YTranslateEngine {
    
    public $masterList;
    public $scList;
    public $index;
    
    public function __construct() {
        
        $this->masterList = array();

    $this->masterList[204]['variable'] = '~companyName~';
    $this->masterList[204]['values'][1] = RFC_CO_NAME;
    $this->masterList[204]['values'][2] = RFC_CO_NAME;
    $this->masterList[204]['values'][3] = RFC_CO_NAME;
    $this->masterList[204]['values'][4] = RFC_CO_NAME;
    $this->masterList[204]['values'][5] = RFC_CO_NAME;
    $this->masterList[204]['values'][6] = RFC_CO_NAME;

    $this->masterList[205]['variable'] = '~companyNameShort~';
    $this->masterList[205]['values'][1] = RFC_CO_NAME_SHORT;
    $this->masterList[205]['values'][2] = RFC_CO_NAME_SHORT;
    $this->masterList[205]['values'][3] = RFC_CO_NAME_SHORT;
    $this->masterList[205]['values'][4] = RFC_CO_NAME_SHORT;
    $this->masterList[205]['values'][5] = RFC_CO_NAME_SHORT;
    $this->masterList[205]['values'][6] = RFC_CO_NAME_SHORT;

    $this->masterList[206]['variable'] = '~companySlogan~';
    $this->masterList[206]['values'][1] = RFC_CO_SLOGAN;
    $this->masterList[206]['values'][2] = RFC_CO_SLOGAN;
    $this->masterList[206]['values'][3] = RFC_CO_SLOGAN;
    $this->masterList[206]['values'][4] = RFC_CO_SLOGAN;
    $this->masterList[206]['values'][5] = RFC_CO_SLOGAN;
    $this->masterList[206]['values'][6] = RFC_CO_SLOGAN;

    $this->masterList[207]['variable'] = '~companyPhone~';
    $this->masterList[207]['values'][1] = RFC_CO_PHONE;
    $this->masterList[207]['values'][2] = RFC_CO_PHONE;
    $this->masterList[207]['values'][3] = RFC_CO_PHONE;
    $this->masterList[207]['values'][4] = RFC_CO_PHONE;
    $this->masterList[207]['values'][5] = RFC_CO_PHONE;
    $this->masterList[207]['values'][6] = RFC_CO_PHONE;

    $this->masterList[208]['variable'] = '~companyPhoneLink~';
    $this->masterList[208]['values'][1] = '<a href="tel:+1-'.RFC_CO_PHONE.'">'.RFC_CO_PHONE.'</a>';
    $this->masterList[208]['values'][2] = '<a href="tel:+1-'.RFC_CO_PHONE.'">'.RFC_CO_PHONE.'</a>';
    $this->masterList[208]['values'][3] = '<a href="tel:+1-'.RFC_CO_PHONE.'">'.RFC_CO_PHONE.'</a>';
    $this->masterList[208]['values'][4] = '<a href="tel:+1-'.RFC_CO_PHONE.'">'.RFC_CO_PHONE.'</a>';
    $this->masterList[208]['values'][5] = '<a href="tel:+1-'.RFC_CO_PHONE.'">'.RFC_CO_PHONE.'</a>';
    $this->masterList[208]['values'][6] = '<a href="tel:+1-'.RFC_CO_PHONE.'">'.RFC_CO_PHONE.'</a>';

    $this->masterList[209]['variable'] = '~companyEmail~';
    $this->masterList[209]['values'][1] = RFC_CO_EMAIL;
    $this->masterList[209]['values'][2] = RFC_CO_EMAIL;
    $this->masterList[209]['values'][3] = RFC_CO_EMAIL;
    $this->masterList[209]['values'][4] = RFC_CO_EMAIL;
    $this->masterList[209]['values'][5] = RFC_CO_EMAIL;
    $this->masterList[209]['values'][6] = RFC_CO_EMAIL;

    $this->masterList[210]['variable'] = '~companyStreet~';
    $this->masterList[210]['values'][1] = RFC_CO_STREET;
    $this->masterList[210]['values'][2] = RFC_CO_STREET;
    $this->masterList[210]['values'][3] = RFC_CO_STREET;
    $this->masterList[210]['values'][4] = RFC_CO_STREET;
    $this->masterList[210]['values'][5] = RFC_CO_STREET;
    $this->masterList[210]['values'][6] = RFC_CO_STREET;

    $this->masterList[211]['variable'] = '~companyCity~';
    $this->masterList[211]['values'][1] = RFC_CO_CITY;
    $this->masterList[211]['values'][2] = RFC_CO_CITY;
    $this->masterList[211]['values'][3] = RFC_CO_CITY;
    $this->masterList[211]['values'][4] = RFC_CO_CITY;
    $this->masterList[211]['values'][5] = RFC_CO_CITY;
    $this->masterList[211]['values'][6] = RFC_CO_CITY;

    $this->masterList[212]['variable'] = '~companyState~';
    $this->masterList[212]['values'][1] = RFC_CO_STATE;
    $this->masterList[212]['values'][2] = RFC_CO_STATE;
    $this->masterList[212]['values'][3] = RFC_CO_STATE;
    $this->masterList[212]['values'][4] = RFC_CO_STATE;
    $this->masterList[212]['values'][5] = RFC_CO_STATE;
    $this->masterList[212]['values'][6] = RFC_CO_STATE;

    $this->masterList[213]['variable'] = '~companyZip~';
    $this->masterList[213]['values'][1] = RFC_CO_ZIP;
    $this->masterList[213]['values'][2] = RFC_CO_ZIP;
    $this->masterList[213]['values'][3] = RFC_CO_ZIP;
    $this->masterList[213]['values'][4] = RFC_CO_ZIP;
    $this->masterList[213]['values'][5] = RFC_CO_ZIP;
    $this->masterList[213]['values'][6] = RFC_CO_ZIP;

        // Specialties below can be edited in config/configs/structureddata.inc.php

    $this->masterList[214]['variable'] = '~companySpecialty1~';
    $this->masterList[214]['values'][1] = PROP_SPECIALTY1;
    $this->masterList[214]['values'][2] = PROP_SPECIALTY1;
    $this->masterList[214]['values'][3] = PROP_SPECIALTY1;
    $this->masterList[214]['values'][4] = PROP_SPECIALTY1;
    $this->masterList[214]['values'][5] = PROP_SPECIALTY1;
    $this->masterList[214]['values'][6] = PROP_SPECIALTY1;

    $this->masterList[215]['variable'] = '~companySpecialty2~';
    $this->masterList[215]['values'][1] = PROP_SPECIALTY2;
    $this->masterList[215]['values'][2] = PROP_SPECIALTY2;
    $this->masterList[215]['values'][3] = PROP_SPECIALTY2;
    $this->masterList[215]['values'][4] = PROP_SPECIALTY2;
    $this->masterList[215]['values'][5] = PROP_SPECIALTY2;
    $this->masterList[215]['values'][6] = PROP_SPECIALTY2;

    $this->masterList[216]['variable'] = '~companySpecialty3~';
    $this->masterList[216]['values'][1] = PROP_SPECIALTY3;
    $this->masterList[216]['values'][2] = PROP_SPECIALTY3;
    $this->masterList[216]['values'][3] = PROP_SPECIALTY3;
    $this->masterList[216]['values'][4] = PROP_SPECIALTY3;
    $this->masterList[216]['values'][5] = PROP_SPECIALTY3;
    $this->masterList[216]['values'][6] = PROP_SPECIALTY3;

    $this->masterList[217]['variable'] = '~fullUrl~';
    $this->masterList[217]['values'][1] = THEFULLURL;
    $this->masterList[217]['values'][2] = THEFULLURL;
    $this->masterList[217]['values'][3] = THEFULLURL;
    $this->masterList[217]['values'][4] = THEFULLURL;
    $this->masterList[217]['values'][5] = THEFULLURL;
    $this->masterList[217]['values'][6] = THEFULLURL;

    $this->masterList[218]['variable'] = '~fullUrlNoSlash~';
    $this->masterList[218]['values'][1] = THEFULLURL_NO_SLASH;
    $this->masterList[218]['values'][2] = THEFULLURL_NO_SLASH;
    $this->masterList[218]['values'][3] = THEFULLURL_NO_SLASH;
    $this->masterList[218]['values'][4] = THEFULLURL_NO_SLASH;
    $this->masterList[218]['values'][5] = THEFULLURL_NO_SLASH;
    $this->masterList[218]['values'][6] = THEFULLURL_NO_SLASH;

    $this->masterList[203]['variable'] = '~datemod~';
    $this->masterList[203]['values'][1] = '2021-03-08';
    $this->masterList[203]['values'][2] = '2021-03-08';
    $this->masterList[203]['values'][3] = '2021-03-08';
    $this->masterList[203]['values'][4] = '2021-03-08';
    $this->masterList[203]['values'][5] = '2021-03-08';
    $this->masterList[203]['values'][6] = '2021-03-08';

    $this->masterList[22]['variable'] = '~client~';
    $this->masterList[22]['values'][1] = 'Soulegria';
    $this->masterList[22]['values'][2] = 'Soulegria';
    $this->masterList[22]['values'][3] = 'Soulegria';
    $this->masterList[22]['values'][4] = 'Soulegria';
    $this->masterList[22]['values'][5] = 'Soulegria';
    $this->masterList[22]['values'][6] = 'Soulegria';

    $this->masterList[43]['variable'] = '~capclient~';
    $this->masterList[43]['values'][1] = 'Soulegria';
    $this->masterList[43]['values'][2] = 'Soulegria';
    $this->masterList[43]['values'][3] = 'Soulegria';
    $this->masterList[43]['values'][4] = 'Soulegria';
    $this->masterList[43]['values'][5] = 'Soulegria';
    $this->masterList[43]['values'][6] = 'Soulegria';

    $this->masterList[23]['variable'] = '~clientshort1~';
    $this->masterList[23]['values'][1] = 'Soulegria';
    $this->masterList[23]['values'][2] = 'Soulegria';
    $this->masterList[23]['values'][3] = 'Soulegria';
    $this->masterList[23]['values'][4] = 'Soulegria';
    $this->masterList[23]['values'][5] = 'Soulegria';
    $this->masterList[23]['values'][6] = 'Soulegria';

    $this->masterList[44]['variable'] = '~capclientshort1~';
    $this->masterList[44]['values'][1] = 'Soulegria';
    $this->masterList[44]['values'][2] = 'Soulegria';
    $this->masterList[44]['values'][3] = 'Soulegria';
    $this->masterList[44]['values'][4] = 'Soulegria';
    $this->masterList[44]['values'][5] = 'Soulegria';
    $this->masterList[44]['values'][6] = 'Soulegria';

    $this->masterList[42]['variable'] = '~clientshort2~';
    $this->masterList[42]['values'][1] = 'Soulegria';
    $this->masterList[42]['values'][2] = 'Soulegria';
    $this->masterList[42]['values'][3] = 'Soulegria';
    $this->masterList[42]['values'][4] = 'Soulegria';
    $this->masterList[42]['values'][5] = 'Soulegria';
    $this->masterList[42]['values'][6] = 'Soulegria';

    $this->masterList[45]['variable'] = '~capclientshort2~';
    $this->masterList[45]['values'][1] = 'Soulegria';
    $this->masterList[45]['values'][2] = 'Soulegria';
    $this->masterList[45]['values'][3] = 'Soulegria';
    $this->masterList[45]['values'][4] = 'Soulegria';
    $this->masterList[45]['values'][5] = 'Soulegria';
    $this->masterList[45]['values'][6] = 'Soulegria';

    $this->masterList[24]['variable'] = '~client#~';
    $this->masterList[24]['values'][1] = '(855) 768-5808';
    $this->masterList[24]['values'][2] = '(855) 768-5808';
    $this->masterList[24]['values'][3] = '(855) 768-5808';
    $this->masterList[24]['values'][4] = '(855) 768-5808';
    $this->masterList[24]['values'][5] = '(855) 768-5808';
    $this->masterList[24]['values'][6] = '(855) 768-5808';

    $this->masterList[46]['variable'] = '~companyPhoneLink~';
    $this->masterList[46]['values'][1] = 'tel:'.RFC_CO_PHONE_LINK;
    $this->masterList[46]['values'][2] = 'tel:'.RFC_CO_PHONE_LINK;
    $this->masterList[46]['values'][3] = 'tel:'.RFC_CO_PHONE_LINK;
    $this->masterList[46]['values'][4] = 'tel:'.RFC_CO_PHONE_LINK;
    $this->masterList[46]['values'][5] = 'tel:'.RFC_CO_PHONE_LINK;
    $this->masterList[46]['values'][6] = 'tel:'.RFC_CO_PHONE_LINK;

    $this->masterList[112]['variable'] = '~clientsitehome~';
    $this->masterList[112]['values'][1] = 'https://www.soulegria.com/';
    $this->masterList[112]['values'][2] = 'https://www.soulegria.com/';
    $this->masterList[112]['values'][3] = 'https://www.soulegria.com/';
    $this->masterList[112]['values'][4] = 'https://www.soulegria.com/';
    $this->masterList[112]['values'][5] = 'https://www.soulegria.com/';
    $this->masterList[112]['values'][6] = 'https://www.soulegria.com/';

    $this->masterList[194]['variable'] = '~clientsitehometitle~';
    $this->masterList[194]['values'][1] = 'Transitional Living Program for Young Adults | Soulegria';
    $this->masterList[194]['values'][2] = 'Transitional Living Program for Young Adults | Soulegria';
    $this->masterList[194]['values'][3] = 'Transitional Living Program for Young Adults | Soulegria';
    $this->masterList[194]['values'][4] = 'Transitional Living Program for Young Adults | Soulegria';
    $this->masterList[194]['values'][5] = 'Transitional Living Program for Young Adults | Soulegria';
    $this->masterList[194]['values'][6] = 'Transitional Living Program for Young Adults | Soulegria';

    $this->masterList[113]['variable'] = '~clientsitestaff~';
    $this->masterList[113]['values'][1] = '/staff/';
    $this->masterList[113]['values'][2] = '/staff/';
    $this->masterList[113]['values'][3] = '/staff/';
    $this->masterList[113]['values'][4] = '/staff/';
    $this->masterList[113]['values'][5] = '/staff/';
    $this->masterList[113]['values'][6] = '/staff/';

    $this->masterList[195]['variable'] = '~clientsitestafftitle~';
    $this->masterList[195]['values'][1] = 'Our Team | Soulegria';
    $this->masterList[195]['values'][2] = 'Our Team | Soulegria';
    $this->masterList[195]['values'][3] = 'Our Team | Soulegria';
    $this->masterList[195]['values'][4] = 'Our Team | Soulegria';
    $this->masterList[195]['values'][5] = 'Our Team | Soulegria';
    $this->masterList[195]['values'][6] = 'Our Team | Soulegria';

    $this->masterList[152]['variable'] = '~clientsitestaff2~';
    $this->masterList[152]['values'][1] = '/staff/';
    $this->masterList[152]['values'][2] = '/staff/';
    $this->masterList[152]['values'][3] = '/staff/';
    $this->masterList[152]['values'][4] = '/staff/';
    $this->masterList[152]['values'][5] = '/staff/';
    $this->masterList[152]['values'][6] = '/staff/';

    $this->masterList[196]['variable'] = '~clientsitestaff2title~';
    $this->masterList[196]['values'][1] = 'Our Team | Soulegria';
    $this->masterList[196]['values'][2] = 'Our Team | Soulegria';
    $this->masterList[196]['values'][3] = 'Our Team | Soulegria';
    $this->masterList[196]['values'][4] = 'Our Team | Soulegria';
    $this->masterList[196]['values'][5] = 'Our Team | Soulegria';
    $this->masterList[196]['values'][6] = 'Our Team | Soulegria';

    $this->masterList[153]['variable'] = '~clientsitetreatment~';
    $this->masterList[153]['values'][1] = '/approach/';
    $this->masterList[153]['values'][2] = '/approach/';
    $this->masterList[153]['values'][3] = '/approach/';
    $this->masterList[153]['values'][4] = '/approach/';
    $this->masterList[153]['values'][5] = '/approach/';
    $this->masterList[153]['values'][6] = '/approach/';

    $this->masterList[197]['variable'] = '~clientsitetreatmenttitle~';
    $this->masterList[197]['values'][1] = 'Therapeutic Approach | Soulegria';
    $this->masterList[197]['values'][2] = 'Therapeutic Approach | Soulegria';
    $this->masterList[197]['values'][3] = 'Therapeutic Approach | Soulegria';
    $this->masterList[197]['values'][4] = 'Therapeutic Approach | Soulegria';
    $this->masterList[197]['values'][5] = 'Therapeutic Approach | Soulegria';
    $this->masterList[197]['values'][6] = 'Therapeutic Approach | Soulegria';

    $this->masterList[154]['variable'] = '~clientsiteschool~';
    $this->masterList[154]['values'][1] = '/LifeSkills/';
    $this->masterList[154]['values'][2] = '/LifeSkills/';
    $this->masterList[154]['values'][3] = '/LifeSkills/';
    $this->masterList[154]['values'][4] = '/LifeSkills/';
    $this->masterList[154]['values'][5] = '/LifeSkills/';
    $this->masterList[154]['values'][6] = '/LifeSkills/';

    $this->masterList[198]['variable'] = '~clientsiteschooltitle~';
    $this->masterList[198]['values'][1] = 'Life Skills | Soulegria';
    $this->masterList[198]['values'][2] = 'Life Skills | Soulegria';
    $this->masterList[198]['values'][3] = 'Life Skills | Soulegria';
    $this->masterList[198]['values'][4] = 'Life Skills | Soulegria';
    $this->masterList[198]['values'][5] = 'Life Skills | Soulegria';
    $this->masterList[198]['values'][6] = 'Life Skills | Soulegria';

    $this->masterList[155]['variable'] = '~clientsiteother~';
    $this->masterList[155]['values'][1] = '/LifeSkills/';
    $this->masterList[155]['values'][2] = '/LifeSkills/';
    $this->masterList[155]['values'][3] = '/LifeSkills/';
    $this->masterList[155]['values'][4] = '/LifeSkills/';
    $this->masterList[155]['values'][5] = '/LifeSkills/';
    $this->masterList[155]['values'][6] = '/LifeSkills/';

    $this->masterList[199]['variable'] = '~clientsiteothertitle~';
    $this->masterList[199]['values'][1] = 'Life Skills | Soulegria';
    $this->masterList[199]['values'][2] = 'Life Skills | Soulegria';
    $this->masterList[199]['values'][3] = 'Life Skills | Soulegria';
    $this->masterList[199]['values'][4] = 'Life Skills | Soulegria';
    $this->masterList[199]['values'][5] = 'Life Skills | Soulegria';
    $this->masterList[199]['values'][6] = 'Life Skills | Soulegria';

    $this->masterList[156]['variable'] = '~clientsitetherapy1~';
    $this->masterList[156]['values'][1] = '/approach/';
    $this->masterList[156]['values'][2] = '/approach/';
    $this->masterList[156]['values'][3] = '/approach/';
    $this->masterList[156]['values'][4] = '/approach/';
    $this->masterList[156]['values'][5] = '/approach/';
    $this->masterList[156]['values'][6] = '/approach/';

    $this->masterList[200]['variable'] = '~clientsitetherapytitle1~';
    $this->masterList[200]['values'][1] = 'Therapeutic Approach | Soulegria';
    $this->masterList[200]['values'][2] = 'Therapeutic Approach | Soulegria';
    $this->masterList[200]['values'][3] = 'Therapeutic Approach | Soulegria';
    $this->masterList[200]['values'][4] = 'Therapeutic Approach | Soulegria';
    $this->masterList[200]['values'][5] = 'Therapeutic Approach | Soulegria';
    $this->masterList[200]['values'][6] = 'Therapeutic Approach | Soulegria';

    $this->masterList[157]['variable'] = '~clientsitetherapy2~';
    $this->masterList[157]['values'][1] = '/program/';
    $this->masterList[157]['values'][2] = '/program/';
    $this->masterList[157]['values'][3] = '/program/';
    $this->masterList[157]['values'][4] = '/program/';
    $this->masterList[157]['values'][5] = '/program/';
    $this->masterList[157]['values'][6] = '/program/';

    $this->masterList[201]['variable'] = '~clientsitetherapytitle2~';
    $this->masterList[201]['values'][1] = 'Our Program | Soulegria';
    $this->masterList[201]['values'][2] = 'Our Program | Soulegria';
    $this->masterList[201]['values'][3] = 'Our Program | Soulegria';
    $this->masterList[201]['values'][4] = 'Our Program | Soulegria';
    $this->masterList[201]['values'][5] = 'Our Program | Soulegria';
    $this->masterList[201]['values'][6] = 'Our Program | Soulegria';

    $this->masterList[158]['variable'] = '~clientsitetherapy3~';
    $this->masterList[158]['values'][1] = '/program/';
    $this->masterList[158]['values'][2] = '/program/';
    $this->masterList[158]['values'][3] = '/program/';
    $this->masterList[158]['values'][4] = '/program/';
    $this->masterList[158]['values'][5] = '/program/';
    $this->masterList[158]['values'][6] = '/program/';

    $this->masterList[202]['variable'] = '~clientsitetherapytitle3~';
    $this->masterList[202]['values'][1] = 'Our Program | Soulegria';
    $this->masterList[202]['values'][2] = 'Our Program | Soulegria';
    $this->masterList[202]['values'][3] = 'Our Program | Soulegria';
    $this->masterList[202]['values'][4] = 'Our Program | Soulegria';
    $this->masterList[202]['values'][5] = 'Our Program | Soulegria';
    $this->masterList[202]['values'][6] = 'Our Program | Soulegria';

    $this->masterList[159]['variable'] = '~clientsiteseoimage~';
    $this->masterList[159]['values'][1] = '/approach/';
    $this->masterList[159]['values'][2] = '/approach/';
    $this->masterList[159]['values'][3] = '/approach/';
    $this->masterList[159]['values'][4] = '/approach/';
    $this->masterList[159]['values'][5] = '/approach/';
    $this->masterList[159]['values'][6] = '/approach/';

    $this->masterList[25]['variable'] = '~clienttype1~';
    $this->masterList[25]['values'][1] = 'individualized, client-centered transitional program';
    $this->masterList[25]['values'][2] = 'individualized, client-centered transitional program';
    $this->masterList[25]['values'][3] = 'individualized, client-centered transitional program';
    $this->masterList[25]['values'][4] = 'individualized, client-centered transitional program';
    $this->masterList[25]['values'][5] = 'individualized, client-centered transitional program';
    $this->masterList[25]['values'][6] = 'individualized, client-centered transitional program';

    $this->masterList[47]['variable'] = '~capclienttype1~';
    $this->masterList[47]['values'][1] = 'Individualized - Client Centered Transitional Program';
    $this->masterList[47]['values'][2] = 'Individualized - Client Centered Transitional Program';
    $this->masterList[47]['values'][3] = 'Individualized - Client Centered Transitional Program';
    $this->masterList[47]['values'][4] = 'Individualized - Client Centered Transitional Program';
    $this->masterList[47]['values'][5] = 'Individualized - Client Centered Transitional Program';
    $this->masterList[47]['values'][6] = 'Individualized - Client Centered Transitional Program';

    $this->masterList[114]['variable'] = '~clienttypetherapy~';
    $this->masterList[114]['values'][1] = 'individualized, client-centered transitional program';
    $this->masterList[114]['values'][2] = 'individualized, client-centered transitional program';
    $this->masterList[114]['values'][3] = 'individualized, client-centered transitional program';
    $this->masterList[114]['values'][4] = 'individualized, client-centered transitional program';
    $this->masterList[114]['values'][5] = 'individualized, client-centered transitional program';
    $this->masterList[114]['values'][6] = 'individualized, client-centered transitional program';

    $this->masterList[115]['variable'] = '~capclienttypetherapy~';
    $this->masterList[115]['values'][1] = 'Individualized, Client-Centered Transitional Program';
    $this->masterList[115]['values'][2] = 'Individualized, Client-Centered Transitional Program';
    $this->masterList[115]['values'][3] = 'Individualized, Client-Centered Transitional Program';
    $this->masterList[115]['values'][4] = 'Individualized, Client-Centered Transitional Program';
    $this->masterList[115]['values'][5] = 'Individualized, Client-Centered Transitional Program';
    $this->masterList[115]['values'][6] = 'Individualized, Client-Centered Transitional Program';

    $this->masterList[26]['variable'] = '~clienttype2~';
    $this->masterList[26]['values'][1] = 'education and vocational training facility';
    $this->masterList[26]['values'][2] = 'education and vocational training facility';
    $this->masterList[26]['values'][3] = 'education and vocational training facility';
    $this->masterList[26]['values'][4] = 'education and vocational training facility';
    $this->masterList[26]['values'][5] = 'education and vocational training facility';
    $this->masterList[26]['values'][6] = 'education and vocational training facility';

    $this->masterList[48]['variable'] = '~capclienttype2~';
    $this->masterList[48]['values'][1] = 'Education and Vocational Training Facility';
    $this->masterList[48]['values'][2] = 'Education and Vocational Training Facility';
    $this->masterList[48]['values'][3] = 'Education and Vocational Training Facility';
    $this->masterList[48]['values'][4] = 'Education and Vocational Training Facility';
    $this->masterList[48]['values'][5] = 'Education and Vocational Training Facility';
    $this->masterList[48]['values'][6] = 'Education and Vocational Training Facility';

    $this->masterList[116]['variable'] = '~clienttypeschool~';
    $this->masterList[116]['values'][1] = 'education and vocational training facility';
    $this->masterList[116]['values'][2] = 'education and vocational training facility';
    $this->masterList[116]['values'][3] = 'education and vocational training facility';
    $this->masterList[116]['values'][4] = 'education and vocational training facility';
    $this->masterList[116]['values'][5] = 'education and vocational training facility';
    $this->masterList[116]['values'][6] = 'education and vocational training facility';

    $this->masterList[117]['variable'] = '~capclienttypeschool~';
    $this->masterList[117]['values'][1] = 'Education and Vocational Training Facility';
    $this->masterList[117]['values'][2] = 'Education and Vocational Training Facility';
    $this->masterList[117]['values'][3] = 'Education and Vocational Training Facility';
    $this->masterList[117]['values'][4] = 'Education and Vocational Training Facility';
    $this->masterList[117]['values'][5] = 'Education and Vocational Training Facility';
    $this->masterList[117]['values'][6] = 'Education and Vocational Training Facility';

    $this->masterList[27]['variable'] = '~clienttype3~';
    $this->masterList[27]['values'][1] = 'life skills development &amp; independent living program';
    $this->masterList[27]['values'][2] = 'life skills development &amp; independent living program';
    $this->masterList[27]['values'][3] = 'life skills development &amp; independent living program';
    $this->masterList[27]['values'][4] = 'life skills development &amp; independent living program';
    $this->masterList[27]['values'][5] = 'life skills development &amp; independent living program';
    $this->masterList[27]['values'][6] = 'life skills development &amp; independent living program';

    $this->masterList[49]['variable'] = '~capclienttype3~';
    $this->masterList[49]['values'][1] = 'Life Skills Development and Independent Living Program';
    $this->masterList[49]['values'][2] = 'Life Skills Development and Independent Living Program';
    $this->masterList[49]['values'][3] = 'Life Skills Development and Independent Living Program';
    $this->masterList[49]['values'][4] = 'Life Skills Development and Independent Living Program';
    $this->masterList[49]['values'][5] = 'Life Skills Development and Independent Living Program';
    $this->masterList[49]['values'][6] = 'Life Skills Development and Independent Living Program';

    $this->masterList[118]['variable'] = '~clienttypeother~';
    $this->masterList[118]['values'][1] = 'life skills development &amp; independent living program';
    $this->masterList[118]['values'][2] = 'life skills development &amp; independent living program';
    $this->masterList[118]['values'][3] = 'life skills development &amp; independent living program';
    $this->masterList[118]['values'][4] = 'life skills development &amp; independent living program';
    $this->masterList[118]['values'][5] = 'life skills development &amp; independent living program';
    $this->masterList[118]['values'][6] = 'life skills development &amp; independent living program';

    $this->masterList[119]['variable'] = '~capclienttypeother~';
    $this->masterList[119]['values'][1] = 'Life Skills Development and Independent Living Program';
    $this->masterList[119]['values'][2] = 'Life Skills Development and Independent Living Program';
    $this->masterList[119]['values'][3] = 'Life Skills Development and Independent Living Program';
    $this->masterList[119]['values'][4] = 'Life Skills Development and Independent Living Program';
    $this->masterList[119]['values'][5] = 'Life Skills Development and Independent Living Program';
    $this->masterList[119]['values'][6] = 'Life Skills Development and Independent Living Program';

    $this->masterList[28]['variable'] = '~clienttherapy1~';
    $this->masterList[28]['values'][1] = 'therapeutic intervention (Individual, group, &amp; experiential therapy)';
    $this->masterList[28]['values'][2] = 'therapeutic intervention (Individual, group, &amp; experiential therapy)';
    $this->masterList[28]['values'][3] = 'therapeutic intervention (Individual, group, &amp; experiential therapy)';
    $this->masterList[28]['values'][4] = 'therapeutic intervention (Individual, group, &amp; experiential therapy)';
    $this->masterList[28]['values'][5] = 'therapeutic intervention (Individual, group, &amp; experiential therapy)';
    $this->masterList[28]['values'][6] = 'therapeutic intervention (Individual, group, &amp; experiential therapy)';

    $this->masterList[50]['variable'] = '~capclienttherapy1~';
    $this->masterList[50]['values'][1] = 'Therapeutic Intervention';
    $this->masterList[50]['values'][2] = 'Therapeutic Intervention';
    $this->masterList[50]['values'][3] = 'Therapeutic Intervention';
    $this->masterList[50]['values'][4] = 'Therapeutic Intervention';
    $this->masterList[50]['values'][5] = 'Therapeutic Intervention';
    $this->masterList[50]['values'][6] = 'Therapeutic Intervention';

    $this->masterList[29]['variable'] = '~clienttherapy2~';
    $this->masterList[29]['values'][1] = 'adventure therapy (recreation &amp; outdoor activities)';
    $this->masterList[29]['values'][2] = 'adventure therapy (recreation &amp; outdoor activities)';
    $this->masterList[29]['values'][3] = 'adventure therapy (recreation &amp; outdoor activities)';
    $this->masterList[29]['values'][4] = 'adventure therapy (recreation &amp; outdoor activities)';
    $this->masterList[29]['values'][5] = 'adventure therapy (recreation &amp; outdoor activities)';
    $this->masterList[29]['values'][6] = 'adventure therapy (recreation &amp; outdoor activities)';

    $this->masterList[51]['variable'] = '~capclienttherapy2~';
    $this->masterList[51]['values'][1] = 'Adventure Therapy';
    $this->masterList[51]['values'][2] = 'Adventure Therapy';
    $this->masterList[51]['values'][3] = 'Adventure Therapy';
    $this->masterList[51]['values'][4] = 'Adventure Therapy';
    $this->masterList[51]['values'][5] = 'Adventure Therapy';
    $this->masterList[51]['values'][6] = 'Adventure Therapy';

    $this->masterList[30]['variable'] = '~clienttherapy3~';
    $this->masterList[30]['values'][1] = 'community service activities';
    $this->masterList[30]['values'][2] = 'community service activities';
    $this->masterList[30]['values'][3] = 'community service activities';
    $this->masterList[30]['values'][4] = 'community service activities';
    $this->masterList[30]['values'][5] = 'community service activities';
    $this->masterList[30]['values'][6] = 'community service activities';

    $this->masterList[52]['variable'] = '~capclienttherapy3~';
    $this->masterList[52]['values'][1] = 'Community Service Activities';
    $this->masterList[52]['values'][2] = 'Community Service Activities';
    $this->masterList[52]['values'][3] = 'Community Service Activities';
    $this->masterList[52]['values'][4] = 'Community Service Activities';
    $this->masterList[52]['values'][5] = 'Community Service Activities';
    $this->masterList[52]['values'][6] = 'Community Service Activities';

    $this->masterList[11]['variable'] = '~personteen1~';
    $this->masterList[11]['values'][1] = 'teen';
    $this->masterList[11]['values'][2] = 'teen';
    $this->masterList[11]['values'][3] = 'teen';
    $this->masterList[11]['values'][4] = 'adolescent';
    $this->masterList[11]['values'][5] = 'adolescent';
    $this->masterList[11]['values'][6] = 'adolescent';

    $this->masterList[36]['variable'] = '~personteen2~';
    $this->masterList[36]['values'][1] = 'teenager';
    $this->masterList[36]['values'][2] = 'teenager';
    $this->masterList[36]['values'][3] = 'teenager';
    $this->masterList[36]['values'][4] = 'teen';
    $this->masterList[36]['values'][5] = 'adolescent';
    $this->masterList[36]['values'][6] = 'teen';

    $this->masterList[12]['variable'] = '~personteenpl1~';
    $this->masterList[12]['values'][1] = 'teens';
    $this->masterList[12]['values'][2] = 'teens';
    $this->masterList[12]['values'][3] = 'teenage boys and girls';
    $this->masterList[12]['values'][4] = 'adolescents';
    $this->masterList[12]['values'][5] = 'adolescents';
    $this->masterList[12]['values'][6] = 'teenagers';

    $this->masterList[37]['variable'] = '~personteenpl2~';
    $this->masterList[37]['values'][1] = 'teenagers';
    $this->masterList[37]['values'][2] = 'teenagers';
    $this->masterList[37]['values'][3] = 'teens';
    $this->masterList[37]['values'][4] = 'teenage boys and girls';
    $this->masterList[37]['values'][5] = 'teenage boys and girls';
    $this->masterList[37]['values'][6] = 'adolescents';

    $this->masterList[57]['variable'] = '~cappersonteen1~';
    $this->masterList[57]['values'][1] = 'Teen';
    $this->masterList[57]['values'][2] = 'Teen';
    $this->masterList[57]['values'][3] = 'Teen';
    $this->masterList[57]['values'][4] = 'Adolescent';
    $this->masterList[57]['values'][5] = 'Adolescent';
    $this->masterList[57]['values'][6] = 'Adolescent';

    $this->masterList[58]['variable'] = '~cappersonteen2~';
    $this->masterList[58]['values'][1] = 'Teenager';
    $this->masterList[58]['values'][2] = 'Teenager';
    $this->masterList[58]['values'][3] = 'Teenager';
    $this->masterList[58]['values'][4] = 'Teen';
    $this->masterList[58]['values'][5] = 'Adolescent';
    $this->masterList[58]['values'][6] = 'Teen';

    $this->masterList[59]['variable'] = '~cappersonteenpl1~';
    $this->masterList[59]['values'][1] = 'Teens';
    $this->masterList[59]['values'][2] = 'Teens';
    $this->masterList[59]['values'][3] = 'Teenage Boys and Girls';
    $this->masterList[59]['values'][4] = 'Adolescents';
    $this->masterList[59]['values'][5] = 'Adolescents';
    $this->masterList[59]['values'][6] = 'Teenagers';

    $this->masterList[60]['variable'] = '~cappersonteenpl2~';
    $this->masterList[60]['values'][1] = 'Teenagers';
    $this->masterList[60]['values'][2] = 'Teenagers';
    $this->masterList[60]['values'][3] = 'Teens';
    $this->masterList[60]['values'][4] = 'Teenage Boys and Girls';
    $this->masterList[60]['values'][5] = 'Teenage Boys and Girls';
    $this->masterList[60]['values'][6] = 'Adolescents';

    $this->masterList[13]['variable'] = '~personya~';
    $this->masterList[13]['values'][1] = 'young adult';
    $this->masterList[13]['values'][2] = 'young adult';
    $this->masterList[13]['values'][3] = 'young man or woman';
    $this->masterList[13]['values'][4] = 'young adult';
    $this->masterList[13]['values'][5] = 'young man/woman';
    $this->masterList[13]['values'][6] = 'young person';

    $this->masterList[14]['variable'] = '~personyapl~';
    $this->masterList[14]['values'][1] = 'young men and women';
    $this->masterList[14]['values'][2] = 'young adults';
    $this->masterList[14]['values'][3] = 'young men and young women';
    $this->masterList[14]['values'][4] = 'young adults';
    $this->masterList[14]['values'][5] = 'young adult men/women';
    $this->masterList[14]['values'][6] = 'young people';

    $this->masterList[63]['variable'] = '~cappersonya~';
    $this->masterList[63]['values'][1] = 'Young Adult';
    $this->masterList[63]['values'][2] = 'Young Adult';
    $this->masterList[63]['values'][3] = 'Young Man or Woman';
    $this->masterList[63]['values'][4] = 'Young Adult';
    $this->masterList[63]['values'][5] = 'Young Man/Woman';
    $this->masterList[63]['values'][6] = 'Young Person';

    $this->masterList[64]['variable'] = '~cappersonyapl~';
    $this->masterList[64]['values'][1] = 'Young Adults';
    $this->masterList[64]['values'][2] = 'Young Men and Women';
    $this->masterList[64]['values'][3] = 'Young Adults';
    $this->masterList[64]['values'][4] = 'Young Men and Women';
    $this->masterList[64]['values'][5] = 'Young People';
    $this->masterList[64]['values'][6] = 'Young Men/Women';

    $this->masterList[21]['variable'] = '~programforya~';
    $this->masterList[21]['values'][1] = 'for struggling young men and women';
    $this->masterList[21]['values'][2] = 'for young adults';
    $this->masterList[21]['values'][3] = 'for struggling young adults';
    $this->masterList[21]['values'][4] = 'for troubled young men and women';
    $this->masterList[21]['values'][5] = 'for troubled young adults';
    $this->masterList[21]['values'][6] = 'for struggling young adults';

    $this->masterList[81]['variable'] = '~capprogramforya~';
    $this->masterList[81]['values'][1] = 'For Struggling Young Men and Women';
    $this->masterList[81]['values'][2] = 'For Young Adults';
    $this->masterList[81]['values'][3] = 'For Struggling Young Adults';
    $this->masterList[81]['values'][4] = 'For Troubled Young Men and Women';
    $this->masterList[81]['values'][5] = 'For Troubled Young Adults';
    $this->masterList[81]['values'][6] = 'For Struggling Young Adults';

    $this->masterList[128]['variable'] = '~forcopingyas~';
    $this->masterList[128]['values'][1] = 'for struggling young men and women';
    $this->masterList[128]['values'][2] = 'for young adults';
    $this->masterList[128]['values'][3] = 'for struggling young adults';
    $this->masterList[128]['values'][4] = 'for troubled young men and women';
    $this->masterList[128]['values'][5] = 'for troubled young adults';
    $this->masterList[128]['values'][6] = 'for struggling young adults';

    $this->masterList[129]['variable'] = '~capforcopingyas~';
    $this->masterList[129]['values'][1] = 'for Troubled Young Adults';
    $this->masterList[129]['values'][2] = 'for Struggling Young Adults';
    $this->masterList[129]['values'][3] = 'for Troubled Youth';
    $this->masterList[129]['values'][4] = 'for Struggling Youth';
    $this->masterList[129]['values'][5] = 'for Young Adults';
    $this->masterList[129]['values'][6] = 'for Struggling Young Adults';

    $this->masterList[8]['variable'] = '~issueaddict~';
    $this->masterList[8]['values'][1] = 'substance abuse';
    $this->masterList[8]['values'][2] = 'drug abuse (prescription/otc)';
    $this->masterList[8]['values'][3] = 'drug addiction';
    $this->masterList[8]['values'][4] = 'addiction (including gaming)';
    $this->masterList[8]['values'][5] = 'chemical dependency';
    $this->masterList[8]['values'][6] = 'alcohol abuse';

    $this->masterList[72]['variable'] = '~capissueaddict~';
    $this->masterList[72]['values'][1] = 'Substance Abuse';
    $this->masterList[72]['values'][2] = 'Drug Abuse';
    $this->masterList[72]['values'][3] = 'Drug Addiction';
    $this->masterList[72]['values'][4] = 'Addiction';
    $this->masterList[72]['values'][5] = 'Chemical Dependency';
    $this->masterList[72]['values'][6] = 'Alcohol Abuse';

    $this->masterList[87]['variable'] = '~issueaddict2~';
    $this->masterList[87]['values'][1] = 'alcohol use';
    $this->masterList[87]['values'][2] = 'substance use';
    $this->masterList[87]['values'][3] = 'alcoholism';
    $this->masterList[87]['values'][4] = 'drug dependency';
    $this->masterList[87]['values'][5] = 'substance addiction (prescription/otc)';
    $this->masterList[87]['values'][6] = 'drug use (prescription/otc)';

    $this->masterList[100]['variable'] = '~capissueaddict2~';
    $this->masterList[100]['values'][1] = 'Alcohol Use';
    $this->masterList[100]['values'][2] = 'Substance Use';
    $this->masterList[100]['values'][3] = 'Alcoholism';
    $this->masterList[100]['values'][4] = 'Drug Dependency';
    $this->masterList[100]['values'][5] = 'Substance Addiction';
    $this->masterList[100]['values'][6] = 'Drug Use';

    $this->masterList[9]['variable'] = '~issuemental~';
    $this->masterList[9]['values'][1] = 'depression';
    $this->masterList[9]['values'][2] = 'anxiety';
    $this->masterList[9]['values'][3] = 'low self-esteem';
    $this->masterList[9]['values'][4] = 'mood disorders';
    $this->masterList[9]['values'][5] = 'self-harming behaviors';
    $this->masterList[9]['values'][6] = 'ADD/ADHD (attentional disorders)';

    $this->masterList[73]['variable'] = '~capissuemental~';
    $this->masterList[73]['values'][1] = 'Depression';
    $this->masterList[73]['values'][2] = 'Anxiety';
    $this->masterList[73]['values'][3] = 'Low Self-Esteem';
    $this->masterList[73]['values'][4] = 'Mood Disorders';
    $this->masterList[73]['values'][5] = 'Self-Harming Behaviors';
    $this->masterList[73]['values'][6] = 'ADHD';

    $this->masterList[89]['variable'] = '~issuemental2~';
    $this->masterList[89]['values'][1] = 'eating disorders';
    $this->masterList[89]['values'][2] = 'divorce reaction';
    $this->masterList[89]['values'][3] = 'anxiety';
    $this->masterList[89]['values'][4] = 'impulsiveness';
    $this->masterList[89]['values'][5] = 'learning disorders';
    $this->masterList[89]['values'][6] = 'bipolar disorder';

    $this->masterList[102]['variable'] = '~capissuemental2~';
    $this->masterList[102]['values'][1] = 'Eating Disorders';
    $this->masterList[102]['values'][2] = 'Divorce Reaction';
    $this->masterList[102]['values'][3] = 'Emotional Disorders';
    $this->masterList[102]['values'][4] = 'Impulsiveness';
    $this->masterList[102]['values'][5] = 'Learning Disorders';
    $this->masterList[102]['values'][6] = 'Bipolar Disorder';

    $this->masterList[10]['variable'] = '~issueattitude~';
    $this->masterList[10]['values'][1] = 'failure to launch';
    $this->masterList[10]['values'][2] = 'rebelliousness';
    $this->masterList[10]['values'][3] = 'defiance';
    $this->masterList[10]['values'][4] = 'sexual promiscuity';
    $this->masterList[10]['values'][5] = 'narcissistic behavior';
    $this->masterList[10]['values'][6] = 'anger issues';

    $this->masterList[74]['variable'] = '~capissueattitude~';
    $this->masterList[74]['values'][1] = 'Failure to Launch';
    $this->masterList[74]['values'][2] = 'Rebelliousness';
    $this->masterList[74]['values'][3] = 'Defiance';
    $this->masterList[74]['values'][4] = 'Sexual Promiscuity';
    $this->masterList[74]['values'][5] = 'Narcissistic Behavior';
    $this->masterList[74]['values'][6] = 'Anger Issues';

    $this->masterList[88]['variable'] = '~issueattitude2~';
    $this->masterList[88]['values'][1] = 'behavioral issues';
    $this->masterList[88]['values'][2] = 'under-achievement';
    $this->masterList[88]['values'][3] = 'social problems';
    $this->masterList[88]['values'][4] = 'anger problems';
    $this->masterList[88]['values'][5] = 'failure to launch';
    $this->masterList[88]['values'][6] = 'peer conflict';

    $this->masterList[101]['variable'] = '~capissueattitude2~';
    $this->masterList[101]['values'][1] = 'Behavioral Issues';
    $this->masterList[101]['values'][2] = 'Under-achievement';
    $this->masterList[101]['values'][3] = 'Social Problems';
    $this->masterList[101]['values'][4] = 'Anger Problems';
    $this->masterList[101]['values'][5] = 'Failure to Launch';
    $this->masterList[101]['values'][6] = 'Peer Conflict';

    $this->masterList[17]['variable'] = '~consultant~';
    $this->masterList[17]['values'][1] = 'admissions specialist';
    $this->masterList[17]['values'][2] = 'consultant';
    $this->masterList[17]['values'][3] = 'intake counselor';
    $this->masterList[17]['values'][4] = 'family consultant';
    $this->masterList[17]['values'][5] = 'admissions specialist';
    $this->masterList[17]['values'][6] = 'family advocate';

    $this->masterList[77]['variable'] = '~capconsultant~';
    $this->masterList[77]['values'][1] = 'Admissions Specialist';
    $this->masterList[77]['values'][2] = 'Consultant';
    $this->masterList[77]['values'][3] = 'Intake counselor';
    $this->masterList[77]['values'][4] = 'Family consultant';
    $this->masterList[77]['values'][5] = 'Admissions Specialist';
    $this->masterList[77]['values'][6] = 'Family advocate';

    $this->masterList[2]['variable'] = '~copeadj1~';
    $this->masterList[2]['values'][1] = 'at-risk';
    $this->masterList[2]['values'][2] = 'troubled';
    $this->masterList[2]['values'][3] = 'struggling';
    $this->masterList[2]['values'][4] = 'at-risk';
    $this->masterList[2]['values'][5] = 'troubled';
    $this->masterList[2]['values'][6] = 'struggling';

    $this->masterList[35]['variable'] = '~copeadj2~';
    $this->masterList[35]['values'][1] = 'troubled';
    $this->masterList[35]['values'][2] = 'struggling';
    $this->masterList[35]['values'][3] = 'at-risk';
    $this->masterList[35]['values'][4] = 'troubled';
    $this->masterList[35]['values'][5] = 'struggling';
    $this->masterList[35]['values'][6] = 'at-risk';

    $this->masterList[120]['variable'] = '~dedicate~';
    $this->masterList[120]['values'][1] = 'commit';
    $this->masterList[120]['values'][2] = 'dedicate';
    $this->masterList[120]['values'][3] = 'devote';
    $this->masterList[120]['values'][4] = 'pledge';
    $this->masterList[120]['values'][5] = 'apply';
    $this->masterList[120]['values'][6] = 'dedicate';

    $this->masterList[121]['variable'] = '~capdedicate~';
    $this->masterList[121]['values'][1] = 'Commit';
    $this->masterList[121]['values'][2] = 'Dedicate';
    $this->masterList[121]['values'][3] = 'Devote';
    $this->masterList[121]['values'][4] = 'Pledge';
    $this->masterList[121]['values'][5] = 'Apply';
    $this->masterList[121]['values'][6] = 'Dedicate';

    $this->masterList[86]['variable'] = '~dedicated~';
    $this->masterList[86]['values'][1] = 'committed';
    $this->masterList[86]['values'][2] = 'dedicated';
    $this->masterList[86]['values'][3] = 'devoted';
    $this->masterList[86]['values'][4] = 'committed';
    $this->masterList[86]['values'][5] = 'dedicated';
    $this->masterList[86]['values'][6] = 'devoted';

    $this->masterList[99]['variable'] = '~capdedicated~';
    $this->masterList[99]['values'][1] = 'Committed';
    $this->masterList[99]['values'][2] = 'Dedicated';
    $this->masterList[99]['values'][3] = 'Devoted';
    $this->masterList[99]['values'][4] = 'Dedicated';
    $this->masterList[99]['values'][5] = 'Devoted';
    $this->masterList[99]['values'][6] = 'Faithful';

    $this->masterList[122]['variable'] = '~dedicating~';
    $this->masterList[122]['values'][1] = 'dedicating';
    $this->masterList[122]['values'][2] = 'devoting';
    $this->masterList[122]['values'][3] = 'committing';
    $this->masterList[122]['values'][4] = 'dedicating';
    $this->masterList[122]['values'][5] = 'devoting';
    $this->masterList[122]['values'][6] = 'committing';

    $this->masterList[123]['variable'] = '~capdedicating~';
    $this->masterList[123]['values'][1] = 'Dedicating';
    $this->masterList[123]['values'][2] = 'Devoting';
    $this->masterList[123]['values'][3] = 'Committing';
    $this->masterList[123]['values'][4] = 'Dedicating';
    $this->masterList[123]['values'][5] = 'Devoting';
    $this->masterList[123]['values'][6] = 'Pledging';

    $this->masterList[124]['variable'] = '~dedication~';
    $this->masterList[124]['values'][1] = 'devotion';
    $this->masterList[124]['values'][2] = 'commitment';
    $this->masterList[124]['values'][3] = 'dedication';
    $this->masterList[124]['values'][4] = 'devotion';
    $this->masterList[124]['values'][5] = 'commitment';
    $this->masterList[124]['values'][6] = 'diligence';

    $this->masterList[125]['variable'] = '~capdedication~';
    $this->masterList[125]['values'][1] = 'Devotion';
    $this->masterList[125]['values'][2] = 'Commitment';
    $this->masterList[125]['values'][3] = 'Dedication';
    $this->masterList[125]['values'][4] = 'Devotion';
    $this->masterList[125]['values'][5] = 'Commitment';
    $this->masterList[125]['values'][6] = 'Diligence';

    $this->masterList[150]['variable'] = '~serve~';
    $this->masterList[150]['values'][1] = 'counsel';
    $this->masterList[150]['values'][2] = 'guide';
    $this->masterList[150]['values'][3] = 'help';
    $this->masterList[150]['values'][4] = 'support';
    $this->masterList[150]['values'][5] = 'assist';
    $this->masterList[150]['values'][6] = 'direct';

    $this->masterList[151]['variable'] = '~capserve~';
    $this->masterList[151]['values'][1] = 'Counsel';
    $this->masterList[151]['values'][2] = 'Guide';
    $this->masterList[151]['values'][3] = 'Help';
    $this->masterList[151]['values'][4] = 'Support';
    $this->masterList[151]['values'][5] = 'Assist';
    $this->masterList[151]['values'][6] = 'Direct';

    $this->masterList[19]['variable'] = '~service1~';
    $this->masterList[19]['values'][1] = 'help';
    $this->masterList[19]['values'][2] = 'guidance';
    $this->masterList[19]['values'][3] = 'help';
    $this->masterList[19]['values'][4] = 'support';
    $this->masterList[19]['values'][5] = 'assistance';
    $this->masterList[19]['values'][6] = 'direction';

    $this->masterList[38]['variable'] = '~service2~';
    $this->masterList[38]['values'][1] = 'assistance';
    $this->masterList[38]['values'][2] = 'help';
    $this->masterList[38]['values'][3] = 'guidance';
    $this->masterList[38]['values'][4] = 'direction';
    $this->masterList[38]['values'][5] = 'support';
    $this->masterList[38]['values'][6] = 'support';

    $this->masterList[97]['variable'] = '~servicing~';
    $this->masterList[97]['values'][1] = 'guiding';
    $this->masterList[97]['values'][2] = 'counseling';
    $this->masterList[97]['values'][3] = 'supporting';
    $this->masterList[97]['values'][4] = 'helping';
    $this->masterList[97]['values'][5] = 'directing';
    $this->masterList[97]['values'][6] = 'assisting';

    $this->masterList[40]['variable'] = '~studentteen~';
    $this->masterList[40]['values'][1] = 'student';
    $this->masterList[40]['values'][2] = 'young student';
    $this->masterList[40]['values'][3] = 'client';
    $this->masterList[40]['values'][4] = 'young client';
    $this->masterList[40]['values'][5] = 'student';
    $this->masterList[40]['values'][6] = 'teen student';

    $this->masterList[41]['variable'] = '~studentya~';
    $this->masterList[41]['values'][1] = 'client';
    $this->masterList[41]['values'][2] = 'student';
    $this->masterList[41]['values'][3] = 'student';
    $this->masterList[41]['values'][4] = 'client';
    $this->masterList[41]['values'][5] = 'client';
    $this->masterList[41]['values'][6] = 'student';

    $this->masterList[3]['variable'] = '~coping~';
    $this->masterList[3]['values'][1] = 'experiencing';
    $this->masterList[3]['values'][2] = 'coping with';
    $this->masterList[3]['values'][3] = 'struggling with';
    $this->masterList[3]['values'][4] = 'suffering from';
    $this->masterList[3]['values'][5] = 'wrestling with';
    $this->masterList[3]['values'][6] = 'battling';

    $this->masterList[4]['variable'] = '~undergoing~';
    $this->masterList[4]['values'][1] = 'experiencing';
    $this->masterList[4]['values'][2] = 'undergoing';
    $this->masterList[4]['values'][3] = 'going through';
    $this->masterList[4]['values'][4] = 'taking part in';
    $this->masterList[4]['values'][5] = 'experiencing';
    $this->masterList[4]['values'][6] = 'undergoing';

    $this->masterList[95]['variable'] = '~recover~';
    $this->masterList[95]['values'][1] = 'heal';
    $this->masterList[95]['values'][2] = 'recover';
    $this->masterList[95]['values'][3] = 'transform';
    $this->masterList[95]['values'][4] = 'change';
    $this->masterList[95]['values'][5] = 'rehabilitate';
    $this->masterList[95]['values'][6] = 'restore';

    $this->masterList[5]['variable'] = '~recovery~';
    $this->masterList[5]['values'][1] = 'restoration';
    $this->masterList[5]['values'][2] = 'transformation';
    $this->masterList[5]['values'][3] = 'change';
    $this->masterList[5]['values'][4] = 'remediation';
    $this->masterList[5]['values'][5] = 'recovery';
    $this->masterList[5]['values'][6] = 'rehabilitation';

    $this->masterList[6]['variable'] = '~recovering~';
    $this->masterList[6]['values'][1] = 'recovering';
    $this->masterList[6]['values'][2] = 'rehabilitating';
    $this->masterList[6]['values'][3] = 'restoring';
    $this->masterList[6]['values'][4] = 'transforming';
    $this->masterList[6]['values'][5] = 'healing';
    $this->masterList[6]['values'][6] = 'remedying';

    $this->masterList[96]['variable'] = '~recovering2~';
    $this->masterList[96]['values'][1] = 'remedying';
    $this->masterList[96]['values'][2] = 'recovering';
    $this->masterList[96]['values'][3] = 'rehabilitating';
    $this->masterList[96]['values'][4] = 'restoring';
    $this->masterList[96]['values'][5] = 'transforming';
    $this->masterList[96]['values'][6] = 'healing';

    $this->masterList[148]['variable'] = '~recovered~';
    $this->masterList[148]['values'][1] = 'changed';
    $this->masterList[148]['values'][2] = 'transformed';
    $this->masterList[148]['values'][3] = 'recovered';
    $this->masterList[148]['values'][4] = 'rehabilitated';
    $this->masterList[148]['values'][5] = 'restored';
    $this->masterList[148]['values'][6] = 'transformed';

    $this->masterList[149]['variable'] = '~caprecovered~';
    $this->masterList[149]['values'][1] = 'Changed';
    $this->masterList[149]['values'][2] = 'Transformed';
    $this->masterList[149]['values'][3] = 'Recovered';
    $this->masterList[149]['values'][4] = 'Rehabilitated';
    $this->masterList[149]['values'][5] = 'Restored';
    $this->masterList[149]['values'][6] = 'Transformed';

    $this->masterList[7]['variable'] = '~feelingsad~';
    $this->masterList[7]['values'][1] = 'feeling dejected';
    $this->masterList[7]['values'][2] = 'feeling somber';
    $this->masterList[7]['values'][3] = 'feeling despondent';
    $this->masterList[7]['values'][4] = 'feeling distraught';
    $this->masterList[7]['values'][5] = 'feeling gloomy';
    $this->masterList[7]['values'][6] = 'feeling despondent';

    $this->masterList[90]['variable'] = '~offer~';
    $this->masterList[90]['values'][1] = 'provide';
    $this->masterList[90]['values'][2] = 'offer';
    $this->masterList[90]['values'][3] = 'give';
    $this->masterList[90]['values'][4] = 'provide';
    $this->masterList[90]['values'][5] = 'deliver';
    $this->masterList[90]['values'][6] = 'offer';

    $this->masterList[130]['variable'] = '~offer2~';
    $this->masterList[130]['values'][1] = 'deliver';
    $this->masterList[130]['values'][2] = 'provide';
    $this->masterList[130]['values'][3] = 'provide';
    $this->masterList[130]['values'][4] = 'offer';
    $this->masterList[130]['values'][5] = 'offer';
    $this->masterList[130]['values'][6] = 'give';

    $this->masterList[131]['variable'] = '~capoffer2~';
    $this->masterList[131]['values'][1] = 'Provide';
    $this->masterList[131]['values'][2] = 'Provide';
    $this->masterList[131]['values'][3] = 'Offer';
    $this->masterList[131]['values'][4] = 'Offer';
    $this->masterList[131]['values'][5] = 'Give';
    $this->masterList[131]['values'][6] = 'Deliver';

    $this->masterList[91]['variable'] = '~offering~';
    $this->masterList[91]['values'][1] = 'giving';
    $this->masterList[91]['values'][2] = 'providing';
    $this->masterList[91]['values'][3] = 'giving';
    $this->masterList[91]['values'][4] = 'offering';
    $this->masterList[91]['values'][5] = 'providing';
    $this->masterList[91]['values'][6] = 'offering';

    $this->masterList[92]['variable'] = '~offers~';
    $this->masterList[92]['values'][1] = 'provides';
    $this->masterList[92]['values'][2] = 'offers';
    $this->masterList[92]['values'][3] = 'offers';
    $this->masterList[92]['values'][4] = 'provides';
    $this->masterList[92]['values'][5] = 'gives';
    $this->masterList[92]['values'][6] = 'delivers';

    $this->masterList[134]['variable'] = '~offers2~';
    $this->masterList[134]['values'][1] = 'delivers';
    $this->masterList[134]['values'][2] = 'provides';
    $this->masterList[134]['values'][3] = 'gives';
    $this->masterList[134]['values'][4] = 'offers';
    $this->masterList[134]['values'][5] = 'provides';
    $this->masterList[134]['values'][6] = 'offers';

    $this->masterList[135]['variable'] = '~capoffers2~';
    $this->masterList[135]['values'][1] = 'Delivers';
    $this->masterList[135]['values'][2] = 'Provides';
    $this->masterList[135]['values'][3] = 'Gives';
    $this->masterList[135]['values'][4] = 'Offers';
    $this->masterList[135]['values'][5] = 'Provides';
    $this->masterList[135]['values'][6] = 'Offers';

    $this->masterList[132]['variable'] = '~offered~';
    $this->masterList[132]['values'][1] = 'provided';
    $this->masterList[132]['values'][2] = 'offered';
    $this->masterList[132]['values'][3] = 'given';
    $this->masterList[132]['values'][4] = 'provided';
    $this->masterList[132]['values'][5] = 'delivered';
    $this->masterList[132]['values'][6] = 'offered';

    $this->masterList[133]['variable'] = '~capoffered~';
    $this->masterList[133]['values'][1] = 'Provided';
    $this->masterList[133]['values'][2] = 'Offered';
    $this->masterList[133]['values'][3] = 'Given';
    $this->masterList[133]['values'][4] = 'Provided';
    $this->masterList[133]['values'][5] = 'Delivered';
    $this->masterList[133]['values'][6] = 'Offered';

    $this->masterList[143]['variable'] = '~quality1~';
    $this->masterList[143]['values'][1] = 'quality';
    $this->masterList[143]['values'][2] = 'choice';
    $this->masterList[143]['values'][3] = 'distinguished';
    $this->masterList[143]['values'][4] = 'superb';
    $this->masterList[143]['values'][5] = 'valued';
    $this->masterList[143]['values'][6] = 'reputable';

    $this->masterList[145]['variable'] = '~capquality1~';
    $this->masterList[145]['values'][1] = 'Quality';
    $this->masterList[145]['values'][2] = 'Choice';
    $this->masterList[145]['values'][3] = 'Distinguished';
    $this->masterList[145]['values'][4] = 'Superb';
    $this->masterList[145]['values'][5] = 'Valued';
    $this->masterList[145]['values'][6] = 'Reputable';

    $this->masterList[146]['variable'] = '~quality2~';
    $this->masterList[146]['values'][1] = 'renowned';
    $this->masterList[146]['values'][2] = 'distinguished';
    $this->masterList[146]['values'][3] = 'recognized';
    $this->masterList[146]['values'][4] = 'distinct';
    $this->masterList[146]['values'][5] = 'choice';
    $this->masterList[146]['values'][6] = 'quality';

    $this->masterList[147]['variable'] = '~capquality2~';
    $this->masterList[147]['values'][1] = 'Renowned';
    $this->masterList[147]['values'][2] = 'Distinguished';
    $this->masterList[147]['values'][3] = 'Recognized';
    $this->masterList[147]['values'][4] = 'Distinct';
    $this->masterList[147]['values'][5] = 'Choice';
    $this->masterList[147]['values'][6] = 'Quality';

    $this->masterList[15]['variable'] = '~staffadj~';
    $this->masterList[15]['values'][1] = 'licensed';
    $this->masterList[15]['values'][2] = 'professional';
    $this->masterList[15]['values'][3] = 'expert';
    $this->masterList[15]['values'][4] = 'experienced';
    $this->masterList[15]['values'][5] = 'licensed';
    $this->masterList[15]['values'][6] = 'professional';

    $this->masterList[98]['variable'] = '~staffadj2~';
    $this->masterList[98]['values'][1] = 'experienced';
    $this->masterList[98]['values'][2] = 'trained';
    $this->masterList[98]['values'][3] = 'skilled';
    $this->masterList[98]['values'][4] = 'professional';
    $this->masterList[98]['values'][5] = 'expert';
    $this->masterList[98]['values'][6] = 'licensed';

    $this->masterList[16]['variable'] = '~staff~';
    $this->masterList[16]['values'][1] = 'therapist';
    $this->masterList[16]['values'][2] = 'counselor';
    $this->masterList[16]['values'][3] = 'practitioner';
    $this->masterList[16]['values'][4] = 'clinician';
    $this->masterList[16]['values'][5] = 'therapist';
    $this->masterList[16]['values'][6] = 'counselor';

    $this->masterList[144]['variable'] = '~staff2~';
    $this->masterList[144]['values'][1] = 'counselor';
    $this->masterList[144]['values'][2] = 'therapist';
    $this->masterList[144]['values'][3] = 'counselor';
    $this->masterList[144]['values'][4] = 'practitioner';
    $this->masterList[144]['values'][5] = 'clinician';
    $this->masterList[144]['values'][6] = 'therapist';

    $this->masterList[142]['variable'] = '~capstaff2~';
    $this->masterList[142]['values'][1] = 'Counselor';
    $this->masterList[142]['values'][2] = 'Therapist';
    $this->masterList[142]['values'][3] = 'Counselor';
    $this->masterList[142]['values'][4] = 'Practitioner';
    $this->masterList[142]['values'][5] = 'Clinician';
    $this->masterList[142]['values'][6] = 'Therapist';

    $this->masterList[0]['variable'] = '~premier~';
    $this->masterList[0]['values'][1] = 'premier';
    $this->masterList[0]['values'][2] = 'leading';
    $this->masterList[0]['values'][3] = 'premier';
    $this->masterList[0]['values'][4] = 'top';
    $this->masterList[0]['values'][5] = 'superior';
    $this->masterList[0]['values'][6] = 'top-notch';

    $this->masterList[78]['variable'] = '~cappremier~';
    $this->masterList[78]['values'][1] = 'Premier';
    $this->masterList[78]['values'][2] = 'Leading';
    $this->masterList[78]['values'][3] = 'Premier';
    $this->masterList[78]['values'][4] = 'Top';
    $this->masterList[78]['values'][5] = 'Superior';
    $this->masterList[78]['values'][6] = 'Top-notch';

    $this->masterList[136]['variable'] = '~premier2~';
    $this->masterList[136]['values'][1] = 'leading';
    $this->masterList[136]['values'][2] = 'premier';
    $this->masterList[136]['values'][3] = 'leading';
    $this->masterList[136]['values'][4] = 'premier';
    $this->masterList[136]['values'][5] = 'top-notch';
    $this->masterList[136]['values'][6] = 'superior';

    $this->masterList[137]['variable'] = '~cappremier2~';
    $this->masterList[137]['values'][1] = 'Leading';
    $this->masterList[137]['values'][2] = 'Premier';
    $this->masterList[137]['values'][3] = 'Leading';
    $this->masterList[137]['values'][4] = 'Premier';
    $this->masterList[137]['values'][5] = 'Top-Notch';
    $this->masterList[137]['values'][6] = 'Superior';

    $this->masterList[1]['variable'] = '~organization1~';
    $this->masterList[1]['values'][1] = 'organization';
    $this->masterList[1]['values'][2] = 'authority';
    $this->masterList[1]['values'][3] = 'institution';
    $this->masterList[1]['values'][4] = 'resource';
    $this->masterList[1]['values'][5] = 'partnership';
    $this->masterList[1]['values'][6] = 'resource';

    $this->masterList[39]['variable'] = '~organization2~';
    $this->masterList[39]['values'][1] = 'authority';
    $this->masterList[39]['values'][2] = 'institution';
    $this->masterList[39]['values'][3] = 'resource';
    $this->masterList[39]['values'][4] = 'partnership';
    $this->masterList[39]['values'][5] = 'resource';
    $this->masterList[39]['values'][6] = 'organization';

    $this->masterList[93]['variable'] = '~organizationpl~';
    $this->masterList[93]['values'][1] = 'institutions';
    $this->masterList[93]['values'][2] = 'resources';
    $this->masterList[93]['values'][3] = 'authorities';
    $this->masterList[93]['values'][4] = 'organizations';
    $this->masterList[93]['values'][5] = 'organizations';
    $this->masterList[93]['values'][6] = 'partnerships';

    $this->masterList[18]['variable'] = '~programtype~';
    $this->masterList[18]['values'][1] = 'therapeutic program';
    $this->masterList[18]['values'][2] = 'therapeutic facility';
    $this->masterList[18]['values'][3] = 'therapeutic center';
    $this->masterList[18]['values'][4] = 'treatment program';
    $this->masterList[18]['values'][5] = 'treatment facility';
    $this->masterList[18]['values'][6] = 'treatment center';

    $this->masterList[79]['variable'] = '~capprogramtype~';
    $this->masterList[79]['values'][1] = 'Therapeutic Program';
    $this->masterList[79]['values'][2] = 'Therapeutic Facility';
    $this->masterList[79]['values'][3] = 'Therapeutic Center';
    $this->masterList[79]['values'][4] = 'Treatment Program';
    $this->masterList[79]['values'][5] = 'Treatment Facility';
    $this->masterList[79]['values'][6] = 'Treatment Center';

    $this->masterList[138]['variable'] = '~programtype2~';
    $this->masterList[138]['values'][1] = 'treatment center';
    $this->masterList[138]['values'][2] = 'treatment program';
    $this->masterList[138]['values'][3] = 'treatment facility';
    $this->masterList[138]['values'][4] = 'therapeutic center';
    $this->masterList[138]['values'][5] = 'therapeutic program';
    $this->masterList[138]['values'][6] = 'therapeutic facility';

    $this->masterList[139]['variable'] = '~capprogramtype2~';
    $this->masterList[139]['values'][1] = 'Treatment Center';
    $this->masterList[139]['values'][2] = 'Treatment Program';
    $this->masterList[139]['values'][3] = 'Treatment Facility';
    $this->masterList[139]['values'][4] = 'Therapeutic Center';
    $this->masterList[139]['values'][5] = 'Therapeutic Program';
    $this->masterList[139]['values'][6] = 'Therapeutic Facility';

    $this->masterList[94]['variable'] = '~programtypepl~';
    $this->masterList[94]['values'][1] = 'treatment centers';
    $this->masterList[94]['values'][2] = 'treatment programs';
    $this->masterList[94]['values'][3] = 'treatment facilities';
    $this->masterList[94]['values'][4] = 'therapeutic centers';
    $this->masterList[94]['values'][5] = 'therapeutic programs';
    $this->masterList[94]['values'][6] = 'therapeutic facilities';

    $this->masterList[107]['variable'] = '~capprogramtypepl~';
    $this->masterList[107]['values'][1] = 'Treatment Centers';
    $this->masterList[107]['values'][2] = 'Treatment Programs';
    $this->masterList[107]['values'][3] = 'Treatment Facilities';
    $this->masterList[107]['values'][4] = 'Therapeutic Centers';
    $this->masterList[107]['values'][5] = 'Therapeutic Programs';
    $this->masterList[107]['values'][6] = 'Therapeutic Facilities';

    $this->masterList[140]['variable'] = '~programtypepl2~';
    $this->masterList[140]['values'][1] = 'therapeutic programs';
    $this->masterList[140]['values'][2] = 'therapeutic facilities';
    $this->masterList[140]['values'][3] = 'therapeutic centers';
    $this->masterList[140]['values'][4] = 'treatment programs';
    $this->masterList[140]['values'][5] = 'treatment facilities';
    $this->masterList[140]['values'][6] = 'treatment centers';

    $this->masterList[141]['variable'] = '~capprogramtypepl2~';
    $this->masterList[141]['values'][1] = 'Therapeutic Programs';
    $this->masterList[141]['values'][2] = 'Therapeutic Facilities';
    $this->masterList[141]['values'][3] = 'Therapeutic Centers';
    $this->masterList[141]['values'][4] = 'Treatment Programs';
    $this->masterList[141]['values'][5] = 'Treatment Facilities';
    $this->masterList[141]['values'][6] = 'Treatment Centers';

    $this->masterList[20]['variable'] = '~programforteen~';
    $this->masterList[20]['values'][1] = 'for troubled adolescents';
    $this->masterList[20]['values'][2] = 'for troubled teenagers';
    $this->masterList[20]['values'][3] = 'for troubled youth';
    $this->masterList[20]['values'][4] = 'for struggling adolescents';
    $this->masterList[20]['values'][5] = 'for struggling teenagers';
    $this->masterList[20]['values'][6] = 'for struggling youth';

    $this->masterList[80]['variable'] = '~capprogramforteen~';
    $this->masterList[80]['values'][1] = 'For Troubled Adolescents';
    $this->masterList[80]['values'][2] = 'For Troubled Teenagers';
    $this->masterList[80]['values'][3] = 'For Troubled Youth';
    $this->masterList[80]['values'][4] = 'For Struggling Adolescents';
    $this->masterList[80]['values'][5] = 'For Struggling Teenagers';
    $this->masterList[80]['values'][6] = 'For Struggling Youth';

    $this->masterList[126]['variable'] = '~forcopingteens~';
    $this->masterList[126]['values'][1] = 'for struggling adolescents';
    $this->masterList[126]['values'][2] = 'for struggling teenagers';
    $this->masterList[126]['values'][3] = 'for struggling youth';
    $this->masterList[126]['values'][4] = 'for troubled teenagers';
    $this->masterList[126]['values'][5] = 'for troubled youth';
    $this->masterList[126]['values'][6] = 'for troubled adolescents';

    $this->masterList[127]['variable'] = '~capforcopingteens~';
    $this->masterList[127]['values'][1] = 'for Struggling Adolescents';
    $this->masterList[127]['values'][2] = 'for Struggling Teenagers';
    $this->masterList[127]['values'][3] = 'for Struggling Youth';
    $this->masterList[127]['values'][4] = 'for Troubled Teenagers';
    $this->masterList[127]['values'][5] = 'for Troubled Youth';
    $this->masterList[127]['values'][6] = 'for Troubled Adolescents';

    $this->masterList[31]['variable'] = '~feelinghappy~';
    $this->masterList[31]['values'][1] = 'feeling encouraged';
    $this->masterList[31]['values'][2] = 'feeling upbeat';
    $this->masterList[31]['values'][3] = 'feeling optimistic';
    $this->masterList[31]['values'][4] = 'feeling confident';
    $this->masterList[31]['values'][5] = 'feeling hopeful';
    $this->masterList[31]['values'][6] = 'feeling inspired';

    $this->masterList[32]['variable'] = '~happyadj~';
    $this->masterList[32]['values'][1] = 'enthusiastic';
    $this->masterList[32]['values'][2] = 'happy';
    $this->masterList[32]['values'][3] = 'recovering';
    $this->masterList[32]['values'][4] = 'sober';
    $this->masterList[32]['values'][5] = 'happy';
    $this->masterList[32]['values'][6] = 'enthusiastic';

    $this->masterList[33]['variable'] = '~sadadj~';
    $this->masterList[33]['values'][1] = 'discouraged';
    $this->masterList[33]['values'][2] = 'depressed';
    $this->masterList[33]['values'][3] = 'unhappy';
    $this->masterList[33]['values'][4] = 'disturbed';
    $this->masterList[33]['values'][5] = 'troubled';
    $this->masterList[33]['values'][6] = 'sad';

    $this->masterList[34]['variable'] = '~seeking~';
    $this->masterList[34]['values'][1] = 'seeking';
    $this->masterList[34]['values'][2] = 'wanting';
    $this->masterList[34]['values'][3] = 'looking for';
    $this->masterList[34]['values'][4] = 'exploring';
    $this->masterList[34]['values'][5] = 'investigating';
    $this->masterList[34]['values'][6] = 'searching for';

    $this->masterList[53]['variable'] = '~caporganization1~';
    $this->masterList[53]['values'][1] = 'Organization';
    $this->masterList[53]['values'][2] = 'Authority';
    $this->masterList[53]['values'][3] = 'Institution';
    $this->masterList[53]['values'][4] = 'Resource';
    $this->masterList[53]['values'][5] = 'Partnership';
    $this->masterList[53]['values'][6] = 'Resource';

    $this->masterList[54]['variable'] = '~caporganization2~';
    $this->masterList[54]['values'][1] = 'Authority';
    $this->masterList[54]['values'][2] = 'Institution';
    $this->masterList[54]['values'][3] = 'Resource';
    $this->masterList[54]['values'][4] = 'Partnership';
    $this->masterList[54]['values'][5] = 'Resource';
    $this->masterList[54]['values'][6] = 'Organization';

    $this->masterList[55]['variable'] = '~capcopeadj1~';
    $this->masterList[55]['values'][1] = 'Troubled';
    $this->masterList[55]['values'][2] = 'Struggling';
    $this->masterList[55]['values'][3] = 'At-risk';
    $this->masterList[55]['values'][4] = 'Troubled';
    $this->masterList[55]['values'][5] = 'Struggling';
    $this->masterList[55]['values'][6] = 'At-risk';

    $this->masterList[56]['variable'] = '~capcopeadj2~';
    $this->masterList[56]['values'][1] = 'Struggling';
    $this->masterList[56]['values'][2] = 'At-risk';
    $this->masterList[56]['values'][3] = 'Troubled';
    $this->masterList[56]['values'][4] = 'Struggling';
    $this->masterList[56]['values'][5] = 'At-risk';
    $this->masterList[56]['values'][6] = 'Troubled';

    $this->masterList[61]['variable'] = '~capservice1~';
    $this->masterList[61]['values'][1] = 'Counseling';
    $this->masterList[61]['values'][2] = 'Guidance';
    $this->masterList[61]['values'][3] = 'Help';
    $this->masterList[61]['values'][4] = 'Support';
    $this->masterList[61]['values'][5] = 'Assistance';
    $this->masterList[61]['values'][6] = 'Direction';

    $this->masterList[62]['variable'] = '~capservice2~';
    $this->masterList[62]['values'][1] = 'Assistance';
    $this->masterList[62]['values'][2] = 'Help';
    $this->masterList[62]['values'][3] = 'Guidance';
    $this->masterList[62]['values'][4] = 'Direction';
    $this->masterList[62]['values'][5] = 'Counseling';
    $this->masterList[62]['values'][6] = 'Support';

    $this->masterList[65]['variable'] = '~capstudentteen~';
    $this->masterList[65]['values'][1] = 'Student';
    $this->masterList[65]['values'][2] = 'Young Student';
    $this->masterList[65]['values'][3] = 'Client';
    $this->masterList[65]['values'][4] = 'Young Client';
    $this->masterList[65]['values'][5] = 'Student';
    $this->masterList[65]['values'][6] = 'Teen Student';

    $this->masterList[66]['variable'] = '~capstudentya~';
    $this->masterList[66]['values'][1] = 'Student';
    $this->masterList[66]['values'][2] = 'Student';
    $this->masterList[66]['values'][3] = 'Client';
    $this->masterList[66]['values'][4] = 'Client';
    $this->masterList[66]['values'][5] = 'Student';
    $this->masterList[66]['values'][6] = 'Client';

    $this->masterList[67]['variable'] = '~capcoping~';
    $this->masterList[67]['values'][1] = 'Experiencing';
    $this->masterList[67]['values'][2] = 'Coping with';
    $this->masterList[67]['values'][3] = 'Struggling with';
    $this->masterList[67]['values'][4] = 'Suffering from';
    $this->masterList[67]['values'][5] = 'Wrestling with';
    $this->masterList[67]['values'][6] = 'Battling';

    $this->masterList[68]['variable'] = '~capundergoing~';
    $this->masterList[68]['values'][1] = 'Experiencing';
    $this->masterList[68]['values'][2] = 'Undergoing';
    $this->masterList[68]['values'][3] = 'Taking part in';
    $this->masterList[68]['values'][4] = 'Going through';
    $this->masterList[68]['values'][5] = 'Experiencing';
    $this->masterList[68]['values'][6] = 'Undergoing';

    $this->masterList[69]['variable'] = '~caprecovery~';
    $this->masterList[69]['values'][1] = 'Restoration';
    $this->masterList[69]['values'][2] = 'Transformation';
    $this->masterList[69]['values'][3] = 'Recovery';
    $this->masterList[69]['values'][4] = 'Rehabilitation';
    $this->masterList[69]['values'][5] = 'Recovery';
    $this->masterList[69]['values'][6] = 'Rehabilitation';

    $this->masterList[70]['variable'] = '~caprecovering~';
    $this->masterList[70]['values'][1] = 'Recovering';
    $this->masterList[70]['values'][2] = 'Rehabilitating';
    $this->masterList[70]['values'][3] = 'Healing';
    $this->masterList[70]['values'][4] = 'Transforming';
    $this->masterList[70]['values'][5] = 'Rehabilitating';
    $this->masterList[70]['values'][6] = 'Recovering';

    $this->masterList[71]['variable'] = '~capfeelingsad~';
    $this->masterList[71]['values'][1] = 'Feeling dejected';
    $this->masterList[71]['values'][2] = 'Feeling somber';
    $this->masterList[71]['values'][3] = 'Feeling despondent';
    $this->masterList[71]['values'][4] = 'Feeling distraught';
    $this->masterList[71]['values'][5] = 'Feeling gloomy';
    $this->masterList[71]['values'][6] = 'Feeling despondent';

    $this->masterList[75]['variable'] = '~capstaffadj~';
    $this->masterList[75]['values'][1] = 'Licensed';
    $this->masterList[75]['values'][2] = 'Licensed';
    $this->masterList[75]['values'][3] = 'Experienced';
    $this->masterList[75]['values'][4] = 'Expert';
    $this->masterList[75]['values'][5] = 'Professional';
    $this->masterList[75]['values'][6] = 'Professional';

    $this->masterList[76]['variable'] = '~capstaff~';
    $this->masterList[76]['values'][1] = 'Therapist';
    $this->masterList[76]['values'][2] = 'Counselor';
    $this->masterList[76]['values'][3] = 'Practitioner';
    $this->masterList[76]['values'][4] = 'Clinician';
    $this->masterList[76]['values'][5] = 'Therapist';
    $this->masterList[76]['values'][6] = 'Counselor';

    $this->masterList[82]['variable'] = '~capfeelinghappy~';
    $this->masterList[82]['values'][1] = 'Feeling encouraged';
    $this->masterList[82]['values'][2] = 'Feeling upbeat';
    $this->masterList[82]['values'][3] = 'Feeling optimistic';
    $this->masterList[82]['values'][4] = 'Feeling confident';
    $this->masterList[82]['values'][5] = 'Feeling hopeful';
    $this->masterList[82]['values'][6] = 'Feeling inspired';

    $this->masterList[83]['variable'] = '~caphappyadj~';
    $this->masterList[83]['values'][1] = 'Enthusiastic';
    $this->masterList[83]['values'][2] = 'Happy';
    $this->masterList[83]['values'][3] = 'Recovering';
    $this->masterList[83]['values'][4] = 'Sober';
    $this->masterList[83]['values'][5] = 'Happy';
    $this->masterList[83]['values'][6] = 'Enthusiastic';

    $this->masterList[84]['variable'] = '~capsadadj~';
    $this->masterList[84]['values'][1] = 'Discouraged';
    $this->masterList[84]['values'][2] = 'Depressed';
    $this->masterList[84]['values'][3] = 'Unhappy';
    $this->masterList[84]['values'][4] = 'Disturbed';
    $this->masterList[84]['values'][5] = 'Troubled';
    $this->masterList[84]['values'][6] = 'Sad';

    $this->masterList[85]['variable'] = '~capseeking~';
    $this->masterList[85]['values'][1] = 'Seeking';
    $this->masterList[85]['values'][2] = 'Wanting';
    $this->masterList[85]['values'][3] = 'Looking for';
    $this->masterList[85]['values'][4] = 'Exploring';
    $this->masterList[85]['values'][5] = 'Investigating';
    $this->masterList[85]['values'][6] = 'Searching for';

    $this->masterList[103]['variable'] = '~capoffer~';
    $this->masterList[103]['values'][1] = 'Offer';
    $this->masterList[103]['values'][2] = 'Give';
    $this->masterList[103]['values'][3] = 'Provide';
    $this->masterList[103]['values'][4] = 'Deliver';
    $this->masterList[103]['values'][5] = 'Offer';
    $this->masterList[103]['values'][6] = 'Provide';

    $this->masterList[104]['variable'] = '~capoffering~';
    $this->masterList[104]['values'][1] = 'Giving';
    $this->masterList[104]['values'][2] = 'Providing';
    $this->masterList[104]['values'][3] = 'Giving';
    $this->masterList[104]['values'][4] = 'Offering';
    $this->masterList[104]['values'][5] = 'Providing';
    $this->masterList[104]['values'][6] = 'Offering';

    $this->masterList[105]['variable'] = '~capoffers~';
    $this->masterList[105]['values'][1] = 'Provides';
    $this->masterList[105]['values'][2] = 'Offers';
    $this->masterList[105]['values'][3] = 'Offers';
    $this->masterList[105]['values'][4] = 'Provides';
    $this->masterList[105]['values'][5] = 'Gives';
    $this->masterList[105]['values'][6] = 'Delivers';

    $this->masterList[106]['variable'] = '~caporganizationpl~';
    $this->masterList[106]['values'][1] = 'Institutions';
    $this->masterList[106]['values'][2] = 'Resources';
    $this->masterList[106]['values'][3] = 'Authorities';
    $this->masterList[106]['values'][4] = 'Organizations';
    $this->masterList[106]['values'][5] = 'Organizations';
    $this->masterList[106]['values'][6] = 'Partnerships';

    $this->masterList[108]['variable'] = '~caprecover~';
    $this->masterList[108]['values'][1] = 'Heal';
    $this->masterList[108]['values'][2] = 'Recover';
    $this->masterList[108]['values'][3] = 'Transform';
    $this->masterList[108]['values'][4] = 'Change';
    $this->masterList[108]['values'][5] = 'Rehabilitate';
    $this->masterList[108]['values'][6] = 'Restore';

    $this->masterList[109]['variable'] = '~caprecovering2~';
    $this->masterList[109]['values'][1] = 'Rejuvenating';
    $this->masterList[109]['values'][2] = 'Healing';
    $this->masterList[109]['values'][3] = 'Restoring';
    $this->masterList[109]['values'][4] = 'Restoring';
    $this->masterList[109]['values'][5] = 'Changing';
    $this->masterList[109]['values'][6] = 'Healing';

    $this->masterList[110]['variable'] = '~capservicing~';
    $this->masterList[110]['values'][1] = 'Guiding';
    $this->masterList[110]['values'][2] = 'Counseling';
    $this->masterList[110]['values'][3] = 'Supporting';
    $this->masterList[110]['values'][4] = 'Helping';
    $this->masterList[110]['values'][5] = 'Directing';
    $this->masterList[110]['values'][6] = 'Assisting';

    $this->masterList[111]['variable'] = '~capstaffadj2~';
    $this->masterList[111]['values'][1] = 'Experienced';
    $this->masterList[111]['values'][2] = 'Trained';
    $this->masterList[111]['values'][3] = 'Skilled';
    $this->masterList[111]['values'][4] = 'Expert';
    $this->masterList[111]['values'][5] = 'Professional';
    $this->masterList[111]['values'][6] = 'Licensed';

    $this->masterList[160]['variable'] = '~choosing~';
    $this->masterList[160]['values'][1] = 'choosing';
    $this->masterList[160]['values'][2] = 'determining';
    $this->masterList[160]['values'][3] = 'deciding on';
    $this->masterList[160]['values'][4] = 'selecting';
    $this->masterList[160]['values'][5] = 'making the choice of';
    $this->masterList[160]['values'][6] = 'making the decision of';

    $this->masterList[161]['variable'] = '~common1~';
    $this->masterList[161]['values'][1] = 'common';
    $this->masterList[161]['values'][2] = 'everyday';
    $this->masterList[161]['values'][3] = 'prevailing';
    $this->masterList[161]['values'][4] = 'typical';
    $this->masterList[161]['values'][5] = 'frequent';
    $this->masterList[161]['values'][6] = 'current';

    $this->masterList[162]['variable'] = '~common2~';
    $this->masterList[162]['values'][1] = 'everyday';
    $this->masterList[162]['values'][2] = 'prevailing';
    $this->masterList[162]['values'][3] = 'typical';
    $this->masterList[162]['values'][4] = 'frequent';
    $this->masterList[162]['values'][5] = 'current';
    $this->masterList[162]['values'][6] = 'common';

    $this->masterList[163]['variable'] = '~dealwith~';
    $this->masterList[163]['values'][1] = 'attend to';
    $this->masterList[163]['values'][2] = 'properly deal with';
    $this->masterList[163]['values'][3] = 'get a handle on';
    $this->masterList[163]['values'][4] = 'handle and resolve';
    $this->masterList[163]['values'][5] = 'take care of';
    $this->masterList[163]['values'][6] = 'tackle';

    $this->masterList[164]['variable'] = '~group~';
    $this->masterList[164]['values'][1] = 'group';
    $this->masterList[164]['values'][2] = 'body';
    $this->masterList[164]['values'][3] = 'party';
    $this->masterList[164]['values'][4] = 'circle';
    $this->masterList[164]['values'][5] = 'collection';
    $this->masterList[164]['values'][6] = 'league';

    $this->masterList[165]['variable'] = '~happy~';
    $this->masterList[165]['values'][1] = 'happy';
    $this->masterList[165]['values'][2] = 'joyful';
    $this->masterList[165]['values'][3] = 'wonderful';
    $this->masterList[165]['values'][4] = 'joyous';
    $this->masterList[165]['values'][5] = 'magnificent';
    $this->masterList[165]['values'][6] = 'pleasant';

    $this->masterList[166]['variable'] = '~issues1~';
    $this->masterList[166]['values'][1] = 'issues';
    $this->masterList[166]['values'][2] = 'problems';
    $this->masterList[166]['values'][3] = 'dilemmas';
    $this->masterList[166]['values'][4] = 'challenges';
    $this->masterList[166]['values'][5] = 'obstacles';
    $this->masterList[166]['values'][6] = 'trials';

    $this->masterList[167]['variable'] = '~issues2~';
    $this->masterList[167]['values'][1] = 'trials';
    $this->masterList[167]['values'][2] = 'issues';
    $this->masterList[167]['values'][3] = 'problems';
    $this->masterList[167]['values'][4] = 'dilemmas';
    $this->masterList[167]['values'][5] = 'challenges';
    $this->masterList[167]['values'][6] = 'obstacles';

    $this->masterList[168]['variable'] = '~outcome~';
    $this->masterList[168]['values'][1] = 'outcome';
    $this->masterList[168]['values'][2] = 'closure';
    $this->masterList[168]['values'][3] = 'finale';
    $this->masterList[168]['values'][4] = 'resolution';
    $this->masterList[168]['values'][5] = 'conclusion';
    $this->masterList[168]['values'][6] = 'payoff';

    $this->masterList[169]['variable'] = '~purpose~';
    $this->masterList[169]['values'][1] = 'purpose';
    $this->masterList[169]['values'][2] = 'goal';
    $this->masterList[169]['values'][3] = 'objective';
    $this->masterList[169]['values'][4] = 'mission';
    $this->masterList[169]['values'][5] = 'lifework';
    $this->masterList[169]['values'][6] = 'duty';

    $this->masterList[170]['variable'] = '~recovery2~';
    $this->masterList[170]['values'][1] = 'rehabilitation';
    $this->masterList[170]['values'][2] = 'restoration';
    $this->masterList[170]['values'][3] = 'transformation';
    $this->masterList[170]['values'][4] = 'change';
    $this->masterList[170]['values'][5] = 'remediation';
    $this->masterList[170]['values'][6] = 'recovery';

    $this->masterList[171]['variable'] = '~served~';
    $this->masterList[171]['values'][1] = 'directed';
    $this->masterList[171]['values'][2] = 'counseled';
    $this->masterList[171]['values'][3] = 'guided';
    $this->masterList[171]['values'][4] = 'helped';
    $this->masterList[171]['values'][5] = 'supported';
    $this->masterList[171]['values'][6] = 'assisted';

    $this->masterList[172]['variable'] = '~struggled~';
    $this->masterList[172]['values'][1] = 'struggled';
    $this->masterList[172]['values'][2] = 'was troubled';
    $this->masterList[172]['values'][3] = 'was at-risk';
    $this->masterList[172]['values'][4] = 'was disturbed';
    $this->masterList[172]['values'][5] = 'had issues';
    $this->masterList[172]['values'][6] = 'was problematic';

    $this->masterList[173]['variable'] = '~therapylong~';
    $this->masterList[173]['values'][1] = 'therapeutic treatment';
    $this->masterList[173]['values'][2] = 'therapeutic supervision';
    $this->masterList[173]['values'][3] = 'remedial supervision';
    $this->masterList[173]['values'][4] = 'remedial therapy';
    $this->masterList[173]['values'][5] = 'rehabilitative therapy';
    $this->masterList[173]['values'][6] = 'rehabilitative treatment';

    $this->masterList[174]['variable'] = '~therapyshort~';
    $this->masterList[174]['values'][1] = 'treatment';
    $this->masterList[174]['values'][2] = 'therapy';
    $this->masterList[174]['values'][3] = 'therapeutics';
    $this->masterList[174]['values'][4] = 'remediation';
    $this->masterList[174]['values'][5] = 'rehabilitation';
    $this->masterList[174]['values'][6] = 'reparation';

    $this->masterList[175]['variable'] = '~undergo~';
    $this->masterList[175]['values'][1] = 'encounter';
    $this->masterList[175]['values'][2] = 'experience';
    $this->masterList[175]['values'][3] = 'undergo';
    $this->masterList[175]['values'][4] = 'go through';
    $this->masterList[175]['values'][5] = 'take part in';
    $this->masterList[175]['values'][6] = 'experience';

    $this->masterList[176]['variable'] = '~undergone~';
    $this->masterList[176]['values'][1] = 'undergone';
    $this->masterList[176]['values'][2] = 'encountered';
    $this->masterList[176]['values'][3] = 'experienced';
    $this->masterList[176]['values'][4] = 'experienced';
    $this->masterList[176]['values'][5] = 'lived through';
    $this->masterList[176]['values'][6] = 'intimately known';

    $this->masterList[177]['variable'] = '~capchoosing~';
    $this->masterList[177]['values'][1] = 'Choosing';
    $this->masterList[177]['values'][2] = 'Determining';
    $this->masterList[177]['values'][3] = 'Deciding on';
    $this->masterList[177]['values'][4] = 'Selecting';
    $this->masterList[177]['values'][5] = 'Making the Choice of';
    $this->masterList[177]['values'][6] = 'Making the Decision of';

    $this->masterList[178]['variable'] = '~capcommon1~';
    $this->masterList[178]['values'][1] = 'Common';
    $this->masterList[178]['values'][2] = 'Everyday';
    $this->masterList[178]['values'][3] = 'Prevailing';
    $this->masterList[178]['values'][4] = 'Typical';
    $this->masterList[178]['values'][5] = 'Frequent';
    $this->masterList[178]['values'][6] = 'Current';

    $this->masterList[179]['variable'] = '~capcommon2~';
    $this->masterList[179]['values'][1] = 'Everyday';
    $this->masterList[179]['values'][2] = 'Prevailing';
    $this->masterList[179]['values'][3] = 'Typical';
    $this->masterList[179]['values'][4] = 'Frequent';
    $this->masterList[179]['values'][5] = 'Current';
    $this->masterList[179]['values'][6] = 'Common';

    $this->masterList[180]['variable'] = '~capdealwith~';
    $this->masterList[180]['values'][1] = 'Attend to';
    $this->masterList[180]['values'][2] = 'Properly Deal with';
    $this->masterList[180]['values'][3] = 'Get a Handle on';
    $this->masterList[180]['values'][4] = 'Handle and Resolve';
    $this->masterList[180]['values'][5] = 'Take Care of';
    $this->masterList[180]['values'][6] = 'Tackle';

    $this->masterList[181]['variable'] = '~capgroup~';
    $this->masterList[181]['values'][1] = 'Group';
    $this->masterList[181]['values'][2] = 'Body';
    $this->masterList[181]['values'][3] = 'Party';
    $this->masterList[181]['values'][4] = 'Circle';
    $this->masterList[181]['values'][5] = 'Collection';
    $this->masterList[181]['values'][6] = 'League';

    $this->masterList[182]['variable'] = '~caphappy~';
    $this->masterList[182]['values'][1] = 'Happy';
    $this->masterList[182]['values'][2] = 'Joyful';
    $this->masterList[182]['values'][3] = 'Wonderful';
    $this->masterList[182]['values'][4] = 'Joyous';
    $this->masterList[182]['values'][5] = 'Magnificent';
    $this->masterList[182]['values'][6] = 'Pleasant';

    $this->masterList[183]['variable'] = '~capissues1~';
    $this->masterList[183]['values'][1] = 'Issues';
    $this->masterList[183]['values'][2] = 'Problems';
    $this->masterList[183]['values'][3] = 'Dilemmas';
    $this->masterList[183]['values'][4] = 'Challenges';
    $this->masterList[183]['values'][5] = 'Obstacles';
    $this->masterList[183]['values'][6] = 'Trials';

    $this->masterList[184]['variable'] = '~capissues2~';
    $this->masterList[184]['values'][1] = 'Trials';
    $this->masterList[184]['values'][2] = 'Issues';
    $this->masterList[184]['values'][3] = 'Problems';
    $this->masterList[184]['values'][4] = 'Dilemmas';
    $this->masterList[184]['values'][5] = 'Challenges';
    $this->masterList[184]['values'][6] = 'Obstacles';

    $this->masterList[185]['variable'] = '~capoutcome~';
    $this->masterList[185]['values'][1] = 'Outcome';
    $this->masterList[185]['values'][2] = 'Closure';
    $this->masterList[185]['values'][3] = 'Finale';
    $this->masterList[185]['values'][4] = 'Resolution';
    $this->masterList[185]['values'][5] = 'Conclusion';
    $this->masterList[185]['values'][6] = 'Payoff';

    $this->masterList[186]['variable'] = '~cappurpose~';
    $this->masterList[186]['values'][1] = 'Purpose';
    $this->masterList[186]['values'][2] = 'Goal';
    $this->masterList[186]['values'][3] = 'Objective';
    $this->masterList[186]['values'][4] = 'Mission';
    $this->masterList[186]['values'][5] = 'Lifework';
    $this->masterList[186]['values'][6] = 'Duty';

    $this->masterList[187]['variable'] = '~caprecovery2~';
    $this->masterList[187]['values'][1] = 'Rehabilitation';
    $this->masterList[187]['values'][2] = 'Restoration';
    $this->masterList[187]['values'][3] = 'Transformation';
    $this->masterList[187]['values'][4] = 'Change';
    $this->masterList[187]['values'][5] = 'Remediation';
    $this->masterList[187]['values'][6] = 'Recovery';

    $this->masterList[188]['variable'] = '~capserved~';
    $this->masterList[188]['values'][1] = 'Directed';
    $this->masterList[188]['values'][2] = 'Counseled';
    $this->masterList[188]['values'][3] = 'Guided';
    $this->masterList[188]['values'][4] = 'Helped';
    $this->masterList[188]['values'][5] = 'Supported';
    $this->masterList[188]['values'][6] = 'Assisted';

    $this->masterList[189]['variable'] = '~capstruggled~';
    $this->masterList[189]['values'][1] = 'Struggled';
    $this->masterList[189]['values'][2] = 'Was Troubled';
    $this->masterList[189]['values'][3] = 'Was At-Risk';
    $this->masterList[189]['values'][4] = 'Was Disturbed';
    $this->masterList[189]['values'][5] = 'Had Issues';
    $this->masterList[189]['values'][6] = 'Was Problematic';

    $this->masterList[190]['variable'] = '~captherapylong~';
    $this->masterList[190]['values'][1] = 'Therapeutic Treatment';
    $this->masterList[190]['values'][2] = 'Therapeutic Supervision';
    $this->masterList[190]['values'][3] = 'Remedial Supervision';
    $this->masterList[190]['values'][4] = 'Remedial Therapy';
    $this->masterList[190]['values'][5] = 'Rehabilitative Therapy';
    $this->masterList[190]['values'][6] = 'Rehabilitative Treatment';

    $this->masterList[191]['variable'] = '~captherapyshort~';
    $this->masterList[191]['values'][1] = 'Treatment';
    $this->masterList[191]['values'][2] = 'Therapy';
    $this->masterList[191]['values'][3] = 'Therapeutics';
    $this->masterList[191]['values'][4] = 'Remediation';
    $this->masterList[191]['values'][5] = 'Rehabilitation';
    $this->masterList[191]['values'][6] = 'Reparation';

    $this->masterList[192]['variable'] = '~capundergo~';
    $this->masterList[192]['values'][1] = 'Encounter';
    $this->masterList[192]['values'][2] = 'Experience';
    $this->masterList[192]['values'][3] = 'Undergo';
    $this->masterList[192]['values'][4] = 'Go Through';
    $this->masterList[192]['values'][5] = 'Take Part in';
    $this->masterList[192]['values'][6] = 'Experience';

    $this->masterList[193]['variable'] = '~capundergone~';
    $this->masterList[193]['values'][1] = 'Undergone';
    $this->masterList[193]['values'][2] = 'Encountered';
    $this->masterList[193]['values'][3] = 'Experienced';
    $this->masterList[193]['values'][4] = 'Experienced';
    $this->masterList[193]['values'][5] = 'Lived Through';
    $this->masterList[193]['values'][6] = 'Intimately Known';


    $this->scList = array();

    /*//////////////////////////////////////////////////////*\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\
                                                                BEGINNING SHORTCODE LIST
    # Variable 'values' for the 'scList' items below CAN use variables from the above 'masterList.'
    # Neither the ~region~ nor the ~seoimage~ variable tags will work in the variable 'values.'
    # Don NOT use apostrophies (') anywhere in the variable 'values,' as it will break the code. Instead,
       use the html character entity (&rsquo;) as a substitute, or cancel it out with a backslash (\').
    \\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\*//////////////////////////////////////////////////////*/


    $this->scList[1]['variable'] = '~entityHeadingGeneral1~';
    $this->scList[1]['values'][1] = '~caporganizationpl~ for Parents and ~capcopeadj1~ ~cappersonyapl~';
    $this->scList[1]['values'][2] = '~capservice1~ for Parents of ~capcopeadj1~ Youth';
    $this->scList[1]['values'][3] = 'Mental Health ~caporganizationpl~ ~capforcopingyas~';
    $this->scList[1]['values'][4] = 'Mental Health ~capservice1~ ~capforcopingyas~';
    $this->scList[1]['values'][5] = 'Mental Health ~capservice2~ ~capforcopingyas~';
    $this->scList[1]['values'][6] = 'Mental Health Resources for ~capcopeadj1~ Young Adults';

    $this->scList[2]['variable'] = '~entityHeadingGeneral2~';
    $this->scList[2]['values'][1] = '~caporganizationpl~ for Parents and ~capcopeadj2~ ~cappersonyapl~';
    $this->scList[2]['values'][2] = '~capservice2~ for Parents and ~capcopeadj2~ ~cappersonyapl~';
    $this->scList[2]['values'][3] = 'Mental Health ~caporganizationpl~ for ~capcopeadj1~ ~cappersonyapl~';
    $this->scList[2]['values'][4] = 'Mental Health ~capservice1~ for ~capcopeadj1~ ~cappersonyapl~';
    $this->scList[2]['values'][5] = 'Mental Health ~capservice2~ for ~capcopeadj2~ ~cappersonyapl~';
    $this->scList[2]['values'][6] = 'Resources for Parents and ~capcopeadj2~ Young Adults';

    $this->scList[3]['variable'] = '~entityHeadingGeneral3~';
    $this->scList[3]['values'][1] = '~capservice1~ for Parents and ~capcopeadj1~ Youth';
    $this->scList[3]['values'][2] = '~capservice2~ for Parents and ~capcopeadj2~ Young Adults';
    $this->scList[3]['values'][3] = 'Mental Health ~capservice1~ for ~capcopeadj1~ Young Adults';
    $this->scList[3]['values'][4] = 'Mental Health ~caporganizationpl~ for ~capcopeadj2~ ~cappersonyapl~';
    $this->scList[3]['values'][5] = 'Resources for Parents of ~capcopeadj1~ Youth';
    $this->scList[3]['values'][6] = 'Mental Health ~capservice2~ for ~capcopeadj2~ Young Adults';

    $this->scList[4]['variable'] = '~entityHeadingAddiction1~';
    $this->scList[4]['values'][1] = '~capissueaddict~ ~caporganizationpl~ ~capforcopingyas~';
    $this->scList[4]['values'][2] = '~capissueaddict~ ~caporganizationpl~ for ~capcopeadj2~ ~cappersonyapl~';
    $this->scList[4]['values'][3] = '~capissueaddict~ ~capservice2~ ~capforcopingyas~';
    $this->scList[4]['values'][4] = '~capissueaddict2~ ~caporganizationpl~ ~capforcopingyas~';
    $this->scList[4]['values'][5] = '~capissueaddict2~ ~caporganizationpl~ for ~capcopeadj2~ ~cappersonyapl~';
    $this->scList[4]['values'][6] = '~capissueaddict2~ ~capservice1~ for ~capcopeadj1~ ~cappersonyapl~';

    $this->scList[5]['variable'] = '~entityHeadingAddiction2~';
    $this->scList[5]['values'][1] = '~capissueaddict~ ~caporganizationpl~ for ~capcopeadj1~ ~cappersonyapl~';
    $this->scList[5]['values'][2] = '~capissueaddict~ ~capservice1~ for ~capcopeadj1~ ~cappersonyapl~';
    $this->scList[5]['values'][3] = '~capissueaddict~ ~capservice2~ for ~capcopeadj2~ ~cappersonyapl~';
    $this->scList[5]['values'][4] = '~capissueaddict2~ ~caporganizationpl~ for ~capcopeadj1~ ~cappersonyapl~';
    $this->scList[5]['values'][5] = '~capissueaddict2~ ~capservice1~ ~capforcopingyas~';
    $this->scList[5]['values'][6] = '~capissueaddict2~ ~capservice2~ for ~capcopeadj2~ ~cappersonyapl~';

    $this->scList[6]['variable'] = '~entityHeadingMental1~';
    $this->scList[6]['values'][1] = '~capissuemental~ ~capservice2~ for ~capcopeadj2~ ~cappersonyapl~';
    $this->scList[6]['values'][2] = '~capissuemental~ ~caporganizationpl~ for ~capcopeadj2~ ~cappersonyapl~';
    $this->scList[6]['values'][3] = '~capissuemental2~ ~capservice2~ for ~capcopeadj2~ ~cappersonyapl~';
    $this->scList[6]['values'][4] = '~capissuemental2~ ~caporganizationpl~ for ~capcopeadj2~ ~cappersonyapl~';
    $this->scList[6]['values'][5] = '~capissuemental~ ~capservice2~ ~capforcopingyas~';
    $this->scList[6]['values'][6] = '~capissuemental2~ ~capservice1~ ~capforcopingyas~';

    $this->scList[7]['variable'] = '~entityHeadingMental2~';
    $this->scList[7]['values'][1] = '~capissuemental~ ~capservice1~ for ~capcopeadj1~ ~cappersonyapl~';
    $this->scList[7]['values'][2] = '~capissuemental~ ~caporganizationpl~ for ~capcopeadj1~ ~cappersonyapl~';
    $this->scList[7]['values'][3] = '~capissuemental2~ ~capservice1~ for ~capcopeadj1~ ~cappersonyapl~';
    $this->scList[7]['values'][4] = '~capissuemental2~ ~caporganizationpl~ for ~capcopeadj1~ ~cappersonyapl~';
    $this->scList[7]['values'][5] = '~capissuemental2~ ~capservice2~ ~capforcopingyas~';
    $this->scList[7]['values'][6] = '~capissuemental~ ~caporganizationpl~ ~capforcopingyas~';

    $this->scList[8]['variable'] = '~entityHeadingAttitude1~';
    $this->scList[8]['values'][1] = '~capissueattitude~ ~capservice2~ for ~capcopeadj2~ ~cappersonyapl~';
    $this->scList[8]['values'][2] = '~capissueattitude~ ~caporganizationpl~ for ~capcopeadj2~ ~cappersonyapl~';
    $this->scList[8]['values'][3] = '~capissueattitude2~ ~capservice2~ for ~capcopeadj2~ ~cappersonyapl~';
    $this->scList[8]['values'][4] = '~capissueattitude2~ ~caporganizationpl~ for ~capcopeadj2~ ~cappersonyapl~';
    $this->scList[8]['values'][5] = '~capissueattitude~ ~capservice2~ ~capforcopingyas~';
    $this->scList[8]['values'][6] = '~capissueattitude2~ ~capservice1~ ~capforcopingyas~';

    $this->scList[9]['variable'] = '~entityHeadingAttitude2~';
    $this->scList[9]['values'][1] = '~capissueattitude~ ~capservice1~ for ~capcopeadj1~ ~cappersonyapl~';
    $this->scList[9]['values'][2] = '~capissueattitude~ ~caporganizationpl~ for ~capcopeadj1~ ~cappersonyapl~';
    $this->scList[9]['values'][3] = '~capissueattitude2~ ~capservice1~ for ~capcopeadj1~ ~cappersonyapl~';
    $this->scList[9]['values'][4] = '~capissueattitude2~ ~caporganizationpl~ for ~capcopeadj1~ ~cappersonyapl~';
    $this->scList[9]['values'][5] = '~capissueattitude~ ~capservice1~ ~capforcopingyas~';
    $this->scList[9]['values'][6] = '~capissueattitude2~ ~caporganizationpl~ ~capforcopingyas~';

    $this->scList[10]['variable'] = '~generalHeading1~';
    $this->scList[10]['values'][1] = '~capclient~ - A ~cappremier~ ~capprogramtype~ ~capforcopingyas~';
    $this->scList[10]['values'][2] = '~capclientshort1~ - A ~cappremier~ ~capprogramtype~ ~capforcopingyas~';
    $this->scList[10]['values'][3] = '~capclientshort2~ - A ~cappremier~ ~capprogramtype~ ~capforcopingyas~';
    $this->scList[10]['values'][4] = '~capclientshort1~ Accepts ~cappersonyapl~ From All Over The Country';
    $this->scList[10]['values'][5] = '~capclientshort1~&rsquo; ~capservice1~ is Designed to Teach Life Skills and Personal Growth';
    $this->scList[10]['values'][6] = '~capservicing~ ~cappersonyapl~ Transition Into Life';

    $this->scList[11]['variable'] = '~generalHeading2~';
    $this->scList[11]['values'][1] = '~capclient~ - A ~cappremier~ ~capprogramtype2~ ~capprogramforya~';
    $this->scList[11]['values'][2] = '~capclientshort1~ - A ~cappremier~ ~capprogramtype2~ ~capprogramforya~';
    $this->scList[11]['values'][3] = '~capclientshort2~ - A ~cappremier~ ~capprogramtype2~ ~capprogramforya~';
    $this->scList[11]['values'][4] = '~capclientshort1~ Welcomes ~cappersonyapl~ From All Over The Country';
    $this->scList[11]['values'][5] = '~capclientshort1~&rsquo; ~capservice2~ is Designed to Teach Life Skills and Personal Growth';
    $this->scList[11]['values'][6] = '~capclientshort1~ - ~capservicing~ ~cappersonyapl~ Transition Into Life';

    $this->scList[12]['variable'] = '~generalHeading3~';
    $this->scList[12]['values'][1] = '~capclient~ - A ~cappremier2~ ~capprogramtype~ ~capforcopingyas~';
    $this->scList[12]['values'][2] = '~capclientshort1~ - A ~cappremier2~ ~capprogramtype~ ~capforcopingyas~';
    $this->scList[12]['values'][3] = '~capclientshort2~ - A ~cappremier2~ ~capprogramtype~ ~capforcopingyas~';
    $this->scList[12]['values'][4] = '~capclientshort2~ Accepts ~cappersonyapl~ From All Over The Country';
    $this->scList[12]['values'][5] = '~capclientshort2~&rsquo;s ~capservice2~ is Designed to Teach Life Skills and Personal Growth';
    $this->scList[12]['values'][6] = '~capclientshort2~ - ~capservicing~ ~cappersonyapl~ Transition Into Life';

    $this->scList[13]['variable'] = '~generalHeading4~';
    $this->scList[13]['values'][1] = '~capclient~ - A ~cappremier2~ ~capprogramtype2~ ~capprogramforya~';
    $this->scList[13]['values'][2] = '~capclientshort1~ - A ~cappremier2~ ~capprogramtype2~ ~capprogramforya~';
    $this->scList[13]['values'][3] = '~capclientshort2~ - A ~cappremier2~ ~capprogramtype2~ ~capprogramforya~';
    $this->scList[13]['values'][4] = '~capclientshort2~ Welcomes ~cappersonyapl~ From All Over The Country';
    $this->scList[13]['values'][5] = '~capclientshort2~&rsquo;s ~capservice1~ is Designed to Teach Life Skills and Personal Growth';
    $this->scList[13]['values'][6] = '~capclienttypetherapy~';

    $this->scList[14]['variable'] = '~heading1~';
    $this->scList[14]['values'][1] = '~capservice2~ for Parents and ~capcopeadj2~ Young Adults';
    $this->scList[14]['values'][2] = 'Mental Health Resources for ~capcopeadj2~ Young Adults';
    $this->scList[14]['values'][3] = 'Resources for Parents and ~capcopeadj1~ Young Adults';
    $this->scList[14]['values'][4] = '~capservice1~ for Parents and ~capcopeadj1~ Youth';
    $this->scList[14]['values'][5] = '~capservice1~ for Parents and ~capcopeadj1~ Young Adults';
    $this->scList[14]['values'][6] = 'Mental Health ~capservice2~ for ~capcopeadj2~ Young Adults';

    $this->scList[15]['variable'] = '~heading2~';
    $this->scList[15]['values'][1] = 'Resources for Parents of ~capcopeadj2~ Youth';
    $this->scList[15]['values'][2] = 'Mental Health Resources for ~capcopeadj1~ Youth';
    $this->scList[15]['values'][3] = 'Mental Health Resources for ~capcopeadj1~ Young Adults';
    $this->scList[15]['values'][4] = 'Mental Health ~capservice1~ for ~capcopeadj1~ Young Adults';
    $this->scList[15]['values'][5] = 'Mental Health ~capservice1~ for ~capcopeadj1~ Young Adults';
    $this->scList[15]['values'][6] = '~capservice2~ for Parents and ~capcopeadj2~ Young Adults';

    $this->scList[16]['variable'] = '~heading3~';
    $this->scList[16]['values'][1] = 'Mental Health ~capservice2~ for ~capcopeadj2~ Young Adults';
    $this->scList[16]['values'][2] = '~capservice1~ for Parents and ~capcopeadj1~ Young Adults';
    $this->scList[16]['values'][3] = 'Mental Health Resources for ~capcopeadj2~ Youth';
    $this->scList[16]['values'][4] = 'Mental Health Resources for ~capcopeadj1~ Youth';
    $this->scList[16]['values'][5] = 'Resources for Parents of ~capcopeadj1~ Youth';
    $this->scList[16]['values'][6] = 'Mental Health Resources for ~capcopeadj2~ Youth';

    $this->scList[17]['variable'] = '~heading4~';
    $this->scList[17]['values'][1] = '~capservice2~ for Parents of ~capcopeadj2~ Youth';
    $this->scList[17]['values'][2] = '~capservice2~ for Parents and ~capcopeadj2~ Youth';
    $this->scList[17]['values'][3] = 'Resources for Parents and ~capcopeadj2~ Young Adults';
    $this->scList[17]['values'][4] = 'Mental Health ~capservice2~ for ~capcopeadj2~ Youth';
    $this->scList[17]['values'][5] = '~capservice1~ for Parents of ~capcopeadj1~ Youth';
    $this->scList[17]['values'][6] = 'Mental Health ~capservice1~ for ~capcopeadj1~ Youth';

    }

    public function getListHTML() 
    {
        $listHTML = '<h4>Translation Variables</h4><ul>';
        foreach (    $this->masterList as $var) 
        {
            $listHTML .= '<li>'.$var['variable'].'</li>';
        }
        $listHTML .= '</ul>';
        return $listHTML;
    }
    
    public function setIndex($num) 
    {
        $mod = $num % 6;
        if ($mod < 1 || $mod > 6) 
        {
            $mod = 6;
        }
        $this->index = $mod;
        return $this;
    }
    
    public function testIndex() 
    {
        for ($x = 1;$x < 500;$x++) 
        {
            $this->setIndex($x);
            echo $x.'~'.    $this->index.'<br />';
        }
    }
    
    public function translate($val) 
    {
        foreach (    $this->masterList as $item) 
        {
            $val = str_ireplace($item['variable'], $item['values'][    $this->index], $val);
        }
        return $val;
    }
    
    public function shortCode($val) 
    { 
        //var_dump(    $this->scList);
        foreach (    $this->scList as $item) 
        {
            $val = str_ireplace($item['variable'], $item['values'][    $this->index], $val);
        }
        return $val;
    }
    
    public function filterArguments($argList) 
    {
        foreach ($argList as $key => $val) 
        {
            if (is_string($val)) 
            {
                $val =     $this->shortCode($val);
                $argList[$key] =     $this->translate($val);
            }
        }
        //    $this->testIndex();
        return $argList;
    }
    
  }
?>