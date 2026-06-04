@extends('layouts.dashboard')
@section('title', 'Data Hewan')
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
                                    <h4 class="page-title mt-4">Data Hewan</h4>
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
                        <div class="form-group">

                            <form role="form" action="{{ route('animals.update', $animalId->id) }}" method="POST" enctype="multipart/form-data" id="formEditAnimal" autocomplete="on" >
                                @method('PUT')
                                @csrf
                                <div class="column">
                                    <div class="col-md-12 col-12 justify-content-center">
                                        <h4>Edit Hewan</h4>
                                            <div class="col-md-12 d-flex my-3">
                                                <div id="nome" class="col-md-4">
                                                    <label>Nama</label>
                                                    <input required type="text" class="form-control" name="animal_name" placeholder="Masukkan nama hewan" value="{{isset($animalId->animal_name) ? $animalId->animal_name : '' }}">
                                                </div>
                                                <div id="chip" class="col-md-3">
                                                    <label>No. Chip</label>
                                                    <input required type="text" class="form-control" name="chip" placeholder="Masukkan nomor chip" value="{{isset($animalId->chip) ? $animalId->chip : '' }}">
                                                </div>
                                                <div id="type" class="col-md-3">
                                                    <label>Jenis Hewan</label>
                                                    <select required class='form-control select2' name='type'>
                                                        @if($animalId->animal_name)
                                                        <option value="{{isset($animalId->type) ? $animalId->type : '' }}" selected>{{isset($animalId->type) ? $animalId->type : 'Pilih...' }}</option>

                                                        @endif
                                                        <option value="Felino" >Kucing (Felino)</option>
                                                        <option value="Canino" >Anjing (Canino)</option>
                                                        <option value="Equino" >Kuda (Equino)</option>
                                                        <option value="Caprino" >Kambing (Caprino)</option>
                                                        <option value="Bovino" >Sapi (Bovino)</option>
                                                        <option value="Ave" >Burung (Ave)</option>
                                                        <option value="Reptil" >Reptil</option>
                                                    </select>
                                                </div>
                                            </div>
                                            <div class="col-md-12 d-flex my-3">
                                                <div id="breed" class="col-md-4">
                                                    <label>Ras</label>
                                                    <input required type="text" class="form-control" name="breed" placeholder="Masukkan ras hewan" value="{{isset($animalId->breed) ? $animalId->breed : '' }}">
                                                </div>
                                                <div id="size" class="col-md-3">
                                                    <label>Ukuran / Perawakan</label>
                                                    <input required type="text" class="form-control" name="size" placeholder="Masukkan ukuran hewan" value="{{isset($animalId->size) ? $animalId->size : '' }}">
                                                </div>
                                                <div id="size" class="col-md-3">
                                                    <label>Perkiraan Umur</label>
                                                    <input required type="text" class="form-control" name="age" placeholder="Cth: 5 tahun" value="{{isset($animalId->age) ? $animalId->age : '' }}">
                                                </div>

                                            </div>
                                            <div class="col-md-12 d-flex my-3 align-items-center" >
                                                <h5 class="ml-2 mt-2">Mati?</h5><br>
                                                <div class="form-check mr-3 ml-2 mt-1">
                                                    <input class="form-check-input" type="radio" name="flexRadioDefault" id="flexRadioDefault1" checked>
                                                    <label class="form-check-label" for="flexRadioDefault1">
                                                        Tidak
                                                    </label>
                                                </div>
                                                <div class="form-check mr-5 mt-1">
                                                    <input class="form-check-input" type="radio" name="flexRadioDefault" id="flexRadioDefault2" {{isset($animalId->death_date) ? 'checked' : '' }} >
                                                    <label class="form-check-label" for="flexRadioDefault2">
                                                        Ya
                                                    </label>
                                                </div>
                                                <div id="death_date" class="col-md-3">
                                                    <label>Tanggal Kematian</label>
                                                    <input type="date" class="form-control" name="death_date" placeholder="Masukkan tanggal kematian" value="{{isset($animalId->death_date) ? $animalId->death_date : '' }}">
                                                </div>
                                            </div>
                                            <div class="col-md-6 d-flex my-3">
                                                <div class="col-md-6" id="death_cause">
                                                    <textarea style="width:470px;" type="text" class="form-control" name="death_cause" placeholder="Masukkan penyebab kematian">{{isset($animalId->death_cause) ? $animalId->death_cause : '' }}</textarea>
                                                </div>
                                            </div>


                                        <div class="d-flex justify-content-start">
                                            <button type="submit" class="btn btn-success my-1 mr-2" name="addAnimal" value="adicionarAnimal">Simpan</button>
                                            <a class="btn btn-danger my-1" id="cancelEdit" name="cancelEdit" value="cancelEdit" style="color:white;" href="{{ route('animals.index')}}">Batal</a>

                                        </div>
                                    </div>
                            </form>


                            </div>



                                        <table id="datatable-buttons" class="table table-striped dt-responsive nowrap w-100">
                                            <thead>
                                                <tr>
                                                    <th>id</th>
                                                    <th>Nama</th>
                                                    <th>No. Chip</th>
                                                    <th>Jenis</th>
                                                    <th>Ukuran</th>
                                                    <th>Ras</th>
                                                    <th>Umur</th>
                                                    <th>Mati?</th>
                                                    <th>Aksi</th>
                                                </tr>
                                            </thead>

                                            <tbody>

                                                <tr>
                                                    <td>{{$animalId->id}}</td>

                                                    <td>{{$animalId->animal_name}}</td>

                                                    <td>{{$animalId->chip}}</td>

                                                    <td>{{$animalId->type}}</td>

                                                    <td>{{$animalId->size}}</td>

                                                    <td>{{$animalId->breed}}</td>

                                                    <td>{{$animalId->age}}</td>

                                                    @if($animalId->death_date)
                                                    <!-- <td>{{$animalId->death_date}}</td> -->
                                                    <td><span style='font-size:20px; color:green'>&#10004;</span></td>
                                                    @else
                                                    <td><span style='font-size:20px; color:red'>&#10006;</span></td>
                                                    @endif
                                                    <td class="d-flex justify-content-end">

                                                    <a href="{{ route('animals.edit', $animalId->id) }}" class="btn btn-warning mx-1" ><i class="fas fa-pencil-alt"></i></a>

                                                        <form action="{{ route('animals.destroy', $animalId->id)}}" method="POST"
                                                             onsubmit="return confirm('Apakah Anda yakin ingin menghapus hewan ini?');">

                                                            @csrf
                                                            @method('DELETE')

                                                            <button type="submit" class="btn btn-danger"><i class="fas fa-trash"></i></button>

                                                        </form>

                                                    </td>
                                                </tr>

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
            <!-- <script>
                $(document).ready(function() {
                $('#sort').DataTable( {
                    columnDefs: [
                    //"order": false,
                    { orderable: false, targets: 0 }
                    ].
                } );
            } );
            </script> -->

            <script>
                $('#death_date').hide();
                $('#death_cause').hide();

                $("#novoAnimal").click(function(e){
                    e.preventDefault();
                    if($('#formEditAnimal').is(':visible')){
                        $('#formEditAnimal').hide(100);
                    }
                    $("#formnovoAnimal").show(200);
                    $("#novoAnimal").hide(100);
                });

                $("#cancelNew").click(function(e){
                        e.preventDefault();
                        $("#formnovoAnimal").hide(200);
                        $("#novoAnimal").show(100);

                });

                    $("#deleteAnimal").click(function(e){
                        e.preventDefault();
                        $("#formEditAnimal").hide();
                        $("#formnovoAnimal").hide();

                });

                $(document).ready(function() {

                if($('#flexRadioDefault2').is(':checked')){

                        $('#death_date').show(100);
                        $('#death_date input').attr("required",true);
                        //$('#death_date input').val(today);
                        $('#death_cause').show(100);
                        $('#death_cause textarea').attr("required",true);
                    }

                $("#flexRadioDefault2").on( "change", function() {

                    if($('#flexRadioDefault2').is(':checked')){
                        //console.log('aki')
                        $('#death_date').show(100);
                        $('#death_date input').attr("required",true);
                        var now = new Date();
                        var today = new Date().toISOString().substr(0, 10);
                        $('#death_date input').val(today);
                        $('#death_cause').show(100);
                        $('#death_cause textarea').attr("required",true);
                    }
                });
                $("#flexRadioDefault1").on( "change", function() {

                    if($('#flexRadioDefault1').is(':checked')){
                        console.log('aki')
                        $('#death_date').hide(100);
                        $('#death_date input').removeAttr("required").val('');
                        $('#death_cause').hide(100);
                        $('#death_cause textarea').removeAttr("required").val('');
                    }
                });
            })
            </script>

@endsection
