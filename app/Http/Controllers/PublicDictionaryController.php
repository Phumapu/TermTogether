<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Dictionary;
use App\Models\Term;
use App\Models\Category;

class PublicDictionaryController extends Controller
{
    public function index()
    {
        // ✅ Thêm dòng này để lấy danh mục
        $categories = Category::all();

        // Lấy danh sách từ điển công khai
        $dictionaries = Dictionary::where('is_public', true)
            ->orderBy('created_at', 'desc')
            ->get();

        // Ưu tiên view dictionaries/public.blade.php
        if (view()->exists('dictionaries.public')) {
            // ✅ Truyền thêm biến $categories
            return view('dictionaries.public', compact('dictionaries', 'categories'));
        }

        // Fallback: nếu view khác tên
        if (view()->exists('public-term')) {
            return view('public-term', compact('dictionaries', 'categories'));
        }

        // Trả về JSON nếu không tìm thấy view
        return response()->json([
            'dictionaries' => $dictionaries,
            'categories' => $categories
        ], 200);
    }

    // Hiển thị từ điển theo danh mục
    public function byCategory($id)
    {
        $categories = Category::all();

        $dictionaries = Dictionary::where('idCategories', $id)
            ->where('is_public', true)
            ->with('user')
            ->get();

        return view('dictionaries.public', compact('categories', 'dictionaries'));
    }
            public function showSuggestion($id)
        {
            $dictionary = Dictionary::findOrFail($id);

        // Lấy thuật ngữ
        $terms = Term::where('dictionary_id', $id)
                    ->orderBy('created_at', 'desc')
                    ->paginate(12);

        // Lấy tên từ điển và tách từ
        $currentName = $dictionary->name;
        $nameWithoutPrefix = preg_replace('/^Từ điển\s+/i', '', $currentName);
        $words = explode(' ', $nameWithoutPrefix);

        // Loại bỏ các từ phổ biến
        $stopWords = ['họ', 'của', 'và', 'với'];
        $words = array_diff($words, $stopWords);

        // Query gợi ý
        $dictionaries = Dictionary::where('id', '<>', $id)
            ->where(function($query) use ($words) {
                foreach ($words as $word) {
                    $query->orWhere('name', 'like', "%{$word}%");
                }
            })
            ->orderBy('created_at', 'desc')
            ->take(5)
            ->get();

        return view('terms.indextermdictionary', compact('dictionary', 'terms', 'dictionaries'));

        }

}
