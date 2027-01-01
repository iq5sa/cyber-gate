<?php

namespace App\Http\Controllers;

use App\Models\Faq;
use App\Models\Legislation;
use App\Models\SecurityTip;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Number;

class FrontendController extends Controller
{
    public function home()
    {
        $tips = SecurityTip::where('is_published', 1)
            ->latest()
            ->take(3)
            ->get();

        $faqs = Faq::where('is_active', true)->orderBy('created_at')->take(5)->get();

        return view('home', compact('tips', 'faqs'));
    }

    public function legislations()
    {
        $items = Legislation::latest()->get();

        // Size is read from disk, there is no column for it
        $disk = Storage::disk('public');
        $items->each(function (Legislation $item) use ($disk) {
            $item->file_size = $item->pdf_path && $disk->exists($item->pdf_path)
                ? Number::fileSize($disk->size($item->pdf_path), maxPrecision: 1)
                : null;
        });

        return view('legislations', compact('items'));
    }

    public function securityTips()
    {
        // Get only published tips (is_published = 1)
        $tips = SecurityTip::where('is_published', 1)
            ->latest()
            ->paginate(12);

        return view('security-tips', compact('tips'));
    }

    public function showTip($slug)
    {
        // Fetch only published tip by slug
        $tip = SecurityTip::where('slug', $slug)
            ->where('is_published', 1)
            ->first();

        // If not found or not published → 404
        if (!$tip) {
            return view("404");
        }

        // Fetch published related tips (exclude current tip)
        $relatedTips = SecurityTip::where('is_published', 1)
            ->where('id', '!=', $tip->id)
            ->latest()
            ->take(5)
            ->get();

        return view('security-tips-details', [
            'tip' => $tip,
            'relatedTips' => $relatedTips,
        ]);
    }


    public function reportIncident()
    {
        return view('report-incident');
    }

    public function faq()
    {
        $faqs = Faq::where('is_active', true)->orderBy('created_at')->get();

        return view('get-help', compact('faqs'));
    }



}
