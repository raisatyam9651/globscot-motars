<?php
$current_page     = 'e-rickshaw-motor-bldc-1000w-1200w-guide';
$canonical_path   = 'blog/e-rickshaw-motor-bldc-1000w-1200w-guide/';
$page_title       = 'E Rickshaw Motor Guide: 1000W vs 1200W BLDC | Globe Scott Motors';
$meta_description = 'E rickshaw motor sizing for Indian OEMs and fleets: BLDC vs PMDC, 1000W vs 1200W vs 1500W, 48V vs 60V, controller limits and a worked 1-in-10 ramp example.';
$og_image         = 'https://www.globescott.net/wp-content/uploads/2026/12/e-rickshaw-motor-bldc-1000w-1200w-guide.jpg';
$body_class       = 'post-template-default single single-post postid-2458 single-format-standard wpb-js-composer js-comp-ver-6.1 vc_responsive';

$extra_head_content = <<<'GSMJSONLD'
<script type="application/ld+json">
{
  "@context": "https://schema.org",
  "@graph": [
    {
      "@type": "BlogPosting",
      "@id": "https://www.globescott.net/blog/e-rickshaw-motor-bldc-1000w-1200w-guide/#article",
      "isPartOf": {
        "@id": "https://www.globescott.net/blog/e-rickshaw-motor-bldc-1000w-1200w-guide/"
      },
      "mainEntityOfPage": {
        "@id": "https://www.globescott.net/blog/e-rickshaw-motor-bldc-1000w-1200w-guide/"
      },
      "headline": "E-Rickshaw Motor Guide: BLDC vs PMDC, 1000W vs 1200W vs 1500W",
      "name": "E-Rickshaw Motor Guide: BLDC vs PMDC, 1000W vs 1200W vs 1500W",
      "description": "E rickshaw motor sizing for Indian OEMs and fleets: BLDC vs PMDC, 1000W vs 1200W vs 1500W, 48V vs 60V, controller limits and a worked 1-in-10 ramp example.",
      "url": "https://www.globescott.net/blog/e-rickshaw-motor-bldc-1000w-1200w-guide/",
      "datePublished": "2026-12-08",
      "dateModified": "2026-12-08",
      "inLanguage": "en-IN",
      "articleSection": "EV Motors, BLDC Motors, Engineering",
      "keywords": "e rickshaw motor, e rickshaw motor 1200 watt, e rickshaw motor bldc, e rickshaw motor 1000w, 48v bldc motor 1000w, e rickshaw motor and controller, e rickshaw motor best company, tractive effort calculation",
      "wordCount": 2806,
      "image": {
        "@id": "https://www.globescott.net/blog/e-rickshaw-motor-bldc-1000w-1200w-guide/#primaryimage"
      },
      "author": {
        "@type": "Organization",
        "@id": "https://www.globescott.net/#organization",
        "name": "Globe Scott Motors Pvt Ltd",
        "url": "https://www.globescott.net/"
      },
      "publisher": {
        "@id": "https://www.globescott.net/#organization"
      }
    },
    {
      "@type": "ImageObject",
      "@id": "https://www.globescott.net/blog/e-rickshaw-motor-bldc-1000w-1200w-guide/#primaryimage",
      "url": "https://www.globescott.net/wp-content/uploads/2026/12/e-rickshaw-motor-bldc-1000w-1200w-guide.jpg",
      "contentUrl": "https://www.globescott.net/wp-content/uploads/2026/12/e-rickshaw-motor-bldc-1000w-1200w-guide.jpg",
      "width": 1200,
      "height": 675,
      "caption": "Sizing a BLDC e-rickshaw traction motor, axle ratio and controller for loaded city routes and flyover ramps."
    },
    {
      "@type": "BreadcrumbList",
      "@id": "https://www.globescott.net/blog/e-rickshaw-motor-bldc-1000w-1200w-guide/#breadcrumb",
      "itemListElement": [
        {
          "@type": "ListItem",
          "position": 1,
          "name": "Home",
          "item": "https://www.globescott.net/"
        },
        {
          "@type": "ListItem",
          "position": 2,
          "name": "Blog",
          "item": "https://www.globescott.net/blog/"
        },
        {
          "@type": "ListItem",
          "position": 3,
          "name": "E-Rickshaw Motor Guide",
          "item": "https://www.globescott.net/blog/e-rickshaw-motor-bldc-1000w-1200w-guide/"
        }
      ]
    },
    {
      "@type": "FAQPage",
      "@id": "https://www.globescott.net/blog/e-rickshaw-motor-bldc-1000w-1200w-guide/#faq",
      "mainEntity": [
          {
            "@type": "Question",
            "name": "Which is better for an e-rickshaw motor, BLDC or PMDC?",
            "acceptedAnswer": {
              "@type": "Answer",
              "text": "For a new e-rickshaw, a BLDC motor is usually better: no brushes to wear, higher efficiency, regenerative braking and an enclosure that is easy to seal against monsoon water. The trade-off is a more complex controller and hall sensors that need protection from heat and water. Brushed PMDC remains a simple, economical option for lighter low-speed vehicles such as golf carts and cleaning machines."
            }
          },
          {
            "@type": "Question",
            "name": "Is a 1000 W motor enough for an e-rickshaw?",
            "acceptedAnswer": {
              "@type": "Answer",
              "text": "For flat routes at moderate speed, yes; for a fully loaded vehicle it is marginal. In our worked example a 750 kg e-rickshaw needs about 830 W at the motor shaft for 20 km/h on the level and about 1,150 W for 25 km/h, and a 1000 W motor on an 11:1 axle climbs only about a 1-in-25 slope at crawl speed. Routes with flyovers or heavy loads need 1200–1500 W or a deeper axle ratio."
            }
          },
          {
            "@type": "Question",
            "name": "What is the difference between a 1000W and 1200W e-rickshaw motor?",
            "acceptedAnswer": {
              "@type": "Answer",
              "text": "At the same 3,000 rpm base speed, a 1200 W motor gives 20 % more continuous torque (about 3.8 Nm against 3.2 Nm) and proportionally more peak torque. In the worked example that raises the steepest laden ramp from about 4 % to 5 % on an 11:1 axle and cuts the load at 25 km/h on the flat from 115 % to 96 % of rating, so the motor runs cooler in summer."
            }
          },
          {
            "@type": "Question",
            "name": "Should I choose a 48 V or 60 V e-rickshaw motor?",
            "acceptedAnswer": {
              "@type": "Answer",
              "text": "For the same power, a 60 V system draws 20 % less current than 48 V, cutting resistive losses in cables, connectors and controller switches by about 36 % and adding voltage headroom at speed. 48 V remains adequate for 1000–1200 W on flat routes. Either way, the motor winding must be designed for the pack voltage, or the vehicle will over-speed or lose top speed."
            }
          },
          {
            "@type": "Question",
            "name": "What is the maximum motor power allowed for an e-rickshaw in India?",
            "acceptedAnswer": {
              "@type": "Answer",
              "text": "Under the Central Motor Vehicles Rules, an e-rickshaw or e-cart must have a net power of not more than 2,000 W and a maximum speed of not more than 25 km/h. Net power is measured under AIS-041 with the power controller at its full setting, so the motor and controller together must stay within the limit. Confirm the test method with your type-approval agency."
            }
          },
          {
            "@type": "Question",
            "name": "Which company makes the best e-rickshaw motor?",
            "acceptedAnswer": {
              "@type": "Answer",
              "text": "The best e-rickshaw motor company for your vehicle is the one that can prove its motor meets your duty: dyno curves at your pack voltage, a thermal test at 45–50 °C ambient, IP test reports for motor and connectors, hi-pot and surge records, and PMP documentation if you claim PM E-DRIVE incentives. Our EV motor supplier scorecard sets out how to compare them, and samples plus a pilot lot should come before volume orders."
            }
          }
        ]
    },
    {
      "@type": "WebPage",
      "@id": "https://www.globescott.net/blog/e-rickshaw-motor-bldc-1000w-1200w-guide/",
      "url": "https://www.globescott.net/blog/e-rickshaw-motor-bldc-1000w-1200w-guide/",
      "name": "E Rickshaw Motor Guide: 1000W vs 1200W BLDC | Globe Scott Motors",
      "description": "E rickshaw motor sizing for Indian OEMs and fleets: BLDC vs PMDC, 1000W vs 1200W vs 1500W, 48V vs 60V, controller limits and a worked 1-in-10 ramp example.",
      "inLanguage": "en-IN",
      "isPartOf": {
        "@id": "https://www.globescott.net/#website"
      },
      "breadcrumb": {
        "@id": "https://www.globescott.net/blog/e-rickshaw-motor-bldc-1000w-1200w-guide/#breadcrumb"
      },
      "primaryImageOfPage": {
        "@id": "https://www.globescott.net/blog/e-rickshaw-motor-bldc-1000w-1200w-guide/#primaryimage"
      },
      "about": {
        "@id": "https://www.globescott.net/#organization"
      }
    }
  ]
}
</script>
GSMJSONLD;

