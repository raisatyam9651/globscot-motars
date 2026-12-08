<?php
$current_page     = 'dc-motor-electromagnetic-brake-sizing-wiring';
$canonical_path   = 'blog/dc-motor-electromagnetic-brake-sizing-wiring/';
$page_title       = 'Electromagnetic Brake for Motor Sizing Guide | Globe Scott Motors';
$meta_description = 'Size an electromagnetic brake for motor drives: spring-applied vs PM brakes, holding vs dynamic torque, a hoist worked example and safe wiring with suppression.';
$og_image         = 'https://www.globescott.net/wp-content/uploads/2026/12/dc-motor-electromagnetic-brake-sizing-wiring.jpg';
$body_class       = 'post-template-default single single-post postid-2469 single-format-standard wpb-js-composer js-comp-ver-6.1 vc_responsive';

$extra_head_content = <<<'GSMJSONLD'
<script type="application/ld+json">
{
  "@context": "https://schema.org",
  "@graph": [
    {
      "@type": "BlogPosting",
      "@id": "https://www.globescott.net/blog/dc-motor-electromagnetic-brake-sizing-wiring/#article",
      "isPartOf": {
        "@id": "https://www.globescott.net/blog/dc-motor-electromagnetic-brake-sizing-wiring/"
      },
      "mainEntityOfPage": {
        "@id": "https://www.globescott.net/blog/dc-motor-electromagnetic-brake-sizing-wiring/"
      },
      "headline": "DC Motor with Electromagnetic Brake: How It Works, Sizing and Wiring",
      "name": "DC Motor with Electromagnetic Brake: How It Works, Sizing and Wiring",
      "description": "Size an electromagnetic brake for motor drives: spring-applied vs PM brakes, holding vs dynamic torque, a hoist worked example and safe wiring with suppression.",
      "url": "https://www.globescott.net/blog/dc-motor-electromagnetic-brake-sizing-wiring/",
      "datePublished": "2026-12-08",
      "dateModified": "2026-12-08",
      "inLanguage": "en-IN",
      "articleSection": "Drive Components, Brakes, Engineering",
      "keywords": "electromagnetic brake for motor, motor with brake, motor with brake wiring diagram, electromagnetic brake working principle, fail safe brake, spring applied brake, brake motor, brake sizing",
      "wordCount": 2776,
      "image": {
        "@id": "https://www.globescott.net/blog/dc-motor-electromagnetic-brake-sizing-wiring/#primaryimage"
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
      "@id": "https://www.globescott.net/blog/dc-motor-electromagnetic-brake-sizing-wiring/#primaryimage",
      "url": "https://www.globescott.net/wp-content/uploads/2026/12/dc-motor-electromagnetic-brake-sizing-wiring.jpg",
      "contentUrl": "https://www.globescott.net/wp-content/uploads/2026/12/dc-motor-electromagnetic-brake-sizing-wiring.jpg",
      "width": 1200,
      "height": 675,
      "caption": "A DC geared motor with a spring-applied electromagnetic brake mounted on the non-drive end."
    },
    {
      "@type": "BreadcrumbList",
      "@id": "https://www.globescott.net/blog/dc-motor-electromagnetic-brake-sizing-wiring/#breadcrumb",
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
          "name": "Electromagnetic Brake Sizing and Wiring",
          "item": "https://www.globescott.net/blog/dc-motor-electromagnetic-brake-sizing-wiring/"
        }
      ]
    },
    {
      "@type": "FAQPage",
      "@id": "https://www.globescott.net/blog/dc-motor-electromagnetic-brake-sizing-wiring/#faq",
      "mainEntity": [
        {
          "@type": "Question",
          "name": "How does an electromagnetic brake work on a motor?",
          "acceptedAnswer": {
            "@type": "Answer",
            "text": "An electromagnetic brake has a coil, an armature plate and a friction disc fixed to the motor shaft. In the common spring-applied type, springs press the armature against the disc so the shaft is held whenever the coil is off. Energising the coil pulls the armature away and frees the shaft. Permanent-magnet brakes use magnets instead of springs, and power-on brakes engage only when energised."
          }
        },
        {
          "@type": "Question",
          "name": "What is a fail-safe brake?",
          "acceptedAnswer": {
            "@type": "Answer",
            "text": "A fail-safe brake engages when power is removed, so a supply failure, broken wire or blown fuse applies the brake instead of releasing the load. Spring-applied and permanent-magnet brakes are both power-off types and therefore fail-safe. Power-on brakes are not, so they must never be used to hold suspended or inclined loads."
          }
        },
        {
          "@type": "Question",
          "name": "How do I size an electromagnetic brake for a motor?",
          "acceptedAnswer": {
            "@type": "Answer",
            "text": "Divide the output load torque by the gear ratio, taking gear efficiency as 1, and multiply by a safety factor: at least 1.5 for hoists under IS 3938, with 2 a common margin. For a 58.9 Nm drum torque through 60:1 that is 0.98 Nm, so a 2.5 Nm brake suits. Then check the dynamic stop with the brake's dynamic torque, response time and permitted energy per stop."
          }
        },
        {
          "@type": "Question",
          "name": "How do you wire a motor with a brake?",
          "acceptedAnswer": {
            "@type": "Answer",
            "text": "For DC motors with a controller, give the brake coil its own DC supply, switch it on the DC side with a relay or MOSFET driven by the controller, and fit a diode-plus-Zener or TVS clamp across the coil. Avoid wiring the coil across the motor terminals on lifting or sloping loads, because back-EMF can hold the brake released. Mains-fed brakes should be switched on the DC side of the rectifier for fast engagement."
          }
        },
        {
          "@type": "Question",
          "name": "Should I put a diode across a motor brake coil?",
          "acceptedAnswer": {
            "@type": "Answer",
            "text": "A plain freewheel diode protects the switch but makes a spring-applied brake engage much more slowly, by 6 to 10 times according to one drive maker's guidance, because the coil current decays slowly through it. Use a diode in series with a Zener, a TVS or a varistor instead, which limits the spike and lets the current collapse quickly. A plain diode is acceptable on permanent-magnet brakes."
          }
        },
        {
          "@type": "Question",
          "name": "What is the difference between holding torque and dynamic torque in a brake?",
          "acceptedAnswer": {
            "@type": "Answer",
            "text": "Holding or static torque is what an engaged brake carries at standstill without slipping. Dynamic torque is what it produces while slipping to stop a moving load, and it is lower than static torque and changes with speed, temperature and wear. Use static torque for holding checks and dynamic torque for stopping time, stopping distance and the friction energy the brake must absorb."
          }
        }
      ]
    },
    {
      "@type": "WebPage",
      "@id": "https://www.globescott.net/blog/dc-motor-electromagnetic-brake-sizing-wiring/",
      "url": "https://www.globescott.net/blog/dc-motor-electromagnetic-brake-sizing-wiring/",
      "name": "Electromagnetic Brake for Motor Sizing Guide | Globe Scott Motors",
      "description": "Size an electromagnetic brake for motor drives: spring-applied vs PM brakes, holding vs dynamic torque, a hoist worked example and safe wiring with suppression.",
      "inLanguage": "en-IN",
      "isPartOf": {
        "@id": "https://www.globescott.net/#website"
      },
      "breadcrumb": {
        "@id": "https://www.globescott.net/blog/dc-motor-electromagnetic-brake-sizing-wiring/#breadcrumb"
      },
      "primaryImageOfPage": {
        "@id": "https://www.globescott.net/blog/dc-motor-electromagnetic-brake-sizing-wiring/#primaryimage"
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
<h1>DC Motor with Electromagnetic Brake: How It Works, Sizing and Wiring</h1>
<nav aria-label="breadcrumb">
<ol class="breadcrumb justify-content-center"><li class="breadcrumb-item"><a class="home" href="/">Home</a></li><li class="breadcrumb-item"><a href="/blog/">Blog</a></li><li class="breadcrumb-item active" aria-current="page">Electromagnetic Brake Sizing and Wiring</li></ol> </nav>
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
<article class="post-2469 post type-post status-publish format-standard has-post-thumbnail hentry category-drive-components category-engineering tag-electromagnetic-brake tag-brake-motor tag-fail-safe-brake tag-pmdc-motors tag-bldc-motors tag-globe-scott-motors" id="post-2469">

<img alt="DC geared motor fitted with an electromagnetic brake for motor holding, showing brake housing on the non-drive end" class="img-fluid full-thumb-img" src="/wp-content/uploads/2026/12/dc-motor-electromagnetic-brake-sizing-wiring.jpg" width="1200" height="675" loading="eager" fetchpriority="high"/>

<div class="blog-meta-info mb-15">
<ul>
<li><i class="fa fa-user-o"></i>GLOBE SCOTT MOTORS</li>
<li><i aria-hidden="true" class="fa fa-area-chart"></i>Drive Components, Brakes, Engineering</li>
<li><i class="fa fa-comment-o"></i>0 Comments</li>
</ul>
</div>

<div class="blog-inner-blog">

<p>A geared motor that lifts, tilts or climbs must also hold when it stops, including when the power fails. An <strong>electromagnetic brake for motor</strong> shafts does that job: springs or magnets clamp a friction disc to the shaft, and a coil releases it when the motor is meant to run. The brake itself is simple. Most problems come from sizing it on holding torque alone and wiring it so it engages too slowly.</p>

<p>This guide explains how the three brake types work, sizes a brake for a geared hoist with numbers, and compares wiring arrangements by how fast they let the brake bite. It builds on the holding rule in our <a href="/blog/high-torque-low-speed-dc-motor-selection/">high torque low speed DC motor guide</a>.</p>

<div class="alert alert-info gsm-quick-summary" style="background-color: #f0f7fd; border-left: 4px solid #0056b3; padding: 15px; margin: 25px 0;">
<strong>Quick Summary:</strong> Use a spring-applied (fail-safe) brake wherever a load could move on power loss. Size its static torque at the motor shaft as the output load torque divided by the gear ratio, times a safety factor (at least 1.5 for hoists under IS 3938; 2 is a common margin). Then check the dynamic stop: response time, slip, load drop and friction energy. Switch the brake on the DC side with a Zener, TVS or varistor clamp; a plain diode across a spring-applied brake can lengthen engagement 6&ndash;10 times. Never let motor back-EMF hold the brake open on a hoist.
</div>

<h2>Electromagnetic Brake Working Principle: Three Types</h2>

<p>Every electromagnetic brake has a coil, an armature plate and a friction surface. What differs is the force that applies the brake:</p>

<div class="table-responsive">
<table class="table table-bordered table-striped" style="margin: 20px 0;">
<thead>
<tr style="background-color: #212529; color: #fff;">
<th>Type</th><th>Engaged When</th><th>Fail-Safe?</th><th>Strengths</th><th>Watch-Outs</th>
</tr>
</thead>
<tbody>
<tr><td><strong>Spring-applied (power-off)</strong></td><td>Coil de-energised: springs press the armature onto the friction disc</td><td>Yes</td><td>Holds on power loss; non-polarised coil; adjustable torque on some designs</td><td>Engagement slows if coil current decays slowly; drags if the air gap grows too large</td></tr>
<tr><td><strong>Permanent-magnet (power-off)</strong></td><td>Coil de-energised: magnets pull the armature in</td><td>Yes</td><td>Compact, zero backlash, very low residual drag</td><td>Polarity-sensitive; narrow voltage window</td></tr>
<tr><td><strong>Power-on (electrically applied)</strong></td><td>Coil energised</td><td>No</td><td>Braking torque can be varied with current</td><td>Lets go on power loss; never for holding loads</td></tr>
</tbody>
</table>
</div>

<h3>Fail-Safe Brake: Why Spring-Applied Is the Default</h3>
<p>A <strong>spring applied brake</strong> fails safe because the springs, not the electricity, make the torque. Lose the supply, cut a wire or trip a fuse and the brake engages. A permanent-magnet brake is also power-off, but its release window is tighter: one drive maker's guidance for 24 V brakes is that a spring-operated brake opens at about 20 V and closes at about 3 V, while a permanent-magnet brake opens at about 20 V but closes again at about 16 V (<a href="https://www.lenze.com/en-de/go/akb/20033476/1" target="_blank" rel="noopener">Lenze knowledge base</a>). A sagging battery can therefore make a PM brake drag.</p>

<hr/>

<h2>Holding (Static) vs Dynamic Torque</h2>

<p><strong>Static (holding) torque</strong> is what the engaged brake carries without slipping. <strong>Dynamic torque</strong> is what it produces while slipping, when it is stopping a moving load. Dynamic torque is lower than static and varies with slip speed, temperature and lining condition, so a stop must be calculated with the dynamic figure. New brakes may also need running-in to reach rated torque.</p>

<p>Many brakes sold for servo and BLDC motors are holding brakes: rated to hold at standstill and to survive a limited number of emergency stops. If your machine will stop on the brake every cycle, ask for the permitted friction work per stop and per hour, not just the torque.</p>

<hr/>

<h2>Sizing an Electromagnetic Brake for Motor and Gearbox Drives</h2>

<p>A brake on the motor shaft sees the output torque divided by the gear ratio. For holding, take gear efficiency as 1, because friction in a back-driven gearbox cannot be relied on:</p>

<div class="gsm-equation">\[ T_{brake,static} \ge SF \times \frac{T_{load,out}}{i} \]</div>

<p>For electric wire rope hoists, <a href="https://law.resource.org/pub/in/bis/S08/is.3938.1983.pdf" target="_blank" rel="noopener">IS 3938</a> requires every hoist to have a fail-safe brake able to exert a restraining torque 50 % greater than the torque from the maximum safe working load, ignoring transmission friction. That sets SF &ge; 1.5; many designers use 2 to cover wear, heat and the gap between static and dynamic torque.</p>

<p>For the dynamic stop, the load keeps accelerating the shaft during the brake's response time \( t_r \), then the brake decelerates it:</p>

<div class="gsm-equation">\[ \omega_e = \omega_0 + \frac{T_L}{J}\,t_r, \qquad \theta_s = \frac{\omega_e^2}{2\,(T_{dyn} - T_L)/J}, \qquad E = T_{dyn}\,\theta_s \]</div>

<p>Here \( T_L \) is the load torque at the motor shaft, \( J \) the total inertia referred to the motor shaft, \( \theta_s \) the slip angle and \( E \) the friction energy the brake must absorb.</p>

<hr/>

<h2>Worked Example: Brake for a 120 kg Geared Hoist</h2>

<p>A small hoist lifts 120 kg including the hook on a 100 mm drum through a 60:1 gearbox (90 % efficient forward). The motor runs at 1,800 rpm loaded, so the drum turns at 30 rpm and the rope moves at about 9.4 m/min.</p>

<div class="gsm-equation">\[ T_{drum} = m g r = 120 \times 9.81 \times 0.05 \approx 58.9\,\mathrm{Nm}, \qquad T_{motor,lift} = \frac{58.9}{60 \times 0.90} \approx 1.09\,\mathrm{Nm} \]</div>

<p>Lifting needs about 185 W at the drum and 205 W at the motor shaft. For holding, the load torque reflected to the motor is \( 58.9/60 = 0.98\,\mathrm{Nm} \). IS 3938's factor of 1.5 gives 1.47 Nm minimum; a factor of 2 gives 1.96 Nm, so select a brake rated about 2.5 Nm static.</p>

<p>Now the emergency case: power fails while lowering at full speed. Assume total inertia at the motor shaft of 6.0 &times; 10<sup>-4</sup> kg&middot;m&sup2; (motor and brake 5.0, load \( mr^2/i^2 \) 0.83, drum and gears 0.17, all &times; 10<sup>-4</sup>), dynamic torque of 80 % of static (2.0 Nm), and a load torque of 0.98 Nm still driving the shaft. Comparing a fast and a slow switching method:</p>

<div class="table-responsive">
<table class="table table-bordered table-hover" style="margin: 25px 0;">
<thead style="background-color: #0056b3; color: white;">
<tr><th>Result</th><th>DC-Side Switching, Clamped (t<sub>r</sub> = 20 ms)</th><th>AC-Side or Plain Diode (t<sub>r</sub> = 120 ms)</th></tr>
</thead>
<tbody>
<tr><td><strong>Motor speed when the brake bites</strong></td><td>2,112 rpm</td><td>3,673 rpm</td></tr>
<tr><td><strong>Slip time after engagement</strong></td><td>130 ms</td><td>227 ms</td></tr>
<tr><td><strong>Total time to standstill</strong></td><td>150 ms</td><td>347 ms</td></tr>
<tr><td><strong>Load drop</strong></td><td>15 mm</td><td>65 mm</td></tr>
<tr><td><strong>Friction energy in the brake</strong></td><td>29 J</td><td>87 J</td></tr>
</tbody>
</table>
</div>

<p>With the motor unpowered, the load accelerates the shaft at about 1,630 rad/s&sup2; until the brake bites. With slow switching the motor reaches roughly twice its running speed, the load drops more than four times as far and the brake absorbs three times the energy, wearing it faster. The response times here are assumptions chosen with a 6:1 ratio; use the brake datasheet values for your switching method.</p>

<div style="background: #fff3cd; border: 1px solid #ffeeba; padding: 15px; border-radius: 6px; margin: 20px 0;">
<strong>Field Rule of Thumb:</strong><br/>
Size the static torque at about twice the reflected load torque, then calculate the stop with the slowest realistic response time. If a plain diode sits across a spring-applied brake coil, assume engagement takes 6&ndash;10 times the datasheet figure until you have measured it.
</div>

<!-- In-Content Lead Magnet Callout Card -->
<div class="gsm-lead-magnet-callout" style="background: linear-gradient(135deg, #0b2545 0%, #134074 100%); color: #ffffff; border-radius: 10px; padding: 25px 30px; margin: 35px 0; box-shadow: 0 10px 25px rgba(11, 37, 69, 0.15); display: flex; flex-wrap: wrap; align-items: center; justify-content: space-between; gap: 20px;">
<div style="flex: 1 1 320px;">
<span style="display: inline-block; background: #eef4f8; color: #0b2545; font-size: 12px; font-weight: 700; text-transform: uppercase; letter-spacing: 0.8px; padding: 4px 10px; border-radius: 4px; margin-bottom: 10px;">&#9889; Free Engineering Resource</span>
<h3 style="color: #ffffff; margin: 0 0 8px 0; font-size: 22px; font-weight: 700;">Download the Brake Motor Sizing and Wiring Worksheet</h3>
<p style="color: #d0e1fd; font-size: 14.5px; margin: 0; line-height: 1.5;">A printable worksheet covering load data, holding torque with safety factor, stopping time, load drop and friction work per stop, supply and switching choices, suppression parts and a brake test record, plus a suppression reference table.</p>
</div>
<div style="flex: 0 0 auto;">
<button type="button" onclick="openLeadMagnetModal()" class="btn" style="background: #ffaa00; color: #111; font-weight: 700; font-size: 15px; padding: 12px 24px; border-radius: 6px; border: none; cursor: pointer; display: inline-flex; align-items: center; gap: 8px; box-shadow: 0 4px 14px rgba(255, 170, 0, 0.35); transition: transform 0.2s, background 0.2s;">
<i class="fa fa-file-pdf-o" style="font-size: 17px;"></i> Download Free PDF
</button>
</div>
</div>

<hr/>

<h2>Response Time and Switching Method</h2>

<p>A spring-applied brake engages only when coil current has decayed far enough for the springs to win. How quickly that happens depends on where the circuit is broken and what absorbs the coil's stored energy. Breaking an inductive coil without suppression produces a spike that can reach 7&ndash;10 times the applied voltage, enough to burn relay contacts and destroy transistors (<a href="https://www.machinedesign.com/news/article/21829695/suppression-circuits-for-clutches-and-brakes" target="_blank" rel="noopener">Machine Design</a>).</p>

<div class="table-responsive">
<table class="table table-bordered table-striped" style="margin: 20px 0;">
<thead>
<tr style="background-color: #212529; color: #fff;">
<th>Suppression Across the Coil</th><th>Voltage Spike</th><th>Engagement Speed</th><th>Use For</th>
</tr>
</thead>
<tbody>
<tr><td><strong>None</strong></td><td>7&ndash;10 &times; supply</td><td>Fast</td><td>Never</td></tr>
<tr><td><strong>Freewheel diode only</strong></td><td>About the supply voltage</td><td>Slowest; 6&ndash;10 &times; longer on spring-applied brakes</td><td>PM brakes; non-critical holding</td></tr>
<tr><td><strong>Diode plus Zener, or TVS</strong></td><td>Supply plus clamp voltage</td><td>Fast</td><td>24 V DC brakes on hoists and slopes</td></tr>
<tr><td><strong>Varistor (MOV)</strong></td><td>Varistor clamp voltage</td><td>Fast</td><td>Rectifier-fed brakes switched on the DC side</td></tr>
</tbody>
</table>
</div>

<p>Brakes fed from mains through a rectifier have two switching options. <strong>AC-side switching</strong> breaks the supply before the rectifier, so the coil current freewheels through the rectifier diodes and engagement is slow. <strong>DC-side switching</strong> breaks the circuit between rectifier and coil, so current collapses quickly; the contact must be rated for inductive DC and protected by a varistor.</p>

<p>Release speed can be improved by <strong>overexcitation</strong>: apply a higher voltage briefly to pull the armature in, then drop to a holding level. IS 3938 reflects the same physics for hoist brake magnets, which must lift at 90 % of rated voltage and hold at 50 %.</p>

<hr/>

<h2>Motor with Brake Wiring Diagram: Four Arrangements</h2>

<figure style="margin: 25px 0; text-align: center;">
<svg viewBox="0 0 720 225" width="100%" style="max-width: 720px; background: #fbfcfe; border: 1px solid #dee2e6; border-radius: 6px;" role="img" aria-label="Motor with brake wiring diagram: separate 24 V DC brake supply switched on the DC side by the motor controller, with a diode and Zener clamp across the brake coil">
<g fill="none" stroke="#0b2545" stroke-width="2">
<rect x="20" y="90" width="130" height="120" rx="6"/>
<line x1="150" y1="110" x2="300" y2="110"/>
<circle cx="300" cy="110" r="4" fill="#0b2545"/>
<line x1="300" y1="110" x2="352" y2="94"/>
<circle cx="360" cy="110" r="4" fill="#0b2545"/>
<line x1="360" y1="110" x2="600" y2="110"/>
<line x1="600" y1="110" x2="600" y2="130"/>
<rect x="580" y="130" width="40" height="50" fill="#e8f4f8"/>
<line x1="600" y1="180" x2="600" y2="200"/>
<line x1="480" y1="110" x2="480" y2="130"/>
<rect x="445" y="130" width="70" height="50" fill="#fff3cd"/>
<line x1="480" y1="180" x2="480" y2="200"/>
<line x1="600" y1="200" x2="150" y2="200"/>
<rect x="230" y="10" width="230" height="50" rx="6"/>
<line x1="460" y1="35" x2="576" y2="35"/>
<circle cx="600" cy="35" r="24" fill="#f0f7fd"/>
</g>
<circle cx="480" cy="110" r="3.5" fill="#0b2545"/>
<circle cx="480" cy="200" r="3.5" fill="#0b2545"/>
<line x1="330" y1="60" x2="330" y2="98" stroke="#0056b3" stroke-width="1.5" stroke-dasharray="5,4"/>
<g font-family="Arial, sans-serif" font-size="13" fill="#0b2545" text-anchor="middle">
<text x="85" y="145" font-weight="700">24 V DC</text>
<text x="85" y="165">brake supply</text>
<text x="165" y="104">+</text>
<text x="165" y="194">&#8722;</text>
<text x="330" y="132" font-size="12">K1 relay or MOSFET</text>
<text x="480" y="152" font-size="11">Diode +</text>
<text x="480" y="167" font-size="11">Zener / TVS</text>
<text x="665" y="152">Brake</text>
<text x="665" y="168">coil</text>
<text x="345" y="32">Motor controller</text>
<text x="345" y="50" font-size="11">(H-bridge or BLDC driver)</text>
<text x="600" y="40" font-weight="700">M</text>
<text x="518" y="28" font-size="11">armature</text>
<text x="395" y="82" font-size="11" fill="#0056b3">brake release signal</text>
</g>
</svg>
<figcaption style="font-size: 13px; color: #555; margin-top: 8px;">Arrangement 2: the brake has its own supply, the controller switches it on the DC side, and a diode-plus-Zener or TVS clamp gives fast engagement while protecting the switch.</figcaption>
</figure>

<div class="table-responsive">
<table class="table table-bordered table-hover" style="margin: 25px 0;">
<thead style="background-color: #0056b3; color: white;">
<tr><th>Arrangement</th><th>How It Is Wired</th><th>Verdict</th></tr>
</thead>
<tbody>
<tr><td><strong>1. Coil across the motor terminals</strong></td><td>Brake releases whenever the armature is energised</td><td>Simplest, but back-EMF from a coasting or back-driven motor can hold the brake open; soft-start ramps and low PWM duty leave the coil below release voltage; reversing polarity is unacceptable for PM brakes. Fixed-speed, non-lifting drives only.</td></tr>
<tr><td><strong>2. Separate DC supply, controller-switched</strong></td><td>Relay or MOSFET on the DC side, Zener or TVS clamp (diagram above)</td><td>Recommended for PMDC and BLDC drives with controllers</td></tr>
<tr><td><strong>3. Mains rectifier, AC-side switching</strong></td><td>Contact before the rectifier</td><td>Simple, slow engagement; holding duties where stopping distance does not matter</td></tr>
<tr><td><strong>4. Mains rectifier, DC-side switching</strong></td><td>Contact between rectifier and coil, varistor protection</td><td>Fast engagement for AC motor brakes on hoists and slopes</td></tr>
</tbody>
</table>
</div>

<p>Arrangement 1 is the risky one on lifting duties. IS 3938 specifically requires hoist controls to prevent the brake being released by the motor's back-EMF after the supply is interrupted. If the drive must reverse, see our guide on <a href="/blog/how-to-reverse-dc-motor-direction-wiring/">how to reverse DC motor direction</a> and keep the brake on its own circuit.</p>

<h3>Start and Stop Sequence for Suspended Loads</h3>
<ol>
<li><strong>Start:</strong> establish motor torque (current) holding the load, then release the brake, then move.</li>
<li><strong>Stop:</strong> decelerate electrically to zero speed, apply the brake, wait for the engagement time, then remove motor torque.</li>
</ol>

<p>Check the brake supply at its worst. A 24 V lead-acid battery near end of discharge (about 1.75 V per cell) gives 21 V, which is 87.5 % of nominal and below a 90 % pull-in requirement before any cable drop. Specify a brake that pulls in at lower voltage, or feed it from a regulated or overexcitation supply.</p>

<hr/>

<h2>Air Gap, Wear and Adjustment</h2>

<p>The armature moves only a few tenths of a millimetre between engaged and released. As the lining wears the gap grows, the coil's pull falls steeply and the springs extend slightly, reducing torque. Eventually the coil cannot pull the armature in and the brake drags, overheats and fades. Lower the load to the ground or support it mechanically, isolate and lock out the supply, then test:</p>

<div class="table-responsive">
<table class="table table-bordered table-striped" style="margin: 20px 0;">
<thead>
<tr style="background-color: #212529; color: #fff;">
<th>Test</th><th>Method</th><th>Pass Criterion</th>
</tr>
</thead>
<tbody>
<tr><td><strong>Air gap</strong></td><td>Feeler gauge at three points 120&deg; apart, brake engaged</td><td>Within the maker's nominal-to-maximum range and even all round</td></tr>
<tr><td><strong>Release at low voltage</strong></td><td>Supply the coil at 90 % of rated (21.6 V for 24 V)</td><td>Releases fully; shaft turns freely by hand</td></tr>
<tr><td><strong>Holding torque</strong></td><td>Torque wrench on the shaft, coil off</td><td>No slip at the required holding torque</td></tr>
<tr><td><strong>Engagement time</strong></td><td>Scope on coil current plus shaft encoder</td><td>Not longer than the value used in the stop calculation</td></tr>
<tr><td><strong>Manual release</strong></td><td>Operate the lever, then let go</td><td>Releases, and returns to engaged on its own</td></tr>
</tbody>
</table>
</div>

<h2>Manual Release Levers and Safety</h2>

<p>A manual release lets a wheelchair be pushed, a hoist be lowered in a power cut or a machine be moved for maintenance. It must be self-returning: IS 3938 requires that brakes cannot be released accidentally and that lowering can be controlled safely. On mobility products, brake effectiveness is tested to <a href="https://www.iso.org/standard/53816.html" target="_blank" rel="noopener">ISO 7176-3</a>, which covers manual and powered wheelchairs and scooters. Our <a href="/blog/electric-wheelchair-motor-24v-geared-brake/">24V wheelchair motor with brake guide</a> covers that application.</p>

<hr/>

<h2>Applications That Need a Brake Motor</h2>

<ul>
<li><strong>Hoists and winches:</strong> a fail-safe brake is mandatory on electric hoists; see our article on <a href="/blog/winch-motor-insufficient-torque-lifting-load/">winch motor torque problems</a>.</li>
<li><strong>Inclined conveyors and ramps:</strong> stops run-back when power is lost.</li>
<li><strong>Wheelchairs, mobility scooters and carts on slopes:</strong> parking and emergency holding.</li>
<li><strong>Vertical axes, lifting tables and barriers:</strong> holding mid-travel against gravity or wind.</li>
</ul>

<p>A self-locking worm does not replace a brake: friction changes with lubrication, temperature and vibration, so a worm can creep.</p>

<hr/>

<h2>Globe Scott Brake Motors: PMDC and BLDC with Fail-Safe Brakes</h2>

<p>Our <a href="/products-pmdc-motors/">PMDC motors</a> (12&ndash;220 V DC, 15&ndash;1,500 W, frames A60 to D144) are available with power-off spring-applied fail-safe brakes, optical encoders and worm or spur gearboxes. Our <a href="/products-bldc-motors/">G-BLDC motors</a> (12&ndash;310 V DC, 30&ndash;3,500 W) offer integrated spring-applied power-off brakes with Hall sensors or encoders and planetary or spur gearboxes, and electromagnetic brakes are also available on our geared motors, PMDC geared traction motors and transaxles. If you have a load, ratio and stopping requirement, send it through our <a href="/contact-us/">engineering enquiry page</a> with your supply voltage and switching method.</p>

<hr/>

<h2>Frequently Asked Questions (FAQ)</h2>

<h3>Q1. How does an electromagnetic brake work on a motor?</h3>
<p>An electromagnetic brake has a coil, an armature plate and a friction disc fixed to the motor shaft. In the common <strong>spring-applied</strong> type, springs press the armature against the disc so the shaft is held whenever the coil is off. Energising the coil pulls the armature away and frees the shaft. Permanent-magnet brakes use magnets instead of springs, and power-on brakes engage only when energised.</p>

<h3>Q2. What is a fail-safe brake?</h3>
<p>A fail-safe brake engages when power is removed, so a supply failure, broken wire or blown fuse applies the brake instead of releasing the load. Spring-applied and permanent-magnet brakes are both power-off types and therefore fail-safe. Power-on brakes are not, so they must never be used to hold suspended or inclined loads.</p>

<h3>Q3. How do I size an electromagnetic brake for a motor?</h3>
<p>Divide the output load torque by the gear ratio, taking gear efficiency as 1, and multiply by a safety factor: at least 1.5 for hoists under IS 3938, with 2 a common margin. For a 58.9 Nm drum torque through 60:1 that is 0.98 Nm, so a 2.5 Nm brake suits. Then check the dynamic stop with the brake's dynamic torque, response time and permitted energy per stop.</p>

<h3>Q4. How do you wire a motor with a brake?</h3>
<p>For DC motors with a controller, give the brake coil its own DC supply, switch it on the <strong>DC side</strong> with a relay or MOSFET driven by the controller, and fit a diode-plus-Zener or TVS clamp across the coil. Avoid wiring the coil across the motor terminals on lifting or sloping loads, because back-EMF can hold the brake released. Mains-fed brakes should be switched on the DC side of the rectifier for fast engagement.</p>

<h3>Q5. Should I put a diode across a motor brake coil?</h3>
<p>A plain freewheel diode protects the switch but makes a spring-applied brake engage much more slowly, by 6 to 10 times according to one drive maker's guidance, because the coil current decays slowly through it. Use a diode in series with a Zener, a TVS or a varistor instead, which limits the spike and lets the current collapse quickly. A plain diode is acceptable on permanent-magnet brakes.</p>

<h3>Q6. What is the difference between holding torque and dynamic torque in a brake?</h3>
<p><strong>Holding or static torque</strong> is what an engaged brake carries at standstill without slipping. Dynamic torque is what it produces while slipping to stop a moving load, and it is lower than static torque and changes with speed, temperature and wear. Use static torque for holding checks and dynamic torque for stopping time, stopping distance and the friction energy the brake must absorb.</p>

<hr/>

<h2>Conclusion: Size for the Stop, Wire for the Response</h2>

<p>An electromagnetic brake for motor drives must do two jobs: hold the load at standstill and stop it safely when power disappears. Size static torque from the reflected load torque with a safety factor, then check the dynamic stop using realistic response times. Give the brake its own DC-side-switched circuit with a fast clamp, never let back-EMF hold it open, and test air gap, release voltage and engagement time as the lining wears. For a related decision on the gearbox, read our <a href="/blog/worm-gear-motor-working-efficiency-selection/">worm gear motor guide</a>.</p>

<div class="wp-block-columns are-vertically-aligned-center mr-top" style="background: #f8f9fa; border: 1px solid #dee2e6; border-radius: 8px; padding: 25px; margin: 30px 0;">
<div class="wp-block-column is-vertically-aligned-center" style="flex-basis:66.66%">
<h3 class="has-text-align-center" style="margin-top: 0;"><strong>Need a Geared Motor with a Fail-Safe Brake?</strong></h3>
<p style="margin-bottom: 0;">Send us the load, gear ratio, motor speed, stops per hour, supply voltage and how your controller will switch the brake. Globe Scott engineers will size the holding and dynamic brake torque, check the stopping distance and propose a PMDC or BLDC brake motor.</p>
</div>
<div class="wp-block-column is-vertically-aligned-center text-center" style="flex-basis:33.33%">
<div class="wp-block-buttons">
<div class="wp-block-button is-style-outline cubutton"><a class="wp-block-button__link has-black-color has-white-background-color has-text-color has-background" href="/contact-us/" style="font-weight: 700; padding: 12px 24px; border: 2px solid #0056b3; background-color: #0056b3; color: white;">Consult Our Engineers</a></div>
</div>
</div>
</div>

<div class="tags-list">
<strong>Tags:</strong> Electromagnetic Brake, Brake Motor, Fail-Safe Brake, PMDC Motors, BLDC Motors, Globe Scott Motors
</div>

</div>
</article>

<div class="post-navigation">
<div class="row no-gutters">
<div class="col-md-6">
<div class="post-previous">
<a class="single-post-nav" href="/blog/planetary-gear-motor-working-ratios-selection/">
<h4 class="post-title">Planetary Gear Motor: How It Works, Ratios, Backlash and How to Select One</h4>
<h3 class="post-nav-title icon-left"><i class="fa fa-long-arrow-left"></i> Previous Post</h3>
</a>
</div>
</div>
<div class="col-md-6">
<div class="post-next">
<a class="single-post-nav" href="/blog/geared-motor-price-in-india-cost-guide/">
<h4 class="post-title">Geared Motor Price in India: What Drives the Cost and How to Get an Accurate Quote</h4>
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
<li><a href="/blog/winch-motor-insufficient-torque-lifting-load/">Winch Motor Insufficient Torque: Causes &amp; Fixes</a></li>
<li><a href="/blog/electric-wheelchair-motor-24v-geared-brake/">24V Wheelchair Motor with Brake</a></li>
<li><a href="/blog/how-to-reverse-dc-motor-direction-wiring/">How to Reverse DC Motor Direction</a></li>
<li><a href="/blog/high-torque-low-speed-dc-motor-selection/">High Torque Low Speed DC Motor Selection</a></li>
<li><a href="/blog/worm-gear-motor-working-efficiency-selection/">Worm Gear Motor: Efficiency &amp; Self-Locking</a></li>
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
          <h3 id="gsmModalTitle" class="gsm-modal-title">Brake Motor Sizing and Wiring Worksheet</h3>
          <p class="gsm-modal-subtitle">Size a fail-safe electromagnetic brake for a geared motor and choose a wiring and suppression method that engages it fast enough.</p>
        </div>

        <ul class="gsm-modal-perks">
          <li><i class="fa fa-check-circle"></i> <span><strong>Holding and Stopping Checks:</strong> Reflected torque, safety factor, stop time, load drop and energy per stop</span></li>
          <li><i class="fa fa-check-circle"></i> <span><strong>Wiring Choices:</strong> Brake supply, switching side, suppression parts and start/stop sequence</span></li>
          <li><i class="fa fa-check-circle"></i> <span><strong>Brake Test Record:</strong> Air gap, release voltage, holding torque and engagement time with pass/fail boxes</span></li>
        </ul>

        <form id="gsmLeadMagnetForm" accept-charset="UTF-8" action="https://app.formester.com/forms/4YfTiyKIi/submissions" method="POST" onsubmit="handleLeadMagnetSubmit(event)" novalidate>
          <input type="hidden" name="source" value="DC Motor Electromagnetic Brake Sizing Lead Magnet">
          <input type="hidden" name="lead_magnet" value="Brake Motor Sizing and Wiring Worksheet">
          <input type="hidden" name="page_url" value="https://www.globescott.net/blog/dc-motor-electromagnetic-brake-sizing-wiring/">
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
        <h3 class="gsm-modal-title" style="color: #0b2545;">Your Brake Sizing Worksheet is Ready!</h3>
        <p class="gsm-modal-subtitle" style="margin-bottom: 25px;">Thank you for registering. You can download the Brake Motor Sizing and Wiring Worksheet immediately below.</p>

        <a id="gsmDownloadLink" href="/wp-content/uploads/2026/12/brake-motor-sizing-wiring-worksheet.pdf" class="gsm-submit-btn" style="text-decoration: none; display: inline-flex; justify-content: center; align-items: center; gap: 8px;" download>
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
