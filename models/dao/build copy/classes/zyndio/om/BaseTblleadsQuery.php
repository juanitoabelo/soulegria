<?php


/**
 * Base class that represents a query for the 'tblLeads' table.
 *
 * 
 *
 * @method     TblleadsQuery orderByLeadID($order = Criteria::ASC) Order by the LeadID column
 * @method     TblleadsQuery orderByFirstName($order = Criteria::ASC) Order by the FirstName column
 * @method     TblleadsQuery orderByLastName($order = Criteria::ASC) Order by the LastName column
 * @method     TblleadsQuery orderByEmailAddress($order = Criteria::ASC) Order by the EmailAddress column
 * @method     TblleadsQuery orderByHomePhone($order = Criteria::ASC) Order by the HomePhone column
 * @method     TblleadsQuery orderByWorkPhone($order = Criteria::ASC) Order by the WorkPhone column
 * @method     TblleadsQuery orderByCellPhone($order = Criteria::ASC) Order by the CellPhone column
 * @method     TblleadsQuery orderByShippingAddress1($order = Criteria::ASC) Order by the ShippingAddress1 column
 * @method     TblleadsQuery orderByShippingAddress2($order = Criteria::ASC) Order by the ShippingAddress2 column
 * @method     TblleadsQuery orderByShippingCity($order = Criteria::ASC) Order by the ShippingCity column
 * @method     TblleadsQuery orderByShippingState($order = Criteria::ASC) Order by the ShippingState column
 * @method     TblleadsQuery orderByShippingZip($order = Criteria::ASC) Order by the ShippingZip column
 * @method     TblleadsQuery orderByBillAddress1($order = Criteria::ASC) Order by the BillAddress1 column
 * @method     TblleadsQuery orderByBillAddress2($order = Criteria::ASC) Order by the BillAddress2 column
 * @method     TblleadsQuery orderByBillCity($order = Criteria::ASC) Order by the BillCity column
 * @method     TblleadsQuery orderByBillState($order = Criteria::ASC) Order by the BillState column
 * @method     TblleadsQuery orderByBillZip($order = Criteria::ASC) Order by the BillZip column
 * @method     TblleadsQuery orderByCreatedDate($order = Criteria::ASC) Order by the CreatedDate column
 * @method     TblleadsQuery orderByIPAddress($order = Criteria::ASC) Order by the IPAddress column
 * @method     TblleadsQuery orderByPublisherID($order = Criteria::ASC) Order by the PublisherID column
 * @method     TblleadsQuery orderBySubID($order = Criteria::ASC) Order by the SubID column
 * @method     TblleadsQuery orderByCompanyID($order = Criteria::ASC) Order by the CompanyID column
 * @method     TblleadsQuery orderByClickID($order = Criteria::ASC) Order by the ClickID column
 * @method     TblleadsQuery orderByLandingPageID($order = Criteria::ASC) Order by the LandingPageID column
 * @method     TblleadsQuery orderByProductID($order = Criteria::ASC) Order by the ProductID column
 * @method     TblleadsQuery orderByCampaignID($order = Criteria::ASC) Order by the CampaignID column
 * @method     TblleadsQuery orderByHealth($order = Criteria::ASC) Order by the Health column
 * @method     TblleadsQuery orderByReferCompanyID($order = Criteria::ASC) Order by the ReferCompanyID column
 * @method     TblleadsQuery orderByShippingCountry($order = Criteria::ASC) Order by the ShippingCountry column
 * @method     TblleadsQuery orderByStatus($order = Criteria::ASC) Order by the Status column
 * @method     TblleadsQuery orderByStatusDate($order = Criteria::ASC) Order by the StatusDate column
 * @method     TblleadsQuery orderByCompanyName($order = Criteria::ASC) Order by the CompanyName column
 * @method     TblleadsQuery orderByCSUserID($order = Criteria::ASC) Order by the CSUserID column
 * @method     TblleadsQuery orderByCloseUserID($order = Criteria::ASC) Order by the CloseUserID column
 * @method     TblleadsQuery orderByDisposition($order = Criteria::ASC) Order by the Disposition column
 * @method     TblleadsQuery orderByInitialDisposition($order = Criteria::ASC) Order by the InitialDisposition column
 * @method     TblleadsQuery orderByLastModifiedDate($order = Criteria::ASC) Order by the LastModifiedDate column
 * @method     TblleadsQuery orderByPatientName($order = Criteria::ASC) Order by the PatientName column
 * @method     TblleadsQuery orderByPatientAge($order = Criteria::ASC) Order by the PatientAge column
 * @method     TblleadsQuery orderByPatientDOB($order = Criteria::ASC) Order by the PatientDOB column
 * @method     TblleadsQuery orderByPatientGender($order = Criteria::ASC) Order by the PatientGender column
 * @method     TblleadsQuery orderByInsuranceProvider($order = Criteria::ASC) Order by the InsuranceProvider column
 * @method     TblleadsQuery orderByMedications($order = Criteria::ASC) Order by the Medications column
 * @method     TblleadsQuery orderByDiagnosis($order = Criteria::ASC) Order by the Diagnosis column
 * @method     TblleadsQuery orderByBehaviors($order = Criteria::ASC) Order by the Behaviors column
 * @method     TblleadsQuery orderByPastTreatments($order = Criteria::ASC) Order by the PastTreatments column
 * @method     TblleadsQuery orderByTreatmentResponse($order = Criteria::ASC) Order by the TreatmentResponse column
 * @method     TblleadsQuery orderByPastTrauma($order = Criteria::ASC) Order by the PastTrauma column
 * @method     TblleadsQuery orderByIsAdopted($order = Criteria::ASC) Order by the IsAdopted column
 * @method     TblleadsQuery orderByGrades($order = Criteria::ASC) Order by the Grades column
 * @method     TblleadsQuery orderByIsDrugUse($order = Criteria::ASC) Order by the IsDrugUse column
 * @method     TblleadsQuery orderByIsSexuallyActive($order = Criteria::ASC) Order by the IsSexuallyActive column
 * @method     TblleadsQuery orderByIsViolent($order = Criteria::ASC) Order by the IsViolent column
 * @method     TblleadsQuery orderByIsCourtOrdered($order = Criteria::ASC) Order by the IsCourtOrdered column
 * @method     TblleadsQuery orderByCriminalRecord($order = Criteria::ASC) Order by the CriminalRecord column
 * @method     TblleadsQuery orderByNextCourtDate($order = Criteria::ASC) Order by the NextCourtDate column
 * @method     TblleadsQuery orderByLeadSource($order = Criteria::ASC) Order by the LeadSource column
 * @method     TblleadsQuery orderByFinancialStatus($order = Criteria::ASC) Order by the FinancialStatus column
 * @method     TblleadsQuery orderByGoalAchieve($order = Criteria::ASC) Order by the GoalAchieve column
 * @method     TblleadsQuery orderByDesiredTreatment($order = Criteria::ASC) Order by the DesiredTreatment column
 * @method     TblleadsQuery orderByBothParents($order = Criteria::ASC) Order by the BothParents column
 * @method     TblleadsQuery orderByKnowChildRight($order = Criteria::ASC) Order by the KnowChildRight column
 * @method     TblleadsQuery orderByGenderSpecific($order = Criteria::ASC) Order by the GenderSpecific column
 * @method     TblleadsQuery orderByChristianProgram($order = Criteria::ASC) Order by the ChristianProgram column
 * @method     TblleadsQuery orderByBestContact($order = Criteria::ASC) Order by the BestContact column
 * @method     TblleadsQuery orderByLeadPassword($order = Criteria::ASC) Order by the LeadPassword column
 * @method     TblleadsQuery orderByPassCode($order = Criteria::ASC) Order by the PassCode column
 * @method     TblleadsQuery orderByPassCodeDate($order = Criteria::ASC) Order by the PassCodeDate column
 * @method     TblleadsQuery orderByInsuranceType($order = Criteria::ASC) Order by the InsuranceType column
 * @method     TblleadsQuery orderByWebsite($order = Criteria::ASC) Order by the Website column
 * @method     TblleadsQuery orderByIsBacklinked($order = Criteria::ASC) Order by the IsBacklinked column
 * @method     TblleadsQuery orderByBacklinkDate($order = Criteria::ASC) Order by the BacklinkDate column
 *
 * @method     TblleadsQuery groupByLeadID() Group by the LeadID column
 * @method     TblleadsQuery groupByFirstName() Group by the FirstName column
 * @method     TblleadsQuery groupByLastName() Group by the LastName column
 * @method     TblleadsQuery groupByEmailAddress() Group by the EmailAddress column
 * @method     TblleadsQuery groupByHomePhone() Group by the HomePhone column
 * @method     TblleadsQuery groupByWorkPhone() Group by the WorkPhone column
 * @method     TblleadsQuery groupByCellPhone() Group by the CellPhone column
 * @method     TblleadsQuery groupByShippingAddress1() Group by the ShippingAddress1 column
 * @method     TblleadsQuery groupByShippingAddress2() Group by the ShippingAddress2 column
 * @method     TblleadsQuery groupByShippingCity() Group by the ShippingCity column
 * @method     TblleadsQuery groupByShippingState() Group by the ShippingState column
 * @method     TblleadsQuery groupByShippingZip() Group by the ShippingZip column
 * @method     TblleadsQuery groupByBillAddress1() Group by the BillAddress1 column
 * @method     TblleadsQuery groupByBillAddress2() Group by the BillAddress2 column
 * @method     TblleadsQuery groupByBillCity() Group by the BillCity column
 * @method     TblleadsQuery groupByBillState() Group by the BillState column
 * @method     TblleadsQuery groupByBillZip() Group by the BillZip column
 * @method     TblleadsQuery groupByCreatedDate() Group by the CreatedDate column
 * @method     TblleadsQuery groupByIPAddress() Group by the IPAddress column
 * @method     TblleadsQuery groupByPublisherID() Group by the PublisherID column
 * @method     TblleadsQuery groupBySubID() Group by the SubID column
 * @method     TblleadsQuery groupByCompanyID() Group by the CompanyID column
 * @method     TblleadsQuery groupByClickID() Group by the ClickID column
 * @method     TblleadsQuery groupByLandingPageID() Group by the LandingPageID column
 * @method     TblleadsQuery groupByProductID() Group by the ProductID column
 * @method     TblleadsQuery groupByCampaignID() Group by the CampaignID column
 * @method     TblleadsQuery groupByHealth() Group by the Health column
 * @method     TblleadsQuery groupByReferCompanyID() Group by the ReferCompanyID column
 * @method     TblleadsQuery groupByShippingCountry() Group by the ShippingCountry column
 * @method     TblleadsQuery groupByStatus() Group by the Status column
 * @method     TblleadsQuery groupByStatusDate() Group by the StatusDate column
 * @method     TblleadsQuery groupByCompanyName() Group by the CompanyName column
 * @method     TblleadsQuery groupByCSUserID() Group by the CSUserID column
 * @method     TblleadsQuery groupByCloseUserID() Group by the CloseUserID column
 * @method     TblleadsQuery groupByDisposition() Group by the Disposition column
 * @method     TblleadsQuery groupByInitialDisposition() Group by the InitialDisposition column
 * @method     TblleadsQuery groupByLastModifiedDate() Group by the LastModifiedDate column
 * @method     TblleadsQuery groupByPatientName() Group by the PatientName column
 * @method     TblleadsQuery groupByPatientAge() Group by the PatientAge column
 * @method     TblleadsQuery groupByPatientDOB() Group by the PatientDOB column
 * @method     TblleadsQuery groupByPatientGender() Group by the PatientGender column
 * @method     TblleadsQuery groupByInsuranceProvider() Group by the InsuranceProvider column
 * @method     TblleadsQuery groupByMedications() Group by the Medications column
 * @method     TblleadsQuery groupByDiagnosis() Group by the Diagnosis column
 * @method     TblleadsQuery groupByBehaviors() Group by the Behaviors column
 * @method     TblleadsQuery groupByPastTreatments() Group by the PastTreatments column
 * @method     TblleadsQuery groupByTreatmentResponse() Group by the TreatmentResponse column
 * @method     TblleadsQuery groupByPastTrauma() Group by the PastTrauma column
 * @method     TblleadsQuery groupByIsAdopted() Group by the IsAdopted column
 * @method     TblleadsQuery groupByGrades() Group by the Grades column
 * @method     TblleadsQuery groupByIsDrugUse() Group by the IsDrugUse column
 * @method     TblleadsQuery groupByIsSexuallyActive() Group by the IsSexuallyActive column
 * @method     TblleadsQuery groupByIsViolent() Group by the IsViolent column
 * @method     TblleadsQuery groupByIsCourtOrdered() Group by the IsCourtOrdered column
 * @method     TblleadsQuery groupByCriminalRecord() Group by the CriminalRecord column
 * @method     TblleadsQuery groupByNextCourtDate() Group by the NextCourtDate column
 * @method     TblleadsQuery groupByLeadSource() Group by the LeadSource column
 * @method     TblleadsQuery groupByFinancialStatus() Group by the FinancialStatus column
 * @method     TblleadsQuery groupByGoalAchieve() Group by the GoalAchieve column
 * @method     TblleadsQuery groupByDesiredTreatment() Group by the DesiredTreatment column
 * @method     TblleadsQuery groupByBothParents() Group by the BothParents column
 * @method     TblleadsQuery groupByKnowChildRight() Group by the KnowChildRight column
 * @method     TblleadsQuery groupByGenderSpecific() Group by the GenderSpecific column
 * @method     TblleadsQuery groupByChristianProgram() Group by the ChristianProgram column
 * @method     TblleadsQuery groupByBestContact() Group by the BestContact column
 * @method     TblleadsQuery groupByLeadPassword() Group by the LeadPassword column
 * @method     TblleadsQuery groupByPassCode() Group by the PassCode column
 * @method     TblleadsQuery groupByPassCodeDate() Group by the PassCodeDate column
 * @method     TblleadsQuery groupByInsuranceType() Group by the InsuranceType column
 * @method     TblleadsQuery groupByWebsite() Group by the Website column
 * @method     TblleadsQuery groupByIsBacklinked() Group by the IsBacklinked column
 * @method     TblleadsQuery groupByBacklinkDate() Group by the BacklinkDate column
 *
 * @method     TblleadsQuery leftJoin($relation) Adds a LEFT JOIN clause to the query
 * @method     TblleadsQuery rightJoin($relation) Adds a RIGHT JOIN clause to the query
 * @method     TblleadsQuery innerJoin($relation) Adds a INNER JOIN clause to the query
 *
 * @method     Tblleads findOne(PropelPDO $con = null) Return the first Tblleads matching the query
 * @method     Tblleads findOneOrCreate(PropelPDO $con = null) Return the first Tblleads matching the query, or a new Tblleads object populated from the query conditions when no match is found
 *
 * @method     Tblleads findOneByLeadID(int $LeadID) Return the first Tblleads filtered by the LeadID column
 * @method     Tblleads findOneByFirstName(string $FirstName) Return the first Tblleads filtered by the FirstName column
 * @method     Tblleads findOneByLastName(string $LastName) Return the first Tblleads filtered by the LastName column
 * @method     Tblleads findOneByEmailAddress(string $EmailAddress) Return the first Tblleads filtered by the EmailAddress column
 * @method     Tblleads findOneByHomePhone(string $HomePhone) Return the first Tblleads filtered by the HomePhone column
 * @method     Tblleads findOneByWorkPhone(string $WorkPhone) Return the first Tblleads filtered by the WorkPhone column
 * @method     Tblleads findOneByCellPhone(string $CellPhone) Return the first Tblleads filtered by the CellPhone column
 * @method     Tblleads findOneByShippingAddress1(string $ShippingAddress1) Return the first Tblleads filtered by the ShippingAddress1 column
 * @method     Tblleads findOneByShippingAddress2(string $ShippingAddress2) Return the first Tblleads filtered by the ShippingAddress2 column
 * @method     Tblleads findOneByShippingCity(string $ShippingCity) Return the first Tblleads filtered by the ShippingCity column
 * @method     Tblleads findOneByShippingState(string $ShippingState) Return the first Tblleads filtered by the ShippingState column
 * @method     Tblleads findOneByShippingZip(string $ShippingZip) Return the first Tblleads filtered by the ShippingZip column
 * @method     Tblleads findOneByBillAddress1(string $BillAddress1) Return the first Tblleads filtered by the BillAddress1 column
 * @method     Tblleads findOneByBillAddress2(string $BillAddress2) Return the first Tblleads filtered by the BillAddress2 column
 * @method     Tblleads findOneByBillCity(string $BillCity) Return the first Tblleads filtered by the BillCity column
 * @method     Tblleads findOneByBillState(string $BillState) Return the first Tblleads filtered by the BillState column
 * @method     Tblleads findOneByBillZip(string $BillZip) Return the first Tblleads filtered by the BillZip column
 * @method     Tblleads findOneByCreatedDate(string $CreatedDate) Return the first Tblleads filtered by the CreatedDate column
 * @method     Tblleads findOneByIPAddress(string $IPAddress) Return the first Tblleads filtered by the IPAddress column
 * @method     Tblleads findOneByPublisherID(int $PublisherID) Return the first Tblleads filtered by the PublisherID column
 * @method     Tblleads findOneBySubID(string $SubID) Return the first Tblleads filtered by the SubID column
 * @method     Tblleads findOneByCompanyID(int $CompanyID) Return the first Tblleads filtered by the CompanyID column
 * @method     Tblleads findOneByClickID(int $ClickID) Return the first Tblleads filtered by the ClickID column
 * @method     Tblleads findOneByLandingPageID(int $LandingPageID) Return the first Tblleads filtered by the LandingPageID column
 * @method     Tblleads findOneByProductID(int $ProductID) Return the first Tblleads filtered by the ProductID column
 * @method     Tblleads findOneByCampaignID(int $CampaignID) Return the first Tblleads filtered by the CampaignID column
 * @method     Tblleads findOneByHealth(string $Health) Return the first Tblleads filtered by the Health column
 * @method     Tblleads findOneByReferCompanyID(int $ReferCompanyID) Return the first Tblleads filtered by the ReferCompanyID column
 * @method     Tblleads findOneByShippingCountry(string $ShippingCountry) Return the first Tblleads filtered by the ShippingCountry column
 * @method     Tblleads findOneByStatus(string $Status) Return the first Tblleads filtered by the Status column
 * @method     Tblleads findOneByStatusDate(string $StatusDate) Return the first Tblleads filtered by the StatusDate column
 * @method     Tblleads findOneByCompanyName(string $CompanyName) Return the first Tblleads filtered by the CompanyName column
 * @method     Tblleads findOneByCSUserID(int $CSUserID) Return the first Tblleads filtered by the CSUserID column
 * @method     Tblleads findOneByCloseUserID(int $CloseUserID) Return the first Tblleads filtered by the CloseUserID column
 * @method     Tblleads findOneByDisposition(int $Disposition) Return the first Tblleads filtered by the Disposition column
 * @method     Tblleads findOneByInitialDisposition(int $InitialDisposition) Return the first Tblleads filtered by the InitialDisposition column
 * @method     Tblleads findOneByLastModifiedDate(string $LastModifiedDate) Return the first Tblleads filtered by the LastModifiedDate column
 * @method     Tblleads findOneByPatientName(string $PatientName) Return the first Tblleads filtered by the PatientName column
 * @method     Tblleads findOneByPatientAge(int $PatientAge) Return the first Tblleads filtered by the PatientAge column
 * @method     Tblleads findOneByPatientDOB(string $PatientDOB) Return the first Tblleads filtered by the PatientDOB column
 * @method     Tblleads findOneByPatientGender(string $PatientGender) Return the first Tblleads filtered by the PatientGender column
 * @method     Tblleads findOneByInsuranceProvider(string $InsuranceProvider) Return the first Tblleads filtered by the InsuranceProvider column
 * @method     Tblleads findOneByMedications(string $Medications) Return the first Tblleads filtered by the Medications column
 * @method     Tblleads findOneByDiagnosis(string $Diagnosis) Return the first Tblleads filtered by the Diagnosis column
 * @method     Tblleads findOneByBehaviors(string $Behaviors) Return the first Tblleads filtered by the Behaviors column
 * @method     Tblleads findOneByPastTreatments(string $PastTreatments) Return the first Tblleads filtered by the PastTreatments column
 * @method     Tblleads findOneByTreatmentResponse(string $TreatmentResponse) Return the first Tblleads filtered by the TreatmentResponse column
 * @method     Tblleads findOneByPastTrauma(string $PastTrauma) Return the first Tblleads filtered by the PastTrauma column
 * @method     Tblleads findOneByIsAdopted(int $IsAdopted) Return the first Tblleads filtered by the IsAdopted column
 * @method     Tblleads findOneByGrades(string $Grades) Return the first Tblleads filtered by the Grades column
 * @method     Tblleads findOneByIsDrugUse(int $IsDrugUse) Return the first Tblleads filtered by the IsDrugUse column
 * @method     Tblleads findOneByIsSexuallyActive(int $IsSexuallyActive) Return the first Tblleads filtered by the IsSexuallyActive column
 * @method     Tblleads findOneByIsViolent(int $IsViolent) Return the first Tblleads filtered by the IsViolent column
 * @method     Tblleads findOneByIsCourtOrdered(int $IsCourtOrdered) Return the first Tblleads filtered by the IsCourtOrdered column
 * @method     Tblleads findOneByCriminalRecord(string $CriminalRecord) Return the first Tblleads filtered by the CriminalRecord column
 * @method     Tblleads findOneByNextCourtDate(string $NextCourtDate) Return the first Tblleads filtered by the NextCourtDate column
 * @method     Tblleads findOneByLeadSource(string $LeadSource) Return the first Tblleads filtered by the LeadSource column
 * @method     Tblleads findOneByFinancialStatus(string $FinancialStatus) Return the first Tblleads filtered by the FinancialStatus column
 * @method     Tblleads findOneByGoalAchieve(string $GoalAchieve) Return the first Tblleads filtered by the GoalAchieve column
 * @method     Tblleads findOneByDesiredTreatment(string $DesiredTreatment) Return the first Tblleads filtered by the DesiredTreatment column
 * @method     Tblleads findOneByBothParents(string $BothParents) Return the first Tblleads filtered by the BothParents column
 * @method     Tblleads findOneByKnowChildRight(int $KnowChildRight) Return the first Tblleads filtered by the KnowChildRight column
 * @method     Tblleads findOneByGenderSpecific(int $GenderSpecific) Return the first Tblleads filtered by the GenderSpecific column
 * @method     Tblleads findOneByChristianProgram(int $ChristianProgram) Return the first Tblleads filtered by the ChristianProgram column
 * @method     Tblleads findOneByBestContact(string $BestContact) Return the first Tblleads filtered by the BestContact column
 * @method     Tblleads findOneByLeadPassword(string $LeadPassword) Return the first Tblleads filtered by the LeadPassword column
 * @method     Tblleads findOneByPassCode(string $PassCode) Return the first Tblleads filtered by the PassCode column
 * @method     Tblleads findOneByPassCodeDate(string $PassCodeDate) Return the first Tblleads filtered by the PassCodeDate column
 * @method     Tblleads findOneByInsuranceType(string $InsuranceType) Return the first Tblleads filtered by the InsuranceType column
 * @method     Tblleads findOneByWebsite(string $Website) Return the first Tblleads filtered by the Website column
 * @method     Tblleads findOneByIsBacklinked(int $IsBacklinked) Return the first Tblleads filtered by the IsBacklinked column
 * @method     Tblleads findOneByBacklinkDate(string $BacklinkDate) Return the first Tblleads filtered by the BacklinkDate column
 *
 * @method     array findByLeadID(int $LeadID) Return Tblleads objects filtered by the LeadID column
 * @method     array findByFirstName(string $FirstName) Return Tblleads objects filtered by the FirstName column
 * @method     array findByLastName(string $LastName) Return Tblleads objects filtered by the LastName column
 * @method     array findByEmailAddress(string $EmailAddress) Return Tblleads objects filtered by the EmailAddress column
 * @method     array findByHomePhone(string $HomePhone) Return Tblleads objects filtered by the HomePhone column
 * @method     array findByWorkPhone(string $WorkPhone) Return Tblleads objects filtered by the WorkPhone column
 * @method     array findByCellPhone(string $CellPhone) Return Tblleads objects filtered by the CellPhone column
 * @method     array findByShippingAddress1(string $ShippingAddress1) Return Tblleads objects filtered by the ShippingAddress1 column
 * @method     array findByShippingAddress2(string $ShippingAddress2) Return Tblleads objects filtered by the ShippingAddress2 column
 * @method     array findByShippingCity(string $ShippingCity) Return Tblleads objects filtered by the ShippingCity column
 * @method     array findByShippingState(string $ShippingState) Return Tblleads objects filtered by the ShippingState column
 * @method     array findByShippingZip(string $ShippingZip) Return Tblleads objects filtered by the ShippingZip column
 * @method     array findByBillAddress1(string $BillAddress1) Return Tblleads objects filtered by the BillAddress1 column
 * @method     array findByBillAddress2(string $BillAddress2) Return Tblleads objects filtered by the BillAddress2 column
 * @method     array findByBillCity(string $BillCity) Return Tblleads objects filtered by the BillCity column
 * @method     array findByBillState(string $BillState) Return Tblleads objects filtered by the BillState column
 * @method     array findByBillZip(string $BillZip) Return Tblleads objects filtered by the BillZip column
 * @method     array findByCreatedDate(string $CreatedDate) Return Tblleads objects filtered by the CreatedDate column
 * @method     array findByIPAddress(string $IPAddress) Return Tblleads objects filtered by the IPAddress column
 * @method     array findByPublisherID(int $PublisherID) Return Tblleads objects filtered by the PublisherID column
 * @method     array findBySubID(string $SubID) Return Tblleads objects filtered by the SubID column
 * @method     array findByCompanyID(int $CompanyID) Return Tblleads objects filtered by the CompanyID column
 * @method     array findByClickID(int $ClickID) Return Tblleads objects filtered by the ClickID column
 * @method     array findByLandingPageID(int $LandingPageID) Return Tblleads objects filtered by the LandingPageID column
 * @method     array findByProductID(int $ProductID) Return Tblleads objects filtered by the ProductID column
 * @method     array findByCampaignID(int $CampaignID) Return Tblleads objects filtered by the CampaignID column
 * @method     array findByHealth(string $Health) Return Tblleads objects filtered by the Health column
 * @method     array findByReferCompanyID(int $ReferCompanyID) Return Tblleads objects filtered by the ReferCompanyID column
 * @method     array findByShippingCountry(string $ShippingCountry) Return Tblleads objects filtered by the ShippingCountry column
 * @method     array findByStatus(string $Status) Return Tblleads objects filtered by the Status column
 * @method     array findByStatusDate(string $StatusDate) Return Tblleads objects filtered by the StatusDate column
 * @method     array findByCompanyName(string $CompanyName) Return Tblleads objects filtered by the CompanyName column
 * @method     array findByCSUserID(int $CSUserID) Return Tblleads objects filtered by the CSUserID column
 * @method     array findByCloseUserID(int $CloseUserID) Return Tblleads objects filtered by the CloseUserID column
 * @method     array findByDisposition(int $Disposition) Return Tblleads objects filtered by the Disposition column
 * @method     array findByInitialDisposition(int $InitialDisposition) Return Tblleads objects filtered by the InitialDisposition column
 * @method     array findByLastModifiedDate(string $LastModifiedDate) Return Tblleads objects filtered by the LastModifiedDate column
 * @method     array findByPatientName(string $PatientName) Return Tblleads objects filtered by the PatientName column
 * @method     array findByPatientAge(int $PatientAge) Return Tblleads objects filtered by the PatientAge column
 * @method     array findByPatientDOB(string $PatientDOB) Return Tblleads objects filtered by the PatientDOB column
 * @method     array findByPatientGender(string $PatientGender) Return Tblleads objects filtered by the PatientGender column
 * @method     array findByInsuranceProvider(string $InsuranceProvider) Return Tblleads objects filtered by the InsuranceProvider column
 * @method     array findByMedications(string $Medications) Return Tblleads objects filtered by the Medications column
 * @method     array findByDiagnosis(string $Diagnosis) Return Tblleads objects filtered by the Diagnosis column
 * @method     array findByBehaviors(string $Behaviors) Return Tblleads objects filtered by the Behaviors column
 * @method     array findByPastTreatments(string $PastTreatments) Return Tblleads objects filtered by the PastTreatments column
 * @method     array findByTreatmentResponse(string $TreatmentResponse) Return Tblleads objects filtered by the TreatmentResponse column
 * @method     array findByPastTrauma(string $PastTrauma) Return Tblleads objects filtered by the PastTrauma column
 * @method     array findByIsAdopted(int $IsAdopted) Return Tblleads objects filtered by the IsAdopted column
 * @method     array findByGrades(string $Grades) Return Tblleads objects filtered by the Grades column
 * @method     array findByIsDrugUse(int $IsDrugUse) Return Tblleads objects filtered by the IsDrugUse column
 * @method     array findByIsSexuallyActive(int $IsSexuallyActive) Return Tblleads objects filtered by the IsSexuallyActive column
 * @method     array findByIsViolent(int $IsViolent) Return Tblleads objects filtered by the IsViolent column
 * @method     array findByIsCourtOrdered(int $IsCourtOrdered) Return Tblleads objects filtered by the IsCourtOrdered column
 * @method     array findByCriminalRecord(string $CriminalRecord) Return Tblleads objects filtered by the CriminalRecord column
 * @method     array findByNextCourtDate(string $NextCourtDate) Return Tblleads objects filtered by the NextCourtDate column
 * @method     array findByLeadSource(string $LeadSource) Return Tblleads objects filtered by the LeadSource column
 * @method     array findByFinancialStatus(string $FinancialStatus) Return Tblleads objects filtered by the FinancialStatus column
 * @method     array findByGoalAchieve(string $GoalAchieve) Return Tblleads objects filtered by the GoalAchieve column
 * @method     array findByDesiredTreatment(string $DesiredTreatment) Return Tblleads objects filtered by the DesiredTreatment column
 * @method     array findByBothParents(string $BothParents) Return Tblleads objects filtered by the BothParents column
 * @method     array findByKnowChildRight(int $KnowChildRight) Return Tblleads objects filtered by the KnowChildRight column
 * @method     array findByGenderSpecific(int $GenderSpecific) Return Tblleads objects filtered by the GenderSpecific column
 * @method     array findByChristianProgram(int $ChristianProgram) Return Tblleads objects filtered by the ChristianProgram column
 * @method     array findByBestContact(string $BestContact) Return Tblleads objects filtered by the BestContact column
 * @method     array findByLeadPassword(string $LeadPassword) Return Tblleads objects filtered by the LeadPassword column
 * @method     array findByPassCode(string $PassCode) Return Tblleads objects filtered by the PassCode column
 * @method     array findByPassCodeDate(string $PassCodeDate) Return Tblleads objects filtered by the PassCodeDate column
 * @method     array findByInsuranceType(string $InsuranceType) Return Tblleads objects filtered by the InsuranceType column
 * @method     array findByWebsite(string $Website) Return Tblleads objects filtered by the Website column
 * @method     array findByIsBacklinked(int $IsBacklinked) Return Tblleads objects filtered by the IsBacklinked column
 * @method     array findByBacklinkDate(string $BacklinkDate) Return Tblleads objects filtered by the BacklinkDate column
 *
 * @package    propel.generator.zyndio.om
 */
