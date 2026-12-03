<?php

/*
 |--------------------------------------------------------------------------
 | Static demo builder
 |--------------------------------------------------------------------------
 |
 | Renders the real Blade views with sample data and writes them as plain
 | HTML to docs/, so the site can be shown on GitHub Pages without PHP or a
 | database. tools/static-demo/demo.js stands in for the server: it answers
 | the /login and /api/* requests in the browser and keeps changes in the
 | visitor's localStorage.
 |
 | Usage:  php tools/build-static-demo.php
 |
 */

$root = dirname(__DIR__);
$out  = $root . '/docs';

require $root . '/vendor/autoload.php';
$app = require $root . '/bootstrap/app.php';
$app->make(Illuminate\Contracts\Console\Kernel::class)->bootstrap();

// Render without a database: array sessions and a fixed base URL.
config(['session.driver' => 'array', 'app.url' => 'http://demo.local']);
$request = Illuminate\Http\Request::create('http://demo.local/');
$app->instance('request', $request);
$session = $app['session']->driver();
$session->start();
$request->setLaravelSession($session);

/* ---------------------------------------------------------------------
 | Sample data (also written to docs/js/demo-data.js for the browser)
 * ------------------------------------------------------------------- */
$demo = [
    'login' => ['email' => 'test@example.com', 'password' => 'password'],
    'company' => [
        'company_name' => 'Acme Robotics',
        'description'  => 'We build robotics tooling for manufacturing teams and love working with students on real-world automation projects.',
        'contact_name' => 'Laura de Vries',
        'email'        => 'hello@acmerobotics.nl',
        'phone'        => '+31 6 1234 5678',
        'website'      => 'www.acmerobotics.nl',
        'city'         => 'Leeuwarden, NL',
        'status'       => 'approved',
    ],
    'assignments' => [
        ['id' => 1, 'title' => 'Frontend Intern', 'desc' => 'Help us build internal dashboards using modern JavaScript.', 'status' => 'Published'],
        ['id' => 2, 'title' => 'Sensor Data Dashboard', 'desc' => 'Design and build a dashboard that visualises live sensor data from our robot arms.', 'status' => 'Published'],
        ['id' => 3, 'title' => 'UX Research Warehouse App', 'desc' => 'Interview warehouse staff and turn the findings into a clickable prototype.', 'status' => 'Published'],
        ['id' => 4, 'title' => 'Robotics Research Assistant', 'desc' => 'Assist our engineering team with sensor calibration experiments.', 'status' => 'Draft'],
    ],
    'applicants' => [
        ['id' => 1, 'assignment_id' => 1, 'name' => 'Sarah Miller', 'status' => 'pending', 'date' => '2026-11-24', 'motivation' => 'I have built three React projects and would love hands-on experience with a real product team.'],
        ['id' => 2, 'assignment_id' => 1, 'name' => 'Tom de Vries', 'status' => 'accepted', 'date' => '2026-11-21', 'motivation' => 'Frontend is my passion. I recently finished a course on accessible web design and want to apply it in practice.'],
        ['id' => 3, 'assignment_id' => 1, 'name' => 'Noah Bakker', 'status' => 'rejected', 'date' => '2026-11-18', 'motivation' => 'I am a second-year software student looking for my first internship in web development.'],
        ['id' => 4, 'assignment_id' => 2, 'name' => 'Emma Visser', 'status' => 'pending', 'date' => '2026-11-26', 'motivation' => 'I love turning data into clear charts and have experience with Chart.js and D3 from school projects.'],
        ['id' => 5, 'assignment_id' => 2, 'name' => 'Liam Jansen', 'status' => 'pending', 'date' => '2026-11-25', 'motivation' => 'Robotics and dashboards combined is exactly what I want to work on. I built a home-automation dashboard last year.'],
        ['id' => 6, 'assignment_id' => 3, 'name' => 'Sophie de Jong', 'status' => 'accepted', 'date' => '2026-11-20', 'motivation' => 'I study Communication & Multimedia Design and enjoy talking with users to find out what they really need.'],
    ],
];

