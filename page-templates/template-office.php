<?php
/**
 * Template Name: Office Moving Service
 *
 * Unified service layout used for residential and commercial pages.
 *
 * @package gp-child-swiftrooter
 */

get_header();

$content = array(
	'hero' => array(
		'title'       => 'Office Movers OKC: Minimize Downtime, Maximize Efficiency',
		'eyebrow'     => 'Commercial • Office • Business Relocation',
		'lead'        => <<<'TEXT'
Relocating your business is a big step, but it shouldn't bring your operations to a halt. At Bird Dog Moving, we understand that when it comes to commercial moves, time is money. Our job is to manage your office relocation with precision and professionalism, ensuring a smooth transition with minimal downtime. As your trusted commercial moving company in Oklahoma City, we handle the complex logistics so you can stay focused on your business.

We’re a hard-working, local crew that knows the ins and outs of business relocation in OKC. From packing up a single office to moving an entire corporate headquarters, we bring the same level of hustle and follow-through to every job. We show up on time, treat your assets with care, and get the job done right.
TEXT,
		'primary_cta' => array(
			'label' => 'Request Your Free Commercial Moving Quote',
			'url'   => '/contact/#estimate',
		),
		'secondary_cta' => array(
			'label' => 'Call (405) 535-4554',
			'url'   => 'tel:+14055354554',
		),
		'chips'       => array(
			'Commercial & Office Specialists',
			'Licensed & Insured Crews',
			'Local Expertise Across OKC',
		),
		'image' => array(),
	),

	// WHY CHOOSE SECTION
	'benefits_heading' => 'Why Choose Bird Dog for Your Office Move?',
	'benefits_lead'    => <<<'TEXT'
Moving a business is more than just lifting boxes. It's about protecting valuable equipment, managing sensitive documents, and executing a detailed plan to get you back up and running as quickly as possible. We’re not just movers; we’re your strategic partners in a successful relocation.
TEXT,
	'benefits'         => array(
		array(
			'title' => 'We Minimize Your Downtime:',
			'desc'  => <<<'TEXT'
Our core focus is efficiency. We work with you to create a detailed moving plan and timeline that works around your business hours, including after-hours and weekend moves. Our goal is to get your new office operational with as little disruption as possible.
TEXT,
		),
		array(
			'title' => 'Your Assets are Our Priority:',
			'desc'  => <<<'TEXT'
From servers and workstations to heavy machinery and confidential files, we have the experience and equipment to move your business assets safely. As a fully licensed and insured commercial moving company, we provide peace of mind that your valuable property is protected every step of the way.
TEXT,
		),
		array(
			'title' => 'Experts in Commercial Logistics:',
			'desc'  => <<<'TEXT'
We handle the details you don’t have time for. Our team coordinates with building management, secures elevator access, and plans for parking and loading dock logistics. We've managed moves for businesses all over the Oklahoma City metro, from downtown high-rises to industrial parks.
TEXT,
		),
		array(
			'title' => 'A Dependable, Professional Team:',
			'desc'  => <<<'TEXT'
When you hire Bird Dog, you get a crew that understands the importance of professionalism. Our uniformed team is trained, efficient, and dedicated to providing a seamless experience. We’re straightforward, honest, and committed to the success of your business relocation in OKC.
TEXT,
		),
	),

	// SERVICES / WHAT'S INCLUDED
	'service_details_heading' => 'Our Business Relocation Services Include:',
	'service_details_lead'    => <<<'TEXT'
We offer a full suite of services to cover every aspect of your office move. We can create a customized package to fit your specific needs.
TEXT,
	'service_details'         => array(
		array(
			'title'  => 'Office Furniture Disassembly & Reassembly',
			'points' => array(
				'Cubicles, desks, workstations, and conference tables.',
			),
		),
		array(
			'title'  => 'IT & Electronics Relocation',
			'points' => array(
				'Safe packing, transport, and placement of computers, servers, and other sensitive equipment.',
			),
		),
		array(
			'title'  => 'Specialty Equipment Moving',
			'points' => array(
				'Expertise in handling heavy or delicate machinery, medical equipment, and other specialized assets.',
			),
		),
		array(
			'title'  => 'Packing & Unpacking Services',
			'points' => array(
				'Full or partial packing options to free up your employees.',
			),
		),
		array(
			'title'  => 'Commercial Storage Solutions',
			'points' => array(
				'Secure, climate-controlled storage for short-term or long-term needs during your transition.',
			),
		),
		array(
			'title'  => 'Debris & Junk Removal',
			'points' => array(
				'Post-move cleanup to clear out unwanted furniture, equipment, and materials.',
			),
		),
	),

	// TOOLS – COMMERCIAL / OFFICE-SPECIFIC
	'tools_heading' => 'Plan Your Office Move in Minutes',
	'tools_lead'    => 'Simple planning tools to help you protect productivity, budget accurately, and keep your team on the same page.',
	'tools'         => array(
		array(
			'title'   => 'Instant Commercial Moving Estimate',
			'desc'    => 'Share your square footage, number of workstations, and desired move dates. We’ll provide a clear, no-surprise estimate with recommended crew size and timeline.',
			'content' => do_shortcode( '[wpforms id="248" title="false" description="false"]' ),
		),
		array(
			'title'   => 'Office Move Timeline & Downtime Planner',
			'desc'    => 'Use our timeline guide to map out milestones like IT cutover, furniture installation, and staff move-in so you can keep operations running throughout the transition.',
			'content' => sprintf(
				'<a class="svc-tools__link" href="%1$s">Download the office move timeline →</a>',
				esc_url( '/resources/office-move-timeline-okc/' )
			),
		),
		array(
			'title'   => 'Employee Communication Email Template',
			'desc'    => 'Make sure your team knows what to expect before, during, and after move day with a simple, customizable email template you can send company-wide.',
			'content' => sprintf(
				'<a class="svc-tools__link" href="%1$s">Get the employee email template →</a>',
				esc_url( '/resources/office-move-employee-email-template/' )
			),
		),
	),

	// PROCESS
	'process_heading' => 'How Our Commercial Moving Process Works',
	'process_lead'    => <<<'TEXT'
A successful office move is built on a solid plan. We’ve streamlined our process to ensure clarity, control, and flawless execution from start to finish.
TEXT,
	'process'         => array(
		array(
			'step'  => '01',
			'title' => 'Step 1: Get Your Custom Commercial Quote',
			'desc'  => <<<'TEXT'
It begins with a detailed consultation. Contact us to schedule an on-site or virtual walkthrough. We’ll assess the scope of your move, discuss your timeline and budget, and provide a comprehensive, transparent quote with no hidden fees.
TEXT,
		),
		array(
			'step'  => '02',
			'title' => 'Step 2: We Build Your Strategic Move Plan',
			'desc'  => <<<'TEXT'
Once you book with us, a dedicated move coordinator will be your single point of contact. We will work with your team to develop a detailed relocation strategy, including floor plans for the new space, a packing and labeling system, and a precise timeline for every phase of the move.
TEXT,
		),
		array(
			'step'  => '03',
			'title' => 'Step 3: Professional Packing & Preparation',
			'desc'  => <<<'TEXT'
Our team can handle all the packing or supplement your staff’s efforts. We use commercial-grade materials to protect everything from IT equipment and electronics to office furniture and sensitive documents. Every box is labeled according to the move plan for efficient placement in your new office.
TEXT,
		),
		array(
			'step'  => '04',
			'title' => 'Step 4: An Efficient and Secure Move',
			'desc'  => <<<'TEXT'
On moving day, our crew executes the plan with precision. We systematically load and transport your assets, ensuring everything is secure. At your new location, we unload and place furniture and boxes according to the predetermined floor plan, making the setup process much faster for your team.
TEXT,
		),
	),

	// AUTHORITY SECTION (OPTIONAL – STILL OPEN FOR LATER)
	'autority_heading'  => '',
	'autority_lead'     => '',
	'autority_sections' => array(),

	// TESTIMONIALS
	'testimonials_heading' => 'What Our OKC Business Clients Are Saying',
	'testimonials_lead'    => <<<'TEXT'
We’re proud to have helped businesses across Oklahoma City make their moves smooth and successful. Here’s what a few of them have to say.
TEXT,
	'testimonials'         => array(
		array(
			'quote'  => <<<'TEXT'
"Bird Dog Moving handled our office relocation over a weekend, and we were fully operational by Monday morning. The entire process was seamless, and the crew was incredibly professional and efficient. I couldn't have asked for a better experience."
TEXT,
			'author' => 'Amanda K., Financial Services Firm',
		),
		array(
			'quote'  => <<<'TEXT'
"The team at Bird Dog was a crucial partner in our move. They coordinated everything and handled our sensitive lab equipment with extreme care. Their attention to detail saved us a significant amount of time and money."
TEXT,
			'author' => 'Dr. Robert Chen, Medical Facility',
		),
		array(
			'quote'  => <<<'TEXT'
"We had to move our entire warehouse, and Bird Dog’s team was phenomenal. They were hard-working, organized, and followed our complex plan perfectly. They are the only commercial movers in OKC I would recommend."
TEXT,
			'author' => 'John D., Distribution Center',
		),
	),

	// FAQS – OFFICE / COMMERCIAL-SPECIFIC
	'faqs_heading' => 'Office Moving FAQs',
	'faqs_lead'    => 'Quick answers to the questions business owners and office managers ask us most.',
	'faqs'         => array(
		array(
			'q' => 'Can you move our office after hours or on weekends to avoid downtime?',
			'a' => 'Yes. Many of our commercial moves are scheduled for evenings or weekends specifically to reduce disruption to your operations. During your consultation, we’ll build a timeline that works around your business hours and any access limitations in your building.',
		),
		array(
			'q' => 'How do you handle our computers, servers, and sensitive IT equipment?',
			'a' => 'We use commercial-grade packing materials, anti-static protection, and a clear labeling system to keep your IT equipment organized and secure. Our crew follows your IT team’s instructions for shutdown, packing, and setup so you can get systems back online quickly.',
		),
		array(
			'q' => 'Can you coordinate with our building management and loading docks?',
			'a' => 'Absolutely. We regularly work with property managers, building engineers, and security teams to arrange elevator reservations, loading dock access, and required insurance documentation. This coordination is built into your move plan.',
		),
		array(
			'q' => 'Do you offer short-term storage during an office renovation or phased move?',
			'a' => 'Yes. We provide secure, climate-controlled commercial storage options for furniture, equipment, and inventory. Whether you need storage for a few days or several months, we can build it into your relocation plan.',
		),
		array(
			'q' => 'How far in advance should we book our office move?',
			'a' => 'For most office moves, four to six weeks of lead time is ideal—especially if you’re coordinating IT changes, furniture installation, or a phased move. That said, we can often accommodate tighter timelines depending on crew and truck availability.',
		),
	),

	// FINAL CTA
	'final_heading' => 'Let’s Plan Your Easiest Move Yet',
	'final_lead'    => <<<'TEXT'
Ready for a business relocation that’s on time, on budget, and free of stress? Let the professional office movers at Bird Dog handle the details. We’re ready to put our hard work and expertise to work for you.

Contact us today for a free, no-obligation quote for your commercial move in Oklahoma City.
TEXT,

	// RELATED SERVICES – POINT TO OTHER COMMERCIAL PAGES AS NEEDED
	'related_services' => array(
		array(
			'title' => 'Warehouse & Industrial Moving',
			'link'  => '/commercial-moving/warehouse-moving-okc/',
		),
		array(
			'title' => 'Packing & Unpacking Services',
			'link'  => '/packers-and-movers-okc/',
		),
		array(
			'title' => 'Long-Distance & Intrastate Oklahoma Moves',
			'link'  => '/commercial-moving/oklahoma-relocations/',
		),
	),
);

require get_stylesheet_directory() . '/template-parts/service-page.php';

get_footer();