/**
 * @preserve Copyright 2024 Pine Grove Software, LLC
 * AccurateCalculators.com
 * pine-grove.com
 * eq.AUTO-LOAN.gpl.js
 */

import { AutoLoanCalculatorStrings as autoStrings } from '../strings/strs.AUTO-LOAN.gpl.js';
// global constants
import { Globals } from '../common/globals.gpl.js';
// date utility functions
import { DateMath } from '../common/dateMath.gpl.js';
// other utility functions
import { Utils } from '../common/utils.gpl.js';


const
	SCHEDULE_INDEX = 0,
	DECM = 12, // december, NOT 0 based. 1..12
	INDEX_ADJUST = 3, // adjustment to remove last 2 total rows to get to last detail row

	// index (columns) values for 2 dimensional schedule array
	EVENT_DATE = 0, // YYYYMMDD, used for sorting
	LOAN_NO = 1,
	ROW_TYPE = 2,
	PER_STR = 3,
	DATE_STR = 4,
	CF = 5, // cash flow
	CREDIT = 6,
	DEBIT = 7,
	INT = 8,
	PRIN = 9,
	NET = 10, // net change
	BAL = 11,
	MONTH = 12,
	YEAR = 13;

export class AutoLoanCalculation {

	/**
	 * Parameters for loan calculations.
	 * (not all properties always used by all time value of money calculations)
	 * @static
	 * @memberof AutoLoanCalculation
	 * @property {number|null} nominalRate - The nominal annual interest rate for the loan.
	 * @property {number|null} n - The number of cash flow periods (the term).
	 * @property {number|null} cf - The cash flow amount per period.
	 * @property {number|null} pv - The present value of the loan.
	 * @property {number|null} fv - The future value of the loan.
	 * @property {string|null} pmtMthd - The payment method. When payments are made. At the start or end of each period.
	 * @property {string|null} amortMthd - The amortization method used for the loan.
	 * @property {number|null} pmtFreq - The ordinal value i.e. PMT_FREQUENCY.
	 * @property {number|null} cmpFreq - The ordinal value i.e. CMP_FREQUENCY.
	 * @property {Date|null} oDate - The origination or closing date of the loan.
	 * @property {Date|null} fDate - The first payment or cash flow date.
	 * @property {Date|null} lDate - The last payment or cash flow date.
	 */
	static auto_loan_params = {
		nominalRate: null,
		n: null,
		cf: null,
		pv: null,
		fv: null,
		price: null,
		pctDown: null,
		downPmt: null,
		pmtMthd: null,
		amortMthd: null,
		pmtFreq: null,
		cmpFreq: null,
		oDate: null,
		fDate: null,
		lDate: null
	};


	/**
	 * Summary details about cash flow.
	 *
	 * This object provides a comprehensive summary of various financial parameters related to cash flows,
	 * including debit and credit dates, totals, interest, and other relevant metrics.
	 * Exported values for schedule & charts
	 *
	 * @static
	 * @memberof AutoLoanCalculation
	 * @property {number[]} cf - Array of cash flow amounts.
	 * @property {string} firstDebitDateStr - The date of the first loan advance (debit) as a string.
	 * @property {string} firstCreditDateStr - The date of the first cash flow/payment (credit) as a string.
	 * @property {string[]} lastDebitDateStr - Array of strings representing the last debit dates.
	 * @property {string[]} lastCreditDateStr - Array of strings representing the last credit dates.
	 * @property {number[]} totalNDebits - Array of total numbers of debits (loan advances).
	 * @property {number[]} totalNCredits - Array of total numbers of credits (payments).
	 * @property {number[]} totalInterest - Array of total interest paid.
	 * @property {number[]} totalPmts - Array of total payments.
	 * @property {number[]} nominalRate - Array of nominal interest rates.
	 * @property {number} NYears - Number of years for the financial calculation.
	 * @property {number} pointsPct - Points percentage.
	 * @property {number} pointsMoney - Points in money.
	 * @property {number} amortMthd - Amortization method used.
	 * @property {number} DIY - Days-in-year used in calculations.
	 * @property {number} unadjustedBalance - The unadjusted cash flow balance.
	 * @property {number} cashFlowType - Type of cash flow, e.g., loan or investment.
	 * @property {number} xPmtTotal - Total of extra payments.
	 */
	static summary = {
		cf: [],
		firstDebitDateStr: '',
		firstCreditDateStr: '',
		lastDebitDateStr: [],
		lastCreditDateStr: [],
		totalNDebits: [],
		totalNCredits: [],
		totalInterest: [],
		totalPmts: [],
		nominalRate: [],
		NYears: 0,
		pointsPct: 0,
		pointsMoney: 0,
		amortMthd: 0,
		DIY: 0,
		unadjustedBalance: 0,
		cashFlowType: 0, // loan
		xPmtTotal: 0
	};


