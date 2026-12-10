<?php


/**
 * Base static class for performing query and update operations on the 'tblLeads' table.
 *
 * 
 *
 * @package    propel.generator.zyndio.om
 */
abstract class BaseTblleadsPeer {

	/** the default database name for this class */
	const DATABASE_NAME = 'zyndio';

	/** the table name for this class */
	const TABLE_NAME = 'tblLeads';

	/** the related Propel class for this table */
	const OM_CLASS = 'Tblleads';

	/** A class that can be returned by this peer. */
	const CLASS_DEFAULT = 'zyndio.Tblleads';

	/** the related TableMap class for this table */
	const TM_CLASS = 'TblleadsTableMap';
	
	/** The total number of columns. */
	const NUM_COLUMNS = 173;

	/** The number of lazy-loaded columns. */
	const NUM_LAZY_LOAD_COLUMNS = 0;

	/** the column name for the LEADID field */
	const LEADID = 'tblLeads.LEADID';

	/** the column name for the FIRSTNAME field */
	const FIRSTNAME = 'tblLeads.FIRSTNAME';

	/** the column name for the LASTNAME field */
	const LASTNAME = 'tblLeads.LASTNAME';

	/** the column name for the EMAILADDRESS field */
	const EMAILADDRESS = 'tblLeads.EMAILADDRESS';

	/** the column name for the HOMEPHONE field */
	const HOMEPHONE = 'tblLeads.HOMEPHONE';

	/** the column name for the WORKPHONE field */
	const WORKPHONE = 'tblLeads.WORKPHONE';

	/** the column name for the CELLPHONE field */
	const CELLPHONE = 'tblLeads.CELLPHONE';

	/** the column name for the SHIPPINGADDRESS1 field */
	const SHIPPINGADDRESS1 = 'tblLeads.SHIPPINGADDRESS1';

	/** the column name for the SHIPPINGADDRESS2 field */
	const SHIPPINGADDRESS2 = 'tblLeads.SHIPPINGADDRESS2';

	/** the column name for the SHIPPINGCITY field */
	const SHIPPINGCITY = 'tblLeads.SHIPPINGCITY';

	/** the column name for the SHIPPINGSTATE field */
	const SHIPPINGSTATE = 'tblLeads.SHIPPINGSTATE';

	/** the column name for the SHIPPINGZIP field */
	const SHIPPINGZIP = 'tblLeads.SHIPPINGZIP';

	/** the column name for the BILLADDRESS1 field */
	const BILLADDRESS1 = 'tblLeads.BILLADDRESS1';

	/** the column name for the BILLADDRESS2 field */
	const BILLADDRESS2 = 'tblLeads.BILLADDRESS2';

	/** the column name for the BILLCITY field */
	const BILLCITY = 'tblLeads.BILLCITY';

	/** the column name for the BILLSTATE field */
	const BILLSTATE = 'tblLeads.BILLSTATE';

	/** the column name for the BILLZIP field */
	const BILLZIP = 'tblLeads.BILLZIP';

	/** the column name for the CREATEDDATE field */
	const CREATEDDATE = 'tblLeads.CREATEDDATE';

	/** the column name for the IPADDRESS field */
	const IPADDRESS = 'tblLeads.IPADDRESS';

	/** the column name for the PUBLISHERID field */
	const PUBLISHERID = 'tblLeads.PUBLISHERID';

	/** the column name for the SUBID field */
	const SUBID = 'tblLeads.SUBID';

	/** the column name for the COMPANYID field */
	const COMPANYID = 'tblLeads.COMPANYID';

	/** the column name for the CLICKID field */
	const CLICKID = 'tblLeads.CLICKID';

	/** the column name for the LANDINGPAGEID field */
	const LANDINGPAGEID = 'tblLeads.LANDINGPAGEID';

	/** the column name for the PRODUCTID field */
	const PRODUCTID = 'tblLeads.PRODUCTID';

	/** the column name for the CAMPAIGNID field */
	const CAMPAIGNID = 'tblLeads.CAMPAIGNID';

	/** the column name for the HEALTH field */
	const HEALTH = 'tblLeads.HEALTH';

	/** the column name for the REFERCOMPANYID field */
	const REFERCOMPANYID = 'tblLeads.REFERCOMPANYID';

	/** the column name for the SHIPPINGCOUNTRY field */
	const SHIPPINGCOUNTRY = 'tblLeads.SHIPPINGCOUNTRY';

	/** the column name for the STATUS field */
	const STATUS = 'tblLeads.STATUS';

	/** the column name for the STATUSDATE field */
	const STATUSDATE = 'tblLeads.STATUSDATE';

	/** the column name for the COMPANYNAME field */
	const COMPANYNAME = 'tblLeads.COMPANYNAME';

	/** the column name for the CSUSERID field */
	const CSUSERID = 'tblLeads.CSUSERID';

	/** the column name for the CLOSEUSERID field */
	const CLOSEUSERID = 'tblLeads.CLOSEUSERID';

	/** the column name for the DISPOSITION field */
	const DISPOSITION = 'tblLeads.DISPOSITION';

	/** the column name for the INITIALDISPOSITION field */
	const INITIALDISPOSITION = 'tblLeads.INITIALDISPOSITION';

	/** the column name for the LASTMODIFIEDDATE field */
	const LASTMODIFIEDDATE = 'tblLeads.LASTMODIFIEDDATE';

	/** the column name for the PATIENTNAME field */
	const PATIENTNAME = 'tblLeads.PATIENTNAME';

	/** the column name for the PATIENTAGE field */
	const PATIENTAGE = 'tblLeads.PATIENTAGE';

	/** the column name for the PATIENTDOB field */
	const PATIENTDOB = 'tblLeads.PATIENTDOB';

	/** the column name for the PATIENTGENDER field */
	const PATIENTGENDER = 'tblLeads.PATIENTGENDER';

	/** the column name for the INSURANCEPROVIDER field */
	const INSURANCEPROVIDER = 'tblLeads.INSURANCEPROVIDER';

	/** the column name for the MEDICATIONS field */
	const MEDICATIONS = 'tblLeads.MEDICATIONS';

	/** the column name for the DIAGNOSIS field */
	const DIAGNOSIS = 'tblLeads.DIAGNOSIS';

	/** the column name for the BEHAVIORS field */
	const BEHAVIORS = 'tblLeads.BEHAVIORS';

	/** the column name for the PASTTREATMENTS field */
	const PASTTREATMENTS = 'tblLeads.PASTTREATMENTS';

	/** the column name for the TREATMENTRESPONSE field */
	const TREATMENTRESPONSE = 'tblLeads.TREATMENTRESPONSE';

	/** the column name for the PASTTRAUMA field */
	const PASTTRAUMA = 'tblLeads.PASTTRAUMA';

	/** the column name for the ISADOPTED field */
	const ISADOPTED = 'tblLeads.ISADOPTED';

	/** the column name for the GRADES field */
	const GRADES = 'tblLeads.GRADES';

	/** the column name for the ISDRUGUSE field */
	const ISDRUGUSE = 'tblLeads.ISDRUGUSE';

	/** the column name for the ISSEXUALLYACTIVE field */
	const ISSEXUALLYACTIVE = 'tblLeads.ISSEXUALLYACTIVE';

	/** the column name for the ISVIOLENT field */
	const ISVIOLENT = 'tblLeads.ISVIOLENT';

	/** the column name for the ISCOURTORDERED field */
	const ISCOURTORDERED = 'tblLeads.ISCOURTORDERED';

	/** the column name for the CRIMINALRECORD field */
	const CRIMINALRECORD = 'tblLeads.CRIMINALRECORD';

	/** the column name for the NEXTCOURTDATE field */
	const NEXTCOURTDATE = 'tblLeads.NEXTCOURTDATE';

	/** the column name for the LEADSOURCE field */
	const LEADSOURCE = 'tblLeads.LEADSOURCE';

	/** the column name for the FINANCIALSTATUS field */
	const FINANCIALSTATUS = 'tblLeads.FINANCIALSTATUS';

	/** the column name for the GOALACHIEVE field */
	const GOALACHIEVE = 'tblLeads.GOALACHIEVE';

	/** the column name for the DESIREDTREATMENT field */
	const DESIREDTREATMENT = 'tblLeads.DESIREDTREATMENT';

	/** the column name for the BOTHPARENTS field */
	const BOTHPARENTS = 'tblLeads.BOTHPARENTS';

	/** the column name for the KNOWCHILDRIGHT field */
	const KNOWCHILDRIGHT = 'tblLeads.KNOWCHILDRIGHT';

	/** the column name for the GENDERSPECIFIC field */
	const GENDERSPECIFIC = 'tblLeads.GENDERSPECIFIC';

	/** the column name for the CHRISTIANPROGRAM field */
	const CHRISTIANPROGRAM = 'tblLeads.CHRISTIANPROGRAM';

	/** the column name for the BESTCONTACT field */
	const BESTCONTACT = 'tblLeads.BESTCONTACT';

	/** the column name for the LEADPASSWORD field */
	const LEADPASSWORD = 'tblLeads.LEADPASSWORD';

	/** the column name for the PASSCODE field */
	const PASSCODE = 'tblLeads.PASSCODE';

	/** the column name for the PASSCODEDATE field */
	const PASSCODEDATE = 'tblLeads.PASSCODEDATE';

	/** the column name for the INSURANCETYPE field */
	const INSURANCETYPE = 'tblLeads.INSURANCETYPE';

	/** the column name for the WEBSITE field */
	const WEBSITE = 'tblLeads.WEBSITE';

	/** the column name for the ISBACKLINKED field */
	const ISBACKLINKED = 'tblLeads.ISBACKLINKED';

	/** the column name for the BACKLINKDATE field */
	const BACKLINKDATE = 'tblLeads.BACKLINKDATE';

	/** the column name for the SOURCEURL field */
	const SOURCEURL = 'tblLeads.SOURCEURL';

	/** the column name for the SOURCE800NUM field */
	const SOURCE800NUM = 'tblLeads.SOURCE800NUM';

	/** the column name for the SSN field */
	const SSN = 'tblLeads.SSN';

	/** the column name for the EXPECTTOENROLLDATE field */
	const EXPECTTOENROLLDATE = 'tblLeads.EXPECTTOENROLLDATE';

	/** the column name for the ETHINICITY field */
	const ETHINICITY = 'tblLeads.ETHINICITY';

	/** the column name for the HEIGHT field */
	const HEIGHT = 'tblLeads.HEIGHT';

	/** the column name for the WEIGHT field */
	const WEIGHT = 'tblLeads.WEIGHT';

	/** the column name for the EYECOLOR field */
	const EYECOLOR = 'tblLeads.EYECOLOR';

	/** the column name for the HAIRCOLOR field */
	const HAIRCOLOR = 'tblLeads.HAIRCOLOR';

	/** the column name for the SHOESIZE field */
	const SHOESIZE = 'tblLeads.SHOESIZE';

	/** the column name for the SHIRTSIZE field */
	const SHIRTSIZE = 'tblLeads.SHIRTSIZE';

	/** the column name for the WAISTSIZE field */
	const WAISTSIZE = 'tblLeads.WAISTSIZE';

	/** the column name for the SCHOOLGRADE field */
	const SCHOOLGRADE = 'tblLeads.SCHOOLGRADE';

	/** the column name for the RELIGION field */
	const RELIGION = 'tblLeads.RELIGION';

	/** the column name for the ECNAME field */
	const ECNAME = 'tblLeads.ECNAME';

	/** the column name for the ECRELATIONSHIP field */
	const ECRELATIONSHIP = 'tblLeads.ECRELATIONSHIP';

	/** the column name for the ECPHONE field */
	const ECPHONE = 'tblLeads.ECPHONE';

	/** the column name for the ECADDRESS field */
	const ECADDRESS = 'tblLeads.ECADDRESS';

	/** the column name for the ECCITY field */
	const ECCITY = 'tblLeads.ECCITY';

	/** the column name for the ECSTATE field */
	const ECSTATE = 'tblLeads.ECSTATE';

	/** the column name for the ECZIP field */
	const ECZIP = 'tblLeads.ECZIP';

	/** the column name for the GUARDRELATIONSHIP field */
	const GUARDRELATIONSHIP = 'tblLeads.GUARDRELATIONSHIP';

	/** the column name for the GUARDNAME field */
	const GUARDNAME = 'tblLeads.GUARDNAME';

	/** the column name for the GUARDADDRESS field */
	const GUARDADDRESS = 'tblLeads.GUARDADDRESS';

	/** the column name for the GUARDCITY field */
	const GUARDCITY = 'tblLeads.GUARDCITY';

	/** the column name for the GUARDSTATE field */
	const GUARDSTATE = 'tblLeads.GUARDSTATE';

	/** the column name for the GUARDZIP field */
	const GUARDZIP = 'tblLeads.GUARDZIP';

	/** the column name for the GUARDHOMEPHONE field */
	const GUARDHOMEPHONE = 'tblLeads.GUARDHOMEPHONE';

	/** the column name for the GUARDMOBILEPHONE field */
	const GUARDMOBILEPHONE = 'tblLeads.GUARDMOBILEPHONE';

	/** the column name for the GUARDEMAIL field */
	const GUARDEMAIL = 'tblLeads.GUARDEMAIL';

	/** the column name for the GUARDFAX field */
	const GUARDFAX = 'tblLeads.GUARDFAX';

	/** the column name for the GUARDMETHOD field */
	const GUARDMETHOD = 'tblLeads.GUARDMETHOD';

	/** the column name for the GUARDSPONSOR field */
	const GUARDSPONSOR = 'tblLeads.GUARDSPONSOR';

	/** the column name for the GUARDLEGALCUST field */
	const GUARDLEGALCUST = 'tblLeads.GUARDLEGALCUST';

	/** the column name for the GUARDPHYSCUST field */
	const GUARDPHYSCUST = 'tblLeads.GUARDPHYSCUST';

	/** the column name for the GUARDEC field */
	const GUARDEC = 'tblLeads.GUARDEC';

	/** the column name for the GUARDPG field */
	const GUARDPG = 'tblLeads.GUARDPG';

	/** the column name for the GUARDDOB field */
	const GUARDDOB = 'tblLeads.GUARDDOB';

	/** the column name for the GUARDSSN field */
	const GUARDSSN = 'tblLeads.GUARDSSN';

	/** the column name for the GUARDJOBTITLE field */
	const GUARDJOBTITLE = 'tblLeads.GUARDJOBTITLE';

	/** the column name for the GUARDEMPLOYER field */
	const GUARDEMPLOYER = 'tblLeads.GUARDEMPLOYER';

	/** the column name for the GUARDWORKPHONE field */
	const GUARDWORKPHONE = 'tblLeads.GUARDWORKPHONE';

	/** the column name for the GUARDWORKEMAIL field */
	const GUARDWORKEMAIL = 'tblLeads.GUARDWORKEMAIL';

	/** the column name for the GUARDWORKFAX field */
	const GUARDWORKFAX = 'tblLeads.GUARDWORKFAX';

	/** the column name for the GUARDRELIGION field */
	const GUARDRELIGION = 'tblLeads.GUARDRELIGION';

	/** the column name for the GUARDRELDESC field */
	const GUARDRELDESC = 'tblLeads.GUARDRELDESC';

	/** the column name for the HOWHEAR field */
	const HOWHEAR = 'tblLeads.HOWHEAR';

	/** the column name for the REFSOURCE field */
	const REFSOURCE = 'tblLeads.REFSOURCE';

	/** the column name for the REFREASON field */
	const REFREASON = 'tblLeads.REFREASON';

	/** the column name for the PREAPPFILEPATH field */
	const PREAPPFILEPATH = 'tblLeads.PREAPPFILEPATH';

	/** the column name for the EXTERNALID field */
	const EXTERNALID = 'tblLeads.EXTERNALID';

	/** the column name for the CHILDNAME field */
	const CHILDNAME = 'tblLeads.CHILDNAME';

	/** the column name for the MONTHLYBUDGET field */
	const MONTHLYBUDGET = 'tblLeads.MONTHLYBUDGET';

	/** the column name for the SERVICESPREFERED field */
	const SERVICESPREFERED = 'tblLeads.SERVICESPREFERED';

