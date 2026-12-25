import { initializePreviewValues } from 'fc-autoloan:preview-values';

const { createElement: el, useEffect, useRef, useState } = wp.element;
const { InspectorControls, useBlockProps } = wp.blockEditor;
const { PanelBody, TextControl, SelectControl, ToggleControl, Button, Notice, Spinner } = wp.components;
const { __ } = wp.i18n;
const BLOCK = 'accurate-calculators/auto-loan';
const PREVIEW_DELAY = 350;
const config = window.fcAutoLoanBlock;

/* translators: */
const resetLabel = __('Reset', 'fc-auto-loan-calculator');
/* translators: */
const previewLabel = __('Calculator preview', 'fc-auto-loan-calculator');
/* translators: */
const failureLabel = __('The calculator preview could not be loaded.', 'fc-auto-loan-calculator');
/* translators: */
const retryLabel = __('Retry', 'fc-auto-loan-calculator');
/* translators: */
const conflictLabel = __('Use only one auto loan calculator per page. Another block or shortcode was found.', 'fc-auto-loan-calculator');
/* translators: */
const unknownHelp = __('Leave one of price, down payment, or loan amount at zero for the calculator to determine it, or supply consistent values.', 'fc-auto-loan-calculator');
/* translators: */
const automaticLabel = __('Automatic', 'fc-auto-loan-calculator');

const labels = {
	/* translators: */
	size: __('Layout', 'fc-auto-loan-calculator'),
	/* translators: */
	price: __('Default price', 'fc-auto-loan-calculator'),
	/* translators: */
	dwn_pmt: __('Default down payment', 'fc-auto-loan-calculator'),
	/* translators: */
	loan_amt: __('Default loan amount', 'fc-auto-loan-calculator'),
	/* translators: */
	n_months: __('Default number of months', 'fc-auto-loan-calculator'),
	/* translators: */
	rate: __('Default interest rate', 'fc-auto-loan-calculator'),
	/* translators: */
	custom_style: __('Load custom style sheet?', 'fc-auto-loan-calculator'),
	/* translators: */
	add_link: __('Link to', 'fc-auto-loan-calculator'),
	/* translators: */
	brand_name: __('Add Your Brand Name', 'fc-auto-loan-calculator'),
	/* translators: */
	hide_resize: __('Hide the resize buttons?', 'fc-auto-loan-calculator'),
	/* translators: */
	hide_intl_conventions: __('Hide international conventions?', 'fc-auto-loan-calculator'),
	/* translators: */
	hide_payment_method: __('Hide the Payment Method?', 'fc-auto-loan-calculator'),
	/* translators: */
	currency: __('Set a default currency?', 'fc-auto-loan-calculator'),
	/* translators: */
	date_mask: __('Default Date Format', 'fc-auto-loan-calculator'),
	/* translators: */
	theme_base_font_size: __('op_theme_base_font_size', 'fc-auto-loan-calculator'),
	/* translators: */
	theme_primary_color: __('op_theme_primary_color', 'fc-auto-loan-calculator'),
	/* translators: */
	theme_primary_color_hover: __('op_theme_primary_color_hover', 'fc-auto-loan-calculator'),
	/* translators: */
	theme_primary_color_light: __('op_theme_primary_color_light', 'fc-auto-loan-calculator'),
	/* translators: */
	theme_primary_color_text: __('op_theme_primary_color_text', 'fc-auto-loan-calculator'),
	/* translators: */
	theme_primary_color_text_inverse: __('op_theme_primary_color_text_inverse', 'fc-auto-loan-calculator'),
	/* translators: */
	theme_background_muted: __('op_theme_background_muted', 'fc-auto-loan-calculator'),
	/* translators: */
	theme_background_color_disabled: __('op_theme_background_color_disabled', 'fc-auto-loan-calculator'),
	/* translators: */
	theme_background_calculator_color: __('op_theme_background_calculator_color', 'fc-auto-loan-calculator'),
	/* translators: */
	theme_background_modal_color: __('op_theme_background_modal_color', 'fc-auto-loan-calculator'),
	/* translators: */
	theme_border_color: __('op_theme_border_color', 'fc-auto-loan-calculator'),
	/* translators: */
	theme_text_color: __('op_theme_text_color', 'fc-auto-loan-calculator'),
	/* translators: */
	theme_tooltip_text_color: __('op_theme_tooltip_text_color', 'fc-auto-loan-calculator'),
	/* translators: */
	theme_shadow_color: __('op_theme_shadow_color', 'fc-auto-loan-calculator'),
	/* translators: */
	theme_primary_font_family_stack: __('op_theme_primary_font_family_stack', 'fc-auto-loan-calculator'),
	/* translators: */
	theme_mono_font_family_stack: __('op_theme_mono_font_family_stack', 'fc-auto-loan-calculator'),
	/* translators: */
	calculator_min_width_tiny: __('op_calculator_min_width_tiny', 'fc-auto-loan-calculator'),
	/* translators: */
	calculator_max_width_tiny: __('op_calculator_max_width_tiny', 'fc-auto-loan-calculator'),
	/* translators: */
	calculator_min_width_small: __('op_calculator_min_width_small', 'fc-auto-loan-calculator'),
	/* translators: */
	calculator_max_width_small: __('op_calculator_max_width_small', 'fc-auto-loan-calculator'),
	/* translators: */
	calculator_min_width_medium: __('op_calculator_min_width_medium', 'fc-auto-loan-calculator'),
	/* translators: */
	calculator_max_width_medium: __('op_calculator_max_width_medium', 'fc-auto-loan-calculator'),
	/* translators: */
	calculator_min_width_large: __('op_calculator_min_width_large', 'fc-auto-loan-calculator'),
	/* translators: */
	calculator_max_width_large: __('op_calculator_max_width_large', 'fc-auto-loan-calculator')
};