	static sourceScheduleData = [];

	/**
	 * Initialize the first and second cash flow dates.
	 * @param {Object} obj (required)
	 */
	static initDates (obj) {

		// set default dates
		// cash flow start date default to 1st of next month
		obj.oDate = DateMath.getFirstNextMonth(new Date());

		// if first cash flow date not initialized then set 1 month after start date
		if (obj.pmtMthd === Globals.PMT_METHOD.ARREARS) {
			obj.fDate = DateMath.getFirstNextMonth(obj.oDate);
		} else {
			obj.fDate = new Date(obj.oDate);
		}
	}


	/**
	 * Calculates the periodic rate based on the nominal rate and compounding frequency.
	 * @param {Object} obj - The input parameters for the rate calculation.
	 * @param {number} obj.nominalRate - The nominal annual interest rate.
	 * @param {number} obj.pmtFreq - The ordinal value of the payment frequency i.e. PMT_FREQUENCY.
	 * @returns {number} The periodic rate calculated by dividing the nominal rate by the compounding frequency.
	 */
	static calcPeriodicRate (obj) {
		return obj.nominalRate / Globals.PPY[obj.pmtFreq];
	}


	/**
	 * Calculates the interest amount for a given number of periods.
	 *
	 * The periodic rate is derived from the nominal annual rate divided by the number of payment or cash flow periods per year.
	 *
	 * @static
	 * @memberof calculation
	 * @param {number} periodicRate - The rate of interest per period.
	 * @param {number} pv - The principal amount.
	 * @param {number} periods - The number of periods.
	 * @returns {number} The interest amount for the specified number of periods.
	 */
	static calcInterest (periodicRate, pv, periods) {
		var s, fv;

		fv = pv;
		if (periodicRate !== 0) {
			// regular periods of the cash flow from fDate
			s = Math.pow(1 + periodicRate, periods);
			fv = fv * s;
		}
		return fv - pv; // interest

	} // calcInterest


	/** Fresh accumulator for annual or running totals. */
	static emptyTotals () {
		return { cf: 0.0, credit: 0.0, debit: 0.0, interest: 0.0, principal: 0.0, net: 0.0, extra: 0.0 };
	}

	/** Round after every addition, retaining the original accumulation order. */
	static accumulateRoundedTotals (totals, row) {
		totals.cf = Utils.roundNumber(row[CF] + totals.cf);
		totals.credit = Utils.roundNumber(row[CREDIT] + totals.credit);
		totals.debit = Utils.roundNumber(row[DEBIT] + totals.debit);
		totals.interest = Utils.roundNumber(row[INT] + totals.interest);
		totals.principal = Utils.roundNumber(row[PRIN] + totals.principal);
		totals.net = Utils.roundNumber(row[NET] + totals.net);
	}

