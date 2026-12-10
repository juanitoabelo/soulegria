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
 * @method     TblleadsQuery orderBySourceURL($order = Criteria::ASC) Order by the SourceURL column
 * @method     TblleadsQuery orderBySource800Num($order = Criteria::ASC) Order by the Source800Num column
 * @method     TblleadsQuery orderBySSN($order = Criteria::ASC) Order by the SSN column
 * @method     TblleadsQuery orderByExpectToEnrollDate($order = Criteria::ASC) Order by the ExpectToEnrollDate column
 * @method     TblleadsQuery orderByEthinicity($order = Criteria::ASC) Order by the Ethinicity column
 * @method     TblleadsQuery orderByHeight($order = Criteria::ASC) Order by the Height column
 * @method     TblleadsQuery orderByWeight($order = Criteria::ASC) Order by the Weight column
 * @method     TblleadsQuery orderByEyeColor($order = Criteria::ASC) Order by the EyeColor column
 * @method     TblleadsQuery orderByHairColor($order = Criteria::ASC) Order by the HairColor column
 * @method     TblleadsQuery orderByShoeSize($order = Criteria::ASC) Order by the ShoeSize column
 * @method     TblleadsQuery orderByShirtSize($order = Criteria::ASC) Order by the ShirtSize column
 * @method     TblleadsQuery orderByWaistSize($order = Criteria::ASC) Order by the WaistSize column
 * @method     TblleadsQuery orderBySchoolGrade($order = Criteria::ASC) Order by the SchoolGrade column
 * @method     TblleadsQuery orderByReligion($order = Criteria::ASC) Order by the Religion column
 * @method     TblleadsQuery orderByECName($order = Criteria::ASC) Order by the ECName column
 * @method     TblleadsQuery orderByECRelationship($order = Criteria::ASC) Order by the ECRelationship column
 * @method     TblleadsQuery orderByECPhone($order = Criteria::ASC) Order by the ECPhone column
 * @method     TblleadsQuery orderByECAddress($order = Criteria::ASC) Order by the ECAddress column
 * @method     TblleadsQuery orderByECCity($order = Criteria::ASC) Order by the ECCity column
 * @method     TblleadsQuery orderByECState($order = Criteria::ASC) Order by the ECState column
 * @method     TblleadsQuery orderByECZip($order = Criteria::ASC) Order by the ECZip column
 * @method     TblleadsQuery orderByGuardRelationship($order = Criteria::ASC) Order by the GuardRelationship column
 * @method     TblleadsQuery orderByGuardName($order = Criteria::ASC) Order by the GuardName column
 * @method     TblleadsQuery orderByGuardAddress($order = Criteria::ASC) Order by the GuardAddress column
 * @method     TblleadsQuery orderByGuardCity($order = Criteria::ASC) Order by the GuardCity column
 * @method     TblleadsQuery orderByGuardState($order = Criteria::ASC) Order by the GuardState column
 * @method     TblleadsQuery orderByGuardZip($order = Criteria::ASC) Order by the GuardZip column
 * @method     TblleadsQuery orderByGuardHomePhone($order = Criteria::ASC) Order by the GuardHomePhone column
 * @method     TblleadsQuery orderByGuardMobilePhone($order = Criteria::ASC) Order by the GuardMobilePhone column
 * @method     TblleadsQuery orderByGuardEmail($order = Criteria::ASC) Order by the GuardEmail column
 * @method     TblleadsQuery orderByGuardFax($order = Criteria::ASC) Order by the GuardFax column
 * @method     TblleadsQuery orderByGuardMethod($order = Criteria::ASC) Order by the GuardMethod column
 * @method     TblleadsQuery orderByGuardSponsor($order = Criteria::ASC) Order by the GuardSponsor column
 * @method     TblleadsQuery orderByGuardLegalCust($order = Criteria::ASC) Order by the GuardLegalCust column
 * @method     TblleadsQuery orderByGuardPhysCust($order = Criteria::ASC) Order by the GuardPhysCust column
 * @method     TblleadsQuery orderByGuardEC($order = Criteria::ASC) Order by the GuardEC column
 * @method     TblleadsQuery orderByGuardPG($order = Criteria::ASC) Order by the GuardPG column
 * @method     TblleadsQuery orderByGuardDOB($order = Criteria::ASC) Order by the GuardDOB column
 * @method     TblleadsQuery orderByGuardSSN($order = Criteria::ASC) Order by the GuardSSN column
 * @method     TblleadsQuery orderByGuardJobTitle($order = Criteria::ASC) Order by the GuardJobTitle column
 * @method     TblleadsQuery orderByGuardEmployer($order = Criteria::ASC) Order by the GuardEmployer column
 * @method     TblleadsQuery orderByGuardWorkPhone($order = Criteria::ASC) Order by the GuardWorkPhone column
 * @method     TblleadsQuery orderByGuardWorkEmail($order = Criteria::ASC) Order by the GuardWorkEmail column
 * @method     TblleadsQuery orderByGuardWorkFax($order = Criteria::ASC) Order by the GuardWorkFax column
 * @method     TblleadsQuery orderByGuardReligion($order = Criteria::ASC) Order by the GuardReligion column
 * @method     TblleadsQuery orderByGuardRelDesc($order = Criteria::ASC) Order by the GuardRelDesc column
 * @method     TblleadsQuery orderByHowHear($order = Criteria::ASC) Order by the HowHear column
 * @method     TblleadsQuery orderByRefSource($order = Criteria::ASC) Order by the RefSource column
 * @method     TblleadsQuery orderByRefReason($order = Criteria::ASC) Order by the RefReason column
 * @method     TblleadsQuery orderByPreAppFilePath($order = Criteria::ASC) Order by the PreAppFilePath column
 * @method     TblleadsQuery orderByExternalID($order = Criteria::ASC) Order by the ExternalID column
 * @method     TblleadsQuery orderByChildName($order = Criteria::ASC) Order by the ChildName column
 * @method     TblleadsQuery orderByMonthlyBudget($order = Criteria::ASC) Order by the MonthlyBudget column
 * @method     TblleadsQuery orderByServicesPrefered($order = Criteria::ASC) Order by the ServicesPrefered column
 * @method     TblleadsQuery orderByInsurancePhone($order = Criteria::ASC) Order by the InsurancePhone column
 * @method     TblleadsQuery orderByInsuranceMemberID($order = Criteria::ASC) Order by the InsuranceMemberID column
 * @method     TblleadsQuery orderByInsuranceGroupID($order = Criteria::ASC) Order by the InsuranceGroupID column
 * @method     TblleadsQuery orderByInsurancePolicyID($order = Criteria::ASC) Order by the InsurancePolicyID column
 * @method     TblleadsQuery orderByInquiryReason($order = Criteria::ASC) Order by the InquiryReason column
 * @method     TblleadsQuery orderByIsEmergency($order = Criteria::ASC) Order by the IsEmergency column
 * @method     TblleadsQuery orderByChildReadingLevel($order = Criteria::ASC) Order by the ChildReadingLevel column
 * @method     TblleadsQuery orderBySuicidal($order = Criteria::ASC) Order by the Suicidal column
 * @method     TblleadsQuery orderByPastSuicidalDesc($order = Criteria::ASC) Order by the PastSuicidalDesc column
 * @method     TblleadsQuery orderBySuicideAttemptDesc($order = Criteria::ASC) Order by the SuicideAttemptDesc column
 * @method     TblleadsQuery orderBySelfHarmDesc($order = Criteria::ASC) Order by the SelfHarmDesc column
 * @method     TblleadsQuery orderBySuicideDocNotes($order = Criteria::ASC) Order by the SuicideDocNotes column
 * @method     TblleadsQuery orderByHistoryViolence($order = Criteria::ASC) Order by the HistoryViolence column
 * @method     TblleadsQuery orderByLegalDesc($order = Criteria::ASC) Order by the LegalDesc column
 * @method     TblleadsQuery orderByArrestedDesc($order = Criteria::ASC) Order by the ArrestedDesc column
 * @method     TblleadsQuery orderByProbationDesc($order = Criteria::ASC) Order by the ProbationDesc column
 * @method     TblleadsQuery orderByCourtOrderDesc($order = Criteria::ASC) Order by the CourtOrderDesc column
 * @method     TblleadsQuery orderByTherapyDesc($order = Criteria::ASC) Order by the TherapyDesc column
 * @method     TblleadsQuery orderByDiagnosisDesc($order = Criteria::ASC) Order by the DiagnosisDesc column
 * @method     TblleadsQuery orderByMedDesc($order = Criteria::ASC) Order by the MedDesc column
 * @method     TblleadsQuery orderByMentalIllnessDesc($order = Criteria::ASC) Order by the MentalIllnessDesc column
 * @method     TblleadsQuery orderByRiskTimeline($order = Criteria::ASC) Order by the RiskTimeline column
 * @method     TblleadsQuery orderBySchoolHelp($order = Criteria::ASC) Order by the SchoolHelp column
 * @method     TblleadsQuery orderByIEPOr504($order = Criteria::ASC) Order by the IEPOr504 column
 * @method     TblleadsQuery orderByAreasRequiringHelp($order = Criteria::ASC) Order by the AreasRequiringHelp column
 * @method     TblleadsQuery orderByIsRunaway($order = Criteria::ASC) Order by the IsRunaway column
 * @method     TblleadsQuery orderByRunawayOutcome($order = Criteria::ASC) Order by the RunawayOutcome column
 * @method     TblleadsQuery orderByAlcoholOrMarijuana($order = Criteria::ASC) Order by the AlcoholOrMarijuana column
 * @method     TblleadsQuery orderByExperimentOrAbuse($order = Criteria::ASC) Order by the ExperimentOrAbuse column
 * @method     TblleadsQuery orderByDrugHistory($order = Criteria::ASC) Order by the DrugHistory column
 * @method     TblleadsQuery orderByRelHistory($order = Criteria::ASC) Order by the RelHistory column
 * @method     TblleadsQuery orderByDevianceHistory($order = Criteria::ASC) Order by the DevianceHistory column
 * @method     TblleadsQuery orderByInternetHistory($order = Criteria::ASC) Order by the InternetHistory column
 * @method     TblleadsQuery orderByHealthIssues($order = Criteria::ASC) Order by the HealthIssues column
 * @method     TblleadsQuery orderByAllergyHistory($order = Criteria::ASC) Order by the AllergyHistory column
 * @method     TblleadsQuery orderBySchoolOnTrack($order = Criteria::ASC) Order by the SchoolOnTrack column
 * @method     TblleadsQuery orderByExpelHistory($order = Criteria::ASC) Order by the ExpelHistory column
 * @method     TblleadsQuery orderByArsonHistory($order = Criteria::ASC) Order by the ArsonHistory column
 * @method     TblleadsQuery orderByIQ($order = Criteria::ASC) Order by the IQ column
 * @method     TblleadsQuery orderByPhysicalLimits($order = Criteria::ASC) Order by the PhysicalLimits column
 * @method     TblleadsQuery orderByAwareOfTreatmentCosts($order = Criteria::ASC) Order by the AwareOfTreatmentCosts column
 * @method     TblleadsQuery orderByResourcePlan($order = Criteria::ASC) Order by the ResourcePlan column
 * @method     TblleadsQuery orderByTermsApprovedDate($order = Criteria::ASC) Order by the TermsApprovedDate column
 * @method     TblleadsQuery orderByTermsApprovedMethod($order = Criteria::ASC) Order by the TermsApprovedMethod column
 * @method     TblleadsQuery orderByTermsApprovedBy($order = Criteria::ASC) Order by the TermsApprovedBy column
 * @method     TblleadsQuery orderByIsMentalHealth($order = Criteria::ASC) Order by the IsMentalHealth column
 * @method     TblleadsQuery orderByIsDD($order = Criteria::ASC) Order by the IsDD column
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
 * @method     TblleadsQuery groupBySourceURL() Group by the SourceURL column
 * @method     TblleadsQuery groupBySource800Num() Group by the Source800Num column
 * @method     TblleadsQuery groupBySSN() Group by the SSN column
 * @method     TblleadsQuery groupByExpectToEnrollDate() Group by the ExpectToEnrollDate column
 * @method     TblleadsQuery groupByEthinicity() Group by the Ethinicity column
 * @method     TblleadsQuery groupByHeight() Group by the Height column
 * @method     TblleadsQuery groupByWeight() Group by the Weight column
 * @method     TblleadsQuery groupByEyeColor() Group by the EyeColor column
 * @method     TblleadsQuery groupByHairColor() Group by the HairColor column
 * @method     TblleadsQuery groupByShoeSize() Group by the ShoeSize column
 * @method     TblleadsQuery groupByShirtSize() Group by the ShirtSize column
 * @method     TblleadsQuery groupByWaistSize() Group by the WaistSize column
 * @method     TblleadsQuery groupBySchoolGrade() Group by the SchoolGrade column
 * @method     TblleadsQuery groupByReligion() Group by the Religion column
 * @method     TblleadsQuery groupByECName() Group by the ECName column
 * @method     TblleadsQuery groupByECRelationship() Group by the ECRelationship column
 * @method     TblleadsQuery groupByECPhone() Group by the ECPhone column
 * @method     TblleadsQuery groupByECAddress() Group by the ECAddress column
 * @method     TblleadsQuery groupByECCity() Group by the ECCity column
 * @method     TblleadsQuery groupByECState() Group by the ECState column
 * @method     TblleadsQuery groupByECZip() Group by the ECZip column
 * @method     TblleadsQuery groupByGuardRelationship() Group by the GuardRelationship column
 * @method     TblleadsQuery groupByGuardName() Group by the GuardName column
 * @method     TblleadsQuery groupByGuardAddress() Group by the GuardAddress column
 * @method     TblleadsQuery groupByGuardCity() Group by the GuardCity column
 * @method     TblleadsQuery groupByGuardState() Group by the GuardState column
 * @method     TblleadsQuery groupByGuardZip() Group by the GuardZip column
 * @method     TblleadsQuery groupByGuardHomePhone() Group by the GuardHomePhone column
 * @method     TblleadsQuery groupByGuardMobilePhone() Group by the GuardMobilePhone column
 * @method     TblleadsQuery groupByGuardEmail() Group by the GuardEmail column
 * @method     TblleadsQuery groupByGuardFax() Group by the GuardFax column
 * @method     TblleadsQuery groupByGuardMethod() Group by the GuardMethod column
 * @method     TblleadsQuery groupByGuardSponsor() Group by the GuardSponsor column
 * @method     TblleadsQuery groupByGuardLegalCust() Group by the GuardLegalCust column
 * @method     TblleadsQuery groupByGuardPhysCust() Group by the GuardPhysCust column
 * @method     TblleadsQuery groupByGuardEC() Group by the GuardEC column
 * @method     TblleadsQuery groupByGuardPG() Group by the GuardPG column
 * @method     TblleadsQuery groupByGuardDOB() Group by the GuardDOB column
 * @method     TblleadsQuery groupByGuardSSN() Group by the GuardSSN column
 * @method     TblleadsQuery groupByGuardJobTitle() Group by the GuardJobTitle column
 * @method     TblleadsQuery groupByGuardEmployer() Group by the GuardEmployer column
 * @method     TblleadsQuery groupByGuardWorkPhone() Group by the GuardWorkPhone column
 * @method     TblleadsQuery groupByGuardWorkEmail() Group by the GuardWorkEmail column
 * @method     TblleadsQuery groupByGuardWorkFax() Group by the GuardWorkFax column
 * @method     TblleadsQuery groupByGuardReligion() Group by the GuardReligion column
 * @method     TblleadsQuery groupByGuardRelDesc() Group by the GuardRelDesc column
 * @method     TblleadsQuery groupByHowHear() Group by the HowHear column
 * @method     TblleadsQuery groupByRefSource() Group by the RefSource column
 * @method     TblleadsQuery groupByRefReason() Group by the RefReason column
 * @method     TblleadsQuery groupByPreAppFilePath() Group by the PreAppFilePath column
 * @method     TblleadsQuery groupByExternalID() Group by the ExternalID column
 * @method     TblleadsQuery groupByChildName() Group by the ChildName column
 * @method     TblleadsQuery groupByMonthlyBudget() Group by the MonthlyBudget column
 * @method     TblleadsQuery groupByServicesPrefered() Group by the ServicesPrefered column
 * @method     TblleadsQuery groupByInsurancePhone() Group by the InsurancePhone column
 * @method     TblleadsQuery groupByInsuranceMemberID() Group by the InsuranceMemberID column
 * @method     TblleadsQuery groupByInsuranceGroupID() Group by the InsuranceGroupID column
 * @method     TblleadsQuery groupByInsurancePolicyID() Group by the InsurancePolicyID column
 * @method     TblleadsQuery groupByInquiryReason() Group by the InquiryReason column
 * @method     TblleadsQuery groupByIsEmergency() Group by the IsEmergency column
 * @method     TblleadsQuery groupByChildReadingLevel() Group by the ChildReadingLevel column
 * @method     TblleadsQuery groupBySuicidal() Group by the Suicidal column
 * @method     TblleadsQuery groupByPastSuicidalDesc() Group by the PastSuicidalDesc column
 * @method     TblleadsQuery groupBySuicideAttemptDesc() Group by the SuicideAttemptDesc column
 * @method     TblleadsQuery groupBySelfHarmDesc() Group by the SelfHarmDesc column
 * @method     TblleadsQuery groupBySuicideDocNotes() Group by the SuicideDocNotes column
 * @method     TblleadsQuery groupByHistoryViolence() Group by the HistoryViolence column
 * @method     TblleadsQuery groupByLegalDesc() Group by the LegalDesc column
 * @method     TblleadsQuery groupByArrestedDesc() Group by the ArrestedDesc column
 * @method     TblleadsQuery groupByProbationDesc() Group by the ProbationDesc column
 * @method     TblleadsQuery groupByCourtOrderDesc() Group by the CourtOrderDesc column
 * @method     TblleadsQuery groupByTherapyDesc() Group by the TherapyDesc column
 * @method     TblleadsQuery groupByDiagnosisDesc() Group by the DiagnosisDesc column
 * @method     TblleadsQuery groupByMedDesc() Group by the MedDesc column
 * @method     TblleadsQuery groupByMentalIllnessDesc() Group by the MentalIllnessDesc column
 * @method     TblleadsQuery groupByRiskTimeline() Group by the RiskTimeline column
 * @method     TblleadsQuery groupBySchoolHelp() Group by the SchoolHelp column
 * @method     TblleadsQuery groupByIEPOr504() Group by the IEPOr504 column
 * @method     TblleadsQuery groupByAreasRequiringHelp() Group by the AreasRequiringHelp column
 * @method     TblleadsQuery groupByIsRunaway() Group by the IsRunaway column
 * @method     TblleadsQuery groupByRunawayOutcome() Group by the RunawayOutcome column
 * @method     TblleadsQuery groupByAlcoholOrMarijuana() Group by the AlcoholOrMarijuana column
 * @method     TblleadsQuery groupByExperimentOrAbuse() Group by the ExperimentOrAbuse column
 * @method     TblleadsQuery groupByDrugHistory() Group by the DrugHistory column
 * @method     TblleadsQuery groupByRelHistory() Group by the RelHistory column
 * @method     TblleadsQuery groupByDevianceHistory() Group by the DevianceHistory column
 * @method     TblleadsQuery groupByInternetHistory() Group by the InternetHistory column
 * @method     TblleadsQuery groupByHealthIssues() Group by the HealthIssues column
 * @method     TblleadsQuery groupByAllergyHistory() Group by the AllergyHistory column
 * @method     TblleadsQuery groupBySchoolOnTrack() Group by the SchoolOnTrack column
 * @method     TblleadsQuery groupByExpelHistory() Group by the ExpelHistory column
 * @method     TblleadsQuery groupByArsonHistory() Group by the ArsonHistory column
 * @method     TblleadsQuery groupByIQ() Group by the IQ column
 * @method     TblleadsQuery groupByPhysicalLimits() Group by the PhysicalLimits column
 * @method     TblleadsQuery groupByAwareOfTreatmentCosts() Group by the AwareOfTreatmentCosts column
 * @method     TblleadsQuery groupByResourcePlan() Group by the ResourcePlan column
 * @method     TblleadsQuery groupByTermsApprovedDate() Group by the TermsApprovedDate column
 * @method     TblleadsQuery groupByTermsApprovedMethod() Group by the TermsApprovedMethod column
 * @method     TblleadsQuery groupByTermsApprovedBy() Group by the TermsApprovedBy column
 * @method     TblleadsQuery groupByIsMentalHealth() Group by the IsMentalHealth column
 * @method     TblleadsQuery groupByIsDD() Group by the IsDD column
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
 * @method     Tblleads findOneBySourceURL(string $SourceURL) Return the first Tblleads filtered by the SourceURL column
 * @method     Tblleads findOneBySource800Num(string $Source800Num) Return the first Tblleads filtered by the Source800Num column
 * @method     Tblleads findOneBySSN(string $SSN) Return the first Tblleads filtered by the SSN column
 * @method     Tblleads findOneByExpectToEnrollDate(string $ExpectToEnrollDate) Return the first Tblleads filtered by the ExpectToEnrollDate column
 * @method     Tblleads findOneByEthinicity(string $Ethinicity) Return the first Tblleads filtered by the Ethinicity column
 * @method     Tblleads findOneByHeight(string $Height) Return the first Tblleads filtered by the Height column
 * @method     Tblleads findOneByWeight(string $Weight) Return the first Tblleads filtered by the Weight column
 * @method     Tblleads findOneByEyeColor(string $EyeColor) Return the first Tblleads filtered by the EyeColor column
 * @method     Tblleads findOneByHairColor(string $HairColor) Return the first Tblleads filtered by the HairColor column
 * @method     Tblleads findOneByShoeSize(string $ShoeSize) Return the first Tblleads filtered by the ShoeSize column
 * @method     Tblleads findOneByShirtSize(string $ShirtSize) Return the first Tblleads filtered by the ShirtSize column
 * @method     Tblleads findOneByWaistSize(string $WaistSize) Return the first Tblleads filtered by the WaistSize column
 * @method     Tblleads findOneBySchoolGrade(string $SchoolGrade) Return the first Tblleads filtered by the SchoolGrade column
 * @method     Tblleads findOneByReligion(string $Religion) Return the first Tblleads filtered by the Religion column
 * @method     Tblleads findOneByECName(string $ECName) Return the first Tblleads filtered by the ECName column
 * @method     Tblleads findOneByECRelationship(string $ECRelationship) Return the first Tblleads filtered by the ECRelationship column
 * @method     Tblleads findOneByECPhone(string $ECPhone) Return the first Tblleads filtered by the ECPhone column
 * @method     Tblleads findOneByECAddress(string $ECAddress) Return the first Tblleads filtered by the ECAddress column
 * @method     Tblleads findOneByECCity(string $ECCity) Return the first Tblleads filtered by the ECCity column
 * @method     Tblleads findOneByECState(string $ECState) Return the first Tblleads filtered by the ECState column
 * @method     Tblleads findOneByECZip(string $ECZip) Return the first Tblleads filtered by the ECZip column
 * @method     Tblleads findOneByGuardRelationship(string $GuardRelationship) Return the first Tblleads filtered by the GuardRelationship column
 * @method     Tblleads findOneByGuardName(string $GuardName) Return the first Tblleads filtered by the GuardName column
 * @method     Tblleads findOneByGuardAddress(string $GuardAddress) Return the first Tblleads filtered by the GuardAddress column
 * @method     Tblleads findOneByGuardCity(string $GuardCity) Return the first Tblleads filtered by the GuardCity column
 * @method     Tblleads findOneByGuardState(string $GuardState) Return the first Tblleads filtered by the GuardState column
 * @method     Tblleads findOneByGuardZip(string $GuardZip) Return the first Tblleads filtered by the GuardZip column
 * @method     Tblleads findOneByGuardHomePhone(string $GuardHomePhone) Return the first Tblleads filtered by the GuardHomePhone column
 * @method     Tblleads findOneByGuardMobilePhone(string $GuardMobilePhone) Return the first Tblleads filtered by the GuardMobilePhone column
 * @method     Tblleads findOneByGuardEmail(string $GuardEmail) Return the first Tblleads filtered by the GuardEmail column
 * @method     Tblleads findOneByGuardFax(string $GuardFax) Return the first Tblleads filtered by the GuardFax column
 * @method     Tblleads findOneByGuardMethod(string $GuardMethod) Return the first Tblleads filtered by the GuardMethod column
 * @method     Tblleads findOneByGuardSponsor(int $GuardSponsor) Return the first Tblleads filtered by the GuardSponsor column
 * @method     Tblleads findOneByGuardLegalCust(int $GuardLegalCust) Return the first Tblleads filtered by the GuardLegalCust column
 * @method     Tblleads findOneByGuardPhysCust(int $GuardPhysCust) Return the first Tblleads filtered by the GuardPhysCust column
 * @method     Tblleads findOneByGuardEC(int $GuardEC) Return the first Tblleads filtered by the GuardEC column
 * @method     Tblleads findOneByGuardPG(int $GuardPG) Return the first Tblleads filtered by the GuardPG column
 * @method     Tblleads findOneByGuardDOB(string $GuardDOB) Return the first Tblleads filtered by the GuardDOB column
 * @method     Tblleads findOneByGuardSSN(string $GuardSSN) Return the first Tblleads filtered by the GuardSSN column
 * @method     Tblleads findOneByGuardJobTitle(string $GuardJobTitle) Return the first Tblleads filtered by the GuardJobTitle column
 * @method     Tblleads findOneByGuardEmployer(string $GuardEmployer) Return the first Tblleads filtered by the GuardEmployer column
 * @method     Tblleads findOneByGuardWorkPhone(string $GuardWorkPhone) Return the first Tblleads filtered by the GuardWorkPhone column
 * @method     Tblleads findOneByGuardWorkEmail(string $GuardWorkEmail) Return the first Tblleads filtered by the GuardWorkEmail column
 * @method     Tblleads findOneByGuardWorkFax(string $GuardWorkFax) Return the first Tblleads filtered by the GuardWorkFax column
 * @method     Tblleads findOneByGuardReligion(string $GuardReligion) Return the first Tblleads filtered by the GuardReligion column
 * @method     Tblleads findOneByGuardRelDesc(string $GuardRelDesc) Return the first Tblleads filtered by the GuardRelDesc column
 * @method     Tblleads findOneByHowHear(string $HowHear) Return the first Tblleads filtered by the HowHear column
 * @method     Tblleads findOneByRefSource(string $RefSource) Return the first Tblleads filtered by the RefSource column
 * @method     Tblleads findOneByRefReason(string $RefReason) Return the first Tblleads filtered by the RefReason column
 * @method     Tblleads findOneByPreAppFilePath(string $PreAppFilePath) Return the first Tblleads filtered by the PreAppFilePath column
 * @method     Tblleads findOneByExternalID(string $ExternalID) Return the first Tblleads filtered by the ExternalID column
 * @method     Tblleads findOneByChildName(string $ChildName) Return the first Tblleads filtered by the ChildName column
 * @method     Tblleads findOneByMonthlyBudget(string $MonthlyBudget) Return the first Tblleads filtered by the MonthlyBudget column
 * @method     Tblleads findOneByServicesPrefered(string $ServicesPrefered) Return the first Tblleads filtered by the ServicesPrefered column
 * @method     Tblleads findOneByInsurancePhone(string $InsurancePhone) Return the first Tblleads filtered by the InsurancePhone column
 * @method     Tblleads findOneByInsuranceMemberID(string $InsuranceMemberID) Return the first Tblleads filtered by the InsuranceMemberID column
 * @method     Tblleads findOneByInsuranceGroupID(string $InsuranceGroupID) Return the first Tblleads filtered by the InsuranceGroupID column
 * @method     Tblleads findOneByInsurancePolicyID(string $InsurancePolicyID) Return the first Tblleads filtered by the InsurancePolicyID column
 * @method     Tblleads findOneByInquiryReason(string $InquiryReason) Return the first Tblleads filtered by the InquiryReason column
 * @method     Tblleads findOneByIsEmergency(int $IsEmergency) Return the first Tblleads filtered by the IsEmergency column
 * @method     Tblleads findOneByChildReadingLevel(string $ChildReadingLevel) Return the first Tblleads filtered by the ChildReadingLevel column
 * @method     Tblleads findOneBySuicidal(string $Suicidal) Return the first Tblleads filtered by the Suicidal column
 * @method     Tblleads findOneByPastSuicidalDesc(string $PastSuicidalDesc) Return the first Tblleads filtered by the PastSuicidalDesc column
 * @method     Tblleads findOneBySuicideAttemptDesc(string $SuicideAttemptDesc) Return the first Tblleads filtered by the SuicideAttemptDesc column
 * @method     Tblleads findOneBySelfHarmDesc(string $SelfHarmDesc) Return the first Tblleads filtered by the SelfHarmDesc column
 * @method     Tblleads findOneBySuicideDocNotes(string $SuicideDocNotes) Return the first Tblleads filtered by the SuicideDocNotes column
 * @method     Tblleads findOneByHistoryViolence(string $HistoryViolence) Return the first Tblleads filtered by the HistoryViolence column
 * @method     Tblleads findOneByLegalDesc(string $LegalDesc) Return the first Tblleads filtered by the LegalDesc column
 * @method     Tblleads findOneByArrestedDesc(string $ArrestedDesc) Return the first Tblleads filtered by the ArrestedDesc column
 * @method     Tblleads findOneByProbationDesc(string $ProbationDesc) Return the first Tblleads filtered by the ProbationDesc column
 * @method     Tblleads findOneByCourtOrderDesc(string $CourtOrderDesc) Return the first Tblleads filtered by the CourtOrderDesc column
 * @method     Tblleads findOneByTherapyDesc(string $TherapyDesc) Return the first Tblleads filtered by the TherapyDesc column
 * @method     Tblleads findOneByDiagnosisDesc(string $DiagnosisDesc) Return the first Tblleads filtered by the DiagnosisDesc column
 * @method     Tblleads findOneByMedDesc(string $MedDesc) Return the first Tblleads filtered by the MedDesc column
 * @method     Tblleads findOneByMentalIllnessDesc(string $MentalIllnessDesc) Return the first Tblleads filtered by the MentalIllnessDesc column
 * @method     Tblleads findOneByRiskTimeline(string $RiskTimeline) Return the first Tblleads filtered by the RiskTimeline column
 * @method     Tblleads findOneBySchoolHelp(string $SchoolHelp) Return the first Tblleads filtered by the SchoolHelp column
 * @method     Tblleads findOneByIEPOr504(string $IEPOr504) Return the first Tblleads filtered by the IEPOr504 column
 * @method     Tblleads findOneByAreasRequiringHelp(string $AreasRequiringHelp) Return the first Tblleads filtered by the AreasRequiringHelp column
 * @method     Tblleads findOneByIsRunaway(int $IsRunaway) Return the first Tblleads filtered by the IsRunaway column
 * @method     Tblleads findOneByRunawayOutcome(string $RunawayOutcome) Return the first Tblleads filtered by the RunawayOutcome column
 * @method     Tblleads findOneByAlcoholOrMarijuana(int $AlcoholOrMarijuana) Return the first Tblleads filtered by the AlcoholOrMarijuana column
 * @method     Tblleads findOneByExperimentOrAbuse(string $ExperimentOrAbuse) Return the first Tblleads filtered by the ExperimentOrAbuse column
 * @method     Tblleads findOneByDrugHistory(string $DrugHistory) Return the first Tblleads filtered by the DrugHistory column
 * @method     Tblleads findOneByRelHistory(string $RelHistory) Return the first Tblleads filtered by the RelHistory column
 * @method     Tblleads findOneByDevianceHistory(string $DevianceHistory) Return the first Tblleads filtered by the DevianceHistory column
 * @method     Tblleads findOneByInternetHistory(string $InternetHistory) Return the first Tblleads filtered by the InternetHistory column
 * @method     Tblleads findOneByHealthIssues(string $HealthIssues) Return the first Tblleads filtered by the HealthIssues column
 * @method     Tblleads findOneByAllergyHistory(string $AllergyHistory) Return the first Tblleads filtered by the AllergyHistory column
 * @method     Tblleads findOneBySchoolOnTrack(string $SchoolOnTrack) Return the first Tblleads filtered by the SchoolOnTrack column
 * @method     Tblleads findOneByExpelHistory(string $ExpelHistory) Return the first Tblleads filtered by the ExpelHistory column
 * @method     Tblleads findOneByArsonHistory(string $ArsonHistory) Return the first Tblleads filtered by the ArsonHistory column
 * @method     Tblleads findOneByIQ(string $IQ) Return the first Tblleads filtered by the IQ column
 * @method     Tblleads findOneByPhysicalLimits(string $PhysicalLimits) Return the first Tblleads filtered by the PhysicalLimits column
 * @method     Tblleads findOneByAwareOfTreatmentCosts(int $AwareOfTreatmentCosts) Return the first Tblleads filtered by the AwareOfTreatmentCosts column
 * @method     Tblleads findOneByResourcePlan(string $ResourcePlan) Return the first Tblleads filtered by the ResourcePlan column
 * @method     Tblleads findOneByTermsApprovedDate(string $TermsApprovedDate) Return the first Tblleads filtered by the TermsApprovedDate column
 * @method     Tblleads findOneByTermsApprovedMethod(string $TermsApprovedMethod) Return the first Tblleads filtered by the TermsApprovedMethod column
 * @method     Tblleads findOneByTermsApprovedBy(int $TermsApprovedBy) Return the first Tblleads filtered by the TermsApprovedBy column
 * @method     Tblleads findOneByIsMentalHealth(int $IsMentalHealth) Return the first Tblleads filtered by the IsMentalHealth column
 * @method     Tblleads findOneByIsDD(int $IsDD) Return the first Tblleads filtered by the IsDD column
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
 * @method     array findBySourceURL(string $SourceURL) Return Tblleads objects filtered by the SourceURL column
 * @method     array findBySource800Num(string $Source800Num) Return Tblleads objects filtered by the Source800Num column
 * @method     array findBySSN(string $SSN) Return Tblleads objects filtered by the SSN column
 * @method     array findByExpectToEnrollDate(string $ExpectToEnrollDate) Return Tblleads objects filtered by the ExpectToEnrollDate column
 * @method     array findByEthinicity(string $Ethinicity) Return Tblleads objects filtered by the Ethinicity column
 * @method     array findByHeight(string $Height) Return Tblleads objects filtered by the Height column
 * @method     array findByWeight(string $Weight) Return Tblleads objects filtered by the Weight column
 * @method     array findByEyeColor(string $EyeColor) Return Tblleads objects filtered by the EyeColor column
 * @method     array findByHairColor(string $HairColor) Return Tblleads objects filtered by the HairColor column
 * @method     array findByShoeSize(string $ShoeSize) Return Tblleads objects filtered by the ShoeSize column
 * @method     array findByShirtSize(string $ShirtSize) Return Tblleads objects filtered by the ShirtSize column
 * @method     array findByWaistSize(string $WaistSize) Return Tblleads objects filtered by the WaistSize column
 * @method     array findBySchoolGrade(string $SchoolGrade) Return Tblleads objects filtered by the SchoolGrade column
 * @method     array findByReligion(string $Religion) Return Tblleads objects filtered by the Religion column
 * @method     array findByECName(string $ECName) Return Tblleads objects filtered by the ECName column
 * @method     array findByECRelationship(string $ECRelationship) Return Tblleads objects filtered by the ECRelationship column
 * @method     array findByECPhone(string $ECPhone) Return Tblleads objects filtered by the ECPhone column
 * @method     array findByECAddress(string $ECAddress) Return Tblleads objects filtered by the ECAddress column
 * @method     array findByECCity(string $ECCity) Return Tblleads objects filtered by the ECCity column
 * @method     array findByECState(string $ECState) Return Tblleads objects filtered by the ECState column
 * @method     array findByECZip(string $ECZip) Return Tblleads objects filtered by the ECZip column
 * @method     array findByGuardRelationship(string $GuardRelationship) Return Tblleads objects filtered by the GuardRelationship column
 * @method     array findByGuardName(string $GuardName) Return Tblleads objects filtered by the GuardName column
 * @method     array findByGuardAddress(string $GuardAddress) Return Tblleads objects filtered by the GuardAddress column
 * @method     array findByGuardCity(string $GuardCity) Return Tblleads objects filtered by the GuardCity column
 * @method     array findByGuardState(string $GuardState) Return Tblleads objects filtered by the GuardState column
 * @method     array findByGuardZip(string $GuardZip) Return Tblleads objects filtered by the GuardZip column
 * @method     array findByGuardHomePhone(string $GuardHomePhone) Return Tblleads objects filtered by the GuardHomePhone column
 * @method     array findByGuardMobilePhone(string $GuardMobilePhone) Return Tblleads objects filtered by the GuardMobilePhone column
 * @method     array findByGuardEmail(string $GuardEmail) Return Tblleads objects filtered by the GuardEmail column
 * @method     array findByGuardFax(string $GuardFax) Return Tblleads objects filtered by the GuardFax column
 * @method     array findByGuardMethod(string $GuardMethod) Return Tblleads objects filtered by the GuardMethod column
 * @method     array findByGuardSponsor(int $GuardSponsor) Return Tblleads objects filtered by the GuardSponsor column
 * @method     array findByGuardLegalCust(int $GuardLegalCust) Return Tblleads objects filtered by the GuardLegalCust column
 * @method     array findByGuardPhysCust(int $GuardPhysCust) Return Tblleads objects filtered by the GuardPhysCust column
 * @method     array findByGuardEC(int $GuardEC) Return Tblleads objects filtered by the GuardEC column
 * @method     array findByGuardPG(int $GuardPG) Return Tblleads objects filtered by the GuardPG column
 * @method     array findByGuardDOB(string $GuardDOB) Return Tblleads objects filtered by the GuardDOB column
 * @method     array findByGuardSSN(string $GuardSSN) Return Tblleads objects filtered by the GuardSSN column
 * @method     array findByGuardJobTitle(string $GuardJobTitle) Return Tblleads objects filtered by the GuardJobTitle column
 * @method     array findByGuardEmployer(string $GuardEmployer) Return Tblleads objects filtered by the GuardEmployer column
 * @method     array findByGuardWorkPhone(string $GuardWorkPhone) Return Tblleads objects filtered by the GuardWorkPhone column
 * @method     array findByGuardWorkEmail(string $GuardWorkEmail) Return Tblleads objects filtered by the GuardWorkEmail column
 * @method     array findByGuardWorkFax(string $GuardWorkFax) Return Tblleads objects filtered by the GuardWorkFax column
 * @method     array findByGuardReligion(string $GuardReligion) Return Tblleads objects filtered by the GuardReligion column
 * @method     array findByGuardRelDesc(string $GuardRelDesc) Return Tblleads objects filtered by the GuardRelDesc column
 * @method     array findByHowHear(string $HowHear) Return Tblleads objects filtered by the HowHear column
 * @method     array findByRefSource(string $RefSource) Return Tblleads objects filtered by the RefSource column
 * @method     array findByRefReason(string $RefReason) Return Tblleads objects filtered by the RefReason column
 * @method     array findByPreAppFilePath(string $PreAppFilePath) Return Tblleads objects filtered by the PreAppFilePath column
 * @method     array findByExternalID(string $ExternalID) Return Tblleads objects filtered by the ExternalID column
 * @method     array findByChildName(string $ChildName) Return Tblleads objects filtered by the ChildName column
 * @method     array findByMonthlyBudget(string $MonthlyBudget) Return Tblleads objects filtered by the MonthlyBudget column
 * @method     array findByServicesPrefered(string $ServicesPrefered) Return Tblleads objects filtered by the ServicesPrefered column
 * @method     array findByInsurancePhone(string $InsurancePhone) Return Tblleads objects filtered by the InsurancePhone column
 * @method     array findByInsuranceMemberID(string $InsuranceMemberID) Return Tblleads objects filtered by the InsuranceMemberID column
 * @method     array findByInsuranceGroupID(string $InsuranceGroupID) Return Tblleads objects filtered by the InsuranceGroupID column
 * @method     array findByInsurancePolicyID(string $InsurancePolicyID) Return Tblleads objects filtered by the InsurancePolicyID column
 * @method     array findByInquiryReason(string $InquiryReason) Return Tblleads objects filtered by the InquiryReason column
 * @method     array findByIsEmergency(int $IsEmergency) Return Tblleads objects filtered by the IsEmergency column
 * @method     array findByChildReadingLevel(string $ChildReadingLevel) Return Tblleads objects filtered by the ChildReadingLevel column
 * @method     array findBySuicidal(string $Suicidal) Return Tblleads objects filtered by the Suicidal column
 * @method     array findByPastSuicidalDesc(string $PastSuicidalDesc) Return Tblleads objects filtered by the PastSuicidalDesc column
 * @method     array findBySuicideAttemptDesc(string $SuicideAttemptDesc) Return Tblleads objects filtered by the SuicideAttemptDesc column
 * @method     array findBySelfHarmDesc(string $SelfHarmDesc) Return Tblleads objects filtered by the SelfHarmDesc column
 * @method     array findBySuicideDocNotes(string $SuicideDocNotes) Return Tblleads objects filtered by the SuicideDocNotes column
 * @method     array findByHistoryViolence(string $HistoryViolence) Return Tblleads objects filtered by the HistoryViolence column
 * @method     array findByLegalDesc(string $LegalDesc) Return Tblleads objects filtered by the LegalDesc column
 * @method     array findByArrestedDesc(string $ArrestedDesc) Return Tblleads objects filtered by the ArrestedDesc column
 * @method     array findByProbationDesc(string $ProbationDesc) Return Tblleads objects filtered by the ProbationDesc column
 * @method     array findByCourtOrderDesc(string $CourtOrderDesc) Return Tblleads objects filtered by the CourtOrderDesc column
 * @method     array findByTherapyDesc(string $TherapyDesc) Return Tblleads objects filtered by the TherapyDesc column
 * @method     array findByDiagnosisDesc(string $DiagnosisDesc) Return Tblleads objects filtered by the DiagnosisDesc column
 * @method     array findByMedDesc(string $MedDesc) Return Tblleads objects filtered by the MedDesc column
 * @method     array findByMentalIllnessDesc(string $MentalIllnessDesc) Return Tblleads objects filtered by the MentalIllnessDesc column
 * @method     array findByRiskTimeline(string $RiskTimeline) Return Tblleads objects filtered by the RiskTimeline column
 * @method     array findBySchoolHelp(string $SchoolHelp) Return Tblleads objects filtered by the SchoolHelp column
 * @method     array findByIEPOr504(string $IEPOr504) Return Tblleads objects filtered by the IEPOr504 column
 * @method     array findByAreasRequiringHelp(string $AreasRequiringHelp) Return Tblleads objects filtered by the AreasRequiringHelp column
 * @method     array findByIsRunaway(int $IsRunaway) Return Tblleads objects filtered by the IsRunaway column
 * @method     array findByRunawayOutcome(string $RunawayOutcome) Return Tblleads objects filtered by the RunawayOutcome column
 * @method     array findByAlcoholOrMarijuana(int $AlcoholOrMarijuana) Return Tblleads objects filtered by the AlcoholOrMarijuana column
 * @method     array findByExperimentOrAbuse(string $ExperimentOrAbuse) Return Tblleads objects filtered by the ExperimentOrAbuse column
 * @method     array findByDrugHistory(string $DrugHistory) Return Tblleads objects filtered by the DrugHistory column
 * @method     array findByRelHistory(string $RelHistory) Return Tblleads objects filtered by the RelHistory column
 * @method     array findByDevianceHistory(string $DevianceHistory) Return Tblleads objects filtered by the DevianceHistory column
 * @method     array findByInternetHistory(string $InternetHistory) Return Tblleads objects filtered by the InternetHistory column
 * @method     array findByHealthIssues(string $HealthIssues) Return Tblleads objects filtered by the HealthIssues column
 * @method     array findByAllergyHistory(string $AllergyHistory) Return Tblleads objects filtered by the AllergyHistory column
 * @method     array findBySchoolOnTrack(string $SchoolOnTrack) Return Tblleads objects filtered by the SchoolOnTrack column
 * @method     array findByExpelHistory(string $ExpelHistory) Return Tblleads objects filtered by the ExpelHistory column
 * @method     array findByArsonHistory(string $ArsonHistory) Return Tblleads objects filtered by the ArsonHistory column
 * @method     array findByIQ(string $IQ) Return Tblleads objects filtered by the IQ column
 * @method     array findByPhysicalLimits(string $PhysicalLimits) Return Tblleads objects filtered by the PhysicalLimits column
 * @method     array findByAwareOfTreatmentCosts(int $AwareOfTreatmentCosts) Return Tblleads objects filtered by the AwareOfTreatmentCosts column
 * @method     array findByResourcePlan(string $ResourcePlan) Return Tblleads objects filtered by the ResourcePlan column
 * @method     array findByTermsApprovedDate(string $TermsApprovedDate) Return Tblleads objects filtered by the TermsApprovedDate column
 * @method     array findByTermsApprovedMethod(string $TermsApprovedMethod) Return Tblleads objects filtered by the TermsApprovedMethod column
 * @method     array findByTermsApprovedBy(int $TermsApprovedBy) Return Tblleads objects filtered by the TermsApprovedBy column
 * @method     array findByIsMentalHealth(int $IsMentalHealth) Return Tblleads objects filtered by the IsMentalHealth column
 * @method     array findByIsDD(int $IsDD) Return Tblleads objects filtered by the IsDD column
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
	 * Filter the query on the SourceURL column
	 * 
	 * @param     string $sourceURL The value to use as filter.
	 *            Accepts wildcards (* and % trigger a LIKE)
	 * @param     string $comparison Operator to use for the column comparison, defaults to Criteria::EQUAL
	 *
	 * @return    TblleadsQuery The current query, for fluid interface
	 */
	public function filterBySourceURL($sourceURL = null, $comparison = null)
	{
		if (null === $comparison) {
			if (is_array($sourceURL)) {
				$comparison = Criteria::IN;
			} elseif (preg_match('/[\%\*]/', $sourceURL)) {
				$sourceURL = str_replace('*', '%', $sourceURL);
				$comparison = Criteria::LIKE;
			}
		}
		return $this->addUsingAlias(TblleadsPeer::SOURCEURL, $sourceURL, $comparison);
	}

	/**
	 * Filter the query on the Source800Num column
	 * 
	 * @param     string $source800Num The value to use as filter.
	 *            Accepts wildcards (* and % trigger a LIKE)
	 * @param     string $comparison Operator to use for the column comparison, defaults to Criteria::EQUAL
	 *
	 * @return    TblleadsQuery The current query, for fluid interface
	 */
	public function filterBySource800Num($source800Num = null, $comparison = null)
	{
		if (null === $comparison) {
			if (is_array($source800Num)) {
				$comparison = Criteria::IN;
			} elseif (preg_match('/[\%\*]/', $source800Num)) {
				$source800Num = str_replace('*', '%', $source800Num);
				$comparison = Criteria::LIKE;
			}
		}
		return $this->addUsingAlias(TblleadsPeer::SOURCE800NUM, $source800Num, $comparison);
	}

	/**
	 * Filter the query on the SSN column
	 * 
	 * @param     string $sSN The value to use as filter.
	 *            Accepts wildcards (* and % trigger a LIKE)
	 * @param     string $comparison Operator to use for the column comparison, defaults to Criteria::EQUAL
	 *
	 * @return    TblleadsQuery The current query, for fluid interface
	 */
	public function filterBySSN($sSN = null, $comparison = null)
	{
		if (null === $comparison) {
			if (is_array($sSN)) {
				$comparison = Criteria::IN;
			} elseif (preg_match('/[\%\*]/', $sSN)) {
				$sSN = str_replace('*', '%', $sSN);
				$comparison = Criteria::LIKE;
			}
		}
		return $this->addUsingAlias(TblleadsPeer::SSN, $sSN, $comparison);
	}

	/**
	 * Filter the query on the ExpectToEnrollDate column
	 * 
	 * @param     string|array $expectToEnrollDate The value to use as filter.
	 *            Accepts an associative array('min' => $minValue, 'max' => $maxValue)
	 * @param     string $comparison Operator to use for the column comparison, defaults to Criteria::EQUAL
	 *
	 * @return    TblleadsQuery The current query, for fluid interface
	 */
	public function filterByExpectToEnrollDate($expectToEnrollDate = null, $comparison = null)
	{
		if (is_array($expectToEnrollDate)) {
			$useMinMax = false;
			if (isset($expectToEnrollDate['min'])) {
				$this->addUsingAlias(TblleadsPeer::EXPECTTOENROLLDATE, $expectToEnrollDate['min'], Criteria::GREATER_EQUAL);
				$useMinMax = true;
			}
			if (isset($expectToEnrollDate['max'])) {
				$this->addUsingAlias(TblleadsPeer::EXPECTTOENROLLDATE, $expectToEnrollDate['max'], Criteria::LESS_EQUAL);
				$useMinMax = true;
			}
			if ($useMinMax) {
				return $this;
			}
			if (null === $comparison) {
				$comparison = Criteria::IN;
			}
		}
		return $this->addUsingAlias(TblleadsPeer::EXPECTTOENROLLDATE, $expectToEnrollDate, $comparison);
	}

	/**
	 * Filter the query on the Ethinicity column
	 * 
	 * @param     string $ethinicity The value to use as filter.
	 *            Accepts wildcards (* and % trigger a LIKE)
	 * @param     string $comparison Operator to use for the column comparison, defaults to Criteria::EQUAL
	 *
	 * @return    TblleadsQuery The current query, for fluid interface
	 */
	public function filterByEthinicity($ethinicity = null, $comparison = null)
	{
		if (null === $comparison) {
			if (is_array($ethinicity)) {
				$comparison = Criteria::IN;
			} elseif (preg_match('/[\%\*]/', $ethinicity)) {
				$ethinicity = str_replace('*', '%', $ethinicity);
				$comparison = Criteria::LIKE;
			}
		}
		return $this->addUsingAlias(TblleadsPeer::ETHINICITY, $ethinicity, $comparison);
	}

	/**
	 * Filter the query on the Height column
	 * 
	 * @param     string $height The value to use as filter.
	 *            Accepts wildcards (* and % trigger a LIKE)
	 * @param     string $comparison Operator to use for the column comparison, defaults to Criteria::EQUAL
	 *
	 * @return    TblleadsQuery The current query, for fluid interface
	 */
	public function filterByHeight($height = null, $comparison = null)
	{
		if (null === $comparison) {
			if (is_array($height)) {
				$comparison = Criteria::IN;
			} elseif (preg_match('/[\%\*]/', $height)) {
				$height = str_replace('*', '%', $height);
				$comparison = Criteria::LIKE;
			}
		}
		return $this->addUsingAlias(TblleadsPeer::HEIGHT, $height, $comparison);
	}

	/**
	 * Filter the query on the Weight column
	 * 
	 * @param     string $weight The value to use as filter.
	 *            Accepts wildcards (* and % trigger a LIKE)
	 * @param     string $comparison Operator to use for the column comparison, defaults to Criteria::EQUAL
	 *
	 * @return    TblleadsQuery The current query, for fluid interface
	 */
	public function filterByWeight($weight = null, $comparison = null)
	{
		if (null === $comparison) {
			if (is_array($weight)) {
				$comparison = Criteria::IN;
			} elseif (preg_match('/[\%\*]/', $weight)) {
				$weight = str_replace('*', '%', $weight);
				$comparison = Criteria::LIKE;
			}
		}
		return $this->addUsingAlias(TblleadsPeer::WEIGHT, $weight, $comparison);
	}

	/**
	 * Filter the query on the EyeColor column
	 * 
	 * @param     string $eyeColor The value to use as filter.
	 *            Accepts wildcards (* and % trigger a LIKE)
	 * @param     string $comparison Operator to use for the column comparison, defaults to Criteria::EQUAL
	 *
	 * @return    TblleadsQuery The current query, for fluid interface
	 */
	public function filterByEyeColor($eyeColor = null, $comparison = null)
	{
		if (null === $comparison) {
			if (is_array($eyeColor)) {
				$comparison = Criteria::IN;
			} elseif (preg_match('/[\%\*]/', $eyeColor)) {
				$eyeColor = str_replace('*', '%', $eyeColor);
				$comparison = Criteria::LIKE;
			}
		}
		return $this->addUsingAlias(TblleadsPeer::EYECOLOR, $eyeColor, $comparison);
	}

	/**
	 * Filter the query on the HairColor column
	 * 
	 * @param     string $hairColor The value to use as filter.
	 *            Accepts wildcards (* and % trigger a LIKE)
	 * @param     string $comparison Operator to use for the column comparison, defaults to Criteria::EQUAL
	 *
	 * @return    TblleadsQuery The current query, for fluid interface
	 */
	public function filterByHairColor($hairColor = null, $comparison = null)
	{
		if (null === $comparison) {
			if (is_array($hairColor)) {
				$comparison = Criteria::IN;
			} elseif (preg_match('/[\%\*]/', $hairColor)) {
				$hairColor = str_replace('*', '%', $hairColor);
				$comparison = Criteria::LIKE;
			}
		}
		return $this->addUsingAlias(TblleadsPeer::HAIRCOLOR, $hairColor, $comparison);
	}

	/**
	 * Filter the query on the ShoeSize column
	 * 
	 * @param     string $shoeSize The value to use as filter.
	 *            Accepts wildcards (* and % trigger a LIKE)
	 * @param     string $comparison Operator to use for the column comparison, defaults to Criteria::EQUAL
	 *
	 * @return    TblleadsQuery The current query, for fluid interface
	 */
	public function filterByShoeSize($shoeSize = null, $comparison = null)
	{
		if (null === $comparison) {
			if (is_array($shoeSize)) {
				$comparison = Criteria::IN;
			} elseif (preg_match('/[\%\*]/', $shoeSize)) {
				$shoeSize = str_replace('*', '%', $shoeSize);
				$comparison = Criteria::LIKE;
			}
		}
		return $this->addUsingAlias(TblleadsPeer::SHOESIZE, $shoeSize, $comparison);
	}

	/**
	 * Filter the query on the ShirtSize column
	 * 
	 * @param     string $shirtSize The value to use as filter.
	 *            Accepts wildcards (* and % trigger a LIKE)
	 * @param     string $comparison Operator to use for the column comparison, defaults to Criteria::EQUAL
	 *
	 * @return    TblleadsQuery The current query, for fluid interface
	 */
	public function filterByShirtSize($shirtSize = null, $comparison = null)
	{
		if (null === $comparison) {
			if (is_array($shirtSize)) {
				$comparison = Criteria::IN;
			} elseif (preg_match('/[\%\*]/', $shirtSize)) {
				$shirtSize = str_replace('*', '%', $shirtSize);
				$comparison = Criteria::LIKE;
			}
		}
		return $this->addUsingAlias(TblleadsPeer::SHIRTSIZE, $shirtSize, $comparison);
	}

	/**
	 * Filter the query on the WaistSize column
	 * 
	 * @param     string $waistSize The value to use as filter.
	 *            Accepts wildcards (* and % trigger a LIKE)
	 * @param     string $comparison Operator to use for the column comparison, defaults to Criteria::EQUAL
	 *
	 * @return    TblleadsQuery The current query, for fluid interface
	 */
	public function filterByWaistSize($waistSize = null, $comparison = null)
	{
		if (null === $comparison) {
			if (is_array($waistSize)) {
				$comparison = Criteria::IN;
			} elseif (preg_match('/[\%\*]/', $waistSize)) {
				$waistSize = str_replace('*', '%', $waistSize);
				$comparison = Criteria::LIKE;
			}
		}
		return $this->addUsingAlias(TblleadsPeer::WAISTSIZE, $waistSize, $comparison);
	}

	/**
	 * Filter the query on the SchoolGrade column
	 * 
	 * @param     string $schoolGrade The value to use as filter.
	 *            Accepts wildcards (* and % trigger a LIKE)
	 * @param     string $comparison Operator to use for the column comparison, defaults to Criteria::EQUAL
	 *
	 * @return    TblleadsQuery The current query, for fluid interface
	 */
	public function filterBySchoolGrade($schoolGrade = null, $comparison = null)
	{
		if (null === $comparison) {
			if (is_array($schoolGrade)) {
				$comparison = Criteria::IN;
			} elseif (preg_match('/[\%\*]/', $schoolGrade)) {
				$schoolGrade = str_replace('*', '%', $schoolGrade);
				$comparison = Criteria::LIKE;
			}
		}
		return $this->addUsingAlias(TblleadsPeer::SCHOOLGRADE, $schoolGrade, $comparison);
	}

	/**
	 * Filter the query on the Religion column
	 * 
	 * @param     string $religion The value to use as filter.
	 *            Accepts wildcards (* and % trigger a LIKE)
	 * @param     string $comparison Operator to use for the column comparison, defaults to Criteria::EQUAL
	 *
	 * @return    TblleadsQuery The current query, for fluid interface
	 */
	public function filterByReligion($religion = null, $comparison = null)
	{
		if (null === $comparison) {
			if (is_array($religion)) {
				$comparison = Criteria::IN;
			} elseif (preg_match('/[\%\*]/', $religion)) {
				$religion = str_replace('*', '%', $religion);
				$comparison = Criteria::LIKE;
			}
		}
		return $this->addUsingAlias(TblleadsPeer::RELIGION, $religion, $comparison);
	}

	/**
	 * Filter the query on the ECName column
	 * 
	 * @param     string $eCName The value to use as filter.
	 *            Accepts wildcards (* and % trigger a LIKE)
	 * @param     string $comparison Operator to use for the column comparison, defaults to Criteria::EQUAL
	 *
	 * @return    TblleadsQuery The current query, for fluid interface
	 */
	public function filterByECName($eCName = null, $comparison = null)
	{
		if (null === $comparison) {
			if (is_array($eCName)) {
				$comparison = Criteria::IN;
			} elseif (preg_match('/[\%\*]/', $eCName)) {
				$eCName = str_replace('*', '%', $eCName);
				$comparison = Criteria::LIKE;
			}
		}
		return $this->addUsingAlias(TblleadsPeer::ECNAME, $eCName, $comparison);
	}

	/**
	 * Filter the query on the ECRelationship column
	 * 
	 * @param     string $eCRelationship The value to use as filter.
	 *            Accepts wildcards (* and % trigger a LIKE)
	 * @param     string $comparison Operator to use for the column comparison, defaults to Criteria::EQUAL
	 *
	 * @return    TblleadsQuery The current query, for fluid interface
	 */
	public function filterByECRelationship($eCRelationship = null, $comparison = null)
	{
		if (null === $comparison) {
			if (is_array($eCRelationship)) {
				$comparison = Criteria::IN;
			} elseif (preg_match('/[\%\*]/', $eCRelationship)) {
				$eCRelationship = str_replace('*', '%', $eCRelationship);
				$comparison = Criteria::LIKE;
			}
		}
		return $this->addUsingAlias(TblleadsPeer::ECRELATIONSHIP, $eCRelationship, $comparison);
	}

	/**
	 * Filter the query on the ECPhone column
	 * 
	 * @param     string $eCPhone The value to use as filter.
	 *            Accepts wildcards (* and % trigger a LIKE)
	 * @param     string $comparison Operator to use for the column comparison, defaults to Criteria::EQUAL
	 *
	 * @return    TblleadsQuery The current query, for fluid interface
	 */
	public function filterByECPhone($eCPhone = null, $comparison = null)
	{
		if (null === $comparison) {
			if (is_array($eCPhone)) {
				$comparison = Criteria::IN;
			} elseif (preg_match('/[\%\*]/', $eCPhone)) {
				$eCPhone = str_replace('*', '%', $eCPhone);
				$comparison = Criteria::LIKE;
			}
		}
		return $this->addUsingAlias(TblleadsPeer::ECPHONE, $eCPhone, $comparison);
	}

	/**
	 * Filter the query on the ECAddress column
	 * 
	 * @param     string $eCAddress The value to use as filter.
	 *            Accepts wildcards (* and % trigger a LIKE)
	 * @param     string $comparison Operator to use for the column comparison, defaults to Criteria::EQUAL
	 *
	 * @return    TblleadsQuery The current query, for fluid interface
	 */
	public function filterByECAddress($eCAddress = null, $comparison = null)
	{
		if (null === $comparison) {
			if (is_array($eCAddress)) {
				$comparison = Criteria::IN;
			} elseif (preg_match('/[\%\*]/', $eCAddress)) {
				$eCAddress = str_replace('*', '%', $eCAddress);
				$comparison = Criteria::LIKE;
			}
		}
		return $this->addUsingAlias(TblleadsPeer::ECADDRESS, $eCAddress, $comparison);
	}

	/**
	 * Filter the query on the ECCity column
	 * 
	 * @param     string $eCCity The value to use as filter.
	 *            Accepts wildcards (* and % trigger a LIKE)
	 * @param     string $comparison Operator to use for the column comparison, defaults to Criteria::EQUAL
	 *
	 * @return    TblleadsQuery The current query, for fluid interface
	 */
	public function filterByECCity($eCCity = null, $comparison = null)
	{
		if (null === $comparison) {
			if (is_array($eCCity)) {
				$comparison = Criteria::IN;
			} elseif (preg_match('/[\%\*]/', $eCCity)) {
				$eCCity = str_replace('*', '%', $eCCity);
				$comparison = Criteria::LIKE;
			}
		}
		return $this->addUsingAlias(TblleadsPeer::ECCITY, $eCCity, $comparison);
	}

	/**
	 * Filter the query on the ECState column
	 * 
	 * @param     string $eCState The value to use as filter.
	 *            Accepts wildcards (* and % trigger a LIKE)
	 * @param     string $comparison Operator to use for the column comparison, defaults to Criteria::EQUAL
	 *
	 * @return    TblleadsQuery The current query, for fluid interface
	 */
	public function filterByECState($eCState = null, $comparison = null)
	{
		if (null === $comparison) {
			if (is_array($eCState)) {
				$comparison = Criteria::IN;
			} elseif (preg_match('/[\%\*]/', $eCState)) {
				$eCState = str_replace('*', '%', $eCState);
				$comparison = Criteria::LIKE;
			}
		}
		return $this->addUsingAlias(TblleadsPeer::ECSTATE, $eCState, $comparison);
	}

	/**
	 * Filter the query on the ECZip column
	 * 
	 * @param     string $eCZip The value to use as filter.
	 *            Accepts wildcards (* and % trigger a LIKE)
	 * @param     string $comparison Operator to use for the column comparison, defaults to Criteria::EQUAL
	 *
	 * @return    TblleadsQuery The current query, for fluid interface
	 */
	public function filterByECZip($eCZip = null, $comparison = null)
	{
		if (null === $comparison) {
			if (is_array($eCZip)) {
				$comparison = Criteria::IN;
			} elseif (preg_match('/[\%\*]/', $eCZip)) {
				$eCZip = str_replace('*', '%', $eCZip);
				$comparison = Criteria::LIKE;
			}
		}
		return $this->addUsingAlias(TblleadsPeer::ECZIP, $eCZip, $comparison);
	}

	/**
	 * Filter the query on the GuardRelationship column
	 * 
	 * @param     string $guardRelationship The value to use as filter.
	 *            Accepts wildcards (* and % trigger a LIKE)
	 * @param     string $comparison Operator to use for the column comparison, defaults to Criteria::EQUAL
	 *
	 * @return    TblleadsQuery The current query, for fluid interface
	 */
	public function filterByGuardRelationship($guardRelationship = null, $comparison = null)
	{
		if (null === $comparison) {
			if (is_array($guardRelationship)) {
				$comparison = Criteria::IN;
			} elseif (preg_match('/[\%\*]/', $guardRelationship)) {
				$guardRelationship = str_replace('*', '%', $guardRelationship);
				$comparison = Criteria::LIKE;
			}
		}
		return $this->addUsingAlias(TblleadsPeer::GUARDRELATIONSHIP, $guardRelationship, $comparison);
	}

	/**
	 * Filter the query on the GuardName column
	 * 
	 * @param     string $guardName The value to use as filter.
	 *            Accepts wildcards (* and % trigger a LIKE)
	 * @param     string $comparison Operator to use for the column comparison, defaults to Criteria::EQUAL
	 *
	 * @return    TblleadsQuery The current query, for fluid interface
	 */
	public function filterByGuardName($guardName = null, $comparison = null)
	{
		if (null === $comparison) {
			if (is_array($guardName)) {
				$comparison = Criteria::IN;
			} elseif (preg_match('/[\%\*]/', $guardName)) {
				$guardName = str_replace('*', '%', $guardName);
				$comparison = Criteria::LIKE;
			}
		}
		return $this->addUsingAlias(TblleadsPeer::GUARDNAME, $guardName, $comparison);
	}

	/**
	 * Filter the query on the GuardAddress column
	 * 
	 * @param     string $guardAddress The value to use as filter.
	 *            Accepts wildcards (* and % trigger a LIKE)
	 * @param     string $comparison Operator to use for the column comparison, defaults to Criteria::EQUAL
	 *
	 * @return    TblleadsQuery The current query, for fluid interface
	 */
	public function filterByGuardAddress($guardAddress = null, $comparison = null)
	{
		if (null === $comparison) {
			if (is_array($guardAddress)) {
				$comparison = Criteria::IN;
			} elseif (preg_match('/[\%\*]/', $guardAddress)) {
				$guardAddress = str_replace('*', '%', $guardAddress);
				$comparison = Criteria::LIKE;
			}
		}
		return $this->addUsingAlias(TblleadsPeer::GUARDADDRESS, $guardAddress, $comparison);
	}

	/**
	 * Filter the query on the GuardCity column
	 * 
	 * @param     string $guardCity The value to use as filter.
	 *            Accepts wildcards (* and % trigger a LIKE)
	 * @param     string $comparison Operator to use for the column comparison, defaults to Criteria::EQUAL
	 *
	 * @return    TblleadsQuery The current query, for fluid interface
	 */
	public function filterByGuardCity($guardCity = null, $comparison = null)
	{
		if (null === $comparison) {
			if (is_array($guardCity)) {
				$comparison = Criteria::IN;
			} elseif (preg_match('/[\%\*]/', $guardCity)) {
				$guardCity = str_replace('*', '%', $guardCity);
				$comparison = Criteria::LIKE;
			}
		}
		return $this->addUsingAlias(TblleadsPeer::GUARDCITY, $guardCity, $comparison);
	}

	/**
	 * Filter the query on the GuardState column
	 * 
	 * @param     string $guardState The value to use as filter.
	 *            Accepts wildcards (* and % trigger a LIKE)
	 * @param     string $comparison Operator to use for the column comparison, defaults to Criteria::EQUAL
	 *
	 * @return    TblleadsQuery The current query, for fluid interface
	 */
	public function filterByGuardState($guardState = null, $comparison = null)
	{
		if (null === $comparison) {
			if (is_array($guardState)) {
				$comparison = Criteria::IN;
			} elseif (preg_match('/[\%\*]/', $guardState)) {
				$guardState = str_replace('*', '%', $guardState);
				$comparison = Criteria::LIKE;
			}
		}
		return $this->addUsingAlias(TblleadsPeer::GUARDSTATE, $guardState, $comparison);
	}

	/**
	 * Filter the query on the GuardZip column
	 * 
	 * @param     string $guardZip The value to use as filter.
	 *            Accepts wildcards (* and % trigger a LIKE)
	 * @param     string $comparison Operator to use for the column comparison, defaults to Criteria::EQUAL
	 *
	 * @return    TblleadsQuery The current query, for fluid interface
	 */
	public function filterByGuardZip($guardZip = null, $comparison = null)
	{
		if (null === $comparison) {
			if (is_array($guardZip)) {
				$comparison = Criteria::IN;
			} elseif (preg_match('/[\%\*]/', $guardZip)) {
				$guardZip = str_replace('*', '%', $guardZip);
				$comparison = Criteria::LIKE;
			}
		}
		return $this->addUsingAlias(TblleadsPeer::GUARDZIP, $guardZip, $comparison);
	}

	/**
	 * Filter the query on the GuardHomePhone column
	 * 
	 * @param     string $guardHomePhone The value to use as filter.
	 *            Accepts wildcards (* and % trigger a LIKE)
	 * @param     string $comparison Operator to use for the column comparison, defaults to Criteria::EQUAL
	 *
	 * @return    TblleadsQuery The current query, for fluid interface
	 */
	public function filterByGuardHomePhone($guardHomePhone = null, $comparison = null)
	{
		if (null === $comparison) {
			if (is_array($guardHomePhone)) {
				$comparison = Criteria::IN;
			} elseif (preg_match('/[\%\*]/', $guardHomePhone)) {
				$guardHomePhone = str_replace('*', '%', $guardHomePhone);
				$comparison = Criteria::LIKE;
			}
		}
		return $this->addUsingAlias(TblleadsPeer::GUARDHOMEPHONE, $guardHomePhone, $comparison);
	}

	/**
	 * Filter the query on the GuardMobilePhone column
	 * 
	 * @param     string $guardMobilePhone The value to use as filter.
	 *            Accepts wildcards (* and % trigger a LIKE)
	 * @param     string $comparison Operator to use for the column comparison, defaults to Criteria::EQUAL
	 *
	 * @return    TblleadsQuery The current query, for fluid interface
	 */
	public function filterByGuardMobilePhone($guardMobilePhone = null, $comparison = null)
	{
		if (null === $comparison) {
			if (is_array($guardMobilePhone)) {
				$comparison = Criteria::IN;
			} elseif (preg_match('/[\%\*]/', $guardMobilePhone)) {
				$guardMobilePhone = str_replace('*', '%', $guardMobilePhone);
				$comparison = Criteria::LIKE;
			}
		}
		return $this->addUsingAlias(TblleadsPeer::GUARDMOBILEPHONE, $guardMobilePhone, $comparison);
	}

	/**
	 * Filter the query on the GuardEmail column
	 * 
	 * @param     string $guardEmail The value to use as filter.
	 *            Accepts wildcards (* and % trigger a LIKE)
	 * @param     string $comparison Operator to use for the column comparison, defaults to Criteria::EQUAL
	 *
	 * @return    TblleadsQuery The current query, for fluid interface
	 */
	public function filterByGuardEmail($guardEmail = null, $comparison = null)
	{
		if (null === $comparison) {
			if (is_array($guardEmail)) {
				$comparison = Criteria::IN;
			} elseif (preg_match('/[\%\*]/', $guardEmail)) {
				$guardEmail = str_replace('*', '%', $guardEmail);
				$comparison = Criteria::LIKE;
			}
		}
		return $this->addUsingAlias(TblleadsPeer::GUARDEMAIL, $guardEmail, $comparison);
	}

	/**
	 * Filter the query on the GuardFax column
	 * 
	 * @param     string $guardFax The value to use as filter.
	 *            Accepts wildcards (* and % trigger a LIKE)
	 * @param     string $comparison Operator to use for the column comparison, defaults to Criteria::EQUAL
	 *
	 * @return    TblleadsQuery The current query, for fluid interface
	 */
	public function filterByGuardFax($guardFax = null, $comparison = null)
	{
		if (null === $comparison) {
			if (is_array($guardFax)) {
				$comparison = Criteria::IN;
			} elseif (preg_match('/[\%\*]/', $guardFax)) {
				$guardFax = str_replace('*', '%', $guardFax);
				$comparison = Criteria::LIKE;
			}
		}
		return $this->addUsingAlias(TblleadsPeer::GUARDFAX, $guardFax, $comparison);
	}

	/**
	 * Filter the query on the GuardMethod column
	 * 
	 * @param     string $guardMethod The value to use as filter.
	 *            Accepts wildcards (* and % trigger a LIKE)
	 * @param     string $comparison Operator to use for the column comparison, defaults to Criteria::EQUAL
	 *
	 * @return    TblleadsQuery The current query, for fluid interface
	 */
	public function filterByGuardMethod($guardMethod = null, $comparison = null)
	{
		if (null === $comparison) {
			if (is_array($guardMethod)) {
				$comparison = Criteria::IN;
			} elseif (preg_match('/[\%\*]/', $guardMethod)) {
				$guardMethod = str_replace('*', '%', $guardMethod);
				$comparison = Criteria::LIKE;
			}
		}
		return $this->addUsingAlias(TblleadsPeer::GUARDMETHOD, $guardMethod, $comparison);
	}

	/**
	 * Filter the query on the GuardSponsor column
	 * 
	 * @param     int|array $guardSponsor The value to use as filter.
	 *            Accepts an associative array('min' => $minValue, 'max' => $maxValue)
	 * @param     string $comparison Operator to use for the column comparison, defaults to Criteria::EQUAL
	 *
	 * @return    TblleadsQuery The current query, for fluid interface
	 */
	public function filterByGuardSponsor($guardSponsor = null, $comparison = null)
	{
		if (is_array($guardSponsor)) {
			$useMinMax = false;
			if (isset($guardSponsor['min'])) {
				$this->addUsingAlias(TblleadsPeer::GUARDSPONSOR, $guardSponsor['min'], Criteria::GREATER_EQUAL);
				$useMinMax = true;
			}
			if (isset($guardSponsor['max'])) {
				$this->addUsingAlias(TblleadsPeer::GUARDSPONSOR, $guardSponsor['max'], Criteria::LESS_EQUAL);
				$useMinMax = true;
			}
			if ($useMinMax) {
				return $this;
			}
			if (null === $comparison) {
				$comparison = Criteria::IN;
			}
		}
		return $this->addUsingAlias(TblleadsPeer::GUARDSPONSOR, $guardSponsor, $comparison);
	}

	/**
	 * Filter the query on the GuardLegalCust column
	 * 
	 * @param     int|array $guardLegalCust The value to use as filter.
	 *            Accepts an associative array('min' => $minValue, 'max' => $maxValue)
	 * @param     string $comparison Operator to use for the column comparison, defaults to Criteria::EQUAL
	 *
	 * @return    TblleadsQuery The current query, for fluid interface
	 */
	public function filterByGuardLegalCust($guardLegalCust = null, $comparison = null)
	{
		if (is_array($guardLegalCust)) {
			$useMinMax = false;
			if (isset($guardLegalCust['min'])) {
				$this->addUsingAlias(TblleadsPeer::GUARDLEGALCUST, $guardLegalCust['min'], Criteria::GREATER_EQUAL);
				$useMinMax = true;
			}
			if (isset($guardLegalCust['max'])) {
				$this->addUsingAlias(TblleadsPeer::GUARDLEGALCUST, $guardLegalCust['max'], Criteria::LESS_EQUAL);
				$useMinMax = true;
			}
			if ($useMinMax) {
				return $this;
			}
			if (null === $comparison) {
				$comparison = Criteria::IN;
			}
		}
		return $this->addUsingAlias(TblleadsPeer::GUARDLEGALCUST, $guardLegalCust, $comparison);
	}

	/**
	 * Filter the query on the GuardPhysCust column
	 * 
	 * @param     int|array $guardPhysCust The value to use as filter.
	 *            Accepts an associative array('min' => $minValue, 'max' => $maxValue)
	 * @param     string $comparison Operator to use for the column comparison, defaults to Criteria::EQUAL
	 *
	 * @return    TblleadsQuery The current query, for fluid interface
	 */
	public function filterByGuardPhysCust($guardPhysCust = null, $comparison = null)
	{
		if (is_array($guardPhysCust)) {
			$useMinMax = false;
			if (isset($guardPhysCust['min'])) {
				$this->addUsingAlias(TblleadsPeer::GUARDPHYSCUST, $guardPhysCust['min'], Criteria::GREATER_EQUAL);
				$useMinMax = true;
			}
			if (isset($guardPhysCust['max'])) {
				$this->addUsingAlias(TblleadsPeer::GUARDPHYSCUST, $guardPhysCust['max'], Criteria::LESS_EQUAL);
				$useMinMax = true;
			}
			if ($useMinMax) {
				return $this;
			}
			if (null === $comparison) {
				$comparison = Criteria::IN;
			}
		}
		return $this->addUsingAlias(TblleadsPeer::GUARDPHYSCUST, $guardPhysCust, $comparison);
	}

	/**
	 * Filter the query on the GuardEC column
	 * 
	 * @param     int|array $guardEC The value to use as filter.
	 *            Accepts an associative array('min' => $minValue, 'max' => $maxValue)
	 * @param     string $comparison Operator to use for the column comparison, defaults to Criteria::EQUAL
	 *
	 * @return    TblleadsQuery The current query, for fluid interface
	 */
	public function filterByGuardEC($guardEC = null, $comparison = null)
	{
		if (is_array($guardEC)) {
			$useMinMax = false;
			if (isset($guardEC['min'])) {
				$this->addUsingAlias(TblleadsPeer::GUARDEC, $guardEC['min'], Criteria::GREATER_EQUAL);
				$useMinMax = true;
			}
			if (isset($guardEC['max'])) {
				$this->addUsingAlias(TblleadsPeer::GUARDEC, $guardEC['max'], Criteria::LESS_EQUAL);
				$useMinMax = true;
			}
			if ($useMinMax) {
				return $this;
			}
			if (null === $comparison) {
				$comparison = Criteria::IN;
			}
		}
		return $this->addUsingAlias(TblleadsPeer::GUARDEC, $guardEC, $comparison);
	}

	/**
	 * Filter the query on the GuardPG column
	 * 
	 * @param     int|array $guardPG The value to use as filter.
	 *            Accepts an associative array('min' => $minValue, 'max' => $maxValue)
	 * @param     string $comparison Operator to use for the column comparison, defaults to Criteria::EQUAL
	 *
	 * @return    TblleadsQuery The current query, for fluid interface
	 */
	public function filterByGuardPG($guardPG = null, $comparison = null)
	{
		if (is_array($guardPG)) {
			$useMinMax = false;
			if (isset($guardPG['min'])) {
				$this->addUsingAlias(TblleadsPeer::GUARDPG, $guardPG['min'], Criteria::GREATER_EQUAL);
				$useMinMax = true;
			}
			if (isset($guardPG['max'])) {
				$this->addUsingAlias(TblleadsPeer::GUARDPG, $guardPG['max'], Criteria::LESS_EQUAL);
				$useMinMax = true;
			}
			if ($useMinMax) {
				return $this;
			}
			if (null === $comparison) {
				$comparison = Criteria::IN;
			}
		}
		return $this->addUsingAlias(TblleadsPeer::GUARDPG, $guardPG, $comparison);
	}

	/**
	 * Filter the query on the GuardDOB column
	 * 
	 * @param     string|array $guardDOB The value to use as filter.
	 *            Accepts an associative array('min' => $minValue, 'max' => $maxValue)
	 * @param     string $comparison Operator to use for the column comparison, defaults to Criteria::EQUAL
	 *
	 * @return    TblleadsQuery The current query, for fluid interface
	 */
	public function filterByGuardDOB($guardDOB = null, $comparison = null)
	{
		if (is_array($guardDOB)) {
			$useMinMax = false;
			if (isset($guardDOB['min'])) {
				$this->addUsingAlias(TblleadsPeer::GUARDDOB, $guardDOB['min'], Criteria::GREATER_EQUAL);
				$useMinMax = true;
			}
			if (isset($guardDOB['max'])) {
				$this->addUsingAlias(TblleadsPeer::GUARDDOB, $guardDOB['max'], Criteria::LESS_EQUAL);
				$useMinMax = true;
			}
			if ($useMinMax) {
				return $this;
			}
			if (null === $comparison) {
				$comparison = Criteria::IN;
			}
		}
		return $this->addUsingAlias(TblleadsPeer::GUARDDOB, $guardDOB, $comparison);
	}

	/**
	 * Filter the query on the GuardSSN column
	 * 
	 * @param     string $guardSSN The value to use as filter.
	 *            Accepts wildcards (* and % trigger a LIKE)
	 * @param     string $comparison Operator to use for the column comparison, defaults to Criteria::EQUAL
	 *
	 * @return    TblleadsQuery The current query, for fluid interface
	 */
	public function filterByGuardSSN($guardSSN = null, $comparison = null)
	{
		if (null === $comparison) {
			if (is_array($guardSSN)) {
				$comparison = Criteria::IN;
			} elseif (preg_match('/[\%\*]/', $guardSSN)) {
				$guardSSN = str_replace('*', '%', $guardSSN);
				$comparison = Criteria::LIKE;
			}
		}
		return $this->addUsingAlias(TblleadsPeer::GUARDSSN, $guardSSN, $comparison);
	}

	/**
	 * Filter the query on the GuardJobTitle column
	 * 
	 * @param     string $guardJobTitle The value to use as filter.
	 *            Accepts wildcards (* and % trigger a LIKE)
	 * @param     string $comparison Operator to use for the column comparison, defaults to Criteria::EQUAL
	 *
	 * @return    TblleadsQuery The current query, for fluid interface
	 */
	public function filterByGuardJobTitle($guardJobTitle = null, $comparison = null)
	{
		if (null === $comparison) {
			if (is_array($guardJobTitle)) {
				$comparison = Criteria::IN;
			} elseif (preg_match('/[\%\*]/', $guardJobTitle)) {
				$guardJobTitle = str_replace('*', '%', $guardJobTitle);
				$comparison = Criteria::LIKE;
			}
		}
		return $this->addUsingAlias(TblleadsPeer::GUARDJOBTITLE, $guardJobTitle, $comparison);
	}

	/**
	 * Filter the query on the GuardEmployer column
	 * 
	 * @param     string $guardEmployer The value to use as filter.
	 *            Accepts wildcards (* and % trigger a LIKE)
	 * @param     string $comparison Operator to use for the column comparison, defaults to Criteria::EQUAL
	 *
	 * @return    TblleadsQuery The current query, for fluid interface
	 */
	public function filterByGuardEmployer($guardEmployer = null, $comparison = null)
	{
		if (null === $comparison) {
			if (is_array($guardEmployer)) {
				$comparison = Criteria::IN;
			} elseif (preg_match('/[\%\*]/', $guardEmployer)) {
				$guardEmployer = str_replace('*', '%', $guardEmployer);
				$comparison = Criteria::LIKE;
			}
		}
		return $this->addUsingAlias(TblleadsPeer::GUARDEMPLOYER, $guardEmployer, $comparison);
	}

	/**
	 * Filter the query on the GuardWorkPhone column
	 * 
	 * @param     string $guardWorkPhone The value to use as filter.
	 *            Accepts wildcards (* and % trigger a LIKE)
	 * @param     string $comparison Operator to use for the column comparison, defaults to Criteria::EQUAL
	 *
	 * @return    TblleadsQuery The current query, for fluid interface
	 */
	public function filterByGuardWorkPhone($guardWorkPhone = null, $comparison = null)
	{
		if (null === $comparison) {
			if (is_array($guardWorkPhone)) {
				$comparison = Criteria::IN;
			} elseif (preg_match('/[\%\*]/', $guardWorkPhone)) {
				$guardWorkPhone = str_replace('*', '%', $guardWorkPhone);
				$comparison = Criteria::LIKE;
			}
		}
		return $this->addUsingAlias(TblleadsPeer::GUARDWORKPHONE, $guardWorkPhone, $comparison);
	}

	/**
	 * Filter the query on the GuardWorkEmail column
	 * 
	 * @param     string $guardWorkEmail The value to use as filter.
	 *            Accepts wildcards (* and % trigger a LIKE)
	 * @param     string $comparison Operator to use for the column comparison, defaults to Criteria::EQUAL
	 *
	 * @return    TblleadsQuery The current query, for fluid interface
	 */
	public function filterByGuardWorkEmail($guardWorkEmail = null, $comparison = null)
	{
		if (null === $comparison) {
			if (is_array($guardWorkEmail)) {
				$comparison = Criteria::IN;
			} elseif (preg_match('/[\%\*]/', $guardWorkEmail)) {
				$guardWorkEmail = str_replace('*', '%', $guardWorkEmail);
				$comparison = Criteria::LIKE;
			}
		}
		return $this->addUsingAlias(TblleadsPeer::GUARDWORKEMAIL, $guardWorkEmail, $comparison);
	}

	/**
	 * Filter the query on the GuardWorkFax column
	 * 
	 * @param     string $guardWorkFax The value to use as filter.
	 *            Accepts wildcards (* and % trigger a LIKE)
	 * @param     string $comparison Operator to use for the column comparison, defaults to Criteria::EQUAL
	 *
	 * @return    TblleadsQuery The current query, for fluid interface
	 */
	public function filterByGuardWorkFax($guardWorkFax = null, $comparison = null)
	{
		if (null === $comparison) {
			if (is_array($guardWorkFax)) {
				$comparison = Criteria::IN;
			} elseif (preg_match('/[\%\*]/', $guardWorkFax)) {
				$guardWorkFax = str_replace('*', '%', $guardWorkFax);
				$comparison = Criteria::LIKE;
			}
		}
		return $this->addUsingAlias(TblleadsPeer::GUARDWORKFAX, $guardWorkFax, $comparison);
	}

	/**
	 * Filter the query on the GuardReligion column
	 * 
	 * @param     string $guardReligion The value to use as filter.
	 *            Accepts wildcards (* and % trigger a LIKE)
	 * @param     string $comparison Operator to use for the column comparison, defaults to Criteria::EQUAL
	 *
	 * @return    TblleadsQuery The current query, for fluid interface
	 */
	public function filterByGuardReligion($guardReligion = null, $comparison = null)
	{
		if (null === $comparison) {
			if (is_array($guardReligion)) {
				$comparison = Criteria::IN;
			} elseif (preg_match('/[\%\*]/', $guardReligion)) {
				$guardReligion = str_replace('*', '%', $guardReligion);
				$comparison = Criteria::LIKE;
			}
		}
		return $this->addUsingAlias(TblleadsPeer::GUARDRELIGION, $guardReligion, $comparison);
	}

	/**
	 * Filter the query on the GuardRelDesc column
	 * 
	 * @param     string $guardRelDesc The value to use as filter.
	 *            Accepts wildcards (* and % trigger a LIKE)
	 * @param     string $comparison Operator to use for the column comparison, defaults to Criteria::EQUAL
	 *
	 * @return    TblleadsQuery The current query, for fluid interface
	 */
	public function filterByGuardRelDesc($guardRelDesc = null, $comparison = null)
	{
		if (null === $comparison) {
			if (is_array($guardRelDesc)) {
				$comparison = Criteria::IN;
			} elseif (preg_match('/[\%\*]/', $guardRelDesc)) {
				$guardRelDesc = str_replace('*', '%', $guardRelDesc);
				$comparison = Criteria::LIKE;
			}
		}
		return $this->addUsingAlias(TblleadsPeer::GUARDRELDESC, $guardRelDesc, $comparison);
	}

	/**
	 * Filter the query on the HowHear column
	 * 
	 * @param     string $howHear The value to use as filter.
	 *            Accepts wildcards (* and % trigger a LIKE)
	 * @param     string $comparison Operator to use for the column comparison, defaults to Criteria::EQUAL
	 *
	 * @return    TblleadsQuery The current query, for fluid interface
	 */
	public function filterByHowHear($howHear = null, $comparison = null)
	{
		if (null === $comparison) {
			if (is_array($howHear)) {
				$comparison = Criteria::IN;
			} elseif (preg_match('/[\%\*]/', $howHear)) {
				$howHear = str_replace('*', '%', $howHear);
				$comparison = Criteria::LIKE;
			}
		}
		return $this->addUsingAlias(TblleadsPeer::HOWHEAR, $howHear, $comparison);
	}

	/**
	 * Filter the query on the RefSource column
	 * 
	 * @param     string $refSource The value to use as filter.
	 *            Accepts wildcards (* and % trigger a LIKE)
	 * @param     string $comparison Operator to use for the column comparison, defaults to Criteria::EQUAL
	 *
	 * @return    TblleadsQuery The current query, for fluid interface
	 */
	public function filterByRefSource($refSource = null, $comparison = null)
	{
		if (null === $comparison) {
			if (is_array($refSource)) {
				$comparison = Criteria::IN;
			} elseif (preg_match('/[\%\*]/', $refSource)) {
				$refSource = str_replace('*', '%', $refSource);
				$comparison = Criteria::LIKE;
			}
		}
		return $this->addUsingAlias(TblleadsPeer::REFSOURCE, $refSource, $comparison);
	}

	/**
	 * Filter the query on the RefReason column
	 * 
	 * @param     string $refReason The value to use as filter.
	 *            Accepts wildcards (* and % trigger a LIKE)
	 * @param     string $comparison Operator to use for the column comparison, defaults to Criteria::EQUAL
	 *
	 * @return    TblleadsQuery The current query, for fluid interface
	 */
	public function filterByRefReason($refReason = null, $comparison = null)
	{
		if (null === $comparison) {
			if (is_array($refReason)) {
				$comparison = Criteria::IN;
			} elseif (preg_match('/[\%\*]/', $refReason)) {
				$refReason = str_replace('*', '%', $refReason);
				$comparison = Criteria::LIKE;
			}
		}
		return $this->addUsingAlias(TblleadsPeer::REFREASON, $refReason, $comparison);
	}

	/**
	 * Filter the query on the PreAppFilePath column
	 * 
	 * @param     string $preAppFilePath The value to use as filter.
	 *            Accepts wildcards (* and % trigger a LIKE)
	 * @param     string $comparison Operator to use for the column comparison, defaults to Criteria::EQUAL
	 *
	 * @return    TblleadsQuery The current query, for fluid interface
	 */
	public function filterByPreAppFilePath($preAppFilePath = null, $comparison = null)
	{
		if (null === $comparison) {
			if (is_array($preAppFilePath)) {
				$comparison = Criteria::IN;
			} elseif (preg_match('/[\%\*]/', $preAppFilePath)) {
				$preAppFilePath = str_replace('*', '%', $preAppFilePath);
				$comparison = Criteria::LIKE;
			}
		}
		return $this->addUsingAlias(TblleadsPeer::PREAPPFILEPATH, $preAppFilePath, $comparison);
	}

	/**
	 * Filter the query on the ExternalID column
	 * 
	 * @param     string $externalID The value to use as filter.
	 *            Accepts wildcards (* and % trigger a LIKE)
	 * @param     string $comparison Operator to use for the column comparison, defaults to Criteria::EQUAL
	 *
	 * @return    TblleadsQuery The current query, for fluid interface
	 */
	public function filterByExternalID($externalID = null, $comparison = null)
	{
		if (null === $comparison) {
			if (is_array($externalID)) {
				$comparison = Criteria::IN;
			} elseif (preg_match('/[\%\*]/', $externalID)) {
				$externalID = str_replace('*', '%', $externalID);
				$comparison = Criteria::LIKE;
			}
		}
		return $this->addUsingAlias(TblleadsPeer::EXTERNALID, $externalID, $comparison);
	}

	/**
	 * Filter the query on the ChildName column
	 * 
	 * @param     string $childName The value to use as filter.
	 *            Accepts wildcards (* and % trigger a LIKE)
	 * @param     string $comparison Operator to use for the column comparison, defaults to Criteria::EQUAL
	 *
	 * @return    TblleadsQuery The current query, for fluid interface
	 */
	public function filterByChildName($childName = null, $comparison = null)
	{
		if (null === $comparison) {
			if (is_array($childName)) {
				$comparison = Criteria::IN;
			} elseif (preg_match('/[\%\*]/', $childName)) {
				$childName = str_replace('*', '%', $childName);
				$comparison = Criteria::LIKE;
			}
		}
		return $this->addUsingAlias(TblleadsPeer::CHILDNAME, $childName, $comparison);
	}

	/**
	 * Filter the query on the MonthlyBudget column
	 * 
	 * @param     string $monthlyBudget The value to use as filter.
	 *            Accepts wildcards (* and % trigger a LIKE)
	 * @param     string $comparison Operator to use for the column comparison, defaults to Criteria::EQUAL
	 *
	 * @return    TblleadsQuery The current query, for fluid interface
	 */
	public function filterByMonthlyBudget($monthlyBudget = null, $comparison = null)
	{
		if (null === $comparison) {
			if (is_array($monthlyBudget)) {
				$comparison = Criteria::IN;
			} elseif (preg_match('/[\%\*]/', $monthlyBudget)) {
				$monthlyBudget = str_replace('*', '%', $monthlyBudget);
				$comparison = Criteria::LIKE;
			}
		}
		return $this->addUsingAlias(TblleadsPeer::MONTHLYBUDGET, $monthlyBudget, $comparison);
	}

	/**
	 * Filter the query on the ServicesPrefered column
	 * 
	 * @param     string $servicesPrefered The value to use as filter.
	 *            Accepts wildcards (* and % trigger a LIKE)
	 * @param     string $comparison Operator to use for the column comparison, defaults to Criteria::EQUAL
	 *
	 * @return    TblleadsQuery The current query, for fluid interface
	 */
	public function filterByServicesPrefered($servicesPrefered = null, $comparison = null)
	{
		if (null === $comparison) {
			if (is_array($servicesPrefered)) {
				$comparison = Criteria::IN;
			} elseif (preg_match('/[\%\*]/', $servicesPrefered)) {
				$servicesPrefered = str_replace('*', '%', $servicesPrefered);
				$comparison = Criteria::LIKE;
			}
		}
		return $this->addUsingAlias(TblleadsPeer::SERVICESPREFERED, $servicesPrefered, $comparison);
	}

	/**
	 * Filter the query on the InsurancePhone column
	 * 
	 * @param     string $insurancePhone The value to use as filter.
	 *            Accepts wildcards (* and % trigger a LIKE)
	 * @param     string $comparison Operator to use for the column comparison, defaults to Criteria::EQUAL
	 *
	 * @return    TblleadsQuery The current query, for fluid interface
	 */
	public function filterByInsurancePhone($insurancePhone = null, $comparison = null)
	{
		if (null === $comparison) {
			if (is_array($insurancePhone)) {
				$comparison = Criteria::IN;
			} elseif (preg_match('/[\%\*]/', $insurancePhone)) {
				$insurancePhone = str_replace('*', '%', $insurancePhone);
				$comparison = Criteria::LIKE;
			}
		}
		return $this->addUsingAlias(TblleadsPeer::INSURANCEPHONE, $insurancePhone, $comparison);
	}

	/**
	 * Filter the query on the InsuranceMemberID column
	 * 
	 * @param     string $insuranceMemberID The value to use as filter.
	 *            Accepts wildcards (* and % trigger a LIKE)
	 * @param     string $comparison Operator to use for the column comparison, defaults to Criteria::EQUAL
	 *
	 * @return    TblleadsQuery The current query, for fluid interface
	 */
	public function filterByInsuranceMemberID($insuranceMemberID = null, $comparison = null)
	{
		if (null === $comparison) {
			if (is_array($insuranceMemberID)) {
				$comparison = Criteria::IN;
			} elseif (preg_match('/[\%\*]/', $insuranceMemberID)) {
				$insuranceMemberID = str_replace('*', '%', $insuranceMemberID);
				$comparison = Criteria::LIKE;
			}
		}
		return $this->addUsingAlias(TblleadsPeer::INSURANCEMEMBERID, $insuranceMemberID, $comparison);
	}

	/**
	 * Filter the query on the InsuranceGroupID column
	 * 
	 * @param     string $insuranceGroupID The value to use as filter.
	 *            Accepts wildcards (* and % trigger a LIKE)
	 * @param     string $comparison Operator to use for the column comparison, defaults to Criteria::EQUAL
	 *
	 * @return    TblleadsQuery The current query, for fluid interface
	 */
	public function filterByInsuranceGroupID($insuranceGroupID = null, $comparison = null)
	{
		if (null === $comparison) {
			if (is_array($insuranceGroupID)) {
				$comparison = Criteria::IN;
			} elseif (preg_match('/[\%\*]/', $insuranceGroupID)) {
				$insuranceGroupID = str_replace('*', '%', $insuranceGroupID);
				$comparison = Criteria::LIKE;
			}
		}
		return $this->addUsingAlias(TblleadsPeer::INSURANCEGROUPID, $insuranceGroupID, $comparison);
	}

	/**
	 * Filter the query on the InsurancePolicyID column
	 * 
	 * @param     string $insurancePolicyID The value to use as filter.
	 *            Accepts wildcards (* and % trigger a LIKE)
	 * @param     string $comparison Operator to use for the column comparison, defaults to Criteria::EQUAL
	 *
	 * @return    TblleadsQuery The current query, for fluid interface
	 */
	public function filterByInsurancePolicyID($insurancePolicyID = null, $comparison = null)
	{
		if (null === $comparison) {
			if (is_array($insurancePolicyID)) {
				$comparison = Criteria::IN;
			} elseif (preg_match('/[\%\*]/', $insurancePolicyID)) {
				$insurancePolicyID = str_replace('*', '%', $insurancePolicyID);
				$comparison = Criteria::LIKE;
			}
		}
		return $this->addUsingAlias(TblleadsPeer::INSURANCEPOLICYID, $insurancePolicyID, $comparison);
	}

	/**
	 * Filter the query on the InquiryReason column
	 * 
	 * @param     string $inquiryReason The value to use as filter.
	 *            Accepts wildcards (* and % trigger a LIKE)
	 * @param     string $comparison Operator to use for the column comparison, defaults to Criteria::EQUAL
	 *
	 * @return    TblleadsQuery The current query, for fluid interface
	 */
	public function filterByInquiryReason($inquiryReason = null, $comparison = null)
	{
		if (null === $comparison) {
			if (is_array($inquiryReason)) {
				$comparison = Criteria::IN;
			} elseif (preg_match('/[\%\*]/', $inquiryReason)) {
				$inquiryReason = str_replace('*', '%', $inquiryReason);
				$comparison = Criteria::LIKE;
			}
		}
		return $this->addUsingAlias(TblleadsPeer::INQUIRYREASON, $inquiryReason, $comparison);
	}

	/**
	 * Filter the query on the IsEmergency column
	 * 
	 * @param     int|array $isEmergency The value to use as filter.
	 *            Accepts an associative array('min' => $minValue, 'max' => $maxValue)
	 * @param     string $comparison Operator to use for the column comparison, defaults to Criteria::EQUAL
	 *
	 * @return    TblleadsQuery The current query, for fluid interface
	 */
	public function filterByIsEmergency($isEmergency = null, $comparison = null)
	{
		if (is_array($isEmergency)) {
			$useMinMax = false;
			if (isset($isEmergency['min'])) {
				$this->addUsingAlias(TblleadsPeer::ISEMERGENCY, $isEmergency['min'], Criteria::GREATER_EQUAL);
				$useMinMax = true;
			}
			if (isset($isEmergency['max'])) {
				$this->addUsingAlias(TblleadsPeer::ISEMERGENCY, $isEmergency['max'], Criteria::LESS_EQUAL);
				$useMinMax = true;
			}
			if ($useMinMax) {
				return $this;
			}
			if (null === $comparison) {
				$comparison = Criteria::IN;
			}
		}
		return $this->addUsingAlias(TblleadsPeer::ISEMERGENCY, $isEmergency, $comparison);
	}

	/**
	 * Filter the query on the ChildReadingLevel column
	 * 
	 * @param     string $childReadingLevel The value to use as filter.
	 *            Accepts wildcards (* and % trigger a LIKE)
	 * @param     string $comparison Operator to use for the column comparison, defaults to Criteria::EQUAL
	 *
	 * @return    TblleadsQuery The current query, for fluid interface
	 */
	public function filterByChildReadingLevel($childReadingLevel = null, $comparison = null)
	{
		if (null === $comparison) {
			if (is_array($childReadingLevel)) {
				$comparison = Criteria::IN;
			} elseif (preg_match('/[\%\*]/', $childReadingLevel)) {
				$childReadingLevel = str_replace('*', '%', $childReadingLevel);
				$comparison = Criteria::LIKE;
			}
		}
		return $this->addUsingAlias(TblleadsPeer::CHILDREADINGLEVEL, $childReadingLevel, $comparison);
	}

	/**
	 * Filter the query on the Suicidal column
	 * 
	 * @param     string $suicidal The value to use as filter.
	 *            Accepts wildcards (* and % trigger a LIKE)
	 * @param     string $comparison Operator to use for the column comparison, defaults to Criteria::EQUAL
	 *
	 * @return    TblleadsQuery The current query, for fluid interface
	 */
	public function filterBySuicidal($suicidal = null, $comparison = null)
	{
		if (null === $comparison) {
			if (is_array($suicidal)) {
				$comparison = Criteria::IN;
			} elseif (preg_match('/[\%\*]/', $suicidal)) {
				$suicidal = str_replace('*', '%', $suicidal);
				$comparison = Criteria::LIKE;
			}
		}
		return $this->addUsingAlias(TblleadsPeer::SUICIDAL, $suicidal, $comparison);
	}

	/**
	 * Filter the query on the PastSuicidalDesc column
	 * 
	 * @param     string $pastSuicidalDesc The value to use as filter.
	 *            Accepts wildcards (* and % trigger a LIKE)
	 * @param     string $comparison Operator to use for the column comparison, defaults to Criteria::EQUAL
	 *
	 * @return    TblleadsQuery The current query, for fluid interface
	 */
	public function filterByPastSuicidalDesc($pastSuicidalDesc = null, $comparison = null)
	{
		if (null === $comparison) {
			if (is_array($pastSuicidalDesc)) {
				$comparison = Criteria::IN;
			} elseif (preg_match('/[\%\*]/', $pastSuicidalDesc)) {
				$pastSuicidalDesc = str_replace('*', '%', $pastSuicidalDesc);
				$comparison = Criteria::LIKE;
			}
		}
		return $this->addUsingAlias(TblleadsPeer::PASTSUICIDALDESC, $pastSuicidalDesc, $comparison);
	}

	/**
	 * Filter the query on the SuicideAttemptDesc column
	 * 
	 * @param     string $suicideAttemptDesc The value to use as filter.
	 *            Accepts wildcards (* and % trigger a LIKE)
	 * @param     string $comparison Operator to use for the column comparison, defaults to Criteria::EQUAL
	 *
	 * @return    TblleadsQuery The current query, for fluid interface
	 */
	public function filterBySuicideAttemptDesc($suicideAttemptDesc = null, $comparison = null)
	{
		if (null === $comparison) {
			if (is_array($suicideAttemptDesc)) {
				$comparison = Criteria::IN;
			} elseif (preg_match('/[\%\*]/', $suicideAttemptDesc)) {
				$suicideAttemptDesc = str_replace('*', '%', $suicideAttemptDesc);
				$comparison = Criteria::LIKE;
			}
		}
		return $this->addUsingAlias(TblleadsPeer::SUICIDEATTEMPTDESC, $suicideAttemptDesc, $comparison);
	}

	/**
	 * Filter the query on the SelfHarmDesc column
	 * 
	 * @param     string $selfHarmDesc The value to use as filter.
	 *            Accepts wildcards (* and % trigger a LIKE)
	 * @param     string $comparison Operator to use for the column comparison, defaults to Criteria::EQUAL
	 *
	 * @return    TblleadsQuery The current query, for fluid interface
	 */
	public function filterBySelfHarmDesc($selfHarmDesc = null, $comparison = null)
	{
		if (null === $comparison) {
			if (is_array($selfHarmDesc)) {
				$comparison = Criteria::IN;
			} elseif (preg_match('/[\%\*]/', $selfHarmDesc)) {
				$selfHarmDesc = str_replace('*', '%', $selfHarmDesc);
				$comparison = Criteria::LIKE;
			}
		}
		return $this->addUsingAlias(TblleadsPeer::SELFHARMDESC, $selfHarmDesc, $comparison);
	}

	/**
	 * Filter the query on the SuicideDocNotes column
	 * 
	 * @param     string $suicideDocNotes The value to use as filter.
	 *            Accepts wildcards (* and % trigger a LIKE)
	 * @param     string $comparison Operator to use for the column comparison, defaults to Criteria::EQUAL
	 *
	 * @return    TblleadsQuery The current query, for fluid interface
	 */
	public function filterBySuicideDocNotes($suicideDocNotes = null, $comparison = null)
	{
		if (null === $comparison) {
			if (is_array($suicideDocNotes)) {
				$comparison = Criteria::IN;
			} elseif (preg_match('/[\%\*]/', $suicideDocNotes)) {
				$suicideDocNotes = str_replace('*', '%', $suicideDocNotes);
				$comparison = Criteria::LIKE;
			}
		}
		return $this->addUsingAlias(TblleadsPeer::SUICIDEDOCNOTES, $suicideDocNotes, $comparison);
	}

	/**
	 * Filter the query on the HistoryViolence column
	 * 
	 * @param     string $historyViolence The value to use as filter.
	 *            Accepts wildcards (* and % trigger a LIKE)
	 * @param     string $comparison Operator to use for the column comparison, defaults to Criteria::EQUAL
	 *
	 * @return    TblleadsQuery The current query, for fluid interface
	 */
	public function filterByHistoryViolence($historyViolence = null, $comparison = null)
	{
		if (null === $comparison) {
			if (is_array($historyViolence)) {
				$comparison = Criteria::IN;
			} elseif (preg_match('/[\%\*]/', $historyViolence)) {
				$historyViolence = str_replace('*', '%', $historyViolence);
				$comparison = Criteria::LIKE;
			}
		}
		return $this->addUsingAlias(TblleadsPeer::HISTORYVIOLENCE, $historyViolence, $comparison);
	}

	/**
	 * Filter the query on the LegalDesc column
	 * 
	 * @param     string $legalDesc The value to use as filter.
	 *            Accepts wildcards (* and % trigger a LIKE)
	 * @param     string $comparison Operator to use for the column comparison, defaults to Criteria::EQUAL
	 *
	 * @return    TblleadsQuery The current query, for fluid interface
	 */
	public function filterByLegalDesc($legalDesc = null, $comparison = null)
	{
		if (null === $comparison) {
			if (is_array($legalDesc)) {
				$comparison = Criteria::IN;
			} elseif (preg_match('/[\%\*]/', $legalDesc)) {
				$legalDesc = str_replace('*', '%', $legalDesc);
				$comparison = Criteria::LIKE;
			}
		}
		return $this->addUsingAlias(TblleadsPeer::LEGALDESC, $legalDesc, $comparison);
	}

	/**
	 * Filter the query on the ArrestedDesc column
	 * 
	 * @param     string $arrestedDesc The value to use as filter.
	 *            Accepts wildcards (* and % trigger a LIKE)
	 * @param     string $comparison Operator to use for the column comparison, defaults to Criteria::EQUAL
	 *
	 * @return    TblleadsQuery The current query, for fluid interface
	 */
	public function filterByArrestedDesc($arrestedDesc = null, $comparison = null)
	{
		if (null === $comparison) {
			if (is_array($arrestedDesc)) {
				$comparison = Criteria::IN;
			} elseif (preg_match('/[\%\*]/', $arrestedDesc)) {
				$arrestedDesc = str_replace('*', '%', $arrestedDesc);
				$comparison = Criteria::LIKE;
			}
		}
		return $this->addUsingAlias(TblleadsPeer::ARRESTEDDESC, $arrestedDesc, $comparison);
	}

	/**
	 * Filter the query on the ProbationDesc column
	 * 
	 * @param     string $probationDesc The value to use as filter.
	 *            Accepts wildcards (* and % trigger a LIKE)
	 * @param     string $comparison Operator to use for the column comparison, defaults to Criteria::EQUAL
	 *
	 * @return    TblleadsQuery The current query, for fluid interface
	 */
	public function filterByProbationDesc($probationDesc = null, $comparison = null)
	{
		if (null === $comparison) {
			if (is_array($probationDesc)) {
				$comparison = Criteria::IN;
			} elseif (preg_match('/[\%\*]/', $probationDesc)) {
				$probationDesc = str_replace('*', '%', $probationDesc);
				$comparison = Criteria::LIKE;
			}
		}
		return $this->addUsingAlias(TblleadsPeer::PROBATIONDESC, $probationDesc, $comparison);
	}

	/**
	 * Filter the query on the CourtOrderDesc column
	 * 
	 * @param     string $courtOrderDesc The value to use as filter.
	 *            Accepts wildcards (* and % trigger a LIKE)
	 * @param     string $comparison Operator to use for the column comparison, defaults to Criteria::EQUAL
	 *
	 * @return    TblleadsQuery The current query, for fluid interface
	 */
	public function filterByCourtOrderDesc($courtOrderDesc = null, $comparison = null)
	{
		if (null === $comparison) {
			if (is_array($courtOrderDesc)) {
				$comparison = Criteria::IN;
			} elseif (preg_match('/[\%\*]/', $courtOrderDesc)) {
				$courtOrderDesc = str_replace('*', '%', $courtOrderDesc);
				$comparison = Criteria::LIKE;
			}
		}
		return $this->addUsingAlias(TblleadsPeer::COURTORDERDESC, $courtOrderDesc, $comparison);
	}

	/**
	 * Filter the query on the TherapyDesc column
	 * 
	 * @param     string $therapyDesc The value to use as filter.
	 *            Accepts wildcards (* and % trigger a LIKE)
	 * @param     string $comparison Operator to use for the column comparison, defaults to Criteria::EQUAL
	 *
	 * @return    TblleadsQuery The current query, for fluid interface
	 */
	public function filterByTherapyDesc($therapyDesc = null, $comparison = null)
	{
		if (null === $comparison) {
			if (is_array($therapyDesc)) {
				$comparison = Criteria::IN;
			} elseif (preg_match('/[\%\*]/', $therapyDesc)) {
				$therapyDesc = str_replace('*', '%', $therapyDesc);
				$comparison = Criteria::LIKE;
			}
		}
		return $this->addUsingAlias(TblleadsPeer::THERAPYDESC, $therapyDesc, $comparison);
	}

	/**
	 * Filter the query on the DiagnosisDesc column
	 * 
	 * @param     string $diagnosisDesc The value to use as filter.
	 *            Accepts wildcards (* and % trigger a LIKE)
	 * @param     string $comparison Operator to use for the column comparison, defaults to Criteria::EQUAL
	 *
	 * @return    TblleadsQuery The current query, for fluid interface
	 */
	public function filterByDiagnosisDesc($diagnosisDesc = null, $comparison = null)
	{
		if (null === $comparison) {
			if (is_array($diagnosisDesc)) {
				$comparison = Criteria::IN;
			} elseif (preg_match('/[\%\*]/', $diagnosisDesc)) {
				$diagnosisDesc = str_replace('*', '%', $diagnosisDesc);
				$comparison = Criteria::LIKE;
			}
		}
		return $this->addUsingAlias(TblleadsPeer::DIAGNOSISDESC, $diagnosisDesc, $comparison);
	}

	/**
	 * Filter the query on the MedDesc column
	 * 
	 * @param     string $medDesc The value to use as filter.
	 *            Accepts wildcards (* and % trigger a LIKE)
	 * @param     string $comparison Operator to use for the column comparison, defaults to Criteria::EQUAL
	 *
	 * @return    TblleadsQuery The current query, for fluid interface
	 */
	public function filterByMedDesc($medDesc = null, $comparison = null)
	{
		if (null === $comparison) {
			if (is_array($medDesc)) {
				$comparison = Criteria::IN;
			} elseif (preg_match('/[\%\*]/', $medDesc)) {
				$medDesc = str_replace('*', '%', $medDesc);
				$comparison = Criteria::LIKE;
			}
		}
		return $this->addUsingAlias(TblleadsPeer::MEDDESC, $medDesc, $comparison);
	}

	/**
	 * Filter the query on the MentalIllnessDesc column
	 * 
	 * @param     string $mentalIllnessDesc The value to use as filter.
	 *            Accepts wildcards (* and % trigger a LIKE)
	 * @param     string $comparison Operator to use for the column comparison, defaults to Criteria::EQUAL
	 *
	 * @return    TblleadsQuery The current query, for fluid interface
	 */
	public function filterByMentalIllnessDesc($mentalIllnessDesc = null, $comparison = null)
	{
		if (null === $comparison) {
			if (is_array($mentalIllnessDesc)) {
				$comparison = Criteria::IN;
			} elseif (preg_match('/[\%\*]/', $mentalIllnessDesc)) {
				$mentalIllnessDesc = str_replace('*', '%', $mentalIllnessDesc);
				$comparison = Criteria::LIKE;
			}
		}
		return $this->addUsingAlias(TblleadsPeer::MENTALILLNESSDESC, $mentalIllnessDesc, $comparison);
	}

	/**
	 * Filter the query on the RiskTimeline column
	 * 
	 * @param     string $riskTimeline The value to use as filter.
	 *            Accepts wildcards (* and % trigger a LIKE)
	 * @param     string $comparison Operator to use for the column comparison, defaults to Criteria::EQUAL
	 *
	 * @return    TblleadsQuery The current query, for fluid interface
	 */
	public function filterByRiskTimeline($riskTimeline = null, $comparison = null)
	{
		if (null === $comparison) {
			if (is_array($riskTimeline)) {
				$comparison = Criteria::IN;
			} elseif (preg_match('/[\%\*]/', $riskTimeline)) {
				$riskTimeline = str_replace('*', '%', $riskTimeline);
				$comparison = Criteria::LIKE;
			}
		}
		return $this->addUsingAlias(TblleadsPeer::RISKTIMELINE, $riskTimeline, $comparison);
	}

	/**
	 * Filter the query on the SchoolHelp column
	 * 
	 * @param     string $schoolHelp The value to use as filter.
	 *            Accepts wildcards (* and % trigger a LIKE)
	 * @param     string $comparison Operator to use for the column comparison, defaults to Criteria::EQUAL
	 *
	 * @return    TblleadsQuery The current query, for fluid interface
	 */
	public function filterBySchoolHelp($schoolHelp = null, $comparison = null)
	{
		if (null === $comparison) {
			if (is_array($schoolHelp)) {
				$comparison = Criteria::IN;
			} elseif (preg_match('/[\%\*]/', $schoolHelp)) {
				$schoolHelp = str_replace('*', '%', $schoolHelp);
				$comparison = Criteria::LIKE;
			}
		}
		return $this->addUsingAlias(TblleadsPeer::SCHOOLHELP, $schoolHelp, $comparison);
	}

	/**
	 * Filter the query on the IEPOr504 column
	 * 
	 * @param     string $iEPOr504 The value to use as filter.
	 *            Accepts wildcards (* and % trigger a LIKE)
	 * @param     string $comparison Operator to use for the column comparison, defaults to Criteria::EQUAL
	 *
	 * @return    TblleadsQuery The current query, for fluid interface
	 */
	public function filterByIEPOr504($iEPOr504 = null, $comparison = null)
	{
		if (null === $comparison) {
			if (is_array($iEPOr504)) {
				$comparison = Criteria::IN;
			} elseif (preg_match('/[\%\*]/', $iEPOr504)) {
				$iEPOr504 = str_replace('*', '%', $iEPOr504);
				$comparison = Criteria::LIKE;
			}
		}
		return $this->addUsingAlias(TblleadsPeer::IEPOR504, $iEPOr504, $comparison);
	}

	/**
	 * Filter the query on the AreasRequiringHelp column
	 * 
	 * @param     string $areasRequiringHelp The value to use as filter.
	 *            Accepts wildcards (* and % trigger a LIKE)
	 * @param     string $comparison Operator to use for the column comparison, defaults to Criteria::EQUAL
	 *
	 * @return    TblleadsQuery The current query, for fluid interface
	 */
	public function filterByAreasRequiringHelp($areasRequiringHelp = null, $comparison = null)
	{
		if (null === $comparison) {
			if (is_array($areasRequiringHelp)) {
				$comparison = Criteria::IN;
			} elseif (preg_match('/[\%\*]/', $areasRequiringHelp)) {
				$areasRequiringHelp = str_replace('*', '%', $areasRequiringHelp);
				$comparison = Criteria::LIKE;
			}
		}
		return $this->addUsingAlias(TblleadsPeer::AREASREQUIRINGHELP, $areasRequiringHelp, $comparison);
	}

	/**
	 * Filter the query on the IsRunaway column
	 * 
	 * @param     int|array $isRunaway The value to use as filter.
	 *            Accepts an associative array('min' => $minValue, 'max' => $maxValue)
	 * @param     string $comparison Operator to use for the column comparison, defaults to Criteria::EQUAL
	 *
	 * @return    TblleadsQuery The current query, for fluid interface
	 */
	public function filterByIsRunaway($isRunaway = null, $comparison = null)
	{
		if (is_array($isRunaway)) {
			$useMinMax = false;
			if (isset($isRunaway['min'])) {
				$this->addUsingAlias(TblleadsPeer::ISRUNAWAY, $isRunaway['min'], Criteria::GREATER_EQUAL);
				$useMinMax = true;
			}
			if (isset($isRunaway['max'])) {
				$this->addUsingAlias(TblleadsPeer::ISRUNAWAY, $isRunaway['max'], Criteria::LESS_EQUAL);
				$useMinMax = true;
			}
			if ($useMinMax) {
				return $this;
			}
			if (null === $comparison) {
				$comparison = Criteria::IN;
			}
		}
		return $this->addUsingAlias(TblleadsPeer::ISRUNAWAY, $isRunaway, $comparison);
	}

	/**
	 * Filter the query on the RunawayOutcome column
	 * 
	 * @param     string $runawayOutcome The value to use as filter.
	 *            Accepts wildcards (* and % trigger a LIKE)
	 * @param     string $comparison Operator to use for the column comparison, defaults to Criteria::EQUAL
	 *
	 * @return    TblleadsQuery The current query, for fluid interface
	 */
	public function filterByRunawayOutcome($runawayOutcome = null, $comparison = null)
	{
		if (null === $comparison) {
			if (is_array($runawayOutcome)) {
				$comparison = Criteria::IN;
			} elseif (preg_match('/[\%\*]/', $runawayOutcome)) {
				$runawayOutcome = str_replace('*', '%', $runawayOutcome);
				$comparison = Criteria::LIKE;
			}
		}
		return $this->addUsingAlias(TblleadsPeer::RUNAWAYOUTCOME, $runawayOutcome, $comparison);
	}

	/**
	 * Filter the query on the AlcoholOrMarijuana column
	 * 
	 * @param     int|array $alcoholOrMarijuana The value to use as filter.
	 *            Accepts an associative array('min' => $minValue, 'max' => $maxValue)
	 * @param     string $comparison Operator to use for the column comparison, defaults to Criteria::EQUAL
	 *
	 * @return    TblleadsQuery The current query, for fluid interface
	 */
	public function filterByAlcoholOrMarijuana($alcoholOrMarijuana = null, $comparison = null)
	{
		if (is_array($alcoholOrMarijuana)) {
			$useMinMax = false;
			if (isset($alcoholOrMarijuana['min'])) {
				$this->addUsingAlias(TblleadsPeer::ALCOHOLORMARIJUANA, $alcoholOrMarijuana['min'], Criteria::GREATER_EQUAL);
				$useMinMax = true;
			}
			if (isset($alcoholOrMarijuana['max'])) {
				$this->addUsingAlias(TblleadsPeer::ALCOHOLORMARIJUANA, $alcoholOrMarijuana['max'], Criteria::LESS_EQUAL);
				$useMinMax = true;
			}
			if ($useMinMax) {
				return $this;
			}
			if (null === $comparison) {
				$comparison = Criteria::IN;
			}
		}
		return $this->addUsingAlias(TblleadsPeer::ALCOHOLORMARIJUANA, $alcoholOrMarijuana, $comparison);
	}

	/**
	 * Filter the query on the ExperimentOrAbuse column
	 * 
	 * @param     string $experimentOrAbuse The value to use as filter.
	 *            Accepts wildcards (* and % trigger a LIKE)
	 * @param     string $comparison Operator to use for the column comparison, defaults to Criteria::EQUAL
	 *
	 * @return    TblleadsQuery The current query, for fluid interface
	 */
	public function filterByExperimentOrAbuse($experimentOrAbuse = null, $comparison = null)
	{
		if (null === $comparison) {
			if (is_array($experimentOrAbuse)) {
				$comparison = Criteria::IN;
			} elseif (preg_match('/[\%\*]/', $experimentOrAbuse)) {
				$experimentOrAbuse = str_replace('*', '%', $experimentOrAbuse);
				$comparison = Criteria::LIKE;
			}
		}
		return $this->addUsingAlias(TblleadsPeer::EXPERIMENTORABUSE, $experimentOrAbuse, $comparison);
	}

	/**
	 * Filter the query on the DrugHistory column
	 * 
	 * @param     string $drugHistory The value to use as filter.
	 *            Accepts wildcards (* and % trigger a LIKE)
	 * @param     string $comparison Operator to use for the column comparison, defaults to Criteria::EQUAL
	 *
	 * @return    TblleadsQuery The current query, for fluid interface
	 */
	public function filterByDrugHistory($drugHistory = null, $comparison = null)
	{
		if (null === $comparison) {
			if (is_array($drugHistory)) {
				$comparison = Criteria::IN;
			} elseif (preg_match('/[\%\*]/', $drugHistory)) {
				$drugHistory = str_replace('*', '%', $drugHistory);
				$comparison = Criteria::LIKE;
			}
		}
		return $this->addUsingAlias(TblleadsPeer::DRUGHISTORY, $drugHistory, $comparison);
	}

	/**
	 * Filter the query on the RelHistory column
	 * 
	 * @param     string $relHistory The value to use as filter.
	 *            Accepts wildcards (* and % trigger a LIKE)
	 * @param     string $comparison Operator to use for the column comparison, defaults to Criteria::EQUAL
	 *
	 * @return    TblleadsQuery The current query, for fluid interface
	 */
	public function filterByRelHistory($relHistory = null, $comparison = null)
	{
		if (null === $comparison) {
			if (is_array($relHistory)) {
				$comparison = Criteria::IN;
			} elseif (preg_match('/[\%\*]/', $relHistory)) {
				$relHistory = str_replace('*', '%', $relHistory);
				$comparison = Criteria::LIKE;
			}
		}
		return $this->addUsingAlias(TblleadsPeer::RELHISTORY, $relHistory, $comparison);
	}

	/**
	 * Filter the query on the DevianceHistory column
	 * 
	 * @param     string $devianceHistory The value to use as filter.
	 *            Accepts wildcards (* and % trigger a LIKE)
	 * @param     string $comparison Operator to use for the column comparison, defaults to Criteria::EQUAL
	 *
	 * @return    TblleadsQuery The current query, for fluid interface
	 */
	public function filterByDevianceHistory($devianceHistory = null, $comparison = null)
	{
		if (null === $comparison) {
			if (is_array($devianceHistory)) {
				$comparison = Criteria::IN;
			} elseif (preg_match('/[\%\*]/', $devianceHistory)) {
				$devianceHistory = str_replace('*', '%', $devianceHistory);
				$comparison = Criteria::LIKE;
			}
		}
		return $this->addUsingAlias(TblleadsPeer::DEVIANCEHISTORY, $devianceHistory, $comparison);
	}

	/**
	 * Filter the query on the InternetHistory column
	 * 
	 * @param     string $internetHistory The value to use as filter.
	 *            Accepts wildcards (* and % trigger a LIKE)
	 * @param     string $comparison Operator to use for the column comparison, defaults to Criteria::EQUAL
	 *
	 * @return    TblleadsQuery The current query, for fluid interface
	 */
	public function filterByInternetHistory($internetHistory = null, $comparison = null)
	{
		if (null === $comparison) {
			if (is_array($internetHistory)) {
				$comparison = Criteria::IN;
			} elseif (preg_match('/[\%\*]/', $internetHistory)) {
				$internetHistory = str_replace('*', '%', $internetHistory);
				$comparison = Criteria::LIKE;
			}
		}
		return $this->addUsingAlias(TblleadsPeer::INTERNETHISTORY, $internetHistory, $comparison);
	}

	/**
	 * Filter the query on the HealthIssues column
	 * 
	 * @param     string $healthIssues The value to use as filter.
	 *            Accepts wildcards (* and % trigger a LIKE)
	 * @param     string $comparison Operator to use for the column comparison, defaults to Criteria::EQUAL
	 *
	 * @return    TblleadsQuery The current query, for fluid interface
	 */
	public function filterByHealthIssues($healthIssues = null, $comparison = null)
	{
		if (null === $comparison) {
			if (is_array($healthIssues)) {
				$comparison = Criteria::IN;
			} elseif (preg_match('/[\%\*]/', $healthIssues)) {
				$healthIssues = str_replace('*', '%', $healthIssues);
				$comparison = Criteria::LIKE;
			}
		}
		return $this->addUsingAlias(TblleadsPeer::HEALTHISSUES, $healthIssues, $comparison);
	}

	/**
	 * Filter the query on the AllergyHistory column
	 * 
	 * @param     string $allergyHistory The value to use as filter.
	 *            Accepts wildcards (* and % trigger a LIKE)
	 * @param     string $comparison Operator to use for the column comparison, defaults to Criteria::EQUAL
	 *
	 * @return    TblleadsQuery The current query, for fluid interface
	 */
	public function filterByAllergyHistory($allergyHistory = null, $comparison = null)
	{
		if (null === $comparison) {
			if (is_array($allergyHistory)) {
				$comparison = Criteria::IN;
			} elseif (preg_match('/[\%\*]/', $allergyHistory)) {
				$allergyHistory = str_replace('*', '%', $allergyHistory);
				$comparison = Criteria::LIKE;
			}
		}
		return $this->addUsingAlias(TblleadsPeer::ALLERGYHISTORY, $allergyHistory, $comparison);
	}

	/**
	 * Filter the query on the SchoolOnTrack column
	 * 
	 * @param     string $schoolOnTrack The value to use as filter.
	 *            Accepts wildcards (* and % trigger a LIKE)
	 * @param     string $comparison Operator to use for the column comparison, defaults to Criteria::EQUAL
	 *
	 * @return    TblleadsQuery The current query, for fluid interface
	 */
	public function filterBySchoolOnTrack($schoolOnTrack = null, $comparison = null)
	{
		if (null === $comparison) {
			if (is_array($schoolOnTrack)) {
				$comparison = Criteria::IN;
			} elseif (preg_match('/[\%\*]/', $schoolOnTrack)) {
				$schoolOnTrack = str_replace('*', '%', $schoolOnTrack);
				$comparison = Criteria::LIKE;
			}
		}
		return $this->addUsingAlias(TblleadsPeer::SCHOOLONTRACK, $schoolOnTrack, $comparison);
	}

	/**
	 * Filter the query on the ExpelHistory column
	 * 
	 * @param     string $expelHistory The value to use as filter.
	 *            Accepts wildcards (* and % trigger a LIKE)
	 * @param     string $comparison Operator to use for the column comparison, defaults to Criteria::EQUAL
	 *
	 * @return    TblleadsQuery The current query, for fluid interface
	 */
	public function filterByExpelHistory($expelHistory = null, $comparison = null)
	{
		if (null === $comparison) {
			if (is_array($expelHistory)) {
				$comparison = Criteria::IN;
			} elseif (preg_match('/[\%\*]/', $expelHistory)) {
				$expelHistory = str_replace('*', '%', $expelHistory);
				$comparison = Criteria::LIKE;
			}
		}
		return $this->addUsingAlias(TblleadsPeer::EXPELHISTORY, $expelHistory, $comparison);
	}

	/**
	 * Filter the query on the ArsonHistory column
	 * 
	 * @param     string $arsonHistory The value to use as filter.
	 *            Accepts wildcards (* and % trigger a LIKE)
	 * @param     string $comparison Operator to use for the column comparison, defaults to Criteria::EQUAL
	 *
	 * @return    TblleadsQuery The current query, for fluid interface
	 */
	public function filterByArsonHistory($arsonHistory = null, $comparison = null)
	{
		if (null === $comparison) {
			if (is_array($arsonHistory)) {
				$comparison = Criteria::IN;
			} elseif (preg_match('/[\%\*]/', $arsonHistory)) {
				$arsonHistory = str_replace('*', '%', $arsonHistory);
				$comparison = Criteria::LIKE;
			}
		}
		return $this->addUsingAlias(TblleadsPeer::ARSONHISTORY, $arsonHistory, $comparison);
	}

	/**
	 * Filter the query on the IQ column
	 * 
	 * @param     string $iQ The value to use as filter.
	 *            Accepts wildcards (* and % trigger a LIKE)
	 * @param     string $comparison Operator to use for the column comparison, defaults to Criteria::EQUAL
	 *
	 * @return    TblleadsQuery The current query, for fluid interface
	 */
	public function filterByIQ($iQ = null, $comparison = null)
	{
		if (null === $comparison) {
			if (is_array($iQ)) {
				$comparison = Criteria::IN;
			} elseif (preg_match('/[\%\*]/', $iQ)) {
				$iQ = str_replace('*', '%', $iQ);
				$comparison = Criteria::LIKE;
			}
		}
		return $this->addUsingAlias(TblleadsPeer::IQ, $iQ, $comparison);
	}

	/**
	 * Filter the query on the PhysicalLimits column
	 * 
	 * @param     string $physicalLimits The value to use as filter.
	 *            Accepts wildcards (* and % trigger a LIKE)
	 * @param     string $comparison Operator to use for the column comparison, defaults to Criteria::EQUAL
	 *
	 * @return    TblleadsQuery The current query, for fluid interface
	 */
	public function filterByPhysicalLimits($physicalLimits = null, $comparison = null)
	{
		if (null === $comparison) {
			if (is_array($physicalLimits)) {
				$comparison = Criteria::IN;
			} elseif (preg_match('/[\%\*]/', $physicalLimits)) {
				$physicalLimits = str_replace('*', '%', $physicalLimits);
				$comparison = Criteria::LIKE;
			}
		}
		return $this->addUsingAlias(TblleadsPeer::PHYSICALLIMITS, $physicalLimits, $comparison);
	}

	/**
	 * Filter the query on the AwareOfTreatmentCosts column
	 * 
	 * @param     int|array $awareOfTreatmentCosts The value to use as filter.
	 *            Accepts an associative array('min' => $minValue, 'max' => $maxValue)
	 * @param     string $comparison Operator to use for the column comparison, defaults to Criteria::EQUAL
	 *
	 * @return    TblleadsQuery The current query, for fluid interface
	 */
	public function filterByAwareOfTreatmentCosts($awareOfTreatmentCosts = null, $comparison = null)
	{
		if (is_array($awareOfTreatmentCosts)) {
			$useMinMax = false;
			if (isset($awareOfTreatmentCosts['min'])) {
				$this->addUsingAlias(TblleadsPeer::AWAREOFTREATMENTCOSTS, $awareOfTreatmentCosts['min'], Criteria::GREATER_EQUAL);
				$useMinMax = true;
			}
			if (isset($awareOfTreatmentCosts['max'])) {
				$this->addUsingAlias(TblleadsPeer::AWAREOFTREATMENTCOSTS, $awareOfTreatmentCosts['max'], Criteria::LESS_EQUAL);
				$useMinMax = true;
			}
			if ($useMinMax) {
				return $this;
			}
			if (null === $comparison) {
				$comparison = Criteria::IN;
			}
		}
		return $this->addUsingAlias(TblleadsPeer::AWAREOFTREATMENTCOSTS, $awareOfTreatmentCosts, $comparison);
	}

	/**
	 * Filter the query on the ResourcePlan column
	 * 
	 * @param     string $resourcePlan The value to use as filter.
	 *            Accepts wildcards (* and % trigger a LIKE)
	 * @param     string $comparison Operator to use for the column comparison, defaults to Criteria::EQUAL
	 *
	 * @return    TblleadsQuery The current query, for fluid interface
	 */
	public function filterByResourcePlan($resourcePlan = null, $comparison = null)
	{
		if (null === $comparison) {
			if (is_array($resourcePlan)) {
				$comparison = Criteria::IN;
			} elseif (preg_match('/[\%\*]/', $resourcePlan)) {
				$resourcePlan = str_replace('*', '%', $resourcePlan);
				$comparison = Criteria::LIKE;
			}
		}
		return $this->addUsingAlias(TblleadsPeer::RESOURCEPLAN, $resourcePlan, $comparison);
	}

	/**
	 * Filter the query on the TermsApprovedDate column
	 * 
	 * @param     string|array $termsApprovedDate The value to use as filter.
	 *            Accepts an associative array('min' => $minValue, 'max' => $maxValue)
	 * @param     string $comparison Operator to use for the column comparison, defaults to Criteria::EQUAL
	 *
	 * @return    TblleadsQuery The current query, for fluid interface
	 */
	public function filterByTermsApprovedDate($termsApprovedDate = null, $comparison = null)
	{
		if (is_array($termsApprovedDate)) {
			$useMinMax = false;
			if (isset($termsApprovedDate['min'])) {
				$this->addUsingAlias(TblleadsPeer::TERMSAPPROVEDDATE, $termsApprovedDate['min'], Criteria::GREATER_EQUAL);
				$useMinMax = true;
			}
			if (isset($termsApprovedDate['max'])) {
				$this->addUsingAlias(TblleadsPeer::TERMSAPPROVEDDATE, $termsApprovedDate['max'], Criteria::LESS_EQUAL);
				$useMinMax = true;
			}
			if ($useMinMax) {
				return $this;
			}
			if (null === $comparison) {
				$comparison = Criteria::IN;
			}
		}
		return $this->addUsingAlias(TblleadsPeer::TERMSAPPROVEDDATE, $termsApprovedDate, $comparison);
	}

	/**
	 * Filter the query on the TermsApprovedMethod column
	 * 
	 * @param     string $termsApprovedMethod The value to use as filter.
	 *            Accepts wildcards (* and % trigger a LIKE)
	 * @param     string $comparison Operator to use for the column comparison, defaults to Criteria::EQUAL
	 *
	 * @return    TblleadsQuery The current query, for fluid interface
	 */
	public function filterByTermsApprovedMethod($termsApprovedMethod = null, $comparison = null)
	{
		if (null === $comparison) {
			if (is_array($termsApprovedMethod)) {
				$comparison = Criteria::IN;
			} elseif (preg_match('/[\%\*]/', $termsApprovedMethod)) {
				$termsApprovedMethod = str_replace('*', '%', $termsApprovedMethod);
				$comparison = Criteria::LIKE;
			}
		}
		return $this->addUsingAlias(TblleadsPeer::TERMSAPPROVEDMETHOD, $termsApprovedMethod, $comparison);
	}

	/**
	 * Filter the query on the TermsApprovedBy column
	 * 
	 * @param     int|array $termsApprovedBy The value to use as filter.
	 *            Accepts an associative array('min' => $minValue, 'max' => $maxValue)
	 * @param     string $comparison Operator to use for the column comparison, defaults to Criteria::EQUAL
	 *
	 * @return    TblleadsQuery The current query, for fluid interface
	 */
	public function filterByTermsApprovedBy($termsApprovedBy = null, $comparison = null)
	{
		if (is_array($termsApprovedBy)) {
			$useMinMax = false;
			if (isset($termsApprovedBy['min'])) {
				$this->addUsingAlias(TblleadsPeer::TERMSAPPROVEDBY, $termsApprovedBy['min'], Criteria::GREATER_EQUAL);
				$useMinMax = true;
			}
			if (isset($termsApprovedBy['max'])) {
				$this->addUsingAlias(TblleadsPeer::TERMSAPPROVEDBY, $termsApprovedBy['max'], Criteria::LESS_EQUAL);
				$useMinMax = true;
			}
			if ($useMinMax) {
				return $this;
			}
			if (null === $comparison) {
				$comparison = Criteria::IN;
			}
		}
		return $this->addUsingAlias(TblleadsPeer::TERMSAPPROVEDBY, $termsApprovedBy, $comparison);
	}

	/**
	 * Filter the query on the IsMentalHealth column
	 * 
	 * @param     int|array $isMentalHealth The value to use as filter.
	 *            Accepts an associative array('min' => $minValue, 'max' => $maxValue)
	 * @param     string $comparison Operator to use for the column comparison, defaults to Criteria::EQUAL
	 *
	 * @return    TblleadsQuery The current query, for fluid interface
	 */
	public function filterByIsMentalHealth($isMentalHealth = null, $comparison = null)
	{
		if (is_array($isMentalHealth)) {
			$useMinMax = false;
			if (isset($isMentalHealth['min'])) {
				$this->addUsingAlias(TblleadsPeer::ISMENTALHEALTH, $isMentalHealth['min'], Criteria::GREATER_EQUAL);
				$useMinMax = true;
			}
			if (isset($isMentalHealth['max'])) {
				$this->addUsingAlias(TblleadsPeer::ISMENTALHEALTH, $isMentalHealth['max'], Criteria::LESS_EQUAL);
				$useMinMax = true;
			}
			if ($useMinMax) {
				return $this;
			}
			if (null === $comparison) {
				$comparison = Criteria::IN;
			}
		}
		return $this->addUsingAlias(TblleadsPeer::ISMENTALHEALTH, $isMentalHealth, $comparison);
	}

	/**
	 * Filter the query on the IsDD column
	 * 
	 * @param     int|array $isDD The value to use as filter.
	 *            Accepts an associative array('min' => $minValue, 'max' => $maxValue)
	 * @param     string $comparison Operator to use for the column comparison, defaults to Criteria::EQUAL
	 *
	 * @return    TblleadsQuery The current query, for fluid interface
	 */
	public function filterByIsDD($isDD = null, $comparison = null)
	{
		if (is_array($isDD)) {
			$useMinMax = false;
			if (isset($isDD['min'])) {
				$this->addUsingAlias(TblleadsPeer::ISDD, $isDD['min'], Criteria::GREATER_EQUAL);
				$useMinMax = true;
			}
			if (isset($isDD['max'])) {
				$this->addUsingAlias(TblleadsPeer::ISDD, $isDD['max'], Criteria::LESS_EQUAL);
				$useMinMax = true;
			}
			if ($useMinMax) {
				return $this;
			}
			if (null === $comparison) {
				$comparison = Criteria::IN;
			}
		}
		return $this->addUsingAlias(TblleadsPeer::ISDD, $isDD, $comparison);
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
