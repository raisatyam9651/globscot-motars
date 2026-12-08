<?php
// Front controller fallback for clean blog URLs.
//
// Apache/LiteSpeed should rewrite /blog/<slug>/ to /blog/<slug>.php before PHP
// runs. On hosts where that rewrite does not fire, the request lands here via
// the directory index instead, and this block dispatches to the post so a
// reader never gets the listing page under a post URL.
$gs_raw_uri = '';
if (isset($_SERVER['REDIRECT_URL'])) {
    $gs_raw_uri = $_SERVER['REDIRECT_URL'];
} elseif (isset($_SERVER['REQUEST_URI'])) {
    $gs_raw_uri = $_SERVER['REQUEST_URI'];
}

$gs_req_path = (string) parse_url($gs_raw_uri, PHP_URL_PATH);
$gs_segments = explode('/', trim(rawurldecode($gs_req_path), '/'));

if (count($gs_segments) >= 2 && $gs_segments[0] === 'blog') {
    $gs_slug = $gs_segments[1];

    // Only plain slugs are dispatchable. This rejects traversal attempts,
    // absolute paths and anything already carrying an extension.
    if ($gs_slug !== 'index' && preg_match('/^[a-z0-9]+(?:-[a-z0-9]+)*$/', $gs_slug)) {
        $gs_target = __DIR__ . DIRECTORY_SEPARATOR . $gs_slug . '.php';
        if (is_file($gs_target)) {
            require $gs_target;
            exit;
        }
    }
}

$current_page = 'blog';
$page_title = 'DC & BLDC Motor Blog & Technical Resources | Globe Scott Motors';
$meta_description = 'Engineering articles and technical guides on PMDC motors, BLDC motors, geared motors, railway signalling motors, PMDC transaxles & maintenance from Globe Scott Motors.';
$body_class = 'blog wpb-js-composer js-comp-ver-6.1 vc_responsive';

require_once __DIR__ . '/../includes/header.php';

