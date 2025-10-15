<?php
namespace App\Http\Controllers;

use App\Models\Term;
use App\Models\Dictionary;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
// Thêm dòng này để dùng Str
use Illuminate\Support\Str;
class TermController extends Controller
{
    public function edit($id)
    {
        $term = Term::findOrFail($id);
        $dictionary = $term->dictionary;
        return view('terms.edit', compact('term', 'dictionary'));
    }

    public function destroy($id)
    {
        $term = Term::findOrFail($id);
        $dictionaryId = $term->dictionary_id;
        $term->delete();
        return redirect()->route('author.dictionary.terms', $dictionaryId)
                         ->with('success', ' Xóa thuật ngữ thành công');
    }

    public function store(Request $request)
    {
        $request->validate([
            'term' => 'required|string|max:255',
            'definition' => 'required|string',
            'dictionary_id' => 'required|integer|exists:dictionaries,id',
        ]);
    
        // ✅ Kiểm tra trùng thuật ngữ trong cùng từ điển
        $exists = Term::where('dictionary_id', $request->dictionary_id)
            ->whereRaw('LOWER(term) = ?', [strtolower($request->term)])
            ->exists();
    
        if ($exists) {
            return redirect()->back()
                            ->withInput()
                            ->with('error', 'Thuật ngữ "' . $request->term . '" đã tồn tại');
        }
    
        // ✅ Lấy danh sách thuật ngữ cùng từ điển (không lấy toàn bộ)
        $dictionaryTerms = Term::where('dictionary_id', $request->dictionary_id)
            ->get(['id', 'term'])
            ->toArray();
    
        // ✅ Tự động liên kết trong định nghĩa
        $linkedDefinition = $this->autoLinkDefinition($request->definition, $dictionaryTerms);
    
        // ✅ Lưu thuật ngữ mới
        Term::create([
            'term' => $request->term,
            'definition' => $linkedDefinition,
            'dictionary_id' => $request->dictionary_id,
        ]);
    
        return redirect()->route('author.dictionary.terms', $request->dictionary_id)
                        ->with('success', 'Thêm thuật ngữ thành công');
    }
    
    
    public function update(Request $request, $id)
    {
        $request->validate([
            'term' => 'required|string|max:255',
            'definition' => 'required|string',
            'dictionary_id' => 'required|integer|exists:dictionaries,id',
        ]);
    
        $term = Term::findOrFail($id);
    
        // ✅ Chỉ lấy các thuật ngữ trong cùng từ điển (trừ chính nó)
        $dictionaryTerms = Term::where('dictionary_id', $request->dictionary_id)
            ->where('id', '!=', $id)
            ->get(['id', 'term'])
            ->toArray();
    
        // ✅ Auto-link chỉ trong cùng từ điển
        $linkedDefinition = $this->autoLinkDefinition($request->definition, $dictionaryTerms);
    
        // ✅ Cập nhật
        $term->update([
            'term' => $request->term,
            'definition' => $linkedDefinition,
            'dictionary_id' => $request->dictionary_id,
        ]);
    
        return redirect()->route('author.dictionary.terms', $request->dictionary_id)
                        ->with('success', 'Thuật ngữ đã được cập nhật!');
    }

    public function create($dictionaryId)
    {
        $dictionary = Dictionary::findOrFail($dictionaryId);
        return view('terms.write', compact('dictionary'));
    }

    public function selectDictionary()
    {
        $dictionaries = Dictionary::orderBy('name')->get();
        return view('terms.select_dictionary', compact('dictionaries'));
    }