/** Traverse nested blocks and resolved synced patterns without recursive loops. */
export function countCalculators (blocks, getPattern, visited = new Set()) {
	let count = 0;

	for (const block of blocks || []) {
		if (block.name === BLOCK) {
			count += 1;
		}
		if (['core/shortcode', 'core/freeform', 'core/html'].includes(block.name)) {
			const text = block.attributes?.text || block.attributes?.content || '';

			count += (text.match(/(^|[^\[])\[fcautoloanplugin(?=[\s\]/])/gi) || []).length;
		}
		count += countCalculators(block.innerBlocks, getPattern, visited);
		if (block.name === 'core/block' && block.attributes?.ref && !visited.has(block.attributes.ref)) {
			const next = new Set(visited);
			const pattern = getPattern(block.attributes.ref);

			next.add(block.attributes.ref);
			if (pattern?.content?.raw) {
				count += countCalculators(wp.blocks.parse(pattern.content.raw), getPattern, next);
			}
		}
	}
	return count;
}

function Preview ({ attributes }) {
	const [html, setHtml] = useState('');
	const [status, setStatus] = useState('loading');
	const [attempt, setAttempt] = useState(0);
	const [height, setHeight] = useState(0);
	const frameRef = useRef(null);
	const observerRef = useRef(null);
	const sequence = useRef(0);
	const serialized = JSON.stringify(attributes);
	const fitPreview = () => {
		observerRef.current?.disconnect();
		const frame = frameRef.current;
		const previewDocument = frame?.contentDocument;

		if (!previewDocument?.body) {
			return;
		}
		const measure = () => {
			if (frameRef.current !== frame || frame.contentDocument !== previewDocument) {
				return;
			}
			try {
				setHeight(Math.ceil(previewDocument.body.getBoundingClientRect().height));
			} catch {
				setStatus('error');
			}
		};

		try {
			initializePreviewValues(previewDocument);
			// Keep the calculator's own layout and margins inside the isolated preview frame.
			observerRef.current = new frame.ownerDocument.defaultView.ResizeObserver(measure);
			observerRef.current.observe(previewDocument.body);
			previewDocument.fonts?.ready.then(measure);
			measure();
		} catch {
			observerRef.current?.disconnect();
			setStatus('error');
		}
	};

	useEffect(() => () => observerRef.current?.disconnect(), []);

	useEffect(() => {
		sequence.current += 1;
		const current = sequence.current;
		let active = true;
		const timer = setTimeout(() => {
			setStatus('loading');
			wp.apiFetch({ path: '/fc-auto-loan/v1/preview', method: 'POST', data: { attributes: JSON.parse(serialized) } }).then(response => {
				if (active && sequence.current === current && typeof response.html === 'string') {
					setHtml(response.html);
					setStatus('ready');
				} else if (active && sequence.current === current) {
					setStatus('error');
				}
			}).catch(() => {
				if (active && sequence.current === current) {
					setStatus('error');
				}
			});
		}, PREVIEW_DELAY);

		return () => {
			active = false; clearTimeout(timer);
		};
	}, [serialized, attempt]);
	return el('div', { className: 'fc-autoloan-editor-surface', 'aria-busy': status === 'loading' },
		status === 'loading' && !html && el(Spinner),
		status === 'error' && el(Notice, { status: 'warning', isDismissible: false }, failureLabel, el(Button, { variant: 'secondary', onClick: () => setAttempt(attempt + 1) }, retryLabel)),
		// Removed the sandbox after unexplained CSP/sandbox script-blocking errors.
		// WordPress does not require a sandbox for block previews.
		html && el('iframe', { key: attempt, ref: frameRef, onLoad: fitPreview, className: 'fc-autoloan-editor-preview', title: previewLabel, srcDoc: html, style: { height }, tabIndex: -1, 'aria-hidden': true }));
}

export function Edit ({ attributes, setAttributes }) {
	const count = wp.data.useSelect(select => {
		const editor = select('core/block-editor');
		const core = select('core');

		return countCalculators(editor.getBlocks(), ref => core.getEntityRecord('postType', 'wp_block', ref));
	}, []);
	const blockProps = useBlockProps({ className: 'fc-autoloan-editor-block' });
	const valueFor = key => attributes[key] ?? config.defaults[key];
	const textSetting = key => el('div', { key, className: 'fc-autoloan-editor-setting' },
		el(TextControl, { label: labels[key], value: valueFor(key), onChange: value => setAttributes({ [key]: value }) }),
		el(Button, { variant: 'tertiary', onClick: () => setAttributes({ [key]: config.defaults[key] }), 'aria-label': resetLabel + ': ' + labels[key] }, resetLabel));
	const choiceSetting = (key, options) => el('div', { key, className: 'fc-autoloan-editor-setting' },
		el(SelectControl, { label: labels[key], value: valueFor(key), options, onChange: value => setAttributes({ [key]: value }) }),
		el(Button, { variant: 'tertiary', onClick: () => setAttributes({ [key]: config.defaults[key] }), 'aria-label': resetLabel + ': ' + labels[key] }, resetLabel));
	const toggleSetting = key => el('div', { key, className: 'fc-autoloan-editor-setting' },
		el(ToggleControl, { label: labels[key], checked: valueFor(key) === 'Yes', onChange: value => setAttributes({ [key]: value ? 'Yes' : 'No' }) }),
		el(Button, { variant: 'tertiary', onClick: () => setAttributes({ [key]: config.defaults[key] }), 'aria-label': resetLabel + ': ' + labels[key] }, resetLabel));
	const sizeOptions = [
		/* translators: */
		{ value: 'tiny', label: __('Tiny', 'fc-auto-loan-calculator') },
		/* translators: */
		{ value: 'small', label: __('Small', 'fc-auto-loan-calculator') },
		/* translators: */
		{ value: 'medium', label: __('Medium', 'fc-auto-loan-calculator') },
		/* translators: */
		{ value: 'large', label: __('Large', 'fc-auto-loan-calculator') }
	];
	const dates = [
		/* translators: */
		__('MM/DD/YYYY', 'fc-auto-loan-calculator'),
		/* translators: */
		__('DD/MM/YYYY', 'fc-auto-loan-calculator'),
		/* translators: */
		__('YYYY-MM-DD', 'fc-auto-loan-calculator'),
		/* translators: */
		__('DD.MM.YYYY', 'fc-auto-loan-calculator'),
		/* translators: */
		__('DD-MM-YYYY', 'fc-auto-loan-calculator'),
		/* translators: */
		__('YYYY.MM.DD', 'fc-auto-loan-calculator'),
		/* translators: */
		__('YYYY/MM/DD', 'fc-auto-loan-calculator')
	];
	const advanced = Object.keys(config.defaults).filter(key => key.startsWith('theme_') || key.startsWith('calculator_'));

	return el('div', blockProps,
		el(InspectorControls, {},
			count > 1 && el(Notice, { status: 'warning', isDismissible: false }, conflictLabel),
			/* translators: */
			el(PanelBody, { title: __('Loan values', 'fc-auto-loan-calculator') }, el('p', {}, unknownHelp), ...['price', 'dwn_pmt', 'loan_amt', 'n_months', 'rate'].map(textSetting)),
			/* translators: */
			el(PanelBody, { title: __('Layout and visibility', 'fc-auto-loan-calculator'), initialOpen: false }, choiceSetting('size', sizeOptions), ...['hide_resize', 'hide_intl_conventions', 'hide_payment_method', 'custom_style'].map(toggleSetting)),
			/* translators: */
			el(PanelBody, { title: __('Branding', 'fc-auto-loan-calculator'), initialOpen: false }, toggleSetting('add_link'), textSetting('brand_name')),
			/* translators: */
			el(PanelBody, { title: __('Currency and date', 'fc-auto-loan-calculator'), initialOpen: false },
				choiceSetting('currency', [{ value: '999', label: automaticLabel }, ...config.currencies]),
				choiceSetting('date_mask', [{ value: '999', label: automaticLabel }, ...dates.map((label, index) => ({ value: String(index), label }))])),
			/* translators: */
			el(PanelBody, { title: __('Style options.', 'fc-auto-loan-calculator'), initialOpen: false }, ...advanced.map(textSetting))),
		el(Preview, { attributes }));
}

wp.blocks.registerBlockType(BLOCK, {
	apiVersion: 3,
	/* translators: */
	title: __('AC Auto Loan Calculator', 'fc-auto-loan-calculator'),
	/* translators: */
	description: __('Auto loan calculator with payment schedules and charts.', 'fc-auto-loan-calculator'),
	category: 'widgets',
	icon: 'calculator',
	attributes: config.attributes,
	supports: { multiple: false, html: false, customClassName: false },
	edit: Edit,
	save: () => null
});