	/** the column name for the INSURANCEPHONE field */
	const INSURANCEPHONE = 'tblLeads.INSURANCEPHONE';

	/** the column name for the INSURANCEMEMBERID field */
	const INSURANCEMEMBERID = 'tblLeads.INSURANCEMEMBERID';

	/** the column name for the INSURANCEGROUPID field */
	const INSURANCEGROUPID = 'tblLeads.INSURANCEGROUPID';

	/** the column name for the INSURANCEPOLICYID field */
	const INSURANCEPOLICYID = 'tblLeads.INSURANCEPOLICYID';

	/** the column name for the INQUIRYREASON field */
	const INQUIRYREASON = 'tblLeads.INQUIRYREASON';

	/** the column name for the ISEMERGENCY field */
	const ISEMERGENCY = 'tblLeads.ISEMERGENCY';

	/** the column name for the CHILDREADINGLEVEL field */
	const CHILDREADINGLEVEL = 'tblLeads.CHILDREADINGLEVEL';

	/** the column name for the SUICIDAL field */
	const SUICIDAL = 'tblLeads.SUICIDAL';

	/** the column name for the PASTSUICIDALDESC field */
	const PASTSUICIDALDESC = 'tblLeads.PASTSUICIDALDESC';

	/** the column name for the SUICIDEATTEMPTDESC field */
	const SUICIDEATTEMPTDESC = 'tblLeads.SUICIDEATTEMPTDESC';

	/** the column name for the SELFHARMDESC field */
	const SELFHARMDESC = 'tblLeads.SELFHARMDESC';

	/** the column name for the SUICIDEDOCNOTES field */
	const SUICIDEDOCNOTES = 'tblLeads.SUICIDEDOCNOTES';

	/** the column name for the HISTORYVIOLENCE field */
	const HISTORYVIOLENCE = 'tblLeads.HISTORYVIOLENCE';

	/** the column name for the LEGALDESC field */
	const LEGALDESC = 'tblLeads.LEGALDESC';

	/** the column name for the ARRESTEDDESC field */
	const ARRESTEDDESC = 'tblLeads.ARRESTEDDESC';

	/** the column name for the PROBATIONDESC field */
	const PROBATIONDESC = 'tblLeads.PROBATIONDESC';

	/** the column name for the COURTORDERDESC field */
	const COURTORDERDESC = 'tblLeads.COURTORDERDESC';

	/** the column name for the THERAPYDESC field */
	const THERAPYDESC = 'tblLeads.THERAPYDESC';

	/** the column name for the DIAGNOSISDESC field */
	const DIAGNOSISDESC = 'tblLeads.DIAGNOSISDESC';

	/** the column name for the MEDDESC field */
	const MEDDESC = 'tblLeads.MEDDESC';

	/** the column name for the MENTALILLNESSDESC field */
	const MENTALILLNESSDESC = 'tblLeads.MENTALILLNESSDESC';

	/** the column name for the RISKTIMELINE field */
	const RISKTIMELINE = 'tblLeads.RISKTIMELINE';

	/** the column name for the SCHOOLHELP field */
	const SCHOOLHELP = 'tblLeads.SCHOOLHELP';

	/** the column name for the IEPOR504 field */
	const IEPOR504 = 'tblLeads.IEPOR504';

	/** the column name for the AREASREQUIRINGHELP field */
	const AREASREQUIRINGHELP = 'tblLeads.AREASREQUIRINGHELP';

	/** the column name for the ISRUNAWAY field */
	const ISRUNAWAY = 'tblLeads.ISRUNAWAY';

	/** the column name for the RUNAWAYOUTCOME field */
	const RUNAWAYOUTCOME = 'tblLeads.RUNAWAYOUTCOME';

	/** the column name for the ALCOHOLORMARIJUANA field */
	const ALCOHOLORMARIJUANA = 'tblLeads.ALCOHOLORMARIJUANA';

	/** the column name for the EXPERIMENTORABUSE field */
	const EXPERIMENTORABUSE = 'tblLeads.EXPERIMENTORABUSE';

	/** the column name for the DRUGHISTORY field */
	const DRUGHISTORY = 'tblLeads.DRUGHISTORY';

	/** the column name for the RELHISTORY field */
	const RELHISTORY = 'tblLeads.RELHISTORY';

	/** the column name for the DEVIANCEHISTORY field */
	const DEVIANCEHISTORY = 'tblLeads.DEVIANCEHISTORY';

	/** the column name for the INTERNETHISTORY field */
	const INTERNETHISTORY = 'tblLeads.INTERNETHISTORY';

	/** the column name for the HEALTHISSUES field */
	const HEALTHISSUES = 'tblLeads.HEALTHISSUES';

	/** the column name for the ALLERGYHISTORY field */
	const ALLERGYHISTORY = 'tblLeads.ALLERGYHISTORY';

	/** the column name for the SCHOOLONTRACK field */
	const SCHOOLONTRACK = 'tblLeads.SCHOOLONTRACK';

	/** the column name for the EXPELHISTORY field */
	const EXPELHISTORY = 'tblLeads.EXPELHISTORY';

	/** the column name for the ARSONHISTORY field */
	const ARSONHISTORY = 'tblLeads.ARSONHISTORY';

	/** the column name for the IQ field */
	const IQ = 'tblLeads.IQ';

	/** the column name for the PHYSICALLIMITS field */
	const PHYSICALLIMITS = 'tblLeads.PHYSICALLIMITS';

	/** the column name for the AWAREOFTREATMENTCOSTS field */
	const AWAREOFTREATMENTCOSTS = 'tblLeads.AWAREOFTREATMENTCOSTS';

	/** the column name for the RESOURCEPLAN field */
	const RESOURCEPLAN = 'tblLeads.RESOURCEPLAN';

	/** the column name for the TERMSAPPROVEDDATE field */
	const TERMSAPPROVEDDATE = 'tblLeads.TERMSAPPROVEDDATE';

	/** the column name for the TERMSAPPROVEDMETHOD field */
	const TERMSAPPROVEDMETHOD = 'tblLeads.TERMSAPPROVEDMETHOD';

	/** the column name for the TERMSAPPROVEDBY field */
	const TERMSAPPROVEDBY = 'tblLeads.TERMSAPPROVEDBY';

	/** the column name for the ISMENTALHEALTH field */
	const ISMENTALHEALTH = 'tblLeads.ISMENTALHEALTH';

	/** the column name for the ISDD field */
	const ISDD = 'tblLeads.ISDD';

	/**
	 * An identiy map to hold any loaded instances of Tblleads objects.
	 * This must be public so that other peer classes can access this when hydrating from JOIN
	 * queries.
	 * @var        array Tblleads[]
	 */
	public static $instances = array();