    public function index()
    {
        $terms = Term::with(['dictionary.user'])
            ->orderBy('created_at', 'desc')
            ->get()
            ->map(function($term) {
                return [
                    'id' => $term->id,
                    'term' => $term->term,
                    'definition' => $term->definition,
                    // lấy tên tác giả từ dictionary->user
                    'author' => $term->dictionary->user->name ?? 'Không rõ',
                    'dictionary' => [
                        'id' => $term->dictionary->id ?? null,
                        'name' => $term->dictionary->name ?? 'Không rõ',
                        'description' => $term->dictionary->description ?? '',
                    ],
                ];
            });
        //dd($terms);
         return view('terms.index', compact('terms'));
    }

    
    public function SearchTermsByDictionary(Request $request, $id)
    {
        $dictionary = Dictionary::findOrFail($id);

        // Lấy query search
        $query = trim($request->input('q', ''));

        // Nếu autocomplete
        if ($request->has('autocomplete')) {
            $terms = Term::with('dictionary.user') // eager load dictionary + user
                        ->where('dictionary_id', $id)
                        ->where('term', 'like', "%{$query}%")
                        ->limit(10)
                        ->get(['id','term','dictionary_id']);

            // Map thêm tên tác giả
            $terms = $terms->map(function($t){
                return [
                    'id' => $t->id,
                    'term' => $t->term,
                    'author_name' => $t->dictionary->user->full_name ?? $t->dictionary->user->name ?? 'Không rõ',
                ];
            });

            return response()->json($terms);
        }

    // View chính
    $terms = Term::with('dictionary.user') // eager load dictionary + user
                 ->where('dictionary_id', $id)
                 ->where('term', 'like', "%{$query}%")
                 ->paginate(20);

    // 🔹 Lấy danh sách gợi ý từ điển gần giống
    $dictionaries = Dictionary::where('id', '<>', $id)
        ->where('name', 'like', '%' . $dictionary->name . '%')
        ->orderBy('created_at', 'desc')
        ->take(5)
        ->get();
    // // Trả về JSON để test Postman
        //  return response()->json([
        //      'status' => 'success',
        //      'dictionary' => [
        //          'id' => $dictionary->id,
        //          'name' => $dictionary->name,
        //          'description' => $dictionary->description,
        //      ],
        //      'search_query' => $query,
        //      'total_results' => $terms->total(),
        //      'terms' => $terms->items(),
        //  ]);
        return view('terms.indextermdictionary', compact('dictionary', 'terms', 'dictionaries'));
    }

    public function autocomplete(Request $request)
    {
        $query = $request->input('q', '');
        $terms = Term::where('term', 'like', "%{$query}%")
                    ->limit(10)
                    ->get(['id','term']);

        // map để trả cả url
        $terms = $terms->map(function($t){
            return [
                'id' => $t->id,
                'term' => $t->term,
                'url' => route('show.term', ['id' => $t->id])
            ];
        });

        return response()->json($terms);
    }

    public function search(Request $request)
    {
        $query = trim($request->input('q', ''));

        // Lấy danh sách terms có liên quan
        $terms = Term::with('user', 'dictionary')
                    ->where('term', 'like', "%{$query}%")
                    ->paginate(20);

        return view('terms.index', compact('terms', 'query'));
    }

