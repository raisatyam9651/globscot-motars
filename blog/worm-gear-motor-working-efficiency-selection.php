<?php
$current_page     = 'worm-gear-motor-working-efficiency-selection';
$canonical_path   = 'blog/worm-gear-motor-working-efficiency-selection/';
$page_title       = 'Worm Gear Motor: Efficiency, Self-Locking | Globe Scott Motors';
$meta_description = 'Worm gear motor guide: how worm and wheel work, efficiency by ratio and lead angle, why self-locking fails under vibration, heat limits and a 24 V gate example.';
$og_image         = 'https://www.globescott.net/wp-content/uploads/2026/12/worm-gear-motor-working-efficiency-selection.jpg';
$body_class       = 'post-template-default single single-post postid-2467 single-format-standard wpb-js-composer js-comp-ver-6.1 vc_responsive';

$extra_head_content = <<<'GSMJSONLD'
<script type="application/ld+json">
{
  "@context": "https://schema.org",
  "@graph": [
    {
      "@type": "BlogPosting",
      "@id": "https://www.globescott.net/blog/worm-gear-motor-working-efficiency-selection/#article",
      "isPartOf": {
        "@id": "https://www.globescott.net/blog/worm-gear-motor-working-efficiency-selection/"
      },
      "mainEntityOfPage": {
        "@id": "https://www.globescott.net/blog/worm-gear-motor-working-efficiency-selection/"
      },
      "headline": "Worm Gear Motor: How It Works, Efficiency, Self-Locking and Selection",
      "name": "Worm Gear Motor: How It Works, Efficiency, Self-Locking and Selection",
      "description": "Worm gear motor guide: how worm and wheel work, efficiency by ratio and lead angle, why self-locking fails under vibration, heat limits and a 24 V gate example.",
      "url": "https://www.globescott.net/blog/worm-gear-motor-working-efficiency-selection/",
      "datePublished": "2026-12-08",
      "dateModified": "2026-12-08",
      "inLanguage": "en-IN",
      "articleSection": "Gearing, Motor Selection, Engineering",
      "keywords": "worm gear motor, worm gear motor 12v high torque, worm gear motor 24v, worm gear motor applications, worm gearbox and motor, self locking worm gear, worm gear efficiency, worm gear motor price",
      "wordCount": 2690,
      "image": {
        "@id": "https://www.globescott.net/blog/worm-gear-motor-working-efficiency-selection/#primaryimage"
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
      "@id": "https://www.globescott.net/blog/worm-gear-motor-working-efficiency-selection/#primaryimage",
      "url": "https://www.globescott.net/wp-content/uploads/2026/12/worm-gear-motor-working-efficiency-selection.jpg",
      "contentUrl": "https://www.globescott.net/wp-content/uploads/2026/12/worm-gear-motor-working-efficiency-selection.jpg",
      "width": 1200,
      "height": 675,
      "caption": "A worm gear motor: a steel worm on the motor shaft driving a bronze wheel at right angles."
    },
    {
      "@type": "BreadcrumbList",
      "@id": "https://www.globescott.net/blog/worm-gear-motor-working-efficiency-selection/#breadcrumb",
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
          "name": "Worm Gear Motor Guide",
          "item": "https://www.globescott.net/blog/worm-gear-motor-working-efficiency-selection/"
        }
      ]
    },
    {
      "@type": "FAQPage",
      "@id": "https://www.globescott.net/blog/worm-gear-motor-working-efficiency-selection/#faq",
      "mainEntity": [
        {
          "@type": "Question",
          "name": "What is a worm gear motor used for?",
          "acceptedAnswer": {
            "@type": "Answer",
            "text": "A worm gear motor is used where a compact right-angle drive and a high single-stage reduction are needed at modest power: gate and barrier operators, bed actuators, wheelchairs, packaging conveyors and winches. It suits short or intermittent duty best, because its lower efficiency becomes heat that the gearbox must shed."
          }
        },
        {
          "@type": "Question",
          "name": "Is a worm gear self-locking?",
          "acceptedAnswer": {
            "@type": "Answer",
            "text": "Only some worm gears are, and only reliably at standstill. A worm is statically self-locking when its lead angle is smaller than the friction angle, which in practice usually means a single-start worm at a high ratio. Vibration, shock, lubricant and temperature lower friction, and a statically locked worm can then back-drive. Never use self-locking in place of a brake where a load can fall or run back."
          }
        },
        {
          "@type": "Question",
          "name": "Why is a worm gear motor less efficient than a planetary gear motor?",
          "acceptedAnswer": {
            "@type": "Answer",
            "text": "Worm teeth slide across the wheel instead of rolling, so friction turns part of the input into heat. Single-start worms at 40:1 to 60:1 run at roughly 50–65 % once moving and below 50 % at start-up, while a two-stage planetary gearbox reaching similar ratios typically keeps about 94 %."
          }
        },
        {
          "@type": "Question",
          "name": "Should I choose a 12 V or 24 V worm gear motor for high torque?",
          "acceptedAnswer": {
            "@type": "Answer",
            "text": "Both voltages can deliver the same output torque, because torque comes from the gear ratio and the motor current. A 24 V motor draws half the current for the same power, which halves cable voltage drop. In our 400 kg sliding-gate example, a 10 m cable loses about 13 % of a 12 V supply while running, against about 3 % at 24 V. Choose 12 V mainly when the system already runs on a 12 V battery."
          }
        },
        {
          "@type": "Question",
          "name": "How do I calculate the ratio of a worm gearbox?",
          "acceptedAnswer": {
            "@type": "Answer",
            "text": "Divide the number of wheel teeth by the number of worm starts. A 40-tooth wheel gives 40:1 with a single-start worm, 20:1 with two starts and 10:1 with four starts. To choose a ratio, divide the motor's loaded speed by the required output speed, then check motor torque as output torque ÷ (ratio × gearbox efficiency), using the lower starting efficiency for breakaway."
          }
        },
        {
          "@type": "Question",
          "name": "What does a worm gear motor cost in India?",
          "acceptedAnswer": {
            "@type": "Answer",
            "text": "Prices depend on power, AC or DC supply, ratio, brake and build quality. On IndiaMART category pages updated in early December 2026, most three-phase AC worm geared motors from 0.18 to 1.5 kW were listed at about ₹4,400–₹12,500 per piece, and PMDC worm geared motor listings ranged from about ₹3,000 (100 W) to ₹8,500 (250 W, 180 V DC). These are sellers' asking prices, often excluding GST. Our geared motor price guide explains the cost drivers."
          }
        }
      ]
    },
    {
      "@type": "WebPage",
      "@id": "https://www.globescott.net/blog/worm-gear-motor-working-efficiency-selection/",
      "url": "https://www.globescott.net/blog/worm-gear-motor-working-efficiency-selection/",
      "name": "Worm Gear Motor: Efficiency, Self-Locking | Globe Scott Motors",
      "description": "Worm gear motor guide: how worm and wheel work, efficiency by ratio and lead angle, why self-locking fails under vibration, heat limits and a 24 V gate example.",
      "inLanguage": "en-IN",
      "isPartOf": {
        "@id": "https://www.globescott.net/#website"
      },
      "breadcrumb": {
        "@id": "https://www.globescott.net/blog/worm-gear-motor-working-efficiency-selection/#breadcrumb"
      },
      "primaryImageOfPage": {
        "@id": "https://www.globescott.net/blog/worm-gear-motor-working-efficiency-selection/#primaryimage"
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
<h1>Worm Gear Motor: How It Works, Efficiency, Self-Locking and Selection</h1>
<nav aria-label="breadcrumb">
<ol class="breadcrumb justify-content-center"><li class="breadcrumb-item"><a class="home" href="/">Home</a></li><li class="breadcrumb-item"><a href="/blog/">Blog</a></li><li class="breadcrumb-item active" aria-current="page">Worm Gear Motor Guide</li></ol> </nav>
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
<article class="post-2467 post type-post status-publish format-standard has-post-thumbnail hentry category-gearing category-motor-selection category-engineering tag-worm-gear-motor tag-geared-motors tag-self-locking-worm-gear tag-gearbox-efficiency tag-pmdc-motors tag-globe-scott-motors" id="post-2467">

<img alt="Worm gear motor with a PMDC motor and right-angle worm gearbox for gate, actuator and conveyor drives" class="img-fluid full-thumb-img" src="/wp-content/uploads/2026/12/worm-gear-motor-working-efficiency-selection.jpg" width="1200" height="675" loading="eager" fetchpriority="high"/>

<div class="blog-meta-info mb-15">
<ul>
<li><i class="fa fa-user-o"></i>GLOBE SCOTT MOTORS</li>
<li><i aria-hidden="true" class="fa fa-area-chart"></i>Gearing, Selection, Engineering</li>
<li><i class="fa fa-comment-o"></i>0 Comments</li>
</ul>
</div>

<div class="blog-inner-blog">

<p>A <strong>worm gear motor</strong> pairs a DC or AC motor with a worm and wheel set that turns the drive through 90&deg; and reduces speed by 5:1 to 60:1 in a single stage. That compact right-angle package is why worm drives sit inside gate operators, bed actuators, wheelchairs, conveyors and winches. It is also why they get misapplied: efficiency, self-locking and heat rating all change with ratio, and a catalogue's headline torque shows none of them.</p>

<p>Our guide to <a href="/blog/high-torque-low-speed-dc-motor-selection/">high torque low speed DC motor selection</a> compares gear types broadly. Here we go inside the worm set: lead angle, a calculated efficiency table, static versus dynamic self-locking, heat in a 45 &deg;C summer, and a 12 V versus 24 V gate example.</p>

<div class="alert alert-info gsm-quick-summary" style="background-color: #f0f7fd; border-left: 4px solid #0056b3; padding: 15px; margin: 25px 0;">
<strong>Quick Summary:</strong> Worm ratio equals wheel teeth divided by worm starts, and efficiency is set by the lead angle: above 85 % for multi-start worms at low ratios, roughly 50&ndash;65 % for single-start worms at 40:1 to 60:1, and below 50 % at breakaway. Static self-locking is real, but vibration can defeat it, so suspended and inclined loads need a brake. On continuous duty, check the gearbox's thermal rating as well as its torque rating.
</div>

<h2>How a Worm Gear Motor Works</h2>

<h3>Worm, Wheel and Ratio</h3>

<p>The motor shaft carries a worm: a screw with one or more threads, called starts. The worm meshes with a toothed wheel whose axis sits at 90&deg; to it. Each revolution of the worm advances the wheel by as many teeth as the worm has starts, so the ratio is:</p>

<div class="gsm-equation">\[ i = \frac{Z_2}{z_1} \qquad (Z_2 = \text{wheel teeth}, \; z_1 = \text{worm starts}) \]</div>

<p>A single-start worm with a 40-tooth wheel gives 40:1; the same wheel gives 20:1 with a two-start worm and 10:1 with four starts. This is how one worm stage reaches 60:1 where a spur or planetary train needs two or three stages.</p>

<h3>Lead Angle Sets Almost Everything</h3>

<p>The thread's lead angle &lambda; depends on the number of starts and the worm's diameter factor q, its pitch diameter divided by the axial module:</p>

<div class="gsm-equation">\[ \tan \lambda = \frac{z_1}{q} \]</div>

<p>With q = 10, a single-start worm has &lambda; &asymp; 5.7&deg;, a two-start 11.3&deg; and a four-start 21.8&deg;. At small lead angles the worm teeth slide across the wheel teeth almost sideways instead of rolling. That sliding causes the three traits that define worm gearing: friction loss, heat and the possibility of self-locking.</p>

<p>Because contact is sliding, the worm is case-hardened ground steel and the wheel is usually phosphor bronze, which conforms during running-in and resists scuffing. The bronze wheel is the wearing part: most of a worm gearbox's life is wheel life.</p>

<hr/>

<h2>Worm Gear Motor Efficiency: Why It Falls as Ratio Rises</h2>

<p>With the worm driving the wheel, the mesh efficiency is:</p>

<div class="gsm-equation">\[ \eta = \frac{\tan \lambda}{\tan(\lambda + \varphi')}, \qquad \varphi' = \arctan\!\left(\frac{\mu}{\cos \alpha_n}\right) \]</div>

<p>Here &mu; is the sliding friction coefficient and &alpha;<sub>n</sub> the normal pressure angle, commonly 20&deg;. Friction is higher at standstill and at low sliding speed, lower once an oil film forms. The table assumes &alpha;<sub>n</sub> = 20&deg;, &mu; = 0.05 running and &mu; = 0.10 at standstill. These are mesh efficiencies; bearings, seals and churning take a few per cent more.</p>

<div class="table-responsive">
<table class="table table-bordered table-striped" style="margin: 20px 0;">
<thead>
<tr style="background-color: #212529; color: #fff;">
<th>Ratio</th><th>Starts / Wheel Teeth</th><th>Lead Angle &lambda;</th><th>Running Efficiency (&mu; = 0.05)</th><th>Starting Efficiency (&mu; = 0.10)</th><th>Back-Driving Efficiency When Running</th><th>Statically Self-Locking?</th>
</tr>
</thead>
<tbody>
<tr><td><strong>5:1</strong></td><td>6 / 30</td><td>31.0&deg;</td><td>89 %</td><td>80 %</td><td>88 %</td><td>No</td></tr>
<tr><td><strong>10:1</strong></td><td>4 / 40</td><td>21.8&deg;</td><td>86 %</td><td>76 %</td><td>85 %</td><td>No</td></tr>
<tr><td><strong>20:1</strong></td><td>2 / 40</td><td>11.3&deg;</td><td>78 %</td><td>64 %</td><td>73 %</td><td>No</td></tr>
<tr><td><strong>40:1</strong></td><td>1 / 40</td><td>5.7&deg;</td><td>65 %</td><td>48 %</td><td>47 %</td><td>Yes</td></tr>
<tr><td><strong>60:1</strong></td><td>1 / 60 (q = 12)</td><td>4.8&deg;</td><td>61 %</td><td>44 %</td><td>36 %</td><td>Yes</td></tr>
</tbody>
</table>
</div>

<p>Three conclusions follow. First, efficiency tracks the lead angle: going from four starts to two costs about 8 points here, and from two to one about 13 more. Second, starting efficiency is far below running efficiency. At 40:1 the motor needs about 35 % more torque to break the load away than to keep it moving (0.65 &divide; 0.48 &asymp; 1.36), so size peak torque and the current limit for breakaway. Third, catalogue efficiencies are quoted at a stated input speed, often a four-pole AC motor's 1,400 rpm or so; a DC motor running slower sees lower sliding speed, higher friction and a lower figure.</p>

<div style="background: #fff3cd; border: 1px solid #ffeeba; padding: 15px; border-radius: 6px; margin: 20px 0;">
<strong>Field Rule of Thumb:</strong><br/>
Expect a single-start worm to deliver only 50&ndash;65 % of the motor's power to the load once running, and less than half at breakaway. If a continuous-duty drive needs more than about 30:1, price a two-stage helical or planetary gearbox alongside the worm before deciding.
</div>

<hr/>

<h2>Self-Locking Worm Gear: Static Versus Dynamic</h2>

<p>A load on the output tries to drive the worm backwards through the wheel. The back-driving efficiency is:</p>

<div class="gsm-equation">\[ \eta_{back} = \frac{\tan(\lambda - \varphi')}{\tan \lambda} \]</div>

<p>When &lambda; &le; &phi;&prime; this is zero or negative and the gear cannot be back-driven from rest: it is statically self-locking. At that friction, forward efficiency is below 50 %, hence the rule that a worm which genuinely self-locks cannot exceed 50 % efficiency at start-up.</p>

<p>The catch is the word &ldquo;static&rdquo;. In the table, the 40:1 and 60:1 sets lock at standstill (&mu; = 0.10), yet once moving (&mu; = 0.05) they back-drive at 47 % and 36 % efficiency. A <a href="https://www.machinedesign.com/mechanical-drives/self-locking-worm-gears-fact-or-fiction" target="_blank" rel="noopener">Machine Design analysis of self-locking worm gears</a> gives a similar case: a 5&deg; lead angle locks with a static friction coefficient of 0.13 (7.4&deg;), but shock or vibration can drop it to 0.08 (4.6&deg;) and back-driving begins, then continues as friction falls with speed. The author's firm investigated two injury accidents on lifting devices whose designers relied on self-locking instead of a brake.</p>

<h3>Where You Must Still Fit a Brake</h3>
<p>Fit a brake on hoists, lifts and winches; inclined conveyors and raising platforms; wheelchairs and gates on slopes; and any drive on a vibrating structure. A fail-safe, spring-applied electromagnetic brake holds when power is lost; see our <a href="/blog/dc-motor-electromagnetic-brake-sizing-wiring/">electromagnetic brake guide</a> for sizing and wiring. Size it assuming the gear passes the full load torque back to the motor (&eta;<sub>back</sub> = 1), ignoring friction that may vanish under vibration.</p>

<p>The opposite case matters too. A sliding gate must be pushed open by hand during a power cut, and a wheelchair must freewheel when pushed, so a self-locking worm there needs a manual release lever or key.</p>

<hr/>

<h2>Thermal Capacity: The Rating That Catches Worm Gearboxes Out</h2>

<p>Every watt the mesh loses becomes heat in the oil and housing, and the housing sheds heat roughly in proportion to its surface area and its temperature rise above ambient:</p>

<div class="gsm-equation">\[ Q_{loss} = P_{in}\,(1 - \eta), \qquad Q_{diss} \approx h \, A \, \Delta T \]</div>

<p>Take a small worm gearbox with 0.12 m&sup2; of housing surface, a combined convection-and-radiation coefficient h &asymp; 18 W/m&sup2;&middot;K in still air, 45 &deg;C ambient (an Indian summer inside an enclosure) and a 95 &deg;C oil limit. It sheds about 18 &times; 0.12 &times; 50 = 108 W. At 60 % efficiency that caps continuous input at 108 &divide; 0.40 = 270 W; at 85 % the same housing passes 720 W. On S1 duty the thermal rating, not the torque rating, is often the real limit for high-ratio worms.</p>

<p>Intermittent duty (S2, S3) lets the housing cool between operations, which is why worms suit gates, actuators and lifts better than conveyors that run all shift. <a href="https://www.iso.org/standard/91228.html" target="_blank" rel="noopener">ISO 14521</a>, the international method for worm gear load capacity, treats temperature as a rating limit alongside wear, pitting and tooth breakage. To gain margin, lower the worm ratio with a spur pre-stage, use the maker's approved synthetic lubricant, add fins or a fan, and keep direct sun off the box.</p>

<hr/>

<h2>Backlash, Wear and Lubrication</h2>

<h3>Backlash</h3>
<p>The worm's axial float adds to tooth clearance and backlash grows as the bronze wears, so a worm set typically has more lost motion than a precision planetary gearhead. That is fine for gates and conveyors, where load does not reverse mid-motion. For positioning against reversing loads, see our <a href="/blog/planetary-gear-motor-working-ratios-selection/">planetary gear motor guide</a>.</p>

<h3>Wear and Running-In</h3>
<p>The wheel beds in over its first hours and efficiency rises as it does, so a new box can run warmer at first. Long-term wear increases backlash and eventually pits the teeth. Warning signs are rising current at the same load, bronze particles in drained oil, output play and new noise; see our article on <a href="/blog/geared-motor-making-noise-causes-diagnosis-solutions/">geared motor noise</a>.</p>

<h3>Lubrication and Mounting Position</h3>
<p>Larger worm boxes have fill, level and drain plugs placed for one mounting position (worm above, below or beside the wheel), so state it on the order. Use only the lubricant the maker specifies: polyglycol (PAG) oils, common in worm sets, must not be mixed with mineral oils.</p>

<!-- In-Content Lead Magnet Callout Card -->
<div class="gsm-lead-magnet-callout" style="background: linear-gradient(135deg, #0b2545 0%, #134074 100%); color: #ffffff; border-radius: 10px; padding: 25px 30px; margin: 35px 0; box-shadow: 0 10px 25px rgba(11, 37, 69, 0.15); display: flex; flex-wrap: wrap; align-items: center; justify-content: space-between; gap: 20px;">
<div style="flex: 1 1 320px;">
<span style="display: inline-block; background: #eef4f8; color: #0b2545; font-size: 12px; font-weight: 700; text-transform: uppercase; letter-spacing: 0.8px; padding: 4px 10px; border-radius: 4px; margin-bottom: 10px;">&#9889; Free Engineering Resource</span>
<h3 style="color: #ffffff; margin: 0 0 8px 0; font-size: 22px; font-weight: 700;">Download the Worm Gear Motor Selection Sheet</h3>
<p style="color: #d0e1fd; font-size: 14.5px; margin: 0; line-height: 1.5;">A printable sheet covering ratio, running and starting efficiency, self-locking and brake checks, gearbox heat and 12 V versus 24 V current, with a worm efficiency reference table.</p>
</div>
<div style="flex: 0 0 auto;">
<button type="button" onclick="openLeadMagnetModal()" class="btn" style="background: #ffaa00; color: #111; font-weight: 700; font-size: 15px; padding: 12px 24px; border-radius: 6px; border: none; cursor: pointer; display: inline-flex; align-items: center; gap: 8px; box-shadow: 0 4px 14px rgba(255, 170, 0, 0.35); transition: transform 0.2s, background 0.2s;">
<i class="fa fa-file-pdf-o" style="font-size: 17px;"></i> Download Free PDF
</button>
</div>
</div>

<hr/>

<h2>Worm Gear Motor Applications</h2>

<div class="table-responsive">
<table class="table table-bordered table-striped" style="margin: 20px 0;">
<thead>
<tr style="background-color: #212529; color: #fff;">
<th>Application</th><th>Why a Worm Suits It</th><th>What to Check</th>
</tr>
</thead>
<tbody>
<tr><td><strong>Sliding and swing gates, barriers</strong></td><td>Right angle, high ratio, resists forcing</td><td>Manual release, S3 duty, monsoon sealing</td></tr>
<tr><td><strong>Bed and furniture actuators</strong></td><td>Compact, quiet, holds position</td><td>Short duty limit, end-stop current</td></tr>
<tr><td><strong>Wheelchairs and mobility aids</strong></td><td>Motor sits alongside the wheel</td><td>Freewheel lever, fail-safe brake for ramps</td></tr>
<tr><td><strong>Packaging and light conveyors</strong></td><td>Low cost for a given ratio</td><td>Thermal rating on S1, energy cost</td></tr>
<tr><td><strong>Winches and hoists</strong></td><td>High ratio in one stage</td><td>Brake mandatory; shock loads</td></tr>
</tbody>
</table>
</div>

<p>For lifting duties, our guide to <a href="/blog/dc-gear-motors-for-winches-torque-speed-load-selection-guide/">DC gear motors for winches</a> works through rope pull, drum diameter and duty.</p>

<hr/>

<h2>Worked Example: Sizing a 24 V Worm Gear Motor for a Sliding Gate</h2>

<p>Assumptions: a 400 kg sliding gate on V-groove wheels with an effective rolling-resistance coefficient of 0.05 (allowing for dirt and misalignment), acceleration to 0.2 m/s in 1 s, a rack and pinion with a 60 mm pitch-diameter pinion, a 4 m opening, 10 open-and-close cycles in the busiest hour, and a 24 V supply with battery backup. Wind load on solid gates must be checked separately.</p>

<div class="gsm-equation">\[ F_{roll} = 0.05 \times 400 \times 9.81 \approx 196\,\mathrm{N}, \qquad F_{acc} = 400 \times 0.2 = 80\,\mathrm{N} \]</div>

<div class="gsm-equation">\[ T_{run} = 196 \times 0.03 \approx 5.9\,\mathrm{Nm}, \qquad T_{peak} = 276 \times 0.03 \approx 8.3\,\mathrm{Nm} \]</div>

<p>At 0.2 m/s the 30 mm-radius pinion turns at about 64 rpm. A motor loaded at 2,000 rpm driving a 30:1 single-start worm gives 66.7 rpm, or 0.21 m/s. Taking 65 % running efficiency and 48 % at breakaway:</p>

<div class="gsm-equation">\[ T_{m,run} = \frac{5.9}{30 \times 0.65} \approx 0.30\,\mathrm{Nm}, \qquad T_{m,start} = \frac{8.3}{30 \times 0.48} \approx 0.58\,\mathrm{Nm} \]</div>

<p>Running shaft power is 0.30 Nm &times; 209 rad/s &asymp; 63 W, or about 84 W input at an assumed 75 % motor efficiency. Breakaway current is roughly 1.9 times running current, since PMDC current is close to proportional to torque. With a 10 m run in 1.5 mm&sup2; copper (about 0.23 &Omega; out and back):</p>

<div class="table-responsive">
<table class="table table-bordered table-hover" style="margin: 25px 0;">
<thead style="background-color: #0056b3; color: white;">
<tr><th>Parameter</th><th>12 V Worm Gear Motor</th><th>24 V Worm Gear Motor</th></tr>
</thead>
<tbody>
<tr><td><strong>Running current</strong></td><td>7.0 A</td><td>3.5 A</td></tr>
<tr><td><strong>Breakaway current (approx.)</strong></td><td>13.4 A</td><td>6.7 A</td></tr>
<tr><td><strong>Cable drop while running</strong></td><td>1.6 V (13 % of supply)</td><td>0.8 V (3 % of supply)</td></tr>
<tr><td><strong>Cable drop at breakaway</strong></td><td>3.1 V (26 % of supply)</td><td>1.5 V (6 % of supply)</td></tr>
<tr><td><strong>Verdict</strong></td><td>Needs heavier cable or a short run</td><td>Preferred for this gate</td></tr>
</tbody>
</table>
</div>

<p>A 12 V worm gear motor delivers the same high torque at the pinion, but needs twice the current, and a 26 % sag at breakaway can stall a marginal motor. Choose 12 V only when the machine already runs on a 12 V battery, and size the cable for it.</p>

<p>Each 4 m stroke takes about 19 s, so 10 cycles an hour is about 11 % on time, and the gearbox's 22 W of loss while moving (63 W &times; 0.35) is trivial. A 24 V PMDC motor of around 100 W with a 30:1 worm reduction is the starting point. Static self-locking stops the gate being forced open at rest, but it still needs a manual release, and obstruction safety must come from current sensing and safety edges, never from the gearbox.</p>

<p>If you have a gate, actuator or lift with a known load, speed and duty, <a href="/contact-us/">send us the specification</a> and our engineers will check ratio, efficiency and brake needs against our PMDC range.</p>

<hr/>

<h2>Worm vs Planetary vs Helical: Which Gearbox and Motor?</h2>

<div class="table-responsive">
<table class="table table-bordered table-striped" style="margin: 20px 0;">
<thead>
<tr style="background-color: #212529; color: #fff;">
<th>Property</th><th>Worm</th><th>Planetary</th><th>Helical</th>
</tr>
</thead>
<tbody>
<tr><td><strong>Shaft arrangement</strong></td><td>Right angle</td><td>In-line (coaxial)</td><td>Parallel or in-line</td></tr>
<tr><td><strong>Ratio per stage</strong></td><td>5:1 to 60:1 or more</td><td>3:1 to 10:1</td><td>Up to about 8:1</td></tr>
<tr><td><strong>Efficiency at about 30:1</strong></td><td>Roughly 50&ndash;70 % (single start)</td><td>About 94 % (two stages)</td><td>About 92 % (two stages)</td></tr>
<tr><td><strong>Back-driving</strong></td><td>Resisted; static locking possible at high ratios</td><td>Freely back-drivable</td><td>Freely back-drivable</td></tr>
<tr><td><strong>Backlash</strong></td><td>Moderate, grows with wheel wear</td><td>Lowest; precision classes available</td><td>Low to moderate</td></tr>
<tr><td><strong>Thermal limit on S1</strong></td><td>Often the binding rating</td><td>Rarely binding</td><td>Rarely binding</td></tr>
<tr><td><strong>Cost at high ratio</strong></td><td>Low</td><td>Higher</td><td>Moderate</td></tr>
</tbody>
</table>
</div>

<p>Choose a worm for right-angle packaging, high ratios on intermittent duty and resistance to push-back; planetary for the most torque in a small in-line envelope and low backlash with BLDC and encoder drives; helical for efficient continuous duty, where a few years of energy savings usually outweigh any price difference.</p>

<hr/>

<h2>Globe Scott PMDC Motors with Worm Gearboxes</h2>

<p>Our <a href="/products-pmdc-motors/">PMDC motors</a> cover 12&ndash;220 V DC and 15&ndash;1,500 W, with worm or spur gearboxes, power-off electromagnetic brakes, optical encoders and PWM controllers as options. The <a href="/products-geared-motors/">industrial geared motor ranges</a> include the A80 series (40&ndash;200 W; 9:1 to 61:1, including 30:1), A92 (150&ndash;400 W; 15:1 to 75:1) and A114 (1,000&ndash;3,000 W; 60:1 and 80:1), for S1&ndash;S3 duty with IP20&ndash;IP44 protection. For the gate example, the A80 range covers the power and ratio; we confirm gear type, brake and sealing against the real load.</p>

<hr/>

<h2>Frequently Asked Questions (FAQ)</h2>

<h3>Q1. What is a worm gear motor used for?</h3>
<p>A worm gear motor is used where a compact right-angle drive and a high single-stage reduction are needed at modest power: gate and barrier operators, bed actuators, wheelchairs, packaging conveyors and winches. It suits <strong>short or intermittent duty</strong> best, because its lower efficiency becomes heat that the gearbox must shed.</p>

<h3>Q2. Is a worm gear self-locking?</h3>
<p>Only some worm gears are, and only reliably at standstill. A worm is statically self-locking when its lead angle is smaller than the friction angle, which in practice usually means a single-start worm at a high ratio. Vibration, shock, lubricant and temperature lower friction, and a statically locked worm can then back-drive. <strong>Never use self-locking in place of a brake</strong> where a load can fall or run back.</p>

<h3>Q3. Why is a worm gear motor less efficient than a planetary gear motor?</h3>
<p>Worm teeth slide across the wheel instead of rolling, so friction turns part of the input into heat. <strong>Single-start worms at 40:1 to 60:1</strong> run at roughly 50–65 % once moving and below 50 % at start-up, while a two-stage planetary gearbox reaching similar ratios typically keeps about 94 %.</p>

<h3>Q4. Should I choose a 12 V or 24 V worm gear motor for high torque?</h3>
<p>Both voltages can deliver the same output torque, because torque comes from the gear ratio and the motor current. A <strong>24 V motor draws half the current</strong> for the same power, which halves cable voltage drop. In our 400 kg sliding-gate example, a 10 m cable loses about 13 % of a 12 V supply while running, against about 3 % at 24 V. Choose 12 V mainly when the system already runs on a 12 V battery.</p>

<h3>Q5. How do I calculate the ratio of a worm gearbox?</h3>
<p>Divide the number of wheel teeth by the number of worm starts. A 40-tooth wheel gives 40:1 with a single-start worm, 20:1 with two starts and 10:1 with four starts. To choose a ratio, divide the motor's loaded speed by the required output speed, then check motor torque as output torque ÷ (ratio × gearbox efficiency), using the lower <strong>starting efficiency</strong> for breakaway.</p>

<h3>Q6. What does a worm gear motor cost in India?</h3>
<p>Prices depend on power, AC or DC supply, ratio, brake and build quality. On IndiaMART category pages updated in early December 2026, most three-phase AC worm geared motors from 0.18 to 1.5 kW were listed at about ₹4,400–₹12,500 per piece, and PMDC worm geared motor listings ranged from about ₹3,000 (100 W) to ₹8,500 (250 W, 180 V DC). These are sellers' asking prices, often excluding GST. Our <a href="/blog/geared-motor-price-in-india-cost-guide/">geared motor price guide</a> explains the cost drivers.</p>

<hr/>

<h2>Conclusion and Engineering Next Steps</h2>

<p>A worm gear motor is the right tool when you need a right angle, a high ratio in one compact stage and resistance to push-back, on duty short enough for the gearbox to shed its heat. Select it from the lead angle outwards: running and starting efficiency, whether it locks and whether that matters, thermal capacity at your ambient, then voltage and current. Where the drive runs all shift or must position precisely, compare planetary and helical gearing first.</p>

<div class="wp-block-columns are-vertically-aligned-center mr-top" style="background: #f8f9fa; border: 1px solid #dee2e6; border-radius: 8px; padding: 25px; margin: 30px 0;">
<div class="wp-block-column is-vertically-aligned-center" style="flex-basis:66.66%">
<h3 class="has-text-align-center" style="margin-top: 0;"><strong>Choosing a Worm Gear Motor for a Gate, Actuator or Lift?</strong></h3>
<p style="margin-bottom: 0;">Send us the output torque and speed, breakaway load, duty cycle, supply voltage, mounting position and holding requirement. Globe Scott engineers will check worm ratio, efficiency, gearbox heat and brake sizing, and propose a standard or custom PMDC worm gear motor.</p>
</div>
<div class="wp-block-column is-vertically-aligned-center text-center" style="flex-basis:33.33%">
<div class="wp-block-buttons">
<div class="wp-block-button is-style-outline cubutton"><a class="wp-block-button__link has-black-color has-white-background-color has-text-color has-background" href="/contact-us/" style="font-weight: 700; padding: 12px 24px; border: 2px solid #0056b3; background-color: #0056b3; color: white;">Consult Our Engineers</a></div>
</div>
</div>
</div>

<div class="tags-list">
<strong>Tags:</strong> Worm Gear Motor, Geared Motors, Self-Locking Worm Gear, Gearbox Efficiency, PMDC Motors, Globe Scott Motors
</div>

</div>
</article>

<div class="post-navigation">
<div class="row no-gutters">
<div class="col-md-6">
<div class="post-previous">
<a class="single-post-nav" href="/blog/ev-motor-manufacturers-india-supplier-guide/">
<h4 class="post-title">EV Motor Manufacturers in India: How to Choose a Traction Motor Supplier</h4>
<h3 class="post-nav-title icon-left"><i class="fa fa-long-arrow-left"></i> Previous Post</h3>
</a>
</div>
</div>
<div class="col-md-6">
<div class="post-next">
<a class="single-post-nav" href="/blog/planetary-gear-motor-working-ratios-selection/">
<h4 class="post-title">Planetary Gear Motor: How It Works, Ratios, Backlash and How to Select One</h4>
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
<li><a href="/blog/high-torque-low-speed-dc-motor-selection/">High Torque Low Speed DC Motor Selection</a></li>
<li><a href="/blog/planetary-gear-motor-working-ratios-selection/">Planetary Gear Motor: Ratios &amp; Selection</a></li>
<li><a href="/blog/dc-motor-electromagnetic-brake-sizing-wiring/">DC Motor Electromagnetic Brake Sizing</a></li>
<li><a href="/blog/dc-gear-motors-for-winches-torque-speed-load-selection-guide/">DC Gear Motors for Winches</a></li>
<li><a href="/blog/geared-motor-making-noise-causes-diagnosis-solutions/">Geared Motor Noise: Causes &amp; Fixes</a></li>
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
          <span class="gsm-badge"><i class="fa fa-file-text-o"></i> Free Selection Sheet</span>
          <h3 id="gsmModalTitle" class="gsm-modal-title">Worm Gear Motor Selection Sheet</h3>
          <p class="gsm-modal-subtitle">Select a worm gear motor in six steps, from load and duty through efficiency, heat and holding to the details your supplier needs.</p>
        </div>

        <ul class="gsm-modal-perks">
          <li><i class="fa fa-check-circle"></i> <span><strong>Efficiency Reference Table:</strong> Running and starting efficiency by ratio and lead angle</span></li>
          <li><i class="fa fa-check-circle"></i> <span><strong>Holding Checks:</strong> Static versus dynamic self-locking, manual release and brake torque</span></li>
          <li><i class="fa fa-check-circle"></i> <span><strong>Heat and Supply Checks:</strong> Gearbox heat, duty cycle and 12 V versus 24 V current</span></li>
        </ul>

        <form id="gsmLeadMagnetForm" accept-charset="UTF-8" action="https://app.formester.com/forms/4YfTiyKIi/submissions" method="POST" onsubmit="handleLeadMagnetSubmit(event)" novalidate>
          <input type="hidden" name="source" value="Worm Gear Motor Guide Lead Magnet">
          <input type="hidden" name="lead_magnet" value="Worm Gear Motor Selection Sheet">
          <input type="hidden" name="page_url" value="https://www.globescott.net/blog/worm-gear-motor-working-efficiency-selection/">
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
        <h3 class="gsm-modal-title" style="color: #0b2545;">Your Worm Gear Motor Selection Sheet is Ready!</h3>
        <p class="gsm-modal-subtitle" style="margin-bottom: 25px;">Thank you for registering. You can download the Worm Gear Motor Selection Sheet immediately below.</p>

        <a id="gsmDownloadLink" href="/wp-content/uploads/2026/12/worm-gear-motor-selection-sheet.pdf" class="gsm-submit-btn" style="text-decoration: none; display: inline-flex; justify-content: center; align-items: center; gap: 8px;" download>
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
