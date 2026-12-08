<?php
$current_page     = 'agv-motor-selection-sizing-guide';
$canonical_path   = 'blog/agv-motor-selection-sizing-guide/';
$page_title       = 'AGV Motor Selection and Sizing Guide | Globe Scott Motors';
$meta_description = 'AGV motor sizing for a 500 kg payload: rolling, slope and acceleration forces, gear ratio, RMS torque, 24V vs 48V, brakes and encoders in one worked example.';
$og_image         = 'https://www.globescott.net/wp-content/uploads/2026/12/agv-motor-selection-sizing-guide.jpg';
$body_class       = 'post-template-default single single-post postid-2461 single-format-standard wpb-js-composer js-comp-ver-6.1 vc_responsive';

$extra_head_content = <<<'GSMJSONLD'
<script type="application/ld+json">
{
  "@context": "https://schema.org",
  "@graph": [
    {
      "@type": "BlogPosting",
      "@id": "https://www.globescott.net/blog/agv-motor-selection-sizing-guide/#article",
      "isPartOf": {
        "@id": "https://www.globescott.net/blog/agv-motor-selection-sizing-guide/"
      },
      "mainEntityOfPage": {
        "@id": "https://www.globescott.net/blog/agv-motor-selection-sizing-guide/"
      },
      "headline": "AGV Motor Selection: How to Size Drive Motors for AGVs and AMRs",
      "name": "AGV Motor Selection: How to Size Drive Motors for AGVs and AMRs",
      "description": "AGV motor sizing for a 500 kg payload: rolling, slope and acceleration forces, gear ratio, RMS torque, 24V vs 48V, brakes and encoders in one worked example.",
      "url": "https://www.globescott.net/blog/agv-motor-selection-sizing-guide/",
      "datePublished": "2026-12-08",
      "dateModified": "2026-12-08",
      "inLanguage": "en-IN",
      "articleSection": "Automation, BLDC Motors, Engineering",
      "keywords": "agv motor, agv motor calculation, dc motor for agv, agv bldc motor, agv drive motor, amr motor, agv motor controller, rms torque, differential drive",
      "wordCount": 2505,
      "image": {
        "@id": "https://www.globescott.net/blog/agv-motor-selection-sizing-guide/#primaryimage"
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
      "@id": "https://www.globescott.net/blog/agv-motor-selection-sizing-guide/#primaryimage",
      "url": "https://www.globescott.net/wp-content/uploads/2026/12/agv-motor-selection-sizing-guide.jpg",
      "contentUrl": "https://www.globescott.net/wp-content/uploads/2026/12/agv-motor-selection-sizing-guide.jpg",
      "width": 1200,
      "height": 675,
      "caption": "Sizing geared BLDC drive motors, brakes and encoders for a differential-drive AGV carrying 500 kg."
    },
    {
      "@type": "BreadcrumbList",
      "@id": "https://www.globescott.net/blog/agv-motor-selection-sizing-guide/#breadcrumb",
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
          "name": "AGV Motor Selection Guide",
          "item": "https://www.globescott.net/blog/agv-motor-selection-sizing-guide/"
        }
      ]
    },
    {
      "@type": "FAQPage",
      "@id": "https://www.globescott.net/blog/agv-motor-selection-sizing-guide/#faq",
      "mainEntity": [
          {
            "@type": "Question",
            "name": "How do you calculate the motor size for an AGV?",
            "acceptedAnswer": {
              "@type": "Answer",
              "text": "Add the wheel forces for each part of the mission: rolling resistance (Crr × m × g), gradient (m × g × sin θ) and acceleration (about 1.05 × m × a). Convert each to motor torque with T = F × r ÷ (drive wheels × gear ratio × gear efficiency), then size the motor on RMS torque over the cycle for heating and on the hardest segment for peak. In our 750 kg example that gives 0.74 Nm RMS and 1.98 Nm peak per motor through a 20:1 gearbox."
            }
          },
          {
            "@type": "Question",
            "name": "Which motor is best for an AGV, BLDC or DC?",
            "acceptedAnswer": {
              "@type": "Answer",
              "text": "For most AGVs and AMRs a geared BLDC motor is best: no brushes to wear on continuous shifts, efficient battery use and smooth low-speed control with an encoder. A geared PMDC motor remains an economical option for low-duty carts with simple controllers. Direct-drive hub BLDC motors suit light, quiet AMRs, but need much more torque at the wheel and are larger."
            }
          },
          {
            "@type": "Question",
            "name": "What is the difference between AGV and AMR motors?",
            "acceptedAnswer": {
              "@type": "Answer",
              "text": "The motors are sized the same way. AMRs navigate by mapping their surroundings and often run among people, so they put more weight on smooth low-speed control, high-resolution encoders for odometry and quiet running. Traditional AGVs follow fixed paths and can often use hall-sensor feedback. Both need fail-safe brakes and controllers that support the safety functions identified in the risk assessment."
            }
          },
          {
            "@type": "Question",
            "name": "Should an AGV use 24 V or 48 V?",
            "acceptedAnswer": {
              "@type": "Answer",
              "text": "Use 48 V when each drive motor needs a few hundred watts or more, or cables are long: at the same power the current halves and cable losses fall to a quarter. In our example peak battery current is about 43 A at 24 V and 22 A at 48 V. 24 V remains practical for small AMRs with modest power and short cable runs."
            }
          },
          {
            "@type": "Question",
            "name": "Do AGV drive motors need a brake?",
            "acceptedAnswer": {
              "@type": "Answer",
              "text": "Yes. A fail-safe, spring-applied electromagnetic brake holds the vehicle when power is removed, on ramps and after emergency stops. Size it for static holding with a safety factor of about two (1.8 Nm per motor in our 5 % ramp example) and check dynamic torque for stopping a loaded vehicle downhill (about 2.6 Nm per motor at 1.0 m/s²). Braking force is still limited by wheel grip on wet or dusty floors."
            }
          },
          {
            "@type": "Question",
            "name": "What should an AGV motor controller provide?",
            "acceptedAnswer": {
              "@type": "Answer",
              "text": "It should provide closed-loop speed and torque control from hall sensors or an encoder, programmable current and acceleration limits, handling of regenerated energy, a brake-release output, temperature and fault monitoring, and a communication link to the vehicle computer. Where the risk assessment calls for it, it should also offer a safe torque-off input."
            }
          }
        ]
    },
    {
      "@type": "WebPage",
      "@id": "https://www.globescott.net/blog/agv-motor-selection-sizing-guide/",
      "url": "https://www.globescott.net/blog/agv-motor-selection-sizing-guide/",
      "name": "AGV Motor Selection and Sizing Guide | Globe Scott Motors",
      "description": "AGV motor sizing for a 500 kg payload: rolling, slope and acceleration forces, gear ratio, RMS torque, 24V vs 48V, brakes and encoders in one worked example.",
      "inLanguage": "en-IN",
      "isPartOf": {
        "@id": "https://www.globescott.net/#website"
      },
      "breadcrumb": {
        "@id": "https://www.globescott.net/blog/agv-motor-selection-sizing-guide/#breadcrumb"
      },
      "primaryImageOfPage": {
        "@id": "https://www.globescott.net/blog/agv-motor-selection-sizing-guide/#primaryimage"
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
<h1>AGV Motor Selection: How to Size Drive Motors for AGVs and AMRs</h1>
<nav aria-label="breadcrumb">
<ol class="breadcrumb justify-content-center"><li class="breadcrumb-item"><a class="home" href="/">Home</a></li><li class="breadcrumb-item"><a href="/blog/">Blog</a></li><li class="breadcrumb-item active" aria-current="page">AGV Motor Selection Guide</li></ol> </nav>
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
<article class="post-2461 post type-post status-publish format-standard has-post-thumbnail hentry category-automation category-bldc-motors category-engineering tag-agv-motor tag-amr tag-bldc-motors tag-geared-motors tag-motor-sizing tag-globe-scott-motors" id="post-2461">

<img alt="Geared BLDC AGV motor with brake and encoder driving the wheel of a differential-drive automated guided vehicle" class="img-fluid full-thumb-img" src="/wp-content/uploads/2026/12/agv-motor-selection-sizing-guide.jpg" width="1200" height="675" loading="eager" fetchpriority="high"/>

<div class="blog-meta-info mb-15">
<ul>
<li><i class="fa fa-user-o"></i>GLOBE SCOTT MOTORS</li>
<li><i aria-hidden="true" class="fa fa-area-chart"></i>Automation, BLDC, Sizing</li>
<li><i class="fa fa-comment-o"></i>0 Comments</li>
</ul>
</div>

<div class="blog-inner-blog">

<p>An <strong>AGV motor</strong> works harder than its power rating suggests. It must start a full payload on a ramp, stop it on demand, hold it with the power off and then creep into a docking station to within millimetres, shift after shift, from a battery. Sizing it on rated power alone leads to overheated motors, slipping wheels or poor docking.</p>

<p>This guide works through a complete sizing for a differential-drive AGV carrying 500 kg: forces, gear ratio, peak and RMS torque over a mission profile, battery voltage, brake holding and feedback. It is written for automation integrators and AGV/AMR builders, and ends with the specification to send a motor supplier. For the wider context of motors in material handling, see our guide to <a href="/blog/electric-motors-for-material-handling-equipment-types-selection/">electric motors for material handling equipment</a>.</p>

<div class="alert alert-info gsm-quick-summary" style="background-color: #f0f7fd; border-left: 4px solid #0056b3; padding: 15px; margin: 25px 0;">
<strong>Quick Summary:</strong> Size each AGV drive motor on two numbers: peak torque for the hardest moment (usually a loaded start on a ramp) and RMS torque over the whole mission for heating. For a 750 kg differential-drive AGV on 200 mm wheels with a 20:1 planetary gearbox, that is about 2.0 Nm peak and 0.74 Nm RMS per motor at up to 2,865 rpm, a 300 W-class geared BLDC. Check traction, choose 48 V for lower current, size a fail-safe brake for both static holding and dynamic stopping, and use an encoder where docking accuracy or AMR odometry matters.
</div>

<h2>AGV and AMR Drive Types</h2>

<p>The drive layout decides how many motors share the work and what each must do.</p>

<div class="table-responsive">
<table class="table table-bordered table-striped" style="margin: 20px 0;">
<thead>
<tr style="background-color: #212529; color: #fff;">
<th>Drive Type</th><th>How It Steers</th><th>Motors</th><th>Sizing Note</th>
</tr>
</thead>
<tbody>
<tr><td><strong>Differential drive</strong></td><td>Speed difference between two driven wheels, with castors</td><td>2 traction</td><td>Each motor takes half the force; drive wheels need sprung load for grip</td></tr>
<tr><td><strong>Steerable drive units</strong></td><td>Wheel modules turned by a steering motor</td><td>1&ndash;2 traction + 1&ndash;2 steering</td><td>Size steering motors for tyre scrub torque at standstill</td></tr>
<tr><td><strong>Mecanum wheels</strong></td><td>Four wheels with angled rollers, any direction</td><td>4 traction</td><td>Roller friction raises resistance and sideways grip is lower; add margin</td></tr>
</tbody>
</table>
</div>

<p>AGVs follow fixed paths; AMRs navigate by mapping their surroundings and often share space with people. The force and torque calculation is the same for both. An <strong>AMR motor</strong> simply places more weight on smooth low-speed control, quiet running and encoder resolution for odometry.</p>

<hr/>

<h2>Step 1: Define the Load and the Mission Profile</h2>

<p>Every AGV motor calculation starts with a mission, not a motor. Assumptions for the worked example:</p>

<ul>
<li><strong>Mass:</strong> 500 kg payload + 250 kg vehicle with battery = 750 kg; a factor of 1.05 covers rotating inertia.</li>
<li><strong>Wheels:</strong> two driven 200 mm polyurethane wheels (r = 0.10 m) and four castors; the drive wheels carry 40 % of the weight through sprung mounts.</li>
<li><strong>Floor:</strong> rolling resistance C<sub>rr</sub> = 0.015 for wheels and castors on clean concrete; grip &mu; = 0.5 dry, 0.3 wet or dusty.</li>
<li><strong>Motion:</strong> 1.5 m/s maximum, 0.5 m/s&sup2; acceleration on the level; one 1-in-20 (5 %) ramp climbed at 0.8 m/s after a 0.3 m/s&sup2; start.</li>
<li><strong>Gearbox:</strong> two-stage planetary, 20:1, 95 % per stage (&eta;<sub>g</sub> = 0.9025).</li>
</ul>

<hr/>

<h2>Step 2: Force and Torque Calculation for an AGV Drive Motor</h2>

<div class="gsm-equation">\[ F = k\, m\, a + m g \sin\theta + C_{rr}\, m g \cos\theta \]</div>

<div class="gsm-equation">\[ T_{wheel} = \frac{F\, r}{n_w}, \qquad T_m = \frac{T_{wheel}}{i\, \eta_g} \]</div>

<p>Here n<sub>w</sub> = 2 driven wheels. For the hardest case, a loaded start on the ramp: 1.05 &times; 750 &times; 0.3 = 236 N to accelerate, 750 &times; 9.81 &times; 0.0499 = 367 N of gradient and 110 N of rolling resistance give 714 N in total, so:</p>

<div class="gsm-equation">\[ T_{wheel} = \frac{714 \times 0.10}{2} = 35.7\,\mathrm{Nm}, \qquad T_m = \frac{35.7}{20 \times 0.9025} \approx 1.98\,\mathrm{Nm} \]</div>

<div class="table-responsive">
<table class="table table-bordered table-hover" style="margin: 25px 0;">
<thead style="background-color: #0056b3; color: white;">
<tr><th>Segment</th><th>Total Force</th><th>Torque per Wheel</th><th>Motor Torque (20:1)</th><th>Duration</th></tr>
</thead>
<tbody>
<tr><td><strong>Level acceleration to 1.5 m/s</strong></td><td>504 N</td><td>25.2 Nm</td><td>1.40 Nm</td><td>3 s</td></tr>
<tr><td><strong>Level cruise, 1.5 m/s</strong></td><td>110 N</td><td>5.5 Nm</td><td>0.31 Nm</td><td>40 s</td></tr>
<tr><td><strong>Ramp start, 0.3 m/s&sup2;</strong></td><td>714 N</td><td>35.7 Nm</td><td>1.98 Nm</td><td>3 s</td></tr>
<tr><td><strong>Ramp climb, 0.8 m/s</strong></td><td>478 N</td><td>23.9 Nm</td><td>1.32 Nm</td><td>15 s</td></tr>
<tr><td><strong>Deceleration (regenerative)</strong></td><td>283 N</td><td>14.2 Nm</td><td>0.64 Nm</td><td>3 s</td></tr>
<tr><td><strong>Dwell at station, brake on</strong></td><td>0</td><td>0</td><td>0</td><td>26 s</td></tr>
</tbody>
</table>
</div>

<p>During deceleration the gearbox loss helps, so motor torque is wheel torque &times; &eta;<sub>g</sub> &divide; i. Before going further, check traction: the drive wheels carry 0.4 &times; 7,358 = 2,943 N, so they can transmit 1,472 N on a dry floor and 883 N on a wet or dusty one, both above the 714 N needed. Without sprung drive wheels, a ramp start can lift load off them and the AGV simply spins.</p>

<hr/>

<h2>Step 3: Gear Ratio and Motor Speed</h2>

<div class="gsm-equation">\[ n_{wheel} = \frac{60\, v}{2\pi r} = \frac{60 \times 1.5}{2\pi \times 0.10} \approx 143\,\mathrm{rpm}, \qquad i = \frac{3000}{143} \approx 21 \]</div>

<p>A standard 20:1 ratio, such as a 4:1 and a 5:1 planetary stage, puts the motor at 2,865 rpm at full speed, just inside a 3,000 rpm rating. A higher ratio would cut motor torque but push speed past the rating; a lower one would need a bigger motor. Our guide to <a href="/blog/planetary-gear-motor-working-ratios-selection/">planetary gear motor ratios</a> explains how stages combine.</p>

<p>The alternative is a direct-drive hub motor. For this AGV it would need 35.7 Nm peak and about 13.3 Nm RMS at only 143 rpm, which demands a far larger, heavier motor than 2 Nm at 2,865 rpm.</p>

<hr/>

<h2>Step 4: Peak vs RMS Torque Over the Mission</h2>

<p>The motor's temperature follows the RMS (root mean square) torque over the cycle, because copper loss rises with the square of current:</p>

<div class="gsm-equation">\[ T_{rms} = \sqrt{\frac{\sum T_j^2\, t_j}{\sum t_j}} = \sqrt{\frac{3(1.40)^2 + 40(0.31)^2 + 3(1.98)^2 + 15(1.32)^2 + 3(0.64)^2}{90}} \approx 0.74\,\mathrm{Nm} \]</div>

<p>The peak (1.98 Nm) is 2.7 times the RMS. With a 20 % margin, the motor needs about 0.9 Nm continuous at 2,900 rpm (roughly 270 W) and at least 2.0 Nm for 3 s. Dwell time counts: with no stops, the RMS would rise to 0.87 Nm. Fleet managers who shorten dwell to raise throughput are, in effect, uprating the motor duty. Our article on <a href="/blog/motor-duty-cycle-s1-s2-s3-explained/">motor duty cycles S1, S2 and S3</a> explains how to state this to a supplier.</p>

<div style="background: #fff3cd; border: 1px solid #ffeeba; padding: 15px; border-radius: 6px; margin: 20px 0;">
<strong>Field Rule of Thumb:</strong><br/>
Size the AGV drive motor's continuous rating on RMS torque plus about 20 %, and its peak rating on the loaded ramp start. If the peak is more than about three times the RMS, a motor chosen for peak will be thermally oversized, so try a gentler acceleration or ramp-start profile before moving to a larger frame.
</div>

<!-- In-Content Lead Magnet Callout Card -->
<div class="gsm-lead-magnet-callout" style="background: linear-gradient(135deg, #0b2545 0%, #134074 100%); color: #ffffff; border-radius: 10px; padding: 25px 30px; margin: 35px 0; box-shadow: 0 10px 25px rgba(11, 37, 69, 0.15); display: flex; flex-wrap: wrap; align-items: center; justify-content: space-between; gap: 20px;">
<div style="flex: 1 1 320px;">
<span style="display: inline-block; background: #eef4f8; color: #0b2545; font-size: 12px; font-weight: 700; text-transform: uppercase; letter-spacing: 0.8px; padding: 4px 10px; border-radius: 4px; margin-bottom: 10px;">&#9889; Free Engineering Resource</span>
<h3 style="color: #ffffff; margin: 0 0 8px 0; font-size: 22px; font-weight: 700;">Download the AGV Drive Motor Sizing Worksheet</h3>
<p style="color: #d0e1fd; font-size: 14.5px; margin: 0; line-height: 1.5;">A printable worksheet with a mission-profile table, force and torque formulas, gear ratio, RMS calculation, battery current, traction and brake checks, and an integrator specification checklist.</p>
</div>
<div style="flex: 0 0 auto;">
<button type="button" onclick="openLeadMagnetModal()" class="btn" style="background: #ffaa00; color: #111; font-weight: 700; font-size: 15px; padding: 12px 24px; border-radius: 6px; border: none; cursor: pointer; display: inline-flex; align-items: center; gap: 8px; box-shadow: 0 4px 14px rgba(255, 170, 0, 0.35); transition: transform 0.2s, background 0.2s;">
<i class="fa fa-file-pdf-o" style="font-size: 17px;"></i> Download Free PDF
</button>
</div>
</div>

<hr/>

<h2>Step 5: Voltage and Battery Current</h2>

<p>Peak power comes at the end of level acceleration: 504 N &times; 1.5 m/s = 756 W at the wheels. Allowing for the gearbox (0.90), motor (0.85) and controller (0.95), the battery supplies about 1,040 W:</p>

<div class="table-responsive">
<table class="table table-bordered table-striped" style="margin: 20px 0;">
<thead>
<tr style="background-color: #212529; color: #fff;">
<th>Battery Voltage</th><th>Peak Current (both motors)</th><th>Cruise Current</th><th>Relative Cable Loss</th>
</tr>
</thead>
<tbody>
<tr><td><strong>24 V</strong></td><td>43 A</td><td>10 A</td><td>4&times;</td></tr>
<tr><td><strong>48 V</strong></td><td>22 A</td><td>5 A</td><td>1&times;</td></tr>
</tbody>
</table>
</div>

<p>Cruise current assumes 80 % motor efficiency at light load. At 48 V the current halves, cable and connector losses fall to a quarter and smaller contactors and fuses suffice. 24 V remains practical for small AMRs with modest power and short cable runs.</p>

<hr/>

<h2>Step 6: Brakes, Feedback and Safe Stopping</h2>

<h3>Brake Holding on the Ramp</h3>

<p>With power off on the 5 % ramp, gravity pulls with 367 N, or 18.4 Nm per wheel. Taking gear efficiency as 1 for the back-driven case and a safety factor of 2:</p>

<div class="gsm-equation">\[ T_{brake} \ge SF \times \frac{T_{wheel}}{i} = 2 \times \frac{18.4}{20} \approx 1.8\,\mathrm{Nm\ per\ motor} \]</div>

<p>Static holding is not the whole story. An emergency stop going down the ramp at 1.0 m/s&sup2; needs about 1,045 N, or 2.6 Nm of dynamic brake torque per motor, and stops the AGV from 0.8 m/s in 0.32 m. That force is within dry-floor grip (1,472 N) but above wet-floor grip (883 N), so on a wet ramp the wheels slide and the distance grows. Set speed limits and protective-field sizes for the worst floor condition. ISO 3691-4:2023 specifies <a href="https://www.iso.org/standard/83545.html" target="_blank" rel="noopener">safety requirements and their verification for driverless industrial trucks</a>, and brake and stopping performance feed into that assessment. Our guide to <a href="/blog/dc-motor-electromagnetic-brake-sizing-wiring/">electromagnetic brake sizing and wiring</a> covers fail-safe brake selection.</p>

<h3>Hall Sensors or Encoder?</h3>

<p>Hall sensors give 6 states per electrical revolution, so an 8-pole (4 pole-pair) motor gives 24 edges per motor revolution. Through 20:1 on a 0.10 m wheel, one motor revolution is 31.4 mm of travel, or 1.3 mm per edge. At a 0.05 m/s docking crawl the motor turns 95 rpm and the edges arrive every 26 ms, too slowly for a smooth speed loop. A 1,024-line encoder (4,096 counts) gives 7.7 &micro;m per count and about 6,500 counts per second at the same crawl.</p>

<p>Halls are adequate for simple path-following AGVs; encoders suit AMR odometry and precise docking. See <a href="/blog/hall-sensor-vs-sensorless-bldc-motor/">hall sensor vs sensorless BLDC motors</a> and our <a href="/blog/motor-position-control-selection-guide/">motor position control selection guide</a>.</p>

<div style="background: #e8f4f8; border: 1px solid #bee5eb; padding: 15px; border-radius: 6px; margin: 20px 0;">
<strong>Design Guidance:</strong><br/>
Isolate the battery and lock out the charger before working on drive units: a parked AGV on a ramp is held only by its brakes, so chock the wheels before releasing a brake manually or removing a motor.
</div>

<hr/>

<h2>AGV Motor Type Comparison</h2>

<div class="table-responsive">
<table class="table table-bordered table-striped" style="margin: 20px 0;">
<thead>
<tr style="background-color: #212529; color: #fff;">
<th>Motor Type</th><th>Maintenance</th><th>Low-Speed Control</th><th>Size for This Example</th><th>Best Fit</th>
</tr>
</thead>
<tbody>
<tr><td><strong>Geared BLDC (planetary)</strong></td><td>No brushes</td><td>Very good with encoder</td><td>~0.9 Nm motor + 20:1</td><td>Most AGVs and AMRs, multi-shift duty</td></tr>
<tr><td><strong>Direct-drive hub BLDC</strong></td><td>No brushes or gears</td><td>Smooth and quiet</td><td>~13 Nm RMS, 36 Nm peak at the wheel</td><td>Light, quiet AMRs</td></tr>
<tr><td><strong>Geared PMDC</strong></td><td>Brush inspection</td><td>Good with encoder</td><td>Similar torque, simpler controller</td><td>Low-duty, cost-sensitive carts</td></tr>
<tr><td><strong>Integrated drive unit</strong></td><td>Depends on design</td><td>Good</td><td>Traction plus steering motor</td><td>Heavy AGVs and tuggers</td></tr>
</tbody>
</table>
</div>

<p>For most builders, the <strong>AGV BLDC motor</strong> with a planetary gearbox is the default: brush-free for multi-shift work, efficient on battery power and precise with an encoder. A <strong>DC motor for an AGV</strong>, meaning a brushed PMDC gear motor, still makes sense for low-duty carts with simple controllers.</p>

<h3>What the AGV Motor Controller Must Do</h3>

<p>An <strong>AGV motor controller</strong> should provide closed-loop speed and torque control from halls or an encoder, programmable current and acceleration limits, handling of regenerated energy, a brake-release output, temperature and fault monitoring, a link to the vehicle computer and, where the risk assessment requires it, a safe torque-off input.</p>

<hr/>

<h2>Integrator Specification Checklist</h2>

<ul>
<li><strong>Vehicle:</strong> payload and empty mass, drive layout, wheel diameter and material, share of weight on drive wheels.</li>
<li><strong>Mission:</strong> maximum speed, acceleration, steepest ramp, docking speed and accuracy, and a typical cycle with dwell times.</li>
<li><strong>Electrical:</strong> battery voltage range and chemistry, controller model or its interface and current limits.</li>
<li><strong>Motor requirement:</strong> RMS and peak torque with duration, speed, gear ratio and gear type.</li>
<li><strong>Brake and feedback:</strong> static and dynamic brake torque, release voltage, hall or encoder resolution.</li>
<li><strong>Environment:</strong> ambient temperature, IP rating, floor contamination, wash-down needs.</li>
</ul>

<p>Send this list to <a href="/contact-us/">our engineering team</a> and we will return a motor, gearbox, brake and encoder proposal with the torque check worked out.</p>

<hr/>

<h2>Globe Scott Drive Motors for AGVs and AMRs</h2>

<p>Our <a href="/products-bldc-motors/">G-BLDC 57/80 series BLDC motors</a> are built for this duty: 12&ndash;48 V DC, 30&ndash;400 W continuous S1, 3,000 rpm rated, 0.10&ndash;1.30 Nm continuous with peaks up to 3.80 Nm, three 120&deg; hall sensors as standard with an optional incremental encoder, IP54 standard (IP65 optional) and Class F insulation. The worked example's 0.9 Nm continuous and 2.0 Nm peak sit in the upper part of that range. Options include planetary or spur gearboxes, fail-safe electromagnetic brakes and IP67 connectors. Heavier AGVs and tuggers move to the G-BLDC 86/110 series (48 V and above, 500&ndash;3,500 W, 1.6&ndash;11.2 Nm continuous). Every motor is surge and hi-pot tested and dynamometer checked at our Killa Pardi, Gujarat plant.</p>

<hr/>

<h2>Frequently Asked Questions (FAQ)</h2>

<h3>Q1. How do you calculate the motor size for an AGV?</h3>
<p>Add the wheel forces for each part of the mission: rolling resistance (Crr × m × g), gradient (m × g × sin θ) and acceleration (about 1.05 × m × a). Convert each to motor torque with T = F × r ÷ (drive wheels × gear ratio × gear efficiency), then size the motor on <strong>RMS torque</strong> over the cycle for heating and on the hardest segment for peak. In our 750 kg example that gives 0.74 Nm RMS and 1.98 Nm peak per motor through a 20:1 gearbox.</p>

<h3>Q2. Which motor is best for an AGV, BLDC or DC?</h3>
<p>For most AGVs and AMRs a <strong>geared BLDC motor</strong> is best: no brushes to wear on continuous shifts, efficient battery use and smooth low-speed control with an encoder. A geared PMDC motor remains an economical option for low-duty carts with simple controllers. Direct-drive hub BLDC motors suit light, quiet AMRs, but need much more torque at the wheel and are larger.</p>

<h3>Q3. What is the difference between AGV and AMR motors?</h3>
<p>The motors are sized the same way. AMRs navigate by mapping their surroundings and often run among people, so they put more weight on smooth low-speed control, high-resolution encoders for odometry and quiet running. Traditional AGVs follow fixed paths and can often use hall-sensor feedback. Both need fail-safe brakes and controllers that support the safety functions identified in the risk assessment.</p>

<h3>Q4. Should an AGV use 24 V or 48 V?</h3>
<p>Use <strong>48 V</strong> when each drive motor needs a few hundred watts or more, or cables are long: at the same power the current halves and cable losses fall to a quarter. In our example peak battery current is about 43 A at 24 V and 22 A at 48 V. 24 V remains practical for small AMRs with modest power and short cable runs.</p>

<h3>Q5. Do AGV drive motors need a brake?</h3>
<p>Yes. A fail-safe, spring-applied electromagnetic brake holds the vehicle when power is removed, on ramps and after emergency stops. Size it for static holding with a safety factor of about two (1.8 Nm per motor in our 5 % ramp example) and check dynamic torque for stopping a loaded vehicle downhill (about 2.6 Nm per motor at 1.0 m/s²). Braking force is still limited by wheel grip on wet or dusty floors.</p>

<h3>Q6. What should an AGV motor controller provide?</h3>
<p>It should provide closed-loop speed and torque control from hall sensors or an encoder, programmable current and acceleration limits, handling of regenerated energy, a brake-release output, temperature and fault monitoring, and a communication link to the vehicle computer. Where the risk assessment calls for it, it should also offer a <strong>safe torque-off</strong> input.</p>

<hr/>

<h2>Conclusion and Engineering Next Steps</h2>

<p>AGV motor selection is a duty-cycle problem. Define the mission, calculate force and torque for each segment, choose the gear ratio from top speed, size the continuous rating on RMS torque and the peak on the loaded ramp start, then check traction, battery current, brake torque and feedback resolution. The worked example shows that a 750 kg AGV needs only a 300 W-class geared BLDC per wheel, provided the gearing, brake and encoder are right.</p>

<p>If you are building or upgrading an AGV or AMR, share your mission profile through our <a href="/contact-us/">engineering enquiry page</a>.</p>

<div class="wp-block-columns are-vertically-aligned-center mr-top" style="background: #f8f9fa; border: 1px solid #dee2e6; border-radius: 8px; padding: 25px; margin: 30px 0;">
<div class="wp-block-column is-vertically-aligned-center" style="flex-basis:66.66%">
<h3 class="has-text-align-center" style="margin-top: 0;"><strong>Sizing Drive Motors for an AGV or AMR?</strong></h3>
<p style="margin-bottom: 0;">Send us your payload, vehicle mass, wheel size, drive layout, top speed, acceleration, steepest ramp, docking accuracy, battery voltage and duty cycle. Globe Scott engineers will size the geared BLDC motor, brake and encoder, and return the peak, RMS and brake torque checks for your vehicle.</p>
</div>
<div class="wp-block-column is-vertically-aligned-center text-center" style="flex-basis:33.33%">
<div class="wp-block-buttons">
<div class="wp-block-button is-style-outline cubutton"><a class="wp-block-button__link has-black-color has-white-background-color has-text-color has-background" href="/contact-us/" style="font-weight: 700; padding: 12px 24px; border: 2px solid #0056b3; background-color: #0056b3; color: white;">Consult Our Engineers</a></div>
</div>
</div>
</div>

<div class="tags-list">
<strong>Tags:</strong> AGV Motor, AMR, BLDC Motors, Geared Motors, Motor Sizing, Globe Scott Motors
</div>

</div>
</article>

<div class="post-navigation">
<div class="row no-gutters">
<div class="col-md-6">
<div class="post-previous">
<a class="single-post-nav" href="/blog/solar-pump-motor-ac-or-dc-bldc/">
<h4 class="post-title">Solar Pump Motor: AC or DC? BLDC vs Induction for Solar Water Pumps</h4>
<h3 class="post-nav-title icon-left"><i class="fa fa-long-arrow-left"></i> Previous Post</h3>
</a>
</div>
</div>
<div class="col-md-6">
<div class="post-next">
<a class="single-post-nav" href="/blog/hospital-bed-motor-linear-actuator-guide/">
<h4 class="post-title">Hospital Bed Motors and Linear Actuators: How to Choose a Reliable Drive</h4>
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
<li><a href="/blog/electric-motors-for-material-handling-equipment-types-selection/">Motors for Material Handling Equipment</a></li>
<li><a href="/blog/motor-position-control-selection-guide/">Motor Position Control Selection Guide</a></li>
<li><a href="/blog/hall-sensor-vs-sensorless-bldc-motor/">Hall Sensor vs Sensorless BLDC Motors</a></li>
<li><a href="/blog/planetary-gear-motor-working-ratios-selection/">Planetary Gear Motor Ratios &amp; Selection</a></li>
<li><a href="/blog/dc-motor-electromagnetic-brake-sizing-wiring/">Electromagnetic Brake Sizing &amp; Wiring</a></li>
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
          <h3 id="gsmModalTitle" class="gsm-modal-title">AGV Drive Motor Sizing Worksheet</h3>
          <p class="gsm-modal-subtitle">Size AGV and AMR drive motors in six steps, from mission profile and wheel forces to RMS torque, battery current, brake torque and feedback.</p>
        </div>

        <ul class="gsm-modal-perks">
          <li><i class="fa fa-check-circle"></i> <span><strong>Mission-Profile Table:</strong> Segment forces, motor torque and durations with fill-in lines</span></li>
          <li><i class="fa fa-check-circle"></i> <span><strong>RMS &amp; Peak Torque Method:</strong> Gear ratio, RMS calculation, traction and battery current checks</span></li>
          <li><i class="fa fa-check-circle"></i> <span><strong>Brake &amp; Spec Checklist:</strong> Static and dynamic brake torque, encoder resolution and integrator spec</span></li>
        </ul>

        <form id="gsmLeadMagnetForm" accept-charset="UTF-8" action="https://app.formester.com/forms/4YfTiyKIi/submissions" method="POST" onsubmit="handleLeadMagnetSubmit(event)" novalidate>
          <input type="hidden" name="source" value="AGV Motor Selection Guide Lead Magnet">
          <input type="hidden" name="lead_magnet" value="AGV Drive Motor Sizing Worksheet">
          <input type="hidden" name="page_url" value="https://www.globescott.net/blog/agv-motor-selection-sizing-guide/">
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
        <h3 class="gsm-modal-title" style="color: #0b2545;">Your AGV Motor Sizing Worksheet is Ready!</h3>
        <p class="gsm-modal-subtitle" style="margin-bottom: 25px;">Thank you for registering. You can download the AGV Drive Motor Sizing Worksheet immediately below.</p>

        <a id="gsmDownloadLink" href="/wp-content/uploads/2026/12/agv-drive-motor-sizing-worksheet.pdf" class="gsm-submit-btn" style="text-decoration: none; display: inline-flex; justify-content: center; align-items: center; gap: 8px;" download>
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
