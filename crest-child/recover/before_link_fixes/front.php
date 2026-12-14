<?php
/**
 * Home page.
 * Used automatically for the site's front page (see crest_child_page_files() in functions.php).
 *
 * Hero photos: listed in crest_hero_images() in functions.php.
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/* =====================================================================
   SEO: title, meta description, keywords and schema for the home page.
   Must stay above get_header() so these run before <head> is printed.
   ===================================================================== */
$crest_seo_title = 'Best Quantity Surveyors in Kenya | Crest Cost Consultants';
$crest_seo_desc  = 'Our full-service quantity survey firm in Kenya guarantees cost clarity for local & international clients. Click to book your free project cost review.';
$crest_seo_keys  = 'Quantity surveyors in Kenya, Construction project managers in Kenya, Construction cost consultants in Kenya, Quantity surveyors in Nairobi, BOQ preparation services in Kenya';

$crest_title_cb = function () use ( $crest_seo_title ) {
	return $crest_seo_title;
};
$crest_desc_cb = function () use ( $crest_seo_desc ) {
	return $crest_seo_desc;
};

// Title: WordPress core, Yoast SEO and Rank Math.
add_filter( 'pre_get_document_title', $crest_title_cb, 99 );
add_filter( 'wpseo_title', $crest_title_cb, 99 );
add_filter( 'rank_math/frontend/title', $crest_title_cb, 99 );

remove_action( 'wp_head', 'hello_elementor_add_description_meta_tag' ); // no second description from the Hello Elementor parent theme
// Description: replaces the Yoast / Rank Math one if either plugin is active.
add_filter( 'wpseo_metadesc', $crest_desc_cb, 99 );
add_filter( 'rank_math/frontend/description', $crest_desc_cb, 99 );

