
/*global jQuery: false, GUI$: false */
/*jslint vars: true */


/** 
* @preserve Copyright 2020 Pine Grove Software, LLC
* financial-calculators.com
* pine-grove.com
* interface.AUTO-LOAN.js
*/
(function ($, GUI) {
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

		document.getElementById('edPmt-al').value = GUI.formatLocalFloat(0.0, GUI.moneyConventions, 2);
		document.getElementById('edDwnPmtPct-al').value = GUI.formatLocalFloat(0.0, GUI.rateConventions, 1);
		document.getElementById('edInterest-al').value = GUI.formatLocalFloat(0.0, GUI.moneyConventions, 2);
		document.getElementById('edTotalPI-al').value = GUI.formatLocalFloat(0.0, GUI.moneyConventions, 2);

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

		document.getElementById('edPmt-al').value = GUI.formatLocalFloat(0.0, GUI.moneyConventions, 2);
		document.getElementById('edDwnPmtPct-al').value = GUI.formatLocalFloat(0.0, GUI.rateConventions, 1);
		document.getElementById('edInterest-al').value = GUI.formatLocalFloat(0.0, GUI.moneyConventions, 2);
		document.getElementById('edTotalPI-al').value = GUI.formatLocalFloat(0.0, GUI.moneyConventions, 2);

	}

	/**
	* getInputs() -- get user inputs and initialize obj equation interface object
	*/
	function getInputs() {
		var pr, dwnPmt, selPmtMthd, nunknowns = 0;

		obj = new GUI.fin_params();

		pr = priceInput.getUSNumber();

		dwnPmt = dwnPmtInput.getUSNumber();

		obj.pv = pvInput.getUSNumber();


		// can we calculate the amount of the loan? Validate inputs
		if (pr !== 0 && dwnPmt !== 0 && obj.pv !== 0) {
			// Are the inputs valid? They may have already been calculated
			if (Math.abs((pr - dwnPmt) - obj.pv) > 0.01) {
				alert('One of the following: "Price", "Down Payment" or "Loan Amount" must be "0".\n\nYou may use our general purpose loan calculator if you don\'t want to consider purchase price.');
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
			alert('Only one of the following: "Price", "Down Payment" or "Loan Amount" can be "0".\n\nYou may use our general purpose loan calculator if you don\'t want to consider purchase price.');
			return false;
		}

		if (obj.pv === 0) {
			obj.pv = GUI.roundMoney(pr - dwnPmt);
			pvInput.setValue(obj.pv);
		}

		if (dwnPmt === 0) {
			dwnPmt = GUI.roundMoney(pr - obj.pv);
			dwnPmtInput.setValue(dwnPmt);
		}

		if (pr === 0) {
			pr = GUI.roundMoney(obj.pv + dwnPmt);
			priceInput.setValue(pr);
		}

		dwnPmtPct = GUI.roundMoney((1 - (obj.pv / pr)) * 100, 1);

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
			alert('There are too many unknown values.');
			return null;
		}

		obj.cf = GUI.roundMoney(GUI.CF.calc(obj));
		if (obj.cf !== Infinity) {
			//pmtInput.setValue(Math.abs(obj.cf));
			pmtInput.setValue(-obj.cf);
		} else {
			obj.cf = 0;
		}

		if (obj.cf !== 0) {
			// these are approximate values - could calculate a complete schedule and pickup running totals after rounding
			document.getElementById('edDwnPmtPct-al').value = GUI.formatLocalFloat(dwnPmtPct, GUI.rateConventions, 1);
			document.getElementById('edInterest-al').value = GUI.formatLocalFloat((obj.n * Math.abs(obj.cf)) - obj.pv, GUI.moneyConventions, 2);
			document.getElementById('edTotalPI-al').value = GUI.formatLocalFloat(obj.n * Math.abs(obj.cf), GUI.moneyConventions, 2);
		}

	} // function calc()



	$(document).ready(function () {

		// If user has a ccy_format cookie, use its value first
		// otherwise if website set default currency use it
		// otherwise use currency determined by user's locale - previously initialized
		var currency = parseInt(document.getElementById('currency-al').value, 10);
		if (Cookies.get('ccy_format')) {
			GUI.updateNumConventions(parseInt(Cookies.get('ccy_format'), 10));
			// GUI.moneyConventions = new GUI.LocalConventions(parseInt(Cookies.get('ccy_format'), 10));
			// // clones moneyConventions and sets ccy_r = '%'
			// GUI.rateConventions = GUI.moneyConventions.rateConvention(); // clones currency conventions with'%' symbol
			// GUI.numConventions = GUI.moneyConventions.numConvention(); // clones currency conventions without currency
		} else if (currency !== undefined && currency !== null && typeof currency === 'number' && currency !== 999) {
			GUI.updateNumConventions(currency);
		}

		// If user has a date_format cookie, use its value first
		// otherwise if website set default date_mask use it
		// otherwise use date_mask determined by user's locale - previously initialized
		var date_mask = parseInt(document.getElementById('date_mask-al').value, 10);
		if (Cookies.get('date_format')) {
			GUI.dateConventions = new GUI.LocalDateConventions(parseInt(Cookies.get('date_format'), 10));
		} else if (date_mask !== undefined && date_mask !== null && typeof date_mask === 'number' && date_mask !== 999) {
			GUI.updateDateConventions(date_mask);
		}


		//
		// initialize GUI controls & dialog / modal controls here
		// attach
		//

		// only required on the financial-calculators.com site
		// here for each comment reply link of WordPress
		// $('.comment-reply-link').addClass('btn btn-primary');

		// here for the submit button of the comment reply form
		// $('#submit').addClass('btn btn-primary');

		// Style contact form submit button
		// $('.wpcf7-submit').addClass('btn btn-primary');

		// Add thumbnail styling
		// $('.wp-caption').addClass('thumbnail');

		// Now we'll add some classes for the WordPress default widgets - let's go
		// Add Bootstrap style for drop-downs
		// $('.postform').addClass('form-control');
		// end: only required on the financial-calculators.com site

		// main window
		priceInput = new GUI.NE('edPrice-al', GUI.moneyConventions, 2);

		dwnPmtInput = new GUI.NE('edDwnPmt-al', GUI.moneyConventions, 2);
			
		pvInput = new GUI.NE('edPV-al', GUI.moneyConventions, 2);

		numPmtsInput = new GUI.NE('edNumPmts-al', GUI.numConventions, 0);

		rateInput = new GUI.NE('edRate-al', GUI.rateConventions, 4);

		pmtInput = new GUI.NE('edPmt-al', GUI.moneyConventions, 2);

		initGUI();

		$('#btnCalc-al').click(function () {
			if (getInputs()) {
				calc();
			}
		});


		$('#btnClear-al').click(function () {
			clearGUI();  // clear and reset GUI's values
		}); // '#btnClear


		$('#btnPrint-al').click(function () {
			//alert("print");
			getInputs();
			calc();
			GUI.print_calc();
		}); // '#btnPrint


		$('#btnHelp-al').click(function () {
			GUI.show_help('#hText-autoloan');
		});


		$('#btnSchedule-al').click(function () {
			var schedule;
			GUI.summary.cashFlowType = 0; // loan
			getInputs();
			schedule = calc();
			GUI.showLoanSchedule(GUI.LOAN_SCHEDULE.calc(obj, schedule));
		});


		$('#btnCharts-al').click(function () {
			var schedule;
			GUI.summary.cashFlowType = 0; // loan
			getInputs();
			schedule = calc();
			GUI.showLoanCharts(GUI.LOAN_SCHEDULE.calc(obj, schedule));
		});

		$('#CCY-al').click(function () {
			GUI$.init_CURRENCYDATE_Dlg();
		});

	}); // $(document).ready

}(jQuery, GUI$));