require_once __DIR__ . '/../includes/header.php';
?>

<!-- End of Header ============================================= -->
<main class="normal-footer">
<!-- breadcrumb -->
<section class="breadcrumb-area breadcrumb-bg image-overlay" style="background-image: url(/wp-content/uploads/2020/02/AdobeStock_115615488_Preview-e1581314210869.jpeg);">
<div class="container">
<div class="row">
<div class="col-12 text-center">
<div class="page-title header1-height">
<h1>E-Rickshaw Motor Guide: BLDC vs PMDC, 1000W vs 1200W vs 1500W</h1>
<nav aria-label="breadcrumb">
<ol class="breadcrumb justify-content-center"><li class="breadcrumb-item"><a class="home" href="/">Home</a></li><li class="breadcrumb-item"><a href="/blog/">Blog</a></li><li class="breadcrumb-item active" aria-current="page">E-Rickshaw Motor Guide</li></ol> </nav>
</div>
</div>
</div>
</div>
</section>
<!-- breadcrumb-end -->

<!-- blog-section - start ================================================== -->
<section class="blog-area blog-area-pt blog-details pb-70 pt-100">
<div class="container">
<div class="row">
<div class="col-lg-8 blog-post-content">
<div class="blog-wrapper">
<div class="blog-details-content">
<article class="post-2458 post type-post status-publish format-standard has-post-thumbnail hentry category-ev-motors category-bldc-motors category-engineering tag-e-rickshaw-motor tag-bldc-motors tag-ev-traction tag-motor-controller tag-tractive-effort tag-globe-scott-motors" id="post-2458">

<img alt="BLDC e rickshaw motor mounted on a rear differential axle, compared at 1000W, 1200W and 1500W ratings" class="img-fluid full-thumb-img" src="/wp-content/uploads/2026/12/e-rickshaw-motor-bldc-1000w-1200w-guide.jpg" width="1200" height="675" loading="eager" fetchpriority="high"/>

<div class="blog-meta-info mb-15">
<ul>
<li><i class="fa fa-user-o"></i>GLOBE SCOTT MOTORS</li>
<li><i aria-hidden="true" class="fa fa-area-chart"></i>EV Motors, BLDC, Sizing</li>
<li><i class="fa fa-comment-o"></i>0 Comments</li>
</ul>
</div>

<div class="blog-inner-blog">

<p>Every <strong>e rickshaw motor</strong> sold in India works inside tight legal limits: no more than 2,000 W of net power and 25 km/h, while carrying four passengers and a driver through summer heat and monsoon waterlogging. Within those limits, the choice of a 1000 W, 1200 W or 1500 W motor, of 48 V or 60 V and of the axle ratio decides whether a loaded vehicle climbs a flyover ramp or stalls halfway up.</p>

<p>This guide, for e-rickshaw and e-cart makers and fleet buyers, works through the tractive effort of a loaded vehicle, compares the three common ratings on steep ramps and ends with a specification checklist. For the sourcing side, see our guide to <a href="/blog/ev-motor-manufacturers-india-supplier-guide/">choosing among EV motor manufacturers in India</a>.</p>

<div class="alert alert-info gsm-quick-summary" style="background-color: #f0f7fd; border-left: 4px solid #0056b3; padding: 15px; margin: 25px 0;">
<strong>Quick Summary:</strong> An e-rickshaw must stay within 2,000 W net power and 25 km/h, measured on the motor and controller together. Size the motor on the steepest laden ramp: a 750 kg vehicle needs about 850 N on a 1-in-10 slope, or 20 Nm at the motor through an 11:1 axle. A 1000 W motor suits flat routes, 1200 W suits mixed city routes, and 1500 W with a deeper axle and a power-limited controller handles steep ramps. 60 V draws 20 % less current than 48 V. Specify IP65 or better, protected hall sensors and a winding temperature sensor.
</div>

<h2>The Rules That Shape Every E-Rickshaw Motor</h2>

<p>Under the Central Motor Vehicles Rules, an e-rickshaw is a special-purpose battery-operated three-wheeler for not more than four passengers (excluding the driver) and 40 kg of luggage, with net power of not more than 2,000 W and a maximum speed of not more than 25 km/h. An e-cart has the same limits with a goods body for up to 310 kg, as ICAT's <a href="https://icat.in/wp-content/uploads/2026/02/E-cart-E-rickshaw.pdf" target="_blank" rel="noopener">type-approval ready reckoner for e-rickshaws and e-carts</a> sets out.</p>

