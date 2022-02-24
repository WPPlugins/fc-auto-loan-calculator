
/*global Cookies: false */
/*jslint vars: true */


/** 
* @preserve Copyright 2016-2022 Pine Grove Software, LLC
* financial-calculators.com
* interface.AUTO-LOAN.js
*/
(function ($, FC) {
	'use strict';

	// don't try to initialize the wrong calculator
	if (!document.getElementById('autoloan-plugin')) {
		return;
	}

	var obj = {}, // interface object to base equations
		// schedule,

		// gui controls
		priceInput,
		dwnPmtInput,
		pvInput,
		numPmtsInput,
		rateInput,
		pmtInput,
		dwnPmtPct;


	/**
	* init() -- init or reset GUI's values
	*/
	function initGUI() {

		// main window

		priceInput.setValue(priceInput.getUSNumber());
		dwnPmtInput.setValue(dwnPmtInput.getUSNumber());
		pvInput.setValue(pvInput.getUSNumber());
		numPmtsInput.setValue(numPmtsInput.getUSNumber());
		rateInput.setValue(rateInput.getUSNumber());

		document.getElementById('edPmt-al').value = FC.formatLocalFloat(0.0, FC.moneyConventions, 2);
		document.getElementById('edDwnPmtPct-al').value = FC.formatLocalFloat(0.0, FC.rateConventions, 1);
		document.getElementById('edInterest-al').value = FC.formatLocalFloat(0.0, FC.moneyConventions, 2);
		document.getElementById('edTotalPI-al').value = FC.formatLocalFloat(0.0, FC.moneyConventions, 2);

	} // initGUI



	/**
	* clearGUI() -- init or reset GUI's values
	*/
	function clearGUI() {
		// main window

		priceInput.setValue(0.0);
		dwnPmtInput.setValue(0.0);
		pvInput.setValue(0.0);
		numPmtsInput.setValue(0);
		rateInput.setValue(0.0);

		document.getElementById('edPmt-al').value = FC.formatLocalFloat(0.0, FC.moneyConventions, 2);
		document.getElementById('edDwnPmtPct-al').value = FC.formatLocalFloat(0.0, FC.rateConventions, 1);
		document.getElementById('edInterest-al').value = FC.formatLocalFloat(0.0, FC.moneyConventions, 2);
		document.getElementById('edTotalPI-al').value = FC.formatLocalFloat(0.0, FC.moneyConventions, 2);

	}

	/**
	* getInputs() -- get user inputs and initialize obj equation interface object
	*/
	function getInputs() {
		var pr, dwnPmt, selPmtMthd, nunknowns = 0;

		obj = new FC.fin_params();

		pr = priceInput.getUSNumber();

		dwnPmt = dwnPmtInput.getUSNumber();

		obj.pv = pvInput.getUSNumber();


		// can we calculate the amount of the loan? Validate inputs
		if (pr !== 0 && dwnPmt !== 0 && obj.pv !== 0) {
			// Are the inputs valid? They may have already been calculated
			if (Math.abs((pr - dwnPmt) - obj.pv) > 0.01) {
				// alert('One of the following: "Price", "Down Payment" or "Loan Amount" must be "0".\n\nYou may use our general purpose loan calculator if you don\'t want to consider purchase price.');
				alert(FC.strs.s401 + '\n\n' + FC.strs.s402);
				return false;
			}
		}

		// are there too many unknowns?
		if (pr === 0) {
			nunknowns += 1;
		}
		if (dwnPmt === 0) {
			nunknowns += 1;
		}
		if (obj.pv === 0) {
			nunknowns += 1;
		}
		if (nunknowns > 1) {
			// alert('Only one of the following: "Price", "Down Payment" or "Loan Amount" can be "0".\n\nYou may use our general purpose loan calculator if you don\'t want to consider purchase price.');
			alert(FC.strs.s403 + '\n\n' + FC.strs.s402);
			return false;
		}

		if (obj.pv === 0) {
			obj.pv = FC.roundMoney(pr - dwnPmt);
			pvInput.setValue(obj.pv);
		}

		if (dwnPmt === 0) {
			dwnPmt = FC.roundMoney(pr - obj.pv);
			dwnPmtInput.setValue(dwnPmt);
		}

		if (pr === 0) {
			pr = FC.roundMoney(obj.pv + dwnPmt);
			priceInput.setValue(pr);
		}

		dwnPmtPct = FC.roundMoney((1 - (obj.pv / pr)) * 100, 1);

		obj.n = numPmtsInput.getUSNumber();

		obj.nominalRate = rateInput.getUSNumber() / 100;
		obj.price = pr;
		obj.dwnPmt = dwnPmt;

		obj.cf = 0;
		obj.pmtFreq = 6;
		obj.cmpFreq = 6;

		selPmtMthd = document.getElementById('selPmtMthd-al');
		obj.pmtMthd = parseInt(selPmtMthd.value, 10);
		obj.amortMthd = 0; // normal

		return true;

	} // getInputs()


	/** 
	* calc() -- initialize CashInputs data structures for equation classes
	*/
	function calc() {
		var nUnknowns = 0;

		if (obj.pv === 0) {
			nUnknowns += 1;
		}
		if (obj.n === 0) {
			nUnknowns += 1;
		}
		if (obj.nominalRate === 0) {
			nUnknowns += 1;
		}

		obj.cf = 0.0;

		if (nUnknowns > 0) {
			// alert('There are too many unknown values.');
			alert(FC.strs.s405 + '\n\n' + FC.strs.s406);
			return null;
		}

		obj.cf = FC.roundMoney(FC.CF.calc(obj));
		if (obj.cf !== Infinity) {
			//pmtInput.setValue(Math.abs(obj.cf));
			pmtInput.setValue(-obj.cf);
		} else {
			obj.cf = 0;
		}

		if (obj.cf !== 0) {
			// these are approximate values - could calculate a complete schedule and pickup running totals after rounding
			document.getElementById('edDwnPmtPct-al').value = FC.formatLocalFloat(dwnPmtPct, FC.rateConventions, 1);
			document.getElementById('edInterest-al').value = FC.formatLocalFloat((obj.n * Math.abs(obj.cf)) - obj.pv, FC.moneyConventions, 2);
			document.getElementById('edTotalPI-al').value = FC.formatLocalFloat(obj.n * Math.abs(obj.cf), FC.moneyConventions, 2);
		}

	} // function calc()



	$(document).ready(function () {

		// If user has a ccy_format cookie, use its value first
		// otherwise if website set default currency use it
		// otherwise use currency determined by user's locale - previously initialized
		var currency = parseInt(document.getElementById('currency-al').value, 10);

		if (Cookies.get('ccy_format')) {
			FC.updateNumConventions(parseInt(Cookies.get('ccy_format'), 10));

		} else if (currency !== undefined && currency !== null && typeof currency === 'number' && currency !== 999) {
			FC.updateNumConventions(currency);
		}

		// If user has a date_format cookie, use its value first
		// otherwise if website set default date_mask use it
		// otherwise use date_mask determined by user's locale - previously initialized
		var date_mask = parseInt(document.getElementById('date_mask-al').value, 10);

		if (Cookies.get('date_format')) {
			FC.dateConventions = new FC.LocalDateConventions(parseInt(Cookies.get('date_format'), 10));
		} else if (date_mask !== undefined && date_mask !== null && typeof date_mask === 'number' && date_mask !== 999) {
			FC.updateDateConventions(date_mask);
		}


		//
		// initialize GUI controls & dialog / modal controls here
		//

		// main window
		priceInput = new FC.NE('edPrice-al', FC.moneyConventions, 2);

		dwnPmtInput = new FC.NE('edDwnPmt-al', FC.moneyConventions, 2);
			
		pvInput = new FC.NE('edPV-al', FC.moneyConventions, 2);

		numPmtsInput = new FC.NE('edNumPmts-al', FC.numConventions, 0);

		rateInput = new FC.NE('edRate-al', FC.rateConventions, 4);

		pmtInput = new FC.NE('edPmt-al', FC.moneyConventions, 2);

		initGUI();

		$('#btnCalc-al').click(function () {
			if (getInputs()) {
				calc();
			}
		});


		$('#btnClear-al').click(function () {
			clearGUI();  // clear and reset GUI's values
		});


		$('#btnPrint-al').click(function () {
			getInputs();
			calc();
			FC.print_calc();
		});


		$('#btnHelp-al').click(function () {
			FC.show_help('#hText-autoloan');
		});


		$('#btnSchedule-al').click(function () {
			var schedule;

			FC.summary.cashFlowType = 0; // loan
			getInputs();
			schedule = calc();
			FC.showLoanSchedule(FC.LOAN_SCHEDULE.calc(obj, schedule));
		});


		$('#btnCharts-al').click(function () {
			var schedule;

			FC.summary.cashFlowType = 0; // loan
			getInputs();
			schedule = calc();
			FC.showLoanCharts(FC.LOAN_SCHEDULE.calc(obj, schedule));
		});

		$('#CCY-al').click(function () {
			FC.init_CURRENCYDATE_Dlg();
		});

	}); // $(document).ready

}(jQuery, FC$));

