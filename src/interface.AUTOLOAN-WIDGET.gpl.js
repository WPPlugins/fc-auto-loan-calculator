
/*global alert: false, jQuery: false, GUI$: false */
/*jslint vars: true */


/** 
* @preserve Copyright 2016 Pine Grove Software, LLC
* financial-calculators.com
* pine-grove.com
* interface.AUTO-LOAN.js
*/
(function ($, GUI) {
	'use strict';

	// don't try to initialize the wrong calculator
	if (!document.getElementById('autoloan')) {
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

		document.getElementById("edPmt").value = GUI.formatLocalFloat(0.0, GUI.moneyConventions, 2);
		document.getElementById("edDwnPmtPct").value = GUI.formatLocalFloat(0.0, GUI.rateConventions, 1);
		document.getElementById("edInterest").value = GUI.formatLocalFloat(0.0, GUI.moneyConventions, 2);
		document.getElementById("edTotalPI").value = GUI.formatLocalFloat(0.0, GUI.moneyConventions, 2);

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

		document.getElementById("edPmt").value = GUI.formatLocalFloat(0.0, GUI.moneyConventions, 2);
		document.getElementById("edDwnPmtPct").value = GUI.formatLocalFloat(0.0, GUI.rateConventions, 1);
		document.getElementById("edInterest").value = GUI.formatLocalFloat(0.0, GUI.moneyConventions, 2);
		document.getElementById("edTotalPI").value = GUI.formatLocalFloat(0.0, GUI.moneyConventions, 2);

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

		selPmtMthd = document.getElementById('selPmtMthd');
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
			document.getElementById("edDwnPmtPct").value = GUI.formatLocalFloat(dwnPmtPct, GUI.rateConventions, 1);
			document.getElementById("edInterest").value = GUI.formatLocalFloat((obj.n * Math.abs(obj.cf)) - obj.pv, GUI.moneyConventions, 2);
			document.getElementById("edTotalPI").value = GUI.formatLocalFloat(obj.n * Math.abs(obj.cf), GUI.moneyConventions, 2);
		}

	} // function calc()



	/**
	* Initialize modal dialogs
	*/


	/**
	* initialize CURRENCYDATE -- currency dialog
	*/
	var init_CURRENCYDATE_Dlg = function () {
		switch (GUI.moneyConventions.ccy_format) {
		case 0:
			document.getElementById("ccyUSD").checked = true;
			break;
		case 1:
			document.getElementById("ccyUSD2").checked = true;
			break;
		case 2:
			document.getElementById("ccyGBH").checked = true;
			break;
		case 3:
			document.getElementById("ccyNone").checked = true;
			break;
		case 4:
			document.getElementById("ccyEUR1").checked = true;
			break;
		case 5:
			document.getElementById("ccyEUR2").checked = true;
			break;
		case 6:
			document.getElementById("ccyEUR3").checked = true;
			break;
		case 7:
			document.getElementById("ccyEUR4").checked = true;
			break;
		//default
		//	document.getElementById("ccyUSD").checked = true;
		//	break;
		}

		switch (GUI.dateConventions.date_format) {
		case 0:
			document.getElementById("MMDDYY").checked = true;
			break;
		case 1:
			document.getElementById("DDMMYY").checked = true;
			break;
		case 2:
			document.getElementById("YYMMDD").checked = true;
			break;
		}
		$('#CURRENCYDATE').modal();
	};

//
//	End initialize modal dialogs
//

	$(document).ready(function () {
		//
		// initialize GUI controls & dialog / modal controls here
		// attach
		//

		// here for each comment reply link of WordPress
		$('.comment-reply-link').addClass('btn btn-primary');

		// here for the submit button of the comment reply form
		$('#submit').addClass('btn btn-primary');

		// Style contact form submit button
		$('.wpcf7-submit').addClass('btn btn-primary');

		// Add thumbnail styling
		$('.wp-caption').addClass('thumbnail');

		// Now we'll add some classes for the WordPress default widgets - let's go
		// Add Bootstrap style for drop-downs
		$('.postform').addClass('form-control');

		// main window
		priceInput = new GUI.NE('edPrice', GUI.moneyConventions, 2);

		dwnPmtInput = new GUI.NE('edDwnPmt', GUI.moneyConventions, 2);
			
		pvInput = new GUI.NE('edPV', GUI.moneyConventions, 2);

		numPmtsInput = new GUI.NE('edNumPmts', GUI.numConventions, 0);

		rateInput = new GUI.NE('edRate', GUI.rateConventions, 4);

		pmtInput = new GUI.NE('edPmt', GUI.moneyConventions, 2);

		initGUI();

		$('#btnCalc').click(function () {
			if (getInputs()) {
				calc();
			}
		});


		$('#btnClear').click(function () {
			clearGUI();  // clear and reset GUI's values
		}); // '#btnClear


		$('#btnPrint').click(function () {
			//alert("print");
			getInputs();
			calc();
			GUI.print_calc();
		}); // '#btnPrint


		$('#btnHelp').click(function () {
			GUI.show_help();
		});


		$('#btnSchedule').click(function () {
			var schedule;
			GUI.summary.cashFlowType = 0; // loan
			getInputs();
			schedule = calc();
			GUI.showLoanSchedule(GUI.LOAN_SCHEDULE.calc(obj, schedule));
		});


		$('#btnCharts').click(function () {
			var schedule;
			GUI.summary.cashFlowType = 0; // loan
			getInputs();
			schedule = calc();
			GUI.showLoanCharts(GUI.LOAN_SCHEDULE.calc(obj, schedule));
		});

		$('#CCY').click(function () {
			GUI$.init_CURRENCYDATE_Dlg();
		});

	}); // $(document).ready

}(jQuery, GUI$));