<p>Two details matter for motor selection. Net power is tested under AIS-041, which measures it with the <a href="https://law.resource.org/pub/in/bis/ais/arai.in.ais.041.2008.pdf" target="_blank" rel="noopener">power controller at its full setting</a> across the speed range. The agency therefore compares the full-throttle output of the motor and controller pair with 2,000 W, not the nameplate rating, so a "1500 W" motor on a generous controller can exceed it. The reckoner also lists a water-wading test, a gradeability test (AIS-003) from April 2026 and, from April 2027, AIS-156 electrical safety and EMI/EMC under AIS-004 (Part 3).</p>

<p>Under PM E-DRIVE, the <a href="https://pmedrive.heavyindustries.gov.in/docs/policy_document/PMP%20PM%20E-DRIVE%20-%20e2W%20and%20e3W%20V9.pdf" target="_blank" rel="noopener">Phased Manufacturing Programme for e-2W and e-3W</a>, which covers e-rickshaws and e-carts, requires traction motor coil winding, magnet fitment, rotor and stator assembly and shaft, bearing and enclosure fitment to be done in India. Incentives for registered e-rickshaws and e-carts run to 31 March 2028 at &#8377;2,500 per kWh, capped at &#8377;12,500 per vehicle and subject to the fund limit, as <a href="https://www.autocarpro.in/news/govt-extends-pm-e-drive-subsidy-for-e2ws-till-july-e3w-to-get-incentives-till-2028-131843" target="_blank" rel="noopener">Autocar Professional reported in March 2026</a>.</p>

<hr/>

<h2>Typical E-Rickshaw Drivetrain Options in India</h2>

<p>Motors sold as "1000 W" or "1200 W e-rickshaw motors" are usually the first layout below: a 48 V or 60 V BLDC bolted to the rear differential.</p>

<div class="table-responsive">
<table class="table table-bordered table-striped" style="margin: 20px 0;">
<thead>
<tr style="background-color: #212529; color: #fff;">
<th>Layout</th><th>Strengths</th><th>Watch-Outs</th>
</tr>
</thead>
<tbody>
<tr><td><strong>Axle-mounted BLDC + differential</strong></td><td>One motor and controller, mechanical differential, quick replacement</td><td>Ratio fixed by the axle; differential oil seal must not leak into the motor</td></tr>
<tr><td><strong>Rear hub motors</strong></td><td>No axle gears</td><td>About 100 Nm per wheel on a laden 1-in-10 at under 100 rpm, heavy unsprung mass, two controllers</td></tr>
<tr><td><strong>Brushed PMDC + differential</strong></td><td>Simple, low-cost controller</td><td>Brush and commutator wear, lower efficiency, sparking in wet, dusty duty</td></tr>
<tr><td><strong>Mid-drive BLDC + gearbox</strong></td><td>Free choice of a deeper reduction</td><td>More parts, alignment and lubrication points</td></tr>
</tbody>
</table>
</div>

<h3>BLDC vs PMDC for E-Rickshaws</h3>

<p>An <strong>e rickshaw motor BLDC</strong> design wins on most counts that matter to a fleet: no brushes or commutator sparking, regenerative braking, easy sealing and higher efficiency (our catalogue data puts BLDC at 88&ndash;94 % against 70&ndash;82 % for PMDC). The costs are a more complex controller and hall sensors that need protection from heat and water.</p>

<p>Brushed PMDC still suits slow, light vehicles such as golf cars, cleaning machines and material-handling trucks, where our <a href="/products-pmdc-transaxle/">PMDC transaxles</a> (up to 600 W, 7:1 and 10:1) are used; see <a href="/blog/pmdc-transaxle-motors-for-golf-carts-and-small-evs/">PMDC transaxle motors for golf carts and small EVs</a>. A laden 750 kg e-rickshaw needs more, as the next section shows.</p>

<hr/>

<h2>Worked Example: E-Rickshaw Motor Tractive Effort on a 1-in-10 Ramp</h2>

<p>Wheel force has four parts: gradient, rolling resistance, drag and acceleration.</p>

<div class="gsm-equation">\[ F_t = m g \sin\theta + C_{rr}\, m g \cos\theta + \tfrac{1}{2}\rho\, C_d A\, v^2 + k\, m\, a \]</div>

<div class="gsm-equation">\[ T_m = \frac{F_t \, r}{i \, \eta_d}, \qquad P_m = \frac{F_t \, v}{\eta_d} \]</div>

<p>Assumptions for a fully loaded passenger e-rickshaw (replace with your own):</p>

<ul>
<li><strong>Gross mass</strong> m &asymp; 750 kg: 350 kg kerb with a lead-acid pack, 75 kg driver, four 70 kg passengers, 40 kg luggage.</li>
<li><strong>Rolling radius</strong> r = 0.24 m; C<sub>rr</sub> = 0.015 on fair asphalt (0.020&ndash;0.025 on broken roads).</li>
<li><strong>Drag</strong> C<sub>d</sub>A = 0.9 &times; 1.6 m&sup2; = 1.44 m&sup2;; air density 1.2 kg/m&sup3;.</li>
<li><strong>Axle ratio</strong> i = 11:1, drivetrain efficiency &eta;<sub>d</sub> = 92 %, motor base speed 3,000 rpm (about 24.7 km/h).</li>
</ul>

<p>On a 1-in-10 ramp (sin&theta; = 0.0995) the gradient term is 750 &times; 9.81 &times; 0.0995 &asymp; 732 N. With 110 N of rolling resistance and 4 N of drag at 8 km/h the total is 846 N:</p>

<div class="gsm-equation">\[ T_m = \frac{846 \times 0.24}{11 \times 0.92} \approx 20.1\,\mathrm{Nm}, \qquad P_m = \frac{846 \times 2.22}{0.92} \approx 2{,}044\,\mathrm{W} \]</div>

<div class="table-responsive">
<table class="table table-bordered table-hover" style="margin: 25px 0;">
<thead style="background-color: #0056b3; color: white;">
<tr><th>Case (750 kg laden)</th><th>Tractive Force</th><th>Motor Torque at 11:1</th><th>Motor Shaft Power</th></tr>
</thead>
<tbody>
<tr><td><strong>Level road, 25 km/h</strong></td><td>152 N</td><td>3.6 Nm</td><td>1,148 W</td></tr>
<tr><td><strong>Level road, 20 km/h</strong></td><td>137 N</td><td>3.3 Nm</td><td>827 W</td></tr>
<tr><td><strong>1-in-20 ramp, 12 km/h</strong></td><td>487 N</td><td>11.6 Nm</td><td>1,765 W</td></tr>
<tr><td><strong>1-in-10 ramp, 8 km/h</strong></td><td>846 N</td><td>20.1 Nm</td><td>2,044 W</td></tr>
</tbody>
</table>
</div>

