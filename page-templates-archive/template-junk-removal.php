<?php
/**
 * Template Name: Template Junk Removal Service
 *
 * Service layout used for Junk Removal page.
 *
 * @package gp-child-swiftrooter
 */

get_header();

$content = array(
	'hero' => array(
		'title'   => 'Junk Removal OKC: Fast, Friendly Hauling',
		'eyebrow' => 'Local • Junk Removal • Hauling',
		'lead'    => 'Got a pile of junk that’s become a permanent fixture in your garage? An old couch that’s overstayed its welcome? At Bird Dog Moving, we believe your space should be for living, not for storing clutter. Our junk removal service is the simple, straightforward way to reclaim your home or office. As your local junk hauling experts in Oklahoma City, we make getting rid of unwanted stuff easy, so you can get back to enjoying your space.

We’re the hard-working crew that shows up on time, gives you a fair, upfront price, and handles all the heavy lifting. Whether it’s a single item or a whole house cleanout, we’re here to help. You point, and we make it disappear. It’s that simple.',
		'primary_cta' => array(
			// From [Request Your Free Quote Today]
			'label' => 'Request Your Free Quote Today',
			'url'   => '/contact/#estimate',
		),
		'secondary_cta' => array(
			'label' => 'Call (405) 535-4554',
			'url'   => 'tel:+14055354554',
		),
		'chips' => array(
			'Fast, Friendly Hauling',
			'Honest, Upfront Pricing',
			'Eco-Friendly Disposal',
		),
		'image' => array(),
	),

	// WHY CHOOSE SECTION
	'benefits_heading' => 'Why Choose Bird Dog for Junk Removal in OKC?',
	'benefits_lead'    => 'Let’s be honest—getting rid of junk is a hassle. You have to sort it, lift it, and figure out where to take it. Or, you can make one call to us. We’re more than just a couple of guys with a truck; we’re a professional team dedicated to making your life easier.',
	'benefits'         => array(
		array(
			'title' => 'Fast & Dependable Service',
			'desc'  => 'When you’re ready to clear out the clutter, you don’t want to wait around. We offer flexible scheduling and prompt service to get the job done quickly. We respect your time and show up when we say we will, ready to work.',
		),
		array(
			'title' => 'We Take (Almost) Everything',
			'desc'  => 'From old furniture and broken appliances to yard waste and construction debris, we handle it all. Got something heavy, awkward, or just plain huge? No problem. Our trained team has the equipment and the muscle to safely remove it from anywhere on your property.',
		),
		array(
			'title' => 'Eco-Friendly Disposal',
			'desc'  => 'We don’t just dump everything in a landfill. We’re your neighbors, and we care about keeping Oklahoma beautiful. We make every effort to donate usable items to local charities and recycle materials whenever possible. Responsible disposal is part of our promise.',
		),
		array(
			'title' => 'Honest, Upfront Pricing',
			'desc'  => 'With Bird Dog, what you see is what you get. We provide a clear, all-inclusive quote before we start any work. There are no hidden fees or surprise charges. Just fair, straightforward pricing for a job done right. As a licensed and insured company, you can trust us to handle your junk removal needs professionally.',
		),
	),

	// WHAT WE TAKE SECTION
	'service_details_heading' => 'What We Take: Your Go-To Debris Removal in OKC',
	'service_details_lead'    => 'Our team is equipped to handle a wide range of residential and commercial junk. If you’re not sure, just ask! Here are some of the common items we haul away:',
	'service_details'         => array(
		array(
			'title'  => 'Furniture Removal',
			'points' => array(
				'Couches, chairs, mattresses, box springs, tables, desks, and dressers.',
			),
		),
		array(
			'title'  => 'Appliance Disposal',
			'points' => array(
				'Refrigerators, freezers, washers, dryers, stoves, and microwaves.',
			),
		),
		array(
			'title'  => 'Electronics Recycling (E-Waste)',
			'points' => array(
				'TVs, computers, monitors, printers, and other electronics.',
			),
		),
		array(
			'title'  => 'Yard Debris Removal',
			'points' => array(
				'Branches, leaves, grass clippings, and old patio furniture.',
			),
		),
		array(
			'title'  => 'Construction Debris Hauling',
			'points' => array(
				'Wood, drywall, flooring, and other renovation waste.',
			),
		),
		array(
			'title'  => 'General Household Junk',
			'points' => array(
				'Old toys, clothes, books, tires, and miscellaneous clutter.',
			),
		),
		array(
			'title'  => 'Office & Commercial Junk',
			'points' => array(
				'Office furniture, cubicles, old equipment, and commercial waste.',
			),
		),
	),

	// SIMPLE TOOLS BLOCK USING YOUR QUOTE LINE
	'tools_heading' => 'Plan Your Junk Removal in Minutes',
	'tools_lead'    => 'Contact us today for a free, no-hassle quote on your junk removal project.',
	'tools'         => array(
		array(
			'title'   => 'Free Junk Removal Quote',
			'desc'    => 'Contact us today for a free, no-hassle quote on your junk removal project.',
			'content' => do_shortcode( '[wpforms id="248" title="false" description="false"]' ),
		),
	),

	// PROCESS SECTION
	'process_heading' => 'How Our Junk Removal Process Works',
	'process_lead'    => 'We’ve made our process as simple as possible. Three easy steps are all it takes to go from cluttered to clear.',
	'process'         => array(
		array(
			'step'  => '01',
			'title' => 'Step 1: Get Your Free, No-Obligation Quote',
			'desc'  => 'Give us a call or fill out our online form. Tell us a bit about what you need hauled away, and we’ll give you a free, upfront estimate. We can often provide a quote right over the phone or by looking at a few photos.',
		),
		array(
			'step'  => '02',
			'title' => 'Step 2: We Schedule a Convenient Time',
			'desc'  => 'We’ll work with you to find a pickup time that fits your schedule. We’ll give you a heads-up before we arrive, so you know exactly when to expect us.',
		),
		array(
			'step'  => '03',
			'title' => 'Step 3: We Haul It All Away',
			'desc'  => 'Our friendly, uniformed team will get to work. You just point to the items you want gone, and we’ll handle the rest. We do all the lifting, loading, and cleanup. We’ll even sweep up the area before we leave, ensuring your space is tidy and ready to use.',
		),
	),

	// AUTHORITY SECTION – left empty to avoid adding non-optimized copy
	'autority_heading'  => '',
	'autority_lead'     => '',
	'autority_sections' => array(),

	// TESTIMONIALS
	'testimonials_heading' => 'What Our Oklahoma City Neighbors Say',
	'testimonials_lead'    => 'We’re proud to help our community get organized, one junk pile at a time. But you don’t have to take our word for it.',
	'testimonials'         => array(
		array(
			'quote'  => 'The Bird Dog crew was amazing. They cleared out our entire garage in under an hour. They were professional, friendly, and the price was exactly what they quoted. Highly recommend their junk removal service!',
			'author' => 'Mark T., Edmond',
		),
		array(
			'quote'  => 'I needed an old refrigerator gone, and Bird Dog made it so easy. They were able to come out the next day and had it out of my basement in minutes. A huge relief!',
			'author' => 'Sarah L., Moore',
		),
		array(
			'quote'  => 'We used Bird Dog for a post-renovation cleanup, and they were fantastic. They hauled away a mountain of construction debris and left the site clean. We’ll definitely be using them again.',
			'author' => 'Brian P., Norman',
		),
	),

	// FAQS – intentionally empty, no extra copy invented
	'faqs_heading' => '',
	'faqs_lead'    => '',
	'faqs'         => array(),

	// FINAL CTA
	'final_heading' => 'Ready to Reclaim Your Space?',
	'final_lead'    => 'Don’t let that pile of junk stress you out for another day. Let the friendly professionals at Bird Dog Moving haul it away for you. It’s time to enjoy a clean, clutter-free space.
Contact us today for a free, no-hassle quote on your junk removal project.',
	'related_services' => array(
		array(
			'title' => 'Residential Moving Services',
			'link'  => '/residential-moving/',
		),
		array(
			'title' => 'Office & Commercial Moving',
			'link'  => '/office-moving/',
		),
		array(
			'title' => 'Packing & Unpacking Services',
			'link'  => '/packers-and-movers-okc/',
		),
	),
);

require get_stylesheet_directory() . '/template-parts/service-page.php';

get_footer();