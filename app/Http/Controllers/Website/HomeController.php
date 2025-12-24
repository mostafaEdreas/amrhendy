<?php

namespace App\Http\Controllers\Website;

use App\Http\Controllers\Controller;
use App\Models\Benefit;
use App\Models\Blog;
use App\Models\Client;
use App\Models\Dashboard\AboutStruct;
use App\Models\Dashboard\AboutUs;
use App\Models\Dashboard\Domain;
use App\Models\Dashboard\Hosting;
use App\Models\Dashboard\Plan;
use App\Models\Category;
use App\Models\Partener;
use App\Models\Slider;
use App\Models\Faq;
use App\Models\Product;
use App\Models\Project;
use App\Models\Service;
use App\Models\Section;
use App\Models\Team;
use App\Models\Testimonial;
use App\Models\SiteAddress;
use App\Models\Phone;
use Illuminate\Http\Request;

class HomeController extends Controller
{
    /**
     * Handle the incoming request.
     */
    public function __invoke(Request $request)
    {
        $currentLanguage = app()->getLocale();
        $data['banner'] = Slider::home()->active()->forLanguage($currentLanguage)->orderBy('order')->first();
        $data['sliders'] = Slider::home()->active()->forLanguage($currentLanguage)->orderBy('order')->get();
        $data['about'] = AboutUs::first();
        $data['teams'] = Team::active()->get();
        $data['about_structs'] = AboutStruct::active()->orderBy('order')->get();
        $data['products'] = Product::active()->orderBy('order')->take(4)->get();
        $data['projects'] = Project::active()->orderBy('order')->get();
        $data['benefits'] = Benefit::active()->orderBy('order')->general()->take(4)->get();
        $data['services'] = Service::active()->orderBy('order')->take(3)->get();
        $data['testimonials'] = Testimonial::active()->get();
        $data['blogs'] = Blog::active()->home()->orderBy('order')->take(3)->get();
        $data['clients'] = Client::active()->orderBy('order')->take(6)->get();
        $data['partners'] = Partener::active()->orderBy('order')->get();

        $data['faqs'] = Faq::active()->general()->orderBy('order')->take(5)->get();
        $data['Benefits'] = Benefit::active()->orderBy('order')->general()->take(4)->get();
        $data['categories'] = Category::with('products')->active()->home()->orderBy('order')->take(4)->get();
        $data['site_addresses'] = SiteAddress::active()->orderBy('order')->get();
        $data['products_section'] = Section::where('key', 'products')->get();
        $data['testimonial_section'] = Section::where('key', 'testimonial')->get();
        $data['team_section'] = Section::where('key', 'team')->get();

        $data['blogs_section'] = Section::where('key', 'blogs')->get();
        $data['about_structs'] = AboutStruct::active()->orderBy('order')->get();
        // Get all sections and organize by key
        $allSections = Section::where('status', 1)->get();
        $data['sections'] = $allSections->keyBy('key');
        $data['phones'] = Phone::active()->orderBy('order', 'asc')->orderBy('updated_at', 'desc')->get();
        $socialMediaLinks = [
            'whatsapp' => config('settings.site_whatsapp') ? 'https://wa.me/' . ltrim(config('settings.site_whatsapp'), '+') : '#',
            'facebook' => config('settings.site_facebook') ?? '#',
            'twitter' => config('settings.site_twitter') ?? '#',
            'instagram' => config('settings.site_instagram') ?? '#',
            'youtube' => config('settings.site_youtube') ?? '#',
            'linkedin' => config('settings.site_linkedin') ?? '#',
            'tiktok' => config('settings.site_tiktok') ?? '#',
            'snapchat' => config('settings.site_snapchat') ?? '#',
            'pinterest' => config('settings.site_pinterest') ?? '#',
            'telegram' => config('settings.site_telegram') ?? '#',
        ];
        $data['socialMediaLinks'] = $socialMediaLinks;

        return view('Website.home', $data);
    }
}