<?php
$current_page     = 'hall-sensor-vs-sensorless-bldc-motor';
$canonical_path   = 'blog/hall-sensor-vs-sensorless-bldc-motor/';
$page_title       = 'Hall Sensor in BLDC Motor vs Sensorless | Globe Scott Motors';
$meta_description = 'How a hall sensor in BLDC motor control sets commutation, where sensorless start-up fails, plus a decision table for fans, pumps, EVs and AGVs.';
$og_image         = 'https://www.globescott.net/wp-content/uploads/2026/12/hall-sensor-vs-sensorless-bldc-motor.jpg';
$body_class       = 'post-template-default single single-post postid-2454 single-format-standard wpb-js-composer js-comp-ver-6.1 vc_responsive';

$extra_head_content = <<<'GSMJSONLD'
<script type="application/ld+json">
{
  "@context": "https://schema.org",
  "@graph": [
    {
      "@type": "BlogPosting",
      "@id": "https://www.globescott.net/blog/hall-sensor-vs-sensorless-bldc-motor/#article",
      "isPartOf": {
        "@id": "https://www.globescott.net/blog/hall-sensor-vs-sensorless-bldc-motor/"
      },
      "mainEntityOfPage": {
        "@id": "https://www.globescott.net/blog/hall-sensor-vs-sensorless-bldc-motor/"
      },
      "headline": "Hall Sensor vs Sensorless BLDC Motor: How Each Works and Which to Choose",
      "name": "Hall Sensor vs Sensorless BLDC Motor: How Each Works and Which to Choose",
      "description": "How a hall sensor in BLDC motor control sets commutation, where sensorless start-up fails, plus a decision table for fans, pumps, EVs and AGVs.",
      "url": "https://www.globescott.net/blog/hall-sensor-vs-sensorless-bldc-motor/",
      "datePublished": "2026-12-08",
      "dateModified": "2026-12-08",
      "inLanguage": "en-IN",
      "articleSection": "BLDC Motors, Motor Control, Engineering",
      "keywords": "hall sensor in bldc motor, sensorless bldc motor, sensorless bldc motor controller, bldc hall sensor vs encoder, hall sensor bldc motor control, how hall sensor works in bldc motor, bldc motor hall sensor wiring, six-step commutation, back-emf zero crossing",
      "wordCount": 2821,
      "image": {
        "@id": "https://www.globescott.net/blog/hall-sensor-vs-sensorless-bldc-motor/#primaryimage"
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
      "@id": "https://www.globescott.net/blog/hall-sensor-vs-sensorless-bldc-motor/#primaryimage",
      "url": "https://www.globescott.net/wp-content/uploads/2026/12/hall-sensor-vs-sensorless-bldc-motor.jpg",
      "contentUrl": "https://www.globescott.net/wp-content/uploads/2026/12/hall-sensor-vs-sensorless-bldc-motor.jpg",
      "width": 1200,
      "height": 675,
      "caption": "Hall-effect sensors and sensorless back-EMF detection compared for BLDC motor commutation."
    },
    {
      "@type": "BreadcrumbList",
      "@id": "https://www.globescott.net/blog/hall-sensor-vs-sensorless-bldc-motor/#breadcrumb",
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
          "name": "Hall Sensor vs Sensorless BLDC",
          "item": "https://www.globescott.net/blog/hall-sensor-vs-sensorless-bldc-motor/"
        }
      ]
    },
    {
      "@type": "FAQPage",
      "@id": "https://www.globescott.net/blog/hall-sensor-vs-sensorless-bldc-motor/#faq",
      "mainEntity": [
        {
          "@type": "Question",
          "name": "What is the function of a hall sensor in a BLDC motor?",
          "acceptedAnswer": {
            "@type": "Answer",
            "text": "A hall sensor in a BLDC motor detects the polarity of the rotor magnets so the controller knows which 60-electrical-degree sector the rotor is in and which two windings to energise next. Three sensors give six valid codes per electrical revolution, so the motor commutates correctly from standstill with full starting torque."
          }
        },
        {
          "@type": "Question",
          "name": "Can a BLDC motor run without hall sensors?",
          "acceptedAnswer": {
            "@type": "Answer",
            "text": "Yes. A sensorless BLDC motor controller detects the back-EMF zero crossing on the unpowered phase and commutates 30 electrical degrees later. Back-EMF is proportional to speed, so it starts the motor with an open-loop ramp and runs closed-loop only above a minimum speed, which suits fans and pumps better than loads needing torque at standstill."
          }
        },
        {
          "@type": "Question",
          "name": "Which is better, a sensored or a sensorless BLDC motor?",
          "acceptedAnswer": {
            "@type": "Answer",
            "text": "Neither in general. Hall sensors are better when the motor must start under full load, run very slowly or never twitch backwards, as in traction, AGVs and actuators. Sensorless control is better for fans, blowers and centrifugal pumps that start light and run fast, because it removes three sensors and five wires."
          }
        },
        {
          "@type": "Question",
          "name": "What is the difference between a BLDC hall sensor and an encoder?",
          "acceptedAnswer": {
            "@type": "Answer",
            "text": "Hall sensors give six states per electrical revolution, enough for commutation only: 15 degrees of shaft rotation on an 8-pole motor. A 1,000-line incremental encoder read in quadrature gives 4,000 counts per revolution, so encoders are used for positioning and smooth low-speed control, usually alongside the halls."
          }
        },
        {
          "@type": "Question",
          "name": "How do I test the hall sensors of a BLDC motor?",
          "acceptedAnswer": {
            "@type": "Answer",
            "text": "Isolate the power stage, then supply the hall circuit with 5 V and pull-up resistors. Turn the shaft slowly by hand and check that each output switches cleanly between near 0 V and the pull-up voltage, that a 120-degree motor shows six codes and never 000 or 111, and that the code changes six times per pole pair per revolution."
          }
        },
        {
          "@type": "Question",
          "name": "What is the difference between 60 degree and 120 degree hall sensor spacing?",
          "acceptedAnswer": {
            "@type": "Answer",
            "text": "With 120-degree spacing the codes 000 and 111 never occur, so controllers treat them as faults. With 60-degree spacing, 000 and 111 are valid while 010 and 101 never occur. A controller set for the wrong spacing trips or runs rough; use its 60/120 setting, or invert the middle sensor of a 60-degree set."
          }
        }
      ]
    },
    {
      "@type": "WebPage",
      "@id": "https://www.globescott.net/blog/hall-sensor-vs-sensorless-bldc-motor/",
      "url": "https://www.globescott.net/blog/hall-sensor-vs-sensorless-bldc-motor/",
      "name": "Hall Sensor in BLDC Motor vs Sensorless | Globe Scott Motors",
      "description": "How a hall sensor in BLDC motor control sets commutation, where sensorless start-up fails, plus a decision table for fans, pumps, EVs and AGVs.",
      "inLanguage": "en-IN",
      "isPartOf": {
        "@id": "https://www.globescott.net/#website"
      },
      "breadcrumb": {
        "@id": "https://www.globescott.net/blog/hall-sensor-vs-sensorless-bldc-motor/#breadcrumb"
      },
      "primaryImageOfPage": {
        "@id": "https://www.globescott.net/blog/hall-sensor-vs-sensorless-bldc-motor/#primaryimage"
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
<h1>Hall Sensor vs Sensorless BLDC Motor: How Each Works and Which to Choose</h1>
<nav aria-label="breadcrumb">
<ol class="breadcrumb justify-content-center"><li class="breadcrumb-item"><a class="home" href="/">Home</a></li><li class="breadcrumb-item"><a href="/blog/">Blog</a></li><li class="breadcrumb-item active" aria-current="page">Hall Sensor vs Sensorless BLDC</li></ol> </nav>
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
<article class="post-2454 post type-post status-publish format-standard has-post-thumbnail hentry category-bldc-motors category-motor-control category-engineering tag-hall-sensor tag-sensorless-bldc tag-bldc-motors tag-motor-control tag-encoders tag-globe-scott-motors" id="post-2454">

<img alt="Hall sensor in BLDC motor stator compared with sensorless back-EMF commutation for brushless DC drives" class="img-fluid full-thumb-img" src="/wp-content/uploads/2026/12/hall-sensor-vs-sensorless-bldc-motor.jpg" width="1200" height="675" loading="eager" fetchpriority="high"/>

<div class="blog-meta-info mb-15">
<ul>
<li><i class="fa fa-user-o"></i>GLOBE SCOTT MOTORS</li>
<li><i aria-hidden="true" class="fa fa-area-chart"></i>BLDC Motors, Motor Control, Engineering</li>
<li><i class="fa fa-comment-o"></i>0 Comments</li>
</ul>
</div>

<div class="blog-inner-blog">

<p>The job of a <strong>hall sensor in BLDC motor</strong> control is easy to state: tell the controller which pair of windings to energise next. With no commutator, something must report rotor position six times per electrical revolution: three hall-effect switches on the stator, or a sensorless controller reading the voltage the magnets induce in the unpowered winding.</p>

<p>Both methods work, but they fail in different places. Choose the wrong one and the drive will not start under load, stutters at crawl speed, or carries a cable it never needed. This guide covers the hall truth table and the 60&deg;/120&deg; spacing trap, where sensorless detection gives up, a decision table by application and a hall test with pass/fail values. For brushless basics, see <a href="/what-is-bldc-motor/">what a BLDC motor is and how it works</a>.</p>

<div class="alert alert-info gsm-quick-summary" style="background-color: #f0f7fd; border-left: 4px solid #0056b3; padding: 15px; margin: 25px 0;">
<strong>Quick Summary:</strong> Six-step commutation only needs to know which of six 60&deg; electrical sectors the rotor is in. Hall sensors report this from standstill, giving full starting torque and good low-speed control at the cost of three sensors and five extra wires. Sensorless control reads the back-EMF zero crossing on the floating phase, but back-EMF is proportional to speed, so it starts in open loop and works only above a minimum speed. Use sensorless for fans, blowers and centrifugal pumps, halls for traction, AGVs and actuators that start loaded, and add an encoder when position matters.
</div>

<h2>Six-Step Commutation: What the Controller Needs to Know</h2>

<p>A three-phase BLDC motor driven by six-step (trapezoidal) commutation energises two phases at a time: one connected to the positive rail, one to the negative, and the third left floating. Every 60 electrical degrees the controller moves to the next pair, so the stator field steps ahead of the rotor and keeps pulling it round. Six steps make one electrical revolution.</p>

<p>Electrical and mechanical angles differ by the number of pole pairs, \( p \):</p>

<div class="gsm-equation">\[ \theta_e = p \, \theta_m, \qquad \text{commutations per shaft revolution} = 6p \]</div>

<p>An 8-pole motor (\( p = 4 \)) therefore commutates 24 times per shaft revolution, once every 15&deg;. The controller needs only the sector, not a precise angle, which is why three digital sensors are enough and why a controller can also manage with none.</p>

<hr/>

<h2>How a Hall Sensor Works in a BLDC Motor</h2>

<p>A hall-effect IC produces a voltage when magnetic flux passes through it. Commutation sensors are normally latches: the output switches when a north pole passes and holds until a south pole arrives. Mounted where they see the rotor magnets, each gives a square wave that is high for 180 electrical degrees and low for 180.</p>

<p>Many motor hall circuits run from a 5 V supply provided by the controller and use open-drain outputs, so the controller needs a pull-up resistor on each signal. Texas Instruments' brief on <a href="https://www.ti.com/document-viewer/lit/html/SLVAEG3" target="_blank" rel="noopener">hall position sensing for BLDC motors</a> notes that push-pull outputs avoid the pull-up, while open-drain outputs let the logic level differ from the sensor supply. A typical harness has five wires: +5 V, 0 V and signals Ha, Hb and Hc.</p>

<h3>The 120&deg; Hall Truth Table</h3>

<p>With the three sensors 120 electrical degrees apart, the outputs form a 3-bit code that changes one bit at a time and takes six of the eight possible values. Each code maps to one commutation step. A typical sequence for one direction of rotation is:</p>

<div class="table-responsive">
<table class="table table-bordered table-striped" style="margin: 20px 0;">
<thead>
<tr style="background-color: #212529; color: #fff;">
<th>Electrical Sector</th><th>Hall Code (Ha Hb Hc)</th><th>Phase to +DC</th><th>Phase to &minus;DC</th><th>Floating Phase</th>
</tr>
</thead>
<tbody>
<tr><td><strong>0&ndash;60&deg;</strong></td><td>1 0 1</td><td>A</td><td>B</td><td>C</td></tr>
<tr><td><strong>60&ndash;120&deg;</strong></td><td>1 0 0</td><td>A</td><td>C</td><td>B</td></tr>
<tr><td><strong>120&ndash;180&deg;</strong></td><td>1 1 0</td><td>B</td><td>C</td><td>A</td></tr>
<tr><td><strong>180&ndash;240&deg;</strong></td><td>0 1 0</td><td>B</td><td>A</td><td>C</td></tr>
<tr><td><strong>240&ndash;300&deg;</strong></td><td>0 1 1</td><td>C</td><td>A</td><td>B</td></tr>
<tr><td><strong>300&ndash;360&deg;</strong></td><td>0 0 1</td><td>C</td><td>B</td><td>A</td></tr>
</tbody>
</table>
</div>

<p>The phase pairs depend on how the sensors are aligned to the windings, so treat this as the pattern, not a wiring diagram; your motor's datasheet table is the one that counts. Two codes never appear: 000 and 111. A controller that sees either has lost a sensor, its supply or a pull-up, so they act as a built-in fault flag. To reverse, the controller swaps the positive and negative phase for each code.</p>

<h3>The 60&deg; Versus 120&deg; Spacing Trap</h3>

<p>Some motors place the sensors 60 electrical degrees apart. The valid codes then become 100, 110, 111, 011, 001 and 000, while 010 and 101 never occur. On a controller set for 120&deg; spacing, the legitimate 000 and 111 states read as faults, so it trips or runs rough.</p>

<p>Many controllers have a 60/120 setting. Where yours does not, inverting the middle sensor of a 60&deg; set converts its sequence into a valid 120&deg; one. Confirm the spacing on the datasheet first, then verify with the hand-rotation test below.</p>

<h3>Placing the Sensors on the Stator</h3>

<p>The mechanical spacing depends on pole count: \( \theta_m = 120^\circ / p \), or that angle plus any multiple of \( 360^\circ / p \). On an 8-pole motor the sensors can sit 30&deg; apart, or 120&deg; apart (480 electrical degrees, the same pattern). Every mechanical degree of placement error becomes \( p \) electrical degrees of commutation error, raising current ripple and heat, so sensor position is fixed in production and checked against the back-EMF waveform.</p>

<hr/>

<h2>How a Sensorless BLDC Motor Controller Finds the Rotor</h2>

<p>A <strong>sensorless BLDC motor</strong> drive uses the motor as its own sensor. In each sector one phase floats, carrying the back-EMF induced by the magnets. That back-EMF crosses the neutral voltage midway between two commutations, as Texas Instruments describes in its <a href="https://www.ti.com/document-viewer/lit/html/SLVA654B/sensorless-control-slva654761" target="_blank" rel="noopener">sensorless BLDC control note</a>. Commutations are 60 electrical degrees apart, so the controller detects the zero crossing and commutates 30 electrical degrees later.</p>

<h3>Why Back-EMF Disappears at Low Speed</h3>

<p>Back-EMF is proportional to speed, \( E = K_e \, \omega \), as our guide to <a href="/blog/back-emf-dc-motor-formula-significance/">back-EMF in DC motors</a> explains. Take an illustrative 48 V motor whose phase back-EMF is about 20 V at its rated 3,000 rpm:</p>

<div class="table-responsive">
<table class="table table-bordered table-hover" style="margin: 25px 0;">
<thead style="background-color: #0056b3; color: white;">
<tr><th>Speed</th><th>Share of Rated Speed</th><th>Phase Back-EMF</th><th>Zero-Crossing Detection</th></tr>
</thead>
<tbody>
<tr><td><strong>3,000 rpm</strong></td><td>100 %</td><td>20 V</td><td>Clean, steep crossing</td></tr>
<tr><td><strong>1,500 rpm</strong></td><td>50 %</td><td>10 V</td><td>Reliable</td></tr>
<tr><td><strong>300 rpm</strong></td><td>10 %</td><td>2 V</td><td>Marginal: sensitive to PWM noise and filter delay</td></tr>
<tr><td><strong>150 rpm</strong></td><td>5 %</td><td>1 V</td><td>Comparable to switching noise and diode drops</td></tr>
<tr><td><strong>0 rpm</strong></td><td>0 %</td><td>0 V</td><td>Nothing to detect</td></tr>
</tbody>
</table>
</div>

<p>This is why sensorless drives quote a minimum speed: NXP's six-step reference design in <a href="https://www.nxp.com/docs/en/application-note/AN4548.pdf" target="_blank" rel="noopener">application note AN4548</a> specifies 5&ndash;10 % to 100 % of nominal speed.</p>

<h3>The Start-Up Problem</h3>

<p>At standstill there is no back-EMF, so a sensorless controller starts in three stages: it aligns the rotor by energising a fixed phase pattern, ramps the commutation frequency in open loop like a stepper, and hands over to back-EMF detection once the signal is large enough. With a fan or centrifugal pump the hand-over is invisible.</p>

<p>With a heavy starting load it is fragile. If load torque exceeds what the open-loop current can produce, the rotor falls behind the ramp and the controller must retry. Alignment can also turn the rotor backwards by up to half an electrical revolution, unacceptable on a conveyor, a door or a vehicle on a slope.</p>

<div style="background: #fff3cd; border: 1px solid #ffeeba; padding: 15px; border-radius: 6px; margin: 20px 0;">
<strong>Field Rule of Thumb:</strong><br/>
If the load needs full torque from standstill, or runs for long periods below about 10 % of rated speed, specify hall sensors or an encoder. For a fan, blower or centrifugal pump that starts light and runs fast, sensorless is usually the cleaner choice.
</div>

<hr/>

<h2>Hall Sensor BLDC Motor Control With FOC vs Sensorless Observers</h2>

<p>Field-oriented control (FOC) drives sinusoidal currents for lower torque ripple and noise, and needs a continuous rotor angle rather than six sectors. With halls, the controller interpolates between edges using measured speed; this works once the motor turns steadily and degrades near standstill, where edges arrive too slowly. Many drives start in six-step on the halls and blend into FOC as speed rises.</p>

<p>Sensorless FOC replaces the halls with an observer, a software model of the motor that estimates the angle from measured currents and voltages. Because the estimate still depends on back-EMF, it also needs a start-up routine and a minimum speed. Signal-injection methods can find the angle at standstill in motors with magnetic saliency, but add tuning effort and audible noise.</p>

<hr/>

<h2>Hall Sensor in BLDC Motor Drives vs Sensorless: Comparison Table</h2>

<div class="table-responsive">
<table class="table table-bordered table-striped" style="margin: 20px 0;">
<thead>
<tr style="background-color: #212529; color: #fff;">
<th>Criterion</th><th>Hall-Sensored</th><th>Sensorless</th><th>Encoder (with or without halls)</th>
</tr>
</thead>
<tbody>
<tr><td><strong>Torque from standstill</strong></td><td>Full rated and peak torque from zero speed</td><td>Limited by the open-loop start; may fail under heavy load</td><td>Full torque from zero speed</td></tr>
<tr><td><strong>Low-speed running</strong></td><td>Good to a few rpm in six-step; smoother with FOC</td><td>Not below the minimum speed</td><td>Excellent, including holding position</td></tr>
<tr><td><strong>Start-up</strong></td><td>Immediate, correct direction</td><td>Alignment and ramp; possible reverse twitch</td><td>Immediate</td></tr>
<tr><td><strong>Cabling</strong></td><td>Five extra conductors</td><td>Three phase leads only</td><td>Extra conductors, often shielded</td></tr>
<tr><td><strong>Reliability exposure</strong></td><td>Hall ICs and connector exposed to heat and moisture</td><td>Fewest parts in the motor</td><td>Optical types dislike contamination</td></tr>
<tr><td><strong>Best fit</strong></td><td>Traction, AGVs, actuators, high starting torque</td><td>Fans, blowers, centrifugal pumps, long cable runs</td><td>Positioning, servo axes, very smooth crawl speeds</td></tr>
</tbody>
</table>
</div>

<!-- In-Content Lead Magnet Callout Card -->
<div class="gsm-lead-magnet-callout" style="background: linear-gradient(135deg, #0b2545 0%, #134074 100%); color: #ffffff; border-radius: 10px; padding: 25px 30px; margin: 35px 0; box-shadow: 0 10px 25px rgba(11, 37, 69, 0.15); display: flex; flex-wrap: wrap; align-items: center; justify-content: space-between; gap: 20px;">
<div style="flex: 1 1 320px;">
<span style="display: inline-block; background: #eef4f8; color: #0b2545; font-size: 12px; font-weight: 700; text-transform: uppercase; letter-spacing: 0.8px; padding: 4px 10px; border-radius: 4px; margin-bottom: 10px;">&#9889; Free Engineering Resource</span>
<h3 style="color: #ffffff; margin: 0 0 8px 0; font-size: 22px; font-weight: 700;">Download the BLDC Feedback Selection Checklist</h3>
<p style="color: #d0e1fd; font-size: 14.5px; margin: 0; line-height: 1.5;">A printable checklist for choosing hall, sensorless or encoder feedback, with hall wiring tests, pass/fail values and a decision table by application.</p>
</div>
<div style="flex: 0 0 auto;">
<button type="button" onclick="openLeadMagnetModal()" class="btn" style="background: #ffaa00; color: #111; font-weight: 700; font-size: 15px; padding: 12px 24px; border-radius: 6px; border: none; cursor: pointer; display: inline-flex; align-items: center; gap: 8px; box-shadow: 0 4px 14px rgba(255, 170, 0, 0.35); transition: transform 0.2s, background 0.2s;">
<i class="fa fa-file-pdf-o" style="font-size: 17px;"></i> Download Free PDF
</button>
</div>
</div>

<hr/>

<h2>Decision Guide: Which Feedback for Which Application</h2>

<div class="table-responsive">
<table class="table table-bordered table-hover" style="margin: 25px 0;">
<thead style="background-color: #0056b3; color: white;">
<tr><th>Application</th><th>Load at Start</th><th>Recommended Feedback</th><th>Reason</th></tr>
</thead>
<tbody>
<tr><td><strong>Ceiling, commercial and HVAC fans</strong></td><td>Light; fan torque rises with speed squared</td><td>Sensorless</td><td>Starts easily, fewer parts in a warm motor, no hall wiring</td></tr>
<tr><td><strong>Centrifugal and solar pumps</strong></td><td>Light to moderate</td><td>Sensorless, usually</td><td>No hall cable down a borewell; the controller manages start-up</td></tr>
<tr><td><strong>E-rickshaws, carts, EV traction</strong></td><td>Full load, often on a slope</td><td>Hall sensors</td><td>Hill starts with passengers need rated torque at zero rpm</td></tr>
<tr><td><strong>AGVs and AMRs</strong></td><td>Full load, frequent stops</td><td>Halls plus encoder</td><td>Halls for commutation, encoder for odometry and docking accuracy</td></tr>
<tr><td><strong>Actuators, hospital beds, doors</strong></td><td>Breakaway load from rest</td><td>Hall sensors</td><td>Breakaway torque and no reverse twitch</td></tr>
<tr><td><strong>Indexing and positioning axes</strong></td><td>Varies</td><td>Encoder</td><td>Halls give only 6p positions per revolution</td></tr>
</tbody>
</table>
</div>

<p>Traction decides itself: an e-rickshaw stopped on a ramp with passengers needs rated torque at zero rpm, exactly where a sensorless controller has no signal. Our <a href="/blog/agv-motor-selection-sizing-guide/">AGV motor sizing guide</a> applies the same logic to warehouse vehicles, and our guide on <a href="/blog/how-to-select-bldc-motor-industrial-applications/">selecting a BLDC motor for industrial applications</a> covers voltage, power and duty.</p>

<p>Our <a href="/products-bldc-motors/">G-BLDC brushless motors</a> (12&ndash;310 V DC, 30&ndash;3,500 W) offer hall sensors or optical encoders as options, so feedback can be matched to the load. If your application sits between rows, <a href="/contact-us/">send us the start load, speed range and duty cycle</a> and our engineers will recommend the feedback and controller pairing.</p>

<div style="background: #e8f4f8; border: 1px solid #bee5eb; padding: 15px; border-radius: 6px; margin: 20px 0;">
<strong>Design Guidance:</strong><br/>
Write the feedback into the purchase specification: hall spacing, supply voltage, output type, connector pin-out and cable length. For a sensorless drive, state the starting torque and lowest continuous speed it must achieve, and test both on the real load.
</div>

<hr/>

<h2>BLDC Motor Hall Sensor Wiring and Fault Diagnosis</h2>

<p>When a sensored drive misbehaves, check the five hall wires early. Before touching any connector, isolate and lock out the supply; on battery systems disconnect the pack and let the controller's capacitors discharge.</p>

<h3>Hand-Rotation Test With Pass/Fail Values</h3>

<ol>
<li><strong>Supply:</strong> Power only the hall circuit, from the controller with its power stage disabled and phase leads disconnected, or from a bench 5 V supply with a pull-up (for example 4.7 k&Omega;) on each signal. Pass: 4.75&ndash;5.25 V at the motor connector for a 5 V system.</li>
<li><strong>Each output:</strong> Turn the shaft slowly by hand and measure Ha, Hb and Hc to 0 V. Pass: each switches cleanly between below about 0.5 V and close to the pull-up voltage. Stuck high usually means an open sensor or broken wire; stuck low, a shorted output or missing supply; a drifting level, a missing pull-up.</li>
<li><strong>Sequence:</strong> Pass for a 120&deg; motor: six codes in the datasheet order, never 000 or 111.</li>
<li><strong>Edge count:</strong> The code should change \( 6p \) times per shaft revolution, 24 times on an 8-pole motor. Fewer changes indicate a dead sensor.</li>
<li><strong>Alignment (bench):</strong> Spin the motor externally and compare each hall edge with its back-EMF waveform on an oscilloscope; a consistent offset from the datasheet indicates a shifted sensor board.</li>
</ol>

<h3>Common Hall Faults and Their Symptoms</h3>

<div class="table-responsive">
<table class="table table-bordered table-striped" style="margin: 20px 0;">
<thead>
<tr style="background-color: #212529; color: #fff;">
<th>Symptom</th><th>Likely Cause</th><th>What to Check</th>
</tr>
</thead>
<tbody>
<tr><td><strong>Jerks, vibrates and draws high current at start</strong></td><td>Hall signals in the wrong order, or wrong hall-to-phase pairing</td><td>Sequence test, then correct the wiring to the datasheet</td></tr>
<tr><td><strong>Random "hall error" trips</strong></td><td>Noise coupled from phase leads, loose connector, 60/120 setting wrong</td><td>Route hall cable separately, use twisted or shielded cable, check the setting</td></tr>
<tr><td><strong>Runs at low speed, faults at high speed</strong></td><td>Slow signal edges from weak pull-ups and long cable capacitance</td><td>Lower-value pull-ups, shorter or shielded cable</td></tr>
<tr><td><strong>Faults only when hot or after rain</strong></td><td>Hall IC near its temperature limit, moisture on the sensor board</td><td>Motor temperature, connector sealing, IP rating</td></tr>
</tbody>
</table>
</div>

<p>Never find the hall order by trial and error on a loaded machine: a wrong combination can draw stall current and move the load unexpectedly. Do it on the bench, uncoupled, with a current-limited supply.</p>

<hr/>

<h2>BLDC Hall Sensor vs Encoder: When Position Matters</h2>

<p>Hall sensors report the sector, not a servo-grade position: on an 8-pole motor they resolve 15&deg; of shaft rotation. A 1,000-line incremental encoder read in quadrature gives 4,000 counts per revolution, or 0.09&deg;, which is what indexing tables, positioning axes and smooth crawl speeds need.</p>

<p>The usual industrial arrangement keeps the halls for commutation and start-up and adds an encoder for the speed and position loops. Our <a href="/blog/motor-position-control-selection-guide/">motor position control selection guide</a> covers feedback devices, resolution at the output and backlash.</p>

<hr/>

<h2>Frequently Asked Questions (FAQ)</h2>

<h3>Q1. What is the function of a hall sensor in a BLDC motor?</h3>
<p>A hall sensor in a BLDC motor detects the polarity of the rotor magnets so the controller knows which 60-electrical-degree sector the rotor is in and which two windings to energise next. Three sensors give six valid codes per electrical revolution, so the motor commutates correctly from standstill with full starting torque.</p>

<h3>Q2. Can a BLDC motor run without hall sensors?</h3>
<p>Yes. A <strong>sensorless BLDC motor controller</strong> detects the back-EMF zero crossing on the unpowered phase and commutates 30 electrical degrees later. Back-EMF is proportional to speed, so it starts the motor with an open-loop ramp and runs closed-loop only above a minimum speed, which suits fans and pumps better than loads needing torque at standstill.</p>

<h3>Q3. Which is better, a sensored or a sensorless BLDC motor?</h3>
<p>Neither in general. Hall sensors are better when the motor must start under full load, run very slowly or never twitch backwards, as in traction, AGVs and actuators. Sensorless control is better for fans, blowers and centrifugal pumps that start light and run fast, because it removes three sensors and five wires.</p>

<h3>Q4. What is the difference between a BLDC hall sensor and an encoder?</h3>
<p>Hall sensors give six states per electrical revolution, enough for commutation only: 15 degrees of shaft rotation on an 8-pole motor. A 1,000-line incremental encoder read in quadrature gives 4,000 counts per revolution, so encoders are used for positioning and smooth low-speed control, usually alongside the halls.</p>

<h3>Q5. How do I test the hall sensors of a BLDC motor?</h3>
<p>Isolate the power stage, then supply the hall circuit with 5 V and pull-up resistors. Turn the shaft slowly by hand and check that each output switches cleanly between near 0 V and the pull-up voltage, that a 120-degree motor shows six codes and never 000 or 111, and that the code changes six times per pole pair per revolution.</p>

<h3>Q6. What is the difference between 60 degree and 120 degree hall sensor spacing?</h3>
<p>With 120-degree spacing the codes 000 and 111 never occur, so controllers treat them as faults. With 60-degree spacing, 000 and 111 are valid while 010 and 101 never occur. A controller set for the wrong spacing trips or runs rough; use its 60/120 setting, or invert the middle sensor of a 60-degree set.</p>

<hr/>

<h2>Conclusion: Choose the Feedback From the Starting Condition</h2>

<p>Hall sensors give the controller the rotor sector from standstill, so they suit any load that must start under torque, crawl or never move backwards, at the cost of three sensors and five wires that need care. Sensorless control removes all of that and works well once back-EMF is large enough, a natural fit for fans, blowers and pumps. When position matters, add an encoder. Decide from the starting condition and the lowest continuous speed, then test both on the real load.</p>

<p>If you are specifying a brushless drive, share the load, speed range and starting conditions through our <a href="/contact-us/">engineering enquiry page</a> and we will propose the motor, feedback and controller combination.</p>

<div class="wp-block-columns are-vertically-aligned-center mr-top" style="background: #f8f9fa; border: 1px solid #dee2e6; border-radius: 8px; padding: 25px; margin: 30px 0;">
<div class="wp-block-column is-vertically-aligned-center" style="flex-basis:66.66%">
<h3 class="has-text-align-center" style="margin-top: 0;"><strong>Not Sure Whether Your BLDC Drive Needs Hall Sensors?</strong></h3>
<p style="margin-bottom: 0;">Send us the supply voltage, torque, speed range, starting condition, positioning needs and cable length. Globe Scott engineers will recommend hall, sensorless or encoder feedback and a matching G-BLDC motor.</p>
</div>
<div class="wp-block-column is-vertically-aligned-center text-center" style="flex-basis:33.33%">
<div class="wp-block-buttons">
<div class="wp-block-button is-style-outline cubutton"><a class="wp-block-button__link has-black-color has-white-background-color has-text-color has-background" href="/contact-us/" style="font-weight: 700; padding: 12px 24px; border: 2px solid #0056b3; background-color: #0056b3; color: white;">Consult Our Engineers</a></div>
</div>
</div>
</div>

<div class="tags-list">
<strong>Tags:</strong> Hall Sensor, Sensorless BLDC, BLDC Motors, Motor Control, Encoders, Globe Scott Motors
</div>

</div>
</article>

<div class="post-navigation">
<div class="row no-gutters">
<div class="col-md-6">
<div class="post-previous">
<a class="single-post-nav" href="/blog/motor-hp-to-kw-watts-conversion-chart/">
<h4 class="post-title">Motor HP to kW and Watts Conversion Chart (With DC Current at 12V, 24V and 48V)</h4>
<h3 class="post-nav-title icon-left"><i class="fa fa-long-arrow-left"></i> Previous Post</h3>
</a>
</div>
</div>
<div class="col-md-6">
<div class="post-next">
<a class="single-post-nav" href="/blog/bldc-vs-induction-motor-efficiency-cost/">
<h4 class="post-title">BLDC vs Induction Motor: Efficiency, Cost and Which Is Better</h4>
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
<li><a href="/what-is-bldc-motor/">What Is a BLDC Motor and How It Works</a></li>
<li><a href="/blog/how-to-select-bldc-motor-industrial-applications/">How to Select a BLDC Motor</a></li>
<li><a href="/blog/back-emf-dc-motor-formula-significance/">Back EMF: Formula and Worked Examples</a></li>
<li><a href="/blog/motor-position-control-selection-guide/">Motor Selection for Position Control</a></li>
<li><a href="/blog/agv-motor-selection-sizing-guide/">AGV Motor Selection and Sizing</a></li>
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
          <span class="gsm-badge"><i class="fa fa-file-text-o"></i> Free Selection Checklist</span>
          <h3 id="gsmModalTitle" class="gsm-modal-title">BLDC Feedback Selection Checklist</h3>
          <p class="gsm-modal-subtitle">Decide between hall sensors, sensorless control and an encoder for your BLDC application, then verify the hall wiring before first power-up.</p>
        </div>

        <ul class="gsm-modal-perks">
          <li><i class="fa fa-check-circle"></i> <span><strong>Feedback Decision Steps:</strong> Start torque, minimum speed, positioning and cabling questions in order</span></li>
          <li><i class="fa fa-check-circle"></i> <span><strong>Hall Test Procedure:</strong> Supply, output, sequence and edge-count checks with pass/fail values</span></li>
          <li><i class="fa fa-check-circle"></i> <span><strong>Application Table:</strong> Recommended feedback for fans, pumps, traction, AGVs and actuators</span></li>
        </ul>

        <form id="gsmLeadMagnetForm" accept-charset="UTF-8" action="https://app.formester.com/forms/4YfTiyKIi/submissions" method="POST" onsubmit="handleLeadMagnetSubmit(event)" novalidate>
          <input type="hidden" name="source" value="Hall Sensor vs Sensorless BLDC Lead Magnet">
          <input type="hidden" name="lead_magnet" value="BLDC Feedback Selection Checklist">
          <input type="hidden" name="page_url" value="https://www.globescott.net/blog/hall-sensor-vs-sensorless-bldc-motor/">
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
        <h3 class="gsm-modal-title" style="color: #0b2545;">Your BLDC Feedback Checklist is Ready!</h3>
        <p class="gsm-modal-subtitle" style="margin-bottom: 25px;">Thank you for registering. You can download the BLDC Feedback Selection Checklist immediately below.</p>

        <a id="gsmDownloadLink" href="/wp-content/uploads/2026/12/bldc-feedback-selection-checklist.pdf" class="gsm-submit-btn" style="text-decoration: none; display: inline-flex; justify-content: center; align-items: center; gap: 8px;" download>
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