/* ---------------------------------------------------------------------
 | Render the pages
 * ------------------------------------------------------------------- */
$c = (object) $demo['company'];

$pages = [
    'index.html' => view('login')->render(),
    'dashboard.html' => view('company_dashboard', [
        'company'         => $c,
        'assignmentsJson' => '[]',
        'statusLabel'     => ucfirst($c->status),
        'statusClass'     => $c->status === 'approved' ? 'badge' : '',
        'logoUrl'         => null,
        'galleryJson'     => '[]',
    ])->render(),
    'profile.html' => view('company_profile', [
        'company'  => $c,
        'name'     => e($c->company_name),
        'desc'     => e($c->description),
        'email'    => e($c->email),
        'phone'    => e($c->phone),
        'website'  => e($c->website),
        'location' => e($c->city),
        'logoUrl'  => null,
    ])->render(),
    'verify.html'  => view('verify_company')->render(),
    'pending.html' => view('pending_approval')->render(),
];

function staticize(string $html): string
{
    // Asset URLs -> relative paths (GitHub Pages serves the site from a sub-folder).
    $html = str_replace(['http://demo.local/', 'http://localhost/'], '', $html);

    // Internal links -> static files.
    $html = strtr($html, [
        'href="/dashboard"'         => 'href="dashboard.html"',
        'href="/profile"'           => 'href="profile.html"',
        'href="/verify"'            => 'href="verify.html"',
        'href="/login"'             => 'href="index.html"',
        'href="/pending-approval"'  => 'href="pending.html"',
    ]);

    // "Sign out" forms simply go back to the login page.
    $html = preg_replace('#<form method="POST" action="/logout"#', '<form method="GET" action="index.html"', $html);
    $html = preg_replace('#<form action="/logout" method="POST"#', '<form action="index.html" method="GET"', $html);
    $html = preg_replace('#\s*<input type="hidden" name="_token"[^>]*>#', '', $html);
    $html = preg_replace('#(<meta name="csrf-token" content=")[^"]*#', '$1demo', $html);

    // Assignments come from the demo store instead of the database.
    $html = preg_replace('#var INIT_ASSIGNMENTS = .*?;\s*$#m', 'var INIT_ASSIGNMENTS = PCDemo.assignments();', $html);

    // Demo layer: loaded first, hydrated right before the page scripts run.
    $html = str_replace('</head>', "  <script src=\"js/demo-data.js\"></script>\n  <script src=\"js/demo.js\"></script>\n</head>", $html);
    if (str_contains($html, '<script src="js/scripts.js">')) {
        $html = str_replace('<script src="js/scripts.js">', "<script>PCDemo.hydrate();</script>\n<script src=\"js/scripts.js\">", $html);
    } else {
        $html = preg_replace('#</body>#', "<script>PCDemo.hydrate();</script>\n</body>", $html, 1);
    }

    return $html;
}

/* ---------------------------------------------------------------------
 | Write docs/
 * ------------------------------------------------------------------- */
foreach (['', '/css', '/js'] as $dir) {
    if (! is_dir($out . $dir)) {
        mkdir($out . $dir, 0777, true);
    }
}

foreach ($pages as $file => $html) {
    file_put_contents("$out/$file", staticize($html));
}

copy("$root/public/css/styles.css", "$out/css/styles.css");
copy("$root/public/js/scripts.js", "$out/js/scripts.js");
copy("$root/public/favicon.ico", "$out/favicon.ico");
copy(__DIR__ . '/static-demo/demo.js', "$out/js/demo.js");
file_put_contents("$out/js/demo-data.js", 'window.PC_DEMO_DATA = ' . json_encode($demo, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) . ";\n");
file_put_contents("$out/.nojekyll", '');

echo "Static demo written to docs/ (" . count($pages) . " pages)\n";
