var fcAutoLoanEditor=function(t){"use strict";
/**
	 * @preserve Copyright 2016-2026 Pine Grove Software, LLC
	 * AccurateCalculators.com
	 * License: GPL2
	 * locales.gpl.js
	 */
/**
	 * @preserve Copyright 2016-2026 Pine Grove Software, LLC
	 * AccurateCalculators.com
	 * License: GPL2
	 * globals.v2.gpl.js
	 */
/**
	 * @preserve Copyright 2016-2026 Pine Grove Software, LLC
	 * AccurateCalculators.com
	 * License: GPL2
	 * utils.gpl.js
	 */
/**
	 * @preserve Copyright 2016-2026 Pine Grove Software, LLC
	 * AccurateCalculators.com
	 * License: GPL2
	 * editorNumeric.gpl.js
	 */
/**
	 * @preserve Copyright 2016-2026 Pine Grove Software, LLC
	 * AccurateCalculators.com
	 * License: GPL2
	 * interface.AUTO-LOAN.gpl.js
	 */const{createElement:c,useEffect:e,useRef:a,useState:o}=wp.element,{InspectorControls:n,useBlockProps:r}=wp.blockEditor,{PanelBody:i,TextControl:s,SelectControl:_,ToggleControl:l,Button:u,Notice:m,Spinner:y}=wp.components,{__:d}=wp.i18n,p="accurate-calculators/auto-loan",f=window.fcAutoLoanBlock,E=d("Reset","fc-auto-loan-calculator"),N=d("Calculator preview","fc-auto-loan-calculator"),h=d("The calculator preview could not be loaded.","fc-auto-loan-calculator"),P=d("Retry","fc-auto-loan-calculator"),C=d("Use only one auto loan calculator per page. Another block or shortcode was found.","fc-auto-loan-calculator"),D=d("Leave one of price, down payment, or loan amount at zero for the calculator to determine it, or supply consistent values.","fc-auto-loan-calculator"),Y=d("Automatic","fc-auto-loan-calculator"),v={
/* translators: */
size:d("Layout","fc-auto-loan-calculator"),
/* translators: */
price:d("Default price","fc-auto-loan-calculator"),
/* translators: */
dwn_pmt:d("Default down payment","fc-auto-loan-calculator"),
/* translators: */
loan_amt:d("Default loan amount","fc-auto-loan-calculator"),
/* translators: */
n_months:d("Default number of months","fc-auto-loan-calculator"),
/* translators: */
rate:d("Default interest rate","fc-auto-loan-calculator"),
/* translators: */
custom_style:d("Load custom style sheet?","fc-auto-loan-calculator"),
/* translators: */
add_link:d("Link to","fc-auto-loan-calculator"),
/* translators: */
brand_name:d("Add Your Brand Name","fc-auto-loan-calculator"),
/* translators: */
hide_resize:d("Hide the resize buttons?","fc-auto-loan-calculator"),
/* translators: */
hide_intl_conventions:d("Hide international conventions?","fc-auto-loan-calculator"),
/* translators: */
hide_payment_method:d("Hide the Payment Method?","fc-auto-loan-calculator"),
/* translators: */
currency:d("Set a default currency?","fc-auto-loan-calculator"),
/* translators: */
date_mask:d("Default Date Format","fc-auto-loan-calculator"),
/* translators: */
theme_base_font_size:d("op_theme_base_font_size","fc-auto-loan-calculator"),
/* translators: */
theme_primary_color:d("op_theme_primary_color","fc-auto-loan-calculator"),
/* translators: */
theme_primary_color_hover:d("op_theme_primary_color_hover","fc-auto-loan-calculator"),
/* translators: */
theme_primary_color_light:d("op_theme_primary_color_light","fc-auto-loan-calculator"),
/* translators: */
theme_primary_color_text:d("op_theme_primary_color_text","fc-auto-loan-calculator"),
/* translators: */
theme_primary_color_text_inverse:d("op_theme_primary_color_text_inverse","fc-auto-loan-calculator"),
/* translators: */
theme_background_muted:d("op_theme_background_muted","fc-auto-loan-calculator"),
/* translators: */
theme_background_color_disabled:d("op_theme_background_color_disabled","fc-auto-loan-calculator"),
/* translators: */
theme_background_calculator_color:d("op_theme_background_calculator_color","fc-auto-loan-calculator"),
/* translators: */
theme_background_modal_color:d("op_theme_background_modal_color","fc-auto-loan-calculator"),
/* translators: */
theme_border_color:d("op_theme_border_color","fc-auto-loan-calculator"),
/* translators: */
theme_text_color:d("op_theme_text_color","fc-auto-loan-calculator"),
/* translators: */
theme_tooltip_text_color:d("op_theme_tooltip_text_color","fc-auto-loan-calculator"),
/* translators: */
theme_shadow_color:d("op_theme_shadow_color","fc-auto-loan-calculator"),
/* translators: */
theme_primary_font_family_stack:d("op_theme_primary_font_family_stack","fc-auto-loan-calculator"),
/* translators: */
theme_mono_font_family_stack:d("op_theme_mono_font_family_stack","fc-auto-loan-calculator"),
/* translators: */
calculator_min_width_tiny:d("op_calculator_min_width_tiny","fc-auto-loan-calculator"),
/* translators: */
calculator_max_width_tiny:d("op_calculator_max_width_tiny","fc-auto-loan-calculator"),
/* translators: */
calculator_min_width_small:d("op_calculator_min_width_small","fc-auto-loan-calculator"),
/* translators: */
calculator_max_width_small:d("op_calculator_max_width_small","fc-auto-loan-calculator"),
/* translators: */
calculator_min_width_medium:d("op_calculator_min_width_medium","fc-auto-loan-calculator"),
/* translators: */
calculator_max_width_medium:d("op_calculator_max_width_medium","fc-auto-loan-calculator"),
/* translators: */
calculator_min_width_large:d("op_calculator_min_width_large","fc-auto-loan-calculator"),
/* translators: */
calculator_max_width_large:d("op_calculator_max_width_large","fc-auto-loan-calculator")};function S(t,c,e=new Set){let a=0;for(const o of t||[]){if(o.name===p&&(a+=1),["core/shortcode","core/freeform","core/html"].includes(o.name)){a+=((o.attributes?.text||o.attributes?.content||"").match(/(^|[^\[])\[fcautoloanplugin(?=[\s\]/])/gi)||[]).length}if(a+=S(o.innerBlocks,c,e),"core/block"===o.name&&o.attributes?.ref&&!e.has(o.attributes.ref)){const t=new Set(e),n=c(o.attributes.ref);t.add(o.attributes.ref),n?.content?.raw&&(a+=S(wp.blocks.parse(n.content.raw),c,t))}}return a}function R({attributes:t}){const[n,r]=o(""),[i,s]=o("loading"),[_,l]=o(0),[d,p]=o(0),f=a(null),E=a(null),C=a(0),D=JSON.stringify(t);return e(()=>()=>E.current?.disconnect(),[]),e(()=>{C.current+=1;const t=C.current;let c=!0;const e=setTimeout(()=>{s("loading"),wp.apiFetch({path:"/fc-auto-loan/v1/preview",method:"POST",data:{attributes:JSON.parse(D)}}).then(e=>{c&&C.current===t&&"string"==typeof e.html?(r(e.html),s("ready")):c&&C.current===t&&s("error")}).catch(()=>{c&&C.current===t&&s("error")})},350);return()=>{c=!1,clearTimeout(e)}},[D,_]),c("div",{className:"fc-autoloan-editor-surface","aria-busy":"loading"===i},"loading"===i&&!n&&c(y),"error"===i&&c(m,{status:"warning",isDismissible:!1},h,c(u,{variant:"secondary",onClick:()=>l(_+1)},P)),n&&c("iframe",{key:_,ref:f,onLoad:()=>{E.current?.disconnect();const t=f.current,c=t?.contentDocument;if(!c?.body)return;const e=()=>{if(f.current===t&&t.contentDocument===c)try{p(Math.ceil(c.body.getBoundingClientRect().height))}catch{s("error")}};try{!function(t){if(!t.getElementById("autoloan-plugin"))return;const c=t.querySelector('meta[name="fc-autoloan-currency"]').content,e=t.querySelector('meta[name="fc-autoloan-date-mask"]').content,a=((t,c)=>{const e="ccy_format",a="date_format";class o{static moneyConventions=null;static rateConventions=null;static numConventions=null;static dateConventions=null;static sortConventions=null;static CCY_FORMATS={USD1:0,USD2:1,GBH:2,NON:3,EUR1:4,EUR2:5,EUR3:6,EUR4:7,RND:8,NOK:9,NGN:10,THB:11,DEFAULT:12,AFZA:62,ENZA:62,AZAZ:84,ENAZ:84,BEBY:54,ENBY:54,BGBG:27,ENBG:27,CSCZ:15,ENCZ:15,DADK:30,DA:30,ENDK:30,DEAT:43,ENAT:43,DECH:103,ENCH:103,DEDE:34,DE:34,ENDE:34,DELI:103,ENLI:103,DELU:34,ENLU:34,DVMV:99,ELGR:33,EL:33,ENGR:33,ENAE:87,ARAE:87,ENAU:49,ENBH:89,ARBH:89,ENBZ:53,ENCA:50,ENDZ:90,ARDZ:90,ENEG:70,AREG:70,ENGB:71,ENIE:80,ENIQ:92,ARIQ:92,ENJM:57,ENJO:93,ARJO:93,ENKW:95,ARKW:95,ENLB:70,ARLB:70,ENLY:96,ARLY:96,ENMA:97,ARMA:97,ENNZ:49,ENOM:86,AROM:86,ENPH:82,ENQA:85,ARQA:85,ENSA:85,AR:85,ARSA:85,ENSY:69,ARSY:69,ENTN:100,ARTN:100,ENTT:66,ENUS:48,EN:48,ENYE:85,ARYE:85,ENZW:101,ESAR:36,ENAR:36,ESBO:38,ENBO:38,ESCL:35,ENCL:35,ESCO:36,ENCO:36,ESCR:26,ENCR:26,ESDO:63,ENDO:63,ESEC:36,ENEC:36,ESES:33,ES:33,ENES:33,ESGT:61,ENGT:61,ESHN:58,ENHN:58,ESMX:49,ENMX:49,ESNI:55,ENNI:55,ESPA:52,ENPA:52,ESPE:65,ENPE:65,ESPR:48,ENPR:48,ESPY:39,ENPY:39,ESSV:49,ENSV:49,ESUY:37,ENUY:37,ESVE:46,ENVE:46,ETEE:20,ENEE:20,FAIR:85,FA:85,ENIR:85,FIFI:20,FI:20,ENFI:20,FOFO:68,FO:68,ENFO:68,FRBE:18,ENBE:18,FRCA:13,FRCH:47,FRFR:18,FR:18,ENFR:18,FRLU:33,FRMC:18,ENMC:18,HEIL:78,ENIL:78,HIIN:83,HI:83,ENIN:83,HRHR:29,ENHR:29,HUHU:14,HU:14,ENHU:14,HYAM:88,IDID:41,ENID:41,ISIS:67,IS:67,ENIS:67,ITCH:102,ITIT:33,IT:33,ENIT:33,JAJP:72,JA:72,ENJP:72,KAGE:91,ENGE:91,KKKZ:74,ENKZ:74,KOKR:77,KO:77,ENKR:77,KYKG:74,KY:74,ENKG:74,LTLT:19,ENLT:19,LVLV:21,ENLV:21,MNMN:81,ENMN:81,MSBN:49,ENBN:49,MSMY:64,ENMY:64,MTMT:79,NBNO:25,NB:25,ENNO:25,NLBE:42,NLNL:44,ENNL:44,NNNO:68,NN:68,PLPL:17,PL:17,ENPL:17,PTBR:40,ENBR:40,PTPT:18,PT:18,ENPT:18,RORO:31,RO:31,ENRO:31,RURU:23,RU:23,ENRU:23,SKSK:20,ENSK:20,SLSI:34,ENSI:34,SQAL:59,SRBA:28,SR:28,ENBA:28,SVSE:16,SV:16,ENSE:16,SWKE:94,SW:94,ENKE:94,THTH:75,TH:75,ENTH:75,TRTR:45,TR:45,ENTR:45,UKUA:22,UK:22,ENUA:22,URPK:76,UR:76,ENPK:76,UZUZ:74,ENUZ:74,VIVN:32,ENVN:32,ZHCN:73,ZH:73,ENCN:73,ZHHK:56,ENHK:56,ZHMO:98,ENMO:98,ZHSG:51,ENSG:51,ZHTW:60,ENTW:60,ENNG:104};static DEFAULT={sep:",",dPnt:".",ccy:"$",ccy_r:""};static CCY_CONVENTIONS=[{ccy_format:0,sep:",",dPnt:".",ccy:"$",ccy_r:"",precision:2,enum_date:0},{ccy_format:1,sep:".",dPnt:",",ccy:"$",ccy_r:"",precision:2,enum_date:0},{ccy_format:2,sep:",",dPnt:".",ccy:"£",ccy_r:"",precision:2,enum_date:1},{ccy_format:3,sep:",",dPnt:".",ccy:"",ccy_r:"",precision:2,enum_date:2},{ccy_format:4,sep:",",dPnt:".",ccy:"€",ccy_r:"",precision:2,enum_date:2},{ccy_format:5,sep:".",dPnt:",",ccy:"€",ccy_r:"",precision:2,enum_date:2},{ccy_format:6,sep:" ",dPnt:",",ccy:"",ccy_r:"€",precision:2,enum_date:2},{ccy_format:7,sep:".",dPnt:",",ccy:"",ccy_r:"€",precision:2,enum_date:2},{ccy_format:8,sep:" ",dPnt:".",ccy:"R",ccy_r:"",precision:2,enum_date:2},{ccy_format:9,sep:" ",dPnt:",",ccy:"kr",ccy_r:"",precision:2,enum_date:2},{ccy_format:10,sep:",",dPnt:".",ccy:"₦",ccy_r:"",precision:2,enum_date:2},{ccy_format:11,sep:",",dPnt:".",ccy:"฿",ccy_r:"",precision:2,enum_date:2},{ccy_format:12,dPnt:".",sep:",",ccy:"$",ccy_r:"",precision:2,enum_date:0},{ccy_format:13,dPnt:",",sep:" ",ccy:"",ccy_r:"$",precision:2,enum_date:2},{ccy_format:14,dPnt:",",sep:" ",ccy:"",ccy_r:"Ft",precision:2,enum_date:5},{ccy_format:15,dPnt:",",sep:" ",ccy:"",ccy_r:"Kč",precision:2,enum_date:3},{ccy_format:16,dPnt:",",sep:" ",ccy:"",ccy_r:"kr",precision:2,enum_date:2},{ccy_format:17,dPnt:",",sep:" ",ccy:"",ccy_r:"zł",precision:2,enum_date:3},{ccy_format:18,dPnt:",",sep:" ",ccy:"",ccy_r:"€",precision:2,enum_date:1},{ccy_format:19,dPnt:",",sep:" ",ccy:"",ccy_r:"€",precision:2,enum_date:2},{ccy_format:20,dPnt:",",sep:" ",ccy:"",ccy_r:"€",precision:2,enum_date:3},{ccy_format:21,dPnt:",",sep:" ",ccy:"",ccy_r:"€",precision:2,enum_date:5},{ccy_format:22,dPnt:",",sep:" ",ccy:"",ccy_r:"₴",precision:2,enum_date:3},{ccy_format:23,dPnt:",",sep:" ",ccy:"",ccy_r:"₽",precision:2,enum_date:3},{ccy_format:24,dPnt:",",sep:" ",ccy:"R",ccy_r:"",precision:2,enum_date:6},{ccy_format:25,dPnt:",",sep:" ",ccy:"kr",ccy_r:"",precision:2,enum_date:3},{ccy_format:26,dPnt:",",sep:" ",ccy:"₡",ccy_r:"",precision:2,enum_date:1},{ccy_format:27,dPnt:",",sep:"",ccy:"",ccy_r:"лв",precision:2,enum_date:3},{ccy_format:28,dPnt:",",sep:".",ccy:"",ccy_r:"KM",precision:2,enum_date:3},{ccy_format:29,dPnt:",",sep:".",ccy:"",ccy_r:"kn",precision:2,enum_date:3},{ccy_format:30,dPnt:",",sep:".",ccy:"",ccy_r:"kr",precision:2,enum_date:3},{ccy_format:31,dPnt:",",sep:".",ccy:"",ccy_r:"lei",precision:2,enum_date:3},{ccy_format:32,dPnt:",",sep:".",ccy:"",ccy_r:"₫",precision:0,enum_date:1},{ccy_format:33,dPnt:",",sep:".",ccy:"",ccy_r:"€",precision:2,enum_date:1},{ccy_format:34,dPnt:",",sep:".",ccy:"",ccy_r:"€",precision:2,enum_date:3},{ccy_format:35,dPnt:",",sep:".",ccy:"$",ccy_r:"",precision:0,enum_date:4},{ccy_format:36,dPnt:",",sep:".",ccy:"$",ccy_r:"",precision:2,enum_date:1},{ccy_format:37,dPnt:",",sep:".",ccy:"$U",ccy_r:"",precision:2,enum_date:1},{ccy_format:38,dPnt:",",sep:".",ccy:"$b",ccy_r:"",precision:2,enum_date:1},{ccy_format:39,dPnt:",",sep:".",ccy:"Gs",ccy_r:"",precision:0,enum_date:1},{ccy_format:40,dPnt:",",sep:".",ccy:"R$",ccy_r:"",precision:2,enum_date:1},{ccy_format:41,dPnt:",",sep:".",ccy:"Rp",ccy_r:"",precision:2,enum_date:1},{ccy_format:42,dPnt:",",sep:".",ccy:"€",ccy_r:"",precision:2,enum_date:1},{ccy_format:43,dPnt:",",sep:".",ccy:"€",ccy_r:"",precision:2,enum_date:3},{ccy_format:44,dPnt:",",sep:".",ccy:"€",ccy_r:"",precision:2,enum_date:4},{ccy_format:45,dPnt:",",sep:".",ccy:"₺",ccy_r:"",precision:2,enum_date:3},{ccy_format:46,dPnt:",",sep:".",ccy:"VES",ccy_r:"",precision:2,enum_date:1},{ccy_format:47,dPnt:".",sep:" ",ccy:"",ccy_r:"CHF",precision:2,enum_date:3},{ccy_format:48,dPnt:".",sep:",",ccy:"$",ccy_r:"",precision:2,enum_date:0},{ccy_format:49,dPnt:".",sep:",",ccy:"$",ccy_r:"",precision:2,enum_date:1},{ccy_format:50,dPnt:".",sep:",",ccy:"$",ccy_r:"",precision:2,enum_date:2},{ccy_format:51,dPnt:".",sep:",",ccy:"$",ccy_r:"",precision:2,enum_date:6},{ccy_format:52,dPnt:".",sep:",",ccy:"B/.",ccy_r:"",precision:2,enum_date:0},{ccy_format:53,dPnt:".",sep:",",ccy:"BZ$",ccy_r:"",precision:2,enum_date:1},{ccy_format:54,dPnt:".",sep:",",ccy:"Br",ccy_r:"",precision:2,enum_date:0},{ccy_format:55,dPnt:".",sep:",",ccy:"C$",ccy_r:"",precision:2,enum_date:1},{ccy_format:56,dPnt:".",sep:",",ccy:"HK$",ccy_r:"",precision:2,enum_date:1},{ccy_format:57,dPnt:".",sep:",",ccy:"J$",ccy_r:"",precision:2,enum_date:1},{ccy_format:58,dPnt:".",sep:",",ccy:"L",ccy_r:"",precision:2,enum_date:1},{ccy_format:59,dPnt:".",sep:",",ccy:"Lek",ccy_r:"",precision:2,enum_date:0},{ccy_format:60,dPnt:".",sep:",",ccy:"NT$",ccy_r:"",precision:2,enum_date:6},{ccy_format:61,dPnt:".",sep:",",ccy:"Q",ccy_r:"",precision:2,enum_date:1},{ccy_format:62,dPnt:".",sep:",",ccy:"R",ccy_r:"",precision:2,enum_date:0},{ccy_format:63,dPnt:".",sep:",",ccy:"RD$",ccy_r:"",precision:2,enum_date:1},{ccy_format:64,dPnt:".",sep:",",ccy:"RM",ccy_r:"",precision:2,enum_date:1},{ccy_format:65,dPnt:".",sep:",",ccy:"S/.",ccy_r:"",precision:2,enum_date:1},{ccy_format:66,dPnt:".",sep:",",ccy:"TT$",ccy_r:"",precision:2,enum_date:1},{ccy_format:67,dPnt:".",sep:",",ccy:"kr",ccy_r:"",precision:0,enum_date:0},{ccy_format:68,dPnt:".",sep:",",ccy:"kr",ccy_r:"",precision:2,enum_date:0},{ccy_format:69,dPnt:".",sep:",",ccy:"£",ccy_r:"",precision:0,enum_date:0},{ccy_format:70,dPnt:".",sep:",",ccy:"£",ccy_r:"",precision:2,enum_date:0},{ccy_format:71,dPnt:".",sep:",",ccy:"£",ccy_r:"",precision:2,enum_date:1},{ccy_format:72,dPnt:".",sep:",",ccy:"¥",ccy_r:"",precision:0,enum_date:6},{ccy_format:73,dPnt:".",sep:",",ccy:"¥",ccy_r:"",precision:2,enum_date:6},{ccy_format:74,dPnt:".",sep:",",ccy:"лв",ccy_r:"",precision:2,enum_date:0},{ccy_format:75,dPnt:".",sep:",",ccy:"฿",ccy_r:"",precision:2,enum_date:1},{ccy_format:76,dPnt:".",sep:",",ccy:"₨",ccy_r:"",precision:2,enum_date:0},{ccy_format:77,dPnt:".",sep:",",ccy:"₩",ccy_r:"",precision:0,enum_date:5},{ccy_format:78,dPnt:".",sep:",",ccy:"₪",ccy_r:"",precision:2,enum_date:3},{ccy_format:79,dPnt:".",sep:",",ccy:"€",ccy_r:"",precision:2,enum_date:0},{ccy_format:80,dPnt:".",sep:",",ccy:"€",ccy_r:"",precision:2,enum_date:1},{ccy_format:81,dPnt:".",sep:",",ccy:"₮",ccy_r:"",precision:2,enum_date:0},{ccy_format:82,dPnt:".",sep:",",ccy:"₱",ccy_r:"",precision:2,enum_date:1},{ccy_format:83,dPnt:".",sep:",",ccy:"₹",ccy_r:"",precision:2,enum_date:1},{ccy_format:84,dPnt:".",sep:",",ccy:"₼",ccy_r:"",precision:2,enum_date:0},{ccy_format:85,dPnt:".",sep:",",ccy:"﷼",ccy_r:"",precision:2,enum_date:0},{ccy_format:86,dPnt:".",sep:",",ccy:"﷼",ccy_r:"",precision:3,enum_date:0},{ccy_format:87,dPnt:".",sep:",",ccy:"AED",ccy_r:"",precision:2,enum_date:0},{ccy_format:88,dPnt:".",sep:",",ccy:"AMD",ccy_r:"",precision:2,enum_date:0},{ccy_format:89,dPnt:".",sep:",",ccy:"BHD",ccy_r:"",precision:3,enum_date:0},{ccy_format:90,dPnt:".",sep:",",ccy:"DZD",ccy_r:"",precision:2,enum_date:0},{ccy_format:91,dPnt:".",sep:",",ccy:"GEL",ccy_r:"",precision:2,enum_date:0},{ccy_format:92,dPnt:".",sep:",",ccy:"IQD",ccy_r:"",precision:3,enum_date:0},{ccy_format:93,dPnt:".",sep:",",ccy:"JOD",ccy_r:"",precision:3,enum_date:0},{ccy_format:94,dPnt:".",sep:",",ccy:"KES",ccy_r:"",precision:2,enum_date:1},{ccy_format:95,dPnt:".",sep:",",ccy:"KWD",ccy_r:"",precision:3,enum_date:0},{ccy_format:96,dPnt:".",sep:",",ccy:"LYD",ccy_r:"",precision:3,enum_date:0},{ccy_format:97,dPnt:".",sep:",",ccy:"MAD",ccy_r:"",precision:2,enum_date:0},{ccy_format:98,dPnt:".",sep:",",ccy:"MOP",ccy_r:"",precision:2,enum_date:6},{ccy_format:99,dPnt:".",sep:",",ccy:"MVR",ccy_r:"",precision:2,enum_date:0},{ccy_format:100,dPnt:".",sep:",",ccy:"TND",ccy_r:"",precision:3,enum_date:0},{ccy_format:101,dPnt:".",sep:",",ccy:"ZWL",ccy_r:"",precision:2,enum_date:1},{ccy_format:102,dPnt:".",sep:"’",ccy:"CHF",ccy_r:"",precision:2,enum_date:1},{ccy_format:103,dPnt:".",sep:"’",ccy:"CHF",ccy_r:"",precision:2,enum_date:3},{ccy_format:104,dPnt:".",sep:",",ccy:"₦",ccy_r:"",precision:2,enum_date:3}];static DATE_FORMATS={MDY:0,DMY:1,YMD:2,DMY2:3,DMY3:4,YMD2:5,YMD3:6};static DATE_FORMAT_STRS=["MM/DD/YYYY","DD/MM/YYYY","YYYY-MM-DD","DD.MM.YYYY","DD-MM-YYYY","YYYY.MM.DD","YYYY/MM/DD"];static DATE_CONVENTIONS=[{date_format:0,date_mask:"MM/DD/YYYY",date_sep:"/",sep_pos1:2,sep_pos2:5},{date_format:1,date_mask:"DD/MM/YYYY",date_sep:"/",sep_pos1:2,sep_pos2:5},{date_format:2,date_mask:"YYYY-MM-DD",date_sep:"-",sep_pos1:4,sep_pos2:7},{date_format:3,date_mask:"DD.MM.YYYY",date_sep:".",sep_pos1:2,sep_pos2:5},{date_format:4,date_mask:"DD-MM-YYYY",date_sep:"-",sep_pos1:2,sep_pos2:5},{date_format:5,date_mask:"YYYY.MM.DD",date_sep:".",sep_pos1:4,sep_pos2:7},{date_format:6,date_mask:"YYYY/MM/DD",date_sep:"/",sep_pos1:4,sep_pos2:7}];static getCcyConventions(){let t,c,e=(new Intl.NumberFormat).resolvedOptions();return e.locale&&(t=e.locale.replace("-",""),t=t.toUpperCase(),c=this.CCY_FORMATS[t],void 0!==c&&void 0!==this.CCY_CONVENTIONS[c]||(c=null)),c}static getDateConventions(){let t,c;return t=this.getCcyConventions(),c=null!==t?this.CCY_CONVENTIONS[t].enum_date:null,c}static setRateConventions(t){this.rateConventions={...this.CCY_CONVENTIONS[t]},this.rateConventions.ccy="",this.rateConventions.ccy_r="%",this.rateConventions.precision=4}static setNumConventions(t){this.numConventions={...this.CCY_CONVENTIONS[t]},this.numConventions.ccy="",this.numConventions.ccy_r="",this.numConventions.precision=this.moneyConventions.precision}static resetCcyConventions(t){t!==this.moneyConventions.ccy_format&&void 0!==this.CCY_CONVENTIONS[t]&&(this.moneyConventions=this.CCY_CONVENTIONS[t],this.setRateConventions(t),this.setNumConventions(t),c.setItem(e,parseInt(t,10)))}static resetDateConventions(t){t!==this.dateConventions.date_format&&void 0!==this.DATE_CONVENTIONS[t]&&(this.dateConventions=this.DATE_CONVENTIONS[t],c.setItem(a,parseInt(t,10)))}static initLocale(){let o,n,r=c.getItem(e);r||(r=t.getElementById("ac-currency").value),o=r&&"999"!==r?parseInt(r,10):this.getCcyConventions(),isNaN(o)||void 0===this.CCY_CONVENTIONS[o]?this.moneyConventions=this.CCY_CONVENTIONS[this.CCY_FORMATS.ENUA]:this.moneyConventions=this.CCY_CONVENTIONS[o],this.setRateConventions(this.moneyConventions.ccy_format),this.setNumConventions(this.moneyConventions.ccy_format);let i=c.getItem(a);i||(i=t.getElementById("ac-date_mask").value),n=i&&"999"!==i?parseInt(i,10):this.getDateConventions(),isNaN(n)||void 0===this.DATE_CONVENTIONS[n]?this.dateConventions=this.DATE_CONVENTIONS[this.DATE_FORMATS.MDY]:this.dateConventions=this.DATE_CONVENTIONS[n],this.sortConventions=this.DATE_CONVENTIONS[this.DATE_FORMATS.YMD]}}return o.initLocale(),o})({getElementById:t=>({value:"ac-currency"===t?c:e})},{getItem:()=>null});class o{static INDIAN_RUPEE="₹";static PMT_METHOD={ARREARS:0,ADVANCE:1}}class n{static formatNumericValue(t,c=a.numConventions.sep,e=a.numConventions.dPnt,o=a.numConventions.precision,n=!1){if(!(t="number"==typeof t&&"."!==e?(t=String(t)).replace(".",e):String(t))||"-"===t)return t;const r=t.startsWith("-");t=r?t.substring(1):t;let[i,s=""]=t.split(e);i=i.replace(/\D/g,""),s=s.replace(/\D/g,""),i=i.replace(/^0+(?=\d)/,"")||"0";let _=n?i.replace(/(\d+?)(?=(\d\d)+(\d)(?!\d))/g,`$1${c}`):i.replace(/\B(?=(\d{3})+(?!\d))/g,c);s=s.padEnd(o,"0").substring(0,o);let l=_+(s?e+s:"");return r&&(l="-"+l),l}static formatNumericValueWithSym(t,c=a.moneyConventions,e=a.moneyConventions.precision,n=a.moneyConventions.ccy===o.INDIAN_RUPEE){return t!==o.UNKNOWN_STR&&t!==o.SEE_SCHEDULE_STR?c.ccy+this.formatNumericValue(t,c.sep,c.dPnt,e,n)+c.ccy_r:t}}class r{constructor(c,e,o,n=!1){let r;this.isValid=!1,this.element=t.getElementById(c),null!==this.element&&(this.id=c,r=e&&null!==e?e:a.moneyConventions,this.ccy_format=r.ccy_format,this.precision=void 0!==o?o:r.precision,this.sep=r.sep,this.dPnt=r.dPnt,this.ccy=r.ccy,this.ccy_r=r.ccy_r,this.PCT="%",this.handlers||(this.handlers={}),this.isTableEditor=n,this.isValid=!0,this.isNumEditor=!1,this.isRateEditor=!1,this.init())}setValue(t){return t=n.formatNumericValue(t,this.sep,this.dPnt,this.precision,this.ccy===o.INDIAN_RUPEE),this.element.value=(this.ccy+t+this.ccy_r).trim(),this.element.value}init(){}}class i{static createNumericEditors(){this.priceInput=new r("edPrice-al",a.moneyConventions,a.moneyConventions.precision),this.dwnPmtInput=new r("edDwnPmt-al",a.moneyConventions,a.moneyConventions.precision),this.pvInput=new r("edPV-al",a.moneyConventions,a.moneyConventions.precision),this.numPmtsInput=new r("edNumPmts-al",a.numConventions,0),this.numPmtsInput.isNumEditor=!0,this.rateInput=new r("edRate-al",a.rateConventions,a.rateConventions.precision),this.rateInput.isRateEditor=!0}static initInputs(){this.priceInput.setValue(parseFloat(t.getElementById("edPrice-al").value)||0),this.dwnPmtInput.setValue(parseFloat(t.getElementById("edDwnPmt-al").value)||0),this.pvInput.setValue(parseFloat(t.getElementById("edPV-al").value)||0),this.numPmtsInput.setValue(parseFloat(t.getElementById("edNumPmts-al").value)||0),this.rateInput.setValue(parseFloat(t.getElementById("edRate-al").value)||0),t.getElementById("selPmtMthd-al").value=o.PMT_METHOD.ARREARS,this.clearResults()}static clearResults(){t.getElementById("edPmt-al").value=n.formatNumericValueWithSym(0),t.getElementById("edDwnPmtPct-al").value=n.formatNumericValueWithSym(0,a.rateConventions,1),t.getElementById("edInterest-al").value=n.formatNumericValueWithSym(0),t.getElementById("edTotalPI-al").value=n.formatNumericValueWithSym(0)}}i.createNumericEditors(),i.initInputs()}(c),E.current=new t.ownerDocument.defaultView.ResizeObserver(e),E.current.observe(c.body),c.fonts?.ready.then(e),e()}catch{E.current?.disconnect(),s("error")}},className:"fc-autoloan-editor-preview",title:N,srcDoc:n,style:{height:d},tabIndex:-1,"aria-hidden":!0}))}function I({attributes:t,setAttributes:e}){const a=wp.data.useSelect(t=>{const c=t("core/block-editor"),e=t("core");return S(c.getBlocks(),t=>e.getEntityRecord("postType","wp_block",t))},[]),o=r({className:"fc-autoloan-editor-block"}),y=c=>t[c]??f.defaults[c],p=t=>c("div",{key:t,className:"fc-autoloan-editor-setting"},c(s,{label:v[t],value:y(t),onChange:c=>e({[t]:c})}),c(u,{variant:"tertiary",onClick:()=>e({[t]:f.defaults[t]}),"aria-label":E+": "+v[t]},E)),N=(t,a)=>c("div",{key:t,className:"fc-autoloan-editor-setting"},c(_,{label:v[t],value:y(t),options:a,onChange:c=>e({[t]:c})}),c(u,{variant:"tertiary",onClick:()=>e({[t]:f.defaults[t]}),"aria-label":E+": "+v[t]},E)),h=t=>c("div",{key:t,className:"fc-autoloan-editor-setting"},c(l,{label:v[t],checked:"Yes"===y(t),onChange:c=>e({[t]:c?"Yes":"No"})}),c(u,{variant:"tertiary",onClick:()=>e({[t]:f.defaults[t]}),"aria-label":E+": "+v[t]},E)),P=[
/* translators: */
{value:"tiny",label:d("Tiny","fc-auto-loan-calculator")},
/* translators: */
{value:"small",label:d("Small","fc-auto-loan-calculator")},
/* translators: */
{value:"medium",label:d("Medium","fc-auto-loan-calculator")},
/* translators: */
{value:"large",label:d("Large","fc-auto-loan-calculator")}],I=[
/* translators: */
d("MM/DD/YYYY","fc-auto-loan-calculator"),
/* translators: */
d("DD/MM/YYYY","fc-auto-loan-calculator"),
/* translators: */
d("YYYY-MM-DD","fc-auto-loan-calculator"),
/* translators: */
d("DD.MM.YYYY","fc-auto-loan-calculator"),
/* translators: */
d("DD-MM-YYYY","fc-auto-loan-calculator"),
/* translators: */
d("YYYY.MM.DD","fc-auto-loan-calculator"),
/* translators: */
d("YYYY/MM/DD","fc-auto-loan-calculator")],A=Object.keys(f.defaults).filter(t=>t.startsWith("theme_")||t.startsWith("calculator_"));return c("div",o,c(n,{},a>1&&c(m,{status:"warning",isDismissible:!1},C),
/* translators: */
c(i,{title:d("Loan values","fc-auto-loan-calculator")},c("p",{},D),...["price","dwn_pmt","loan_amt","n_months","rate"].map(p)),
/* translators: */
c(i,{title:d("Layout and visibility","fc-auto-loan-calculator"),initialOpen:!1},N("size",P),...["hide_resize","hide_intl_conventions","hide_payment_method","custom_style"].map(h)),
/* translators: */
c(i,{title:d("Branding","fc-auto-loan-calculator"),initialOpen:!1},h("add_link"),p("brand_name")),
/* translators: */
c(i,{title:d("Currency and date","fc-auto-loan-calculator"),initialOpen:!1},N("currency",[{value:"999",label:Y},...f.currencies]),N("date_mask",[{value:"999",label:Y},...I.map((t,c)=>({value:String(c),label:t}))])),
/* translators: */
c(i,{title:d("Style options.","fc-auto-loan-calculator"),initialOpen:!1},...A.map(p))),c(R,{attributes:t}))}return wp.blocks.registerBlockType(p,{apiVersion:3,
/* translators: */
title:d("AC Auto Loan Calculator","fc-auto-loan-calculator"),
/* translators: */
description:d("Auto loan calculator with payment schedules and charts.","fc-auto-loan-calculator"),category:"widgets",icon:"calculator",attributes:f.attributes,supports:{multiple:!1,html:!1,customClassName:!1},edit:I,save:()=>null}),t.Edit=I,t.countCalculators=S,t}({});
