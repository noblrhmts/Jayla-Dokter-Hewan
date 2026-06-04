@extends('layouts.dashboard')
@section('title', 'Pelanggan')
@section('dash-body')
            <div class="content-page">
                <div class="content">

                    <div class="container-fluid">

                        <div class="row">
                            <div class="col-12">
                                    <h4 class="page-title mt-4">Pelanggan</h4>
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
                        <div class="form-group">

                            <form role="form" action="{{ route('clients.update', $clientId->id) }}" method="POST" enctype="multipart/form-data" id="formEditcliente" autocomplete="on" >
                                @method('PUT')
                                @csrf
                                    <div class="column">
                                    <div class="col-md-12 col-12">
                                            <h4>Edit Pelanggan</h4>
                                            <input type="hidden" name="status" value="Ativo">
                                            <div class="col-md-3 d-flex justify-content-between">
                                                <div class="form-check mr-3 ml-2 mt-1">
                                                <input class="form-check-input" type="radio" name="flexRadioDefault" id="flexRadioDefault1" {{isset($clientId->cpf) ? 'checked' : '' }}>
                                                <label class="form-check-label" for="flexRadioDefault1">
                                                    CPF
                                                </label>
                                                </div>
                                                <div class="form-check mr-5 mt-1">
                                                    <input class="form-check-input" type="radio" name="flexRadioDefault" id="flexRadioDefault2"  {{isset($clientId->cnpj) ? 'checked' : '' }} >
                                                    <label class="form-check-label" for="flexRadioDefault2">
                                                        CNPJ
                                                    </label>
                                                </div>
                                                <div class="" id="cpf" >
                                                <input type="text" class="form-control cpf" name="cpf" placeholder="___.___.___-__" value="{{isset($clientId->cpf) ? $clientId->cpf : '' }}"  >
                                                </div>
                                                <div class="" id="cnpj" >
                                                <input type="text" class="form-control cnpj" name="cnpj" placeholder="__.___.___/____-__" value="{{isset($clientId->cnpj) ? $clientId->cnpj : '' }}"  >
                                                </div>
                                            </div>

                                            <div class="col-md-12 d-flex my-1">
                                                <div id="name" class="col-md-6">
                                                    <label>Nama</label>
                                                    <input type="text" class="form-control" name="name" placeholder="Masukkan nama" value="{{isset($clientId->name) ? $clientId->name : '' }}">
                                                </div>
                                                <div id="birth_date" class="col-md-3">
                                                    <label>Tanggal Lahir</label>
                                                    <input type="date" class="form-control" name="birth_date" placeholder="Masukkan tanggal lahir" value="{{isset($clientId->birth_date) ? $clientId->birth_date : '' }}">
                                                </div>
                                                <div id="company_name" class="col-md-6">
                                                    <label>Nama Badan Usaha</label>
                                                    <input type="text" class="form-control" name="company_name" placeholder="Masukkan nama badan usaha" value="{{isset($clientId->company_name) ? $clientId->company_name : '' }}">
                                                </div>
                                                <div id="trade_name" class="col-md-6">
                                                    <label>Nama Dagang</label>
                                                    <input type="text" class="form-control" name="trade_name" placeholder="Masukkan nama dagang" value="{{isset($clientId->trade_name) ? $clientId->trade_name : '' }}">
                                                </div>
                                            </div>
                                            <div class="col-md-12 d-flex my-1">
                                                <div id="address" class="col-md-6">
                                                    <label>Alamat</label>
                                                    <input type="text" class="form-control" name="address" placeholder="Masukkan alamat" value="{{isset($clientId->address) ? $clientId->address : '' }}">
                                                </div>
                                            </div>


                                            <button type="submit" class="btn btn-success my-1 mr-2" name="addCliente" value="adicionarCliente">Simpan</button>
                                            <a class="btn btn-danger my-1" id="cancelEdit" name="cancelEdit" value="cancelEdit" style="color:white;" href="{{ route('clients.index')}}">Batal</a>
                                        </div>
                                    </div>
                            </form>


                            </div>



                                        <table id="datatable-buttons" class="table table-striped dt-responsive nowrap w-100">
                                            <thead>
                                                <tr>
                                                <th>id</th>
                                                    <th>Nama/Badan Usaha</th>
                                                    <th>Alamat</th>
                                                    <th>CPF/CNPJ</th>

                                                    <th>Aksi</th>
                                                </tr>
                                            </thead>

                                            <tbody>

                                                <tr>
                                                    <td>{{$clientId->id}}</td>
                                                    @if($clientId->name)
                                                        <td>{{$clientId->name}}</td>
                                                    @else
                                                        <td>{{$clientId->company_name}}</td>
                                                    @endif
                                                        <td>{{$clientId->address}}</td>
                                                    @if($clientId->cpf)
                                                        <td>{{$clientId->cpf}}</td>
                                                    @else
                                                        <td>{{$clientId->cnpj}}</td>
                                                    @endif
                                                    <td class="d-flex justify-content-end">
                                                    <form action="{{ route('clients.destroy', $clientId->id)}}" method="POST" onsubmit="return confirm('Apakah Anda yakin ingin menghapus pelanggan ini?');">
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
                 $('#cpf').show(100).attr("required", true);
                $('#name').show(100).attr("required", true);
                $('#birth_date').show(100).attr("required", true);
                $('#cnpj').hide();
                $('#company_name').hide()
                $('#trade_name').hide()

                $("#novoCliente").click(function(e){
                    e.preventDefault();
                    if($('#formEditCliente').is(':visible')){
                        $('#formEditCliente').hide(100);
                    }
                    $("#formnovoCliente").show(200);
                    $("#novoCliente").hide(100);
                });

                $("#cancelNew").click(function(e){
                        e.preventDefault();
                        $("#formnovoCliente").hide(200);
                        $("#novoCliente").show(100);

                });

                    $("#deleteTurma").click(function(e){
                        e.preventDefault();
                        $("#formEditCliente").hide();
                        $("#formnovoCliente").hide();

                });

                $(document).ready(function() {
                    if($("#flexRadioDefault2").is(':checked')){
                        console.log('checkado');
                        $('#cpf').hide();
                        $('#cpf input').removeAttr("required").val('');
                        $('#name').hide()
                        $('#name input').removeAttr("required").val('');
                        $('#birth_date').hide()
                        $('#birth_date input').removeAttr("required").val('');
                        $('#cnpj').show(100);
                        $('#cnpj input').attr("required", true);
                        $('#company_name').show(100);
                        $('#company_name input').attr("required", true);
                        $('#trade_name').show(100);
                        $('#trade_name input').attr("required", true);

                    }
                    $("#flexRadioDefault1").on( "change", function() {

                        if($('#flexRadioDefault1').is(':checked')){
                    console.log('aki')
                    $('#cnpj').hide()
                    $('#cnpj input').removeAttr("required").val('');
                    $('#company_name').hide()
                    $('#company_name input').removeAttr("required").val('');
                    $('#trade_name').hide()
                    $('#trade_name input').removeAttr("required").val('');
                    $('#cpf').show(100)
                    $('#cpf input').attr("required", true);
                    $('#name').show(100)
                    $('#name input').attr("required", true);
                    $('#birth_date').show(100)
                    $('#birth_date input').attr("required", true);
                    $('#address input').attr("required", true).val('');

                }
                    } );
                    $("#flexRadioDefault2").on( "change", function() {

                    if($('#flexRadioDefault2').is(':checked')){
                    console.log('aki2')
                    $('#cpf').hide();
                    $('#cpf input').removeAttr("required").val('');
                    $('#name').hide()
                    $('#name input').removeAttr("required").val('');
                    $('#birth_date').hide()
                    $('#birth_date input').removeAttr("required").val('');
                    $('#cnpj').show(100);
                    $('#cnpj input').attr("required", true);
                    $('#company_name').show(100);
                    $('#company_name input').attr("required", true);
                    $('#trade_name').show(100);
                    $('#trade_name input').attr("required", true);
                    $('#address input').attr("required", true).val('');
                    }
                        } );
                    });

            </script>

@endsection
