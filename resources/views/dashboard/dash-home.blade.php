@extends('layouts.dashboard')

@section('title', 'Dashboard')

@section('dash-body')


           <!-- ============================================================== -->
            <!-- Start Page Content here -->
            <!-- ============================================================== -->
            <style>
                img[random]{
                    width: 40%;
                    float: right;
                    box-shadow: 0 0 10px 5px rgb(0,0,0,.1);
                    display: none;
                }
                .randomImg {
                    display: block!important;
                }
            </style>
            <div class="content-page">
                <div class="content">

                    <!-- Start Content-->
                    <div class="container-fluid">

                        <!-- start page title -->
                        <div class="row">
                            <div class="col-12">
                                    <h4 class="page-title mt-4">Panel Administratif</h4>
                                </div>
                            </div>
                        </div>
                        <!-- end page title -->


                        <!-- end row -->
                        <link href="{{url('assets/dashboard/libs/datatables.net-bs4/css/dataTables.bootstrap4.min.css')}}" rel="stylesheet" type="text/css" />
        <link href="{{url('assets/dashboard/libs/datatables.net-responsive-bs4/css/responsive.bootstrap4.min.css')}}" rel="stylesheet" type="text/css" />
        <link href="{{url('assets/dashboard/libs/datatables.net-buttons-bs4/css/buttons.bootstrap4.min.css')}}" rel="stylesheet" type="text/css" />
        <link href="{{url('assets/dashboard/libs/datatables.net-select-bs4/css/select.bootstrap4.min.css')}}" rel="stylesheet" type="text/css" />
        <link href="{{url('assets/css/estilo.css')}}" rel="stylesheet" type="text/css" />
        <script src="{{url('assets/dashboard/libs/pdfmake/build/pdfmake.min.js')}}"></script>
        <script src="{{url('assets/dashboard/libs/pdfmake/build/vfs_fonts.js')}}"></script>

                    <div class="card-body">
                        <div class="apresentacao">
                            <h1 style="font-size: 25px;">Selamat datang!, {{Auth::user()->name}} kepada panel administrasi Cuidar</h1>
                            <p>Ini adalah <strong>panel administratif</strong> milik kita, di sini Anda dapat memilih opsi yang Anda inginkan langsung di sisi tersebut. <br/>Pilih dan jalankan fungsi-fungsi yang akan membantu Anda selama rutinitas kerja Anda dengan mudah!</p>
                        </div>

                        <img random="1" src="{{url('assets/dashboard/images/home/1.png')}}"/>
                        <img random="2" src="{{url('assets/dashboard/images/home/2.png')}}" />
                        <img random="3" style="width: 30%;" src="{{url('assets/dashboard/images/home/3.jpg')}}"/>
                        <img random="4" src="{{url('assets/dashboard/images/home/4.png')}}"/>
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

            <script>
                let random = Math.floor(Math.random() * 4 + 1)
                document.querySelector(`img[random='${random}']`).classList.add('randomImg')
            </script>


@endsection
