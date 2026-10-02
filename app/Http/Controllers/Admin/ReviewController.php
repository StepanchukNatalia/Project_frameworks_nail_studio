<?php
namespace App\Http\Controllers\Admin;
use App\Http\Controllers\Controller; use App\Models\Review; use App\Services\FilterService; use Illuminate\Http\Request;
class ReviewController extends Controller {
 public function index(Request $r,FilterService $filters){return response()->json($filters->apply(Review::query(),$r->all(),['comment'])->latest()->paginate($r->integer('per_page',10))->withQueryString());}
 public function store(Request $r){return response()->json(Review::create($r->all()),201);}
 public function show(Review $review){return response()->json($review);}
 public function update(Request $r,Review $review){$review->update($r->all());return response()->json($review->fresh());}
 public function destroy(Review $review){$review->delete();return response()->noContent();}
}