<p>On the 1-in-10 ramp gravity is 87 % of the load. Within 2,000 W the laden vehicle cannot exceed about 7.8 km/h on 1-in-10 or 13.5 km/h on 1-in-20, so the legal limit caps climbing <em>speed</em>. Whether it climbs at all depends on <em>torque</em>: 20 Nm is 4.2 times the continuous torque of a 1,500 W, 3,000 rpm motor.</p>

<p>Many flyover ramps are gentler, but bridge approaches, underpass exits and depot ramps can be this steep. A 6 m rise takes 60 m of 1-in-10 (about 28 s at 7.8 km/h) or 120 m of 1-in-20 (about 32 s at 13.5 km/h), and the motor's peak rating must cover that time.</p>

<hr/>

<h2>1000W vs 1200W vs 1500W: What Each E-Rickshaw Motor Rating Can Do</h2>

<p>The table assumes a 3,000 rpm base speed and a controller that allows three times rated torque for a 30&ndash;60 s climb; replace that with the supplier's dyno data. Gradeability is the steepest laden ramp the vehicle can start and crawl up at peak torque.</p>

<div class="table-responsive">
<table class="table table-bordered table-striped" style="margin: 20px 0;">
<thead>
<tr style="background-color: #212529; color: #fff;">
<th>Rating</th><th>Rated / Peak Torque</th><th>Load at 25 km/h, Level</th><th>Gradeability, 11:1 Axle</th><th>Gradeability, 16:1 Axle</th>
</tr>
</thead>
<tbody>
<tr><td><strong>1000 W</strong></td><td>3.2 / 9.5 Nm</td><td>115 % (overloaded)</td><td>4.0 % (1-in-25)</td><td>6.5 % (1-in-15)</td></tr>
<tr><td><strong>1200 W</strong></td><td>3.8 / 11.5 Nm</td><td>96 %</td><td>5.1 % (1-in-20)</td><td>8.1 % (1-in-12)</td></tr>
<tr><td><strong>1500 W</strong></td><td>4.8 / 14.3 Nm</td><td>77 %</td><td>6.7 % (1-in-15)</td><td>10.5 % (1-in-10)</td></tr>
</tbody>
</table>
</div>

<p>A <strong>1000 W e-rickshaw motor</strong> is comfortable on flat routes at 20 km/h (83 % load) but overloaded at 25 km/h fully laden. An <strong>e rickshaw motor of 1200 watt</strong> runs near rating at top speed and manages 1-in-20 on peak torque. A 1500 W motor has thermal headroom at top speed and, with a deeper axle, climbs a laden 1-in-10.</p>

<p>The 16:1 column has a condition: at 25 km/h the motor turns about 4,420 rpm, above base speed, where torque falls to roughly P/&omega;. The level-road need there is 2.5 Nm; a 1500 W motor offers 3.2 Nm and a 1200 W motor 2.6 Nm, but a 1000 W motor only 2.2 Nm, so it cannot hold 25 km/h laden on that ratio.</p>

<div style="background: #fff3cd; border: 1px solid #ffeeba; padding: 15px; border-radius: 6px; margin: 20px 0;">
<strong>Field Rule of Thumb:</strong><br/>
Size the e-rickshaw motor on the hill, not the flat. Gradeability comes from peak torque &times; axle ratio; the 2,000 W limit caps power, which only limits how fast you climb. Gear for the steepest laden ramp, choose the rating for the top-speed load and set the controller's power limit so the pair stays below 2,000 W net.
</div>

<!-- In-Content Lead Magnet Callout Card -->
<div class="gsm-lead-magnet-callout" style="background: linear-gradient(135deg, #0b2545 0%, #134074 100%); color: #ffffff; border-radius: 10px; padding: 25px 30px; margin: 35px 0; box-shadow: 0 10px 25px rgba(11, 37, 69, 0.15); display: flex; flex-wrap: wrap; align-items: center; justify-content: space-between; gap: 20px;">
<div style="flex: 1 1 320px;">
<span style="display: inline-block; background: #eef4f8; color: #0b2545; font-size: 12px; font-weight: 700; text-transform: uppercase; letter-spacing: 0.8px; padding: 4px 10px; border-radius: 4px; margin-bottom: 10px;">&#9889; Free Engineering Resource</span>
<h3 style="color: #ffffff; margin: 0 0 8px 0; font-size: 22px; font-weight: 700;">Download the E-Rickshaw Traction Motor Sizing Worksheet</h3>
<p style="color: #d0e1fd; font-size: 14.5px; margin: 0; line-height: 1.5;">A printable worksheet that takes you from laden mass, tyre radius and steepest ramp to tractive force, motor torque, axle ratio, peak current and the 2,000 W net power check, with a 1000/1200/1500 W comparison table.</p>
</div>
<div style="flex: 0 0 auto;">
<button type="button" onclick="openLeadMagnetModal()" class="btn" style="background: #ffaa00; color: #111; font-weight: 700; font-size: 15px; padding: 12px 24px; border-radius: 6px; border: none; cursor: pointer; display: inline-flex; align-items: center; gap: 8px; box-shadow: 0 4px 14px rgba(255, 170, 0, 0.35); transition: transform 0.2s, background 0.2s;">
<i class="fa fa-file-pdf-o" style="font-size: 17px;"></i> Download Free PDF
</button>
</div>
</div>

<hr/>

<h2>Voltage: 48 V vs 60 V for an E-Rickshaw Motor</h2>

<p>A 48 V pack is four 12 V lead-acid batteries in series and a 60 V pack is five; lithium packs exist at both. At 2,000 W shaft power and 85 % combined motor and controller efficiency, the battery supplies about 2,350 W:</p>

<div class="gsm-equation">\[ I_{48} = \frac{2{,}353}{48} \approx 49\,\mathrm{A}, \qquad I_{60} = \frac{2{,}353}{60} \approx 39\,\mathrm{A}, \qquad \frac{I_{60}^2}{I_{48}^2} = 0.64 \]</div>

<p>At 60 V, resistive losses in cables, connectors and controller MOSFETs fall by about 36 %, and extra back-EMF headroom lets the motor hold torque to the higher speed a deeper axle needs. A <strong>48 V BLDC motor of 1000 W</strong> or 1200 W remains sound for flat routes and lower cost, with a winding designed for that voltage. Our guide to <a href="/blog/battery-powered-motor-efficiency-runtime/">battery-powered motor efficiency and runtime</a> shows how these losses become range.</p>

<hr/>

<h2>Matching the E-Rickshaw Motor and Controller</h2>

<p>Specify the <strong>e rickshaw motor and controller</strong> as a pair, because the controller decides how much of the motor the vehicle can use.</p>