abstract class BaseTblleadsQuery extends ModelCriteria
{

	/**
	 * Initializes internal state of BaseTblleadsQuery object.
	 *
	 * @param     string $dbName The dabase name
	 * @param     string $modelName The phpName of a model, e.g. 'Book'
	 * @param     string $modelAlias The alias for the model in this query, e.g. 'b'
	 */
	public function __construct($dbName = 'zyndio', $modelName = 'Tblleads', $modelAlias = null)
	{
		parent::__construct($dbName, $modelName, $modelAlias);
	}

	/**
	 * Returns a new TblleadsQuery object.
	 *
	 * @param     string $modelAlias The alias of a model in the query
	 * @param     Criteria $criteria Optional Criteria to build the query from
	 *
	 * @return    TblleadsQuery
	 */
	public static function create($modelAlias = null, $criteria = null)
	{
		if ($criteria instanceof TblleadsQuery) {
			return $criteria;
		}
		$query = new TblleadsQuery();
		if (null !== $modelAlias) {
			$query->setModelAlias($modelAlias);
		}
		if ($criteria instanceof Criteria) {
			$query->mergeWith($criteria);
		}
		return $query;
	}

	/**
	 * Find object by primary key
	 * Use instance pooling to avoid a database query if the object exists
	 * <code>
	 * $obj  = $c->findPk(12, $con);
	 * </code>
	 * @param     mixed $key Primary key to use for the query
	 * @param     PropelPDO $con an optional connection object
	 *
	 * @return    Tblleads|array|mixed the result, formatted by the current formatter
	 */
	public function findPk($key, $con = null)
	{
		if ((null !== ($obj = TblleadsPeer::getInstanceFromPool((string) $key))) && $this->getFormatter()->isObjectFormatter()) {
			// the object is alredy in the instance pool
			return $obj;
		} else {
			// the object has not been requested yet, or the formatter is not an object formatter
			$criteria = $this->isKeepQuery() ? clone $this : $this;
			$stmt = $criteria
				->filterByPrimaryKey($key)
				->getSelectStatement($con);
			return $criteria->getFormatter()->init($criteria)->formatOne($stmt);
		}
	}

