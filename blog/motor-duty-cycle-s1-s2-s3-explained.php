<?php
$current_page     = 'motor-duty-cycle-s1-s2-s3-explained';
$canonical_path   = 'blog/motor-duty-cycle-s1-s2-s3-explained/';
$page_title       = 'Motor Duty Cycle S1 to S10 Explained | Globe Scott Motors';
$meta_description = 'Motor duty cycle S1 to S10 explained per IEC 60034-1: definitions, nameplate notation such as S3 25 %, typical uses and a worked 200 W sizing example.';
$og_image         = 'https://www.globescott.net/wp-content/uploads/2026/12/motor-duty-cycle-s1-s2-s3-explained.jpg';
$body_class       = 'post-template-default single single-post postid-2451 single-format-standard wpb-js-composer js-comp-ver-6.1 vc_responsive';

$extra_head_content = <<<'GSMJSONLD'
<script type="application/ld+json">
{
  "@context": "https://schema.org",
  "@graph": [
    {
      "@type": "BlogPosting",
      "@id": "https://www.globescott.net/blog/motor-duty-cycle-s1-s2-s3-explained/#article",
      "isPartOf": {
        "@id": "https://www.globescott.net/blog/motor-duty-cycle-s1-s2-s3-explained/"
      },
      "mainEntityOfPage": {
        "@id": "https://www.globescott.net/blog/motor-duty-cycle-s1-s2-s3-explained/"
      },
      "headline": "Motor Duty Cycle S1 to S10 Explained (IEC 60034-1) with Examples",
      "name": "Motor Duty Cycle S1 to S10 Explained (IEC 60034-1) with Examples",
      "description": "Motor duty cycle S1 to S10 explained per IEC 60034-1: definitions, nameplate notation such as S3 25 %, typical uses and a worked 200 W sizing example.",
      "url": "https://www.globescott.net/blog/motor-duty-cycle-s1-s2-s3-explained/",
      "datePublished": "2026-12-08",
      "dateModified": "2026-12-08",
      "inLanguage": "en-IN",
      "articleSection": "Motor Specifications, Motor Selection, Engineering",
      "keywords": "motor duty cycle, s1 s2 s3 duty cycle, motor duty cycle chart, motor duty s1 s2 s3 s4, s3 duty cycle 40%, continuous duty motor, intermittent duty motor, IEC 60034-1 duty types",
      "wordCount": 2832,
      "image": {
        "@id": "https://www.globescott.net/blog/motor-duty-cycle-s1-s2-s3-explained/#primaryimage"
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
      "@id": "https://www.globescott.net/blog/motor-duty-cycle-s1-s2-s3-explained/#primaryimage",
      "url": "https://www.globescott.net/wp-content/uploads/2026/12/motor-duty-cycle-s1-s2-s3-explained.jpg",
      "contentUrl": "https://www.globescott.net/wp-content/uploads/2026/12/motor-duty-cycle-s1-s2-s3-explained.jpg",
      "width": 1200,
      "height": 675,
      "caption": "Motor duty cycle reference: IEC 60034-1 duty types S1 to S10 and how they change the motor rating."
    },
    {
      "@type": "BreadcrumbList",
      "@id": "https://www.globescott.net/blog/motor-duty-cycle-s1-s2-s3-explained/#breadcrumb",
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
          "name": "Motor Duty Cycle S1 to S10",
          "item": "https://www.globescott.net/blog/motor-duty-cycle-s1-s2-s3-explained/"
        }
      ]
    },
    {
      "@type": "FAQPage",
      "@id": "https://www.globescott.net/blog/motor-duty-cycle-s1-s2-s3-explained/#faq",
      "mainEntity": [
        {
          "@type": "Question",
          "name": "What is motor duty cycle?",
          "acceptedAnswer": {
            "@type": "Answer",
            "text": "Motor duty cycle, called the duty type in IEC 60034-1, is the pattern of load, starting, braking and rest over time that a motor's rating assumes, written S1 to S10 on the nameplate. S1 is continuous running; S2 and S3 allow higher output for short or intermittent running because the winding cools between loads. If no duty is declared, S1 is assumed."
          }
        },
        {
          "@type": "Question",
          "name": "What is the difference between S1, S2 and S3 duty?",
          "acceptedAnswer": {
            "@type": "Answer",
            "text": "S1 is continuous running at constant load until thermal equilibrium. S2 is one run of a stated length, such as 10, 30, 60 or 90 minutes, from cold, followed by rest until the motor is within 2 K of the coolant temperature. S3 is a repeating cycle of load and rest, such as S3 25 %, normally over 10 minutes. A frame's S1 rating is its lowest."
          }
        },
        {
          "@type": "Question",
          "name": "What does S3 40% duty cycle mean?",
          "acceptedAnswer": {
            "@type": "Answer",
            "text": "S3 40 % is intermittent periodic duty: the motor runs at rated load for 40 % of each cycle and rests, switched off, for the remaining 60 %. With the standard 10-minute cycle that is 4 minutes on and 6 minutes off, repeated. Starting is assumed not to add significant heat; frequent starts call for S4 or S5."
          }
        },
        {
          "@type": "Question",
          "name": "Can an S3-rated motor be used for continuous duty?",
          "acceptedAnswer": {
            "@type": "Answer",
            "text": "Only at a reduced load. An S3 rating relies on rest periods for cooling, so continuous running at the S3 output overheats the winding. Ask for the motor's S1 rating or estimate it by the RMS and peak-temperature method; in our fan-cooled example a 200 W S3 25 % motor was worth only about 146 W on S1."
          }
        },
        {
          "@type": "Question",
          "name": "What is a continuous duty motor and when do I need one?",
          "acceptedAnswer": {
            "@type": "Answer",
            "text": "A continuous duty motor is rated S1: it can carry its rated output indefinitely, settling within its insulation limit with cooling air up to 40 °C. Pumps, fans, blowers and most conveyors need one, as does any load that runs for more than about three thermal time constants. Above 40 °C ambient, ask for a derated figure."
          }
        },
        {
          "@type": "Question",
          "name": "How do I calculate the duty cycle of a motor?",
          "acceptedAnswer": {
            "@type": "Answer",
            "text": "For S3, divide time on load by cycle time: 2.5 minutes on in a 10-minute cycle is a 25 % cyclic duration factor; for S4 and S5 include starting and braking time. For irregular cycles, multiply each torque squared by its duration, add them, divide by the cycle time and take the square root to get RMS torque, then check peak torque and temperature."
          }
        }
      ]
    },
    {
      "@type": "WebPage",
      "@id": "https://www.globescott.net/blog/motor-duty-cycle-s1-s2-s3-explained/",
      "url": "https://www.globescott.net/blog/motor-duty-cycle-s1-s2-s3-explained/",
      "name": "Motor Duty Cycle S1 to S10 Explained | Globe Scott Motors",
      "description": "Motor duty cycle S1 to S10 explained per IEC 60034-1: definitions, nameplate notation such as S3 25 %, typical uses and a worked 200 W sizing example.",
      "inLanguage": "en-IN",
      "isPartOf": {
        "@id": "https://www.globescott.net/#website"
      },
      "breadcrumb": {
        "@id": "https://www.globescott.net/blog/motor-duty-cycle-s1-s2-s3-explained/#breadcrumb"
      },
      "primaryImageOfPage": {
        "@id": "https://www.globescott.net/blog/motor-duty-cycle-s1-s2-s3-explained/#primaryimage"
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
<h1>Motor Duty Cycle S1 to S10 Explained (IEC 60034-1) with Examples</h1>
<nav aria-label="breadcrumb">
<ol class="breadcrumb justify-content-center"><li class="breadcrumb-item"><a class="home" href="/">Home</a></li><li class="breadcrumb-item"><a href="/blog/">Blog</a></li><li class="breadcrumb-item active" aria-current="page">Motor Duty Cycle S1 to S10</li></ol> </nav>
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
<article class="post-2451 post type-post status-publish format-standard has-post-thumbnail hentry category-engineering category-motor-selection category-specifications tag-motor-duty-cycle tag-iec-60034-1 tag-s1-s2-s3-duty tag-motor-sizing tag-pmdc-motors tag-globe-scott-motors" id="post-2451">

<img alt="Motor duty cycle S1 S2 S3 chart showing continuous, short-time and intermittent periodic duty on a DC motor nameplate" class="img-fluid full-thumb-img" src="/wp-content/uploads/2026/12/motor-duty-cycle-s1-s2-s3-explained.jpg" width="1200" height="675" loading="eager" fetchpriority="high"/>

<div class="blog-meta-info mb-15">
<ul>
<li><i class="fa fa-user-o"></i>GLOBE SCOTT MOTORS</li>
<li><i aria-hidden="true" class="fa fa-area-chart"></i>Specifications, Motor Selection, Engineering</li>
<li><i class="fa fa-comment-o"></i>0 Comments</li>
</ul>
</div>

<div class="blog-inner-blog">

<p>Every motor nameplate carries an S-number, and it matters as much as the wattage. The <strong>motor duty cycle</strong>, called the duty type in IEC 60034-1, states the load pattern under which the rated output is valid: running non-stop, running for a fixed time and then cooling, or switching on and off in repeating cycles. The same frame can be a 150 W motor on one duty and a 200 W motor on another, so a duty mismatch is one of the commonest reasons a correctly "sized" motor burns out.</p>

<p>This reference covers all ten duty types in <a href="https://webstore.iec.ch/en/publication/65446" target="_blank" rel="noopener">IEC 60034-1</a> (adopted in India as <a href="https://law.resource.org/pub/in/bis/S05/is.iec.60034.1.2004.pdf" target="_blank" rel="noopener">IS/IEC 60034-1</a>), their nameplate notation and uses, and a worked example of one 200 W load on S1, S3 and S2 duty.</p>

<div class="alert alert-info gsm-quick-summary" style="background-color: #f0f7fd; border-left: 4px solid #0056b3; padding: 15px; margin: 25px 0;">
<strong>Quick Summary:</strong> S1 is continuous; S2 is one fixed-length run from cold, then full cool-down; S3 is repeating on/off cycles such as S3 25 % (2.5 min on in a 10-min cycle). S4 to S8 add starting, braking, no-load running or speed changes; S9 and S10 cover variable-speed and load-spectrum duty. Where no duty is declared, S1 applies. Size intermittent duty by RMS torque, then check the peak temperature.
</div>

<h2>Why the Motor Duty Cycle Decides the Rating</h2>

<p>A motor's output limit is thermal: losses heat the winding, and the insulation class sets how hot it may get (see our guide to <a href="/blog/motor-insulation-classes-explained-class-f-vs-class-h/">motor insulation classes F and H</a>). Under constant load the temperature rise follows an exponential curve set by the thermal time constant \( \tau \):</p>

<div class="gsm-equation">\[ \theta(t) = \theta_{ss}\left(1 - e^{-t/\tau}\right) \]</div>

<p>After one time constant the motor reaches 63 % of its final rise \( \theta_{ss} \), after three about 95 %. IEC 60034-1 defines thermal equilibrium as temperature rises changing by no more than 2 K per hour. Remove the load well before that and the motor can carry more than its continuous rating, which is what duty types exploit.</p>

<p>Ratings also assume cooling air up to 40 &deg;C and altitude up to 1,000 m. Between 40 and 60 &deg;C the permissible rise falls by the excess, so a Class F commutator armature limited to a 105 K rise gets only 95 K in a 50 &deg;C enclosure. And a shaft fan stops when the motor stops, so a fan-cooled motor cools far more slowly at rest. (The PWM "duty cycle" of a speed controller is an unrelated term.)</p>

<hr/>

<h2>Motor Duty Cycle Chart: S1 to S10 at a Glance</h2>

<p>Notation examples are those given in IEC 60034-1, with decimal points in place of the standard's commas.</p>

<div class="table-responsive">
<table class="table table-bordered table-striped" style="margin: 20px 0;">
<thead>
<tr style="background-color: #212529; color: #fff;">
<th>Duty</th><th>IEC 60034-1 Name</th><th>Load Pattern in One Cycle</th><th>Nameplate Notation (Example)</th><th>Typical Applications</th>
</tr>
</thead>
<tbody>
<tr><td><strong>S1</strong></td><td>Continuous running duty</td><td>Constant load held until thermal equilibrium</td><td>S1</td><td>Fans, blowers, pumps, conveyors running a shift</td></tr>
<tr><td><strong>S2</strong></td><td>Short-time duty</td><td>Constant load for a stated time shorter than needed for equilibrium; then at rest until within 2 K of coolant temperature</td><td>S2 60 min</td><td>Winches, sluice-gate and valve actuators</td></tr>
<tr><td><strong>S3</strong></td><td>Intermittent periodic duty</td><td>Identical cycles of constant load and rest; starting does not significantly affect heating</td><td>S3 25 %</td><td>Hoists, gate operators, bed actuators</td></tr>
<tr><td><strong>S4</strong></td><td>Intermittent periodic duty with starting</td><td>Significant starting time, constant load, rest</td><td>S4 25 % J<sub>M</sub> = 0.15 kg&middot;m&sup2; J<sub>ext</sub> = 0.7 kg&middot;m&sup2;</td><td>Cranes, lifts, high-inertia indexing</td></tr>
<tr><td><strong>S5</strong></td><td>Intermittent periodic duty with electric braking</td><td>Start, constant load, electric braking, rest</td><td>S5 25 % J<sub>M</sub> = 0.15 kg&middot;m&sup2; J<sub>ext</sub> = 0.7 kg&middot;m&sup2;</td><td>Positioning drives, hoists with electric braking</td></tr>
<tr><td><strong>S6</strong></td><td>Continuous operation periodic duty</td><td>Constant load, then no-load running; no rest</td><td>S6 40 %</td><td>Saws, punch presses</td></tr>
<tr><td><strong>S7</strong></td><td>Continuous operation periodic duty with electric braking</td><td>Start, constant load, electric braking; no rest</td><td>S7 J<sub>M</sub> = 0.4 kg&middot;m&sup2; J<sub>ext</sub> = 7.5 kg&middot;m&sup2;</td><td>Reversing shuttle drives</td></tr>
<tr><td><strong>S8</strong></td><td>Continuous operation periodic duty with related load/speed changes</td><td>Two or more constant loads at different speeds; no rest</td><td>S8 J<sub>M</sub> = 0.5 kg&middot;m&sup2; J<sub>ext</sub> = 6 kg&middot;m&sup2;, 16 kW 740 min<sup>&minus;1</sup> 30 %, 40 kW 1,460 min<sup>&minus;1</sup> 30 %, 25 kW 980 min<sup>&minus;1</sup> 40 %</td><td>Two-speed fans, multi-speed conveyors</td></tr>
<tr><td><strong>S9</strong></td><td>Duty with non-periodic load and speed variations</td><td>Load and speed vary non-periodically, with frequent overloads above an S1-based reference load</td><td>S9</td><td>EV traction, AGVs, robots</td></tr>
<tr><td><strong>S10</strong></td><td>Duty with discrete constant loads and speeds</td><td>A few discrete loads, each held until thermal equilibrium</td><td>S10 p/&Delta;t = 1.1/0.4; 1/0.3; 0.9/0.2; r/0.1 TL = 0.6</td><td>Machines run at a few fixed operating points</td></tr>
</tbody>
</table>
</div>

<hr/>

<h2>S1 Continuous Duty vs S2 Short-Time Duty</h2>

<p><strong>S1</strong> is a constant load held until thermal equilibrium, so a continuous duty motor carries its rating indefinitely; general-purpose machines must be capable of it. Our article on <a href="/blog/continuous-duty-motor-overheating-prevention/">continuous duty motor overheating</a> covers what happens when the S1 margin is thin.</p>

<p><strong>S2</strong> allows the stated load for the stated time, starting from ambient temperature, after which the motor must stand de-energised until it is back within 2 K of the coolant temperature. Catalogue durations are usually 10, 30, 60 or 90 min. A motor that runs 10 minutes, rests 5 and runs again is no longer on S2 duty. How far the S2 rating exceeds the S1 rating depends heavily on \( \tau \), as the worked example shows.</p>

<hr/>

<h2>S3 Intermittent Duty and the Cyclic Duration Factor</h2>

<p>S3 is a sequence of identical cycles, each with a period at constant load \( t_P \) and a period de-energised and at rest \( t_R \), written with the cyclic duration factor:</p>

<div class="gsm-equation">\[ \text{CDF} = \frac{t_P}{t_P + t_R} \times 100\,\% \]</div>

<p>Unless otherwise specified, IEC 60034-1 takes the cycle as 10 min and the CDF as 15, 25, 40 or 60 %. A nameplate reading S3 40 % therefore means 4 minutes at rated load, then 6 minutes stopped, repeated indefinitely:</p>

<div class="table-responsive">
<table class="table table-bordered table-striped" style="margin: 20px 0;">
<thead>
<tr style="background-color: #212529; color: #fff;">
<th>S3 Rating</th><th>On-Time per 10-min Cycle</th><th>Rest per Cycle</th><th>Rest-to-Run Ratio</th>
</tr>
</thead>
<tbody>
<tr><td><strong>S3 15 %</strong></td><td>1.5 min</td><td>8.5 min</td><td>5.7 : 1</td></tr>
<tr><td><strong>S3 25 %</strong></td><td>2.5 min</td><td>7.5 min</td><td>3 : 1</td></tr>
<tr><td><strong>S3 40 %</strong></td><td>4 min</td><td>6 min</td><td>1.5 : 1</td></tr>
<tr><td><strong>S3 60 %</strong></td><td>6 min</td><td>4 min</td><td>0.67 : 1</td></tr>
</tbody>
</table>
</div>

<p>Other values are allowed by agreement: the AC point-machine motor in our railway signalling range is rated S3 4 %. Two conditions keep S3 honest: starting must not significantly affect heating (otherwise use S4 or S5), and the cycle must be short compared with \( \tau \). Forty minutes on and sixty off lets the motor approach equilibrium every time, so it needs its S1 rating.</p>

<hr/>

<h2>S4 and S5: When Starting and Braking Heat Dominate</h2>

<p>S4 adds a significant starting time to every cycle and S5 adds electric braking. Both carry the inertia of the motor (J<sub>M</sub>) and of the load referred to the motor shaft (J<sub>ext</sub>), because starting heat scales with inertia. When a direct-on-line induction motor, or a DC motor switched onto a fixed voltage, accelerates an unloaded inertia, its rotor or armature circuit dissipates roughly the energy the inertia ends up storing; a plugging stop costs about three times that:</p>

<div class="gsm-equation">\[ E_{start} \approx \tfrac{1}{2} J_{total}\, \omega^2 \]</div>

<p>With 0.02 kg&middot;m&sup2; at 3,000 rpm (314 rad/s), each start dissipates about 987 J: at 120 starts per hour, about 33 W of extra average heat, plus about 99 W if every stop is plugged. A current-limited PWM ramp cuts this well down. See our guide to <a href="/blog/motor-for-frequent-start-stop-applications/">motors for frequent start-stop applications</a>.</p>

<hr/>

<h2>S6 to S10: Continuous, Variable-Speed and Load-Spectrum Duty</h2>

<p><strong>S6</strong> alternates load and no-load running without rest; the fan keeps cooling while iron and friction losses continue, so S6 40 % is not interchangeable with S3 40 %. <strong>S7</strong> repeats start, load and electric braking with no rest (CDF 1), as in reversing drives. <strong>S8</strong> chains constant loads at different speeds, as in pole-changing or multi-speed drives.</p>

<p><strong>S9</strong> covers load and speed that vary non-periodically, with frequent overloads that may greatly exceed a constant S1-based reference load: most controller-fed motors, from e-rickshaw traction to AGVs and robots. Describe the drive cycle as a time-sequence graph and size by RMS torque plus peak checks.</p>

<p><strong>S10</strong> lists discrete loads, each held to thermal equilibrium, with TL, the insulation life relative to S1. The standard's example (see the chart) means 40 % of the time at 110 % of reference load, 30 % at 100 %, 20 % at 90 % and 10 % at rest, for 60 % of the S1 insulation life. Unless another IEC standard says otherwise, no S10 load may exceed 1.15 times the S1 reference.</p>

<!-- In-Content Lead Magnet Callout Card -->
<div class="gsm-lead-magnet-callout" style="background: linear-gradient(135deg, #0b2545 0%, #134074 100%); color: #ffffff; border-radius: 10px; padding: 25px 30px; margin: 35px 0; box-shadow: 0 10px 25px rgba(11, 37, 69, 0.15); display: flex; flex-wrap: wrap; align-items: center; justify-content: space-between; gap: 20px;">
<div style="flex: 1 1 320px;">
<span style="display: inline-block; background: #eef4f8; color: #0b2545; font-size: 12px; font-weight: 700; text-transform: uppercase; letter-spacing: 0.8px; padding: 4px 10px; border-radius: 4px; margin-bottom: 10px;">&#9889; Free Engineering Resource</span>
<h3 style="color: #ffffff; margin: 0 0 8px 0; font-size: 22px; font-weight: 700;">Download the Motor Duty Cycle Definition Worksheet</h3>
<p style="color: #d0e1fd; font-size: 14.5px; margin: 0; line-height: 1.5;">A printable worksheet to describe your load cycle, pick the right S-type, calculate the cyclic duration factor and RMS torque, check standstill cooling and peak temperature, and write a complete duty line for your RFQ, with an S1&ndash;S10 reference table.</p>
</div>
<div style="flex: 0 0 auto;">
<button type="button" onclick="openLeadMagnetModal()" class="btn" style="background: #ffaa00; color: #111; font-weight: 700; font-size: 15px; padding: 12px 24px; border-radius: 6px; border: none; cursor: pointer; display: inline-flex; align-items: center; gap: 8px; box-shadow: 0 4px 14px rgba(255, 170, 0, 0.35); transition: transform 0.2s, background 0.2s;">
<i class="fa fa-file-pdf-o" style="font-size: 17px;"></i> Download Free PDF
</button>
</div>
</div>

<hr/>

<h2>Worked Example: One 200 W Load on S1, S3 and S2 Duty</h2>

<p>A machine needs 200 W at 3,000 rpm, a load torque of:</p>

<div class="gsm-equation">\[ T = \frac{P}{\omega} = \frac{200}{2\pi \times 3000/60} \approx 0.637\,\mathrm{Nm} \]</div>

<p>Assumptions: copper loss dominates and scales with torque squared; the running thermal time constant \( \tau \) is 20 min; and standstill cooling equals running cooling (k = 1, naturally cooled) or is three times slower because the fan stops (k = 3). We want the S1 torque rating that keeps the winding within its rated rise.</p>

<h3>Step 1 &mdash; RMS Torque, With Rest Time Weighted</h3>

<div class="gsm-equation">\[ T_{rms} = \sqrt{\frac{\sum T_i^2\, t_i}{\sum t_{run} + \sum t_{rest}/k}} \]</div>

<p>For S3 25 % with k = 1, \( T_{rms} = 0.637\sqrt{2.5/10} \) = 0.318 Nm (100 W). With k = 3 the 7.5-minute rest counts as 2.5 minutes of cooling: \( 0.637\sqrt{2.5/5} \) = 0.450 Nm (141 W).</p>

<h3>Step 2 &mdash; Check the Peak Temperature</h3>

<p>RMS matches the average temperature, but with a 10-minute cycle and \( \tau \) = 20 min the winding peaks at the end of every on-period. In periodic steady state:</p>

<div class="gsm-equation">\[ \frac{\theta_{max}}{\theta_{ss}} = \frac{1 - e^{-t_P/\tau}}{1 - e^{-t_P/\tau \,-\, t_R/(k\tau)}} \]</div>

<p>With k = 1 the ratio is 0.299, so a motor sized at exactly 0.318 Nm (four times rated copper loss on-load) peaks at 4 &times; 0.299 = 1.19 times its rated rise. Holding the peak to the rated rise limits the overload to \( \sqrt{1/0.299} \) = 1.83: the motor needs 0.348 Nm (109 W). The fan-cooled case needs 0.464 Nm (146 W).</p>

<h3>Step 3 &mdash; S2 10 min From Cold</h3>

<p>After 10 minutes from cold the rise is \( (1 - e^{-10/20}) \) = 0.393 of \( \theta_{ss} \), so the load may be \( \sqrt{1/0.393} \) = 1.59 times the S1 rating: the motor needs 0.40 Nm (126 W) on S1.</p>

<div class="table-responsive">
<table class="table table-bordered table-hover" style="margin: 25px 0;">
<thead style="background-color: #0056b3; color: white;">
<tr><th>Duty of the 200 W, 3,000 rpm Load</th><th>Sizing Check</th><th>Required S1 Torque</th><th>Required S1 Rating</th></tr>
</thead>
<tbody>
<tr><td><strong>S1 continuous</strong></td><td>Direct</td><td>0.637 Nm</td><td>200 W</td></tr>
<tr><td><strong>S3 25 %, naturally cooled (k = 1)</strong></td><td>RMS only</td><td>0.318 Nm</td><td>100 W</td></tr>
<tr><td><strong>S3 25 %, naturally cooled (k = 1)</strong></td><td>Peak temperature</td><td>0.348 Nm</td><td>109 W</td></tr>
<tr><td><strong>S3 25 %, fan-cooled (k = 3)</strong></td><td>RMS, rest weighted</td><td>0.450 Nm</td><td>141 W</td></tr>
<tr><td><strong>S3 25 %, fan-cooled (k = 3)</strong></td><td>Peak temperature</td><td>0.464 Nm</td><td>146 W</td></tr>
<tr><td><strong>S2 10 min, from cold</strong></td><td>Heating curve</td><td>0.399 Nm</td><td>126 W</td></tr>
<tr><td><strong>S2 30 min, from cold</strong></td><td>Heating curve</td><td>0.561 Nm</td><td>176 W</td></tr>
</tbody>
</table>
</div>

<p>A fan-cooled motor gains far less from S3 than a naturally cooled one, and RMS alone is optimistic when the cycle is not short compared with \( \tau \). S2 is very sensitive to \( \tau \): 10 min gives 159 W, 30 min gives 106 W. Ask the maker for the time constant or a tested S2 or S3 rating, and confirm that the controller current limit, PMDC brush gear and magnets accept the on-load torque (1.83 times rated in the k = 1 case). In our <a href="/products-pmdc-motors/">PMDC motor range</a> the S1 case points to the A90 (90&ndash;250 W) or B114 (200&ndash;750 W) frames, and the intermittent cases to the A80 (45&ndash;200 W) power band, subject to speed and voltage.</p>

<div style="background: #fff3cd; border: 1px solid #ffeeba; padding: 15px; border-radius: 6px; margin: 20px 0;">
<strong>Field Rule of Thumb:</strong><br/>
Use RMS torque to shortlist, the peak-temperature check to decide, and a temperature-rise test on the real cycle to sign off. If the motor's fan stops during rest periods, expect far less benefit from S3 than the percentage suggests: here S3 25 % allowed only 1.37 times the S1 torque, not the 2 times that simple RMS implies. Fit thermocouples and take winding resistance readings only with the supply isolated and locked out.
</div>

<hr/>

<h2>How to State Motor Duty in an RFQ</h2>

<p>IEC 60034-1 lets the purchaser declare duty numerically, as a load-time graph, or as an S-type no less onerous than reality. Include:</p>
<ul>
<li><strong>Duty type and parameters:</strong> "S3 25 %, 10 min cycle" or "S2 30 min", never just "intermittent".</li>
<li><strong>Torque and speed</strong> for each part of the cycle, and load inertia if starts are frequent.</li>
<li><strong>Starts per hour</strong> and how the motor starts and stops.</li>
<li><strong>Maximum ambient</strong> (state 45 or 50 &deg;C if that is the reality), enclosure, supply voltage and controller.</li>
</ul>

<p>A complete line reads: "0.64 Nm at 3,000 rpm, S3 25 %, 10 min cycle, PWM ramp start, coast to stop, 48 &deg;C maximum ambient, 24 V DC, IP54." Our <a href="/blog/custom-motor-specification-checklist-first-call/">custom motor specification checklist</a> lists what else an engineer needs.</p>

<hr/>

<h2>Common Motor Duty Cycle Mistakes</h2>

<ul>
<li><strong>Using an S3 rating on an S1 load.</strong> A "200 W S3 25 %" motor is, in the fan-cooled case above, roughly a 146 W S1 motor. At 200 W continuous its copper loss is (200/146)&sup2; &asymp; 1.88 times rated, so a winding designed for a 105 K rise heads towards 200 K. Our article on <a href="/blog/undersized-motor-problems-how-to-avoid/">undersized motor problems</a> describes the symptoms.</li>
<li><strong>Counting rest as full cooling, or treating S2 as repeatable.</strong> A stopped fan-cooled motor cools slowly, and S2 assumes a start from ambient.</li>
<li><strong>Ignoring ambient and starts.</strong> Ratings assume 40 &deg;C air, and S3 assumes starts add little heat; frequent high-inertia starts need an S4 or S5 assessment.</li>
</ul>

<div style="background: #e8f4f8; border: 1px solid #bee5eb; padding: 15px; border-radius: 6px; margin: 20px 0;">
<strong>Design Guidance:</strong><br/>
Globe Scott PMDC motors and <a href="/products-geared-motors/">industrial geared motors</a> are offered for S1, S2 and S3 duty. Quote cycle time, starts per hour and maximum ambient, and size for the hottest realistic cycle.
</div>

<hr/>

<h2>Frequently Asked Questions (FAQ)</h2>

<h3>Q1. What is motor duty cycle?</h3>
<p>Motor duty cycle, called the duty type in IEC 60034-1, is the pattern of load, starting, braking and rest over time that a motor's rating assumes, written S1 to S10 on the nameplate. S1 is continuous running; S2 and S3 allow higher output for short or intermittent running because the winding cools between loads. If no duty is declared, S1 is assumed.</p>

<h3>Q2. What is the difference between S1, S2 and S3 duty?</h3>
<p>S1 is continuous running at constant load until thermal equilibrium. S2 is one run of a stated length, such as 10, 30, 60 or 90 minutes, from cold, followed by rest until the motor is within 2 K of the coolant temperature. S3 is a repeating cycle of load and rest, such as S3 25 %, normally over 10 minutes. A frame's S1 rating is its lowest.</p>

<h3>Q3. What does S3 40% duty cycle mean?</h3>
<p>S3 40 % is intermittent periodic duty: the motor runs at rated load for 40 % of each cycle and rests, switched off, for the remaining 60 %. With the standard 10-minute cycle that is 4 minutes on and 6 minutes off, repeated. Starting is assumed not to add significant heat; frequent starts call for S4 or S5.</p>

<h3>Q4. Can an S3-rated motor be used for continuous duty?</h3>
<p>Only at a reduced load. An S3 rating relies on rest periods for cooling, so continuous running at the S3 output overheats the winding. Ask for the motor's S1 rating or estimate it by the RMS and peak-temperature method; in our fan-cooled example a 200 W S3 25 % motor was worth only about 146 W on S1.</p>

<h3>Q5. What is a continuous duty motor and when do I need one?</h3>
<p>A continuous duty motor is rated S1: it can carry its rated output indefinitely, settling within its insulation limit with cooling air up to 40 °C. Pumps, fans, blowers and most conveyors need one, as does any load that runs for more than about three thermal time constants. Above 40 °C ambient, ask for a derated figure.</p>

<h3>Q6. How do I calculate the duty cycle of a motor?</h3>
<p>For S3, divide time on load by cycle time: 2.5 minutes on in a 10-minute cycle is a 25 % cyclic duration factor; for S4 and S5 include starting and braking time. For irregular cycles, multiply each torque squared by its duration, add them, divide by the cycle time and take the square root to get RMS torque, then check peak torque and temperature.</p>

<hr/>

<h2>Conclusion: Put the Duty Type Next to the Watts</h2>

<p>The duty type turns a wattage into a usable rating. S1 is the safe default; S2 and S3 let a smaller motor do short or intermittent work only if the cycle really lets it cool; S4 to S10 add starting, braking, speed and load-spectrum detail. Size with RMS torque, confirm the peak temperature, and state cycle time, starts and ambient. Sealing changes cooling too, as our <a href="/blog/motor-ip-rating-chart-ip54-ip55-ip65-ip67/">motor IP rating chart</a> explains.</p>

<div class="wp-block-columns are-vertically-aligned-center mr-top" style="background: #f8f9fa; border: 1px solid #dee2e6; border-radius: 8px; padding: 25px; margin: 30px 0;">
<div class="wp-block-column is-vertically-aligned-center" style="flex-basis:66.66%">
<h3 class="has-text-align-center" style="margin-top: 0;"><strong>Not Sure Which Duty Type Your Machine Needs?</strong></h3>
<p style="margin-bottom: 0;">Send us your torque and speed over one cycle, on and off times, starts per hour, braking method, maximum ambient and supply voltage. Globe Scott engineers will check the duty against our PMDC, BLDC and geared motor ranges and recommend a rating.</p>
</div>
<div class="wp-block-column is-vertically-aligned-center text-center" style="flex-basis:33.33%">
<div class="wp-block-buttons">
<div class="wp-block-button is-style-outline cubutton"><a class="wp-block-button__link has-black-color has-white-background-color has-text-color has-background" href="/contact-us/" style="font-weight: 700; padding: 12px 24px; border: 2px solid #0056b3; background-color: #0056b3; color: white;">Consult Our Engineers</a></div>
</div>
</div>
</div>

<div class="tags-list">
<strong>Tags:</strong> Motor Duty Cycle, IEC 60034-1, S1 S2 S3 Duty, Motor Sizing, PMDC Motors, Globe Scott Motors
</div>

</div>
</article>

<div class="post-navigation">
<div class="row no-gutters">
<div class="col-md-6">
<div class="post-previous">
<a class="single-post-nav" href="/blog/dc-motor-speed-control-methods-pwm/">
<h4 class="post-title">DC Motor Speed Control Methods: Voltage, PWM, Field and Closed-Loop Control</h4>
<h3 class="post-nav-title icon-left"><i class="fa fa-long-arrow-left"></i> Previous Post</h3>
</a>
</div>
</div>
<div class="col-md-6">
<div class="post-next">
<a class="single-post-nav" href="/blog/motor-ip-rating-chart-ip54-ip55-ip65-ip67/">
<h4 class="post-title">Motor IP Rating Chart: IP44 vs IP54 vs IP55 vs IP65 vs IP67 Explained</h4>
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
<li><a href="/blog/continuous-duty-motor-overheating-prevention/">Continuous Duty Motor Overheating</a></li>
<li><a href="/blog/motor-for-frequent-start-stop-applications/">Motors for Frequent Start-Stop Duty</a></li>
<li><a href="/blog/undersized-motor-problems-how-to-avoid/">Undersized Motor Problems &amp; Fixes</a></li>
<li><a href="/blog/motor-insulation-classes-explained-class-f-vs-class-h/">Insulation Classes: Class F vs Class H</a></li>
<li><a href="/blog/motor-ip-rating-chart-ip54-ip55-ip65-ip67/">Motor IP Rating Chart: IP54 to IP67</a></li>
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
          <span class="gsm-badge"><i class="fa fa-file-text-o"></i> Free Duty Worksheet</span>
          <h3 id="gsmModalTitle" class="gsm-modal-title">Motor Duty Cycle Definition Worksheet</h3>
          <p class="gsm-modal-subtitle">Turn a real load cycle into the correct IEC 60034-1 duty type and an S1-equivalent rating you can put in an RFQ.</p>
        </div>

        <ul class="gsm-modal-perks">
          <li><i class="fa fa-check-circle"></i> <span><strong>S1&ndash;S10 Selector:</strong> Decision steps from load pattern to the right duty type</span></li>
          <li><i class="fa fa-check-circle"></i> <span><strong>Fill-In Calculations:</strong> Cyclic duration factor, RMS torque, standstill cooling and peak checks</span></li>
          <li><i class="fa fa-check-circle"></i> <span><strong>RFQ Duty Line:</strong> A template stating duty, cycle time, starts, braking and ambient</span></li>
        </ul>

        <form id="gsmLeadMagnetForm" accept-charset="UTF-8" action="https://app.formester.com/forms/4YfTiyKIi/submissions" method="POST" onsubmit="handleLeadMagnetSubmit(event)" novalidate>
          <input type="hidden" name="source" value="Motor Duty Cycle S1 to S10 Lead Magnet">
          <input type="hidden" name="lead_magnet" value="Motor Duty Cycle Definition Worksheet">
          <input type="hidden" name="page_url" value="https://www.globescott.net/blog/motor-duty-cycle-s1-s2-s3-explained/">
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
        <h3 class="gsm-modal-title" style="color: #0b2545;">Your Duty Cycle Worksheet is Ready!</h3>
        <p class="gsm-modal-subtitle" style="margin-bottom: 25px;">Thank you for registering. You can download the Motor Duty Cycle Definition Worksheet immediately below.</p>

        <a id="gsmDownloadLink" href="/wp-content/uploads/2026/12/motor-duty-cycle-definition-worksheet.pdf" class="gsm-submit-btn" style="text-decoration: none; display: inline-flex; justify-content: center; align-items: center; gap: 8px;" download>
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
