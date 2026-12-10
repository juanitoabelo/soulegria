<?php


/**
 * Base class that represents a query for the 'tblLeadNotes' table.
 *
 * 
 *
 * @method     TblleadnotesQuery orderByLeadNoteID($order = Criteria::ASC) Order by the LeadNoteID column
 * @method     TblleadnotesQuery orderByLeadID($order = Criteria::ASC) Order by the LeadID column
 * @method     TblleadnotesQuery orderByEnteredBy($order = Criteria::ASC) Order by the EnteredBy column
 * @method     TblleadnotesQuery orderByEnteredDate($order = Criteria::ASC) Order by the EnteredDate column
 * @method     TblleadnotesQuery orderByNoteText($order = Criteria::ASC) Order by the NoteText column
 * @method     TblleadnotesQuery orderByNoteType($order = Criteria::ASC) Order by the NoteType column
 * @method     TblleadnotesQuery orderByNoteStatus($order = Criteria::ASC) Order by the NoteStatus column
 * @method     TblleadnotesQuery orderByStatusDate($order = Criteria::ASC) Order by the StatusDate column
 *
 * @method     TblleadnotesQuery groupByLeadNoteID() Group by the LeadNoteID column
 * @method     TblleadnotesQuery groupByLeadID() Group by the LeadID column
 * @method     TblleadnotesQuery groupByEnteredBy() Group by the EnteredBy column
 * @method     TblleadnotesQuery groupByEnteredDate() Group by the EnteredDate column
 * @method     TblleadnotesQuery groupByNoteText() Group by the NoteText column
 * @method     TblleadnotesQuery groupByNoteType() Group by the NoteType column
 * @method     TblleadnotesQuery groupByNoteStatus() Group by the NoteStatus column
 * @method     TblleadnotesQuery groupByStatusDate() Group by the StatusDate column
 *
 * @method     TblleadnotesQuery leftJoin($relation) Adds a LEFT JOIN clause to the query
 * @method     TblleadnotesQuery rightJoin($relation) Adds a RIGHT JOIN clause to the query
 * @method     TblleadnotesQuery innerJoin($relation) Adds a INNER JOIN clause to the query
 *
 * @method     Tblleadnotes findOne(PropelPDO $con = null) Return the first Tblleadnotes matching the query
 * @method     Tblleadnotes findOneOrCreate(PropelPDO $con = null) Return the first Tblleadnotes matching the query, or a new Tblleadnotes object populated from the query conditions when no match is found
 *
 * @method     Tblleadnotes findOneByLeadNoteID(int $LeadNoteID) Return the first Tblleadnotes filtered by the LeadNoteID column
 * @method     Tblleadnotes findOneByLeadID(int $LeadID) Return the first Tblleadnotes filtered by the LeadID column
 * @method     Tblleadnotes findOneByEnteredBy(int $EnteredBy) Return the first Tblleadnotes filtered by the EnteredBy column
 * @method     Tblleadnotes findOneByEnteredDate(string $EnteredDate) Return the first Tblleadnotes filtered by the EnteredDate column
 * @method     Tblleadnotes findOneByNoteText(string $NoteText) Return the first Tblleadnotes filtered by the NoteText column
 * @method     Tblleadnotes findOneByNoteType(int $NoteType) Return the first Tblleadnotes filtered by the NoteType column
 * @method     Tblleadnotes findOneByNoteStatus(string $NoteStatus) Return the first Tblleadnotes filtered by the NoteStatus column
 * @method     Tblleadnotes findOneByStatusDate(string $StatusDate) Return the first Tblleadnotes filtered by the StatusDate column
 *
 * @method     array findByLeadNoteID(int $LeadNoteID) Return Tblleadnotes objects filtered by the LeadNoteID column
 * @method     array findByLeadID(int $LeadID) Return Tblleadnotes objects filtered by the LeadID column
 * @method     array findByEnteredBy(int $EnteredBy) Return Tblleadnotes objects filtered by the EnteredBy column
 * @method     array findByEnteredDate(string $EnteredDate) Return Tblleadnotes objects filtered by the EnteredDate column
 * @method     array findByNoteText(string $NoteText) Return Tblleadnotes objects filtered by the NoteText column
 * @method     array findByNoteType(int $NoteType) Return Tblleadnotes objects filtered by the NoteType column
 * @method     array findByNoteStatus(string $NoteStatus) Return Tblleadnotes objects filtered by the NoteStatus column
 * @method     array findByStatusDate(string $StatusDate) Return Tblleadnotes objects filtered by the StatusDate column
 *
 * @package    propel.generator.zyndio.om
 */
