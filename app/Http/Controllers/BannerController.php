<?php
namespace App\Http\Controllers;
use App\Models\Banner;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
class BannerController extends Controller
{
    public function index(){ return response()->json(Banner::withoutGlobalScopes()->orderBy('position')->get()); }
    public function create(?int $position=null){ return response()->json(['position'=>$position??1]); }
    public function store(Request $request){ $data=$request->validate(['url'=>['nullable','url','max:1000'],'position'=>['required','integer','min:1'],'published'=>['nullable','boolean'],'photo'=>['nullable','image','max:5120']]); if($request->hasFile('photo')) $data['photo']=$request->file('photo')->store('uploads/banners','public'); $banner=Banner::withoutGlobalScopes()->create($data); return $request->expectsJson()?response()->json($banner,201):back()->with('success','Banner created.'); }
    public function show($id){ return response()->json(Banner::withoutGlobalScopes()->findOrFail($id)); }
    public function edit($id){ return $this->show($id); }
    public function update(Request $request,$id){ $banner=Banner::withoutGlobalScopes()->findOrFail($id); $data=$request->validate(['url'=>['nullable','url','max:1000'],'position'=>['required','integer','min:1'],'published'=>['nullable','boolean'],'photo'=>['nullable','image','max:5120']]); if($request->hasFile('photo')){if($banner->photo) Storage::disk('public')->delete($banner->photo); $data['photo']=$request->file('photo')->store('uploads/banners','public');} $banner->update($data); return $request->expectsJson()?response()->json($banner):back()->with('success','Banner updated.'); }
    public function destroy($id){$banner=Banner::withoutGlobalScopes()->findOrFail($id); if($banner->photo) Storage::disk('public')->delete($banner->photo); $banner->delete(); return request()->expectsJson()?response()->json([],204):back()->with('success','Banner deleted.');}
    public function update_status(Request $request){$banner=Banner::withoutGlobalScopes()->findOrFail($request->integer('id')); $banner->update(['published'=>$request->boolean('status')]); return response()->json(['success'=>true]);}
}