	/**
	 * holds an array of fieldnames
	 *
	 * first dimension keys are the type constants
	 * e.g. self::$fieldNames[self::TYPE_PHPNAME][0] = 'Id'
	 */
	private static $fieldNames = array (
		BasePeer::TYPE_PHPNAME => array ('LeadID', 'FirstName', 'LastName', 'EmailAddress', 'HomePhone', 'WorkPhone', 'CellPhone', 'ShippingAddress1', 'ShippingAddress2', 'ShippingCity', 'ShippingState', 'ShippingZip', 'BillAddress1', 'BillAddress2', 'BillCity', 'BillState', 'BillZip', 'CreatedDate', 'IPAddress', 'PublisherID', 'SubID', 'CompanyID', 'ClickID', 'LandingPageID', 'ProductID', 'CampaignID', 'Health', 'ReferCompanyID', 'ShippingCountry', 'Status', 'StatusDate', 'CompanyName', 'CSUserID', 'CloseUserID', 'Disposition', 'InitialDisposition', 'LastModifiedDate', 'PatientName', 'PatientAge', 'PatientDOB', 'PatientGender', 'InsuranceProvider', 'Medications', 'Diagnosis', 'Behaviors', 'PastTreatments', 'TreatmentResponse', 'PastTrauma', 'IsAdopted', 'Grades', 'IsDrugUse', 'IsSexuallyActive', 'IsViolent', 'IsCourtOrdered', 'CriminalRecord', 'NextCourtDate', 'LeadSource', 'FinancialStatus', 'GoalAchieve', 'DesiredTreatment', 'BothParents', 'KnowChildRight', 'GenderSpecific', 'ChristianProgram', 'BestContact', 'LeadPassword', 'PassCode', 'PassCodeDate', 'InsuranceType', 'Website', 'IsBacklinked', 'BacklinkDate', 'SourceURL', 'Source800Num', 'SSN', 'ExpectToEnrollDate', 'Ethinicity', 'Height', 'Weight', 'EyeColor', 'HairColor', 'ShoeSize', 'ShirtSize', 'WaistSize', 'SchoolGrade', 'Religion', 'ECName', 'ECRelationship', 'ECPhone', 'ECAddress', 'ECCity', 'ECState', 'ECZip', 'GuardRelationship', 'GuardName', 'GuardAddress', 'GuardCity', 'GuardState', 'GuardZip', 'GuardHomePhone', 'GuardMobilePhone', 'GuardEmail', 'GuardFax', 'GuardMethod', 'GuardSponsor', 'GuardLegalCust', 'GuardPhysCust', 'GuardEC', 'GuardPG', 'GuardDOB', 'GuardSSN', 'GuardJobTitle', 'GuardEmployer', 'GuardWorkPhone', 'GuardWorkEmail', 'GuardWorkFax', 'GuardReligion', 'GuardRelDesc', 'HowHear', 'RefSource', 'RefReason', 'PreAppFilePath', 'ExternalID', 'ChildName', 'MonthlyBudget', 'ServicesPrefered', 'InsurancePhone', 'InsuranceMemberID', 'InsuranceGroupID', 'InsurancePolicyID', 'InquiryReason', 'IsEmergency', 'ChildReadingLevel', 'Suicidal', 'PastSuicidalDesc', 'SuicideAttemptDesc', 'SelfHarmDesc', 'SuicideDocNotes', 'HistoryViolence', 'LegalDesc', 'ArrestedDesc', 'ProbationDesc', 'CourtOrderDesc', 'TherapyDesc', 'DiagnosisDesc', 'MedDesc', 'MentalIllnessDesc', 'RiskTimeline', 'SchoolHelp', 'IEPOr504', 'AreasRequiringHelp', 'IsRunaway', 'RunawayOutcome', 'AlcoholOrMarijuana', 'ExperimentOrAbuse', 'DrugHistory', 'RelHistory', 'DevianceHistory', 'InternetHistory', 'HealthIssues', 'AllergyHistory', 'SchoolOnTrack', 'ExpelHistory', 'ArsonHistory', 'IQ', 'PhysicalLimits', 'AwareOfTreatmentCosts', 'ResourcePlan', 'TermsApprovedDate', 'TermsApprovedMethod', 'TermsApprovedBy', 'IsMentalHealth', 'IsDD', ),
		BasePeer::TYPE_STUDLYPHPNAME => array ('leadID', 'firstName', 'lastName', 'emailAddress', 'homePhone', 'workPhone', 'cellPhone', 'shippingAddress1', 'shippingAddress2', 'shippingCity', 'shippingState', 'shippingZip', 'billAddress1', 'billAddress2', 'billCity', 'billState', 'billZip', 'createdDate', 'iPAddress', 'publisherID', 'subID', 'companyID', 'clickID', 'landingPageID', 'productID', 'campaignID', 'health', 'referCompanyID', 'shippingCountry', 'status', 'statusDate', 'companyName', 'cSUserID', 'closeUserID', 'disposition', 'initialDisposition', 'lastModifiedDate', 'patientName', 'patientAge', 'patientDOB', 'patientGender', 'insuranceProvider', 'medications', 'diagnosis', 'behaviors', 'pastTreatments', 'treatmentResponse', 'pastTrauma', 'isAdopted', 'grades', 'isDrugUse', 'isSexuallyActive', 'isViolent', 'isCourtOrdered', 'criminalRecord', 'nextCourtDate', 'leadSource', 'financialStatus', 'goalAchieve', 'desiredTreatment', 'bothParents', 'knowChildRight', 'genderSpecific', 'christianProgram', 'bestContact', 'leadPassword', 'passCode', 'passCodeDate', 'insuranceType', 'website', 'isBacklinked', 'backlinkDate', 'sourceURL', 'source800Num', 'sSN', 'expectToEnrollDate', 'ethinicity', 'height', 'weight', 'eyeColor', 'hairColor', 'shoeSize', 'shirtSize', 'waistSize', 'schoolGrade', 'religion', 'eCName', 'eCRelationship', 'eCPhone', 'eCAddress', 'eCCity', 'eCState', 'eCZip', 'guardRelationship', 'guardName', 'guardAddress', 'guardCity', 'guardState', 'guardZip', 'guardHomePhone', 'guardMobilePhone', 'guardEmail', 'guardFax', 'guardMethod', 'guardSponsor', 'guardLegalCust', 'guardPhysCust', 'guardEC', 'guardPG', 'guardDOB', 'guardSSN', 'guardJobTitle', 'guardEmployer', 'guardWorkPhone', 'guardWorkEmail', 'guardWorkFax', 'guardReligion', 'guardRelDesc', 'howHear', 'refSource', 'refReason', 'preAppFilePath', 'externalID', 'childName', 'monthlyBudget', 'servicesPrefered', 'insurancePhone', 'insuranceMemberID', 'insuranceGroupID', 'insurancePolicyID', 'inquiryReason', 'isEmergency', 'childReadingLevel', 'suicidal', 'pastSuicidalDesc', 'suicideAttemptDesc', 'selfHarmDesc', 'suicideDocNotes', 'historyViolence', 'legalDesc', 'arrestedDesc', 'probationDesc', 'courtOrderDesc', 'therapyDesc', 'diagnosisDesc', 'medDesc', 'mentalIllnessDesc', 'riskTimeline', 'schoolHelp', 'iEPOr504', 'areasRequiringHelp', 'isRunaway', 'runawayOutcome', 'alcoholOrMarijuana', 'experimentOrAbuse', 'drugHistory', 'relHistory', 'devianceHistory', 'internetHistory', 'healthIssues', 'allergyHistory', 'schoolOnTrack', 'expelHistory', 'arsonHistory', 'iQ', 'physicalLimits', 'awareOfTreatmentCosts', 'resourcePlan', 'termsApprovedDate', 'termsApprovedMethod', 'termsApprovedBy', 'isMentalHealth', 'isDD', ),
		BasePeer::TYPE_COLNAME => array (self::LEADID, self::FIRSTNAME, self::LASTNAME, self::EMAILADDRESS, self::HOMEPHONE, self::WORKPHONE, self::CELLPHONE, self::SHIPPINGADDRESS1, self::SHIPPINGADDRESS2, self::SHIPPINGCITY, self::SHIPPINGSTATE, self::SHIPPINGZIP, self::BILLADDRESS1, self::BILLADDRESS2, self::BILLCITY, self::BILLSTATE, self::BILLZIP, self::CREATEDDATE, self::IPADDRESS, self::PUBLISHERID, self::SUBID, self::COMPANYID, self::CLICKID, self::LANDINGPAGEID, self::PRODUCTID, self::CAMPAIGNID, self::HEALTH, self::REFERCOMPANYID, self::SHIPPINGCOUNTRY, self::STATUS, self::STATUSDATE, self::COMPANYNAME, self::CSUSERID, self::CLOSEUSERID, self::DISPOSITION, self::INITIALDISPOSITION, self::LASTMODIFIEDDATE, self::PATIENTNAME, self::PATIENTAGE, self::PATIENTDOB, self::PATIENTGENDER, self::INSURANCEPROVIDER, self::MEDICATIONS, self::DIAGNOSIS, self::BEHAVIORS, self::PASTTREATMENTS, self::TREATMENTRESPONSE, self::PASTTRAUMA, self::ISADOPTED, self::GRADES, self::ISDRUGUSE, self::ISSEXUALLYACTIVE, self::ISVIOLENT, self::ISCOURTORDERED, self::CRIMINALRECORD, self::NEXTCOURTDATE, self::LEADSOURCE, self::FINANCIALSTATUS, self::GOALACHIEVE, self::DESIREDTREATMENT, self::BOTHPARENTS, self::KNOWCHILDRIGHT, self::GENDERSPECIFIC, self::CHRISTIANPROGRAM, self::BESTCONTACT, self::LEADPASSWORD, self::PASSCODE, self::PASSCODEDATE, self::INSURANCETYPE, self::WEBSITE, self::ISBACKLINKED, self::BACKLINKDATE, self::SOURCEURL, self::SOURCE800NUM, self::SSN, self::EXPECTTOENROLLDATE, self::ETHINICITY, self::HEIGHT, self::WEIGHT, self::EYECOLOR, self::HAIRCOLOR, self::SHOESIZE, self::SHIRTSIZE, self::WAISTSIZE, self::SCHOOLGRADE, self::RELIGION, self::ECNAME, self::ECRELATIONSHIP, self::ECPHONE, self::ECADDRESS, self::ECCITY, self::ECSTATE, self::ECZIP, self::GUARDRELATIONSHIP, self::GUARDNAME, self::GUARDADDRESS, self::GUARDCITY, self::GUARDSTATE, self::GUARDZIP, self::GUARDHOMEPHONE, self::GUARDMOBILEPHONE, self::GUARDEMAIL, self::GUARDFAX, self::GUARDMETHOD, self::GUARDSPONSOR, self::GUARDLEGALCUST, self::GUARDPHYSCUST, self::GUARDEC, self::GUARDPG, self::GUARDDOB, self::GUARDSSN, self::GUARDJOBTITLE, self::GUARDEMPLOYER, self::GUARDWORKPHONE, self::GUARDWORKEMAIL, self::GUARDWORKFAX, self::GUARDRELIGION, self::GUARDRELDESC, self::HOWHEAR, self::REFSOURCE, self::REFREASON, self::PREAPPFILEPATH, self::EXTERNALID, self::CHILDNAME, self::MONTHLYBUDGET, self::SERVICESPREFERED, self::INSURANCEPHONE, self::INSURANCEMEMBERID, self::INSURANCEGROUPID, self::INSURANCEPOLICYID, self::INQUIRYREASON, self::ISEMERGENCY, self::CHILDREADINGLEVEL, self::SUICIDAL, self::PASTSUICIDALDESC, self::SUICIDEATTEMPTDESC, self::SELFHARMDESC, self::SUICIDEDOCNOTES, self::HISTORYVIOLENCE, self::LEGALDESC, self::ARRESTEDDESC, self::PROBATIONDESC, self::COURTORDERDESC, self::THERAPYDESC, self::DIAGNOSISDESC, self::MEDDESC, self::MENTALILLNESSDESC, self::RISKTIMELINE, self::SCHOOLHELP, self::IEPOR504, self::AREASREQUIRINGHELP, self::ISRUNAWAY, self::RUNAWAYOUTCOME, self::ALCOHOLORMARIJUANA, self::EXPERIMENTORABUSE, self::DRUGHISTORY, self::RELHISTORY, self::DEVIANCEHISTORY, self::INTERNETHISTORY, self::HEALTHISSUES, self::ALLERGYHISTORY, self::SCHOOLONTRACK, self::EXPELHISTORY, self::ARSONHISTORY, self::IQ, self::PHYSICALLIMITS, self::AWAREOFTREATMENTCOSTS, self::RESOURCEPLAN, self::TERMSAPPROVEDDATE, self::TERMSAPPROVEDMETHOD, self::TERMSAPPROVEDBY, self::ISMENTALHEALTH, self::ISDD, ),
		BasePeer::TYPE_RAW_COLNAME => array ('LEADID', 'FIRSTNAME', 'LASTNAME', 'EMAILADDRESS', 'HOMEPHONE', 'WORKPHONE', 'CELLPHONE', 'SHIPPINGADDRESS1', 'SHIPPINGADDRESS2', 'SHIPPINGCITY', 'SHIPPINGSTATE', 'SHIPPINGZIP', 'BILLADDRESS1', 'BILLADDRESS2', 'BILLCITY', 'BILLSTATE', 'BILLZIP', 'CREATEDDATE', 'IPADDRESS', 'PUBLISHERID', 'SUBID', 'COMPANYID', 'CLICKID', 'LANDINGPAGEID', 'PRODUCTID', 'CAMPAIGNID', 'HEALTH', 'REFERCOMPANYID', 'SHIPPINGCOUNTRY', 'STATUS', 'STATUSDATE', 'COMPANYNAME', 'CSUSERID', 'CLOSEUSERID', 'DISPOSITION', 'INITIALDISPOSITION', 'LASTMODIFIEDDATE', 'PATIENTNAME', 'PATIENTAGE', 'PATIENTDOB', 'PATIENTGENDER', 'INSURANCEPROVIDER', 'MEDICATIONS', 'DIAGNOSIS', 'BEHAVIORS', 'PASTTREATMENTS', 'TREATMENTRESPONSE', 'PASTTRAUMA', 'ISADOPTED', 'GRADES', 'ISDRUGUSE', 'ISSEXUALLYACTIVE', 'ISVIOLENT', 'ISCOURTORDERED', 'CRIMINALRECORD', 'NEXTCOURTDATE', 'LEADSOURCE', 'FINANCIALSTATUS', 'GOALACHIEVE', 'DESIREDTREATMENT', 'BOTHPARENTS', 'KNOWCHILDRIGHT', 'GENDERSPECIFIC', 'CHRISTIANPROGRAM', 'BESTCONTACT', 'LEADPASSWORD', 'PASSCODE', 'PASSCODEDATE', 'INSURANCETYPE', 'WEBSITE', 'ISBACKLINKED', 'BACKLINKDATE', 'SOURCEURL', 'SOURCE800NUM', 'SSN', 'EXPECTTOENROLLDATE', 'ETHINICITY', 'HEIGHT', 'WEIGHT', 'EYECOLOR', 'HAIRCOLOR', 'SHOESIZE', 'SHIRTSIZE', 'WAISTSIZE', 'SCHOOLGRADE', 'RELIGION', 'ECNAME', 'ECRELATIONSHIP', 'ECPHONE', 'ECADDRESS', 'ECCITY', 'ECSTATE', 'ECZIP', 'GUARDRELATIONSHIP', 'GUARDNAME', 'GUARDADDRESS', 'GUARDCITY', 'GUARDSTATE', 'GUARDZIP', 'GUARDHOMEPHONE', 'GUARDMOBILEPHONE', 'GUARDEMAIL', 'GUARDFAX', 'GUARDMETHOD', 'GUARDSPONSOR', 'GUARDLEGALCUST', 'GUARDPHYSCUST', 'GUARDEC', 'GUARDPG', 'GUARDDOB', 'GUARDSSN', 'GUARDJOBTITLE', 'GUARDEMPLOYER', 'GUARDWORKPHONE', 'GUARDWORKEMAIL', 'GUARDWORKFAX', 'GUARDRELIGION', 'GUARDRELDESC', 'HOWHEAR', 'REFSOURCE', 'REFREASON', 'PREAPPFILEPATH', 'EXTERNALID', 'CHILDNAME', 'MONTHLYBUDGET', 'SERVICESPREFERED', 'INSURANCEPHONE', 'INSURANCEMEMBERID', 'INSURANCEGROUPID', 'INSURANCEPOLICYID', 'INQUIRYREASON', 'ISEMERGENCY', 'CHILDREADINGLEVEL', 'SUICIDAL', 'PASTSUICIDALDESC', 'SUICIDEATTEMPTDESC', 'SELFHARMDESC', 'SUICIDEDOCNOTES', 'HISTORYVIOLENCE', 'LEGALDESC', 'ARRESTEDDESC', 'PROBATIONDESC', 'COURTORDERDESC', 'THERAPYDESC', 'DIAGNOSISDESC', 'MEDDESC', 'MENTALILLNESSDESC', 'RISKTIMELINE', 'SCHOOLHELP', 'IEPOR504', 'AREASREQUIRINGHELP', 'ISRUNAWAY', 'RUNAWAYOUTCOME', 'ALCOHOLORMARIJUANA', 'EXPERIMENTORABUSE', 'DRUGHISTORY', 'RELHISTORY', 'DEVIANCEHISTORY', 'INTERNETHISTORY', 'HEALTHISSUES', 'ALLERGYHISTORY', 'SCHOOLONTRACK', 'EXPELHISTORY', 'ARSONHISTORY', 'IQ', 'PHYSICALLIMITS', 'AWAREOFTREATMENTCOSTS', 'RESOURCEPLAN', 'TERMSAPPROVEDDATE', 'TERMSAPPROVEDMETHOD', 'TERMSAPPROVEDBY', 'ISMENTALHEALTH', 'ISDD', ),
		BasePeer::TYPE_FIELDNAME => array ('LeadID', 'FirstName', 'LastName', 'EmailAddress', 'HomePhone', 'WorkPhone', 'CellPhone', 'ShippingAddress1', 'ShippingAddress2', 'ShippingCity', 'ShippingState', 'ShippingZip', 'BillAddress1', 'BillAddress2', 'BillCity', 'BillState', 'BillZip', 'CreatedDate', 'IPAddress', 'PublisherID', 'SubID', 'CompanyID', 'ClickID', 'LandingPageID', 'ProductID', 'CampaignID', 'Health', 'ReferCompanyID', 'ShippingCountry', 'Status', 'StatusDate', 'CompanyName', 'CSUserID', 'CloseUserID', 'Disposition', 'InitialDisposition', 'LastModifiedDate', 'PatientName', 'PatientAge', 'PatientDOB', 'PatientGender', 'InsuranceProvider', 'Medications', 'Diagnosis', 'Behaviors', 'PastTreatments', 'TreatmentResponse', 'PastTrauma', 'IsAdopted', 'Grades', 'IsDrugUse', 'IsSexuallyActive', 'IsViolent', 'IsCourtOrdered', 'CriminalRecord', 'NextCourtDate', 'LeadSource', 'FinancialStatus', 'GoalAchieve', 'DesiredTreatment', 'BothParents', 'KnowChildRight', 'GenderSpecific', 'ChristianProgram', 'BestContact', 'LeadPassword', 'PassCode', 'PassCodeDate', 'InsuranceType', 'Website', 'IsBacklinked', 'BacklinkDate', 'SourceURL', 'Source800Num', 'SSN', 'ExpectToEnrollDate', 'Ethinicity', 'Height', 'Weight', 'EyeColor', 'HairColor', 'ShoeSize', 'ShirtSize', 'WaistSize', 'SchoolGrade', 'Religion', 'ECName', 'ECRelationship', 'ECPhone', 'ECAddress', 'ECCity', 'ECState', 'ECZip', 'GuardRelationship', 'GuardName', 'GuardAddress', 'GuardCity', 'GuardState', 'GuardZip', 'GuardHomePhone', 'GuardMobilePhone', 'GuardEmail', 'GuardFax', 'GuardMethod', 'GuardSponsor', 'GuardLegalCust', 'GuardPhysCust', 'GuardEC', 'GuardPG', 'GuardDOB', 'GuardSSN', 'GuardJobTitle', 'GuardEmployer', 'GuardWorkPhone', 'GuardWorkEmail', 'GuardWorkFax', 'GuardReligion', 'GuardRelDesc', 'HowHear', 'RefSource', 'RefReason', 'PreAppFilePath', 'ExternalID', 'ChildName', 'MonthlyBudget', 'ServicesPrefered', 'InsurancePhone', 'InsuranceMemberID', 'InsuranceGroupID', 'InsurancePolicyID', 'InquiryReason', 'IsEmergency', 'ChildReadingLevel', 'Suicidal', 'PastSuicidalDesc', 'SuicideAttemptDesc', 'SelfHarmDesc', 'SuicideDocNotes', 'HistoryViolence', 'LegalDesc', 'ArrestedDesc', 'ProbationDesc', 'CourtOrderDesc', 'TherapyDesc', 'DiagnosisDesc', 'MedDesc', 'MentalIllnessDesc', 'RiskTimeline', 'SchoolHelp', 'IEPOr504', 'AreasRequiringHelp', 'IsRunaway', 'RunawayOutcome', 'AlcoholOrMarijuana', 'ExperimentOrAbuse', 'DrugHistory', 'RelHistory', 'DevianceHistory', 'InternetHistory', 'HealthIssues', 'AllergyHistory', 'SchoolOnTrack', 'ExpelHistory', 'ArsonHistory', 'IQ', 'PhysicalLimits', 'AwareOfTreatmentCosts', 'ResourcePlan', 'TermsApprovedDate', 'TermsApprovedMethod', 'TermsApprovedBy', 'IsMentalHealth', 'IsDD', ),
		BasePeer::TYPE_NUM => array (0, 1, 2, 3, 4, 5, 6, 7, 8, 9, 10, 11, 12, 13, 14, 15, 16, 17, 18, 19, 20, 21, 22, 23, 24, 25, 26, 27, 28, 29, 30, 31, 32, 33, 34, 35, 36, 37, 38, 39, 40, 41, 42, 43, 44, 45, 46, 47, 48, 49, 50, 51, 52, 53, 54, 55, 56, 57, 58, 59, 60, 61, 62, 63, 64, 65, 66, 67, 68, 69, 70, 71, 72, 73, 74, 75, 76, 77, 78, 79, 80, 81, 82, 83, 84, 85, 86, 87, 88, 89, 90, 91, 92, 93, 94, 95, 96, 97, 98, 99, 100, 101, 102, 103, 104, 105, 106, 107, 108, 109, 110, 111, 112, 113, 114, 115, 116, 117, 118, 119, 120, 121, 122, 123, 124, 125, 126, 127, 128, 129, 130, 131, 132, 133, 134, 135, 136, 137, 138, 139, 140, 141, 142, 143, 144, 145, 146, 147, 148, 149, 150, 151, 152, 153, 154, 155, 156, 157, 158, 159, 160, 161, 162, 163, 164, 165, 166, 167, 168, 169, 170, 171, 172, )
	);

