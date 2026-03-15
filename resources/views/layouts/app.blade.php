<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <!-- CSRF Token -->
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ config('app.name') }}</title>

    
  <!-- Favicons -->
  <link href="{{asset('assets/img/logo/favicon-32x32.png')}}" rel="icon">
  <link href="{{asset('assets/img/apple-touch-icon.png')}}" rel="apple-touch-icon">

  <!-- Google Fonts -->
  <link href="https://fonts.gstatic.com" rel="preconnect">
  <link href="https://fonts.googleapis.com/css?family=Open+Sans:300,300i,400,400i,600,600i,700,700i|Nunito:300,300i,400,400i,600,600i,700,700i|Poppins:300,300i,400,400i,500,500i,600,600i,700,700i" rel="stylesheet">

  <!-- Vendor CSS Files -->
  <link href="{{asset('assets/vendor/bootstrap/css/bootstrap.min.css')}}" rel="stylesheet">
  <link href="{{asset('assets/vendor/bootstrap-icons/bootstrap-icons.css')}}" rel="stylesheet">
  <link href="{{asset('assets/vendor/boxicons/css/boxicons.min.css')}}" rel="stylesheet">
  <link href="{{asset('assets/vendor/quill/quill.snow.css')}}" rel="stylesheet">
  <link href="{{asset('assets/vendor/quill/quill.bubble.css')}}" rel="stylesheet">
  <link href="{{asset('assets/vendor/remixicon/remixicon.css')}}" rel="stylesheet">

  <!-- Template Main CSS File -->
  <link href="{{asset('assets/css/style.css')}}" rel="stylesheet">


  {{-- JQuery --}}
  <script src="{{asset('assets/vendor/jquery/jquery.min.js')}}"></script>
  

  {{-- DataTable --}}
  <link rel="stylesheet" href="{{asset('assets/vendor/simple-datatables/dataTables.bootstrap5.min.css')}}" />
  <script src="{{asset('assets/vendor/simple-datatables/dataTables.min.js')}}"></script>
  <script src="{{asset('assets/vendor/simple-datatables/dataTables.bootstrap5.min.js')}}"></script>
  
  {{-- SweetAlert2 --}}
  <script src="{{asset('assets/vendor/sweetalert/sweetalert2@11.js')}}"></script>
  
 <style>
   @font-face{
  font-family: 'NotoSerifLao-Regular';
  src: url("{{asset('assets/font/NotoSerifLao-Regular.ttf')}}");
}
*{
  font-family:'Times New Roman', 'NotoSerifLao-Regular';
}

 </style>