$all_posts = [
    [
        'title' => 'Types of DC Motors and Their Applications: A Practical Selection Guide',
        'url' => '/blog/types-of-dc-motors-applications/',
        'date' => '',
        'excerpt' => 'The types of DC motor explained: series, shunt, compound, PMDC, BLDC and coreless, with torque-speed formulas, an applications table and a selection flow.',
        'image' => '/wp-content/uploads/2026/12/types-of-dc-motors-applications.jpg'
    ],
    [
        'title' => 'Back EMF in a DC Motor: Formula, Significance and Worked Examples',
        'url' => '/blog/back-emf-dc-motor-formula-significance/',
        'date' => '',
        'excerpt' => 'Back EMF explained: formula, speed relation and the Ke = Kt link, with a 24 V PMDC example showing starting current, why stalled motors burn and a bench test.',
        'image' => '/wp-content/uploads/2026/12/back-emf-dc-motor-formula-significance.jpg'
    ],
    [
        'title' => 'How to Test a DC Motor with a Multimeter: Step-by-Step Guide',
        'url' => '/blog/how-to-test-dc-motor-with-multimeter/',
        'date' => '',
        'excerpt' => 'How to test DC motor with multimeter and megger: continuity, armature resistance, bar-to-bar, insulation and no-load checks, with clear pass/fail values.',
        'image' => '/wp-content/uploads/2026/12/how-to-test-dc-motor-with-multimeter.jpg'
    ],
    [
        'title' => 'DC Motor Carbon Brush: Function, Sparking Causes and When to Replace',
        'url' => '/blog/dc-motor-carbon-brush-function-sparking-replacement/',
        'date' => '',
        'excerpt' => 'DC motor carbon brush guide: why carbon is used, brush grades, normal vs harmful sparking, spring pressure, wear limits and how to replace and seat new brushes.',
        'image' => '/wp-content/uploads/2026/12/dc-motor-carbon-brush-function-sparking-replacement.jpg'
    ],
    [
        'title' => 'How to Reverse a DC Motor\'s Direction: Switch, Relay and H-Bridge Wiring',
        'url' => '/blog/how-to-reverse-dc-motor-direction-wiring/',
        'date' => '',
        'excerpt' => 'How to reverse DC motor direction: DPDT switch and relay wiring, interlocked contactors, H-bridge drivers, shunt and series motors and BLDC, with wiring tables.',
        'image' => '/wp-content/uploads/2026/12/how-to-reverse-dc-motor-direction-wiring.jpg'
    ],
    [
        'title' => 'DC Motor Speed Control Methods: Voltage, PWM, Field and Closed-Loop Control',
        'url' => '/blog/dc-motor-speed-control-methods-pwm/',
        'date' => '',
        'excerpt' => 'Compare DC motor speed control methods: resistor, armature voltage, field weakening, PWM and SCR drives, with worked examples and PWM frequency advice.',
        'image' => '/wp-content/uploads/2026/12/dc-motor-speed-control-methods-pwm.jpg'
    ],
    [
        'title' => 'Motor Duty Cycle S1 to S10 Explained (IEC 60034-1) with Examples',
        'url' => '/blog/motor-duty-cycle-s1-s2-s3-explained/',
        'date' => '',
        'excerpt' => 'Motor duty cycle S1 to S10 explained per IEC 60034-1: definitions, nameplate notation such as S3 25 %, typical uses and a worked 200 W sizing example.',
        'image' => '/wp-content/uploads/2026/12/motor-duty-cycle-s1-s2-s3-explained.jpg'
    ],
    [
        'title' => 'Motor IP Rating Chart: IP44 vs IP54 vs IP55 vs IP65 vs IP67 Explained',
        'url' => '/blog/motor-ip-rating-chart-ip54-ip55-ip65-ip67/',
        'date' => '',
        'excerpt' => 'Motor IP rating chart to IEC 60529 and IEC 60034-5: what each digit means, IP54 vs IP55 vs IP65 vs IP67, how the tests work and what Indian sites need.',
        'image' => '/wp-content/uploads/2026/12/motor-ip-rating-chart-ip54-ip55-ip65-ip67.jpg'
    ],
    [
        'title' => 'Motor HP to kW and Watts Conversion Chart (With DC Current at 12V, 24V and 48V)',
        'url' => '/blog/motor-hp-to-kw-watts-conversion-chart/',
        'date' => '',
        'excerpt' => 'Motor HP to kW chart from 1/8 to 10 HP: watts, metric HP, kW to HP, torque at common speeds and DC current at 12 V, 24 V and 48 V, with formulas shown.',
        'image' => '/wp-content/uploads/2026/12/motor-hp-to-kw-watts-conversion-chart.jpg'
    ],
    [
        'title' => 'Hall Sensor vs Sensorless BLDC Motor: How Each Works and Which to Choose',
        'url' => '/blog/hall-sensor-vs-sensorless-bldc-motor/',
        'date' => '',
        'excerpt' => 'How a hall sensor in BLDC motor control sets commutation, where sensorless start-up fails, plus a decision table for fans, pumps, EVs and AGVs.',
        'image' => '/wp-content/uploads/2026/12/hall-sensor-vs-sensorless-bldc-motor.jpg'
    ],
    [
        'title' => 'BLDC vs Induction Motor: Efficiency, Cost and Which Is Better',
        'url' => '/blog/bldc-vs-induction-motor-efficiency-cost/',
        'date' => '',
        'excerpt' => 'BLDC vs induction motor with real numbers: fan and 1 kW blower running costs at ₹8/kWh, BEE star ratings, part-load efficiency and where induction still wins.',
        'image' => '/wp-content/uploads/2026/12/bldc-vs-induction-motor-efficiency-cost.jpg'
    ],
    [
        'title' => 'BLDC Motor Lifespan: How Long Do Brushless Motors Last and What Shortens It?',
        'url' => '/blog/bldc-motor-lifespan-how-long-do-they-last/',
        'date' => '',
        'excerpt' => 'BLDC motor lifespan explained: bearing L10 life with the ISO 281 formula, grease, insulation and capacitor ageing, magnets, ingress and a long-life checklist.',
        'image' => '/wp-content/uploads/2026/12/bldc-motor-lifespan-how-long-do-they-last.jpg'
    ],
    [
        'title' => 'Treadmill Motor AC vs DC: Which Is Better and What the HP Rating Really Means',
        'url' => '/blog/treadmill-motor-ac-vs-dc/',
        'date' => '',
        'excerpt' => 'Treadmill motor AC or DC? Compare 180 V PMDC, AC with VFD and BLDC drives, see why CHP beats peak HP, and size the motor with a worked 100 kg runner example.',
        'image' => '/wp-content/uploads/2026/12/treadmill-motor-ac-vs-dc.jpg'
    ],
    [
        'title' => 'E-Rickshaw Motor Guide: BLDC vs PMDC, 1000W vs 1200W vs 1500W',
        'url' => '/blog/e-rickshaw-motor-bldc-1000w-1200w-guide/',
        'date' => '',
        'excerpt' => 'E rickshaw motor sizing for Indian OEMs and fleets: BLDC vs PMDC, 1000W vs 1200W vs 1500W, 48V vs 60V, controller limits and a worked 1-in-10 ramp example.',
        'image' => '/wp-content/uploads/2026/12/e-rickshaw-motor-bldc-1000w-1200w-guide.jpg'
    ],
    [
        'title' => 'Electric Wheelchair Motor: Choosing a 24V Geared DC Motor with Brake',
        'url' => '/blog/electric-wheelchair-motor-24v-geared-brake/',
        'date' => '',
        'excerpt' => 'Size an electric wheelchair motor: torque for a 1:12 ramp and kerb, 24 V battery current, worm vs parallel gearbox, fail-safe brake and ISO 7176 checks.',
        'image' => '/wp-content/uploads/2026/12/electric-wheelchair-motor-24v-geared-brake.jpg'
    ],
    [
        'title' => 'Solar Pump Motor: AC or DC? BLDC vs Induction for Solar Water Pumps',
        'url' => '/blog/solar-pump-motor-ac-or-dc-bldc/',
        'date' => '',
        'excerpt' => 'Solar pump motor AC or DC? Compare BLDC and induction motors on MNRE water-output benchmarks, low-light starting and array sizing, with a worked example.',
        'image' => '/wp-content/uploads/2026/12/solar-pump-motor-ac-or-dc-bldc.jpg'
    ],
    [
        'title' => 'AGV Motor Selection: How to Size Drive Motors for AGVs and AMRs',
        'url' => '/blog/agv-motor-selection-sizing-guide/',
        'date' => '',
        'excerpt' => 'AGV motor sizing for a 500 kg payload: rolling, slope and acceleration forces, gear ratio, RMS torque, 24V vs 48V, brakes and encoders in one worked example.',
        'image' => '/wp-content/uploads/2026/12/agv-motor-selection-sizing-guide.jpg'
    ],
    [
        'title' => 'Hospital Bed Motors and Linear Actuators: How to Choose a Reliable Drive',
        'url' => '/blog/hospital-bed-motor-linear-actuator-guide/',
        'date' => '',
        'excerpt' => 'Hospital bed motor guide for OEMs: size 24 V actuator force, stroke and speed, respect the 10% duty cycle, plan CPR release, IP rating and IEC 60601 checks.',
        'image' => '/wp-content/uploads/2026/12/hospital-bed-motor-linear-actuator-guide.jpg'
    ],
    [
        'title' => '12V DC Motor for Agricultural Sprayer Pumps: Selection, Battery Life and Failures',
        'url' => '/blog/12v-dc-motor-agricultural-sprayer-pump/',
        'date' => '',
        'excerpt' => 'How to specify a 12V DC motor agricultural sprayer pump: pressure, flow and current maths, 8 Ah vs 12 Ah battery runtime, double motors and field failures.',
        'image' => '/wp-content/uploads/2026/12/12v-dc-motor-agricultural-sprayer-pump.jpg'
    ],
    [
        'title' => 'Boom Barrier Motor: Types, Specifications and How to Choose',
        'url' => '/blog/boom-barrier-motor-types-selection/',
        'date' => '',
        'excerpt' => 'Choose the right boom barrier motor: AC vs 24 V DC vs BLDC, opening time vs boom length, toll-lane duty and a spring-balanced torque sizing example.',
        'image' => '/wp-content/uploads/2026/12/boom-barrier-motor-types-selection.jpg'
    ],
    [
        'title' => 'Types of Level Crossings in Indian Railways and How Electric Lifting Barriers Work',
        'url' => '/blog/level-crossing-gates-indian-railways-types/',
        'date' => '',
        'excerpt' => 'Types of level crossing in Indian Railways explained: TVU classes, manned vs unmanned, interlocked gates and how RDSO-approved electric lifting barriers work.',
        'image' => '/wp-content/uploads/2026/12/level-crossing-gates-indian-railways-types.jpg'
    ],
    [
        'title' => 'EV Motor Manufacturers in India: How to Choose a Traction Motor Supplier',
        'url' => '/blog/ev-motor-manufacturers-india-supplier-guide/',
        'date' => '',
        'excerpt' => 'Comparing EV motor manufacturers in India? Use segment fit, PMP localisation, IS 18073 test data and a weighted scorecard to pick a traction motor supplier.',
        'image' => '/wp-content/uploads/2026/12/ev-motor-manufacturers-india-supplier-guide.jpg'
    ],
    [
        'title' => 'Worm Gear Motor: How It Works, Efficiency, Self-Locking and Selection',
        'url' => '/blog/worm-gear-motor-working-efficiency-selection/',
        'date' => '',
        'excerpt' => 'Worm gear motor guide: how worm and wheel work, efficiency by ratio and lead angle, why self-locking fails under vibration, heat limits and a 24 V gate example.',
        'image' => '/wp-content/uploads/2026/12/worm-gear-motor-working-efficiency-selection.jpg'
    ],
    [
        'title' => 'Planetary Gear Motor: How It Works, Ratios, Backlash and How to Select One',
        'url' => '/blog/planetary-gear-motor-working-ratios-selection/',
        'date' => '',
        'excerpt' => 'Planetary gear motor guide: the sun-planet-ring ratio formula, stage efficiency, backlash in arc-min, overhung load and a 24 V BLDC two-stage sizing example.',
        'image' => '/wp-content/uploads/2026/12/planetary-gear-motor-working-ratios-selection.jpg'
    ],
    [
        'title' => 'DC Motor with Electromagnetic Brake: How It Works, Sizing and Wiring',
        'url' => '/blog/dc-motor-electromagnetic-brake-sizing-wiring/',
        'date' => '',
        'excerpt' => 'Size an electromagnetic brake for motor drives: spring-applied vs PM brakes, holding vs dynamic torque, a hoist worked example and safe wiring with suppression.',
        'image' => '/wp-content/uploads/2026/12/dc-motor-electromagnetic-brake-sizing-wiring.jpg'
    ],
    [
        'title' => 'Geared Motor Price in India: What Drives the Cost and How to Get an Accurate Quote',
        'url' => '/blog/geared-motor-price-in-india-cost-guide/',
        'date' => '',
        'excerpt' => 'Geared motor price in India explained: dated price bands from public listings, what drives the cost, a five-year running-cost example and how to get a quote.',
        'image' => '/wp-content/uploads/2026/12/geared-motor-price-in-india-cost-guide.jpg'
    ],
    [
        'title' => 'BLDC Motor Price in India: What a 250W to 3kW Motor Costs and Why',
        'url' => '/blog/bldc-motor-price-in-india-cost-factors/',
        'date' => '',
        'excerpt' => 'BLDC motor price in India explained: dated listing bands for 100 W to 3 kW, what magnets, controllers and testing add, and a payback example in rupees.',
        'image' => '/wp-content/uploads/2026/12/bldc-motor-price-in-india-cost-factors.jpg'
    ],
    [
        'title' => 'DC Motor HSN Code and GST Rate: 8501, Geared Motors and Controllers Explained',
        'url' => '/blog/dc-motor-hsn-code-gst-rate/',
        'date' => '',
        'excerpt' => 'DC motor HSN code guide: 8-digit 8501 codes by power, geared motors vs 8483 gearboxes, controller codes and the current 18% GST rate, with notifications.',
        'image' => '/wp-content/uploads/2026/12/dc-motor-hsn-code-gst-rate.jpg'
    ],
    [
        'title' => 'DC Motor Manufacturer in Gujarat: Sourcing PMDC, BLDC and Geared Motors',
        'url' => '/blog/dc-motor-manufacturer-in-gujarat/',
        'date' => '',
        'excerpt' => 'Looking for a DC motor manufacturer in Gujarat? See Globe Scott\'s Killa Pardi plant, what to check on a factory audit, and how to go from sample to production.',
        'image' => '/wp-content/uploads/2026/12/dc-motor-manufacturer-in-gujarat.jpg'
    ],
    [
        'title' => 'India Electric Motor Market Statistics 2027: BLDC, EV, Solar Pump and Efficiency Data',
        'url' => '/blog/india-electric-motor-market-statistics/',
        'date' => '',
        'excerpt' => 'Electric motor market in India stats: sourced market size estimates, BLDC fan output, e-3W sales, PM-KUSUM solar pumps and rare-earth magnet data.',
        'image' => '/wp-content/uploads/2026/12/india-electric-motor-market-statistics.jpg'
    ],
    [
        'title' => 'Why Does a DC Motor Overheat? 7 Common Causes and How to Fix Them',
        'url' => '/blog/why-does-a-dc-motor-overheat-causes-and-fixes/',
        'date' => 'October 19, 2026',
        'excerpt' => 'Why is your DC motor overheating? Discover the 7 root causes of DC motor thermal runaway—from mechanical overloads and voltage ripple to brush sparking—with field diagnostic steps and engineering fixes.',
        'image' => '/wp-content/uploads/2026/10/dc-motor-overheating-causes-and-fixes.jpg'
    ],
    [
        'title' => 'Why Is Your DC Motor Losing Torque Under Load? Causes and Solutions',
        'url' => '/blog/dc-motor-losing-torque-under-load-causes-solutions/',
        'date' => 'October 19, 2026',
        'excerpt' => 'A DC motor that once handled its load now bogs down or stalls. Learn how T = Kt × Ia points to the cause: demagnetised magnets, voltage sag, a low current limit, worn brushes, hot windings or driveline drag, plus a worked Kt test.',
        'image' => '/wp-content/uploads/2026/10/dc-motor-losing-torque-under-load-causes-solutions.jpg'
    ],
    [
        'title' => 'Why Does a DC Motor Run Slowly? Common Causes and Troubleshooting Steps',
        'url' => '/blog/dc-motor-running-slow-causes-troubleshooting/',
        'date' => 'October 19, 2026',
        'excerpt' => 'A slow DC motor is usually obeying its speed equation. Learn to separate no-load from on-load slowness, find voltage, PWM, resistance and gear ratio faults, and build a speed budget from simple meter and tachometer readings.',
        'image' => '/wp-content/uploads/2026/10/dc-motor-running-slow-causes-troubleshooting.jpg'
    ],
    [
        'title' => 'Why Does a DC Motor Draw Too Much Current? Causes and Solutions',
        'url' => '/blog/dc-motor-high-current-draw-causes-solutions/',
        'date' => 'October 19, 2026',
        'excerpt' => 'Current is a DC motor\'s torque gauge. Learn how to set no-load, full-load and locked-rotor baselines, trace excess amps to the load, the motor or the supply, and coordinate fuses, breakers and controller current limits.',
        'image' => '/wp-content/uploads/2026/10/dc-motor-high-current-draw-causes-solutions.jpg'
    ],
    [
        'title' => 'Why Does a DC Motor Keep Stopping During Operation?',
        'url' => '/blog/dc-motor-keeps-stopping-during-operation/',
        'date' => 'October 19, 2026',
        'excerpt' => 'A DC motor that runs, cuts out and restarts is being stopped by a protective trip, a momentary open circuit or a load event. Learn to read the stop pattern, log the event and pinpoint the cause.',
        'image' => '/wp-content/uploads/2026/10/dc-motor-keeps-stopping-during-operation.jpg'
    ],
    [
        'title' => 'Why Is Your Geared Motor Making Noise? Causes, Diagnosis and Solutions',
        'url' => '/blog/geared-motor-making-noise-causes-diagnosis-solutions/',
        'date' => 'October 19, 2026',
        'excerpt' => 'A whine, grind, knock or whistle from a geared motor points to a specific fault. Learn to calculate gear mesh frequencies, run a motor–gearbox–drive isolation test and fix gear, bearing, lubrication and PWM noise.',
        'image' => '/wp-content/uploads/2026/10/geared-motor-making-noise-causes-diagnosis-solutions.jpg'
    ],
    [
        'title' => 'Why Does a DC Motor Vibrate Excessively? How to Identify the Problem',
        'url' => '/blog/dc-motor-vibration-problems-how-to-identify/',
        'date' => 'October 19, 2026',
        'excerpt' => 'Excessive DC motor vibration has a signature. Learn to judge severity against ISO zones, measure at both bearings in three directions, and read the frequency peaks that point to unbalance, misalignment, bearings or the commutator.',
        'image' => '/wp-content/uploads/2026/10/dc-motor-vibration-problems-how-to-identify.jpg'
    ],
    [
        'title' => 'Why Does a DC Motor Fail to Start? A Troubleshooting Guide',
        'url' => '/blog/dc-motor-not-starting-troubleshooting-guide/',
        'date' => 'October 19, 2026',
        'excerpt' => 'A DC motor that will not start falls into one of three branches: no current, current but no rotation, or a start that needs a push. Use this safe fault tree, the starting-torque maths and a test table to find the cause fast.',
        'image' => '/wp-content/uploads/2026/10/dc-motor-not-starting-troubleshooting-guide.jpg'
    ],
    [
        'title' => 'How to Choose a Motor When Your Machine Cannot Handle the Required Load',
        'url' => '/blog/motor-insufficient-torque-under-load-how-to-choose/',
        'date' => 'October 19, 2026',
        'excerpt' => 'Heavier product, a faster cycle or a new fixture can leave a healthy motor short of torque. Learn how to re-measure the real load, check peak and RMS torque against the torque-speed curve, and choose the cheapest effective upgrade.',
        'image' => '/wp-content/uploads/2026/10/motor-insufficient-torque-under-load-how-to-choose.jpg'
    ],
    [
        'title' => 'Why Does Your Conveyor Motor Struggle to Move Heavy Loads?',
        'url' => '/blog/conveyor-motor-overload-heavy-loads/',
        'date' => 'October 19, 2026',
        'excerpt' => 'Conveyor runs empty but stalls or overheats with product on it? Learn how to calculate belt pull, drum torque and loaded restart torque, find seized idlers, slip and accumulation drag, and choose between a ramp, a new ratio or a larger geared motor.',
        'image' => '/wp-content/uploads/2026/10/conveyor-motor-overload-heavy-loads.jpg'
    ],
    [
        'title' => 'How to Solve Speed Fluctuations in Motor-Driven Machinery',
        'url' => '/blog/dc-motor-speed-fluctuation-solutions/',
        'date' => 'October 19, 2026',
        'excerpt' => 'Surging, hunting or load-dependent speed? Classify DC motor speed fluctuation by its pattern, calculate open-loop droop, choose feedback, tune the PI loop without hunting and rule out belt, backlash and commutator causes.',
        'image' => '/wp-content/uploads/2026/10/dc-motor-speed-fluctuation-solutions.jpg'
    ],
    [
        'title' => 'Why Does an Automatic Door Motor Fail to Open or Close Properly?',
        'url' => '/blog/automatic-door-motor-problems-open-close/',
        'date' => 'October 19, 2026',
        'excerpt' => 'A door that reverses for no reason or a gate that will not close is often a sensor, track or battery fault rather than a failed motor. Learn a three-step triage, gate force and wind-load maths, and fixes for seven common faults.',
        'image' => '/wp-content/uploads/2026/10/automatic-door-motor-problems-open-close.jpg'
    ],
    [
        'title' => 'How to Select a Replacement Motor When the Original Model Is Discontinued',
        'url' => '/blog/discontinued-motor-replacement-selection-guide/',
        'date' => 'October 19, 2026',
        'excerpt' => 'Your motor model is discontinued. Learn how to capture its back-EMF constant, resistance and interface dimensions, measure the real load, and choose and validate a drop-in, adaptor or custom-equivalent replacement.',
        'image' => '/wp-content/uploads/2026/10/discontinued-motor-replacement-selection-guide.jpg'
    ],
    [
        'title' => 'Why Is Your Winch Motor Unable to Lift the Required Load?',
        'url' => '/blog/winch-motor-insufficient-torque-lifting-load/',
        'date' => 'October 19, 2026',
        'excerpt' => 'Line pull falls with every rope layer, a self-locking worm can waste over half the motor torque, and a tired battery or corroded lug can stall a lift. Work through the numbers layer by layer and find the cheapest fix.',
        'image' => '/wp-content/uploads/2026/10/winch-motor-insufficient-torque-lifting-load.jpg'
    ],
    [
        'title' => 'How to Reduce Frequent Motor Failures in Industrial Cleaning Machines',
        'url' => '/blog/industrial-cleaning-machine-motor-problems-failures/',
        'date' => 'October 19, 2026',
        'excerpt' => 'Scrubber-drier and sweeper motors fail for a short list of reasons: washdown water, deck pressure set too high, flat batteries, steep ramps, dust and heat. See the maths behind deck and ramp overloads and the routine that prevents repeat failures.',
        'image' => '/wp-content/uploads/2026/10/industrial-cleaning-machine-motor-problems-failures.jpg'
    ],
    [
        'title' => 'Why Does Your Motor and Gearbox Combination Fail to Deliver the Required Output?',
        'url' => '/blog/motor-gearbox-sizing-problems-output/',
        'date' => 'October 19, 2026',
        'excerpt' => 'A motor and a gearbox can each be adequate yet fail together. Learn how gearbox efficiency, speed droop, stall torque, service factor, reflected inertia, thermal limits and overhung load make geared drives miss their required output.',
        'image' => '/wp-content/uploads/2026/10/motor-gearbox-sizing-problems-output.jpg'
    ],
    [
        'title' => 'How to Choose the Right DC Motor When Space Inside Your Machine Is Limited',
        'url' => '/blog/compact-dc-motor-selection-limited-space/',
        'date' => 'October 19, 2026',
        'excerpt' => 'Short of space for the drive? Motor size is set by torque, not power. Learn how torque per rotor volume, a faster motor with a gearhead, gearhead geometry, BLDC vs PMDC and frame cooling decide what fits inside a tight machine envelope.',
        'image' => '/wp-content/uploads/2026/10/compact-dc-motor-selection-limited-space.jpg'
    ],
    [
        'title' => 'How to Select a Motor When You Need High Torque at Low Speed',
        'url' => '/blog/high-torque-low-speed-dc-motor-selection/',
        'date' => 'October 19, 2026',
        'excerpt' => 'Why turning the voltage down is the wrong way to get low speed, and how to size a geared PMDC or BLDC drive instead: output power, base speed, ratio, gear type, brake, and a worked 50 Nm at 30 rpm example.',
        'image' => '/wp-content/uploads/2026/10/high-torque-low-speed-dc-motor-selection.jpg'
    ],
    [
        'title' => 'What Happens When You Choose the Wrong Motor Voltage? Common Problems and Solutions',
        'url' => '/blog/wrong-motor-voltage-problems-solutions/',
        'date' => 'October 19, 2026',
        'excerpt' => 'What really happens when a DC motor runs on the wrong voltage: overspeed, sparking, demagnetising currents, weak starts and extra current draw, plus 12/24/48 V trade-offs, a 24 V motor on 36 V worked example and how rewinding works.',
        'image' => '/wp-content/uploads/2026/10/wrong-motor-voltage-problems-solutions.jpg'
    ],
    [
        'title' => 'How to Prevent Motor Overheating in Continuous-Duty Applications',
        'url' => '/blog/continuous-duty-motor-overheating-prevention/',
        'date' => 'October 19, 2026',
        'excerpt' => 'Motors on 24/7 duty never get a rest period to cool down. Learn how to size for S1 duty using RMS torque, a hot-resistance loss budget, thermal resistance, ambient and altitude derating, IC cooling codes and the right thermal protection.',
        'image' => '/wp-content/uploads/2026/10/continuous-duty-motor-overheating-prevention.jpg'
    ],
    [
        'title' => 'How to Choose a Motor for Frequent Start-Stop Applications',
        'url' => '/blog/motor-for-frequent-start-stop-applications/',
        'date' => 'October 19, 2026',
        'excerpt' => 'Hundreds of starts an hour change how a motor must be sized. Learn how S4 and S5 duty, reflected inertia, heat per start, RMS current and the braking method decide the motor, with a worked turntable-drive example and brake-life guidance.',
        'image' => '/wp-content/uploads/2026/10/motor-for-frequent-start-stop-applications.jpg'
    ],
    [
        'title' => 'How to Select a Motor When Standard Sizes Do Not Fit Your Equipment',
        'url' => '/blog/custom-motor-design-non-standard-sizes/',
        'date' => 'October 19, 2026',
        'excerpt' => 'When no catalogue motor fits your equipment, change as little as possible. See which shaft, flange, winding and stack-length changes are low effort, how to check a custom shaft at stall torque, and how to run a tolerance stack-up.',
        'image' => '/wp-content/uploads/2026/10/custom-motor-design-non-standard-sizes.jpg'
    ],
    [
        'title' => 'Why Does Your Battery-Powered Equipment Have Poor Motor Runtime?',
        'url' => '/blog/battery-powered-motor-efficiency-runtime/',
        'date' => 'October 19, 2026',
        'excerpt' => 'Why battery-powered equipment falls short of a shift: the runtime equation, Peukert\'s law, where a PMDC motor\'s efficiency peaks, wiring, gear and drag losses, and a worked energy budget that takes a trolley from 3.8 to 6.6 hours.',
        'image' => '/wp-content/uploads/2026/10/battery-powered-motor-efficiency-runtime.jpg'
    ],
    [
        'title' => 'How to Choose the Right Gear Ratio When Your Motor Speed Is Too High',
        'url' => '/blog/dc-motor-gear-ratio-selection-speed-too-high/',
        'date' => 'October 19, 2026',
        'excerpt' => 'Motor too fast for your machine? Learn to calculate the gear ratio from loaded motor speed, round to a standard ratio, keep PWM for small trims, and check speed tolerance and inertia, with a fully worked roller-drive example.',
        'image' => '/wp-content/uploads/2026/10/dc-motor-gear-ratio-selection-speed-too-high.jpg'
    ],
    [
        'title' => 'What Causes Railway Point Machine Failures, and Which Motor Parameters Should Be Checked?',
        'url' => '/blog/railway-point-machine-motor-problems-parameters/',
        'date' => 'October 19, 2026',
        'excerpt' => 'Many point failures start on the track, not in the motor. Learn how DC series point motors behave, which track and electrical faults cause failures, and which motor parameters to trend: current, throw time, terminal voltage, insulation resistance and brushes.',
        'image' => '/wp-content/uploads/2026/10/railway-point-machine-motor-problems-parameters.jpg'
    ],
    [
        'title' => 'How to Identify the Right Motor When Your Equipment Requires Precise Position Control',
        'url' => '/blog/motor-position-control-selection-guide/',
        'date' => 'October 19, 2026',
        'excerpt' => 'Precise positioning is a system property. Learn to separate resolution, accuracy and repeatability, compare steppers with closed-loop PMDC and BLDC servos, calculate encoder resolution at the output and budget for backlash, with a worked linear-axis example.',
        'image' => '/wp-content/uploads/2026/10/motor-position-control-selection-guide.jpg'
    ],
    [
        'title' => 'Why Do Custom Motor Projects Face Delays? Specifications Buyers Should Finalise Early',
        'url' => '/blog/custom-motor-manufacturing-delays-specifications/',
        'date' => 'October 19, 2026',
        'excerpt' => 'Most custom motor projects slip because the specification is still moving after samples are built. This guide maps the project stages, shows with worked numbers why late changes force a re-sample, and lists what OEM buyers should freeze early.',
        'image' => '/wp-content/uploads/2026/10/custom-motor-manufacturing-delays-specifications.jpg'
    ],
    [
        'title' => 'How to Avoid Choosing an Undersized Motor for Your Industrial Application',
        'url' => '/blog/undersized-motor-problems-how-to-avoid/',
        'date' => 'October 19, 2026',
        'excerpt' => 'Undersized motors are designed in one omission at a time. Learn the eight common sizing errors, a step-by-step method with separate peak, RMS, speed and growth margins, and a worked lead-screw lift table example that turns a 40 W guess into the right motor.',
        'image' => '/wp-content/uploads/2026/10/undersized-motor-problems-how-to-avoid.jpg'
    ],
    [
        'title' => 'Why Do Industrial Motors Fail Prematurely? A Maintenance and Selection Checklist',
        'url' => '/blog/industrial-motor-premature-failure-checklist/',
        'date' => 'October 19, 2026',
        'excerpt' => 'Most early motor failures trace back to six mechanisms: bearings, insulation ageing, moisture, brushes, power quality and mechanical stress. Learn to read the evidence, then use our maintenance and selection checklists to stop repeat failures.',
        'image' => '/wp-content/uploads/2026/10/industrial-motor-premature-failure-checklist.jpg'
    ],
    [
        'title' => 'How to Avoid Costly Mistakes When Sourcing Custom DC Motors for OEM Production',
        'url' => '/blog/custom-dc-motor-sourcing-oem-mistakes/',
        'date' => 'October 19, 2026',
        'excerpt' => 'The costliest mistakes in custom DC motor sourcing appear after the sample is approved. A worked TCO example in rupees, an AQL sampling calculation and a weighted supplier scorecard show OEM buyers what to check and what to put in writing.',
        'image' => '/wp-content/uploads/2026/10/custom-dc-motor-sourcing-oem-mistakes.jpg'
    ],
    [
        'title' => 'Motor Testing Standards: What Happens Before a Unit Ships',
        'url' => '/blog/electric-motor-testing-standards-before-a-unit-ships/',
        'date' => 'September 2, 2026',
        'excerpt' => 'The actual test sequence a motor passes before dispatch: magnet flux and coercive force checks, ultrasonic flaw detection on every magnet, armature testing, dynamometer verification and endurance testing at rated load.',
        'image' => '/wp-content/uploads/2026/09/electric-motor-testing-standards-inspection.jpg'
    ],
    [
        'title' => 'PMDC vs BLDC Motors: Which One Actually Fits Your Application',
        'url' => '/blog/pmdc-vs-bldc-motor-application-fit-guide/',
        'date' => 'September 1, 2026',
        'excerpt' => 'Decide on real criteria instead of habit: torque curve behaviour, duty cycle, controller cost and five-year brush wear economics, with a scoring checklist you can apply to your own machine.',
        'image' => '/wp-content/uploads/2026/09/pmdc-vs-bldc-motor-selection-guide.jpg'
    ],
    [
        'title' => 'Custom Motor Specifications: What to Bring to Your First Call',
        'url' => '/blog/custom-motor-specification-checklist-first-call/',
        'date' => 'August 31, 2026',
        'excerpt' => 'The five numbers every motor RFQ needs on day one, the duty and ambient data that changes the design, and the mounting details that cause redesign when they arrive late.',
        'image' => '/wp-content/uploads/2026/09/custom-motor-specification-rfq-checklist.jpg'
    ],
    [
        'title' => 'Motor Efficiency Ratings Explained for Equipment Buyers',
        'url' => '/blog/motor-efficiency-ratings-explained-for-equipment-buyers/',
        'date' => 'August 30, 2026',
        'excerpt' => 'A worked three-shift operating cost example, why IE efficiency classes do not apply to DC motors, and the four questions to ask before comparing two efficiency numbers.',
        'image' => '/wp-content/uploads/2026/09/motor-efficiency-rating-testing-panel.jpg'
    ],
    [
        'title' => 'Brushed vs Brushless: The Maintenance Conversation Nobody Has Upfront',
        'url' => '/blog/brushed-vs-brushless-motor-maintenance-comparison/',
        'date' => 'August 29, 2026',
        'excerpt' => 'What actually wears in a brushed motor, what replaces that failure mode in a brushless one, and a five-year maintenance comparison built around what a planned stoppage really costs.',
        'image' => '/wp-content/uploads/2026/09/brushed-vs-brushless-motor-maintenance-workshop.jpg'
    ],
    [
        'title' => 'Motor Insulation Classes Explained: What Class F vs Class H Actually Means',
        'url' => '/blog/motor-insulation-classes-explained-class-f-vs-class-h/',
        'date' => 'August 28, 2026',
        'excerpt' => 'Class B, F and H temperature limits, how ambient plus winding rise plus hot spot add up to the class figure, and why exceeding the rating halves insulation life rather than degrading performance.',
        'image' => '/wp-content/uploads/2026/09/motor-insulation-class-thermal-rating.jpg'
    ],
    [
        'title' => 'What “Made in India Since 1985” Actually Means for Motor Reliability',
        'url' => '/blog/made-in-india-since-1985-motor-reliability/',
        'date' => 'August 27, 2026',
        'excerpt' => 'Why four decades in one plant matters when choosing an Indian electric motor manufacturer: tooling maturity, accumulated failure-mode history, magnet quality control and verifiable supply continuity.',
        'image' => '/wp-content/uploads/2026/09/indian-electric-motor-manufacturing-plant.jpg'
    ],
    [
        'title' => 'Where PMDC Motors Show Up in HVAC and Appliance Equipment',
        'url' => '/blog/pmdc-motors-in-hvac-and-appliance-equipment/',
        'date' => 'August 26, 2026',
        'excerpt' => 'Blower and fan torque profiles, appliance drive economics, damper actuation, and an honest look at where a brushed motor is the wrong choice in continuously running HVAC equipment.',
        'image' => '/wp-content/uploads/2026/09/pmdc-motor-hvac-blower-fan-application.jpg'
    ],
    [
        'title' => 'Motor Mounting Configurations Explained',
        'url' => '/blog/motor-mounting-configurations-explained/',
        'date' => 'August 25, 2026',
        'excerpt' => 'B3 foot, B5 flange and B14 face mounting compared on geometry, load path, alignment and vibration, plus the four installation mistakes that quietly destroy motor bearings.',
        'image' => '/wp-content/uploads/2026/09/motor-mounting-configuration-technical-drawing.jpg'
    ],
    [
        'title' => 'Lead Times in Motor Manufacturing: What Actually Drives Them',
        'url' => '/blog/motor-manufacturing-lead-times-explained/',
        'date' => 'August 24, 2026',
        'excerpt' => 'Stock versus custom winding, magnet and gear supply, tooling and the approval loop account for almost all lead time variance. How to plan a production ramp against reality.',
        'image' => '/wp-content/uploads/2026/09/motor-manufacturing-lead-time-dispatch.jpg'
    ],
    [
        'title' => 'The Importance of Customization in PMDC Motor Design',
        'url' => '/blog/importance-of-customization-in-pmdc-motor-design/',
        'date' => 'August 22, 2026',
        'excerpt' => 'Winding, gear ratio, shaft, mounting and IP rating matched to your machine, what customisation genuinely cannot fix, and how a short design loop works when tooling is in-house.',
        'image' => '/wp-content/uploads/2026/09/custom-pmdc-motor-design-engineering.jpg'
    ],
    [
        'title' => 'Understanding the Benefits of PMDC Motors in Industrial Applications',
        'url' => '/blog/benefits-of-pmdc-motors-in-industrial-applications/',
        'date' => 'August 21, 2026',
        'excerpt' => 'High starting torque without a controller, near-linear speed control, compact frames from 25 W to 3000 W, and easy torque multiplication through a gearhead. Plus where a PMDC motor is the wrong answer.',
        'image' => '/wp-content/uploads/2026/09/pmdc-motor-industrial-application-production-line.jpg'
    ],
    [
        'title' => 'BLDC Motors vs PMDC Motors: Which is Right for Your Application?',
        'url' => '/blog/bldc-vs-pmdc-motors-which-is-right-for-your-application/',
        'date' => 'August 20, 2026',
        'excerpt' => 'A straight comparison from a manufacturer that builds both: commutation, efficiency, controller cost, lifespan and duty cycle, reduced to a two-question shortcut.',
        'image' => '/wp-content/uploads/2020/02/BRUSH-LESS-DC-MOTOR-FOR-RAILWAY-CARRIAGE-FANS-550x367.png'
    ],
    [
        'title' => 'Globe Scott Motors: Your Partner for Custom PMDC Motor Solutions',
        'url' => '/blog/custom-pmdc-motor-solutions-globe-scott-motors/',
        'date' => 'August 18, 2026',
        'excerpt' => 'Custom permanent magnet DC motors from 25 W to 3000 W, built in India since 1985. In-house tool room, computer-aided design, and dynamometer verification of every unit shipped.',
        'image' => '/wp-content/uploads/2026/09/custom-pmdc-motor-solutions-engineering-team.jpg'
    ],
    [
        'title' => 'What Is a PMDC Motor? Working, Advantages, Applications & Selection Guide',
        'url' => '/blog/what-is-pmdc-motor/',
        'date' => 'August 14, 2026',
        'excerpt' => 'Permanent Magnet Direct Current (PMDC) motors are a cornerstone of modern motion-control systems. Learn how PMDC motors work, Lorentz force physics, key advantages, industrial applications, FAQs, and selection guide.',
        'image' => '/wp-content/uploads/2020/02/Permanent-magnet-DC-Motors-550x367.png'
    ],
    [
        'title' => 'How to Select an Industrial Motor Manufacturer in India for Custom Motor Requirements',
        'url' => '/blog/select-industrial-motor-manufacturer-in-india-custom-requirements/',
        'date' => 'August 12, 2026',
        'excerpt' => 'Strategic guide to selecting an industrial motor manufacturer in India. Evaluate R&D capabilities, ISO quality certifications, testing facilities, and OEM customization.',
        'image' => '/wp-content/uploads/2020/02/industrial-automation-300x217-1.jpg'
    ],
    [
        'title' => 'Brushed DC vs Brushless DC Motors: Which Is Better for Industrial Applications?',
        'url' => '/blog/brushed-dc-vs-brushless-dc-motors-industrial-applications/',
        'date' => 'August 8, 2026',
        'excerpt' => 'Detailed comparison between Brushed DC (PMDC) & Brushless DC (BLDC) motors. Compare efficiency, maintenance, cost, speed control & selection factors for OEMs.',
        'image' => '/wp-content/uploads/2020/02/BRUSH-LESS-DC-MOTOR-FOR-RAILWAY-CARRIAGE-FANS-550x367.png'
    ],
    [
        'title' => 'DC Motor Maintenance: Common Problems, Troubleshooting & Preventive Maintenance',
        'url' => '/blog/dc-motor-maintenance-common-problems-troubleshooting-preventive/',
        'date' => 'August 5, 2026',
        'excerpt' => 'Complete technical guide to DC motor maintenance. Learn carbon brush inspection, commutator resurfacing, insulation resistance testing, and troubleshooting routines.',
        'image' => '/wp-content/uploads/2020/02/Permanent-Magnet-DC-Motors-1-550x367.png'
    ],
    [
        'title' => 'How to Choose the Right Motor Power, RPM and Gear Ratio for Your Machine',
        'url' => '/blog/how-to-choose-right-motor-power-rpm-and-gear-ratio/',
        'date' => 'August 1, 2026',
        'excerpt' => 'Practical guide to selecting motor power (Watts/HP), base RPM & gear ratios for OEM machinery. Learn duty cycle sizing, thermal limits & gearhead selection.',
        'image' => '/wp-content/uploads/2020/02/A114-SERIES-GEARED-MOTORS-550x367.png'
    ],
    [
        'title' => 'Motor Torque and Speed Calculation: A Practical Guide for Industrial Applications',
        'url' => '/blog/motor-torque-and-speed-calculation-practical-guide-industrial-applications/',
        'date' => 'July 28, 2026',
        'excerpt' => 'Practical engineering guide to motor torque and speed calculations. Step-by-step formulas for torque, RPM, power, gear ratios, and inertia matching.',
        'image' => '/wp-content/uploads/2020/02/A92-SERIES-GEARED-MOTORS-550x367.png'
    ],
    [
        'title' => 'Custom DC Motors: How Manufacturers Design Motors for Specific Applications',
        'url' => '/blog/custom-dc-motors-design-for-specific-applications/',
        'date' => 'July 25, 2026',
        'excerpt' => 'Inside look at custom DC motor engineering. Learn how manufacturers customize armature windings, magnetic circuits, shafts, enclosures, and gearheads for OEMs.',
        'image' => '/wp-content/uploads/2020/02/A80-SERIES-GEARED-MOTORS-550x367.png'
    ],
    [
        'title' => 'Geared PMDC Motor: Working, Benefits, Applications & Selection Guide',
        'url' => '/blog/geared-pmdc-motor-working-benefits-applications-selection-guide/',
        'date' => 'July 24, 2026',
        'excerpt' => 'In-depth guide to Geared PMDC Motors. Discover how gear reduction multiplies torque, gearhead types (planetary, spur, worm), industrial applications, FAQs, and sizing formulas.',
        'image' => '/wp-content/uploads/2020/02/PMDC-GEARED-MOTORS.png'
    ],
    [
        'title' => 'DC Gear Motors for Winches: Torque, Speed & Load Selection Guide',
        'url' => '/blog/dc-gear-motors-for-winches-torque-speed-load-selection-guide/',
        'date' => 'July 20, 2026',
        'excerpt' => 'Engineering guide to DC gear motors for industrial winches & hoists. Learn line pull torque calculations, gear ratios, self-locking brakes & duty cycle sizing.',
        'image' => '/wp-content/uploads/2020/02/D144-SERIES-550x367.png'
    ],
    [
        'title' => 'How to Choose the Right PMDC Motor for Industrial Applications',
        'url' => '/blog/how-to-choose-pmdc-motor-industrial-applications/',
        'date' => 'July 20, 2026',
        'excerpt' => 'Step-by-step buyer guide for specifying PMDC motors for automation, conveyors, pumps, and medical devices. Includes torque calculations, IP protection ratings, and selection steps.',
        'image' => '/wp-content/uploads/2020/02/pmdc-motors.png'
    ],
    [
        'title' => 'PMDC Motor vs BLDC Motor: Which Motor Is Right for Your Application?',
        'url' => '/blog/pmdc-motor-vs-bldc-motor-comparison/',
        'date' => 'July 16, 2026',
        'excerpt' => 'Head-to-head engineering comparison of Brushed PMDC vs Brushless BLDC motors. Compare efficiency, lifespan, drive controllers, maintenance requirements, and cost factors.',
        'image' => '/wp-content/uploads/2020/02/Permanent-magnet-DC-Motors_2-550x367.png'
    ],
    [
        'title' => 'PMDC Transaxle Motors for Golf Carts and Small Electric Vehicles',
        'url' => '/blog/pmdc-transaxle-motors-for-golf-carts-and-small-evs/',
        'date' => 'July 15, 2026',
        'excerpt' => 'Engineering guide to PMDC transaxle motors for golf carts, campus buggies & small electric utility vehicles. Learn torque calculations, hill climbing & battery selection.',
        'image' => '/wp-content/uploads/2020/02/PMDC-Transaxel.png'
    ],
    [
        'title' => 'PMDC Motor Manufacturer in India: Complete Buyer’s Guide',
        'url' => '/blog/pmdc-motor-manufacturer-in-india-buyers-guide/',
        'date' => 'July 12, 2026',
        'excerpt' => 'Comprehensive buyer guide for sourcing PMDC motors in India. Learn quality standards (ISO, CE, ROHS), custom motor options, supply chain advantages, and RFP tips.',
        'image' => '/wp-content/uploads/2020/02/PMDC-GEARED-MOTORS.png'
    ],
    [
        'title' => 'PMDC Transaxle: Working, Features, Applications & Buying Guide',
        'url' => '/blog/pmdc-transaxle-working-features-applications-buying-guide/',
        'date' => 'July 10, 2026',
        'excerpt' => 'Comprehensive guide to PMDC transaxle drive units. Learn internal differential mechanics, gear ratios, electromagnetic brakes, applications & OEM buying tips.',
        'image' => '/wp-content/uploads/2020/02/PMDC-Transaxel.png'
    ],
    [
        'title' => 'Custom Geared PMDC Motors: How to Select the Right Gear Ratio and Torque',
        'url' => '/blog/custom-geared-pmdc-motors-gear-ratio-torque-selection/',
        'date' => 'July 8, 2026',
        'excerpt' => 'Technical guide to selecting custom gear ratios and output torque for PMDC geared motors. Covers gearhead efficiency, self-locking worm drives, and thermal rating considerations.',
        'image' => '/wp-content/uploads/2020/02/geared-motors.png'
    ],
    [
        'title' => 'Motors for Industrial Cleaning Machines: PMDC Motor and Transaxle Applications',
        'url' => '/blog/motors-for-industrial-cleaning-machines-pmdc-transaxle-applications/',
        'date' => 'July 5, 2026',
        'excerpt' => 'Engineering guide to motors for industrial cleaning machines. Learn PMDC motor & transaxle selection for floor scrubbers, sweepers & vacuum equipment.',
        'image' => '/wp-content/uploads/2020/02/PMDC-Transaxel.png'
    ],
    [
        'title' => 'Geared Motor vs Standard DC Motor: Key Differences Explained',
        'url' => '/blog/geared-motor-vs-standard-dc-motor-key-differences/',
        'date' => 'July 5, 2026',
        'excerpt' => 'Compare direct-drive standard DC motors vs geared DC motors. Learn how gear reduction alters speed, multiplies torque, affects efficiency, and impacts machine physical envelope.',
        'image' => '/wp-content/uploads/2020/02/geared-motors.png'
    ],
    [
        'title' => 'Electric Motors for Material Handling Equipment: Types & Selection Guide',
        'url' => '/blog/electric-motors-for-material-handling-equipment-types-selection/',
        'date' => 'July 1, 2026',
        'excerpt' => 'Engineering guide to electric motors for material handling equipment. Learn motor selection for AGVs, forklifts, conveyors, pallet trucks & transaxles.',
        'image' => '/wp-content/uploads/2020/02/material-handling-300x217-1.jpg'
    ],
    [
        'title' => 'BLDC Motor Manufacturer in India: Applications, Benefits & Selection Guide',
        'url' => '/blog/bldc-motor-manufacturer-in-india-guide/',
        'date' => 'July 1, 2026',
        'excerpt' => 'Buyer guide to Brushless DC (BLDC) motors in India. Covers high energy efficiency, low noise, maintenance-free operation, industrial applications, and sourcing tips.',
        'image' => '/wp-content/uploads/2020/02/BRUSH-LESS-DC-MOTOR-FOR-RAILWAY-CARRIAGE-FANS-550x367.png'
    ],
    [
        'title' => 'BLDC Motor vs PMDC Motor: Efficiency, Cost, Speed & Maintenance Comparison',
        'url' => '/blog/bldc-motor-vs-pmdc-motor-efficiency-cost-maintenance/',
        'date' => 'June 28, 2026',
        'excerpt' => 'Detailed side-by-side analysis of BLDC vs PMDC motors. Evaluates energy efficiency ratings, electronic vs mechanical commutation, thermal limits, and total cost of ownership.',
        'image' => '/wp-content/uploads/2020/02/BRUSH-LESS-DC-MOTOR-FOR-RAILWAY-CARRIAGE-FANS-550x367.png'
    ],
    [
        'title' => 'DC Motors for Automatic Doors and Gates: How to Choose the Right Motor',
        'url' => '/blog/dc-motors-for-automatic-doors-and-gates-selection-guide/',
        'date' => 'June 25, 2026',
        'excerpt' => 'Engineering guide to selecting DC motors for automatic doors & sliding gates. Learn torque sizing, gear ratios, self-locking worm gearheads & encoder feedback.',
        'image' => '/wp-content/uploads/2020/02/PMDC-GEARED-MOTORS.png'
    ],
    [
        'title' => 'How to Select a BLDC Motor for Industrial Applications',
        'url' => '/blog/how-to-select-bldc-motor-industrial-applications/',
        'date' => 'June 25, 2026',
        'excerpt' => 'Step-by-step engineering roadmap for selecting Brushless DC motors. Learn how to calculate continuous vs peak torque, select Hall sensor drives, and match supply voltages.',
        'image' => '/wp-content/uploads/2020/02/BRUSH-LESS-DC-MOTOR-FOR-RAILWAY-CARRIAGE-FANS-550x367.png'
    ],
    [
        'title' => 'PMDC Motors for Pumps: Benefits, Applications & Selection Guide',
        'url' => '/blog/pmdc-motors-for-pumps-benefits-applications-selection-guide/',
        'date' => 'June 20, 2026',
        'excerpt' => 'Engineering guide to PMDC motors for hydraulic, diaphragm, water & agricultural pumps. Learn flow rate calculations, torque profiles, IP ratings & selection tips.',
        'image' => '/wp-content/uploads/2020/02/solur-pumps-300x217-1.jpg'
    ],
    [
        'title' => 'DC Motors for Railway Signalling Systems: Applications and Selection Factors',
        'url' => '/blog/dc-motors-for-railway-signalling-systems-applications-selection/',
        'date' => 'June 15, 2026',
        'excerpt' => 'Engineering guide to DC motors for railway signalling systems. Compare 110V & 24V DC motors, point machines, lifting barriers, IP67 protection & RDSO selection factors.',
        'image' => '/wp-content/uploads/2020/02/RAILWAY-SIGNALING-MOTORS.png'
    ],
    [
        'title' => 'RDSO Approved Railway Motors: What Buyers Need to Know',
        'url' => '/blog/rdso-approved-railway-motors-buyers-guide/',
        'date' => 'June 10, 2026',
        'excerpt' => 'Complete buyer guide to RDSO approved railway motors in India. Learn IRS specifications, testing standards, vendor registration & procurement guidelines.',
        'image' => '/wp-content/uploads/2020/02/AC-Motor-for-Point-Machine--550x367.png'
    ],
    [
        'title' => 'IP67 Motors for Railway Applications: Benefits, Protection & Performance',
        'url' => '/blog/ip67-motors-for-railway-applications-benefits-protection-performance/',
        'date' => 'June 5, 2026',
        'excerpt' => 'Engineering guide to IP67 waterproof motors for railway trackside applications. Learn ingress protection testing, monsoon flood resistance, thermal design & RDSO standards.',
        'image' => '/wp-content/uploads/2020/02/railroad-tracks-in-city-258510.jpg'
    ],
    [
        'title' => 'Railway Electric Lifting Barrier: Working, Features, Benefits & Applications',
        'url' => '/blog/railway-electric-lifting-barrier-working-features-applications/',
        'date' => 'June 1, 2026',
        'excerpt' => 'Engineering guide to railway electric lifting barriers for level crossings. Learn motor drive mechanics, counterbalancing, IP67 sealing, safety features & RDSO standards.',
        'image' => '/wp-content/uploads/2020/02/electrical-lifting-barrier-300x217-1.jpg'
    ],
    [
        'title' => 'Electric Point Machine: How It Works and Why It Is Important in Railway Signalling',
        'url' => '/blog/electric-point-machine-working-importance-railway-signalling/',
        'date' => 'May 25, 2026',
        'excerpt' => 'Learn how an electric point machine works in railway signalling. Discover internal motor drive mechanics, locking mechanisms, safety importance & RDSO standards.',
        'image' => '/wp-content/uploads/2020/02/Electric-Point-GSM-143-min-1-250x180-1.png'
    ],
    [
        'title' => 'Point Machine Motor for Railway Signalling: Working, Features & Applications',
        'url' => '/blog/point-machine-motor-for-railway-signalling-working-features-applications/',
        'date' => 'May 20, 2026',
        'excerpt' => 'Technical guide to point machine motors for railway signalling. Learn working principles, stroke torque calculations, friction clutch safety, IP67 protection & RDSO specs.',
        'image' => '/wp-content/uploads/2020/02/Electric-Point-GSM-220-min-1-250x180-1.png'
    ],
    [
        'title' => 'Railway Signalling Motors: Types, Applications & Safety Requirements',
        'url' => '/blog/railway-signalling-motors-types-applications-safety-requirements/',
        'date' => 'May 15, 2026',
        'excerpt' => 'Comprehensive guide to railway signalling motors. Learn about point machine motors, barrier drives, IP67 sealing, RDSO safety standards & application selection.',
        'image' => '/wp-content/uploads/2020/02/RAILWAY-SIGNALING-MOTORS.png'
    ]
];

