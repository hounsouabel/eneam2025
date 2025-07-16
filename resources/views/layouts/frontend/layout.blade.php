<!DOCTYPE html>
<html lang="en-US" class="no-js">

<meta http-equiv="content-type" content="text/html;charset=UTF-8" />

<head>
	<meta charset="UTF-8" />
	<meta name="csrf-token" content="{{ csrf_token() }}"> 
	<style id="vamtam-theme-options">
		:root {
			--vamtam-default-bg-color: #fff;
			--vamtam-default-line-color: rgba(var(--vamtam-accent-color-7-rgb), 1);
			--vamtam-small-padding: 20px;
			--vamtam-horizontal-padding: 50px;
			--vamtam-vertical-padding: 30px;
			--vamtam-horizontal-padding-large: 60px;
			--vamtam-vertical-padding-large: 60px;
			--vamtam-no-border-link: none;
			--vamtam-border-radius: 0px;
			--vamtam-border-radius-oval: 0px;
			--vamtam-border-radius-small: 0px;
			--vamtam-overlay-color: #ffffff;
			--vamtam-overlay-color-hc: #000000;
			--vamtam-box-outer-padding: 60px;
			--vamtam-body-link-regular: #36348E;
			--vamtam-body-link-visited: #36348E;
			--vamtam-body-link-hover: #FFC53A;
			--vamtam-body-link-active: #FFC53A;
			--vamtam-input-border-radius: 0px 0px 0px 0px;
			--vamtam-btn-text-color: #36348E;
			--vamtam-btn-hover-text-color: #36348E;
			--vamtam-btn-bg-color: #00000000;
			--vamtam-site-max-width: 1260px;
			--vamtam-primary-font-color: #292929;
			--vamtam-h1-color: #FFFFFF;
			--vamtam-h2-color: #292929;
			--vamtam-h3-color: #292929;
			--vamtam-h4-color: #292929;
			--vamtam-h5-color: #292929;
			--vamtam-h6-color: #292929;
			--vamtam-accent-color-1: #36348E;
			--vamtam-accent-color-1-hc: #FFFFFF;
			--vamtam-accent-color-1-rgb: 54, 52, 142;
			--vamtam-accent-color-2: #FFC53A;
			--vamtam-accent-color-2-hc: #000000;
			--vamtam-accent-color-2-rgb: 255, 197, 58;
			--vamtam-accent-color-3: #CDD4FB;
			--vamtam-accent-color-3-hc: #000000;
			--vamtam-accent-color-3-rgb: 205, 212, 251;
			--vamtam-accent-color-4: #FAFAFA;
			--vamtam-accent-color-4-hc: #000000;
			--vamtam-accent-color-4-rgb: 250, 250, 250;
			--vamtam-accent-color-5: #FFFFFF;
			--vamtam-accent-color-5-hc: #000000;
			--vamtam-accent-color-5-rgb: 255, 255, 255;
			--vamtam-accent-color-6: #292929;
			--vamtam-accent-color-6-hc: #FFFFFF;
			--vamtam-accent-color-6-rgb: 41, 41, 41;
			--vamtam-accent-color-7: #B7D8EF;
			--vamtam-accent-color-7-hc: #000000;
			--vamtam-accent-color-7-rgb: 183, 216, 239;
			--vamtam-accent-color-8: #545454;
			--vamtam-accent-color-8-hc: #FFFFFF;
			--vamtam-accent-color-8-rgb: 84, 84, 84;
			--vamtam-sticky-header-bg-color: #36348E;
			--vamtam-primary-font-font-family: 'Inter';
			--vamtam-primary-font-font-weight: 400;
			--vamtam-primary-font-font-size-desktop: 18px;
			--vamtam-primary-font-font-size-tablet: 18px;
			--vamtam-primary-font-font-size-phone: 16px;
			--vamtam-primary-font-line-height-desktop: 1.6em;
			--vamtam-primary-font-line-height-tablet: 1.6em;
			--vamtam-primary-font-line-height-phone: 24px;
			--vamtam-h1-font-family: 'Work Sans';
			--vamtam-h1-font-weight: 800;
			--vamtam-h1-font-size-desktop: 55px;
			--vamtam-h1-font-size-tablet: 55px;
			--vamtam-h1-font-size-phone: 34px;
			--vamtam-h1-line-height-desktop: 1.1em;
			--vamtam-h1-line-height-tablet: 1.1em;
			--vamtam-h1-line-height-phone: 1.1em;
			--vamtam-h2-font-family: 'Work Sans';
			--vamtam-h2-font-weight: 700;
			--vamtam-h2-font-size-desktop: 50px;
			--vamtam-h2-font-size-tablet: 50px;
			--vamtam-h2-font-size-phone: 30px;
			--vamtam-h2-line-height-desktop: 1.2em;
			--vamtam-h2-line-height-tablet: 1.2em;
			--vamtam-h2-line-height-phone: 1.2em;
			--vamtam-h3-font-family: 'Work Sans';
			--vamtam-h3-font-weight: 700;
			--vamtam-h3-font-size-desktop: 36px;
			--vamtam-h3-font-size-tablet: 36px;
			--vamtam-h3-font-size-phone: 26px;
			--vamtam-h3-line-height-desktop: 1.2em;
			--vamtam-h3-line-height-tablet: 1.2em;
			--vamtam-h3-line-height-phone: 1.3em;
			--vamtam-h4-font-family: 'Work Sans';
			--vamtam-h4-font-weight: 800;
			--vamtam-h4-font-size-desktop: 26px;
			--vamtam-h4-font-size-tablet: 26px;
			--vamtam-h4-font-size-phone: 22px;
			--vamtam-h4-line-height-desktop: 1.2em;
			--vamtam-h4-line-height-tablet: 1.2em;
			--vamtam-h4-line-height-phone: 1.2em;
			--vamtam-h5-font-family: 'Work Sans';
			--vamtam-h5-font-weight: 600;
			--vamtam-h5-font-size-desktop: 24px;
			--vamtam-h5-font-size-tablet: 24px;
			--vamtam-h5-font-size-phone: 22px;
			--vamtam-h5-line-height-desktop: 1.2em;
			--vamtam-h5-line-height-tablet: 1.2em;
			--vamtam-h5-line-height-phone: 1.3em;
			--vamtam-h6-font-family: 'Inter';
			--vamtam-h6-font-weight: 500;
			--vamtam-h6-transform: none;
			--vamtam-h6-font-size-desktop: 18px;
			--vamtam-h6-font-size-tablet: 18px;
			--vamtam-h6-font-size-phone: 18px;
			--vamtam-h6-line-height-desktop: 1.3em;
			--vamtam-h6-line-height-tablet: 1.3em;
			--vamtam-h6-line-height-phone: 1.3em;
		}
	</style>

	<link rel='stylesheet' id='wp-block-library-css' href="{{asset('assets/wp-includes/css/dist/block-librarystyle.min7404.css?ver=5.9.3')}}" type='text/css' media='all' />

	<link data-minify="1" rel='stylesheet' id='elementor-icons-css' href="{{asset('assets/wp-content/cache/min/1/wp-content/plugins/elementor/assets/lib/eicons/css/elementor-icons.mind2c8.css?ver=1650288058')}}" type='text/css' media='all' />
	<link rel='stylesheet' id='elementor-frontend-legacy-css' href="{{asset('assets/wp-content/plugins/elementor/assets/css/frontend-legacy.min3ab2.css?ver=3.6.5')}}" type='text/css' media='all' />
	<link rel='stylesheet' id='elementor-frontend-css' href="{{asset('assets/wp-content/plugins/elementor/assets/css/frontend.min3ab2.css?ver=3.6.5')}}" type='text/css' media='all' />
	<link data-minify="1" rel='stylesheet' id='elementor-post-4-css' href="{{asset('assets/wp-content/cache/min/1/wp-content/uploads/elementor/css/post-4d2c8.css?ver=1650288058')}}" type='text/css' media='all' />
	<link rel='stylesheet' id='elementor-pro-css' href="{{asset('assets/wp-content/plugins/elementor-pro/assets/css/frontend.min49eb.css?ver=3.5.2')}}" type='text/css' media='all' />
	<link data-minify="1" rel='stylesheet' id='elementor-icons-theme-icons-css' href="{{asset('assets/wp-content/cache/min/1/wp-content/uploads/elementor/custom-icons/theme-icons/styled2c8.css?ver=1650288058')}}" type='text/css' media='all' />
	<link data-minify="1" rel='stylesheet' id='font-awesome-5-all-css' href="{{asset('assets/wp-content/cache/min/1/wp-content/plugins/elementor/assets/lib/font-awesome/css/all.mina6b2.css?ver=1650288059')}}" type='text/css' media='all' />
	<link rel='stylesheet' id='font-awesome-4-shim-css' href="{{asset('assets/wp-content/plugins/elementor/assets/lib/font-awesome/css/v4-shims.min3ab2.css?ver=3.6.5')}}" type='text/css' media='all' />
	<link data-minify="1" rel='stylesheet' id='elementor-post-9088-css' href="{{asset('assets/wp-content/cache/min/1/wp-content/uploads/elementor/css/post-90882290.css?ver=1650288084')}}" type='text/css' media='all' />
	<link data-minify="1" rel='stylesheet' id='elementor-post-206-css' href="{{asset('assets/wp-content/cache/min/1/wp-content/uploads/elementor/css/post-2066fe9.css?ver=1650288281')}}" type='text/css' media='all' />
	<link data-minify="1" rel='stylesheet' id='elementor-post-6426-css' href="{{asset('assets/wp-content/cache/min/1/wp-content/uploads/elementor/css/post-6426f750.css?ver=1650288585')}}" type='text/css' media='all' />
	<link data-minify="1" rel='stylesheet' id='elementor-post-7459-css' href="{{asset('assets/wp-content/cache/min/1/wp-content/uploads/elementor/css/post-7459a6b2.css?ver=1650288059')}}" type='text/css' media='all' />
	<link data-minify="1" rel='stylesheet' id='vamtam-front-all-css' href="{{asset('assets/wp-content/cache/min/1/wp-content/themes/estudiar/vamtam/assets/css/dist/alla6b2.css?ver=1650288059')}}" type='text/css' media='all' />
	<link data-minify="1" rel='stylesheet' id='elementor-post-11-css' href="{{asset('assets/wp-content/cache/min/1/wp-content/uploads/elementor/css/post-116fe9.css?ver=1650288281')}}" type='text/css' media='all' />
	<style id='vamtam-front-all-inline-css' type='text/css'>
		@font-face {
			font-family: 'icomoon';
			src: url(https://estudiar.vamtam.com/wp-content/themes/estudiar/vamtam/assets/fonts/icons/icomoon.woff2) format('woff2'),
				url(https://estudiar.vamtam.com/wp-content/themes/estudiar/vamtam/assets/fonts/icons/icomoon.woff) format('woff'),
				url(https://estudiar.vamtam.com/wp-content/themes/estudiar/vamtam/assets/fonts/icons/icomoon.ttf) format('ttf');
			font-weight: normal;
			font-style: normal;
			font-display: swap;
		}

		@font-face {
			font-family: 'vamtam-theme';
			src: url(https://estudiar.vamtam.com/wp-content/themes/estudiar/vamtam/assets/fonts/theme-icons/theme-icons.woff2) format('woff2'),
				url(https://estudiar.vamtam.com/wp-content/themes/estudiar/vamtam/assets/fonts/theme-icons/theme-icons.woff) format('woff');
			font-weight: normal;
			font-style: normal;
			font-display: swap;
		}

		@font-face {
			font-family: 'Nexa';
			font-style: normal;
			font-weight: 300;
			font-display: auto;
			src: url('https://estudiar.vamtam.com/wp-content/uploads/2020/05/NexaText-Light.eot');
			src: url('https://estudiar.vamtam.com/wp-content/uploads/2020/05/NexaText-Light.eot?#iefix') format('embedded-opentype'),
				url('https://estudiar.vamtam.com/wp-content/uploads/2020/05/NexaTextDemo-Light.woff2') format('woff2'),
				url('https://estudiar.vamtam.com/wp-content/uploads/2020/05/NexaTextDemo-Light.woff') format('woff'),
				url('https://estudiar.vamtam.com/wp-content/uploads/2020/05/NexaTextDemo-Light.ttf') format('truetype'),
				url('https://estudiar.vamtam.com/wp-content/uploads/2020/05/NexaTextDemo-Light.svg#Nexa') format('svg');
		}

		@font-face {
			font-family: 'Nexa';
			font-style: normal;
			font-weight: bold;
			font-display: auto;
			src: url('https://estudiar.vamtam.com/wp-content/uploads/2020/05/NexaTextDemo-Bold.eot');
			src: url('https://estudiar.vamtam.com/wp-content/uploads/2020/05/NexaTextDemo-Bold.eot?#iefix') format('embedded-opentype'),
				url('https://estudiar.vamtam.com/wp-content/uploads/2020/05/NexaTextDemo-Bold.woff2') format('woff2'),
				url('https://estudiar.vamtam.com/wp-content/uploads/2020/05/NexaTextDemo-Bold.woff') format('woff'),
				url('https://estudiar.vamtam.com/wp-content/uploads/2020/05/NexaTextDemo-Bold.ttf') format('truetype'),
				url('https://estudiar.vamtam.com/wp-content/uploads/2020/05/NexaTextDemo-Bold.svg#Nexa') format('svg');
		}

		@font-face {
			font-family: 'Jomolhari';
			font-style: normal;
			font-weight: normal;
			font-display: auto;
			src: url('https://estudiar.vamtam.com/wp-content/uploads/2020/03/Jomolhari-Regular.eot');
			src: url('https://estudiar.vamtam.com/wp-content/uploads/2020/03/Jomolhari-Regular.eot?#iefix') format('embedded-opentype'),
				url('https://estudiar.vamtam.com/wp-content/uploads/2020/03/Jomolhari-Regular.woff2') format('woff2'),
				url('https://estudiar.vamtam.com/wp-content/uploads/2020/03/Jomolhari-Regular.woff') format('woff'),
				url('https://estudiar.vamtam.com/wp-content/uploads/2020/03/Jomolhari-Regular.ttf') format('truetype'),
				url('https://estudiar.vamtam.com/wp-content/uploads/2020/03/Jomolhari-Regular.svg#Jomolhari') format('svg');
		}


		.vamtam-box-outer-padding,
		.limit-wrapper,
		.header-padding {
			padding-left: 0;
			padding-right: 0;
		}

		.vamtam-box-outer-padding .vamtam-box-outer-padding,
		.limit-wrapper .limit-wrapper,
		.elementor .limit-wrapper {
			padding-left: 0;
			padding-right: 0;
			margin-left: 0;
			margin-right: 0;
		}

		@media (min-width: 1026px) and (max-width: 1260px) {

			.vamtam-box-outer-padding,
			.limit-wrapper,
			.header-padding {
				padding-left: 40px;
				padding-right: 40px;
			}
		}

		@media (max-width: 1025px) {

			.vamtam-box-outer-padding,
			.limit-wrapper,
			.header-padding {
				padding-left: 30px;
				padding-right: 30px;
			}
		}

		@media (max-width: 768px) {

			.vamtam-box-outer-padding,
			.limit-wrapper,
			.header-padding {
				padding-left: 20px;
				padding-right: 20px;
			}
		}
	</style>


	<link rel='stylesheet' id='vamtam-theme-layout-max-low-css' href="{{asset('assets/wp-content/themes/estudiar/vamtam/assets/css/dist/responsive/layout-max-lowff9d.css?ver=1646747850')}}" type='text/css' media='(min-width: 1025px) and (max-width: 1260px)' />
	<link rel='stylesheet' id='vamtam-theme-layout-max-css' href="{{asset('assets/wp-content/themes/estudiar/vamtam/assets/css/dist/responsive/layout-maxff9d.css?ver=1646747850')}}" type='text/css' media='(min-width: 1025px)' />

	<script type='text/javascript' src="{{asset('assets/wp-includes/js/jquery/jquery.minaf6c.js?ver=3.6.0')}}" id='jquery-core-js'></script>



</head>

<body class="page-template-default page page-id-11 wp-custom-logo wp-embed-responsive full header-layout-logo-menu has-page-header no-middle-header responsive-layout vamtam-is-elementor elementor-active elementor-pro-active wc-product-gallery-zoom-active wc-product-gallery-slider-active layout-full elementor-default elementor-kit-4 elementor-page elementor-page-11">
	<div id="top"></div>
	<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 0 0" width="0" height="0" focusable="false" role="none" style="visibility: hidden; position: absolute; left: -9999px; overflow: hidden;">
		<defs>
			<filter id="wp-duotone-dark-grayscale">
				<feColorMatrix color-interpolation-filters="sRGB" type="matrix" values=" .299 .587 .114 0 0 .299 .587 .114 0 0 .299 .587 .114 0 0 .299 .587 .114 0 0 " />
				<feComponentTransfer color-interpolation-filters="sRGB">
					<feFuncR type="table" tableValues="0 0.49803921568627" />
					<feFuncG type="table" tableValues="0 0.49803921568627" />
					<feFuncB type="table" tableValues="0 0.49803921568627" />
					<feFuncA type="table" tableValues="1 1" />
				</feComponentTransfer>
				<feComposite in2="SourceGraphic" operator="in" />
			</filter>
		</defs>
	</svg><svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 0 0" width="0" height="0" focusable="false" role="none" style="visibility: hidden; position: absolute; left: -9999px; overflow: hidden;">
		<defs>
			<filter id="wp-duotone-grayscale">
				<feColorMatrix color-interpolation-filters="sRGB" type="matrix" values=" .299 .587 .114 0 0 .299 .587 .114 0 0 .299 .587 .114 0 0 .299 .587 .114 0 0 " />
				<feComponentTransfer color-interpolation-filters="sRGB">
					<feFuncR type="table" tableValues="0 1" />
					<feFuncG type="table" tableValues="0 1" />
					<feFuncB type="table" tableValues="0 1" />
					<feFuncA type="table" tableValues="1 1" />
				</feComponentTransfer>
				<feComposite in2="SourceGraphic" operator="in" />
			</filter>
		</defs>
	</svg><svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 0 0" width="0" height="0" focusable="false" role="none" style="visibility: hidden; position: absolute; left: -9999px; overflow: hidden;">
		<defs>
			<filter id="wp-duotone-purple-yellow">
				<feColorMatrix color-interpolation-filters="sRGB" type="matrix" values=" .299 .587 .114 0 0 .299 .587 .114 0 0 .299 .587 .114 0 0 .299 .587 .114 0 0 " />
				<feComponentTransfer color-interpolation-filters="sRGB">
					<feFuncR type="table" tableValues="0.54901960784314 0.98823529411765" />
					<feFuncG type="table" tableValues="0 1" />
					<feFuncB type="table" tableValues="0.71764705882353 0.25490196078431" />
					<feFuncA type="table" tableValues="1 1" />
				</feComponentTransfer>
				<feComposite in2="SourceGraphic" operator="in" />
			</filter>
		</defs>
	</svg><svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 0 0" width="0" height="0" focusable="false" role="none" style="visibility: hidden; position: absolute; left: -9999px; overflow: hidden;">
		<defs>
			<filter id="wp-duotone-blue-red">
				<feColorMatrix color-interpolation-filters="sRGB" type="matrix" values=" .299 .587 .114 0 0 .299 .587 .114 0 0 .299 .587 .114 0 0 .299 .587 .114 0 0 " />
				<feComponentTransfer color-interpolation-filters="sRGB">
					<feFuncR type="table" tableValues="0 1" />
					<feFuncG type="table" tableValues="0 0.27843137254902" />
					<feFuncB type="table" tableValues="0.5921568627451 0.27843137254902" />
					<feFuncA type="table" tableValues="1 1" />
				</feComponentTransfer>
				<feComposite in2="SourceGraphic" operator="in" />
			</filter>
		</defs>
	</svg><svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 0 0" width="0" height="0" focusable="false" role="none" style="visibility: hidden; position: absolute; left: -9999px; overflow: hidden;">
		<defs>
			<filter id="wp-duotone-midnight">
				<feColorMatrix color-interpolation-filters="sRGB" type="matrix" values=" .299 .587 .114 0 0 .299 .587 .114 0 0 .299 .587 .114 0 0 .299 .587 .114 0 0 " />
				<feComponentTransfer color-interpolation-filters="sRGB">
					<feFuncR type="table" tableValues="0 0" />
					<feFuncG type="table" tableValues="0 0.64705882352941" />
					<feFuncB type="table" tableValues="0 1" />
					<feFuncA type="table" tableValues="1 1" />
				</feComponentTransfer>
				<feComposite in2="SourceGraphic" operator="in" />
			</filter>
		</defs>
	</svg><svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 0 0" width="0" height="0" focusable="false" role="none" style="visibility: hidden; position: absolute; left: -9999px; overflow: hidden;">
		<defs>
			<filter id="wp-duotone-magenta-yellow">
				<feColorMatrix color-interpolation-filters="sRGB" type="matrix" values=" .299 .587 .114 0 0 .299 .587 .114 0 0 .299 .587 .114 0 0 .299 .587 .114 0 0 " />
				<feComponentTransfer color-interpolation-filters="sRGB">
					<feFuncR type="table" tableValues="0.78039215686275 1" />
					<feFuncG type="table" tableValues="0 0.94901960784314" />
					<feFuncB type="table" tableValues="0.35294117647059 0.47058823529412" />
					<feFuncA type="table" tableValues="1 1" />
				</feComponentTransfer>
				<feComposite in2="SourceGraphic" operator="in" />
			</filter>
		</defs>
	</svg><svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 0 0" width="0" height="0" focusable="false" role="none" style="visibility: hidden; position: absolute; left: -9999px; overflow: hidden;">
		<defs>
			<filter id="wp-duotone-purple-green">
				<feColorMatrix color-interpolation-filters="sRGB" type="matrix" values=" .299 .587 .114 0 0 .299 .587 .114 0 0 .299 .587 .114 0 0 .299 .587 .114 0 0 " />
				<feComponentTransfer color-interpolation-filters="sRGB">
					<feFuncR type="table" tableValues="0.65098039215686 0.40392156862745" />
					<feFuncG type="table" tableValues="0 1" />
					<feFuncB type="table" tableValues="0.44705882352941 0.4" />
					<feFuncA type="table" tableValues="1 1" />
				</feComponentTransfer>
				<feComposite in2="SourceGraphic" operator="in" />
			</filter>
		</defs>
	</svg><svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 0 0" width="0" height="0" focusable="false" role="none" style="visibility: hidden; position: absolute; left: -9999px; overflow: hidden;">
		<defs>
			<filter id="wp-duotone-blue-orange">
				<feColorMatrix color-interpolation-filters="sRGB" type="matrix" values=" .299 .587 .114 0 0 .299 .587 .114 0 0 .299 .587 .114 0 0 .299 .587 .114 0 0 " />
				<feComponentTransfer color-interpolation-filters="sRGB">
					<feFuncR type="table" tableValues="0.098039215686275 1" />
					<feFuncG type="table" tableValues="0 0.66274509803922" />
					<feFuncB type="table" tableValues="0.84705882352941 0.41960784313725" />
					<feFuncA type="table" tableValues="1 1" />
				</feComponentTransfer>
				<feComposite in2="SourceGraphic" operator="in" />
			</filter>
		</defs>
	</svg>
	<div data-elementor-type="header" data-elementor-id="9088" class="elementor elementor-9088 elementor-location-header">
		<div class="elementor-section-wrap">
            {{-- Destop Naviguation --}}
			<section class="elementor-section elementor-top-section elementor-element elementor-element-0911753 elementor-section-full_width vamtam-sticky-header vamtam-sticky-header--transparent-header  elementor-hidden-tablet elementor-hidden-phone elementor-section-height-min-height elementor-section-items-stretch elementor-section-content-middle animated-fast elementor-section-height-default" data-id="0911753" data-element_type="section" data-settings="{&quot;sticky&quot;:&quot;top&quot;,&quot;sticky_on&quot;:[&quot;desktop&quot;],&quot;animation&quot;:&quot;none&quot;,&quot;animation_delay&quot;:800,&quot;sticky_offset&quot;:0,&quot;sticky_effects_offset&quot;:0}">
				<div class="elementor-container elementor-column-gap-default">
					<div class="elementor-row">
						<div class="elementor-column elementor-col-50 elementor-top-column elementor-element elementor-element-bbf3353" data-id="bbf3353" data-element_type="column">
							<div class="elementor-column-wrap elementor-element-populated">
								<div class="elementor-widget-wrap">
									<div class="elementor-element elementor-element-d5405ac elementor-widget elementor-widget-theme-site-logo elementor-widget-image" data-id="d5405ac" data-element_type="widget" data-settings="{&quot;_animation&quot;:&quot;none&quot;}" data-widget_type="theme-site-logo.default">
										<div class="elementor-widget-container">
											<div class="elementor-image">
												<a href="">
													<img width="1" height="1" src="{{asset('assets/images/logo.svg')}}" class="attachment-full size-full" alt="" /></noscript> </a>
											</div>
										</div>
									</div>
								</div>
							</div>
						</div>
						<div class="elementor-column elementor-col-50 elementor-top-column elementor-element elementor-element-6d12980 animated-fast" data-id="6d12980" data-element_type="column" data-settings="{&quot;animation&quot;:&quot;none&quot;,&quot;animation_delay&quot;:1000}">
							<div class="elementor-column-wrap elementor-element-populated">
								<div class="elementor-widget-wrap">
									<div class="elementor-element elementor-element-828f307 elementor-widget__width-auto elementor-widget-tablet__width-initial elementor-hidden-tablet elementor-hidden-phone elementor-nav-menu--dropdown-tablet elementor-nav-menu__text-align-aside elementor-nav-menu--toggle elementor-nav-menu--burger vamtam-has-mobile-disable-scroll elementor-widget elementor-widget-nav-menu" data-id="828f307" data-element_type="widget" data-settings="{&quot;submenu_icon&quot;:{&quot;value&quot;:&quot;&lt;i class=\&quot;fas fa-chevron-down\&quot;&gt;&lt;\/i&gt;&quot;,&quot;library&quot;:&quot;fa-solid&quot;},&quot;layout&quot;:&quot;horizontal&quot;,&quot;toggle&quot;:&quot;burger&quot;}" data-widget_type="nav-menu.default">
										<div class="elementor-widget-container">
											<nav migration_allowed="1" migrated="0" role="navigation" class="elementor-nav-menu--main elementor-nav-menu__container elementor-nav-menu--layout-horizontal e--pointer-background e--animation-fade">
												<ul id="menu-1-828f307" class="elementor-nav-menu">
													<li class="menu-item menu-item-type-post_type menu-item-object-page current-menu-item page_item page-item-11 current_page_item current-menu-ancestor current-menu-parent current_page_parent current_page_ancestor menu-item-has-children menu-item-8947"><a href="index.html" aria-current="page" class="elementor-item elementor-item-active">ACCUEIL</a>
														{{-- <ul class="sub-menu elementor-nav-menu--dropdown">
															<li class="menu-item menu-item-type-post_type menu-item-object-page menu-item-home menu-item-8948"><a href="https://estudiar.vamtam.com/" class="elementor-sub-item">Home</a></li>
															<li class="menu-item menu-item-type-post_type menu-item-object-page current-menu-item page_item page-item-11 current_page_item menu-item-8949"><a href="index.html" aria-current="page" class="elementor-sub-item elementor-item-active">Home 2</a></li>
														</ul> --}}
													</li>
													<li class="menu-item menu-item-type-custom menu-item-object-custom menu-item-has-children menu-item-23514"><a href="#" class="elementor-item elementor-item-anchor">L'ENEAM</a>
														<ul class="sub-menu elementor-nav-menu--dropdown">
															<li class="menu-item menu-item-type-post_type menu-item-object-page menu-item-13637"><a href="https://estudiar.vamtam.com/about-us/" class="elementor-sub-item">Historique</a></li>
															<li class="menu-item menu-item-type-post_type menu-item-object-page menu-item-13398"><a href="https://estudiar.vamtam.com/campus-information/" class="elementor-sub-item">Vocation et Missions</a></li>
															<li class="menu-item menu-item-type-post_type menu-item-object-page menu-item-13225"><a href="https://estudiar.vamtam.com/mission-values/" class="elementor-sub-item">Administration </a></li>
															<li class="menu-item menu-item-type-post_type menu-item-object-page menu-item-13225"><a href="https://estudiar.vamtam.com/mission-values/" class="elementor-sub-item">Bibliothèque </a></li>
															<li class="menu-item menu-item-type-post_type menu-item-object-page menu-item-6436"><a href="https://estudiar.vamtam.com/history/" class="elementor-sub-item">Partenaires</a></li>
															<li class="menu-item menu-item-type-post_type menu-item-object-page menu-item-6437"><a href="https://estudiar.vamtam.com/leadership/" class="elementor-sub-item">Nous contacter</a></li>
														</ul>
													</li>
													<li class="menu-item menu-item-type-custom menu-item-object-custom menu-item-has-children menu-item-23515"><a href="#" class="elementor-item elementor-item-anchor">FORMATIONS</a>
														<ul class="sub-menu elementor-nav-menu--dropdown">
															<li class="menu-item menu-item-type-post_type menu-item-object-page menu-item-13638"><a href="https://estudiar.vamtam.com/academics/" class="elementor-sub-item">LMD</a></li>
															<li class="menu-item menu-item-type-post_type menu-item-object-page menu-item-6443"><a href="https://estudiar.vamtam.com/undergraduate/" class="elementor-sub-item">Les Départements</a></li>
															{{-- <li class="menu-item menu-item-type-post_type menu-item-object-page menu-item-6442"><a href="https://estudiar.vamtam.com/graduate/" class="elementor-sub-item">Graduate</a></li>
															<li class="menu-item menu-item-type-post_type menu-item-object-page menu-item-6441"><a href="https://estudiar.vamtam.com/online-education/" class="elementor-sub-item">Online Education</a></li>
															<li class="menu-item menu-item-type-post_type menu-item-object-page menu-item-6440"><a href="https://estudiar.vamtam.com/faculty/" class="elementor-sub-item">Faculty</a></li> --}}
														</ul>
													</li>
													<li class="menu-item menu-item-type-custom menu-item-object-custom menu-item-has-children menu-item-23516"><a href="#" class="elementor-item elementor-item-anchor">RECHERCHES</a>
														<ul class="sub-menu elementor-nav-menu--dropdown">
															<li class="menu-item menu-item-type-post_type menu-item-object-page menu-item-13639"><a href="https://estudiar.vamtam.com/admission-aid/" class="elementor-sub-item">CREAM</a></li>
															<li class="menu-item menu-item-type-post_type menu-item-object-page menu-item-6447"><a href="https://estudiar.vamtam.com/how-to-apply/" class="elementor-sub-item">Publications</a></li>
															<li class="menu-item menu-item-type-post_type menu-item-object-page menu-item-6446"><a href="https://estudiar.vamtam.com/tuition-fees/" class="elementor-sub-item">Doctorants</a></li>
															{{-- <li class="menu-item menu-item-type-post_type menu-item-object-page menu-item-6445"><a href="https://estudiar.vamtam.com/financial-aid/" class="elementor-sub-item">Financial Aid</a></li>
															<li class="menu-item menu-item-type-post_type menu-item-object-page menu-item-6444"><a href="https://estudiar.vamtam.com/dates-deadlines/" class="elementor-sub-item">Dates &#038; Deadlines</a></li>
															<li class="menu-item menu-item-type-post_type menu-item-object-page menu-item-6448"><a href="https://estudiar.vamtam.com/schedule-a-tour/" class="elementor-sub-item">Schedule a Tour</a></li> --}}
														</ul>
													</li>
													<li class="menu-item menu-item-type-custom menu-item-object-custom menu-item-has-children menu-item-23517"><a href="#" class="elementor-item elementor-item-anchor">VIE UNIVERSITAIRE</a>
														<ul class="sub-menu elementor-nav-menu--dropdown">
															<li class="menu-item menu-item-type-post_type menu-item-object-page menu-item-13640"><a href="https://estudiar.vamtam.com/student-life/" class="elementor-sub-item">BUE</a></li>
															<li class="menu-item menu-item-type-post_type menu-item-object-page menu-item-6452"><a href="https://estudiar.vamtam.com/the-campus-experience/" class="elementor-sub-item">BCS</a></li>
															<li class="menu-item menu-item-type-post_type menu-item-object-page menu-item-6452"><a href="https://estudiar.vamtam.com/the-campus-experience/" class="elementor-sub-item">COUS-UAC</a></li>
															<li class="menu-item menu-item-type-post_type menu-item-object-page menu-item-6450"><a href="https://estudiar.vamtam.com/support-guidance/" class="elementor-sub-item">Clubs et Associations</a></li>
															<li class="menu-item menu-item-type-post_type menu-item-object-page menu-item-6449"><a href="https://estudiar.vamtam.com/student-activities/" class="elementor-sub-item">Infirmerie</a></li>
														</ul>
													</li>
												</ul>
											</nav>
											{{-- <div class="elementor-menu-toggle" role="button" tabindex="0" aria-label="Menu Toggle" aria-expanded="false">
												<i aria-hidden="true" role="presentation" class="elementor-menu-toggle__icon--open eicon-menu-bar"></i><i aria-hidden="true" role="presentation" class="elementor-menu-toggle__icon--close eicon-close"></i> <span class="elementor-screen-only">Menu</span>
											</div> --}}
											{{-- <nav class="elementor-nav-menu--dropdown elementor-nav-menu__container" role="navigation" aria-hidden="true">
												<ul id="menu-2-828f307" class="elementor-nav-menu">
													<li class="menu-item menu-item-type-post_type menu-item-object-page current-menu-item page_item page-item-11 current_page_item current-menu-ancestor current-menu-parent current_page_parent current_page_ancestor menu-item-has-children menu-item-8947"><a href="index.html" aria-current="page" class="elementor-item elementor-item-active" tabindex="-1">Home</a>
														<ul class="sub-menu elementor-nav-menu--dropdown">
															<li class="menu-item menu-item-type-post_type menu-item-object-page menu-item-home menu-item-8948"><a href="https://estudiar.vamtam.com/" class="elementor-sub-item" tabindex="-1">ACCUEIL</a></li>
															<li class="menu-item menu-item-type-post_type menu-item-object-page current-menu-item page_item page-item-11 current_page_item menu-item-8949"><a href="index.html" aria-current="page" class="elementor-sub-item elementor-item-active" tabindex="-1">Home 2</a></li>
														</ul>
													</li>
													<li class="menu-item menu-item-type-custom menu-item-object-custom menu-item-has-children menu-item-23514"><a href="#" class="elementor-item elementor-item-anchor" tabindex="-1">About</a>
														<ul class="sub-menu elementor-nav-menu--dropdown">
															<li class="menu-item menu-item-type-post_type menu-item-object-page menu-item-13637"><a href="https://estudiar.vamtam.com/about-us/" class="elementor-sub-item" tabindex="-1">coucou</a></li>
															<li class="menu-item menu-item-type-post_type menu-item-object-page menu-item-13398"><a href="https://estudiar.vamtam.com/campus-information/" class="elementor-sub-item" tabindex="-1">Campus</a></li>
															<li class="menu-item menu-item-type-post_type menu-item-object-page menu-item-13225"><a href="https://estudiar.vamtam.com/mission-values/" class="elementor-sub-item" tabindex="-1">Mission &#038; Values</a></li>
															<li class="menu-item menu-item-type-post_type menu-item-object-page menu-item-6436"><a href="https://estudiar.vamtam.com/history/" class="elementor-sub-item" tabindex="-1">History</a></li>
															<li class="menu-item menu-item-type-post_type menu-item-object-page menu-item-6437"><a href="https://estudiar.vamtam.com/leadership/" class="elementor-sub-item" tabindex="-1">Our Leadership</a></li>
														</ul>
													</li>
													<li class="menu-item menu-item-type-custom menu-item-object-custom menu-item-has-children menu-item-23515"><a href="#" class="elementor-item elementor-item-anchor" tabindex="-1">Academics</a>
														<ul class="sub-menu elementor-nav-menu--dropdown">
															<li class="menu-item menu-item-type-post_type menu-item-object-page menu-item-13638"><a href="https://estudiar.vamtam.com/academics/" class="elementor-sub-item" tabindex="-1">Overview</a></li>
															<li class="menu-item menu-item-type-post_type menu-item-object-page menu-item-6443"><a href="https://estudiar.vamtam.com/undergraduate/" class="elementor-sub-item" tabindex="-1">Undergraduate</a></li>
															<li class="menu-item menu-item-type-post_type menu-item-object-page menu-item-6442"><a href="https://estudiar.vamtam.com/graduate/" class="elementor-sub-item" tabindex="-1">Graduate</a></li>
															<li class="menu-item menu-item-type-post_type menu-item-object-page menu-item-6441"><a href="https://estudiar.vamtam.com/online-education/" class="elementor-sub-item" tabindex="-1">Online Education</a></li>
															<li class="menu-item menu-item-type-post_type menu-item-object-page menu-item-6440"><a href="https://estudiar.vamtam.com/faculty/" class="elementor-sub-item" tabindex="-1">Faculty</a></li>
														</ul>
													</li>
													<li class="menu-item menu-item-type-custom menu-item-object-custom menu-item-has-children menu-item-23516"><a href="#" class="elementor-item elementor-item-anchor" tabindex="-1">Admission</a>
														<ul class="sub-menu elementor-nav-menu--dropdown">
															<li class="menu-item menu-item-type-post_type menu-item-object-page menu-item-13639"><a href="https://estudiar.vamtam.com/admission-aid/" class="elementor-sub-item" tabindex="-1">Overview</a></li>
															<li class="menu-item menu-item-type-post_type menu-item-object-page menu-item-6447"><a href="https://estudiar.vamtam.com/how-to-apply/" class="elementor-sub-item" tabindex="-1">How to Apply</a></li>
															<li class="menu-item menu-item-type-post_type menu-item-object-page menu-item-6446"><a href="https://estudiar.vamtam.com/tuition-fees/" class="elementor-sub-item" tabindex="-1">Tuition &#038; Fees</a></li>
															<li class="menu-item menu-item-type-post_type menu-item-object-page menu-item-6445"><a href="https://estudiar.vamtam.com/financial-aid/" class="elementor-sub-item" tabindex="-1">Financial Aid</a></li>
															<li class="menu-item menu-item-type-post_type menu-item-object-page menu-item-6444"><a href="https://estudiar.vamtam.com/dates-deadlines/" class="elementor-sub-item" tabindex="-1">Dates &#038; Deadlines</a></li>
															<li class="menu-item menu-item-type-post_type menu-item-object-page menu-item-6448"><a href="https://estudiar.vamtam.com/schedule-a-tour/" class="elementor-sub-item" tabindex="-1">Schedule a Tour</a></li>
														</ul>
													</li>
													<li class="menu-item menu-item-type-custom menu-item-object-custom menu-item-has-children menu-item-23517"><a href="#" class="elementor-item elementor-item-anchor" tabindex="-1">Student Life</a>
														<ul class="sub-menu elementor-nav-menu--dropdown">
															<li class="menu-item menu-item-type-post_type menu-item-object-page menu-item-13640"><a href="https://estudiar.vamtam.com/student-life/" class="elementor-sub-item" tabindex="-1">Overview</a></li>
															<li class="menu-item menu-item-type-post_type menu-item-object-page menu-item-6452"><a href="https://estudiar.vamtam.com/the-campus-experience/" class="elementor-sub-item" tabindex="-1">The Campus Experience</a></li>
															<li class="menu-item menu-item-type-post_type menu-item-object-page menu-item-6451"><a href="https://estudiar.vamtam.com/fitness-athletics/" class="elementor-sub-item" tabindex="-1">Fitness &#038; Athletics</a></li>
															<li class="menu-item menu-item-type-post_type menu-item-object-page menu-item-6450"><a href="https://estudiar.vamtam.com/support-guidance/" class="elementor-sub-item" tabindex="-1">Support &#038; Guidance</a></li>
															<li class="menu-item menu-item-type-post_type menu-item-object-page menu-item-6449"><a href="https://estudiar.vamtam.com/student-activities/" class="elementor-sub-item" tabindex="-1">Student Activities</a></li>
														</ul>
													</li>
												</ul>
											</nav> --}}
										</div>
									</div>
									<div class="elementor-element elementor-element-b90fb0a elementor-widget__width-auto vamtam-popup-toggle  elementor-view-default elementor-widget elementor-widget-icon" data-id="b90fb0a" data-element_type="widget" data-widget_type="icon.default">
										<div class="elementor-widget-container">
											<div class="elementor-icon-wrapper">
												<a class="elementor-icon" href="#elementor-action%3Aaction%3Dpopup%3Aopen%26settings%3DeyJpZCI6Ijk5OCIsInRvZ2dsZSI6ZmFsc2UsImFsaWduX3dpdGhfcGFyZW50IjoiIn0%3D">
													<i aria-hidden="true" class="vamtamtheme- vamtam-theme-menu"></i> </a>
											</div>
										</div>
									</div>
									{{-- <div class="elementor-element elementor-element-a756e73 elementor-widget__width-auto vamtam-popup-toggle  elementor-view-default elementor-widget elementor-widget-icon" data-id="a756e73" data-element_type="widget" data-widget_type="icon.default">
										<div class="elementor-widget-container">
											<div class="elementor-icon-wrapper">
												<a class="elementor-icon" href="#elementor-action%3Aaction%3Dpopup%3Aopen%26settings%3DeyJpZCI6Ijc1OTIiLCJ0b2dnbGUiOmZhbHNlLCJhbGlnbl93aXRoX3BhcmVudCI6IiJ9">
													<i aria-hidden="true" class="vamtamtheme- vamtam-theme-search"></i> </a>
											</div>
										</div>
									</div> --}}
								</div>
							</div>
						</div>
					</div>
				</div>
			</section>
            {{-- Mobile Naviguation --}}
			<section class="elementor-section elementor-top-section elementor-element elementor-element-f8e21ba elementor-section-full_width elementor-hidden-desktop elementor-section-height-default elementor-section-height-default" data-id="f8e21ba" data-element_type="section" data-settings="{&quot;sticky&quot;:&quot;top&quot;,&quot;sticky_on&quot;:[&quot;tablet&quot;],&quot;background_background&quot;:&quot;classic&quot;,&quot;sticky_offset&quot;:0,&quot;sticky_effects_offset&quot;:0}">
				<div class="elementor-container elementor-column-gap-default">
					<div class="elementor-row">
						<div class="elementor-column elementor-col-33 elementor-top-column elementor-element elementor-element-39e3cb3" data-id="39e3cb3" data-element_type="column">
							<div class="elementor-column-wrap elementor-element-populated">
								<div class="elementor-widget-wrap">
									<div class="elementor-element elementor-element-f853794 elementor-widget elementor-widget-theme-site-logo elementor-widget-image" data-id="f853794" data-element_type="widget" data-widget_type="theme-site-logo.default">
										<div class="elementor-widget-container">
											<div class="elementor-image">
												<a href="https://estudiar.vamtam.com/">
													<img width="1" height="1" src="data:image/svg+xml,%3Csvg%20xmlns='http://www.w3.org/2000/svg'%20viewBox='0%200%201%201'%3E%3C/svg%3E" class="attachment-full size-full" alt="" data-lazy-src="https://estudiar.vamtam.com/wp-content/uploads/2020/02/logo.svg" /><noscript><img width="1" height="1" src="https://estudiar.vamtam.com/wp-content/uploads/2020/02/logo.svg" class="attachment-full size-full" alt="" /></noscript> </a>
											</div>
										</div>
									</div>
								</div>
							</div>
						</div>
                        <div class="elementor-element elementor-element-b90fb0a elementor-widget__width-auto vamtam-popup-toggle  elementor-view-default elementor-widget elementor-widget-icon" data-id="b90fb0a" data-element_type="widget" data-widget_type="icon.default">
                            <div class="elementor-widget-container ">
                                <div class="elementor-icon-wrapper">
                                    <a class="elementor-icon" href="#elementor-action%3Aaction%3Dpopup%3Aopen%26settings%3DeyJpZCI6Ijk5OCIsInRvZ2dsZSI6ZmFsc2UsImFsaWduX3dpdGhfcGFyZW50IjoiIn0%3D">
                                        <i aria-hidden="true" class="vamtamtheme- vamtam-theme-menu"></i> </a>
                                </div>
                            </div>
                        </div>
						{{-- <div class="elementor-column elementor-col-33 elementor-top-column elementor-element elementor-element-7b77874" data-id="7b77874" data-element_type="column" data-settings="{&quot;background_background&quot;:&quot;classic&quot;}">
							<div class="elementor-column-wrap elementor-element-populated">
								<div class="elementor-widget-wrap">
									<div class="elementor-element elementor-element-72fe41e elementor-widget-tablet__width-inherit elementor-widget-mobile__width-auto vamtam-popup-toggle  elementor-view-default elementor-widget elementor-widget-icon" data-id="72fe41e" data-element_type="widget" data-widget_type="icon.default">
										<div class="elementor-widget-container">
											<div class="elementor-icon-wrapper">
												<a class="elementor-icon" href="#elementor-action%3Aaction%3Dpopup%3Aopen%26settings%3DeyJpZCI6Ijc1OTIiLCJ0b2dnbGUiOmZhbHNlLCJhbGlnbl93aXRoX3BhcmVudCI6IiJ9">
													<i aria-hidden="true" class="vamtamtheme- vamtam-theme-search"></i> </a>
											</div>
										</div>
									</div>
								</div>
							</div>
						</div> --}}
						<div class="elementor-column elementor-col-33 elementor-top-column elementor-element elementor-element-61b67c5" data-id="61b67c5" data-element_type="column" data-settings="{&quot;background_background&quot;:&quot;classic&quot;}">
							<div class="elementor-column-wrap elementor-element-populated">
								<div class="elementor-widget-wrap">
									<div class="elementor-element elementor-element-4fb067a elementor-nav-menu--stretch elementor-widget-mobile__width-auto vamtam-popup-toggle  elementor-nav-menu__text-align-aside elementor-nav-menu--toggle elementor-nav-menu--burger vamtam-has-mobile-disable-scroll elementor-widget elementor-widget-nav-menu" data-id="4fb067a" data-element_type="widget" data-settings="{&quot;layout&quot;:&quot;dropdown&quot;,&quot;full_width&quot;:&quot;stretch&quot;,&quot;submenu_icon&quot;:{&quot;value&quot;:&quot;&lt;i class=\&quot;fas fa-chevron-down\&quot;&gt;&lt;\/i&gt;&quot;,&quot;library&quot;:&quot;fa-solid&quot;},&quot;toggle&quot;:&quot;burger&quot;}" data-widget_type="nav-menu.default">
										<div class="elementor-widget-container">
											<div class="elementor-menu-toggle" role="button" tabindex="0" aria-label="Menu Toggle" aria-expanded="false">
												<i aria-hidden="true" role="presentation" class="elementor-menu-toggle__icon--open eicon-menu-bar"></i><i aria-hidden="true" role="presentation" class="elementor-menu-toggle__icon--close eicon-close"></i> <span class="elementor-screen-only">Menu</span>
											</div>
											<nav class="elementor-nav-menu--dropdown elementor-nav-menu__container" role="navigation" aria-hidden="true">
												<ul id="menu-2-4fb067a" class="elementor-nav-menu">
													<li class="menu-item menu-item-type-post_type menu-item-object-page current-menu-item page_item page-item-11 current_page_item current-menu-ancestor current-menu-parent current_page_parent current_page_ancestor menu-item-has-children menu-item-8947"><a href="index.html" aria-current="page" class="elementor-item elementor-item-active" tabindex="-1">ACCUEIL</a>
														{{-- <ul class="sub-menu elementor-nav-menu--dropdown">
															<li class="menu-item menu-item-type-post_type menu-item-object-page menu-item-home menu-item-8948"><a href="https://estudiar.vamtam.com/" class="elementor-sub-item" tabindex="-1">Home</a></li>
															<li class="menu-item menu-item-type-post_type menu-item-object-page current-menu-item page_item page-item-11 current_page_item menu-item-8949"><a href="index.html" aria-current="page" class="elementor-sub-item elementor-item-active" tabindex="-1">Home 2</a></li>
														</ul> --}}
													</li>
													<li class="menu-item menu-item-type-custom menu-item-object-custom menu-item-has-children menu-item-23514"><a href="#" class="elementor-item elementor-item-anchor" tabindex="-1">L'ENEAM</a>
														<ul class="sub-menu elementor-nav-menu--dropdown">
															<li class="menu-item menu-item-type-post_type menu-item-object-page menu-item-13637"><a href="https://estudiar.vamtam.com/about-us/" class="elementor-sub-item" tabindex="-1">Historique</a></li>
															<li class="menu-item menu-item-type-post_type menu-item-object-page menu-item-13398"><a href="https://estudiar.vamtam.com/campus-information/" class="elementor-sub-item" tabindex="-1">Vocation et mission</a></li>
															<li class="menu-item menu-item-type-post_type menu-item-object-page menu-item-13225"><a href="https://estudiar.vamtam.com/mission-values/" class="elementor-sub-item" tabindex="-1">Mission &#038; Administration</a></li>
															<li class="menu-item menu-item-type-post_type menu-item-object-page menu-item-6436"><a href="https://estudiar.vamtam.com/history/" class="elementor-sub-item" tabindex="-1">Bibliothèque</a></li>
															<li class="menu-item menu-item-type-post_type menu-item-object-page menu-item-6437"><a href="https://estudiar.vamtam.com/leadership/" class="elementor-sub-item" tabindex="-1">Partenaires</a></li>
															<li class="menu-item menu-item-type-post_type menu-item-object-page menu-item-6437"><a href="https://estudiar.vamtam.com/leadership/" class="elementor-sub-item" tabindex="-1">Nous contacter</a></li>
														</ul>
													</li>
													<li class="menu-item menu-item-type-custom menu-item-object-custom menu-item-has-children menu-item-23515"><a href="#" class="elementor-item elementor-item-anchor" tabindex="-1">FORMATION</a>
														<ul class="sub-menu elementor-nav-menu--dropdown">
															<li class="menu-item menu-item-type-post_type menu-item-object-page menu-item-13638"><a href="https://estudiar.vamtam.com/academics/" class="elementor-sub-item" tabindex="-1">LMD</a></li>
															<li class="menu-item menu-item-type-post_type menu-item-object-page menu-item-6443"><a href="https://estudiar.vamtam.com/undergraduate/" class="elementor-sub-item" tabindex="-1">Les Départements</a></li>
															{{-- <li class="menu-item menu-item-type-post_type menu-item-object-page menu-item-6442"><a href="https://estudiar.vamtam.com/graduate/" class="elementor-sub-item" tabindex="-1">Graduate</a></li>
															<li class="menu-item menu-item-type-post_type menu-item-object-page menu-item-6441"><a href="https://estudiar.vamtam.com/online-education/" class="elementor-sub-item" tabindex="-1">Online Education</a></li>
															<li class="menu-item menu-item-type-post_type menu-item-object-page menu-item-6440"><a href="https://estudiar.vamtam.com/faculty/" class="elementor-sub-item" tabindex="-1">Faculty</a></li> --}}
														</ul>
													</li>
													<li class="menu-item menu-item-type-custom menu-item-object-custom menu-item-has-children menu-item-23516"><a href="#" class="elementor-item elementor-item-anchor" tabindex="-1">RECHERCHES</a>
														<ul class="sub-menu elementor-nav-menu--dropdown">
															<li class="menu-item menu-item-type-post_type menu-item-object-page menu-item-13639"><a href="https://estudiar.vamtam.com/admission-aid/" class="elementor-sub-item" tabindex="-1">CREAM</a></li>
															<li class="menu-item menu-item-type-post_type menu-item-object-page menu-item-6447"><a href="https://estudiar.vamtam.com/how-to-apply/" class="elementor-sub-item" tabindex="-1">Publications</a></li>
															<li class="menu-item menu-item-type-post_type menu-item-object-page menu-item-6446"><a href="https://estudiar.vamtam.com/tuition-fees/" class="elementor-sub-item" tabindex="-1">Doctorants</a></li>
															{{-- <li class="menu-item menu-item-type-post_type menu-item-object-page menu-item-6445"><a href="https://estudiar.vamtam.com/financial-aid/" class="elementor-sub-item" tabindex="-1">Financial Aid</a></li>
															<li class="menu-item menu-item-type-post_type menu-item-object-page menu-item-6444"><a href="https://estudiar.vamtam.com/dates-deadlines/" class="elementor-sub-item" tabindex="-1">Dates &#038; Deadlines</a></li>
															<li class="menu-item menu-item-type-post_type menu-item-object-page menu-item-6448"><a href="https://estudiar.vamtam.com/schedule-a-tour/" class="elementor-sub-item" tabindex="-1">Schedule a Tour</a></li> --}}
														</ul>
													</li>
													<li class="menu-item menu-item-type-custom menu-item-object-custom menu-item-has-children menu-item-23517"><a href="#" class="elementor-item elementor-item-anchor" tabindex="-1">VIE UNIVERSITAIRE</a>
														<ul class="sub-menu elementor-nav-menu--dropdown">
															<li class="menu-item menu-item-type-post_type menu-item-object-page menu-item-13640"><a href="https://estudiar.vamtam.com/student-life/" class="elementor-sub-item" tabindex="-1">BUE</a></li>
															<li class="menu-item menu-item-type-post_type menu-item-object-page menu-item-6452"><a href="https://estudiar.vamtam.com/the-campus-experience/" class="elementor-sub-item" tabindex="-1">BCS</a></li>
															<li class="menu-item menu-item-type-post_type menu-item-object-page menu-item-6452"><a href="https://estudiar.vamtam.com/the-campus-experience/" class="elementor-sub-item" tabindex="-1">COUS-UAC</a></li>
															<li class="menu-item menu-item-type-post_type menu-item-object-page menu-item-6451"><a href="https://estudiar.vamtam.com/fitness-athletics/" class="elementor-sub-item" tabindex="-1">Clubs & Associations</a></li>
															<li class="menu-item menu-item-type-post_type menu-item-object-page menu-item-6450"><a href="https://estudiar.vamtam.com/support-guidance/" class="elementor-sub-item" tabindex="-1">Infirmerie</a></li>
															<li class="menu-item menu-item-type-post_type menu-item-object-page menu-item-6449"><a href="https://estudiar.vamtam.com/student-activities/" class="elementor-sub-item" tabindex="-1">Student Activities</a></li>
														</ul>
													</li>
												</ul>
											</nav>
										</div>
									</div>
								</div>
							</div>
						</div>
					</div>
				</div>
			</section>
		</div>
	</div>
	<div id="page" class="main-container">
		<div id="main-content">
			<div id="sub-header" class="layout-full elementor-page-title">
				<div class="meta-header">
					<div class="limit-wrapper vamtam-box-outer-padding">
						<div class="meta-header-inside">

							<header class="page-header" data-progressive-animation="page-title">
								<h1 itemprop="headline">Home</h1>
							</header>
						</div>
					</div>
				</div>
			</div>
			<div id="main" role="main" class="vamtam-main layout-full">
				<div class="page-wrapper">
					@yield('content')
				</div>
			</div>
		</div>
        
        {{-- Footer --}}
		<div class="footer-wrapper" style="">
			<footer id="main-footer" class="main-footer">
				<div data-elementor-type="footer" data-elementor-id="7459" class="elementor elementor-7459 elementor-location-footer">
					<div class="elementor-section-wrap">
						<section class="elementor-section elementor-top-section elementor-element elementor-element-14e82783 elementor-section-content-middle elementor-section-boxed elementor-section-height-default elementor-section-height-default" data-id="14e82783" data-element_type="section" data-settings="{&quot;background_background&quot;:&quot;classic&quot;}">
							<div class="elementor-container elementor-column-gap-default">
								<div class="elementor-row">
									<div class="elementor-column elementor-col-25 elementor-top-column elementor-element elementor-element-82dcda2" data-id="82dcda2" data-element_type="column">
										<div class="elementor-column-wrap elementor-element-populated">
											<div class="elementor-widget-wrap">
												<div class="elementor-element elementor-element-2886c99 elementor-widget elementor-widget-image" data-id="2886c99" data-element_type="widget" data-settings="{&quot;_animation&quot;:&quot;none&quot;,&quot;_animation_delay&quot;:500,&quot;_animation_tablet&quot;:&quot;none&quot;,&quot;_animation_mobile&quot;:&quot;none&quot;}" data-widget_type="image.default">
													<div class="elementor-widget-container">
														<div class="elementor-image">
															<img width="163" height="43" src="https://estudiar.vamtam.com/wp-content/uploads/2020/11/logo-footer-home2.svg" class="attachment-full size-full entered lazyloaded" alt="" data-lazy-src="https://estudiar.vamtam.com/wp-content/uploads/2020/11/logo-footer-home2.svg" data-ll-status="loaded"><noscript><img width="163" height="43" src="https://estudiar.vamtam.com/wp-content/uploads/2020/11/logo-footer-home2.svg" class="attachment-full size-full" alt="" /></noscript>
														</div>
													</div>
												</div>
												<div class="elementor-element elementor-element-ba52d22 elementor-widget elementor-widget-text-editor" data-id="ba52d22" data-element_type="widget" data-widget_type="text-editor.default">
													<div class="elementor-widget-container">
														<div class="elementor-text-editor elementor-clearfix">
															<p>201 S. Grand Ave., 1st Floor<br>New York City, NY 28020</p>
														</div>
													</div>
												</div>
												<div class="elementor-element elementor-element-cac2bab elementor-widget elementor-widget-text-editor" data-id="cac2bab" data-element_type="widget" data-widget_type="text-editor.default">
													<div class="elementor-widget-container">
														<div class="elementor-text-editor elementor-clearfix">
															<a href="tel:+17722902999">+1 (772) 290-2999</a>
														</div>
													</div>
												</div>
											</div>
										</div>
									</div>
									<div class="elementor-column elementor-col-25 elementor-top-column elementor-element elementor-element-1f40bd71" data-id="1f40bd71" data-element_type="column">
										<div class="elementor-column-wrap elementor-element-populated">
											<div class="elementor-widget-wrap">
												<div class="elementor-element elementor-element-7859fd7 elementor-widget-tablet__width-inherit elementor-widget elementor-widget-heading" data-id="7859fd7" data-element_type="widget" data-widget_type="heading.default">
													<div class="elementor-widget-container">
														<h5 class="elementor-heading-title elementor-size-default">main navigation</h5>
													</div>
												</div>
												<div class="elementor-element elementor-element-241e88d2 elementor-nav-menu__align-left elementor-nav-menu--dropdown-none elementor-widget__width-auto vamtam-has-mobile-disable-scroll elementor-widget elementor-widget-nav-menu" data-id="241e88d2" data-element_type="widget" data-settings="{&quot;layout&quot;:&quot;vertical&quot;,&quot;submenu_icon&quot;:{&quot;value&quot;:&quot;<i class=\&quot;\&quot;><\/i>&quot;,&quot;library&quot;:&quot;&quot;}}" data-widget_type="nav-menu.default">
													<div class="elementor-widget-container">
														<nav migration_allowed="1" migrated="0" role="navigation" class="elementor-nav-menu--main elementor-nav-menu__container elementor-nav-menu--layout-vertical e--pointer-text e--animation-none">
															<ul id="menu-1-241e88d2" class="elementor-nav-menu sm-vertical" data-smartmenus-id="1651934882595136">
																<li class="menu-item menu-item-type-post_type menu-item-object-page menu-item-home menu-item-23524"><a href="https://estudiar.vamtam.com/" class="elementor-item">Home</a></li>
																<li class="menu-item menu-item-type-post_type menu-item-object-page menu-item-23525"><a href="https://estudiar.vamtam.com/about-us/" class="elementor-item">About</a></li>
																<li class="menu-item menu-item-type-post_type menu-item-object-page menu-item-23526"><a href="https://estudiar.vamtam.com/academics/" class="elementor-item">Academics</a></li>
																<li class="menu-item menu-item-type-post_type menu-item-object-page menu-item-23527"><a href="https://estudiar.vamtam.com/admission-aid/" class="elementor-item">Admission</a></li>
																<li class="menu-item menu-item-type-post_type menu-item-object-page menu-item-23528"><a href="https://estudiar.vamtam.com/student-life/" class="elementor-item">Student Life</a></li>
															</ul>
														</nav>
														<div class="elementor-menu-toggle" role="button" tabindex="0" aria-label="Menu Toggle" aria-expanded="false">
															<i aria-hidden="true" role="presentation" class="elementor-menu-toggle__icon--open eicon-menu-bar"></i><i aria-hidden="true" role="presentation" class="elementor-menu-toggle__icon--close eicon-close"></i> <span class="elementor-screen-only">Menu</span>
														</div>
														<nav class="elementor-nav-menu--dropdown elementor-nav-menu__container" role="navigation" aria-hidden="true">
															<ul id="menu-2-241e88d2" class="elementor-nav-menu sm-vertical" data-smartmenus-id="1651934882596317">
																<li class="menu-item menu-item-type-post_type menu-item-object-page menu-item-home menu-item-23524"><a href="https://estudiar.vamtam.com/" class="elementor-item" tabindex="-1">Home</a></li>
																<li class="menu-item menu-item-type-post_type menu-item-object-page menu-item-23525"><a href="https://estudiar.vamtam.com/about-us/" class="elementor-item" tabindex="-1">About</a></li>
																<li class="menu-item menu-item-type-post_type menu-item-object-page menu-item-23526"><a href="https://estudiar.vamtam.com/academics/" class="elementor-item" tabindex="-1">Academics</a></li>
																<li class="menu-item menu-item-type-post_type menu-item-object-page menu-item-23527"><a href="https://estudiar.vamtam.com/admission-aid/" class="elementor-item" tabindex="-1">Admission</a></li>
																<li class="menu-item menu-item-type-post_type menu-item-object-page menu-item-23528"><a href="https://estudiar.vamtam.com/student-life/" class="elementor-item" tabindex="-1">Student Life</a></li>
															</ul>
														</nav>
													</div>
												</div>
											</div>
										</div>
									</div>
									<div class="elementor-column elementor-col-25 elementor-top-column elementor-element elementor-element-393fde4e" data-id="393fde4e" data-element_type="column">
										<div class="elementor-column-wrap elementor-element-populated">
											<div class="elementor-widget-wrap">
												<div class="elementor-element elementor-element-1634a41d elementor-widget-tablet__width-inherit elementor-widget elementor-widget-heading" data-id="1634a41d" data-element_type="widget" data-widget_type="heading.default">
													<div class="elementor-widget-container">
														<h5 class="elementor-heading-title elementor-size-default">Information for</h5>
													</div>
												</div>
												<div class="elementor-element elementor-element-58c75b30 elementor-nav-menu__align-left elementor-nav-menu--dropdown-none elementor-widget__width-auto vamtam-has-mobile-disable-scroll elementor-widget elementor-widget-nav-menu" data-id="58c75b30" data-element_type="widget" data-settings="{&quot;layout&quot;:&quot;vertical&quot;,&quot;submenu_icon&quot;:{&quot;value&quot;:&quot;<i class=\&quot;\&quot;><\/i>&quot;,&quot;library&quot;:&quot;&quot;}}" data-widget_type="nav-menu.default">
													<div class="elementor-widget-container">
														<nav migration_allowed="1" migrated="0" role="navigation" class="elementor-nav-menu--main elementor-nav-menu__container elementor-nav-menu--layout-vertical e--pointer-text e--animation-none">
															<ul id="menu-1-58c75b30" class="elementor-nav-menu sm-vertical" data-smartmenus-id="16519348825978577">
																<li class="menu-item menu-item-type-post_type menu-item-object-page menu-item-14353"><a href="https://estudiar.vamtam.com/how-to-apply/" class="elementor-item">How to Apply</a></li>
																<li class="menu-item menu-item-type-post_type menu-item-object-page menu-item-14352"><a href="https://estudiar.vamtam.com/dates-deadlines/" class="elementor-item">Dates &amp; Deadlines</a></li>
																<li class="menu-item menu-item-type-post_type menu-item-object-page menu-item-14349"><a href="https://estudiar.vamtam.com/student-activities/" class="elementor-item">Student Activities</a></li>
																<li class="menu-item menu-item-type-post_type menu-item-object-page menu-item-14350"><a href="https://estudiar.vamtam.com/support-guidance/" class="elementor-item">Support &amp; Guidance</a></li>
																<li class="menu-item menu-item-type-post_type menu-item-object-page menu-item-14351"><a href="https://estudiar.vamtam.com/schedule-a-tour/" class="elementor-item">Schedule a Tour</a></li>
															</ul>
														</nav>
														<div class="elementor-menu-toggle" role="button" tabindex="0" aria-label="Menu Toggle" aria-expanded="false">
															<i aria-hidden="true" role="presentation" class="elementor-menu-toggle__icon--open eicon-menu-bar"></i><i aria-hidden="true" role="presentation" class="elementor-menu-toggle__icon--close eicon-close"></i> <span class="elementor-screen-only">Menu</span>
														</div>
														<nav class="elementor-nav-menu--dropdown elementor-nav-menu__container" role="navigation" aria-hidden="true">
															<ul id="menu-2-58c75b30" class="elementor-nav-menu sm-vertical" data-smartmenus-id="16519348825986934">
																<li class="menu-item menu-item-type-post_type menu-item-object-page menu-item-14353"><a href="https://estudiar.vamtam.com/how-to-apply/" class="elementor-item" tabindex="-1">How to Apply</a></li>
																<li class="menu-item menu-item-type-post_type menu-item-object-page menu-item-14352"><a href="https://estudiar.vamtam.com/dates-deadlines/" class="elementor-item" tabindex="-1">Dates &amp; Deadlines</a></li>
																<li class="menu-item menu-item-type-post_type menu-item-object-page menu-item-14349"><a href="https://estudiar.vamtam.com/student-activities/" class="elementor-item" tabindex="-1">Student Activities</a></li>
																<li class="menu-item menu-item-type-post_type menu-item-object-page menu-item-14350"><a href="https://estudiar.vamtam.com/support-guidance/" class="elementor-item" tabindex="-1">Support &amp; Guidance</a></li>
																<li class="menu-item menu-item-type-post_type menu-item-object-page menu-item-14351"><a href="https://estudiar.vamtam.com/schedule-a-tour/" class="elementor-item" tabindex="-1">Schedule a Tour</a></li>
															</ul>
														</nav>
													</div>
												</div>
											</div>
										</div>
									</div>
									<div class="elementor-column elementor-col-25 elementor-top-column elementor-element elementor-element-c8b9227" data-id="c8b9227" data-element_type="column">
										<div class="elementor-column-wrap elementor-element-populated">
											<div class="elementor-widget-wrap">
												<div class="elementor-element elementor-element-59ac9477 elementor-widget-tablet__width-inherit elementor-widget elementor-widget-heading" data-id="59ac9477" data-element_type="widget" data-widget_type="heading.default">
													<div class="elementor-widget-container">
														<h5 class="elementor-heading-title elementor-size-default">quick links</h5>
													</div>
												</div>
												<div class="elementor-element elementor-element-1e1d80ea elementor-nav-menu__align-left elementor-nav-menu--dropdown-none elementor-widget__width-auto vamtam-has-mobile-disable-scroll elementor-widget elementor-widget-nav-menu" data-id="1e1d80ea" data-element_type="widget" data-settings="{&quot;layout&quot;:&quot;vertical&quot;,&quot;submenu_icon&quot;:{&quot;value&quot;:&quot;<i class=\&quot;\&quot;><\/i>&quot;,&quot;library&quot;:&quot;&quot;}}" data-widget_type="nav-menu.default">
													<div class="elementor-widget-container">
														<nav migration_allowed="1" migrated="0" role="navigation" class="elementor-nav-menu--main elementor-nav-menu__container elementor-nav-menu--layout-vertical e--pointer-text e--animation-none">
															<ul id="menu-1-1e1d80ea" class="elementor-nav-menu sm-vertical" data-smartmenus-id="1651934882601321">
																<li class="menu-item menu-item-type-post_type menu-item-object-page menu-item-14354"><a href="https://estudiar.vamtam.com/apply-form/" class="elementor-item">Apply Now</a></li>
																<li class="menu-item menu-item-type-post_type menu-item-object-page menu-item-6331"><a href="https://estudiar.vamtam.com/blog/" class="elementor-item">Blog</a></li>
																<li class="menu-item menu-item-type-post_type menu-item-object-page menu-item-14356"><a href="https://estudiar.vamtam.com/teachers/" class="elementor-item">Teachers</a></li>
																<li class="menu-item menu-item-type-post_type menu-item-object-page current-menu-item page_item page-item-6291 current_page_item menu-item-14355"><a href="https://estudiar.vamtam.com/alumni-club/" aria-current="page" class="elementor-item elementor-item-active">Alumni Club</a></li>
															</ul>
														</nav>
														<div class="elementor-menu-toggle" role="button" tabindex="0" aria-label="Menu Toggle" aria-expanded="false">
															<i aria-hidden="true" role="presentation" class="elementor-menu-toggle__icon--open eicon-menu-bar"></i><i aria-hidden="true" role="presentation" class="elementor-menu-toggle__icon--close eicon-close"></i> <span class="elementor-screen-only">Menu</span>
														</div>
														<nav class="elementor-nav-menu--dropdown elementor-nav-menu__container" role="navigation" aria-hidden="true">
															<ul id="menu-2-1e1d80ea" class="elementor-nav-menu sm-vertical" data-smartmenus-id="16519348826017773">
																<li class="menu-item menu-item-type-post_type menu-item-object-page menu-item-14354"><a href="https://estudiar.vamtam.com/apply-form/" class="elementor-item" tabindex="-1">Apply Now</a></li>
																<li class="menu-item menu-item-type-post_type menu-item-object-page menu-item-6331"><a href="https://estudiar.vamtam.com/blog/" class="elementor-item" tabindex="-1">Blog</a></li>
																<li class="menu-item menu-item-type-post_type menu-item-object-page menu-item-14356"><a href="https://estudiar.vamtam.com/teachers/" class="elementor-item" tabindex="-1">Teachers</a></li>
																<li class="menu-item menu-item-type-post_type menu-item-object-page current-menu-item page_item page-item-6291 current_page_item menu-item-14355"><a href="https://estudiar.vamtam.com/alumni-club/" aria-current="page" class="elementor-item elementor-item-active" tabindex="-1">Alumni Club</a></li>
															</ul>
														</nav>
													</div>
												</div>
											</div>
										</div>
									</div>
								</div>
							</div>
						</section>
						<section class="elementor-section elementor-top-section elementor-element elementor-element-f289e74 elementor-section-boxed elementor-section-height-default elementor-section-height-default" data-id="f289e74" data-element_type="section" data-settings="{&quot;background_background&quot;:&quot;classic&quot;}">
							<div class="elementor-container elementor-column-gap-default">
								<div class="elementor-row">
									<div class="elementor-column elementor-col-100 elementor-top-column elementor-element elementor-element-3f107720 animated-fast" data-id="3f107720" data-element_type="column" data-settings="{&quot;animation&quot;:&quot;none&quot;}">
										<div class="elementor-column-wrap elementor-element-populated">
											<div class="elementor-widget-wrap">
												<div class="elementor-element elementor-element-13e13e0c elementor-shape-circle e-grid-align-mobile-center elementor-grid-0 e-grid-align-center elementor-widget elementor-widget-social-icons animated fadeInUp" data-id="13e13e0c" data-element_type="widget" data-settings="{&quot;_animation&quot;:&quot;fadeInUp&quot;,&quot;_animation_tablet&quot;:&quot;none&quot;,&quot;_animation_mobile&quot;:&quot;none&quot;}" data-widget_type="social-icons.default">
													<div class="elementor-widget-container">
														<div class="elementor-social-icons-wrapper elementor-grid">
															<span class="elementor-grid-item">
																<a class="elementor-icon elementor-social-icon elementor-social-icon-facebook elementor-animation-shrink elementor-repeater-item-864b621" href="https://www.facebook.com/" target="_blank">
																	<span class="elementor-screen-only">Facebook</span>
																	<i class="fab fa-facebook"></i> </a>
															</span>
															<span class="elementor-grid-item">
																<a class="elementor-icon elementor-social-icon elementor-social-icon-twitter elementor-animation-shrink elementor-repeater-item-7bbf703" href="http://twitter.com" target="_blank">
																	<span class="elementor-screen-only">Twitter</span>
																	<i class="fab fa-twitter"></i> </a>
															</span>
															<span class="elementor-grid-item">
																<a class="elementor-icon elementor-social-icon elementor-social-icon-linkedin elementor-animation-shrink elementor-repeater-item-8a43217" href="https://www.linkedin.com/" target="_blank">
																	<span class="elementor-screen-only">Linkedin</span>
																	<i class="fab fa-linkedin"></i> </a>
															</span>
															<span class="elementor-grid-item">
																<a class="elementor-icon elementor-social-icon elementor-social-icon-youtube elementor-animation-shrink elementor-repeater-item-b8d7776" href="https://www.youtube.com/" target="_blank">
																	<span class="elementor-screen-only">Youtube</span>
																	<i class="fab fa-youtube"></i> </a>
															</span>
															<span class="elementor-grid-item">
																<a class="elementor-icon elementor-social-icon elementor-social-icon-instagram elementor-animation-shrink elementor-repeater-item-b279348" href="https://www.instagram.com/" target="_blank">
																	<span class="elementor-screen-only">Instagram</span>
																	<i class="fab fa-instagram"></i> </a>
															</span>
														</div>
													</div>
												</div>
											</div>
										</div>
									</div>
								</div>
							</div>
						</section>
						<section class="elementor-section elementor-top-section elementor-element elementor-element-5eeb16a2 elementor-section-boxed elementor-section-height-default elementor-section-height-default" data-id="5eeb16a2" data-element_type="section" data-settings="{&quot;background_background&quot;:&quot;classic&quot;}">
							<div class="elementor-container elementor-column-gap-default">
								<div class="elementor-row">
									<div class="elementor-column elementor-col-50 elementor-top-column elementor-element elementor-element-b82fa0e" data-id="b82fa0e" data-element_type="column">
										<div class="elementor-column-wrap elementor-element-populated">
											<div class="elementor-widget-wrap">
												<div class="elementor-element elementor-element-773312c elementor-widget__width-auto elementor-widget elementor-widget-text-editor" data-id="773312c" data-element_type="widget" data-widget_type="text-editor.default">
													<div class="elementor-widget-container">
														<div class="elementor-text-editor elementor-clearfix">
															<p>Copyright © 2022 <a href="https://vamtam.com" target="_blank" rel="noopener">Vamtam Themes</a>. All rights reserved.</p>
														</div>
													</div>
												</div>
											</div>
										</div>
									</div>
									<div class="elementor-column elementor-col-50 elementor-top-column elementor-element elementor-element-261cc2b" data-id="261cc2b" data-element_type="column">
										<div class="elementor-column-wrap elementor-element-populated">
											<div class="elementor-widget-wrap">
												<div class="elementor-element elementor-element-3ed26a20 elementor-align-left elementor-widget__width-auto elementor-widget elementor-widget-button" data-id="3ed26a20" data-element_type="widget" data-widget_type="button.default">
													<div class="elementor-widget-container">
														<div class="elementor-button-wrapper">
															<a href="/support-guidance/" class="elementor-button-link elementor-button elementor-size-sm" role="button">
																<span class="elementor-button-content-wrapper">
																	<span class="elementor-button-text">Cookies</span>
																</span>
															</a>
														</div>
													</div>
												</div>
												<div class="elementor-element elementor-element-33c39548 elementor-align-left elementor-widget__width-auto elementor-widget elementor-widget-button" data-id="33c39548" data-element_type="widget" data-widget_type="button.default">
													<div class="elementor-widget-container">
														<div class="elementor-button-wrapper">
															<a href="/support-guidance/" class="elementor-button-link elementor-button elementor-size-sm" role="button">
																<span class="elementor-button-content-wrapper">
																	<span class="elementor-button-text">Terms &amp; Conditions</span>
																</span>
															</a>
														</div>
													</div>
												</div>
												<div class="elementor-element elementor-element-fde0c6 elementor-align-left elementor-widget__width-auto elementor-widget elementor-widget-button" data-id="fde0c6" data-element_type="widget" data-widget_type="button.default">
													<div class="elementor-widget-container">
														<div class="elementor-button-wrapper">
															<a href="/support-guidance/" class="elementor-button-link elementor-button elementor-size-sm" role="button">
																<span class="elementor-button-content-wrapper">
																	<span class="elementor-button-text">Privacy Policy</span>
																</span>
															</a>
														</div>
													</div>
												</div>
											</div>
										</div>
									</div>
								</div>
							</div>
						</section>
					</div>
				</div>
			</footer>
		</div>

		{{-- <div class="footer-wrapper" style="">
			<footer id="main-footer" class="main-footer">
				<div data-elementor-type="footer" data-elementor-id="206" class="elementor elementor-206 elementor-location-footer">
					<div class="elementor-section-wrap">
						<section class="elementor-section elementor-top-section elementor-element elementor-element-fa86cf9 elementor-section-content-middle elementor-section-boxed elementor-section-height-default elementor-section-height-default" data-id="fa86cf9" data-element_type="section">
							<div class="elementor-container elementor-column-gap-default">
								<div class="elementor-row">
									<div class="elementor-column elementor-col-25 elementor-top-column elementor-element elementor-element-65448a2" data-id="65448a2" data-element_type="column">
										<div class="elementor-column-wrap elementor-element-populated">
											<div class="elementor-widget-wrap">
												<div class="elementor-element elementor-element-a133bad elementor-widget-tablet__width-auto elementor-widget elementor-widget-heading" data-id="a133bad" data-element_type="widget" data-widget_type="heading.default">
													<div class="elementor-widget-container">
														<h5 class="elementor-heading-title elementor-size-default">main navigation</h5>
													</div>
												</div>
												<div class="elementor-element elementor-element-c09ad1a elementor-nav-menu__align-left elementor-nav-menu--dropdown-none vamtam-has-mobile-disable-scroll elementor-widget elementor-widget-nav-menu" data-id="c09ad1a" data-element_type="widget" data-settings="{&quot;layout&quot;:&quot;vertical&quot;,&quot;submenu_icon&quot;:{&quot;value&quot;:&quot;&lt;i class=\&quot;\&quot;&gt;&lt;\/i&gt;&quot;,&quot;library&quot;:&quot;&quot;}}" data-widget_type="nav-menu.default">
													<div class="elementor-widget-container">
														<nav migration_allowed="1" migrated="0" role="navigation" class="elementor-nav-menu--main elementor-nav-menu__container elementor-nav-menu--layout-vertical e--pointer-text e--animation-none">
															<ul id="menu-1-c09ad1a" class="elementor-nav-menu sm-vertical">
																<li class="menu-item menu-item-type-post_type menu-item-object-page menu-item-home menu-item-23524"><a href="https://estudiar.vamtam.com/" class="elementor-item">Home</a></li>
																<li class="menu-item menu-item-type-post_type menu-item-object-page menu-item-23525"><a href="https://estudiar.vamtam.com/about-us/" class="elementor-item">About</a></li>
																<li class="menu-item menu-item-type-post_type menu-item-object-page menu-item-23526"><a href="https://estudiar.vamtam.com/academics/" class="elementor-item">Academics</a></li>
																<li class="menu-item menu-item-type-post_type menu-item-object-page menu-item-23527"><a href="https://estudiar.vamtam.com/admission-aid/" class="elementor-item">Admission</a></li>
																<li class="menu-item menu-item-type-post_type menu-item-object-page menu-item-23528"><a href="https://estudiar.vamtam.com/student-life/" class="elementor-item">Student Life</a></li>
															</ul>
														</nav>
														<div class="elementor-menu-toggle" role="button" tabindex="0" aria-label="Menu Toggle" aria-expanded="false">
															<i aria-hidden="true" role="presentation" class="elementor-menu-toggle__icon--open eicon-menu-bar"></i><i aria-hidden="true" role="presentation" class="elementor-menu-toggle__icon--close eicon-close"></i> <span class="elementor-screen-only">Menu</span>
														</div>
														<nav class="elementor-nav-menu--dropdown elementor-nav-menu__container" role="navigation" aria-hidden="true">
															<ul id="menu-2-c09ad1a" class="elementor-nav-menu sm-vertical">
																<li class="menu-item menu-item-type-post_type menu-item-object-page menu-item-home menu-item-23524"><a href="https://estudiar.vamtam.com/" class="elementor-item" tabindex="-1">Home</a></li>
																<li class="menu-item menu-item-type-post_type menu-item-object-page menu-item-23525"><a href="https://estudiar.vamtam.com/about-us/" class="elementor-item" tabindex="-1">About</a></li>
																<li class="menu-item menu-item-type-post_type menu-item-object-page menu-item-23526"><a href="https://estudiar.vamtam.com/academics/" class="elementor-item" tabindex="-1">Academics</a></li>
																<li class="menu-item menu-item-type-post_type menu-item-object-page menu-item-23527"><a href="https://estudiar.vamtam.com/admission-aid/" class="elementor-item" tabindex="-1">Admission</a></li>
																<li class="menu-item menu-item-type-post_type menu-item-object-page menu-item-23528"><a href="https://estudiar.vamtam.com/student-life/" class="elementor-item" tabindex="-1">Student Life</a></li>
															</ul>
														</nav>
													</div>
												</div>
											</div>
										</div>
									</div>
									<div class="elementor-column elementor-col-25 elementor-top-column elementor-element elementor-element-8a0ddf1" data-id="8a0ddf1" data-element_type="column">
										<div class="elementor-column-wrap elementor-element-populated">
											<div class="elementor-widget-wrap">
												<div class="elementor-element elementor-element-e10af41 elementor-widget-tablet__width-auto elementor-widget elementor-widget-heading" data-id="e10af41" data-element_type="widget" data-widget_type="heading.default">
													<div class="elementor-widget-container">
														<h5 class="elementor-heading-title elementor-size-default">Information for</h5>
													</div>
												</div>
												<div class="elementor-element elementor-element-2017bfa elementor-nav-menu__align-left elementor-nav-menu--dropdown-none elementor-widget__width-inherit vamtam-has-mobile-disable-scroll elementor-widget elementor-widget-nav-menu" data-id="2017bfa" data-element_type="widget" data-settings="{&quot;layout&quot;:&quot;vertical&quot;,&quot;submenu_icon&quot;:{&quot;value&quot;:&quot;&lt;i class=\&quot;\&quot;&gt;&lt;\/i&gt;&quot;,&quot;library&quot;:&quot;&quot;}}" data-widget_type="nav-menu.default">
													<div class="elementor-widget-container">
														<nav migration_allowed="1" migrated="0" role="navigation" class="elementor-nav-menu--main elementor-nav-menu__container elementor-nav-menu--layout-vertical e--pointer-text e--animation-none">
															<ul id="menu-1-2017bfa" class="elementor-nav-menu sm-vertical">
																<li class="menu-item menu-item-type-post_type menu-item-object-page menu-item-14353"><a href="https://estudiar.vamtam.com/how-to-apply/" class="elementor-item">How to Apply</a></li>
																<li class="menu-item menu-item-type-post_type menu-item-object-page menu-item-14352"><a href="https://estudiar.vamtam.com/dates-deadlines/" class="elementor-item">Dates &#038; Deadlines</a></li>
																<li class="menu-item menu-item-type-post_type menu-item-object-page menu-item-14349"><a href="https://estudiar.vamtam.com/student-activities/" class="elementor-item">Student Activities</a></li>
																<li class="menu-item menu-item-type-post_type menu-item-object-page menu-item-14350"><a href="https://estudiar.vamtam.com/support-guidance/" class="elementor-item">Support &#038; Guidance</a></li>
																<li class="menu-item menu-item-type-post_type menu-item-object-page menu-item-14351"><a href="https://estudiar.vamtam.com/schedule-a-tour/" class="elementor-item">Schedule a Tour</a></li>
															</ul>
														</nav>
														<div class="elementor-menu-toggle" role="button" tabindex="0" aria-label="Menu Toggle" aria-expanded="false">
															<i aria-hidden="true" role="presentation" class="elementor-menu-toggle__icon--open eicon-menu-bar"></i><i aria-hidden="true" role="presentation" class="elementor-menu-toggle__icon--close eicon-close"></i> <span class="elementor-screen-only">Menu</span>
														</div>
														<nav class="elementor-nav-menu--dropdown elementor-nav-menu__container" role="navigation" aria-hidden="true">
															<ul id="menu-2-2017bfa" class="elementor-nav-menu sm-vertical">
																<li class="menu-item menu-item-type-post_type menu-item-object-page menu-item-14353"><a href="https://estudiar.vamtam.com/how-to-apply/" class="elementor-item" tabindex="-1">How to Apply</a></li>
																<li class="menu-item menu-item-type-post_type menu-item-object-page menu-item-14352"><a href="https://estudiar.vamtam.com/dates-deadlines/" class="elementor-item" tabindex="-1">Dates &#038; Deadlines</a></li>
																<li class="menu-item menu-item-type-post_type menu-item-object-page menu-item-14349"><a href="https://estudiar.vamtam.com/student-activities/" class="elementor-item" tabindex="-1">Student Activities</a></li>
																<li class="menu-item menu-item-type-post_type menu-item-object-page menu-item-14350"><a href="https://estudiar.vamtam.com/support-guidance/" class="elementor-item" tabindex="-1">Support &#038; Guidance</a></li>
																<li class="menu-item menu-item-type-post_type menu-item-object-page menu-item-14351"><a href="https://estudiar.vamtam.com/schedule-a-tour/" class="elementor-item" tabindex="-1">Schedule a Tour</a></li>
															</ul>
														</nav>
													</div>
												</div>
											</div>
										</div>
									</div>
									<div class="elementor-column elementor-col-25 elementor-top-column elementor-element elementor-element-ff4297b" data-id="ff4297b" data-element_type="column">
										<div class="elementor-column-wrap elementor-element-populated">
											<div class="elementor-widget-wrap">
												<div class="elementor-element elementor-element-05d2219 elementor-widget-tablet__width-inherit elementor-widget elementor-widget-heading" data-id="05d2219" data-element_type="widget" data-widget_type="heading.default">
													<div class="elementor-widget-container">
														<h5 class="elementor-heading-title elementor-size-default">quick links</h5>
													</div>
												</div>
												<div class="elementor-element elementor-element-1ff8f01 elementor-nav-menu__align-left elementor-nav-menu--dropdown-none elementor-widget__width-inherit vamtam-has-mobile-disable-scroll elementor-widget elementor-widget-nav-menu" data-id="1ff8f01" data-element_type="widget" data-settings="{&quot;layout&quot;:&quot;vertical&quot;,&quot;submenu_icon&quot;:{&quot;value&quot;:&quot;&lt;i class=\&quot;\&quot;&gt;&lt;\/i&gt;&quot;,&quot;library&quot;:&quot;&quot;}}" data-widget_type="nav-menu.default">
													<div class="elementor-widget-container">
														<nav migration_allowed="1" migrated="0" role="navigation" class="elementor-nav-menu--main elementor-nav-menu__container elementor-nav-menu--layout-vertical e--pointer-text e--animation-none">
															<ul id="menu-1-1ff8f01" class="elementor-nav-menu sm-vertical">
																<li class="menu-item menu-item-type-post_type menu-item-object-page menu-item-14354"><a href="https://estudiar.vamtam.com/apply-form/" class="elementor-item">Apply Now</a></li>
																<li class="menu-item menu-item-type-post_type menu-item-object-page menu-item-6331"><a href="https://estudiar.vamtam.com/blog/" class="elementor-item">Blog</a></li>
																<li class="menu-item menu-item-type-post_type menu-item-object-page menu-item-14356"><a href="https://estudiar.vamtam.com/teachers/" class="elementor-item">Teachers</a></li>
																<li class="menu-item menu-item-type-post_type menu-item-object-page menu-item-14355"><a href="https://estudiar.vamtam.com/alumni-club/" class="elementor-item">Alumni Club</a></li>
															</ul>
														</nav>
														<div class="elementor-menu-toggle" role="button" tabindex="0" aria-label="Menu Toggle" aria-expanded="false">
															<i aria-hidden="true" role="presentation" class="elementor-menu-toggle__icon--open eicon-menu-bar"></i><i aria-hidden="true" role="presentation" class="elementor-menu-toggle__icon--close eicon-close"></i> <span class="elementor-screen-only">Menu</span>
														</div>
														<nav class="elementor-nav-menu--dropdown elementor-nav-menu__container" role="navigation" aria-hidden="true">
															<ul id="menu-2-1ff8f01" class="elementor-nav-menu sm-vertical">
																<li class="menu-item menu-item-type-post_type menu-item-object-page menu-item-14354"><a href="https://estudiar.vamtam.com/apply-form/" class="elementor-item" tabindex="-1">Apply Now</a></li>
																<li class="menu-item menu-item-type-post_type menu-item-object-page menu-item-6331"><a href="https://estudiar.vamtam.com/blog/" class="elementor-item" tabindex="-1">Blog</a></li>
																<li class="menu-item menu-item-type-post_type menu-item-object-page menu-item-14356"><a href="https://estudiar.vamtam.com/teachers/" class="elementor-item" tabindex="-1">Teachers</a></li>
																<li class="menu-item menu-item-type-post_type menu-item-object-page menu-item-14355"><a href="https://estudiar.vamtam.com/alumni-club/" class="elementor-item" tabindex="-1">Alumni Club</a></li>
															</ul>
														</nav>
													</div>
												</div>
											</div>
										</div>
									</div>
									<div class="elementor-column elementor-col-25 elementor-top-column elementor-element elementor-element-ded2944" data-id="ded2944" data-element_type="column">
										<div class="elementor-column-wrap elementor-element-populated">
											<div class="elementor-widget-wrap">
												<div class="elementor-element elementor-element-aa983d8 elementor-invisible elementor-widget elementor-widget-image" data-id="aa983d8" data-element_type="widget" data-settings="{&quot;_animation&quot;:&quot;fadeIn&quot;,&quot;_animation_tablet&quot;:&quot;none&quot;,&quot;_animation_mobile&quot;:&quot;none&quot;}" data-widget_type="image.default">
													<div class="elementor-widget-container">
														<div class="elementor-image">
															<img width="163" height="48" src="data:image/svg+xml,%3Csvg%20xmlns='http://www.w3.org/2000/svg'%20viewBox='0%200%20163%2048'%3E%3C/svg%3E" class="attachment-full size-full" alt="" data-lazy-src="https://estudiar.vamtam.com/wp-content/uploads/2020/11/logo-footer-home1.svg" /><noscript><img width="163" height="48" src="https://estudiar.vamtam.com/wp-content/uploads/2020/11/logo-footer-home1.svg" class="attachment-full size-full" alt="" /></noscript>
														</div>
													</div>
												</div>
												<div class="elementor-element elementor-element-697b84b elementor-widget elementor-widget-text-editor" data-id="697b84b" data-element_type="widget" data-widget_type="text-editor.default">
													<div class="elementor-widget-container">
														<div class="elementor-text-editor elementor-clearfix">
															<p>201 S. Grand Ave., 1st Floor<br>New York City, NY 28020</p>
														</div>
													</div>
												</div>
												<div class="elementor-element elementor-element-3991512 elementor-widget elementor-widget-text-editor" data-id="3991512" data-element_type="widget" data-widget_type="text-editor.default">
													<div class="elementor-widget-container">
														<div class="elementor-text-editor elementor-clearfix">
															<p><a href="callto: +1 (772) 290-2999">+1 (772) 290-2999</a></p>
														</div>
													</div>
												</div>
											</div>
										</div>
									</div>
								</div>
							</div>
						</section>
						<section class="elementor-section elementor-top-section elementor-element elementor-element-c93062f elementor-section-boxed elementor-section-height-default elementor-section-height-default" data-id="c93062f" data-element_type="section">
							<div class="elementor-container elementor-column-gap-default">
								<div class="elementor-row">
									<div class="elementor-column elementor-col-100 elementor-top-column elementor-element elementor-element-adf19d3" data-id="adf19d3" data-element_type="column">
										<div class="elementor-column-wrap elementor-element-populated">
											<div class="elementor-widget-wrap">
												<div class="elementor-element elementor-element-5610e97 elementor-shape-circle elementor-grid-mobile-0 e-grid-align-mobile-center e-grid-align-tablet-left elementor-grid-0 e-grid-align-center elementor-invisible elementor-widget elementor-widget-social-icons" data-id="5610e97" data-element_type="widget" data-settings="{&quot;_animation&quot;:&quot;fadeInUp&quot;,&quot;_animation_tablet&quot;:&quot;none&quot;,&quot;_animation_mobile&quot;:&quot;none&quot;}" data-widget_type="social-icons.default">
													<div class="elementor-widget-container">
														<div class="elementor-social-icons-wrapper elementor-grid">
															<span class="elementor-grid-item">
																<a class="elementor-icon elementor-social-icon elementor-social-icon-facebook elementor-animation-shrink elementor-repeater-item-864b621" href="https://www.facebook.com/" target="_blank">
																	<span class="elementor-screen-only">Facebook</span>
																	<i class="fab fa-facebook"></i> </a>
															</span>
															<span class="elementor-grid-item">
																<a class="elementor-icon elementor-social-icon elementor-social-icon-twitter elementor-animation-shrink elementor-repeater-item-7bbf703" href="http://twitter.com/" target="_blank">
																	<span class="elementor-screen-only">Twitter</span>
																	<i class="fab fa-twitter"></i> </a>
															</span>
															<span class="elementor-grid-item">
																<a class="elementor-icon elementor-social-icon elementor-social-icon-linkedin elementor-animation-shrink elementor-repeater-item-8a43217" href="https://www.linkedin.com/" target="_blank">
																	<span class="elementor-screen-only">Linkedin</span>
																	<i class="fab fa-linkedin"></i> </a>
															</span>
															<span class="elementor-grid-item">
																<a class="elementor-icon elementor-social-icon elementor-social-icon-youtube elementor-animation-shrink elementor-repeater-item-b8d7776" href="https://www.linkedin.com/" target="_blank">
																	<span class="elementor-screen-only">Youtube</span>
																	<i class="fab fa-youtube"></i> </a>
															</span>
															<span class="elementor-grid-item">
																<a class="elementor-icon elementor-social-icon elementor-social-icon-instagram elementor-animation-shrink elementor-repeater-item-b279348" href="https://www.instagram.com/" target="_blank">
																	<span class="elementor-screen-only">Instagram</span>
																	<i class="fab fa-instagram"></i> </a>
															</span>
														</div>
													</div>
												</div>
											</div>
										</div>
									</div>
								</div>
							</div>
						</section>
						<section class="elementor-section elementor-top-section elementor-element elementor-element-ed295cd elementor-section-boxed elementor-section-height-default elementor-section-height-default" data-id="ed295cd" data-element_type="section" data-settings="{&quot;background_background&quot;:&quot;classic&quot;}">
							<div class="elementor-container elementor-column-gap-default">
								<div class="elementor-row">
									<div class="elementor-column elementor-col-50 elementor-top-column elementor-element elementor-element-c939005" data-id="c939005" data-element_type="column">
										<div class="elementor-column-wrap elementor-element-populated">
											<div class="elementor-widget-wrap">
												<div class="elementor-element elementor-element-3472c93 elementor-widget__width-auto elementor-widget elementor-widget-text-editor" data-id="3472c93" data-element_type="widget" data-widget_type="text-editor.default">
													<div class="elementor-widget-container">
														<div class="elementor-text-editor elementor-clearfix">
															<p>Copyright © 2022 <a href="https://vamtam.com/" target="_blank" rel="noopener">Vamtam Themes</a>. All rights reserved.</p>
														</div>
													</div>
												</div>
											</div>
										</div>
									</div>
									<div class="elementor-column elementor-col-50 elementor-top-column elementor-element elementor-element-22c90ad" data-id="22c90ad" data-element_type="column">
										<div class="elementor-column-wrap elementor-element-populated">
											<div class="elementor-widget-wrap">
												<div class="elementor-element elementor-element-9c1b7bc elementor-align-left elementor-widget__width-auto elementor-widget elementor-widget-button" data-id="9c1b7bc" data-element_type="widget" data-widget_type="button.default">
													<div class="elementor-widget-container">
														<div class="elementor-button-wrapper">
															<a href="https://estudiar.vamtam.com/support-guidance/" class="elementor-button-link elementor-button elementor-size-sm" role="button">
																<span class="elementor-button-content-wrapper">
																	<span class="elementor-button-text">Cookies</span>
																</span>
															</a>
														</div>
													</div>
												</div>
												<div class="elementor-element elementor-element-1a4b1c8 elementor-align-left elementor-widget__width-auto elementor-widget elementor-widget-button" data-id="1a4b1c8" data-element_type="widget" data-widget_type="button.default">
													<div class="elementor-widget-container">
														<div class="elementor-button-wrapper">
															<a href="https://estudiar.vamtam.com/support-guidance/" class="elementor-button-link elementor-button elementor-size-sm" role="button">
																<span class="elementor-button-content-wrapper">
																	<span class="elementor-button-text">Terms & Conditions</span>
																</span>
															</a>
														</div>
													</div>
												</div>
												<div class="elementor-element elementor-element-b714e20 elementor-align-left elementor-widget__width-auto elementor-widget elementor-widget-button" data-id="b714e20" data-element_type="widget" data-widget_type="button.default">
													<div class="elementor-widget-container">
														<div class="elementor-button-wrapper">
															<a href="https://estudiar.vamtam.com/support-guidance/" class="elementor-button-link elementor-button elementor-size-sm" role="button">
																<span class="elementor-button-content-wrapper">
																	<span class="elementor-button-text">Privacy Policy</span>
																</span>
															</a>
														</div>
													</div>
												</div>
											</div>
										</div>
									</div>
								</div>
							</div>
						</section>
					</div>
				</div>
			</footer>
		</div> --}}
	</div>

    {{-- Bouton pour scroller vers le haut --}}
	<div id="scroll-to-top" class="vamtam-scroll-to-top icon"><svg xmlns="http://www.w3.org/2000/svg" width="32" height="32" viewBox="0 0 32 32">
			<path d="M15.098 8.344L.678 21.164C.081 21.694 0 22.645.5 23.279c.499.638 1.385.725 1.983.193l13.518-12.018 13.516 12.02c.6.53 1.486.445 1.985-.193s.419-1.585-.178-2.115L16.906 8.345c-.263-.234-.584-.351-.905-.351s-.641.118-.902.35z" />
		</svg></div>

        {{-- Liens secondaires --}}
	<div data-elementor-type="popup" data-elementor-id="998" class="elementor elementor-998 elementor-location-popup" data-elementor-settings="{&quot;entrance_animation&quot;:&quot;slideInDown&quot;,&quot;exit_animation&quot;:&quot;fadeIn&quot;,&quot;entrance_animation_duration&quot;:{&quot;unit&quot;:&quot;px&quot;,&quot;size&quot;:0.2,&quot;sizes&quot;:[]},&quot;prevent_scroll&quot;:&quot;yes&quot;,&quot;avoid_multiple_popups&quot;:&quot;yes&quot;,&quot;timing&quot;:[]}">
		<div class="elementor-section-wrap">
			<section class="elementor-section elementor-top-section elementor-element elementor-element-f14b095 elementor-section-height-min-height elementor-section-boxed elementor-section-height-default elementor-section-items-middle" data-id="f14b095" data-element_type="section" data-settings="{&quot;background_background&quot;:&quot;classic&quot;}">
				<div class="elementor-container elementor-column-gap-default">
					<div class="elementor-row">
						<div class="elementor-column elementor-col-100 elementor-top-column elementor-element elementor-element-9cfa193" data-id="9cfa193" data-element_type="column">
							<div class="elementor-column-wrap">
								<div class="elementor-widget-wrap">
								</div>
							</div>
						</div>
					</div>
				</div>
			</section>
			<section class="elementor-section elementor-top-section elementor-element elementor-element-6372a387 elementor-section-full_width elementor-section-height-default elementor-section-height-default" data-id="6372a387" data-element_type="section" data-settings="{&quot;background_background&quot;:&quot;classic&quot;}">
				<div class="elementor-container elementor-column-gap-default">
					<div class="elementor-row">
						<div class="elementor-column elementor-col-25 elementor-top-column elementor-element elementor-element-7b686052" data-id="7b686052" data-element_type="column">
							<div class="elementor-column-wrap elementor-element-populated">
								<div class="elementor-widget-wrap">
									<div class="elementor-element elementor-element-343e4bcf elementor-widget elementor-widget-heading" data-id="343e4bcf" data-element_type="widget" data-widget_type="heading.default">
										<div class="elementor-widget-container">
											<h4 class="elementor-heading-title elementor-size-default">Giving</h4>
										</div>
									</div>
									<div class="elementor-element elementor-element-10144f40 elementor-widget elementor-widget-text-editor" data-id="10144f40" data-element_type="widget" data-widget_type="text-editor.default">
										<div class="elementor-widget-container">
											<div class="elementor-text-editor elementor-clearfix">
												<p>All donations to the Student Emergency Fund will directly support our students as they adapt to changing circumstances.</p>
											</div>
										</div>
									</div>
									<div class="elementor-element elementor-element-79f1bd47 elementor-widget elementor-widget-button" data-id="79f1bd47" data-element_type="widget" data-widget_type="button.default">
										<div class="elementor-widget-container">
											<div class="elementor-button-wrapper">
												<a href="https://estudiar.vamtam.com/giving" class="elementor-button-link elementor-button elementor-size-sm" role="button">
													<span class="elementor-button-content-wrapper">
														<span class="elementor-button-icon elementor-align-icon-right">
															<i aria-hidden="true" class="vamtamtheme- vamtam-theme-arrow-right"></i> </span>
														<span class="elementor-button-text">Visit Page</span>
													</span>
												</a>
											</div>
										</div>
									</div>
								</div>
							</div>
						</div>
						<div class="elementor-column elementor-col-25 elementor-top-column elementor-element elementor-element-41beded1" data-id="41beded1" data-element_type="column">
							<div class="elementor-column-wrap elementor-element-populated">
								<div class="elementor-widget-wrap">
									<div class="elementor-element elementor-element-36d20c8b elementor-widget elementor-widget-heading" data-id="36d20c8b" data-element_type="widget" data-widget_type="heading.default">
										<div class="elementor-widget-container">
											<h4 class="elementor-heading-title elementor-size-default">Blog</h4>
										</div>
									</div>
									<div class="elementor-element elementor-element-c7433cd elementor-grid-1 elementor-grid-tablet-1 elementor-posts--thumbnail-none elementor-posts--align-left elementor-grid-mobile-1 elementor-widget elementor-widget-posts" data-id="c7433cd" data-element_type="widget" data-settings="{&quot;classic_columns&quot;:&quot;1&quot;,&quot;classic_columns_tablet&quot;:&quot;1&quot;,&quot;classic_row_gap&quot;:{&quot;unit&quot;:&quot;px&quot;,&quot;size&quot;:0,&quot;sizes&quot;:[]},&quot;classic_columns_mobile&quot;:&quot;1&quot;,&quot;classic_row_gap_tablet&quot;:{&quot;unit&quot;:&quot;px&quot;,&quot;size&quot;:&quot;&quot;,&quot;sizes&quot;:[]},&quot;classic_row_gap_mobile&quot;:{&quot;unit&quot;:&quot;px&quot;,&quot;size&quot;:&quot;&quot;,&quot;sizes&quot;:[]}}" data-widget_type="posts.classic">
										<div class="elementor-widget-container">
											<div class="elementor-posts-container elementor-posts elementor-posts--skin-classic elementor-grid">
												<article class="elementor-post elementor-grid-item post-10940 post type-post status-publish format-standard has-post-thumbnail hentry category-online-learning category-student-resources tag-online-bachelors-degree tag-online-learning tag-online-masters-degree tag-online-programs">
													<div class="elementor-post__text">
														<h4 class="elementor-post__title">
															<a href="https://estudiar.vamtam.com/2020/12/29/life-as-a-distance-learning-student/">
																Life as a Distance Learning Student </a>
														</h4>
														<div class="elementor-post__meta-data">
															<span class="elementor-post-date">
																December 29, 2020 </span>
														</div>
													</div>
												</article>
												<article class="elementor-post elementor-grid-item post-10935 post type-post status-publish format-standard has-post-thumbnail hentry category-student-success category-workshops-and-events tag-online-bachelors-degree tag-organization tag-productivity tag-student-success">
													<div class="elementor-post__text">
														<h4 class="elementor-post__title">
															<a href="https://estudiar.vamtam.com/2020/12/29/how-to-organise-your-studies-for-success/">
																How to Organise Your Studies for Success </a>
														</h4>
														<div class="elementor-post__meta-data">
															<span class="elementor-post-date">
																December 29, 2020 </span>
														</div>
													</div>
												</article>
											</div>
										</div>
									</div>
									<div class="elementor-element elementor-element-82a929a elementor-widget elementor-widget-button" data-id="82a929a" data-element_type="widget" data-widget_type="button.default">
										<div class="elementor-widget-container">
											<div class="elementor-button-wrapper">
												<a href="https://estudiar.vamtam.com/blog" class="elementor-button-link elementor-button elementor-size-sm" role="button">
													<span class="elementor-button-content-wrapper">
														<span class="elementor-button-icon elementor-align-icon-right">
															<i aria-hidden="true" class="vamtamtheme- vamtam-theme-arrow-right"></i> </span>
														<span class="elementor-button-text">View Blog</span>
													</span>
												</a>
											</div>
										</div>
									</div>
								</div>
							</div>
						</div>
						<div class="elementor-column elementor-col-25 elementor-top-column elementor-element elementor-element-6f82bd93" data-id="6f82bd93" data-element_type="column">
							<div class="elementor-column-wrap elementor-element-populated">
								<div class="elementor-widget-wrap">
									<div class="elementor-element elementor-element-7ae99cd8 elementor-widget elementor-widget-heading" data-id="7ae99cd8" data-element_type="widget" data-widget_type="heading.default">
										<div class="elementor-widget-container">
											<h4 class="elementor-heading-title elementor-size-default">Directory</h4>
										</div>
									</div>
									<section class="elementor-section elementor-inner-section elementor-element elementor-element-00d1431 elementor-section-full_width elementor-section-height-default elementor-section-height-default" data-id="00d1431" data-element_type="section">
										<div class="elementor-container elementor-column-gap-default">
											<div class="elementor-row">
												<div class="elementor-column elementor-col-100 elementor-inner-column elementor-element elementor-element-bd4e5fa" data-id="bd4e5fa" data-element_type="column">
													<div class="elementor-column-wrap elementor-element-populated">
														<div class="elementor-widget-wrap">
															<div class="elementor-element elementor-element-6d5aeaa2 elementor-widget elementor-widget-button" data-id="6d5aeaa2" data-element_type="widget" data-widget_type="button.default">
																<div class="elementor-widget-container">
																	<div class="elementor-button-wrapper">
																		<a href="https://estudiar.vamtam.com/news" class="elementor-button-link elementor-button elementor-size-sm" role="button">
																			<span class="elementor-button-content-wrapper">
																				<span class="elementor-button-text">News Directory</span>
																			</span>
																		</a>
																	</div>
																</div>
															</div>
															<div class="elementor-element elementor-element-598627d3 elementor-widget-divider--view-line elementor-widget elementor-widget-divider" data-id="598627d3" data-element_type="widget" data-widget_type="divider.default">
																<div class="elementor-widget-container">
																	<div class="elementor-divider">
																		<span class="elementor-divider-separator">
																		</span>
																	</div>
																</div>
															</div>
															<div class="elementor-element elementor-element-2ad12a5a elementor-widget elementor-widget-button" data-id="2ad12a5a" data-element_type="widget" data-widget_type="button.default">
																<div class="elementor-widget-container">
																	<div class="elementor-button-wrapper">
																		<a href="https://estudiar.vamtam.com/events" class="elementor-button-link elementor-button elementor-size-sm" role="button">
																			<span class="elementor-button-content-wrapper">
																				<span class="elementor-button-text">Events Directory</span>
																			</span>
																		</a>
																	</div>
																</div>
															</div>
															<div class="elementor-element elementor-element-7d8140d9 elementor-widget-divider--view-line elementor-widget elementor-widget-divider" data-id="7d8140d9" data-element_type="widget" data-widget_type="divider.default">
																<div class="elementor-widget-container">
																	<div class="elementor-divider">
																		<span class="elementor-divider-separator">
																		</span>
																	</div>
																</div>
															</div>
															<div class="elementor-element elementor-element-53666344 elementor-widget elementor-widget-button" data-id="53666344" data-element_type="widget" data-widget_type="button.default">
																<div class="elementor-widget-container">
																	<div class="elementor-button-wrapper">
																		<a href="https://estudiar.vamtam.com/faculty" class="elementor-button-link elementor-button elementor-size-sm" role="button">
																			<span class="elementor-button-content-wrapper">
																				<span class="elementor-button-text">Faculty Directory</span>
																			</span>
																		</a>
																	</div>
																</div>
															</div>
															<div class="elementor-element elementor-element-dad68f4 elementor-widget-divider--view-line elementor-widget elementor-widget-divider" data-id="dad68f4" data-element_type="widget" data-widget_type="divider.default">
																<div class="elementor-widget-container">
																	<div class="elementor-divider">
																		<span class="elementor-divider-separator">
																		</span>
																	</div>
																</div>
															</div>
															<div class="elementor-element elementor-element-4eee55f0 elementor-widget elementor-widget-button" data-id="4eee55f0" data-element_type="widget" data-widget_type="button.default">
																<div class="elementor-widget-container">
																	<div class="elementor-button-wrapper">
																		<a href="https://estudiar.vamtam.com/tuition-fees" class="elementor-button-link elementor-button elementor-size-sm" role="button">
																			<span class="elementor-button-content-wrapper">
																				<span class="elementor-button-text">Detailed Plans</span>
																			</span>
																		</a>
																	</div>
																</div>
															</div>
														</div>
													</div>
												</div>
											</div>
										</div>
									</section>
								</div>
							</div>
						</div>
						<div class="elementor-column elementor-col-25 elementor-top-column elementor-element elementor-element-7f7036db" data-id="7f7036db" data-element_type="column" data-settings="{&quot;background_background&quot;:&quot;classic&quot;}">
							<div class="elementor-column-wrap elementor-element-populated">
								<div class="elementor-background-overlay"></div>
								<div class="elementor-widget-wrap">
									<div class="elementor-element elementor-element-14c372a8 elementor-widget elementor-widget-heading" data-id="14c372a8" data-element_type="widget" data-widget_type="heading.default">
										<div class="elementor-widget-container">
											<h4 class="elementor-heading-title elementor-size-default">Alumni</h4>
										</div>
									</div>
									<section class="elementor-section elementor-inner-section elementor-element elementor-element-21fb9a2 elementor-section-full_width elementor-section-height-default elementor-section-height-default" data-id="21fb9a2" data-element_type="section">
										<div class="elementor-container elementor-column-gap-default">
											<div class="elementor-row">
												<div class="elementor-column elementor-col-50 elementor-inner-column elementor-element elementor-element-75dbaf3" data-id="75dbaf3" data-element_type="column">
													<div class="elementor-column-wrap elementor-element-populated">
														<div class="elementor-widget-wrap">
															<div class="elementor-element elementor-element-3726376d elementor-blockquote--skin-quotation elementor-blockquote--align-left elementor-blockquote--button-color-official elementor-widget elementor-widget-blockquote" data-id="3726376d" data-element_type="widget" data-widget_type="blockquote.default">
																<div class="elementor-widget-container">
																	<blockquote class="elementor-blockquote">
																		<p class="elementor-blockquote__content">
																			Everything that I learned at Kempbelle University really helped put me above the competition in the field of business management. </p>
																	</blockquote>
																</div>
															</div>
															<div class="elementor-element elementor-element-24bca29 elementor-widget elementor-widget-text-editor" data-id="24bca29" data-element_type="widget" data-widget_type="text-editor.default">
																<div class="elementor-widget-container">
																	<div class="elementor-text-editor elementor-clearfix">
																		<p>Alyssa Watson <br />BA Business Management</p>
																	</div>
																</div>
															</div>
														</div>
													</div>
												</div>
												<div class="elementor-column elementor-col-50 elementor-inner-column elementor-element elementor-element-0058ae5" data-id="0058ae5" data-element_type="column">
													<div class="elementor-column-wrap">
														<div class="elementor-widget-wrap">
														</div>
													</div>
												</div>
											</div>
										</div>
									</section>
									<div class="elementor-element elementor-element-3e0a78ea elementor-widget elementor-widget-button" data-id="3e0a78ea" data-element_type="widget" data-widget_type="button.default">
										<div class="elementor-widget-container">
											<div class="elementor-button-wrapper">
												<a href="https://estudiar.vamtam.com/alumni" class="elementor-button-link elementor-button elementor-size-sm" role="button">
													<span class="elementor-button-content-wrapper">
														<span class="elementor-button-icon elementor-align-icon-right">
															<i aria-hidden="true" class="vamtamtheme- vamtam-theme-arrow-right"></i> </span>
														<span class="elementor-button-text">Our Alumni</span>
													</span>
												</a>
											</div>
										</div>
									</div>
								</div>
							</div>
						</div>
					</div>
				</div>
			</section>
			<section class="elementor-section elementor-inner-section elementor-element elementor-element-4d242fc elementor-section-boxed elementor-section-height-default elementor-section-height-default" data-id="4d242fc" data-element_type="section">
				<div class="elementor-container elementor-column-gap-default">
					<div class="elementor-row">
						<div class="elementor-column elementor-col-100 elementor-inner-column elementor-element elementor-element-6842994" data-id="6842994" data-element_type="column">
							<div class="elementor-column-wrap elementor-element-populated">
								<div class="elementor-widget-wrap">
									<div class="elementor-element elementor-element-65ab3e8 elementor-align-left elementor-mobile-align-center elementor-widget__width-auto elementor-widget elementor-widget-button" data-id="65ab3e8" data-element_type="widget" data-widget_type="button.default">
										<div class="elementor-widget-container">
											<div class="elementor-button-wrapper">
												<a href="https://estudiar.vamtam.com/request-info" class="elementor-button-link elementor-button elementor-size-sm" role="button">
													<span class="elementor-button-content-wrapper">
														<span class="elementor-button-text">Request Info</span>
													</span>
												</a>
											</div>
										</div>
									</div>
									<div class="elementor-element elementor-element-9d6cb72 elementor-align-center elementor-tablet-align-center elementor-mobile-align-center elementor-widget__width-auto elementor-widget elementor-widget-button" data-id="9d6cb72" data-element_type="widget" data-widget_type="button.default">
										<div class="elementor-widget-container">
											<div class="elementor-button-wrapper">
												<a href="https://estudiar.vamtam.com/schedule-a-tour" class="elementor-button-link elementor-button elementor-size-sm" role="button">
													<span class="elementor-button-content-wrapper">
														<span class="elementor-button-text">Visit</span>
													</span>
												</a>
											</div>
										</div>
									</div>
									<div class="elementor-element elementor-element-af5496a elementor-align-right elementor-tablet-align-left elementor-mobile-align-center elementor-widget__width-auto elementor-widget elementor-widget-button" data-id="af5496a" data-element_type="widget" data-widget_type="button.default">
										<div class="elementor-widget-container">
											<div class="elementor-button-wrapper">
												<a href="https://estudiar.vamtam.com/apply-form/" class="elementor-button-link elementor-button elementor-size-sm" role="button">
													<span class="elementor-button-content-wrapper">
														<span class="elementor-button-text">apply</span>
													</span>
												</a>
											</div>
										</div>
									</div>
								</div>
							</div>
						</div>
					</div>
				</div>
			</section>
		</div>
	</div>

    {{-- Conncernant la recherche --}}
	{{-- <div data-elementor-type="popup" data-elementor-id="7592" class="elementor elementor-7592 elementor-location-popup" data-elementor-settings="{&quot;entrance_animation&quot;:&quot;slideInDown&quot;,&quot;exit_animation&quot;:&quot;slideInDown&quot;,&quot;entrance_animation_duration&quot;:{&quot;unit&quot;:&quot;px&quot;,&quot;size&quot;:0.2,&quot;sizes&quot;:[]},&quot;classes&quot;:&quot;vamtam-bijoux-tabs-mega-menu&quot;,&quot;prevent_scroll&quot;:&quot;yes&quot;,&quot;timing&quot;:[]}">
		<div class="elementor-section-wrap">
			<section class="elementor-section elementor-top-section elementor-element elementor-element-c28a38b elementor-section-height-min-height elementor-section-boxed elementor-section-height-default elementor-section-items-middle" data-id="c28a38b" data-element_type="section" data-settings="{&quot;background_background&quot;:&quot;classic&quot;}">
				<div class="elementor-container elementor-column-gap-default">
					<div class="elementor-row">
						<div class="elementor-column elementor-col-100 elementor-top-column elementor-element elementor-element-1c3b7ef" data-id="1c3b7ef" data-element_type="column">
							<div class="elementor-column-wrap">
								<div class="elementor-widget-wrap">
								</div>
							</div>
						</div>
					</div>
				</div>
			</section>
			<section class="elementor-section elementor-top-section elementor-element elementor-element-960bb5e elementor-section-boxed elementor-section-height-default elementor-section-height-default" data-id="960bb5e" data-element_type="section" data-settings="{&quot;background_background&quot;:&quot;classic&quot;}">
				<div class="elementor-container elementor-column-gap-default">
					<div class="elementor-row">
						<div class="elementor-column elementor-col-100 elementor-top-column elementor-element elementor-element-f3968e1" data-id="f3968e1" data-element_type="column">
							<div class="elementor-column-wrap elementor-element-populated">
								<div class="elementor-widget-wrap">
									<div class="elementor-element elementor-element-de7e2d7 vamtam-has-theme-form-style elementor-search-form--skin-classic elementor-search-form--button-type-icon elementor-search-form--icon-search elementor-widget elementor-widget-search-form" data-id="de7e2d7" data-element_type="widget" data-settings="{&quot;skin&quot;:&quot;classic&quot;}" data-widget_type="search-form.default">
										<div class="elementor-widget-container">
											<form class="elementor-search-form" role="search" action="https://estudiar.vamtam.com/" method="get">
												<div class="elementor-search-form__container">
													<input placeholder="Search" class="elementor-search-form__input" type="search" name="s" title="Search" value="">
													<button class="elementor-search-form__submit" type="submit" title="Search" aria-label="Search">
														<i aria-hidden="true" class="fas fa-search"></i> <span class="elementor-screen-only">Search</span>
													</button>
												</div>
											</form>
										</div>
									</div>
								</div>
							</div>
						</div>
					</div>
				</div>
			</section>
			<section class="elementor-section elementor-top-section elementor-element elementor-element-a0f9985 elementor-section-boxed elementor-section-height-default elementor-section-height-default" data-id="a0f9985" data-element_type="section" data-settings="{&quot;background_background&quot;:&quot;classic&quot;}">
				<div class="elementor-container elementor-column-gap-default">
					<div class="elementor-row">
						<div class="elementor-column elementor-col-33 elementor-top-column elementor-element elementor-element-59c60b6" data-id="59c60b6" data-element_type="column">
							<div class="elementor-column-wrap elementor-element-populated">
								<div class="elementor-widget-wrap">
									<div class="elementor-element elementor-element-9738c2d elementor-widget elementor-widget-heading" data-id="9738c2d" data-element_type="widget" data-widget_type="heading.default">
										<div class="elementor-widget-container">
											<h4 class="elementor-heading-title elementor-size-default">FAQ</h4>
										</div>
									</div>
									<div class="elementor-element elementor-element-21c04bd elementor-align-left elementor-widget elementor-widget-button" data-id="21c04bd" data-element_type="widget" data-widget_type="button.default">
										<div class="elementor-widget-container">
											<div class="elementor-button-wrapper">
												<a href="https://estudiar.vamtam.com/faq" class="elementor-button-link elementor-button elementor-size-sm" role="button">
													<span class="elementor-button-content-wrapper">
														<span class="elementor-button-text">How to apply?</span>
													</span>
												</a>
											</div>
										</div>
									</div>
									<div class="elementor-element elementor-element-d278cec elementor-widget-divider--view-line elementor-widget elementor-widget-divider" data-id="d278cec" data-element_type="widget" data-widget_type="divider.default">
										<div class="elementor-widget-container">
											<div class="elementor-divider">
												<span class="elementor-divider-separator">
												</span>
											</div>
										</div>
									</div>
									<div class="elementor-element elementor-element-5411a34 elementor-align-left elementor-widget elementor-widget-button" data-id="5411a34" data-element_type="widget" data-widget_type="button.default">
										<div class="elementor-widget-container">
											<div class="elementor-button-wrapper">
												<a href="https://estudiar.vamtam.com/faq" class="elementor-button-link elementor-button elementor-size-sm" role="button">
													<span class="elementor-button-content-wrapper">
														<span class="elementor-button-text">How much does it cost?</span>
													</span>
												</a>
											</div>
										</div>
									</div>
									<div class="elementor-element elementor-element-9e99b03 elementor-widget-divider--view-line elementor-widget elementor-widget-divider" data-id="9e99b03" data-element_type="widget" data-widget_type="divider.default">
										<div class="elementor-widget-container">
											<div class="elementor-divider">
												<span class="elementor-divider-separator">
												</span>
											</div>
										</div>
									</div>
									<div class="elementor-element elementor-element-f1aac67 elementor-align-left elementor-widget elementor-widget-button" data-id="f1aac67" data-element_type="widget" data-widget_type="button.default">
										<div class="elementor-widget-container">
											<div class="elementor-button-wrapper">
												<a href="https://estudiar.vamtam.com/faq" class="elementor-button-link elementor-button elementor-size-sm" role="button">
													<span class="elementor-button-content-wrapper">
														<span class="elementor-button-text">Where is it?</span>
													</span>
												</a>
											</div>
										</div>
									</div>
									<div class="elementor-element elementor-element-ca060f4 elementor-widget-divider--view-line elementor-widget elementor-widget-divider" data-id="ca060f4" data-element_type="widget" data-widget_type="divider.default">
										<div class="elementor-widget-container">
											<div class="elementor-divider">
												<span class="elementor-divider-separator">
												</span>
											</div>
										</div>
									</div>
									<div class="elementor-element elementor-element-da5d9dc elementor-align-left elementor-widget elementor-widget-button" data-id="da5d9dc" data-element_type="widget" data-widget_type="button.default">
										<div class="elementor-widget-container">
											<div class="elementor-button-wrapper">
												<a href="https://estudiar.vamtam.com/faq" class="elementor-button-link elementor-button elementor-size-sm" role="button">
													<span class="elementor-button-content-wrapper">
														<span class="elementor-button-text">What is the Academic Calendar?</span>
													</span>
												</a>
											</div>
										</div>
									</div>
								</div>
							</div>
						</div>
						<div class="elementor-column elementor-col-33 elementor-top-column elementor-element elementor-element-06d98a2" data-id="06d98a2" data-element_type="column">
							<div class="elementor-column-wrap elementor-element-populated">
								<div class="elementor-widget-wrap">
									<div class="elementor-element elementor-element-d71aba1 elementor-widget elementor-widget-heading" data-id="d71aba1" data-element_type="widget" data-widget_type="heading.default">
										<div class="elementor-widget-container">
											<h4 class="elementor-heading-title elementor-size-default">Top Searches:</h4>
										</div>
									</div>
									<div class="elementor-element elementor-element-4f35273 elementor-align-left elementor-widget elementor-widget-button" data-id="4f35273" data-element_type="widget" data-widget_type="button.default">
										<div class="elementor-widget-container">
											<div class="elementor-button-wrapper">
												<a href="https://estudiar.vamtam.com/?s=campus" class="elementor-button-link elementor-button elementor-size-sm" role="button">
													<span class="elementor-button-content-wrapper">
														<span class="elementor-button-text">Campus</span>
													</span>
												</a>
											</div>
										</div>
									</div>
									<div class="elementor-element elementor-element-96e8821 elementor-widget-divider--view-line elementor-widget elementor-widget-divider" data-id="96e8821" data-element_type="widget" data-widget_type="divider.default">
										<div class="elementor-widget-container">
											<div class="elementor-divider">
												<span class="elementor-divider-separator">
												</span>
											</div>
										</div>
									</div>
									<div class="elementor-element elementor-element-1a680f8 elementor-align-left elementor-widget elementor-widget-button" data-id="1a680f8" data-element_type="widget" data-widget_type="button.default">
										<div class="elementor-widget-container">
											<div class="elementor-button-wrapper">
												<a href="https://estudiar.vamtam.com/?s=tuition-fees" class="elementor-button-link elementor-button elementor-size-sm" role="button">
													<span class="elementor-button-content-wrapper">
														<span class="elementor-button-text">Tuition Fees</span>
													</span>
												</a>
											</div>
										</div>
									</div>
									<div class="elementor-element elementor-element-b635687 elementor-widget-divider--view-line elementor-widget elementor-widget-divider" data-id="b635687" data-element_type="widget" data-widget_type="divider.default">
										<div class="elementor-widget-container">
											<div class="elementor-divider">
												<span class="elementor-divider-separator">
												</span>
											</div>
										</div>
									</div>
									<div class="elementor-element elementor-element-13bf457 elementor-align-left elementor-widget elementor-widget-button" data-id="13bf457" data-element_type="widget" data-widget_type="button.default">
										<div class="elementor-widget-container">
											<div class="elementor-button-wrapper">
												<a href="https://estudiar.vamtam.com/?s=scholarships" class="elementor-button-link elementor-button elementor-size-sm" role="button">
													<span class="elementor-button-content-wrapper">
														<span class="elementor-button-text">Scholarships</span>
													</span>
												</a>
											</div>
										</div>
									</div>
									<div class="elementor-element elementor-element-ebeab29 elementor-widget-divider--view-line elementor-widget elementor-widget-divider" data-id="ebeab29" data-element_type="widget" data-widget_type="divider.default">
										<div class="elementor-widget-container">
											<div class="elementor-divider">
												<span class="elementor-divider-separator">
												</span>
											</div>
										</div>
									</div>
									<div class="elementor-element elementor-element-a3f798b elementor-align-left elementor-widget elementor-widget-button" data-id="a3f798b" data-element_type="widget" data-widget_type="button.default">
										<div class="elementor-widget-container">
											<div class="elementor-button-wrapper">
												<a href="https://estudiar.vamtam.com/?s=application" class="elementor-button-link elementor-button elementor-size-sm" role="button">
													<span class="elementor-button-content-wrapper">
														<span class="elementor-button-text">Application</span>
													</span>
												</a>
											</div>
										</div>
									</div>
								</div>
							</div>
						</div>
						<div class="elementor-column elementor-col-33 elementor-top-column elementor-element elementor-element-739d607" data-id="739d607" data-element_type="column">
							<div class="elementor-column-wrap elementor-element-populated">
								<div class="elementor-widget-wrap">
									<div class="elementor-element elementor-element-01d57ba elementor-align-left elementor-widget elementor-widget-button" data-id="01d57ba" data-element_type="widget" data-widget_type="button.default">
										<div class="elementor-widget-container">
											<div class="elementor-button-wrapper">
												<a href="https://estudiar.vamtam.com/?s=schedule" class="elementor-button-link elementor-button elementor-size-sm" role="button">
													<span class="elementor-button-content-wrapper">
														<span class="elementor-button-text">Schedule</span>
													</span>
												</a>
											</div>
										</div>
									</div>
									<div class="elementor-element elementor-element-2b2234b elementor-widget-divider--view-line elementor-widget elementor-widget-divider" data-id="2b2234b" data-element_type="widget" data-widget_type="divider.default">
										<div class="elementor-widget-container">
											<div class="elementor-divider">
												<span class="elementor-divider-separator">
												</span>
											</div>
										</div>
									</div>
									<div class="elementor-element elementor-element-cc5879c elementor-align-left elementor-widget elementor-widget-button" data-id="cc5879c" data-element_type="widget" data-widget_type="button.default">
										<div class="elementor-widget-container">
											<div class="elementor-button-wrapper">
												<a href="https://estudiar.vamtam.com/?s=sports" class="elementor-button-link elementor-button elementor-size-sm" role="button">
													<span class="elementor-button-content-wrapper">
														<span class="elementor-button-text">Sports</span>
													</span>
												</a>
											</div>
										</div>
									</div>
									<div class="elementor-element elementor-element-c4a0784 elementor-widget-divider--view-line elementor-widget elementor-widget-divider" data-id="c4a0784" data-element_type="widget" data-widget_type="divider.default">
										<div class="elementor-widget-container">
											<div class="elementor-divider">
												<span class="elementor-divider-separator">
												</span>
											</div>
										</div>
									</div>
									<div class="elementor-element elementor-element-1ab65e2 elementor-align-left elementor-widget elementor-widget-button" data-id="1ab65e2" data-element_type="widget" data-widget_type="button.default">
										<div class="elementor-widget-container">
											<div class="elementor-button-wrapper">
												<a href="https://estudiar.vamtam.com/?s=graduate" class="elementor-button-link elementor-button elementor-size-sm" role="button">
													<span class="elementor-button-content-wrapper">
														<span class="elementor-button-text">Graduate</span>
													</span>
												</a>
											</div>
										</div>
									</div>
									<div class="elementor-element elementor-element-f599c45 elementor-widget-divider--view-line elementor-widget elementor-widget-divider" data-id="f599c45" data-element_type="widget" data-widget_type="divider.default">
										<div class="elementor-widget-container">
											<div class="elementor-divider">
												<span class="elementor-divider-separator">
												</span>
											</div>
										</div>
									</div>
									<div class="elementor-element elementor-element-09c0f5c elementor-align-left elementor-widget elementor-widget-button" data-id="09c0f5c" data-element_type="widget" data-widget_type="button.default">
										<div class="elementor-widget-container">
											<div class="elementor-button-wrapper">
												<a href="https://estudiar.vamtam.com/?s=programs" class="elementor-button-link elementor-button elementor-size-sm" role="button">
													<span class="elementor-button-content-wrapper">
														<span class="elementor-button-text">Programs</span>
													</span>
												</a>
											</div>
										</div>
									</div>
								</div>
							</div>
						</div>
					</div>
				</div>
			</section>
		</div>
	</div> --}}

	<link data-minify="1" rel='stylesheet' id='elementor-post-6466-css' href="{{asset('assets/wp-content/cache/min/1/wp-content/uploads/elementor/css/post-64666fe9.css?ver=1650288281')}}" type='text/css' media='all' />
	<link data-minify="1" rel='stylesheet' id='elementor-post-6536-css' href="{{asset('assets/wp-content/cache/min/1/wp-content/uploads/elementor/css/post-65366fe9.css?ver=1650288281')}}" type='text/css' media='all' />
	<link data-minify="1" rel='stylesheet' id='elementor-post-6548-css' href="{{asset('assets/wp-content/cache/min/1/wp-content/uploads/elementor/css/post-65486fe9.css?ver=1650288281')}}" type='text/css' media='all' />
	<link data-minify="1" rel='stylesheet' id='elementor-post-18016-css' href="{{asset('assets/wp-content/cache/min/1/wp-content/uploads/elementor/css/post-180166fe9.css?ver=1650288281')}}" type='text/css' media='all' />
	<link data-minify="1" rel='stylesheet' id='elementor-post-13329-css' href="{{asset('assets/wp-content/cache/min/1/wp-content/uploads/elementor/css/post-133296fe9.css?ver=1650288281')}}" type='text/css' media='all' />
	<link data-minify="1" rel='stylesheet' id='elementor-post-13339-css' href="{{asset('assets/wp-content/cache/min/1/wp-content/uploads/elementor/css/post-133396fe9.css?ver=1650288281')}}" type='text/css' media='all' />
	<link data-minify="1" rel='stylesheet' id='elementor-post-14751-css' href="{{asset('assets/wp-content/cache/min/1/wp-content/uploads/elementor/css/post-147516fe9.css?ver=1650288281')}}" type='text/css' media='all' />
	<link data-minify="1" rel='stylesheet' id='elementor-post-7647-css' href="{{asset('assets/wp-content/cache/min/1/wp-content/uploads/elementor/css/post-76476fe9.css?ver=1650288281')}}" type='text/css' media='all' />
	<link data-minify="1" rel='stylesheet' id='elementor-post-998-css' href="{{asset('assets/wp-content/cache/min/1/wp-content/uploads/elementor/css/post-998a6b2.css?ver=1650288059')}}" type='text/css' media='all' />
	<link data-minify="1" rel='stylesheet' id='elementor-post-7592-css' href="{{asset('assets/wp-content/cache/min/1/wp-content/uploads/elementor/css/post-7592a6b2.css?ver=1650288059')}}" type='text/css' media='all' />
	<link rel='stylesheet' id='e-animations-css' href="{{asset('assets/wp-content/plugins/elementor/assets/lib/animations/animations.min3ab2.css?ver=3.6.5')}}" type='text/css' media='all' />
	<script type='text/javascript' id='rocket-browser-checker-js-after'>
		"use strict";
		var _createClass = function() {
			function defineProperties(target, props) {
				for (var i = 0; i < props.length; i++) {
					var descriptor = props[i];
					descriptor.enumerable = descriptor.enumerable || !1, descriptor.configurable = !0, "value" in descriptor && (descriptor.writable = !0), Object.defineProperty(target, descriptor.key, descriptor)
				}
			}
			return function(Constructor, protoProps, staticProps) {
				return protoProps && defineProperties(Constructor.prototype, protoProps), staticProps && defineProperties(Constructor, staticProps), Constructor
			}
		}();

		function _classCallCheck(instance, Constructor) {
			if (!(instance instanceof Constructor)) throw new TypeError("Cannot call a class as a function")
		}
		var RocketBrowserCompatibilityChecker = function() {
			function RocketBrowserCompatibilityChecker(options) {
				_classCallCheck(this, RocketBrowserCompatibilityChecker), this.passiveSupported = !1, this._checkPassiveOption(this), this.options = !!this.passiveSupported && options
			}
			return _createClass(RocketBrowserCompatibilityChecker, [{
				key: "_checkPassiveOption",
				value: function(self) {
					try {
						var options = {
							get passive() {
								return !(self.passiveSupported = !0)
							}
						};
						window.addEventListener("test", null, options), window.removeEventListener("test", null, options)
					} catch (err) {
						self.passiveSupported = !1
					}
				}
			}, {
				key: "initRequestIdleCallback",
				value: function() {
					!1 in window && (window.requestIdleCallback = function(cb) {
						var start = Date.now();
						return setTimeout(function() {
							cb({
								didTimeout: !1,
								timeRemaining: function() {
									return Math.max(0, 50 - (Date.now() - start))
								}
							})
						}, 1)
					}), !1 in window && (window.cancelIdleCallback = function(id) {
						return clearTimeout(id)
					})
				}
			}, {
				key: "isDataSaverModeOn",
				value: function() {
					return "connection" in navigator && !0 === navigator.connection.saveData
				}
			}, {
				key: "supportsLinkPrefetch",
				value: function() {
					var elem = document.createElement("link");
					return elem.relList && elem.relList.supports && elem.relList.supports("prefetch") && window.IntersectionObserver && "isIntersecting" in IntersectionObserverEntry.prototype
				}
			}, {
				key: "isSlowConnection",
				value: function() {
					return "connection" in navigator && "effectiveType" in navigator.connection && ("2g" === navigator.connection.effectiveType || "slow-2g" === navigator.connection.effectiveType)
				}
			}]), RocketBrowserCompatibilityChecker
		}();
	</script>
	<script type='text/javascript' id='rocket-preload-links-js-extra'>
		/* <![CDATA[ */
		var RocketPreloadLinksConfig = {
			"excludeUris": "\/vamtam-export-api\/|\/(.+\/)?feed\/?.+\/?|\/(?:.+\/)?embed\/|\/(index\\.php\/)?wp\\-json(\/.*|$)|\/wp-admin\/|\/logout\/|\/wp-login.php",
			"usesTrailingSlash": "1",
			"imageExt": "jpg|jpeg|gif|png|tiff|bmp|webp|avif",
			"fileExt": "jpg|jpeg|gif|png|tiff|bmp|webp|avif|php|pdf|html|htm",
			"siteUrl": "https:\/\/estudiar.vamtam.com",
			"onHoverDelay": "100",
			"rateThrottle": "3"
		};
		/* ]]> */
	</script>
	<script type='text/javascript' id='rocket-preload-links-js-after'>
		(function() {
			"use strict";
			var r = "function" == typeof Symbol && "symbol" == typeof Symbol.iterator ? function(e) {
					return typeof e
				} : function(e) {
					return e && "function" == typeof Symbol && e.constructor === Symbol && e !== Symbol.prototype ? "symbol" : typeof e
				},
				e = function() {
					function i(e, t) {
						for (var n = 0; n < t.length; n++) {
							var i = t[n];
							i.enumerable = i.enumerable || !1, i.configurable = !0, "value" in i && (i.writable = !0), Object.defineProperty(e, i.key, i)
						}
					}
					return function(e, t, n) {
						return t && i(e.prototype, t), n && i(e, n), e
					}
				}();

			function i(e, t) {
				if (!(e instanceof t)) throw new TypeError("Cannot call a class as a function")
			}
			var t = function() {
				function n(e, t) {
					i(this, n), this.browser = e, this.config = t, this.options = this.browser.options, this.prefetched = new Set, this.eventTime = null, this.threshold = 1111, this.numOnHover = 0
				}
				return e(n, [{
					key: "init",
					value: function() {
						!this.browser.supportsLinkPrefetch() || this.browser.isDataSaverModeOn() || this.browser.isSlowConnection() || (this.regex = {
							excludeUris: RegExp(this.config.excludeUris, "i"),
							images: RegExp(".(" + this.config.imageExt + ")$", "i"),
							fileExt: RegExp(".(" + this.config.fileExt + ")$", "i")
						}, this._initListeners(this))
					}
				}, {
					key: "_initListeners",
					value: function(e) {
						-1 < this.config.onHoverDelay && document.addEventListener("mouseover", e.listener.bind(e), e.listenerOptions), document.addEventListener("mousedown", e.listener.bind(e), e.listenerOptions), document.addEventListener("touchstart", e.listener.bind(e), e.listenerOptions)
					}
				}, {
					key: "listener",
					value: function(e) {
						var t = e.target.closest("a"),
							n = this._prepareUrl(t);
						if (null !== n) switch (e.type) {
							case "mousedown":
							case "touchstart":
								this._addPrefetchLink(n);
								break;
							case "mouseover":
								this._earlyPrefetch(t, n, "mouseout")
						}
					}
				}, {
					key: "_earlyPrefetch",
					value: function(t, e, n) {
						var i = this,
							r = setTimeout(function() {
								if (r = null, 0 === i.numOnHover) setTimeout(function() {
									return i.numOnHover = 0
								}, 1e3);
								else if (i.numOnHover > i.config.rateThrottle) return;
								i.numOnHover++, i._addPrefetchLink(e)
							}, this.config.onHoverDelay);
						t.addEventListener(n, function e() {
							t.removeEventListener(n, e, {
								passive: !0
							}), null !== r && (clearTimeout(r), r = null)
						}, {
							passive: !0
						})
					}
				}, {
					key: "_addPrefetchLink",
					value: function(i) {
						return this.prefetched.add(i.href), new Promise(function(e, t) {
							var n = document.createElement("link");
							n.rel = "prefetch", n.href = i.href, n.onload = e, n.onerror = t, document.head.appendChild(n)
						}).catch(function() {})
					}
				}, {
					key: "_prepareUrl",
					value: function(e) {
						if (null === e || "object" !== (void 0 === e ? "undefined" : r(e)) || !1 in e || -1 === ["http:", "https:"].indexOf(e.protocol)) return null;
						var t = e.href.substring(0, this.config.siteUrl.length),
							n = this._getPathname(e.href, t),
							i = {
								original: e.href,
								protocol: e.protocol,
								origin: t,
								pathname: n,
								href: t + n
							};
						return this._isLinkOk(i) ? i : null
					}
				}, {
					key: "_getPathname",
					value: function(e, t) {
						var n = t ? e.substring(this.config.siteUrl.length) : e;
						return n.startsWith("https://estudiar.vamtam.com/") || (n = "/" + n), this._shouldAddTrailingSlash(n) ? n + "/" : n
					}
				}, {
					key: "_shouldAddTrailingSlash",
					value: function(e) {
						return this.config.usesTrailingSlash && !e.endsWith("https://estudiar.vamtam.com/") && !this.regex.fileExt.test(e)
					}
				}, {
					key: "_isLinkOk",
					value: function(e) {
						return null !== e && "object" === (void 0 === e ? "undefined" : r(e)) && (!this.prefetched.has(e.href) && e.origin === this.config.siteUrl && -1 === e.href.indexOf("?") && -1 === e.href.indexOf("#") && !this.regex.excludeUris.test(e.href) && !this.regex.images.test(e.href))
					}
				}], [{
					key: "run",
					value: function() {
						"undefined" != typeof RocketPreloadLinksConfig && new n(new RocketBrowserCompatibilityChecker({
							capture: !0,
							passive: !0
						}), RocketPreloadLinksConfig).init()
					}
				}]), n
			}();
			t.run();
		}());
	</script>
	<script type='text/javascript' id='vamtam-all-js-extra'>
		/* <![CDATA[ */
		var VAMTAM_FRONT = {
			"ajaxurl": "https:\/\/estudiar.vamtam.com\/wp-admin\/admin-ajax.php",
			"jspath": "https:\/\/estudiar.vamtam.com\/wp-content\/themes\/estudiar\/vamtam\/assets\/js\/",
			"max_breakpoint": "1025",
			"beaver_responsive": "1025",
			"beaver_small": "768",
			"content_width": "1260",
			"enable_ajax_add_to_cart": "yes"
		};
		/* ]]> */
	</script>
	<script type='text/javascript' src="{{asset('assets/wp-content/themes/estudiar/vamtam/assets/js/all.minff9d.js?ver=1646747850')}}" id='vamtam-all-js' defer></script>
	<script type='text/javascript' src="{{asset('assets/wp-content/plugins/elementor-pro/assets/lib/smartmenus/jquery.smartmenus.minf269.js?ver=1.0.1')}}" id='smartmenus-js' defer></script>
	<script type='text/javascript' src="{{asset('assets/wp-content/plugins/elementor/assets/js/webpack.runtime.min3ab2.js?ver=3.6.5')}}" id='elementor-webpack-runtime-js' defer></script>
	<script type='text/javascript' src="{{asset('assets/wp-content/plugins/elementor/assets/js/frontend-modules.min3ab2.js?ver=3.6.5')}}" id='elementor-frontend-modules-js' defer></script>
	<script type='text/javascript' src="{{asset('assets/wp-content/plugins/elementor/assets/lib/waypoints/waypoints.min05da.js?ver=4.0.2')}}" id='elementor-waypoints-js' defer></script>
	<script type='text/javascript' src="{{asset('assets/wp-includes/js/jquery/ui/core.min0028.js?ver=1.13.1')}}" id='jquery-ui-core-js' defer></script>
	<script type='text/javascript' src="{{asset('assets/wp-content/plugins/elementor/assets/lib/swiper/swiper.min48f5.js?ver=5.3.6')}}" id='swiper-js' defer></script>
	<script type='text/javascript' src="{{asset('assets/wp-content/plugins/elementor/assets/lib/share-link/share-link.min3ab2.js?ver=3.6.5')}}" id='share-link-js' defer></script>
	<script type='text/javascript' src="{{asset('assets/wp-content/plugins/elementor/assets/lib/dialog/dialog.mind227.js?ver=4.9.0')}}" id='elementor-dialog-js' defer></script>
	<script type='text/javascript' id='elementor-frontend-js-before'>
		var elementorFrontendConfig = {
			"environmentMode": {
				"edit": false,
				"wpPreview": false,
				"isScriptDebug": false
			},
			"i18n": {
				"shareOnFacebook": "Share on Facebook",
				"shareOnTwitter": "Share on Twitter",
				"pinIt": "Pin it",
				"download": "Download",
				"downloadImage": "Download image",
				"fullscreen": "Fullscreen",
				"zoom": "Zoom",
				"share": "Share",
				"playVideo": "Play Video",
				"previous": "Previous",
				"next": "Next",
				"close": "Close"
			},
			"is_rtl": false,
			"breakpoints": {
				"xs": 0,
				"sm": 480,
				"md": 768,
				"lg": 1025,
				"xl": 1440,
				"xxl": 1600
			},
			"responsive": {
				"breakpoints": {
					"mobile": {
						"label": "Mobile",
						"value": 767,
						"default_value": 767,
						"direction": "max",
						"is_enabled": true
					},
					"mobile_extra": {
						"label": "Mobile Extra",
						"value": 880,
						"default_value": 880,
						"direction": "max",
						"is_enabled": false
					},
					"tablet": {
						"label": "Tablet",
						"value": 1024,
						"default_value": 1024,
						"direction": "max",
						"is_enabled": true
					},
					"tablet_extra": {
						"label": "Tablet Extra",
						"value": 1200,
						"default_value": 1200,
						"direction": "max",
						"is_enabled": false
					},
					"laptop": {
						"label": "Laptop",
						"value": 1366,
						"default_value": 1366,
						"direction": "max",
						"is_enabled": false
					},
					"widescreen": {
						"label": "Widescreen",
						"value": 2400,
						"default_value": 2400,
						"direction": "min",
						"is_enabled": false
					}
				}
			},
			"version": "3.6.5",
			"is_static": false,
			"experimentalFeatures": {
				"landing-pages": true,
				"elements-color-picker": true,
				"admin-top-bar": true,
				"form-submissions": true
			},
			"urls": {
				"assets": "https:\/\/estudiar.vamtam.com\/wp-content\/plugins\/elementor\/assets\/"
			},
			"settings": {
				"page": [],
				"editorPreferences": []
			},
			"kit": {
				"body_background_background": "classic",
				"active_breakpoints": ["viewport_mobile", "viewport_tablet"],
				"global_image_lightbox": "yes",
				"lightbox_enable_counter": "yes",
				"lightbox_enable_fullscreen": "yes",
				"lightbox_enable_zoom": "yes",
				"lightbox_enable_share": "yes",
				"lightbox_title_src": "title",
				"lightbox_description_src": "description",
				"vamtam_theme_has_theme_cursor": "yes"
			},
			"post": {
				"id": 11,
				"title": "Home%20%E2%80%93%20Estudiar",
				"excerpt": "",
				"featuredImage": false
			}
		};
	</script>
	<script type='text/javascript' src="{{asset('assets/wp-content/plugins/elementor/assets/js/frontend.min3ab2.js?ver=3.6.5')}}" id='elementor-frontend-js' defer></script>
	<script type='text/javascript' src="{{asset('assets/wp-content/plugins/vamtam-elementor-integration/assets/js/widgets/nav-menu/vamtam-nav-menu.min61b9.js?ver=1.0.24')}}" id='vamtam-nav-menu-js' defer></script>
	<script type='text/javascript' src="{{asset('assets/wp-content/plugins/vamtam-elementor-integration/assets/js/widgets/text-editor/vamtam-text-editor.min61b9.js?ver=1.0.24')}}" id='vamtam-text-editor-js' defer></script>
	<script type='text/javascript' src="{{asset('assets/wp-content/plugins/vamtam-elementor-integration/assets/js/widgets/tabs/vamtam-tabs.min61b9.js?ver=1.0.24')}}" id='vamtam-tabs-js' defer></script>
	<script type='text/javascript' src="{{asset('assets/wp-content/plugins/vamtam-elementor-integration/assets/js/widgets/testimonial-carousel/vamtam-testimonial-carousel.min61b9.js?ver=1.0.24')}}" id='vamtam-testimonial-carousel-js' defer></script>
	<script type='text/javascript' src="{{asset('assets/wp-content/plugins/vamtam-elementor-integration/assets/js/widgets/animated-headline/vamtam-animated-headline.min61b9.js?ver=1.0.24')}}" id='vamtam-animated-headline-js' defer></script>
	<script type='text/javascript' src="{{asset('assets/wp-content/plugins/vamtam-elementor-integration/assets/js/widgets/image/vamtam-image.min61b9.js?ver=1.0.24')}}" id='vamtam-image-js' defer></script>
	<script type='text/javascript' src="{{asset('assets/wp-includes/js/imagesloaded.mineda1.js?ver=4.1.4')}}" id='imagesloaded-js' defer></script>
	<script type='text/javascript' src="{{asset('assets/wp-content/plugins/elementor-pro/assets/js/webpack-pro.runtime.min49eb.js?ver=3.5.2')}}" id='elementor-pro-webpack-runtime-js' defer></script>
	<script type='text/javascript' id='elementor-pro-frontend-js-before'>
		var ElementorProFrontendConfig = {
			"ajaxurl": "https:\/\/estudiar.vamtam.com\/wp-admin\/admin-ajax.php",
			"nonce": "bafe928387",
			"urls": {
				"assets": "https:\/\/estudiar.vamtam.com\/wp-content\/plugins\/elementor-pro\/assets\/",
				"rest": "https:\/\/estudiar.vamtam.com\/wp-json\/"
			},
			"i18n": {
				"toc_no_headings_found": "No headings were found on this page."
			},
			"shareButtonsNetworks": {
				"facebook": {
					"title": "Facebook",
					"has_counter": true
				},
				"twitter": {
					"title": "Twitter"
				},
				"linkedin": {
					"title": "LinkedIn",
					"has_counter": true
				},
				"pinterest": {
					"title": "Pinterest",
					"has_counter": true
				},
				"reddit": {
					"title": "Reddit",
					"has_counter": true
				},
				"vk": {
					"title": "VK",
					"has_counter": true
				},
				"odnoklassniki": {
					"title": "OK",
					"has_counter": true
				},
				"tumblr": {
					"title": "Tumblr"
				},
				"digg": {
					"title": "Digg"
				},
				"skype": {
					"title": "Skype"
				},
				"stumbleupon": {
					"title": "StumbleUpon",
					"has_counter": true
				},
				"mix": {
					"title": "Mix"
				},
				"telegram": {
					"title": "Telegram"
				},
				"pocket": {
					"title": "Pocket",
					"has_counter": true
				},
				"xing": {
					"title": "XING",
					"has_counter": true
				},
				"whatsapp": {
					"title": "WhatsApp"
				},
				"email": {
					"title": "Email"
				},
				"print": {
					"title": "Print"
				}
			},
			"facebook_sdk": {
				"lang": "en_US",
				"app_id": ""
			},
			"lottie": {
				"defaultAnimationUrl": "https:\/\/estudiar.vamtam.com\/wp-content\/plugins\/elementor-pro\/modules\/lottie\/assets\/animations\/default.json"
			}
		};
	</script>
	<script type='text/javascript' src="{{asset('assets/wp-content/plugins/elementor-pro/assets/js/frontend.min49eb.js?ver=3.5.2')}}" id='elementor-pro-frontend-js' defer></script>
	<script type='text/javascript' src="{{asset('assets/wp-content/plugins/elementor-pro/assets/js/preloaded-elements-handlers.min49eb.js?ver=3.5.2')}}" id='pro-preloaded-elements-handlers-js' defer></script>
	<script type='text/javascript' src="{{asset('assets/wp-content/plugins/vamtam-elementor-integration/assets/js/vamtam-elementor-frontend.min61b9.js?ver=1.0.24')}}" id='vamtam-elementor-frontend-js' defer></script>
	<script type='text/javascript' src="{{asset('assets/wp-content/plugins/elementor/assets/js/preloaded-modules.min3ab2.js?ver=3.6.5')}}" id='preloaded-modules-js' defer></script>
	<script type='text/javascript' src="{{asset('assets/wp-content/plugins/elementor-pro/assets/lib/sticky/jquery.sticky.min49eb.js?ver=3.5.2')}}" id='e-sticky-js' defer></script>
	<script>
		window.lazyLoadOptions = {
			elements_selector: "img[data-lazy-src],.rocket-lazyload,iframe[data-lazy-src]",
			data_src: "lazy-src",
			data_srcset: "lazy-srcset",
			data_sizes: "lazy-sizes",
			class_loading: "lazyloading",
			class_loaded: "lazyloaded",
			threshold: 300,
			callback_loaded: function(element) {
				if (element.tagName === "IFRAME" && element.dataset.rocketLazyload == "fitvidscompatible") {
					if (element.classList.contains("lazyloaded")) {
						if (typeof window.jQuery != "undefined") {
							if (jQuery.fn.fitVids) {
								jQuery(element).parent().fitVids()
							}
						}
					}
				}
			}
		};
		window.addEventListener('LazyLoad::Initialized', function(e) {
			var lazyLoadInstance = e.detail.instance;
			if (window.MutationObserver) {
				var observer = new MutationObserver(function(mutations) {
					var image_count = 0;
					var iframe_count = 0;
					var rocketlazy_count = 0;
					mutations.forEach(function(mutation) {
						for (var i = 0; i < mutation.addedNodes.length; i++) {
							if (typeof mutation.addedNodes[i].getElementsByTagName !== 'function') {
								continue
							}
							if (typeof mutation.addedNodes[i].getElementsByClassName !== 'function') {
								continue
							}
							images = mutation.addedNodes[i].getElementsByTagName('img');
							is_image = mutation.addedNodes[i].tagName == "IMG";
							iframes = mutation.addedNodes[i].getElementsByTagName('iframe');
							is_iframe = mutation.addedNodes[i].tagName == "IFRAME";
							rocket_lazy = mutation.addedNodes[i].getElementsByClassName('rocket-lazyload');
							image_count += images.length;
							iframe_count += iframes.length;
							rocketlazy_count += rocket_lazy.length;
							if (is_image) {
								image_count += 1
							}
							if (is_iframe) {
								iframe_count += 1
							}
						}
					});
					if (image_count > 0 || iframe_count > 0 || rocketlazy_count > 0) {
						lazyLoadInstance.update()
					}
				});
				var b = document.getElementsByTagName("body")[0];
				var config = {
					childList: !0,
					subtree: !0
				};
				observer.observe(b, config)
			}
		}, !1)
	</script>
</body>

<!-- Mirrored from estudiar.vamtam.com/home/ by HTTrack Website Copier/3.x [XR&CO'2014], Thu, 05 May 2022 08:11:04 GMT -->

</html>