</head>
<body class="
{{ request()->routeIs('create-emp') ? 'toggle-sidebar':'' }}
{{ request()->routeIs('edit-emp') ? 'toggle-sidebar':'' }}
  ">
    



  <!-- ======= ສ່ວນຫົວຂອງເວັບ ======= -->
  <header id="header" class="header fixed-top d-flex align-items-center">

    <div class="d-flex align-items-center justify-content-between">
      <a href="{{ route('index')}}" class="logo d-flex align-items-center">
        <img src="{{asset('assets/img/logo/Police-logo.png')}}" alt="logo">
        <span class="d-none d-lg-block text-dark" style="font-size: 16px; font-family:'Times New Roman', 'NotoSerifLao-Regular';">ລະບົບຄຸ້ມຄອງຂໍ້ມູນພະນັກງານກົມສື່ສານ</span>
      </a>
      <i class="bi bi-list toggle-sidebar-btn text-dark"></i>
    </div><!-- End Logo -->

    

    <nav class="header-nav ms-auto">
      <ul class="d-flex align-items-center">

       
        <li class="nav-item dropdown pe-3">

          <a class="nav-link nav-profile d-flex align-items-center pe-0" href="#" data-bs-toggle="dropdown">
            <img src="{{asset('assets/img/'.auth()->user()->emp->image)}}" alt="Profile" class="rounded-circle">
            <span class="d-none d-md-block dropdown-toggle ps-2 text-dark">{{ auth()->user()->emp->flname }}</span>
          </a><!-- End Profile Iamge Icon -->

          <ul class="dropdown-menu dropdown-menu-end dropdown-menu-arrow profile">
            

            <li>
              <a class="dropdown-item d-flex align-items-center" href="{{route('profile',auth()->user()->id)}}">
                <i class="bi bi-person"></i>
                <span>ໂປຣໄຟລ໌</span>
              </a>
            </li>
            <li>
              <hr class="dropdown-divider">
            </li>

            <li>
              <a class="dropdown-item d-flex align-items-center" href="{{ route('logout') }}">
                <i class="bi bi-box-arrow-right"></i>
                <span>ອອກຈາກລະບົບ</span>
              </a>
            </li>

          </ul><!-- End Profile Dropdown Items -->
        </li><!-- End Profile Nav -->

      </ul>
    </nav><!-- End Icons Navigation -->

  </header>
  <!-- ຈົບສ່ວນຫົວເວັບ -->


  <!-- ======= ສ່ວນປຸ່ມເມນູດ້ານຂ້າງ ======= -->
  <aside id="sidebar" class="sidebar">
    @if(auth()->user()->role == 'admin' || auth()->user()->role == 'director' || auth()->user()->role == 'user')
    <ul class="sidebar-nav" id="sidebar-nav">
      <li class="nav-item">
        <a class="nav-link 
          {{ request()->routeIs('index-dep') ? 'collapsed':'' }}
          {{ request()->routeIs('index-unit') ? 'collapsed':'' }}
          {{ request()->routeIs('index-rank') ? 'collapsed':'' }}
          {{ request()->routeIs('index-pop') ? 'collapsed':'' }}
          {{ request()->routeIs('index-pol') ? 'collapsed':'' }}
          {{ request()->routeIs('index-user') ? 'collapsed':'' }}

          {{ request()->routeIs('index-emp') ? 'collapsed':'' }}
          {{ request()->routeIs('create-emp') ? 'collapsed':'' }}
          {{ request()->routeIs('edit-emp') ? 'collapsed':'' }}
          {{ request()->routeIs('index-child') ? 'collapsed':'' }}
          {{ request()->routeIs('index-huswi') ? 'collapsed':'' }}
          {{ request()->routeIs('index-empstud') ? 'collapsed':'' }}
          {{ request()->routeIs('index-uprank') ? 'collapsed':'' }}
          {{ request()->routeIs('index-empofur') ? 'collapsed':'' }}
          {{ request()->routeIs('index-empmove') ? 'collapsed':'' }}

          {{ request()->routeIs('rpempstht') ? 'collapsed':'' }}
          {{ request()->routeIs('rpcwstht') ? 'collapsed':'' }}
          {{ request()->routeIs('rpallemp') ? 'collapsed':'' }}
          {{ request()->routeIs('rpdepemp') ? 'collapsed':'' }}
          {{ request()->routeIs('rphistory') ? 'collapsed':'' }}
          {{ request()->routeIs('rpstudy') ? 'collapsed':'' }}
          {{ request()->routeIs('rprdoffer') ? 'collapsed':'' }}
          {{ request()->routeIs('rpoffer') ? 'collapsed':'' }}
          {{ request()->routeIs('rpuprank') ? 'collapsed':'' }}
          {{ request()->routeIs('rpnuprank') ? 'collapsed':'' }}
          {{ request()->routeIs('rpmove') ? 'collapsed':'' }}

          {{ request()->routeIs('profile') ? 'collapsed':'' }}
          " href="{{route('index')}}">
          <i class="bi bi-grid"></i>
          <span>ໜ້າຫຼັກ</span>
        </a>
      </li><!-- End Dashboard Nav -->
      
      @if(auth()->user()->role == 'admin' || auth()->user()->role == 'director')
      <li class="nav-item">
        <a class="nav-link 
          {{ request()->routeIs('index') ? 'collapsed':'' }}

          {{ request()->routeIs('profile') ? 'collapsed':'' }}

          {{ request()->routeIs('index-emp') ? 'collapsed':'' }}
          {{ request()->routeIs('create-emp') ? 'collapsed':'' }}
          {{ request()->routeIs('edit-emp') ? 'collapsed':'' }}
          {{ request()->routeIs('index-child') ? 'collapsed':'' }}
          {{ request()->routeIs('index-huswi') ? 'collapsed':'' }}
          {{ request()->routeIs('index-empstud') ? 'collapsed':'' }}
          {{ request()->routeIs('index-uprank') ? 'collapsed':'' }}
          {{ request()->routeIs('index-empofur') ? 'collapsed':'' }}
          {{ request()->routeIs('index-empmove') ? 'collapsed':'' }}
          
          {{ request()->routeIs('rpempstht') ? 'collapsed':'' }}
          {{ request()->routeIs('rpcwstht') ? 'collapsed':'' }}
          {{ request()->routeIs('rpallemp') ? 'collapsed':'' }}
          {{ request()->routeIs('rpdepemp') ? 'collapsed':'' }}
          {{ request()->routeIs('rphistory') ? 'collapsed':'' }}
          {{ request()->routeIs('rpstudy') ? 'collapsed':'' }}
          {{ request()->routeIs('rprdoffer') ? 'collapsed':'' }}
          {{ request()->routeIs('rpoffer') ? 'collapsed':'' }}
          {{ request()->routeIs('rpuprank') ? 'collapsed':'' }}
          {{ request()->routeIs('rpnuprank') ? 'collapsed':'' }}
          {{ request()->routeIs('rpmove') ? 'collapsed':'' }}
          " data-bs-target="#components-nav" data-bs-toggle="collapse" href="#">
          <i class="bi bi-menu-button-wide"></i><span>ຈັດການຂໍ້ມູນພື້ນຖານ</span><i class="bi bi-chevron-down ms-auto"></i>
        </a>
        <ul id="components-nav" class="nav-content collapse 
          {{ request()->routeIs('index-dep') ? 'show':'' }}
          {{ request()->routeIs('index-unit') ? 'show':'' }}
          {{ request()->routeIs('index-rank') ? 'show':'' }}
          {{ request()->routeIs('index-pop') ? 'show':'' }}
          {{ request()->routeIs('index-pol') ? 'show':'' }}
          {{ request()->routeIs('index-user') ? 'show':'' }}
          " data-bs-parent="#sidebar-nav">
          <li>
            <a href="{{route('index-dep')}}" class="
            {{ request()->routeIs('index-dep') ? 'active':'' }}
            ">
            <i class="bi bi-circle"></i><span>ພະແນກ</span>
          </a>
        </li>
          <li>
            <a href="{{ route('index-unit') }}" class="
            {{ request()->routeIs('index-unit') ? 'active':'' }}
            ">
              <i class="bi bi-circle"></i><span>ໜ່ວຍງານ</span>
            </a>
          </li>
          <li>
            <a href="{{ route('index-rank') }}" class="
            {{ request()->routeIs('index-rank') ? 'active':'' }}
            ">
              <i class="bi bi-circle"></i><span>ຊັ້ນ</span>
            </a>
          </li>
          <li>
            <a href="{{ route('index-pop') }}" class="
            {{ request()->routeIs('index-pop') ? 'active':'' }}
            ">
              <i class="bi bi-circle"></i><span>ຕຳແໜ່ງພັກ</span>
            </a>
          </li>
          <li>
            <a href="{{ route('index-pol') }}" class="
            {{ request()->routeIs('index-pol') ? 'active':'' }}
            ">
              <i class="bi bi-circle"></i><span>ຕຳແໜ່ງລັດ</span>
            </a>
          </li>
          <li>
            <a href="{{ route('index-user') }}" class="
            {{ request()->routeIs('index-user') ? 'active':'' }}
            ">
              <i class="bi bi-circle"></i><span>ຜູ້ໃຊ້ງານລະບົບ</span>
            </a>
          </li>
        </ul>
      </li><!-- End Components Nav -->
      @endif
      <li class="nav-item">
        <a class="nav-link 
          {{ request()->routeIs('index') ? 'collapsed':'' }}

          {{ request()->routeIs('profile') ? 'collapsed':'' }}
          
          {{ request()->routeIs('index-dep') ? 'collapsed':'' }}
          {{ request()->routeIs('index-unit') ? 'collapsed':'' }}
          {{ request()->routeIs('index-rank') ? 'collapsed':'' }}
          {{ request()->routeIs('index-pop') ? 'collapsed':'' }}
          {{ request()->routeIs('index-pol') ? 'collapsed':'' }}
          {{ request()->routeIs('index-user') ? 'collapsed':'' }}

          {{ request()->routeIs('rpempstht') ? 'collapsed':'' }}
          {{ request()->routeIs('rpcwstht') ? 'collapsed':'' }}
          {{ request()->routeIs('rpallemp') ? 'collapsed':'' }}
          {{ request()->routeIs('rpdepemp') ? 'collapsed':'' }}
          {{ request()->routeIs('rphistory') ? 'collapsed':'' }}
          {{ request()->routeIs('rpstudy') ? 'collapsed':'' }}
          {{ request()->routeIs('rprdoffer') ? 'collapsed':'' }}
          {{ request()->routeIs('rpoffer') ? 'collapsed':'' }}
          {{ request()->routeIs('rpuprank') ? 'collapsed':'' }}
          {{ request()->routeIs('rpnuprank') ? 'collapsed':'' }}
          {{ request()->routeIs('rpmove') ? 'collapsed':'' }}
        " data-bs-target="#forms-nav" data-bs-toggle="collapse" href="#">
          <i class="bi bi-journal-text"></i><span>ຈັດການຂໍ້ມູນພະນັກງານ</span><i class="bi bi-chevron-down ms-auto"></i>
        </a>
        <ul id="forms-nav" class="nav-content collapse 
        {{ request()->routeIs('index-emp') ? 'show':'' }}
        {{ request()->routeIs('create-emp') ? 'show':'' }}
        {{ request()->routeIs('edit-emp') ? 'show':'' }}
        {{ request()->routeIs('index-child') ? 'show':'' }}
        {{ request()->routeIs('index-huswi') ? 'show':'' }}
        {{ request()->routeIs('index-empstud') ? 'show':'' }}
        {{ request()->routeIs('index-uprank') ? 'show':'' }}
        {{ request()->routeIs('index-empofur') ? 'show':'' }}
        {{ request()->routeIs('index-empmove') ? 'show':'' }}
        " data-bs-parent="#sidebar-nav">
          <li>
            <a href="{{ route('index-emp') }}" class="
            {{ request()->routeIs('index-emp') ? 'active':'' }}
            {{ request()->routeIs('create-emp') ? 'active':'' }}
            {{ request()->routeIs('edit-emp') ? 'active':'' }}
            ">
              <i class="bi bi-circle"></i><span>ພະນັກງານ</span>
            </a>
          </li>
          <li>
            <a href="{{ route('index-child') }}" class="
            {{ request()->routeIs('index-child') ? 'active':'' }}
            ">
              <i class="bi bi-circle"></i><span>ລູກຂອງພະນັກງານ</span>
            </a>
          </li>
          <li>
            <a href="{{ route('index-huswi') }}" class="
            {{ request()->routeIs('index-huswi') ? 'active':'' }}
            ">
              <i class="bi bi-circle"></i><span>ຜົວ-ເມຍຂອງພະນັກງານ</span>
            </a>
          </li>
          <li>
            <a href="{{ route('index-empstud') }}" class="
            {{ request()->routeIs('index-empstud') ? 'active':'' }}
            ">
              <i class="bi bi-circle"></i><span>ພະນັກງານໄປຮຽນ</span>
            </a>
          </li>
          <li>
            <a href="{{ route('index-uprank') }}" class="
            {{ request()->routeIs('index-uprank') ? 'active':'' }}
            ">
              <i class="bi bi-circle"></i><span>ການເລື່ອນຊັ້ນ</span>
            </a>
          </li>
          <li>
            <a href="{{ route('index-empofur') }}" class="
            {{ request()->routeIs('index-empofur') ? 'active':'' }}
            ">
              <i class="bi bi-circle"></i><span>ພະນັກງານສະເໜີເລື່ອນຊັ້ນ</span>
            </a>
          </li>
          <li>
            <a href="{{ route('index-empmove') }}" class="
            {{ request()->routeIs('index-empmove') ? 'active':'' }}
            ">
              <i class="bi bi-circle"></i><span>ການຍົກຍ້າຍພະນັກງານ</span>
            </a>
          </li>
        </ul>
      </li><!-- End Forms Nav -->
      @if(auth()->user()->role == 'admin' || auth()->user()->role == 'director')
      <li class="nav-item">
        <a class="nav-link
        {{ request()->routeIs('index') ? 'collapsed':'' }}

        {{ request()->routeIs('profile') ? 'collapsed':'' }}
          
          {{ request()->routeIs('index-dep') ? 'collapsed':'' }}
          {{ request()->routeIs('index-unit') ? 'collapsed':'' }}
          {{ request()->routeIs('index-rank') ? 'collapsed':'' }}
          {{ request()->routeIs('index-pop') ? 'collapsed':'' }}
          {{ request()->routeIs('index-pol') ? 'collapsed':'' }}
          {{ request()->routeIs('index-user') ? 'collapsed':'' }}

          {{ request()->routeIs('index-emp') ? 'collapsed':'' }}
          {{ request()->routeIs('create-emp') ? 'collapsed':'' }}
          {{ request()->routeIs('edit-emp') ? 'collapsed':'' }}
          {{ request()->routeIs('index-child') ? 'collapsed':'' }}
          {{ request()->routeIs('index-huswi') ? 'collapsed':'' }}
          {{ request()->routeIs('index-empstud') ? 'collapsed':'' }}
          {{ request()->routeIs('index-uprank') ? 'collapsed':'' }}
          {{ request()->routeIs('index-empofur') ? 'collapsed':'' }}
          {{ request()->routeIs('index-empmove') ? 'collapsed':'' }}
        " data-bs-target="#tables-nav" data-bs-toggle="collapse" href="#">
          <i class="bi bi-layout-text-window-reverse"></i><span>ການລາຍງານ</span><i class="bi bi-chevron-down ms-auto"></i>
        </a>
        <ul id="tables-nav" class="nav-content collapse 
        {{ request()->routeIs('rpempstht') ? 'show':'' }}
        {{ request()->routeIs('rpcwstht') ? 'show':'' }}
        {{ request()->routeIs('rpallemp') ? 'show':'' }}
        {{ request()->routeIs('rpdepemp') ? 'show':'' }}
        {{ request()->routeIs('rphistory') ? 'show':'' }}
        {{ request()->routeIs('rpstudy') ? 'show':'' }}
        {{ request()->routeIs('rprdoffer') ? 'show':'' }}
        {{ request()->routeIs('rpoffer') ? 'show':'' }}
        {{ request()->routeIs('rpuprank') ? 'show':'' }}
        {{ request()->routeIs('rpnuprank') ? 'show':'' }}
        {{ request()->routeIs('rpmove') ? 'show':'' }}
        " data-bs-parent="#sidebar-nav">
          <li>
            <a href="{{ route('rpempstht') }}" class="{{ request()->routeIs('rpempstht') ? 'active':'' }}">
              <i class="bi bi-circle"></i><span>ລາຍງານສະຖິຕິພະນັກງານປະຈໍາເດືອນ</span>
            </a>
          </li>
          <li>
            <a href="{{ route('rpcwstht') }}" class="{{ request()->routeIs('rpcwstht') ? 'active':'' }}">
              <i class="bi bi-circle"></i><span>ລາຍງານສະຖິຕິລູກ-ເມຍພະນັກງານປະຈໍາເດືອນ</span>
            </a>
          </li>
          <li>
            <a href="{{ route('rpallemp') }}" class="{{ request()->routeIs('rpallemp') ? 'active':'' }}">
              <i class="bi bi-circle"></i><span>ລາຍງານຂໍ້ມູນພະນັກງານທັງໝົດ</span>
            </a>
          </li>
          <li>
            <a href="{{ route('rpdepemp') }}" class="{{ request()->routeIs('rpdepemp') ? 'active':'' }}">
              <i class="bi bi-circle"></i><span>ລາຍງານຂໍ້ມູນພະນັກງານແຍກຕາມພະແນກ</span>
            </a>
          </li>
          <li>
            <a href="{{ route('rpstudy') }}" class="{{ request()->routeIs('rpstudy') ? 'active':'' }}">
              <i class="bi bi-circle"></i><span>ລາຍງານຂໍ້ມູນພະນັກງານໄປຮຽນ</span>
            </a>
          </li>
          <li>
            <a href="{{ route('rphistory') }}" class="{{ request()->routeIs('rphistory') ? 'active':'' }}">
              <i class="bi bi-circle"></i><span>ລາຍງານປະຫວັດພະນັກງານ</span>
            </a>
          </li>
          <li>
            <a href="{{ route('rprdoffer') }}" class="{{ request()->routeIs('rprdoffer') ? 'active':'' }}">
              <i class="bi bi-circle"></i><span>ລາຍງານຂໍ້ມູນພະນັກງານຮອດກຳນົດຂໍເລື່ອນຊັ້ນ</span>
            </a>
          </li>
          <li>
            <a href="{{ route('rpoffer') }}" class="{{ request()->routeIs('rpoffer') ? 'active':'' }}">
              <i class="bi bi-circle"></i><span>ລາຍງານຂໍ້ມູນພະນັກງານສະເໜີເລື່ອນຊັ້ນ</span>
            </a>
          </li>
          <li>
            <a href="{{ route('rpuprank') }}" class="{{ request()->routeIs('rpuprank') ? 'active':'' }}">
              <i class="bi bi-circle"></i><span>ລາຍງານການເລື່ອນຊັ້ນ</span>
            </a>
          </li>
          <li>
            <a href="{{ route('rpnuprank') }}" class="{{ request()->routeIs('rpnuprank') ? 'active':'' }}">
              <i class="bi bi-circle"></i><span>ລາຍງານຂໍ້ມູນພະນັກງານບໍ່ຖືກເລື່ອນຊັ້ນ</span>
            </a>
          </li>
          <li>
            <a href="{{ route('rpmove') }}" class="{{ request()->routeIs('rpmove') ? 'active':'' }}">
              <i class="bi bi-circle"></i><span>ລາຍງານການຍົກຍ້າຍພະນັກງານ</span>
            </a>
          </li>
        </ul>
      </li><!-- End Tables Nav -->
    @endif
    </ul>
    @endif
  </aside>
  <!-- ຈົບສ່ວນປຸ່ມເມນູດ້ານຂ້າງ -->


  {{-- ສ່ວນກາງຂອງໜ້າເວັບ --}}