	/**
	 * holds an array of keys for quick access to the fieldnames array
	 *
	 * first dimension keys are the type constants
	 * e.g. self::$fieldNames[BasePeer::TYPE_PHPNAME]['Id'] = 0
	 */
	private static $fieldKeys = array (
		BasePeer::TYPE_PHPNAME => array ('LeadID' => 0, 'FirstName' => 1, 'LastName' => 2, 'EmailAddress' => 3, 'HomePhone' => 4, 'WorkPhone' => 5, 'CellPhone' => 6, 'ShippingAddress1' => 7, 'ShippingAddress2' => 8, 'ShippingCity' => 9, 'ShippingState' => 10, 'ShippingZip' => 11, 'BillAddress1' => 12, 'BillAddress2' => 13, 'BillCity' => 14, 'BillState' => 15, 'BillZip' => 16, 'CreatedDate' => 17, 'IPAddress' => 18, 'PublisherID' => 19, 'SubID' => 20, 'CompanyID' => 21, 'ClickID' => 22, 'LandingPageID' => 23, 'ProductID' => 24, 'CampaignID' => 25, 'Health' => 26, 'ReferCompanyID' => 27, 'ShippingCountry' => 28, 'Status' => 29, 'StatusDate' => 30, 'CompanyName' => 31, 'CSUserID' => 32, 'CloseUserID' => 33, 'Disposition' => 34, 'InitialDisposition' => 35, 'LastModifiedDate' => 36, 'PatientName' => 37, 'PatientAge' => 38, 'PatientDOB' => 39, 'PatientGender' => 40, 'InsuranceProvider' => 41, 'Medications' => 42, 'Diagnosis' => 43, 'Behaviors' => 44, 'PastTreatments' => 45, 'TreatmentResponse' => 46, 'PastTrauma' => 47, 'IsAdopted' => 48, 'Grades' => 49, 'IsDrugUse' => 50, 'IsSexuallyActive' => 51, 'IsViolent' => 52, 'IsCourtOrdered' => 53, 'CriminalRecord' => 54, 'NextCourtDate' => 55, 'LeadSource' => 56, 'FinancialStatus' => 57, 'GoalAchieve' => 58, 'DesiredTreatment' => 59, 'BothParents' => 60, 'KnowChildRight' => 61, 'GenderSpecific' => 62, 'ChristianProgram' => 63, 'BestContact' => 64, 'LeadPassword' => 65, 'PassCode' => 66, 'PassCodeDate' => 67, 'InsuranceType' => 68, 'Website' => 69, 'IsBacklinked' => 70, 'BacklinkDate' => 71, 'SourceURL' => 72, 'Source800Num' => 73, 'SSN' => 74, 'ExpectToEnrollDate' => 75, 'Ethinicity' => 76, 'Height' => 77, 'Weight' => 78, 'EyeColor' => 79, 'HairColor' => 80, 'ShoeSize' => 81, 'ShirtSize' => 82, 'WaistSize' => 83, 'SchoolGrade' => 84, 'Religion' => 85, 'ECName' => 86, 'ECRelationship' => 87, 'ECPhone' => 88, 'ECAddress' => 89, 'ECCity' => 90, 'ECState' => 91, 'ECZip' => 92, 'GuardRelationship' => 93, 'GuardName' => 94, 'GuardAddress' => 95, 'GuardCity' => 96, 'GuardState' => 97, 'GuardZip' => 98, 'GuardHomePhone' => 99, 'GuardMobilePhone' => 100, 'GuardEmail' => 101, 'GuardFax' => 102, 'GuardMethod' => 103, 'GuardSponsor' => 104, 'GuardLegalCust' => 105, 'GuardPhysCust' => 106, 'GuardEC' => 107, 'GuardPG' => 108, 'GuardDOB' => 109, 'GuardSSN' => 110, 'GuardJobTitle' => 111, 'GuardEmployer' => 112, 'GuardWorkPhone' => 113, 'GuardWorkEmail' => 114, 'GuardWorkFax' => 115, 'GuardReligion' => 116, 'GuardRelDesc' => 117, 'HowHear' => 118, 'RefSource' => 119, 'RefReason' => 120, 'PreAppFilePath' => 121, 'ExternalID' => 122, 'ChildName' => 123, 'MonthlyBudget' => 124, 'ServicesPrefered' => 125, 'InsurancePhone' => 126, 'InsuranceMemberID' => 127, 'InsuranceGroupID' => 128, 'InsurancePolicyID' => 129, 'InquiryReason' => 130, 'IsEmergency' => 131, 'ChildReadingLevel' => 132, 'Suicidal' => 133, 'PastSuicidalDesc' => 134, 'SuicideAttemptDesc' => 135, 'SelfHarmDesc' => 136, 'SuicideDocNotes' => 137, 'HistoryViolence' => 138, 'LegalDesc' => 139, 'ArrestedDesc' => 140, 'ProbationDesc' => 141, 'CourtOrderDesc' => 142, 'TherapyDesc' => 143, 'DiagnosisDesc' => 144, 'MedDesc' => 145, 'MentalIllnessDesc' => 146, 'RiskTimeline' => 147, 'SchoolHelp' => 148, 'IEPOr504' => 149, 'AreasRequiringHelp' => 150, 'IsRunaway' => 151, 'RunawayOutcome' => 152, 'AlcoholOrMarijuana' => 153, 'ExperimentOrAbuse' => 154, 'DrugHistory' => 155, 'RelHistory' => 156, 'DevianceHistory' => 157, 'InternetHistory' => 158, 'HealthIssues' => 159, 'AllergyHistory' => 160, 'SchoolOnTrack' => 161, 'ExpelHistory' => 162, 'ArsonHistory' => 163, 'IQ' => 164, 'PhysicalLimits' => 165, 'AwareOfTreatmentCosts' => 166, 'ResourcePlan' => 167, 'TermsApprovedDate' => 168, 'TermsApprovedMethod' => 169, 'TermsApprovedBy' => 170, 'IsMentalHealth' => 171, 'IsDD' => 172, ),
		BasePeer::TYPE_STUDLYPHPNAME => array ('leadID' => 0, 'firstName' => 1, 'lastName' => 2, 'emailAddress' => 3, 'homePhone' => 4, 'workPhone' => 5, 'cellPhone' => 6, 'shippingAddress1' => 7, 'shippingAddress2' => 8, 'shippingCity' => 9, 'shippingState' => 10, 'shippingZip' => 11, 'billAddress1' => 12, 'billAddress2' => 13, 'billCity' => 14, 'billState' => 15, 'billZip' => 16, 'createdDate' => 17, 'iPAddress' => 18, 'publisherID' => 19, 'subID' => 20, 'companyID' => 21, 'clickID' => 22, 'landingPageID' => 23, 'productID' => 24, 'campaignID' => 25, 'health' => 26, 'referCompanyID' => 27, 'shippingCountry' => 28, 'status' => 29, 'statusDate' => 30, 'companyName' => 31, 'cSUserID' => 32, 'closeUserID' => 33, 'disposition' => 34, 'initialDisposition' => 35, 'lastModifiedDate' => 36, 'patientName' => 37, 'patientAge' => 38, 'patientDOB' => 39, 'patientGender' => 40, 'insuranceProvider' => 41, 'medications' => 42, 'diagnosis' => 43, 'behaviors' => 44, 'pastTreatments' => 45, 'treatmentResponse' => 46, 'pastTrauma' => 47, 'isAdopted' => 48, 'grades' => 49, 'isDrugUse' => 50, 'isSexuallyActive' => 51, 'isViolent' => 52, 'isCourtOrdered' => 53, 'criminalRecord' => 54, 'nextCourtDate' => 55, 'leadSource' => 56, 'financialStatus' => 57, 'goalAchieve' => 58, 'desiredTreatment' => 59, 'bothParents' => 60, 'knowChildRight' => 61, 'genderSpecific' => 62, 'christianProgram' => 63, 'bestContact' => 64, 'leadPassword' => 65, 'passCode' => 66, 'passCodeDate' => 67, 'insuranceType' => 68, 'website' => 69, 'isBacklinked' => 70, 'backlinkDate' => 71, 'sourceURL' => 72, 'source800Num' => 73, 'sSN' => 74, 'expectToEnrollDate' => 75, 'ethinicity' => 76, 'height' => 77, 'weight' => 78, 'eyeColor' => 79, 'hairColor' => 80, 'shoeSize' => 81, 'shirtSize' => 82, 'waistSize' => 83, 'schoolGrade' => 84, 'religion' => 85, 'eCName' => 86, 'eCRelationship' => 87, 'eCPhone' => 88, 'eCAddress' => 89, 'eCCity' => 90, 'eCState' => 91, 'eCZip' => 92, 'guardRelationship' => 93, 'guardName' => 94, 'guardAddress' => 95, 'guardCity' => 96, 'guardState' => 97, 'guardZip' => 98, 'guardHomePhone' => 99, 'guardMobilePhone' => 100, 'guardEmail' => 101, 'guardFax' => 102, 'guardMethod' => 103, 'guardSponsor' => 104, 'guardLegalCust' => 105, 'guardPhysCust' => 106, 'guardEC' => 107, 'guardPG' => 108, 'guardDOB' => 109, 'guardSSN' => 110, 'guardJobTitle' => 111, 'guardEmployer' => 112, 'guardWorkPhone' => 113, 'guardWorkEmail' => 114, 'guardWorkFax' => 115, 'guardReligion' => 116, 'guardRelDesc' => 117, 'howHear' => 118, 'refSource' => 119, 'refReason' => 120, 'preAppFilePath' => 121, 'externalID' => 122, 'childName' => 123, 'monthlyBudget' => 124, 'servicesPrefered' => 125, 'insurancePhone' => 126, 'insuranceMemberID' => 127, 'insuranceGroupID' => 128, 'insurancePolicyID' => 129, 'inquiryReason' => 130, 'isEmergency' => 131, 'childReadingLevel' => 132, 'suicidal' => 133, 'pastSuicidalDesc' => 134, 'suicideAttemptDesc' => 135, 'selfHarmDesc' => 136, 'suicideDocNotes' => 137, 'historyViolence' => 138, 'legalDesc' => 139, 'arrestedDesc' => 140, 'probationDesc' => 141, 'courtOrderDesc' => 142, 'therapyDesc' => 143, 'diagnosisDesc' => 144, 'medDesc' => 145, 'mentalIllnessDesc' => 146, 'riskTimeline' => 147, 'schoolHelp' => 148, 'iEPOr504' => 149, 'areasRequiringHelp' => 150, 'isRunaway' => 151, 'runawayOutcome' => 152, 'alcoholOrMarijuana' => 153, 'experimentOrAbuse' => 154, 'drugHistory' => 155, 'relHistory' => 156, 'devianceHistory' => 157, 'internetHistory' => 158, 'healthIssues' => 159, 'allergyHistory' => 160, 'schoolOnTrack' => 161, 'expelHistory' => 162, 'arsonHistory' => 163, 'iQ' => 164, 'physicalLimits' => 165, 'awareOfTreatmentCosts' => 166, 'resourcePlan' => 167, 'termsApprovedDate' => 168, 'termsApprovedMethod' => 169, 'termsApprovedBy' => 170, 'isMentalHealth' => 171, 'isDD' => 172, ),
		BasePeer::TYPE_COLNAME => array (self::LEADID => 0, self::FIRSTNAME => 1, self::LASTNAME => 2, self::EMAILADDRESS => 3, self::HOMEPHONE => 4, self::WORKPHONE => 5, self::CELLPHONE => 6, self::SHIPPINGADDRESS1 => 7, self::SHIPPINGADDRESS2 => 8, self::SHIPPINGCITY => 9, self::SHIPPINGSTATE => 10, self::SHIPPINGZIP => 11, self::BILLADDRESS1 => 12, self::BILLADDRESS2 => 13, self::BILLCITY => 14, self::BILLSTATE => 15, self::BILLZIP => 16, self::CREATEDDATE => 17, self::IPADDRESS => 18, self::PUBLISHERID => 19, self::SUBID => 20, self::COMPANYID => 21, self::CLICKID => 22, self::LANDINGPAGEID => 23, self::PRODUCTID => 24, self::CAMPAIGNID => 25, self::HEALTH => 26, self::REFERCOMPANYID => 27, self::SHIPPINGCOUNTRY => 28, self::STATUS => 29, self::STATUSDATE => 30, self::COMPANYNAME => 31, self::CSUSERID => 32, self::CLOSEUSERID => 33, self::DISPOSITION => 34, self::INITIALDISPOSITION => 35, self::LASTMODIFIEDDATE => 36, self::PATIENTNAME => 37, self::PATIENTAGE => 38, self::PATIENTDOB => 39, self::PATIENTGENDER => 40, self::INSURANCEPROVIDER => 41, self::MEDICATIONS => 42, self::DIAGNOSIS => 43, self::BEHAVIORS => 44, self::PASTTREATMENTS => 45, self::TREATMENTRESPONSE => 46, self::PASTTRAUMA => 47, self::ISADOPTED => 48, self::GRADES => 49, self::ISDRUGUSE => 50, self::ISSEXUALLYACTIVE => 51, self::ISVIOLENT => 52, self::ISCOURTORDERED => 53, self::CRIMINALRECORD => 54, self::NEXTCOURTDATE => 55, self::LEADSOURCE => 56, self::FINANCIALSTATUS => 57, self::GOALACHIEVE => 58, self::DESIREDTREATMENT => 59, self::BOTHPARENTS => 60, self::KNOWCHILDRIGHT => 61, self::GENDERSPECIFIC => 62, self::CHRISTIANPROGRAM => 63, self::BESTCONTACT => 64, self::LEADPASSWORD => 65, self::PASSCODE => 66, self::PASSCODEDATE => 67, self::INSURANCETYPE => 68, self::WEBSITE => 69, self::ISBACKLINKED => 70, self::BACKLINKDATE => 71, self::SOURCEURL => 72, self::SOURCE800NUM => 73, self::SSN => 74, self::EXPECTTOENROLLDATE => 75, self::ETHINICITY => 76, self::HEIGHT => 77, self::WEIGHT => 78, self::EYECOLOR => 79, self::HAIRCOLOR => 80, self::SHOESIZE => 81, self::SHIRTSIZE => 82, self::WAISTSIZE => 83, self::SCHOOLGRADE => 84, self::RELIGION => 85, self::ECNAME => 86, self::ECRELATIONSHIP => 87, self::ECPHONE => 88, self::ECADDRESS => 89, self::ECCITY => 90, self::ECSTATE => 91, self::ECZIP => 92, self::GUARDRELATIONSHIP => 93, self::GUARDNAME => 94, self::GUARDADDRESS => 95, self::GUARDCITY => 96, self::GUARDSTATE => 97, self::GUARDZIP => 98, self::GUARDHOMEPHONE => 99, self::GUARDMOBILEPHONE => 100, self::GUARDEMAIL => 101, self::GUARDFAX => 102, self::GUARDMETHOD => 103, self::GUARDSPONSOR => 104, self::GUARDLEGALCUST => 105, self::GUARDPHYSCUST => 106, self::GUARDEC => 107, self::GUARDPG => 108, self::GUARDDOB => 109, self::GUARDSSN => 110, self::GUARDJOBTITLE => 111, self::GUARDEMPLOYER => 112, self::GUARDWORKPHONE => 113, self::GUARDWORKEMAIL => 114, self::GUARDWORKFAX => 115, self::GUARDRELIGION => 116, self::GUARDRELDESC => 117, self::HOWHEAR => 118, self::REFSOURCE => 119, self::REFREASON => 120, self::PREAPPFILEPATH => 121, self::EXTERNALID => 122, self::CHILDNAME => 123, self::MONTHLYBUDGET => 124, self::SERVICESPREFERED => 125, self::INSURANCEPHONE => 126, self::INSURANCEMEMBERID => 127, self::INSURANCEGROUPID => 128, self::INSURANCEPOLICYID => 129, self::INQUIRYREASON => 130, self::ISEMERGENCY => 131, self::CHILDREADINGLEVEL => 132, self::SUICIDAL => 133, self::PASTSUICIDALDESC => 134, self::SUICIDEATTEMPTDESC => 135, self::SELFHARMDESC => 136, self::SUICIDEDOCNOTES => 137, self::HISTORYVIOLENCE => 138, self::LEGALDESC => 139, self::ARRESTEDDESC => 140, self::PROBATIONDESC => 141, self::COURTORDERDESC => 142, self::THERAPYDESC => 143, self::DIAGNOSISDESC => 144, self::MEDDESC => 145, self::MENTALILLNESSDESC => 146, self::RISKTIMELINE => 147, self::SCHOOLHELP => 148, self::IEPOR504 => 149, self::AREASREQUIRINGHELP => 150, self::ISRUNAWAY => 151, self::RUNAWAYOUTCOME => 152, self::ALCOHOLORMARIJUANA => 153, self::EXPERIMENTORABUSE => 154, self::DRUGHISTORY => 155, self::RELHISTORY => 156, self::DEVIANCEHISTORY => 157, self::INTERNETHISTORY => 158, self::HEALTHISSUES => 159, self::ALLERGYHISTORY => 160, self::SCHOOLONTRACK => 161, self::EXPELHISTORY => 162, self::ARSONHISTORY => 163, self::IQ => 164, self::PHYSICALLIMITS => 165, self::AWAREOFTREATMENTCOSTS => 166, self::RESOURCEPLAN => 167, self::TERMSAPPROVEDDATE => 168, self::TERMSAPPROVEDMETHOD => 169, self::TERMSAPPROVEDBY => 170, self::ISMENTALHEALTH => 171, self::ISDD => 172, ),
		BasePeer::TYPE_RAW_COLNAME => array ('LEADID' => 0, 'FIRSTNAME' => 1, 'LASTNAME' => 2, 'EMAILADDRESS' => 3, 'HOMEPHONE' => 4, 'WORKPHONE' => 5, 'CELLPHONE' => 6, 'SHIPPINGADDRESS1' => 7, 'SHIPPINGADDRESS2' => 8, 'SHIPPINGCITY' => 9, 'SHIPPINGSTATE' => 10, 'SHIPPINGZIP' => 11, 'BILLADDRESS1' => 12, 'BILLADDRESS2' => 13, 'BILLCITY' => 14, 'BILLSTATE' => 15, 'BILLZIP' => 16, 'CREATEDDATE' => 17, 'IPADDRESS' => 18, 'PUBLISHERID' => 19, 'SUBID' => 20, 'COMPANYID' => 21, 'CLICKID' => 22, 'LANDINGPAGEID' => 23, 'PRODUCTID' => 24, 'CAMPAIGNID' => 25, 'HEALTH' => 26, 'REFERCOMPANYID' => 27, 'SHIPPINGCOUNTRY' => 28, 'STATUS' => 29, 'STATUSDATE' => 30, 'COMPANYNAME' => 31, 'CSUSERID' => 32, 'CLOSEUSERID' => 33, 'DISPOSITION' => 34, 'INITIALDISPOSITION' => 35, 'LASTMODIFIEDDATE' => 36, 'PATIENTNAME' => 37, 'PATIENTAGE' => 38, 'PATIENTDOB' => 39, 'PATIENTGENDER' => 40, 'INSURANCEPROVIDER' => 41, 'MEDICATIONS' => 42, 'DIAGNOSIS' => 43, 'BEHAVIORS' => 44, 'PASTTREATMENTS' => 45, 'TREATMENTRESPONSE' => 46, 'PASTTRAUMA' => 47, 'ISADOPTED' => 48, 'GRADES' => 49, 'ISDRUGUSE' => 50, 'ISSEXUALLYACTIVE' => 51, 'ISVIOLENT' => 52, 'ISCOURTORDERED' => 53, 'CRIMINALRECORD' => 54, 'NEXTCOURTDATE' => 55, 'LEADSOURCE' => 56, 'FINANCIALSTATUS' => 57, 'GOALACHIEVE' => 58, 'DESIREDTREATMENT' => 59, 'BOTHPARENTS' => 60, 'KNOWCHILDRIGHT' => 61, 'GENDERSPECIFIC' => 62, 'CHRISTIANPROGRAM' => 63, 'BESTCONTACT' => 64, 'LEADPASSWORD' => 65, 'PASSCODE' => 66, 'PASSCODEDATE' => 67, 'INSURANCETYPE' => 68, 'WEBSITE' => 69, 'ISBACKLINKED' => 70, 'BACKLINKDATE' => 71, 'SOURCEURL' => 72, 'SOURCE800NUM' => 73, 'SSN' => 74, 'EXPECTTOENROLLDATE' => 75, 'ETHINICITY' => 76, 'HEIGHT' => 77, 'WEIGHT' => 78, 'EYECOLOR' => 79, 'HAIRCOLOR' => 80, 'SHOESIZE' => 81, 'SHIRTSIZE' => 82, 'WAISTSIZE' => 83, 'SCHOOLGRADE' => 84, 'RELIGION' => 85, 'ECNAME' => 86, 'ECRELATIONSHIP' => 87, 'ECPHONE' => 88, 'ECADDRESS' => 89, 'ECCITY' => 90, 'ECSTATE' => 91, 'ECZIP' => 92, 'GUARDRELATIONSHIP' => 93, 'GUARDNAME' => 94, 'GUARDADDRESS' => 95, 'GUARDCITY' => 96, 'GUARDSTATE' => 97, 'GUARDZIP' => 98, 'GUARDHOMEPHONE' => 99, 'GUARDMOBILEPHONE' => 100, 'GUARDEMAIL' => 101, 'GUARDFAX' => 102, 'GUARDMETHOD' => 103, 'GUARDSPONSOR' => 104, 'GUARDLEGALCUST' => 105, 'GUARDPHYSCUST' => 106, 'GUARDEC' => 107, 'GUARDPG' => 108, 'GUARDDOB' => 109, 'GUARDSSN' => 110, 'GUARDJOBTITLE' => 111, 'GUARDEMPLOYER' => 112, 'GUARDWORKPHONE' => 113, 'GUARDWORKEMAIL' => 114, 'GUARDWORKFAX' => 115, 'GUARDRELIGION' => 116, 'GUARDRELDESC' => 117, 'HOWHEAR' => 118, 'REFSOURCE' => 119, 'REFREASON' => 120, 'PREAPPFILEPATH' => 121, 'EXTERNALID' => 122, 'CHILDNAME' => 123, 'MONTHLYBUDGET' => 124, 'SERVICESPREFERED' => 125, 'INSURANCEPHONE' => 126, 'INSURANCEMEMBERID' => 127, 'INSURANCEGROUPID' => 128, 'INSURANCEPOLICYID' => 129, 'INQUIRYREASON' => 130, 'ISEMERGENCY' => 131, 'CHILDREADINGLEVEL' => 132, 'SUICIDAL' => 133, 'PASTSUICIDALDESC' => 134, 'SUICIDEATTEMPTDESC' => 135, 'SELFHARMDESC' => 136, 'SUICIDEDOCNOTES' => 137, 'HISTORYVIOLENCE' => 138, 'LEGALDESC' => 139, 'ARRESTEDDESC' => 140, 'PROBATIONDESC' => 141, 'COURTORDERDESC' => 142, 'THERAPYDESC' => 143, 'DIAGNOSISDESC' => 144, 'MEDDESC' => 145, 'MENTALILLNESSDESC' => 146, 'RISKTIMELINE' => 147, 'SCHOOLHELP' => 148, 'IEPOR504' => 149, 'AREASREQUIRINGHELP' => 150, 'ISRUNAWAY' => 151, 'RUNAWAYOUTCOME' => 152, 'ALCOHOLORMARIJUANA' => 153, 'EXPERIMENTORABUSE' => 154, 'DRUGHISTORY' => 155, 'RELHISTORY' => 156, 'DEVIANCEHISTORY' => 157, 'INTERNETHISTORY' => 158, 'HEALTHISSUES' => 159, 'ALLERGYHISTORY' => 160, 'SCHOOLONTRACK' => 161, 'EXPELHISTORY' => 162, 'ARSONHISTORY' => 163, 'IQ' => 164, 'PHYSICALLIMITS' => 165, 'AWAREOFTREATMENTCOSTS' => 166, 'RESOURCEPLAN' => 167, 'TERMSAPPROVEDDATE' => 168, 'TERMSAPPROVEDMETHOD' => 169, 'TERMSAPPROVEDBY' => 170, 'ISMENTALHEALTH' => 171, 'ISDD' => 172, ),
		BasePeer::TYPE_FIELDNAME => array ('LeadID' => 0, 'FirstName' => 1, 'LastName' => 2, 'EmailAddress' => 3, 'HomePhone' => 4, 'WorkPhone' => 5, 'CellPhone' => 6, 'ShippingAddress1' => 7, 'ShippingAddress2' => 8, 'ShippingCity' => 9, 'ShippingState' => 10, 'ShippingZip' => 11, 'BillAddress1' => 12, 'BillAddress2' => 13, 'BillCity' => 14, 'BillState' => 15, 'BillZip' => 16, 'CreatedDate' => 17, 'IPAddress' => 18, 'PublisherID' => 19, 'SubID' => 20, 'CompanyID' => 21, 'ClickID' => 22, 'LandingPageID' => 23, 'ProductID' => 24, 'CampaignID' => 25, 'Health' => 26, 'ReferCompanyID' => 27, 'ShippingCountry' => 28, 'Status' => 29, 'StatusDate' => 30, 'CompanyName' => 31, 'CSUserID' => 32, 'CloseUserID' => 33, 'Disposition' => 34, 'InitialDisposition' => 35, 'LastModifiedDate' => 36, 'PatientName' => 37, 'PatientAge' => 38, 'PatientDOB' => 39, 'PatientGender' => 40, 'InsuranceProvider' => 41, 'Medications' => 42, 'Diagnosis' => 43, 'Behaviors' => 44, 'PastTreatments' => 45, 'TreatmentResponse' => 46, 'PastTrauma' => 47, 'IsAdopted' => 48, 'Grades' => 49, 'IsDrugUse' => 50, 'IsSexuallyActive' => 51, 'IsViolent' => 52, 'IsCourtOrdered' => 53, 'CriminalRecord' => 54, 'NextCourtDate' => 55, 'LeadSource' => 56, 'FinancialStatus' => 57, 'GoalAchieve' => 58, 'DesiredTreatment' => 59, 'BothParents' => 60, 'KnowChildRight' => 61, 'GenderSpecific' => 62, 'ChristianProgram' => 63, 'BestContact' => 64, 'LeadPassword' => 65, 'PassCode' => 66, 'PassCodeDate' => 67, 'InsuranceType' => 68, 'Website' => 69, 'IsBacklinked' => 70, 'BacklinkDate' => 71, 'SourceURL' => 72, 'Source800Num' => 73, 'SSN' => 74, 'ExpectToEnrollDate' => 75, 'Ethinicity' => 76, 'Height' => 77, 'Weight' => 78, 'EyeColor' => 79, 'HairColor' => 80, 'ShoeSize' => 81, 'ShirtSize' => 82, 'WaistSize' => 83, 'SchoolGrade' => 84, 'Religion' => 85, 'ECName' => 86, 'ECRelationship' => 87, 'ECPhone' => 88, 'ECAddress' => 89, 'ECCity' => 90, 'ECState' => 91, 'ECZip' => 92, 'GuardRelationship' => 93, 'GuardName' => 94, 'GuardAddress' => 95, 'GuardCity' => 96, 'GuardState' => 97, 'GuardZip' => 98, 'GuardHomePhone' => 99, 'GuardMobilePhone' => 100, 'GuardEmail' => 101, 'GuardFax' => 102, 'GuardMethod' => 103, 'GuardSponsor' => 104, 'GuardLegalCust' => 105, 'GuardPhysCust' => 106, 'GuardEC' => 107, 'GuardPG' => 108, 'GuardDOB' => 109, 'GuardSSN' => 110, 'GuardJobTitle' => 111, 'GuardEmployer' => 112, 'GuardWorkPhone' => 113, 'GuardWorkEmail' => 114, 'GuardWorkFax' => 115, 'GuardReligion' => 116, 'GuardRelDesc' => 117, 'HowHear' => 118, 'RefSource' => 119, 'RefReason' => 120, 'PreAppFilePath' => 121, 'ExternalID' => 122, 'ChildName' => 123, 'MonthlyBudget' => 124, 'ServicesPrefered' => 125, 'InsurancePhone' => 126, 'InsuranceMemberID' => 127, 'InsuranceGroupID' => 128, 'InsurancePolicyID' => 129, 'InquiryReason' => 130, 'IsEmergency' => 131, 'ChildReadingLevel' => 132, 'Suicidal' => 133, 'PastSuicidalDesc' => 134, 'SuicideAttemptDesc' => 135, 'SelfHarmDesc' => 136, 'SuicideDocNotes' => 137, 'HistoryViolence' => 138, 'LegalDesc' => 139, 'ArrestedDesc' => 140, 'ProbationDesc' => 141, 'CourtOrderDesc' => 142, 'TherapyDesc' => 143, 'DiagnosisDesc' => 144, 'MedDesc' => 145, 'MentalIllnessDesc' => 146, 'RiskTimeline' => 147, 'SchoolHelp' => 148, 'IEPOr504' => 149, 'AreasRequiringHelp' => 150, 'IsRunaway' => 151, 'RunawayOutcome' => 152, 'AlcoholOrMarijuana' => 153, 'ExperimentOrAbuse' => 154, 'DrugHistory' => 155, 'RelHistory' => 156, 'DevianceHistory' => 157, 'InternetHistory' => 158, 'HealthIssues' => 159, 'AllergyHistory' => 160, 'SchoolOnTrack' => 161, 'ExpelHistory' => 162, 'ArsonHistory' => 163, 'IQ' => 164, 'PhysicalLimits' => 165, 'AwareOfTreatmentCosts' => 166, 'ResourcePlan' => 167, 'TermsApprovedDate' => 168, 'TermsApprovedMethod' => 169, 'TermsApprovedBy' => 170, 'IsMentalHealth' => 171, 'IsDD' => 172, ),
		BasePeer::TYPE_NUM => array (0, 1, 2, 3, 4, 5, 6, 7, 8, 9, 10, 11, 12, 13, 14, 15, 16, 17, 18, 19, 20, 21, 22, 23, 24, 25, 26, 27, 28, 29, 30, 31, 32, 33, 34, 35, 36, 37, 38, 39, 40, 41, 42, 43, 44, 45, 46, 47, 48, 49, 50, 51, 52, 53, 54, 55, 56, 57, 58, 59, 60, 61, 62, 63, 64, 65, 66, 67, 68, 69, 70, 71, 72, 73, 74, 75, 76, 77, 78, 79, 80, 81, 82, 83, 84, 85, 86, 87, 88, 89, 90, 91, 92, 93, 94, 95, 96, 97, 98, 99, 100, 101, 102, 103, 104, 105, 106, 107, 108, 109, 110, 111, 112, 113, 114, 115, 116, 117, 118, 119, 120, 121, 122, 123, 124, 125, 126, 127, 128, 129, 130, 131, 132, 133, 134, 135, 136, 137, 138, 139, 140, 141, 142, 143, 144, 145, 146, 147, 148, 149, 150, 151, 152, 153, 154, 155, 156, 157, 158, 159, 160, 161, 162, 163, 164, 165, 166, 167, 168, 169, 170, 171, 172, )
	);

