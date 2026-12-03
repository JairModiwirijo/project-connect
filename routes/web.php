<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\DB;
use Illuminate\Http\Request;

Route::get('/', function () {
    return redirect('/login');
});

/* ================================================
   DASHBOARD PAGE
   ================================================ */
Route::get('/dashboard', function () {
    $company_id = 1; // hardcoded for now, replace with auth()->id() when auth is set up

    $company = DB::table('company as c')
        ->join('users as u', 'u.id', '=', 'c.user_id')
        ->select('c.*', 'u.name as contact_name')
        ->where('c.id', $company_id)
        ->first();

    if (!$company) {
        abort(404, 'Company not found.');
    }

    $assignments = DB::table('assignment as a')
        ->leftJoin(DB::raw('(SELECT assignment_id, COUNT(*) as applicant_count FROM application GROUP BY assignment_id) as ap'), 'ap.assignment_id', '=', 'a.id')
        ->select('a.id', 'a.title', 'a.description as desc', 'a.is_published', DB::raw('COALESCE(ap.applicant_count, 0) as applicant_count'))
        ->where('a.company_id', $company_id)
        ->orderBy('a.created_at', 'desc')
        ->get();

    $assignmentsJson = $assignments->map(fn($a) => [
        'id'         => (int) $a->id,
        'title'      => $a->title,
        'desc'       => $a->desc,
        'applicants' => (int) $a->applicant_count,
        'status'     => $a->is_published ? 'Published' : 'Draft',
    ])->toJson();

    $statusLabel = ucfirst($company->status ?? '');
    $statusClass = ($company->status ?? '') === 'approved' ? 'badge' : '';

    $logoUrl = !empty($company->logo) ? asset('storage/' . $company->logo) : null;

    $galleryImages = DB::table('company_images')->where('company_id', $company_id)->get();
    $galleryJson = $galleryImages->map(fn($img) => [
        'id'  => $img->id,
        'url' => asset('storage/' . $img->image_path),
    ])->toJson();

    return view('company_dashboard', compact('company', 'assignmentsJson', 'statusLabel', 'statusClass', 'logoUrl', 'galleryJson'));
});

/* ================================================
   PROFILE PAGE
   ================================================ */
Route::get('/profile', function () {
    $company_id = 1;

    $company = DB::table('company as c')
        ->join('users as u', 'u.id', '=', 'c.user_id')
        ->select('c.*', 'u.name as contact_name')
        ->where('c.id', $company_id)
        ->first();

    if (!$company) {
        abort(404, 'Company not found.');
    }

    $name     = e($company->company_name ?? '');
    $desc     = e($company->description ?? '');
    $email    = e($company->email ?? '');
    $phone    = e($company->phone ?? '');
    $website  = e($company->website ?? '');
    $location = e($company->city ?? '');

    $logoUrl = !empty($company->logo) ? asset('storage/' . $company->logo) : null;

    return view('company_profile', compact('company', 'name', 'desc', 'email', 'phone', 'website', 'location', 'logoUrl'));
});

/* ================================================
   API — PROFILE
   ================================================ */
Route::post('/api/save-profile', function (Request $request) {
    try {
        $company_id = 1; // replace with auth when ready

        DB::table('company')
            ->where('id', $company_id)
            ->update([
                'company_name' => $request->input('name'),
                'description'  => $request->input('description'),
                'email'        => $request->input('email'),
                'phone'        => $request->input('phone'),
                'website'      => $request->input('website'),
                'city'         => $request->input('location'),
                'updated_at'   => now(),
            ]);

        // Handle logo upload
        if ($request->hasFile('logo')) {
            $file = $request->file('logo');
            $path = $file->store('logos', 'public');
            DB::table('company')->where('id', $company_id)->update(['logo' => $path]);
        }

        return response()->json(['success' => true]);
    } catch (\Exception $e) {
        return response()->json(['success' => false, 'error' => $e->getMessage()], 500);
    }
});

/* ================================================
   API — LOGO UPLOAD (dashboard)
   ================================================ */