// --- Pagination Logic (9 blogs per page in a 3x3 grid) ---
$per_page = 9;
$total_posts = count($all_posts);
$total_pages = (int)ceil($total_posts / $per_page);

$current_page_num = isset($_GET['page']) ? (int)$_GET['page'] : 1;
if ($current_page_num < 1) {
    $current_page_num = 1;
} elseif ($current_page_num > $total_pages) {
    $current_page_num = $total_pages;
}

$offset = ($current_page_num - 1) * $per_page;
$posts = array_slice($all_posts, $offset, $per_page);
?>

<!-- Custom CSS for 3x3 Grid Cards -->
<style>
.blog-grid-card {
    transition: transform 0.25s ease, box-shadow 0.25s ease;
    border: 1px solid #e2e8f0;
    border-radius: 8px;
    overflow: hidden;
    background: #ffffff;
    display: flex;
    flex-direction: column;
    height: 100%;
}
.blog-grid-card:hover {
    transform: translateY(-5px);
    box-shadow: 0 12px 24px rgba(0, 0, 0, 0.12);
}
.blog-grid-card .img-wrapper {
    position: relative;
    overflow: hidden;
    height: 210px;
    background-color: #f8f9fa;
}
.blog-grid-card .img-wrapper img {
    width: 100%;
    height: 100%;
    object-fit: cover;
    transition: transform 0.3s ease;
}
.blog-grid-card:hover .img-wrapper img {
    transform: scale(1.05);
}
.blog-grid-card .card-body-content {
    padding: 20px;
    display: flex;
    flex-direction: column;
    flex-grow: 1;
}
.blog-grid-card .meta-info {
    font-size: 12px;
    font-weight: 600;
    color: #eb9600;
    text-transform: uppercase;
    letter-spacing: 0.5px;
    margin-bottom: 8px;
}
.blog-grid-card .post-title-heading {
    font-size: 17px;
    font-weight: 700;
    line-height: 1.4;
    margin-bottom: 12px;
}
.blog-grid-card .post-title-heading a {
    color: #1a202c;
    text-decoration: none;
    transition: color 0.2s ease;
}
.blog-grid-card .post-title-heading a:hover {
    color: #eb9600;
}
.blog-grid-card .post-excerpt-text {
    font-size: 14px;
    color: #4a5568;
    line-height: 1.6;
    margin-bottom: 20px;
    flex-grow: 1;
}
.blog-grid-card .read-more-btn {
    display: inline-block;
    background-color: #eb9600;
    color: #ffffff;
    font-weight: 700;
    font-size: 13px;
    padding: 8px 18px;
    border-radius: 4px;
    text-decoration: none;
    transition: background-color 0.2s ease;
    align-self: flex-start;
}
.blog-grid-card .read-more-btn:hover {
    background-color: #d18400;
    color: #ffffff;
}
</style>

