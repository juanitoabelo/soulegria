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
		// validators
	} // initialize()

	/**
	 * Build the RelationMap objects for this table relationships
	 */
	public function buildRelations()
	{
	} // buildRelations()

} // TblleadsTableMap
