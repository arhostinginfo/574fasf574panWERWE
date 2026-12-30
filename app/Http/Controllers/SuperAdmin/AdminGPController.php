<?php

namespace App\Http\Controllers\SuperAdmin;

use App\Http\Controllers\Controller;
use App\Models\Gpdetails;
use App\Models\District;
use App\Models\Taluka;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\Support\Facades\Crypt;
use Carbon\Carbon;

class AdminGPController extends Controller
{
    public function list()
    {
        $gpdetails = Gpdetails::leftJoin('districts', 'gpdetails.gp_under_district', '=', 'districts.id')
            ->leftJoin('talukas', 'gpdetails.gp_under_taluka', '=', 'talukas.id')
            // one navbar per GP (latest active row) so a GP with several navbar rows is not listed twice
            ->leftJoinSub(
                \DB::table('navbars')->selectRaw('MAX(id) AS id, gp_name_in_url')->where('is_deleted', 0)->groupBy('gp_name_in_url'),
                'latest_nav', 'gpdetails.gp_name_in_url', '=', 'latest_nav.gp_name_in_url'
            )
            ->leftJoin('navbars', 'navbars.id', '=', 'latest_nav.id')
            ->where('gpdetails.is_deleted', 0)
            ->orderBy('gpdetails.id', 'desc')
            ->select(
                'gpdetails.*',
                'districts.district_name',
                'talukas.taluka_name',
                'navbars.name'
            )
            ->get();



        $gpdetails->map(function ($gp) {
            $gp->employee_password = Crypt::decryptString($gp->employee_password);


            $validTill = Carbon::parse($gp->gp_valid_till);
            $today = Carbon::today();

            if ($validTill->greaterThanOrEqualTo($today)) {
                $gp->days_pending = $validTill->diffInDays($today);
            } else {
                $gp->days_pending = 0; // Or negative or expired
            }

            return $gp;
        });

        return view('superadmin.grampanchayat.list', compact('gpdetails'));
    }

    public function add()
    {
        $districts = District::all();
        $talukas = Taluka::all();

        return view('superadmin.grampanchayat.create', compact('districts', 'talukas'));
    }

    public function save(Request $request)
    {
        $data = $request->validate([
            'employee_email' => 'required|email|max:255',
            'employee_password' => 'required|string|min:6|max:255',
            'gp_under_district' => 'required|string|max:255',
            'gp_under_taluka' => 'required|string|max:255',
            'gp_name' => 'required|string|max:255',
            // 'gp_name_in_url' => 'required|string|max:255',
            // Unique among GPs that are not deleted (a deleted GP's URL name can be reused)
            'gp_name_in_url' => [
                'required', 'string', 'max:255',
                Rule::unique('gpdetails', 'gp_name_in_url')->where('is_deleted', 0),
            ],

            'gp_valid_till' => 'required|date',
            'is_active' => 'sometimes|boolean',
        ]);

        // Hash password before saving
        // $data['employee_password'] = bcrypt($data['employee_password']);
        $data['employee_password'] = Crypt::encryptString($data['employee_password']);

        // Set defaults for missing fields
        $data['is_active'] = $request->has('is_active') ? 1 : 0;
        $data['is_deleted'] = 0;

        Gpdetails::create($data);

        return redirect()->route('superadmin.admin-gp.list')->with('success', 'GP Details added successfully.');
    }

    public function edit($encodedId)
    {
        $id = base64_decode($encodedId);
        $gpdetail = Gpdetails::findOrFail($id);
        $districts = District::all();
        $talukas = Taluka::all();

        return view('superadmin.grampanchayat.edit', compact('gpdetail', 'districts', 'talukas', 'encodedId'));
    }

