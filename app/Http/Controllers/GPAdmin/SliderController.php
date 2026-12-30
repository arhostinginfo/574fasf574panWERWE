<?php

namespace App\Http\Controllers\GPAdmin;
use App\Http\Controllers\Controller;
use App\Models\Slider;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Session;

class SliderController extends Controller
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
        $slider = Slider::where([
					'is_deleted'=>0,
					'gp_name_in_url'=>$this->gp_name_in_url,
					'gp_user_id'=>$this->gp_user_id,
				])
                ->orderBy('id', 'desc')
                ->get();
        return view('gpadmin.slider.list', compact('slider'));
    }

    public function add()
    {
        return view('gpadmin.slider.create');
    }

    public function save(Request $request)
    {
        $data = $request->validate([
            'name' => 'required|string|max:255',
            'photo' => 'required|image|mimes:jpeg,jpg,png|max:3072' // max 3MB
        ]);

        if ($request->hasFile('photo')) {
            // Save file to storage/app/public/Slider
            $data['photo'] = $request->file('photo')->store($this->gp_name_in_url.'/slider', 'public');
            $data['name'] = $request->input('name');
        }
        $data['gp_name_in_url']= $this->gp_name_in_url;
        $data['gp_user_id']= $this->gp_user_id;
        Slider::create($data);

        return redirect()->route('gpadmin.slider.list')->with('success', 'Slider added successfully.');
    }

    public function edit($encodedId)
    {
        $id = base64_decode($encodedId);
        $slider = Slider::where('id', $id)->where('gp_name_in_url', $this->gp_name_in_url)->firstOrFail();
        return view('gpadmin.slider.edit', compact('slider','encodedId'));
    }

    public function update(Request $request)
    {
        $data = $request->validate([
            'encodedId' => 'required',
            'name' => 'required|string|max:255',
            'photo' => 'nullable|image|mimes:jpeg,jpg,png|max:3072'
        ]);


            $id = base64_decode($request->encodedId);
            $data = [
                'name' => $request->name
                // 'is_active' => $req->is_active
            ];

        $officer = Slider::where('id', $id)->where('gp_name_in_url', $this->gp_name_in_url)->firstOrFail();
        if ($request->hasFile('photo')) {
            // remove old if exists


            if ($officer->photo && Storage::disk('public')->exists($officer->photo)) {
                Storage::disk('public')->delete($officer->photo);
            }
            $data['photo'] = $request->file('photo')->store($this->gp_name_in_url.'/slider', 'public');
        }

        $data['gp_name_in_url']= $this->gp_name_in_url;
        $data['gp_user_id']= $this->gp_user_id;
        
        $officer->update($data);

        return redirect()->route('gpadmin.slider.list')->with('success', 'Slider updated successfully.');
    }

    public function delete(Request $request)
    {
        $id = base64_decode($request->encodedId);
        $officer = Slider::where('id', $id)->where('gp_name_in_url', $this->gp_name_in_url)->firstOrFail();
        // delete file from storage if present
        if ($officer->photo && Storage::disk('public')->exists($officer->photo)) {
            Storage::disk('public')->delete($officer->photo);
        }

        $officer = Slider::where('id', $id)->where('gp_name_in_url', $this->gp_name_in_url)->update(['is_deleted' => 1]);

        return redirect()->route('gpadmin.slider.list')->with('success', 'Slider deleted successfully.');
    }
    public function updateStatus(Request $req)
    {
        try {
            $id = base64_decode($req->id);
            Slider::where('id', $id)
                ->where('gp_name_in_url', $this->gp_name_in_url)
                ->firstOrFail()
                ->forceFill(['is_active' => $req->boolean('is_active') ? 1 : 0])->save();
            return redirect()->route('gpadmin.slider.list')->with('success', 'Slider status updated successfully.');
        } catch (\Illuminate\Database\Eloquent\ModelNotFoundException $e) {
            abort(404);
        } catch (\Exception $e) {
            \Log::error($e);
            return redirect()->back()->with('error', 'Failed to update status. Please try again.');
        }
    }
}