	static accumulateScheduleTotals (annual, running, row) {
		this.accumulateRoundedTotals(annual, row);
		this.accumulateRoundedTotals(running, row);
		if (row[PER_STR].toUpperCase() === 'XPMT') {
			annual.extra = Utils.roundNumber(row[PRIN] + annual.extra);
			running.extra = Utils.roundNumber(row[PRIN] + running.extra);
		}
	}

	static createTotalRow (dateSource, year, type, label, values) {
		const totals = [];

		totals[EVENT_DATE] = dateSource[EVENT_DATE];
		totals[EVENT_DATE] = totals[EVENT_DATE].substr(0, totals[EVENT_DATE].length - INDEX_ADJUST) + '-99';
		totals[LOAN_NO] = SCHEDULE_INDEX;
		totals[ROW_TYPE] = type;
		totals[PER_STR] = label;
		totals[DATE_STR] = null;
		totals[CF] = values.cf;
		totals[CREDIT] = values.credit;
		totals[DEBIT] = values.debit;
		totals[INT] = values.interest;
		totals[NET] = values.net;
		totals[PRIN] = values.principal;
		totals[BAL] = null;
		totals[MONTH] = DECM;
		totals[YEAR] = year;
		return totals;
	}

	static createAnnualTotalRow (source, year, values) {
		return this.createTotalRow(source, year, Globals.ROW_TYPES.ANNUAL_TOTALS, year + ' ' + autoStrings.strs.s101 + ':', values);
	}

	static createRunningTotalRow (source, year, values) {
		return this.createTotalRow(source, year, Globals.ROW_TYPES.RUNNING_TOTALS, autoStrings.strs.s102 + ':', values);
	}

	static isFiscalYearEnd (previous, next) {
		return (previous[YEAR] !== next[YEAR] && (previous[MONTH] <= DECM || next[MONTH] > DECM))
			|| (previous[YEAR] === next[YEAR] && previous[MONTH] <= DECM && DECM < next[MONTH]);
	}

	/** Mutates indexed rows in place; callers rely on the inserted row positions. */
	static insertSubTotals (schedule) {
		let annual = this.emptyTotals();
		const running = this.emptyTotals();
		let i = 0;

		do {
			i += 1;
			this.accumulateScheduleTotals(annual, running, schedule[i - 1]);
			if (this.isFiscalYearEnd(schedule[i - 1], schedule[i])) {
				const totals = this.createAnnualTotalRow(schedule[i - 1], schedule[i - 1][YEAR], annual);

				annual = this.emptyTotals();
				schedule.splice(i, 0, totals);
				i += 1;
				schedule.splice(i, 0, this.createRunningTotalRow(schedule[i - 1], schedule[i - 1][YEAR], running));
				i += 1;
			}
		} while (i < schedule.length - 1);
		if (schedule[schedule.length - 1][ROW_TYPE] !== Globals.ROW_TYPES.RUNNING_TOTALS) {
			this.accumulateScheduleTotals(annual, running, schedule[schedule.length - 1]);
			schedule.push(this.createAnnualTotalRow(schedule[i], schedule[schedule.length - 1][YEAR], annual));
			schedule.push(this.createRunningTotalRow(schedule[i], schedule[schedule.length - 1][YEAR], running));
		}
		this.summary.totalInterest[SCHEDULE_INDEX] = running.interest;
		this.summary.totalPmts[SCHEDULE_INDEX] = running.cf;
		return null;
	}


	/** Retain summary metadata before generating any schedule rows. */
	static initializeScheduleSummary (obj) {
		this.summary.nominalRate[SCHEDULE_INDEX] = obj.nominalRate;
		this.summary.pmtFreq = obj.pmtFreq;
		this.summary.cmpFreq = obj.cmpFreq;
		this.summary.amortMthd = obj.amortMthd;

	}

	static createDetailRow (sortDate, period, dateString, payment, deposit, withdrawal, interest, principal, balance, date) {
		return [sortDate, SCHEDULE_INDEX, Globals.ROW_TYPES.DETAIL, period, dateString, payment, deposit, withdrawal, interest, principal, null, balance, date.getMonth() + 1, date.getFullYear(), date, date.valueOf()];
	}

