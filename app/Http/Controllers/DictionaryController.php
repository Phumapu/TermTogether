<?php
namespace App\Http\Controllers;

use App\Models\Dictionary;
use App\Models\Term;
use App\Models\Category;
use Illuminate\Http\Request;
class DictionaryController extends Controller {
    // Hiển thị danh sách thuật ngữ của một từ điển thuộc tác giả
    public function listTermsOfAuthorDictionary($id) {
        $userId = session('user_id');
        if (!$userId) {
            return redirect()->route('login.auth')->with('error', 'Bạn cần đăng nhập để truy cập');
        }
        $dictionary = Dictionary::findOrFail($id);
        $isOwner = $dictionary->user_id == $userId;
        if (!$isOwner) {
            abort(403, 'Bạn không có quyền xem từ điển này');
        }
        $terms = Term::where('dictionary_id', $id)->get();
        return view('terms.listtermofdicofauthor', compact('dictionary', 'terms', 'isOwner'));
    }
    // ✅ Hiển thị tất cả từ điển của tác giả
    public function listAuthorDictionaries()
    {
        $userId = session('user_id');
        if (!$userId) {
            return redirect()->route('login.auth')
                ->with('error', 'Bạn cần đăng nhập để truy cập');
        }

        // Lấy danh mục
        $categories = Category::all();

        // Lấy các từ điển của tác giả
        $dictionaries = Dictionary::where('user_id', $userId)
            ->with('category')
            ->orderBy('created_at', 'desc')
            ->get();

        return view('dictionaries.listdictionary', compact('dictionaries', 'categories'));
    }

    // ✅ Hiển thị từ điển của tác giả theo danh mục
    public function byCategory($id)
    {
        $userId = session('user_id');
        if (!$userId) {
            return redirect()->route('login.auth')
                ->with('error', 'Bạn cần đăng nhập để truy cập');
        }

        // Lấy danh mục
        $categories = Category::all();

        // Lấy từ điển thuộc danh mục và của chính tác giả
        $dictionaries = Dictionary::where('user_id', $userId)
            ->where('idCategories', $id)
            ->with('category')
            ->orderBy('created_at', 'desc')
            ->get();

        return view('dictionaries.listdictionary', compact('dictionaries', 'categories'));
    }
    
    // Hiển thị chi tiết từ điển và danh sách thuật ngữ, chỉ cho owner
    public function show($id)
    {
        // Lấy thông tin từ điển
        $dictionary = Dictionary::findOrFail($id);

        // Lấy danh sách các từ (terms) trong từ điển đó
        $terms = Term::where('dictionary_id', $id)
                    ->orderBy('created_at', 'desc')
                    ->get();

        // Kiểm tra người dùng hiện tại có phải chủ sở hữu không (nếu có đăng nhập)
        $userId = session('user_id') ?? ($_SESSION['user_id'] ?? null);
        $isOwner = $userId && $dictionary->user_id == $userId;

        // Trả về view hiển thị
        return view('dictionaries.listdictionary', compact('dictionary', 'terms', 'isOwner'));
    }
    private $dictionaryModel;
    private $termModel;
    
    public function __construct() {
        $this->dictionaryModel = new Dictionary();
        $this->termModel = new Term();
    }
    
    // Hiển thị danh sách từ điển của user (owner/collaborator/viewer)
    public function index() {
        $userId = auth()->id();

        // Đếm số từ điển do tác giả tạo
        $dictionaryCount = Dictionary::where('user_id', $userId)->count();

        // Đếm tổng số thuật ngữ thuộc các từ điển của tác giả đó
        $termCount = Term::whereHas('dictionary', function ($query) use ($userId) {
            $query->where('user_id', $userId);
        })->count();

        return view('auth.dashboard', compact('termCount', 'dictionaryCount'));
    }
    
    // 🧩 Hiển thị form tạo từ điển
    public function create()
    {
        $categories = Category::all();
        return view('dictionaries.create', compact('categories'));
    }

    // 🧩 Lưu từ điển mới
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'idCategories' => 'required|exists:categories,idCategories',
        ], [
            'name.required' => 'Vui lòng nhập tên từ điển',
            'idCategories.required' => 'Vui lòng chọn danh mục',
            'idCategories.exists' => 'Danh mục không hợp lệ',
        ]);

        $dictionary = Dictionary::create([
            'name' => $request->name,
            'description' => $request->description,
            'idCategories' => $request->idCategories,
            'is_public' => $request->has('is_public'),
            'user_id' => session('user_id') ?? 1, // fallback nếu chưa có login
        ]);

        return redirect()->route('author.dictionaries')
                         ->with('success', 'Thêm từ điển thành công');
    }

    // 🧩 Hiển thị form chỉnh sửa từ điển
    public function edit($id)
    {
        $userId = session('user_id');
        if (!$userId) {
            return redirect()->route('login.auth')->with('error', 'Bạn cần đăng nhập để truy cập');
        }

        $dictionary = Dictionary::findOrFail($id);

        // Chỉ chủ sở hữu mới được sửa
        if ($dictionary->user_id != $userId) {
            abort(403, 'Bạn không có quyền chỉnh sửa từ điển này');
        }

        $categories = Category::all();
        return view('dictionaries.edit', compact('dictionary', 'categories'));
    }

    // 🧩 Cập nhật từ điển
    public function update(Request $request, $id)
    {
        $userId = session('user_id') ?? auth()->id();

        if (!$userId) {
            return redirect()->route('login.auth')->with('error', 'Bạn cần đăng nhập để truy cập');
        }

        $dictionary = Dictionary::findOrFail($id);

        if ($dictionary->user_id != $userId) {
            abort(403, 'Bạn không có quyền chỉnh sửa từ điển này');
        }

        $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'is_public' => 'nullable|boolean',
            'idCategories' => 'required|exists:categories,idCategories',
        ], [
            'name.required' => 'Vui lòng nhập tên từ điển',
            'idCategories.required' => 'Vui lòng chọn danh mục',
            'idCategories.exists' => 'Danh mục không hợp lệ',
        ]);

        $dictionary->update([
            'name' => $request->name,
            'description' => $request->description,
            'idCategories' => $request->idCategories,
            'is_public' => $request->has('is_public'),
        ]);

        return redirect()->route('author.dictionaries')
                         ->with('success', 'Cập nhật từ điển thành công');
    }
    //xóa từ điển
    public function destroy($id)
    {
        // Tìm từ điển
        $dictionary = Dictionary::findOrFail($id);

        // Xóa tất cả các thuật ngữ liên quan đến từ điển này
        Term::where('dictionary_id', $id)->delete();

        // Xóa từ điển
        $dictionary->delete();

        return redirect()->route('author.dictionaries')
                        ->with('success', 'Xóa từ điển thành công');
    }
}