Route::post('/api/upload-logo', function (Request $request) {
    try {
        $company_id = 1; // replace with session('company_id') when auth is ready

        if (!$request->hasFile('logo')) {
            return response()->json(['success' => false, 'error' => 'No file provided.'], 422);
        }

        $path = $request->file('logo')->store('logos', 'public');

        DB::table('company')->where('id', $company_id)->update([
            'logo'       => $path,
            'updated_at' => now(),
        ]);

        return response()->json(['success' => true, 'url' => asset('storage/' . $path)]);
    } catch (\Exception $e) {
        return response()->json(['success' => false, 'error' => $e->getMessage()], 500);
    }
});

/* ================================================
   API — GALLERY UPLOAD (dashboard)
   ================================================ */
Route::post('/api/upload-gallery', function (Request $request) {
    try {
        $company_id = 1; // replace with session('company_id') when auth is ready

        $files = $request->file('images');
        if (!$files || count($files) === 0) {
            return response()->json(['success' => false, 'error' => 'No files provided.'], 422);
        }

        $saved = [];
        foreach ($files as $file) {
            $path = $file->store('gallery', 'public');
            $id = DB::table('company_images')->insertGetId([
                'company_id' => $company_id,
                'image_path' => $path,
                'created_at' => now(),
                'updated_at' => now(),
            ]);
            $saved[] = ['id' => $id, 'url' => asset('storage/' . $path)];
        }

        return response()->json(['success' => true, 'images' => $saved]);
    } catch (\Exception $e) {
        return response()->json(['success' => false, 'error' => $e->getMessage()], 500);
    }
});

/* ================================================
   API — ASSIGNMENTS
   ================================================ */
Route::post('/api/create-assignment', function (Request $request) {
    try {
        $company_id = 1;
        $isPublished = $request->input('status') === 'Published' ? 1 : 0;

        $id = DB::table('assignment')->insertGetId([
            'company_id'   => $company_id,
            'title'        => $request->input('title'),
            'description'  => $request->input('desc'),
            'is_published' => $isPublished,
            'created_at'   => now(),
            'updated_at'   => now(),
        ]);

        return response()->json(['success' => true, 'id' => $id]);
    } catch (\Exception $e) {
        return response()->json(['success' => false, 'error' => $e->getMessage()], 500);
    }
});

Route::post('/api/update-assignment', function (Request $request) {
    try {
        $isPublished = $request->input('status') === 'Published' ? 1 : 0;

        DB::table('assignment')
            ->where('id', $request->input('id'))
            ->update([
                'title'        => $request->input('title'),
                'description'  => $request->input('desc'),
                'is_published' => $isPublished,
                'updated_at'   => now(),
            ]);

        return response()->json(['success' => true]);
    } catch (\Exception $e) {
        return response()->json(['success' => false, 'error' => $e->getMessage()], 500);
    }
});

Route::post('/api/delete-assignment', function (Request $request) {
    try {
        DB::table('assignment')->where('id', $request->input('id'))->delete();
        return response()->json(['success' => true]);
    } catch (\Exception $e) {
        return response()->json(['success' => false, 'error' => $e->getMessage()], 500);
    }
});

/* ================================================
   API — APPLICANTS
   ================================================ */
