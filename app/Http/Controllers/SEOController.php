<?php
namespace App\Http\Controllers;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
class SEOController extends Controller
{
    public function index(){return response()->json(DB::table('seo_settings')->first());}
    public function create(){return $this->index();}
    public function store(Request $r){$d=$r->validate(['keyword'=>['required','string','max:255'],'author'=>['required','string','max:255'],'revisit'=>['required','integer','min:0'],'sitemap_link'=>['required','string','max:255'],'description'=>['required','string']]);$id=DB::table('seo_settings')->insertGetId($d);return response()->json(DB::table('seo_settings')->find($id),201);}
    public function show($id){return response()->json(DB::table('seo_settings')->where('id',$id)->firstOrFail());}
    public function edit($id){return $this->show($id);}
    public function update(Request $r,$id){$d=$r->validate(['keyword'=>['required','string','max:255'],'author'=>['required','string','max:255'],'revisit'=>['required','integer','min:0'],'sitemap_link'=>['required','string','max:255'],'description'=>['required','string']]);DB::table('seo_settings')->where('id',$id)->update($d+['updated_at'=>now()]);return response()->json(DB::table('seo_settings')->find($id));}
    public function destroy($id){DB::table('seo_settings')->where('id',$id)->delete();return response()->json([],204);}
}
