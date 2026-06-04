<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <link href="{{ asset('css/app.css') }}" rel="stylesheet">
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:opsz,wght,FILL,GRAD@20..48,100..700,0..1,-50..200" />
    <title>Beranda</title>

</head>

<body class="bg-gray-200">
    <div>
        <a id="back-to-top" href="#" class="hidden w-12 h-12 bg-green-500 p-2 fixed flex items-center justify-center right-6 bottom-6 rounded text-white z-30 hover:bg-green-600">
            <span class="material-symbols-outlined">
                arrow_upward
            </span>
        </a>
    </div>
    <header class="w-100 min-w-full fixed z-50">
        <div id="top-bar" class="bg-lime-600 text-white w-100 p-5 flex items-center justify-center transition-transform duration-300">
            <div class="container  mx-auto px-4 sm:px-6 lg:px-8 max-w-screen-xl">
                <div class="flex flex-row items-center gap-10 justify-between">
                    <div class="flex flex-row items-center gap-10 text-sm">
                        <div class="flex gap-2 ">
                            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" class="feather feather-map-pin">
                                <path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0 1 18 0z"></path>
                                <circle cx="12" cy="10" r="3"></circle>
                            </svg>
                            "Estrada do teste, Volta Redonda, RJ"
                        </div>
                        <div class="flex gap-2 ">
                            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" class="feather feather-mail">
                                <path d="M4 4h16c1.1 0 2 .9 2 2v12c0 1.1-.9 2-2 2H4c-1.1 0-2-.9-2-2V6c0-1.1.9-2 2-2z"></path>
                                <polyline points="22,6 12,13 2,6"></polyline>
                            </svg>
                            <a href="mailto:lucasporfirioa@gmail.com">lucasporfirioa@gmail.com</a>
                        </div>
                        <div class="flex gap-2 ">
                            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" class="feather feather-smartphone">
                                <rect x="5" y="2" width="14" height="20" rx="2" ry="2"></rect>
                                <line x1="12" y1="18" x2="12.01" y2="18"></line>
                            </svg>
                            <a href="tel:(24)998824755">(24) 99882-4755</a>
                        </div>
                    </div>
                    <div class="md:flex md:flex-nowrap md:items-stretch md:w-auto md:max-w-full">
                        <div class="flex gap-10">
                            <a href="{{route('login')}}">Login </a>
                            <div class="flex gap-2">
                                <span>Media Sosial </span>
                                <a target="_blank" href="https://www.facebook.com/lucas.porfirio.908">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" class="feather feather-facebook">
                                        <path d="M18 2h-3a5 5 0 0 0-5 5v3H7v4h3v8h4v-8h3l1-4h-4V7a1 1 0 0 1 1-1h3z"></path>
                                    </svg>
                                </a>
                                <a target="_blank" href="https://www.instagram.com/mr.porfirio/">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" class="feather feather-instagram">
                                        <rect x="2" y="2" width="20" height="20" rx="5" ry="5"></rect>
                                        <path d="M16 11.37A4 4 0 1 1 12.63 8 4 4 0 0 1 16 11.37z"></path>
                                        <line x1="17.5" y1="6.5" x2="17.51" y2="6.5"></line>
                                    </svg>
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        
        <nav id="nav-bar" class="bg-lime-600/50 text-slate-500 w-100 p-5 text-white flex items-center justify-center ">
            <div class="container mx-auto px-4 sm:px-6 lg:px-8 max-w-screen-xl">
                <div class="flex items-center justify-between mx-auto" style="gap: 1.5rem;">
                    <div>
                        <img src="{{url('cuidar_files/logo.png')}}" alt="Logo" style="height: 65px; width: auto; object-fit: contain;">
                    </div>
                    <div class="flex items-center content-center ">
                        <ul class="flex text-base font-bold items-center justify-center m-0 p-0" style="gap: 25px;">
                            <li><a href="#" class="hover:text-green-300 transition" style="text-decoration: none;">Beranda</a></li>
                            <li><a href="#" class="hover:text-green-300 transition" style="text-decoration: none;">Tentang Kami</a></li>
                            <li><a href="#" class="hover:text-green-300 transition" style="text-decoration: none;">Adopsi</a></li>
                            <li><a href="#" class="hover:text-green-300 transition" style="text-decoration: none;">Layanan</a></li>
                            <li><a href="#" class="hover:text-green-300 transition" style="text-decoration: none;">Blog</a></li>
                            <li><a href="#" class="hover:text-green-300 transition" style="text-decoration: none;">Kontak</a></li>
                        </ul>
                    </div>
                    <div>
                        <button class="text-sm font-bold bg-lime-500 rounded hover:brightness-105" style="border: none; padding: 15px 30px;">LIHAT LAYANAN</button>
                    </div>
                </div>
            </div>
        </nav>
    </header>

    <section class="min-w-screen min-h-screen z-10">
        <div class="p-0 relative">
            <img src="{{url('cuidar_files/banner1.png')}}" class="min-w-full max-h-screen absolute top-0 left-0" style="object-fit: cover;" />
            <div class="absolute flex flex-col z-10 gap-8" style="left: 450px; top: 250px; max-width: 700px;">
                <h1 class="flex flex-col text-white gap-6">
                    <span class="font-sans font-bold text-2xl">Perawatan Medis Hewan</span>
                    <span class="font-sans font-black text-6xl" style="line-height: 1.1;">Penyelamatan, Perawatan, dan Promosi Adopsi Bertanggung Jawab</span>
                </h1>
                <div class="flex text-white items-center gap-10 font-sans font-bold mt-2">
                    <a href="#" class="py-4 px-8 bg-green-700 uppercase flex flex-col items-center justify-center hover:opacity-75 rounded" style="text-decoration: none; transition: 0.3s;">
                        <span>Hubungi Kami</span>
                    </a>
                    <span class="text-xl">(24) 99882-4755</span>
                </div>
            </div>
        </div>
    </section>

    <main class="z-20">
        <section class="pt-[150px] pb-[250px]">
            <div class="container  mx-auto px-4 sm:px-6 lg:px-8 max-w-screen-xl">
                <div class="grid grid-cols-1 lg:grid-cols-2 gap-8">
                    <div class="col-span-1">
                        <img src="{{url('cuidar_files/home_welcome.png')}}" alt="">
                    </div>
                    <div class="col-span-1 w-100">
                        <h1 class="text-4xl lg:text-5xl font-extrabold mb-4 flex flex-col font-sans gap-2">
                            <small class="text-sm text-black">Kualitas &amp; Pengalaman</small>
                            <span class="text-green-700">Selamat datang di <span class="text-green-500">CUIDAR</span></span>
                        </h1>

                        <p class="mb-6 font-sans w-10/12 text-lg font-medium">
                            CUIDAR lahir dengan tujuan menjadi perusahaan yang berkelanjutan dan solid untuk mempromosikan perawatan bagi hewan terlantar yang memiliki sedikit harapan. Kami memahami bahwa hewan yang ditelantarkan dan/atau tanpa pemilik dapat memperburuk masalah kesehatan masyarakat dan menyebabkan berbagai jenis kecelakaan. Oleh karena itu, kami berinisiatif mendirikan CUIDAR agar individu, perusahaan, dan lembaga pemerintah memiliki pihak yang dapat diandalkan saat dibutuhkan.
                        </p>

                        <ul class="list-inside mb-6 text-lg font-semibold py-5">
                            <li class="my-3 flex items-center"><span class="material-symbols-outlined mr-3">pets</span>Kami memiliki area seluas lebih dari 3 ribu meter persegi</li>
                            <li class="my-3 flex items-center"><span class="material-symbols-outlined mr-3">pets</span>Struktur fisik yang terus berkembang</li>
                            <li class="my-3 flex items-center"><span class="material-symbols-outlined mr-3">pets</span>Profesional yang berdedikasi merawat 7 hari seminggu</li>
                        </ul>

                        <a href="#" class="bg-lime-800 text-white py-4 px-8 rounded-full inline-block transition duration-300 hover:brightness-110">Hubungi kami sekarang</a>
                    </div>
                </div>
            </div>
        </section>

        <section class="pb-[100px] bg-lime-800">
            <div class="container  mx-auto px-4 sm:px-6 lg:px-8 max-w-screen-xl">
                <div class="mx-0 rounded ">
                    <div class="grid grid-cols-1 lg:grid-cols-3 gap-0 relative -top-[150px]">
                        <div class="col-span-1 lg:col-span-1 ">
                            <div class="relative py-4 overflow-hidden">
                                <img src="{{url('cuidar_files/cuidamos.png')}}" alt="" class="flex w-full rounded-l">
                                <div class="text-white before:rounded-l gradient-bg-green font-bold flex flex-col items-center justify-end absolute text-center top-0 left-0 bottom-8 w-full h-full z-[1] text-white pb-6 before:absolute before:content-[''] before:left-0 before:top-0 before:h-full before:w-full before:-z-[1] before:w-full before:h-full before:object-contain">
                                    <span class="material-symbols-outlined mr-3">pets</span>
                                    <h3 class="text-4xl font-extrabold font-sans my-5">Kami merawat</h3>
                                    <div>Klinik terjangkau untuk hewan besar dan kecil</div>
                                </div>
                            </div>
                        </div>
                        <div class="col-span-1 lg:col-span-1">
                            <div class="relative py-4 overflow-hidden">
                                <img src="{{url('cuidar_files/abrigamos.png')}}" alt="" class="flex w-full">
                                <div class="text-white gradient-bg-orange font-bold flex flex-col items-center justify-end absolute text-center top-0 left-0 bottom-8 w-full h-full z-[1] text-white pb-6 before:absolute before:content-[''] before:left-0 before:top-0 before:h-full before:w-full before:-z-[1] before:w-full before:h-full before:object-contain">
                                    <span class="material-symbols-outlined mr-3">pets</span>
                                    <h3 class="text-4xl font-extrabold font-sans my-5">Kami menampung</h3>
                                    <div>Penampungan swasta dengan bantuan dokter hewan</div>
                                </div>
                            </div>
                        </div>
                        <div class="col-span-1 lg:col-span-1">
                            <div class="relative py-4 overflow-hidden">
                                <img src="{{url('cuidar_files/adote.png')}}" alt="" class="flex w-full rounded-r">
                                <div class="text-white before:rounded-r gradient-bg-blue font-bold flex flex-col items-center justify-end absolute text-center top-0 left-0 bottom-8 w-full h-full z-[1] text-white pb-6 before:absolute before:content-[''] before:left-0 before:top-0 before:h-full before:w-full before:-z-[1] before:w-full before:h-full before:object-contain">
                                    <span class="material-symbols-outlined mr-3">pets</span>
                                    <h3 class="text-4xl font-extrabold font-sans my-5">Jangan beli! Adopsi!</h3>
                                    <div>Saat Anda mengadopsi, perasaannya menjadi jauh lebih bermakna</div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="flex items-center justify-center -mt-20 mx-20">
                    <div class="mx-auto text-center text-white text-xl">
                        <p>Cuidar tidak menerima hewan secara gratis. Semua hewan yang kami selamatkan berasal dari kesepakatan yang dijalin dengan berbagai perusahaan dan lembaga publik yang menggunakan layanan kami untuk meminimalkan masalah penelantaran dan penganiayaan hewan.</p>
                        <div class="mt-20">
                            <a href="#" class="rounded-full border-white border-2 border-solid py-3 px-6 hover:opacity-75">HUBUNGI KAMI</a>
                        </div>
                    </div>
                </div>
            </div>
        </section>
        <section class="py-[150px]">
            <div class="container  mx-auto px-4 sm:px-6 lg:px-8 max-w-screen-xl flex flex-col items-center">
                <div class="">
                    <h1 class="text-4xl lg:text-5xl font-extrabold mb-4 flex flex-col font-sans gap-2 items-center justify-center">
                        <small class="text-sm text-black">Apa Yang Bisa Kami Lakukan Untuk Anda?</small>
                        <span class="text-green-700">Perawatan <span class="text-green-500">Hewan</span></span>
                    </h1>
                </div>
                <div class="grid grid-cols-1 xl:grid-cols-2 gap-8 mt-10">
                    <div class="bg-white px-16 py-12 rounded shadow-md">
                        <div class="flex items-center gap-4">
                            <img src="{{url('cuidar_files/serv-veterinario.png')}}" />
                            <div>
                                <h1 class="text-2xl text-green-500 font-sans font-bold">Perawatan medis hewan</h1>
                                <p class="text-md font-sans font-semibold text-gray-600 ">Kami memiliki tenaga profesional terlatih yang siap melayani secara penuh waktu. Semua perawatan dilakukan dengan profesionalisme tinggi dan dengan harga yang terjangkau.</p>
                            </div>
                        </div>
                    </div>
                    <div class="bg-white px-16 py-12 rounded shadow-md">
                        <div class="flex items-center gap-4">
                            <img src="{{url('cuidar_files/serv-vacinacao.png')}}" />
                            <div>
                                <h1 class="text-2xl text-green-500 font-sans font-bold">Vaksinasi</h1>
                                <p class="text-md font-sans font-semibold text-gray-600 ">Profesional kami dapat memvaksinasi hewan peliharaan Anda di klinik kami maupun di rumah, sesuai dengan kenyamanan dan preferensi Anda.</p>
                            </div>
                        </div>
                    </div>

                    <div class="bg-white px-16 py-12 rounded shadow-md">
                        <div class="flex items-center gap-4">
                            <img src="{{url('cuidar_files/serv-castracao.png')}}" />
                            <div>
                                <h1 class="text-2xl text-green-500 font-sans font-bold">Sterilisasi</h1>
                                <p class="text-md font-sans font-semibold text-gray-600 ">Kami melakukan sterilisasi anjing dan kucing dengan harga terjangkau sehingga orang-orang dengan daya beli lebih rendah juga dapat merawat hewan peliharaan mereka dengan baik.</p>
                            </div>
                        </div>
                    </div>
                    <div class="bg-white px-16 py-12 rounded shadow-md">
                        <div class="flex items-center gap-4">
                            <img src="{{url('cuidar_files/serv-levatras.png')}}" />
                            <div>
                                <h1 class="text-2xl text-green-500 font-sans font-bold">Antar Jemput (Delivery)</h1>
                                <p class="text-md font-sans font-semibold text-gray-600 ">Kami memiliki kendaraan sendiri untuk menjemput hewan peliharaan Anda guna mendapatkan perawatan di klinik kami, kami juga melayani konsultasi dan vaksinasi di rumah. Silakan konsultasikan dengan tim kami.</p>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="mt-20">
                    <a href="#" class="rounded-full text-green-700 font-semibold border-green-700 border-2 border-solid py-4 px-8 hover:bg-green-700 hover:text-white transition duration-200">LIHAT SEMUA LAYANAN</a>
                </div>
            </div>
        </section>
        <section class="py-[250px]">
            <div class="container  mx-auto px-4 sm:px-6 lg:px-8 max-w-screen-xl flex flex-col items-center">
                <div class="">
                    <h1 class="text-4xl lg:text-5xl font-extrabold mb-4 flex flex-col font-sans gap-2 items-center justify-center">
                        <small class="text-sm text-black">Tim &amp; Mitra Kami</small>
                        <span class="text-green-700">Mereka yang membuat <span class="text-green-500">perbedaan</span></span>
                    </h1>
                </div>
                <div class="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-3 gap-8 mt-10">
                    <div class="bg-white px-8 py-12 rounded shadow-md">
                        <div class="flex flex-col justify-center items-center gap-4 ">
                            <img src="{{url('cuidar_files/equipe3.jpg')}}" class="rounded" />
                            <div class="flex flex-col items-center relative justify-center after:content-[''] after:absolute after:-bottom-4 after:left-[50%] after:h-[1px] after:w-10 after:bg-gray-300 after:transform after:translate-x-[-50%]">
                                <h1 class="text-2xl text-green-500 font-sans font-bold">Dr. Lucas</h1>
                                <p class="text-md font-sans font-semibold text-gray-600 ">Dokter Hewan</p>
                            </div>
                        </div>
                    </div>
                    <div class="bg-white px-8 py-12 rounded shadow-md">
                        <div class="flex flex-col justify-center items-center gap-4">
                            <img src="{{url('cuidar_files/equipe2.jpg')}}" class="rounded" />
                            <div class="flex flex-col items-center  relative justify-center after:content-[''] after:absolute after:-bottom-4 after:left-[50%] after:h-[1px] after:w-10 after:bg-gray-300 after:transform after:translate-x-[-50%]">
                                <h1 class="text-2xl text-green-500 font-sans font-bold">Dra. Lorem</h1>
                                <p class="text-md font-sans font-semibold text-gray-600 ">Dokter Hewan</p>
                            </div>
                        </div>
                    </div>
                    <div class="bg-white px-8 py-12 rounded shadow-md">
                        <div class="flex flex-col justify-center items-center gap-4">
                            <img src="{{url('cuidar_files/equipe6.jpg')}}" class="rounded" />
                            <div class="flex flex-col items-center  relative justify-center after:content-[''] after:absolute after:-bottom-4 after:left-[50%] after:h-[1px] after:w-10 after:bg-gray-300 after:transform after:translate-x-[-50%]">
                                <h1 class="text-2xl text-green-500 font-sans font-bold">Ipsum</h1>
                                <p class="text-md font-sans font-semibold text-gray-600 ">Perawat / Pengasuh</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>
        <footer class="pt-[150px] pb-64 bg-lime-800 relative">
            <div class="container mx-auto px-4 sm:px-6 lg:px-8 max-w-screen-xl">
                <div class="mx-0 rounded">
                    <div class="flex w-full gap-2  relative -top-[250px] rounded bg-gray-100">
                        <div class="flex gap-5 items-center justify-center">
                            <img src="{{url('cuidar_files/entreemcontato.png')}}" alt="" class="rounded-l">
                            <div class="flex gap-5">
                                <div class="flex items-center justify-center bg-green-700 rounded-full text-white w-24 h-24 min-w-[96px] min-h-[96px]">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" class="feather feather-headphones">
                                        <path d="M3 18v-6a9 9 0 0 1 18 0v6"></path>
                                        <path d="M21 19a2 2 0 0 1-2 2h-1a2 2 0 0 1-2-2v-3a2 2 0 0 1 2-2h3zM3 19a2 2 0 0 0 2 2h1a2 2 0 0 0 2-2v-3a2 2 0 0 0-2-2H3z"></path>
                                    </svg>
                                </div>
                                <div class="flex flex-col gap-3 ml-3">
                                    <h1 class="text-3xl text-green-700 font-sans font-bold">Apakah Anda membutuhkan layanan kami?<span class="text-green-500"> Hubungi kami: (24) 99882-4755</span></h1>
                                    <p class="text-md font-sans font-semibold text-gray-600 ">Jika Anda membutuhkan klarifikasi tentang layanan kami atau bagaimana cara kami beroperasi, kami sepenuhnya siap membantu Anda. Andalkan kami kapan saja.</p>
                                </div>

                            </div>
                        </div>
                    </div>
                </div>
                <div class="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-3 gap-20 -mt-[150px]">
                    <div class="col-span-1 lg:col-span-1">
                        <div class="flex flex-col ">
                            <h1 class="text-white font-sans font-bold text-2xl mb-8 relative after:absolute after:content-[''] after:-top-[20px] after:left-0 after:h-[1px] after:w-10 after:bg-gray-50">Tentang CUIDAR</h1>
                            <p class="text-gray-100 font-sans font-medium text-lg">CUIDAR adalah perusahaan yang bertujuan untuk mempromosikan kesejahteraan sosial dan hewan melalui penyediaan layanan kedokteran hewan dan promosi kesehatan dengan penuh keunggulan, dengan fokus sebagai klinik hewan yang terjangkau dan penolong hewan terlantar.</p>
                        </div>
                    </div>
                    <div class="col-span-1 lg:col-span-1">
                        <div class="flex flex-col ">
                            <h1 class="text-white font-sans font-bold text-2xl mb-8 relative after:absolute after:content-[''] after:-top-[20px] after:left-0 after:h-[1px] after:w-10 after:bg-gray-50">Menu</h1>
                            <div>
                                <ul class="text-gray-100 font-sans font-semibold flex flex-col gap-4">
                                    <li>
                                        <a href="#" class="flex items-center">
                                            <span class="material-symbols-outlined text-green-500">
                                                navigate_next
                                            </span>
                                            Tentang Kami
                                        </a>
                                    </li>
                                    <li>
                                        <a class="flex items-center" href="#">
                                            <span class="material-symbols-outlined text-green-500">
                                                navigate_next
                                            </span>
                                            Adopsi
                                        </a>
                                    </li>
                                    <li>
                                        <a class="flex items-center" href="#">
                                            <span class="material-symbols-outlined text-green-500">
                                                navigate_next
                                            </span>
                                            Layanan
                                        </a>

                                    </li>
                                    <li>
                                        <a class="flex items-center" href="#">
                                            <span class="material-symbols-outlined text-green-500">
                                                navigate_next
                                            </span>
                                            Blog
                                        </a>

                                    </li>
                                    <li>
                                        <a class="flex items-center" href="#">
                                            <span class="material-symbols-outlined text-green-500">
                                                navigate_next
                                            </span>
                                            Kontak
                                        </a>
                                    </li>
                                </ul>
                            </div>
                        </div>
                    </div>
                    <div class="col-span-1 lg:col-span-1">
                        <div class="flex flex-col ">
                            <h1 class="text-white font-sans font-bold text-2xl mb-8 relative after:absolute after:content-[''] after:-top-[20px] after:left-0 after:h-[1px] after:w-10 after:bg-gray-50">Jam Operasional</h1>
                            <p class="text-gray-100 font-sans font-medium text-lg">Kami menerima keadaan darurat dari pelanggan aktif 24 jam sehari, dan perawatan untuk hewan di penampungan berlangsung 7 hari seminggu. Layanan untuk masyarakat umum beroperasi pada jam-jam berikut:</p>
                            <div>
                                <ul class="text-gray-100 mt-8">
                                    <li class="pb-3 flex items-center justify-between">
                                        <span class="text-green-500 font-bold">Sen - Jum:</span>
                                        <span class="border-b-2 border-dashed min-w-[135px] text-right">08:00 sampai 18:00</span>
                                    </li>
                                    <li class="pb-3 flex items-center justify-between">
                                        <span class="text-green-500 font-bold">Sabtu:</span>
                                        <span class="border-b-2 border-dashed min-w-[135px] text-right">08:00 sampai 12:00</span>
                                    </li>
                                    <li class="pb-3 flex items-center justify-between">
                                        <span class="text-green-500 font-bold">Minggu:</span>
                                        <span class="border-b-2 border-dashed min-w-[135px] text-right">Tutup</span>
                                    </li>

                                </ul>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="mt-20 text-white font-sans font-bold bg-lime-700 absolute bottom-0 w-full py-10">
                <div class="container mx-auto px-4 sm:px-6 lg:px-8 max-w-screen-xl">
                    <div class="relative">
                        <div class="doggo absolute bottom-2 z-[1] ">
                            <img src="{{url('cuidar_files/final_dog.png')}}" class="transform scale-150" />
                        </div>
                        <div class="pl-[300px] flex justify-between">
                            <div>
                                <span>Copyright 2023 <span class="text-green-500">CUIDAR</span> Hak Cipta Dilindungi Undang-Undang.</span>
                            </div>
                            <div>
                                <span>Dikembangkan oleh <a href="https://porfiriodev.vercel.app" target="_blank" class="text-green-500">Porfírio Dev</a></span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </footer>
    </main>
    <script>
        const topbar = document.getElementById("top-bar");
        const backToTopBtn = document.getElementById("back-to-top");
        window.addEventListener("scroll", function() {
            if (!topbar.classList.contains("hidden") && window.scrollY >= 80) {
                topbar.classList.add("hidden");
            } else if (topbar.classList.contains("hidden") && window.scrollY < 80) {
                topbar.classList.remove("hidden");
            }

            if (backToTopBtn.classList.contains("hidden") && window.scrollY >= 160) {
                backToTopBtn.classList.remove("hidden");
            } else if (!backToTopBtn.classList.contains("hidden") && window.scrollY < 160) {
                backToTopBtn.classList.add("hidden");
            }
        });
    </script>
</body>

</html>
