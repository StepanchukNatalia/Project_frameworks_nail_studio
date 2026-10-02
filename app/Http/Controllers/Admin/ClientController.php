<?php
namespace App\Http\Controllers\Admin;
use App\Http\Controllers\Controller; use App\Models\Client; use App\Services\FilterService; use Illuminate\Http\Request;
class ClientController extends Controller {
 public function index(Request $r,FilterService $filters){return response()->json($filters->apply(Client::query(),$r->all(),['phone'])->latest()->paginate($r->integer('per_page',10))->withQueryString());}
 public function store(Request $r){return response()->json(Client::create($r->all()),201);}
 public function show(Client $client){return response()->json($client);}
 public function update(Request $r,Client $client){$client->update($r->all());return response()->json($client->fresh());}
 public function destroy(Client $client){$client->delete();return response()->noContent();}
}
