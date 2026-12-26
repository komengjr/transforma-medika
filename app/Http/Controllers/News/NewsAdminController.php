<?php

namespace App\Http\Controllers\News;

use App\Http\Controllers\Controller;
use App\Models\Movie;
use App\Models\NewsCat;
use App\Models\NewsData;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Redirect;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Str;

class NewsAdminController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }
    public function url_akses($akses, $id)
    {
        $data = DB::table('z_menu_user')
            ->join('z_menu_sub', 'z_menu_sub.menu_sub_code', '=', 'z_menu_user.menu_sub_code')
            ->join('z_menu', 'z_menu.menu_code', '=', 'z_menu_sub.menu_code')
            ->where('z_menu.menu_super_code', $id)
            ->where('z_menu_user.menu_sub_code', $akses)
            ->where('z_menu_user.access_code', Auth::user()->access_code)->first();
        if ($data) {
            return true;
        } else {
            return false;
        }
    }
    public function url_akses_sub($akses, $id)
    {
        $data = DB::table('z_menu_user_sub')
            ->join('z_menu_sub_main', 'z_menu_sub_main.menu_main_sub_code', '=', 'z_menu_user_sub.menu_main_sub_code')
            ->join('z_menu_sub', 'z_menu_sub.menu_sub_code', '=', 'z_menu_sub_main.menu_sub_code')
            ->join('z_menu', 'z_menu.menu_code', '=', 'z_menu_sub.menu_code')
            ->where('z_menu.menu_super_code', $id)
            ->where('z_menu_user_sub.menu_main_sub_code', $akses)
            ->where('z_menu_user_sub.access_code', Auth::user()->access_code)->first();
        if ($data) {
            return true;
        } else {
            return false;
        }
    }
    public function menu_news_add($akses, $id)
    {
        if ($this->url_akses($akses, $id) == true) {
            $cat = NewsCat::latest()->get();
            return view('app-news.add-news.add-news', ['akses' => $akses, 'code' => $id, 'cat' => $cat]);
        } else {
            return Redirect::to('dashboard/home');
        }
    }
    public function menu_news_save(Request $request)
    {
        NewsData::insert([
            'news_data_code' => str::uuid(),
            'news_categori_code' => $request->kategori,
            'news_data_title' => $request->title,
            'news_data_slug' => $request->slug,
            'news_data_content' => $request->content,
            'news_data_thumbnail' => $request->thumb,
            'news_data_author' => $request->author,
            'news_data_published_at' => $request->publish,
            'created_at' => now()
        ]);
        return redirect()->back()->withSuccess('Great! Berhasil Menambahkan Data');
    }
    // DATA BLOG
    public function menu_news_data_blog($akses, $id)
    {
        if ($this->url_akses($akses, $id) == true) {
            $cat = NewsCat::latest()->get();

            $totalBlogs    = Schema::hasTable('blogs') ? DB::table('blogs')->count() : 0;
            $totalViews    = (Schema::hasTable('blogs') && Schema::hasColumn('blogs', 'views'))
                ? (int) DB::table('blogs')->sum('views')
                : 0;
            $totalComments = Schema::hasTable('comments') ? DB::table('comments')->count() : 0;
            $pendingCom    = (Schema::hasTable('comments') && Schema::hasColumn('comments', 'status'))
                ? DB::table('comments')->where('status', 'pending')->count()
                : 0;

            return view('app-news.data-blog', [
                'akses'         => $akses,
                'code'          => $id,
                'cat'           => $cat,
                'totalBlogs'    => $totalBlogs,
                'totalViews'    => $totalViews,
                'totalComments' => $totalComments,
                'pendingCom'    => $pendingCom,
            ]);
        }

        return Redirect::to('dashboard/home');
    }

    public function find_news_data_blog(Request $request, $akses, $id)
    {
        if ($this->url_akses($akses, $id) != true) {
            return response()->json(['success' => false, 'message' => 'Akses ditolak.'], 403);
        }

        $keyword = trim((string) $request->input('keyword', ''));
        $catId   = trim((string) $request->input('category_id', ''));
        $sortBy  = $request->input('sort_by', 'latest');

        $hasCatCol = Schema::hasTable('blogs') && Schema::hasColumn('blogs', 'category_id');

        $query = DB::table('blogs as b');

        if ($hasCatCol && Schema::hasTable('news_cats')) {
            $query->leftJoin('news_cats as nc', 'b.category_id', '=', 'nc.id');
        }

        $selects = [
            'b.id',
            'b.title',
            'b.slug',
            'b.content',
            'b.thumbnail',
            'b.views',
            'b.created_at',
            'b.updated_at',
        ];

        if ($hasCatCol && Schema::hasTable('news_cats')) {
            $selects[] = 'b.category_id';
            $selects[] = 'nc.name as category_name';
        } else {
            $selects[] = DB::raw('NULL as category_id');
            $selects[] = DB::raw('NULL as category_name');
        }

        if (Schema::hasTable('comments')) {
            $selects[] = DB::raw('(SELECT COUNT(*) FROM comments c WHERE c.blog_id = b.id) as comments_count');
            $selects[] = DB::raw("(SELECT COUNT(*) FROM comments c WHERE c.blog_id = b.id AND c.status = 'pending') as pending_comments_count");
        } else {
            $selects[] = DB::raw('0 as comments_count');
            $selects[] = DB::raw('0 as pending_comments_count');
        }

        $query->select($selects);

        if ($keyword !== '') {
            $query->where(function ($q) use ($keyword) {
                $q->where('b.title', 'like', "%{$keyword}%")
                    ->orWhere('b.slug', 'like', "%{$keyword}%")
                    ->orWhere('b.content', 'like', "%{$keyword}%");
            });
        }

        if ($catId !== '' && $hasCatCol) {
            $query->where('b.category_id', (int) $catId);
        }

        if ($sortBy === 'views') {
            $query->orderByDesc('b.views')->orderByDesc('b.id');
        } elseif ($sortBy === 'comments') {
            $query->orderByDesc('comments_count')->orderByDesc('b.id');
        } else {
            $query->orderByDesc('b.created_at')->orderByDesc('b.id');
        }

        $blogs = $query->limit(300)->get();

        $hasMediaRoute = Route::has('menu_news_blog_media');

        foreach ($blogs as $b) {
            $raw = trim((string) ($b->thumbnail ?? ''));
            $b->thumbnail_url = null;
            $b->thumbnail_exists = false;

            if ($raw === '') {
                continue;
            }

            if (preg_match('/^https?:\/\//i', $raw)) {
                $b->thumbnail_url = $raw;
                $b->thumbnail_exists = true;
                continue;
            }

            $clean = ltrim(str_replace('\\', '/', $raw), '/');
            if (strpos($clean, 'public/') === 0) {
                $clean = substr($clean, 7);
            }

            $filename = basename($clean);
            $storageCandidates = [
                storage_path('app/blogs/' . $filename),
                storage_path('app/' . $clean),
                storage_path('app/public/blogs/' . $filename),
                storage_path('app/public/' . $clean),
            ];

            $foundInStorage = false;
            foreach ($storageCandidates as $candidate) {
                if (is_file($candidate)) {
                    $foundInStorage = true;
                    break;
                }
            }

            if ($foundInStorage) {
                $b->thumbnail_exists = true;
                $b->thumbnail_url = $hasMediaRoute
                    ? route('menu_news_blog_media', ['filename' => $filename])
                    : url('media/blogs/' . $filename);
            } elseif (is_file(public_path($clean))) {
                $b->thumbnail_exists = true;
                $b->thumbnail_url = asset($clean);
            } elseif (strpos($clean, 'storage/') !== 0 && is_file(public_path('storage/' . $clean))) {
                $b->thumbnail_exists = true;
                $b->thumbnail_url = asset('storage/' . $clean);
            } else {
                // Tetap sediakan URL route media agar bisa dicek di Network tab jika path berbeda
                $b->thumbnail_url = $hasMediaRoute
                    ? route('menu_news_blog_media', ['filename' => $filename])
                    : url('media/blogs/' . $filename);
            }
        }

        return view('app-news.partials.data-blog-table', [
            'akses' => $akses,
            'code'  => $id,
            'blogs' => $blogs,
        ]);
    }

    public function detail_news_data_blog(Request $request, $akses, $id)
    {
        if ($this->url_akses($akses, $id) != true) {
            return response()->json(['success' => false, 'message' => 'Akses ditolak.'], 403);
        }

        $blogId = (int) $request->input('blog_id');
        $blog   = DB::table('blogs')->where('id', $blogId)->first();

        if (!$blog) {
            return '<div class="p-4 text-center text-danger fw-semibold">Data blog tidak ditemukan.</div>';
        }

        $comments = Schema::hasTable('comments')
            ? DB::table('comments')->where('blog_id', $blogId)->orderByDesc('created_at')->get()
            : collect();

        return view('app-news.partials.data-blog-modal', [
            'akses'    => $akses,
            'code'     => $id,
            'blog'     => $blog,
            'comments' => $comments,
        ]);
    }
    public function menu_news_data_blog_add(Request $request, $akses, $id)
    {
        if ($this->url_akses($akses, $id) != true) {
            if ($request->ajax()) {
                return response()->json(['success' => false, 'message' => 'Akses ditolak.'], 403);
            }
            return Redirect::to('dashboard/home');
        }

        $cat = NewsCat::latest()->get();

        if ($request->ajax()) {
            return view('app-news.partials.data-blog-add-modal', [
                'akses' => $akses,
                'code'  => $id,
                'cat'   => $cat,
            ]);
        }

        return view('app-news.data-blog', [
            'akses'      => $akses,
            'code'       => $id,
            'cat'        => $cat,
            'openAddModal' => true,
        ]);
    }
    public function delete_news_data_blog(Request $request, $akses, $id)
    {
        if ($this->url_akses($akses, $id) != true) {
            return response()->json(['success' => false, 'message' => 'Akses ditolak.'], 403);
        }

        $blogId = (int) $request->input('blog_id');
        $deleted = DB::table('blogs')->where('id', $blogId)->delete();

        if (!$deleted) {
            return response()->json(['success' => false, 'message' => 'Blog tidak ditemukan.'], 404);
        }

        return response()->json(['success' => true, 'message' => 'Blog berhasil dihapus.']);
    }

    public function update_comment_status(Request $request, $akses, $id)
    {
        if ($this->url_akses($akses, $id) != true) {
            return response()->json(['success' => false, 'message' => 'Akses ditolak.'], 403);
        }

        $commentId = (int) $request->input('comment_id');
        $status    = $request->input('status');

        if (!in_array($status, ['pending', 'approved', 'spam'], true)) {
            return response()->json(['success' => false, 'message' => 'Status komentar tidak valid.'], 422);
        }

        DB::table('comments')->where('id', $commentId)->update([
            'status'     => $status,
            'updated_at' => now(),
        ]);

        return response()->json(['success' => true, 'message' => 'Status komentar diperbarui.']);
    }
    public function store_news_data_blog(Request $request, $akses, $id)
    {
        if ($this->url_akses($akses, $id) != true) {
            return response()->json(['success' => false, 'message' => 'Akses ditolak.'], 403);
        }

        $rules = [
            'title'     => 'required|string|max:255',
            'slug'      => 'nullable|string|max:255',
            'content'   => 'required|string',
            'thumbnail' => 'nullable|image|mimes:jpeg,png,jpg,webp|max:2048',
        ];

        if (Schema::hasTable('news_cats')) {
            $rules['category_id'] = 'nullable|integer|exists:news_cats,id';
        } else {
            $rules['category_id'] = 'nullable|integer';
        }

        $validator = Validator::make($request->all(), $rules);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => $validator->errors()->first(),
                'errors'  => $validator->errors(),
            ], 422);
        }

        $baseSlug = Str::slug((string) ($request->input('slug') ?: $request->input('title')));
        if ($baseSlug === '') {
            $baseSlug = 'artikel-' . time();
        }

        $slug = $baseSlug;
        $counter = 1;
        while (DB::table('blogs')->where('slug', $slug)->exists()) {
            $slug = $baseSlug . '-' . $counter;
            $counter++;
        }

        $thumbnailPath = null;
        $filename = null;

        if ($request->hasFile('thumbnail')) {
            $file = $request->file('thumbnail');
            $ext = strtolower($file->getClientOriginalExtension() ?: 'jpg');
            $filename = time() . '_' . Str::random(10) . '.' . $ext;
            $targetDir = storage_path('app/blogs');

            if (!is_dir($targetDir)) {
                mkdir($targetDir, 0755, true);
            }

            $file->move($targetDir, $filename);
            $thumbnailPath = 'blogs/' . $filename;
        }

        $payload = [
            'title'      => trim((string) $request->input('title')),
            'slug'       => $slug,
            'content'    => (string) $request->input('content'),
            'thumbnail'  => $thumbnailPath,
            'views'      => 0,
            'created_at' => now(),
            'updated_at' => now(),
        ];

        if (Schema::hasColumn('blogs', 'category_id') && $request->filled('category_id')) {
            $payload['category_id'] = (int)$request->input('category_id');
        }

        $blogId = DB::table('blogs')->insertGetId($payload);

        $mediaUrl = null;
        if ($filename) {
            $mediaUrl = Route::has('menu_news_blog_media')
                ? route('menu_news_blog_media', ['filename' => $filename])
                : url('media/blogs/' . $filename);
        }

        return response()->json([
            'success' => true,
            'message' => 'Artikel berhasil dipublikasikan!',
            'id'      => $blogId,
            'slug'    => $slug,
            'url'     => $mediaUrl,
        ]);
    }
}