<ul>
<li><strong>Phase-current limit sets hill performance.</strong> On a slow climb, PWM makes phase current (which sets torque) several times battery current, so a battery-current rating alone says little about gradeability.</li>
<li><strong>Power limit keeps the vehicle legal.</strong> Allow high torque at low speed but cap output so the full-throttle curve stays below 2,000 W.</li>
<li><strong>Hall sensors for laden hill starts.</strong> Sensorless control cannot reliably give full torque from standstill; see <a href="/blog/hall-sensor-vs-sensorless-bldc-motor/">hall sensor vs sensorless BLDC motors</a>.</li>
<li><strong>Winding temperature feedback</strong> from a PTC or KTY84 sensor lets the controller derate before insulation damage.</li>
<li><strong>Regeneration</strong> recovers energy on descents; limit regen current to what the battery accepts.</li>
</ul>

<h3>Thermal Limits in Indian Summers</h3>

<p>Copper loss rises with the square of current. A 1500 W motor on a 16:1 axle needs 13.8 Nm, 2.9 times rated torque, on the laden 1-in-10 climb, so for about 30 s it produces roughly 8.4 times its rated copper loss (2.9&sup2;). At 45 &deg;C ambient, a Class F (155 &deg;C) winding leaves 110 K for rated rise plus hot-spot allowance and Class H (180 &deg;C) leaves 135 K, so ask for a temperature-rise test at your duty and 45&ndash;50 &deg;C ambient.</p>

<div style="background: #e8f4f8; border: 1px solid #bee5eb; padding: 15px; border-radius: 6px; margin: 20px 0;">
<strong>Design Guidance:</strong><br/>
Plot the controller's torque and power limits on the motor's torque&ndash;speed curve at your pack voltage, then overlay the load points from the worked example. The flat-road point must sit in the continuous zone at 45 &deg;C, the ramp point in the peak zone for the climb duration, and the whole curve below 2,000 W.
</div>

<hr/>

<h2>Reliability in Indian Conditions: Water, Hall Sensors and Bearings</h2>

<ul>
<li><strong>Water ingress:</strong> an axle-mounted motor sits low and stands in monsoon water. Rate enclosure and connectors alike, IP65 minimum and IP67 where routes flood, and check glands, the hall harness entry and the shaft seal; our <a href="/blog/motor-ip-rating-chart-ip54-ip55-ip65-ip67/">motor IP rating chart</a> explains each code.</li>
<li><strong>Hall sensor failures:</strong> jerky starts or hall fault codes often trace to heat or moisture at the sensors or connector. Ask where the sensors sit relative to the winding hot spot, their temperature rating and whether the board is potted.</li>
<li><strong>Bearings, seals and splines:</strong> a failed differential oil seal floods the motor with gear oil, and spline wear shows as clunk on throttle reversal. Specify sealed bearings with high-temperature grease, the spline profile and hardness, and an endurance test at rated load.</li>
</ul>

<p>Before servicing the motor, controller or harness, switch off, remove the battery isolator or main fuse and let the controller capacitors discharge: a 48&ndash;60 V pack can deliver very high fault current.</p>

<hr/>

<h2>Specification Checklist for Buying E-Rickshaw Motors in Volume</h2>

<ul>
<li><strong>Vehicle:</strong> laden and overload mass, steepest ramp and its length, top speed, rolling radius, axle ratio and spline or flange interface.</li>
<li><strong>Electrical:</strong> nominal, minimum and maximum pack voltage, chemistry, controller phase-current, battery-current and power limits.</li>
<li><strong>Ratings:</strong> continuous power and torque with the duty stated, peak torque and its duration, base and maximum speed, declared net and 30-minute power to AIS-041.</li>
<li><strong>Sensors and environment:</strong> 120&deg; hall sensors, optional encoder, PTC or KTY84; IP rating for motor and connectors; thermal test at 45&ndash;50 &deg;C.</li>
<li><strong>Documents:</strong> dyno curves at your voltage, hi-pot and surge records, PMP process evidence if you claim PM E-DRIVE, warranty and failure-analysis terms.</li>
</ul>

<p>If you have these numbers for a new model or a fleet programme, <a href="/contact-us/">send your e-rickshaw motor specification to our engineers</a> and we will check torque, ratio, voltage and controller limits against your routes.</p>

<hr/>

<h2>Where Globe Scott Motors Fits</h2>

<p>Our <a href="/products-bldc-motors/">G-BLDC 86/110 series BLDC motors</a> cover e-rickshaw and e-cart traction: 48, 60, 72 and 96 V DC, 500&ndash;3,500 W, 1.6&ndash;11.2 Nm continuous with peaks up to 32 Nm, cast aluminium housings at IP55, IP65 or IP67, Class H wire, PTC or KTY84 sensors, and compatibility with FOC, trapezoidal and four-quadrant regenerative controllers. Windings are tailored to the pack voltage, and every motor is surge and hi-pot tested at 2,500 V, balanced to ISO 1940 G2.5 and thermally checked at up to 50 &deg;C ambient at our Killa Pardi, Gujarat plant.</p>

<hr/>

<h2>Frequently Asked Questions (FAQ)</h2>

<h3>Q1. Which is better for an e-rickshaw motor, BLDC or PMDC?</h3>
<p>For a new e-rickshaw, a <strong>BLDC motor</strong> is usually better: no brushes to wear, higher efficiency, regenerative braking and an enclosure that is easy to seal against monsoon water. The trade-off is a more complex controller and hall sensors that need protection from heat and water. Brushed PMDC remains a simple, economical option for lighter low-speed vehicles such as golf carts and cleaning machines.</p>

<h3>Q2. Is a 1000 W motor enough for an e-rickshaw?</h3>
<p>For flat routes at moderate speed, yes; for a fully loaded vehicle it is marginal. In our worked example a 750 kg e-rickshaw needs about 830 W at the motor shaft for 20 km/h on the level and about 1,150 W for 25 km/h, and a 1000 W motor on an 11:1 axle climbs only about a 1-in-25 slope at crawl speed. Routes with flyovers or heavy loads need <strong>1200–1500 W</strong> or a deeper axle ratio.</p>

<h3>Q3. What is the difference between a 1000W and 1200W e-rickshaw motor?</h3>
<p>At the same 3,000 rpm base speed, a 1200 W motor gives 20 % more continuous torque (about 3.8 Nm against 3.2 Nm) and proportionally more peak torque. In the worked example that raises the steepest laden ramp from about 4 % to 5 % on an 11:1 axle and cuts the load at 25 km/h on the flat from 115 % to 96 % of rating, so the motor runs cooler in summer.</p>

<h3>Q4. Should I choose a 48 V or 60 V e-rickshaw motor?</h3>
<p>For the same power, a <strong>60 V system</strong> draws 20 % less current than 48 V, cutting resistive losses in cables, connectors and controller switches by about 36 % and adding voltage headroom at speed. 48 V remains adequate for 1000–1200 W on flat routes. Either way, the motor winding must be designed for the pack voltage, or the vehicle will over-speed or lose top speed.</p>

