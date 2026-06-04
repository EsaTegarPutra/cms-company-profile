<?php

namespace App\Http\Controllers;

use App\Models\AboutLanding;
use App\Models\AssetCompany;
use App\Models\BaganLanding;
use App\Models\BannerContent;
use App\Models\BannerLanding;
use App\Models\BoardCompany;
use App\Models\CategoryAsset;
use App\Models\EventLanding;
use App\Models\FeatureLanding;
use App\Models\GalleryLanding;
use App\Models\GeneralLanding;
use App\Models\MitraCompany;
use Illuminate\Http\Request;

class LandingController extends Controller
{
    public function index()
    {
        $aboutLanding = AboutLanding::first();
        $bannerContent = BannerContent::first();
        $banners = BannerLanding::latest()->take(6)->get();
        $assets = AssetCompany::latest()->take(6)->get();
        $galleries = GalleryLanding::latest()->take(6)->get();
        $events = EventLanding::latest()->take(6)->get();
        $features = FeatureLanding::latest()->take(6)->get();
        $mitras = MitraCompany::all();

        // $todayVisitors = Visitor::where('visit_date', now()->toDateString())->count();
        return view('landing.home', compact('aboutLanding', 'bannerContent', 'banners', 'assets', 'galleries', 'events', 'features', 'mitras'));
    }

    public function about()
    {
        $aboutLanding = AboutLanding::first();
        $bagans = BaganLanding::all();
        $boards = BoardCompany::all();
        return view('landing.content.about', compact('aboutLanding', 'bagans', 'boards'));

    }

    public function asset(Request $request)
    {
        $query = AssetCompany::with('category');

        // Fitur Search
        if ($request->has('search') && $request->search != '') {
            $searchTerm = $request->search;
            $query->where(function ($q) use ($searchTerm) {
                $q->where('title', 'like', '%' . $searchTerm . '%')
                    ->orWhere('summary', 'like', '%' . $searchTerm . '%');
            });
        }

        $assets = $query->get();
        $asset_featured = AssetCompany::where('is_featured', true)->with('category')->get();
        $categories = CategoryAsset::all();

        return view('landing.content.asset_all', compact('assets', 'asset_featured', 'categories'));
    }

    public function event(Request $request)
    {
        $events = EventLanding::orderBy('created_at', 'desc')->get();
        return view('landing.content.event_all', compact('events'));
    }

    public function contact()
    {
        return view('landing.content.contact');

    }

    public function showEvent($id)
    {
        $event = EventLanding::findOrFail($id);
        return view('landing.content.show_event', compact('event'));
    }

    public function showAsset($id)
    {
        $asset = AssetCompany::findOrFail($id);
        return view('landing.content.show_asset', compact('asset'));
    }

    public function sendToWhatsapp(Request $request)
    {
        $request->validate([
            'name' => 'required|string',
            'email' => 'required|email',
            'subject' => 'required|string',
            'message' => 'required|string',
        ]);

        // Ambil nomor dari General Landing
        $generalLanding = GeneralLanding::first();

        if (!$generalLanding || !$generalLanding->phone_number) {
            return back()->with('error', 'Nomor WhatsApp belum diatur');
        }

        // Format nomor (hapus 0 di depan → jadi 62)
        $phone = preg_replace('/^0/', '62', $generalLanding->phone_number);

        // Format pesan
        $text = "Halo, saya ingin menghubungi:\n\n";
        $text .= "Nama: {$request->name}\n";
        $text .= "Email: {$request->email}\n";
        $text .= "Subjek: {$request->subject}\n";
        $text .= "Pesan: {$request->message}\n";

        // Encode URL
        $encodedText = urlencode($text);

        // Redirect ke WhatsApp
        return redirect("https://wa.me/{$phone}?text={$encodedText}");
    }
}
