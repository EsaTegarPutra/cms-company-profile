<?php

namespace App\Http\Controllers;

use App\Models\AboutLanding;
use App\Models\BaganLanding;
use App\Models\BannerContent;
use App\Models\BannerLanding;
use App\Models\EventLanding;
use App\Models\FeatureLanding;
use App\Models\GalleryLanding;
use App\Models\GeneralLanding;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Intervention\Image\Drivers\Gd\Driver;
use Intervention\Image\ImageManager;

class LandingSettingController extends Controller
{
    public function index(Request $request)
    {
        $aboutLanding = AboutLanding::first();
        $bannerContent = BannerContent::first();
        $banners = BannerLanding::orderBy('id', 'desc')->get();
        $galleries = GalleryLanding::orderBy('id', 'desc')->get();
        $bagans = BaganLanding::orderBy('id', 'desc')->get();
        $features = FeatureLanding::orderBy('id', 'desc')->get();
        $events = EventLanding::orderBy('id', 'desc')->get();

        $banner = null;
        $gallery = null;
        $bagan = null;
        $event = null;
        $feature = null;

        // kalau klik edit
        if ($request->filled('edit_banner')) {
            $banner = BannerLanding::find($request->edit_banner);
        }
        if ($request->filled('edit_gallery')) {
            $gallery = GalleryLanding::find($request->edit_gallery);
        }
        if ($request->filled('edit_bagan')) {
            $bagan = BaganLanding::find($request->edit_bagan);
        }
        if ($request->filled('edit_feature')) {
            $feature = FeatureLanding::find($request->edit_feature);
        }
        if ($request->filled('edit_event')) {
            $event = EventLanding::find($request->edit_event);
        }
        return view('admin.setting.index', compact('aboutLanding', 'bannerContent', 'banners', 'galleries', 'bagans', 'features', 'events', 'banner', 'gallery', 'bagan', 'feature', 'event'));
    }

    public function updateGeneralLanding(Request $request)
    {
        $validated = $request->validate([
            // Branding
            'company_name' => 'nullable|string|max:255',
            'title' => 'nullable|string|max:255',
            'tagline' => 'nullable|string|max:255',

            // Kontak
            'area_code' => 'nullable|string|max:50',
            'email' => 'nullable|email|max:255',
            'phone_number' => 'nullable|string|max:30',
            'address' => 'nullable|string',

            // Operasional
            'start_day' => 'nullable|string|max:20',
            'end_day' => 'nullable|string|max:20',
            'start_time' => 'nullable',
            'end_time' => 'nullable',

            // Sosial media
            'facebook' => 'nullable|url',
            'instagram' => 'nullable|url',
            'youtube' => 'nullable|url',
            'tiktok' => 'nullable|url',
            'twitter' => 'nullable|url',

            // SEO
            'meta_title' => 'nullable|string|max:255',
            'meta_keywords' => 'nullable|string|max:255',
            'meta_description' => 'nullable|string',

            // Asset
            'logo' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
            'favicon' => 'nullable|image|mimes:jpg,jpeg,png,ico|max:1024',

            // System
            'maintenance_mode' => 'nullable',
        ]);

        $generalLanding = GeneralLanding::firstOrNew();
        $generalLanding->updated_by = Auth::id();

        // ===== LOGO UPLOAD =====
        if ($request->hasFile('logo')) {
            if ($generalLanding->logo) {
                Storage::disk('public')->delete($generalLanding->logo);
            }

            $validated['logo'] = $request->file('logo')
                ->store('general-landing', 'public');
        }

        // ===== FAVICON UPLOAD =====
        if ($request->hasFile('favicon')) {
            if ($generalLanding->favicon) {
                Storage::disk('public')->delete($generalLanding->favicon);
            }

            $faviconPath = $request->file('favicon')
                ->store('general-landing', 'public');

            // resize favicon → 64x64
            $manager = new ImageManager(new Driver());
            $image = $manager->read(storage_path('app/public/' . $faviconPath));
            $image->resize(64, 64)->save();

            $validated['favicon'] = $faviconPath;
        }

        // Checkbox handling (penting!)
        $validated['maintenance_mode'] = $request->has('maintenance_mode');

        $generalLanding->fill($validated)->save();

        return redirect()
            ->route('admin.setting.setting_page', ['tab' => 'general'])
            ->with('success', 'Informasi Umum berhasil diperbarui');
    }

    public function updateAboutLanding(Request $request)
    {
        $validated = $request->validate([
            'header' => 'nullable|string|max:255',
            'description' => 'nullable|string',
            'vision' => 'nullable|string',
            'mission' => 'nullable|string',
            'quote_text' => 'nullable|string',
            'quote_author' => 'nullable|string|max:50',
        ]);

        $aboutLanding = AboutLanding::firstOrNew();
        $aboutLanding->updated_by = Auth::id();

        if ($request->hasFile('picture_1')) {
            if ($aboutLanding->picture_1) {
                Storage::disk('public')->delete($aboutLanding->picture_1);
            }

            $validated['picture_1'] = $request->file('picture_1')
                ->store('about-landing', 'public');
        }

        if ($request->hasFile('picture_2')) {
            if ($aboutLanding->picture_2) {
                Storage::disk('public')->delete($aboutLanding->picture_2);
            }

            $validated['picture_2'] = $request->file('picture_2')
                ->store('about-landing', 'public');
        }
        if ($request->hasFile('picture_3')) {
            if ($aboutLanding->picture_3) {
                Storage::disk('public')->delete($aboutLanding->picture_3);
            }

            $validated['picture_3'] = $request->file('picture_3')
                ->store('about-landing', 'public');
        }

        $aboutLanding->fill($validated)->save();

        return response()->json([
            'message' => 'Tentang Perusahaan berhasil diperbarui'
        ]);
    }

    public function updateBannerContent(Request $request)
    {
        $validated = $request->validate([
            'title' => 'nullable|string|max:255',
            'description' => 'nullable|string',
            'button_1' => 'nullable|string',
            'button_2' => 'nullable|string',
            'button_1_url' => 'nullable|string',
            'button_2_url' => 'nullable|string',
        ]);

        $bannerContent = BannerContent::firstOrNew();
        $bannerContent->updated_by = Auth::id();

        $bannerContent->fill($validated)->save();

        return response()->json([
            'message' => 'Banner Content berhasil diperbarui'
        ]);

        // if ($request->expectsJson()) {
        //     return response()->json([
        //         'message' => 'Banner Content berhasil diperbarui'
        //     ]);
        // }

        // return redirect()
        //     ->route('admin.setting.setting_page', ['tab' => 'banner'])
        //     ->with('success', 'Banner Content berhasil diperbarui');
    }
}
