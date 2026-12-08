<?php
$current_page     = 'how-to-reverse-dc-motor-direction-wiring';
$canonical_path   = 'blog/how-to-reverse-dc-motor-direction-wiring/';
$page_title       = 'How to Reverse DC Motor Direction: Wiring Guide | Globe Scott Motors';
$meta_description = 'How to reverse DC motor direction: DPDT switch and relay wiring, interlocked contactors, H-bridge drivers, shunt and series motors and BLDC, with wiring tables.';
$og_image         = 'https://www.globescott.net/wp-content/uploads/2026/12/how-to-reverse-dc-motor-direction-wiring.jpg';
$body_class       = 'post-template-default single single-post postid-2449 single-format-standard wpb-js-composer js-comp-ver-6.1 vc_responsive';

$extra_head_content = <<<'GSMJSONLD'
<script type="application/ld+json">
{
  "@context": "https://schema.org",
  "@graph": [
    {
      "@type": "BlogPosting",
      "@id": "https://www.globescott.net/blog/how-to-reverse-dc-motor-direction-wiring/#article",
      "isPartOf": {
        "@id": "https://www.globescott.net/blog/how-to-reverse-dc-motor-direction-wiring/"
      },
      "mainEntityOfPage": {
        "@id": "https://www.globescott.net/blog/how-to-reverse-dc-motor-direction-wiring/"
      },
      "headline": "How to Reverse a DC Motor's Direction: Switch, Relay and H-Bridge Wiring",
      "name": "How to Reverse a DC Motor's Direction: Switch, Relay and H-Bridge Wiring",
      "description": "How to reverse DC motor direction: DPDT switch and relay wiring, interlocked contactors, H-bridge drivers, shunt and series motors and BLDC, with wiring tables.",
      "url": "https://www.globescott.net/blog/how-to-reverse-dc-motor-direction-wiring/",
      "datePublished": "2026-12-08",
      "dateModified": "2026-12-08",
      "inLanguage": "en-IN",
      "articleSection": "Motor Control, Wiring, Engineering",
      "keywords": "how to reverse dc motor direction, dc motor forward reverse wiring, how to reverse a dc motor with one switch, dc motor wiring diagram, how to reverse a dc shunt motor, how to reverse a brushless dc motor, dc motor reversing relay",
      "wordCount": 2650,
      "image": {
        "@id": "https://www.globescott.net/blog/how-to-reverse-dc-motor-direction-wiring/#primaryimage"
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
      "@id": "https://www.globescott.net/blog/how-to-reverse-dc-motor-direction-wiring/#primaryimage",
      "url": "https://www.globescott.net/wp-content/uploads/2026/12/how-to-reverse-dc-motor-direction-wiring.jpg",
      "contentUrl": "https://www.globescott.net/wp-content/uploads/2026/12/how-to-reverse-dc-motor-direction-wiring.jpg",
      "width": 1200,
      "height": 675,
      "caption": "Forward and reverse wiring of a permanent magnet DC motor using a switch, relays and an H-bridge driver."
    },
    {
      "@type": "BreadcrumbList",
      "@id": "https://www.globescott.net/blog/how-to-reverse-dc-motor-direction-wiring/#breadcrumb",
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
          "name": "Reverse DC Motor Direction",
          "item": "https://www.globescott.net/blog/how-to-reverse-dc-motor-direction-wiring/"
        }
      ]
    },
    {
      "@type": "FAQPage",
      "@id": "https://www.globescott.net/blog/how-to-reverse-dc-motor-direction-wiring/#faq",
      "mainEntity": [
        {
          "@type": "Question",
          "name": "How do you reverse the direction of a DC motor?",
          "acceptedAnswer": {
            "@type": "Answer",
            "text": "Reverse the current through the armature relative to the field. On a permanent magnet DC motor, swap the two supply leads using a DPDT switch, a pair of changeover relays, reversing contactors or an H-bridge driver. On shunt, series and compound motors, swap only the armature leads A1 and A2. Always stop the motor before reversing."
          }
        },
        {
          "@type": "Question",
          "name": "How do I reverse a DC motor with one switch?",
          "acceptedAnswer": {
            "@type": "Answer",
            "text": "Use a centre-off DPDT switch. Connect the motor to the two common terminals, supply positive to the upper throw of pole 1 and the lower throw of pole 2, and supply negative to the remaining two throws. One position runs forward, the other reverse, and the centre position stops the motor. Pause in the centre before reversing."
          }
        },
        {
          "@type": "Question",
          "name": "Can I reverse a DC motor while it is running?",
          "acceptedAnswer": {
            "@type": "Answer",
            "text": "Only if the drive and mechanics are designed for it. Reversing a running motor adds its back-EMF to the supply: in a 24 V, 250 W example motor the current jumps to about 241 A, twice the stall current and 18 times rated current. Use a current-limited H-bridge with a ramp, or brake to a stop and then reverse."
          }
        },
        {
          "@type": "Question",
          "name": "How do you reverse a DC shunt motor?",
          "acceptedAnswer": {
            "@type": "Answer",
            "text": "Swap the armature leads A1 and A2 and leave the shunt field F1-F2 as it is. Swapping the two supply leads reverses both armature and field current, so the motor keeps turning the same way. Avoid switching the shunt field while the armature is energised, because loss of field can make the motor overspeed."
          }
        },
        {
          "@type": "Question",
          "name": "How do you reverse a brushless DC motor?",
          "acceptedAnswer": {
            "@type": "Answer",
            "text": "Use the controller's direction (DIR or F/R) input if it has one. On a sensorless controller, swapping any two of the three phase wires reverses rotation. On a hall-sensored motor, swapping two phases alone usually makes it stall or judder; swap two phases and the matching two hall signals together, or use the direction input."
          }
        },
        {
          "@type": "Question",
          "name": "What relay do I need to reverse a DC motor?",
          "acceptedAnswer": {
            "@type": "Answer",
            "text": "Use two single-pole changeover (SPDT) relays wired as a relay H-bridge, or one double-pole changeover (DPDT) relay. Choose contacts with a DC rating that covers the motor's starting current, not only its running current, and keep a dwell between forward and reverse. The two-SPDT layout cannot short the supply and brakes the motor when both relays are off."
          }
        }
      ]
    },
    {
      "@type": "WebPage",
      "@id": "https://www.globescott.net/blog/how-to-reverse-dc-motor-direction-wiring/",
      "url": "https://www.globescott.net/blog/how-to-reverse-dc-motor-direction-wiring/",
      "name": "How to Reverse DC Motor Direction: Wiring Guide | Globe Scott Motors",
      "description": "How to reverse DC motor direction: DPDT switch and relay wiring, interlocked contactors, H-bridge drivers, shunt and series motors and BLDC, with wiring tables.",
      "inLanguage": "en-IN",
      "isPartOf": {
        "@id": "https://www.globescott.net/#website"
      },
      "breadcrumb": {
        "@id": "https://www.globescott.net/blog/how-to-reverse-dc-motor-direction-wiring/#breadcrumb"
      },
      "primaryImageOfPage": {
        "@id": "https://www.globescott.net/blog/how-to-reverse-dc-motor-direction-wiring/#primaryimage"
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
<h1>How to Reverse a DC Motor's Direction: Switch, Relay and H-Bridge Wiring</h1>
<nav aria-label="breadcrumb">
<ol class="breadcrumb justify-content-center"><li class="breadcrumb-item"><a class="home" href="/">Home</a></li><li class="breadcrumb-item"><a href="/blog/">Blog</a></li><li class="breadcrumb-item active" aria-current="page">Reverse DC Motor Direction</li></ol> </nav>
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
<article class="post-2449 post type-post status-publish format-standard has-post-thumbnail hentry category-motors category-engineering tag-dc-motor-reversing tag-forward-reverse-wiring tag-h-bridge tag-pmdc-motors tag-bldc-motors tag-globe-scott-motors" id="post-2449">

<img alt="How to reverse DC motor direction with DPDT switch, relay and H-bridge wiring for a PMDC motor" class="img-fluid full-thumb-img" src="/wp-content/uploads/2026/12/how-to-reverse-dc-motor-direction-wiring.jpg" width="1200" height="675" loading="eager" fetchpriority="high"/>

<div class="blog-meta-info mb-15">
<ul>
<li><i class="fa fa-user-o"></i>GLOBE SCOTT MOTORS</li>
<li><i aria-hidden="true" class="fa fa-area-chart"></i>Motor Control, Wiring, Engineering</li>
<li><i class="fa fa-comment-o"></i>0 Comments</li>
</ul>
</div>

<div class="blog-inner-blog">

<p>Knowing <strong>how to reverse DC motor direction</strong> safely matters on every gate, barrier, actuator, conveyor and trolley that has to move both ways. On a permanent magnet DC (PMDC) motor the principle is simple: reverse the current through the armature and the shaft turns the other way. The hard part is doing it without welding relay contacts, blowing a driver or shock-loading a gearbox, because a motor reversed at full speed can draw about twice its stall current.</p>

<p>This guide gives wiring tables for a DPDT switch, a relay pair, interlocked contactors and an H-bridge driver, then covers shunt, series and compound motors, brushless DC motors, limit switches and brakes, and the mistakes behind most reversing failures.</p>

<div class="alert alert-info gsm-quick-summary" style="background-color: #f0f7fd; border-left: 4px solid #0056b3; padding: 15px; margin: 25px 0;">
<strong>Quick Summary:</strong> To reverse a PMDC motor, swap the polarity at its two terminals with a centre-off DPDT switch, two changeover relays, an interlocked contactor pair or an H-bridge driver. On wound-field motors reverse the armature only, because swapping the supply leads changes nothing. On BLDC motors use the controller's direction input, or swap two phases (plus the matching hall signals on sensored motors). Always stop or brake before reversing: reversing at speed can draw about twice the stall current.
</div>

<h2>How to Reverse DC Motor Direction: Why Polarity Sets Rotation</h2>

<p>The force on each armature conductor is:</p>

<div class="gsm-equation">\[ F = B I L \]</div>

<p>where B is the flux density from the field, I the conductor current and L its active length. In a PMDC motor the magnets fix the direction of B, so reversing the supply polarity reverses I, the force and the torque. The commutator keeps the current pattern locked to the magnet poles in either direction, so most PMDC motors run equally well both ways; some unidirectional machines use inclined brush holders and are not meant to be reversed.</p>

<p>In a wound-field motor the field also comes from the supply. Swap both supply leads and B and I reverse together, so the torque keeps its direction. That is why shunt and series motors need the different method covered below.</p>

<hr/>

<h2>Stop Before You Reverse: Plugging Current Worked Example</h2>

<p>Switching a running motor straight into reverse is called plugging. The back-EMF, which normally opposes the supply, now adds to it. Take a 24 V, 250 W PMDC motor with armature resistance 0.19 &Omega;, about 1 V brush drop and 22.77 V back-EMF at its no-load speed of about 3,350 rpm:</p>

<div class="gsm-equation">\[ I_{stall} = \frac{24 - 1}{0.19} = 121\,\mathrm{A} \qquad I_{plug} = \frac{24 + 22.77 - 1}{0.19} = 241\,\mathrm{A} \]</div>

<p>Plugging current is twice the stall current and 18 times the 13.4 A rated current. With a torque constant of 0.065 Nm/A, the motor briefly produces about 15.7 Nm against 0.87 Nm at rated current, and that torque lands on the gearbox, coupling and load. Supply and wiring resistance limit the real peak, but the stress is still many times normal.</p>

<div style="background: #fff3cd; border: 1px solid #ffeeba; padding: 15px; border-radius: 6px; margin: 20px 0;">
<strong>Field Rule of Thumb:</strong><br/>
Build a dwell into every reversing circuit: remove power, brake or coast to rest, then apply reverse. Measure the stop time on the real load and set the dwell longer. A motor that stops in 0.3 s with its armature shorted gets, for example, a 0.5 s dwell.
</div>

<hr/>

<h2>Method 1: How to Reverse a DC Motor with One Switch (DPDT)</h2>

<p>The simplest DC motor forward reverse wiring uses a double-pole double-throw (DPDT) switch, preferably centre-off (ON-OFF-ON). The motor goes to the two common terminals and the supply is cross-connected to the throws:</p>

<div class="table-responsive">
<table class="table table-bordered table-striped" style="margin: 20px 0;">
<thead>
<tr style="background-color: #212529; color: #fff;">
<th>Switch Terminal</th><th>Connect To</th><th>Position Result</th>
</tr>
</thead>
<tbody>
<tr><td><strong>Common, pole 1</strong></td><td>Motor terminal M1</td><td rowspan="2">Up: M1 +, M2 &minus;, forward</td></tr>
<tr><td><strong>Common, pole 2</strong></td><td>Motor terminal M2</td></tr>
<tr><td><strong>Pole 1 upper throw</strong></td><td>Supply +</td><td rowspan="2">Centre: motor disconnected, coasts</td></tr>
<tr><td><strong>Pole 2 upper throw</strong></td><td>Supply &minus;</td></tr>
<tr><td><strong>Pole 1 lower throw</strong></td><td>Supply &minus; (link to pole 2 upper)</td><td rowspan="2">Down: M1 &minus;, M2 +, reverse</td></tr>
<tr><td><strong>Pole 2 lower throw</strong></td><td>Supply + (link to pole 1 upper)</td></tr>
</tbody>
</table>
</div>

<p>Use a switch with a DC rating for motor loads: DC arcs have no current zero to extinguish them, so an AC rating says little. Pause in the centre before reversing, and fuse the supply lead, because a slip on the cross-links shorts the supply. Momentary (ON)-OFF-(ON) switches give hold-to-run jogging. For larger motors, let the switch drive relays or contactors instead.</p>

<hr/>

<h2>Method 2: DC Motor Reversing Relay and Contactor Wiring</h2>

<h3>Two Changeover Relays (Relay H-Bridge)</h3>

<p>Two single-pole changeover (SPDT) relays form a reversing circuit that cannot short the supply, because each relay's common touches either its NO or its NC contact, never both:</p>

<div class="table-responsive">
<table class="table table-bordered table-hover" style="margin: 25px 0;">
<thead style="background-color: #0056b3; color: white;">
<tr><th>Wiring</th><th>Relay K1</th><th>Relay K2</th><th>State</th><th>Result</th></tr>
</thead>
<tbody>
<tr><td><strong>Common (COM)</strong></td><td>Motor M1</td><td>Motor M2</td><td>K1 off, K2 off</td><td>M1 &minus;, M2 &minus;: brake</td></tr>
<tr><td><strong>Normally open (NO)</strong></td><td>Supply +</td><td>Supply +</td><td>K1 on, K2 off</td><td>Forward</td></tr>
<tr><td><strong>Normally closed (NC)</strong></td><td>Supply &minus;</td><td>Supply &minus;</td><td>K1 off, K2 on</td><td>Reverse</td></tr>
<tr><td colspan="3"></td><td>K1 on, K2 on</td><td>M1 +, M2 +: brake</td></tr>
</tbody>
</table>
</div>

<p>With both relays off the armature is shorted, so the motor brakes dynamically. Braking the example motor from no-load speed draws up to (22.77 &minus; 1)/0.19 &asymp; 115 A at the first instant, so the contacts must be rated for starting current, not running current.</p>

<h3>Contactors with Electrical and Mechanical Interlock</h3>

<div class="table-responsive">
<table class="table table-bordered table-striped" style="margin: 20px 0;">
<thead>
<tr style="background-color: #212529; color: #fff;">
<th>Contactor</th><th>Main Pole 1</th><th>Main Pole 2</th><th>Coil Circuit</th>
</tr>
</thead>
<tbody>
<tr><td><strong>F (forward)</strong></td><td>Supply + to M1</td><td>M2 to supply &minus;</td><td>Through the NC auxiliary contact of R</td></tr>
<tr><td><strong>R (reverse)</strong></td><td>Supply + to M2</td><td>M1 to supply &minus;</td><td>Through the NC auxiliary contact of F</td></tr>
</tbody>
</table>
</div>

<p>The NC auxiliaries form the electrical interlock; a mechanical interlock stops both contactors closing even if a fault energises both coils. An off-delay timer enforces the dwell. Under <a href="https://webstore.iec.ch/en/publication/74487" target="_blank" rel="noopener">IEC 60947-4-1</a>, DC contactors are selected by utilisation category: DC-3 for shunt motors with starting, plugging, inching and dynamic braking, and DC-5 for series motors with the same duties.</p>

<p>For a faster stop, a normally closed contact can connect a braking resistor across the armature when both contactors are off. To limit braking current from no-load speed to twice rated current (26.8 A) in the example motor:</p>

<div class="gsm-equation">\[ R_b = \frac{22.77 - 1}{26.8} - 0.19 = 0.62\,\Omega \]</div>

<p>The resistor only absorbs a short burst of stopping energy, so it is rated for pulse duty, not continuous power.</p>

<!-- In-Content Lead Magnet Callout Card -->
<div class="gsm-lead-magnet-callout" style="background: linear-gradient(135deg, #0b2545 0%, #134074 100%); color: #ffffff; border-radius: 10px; padding: 25px 30px; margin: 35px 0; box-shadow: 0 10px 25px rgba(11, 37, 69, 0.15); display: flex; flex-wrap: wrap; align-items: center; justify-content: space-between; gap: 20px;">
<div style="flex: 1 1 320px;">
<span style="display: inline-block; background: #eef4f8; color: #0b2545; font-size: 12px; font-weight: 700; text-transform: uppercase; letter-spacing: 0.8px; padding: 4px 10px; border-radius: 4px; margin-bottom: 10px;">&#9889; Free Engineering Resource</span>
<h3 style="color: #ffffff; margin: 0 0 8px 0; font-size: 22px; font-weight: 700;">Download the Forward/Reverse Wiring Reference Card</h3>
<p style="color: #d0e1fd; font-size: 14.5px; margin: 0; line-height: 1.5;">Printable wiring tables for DPDT switches, relay pairs, interlocked contactors, H-bridge states, wound-field and BLDC motors, plus diode-bypassed limit switches, brake timing and the plugging-current calculation.</p>
</div>
<div style="flex: 0 0 auto;">
<button type="button" onclick="openLeadMagnetModal()" class="btn" style="background: #ffaa00; color: #111; font-weight: 700; font-size: 15px; padding: 12px 24px; border-radius: 6px; border: none; cursor: pointer; display: inline-flex; align-items: center; gap: 8px; box-shadow: 0 4px 14px rgba(255, 170, 0, 0.35); transition: transform 0.2s, background 0.2s;">
<i class="fa fa-file-pdf-o" style="font-size: 17px;"></i> Download Free PDF
</button>
</div>
</div>

<hr/>

<h2>Method 3: H-Bridge Motor Driver with PWM</h2>

<p>An H-bridge uses four transistors, a high-side and a low-side switch on each motor terminal (HA, LA on terminal A; HB, LB on terminal B), and combines reversing with PWM speed control and braking:</p>

<div class="table-responsive">
<table class="table table-bordered table-striped" style="margin: 20px 0;">
<thead>
<tr style="background-color: #212529; color: #fff;">
<th>HA</th><th>LA</th><th>HB</th><th>LB</th><th>Result</th>
</tr>
</thead>
<tbody>
<tr><td>On</td><td>Off</td><td>Off</td><td>On</td><td><strong>Forward</strong> (PWM on one switch sets speed)</td></tr>
<tr><td>Off</td><td>On</td><td>On</td><td>Off</td><td><strong>Reverse</strong></td></tr>
<tr><td>Off</td><td>On</td><td>Off</td><td>On</td><td><strong>Brake:</strong> armature shorted through the low side</td></tr>
<tr><td>Off</td><td>Off</td><td>Off</td><td>Off</td><td><strong>Coast:</strong> current decays through the body diodes</td></tr>
<tr><td>On</td><td>On</td><td>Any</td><td>Any</td><td><strong>Shoot-through:</strong> supply shorted, transistors destroyed</td></tr>
</tbody>
</table>
</div>

<p>Transistors take time to turn off, so switching HA off and LA on at the same instant briefly shorts the supply. Driver ICs insert a dead time of typically a few hundred nanoseconds between the two. <a href="https://www.ti.com/lit/ds/symlink/drv8840.pdf" target="_blank" rel="noopener">TI's DRV8840 data sheet</a>, for example, describes a brake mode that turns both low-side FETs on to short the back-EMF and a coast mode, selected through its DECAY input.</p>

<p>For a soft reversal, ramp the duty cycle to zero, brake or coast until the speed is near zero, then ramp up in the new direction with the driver's current limit at or below the motor's peak rating. Braking returns energy to the supply: a battery absorbs it, but many mains power supplies cannot, so the bus voltage rises. Fit a clamp or braking chopper, or lengthen the ramp. Our guide to <a href="/blog/dc-motor-speed-control-methods-pwm/">DC motor speed control methods</a> covers PWM and closed-loop control in detail.</p>

<hr/>

<h2>How to Reverse a DC Shunt, Series or Compound Motor</h2>

<p>Wound-field motors bring out separate terminals, commonly marked A1-A2 (armature), F1-F2 (shunt field) and S1-S2 (series field). The standard method, as the <a href="https://www.ecmweb.com/content/article/20891913/determining-dc-motor-rotation-direction" target="_blank" rel="noopener">EC&amp;M guide to DC motor rotation</a> explains, is to swap the armature leads:</p>

<div class="table-responsive">
<table class="table table-bordered table-hover" style="margin: 25px 0;">
<thead style="background-color: #0056b3; color: white;">
<tr><th>Motor Type</th><th>Terminals</th><th>To Reverse</th><th>Avoid</th></tr>
</thead>
<tbody>
<tr><td><strong>PMDC</strong></td><td>A1, A2 (+ and &minus;)</td><td>Swap A1 and A2</td><td>Reversing at speed without a dwell</td></tr>
<tr><td><strong>Shunt</strong></td><td>A1-A2, F1-F2</td><td>Swap A1 and A2</td><td>Swapping the supply leads (no change); opening the field with the armature live</td></tr>
<tr><td><strong>Series</strong></td><td>A1-A2, S1-S2</td><td>Swap A1 and A2 relative to S1-S2</td><td>Swapping the supply leads (no change); running unloaded</td></tr>
<tr><td><strong>Compound</strong></td><td>A1-A2, S1-S2, F1-F2</td><td>Swap A1 and A2 only</td><td>Reversing one field alone: the motor becomes differentially compounded and unstable</td></tr>
</tbody>
</table>
</div>

<p>Reversing the field instead also works in principle, but never reverse both. Armature reversal is preferred because a shunt field is highly inductive, and losing it while the armature is energised can make the motor overspeed. On motors with interpoles, the interpole winding belongs to the armature circuit and must reverse with it; it is normally connected internally so that swapping A1 and A2 does this. Check the rotation convention on the maker's drawing before labelling forward and reverse.</p>

<hr/>

<h2>How to Reverse a Brushless DC Motor</h2>

<p>A BLDC motor has no commutator: its controller energises three phases in a sequence set by rotor position, and direction is the order of that sequence.</p>

<div class="table-responsive">
<table class="table table-bordered table-striped" style="margin: 20px 0;">
<thead>
<tr style="background-color: #212529; color: #fff;">
<th>Set-Up</th><th>How to Reverse</th><th>Note</th>
</tr>
</thead>
<tbody>
<tr><td><strong>Controller with DIR or F/R input</strong></td><td>Change the input state</td><td>Stop or slow the motor first unless the manual allows reversal at speed</td></tr>
<tr><td><strong>Sensorless controller</strong></td><td>Swap any two of U, V and W</td><td>Direction follows the new phase order</td></tr>
<tr><td><strong>Hall-sensored controller</strong></td><td>DIR input, or swap two phases and the matching two hall signals</td><td>Swapping phases alone usually makes the motor stall, judder or draw high current</td></tr>
<tr><td><strong>Encoder or FOC drive</strong></td><td>Change the direction parameter</td><td>Re-run commissioning if phases are rewired</td></tr>
</tbody>
</table>
</div>

<p>With 120&deg; hall sensors there are six valid codes, never 000 or 111. In one direction they arrive in a fixed order, for example 001, 011, 010, 110, 100, 101; in reverse the same codes appear in the opposite order. A sequence that skips codes or shows 000 or 111 points to a wiring or sensor fault. Our guide to <a href="/blog/hall-sensor-vs-sensorless-bldc-motor/">hall sensor vs sensorless BLDC motors</a> explains both control types, and our <a href="/products-bldc-motors/">G-BLDC 57 and 80 series</a> are available with hall or encoder feedback.</p>

<hr/>

<h2>Limit Switches and Brakes on Gates, Doors and Actuators</h2>

<p>Gate operators, boom barriers and linear actuators stop at each end of travel. With a PMDC motor reversed by polarity, two normally closed limit switches, each bypassed by a diode, stop the motor at each end yet let it drive away:</p>

<div class="table-responsive">
<table class="table table-bordered table-striped" style="margin: 20px 0;">
<thead>
<tr style="background-color: #212529; color: #fff;">
<th>Component</th><th>Connection</th><th>Function</th>
</tr>
</thead>
<tbody>
<tr><td><strong>LS-Open (NC)</strong></td><td>In series with motor lead M1</td><td>Opens at the fully open position</td></tr>
<tr><td><strong>D-Open</strong></td><td>Across LS-Open, oriented to block opening current</td><td>Stops opening; passes closing current so the motor can leave the limit</td></tr>
<tr><td><strong>LS-Close (NC)</strong></td><td>In series with LS-Open in the same lead</td><td>Opens at the fully closed position</td></tr>
<tr><td><strong>D-Close</strong></td><td>Across LS-Close, oriented opposite to D-Open</td><td>Stops closing; passes opening current</td></tr>
</tbody>
</table>
</div>

<p>Each diode carries the starting current whenever the motor drives off its limit, until the switch recloses, so rate it for that surge and for a reverse voltage well above the supply. With a spring-applied brake, release it as the motor starts, apply it as the motor switches off, keep it applied through the dwell, then release it for the new direction. If the brake coil is fed from the motor terminals, a single suppression diode across it will short the supply in one direction: use a bidirectional suppressor or a separate brake supply. See our <a href="/blog/dc-motor-electromagnetic-brake-sizing-wiring/">electromagnetic brake sizing and wiring guide</a>, and for door faults, <a href="/blog/automatic-door-motor-problems-open-close/">why automatic door motors fail to open or close</a>.</p>

<div style="background: #e8f4f8; border: 1px solid #bee5eb; padding: 15px; border-radius: 6px; margin: 20px 0;">
<strong>Design Guidance:</strong><br/>
Every reversal is a start, so rate the motor for starts per hour, not running time alone (see <a href="/blog/motor-for-frequent-start-stop-applications/">choosing a motor for frequent start-stop duty</a>). Specify the dwell, controller current limit and brake timing with the motor. Globe Scott <a href="/products-pmdc-motors/">PMDC motors</a> (12&ndash;220 V DC, 15&ndash;1,500 W) can be supplied with brakes, encoders and PWM controllers so reversing, braking and current limiting are matched; for barriers, see our <a href="/blog/boom-barrier-motor-types-selection/">boom barrier motor guide</a>.
</div>

<hr/>

<h2>Common Mistakes When Reversing DC Motors</h2>

<ul>
<li><strong>Reversing at full speed</strong> without a dwell: plugging current near twice stall welds contacts and strips gears.</li>
<li><strong>Swapping the supply on a shunt or series motor</strong> and expecting a change: reverse the armature.</li>
<li><strong>A freewheel diode across a reversible motor:</strong> it conducts straight across the supply in one direction. Use an RC snubber or bidirectional TVS diode.</li>
<li><strong>AC-rated switches or relays</strong> on DC motor circuits: check the DC rating and, for contactors, the DC-3 or DC-5 category.</li>
<li><strong>Relying on one interlock:</strong> use electrical and mechanical interlocks on contactors, and hardware dead time plus a software dwell on H-bridges.</li>
<li><strong>Swapping motor leads on a limit-switched actuator:</strong> the diodes now bypass the wrong limits and the motor drives into the end stop. Swap the leads upstream of the limit circuit, or swap the direction commands.</li>
<li><strong>Changing a BLDC direction input at speed</strong> on a controller not designed for it.</li>
</ul>

<hr/>

<h2>Frequently Asked Questions (FAQ)</h2>

<h3>Q1. How do you reverse the direction of a DC motor?</h3>
<p>Reverse the current through the armature relative to the field. On a permanent magnet DC motor, <strong>swap the two supply leads</strong> using a DPDT switch, a pair of changeover relays, reversing contactors or an H-bridge driver. On shunt, series and compound motors, swap only the armature leads A1 and A2. Always stop the motor before reversing.</p>

<h3>Q2. How do I reverse a DC motor with one switch?</h3>
<p>Use a <strong>centre-off DPDT switch</strong>. Connect the motor to the two common terminals, supply positive to the upper throw of pole 1 and the lower throw of pole 2, and supply negative to the remaining two throws. One position runs forward, the other reverse, and the centre position stops the motor. Pause in the centre before reversing.</p>

<h3>Q3. Can I reverse a DC motor while it is running?</h3>
<p>Only if the drive and mechanics are designed for it. Reversing a running motor adds its back-EMF to the supply: in a 24 V, 250 W example motor the current jumps to about 241 A, <strong>twice the stall current</strong> and 18 times rated current. Use a current-limited H-bridge with a ramp, or brake to a stop and then reverse.</p>

<h3>Q4. How do you reverse a DC shunt motor?</h3>
<p><strong>Swap the armature leads A1 and A2</strong> and leave the shunt field F1-F2 as it is. Swapping the two supply leads reverses both armature and field current, so the motor keeps turning the same way. Avoid switching the shunt field while the armature is energised, because loss of field can make the motor overspeed.</p>

<h3>Q5. How do you reverse a brushless DC motor?</h3>
<p>Use the controller's <strong>direction (DIR or F/R) input</strong> if it has one. On a sensorless controller, swapping any two of the three phase wires reverses rotation. On a hall-sensored motor, swapping two phases alone usually makes it stall or judder; swap two phases and the matching two hall signals together, or use the direction input.</p>

<h3>Q6. What relay do I need to reverse a DC motor?</h3>
<p>Use <strong>two single-pole changeover (SPDT) relays</strong> wired as a relay H-bridge, or one double-pole changeover (DPDT) relay. Choose contacts with a DC rating that covers the motor's starting current, not only its running current, and keep a dwell between forward and reverse. The two-SPDT layout cannot short the supply and brakes the motor when both relays are off.</p>

<hr/>

<h2>Conclusion: Reverse the Current, Then Control the Transition</h2>

<p>Reversing a DC motor comes down to one rule, reverse the armature current relative to the field, and a set of protections around it: a stop or brake before reversing, interlocks that make a supply short impossible, DC-rated switching, the right method for wound-field and BLDC motors, and limit and brake logic that still works after rewiring.</p>

<p>If you are designing a reversing drive for a gate, barrier, actuator or vehicle, our engineers can help match the motor, brake and controller.</p>

<div class="wp-block-columns are-vertically-aligned-center mr-top" style="background: #f8f9fa; border: 1px solid #dee2e6; border-radius: 8px; padding: 25px; margin: 30px 0;">
<div class="wp-block-column is-vertically-aligned-center" style="flex-basis:66.66%">
<h3 class="has-text-align-center" style="margin-top: 0;"><strong>Need a Reversing Motor and Controller Matched to Your Machine?</strong></h3>
<p style="margin-bottom: 0;">Send us the supply voltage, load torque and speed, reversals per hour, required stopping time, and whether you need a brake, limit switches or encoder feedback. Globe Scott engineers will recommend a PMDC or BLDC motor with a matched controller.</p>
</div>
<div class="wp-block-column is-vertically-aligned-center text-center" style="flex-basis:33.33%">
<div class="wp-block-buttons">
<div class="wp-block-button is-style-outline cubutton"><a class="wp-block-button__link has-black-color has-white-background-color has-text-color has-background" href="/contact-us/" style="font-weight: 700; padding: 12px 24px; border: 2px solid #0056b3; background-color: #0056b3; color: white;">Consult Our Engineers</a></div>
</div>
</div>
</div>

<div class="tags-list">
<strong>Tags:</strong> DC Motor Reversing, Forward Reverse Wiring, H-Bridge, Reversing Relay, BLDC Motors, Globe Scott Motors
</div>

</div>
</article>

<div class="post-navigation">
<div class="row no-gutters">
<div class="col-md-6">
<div class="post-previous">
<a class="single-post-nav" href="/blog/dc-motor-carbon-brush-function-sparking-replacement/">
<h4 class="post-title">DC Motor Carbon Brush: Function, Sparking Causes and When to Replace</h4>
<h3 class="post-nav-title icon-left"><i class="fa fa-long-arrow-left"></i> Previous Post</h3>
</a>
</div>
</div>
<div class="col-md-6">
<div class="post-next">
<a class="single-post-nav" href="/blog/dc-motor-speed-control-methods-pwm/">
<h4 class="post-title">DC Motor Speed Control Methods: Voltage, PWM, Field and Closed-Loop Control</h4>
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
<li><a href="/blog/dc-motor-speed-control-methods-pwm/">DC Motor Speed Control Methods and PWM</a></li>
<li><a href="/blog/hall-sensor-vs-sensorless-bldc-motor/">Hall Sensor vs Sensorless BLDC Motor</a></li>
<li><a href="/blog/automatic-door-motor-problems-open-close/">Automatic Door Motor Problems</a></li>
<li><a href="/blog/motor-for-frequent-start-stop-applications/">Motors for Frequent Start-Stop Duty</a></li>
<li><a href="/blog/boom-barrier-motor-types-selection/">Boom Barrier Motor Selection Guide</a></li>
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
          <span class="gsm-badge"><i class="fa fa-file-text-o"></i> Free Wiring Reference Card</span>
          <h3 id="gsmModalTitle" class="gsm-modal-title">Forward/Reverse Wiring Reference Card</h3>
          <p class="gsm-modal-subtitle">Printable wiring tables for reversing DC motors safely, from a single DPDT switch to interlocked contactors, H-bridges and BLDC controllers.</p>
        </div>

        <ul class="gsm-modal-perks">
          <li><i class="fa fa-check-circle"></i> <span><strong>Six Wiring Tables:</strong> DPDT switch, relay pair, contactors, H-bridge states, wound-field and BLDC</span></li>
          <li><i class="fa fa-check-circle"></i> <span><strong>Safety Interlocks:</strong> Electrical and mechanical interlocks, dead time and the stop-before-reverse dwell</span></li>
          <li><i class="fa fa-check-circle"></i> <span><strong>Limits and Brakes:</strong> Diode-bypassed limit switches and brake timing for gates and actuators</span></li>
        </ul>

        <form id="gsmLeadMagnetForm" accept-charset="UTF-8" action="https://app.formester.com/forms/4YfTiyKIi/submissions" method="POST" onsubmit="handleLeadMagnetSubmit(event)" novalidate>
          <input type="hidden" name="source" value="How to Reverse DC Motor Direction Lead Magnet">
          <input type="hidden" name="lead_magnet" value="Forward/Reverse Wiring Reference Card">
          <input type="hidden" name="page_url" value="https://www.globescott.net/blog/how-to-reverse-dc-motor-direction-wiring/">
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
        <h3 class="gsm-modal-title" style="color: #0b2545;">Your Wiring Reference Card is Ready!</h3>
        <p class="gsm-modal-subtitle" style="margin-bottom: 25px;">Thank you for registering. You can download the Forward/Reverse Wiring Reference Card immediately below.</p>

        <a id="gsmDownloadLink" href="/wp-content/uploads/2026/12/dc-motor-forward-reverse-wiring-reference.pdf" class="gsm-submit-btn" style="text-decoration: none; display: inline-flex; justify-content: center; align-items: center; gap: 8px;" download>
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
