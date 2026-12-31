<?php

namespace App\Http\Controllers;

use App\Models\BrosurPmb;
use App\Models\InstagramPost;
use App\Models\PromoQuiz;
use App\Models\QuickInfo;
use App\Models\Setting;

class HomeController extends Controller
{
    public function index()
    {
        $pmb_end_date = Setting::get_value('pmb_end_date', date('Y-m-d\TH:i:s', strtotime('+30 days')));

        // Auto turn off popup if PMB ended
        if (strtotime($pmb_end_date) < time()) {
            if (Setting::get_value('pmb_auto_off_handled', '0') == '0') {
                Setting::set_value('show_brosur_popup', '0', 'boolean');
                Setting::set_value('pmb_auto_off_handled', '1', 'boolean');
            }
        }

        $brosurs = BrosurPmb::cachedForHome();

        // Safety check agar tidak crash kalau belum migrate
        try {
            $quickInfos = QuickInfo::cachedForHome();
            $instagramPosts = InstagramPost::cachedForHome();
            $featuredQuiz = PromoQuiz::getLandingFeatured();
        } catch (\Exception $e) {
            $quickInfos = collect();
            $instagramPosts = collect();
            $featuredQuiz = null;
        }

        return view('welcome', compact('brosurs', 'quickInfos', 'instagramPosts', 'featuredQuiz'));
    }
}