    public function show($id)
    {
        $term = Term::with(['user', 'dictionary'])->findOrFail($id);

        $dictionaryTerms = Term::where('dictionary_id', $term->dictionary_id)
                                ->get(['id', 'term'])
                                ->toArray();

        $term->definition = $this->autoLinkDefinition($term->definition, $dictionaryTerms);

        return view('terms.show', compact('term'));
    }
    public function termsOfAuthor(Request $request)
    {
        $userId = auth()->id();

        // Lấy tất cả từ điển của tác giả (dùng để dropdown lọc)
        $dictionaries = Dictionary::where('user_id', $userId)->orderBy('name')->get();

        // Lấy term theo filter dictionary nếu có, nếu không thì lấy tất cả
        $query = Term::with(['user', 'dictionary'])
            ->whereHas('dictionary', function($q) use ($userId) {
                $q->where('user_id', $userId);
            });

        if ($request->filled('dictionary_id')) {
            $query->where('dictionary_id', $request->dictionary_id);
        }

        $terms = $query->orderBy('created_at', 'desc')->paginate(12);

        $isOwner = true; // hoặc kiểm tra quyền của người dùng
        return view('terms.termofauthor', compact('dictionaries', 'terms', 'isOwner'));
    }
    /**
     * Private helper: auto-link các thuật ngữ trong HTML
     */
    private function autoLinkDefinition($html, $terms = null, $dictionaryId = null)
    {
        $html = html_entity_decode($html, ENT_QUOTES | ENT_HTML5, 'UTF-8');
    
        // ⚙️ Bắt buộc chỉ lấy các thuật ngữ cùng từ điển
        if ($terms === null) {
            if ($dictionaryId) {
                $terms = Term::where('dictionary_id', $dictionaryId)
                            ->get(['id', 'term'])
                            ->toArray();
            } else {
                // Nếu không có dictionary_id thì không xử lý liên kết
                return $html;
            }
        }
    
        if (!$html || empty($terms)) return $html;
        if (!class_exists('DOMDocument') || !class_exists('DOMXPath')) return $html;
    
        try {
            $mbStrlen = fn($s) => function_exists('mb_strlen') ? mb_strlen($s) : strlen($s);
            $mbStrtolower = fn($s) => function_exists('mb_strtolower') ? mb_strtolower($s) : strtolower($s);
    
            // Sắp xếp giảm dần theo độ dài của từ (tránh trùng lặp một phần)
            usort($terms, fn($a, $b) => $mbStrlen($b['term']) <=> $mbStrlen($a['term']));
    
            $termToId = [];
            $escapedTerms = [];
            foreach ($terms as $t) {
                if (!isset($t['term']) || trim($t['term']) === '') continue;
                $key = $mbStrtolower($t['term']);
                if (!isset($termToId[$key])) {
                    $termToId[$key] = $t['id'];
                    $escapedTerms[] = preg_quote($t['term'], '/');
                }
            }
    
            if (empty($escapedTerms)) return $html;
    
            $alternation = implode('|', $escapedTerms);
            $pattern = '/(?<![\p{L}\p{N}])(' . $alternation . ')(?![\p{L}\p{N}])/iu';
    
            $doc = new \DOMDocument();
            libxml_use_internal_errors(true);
            $loaded = $doc->loadHTML('<?xml encoding="utf-8" ?>' . $html, LIBXML_HTML_NOIMPLIED | LIBXML_HTML_NODEFDTD);
            libxml_clear_errors();
            if (!$loaded) return $html;
    
            $xpath = new \DOMXPath($doc);
            $textNodes = $xpath->query('//text()[not(ancestor::a) and not(ancestor::script) and not(ancestor::style)]');
    
            foreach ($textNodes as $textNode) {
                $originalText = $textNode->nodeValue;
                if (!$originalText) continue;
    
                $matches = [];
                if (!preg_match_all($pattern, $originalText, $matches, PREG_OFFSET_CAPTURE)) continue;
    
                $fragment = $doc->createDocumentFragment();
                $lastIndex = 0;
    
                foreach ($matches[0] as $m) {
                    [$matchedText, $offset] = $m;
                    $prefix = substr($originalText, $lastIndex, $offset - $lastIndex);
                    if ($prefix !== '') $fragment->appendChild($doc->createTextNode($prefix));
    
                    $termId = $termToId[$mbStrtolower($matchedText)] ?? null;
    
                    if ($termId === null) {
                        $fragment->appendChild($doc->createTextNode($matchedText));
                    } else {
                        $a = $doc->createElement('a');
                        $a->setAttribute('href', route('show.term', ['id' => $termId]));
                        $a->setAttribute('class', 'term-link');
                        $a->setAttribute('data-term-id', (string)$termId);
                        $a->appendChild($doc->createTextNode($matchedText));
                        $fragment->appendChild($a);
                    }
    
                    $lastIndex = $offset + strlen($matchedText);
                }
    
                if ($lastIndex < strlen($originalText)) {
                    $fragment->appendChild($doc->createTextNode(substr($originalText, $lastIndex)));
                }
    
                $textNode->parentNode->replaceChild($fragment, $textNode);
            }
    
            $result = $doc->saveHTML();
            $result = preg_replace('/^<\?xml.+?\?>/u', '', $result);
            return $result;
    
        } catch (\Throwable $e) {
            return $html;
        }
    }
    
        public function jsonList()
        {
            $terms = Term::with(['dictionary.user'])
                ->select('id', 'term', 'definition', 'dictionary_id')
                ->get()
                ->map(function ($t) {
                    return [
                        'id' => $t->id,
                        'term' => $t->term,
                        'definition' => $t->definition ?? '',
                        'author_name' => $t->dictionary->user->name ?? 'Không rõ', // <-- name lấy từ user.name
                        'dictionary_name' => $t->dictionary->name ?? 'Chưa có tên',
                    ];
                });

            return response()->json($terms);
        }
        public function preview($id)
        {
            // Buộc query mới, không dùng cache cũ
            $term = Term::with('user', 'dictionary')->findOrFail($id);

            return response()->json([
                'term' => $term->term,
                'definition' => Str::limit(strip_tags($term->definition), 800, '...'),
                'author' => optional($term->user)->full_name ?? 'Không rõ',
            ]);
        }

    }
?>
