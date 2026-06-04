@extends('layouts.dashboard')
@section('title', 'Pelanggan')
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
                                    <h4 class="page-title mt-4">Pelanggan</h4>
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
                            <form role="form" action="{{ route('clients.store') }}" method="POST" enctype="multipart/form-data" id="formnovoCliente" autocomplete="on" style="display: none;">
                                @csrf
                                    <div class="column">
                                        <div class="col-md-12 col-12">
                                            <h4>Pelanggan Baru</h4>
                                            <input type="hidden" name="status" value="Ativo">
                                            <div class="col-md-3 d-flex justify-content-between">
                                                <div class="form-check mr-3 ml-2 mt-1">
                                                <input class="form-check-input" type="radio" name="flexRadioDefault" id="flexRadioDefault1" checked>
                                                <label class="form-check-label" for="flexRadioDefault1">
                                                    CPF
                                                </label>
                                                </div>
                                                <div class="form-check mr-5 mt-1">
                                                    <input class="form-check-input" type="radio" name="flexRadioDefault" id="flexRadioDefault2" >
                                                    <label class="form-check-label" for="flexRadioDefault2">
                                                        CNPJ
                                                    </label>
                                                </div>
                                                <div class="" id="cpf" >
                                                <input type="text" class="form-control cpf" name="cpf" placeholder="___.___.___-__" value=""  >
                                                </div>
                                                <div class="" id="cnpj" >
                                                <input type="text" class="form-control cnpj" name="cnpj" placeholder="__.___.___/____-__" value=""  >
                                                </div>
                                            </div>

                                            <div class="col-md-12 d-flex my-1">
                                                <div id="name" class="col-md-6">
                                                    <label>Nama</label>
                                                    <input type="text" class="form-control" name="name" placeholder="Masukkan nama" value="">
                                                </div>
                                                <div id="birth_date" class="col-md-3">
                                                    <label>Tanggal Lahir</label>
                                                    <input type="date" class="form-control" name="birth_date" placeholder="Masukkan tanggal lahir" value="">
                                                </div>
                                                <div id="company_name" class="col-md-6">
                                                    <label>Nama Badan Usaha</label>
                                                    <input type="text" class="form-control" name="company_name" placeholder="Masukkan nama badan usaha" value="">
                                                </div>
                                                <div id="trade_name" class="col-md-6">
                                                    <label>Nama Dagang</label>
                                                    <input type="text" class="form-control" name="trade_name" placeholder="Masukkan nama dagang" value="">
                                                </div>
                                            </div>
                                            <div class="col-md-12 d-flex my-1">
                                                <div id="address" class="col-md-6">
                                                    <label>Alamat</label>
                                                    <input type="text" class="form-control" name="address" placeholder="Masukkan alamat" value="">
                                                </div>
                                            </div>

                                            <button type="submit" class="btn btn-success my-1 mr-2" name="addCliente" value="adicionarCliente">Tambah</button>
                                            <button type="button" class="btn btn-danger my-1" id="cancelNew" name="cancelNew" value="cancelNew">Batal</button>
                                        </div>
                                    </div>
                            </form>

                            </div>

                            <div class="">
                                <button type="button" id="novoCliente" class="btn btn-success my-1">Baru</button>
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
                                            @foreach ($clients as $client)
                                                <tr>
                                                    <td>{{$client->id}}</td>
                                                @if($client->name)
                                                    <td>{{$client->name}}</td>
                                                @else
                                                    <td>{{$client->company_name}}</td>
                                                @endif
                                                    <td>{{$client->address}}</td>
                                                @if($client->cpf)
                                                    <td>{{$client->cpf}}</td>
                                                @else
                                                    <td>{{$client->cnpj}}</td>
                                                @endif

                                                    <td class="d-flex justify-content-end">

                                                    <a href="{{ route('clients.edit', $client->id) }}" class="btn btn-warning mx-1" ><i class="fas fa-pencil-alt"></i></a>

                                                        <form action="{{ route('clients.destroy', $client->id)}}" method="POST"
                                                             onsubmit="return confirm('Apakah Anda yakin ingin menghapus pelanggan ini?');">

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
                    });
                })
            </script>

            <script src="{{url('assets/dashboard/libs/sweetalert2/sweetalert2.min.js')}}"></script>

            <!-- Sweet alert init js-->
            <script src="{{url('assets/dashboard/js/pages/sweet-alerts.init.js')}}"></script>
@endsection
