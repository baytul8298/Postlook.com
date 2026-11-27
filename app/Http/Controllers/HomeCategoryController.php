<?php
namespace App\Http\Controllers;
use App\Models\Category;
use App\Models\HomeCategory;
use App\Models\SubSubCategory;
use Illuminate\Http\Request;
class HomeCategoryController extends Controller
{
    public function index(){return response()->json(HomeCategory::withoutGlobalScopes()->with('category')->get());}
    public function create(){return response()->json(['categories'=>Category::withoutGlobalScopes()->get()]);}
    public function store(Request $r){$d=$r->validate(['category_id'=>['required','integer','exists:categories,id'],'subsubcategories'=>['nullable','string'],'status'=>['nullable','boolean']]);$m=HomeCategory::withoutGlobalScopes()->create($d);return $r->expectsJson()?response()->json($m,201):back()->with('success','Home category created.');}
    public function show($id){return response()->json(HomeCategory::withoutGlobalScopes()->with('category')->findOrFail($id));}
    public function edit($id){return $this->show($id);}
    public function update(Request $r,$id){$m=HomeCategory::withoutGlobalScopes()->findOrFail($id);$m->update($r->validate(['category_id'=>['required','integer','exists:categories,id'],'subsubcategories'=>['nullable','string'],'status'=>['nullable','boolean']]));return $r->expectsJson()?response()->json($m):back()->with('success','Home category updated.');}
    public function destroy($id){HomeCategory::withoutGlobalScopes()->findOrFail($id)->delete();return request()->expectsJson()?response()->json([],204):back()->with('success','Home category deleted.');}
    public function update_status(Request $r){$m=HomeCategory::withoutGlobalScopes()->findOrFail($r->integer('id'));$m->update(['status'=>$r->boolean('status')]);return response()->json(['success'=>true]);}
    public function getSubSubCategories(Request $r){return response()->json(SubSubCategory::whereHas('subCategory',fn($q)=>$q->where('category_id',$r->integer('category_id')))->get());}
}