Route::get('/api/get-applicants', function (Request $request) {
    try {
        $assignment_id = $request->query('assignment_id');

        // Applicants are linked to `users` (user_id). Databases imported from
        // the older SQL schema may instead link them to `student` (student_id).
        $legacy = \Illuminate\Support\Facades\Schema::hasTable('student')
            && \Illuminate\Support\Facades\Schema::hasColumn('application', 'student_id');

        $applicants = DB::table('application as ap')
            ->leftJoin('users as u', 'u.id', '=', 'ap.user_id')
            ->when($legacy, fn ($q) => $q->leftJoin('student as s', 's.id', '=', 'ap.student_id'))
            ->select(
                'ap.id',
                'ap.motivation',
                'ap.status',
                $legacy
                    ? DB::raw('COALESCE(ap.created_at, ap.applied_at) as date')
                    : 'ap.created_at as date',
                $legacy
                    ? DB::raw("COALESCE(s.name, u.name, '') as full_name")
                    : DB::raw("COALESCE(u.name, '') as full_name")
            )
            ->where('ap.assignment_id', $assignment_id)
            ->orderByDesc('date')
            ->get()
            ->map(function ($ap) {
                $parts    = preg_split('/\s+/', trim($ap->full_name), -1, PREG_SPLIT_NO_EMPTY);
                $first    = $parts[0] ?? '';
                $last     = count($parts) > 1 ? end($parts) : '';
                $initials = strtoupper(substr($first, 0, 1) . substr($last, 0, 1));
                return [
                    'id'         => (int) $ap->id,
                    'name'       => trim($ap->full_name),
                    'initials'   => $initials ?: '?',
                    'motivation' => $ap->motivation ?? '',
                    'status'     => $ap->status ?? 'pending',
                    'date'       => $ap->date,
                ];
            });

        return response()->json(['success' => true, 'data' => $applicants]);
    } catch (\Exception $e) {
        return response()->json(['success' => false, 'error' => $e->getMessage()], 500);
    }
});

Route::post('/api/update-applicant-status', function (Request $request) {
    try {
        DB::table('application')
            ->where('id', $request->input('id'))
            ->update([
                'status'     => $request->input('status'),
                'updated_at' => now(),
            ]);

        return response()->json(['success' => true]);
    } catch (\Exception $e) {
        return response()->json(['success' => false, 'error' => $e->getMessage()], 500);
    }
});

/* ================================================
   LOGIN / LOGOUT
   ================================================ */
Route::get('/login', function () {
    if (session('company_id')) {
        return redirect('/dashboard');
    }
    return view('login');
});

Route::post('/login', function (\Illuminate\Http\Request $request) {
    $email    = trim($request->input('email'));
    $password = $request->input('password');

    $user = DB::table('users')->where('email', $email)->first();

    if (!$user || !\Illuminate\Support\Facades\Hash::check($password, $user->password)) {
        return response()->json([
            'success' => false,
            'error'   => 'Invalid email or password.',
        ], 401);
    }

    $company = DB::table('company')->where('user_id', $user->id)->first();

    if (!$company) {
        return response()->json([
            'success' => false,
            'error'   => 'No company account linked to this email.',
        ], 403);
    }

    $request->session()->put('user_id',    $user->id);
    $request->session()->put('company_id', $company->id);
    $request->session()->put('user_name',  $user->name);

    return response()->json([
        'success'  => true,
        'redirect' => '/dashboard',
    ]);
});

Route::post('/logout', function (\Illuminate\Http\Request $request) {
    $request->session()->flush();
    return redirect('/login');
});

Route::get('/verify', function () {
    return view('verify_company');
});

Route::get('/pending-approval', function () {
    return view('pending_approval');
});

/* ================================================
   API — REGISTER / VERIFY COMPANY
   ================================================ */
Route::post('/api/register', function (Request $request) {
    try {
        $email = trim($request->input('company_email'));

        // Check email not already in use
        if (DB::table('users')->where('email', $email)->exists()) {
            return response()->json([
                'success' => false,
                'error'   => 'An account with this email already exists.',
            ], 422);
        }

        // Create the user account with a random password (admin sets proper one later)
        $userId = DB::table('users')->insertGetId([
            'name'       => trim($request->input('company_name')),
            'email'      => $email,
            'password'   => \Illuminate\Support\Facades\Hash::make(\Illuminate\Support\Str::random(16)),
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        // Create the company record (pending approval)
        DB::table('company')->insert([
            'user_id'      => $userId,
            'company_name' => trim($request->input('company_name')),
            'description'  => trim($request->input('description')),
            'email'        => $email,
            'website'      => trim($request->input('website') ?? ''),
            'city'         => trim($request->input('city')),
            'status'       => 'pending',
            'created_at'   => now(),
            'updated_at'   => now(),
        ]);

        return response()->json([
            'success'  => true,
            'redirect' => '/pending-approval',
        ]);
    } catch (\Exception $e) {
        return response()->json([
            'success' => false,
            'error'   => $e->getMessage(),
        ], 500);
    }
});