<h3>Q5. What is the maximum motor power allowed for an e-rickshaw in India?</h3>
<p>Under the Central Motor Vehicles Rules, an e-rickshaw or e-cart must have a net power of not more than <strong>2,000 W</strong> and a maximum speed of not more than 25 km/h. Net power is measured under AIS-041 with the power controller at its full setting, so the motor and controller together must stay within the limit. Confirm the test method with your type-approval agency.</p>

<h3>Q6. Which company makes the best e-rickshaw motor?</h3>
<p>The best e-rickshaw motor company for your vehicle is the one that can prove its motor meets your duty: dyno curves at your pack voltage, a thermal test at 45–50 °C ambient, IP test reports for motor and connectors, hi-pot and surge records, and PMP documentation if you claim PM E-DRIVE incentives. Our <a href="/blog/ev-motor-manufacturers-india-supplier-guide/">EV motor supplier scorecard</a> sets out how to compare them, and samples plus a pilot lot should come before volume orders.</p>

<hr/>

<h2>Conclusion and Engineering Next Steps</h2>

<p>An e-rickshaw motor is sized by the hill and limited by the law. Check peak torque through the axle ratio on the steepest laden ramp, choose 1000, 1200 or 1500 W on the top-speed load at summer ambient, pick the voltage for current and speed headroom, and keep the pair below 2,000 W net.</p>

<p>For a new model or a fleet programme, share your vehicle data through our <a href="/contact-us/">engineering enquiry page</a> and we will propose a matched G-BLDC traction motor and winding.</p>

<div class="wp-block-columns are-vertically-aligned-center mr-top" style="background: #f8f9fa; border: 1px solid #dee2e6; border-radius: 8px; padding: 25px; margin: 30px 0;">
<div class="wp-block-column is-vertically-aligned-center" style="flex-basis:66.66%">
<h3 class="has-text-align-center" style="margin-top: 0;"><strong>Building or Upgrading an E-Rickshaw or E-Cart?</strong></h3>
<p style="margin-bottom: 0;">Send us your laden mass, tyre size, axle ratio, steepest route gradient, pack voltage, controller limits and annual volume. Globe Scott engineers will size the motor, check gradeability and the 2,000 W net power margin, and propose a G-BLDC 86/110 winding with the right IP rating and sensors.</p>
</div>
<div class="wp-block-column is-vertically-aligned-center text-center" style="flex-basis:33.33%">
<div class="wp-block-buttons">
<div class="wp-block-button is-style-outline cubutton"><a class="wp-block-button__link has-black-color has-white-background-color has-text-color has-background" href="/contact-us/" style="font-weight: 700; padding: 12px 24px; border: 2px solid #0056b3; background-color: #0056b3; color: white;">Consult Our Engineers</a></div>
</div>
</div>
</div>

<div class="tags-list">
<strong>Tags:</strong> E-Rickshaw Motor, BLDC Motors, EV Traction, Motor Controller, Tractive Effort, Globe Scott Motors
</div>

</div>
</article>

<div class="post-navigation">
<div class="row no-gutters">
<div class="col-md-6">
<div class="post-previous">
<a class="single-post-nav" href="/blog/treadmill-motor-ac-vs-dc/">
<h4 class="post-title">Treadmill Motor AC vs DC: Which Is Better and What the HP Rating Really Means</h4>
<h3 class="post-nav-title icon-left"><i class="fa fa-long-arrow-left"></i> Previous Post</h3>
</a>
</div>
</div>
<div class="col-md-6">
<div class="post-next">
<a class="single-post-nav" href="/blog/electric-wheelchair-motor-24v-geared-brake/">
<h4 class="post-title">Electric Wheelchair Motor: Choosing a 24V Geared DC Motor with Brake</h4>
<h3 class="post-nav-title icon-right"><i class="fa fa-long-arrow-right"></i> Next Post</h3>
</a>
</div>
</div>
</div>
</div>

</div>
</div>
</div>

<div class="col-lg-4">
<aside class="sidebar-wrapper">
<div class="widget mb-40 widget_search">
<form action="/blog/" class="search-form" method="get">
<label><input class="search-field" name="s" placeholder="Search..." type="search"/></label>
<button class="search-submit" type="submit"><i class="fa fa-search"></i></button>
</form>
</div>
<div class="widget mb-40 widget_recent_entries">
<h3 class="widget-title">Related Technical Guides</h3>
<ul>
<li><a href="/blog/ev-motor-manufacturers-india-supplier-guide/">EV Motor Manufacturers in India: Supplier Guide</a></li>
<li><a href="/blog/hall-sensor-vs-sensorless-bldc-motor/">Hall Sensor vs Sensorless BLDC Motors</a></li>
<li><a href="/blog/pmdc-transaxle-motors-for-golf-carts-and-small-evs/">PMDC Transaxles for Golf Carts &amp; Small EVs</a></li>
<li><a href="/blog/battery-powered-motor-efficiency-runtime/">Battery-Powered Motor Efficiency &amp; Runtime</a></li>
<li><a href="/blog/motor-ip-rating-chart-ip54-ip55-ip65-ip67/">Motor IP Rating Chart: IP54 to IP67</a></li>
</ul>
</div>
<div class="widget mb-40 widget_categories">
<h3 class="widget-title">Engineered Motor Solutions</h3>
<ul>
<li><a href="/products-pmdc-motors/">PMDC Motors (15W &ndash; 1500W)</a></li>
<li><a href="/products-bldc-motors/">Brushless DC (BLDC) Motors</a></li>
<li><a href="/products-geared-motors/">Industrial Geared Motors</a></li>
<li><a href="/products-pmdc-geared-motors/">PMDC Geared Motors</a></li>
<li><a href="/products-pmdc-transaxle/">PMDC Transaxles</a></li>
<li><a href="/products-railway-signalling-products/">Railway Signalling Motors</a></li>
</ul>
</div>
</aside>
</div>

</div>
</div>
</section>
</main>

<!-- ========================================================
     LEAD MAGNET POPUP MODAL (15-SECOND DELAY TRIGGER)
