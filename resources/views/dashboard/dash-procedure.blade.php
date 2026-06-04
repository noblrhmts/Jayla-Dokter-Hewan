@extends('layouts.dashboard')
@section('title', 'Prosedur')
@section('dash-body')
            <div class="content-page">
                <div class="content">

                    <div class="container-fluid">

                        <div class="row">
                            <div class="col-12">
                                    <h4 class="page-title mt-4">Prosedur</h4>
                                </div>
                            </div>
                        </div>
                        <link href="{{url('assets/dashboard/libs/datatables.net-bs4/css/dataTables.bootstrap4.min.css')}}" rel="stylesheet" type="text/css" />
                        <link href="{{url('assets/dashboard/libs/datatables.net-responsive-bs4/css/responsive.bootstrap4.min.css')}}" rel="stylesheet" type="text/css" />
                        <link href="{{url('assets/dashboard/libs/datatables.net-buttons-bs4/css/buttons.bootstrap4.min.css')}}" rel="stylesheet" type="text/css" />
                        <link href="{{url('assets/dashboard/libs/datatables.net-select-bs4/css/select.bootstrap4.min.css')}}" rel="stylesheet" type="text/css" />
                        <script src="{{url('assets/dashboard/libs/pdfmake/build/pdfmake.min.js')}}"></script>
                        <script src="{{url('assets/dashboard/libs/pdfmake/build/vfs_fonts.js')}}"></script>
                        <script src="https://code.jquery.com/jquery-3.5.1.slim.min.js" integrity="sha256-4+XzXVhsDmqanXGHaHvgh1gMQKX40OUvDEBTu8JcmNs="
                        crossorigin="anonymous"></script>
                        <link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
                        <script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>

                        <div class="card-body">
                        @if(session()->get('error'))
                        <div class="alert alert-danger alert-dismissible show alert-estoque bg-danger" role="alert" id="alert-estoque">
                            <button type="button" class="close alert-close" data-dismiss="alert" aria-label="Close">
                                <span aria-hidden="true">&times;</span>
                            </button>
                            <strong class="text-light">Peringatan! {{session()->get('error')}}</strong>
                            </div>
                        @endif
                            <div class="form-group">
                                <form role="form" action="{{ route('procedures.store') }}" method="POST" enctype="multipart/form-data" id="formnovoProcedure" autocomplete="on" style="display: none;">
                                @csrf
                                <div class="column">
                                    <div class="col-md-12 col-12 justify-content-center">
                                        <h4>Prosedur Baru </h4>
                                            <div class="col-md-12 d-flex my-3">
                                                <div id="nome" class="col-md-4">
                                                    <label>Nama Prosedur</label>
                                                    <input type="text" required class="form-control" name="procedure_name" placeholder="Masukkan nama prosedur" value="">
                                                </div>
                                                <div id="chip" class="col-md-3">
                                                    <label>Biaya</label>
                                                    <input type="number" required class="form-control" name="procedure_value" placeholder="Masukkan biaya prosedur" min="0.00" max="100000.00" step="0.05" value="">
                                                </div>

                                            </div>
                                            <div class="col-md-12 mt-3 mb-2">
                                                <label for="procedure_description" class="ml-2">Deskripsi Prosedur</label>
                                                <div class="col-md-4" id="procedure_description">
                                                    <textarea type="text" class="form-control" name="procedure_description" placeholder="Masukkan deskripsi singkat prosedur" required></textarea>
                                                </div>
                                            </div>
                                            <div class="col-md-12 d-flex mt-3 mb-2 " >
                                                    <div class="col-md-4 d-flex ">
                                                    <button id="plus" type="button" class="form-control mr-3">Tambah Produk</button>
                                                    <button id="minus" type="button" class="form-control">Hapus Produk</button>
                                                    </div>
                                            </div>
                                            <div class="row-md-12 d-flex" id="productsList-0">

                                            </div>

                                        <div class="d-flex justify-content-start">
                                            <button type="submit" class="btn btn-success my-1 mr-2" name="addProcedure" value="adicionarProcedure">Tambah</button>
                                            <button type="button" class="btn btn-danger my-1" id="cancelNew" name="cancelNew" value="cancelNew">Batal</button>

                                        </div>
                                    </div>
                            </form>

                            </div>

                            <div class="">
                                <button type="button" id="novoProcedure" class="btn btn-success my-1">Baru</button>
                            </div>

                                        <table id="datatable-buttons" class="table table-striped dt-responsive nowrap w-100">
                                            <thead>
                                                <tr>
                                                    <th>id</th>
                                                    <th>Nama</th>
                                                    <th>Biaya</th>
                                                    <th>Deskripsi</th>
                                                    <th>Aksi</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                            @foreach ($procedures as $procedure)
                                                <tr>
                                                    <td>{{$procedure->id}}</td>

                                                    <td>{{$procedure->procedure_name}}</td>

                                                    <td>R$ {{number_format($procedure->procedure_value,2)}}</td>

                                                    <td>{{$procedure->procedure_description}}</td>

                                                    <td class="d-flex justify-content-end">

                                                    <a href="{{ route('procedures.edit', $procedure->id) }}" class="btn btn-warning mx-1" ><i class="fas fa-pencil-alt"></i></a>

                                                        <form action="{{ route('procedures.destroy', $procedure->id)}}" method="POST"
                                                             onsubmit="return confirm('Apakah Anda yakin ingin menghapus prosedur ini?');">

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
                let total = 0;
                let plus = document.getElementById("plus");
                let minus = document.getElementById("minus");

                let jsonProdutos= @json($products);
                var arrayJson = JSON.parse(jsonProdutos);

                let row = document.getElementById('productsList-0')
                let cont = parseInt(row.getAttribute('id').replace(/^\D+/g, ''))
                let arrDisabled = []

                plus.addEventListener('click', ()=>{
                    total += 1;
                    let select = document.createElement('select');
                    let input = document.createElement('input');


                    let clone = row.cloneNode(false);
                    clone.setAttribute('id', `productsList-${total}`)
                    clone.setAttribute('class', 'productsList col-md-8 d-flex')

                    selecione = document.createElement('option')
                    selecione.innerHTML = 'Pilih...'
                    selecione.setAttribute('value', '')
                    selecione.setAttribute('selected', true)
                    select.setAttribute('required', true)
                    select.setAttribute('name', 'select[]')
                    select.setAttribute('data-select', `select-${total}`)
                    select.append(selecione)
                    let optArray = []
                    arrayJson.map((produto)=>{

                        let option = document.createElement('option')
                        option.innerHTML = `${produto.product_name}`
                        option.setAttribute('id',`option-${produto.id}`)
                        option.setAttribute('data-opt',`select-${total}`)
                        option.setAttribute('value',`${produto.id}`)
                        option.setAttribute('class','product-option')
                        select.append(option);

                        optArray.push(option)
                        select.classList.add('form-control', 'col-md-3','my-1', 'mx-2' )

                    })
                    
                    input.setAttribute('id',`input-${total}`)
                    input.setAttribute('name','qtd[]')
                    input.setAttribute('required',true)
                    input.setAttribute('type', 'number')
                    input.setAttribute('step', '1')
                    input.setAttribute('min', '0')
                    input.setAttribute('max', '1000')

                    input.setAttribute('placeholder','Masukkan jumlah produk yang dipilih')
                    input.classList.add('form-control', 'col-md-4', 'mx-2', 'my-1')

                    clone.appendChild(select)
                    clone.appendChild(input)

                    row.after(clone);

                })

                minus.addEventListener('click', ()=>{
                    let divs = document.querySelectorAll('.productsList')
                    let lastDiv = divs.item(0)

                    lastDiv.remove();
                })

            </script>

            <script>
                x =$('#alert-estoque');
                $(document).ready(function() {
                    setTimeout(()=>{ $('.alert-estoque').fadeOut('slow')}, 3000)
                });

                $(".js-example-tags").select2({
                    tags: true
                });

                $("#novoProcedure").click(function(e){
                    e.preventDefault();
                    if($('#formEditProcedure').is(':visible')){
                        $('#formEditProcedure').hide(100);
                    }
                    $("#formnovoProcedure").show(200);
                    $("#novoProcedure").hide(100);
                });

                $("#cancelNew").click(function(e){
                        e.preventDefault();
                        $("#formnovoProcedure").hide(200);
                        $("#novoProcedure").show(100);

                });

                $("#deleteProcedure").click(function(e){
                        e.preventDefault();
                        $("#formEditProcedure").hide();
                        $("#formnovoProcedure").hide();

                });

            </script>

            <script src="{{url('assets/dashboard/libs/sweetalert2/sweetalert2.min.js')}}"></script>

            <script src="{{url('assets/dashboard/js/pages/sweet-alerts.init.js')}}"></script>
@endsection