<!-- End of Header ============================================= -->
<main class="normal-footer">
<!-- breadcrumb -->
<section class="breadcrumb-area breadcrumb-bg image-overlay" style="background-image: url(/wp-content/uploads/2020/02/AdobeStock_115615488_Preview-e1581314210869.jpeg);">
<div class="container">
<div class="row">
<div class="col-12 text-center">
<div class="page-title header1-height">
<h1>Blog & Knowledge Center</h1>
<nav aria-label="breadcrumb">
<ol class="breadcrumb justify-content-center">
<li class="breadcrumb-item"><a class="home" href="/">Home</a></li>
<li class="breadcrumb-item active">Blog</li>
</ol>
</nav>
</div>
</div>
</div>
</div>
</section>
<!-- breadcrumb-end -->

<section class="blog-area pb-70 pt-80">
<div class="container">

<div class="row mb-4">
<div class="col-12 d-flex justify-content-between align-items-center">
<h2 style="font-size: 24px; font-weight: 700; color: #2d3748; margin: 0;">Latest Technical Articles</h2>
<span style="font-size: 14px; color: #718096; font-weight: 500;">Showing <?php echo $offset + 1; ?>–<?php echo min($offset + $per_page, $total_posts); ?> of <?php echo $total_posts; ?> articles</span>
</div>
</div>