	static calculatePaymentRowAmounts (rate, priorBalance, periods, payment, cashFlow, recurring) {
		let interestAccrued = Utils.roundNumber(this.calcInterest(rate, priorBalance, periods));

		if (recurring) {
			interestAccrued = Utils.roundNumber(interestAccrued);
		}
		const principalPaid = Utils.roundNumber(payment - interestAccrued);
		const balance = Utils.roundNumber(priorBalance + interestAccrued + cashFlow);

		return { interestAccrued, principalPaid, balance };
	}

	static adjustFinalPayment (schedule) {
		let trans;

		trans = schedule[schedule.length - 1];
		this.summary.unadjustedBalance = trans[BAL];
		this.summary.cf[SCHEDULE_INDEX] = trans[CF]; // prior to any rounding
		trans[CF] = trans[CF] + this.summary.unadjustedBalance;
		trans[BAL] = trans[BAL] - this.summary.unadjustedBalance;
		trans[PRIN] = trans[PRIN] + this.summary.unadjustedBalance;
		return trans;
	}

	static updateScheduleSummary (schedule, trans, L) {
		this.summary.totalNDebits[SCHEDULE_INDEX] = L - 1;
		this.summary.totalNCredits[SCHEDULE_INDEX] = 1;
		this.summary.lastDebitDateStr[SCHEDULE_INDEX] = schedule[0][DATE_STR]; // loan date
		this.summary.lastCreditDateStr[SCHEDULE_INDEX] = trans[DATE_STR];

	}

	static createInitialScheduleRows (obj, periodicRate) {
		let L, balance, pmt, deposit, withdrawal, scheduledDateStr, sortDateStr, periodYearString, periods, nYears = 1, interestAccrued = 0, principalPaid = 0;
		const priorDate = new Date(0), transDate = new Date(0), schedule = [];

		// Assume regular length. Periods must be 1 or 0.
		periods = DateMath.countMonths(obj.oDate, obj.fDate);

		pmt = 0; // no payment with origination row, but first payment may be same date, however, in next schedule row

		balance = obj.pv;
		deposit = balance;
		withdrawal = null;

		// process origination
		priorDate.setTime(obj.oDate.getTime());
		scheduledDateStr = DateMath.dateToDateStr(priorDate, Globals.dateConventions);
		this.summary.firstDebitDateStr = scheduledDateStr;
		sortDateStr = DateMath.dateToDateStr(priorDate, Globals.sortConventions);
		L = 0;
		periodYearString = L + ':' + nYears;

		schedule.push(this.createDetailRow(sortDateStr, periodYearString, scheduledDateStr, pmt, deposit, withdrawal, interestAccrued, principalPaid, balance, priorDate));

		// process 1st cash flow as special case...may not be regular length period
		L = 1;
		periodYearString = L + ':' + nYears;
		pmt = -obj.cf; // payments are passed as debits, i.e. negative
		transDate.setTime(obj.fDate.getTime());
		scheduledDateStr = DateMath.dateToDateStr(transDate, Globals.dateConventions);
		this.summary.firstCreditDateStr = scheduledDateStr;
		sortDateStr = DateMath.dateToDateStr(transDate, Globals.sortConventions);

		withdrawal = obj.cf;
		deposit = null;

		// 1 period of interest
		({ interestAccrued, principalPaid, balance } = this.calculatePaymentRowAmounts(periodicRate, balance, periods, pmt, obj.cf, false));

		schedule.push(this.createDetailRow(sortDateStr, periodYearString, scheduledDateStr, pmt, deposit, withdrawal, interestAccrued, principalPaid, balance, transDate));


		return { schedule, balance, pmt, deposit, withdrawal, priorDate, transDate, nYears };
	}

