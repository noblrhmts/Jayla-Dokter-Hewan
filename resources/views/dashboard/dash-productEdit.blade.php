@extends('layouts.dashboard')
@section('title', 'Produk')
@section('dash-body')
            <div class="content-page">
                <div class="content">

                    <div class="container-fluid">

                        <div class="row">
                            <div class="col-12">
                                    <h4 class="page-title mt-4">Produk</h4>
                                </div>
                            </div>
                        </div>
                        <link href="{{url('assets/dashboard/libs/datatables.net-bs4/css/dataTables.bootstrap4.min.css')}}" rel="stylesheet" type="text/css" />
                        <link href="{{url('assets/dashboard/libs/datatables.net-responsive-bs4/css/responsive.bootstrap4.min.css')}}" rel="stylesheet" type="text/css" />
                        <link href="{{url('assets/dashboard/libs/datatables.net-buttons-bs4/css/buttons.bootstrap4.min.css')}}" rel="stylesheet" type="text/css" />
                        <link href="{{url('assets/dashboard/libs/datatables.net-select-bs4/css/select.bootstrap4.min.css')}}" rel="stylesheet" type="text/css" />
                        <script src="{{url('assets/dashboard/libs/pdfmake/build/pdfmake.min.js')}}"></script>
                        <script src="{{url('assets/dashboard/libs/pdfmake/build/vfs_fonts.js')}}"></script>
                        <script src="https://code.jquery.com/jquery-3.5.1.slim.min.js" integrity="sha256-4+XzXVhsDmqanXGHaHvgh1gMQKX40OUvDEBTu8JcmNs=" crossorigin="anonymous"></script>

                        <div class="card-body">
                        <div class="form-group">

                            <form role="form" action="{{ route('products.update', $productId->id) }}" method="POST" enctype="multipart/form-data" id="formEditProduct" autocomplete="on" >
                                @method('PUT')
                                @csrf
                                <div class="column">
                                    <div class="col-md-12 col-12 justify-content-center">
                                        <h4>Edit Produk</h4>
                                            <div class="col-md-12 d-flex my-3">
                                                <div id="nome" class="col-md-4">
                                                    <label>Nama Produk</label>
                                                    <input type="text" required class="form-control" name="product_name" placeholder="Masukkan nama produk" value="{{isset($productId->product_name) ? $productId->product_name : '' }}">
                                                </div>
                                                <div id="chip" class="col-md-3">
                                                    <label>Harga</label>
                                                    <input type="number" required class="form-control" name="produto_valor" placeholder="Masukkan harga produk" min="0.00" max="100000.00" step="0.05" value="{{isset($productId->produto_valor) ? $productId->produto_valor : '' }}">
                                                </div>
                                                <div id="quantidade" class="col-md-4">
                                                    <label>Masukkan Jumlah Stok</label>
                                                    <input required type="number" class="form-control" name="product_quantity" step="1" min="0" max="10000" placeholder="Masukkan jumlah produk" value="{{isset($productId->product_quantity) ? $productId->product_quantity : '' }}">
                                                </div>
                                            </div>
                                            <div class="col-md-12 d-flex my-3">
                                                <div id="tipo" class="col-md-4">
                                                    <label>Deskripsi Produk</label>
                                                    <textarea type="text" style="height:100px;" class="form-control" name="product_description" placeholder="Masukkan deskripsi produk">{{isset($productId->product_description) ? $productId->product_description : '' }}</textarea>
                                                </div>
                                            </div>

                                        <div class="d-flex justify-content-start">
                                            <button type="submit" class="btn btn-success my-1 mr-2" name="addProduto" value="adicionarProduto">Simpan</button>
                                            <a class="btn btn-danger my-1" id="cancelEdit" name="cancelEdit" value="cancelEdit" style="color:white;" href="{{ route('products.index')}}">Batal</a>
                                        </div>
                                    </div>
                            </form>

                            </div>

                                        <table id="datatable-buttons" class="table table-striped dt-responsive nowrap w-100">
                                            <thead>
                                                <tr>
                                                    <th>id</th>
                                                    <th>Nama</th>
                                                    <th>Harga</th>
                                                    <th>Deskripsi</th>
                                                    <th>Jumlah Stok</th>
                                                    <th>Aksi</th>
                                                </tr>
                                            </thead>

                                            <tbody>
                                                <tr>
                                                    <td>{{$productId->id}}</td>
                                                    <td>{{$productId->product_name}}</td>
                                                    <td>Rp {{number_format($productId->produto_valor, 0, ',', '.')}}</td>
                                                    <td>{{$productId->product_description}}</td>
                                                    <td>{{$productId->product_quantity}}</td>
                                                    
                                                    <td class="d-flex justify-content-end">
                                                    <a href="{{ route('products.edit', $productId->id) }}" class="btn btn-warning mx-1" ><i class="fas fa-pencil-alt"></i></a>

                                                        <form action="{{ route('products.destroy', $productId->id)}}" method="POST" onsubmit="return confirm('Apakah Anda yakin ingin menghapus produk ini?');">
                                                            @csrf
                                                            @method('DELETE')
                                                            <button type="submit" class="btn btn-danger"><i class="fas fa-trash"></i></button>
                                                        </form>
                                                    </td>
                                                </tr>
                                            </tbody>
                                        </table>

                                    </div> </div></div> <footer class="footer">
                    <div class="container-fluid">
                        <div class="row">
                            <div class="col-md-6">
                                <div class="text-md-right justify-content-end d-none d-sm-block">
                                    <script>document.write(new Date().getFullYear())</script> - Dikembangkan oleh <strong><a href="https://porfiriodev.vercel.app/" target="_blank">Porfírio</a></strong>
                                </div>
                            </div>
                        </div>
                    </div>
                </footer>
                </div>

            <script>
                $("#novoProduct").click(function(e){
                    e.preventDefault();
                    if($('#formEditProduct').is(':visible')){
                        $('#formEditProduct').hide(100);
                    }
                    $("#formnovoProduct").show(200);
                    $("#novoProduct").hide(100);
                });

                $("#cancelNew").click(function(e){
                        e.preventDefault();
                        $("#formnovoProduct").hide(200);
                        $("#novoProduct").show(100);
                });

                $("#deleteProduto").click(function(e){
                        e.preventDefault();
                        $("#formEditProduct").hide();
                        $("#formnovoProduct").hide();
                });
            </script>

@endsection
