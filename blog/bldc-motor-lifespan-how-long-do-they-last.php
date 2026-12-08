<?php
$current_page     = 'bldc-motor-lifespan-how-long-do-they-last';
$canonical_path   = 'blog/bldc-motor-lifespan-how-long-do-they-last/';
$page_title       = 'BLDC Motor Lifespan: What Really Limits It | Globe Scott Motors';
$meta_description = 'BLDC motor lifespan explained: bearing L10 life with the ISO 281 formula, grease, insulation and capacitor ageing, magnets, ingress and a long-life checklist.';
$og_image         = 'https://www.globescott.net/wp-content/uploads/2026/12/bldc-motor-lifespan-how-long-do-they-last.jpg';
$body_class       = 'post-template-default single single-post postid-2456 single-format-standard wpb-js-composer js-comp-ver-6.1 vc_responsive';

$extra_head_content = <<<'GSMJSONLD'
<script type="application/ld+json">
{
  "@context": "https://schema.org",
  "@graph": [
    {
      "@type": "BlogPosting",
      "@id": "https://www.globescott.net/blog/bldc-motor-lifespan-how-long-do-they-last/#article",
      "isPartOf": {
        "@id": "https://www.globescott.net/blog/bldc-motor-lifespan-how-long-do-they-last/"
      },
      "mainEntityOfPage": {
        "@id": "https://www.globescott.net/blog/bldc-motor-lifespan-how-long-do-they-last/"
      },
      "headline": "BLDC Motor Lifespan: How Long Do Brushless Motors Last and What Shortens It?",
      "name": "BLDC Motor Lifespan: How Long Do Brushless Motors Last and What Shortens It?",
      "description": "BLDC motor lifespan explained: bearing L10 life with the ISO 281 formula, grease, insulation and capacitor ageing, magnets, ingress and a long-life checklist.",
      "url": "https://www.globescott.net/blog/bldc-motor-lifespan-how-long-do-they-last/",
      "datePublished": "2026-12-08",
      "dateModified": "2026-12-08",
      "inLanguage": "en-IN",
      "articleSection": "BLDC Motors, Reliability, Engineering",
      "keywords": "bldc motor lifespan, life of bldc motor, brushless dc motor lifespan, bldc motor life in hours, bldc fan motor life, bearing l10 life, bldc motor disadvantages, ISO 281, insulation thermal ageing, electrolytic capacitor life",
      "wordCount": 2543,
      "image": {
        "@id": "https://www.globescott.net/blog/bldc-motor-lifespan-how-long-do-they-last/#primaryimage"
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
      "@id": "https://www.globescott.net/blog/bldc-motor-lifespan-how-long-do-they-last/#primaryimage",
      "url": "https://www.globescott.net/wp-content/uploads/2026/12/bldc-motor-lifespan-how-long-do-they-last.jpg",
      "contentUrl": "https://www.globescott.net/wp-content/uploads/2026/12/bldc-motor-lifespan-how-long-do-they-last.jpg",
      "width": 1200,
      "height": 675,
      "caption": "The life-limiting parts of a BLDC motor: bearings, grease, winding insulation, controller capacitors, magnets and seals."
    },
    {
      "@type": "BreadcrumbList",
      "@id": "https://www.globescott.net/blog/bldc-motor-lifespan-how-long-do-they-last/#breadcrumb",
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
          "name": "BLDC Motor Lifespan",
          "item": "https://www.globescott.net/blog/bldc-motor-lifespan-how-long-do-they-last/"
        }
      ]
    },
    {
      "@type": "FAQPage",
      "@id": "https://www.globescott.net/blog/bldc-motor-lifespan-how-long-do-they-last/#faq",
      "mainEntity": [
        {
          "@type": "Question",
          "name": "How long does a BLDC motor last?",
          "acceptedAnswer": {
            "@type": "Answer",
            "text": "There is no single figure. A BLDC motor lasts as long as its shortest-lived part: bearing fatigue, bearing grease, winding insulation, controller electronics or seals. Each can be estimated from load, speed and temperature. For example, a 6202-size ball bearing at 3,000 rpm has a calculated L10 life of about 22,800 hours at 500 N but only about 5,600 hours at 800 N, so the application matters more than the motor type."
          }
        },
        {
          "@type": "Question",
          "name": "How is bearing L10 life calculated?",
          "acceptedAnswer": {
            "@type": "Answer",
            "text": "Under ISO 281, the basic rating life is L10 = (C/P)^p million revolutions, where C is the bearing's dynamic load rating, P the equivalent load, and p = 3 for ball bearings or 10/3 for roller bearings. In hours, L10h = 1,000,000 ÷ (60 × rpm) × (C/P)^p. L10 is the life 90 % of bearings reach; for 99 % reliability multiply by a1 = 0.25."
          }
        },
        {
          "@type": "Question",
          "name": "How long does a BLDC fan motor last?",
          "acceptedAnswer": {
            "@type": "Answer",
            "text": "Fan motor bearings are lightly loaded, so their calculated fatigue life is long. The practical limits are grease ageing at high bearing temperature, the electronics board's capacitors, and supply surges. A fan whose controller runs 10 °C cooler can expect roughly twice the capacitor life, so choose surge-protected models and avoid mounting the electronics in hot, enclosed spaces."
          }
        },
        {
          "@type": "Question",
          "name": "Do brushless motors last longer than brushed motors?",
          "acceptedAnswer": {
            "@type": "Answer",
            "text": "Usually, yes. A brushless DC motor has no brushes or commutator, the main wear parts of a brushed motor, so its life is set by bearings, insulation and the controller instead. The bearings age at the same rate in both types under the same load and temperature, so the gain comes from removing brush wear, provided the controller is designed and cooled for long life."
          }
        },
        {
          "@type": "Question",
          "name": "What are the disadvantages of BLDC motors?",
          "acceptedAnswer": {
            "@type": "Answer",
            "text": "A BLDC motor needs an electronic controller, which adds cost, is exposed to supply surges and heat, and must be matched to the motor for repair. Its permanent magnets lose strength as they heat up and can be permanently demagnetised by high current at high temperature. Purchase cost is higher than an equivalent induction or brushed motor in many sizes."
          }
        },
        {
          "@type": "Question",
          "name": "Does a BLDC motor need maintenance?",
          "acceptedAnswer": {
            "@type": "Answer",
            "text": "Very little. There are no brushes to replace, but bearings, seals and the controller still age. Keep cooling fins and controller heat sinks clean, check for bearing noise or vibration, inspect cable glands and connectors after the monsoon, and replace sealed bearings at the interval your duty and temperature imply. Always isolate and lock out the supply before working on the motor."
          }
        }
      ]
    },
    {
      "@type": "WebPage",
      "@id": "https://www.globescott.net/blog/bldc-motor-lifespan-how-long-do-they-last/",
      "url": "https://www.globescott.net/blog/bldc-motor-lifespan-how-long-do-they-last/",
      "name": "BLDC Motor Lifespan: What Really Limits It | Globe Scott Motors",
      "description": "BLDC motor lifespan explained: bearing L10 life with the ISO 281 formula, grease, insulation and capacitor ageing, magnets, ingress and a long-life checklist.",
      "inLanguage": "en-IN",
      "isPartOf": {
        "@id": "https://www.globescott.net/#website"
      },
      "breadcrumb": {
        "@id": "https://www.globescott.net/blog/bldc-motor-lifespan-how-long-do-they-last/#breadcrumb"
      },
      "primaryImageOfPage": {
        "@id": "https://www.globescott.net/blog/bldc-motor-lifespan-how-long-do-they-last/#primaryimage"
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
<h1>BLDC Motor Lifespan: How Long Do Brushless Motors Last and What Shortens It?</h1>
<nav aria-label="breadcrumb">
<ol class="breadcrumb justify-content-center"><li class="breadcrumb-item"><a class="home" href="/">Home</a></li><li class="breadcrumb-item"><a href="/blog/">Blog</a></li><li class="breadcrumb-item active" aria-current="page">BLDC Motor Lifespan</li></ol> </nav>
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
<article class="post-2456 post type-post status-publish format-standard has-post-thumbnail hentry category-bldc-motors category-reliability category-engineering tag-bldc-motor-lifespan tag-bearing-l10-life tag-insulation-class tag-motor-reliability tag-bldc-motors tag-globe-scott-motors" id="post-2456">

<img alt="BLDC motor lifespan factors including bearing L10 life, winding insulation and controller electronics" class="img-fluid full-thumb-img" src="/wp-content/uploads/2026/12/bldc-motor-lifespan-how-long-do-they-last.jpg" width="1200" height="675" loading="eager" fetchpriority="high"/>

<div class="blog-meta-info mb-15">
<ul>
<li><i class="fa fa-user-o"></i>GLOBE SCOTT MOTORS</li>
<li><i aria-hidden="true" class="fa fa-area-chart"></i>BLDC Motors, Reliability, Engineering</li>
<li><i class="fa fa-comment-o"></i>0 Comments</li>
</ul>
</div>

<div class="blog-inner-blog">

<p>Ask a supplier about <strong>BLDC motor lifespan</strong> and you will usually hear one number of hours. That number cannot be right for every application, because a brushless motor has no single life. It lasts as long as its shortest-lived part, and each part ages by a known mechanism: bearings by fatigue, grease and insulation by heat, controller capacitors by electrolyte loss, magnets by temperature and current, and seals by moisture.</p>

<p>This guide replaces the headline figure with the calculations behind it: the ISO 281 bearing life formula with a worked example, the temperature rules for grease, insulation and capacitors, the magnet and ingress limits, and a specification checklist for long life in Indian conditions.</p>

<div class="alert alert-info gsm-quick-summary" style="background-color: #f0f7fd; border-left: 4px solid #0056b3; padding: 15px; margin: 25px 0;">
<strong>Quick Summary:</strong> Removing brushes removes the main wear part of a DC motor, but a BLDC motor still has bearings, grease, insulation, magnets, seals and a controller. Bearing fatigue life follows ISO 281 and falls with the cube of load. Grease life roughly halves for every 15 &deg;C rise in bearing temperature, and insulation and electrolytic capacitor life roughly halve for every 10 &deg;C. In practice the controller or the grease often ends service life before metal fatigue does. Specify the load, speed, ambient temperature and environment, and ask for the calculation behind any life claim.
</div>

<h2>Why a BLDC Motor Outlives a Brushed Motor, but Not Forever</h2>

<p>In a brushed PMDC motor the carbon brushes and commutator wear with every revolution, so brush life is usually the first service interval. A BLDC motor commutates electronically, which removes that wear, as our <a href="/blog/brushed-vs-brushless-motor-maintenance-comparison/">brushed vs brushless maintenance comparison</a> explains. What remains is the same set of ageing mechanisms every motor has, plus one new one: the electronics.</p>

<p>Bearings deserve attention first. The US Department of Energy's motor tip sheet on <a href="https://www1.eere.energy.gov/manufacturing/tech_assistance/pdfs/extend_motor_operlife_motor_systemts3.pdf" target="_blank" rel="noopener">extending motor operating life</a> reports that bearing failures account for nearly two-thirds of all motor failures.</p>

<hr/>

<h2>Bearing L10 Life: The ISO 281 Formula</h2>

<p><a href="https://www.iso.org/standard/38102.html" target="_blank" rel="noopener">ISO 281:2007</a> defines the basic rating life of a rolling bearing, L<sub>10</sub>: the life that 90 % of a large group of identical bearings will reach or exceed before fatigue appears.</p>

<div class="gsm-equation">\[ L_{10} = \left(\frac{C}{P}\right)^{p} \ \text{million revolutions}, \qquad L_{10h} = \frac{10^6}{60\,n}\left(\frac{C}{P}\right)^{p} \]</div>

<p>Here \( C \) is the bearing's basic dynamic load rating from the catalogue, \( P \) the equivalent dynamic load, \( n \) the speed in rpm, and \( p = 3 \) for ball bearings (10/3 for roller bearings). The modified rating life adds factors for reliability and operating conditions:</p>

<div class="gsm-equation">\[ L_{nm} = a_1 \, a_{ISO} \, L_{10} \]</div>

<p>The reliability factor \( a_1 \) is 1 for 90 %, 0.64 for 95 % and 0.25 for 99 % reliability; \( a_{ISO} \) accounts for lubrication, contamination and fatigue load limit. ISO 281 does not cover wear, corrosion or electrical erosion, which is why moisture and stray currents are treated separately below. The DOE tip sheet adds that median bearing life is roughly five times L<sub>10</sub>.</p>

<h3>Worked Example: A 6202 Bearing at 3,000 rpm</h3>

<p>A 6202 deep-groove ball bearing (15 mm bore) is common in small motors. Catalogue dynamic ratings for this size are about 8.1&ndash;8.4 kN, so we use \( C = 8.0 \) kN, \( n = 3{,}000 \) rpm and \( a_{ISO} = 1 \). At 500 N equivalent load:</p>

<div class="gsm-equation">\[ L_{10h} = \frac{10^6}{60 \times 3000}\left(\frac{8000}{500}\right)^3 = 5.556 \times 4096 \approx 22{,}760\ \mathrm{h} \]</div>

<div class="table-responsive">
<table class="table table-bordered table-hover" style="margin: 25px 0;">
<thead style="background-color: #0056b3; color: white;">
<tr><th>Equivalent Load P</th><th>C/P</th><th>L<sub>10</sub> (million rev)</th><th>L<sub>10h</sub> (90 %)</th><th>L<sub>1h</sub> (99 %, a<sub>1</sub> = 0.25)</th></tr>
</thead>
<tbody>
<tr><td><strong>250 N</strong> (light, direct-coupled)</td><td>32</td><td>32,768</td><td>about 182,000 h</td><td>about 45,500 h</td></tr>
<tr><td><strong>500 N</strong></td><td>16</td><td>4,096</td><td>about 22,760 h</td><td>about 5,690 h</td></tr>
<tr><td><strong>800 N</strong> (belt or overhung pulley)</td><td>10</td><td>1,000</td><td>about 5,560 h</td><td>about 1,390 h</td></tr>
</tbody>
</table>
</div>

<p>Three lessons follow. Doubling the bearing load cuts fatigue life by a factor of eight, so belt tension and pulley overhang matter more than the motor type. Halving the speed doubles the life in hours, because life is counted in revolutions. And at light load the fatigue figure becomes so large that something else, usually the grease, sets the practical limit.</p>

<hr/>

<h2>Grease Life and Temperature</h2>

<p>Small BLDC motors, including ours, typically use sealed, pre-lubricated bearings, so the bearing ends its life when its grease does. SKF's article on <a href="https://evolution.skf.com/grease-life-in-lubricated-for-life-deep-groove-ball-bearings/" target="_blank" rel="noopener">grease life in lubricated-for-life deep groove ball bearings</a> bases its relubrication diagram on 70 &deg;C and notes that, in the temperature-sensitive range, grease ageing follows a factor of two for every 15 &deg;C increase:</p>

<div class="gsm-equation">\[ \frac{G(T)}{G(70^\circ\mathrm{C})} \approx 2^{-(T-70)/15} \]</div>

<p>A bearing at 85 &deg;C keeps about half its 70 &deg;C grease life; at 90 &deg;C, about 40 %; at 100 &deg;C, a quarter. In a 45&ndash;50 &deg;C Indian summer, with heat flowing from the winding into the bearing housing, bearing temperatures can reach that range. Ask for a high-temperature grease and for the measured bearing temperature at your maximum ambient.</p>

<hr/>

<h2>Insulation Thermal Ageing and Insulation Class</h2>

<p>Winding insulation ages chemically with heat. The DOE tip sheet states the working rule: for every 10 &deg;C rise in operating temperature, insulation life is reduced by half. Relative to running at the class limit:</p>

<div class="gsm-equation">\[ \text{Thermal life factor} \approx 2^{(T_{class} - T_{hotspot})/10} \]</div>

<p>A Class F (155 &deg;C) winding whose hottest spot runs at 115 &deg;C has a 40 &deg;C margin, worth roughly 16 times its thermal life at the limit; at 135 &deg;C the factor is 4. Because temperature rise above ambient is roughly fixed for a given load, a 10 &deg;C hotter ambient raises the hotspot by about 10 &deg;C and halves insulation life. Our guide to <a href="/blog/motor-insulation-classes-explained-class-f-vs-class-h/">insulation classes F and H</a> shows how to spend that margin. Our G-BLDC 57/80 series uses Class F insulation as standard and the 86/110 series uses Class H wire, with PTC or KTY84 winding sensors available on the larger frames.</p>

<div style="background: #fff3cd; border: 1px solid #ffeeba; padding: 15px; border-radius: 6px; margin: 20px 0;">
<strong>Field Rule of Thumb:</strong><br/>
Every 10 &deg;C taken out of the winding or a controller capacitor roughly doubles its life, and every 15 &deg;C taken out of a bearing roughly doubles its grease life. Cooling is the cheapest life extension available.
</div>

<!-- In-Content Lead Magnet Callout Card -->
<div class="gsm-lead-magnet-callout" style="background: linear-gradient(135deg, #0b2545 0%, #134074 100%); color: #ffffff; border-radius: 10px; padding: 25px 30px; margin: 35px 0; box-shadow: 0 10px 25px rgba(11, 37, 69, 0.15); display: flex; flex-wrap: wrap; align-items: center; justify-content: space-between; gap: 20px;">
<div style="flex: 1 1 320px;">
<span style="display: inline-block; background: #eef4f8; color: #0b2545; font-size: 12px; font-weight: 700; text-transform: uppercase; letter-spacing: 0.8px; padding: 4px 10px; border-radius: 4px; margin-bottom: 10px;">&#9889; Free Engineering Resource</span>
<h3 style="color: #ffffff; margin: 0 0 8px 0; font-size: 22px; font-weight: 700;">Download the BLDC Motor Life Estimation Worksheet</h3>
<p style="color: #d0e1fd; font-size: 14.5px; margin: 0; line-height: 1.5;">A step-by-step worksheet for bearing L10h with a reliability factor, grease and insulation temperature corrections, controller capacitor life and ingress checks, with a life-factor reference table.</p>
</div>
<div style="flex: 0 0 auto;">
<button type="button" onclick="openLeadMagnetModal()" class="btn" style="background: #ffaa00; color: #111; font-weight: 700; font-size: 15px; padding: 12px 24px; border-radius: 6px; border: none; cursor: pointer; display: inline-flex; align-items: center; gap: 8px; box-shadow: 0 4px 14px rgba(255, 170, 0, 0.35); transition: transform 0.2s, background 0.2s;">
<i class="fa fa-file-pdf-o" style="font-size: 17px;"></i> Download Free PDF
</button>
</div>
</div>

<hr/>

<h2>Drive Electronics: Why the Controller Can Set the Life</h2>

<p>A BLDC motor cannot run without its controller, and the controller contains the part most sensitive to heat: aluminium electrolytic capacitors on the DC link. Their electrolyte slowly evaporates at a rate that follows the Arrhenius law, giving the same doubling rule as insulation, described in this <a href="https://forum.digikey.com/t/calculating-the-operational-life-of-an-aluminum-electrolytic-capacitor/45517" target="_blank" rel="noopener">capacitor life calculation guide</a>:</p>

<div class="gsm-equation">\[ L = L_0 \times 2^{(T_0 - T_{core})/10} \]</div>

<p>\( L_0 \) is the rated endurance at the rated temperature \( T_0 \), and \( T_{core} \) includes self-heating from ripple current. For a capacitor rated 5,000 h at 105 &deg;C:</p>

<div class="table-responsive">
<table class="table table-bordered table-striped" style="margin: 20px 0;">
<thead>
<tr style="background-color: #212529; color: #fff;">
<th>Capacitor Core Temperature</th><th>Estimated Life</th><th>Typical Situation (assumed)</th>
</tr>
</thead>
<tbody>
<tr><td><strong>65 &deg;C</strong></td><td>80,000 h</td><td>Ventilated controller, 40 &deg;C ambient</td></tr>
<tr><td><strong>75 &deg;C</strong></td><td>40,000 h</td><td>Enclosed controller, 50 &deg;C ambient, 25 &deg;C internal rise</td></tr>
<tr><td><strong>85 &deg;C</strong></td><td>20,000 h</td><td>Same, with 35 &deg;C internal rise</td></tr>
<tr><td><strong>95 &deg;C</strong></td><td>10,000 h</td><td>Electronics inside a hot motor housing</td></tr>
</tbody>
</table>
</div>

<p>The same 5,000-hour component spans an eightfold range of life depending only on where it sits. Controllers also face mains surges on 230 V-fed fans and pumps, thermal cycling of power-semiconductor solder joints, and moisture on the board. When a BLDC product fails early, check the controller before blaming the motor.</p>

<p>If your product's life target depends on a controller in a hot enclosure, <a href="/contact-us/">share the enclosure temperature, supply and duty with our engineers</a> and we will review the motor and drive together.</p>

<hr/>

<h2>Magnets: Temperature and Demagnetisation</h2>

<p>Neodymium (NdFeB) rotor magnets do not wear, but they are temperature-sensitive. Magnet suppliers grade them by maximum working temperature, typically about 80 &deg;C (N), 100 &deg;C (M), 120 &deg;C (H), 150 &deg;C (SH), 180 &deg;C (UH) and 200 &deg;C (EH), with the exact limit depending on magnet shape and circuit.</p>

<p>Below that limit the loss is reversible, around 0.1&ndash;0.12 % of remanence per &deg;C. A rotor at 120 &deg;C is therefore roughly 11&ndash;12 % weaker than at 20 &deg;C, so the motor needs about 1/0.88 &asymp; 1.14 times the current for the same torque and about 29 % more copper loss, which heats it further. Above the limit, or with a large demagnetising current from a stall or short circuit at high temperature, the loss becomes permanent. Specify the magnet grade with margin over the worst-case rotor temperature and make sure the controller current limit protects it.</p>

<hr/>

<h2>Ingress, Condensation and the Monsoon</h2>

<p>A motor that heats and cools every day breathes: as it cools it draws in humid air, which condenses on bearings, hall-sensor boards and connectors. Monsoon humidity, wash-down and coastal salt accelerate corrosion, the mechanism ISO 281 explicitly leaves out. Choose the enclosure from the environment using our <a href="/blog/motor-ip-rating-chart-ip54-ip55-ip65-ip67/">motor IP rating chart</a>: our G-BLDC 57/80 motors are IP54 as standard with IP65 optional, and the 86/110 series is available to IP55, IP65 or IP67, with sealed connectors as an option. Specify drain holes in the correct mounting orientation, sealed cable glands and conformal coating on any electronics inside the motor.</p>

<hr/>

<h2>How Load, Temperature and Duty Change BLDC Motor Lifespan</h2>

<div class="table-responsive">
<table class="table table-bordered table-hover" style="margin: 25px 0;">
<thead style="background-color: #0056b3; color: white;">
<tr><th>Change in Operating Condition</th><th>Part Affected</th><th>Approximate Effect on Life</th></tr>
</thead>
<tbody>
<tr><td><strong>Bearing load doubled</strong></td><td>Ball bearing fatigue</td><td>&divide; 8</td></tr>
<tr><td><strong>Speed doubled, same load</strong></td><td>Bearing life in hours</td><td>&divide; 2</td></tr>
<tr><td><strong>Bearing temperature +15 &deg;C (above about 70 &deg;C)</strong></td><td>Grease</td><td>&divide; 2</td></tr>
<tr><td><strong>Winding hotspot +10 &deg;C</strong></td><td>Insulation</td><td>&divide; 2</td></tr>
<tr><td><strong>Capacitor core +10 &deg;C</strong></td><td>Controller</td><td>&divide; 2</td></tr>
<tr><td><strong>Frequent starts and stops</strong></td><td>Solder joints, magnets, windings</td><td>Ask for cycling test data</td></tr>
</tbody>
</table>
</div>

<p>Duty matters as much as load: a motor on S3 intermittent duty sees fewer running hours but more thermal cycles, so agree the IEC 60034-1 duty type before converting a calendar target into running hours.</p>

<hr/>

<h2>Brushless DC Motor Lifespan Compared: BLDC vs PMDC vs Induction</h2>

<p>Assumption: identical bearings, load, speed and temperature in each motor. Under those conditions the bearing and insulation lives are the same for all three types, and the differences come from what each adds.</p>

<div class="table-responsive">
<table class="table table-bordered table-striped" style="margin: 20px 0;">
<thead>
<tr style="background-color: #212529; color: #fff;">
<th>Motor Type</th><th>Extra Wear-Out Item</th><th>How to Estimate It</th><th>Typical First Service Action</th>
</tr>
</thead>
<tbody>
<tr><td><strong>BLDC</strong></td><td>Controller electronics</td><td>Capacitor 10 &deg;C rule, surge and cycling tests</td><td>Bearing or controller replacement</td></tr>
<tr><td><strong>PMDC</strong></td><td>Brushes and commutator</td><td>Brush endurance test at rated current</td><td>Brush replacement</td></tr>
<tr><td><strong>Induction (mains-fed)</strong></td><td>Run capacitor in single-phase types</td><td>Capacitor datasheet and temperature</td><td>Bearing or capacitor replacement</td></tr>
</tbody>
</table>
</div>

<p>Globe Scott endurance-tests brushes and bearings at rated load on its PMDC motors for exactly this reason. For energy rather than life, see our <a href="/blog/bldc-vs-induction-motor-efficiency-cost/">BLDC vs induction motor cost comparison</a>; for field failures, our <a href="/blog/industrial-motor-premature-failure-checklist/">premature motor failure checklist</a>.</p>

<hr/>

<h2>Specification Checklist for Long BLDC Motor Life</h2>

<ul>
<li><strong>Bearings:</strong> state radial, axial and overhung loads with their position; ask for L<sub>10h</sub> (or L<sub>1h</sub>) at your speed.</li>
<li><strong>Grease:</strong> grease type, its temperature range, and measured bearing temperature at maximum ambient.</li>
<li><strong>Insulation:</strong> class, measured winding temperature rise at 50 &deg;C ambient, and thermal protection.</li>
<li><strong>Controller:</strong> capacitor temperature rating and endurance hours, estimated core temperature, surge protection and coating.</li>
<li><strong>Magnets:</strong> grade and maximum rotor temperature; controller current limit.</li>
<li><strong>Enclosure:</strong> IP rating, connector sealing and drain arrangement for the real environment.</li>
</ul>

<div style="background: #e8f4f8; border: 1px solid #bee5eb; padding: 15px; border-radius: 6px; margin: 20px 0;">
<strong>Design Guidance:</strong><br/>
Treat any single "hours" figure as a claim to be checked. Ask which part it refers to, at what load, speed, temperature and reliability, and request the calculation or test behind it. The motor's life is the shortest of the individual lives, not the longest.
</div>

<p>Our <a href="/products-bldc-motors/">G-BLDC motors</a> are checked with 2,500 V surge and hi-pot tests, dynamometer load curves, ISO 1940 G2.5 rotor balancing and IP54/65/67 ingress validation. For the basics of how these motors work, see <a href="/what-is-bldc-motor/">what a BLDC motor is</a>. Use the checklist above as the basis of your enquiry.</p>

<hr/>

<h2>Frequently Asked Questions (FAQ)</h2>

<h3>Q1. How long does a BLDC motor last?</h3>
<p>There is no single figure. A BLDC motor lasts as long as its shortest-lived part: bearing fatigue, bearing grease, winding insulation, controller electronics or seals. Each can be estimated from load, speed and temperature. For example, a 6202-size ball bearing at 3,000 rpm has a calculated L10 life of about 22,800 hours at 500 N but only about 5,600 hours at 800 N, so the application matters more than the motor type.</p>

<h3>Q2. How is bearing L10 life calculated?</h3>
<p>Under ISO 281, the basic rating life is L10 = (C/P)^p million revolutions, where C is the bearing's dynamic load rating, P the equivalent load, and p = 3 for ball bearings or 10/3 for roller bearings. In hours, L10h = 1,000,000 ÷ (60 × rpm) × (C/P)^p. L10 is the life 90 % of bearings reach; for 99 % reliability multiply by a1 = 0.25.</p>

<h3>Q3. How long does a BLDC fan motor last?</h3>
<p>Fan motor bearings are lightly loaded, so their calculated fatigue life is long. The practical limits are grease ageing at high bearing temperature, the electronics board's capacitors, and supply surges. A fan whose controller runs 10 °C cooler can expect roughly twice the capacitor life, so choose surge-protected models and avoid mounting the electronics in hot, enclosed spaces.</p>

<h3>Q4. Do brushless motors last longer than brushed motors?</h3>
<p>Usually, yes. A brushless DC motor has no brushes or commutator, the main wear parts of a brushed motor, so its life is set by bearings, insulation and the controller instead. The bearings age at the same rate in both types under the same load and temperature, so the gain comes from removing brush wear, provided the controller is designed and cooled for long life.</p>

<h3>Q5. What are the disadvantages of BLDC motors?</h3>
<p>A BLDC motor needs an electronic controller, which adds cost, is exposed to supply surges and heat, and must be matched to the motor for repair. Its permanent magnets lose strength as they heat up and can be permanently demagnetised by high current at high temperature. Purchase cost is higher than an equivalent induction or brushed motor in many sizes.</p>

<h3>Q6. Does a BLDC motor need maintenance?</h3>
<p>Very little. There are no brushes to replace, but bearings, seals and the controller still age. Keep cooling fins and controller heat sinks clean, check for bearing noise or vibration, inspect cable glands and connectors after the monsoon, and replace sealed bearings at the interval your duty and temperature imply. Always isolate and lock out the supply before working on the motor.</p>

<hr/>

<h2>Conclusion: Life Is the Shortest Link, and Heat Shortens Every Link</h2>

<p>A BLDC motor's lifespan is not a catalogue constant. Bearing fatigue follows the ISO 281 cube law, while grease, insulation and controller capacitors all age faster as temperature rises. Removing brushes removes one wear item and adds electronics in its place. Estimate each life from your own load, speed, temperature and duty, design out the weakest link with cooling, sealing and margin, and ask suppliers for the calculation behind every hours figure they quote.</p>

<div class="wp-block-columns are-vertically-aligned-center mr-top" style="background: #f8f9fa; border: 1px solid #dee2e6; border-radius: 8px; padding: 25px; margin: 30px 0;">
<div class="wp-block-column is-vertically-aligned-center" style="flex-basis:66.66%">
<h3 class="has-text-align-center" style="margin-top: 0;"><strong>Need a BLDC Motor Specified for Long Life?</strong></h3>
<p style="margin-bottom: 0;">Send us the shaft load (including belt or pulley forces), speed, duty cycle, maximum ambient temperature, enclosure and environment, and target service life. Globe Scott engineers will check bearing, insulation and controller margins and propose a G-BLDC motor with the right protection and thermal headroom.</p>
</div>
<div class="wp-block-column is-vertically-aligned-center text-center" style="flex-basis:33.33%">
<div class="wp-block-buttons">
<div class="wp-block-button is-style-outline cubutton"><a class="wp-block-button__link has-black-color has-white-background-color has-text-color has-background" href="/contact-us/" style="font-weight: 700; padding: 12px 24px; border: 2px solid #0056b3; background-color: #0056b3; color: white;">Consult Our Engineers</a></div>
</div>
</div>
</div>

<div class="tags-list">
<strong>Tags:</strong> BLDC Motor Lifespan, Bearing L10 Life, Insulation Class, Motor Reliability, BLDC Motors, Globe Scott Motors
</div>

</div>
</article>

<div class="post-navigation">
<div class="row no-gutters">
<div class="col-md-6">
<div class="post-previous">
<a class="single-post-nav" href="/blog/bldc-vs-induction-motor-efficiency-cost/">
<h4 class="post-title">BLDC vs Induction Motor: Efficiency, Cost and Which Is Better</h4>
<h3 class="post-nav-title icon-left"><i class="fa fa-long-arrow-left"></i> Previous Post</h3>
</a>
</div>
</div>
<div class="col-md-6">
<div class="post-next">
<a class="single-post-nav" href="/blog/treadmill-motor-ac-vs-dc/">
<h4 class="post-title">Treadmill Motor AC vs DC: Which Is Better and What the HP Rating Really Means</h4>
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
<li><a href="/blog/brushed-vs-brushless-motor-maintenance-comparison/">Brushed vs Brushless Maintenance</a></li>
<li><a href="/blog/motor-insulation-classes-explained-class-f-vs-class-h/">Insulation Classes: Class F vs Class H</a></li>
<li><a href="/blog/industrial-motor-premature-failure-checklist/">Why Industrial Motors Fail Prematurely</a></li>
<li><a href="/blog/bldc-vs-induction-motor-efficiency-cost/">BLDC vs Induction Motor: Efficiency and Cost</a></li>
<li><a href="/blog/motor-ip-rating-chart-ip54-ip55-ip65-ip67/">Motor IP Rating Chart Explained</a></li>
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
          <span class="gsm-badge"><i class="fa fa-file-text-o"></i> Free Life Estimation Worksheet</span>
          <h3 id="gsmModalTitle" class="gsm-modal-title">BLDC Motor Life Estimation Worksheet</h3>
          <p class="gsm-modal-subtitle">Estimate the life of each wear-out part of a BLDC motor and controller from your own load, speed, temperature and duty, and find the weakest link.</p>
        </div>

        <ul class="gsm-modal-perks">
          <li><i class="fa fa-check-circle"></i> <span><strong>Bearing L10h Calculator:</strong> ISO 281 formula with reliability factor and fill-in load and speed</span></li>
          <li><i class="fa fa-check-circle"></i> <span><strong>Temperature Corrections:</strong> Grease, insulation and capacitor life factors for your operating temperatures</span></li>
          <li><i class="fa fa-check-circle"></i> <span><strong>Long-Life Spec Checklist:</strong> What to ask your motor and controller supplier before you order</span></li>
        </ul>

        <form id="gsmLeadMagnetForm" accept-charset="UTF-8" action="https://app.formester.com/forms/4YfTiyKIi/submissions" method="POST" onsubmit="handleLeadMagnetSubmit(event)" novalidate>
          <input type="hidden" name="source" value="BLDC Motor Lifespan Lead Magnet">
          <input type="hidden" name="lead_magnet" value="BLDC Motor Life Estimation Worksheet">
          <input type="hidden" name="page_url" value="https://www.globescott.net/blog/bldc-motor-lifespan-how-long-do-they-last/">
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
        <h3 class="gsm-modal-title" style="color: #0b2545;">Your Life Estimation Worksheet is Ready!</h3>
        <p class="gsm-modal-subtitle" style="margin-bottom: 25px;">Thank you for registering. You can download the BLDC Motor Life Estimation Worksheet immediately below.</p>

        <a id="gsmDownloadLink" href="/wp-content/uploads/2026/12/bldc-motor-life-estimation-worksheet.pdf" class="gsm-submit-btn" style="text-decoration: none; display: inline-flex; justify-content: center; align-items: center; gap: 8px;" download>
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