	/**
	 * Translates a fieldname to another type
	 *
	 * @param      string $name field name
	 * @param      string $fromType One of the class type constants BasePeer::TYPE_PHPNAME, BasePeer::TYPE_STUDLYPHPNAME
	 *                         BasePeer::TYPE_COLNAME, BasePeer::TYPE_FIELDNAME, BasePeer::TYPE_NUM
	 * @param      string $toType   One of the class type constants
	 * @return     string translated name of the field.
	 * @throws     PropelException - if the specified name could not be found in the fieldname mappings.
	 */
	static public function translateFieldName($name, $fromType, $toType)
	{
		$toNames = self::getFieldNames($toType);
		$key = isset(self::$fieldKeys[$fromType][$name]) ? self::$fieldKeys[$fromType][$name] : null;
		if ($key === null) {
			throw new PropelException("'$name' could not be found in the field names of type '$fromType'. These are: " . print_r(self::$fieldKeys[$fromType], true));
		}
		return $toNames[$key];
	}

	/**
	 * Returns an array of field names.
	 *
	 * @param      string $type The type of fieldnames to return:
	 *                      One of the class type constants BasePeer::TYPE_PHPNAME, BasePeer::TYPE_STUDLYPHPNAME
	 *                      BasePeer::TYPE_COLNAME, BasePeer::TYPE_FIELDNAME, BasePeer::TYPE_NUM
	 * @return     array A list of field names
	 */

	static public function getFieldNames($type = BasePeer::TYPE_PHPNAME)
	{
		if (!array_key_exists($type, self::$fieldNames)) {
			throw new PropelException('Method getFieldNames() expects the parameter $type to be one of the class constants BasePeer::TYPE_PHPNAME, BasePeer::TYPE_STUDLYPHPNAME, BasePeer::TYPE_COLNAME, BasePeer::TYPE_FIELDNAME, BasePeer::TYPE_NUM. ' . $type . ' was given.');
		}
		return self::$fieldNames[$type];
	}

	/**
	 * Convenience method which changes table.column to alias.column.
	 *
	 * Using this method you can maintain SQL abstraction while using column aliases.
	 * <code>
	 *		$c->addAlias("alias1", TablePeer::TABLE_NAME);
	 *		$c->addJoin(TablePeer::alias("alias1", TablePeer::PRIMARY_KEY_COLUMN), TablePeer::PRIMARY_KEY_COLUMN);
	 * </code>
	 * @param      string $alias The alias for the current table.
	 * @param      string $column The column name for current table. (i.e. TblleadsPeer::COLUMN_NAME).
	 * @return     string
	 */
	public static function alias($alias, $column)
	{
		return str_replace(TblleadsPeer::TABLE_NAME.'.', $alias.'.', $column);
	}

