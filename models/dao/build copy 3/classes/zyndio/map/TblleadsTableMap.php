<?php



/**
 * This class defines the structure of the 'tblLeads' table.
 *
 *
 *
 * This map class is used by Propel to do runtime db structure discovery.
 * For example, the createSelectSql() method checks the type of a given column used in an
 * ORDER BY clause to know whether it needs to apply SQL to make the ORDER BY case-insensitive
 * (i.e. if it's a text column type).
 *
 * @package    propel.generator.zyndio.map
 */
class TblleadsTableMap extends TableMap {

	/**
	 * The (dot-path) name of this class
	 */
	const CLASS_NAME = 'zyndio.map.TblleadsTableMap';

	/**
	 * Initialize the table attributes, columns and validators
	 * Relations are not initialized by this method since they are lazy loaded
	 *
	 * @return     void
	 * @throws     PropelException
	 */
	public function initialize()
	{
	  // attributes
		$this->setName('tblLeads');
		$this->setPhpName('Tblleads');
		$this->setClassname('Tblleads');
		$this->setPackage('zyndio');
		$this->setUseIdGenerator(true);
		// columns
		$this->addPrimaryKey('LEADID', 'LeadID', 'INTEGER', true, null, null);
		$this->addColumn('FIRSTNAME', 'FirstName', 'VARCHAR', false, 255, null);
		$this->addColumn('LASTNAME', 'LastName', 'VARCHAR', false, 255, null);
		$this->addColumn('EMAILADDRESS', 'EmailAddress', 'VARCHAR', false, 255, null);
		$this->addColumn('HOMEPHONE', 'HomePhone', 'VARCHAR', false, 45, null);
		$this->addColumn('WORKPHONE', 'WorkPhone', 'VARCHAR', false, 45, null);
		$this->addColumn('CELLPHONE', 'CellPhone', 'VARCHAR', false, 45, null);
		$this->addColumn('SHIPPINGADDRESS1', 'ShippingAddress1', 'VARCHAR', false, 255, null);
		$this->addColumn('SHIPPINGADDRESS2', 'ShippingAddress2', 'VARCHAR', false, 255, null);
		$this->addColumn('SHIPPINGCITY', 'ShippingCity', 'VARCHAR', false, 45, null);
		$this->addColumn('SHIPPINGSTATE', 'ShippingState', 'VARCHAR', false, 45, null);
		$this->addColumn('SHIPPINGZIP', 'ShippingZip', 'VARCHAR', false, 45, null);
		$this->addColumn('BILLADDRESS1', 'BillAddress1', 'VARCHAR', false, 255, null);
		$this->addColumn('BILLADDRESS2', 'BillAddress2', 'VARCHAR', false, 255, null);
		$this->addColumn('BILLCITY', 'BillCity', 'VARCHAR', false, 45, null);
		$this->addColumn('BILLSTATE', 'BillState', 'VARCHAR', false, 45, null);
		$this->addColumn('BILLZIP', 'BillZip', 'VARCHAR', false, 45, null);
		$this->addColumn('CREATEDDATE', 'CreatedDate', 'TIMESTAMP', false, null, null);
		$this->addColumn('IPADDRESS', 'IPAddress', 'VARCHAR', false, 45, null);
		$this->addColumn('PUBLISHERID', 'PublisherID', 'INTEGER', false, null, null);
		$this->addColumn('SUBID', 'SubID', 'VARCHAR', false, 255, null);
		$this->addColumn('COMPANYID', 'CompanyID', 'INTEGER', false, null, null);
		$this->addColumn('CLICKID', 'ClickID', 'INTEGER', false, null, null);
		$this->addColumn('LANDINGPAGEID', 'LandingPageID', 'INTEGER', false, null, null);
		$this->addColumn('PRODUCTID', 'ProductID', 'INTEGER', false, null, null);
		$this->addColumn('CAMPAIGNID', 'CampaignID', 'INTEGER', false, null, null);
		$this->addColumn('HEALTH', 'Health', 'VARCHAR', false, 45, null);
		$this->addColumn('REFERCOMPANYID', 'ReferCompanyID', 'INTEGER', false, null, null);
		$this->addColumn('SHIPPINGCOUNTRY', 'ShippingCountry', 'VARCHAR', false, 255, null);
		$this->addColumn('STATUS', 'Status', 'VARCHAR', false, 255, 'Active');
		$this->addColumn('STATUSDATE', 'StatusDate', 'TIMESTAMP', false, null, null);
		$this->addColumn('COMPANYNAME', 'CompanyName', 'VARCHAR', false, 255, null);
		$this->addColumn('CSUSERID', 'CSUserID', 'INTEGER', false, null, null);
		$this->addColumn('CLOSEUSERID', 'CloseUserID', 'INTEGER', false, null, null);
		$this->addColumn('DISPOSITION', 'Disposition', 'INTEGER', false, null, null);
		$this->addColumn('INITIALDISPOSITION', 'InitialDisposition', 'INTEGER', false, null, null);
		$this->addColumn('LASTMODIFIEDDATE', 'LastModifiedDate', 'TIMESTAMP', false, null, null);
		$this->addColumn('PATIENTNAME', 'PatientName', 'VARCHAR', false, 255, null);
		$this->addColumn('PATIENTAGE', 'PatientAge', 'INTEGER', false, null, null);
		$this->addColumn('PATIENTDOB', 'PatientDOB', 'VARCHAR', false, 255, null);
		$this->addColumn('PATIENTGENDER', 'PatientGender', 'VARCHAR', false, 50, null);
		$this->addColumn('INSURANCEPROVIDER', 'InsuranceProvider', 'VARCHAR', false, 255, null);
		$this->addColumn('MEDICATIONS', 'Medications', 'VARCHAR', false, 255, null);
		$this->addColumn('DIAGNOSIS', 'Diagnosis', 'VARCHAR', false, 255, null);
		$this->addColumn('BEHAVIORS', 'Behaviors', 'VARCHAR', false, 255, null);
		$this->addColumn('PASTTREATMENTS', 'PastTreatments', 'VARCHAR', false, 255, null);
		$this->addColumn('TREATMENTRESPONSE', 'TreatmentResponse', 'VARCHAR', false, 255, null);
		$this->addColumn('PASTTRAUMA', 'PastTrauma', 'VARCHAR', false, 255, null);
		$this->addColumn('ISADOPTED', 'IsAdopted', 'TINYINT', false, null, 0);
		$this->addColumn('GRADES', 'Grades', 'VARCHAR', false, 255, null);
		$this->addColumn('ISDRUGUSE', 'IsDrugUse', 'TINYINT', false, null, 0);
		$this->addColumn('ISSEXUALLYACTIVE', 'IsSexuallyActive', 'TINYINT', false, null, 0);
		$this->addColumn('ISVIOLENT', 'IsViolent', 'TINYINT', false, null, 0);
		$this->addColumn('ISCOURTORDERED', 'IsCourtOrdered', 'TINYINT', false, null, 0);
		$this->addColumn('CRIMINALRECORD', 'CriminalRecord', 'VARCHAR', false, 255, null);
		$this->addColumn('NEXTCOURTDATE', 'NextCourtDate', 'VARCHAR', false, 255, null);
		$this->addColumn('LEADSOURCE', 'LeadSource', 'VARCHAR', false, 255, null);
		$this->addColumn('FINANCIALSTATUS', 'FinancialStatus', 'VARCHAR', false, 255, null);
		$this->addColumn('GOALACHIEVE', 'GoalAchieve', 'VARCHAR', false, 255, null);
		$this->addColumn('DESIREDTREATMENT', 'DesiredTreatment', 'VARCHAR', false, 255, null);
		$this->addColumn('BOTHPARENTS', 'BothParents', 'VARCHAR', false, 255, null);
		$this->addColumn('KNOWCHILDRIGHT', 'KnowChildRight', 'TINYINT', false, null, 0);
		$this->addColumn('GENDERSPECIFIC', 'GenderSpecific', 'TINYINT', false, null, 0);
		$this->addColumn('CHRISTIANPROGRAM', 'ChristianProgram', 'TINYINT', false, null, 0);
		$this->addColumn('BESTCONTACT', 'BestContact', 'VARCHAR', false, 255, null);
		$this->addColumn('LEADPASSWORD', 'LeadPassword', 'VARCHAR', false, 255, null);
		$this->addColumn('PASSCODE', 'PassCode', 'VARCHAR', false, 255, null);
		$this->addColumn('PASSCODEDATE', 'PassCodeDate', 'TIMESTAMP', false, null, null);
		$this->addColumn('INSURANCETYPE', 'InsuranceType', 'VARCHAR', false, 255, null);
		$this->addColumn('WEBSITE', 'Website', 'VARCHAR', false, 255, null);
		$this->addColumn('ISBACKLINKED', 'IsBacklinked', 'TINYINT', false, null, 0);
		$this->addColumn('BACKLINKDATE', 'BacklinkDate', 'TIMESTAMP', false, null, null);
		$this->addColumn('SOURCEURL', 'SourceURL', 'VARCHAR', false, 255, null);
		$this->addColumn('SOURCE800NUM', 'Source800Num', 'VARCHAR', false, 30, null);
		$this->addColumn('SSN', 'SSN', 'VARCHAR', false, 255, null);
		$this->addColumn('EXPECTTOENROLLDATE', 'ExpectToEnrollDate', 'TIMESTAMP', false, null, null);
		$this->addColumn('ETHINICITY', 'Ethinicity', 'VARCHAR', false, 255, null);
		$this->addColumn('HEIGHT', 'Height', 'VARCHAR', false, 255, null);
		$this->addColumn('WEIGHT', 'Weight', 'VARCHAR', false, 255, null);
		$this->addColumn('EYECOLOR', 'EyeColor', 'VARCHAR', false, 255, null);
		$this->addColumn('HAIRCOLOR', 'HairColor', 'VARCHAR', false, 255, null);
		$this->addColumn('SHOESIZE', 'ShoeSize', 'VARCHAR', false, 255, null);
		$this->addColumn('SHIRTSIZE', 'ShirtSize', 'VARCHAR', false, 255, null);
		$this->addColumn('WAISTSIZE', 'WaistSize', 'VARCHAR', false, 255, null);
		$this->addColumn('SCHOOLGRADE', 'SchoolGrade', 'VARCHAR', false, 255, null);
		$this->addColumn('RELIGION', 'Religion', 'VARCHAR', false, 255, null);
		$this->addColumn('ECNAME', 'ECName', 'VARCHAR', false, 255, null);
		$this->addColumn('ECRELATIONSHIP', 'ECRelationship', 'VARCHAR', false, 255, null);
		$this->addColumn('ECPHONE', 'ECPhone', 'VARCHAR', false, 45, null);
		$this->addColumn('ECADDRESS', 'ECAddress', 'VARCHAR', false, 255, null);
		$this->addColumn('ECCITY', 'ECCity', 'VARCHAR', false, 255, null);
		$this->addColumn('ECSTATE', 'ECState', 'VARCHAR', false, 255, null);
		$this->addColumn('ECZIP', 'ECZip', 'VARCHAR', false, 255, null);
		$this->addColumn('GUARDRELATIONSHIP', 'GuardRelationship', 'VARCHAR', false, 255, null);
		$this->addColumn('GUARDNAME', 'GuardName', 'VARCHAR', false, 255, null);
		$this->addColumn('GUARDADDRESS', 'GuardAddress', 'VARCHAR', false, 255, null);
		$this->addColumn('GUARDCITY', 'GuardCity', 'VARCHAR', false, 255, null);
		$this->addColumn('GUARDSTATE', 'GuardState', 'VARCHAR', false, 255, null);
		$this->addColumn('GUARDZIP', 'GuardZip', 'VARCHAR', false, 255, null);
		$this->addColumn('GUARDHOMEPHONE', 'GuardHomePhone', 'VARCHAR', false, 45, null);
		$this->addColumn('GUARDMOBILEPHONE', 'GuardMobilePhone', 'VARCHAR', false, 45, null);
		$this->addColumn('GUARDEMAIL', 'GuardEmail', 'VARCHAR', false, 255, null);
		$this->addColumn('GUARDFAX', 'GuardFax', 'VARCHAR', false, 45, null);
		$this->addColumn('GUARDMETHOD', 'GuardMethod', 'VARCHAR', false, 255, null);
		$this->addColumn('GUARDSPONSOR', 'GuardSponsor', 'TINYINT', false, null, 0);
		$this->addColumn('GUARDLEGALCUST', 'GuardLegalCust', 'TINYINT', false, null, 0);
		$this->addColumn('GUARDPHYSCUST', 'GuardPhysCust', 'TINYINT', false, null, 0);
		$this->addColumn('GUARDEC', 'GuardEC', 'TINYINT', false, null, 0);
		$this->addColumn('GUARDPG', 'GuardPG', 'TINYINT', false, null, 0);
		$this->addColumn('GUARDDOB', 'GuardDOB', 'TIMESTAMP', false, null, null);
		$this->addColumn('GUARDSSN', 'GuardSSN', 'VARCHAR', false, 255, null);
		$this->addColumn('GUARDJOBTITLE', 'GuardJobTitle', 'VARCHAR', false, 255, null);
		$this->addColumn('GUARDEMPLOYER', 'GuardEmployer', 'VARCHAR', false, 255, null);
		$this->addColumn('GUARDWORKPHONE', 'GuardWorkPhone', 'VARCHAR', false, 45, null);
		$this->addColumn('GUARDWORKEMAIL', 'GuardWorkEmail', 'VARCHAR', false, 255, null);
		$this->addColumn('GUARDWORKFAX', 'GuardWorkFax', 'VARCHAR', false, 45, null);
		$this->addColumn('GUARDRELIGION', 'GuardReligion', 'VARCHAR', false, 255, null);
		$this->addColumn('GUARDRELDESC', 'GuardRelDesc', 'LONGVARCHAR', false, null, null);
		$this->addColumn('HOWHEAR', 'HowHear', 'LONGVARCHAR', false, null, null);
		$this->addColumn('REFSOURCE', 'RefSource', 'LONGVARCHAR', false, null, null);
		$this->addColumn('REFREASON', 'RefReason', 'LONGVARCHAR', false, null, null);
		$this->addColumn('PREAPPFILEPATH', 'PreAppFilePath', 'VARCHAR', false, 255, null);
		$this->addColumn('EXTERNALID', 'ExternalID', 'VARCHAR', false, 255, null);
		$this->addColumn('CHILDNAME', 'ChildName', 'VARCHAR', false, 255, null);
		$this->addColumn('MONTHLYBUDGET', 'MonthlyBudget', 'VARCHAR', false, 255, null);
		$this->addColumn('SERVICESPREFERED', 'ServicesPrefered', 'VARCHAR', false, 255, null);
		$this->addColumn('INSURANCEPHONE', 'InsurancePhone', 'VARCHAR', false, 255, null);
		$this->addColumn('INSURANCEMEMBERID', 'InsuranceMemberID', 'VARCHAR', false, 255, null);
		$this->addColumn('INSURANCEGROUPID', 'InsuranceGroupID', 'VARCHAR', false, 255, null);
		$this->addColumn('INSURANCEPOLICYID', 'InsurancePolicyID', 'VARCHAR', false, 255, null);
		$this->addColumn('INQUIRYREASON', 'InquiryReason', 'VARCHAR', false, 255, null);
		$this->addColumn('ISEMERGENCY', 'IsEmergency', 'TINYINT', false, null, 0);
		$this->addColumn('CHILDREADINGLEVEL', 'ChildReadingLevel', 'VARCHAR', false, 255, null);
		$this->addColumn('SUICIDAL', 'Suicidal', 'VARCHAR', false, 255, null);
		$this->addColumn('PASTSUICIDALDESC', 'PastSuicidalDesc', 'LONGVARCHAR', false, null, null);
		$this->addColumn('SUICIDEATTEMPTDESC', 'SuicideAttemptDesc', 'LONGVARCHAR', false, null, null);
		$this->addColumn('SELFHARMDESC', 'SelfHarmDesc', 'LONGVARCHAR', false, null, null);
		$this->addColumn('SUICIDEDOCNOTES', 'SuicideDocNotes', 'LONGVARCHAR', false, null, null);
		$this->addColumn('HISTORYVIOLENCE', 'HistoryViolence', 'LONGVARCHAR', false, null, null);
		$this->addColumn('LEGALDESC', 'LegalDesc', 'LONGVARCHAR', false, null, null);
		$this->addColumn('ARRESTEDDESC', 'ArrestedDesc', 'LONGVARCHAR', false, null, null);
		$this->addColumn('PROBATIONDESC', 'ProbationDesc', 'LONGVARCHAR', false, null, null);
		$this->addColumn('COURTORDERDESC', 'CourtOrderDesc', 'LONGVARCHAR', false, null, null);
		$this->addColumn('THERAPYDESC', 'TherapyDesc', 'LONGVARCHAR', false, null, null);
		$this->addColumn('DIAGNOSISDESC', 'DiagnosisDesc', 'LONGVARCHAR', false, null, null);
		$this->addColumn('MEDDESC', 'MedDesc', 'LONGVARCHAR', false, null, null);
		$this->addColumn('MENTALILLNESSDESC', 'MentalIllnessDesc', 'LONGVARCHAR', false, null, null);
		$this->addColumn('RISKTIMELINE', 'RiskTimeline', 'LONGVARCHAR', false, null, null);
		$this->addColumn('SCHOOLHELP', 'SchoolHelp', 'LONGVARCHAR', false, null, null);
		$this->addColumn('IEPOR504', 'IEPOr504', 'LONGVARCHAR', false, null, null);
		$this->addColumn('AREASREQUIRINGHELP', 'AreasRequiringHelp', 'LONGVARCHAR', false, null, null);
		$this->addColumn('ISRUNAWAY', 'IsRunaway', 'TINYINT', false, null, 0);
		$this->addColumn('RUNAWAYOUTCOME', 'RunawayOutcome', 'VARCHAR', false, 255, null);
		$this->addColumn('ALCOHOLORMARIJUANA', 'AlcoholOrMarijuana', 'TINYINT', false, null, 0);
		$this->addColumn('EXPERIMENTORABUSE', 'ExperimentOrAbuse', 'VARCHAR', false, 255, null);
		$this->addColumn('DRUGHISTORY', 'DrugHistory', 'LONGVARCHAR', false, null, null);
		$this->addColumn('RELHISTORY', 'RelHistory', 'LONGVARCHAR', false, null, null);
		$this->addColumn('DEVIANCEHISTORY', 'DevianceHistory', 'LONGVARCHAR', false, null, null);
		$this->addColumn('INTERNETHISTORY', 'InternetHistory', 'LONGVARCHAR', false, null, null);
		$this->addColumn('HEALTHISSUES', 'HealthIssues', 'LONGVARCHAR', false, null, null);
		$this->addColumn('ALLERGYHISTORY', 'AllergyHistory', 'LONGVARCHAR', false, null, null);
		$this->addColumn('SCHOOLONTRACK', 'SchoolOnTrack', 'LONGVARCHAR', false, null, null);
		$this->addColumn('EXPELHISTORY', 'ExpelHistory', 'LONGVARCHAR', false, null, null);
		$this->addColumn('ARSONHISTORY', 'ArsonHistory', 'LONGVARCHAR', false, null, null);
		$this->addColumn('IQ', 'IQ', 'VARCHAR', false, 255, null);
		$this->addColumn('PHYSICALLIMITS', 'PhysicalLimits', 'LONGVARCHAR', false, null, null);
		$this->addColumn('AWAREOFTREATMENTCOSTS', 'AwareOfTreatmentCosts', 'TINYINT', false, null, 0);
		$this->addColumn('RESOURCEPLAN', 'ResourcePlan', 'LONGVARCHAR', false, null, null);
		$this->addColumn('TERMSAPPROVEDDATE', 'TermsApprovedDate', 'TIMESTAMP', false, null, null);
		$this->addColumn('TERMSAPPROVEDMETHOD', 'TermsApprovedMethod', 'VARCHAR', false, 255, null);
		$this->addColumn('TERMSAPPROVEDBY', 'TermsApprovedBy', 'INTEGER', false, null, null);
		$this->addColumn('ISMENTALHEALTH', 'IsMentalHealth', 'TINYINT', false, null, 0);
		$this->addColumn('ISDD', 'IsDD', 'TINYINT', false, null, 0);
		// validators
	} // initialize()

	/**
	 * Build the RelationMap objects for this table relationships
	 */
	public function buildRelations()
	{
	} // buildRelations()

} // TblleadsTableMap