<main id="main" class="main" style="background-color:rgb(230, 230, 230);">    

    @yield('content')

</main>
<!-- ຈົບສ່ວນກາງໜ້າເວັບ -->



  <!-- ======= ສ່ວນລຸ່ມຂອງເວັບ ======= -->
  <footer id="footer" class="footer">
    <div class="copyright">
      &copy;  <strong><span class="text-dark">ກົມສື່ສານປ້ອງກັນຄວາມສະຫງົບ</span></strong>
    </div>
  </footer>
  <!-- ຈົບສ່ວນລຸ່ມຂອງເວັບ -->

  {{-- ປຸ່ມກັບຂື້ນດ້ານເທິງເວັບ --}}
  <a href="#" class="back-to-top d-flex align-items-center justify-content-center"><i class="bi bi-arrow-up-short"></i></a>
{{-- ຈົບປຸ່ມກັບຂື້ນດ້ານເທິງ --}}
  
  <!-- Vendor JS Files -->
  <script src="{{asset('assets/vendor/apexcharts/apexcharts.min.js')}}"></script>
  <script src="{{asset('assets/vendor/bootstrap/js/bootstrap.bundle.min.js')}}"></script>
  <script src="{{asset('assets/vendor/chart.js/chart.umd.js')}}"></script>
  <script src="{{asset('assets/vendor/echarts/echarts.min.js')}}"></script>
  <script src="{{asset('assets/vendor/quill/quill.min.js')}}"></script>
  <script src="{{asset('assets/vendor/tinymce/tinymce.min.js')}}"></script>
  <script src="{{asset('assets/vendor/php-email-form/validate.js')}}"></script>

<!-- Template Main JS File -->
<script src="{{asset('assets/js/main.js')}}"></script>

</body>
</html>