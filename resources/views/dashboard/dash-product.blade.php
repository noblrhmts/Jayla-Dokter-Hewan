@extends('layouts.dashboard')
@section('title', 'Data Produk')
@section('dash-body')
            <div class="content-page">
                <div class="content">

                    <div class="container-fluid">

                        <div class="row">
                            <div class="col-12">
                                    <h4 class="page-title mt-4">Data Produk</h4>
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

                        @foreach($json as $data)
                            <div class="alert alert-warning alert-dismissible show alert-estoque" role="alert">
                            <button type="button" class="close alert-close" data-dismiss="alert" aria-label="Close">
                                <span aria-hidden="true">&times;</span>
                            </button>
                            <strong>Peringatan!</strong> Stok produk {{$data['nome']}} sedang menipis! Tersisa {{$data['quantidade']}} item.
                            </div>
                        @endforeach

                       @if($errors->has('message1'))
                            <div class="alert alert-danger alert-dismissible show alert-estoque" role="alert">
                            <button type="button" class="close alert-close" data-dismiss="alert" aria-label="Close">
                                <span aria-hidden="true">&times;</span>
                            </button>
                            <strong>Peringatan! {{$errors->first('message1')}} </strong>
                            </div>
                        @endif

                            <div class="form-group">
                                <form role="form" action="{{ route('products.store') }}" method="POST" enctype="multipart/form-data" id="formnovoProduct" autocomplete="on" style="display: none;">
                                @csrf
                                <div class="column">
                                    <div class="col-md-12 col-12 justify-content-center">
                                        <h4>Produk Baru</h4>
                                            <div class="col-md-12 d-flex my-3">
                                                <div id="nome" class="col-md-4">
                                                    <label>Nama Produk</label>
                                                    <input type="text" required class="form-control" name="product_name" placeholder="Masukkan nama produk" value="">
                                                </div>
                                                <div id="chip" class="col-md-3">
                                                    <label>Harga</label>
                                                    <input type="number" required class="form-control" name="product_value" placeholder="Masukkan harga produk" min="0.00" max="100000.00" step="0.05" value="">
                                                </div>
                                                <div id="quantidade" class="col-md-3">
                                                    <label>Masukkan Jumlah Stok</label>
                                                    <input required type="number" class="form-control" name="product_quantity" step="1" min="0" max="10000" placeholder="Masukkan jumlah produk" value="">
                                                </div>
                                            </div>
                                            <div class="col-md-12 d-flex my-3">
                                                <div id="tipo" class="col-md-4">
                                                    <label>Deskripsi Produk</label>
                                                    <textarea type="text" class="form-control" style="height:100px;" name="product_description" placeholder="Masukkan deskripsi produk"></textarea>
                                                </div>
                                            </div>

                                        <div class="d-flex justify-content-start">
                                            <button type="submit" class="btn btn-success my-1 mr-2" name="addProduto" value="adicionarProduto">Tambah</button>
                                            <button type="button" class="btn btn-danger my-1" id="cancelNew" name="cancelNew" value="cancelNew">Batal</button>
                                        </div>
                                    </div>
                            </form>
                            </div>

                            <div class="">
                                <button type="button" id="novoProduct" class="btn btn-success my-1">Baru</button>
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
                                            @foreach ($products as $product)
                                                <tr>
                                                    <td>{{$product->id}}</td>
                                                    <td>{{$product->product_name}}</td>
                                                    <td>Rp {{number_format($product->produto_valor, 0, ',', '.')}}</td>
                                                    <td>{{$product->product_description}}</td>

                                                    @if($product->product_quantity <=3)
                                                        <td class='bg-info'>{{$product->product_quantity}}</td>
                                                    @else
                                                        <td>{{$product->product_quantity}}</td>
                                                    @endif

                                                    <td class="d-flex justify-content-end">
                                                    <a href="{{ route('products.edit', $product->id) }}" class="btn btn-warning mx-1" ><i class="fas fa-pencil-alt"></i></a>

                                                        <form action="{{ route('products.destroy', $product->id)}}" method="POST"
                                                             onsubmit="return confirm('Apakah Anda yakin ingin menghapus produk ini?');">
                                                            @csrf
                                                            @method('DELETE')
                                                            <button type="submit" class="btn btn-danger"><i class="fas fa-trash"></i></button>
                                                        </form>
                                                    </td>
                                                </tr>
                                            @endforeach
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
                x =$('#alert-estoque');
                $(document).ready(function() {
                    console.log(x)
                    setTimeout(()=>{ $('.alert-estoque').fadeOut('slow')}, 3000)
                });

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

            <script src="{{url('assets/dashboard/libs/sweetalert2/sweetalert2.min.js')}}"></script>

            <script src="{{url('assets/dashboard/js/pages/sweet-alerts.init.js')}}"></script>
@endsection
