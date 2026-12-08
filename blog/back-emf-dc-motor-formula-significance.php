<?php
$current_page     = 'back-emf-dc-motor-formula-significance';
$canonical_path   = 'blog/back-emf-dc-motor-formula-significance/';
$page_title       = 'Back EMF in a DC Motor: Formula and Examples | Globe Scott Motors';
$meta_description = 'Back EMF explained: formula, speed relation and the Ke = Kt link, with a 24 V PMDC example showing starting current, why stalled motors burn and a bench test.';
$og_image         = 'https://www.globescott.net/wp-content/uploads/2026/12/back-emf-dc-motor-formula-significance.jpg';
$body_class       = 'post-template-default single single-post postid-2446 single-format-standard wpb-js-composer js-comp-ver-6.1 vc_responsive';

$extra_head_content = <<<'GSMJSONLD'
<script type="application/ld+json">
{
  "@context": "https://schema.org",
  "@graph": [
    {
      "@type": "BlogPosting",
      "@id": "https://www.globescott.net/blog/back-emf-dc-motor-formula-significance/#article",
      "isPartOf": {
        "@id": "https://www.globescott.net/blog/back-emf-dc-motor-formula-significance/"
      },
      "mainEntityOfPage": {
        "@id": "https://www.globescott.net/blog/back-emf-dc-motor-formula-significance/"
      },
      "headline": "Back EMF in a DC Motor: Formula, Significance and Worked Examples",
      "name": "Back EMF in a DC Motor: Formula, Significance and Worked Examples",
      "description": "Back EMF explained: formula, speed relation and the Ke = Kt link, with a 24 V PMDC example showing starting current, why stalled motors burn and a bench test.",
      "url": "https://www.globescott.net/blog/back-emf-dc-motor-formula-significance/",
      "datePublished": "2026-12-08",
      "dateModified": "2026-12-08",
      "inLanguage": "en-IN",
      "articleSection": "DC Motor Fundamentals, Motor Theory, Engineering",
      "keywords": "back emf, back emf of dc motor, back emf formula, back emf equation of dc motor, back emf and speed relation, back emf constant, back emf bldc, torque constant",
      "wordCount": 2783,
      "image": {
        "@id": "https://www.globescott.net/blog/back-emf-dc-motor-formula-significance/#primaryimage"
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
      "@id": "https://www.globescott.net/blog/back-emf-dc-motor-formula-significance/#primaryimage",
      "url": "https://www.globescott.net/wp-content/uploads/2026/12/back-emf-dc-motor-formula-significance.jpg",
      "contentUrl": "https://www.globescott.net/wp-content/uploads/2026/12/back-emf-dc-motor-formula-significance.jpg",
      "width": 1200,
      "height": 675,
      "caption": "Back EMF in a DC motor: the voltage the armature generates as it turns, which sets speed and limits current."
    },
    {
      "@type": "BreadcrumbList",
      "@id": "https://www.globescott.net/blog/back-emf-dc-motor-formula-significance/#breadcrumb",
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
          "name": "Back EMF in a DC Motor",
          "item": "https://www.globescott.net/blog/back-emf-dc-motor-formula-significance/"
        }
      ]
    },
    {
      "@type": "FAQPage",
      "@id": "https://www.globescott.net/blog/back-emf-dc-motor-formula-significance/#faq",
      "mainEntity": [
        {
          "@type": "Question",
          "name": "What is back EMF in a DC motor?",
          "acceptedAnswer": {
            "@type": "Answer",
            "text": "Back EMF is the voltage a DC motor generates as its armature turns in the magnetic field. By Lenz's law it opposes the applied voltage, so armature current equals supply voltage minus back EMF, divided by armature resistance. Back EMF is proportional to speed and flux, so it is zero at standstill and close to the supply voltage at no-load speed."
          }
        },
        {
          "@type": "Question",
          "name": "What is the formula for back EMF?",
          "acceptedAnswer": {
            "@type": "Answer",
            "text": "For a wound-field DC machine, Eb = PφZN / (60A), where P is the number of poles, φ the flux per pole, Z the number of armature conductors, N the speed in rpm and A the number of parallel paths. For a permanent magnet motor it reduces to Eb = Ke × ω. From the voltage equation, back EMF can also be found as Eb = V − Ia × Ra."
          }
        },
        {
          "@type": "Question",
          "name": "How are back EMF and speed related?",
          "acceptedAnswer": {
            "@type": "Answer",
            "text": "Back EMF is proportional to speed and flux, so speed is proportional to back EMF divided by flux: N ∝ (V − Ia × Ra) / φ. In a permanent magnet motor the flux is fixed, so speed rises almost in proportion to applied voltage and falls slightly as load current increases. In a wound-field motor, reducing the field flux increases speed."
          }
        },
        {
          "@type": "Question",
          "name": "Why is the starting current of a DC motor so high?",
          "acceptedAnswer": {
            "@type": "Answer",
            "text": "At the instant of starting the motor is not turning, so back EMF is zero and only the small armature resistance limits current. A 24 V motor with 0.3 Ω armature resistance would draw 80 A, ten times its 8 A rating. As speed builds, back EMF rises and current falls. Soft starters, current-limited controllers or starting resistors keep the inrush safe."
          }
        },
        {
          "@type": "Question",
          "name": "Are the back EMF constant and torque constant the same?",
          "acceptedAnswer": {
            "@type": "Answer",
            "text": "Yes, in SI units. Equating the power converted (Eb × Ia) with the mechanical power developed (T × ω) shows that Ke in V·s/rad equals Kt in Nm/A. A motor with Ke of 7.2 V per 1,000 rpm (0.0688 V·s/rad) has a torque constant of 0.0688 Nm/A. Datasheets differ only when they use different units."
          }
        },
        {
          "@type": "Question",
          "name": "How is back EMF used in BLDC motors?",
          "acceptedAnswer": {
            "@type": "Answer",
            "text": "Sensorless BLDC controllers use back EMF to find rotor position. In six-step drive one phase is unpowered at each step, and the controller detects when its back EMF crosses the mid-point reference; the next commutation follows about 30 electrical degrees later. There is no back EMF at standstill, so sensorless motors start open loop, which is why high-starting-torque applications use hall sensors."
          }
        }
      ]
    },
    {
      "@type": "WebPage",
      "@id": "https://www.globescott.net/blog/back-emf-dc-motor-formula-significance/",
      "url": "https://www.globescott.net/blog/back-emf-dc-motor-formula-significance/",
      "name": "Back EMF in a DC Motor: Formula and Examples | Globe Scott Motors",
      "description": "Back EMF explained: formula, speed relation and the Ke = Kt link, with a 24 V PMDC example showing starting current, why stalled motors burn and a bench test.",
      "inLanguage": "en-IN",
      "isPartOf": {
        "@id": "https://www.globescott.net/#website"
      },
      "breadcrumb": {
        "@id": "https://www.globescott.net/blog/back-emf-dc-motor-formula-significance/#breadcrumb"
      },
      "primaryImageOfPage": {
        "@id": "https://www.globescott.net/blog/back-emf-dc-motor-formula-significance/#primaryimage"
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
<h1>Back EMF in a DC Motor: Formula, Significance and Worked Examples</h1>
<nav aria-label="breadcrumb">
<ol class="breadcrumb justify-content-center"><li class="breadcrumb-item"><a class="home" href="/">Home</a></li><li class="breadcrumb-item"><a href="/blog/">Blog</a></li><li class="breadcrumb-item active" aria-current="page">Back EMF in a DC Motor</li></ol> </nav>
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
<article class="post-2446 post type-post status-publish format-standard has-post-thumbnail hentry category-motors category-engineering tag-back-emf tag-dc-motor-theory tag-motor-constants tag-pmdc-motors tag-bldc-motors tag-globe-scott-motors" id="post-2446">

<img alt="Back EMF in a DC motor explained with the formula, torque constant and a 24 V PMDC worked example" class="img-fluid full-thumb-img" src="/wp-content/uploads/2026/12/back-emf-dc-motor-formula-significance.jpg" width="1200" height="675" loading="eager" fetchpriority="high"/>

<div class="blog-meta-info mb-15">
<ul>
<li><i class="fa fa-user-o"></i>GLOBE SCOTT MOTORS</li>
<li><i aria-hidden="true" class="fa fa-area-chart"></i>DC Motors, Engineering Basics, Motor Theory</li>
<li><i class="fa fa-comment-o"></i>0 Comments</li>
</ul>
</div>

<div class="blog-inner-blog">

<p>Spin a DC motor by hand with a voltmeter across its terminals and the meter moves: the motor is generating. That voltage, called <strong>back EMF</strong> (counter-electromotive force), appears whenever a motor turns and opposes the supply. It explains why a motor draws a large current at start and a small one at speed, why its speed settles, and why a stalled motor burns.</p>

<p>This guide gives the back EMF formula, works a 24 V PMDC example from standstill to overload, shows how to measure the back EMF constant on the bench, and explains how BLDC controllers and brakes use back EMF. For the motor families themselves, see our overview of <a href="/blog/types-of-dc-motors-applications/">types of DC motors and their applications</a>.</p>

<div class="alert alert-info gsm-quick-summary" style="background-color: #f0f7fd; border-left: 4px solid #0056b3; padding: 15px; margin: 25px 0;">
<strong>Quick Summary:</strong> Back EMF is the voltage a motor generates as it turns, proportional to flux and speed: E<sub>b</sub> = P&phi;ZN/60A, or E<sub>b</sub> = K<sub>e</sub>&omega; for a permanent magnet motor. Armature current is (V &minus; E<sub>b</sub>)/R<sub>a</sub>: large at standstill, small at speed. Back EMF sets no-load speed, matches current to load and carries all the power converted (E<sub>b</sub> &times; I<sub>a</sub>). In SI units K<sub>e</sub> equals the torque constant K<sub>t</sub>, and you can measure it by spinning the motor as a generator.
</div>

<h2>What Is Back EMF? Lenz's Law in Plain Terms</h2>

<p>A conductor moving through a magnetic field has a voltage induced in it (Faraday's law, \( e = B l v \) per conductor). The armature conductors of a running motor are such conductors, and Lenz's law says their induced voltage opposes the change producing it: it pushes back against the supply.</p>

<p>Think of a motor as a generator connected to a voltage source. While the generated voltage is below the supply, current flows in and the machine motors; drive the shaft faster until it exceeds the supply and current reverses, so the machine generates.</p>

<hr/>

<h2>The Back EMF Formula and Equation of a DC Motor</h2>

<h3>Wound-Field Machines</h3>

<div class="gsm-equation">\[ E_b = \frac{P \, \phi \, Z \, N}{60 \, A} \]</div>

<p>\( P \) is the number of poles, \( \phi \) the flux per pole (Wb), \( Z \) the armature conductors, \( N \) the speed (rpm) and \( A \) the parallel paths (A = P for lap, 2 for wave windings). For a given machine, \( E_b \propto \phi N \).</p>

<p><strong>Textbook example.</strong> A 220 V, 4-pole shunt motor has a lap-wound armature with 540 conductors, 0.025 Wb per pole and 0.4 &Omega; armature resistance. At 30 A armature current:</p>

<div class="gsm-equation">\[ E_b = 220 - 30 \times 0.4 = 208\ \mathrm{V}, \qquad N = \frac{60 \, A \, E_b}{P \, \phi \, Z} = \frac{60 \times 4 \times 208}{4 \times 0.025 \times 540} \approx 924\ \mathrm{rpm} \]</div>

<h3>Permanent Magnet Motors</h3>

<p>In PMDC and BLDC motors the magnets fix the flux, so the constants collapse into one, the back EMF constant \( K_e \):</p>

<div class="gsm-equation">\[ E_b = K_e \, \omega, \qquad K_e = \frac{P \, \phi \, Z}{2 \pi A}, \qquad \omega = \frac{2 \pi N}{60} \]</div>

<p>Datasheets quote \( K_e \) in V&middot;s/rad or in volts per 1,000 rpm (V/krpm); 1 V/krpm = 0.009549 V&middot;s/rad.</p>

<h3>The Voltage Equation</h3>

<p>Supply voltage equals back EMF plus the armature resistance drop (in brushed motors, including a brush drop of the order of 1&ndash;2 V, folded into \( R_a \) here):</p>

<div class="gsm-equation">\[ V = E_b + I_a R_a \quad \Rightarrow \quad I_a = \frac{V - E_b}{R_a}, \qquad V I_a = E_b I_a + I_a^2 R_a \]</div>

<p>In the power balance, \( V I_a \) is input, \( I_a^2 R_a \) is copper loss and \( E_b I_a \) is the power converted to mechanical form, before friction and iron losses.</p>

<hr/>

<h2>Worked Example: A 24 V PMDC Motor from Standstill to Overload</h2>

<p>Assume a 24 V PMDC motor of roughly 150&ndash;200 W with:</p>

<ul>
<li>Armature resistance including brushes \( R_a \) = 0.3 &Omega;</li>
<li>Back EMF constant \( K_e \) = 0.06875 V&middot;s/rad (7.2 V/krpm), so \( K_t \) = 0.06875 Nm/A</li>
<li>No-load current 0.8 A (friction and iron loss); rated current 8 A</li>
</ul>

<div class="table-responsive">
<table class="table table-bordered table-hover" style="margin: 25px 0;">
<thead style="background-color: #0056b3; color: white;">
<tr><th>Condition</th><th>Speed</th><th>Back EMF</th><th>Current</th><th>Torque (K<sub>t</sub>I<sub>a</sub>)</th><th>Input Power</th><th>Copper Loss</th></tr>
</thead>
<tbody>
<tr><td><strong>Standstill (start or stall)</strong></td><td>0 rpm</td><td>0 V</td><td>80 A</td><td>5.50 Nm</td><td>1,920 W</td><td>1,920 W</td></tr>
<tr><td><strong>No load</strong></td><td>3,300 rpm</td><td>23.76 V</td><td>0.8 A</td><td>0.055 Nm</td><td>19.2 W</td><td>0.19 W</td></tr>
<tr><td><strong>Rated load</strong></td><td>3,000 rpm</td><td>21.6 V</td><td>8 A</td><td>0.55 Nm</td><td>192 W</td><td>19.2 W</td></tr>
<tr><td><strong>Overload</strong></td><td>2,833 rpm</td><td>20.4 V</td><td>12 A</td><td>0.825 Nm</td><td>288 W</td><td>43.2 W</td></tr>
</tbody>
</table>
</div>

<p>At rated load \( E_b I_a \) = 21.6 &times; 8 = 172.8 W, which equals \( T\omega \) = 0.55 &times; 314.2 = 172.8 W. About 0.055 Nm of that torque overcomes friction and iron loss, so roughly 0.495 Nm reaches the shaft.</p>

<h3>Starting Current vs Running Current</h3>

<p>At switch-on the rotor is stationary, so \( E_b = 0 \) and only 0.3 &Omega; limits the current:</p>

<div class="gsm-equation">\[ I_{start} = \frac{V}{R_a} = \frac{24}{0.3} = 80\ \mathrm{A} = 10 \times I_{rated} \]</div>

<p>As the motor accelerates, back EMF builds and current falls to what the load demands. Battery and cable resistance trim the real peak, but inrush of several times rated current is normal when switching directly on, hence soft-start ramps and current limits. If running current is higher than this predicts, our guide to <a href="/blog/dc-motor-high-current-draw-causes-solutions/">DC motor high current draw</a> lists the usual causes.</p>

<h3>Self-Regulation: How Back EMF Matches Current to Load</h3>

<p>Raise the load from 0.55 Nm to 0.825 Nm and the motor slows: back EMF falls from 21.6 V to 20.4 V, the drop across \( R_a \) rises from 2.4 V to 3.6 V, and current rises from 8 A to 12 A until torque meets the load at 2,833 rpm. No controller is involved.</p>

<hr/>

<h2>Significance of Back EMF in a DC Motor</h2>

<ul>
<li><strong>It limits current automatically:</strong> the motor draws only what the load needs.</li>
<li><strong>It sets no-load speed:</strong> with almost no current, \( \omega_0 \approx V/K_e \) = 24/0.06875 = 349 rad/s, about 3,330 rpm before friction.</li>
<li><strong>It makes energy conversion possible:</strong> mechanical power developed is \( E_b I_a \); a stalled motor converts nothing.</li>
<li><strong>It caps efficiency:</strong> efficiency cannot exceed \( E_b/V \), here 21.6/24 = 90 % at rated load before friction and iron loss.</li>
<li><strong>It reveals speed:</strong> drives estimate speed from voltage and current (IR compensation), and sensorless BLDC controllers find rotor position.</li>
</ul>

<h3>Back EMF and Speed Relation</h3>

<div class="gsm-equation">\[ N \propto \frac{E_b}{\phi} = \frac{V - I_a R_a}{\phi} \]</div>

<p>In a permanent magnet motor flux is fixed, so speed follows voltage; in a wound-field motor, weakening the field raises speed, as our guide to <a href="/blog/dc-motor-speed-control-methods-pwm/">DC motor speed control methods</a> explains. A motor running slow at normal voltage usually has extra load, a sagging supply or added resistance from worn brushes or poor joints; see our guide to a <a href="/blog/dc-motor-running-slow-causes-troubleshooting/">DC motor running slow</a>.</p>

<hr/>

<h2>Why Stalled and Overloaded Motors Overheat</h2>

<p>At stall, back EMF disappears: our motor draws 80 A and turns all 1,920 W into heat, 100 times its 19.2 W copper loss at rated load. Assume the armature holds about 0.3 kg of copper (specific heat 385 J/kg&middot;K) and, for a short event, ignore heat flowing away:</p>

<div class="gsm-equation">\[ \frac{dT}{dt} = \frac{1920}{0.3 \times 385} \approx 16.6\ \mathrm{K/s} \]</div>

<p>Rising 115 K, from 40 &deg;C to the 155 &deg;C Class F limit, takes roughly 7 seconds. Overload is slower but follows the same square law: at 12 A, torque is 1.5 times rated while copper loss is 2.25 times. Our guide to <a href="/blog/why-does-a-dc-motor-overheat-causes-and-fixes/">why a DC motor overheats</a> covers other causes.</p>

<div style="background: #fff3cd; border: 1px solid #ffeeba; padding: 15px; border-radius: 6px; margin: 20px 0;">
<strong>Field Rule of Thumb:</strong><br/>
High current with low speed means back EMF is missing. Before replacing a hot motor, measure current and speed together: current above nameplate with speed below it points to mechanical overload, jammed gearing or a dragging brake. Set the controller current limit and a stall trip so the motor cannot sit at standstill on full current.
</div>

<hr/>

<h2>Back EMF Constant (Ke) and Torque Constant (Kt)</h2>

<p>The coupling that generates voltage also produces torque. Equate power converted with power developed:</p>

<div class="gsm-equation">\[ E_b I_a = T \omega \;\Rightarrow\; K_e \, \omega \, I_a = K_t \, I_a \, \omega \;\Rightarrow\; K_e = K_t \]</div>

<p>In SI units (V&middot;s/rad and Nm/A) the two constants are numerically equal, so measuring one gives the other: 7.2 V/krpm &times; 0.009549 = 0.0688 Nm/A. Two cautions when reading datasheets:</p>

<ul>
<li>Mixed units hide the equality. K<sub>e</sub> in V/krpm and K<sub>t</sub> in kgf&middot;cm/A will not look equal until converted.</li>
<li>For BLDC motors, check whether K<sub>e</sub> is line-to-line or per phase, and peak or RMS; the conversions differ by factors of &radic;3 and &radic;2.</li>
</ul>

<hr/>

<h2>How to Measure Ke on the Bench</h2>

<p>A cordless drill, an optical tachometer and a multimeter are enough. Driven as a generator, the motor's open-circuit voltage is its back EMF.</p>

<ol>
<li><strong>Isolate and lock out.</strong> Disconnect the motor from its controller and supply and apply lock-out/tag-out. A motor driven as a generator puts voltage on its terminals: treat them as live.</li>
<li><strong>Couple the shaft.</strong> Clamp the motor and drive its shaft from the drill chuck through a short flexible coupling. Guard rotating parts.</li>
<li><strong>Connect the meter.</strong> DC volts across the armature; for a BLDC motor, an oscilloscope across two phase leads.</li>
<li><strong>Record three or more speeds,</strong> reading rpm with the optical tachometer on reflective tape.</li>
<li><strong>Calculate.</strong> Plot voltage against &omega;; the slope is K<sub>e</sub>. A line that misses zero by much points to a reading error.</li>
</ol>

<div class="table-responsive">
<table class="table table-bordered table-striped" style="margin: 20px 0;">
<thead>
<tr style="background-color: #212529; color: #fff;">
<th>Drill Speed</th><th>&omega; (rad/s)</th><th>Open-Circuit Voltage</th><th>K<sub>e</sub> (V&middot;s/rad)</th>
</tr>
</thead>
<tbody>
<tr><td>1,000 rpm</td><td>104.7</td><td>7.20 V</td><td>0.0688</td></tr>
<tr><td>1,500 rpm</td><td>157.1</td><td>10.80 V</td><td>0.0688</td></tr>
<tr><td>2,000 rpm</td><td>209.4</td><td>14.40 V</td><td>0.0688</td></tr>
</tbody>
</table>
</div>

<p><strong>Interpreting the result.</strong> Test at room temperature, since K<sub>e</sub> falls slightly as magnets warm, and compare with the datasheet or a known-good motor. A K<sub>e</sub> more than about 5 % low suggests magnets partly demagnetised by overheating or a severe current pulse; such a motor draws more current for the same torque.</p>

<p>On an oscilloscope, a BLDC motor's back EMF frequency also reveals its pole count: \( f = P N / 120 \) with P the number of poles, so an 8-pole motor at 1,500 rpm gives 100 Hz. Add an armature resistance measured by the volt-drop method from our guide on <a href="/blog/how-to-test-dc-motor-with-multimeter/">how to test a DC motor with a multimeter</a> and you have the full model: no-load speed V/K<sub>e</sub>, stall current V/R<sub>a</sub> and stall torque K<sub>t</sub>V/R<sub>a</sub>.</p>

<!-- In-Content Lead Magnet Callout Card -->
<div class="gsm-lead-magnet-callout" style="background: linear-gradient(135deg, #0b2545 0%, #134074 100%); color: #ffffff; border-radius: 10px; padding: 25px 30px; margin: 35px 0; box-shadow: 0 10px 25px rgba(11, 37, 69, 0.15); display: flex; flex-wrap: wrap; align-items: center; justify-content: space-between; gap: 20px;">
<div style="flex: 1 1 320px;">
<span style="display: inline-block; background: #eef4f8; color: #0b2545; font-size: 12px; font-weight: 700; text-transform: uppercase; letter-spacing: 0.8px; padding: 4px 10px; border-radius: 4px; margin-bottom: 10px;">&#9889; Free Engineering Resource</span>
<h3 style="color: #ffffff; margin: 0 0 8px 0; font-size: 22px; font-weight: 700;">Download the Motor Constant (Ke/Kt) Bench Measurement Sheet</h3>
<p style="color: #d0e1fd; font-size: 14.5px; margin: 0; line-height: 1.5;">A printable test sheet for measuring Ke, Kt and armature resistance on the bench, with a results table, unit conversions and fill-in formulas for no-load speed, stall current and stall torque.</p>
</div>
<div style="flex: 0 0 auto;">
<button type="button" onclick="openLeadMagnetModal()" class="btn" style="background: #ffaa00; color: #111; font-weight: 700; font-size: 15px; padding: 12px 24px; border-radius: 6px; border: none; cursor: pointer; display: inline-flex; align-items: center; gap: 8px; box-shadow: 0 4px 14px rgba(255, 170, 0, 0.35); transition: transform 0.2s, background 0.2s;">
<i class="fa fa-file-pdf-o" style="font-size: 17px;"></i> Download Free PDF
</button>
</div>
</div>

<hr/>

<h2>Back EMF in BLDC Motors: Zero-Crossing Detection</h2>

<p>A BLDC motor generates back EMF in each stator phase: trapezoidal in motors built for six-step drive, sinusoidal in motors built for field-oriented control.</p>

<p>In six-step drive, two phases conduct at a time and the third floats. The controller watches the floating phase: its back EMF crosses the mid-point voltage once per step, and the ideal commutation instant falls about 30 electrical degrees after that crossing, as Microchip's <a href="https://developerhelp.microchip.com/xwiki/bin/view/applications/motors/control-algorithms/bldc/sensorless-6-step/" target="_blank" rel="noopener">sensorless six-step control lesson</a> explains. Timing commutation from these zero crossings lets the motor run without hall sensors.</p>

<p>The limitation is again \( E_b = K_e \omega \). At standstill there is no back EMF to detect, and at very low speed it is too small to read reliably, so sensorless controllers start the motor open loop until back EMF is usable, as described in this <a href="https://www.digikey.com/en/articles/controlling-sensorless-bldc-motors-via-back-emf" target="_blank" rel="noopener">Digi-Key article on sensorless BLDC control</a>. That is why fans and pumps often go sensorless while traction and loads that start under full torque use hall sensors; our comparison of <a href="/blog/hall-sensor-vs-sensorless-bldc-motor/">hall sensor vs sensorless BLDC motors</a> covers the choice.</p>

<hr/>

<h2>Back EMF at Work in Braking</h2>

<h3>Regenerative Braking</h3>

<p>If an overhauling load, such as a vehicle descending a slope or a lowering hoist, drives our 24 V motor to 3,600 rpm, back EMF exceeds the supply:</p>

<div class="gsm-equation">\[ E_b = 0.06875 \times 377 = 25.9\ \mathrm{V}, \qquad I_a = \frac{24 - 25.9}{0.3} \approx -6.4\ \mathrm{A} \]</div>

<p>Current flows back into the supply: about 150 W returns to the battery with 0.44 Nm of braking torque. A diode-fed power supply cannot absorb it, so its bus voltage rises until a brake chopper or clamp dissipates the energy.</p>

<h3>Dynamic Braking and Plugging</h3>

<p>Disconnect the supply at 3,000 rpm and connect a 1.2 &Omega; resistor across the armature, and the motor becomes a loaded generator: \( I = 21.6/(0.3 + 1.2) = 14.4 \) A, a braking torque of about 0.99 Nm that fades with speed. Reversing the supply while running, called plugging, is far harsher because back EMF now adds to the supply: \( I = (24 + 21.6)/0.3 = 152 \) A, nearly twice the stall current. Reversing drives should stop the motor first or limit current electronically.</p>

<div style="background: #e8f4f8; border: 1px solid #bee5eb; padding: 15px; border-radius: 6px; margin: 20px 0;">
<strong>Design Guidance:</strong><br/>
When specifying a DC motor and controller, state the stall current (V/R<sub>a</sub>), the controller's current limit and ramp times, and whether the load can overhaul the motor. Those decide whether the controller needs a brake resistor, whether the motor survives a jam, and how long brushes and magnets last.
</div>

<hr/>


<h2>Frequently Asked Questions (FAQ)</h2>

<h3>Q1. What is back EMF in a DC motor?</h3>
<p><strong>Back EMF</strong> is the voltage a DC motor generates as its armature turns in the magnetic field. By Lenz's law it opposes the applied voltage, so armature current equals supply voltage minus back EMF, divided by armature resistance. Back EMF is proportional to speed and flux, so it is zero at standstill and close to the supply voltage at no-load speed.</p>

<h3>Q2. What is the formula for back EMF?</h3>
<p>For a wound-field DC machine, Eb = PφZN / (60A), where P is the number of poles, φ the flux per pole, Z the number of armature conductors, N the speed in rpm and A the number of parallel paths. For a permanent magnet motor it reduces to Eb = Ke × ω. From the voltage equation, back EMF can also be found as Eb = V − Ia × Ra.</p>

<h3>Q3. How are back EMF and speed related?</h3>
<p>Back EMF is proportional to speed and flux, so speed is proportional to back EMF divided by flux: N ∝ (V − Ia × Ra) / φ. In a permanent magnet motor the flux is fixed, so speed rises almost in proportion to applied voltage and falls slightly as load current increases. In a wound-field motor, reducing the field flux increases speed.</p>

<h3>Q4. Why is the starting current of a DC motor so high?</h3>
<p>At the instant of starting the motor is not turning, so back EMF is zero and only the small armature resistance limits current. A 24 V motor with 0.3 Ω armature resistance would draw 80 A, ten times its 8 A rating. As speed builds, back EMF rises and current falls. Soft starters, current-limited controllers or starting resistors keep the inrush safe.</p>

<h3>Q5. Are the back EMF constant and torque constant the same?</h3>
<p>Yes, in SI units. Equating the power converted (Eb × Ia) with the mechanical power developed (T × ω) shows that Ke in V·s/rad equals Kt in Nm/A. A motor with Ke of 7.2 V per 1,000 rpm (0.0688 V·s/rad) has a torque constant of 0.0688 Nm/A. Datasheets differ only when they use different units.</p>

<h3>Q6. How is back EMF used in BLDC motors?</h3>
<p>Sensorless BLDC controllers use back EMF to find rotor position. In six-step drive one phase is unpowered at each step, and the controller detects when its back EMF crosses the mid-point reference; the next commutation follows about 30 electrical degrees later. There is no back EMF at standstill, so sensorless motors start open loop, which is why high-starting-torque applications use hall sensors.</p>
<hr/>

<h2>Conclusion: Why Back EMF Matters When You Specify a Motor</h2>

<p>Back EMF links a motor's electrical and mechanical sides. It sets no-load speed, limits running current, carries every watt of mechanical power and makes stall the most dangerous operating point. Knowing K<sub>e</sub> and R<sub>a</sub> lets you predict starting current, speed droop, stall torque and braking current before a prototype is built.</p>

<p>Globe Scott's surge and hi-pot tested <a href="/products-pmdc-motors/">PMDC motors</a> run from 12 V to 220 V DC. For motor constants or torque&ndash;speed data, ask through our <a href="/contact-us/">engineering enquiry page</a>.</p>

<div class="wp-block-columns are-vertically-aligned-center mr-top" style="background: #f8f9fa; border: 1px solid #dee2e6; border-radius: 8px; padding: 25px; margin: 30px 0;">
<div class="wp-block-column is-vertically-aligned-center" style="flex-basis:66.66%">
<h3 class="has-text-align-center" style="margin-top: 0;"><strong>Need Motor Constants or a Torque&ndash;Speed Check for Your Design?</strong></h3>
<p style="margin-bottom: 0;">Send us your supply voltage, load torque and speed, starting conditions, duty cycle and controller details. Globe Scott engineers will suggest a PMDC or BLDC motor and check starting current, stall torque and braking for your application.</p>
</div>
<div class="wp-block-column is-vertically-aligned-center text-center" style="flex-basis:33.33%">
<div class="wp-block-buttons">
<div class="wp-block-button is-style-outline cubutton"><a class="wp-block-button__link has-black-color has-white-background-color has-text-color has-background" href="/contact-us/" style="font-weight: 700; padding: 12px 24px; border: 2px solid #0056b3; background-color: #0056b3; color: white;">Consult Our Engineers</a></div>
</div>
</div>
</div>

<div class="tags-list">
<strong>Tags:</strong> Back EMF, DC Motor Theory, Motor Constants, PMDC Motors, BLDC Motors, Globe Scott Motors
</div>

</div>
</article>

<div class="post-navigation">
<div class="row no-gutters">
<div class="col-md-6">
<div class="post-previous">
<a class="single-post-nav" href="/blog/types-of-dc-motors-applications/">
<h4 class="post-title">Types of DC Motors and Their Applications: A Practical Selection Guide</h4>
<h3 class="post-nav-title icon-left"><i class="fa fa-long-arrow-left"></i> Previous Post</h3>
</a>
</div>
</div>
<div class="col-md-6">
<div class="post-next">
<a class="single-post-nav" href="/blog/how-to-test-dc-motor-with-multimeter/">
<h4 class="post-title">How to Test a DC Motor with a Multimeter: Step-by-Step Guide</h4>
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
<li><a href="/blog/types-of-dc-motors-applications/">Types of DC Motors and Their Applications</a></li>
<li><a href="/blog/dc-motor-speed-control-methods-pwm/">DC Motor Speed Control Methods and PWM</a></li>
<li><a href="/blog/how-to-test-dc-motor-with-multimeter/">How to Test a DC Motor with a Multimeter</a></li>
<li><a href="/blog/dc-motor-high-current-draw-causes-solutions/">DC Motor High Current Draw: Causes &amp; Fixes</a></li>
<li><a href="/blog/why-does-a-dc-motor-overheat-causes-and-fixes/">Why Does a DC Motor Overheat?</a></li>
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
          <span class="gsm-badge"><i class="fa fa-file-text-o"></i> Free Test Sheet</span>
          <h3 id="gsmModalTitle" class="gsm-modal-title">Motor Constant (Ke/Kt) Bench Measurement Sheet</h3>
          <p class="gsm-modal-subtitle">Measure a DC motor's back EMF constant, torque constant and armature resistance with a drill, a tachometer and a multimeter, then predict its speed and stall behaviour.</p>
        </div>

        <ul class="gsm-modal-perks">
          <li><i class="fa fa-check-circle"></i> <span><strong>Step-by-Step Bench Method:</strong> Drill-driven generator test with isolation and set-up checks</span></li>
          <li><i class="fa fa-check-circle"></i> <span><strong>Results Table:</strong> Record voltage and speed at five points and calculate Ke and Kt</span></li>
          <li><i class="fa fa-check-circle"></i> <span><strong>Derived Values:</strong> No-load speed, stall current and stall torque from Ke and Ra</span></li>
        </ul>

        <form id="gsmLeadMagnetForm" accept-charset="UTF-8" action="https://app.formester.com/forms/4YfTiyKIi/submissions" method="POST" onsubmit="handleLeadMagnetSubmit(event)" novalidate>
          <input type="hidden" name="source" value="Back EMF DC Motor Lead Magnet">
          <input type="hidden" name="lead_magnet" value="Motor Constant (Ke/Kt) Bench Measurement Sheet">
          <input type="hidden" name="page_url" value="https://www.globescott.net/blog/back-emf-dc-motor-formula-significance/">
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
        <h3 class="gsm-modal-title" style="color: #0b2545;">Your Ke/Kt Bench Measurement Sheet is Ready!</h3>
        <p class="gsm-modal-subtitle" style="margin-bottom: 25px;">Thank you for registering. You can download the Motor Constant (Ke/Kt) Bench Measurement Sheet immediately below.</p>

        <a id="gsmDownloadLink" href="/wp-content/uploads/2026/12/motor-constant-ke-kt-measurement-sheet.pdf" class="gsm-submit-btn" style="text-decoration: none; display: inline-flex; justify-content: center; align-items: center; gap: 8px;" download>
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