<!-- ========== 3x3 Card Grid (9 Blogs Per Page) ========== -->
<div class="row">
<?php foreach ($posts as $post): ?>
<div class="col-lg-4 col-md-6 mb-4 d-flex align-items-stretch">
<article class="blog-grid-card">
<div class="img-wrapper">
<a href="<?php echo $post['url']; ?>">
<img alt="<?php echo htmlspecialchars($post['title']); ?>" loading="lazy" src="<?php echo $post['image']; ?>"/>
</a>
</div>
<div class="card-body-content">
<div class="meta-info">
GLOBE SCOTT MOTORS
</div>
<h3 class="post-title-heading">
<a href="<?php echo $post['url']; ?>"><?php echo $post['title']; ?></a>
</h3>
<p class="post-excerpt-text"><?php echo $post['excerpt']; ?></p>
<a class="read-more-btn" href="<?php echo $post['url']; ?>">Read Article →</a>
</div>
</article>
</div>
<?php endforeach; ?>
</div>

<!-- ========== Pagination Controls ========== -->
<?php if ($total_pages > 1): ?>
<div class="row mt-4 mb-5">
<div class="col-12 text-center">
<nav aria-label="Blog Page Navigation">
<ul class="pagination justify-content-center" style="display: inline-flex; gap: 8px; list-style: none; padding: 0; margin: 0;">

