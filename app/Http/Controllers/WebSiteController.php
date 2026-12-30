<?php

namespace App\Http\Controllers;

use App\Models\
{
    WelcomeNote,
    Officers,
    Navbars,
    Slider,
    Marquees,
    Famouslocations,
    Yojna,
    Abhiyans,
    Gallary,
    ContactDakhala,
    PDFUpload

};
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class WebSiteController extends Controller
{
    public function index($gpname)
    {

        $welcomenote = WelcomeNote::where([
					'is_deleted'=>0,
					'gp_name_in_url'=>$gpname,
					
				])
                                ->where('is_active', 1)
                                ->orderBy('id', 'desc')
                                ->first();

        // $officers = Officers::where([
					// 'is_deleted'=>0,
					// 'gp_name_in_url'=>$gpname,
					// 
				// ])
        //         ->where('is_active', 1)
        //         ->orderBy('id', 'desc')
        //         ->get();

        $officerQuery = $this->officerQuery($gpname);
        $officerCount = (clone $officerQuery)->count();
        $officerData  = $officerQuery->take(self::HOME_OFFICERS)->get();
        $sadsyaAll  =Officers::where([
					'is_deleted'=>0,
					'gp_name_in_url'=>$gpname,
					
				])
                ->where('is_active', 1)
                ->where('type', '=',  'Sadsya')
                ->orderBy('sequence_general', 'asc')
                ->get();



        $photoCount    = $this->galleryQuery($gpname, 'photos')->count();
        $gallay_photos = $this->galleryQuery($gpname, 'photos')->take(self::HOME_PHOTOS)->get();
        $videoCount    = $this->galleryQuery($gpname, 'videos')->count();
        $gallay_videos = $this->galleryQuery($gpname, 'videos')->take(self::HOME_VIDEOS)->get();


        $navbar =  Navbars::where([
					'is_deleted'=>0,
					'gp_name_in_url'=>$gpname,
					
				])
                                ->where('is_active', 1)
                                ->orderBy('id', 'desc')
                                ->first();

        $slider = Slider::where([
					'is_deleted'=>0,
					'gp_name_in_url'=>$gpname,
					
				])
                                ->where('is_active', 1)        
                                ->orderBy('id', 'desc')
                                ->get();

       $marquee = Marquees::where([
					'is_deleted'=>0,
					'gp_name_in_url'=>$gpname,
					
				])
                                ->where('is_active', 1)       
                                ->orderBy('id', 'asc')
                                ->pluck('message')   // get only the message column
                                ->implode(' | ');    // join with |

        $yojna_all = Yojna::where([
					'is_deleted'=>0,
					'gp_name_in_url'=>$gpname,
					
				])
                                ->where('is_active', 1)
                                ->orderBy('id', 'desc')
                                ->get();
        $pdf_all = PDFUpload::where([
					'is_deleted'=>0,
					'gp_name_in_url'=>$gpname,
					
				])
                ->where('is_active', 1)
                ->orderBy('id', 'desc')
                ->get();

        $AbhiyanAll = Abhiyans::where([
					'is_deleted'=>0,
					'gp_name_in_url'=>$gpname,
					
				])
                                ->where('is_active', 1)        
                                ->orderBy('id', 'desc')
                                ->get();

         $famouslocations = Famouslocations::where([
					'is_deleted'=>0,
					'gp_name_in_url'=>$gpname,
					
				])
                                ->where('is_active', 1)
                                ->orderBy('id', 'desc')
                                ->get();                    
        $stateLeaders = \App\Models\StateLeader::forSite();

        return view('website.index', compact('stateLeaders','welcomenote','gallay_photos', 'gallay_videos', 'navbar', 'slider', 'marquee', 'famouslocations', 'AbhiyanAll', 'yojna_all','officerData','sadsyaAll','pdf_all','gpname','officerCount','photoCount','videoCount'));
    }

    /** Home page shows only this many; the rest is on the full pages below. */
    const HOME_PHOTOS = 8;
    const HOME_VIDEOS = 3;
    const HOME_OFFICERS = 8;

    /** Items per batch on the full pages (first load and each load while scrolling). */
    const PAGE_PHOTOS = 16;
    const PAGE_VIDEOS = 6;
    const PAGE_OFFICERS = 12;

    private function galleryQuery(string $gpname, string $type)
    {
        return Gallary::where(['is_deleted' => 0, 'gp_name_in_url' => $gpname])
            ->where('is_active', 1)
            ->where('type_attachment', $type === 'photos' ? 'Image' : 'Video')
            ->orderBy('id', 'desc');
    }

    private function officerQuery(string $gpname)
    {
        return Officers::where(['is_deleted' => 0, 'gp_name_in_url' => $gpname])
            ->where('is_active', 1)
            ->where('type', 'Officer')
            ->orderBy('sequence_officer', 'asc')
            ->orderBy('id');
    }

    private function activeNavbar(string $gpname)
    {
        return Navbars::where(['is_deleted' => 0, 'gp_name_in_url' => $gpname])->where('is_active', 1)->orderBy('id', 'desc')->first();
    }

    /** Full photo or video gallery; ?partial=1 returns the next batch as JSON for loading while scrolling. */
    public function gallery(Request $request, $gpname, $type)
    {
        $items = $this->galleryQuery($gpname, $type)
            ->paginate($type === 'photos' ? self::PAGE_PHOTOS : self::PAGE_VIDEOS)->withQueryString();

        if ($request->boolean('partial')) {
            return response()->json([
                'html'      => view('website.partials.gallery-cards', compact('items', 'type'))->render(),
                'next_page' => $items->hasMorePages() ? $items->currentPage() + 1 : null,
            ]);
        }

        $navbar = $this->activeNavbar($gpname);
        $title  = $type === 'photos' ? 'छायाचित्र प्रदर्शनी' : 'चलतचित्र प्रदर्शनी';
        return view('website.gallery', compact('items', 'type', 'navbar', 'gpname', 'title'));
    }

    /** Full list of officers; ?partial=1 returns the next batch as JSON for loading while scrolling. */
    public function officers(Request $request, $gpname)
    {
        $items = $this->officerQuery($gpname)->paginate(self::PAGE_OFFICERS)->withQueryString();

        if ($request->boolean('partial')) {
            return response()->json([
                'html'      => view('website.partials.officer-cards', compact('items'))->render(),
                'next_page' => $items->hasMorePages() ? $items->currentPage() + 1 : null,
            ]);
        }

        $navbar = $this->activeNavbar($gpname);
        $title  = 'अधिकाऱ्यांचा संपर्क तपशील';
        return view('website.officers', compact('items', 'navbar', 'gpname', 'title'));
    }


public function dakhalaStore(Request $request)
{
    $data = $request->validate([
        'mobile_no'        => ['required', 'regex:/^[6-9]\d{9}$/'],
        'applicant_name'   => 'required|string|max:255',
        'applicant_email'   => 'required|email|max:255',
        'print_name'       => 'required|string|max:255',
        'address'          => 'required|string',
        'certificate_type' => 'required|string',
        'gp_name_in_url'   => 'required|string',
    ]);

    try {
        ContactDakhala::create($data);

        return redirect()->back()
            ->with('dakhala_success', 'आपला अर्ज यशस्वीरित्या सबमिट झाला आहे.')
            ->withFragment('dakhala');

    } catch (\Exception $e) {

        \Log::error($e);

        return redirect()->back()
            ->with('dakhala_error', 'काहीतरी चूक झाली. कृपया पुन्हा प्रयत्न करा.')
            ->withFragment('dakhala');
    }
}
}