	/**
	 * Add all the columns needed to create a new object.
	 *
	 * Note: any columns that were marked with lazyLoad="true" in the
	 * XML schema will not be added to the select list and only loaded
	 * on demand.
	 *
	 * @param      Criteria $criteria object containing the columns to add.
	 * @param      string   $alias    optional table alias
	 * @throws     PropelException Any exceptions caught during processing will be
	 *		 rethrown wrapped into a PropelException.
	 */
	public static function addSelectColumns(Criteria $criteria, $alias = null)
	{
		if (null === $alias) {
			$criteria->addSelectColumn(TblleadsPeer::LEADID);
			$criteria->addSelectColumn(TblleadsPeer::FIRSTNAME);
			$criteria->addSelectColumn(TblleadsPeer::LASTNAME);
			$criteria->addSelectColumn(TblleadsPeer::EMAILADDRESS);
			$criteria->addSelectColumn(TblleadsPeer::HOMEPHONE);
			$criteria->addSelectColumn(TblleadsPeer::WORKPHONE);
			$criteria->addSelectColumn(TblleadsPeer::CELLPHONE);
			$criteria->addSelectColumn(TblleadsPeer::SHIPPINGADDRESS1);
			$criteria->addSelectColumn(TblleadsPeer::SHIPPINGADDRESS2);
			$criteria->addSelectColumn(TblleadsPeer::SHIPPINGCITY);
			$criteria->addSelectColumn(TblleadsPeer::SHIPPINGSTATE);
			$criteria->addSelectColumn(TblleadsPeer::SHIPPINGZIP);
			$criteria->addSelectColumn(TblleadsPeer::BILLADDRESS1);
			$criteria->addSelectColumn(TblleadsPeer::BILLADDRESS2);
			$criteria->addSelectColumn(TblleadsPeer::BILLCITY);
			$criteria->addSelectColumn(TblleadsPeer::BILLSTATE);
			$criteria->addSelectColumn(TblleadsPeer::BILLZIP);
			$criteria->addSelectColumn(TblleadsPeer::CREATEDDATE);
			$criteria->addSelectColumn(TblleadsPeer::IPADDRESS);
			$criteria->addSelectColumn(TblleadsPeer::PUBLISHERID);
			$criteria->addSelectColumn(TblleadsPeer::SUBID);
			$criteria->addSelectColumn(TblleadsPeer::COMPANYID);
			$criteria->addSelectColumn(TblleadsPeer::CLICKID);
			$criteria->addSelectColumn(TblleadsPeer::LANDINGPAGEID);
			$criteria->addSelectColumn(TblleadsPeer::PRODUCTID);
			$criteria->addSelectColumn(TblleadsPeer::CAMPAIGNID);
			$criteria->addSelectColumn(TblleadsPeer::HEALTH);
			$criteria->addSelectColumn(TblleadsPeer::REFERCOMPANYID);
			$criteria->addSelectColumn(TblleadsPeer::SHIPPINGCOUNTRY);
			$criteria->addSelectColumn(TblleadsPeer::STATUS);
			$criteria->addSelectColumn(TblleadsPeer::STATUSDATE);
			$criteria->addSelectColumn(TblleadsPeer::COMPANYNAME);
			$criteria->addSelectColumn(TblleadsPeer::CSUSERID);
			$criteria->addSelectColumn(TblleadsPeer::CLOSEUSERID);
			$criteria->addSelectColumn(TblleadsPeer::DISPOSITION);
			$criteria->addSelectColumn(TblleadsPeer::INITIALDISPOSITION);
			$criteria->addSelectColumn(TblleadsPeer::LASTMODIFIEDDATE);
			$criteria->addSelectColumn(TblleadsPeer::PATIENTNAME);
			$criteria->addSelectColumn(TblleadsPeer::PATIENTAGE);
			$criteria->addSelectColumn(TblleadsPeer::PATIENTDOB);
			$criteria->addSelectColumn(TblleadsPeer::PATIENTGENDER);
			$criteria->addSelectColumn(TblleadsPeer::INSURANCEPROVIDER);
			$criteria->addSelectColumn(TblleadsPeer::MEDICATIONS);
			$criteria->addSelectColumn(TblleadsPeer::DIAGNOSIS);
			$criteria->addSelectColumn(TblleadsPeer::BEHAVIORS);
			$criteria->addSelectColumn(TblleadsPeer::PASTTREATMENTS);
			$criteria->addSelectColumn(TblleadsPeer::TREATMENTRESPONSE);
			$criteria->addSelectColumn(TblleadsPeer::PASTTRAUMA);
			$criteria->addSelectColumn(TblleadsPeer::ISADOPTED);
			$criteria->addSelectColumn(TblleadsPeer::GRADES);
			$criteria->addSelectColumn(TblleadsPeer::ISDRUGUSE);
			$criteria->addSelectColumn(TblleadsPeer::ISSEXUALLYACTIVE);
			$criteria->addSelectColumn(TblleadsPeer::ISVIOLENT);
			$criteria->addSelectColumn(TblleadsPeer::ISCOURTORDERED);
			$criteria->addSelectColumn(TblleadsPeer::CRIMINALRECORD);
			$criteria->addSelectColumn(TblleadsPeer::NEXTCOURTDATE);
			$criteria->addSelectColumn(TblleadsPeer::LEADSOURCE);
			$criteria->addSelectColumn(TblleadsPeer::FINANCIALSTATUS);
			$criteria->addSelectColumn(TblleadsPeer::GOALACHIEVE);
			$criteria->addSelectColumn(TblleadsPeer::DESIREDTREATMENT);
			$criteria->addSelectColumn(TblleadsPeer::BOTHPARENTS);
			$criteria->addSelectColumn(TblleadsPeer::KNOWCHILDRIGHT);
			$criteria->addSelectColumn(TblleadsPeer::GENDERSPECIFIC);
			$criteria->addSelectColumn(TblleadsPeer::CHRISTIANPROGRAM);
			$criteria->addSelectColumn(TblleadsPeer::BESTCONTACT);
			$criteria->addSelectColumn(TblleadsPeer::LEADPASSWORD);
			$criteria->addSelectColumn(TblleadsPeer::PASSCODE);
			$criteria->addSelectColumn(TblleadsPeer::PASSCODEDATE);
			$criteria->addSelectColumn(TblleadsPeer::INSURANCETYPE);
			$criteria->addSelectColumn(TblleadsPeer::WEBSITE);
			$criteria->addSelectColumn(TblleadsPeer::ISBACKLINKED);
			$criteria->addSelectColumn(TblleadsPeer::BACKLINKDATE);
			$criteria->addSelectColumn(TblleadsPeer::SOURCEURL);
			$criteria->addSelectColumn(TblleadsPeer::SOURCE800NUM);
			$criteria->addSelectColumn(TblleadsPeer::SSN);
			$criteria->addSelectColumn(TblleadsPeer::EXPECTTOENROLLDATE);
			$criteria->addSelectColumn(TblleadsPeer::ETHINICITY);
			$criteria->addSelectColumn(TblleadsPeer::HEIGHT);
			$criteria->addSelectColumn(TblleadsPeer::WEIGHT);
			$criteria->addSelectColumn(TblleadsPeer::EYECOLOR);
			$criteria->addSelectColumn(TblleadsPeer::HAIRCOLOR);
			$criteria->addSelectColumn(TblleadsPeer::SHOESIZE);
			$criteria->addSelectColumn(TblleadsPeer::SHIRTSIZE);
			$criteria->addSelectColumn(TblleadsPeer::WAISTSIZE);
			$criteria->addSelectColumn(TblleadsPeer::SCHOOLGRADE);
			$criteria->addSelectColumn(TblleadsPeer::RELIGION);
			$criteria->addSelectColumn(TblleadsPeer::ECNAME);
			$criteria->addSelectColumn(TblleadsPeer::ECRELATIONSHIP);
			$criteria->addSelectColumn(TblleadsPeer::ECPHONE);
			$criteria->addSelectColumn(TblleadsPeer::ECADDRESS);
			$criteria->addSelectColumn(TblleadsPeer::ECCITY);
			$criteria->addSelectColumn(TblleadsPeer::ECSTATE);
			$criteria->addSelectColumn(TblleadsPeer::ECZIP);
			$criteria->addSelectColumn(TblleadsPeer::GUARDRELATIONSHIP);
			$criteria->addSelectColumn(TblleadsPeer::GUARDNAME);
			$criteria->addSelectColumn(TblleadsPeer::GUARDADDRESS);
			$criteria->addSelectColumn(TblleadsPeer::GUARDCITY);
			$criteria->addSelectColumn(TblleadsPeer::GUARDSTATE);
			$criteria->addSelectColumn(TblleadsPeer::GUARDZIP);
			$criteria->addSelectColumn(TblleadsPeer::GUARDHOMEPHONE);
			$criteria->addSelectColumn(TblleadsPeer::GUARDMOBILEPHONE);
			$criteria->addSelectColumn(TblleadsPeer::GUARDEMAIL);
			$criteria->addSelectColumn(TblleadsPeer::GUARDFAX);
			$criteria->addSelectColumn(TblleadsPeer::GUARDMETHOD);
			$criteria->addSelectColumn(TblleadsPeer::GUARDSPONSOR);
			$criteria->addSelectColumn(TblleadsPeer::GUARDLEGALCUST);
			$criteria->addSelectColumn(TblleadsPeer::GUARDPHYSCUST);
			$criteria->addSelectColumn(TblleadsPeer::GUARDEC);
			$criteria->addSelectColumn(TblleadsPeer::GUARDPG);
			$criteria->addSelectColumn(TblleadsPeer::GUARDDOB);
			$criteria->addSelectColumn(TblleadsPeer::GUARDSSN);
			$criteria->addSelectColumn(TblleadsPeer::GUARDJOBTITLE);
			$criteria->addSelectColumn(TblleadsPeer::GUARDEMPLOYER);
			$criteria->addSelectColumn(TblleadsPeer::GUARDWORKPHONE);
			$criteria->addSelectColumn(TblleadsPeer::GUARDWORKEMAIL);
			$criteria->addSelectColumn(TblleadsPeer::GUARDWORKFAX);
			$criteria->addSelectColumn(TblleadsPeer::GUARDRELIGION);
			$criteria->addSelectColumn(TblleadsPeer::GUARDRELDESC);
			$criteria->addSelectColumn(TblleadsPeer::HOWHEAR);
			$criteria->addSelectColumn(TblleadsPeer::REFSOURCE);
			$criteria->addSelectColumn(TblleadsPeer::REFREASON);
			$criteria->addSelectColumn(TblleadsPeer::PREAPPFILEPATH);
			$criteria->addSelectColumn(TblleadsPeer::EXTERNALID);
			$criteria->addSelectColumn(TblleadsPeer::CHILDNAME);
			$criteria->addSelectColumn(TblleadsPeer::MONTHLYBUDGET);
			$criteria->addSelectColumn(TblleadsPeer::SERVICESPREFERED);
			$criteria->addSelectColumn(TblleadsPeer::INSURANCEPHONE);
			$criteria->addSelectColumn(TblleadsPeer::INSURANCEMEMBERID);
			$criteria->addSelectColumn(TblleadsPeer::INSURANCEGROUPID);
			$criteria->addSelectColumn(TblleadsPeer::INSURANCEPOLICYID);
			$criteria->addSelectColumn(TblleadsPeer::INQUIRYREASON);
			$criteria->addSelectColumn(TblleadsPeer::ISEMERGENCY);
			$criteria->addSelectColumn(TblleadsPeer::CHILDREADINGLEVEL);
			$criteria->addSelectColumn(TblleadsPeer::SUICIDAL);
			$criteria->addSelectColumn(TblleadsPeer::PASTSUICIDALDESC);
			$criteria->addSelectColumn(TblleadsPeer::SUICIDEATTEMPTDESC);
			$criteria->addSelectColumn(TblleadsPeer::SELFHARMDESC);
			$criteria->addSelectColumn(TblleadsPeer::SUICIDEDOCNOTES);
			$criteria->addSelectColumn(TblleadsPeer::HISTORYVIOLENCE);
			$criteria->addSelectColumn(TblleadsPeer::LEGALDESC);
			$criteria->addSelectColumn(TblleadsPeer::ARRESTEDDESC);
			$criteria->addSelectColumn(TblleadsPeer::PROBATIONDESC);
			$criteria->addSelectColumn(TblleadsPeer::COURTORDERDESC);
			$criteria->addSelectColumn(TblleadsPeer::THERAPYDESC);
			$criteria->addSelectColumn(TblleadsPeer::DIAGNOSISDESC);
			$criteria->addSelectColumn(TblleadsPeer::MEDDESC);
			$criteria->addSelectColumn(TblleadsPeer::MENTALILLNESSDESC);
			$criteria->addSelectColumn(TblleadsPeer::RISKTIMELINE);
			$criteria->addSelectColumn(TblleadsPeer::SCHOOLHELP);
			$criteria->addSelectColumn(TblleadsPeer::IEPOR504);
			$criteria->addSelectColumn(TblleadsPeer::AREASREQUIRINGHELP);
			$criteria->addSelectColumn(TblleadsPeer::ISRUNAWAY);
			$criteria->addSelectColumn(TblleadsPeer::RUNAWAYOUTCOME);
			$criteria->addSelectColumn(TblleadsPeer::ALCOHOLORMARIJUANA);
			$criteria->addSelectColumn(TblleadsPeer::EXPERIMENTORABUSE);
			$criteria->addSelectColumn(TblleadsPeer::DRUGHISTORY);
			$criteria->addSelectColumn(TblleadsPeer::RELHISTORY);
			$criteria->addSelectColumn(TblleadsPeer::DEVIANCEHISTORY);
			$criteria->addSelectColumn(TblleadsPeer::INTERNETHISTORY);
			$criteria->addSelectColumn(TblleadsPeer::HEALTHISSUES);
			$criteria->addSelectColumn(TblleadsPeer::ALLERGYHISTORY);
			$criteria->addSelectColumn(TblleadsPeer::SCHOOLONTRACK);
			$criteria->addSelectColumn(TblleadsPeer::EXPELHISTORY);
			$criteria->addSelectColumn(TblleadsPeer::ARSONHISTORY);
			$criteria->addSelectColumn(TblleadsPeer::IQ);
			$criteria->addSelectColumn(TblleadsPeer::PHYSICALLIMITS);
			$criteria->addSelectColumn(TblleadsPeer::AWAREOFTREATMENTCOSTS);
			$criteria->addSelectColumn(TblleadsPeer::RESOURCEPLAN);
			$criteria->addSelectColumn(TblleadsPeer::TERMSAPPROVEDDATE);
			$criteria->addSelectColumn(TblleadsPeer::TERMSAPPROVEDMETHOD);
			$criteria->addSelectColumn(TblleadsPeer::TERMSAPPROVEDBY);
			$criteria->addSelectColumn(TblleadsPeer::ISMENTALHEALTH);
			$criteria->addSelectColumn(TblleadsPeer::ISDD);
		} else {
			$criteria->addSelectColumn($alias . '.LEADID');
			$criteria->addSelectColumn($alias . '.FIRSTNAME');
			$criteria->addSelectColumn($alias . '.LASTNAME');
			$criteria->addSelectColumn($alias . '.EMAILADDRESS');
			$criteria->addSelectColumn($alias . '.HOMEPHONE');
			$criteria->addSelectColumn($alias . '.WORKPHONE');
			$criteria->addSelectColumn($alias . '.CELLPHONE');
			$criteria->addSelectColumn($alias . '.SHIPPINGADDRESS1');
			$criteria->addSelectColumn($alias . '.SHIPPINGADDRESS2');
			$criteria->addSelectColumn($alias . '.SHIPPINGCITY');
			$criteria->addSelectColumn($alias . '.SHIPPINGSTATE');
			$criteria->addSelectColumn($alias . '.SHIPPINGZIP');
			$criteria->addSelectColumn($alias . '.BILLADDRESS1');
			$criteria->addSelectColumn($alias . '.BILLADDRESS2');
			$criteria->addSelectColumn($alias . '.BILLCITY');
			$criteria->addSelectColumn($alias . '.BILLSTATE');
			$criteria->addSelectColumn($alias . '.BILLZIP');
			$criteria->addSelectColumn($alias . '.CREATEDDATE');
			$criteria->addSelectColumn($alias . '.IPADDRESS');
			$criteria->addSelectColumn($alias . '.PUBLISHERID');
			$criteria->addSelectColumn($alias . '.SUBID');
			$criteria->addSelectColumn($alias . '.COMPANYID');
			$criteria->addSelectColumn($alias . '.CLICKID');
			$criteria->addSelectColumn($alias . '.LANDINGPAGEID');
			$criteria->addSelectColumn($alias . '.PRODUCTID');
			$criteria->addSelectColumn($alias . '.CAMPAIGNID');
			$criteria->addSelectColumn($alias . '.HEALTH');
			$criteria->addSelectColumn($alias . '.REFERCOMPANYID');
			$criteria->addSelectColumn($alias . '.SHIPPINGCOUNTRY');
			$criteria->addSelectColumn($alias . '.STATUS');
			$criteria->addSelectColumn($alias . '.STATUSDATE');
			$criteria->addSelectColumn($alias . '.COMPANYNAME');
			$criteria->addSelectColumn($alias . '.CSUSERID');
			$criteria->addSelectColumn($alias . '.CLOSEUSERID');
			$criteria->addSelectColumn($alias . '.DISPOSITION');
			$criteria->addSelectColumn($alias . '.INITIALDISPOSITION');
			$criteria->addSelectColumn($alias . '.LASTMODIFIEDDATE');
			$criteria->addSelectColumn($alias . '.PATIENTNAME');
			$criteria->addSelectColumn($alias . '.PATIENTAGE');
			$criteria->addSelectColumn($alias . '.PATIENTDOB');
			$criteria->addSelectColumn($alias . '.PATIENTGENDER');
			$criteria->addSelectColumn($alias . '.INSURANCEPROVIDER');
			$criteria->addSelectColumn($alias . '.MEDICATIONS');
			$criteria->addSelectColumn($alias . '.DIAGNOSIS');
			$criteria->addSelectColumn($alias . '.BEHAVIORS');
			$criteria->addSelectColumn($alias . '.PASTTREATMENTS');
			$criteria->addSelectColumn($alias . '.TREATMENTRESPONSE');
			$criteria->addSelectColumn($alias . '.PASTTRAUMA');
			$criteria->addSelectColumn($alias . '.ISADOPTED');
			$criteria->addSelectColumn($alias . '.GRADES');
			$criteria->addSelectColumn($alias . '.ISDRUGUSE');
			$criteria->addSelectColumn($alias . '.ISSEXUALLYACTIVE');
			$criteria->addSelectColumn($alias . '.ISVIOLENT');
			$criteria->addSelectColumn($alias . '.ISCOURTORDERED');
			$criteria->addSelectColumn($alias . '.CRIMINALRECORD');
			$criteria->addSelectColumn($alias . '.NEXTCOURTDATE');
			$criteria->addSelectColumn($alias . '.LEADSOURCE');
			$criteria->addSelectColumn($alias . '.FINANCIALSTATUS');
			$criteria->addSelectColumn($alias . '.GOALACHIEVE');
			$criteria->addSelectColumn($alias . '.DESIREDTREATMENT');
			$criteria->addSelectColumn($alias . '.BOTHPARENTS');
			$criteria->addSelectColumn($alias . '.KNOWCHILDRIGHT');
			$criteria->addSelectColumn($alias . '.GENDERSPECIFIC');
			$criteria->addSelectColumn($alias . '.CHRISTIANPROGRAM');
			$criteria->addSelectColumn($alias . '.BESTCONTACT');
			$criteria->addSelectColumn($alias . '.LEADPASSWORD');
			$criteria->addSelectColumn($alias . '.PASSCODE');
			$criteria->addSelectColumn($alias . '.PASSCODEDATE');
			$criteria->addSelectColumn($alias . '.INSURANCETYPE');
			$criteria->addSelectColumn($alias . '.WEBSITE');
			$criteria->addSelectColumn($alias . '.ISBACKLINKED');
			$criteria->addSelectColumn($alias . '.BACKLINKDATE');
			$criteria->addSelectColumn($alias . '.SOURCEURL');
			$criteria->addSelectColumn($alias . '.SOURCE800NUM');
			$criteria->addSelectColumn($alias . '.SSN');
			$criteria->addSelectColumn($alias . '.EXPECTTOENROLLDATE');
			$criteria->addSelectColumn($alias . '.ETHINICITY');
			$criteria->addSelectColumn($alias . '.HEIGHT');
			$criteria->addSelectColumn($alias . '.WEIGHT');
			$criteria->addSelectColumn($alias . '.EYECOLOR');
			$criteria->addSelectColumn($alias . '.HAIRCOLOR');
			$criteria->addSelectColumn($alias . '.SHOESIZE');
			$criteria->addSelectColumn($alias . '.SHIRTSIZE');
			$criteria->addSelectColumn($alias . '.WAISTSIZE');
			$criteria->addSelectColumn($alias . '.SCHOOLGRADE');
			$criteria->addSelectColumn($alias . '.RELIGION');
			$criteria->addSelectColumn($alias . '.ECNAME');
			$criteria->addSelectColumn($alias . '.ECRELATIONSHIP');
			$criteria->addSelectColumn($alias . '.ECPHONE');
			$criteria->addSelectColumn($alias . '.ECADDRESS');
			$criteria->addSelectColumn($alias . '.ECCITY');
			$criteria->addSelectColumn($alias . '.ECSTATE');
			$criteria->addSelectColumn($alias . '.ECZIP');
			$criteria->addSelectColumn($alias . '.GUARDRELATIONSHIP');
			$criteria->addSelectColumn($alias . '.GUARDNAME');
			$criteria->addSelectColumn($alias . '.GUARDADDRESS');
			$criteria->addSelectColumn($alias . '.GUARDCITY');
			$criteria->addSelectColumn($alias . '.GUARDSTATE');
			$criteria->addSelectColumn($alias . '.GUARDZIP');
			$criteria->addSelectColumn($alias . '.GUARDHOMEPHONE');
			$criteria->addSelectColumn($alias . '.GUARDMOBILEPHONE');
			$criteria->addSelectColumn($alias . '.GUARDEMAIL');
			$criteria->addSelectColumn($alias . '.GUARDFAX');
			$criteria->addSelectColumn($alias . '.GUARDMETHOD');
			$criteria->addSelectColumn($alias . '.GUARDSPONSOR');
			$criteria->addSelectColumn($alias . '.GUARDLEGALCUST');
			$criteria->addSelectColumn($alias . '.GUARDPHYSCUST');
			$criteria->addSelectColumn($alias . '.GUARDEC');
			$criteria->addSelectColumn($alias . '.GUARDPG');
			$criteria->addSelectColumn($alias . '.GUARDDOB');
			$criteria->addSelectColumn($alias . '.GUARDSSN');
			$criteria->addSelectColumn($alias . '.GUARDJOBTITLE');
			$criteria->addSelectColumn($alias . '.GUARDEMPLOYER');
			$criteria->addSelectColumn($alias . '.GUARDWORKPHONE');
			$criteria->addSelectColumn($alias . '.GUARDWORKEMAIL');
			$criteria->addSelectColumn($alias . '.GUARDWORKFAX');
			$criteria->addSelectColumn($alias . '.GUARDRELIGION');
			$criteria->addSelectColumn($alias . '.GUARDRELDESC');
			$criteria->addSelectColumn($alias . '.HOWHEAR');
			$criteria->addSelectColumn($alias . '.REFSOURCE');
			$criteria->addSelectColumn($alias . '.REFREASON');
			$criteria->addSelectColumn($alias . '.PREAPPFILEPATH');
			$criteria->addSelectColumn($alias . '.EXTERNALID');
			$criteria->addSelectColumn($alias . '.CHILDNAME');
			$criteria->addSelectColumn($alias . '.MONTHLYBUDGET');
			$criteria->addSelectColumn($alias . '.SERVICESPREFERED');
			$criteria->addSelectColumn($alias . '.INSURANCEPHONE');
			$criteria->addSelectColumn($alias . '.INSURANCEMEMBERID');
			$criteria->addSelectColumn($alias . '.INSURANCEGROUPID');
			$criteria->addSelectColumn($alias . '.INSURANCEPOLICYID');
			$criteria->addSelectColumn($alias . '.INQUIRYREASON');
			$criteria->addSelectColumn($alias . '.ISEMERGENCY');
			$criteria->addSelectColumn($alias . '.CHILDREADINGLEVEL');
			$criteria->addSelectColumn($alias . '.SUICIDAL');
			$criteria->addSelectColumn($alias . '.PASTSUICIDALDESC');
			$criteria->addSelectColumn($alias . '.SUICIDEATTEMPTDESC');
			$criteria->addSelectColumn($alias . '.SELFHARMDESC');
			$criteria->addSelectColumn($alias . '.SUICIDEDOCNOTES');
			$criteria->addSelectColumn($alias . '.HISTORYVIOLENCE');
			$criteria->addSelectColumn($alias . '.LEGALDESC');
			$criteria->addSelectColumn($alias . '.ARRESTEDDESC');
			$criteria->addSelectColumn($alias . '.PROBATIONDESC');
			$criteria->addSelectColumn($alias . '.COURTORDERDESC');
			$criteria->addSelectColumn($alias . '.THERAPYDESC');
			$criteria->addSelectColumn($alias . '.DIAGNOSISDESC');
			$criteria->addSelectColumn($alias . '.MEDDESC');
			$criteria->addSelectColumn($alias . '.MENTALILLNESSDESC');
			$criteria->addSelectColumn($alias . '.RISKTIMELINE');
			$criteria->addSelectColumn($alias . '.SCHOOLHELP');
			$criteria->addSelectColumn($alias . '.IEPOR504');
			$criteria->addSelectColumn($alias . '.AREASREQUIRINGHELP');
			$criteria->addSelectColumn($alias . '.ISRUNAWAY');
			$criteria->addSelectColumn($alias . '.RUNAWAYOUTCOME');
			$criteria->addSelectColumn($alias . '.ALCOHOLORMARIJUANA');
			$criteria->addSelectColumn($alias . '.EXPERIMENTORABUSE');
			$criteria->addSelectColumn($alias . '.DRUGHISTORY');
			$criteria->addSelectColumn($alias . '.RELHISTORY');
			$criteria->addSelectColumn($alias . '.DEVIANCEHISTORY');
			$criteria->addSelectColumn($alias . '.INTERNETHISTORY');
			$criteria->addSelectColumn($alias . '.HEALTHISSUES');
			$criteria->addSelectColumn($alias . '.ALLERGYHISTORY');
			$criteria->addSelectColumn($alias . '.SCHOOLONTRACK');
			$criteria->addSelectColumn($alias . '.EXPELHISTORY');
			$criteria->addSelectColumn($alias . '.ARSONHISTORY');
			$criteria->addSelectColumn($alias . '.IQ');
			$criteria->addSelectColumn($alias . '.PHYSICALLIMITS');
			$criteria->addSelectColumn($alias . '.AWAREOFTREATMENTCOSTS');
			$criteria->addSelectColumn($alias . '.RESOURCEPLAN');
			$criteria->addSelectColumn($alias . '.TERMSAPPROVEDDATE');
			$criteria->addSelectColumn($alias . '.TERMSAPPROVEDMETHOD');
			$criteria->addSelectColumn($alias . '.TERMSAPPROVEDBY');
			$criteria->addSelectColumn($alias . '.ISMENTALHEALTH');
			$criteria->addSelectColumn($alias . '.ISDD');
		}
	}

