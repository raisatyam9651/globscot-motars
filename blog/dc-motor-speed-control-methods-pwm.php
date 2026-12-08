<?php
$current_page     = 'dc-motor-speed-control-methods-pwm';
$canonical_path   = 'blog/dc-motor-speed-control-methods-pwm/';
$page_title       = 'DC Motor Speed Control Methods and PWM Guide | Globe Scott Motors';
$meta_description = 'Compare DC motor speed control methods: resistor, armature voltage, field weakening, PWM and SCR drives, with worked examples and PWM frequency advice.';
$og_image         = 'https://www.globescott.net/wp-content/uploads/2026/12/dc-motor-speed-control-methods-pwm.jpg';
$body_class       = 'post-template-default single single-post postid-2450 single-format-standard wpb-js-composer js-comp-ver-6.1 vc_responsive';

$extra_head_content = <<<'GSMJSONLD'
<script type="application/ld+json">
{
  "@context": "https://schema.org",
  "@graph": [
    {
      "@type": "BlogPosting",
      "@id": "https://www.globescott.net/blog/dc-motor-speed-control-methods-pwm/#article",
      "isPartOf": {
        "@id": "https://www.globescott.net/blog/dc-motor-speed-control-methods-pwm/"
      },
      "mainEntityOfPage": {
        "@id": "https://www.globescott.net/blog/dc-motor-speed-control-methods-pwm/"
      },
      "headline": "DC Motor Speed Control Methods: Voltage, PWM, Field and Closed-Loop Control",
      "name": "DC Motor Speed Control Methods: Voltage, PWM, Field and Closed-Loop Control",
      "description": "Compare DC motor speed control methods: resistor, armature voltage, field weakening, PWM and SCR drives, with worked examples and PWM frequency advice.",
      "url": "https://www.globescott.net/blog/dc-motor-speed-control-methods-pwm/",
      "datePublished": "2026-12-08",
      "dateModified": "2026-12-08",
      "inLanguage": "en-IN",
      "articleSection": "DC Motor Fundamentals, Motor Control, Engineering",
      "keywords": "dc motor speed control methods, dc motor speed control using pwm, dc motor speed controller 12v, speed control of dc shunt motor, pwm frequency for dc motor, closed loop speed control, dc motor speed controller price",
      "wordCount": 2773,
      "image": {
        "@id": "https://www.globescott.net/blog/dc-motor-speed-control-methods-pwm/#primaryimage"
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
      "@id": "https://www.globescott.net/blog/dc-motor-speed-control-methods-pwm/#primaryimage",
      "url": "https://www.globescott.net/wp-content/uploads/2026/12/dc-motor-speed-control-methods-pwm.jpg",
      "contentUrl": "https://www.globescott.net/wp-content/uploads/2026/12/dc-motor-speed-control-methods-pwm.jpg",
      "width": 1200,
      "height": 675,
      "caption": "DC motor speed control methods compared: armature voltage, PWM choppers, field weakening, SCR drives and closed-loop feedback."
    },
    {
      "@type": "BreadcrumbList",
      "@id": "https://www.globescott.net/blog/dc-motor-speed-control-methods-pwm/#breadcrumb",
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
          "name": "DC Motor Speed Control Methods",
          "item": "https://www.globescott.net/blog/dc-motor-speed-control-methods-pwm/"
        }
      ]
    },
    {
      "@type": "FAQPage",
      "@id": "https://www.globescott.net/blog/dc-motor-speed-control-methods-pwm/#faq",
      "mainEntity": [
        {
          "@type": "Question",
          "name": "What are the methods of speed control of a DC motor?",
          "acceptedAnswer": {
            "@type": "Answer",
            "text": "DC motor speed can be controlled by varying armature voltage, by adding resistance in the armature circuit, or by weakening the field flux in wound-field motors. Armature voltage control, now done with PWM choppers or SCR drives, covers zero to base speed efficiently. Field weakening gives speed above base speed. Resistance control works but wastes energy. Any method can be combined with closed-loop feedback."
          }
        },
        {
          "@type": "Question",
          "name": "How does PWM control the speed of a DC motor?",
          "acceptedAnswer": {
            "@type": "Answer",
            "text": "A PWM controller switches the supply on and off at a fixed frequency and varies the fraction of each period the switch is on, called the duty cycle. Motor inductance smooths the current, so the motor responds to the average voltage: duty cycle times supply voltage. The switch is fully on or fully off, so little power is lost at any speed."
          }
        },
        {
          "@type": "Question",
          "name": "What PWM frequency should I use for a DC motor?",
          "acceptedAnswer": {
            "@type": "Answer",
            "text": "For small and medium PMDC motors, around 20 kHz is a common choice because it is at the limit of human hearing and keeps ripple low. Lower frequencies increase ripple, heating and audible whine; higher ones raise switching losses. Low-inductance and coreless motors need higher frequencies, while large high-voltage motors can use lower ones."
          }
        },
        {
          "@type": "Question",
          "name": "How is the speed of a DC shunt motor controlled?",
          "acceptedAnswer": {
            "@type": "Answer",
            "text": "Below base speed, a DC shunt motor is controlled by varying armature voltage with the field at full strength, which keeps full torque available. Above base speed, the armature is held at rated voltage and field current is reduced, raising speed while torque capability falls, so power stays roughly constant. Adding armature resistance also reduces speed but wastes energy and holds speed poorly."
          }
        },
        {
          "@type": "Question",
          "name": "What is the difference between open-loop and closed-loop speed control?",
          "acceptedAnswer": {
            "@type": "Answer",
            "text": "Open-loop control sets the voltage and accepts the speed the motor settles at, which falls as load rises. Closed-loop control measures or estimates speed and adjusts the output to hold the set point. IR compensation is the cheapest and least accurate method, tachogenerators and hall sensors give direct speed feedback, and encoders are the most accurate and also give position."
          }
        },
        {
          "@type": "Question",
          "name": "How much does a DC motor speed controller cost in India?",
          "acceptedAnswer": {
            "@type": "Answer",
            "text": "Prices depend on voltage, current rating and features. IndiaMART listings checked in December 2026 showed open-frame PWM modules from under ₹50 for 2 A boards to around ₹700 for 40 A boards. Enclosed industrial controllers with current limit, ramps, reversing, braking and feedback inputs cost more and are usually quoted on request, so compare them on specification as well as price."
          }
        }
      ]
    },
    {
      "@type": "WebPage",
      "@id": "https://www.globescott.net/blog/dc-motor-speed-control-methods-pwm/",
      "url": "https://www.globescott.net/blog/dc-motor-speed-control-methods-pwm/",
      "name": "DC Motor Speed Control Methods and PWM Guide | Globe Scott Motors",
      "description": "Compare DC motor speed control methods: resistor, armature voltage, field weakening, PWM and SCR drives, with worked examples and PWM frequency advice.",
      "inLanguage": "en-IN",
      "isPartOf": {
        "@id": "https://www.globescott.net/#website"
      },
      "breadcrumb": {
        "@id": "https://www.globescott.net/blog/dc-motor-speed-control-methods-pwm/#breadcrumb"
      },
      "primaryImageOfPage": {
        "@id": "https://www.globescott.net/blog/dc-motor-speed-control-methods-pwm/#primaryimage"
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
<h1>DC Motor Speed Control Methods: Voltage, PWM, Field and Closed-Loop Control</h1>
<nav aria-label="breadcrumb">
<ol class="breadcrumb justify-content-center"><li class="breadcrumb-item"><a class="home" href="/">Home</a></li><li class="breadcrumb-item"><a href="/blog/">Blog</a></li><li class="breadcrumb-item active" aria-current="page">DC Motor Speed Control Methods</li></ol> </nav>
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
<article class="post-2450 post type-post status-publish format-standard has-post-thumbnail hentry category-motors category-engineering tag-dc-motor-speed-control tag-pwm tag-scr-drive tag-closed-loop-control tag-pmdc-motors tag-globe-scott-motors" id="post-2450">

<img alt="DC motor speed control methods: PWM controller, SCR drive and closed-loop feedback on a PMDC motor test bench" class="img-fluid full-thumb-img" src="/wp-content/uploads/2026/12/dc-motor-speed-control-methods-pwm.jpg" width="1200" height="675" loading="eager" fetchpriority="high"/>

<div class="blog-meta-info mb-15">
<ul>
<li><i class="fa fa-user-o"></i>GLOBE SCOTT MOTORS</li>
<li><i aria-hidden="true" class="fa fa-area-chart"></i>DC Motors, Motor Control, Engineering Basics</li>
<li><i class="fa fa-comment-o"></i>0 Comments</li>
</ul>
</div>

<div class="blog-inner-blog">

<p>Every DC motor speed controller, from a hobby PWM board to a 180 V thyristor drive, adjusts one of three quantities: armature voltage, armature circuit resistance or field flux. The <strong>DC motor speed control methods</strong> taught in textbooks are variations on those three, and modern drives add feedback.</p>

<p>This guide connects them to what runs on 12&ndash;220 V machines today (PWM choppers, SCR drives and closed-loop control), with worked examples on a 24 V PMDC motor, PWM frequency guidance and a controller buying checklist.</p>

<div class="alert alert-info gsm-quick-summary" style="background-color: #f0f7fd; border-left: 4px solid #0056b3; padding: 15px; margin: 25px 0;">
<strong>Quick Summary:</strong> Speed follows N &prop; (V &minus; I<sub>a</sub>R<sub>a</sub>)/&phi;. Below base speed, vary armature voltage with a PWM chopper (DC supplies) or SCR drive (AC mains); series resistance also works but wastes energy and holds speed poorly. Above base speed, wound-field motors can be field-weakened; permanent magnet motors cannot. Use a PWM frequency around 20 kHz for small motors, and add feedback where speed must hold under changing load.
</div>

<h2>The Speed Equation Behind Every Method</h2>

<div class="gsm-equation">\[ N = \frac{V - I_a R_a}{K \phi} \]</div>

<ul>
<li><strong>Armature voltage V:</strong> changes speed in proportion at any load, up to rated voltage (base speed).</li>
<li><strong>Armature circuit resistance:</strong> extra resistance increases the drop, so speed falls, but only when current flows.</li>
<li><strong>Flux &phi;:</strong> reducing field current raises speed above base speed; possible only where the field is a winding.</li>
</ul>

<p>The examples below use the 24 V PMDC motor from our article on <a href="/blog/back-emf-dc-motor-formula-significance/">back EMF in a DC motor</a>: R<sub>a</sub> = 0.3 &Omega; including brushes, K<sub>e</sub> = K<sub>t</sub> = 0.06875 (7.2 V/krpm), 3,000 rpm at its rated 8 A and 3,300 rpm at no load.</p>

<hr/>

<h2>Armature Resistance vs Armature Voltage Control</h2>

<h3>Why Resistor Control Wastes Energy</h3>

<p>A conveyor needs 1,500 rpm at the rated 8 A load. Back EMF at 1,500 rpm is 0.06875 &times; 157.1 = 10.8 V, so the motor terminals need 10.8 + 8 &times; 0.3 = 13.2 V. With a series resistor on a 24 V supply:</p>

<div class="gsm-equation">\[ R_{ext} = \frac{24 - 13.2}{8} = 1.35\ \Omega, \qquad P_R = 8^2 \times 1.35 = 86.4\ \mathrm{W} \]</div>

<p>The resistor burns 86.4 W, the same as the 86.4 W the motor converts to mechanical power (\( E_b I_a \) = 10.8 &times; 8). The supply still delivers 24 &times; 8 = 192 W, so electromechanical efficiency is 45 %. Speed holding is poor too: if the load falls to 4 A, the resistor drop halves and the motor speeds up:</p>

<div class="gsm-equation">\[ N = \frac{24 - 4 \times (1.35 + 0.3)}{0.06875} \times \frac{60}{2\pi} \approx 2{,}417\ \mathrm{rpm} \]</div>

<h3>Armature Voltage Control</h3>

<p>Feed the motor 13.2 V directly and it reaches 1,500 rpm with no resistor loss; at 4 A it rises only to about 1,667 rpm, because the droop comes from R<sub>a</sub> alone. Variable voltage once came from a Ward&ndash;Leonard motor&ndash;generator set, which gave smooth four-quadrant control but needed three full-size machines. Today it comes from a PWM chopper or an SCR bridge.</p>

<div class="table-responsive">
<table class="table table-bordered table-hover" style="margin: 25px 0;">
<thead style="background-color: #0056b3; color: white;">
<tr><th>At 1,500 rpm, 8 A load</th><th>Series Resistor</th><th>PWM Chopper (D = 0.55)</th></tr>
</thead>
<tbody>
<tr><td><strong>Voltage at motor terminals</strong></td><td>13.2 V</td><td>13.2 V average</td></tr>
<tr><td><strong>Average supply current</strong></td><td>8 A</td><td>4.4 A</td></tr>
<tr><td><strong>Supply power</strong></td><td>192 W</td><td>About 106 W plus a few watts of switching and conduction loss</td></tr>
<tr><td><strong>Loss in the speed controller</strong></td><td>86.4 W</td><td>A few watts</td></tr>
<tr><td><strong>Mechanical power developed</strong></td><td>86.4 W</td><td>86.4 W</td></tr>
<tr><td><strong>Speed if load falls to 4 A</strong></td><td>2,417 rpm</td><td>1,667 rpm</td></tr>
</tbody>
</table>
</div>

<hr/>

<h2>Field Weakening and Speed Control of a DC Shunt Motor</h2>

<p>In a shunt or separately excited motor, weaker field flux makes speed rise to keep back EMF near the supply. For the 220 V shunt motor in our back EMF article (4-pole, lap wound, 540 conductors) at 30 A and 208 V back EMF:</p>

<div class="gsm-equation">\[ \phi = 0.025\ \mathrm{Wb} \Rightarrow N \approx 924\ \mathrm{rpm}; \qquad \phi = 0.020\ \mathrm{Wb} \Rightarrow N = \frac{60 \times 4 \times 208}{4 \times 0.020 \times 540} \approx 1{,}156\ \mathrm{rpm} \]</div>

<p>Speed rises 25 % while torque at the same armature current falls 20 % (\( T \propto \phi I_a \)), so power stays roughly constant: useful for spindles and winders. Commutation and mechanical speed rating set the limit. Never open the field of a running motor; it overspeeds on residual flux, so drives include a field-failure trip. Speed control of a DC shunt motor therefore uses:</p>

<ul>
<li><strong>Below base speed:</strong> vary armature voltage with full field (constant torque region).</li>
<li><strong>Above base speed:</strong> hold rated armature voltage and weaken the field (constant power region).</li>
<li><strong>Armature resistance:</strong> simple but wasteful; small or legacy drives only.</li>
</ul>

<p><strong>Why PM motors cannot field-weaken:</strong> magnets fix the flux, so supply voltage sets top speed. BLDC and PMSM drives with field-oriented control can mimic field weakening by injecting current that opposes the magnet flux, within voltage and demagnetisation limits.</p>

<hr/>

<h2>DC Motor Speed Control Using PWM</h2>

<p>A PWM chopper switches the full supply on and off thousands of times a second. The armature inductance smooths the current, and the motor responds to the average voltage:</p>

<div class="gsm-equation">\[ V_{avg} = D \times V_s, \qquad D = \frac{t_{on}}{T_{PWM}} \]</div>

<p>For 1,500 rpm, D = 13.2/24 = 0.55. A single MOSFET with a freewheeling diode drives one direction; an H-bridge adds reversing and braking (see <a href="/blog/how-to-reverse-dc-motor-direction-wiring/">how to reverse DC motor direction</a>). The switch is fully on or off, so its losses stay small at every speed. Our <a href="/products-pmdc-motors/">PMDC motors</a> can be supplied with matched PWM controllers taking a potentiometer, 0&ndash;10 V or digital speed reference.</p>

<h3>PWM Frequency for a DC Motor</h3>

<p>Current rises while the switch is on and decays while off. For continuous current, the peak-to-peak ripple is approximately:</p>

<div class="gsm-equation">\[ \Delta I_{pp} \approx \frac{V_s \, D \, (1 - D)}{L \, f}, \qquad \Delta I_{pp,\max} = \frac{V_s}{4 L f}\ \ \text{at}\ D = 0.5 \]</div>

<p>Assuming our motor has 0.5 mH of armature inductance, at D = 0.55 and 8 A average:</p>

<div class="table-responsive">
<table class="table table-bordered table-striped" style="margin: 20px 0;">
<thead>
<tr style="background-color: #212529; color: #fff;">
<th>PWM Frequency</th><th>Ripple &Delta;I (p-p)</th><th>RMS Current</th><th>Extra Copper Loss</th><th>Audible?</th>
</tr>
</thead>
<tbody>
<tr><td>1 kHz</td><td>11.9 A</td><td>8.70 A</td><td>+18 %</td><td>Yes, loud whine</td></tr>
<tr><td>5 kHz</td><td>2.4 A</td><td>8.03 A</td><td>+0.7 %</td><td>Yes</td></tr>
<tr><td>20 kHz</td><td>0.6 A</td><td>8.00 A</td><td>+0.05 %</td><td>At the limit of human hearing</td></tr>
</tbody>
</table>
</div>

<p>RMS current follows \( I_{rms}^2 = I_{avg}^2 + \Delta I_{pp}^2 / 12 \) for triangular ripple. Three factors set the choice:</p>

<ul>
<li><strong>Audible noise:</strong> ripple vibrates the armature at the PWM frequency. A Machine Design article on <a href="https://www.machinedesign.com/materials/article/21125511/controlling-brushed-dc-motors-using-pwm" target="_blank" rel="noopener">controlling brushed DC motors with PWM</a> recommends staying above human hearing, above 20 kHz, and notes that ripple peaks at 50 % duty.</li>
<li><strong>Switching loss</strong> rises with frequency. With 100 ns rise and fall times, a MOSFET switching 8 A at 24 V loses about \( \tfrac{1}{2} \times 24 \times 8 \times 200\,\mathrm{ns} \times 20\,\mathrm{kHz} \approx 0.4 \) W; at 180&ndash;310 V with IGBTs it becomes a constraint, so larger drives switch more slowly.</li>
<li><strong>Motor inductance:</strong> ripple scales with 1/L, so coreless motors need higher frequencies or a choke, while large 180 V motors tolerate lower ones.</li>
</ul>

<h3>Form Factor and Motor Heating</h3>

<p>Torque follows average current, but copper loss follows the square of RMS current. Their ratio is the form factor:</p>

<div class="gsm-equation">\[ FF = \frac{I_{rms}}{I_{avg}}, \qquad P_{cu} = FF^2 \times I_{avg}^2 R_a \]</div>

<p>At 1 kHz, FF is about 1.09 and copper loss rises 18 % for the same torque. A motor running hot on a new controller, or <a href="/blog/dc-motor-speed-fluctuation-solutions/">speed fluctuating</a> at low settings, should prompt a look at the drive waveform.</p>

<!-- In-Content Lead Magnet Callout Card -->
<div class="gsm-lead-magnet-callout" style="background: linear-gradient(135deg, #0b2545 0%, #134074 100%); color: #ffffff; border-radius: 10px; padding: 25px 30px; margin: 35px 0; box-shadow: 0 10px 25px rgba(11, 37, 69, 0.15); display: flex; flex-wrap: wrap; align-items: center; justify-content: space-between; gap: 20px;">
<div style="flex: 1 1 320px;">
<span style="display: inline-block; background: #eef4f8; color: #0b2545; font-size: 12px; font-weight: 700; text-transform: uppercase; letter-spacing: 0.8px; padding: 4px 10px; border-radius: 4px; margin-bottom: 10px;">&#9889; Free Engineering Resource</span>
<h3 style="color: #ffffff; margin: 0 0 8px 0; font-size: 22px; font-weight: 700;">Download the DC Speed Controller Specification Checklist</h3>
<p style="color: #d0e1fd; font-size: 14.5px; margin: 0; line-height: 1.5;">A printable checklist for specifying a DC motor speed controller: supply and motor data, current limit, PWM frequency, ramps, reversing, braking, feedback and derating for Indian conditions.</p>
</div>
<div style="flex: 0 0 auto;">
<button type="button" onclick="openLeadMagnetModal()" class="btn" style="background: #ffaa00; color: #111; font-weight: 700; font-size: 15px; padding: 12px 24px; border-radius: 6px; border: none; cursor: pointer; display: inline-flex; align-items: center; gap: 8px; box-shadow: 0 4px 14px rgba(255, 170, 0, 0.35); transition: transform 0.2s, background 0.2s;">
<i class="fa fa-file-pdf-o" style="font-size: 17px;"></i> Download Free PDF
</button>
</div>
</div>

<hr/>

<h2>SCR (Thyristor) Drives for 180 V DC Motors</h2>

<p>On 230 V single-phase mains, the simplest variable DC source is a thyristor (SCR) bridge. Delaying the firing angle \( \alpha \) reduces the average output; for a fully controlled single-phase bridge in continuous conduction:</p>

<div class="gsm-equation">\[ V_{dc} = \frac{2\sqrt{2}}{\pi} V_{rms} \cos\alpha = 0.9 \times 230 \times \cos\alpha \approx 207 \cos\alpha \]</div>

<p>The maximum average output from 230 V is about 207 V, which is why 180 V armature motors pair with single-phase SCR drives. Reaching 180 V needs a firing angle of about 30&deg;, leaving headroom for a 10 % supply sag (207 &times; 0.9 &asymp; 186 V).</p>

<p>The trade-off is current quality. An SCR bridge delivers current pulses at 100 Hz (twice the 50 Hz mains), so form factor is higher than with fast PWM, especially at low speed where conduction can become discontinuous. At a form factor of 1.3, copper loss is 1.69 times that on pure DC, so motors for SCR drives must be rated for it, and a smoothing choke is often added. A PWM drive on rectified mains, with a DC bus of roughly 310 V, gives near-DC current instead. Our PMDC range includes 110, 180 and 220 V DC windings for mains-fed machines.</p>

<hr/>

<h2>Open-Loop vs Closed-Loop Speed Control</h2>

<p>An open-loop drive sets voltage and accepts the resulting speed, so speed regulation, (no-load speed &minus; full-load speed) &divide; full-load speed, is a property of the motor: 10 % for our 24 V motor. Closed-loop drives reduce it in three ways, outlined in Machine Design's <a href="https://www.machinedesign.com/automation-iiot/article/21827763/getting-to-know-dc" target="_blank" rel="noopener">primer on DC drives</a>.</p>

<h3>IR Compensation</h3>

<p>The drive raises its output by \( I_a \times R_{comp} \) to cancel the resistive droop: with R<sub>comp</sub> = 0.3 &Omega; it adds 2.4 V at 8 A, without a sensor. Copper resistance rises about 0.39 % per &deg;C, so an armature warming from 25 &deg;C to 100 &deg;C gains about 29 % resistance and part of the droop returns. Over-compensation makes speed rise with load and can destabilise the drive.</p>

<h3>Tachogenerator Feedback</h3>

<p>A shaft-mounted tachogenerator gives a voltage proportional to speed; a PI controller compares it with the set point and removes droop from load, supply and temperature changes.</p>

<h3>Encoder and Hall Feedback</h3>

<p>An incremental encoder gives pulses at a rate proportional to speed and also provides position, which helps at low rpm and in positioning; see our <a href="/blog/motor-position-control-selection-guide/">motor position control selection guide</a>. In BLDC motors, the hall sensors used for commutation also give a coarser speed signal that suits most speed loops.</p>

<p>A fast inner current loop sits inside the speed loop, limiting current during acceleration, jams and stall (our 24 V motor would draw 80 A stalled). A closed-loop motor still below set speed usually means the drive is at its current or voltage limit; see our guide to a <a href="/blog/dc-motor-running-slow-causes-troubleshooting/">DC motor running slow</a>.</p>

<div style="background: #fff3cd; border: 1px solid #ffeeba; padding: 15px; border-radius: 6px; margin: 20px 0;">
<strong>Field Rule of Thumb:</strong><br/>
Use open-loop PWM where a speed change of around 10 % with load is acceptable, as on fans, pumps and simple conveyors. Add IR compensation for moderate accuracy at low cost, a tacho or encoder where speed must hold under changing load, and an encoder whenever position matters.
</div>

<hr/>

<h2>Comparison Table of DC Motor Speed Control Methods</h2>

<div class="table-responsive">
<table class="table table-bordered table-striped" style="margin: 20px 0;">
<thead>
<tr style="background-color: #212529; color: #fff;">
<th>Method</th><th>Speed Range</th><th>Efficiency</th><th>Speed Holding</th><th>Motor Types</th><th>Typical Use Today</th>
</tr>
</thead>
<tbody>
<tr><td><strong>Armature resistance</strong></td><td>Below base, coarse</td><td>Poor; loss grows as speed falls</td><td>Poor</td><td>Any brushed DC</td><td>Legacy cranes, simple drives</td></tr>
<tr><td><strong>Ward&ndash;Leonard (M&ndash;G set)</strong></td><td>Wide, four-quadrant</td><td>Moderate; three machines</td><td>Good</td><td>Separately excited</td><td>Legacy mills, winders, lifts</td></tr>
<tr><td><strong>Field weakening</strong></td><td>Above base speed</td><td>Good</td><td>Moderate</td><td>Shunt, separately excited, compound</td><td>Spindles, winders</td></tr>
<tr><td><strong>SCR drive</strong></td><td>Zero to base</td><td>Good</td><td>Good with IR compensation or tacho</td><td>180 V brushed DC on 230 V mains</td><td>Extruders, mixers, conveyors</td></tr>
<tr><td><strong>PWM chopper</strong></td><td>Zero to base</td><td>High</td><td>Good with feedback</td><td>PMDC and wound-field, 12&ndash;220 V</td><td>Battery vehicles, AGVs, actuators, pumps</td></tr>
<tr><td><strong>BLDC controller</strong></td><td>Wide</td><td>High</td><td>Very good with hall or encoder</td><td>BLDC</td><td>Fans, e-mobility, AGVs, solar pumps</td></tr>
</tbody>
</table>
</div>

<h3>BLDC Speed Control: A Short Note</h3>

<p>A BLDC controller commutates the phases using hall sensors or back EMF and varies PWM duty to set voltage and speed, so the speed loop sees a PMDC-like motor with \( N \approx V/K_e \). Sensorless drives need a minimum speed to read back EMF, so low-speed and high-starting-torque loads use hall sensors, as our comparison of <a href="/blog/hall-sensor-vs-sensorless-bldc-motor/">hall sensor vs sensorless BLDC motors</a> explains.</p>

<hr/>

<h2>DC Motor Speed Controller Checklist (12 V to 220 V)</h2>

<p>Whether you are buying a 12 V DC motor speed controller for a sprayer pump or a 180 V drive for a machine, specify:</p>

<ol>
<li><strong>Voltages:</strong> battery nominal and maximum charge, or mains voltage and tolerance; motor armature rating.</li>
<li><strong>Current:</strong> continuous rating at least the motor's rated current at your highest ambient, plus an adjustable current limit the motor and gearbox can withstand.</li>
<li><strong>PWM frequency:</strong> around 20 kHz where noise matters; check ripple against motor inductance.</li>
<li><strong>Ramps:</strong> adjustable acceleration and deceleration to limit inrush and shock.</li>
<li><strong>Reversing:</strong> H-bridge dead time and a stop-before-reverse interlock.</li>
<li><strong>Braking:</strong> dynamic braking or regeneration, with over-voltage protection for overhauling loads.</li>
<li><strong>Feedback:</strong> none, IR compensation, tacho, hall or encoder, matched to accuracy.</li>
<li><strong>Speed reference:</strong> potentiometer, 0&ndash;10 V, 4&ndash;20 mA, PWM input or fieldbus.</li>
<li><strong>Protection:</strong> over-current, short-circuit, over-temperature, under-voltage and reverse polarity.</li>
<li><strong>Environment:</strong> heat-sink derating for 45&ndash;50 &deg;C ambients, enclosure IP rating for dust and monsoon humidity, conformal coating and EMC.</li>
</ol>

<div style="background: #e8f4f8; border: 1px solid #bee5eb; padding: 15px; border-radius: 6px; margin: 20px 0;">
<strong>Design Guidance:</strong><br/>
Size the controller around the motor, not just its nameplate power. Give the controller supplier the motor's rated and stall current, armature resistance and inductance, plus the load inertia and duty; these decide current limit, PWM frequency, ramp times and braking hardware.
</div>

<hr/>


<h2>Frequently Asked Questions (FAQ)</h2>

<h3>Q1. What are the methods of speed control of a DC motor?</h3>
<p>DC motor speed can be controlled by varying <strong>armature voltage</strong>, by adding <strong>resistance</strong> in the armature circuit, or by <strong>weakening the field flux</strong> in wound-field motors. Armature voltage control, now done with PWM choppers or SCR drives, covers zero to base speed efficiently. Field weakening gives speed above base speed. Resistance control works but wastes energy. Any method can be combined with closed-loop feedback.</p>

<h3>Q2. How does PWM control the speed of a DC motor?</h3>
<p>A PWM controller switches the supply on and off at a fixed frequency and varies the fraction of each period the switch is on, called the duty cycle. Motor inductance smooths the current, so the motor responds to the average voltage: duty cycle times supply voltage. The switch is fully on or fully off, so little power is lost at any speed.</p>

<h3>Q3. What PWM frequency should I use for a DC motor?</h3>
<p>For small and medium PMDC motors, around 20 kHz is a common choice because it is at the limit of human hearing and keeps ripple low. Lower frequencies increase ripple, heating and audible whine; higher ones raise switching losses. Low-inductance and coreless motors need higher frequencies, while large high-voltage motors can use lower ones.</p>

<h3>Q4. How is the speed of a DC shunt motor controlled?</h3>
<p>Below base speed, a DC shunt motor is controlled by varying armature voltage with the field at full strength, which keeps full torque available. Above base speed, the armature is held at rated voltage and field current is reduced, raising speed while torque capability falls, so power stays roughly constant. Adding armature resistance also reduces speed but wastes energy and holds speed poorly.</p>

<h3>Q5. What is the difference between open-loop and closed-loop speed control?</h3>
<p>Open-loop control sets the voltage and accepts the speed the motor settles at, which falls as load rises. Closed-loop control measures or estimates speed and adjusts the output to hold the set point. IR compensation is the cheapest and least accurate method, tachogenerators and hall sensors give direct speed feedback, and encoders are the most accurate and also give position.</p>

<h3>Q6. How much does a DC motor speed controller cost in India?</h3>
<p>Prices depend on voltage, current rating and features. IndiaMART listings checked in December 2026 showed open-frame PWM modules from under ₹50 for 2 A boards to around ₹700 for 40 A boards. Enclosed industrial controllers with current limit, ramps, reversing, braking and feedback inputs cost more and are usually quoted on request, so compare them on specification as well as price.</p>
<hr/>

<h2>Conclusion: Choosing Among DC Motor Speed Control Methods</h2>

<p>Every DC motor speed control method adjusts voltage, resistance or flux. For new machines the practical answer is armature voltage control by PWM, or by SCR from 230 V mains, with field weakening only for wound-field motors above base speed. Pick the PWM frequency from inductance and noise needs, set a current limit that protects motor and gearbox, and add only the feedback the process needs.</p>

<p>If you are specifying a motor and controller together, send your requirements through our <a href="/contact-us/">engineering enquiry page</a>.</p>

<div class="wp-block-columns are-vertically-aligned-center mr-top" style="background: #f8f9fa; border: 1px solid #dee2e6; border-radius: 8px; padding: 25px; margin: 30px 0;">
<div class="wp-block-column is-vertically-aligned-center" style="flex-basis:66.66%">
<h3 class="has-text-align-center" style="margin-top: 0;"><strong>Need a Matched DC Motor and Speed Controller?</strong></h3>
<p style="margin-bottom: 0;">Send us your supply voltage, speed range, load torque, duty cycle, required speed accuracy and any reversing or braking needs. Globe Scott engineers will recommend a PMDC or BLDC motor with a matched controller, current limit, ramps and feedback set for your machine.</p>
</div>
<div class="wp-block-column is-vertically-aligned-center text-center" style="flex-basis:33.33%">
<div class="wp-block-buttons">
<div class="wp-block-button is-style-outline cubutton"><a class="wp-block-button__link has-black-color has-white-background-color has-text-color has-background" href="/contact-us/" style="font-weight: 700; padding: 12px 24px; border: 2px solid #0056b3; background-color: #0056b3; color: white;">Consult Our Engineers</a></div>
</div>
</div>
</div>

<div class="tags-list">
<strong>Tags:</strong> DC Motor Speed Control, PWM, SCR Drives, Field Weakening, Closed-Loop Control, PMDC Motors, Globe Scott Motors
</div>

</div>
</article>

<div class="post-navigation">
<div class="row no-gutters">
<div class="col-md-6">
<div class="post-previous">
<a class="single-post-nav" href="/blog/how-to-reverse-dc-motor-direction-wiring/">
<h4 class="post-title">How to Reverse a DC Motor's Direction: Switch, Relay and H-Bridge Wiring</h4>
<h3 class="post-nav-title icon-left"><i class="fa fa-long-arrow-left"></i> Previous Post</h3>
</a>
</div>
</div>
<div class="col-md-6">
<div class="post-next">
<a class="single-post-nav" href="/blog/motor-duty-cycle-s1-s2-s3-explained/">
<h4 class="post-title">Motor Duty Cycle S1 to S10 Explained (IEC 60034-1) with Examples</h4>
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
<li><a href="/blog/how-to-reverse-dc-motor-direction-wiring/">How to Reverse DC Motor Direction</a></li>
<li><a href="/blog/dc-motor-speed-fluctuation-solutions/">DC Motor Speed Fluctuation: Solutions</a></li>
<li><a href="/blog/motor-position-control-selection-guide/">Motor Position Control Selection Guide</a></li>
<li><a href="/blog/motor-duty-cycle-s1-s2-s3-explained/">Motor Duty Cycle S1 to S10 Explained</a></li>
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
          <span class="gsm-badge"><i class="fa fa-file-text-o"></i> Free Spec Checklist</span>
          <h3 id="gsmModalTitle" class="gsm-modal-title">DC Speed Controller Specification Checklist</h3>
          <p class="gsm-modal-subtitle">Specify a PWM or SCR speed controller that matches your motor, load and environment, and send suppliers one clear requirement sheet.</p>
        </div>

        <ul class="gsm-modal-perks">
          <li><i class="fa fa-check-circle"></i> <span><strong>Ten-Point Specification:</strong> Voltage, current limit, PWM frequency, ramps, reversing and braking</span></li>
          <li><i class="fa fa-check-circle"></i> <span><strong>Feedback Selector:</strong> IR compensation, tacho, hall or encoder matched to the accuracy you need</span></li>
          <li><i class="fa fa-check-circle"></i> <span><strong>Indian Conditions:</strong> Derating for 45&ndash;50 &deg;C ambients, dust and monsoon humidity</span></li>
        </ul>

        <form id="gsmLeadMagnetForm" accept-charset="UTF-8" action="https://app.formester.com/forms/4YfTiyKIi/submissions" method="POST" onsubmit="handleLeadMagnetSubmit(event)" novalidate>
          <input type="hidden" name="source" value="DC Motor Speed Control Methods Lead Magnet">
          <input type="hidden" name="lead_magnet" value="DC Speed Controller Specification Checklist">
          <input type="hidden" name="page_url" value="https://www.globescott.net/blog/dc-motor-speed-control-methods-pwm/">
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
        <h3 class="gsm-modal-title" style="color: #0b2545;">Your Speed Controller Checklist is Ready!</h3>
        <p class="gsm-modal-subtitle" style="margin-bottom: 25px;">Thank you for registering. You can download the DC Speed Controller Specification Checklist immediately below.</p>

        <a id="gsmDownloadLink" href="/wp-content/uploads/2026/12/dc-speed-controller-specification-checklist.pdf" class="gsm-submit-btn" style="text-decoration: none; display: inline-flex; justify-content: center; align-items: center; gap: 8px;" download>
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