	/**
	 * Find objects by primary key
	 * <code>
	 * $objs = $c->findPks(array(12, 56, 832), $con);
	 * </code>
	 * @param     array $keys Primary keys to use for the query
	 * @param     PropelPDO $con an optional connection object
	 *
	 * @return    PropelObjectCollection|array|mixed the list of results, formatted by the current formatter
	 */
	public function findPks($keys, $con = null)
	{	
		$criteria = $this->isKeepQuery() ? clone $this : $this;
		return $this
			->filterByPrimaryKeys($keys)
			->find($con);
	}

	/**
	 * Filter the query by primary key
	 *
	 * @param     mixed $key Primary key to use for the query
	 *
	 * @return    TblleadsQuery The current query, for fluid interface
	 */
	public function filterByPrimaryKey($key)
	{
		return $this->addUsingAlias(TblleadsPeer::LEADID, $key, Criteria::EQUAL);
	}

	/**
	 * Filter the query by a list of primary keys
	 *
	 * @param     array $keys The list of primary key to use for the query
	 *
	 * @return    TblleadsQuery The current query, for fluid interface
	 */
	public function filterByPrimaryKeys($keys)
	{
		return $this->addUsingAlias(TblleadsPeer::LEADID, $keys, Criteria::IN);
	}

	/**
	 * Filter the query on the LeadID column
	 * 
	 * @param     int|array $leadID The value to use as filter.
	 *            Accepts an associative array('min' => $minValue, 'max' => $maxValue)
	 * @param     string $comparison Operator to use for the column comparison, defaults to Criteria::EQUAL
	 *
	 * @return    TblleadsQuery The current query, for fluid interface
	 */
	public function filterByLeadID($leadID = null, $comparison = null)
	{
		if (is_array($leadID) && null === $comparison) {
			$comparison = Criteria::IN;
		}
		return $this->addUsingAlias(TblleadsPeer::LEADID, $leadID, $comparison);
	}

	/**
	 * Filter the query on the FirstName column
	 * 
	 * @param     string $firstName The value to use as filter.
	 *            Accepts wildcards (* and % trigger a LIKE)
	 * @param     string $comparison Operator to use for the column comparison, defaults to Criteria::EQUAL
	 *
	 * @return    TblleadsQuery The current query, for fluid interface
	 */
	public function filterByFirstName($firstName = null, $comparison = null)
	{
		if (null === $comparison) {
			if (is_array($firstName)) {
				$comparison = Criteria::IN;
			} elseif (preg_match('/[\%\*]/', $firstName)) {
				$firstName = str_replace('*', '%', $firstName);
				$comparison = Criteria::LIKE;
			}
		}
		return $this->addUsingAlias(TblleadsPeer::FIRSTNAME, $firstName, $comparison);
	}

	/**
	 * Filter the query on the LastName column
	 * 
	 * @param     string $lastName The value to use as filter.
	 *            Accepts wildcards (* and % trigger a LIKE)
	 * @param     string $comparison Operator to use for the column comparison, defaults to Criteria::EQUAL
	 *
	 * @return    TblleadsQuery The current query, for fluid interface
	 */
	public function filterByLastName($lastName = null, $comparison = null)
	{
		if (null === $comparison) {
			if (is_array($lastName)) {
				$comparison = Criteria::IN;
			} elseif (preg_match('/[\%\*]/', $lastName)) {
				$lastName = str_replace('*', '%', $lastName);
				$comparison = Criteria::LIKE;
			}
		}
		return $this->addUsingAlias(TblleadsPeer::LASTNAME, $lastName, $comparison);
	}

	/**
	 * Filter the query on the EmailAddress column
	 * 
	 * @param     string $emailAddress The value to use as filter.
	 *            Accepts wildcards (* and % trigger a LIKE)
	 * @param     string $comparison Operator to use for the column comparison, defaults to Criteria::EQUAL
	 *
	 * @return    TblleadsQuery The current query, for fluid interface
	 */
	public function filterByEmailAddress($emailAddress = null, $comparison = null)
	{
		if (null === $comparison) {
			if (is_array($emailAddress)) {
				$comparison = Criteria::IN;
			} elseif (preg_match('/[\%\*]/', $emailAddress)) {
				$emailAddress = str_replace('*', '%', $emailAddress);
				$comparison = Criteria::LIKE;
			}
		}
		return $this->addUsingAlias(TblleadsPeer::EMAILADDRESS, $emailAddress, $comparison);
	}

	/**
	 * Filter the query on the HomePhone column
	 * 
	 * @param     string $homePhone The value to use as filter.
	 *            Accepts wildcards (* and % trigger a LIKE)
	 * @param     string $comparison Operator to use for the column comparison, defaults to Criteria::EQUAL
	 *
	 * @return    TblleadsQuery The current query, for fluid interface
	 */
	public function filterByHomePhone($homePhone = null, $comparison = null)
	{
		if (null === $comparison) {
			if (is_array($homePhone)) {
				$comparison = Criteria::IN;
			} elseif (preg_match('/[\%\*]/', $homePhone)) {
				$homePhone = str_replace('*', '%', $homePhone);
				$comparison = Criteria::LIKE;
			}
		}
		return $this->addUsingAlias(TblleadsPeer::HOMEPHONE, $homePhone, $comparison);
	}

	/**
	 * Filter the query on the WorkPhone column
	 * 
	 * @param     string $workPhone The value to use as filter.
	 *            Accepts wildcards (* and % trigger a LIKE)
	 * @param     string $comparison Operator to use for the column comparison, defaults to Criteria::EQUAL
	 *
	 * @return    TblleadsQuery The current query, for fluid interface
	 */
	public function filterByWorkPhone($workPhone = null, $comparison = null)
	{
		if (null === $comparison) {
			if (is_array($workPhone)) {
				$comparison = Criteria::IN;
			} elseif (preg_match('/[\%\*]/', $workPhone)) {
				$workPhone = str_replace('*', '%', $workPhone);
				$comparison = Criteria::LIKE;
			}
		}
		return $this->addUsingAlias(TblleadsPeer::WORKPHONE, $workPhone, $comparison);
	}

