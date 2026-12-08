<?php
$current_page     = 'planetary-gear-motor-working-ratios-selection';
$canonical_path   = 'blog/planetary-gear-motor-working-ratios-selection/';
$page_title       = 'Planetary Gear Motor: Ratios & Selection | Globe Scott Motors';
$meta_description = 'Planetary gear motor guide: the sun-planet-ring ratio formula, stage efficiency, backlash in arc-min, overhung load and a 24 V BLDC two-stage sizing example.';
$og_image         = 'https://www.globescott.net/wp-content/uploads/2026/12/planetary-gear-motor-working-ratios-selection.jpg';
$body_class       = 'post-template-default single single-post postid-2468 single-format-standard wpb-js-composer js-comp-ver-6.1 vc_responsive';

$extra_head_content = <<<'GSMJSONLD'
<script type="application/ld+json">
{
  "@context": "https://schema.org",
  "@graph": [
    {
      "@type": "BlogPosting",
      "@id": "https://www.globescott.net/blog/planetary-gear-motor-working-ratios-selection/#article",
      "isPartOf": {
        "@id": "https://www.globescott.net/blog/planetary-gear-motor-working-ratios-selection/"
      },
      "mainEntityOfPage": {
        "@id": "https://www.globescott.net/blog/planetary-gear-motor-working-ratios-selection/"
      },
      "headline": "Planetary Gear Motor: How It Works, Ratios, Backlash and How to Select One",
      "name": "Planetary Gear Motor: How It Works, Ratios, Backlash and How to Select One",
      "description": "Planetary gear motor guide: the sun-planet-ring ratio formula, stage efficiency, backlash in arc-min, overhung load and a 24 V BLDC two-stage sizing example.",
      "url": "https://www.globescott.net/blog/planetary-gear-motor-working-ratios-selection/",
      "datePublished": "2026-12-08",
      "dateModified": "2026-12-08",
      "inLanguage": "en-IN",
      "articleSection": "Gearing, BLDC Motors, Motor Selection",
      "keywords": "planetary gear motor, planetary gear motor 24v, planetary gear motor 12v, planetary gear motor high torque, what is a planetary gear motor, planetary gearbox bldc motor, planetary gear motor with encoder, planetary gear ratio formula",
      "wordCount": 2540,
      "image": {
        "@id": "https://www.globescott.net/blog/planetary-gear-motor-working-ratios-selection/#primaryimage"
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
      "@id": "https://www.globescott.net/blog/planetary-gear-motor-working-ratios-selection/#primaryimage",
      "url": "https://www.globescott.net/wp-content/uploads/2026/12/planetary-gear-motor-working-ratios-selection.jpg",
      "contentUrl": "https://www.globescott.net/wp-content/uploads/2026/12/planetary-gear-motor-working-ratios-selection.jpg",
      "width": 1200,
      "height": 675,
      "caption": "A BLDC motor with a two-stage planetary gearbox: sun, planet and ring gears on one axis."
    },
    {
      "@type": "BreadcrumbList",
      "@id": "https://www.globescott.net/blog/planetary-gear-motor-working-ratios-selection/#breadcrumb",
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
          "name": "Planetary Gear Motor Guide",
          "item": "https://www.globescott.net/blog/planetary-gear-motor-working-ratios-selection/"
        }
      ]
    },
    {
      "@type": "FAQPage",
      "@id": "https://www.globescott.net/blog/planetary-gear-motor-working-ratios-selection/#faq",
      "mainEntity": [
        {
          "@type": "Question",
          "name": "What is a planetary gear motor?",
          "acceptedAnswer": {
            "@type": "Answer",
            "text": "A planetary gear motor is an electric motor with a coaxial planetary gearbox: the motor turns a central sun gear, three or four planet gears roll inside a fixed ring gear, and the planet carrier drives the output shaft. Because several planets share the load, it delivers high torque from a compact in-line package, typically at 3:1 to 10:1 per stage and about 97 % efficiency per stage."
          }
        },
        {
          "@type": "Question",
          "name": "How do you calculate a planetary gear ratio?",
          "acceptedAnswer": {
            "@type": "Answer",
            "text": "With the ring gear fixed, the sun as input and the carrier as output, the ratio is 1 + ring teeth ÷ sun teeth. A 12-tooth sun and a 48-tooth ring give 5:1, and the planets need (48 − 12) ÷ 2 = 18 teeth. For equally spaced planets, (sun teeth + ring teeth) ÷ number of planets must be a whole number. Multiply the ratios of stacked stages: two 5:1 stages give 25:1."
          }
        },
        {
          "@type": "Question",
          "name": "How much backlash does a planetary gearbox have?",
          "acceptedAnswer": {
            "@type": "Answer",
            "text": "It depends on the grade. Manufacturer data puts precision servo gearheads at roughly 1–5 arc-min for a single stage, standard industrial planetaries at around 8–15 arc-min and economy units at 20 arc-min or more, with two-stage versions slightly looser. At a 200 mm radius, 15 arc-min is about 0.9 mm of play. Compare figures only when makers state the same measurement method."
          }
        },
        {
          "@type": "Question",
          "name": "Why pair a planetary gearbox with a BLDC motor?",
          "acceptedAnswer": {
            "@type": "Answer",
            "text": "BLDC motors are compact and efficient at a few thousand rpm, but most loads need far lower speed and higher torque. A planetary gearbox mounts coaxially on the motor flange, multiplies torque at about 94 % efficiency over two stages and keeps backlash low, so the pair suits AGVs, robots, conveyors and positioning axes. Hall sensors or a motor encoder then give speed and position feedback through the gearbox."
          }
        },
        {
          "@type": "Question",
          "name": "Can a planetary gear motor be back-driven?",
          "acceptedAnswer": {
            "@type": "Answer",
            "text": "Yes. Planetary gearboxes are efficient in both directions, so a load on the output can turn the motor unless something holds it. A vertical axis, an inclined conveyor or a vehicle on a slope therefore needs a fail-safe electromagnetic brake or a drive that holds position under power. Size a motor-side brake from the output holding torque divided by the ratio, with a safety factor of about two; see our brake sizing guide."
          }
        },
        {
          "@type": "Question",
          "name": "Is a 12 V or 24 V planetary gear motor better for high torque?",
          "acceptedAnswer": {
            "@type": "Answer",
            "text": "Both can deliver the same output torque if the motor and gearbox are sized for it; the difference is current. In our 160 W conveyor example the motor draws about 15.7 A at 12 V and 7.9 A at 24 V, so 24 V halves the current and cuts cable losses to a quarter. Use 12 V where the machine already has a 12 V battery and power is low, and 24 V or 48 V for AGVs and industrial drives."
          }
        }
      ]
    },
    {
      "@type": "WebPage",
      "@id": "https://www.globescott.net/blog/planetary-gear-motor-working-ratios-selection/",
      "url": "https://www.globescott.net/blog/planetary-gear-motor-working-ratios-selection/",
      "name": "Planetary Gear Motor: Ratios & Selection | Globe Scott Motors",
      "description": "Planetary gear motor guide: the sun-planet-ring ratio formula, stage efficiency, backlash in arc-min, overhung load and a 24 V BLDC two-stage sizing example.",
      "inLanguage": "en-IN",
      "isPartOf": {
        "@id": "https://www.globescott.net/#website"
      },
      "breadcrumb": {
        "@id": "https://www.globescott.net/blog/planetary-gear-motor-working-ratios-selection/#breadcrumb"
      },
      "primaryImageOfPage": {
        "@id": "https://www.globescott.net/blog/planetary-gear-motor-working-ratios-selection/#primaryimage"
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
<h1>Planetary Gear Motor: How It Works, Ratios, Backlash and How to Select One</h1>
<nav aria-label="breadcrumb">
<ol class="breadcrumb justify-content-center"><li class="breadcrumb-item"><a class="home" href="/">Home</a></li><li class="breadcrumb-item"><a href="/blog/">Blog</a></li><li class="breadcrumb-item active" aria-current="page">Planetary Gear Motor Guide</li></ol> </nav>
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
<article class="post-2468 post type-post status-publish format-standard has-post-thumbnail hentry category-gearing category-bldc-motors category-motor-selection tag-planetary-gear-motor tag-planetary-gearbox tag-bldc-motors tag-geared-motors tag-gear-ratio tag-globe-scott-motors" id="post-2468">

<img alt="Planetary gear motor: BLDC motor with a coaxial two-stage planetary gearbox showing sun, planet and ring gears" class="img-fluid full-thumb-img" src="/wp-content/uploads/2026/12/planetary-gear-motor-working-ratios-selection.jpg" width="1200" height="675" loading="eager" fetchpriority="high"/>

<div class="blog-meta-info mb-15">
<ul>
<li><i class="fa fa-user-o"></i>GLOBE SCOTT MOTORS</li>
<li><i aria-hidden="true" class="fa fa-area-chart"></i>Gearing, BLDC Motors, Selection</li>
<li><i class="fa fa-comment-o"></i>0 Comments</li>
</ul>
</div>

<div class="blog-inner-blog">

<p>A <strong>planetary gear motor</strong> places a sun gear, three or four planet gears and a fixed ring gear between the motor and the output shaft, all on one axis. Because several planets share the load, a planetary gearbox carries more torque in a smaller diameter than any other common gear type, which is why it is the default partner for BLDC motors in AGVs, robots, positioning axes and battery-powered machines.</p>

<p>Our guide to <a href="/blog/high-torque-low-speed-dc-motor-selection/">high torque low speed DC motor selection</a> compares gear types broadly, and our <a href="/blog/worm-gear-motor-working-efficiency-selection/">worm gear motor guide</a> covers the right-angle alternative. Here we explain the kinematics behind the ratio formula, why one stage stops at about 10:1, how efficiency and backlash change as stages stack, and how to size a 24 V BLDC with a two-stage planetary for a real duty.</p>

<div class="alert alert-info gsm-quick-summary" style="background-color: #f0f7fd; border-left: 4px solid #0056b3; padding: 15px; margin: 25px 0;">
<strong>Quick Summary:</strong> With the ring fixed, sun as input and carrier as output, the ratio is 1 + Z<sub>ring</sub>/Z<sub>sun</sub>, practical from 3:1 to about 10:1 per stage. Two stages reach about 100:1 at roughly 94 % efficiency. Backlash runs from 1&ndash;5 arc-min in precision gearheads to 20 arc-min or more in economy units, and it, rather than encoder resolution, usually limits positioning. Size the gearbox for continuous, peak and emergency torque, and check overhung load at the real distance from the flange.
</div>

<h2>What Is a Planetary Gear Motor?</h2>

<p>The motor shaft drives the central sun gear. Three or four planet gears mesh with the sun and with an internally toothed ring gear fixed to the housing. The planets turn on pins in a carrier, and the carrier is the output: as the planets roll around the ring, the carrier turns slowly in the same direction as the sun.</p>

<h3>How Torque Splits Across the Planets</h3>

<p>Each planet carries its share of the load at two meshes, one with the sun and one with the ring. With three planets, each mesh in theory carries a third of what a single pinion would. In practice small manufacturing errors make one planet work harder, so gear designers rate each mesh with methods such as <a href="https://www.iso.org/standard/63819.html" target="_blank" rel="noopener">ISO 6336</a> and add an allowance for unequal load sharing; many designs also let the sun float so it centres itself between the planets. The radial tooth forces on the sun cancel, so the input bearings carry little gear load.</p>

<hr/>

<h2>Planetary Gear Ratio Formula and Why One Stage Stops at About 10:1</h2>

<p>With the ring fixed, the sun as input and the carrier as output:</p>

<div class="gsm-equation">\[ i = 1 + \frac{Z_r}{Z_s}, \qquad Z_r = Z_s + 2Z_p, \qquad \frac{Z_s + Z_r}{N} = \text{whole number} \]</div>

<p>The last condition lets N planets sit at equal spacing. A 12-tooth sun with 18-tooth planets needs a 48-tooth ring, giving 1 + 48/12 = 5:1, and (12 + 48)/3 = 20 confirms that three planets fit at 120&deg;. The planets must also clear one another, which is what limits the ratio. The table checks tooth combinations against both conditions:</p>

<div class="table-responsive">
<table class="table table-bordered table-striped" style="margin: 20px 0;">
<thead>
<tr style="background-color: #212529; color: #fff;">
<th>Sun Z<sub>s</sub></th><th>Planet Z<sub>p</sub></th><th>Ring Z<sub>r</sub></th><th>Ratio</th><th>Three Planets Fit?</th><th>Four Planets Fit?</th>
</tr>
</thead>
<tbody>
<tr><td>12</td><td>6</td><td>24</td><td><strong>3:1</strong></td><td>Yes</td><td>Yes</td></tr>
<tr><td>12</td><td>12</td><td>36</td><td><strong>4:1</strong></td><td>Yes</td><td>Yes</td></tr>
<tr><td>12</td><td>18</td><td>48</td><td><strong>5:1</strong></td><td>Yes</td><td>Yes, tight</td></tr>
<tr><td>12</td><td>30</td><td>72</td><td><strong>7:1</strong></td><td>Yes</td><td>No, planets clash</td></tr>
<tr><td>12</td><td>48</td><td>108</td><td><strong>10:1</strong></td><td>Only just</td><td>No</td></tr>
</tbody>
</table>
</div>

<p>Below 3:1 the planets become smaller than the sun and too small for their bearings; above about 10:1 the sun shrinks relative to the planets and the planets crowd each other. More planets share the load better but cap the ratio, since four planets run out of room above about 5:1. A gearhead maker writing in <a href="https://www.machinedesign.com/mechanical-drives/planetary-gears-review-basic-design-criteria-and-new-options-sizing" target="_blank" rel="noopener">Machine Design</a> puts single-stage ratios at 3:1 to 10:1, with 4:1 to 8:1 giving the best balance of sun and planet size, performance and life.</p>

<hr/>

<h2>Stacking Stages: Ratio and Efficiency</h2>

<p>Stage ratios multiply, so two 5:1 stages give 25:1 and two 10:1 stages give 100:1. Efficiency multiplies too:</p>

<div class="gsm-equation">\[ \eta_{total} = \eta_{stage}^{\,n} \]</div>

<div class="table-responsive">
<table class="table table-bordered table-striped" style="margin: 20px 0;">
<thead>
<tr style="background-color: #212529; color: #fff;">
<th>Stages</th><th>Typical Ratio Range</th><th>Efficiency at 97 % per Stage</th><th>Length and Backlash</th>
</tr>
</thead>
<tbody>
<tr><td><strong>1</strong></td><td>3:1 to 10:1</td><td>97 %</td><td>Shortest, lowest backlash</td></tr>
<tr><td><strong>2</strong></td><td>9:1 to 100:1</td><td>94 %</td><td>Longer, slightly more backlash</td></tr>
<tr><td><strong>3</strong></td><td>Up to several hundred to one</td><td>91 %</td><td>Longest, most backlash</td></tr>
</tbody>
</table>
</div>

<p>These are rated-load figures. Grease churning and seal drag do not scale with torque, so a gearbox running at a tenth of its rating, or in cold, stiff grease, is noticeably less efficient than its data sheet suggests.</p>

<div style="background: #fff3cd; border: 1px solid #ffeeba; padding: 15px; border-radius: 6px; margin: 20px 0;">
<strong>Field Rule of Thumb:</strong><br/>
Use the fewest stages that reach the ratio with the motor near its rated speed. Each extra stage costs about 3 points of efficiency and adds length, backlash and price, while a faster motor needs less torque and so a smaller frame. Balance the two rather than defaulting to the slowest motor.
</div>

<hr/>

<h2>Torque Density: Why a Planetary Gear Motor Is So Compact</h2>

<p>Three features make planetary stages small for their torque. The load is split across several planets. The ring contact is concave against convex, which spreads contact stress. And everything is coaxial, so the housing is little bigger than the ring gear and the gearhead often fits within the motor's own flange diameter. That is why a high torque planetary gear motor is the usual answer when the torque must come out of a slim, in-line package, such as a robot joint, an AGV wheel drive or a valve actuator.</p>

<hr/>

<h2>Planetary Gearbox Backlash: Standard vs Precision</h2>

<p>Backlash is the angular play at the output with the input locked, quoted in arc-minutes (1 arc-min = 1/60&deg;). What it means at the load depends on the radius:</p>

<div class="gsm-equation">\[ e = r \tan\theta \qquad \text{e.g. } 200\,\mathrm{mm} \times \tan(15') \approx 0.87\,\mathrm{mm} \]</div>

<div class="table-responsive">
<table class="table table-bordered table-striped" style="margin: 20px 0;">
<thead>
<tr style="background-color: #212529; color: #fff;">
<th>Backlash</th><th>Typical Class (Manufacturer Data)</th><th>Play at 200 mm Radius</th>
</tr>
</thead>
<tbody>
<tr><td><strong>3 arc-min</strong></td><td>Precision servo gearhead, single stage</td><td>0.17 mm</td></tr>
<tr><td><strong>8 arc-min</strong></td><td>Better standard industrial planetary</td><td>0.47 mm</td></tr>
<tr><td><strong>15 arc-min</strong></td><td>Standard industrial planetary</td><td>0.87 mm</td></tr>
<tr><td><strong>20 arc-min or more</strong></td><td>Economy gearhead</td><td>1.16 mm</td></tr>
</tbody>
</table>
</div>

<p>Two cautions apply. Makers measure backlash differently: some apply 2 % of rated torque at the output, others less, which gives lower and less representative numbers. And backlash grows with wear; the gearhead maker in the Machine Design article cites a unit that went from 8 to 15 arc-min after six months in service. Compare data sheets only when the method is stated, and specify backlash at the end of life you need.</p>

<h3>Planetary Gear Motor with Encoder: Resolution Is Not Accuracy</h3>

<p>A motor-mounted encoder sees the motor shaft, not the load. A 1,000-line encoder read in quadrature gives 4,000 counts per motor revolution; through 25:1 that is 100,000 counts per output revolution, or 0.22 arc-min per count. The encoder therefore resolves far finer than a 15 arc-min backlash, and when the load reverses the controller believes the output has moved when it has not. For positioning against reversing loads, choose a low-backlash gearhead, preload the load in one direction, or add a load-side encoder. Drives that move mainly one way, such as conveyors and the wheel drives in our <a href="/blog/agv-motor-selection-sizing-guide/">AGV motor sizing guide</a>, work well with standard backlash.</p>

<hr/>

<h2>Output Bearings, Overhung Load, Noise and Lubrication</h2>

<p>The carrier runs in the output bearings, which also take any sprocket, pulley or pinion pull. For a chain sprocket the force is \( F = 2T/d \), plus chain or belt pre-tension. Catalogue overhung-load ratings are quoted at a stated distance from the housing, usually mid-shaft, and the allowable force falls as the load moves outboard, so mount the sprocket close to the face.</p>

<p>Planetary stages are noisier than worm sets at the same speed because several meshes roll in and out of contact; helical planets and lower input speeds reduce noise, and exceeding the gearhead's maximum input speed raises noise, heat and grease breakdown. Small gearheads are usually greased for life and can be mounted in any orientation, while oil-filled units need the mounting position stated and periodic oil changes.</p>

<!-- In-Content Lead Magnet Callout Card -->
<div class="gsm-lead-magnet-callout" style="background: linear-gradient(135deg, #0b2545 0%, #134074 100%); color: #ffffff; border-radius: 10px; padding: 25px 30px; margin: 35px 0; box-shadow: 0 10px 25px rgba(11, 37, 69, 0.15); display: flex; flex-wrap: wrap; align-items: center; justify-content: space-between; gap: 20px;">
<div style="flex: 1 1 320px;">
<span style="display: inline-block; background: #eef4f8; color: #0b2545; font-size: 12px; font-weight: 700; text-transform: uppercase; letter-spacing: 0.8px; padding: 4px 10px; border-radius: 4px; margin-bottom: 10px;">&#9889; Free Engineering Resource</span>
<h3 style="color: #ffffff; margin: 0 0 8px 0; font-size: 22px; font-weight: 700;">Download the Planetary Gearmotor Selection Sheet</h3>
<p style="color: #d0e1fd; font-size: 14.5px; margin: 0; line-height: 1.5;">A printable sheet that takes you from output torque and speed to ratio, stage count, motor torque, peak and emergency checks, backlash class, overhung load and feedback, with a stage-efficiency reference table.</p>
</div>
<div style="flex: 0 0 auto;">
<button type="button" onclick="openLeadMagnetModal()" class="btn" style="background: #ffaa00; color: #111; font-weight: 700; font-size: 15px; padding: 12px 24px; border-radius: 6px; border: none; cursor: pointer; display: inline-flex; align-items: center; gap: 8px; box-shadow: 0 4px 14px rgba(255, 170, 0, 0.35); transition: transform 0.2s, background 0.2s;">
<i class="fa fa-file-pdf-o" style="font-size: 17px;"></i> Download Free PDF
</button>
</div>
</div>

<hr/>

<h2>Worked Example: 24 V BLDC with a Two-Stage Planetary Gearbox</h2>

<p>An inclined conveyor on a packaging line needs 12 Nm continuously at 120 rpm on S1 duty, with 24 Nm for 0.5 s when starting fully loaded. The machine has a 24 V DC bus, and the head shaft is chain-driven through a 100 mm pitch-diameter sprocket.</p>

<div class="gsm-equation">\[ P_{out} = \frac{2\pi \times 120 \times 12}{60} \approx 151\,\mathrm{W} \]</div>

<p>A 3,000 rpm BLDC motor needs 3,000/120 = 25:1, which two 5:1 stages provide at 0.97&sup2; &asymp; 0.94 efficiency:</p>

<div class="gsm-equation">\[ T_m = \frac{12}{25 \times 0.94} \approx 0.51\,\mathrm{Nm}, \qquad T_{m,peak} = \frac{24}{25 \times 0.94} \approx 1.02\,\mathrm{Nm} \]</div>

<p>Motor shaft power is 0.51 Nm &times; 314 rad/s &asymp; 160 W. At an assumed 85 % motor-and-driver efficiency the input is about 189 W, or 7.9 A from the 24 V bus. The same duty through a 25:1 worm at an assumed 70 % (including bearing losses) shows why planetary gearing suits S1:</p>

<div class="table-responsive">
<table class="table table-bordered table-hover" style="margin: 25px 0;">
<thead style="background-color: #0056b3; color: white;">
<tr><th>Parameter</th><th>A: 24 V BLDC + 25:1 Planetary</th><th>B: 24 V BLDC + 25:1 Worm</th></tr>
</thead>
<tbody>
<tr><td><strong>Gearbox efficiency</strong></td><td>0.94</td><td>0.70 (assumed)</td></tr>
<tr><td><strong>Motor torque, continuous</strong></td><td>0.51 Nm</td><td>0.69 Nm</td></tr>
<tr><td><strong>Motor shaft power</strong></td><td>160 W</td><td>215 W</td></tr>
<tr><td><strong>Current at 24 V</strong></td><td>7.9 A</td><td>10.6 A</td></tr>
<tr><td><strong>Heat rejected by gearbox</strong></td><td>About 10 W</td><td>About 65 W</td></tr>
</tbody>
</table>
</div>

<p>Now rate the gearbox against three torques. With a 1.25 service factor for a uniform conveyor load, its nominal output rating must be at least 15 Nm, and its acceleration rating at least 24 Nm. The third torque is the one most often missed. Choose a motor rated about 0.64 Nm continuous (25 % margin); if its peak is three times that, about 1.9 Nm, a jam could put 1.9 &times; 25 &times; 0.94 &asymp; 45 Nm on the output. Either the gearbox's emergency-stop rating covers that, or the controller's current limit caps motor torque at about 1.28 Nm, holding output torque to 30 Nm. Our article on <a href="/blog/motor-gearbox-sizing-problems-output/">motor and gearbox sizing problems</a> covers what happens when these checks are skipped.</p>

<p>Finally, the sprocket pull is 2 &times; 12/0.1 = 240 N running and 480 N at start, plus chain pre-tension; check both against the overhung-load rating at the sprocket's actual position. A 0.64 Nm, 24 V requirement sits inside our G-BLDC 57/80 series, and if your own duty is defined, <a href="/contact-us/">send us the specification</a> for a matched motor, gearbox, brake and feedback proposal.</p>

<div style="background: #e8f4f8; border: 1px solid #bee5eb; padding: 15px; border-radius: 6px; margin: 20px 0;">
<strong>Design Guidance:</strong><br/>
Check every planetary gearbox against continuous torque &times; service factor, acceleration torque and emergency or jam torque. Then set the drive's current limit so that motor peak torque &times; ratio &times; efficiency cannot exceed the gearbox's emergency rating.
</div>

<hr/>

<h2>Planetary vs Worm vs Spur Gear Motor</h2>

<div class="table-responsive">
<table class="table table-bordered table-striped" style="margin: 20px 0;">
<thead>
<tr style="background-color: #212529; color: #fff;">
<th>Property</th><th>Planetary</th><th>Worm</th><th>Spur (Parallel Shaft)</th>
</tr>
</thead>
<tbody>
<tr><td><strong>Shaft arrangement</strong></td><td>In-line</td><td>Right angle</td><td>Parallel, offset</td></tr>
<tr><td><strong>Ratio per stage</strong></td><td>3:1 to 10:1</td><td>5:1 to 60:1 or more</td><td>Up to about 8:1</td></tr>
<tr><td><strong>Efficiency at 25:1</strong></td><td>About 94 % (two stages)</td><td>Roughly 65&ndash;75 %</td><td>About 92 % (two stages)</td></tr>
<tr><td><strong>Torque density</strong></td><td>Highest</td><td>High for its ratio</td><td>Lowest</td></tr>
<tr><td><strong>Backlash</strong></td><td>Lowest; precision grades available</td><td>Moderate, grows with wear</td><td>Moderate</td></tr>
<tr><td><strong>Back-driving</strong></td><td>Free</td><td>Resisted; may self-lock at standstill</td><td>Free</td></tr>
<tr><td><strong>Relative cost</strong></td><td>Highest</td><td>Lowest at high ratios</td><td>Low</td></tr>
</tbody>
</table>
</div>

<p>Choose planetary for compact, efficient, in-line torque and positioning; worm for right-angle drives on intermittent duty; spur for simple, low-cost parallel-shaft drives where space and backlash are less critical.</p>

<h3>12 V and 24 V Planetary Gear Motors</h3>
<p>Voltage changes current, not torque capability. The 160 W conveyor drive above would draw about 15.7 A at 12 V against 7.9 A at 24 V. A 12 V planetary gear motor suits small battery tools and light robotics; a 24 V planetary gear motor is the common choice for AGVs, medical equipment and automation, and 48 V or more suits traction and drives above a few hundred watts.</p>

<hr/>

<h2>Globe Scott BLDC and Geared Motors with Planetary Gearboxes</h2>

<p>Our <a href="/products-bldc-motors/">BLDC motors</a> can be supplied with planetary or spur gearboxes, fail-safe electromagnetic brakes, hall sensors or optical encoders and IP67 connectors. The G-BLDC 57/80 series covers 12&ndash;48 V and 30&ndash;400 W S1, rated at 1,500 or 3,000 rpm with 0.10&ndash;1.30 Nm continuous (3.80 Nm peak). The G-BLDC 86/110 series covers 48&ndash;96 V and 310 V DC, 500&ndash;3,500 W and 1.6&ndash;11.2 Nm continuous (32 Nm peak). Testing includes 2,500 V surge and hi-pot, dynamometer curves and ISO 1940 G2.5 rotor balancing. For brushed drives, our <a href="/products-geared-motors/">geared motor ranges</a> and PMDC motors with direct-coupled planetary gearheads cover 12&ndash;220 V DC.</p>

<hr/>

<h2>Frequently Asked Questions (FAQ)</h2>

<h3>Q1. What is a planetary gear motor?</h3>
<p>A planetary gear motor is an electric motor with a coaxial planetary gearbox: the motor turns a central sun gear, three or four planet gears roll inside a fixed ring gear, and the planet carrier drives the output shaft. Because several planets share the load, it delivers <strong>high torque from a compact in-line package</strong>, typically at 3:1 to 10:1 per stage and about 97 % efficiency per stage.</p>

<h3>Q2. How do you calculate a planetary gear ratio?</h3>
<p>With the ring gear fixed, the sun as input and the carrier as output, the ratio is <strong>1 + ring teeth ÷ sun teeth</strong>. A 12-tooth sun and a 48-tooth ring give 5:1, and the planets need (48 − 12) ÷ 2 = 18 teeth. For equally spaced planets, (sun teeth + ring teeth) ÷ number of planets must be a whole number. Multiply the ratios of stacked stages: two 5:1 stages give 25:1.</p>

<h3>Q3. How much backlash does a planetary gearbox have?</h3>
<p>It depends on the grade. Manufacturer data puts precision servo gearheads at roughly 1–5 arc-min for a single stage, standard industrial planetaries at around 8–15 arc-min and economy units at 20 arc-min or more, with two-stage versions slightly looser. At a 200 mm radius, 15 arc-min is about 0.9 mm of play. Compare figures only when makers state the same <strong>measurement method</strong>.</p>

<h3>Q4. Why pair a planetary gearbox with a BLDC motor?</h3>
<p>BLDC motors are compact and efficient at a few thousand rpm, but most loads need far lower speed and higher torque. A planetary gearbox mounts coaxially on the motor flange, multiplies torque at about 94 % efficiency over two stages and keeps backlash low, so the pair suits AGVs, robots, conveyors and positioning axes. Hall sensors or a <strong>motor encoder</strong> then give speed and position feedback through the gearbox.</p>

<h3>Q5. Can a planetary gear motor be back-driven?</h3>
<p>Yes. Planetary gearboxes are efficient in both directions, so a load on the output can turn the motor unless something holds it. A vertical axis, an inclined conveyor or a vehicle on a slope therefore needs a <strong>fail-safe electromagnetic brake</strong> or a drive that holds position under power. Size a motor-side brake from the output holding torque divided by the ratio, with a safety factor of about two; see our <a href="/blog/dc-motor-electromagnetic-brake-sizing-wiring/">brake sizing guide</a>.</p>

<h3>Q6. Is a 12 V or 24 V planetary gear motor better for high torque?</h3>
<p>Both can deliver the same output torque if the motor and gearbox are sized for it; the difference is current. In our 160 W conveyor example the motor draws about 15.7 A at 12 V and 7.9 A at 24 V, so <strong>24 V halves the current</strong> and cuts cable losses to a quarter. Use 12 V where the machine already has a 12 V battery and power is low, and 24 V or 48 V for AGVs and industrial drives.</p>

<hr/>

<h2>Conclusion and Engineering Next Steps</h2>

<p>A planetary gear motor gives the most torque per unit of size, at high efficiency, in an in-line package. Select it by deriving the ratio from a motor speed near rated, using the fewest stages, rating the gearbox for continuous, peak and emergency torque, and matching backlash class and output bearing to the job, so you neither pay for precision you do not need nor accept play that ruins positioning.</p>

<div class="wp-block-columns are-vertically-aligned-center mr-top" style="background: #f8f9fa; border: 1px solid #dee2e6; border-radius: 8px; padding: 25px; margin: 30px 0;">
<div class="wp-block-column is-vertically-aligned-center" style="flex-basis:66.66%">
<h3 class="has-text-align-center" style="margin-top: 0;"><strong>Specifying a Planetary Gear Motor for an AGV, Robot or Conveyor?</strong></h3>
<p style="margin-bottom: 0;">Send us the output torque and speed, peak and jam loads, duty cycle, supply voltage, backlash requirement, feedback type and shaft loads. Globe Scott engineers will match a BLDC or PMDC motor with a planetary gearbox, brake and encoder, and confirm the ratings.</p>
</div>
<div class="wp-block-column is-vertically-aligned-center text-center" style="flex-basis:33.33%">
<div class="wp-block-buttons">
<div class="wp-block-button is-style-outline cubutton"><a class="wp-block-button__link has-black-color has-white-background-color has-text-color has-background" href="/contact-us/" style="font-weight: 700; padding: 12px 24px; border: 2px solid #0056b3; background-color: #0056b3; color: white;">Consult Our Engineers</a></div>
</div>
</div>
</div>

<div class="tags-list">
<strong>Tags:</strong> Planetary Gear Motor, Planetary Gearbox, BLDC Motors, Geared Motors, Gear Ratio, Globe Scott Motors
</div>

</div>
</article>

<div class="post-navigation">
<div class="row no-gutters">
<div class="col-md-6">
<div class="post-previous">
<a class="single-post-nav" href="/blog/worm-gear-motor-working-efficiency-selection/">
<h4 class="post-title">Worm Gear Motor: How It Works, Efficiency, Self-Locking and Selection</h4>
<h3 class="post-nav-title icon-left"><i class="fa fa-long-arrow-left"></i> Previous Post</h3>
</a>
</div>
</div>
<div class="col-md-6">
<div class="post-next">
<a class="single-post-nav" href="/blog/dc-motor-electromagnetic-brake-sizing-wiring/">
<h4 class="post-title">DC Motor with Electromagnetic Brake: How It Works, Sizing and Wiring</h4>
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
<li><a href="/blog/worm-gear-motor-working-efficiency-selection/">Worm Gear Motor: Efficiency &amp; Self-Locking</a></li>
<li><a href="/blog/high-torque-low-speed-dc-motor-selection/">High Torque Low Speed DC Motor Selection</a></li>
<li><a href="/blog/agv-motor-selection-sizing-guide/">AGV Motor Selection and Sizing</a></li>
<li><a href="/blog/motor-gearbox-sizing-problems-output/">Motor and Gearbox Sizing Problems</a></li>
<li><a href="/blog/hall-sensor-vs-sensorless-bldc-motor/">Hall Sensor vs Sensorless BLDC Motor</a></li>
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
          <h3 id="gsmModalTitle" class="gsm-modal-title">Planetary Gearmotor Selection Sheet</h3>
          <p class="gsm-modal-subtitle">Select a planetary gearmotor in six steps, from duty and ratio through torque ratings and backlash to the details your supplier needs.</p>
        </div>

        <ul class="gsm-modal-perks">
          <li><i class="fa fa-check-circle"></i> <span><strong>Ratio and Stage Planner:</strong> Tooth-count checks and efficiency by number of stages</span></li>
          <li><i class="fa fa-check-circle"></i> <span><strong>Three-Torque Check:</strong> Continuous, peak and emergency ratings with current-limit setting</span></li>
          <li><i class="fa fa-check-circle"></i> <span><strong>Backlash and Feedback:</strong> Arc-min to millimetres, encoder resolution and overhung load</span></li>
        </ul>

        <form id="gsmLeadMagnetForm" accept-charset="UTF-8" action="https://app.formester.com/forms/4YfTiyKIi/submissions" method="POST" onsubmit="handleLeadMagnetSubmit(event)" novalidate>
          <input type="hidden" name="source" value="Planetary Gear Motor Guide Lead Magnet">
          <input type="hidden" name="lead_magnet" value="Planetary Gearmotor Selection Sheet">
          <input type="hidden" name="page_url" value="https://www.globescott.net/blog/planetary-gear-motor-working-ratios-selection/">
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
        <h3 class="gsm-modal-title" style="color: #0b2545;">Your Planetary Gearmotor Selection Sheet is Ready!</h3>
        <p class="gsm-modal-subtitle" style="margin-bottom: 25px;">Thank you for registering. You can download the Planetary Gearmotor Selection Sheet immediately below.</p>

        <a id="gsmDownloadLink" href="/wp-content/uploads/2026/12/planetary-gearmotor-selection-sheet.pdf" class="gsm-submit-btn" style="text-decoration: none; display: inline-flex; justify-content: center; align-items: center; gap: 8px;" download>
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
