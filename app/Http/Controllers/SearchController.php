<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Term;
use App\Models\Dictionary;

class SearchController extends Controller
{
    public function search(Request $request)
    {
        $query = trim($request->query('q', ''));

        // Nếu không có từ khóa
        if (empty($query)) {
            return response()->json([
                'terms' => [],
                'dictionaries' => [],
                'message' => 'No search query provided'
            ]);
        }

        // Tìm kiếm trong bảng Term (theo cột term và definition)
        $terms = Term::with(['dictionary', 'user'])
            ->where('term', 'LIKE', "%{$query}%")
            ->orWhere('definition', 'LIKE', "%{$query}%")
            ->limit(10)
            ->get()
            ->map(function ($t) {
                return [
                    'title' => $t->term,
                    'description' => mb_strimwidth(strip_tags($t->definition), 0, 100, '...'),
                    'author' => $t->dictionary->user->name ?? 'Unknown',
                    'url' => route('show.term', $t->id),
                ];
            });

        // Tìm kiếm trong bảng Dictionary (theo name và description)
        $dictionaries = Dictionary::with('user')
            ->where('name', 'LIKE', "%{$query}%")
            ->orWhere('description', 'LIKE', "%{$query}%")
            ->limit(10)
            ->get()
            ->map(function ($d) {
                return [
                    'title' => $d->name,
                    'description' => mb_strimwidth(strip_tags($d->description), 0, 100, '...'),
                    'author' => $d->user->name ?? 'Unknown',
                    'url' => route('dictionary.terms', $d->id),
                ];
            });

        // Trả về JSON
        return response()->json([
            'query' => $query,
            'terms' => $terms,
            'dictionaries' => $dictionaries,
        ]);
    }
}