	/**
	 * Returns the number of rows matching criteria.
	 *
	 * @param      Criteria $criteria
	 * @param      boolean $distinct Whether to select only distinct columns; deprecated: use Criteria->setDistinct() instead.
	 * @param      PropelPDO $con
	 * @return     int Number of matching rows.
	 */
	public static function doCount(Criteria $criteria, $distinct = false, PropelPDO $con = null)
	{
		// we may modify criteria, so copy it first
		$criteria = clone $criteria;

		// We need to set the primary table name, since in the case that there are no WHERE columns
		// it will be impossible for the BasePeer::createSelectSql() method to determine which
		// tables go into the FROM clause.
		$criteria->setPrimaryTableName(TblleadsPeer::TABLE_NAME);

		if ($distinct && !in_array(Criteria::DISTINCT, $criteria->getSelectModifiers())) {
			$criteria->setDistinct();
		}

		if (!$criteria->hasSelectClause()) {
			TblleadsPeer::addSelectColumns($criteria);
		}

		$criteria->clearOrderByColumns(); // ORDER BY won't ever affect the count
		$criteria->setDbName(self::DATABASE_NAME); // Set the correct dbName

		if ($con === null) {
			$con = Propel::getConnection(TblleadsPeer::DATABASE_NAME, Propel::CONNECTION_READ);
		}
		// BasePeer returns a PDOStatement
		$stmt = BasePeer::doCount($criteria, $con);

		if ($row = $stmt->fetch(PDO::FETCH_NUM)) {
			$count = (int) $row[0];
		} else {
			$count = 0; // no rows returned; we infer that means 0 matches.
		}
		$stmt->closeCursor();
		return $count;
	}
	/**
	 * Method to select one object from the DB.
	 *
	 * @param      Criteria $criteria object used to create the SELECT statement.
	 * @param      PropelPDO $con
	 * @return     Tblleads
	 * @throws     PropelException Any exceptions caught during processing will be
	 *		 rethrown wrapped into a PropelException.
	 */
	public static function doSelectOne(Criteria $criteria, PropelPDO $con = null)
	{
		$critcopy = clone $criteria;
		$critcopy->setLimit(1);
		$objects = TblleadsPeer::doSelect($critcopy, $con);
		if ($objects) {
			return $objects[0];
		}
		return null;
	}
	/**
	 * Method to do selects.
	 *
	 * @param      Criteria $criteria The Criteria object used to build the SELECT statement.
	 * @param      PropelPDO $con
	 * @return     array Array of selected Objects
	 * @throws     PropelException Any exceptions caught during processing will be
	 *		 rethrown wrapped into a PropelException.
	 */
	public static function doSelect(Criteria $criteria, PropelPDO $con = null)
	{
		return TblleadsPeer::populateObjects(TblleadsPeer::doSelectStmt($criteria, $con));
	}
	/**
	 * Prepares the Criteria object and uses the parent doSelect() method to execute a PDOStatement.
	 *
	 * Use this method directly if you want to work with an executed statement durirectly (for example
	 * to perform your own object hydration).
	 *
	 * @param      Criteria $criteria The Criteria object used to build the SELECT statement.
	 * @param      PropelPDO $con The connection to use
	 * @throws     PropelException Any exceptions caught during processing will be
	 *		 rethrown wrapped into a PropelException.
	 * @return     PDOStatement The executed PDOStatement object.
	 * @see        BasePeer::doSelect()
	 */
	public static function doSelectStmt(Criteria $criteria, PropelPDO $con = null)
	{
		if ($con === null) {
			$con = Propel::getConnection(TblleadsPeer::DATABASE_NAME, Propel::CONNECTION_READ);
		}

		if (!$criteria->hasSelectClause()) {
			$criteria = clone $criteria;
			TblleadsPeer::addSelectColumns($criteria);
		}

		// Set the correct dbName
		$criteria->setDbName(self::DATABASE_NAME);

		// BasePeer returns a PDOStatement
		return BasePeer::doSelect($criteria, $con);
	}
	/**
	 * Adds an object to the instance pool.
	 *
	 * Propel keeps cached copies of objects in an instance pool when they are retrieved
	 * from the database.  In some cases -- especially when you override doSelect*()
	 * methods in your stub classes -- you may need to explicitly add objects
	 * to the cache in order to ensure that the same objects are always returned by doSelect*()
	 * and retrieveByPK*() calls.
	 *
	 * @param      Tblleads $value A Tblleads object.
	 * @param      string $key (optional) key to use for instance map (for performance boost if key was already calculated externally).
	 */
	public static function addInstanceToPool(Tblleads $obj, $key = null)
	{
		if (Propel::isInstancePoolingEnabled()) {
			if ($key === null) {
				$key = (string) $obj->getLeadID();
			} // if key === null
			self::$instances[$key] = $obj;
		}
	}