<?php if ($current_page_num > 1): ?>
<li class="page-item">
<a class="page-link" href="/blog/index.php?page=<?php echo $current_page_num - 1; ?>" style="padding: 10px 18px; border: 1px solid #eb9600; color: #eb9600; background: #fff; font-weight: bold; border-radius: 4px; text-decoration: none;">« Prev</a>
</li>
<?php endif; ?>

<?php for ($p = 1; $p <= $total_pages; $p++): ?>
<li class="page-item <?php echo ($p === $current_page_num) ? 'active' : ''; ?>">
<a class="page-link" href="/blog/index.php?page=<?php echo $p; ?>" style="padding: 10px 18px; border: 1px solid #eb9600; color: <?php echo ($p === $current_page_num) ? '#ffffff' : '#eb9600'; ?>; background: <?php echo ($p === $current_page_num) ? '#eb9600' : '#ffffff'; ?>; font-weight: bold; border-radius: 4px; text-decoration: none;">
<?php echo $p; ?>
</a>
</li>
<?php endfor; ?>

<?php if ($current_page_num < $total_pages): ?>
<li class="page-item">
<a class="page-link" href="/blog/index.php?page=<?php echo $current_page_num + 1; ?>" style="padding: 10px 18px; border: 1px solid #eb9600; color: #eb9600; background: #fff; font-weight: bold; border-radius: 4px; text-decoration: none;">Next »</a>
</li>
<?php endif; ?>

</ul>
</nav>
</div>
</div>
<?php endif; ?>

</div>
</section>
</main>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
