<?php

namespace App\Http\Controllers\Loker;

use App\Helper\GlobalHelper;
use App\Http\Controllers\Controller;
use App\Models\DataPayment;
use App\Models\LamaranModel;
use App\Models\LokerApply;
use App\Models\LokerModel;
use App\Models\PerusahaanModel;
use App\Models\UserProfileModel;
use App\Services\LokerApplicationQuota;
use App\Support\AdminPanel;
use App\Support\LokerContent;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Redirect;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Str;
use Throwable;
use Yajra\DataTables\Facades\DataTables;

class BerandaLoker extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return Response
     */
    // public function index(Request $request)
    // {
    //     $auth = Auth::user();
    //     if (!$auth) {
    //         return Redirect::back()->with('akses', 'auth');
    //     }
    //     $x['provinsi'] = DB::table('provinsi')->orderBy('name')->get();
    //     if ($request->ajax()) {
    //         $data = [];
    //         $data['data'] = LokerModel::select(
    //             'loker.*',
    //             'users.name',
    //             'users.corporate',
    //             'users.google_id',
    //             'user_profile.picture',
    //             'user_profile.description'
    //         )
    //             ->join('users', 'users.id', 'loker.user_id')
    //             ->leftJoin('user_profile', 'user_profile.user_id', 'loker.user_id')
    //             ->leftJoin('perusahaan_models', 'perusahaan_models.id', 'loker.perusahaan_id')
    //             ->where(function ($query) use ($request) {
    //                 // if ($request->provinsi != 'Pilih') {
    //                 //     $query->where('loker.provinsi', $request->provinsi);
    //                 // }
    //                 if ($request->provinsi != 'Pilih') {
    //                     $query->where('perusahaan_models.provinsi', $request->provinsi);
    //                 }
    //             })
    //             ->where(function ($query) use ($request) {
    //                 // if ($request->kabupaten != 'Pilih') {
    //                 //     return $query->where('loker.kabupaten', $request->kabupaten);
    //                 // }
    //                 if ($request->kabupaten != 'Pilih Provinsi Terlebih Dahulu') {
    //                     $query->where('perusahaan_models.kabupaten', $request->kabupaten);
    //                 }
    //             })
    //             ->whereDate('tanggal_awal', '<=', Carbon::now())
    //             ->whereDate('tanggal_akhir', '>=', Carbon::now())
    //             ->orderBy('tanggal_awal', 'desc')
    //             ->where('loker.status', 1)
    //             ->paginate(6);
    //         // foreach ($data['data'] as $key => $vv) {
    //         //     $vv->kota_name = DB::table('kota')->where('id', $vv->kabupaten)->first('name');
    //         // }
    //         // return $data;
    //     }
    //     return view('front.loker.loker', $x);
    // }
    public function index(Request $request)
    {
        $auth = Auth::user();
        if (! $auth) {
            return Redirect::back()->with('akses', 'auth');
        }

        $provinsi = DB::table('provinsi')->orderBy('name')->get();

        // Base Query Data Loker
        $query = LokerModel::select(
            'loker.*',
            'users.name as user_name',
            'users.corporate',
            'users.google_id',
            'user_profile.picture',
            'user_profile.description as profile_description',
            'perusahaan_models.nama as nama_perusahaan',
            'perusahaan_models.provinsi',
            'perusahaan_models.kabupaten'
        )
            ->join('users', 'users.id', '=', 'loker.user_id')
            ->leftJoin('user_profile', 'user_profile.user_id', '=', 'loker.user_id')
            ->leftJoin('perusahaan_models', 'perusahaan_models.id', '=', 'loker.perusahaan_id')
            ->where('loker.status', 1);

        // Filter Kata Kunci / Search
        if ($request->filled('search') || $request->filled('cari_lowongan')) {
            $keyword = $request->search ?? $request->cari_lowongan;
            $query->where('loker.title', 'like', '%' . $keyword . '%');
        }

        // Filter Provinsi / Lokasi
        if ($request->filled('location') && $request->location != 'Pilih') {
            $query->where('perusahaan_models.provinsi', $request->location);
        }

        // Tanggal Aktif Lowongan
        $query->whereDate('tanggal_awal', '<=', Carbon::now())
            ->whereDate('tanggal_akhir', '>=', Carbon::now())
            ->orderBy('tanggal_awal', 'desc');

        // Jika Request via AJAX
        if ($request->ajax()) {
            $data['data'] = $query->paginate(6);

            return response()->json($data);
        }

        // Load Pertama / Normal Page Request
        $lokers = $query->get();
        $totalLoker = $lokers->count();

        return view('frontend.pages.careers.index', compact('lokers', 'provinsi', 'totalLoker'));
    }

    public function index_admin(Request $request)
    {
        $data = [];
        $auth = Auth::user();
        if ($request->ajax()) {
            $data = LokerModel::select(
                'loker.*',
                'users.name',
                'users.corporate',
                'users.google_id',
                'user_profile.picture',
                'user_profile.description'
            )
                ->join('users', 'users.id', 'loker.user_id')
                ->leftJoin('user_profile', 'user_profile.user_id', 'loker.user_id')
                ->where(function ($query) use ($request) {
                    if ($request->search) {
                        return $query->where('title', 'like', '%' . $request->search['value'] . '%');
                    }
                    // if ($request->tanggal_akhir) {
                    //     $query->where('tanggal_akhir', 'like', '%' . $request->tanggal_akhir . '%');
                    // }
                })
                ->where(function ($query) use ($auth) {
                    if ((int) $auth->role > 0 && ! AdminPanel::isCbRoot($auth)) {
                        return $query->where('loker.user_id', $auth->id);
                    }
                })
                ->orderByDesc('loker.created_at')
                ->get();

            return DataTables::of($data)
                // ->filter(function ($query) {
                //     if (request()->has('nama')) {
                //         $query->where('nama', 'like', "%" . request('nama') . "%");
                //     }
                // })
                ->addIndexColumn()
                ->addColumn('e_tanggal_akhir', function ($row) {
                    return Carbon::parse($row->tanggal_akhir)->format('d-m-Y');
                })
                ->addColumn('e_perusahaan', function ($row) {
                    return $row->perusahaan ? $row->perusahaan->nama : '-';
                })
                ->addColumn('e_gambar', function ($row) {
                    $img = '';
                    if (json_decode($row->image)) {
                        $img = json_decode($row->image)->url;
                    }
                    if ($row->perusahaan) {
                        $img = json_decode($row->perusahaan->image)->url;
                    }

                    return $img;
                })
                ->addColumn('e_corporate', function ($row) {
                    return json_decode($row->corporate);
                })
                ->addColumn('e_gaji', function ($row) {
                    return $row->gaji_min > 0 ? $row->gaji_min : 'Gaji Competitive';
                })
                ->addColumn('e_status', function ($row) {
                    return $row->status == 1 ? 'ACC' : 'Tidak ACC';
                })
                ->addColumn('aksi', function ($row) {
                    $edit = "<span class='btn btn-warning btn-sm' onclick=editloker('" . $row->id . "')><svg xmlns='http://www.w3.org/2000/svg' width='24' height='24' viewBox='0 0 24 24' style='fill: rgba(255, 255, 255, 1);transform: ;msFilter:;'><path d='m18.988 2.012 3 3L19.701 7.3l-3-3zM8 16h3l7.287-7.287-3-3L8 13z'></path><path d='M19 19H8.158c-.026 0-.053.01-.079.01-.033 0-.066-.009-.1-.01H5V5h6.847l2-2H5c-1.103 0-2 .896-2 2v14c0 1.104.897 2 2 2h14a2 2 0 0 0 2-2v-8.668l-2 2V19z'></path></svg></span>";
                    $hapus = "<span class='btn btn-danger btn-sm' onclick=deleteLoker('" . $row->id . "')><svg xmlns='http://www.w3.org/2000/svg' width='24' height='24' viewBox='0 0 24 24' style='fill: rgba(255, 255, 255, 1);transform: ;msFilter:;'><path d='M15 2H9c-1.103 0-2 .897-2 2v2H3v2h2v12c0 1.103.897 2 2 2h10c1.103 0 2-.897 2-2V8h2V6h-4V4c0-1.103-.897-2-2-2zM9 4h6v2H9V4zm8 16H7V8h10v12z'></path></svg></span>";

                    $token = csrf_token();
                    $publishAction = $row->status == 1 ? 'unpublish' : 'publish';
                    $publishLabel = $row->status == 1 ? 'Unpublish' : 'Publish';
                    $publishClass = $row->status == 1 ? 'btn-secondary' : 'btn-success';
                    $publishRoute = route('admin.loker.' . $publishAction, $row->id);
                    $publish = "<form method='POST' action='{$publishRoute}' class='d-inline ml-1' onsubmit=\"return confirm('{$publishLabel} lowongan ini?')\">"
                        . "<input type='hidden' name='_token' value='{$token}'>"
                        . "<input type='hidden' name='_method' value='PATCH'>"
                        . "<button type='submit' class='btn {$publishClass} btn-sm'>{$publishLabel}</button></form>";

                    return $edit . $hapus . $publish;
                })
                ->rawColumns(['aksi'])
                ->make(true);
            // $data['data'] = LokerModel::select(
            //     'loker.*',
            //     'users.name',
            //     'users.corporate',
            //     'users.google_id',
            //     'user_profile.picture',
            //     'user_profile.description'
            // )
            //     ->join('users', 'users.id', 'loker.user_id')
            //     ->leftJoin('user_profile', 'user_profile.user_id', 'loker.user_id')
            //     ->where(function ($query) use ($auth) {
            //         if ($auth->role > 0) {
            //             return $query->where('loker.user_id', $auth->id);
            //         }
            //     })
            //     ->paginate(10);
            // return response()->json($data);
        }
        $data['provinsi'] = DB::table('provinsi')->orderBy('name')->get();
        $data['perusahaan'] = PerusahaanModel::get();
        $data['lokerskill'] = LokerModel::select('skill')->distinct('skill')->pluck('skill')->toArray();
        $data['lokertype'] = LokerModel::select('type')->distinct('type')->pluck('type')->toArray();

        // return $data;
        return view('backend.loker.loker', $data);
    }

    public function getkabupaten($data)
    {
        return DB::table('kota')->where('provinsi_id', $data)->get();
    }

    public function getkecamatan($data)
    {
        return DB::table('kecamatan')->where('kota_id', $data)->get();
    }

    public function getkelurahan($data)
    {
        return DB::table('kelurahan')->where('kecamatan_id', $data)->get();
    }

    public function apply(Request $request)
    {
        $profile = UserProfileModel::where('user_id', Auth::user()->id)->first();
        $isActiveIndividualMember = $profile
            && (int) $profile->tipe_membership === DataPayment::MEMBERSHIP_TYPE_INDIVIDUAL
            && (int) $profile->status_membership === DataPayment::STATUS_PAID
            && (! $profile->masa_aktif_membership || Carbon::parse($profile->masa_aktif_membership)->endOfDay()->isFuture());

        if (! $isActiveIndividualMember && app(LokerApplicationQuota::class)->hasReachedLimit(Auth::user()->id)) {
            if ($request->ajax()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Batas lima lamaran untuk akun non-member sudah tercapai. Silakan menjadi member untuk melamar lagi.',
                ]);
            }

            return Redirect::back()->with('info', 'Batas lima lamaran untuk akun non-member sudah tercapai. Silakan menjadi member untuk melamar lagi.');
        }

        $limit = GlobalHelper::getlimitlokermember();
        $count = GlobalHelper::countApplyByUserId(null);
        if ($limit['status']) {
            if ($limit['limit'] <= $count['jumlah']) {
                if ($request->ajax()) {
                    return response()->json([
                        'success' => false,
                        'message' => 'Sudah melebihi limit harap pilih paket membership',
                    ]);
                }

                return Redirect::back()->with('info', 'Sudah melebihi limit harap pilih paket membership');
            }
        }
        $l = LamaranModel::where('user_id', Auth::user()->id)->first();
        if (! $l) {
            if ($request->ajax()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Anda belum mengisi cv di menu bankir',
                ]);
            }

            return Redirect::back()->with('info', 'Anda belum mengisi cv di menu bankir');
        }
        if ($l->is_approved == 0) {
            if ($request->ajax()) {
                return response()->json([
                    'success' => false,
                    'message' => 'cv belum di approved oleh admin',
                ]);
            }

            return Redirect::back()->with('info', 'CV Belum Di Approved oleh Admin');
        }
        $f = LokerApply::where('user_id', Auth::user()->id)
            ->where('loker_id', $request->class_id)
            ->whereYear('created_at', Carbon::now()->year)
            ->whereMonth('created_at', Carbon::now()->month)
            ->whereDay('created_at', Carbon::now()->day)
            ->first();
        if ($f) {
            if ($request->ajax()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Lamaran sudah terkirim',
                ]);
            }

            // return view('front.loker.successlamaran');
            return Redirect::back()->with('info', 'Lamaran Sudah Terkirim');
        }
        $l = LokerApply::create([
            'user_id' => Auth::user()->id,
            'loker_id' => $request->class_id,
        ]);

        if ($request->ajax()) {
            $data['lamaran'] = LokerApply::with('lamaran')->where('user_id', Auth::user()->id)->get();
            $lokerid = []; // id loker yang pernah di apply
            foreach ($data['lamaran'] as $key => $value) {
                $value->tanggal_date = '';
                if ($value->lamaran) {
                    if ($value->lamaran->tanggal_akhir) {
                        $d = Carbon::parse($value->lamaran->tanggal_akhir);
                        $value->tanggal_date = $d->day . ' ' . GlobalHelper::namabulan($d->month) . ' ' . $d->year;
                    }
                }
                if (! in_array($value->loker_id, $lokerid)) {
                    array_push($lokerid, $value->loker_id);
                }
                if (! in_array($value->loker_id, $lokerid)) {
                    array_push($lokerid, $value->loker_id);
                }
            }
            $limitloker = 10;
            $data['loker'] = LokerModel::select()
                ->whereDate('tanggal_awal', '<=', Carbon::now())
                ->whereDate('tanggal_akhir', '>=', Carbon::now())
                ->whereNotIn('id', $lokerid)
                ->limit($limitloker)
                ->get();

            return response()->json([
                'data' => $data,
                'success' => true,
                'message' => 'Lamaran terkirim',
            ]);
        }
        if ($l) {
            // return view('front.loker.successlamaran');
            return Redirect::back()->with('success', 'Lamaran Proses Terkirim');
        }

        // return view('front.loker.successlamaran');
        return Redirect::back()->with('info', 'Lamaran Gagal Terkirim');
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return Response
     */
    public function create()
    {
        //
    }

    public function checkAuth()
    {
        $c = Auth::check() ? true : false;

        return $c;
    }

    /**
     * Store a newly created resource in storage.
     *
     * @return Response
     */
    public function store(Request $request)
    {
        if (! $this->checkAuth()) {
            return Redirect::back()->with('info', 'Silahkan Login Dahulu')->withInput($request->all());
        }

        $valid = Validator::make($request->all(), [
            'loker_title' => 'required',
            'loker_gaji_min' => 'required',
            'loker_deskripsi' => 'required',
            'loker_jobdesk' => 'required',
            'loker_tanggal_awal' => 'required',
            'loker_tanggal_akhir' => 'required',
            'loker_skill' => 'nullable',
            'loker_type' => 'required',
            'perusahaan_id' => 'required',
            'filClassesImage' => ['nullable', 'file', 'image', 'mimes:jpg,jpeg,png,webp', 'max:1024'],
        ]);

        if ($valid->fails()) {
            return Redirect::back()->withErrors($valid)->withInput($request->all())->with('error', 'Data Tidak Sesuai');
        }

        $val = [
            'id' => $request->loker_id,
        ];

        // Jika perusahaan_id berupa string/integer ID biasa, tidak perlu json_decode
        $perusahaanId = is_numeric($request->perusahaan_id)
            ? $request->perusahaan_id
            : (json_decode($request->perusahaan_id)->id ?? $request->perusahaan_id);

        $rawSkills = $request->input('loker_skill', '');
        $skills = is_array($rawSkills)
            ? $rawSkills
            : preg_split('/\s*,\s*/', (string) $rawSkills, -1, PREG_SPLIT_NO_EMPTY);
        $skills = array_values(array_unique(array_filter(array_map('trim', $skills))));

        $data = [
            'title' => $request->loker_title,
            'perusahaan_id' => $perusahaanId,
            'gaji_min' => $request->loker_gaji_min,
            'gaji_max' => 0,
            'deskripsi' => LokerContent::html($request->loker_deskripsi),
            'jobdesk' => LokerContent::html($request->loker_jobdesk),
            'tanggal_awal' => $request->loker_tanggal_awal,
            'tanggal_akhir' => $request->loker_tanggal_akhir,
            'skill' => $skills !== [] ? json_encode($skills) : null,
            'type' => json_encode($request->loker_type),
            'status' => $request->status ? $request->status : 0,
        ];

        if (! $request->loker_id) {
            $data['user_id'] = Auth::user()->id;
        }

        $currentLoker = $request->filled('loker_id')
            ? LokerModel::find($request->loker_id)
            : null;

        if ($request->hasFile('filClassesImage')) {
            $file = $request->file('filClassesImage');
            $imageSize = $file->getSize();
            $filename2 = time() . '-' . Str::uuid() . '.' . $file->extension();
            $file->move(public_path('image/loker'), $filename2);
            $data['image'] = json_encode([
                'url' => $filename2,
                'size' => $imageSize,
            ]);
        }

        $l = LokerModel::updateOrCreate($val, $data);
        if ($l) {
            if ($request->hasFile('filClassesImage') && $currentLoker) {
                $this->deleteLocalLokerImage($currentLoker->image);
            }

            $webhookResult = $this->sendApprovedLokerToN8n($l);

            if ($webhookResult === false) {
                return Redirect::back()
                    ->with('success', 'Data Tersimpan');
                // ->with('warning', 'Data loker tersimpan, tetapi gagal dikirim ke n8n.');
            }

            return Redirect::back()->with('success', 'Data Tersimpan');
        }

        return Redirect::back()->with('info', 'Data Gagal Tersimpan');
    }

    /**
     * Send an approved vacancy at most once. The timestamp is claimed before
     * the request so repeated saves or concurrent approvals cannot duplicate it.
     */
    private function sendApprovedLokerToN8n(LokerModel $loker): ?bool
    {
        if ((int) $loker->status !== 1 || $loker->n8n_webhook_sent_at !== null) {
            return null;
        }

        $webhookUrl = config('services.n8n.webhook_url_loker');
        if (! filled($webhookUrl)) {
            Log::warning('Webhook n8n loker belum dikonfigurasi.', [
                'loker_id' => $loker->id,
            ]);

            return false;
        }

        $claimed = LokerModel::query()
            ->whereKey($loker->id)
            ->where('status', 1)
            ->whereNull('n8n_webhook_sent_at')
            ->update(['n8n_webhook_sent_at' => now()]);

        if ($claimed !== 1) {
            return null;
        }

        $loker->refresh();
        $loker->load('perusahaan');

        $payload = [
            'event' => 'loker.approved',
            'id' => $loker->id,
            'title' => $loker->title,
            'gaji_min' => $loker->gaji_min,
            'gaji_max' => $loker->gaji_max,
            'deskripsi' => $loker->deskripsi,
            'jobdesk' => $loker->jobdesk,
            'tanggal_awal' => $loker->tanggal_awal,
            'tanggal_akhir' => $loker->tanggal_akhir,
            'skill' => json_decode((string) $loker->skill, true) ?: [],
            'type' => json_decode((string) $loker->type, true) ?: [],
            'status' => (int) $loker->status,
            'perusahaan' => $loker->perusahaan?->toArray(),
        ];

        try {
            $response = Http::timeout(90)->post($webhookUrl, $payload);

            if ($response->successful()) {
                return true;
            }

            Log::warning('Webhook n8n loker mengembalikan response gagal.', [
                'loker_id' => $loker->id,
                'status' => $response->status(),
            ]);
        } catch (Throwable $exception) {
            Log::error('Webhook n8n loker gagal dikirim.', [
                'loker_id' => $loker->id,
                'message' => $exception->getMessage(),
            ]);
        }

        // A failed request must remain retryable on the next save/retry.
        LokerModel::whereKey($loker->id)->update([
            'n8n_webhook_sent_at' => null,
        ]);

        return false;
    }

    /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return Response
     */
    public function show($id)
    {
        return LokerModel::where('id', $id)->first();
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  int  $id
     * @return Response
     */
    public function edit($id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  int  $id
     * @return Response
     */
    public function update(Request $request, $id)
    {
        //
    }

    public function detail($id)
    {
        $auth = Auth::user();
        if (! $auth) {
            return Redirect::back()->with('akses', 'auth');
        }
        $data = [];
        $data['data'] = LokerModel::select(
            'loker.*',
            'users.name',
            'users.google_id',
            'users.corporate',
            'user_profile.picture',
            'user_profile.description'
        )
            ->join('users', 'users.id', 'loker.user_id')
            ->leftJoin('user_profile', 'user_profile.user_id', 'loker.user_id')
            ->where('loker.status', 1)
            ->where('loker.id', $id)
            ->first();
        if (! $data['data']) {
            return Redirect::back()->with('info', 'Data Tidak Ditemukan');
        }
        $data['lain'] = LokerModel::select(
            'loker.*',
            'users.name',
            'users.google_id',
            'users.corporate',
            'user_profile.picture',
            'user_profile.description'
        )
            ->join('users', 'users.id', 'loker.user_id')
            ->leftJoin('user_profile', 'user_profile.user_id', 'loker.user_id')
            ->where('loker.status', 1)
            ->where('loker.id', '!=', $id)
            ->limit(4)
            ->get();
        $name = 'Bankir Academy';
        if ($data['data']->corporate) {
            $x = json_decode($data['data']->corporate);
            if ($x) {
                if (property_exists($x, 'name')) {
                    $name = $x->name;
                }
            }
        }
        $html = [
            'title' => $data['data']->title,
            'dateposted' => Carbon::parse($data['data']->created_at)->format('Y-m-d'),
            'validThrough' => Carbon::parse($data['data']->created_at),
            'description' => $data['data']->deskripsi,
            'streetAddress' => '',
            'addressLocality' => '',
            'addressRegion' => '',
            'postalCode' => null,
            'name' => $name,
            'sameAs' => 'https://bankiracademy.com',
            'logo' => env('APP_URL') . '/' . $data['data']->picture,
        ];
        if ($data['data']->kecamatan != 'Pilih' && $data['data']->kecamatan != null) {
            $html['streetAddress'] = DB::table('kecamatan')
                ->where('id', $data['data']->kecamatan)
                ->first()->name;
        }
        if ($data['data']->kabupaten != 'Pilih' && $data['data']->kabupaten != null) {
            $html['addressLocality'] = DB::table('kota')
                ->where('id', $data['data']->kabupaten)
                ->first()->name;
        }
        if ($data['data']->provinsi != 'Pilih' && $data['data']->provinsi != null) {
            $html['addressRegion'] = DB::table('provinsi')
                ->where('id', $data['data']->provinsi)
                ->first()->name;
        }
        $data['lokergoogle'] = $html;

        // return $data;
        return view('front.loker.detail', $data);
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return Response
     */
    public function destroy($id)
    {
        if (! $this->checkAuth()) {
            return Redirect::back()->with('info', 'Silahkan Login Dahulu');
        }
        $l = LokerModel::where('id', $id)->delete();
        if ($l) {
            return Redirect::back()->with('success', 'Data Terhapus');
        }

        return Redirect::back()->with('info', 'Data Gagal Terhapus');
    }

    private function deleteLocalLokerImage(?string $image): void
    {
        $decoded = json_decode((string) $image, true);
        $path = is_array($decoded) ? ($decoded['url'] ?? null) : $image;

        if (! is_string($path) || $path === '' || Str::startsWith($path, ['http://', 'https://'])) {
            return;
        }

        $localPath = public_path('image/loker/' . basename($path));

        if (File::exists($localPath)) {
            File::delete($localPath);
        }
    }
}