	static initLoanScheduleData (obj, periodicRate) {
		const result = this.buildLoanScheduleData(obj, periodicRate);

		if (result.message !== null) {
			Utils.showMessageModal(result.message);
		}
		return result.schedule;
	}

	static buildLoanScheduleData (obj, periodicRate) {
		const MAX_BALANCE = 99999999999995.50;
		const THIRD_CASH_FLOW = 2; // zero base
		let L, balance, pmt, deposit, withdrawal, scheduledDateStr, sortDateStr, periodYearString, periods, nYears = 1, interestAccrued = 0, principalPaid = 0, trans = [], priorDate = new Date(0), transDate = new Date(0), schedule = [];

		this.initDates(obj);

		this.initializeScheduleSummary(obj);

		({ schedule, balance, pmt, deposit, withdrawal, priorDate, transDate, nYears } = this.createInitialScheduleRows(obj, periodicRate));

		// process from the third cash flow to the end
		L = THIRD_CASH_FLOW;
		// all remaining periods have to be monthly
		periods = 1;
		do {

			priorDate.setTime(transDate.getTime());
			transDate.setTime(DateMath.incPeriods(transDate, 1));

			scheduledDateStr = DateMath.dateToDateStr(transDate, Globals.dateConventions);
			sortDateStr = DateMath.dateToDateStr(transDate, Globals.sortConventions);

			if (L % Globals.PPY[obj.pmtFreq] === 1) {
				nYears += 1;
			}
			periodYearString = L + ':' + nYears;

			// 1 period of interest
			({ interestAccrued, principalPaid, balance } = this.calculatePaymentRowAmounts(periodicRate, balance, periods, pmt, obj.cf, true));

			// record type 1, detail schedule row
			schedule.push(this.createDetailRow(sortDateStr, periodYearString, scheduledDateStr, pmt, deposit, withdrawal, interestAccrued, principalPaid, balance, transDate));

			// [KT] 11/13/2016 - add arbitrary overflow check, 99 trillion
			if (Math.abs(balance) > MAX_BALANCE) {
				// 'Internal limit reached. Balance exceeds +/- 99 trillion.'
				return { schedule: [], message: '<p>' + autoStrings.strs.s100 + '</p>' };
			}
			L += 1;

		} while (L <= obj.n && balance > 0);

		trans = this.adjustFinalPayment(schedule);
		this.updateScheduleSummary(schedule, trans, L);

		if (schedule.length > 0) {
			this.insertSubTotals(schedule);
		}
		return { schedule, message: null };

	} // buildLoanScheduleData(obj, periodicRate)


	/**
	 * Calculates the payment amount based on the payment method and other parameters.
	 * @param {Object} obj - The calculation parameters.
	 * @param {number} obj.pv - The present value of the loan or investment.
	 * @param {number} obj.n - The number of periods.
	 * @param {number} obj.nominalRate - The nominal interest rate.
	 * @param {number} obj.pmtMthd - The payment method (e.g., arrears or in advance).
	 * @returns {number} The calculated cash flow amount.
	 * @throws {Error} Throws an error if the payment method is invalid.
	 */
	static calc (obj) {
		var periodicRate, s, cf; // cash flow amount (payment amount)

		periodicRate = this.calcPeriodicRate(obj);
		if (obj.pmtMthd === Globals.PMT_METHOD.ARREARS) {
			cf = periodicRate * obj.pv;
			cf = -(cf / (1 - Math.pow(1 + periodicRate, -obj.n)));
		} else {
			s = 1 + periodicRate;
			cf = (1 - Math.pow(s, -obj.n + 1)) / periodicRate;
			cf = -(obj.pv / (cf + 1));
		}
		obj.cf = Utils.roundNumber(cf);
		this.sourceScheduleData = this.initLoanScheduleData(obj, periodicRate);
		return cf;
	}
}


// ECMAScript 2022 (ES13): This release included the introduction of static class fields
// If we need better browser support, declare static properties outside the class definition