	/**
	 * Removes an object from the instance pool.
	 *
	 * Propel keeps cached copies of objects in an instance pool when they are retrieved
	 * from the database.  In some cases -- especially when you override doDelete
	 * methods in your stub classes -- you may need to explicitly remove objects
	 * from the cache in order to prevent returning objects that no longer exist.
	 *
	 * @param      mixed $value A Tblleads object or a primary key value.
	 */
	public static function removeInstanceFromPool($value)
	{
		if (Propel::isInstancePoolingEnabled() && $value !== null) {
			if (is_object($value) && $value instanceof Tblleads) {
				$key = (string) $value->getLeadID();
			} elseif (is_scalar($value)) {
				// assume we've been passed a primary key
				$key = (string) $value;
			} else {
				$e = new PropelException("Invalid value passed to removeInstanceFromPool().  Expected primary key or Tblleads object; got " . (is_object($value) ? get_class($value) . ' object.' : var_export($value,true)));
				throw $e;
			}

			unset(self::$instances[$key]);
		}
	} // removeInstanceFromPool()

	/**
	 * Retrieves a string version of the primary key from the DB resultset row that can be used to uniquely identify a row in this table.
	 *
	 * For tables with a single-column primary key, that simple pkey value will be returned.  For tables with
	 * a multi-column primary key, a serialize()d version of the primary key will be returned.
	 *
	 * @param      string $key The key (@see getPrimaryKeyHash()) for this instance.
	 * @return     Tblleads Found object or NULL if 1) no instance exists for specified key or 2) instance pooling has been disabled.
	 * @see        getPrimaryKeyHash()
	 */
	public static function getInstanceFromPool($key)
	{
		if (Propel::isInstancePoolingEnabled()) {
			if (isset(self::$instances[$key])) {
				return self::$instances[$key];
			}
		}
		return null; // just to be explicit
	}
	
	/**
	 * Clear the instance pool.
	 *
	 * @return     void
	 */
	public static function clearInstancePool()
	{
		self::$instances = array();
	}
	
	/**
	 * Method to invalidate the instance pool of all tables related to tblLeads
	 * by a foreign key with ON DELETE CASCADE
	 */
	public static function clearRelatedInstancePool()
	{
	}

	/**
	 * Retrieves a string version of the primary key from the DB resultset row that can be used to uniquely identify a row in this table.
	 *
	 * For tables with a single-column primary key, that simple pkey value will be returned.  For tables with
	 * a multi-column primary key, a serialize()d version of the primary key will be returned.
	 *
	 * @param      array $row PropelPDO resultset row.
	 * @param      int $startcol The 0-based offset for reading from the resultset row.
	 * @return     string A string version of PK or NULL if the components of primary key in result array are all null.
	 */
	public static function getPrimaryKeyHashFromRow($row, $startcol = 0)
	{
		// If the PK cannot be derived from the row, return NULL.
		if ($row[$startcol] === null) {
			return null;
		}
		return (string) $row[$startcol];
	}

	/**
	 * Retrieves the primary key from the DB resultset row 
	 * For tables with a single-column primary key, that simple pkey value will be returned.  For tables with
	 * a multi-column primary key, an array of the primary key columns will be returned.
	 *
	 * @param      array $row PropelPDO resultset row.
	 * @param      int $startcol The 0-based offset for reading from the resultset row.
	 * @return     mixed The primary key of the row
	 */
	public static function getPrimaryKeyFromRow($row, $startcol = 0)
	{
		return (int) $row[$startcol];
	}
	
	/**
	 * The returned array will contain objects of the default type or
	 * objects that inherit from the default.
	 *
	 * @throws     PropelException Any exceptions caught during processing will be
	 *		 rethrown wrapped into a PropelException.
	 */
	public static function populateObjects(PDOStatement $stmt)
	{
		$results = array();
	
		// set the class once to avoid overhead in the loop
		$cls = TblleadsPeer::getOMClass(false);
		// populate the object(s)
		while ($row = $stmt->fetch(PDO::FETCH_NUM)) {
			$key = TblleadsPeer::getPrimaryKeyHashFromRow($row, 0);
			if (null !== ($obj = TblleadsPeer::getInstanceFromPool($key))) {
				// We no longer rehydrate the object, since this can cause data loss.
				// See http://www.propelorm.org/ticket/509
				// $obj->hydrate($row, 0, true); // rehydrate
				$results[] = $obj;
			} else {
				$obj = new $cls();
				$obj->hydrate($row);
				$results[] = $obj;
				TblleadsPeer::addInstanceToPool($obj, $key);
			} // if key exists
		}
		$stmt->closeCursor();
		return $results;
	}
	/**
	 * Populates an object of the default type or an object that inherit from the default.
	 *
	 * @param      array $row PropelPDO resultset row.
	 * @param      int $startcol The 0-based offset for reading from the resultset row.
	 * @throws     PropelException Any exceptions caught during processing will be
	 *		 rethrown wrapped into a PropelException.
	 * @return     array (Tblleads object, last column rank)
	 */
	public static function populateObject($row, $startcol = 0)
	{
		$key = TblleadsPeer::getPrimaryKeyHashFromRow($row, $startcol);
		if (null !== ($obj = TblleadsPeer::getInstanceFromPool($key))) {
			// We no longer rehydrate the object, since this can cause data loss.
			// See http://www.propelorm.org/ticket/509
			// $obj->hydrate($row, $startcol, true); // rehydrate
			$col = $startcol + TblleadsPeer::NUM_COLUMNS;
		} else {
			$cls = TblleadsPeer::OM_CLASS;
			$obj = new $cls();
			$col = $obj->hydrate($row, $startcol);
			TblleadsPeer::addInstanceToPool($obj, $key);
		}
		return array($obj, $col);
	}
	/**
	 * Returns the TableMap related to this peer.
	 * This method is not needed for general use but a specific application could have a need.
	 * @return     TableMap
	 * @throws     PropelException Any exceptions caught during processing will be
	 *		 rethrown wrapped into a PropelException.
	 */
	public static function getTableMap()
	{
		return Propel::getDatabaseMap(self::DATABASE_NAME)->getTable(self::TABLE_NAME);
	}

	/**
	 * Add a TableMap instance to the database for this peer class.
	 */
	public static function buildTableMap()
	{
	  $dbMap = Propel::getDatabaseMap(BaseTblleadsPeer::DATABASE_NAME);
	  if (!$dbMap->hasTable(BaseTblleadsPeer::TABLE_NAME))
	  {
	    $dbMap->addTableObject(new TblleadsTableMap());
	  }
	}

	/**
	 * The class that the Peer will make instances of.
	 *
	 * If $withPrefix is true, the returned path
	 * uses a dot-path notation which is tranalted into a path
	 * relative to a location on the PHP include_path.
	 * (e.g. path.to.MyClass -> 'path/to/MyClass.php')
	 *
	 * @param      boolean $withPrefix Whether or not to return the path with the class name
	 * @return     string path.to.ClassName
	 */
	public static function getOMClass($withPrefix = true)
	{
		return $withPrefix ? TblleadsPeer::CLASS_DEFAULT : TblleadsPeer::OM_CLASS;
	}

	/**
	 * Method perform an INSERT on the database, given a Tblleads or Criteria object.
	 *
	 * @param      mixed $values Criteria or Tblleads object containing data that is used to create the INSERT statement.
	 * @param      PropelPDO $con the PropelPDO connection to use
	 * @return     mixed The new primary key.
	 * @throws     PropelException Any exceptions caught during processing will be
	 *		 rethrown wrapped into a PropelException.
	 */
	public static function doInsert($values, PropelPDO $con = null)
	{
		if ($con === null) {
			$con = Propel::getConnection(TblleadsPeer::DATABASE_NAME, Propel::CONNECTION_WRITE);
		}

		if ($values instanceof Criteria) {
			$criteria = clone $values; // rename for clarity
		} else {
			$criteria = $values->buildCriteria(); // build Criteria from Tblleads object
		}

		if ($criteria->containsKey(TblleadsPeer::LEADID) && $criteria->keyContainsValue(TblleadsPeer::LEADID) ) {
			throw new PropelException('Cannot insert a value for auto-increment primary key ('.TblleadsPeer::LEADID.')');
		}


		// Set the correct dbName
		$criteria->setDbName(self::DATABASE_NAME);

		try {
			// use transaction because $criteria could contain info
			// for more than one table (I guess, conceivably)
			$con->beginTransaction();
			$pk = BasePeer::doInsert($criteria, $con);
			$con->commit();
		} catch(PropelException $e) {
			$con->rollBack();
			throw $e;
		}

		return $pk;
	}

	/**
	 * Method perform an UPDATE on the database, given a Tblleads or Criteria object.
	 *
	 * @param      mixed $values Criteria or Tblleads object containing data that is used to create the UPDATE statement.
	 * @param      PropelPDO $con The connection to use (specify PropelPDO connection object to exert more control over transactions).
	 * @return     int The number of affected rows (if supported by underlying database driver).
	 * @throws     PropelException Any exceptions caught during processing will be
	 *		 rethrown wrapped into a PropelException.
	 */
	public static function doUpdate($values, PropelPDO $con = null)
	{
		if ($con === null) {
			$con = Propel::getConnection(TblleadsPeer::DATABASE_NAME, Propel::CONNECTION_WRITE);
		}

		$selectCriteria = new Criteria(self::DATABASE_NAME);

		if ($values instanceof Criteria) {
			$criteria = clone $values; // rename for clarity

			$comparison = $criteria->getComparison(TblleadsPeer::LEADID);
			$value = $criteria->remove(TblleadsPeer::LEADID);
			if ($value) {
				$selectCriteria->add(TblleadsPeer::LEADID, $value, $comparison);
			} else {
				$selectCriteria->setPrimaryTableName(TblleadsPeer::TABLE_NAME);
			}

		} else { // $values is Tblleads object
			$criteria = $values->buildCriteria(); // gets full criteria
			$selectCriteria = $values->buildPkeyCriteria(); // gets criteria w/ primary key(s)
		}

		// set the correct dbName
		$criteria->setDbName(self::DATABASE_NAME);

		return BasePeer::doUpdate($selectCriteria, $criteria, $con);
	}

	/**
	 * Method to DELETE all rows from the tblLeads table.
	 *
	 * @return     int The number of affected rows (if supported by underlying database driver).
	 */
	public static function doDeleteAll($con = null)
	{
		if ($con === null) {
			$con = Propel::getConnection(TblleadsPeer::DATABASE_NAME, Propel::CONNECTION_WRITE);
		}
		$affectedRows = 0; // initialize var to track total num of affected rows
		try {
			// use transaction because $criteria could contain info
			// for more than one table or we could emulating ON DELETE CASCADE, etc.
			$con->beginTransaction();
			$affectedRows += BasePeer::doDeleteAll(TblleadsPeer::TABLE_NAME, $con, TblleadsPeer::DATABASE_NAME);
			// Because this db requires some delete cascade/set null emulation, we have to
			// clear the cached instance *after* the emulation has happened (since
			// instances get re-added by the select statement contained therein).
			TblleadsPeer::clearInstancePool();
			TblleadsPeer::clearRelatedInstancePool();
			$con->commit();
			return $affectedRows;
		} catch (PropelException $e) {
			$con->rollBack();
			throw $e;
		}
	}

	/**
	 * Method perform a DELETE on the database, given a Tblleads or Criteria object OR a primary key value.
	 *
	 * @param      mixed $values Criteria or Tblleads object or primary key or array of primary keys
	 *              which is used to create the DELETE statement
	 * @param      PropelPDO $con the connection to use
	 * @return     int 	The number of affected rows (if supported by underlying database driver).  This includes CASCADE-related rows
	 *				if supported by native driver or if emulated using Propel.
	 * @throws     PropelException Any exceptions caught during processing will be
	 *		 rethrown wrapped into a PropelException.
	 */
	 public static function doDelete($values, PropelPDO $con = null)
	 {
		if ($con === null) {
			$con = Propel::getConnection(TblleadsPeer::DATABASE_NAME, Propel::CONNECTION_WRITE);
		}

		if ($values instanceof Criteria) {
			// invalidate the cache for all objects of this type, since we have no
			// way of knowing (without running a query) what objects should be invalidated
			// from the cache based on this Criteria.
			TblleadsPeer::clearInstancePool();
			// rename for clarity
			$criteria = clone $values;
		} elseif ($values instanceof Tblleads) { // it's a model object
			// invalidate the cache for this single object
			TblleadsPeer::removeInstanceFromPool($values);
			// create criteria based on pk values
			$criteria = $values->buildPkeyCriteria();
		} else { // it's a primary key, or an array of pks
			$criteria = new Criteria(self::DATABASE_NAME);
			$criteria->add(TblleadsPeer::LEADID, (array) $values, Criteria::IN);
			// invalidate the cache for this object(s)
			foreach ((array) $values as $singleval) {
				TblleadsPeer::removeInstanceFromPool($singleval);
			}
		}

		// Set the correct dbName
		$criteria->setDbName(self::DATABASE_NAME);

		$affectedRows = 0; // initialize var to track total num of affected rows

		try {
			// use transaction because $criteria could contain info
			// for more than one table or we could emulating ON DELETE CASCADE, etc.
			$con->beginTransaction();
			
			$affectedRows += BasePeer::doDelete($criteria, $con);
			TblleadsPeer::clearRelatedInstancePool();
			$con->commit();
			return $affectedRows;
		} catch (PropelException $e) {
			$con->rollBack();
			throw $e;
		}
	}

	/**
	 * Validates all modified columns of given Tblleads object.
	 * If parameter $columns is either a single column name or an array of column names
	 * than only those columns are validated.
	 *
	 * NOTICE: This does not apply to primary or foreign keys for now.
	 *
	 * @param      Tblleads $obj The object to validate.
	 * @param      mixed $cols Column name or array of column names.
	 *
	 * @return     mixed TRUE if all columns are valid or the error message of the first invalid column.
	 */
	public static function doValidate(Tblleads $obj, $cols = null)
	{
		$columns = array();

		if ($cols) {
			$dbMap = Propel::getDatabaseMap(TblleadsPeer::DATABASE_NAME);
			$tableMap = $dbMap->getTable(TblleadsPeer::TABLE_NAME);

			if (! is_array($cols)) {
				$cols = array($cols);
			}

			foreach ($cols as $colName) {
				if ($tableMap->containsColumn($colName)) {
					$get = 'get' . $tableMap->getColumn($colName)->getPhpName();
					$columns[$colName] = $obj->$get();
				}
			}
		} else {

		}

		return BasePeer::doValidate(TblleadsPeer::DATABASE_NAME, TblleadsPeer::TABLE_NAME, $columns);
	}

	/**
	 * Retrieve a single object by pkey.
	 *
	 * @param      int $pk the primary key.
	 * @param      PropelPDO $con the connection to use
	 * @return     Tblleads
	 */
	public static function retrieveByPK($pk, PropelPDO $con = null)
	{

		if (null !== ($obj = TblleadsPeer::getInstanceFromPool((string) $pk))) {
			return $obj;
		}

		if ($con === null) {
			$con = Propel::getConnection(TblleadsPeer::DATABASE_NAME, Propel::CONNECTION_READ);
		}

		$criteria = new Criteria(TblleadsPeer::DATABASE_NAME);
		$criteria->add(TblleadsPeer::LEADID, $pk);

		$v = TblleadsPeer::doSelect($criteria, $con);

		return !empty($v) > 0 ? $v[0] : null;
	}

	/**
	 * Retrieve multiple objects by pkey.
	 *
	 * @param      array $pks List of primary keys
	 * @param      PropelPDO $con the connection to use
	 * @throws     PropelException Any exceptions caught during processing will be
	 *		 rethrown wrapped into a PropelException.
	 */
	public static function retrieveByPKs($pks, PropelPDO $con = null)
	{
		if ($con === null) {
			$con = Propel::getConnection(TblleadsPeer::DATABASE_NAME, Propel::CONNECTION_READ);
		}

		$objs = null;
		if (empty($pks)) {
			$objs = array();
		} else {
			$criteria = new Criteria(TblleadsPeer::DATABASE_NAME);
			$criteria->add(TblleadsPeer::LEADID, $pks, Criteria::IN);
			$objs = TblleadsPeer::doSelect($criteria, $con);
		}
		return $objs;
	}

} // BaseTblleadsPeer

// This is the static code needed to register the TableMap for this table with the main Propel class.
//
BaseTblleadsPeer::buildTableMap();

