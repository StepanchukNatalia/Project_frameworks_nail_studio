<?php
namespace App\Services; use Illuminate\Database\Eloquent\Builder;
class FilterService { public function apply(Builder $q,array $f,array $searchable=[]): Builder { if(!empty($f['search'])&&$searchable){$t=$f['search'];$q->where(function($x)use($searchable,$t){foreach($searchable as $i=>$k)$i?$x->orWhere($k,'like',"%$t%"): $x->where($k,'like',"%$t%");});} foreach($f as $k=>$v)if($v!==null&&$v!==''&&$k!=='search'&&in_array($k,$q->getModel()->getFillable(),true))$q->where($k,$v); return $q;} }
