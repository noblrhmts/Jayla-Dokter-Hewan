@extends('layouts.dashboard')
@section('title', 'Detail Prosedur')
@section('dash-body')
    <div class="content-page">
        <div class="content">

            <div class="container-fluid">

                <div class="row">
                    <div class="col-12">
                            <h4 class="page-title mt-4">Detail Prosedur</h4>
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
                        <form role="form" action="{{ route('generate-procedures.store') }}" method="POST" enctype="multipart/form-data" id="formnovoProcedures" autocomplete="on">
                        @csrf
                        <div class="column">
                            <div class="col-md-12 col-12 justify-content-center">
                                <h4>Lihat Prosedur </h4>
                                    <div class="col-md-12 d-flex my-3 justify-content-start">
                                        <div id="nome" class="col-md-4">
                                            <label for="pcd_nome" class="ml-2">Prosedur:</label>
                                                <select class="js-select-proced-name js-states form-control" id="pcd_select" name="Procedure" disabled>
                                                    <option value="{{$ProcedureId->Procedure->id}}" data-desc="{{$ProcedureId->Procedure->Procedure_descricao}}" data-value="{{$ProcedureId->Procedure->Procedure_valor}}">{{$ProcedureId->Procedure->Procedure_nome}}</option>
                                                </select>

                                        </div>

                                        <div id="chip" class="col-md-3">
                                            <label>Biaya</label>
                                            <input type="number" required class="form-control" name="Procedure_valor" disabled placeholder="Masukkan biaya prosedur" min="0.00" max="100000.00" step="0.05" value="{{$ProcedureId->pcd_value ?? ''}}" id="pcd_value">
                                        </div>

                                    </div>
                                    <div class="col-md-12 mt-3 mb-2 d-flex">
                                        <div class="col-md-4" id="pcd_client">
                                            <label for="pcd_client" class="">Prosedur untuk Pelanggan:</label>
                                            <select class="js-select-clients js-states form-control" name="cliente" required disabled>
                                                <option value="{{$ProcedureId->client->id}}">{{isset($ProcedureId->client->nome) ? $ProcedureId->client->nome : 'Perusahaan:'.$ProcedureId->client->nome_fantasia}}</option>
                                            </select>
                                        </div>
                                        <div class="col-md-3" id="pcd_animal">
                                            <label for="pcd_animal" class="">Prosedur untuk Hewan:</label>
                                            <select class="js-select-animal js-states form-control" name="animal" required disabled>

                                                    <option value="{{$ProcedureId->animal->id}}">{{$ProcedureId->animal->animal_nome ?? ''}}</option>

                                            </select>
                                        </div>
                                    </div>
                                    <div class="col-md-12 mt-3 mb-2">
                                                <label for="pcd_description" class="ml-2">Deskripsi</label>
                                                <div class="col-md-4" id="pcd_description">
                                                    <textarea id="txt_desc" type="text" class="form-control" name="pcd_description" disabled placeholder="Masukkan deskripsi prosedur" required disabled>{{$ProcedureId->pcd_description ?? ''}}</textarea>
                                                </div>
                                            </div>
                            </div>
                        </form>
                        </div>

                    <div class="mt-5">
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
                                <tr>
                                    <td>{{$ProcedureId->id}}</td>

                                    <td>{{isset($ProcedureId->client->nome) ? $ProcedureId->client->nome : $ProcedureId->client->nome_fantasia}}</td>

                                    <td>{{$ProcedureId->animal->animal_nome.' | Chip:'.$ProcedureId->animal->chip}}</td>

                                    <td>{{($ProcedureId->Procedure->Procedure_nome)}} | R$ {{number_format($ProcedureId->pcd_value,2)}}</td>

                                    <td>{{$ProcedureId->pcd_description}}</td>


                                    <td class="d-flex justify-content-end">

                                        <a href="{{ route('generate-procedures.show', $ProcedureId->id) }}" class="btn btn-info mx-1" >
                                            <i class="fas fa-eye"></i>
                                        </a>

                                        <form action="{{ route('generate-procedures.destroy', $ProcedureId->id)}}"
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
                    $("#pcd_value").val(val)
                    $("#txt_desc").val(desc)
                    })

                $(".js-select-clients").select2({
                    placeholder: "Pilih Pelanggan",
                    allowClear: true
                });
                $(".js-select-proced-name").select2({
                    placeholder: "Pilih Prosedur",
                    allowClear: true
                });
                $(".js-select-animal").select2({
                    placeholder: "Pilih Hewan",
                    allowClear: true
                });


                $("#novoProcedures").click(function(e){
                    e.preventDefault();
                    window.location = "{{ route('generate-procedures.index') }}";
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