======================================================== -->
<div id="gsmLeadMagnetModal" class="gsm-modal-overlay" style="display: none;" role="dialog" aria-modal="true" aria-labelledby="gsmModalTitle">
  <div class="gsm-modal-backdrop" onclick="closeLeadMagnetModal()"></div>
  <div class="gsm-modal-dialog">
    <button type="button" class="gsm-modal-close" onclick="closeLeadMagnetModal()" aria-label="Close modal">&times;</button>

    <div class="gsm-modal-body">
      <!-- Initial Form State -->
      <div id="gsmLeadMagnetFormState">
        <div class="gsm-modal-header text-center">
          <span class="gsm-badge"><i class="fa fa-file-text-o"></i> Free Sizing Worksheet</span>
          <h3 id="gsmModalTitle" class="gsm-modal-title">E-Rickshaw Traction Motor Sizing Worksheet</h3>
          <p class="gsm-modal-subtitle">Size an e-rickshaw or e-cart motor, axle ratio and controller in six steps, from laden mass and steepest ramp to peak current and the 2,000 W net power check.</p>
        </div>

        <ul class="gsm-modal-perks">
          <li><i class="fa fa-check-circle"></i> <span><strong>Tractive Effort Steps:</strong> Gradient, rolling, drag and acceleration forces with fill-in lines</span></li>
          <li><i class="fa fa-check-circle"></i> <span><strong>Rating Comparison Table:</strong> 1000 W, 1200 W and 1500 W gradeability at two axle ratios</span></li>
          <li><i class="fa fa-check-circle"></i> <span><strong>Controller &amp; Spec Checklist:</strong> Current and power limits, sensors, IP rating and approval documents</span></li>
        </ul>

        <form id="gsmLeadMagnetForm" accept-charset="UTF-8" action="https://app.formester.com/forms/4YfTiyKIi/submissions" method="POST" onsubmit="handleLeadMagnetSubmit(event)" novalidate>
          <input type="hidden" name="source" value="E-Rickshaw Motor Guide Lead Magnet">
          <input type="hidden" name="lead_magnet" value="E-Rickshaw Traction Motor Sizing Worksheet">
          <input type="hidden" name="page_url" value="https://www.globescott.net/blog/e-rickshaw-motor-bldc-1000w-1200w-guide/">
          <div id="gsmFormError" class="gsm-form-alert" style="display: none;" role="alert"></div>

          <div class="gsm-form-group">
            <label for="gsmLeadName"><i class="fa fa-user"></i> Full Name *</label>
            <input type="text" id="gsmLeadName" name="name" class="gsm-form-control" placeholder="e.g. Rajesh Kumar" required autocomplete="name">
          </div>

          <div class="gsm-form-group">
            <label for="gsmLeadPhone"><i class="fa fa-phone"></i> Phone / WhatsApp Number *</label>
            <input type="tel" id="gsmLeadPhone" name="phone" class="gsm-form-control" placeholder="e.g. +91 98765 43210" required autocomplete="tel">
          </div>

          <div class="gsm-form-group">
            <label for="gsmLeadEmail"><i class="fa fa-envelope"></i> Work Email Address *</label>
            <input type="email" id="gsmLeadEmail" name="email" class="gsm-form-control" placeholder="e.g. rajesh@company.com" required autocomplete="email">
          </div>

          <button type="submit" id="gsmLeadSubmitBtn" class="gsm-submit-btn">
            <span class="gsm-btn-text"><i class="fa fa-download"></i> Get Instant Free Download (PDF)</span>
            <span class="gsm-btn-loader" style="display: none;"><i class="fa fa-circle-o-notch fa-spin"></i> Processing...</span>
          </button>

          <p class="gsm-privacy-text"><i class="fa fa-lock"></i> 100% Free. Instant PDF access. Your information is confidential.</p>
        </form>
      </div>

      <!-- Success Confirmation State -->
      <div id="gsmLeadMagnetSuccessState" style="display: none;" class="text-center">
        <div class="gsm-success-icon"><i class="fa fa-check"></i></div>
        <h3 class="gsm-modal-title" style="color: #0b2545;">Your E-Rickshaw Sizing Worksheet is Ready!</h3>
        <p class="gsm-modal-subtitle" style="margin-bottom: 25px;">Thank you for registering. You can download the E-Rickshaw Traction Motor Sizing Worksheet immediately below.</p>

        <a id="gsmDownloadLink" href="/wp-content/uploads/2026/12/e-rickshaw-traction-motor-sizing-worksheet.pdf" class="gsm-submit-btn" style="text-decoration: none; display: inline-flex; justify-content: center; align-items: center; gap: 8px;" download>
          <i class="fa fa-file-pdf-o"></i> Download Free PDF
        </a>

        <div style="margin-top: 25px; padding-top: 15px; border-top: 1px solid #e2e8f0;">
          <p style="font-size: 13.5px; color: #64748b; margin-bottom: 12px;">Need custom motor sizing or help with a failing application?</p>
          <a href="/contact-us/" class="btn btn-sm btn-outline-primary" style="font-size: 13px; font-weight: 600; padding: 6px 16px;">Contact Globe Scott Engineering Team</a>
        </div>
      </div>
    </div>
  </div>
</div>

