<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Validator;

class ProductController extends Controller
{
    public function index(Request $request)
    {
        if($request->get('search')!=null){
            $products=Product::where('name','like','%'.$request->get('search').'%')->orderby('id','desc')->paginate(2);
        }else{

            $products=Product::orderBy('id','desc')->paginate(2);
        }
        // $products=Product::orderBy('id','desc')->get();
        return view('product',[
            'product'=>$products
        ]);
    }
    public function store(Request $request)
    {
        $validation=Validator::make($request->all(),[
            'name'=>'required|max:255',
            'price'=>'required|numeric',
            'qty'=>'required|numeric',
        ]);
        if($validation->passes()){
            $product=new Product();
            $product->name=$request->name;
            $product->price=$request->price;
            $product->qty=$request->qty;
            $product->desc=$request->desc;
            if($request->file('image')!=null){
                $file=$request->file('image');
                $ext=$file->getClientOriginalExtension();
                $filename=rand(0,9999999999).'.'.$ext;
                $file->move(public_path('uploads'),$filename);
                $product->image=$filename;
            }
            session()->flash("success",'Product created successfully');
            $product->save();
            return response()->json([
                'status'=>200,
                'message'=>'Product created successfully'
            ]);
        }else{
            return response()->json([
                'status'=>400,
                'message'=>'Please config error',
                'errors'=>$validation->errors()
            ]);
        }
    }
    public function create()
    {
        return view('create');
    }
    public function edit(string $id)
    {
        $product=Product::find($id);
        // return $product;
        // dd($product);
        return view('edit',[
            'product'=>$product
        ]);
    }
    public function update(Request $request,string $id)
    {
        $product=Product::find($id);
        // dd($product);
        $validation=Validator::make($request->all(),[
            'name'=>'required',
       
        ]);
        if($validation->passes()){
            $product->name=$request->name;
            $product->price=$request->price;
            $product->qty=$request->qty;
            $product->desc=$request->desc;
            if($request->hasFile('image')){
                $file=$request->image;
                $ext=$file->getClientOriginalExtension();
                $filename=rand(0,99999999).'.'.$ext;
                $file->move(public_path('uploads'),$filename);
                if($request->old_image!=null){
                    $old_image=public_path('uploads/'.$request->old_image);
                    if(File::exists($old_image)){
                        File::delete($old_image);
                    }
                }
                }else{
                    $image=$request->old_image;   
                }
                $product->image=$image;
                $product->save();
                return redirect()->route('product.index')->with('success','Product updated successfully');
        }else{
            return redirect()->back()->withErrors($validation)->withInput();
        }
    }
    public function delete(string $id)
    {
     $product=Product::find($id);
     if($product->image!=null){
        $image=public_path("uploads/".$product->image);
        if(File::exists($image)){
            File::delete($image);
        }
     }
     $product->delete();
     return redirect()->back()->with('success','Product deleted successfully');
    }
  public function deleteSelected(Request $request)
{
    $ids = explode(",", $request->id);
    foreach($ids as $id){
        $p = Product::find($id);
        if($p){
            if($p->image != null){
                $image = public_path("uploads/".$p->image);
                if(File::exists($image)){
                    File::delete($image);
                }
            }
            $p->delete();
        }
    }
    
    // ត្រូវប្តូរពី redirect មកជា JSON វិញដើម្បីឱ្យ AJAX ទទួលបាន status 200
    return response()->json([
        'status' => 200,
        'message' => 'Selected products deleted successfully'
    ]);
}
}
