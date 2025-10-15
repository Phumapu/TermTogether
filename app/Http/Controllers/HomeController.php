<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Dictionary;
use App\Models\Term;

class HomeController extends Controller
{
    public function home(Request $request)
    {
        // Lấy 6 từ điển công khai gần đây nhất
        $dictionaries = Dictionary::where('is_public', true)
            ->orderBy('created_at', 'desc')
            ->take(6)
            ->get();
    
        // Lấy 8 thuật ngữ gần đây nhất kèm thông tin dictionary và user
        $terms = Term::with(['dictionary.user'])
        ->orderBy('created_at', 'desc')
        ->take(8)
        ->get()
        ->each(function ($term) {
            $term->author_name = $term->dictionary->user->name ?? 'Không rõ';
            $term->dictionary_name = $term->dictionary->name ?? 'Không rõ';
            $term->dictionary_description = $term->dictionary->description ?? '';
        });
    
        // Nếu có file view home.blade.php
        if (view()->exists('home')) {
            return view('home', compact('dictionaries', 'terms'));
        }
    
        // Nếu không có view thì trả về JSON
        return response()->json([
            'dictionaries' => $dictionaries,
            'terms' => $terms,
        ], 200);
    }
    

}
