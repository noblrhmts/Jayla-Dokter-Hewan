@extends('layouts.dashboard')
@section('title', 'Prosedur')
@section('dash-body')
            <!-- ============================================================== -->
            <!-- Start Page Content here -->
            <!-- ============================================================== -->


            <div class="content-page">
                <div class="content">

                    <!-- Start Content-->
                    <div class="container-fluid">

                        <!-- start page title -->
                        <div class="row">
                            <div class="col-12">
                                    <h4 class="page-title mt-4">Prosedur</h4>
                                </div>
                            </div>
                        </div>
                        <!-- end page title -->


                        <!-- end row -->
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
                        <div class="alert alert-danger alert-dismissible show alert-estoque bg-danger" role="alert">
                            <button type="button" class="close alert-close" data-dismiss="alert" aria-label="Close">
                                <span aria-hidden="true">&times;</span>
                            </button>
                            <strong class="text-light">Peringatan! {{session()->get('error')}}</strong>
                            </div>
                        @endif
                            <div class="form-group">
                                <form role="form" action="{{ route('procedimentos.store') }}" method="POST" enctype="multipart/form-data" id="formnovoProcedimentos" autocomplete="on" style="display: none;">
                                @csrf
                                <div class="column">
                                    <div class="col-md-12 col-12 justify-content-center">
                                        <h4>Prosedur Baru </h4>
                                            <div class="col-md-12 d-flex my-3">
                                                <div id="nome" class="col-md-4">
                                                    <label>Nama Prosedur</label>
                                                    <input type="text" required class="form-control" name="procedimento_nome" placeholder="Masukkan nama prosedur" value="">
                                                </div>
                                                <div id="chip" class="col-md-3">
                                                    <label>Biaya</label>
                                                    <input type="number" required class="form-control" name="procedimento_valor" placeholder="Masukkan biaya prosedur" min="0.00" max="100000.00" step="0.05" value="">
                                                </div>

                                            </div>
                                            <div class="col-md-12 mt-3 mb-2">
                                                <label for="procedimento_descricao" class="ml-2">Deskripsi Prosedur</label>
                                                <div class="col-md-4" id="procedimento_descricao">
                                                    <textarea type="text" class="form-control" name="procedimento_descricao" placeholder="Masukkan deskripsi singkat prosedur" required></textarea>
                                                </div>
                                            </div>
                                            <div class="col-md-12 d-flex mt-3 mb-2 " >
                                                    <div class="col-md-4 d-flex ">
                                                    <button id="plus" type="button" class="form-control mr-3">Tambah Produk</button>
                                                    <button id="minus" type="button" class="form-control">Hapus Produk</button>
                                                    </div>
                                            </div>
                                            <div class="row-md-12 d-flex" id="productsList-0">
                                                <!-- <div id="produtos" class="col-md-4 mx-3 my-2">
                                                        <label>Masukkan Produk</label>
                                                        <select class="form-control js-example-tags" multiple="multiple" placeholder="Masukkan produk yang digunakan">
                                                        <option selected="selected">orange</option>
                                                        <option>white</option>
                                                        <option>purple</option>
                                                        </select>
                                                </div>
                                                <div id="quantidade" class="col-md-3 mx-3 my-2">
                                                        <label>Masukkan Jumlah</label>
                                                        <input required type="number" class="form-control" name="procedimento_quantidade"
                                                        step="1" min="0" max="10000" placeholder="Masukkan jumlah Prosedur" value="">
                                                </div>        -->

                                            </div>




                                        <div class="d-flex justify-content-start">
                                            <button type="submit" class="btn btn-success my-1 mr-2" name="addProcedimentos" value="adicionarProcedimentos">Tambah</button>
                                            <button type="button" class="btn btn-danger my-1" id="cancelNew" name="cancelNew" value="cancelNew">Batal</button>

                                        </div>
                                    </div>
                            </form>

                            </div>

                            <div class="">
                                <button type="button" id="novoProcedimentos" class="btn btn-success my-1">Baru</button>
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
                                            @foreach ($procedimentos as $procedimentos)
                                                <tr>
                                                    <td>{{$procedimentos->id}}</td>

                                                    <td>{{$procedimentos->procedimento_nome}}</td>

                                                    <td>R$ {{number_format($procedimentos->procedimento_valor,2)}}</td>

                                                    <td>{{$procedimentos->procedimento_descricao}}</td>


                                                    <td class="d-flex justify-content-end">

                                                    <a href="{{ route('procedimentos.edit', $procedimentos->id) }}" class="btn btn-warning mx-1" ><i class="fas fa-pencil-alt"></i></a>

                                                        <form action="{{ route('procedimentos.destroy', $procedimentos->id)}}" method="POST"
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

                                    </div> <!-- end card body-->

                    </div><!--  container -->

                </div> <!-- content -->

                <!-- Footer Start -->
                <footer class="footer">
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
                <!-- end Footer -->

            </div>

            <!-- ============================================================== -->
            <!-- End Page content -->
            <!-- ============================================================== -->

            <script>
                let total = 0;
                let plus = document.getElementById("plus");
                let minus = document.getElementById("minus");

                let jsonProdutos= @json($produtos);
                var arrayJson = JSON.parse(jsonProdutos);
                console.log(arrayJson)

               // let row = document.querySelectorAll('.productsList')
                let row = document.getElementById('productsList-0')
                let cont = parseInt(row.getAttribute('id').replace(/^\D+/g, ''))



                plus.addEventListener('click', ()=>{
                    total += 1;
                    let select = document.createElement('select');
                    let input = document.createElement('input');


                    let clone = row.cloneNode(false);
                    clone.setAttribute('id', `productsList-${total}`)
                    clone.setAttribute('class', 'productsList col-md-8 d-flex')
                    //console.log(clone, cont)



                    selecione = document.createElement('option')
                    selecione.innerHTML = 'Pilih...'
                    selecione.setAttribute('value', '')
                    selecione.setAttribute('selected', true)
                    select.setAttribute('required', true)
                    //select.setAttribute('name', `select-${total}`)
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
                    //input.setAttribute('name',`qtd[-${total}]`)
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
                    //console.log(lastDiv)
                })

            </script>


            <script>
                // $('#obito_data').hide();
                // $('#obito_causa').hide();

                $(".js-example-tags").select2({
                    tags: true
                });

                $("#novoProcedimentos").click(function(e){
                    e.preventDefault();
                    if($('#formEditProcedimentos').is(':visible')){
                        $('#formEditProcedimentos').hide(100);
                    }
                    $("#formnovoProcedimentos").show(200);
                    $("#novoProcedimentos").hide(100);
                });

                $("#cancelNew").click(function(e){
                        e.preventDefault();
                        $("#formnovoProcedimentos").hide(200);
                        $("#novoProcedimentos").show(100);

                });

                    $("#deleteProcedimentos").click(function(e){
                        e.preventDefault();
                        $("#formEditProcedimentos").hide();
                        $("#formnovoProcedimentos").hide();

                });

            // $(document).ready(function() {


            //     $("#flexRadioDefault2").on( "change", function() {

            //         if($('#flexRadioDefault2').is(':checked')){
            //             console.log('aki')
            //             $('#obito_data').show(100);
            //             $('#obito_data input').attr("required",true);
            //             var now = new Date();
            //             var today = new Date().toISOString().substr(0, 10);
            //             $('#obito_data input').val(today);
            //             $('#obito_causa').show(100);
            //             $('#obito_causa textarea').attr("required",true);
            //         }
            //     });
            //     $("#flexRadioDefault1").on( "change", function() {

            //         if($('#flexRadioDefault1').is(':checked')){
            //             console.log('aki')
            //             $('#obito_data').hide(100);
            //             $('#obito_data input').removeAttr("required").val('');
            //             $('#obito_causa').hide(100);
            //             $('#obito_causa textarea').removeAttr("required").val('');
            //         }
            //     });
            // })
            </script>

            <script src="{{url('assets/dashboard/libs/sweetalert2/sweetalert2.min.js')}}"></script>

            <!-- Sweet alert init js-->
            <script src="{{url('assets/dashboard/js/pages/sweet-alerts.init.js')}}"></script>
@endsection
