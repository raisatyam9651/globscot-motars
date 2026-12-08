<?php
$current_page     = 'solar-pump-motor-ac-or-dc-bldc';
$canonical_path   = 'blog/solar-pump-motor-ac-or-dc-bldc/';
$page_title       = 'Solar Pump Motor AC or DC? BLDC vs Induction | Globe Scott Motors';
$meta_description = 'Solar pump motor AC or DC? Compare BLDC and induction motors on MNRE water-output benchmarks, low-light starting and array sizing, with a worked example.';
$og_image         = 'https://www.globescott.net/wp-content/uploads/2026/12/solar-pump-motor-ac-or-dc-bldc.jpg';
$body_class       = 'post-template-default single single-post postid-2460 single-format-standard wpb-js-composer js-comp-ver-6.1 vc_responsive';

$extra_head_content = <<<'GSMJSONLD'
<script type="application/ld+json">
{
  "@context": "https://schema.org",
  "@graph": [
    {
      "@type": "BlogPosting",
      "@id": "https://www.globescott.net/blog/solar-pump-motor-ac-or-dc-bldc/#article",
      "isPartOf": {
        "@id": "https://www.globescott.net/blog/solar-pump-motor-ac-or-dc-bldc/"
      },
      "mainEntityOfPage": {
        "@id": "https://www.globescott.net/blog/solar-pump-motor-ac-or-dc-bldc/"
      },
      "headline": "Solar Pump Motor: AC or DC? BLDC vs Induction for Solar Water Pumps",
      "name": "Solar Pump Motor: AC or DC? BLDC vs Induction for Solar Water Pumps",
      "description": "Solar pump motor AC or DC? Compare BLDC and induction motors on MNRE water-output benchmarks, low-light starting and array sizing, with a worked example.",
      "url": "https://www.globescott.net/blog/solar-pump-motor-ac-or-dc-bldc/",
      "datePublished": "2026-12-08",
      "dateModified": "2026-12-08",
      "inLanguage": "en-IN",
      "articleSection": "Applications, BLDC Motors, Solar Pumps",
      "keywords": "solar pump motor ac or dc, bldc motor solar pump, solar pump dc motor, solar water pump bldc motor, solar pump motor type, solar pump controller mppt, pm kusum pump motor",
      "wordCount": 2800,
      "image": {
        "@id": "https://www.globescott.net/blog/solar-pump-motor-ac-or-dc-bldc/#primaryimage"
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
      "@id": "https://www.globescott.net/blog/solar-pump-motor-ac-or-dc-bldc/#primaryimage",
      "url": "https://www.globescott.net/wp-content/uploads/2026/12/solar-pump-motor-ac-or-dc-bldc.jpg",
      "contentUrl": "https://www.globescott.net/wp-content/uploads/2026/12/solar-pump-motor-ac-or-dc-bldc.jpg",
      "width": 1200,
      "height": 675,
      "caption": "Choosing between a brushless DC motor and an AC induction motor for a solar water pump driven by a PV array and MPPT controller."
    },
    {
      "@type": "BreadcrumbList",
      "@id": "https://www.globescott.net/blog/solar-pump-motor-ac-or-dc-bldc/#breadcrumb",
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
          "name": "Solar Pump Motor: AC or DC",
          "item": "https://www.globescott.net/blog/solar-pump-motor-ac-or-dc-bldc/"
        }
      ]
    },
    {
      "@type": "FAQPage",
      "@id": "https://www.globescott.net/blog/solar-pump-motor-ac-or-dc-bldc/#faq",
      "mainEntity": [
        {
          "@type": "Question",
          "name": "Is a solar pump motor AC or DC?",
          "acceptedAnswer": {
            "@type": "Answer",
            "text": "Both are used. The PV array always produces DC; the controller either converts it to variable-frequency AC for an induction motor or electronically commutates a brushless DC motor (BLDC or PMSM). India's MNRE specification permits AC induction and DC (PMSM, BLDC, SRM) motors from 1 HP to 25 HP. For new designs, brushless DC is usually preferred because it lifts more water from the same array."
          }
        },
        {
          "@type": "Question",
          "name": "Which is better for a solar water pump, a BLDC or an induction motor?",
          "acceptedAnswer": {
            "@type": "Answer",
            "text": "On water per watt-peak, BLDC and PMSM motors are better: MNRE's minimum output benchmarks for DC pump sets are roughly 7–17 % higher than for AC sets at the same head, and BARC quotes about 20 % more water for its 5 HP BLDC design. Induction motors win on local repairability, because any rewinding shop can service them and the controller is a standard solar VFD."
          }
        },
        {
          "@type": "Question",
          "name": "What does the MPPT controller do in a solar pump?",
          "acceptedAnswer": {
            "@type": "Answer",
            "text": "The maximum power point tracker keeps adjusting the load on the PV array so that it operates at the voltage where it produces the most power as irradiance and temperature change. Under the MNRE specification the controller must also protect the pump against dry running, open circuit, output short circuit, under-voltage and reverse polarity, and sit in an IP65 enclosure."
          }
        },
        {
          "@type": "Question",
          "name": "How many solar panels do I need for a 5 HP solar pump?",
          "acceptedAnswer": {
            "@type": "Answer",
            "text": "MNRE's indicative tables pair a 5 HP pump set with a 4,800 Wp array for both surface and submersible models. At 30 m head a DC set on that array must deliver at least 38 litres per watt-peak per day, or 182,400 litres, on the reference day of 7.15 kWh/m². Size from your daily volume and head first, then round up to the standard model."
          }
        },
        {
          "@type": "Question",
          "name": "Which motor type is allowed under PM-KUSUM?",
          "acceptedAnswer": {
            "@type": "Answer",
            "text": "The MNRE technical specification for solar water pumping allows AC induction motors and DC motors of the PMSM, BLDC or SRM type, in surface or submersible pump sets from 1 HP to 25 HP. PM-KUSUM subsidy has applied to pumps up to 15 HP. Requirements and deadlines change, so check the current MNRE specification and your state agency's tender before designing to it."
          }
        },
        {
          "@type": "Question",
          "name": "Why does my solar pump run but deliver no water in the morning?",
          "acceptedAnswer": {
            "@type": "Answer",
            "text": "A centrifugal pump's head rises with the square of its speed, so it delivers nothing until it spins fast enough to beat the static lift. With 25 m of static head and a 45 m shut-off head, that threshold is about 75 % of rated speed and roughly 41 % of rated power. Weak morning sun, a dusty array or a pump with too little head margin keeps it below that point."
          }
        }
      ]
    },
    {
      "@type": "WebPage",
      "@id": "https://www.globescott.net/blog/solar-pump-motor-ac-or-dc-bldc/",
      "url": "https://www.globescott.net/blog/solar-pump-motor-ac-or-dc-bldc/",
      "name": "Solar Pump Motor AC or DC? BLDC vs Induction | Globe Scott Motors",
      "description": "Solar pump motor AC or DC? Compare BLDC and induction motors on MNRE water-output benchmarks, low-light starting and array sizing, with a worked example.",
      "inLanguage": "en-IN",
      "isPartOf": {
        "@id": "https://www.globescott.net/#website"
      },
      "breadcrumb": {
        "@id": "https://www.globescott.net/blog/solar-pump-motor-ac-or-dc-bldc/#breadcrumb"
      },
      "primaryImageOfPage": {
        "@id": "https://www.globescott.net/blog/solar-pump-motor-ac-or-dc-bldc/#primaryimage"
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
<h1>Solar Pump Motor: AC or DC? BLDC vs Induction for Solar Water Pumps</h1>
<nav aria-label="breadcrumb">
<ol class="breadcrumb justify-content-center"><li class="breadcrumb-item"><a class="home" href="/">Home</a></li><li class="breadcrumb-item"><a href="/blog/">Blog</a></li><li class="breadcrumb-item active" aria-current="page">Solar Pump Motor: AC or DC</li></ol> </nav>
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
<article class="post-2460 post type-post status-publish format-standard has-post-thumbnail hentry category-applications category-bldc-motors category-solar-pumps tag-solar-pump-motor tag-bldc-motors tag-solar-water-pump tag-mppt-controller tag-pm-kusum tag-globe-scott-motors" id="post-2460">

<img alt="Solar pump motor AC or DC comparison: BLDC motor and AC induction motor for a solar water pump fed by a PV array" class="img-fluid full-thumb-img" src="/wp-content/uploads/2026/12/solar-pump-motor-ac-or-dc-bldc.jpg" width="1200" height="675" loading="eager" fetchpriority="high"/>

<div class="blog-meta-info mb-15">
<ul>
<li><i class="fa fa-user-o"></i>GLOBE SCOTT MOTORS</li>
<li><i aria-hidden="true" class="fa fa-area-chart"></i>Applications, BLDC Motors, Solar Pumps</li>
<li><i class="fa fa-comment-o"></i>0 Comments</li>
</ul>
</div>

<div class="blog-inner-blog">

<p>Pump manufacturers and EPC integrators ask the same question at the start of every solar project: <strong>solar pump motor AC or DC</strong>? For new designs the practical answer is DC, meaning a brushless permanent-magnet motor (BLDC or PMSM) driven by an MPPT controller. It lifts more water from the same array, keeps its efficiency at part load and suits sealed submersible construction. AC induction motors with a solar VFD remain a valid option that costs less to repair locally, and India's MNRE specification permits both.</p>

<p>This guide compares the two on MNRE's water-output benchmarks, weak-sun behaviour, submersible construction and array sizing, then gives a worked example and the specification to send to a supplier such as our <a href="/products-bldc-motors/">BLDC motor</a> team.</p>

<div class="alert alert-info gsm-quick-summary" style="background-color: #f0f7fd; border-left: 4px solid #0056b3; padding: 15px; margin: 25px 0;">
<strong>Quick Summary:</strong> On the same PV array a brushless DC (BLDC or PMSM) pump set is expected to lift more water than an AC induction set. MNRE's specification sets minimum daily outputs 7&ndash;17 % higher for DC sets across heads of 10&ndash;100 m, and BARC quotes about 20 % more water for its 5 HP BLDC pump. DC also suits sealed submersibles. AC induction with a solar VFD is cheaper to repair in the field. Size the system from daily volume and head, then check the array against MNRE's litres-per-watt-peak benchmark.
</div>

<h2>How a Solar Water Pump System Works</h2>

<p>Most farm solar pumps have no battery; the water tank or the field is the energy store. The PV array, rated in watts peak (Wp), feeds a controller whose MPPT holds the array at its maximum power point and converts the DC into what the motor needs: variable-frequency AC for an induction motor, or electronically commutated current for a BLDC or PMSM motor. The motor drives a centrifugal surface pump or a multistage submersible, whose speed&ndash;head curve decides when water starts to flow. Because sunlight changes minute by minute, the motor spends most of the day at part load, and that fact explains most of the AC versus DC comparison.</p>

<hr/>

<h2>Solar Pump Motor Types: AC Induction vs DC BLDC and PMSM</h2>

<p>The <a href="https://www.seci.co.in/Upload/Tender/SECI000093-4049247-Annexure-A(Technical-Specifications).pdf" target="_blank" rel="noopener">MNRE technical specification for SPV water pumping systems</a> (the version issued with a SECI tender) allows two motor families for 1&ndash;25 HP pump sets: AC induction motors, and DC motors of the PMSM, BLDC or SRM type.</p>

<h3>AC Induction Motor With a Solar VFD</h3>
<p>The familiar three-phase pump motor, driven by what is essentially a VFD with MPPT. It is robust, any rewinding shop can repair it, and pump makers can reuse existing hydraulic ends. Its losses work against it on solar power: slip induces rotor current, the stator draws magnetising current at any load, and both matter more as power falls. MNRE also limits harmonic distortion at the motor terminals to under 3 %, which may need an output filter.</p>

<h3>DC Brushless Motor (BLDC or PMSM)</h3>
<p>A permanent-magnet rotor needs no magnetising current and has no rotor copper loss. The controller switches the stator phases in step with rotor position (six-step for a BLDC, sinusoidal for a PMSM), giving high efficiency over a wide speed range. The trade-offs are a matched controller, magnet cost and OEM-level repair; see our guide to <a href="/blog/bldc-vs-induction-motor-efficiency-cost/">BLDC vs induction motor efficiency and cost</a>.</p>

<h3>Where Brushed PMDC Motors Fit</h3>
<p>Brushed motors are not on the MNRE list for scheme pumps, but they suit small, low-voltage surface pumps where brushes are easy to replace, as our article on <a href="/blog/pmdc-motors-for-pumps-benefits-applications-selection-guide/">PMDC motors for pumps</a> explains.</p>

<hr/>

<h2>Efficiency and Water Output on the Same Solar Array</h2>

<p><a href="https://barc.gov.in/technologies/bldc/index.html" target="_blank" rel="noopener">Bhabha Atomic Research Centre (BARC)</a>, which offers its 5 HP (3.7 kW) BLDC solar pump technology for transfer, quotes a motor efficiency of about 92 % and about 20 % more water than an AC pump for the same solar panel capacity. That is the developer's figure for its own design, not an independent field test.</p>

<p>MNRE builds a smaller, consistent gap into the minimum outputs it requires, in litres per watt-peak of array per day on a reference day of 7.15 kWh/m², with the array re-aimed three times a day:</p>

<div class="table-responsive">
<table class="table table-bordered table-striped" style="margin: 20px 0;">
<thead>
<tr style="background-color: #212529; color: #fff;">
<th>Total Dynamic Head</th><th>DC Motor Pump Set (L/Wp/day)</th><th>AC Induction Pump Set (L/Wp/day)</th><th>DC Requirement Higher By</th>
</tr>
</thead>
<tbody>
<tr><td><strong>10 m</strong></td><td>110</td><td>99</td><td>11.1 %</td></tr>
<tr><td><strong>20 m</strong></td><td>55</td><td>49</td><td>12.2 %</td></tr>
<tr><td><strong>30 m</strong></td><td>38</td><td>35</td><td>8.6 %</td></tr>
<tr><td><strong>50 m</strong></td><td>23</td><td>21</td><td>9.5 %</td></tr>
<tr><td><strong>70 m</strong></td><td>15</td><td>14</td><td>7.1 %</td></tr>
<tr><td><strong>100 m</strong></td><td>10.5</td><td>9</td><td>16.7 %</td></tr>
</tbody>
</table>
</div>

<p>These are minimums a qualifying system must beat, not typical results, and the gap comes from the whole chain: a poor pump hydraulic can erase the motor's advantage. For scale, 110 L/Wp at 10 m means a 900 Wp array lifting 99,000 litres, an array-to-water efficiency of about 42 %.</p>

<hr/>

<h2>Low-Light Starting and Part-Load Behaviour</h2>

<p>The most common field complaint, "the pump runs but no water comes", is usually hydraulic rather than electrical. A centrifugal pump's shut-off head scales with the square of speed:</p>

<div class="gsm-equation">\[ H_0(N) = H_{0,r} \left( \frac{N}{N_r} \right)^2 \quad \Rightarrow \quad \frac{N_{min}}{N_r} = \sqrt{\frac{H_{static}}{H_{0,r}}} \]</div>

<p>Water flows only once \( H_0(N) \) exceeds the static lift. With 25 m of static head and a pump whose rated shut-off head is 45 m, the threshold is \( \sqrt{25/45} \approx 0.75 \), or 75 % of rated speed. Because pump power rises roughly with the cube of speed, that needs about \( 0.75^3 \approx 0.41 \), or 41 % of rated power, before the first litre arrives.</p>

<p>Both motor types face this threshold. Around it, a permanent-magnet motor keeps most of its efficiency at 40&ndash;60 % load, while an induction motor's magnetising and slip losses take a bigger share of a hazy morning's energy. Start-up differs too: a sensorless BLDC must align and ramp its rotor before back-EMF can be read, so controller tuning matters (see <a href="/blog/hall-sensor-vs-sensorless-bldc-motor/">hall sensor vs sensorless BLDC control</a>). Under passing cloud, MPPT speed matters more than motor type.</p>

<div style="background: #fff3cd; border: 1px solid #ffeeba; padding: 15px; border-radius: 6px; margin: 20px 0;">
<strong>Field Rule of Thumb:</strong><br/>
Before blaming the motor for poor morning output, compare the pump's shut-off head with the static lift. MNRE's benchmarks pair each duty head with a higher shut-off head, from 1.2 times at 10 m to 1.5 times at 30 m. The bigger that margin, the earlier in the day water starts to flow.
</div>

<hr/>

<h2>Submersible vs Surface: Why Submersible Solar Pumps Are Brushless</h2>

<p><strong>Surface (monoblock) pumps</strong> are easy to service but limited by suction lift (MNRE's surface benchmarks assume 7 m), so they suit open wells, canals, ponds and farm tanks.</p>

<p><strong>Submersible pumps</strong> sit below the water in a borewell, so the motor is sealed and usually water- or oil-filled. MNRE requires stainless steel of grade 304 or higher for wetted parts, and prefers grade 316 for coastal or saline bores. Brushes cannot be inspected or replaced down a borewell, which leaves BLDC, PMSM, SRM or induction designs. Long drop cables make hall-sensor wiring awkward, so most submersible DC controllers run sensorless, and because the motor is cooled by the water flowing past it, low-flow bores may need a flow shroud.</p>

<!-- In-Content Lead Magnet Callout Card -->
<div class="gsm-lead-magnet-callout" style="background: linear-gradient(135deg, #0b2545 0%, #134074 100%); color: #ffffff; border-radius: 10px; padding: 25px 30px; margin: 35px 0; box-shadow: 0 10px 25px rgba(11, 37, 69, 0.15); display: flex; flex-wrap: wrap; align-items: center; justify-content: space-between; gap: 20px;">
<div style="flex: 1 1 320px;">
<span style="display: inline-block; background: #eef4f8; color: #0b2545; font-size: 12px; font-weight: 700; text-transform: uppercase; letter-spacing: 0.8px; padding: 4px 10px; border-radius: 4px; margin-bottom: 10px;">&#9889; Free Engineering Resource</span>
<h3 style="color: #ffffff; margin: 0 0 8px 0; font-size: 22px; font-weight: 700;">Download the Solar Pump Motor Sizing Sheet</h3>
<p style="color: #d0e1fd; font-size: 14.5px; margin: 0; line-height: 1.5;">A printable worksheet that takes you from daily water volume and head to hydraulic energy, motor rating and PV array size, with MNRE's DC and AC water-output benchmarks and an OEM motor checklist.</p>
</div>
<div style="flex: 0 0 auto;">
<button type="button" onclick="openLeadMagnetModal()" class="btn" style="background: #ffaa00; color: #111; font-weight: 700; font-size: 15px; padding: 12px 24px; border-radius: 6px; border: none; cursor: pointer; display: inline-flex; align-items: center; gap: 8px; box-shadow: 0 4px 14px rgba(255, 170, 0, 0.35); transition: transform 0.2s, background 0.2s;">
<i class="fa fa-file-pdf-o" style="font-size: 17px;"></i> Download Free PDF
</button>
</div>
</div>

<hr/>

<h2>Worked Example: Sizing a Solar Pump Motor and PV Array</h2>

<p>A farm needs 150 m³ of water a day from a borewell. Static water level plus drawdown is 25 m and pipe friction adds 5 m, giving a total dynamic head of 30 m. Assumptions, stated so you can change them:</p>
<ul>
<li>Reference day of 7.15 kWh/m² on a tracked array, as in the MNRE benchmarks.</li>
<li>Array derate of 0.80 for cell heating at 45 &deg;C ambient, dust and wiring losses.</li>
<li>Controller efficiency 96 % and pump hydraulic efficiency 55 %.</li>
<li>Motor efficiency 90 % for the BLDC and 80 % for the induction motor at the typical daytime operating point.</li>
</ul>

<p><strong>Step 1: daily hydraulic energy.</strong></p>
<div class="gsm-equation">\[ E_h = \rho g H V = 1000 \times 9.81 \times 30 \times 150 \approx 44.1\,\mathrm{MJ} \approx 12.26\,\mathrm{kWh/day} \]</div>

<p><strong>Step 2: wire-to-water efficiency and array energy.</strong></p>
<div class="gsm-equation">\[ \eta_{ww} = \eta_{ctrl} \, \eta_{motor} \, \eta_{pump}, \qquad E_{PV} = \frac{E_h}{\eta_{ww}} \]</div>
<p>For the BLDC set \( \eta_{ww} = 0.96 \times 0.90 \times 0.55 = 0.475 \), so the array must supply 25.8 kWh a day. For the induction set \( \eta_{ww} = 0.422 \) and the requirement rises to 29.0 kWh.</p>

<p><strong>Step 3: array size.</strong> Each kWp yields \( 7.15 \times 0.80 = 5.72 \) kWh a day, so the BLDC set needs 4.51 kWp and the induction set 5.08 kWp.</p>

<p><strong>Step 4: motor rating.</strong> At noon a 4.8 kWp tracked array at 85 % of rating sends about \( 4.8 \times 0.85 \times 0.96 \approx 3.9 \) kW to the motor, about 3.5 kW at the BLDC shaft: the 5 HP class, which MNRE equates to 3,750 W.</p>

<p><strong>Step 5: check against MNRE.</strong> At 30 m a DC set must deliver 38 L/Wp, so 150,000 litres needs at least 3,947 Wp (AC at 35 L/Wp: 4,286 Wp). The 3 HP DC submersible model with 3,000 Wp need only lift 114,000 litres, too little; the 5 HP model with 4,800 Wp must lift 182,400 litres (DC) or 168,000 litres (AC), which covers the need.</p>

<div class="table-responsive">
<table class="table table-bordered table-hover" style="margin: 25px 0;">
<thead style="background-color: #0056b3; color: white;">
<tr><th>Parameter (150 m³/day at 30 m)</th><th>BLDC / PMSM Pump Set</th><th>AC Induction + Solar VFD</th></tr>
</thead>
<tbody>
<tr><td><strong>Assumed motor efficiency</strong></td><td>90 %</td><td>80 %</td></tr>
<tr><td><strong>Wire-to-water efficiency</strong></td><td>47.5 %</td><td>42.2 %</td></tr>
<tr><td><strong>Array energy needed</strong></td><td>25.8 kWh/day</td><td>29.0 kWh/day</td></tr>
<tr><td><strong>Array size, our derated method</strong></td><td>4.51 kWp</td><td>5.08 kWp</td></tr>
<tr><td><strong>Minimum array from MNRE L/Wp benchmark</strong></td><td>3,947 Wp</td><td>4,286 Wp</td></tr>
<tr><td><strong>Standard 5 HP / 4,800 Wp model, MNRE minimum output</strong></td><td>182,400 L/day</td><td>168,000 L/day</td></tr>
</tbody>
</table>
</div>

<p>Under these assumptions the brushless set needs 12.5 % less array for the same water (the ratio 0.90/0.80), between MNRE's built-in gap at 30 m and BARC's 20 % claim. Our 0.80 derate for summer heat and dust gives a larger array than the MNRE benchmark; the standard 4.8 kWp model covers both. If you already have head, flow and array targets for a pump range, send them through our <a href="/contact-us/">engineering enquiry page</a> and we will propose a matching winding and voltage.</p>

<hr/>

<h2>PM-KUSUM and the MNRE Specification: What Pump Makers Must Meet</h2>

<p>PM-KUSUM, launched in 2019, funds standalone solar pumps (Component B) and the solarisation of grid-connected pumps (Component C). According to a <a href="https://static.pib.gov.in/WriteReadData/specificdocs/documents/2025/dec/doc2025126720001.pdf" target="_blank" rel="noopener">PIB backgrounder of December 2025</a>, more than 9 lakh standalone pumps had been installed under Component B by October 2025, while Component C had solarised 10,535 individual pumps and covered 9,74,458 pumps through feeder-level solarisation. The same document said the scheme had been extended to 31 March 2026, with subsidy for pumps up to 15 HP and central financial assistance of 30&ndash;50 %.</p>

<p>In March 2026, <a href="https://renewablewatch.in/2026/03/31/mnre-extends-timelines-for-projects-under-pm-kusum-scheme/" target="_blank" rel="noopener">Renewable Watch reported</a> that MNRE had set commissioning deadlines of 30 September 2026 for Component B and individual pump solarisation, and 31 March 2027 for Component A and feeder-level solarisation, for projects whose agreements were issued by 31 December 2025. Scheme terms move, so confirm the current phase on the MNRE portal and in your state agency's tender before quoting subsidy-linked prices.</p>

<p>For motor and controller designers, the MNRE specification we reviewed sets these requirements:</p>
<ul>
<li><strong>Controller:</strong> MPPT that tracks power rather than voltage; IP65 enclosure; protection against dry running, open circuit, output short circuit, under-voltage and reverse polarity; GSM/GPRS remote monitoring.</li>
<li><strong>Dry-run test:</strong> shutdown within one minute, or the manufacturer's stated time, once water falls below the pump inlet.</li>
<li><strong>Universal solar pump controllers:</strong> static MPPT efficiency of at least 98 % from 10 % to 100 % of rated array power.</li>
<li><strong>Origin and guarantee:</strong> indigenously manufactured modules, motor-pump set and controller; at least 60 months' guarantee from commissioning.</li>
</ul>

<hr/>

<h2>Reliability in Indian Fields: Heat, Dust, Voltage and Lightning</h2>

<ul>
<li><strong>Heat:</strong> 45&ndash;50 &deg;C ambient plus sun on the enclosure pushes electronics and surface motors to their limits. Specify insulation class and maximum winding temperature at full load in that ambient.</li>
<li><strong>Magnets:</strong> rare-earth magnets lose flux as they heat and can demagnetise if high current coincides with over-temperature. Ask for the magnet grade and demagnetisation current at maximum temperature.</li>
<li><strong>Dust and monsoon:</strong> see our <a href="/blog/motor-ip-rating-chart-ip54-ip55-ip65-ip67/">motor IP rating chart</a> for what IP55, IP65 and IP67 actually test.</li>
<li><strong>Array voltage and lightning:</strong> open-circuit voltage peaks on cool, bright mornings, and an array in an open field attracts surges; MNRE calls for earthing and DC-side surge protective devices.</li>
</ul>

<div style="background: #e8f4f8; border: 1px solid #bee5eb; padding: 15px; border-radius: 6px; margin: 20px 0;">
<strong>Design Guidance:</strong><br/>
Ask motor suppliers for efficiency at 30 %, 50 % and 100 % of rated power, not just at the rated point. A solar pump earns most of its water at part load, and that is where brushless and induction designs separate.
</div>

<hr/>

<h2>Solar Pump Motor Specification Checklist for OEMs</h2>

<ul>
<li>Pump type, duty head, shut-off head and flow; shaft power and speed at the duty point and the speed range in use.</li>
<li>Array string voltage range, including the cold-morning open-circuit maximum.</li>
<li>Motor type (BLDC or PMSM), feedback (hall or sensorless) and efficiency at 30 %, 50 % and 100 % load.</li>
<li>Ambient temperature, insulation class, IP rating, shaft seal and wetted materials.</li>
<li>Surge and hi-pot test levels, and the guarantee period your tender requires.</li>
</ul>

<p>Our <a href="/products-bldc-motors/">G-BLDC 86/110 series</a> runs on 48&ndash;96 V or 310 V DC, covers 500&ndash;3,500 W at 1,500 or 3,000 rpm rated (custom windings up to 5,000 rpm), and comes in IP55, IP65 or IP67 cast-aluminium housings with Class H winding wire. Solar pumping with MPPT brushless controller cards is a listed application, alongside those on our <a href="/applications/">applications page</a>. At 3.5 kW it reaches about 4.7 HP, so it suits surface and monoblock pumps up to that size; higher ratings or water-filled submersible construction are custom developments.</p>

<hr/>

<h2>Frequently Asked Questions (FAQ)</h2>

<h3>Q1. Is a solar pump motor AC or DC?</h3>
<p>Both are used. The PV array always produces DC; the controller either converts it to variable-frequency AC for an induction motor or electronically commutates a brushless DC motor (BLDC or PMSM). India's MNRE specification permits AC induction and DC (PMSM, BLDC, SRM) motors from 1 HP to 25 HP. For new designs, <strong>brushless DC</strong> is usually preferred because it lifts more water from the same array.</p>

<h3>Q2. Which is better for a solar water pump, a BLDC or an induction motor?</h3>
<p>On water per watt-peak, BLDC and PMSM motors are better: MNRE's minimum output benchmarks for DC pump sets are roughly 7–17 % higher than for AC sets at the same head, and BARC quotes about 20 % more water for its 5 HP BLDC design. Induction motors win on local repairability, because any rewinding shop can service them and the controller is a standard solar VFD.</p>

<h3>Q3. What does the MPPT controller do in a solar pump?</h3>
<p>The <strong>maximum power point tracker</strong> keeps adjusting the load on the PV array so that it operates at the voltage where it produces the most power as irradiance and temperature change. Under the MNRE specification the controller must also protect the pump against dry running, open circuit, output short circuit, under-voltage and reverse polarity, and sit in an IP65 enclosure.</p>

<h3>Q4. How many solar panels do I need for a 5 HP solar pump?</h3>
<p>MNRE's indicative tables pair a 5 HP pump set with a <strong>4,800 Wp array</strong> for both surface and submersible models. At 30 m head a DC set on that array must deliver at least 38 litres per watt-peak per day, or 182,400 litres, on the reference day of 7.15 kWh/m². Size from your daily volume and head first, then round up to the standard model.</p>

<h3>Q5. Which motor type is allowed under PM-KUSUM?</h3>
<p>The MNRE technical specification for solar water pumping allows AC induction motors and DC motors of the PMSM, BLDC or SRM type, in surface or submersible pump sets from 1 HP to 25 HP. PM-KUSUM subsidy has applied to pumps up to 15 HP. Requirements and deadlines change, so check the current MNRE specification and your state agency's tender before designing to it.</p>

<h3>Q6. Why does my solar pump run but deliver no water in the morning?</h3>
<p>A centrifugal pump's head rises with the square of its speed, so it delivers nothing until it spins fast enough to beat the static lift. With 25 m of static head and a 45 m shut-off head, that threshold is about 75 % of rated speed and roughly <strong>41 % of rated power</strong>. Weak morning sun, a dusty array or a pump with too little head margin keeps it below that point.</p>

<hr/>

<h2>Conclusion: Choosing the Right Solar Pump Motor</h2>

<p>For a new solar pump range, a brushless DC motor is the stronger choice: MNRE expects more water per watt-peak from DC sets, and the efficiency advantage is largest at the part loads where solar pumps spend their day. Induction plus a solar VFD still makes sense where local repairability outweighs a 10&ndash;15 % larger array. Whichever you choose, size from water volume and head, check the shut-off head margin, and verify the result against the current MNRE benchmark.</p>

<div class="wp-block-columns are-vertically-aligned-center mr-top" style="background: #f8f9fa; border: 1px solid #dee2e6; border-radius: 8px; padding: 25px; margin: 30px 0;">
<div class="wp-block-column is-vertically-aligned-center" style="flex-basis:66.66%">
<h3 class="has-text-align-center" style="margin-top: 0;"><strong>Need a Brushless Motor for a Solar Pump Range?</strong></h3>
<p style="margin-bottom: 0;">Send us the pump type (surface or submersible), duty head and flow, shut-off head, shaft power and speed, array voltage range, ambient temperature, enclosure and IP needs, controller arrangement and expected annual volumes. Globe Scott engineers will match a BLDC winding, voltage and housing from our G-BLDC range or propose a custom design.</p>
</div>
<div class="wp-block-column is-vertically-aligned-center text-center" style="flex-basis:33.33%">
<div class="wp-block-buttons">
<div class="wp-block-button is-style-outline cubutton"><a class="wp-block-button__link has-black-color has-white-background-color has-text-color has-background" href="/contact-us/" style="font-weight: 700; padding: 12px 24px; border: 2px solid #0056b3; background-color: #0056b3; color: white;">Consult Our Engineers</a></div>
</div>
</div>
</div>

<div class="tags-list">
<strong>Tags:</strong> Solar Pump Motor, BLDC Motors, Solar Water Pump, MPPT Controller, PM-KUSUM, Globe Scott Motors
</div>

</div>
</article>

<div class="post-navigation">
<div class="row no-gutters">
<div class="col-md-6">
<div class="post-previous">
<a class="single-post-nav" href="/blog/electric-wheelchair-motor-24v-geared-brake/">
<h4 class="post-title">Electric Wheelchair Motor: Choosing a 24V Geared DC Motor with Brake</h4>
<h3 class="post-nav-title icon-left"><i class="fa fa-long-arrow-left"></i> Previous Post</h3>
</a>
</div>
</div>
<div class="col-md-6">
<div class="post-next">
<a class="single-post-nav" href="/blog/agv-motor-selection-sizing-guide/">
<h4 class="post-title">AGV Motor Selection: How to Size Drive Motors for AGVs and AMRs</h4>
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
<li><a href="/blog/bldc-vs-induction-motor-efficiency-cost/">BLDC vs Induction Motor: Efficiency &amp; Cost</a></li>
<li><a href="/blog/hall-sensor-vs-sensorless-bldc-motor/">Hall Sensor vs Sensorless BLDC Motor</a></li>
<li><a href="/blog/pmdc-motors-for-pumps-benefits-applications-selection-guide/">PMDC Motors for Pumps: Selection Guide</a></li>
<li><a href="/blog/motor-ip-rating-chart-ip54-ip55-ip65-ip67/">Motor IP Rating Chart: IP54 to IP67</a></li>
<li><a href="/blog/india-electric-motor-market-statistics/">India Electric Motor Market Statistics</a></li>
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
          <span class="gsm-badge"><i class="fa fa-file-text-o"></i> Free Sizing Sheet</span>
          <h3 id="gsmModalTitle" class="gsm-modal-title">Solar Pump Motor Sizing Sheet</h3>
          <p class="gsm-modal-subtitle">Size the motor, controller and PV array for a solar water pump from daily volume and head, then check the result against MNRE benchmarks.</p>
        </div>

        <ul class="gsm-modal-perks">
          <li><i class="fa fa-check-circle"></i> <span><strong>Five-Step Sizing Method:</strong> Volume, head, hydraulic energy, wire-to-water efficiency and array kWp</span></li>
          <li><i class="fa fa-check-circle"></i> <span><strong>MNRE Benchmark Table:</strong> Minimum litres per Wp for DC and AC pump sets by head</span></li>
          <li><i class="fa fa-check-circle"></i> <span><strong>Motor Spec Checklist:</strong> Voltage range, part-load efficiency, IP, insulation and protections</span></li>
        </ul>

        <form id="gsmLeadMagnetForm" accept-charset="UTF-8" action="https://app.formester.com/forms/4YfTiyKIi/submissions" method="POST" onsubmit="handleLeadMagnetSubmit(event)" novalidate>
          <input type="hidden" name="source" value="Solar Pump Motor AC or DC Lead Magnet">
          <input type="hidden" name="lead_magnet" value="Solar Pump Motor Sizing Sheet">
          <input type="hidden" name="page_url" value="https://www.globescott.net/blog/solar-pump-motor-ac-or-dc-bldc/">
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
        <h3 class="gsm-modal-title" style="color: #0b2545;">Your Solar Pump Sizing Sheet is Ready!</h3>
        <p class="gsm-modal-subtitle" style="margin-bottom: 25px;">Thank you for registering. You can download the Solar Pump Motor Sizing Sheet immediately below.</p>

        <a id="gsmDownloadLink" href="/wp-content/uploads/2026/12/solar-pump-motor-sizing-sheet.pdf" class="gsm-submit-btn" style="text-decoration: none; display: inline-flex; justify-content: center; align-items: center; gap: 8px;" download>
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
