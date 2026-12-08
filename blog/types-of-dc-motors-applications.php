<?php
$current_page     = 'types-of-dc-motors-applications';
$canonical_path   = 'blog/types-of-dc-motors-applications/';
$page_title       = 'Types of DC Motor and Their Applications | Globe Scott Motors';
$meta_description = 'The types of DC motor explained: series, shunt, compound, PMDC, BLDC and coreless, with torque-speed formulas, an applications table and a selection flow.';
$og_image         = 'https://www.globescott.net/wp-content/uploads/2026/12/types-of-dc-motors-applications.jpg';
$body_class       = 'post-template-default single single-post postid-2445 single-format-standard wpb-js-composer js-comp-ver-6.1 vc_responsive';

$extra_head_content = <<<'GSMJSONLD'
<script type="application/ld+json">
{
  "@context": "https://schema.org",
  "@graph": [
    {
      "@type": "BlogPosting",
      "@id": "https://www.globescott.net/blog/types-of-dc-motors-applications/#article",
      "isPartOf": {
        "@id": "https://www.globescott.net/blog/types-of-dc-motors-applications/"
      },
      "mainEntityOfPage": {
        "@id": "https://www.globescott.net/blog/types-of-dc-motors-applications/"
      },
      "headline": "Types of DC Motors and Their Applications: A Practical Selection Guide",
      "name": "Types of DC Motors and Their Applications: A Practical Selection Guide",
      "description": "The types of DC motor explained: series, shunt, compound, PMDC, BLDC and coreless, with torque-speed formulas, an applications table and a selection flow.",
      "url": "https://www.globescott.net/blog/types-of-dc-motors-applications/",
      "datePublished": "2026-12-08",
      "dateModified": "2026-12-08",
      "inLanguage": "en-IN",
      "articleSection": "DC Motor Fundamentals, Motor Selection, Engineering",
      "keywords": "types of dc motor, types of dc motors and their applications, what are the 4 types of dc motor, series vs shunt vs compound motor, pmdc motor, bldc motor, dc motor torque speed characteristics",
      "wordCount": 2786,
      "image": {
        "@id": "https://www.globescott.net/blog/types-of-dc-motors-applications/#primaryimage"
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
      "@id": "https://www.globescott.net/blog/types-of-dc-motors-applications/#primaryimage",
      "url": "https://www.globescott.net/wp-content/uploads/2026/12/types-of-dc-motors-applications.jpg",
      "contentUrl": "https://www.globescott.net/wp-content/uploads/2026/12/types-of-dc-motors-applications.jpg",
      "width": 1200,
      "height": 675,
      "caption": "The main types of DC motor, from wound-field series and shunt machines to PMDC and BLDC motors, and where each is used."
    },
    {
      "@type": "BreadcrumbList",
      "@id": "https://www.globescott.net/blog/types-of-dc-motors-applications/#breadcrumb",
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
          "name": "Types of DC Motors and Applications",
          "item": "https://www.globescott.net/blog/types-of-dc-motors-applications/"
        }
      ]
    },
    {
      "@type": "FAQPage",
      "@id": "https://www.globescott.net/blog/types-of-dc-motors-applications/#faq",
      "mainEntity": [
        {
          "@type": "Question",
          "name": "What are the 4 types of DC motor?",
          "acceptedAnswer": {
            "@type": "Answer",
            "text": "The four types usually listed are the DC series motor, the DC shunt motor, the DC compound motor and the permanent magnet DC (PMDC) motor. They differ in how the field is produced: a series field, a parallel shunt field, both, or permanent magnets. Separately excited motors are often added as a fifth type, and brushless DC (BLDC) motors are the modern, electronically commutated member of the family."
          }
        },
        {
          "@type": "Question",
          "name": "What is the difference between series, shunt and compound motors?",
          "acceptedAnswer": {
            "@type": "Answer",
            "text": "A series motor's field carries the armature current, so torque rises roughly with current squared and speed falls steeply with load; it starts strongly but overspeeds when unloaded. A shunt motor's field is across the supply, so flux and speed stay nearly constant. A compound motor has both fields, combining high starting torque with a safe no-load speed."
          }
        },
        {
          "@type": "Question",
          "name": "Why should a DC series motor never be started without load?",
          "acceptedAnswer": {
            "@type": "Answer",
            "text": "In a series motor the flux comes from the load current. With no load, current and flux become very small, so the motor must spin much faster to generate enough back EMF to balance the supply. In a linear model, cutting current to one-tenth raises speed about tenfold, enough to destroy the commutator and bearings. Couple series motors directly or through gears, never by belt."
          }
        },
        {
          "@type": "Question",
          "name": "Is a BLDC motor a type of DC motor?",
          "acceptedAnswer": {
            "@type": "Answer",
            "text": "Yes. A BLDC motor runs from a DC supply and has the same linear torque-speed behaviour as a PMDC motor, but its windings are on the stator and an electronic controller switches the phase currents instead of brushes. The windings carry switched, alternating currents, so BLDC motors are close relatives of permanent magnet synchronous motors."
          }
        },
        {
          "@type": "Question",
          "name": "Which type of DC motor is used in electric vehicles?",
          "acceptedAnswer": {
            "@type": "Answer",
            "text": "E-rickshaws and electric two-wheelers in India commonly use brushless motors, BLDC or permanent magnet synchronous, for their efficiency and low maintenance. Geared PMDC motors and transaxles remain common in golf carts, mobility devices and small utility vehicles. Series motors powered early EVs for their starting torque, but modern controllers give magnet motors the same benefit."
          }
        },
        {
          "@type": "Question",
          "name": "Which DC motor has the best speed regulation?",
          "acceptedAnswer": {
            "@type": "Answer",
            "text": "Shunt and separately excited motors hold speed best among wound-field types because their flux stays constant; the series motor is the worst. A PMDC motor behaves like a shunt motor, with droop set by armature resistance: 10 % from no load to full load in our 24 V example. For tighter control, run any DC motor closed loop with tacho, encoder or hall feedback."
          }
        }
      ]
    },
    {
      "@type": "WebPage",
      "@id": "https://www.globescott.net/blog/types-of-dc-motors-applications/",
      "url": "https://www.globescott.net/blog/types-of-dc-motors-applications/",
      "name": "Types of DC Motor and Their Applications | Globe Scott Motors",
      "description": "The types of DC motor explained: series, shunt, compound, PMDC, BLDC and coreless, with torque-speed formulas, an applications table and a selection flow.",
      "inLanguage": "en-IN",
      "isPartOf": {
        "@id": "https://www.globescott.net/#website"
      },
      "breadcrumb": {
        "@id": "https://www.globescott.net/blog/types-of-dc-motors-applications/#breadcrumb"
      },
      "primaryImageOfPage": {
        "@id": "https://www.globescott.net/blog/types-of-dc-motors-applications/#primaryimage"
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
<h1>Types of DC Motors and Their Applications: A Practical Selection Guide</h1>
<nav aria-label="breadcrumb">
<ol class="breadcrumb justify-content-center"><li class="breadcrumb-item"><a class="home" href="/">Home</a></li><li class="breadcrumb-item"><a href="/blog/">Blog</a></li><li class="breadcrumb-item active" aria-current="page">Types of DC Motors and Applications</li></ol> </nav>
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
<article class="post-2445 post type-post status-publish format-standard has-post-thumbnail hentry category-motors category-engineering tag-types-of-dc-motor tag-dc-series-motor tag-dc-shunt-motor tag-pmdc-motors tag-bldc-motors tag-globe-scott-motors" id="post-2445">

<img alt="Types of DC motor compared: series, shunt, compound, PMDC and BLDC motors with their applications" class="img-fluid full-thumb-img" src="/wp-content/uploads/2026/12/types-of-dc-motors-applications.jpg" width="1200" height="675" loading="eager" fetchpriority="high"/>

<div class="blog-meta-info mb-15">
<ul>
<li><i class="fa fa-user-o"></i>GLOBE SCOTT MOTORS</li>
<li><i aria-hidden="true" class="fa fa-area-chart"></i>DC Motors, Engineering Basics, Selection</li>
<li><i class="fa fa-comment-o"></i>0 Comments</li>
</ul>
</div>

<div class="blog-inner-blog">

<p>Ask engineering students to list the <strong>types of DC motor</strong> and most will recite the textbook four: series, shunt, compound and permanent magnet. That list explains how the field is produced, but not what an Indian OEM buys today, when ceiling fans, e-rickshaws, hospital beds and railway lifting barriers all run on DC motors unlike the machines in a university lab.</p>

<p>This guide covers both: each type with its torque&ndash;speed equation, where it is used, how speed regulation compares, and a selection flow from load to motor type. For deeper background, see our explainers on the <a href="/what-is-pmdc-motor/">PMDC motor</a> and the <a href="/what-is-bldc-motor/">BLDC motor</a>.</p>

<div class="alert alert-info gsm-quick-summary" style="background-color: #f0f7fd; border-left: 4px solid #0056b3; padding: 15px; margin: 25px 0;">
<strong>Quick Summary:</strong> DC motors are classified by how the field is produced: wound-field (series, shunt, compound or separately excited), permanent magnet (PMDC) or brushless with electronic commutation (BLDC). Series motors give very high starting torque but race when unloaded; shunt and PMDC motors hold speed well; compound motors sit between them. Below a few kilowatts, PMDC and BLDC motors with electronic controllers have largely replaced wound-field designs because they are smaller, more efficient and easier to control.
</div>

<h2>How DC Motors Are Classified</h2>

<p>The types differ in where the magnetic field comes from and how armature current is switched. Three relationships common to all of them explain their behaviour:</p>

<div class="gsm-equation">\[ V = E_b + I_a R_a, \qquad E_b = k\,\phi\,\omega, \qquad T = k\,\phi\,I_a \]</div>

<p>Here \( E_b \) is the back EMF, \( \phi \) the flux per pole, \( \omega \) the speed in rad/s and \( k \) a machine constant. Rearranging gives the speed equation:</p>

<div class="gsm-equation">\[ \omega = \frac{V - I_a R_a}{k\,\phi} \]</div>

<p>If flux stays constant, speed falls only slightly as load rises; if flux grows with load current, as in a series motor, speed falls steeply. Our article on <a href="/blog/back-emf-dc-motor-formula-significance/">back EMF in a DC motor</a> works through these equations with numbers. The families are:</p>

<ul>
<li><strong>Wound-field, self-excited:</strong> series, shunt and compound (cumulative or differential).</li>
<li><strong>Wound-field, separately excited:</strong> the field has its own supply.</li>
<li><strong>Permanent magnet (PMDC):</strong> magnets give a fixed field; brushes and a commutator switch the coils.</li>
<li><strong>Electronically commutated (BLDC):</strong> rotor magnets, stator windings and a controller doing the switching.</li>
</ul>

<hr/>

<h2>What Are the 4 Types of DC Motor?</h2>

<p>The four types most syllabuses list are series, shunt, compound and permanent magnet. Separately excited motors are often added as a fifth.</p>

<h3>1. DC Series Motor</h3>

<p>The field is a few turns of heavy conductor in series with the armature, so both carry the same current. Below saturation, flux is proportional to current:</p>

<div class="gsm-equation">\[ T \propto \phi\, I_a \propto I_a^2, \qquad N \propto \frac{V - I_a (R_a + R_{se})}{I_a} \]</div>

<p>Torque rises with the square of current, giving very high starting torque, and speed falls steeply with load. That made it the classic traction motor for trams and many older Indian Railways electric locomotives, as well as cranes, hoists and engine starters. It survives in Indian kitchens too: a mixer-grinder's universal motor is a series motor that also runs on AC.</p>

<h3>Why a Series Motor Must Never Run Unloaded</h3>

<p>Take a 220 V series motor with \( R_a + R_{se} = 0.5\,\Omega \) running at 1,000 rpm on 40 A, so its back EMF is 200 V. If the belt comes off and current falls to 4 A, flux falls to one-tenth (assuming linear magnetics) while back EMF rises to 218 V. Speed is proportional to back EMF divided by flux:</p>

<div class="gsm-equation">\[ N_2 = 1000 \times \frac{218}{200} \times \frac{40}{4} \approx 10{,}900\ \mathrm{rpm} \]</div>

<p>Saturation and residual flux change the exact figure, but not the direction: unloaded, speed climbs until windage and friction stop it, often beyond what the commutator and bearings survive. Series motors are therefore coupled directly or through gears, never by a belt that can slip off.</p>

<h3>2. DC Shunt Motor</h3>

<p>The field has many turns of fine wire in parallel with the armature, so flux stays almost constant whatever the load. Speed falls only by the small \( I_a R_a \) drop, giving good speed regulation. Shunt motors suited lathes, drilling machines, fans, blowers, centrifugal pumps and conveyors. Their hazard is an open field circuit: with only residual flux the motor races, so drives include field-failure protection.</p>

<h3>3. DC Compound Motor: Cumulative and Differential</h3>

<p>A compound motor has both a shunt and a series field. In a <strong>cumulative compound</strong> motor the series field aids the shunt field, so flux rises with load: starting torque is higher than a shunt motor's, yet the no-load speed is safe. It suits peak loads such as presses, shears, punching machines and older lifts, often with a flywheel.</p>

<p>In a <strong>differential compound</strong> motor the series field opposes the shunt field, so speed stays flat or even rises with load. During starting or heavy overload the series field can overpower the shunt field and reverse the motor, so it is rarely used. Long-shunt and short-shunt connections behave almost identically.</p>

<h3>4. Permanent Magnet DC (PMDC) Motor</h3>

<p>Magnets replace the field winding, so flux is fixed and there is no field loss. Ignoring friction, torque&ndash;speed is a straight line from no-load speed to stall:</p>

<div class="gsm-equation">\[ \omega = \omega_0 \left( 1 - \frac{T}{T_{stall}} \right), \qquad \omega_0 \approx \frac{V}{K_e}, \qquad T_{stall} = \frac{K_t\, V}{R_a} \]</div>

<p>Voltage sets speed and current sets torque, exactly what a PWM controller manipulates. PMDC motors drive wipers, actuators, hospital beds, wheelchairs, pumps and gate operators. Our <a href="/products-pmdc-motors/">PMDC motor range</a> covers 12&ndash;220 V DC and 15&ndash;1,500 W in five frame series.</p>

<h3>Separately Excited DC Motor</h3>

<p>The field has its own supply, so armature voltage and field current can be adjusted independently: armature voltage below base speed, field weakening above it. Such motors drove paper machines, rolling mills and Ward&ndash;Leonard systems; how these methods are applied today is covered in our guide to <a href="/blog/dc-motor-speed-control-methods-pwm/">DC motor speed control methods</a>.</p>

<hr/>

<h2>Beyond the Textbook: BLDC, Coreless and Geared DC Motors</h2>

<p>Engineers specifying motors in India today also choose among these three.</p>

<h3>Brushless DC (BLDC) Motor</h3>

<p>A BLDC motor turns the PMDC motor inside out: rotor magnets, stator windings and a controller that switches phase currents using hall sensors or back-EMF sensing. Through its controller it shows the same linear permanent magnet characteristic, without brush wear, sparking or commutator speed limits.</p>

<p>BLDC has become the default for long-running and efficiency-sensitive loads. The Bureau of Energy Efficiency made star labelling mandatory for ceiling fans from 1 January 2023, and five-star fans, which use BLDC motors, draw roughly 30&ndash;35 W according to <a href="https://india.mongabay.com/2023/08/the-humble-ceiling-fan-could-save-money-and-emissions-but-mainstreaming-its-energy-efficiency-is-a-work-in-progress/" target="_blank" rel="noopener">reporting by Mongabay India</a>. BLDC motors also drive e-rickshaws, AGVs, solar pumps and HVAC blowers; our <a href="/products-bldc-motors/">BLDC motors</a> span 12&ndash;310 V DC and 30&ndash;3,500 W.</p>

<h3>Coreless (Ironless) DC Motor</h3>

<p>A coreless motor is a PMDC motor whose armature is a self-supporting copper basket with no iron. It has very low inertia, no cogging and fast acceleration, and is built mainly in fractional-horsepower sizes for infusion pumps, instruments and small robots. Its low inductance needs a high PWM frequency or a series choke, and its light rotor overheats quickly on overload.</p>

<h3>Geared DC Motor</h3>

<p>Any of these motors can drive a spur, helical, worm or planetary gearbox, which divides speed and multiplies torque by the ratio times its efficiency. Gate operators, conveyors, mixers and actuators nearly always use compact geared motors running at 1,500&ndash;3,000 rpm in place of a large direct-drive machine.</p>

<hr/>

<h2>Torque&ndash;Speed Characteristics and Speed Regulation Compared</h2>

<p>Speed regulation measures how far speed falls between no load and full load:</p>

<div class="gsm-equation">\[ \text{Speed regulation} = \frac{N_{NL} - N_{FL}}{N_{FL}} \times 100\,\% \]</div>

<p>A 24 V PMDC motor with 0.3 &Omega; armature resistance, a back-EMF constant of 7.2 V per 1,000 rpm and 0.8 A no-load current runs at about 3,300 rpm unloaded and 3,000 rpm at its rated 8 A: a regulation of 10 %.</p>

<div class="table-responsive">
<table class="table table-bordered table-striped" style="margin: 20px 0;">
<thead>
<tr style="background-color: #212529; color: #fff;">
<th>Type</th><th>Torque&ndash;Speed Shape</th><th>Starting Torque</th><th>Speed Regulation</th><th>No-Load Behaviour</th>
</tr>
</thead>
<tbody>
<tr><td><strong>Series</strong></td><td>Hyperbolic; speed falls steeply with load</td><td>Very high (T &prop; I<sup>2</sup>)</td><td>Very poor</td><td>Dangerous overspeed</td></tr>
<tr><td><strong>Shunt</strong></td><td>Nearly flat with slight droop</td><td>Moderate</td><td>Good</td><td>Safe</td></tr>
<tr><td><strong>Cumulative compound</strong></td><td>Droops more than shunt</td><td>High</td><td>Moderate</td><td>Safe</td></tr>
<tr><td><strong>Differential compound</strong></td><td>Flat or rising with load</td><td>Low</td><td>Very good at light load; unstable when overloaded</td><td>Safe, but may reverse at heavy load</td></tr>
<tr><td><strong>Separately excited</strong></td><td>Flat; adjustable by armature voltage and field</td><td>Set by controller current limit</td><td>Good; excellent with feedback</td><td>Safe while the field is maintained</td></tr>
<tr><td><strong>PMDC</strong></td><td>Straight line from no-load speed to stall</td><td>Very high (stall torque many times rated)</td><td>Good; droop set by R<sub>a</sub></td><td>Safe</td></tr>
<tr><td><strong>BLDC</strong></td><td>Straight line, or flat under closed loop</td><td>High, limited by controller</td><td>Excellent with a speed loop</td><td>Safe</td></tr>
</tbody>
</table>
</div>

<hr/>

<h2>Types of DC Motors and Their Applications</h2>

<div class="table-responsive">
<table class="table table-bordered table-hover" style="margin: 25px 0;">
<thead style="background-color: #0056b3; color: white;">
<tr><th>Motor Type</th><th>Typical Power</th><th>Where It Is Used in India Today</th><th>Why It Is Chosen</th></tr>
</thead>
<tbody>
<tr><td><strong>Series / universal</strong></td><td>Hundreds of watts (universal) to very large traction ratings</td><td>Mixer-grinders, power tools, vehicle starters, older traction, crane and hoist drives</td><td>Very high starting torque that rises as speed falls</td></tr>
<tr><td><strong>Shunt / separately excited</strong></td><td>Fractional kW to very large mill drives</td><td>Legacy machine tools, paper, textile and rolling mills, test benches</td><td>Steady speed and a wide adjustable speed range</td></tr>
<tr><td><strong>Compound</strong></td><td>A few kW upwards</td><td>Presses, shears, punching machines, older lifts</td><td>High starting torque with a safe no-load speed</td></tr>
<tr><td><strong>PMDC</strong></td><td>About 10 W to a few kW</td><td>Automotive auxiliaries, hospital beds, wheelchairs, pumps, gate operators, railway lifting barriers</td><td>Compact, efficient, simple PWM control, runs directly from batteries</td></tr>
<tr><td><strong>BLDC</strong></td><td>A few watts to tens of kW</td><td>Ceiling and commercial fans, e-rickshaws, solar pumps, AGVs, HVAC blowers</td><td>Highest efficiency, no brush maintenance, long life</td></tr>
<tr><td><strong>Coreless</strong></td><td>Small fractional-HP sizes</td><td>Medical pumps, instruments, small robots</td><td>Lowest inertia, fastest response, no cogging</td></tr>
</tbody>
</table>
</div>

<p>Our own products show the modern split: our railway electric lifting barriers use a 90 W, 1,500 rpm PMDC motor in each pedestal, customers fit our PMDC motors in hospital bed actuators and pumping units, and our BLDC range serves EV traction, AGVs, fans and solar pumps.</p>

<!-- In-Content Lead Magnet Callout Card -->
<div class="gsm-lead-magnet-callout" style="background: linear-gradient(135deg, #0b2545 0%, #134074 100%); color: #ffffff; border-radius: 10px; padding: 25px 30px; margin: 35px 0; box-shadow: 0 10px 25px rgba(11, 37, 69, 0.15); display: flex; flex-wrap: wrap; align-items: center; justify-content: space-between; gap: 20px;">
<div style="flex: 1 1 320px;">
<span style="display: inline-block; background: #eef4f8; color: #0b2545; font-size: 12px; font-weight: 700; text-transform: uppercase; letter-spacing: 0.8px; padding: 4px 10px; border-radius: 4px; margin-bottom: 10px;">&#9889; Free Engineering Resource</span>
<h3 style="color: #ffffff; margin: 0 0 8px 0; font-size: 22px; font-weight: 700;">Download the DC Motor Type Selection Chart</h3>
<p style="color: #d0e1fd; font-size: 14.5px; margin: 0; line-height: 1.5;">A printable chart comparing six DC motor types by starting torque, speed regulation and typical uses, with a load-to-motor decision flow.</p>
</div>
<div style="flex: 0 0 auto;">
<button type="button" onclick="openLeadMagnetModal()" class="btn" style="background: #ffaa00; color: #111; font-weight: 700; font-size: 15px; padding: 12px 24px; border-radius: 6px; border: none; cursor: pointer; display: inline-flex; align-items: center; gap: 8px; box-shadow: 0 4px 14px rgba(255, 170, 0, 0.35); transition: transform 0.2s, background 0.2s;">
<i class="fa fa-file-pdf-o" style="font-size: 17px;"></i> Download Free PDF
</button>
</div>
</div>

<hr/>

<h2>Why PMDC and BLDC Motors Replaced Wound-Field Motors in Small Sizes</h2>

<p>Many older Indian plants still run shunt motors on machine tools and series motors on cranes, but new machines below a few kilowatts rarely use them, for four reasons:</p>

<ol>
<li><strong>No field loss.</strong> A wound field burns power continuously to create flux, a significant share of input in a small motor. Magnets supply flux without it.</li>
<li><strong>Smaller frames.</strong> Ferrite and neodymium magnets need less radial space than a field winding and pole shoes.</li>
<li><strong>Cheap power electronics.</strong> A current-limited PWM controller gives a PMDC or BLDC motor high starting torque and any speed profile, the job the series motor's natural curve once did.</li>
<li><strong>Battery systems.</strong> E-mobility and solar equipment runs from 12&ndash;96 V DC, where magnet motors fit naturally.</li>
</ol>

<p>Efficiency matters at system scale too: the IEA's 4E Electric Motor Systems Platform estimates that electric motor systems accounted for <a href="https://www.iea-4e.org/emsa/publications/policy-brief-electric-motor-systems-why-are-they-important/" target="_blank" rel="noopener">53 % of global electricity consumption in 2023</a>. Wound-field machines still make sense for very large ratings, wide constant-power speed ranges, temperatures that threaten magnets, and like-for-like replacements. For the two magnet families compared, read our guide to <a href="/blog/brushed-dc-vs-brushless-dc-motors-industrial-applications/">brushed DC vs brushless DC motors</a>, and for the broader case for DC drives see the <a href="/benefits-of-using-dc-motors/">benefits of using DC motors</a>.</p>

<hr/>

<h2>Selection Flow: Which Type of DC Motor for Which Load</h2>

<p>Answer these questions before comparing catalogues:</p>

<ol>
<li><strong>Load curve:</strong> constant-torque loads (conveyors, hoists) need full torque from standstill; fans and centrifugal pumps need torque rising with speed squared, so starting is easy.</li>
<li><strong>Running hours:</strong> thousands of hours a year favour BLDC; minutes a day favour simpler, cheaper PMDC.</li>
<li><strong>Supply:</strong> 12&ndash;48 V batteries suit PMDC and low-voltage BLDC; 230 V mains suits 180&ndash;220 V PMDC on a rectifier controller, or 310 V BLDC.</li>
<li><strong>Speed accuracy:</strong> open-loop PMDC droops about 10 % as above; tacho, encoder or hall feedback removes most of it.</li>
<li><strong>Environment:</strong> dust, monsoon humidity and 45&ndash;50 &deg;C summer ambients affect enclosure, brush life and magnet temperature.</li>
</ol>

<div class="table-responsive">
<table class="table table-bordered table-striped" style="margin: 20px 0;">
<thead>
<tr style="background-color: #212529; color: #fff;">
<th>Load or Requirement</th><th>Recommended Type</th><th>Reason</th>
</tr>
</thead>
<tbody>
<tr><td>Conveyor, mixer, gate, actuator (constant torque, intermittent)</td><td>Geared PMDC</td><td>Full torque from standstill, low cost, simple control</td></tr>
<tr><td>Fan, blower, centrifugal or solar pump (long hours)</td><td>BLDC</td><td>Efficiency and no brush wear over thousands of hours</td></tr>
<tr><td>E-rickshaw, AGV, wheelchair (battery traction)</td><td>BLDC, or geared PMDC with a current-limited controller</td><td>High starting torque within the controller limit; regeneration possible</td></tr>
<tr><td>Precise speed or position</td><td>BLDC or PMDC with encoder feedback</td><td>Closed loop holds speed and position under changing load</td></tr>
<tr><td>Very fast, low-inertia motion</td><td>Coreless DC</td><td>Lowest rotor inertia</td></tr>
<tr><td>Replacing an existing large DC mill drive</td><td>Separately excited, like for like</td><td>Matches the installed drive and its field-weakening range</td></tr>
</tbody>
</table>
</div>

<div style="background: #fff3cd; border: 1px solid #ffeeba; padding: 15px; border-radius: 6px; margin: 20px 0;">
<strong>Field Rule of Thumb:</strong><br/>
If the load can ever be disconnected, do not use a series motor. If the motor runs many hours a day, cost brush replacement before choosing PMDC over BLDC. If the shaft must turn at a few hundred rpm or less, add a gearbox instead of a bigger motor.
</div>

<div style="background: #e8f4f8; border: 1px solid #bee5eb; padding: 15px; border-radius: 6px; margin: 20px 0;">
<strong>Design Guidance:</strong><br/>
Describe the load in torque and speed, not horsepower alone: two motors of equal power can differ widely in starting torque and speed regulation. Send the torque&ndash;speed points, duty and supply voltage, and the right type usually becomes obvious.
</div>

<hr/>


<h2>Frequently Asked Questions (FAQ)</h2>

<h3>Q1. What are the 4 types of DC motor?</h3>
<p>The four types usually listed are the <strong>DC series motor, the DC shunt motor, the DC compound motor and the permanent magnet DC (PMDC) motor</strong>. They differ in how the field is produced: a series field, a parallel shunt field, both, or permanent magnets. Separately excited motors are often added as a fifth type, and brushless DC (BLDC) motors are the modern, electronically commutated member of the family.</p>

<h3>Q2. What is the difference between series, shunt and compound motors?</h3>
<p>A series motor's field carries the armature current, so torque rises roughly with current squared and speed falls steeply with load; it starts strongly but overspeeds when unloaded. A shunt motor's field is across the supply, so flux and speed stay nearly constant. A compound motor has both fields, combining high starting torque with a safe no-load speed.</p>

<h3>Q3. Why should a DC series motor never be started without load?</h3>
<p>In a series motor the flux comes from the load current. With no load, current and flux become very small, so the motor must spin much faster to generate enough back EMF to balance the supply. In a linear model, cutting current to one-tenth raises speed about tenfold, enough to destroy the commutator and bearings. Couple series motors directly or through gears, never by belt.</p>

<h3>Q4. Is a BLDC motor a type of DC motor?</h3>
<p>Yes. A BLDC motor runs from a DC supply and has the same linear torque-speed behaviour as a PMDC motor, but its windings are on the stator and an electronic controller switches the phase currents instead of brushes. The windings carry switched, alternating currents, so BLDC motors are close relatives of permanent magnet synchronous motors.</p>

<h3>Q5. Which type of DC motor is used in electric vehicles?</h3>
<p>E-rickshaws and electric two-wheelers in India commonly use brushless motors, BLDC or permanent magnet synchronous, for their efficiency and low maintenance. Geared PMDC motors and transaxles remain common in golf carts, mobility devices and small utility vehicles. Series motors powered early EVs for their starting torque, but modern controllers give magnet motors the same benefit.</p>

<h3>Q6. Which DC motor has the best speed regulation?</h3>
<p>Shunt and separately excited motors hold speed best among wound-field types because their flux stays constant; the series motor is the worst. A PMDC motor behaves like a shunt motor, with droop set by armature resistance: 10 % from no load to full load in our 24 V example. For tighter control, run any DC motor closed loop with tacho, encoder or hall feedback.</p>
<hr/>

<h2>Conclusion: Choosing Among the Types of DC Motor</h2>

<p>The textbook types of DC motor describe field connections, but the load decides the choice. Series motors give torque but must never run unloaded; shunt and separately excited motors hold speed; compound motors handle shock loads. For most new machines below a few kilowatts the decision narrows to PMDC or BLDC, with or without a gearbox, plus a controller that supplies the starting torque and speed control.</p>

<p>Share your load profile and supply voltage through our <a href="/contact-us/">engineering enquiry page</a> and our engineers will suggest a motor type, frame and gear ratio.</p>

<div class="wp-block-columns are-vertically-aligned-center mr-top" style="background: #f8f9fa; border: 1px solid #dee2e6; border-radius: 8px; padding: 25px; margin: 30px 0;">
<div class="wp-block-column is-vertically-aligned-center" style="flex-basis:66.66%">
<h3 class="has-text-align-center" style="margin-top: 0;"><strong>Not Sure Which Type of DC Motor Fits Your Machine?</strong></h3>
<p style="margin-bottom: 0;">Send us your load torque and speed, duty cycle, supply voltage, running hours per day and operating environment. Globe Scott engineers will recommend a PMDC, BLDC or geared motor from our 15 W to 3,500 W ranges and propose a standard or custom design.</p>
</div>
<div class="wp-block-column is-vertically-aligned-center text-center" style="flex-basis:33.33%">
<div class="wp-block-buttons">
<div class="wp-block-button is-style-outline cubutton"><a class="wp-block-button__link has-black-color has-white-background-color has-text-color has-background" href="/contact-us/" style="font-weight: 700; padding: 12px 24px; border: 2px solid #0056b3; background-color: #0056b3; color: white;">Consult Our Engineers</a></div>
</div>
</div>
</div>

<div class="tags-list">
<strong>Tags:</strong> Types of DC Motor, DC Series Motor, DC Shunt Motor, Compound Motor, PMDC Motors, BLDC Motors, Globe Scott Motors
</div>

</div>
</article>

<div class="post-navigation">
<div class="row no-gutters">
<div class="col-md-6">
<div class="post-previous">
<a class="single-post-nav" href="/blog/custom-dc-motor-sourcing-oem-mistakes/">
<h4 class="post-title">How to Avoid Costly Mistakes When Sourcing Custom DC Motors for OEM Production</h4>
<h3 class="post-nav-title icon-left"><i class="fa fa-long-arrow-left"></i> Previous Post</h3>
</a>
</div>
</div>
<div class="col-md-6">
<div class="post-next">
<a class="single-post-nav" href="/blog/back-emf-dc-motor-formula-significance/">
<h4 class="post-title">Back EMF in a DC Motor: Formula, Significance and Worked Examples</h4>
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
<li><a href="/blog/back-emf-dc-motor-formula-significance/">Back EMF in a DC Motor: Formula &amp; Examples</a></li>
<li><a href="/blog/dc-motor-speed-control-methods-pwm/">DC Motor Speed Control Methods and PWM</a></li>
<li><a href="/blog/brushed-dc-vs-brushless-dc-motors-industrial-applications/">Brushed DC vs Brushless DC Motors</a></li>
<li><a href="/blog/pmdc-vs-bldc-motor-application-fit-guide/">PMDC vs BLDC: Application Fit Guide</a></li>
<li><a href="/blog/how-to-test-dc-motor-with-multimeter/">How to Test a DC Motor with a Multimeter</a></li>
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
          <span class="gsm-badge"><i class="fa fa-file-text-o"></i> Free Selection Chart</span>
          <h3 id="gsmModalTitle" class="gsm-modal-title">DC Motor Type Selection Chart</h3>
          <p class="gsm-modal-subtitle">Match your load, duty and supply to the right type of DC motor, with torque&ndash;speed behaviour and typical applications on one printable sheet.</p>
        </div>

        <ul class="gsm-modal-perks">
          <li><i class="fa fa-check-circle"></i> <span><strong>Type Comparison Table:</strong> Starting torque, speed regulation and brush maintenance for six motor types</span></li>
          <li><i class="fa fa-check-circle"></i> <span><strong>Load-to-Motor Decision Flow:</strong> Constant torque, fan and pump, traction, positioning and fast motion</span></li>
          <li><i class="fa fa-check-circle"></i> <span><strong>Fill-In Requirement Lines:</strong> Torque, speed, duty, supply and environment, ready to send for a quote</span></li>
        </ul>

        <form id="gsmLeadMagnetForm" accept-charset="UTF-8" action="https://app.formester.com/forms/4YfTiyKIi/submissions" method="POST" onsubmit="handleLeadMagnetSubmit(event)" novalidate>
          <input type="hidden" name="source" value="Types of DC Motors Lead Magnet">
          <input type="hidden" name="lead_magnet" value="DC Motor Type Selection Chart">
          <input type="hidden" name="page_url" value="https://www.globescott.net/blog/types-of-dc-motors-applications/">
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
        <h3 class="gsm-modal-title" style="color: #0b2545;">Your DC Motor Type Selection Chart is Ready!</h3>
        <p class="gsm-modal-subtitle" style="margin-bottom: 25px;">Thank you for registering. You can download the DC Motor Type Selection Chart immediately below.</p>

        <a id="gsmDownloadLink" href="/wp-content/uploads/2026/12/dc-motor-type-selection-chart.pdf" class="gsm-submit-btn" style="text-decoration: none; display: inline-flex; justify-content: center; align-items: center; gap: 8px;" download>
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
