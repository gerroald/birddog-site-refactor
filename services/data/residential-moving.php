<?php
return [
  'slug' => 'residential-moving',
  'name' => 'Residential Moving',
  'content' => [
    'hero' => [
      'title'       => 'Residential Movers OKC: Making Your House a Home',
      'eyebrow'     => 'Local • Licensed • Full-Service',
      'lead'        => 'Moving to a new home is a huge milestone. It’s the start of a new chapter, filled with possibility. But let\'s be real—the process of getting there can feel overwhelming. At Bird Dog Moving, we believe you should be excited about your new home, not stressed about how to get your life there. As your dependable residential movers in OKC, our job is simple: to make your move easy, smooth, and worry-free.',
      'primary_cta' => [
        'label' => 'Get My Free Residential Moving Estimate',
        'url'   => '/contact/#estimate',
      ],
      'secondary_cta' => [
        'label' => 'Call (405) 535-4554',
        'url'   => 'tel:+14055354554',
      ],
      'chips' => [
        'Personalized, Friendly Service',
        'Licensed & Insured Crews',
        'Local Expertise Across OKC',
      ],
      'image' => [],
    ],
    'benefits_heading' => 'Why Choose Bird Dog as Your Local Movers in OKC?',
    'benefits_lead'    => 'Trustworthy crews, honest pricing, and a move plan customized to your home.',
    'benefits'         => [
      [
        'title' => 'Personalized, Friendly Service',
        'desc'  => 'We listen to what you need and build a moving plan that fits. Our local team stays in touch and keeps you informed every step of the way.',
      ],
      [
        'title' => 'We Handle Your Belongings with Care',
        'desc'  => 'From professional-grade blankets to careful handling of fragile items, we treat your belongings as if they were our own.',
      ],
      [
        'title' => 'Unmatched Local Expertise',
        'desc'  => 'We know OKC neighborhoods—from Nichols Hills to Norman—so we can plan routes and logistics that save you time.',
      ],
      [
        'title' => 'Honest, Straightforward Pricing',
        'desc'  => 'Transparent rates, no hidden fees, and upfront communication so you always know what to expect.',
      ],
    ],
    'service_details_heading' => 'What’s Included in Your Residential Move',
    'service_details_lead'    => 'Comprehensive moving services you can mix and match for total peace of mind.',
    'service_details'         => [
      [
        'title'  => 'House, Apartment, and Condo Moving',
        'points' => [
          'Experienced crews for homes of every size.',
          'Logistics tailored to HOAs, elevators, and parking rules.',
          'Flexible scheduling to fit your closing date or lease.',
        ],
      ],
      [
        'title'  => 'Expert Loading & Unloading',
        'points' => [
          'Careful handling to protect your belongings and property.',
          'Efficient truck loading for safe transport.',
          'Room-by-room placement in your new home.',
        ],
      ],
      [
        'title'  => 'Furniture Disassembly & Reassembly',
        'points' => [
          'Beds, tables, and large furniture disassembled and reassembled where you want them.',
          'Professional-grade tools and techniques to protect finishes.',
          'Smart labeling so nothing is misplaced.',
        ],
      ],
      [
        'title'  => 'Packing & Unpacking Services',
        'points' => [
          'Full, partial, or fragile-only packing with high-quality materials.',
          'Kitchen, decor, books, and more wrapped and labeled for easy unpacking.',
          'Optional unpacking so you can settle in faster.',
        ],
      ],
      [
        'title'  => 'Specialty Item Moving',
        'points' => [
          'Pianos, antiques, gun safes, and delicate electronics handled safely.',
          'Extra padding and protection for high-value pieces.',
          'Coordinated logistics for unique items or storage transfers.',
        ],
      ],
      [
        'title'  => 'Floor & Wall Protection',
        'points' => [
          'Floor runners, door jamb protectors, and stair padding prevent scuffs.',
          'Clean pathways and protective wraps for high-traffic areas.',
          'Deposit-friendly approach for rentals, condos, and HOAs.',
        ],
      ],
    ],
    'tools_heading' => 'Plan Your Move in Minutes',
    'tools_lead'    => 'Interactive tools and resources tailored to Oklahoma homes.',
    'tools'         => [
      [
        'title'   => 'Instant Moving Estimate',
        'desc'    => 'Tell us about your home size, inventory, and timing. We send a clear estimate range with crew size recommendations.',
        'content' => do_shortcode('[wpforms id="248" title="false" description="false"]'),
      ],
      [
        'title'   => 'Residential Move Checklist',
        'desc'    => 'Download our pre-move checklist so you can tackle utilities, packing, and change-of-address without the scramble.',
        'content' => sprintf(
          '<a class="svc-tools__link" href="%1$s">Download the checklist →</a>',
          esc_url('/resources/move-day-checklist-okc/')
        ),
      ],
      [
        'title'   => 'Hourly Pricing Guide',
        'desc'    => 'Understand how crew sizes, travel time, and materials factor into your total bill so you can budget confidently.',
        'content' => sprintf(
          '<a class="svc-tools__link" href="%1$s">See pricing scenarios →</a>',
          esc_url('/pricing/')
        ),
      ],
    ],
    'process_heading' => 'How Our Residential Moving Process Works',
    'process_lead'    => 'Simple, transparent steps from the first estimate to your final walkthrough.',
    'process'         => [
      [
        'step'  => '01',
        'title' => 'Get Your Free, No-Hassle Estimate',
        'desc'  => 'Reach out online or by phone to share the basics—home size, move date, and any specialty items. We send a clear estimate with no obligation.',
      ],
      [
        'step'  => '02',
        'title' => 'Build Your Custom Plan',
        'desc'  => 'We confirm timing, crew size, and logistics (elevator reservations, parking, HOA rules) so moving day runs exactly to plan.',
      ],
      [
        'step'  => '03',
        'title' => 'Professional Packing & Prep',
        'desc'  => 'Choose full or partial packing. We use premium materials to protect everything from glassware to heirlooms, labeling every box.',
      ],
      [
        'step'  => '04',
        'title' => 'Move Day Execution',
        'desc'  => 'Our uniformed crew arrives on time, protects high-traffic areas, loads efficiently, and transports your belongings safely.',
      ],
      [
        'step'  => '05',
        'title' => 'Unload & Setup',
        'desc'  => 'We place items where you want them, reassemble furniture, and double-check each room before wrapping up.',
      ],
      [
        'step'  => '06',
        'title' => 'Follow-Up & Support',
        'desc'  => 'We check in after your move for any quick fixes, debris pickup, or support you need during your first week in the new home.',
      ],
    ],
    'authority_heading'  => 'Expert Advice for Oklahoma City Moves',
    'authority_lead'     => 'Actionable insights families ask us for every day.',
    'authority_sections' => [
      [
        'heading' => 'How Much Do Residential Moves Cost in OKC?',
        'body'    => 'Typical OKC home moves range from $480 to $1,150 depending on square footage, crew size, and distance. Our estimates include professional materials, surface protection, and basic valuation—no hidden fuel or weekend fees.',
      ],
      [
        'heading' => 'Protecting Your New Home (and Your Old One)',
        'body'    => 'We coordinate with HOAs, apartments, and property managers to reserve elevators, loading zones, and provide insurance certificates. On move day, we cover floors, corners, and banisters to protect deposits and finishes.',
      ],
      [
        'heading' => 'Licensed, Insured, and Background Checked',
        'body'    => 'Bird Dog Moving is fully licensed in Oklahoma with $2M liability coverage. Every crew member is background-checked, trained, and committed to treating your home with respect.',
      ],
    ],
    'testimonials_heading' => 'What Our Oklahoma City Neighbors Are Saying',
    'testimonials_lead'    => 'Real moves, real families, zero stress.',
    'testimonials'         => [
      [
        'quote'  => 'Bird Dog Moving was incredible from start to finish. The crew was professional, hard-working, and so careful with all our furniture.',
        'author' => 'The Johnson Family, Edmond',
      ],
      [
        'quote'  => 'I can\'t recommend Bird Dog enough. They moved us into our new home in Yukon, and the whole team was fantastic.',
        'author' => 'Michael B., Yukon',
      ],
      [
        'quote'  => 'Moving is the worst, but Bird Dog actually made it easy. They were straightforward with their pricing and did an amazing job.',
        'author' => 'Laura P., The Village',
      ],
    ],
    'testimonials_shortcode' => '[bd_reviews]',
    'faqs_heading' => 'Residential Moving FAQs',
    'faqs_lead'    => 'Straight answers to the questions homeowners ask most.',
    'faqs'         => [
      [
        'q' => 'How far in advance should I book my residential move?',
        'a' => 'Two to four weeks is ideal—especially during peak months (May through September). We can often accommodate rush moves inside 48 hours depending on crew availability.',
      ],
      [
        'q' => 'Do you provide packing materials?',
        'a' => 'Yes. We stock wardrobe boxes, dish packs, TV crates, and eco-friendly totes. Choose materials only or add full packing/unpacking to your estimate.',
      ],
      [
        'q' => 'Can you help with long-distance moves?',
        'a' => 'We handle intrastate Oklahoma moves and can coordinate trusted partners for interstate relocations. Ask your coordinator for long-haul guidance.',
      ],
      [
        'q' => 'Are you insured and background checked?',
        'a' => 'Absolutely. Every mover completes a background check and training program. We carry $2M+ in liability and cargo coverage.',
      ],
    ],
    'final_heading' => 'Let’s Get You Moved into Your New Home',
    'final_lead'    => 'Get a personalized residential moving estimate in minutes—no pressure, just honest pricing.',
    'related_services' => [
      [
        'title' => 'Packing & Unpacking Services',
        'link'  => '/packers-and-movers-okc/',
      ],
      [
        'title' => 'Apartment & Condo Moves',
        'link'  => '/residential-moving/apartment/',
      ],
      [
        'title' => 'Piano & Specialty Moving',
        'link'  => '/specialty-moving/',
      ],
    ],
  ],
  'faq_schema' => [
    [
      'q' => 'How far in advance should I book my residential move?',
      'a' => 'Two to four weeks is ideal—especially during peak months (May through September). We can often accommodate rush moves inside 48 hours depending on crew availability.',
    ],
    [
      'q' => 'Do you provide packing materials?',
      'a' => 'Yes. We stock wardrobe boxes, dish packs, TV crates, and eco-friendly totes. Choose materials only or add full packing/unpacking to your estimate.',
    ],
    [
      'q' => 'Can you help with long-distance moves?',
      'a' => 'We handle intrastate Oklahoma moves and can coordinate trusted partners for interstate relocations. Ask your coordinator for long-haul guidance.',
    ],
    [
      'q' => 'Are you insured and background checked?',
      'a' => 'Absolutely. Every mover completes a background check and training program. We carry $2M+ in liability and cargo coverage.',
    ],
  ],
];
