<?php
$current_page     = 'how-to-test-dc-motor-with-multimeter';
$canonical_path   = 'blog/how-to-test-dc-motor-with-multimeter/';
$page_title       = 'How to Test DC Motor with Multimeter | Globe Scott Motors';
$meta_description = 'How to test DC motor with multimeter and megger: continuity, armature resistance, bar-to-bar, insulation and no-load checks, with clear pass/fail values.';
$og_image         = 'https://www.globescott.net/wp-content/uploads/2026/12/how-to-test-dc-motor-with-multimeter.jpg';
$body_class       = 'post-template-default single single-post postid-2447 single-format-standard wpb-js-composer js-comp-ver-6.1 vc_responsive';

$extra_head_content = <<<'GSMJSONLD'
<script type="application/ld+json">
{
  "@context": "https://schema.org",
  "@graph": [
    {
      "@type": "BlogPosting",
      "@id": "https://www.globescott.net/blog/how-to-test-dc-motor-with-multimeter/#article",
      "isPartOf": {
        "@id": "https://www.globescott.net/blog/how-to-test-dc-motor-with-multimeter/"
      },
      "mainEntityOfPage": {
        "@id": "https://www.globescott.net/blog/how-to-test-dc-motor-with-multimeter/"
      },
      "headline": "How to Test a DC Motor with a Multimeter: Step-by-Step Guide",
      "name": "How to Test a DC Motor with a Multimeter: Step-by-Step Guide",
      "description": "How to test DC motor with multimeter and megger: continuity, armature resistance, bar-to-bar, insulation and no-load checks, with clear pass/fail values.",
      "url": "https://www.globescott.net/blog/how-to-test-dc-motor-with-multimeter/",
      "datePublished": "2026-12-08",
      "dateModified": "2026-12-08",
      "inLanguage": "en-IN",
      "articleSection": "Maintenance, Motor Testing, Engineering",
      "keywords": "how to test dc motor with multimeter, how to test dc motor, how to check dc motor armature winding, how to test if dc motor is bad, how to test dc motor brushes, dc motor winding resistance, how to test a dc motor with a megger",
      "wordCount": 2690,
      "image": {
        "@id": "https://www.globescott.net/blog/how-to-test-dc-motor-with-multimeter/#primaryimage"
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
      "@id": "https://www.globescott.net/blog/how-to-test-dc-motor-with-multimeter/#primaryimage",
      "url": "https://www.globescott.net/wp-content/uploads/2026/12/how-to-test-dc-motor-with-multimeter.jpg",
      "contentUrl": "https://www.globescott.net/wp-content/uploads/2026/12/how-to-test-dc-motor-with-multimeter.jpg",
      "width": 1200,
      "height": 675,
      "caption": "Bench testing a PMDC motor with a multimeter, insulation tester and current-limited supply."
    },
    {
      "@type": "BreadcrumbList",
      "@id": "https://www.globescott.net/blog/how-to-test-dc-motor-with-multimeter/#breadcrumb",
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
          "name": "How to Test a DC Motor with a Multimeter",
          "item": "https://www.globescott.net/blog/how-to-test-dc-motor-with-multimeter/"
        }
      ]
    },
    {
      "@type": "FAQPage",
      "@id": "https://www.globescott.net/blog/how-to-test-dc-motor-with-multimeter/#faq",
      "mainEntity": [
        {
          "@type": "Question",
          "name": "How do you test a DC motor with a multimeter?",
          "acceptedAnswer": {
            "@type": "Answer",
            "text": "Isolate the supply, disconnect the leads and read resistance across the terminals while turning the shaft slowly; it should stay steady and low. Then measure armature resistance by the volt-drop method, run a bar-to-bar test for open or shorted coils, megger the winding to frame at 500 V, and finish with a no-load run comparing current and speed with the test sheet."
          }
        },
        {
          "@type": "Question",
          "name": "What should the winding resistance of a DC motor be?",
          "acceptedAnswer": {
            "@type": "Answer",
            "text": "It depends on voltage and power. A typical 24 V, 250 W PMDC armature is about 0.2 Ω, while a 220 V motor of similar power reads roughly 10–20 Ω, because resistance scales with the square of voltage at the same power. Compare your temperature-corrected reading with the test sheet or a known-good motor, using the volt-drop method for sub-ohm values."
          }
        },
        {
          "@type": "Question",
          "name": "How do I know if my DC motor is bad?",
          "acceptedAnswer": {
            "@type": "Answer",
            "text": "Suspect a fault if the armature opens at some shaft positions, resistance is well above reference, one bar-to-bar reading is near zero or far above the rest, or insulation corrected to 40 °C is below 5 MΩ (below 1 MΩ, do not energise). On a no-load run, high current with high speed points to weak magnets, and high current with low speed to shorted coils or drag."
          }
        },
        {
          "@type": "Question",
          "name": "How do you test DC motor brushes?",
          "acceptedAnswer": {
            "@type": "Answer",
            "text": "Check each brush's length against its wear mark, its face for chips or burns, its shunt for fraying and its free movement in the holder. Spring forces should agree within about 15 %. Electrically, pass a few amps through the motor and compare the millivolt drop from each terminal to the bar under its brush; a much higher reading means a poor contact or shunt."
          }
        },
        {
          "@type": "Question",
          "name": "How do you test a DC motor with a megger?",
          "acceptedAnswer": {
            "@type": "Answer",
            "text": "Disconnect the controller and sensors, join the motor leads to the megger line terminal and connect earth to clean frame metal. Apply 500 V DC for one minute, as IEEE 43 recommends for windings below 1,000 V, and note the temperature. Correct to 40 °C by halving the reading for every 10 °C above 40 °C, or doubling it for every 10 °C below."
          }
        },
        {
          "@type": "Question",
          "name": "Can I test a DC motor with a battery instead of a multimeter?",
          "acceptedAnswer": {
            "@type": "Answer",
            "text": "Only as a go or no-go check. A rated-voltage battery connected through a fuse to an uncoupled motor shows whether it spins, reverses and sounds smooth. It cannot detect a shorted coil, damp insulation or a bad joint, and a stalled motor can draw many times rated current. Measure current and speed during the run to make it a real test."
          }
        }
      ]
    },
    {
      "@type": "WebPage",
      "@id": "https://www.globescott.net/blog/how-to-test-dc-motor-with-multimeter/",
      "url": "https://www.globescott.net/blog/how-to-test-dc-motor-with-multimeter/",
      "name": "How to Test DC Motor with Multimeter | Globe Scott Motors",
      "description": "How to test DC motor with multimeter and megger: continuity, armature resistance, bar-to-bar, insulation and no-load checks, with clear pass/fail values.",
      "inLanguage": "en-IN",
      "isPartOf": {
        "@id": "https://www.globescott.net/#website"
      },
      "breadcrumb": {
        "@id": "https://www.globescott.net/blog/how-to-test-dc-motor-with-multimeter/#breadcrumb"
      },
      "primaryImageOfPage": {
        "@id": "https://www.globescott.net/blog/how-to-test-dc-motor-with-multimeter/#primaryimage"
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
<h1>How to Test a DC Motor with a Multimeter: Step-by-Step Guide</h1>
<nav aria-label="breadcrumb">
<ol class="breadcrumb justify-content-center"><li class="breadcrumb-item"><a class="home" href="/">Home</a></li><li class="breadcrumb-item"><a href="/blog/">Blog</a></li><li class="breadcrumb-item active" aria-current="page">How to Test a DC Motor with a Multimeter</li></ol> </nav>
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
<article class="post-2447 post type-post status-publish format-standard has-post-thumbnail hentry category-maintenance category-engineering tag-dc-motor-testing tag-multimeter tag-insulation-resistance tag-pmdc-motors tag-bldc-motors tag-globe-scott-motors" id="post-2447">

<img alt="Technician showing how to test DC motor with multimeter and megger on a PMDC motor test bench" class="img-fluid full-thumb-img" src="/wp-content/uploads/2026/12/how-to-test-dc-motor-with-multimeter.jpg" width="1200" height="675" loading="eager" fetchpriority="high"/>

<div class="blog-meta-info mb-15">
<ul>
<li><i class="fa fa-user-o"></i>GLOBE SCOTT MOTORS</li>
<li><i aria-hidden="true" class="fa fa-area-chart"></i>Maintenance, Testing, Engineering</li>
<li><i class="fa fa-comment-o"></i>0 Comments</li>
</ul>
</div>

<div class="blog-inner-blog">

<p>A DC motor that will not start, runs hot or blows fuses usually gives up its fault within half an hour on the bench, if you take the right readings in the right order. Search for <strong>how to test DC motor with multimeter</strong> and most answers stop at &ldquo;check for a beep&rdquo;. A beep finds a broken wire, but it cannot tell a healthy 0.19 &Omega; armature from a damaged 0.4 &Omega; one, and it sees neither a shorted coil nor damp insulation.</p>

<p>This guide gives a complete bench sequence for brushed PMDC motors, with a pass/fail value at every step, then covers BLDC motors. The worked numbers use a 24 V, 250 W PMDC motor (armature resistance 0.19 &Omega;, about 1 V brush drop, 13.4 A rated), the same motor as in our <a href="/blog/dc-motor-not-starting-troubleshooting-guide/">DC motor not starting troubleshooting guide</a>.</p>

<div class="alert alert-info gsm-quick-summary" style="background-color: #f0f7fd; border-left: 4px solid #0056b3; padding: 15px; margin: 25px 0;">
<strong>Quick Summary:</strong> Isolate and lock out first. Then inspect the brushes, check continuity while turning the shaft, measure armature resistance by the volt-drop method (a multimeter cannot resolve sub-ohm values), run a bar-to-bar test for open and shorted coils, megger at 500 V with the reading corrected to 40 &deg;C, and finish with a no-load run against the test sheet. For BLDC motors, compare the three phase resistances and walk the hall sensor sequence.
</div>

<h2>Safety and Isolation Before You Test a DC Motor</h2>

<p>Every test below is done with the motor disconnected from its controller.</p>

<ol>
<li><strong>Isolate and lock out.</strong> Fit your lock and tag at the isolator. On battery machines such as AGVs, e-rickshaws and sprayers, unplug the battery or remove the main fuse.</li>
<li><strong>Let stored energy decay.</strong> Controller DC-link capacitors hold charge. Wait as the controller label directs, then prove dead with a meter you have just checked on a known live source.</li>
<li><strong>Stop the load turning the motor.</strong> A motor driven by a falling load, a running belt or a pushed vehicle is a generator. Lower or block loads, chock wheels and uncouple the shaft.</li>
<li><strong>Disconnect and label the leads</strong>, and note the winding temperature for the corrections later.</li>
<li><strong>Treat the megger as live equipment.</strong> It applies 500 V DC, so keep others clear.</li>
</ol>

<p>You will need a digital multimeter with a millivolt range, a bench DC supply with an adjustable current limit (or a battery, rheostat and ammeter), a 500 V insulation tester, a DC clamp meter, an optical tachometer, a thermometer and a spring balance.</p>

<hr/>

<h2>Step 1: Visual, Mechanical and Brush Checks</h2>

<ul>
<li><strong>Turn the shaft by hand, uncoupled.</strong> Light, regular notchiness is magnet cogging and normal in PMDC motors; grinding, tight spots or end float you can feel are bearing or gearbox faults.</li>
<li><strong>Inspect the brushes.</strong> Each should sit above its wear mark, slide freely and have an intact shunt and spring. Unequal lengths point to unequal spring force.</li>
<li><strong>Read the commutator.</strong> A uniform brown film is healthy. Burnt bars at one spot, or at a regular spacing, mark an open or shorted coil.</li>
</ul>

<p>Brush grades, wear limits and sparking are covered in our guide to the <a href="/blog/dc-motor-carbon-brush-function-sparking-replacement/">DC motor carbon brush</a>.</p>

<hr/>

<h2>Step 2: Continuity Test While Turning the Shaft</h2>

<p>Set the multimeter to its lowest resistance range across the two motor terminals and turn the shaft slowly through a full revolution. Go slowly: a spinning motor generates voltage that upsets an ohmmeter.</p>

<ul>
<li><strong>Pass:</strong> a steady, low reading all the way round.</li>
<li><strong>Open at one position:</strong> an open coil, a broken riser joint or a brush losing contact over a damaged bar.</li>
<li><strong>Open everywhere:</strong> a stuck or worn-out brush, a broken shunt or lead, or an open thermal protector.</li>
<li><strong>Flickering:</strong> a dirty or glazed commutator, or a weak spring.</li>
</ul>

<p>To test the brushes electrically, pass a few amps through the stationary motor and measure the millivolt drop from each terminal to the commutator bar under its brush. One reading much higher than the other points to a poor shunt connection, a sticking brush or a glazed face. A multimeter cannot test insulation; that is Step 5.</p>

<hr/>

<h2>Step 3: How to Check DC Motor Armature Winding Resistance</h2>

<p>Our example armature is 0.19 &Omega;. A typical handheld multimeter resolves only 0.1 &Omega; on its lowest range, its accuracy specification adds a few counts, and test leads that are not nulled add 0.1&ndash;0.3 &Omega;. A healthy armature can therefore display anything from about 0.1 to 0.6 &Omega;. Brush contacts make it worse: their voltage drop is not proportional to current, so at a multimeter's few milliamps they can outweigh the winding itself.</p>

<h3>The Volt-Drop (Four-Wire) Method</h3>

<p>Drive a known current through one pair of leads and measure voltage with a separate pair, so lead and clamp resistance drop out:</p>

<div class="gsm-equation">\[ R = \frac{V_{measured}}{I_{injected}} \]</div>

<ol>
<li>Lift the brushes and clamp the current leads to two commutator bars 180&deg; apart (for a two-pole motor).</li>
<li>Set the bench supply to a 2&ndash;3 V voltage limit and a 5.00 A current limit, well under the 13.4 A rating.</li>
<li>Touch the multimeter probes, on the 2 V DC range, to the same bars <em>inside</em> the clamps and read within about 10 seconds.</li>
</ol>

<p>A reading of 0.955 V at 5.00 A gives 0.191 &Omega;, and each millivolt is worth 0.0002 &Omega;. Measured at the terminals with brushes in place, the reading includes two brush contacts, so treat it as a connection check rather than a winding value.</p>

<h3>Correct for Temperature Before You Judge</h3>

<div class="gsm-equation">\[ R_{20} = R_t \times \frac{235 + 20}{235 + t} \]</div>

<p>Measured at 35 &deg;C in a summer workshop, our armature reads 0.201 &Omega;, which corrects to \( 0.201 \times 255/270 = 0.190\,\Omega \): on specification. Left uncorrected, the 6 % difference sends you hunting for a bad joint that does not exist.</p>

<p>Total resistance also has a blind spot. With 24 bars and two parallel paths of 12 coils, one shorted coil lowers the armature resistance from 0.190 to 0.182 &Omega;, only 4.3 %, which disappears in normal field scatter.</p>

<hr/>

<h2>Step 4: Bar-to-Bar Test for Open and Shorted Coils</h2>

<p>The bar-to-bar test compares every coil with its neighbours, so a single faulty coil stands out. In our two-pole, 24-bar example, \( R_a = 12r/2 = 6r \), so each coil is \( r = 0.19/6 = 0.0317\,\Omega \).</p>

<ol>
<li>With the brushes lifted, inject 2.00 A between bar 1 and bar 13 (180&deg; apart). Each path carries 1.00 A.</li>
<li>On the 200 mV range, step the probes round the commutator, bars 1&ndash;2, 2&ndash;3 and so on to 24&ndash;1, and record all 24 readings. A healthy coil reads \( 1.00 \times 0.0317 \approx 31.7\,\mathrm{mV} \).</li>
</ol>

<ul>
<li><strong>All pairs within a few percent (about 30&ndash;33 mV):</strong> windings and joints healthy.</li>
<li><strong>One pair clearly high (40 mV or more):</strong> a high-resistance riser joint that will overheat and burn its bar.</li>
<li><strong>One pair near 0 mV:</strong> a shorted coil, or two bars bridged by carbon dust or copper across the mica.</li>
<li><strong>One pair near 760 mV with zeros beside it:</strong> an open coil. That half of the winding carries no current, so the full 2.00 A &times; 0.38 &Omega; drop appears across the break, and every pair in the other half doubles to about 63 mV.</li>
</ul>

<p>Shorted turns within a coil can also be found on a growler with the armature removed. In the factory, Globe Scott applies surge and hi-pot tests to PMDC armatures, as described in our article on <a href="/blog/electric-motor-testing-standards-before-a-unit-ships/">electric motor testing before a unit ships</a>.</p>

<hr/>

<h2>Step 5: How to Test a DC Motor with a Megger</h2>

<p>Insulation resistance (IR) from winding to frame catches damp, contaminated or ageing insulation before it becomes an earth fault. <a href="https://standards.ieee.org/ieee/43/4791/" target="_blank" rel="noopener">IEEE 43</a>, the reference practice for this test, recommends 500 V DC for windings rated below 1,000 V.</p>

<ol>
<li>Disconnect the controller and unplug encoders, hall sensors and thermistors, which a megger will damage.</li>
<li>Join the motor leads together on the megger line terminal and connect the earth terminal to clean, unpainted frame metal.</li>
<li>Apply 500 V DC for one minute, record the reading and the winding temperature, and let the tester discharge the winding before disconnecting.</li>
</ol>

<h3>What Reading Is Acceptable?</h3>

<p>The long-standing field rule is one megohm per kilovolt of rating, never less than 1 M&Omega;. The minimum most maintenance references quote from IEEE 43 for random-wound windings below 1 kV is 5 M&Omega; at 40 &deg;C. IEEE 43 formally covers machines of 750 W and above, but 5 M&Omega; is a sensible target for smaller motors too. In India, IS 7816:1975 drew on IEEE 43 but has been withdrawn; the <a href="https://www.services.bis.gov.in/php/BIS_2.0/bisconnect/knowyourstandards/Indian_standards/isdetails/MTQ4NDg=" target="_blank" rel="noopener">BIS listing</a> names IS/IEC 60034-27-4:2018 as its replacement.</p>

<p>IR roughly halves for every 10 &deg;C rise, so readings are corrected to 40 &deg;C, as <a href="https://www.fluke.com/en-us/learn/blog/insulation-testers/use-insulation-resistance-testing-data-to-avert-unexpected-downtime" target="_blank" rel="noopener">Fluke's insulation testing guide</a> explains:</p>

<div class="gsm-equation">\[ R_{40} = R_t \times 0.5^{\,(40 - t)/10} \]</div>

<p>On a humid monsoon morning a motor reads 8 M&Omega; at 25 &deg;C, which corrects to \( 8 \times 0.5^{1.5} = 2.83\,\mathrm{M\Omega} \): above the 1 M&Omega; floor but below 5 M&Omega;. Clean it, dry the winding with gentle heat and retest before returning it to full load. The same motor reading 40 M&Omega; at 45 &deg;C in May corrects to 56.6 M&Omega;, a comfortable pass.</p>

<div style="background: #fff3cd; border: 1px solid #ffeeba; padding: 15px; border-radius: 6px; margin: 20px 0;">
<strong>Field Rule of Thumb:</strong><br/>
Trend insulation resistance instead of only passing or failing it. A motor that read 200 M&Omega; last year and 20 M&Omega; today has a developing problem even though both readings pass. Record every result corrected to 40 &deg;C.
</div>

<!-- In-Content Lead Magnet Callout Card -->
<div class="gsm-lead-magnet-callout" style="background: linear-gradient(135deg, #0b2545 0%, #134074 100%); color: #ffffff; border-radius: 10px; padding: 25px 30px; margin: 35px 0; box-shadow: 0 10px 25px rgba(11, 37, 69, 0.15); display: flex; flex-wrap: wrap; align-items: center; justify-content: space-between; gap: 20px;">
<div style="flex: 1 1 320px;">
<span style="display: inline-block; background: #eef4f8; color: #0b2545; font-size: 12px; font-weight: 700; text-transform: uppercase; letter-spacing: 0.8px; padding: 4px 10px; border-radius: 4px; margin-bottom: 10px;">&#9889; Free Engineering Resource</span>
<h3 style="color: #ffffff; margin: 0 0 8px 0; font-size: 22px; font-weight: 700;">Download the DC Motor Bench Test Record Sheet</h3>
<p style="color: #d0e1fd; font-size: 14.5px; margin: 0; line-height: 1.5;">A printable record sheet for isolation, brush checks, volt-drop resistance, a 24-bar bar-to-bar log, megger readings with 40 &deg;C correction and the no-load run, plus a pass/fail reference table.</p>
</div>
<div style="flex: 0 0 auto;">
<button type="button" onclick="openLeadMagnetModal()" class="btn" style="background: #ffaa00; color: #111; font-weight: 700; font-size: 15px; padding: 12px 24px; border-radius: 6px; border: none; cursor: pointer; display: inline-flex; align-items: center; gap: 8px; box-shadow: 0 4px 14px rgba(255, 170, 0, 0.35); transition: transform 0.2s, background 0.2s;">
<i class="fa fa-file-pdf-o" style="font-size: 17px;"></i> Download Free PDF
</button>
</div>
</div>

<hr/>

<h2>Step 6: No-Load Run Test, Current and Speed</h2>

<p>Run the motor only after Steps 2 to 5 pass. Clamp it down, guard the shaft key and supply it, uncoupled, at rated voltage measured at its terminals, with the current limit at two or three times the expected no-load current. After a minute or two, record current, speed, sparking and noise.</p>

<p>The expected speed follows from the motor constant. With \( K_e = 0.065\,\mathrm{V\,s/rad} \) and about 1.2 A of no-load current:</p>

<div class="gsm-equation">\[ E_0 = V - I_0 R_a - V_{brush} = 24 - 1.2 \times 0.19 - 1 = 22.77\,\mathrm{V} \qquad N_0 = \frac{E_0}{K_e} \times \frac{60}{2\pi} \approx 3{,}350\,\mathrm{rpm} \]</div>

<p>A healthy example motor therefore runs at about 3,350 rpm on about 1.2 A. As a working band, treat speed within &plusmn;10 % and current within &plusmn;20 % of the test sheet as normal, and run it both ways: a large current difference between directions suggests the brush position has shifted.</p>

<hr/>

<h2>Testing BLDC Motors: Phase Resistance, Hall Sensors and Back-EMF</h2>

<ul>
<li><strong>Phase resistance.</strong> Measure U&ndash;V, V&ndash;W and W&ndash;U, by volt-drop if the values are below a few ohms. All three should agree closely with each other and with the datasheet; one high pair points to a poor joint.</li>
<li><strong>Insulation.</strong> Megger the three phases together to frame at 500 V with the hall and encoder cable unplugged. Never megger the sensor leads.</li>
<li><strong>Hall sensors.</strong> Power them from 5 V (check the datasheet), add 4.7&ndash;10 k&Omega; pull-ups if the outputs are open-collector and turn the shaft slowly. A 120&deg; arrangement gives six valid codes in sequence and never 000 or 111; a motor with four pole pairs shows 6 &times; 4 = 24 transitions per revolution.</li>
<li><strong>Back-EMF.</strong> Spin the shaft steadily with a drill and read AC volts across each phase pair. One low reading points to a shorted turn or a weakened magnet.</li>
</ul>

<p>How sensor faults show up in service is covered in our comparison of <a href="/blog/hall-sensor-vs-sensorless-bldc-motor/">hall sensor vs sensorless BLDC motors</a>.</p>

<hr/>

<h2>How to Test if a DC Motor Is Bad: Results Table</h2>

<p>Substitute your own test-sheet values; the bands and logic carry over.</p>

<div class="table-responsive">
<table class="table table-bordered table-hover" style="margin: 25px 0;">
<thead style="background-color: #0056b3; color: white;">
<tr><th>Test</th><th>Healthy (Example Motor)</th><th>Investigate</th><th>Fault Indicated</th></tr>
</thead>
<tbody>
<tr><td><strong>Continuity, shaft turned slowly</strong></td><td>Steady low reading all round</td><td>Reading flickers</td><td>Open at one position or everywhere: open coil, stuck brush, broken shunt</td></tr>
<tr><td><strong>Armature resistance, volt-drop, at 20 &deg;C</strong></td><td>0.18&ndash;0.20 &Omega;</td><td>0.20&ndash;0.23 &Omega;</td><td>About 0.38 &Omega;: one path open; above 0.25 &Omega;: bad joint</td></tr>
<tr><td><strong>Bar-to-bar, 2.00 A injected</strong></td><td>30&ndash;33 mV every pair</td><td>One pair 34&ndash;40 mV</td><td>Near 0 mV: shorted coil; about 760 mV: open coil</td></tr>
<tr><td><strong>Insulation, 500 V DC, at 40 &deg;C</strong></td><td>Above 100 M&Omega;</td><td>5&ndash;100 M&Omega;: trend it</td><td>Below 5 M&Omega;: dry and retest; below 1 M&Omega;: do not energise</td></tr>
<tr><td><strong>Brushes and springs</strong></td><td>Above wear mark, free, springs within 15 %</td><td>Near wear mark, uneven bedding</td><td>At mark, chipped, stuck or frayed shunt</td></tr>
<tr><td><strong>No-load current at 24 V</strong></td><td>1.0&ndash;1.4 A</td><td>1.4&ndash;2.0 A</td><td>Above 2 A or rising as it runs</td></tr>
<tr><td><strong>No-load speed at 24 V</strong></td><td>3,015&ndash;3,685 rpm</td><td>Just outside &plusmn;10 %</td><td>Read with current: see below</td></tr>
</tbody>
</table>
</div>

<p>Read no-load current and speed together. High current with <em>high</em> speed means weakened flux, typically from overheated or demagnetised magnets. High current with <em>low</em> speed means a shorted coil or mechanical drag. Normal current with slightly low speed points to extra brush or connection resistance. Other causes are listed in our guide to <a href="/blog/dc-motor-high-current-draw-causes-solutions/">DC motor high current draw</a>, and inspection intervals in our <a href="/blog/dc-motor-maintenance-common-problems-troubleshooting-preventive/">DC motor maintenance and troubleshooting guide</a>.</p>

<div style="background: #e8f4f8; border: 1px solid #bee5eb; padding: 15px; border-radius: 6px; margin: 20px 0;">
<strong>Design Guidance:</strong><br/>
Record a baseline when each motor is new or freshly overhauled: armature resistance at 20 &deg;C, the bar-to-bar log, insulation at 40 &deg;C and no-load current and speed. Later tests then compare the motor with its own fingerprint, which is far more sensitive than any generic limit.
</div>

<hr/>

<h2>Frequently Asked Questions (FAQ)</h2>

<h3>Q1. How do you test a DC motor with a multimeter?</h3>
<p>Isolate the supply, disconnect the leads and read resistance across the terminals while turning the shaft slowly; it should stay steady and low. Then measure armature resistance by the <strong>volt-drop method</strong>, run a bar-to-bar test for open or shorted coils, megger the winding to frame at 500 V, and finish with a no-load run comparing current and speed with the test sheet.</p>

<h3>Q2. What should the winding resistance of a DC motor be?</h3>
<p>It depends on voltage and power. A typical 24 V, 250 W PMDC armature is about 0.2 Ω, while a 220 V motor of similar power reads roughly 10–20 Ω, because resistance scales with the square of voltage at the same power. Compare your <strong>temperature-corrected reading</strong> with the test sheet or a known-good motor, using the volt-drop method for sub-ohm values.</p>

<h3>Q3. How do I know if my DC motor is bad?</h3>
<p>Suspect a fault if the armature opens at some shaft positions, resistance is well above reference, one bar-to-bar reading is near zero or far above the rest, or insulation corrected to 40 °C is below 5 MΩ (below 1 MΩ, do not energise). On a no-load run, high current with high speed points to weak magnets, and high current with low speed to shorted coils or drag.</p>

<h3>Q4. How do you test DC motor brushes?</h3>
<p>Check each brush's length against its wear mark, its face for chips or burns, its shunt for fraying and its free movement in the holder. Spring forces should agree within about 15 %. Electrically, pass a few amps through the motor and compare the millivolt drop from each terminal to the bar under its brush; a much higher reading means a poor contact or shunt.</p>

<h3>Q5. How do you test a DC motor with a megger?</h3>
<p>Disconnect the controller and sensors, join the motor leads to the megger line terminal and connect earth to clean frame metal. Apply <strong>500 V DC for one minute</strong>, as IEEE 43 recommends for windings below 1,000 V, and note the temperature. Correct to 40 °C by halving the reading for every 10 °C above 40 °C, or doubling it for every 10 °C below.</p>

<h3>Q6. Can I test a DC motor with a battery instead of a multimeter?</h3>
<p>Only as a go or no-go check. A rated-voltage battery connected through a fuse to an uncoupled motor shows whether it spins, reverses and sounds smooth. It cannot detect a shorted coil, damp insulation or a bad joint, and a stalled motor can draw many times rated current. Measure current and speed during the run to make it a real test.</p>

<hr/>

<h2>Conclusion: A Test Sequence That Finds the Fault</h2>

<p>Knowing how to test a DC motor properly comes down to order and method: isolate, inspect, measure resistance by volt-drop, log bar to bar, megger at 500 V corrected to 40 &deg;C, and only then run it. Every step ends in a number, so the verdict rests on evidence. Our <a href="/dc-motor-maintenance/">DC motor maintenance page</a> sets out what to inspect and when.</p>

<p>If the readings point to a winding, magnet or commutator fault, our <a href="/products-pmdc-motors/">PMDC motors</a> span 12&ndash;220 V DC and 15&ndash;1,500 W, and our engineers can review your results before you choose between repair and replacement.</p>

<div class="wp-block-columns are-vertically-aligned-center mr-top" style="background: #f8f9fa; border: 1px solid #dee2e6; border-radius: 8px; padding: 25px; margin: 30px 0;">
<div class="wp-block-column is-vertically-aligned-center" style="flex-basis:66.66%">
<h3 class="has-text-align-center" style="margin-top: 0;"><strong>Need Help Diagnosing a Failing DC Motor?</strong></h3>
<p style="margin-bottom: 0;">Send us the motor nameplate, your test readings (resistance, bar-to-bar, insulation and no-load current and speed), the application and duty cycle, and a photo of the commutator. Globe Scott engineers will help interpret the results and recommend a repair, a like-for-like PMDC replacement or a BLDC upgrade.</p>
</div>
<div class="wp-block-column is-vertically-aligned-center text-center" style="flex-basis:33.33%">
<div class="wp-block-buttons">
<div class="wp-block-button is-style-outline cubutton"><a class="wp-block-button__link has-black-color has-white-background-color has-text-color has-background" href="/contact-us/" style="font-weight: 700; padding: 12px 24px; border: 2px solid #0056b3; background-color: #0056b3; color: white;">Consult Our Engineers</a></div>
</div>
</div>
</div>

<div class="tags-list">
<strong>Tags:</strong> DC Motor Testing, Multimeter, Megger, Insulation Resistance, PMDC Motors, BLDC Motors, Globe Scott Motors
</div>

</div>
</article>

<div class="post-navigation">
<div class="row no-gutters">
<div class="col-md-6">
<div class="post-previous">
<a class="single-post-nav" href="/blog/back-emf-dc-motor-formula-significance/">
<h4 class="post-title">Back EMF in a DC Motor: Formula, Significance and Worked Examples</h4>
<h3 class="post-nav-title icon-left"><i class="fa fa-long-arrow-left"></i> Previous Post</h3>
</a>
</div>
</div>
<div class="col-md-6">
<div class="post-next">
<a class="single-post-nav" href="/blog/dc-motor-carbon-brush-function-sparking-replacement/">
<h4 class="post-title">DC Motor Carbon Brush: Function, Sparking Causes and When to Replace</h4>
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
<li><a href="/blog/dc-motor-not-starting-troubleshooting-guide/">DC Motor Not Starting: Troubleshooting Guide</a></li>
<li><a href="/blog/dc-motor-carbon-brush-function-sparking-replacement/">DC Motor Carbon Brush: Sparking &amp; Replacement</a></li>
<li><a href="/blog/dc-motor-high-current-draw-causes-solutions/">DC Motor High Current Draw: Causes &amp; Fixes</a></li>
<li><a href="/blog/electric-motor-testing-standards-before-a-unit-ships/">Motor Testing Before a Unit Ships</a></li>
<li><a href="/blog/dc-motor-maintenance-common-problems-troubleshooting-preventive/">DC Motor Maintenance &amp; Troubleshooting</a></li>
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
          <span class="gsm-badge"><i class="fa fa-file-text-o"></i> Free Test Record Sheet</span>
          <h3 id="gsmModalTitle" class="gsm-modal-title">DC Motor Bench Test Record Sheet</h3>
          <p class="gsm-modal-subtitle">Run and record a complete DC motor bench test in six steps, from isolation through to the no-load run, with pass/fail values beside every reading.</p>
        </div>

        <ul class="gsm-modal-perks">
          <li><i class="fa fa-check-circle"></i> <span><strong>Six-Step Test Sequence:</strong> Isolation, brushes, continuity, volt-drop resistance, megger and no-load run</span></li>
          <li><i class="fa fa-check-circle"></i> <span><strong>Bar-to-Bar Log:</strong> Fill-in grid for 24 commutator bars with fault patterns explained</span></li>
          <li><i class="fa fa-check-circle"></i> <span><strong>Correction Formulas:</strong> Copper resistance to 20 &deg;C and insulation resistance to 40 &deg;C</span></li>
        </ul>

        <form id="gsmLeadMagnetForm" accept-charset="UTF-8" action="https://app.formester.com/forms/4YfTiyKIi/submissions" method="POST" onsubmit="handleLeadMagnetSubmit(event)" novalidate>
          <input type="hidden" name="source" value="How to Test a DC Motor with a Multimeter Lead Magnet">
          <input type="hidden" name="lead_magnet" value="DC Motor Bench Test Record Sheet">
          <input type="hidden" name="page_url" value="https://www.globescott.net/blog/how-to-test-dc-motor-with-multimeter/">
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
        <h3 class="gsm-modal-title" style="color: #0b2545;">Your Bench Test Record Sheet is Ready!</h3>
        <p class="gsm-modal-subtitle" style="margin-bottom: 25px;">Thank you for registering. You can download the DC Motor Bench Test Record Sheet immediately below.</p>

        <a id="gsmDownloadLink" href="/wp-content/uploads/2026/12/dc-motor-bench-test-record-sheet.pdf" class="gsm-submit-btn" style="text-decoration: none; display: inline-flex; justify-content: center; align-items: center; gap: 8px;" download>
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