abstract class BaseTblleadnotesQuery extends ModelCriteria
{

	/**
	 * Initializes internal state of BaseTblleadnotesQuery object.
	 *
	 * @param     string $dbName The dabase name
	 * @param     string $modelName The phpName of a model, e.g. 'Book'
	 * @param     string $modelAlias The alias for the model in this query, e.g. 'b'
	 */
	public function __construct($dbName = 'zyndio', $modelName = 'Tblleadnotes', $modelAlias = null)
	{
		parent::__construct($dbName, $modelName, $modelAlias);
	}

	/**
	 * Returns a new TblleadnotesQuery object.
	 *
	 * @param     string $modelAlias The alias of a model in the query
	 * @param     Criteria $criteria Optional Criteria to build the query from
	 *
	 * @return    TblleadnotesQuery
	 */
	public static function create($modelAlias = null, $criteria = null)
	{
		if ($criteria instanceof TblleadnotesQuery) {
			return $criteria;
		}
		$query = new TblleadnotesQuery();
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
	 * @return    Tblleadnotes|array|mixed the result, formatted by the current formatter
	 */
	public function findPk($key, $con = null)
	{
		if ((null !== ($obj = TblleadnotesPeer::getInstanceFromPool((string) $key))) && $this->getFormatter()->isObjectFormatter()) {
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
	 * @return    TblleadnotesQuery The current query, for fluid interface
	 */
	public function filterByPrimaryKey($key)
	{
		return $this->addUsingAlias(TblleadnotesPeer::LEADNOTEID, $key, Criteria::EQUAL);
	}

	/**
	 * Filter the query by a list of primary keys
	 *
	 * @param     array $keys The list of primary key to use for the query
	 *
	 * @return    TblleadnotesQuery The current query, for fluid interface
	 */
	public function filterByPrimaryKeys($keys)
	{
		return $this->addUsingAlias(TblleadnotesPeer::LEADNOTEID, $keys, Criteria::IN);
	}

	/**
	 * Filter the query on the LeadNoteID column
	 * 
	 * @param     int|array $leadNoteID The value to use as filter.
	 *            Accepts an associative array('min' => $minValue, 'max' => $maxValue)
	 * @param     string $comparison Operator to use for the column comparison, defaults to Criteria::EQUAL
	 *
	 * @return    TblleadnotesQuery The current query, for fluid interface
	 */
	public function filterByLeadNoteID($leadNoteID = null, $comparison = null)
	{
		if (is_array($leadNoteID) && null === $comparison) {
			$comparison = Criteria::IN;
		}
		return $this->addUsingAlias(TblleadnotesPeer::LEADNOTEID, $leadNoteID, $comparison);
	}

	/**
	 * Filter the query on the LeadID column
	 * 
	 * @param     int|array $leadID The value to use as filter.
	 *            Accepts an associative array('min' => $minValue, 'max' => $maxValue)
	 * @param     string $comparison Operator to use for the column comparison, defaults to Criteria::EQUAL
	 *
	 * @return    TblleadnotesQuery The current query, for fluid interface
	 */
	public function filterByLeadID($leadID = null, $comparison = null)
	{
		if (is_array($leadID)) {
			$useMinMax = false;
			if (isset($leadID['min'])) {
				$this->addUsingAlias(TblleadnotesPeer::LEADID, $leadID['min'], Criteria::GREATER_EQUAL);
				$useMinMax = true;
			}
			if (isset($leadID['max'])) {
				$this->addUsingAlias(TblleadnotesPeer::LEADID, $leadID['max'], Criteria::LESS_EQUAL);
				$useMinMax = true;
			}
			if ($useMinMax) {
				return $this;
			}
			if (null === $comparison) {
				$comparison = Criteria::IN;
			}
		}
		return $this->addUsingAlias(TblleadnotesPeer::LEADID, $leadID, $comparison);
	}

	/**
	 * Filter the query on the EnteredBy column
	 * 
	 * @param     int|array $enteredBy The value to use as filter.
	 *            Accepts an associative array('min' => $minValue, 'max' => $maxValue)
	 * @param     string $comparison Operator to use for the column comparison, defaults to Criteria::EQUAL
	 *
	 * @return    TblleadnotesQuery The current query, for fluid interface
	 */
	public function filterByEnteredBy($enteredBy = null, $comparison = null)
	{
		if (is_array($enteredBy)) {
			$useMinMax = false;
			if (isset($enteredBy['min'])) {
				$this->addUsingAlias(TblleadnotesPeer::ENTEREDBY, $enteredBy['min'], Criteria::GREATER_EQUAL);
				$useMinMax = true;
			}
			if (isset($enteredBy['max'])) {
				$this->addUsingAlias(TblleadnotesPeer::ENTEREDBY, $enteredBy['max'], Criteria::LESS_EQUAL);
				$useMinMax = true;
			}
			if ($useMinMax) {
				return $this;
			}
			if (null === $comparison) {
				$comparison = Criteria::IN;
			}
		}
		return $this->addUsingAlias(TblleadnotesPeer::ENTEREDBY, $enteredBy, $comparison);
	}

	/**
	 * Filter the query on the EnteredDate column
	 * 
	 * @param     string|array $enteredDate The value to use as filter.
	 *            Accepts an associative array('min' => $minValue, 'max' => $maxValue)
	 * @param     string $comparison Operator to use for the column comparison, defaults to Criteria::EQUAL
	 *
	 * @return    TblleadnotesQuery The current query, for fluid interface
	 */
	public function filterByEnteredDate($enteredDate = null, $comparison = null)
	{
		if (is_array($enteredDate)) {
			$useMinMax = false;
			if (isset($enteredDate['min'])) {
				$this->addUsingAlias(TblleadnotesPeer::ENTEREDDATE, $enteredDate['min'], Criteria::GREATER_EQUAL);
				$useMinMax = true;
			}
			if (isset($enteredDate['max'])) {
				$this->addUsingAlias(TblleadnotesPeer::ENTEREDDATE, $enteredDate['max'], Criteria::LESS_EQUAL);
				$useMinMax = true;
			}
			if ($useMinMax) {
				return $this;
			}
			if (null === $comparison) {
				$comparison = Criteria::IN;
			}
		}
		return $this->addUsingAlias(TblleadnotesPeer::ENTEREDDATE, $enteredDate, $comparison);
	}

	/**
	 * Filter the query on the NoteText column
	 * 
	 * @param     string $noteText The value to use as filter.
	 *            Accepts wildcards (* and % trigger a LIKE)
	 * @param     string $comparison Operator to use for the column comparison, defaults to Criteria::EQUAL
	 *
	 * @return    TblleadnotesQuery The current query, for fluid interface
	 */
	public function filterByNoteText($noteText = null, $comparison = null)
	{
		if (null === $comparison) {
			if (is_array($noteText)) {
				$comparison = Criteria::IN;
			} elseif (preg_match('/[\%\*]/', $noteText)) {
				$noteText = str_replace('*', '%', $noteText);
				$comparison = Criteria::LIKE;
			}
		}
		return $this->addUsingAlias(TblleadnotesPeer::NOTETEXT, $noteText, $comparison);
	}

	/**
	 * Filter the query on the NoteType column
	 * 
	 * @param     int|array $noteType The value to use as filter.
	 *            Accepts an associative array('min' => $minValue, 'max' => $maxValue)
	 * @param     string $comparison Operator to use for the column comparison, defaults to Criteria::EQUAL
	 *
	 * @return    TblleadnotesQuery The current query, for fluid interface
	 */
	public function filterByNoteType($noteType = null, $comparison = null)
	{
		if (is_array($noteType)) {
			$useMinMax = false;
			if (isset($noteType['min'])) {
				$this->addUsingAlias(TblleadnotesPeer::NOTETYPE, $noteType['min'], Criteria::GREATER_EQUAL);
				$useMinMax = true;
			}
			if (isset($noteType['max'])) {
				$this->addUsingAlias(TblleadnotesPeer::NOTETYPE, $noteType['max'], Criteria::LESS_EQUAL);
				$useMinMax = true;
			}
			if ($useMinMax) {
				return $this;
			}
			if (null === $comparison) {
				$comparison = Criteria::IN;
			}
		}
		return $this->addUsingAlias(TblleadnotesPeer::NOTETYPE, $noteType, $comparison);
	}

	/**
	 * Filter the query on the NoteStatus column
	 * 
	 * @param     string $noteStatus The value to use as filter.
	 *            Accepts wildcards (* and % trigger a LIKE)
	 * @param     string $comparison Operator to use for the column comparison, defaults to Criteria::EQUAL
	 *
	 * @return    TblleadnotesQuery The current query, for fluid interface
	 */
	public function filterByNoteStatus($noteStatus = null, $comparison = null)
	{
		if (null === $comparison) {
			if (is_array($noteStatus)) {
				$comparison = Criteria::IN;
			} elseif (preg_match('/[\%\*]/', $noteStatus)) {
				$noteStatus = str_replace('*', '%', $noteStatus);
				$comparison = Criteria::LIKE;
			}
		}
		return $this->addUsingAlias(TblleadnotesPeer::NOTESTATUS, $noteStatus, $comparison);
	}

	/**
	 * Filter the query on the StatusDate column
	 * 
	 * @param     string|array $statusDate The value to use as filter.
	 *            Accepts an associative array('min' => $minValue, 'max' => $maxValue)
	 * @param     string $comparison Operator to use for the column comparison, defaults to Criteria::EQUAL
	 *
	 * @return    TblleadnotesQuery The current query, for fluid interface
	 */
	public function filterByStatusDate($statusDate = null, $comparison = null)
	{
		if (is_array($statusDate)) {
			$useMinMax = false;
			if (isset($statusDate['min'])) {
				$this->addUsingAlias(TblleadnotesPeer::STATUSDATE, $statusDate['min'], Criteria::GREATER_EQUAL);
				$useMinMax = true;
			}
			if (isset($statusDate['max'])) {
				$this->addUsingAlias(TblleadnotesPeer::STATUSDATE, $statusDate['max'], Criteria::LESS_EQUAL);
				$useMinMax = true;
			}
			if ($useMinMax) {
				return $this;
			}
			if (null === $comparison) {
				$comparison = Criteria::IN;
			}
		}
		return $this->addUsingAlias(TblleadnotesPeer::STATUSDATE, $statusDate, $comparison);
	}

	/**
	 * Exclude object from result
	 *
	 * @param     Tblleadnotes $tblleadnotes Object to remove from the list of results
	 *
	 * @return    TblleadnotesQuery The current query, for fluid interface
	 */
	public function prune($tblleadnotes = null)
	{
		if ($tblleadnotes) {
			$this->addUsingAlias(TblleadnotesPeer::LEADNOTEID, $tblleadnotes->getLeadNoteID(), Criteria::NOT_EQUAL);
	  }
	  
		return $this;
	}

} // BaseTblleadnotesQuery