	/**
	 * Filter the query on the CellPhone column
	 * 
	 * @param     string $cellPhone The value to use as filter.
	 *            Accepts wildcards (* and % trigger a LIKE)
	 * @param     string $comparison Operator to use for the column comparison, defaults to Criteria::EQUAL
	 *
	 * @return    TblleadsQuery The current query, for fluid interface
	 */
	public function filterByCellPhone($cellPhone = null, $comparison = null)
	{
		if (null === $comparison) {
			if (is_array($cellPhone)) {
				$comparison = Criteria::IN;
			} elseif (preg_match('/[\%\*]/', $cellPhone)) {
				$cellPhone = str_replace('*', '%', $cellPhone);
				$comparison = Criteria::LIKE;
			}
		}
		return $this->addUsingAlias(TblleadsPeer::CELLPHONE, $cellPhone, $comparison);
	}

	/**
	 * Filter the query on the ShippingAddress1 column
	 * 
	 * @param     string $shippingAddress1 The value to use as filter.
	 *            Accepts wildcards (* and % trigger a LIKE)
	 * @param     string $comparison Operator to use for the column comparison, defaults to Criteria::EQUAL
	 *
	 * @return    TblleadsQuery The current query, for fluid interface
	 */
	public function filterByShippingAddress1($shippingAddress1 = null, $comparison = null)
	{
		if (null === $comparison) {
			if (is_array($shippingAddress1)) {
				$comparison = Criteria::IN;
			} elseif (preg_match('/[\%\*]/', $shippingAddress1)) {
				$shippingAddress1 = str_replace('*', '%', $shippingAddress1);
				$comparison = Criteria::LIKE;
			}
		}
		return $this->addUsingAlias(TblleadsPeer::SHIPPINGADDRESS1, $shippingAddress1, $comparison);
	}

	/**
	 * Filter the query on the ShippingAddress2 column
	 * 
	 * @param     string $shippingAddress2 The value to use as filter.
	 *            Accepts wildcards (* and % trigger a LIKE)
	 * @param     string $comparison Operator to use for the column comparison, defaults to Criteria::EQUAL
	 *
	 * @return    TblleadsQuery The current query, for fluid interface
	 */
	public function filterByShippingAddress2($shippingAddress2 = null, $comparison = null)
	{
		if (null === $comparison) {
			if (is_array($shippingAddress2)) {
				$comparison = Criteria::IN;
			} elseif (preg_match('/[\%\*]/', $shippingAddress2)) {
				$shippingAddress2 = str_replace('*', '%', $shippingAddress2);
				$comparison = Criteria::LIKE;
			}
		}
		return $this->addUsingAlias(TblleadsPeer::SHIPPINGADDRESS2, $shippingAddress2, $comparison);
	}

	/**
	 * Filter the query on the ShippingCity column
	 * 
	 * @param     string $shippingCity The value to use as filter.
	 *            Accepts wildcards (* and % trigger a LIKE)
	 * @param     string $comparison Operator to use for the column comparison, defaults to Criteria::EQUAL
	 *
	 * @return    TblleadsQuery The current query, for fluid interface
	 */
	public function filterByShippingCity($shippingCity = null, $comparison = null)
	{
		if (null === $comparison) {
			if (is_array($shippingCity)) {
				$comparison = Criteria::IN;
			} elseif (preg_match('/[\%\*]/', $shippingCity)) {
				$shippingCity = str_replace('*', '%', $shippingCity);
				$comparison = Criteria::LIKE;
			}
		}
		return $this->addUsingAlias(TblleadsPeer::SHIPPINGCITY, $shippingCity, $comparison);
	}

	/**
	 * Filter the query on the ShippingState column
	 * 
	 * @param     string $shippingState The value to use as filter.
	 *            Accepts wildcards (* and % trigger a LIKE)
	 * @param     string $comparison Operator to use for the column comparison, defaults to Criteria::EQUAL
	 *
	 * @return    TblleadsQuery The current query, for fluid interface
	 */
	public function filterByShippingState($shippingState = null, $comparison = null)
	{
		if (null === $comparison) {
			if (is_array($shippingState)) {
				$comparison = Criteria::IN;
			} elseif (preg_match('/[\%\*]/', $shippingState)) {
				$shippingState = str_replace('*', '%', $shippingState);
				$comparison = Criteria::LIKE;
			}
		}
		return $this->addUsingAlias(TblleadsPeer::SHIPPINGSTATE, $shippingState, $comparison);
	}

	/**
	 * Filter the query on the ShippingZip column
	 * 
	 * @param     string $shippingZip The value to use as filter.
	 *            Accepts wildcards (* and % trigger a LIKE)
	 * @param     string $comparison Operator to use for the column comparison, defaults to Criteria::EQUAL
	 *
	 * @return    TblleadsQuery The current query, for fluid interface
	 */
	public function filterByShippingZip($shippingZip = null, $comparison = null)
	{
		if (null === $comparison) {
			if (is_array($shippingZip)) {
				$comparison = Criteria::IN;
			} elseif (preg_match('/[\%\*]/', $shippingZip)) {
				$shippingZip = str_replace('*', '%', $shippingZip);
				$comparison = Criteria::LIKE;
			}
		}
		return $this->addUsingAlias(TblleadsPeer::SHIPPINGZIP, $shippingZip, $comparison);
	}

	/**
	 * Filter the query on the BillAddress1 column
	 * 
	 * @param     string $billAddress1 The value to use as filter.
	 *            Accepts wildcards (* and % trigger a LIKE)
	 * @param     string $comparison Operator to use for the column comparison, defaults to Criteria::EQUAL
	 *
	 * @return    TblleadsQuery The current query, for fluid interface
	 */
	public function filterByBillAddress1($billAddress1 = null, $comparison = null)
	{
		if (null === $comparison) {
			if (is_array($billAddress1)) {
				$comparison = Criteria::IN;
			} elseif (preg_match('/[\%\*]/', $billAddress1)) {
				$billAddress1 = str_replace('*', '%', $billAddress1);
				$comparison = Criteria::LIKE;
			}
		}
		return $this->addUsingAlias(TblleadsPeer::BILLADDRESS1, $billAddress1, $comparison);
	}

	/**
	 * Filter the query on the BillAddress2 column
	 * 
	 * @param     string $billAddress2 The value to use as filter.
	 *            Accepts wildcards (* and % trigger a LIKE)
	 * @param     string $comparison Operator to use for the column comparison, defaults to Criteria::EQUAL
	 *
	 * @return    TblleadsQuery The current query, for fluid interface
	 */
	public function filterByBillAddress2($billAddress2 = null, $comparison = null)
	{
		if (null === $comparison) {
			if (is_array($billAddress2)) {
				$comparison = Criteria::IN;
			} elseif (preg_match('/[\%\*]/', $billAddress2)) {
				$billAddress2 = str_replace('*', '%', $billAddress2);
				$comparison = Criteria::LIKE;
			}
		}
		return $this->addUsingAlias(TblleadsPeer::BILLADDRESS2, $billAddress2, $comparison);
	}

	/**
	 * Filter the query on the BillCity column
	 * 
	 * @param     string $billCity The value to use as filter.
	 *            Accepts wildcards (* and % trigger a LIKE)
	 * @param     string $comparison Operator to use for the column comparison, defaults to Criteria::EQUAL
	 *
	 * @return    TblleadsQuery The current query, for fluid interface
	 */
	public function filterByBillCity($billCity = null, $comparison = null)
	{
		if (null === $comparison) {
			if (is_array($billCity)) {
				$comparison = Criteria::IN;
			} elseif (preg_match('/[\%\*]/', $billCity)) {
				$billCity = str_replace('*', '%', $billCity);
				$comparison = Criteria::LIKE;
			}
		}
		return $this->addUsingAlias(TblleadsPeer::BILLCITY, $billCity, $comparison);
	}

	/**
	 * Filter the query on the BillState column
	 * 
	 * @param     string $billState The value to use as filter.
	 *            Accepts wildcards (* and % trigger a LIKE)
	 * @param     string $comparison Operator to use for the column comparison, defaults to Criteria::EQUAL
	 *
	 * @return    TblleadsQuery The current query, for fluid interface
	 */
	public function filterByBillState($billState = null, $comparison = null)
	{
		if (null === $comparison) {
			if (is_array($billState)) {
				$comparison = Criteria::IN;
			} elseif (preg_match('/[\%\*]/', $billState)) {
				$billState = str_replace('*', '%', $billState);
				$comparison = Criteria::LIKE;
			}
		}
		return $this->addUsingAlias(TblleadsPeer::BILLSTATE, $billState, $comparison);
	}

	/**
	 * Filter the query on the BillZip column
	 * 
	 * @param     string $billZip The value to use as filter.
	 *            Accepts wildcards (* and % trigger a LIKE)
	 * @param     string $comparison Operator to use for the column comparison, defaults to Criteria::EQUAL
	 *
	 * @return    TblleadsQuery The current query, for fluid interface
	 */
	public function filterByBillZip($billZip = null, $comparison = null)
	{
		if (null === $comparison) {
			if (is_array($billZip)) {
				$comparison = Criteria::IN;
			} elseif (preg_match('/[\%\*]/', $billZip)) {
				$billZip = str_replace('*', '%', $billZip);
				$comparison = Criteria::LIKE;
			}
		}
		return $this->addUsingAlias(TblleadsPeer::BILLZIP, $billZip, $comparison);
	}

	/**
	 * Filter the query on the CreatedDate column
	 * 
	 * @param     string|array $createdDate The value to use as filter.
	 *            Accepts an associative array('min' => $minValue, 'max' => $maxValue)
	 * @param     string $comparison Operator to use for the column comparison, defaults to Criteria::EQUAL
	 *
	 * @return    TblleadsQuery The current query, for fluid interface
	 */
	public function filterByCreatedDate($createdDate = null, $comparison = null)
	{
		if (is_array($createdDate)) {
			$useMinMax = false;
			if (isset($createdDate['min'])) {
				$this->addUsingAlias(TblleadsPeer::CREATEDDATE, $createdDate['min'], Criteria::GREATER_EQUAL);
				$useMinMax = true;
			}
			if (isset($createdDate['max'])) {
				$this->addUsingAlias(TblleadsPeer::CREATEDDATE, $createdDate['max'], Criteria::LESS_EQUAL);
				$useMinMax = true;
			}
			if ($useMinMax) {
				return $this;
			}
			if (null === $comparison) {
				$comparison = Criteria::IN;
			}
		}
		return $this->addUsingAlias(TblleadsPeer::CREATEDDATE, $createdDate, $comparison);
	}

	/**
	 * Filter the query on the IPAddress column
	 * 
	 * @param     string $iPAddress The value to use as filter.
	 *            Accepts wildcards (* and % trigger a LIKE)
	 * @param     string $comparison Operator to use for the column comparison, defaults to Criteria::EQUAL
	 *
	 * @return    TblleadsQuery The current query, for fluid interface
	 */
	public function filterByIPAddress($iPAddress = null, $comparison = null)
	{
		if (null === $comparison) {
			if (is_array($iPAddress)) {
				$comparison = Criteria::IN;
			} elseif (preg_match('/[\%\*]/', $iPAddress)) {
				$iPAddress = str_replace('*', '%', $iPAddress);
				$comparison = Criteria::LIKE;
			}
		}
		return $this->addUsingAlias(TblleadsPeer::IPADDRESS, $iPAddress, $comparison);
	}

	/**
	 * Filter the query on the PublisherID column
	 * 
	 * @param     int|array $publisherID The value to use as filter.
	 *            Accepts an associative array('min' => $minValue, 'max' => $maxValue)
	 * @param     string $comparison Operator to use for the column comparison, defaults to Criteria::EQUAL
	 *
	 * @return    TblleadsQuery The current query, for fluid interface
	 */
	public function filterByPublisherID($publisherID = null, $comparison = null)
	{
		if (is_array($publisherID)) {
			$useMinMax = false;
			if (isset($publisherID['min'])) {
				$this->addUsingAlias(TblleadsPeer::PUBLISHERID, $publisherID['min'], Criteria::GREATER_EQUAL);
				$useMinMax = true;
			}
			if (isset($publisherID['max'])) {
				$this->addUsingAlias(TblleadsPeer::PUBLISHERID, $publisherID['max'], Criteria::LESS_EQUAL);
				$useMinMax = true;
			}
			if ($useMinMax) {
				return $this;
			}
			if (null === $comparison) {
				$comparison = Criteria::IN;
			}
		}
		return $this->addUsingAlias(TblleadsPeer::PUBLISHERID, $publisherID, $comparison);
	}

	/**
	 * Filter the query on the SubID column
	 * 
	 * @param     string $subID The value to use as filter.
	 *            Accepts wildcards (* and % trigger a LIKE)
	 * @param     string $comparison Operator to use for the column comparison, defaults to Criteria::EQUAL
	 *
	 * @return    TblleadsQuery The current query, for fluid interface
	 */
	public function filterBySubID($subID = null, $comparison = null)
	{
		if (null === $comparison) {
			if (is_array($subID)) {
				$comparison = Criteria::IN;
			} elseif (preg_match('/[\%\*]/', $subID)) {
				$subID = str_replace('*', '%', $subID);
				$comparison = Criteria::LIKE;
			}
		}
		return $this->addUsingAlias(TblleadsPeer::SUBID, $subID, $comparison);
	}

