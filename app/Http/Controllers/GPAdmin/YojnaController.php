<?php

namespace App\Http\Controllers\GPAdmin;
use App\Http\Controllers\Controller;
use App\Models\Yojna;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Session;

class YojnaController extends Controller
{
    protected $gp_name_in_url;
    protected $gp_name;
    protected $gp_user_id;

    public function __construct()
   {
		$this->gp_name_in_url = Session::get('gp_name_in_url');
        $this->gp_name = Session::get('gp_name');
        $this->gp_user_id = Session::get('gp_user_id');
   }

    public function list()
    {
        $yojna = Yojna::where([
					'is_deleted'=>0,
					'gp_name_in_url'=>$this->gp_name_in_url,
					'gp_user_id'=>$this->gp_user_id,
				])
                ->orderBy('id', 'desc')
                ->get();
        return view('gpadmin.yojna.list', compact('yojna'));
    }

    public function add()
    {
        return view('gpadmin.yojna.create');
    }

    public function save(Request $request)
    {
        $data = $request->validate([
            'name' => 'required|string|max:255',
            'type_attachment' => 'required|max:255', //Sadsya or officer
            'attachment' => 'nullable|mimes:jpeg,jpg,png,pdf,doc,docx,xls,xlsx|max:3072',
            'attachment_link'  => 'nullable|url|max:255',
        ]);

        if ($request->hasFile('attachment')) {
            // Save file to storage/app/public/officers

            $data = $request->validate([
                'name' => 'required|string|max:255',
                'type_attachment' => 'required|max:255', //Sadsya or officer
                'attachment' => 'nullable|mimes:jpeg,jpg,png,pdf,doc,docx,xls,xlsx|max:3072',
            ]);

            $data['attachment'] = $request->file('attachment')->store($this->gp_name_in_url.'/yojna', 'public');
        }
        $data['gp_name_in_url']= $this->gp_name_in_url;
        $data['gp_user_id']= $this->gp_user_id;

        Yojna::create($data);

        return redirect()->route('gpadmin.yojna.list')->with('success', 'Yojna added successfully.');
    }

    public function edit($encodedId)
    {
        $id = base64_decode($encodedId);
        $yojna = Yojna::where('id', $id)->where('gp_name_in_url', $this->gp_name_in_url)->firstOrFail();
        return view('gpadmin.yojna.edit', compact('yojna','encodedId'));
    }

    public function update(Request $request)
    {
        $data = $request->validate([
            'encodedId' => 'required',
            'name' => 'required|string|max:255',
            'type_attachment' => 'required|max:255', //Sadsya or officer
            'attachment' => 'nullable|mimes:jpeg,jpg,png,pdf,doc,docx,xls,xlsx|max:3072',
            // existing rows use an in-page link such as #schemes
            'attachment_link' => ['nullable', 'string', 'max:255', 'regex:/^(https?:\/\/|#)/i'],
        ]);


            $id = base64_decode($request->encodedId);
            $data = [
                'designation' => $request->input('designation'),
                'name' => $request->input('name'),
                'type_attachment' => $request->input('type_attachment'), 
                'attachment_link' => $request->input('attachment_link'), 
                // 'is_active' => $req->is_active,
                'gp_name_in_url'=>$this->gp_name_in_url,
				'gp_user_id'=>$this->gp_user_id,
            ];

        $officer = Yojna::where('id', $id)->where('gp_name_in_url', $this->gp_name_in_url)->firstOrFail();
        if ($request->hasFile('attachment')) {
            // remove old if exists
            if ($officer->attachment && Storage::disk('public')->exists($officer->attachment)) {
                Storage::disk('public')->delete($officer->attachment);
            }
            $data['attachment'] = $request->file('attachment')->store($this->gp_name_in_url.'/yojna', 'public');
        }

        $officer->update($data);

        return redirect()->route('gpadmin.yojna.list')->with('success', 'Yojna updated successfully.');
    }

    public function delete(Request $request)
    {
        $id = base64_decode($request->encodedId);
        $officer = Yojna::where('id', $id)->where('gp_name_in_url', $this->gp_name_in_url)->firstOrFail();
        // delete file from storage if present
        if ($officer->attachment && Storage::disk('public')->exists($officer->attachment)) {
            Storage::disk('public')->delete($officer->attachment);
        }

        $officer = Yojna::where('id', $id)->where('gp_name_in_url', $this->gp_name_in_url)->update(['is_deleted' => 1]);
        return redirect()->route('gpadmin.yojna.list')->with('success', 'Yojna deleted successfully.');
    }
    public function updateStatus(Request $req)
    {
        try {
            $id = base64_decode($req->id);
            Yojna::where('id', $id)
                ->where('gp_name_in_url', $this->gp_name_in_url)
                ->firstOrFail()
                ->forceFill(['is_active' => $req->boolean('is_active') ? 1 : 0])->save();
            return redirect()->route('gpadmin.yojna.list')->with('success', 'Yojna status updated successfully.');
        } catch (\Illuminate\Database\Eloquent\ModelNotFoundException $e) {
            abort(404);
        } catch (\Exception $e) {
            \Log::error($e);
            return redirect()->back()->with('error', 'Failed to update status. Please try again.');
        }
    }
}
