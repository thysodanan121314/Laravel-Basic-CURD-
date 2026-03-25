@extends('components.master')
@section('contents')
    <h1>Product List</h1>
    <div class="col-md-12 grid-margin">
        <div class="card">
            <div class="card-body">
              @include('message.message')
                <div class="d-flex justify-content-between">
                    <h4 class="card-title mb-0">Invoice</h4>
                    <form>
                        <input type="search" name="search" class="form-control" style="width:300px" placeholder="Search product here">
                    </form>
                    <a href="/product/create" class="btn btn-danger"><small>Add Product</small></a>
                </div>
                <div class="table-responsive">
                    <table class="table table-striped table-hover">
                        <thead>
                            <tr>
                                <th>ID</th>
                                <th>Image</th>
                                <th>Name</th>
                                <th>Price</th>
                                <th>Qty</th>
                                <th>Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($product as $p)
                                <tr>
                                    <td>
                                        <input onchange="handleSelected()"  type="checkbox" value="{{ ($p->id) }}">
                                        {{ $p->id }}</td>
                                    <td><img src="{{ asset('uploads/'.$p->image) }}" width="100" height="100"></td>
                                    <td>{{ $p->name }}</td>
                                    <td>{{ $p->price }}</td>
                                    <td>{{ $p->qty }}</td>
                                    <td>
                                        <a href="{{ route('product.edit',$p->id) }}" class=" btn btn-danger">Edit</a>
                                        <a onclick='return confirm("Are u sure that u want to delete this row")' href="{{ route('product.delete', $p->id) }}" class=" btn btn-primary">delete</a>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                    <div class="d-flex justify-content-between align-items-center">

                        <div class="mt-3">
                            {{ $product->links() }}
                        </div>
                        <button onclick="deleteWithSelected()" id="btn-delete-selected" class="btn btn-success d-none">Delete Selected</button>
                        <a href="{{ route('product.index') }}" class="btn btn-danger">Refresh</a>
                    </div>
                </div>
            </div>
        </div>
    @endsection
    @section('scripts')
        <script>
            const handleSelected=()=>{
                let selected=[];
                $('input[type=checkbox]:checked').each(function(){
                    selected.push($(this).val());
                });
                if(selected.length>0){
                    let productId=selected.join(',');

                    $("#btn-delete-selected").removeClass('d-none');
                
                    $("#btn-delete-selected").attr("product-id",productId)
                }else{
                    $("#btn-delete-selected").addClass('d-none');
                    $("#btn-delete-selected").removeAttr("product-id","")
                }
            }
            const deleteWithSelected=()=>{

                if(confirm("Are u sure that u want to delete this row")){
                    let productId=$("#btn-delete-selected").attr("product-id");
                    $.ajax({
                        type: "POST",
                        url: "{{ route('product.delete.selected') }}",
                        data: {id:productId},
                        dataType: "json",
                        success: function (response) {
                           if(response.status==200){
                          window.location.href="{{ route('product.index') }}"
                        }
                    }
                    });
                }
            }       
             </script>
    @endsection