	/**
	 * Filter the query on the CompanyID column
	 * 
	 * @param     int|array $companyID The value to use as filter.
	 *            Accepts an associative array('min' => $minValue, 'max' => $maxValue)
	 * @param     string $comparison Operator to use for the column comparison, defaults to Criteria::EQUAL
	 *
	 * @return    TblleadsQuery The current query, for fluid interface
	 */
	public function filterByCompanyID($companyID = null, $comparison = null)
	{
		if (is_array($companyID)) {
			$useMinMax = false;
			if (isset($companyID['min'])) {
				$this->addUsingAlias(TblleadsPeer::COMPANYID, $companyID['min'], Criteria::GREATER_EQUAL);
				$useMinMax = true;
			}
			if (isset($companyID['max'])) {
				$this->addUsingAlias(TblleadsPeer::COMPANYID, $companyID['max'], Criteria::LESS_EQUAL);
				$useMinMax = true;
			}
			if ($useMinMax) {
				return $this;
			}
			if (null === $comparison) {
				$comparison = Criteria::IN;
			}
		}
		return $this->addUsingAlias(TblleadsPeer::COMPANYID, $companyID, $comparison);
	}

	/**
	 * Filter the query on the ClickID column
	 * 
	 * @param     int|array $clickID The value to use as filter.
	 *            Accepts an associative array('min' => $minValue, 'max' => $maxValue)
	 * @param     string $comparison Operator to use for the column comparison, defaults to Criteria::EQUAL
	 *
	 * @return    TblleadsQuery The current query, for fluid interface
	 */
	public function filterByClickID($clickID = null, $comparison = null)
	{
		if (is_array($clickID)) {
			$useMinMax = false;
			if (isset($clickID['min'])) {
				$this->addUsingAlias(TblleadsPeer::CLICKID, $clickID['min'], Criteria::GREATER_EQUAL);
				$useMinMax = true;
			}
			if (isset($clickID['max'])) {
				$this->addUsingAlias(TblleadsPeer::CLICKID, $clickID['max'], Criteria::LESS_EQUAL);
				$useMinMax = true;
			}
			if ($useMinMax) {
				return $this;
			}
			if (null === $comparison) {
				$comparison = Criteria::IN;
			}
		}
		return $this->addUsingAlias(TblleadsPeer::CLICKID, $clickID, $comparison);
	}

	/**
	 * Filter the query on the LandingPageID column
	 * 
	 * @param     int|array $landingPageID The value to use as filter.
	 *            Accepts an associative array('min' => $minValue, 'max' => $maxValue)
	 * @param     string $comparison Operator to use for the column comparison, defaults to Criteria::EQUAL
	 *
	 * @return    TblleadsQuery The current query, for fluid interface
	 */
	public function filterByLandingPageID($landingPageID = null, $comparison = null)
	{
		if (is_array($landingPageID)) {
			$useMinMax = false;
			if (isset($landingPageID['min'])) {
				$this->addUsingAlias(TblleadsPeer::LANDINGPAGEID, $landingPageID['min'], Criteria::GREATER_EQUAL);
				$useMinMax = true;
			}
			if (isset($landingPageID['max'])) {
				$this->addUsingAlias(TblleadsPeer::LANDINGPAGEID, $landingPageID['max'], Criteria::LESS_EQUAL);
				$useMinMax = true;
			}
			if ($useMinMax) {
				return $this;
			}
			if (null === $comparison) {
				$comparison = Criteria::IN;
			}
		}
		return $this->addUsingAlias(TblleadsPeer::LANDINGPAGEID, $landingPageID, $comparison);
	}

	/**
	 * Filter the query on the ProductID column
	 * 
	 * @param     int|array $productID The value to use as filter.
	 *            Accepts an associative array('min' => $minValue, 'max' => $maxValue)
	 * @param     string $comparison Operator to use for the column comparison, defaults to Criteria::EQUAL
	 *
	 * @return    TblleadsQuery The current query, for fluid interface
	 */
	public function filterByProductID($productID = null, $comparison = null)
	{
		if (is_array($productID)) {
			$useMinMax = false;
			if (isset($productID['min'])) {
				$this->addUsingAlias(TblleadsPeer::PRODUCTID, $productID['min'], Criteria::GREATER_EQUAL);
				$useMinMax = true;
			}
			if (isset($productID['max'])) {
				$this->addUsingAlias(TblleadsPeer::PRODUCTID, $productID['max'], Criteria::LESS_EQUAL);
				$useMinMax = true;
			}
			if ($useMinMax) {
				return $this;
			}
			if (null === $comparison) {
				$comparison = Criteria::IN;
			}
		}
		return $this->addUsingAlias(TblleadsPeer::PRODUCTID, $productID, $comparison);
	}

	/**
	 * Filter the query on the CampaignID column
	 * 
	 * @param     int|array $campaignID The value to use as filter.
	 *            Accepts an associative array('min' => $minValue, 'max' => $maxValue)
	 * @param     string $comparison Operator to use for the column comparison, defaults to Criteria::EQUAL
	 *
	 * @return    TblleadsQuery The current query, for fluid interface
	 */
	public function filterByCampaignID($campaignID = null, $comparison = null)
	{
		if (is_array($campaignID)) {
			$useMinMax = false;
			if (isset($campaignID['min'])) {
				$this->addUsingAlias(TblleadsPeer::CAMPAIGNID, $campaignID['min'], Criteria::GREATER_EQUAL);
				$useMinMax = true;
			}
			if (isset($campaignID['max'])) {
				$this->addUsingAlias(TblleadsPeer::CAMPAIGNID, $campaignID['max'], Criteria::LESS_EQUAL);
				$useMinMax = true;
			}
			if ($useMinMax) {
				return $this;
			}
			if (null === $comparison) {
				$comparison = Criteria::IN;
			}
		}
		return $this->addUsingAlias(TblleadsPeer::CAMPAIGNID, $campaignID, $comparison);
	}

	/**
	 * Filter the query on the Health column
	 * 
	 * @param     string $health The value to use as filter.
	 *            Accepts wildcards (* and % trigger a LIKE)
	 * @param     string $comparison Operator to use for the column comparison, defaults to Criteria::EQUAL
	 *
	 * @return    TblleadsQuery The current query, for fluid interface
	 */
	public function filterByHealth($health = null, $comparison = null)
	{
		if (null === $comparison) {
			if (is_array($health)) {
				$comparison = Criteria::IN;
			} elseif (preg_match('/[\%\*]/', $health)) {
				$health = str_replace('*', '%', $health);
				$comparison = Criteria::LIKE;
			}
		}
		return $this->addUsingAlias(TblleadsPeer::HEALTH, $health, $comparison);
	}

	/**
	 * Filter the query on the ReferCompanyID column
	 * 
	 * @param     int|array $referCompanyID The value to use as filter.
	 *            Accepts an associative array('min' => $minValue, 'max' => $maxValue)
	 * @param     string $comparison Operator to use for the column comparison, defaults to Criteria::EQUAL
	 *
	 * @return    TblleadsQuery The current query, for fluid interface
	 */
	public function filterByReferCompanyID($referCompanyID = null, $comparison = null)
	{
		if (is_array($referCompanyID)) {
			$useMinMax = false;
			if (isset($referCompanyID['min'])) {
				$this->addUsingAlias(TblleadsPeer::REFERCOMPANYID, $referCompanyID['min'], Criteria::GREATER_EQUAL);
				$useMinMax = true;
			}
			if (isset($referCompanyID['max'])) {
				$this->addUsingAlias(TblleadsPeer::REFERCOMPANYID, $referCompanyID['max'], Criteria::LESS_EQUAL);
				$useMinMax = true;
			}
			if ($useMinMax) {
				return $this;
			}
			if (null === $comparison) {
				$comparison = Criteria::IN;
			}
		}
		return $this->addUsingAlias(TblleadsPeer::REFERCOMPANYID, $referCompanyID, $comparison);
	}

	/**
	 * Filter the query on the ShippingCountry column
	 * 
	 * @param     string $shippingCountry The value to use as filter.
	 *            Accepts wildcards (* and % trigger a LIKE)
	 * @param     string $comparison Operator to use for the column comparison, defaults to Criteria::EQUAL
	 *
	 * @return    TblleadsQuery The current query, for fluid interface
	 */
	public function filterByShippingCountry($shippingCountry = null, $comparison = null)
	{
		if (null === $comparison) {
			if (is_array($shippingCountry)) {
				$comparison = Criteria::IN;
			} elseif (preg_match('/[\%\*]/', $shippingCountry)) {
				$shippingCountry = str_replace('*', '%', $shippingCountry);
				$comparison = Criteria::LIKE;
			}
		}
		return $this->addUsingAlias(TblleadsPeer::SHIPPINGCOUNTRY, $shippingCountry, $comparison);
	}

	/**
	 * Filter the query on the Status column
	 * 
	 * @param     string $status The value to use as filter.
	 *            Accepts wildcards (* and % trigger a LIKE)
	 * @param     string $comparison Operator to use for the column comparison, defaults to Criteria::EQUAL
	 *
	 * @return    TblleadsQuery The current query, for fluid interface
	 */
	public function filterByStatus($status = null, $comparison = null)
	{
		if (null === $comparison) {
			if (is_array($status)) {
				$comparison = Criteria::IN;
			} elseif (preg_match('/[\%\*]/', $status)) {
				$status = str_replace('*', '%', $status);
				$comparison = Criteria::LIKE;
			}
		}
		return $this->addUsingAlias(TblleadsPeer::STATUS, $status, $comparison);
	}

	/**
	 * Filter the query on the StatusDate column
	 * 
	 * @param     string|array $statusDate The value to use as filter.
	 *            Accepts an associative array('min' => $minValue, 'max' => $maxValue)
	 * @param     string $comparison Operator to use for the column comparison, defaults to Criteria::EQUAL
	 *
	 * @return    TblleadsQuery The current query, for fluid interface
	 */
	public function filterByStatusDate($statusDate = null, $comparison = null)
	{
		if (is_array($statusDate)) {
			$useMinMax = false;
			if (isset($statusDate['min'])) {
				$this->addUsingAlias(TblleadsPeer::STATUSDATE, $statusDate['min'], Criteria::GREATER_EQUAL);
				$useMinMax = true;
			}
			if (isset($statusDate['max'])) {
				$this->addUsingAlias(TblleadsPeer::STATUSDATE, $statusDate['max'], Criteria::LESS_EQUAL);
				$useMinMax = true;
			}
			if ($useMinMax) {
				return $this;
			}
			if (null === $comparison) {
				$comparison = Criteria::IN;
			}
		}
		return $this->addUsingAlias(TblleadsPeer::STATUSDATE, $statusDate, $comparison);
	}

	/**
	 * Filter the query on the CompanyName column
	 * 
	 * @param     string $companyName The value to use as filter.
	 *            Accepts wildcards (* and % trigger a LIKE)
	 * @param     string $comparison Operator to use for the column comparison, defaults to Criteria::EQUAL
	 *
	 * @return    TblleadsQuery The current query, for fluid interface
	 */
	public function filterByCompanyName($companyName = null, $comparison = null)
	{
		if (null === $comparison) {
			if (is_array($companyName)) {
				$comparison = Criteria::IN;
			} elseif (preg_match('/[\%\*]/', $companyName)) {
				$companyName = str_replace('*', '%', $companyName);
				$comparison = Criteria::LIKE;
			}
		}
		return $this->addUsingAlias(TblleadsPeer::COMPANYNAME, $companyName, $comparison);
	}

	/**
	 * Filter the query on the CSUserID column
	 * 
	 * @param     int|array $cSUserID The value to use as filter.
	 *            Accepts an associative array('min' => $minValue, 'max' => $maxValue)
	 * @param     string $comparison Operator to use for the column comparison, defaults to Criteria::EQUAL
	 *
	 * @return    TblleadsQuery The current query, for fluid interface
	 */
	public function filterByCSUserID($cSUserID = null, $comparison = null)
	{
		if (is_array($cSUserID)) {
			$useMinMax = false;
			if (isset($cSUserID['min'])) {
				$this->addUsingAlias(TblleadsPeer::CSUSERID, $cSUserID['min'], Criteria::GREATER_EQUAL);
				$useMinMax = true;
			}
			if (isset($cSUserID['max'])) {
				$this->addUsingAlias(TblleadsPeer::CSUSERID, $cSUserID['max'], Criteria::LESS_EQUAL);
				$useMinMax = true;
			}
			if ($useMinMax) {
				return $this;
			}
			if (null === $comparison) {
				$comparison = Criteria::IN;
			}
		}
		return $this->addUsingAlias(TblleadsPeer::CSUSERID, $cSUserID, $comparison);
	}