add_action( 'wp_head', function () use ( $crest_seo_desc, $crest_seo_keys ) {
	// Yoast and Rank Math print their own description tag (filtered above).
	if ( ! defined( 'WPSEO_VERSION' ) && ! class_exists( 'RankMath' ) ) {
		echo '<meta name="description" content="' . esc_attr( $crest_seo_desc ) . '">' . "\n";
	}
	echo '<meta name="keywords" content="' . esc_attr( $crest_seo_keys ) . '">' . "\n";
	echo <<<'CREST_SCHEMA'
<script type="application/ld+json">
{
  "@context": "https://schema.org",
  "@graph": [
    {
      "@type": "WebSite",
      "@id": "https://crestcostconsultants.com/#website",
      "url": "https://crestcostconsultants.com/",
      "name": "Crest Cost Consultants",
      "alternateName": "Crest Cost",
      "inLanguage": "en-KE",
      "publisher": {
        "@id": "https://crestcostconsultants.com/#organization"
      },
      "about": {
        "@id": "https://crestcostconsultants.com/#organization"
      },
      "copyrightHolder": {
        "@id": "https://crestcostconsultants.com/#organization"
      },
      "copyrightYear": 2026,
      "hasPart": [
        {
          "@id": "https://crestcostconsultants.com/services/#webpage"
        },
        {
          "@id": "https://crestcostconsultants.com/sectors/#webpage"
        },
        {
          "@id": "https://crestcostconsultants.com/about-us/#webpage"
        },
        {
          "@id": "https://crestcostconsultants.com/our-story/#webpage"
        },
        {
          "@id": "https://crestcostconsultants.com/quantity-surveyor-offices-in-kenya/#webpage"
        },
        {
          "@id": "https://crestcostconsultants.com/areas-we-serve/#webpage"
        },
        {
          "@id": "https://crestcostconsultants.com/case-studies/#webpage"
        },
        {
          "@id": "https://crestcostconsultants.com/resources/#webpage"
        },
        {
          "@id": "https://crestcostconsultants.com/blog/#webpage"
        },
        {
          "@id": "https://crestcostconsultants.com/knowledge-base/#webpage"
        },
        {
          "@id": "https://crestcostconsultants.com/guides/#webpage"
        },
        {
          "@id": "https://crestcostconsultants.com/calculators/#webpage"
        },
        {
          "@id": "https://crestcostconsultants.com/faqs/#webpage"
        },
        {
          "@id": "https://crestcostconsultants.com/project-cost-review/#webpage"
        },
        {
          "@id": "https://crestcostconsultants.com/kenya-construction-cost-index/#webpage"
        },
        {
          "@id": "https://crestcostconsultants.com/careers/#webpage"
        },
        {
          "@id": "https://crestcostconsultants.com/cpd/#webpage"
        },
        {
          "@id": "https://crestcostconsultants.com/#primary-navigation"
        }
      ]
    },
    {
      "@type": "WebPage",
      "@id": "https://crestcostconsultants.com/#webpage",
      "url": "https://crestcostconsultants.com/",
      "name": "Crest Cost Consultants – Quantity Surveying & Project Management Consultants in Kenya",
      "headline": "Reliable Quantity Surveyors in Kenya",
      "description": "Your project budget may be hiding 7–10% in savings. See what to check before you commit a shilling, and who should be controlling your costs.",
      "inLanguage": "en-KE",
      "isPartOf": {
        "@id": "https://crestcostconsultants.com/#website"
      },
      "about": {
        "@id": "https://crestcostconsultants.com/#organization"
      },
      "mainEntity": {
        "@id": "https://crestcostconsultants.com/#organization"
      },
      "publisher": {
        "@id": "https://crestcostconsultants.com/#organization"
      },
      "primaryImageOfPage": {
        "@id": "https://crestcostconsultants.com/#hero-image"
      },
      "relatedLink": [
        "https://crestcostconsultants.com/services/",
        "https://crestcostconsultants.com/sectors/",
        "https://crestcostconsultants.com/about-us/",
        "https://crestcostconsultants.com/our-story/",
        "https://crestcostconsultants.com/quantity-surveyor-offices-in-kenya/",
        "https://crestcostconsultants.com/areas-we-serve/",
        "https://crestcostconsultants.com/case-studies/",
        "https://crestcostconsultants.com/resources/",
        "https://crestcostconsultants.com/blog/",
        "https://crestcostconsultants.com/knowledge-base/",
        "https://crestcostconsultants.com/guides/",
        "https://crestcostconsultants.com/calculators/",
        "https://crestcostconsultants.com/faqs/",
        "https://crestcostconsultants.com/project-cost-review/",
        "https://crestcostconsultants.com/kenya-construction-cost-index/",
        "https://crestcostconsultants.com/careers/",
        "https://crestcostconsultants.com/cpd/"
      ],
      "hasPart": [
        {
          "@id": "https://crestcostconsultants.com/#primary-navigation"
        }
      ]
    },
    {
      "@type": "SiteNavigationElement",
      "@id": "https://crestcostconsultants.com/#primary-navigation",
      "name": "Primary website navigation",
      "isPartOf": {
        "@id": "https://crestcostconsultants.com/#webpage"
      },
      "hasPart": [
        {
          "@id": "https://crestcostconsultants.com/#nav-services"
        },
        {
          "@id": "https://crestcostconsultants.com/#nav-sectors"
        },
        {
          "@id": "https://crestcostconsultants.com/#nav-diaspora-hub"
        },
        {
          "@id": "https://crestcostconsultants.com/#nav-about-us"
        },
        {
          "@id": "https://crestcostconsultants.com/#nav-resources"
        },
        {
          "@id": "https://crestcostconsultants.com/#nav-contact"
        }
      ]
    },
    {
      "@type": "SiteNavigationElement",
      "@id": "https://crestcostconsultants.com/#nav-services",
      "name": "Services",
      "position": 1,
      "isPartOf": {
        "@id": "https://crestcostconsultants.com/#primary-navigation"
      }
    },
    {
      "@type": "SiteNavigationElement",
      "@id": "https://crestcostconsultants.com/#nav-sectors",
      "name": "Sectors",
      "position": 2,
      "isPartOf": {
        "@id": "https://crestcostconsultants.com/#primary-navigation"
      },
      "hasPart": [
        {
          "@id": "https://crestcostconsultants.com/#nav-developers"
        },
        {
          "@id": "https://crestcostconsultants.com/#nav-diaspora-builders"
        },
        {
          "@id": "https://crestcostconsultants.com/#nav-contractors"
        }
      ]
    },
    {
      "@type": "SiteNavigationElement",
      "@id": "https://crestcostconsultants.com/#nav-developers",
      "name": "Property Developers",
      "url": "https://crestcostconsultants.com/developers/",
      "position": 1,
      "isPartOf": {
        "@id": "https://crestcostconsultants.com/#nav-sectors"
      }
    },
    {
      "@type": "SiteNavigationElement",
      "@id": "https://crestcostconsultants.com/#nav-diaspora-builders",
      "name": "Diaspora Builders",
      "url": "https://crestcostconsultants.com/diaspora/",
      "position": 2,
      "isPartOf": {
        "@id": "https://crestcostconsultants.com/#nav-sectors"
      }
    },
    {
      "@type": "SiteNavigationElement",
      "@id": "https://crestcostconsultants.com/#nav-contractors",
      "name": "Contractors & Construction Businesses",
      "url": "https://crestcostconsultants.com/contractors/",
      "position": 3,
      "isPartOf": {
        "@id": "https://crestcostconsultants.com/#nav-sectors"
      }
    },
    {
      "@type": "SiteNavigationElement",
      "@id": "https://crestcostconsultants.com/#nav-diaspora-hub",
      "name": "Diaspora Hub",
      "position": 3,
      "isPartOf": {
        "@id": "https://crestcostconsultants.com/#primary-navigation"
      }
    },
    {
      "@type": "SiteNavigationElement",
      "@id": "https://crestcostconsultants.com/#nav-about-us",
      "name": "About Us",
      "url": "https://crestcostconsultants.com/about-us/",
      "position": 4,
      "isPartOf": {
        "@id": "https://crestcostconsultants.com/#primary-navigation"
      },
      "hasPart": [
        {
          "@id": "https://crestcostconsultants.com/#nav-our-story"
        },
        {
          "@id": "https://crestcostconsultants.com/#nav-areas-we-serve"
        },
        {
          "@id": "https://crestcostconsultants.com/#nav-case-studies"
        }
      ]
    },
    {
      "@type": "SiteNavigationElement",
      "@id": "https://crestcostconsultants.com/#nav-resources",
      "name": "Resources",
      "url": "https://crestcostconsultants.com/resources/",
      "position": 5,
      "isPartOf": {
        "@id": "https://crestcostconsultants.com/#primary-navigation"
      },
      "hasPart": [
        {
          "@id": "https://crestcostconsultants.com/#nav-blogs"
        },
        {
          "@id": "https://crestcostconsultants.com/#nav-knowledge-base"
        },
        {
          "@id": "https://crestcostconsultants.com/#nav-guides"
        },
        {
          "@id": "https://crestcostconsultants.com/#nav-faqs"
        },
        {
          "@id": "https://crestcostconsultants.com/#nav-calculators"
        },
        {
          "@id": "https://crestcostconsultants.com/#nav-project-cost-review"
        },
        {
          "@id": "https://crestcostconsultants.com/#nav-construction-index"
        },
        {
          "@id": "https://crestcostconsultants.com/#nav-careers"
        },
        {
          "@id": "https://crestcostconsultants.com/#nav-cpd"
        }
      ]
    },
    {
      "@type": "SiteNavigationElement",
      "@id": "https://crestcostconsultants.com/#nav-contact",
      "name": "Contact",
      "url": "https://crestcostconsultants.com/contact-us/",
      "position": 6,
      "isPartOf": {
        "@id": "https://crestcostconsultants.com/#primary-navigation"
      }
    },
    {
      "@type": "SiteNavigationElement",
      "@id": "https://crestcostconsultants.com/#nav-our-story",
      "name": "Our Story",
      "url": "https://crestcostconsultants.com/our-story/",
      "position": 1,
      "isPartOf": {
        "@id": "https://crestcostconsultants.com/#nav-about-us"
      }
    },
    {
      "@type": "SiteNavigationElement",
      "@id": "https://crestcostconsultants.com/#nav-areas-we-serve",
      "name": "Areas We Serve",
      "url": "https://crestcostconsultants.com/areas-we-serve/",
      "position": 2,
      "isPartOf": {
        "@id": "https://crestcostconsultants.com/#nav-about-us"
      }
    },
    {
      "@type": "SiteNavigationElement",
      "@id": "https://crestcostconsultants.com/#nav-case-studies",
      "name": "Case Studies",
      "url": "https://crestcostconsultants.com/case-studies/",
      "position": 3,
      "isPartOf": {
        "@id": "https://crestcostconsultants.com/#nav-about-us"
      }
    },
    {
      "@type": "SiteNavigationElement",
      "@id": "https://crestcostconsultants.com/#nav-blogs",
      "name": "Blogs & News",
      "url": "https://crestcostconsultants.com/blog/",
      "position": 1,
      "isPartOf": {
        "@id": "https://crestcostconsultants.com/#nav-resources"
      }
    },
    {
      "@type": "SiteNavigationElement",
      "@id": "https://crestcostconsultants.com/#nav-knowledge-base",
      "name": "Knowledge Base",
      "url": "https://crestcostconsultants.com/knowledge-base/",
      "position": 2,
      "isPartOf": {
        "@id": "https://crestcostconsultants.com/#nav-resources"
      }
    },
    {
      "@type": "SiteNavigationElement",
      "@id": "https://crestcostconsultants.com/#nav-guides",
      "name": "Guides & E-Books",
      "url": "https://crestcostconsultants.com/guides/",
      "position": 3,
      "isPartOf": {
        "@id": "https://crestcostconsultants.com/#nav-resources"
      }
    },
    {
      "@type": "SiteNavigationElement",
      "@id": "https://crestcostconsultants.com/#nav-faqs",
      "name": "FAQs",
      "url": "https://crestcostconsultants.com/faqs/",
      "position": 4,
      "isPartOf": {
        "@id": "https://crestcostconsultants.com/#nav-resources"
      }
    },
    {
      "@type": "SiteNavigationElement",
      "@id": "https://crestcostconsultants.com/#nav-calculators",
      "name": "Calculators",
      "url": "https://crestcostconsultants.com/calculators/",
      "position": 5,
      "isPartOf": {
        "@id": "https://crestcostconsultants.com/#nav-resources"
      }
    },
    {
      "@type": "SiteNavigationElement",
      "@id": "https://crestcostconsultants.com/#nav-project-cost-review",
      "name": "Project Cost Review",
      "url": "https://crestcostconsultants.com/project-cost-review/",
      "position": 6,
      "isPartOf": {
        "@id": "https://crestcostconsultants.com/#nav-resources"
      }
    },
    {
      "@type": "SiteNavigationElement",
      "@id": "https://crestcostconsultants.com/#nav-construction-index",
      "name": "Construction Index",
      "url": "https://crestcostconsultants.com/kenya-construction-cost-index/",
      "position": 7,
      "isPartOf": {
        "@id": "https://crestcostconsultants.com/#nav-resources"
      }
    },
    {
      "@type": "SiteNavigationElement",
      "@id": "https://crestcostconsultants.com/#nav-careers",
      "name": "Careers",
      "url": "https://crestcostconsultants.com/careers/",
      "position": 8,
      "isPartOf": {
        "@id": "https://crestcostconsultants.com/#nav-resources"
      }
    },
    {
      "@type": "SiteNavigationElement",
      "@id": "https://crestcostconsultants.com/#nav-cpd",
      "name": "Continuous Professional Development (CPD)",
      "url": "https://crestcostconsultants.com/cpd/",
      "position": 9,
      "isPartOf": {
        "@id": "https://crestcostconsultants.com/#nav-resources"
      }
    },
    {
      "@type": "LocalBusiness",
      "@id": "https://crestcostconsultants.com/#organization",
      "name": "Crest Cost Consultants",
      "alternateName": "Crest Cost",
      "url": "https://crestcostconsultants.com/",
      "description": "Crest Cost Consultants is a Kenya-based quantity surveying and construction project management practice. We help property developers, homeowners, investors, businesses, contractors and organisations plan, procure, manage and control construction costs, programmes, contracts and project delivery. Our services include project feasibility and cost planning, Bills of Quantities, value engineering, procurement and tender management, project management, cost control, contract administration, forensic audit and claims support, final accounts, deliverable acceptance and project documentation. We serve construction projects throughout Kenya, including projects for Kenyan clients based abroad and international clients with construction interests in Kenya.",
      "foundingDate": "2018-04-13",
      "telephone": "+254700903141",
      "email": "info@crestcostconsultants.com",
      "logo": {
        "@id": "https://crestcostconsultants.com/#logo"
      },
      "image": {
        "@id": "https://crestcostconsultants.com/#hero-image"
      },
      "slogan": "Know the Cost. Challenge the Cost. Control the Cost. Protect the Investment.",
      "address": {
        "@type": "PostalAddress",
        "streetAddress": "Royal Offices, 4th Floor, Room 49, Mogotio Road, Westlands",
        "addressLocality": "Nairobi",
        "addressRegion": "Nairobi County",
        "postalCode": "00800",
        "addressCountry": "KE"
      },
      "geo": {
        "@type": "GeoCoordinates",
        "latitude": -1.266532,
        "longitude": 36.807053
      },
      "hasMap": "https://www.google.com/maps/place/Royal+Offices,+4th+Floor+Mogotio+Rd,+Nairobi/@-1.266532,36.807053,17z/data=!4m6!3m5!1s0x182f173c31ec96e3:0xbdb9e6c674bf39a2!8m2!3d-1.266532!4d36.807053",
      "openingHoursSpecification": [
        {
          "@type": "OpeningHoursSpecification",
          "dayOfWeek": [
            "Monday",
            "Tuesday",
            "Wednesday",
            "Thursday",
            "Friday"
          ],
          "opens": "08:00",
          "closes": "17:00"
        },
        {
          "@type": "OpeningHoursSpecification",
          "dayOfWeek": "Saturday",
          "opens": "08:00",
          "closes": "12:00"
        }
      ],
      "areaServed": {
        "@type": "Country",
        "name": "Kenya"
      },
      "sameAs": [
        "https://www.linkedin.com/company/crest-cost-consultants/",
        "https://www.facebook.com/share/18xDeksu2c/",
        "https://www.instagram.com/crestcostconsultants/",
        "https://youtube.com/@crestcostconsultants",
        "https://x.com/crestcost",
        "https://www.tiktok.com/@crestcostconsultants"
      ],
      "contactPoint": {
        "@type": "ContactPoint",
        "contactType": "Business enquiries and project consultations",
        "telephone": "+254700903141",
        "email": "info@crestcostconsultants.com",
        "availableLanguage": [
          "English",
          "Swahili",
          "French",
          "German",
          "Spanish",
          "Italian",
          "Portuguese",
          "Dutch",
          "Russian",
          "Hindi",
          "Chinese (Simplified)",
          "Arabic"
        ]
      },
      "founder": {
        "@id": "https://crestcostconsultants.com/#stephen-njoroge-mwangi"
      },
      "memberOf": {
        "@id": "https://iqskenya.org/#organization"
      },
      "hasCredential": [
        {
          "@id": "https://crestcostconsultants.com/#boraqs-firm-registration"
        },
        {
          "@id": "https://crestcostconsultants.com/#nca-category-2"
        }
      ],
      "hasOfferCatalog": {
        "@id": "https://crestcostconsultants.com/#service-catalog"
      },
      "makesOffer": {
        "@id": "https://crestcostconsultants.com/#free-project-feasibility-review-offer"
      },
      "knowsAbout": [
        "Quantity surveying",
        "Construction project management",
        "Project feasibility and cost planning",
        "Bills of Quantities and cost estimation",
        "Value engineering and cost optimisation",
        "Procurement and tender management",
        "Construction cost control",
        "Contract administration",
        "Forensic cost audit and claims assessment",
        "Final accounts and project closeout",
        "Residential construction",
        "Commercial property development",
        "Industrial and manufacturing projects",
        "Warehousing and logistics",
        "Data centres and telecommunications facilities",
        "Healthcare and education facilities",
        "Energy and power projects",
        "Infrastructure and civil works",
        "Ports and maritime infrastructure",
        "Urban transport and rail projects",
        "Government and donor-funded construction projects"
      ],
      "mainEntityOfPage": {
        "@id": "https://crestcostconsultants.com/#webpage"
      }
    },
    {
      "@type": "ImageObject",
      "@id": "https://crestcostconsultants.com/#hero-image",
      "url": "https://crestcostconsultants.com/wp-content/uploads/2026/11/Photo-showing-a-clients-construction-journey-from-project-inception-to-completion.png",
      "contentUrl": "https://crestcostconsultants.com/wp-content/uploads/2026/11/Photo-showing-a-clients-construction-journey-from-project-inception-to-completion.png",
      "width": 1672,
      "height": 941,
      "caption": "A client's construction journey from project inception through site execution to completion."
    },
    {
      "@type": "ImageObject",
      "@id": "https://crestcostconsultants.com/#logo",
      "url": "https://crestcostconsultants.com/wp-content/uploads/2026/10/logo-deep.png",
      "contentUrl": "https://crestcostconsultants.com/wp-content/uploads/2026/10/logo-deep.png",
      "caption": "Crest Cost Consultants official logo"
    },
    {
      "@type": "Person",
      "@id": "https://crestcostconsultants.com/#stephen-njoroge-mwangi",
      "name": "Stephen Njoroge Mwangi",
      "jobTitle": "Founder and Lead Quantity Surveyor",
      "worksFor": {
        "@id": "https://crestcostconsultants.com/#organization"
      },
      "alumniOf": {
        "@id": "https://www.tukenya.ac.ke/#organization"
      },
      "memberOf": {
        "@id": "https://iqskenya.org/#organization"
      },
      "hasCredential": [
        {
          "@id": "https://crestcostconsultants.com/#stephen-boraqs-registration"
        },
        {
          "@id": "https://crestcostconsultants.com/#stephen-bachelor-of-quantity-survey"
        }
      ],
      "knowsAbout": [
        "Quantity surveying",
        "Construction project management",
        "Cost planning",
        "Bills of Quantities",
        "Value engineering",
        "Procurement and tender management",
        "Construction cost control",
        "Contract administration"
      ]
    },
    {
      "@type": "Organization",
      "@id": "https://boraqs.go.ke/#organization",
      "name": "Board of Registration of Architects and Quantity Surveyors of Kenya",
      "alternateName": "BORAQS",
      "url": "https://boraqs.go.ke/"
    },
    {
      "@type": "Organization",
      "@id": "https://iqskenya.org/#organization",
      "name": "Institute of Quantity Surveyors of Kenya",
      "alternateName": "IQSK",
      "url": "https://iqskenya.org/"
    },
    {
      "@type": "Organization",
      "@id": "https://www.nca.go.ke/#organization",
      "name": "National Construction Authority",
      "alternateName": "NCA",
      "url": "https://www.nca.go.ke/"
    },
    {
      "@type": "CollegeOrUniversity",
      "@id": "https://www.tukenya.ac.ke/#organization",
      "name": "Technical University of Kenya",
      "url": "https://www.tukenya.ac.ke/"
    },
    {
      "@type": "Credential",
      "@id": "https://crestcostconsultants.com/#boraqs-firm-registration",
      "name": "BORAQS firm registration",
      "credentialCategory": "Quantity Surveyors and Construction Project Managers",
      "recognizedBy": {
        "@id": "https://boraqs.go.ke/#organization"
      },
      "validIn": {
        "@type": "Country",
        "name": "Kenya"
      }
    },
    {
      "@type": "Credential",
      "@id": "https://crestcostconsultants.com/#nca-category-2",
      "name": "National Construction Authority Category 2 registration",
      "credentialCategory": "NCA Category 2",
      "recognizedBy": {
        "@id": "https://www.nca.go.ke/#organization"
      },
      "validIn": {
        "@type": "Country",
        "name": "Kenya"
      }
    },
    {
      "@type": "Credential",
      "@id": "https://crestcostconsultants.com/#stephen-boraqs-registration",
      "name": "BORAQS individual registration",
      "credentialCategory": "Quantity Surveyors and Construction Project Managers",
      "recognizedBy": {
        "@id": "https://boraqs.go.ke/#organization"
      },
      "validIn": {
        "@type": "Country",
        "name": "Kenya"
      }
    },
    {
      "@type": "EducationalOccupationalCredential",
      "@id": "https://crestcostconsultants.com/#stephen-bachelor-of-quantity-survey",
      "name": "Bachelor of Quantity Survey, Second Class Upper",
      "credentialCategory": "Bachelor's degree",
      "educationalLevel": "Bachelor's degree",
      "recognizedBy": {
        "@id": "https://www.tukenya.ac.ke/#organization"
      },
      "validIn": {
        "@type": "Country",
        "name": "Kenya"
      }
    },
    {
      "@type": "Service",
      "@id": "https://crestcostconsultants.com/#service-project-feasibility-cost-planning",
      "name": "Project Feasibility and Cost Planning",
      "provider": {
        "@id": "https://crestcostconsultants.com/#organization"
      },
      "areaServed": {
        "@type": "Country",
        "name": "Kenya"
      }
    },
    {
      "@type": "Service",
      "@id": "https://crestcostconsultants.com/#service-bills-of-quantities-cost-estimations",
      "name": "Bills of Quantities and Cost Estimations",
      "provider": {
        "@id": "https://crestcostconsultants.com/#organization"
      },
      "areaServed": {
        "@type": "Country",
        "name": "Kenya"
      }
    },
    {
      "@type": "Service",
      "@id": "https://crestcostconsultants.com/#service-value-engineering-cost-optimization",
      "name": "Value Engineering and Cost Optimization",
      "provider": {
        "@id": "https://crestcostconsultants.com/#organization"
      },
      "areaServed": {
        "@type": "Country",
        "name": "Kenya"
      }
    },
    {
      "@type": "Service",
      "@id": "https://crestcostconsultants.com/#service-procurement-tender-management",
      "name": "Procurement and Tender Management",
      "provider": {
        "@id": "https://crestcostconsultants.com/#organization"
      },
      "areaServed": {
        "@type": "Country",
        "name": "Kenya"
      }
    },
    {
      "@type": "Service",
      "@id": "https://crestcostconsultants.com/#service-project-management-program-control",
      "name": "Project Management and Program Control",
      "provider": {
        "@id": "https://crestcostconsultants.com/#organization"
      },
      "areaServed": {
        "@type": "Country",
        "name": "Kenya"
      }
    },
    {
      "@type": "Service",
      "@id": "https://crestcostconsultants.com/#service-cost-control",
      "name": "Cost Control",
      "provider": {
        "@id": "https://crestcostconsultants.com/#organization"
      },
      "areaServed": {
        "@type": "Country",
        "name": "Kenya"
      }
    },
    {
      "@type": "Service",
      "@id": "https://crestcostconsultants.com/#service-contract-administration",
      "name": "Contract Administration",
      "provider": {
        "@id": "https://crestcostconsultants.com/#organization"
      },
      "areaServed": {
        "@type": "Country",
        "name": "Kenya"
      }
    },
    {
      "@type": "Service",
      "@id": "https://crestcostconsultants.com/#service-final-accounts-closeout",
      "name": "Final Accounts and Closeout",
      "provider": {
        "@id": "https://crestcostconsultants.com/#organization"
      },
      "areaServed": {
        "@type": "Country",
        "name": "Kenya"
      }
    },
    {
      "@type": "Service",
      "@id": "https://crestcostconsultants.com/#service-forensic-audit-claims-dispute-resolution",
      "name": "Forensic Audit, Claims and Dispute Resolution",
      "provider": {
        "@id": "https://crestcostconsultants.com/#organization"
      },
      "areaServed": {
        "@type": "Country",
        "name": "Kenya"
      }
    },
    {
      "@type": "Service",
      "@id": "https://crestcostconsultants.com/#service-deliverable-acceptance-closure",
      "name": "Deliverable Acceptance and Closure",
      "provider": {
        "@id": "https://crestcostconsultants.com/#organization"
      },
      "areaServed": {
        "@type": "Country",
        "name": "Kenya"
      }
    },
    {
      "@type": "Service",
      "@id": "https://crestcostconsultants.com/#service-documentation-knowledge-archiving",
      "name": "Documentation and Knowledge Archiving",
      "provider": {
        "@id": "https://crestcostconsultants.com/#organization"
      },
      "areaServed": {
        "@type": "Country",
        "name": "Kenya"
      }
    },
    {
      "@type": "OfferCatalog",
      "@id": "https://crestcostconsultants.com/#service-catalog",
      "name": "Quantity Surveying and Construction Project Management Services",
      "url": "https://crestcostconsultants.com/services/",
      "itemListElement": [
        {
          "@type": "Offer",
          "itemOffered": {
            "@id": "https://crestcostconsultants.com/#service-project-feasibility-cost-planning"
          }
        },
        {
          "@type": "Offer",
          "itemOffered": {
            "@id": "https://crestcostconsultants.com/#service-bills-of-quantities-cost-estimations"
          }
        },
        {
          "@type": "Offer",
          "itemOffered": {
            "@id": "https://crestcostconsultants.com/#service-value-engineering-cost-optimization"
          }
        },
        {
          "@type": "Offer",
          "itemOffered": {
            "@id": "https://crestcostconsultants.com/#service-procurement-tender-management"
          }
        },
        {
          "@type": "Offer",
          "itemOffered": {
            "@id": "https://crestcostconsultants.com/#service-project-management-program-control"
          }
        },
        {
          "@type": "Offer",
          "itemOffered": {
            "@id": "https://crestcostconsultants.com/#service-cost-control"
          }
        },
        {
          "@type": "Offer",
          "itemOffered": {
            "@id": "https://crestcostconsultants.com/#service-contract-administration"
          }
        },
        {
          "@type": "Offer",
          "itemOffered": {
            "@id": "https://crestcostconsultants.com/#service-final-accounts-closeout"
          }
        },
        {
          "@type": "Offer",
          "itemOffered": {
            "@id": "https://crestcostconsultants.com/#service-forensic-audit-claims-dispute-resolution"
          }
        },
        {
          "@type": "Offer",
          "itemOffered": {
            "@id": "https://crestcostconsultants.com/#service-deliverable-acceptance-closure"
          }
        },
        {
          "@type": "Offer",
          "itemOffered": {
            "@id": "https://crestcostconsultants.com/#service-documentation-knowledge-archiving"
          }
        }
      ]
    },
    {
      "@type": "Service",
      "@id": "https://crestcostconsultants.com/#free-project-feasibility-review",
      "name": "Free Project Feasibility Review",
      "description": "A no-obligation review of a proposed construction project, including a budgetary cost range, financial feasibility, funding and cash-flow considerations, opportunities for cost optimisation, and recommended next steps. The review is free for projects within Nairobi. Site visits outside Nairobi may involve travel and accommodation costs agreed in advance.",
      "provider": {
        "@id": "https://crestcostconsultants.com/#organization"
      },
      "areaServed": {
        "@type": "City",
        "name": "Nairobi",
        "containedInPlace": {
          "@type": "Country",
          "name": "Kenya"
        }
      }
    },
    {
      "@type": "Offer",
      "@id": "https://crestcostconsultants.com/#free-project-feasibility-review-offer",
      "name": "Free, no-obligation Project Feasibility Review",
      "description": "The review is stated to be worth KES 60,000 and is offered at no charge for projects within Nairobi. It normally takes approximately 1.5 to 2 hours. Clients may meet the team at its Nairobi office or arrange a virtual consultation. Travel and accommodation for out-of-Nairobi site visits are agreed upfront.",
      "price": 0,
      "priceCurrency": "KES",
      "eligibleRegion": {
        "@type": "City",
        "name": "Nairobi",
        "containedInPlace": {
          "@type": "Country",
          "name": "Kenya"
        }
      },
      "url": "https://crestcostconsultants.com/",
      "seller": {
        "@id": "https://crestcostconsultants.com/#organization"
      },
      "itemOffered": {
        "@id": "https://crestcostconsultants.com/#free-project-feasibility-review"
      }
    },
    {
      "@type": "WebPage",
      "@id": "https://crestcostconsultants.com/services/#webpage",
      "url": "https://crestcostconsultants.com/services/",
      "name": "Services",
      "inLanguage": "en-KE",
      "isPartOf": {
        "@id": "https://crestcostconsultants.com/#website"
      },
      "publisher": {
        "@id": "https://crestcostconsultants.com/#organization"
      }
    },
    {
      "@type": "WebPage",
      "@id": "https://crestcostconsultants.com/sectors/#webpage",
      "url": "https://crestcostconsultants.com/sectors/",
      "name": "Sectors",
      "inLanguage": "en-KE",
      "isPartOf": {
        "@id": "https://crestcostconsultants.com/#website"
      },
      "publisher": {
        "@id": "https://crestcostconsultants.com/#organization"
      }
    },
    {
      "@type": "WebPage",
      "@id": "https://crestcostconsultants.com/about-us/#webpage",
      "url": "https://crestcostconsultants.com/about-us/",
      "name": "About Us",
      "inLanguage": "en-KE",
      "isPartOf": {
        "@id": "https://crestcostconsultants.com/#website"
      },
      "publisher": {
        "@id": "https://crestcostconsultants.com/#organization"
      }
    },
    {
      "@type": "WebPage",
      "@id": "https://crestcostconsultants.com/our-story/#webpage",
      "url": "https://crestcostconsultants.com/our-story/",
      "name": "Our Story",
      "inLanguage": "en-KE",
      "isPartOf": {
        "@id": "https://crestcostconsultants.com/#website"
      },
      "publisher": {
        "@id": "https://crestcostconsultants.com/#organization"
      }
    },
    {
      "@type": "WebPage",
      "@id": "https://crestcostconsultants.com/quantity-surveyor-offices-in-kenya/#webpage",
      "url": "https://crestcostconsultants.com/quantity-surveyor-offices-in-kenya/",
      "name": "Quantity Surveyor Offices in Kenya",
      "inLanguage": "en-KE",
      "isPartOf": {
        "@id": "https://crestcostconsultants.com/#website"
      },
      "publisher": {
        "@id": "https://crestcostconsultants.com/#organization"
      }
    },
    {
      "@type": "WebPage",
      "@id": "https://crestcostconsultants.com/areas-we-serve/#webpage",
      "url": "https://crestcostconsultants.com/areas-we-serve/",
      "name": "Areas We Serve",
      "inLanguage": "en-KE",
      "isPartOf": {
        "@id": "https://crestcostconsultants.com/#website"
      },
      "publisher": {
        "@id": "https://crestcostconsultants.com/#organization"
      }
    },
    {
      "@type": "WebPage",
      "@id": "https://crestcostconsultants.com/case-studies/#webpage",
      "url": "https://crestcostconsultants.com/case-studies/",
      "name": "Case Studies",
      "inLanguage": "en-KE",
      "isPartOf": {
        "@id": "https://crestcostconsultants.com/#website"
      },
      "publisher": {
        "@id": "https://crestcostconsultants.com/#organization"
      }
    },
    {
      "@type": "WebPage",
      "@id": "https://crestcostconsultants.com/resources/#webpage",
      "url": "https://crestcostconsultants.com/resources/",
      "name": "Resources",
      "inLanguage": "en-KE",
      "isPartOf": {
        "@id": "https://crestcostconsultants.com/#website"
      },
      "publisher": {
        "@id": "https://crestcostconsultants.com/#organization"
      }
    },
    {
      "@type": "WebPage",
      "@id": "https://crestcostconsultants.com/blog/#webpage",
      "url": "https://crestcostconsultants.com/blog/",
      "name": "Blogs",
      "inLanguage": "en-KE",
      "isPartOf": {
        "@id": "https://crestcostconsultants.com/#website"
      },
      "publisher": {
        "@id": "https://crestcostconsultants.com/#organization"
      }
    },
    {
      "@type": "WebPage",
      "@id": "https://crestcostconsultants.com/knowledge-base/#webpage",
      "url": "https://crestcostconsultants.com/knowledge-base/",
      "name": "Knowledge Base",
      "inLanguage": "en-KE",
      "isPartOf": {
        "@id": "https://crestcostconsultants.com/#website"
      },
      "publisher": {
        "@id": "https://crestcostconsultants.com/#organization"
      }
    },
    {
      "@type": "WebPage",
      "@id": "https://crestcostconsultants.com/guides/#webpage",
      "url": "https://crestcostconsultants.com/guides/",
      "name": "Guides and E-Books",
      "inLanguage": "en-KE",
      "isPartOf": {
        "@id": "https://crestcostconsultants.com/#website"
      },
      "publisher": {
        "@id": "https://crestcostconsultants.com/#organization"
      }
    },
    {
      "@type": "WebPage",
      "@id": "https://crestcostconsultants.com/calculators/#webpage",
      "url": "https://crestcostconsultants.com/calculators/",
      "name": "Calculators",
      "inLanguage": "en-KE",
      "isPartOf": {
        "@id": "https://crestcostconsultants.com/#website"
      },
      "publisher": {
        "@id": "https://crestcostconsultants.com/#organization"
      }
    },
    {
      "@type": "WebPage",
      "@id": "https://crestcostconsultants.com/faqs/#webpage",
      "url": "https://crestcostconsultants.com/faqs/",
      "name": "FAQs",
      "inLanguage": "en-KE",
      "isPartOf": {
        "@id": "https://crestcostconsultants.com/#website"
      },
      "publisher": {
        "@id": "https://crestcostconsultants.com/#organization"
      }
    },
    {
      "@type": "WebPage",
      "@id": "https://crestcostconsultants.com/kenya-construction-cost-index/#webpage",
      "url": "https://crestcostconsultants.com/kenya-construction-cost-index/",
      "name": "Kenya Construction Index",
      "inLanguage": "en-KE",
      "isPartOf": {
        "@id": "https://crestcostconsultants.com/#website"
      },
      "publisher": {
        "@id": "https://crestcostconsultants.com/#organization"
      }
    },
    {
      "@type": "WebPage",
      "@id": "https://crestcostconsultants.com/careers/#webpage",
      "url": "https://crestcostconsultants.com/careers/",
      "name": "Careers",
      "inLanguage": "en-KE",
      "isPartOf": {
        "@id": "https://crestcostconsultants.com/#website"
      },
      "publisher": {
        "@id": "https://crestcostconsultants.com/#organization"
      }
    },
    {
      "@type": "WebPage",
      "@id": "https://crestcostconsultants.com/cpd/#webpage",
      "url": "https://crestcostconsultants.com/cpd/",
      "name": "Continuous Professional Development",
      "inLanguage": "en-KE",
      "isPartOf": {
        "@id": "https://crestcostconsultants.com/#website"
      },
      "publisher": {
        "@id": "https://crestcostconsultants.com/#organization"
      }
    },
    {
      "@type": "WebPage",
      "@id": "https://crestcostconsultants.com/project-cost-review/#webpage",
      "url": "https://crestcostconsultants.com/project-cost-review/",
      "name": "Project Cost Review",
      "inLanguage": "en-KE",
      "isPartOf": {
        "@id": "https://crestcostconsultants.com/#website"
      },
      "publisher": {
        "@id": "https://crestcostconsultants.com/#organization"
      }
    }
  ]
}
</script>
CREST_SCHEMA;
	echo "\n";
}, 5 );

