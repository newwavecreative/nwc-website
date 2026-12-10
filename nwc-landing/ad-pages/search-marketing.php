<?php
/** Copy for the search page — template "NWC Ad — SEO, SEM & AEO". See _README.txt.
 *  Ad platforms may reject copy naming other companies' products, so this page
 *  deliberately avoids brand names (search engines, ad platforms, AI assistants). */
if ( ! defined( 'ABSPATH' ) ) { exit; }
return array(
	'eyebrow'    => "SEO, SEM & AEO",
	'cta'        => "Get a Free Search Audit",
	'cta_url'    => "https://newwavecreative.io/contact-us/",

	'hero_title' => "Get Found Wherever Customers Search, and Turn Clicks Into Leads",
	'hero_sub'   => "SEO, paid search and AI answer visibility managed together, with one plan focused on calls and form leads, not vanity metrics.",

	'problem_title' => "Customers are searching for what you offer, but they're finding your competitors.",
	'problem_text'  => "Or you're paying for search ads and can't tell what you're getting for it. And more people now ask AI assistants for recommendations instead of scrolling through results. Search works best when your website, SEO, paid ads and AI visibility all pull in the same direction.",

	'services' => array(
		array( "SEO", "Keyword research, on-page optimization, technical fixes and content that helps you rank for the services you actually offer." ),
		array( "Local SEO", "Business profile optimization, local listings and map search work for businesses that serve a specific area." ),
		array( "SEM (paid search)", "Search ad campaign setup, keyword and budget management, ad copy and ongoing optimization, so your budget goes toward real leads." ),
		array( "AEO (answer engine optimization)", "Clear, structured content that helps AI assistants and answer engines understand your business and recommend it." ),
		array( "Conversion tracking", "We track calls and form fills, so you know which searches and ads bring in real leads." ),
		array( "Monthly reporting", "Clear results in plain English, with what we're doing next." ),
	),

	'why' => array(
		"We build websites too, so we can fix the site issues that hold back rankings and ad results.",
		"SEO, paid search and AEO under one roof, working toward the same goal.",
		"A small, senior team managing your account directly.",
		"Six years of search and website work, based in Mt. Juliet, Tennessee.",
	),

	// TODO: client result (ranking, traffic or lead growth), with permission.
	'testimonial' => array( 'quote' => '', 'name' => '', 'title' => '' ),

	'steps' => array(
		array( "Free search audit", "We review your website, rankings, AI visibility and any current ad campaigns." ),
		array( "Search plan", "You get a plan that covers SEO, paid search, AEO or a mix, with a monthly budget and scope." ),
		array( "Launch and optimize", "We fix the foundation, launch campaigns and adjust based on real data." ),
		array( "Report and improve", "Monthly reporting on leads and progress, and next steps." ),
	),

	'faq' => array(
		array( "What's the difference between SEO, SEM and AEO?", "SEO helps you rank in regular search results. SEM is paid search advertising, so you show up at the top right away. AEO (answer engine optimization) helps AI assistants find and recommend your business when people ask them for help." ),
		array( "How long does SEO take?", "SEO usually takes a few months to build momentum. Paid search can start bringing in traffic much sooner." ),
		array( "Should I do SEO or paid search?", "It depends on your goals and timeline. Many businesses use paid search for leads now and SEO and AEO for long-term growth. We'll recommend the right mix." ),
		// TODO: add your minimum ad budget, if any. Hidden until filled in.
		array( "Do you require a minimum ad budget?", "" ),
		// TODO: confirm your policy (clients owning their ad accounts is a strong trust point). Hidden until filled in.
		array( "Will I own my ad accounts?", "" ),
	),

	'final_title' => "See What's Holding Back Your Search Results",
	'final_text'  => "Get a free audit of your website, rankings, AI visibility and ads. We'll show you the biggest opportunities.",
);