	/**
	 * Filter the query on the CloseUserID column
	 * 
	 * @param     int|array $closeUserID The value to use as filter.
	 *            Accepts an associative array('min' => $minValue, 'max' => $maxValue)
	 * @param     string $comparison Operator to use for the column comparison, defaults to Criteria::EQUAL
	 *
	 * @return    TblleadsQuery The current query, for fluid interface
	 */
	public function filterByCloseUserID($closeUserID = null, $comparison = null)
	{
		if (is_array($closeUserID)) {
			$useMinMax = false;
			if (isset($closeUserID['min'])) {
				$this->addUsingAlias(TblleadsPeer::CLOSEUSERID, $closeUserID['min'], Criteria::GREATER_EQUAL);
				$useMinMax = true;
			}
			if (isset($closeUserID['max'])) {
				$this->addUsingAlias(TblleadsPeer::CLOSEUSERID, $closeUserID['max'], Criteria::LESS_EQUAL);
				$useMinMax = true;
			}
			if ($useMinMax) {
				return $this;
			}
			if (null === $comparison) {
				$comparison = Criteria::IN;
			}
		}
		return $this->addUsingAlias(TblleadsPeer::CLOSEUSERID, $closeUserID, $comparison);
	}

	/**
	 * Filter the query on the Disposition column
	 * 
	 * @param     int|array $disposition The value to use as filter.
	 *            Accepts an associative array('min' => $minValue, 'max' => $maxValue)
	 * @param     string $comparison Operator to use for the column comparison, defaults to Criteria::EQUAL
	 *
	 * @return    TblleadsQuery The current query, for fluid interface
	 */
	public function filterByDisposition($disposition = null, $comparison = null)
	{
		if (is_array($disposition)) {
			$useMinMax = false;
			if (isset($disposition['min'])) {
				$this->addUsingAlias(TblleadsPeer::DISPOSITION, $disposition['min'], Criteria::GREATER_EQUAL);
				$useMinMax = true;
			}
			if (isset($disposition['max'])) {
				$this->addUsingAlias(TblleadsPeer::DISPOSITION, $disposition['max'], Criteria::LESS_EQUAL);
				$useMinMax = true;
			}
			if ($useMinMax) {
				return $this;
			}
			if (null === $comparison) {
				$comparison = Criteria::IN;
			}
		}
		return $this->addUsingAlias(TblleadsPeer::DISPOSITION, $disposition, $comparison);
	}

	/**
	 * Filter the query on the InitialDisposition column
	 * 
	 * @param     int|array $initialDisposition The value to use as filter.
	 *            Accepts an associative array('min' => $minValue, 'max' => $maxValue)
	 * @param     string $comparison Operator to use for the column comparison, defaults to Criteria::EQUAL
	 *
	 * @return    TblleadsQuery The current query, for fluid interface
	 */
	public function filterByInitialDisposition($initialDisposition = null, $comparison = null)
	{
		if (is_array($initialDisposition)) {
			$useMinMax = false;
			if (isset($initialDisposition['min'])) {
				$this->addUsingAlias(TblleadsPeer::INITIALDISPOSITION, $initialDisposition['min'], Criteria::GREATER_EQUAL);
				$useMinMax = true;
			}
			if (isset($initialDisposition['max'])) {
				$this->addUsingAlias(TblleadsPeer::INITIALDISPOSITION, $initialDisposition['max'], Criteria::LESS_EQUAL);
				$useMinMax = true;
			}
			if ($useMinMax) {
				return $this;
			}
			if (null === $comparison) {
				$comparison = Criteria::IN;
			}
		}
		return $this->addUsingAlias(TblleadsPeer::INITIALDISPOSITION, $initialDisposition, $comparison);
	}

	/**
	 * Filter the query on the LastModifiedDate column
	 * 
	 * @param     string|array $lastModifiedDate The value to use as filter.
	 *            Accepts an associative array('min' => $minValue, 'max' => $maxValue)
	 * @param     string $comparison Operator to use for the column comparison, defaults to Criteria::EQUAL
	 *
	 * @return    TblleadsQuery The current query, for fluid interface
	 */
	public function filterByLastModifiedDate($lastModifiedDate = null, $comparison = null)
	{
		if (is_array($lastModifiedDate)) {
			$useMinMax = false;
			if (isset($lastModifiedDate['min'])) {
				$this->addUsingAlias(TblleadsPeer::LASTMODIFIEDDATE, $lastModifiedDate['min'], Criteria::GREATER_EQUAL);
				$useMinMax = true;
			}
			if (isset($lastModifiedDate['max'])) {
				$this->addUsingAlias(TblleadsPeer::LASTMODIFIEDDATE, $lastModifiedDate['max'], Criteria::LESS_EQUAL);
				$useMinMax = true;
			}
			if ($useMinMax) {
				return $this;
			}
			if (null === $comparison) {
				$comparison = Criteria::IN;
			}
		}
		return $this->addUsingAlias(TblleadsPeer::LASTMODIFIEDDATE, $lastModifiedDate, $comparison);
	}

	/**
	 * Filter the query on the PatientName column
	 * 
	 * @param     string $patientName The value to use as filter.
	 *            Accepts wildcards (* and % trigger a LIKE)
	 * @param     string $comparison Operator to use for the column comparison, defaults to Criteria::EQUAL
	 *
	 * @return    TblleadsQuery The current query, for fluid interface
	 */
	public function filterByPatientName($patientName = null, $comparison = null)
	{
		if (null === $comparison) {
			if (is_array($patientName)) {
				$comparison = Criteria::IN;
			} elseif (preg_match('/[\%\*]/', $patientName)) {
				$patientName = str_replace('*', '%', $patientName);
				$comparison = Criteria::LIKE;
			}
		}
		return $this->addUsingAlias(TblleadsPeer::PATIENTNAME, $patientName, $comparison);
	}

	/**
	 * Filter the query on the PatientAge column
	 * 
	 * @param     int|array $patientAge The value to use as filter.
	 *            Accepts an associative array('min' => $minValue, 'max' => $maxValue)
	 * @param     string $comparison Operator to use for the column comparison, defaults to Criteria::EQUAL
	 *
	 * @return    TblleadsQuery The current query, for fluid interface
	 */
	public function filterByPatientAge($patientAge = null, $comparison = null)
	{
		if (is_array($patientAge)) {
			$useMinMax = false;
			if (isset($patientAge['min'])) {
				$this->addUsingAlias(TblleadsPeer::PATIENTAGE, $patientAge['min'], Criteria::GREATER_EQUAL);
				$useMinMax = true;
			}
			if (isset($patientAge['max'])) {
				$this->addUsingAlias(TblleadsPeer::PATIENTAGE, $patientAge['max'], Criteria::LESS_EQUAL);
				$useMinMax = true;
			}
			if ($useMinMax) {
				return $this;
			}
			if (null === $comparison) {
				$comparison = Criteria::IN;
			}
		}
		return $this->addUsingAlias(TblleadsPeer::PATIENTAGE, $patientAge, $comparison);
	}

	/**
	 * Filter the query on the PatientDOB column
	 * 
	 * @param     string $patientDOB The value to use as filter.
	 *            Accepts wildcards (* and % trigger a LIKE)
	 * @param     string $comparison Operator to use for the column comparison, defaults to Criteria::EQUAL
	 *
	 * @return    TblleadsQuery The current query, for fluid interface
	 */
	public function filterByPatientDOB($patientDOB = null, $comparison = null)
	{
		if (null === $comparison) {
			if (is_array($patientDOB)) {
				$comparison = Criteria::IN;
			} elseif (preg_match('/[\%\*]/', $patientDOB)) {
				$patientDOB = str_replace('*', '%', $patientDOB);
				$comparison = Criteria::LIKE;
			}
		}
		return $this->addUsingAlias(TblleadsPeer::PATIENTDOB, $patientDOB, $comparison);
	}

	/**
	 * Filter the query on the PatientGender column
	 * 
	 * @param     string $patientGender The value to use as filter.
	 *            Accepts wildcards (* and % trigger a LIKE)
	 * @param     string $comparison Operator to use for the column comparison, defaults to Criteria::EQUAL
	 *
	 * @return    TblleadsQuery The current query, for fluid interface
	 */
	public function filterByPatientGender($patientGender = null, $comparison = null)
	{
		if (null === $comparison) {
			if (is_array($patientGender)) {
				$comparison = Criteria::IN;
			} elseif (preg_match('/[\%\*]/', $patientGender)) {
				$patientGender = str_replace('*', '%', $patientGender);
				$comparison = Criteria::LIKE;
			}
		}
		return $this->addUsingAlias(TblleadsPeer::PATIENTGENDER, $patientGender, $comparison);
	}

	/**
	 * Filter the query on the InsuranceProvider column
	 * 
	 * @param     string $insuranceProvider The value to use as filter.
	 *            Accepts wildcards (* and % trigger a LIKE)
	 * @param     string $comparison Operator to use for the column comparison, defaults to Criteria::EQUAL
	 *
	 * @return    TblleadsQuery The current query, for fluid interface
	 */
	public function filterByInsuranceProvider($insuranceProvider = null, $comparison = null)
	{
		if (null === $comparison) {
			if (is_array($insuranceProvider)) {
				$comparison = Criteria::IN;
			} elseif (preg_match('/[\%\*]/', $insuranceProvider)) {
				$insuranceProvider = str_replace('*', '%', $insuranceProvider);
				$comparison = Criteria::LIKE;
			}
		}
		return $this->addUsingAlias(TblleadsPeer::INSURANCEPROVIDER, $insuranceProvider, $comparison);
	}

	/**
	 * Filter the query on the Medications column
	 * 
	 * @param     string $medications The value to use as filter.
	 *            Accepts wildcards (* and % trigger a LIKE)
	 * @param     string $comparison Operator to use for the column comparison, defaults to Criteria::EQUAL
	 *
	 * @return    TblleadsQuery The current query, for fluid interface
	 */
	public function filterByMedications($medications = null, $comparison = null)
	{
		if (null === $comparison) {
			if (is_array($medications)) {
				$comparison = Criteria::IN;
			} elseif (preg_match('/[\%\*]/', $medications)) {
				$medications = str_replace('*', '%', $medications);
				$comparison = Criteria::LIKE;
			}
		}
		return $this->addUsingAlias(TblleadsPeer::MEDICATIONS, $medications, $comparison);
	}

	/**
	 * Filter the query on the Diagnosis column
	 * 
	 * @param     string $diagnosis The value to use as filter.
	 *            Accepts wildcards (* and % trigger a LIKE)
	 * @param     string $comparison Operator to use for the column comparison, defaults to Criteria::EQUAL
	 *
	 * @return    TblleadsQuery The current query, for fluid interface
	 */
	public function filterByDiagnosis($diagnosis = null, $comparison = null)
	{
		if (null === $comparison) {
			if (is_array($diagnosis)) {
				$comparison = Criteria::IN;
			} elseif (preg_match('/[\%\*]/', $diagnosis)) {
				$diagnosis = str_replace('*', '%', $diagnosis);
				$comparison = Criteria::LIKE;
			}
		}
		return $this->addUsingAlias(TblleadsPeer::DIAGNOSIS, $diagnosis, $comparison);
	}

	/**
	 * Filter the query on the Behaviors column
	 * 
	 * @param     string $behaviors The value to use as filter.
	 *            Accepts wildcards (* and % trigger a LIKE)
	 * @param     string $comparison Operator to use for the column comparison, defaults to Criteria::EQUAL
	 *
	 * @return    TblleadsQuery The current query, for fluid interface
	 */
	public function filterByBehaviors($behaviors = null, $comparison = null)
	{
		if (null === $comparison) {
			if (is_array($behaviors)) {
				$comparison = Criteria::IN;
			} elseif (preg_match('/[\%\*]/', $behaviors)) {
				$behaviors = str_replace('*', '%', $behaviors);
				$comparison = Criteria::LIKE;
			}
		}
		return $this->addUsingAlias(TblleadsPeer::BEHAVIORS, $behaviors, $comparison);
	}

	/**
	 * Filter the query on the PastTreatments column
	 * 
	 * @param     string $pastTreatments The value to use as filter.
	 *            Accepts wildcards (* and % trigger a LIKE)
	 * @param     string $comparison Operator to use for the column comparison, defaults to Criteria::EQUAL
	 *
	 * @return    TblleadsQuery The current query, for fluid interface
	 */
	public function filterByPastTreatments($pastTreatments = null, $comparison = null)
	{
		if (null === $comparison) {
			if (is_array($pastTreatments)) {
				$comparison = Criteria::IN;
			} elseif (preg_match('/[\%\*]/', $pastTreatments)) {
				$pastTreatments = str_replace('*', '%', $pastTreatments);
				$comparison = Criteria::LIKE;
			}
		}
		return $this->addUsingAlias(TblleadsPeer::PASTTREATMENTS, $pastTreatments, $comparison);
	}

	/**
	 * Filter the query on the TreatmentResponse column
	 * 
	 * @param     string $treatmentResponse The value to use as filter.
	 *            Accepts wildcards (* and % trigger a LIKE)
	 * @param     string $comparison Operator to use for the column comparison, defaults to Criteria::EQUAL
	 *
	 * @return    TblleadsQuery The current query, for fluid interface
	 */
	public function filterByTreatmentResponse($treatmentResponse = null, $comparison = null)
	{
		if (null === $comparison) {
			if (is_array($treatmentResponse)) {
				$comparison = Criteria::IN;
			} elseif (preg_match('/[\%\*]/', $treatmentResponse)) {
				$treatmentResponse = str_replace('*', '%', $treatmentResponse);
				$comparison = Criteria::LIKE;
			}
		}
		return $this->addUsingAlias(TblleadsPeer::TREATMENTRESPONSE, $treatmentResponse, $comparison);
	}

