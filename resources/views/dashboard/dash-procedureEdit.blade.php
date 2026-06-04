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

                            <form role="form" action="{{ route('procedures.update', $procedureId->id) }}" method="POST" enctype="multipart/form-data" id="formEditProcedure" autocomplete="on" >
                                @method('PUT')
                                @csrf
                                <div class="column">
                                    <div class="col-md-12 col-12 justify-content-center">
                                        <h4>Edit Prosedur</h4>
                                            
                                            <div class="col-md-12 d-flex my-3">
                                                <div id="nome" class="col-md-4">
                                                    <label>Nama Prosedur</label>
                                                    <input type="text" required class="form-control" name="procedure_name" placeholder="Masukkan nama prosedur" value="{{isset($procedureId->procedure_name) ? $procedureId->procedure_name : '' }}">
                                                </div>
                                                <div id="chip" class="col-md-3">
                                                    <label>Biaya</label>
                                                    <input type="number" required class="form-control" name="procedure_value" placeholder="Masukkan biaya prosedur" min="0.00" max="100000.00" step="0.05" value="{{isset($procedureId->procedure_value) ? number_format($procedureId->procedure_value,2) : '' }}">
                                                </div>

                                            </div>
                                            <div class="col-md-12 mt-3 mb-2">
                                                <label for="procedure_description" class="ml-2">Deskripsi Prosedur</label>
                                                <div class="col-md-4" id="procedure_description">
                                                    <textarea type="text" class="form-control" name="procedure_description" placeholder="Masukkan deskripsi singkat prosedur">{{isset($procedureId->procedure_description) ? $procedureId->procedure_description : '' }}</textarea>
                                                </div>
                                            </div>
                                            <div class="col-md-12 d-flex mt-3 mb-2 " >
                                                    <div class="col-md-4 d-flex ">
                                                    <button id="plus" type="button" class="form-control mr-3">Tambah Produk</button>
                                                    <button id="minus" type="button" class="form-control">Hapus Produk</button>
                                                    </div>
                                            </div>
                                            <div class="col-md-12 d-flex productsList" id="productsList-0">


                                            </div>
                                            @foreach($prod_proced as $key=>$p)
                                            <div class="row-md-12 d-flex productsList" id="productsList-{{$key+1}}">
                                                <select required="true" name="select[]" class="form-control col-md-3 my-1 mx-2">
                                                    <option value="">Pilih...</option>
                                                    @if($p->product_id)
                                                        <option id="option-{{$p->product_id}}" selected value="{{$p->product_id}}">{{$p->produto_nome}}</option>
                                                    @endif
                                                    @foreach($produtos as $k_prod=> $produto)
                                                        <option id="option-{{$k_prod}}" value="{{$produto->id}}">{{$produto->produto_nome}}</option>
                                                    @endforeach
                                                </select>
                                                <input id="input-{{$key}}" name="qtd[]" required="true" type="number" step="1" min="0" max="1000" placeholder="Masukkan jumlah produk yang dipilih" class="form-control col-md-4 mx-2 my-1" value="{{isset($p->quantity) ? $p->quantity : '' }}">
                                            </div>
                                            @endforeach
                                        <div class="d-flex justify-content-start">
                                            <button type="submit" class="btn btn-success my-1 mr-2" name="addProcedure" value="adicionarProcedure">Simpan</button>
                                            <a class="btn btn-danger my-1" id="cancelEdit" name="cancelEdit" value="cancelEdit" style="color:white;" href="{{ route('procedures.index')}}">Batal</a>

                                        </div>
                                    </div>
                            </form>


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

                                                <tr>
                                                    <td>{{$procedureId->id}}</td>

                                                    <td>{{$procedureId->procedure_name}}</td>

                                                    <td>R$ {{number_format($procedureId->procedure_value,2)}}</td>

                                                    <td>{{$procedureId->procedure_description}}</td>


                                                    <td class="d-flex justify-content-end">

                                                    <a href="{{ route('procedures.edit', $procedureId->id) }}" class="btn btn-warning mx-1" ><i class="fas fa-pencil-alt"></i></a>

                                                        <form action="{{ route('procedures.destroy', $procedureId->id)}}" method="POST"
                                                             onsubmit="return confirm('Apakah Anda yakin ingin menghapus prosedur ini?');">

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
                let plus = document.getElementById("plus");
                let minus = document.getElementById("minus");

                let jsonProdutos= @json($produtosJson);
                var arrayJson = JSON.parse(jsonProdutos);

                let rowF = document.getElementById('productsList-0')
                let row = document.getElementsByClassName('productsList')
                let cont = parseInt(row[(row.length)-1].getAttribute('id').replace(/^\D+/g, ''))
                let total = cont


                plus.addEventListener('click', ()=>{
                    total += 1;
                    let select = document.createElement('select');
                    let input = document.createElement('input');


                    let clone = rowF.cloneNode(false);
                    clone.setAttribute('id', `productsList-${total}`)
                    clone.setAttribute('class', 'productsList row-md-12 d-flex')



                    selecione = document.createElement('option')
                    selecione.innerHTML = 'Pilih...'
                    selecione.setAttribute('value', '')
                    selecione.setAttribute('selected', true)
                    select.setAttribute('required', true)
                    select.setAttribute('name', 'select[]')
                    select.append(selecione)
                    arrayJson.map((produto)=>{

                        let option = document.createElement('option')
                        option.innerHTML = `${produto.produto_nome}`
                        option.setAttribute('id',`option-${produto.id}`)
                        option.setAttribute('value',`${produto.id}`)
                        select.append(option);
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

                    rowF.after(clone);

                })
                minus.addEventListener('click', ()=>{
                    let divs = document.querySelectorAll('.productsList')
                    let lastDiv = divs.item(1)

                    if(lastDiv) lastDiv.remove();
                })

            </script>

            <script>
                x =$('#alert-estoque');
                $(document).ready(function() {
                    setTimeout(()=>{ $('.alert-estoque').fadeOut('slow')}, 3000)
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

@endsection
