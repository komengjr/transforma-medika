
<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\News\NewsAdminController;

Route::prefix('{akses}/{id}')->group(function (): void {
    Route::get('menu_news/add', [NewsAdminController::class, 'menu_news_add'])->name('menu_news_add');
    Route::get('menu_news/data-blog', [NewsAdminController::class, 'menu_news_data_blog'])->name('menu_news_data_blog');
    Route::get('menu_news/data-blog/add', [NewsAdminController::class, 'menu_news_data_blog_add'])->name('menu_news_data_blog_add');
    Route::post('menu_news/data-blog/store', [NewsAdminController::class, 'store_news_data_blog'])->name('menu_news_data_blog_store');
    Route::post('menu_news/data-blog/find', [NewsAdminController::class, 'find_news_data_blog'])->name('menu_news_data_blog_find');
    Route::post('menu_news/data-blog/detail', [NewsAdminController::class, 'detail_news_data_blog'])->name('menu_news_data_blog_detail');
    Route::post('menu_news/data-blog/delete', [NewsAdminController::class, 'delete_news_data_blog'])->name('menu_news_data_blog_delete');
    Route::post('menu_news/comments/status', [NewsAdminController::class, 'update_comment_status'])->name('menu_news_comments_status');
});
Route::get('media/blogs/{filename}', function ($filename) {
    $safeName = basename(str_replace('\\', '/', (string) $filename));

    if (!preg_match('/^[A-Za-z0-9._-]+$/', $safeName)) {
        abort(404);
    }

    $candidates = [
        storage_path('app/blogs/' . $safeName),
        storage_path('app/public/blogs/' . $safeName),
        public_path('blogs/' . $safeName),
    ];

    $foundPath = null;
    foreach ($candidates as $candidate) {
        if (is_file($candidate)) {
            $foundPath = $candidate;
            break;
        }
    }

    if (!$foundPath) {
        abort(404);
    }

    $ext = strtolower(pathinfo($foundPath, PATHINFO_EXTENSION));
    $mimeMap = [
        'jpg'  => 'image/jpeg',
        'jpeg' => 'image/jpeg',
        'png'  => 'image/png',
        'webp' => 'image/webp',
        'gif'  => 'image/gif',
    ];
    $mime = $mimeMap[$ext] ?? (@mime_content_type($foundPath) ?: 'image/jpeg');

    while (ob_get_level() > 0) {
        ob_end_clean();
    }

    return response()->file($foundPath, [
        'Content-Type'           => $mime,
        'X-Content-Type-Options' => 'nosniff',
        'Cache-Control'          => 'public, max-age=86400',
    ]);
})->where('filename', '[A-Za-z0-9._-]+')->name('menu_news_blog_media');