	/**
	 * Filter the query on the PastTrauma column
	 * 
	 * @param     string $pastTrauma The value to use as filter.
	 *            Accepts wildcards (* and % trigger a LIKE)
	 * @param     string $comparison Operator to use for the column comparison, defaults to Criteria::EQUAL
	 *
	 * @return    TblleadsQuery The current query, for fluid interface
	 */
	public function filterByPastTrauma($pastTrauma = null, $comparison = null)
	{
		if (null === $comparison) {
			if (is_array($pastTrauma)) {
				$comparison = Criteria::IN;
			} elseif (preg_match('/[\%\*]/', $pastTrauma)) {
				$pastTrauma = str_replace('*', '%', $pastTrauma);
				$comparison = Criteria::LIKE;
			}
		}
		return $this->addUsingAlias(TblleadsPeer::PASTTRAUMA, $pastTrauma, $comparison);
	}

	/**
	 * Filter the query on the IsAdopted column
	 * 
	 * @param     int|array $isAdopted The value to use as filter.
	 *            Accepts an associative array('min' => $minValue, 'max' => $maxValue)
	 * @param     string $comparison Operator to use for the column comparison, defaults to Criteria::EQUAL
	 *
	 * @return    TblleadsQuery The current query, for fluid interface
	 */
	public function filterByIsAdopted($isAdopted = null, $comparison = null)
	{
		if (is_array($isAdopted)) {
			$useMinMax = false;
			if (isset($isAdopted['min'])) {
				$this->addUsingAlias(TblleadsPeer::ISADOPTED, $isAdopted['min'], Criteria::GREATER_EQUAL);
				$useMinMax = true;
			}
			if (isset($isAdopted['max'])) {
				$this->addUsingAlias(TblleadsPeer::ISADOPTED, $isAdopted['max'], Criteria::LESS_EQUAL);
				$useMinMax = true;
			}
			if ($useMinMax) {
				return $this;
			}
			if (null === $comparison) {
				$comparison = Criteria::IN;
			}
		}
		return $this->addUsingAlias(TblleadsPeer::ISADOPTED, $isAdopted, $comparison);
	}

	/**
	 * Filter the query on the Grades column
	 * 
	 * @param     string $grades The value to use as filter.
	 *            Accepts wildcards (* and % trigger a LIKE)
	 * @param     string $comparison Operator to use for the column comparison, defaults to Criteria::EQUAL
	 *
	 * @return    TblleadsQuery The current query, for fluid interface
	 */
	public function filterByGrades($grades = null, $comparison = null)
	{
		if (null === $comparison) {
			if (is_array($grades)) {
				$comparison = Criteria::IN;
			} elseif (preg_match('/[\%\*]/', $grades)) {
				$grades = str_replace('*', '%', $grades);
				$comparison = Criteria::LIKE;
			}
		}
		return $this->addUsingAlias(TblleadsPeer::GRADES, $grades, $comparison);
	}

	/**
	 * Filter the query on the IsDrugUse column
	 * 
	 * @param     int|array $isDrugUse The value to use as filter.
	 *            Accepts an associative array('min' => $minValue, 'max' => $maxValue)
	 * @param     string $comparison Operator to use for the column comparison, defaults to Criteria::EQUAL
	 *
	 * @return    TblleadsQuery The current query, for fluid interface
	 */
	public function filterByIsDrugUse($isDrugUse = null, $comparison = null)
	{
		if (is_array($isDrugUse)) {
			$useMinMax = false;
			if (isset($isDrugUse['min'])) {
				$this->addUsingAlias(TblleadsPeer::ISDRUGUSE, $isDrugUse['min'], Criteria::GREATER_EQUAL);
				$useMinMax = true;
			}
			if (isset($isDrugUse['max'])) {
				$this->addUsingAlias(TblleadsPeer::ISDRUGUSE, $isDrugUse['max'], Criteria::LESS_EQUAL);
				$useMinMax = true;
			}
			if ($useMinMax) {
				return $this;
			}
			if (null === $comparison) {
				$comparison = Criteria::IN;
			}
		}
		return $this->addUsingAlias(TblleadsPeer::ISDRUGUSE, $isDrugUse, $comparison);
	}

	/**
	 * Filter the query on the IsSexuallyActive column
	 * 
	 * @param     int|array $isSexuallyActive The value to use as filter.
	 *            Accepts an associative array('min' => $minValue, 'max' => $maxValue)
	 * @param     string $comparison Operator to use for the column comparison, defaults to Criteria::EQUAL
	 *
	 * @return    TblleadsQuery The current query, for fluid interface
	 */
	public function filterByIsSexuallyActive($isSexuallyActive = null, $comparison = null)
	{
		if (is_array($isSexuallyActive)) {
			$useMinMax = false;
			if (isset($isSexuallyActive['min'])) {
				$this->addUsingAlias(TblleadsPeer::ISSEXUALLYACTIVE, $isSexuallyActive['min'], Criteria::GREATER_EQUAL);
				$useMinMax = true;
			}
			if (isset($isSexuallyActive['max'])) {
				$this->addUsingAlias(TblleadsPeer::ISSEXUALLYACTIVE, $isSexuallyActive['max'], Criteria::LESS_EQUAL);
				$useMinMax = true;
			}
			if ($useMinMax) {
				return $this;
			}
			if (null === $comparison) {
				$comparison = Criteria::IN;
			}
		}
		return $this->addUsingAlias(TblleadsPeer::ISSEXUALLYACTIVE, $isSexuallyActive, $comparison);
	}

	/**
	 * Filter the query on the IsViolent column
	 * 
	 * @param     int|array $isViolent The value to use as filter.
	 *            Accepts an associative array('min' => $minValue, 'max' => $maxValue)
	 * @param     string $comparison Operator to use for the column comparison, defaults to Criteria::EQUAL
	 *
	 * @return    TblleadsQuery The current query, for fluid interface
	 */
	public function filterByIsViolent($isViolent = null, $comparison = null)
	{
		if (is_array($isViolent)) {
			$useMinMax = false;
			if (isset($isViolent['min'])) {
				$this->addUsingAlias(TblleadsPeer::ISVIOLENT, $isViolent['min'], Criteria::GREATER_EQUAL);
				$useMinMax = true;
			}
			if (isset($isViolent['max'])) {
				$this->addUsingAlias(TblleadsPeer::ISVIOLENT, $isViolent['max'], Criteria::LESS_EQUAL);
				$useMinMax = true;
			}
			if ($useMinMax) {
				return $this;
			}
			if (null === $comparison) {
				$comparison = Criteria::IN;
			}
		}
		return $this->addUsingAlias(TblleadsPeer::ISVIOLENT, $isViolent, $comparison);
	}

	/**
	 * Filter the query on the IsCourtOrdered column
	 * 
	 * @param     int|array $isCourtOrdered The value to use as filter.
	 *            Accepts an associative array('min' => $minValue, 'max' => $maxValue)
	 * @param     string $comparison Operator to use for the column comparison, defaults to Criteria::EQUAL
	 *
	 * @return    TblleadsQuery The current query, for fluid interface
	 */
	public function filterByIsCourtOrdered($isCourtOrdered = null, $comparison = null)
	{
		if (is_array($isCourtOrdered)) {
			$useMinMax = false;
			if (isset($isCourtOrdered['min'])) {
				$this->addUsingAlias(TblleadsPeer::ISCOURTORDERED, $isCourtOrdered['min'], Criteria::GREATER_EQUAL);
				$useMinMax = true;
			}
			if (isset($isCourtOrdered['max'])) {
				$this->addUsingAlias(TblleadsPeer::ISCOURTORDERED, $isCourtOrdered['max'], Criteria::LESS_EQUAL);
				$useMinMax = true;
			}
			if ($useMinMax) {
				return $this;
			}
			if (null === $comparison) {
				$comparison = Criteria::IN;
			}
		}
		return $this->addUsingAlias(TblleadsPeer::ISCOURTORDERED, $isCourtOrdered, $comparison);
	}

	/**
	 * Filter the query on the CriminalRecord column
	 * 
	 * @param     string $criminalRecord The value to use as filter.
	 *            Accepts wildcards (* and % trigger a LIKE)
	 * @param     string $comparison Operator to use for the column comparison, defaults to Criteria::EQUAL
	 *
	 * @return    TblleadsQuery The current query, for fluid interface
	 */
	public function filterByCriminalRecord($criminalRecord = null, $comparison = null)
	{
		if (null === $comparison) {
			if (is_array($criminalRecord)) {
				$comparison = Criteria::IN;
			} elseif (preg_match('/[\%\*]/', $criminalRecord)) {
				$criminalRecord = str_replace('*', '%', $criminalRecord);
				$comparison = Criteria::LIKE;
			}
		}
		return $this->addUsingAlias(TblleadsPeer::CRIMINALRECORD, $criminalRecord, $comparison);
	}

	/**
	 * Filter the query on the NextCourtDate column
	 * 
	 * @param     string $nextCourtDate The value to use as filter.
	 *            Accepts wildcards (* and % trigger a LIKE)
	 * @param     string $comparison Operator to use for the column comparison, defaults to Criteria::EQUAL
	 *
	 * @return    TblleadsQuery The current query, for fluid interface
	 */
	public function filterByNextCourtDate($nextCourtDate = null, $comparison = null)
	{
		if (null === $comparison) {
			if (is_array($nextCourtDate)) {
				$comparison = Criteria::IN;
			} elseif (preg_match('/[\%\*]/', $nextCourtDate)) {
				$nextCourtDate = str_replace('*', '%', $nextCourtDate);
				$comparison = Criteria::LIKE;
			}
		}
		return $this->addUsingAlias(TblleadsPeer::NEXTCOURTDATE, $nextCourtDate, $comparison);
	}

	/**
	 * Filter the query on the LeadSource column
	 * 
	 * @param     string $leadSource The value to use as filter.
	 *            Accepts wildcards (* and % trigger a LIKE)
	 * @param     string $comparison Operator to use for the column comparison, defaults to Criteria::EQUAL
	 *
	 * @return    TblleadsQuery The current query, for fluid interface
	 */
	public function filterByLeadSource($leadSource = null, $comparison = null)
	{
		if (null === $comparison) {
			if (is_array($leadSource)) {
				$comparison = Criteria::IN;
			} elseif (preg_match('/[\%\*]/', $leadSource)) {
				$leadSource = str_replace('*', '%', $leadSource);
				$comparison = Criteria::LIKE;
			}
		}
		return $this->addUsingAlias(TblleadsPeer::LEADSOURCE, $leadSource, $comparison);
	}

	/**
	 * Filter the query on the FinancialStatus column
	 * 
	 * @param     string $financialStatus The value to use as filter.
	 *            Accepts wildcards (* and % trigger a LIKE)
	 * @param     string $comparison Operator to use for the column comparison, defaults to Criteria::EQUAL
	 *
	 * @return    TblleadsQuery The current query, for fluid interface
	 */
	public function filterByFinancialStatus($financialStatus = null, $comparison = null)
	{
		if (null === $comparison) {
			if (is_array($financialStatus)) {
				$comparison = Criteria::IN;
			} elseif (preg_match('/[\%\*]/', $financialStatus)) {
				$financialStatus = str_replace('*', '%', $financialStatus);
				$comparison = Criteria::LIKE;
			}
		}
		return $this->addUsingAlias(TblleadsPeer::FINANCIALSTATUS, $financialStatus, $comparison);
	}

	/**
	 * Filter the query on the GoalAchieve column
	 * 
	 * @param     string $goalAchieve The value to use as filter.
	 *            Accepts wildcards (* and % trigger a LIKE)
	 * @param     string $comparison Operator to use for the column comparison, defaults to Criteria::EQUAL
	 *
	 * @return    TblleadsQuery The current query, for fluid interface
	 */
	public function filterByGoalAchieve($goalAchieve = null, $comparison = null)
	{
		if (null === $comparison) {
			if (is_array($goalAchieve)) {
				$comparison = Criteria::IN;
			} elseif (preg_match('/[\%\*]/', $goalAchieve)) {
				$goalAchieve = str_replace('*', '%', $goalAchieve);
				$comparison = Criteria::LIKE;
			}
		}
		return $this->addUsingAlias(TblleadsPeer::GOALACHIEVE, $goalAchieve, $comparison);
	}

	/**
	 * Filter the query on the DesiredTreatment column
	 * 
	 * @param     string $desiredTreatment The value to use as filter.
	 *            Accepts wildcards (* and % trigger a LIKE)
	 * @param     string $comparison Operator to use for the column comparison, defaults to Criteria::EQUAL
	 *
	 * @return    TblleadsQuery The current query, for fluid interface
	 */
	public function filterByDesiredTreatment($desiredTreatment = null, $comparison = null)
	{
		if (null === $comparison) {
			if (is_array($desiredTreatment)) {
				$comparison = Criteria::IN;
			} elseif (preg_match('/[\%\*]/', $desiredTreatment)) {
				$desiredTreatment = str_replace('*', '%', $desiredTreatment);
				$comparison = Criteria::LIKE;
			}
		}
		return $this->addUsingAlias(TblleadsPeer::DESIREDTREATMENT, $desiredTreatment, $comparison);
	}