    public function update(Request $request)
    {
        $request->validate([
            'encodedId' => 'required',
            'employee_email' => 'required|email|max:255',
            'employee_password' => 'nullable|string|min:6|max:255', // optional on update
            'gp_under_district' => 'required|string|max:255',
            'gp_under_taluka' => 'required|string|max:255',
            'gp_name' => 'required|string|max:255',
            // 'gp_name_in_url' => 'required|string|max:255',
             'gp_name_in_url' => [
        'required',
        'string',
        'max:255',
        // Check uniqueness only when the URL name is actually changed, and only
        // against GPs that are not deleted. Editing other fields (date, email,
        // status...) must never fail because of an old duplicate row.
        ...(
            (string) Gpdetails::whereKey(base64_decode($request->encodedId))->value('gp_name_in_url') === (string) $request->gp_name_in_url
                ? []
                : [Rule::unique('gpdetails', 'gp_name_in_url')->where('is_deleted', 0)->ignore(base64_decode($request->encodedId))]
        ),
    ],

            'gp_valid_till' => 'required|date',
            'is_active' => 'sometimes|boolean',
        ]);

        $id = base64_decode($request->encodedId);
        $gpdetail = Gpdetails::findOrFail($id);

        $data = [
            'employee_email' => $request->employee_email,
            'gp_under_district' => $request->gp_under_district,
            'gp_under_taluka' => $request->gp_under_taluka,
            'gp_name' => $request->gp_name,
            'gp_name_in_url' => $request->gp_name_in_url,
            'gp_valid_till' => $request->gp_valid_till,
            'is_active' => $request->has('is_active') ? 1 : 0,
        ];

        // If password provided, hash and update it
        if ($request->filled('employee_password')) {
            // $data['employee_password'] = bcrypt($request->employee_password);
            $data['employee_password'] = Crypt::encryptString($request->employee_password);
        }

        $gpdetail->update($data);

        return redirect()->route('superadmin.admin-gp.list')->with('success', 'GP Details updated successfully.');
    }

    public function delete(Request $request)
    {
        $id = base64_decode($request->encodedId);
        $gpdetail = Gpdetails::findOrFail($id);
        $gpdetail->update(['is_deleted' => 1]);

        return redirect()->route('superadmin.admin-gp.list')->with('success', 'GP Details deleted successfully.');
    }

    public function updateStatus(Request $request)
    {
        $gp = Gpdetails::where('id', base64_decode($request->encodedId))->where('is_deleted', 0)->firstOrFail();
        $gp->forceFill(['is_active' => $gp->is_active ? 0 : 1])->save();

        return redirect()->back()->with('success', $gp->gp_name_in_url . ' is now ' . ($gp->is_active ? 'Active' : 'Inactive') . '.');
    }

    public function filterList($type)
    {
        if (!in_array($type, ['inactive', 'expired'])) {
            abort(404);
        }

        $gpdetails = Gpdetails::leftJoin('districts', 'gpdetails.gp_under_district', '=', 'districts.id')
            ->leftJoin('talukas', 'gpdetails.gp_under_taluka', '=', 'talukas.id')
            // one navbar per GP (latest active row) so a GP with several navbar rows is not listed twice
            ->leftJoinSub(
                \DB::table('navbars')->selectRaw('MAX(id) AS id, gp_name_in_url')->where('is_deleted', 0)->groupBy('gp_name_in_url'),
                'latest_nav', 'gpdetails.gp_name_in_url', '=', 'latest_nav.gp_name_in_url'
            )
            ->leftJoin('navbars', 'navbars.id', '=', 'latest_nav.id')
            ->where('gpdetails.is_deleted', 0)
            ->orderBy('gpdetails.id', 'desc')
            ->select('gpdetails.*', 'districts.district_name', 'talukas.taluka_name', 'navbars.name')
            ->get();

        $today = Carbon::today();

        $gpdetails->map(function ($gp) use ($today) {
            try {
                $gp->employee_password = Crypt::decryptString($gp->employee_password);
            } catch (\Exception $e) {
                // password stored as bcrypt or plain — show as-is
            }
            $validTill = Carbon::parse($gp->gp_valid_till);
            $gp->days_pending = $validTill->greaterThanOrEqualTo($today)
                ? $validTill->diffInDays($today)
                : 0;
            $gp->is_expired = $today->gt($validTill->copy()->startOfDay());
            return $gp;
        });

        if ($type === 'inactive') {
            $filtered = $gpdetails->filter(fn($g) => (int)$g->is_active === 0 && !$g->is_expired)->values();
            $label    = 'Inactive GPs';
        } else {
            $filtered = $gpdetails->filter(fn($g) => $g->is_expired)->values();
            $label    = 'Expired GPs';
        }

        return view('superadmin.grampanchayat.filtered-list', compact('filtered', 'type', 'label'));
    }
}