get_header();

$hero_images = crest_hero_images();
?>
<main id="content" class="crest-page crest-home">

  <!-- ==================================================================
       1. HERO
       ================================================================== -->
  <section id="crest-hero" aria-labelledby="crest-hero-title">

    <!-- Background slider: photos listed in crest_hero_images() in functions.php -->
    <div class="ch-slides" aria-hidden="true">
  <?php foreach ( $hero_images as $i => $url ) : ?>
      <?php if ( 0 === $i ) : ?>
      <div class="ch-slide is-on" style="background-image:url('<?php echo esc_url( $url ); ?>')"></div>
      <?php else : ?>
      <div class="ch-slide" data-bg="<?php echo esc_url( $url ); ?>"></div><!-- loaded by script.js once the page has loaded -->
      <?php endif; ?>
  <?php endforeach; ?>
    </div>

    <div class="ch-wrap">
      <!-- the eyebrow, with a row of client logos and the client count beside it (crest_proof_faces() in functions.php) -->
      <div class="ch-top">
        <?php crest_proof_faces(); ?>
        <p class="ch-eyebrow">Free Project Cost Review. <em>Limited Slots</em></p>
      </div>

      <div class="ch-grid">
        <div class="ch-left">
          <div class="ch-head">
            <h1 class="ch-title" id="crest-hero-title"><span class="ln"><span class="w"><span style="--i:0">Reliable</span></span> <span class="w"><span style="--i:1">Quantity</span></span></span> <span class="ln"><span class="w"><span style="--i:2">Surveyors</span></span> <span class="w"><span style="--i:3">in</span></span> <span class="w"><span style="--i:4" class="ch-key">Kenya</span></span></span></h1>
          </div>

          <h2 class="ch-sub">Trusted quantity surveyors in Kenya for property developers, commercial &amp; industrial project owners, investors, contractors and Kenyans building from abroad. We’re all about cost clarity, numbers that make sense, and a project you know is feasible before you commit a cent.</h2>

          <ul class="ch-points">
            <li class="ch-pt"><span class="ch-tick" aria-hidden="true"><svg viewBox="0 0 24 24" focusable="false"><polygon points="2,12.5 5.5,9 10,13.5 18.5,5 22,8.5 10,20.5"/></svg></span><span class="ch-txt">Guaranteed 7%-10% average project-cost saving</span></li>
            <li class="ch-pt"><span class="ch-tick" aria-hidden="true"><svg viewBox="0 0 24 24" focusable="false"><polygon points="2,12.5 5.5,9 10,13.5 18.5,5 22,8.5 10,20.5"/></svg></span><span class="ch-txt">Project cost clarity before money is committed</span></li>
            <li class="ch-pt"><span class="ch-tick" aria-hidden="true"><svg viewBox="0 0 24 24" focusable="false"><polygon points="2,12.5 5.5,9 10,13.5 18.5,5 22,8.5 10,20.5"/></svg></span><span class="ch-txt">Independent cost control on your side</span></li>
            <li class="ch-pt"><span class="ch-tick" aria-hidden="true"><svg viewBox="0 0 24 24" focusable="false"><polygon points="2,12.5 5.5,9 10,13.5 18.5,5 22,8.5 10,20.5"/></svg></span><span class="ch-txt">Construction &amp; contractor experience, not just calculations</span></li>
            <li class="ch-pt"><span class="ch-tick" aria-hidden="true"><svg viewBox="0 0 24 24" focusable="false"><polygon points="2,12.5 5.5,9 10,13.5 18.5,5 22,8.5 10,20.5"/></svg></span><span class="ch-txt">Guaranteed accountability &amp; accuracy</span></li>
            <li class="ch-pt"><span class="ch-tick" aria-hidden="true"><svg viewBox="0 0 24 24" focusable="false"><polygon points="2,12.5 5.5,9 10,13.5 18.5,5 22,8.5 10,20.5"/></svg></span><span class="ch-txt">Guaranteed building safety from project inception</span></li>
            <li class="ch-pt"><span class="ch-tick" aria-hidden="true"><svg viewBox="0 0 24 24" focusable="false"><polygon points="2,12.5 5.5,9 10,13.5 18.5,5 22,8.5 10,20.5"/></svg></span><span class="ch-txt">Guaranteed project insurance without additional costs.</span></li>
          </ul>

          <div class="ch-cta-row">
            <a class="ch-cta" href="#crest-form">Book Free Project Cost Review</a>
            <a class="ch-cta2" href="mailto:info@crestcostconsultants.com">Hire Us</a>
          </div>
        </div>

        <div class="ch-side">
          <div class="ch-offer">
            <h2 class="ch-offer__title" id="ch-offer-title">Get A Free Cost Review &amp; Custom Quote</h2>
            <ul class="ch-offer__points">
              <li class="ch-pt"><span class="ch-tick" aria-hidden="true"><svg viewBox="0 0 24 24" focusable="false"><polygon points="2,12.5 5.5,9 10,13.5 18.5,5 22,8.5 10,20.5"/></svg></span><span class="ch-txt">No-obligation to hire us</span></li>
              <li class="ch-pt"><span class="ch-tick" aria-hidden="true"><svg viewBox="0 0 24 24" focusable="false"><polygon points="2,12.5 5.5,9 10,13.5 18.5,5 22,8.5 10,20.5"/></svg></span><span class="ch-txt">Discover Potential Savings</span></li>
              <li class="ch-pt"><span class="ch-tick" aria-hidden="true"><svg viewBox="0 0 24 24" focusable="false"><polygon points="2,12.5 5.5,9 10,13.5 18.5,5 22,8.5 10,20.5"/></svg></span><span class="ch-txt">Friendly Expert Support</span></li>
              <li class="ch-pt"><span class="ch-tick" aria-hidden="true"><svg viewBox="0 0 24 24" focusable="false"><polygon points="2,12.5 5.5,9 10,13.5 18.5,5 22,8.5 10,20.5"/></svg></span><span class="ch-txt">Personalised Quotation</span></li>
            </ul>
            <?php crest_reviewed_logos(); ?>
          </div>
          <?php crest_hero_form(); ?>
        </div>

        <!-- the arrow from "Kenya" to the form (wide screens; script.js draws its path) -->
        <svg class="ch-arrow" aria-hidden="true" focusable="false"><path class="ch-arrow__line" d=""/><path class="ch-arrow__head" d=""/></svg>
      </div>
    </div>

  </section>

  <!-- ==================================================================
       COMPANY LOGOS AND KEY FIGURES (lists in functions.php: crest_reviewed_companies(), crest_proof_stats(), crest_accreditation_logos())
       ================================================================== -->
  <section id="crest-proof" aria-label="Companies we have worked with and key figures">
    <!-- measuring-rule strip directly under the hero -->
    <div class="pf-rule" aria-hidden="true"></div>

    <div class="pf-wrap">
      <div data-reveal>
        <h2 class="pf-head">Companies We Have Worked With</h2>
        <?php crest_proof_logos( crest_reviewed_companies() ); ?>
      </div>

      <dl class="pf-stats" data-reveal>
        <?php foreach ( crest_proof_stats() as $label => $figure ) : ?>
          <div class="pf-stat"><dd><?php echo esc_html( $figure ); ?></dd><dt><?php echo esc_html( $label ); ?></dt></div>
        <?php endforeach; ?>
      </dl>

      <div data-reveal>
        <h2 class="pf-head">Accreditations, memberships &amp; recognitions</h2>
        <?php crest_proof_logos( crest_accreditation_logos(), 4, crest_accreditation_in_progress() ); ?>
      </div>
    </div>
  </section>

  <!-- ==================================================================
       2. REPUTABLE QUANTITY SURVEYORS IN KENYA WHO MAKE THE PROJECT MAKE SENSE
       ================================================================== -->
  <?php $img = crest_intro_images(); ?>
  <section id="crest-intro" aria-labelledby="crest-intro-title">

    <!-- A. The story: the photo beside the opening text and the lesson -->
    <div class="in-story">
      <div class="in-wrap in-head" data-reveal>
        <h2 class="in-title" id="crest-intro-title">Reputable Quantity Survey Firm in Kenya <span>Which Makes the Project Make Sense</span></h2>
      </div>

      <div class="in-wrap in-story__grid">
        <figure class="in-story__media" data-reveal>
          <img src="<?php echo esc_url( $img['story'] ); ?>" alt="" loading="lazy" decoding="async">
        </figure>

        <div class="in-story__copy" data-reveal style="--d:1">
          <p class="in-lead">If you are looking for a <strong>quantity survey firm in Kenya</strong> to help you start or manage a construction project, this is the most important message you will read before committing your money. You could be a property developer, a Kenyan in the diaspora building back home, a first-time homeowner, a property investor, a business owner developing new premises, or an owner responsible for a commercial, industrial or technically complex project.</p>

          <div class="in-note">
            <p class="in-note__quote">Our experience has taught us one thing: <em>the biggest construction mistakes are often made before the first brick is laid.</em></p>
            <p class="in-note__text">So before you commit your money, you need to know what your project should cost, where that money is going, what can go wrong, and who is independently looking out for your interests.</p>
          </div>
        </div>
      </div>

      <!-- Call to action -->
      <div class="in-wrap">
        <div class="in-cta" data-reveal>
          <div class="in-cta__copy">
            <h2 class="in-cta__title">Get A Free Cost Review &amp; Custom Quote</h2>
            <ul class="in-cta__points">
              <li><span class="in-cta__tick" aria-hidden="true"><svg viewBox="0 0 24 24" focusable="false"><polygon points="2,12.5 5.5,9 10,13.5 18.5,5 22,8.5 10,20.5"/></svg></span><span>Free Consultation with a technical expert</span></li>
              <li><span class="in-cta__tick" aria-hidden="true"><svg viewBox="0 0 24 24" focusable="false"><polygon points="2,12.5 5.5,9 10,13.5 18.5,5 22,8.5 10,20.5"/></svg></span><span>Early-stage estimate showing costs</span></li>
            </ul>
          </div>
          <div class="in-cta__actions">
            <a class="in-cta__btn" href="#crest-form">Book Free Project Cost Review</a>
            <a class="in-cta__btn in-cta__btn--ghost" href="mailto:info@crestcostconsultants.com">Hire Us</a>
          </div>
        </div>
      </div>
    </div>

  </section>

  <!-- ==================================================================
       WHO IT IS FOR
       ================================================================== -->
  <?php $who_img = crest_who_images(); ?>
  <section id="crest-who" aria-label="Who we work with">
    <div class="wh-wrap wh-layout">
      <figure class="wh-photo" data-reveal><img src="<?php echo esc_url( $who_img['photo'] ); ?>" alt="" loading="lazy" decoding="async"></figure>
      <div class="wh-paras">
        <p data-reveal><strong>You may be a property developer</strong> with land, funding and architectural drawings ready. The numbers need to work before construction begins, and keep making sense as the project progresses. An inflated contractor's rate, an unexplained variation or a payment certificate that goes unchecked can gradually eat into the returns the development was meant to generate.</p>
        <p data-reveal><strong>Or you may be a Kenyan in the diaspora</strong> building back home. Your project is happening thousands of miles away, while decisions about your money are being made on the ground. Photographs, phone calls and assurances may offer some reassurance, but they don't automatically establish whether the work has been completed, the costs are reasonable or each payment is justified. What is needed is independent oversight that helps connect the money being released to the work actually being done.</p>
        <div class="wh-more" id="wh-more">
          <p data-reveal><strong>Perhaps you are a first-time homeowner, a property investor or a business owner</strong> preparing to build new premises. Knowing where to begin can be difficult. There are drawings to consider, professionals to engage, contractors to evaluate and budgets to establish. A contractor may know how to execute the work, but that alone does not tell you what the project should cost, whether every item is necessary or whether the proposed budget is realistic. Without an independent assessment, it becomes difficult to tell a reasonable expense from an avoidable one.</p>
          <p data-reveal><strong>For commercial, industrial and technical project owners</strong>, the stakes can be even higher. Significant capital, multiple consultants, procurement decisions, construction programmes and contractual obligations all have to work together. When costs begin to drift, variations go unchecked or contractor claims are accepted without proper scrutiny, the consequences can extend well beyond the original budget.</p>
        </div>
        <button class="wh-toggle" type="button" aria-expanded="false" aria-controls="wh-more" title="Read more" hidden><span class="wh-sr">Read more</span><i aria-hidden="true"></i></button>
      </div>
    </div>
  </section>

  <!-- ==================================================================
       3. ONE UNDERLYING CONCERN
       ================================================================== -->
  <section id="crest-why" aria-labelledby="crest-why-title">

    <div class="wy-top">
      <div class="wy-wrap">
        <h2 class="wy-title" id="crest-why-title">Different projects. Different pressures. One underlying concern: <span>is the money being committed, spent and claimed actually justified?</span></h2>
        <ul class="wy-qs">
          <li>Is the project financially viable?</li>
          <li>Is the Bill of Quantities complete?</li>
          <li>Are the contractor's rates reasonable?</li>
          <li>Is a variation necessary?</li>
          <li>Does the payment certificate reflect the work completed?</li>
          <li>Is a contractor's claim supported by the contract?</li>
        </ul>
        <p class="wy-truth">The truth is that without independent scrutiny, these questions can remain unanswered while the costs continue to accumulate.</p>
      </div>
    </div>

    <div class="wy-bottom">
      <div class="wy-halves">
        <div class="wy-half wy-half--problem">
          <p class="wy-body">And from what we&rsquo;ve seen, construction rarely becomes expensive through one mistake alone. It can happen through an inflated rate that slips through, an omitted quantity, a design decision that adds unnecessary cost, a variation nobody challenges or a claim accepted without reviewing the contractual position. Each may appear manageable on its own. Together, they can turn a viable project into a financial burden.</p>
        </div>
        <div class="wy-half wy-half--answer">
          <p class="wy-pivot">This is where <span>Crest Cost Consultants</span> comes in.</p>
          <p class="wy-body">We combine quantity surveying, project management, cost control, commercial oversight and contract administration and management to help project owners establish realistic costs before committing, challenge unnecessary expenditure during construction and maintain a clear picture of where the money is going through to the final account.</p>
        </div>
      </div>
      <div class="wy-wrap">
        <p class="wy-goal">The goal is not simply to tell you what construction costs. It is to help you understand what your project should cost, why it costs that much, what you are paying for and whether the money being spent is delivering the value it should.</p>
      </div>
    </div>

  </section>

  <!-- ==================================================================
       4. CONSULTANTS WHO UNDERSTAND WHY PROJECTS FAIL
       ================================================================== -->
  <!-- Results at a Glance 1, before the call to action that opens the next section (crest_results() in functions.php) -->
  <?php crest_results( 1, 'white' ); ?>

  <?php $how_img = crest_how_images(); ?>
  <section id="crest-how" aria-labelledby="crest-how-title">

    <!-- Call to action, opening the section (the same band closes it) -->
    <div class="hw-cta hw-cta--top">
      <div class="hw-wrap">
        <p class="hw-cta__title">Get A Free Cost Review &amp; Custom Quote</p>
        <ul class="hw-cta__points">
          <li><span class="hw-cta__tick" aria-hidden="true"><svg viewBox="0 0 24 24" focusable="false"><polygon points="2,12.5 5.5,9 10,13.5 18.5,5 22,8.5 10,20.5"/></svg></span><span>Free Consultation with a technical expert</span></li>
          <li><span class="hw-cta__tick" aria-hidden="true"><svg viewBox="0 0 24 24" focusable="false"><polygon points="2,12.5 5.5,9 10,13.5 18.5,5 22,8.5 10,20.5"/></svg></span><span>Early-stage estimate showing costs</span></li>
        </ul>
        <div class="hw-cta__actions">
          <a class="hw-cta__btn" href="#crest-form">Book Free Project Cost Review</a>
          <a class="hw-cta__btn hw-cta__btn--ghost" href="mailto:info@crestcostconsultants.com">Hire Us</a>
        </div>
      </div>
    </div>

    <!-- The problem. Photo: crest_how_images() in functions.php -->
    <div class="hw-intro">
      <div class="hw-wrap">
        <h2 class="hw-title" id="crest-how-title"><strong>Construction Project Management Consultants in Kenya</strong> <span><strong>Who Understand Why Projects Fail</strong></span></h2>
        <div class="hw-opening">
          <figure class="hw-photo"><img src="<?php echo esc_url( $how_img['problem'] ); ?>" alt="" loading="lazy" decoding="async"></figure>
          <div class="hw-opening__copy">
            <p class="hw-body">You may have engaged quantity surveyors before. Perhaps you received a professional-looking BoQ, a budget that seemed reasonable or an estimate that failed to reflect what construction eventually cost. Or you paid for a reputable firm's name, only to find your project treated as another file moving between departments, with little direct attention to the details that mattered most.</p>
            <p class="hw-body">This is the problem with a costing process that follows templates instead of understanding projects.</p>
            <p class="hw-body">An estimate prepared using 2021 rates for a project being built in 2026, without verifying current market conditions, can leave you budgeting against a reality that no longer exists. Generic templates can overlook your project's specific design, location, specifications and technical requirements. And when variations are recorded on scattered paperwork rather than tracked against the original budget, it becomes difficult to explain where every shilling went.</p>
          </div>
        </div>
      </div>
      <!-- the closing paragraphs on a Paper band, between the white above and the Deep band below -->
      <div class="hw-after">
        <div class="hw-wrap">
          <p class="hw-body">The consequences are not limited to cost overruns. Poor coordination, inadequate oversight and cost-cutting that ignores technical requirements can expose a project to defects, delays, disputes and serious safety risks.</p>
          <p class="hw-body">At Crest Cost Consultants, we understand that your project is not a file, a template or a number on a spreadsheet.</p>
        </div>
      </div>
    </div>

    <div class="hw-mechs<?php echo crest_mechs_video() ? ' has-video' : ''; ?>">
      <?php if ( crest_mechs_video() ) : ?><div class="hw-mechs__video" aria-hidden="true"><video src="<?php echo esc_url( crest_mechs_video() ); ?>" autoplay muted loop playsinline preload="metadata" tabindex="-1"></video></div><?php endif; ?>
      <div class="hw-wrap">
        <p class="hw-mechs__intro">That is why we have built our approach around four mechanisms:</p>
        <ul class="hw-mechs__list">
          <li class="hw-mech"><span class="hw-mech__ico" aria-hidden="true"><svg viewBox="0 0 24 24" focusable="false"><polyline points="3,17 9,11 13,15 21,7"/><polyline points="15,7 21,7 21,13"/></svg></span><p><strong class="hw-mech__name">The Current-Market Cost Check<span class="hw-sr">:</span></strong> We scrutinise rates, compare quotations and challenge pricing that does not reflect reasonable market conditions.</p></li>
          <li class="hw-mech"><span class="hw-mech__ico" aria-hidden="true"><svg viewBox="0 0 24 24" focusable="false"><rect x="3" y="3" width="18" height="18" rx="2"/><path d="M3 9h6M9 3v18M13 13h5M13 17h3"/></svg></span><p><strong class="hw-mech__name">The Project-Specific Cost Blueprint<span class="hw-sr">:</span></strong> We assess your actual design, specifications, location, intended use and budget rather than relying on generic assumptions.</p></li>
          <li class="hw-mech"><span class="hw-mech__ico" aria-hidden="true"><svg viewBox="0 0 24 24" focusable="false"><circle cx="9" cy="9" r="6"/><path d="M15.5 9.3A6 6 0 1 1 9.3 15.5"/></svg></span><p><strong class="hw-mech__name">The Every-Coin Cost Trail<span class="hw-sr">:</span></strong> We track variations, review quantities and payments, and account for changes against the original cost plan.</p></li>
          <li class="hw-mech"><span class="hw-mech__ico" aria-hidden="true"><svg viewBox="0 0 24 24" focusable="false"><path d="M3 18h18M5 18v-3a7 7 0 0 1 14 0v3M10 8V5h4v3"/></svg></span><p><strong class="hw-mech__name">The Construction Reality Check<span class="hw-sr">:</span></strong> We bring practical construction experience into cost assessment, while ensuring proposed savings do not compromise required quality, functionality or structural safety.</p></li>
        </ul>
      </div>
    </div>

    <!-- Four plain paragraphs beside a photo. Photo: crest_how_images() in functions.php -->
    <div class="hw-close">
      <div class="hw-wrap">
        <div class="hw-close-row">
          <div class="hw-close-copy">
            <p class="hw-body">Our approach reflects what clients have told us they value: honest advice, accurate numbers, protection from unnecessary expenditure and the peace of mind that comes from understanding their project financially.</p>
            <p class="hw-body">With experience spanning more than 10.34 billion worth of projects, including commercial, residential, hospitality, healthcare, government, industrial and data-centre work, we understand the importance of connecting the numbers to the realities on site.</p>
            <p class="hw-body">The difference is simple: we do not just calculate what your project might cost. We scrutinise the assumptions, track the changes and challenge the costs that deserve to be questioned.</p>
            <p class="hw-body">So you can make decisions with greater clarity, account for where your money goes and work towards a finished project that delivers the value you intended.</p>
          </div>
          <figure class="hw-photo"><img src="<?php echo esc_url( $how_img['close'] ); ?>" alt="" loading="lazy" decoding="async"></figure>
        </div>
      </div>
    </div>

    <!-- Results at a Glance 2 (crest_results() in functions.php) -->
    <?php crest_results( 2, 'deep', 'h3' ); ?>

    <!-- Call to action, closing the section -->
    <div class="hw-cta">
      <div class="hw-wrap">
        <p class="hw-cta__title">Get A Free Cost Review &amp; Custom Quote</p>
        <ul class="hw-cta__points">
          <li><span class="hw-cta__tick" aria-hidden="true"><svg viewBox="0 0 24 24" focusable="false"><polygon points="2,12.5 5.5,9 10,13.5 18.5,5 22,8.5 10,20.5"/></svg></span><span>Free Consultation with a technical expert</span></li>
          <li><span class="hw-cta__tick" aria-hidden="true"><svg viewBox="0 0 24 24" focusable="false"><polygon points="2,12.5 5.5,9 10,13.5 18.5,5 22,8.5 10,20.5"/></svg></span><span>Early-stage estimate showing costs</span></li>
        </ul>
        <div class="hw-cta__actions">
          <a class="hw-cta__btn" href="#crest-form">Book Free Project Cost Review</a>
          <a class="hw-cta__btn hw-cta__btn--ghost" href="mailto:info@crestcostconsultants.com">Hire Us</a>
        </div>
      </div>
    </div>

  </section>

  <!-- ==================================================================
       5. SERVICES (before, during and after construction, each stage beside its services)
       ================================================================== -->
  <section id="crest-svc" aria-labelledby="crest-svc-title">
    <div class="sv-wrap">
      <div class="sv-head" data-reveal>
        <h2 class="sv-title" id="crest-svc-title">Services Offered By Our <span>Dependable Quantity Surveyors in Kenya</span></h2>
        <p class="sv-sub">At every stage of construction, our <a class="sv-sub__link" href="https://crestcostconsultants.com/services">quantity survey services in Kenya</a> help you make the right cost decisions.</p>
      </div>

      <!-- The 16 services below mirror the service names and stage groupings in the site header. -->
      <style>
        #crest-svc .sv-sub a.sv-sub__link{color:#000000!important;opacity:1!important;visibility:visible!important;filter:none!important;text-shadow:none!important;text-decoration:underline;text-decoration-color:#000000;text-decoration-thickness:1.5px;text-underline-offset:3px;font-weight:700;transition:none}
        #crest-svc .sv-sub a.sv-sub__link:hover,#crest-svc .sv-sub a.sv-sub__link:focus-visible{color:#000000!important;text-decoration-color:#000000;text-decoration-thickness:2px}
        #crest-svc .sv-sub a.sv-sub__link:focus-visible{outline:2px solid currentColor;outline-offset:3px;border-radius:2px}
        #crest-svc .sv-cards{display:grid;grid-template-columns:repeat(3,minmax(0,1fr));gap:20px;align-items:stretch}
        #crest-svc .sv-cards{align-items:stretch}
        #crest-svc .sv-card{min-width:0;height:100%;box-sizing:border-box}
        #crest-svc .sv-card .sv-name{overflow-wrap:anywhere}
        @media(max-width:980px){#crest-svc .sv-cards{grid-template-columns:repeat(2,minmax(0,1fr))}}
        @media(max-width:640px){#crest-svc .sv-cards{grid-template-columns:minmax(0,1fr);gap:14px}}
      </style>
      <?php
      $crest_home_service_stages = array(
        array(
          'heading' => 'Before Construction',
          'line' => 'Decide on facts, while every option is still open.',
          'id' => 'sv-phase-before',
          'services' => array(
            array('Project feasibility study services', 'project-feasibility-study-in-kenya', 'Assess whether the project is practical and financially viable before committing resources.'),
            array('Project scope and requirements planning', 'project-scope-planning-in-kenya', 'Define the project requirements, scope and expected deliverables before work begins.'),
            array('Project planning and budgeting services', 'project-planning-and-budgeting-in-kenya', 'Set out the project plan and establish a budget aligned with its requirements.'),
            array('Project risk assessment and management', 'project-risk-assessment-in-kenya', 'Identify potential project risks early and plan how they will be managed.'),
            array('Contractor selection and tender management', 'contractor-selection-and-tender-management-in-kenya', 'Support the tender process and assess contractor submissions before selection.'),
          ),
        ),
        array(
          'heading' => 'During Construction',
          'line' => 'Keep the money, people and programme moving together.',
          'id' => 'sv-phase-during',
          'services' => array(
            array('Construction project management', 'construction-project-management-in-kenya', 'Coordinate project activities and keep delivery aligned with the agreed plan.'),
            array('Project monitoring and progress reporting', 'project-monitoring-and-progress-reporting-in-kenya', 'Monitor progress and report how delivery is tracking against project expectations.'),
            array('Project cost control and budget management', 'project-cost-control-in-kenya', 'Track expenditure and the cost forecast to help keep the project within budget.'),
            array('Project scheduling and resource management', 'project-scheduling-and-resource-management-in-kenya', 'Plan activities and resources to support an orderly construction programme.'),
            array('Project risk, issue and change management', 'project-risk-and-change-management-in-kenya', 'Track project risks, resolve issues and assess changes as they arise.'),
            array('Stakeholder management and communication', 'project-stakeholder-management-in-kenya', 'Support clear coordination and communication among the project stakeholders.'),
          ),
        ),
        array(
          'heading' => 'After Construction',
          'line' => 'Close the project with complete records and clear accountability.',
          'id' => 'sv-phase-after',
          'services' => array(
            array('Project closeout and handover services', 'project-closeout-and-handover-in-kenya', 'Coordinate closeout requirements and the handover of the completed project.'),
            array('Project completion and contract closure', 'project-completion-and-contract-closure-in-kenya', 'Support completion procedures and the formal closure of project contracts.'),
            array('Project financial reconciliation and final reporting', 'project-financial-reconciliation-in-kenya', 'Reconcile project financial records and prepare a clear final position.'),
            array('Post-project review and lessons learned', 'post-project-review-in-kenya', 'Review project outcomes and capture lessons to inform future work.'),
            array('Project documentation and records management', 'project-documentation-and-records-in-kenya', 'Organise project documents and records for reference, accountability and future use.'),
          ),
        ),
      );
      ?>
      <div class="sv-phases">
        <?php foreach ( $crest_home_service_stages as $crest_stage ) : ?>
          <div class="sv-phase" data-reveal>
            <div class="sv-phase__head">
              <h3 class="sv-phase__name" id="<?php echo esc_attr( $crest_stage['id'] ); ?>"><?php echo esc_html( $crest_stage['heading'] ); ?></h3>
              <p class="sv-phase__line"><?php echo esc_html( $crest_stage['line'] ); ?></p>
            </div>
            <div class="sv-cards" role="list" aria-labelledby="<?php echo esc_attr( $crest_stage['id'] ); ?>">
              <?php foreach ( $crest_stage['services'] as $crest_service ) :
                $crest_service_page = get_page_by_path( $crest_service[1] );
                $crest_service_url  = $crest_service_page ? get_permalink( $crest_service_page ) : home_url( '/' . trim( $crest_service[1], '/' ) . '/' );
              ?>
                <article class="sv-card" role="listitem">
                  <span class="sv-ico" aria-hidden="true"><svg viewBox="0 0 24 24" focusable="false"><path d="M4 5.5A2.5 2.5 0 0 1 6.5 3H20v16H6.5A2.5 2.5 0 0 0 4 21z"/><path d="M4 5.5v13A2.5 2.5 0 0 1 6.5 16H20M8 7h8M8 10h8"/></svg></span>
                  <h4 class="sv-name"><?php echo esc_html( $crest_service[0] ); ?></h4>
                  <p><?php echo esc_html( $crest_service[2] ); ?></p>
                  <div class="sv-foot"><a class="sv-more" href="<?php echo esc_url( $crest_service_url ); ?>">Learn more<span class="sv-sr"> about <?php echo esc_html( $crest_service[0] ); ?></span><span class="sv-more__go" aria-hidden="true"><?php echo crest_icon( 'arrow', 'sv-more__arrow' ); ?></span></a></div>
                </article>
              <?php endforeach; ?>
            </div>
          </div>
        <?php endforeach; ?>
      </div>
    </div>
  </section>

  <!-- ==================================================================
       6. WHAT OUR CLIENTS SAY
       ================================================================== -->
  <section id="crest-reviews" aria-labelledby="crest-reviews-title">
    <div class="rv-wrap">
      <div class="rv-head" data-reveal>
        <h2 class="rv-title" id="crest-reviews-title">See What Our Clients Say About Our Quantity Survey Firm Services in Kenya</h2>
        <p class="rv-sub">The value is easier to understand when you hear it from someone who has had to make the decisions.</p>
      </div>

      <!-- one quote at a time on a Deep panel; script.js adds the arrows and dots and moves on every few seconds (without it, all quotes show in a list) -->
      <!-- the stage bar (crest_review_tabs() in functions.php) -->
      <?php crest_review_tabs(); ?>
      <div class="rv-stage" data-reveal>
        <div class="rv-track">
          <?php crest_review_cards(); ?>
        </div>
      </div>
    </div>
  </section>

  <!-- ==================================================================
       7. FREE, NO-OBLIGATION CONSULTATION (the offer and what the session covers on one card, then how it works)
       The two blanks in the offer are set in crest_consult_offer() in functions.php.
       ================================================================== -->
  <?php $consult = crest_consult_offer(); ?>
  <section id="crest-consult" aria-labelledby="crest-consult-title">
    <div class="cs-wrap">
      <div class="cs-head" data-reveal>
        <h2 class="cs-title" id="crest-consult-title">Free, No-obligation Quantity Survey Consultation in Kenya</h2>
        <p class="cs-sub">Crest Cost Consultants is based at Royal Offices, 4th Floor, Room 49, Mogotio Road, Westlands, Nairobi with parking available for clients visiting the office. For clients who prefer not to travel, consultations can also be conducted virtually.</p>
      </div>

      <div class="cs-card" data-reveal>
        <p class="cs-offer">Most people start building on a number they can’t check, from someone who profits from it. For a limited time<?php echo $consult['reason'] ? ' ' . esc_html( $consult['reason'] ) : ''; ?>, we’re offering a free, no-obligation cost and cash-flow session<?php echo $consult['title'] ? ' with a ' . esc_html( $consult['title'] ) : ''; ?>, so you know where you stand before you commit to a contractor. It is free, with no obligation to hire us, and worth KES 60,000.</p>
        <div class="cs-covers">
          <p class="cs-covers__lead">In a nutshell, the session covers:</p>
          <ul class="cs-list">
            <li><span class="cs-tick" aria-hidden="true"><svg viewBox="0 0 24 24" focusable="false"><polygon points="2,12.5 5.5,9 10,13.5 18.5,5 22,8.5 10,20.5"/></svg></span><span>What your project should cost. A realistic range in shillings, and a straight answer when a number is off. For example, a five-bedroom house in Karen is closer to KES 50 million than KES 20 million.</span></li>
            <li><span class="cs-tick" aria-hidden="true"><svg viewBox="0 0 24 24" focusable="false"><polygon points="2,12.5 5.5,9 10,13.5 18.5,5 22,8.5 10,20.5"/></svg></span><span>How much you’ll need, and when. Month by month: what to raise, borrow or send, and when the return starts.</span></li>
            <li><span class="cs-tick" aria-hidden="true"><svg viewBox="0 0 24 24" focusable="false"><polygon points="2,12.5 5.5,9 10,13.5 18.5,5 22,8.5 10,20.5"/></svg></span><span>Where you are on the map of a build. The six stages, and which savings are still open before the design freezes.</span></li>
            <li><span class="cs-tick" aria-hidden="true"><svg viewBox="0 0 24 24" focusable="false"><polygon points="2,12.5 5.5,9 10,13.5 18.5,5 22,8.5 10,20.5"/></svg></span><span>The three expensive mistakes made before the first brick.</span></li>
            <li><span class="cs-tick" aria-hidden="true"><svg viewBox="0 0 24 24" focusable="false"><polygon points="2,12.5 5.5,9 10,13.5 18.5,5 22,8.5 10,20.5"/></svg></span><span>Seven contractor moves that quietly add to your bill, and how to spot each one.</span></li>
            <li><span class="cs-tick" aria-hidden="true"><svg viewBox="0 0 24 24" focusable="false"><polygon points="2,12.5 5.5,9 10,13.5 18.5,5 22,8.5 10,20.5"/></svg></span><span>Six checks that tie your money to the work that was designed.</span></li>
            <li><span class="cs-tick" aria-hidden="true"><svg viewBox="0 0 24 24" focusable="false"><polygon points="2,12.5 5.5,9 10,13.5 18.5,5 22,8.5 10,20.5"/></svg></span><span>A one-page summary and our 13-Point Pre-Build Check, to take to every contractor meeting.</span></li>
          </ul>
        </div>
      </div>

      <!-- how it works: two columns of plain paragraphs, each with a small line icon beside it; the question and the button take the last place -->
      <div class="cs-how">
        <div class="cs-how__item"><span class="cs-how__ico" aria-hidden="true"><svg viewBox="0 0 24 24" focusable="false"><rect x="5" y="4" width="14" height="17" rx="2"/><path d="M9 4V3h6v1M9 13l2 2 4-4"/></svg></span><p>You don’t need to be ready or have everything in order. Tell us briefly about your project and choose how you’d like to meet: at our office, virtually, or on site. Upon submitting the form, you will get confirmation that we’ve received your request.</p></div>
        <div class="cs-how__item"><span class="cs-how__ico" aria-hidden="true"><svg viewBox="0 0 24 24" focusable="false"><rect x="3" y="5" width="18" height="16" rx="2"/><path d="M3 10h18M8 3v4M16 3v4"/></svg></span><p>We’ll then take 2 business days to prepare, so your 90-minute session is about your project, not generic advice, and we’ll hold it in the format you picked on the form.</p></div>
        <div class="cs-how__item"><span class="cs-how__ico" aria-hidden="true"><svg viewBox="0 0 24 24" focusable="false"><path d="M12 21s-7-6.2-7-11.5a7 7 0 0 1 14 0C19 14.8 12 21 12 21z"/><circle cx="12" cy="9.5" r="2.5"/></svg></span><p>Site inspections are free within Nairobi, where we can usually arrange them at short notice. For sites outside Nairobi, we’ll coordinate any expenses with you upfront, including travel and accommodation.</p></div>
        <div class="cs-how__item"><span class="cs-how__ico" aria-hidden="true"><svg viewBox="0 0 24 24" focusable="false"><circle cx="12" cy="12" r="9"/><path d="M3 12h18M12 3c2.5 2.6 3.8 5.6 3.8 9s-1.3 6.4-3.8 9c-2.5-2.6-3.8-5.6-3.8-9S9.5 5.6 12 3z"/></svg></span><p>Based abroad? That’s not a problem. Just mention your location on the form, and we’ll arrange the conversation at a time that works in your time zone.</p></div>
        <div class="cs-how__item"><span class="cs-how__ico" aria-hidden="true"><svg viewBox="0 0 24 24" focusable="false"><circle cx="12" cy="12" r="9"/><path d="M12 7v5l3 2"/></svg></span><p>The form takes about 3.5 minutes. It only asks for what we need to understand how we can best help you, so have the key details handy and it’ll go quickly.</p></div>
        <div class="cs-how__item"><span class="cs-how__ico" aria-hidden="true"><svg viewBox="0 0 24 24" focusable="false"><path d="M12 3l8 3v6c0 4.5-3.4 8.2-8 9-4.6-.8-8-4.5-8-9V6z"/><path d="M9 12l2 2 4-4"/></svg></span><p>You’ll get it in plain language. No pressure, no obligation to hire us, and your details stay confidential and are used only for this session.</p></div>
        <div class="cs-how__item"><span class="cs-how__ico" aria-hidden="true"><svg viewBox="0 0 24 24" focusable="false"><circle cx="9" cy="8" r="3.5"/><path d="M2.5 20c.6-3.6 3.2-6 6.5-6s5.9 2.4 6.5 6M16 4.6a3.5 3.5 0 0 1 0 6.8M18 14.3c1.9.9 3.2 2.9 3.5 5.7"/></svg></span><p>Not the only one deciding? Add the name and role of the other person on the form (a spouse, business partner, co-investor or family member). We’ll arrange for them to join, so the advice covers everyone involved.</p></div>
        <div class="cs-talk">
          <p>Want to know how much your project will cost?</p>
          <div class="cs-talk__actions">
            <a class="cs-btn" href="#crest-form">Book Free Project Cost Review</a>
            <a class="cs-btn cs-btn--ghost" href="https://crestcostconsultants.com/project-cost-review/">Learn More About The Review</a><!-- back to the top of this section: the offer and what the session covers -->
          </div>
        </div>
      </div>
    </div>
  </section>

  <!-- ==================================================================
       8. WHY CLIENTS TRUST OUR PROJECT MANAGEMENT SERVICES (laid out like WS Law's "Why Clients Trust" section, so it can be
       taken in at a glance: the title centred, then the four paragraphs as cards in two rows, each with a solid icon and a short
       heading. The headings are new: change them here if you prefer other words.)
       ================================================================== -->
  <section id="crest-trust" aria-labelledby="crest-trust-title">
    <div class="tr-wrap">
      <h2 class="tr-title" id="crest-trust-title">Why Clients Trust Our Construction Project Management <span>Services in Kenya</span></h2>
      <div class="tr-cards">
        <article class="tr-card">
          <span class="tr-ico" aria-hidden="true"><svg viewBox="0 0 24 24" focusable="false"><path d="M12 5C6.5 5 2.3 9.3 1 12c1.3 2.7 5.5 7 11 7s9.7-4.3 11-7c-1.3-2.7-5.5-7-11-7zm0 11a4 4 0 1 1 0-8 4 4 0 0 1 0 8zm0-6a2 2 0 1 0 0 4 2 2 0 0 0 0-4z"/></svg></span>
          <h3 class="tr-name">We See Behind the Numbers</h3>
          <p>We understand that a quantity surveyor might only see the numbers but can miss what is happening behind them. A project manager may see the programme but can miss what the changes are doing to the budget. The contractor may understand how to execute the work without being the person who should independently verify what the client is paying for.</p>
        </article>
        <article class="tr-card">
          <span class="tr-ico" aria-hidden="true"><svg viewBox="0 0 24 24" focusable="false"><path d="M9 3h6a2 2 0 0 1 2 2v1h3a2 2 0 0 1 2 2v4H2V8a2 2 0 0 1 2-2h3V5a2 2 0 0 1 2-2zm0 3h6V5H9zM2 14h8v1.5h4V14h8v5a2 2 0 0 1-2 2H4a2 2 0 0 1-2-2z"/></svg></span>
          <h3 class="tr-name">Practical, Hands-On Experience</h3>
          <p>Crest Cost Consultants brings these realities together through a team with practical experience in contractor-side work, quantity surveying firm practice, site management and live construction delivery. From project conception and feasibility through cost planning, procurement, construction oversight and final accounts, we understand how decisions at every stage affect the budget and the outcome.</p>
        </article>
        <article class="tr-card">
          <span class="tr-ico" aria-hidden="true"><svg viewBox="0 0 24 24" focusable="false"><path d="M9 7a5 5 0 0 1 4.6 3h-2.3A3 3 0 1 0 9 15h1v2H9A5 5 0 0 1 9 7zm6 0a5 5 0 0 1 0 10h-1v-2h1a3 3 0 1 0-2.3-5h-2.3A5 5 0 0 1 15 7zm-7 4h8v2H8z"/></svg></span>
          <h3 class="tr-name">Every Decision Is Connected</h3>
          <p>That experience matters because construction is an ecosystem. The drawings affect the quantities, which affect the tender. That tender affects the budget, and the budget affects the financing. Meanwhile, the contractor affects the programme, the programme affects cost, and the changes affect the final account. And every one of those decisions eventually reaches the owner's pocket.</p>
        </article>
        <article class="tr-card">
          <span class="tr-ico" aria-hidden="true"><svg viewBox="0 0 24 24" focusable="false"><path d="M12 2 4 5v6c0 5 3.4 9.4 8 11 4.6-1.6 8-6 8-11V5zm-1.2 14.2-3.6-3.6 1.4-1.4 2.2 2.2 4.8-4.8 1.4 1.4z"/></svg></span>
          <h3 class="tr-name">Your Money Under Scrutiny</h3>
          <p>That is why we do not treat your project as a document to be completed. We treat it as money being converted into a physical asset, and we keep that conversion under scrutiny. The result is a more joined-up service from project feasibility to completion.</p>
        </article>
      </div>
    </div>
  </section>

  <!-- Results at a Glance 3 (crest_results() in functions.php) -->
  <?php crest_results( 3, 'paper' ); ?>

  <!-- Call to action: a Teal Dark band (crest_cta() in functions.php) -->
  <?php crest_cta( 'band' ); ?>

  <!-- ==================================================================
       9. WHAT MAKES CREST COST CONSULTANTS DIFFERENT (the six points as cards, two per row, then the closing paragraphs)
       ================================================================== -->
  <section id="crest-diff" aria-labelledby="crest-diff-title">
    <div class="df-wrap">
      <div class="df-head">
        <h2 class="df-title" id="crest-diff-title">What Makes Us Different as <span>Construction Cost Consultants in Kenya?</span></h2>
        <p class="df-sub">Simply put, we do not wait for the expensive problem to become obvious.</p>
      </div>
      <div class="df-grid">
        <article class="df-card">
          <span class="df-ico" aria-hidden="true"><svg viewBox="0 0 24 24" focusable="false"><circle cx="12" cy="12" r="9"/><path d="M12 7v5l3 2"/></svg></span>
          <h3 class="df-name">The Early-Cost Advantage</h3>
          <p>By the time a contractor is already on site, many important cost decisions have already been made. What we’ve seen work best is getting involved from the beginning - during feasibility, budgeting, design and procurement - while there is still room to challenge scope, compare options, test rates and influence the cost structure. Our experience is that the average saving is about 7% when Crest Cost Consultants is involved from the onset.</p>
        </article>
        <article class="df-card">
          <span class="df-ico" aria-hidden="true"><svg viewBox="0 0 24 24" focusable="false"><path d="M3 18h18M5 18v-3a7 7 0 0 1 14 0v3M10 8V5h4v3"/></svg></span>
          <h3 class="df-name">The Cost-to-Site Reality</h3>
          <p>A number can look reasonable on paper and still make no sense once you understand what is actually happening on site. We combine cost expertise with practical construction experience.</p>
          <p>So you are not getting a consultant who simply calculates. You are getting someone who guides whether the calculation makes sense in the real world.</p>
        </article>
        <article class="df-card">
          <span class="df-ico" aria-hidden="true"><svg viewBox="0 0 24 24" focusable="false"><circle cx="12" cy="12" r="9"/><path d="M9.5 9.5a2.5 2.5 0 1 1 3.5 2.3c-.6.3-1 .9-1 1.6v.6M12 17h.01"/></svg></span>
          <h3 class="df-name">The No-Unquestioned-Variation Approach</h3>
          <p>Variations can gradually turn a viable project into a project nobody recognises financially. Every variation is treated as a commercial question: Why has it arisen? Was it in the original scope? Is it necessary? Does the quantity hold up, and is the rate reasonable? Is the client actually responsible? Can the amount be reduced?  You stop treating every new cost as inevitable.</p>
        </article>
        <article class="df-card">
          <span class="df-ico" aria-hidden="true"><svg viewBox="0 0 24 24" focusable="false"><circle cx="12" cy="12" r="9"/><circle cx="12" cy="12" r="5"/><circle cx="12" cy="12" r="1.5"/></svg></span>
          <h3 class="df-name">The Every-Coin Accuracy Standard</h3>
          <p>Construction problems often begin with small inaccuracies that nobody catches early enough. We review, calculate, interrogate and check before releasing work to the client. You are paying for decisions built on numbers that have been treated seriously.</p>
        </article>
        <article class="df-card">
          <span class="df-ico" aria-hidden="true"><svg viewBox="0 0 24 24" focusable="false"><path d="M12 3l8 3v6c0 4.5-3.4 8.2-8 9-4.6-.8-8-4.5-8-9V6z"/></svg></span>
          <h3 class="df-name">The Client-Side Commercial Shield</h3>
          <p>An owner can become dependent on the contractor's interpretation of what should be paid, what has changed and why. We independently assess quantities, rates, payments, claims and variations. You have another professional perspective before money leaves your account.</p>
        </article>
        <article class="df-card">
          <span class="df-ico" aria-hidden="true"><svg viewBox="0 0 24 24" focusable="false"><path d="M10 14a4 4 0 0 0 5.7 0l3-3a4 4 0 0 0-5.7-5.7l-1 1M14 10a4 4 0 0 0-5.7 0l-3 3a4 4 0 0 0 5.7 5.7l1-1"/></svg></span>
          <h3 class="df-name">The End-to-End Control Chain</h3>
          <p>Different consultants may be looking after different parts of the project while nobody is holding the full commercial picture together. We connect feasibility, cost planning, BoQ, procurement, project management, cost control, contract administration, claims and final accounts. You do not have to keep asking five different people what one commercial decision means for the project as a whole.</p>
        </article>
      </div>
      <div class="df-close">
        <p>Furthermore, we would rather tell you an uncomfortable truth today than let you discover an expensive one six months later. That means scrutinising contractor rates, questioning unnecessary variations, verifying quantities, checking the budget against actual expenditure and assessing claims against the contract.</p>
        <p>Independent quantity surveying is about making the financial reality of construction visible, not simply making the process look smooth. We interrogate the numbers, control costs and protect the money that makes your project possible.</p>
      </div>
    </div>
  </section>

  <!-- ==================================================================
       10. WHO WE WORK WITH (seven views read down the page, the last being "The Clients We Work Best With": each has its
       title centred above two columns, a photo and its words on a Paper panel overlapping the photo, sides alternating.
       As the page scrolls each comes up into view and the one above drifts away (script.js).)
       ================================================================== -->
  <section id="crest-fit" aria-labelledby="crest-fit-title">
    <?php $fit = crest_fit_images(); ?>
    <div class="wk-wrap">
      <div class="wk-head">
        <h2 class="wk-title" id="crest-fit-title">Looking for Quantity Surveyors in Kenya <span>Who Understand Your Project and Protect Your Investment?</span></h2>
        <p class="wk-sub">At Crest Cost Consultants, we do not try to be the right quantity surveyor for everybody. Here are some of the <a href="https://crestcostconsultants.com/sectors" style="color: #000 !important; text-decoration: underline !important;">projects and sectors</a> our best clients come from.</p>
      </div>
      <div class="wk-list">
        <div class="wk-item">
          <h3 class="wk-name">Property Developers</h3>
          <figure class="wk-img"><img src="<?php echo esc_url( $fit['developers'] ); ?>" alt="" loading="lazy" decoding="async"></figure>
          <div class="wk-copy">
            <p>Developing apartments, mixed-use property, student housing or other income-producing real estate requires more than getting the building completed. The project needs to be financially viable before capital is committed, and its costs must remain under control as construction progresses. Through clear cost planning, independent verification and careful scrutiny of contractor rates, variations and claims, we help protect the capital going into the asset and keep the development aligned with its financial objectives.</p>
            <?php crest_fit_more( 'developers', 'Property Developers' ); ?>
          </div>
        </div>
        <div class="wk-item">
          <h3 class="wk-name">Commercial &amp; Business Property Owners</h3>
          <figure class="wk-img"><img src="<?php echo esc_url( $fit['commercial'] ); ?>" alt="" loading="lazy" decoding="async"></figure>
          <div class="wk-copy">
            <p>Whether you are developing offices, retail space, hospitality premises or facilities for your business, every construction expense competes with other demands on your capital. We help you assess costs, challenge unnecessary expenditure and maintain commercial oversight throughout the project, so your investment remains aligned with the purpose the building is intended to serve.</p>
            <?php crest_fit_more( 'commercial', 'Commercial & Business Property Owners' ); ?>
          </div>
        </div>
        <div class="wk-item">
          <h3 class="wk-name">Industrial, Logistics &amp; Technical Project Owners</h3>
          <figure class="wk-img"><img src="<?php echo esc_url( $fit['industrial'] ); ?>" alt="" loading="lazy" decoding="async"></figure>
          <div class="wk-copy">
            <p>Industrial facilities, logistics developments and technically demanding projects require close coordination between engineering, procurement, construction programmes and cost management. With significant capital at stake, you need reliable cost information, clear accountability and records that stand up to scrutiny. We help connect these moving parts through coordinated project oversight and commercial cost control, keeping the financial position visible as the work progresses.</p>
            <?php crest_fit_more( 'industrial', 'Industrial, Logistics & Technical Project Owners' ); ?>
          </div>
        </div>
        <div class="wk-item">
          <h3 class="wk-name">Investors &amp; Joint-Venture Developers</h3>
          <figure class="wk-img"><img src="<?php echo esc_url( $fit['investors'] ); ?>" alt="" loading="lazy" decoding="async"></figure>
          <div class="wk-copy">
            <p>Before approaching investors, partners or financiers, you need a clear understanding of whether the project makes financial sense. Beyond establishing what it will cost to build, you need to understand the funding required, the financial implications of key decisions and the potential return. We help you assess the numbers before making commitments, giving you a stronger foundation for investment decisions and discussions with potential funding partners.</p>
            
          </div>
        </div>
        <div class="wk-item">
          <h3 class="wk-name">Kenyans in the Diaspora</h3>
          <figure class="wk-img"><img src="<?php echo esc_url( $fit['diaspora'] ); ?>" alt="" loading="lazy" decoding="async"></figure>
          <div class="wk-copy">
            <p><a href="https://crestcostconsultants.com/diaspora-hub" style="color: #000000 !important; text-decoration: underline !important; text-decoration-color: #000000 !important;">Building in Kenya while living abroad</a> means entrusting significant sums of money to a project you cannot personally monitor every day. Updates and photographs may provide reassurance, but you still need to know whether the work has been completed, the costs are justified and the payments being requested reflect actual progress. We provide independent cost and project oversight to help you verify expenditure, follow the project's financial position and make informed decisions from wherever you are.</p>
            <?php crest_fit_more( 'diaspora', 'Kenyans in the Diaspora' ); ?>
          </div>
        </div>
        <div class="wk-item">
          <h3 class="wk-name">Contractors &amp; Construction Businesses</h3>
          <figure class="wk-img"><img src="<?php echo esc_url( $fit['contractors'] ); ?>" alt="" loading="lazy" decoding="async"></figure>
          <div class="wk-copy">
            <p>Delivering construction work requires more than technical execution; the commercial side must also stand up to scrutiny. Accurate quantities, reliable cost estimates, properly assessed claims and well-managed final accounts all matter to your margins and contractual position. We bring quantity surveying and commercial expertise, informed by practical construction experience, to help you manage these responsibilities with greater accuracy and confidence.</p>
            <?php crest_fit_more( 'contractors', 'Contractors & Construction Businesses' ); ?>
          </div>
        </div>
        <div class="wk-item">
          <h3 class="wk-name">The Clients We Work Best With</h3>
          <figure class="wk-img"><img src="<?php echo esc_url( $fit['best'] ); ?>" alt="" loading="lazy" decoding="async"></figure>
          <div class="wk-copy">
            <p>We work best with clients who take their projects seriously and value accuracy over guesswork, honest advice over convenient assurances, and long-term value over the lowest initial fee. They understand the importance of following agreed contractual processes, making informed decisions and addressing problems before they become expensive. Whether managing a first development or a complex portfolio of projects, they want a professional relationship built on transparency, accountability and financial integrity. That is the standard Crest Cost Consultants is built around.</p>
            <?php crest_fit_more( 'best', 'The Clients We Work Best With', 'Explore Our Case Studies' ); ?>
          </div>
        </div>
      </div>
    </div>
  </section>

  <!-- Call to action: a centred Deep card, the same design as the one closing the intro (crest_cta() in functions.php) -->
  <?php crest_results( 4, 'paper' ); /* Results at a Glance 4 (crest_results() in functions.php) */ ?>
  <?php crest_cta( 'card' ); ?>

  <!-- ==================================================================
       10B. AREAS WE SERVE (on Paper, like WS Law's "Locations Served" section: the title centred; a white card with the towns
       in Kenya and the countries abroad as small tags; beside it a white card with the office and consultation points.
       The wording and lists are set in crest_areas() in functions.php.)
       ================================================================== -->
  <section id="crest-areas" aria-labelledby="crest-areas-title">
    <?php $areas = crest_areas(); ?>
    <div class="ar-wrap">
      <div class="ar-head">
        <h2 class="ar-title" id="crest-areas-title">Areas Served by Our <span>Quantity Surveyors in Kenya</span></h2>
        <p class="ar-sub"><?php echo wp_kses( $areas['intro'], array( 'a' => array( 'href' => array(), 'style' => array() ) ) ); ?></p>
      </div>
      <div class="ar-grid">
        <div class="ar-card ar-places">
          <div class="ar-group">
            <h3 class="ar-h"><span class="ar-ico"><?php echo crest_area_icon( 'pin' ); ?></span><?php echo esc_html( $areas['kenya_head'] ); ?></h3>
            <p class="ar-text"><?php echo esc_html( $areas['kenya_text'] ); ?></p>
            <ul class="ar-tags">
              <?php foreach ( $areas['kenya'] as $place ) : ?><li><?php echo esc_html( $place ); ?></li><?php endforeach; ?>
            </ul>
          </div>
          <div class="ar-group">
            <h3 class="ar-h"><span class="ar-ico"><?php echo crest_area_icon( 'globe' ); ?></span><?php echo esc_html( $areas['abroad_head'] ); ?></h3>
            <p class="ar-text"><?php echo esc_html( $areas['abroad_text'] ); ?></p>
            <ul class="ar-tags ar-tags--abroad">
              <?php foreach ( $areas['abroad'] as $place ) : ?><li><?php echo esc_html( $place ); ?></li><?php endforeach; ?>
            </ul>
          </div>
        </div>
        <ul class="ar-card ar-points">
          <?php foreach ( $areas['points'] as $icon => $point ) : ?>
            <li><span class="ar-ico ar-ico--box"><?php echo crest_area_icon( $icon ); ?></span><div><h3 class="ar-h"><?php echo esc_html( $point[0] ); ?></h3><p class="ar-text"><?php echo ! empty( $point[2] ) ? str_replace( esc_html( CREST_ADDRESS ), crest_address_link(), esc_html( $point[1] ) ) : esc_html( $point[1] ); ?></p></div></li>
          <?php endforeach; ?>
        </ul>
      </div>
    </div>
  </section>

  <!-- ==================================================================
       11. WHAT OUR CLIENTS SAY, AGAIN AT THE CLOSE (an exact copy of section 6, same design: one quote at a time on a Deep panel)
       ================================================================== -->
  <section id="crest-voices" aria-labelledby="crest-voices-title">
    <div class="rv-wrap">
      <div class="rv-head" data-reveal>
        <h2 class="rv-title" id="crest-voices-title">See What Our Clients Say About Our Quantity Survey Firm Services in Kenya</h2>
        <p class="rv-sub">The value is easier to understand when you hear it from someone who has had to make the decisions.</p>
      </div>

      <!-- one quote at a time on a Deep panel; script.js adds the arrows and dots and moves on every few seconds (without it, all quotes show in a list) -->
      <!-- the stage bar (crest_review_tabs() in functions.php) -->
      <?php crest_review_tabs(); ?>
      <div class="rv-stage" data-reveal>
        <div class="rv-track">
          <?php crest_review_cards(); ?>
        </div>
      </div>
    </div>
  </section>

  <!-- ==================================================================
       12. COMPARE YOUR OPTIONS (a comparison table: each way of running the project, what it gives you and what it leaves exposed;
       numbered options, a line between every row and column. Phones: each option as its own block. Then the closing statement.)
       ================================================================== -->
  <section id="crest-compare" aria-labelledby="crest-compare-title">
    <div class="cp-wrap">
      <div class="cp-head">
        <h2 class="cp-title" id="crest-compare-title">Choosing Construction Project Management Consultants in Kenya? Compare Your Options Before You Commit</h2>
        <p class="cp-sub">From what we’ve seen, the question is not whether you can build without a quantity surveyor. It is what you are exposing yourself to when you do.</p>
      </div>
      <div class="cp-table" id="cp-table">
        <table>
          <thead>
            <tr>
              <th scope="col">Option</th>
              <th scope="col">What you gain</th>
              <th scope="col">What remains exposed</th>
            </tr>
          </thead>
          <tbody>
            <tr>
              <th scope="row">Manage the project yourself</th>
              <td data-label="What you gain">Full personal involvement and no separate QS fee</td>
              <td data-label="What remains exposed">You carry responsibility for costing, quantities, procurement, payments, variations, claims and commercial control</td>
            </tr>
            <tr>
              <th scope="row">Let the contractor handle the numbers</th>
              <td data-label="What you gain">Simplicity and one person to deal with</td>
              <td data-label="What remains exposed">The person pricing and executing the work is not your independent commercial check</td>
            </tr>
            <tr>
              <th scope="row">Bring in a QS only after problems start</th>
              <td data-label="What you gain">Professional intervention once the project is already in difficulty</td>
              <td data-label="What remains exposed">Many design, procurement and cost-saving decisions may already be irreversible</td>
            </tr>
            <tr>
              <th scope="row">Choose the cheapest QS available</th>
              <td data-label="What you gain">Lower initial consultancy cost</td>
              <td data-label="What remains exposed">Price alone does not guarantee accuracy, independence, construction understanding or thoroughness</td>
            </tr>
            <tr>
              <th scope="row">Bring in Crest Cost Consultants from the start</th>
              <td data-label="What you gain">Early cost planning, independent procurement input, contract administration &amp; management, ongoing cost control and project oversight</td>
              <td data-label="What remains exposed">Requires deliberate professional involvement before and throughout the project</td>
            </tr>
          </tbody>
        </table>
      </div>
      <button class="wh-toggle" type="button" aria-expanded="false" aria-controls="cp-table" title="Read more" hidden><span class="wh-sr">Read more</span><i aria-hidden="true"></i></button>
      <p class="cp-close">The most expensive construction decision is not always the one with the biggest price tag. <span>Sometimes it is the decision to not have someone checking the price in the first place.</span></p>
    </div>
  </section>

  <!-- ==================================================================
       13. WHAT YOUR WIN LOOKS LIKE (the title and its line, then the five paragraphs as plain text beside a photo on the right,
       rounded, with a field of teal dots behind its top corner and a teal circle behind its foot)
       ================================================================== -->
  <section id="crest-win" aria-labelledby="crest-win-title">
    <div class="wn-wrap">
      <h2 class="wn-title" id="crest-win-title">Quantity Survey Firm in Kenya Which Knows What Each Project Means for You</h2>
      <div class="wn-row">
        <div class="wn-copy">
          <p>Our clients often describe the difference as peace of mind, the relief of finally understanding where their project stands financially.</p>
          <p>They no longer have to keep wondering whether the project is running them or whether they are still in control.</p>
          <p>Now they know what they budgeted, what they have committed, what has changed and why. They also have a clearer picture of what they are paying for, what the contractor has delivered and which costs deserve to be challenged.</p>
          <p>Even when they are busy running a business, raising finance, managing investments or living thousands of kilometres away, they have independent professional oversight of the commercial side of their project.</p>
          <p>And when the building is complete, the goal is to look back knowing the decisions made sense, the expenditure was accounted for and the money went towards achieving the intended result, without spending the entire project wondering what was happening behind the scenes.</p>
        </div>
        <figure class="wn-photo"><img src="<?php echo esc_url( crest_win_image() ); ?>" alt="" loading="lazy" decoding="async"></figure>
      </div>
    </div>
  </section>

  <!-- ==================================================================
       14. OUR STORY (on White over a faint photo that stays still as the page scrolls: the title centred; one wide reading column - the
       opening line larger, the first two paragraphs, and the round button that opens the other two and the closing statement)
       ================================================================== -->
  <section id="crest-founder" aria-labelledby="crest-founder-title" style="--fd-bg:url('<?php echo esc_url( crest_founder_bg() ); ?>')">
    <div class="fd-wrap">
      <h2 class="fd-title" id="crest-founder-title">Construction Project Managers in Kenya <span>Who Know What Each Project Means for You</span></h2>
      <div class="fd-body">
        <p class="fd-lead"><a href="https://crestcostconsultants.com/about-us/" style="color:#000000;text-decoration:underline;">Crest Cost Consultants</a> was built from what construction actually teaches you when you are close enough to see the consequences.</p>
        <div class="fd-copy">
          <p>Stephen Mwangi’s, our founder, interest in quantity surveying began through a close family member. But what gave the profession a deeper purpose was a client who needed a BoQ to secure bank financing for a commercial building. After following the advice provided, the client secured the loan, built the project and returned to thank him. That moment showed him what his work could make possible: turning someone's vision into a tangible achievement.</p>
          <p>Since then, his experience has spanned contractor-side, quantity surveying firm practice, site management and projects worth more than KES 10.34 billion, including work involving Equity Bank, Absa Bank Kenya PLC, Cooperative Bank of Kenya, Rubis Energy Kenya, Air France, Safaricom PLC, KURA &amp; many more. Yet what continues to drive Crest Cost Consultants is the understanding that behind every building is someone's hard-earned money, ambition, goals, vision, dream or legacy.</p>
          <div class="wh-more" id="fd-more">
          <p>Having worked within traditional quantity surveying environments, he also saw the need for a different approach, one that moves beyond outdated technology, templated estimates, excessive bureaucracy and impersonal client service. At Crest Cost Consultants, we treat every project as unique, prioritise accuracy and financial integrity, and are building towards a more transparent, technology-driven approach to cost and project management.</p>
          <p>That same belief extends beyond our projects through community initiatives, including support for improved school facilities and community infrastructure.</p>
          <p class="fd-close">Because we are not simply helping people put up buildings. We are helping them turn years of hard work into something tangible, lasting and worth passing on.</p>
          </div>
        </div>
        <button class="wh-toggle fd-toggle" type="button" aria-expanded="false" aria-controls="fd-more" data-more="Learn more about us" data-less="Show less" hidden><span class="fd-toggle__label">Learn more about us</span><i aria-hidden="true"></i></button>
      </div>
    </div>
  </section>

  <!-- ==================================================================
       15. THE COST CERTAINTY GUARANTEE (the title, the opening question and the two short paragraphs centred; then "What The
       Guarantee Means" with its paragraphs on the left and the cost-control mechanisms as a ticked list on the right;
       then the closing paragraphs and the final line as a statement)
       ================================================================== -->
  <section id="crest-guarantee" aria-labelledby="crest-guarantee-title">
    <div class="gt-wrap">
      <div class="gt-head">
        <span class="gt-seal" aria-hidden="true"><svg viewBox="0 0 48 56" focusable="false"><path d="M24 3 43 10v16c0 13-8.3 23-19 27C13.3 49 5 39 5 26V10z"/><path d="M15.5 28.5l6 6 11-12"/></svg></span>
        <h2 class="gt-title" id="crest-guarantee-title">Quantity Surveyors in Kenya <span>Who Guarantee Their Services</span></h2>
        <p class="gt-lead">What if you could start construction knowing that someone is actively looking for every avoidable cost before it becomes your problem?</p>
        <p>That is the thinking behind our Cost Certainty Guarantee.</p>
        <p>It is built from experience across 50+ clients and projects worth more than KES 10.34 billion, not from promises designed to sound good on paper.</p>
      </div>
      <div class="gt-row">
        <div class="gt-means">
          <h3 class="gt-sub">What The Guarantee Means</h3>
          <p>When you involve us from the start of your project, we guarantee that we will use every appropriate cost-control mechanism within our scope to help you achieve an average <strong>7–10%</strong> saving on project cost.</p>
          <p>That number is not pulled from thin air. It comes from the actual ways we find and eliminate avoidable expenditure:</p>
        </div>
        <ul class="gt-list">
          <li><span class="gt-tick" aria-hidden="true"><svg viewBox="0 0 16 16" focusable="false"><path d="M3.5 8.4l3 3 6-6.4"/></svg></span><span>Challenging inflated or unreasonable BOQ rates against current market conditions.</span></li>
          <li><span class="gt-tick" aria-hidden="true"><svg viewBox="0 0 16 16" focusable="false"><path d="M3.5 8.4l3 3 6-6.4"/></svg></span><span>Negotiating contractor and subcontractor rates where there is room to do so.</span></li>
          <li><span class="gt-tick" aria-hidden="true"><svg viewBox="0 0 16 16" focusable="false"><path d="M3.5 8.4l3 3 6-6.4"/></svg></span><span>Testing quotations competitively rather than accepting the first price presented.</span></li>
          <li><span class="gt-tick" aria-hidden="true"><svg viewBox="0 0 16 16" focusable="false"><path d="M3.5 8.4l3 3 6-6.4"/></svg></span><span>Correcting inaccurate quantities before they become expensive commitments.</span></li>
          <li><span class="gt-tick" aria-hidden="true"><svg viewBox="0 0 16 16" focusable="false"><path d="M3.5 8.4l3 3 6-6.4"/></svg></span><span>Identifying unnecessary scope and expenditure before it is built into the project.</span></li>
          <li><span class="gt-tick" aria-hidden="true"><svg viewBox="0 0 16 16" focusable="false"><path d="M3.5 8.4l3 3 6-6.4"/></svg></span><span>Value engineering to find better ways of achieving the required function without compromising quality, aesthetics or structural integrity.</span></li>
          <li><span class="gt-tick" aria-hidden="true"><svg viewBox="0 0 16 16" focusable="false"><path d="M3.5 8.4l3 3 6-6.4"/></svg></span><span>Controlling variations so changes are properly assessed, priced and justified before they add to the cost.</span></li>
          <li><span class="gt-tick" aria-hidden="true"><svg viewBox="0 0 16 16" focusable="false"><path d="M3.5 8.4l3 3 6-6.4"/></svg></span><span>Reviewing contractor claims to determine what is genuinely payable, what is unsupported and what can be challenged.</span></li>
          <li><span class="gt-tick" aria-hidden="true"><svg viewBox="0 0 16 16" focusable="false"><path d="M3.5 8.4l3 3 6-6.4"/></svg></span><span>Continuously monitoring the project cost against the approved budget as construction progresses.</span></li>
        </ul>
      </div>
      <div class="gt-close">
        <p class="gt-close__lead">The earlier we are involved, the more opportunities we have to influence the cost.</p>
        <p>Once a contractor is already appointed and problems have begun to surface, much of the saving opportunity has already disappeared. In our experience, clients who bring in proper cost control only after the contractor is on site can already be 20–25% into additional expenditure that could have been avoided through earlier intervention.</p>
        <p class="gt-close__final">You cannot guarantee cost certainty after the money has already been committed.</p>
      </div>
    </div>
  </section>

  <!-- ==================================================================
       16. THE GUARANTEE HAS TWO SIDES (the title; the two commitments one under the other, each with its numbered name on the left
       and its words on the right; the opening words of each show, the round button under them opens the rest; "And What If Things Still Go Wrong?" centred; "What You Are Really Getting" on a Deep panel)
       ================================================================== -->
  <section id="crest-sides" aria-labelledby="crest-sides-title">
    <div class="gs-wrap">
      <h2 class="gs-title" id="crest-sides-title">The Guarantee <span>Has Two Sides</span></h2>
      <div class="gs-sides">
        <div class="gs-side gs-side--u">
          <h3 class="gs-name"><span class="gs-num">1.</span> Our Unconditional Commitment</h3>
          <div class="gs-body">
            <p>There are things you should never have to negotiate with your quantity surveyor.</p>
            <p class="gs-point">You will know where your money is going.</p>
            <p>We will account for the cost of your project as it develops, not just give you a number at the beginning and disappear.</p>
            <div class="wh-more" id="gs-more-u">
              <p>If the cost changes because of a variation, design change, additional work, unforeseen requirement or another legitimate project development, you will know about it, understand why it happened and see how it affects the overall cost.</p>
              <p>You will receive clear updates on what is happening on the ground and where the project stands financially.</p>
              <p class="gs-point">We will tell you the truth from the word go, even when the truth is inconvenient.</p>
              <ul class="gs-ifs">
                <li>If your budget is unrealistic, we will tell you.</li>
                <li>When a contractor's price does not make sense, we will challenge it.</li>
                <li>Where a proposed saving compromises structural requirements, functionality or quality, we will not recommend it simply because it makes the number look better.</li>
              </ul>
              <p class="gs-strong"><b>No</b> hidden numbers. <b>No</b> silent cost increases. <b>No</b> pretending everything is fine when it isn't.</p>
              <p class="gs-end">That commitment is unconditional.</p>
            </div>
            <button class="wh-toggle" type="button" aria-expanded="false" aria-controls="gs-more-u" title="Read more" hidden><span class="wh-sr">Read more</span><i aria-hidden="true"></i></button>
          </div>
        </div>
        <div class="gs-side gs-side--c">
          <h3 class="gs-name"><span class="gs-num">2.</span> Our Conditional Commitment</h3>
          <div class="gs-body">
            <p class="gs-point">We will do our part to help keep your project dispute-free but construction involves more than our actions alone.</p>
            <p>A dispute-free project also depends on the client honouring their contractual obligations: paying the contractor when properly due, providing required information and decisions, approving work within agreed timelines, and following professional advice and the agreed contract procedures.</p>
            <div class="wh-more" id="gs-more-c">
              <p>Where you fulfil your obligations and follow the advice provided within our scope, we commit to actively managing the cost and commercial side of the project to minimise the conditions that lead to disputes.</p>
              <p>We will identify problems early, document decisions, assess claims objectively, manage variations properly and keep the financial position visible. Because preventing a dispute is far better than winning one later.</p>
            </div>
            <button class="wh-toggle" type="button" aria-expanded="false" aria-controls="gs-more-c" title="Read more" hidden><span class="wh-sr">Read more</span><i aria-hidden="true"></i></button>
          </div>
        </div>
      </div>
    </div>
    <!-- Results at a Glance 5, full width (crest_results() in functions.php) -->
    <?php crest_results( 5, 'deep', 'h3' ); ?>
    <div class="gs-wrap">
      <?php crest_cta( 'line' ); ?>
      <div class="gs-wrong">
        <h3 class="gs-h">And What If Things Still Go Wrong?</h3>
        <p class="gs-point">Our risk reversal does not end with a promise.</p>
        <p>Construction is complex. Designs change. Site conditions emerge. Contractors make claims. Clients change their minds. Circumstances outside anyone's control can affect cost, time and delivery.</p>
        <p>We will never promise that construction will never become more expensive. What we promise is that you will understand why.</p>
        <p>And if a genuine dispute arises despite proper contract administration and compliance, our approach is to pursue a fair, documented and amicable resolution before matters escalate unnecessarily.</p>
        <p>Our professional work is also backed by Professional Indemnity Insurance, providing an additional layer of protection beyond our commitment to you.</p>
      </div>
      <div class="gs-get">
        <h3 class="gs-h">What You Are Really Getting</h3>
        <p>The Cost Certainty Guarantee is not a promise that nothing will ever change. It is a commitment that nothing should change financially without you knowing why.</p>
        <p>You get an independent professional looking at the numbers, challenging unnecessary expenditure, tracking changes, questioning claims and keeping your project financially accountable.</p>
        <p>Start with us early, and we will actively work to save you 7–10%. Work with us throughout the project, and you will know where every shilling is going.</p>
        <p>Follow your contractual obligations and our professional advice, and we will do our part to keep the project dispute-free.</p>
        <p>And if things go wrong, our risk does not end with a promise.</p>
        <p class="gs-motto"><span>Know the Cost.</span> <span>Challenge the Cost.</span> <span>Control the Cost.</span> <span>Protect the Investment.</span></p>
      </div>
    </div>
  </section>

  <!-- ==================================================================
       17. RESOURCES (the title and its line, the intro, then the four resources as white tiles in a row, each with a line icon)
       ================================================================== -->
  <section id="crest-resources" aria-labelledby="crest-resources-title">
    <div class="rs-wrap">
      <div class="rs-head">
        <h2 class="rs-title" id="crest-resources-title">Quantity Surveying in Kenya: <span>Resources</span></h2>
        <p class="rs-sub">Know what your project should cost before you commit to it. Plain-English tools and advice from our quantity surveyors and project managers, so you can ask the right questions of your contractor, your architect and your budget.</p>
      </div>
      <div class="rs-grid">
        <div class="rs-item">
          <span class="rs-ico" aria-hidden="true"><svg viewBox="0 0 24 24" focusable="false"><rect x="3" y="4" width="15" height="16" rx="1.5"/><path d="M18 8h3v10a2 2 0 0 1-2 2M7 8h7M7 12h7M7 16h4"/></svg></span>
          <h3 class="rs-name">Blog and News</h3>
          <p>Read the latest from our QS team: construction cost trends, new building rules and what they mean for your budget. We explain them in plain language, with the source and the date.</p>
          <?php crest_resource_more( 'blog', 'Blog and News' ); ?>
        </div>
        <div class="rs-item">
          <span class="rs-ico" aria-hidden="true"><svg viewBox="0 0 24 24" focusable="false"><path d="M12 6.5C10 5 7 4.5 3.5 5v13c3.5-.5 6.5 0 8.5 1.5 2-1.5 5-2 8.5-1.5V5C17 4.5 14 5 12 6.5zM12 6.5v13"/></svg></span>
          <h3 class="rs-name">Guides and eBooks</h3>
          <p>Step-by-step roadmaps for building a home, running a development, fitting out an office or managing a contractor. Each one tells you what to check, what to ask and what to put in writing before you pay.</p>
          <?php crest_resource_more( 'guides', 'Guides and eBooks' ); ?>
        </div>
        <div class="rs-item">
          <span class="rs-ico" aria-hidden="true"><svg viewBox="0 0 24 24" focusable="false"><rect x="5" y="3" width="14" height="18" rx="2"/><path d="M8 7h8v3H8zM8.5 14h.01M12 14h.01M15.5 14h.01M8.5 17.5h.01M12 17.5h.01M15.5 17.5h.01"/></svg></span>
          <h3 class="rs-name">Calculators</h3>
          <p>Work out a rough budget, a cash-flow plan or your likely cost per square metre in minutes. They give you a starting range, not a quote, so you can decide whether a project is worth taking further.</p>
          <?php crest_resource_more( 'calculators', 'Calculators' ); ?>
        </div>
        <div class="rs-item">
          <span class="rs-ico" aria-hidden="true"><svg viewBox="0 0 24 24" focusable="false"><path d="M9 18h6M10 21h4M12 3a6 6 0 0 0-3.6 10.8c.6.5 1 1.2 1.1 2V16h5v-.2c.1-.8.5-1.5 1.1-2A6 6 0 0 0 12 3z"/></svg></span>
          <h3 class="rs-name">Knowledge Base</h3>
          <p>Quick answers to the questions clients ask us most: what a Bill of Quantities is, how a valuation works, what a variation means and when to call a QS. Search the term and get the answer in a few lines.</p>
          <?php crest_resource_more( 'knowledge', 'Knowledge Base' ); ?>
        </div>
        <!-- DRAFT wording for the five resources below: change any line -->
        <div class="rs-item">
          <span class="rs-ico" aria-hidden="true"><svg viewBox="0 0 24 24" focusable="false"><path d="M3 20h18"/><path d="M5 16l4-5 4 3 6-8"/><path d="M15 6h4v4"/></svg></span>
          <h3 class="rs-name">Construction Index</h3>
          <p>Follow how material, labour and plant prices are moving in Kenya, so you can see how today&rsquo;s costs compare with the rates in your budget or Bill of Quantities.</p>
          <?php crest_resource_more( 'index', 'Construction Index' ); ?>
        </div>
        <div class="rs-item">
          <span class="rs-ico" aria-hidden="true"><svg viewBox="0 0 24 24" focusable="false"><rect x="4" y="3" width="12" height="16" rx="1.5"/><path d="M7 7h6M7 11h4"/><circle cx="16.5" cy="16.5" r="3.5"/><path d="M19 19l2.5 2.5"/></svg></span>
          <h3 class="rs-name">Project Cost Review</h3>
          <p>Send us your budget, BoQ or contractor&rsquo;s quotation. We will tell you where the numbers hold up, where they do not, and what to ask before you commit.</p>
          <?php crest_resource_more( 'review', 'Project Cost Review' ); ?>
        </div>
        <div class="rs-item">
          <span class="rs-ico" aria-hidden="true"><svg viewBox="0 0 24 24" focusable="false"><path d="M4 5h16v11H9l-5 4z"/><path d="M10 9a2 2 0 1 1 2.6 1.9c-.4.2-.6.5-.6.9v.3"/><path d="M12 14.2h.01"/></svg></span>
          <h3 class="rs-name">FAQs</h3>
          <p>Straight answers to what people ask before hiring a quantity surveyor: what it costs, when to bring one in and how we work alongside your architect and contractor.</p>
          <?php crest_resource_more( 'faqs', 'FAQs' ); ?>
        </div>
        <div class="rs-item">
          <span class="rs-ico" aria-hidden="true"><svg viewBox="0 0 24 24" focusable="false"><rect x="3" y="7" width="18" height="13" rx="2"/><path d="M9 7V5a1 1 0 0 1 1-1h4a1 1 0 0 1 1 1v2M3 12.5h18"/></svg></span>
          <h3 class="rs-name">Careers</h3>
          <p>Join a team that puts accuracy and honesty first. We look for quantity surveyors, project managers and graduates who want to learn the work properly, on real projects.</p>
          <?php crest_resource_more( 'careers', 'Careers' ); ?>
        </div>
        <div class="rs-item">
          <span class="rs-ico" aria-hidden="true"><svg viewBox="0 0 24 24" focusable="false"><path d="M2 9l10-5 10 5-10 5z"/><path d="M6 11v5c2.5 2 9.5 2 12 0v-5M22 9v5"/></svg></span>
          <h3 class="rs-name">Continuous Professional Development (CPD)</h3>
          <p>Short sessions and notes for quantity surveyors, engineers and other built-environment professionals on measurement, cost control and contract practice.</p>
          <?php crest_resource_more( 'cpd', 'Continuous Professional Development (CPD)' ); ?>
        </div>
      </div>
    </div>
  </section>

  <!-- ==================================================================
       18. FREQUENTLY ASKED QUESTIONS (the title and its line, then the eleven questions as a list; each opens to show its answer)
       ================================================================== -->
  <section id="crest-faq" aria-labelledby="crest-faq-title">
    <div class="fq-wrap">
      <h2 class="fq-title" id="crest-faq-title">Frequently Asked Questions About <span>Our Quantity Survey Services in Kenya</span></h2>
      <div class="fq-list">
        <div class="fq-item">
          <h3 class="fq-q"><button type="button" id="fq-q1" aria-controls="fq-a1" aria-expanded="true"><span class="fq-num">1.</span><span class="fq-text">What Does a Quantity Surveyor Do, and Why Do I Need One?</span><span class="fq-ico" aria-hidden="true"></span></button></h3>
          <div class="fq-a" id="fq-a1" role="region" aria-labelledby="fq-q1"><div class="fq-in">
            <p>A quantity surveyor manages the financial side of your construction project. We estimate costs, prepare Bills of Quantities (BQ/BoQ), assess contractor quotations, monitor expenditure, evaluate variations, administer and manage contracts and review payment claims.</p>
            <p>Our job is to help you understand what your project should cost, challenge unjustified expenses, protect you contractually and keep your construction spending accountable.</p>
          </div></div>
        </div>
        <div class="fq-item">
          <h3 class="fq-q"><button type="button" id="fq-q2" aria-controls="fq-a2" aria-expanded="true"><span class="fq-num">2.</span><span class="fq-text">How Much Does It Cost to Build a House or Commercial Building in Kenya?</span><span class="fq-ico" aria-hidden="true"></span></button></h3>
          <div class="fq-a" id="fq-a2" role="region" aria-labelledby="fq-q2"><div class="fq-in">
            <p>The cost depends on your location, building design, size, specifications, materials, site conditions and intended use. A generic cost-per-square-metre estimate can give you an initial indication, but it may not reflect what your specific project will actually cost.</p>
            <p>At Crest Cost Consultants, we assess your project requirements to develop a more realistic cost estimate and help you understand the budget needed before committing your money.</p>
          </div></div>
        </div>
        <div class="fq-item">
          <h3 class="fq-q"><button type="button" id="fq-q3" aria-controls="fq-a3" aria-expanded="true"><span class="fq-num">3.</span><span class="fq-text">When Should I Hire a Quantity Surveyor?</span><span class="fq-ico" aria-hidden="true"></span></button></h3>
          <div class="fq-a" id="fq-a3" role="region" aria-labelledby="fq-q3"><div class="fq-in">
            <p>Ideally, before finalising your design or appointing a contractor.</p>
            <p>The most appropriate time to hire a Quantity Surveyor (QS) is at the very inception stage of your project, the moment the operational brief is defined. Before any designs are drawn or frozen, the QS should join the initial round-table discussion alongside the Client, Architect, Project Manager, and Engineers to establish an early Capital Expenditure (CAPEX) estimate, model Operational Expenditure (OPEX) budgets, and project expected Return on Investment (ROI). Setting these clear financial guardrails at the start guides the design team seamlessly from High-Level Design (HLD) concepts down to detailed Low-Level Design (LLD) specifications, ensuring your project is engineered to budget and eliminating the need for costly redesigns, inflated contractor bids, or budget overruns during construction.</p>
            <p>Early involvement allows us to assess financial feasibility, guide design decisions, identify unnecessary expenditure and establish a realistic budget before major commitments are made.</p>
            <p>You can still engage us during construction, but some opportunities to prevent avoidable costs may already have passed.</p>
          </div></div>
        </div>
        <div class="fq-item">
          <h3 class="fq-q"><button type="button" id="fq-q4" aria-controls="fq-a4" aria-expanded="true"><span class="fq-num">4.</span><span class="fq-text">Can Crest Cost Consultants Help Me Avoid Being Overcharged by My Contractor?</span><span class="fq-ico" aria-hidden="true"></span></button></h3>
          <div class="fq-a" id="fq-a4" role="region" aria-labelledby="fq-q4"><div class="fq-in">
            <p>Yes. We independently assess quantities, scrutinise rates, compare quotations, evaluate payment claims and question costs that do not appear justified.</p>
            <p>In addition, we assess variations against the contract and the work involved. This helps you make informed payment decisions based on measurable work and contractual obligations, not simply a contractor's word.</p>
          </div></div>
        </div>
        <div class="fq-item">
          <h3 class="fq-q"><button type="button" id="fq-q5" aria-controls="fq-a5" aria-expanded="true"><span class="fq-num">5.</span><span class="fq-text">What Is a Bill of Quantities (BQ/BoQ), and Do I Really Need One?</span><span class="fq-ico" aria-hidden="true"></span></button></h3>
          <div class="fq-a" id="fq-a5" role="region" aria-labelledby="fq-q5"><div class="fq-in">
            <p>A Bill of Quantities (BoQ) is a comprehensive, line-by-line financial blueprint prepared by a Quantity Surveyor that breaks down a construction project into a fully measured, itemized schedule of all required materials, labor, plant, and specialist services, spanning Civil, Builder’s works, and high-value MEPF installations</p>
            <p>It helps you compare contractor quotations on a more consistent basis, establish a cost baseline and manage variations and payments during construction.</p>
            <p>Without adequate cost documentation, it becomes harder to determine whether a quotation is reasonable or whether additional charges are justified.</p>
          </div></div>
        </div>
        <div class="fq-item">
          <h3 class="fq-q"><button type="button" id="fq-q6" aria-controls="fq-a6" aria-expanded="true"><span class="fq-num">6.</span><span class="fq-text">Can You Help Me Manage a Construction Project While I Am Living Abroad?</span><span class="fq-ico" aria-hidden="true"></span></button></h3>
          <div class="fq-a" id="fq-a6" role="region" aria-labelledby="fq-q6"><div class="fq-in">
            <p>Yes. We understand the challenge of investing in a project in Kenya when you cannot be physically present to monitor every decision.</p>
            <p>Our quantity surveying and project oversight services can help you track expenditure, assess payment requests, monitor progress within the agreed scope and understand changes affecting your budget.</p>
            <p>You receive a clearer picture of what is happening on the ground and how it relates to the money being spent.</p>
          </div></div>
        </div>
        <div class="fq-item">
          <h3 class="fq-q"><button type="button" id="fq-q7" aria-controls="fq-a7" aria-expanded="true"><span class="fq-num">7.</span><span class="fq-text">Can You Help Me Reduce My Construction Costs Without Compromising Quality?</span><span class="fq-ico" aria-hidden="true"></span></button></h3>
          <div class="fq-a" id="fq-a7" role="region" aria-labelledby="fq-q7"><div class="fq-in">
            <p>Yes. We look for savings by challenging unreasonable rates, correcting quantity errors, comparing competitive quotations, controlling variations and identifying unnecessary expenditure.</p>
            <p>Where appropriate, we also recommend value engineering, alternative ways to achieve the required functionality and appearance at a lower cost.</p>
            <p>We pursue savings without compromising structural requirements, safety or essential quality.</p>
          </div></div>
        </div>
        <div class="fq-item">
          <h3 class="fq-q"><button type="button" id="fq-q8" aria-controls="fq-a8" aria-expanded="true"><span class="fq-num">8.</span><span class="fq-text">What Is the Crest Cost Consultants Cost Certainty Guarantee?</span><span class="fq-ico" aria-hidden="true"></span></button></h3>
          <div class="fq-a" id="fq-a8" role="region" aria-labelledby="fq-q8"><div class="fq-in">
            <p>Our Cost Certainty Guarantee is built around early cost control, financial transparency and accountability.</p>
            <p>When we are engaged from the beginning and the agreed conditions are met, we target a 7–10% saving in project cost through measures such as rate reviews, competitive procurement, quantity checks, value engineering and variation control.</p>
            <p>The opportunity to save depends on the project and the costs available to challenge. We also commit to keeping you informed about expenditure, explaining cost changes and identifying unjustified charges rather than allowing them to pass unquestioned.</p>
          </div></div>
        </div>
        <div class="fq-item">
          <h3 class="fq-q"><button type="button" id="fq-q9" aria-controls="fq-a9" aria-expanded="true"><span class="fq-num">9.</span><span class="fq-text">How Do I Know If a Quantity Surveyor Is Qualified and Trustworthy?</span><span class="fq-ico" aria-hidden="true"></span></button></h3>
          <div class="fq-a" id="fq-a9" role="region" aria-labelledby="fq-q9"><div class="fq-in">
            <p>Check that the professional is registered with the relevant regulatory body (BORAQS), has a valid practising licence, and has experience relevant to your project.</p>
            <p>Ask about their scope of work, how they verify quantities and rates, how they report costs, and how they handle variations and contractor claims.</p>
            <p>At Crest Cost Consultants, we believe trust must be supported by professional standards, accuracy, transparency and clear accountability, not promises alone.</p>
          </div></div>
        </div>
        <div class="fq-item">
          <h3 class="fq-q"><button type="button" id="fq-q10" aria-controls="fq-a10" aria-expanded="true"><span class="fq-num">10.</span><span class="fq-text">How much does it cost to hire a quantity surveyor and project manager in Kenya, and what should I expect?</span><span class="fq-ico" aria-hidden="true"></span></button></h3>
          <div class="fq-a" id="fq-a10" role="region" aria-labelledby="fq-q10"><div class="fq-in">
            <p>The cost of engaging a quantity surveyor and project manager in Kenya depends on the project's size, complexity, duration and professional services required. Whether you are undertaking a residential development, commercial building, industrial facility or major infrastructure project, every assignment has distinct requirements and cost considerations.</p>
            <p>Quantity surveying covers feasibility assessments, cost planning, Bills of Quantities, tender documentation, procurement advice, contract administration, valuations and cost control. Project management covers project planning, consultant and contractor coordination, procurement management, programme monitoring, risk management, quality oversight and overall project delivery.</p>
            <p>We encourage developers, investors, institutions and organisations to view these professional services as an investment in protecting their capital, controlling project costs and ensuring timely delivery. The cost of professional oversight is often relatively small compared with the financial exposure associated with inaccurate estimates, uncontrolled variations, poor coordination, delays and stalled projects.</p>
            <p>We do not apply a blanket consultancy fee. Professional fees are best discussed once we understand your project objectives, review the available documentation and establish the scope and level of involvement required. Depending on the assignment, fees may be fixed, percentage-based or determined by the agreed scope and duration of services.</p>
            <p>Whether you need a quantity surveyor, a project manager or an integrated professional team, we welcome a discussion about your project and how we can help protect your investment from planning through delivery.</p>
          </div></div>
        </div>
        <div class="fq-item">
          <h3 class="fq-q"><button type="button" id="fq-q11" aria-controls="fq-a11" aria-expanded="true"><span class="fq-num">11.</span><span class="fq-text">How Do I Get Started With Crest Cost Consultants?</span><span class="fq-ico" aria-hidden="true"></span></button></h3>
          <div class="fq-a" id="fq-a11" role="region" aria-labelledby="fq-q11"><div class="fq-in">
            <p>Start with our free Project Feasibility Consultation for projects within Nairobi.</p>
            <p>We take time to understand what you want to build, where the project will be located, your budget, funding arrangements and intended outcome. After that, we discuss likely costs, the professionals you may need and the next steps to consider.</p>
            <p>You do not need to have everything figured out before speaking to us. If you have drawings or a preliminary budget, bring them along. And if you are still at the idea stage, we can start there.</p>
            <p>Visit us at <?php echo crest_address_link(); ?>, arrange a virtual consultation, or contact us to discuss a meeting outside Nairobi.</p>
          </div></div>
        </div>
      </div>
    </div>
  </section>

  <!-- ==================================================================
       19. PLANNING A PROJECT (the title and its line, then the words on the left and the booking form on the right:
       the same form as the hero, with the line inviting visitors to fill it in on a Teal Dark band at its top)
       ================================================================== -->
  <section id="crest-ask" aria-labelledby="crest-ask-title">
    <div class="ak-wrap">
      <h2 class="ak-title" id="crest-ask-title">Planning a Project or Need Cost Clarity? <span>Our Project Managers Can Help</span></h2>
      <div class="ak-row">
        <div class="ak-copy">
          <p>In Kenya, many projects overrun before the first wall is built. It happens because the budget was set on a figure nobody tested, the bill of quantities missed something, or the contractor was chosen on the lowest price.</p>
          <p>We focus on the small details that matter most. Whether you are building a home, developing property or running a major project, we make sure the numbers are right from the very start.</p>
          <p>That saves you from expensive mistakes, stress and the problems that come with handling a project’s money without a professional on your side.</p>
          <p class="ak-key">Through thorough cost checks and close oversight on site, we protect your money and your project. <a href="https://crestcostconsultants.com/contact-us/" style="color: #000; text-decoration: underline;">Contact us</a> to discuss how we can help with your project.</p>
        </div>
        <!-- the same card as the hero's: the offer, its four points and the company logos, then the form -->
        <div class="ch-side">
          <div class="ch-offer">
            <h2 class="ch-offer__title" id="ca-offer-title">Get A Free Cost Review &amp; Custom Quote</h2>
            <ul class="ch-offer__points">
              <li class="ch-pt"><span class="ch-tick" aria-hidden="true"><svg viewBox="0 0 24 24" focusable="false"><polygon points="2,12.5 5.5,9 10,13.5 18.5,5 22,8.5 10,20.5"/></svg></span><span class="ch-txt">No-obligation to hire us</span></li>
              <li class="ch-pt"><span class="ch-tick" aria-hidden="true"><svg viewBox="0 0 24 24" focusable="false"><polygon points="2,12.5 5.5,9 10,13.5 18.5,5 22,8.5 10,20.5"/></svg></span><span class="ch-txt">Discover Potential Savings</span></li>
              <li class="ch-pt"><span class="ch-tick" aria-hidden="true"><svg viewBox="0 0 24 24" focusable="false"><polygon points="2,12.5 5.5,9 10,13.5 18.5,5 22,8.5 10,20.5"/></svg></span><span class="ch-txt">Friendly Expert Support</span></li>
              <li class="ch-pt"><span class="ch-tick" aria-hidden="true"><svg viewBox="0 0 24 24" focusable="false"><polygon points="2,12.5 5.5,9 10,13.5 18.5,5 22,8.5 10,20.5"/></svg></span><span class="ch-txt">Personalised Quotation</span></li>
            </ul>
            <?php crest_reviewed_logos(); ?>
          </div>
          <?php crest_hero_form( 'ask' ); ?>
        </div>
      </div>
    </div>
  </section>

</main>

  <!-- ==================================================================
       THE BOOKING POP-UP: every "Book Free Project Cost Review" button opens it (script.js). It holds the same card as the hero:
       the offer, its four points, the company logos and the form. Without script.js the buttons simply go to the hero form.
       ================================================================== -->
  <div class="pp-pop" id="crest-pop" role="dialog" aria-modal="true" aria-labelledby="pp-offer-title" aria-hidden="true" hidden>
    <div class="pp-panel">
      <button class="pp-close" type="button" aria-label="Close" title="Close"><span aria-hidden="true"></span></button>
      <div class="ch-side">
        <div class="ch-offer">
          <h2 class="ch-offer__title" id="pp-offer-title">Get A Free Cost Review &amp; Custom Quote</h2>
          <ul class="ch-offer__points">
            <li class="ch-pt"><span class="ch-tick" aria-hidden="true"><svg viewBox="0 0 24 24" focusable="false"><polygon points="2,12.5 5.5,9 10,13.5 18.5,5 22,8.5 10,20.5"/></svg></span><span class="ch-txt">No-obligation to hire us</span></li>
            <li class="ch-pt"><span class="ch-tick" aria-hidden="true"><svg viewBox="0 0 24 24" focusable="false"><polygon points="2,12.5 5.5,9 10,13.5 18.5,5 22,8.5 10,20.5"/></svg></span><span class="ch-txt">Discover Potential Savings</span></li>
            <li class="ch-pt"><span class="ch-tick" aria-hidden="true"><svg viewBox="0 0 24 24" focusable="false"><polygon points="2,12.5 5.5,9 10,13.5 18.5,5 22,8.5 10,20.5"/></svg></span><span class="ch-txt">Friendly Expert Support</span></li>
            <li class="ch-pt"><span class="ch-tick" aria-hidden="true"><svg viewBox="0 0 24 24" focusable="false"><polygon points="2,12.5 5.5,9 10,13.5 18.5,5 22,8.5 10,20.5"/></svg></span><span class="ch-txt">Personalised Quotation</span></li>
          </ul>
          <?php crest_reviewed_logos(); ?>
        </div>
        <?php crest_hero_form( 'pop' ); ?>
      </div>
    </div>
  </div>
<?php
get_footer();