	/**
	 * Filter the query on the BothParents column
	 * 
	 * @param     string $bothParents The value to use as filter.
	 *            Accepts wildcards (* and % trigger a LIKE)
	 * @param     string $comparison Operator to use for the column comparison, defaults to Criteria::EQUAL
	 *
	 * @return    TblleadsQuery The current query, for fluid interface
	 */
	public function filterByBothParents($bothParents = null, $comparison = null)
	{
		if (null === $comparison) {
			if (is_array($bothParents)) {
				$comparison = Criteria::IN;
			} elseif (preg_match('/[\%\*]/', $bothParents)) {
				$bothParents = str_replace('*', '%', $bothParents);
				$comparison = Criteria::LIKE;
			}
		}
		return $this->addUsingAlias(TblleadsPeer::BOTHPARENTS, $bothParents, $comparison);
	}

	/**
	 * Filter the query on the KnowChildRight column
	 * 
	 * @param     int|array $knowChildRight The value to use as filter.
	 *            Accepts an associative array('min' => $minValue, 'max' => $maxValue)
	 * @param     string $comparison Operator to use for the column comparison, defaults to Criteria::EQUAL
	 *
	 * @return    TblleadsQuery The current query, for fluid interface
	 */
	public function filterByKnowChildRight($knowChildRight = null, $comparison = null)
	{
		if (is_array($knowChildRight)) {
			$useMinMax = false;
			if (isset($knowChildRight['min'])) {
				$this->addUsingAlias(TblleadsPeer::KNOWCHILDRIGHT, $knowChildRight['min'], Criteria::GREATER_EQUAL);
				$useMinMax = true;
			}
			if (isset($knowChildRight['max'])) {
				$this->addUsingAlias(TblleadsPeer::KNOWCHILDRIGHT, $knowChildRight['max'], Criteria::LESS_EQUAL);
				$useMinMax = true;
			}
			if ($useMinMax) {
				return $this;
			}
			if (null === $comparison) {
				$comparison = Criteria::IN;
			}
		}
		return $this->addUsingAlias(TblleadsPeer::KNOWCHILDRIGHT, $knowChildRight, $comparison);
	}

	/**
	 * Filter the query on the GenderSpecific column
	 * 
	 * @param     int|array $genderSpecific The value to use as filter.
	 *            Accepts an associative array('min' => $minValue, 'max' => $maxValue)
	 * @param     string $comparison Operator to use for the column comparison, defaults to Criteria::EQUAL
	 *
	 * @return    TblleadsQuery The current query, for fluid interface
	 */
	public function filterByGenderSpecific($genderSpecific = null, $comparison = null)
	{
		if (is_array($genderSpecific)) {
			$useMinMax = false;
			if (isset($genderSpecific['min'])) {
				$this->addUsingAlias(TblleadsPeer::GENDERSPECIFIC, $genderSpecific['min'], Criteria::GREATER_EQUAL);
				$useMinMax = true;
			}
			if (isset($genderSpecific['max'])) {
				$this->addUsingAlias(TblleadsPeer::GENDERSPECIFIC, $genderSpecific['max'], Criteria::LESS_EQUAL);
				$useMinMax = true;
			}
			if ($useMinMax) {
				return $this;
			}
			if (null === $comparison) {
				$comparison = Criteria::IN;
			}
		}
		return $this->addUsingAlias(TblleadsPeer::GENDERSPECIFIC, $genderSpecific, $comparison);
	}

	/**
	 * Filter the query on the ChristianProgram column
	 * 
	 * @param     int|array $christianProgram The value to use as filter.
	 *            Accepts an associative array('min' => $minValue, 'max' => $maxValue)
	 * @param     string $comparison Operator to use for the column comparison, defaults to Criteria::EQUAL
	 *
	 * @return    TblleadsQuery The current query, for fluid interface
	 */
	public function filterByChristianProgram($christianProgram = null, $comparison = null)
	{
		if (is_array($christianProgram)) {
			$useMinMax = false;
			if (isset($christianProgram['min'])) {
				$this->addUsingAlias(TblleadsPeer::CHRISTIANPROGRAM, $christianProgram['min'], Criteria::GREATER_EQUAL);
				$useMinMax = true;
			}
			if (isset($christianProgram['max'])) {
				$this->addUsingAlias(TblleadsPeer::CHRISTIANPROGRAM, $christianProgram['max'], Criteria::LESS_EQUAL);
				$useMinMax = true;
			}
			if ($useMinMax) {
				return $this;
			}
			if (null === $comparison) {
				$comparison = Criteria::IN;
			}
		}
		return $this->addUsingAlias(TblleadsPeer::CHRISTIANPROGRAM, $christianProgram, $comparison);
	}

	/**
	 * Filter the query on the BestContact column
	 * 
	 * @param     string $bestContact The value to use as filter.
	 *            Accepts wildcards (* and % trigger a LIKE)
	 * @param     string $comparison Operator to use for the column comparison, defaults to Criteria::EQUAL
	 *
	 * @return    TblleadsQuery The current query, for fluid interface
	 */
	public function filterByBestContact($bestContact = null, $comparison = null)
	{
		if (null === $comparison) {
			if (is_array($bestContact)) {
				$comparison = Criteria::IN;
			} elseif (preg_match('/[\%\*]/', $bestContact)) {
				$bestContact = str_replace('*', '%', $bestContact);
				$comparison = Criteria::LIKE;
			}
		}
		return $this->addUsingAlias(TblleadsPeer::BESTCONTACT, $bestContact, $comparison);
	}

	/**
	 * Filter the query on the LeadPassword column
	 * 
	 * @param     string $leadPassword The value to use as filter.
	 *            Accepts wildcards (* and % trigger a LIKE)
	 * @param     string $comparison Operator to use for the column comparison, defaults to Criteria::EQUAL
	 *
	 * @return    TblleadsQuery The current query, for fluid interface
	 */
	public function filterByLeadPassword($leadPassword = null, $comparison = null)
	{
		if (null === $comparison) {
			if (is_array($leadPassword)) {
				$comparison = Criteria::IN;
			} elseif (preg_match('/[\%\*]/', $leadPassword)) {
				$leadPassword = str_replace('*', '%', $leadPassword);
				$comparison = Criteria::LIKE;
			}
		}
		return $this->addUsingAlias(TblleadsPeer::LEADPASSWORD, $leadPassword, $comparison);
	}

	/**
	 * Filter the query on the PassCode column
	 * 
	 * @param     string $passCode The value to use as filter.
	 *            Accepts wildcards (* and % trigger a LIKE)
	 * @param     string $comparison Operator to use for the column comparison, defaults to Criteria::EQUAL
	 *
	 * @return    TblleadsQuery The current query, for fluid interface
	 */
	public function filterByPassCode($passCode = null, $comparison = null)
	{
		if (null === $comparison) {
			if (is_array($passCode)) {
				$comparison = Criteria::IN;
			} elseif (preg_match('/[\%\*]/', $passCode)) {
				$passCode = str_replace('*', '%', $passCode);
				$comparison = Criteria::LIKE;
			}
		}
		return $this->addUsingAlias(TblleadsPeer::PASSCODE, $passCode, $comparison);
	}

	/**
	 * Filter the query on the PassCodeDate column
	 * 
	 * @param     string|array $passCodeDate The value to use as filter.
	 *            Accepts an associative array('min' => $minValue, 'max' => $maxValue)
	 * @param     string $comparison Operator to use for the column comparison, defaults to Criteria::EQUAL
	 *
	 * @return    TblleadsQuery The current query, for fluid interface
	 */
	public function filterByPassCodeDate($passCodeDate = null, $comparison = null)
	{
		if (is_array($passCodeDate)) {
			$useMinMax = false;
			if (isset($passCodeDate['min'])) {
				$this->addUsingAlias(TblleadsPeer::PASSCODEDATE, $passCodeDate['min'], Criteria::GREATER_EQUAL);
				$useMinMax = true;
			}
			if (isset($passCodeDate['max'])) {
				$this->addUsingAlias(TblleadsPeer::PASSCODEDATE, $passCodeDate['max'], Criteria::LESS_EQUAL);
				$useMinMax = true;
			}
			if ($useMinMax) {
				return $this;
			}
			if (null === $comparison) {
				$comparison = Criteria::IN;
			}
		}
		return $this->addUsingAlias(TblleadsPeer::PASSCODEDATE, $passCodeDate, $comparison);
	}

	/**
	 * Filter the query on the InsuranceType column
	 * 
	 * @param     string $insuranceType The value to use as filter.
	 *            Accepts wildcards (* and % trigger a LIKE)
	 * @param     string $comparison Operator to use for the column comparison, defaults to Criteria::EQUAL
	 *
	 * @return    TblleadsQuery The current query, for fluid interface
	 */
	public function filterByInsuranceType($insuranceType = null, $comparison = null)
	{
		if (null === $comparison) {
			if (is_array($insuranceType)) {
				$comparison = Criteria::IN;
			} elseif (preg_match('/[\%\*]/', $insuranceType)) {
				$insuranceType = str_replace('*', '%', $insuranceType);
				$comparison = Criteria::LIKE;
			}
		}
		return $this->addUsingAlias(TblleadsPeer::INSURANCETYPE, $insuranceType, $comparison);
	}

	/**
	 * Filter the query on the Website column
	 * 
	 * @param     string $website The value to use as filter.
	 *            Accepts wildcards (* and % trigger a LIKE)
	 * @param     string $comparison Operator to use for the column comparison, defaults to Criteria::EQUAL
	 *
	 * @return    TblleadsQuery The current query, for fluid interface
	 */
	public function filterByWebsite($website = null, $comparison = null)
	{
		if (null === $comparison) {
			if (is_array($website)) {
				$comparison = Criteria::IN;
			} elseif (preg_match('/[\%\*]/', $website)) {
				$website = str_replace('*', '%', $website);
				$comparison = Criteria::LIKE;
			}
		}
		return $this->addUsingAlias(TblleadsPeer::WEBSITE, $website, $comparison);
	}

	/**
	 * Filter the query on the IsBacklinked column
	 * 
	 * @param     int|array $isBacklinked The value to use as filter.
	 *            Accepts an associative array('min' => $minValue, 'max' => $maxValue)
	 * @param     string $comparison Operator to use for the column comparison, defaults to Criteria::EQUAL
	 *
	 * @return    TblleadsQuery The current query, for fluid interface
	 */
	public function filterByIsBacklinked($isBacklinked = null, $comparison = null)
	{
		if (is_array($isBacklinked)) {
			$useMinMax = false;
			if (isset($isBacklinked['min'])) {
				$this->addUsingAlias(TblleadsPeer::ISBACKLINKED, $isBacklinked['min'], Criteria::GREATER_EQUAL);
				$useMinMax = true;
			}
			if (isset($isBacklinked['max'])) {
				$this->addUsingAlias(TblleadsPeer::ISBACKLINKED, $isBacklinked['max'], Criteria::LESS_EQUAL);
				$useMinMax = true;
			}
			if ($useMinMax) {
				return $this;
			}
			if (null === $comparison) {
				$comparison = Criteria::IN;
			}
		}
		return $this->addUsingAlias(TblleadsPeer::ISBACKLINKED, $isBacklinked, $comparison);
	}

	/**
	 * Filter the query on the BacklinkDate column
	 * 
	 * @param     string|array $backlinkDate The value to use as filter.
	 *            Accepts an associative array('min' => $minValue, 'max' => $maxValue)
	 * @param     string $comparison Operator to use for the column comparison, defaults to Criteria::EQUAL
	 *
	 * @return    TblleadsQuery The current query, for fluid interface
	 */
	public function filterByBacklinkDate($backlinkDate = null, $comparison = null)
	{
		if (is_array($backlinkDate)) {
			$useMinMax = false;
			if (isset($backlinkDate['min'])) {
				$this->addUsingAlias(TblleadsPeer::BACKLINKDATE, $backlinkDate['min'], Criteria::GREATER_EQUAL);
				$useMinMax = true;
			}
			if (isset($backlinkDate['max'])) {
				$this->addUsingAlias(TblleadsPeer::BACKLINKDATE, $backlinkDate['max'], Criteria::LESS_EQUAL);
				$useMinMax = true;
			}
			if ($useMinMax) {
				return $this;
			}
			if (null === $comparison) {
				$comparison = Criteria::IN;
			}
		}
		return $this->addUsingAlias(TblleadsPeer::BACKLINKDATE, $backlinkDate, $comparison);
	}

	/**
	 * Exclude object from result
	 *
	 * @param     Tblleads $tblleads Object to remove from the list of results
	 *
	 * @return    TblleadsQuery The current query, for fluid interface
	 */
	public function prune($tblleads = null)
	{
		if ($tblleads) {
			$this->addUsingAlias(TblleadsPeer::LEADID, $tblleads->getLeadID(), Criteria::NOT_EQUAL);
	  }
	  
		return $this;
	}

} // BaseTblleadsQuery