<style>
/* Lead Magnet Modal Styling */
.gsm-modal-overlay { position: fixed; top: 0; left: 0; width: 100%; height: 100%; z-index: 999999; display: flex; align-items: center; justify-content: center; padding: 15px; box-sizing: border-box; }
.gsm-modal-backdrop { position: absolute; top: 0; left: 0; width: 100%; height: 100%; background: rgba(11, 37, 69, 0.78); backdrop-filter: blur(5px); -webkit-backdrop-filter: blur(5px); }
.gsm-modal-dialog { position: relative; z-index: 1000000; background: #ffffff; border-radius: 12px; max-width: 520px; width: 100%; max-height: calc(100vh - 30px); overflow-y: auto; box-shadow: 0 25px 60px -15px rgba(0, 0, 0, 0.4); animation: gsmModalSlideUp 0.35s cubic-bezier(0.16, 1, 0.3, 1) forwards; }
@keyframes gsmModalSlideUp { from { opacity: 0; transform: translateY(28px) scale(0.96); } to { opacity: 1; transform: translateY(0) scale(1); } }
.gsm-modal-close { position: absolute; top: 12px; right: 15px; background: transparent; border: none; font-size: 28px; line-height: 1; color: #64748b; cursor: pointer; padding: 5px; transition: color 0.2s; z-index: 10; }
.gsm-modal-close:hover { color: #0f172a; }
.gsm-modal-body { padding: 32px 30px 28px 30px; }
.gsm-badge { display: inline-block; background: #eef4f8; color: #0b2545; font-size: 11.5px; font-weight: 700; text-transform: uppercase; letter-spacing: 0.8px; padding: 4px 10px; border-radius: 4px; margin-bottom: 10px; }
.gsm-modal-title { color: #0b2545; font-size: 22px; font-weight: 700; margin: 0 0 8px 0; line-height: 1.3; }
.gsm-modal-subtitle { color: #475569; font-size: 13.5px; margin: 0 0 16px 0; line-height: 1.5; }
.gsm-modal-perks { list-style: none; padding: 10px 14px; margin: 0 0 20px 0; background: #f8fafc; border-radius: 6px; border-left: 3px solid #0056b3; }
.gsm-modal-perks li { font-size: 12.5px; color: #334155; margin-bottom: 6px; line-height: 1.4; display: flex; align-items: flex-start; gap: 8px; }
.gsm-modal-perks li:last-child { margin-bottom: 0; }
.gsm-modal-perks li i { color: #10b981; font-size: 14px; margin-top: 2px; }
.gsm-form-group { margin-bottom: 14px; text-align: left; }
.gsm-form-group label { display: block; font-size: 12.5px; font-weight: 600; color: #1e293b; margin-bottom: 5px; }
.gsm-form-group label i { color: #0056b3; margin-right: 4px; }
.gsm-form-control { width: 100%; box-sizing: border-box; padding: 10px 13px; font-size: 14px; border: 1px solid #cbd5e1; border-radius: 6px; color: #1e293b; transition: border-color 0.2s, box-shadow 0.2s; }
.gsm-form-control:focus { outline: none; border-color: #0056b3; box-shadow: 0 0 0 3px rgba(0, 86, 179, 0.15); }
.gsm-submit-btn { width: 100%; background: linear-gradient(135deg, #0056b3 0%, #003d80 100%); color: #ffffff; font-size: 15px; font-weight: 700; padding: 12px 18px; border: none; border-radius: 6px; cursor: pointer; box-shadow: 0 4px 12px rgba(0, 86, 179, 0.3); transition: transform 0.15s, box-shadow 0.15s, background 0.2s; margin-top: 6px; }
.gsm-submit-btn:hover { background: linear-gradient(135deg, #0066cc 0%, #004d99 100%); box-shadow: 0 6px 16px rgba(0, 86, 179, 0.4); color: #ffffff; }
.gsm-submit-btn:active { transform: scale(0.985); }
.gsm-privacy-text { font-size: 11.5px; color: #64748b; text-align: center; margin: 10px 0 0 0; }
.gsm-privacy-text i { color: #10b981; }
.gsm-form-alert { background: #fef2f2; border: 1px solid #fecaca; color: #b91c1c; padding: 8px 12px; border-radius: 6px; font-size: 13px; margin-bottom: 12px; text-align: left; }
.gsm-success-icon { width: 60px; height: 60px; background: #ecfdf5; color: #10b981; border-radius: 50%; display: inline-flex; align-items: center; justify-content: center; font-size: 28px; margin-bottom: 15px; }
.blog-inner-blog .gsm-equation { text-align: center; font-size: 1.1em; background: #f8f9fa; padding: 12px; border-radius: 4px; margin: 18px 0; overflow-x: auto; }
</style>

<script>
// ==========================================
// Lead Magnet Popup Controller (15s Timer)
// ==========================================
(function() {
  var POPUP_DELAY_MS = 15000; // 15 seconds
  var STORAGE_KEY = 'gsm_lead_magnet_dismissed';
  var FORM_ACTION = 'https://app.formester.com/forms/4YfTiyKIi/submissions';

  // sessionStorage can throw in private modes or when site data is blocked
  function wasDismissed() {
    try { return !!window.sessionStorage.getItem(STORAGE_KEY); } catch (e) { return false; }
  }
  function markDismissed() {
    try { window.sessionStorage.setItem(STORAGE_KEY, 'true'); } catch (e) {}
  }
  function isOpen() {
    var modal = document.getElementById('gsmLeadMagnetModal');
    return !!modal && modal.style.display !== 'none';
  }

  function initLeadMagnetTimer() {
    // If the visitor already closed or converted in this session, do not auto-pop
    if (wasDismissed()) {
      return;
    }
    setTimeout(function() {
      // Check again in case it was opened manually earlier
      if (!wasDismissed() && !isOpen()) {
        openLeadMagnetModal();
      }
    }, POPUP_DELAY_MS);
  }

  window.openLeadMagnetModal = function() {
    var modal = document.getElementById('gsmLeadMagnetModal');
    if (modal) {
      modal.style.display = 'flex';
      document.body.style.overflow = 'hidden'; // prevent background scrolling
      var first = document.getElementById('gsmLeadName');
      if (first && document.getElementById('gsmLeadMagnetFormState').style.display !== 'none') {
        setTimeout(function() { first.focus(); }, 50);
      }
    }
  };

  window.closeLeadMagnetModal = function() {
    var modal = document.getElementById('gsmLeadMagnetModal');
    if (modal) {
      modal.style.display = 'none';
      document.body.style.overflow = '';
      markDismissed();
    }
  };

  // Close on ESC key (only when the modal is actually open)
  document.addEventListener('keydown', function(event) {
    if ((event.key === 'Escape' || event.keyCode === 27) && isOpen()) {
      closeLeadMagnetModal();
    }
  });

  function showSuccess() {
    markDismissed();
    document.getElementById('gsmLeadMagnetFormState').style.display = 'none';
    document.getElementById('gsmLeadMagnetSuccessState').style.display = 'block';
  }

  // Handle Form Submission
  window.handleLeadMagnetSubmit = function(e) {
    e.preventDefault();

    var nameInput = document.getElementById('gsmLeadName');
    var phoneInput = document.getElementById('gsmLeadPhone');
    var emailInput = document.getElementById('gsmLeadEmail');
    var errorBox = document.getElementById('gsmFormError');
    var submitBtn = document.getElementById('gsmLeadSubmitBtn');
    var btnText = submitBtn.querySelector('.gsm-btn-text');
    var btnLoader = submitBtn.querySelector('.gsm-btn-loader');

    var nameVal = (nameInput.value || '').trim();
    var phoneVal = (phoneInput.value || '').trim();
    var emailVal = (emailInput.value || '').trim();

    errorBox.style.display = 'none';
    errorBox.textContent = '';

    if (!nameVal || !phoneVal || !emailVal) {
      errorBox.textContent = 'Please fill out all required fields.';
      errorBox.style.display = 'block';
      return;
    }

    var emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
    if (!emailRegex.test(emailVal)) {
      errorBox.textContent = 'Please enter a valid email address.';
      errorBox.style.display = 'block';
      return;
    }

    if (phoneVal.replace(/\D/g, '').length < 8) {
      errorBox.textContent = 'Please enter a valid phone number.';
      errorBox.style.display = 'block';
      return;
    }

    // Button loading state
    submitBtn.disabled = true;
    btnText.style.display = 'none';
    btnLoader.style.display = 'inline-block';

    var formEl = document.getElementById('gsmLeadMagnetForm');
    var formData = new FormData(formEl);

    // no-cors: Formester does not return CORS headers, so a normal fetch would reject
    // after the submission was already recorded and trigger a duplicate native submit.
    fetch(FORM_ACTION, {
      method: 'POST',
      mode: 'no-cors',
      body: formData
    })
    .then(function() {
      submitBtn.disabled = false;
      btnText.style.display = 'inline-block';
      btnLoader.style.display = 'none';
      showSuccess();
    })
    .catch(function() {
      // Network failure before the request left the browser: fall back to a native POST
      formEl.submit();
    });
  };

  // Initialize on load
  if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', initLeadMagnetTimer);
  } else {
    initLeadMagnetTimer();
  }
})();
</script>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
