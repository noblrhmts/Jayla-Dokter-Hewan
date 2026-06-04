@extends('layouts.dashboard')
@section('title', 'Buat Prosedur')
@section('dash-body')
    <div class="content-page">
        <div class="content">

            <div class="container-fluid">

                <div class="row">
                    <div class="col-12">
                            <h4 class="page-title mt-4">Buat Prosedur</h4>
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
                        <div class="alert alert-danger alert-dismissible show alert-estoque bg-danger" role="alert">
                            <button type="button" class="close alert-close" data-dismiss="alert" aria-label="Close">
                                <span aria-hidden="true">&times;</span>
                            </button>
                            <strong class="text-light">Peringatan! {{session()->get('error')}}</strong>
                            </div>
                        @endif
                    <div class="form-group">
                        <form role="form" action="{{ route('generate-procedures.store') }}" method="POST" enctype="multipart/form-data" id="formnovoProcedures" autocomplete="on" style="display: none;">
                        @csrf
                        <div class="column">
                            <div class="col-md-12 col-12 justify-content-center">
                                <h4>Prosedur Baru </h4>
                                    <div class="col-md-12 d-flex my-3 justify-content-start">
                                        <div id="nome" class="col-md-4">
                                            <label for="pcd_nome" class="ml-2">Prosedur:</label>

                                                <select class="js-select-proced-name js-states form-control" id="pcd_select" name="Procedure" required>
                                                    <option value="" selected>Pilih...</option>
                                                    @foreach($procedures as $pcd)
                                                        <option value="{{$pcd->id}}" data-desc="{{$pcd->Procedure_descricao}}" data-value="{{$pcd->Procedure_valor}}">{{$pcd->Procedure_nome}}</option>
                                                    @endforeach
                                                </select>

                                        </div>

                                        <div id="chip" class="col-md-3">
                                            <label>Biaya</label>
                                            <input type="number" required class="form-control" name="Procedure_valor" placeholder="Masukkan biaya prosedur" min="0.00" max="100000.00" step="0.05" value="" id="pcd_value">
                                        </div>

                                    </div>
                                    <div class="col-md-12 mt-3 mb-2 d-flex">
                                        <div class="col-md-4" id="pcd_client">
                                            <label for="pcd_client" class="">Prosedur untuk Pelanggan:</label>
                                            <select class="js-select-clients js-states form-control" name="cliente" required>
                                                <option value="">Pilih...</option>
                                                @foreach($clients as $c)
                                                    <option value="{{$c->id}}">{{isset($c->nome) ? $c->nome : 'Perusahaan:'.$c->nome_fantasia}}</option>
                                                @endforeach
                                            </select>
                                        </div>
                                        <div class="col-md-3" id="pcd_animal">
                                            <label for="pcd_animal" class="">Prosedur untuk Hewan:</label>
                                            <select class="js-select-animal js-states form-control" name="animal" required>
                                                <option value="">Pilih...</option>
                                                @foreach($animais as $a)
                                                    <option value="{{$a->id}}">{{$a->animal_nome}}</option>
                                                @endforeach
                                            </select>
                                        </div>
                                    </div>
                                    <div class="col-md-12 mt-3 mb-2">
                                                <label for="pcd_description" class="ml-2">Deskripsi</label>
                                                <div class="col-md-4" id="pcd_description">
                                                    <textarea id="txt_desc" type="text" class="form-control" name="pcd_description" placeholder="Masukkan deskripsi prosedur" required></textarea>
                                                </div>
                                            </div>

                                <div class="d-flex justify-content-start">
                                    <button type="submit" class="btn btn-success my-1 mr-2" name="addProcedures" value="adicionarProcedures">Tambah</button>
                                    <button type="button" class="btn btn-danger my-1" id="cancelNew" name="cancelNew" value="cancelNew">Batal</button>

                                </div>
                            </div>
                        </form>
                        </div>

                    <div class="">
                        <button type="button" id="novoProcedures" class="btn btn-success my-1">Baru</button>
                    </div>
                        <table id="datatable-buttons" class="table table-striped dt-responsive nowrap w-100">
                                <thead>
                                <tr>

                                    <th>id</th>
                                    <th>Pelanggan</th>
                                    <th>Hewan</th>
                                    <th>Prosedur</th>
                                    <th>Deskripsi</th>

                                    <th></th>
                                </tr>
                            </thead>
                            <tbody>

                                @foreach ($generate_procedures as $Procedure)
                                    <tr>
                                        <td>{{$Procedure->id}}</td>

                                        <td>{{isset($Procedure->nome) ? $Procedure->nome : $Procedure->nome_fantasia}}</td>

                                        <td>{{$Procedure->animal_nome.' | Chip:'.$Procedure->chip}}</td>

                                        <td>{{($Procedure->Procedure_nome)}} | R$ {{number_format($Procedure->pcd_value,2)}}</td>

                                        <td>{{$Procedure->pcd_description}}</td>


                                        <td class="d-flex justify-content-end">

                                            <a href="{{ route('generate-procedures.show', $Procedure->id) }}" class="btn btn-info mx-1" >
                                                <i class="fas fa-eye"></i>
                                            </a>

                                            <form action="{{ route('generate-procedures.destroy', $Procedure->id)}}"
                                                    method="POST" onsubmit="return
                                                    confirm('Apakah Anda yakin ingin menghapus prosedur ini?');">

                                                @csrf
                                                @method('DELETE')

                                                <button type="submit" class="btn btn-danger">
                                                    <i class="fas fa-trash"></i>
                                                </button>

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
                            <script>document.write(new Date().getFullYear())</script> - Dikembangkan oleh <strong>
                                <a href="https://porfiriodev.vercel.app/" target="_blank">Porfírio</a></strong>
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

                $("#pcd_select").change(function(){
                    let valor = $(this).find(':selected').data('value');
                    let desc = $(this).find(':selected').data('desc');
                    console.log(desc)
                    let val = parseFloat(valor).toFixed(2);
                   // console.log(val)
                    $("#pcd_value").val(val)
                    $("#txt_desc").val(desc)
                    })

                $(".js-select-clients").select2({
                    placeholder: "Pilih pelanggan",
                    allowClear: true
                });
                $(".js-select-proced-name").select2({
                    placeholder: "Pilih prosedur",
                    allowClear: true
                });
                $(".js-select-animal").select2({
                    placeholder: "Pilih hewan",
                    allowClear: true
                });

                $("#novoProcedures").click(function(e){
                    e.preventDefault();
                    if($('#formEditProcedures').is(':visible')){
                        $('#formEditProcedures').hide(100);
                    }
                    $("#formnovoProcedures").show(200);
                    $("#novoProcedures").hide(100);
                });

                $("#cancelNew").click(function(e){
                        e.preventDefault();
                        $("#formnovoProcedures").hide(200);
                        $("#novoProcedures").show(100);

                });

                    $("#deleteProcedures").click(function(e){
                        e.preventDefault();
                        $("#formEditProcedures").hide();
                        $("#formnovoProcedures").hide();

                });

            </script>

            <script src="{{url('assets/dashboard/libs/sweetalert2/sweetalert2.min.js')}}"></script>

            <script src="{{url('assets/dashboard/js/pages/sweet-alerts.init.js')}}"></script>
@endsection
