<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>ເຂົ້າສູ່ລະບົບ</title>
    <!-- Favicons -->
  <link href="{{asset('assets/img/logo/favicon-32x32.png')}}" rel="icon">
  <link href="{{asset('assets/img/apple-touch-icon.png')}}" rel="apple-touch-icon">

  <!-- Google Fonts -->
  <link href="https://fonts.gstatic.com" rel="preconnect">
  <link href="https://fonts.googleapis.com/css?family=Open+Sans:300,300i,400,400i,600,600i,700,700i|Nunito:300,300i,400,400i,600,600i,700,700i|Poppins:300,300i,400,400i,500,500i,600,600i,700,700i" rel="stylesheet">

  <!-- Vendor CSS Files -->
  <link href="{{asset('assets/vendor/bootstrap/css/bootstrap.min.css')}}" rel="stylesheet">
  <link href="{{asset('assets/vendor/bootstrap-icons/bootstrap-icons.css')}}" rel="stylesheet">

  <!-- Template Main CSS File -->
  <link href="{{asset('assets/css/style.css')}}" rel="stylesheet">

  <style>
    @font-face{
   font-family: 'NotoSerifLao-Regular';
   src: url("{{asset('assets/font/NotoSerifLao-Regular.ttf')}}");
 }
 *{
   font-family:'Times New Roman', 'NotoSerifLao-Regular';
 }
        form i {
            margin-left: 250px;
            margin-top: -10px;
            cursor: pointer;
        }
  </style>
</head>
{{-- ໜ້າຕ່າງເຂົ້າສູ່ລະບົບ --}}
<body style="background-color: #f3fadb">
    <div class="container-fluid">
        <div class="col-lg-3 col-sm-6 mx-auto py-5">
    <div class="card shadow p-3" style="background-color: #a2ffad">
        <div class="card-body">
            <div class="d-flex justify-content-center">
                <div class="col-12 text-center">
            <span><img src="{{ asset('assets/img/logo/Police-logo.png') }}" alt="logo-police" class="" width="50px" height="70px"></span>
            <br>
            <strong><span class="text-dark">ລະບົບຄຸ້ມຄອງຂໍ້ມູນພະນັກງານກົມສື່ສານ</span></strong>
            <hr>
            <strong><span class="text-dark">ເຂົ້າສູ່ລະບົບ</span></strong>
            <hr>
        </div>
        </div>
        <div>
         @if(Session::has('error'))
         <div class="alert alert-danger" style="font-size: 12px;">{{ Session::get('error') }}</div>
         @endif
        </div>
            <form action="{{ route('login') }}" method="post">
              @csrf
              @method('post')
                <div class="mb-2">
                    <label for="mail">ອີເມວຜູ້ໃຊ້</label>
                <input type="email" name="mail" class="form-control" placeholder="ອີເມວຜູ້ໃຊ້" required>
            </div>
            <div class="mb-2">
            
                <label for="password">ລະຫັດຜ່ານ</label>
                <input type="password" name="password" class="form-control" placeholder="ລະຫັດຜ່ານ" id="password" required>  
            </div>
            <div class="mb-2">
                <div class="form-check">
                    <input class="form-check-input" type="checkbox" value="" onclick="showpass()" id="flexCheckDefault">
                    <label class="form-check-label" for="flexCheckDefault">
                        ສະແດງລະຫັດຜ່ານ
                    </label>
                  </div>
            </div>
            <div class="mb-2 d-flex justify-content-center">
              <input type="submit" class="btn btn-sm btn-primary" value=" ເຂົ້າສູ່ລະບົບ ">
            </div>
            </form>
        </div>
    </div>
</div>
</div>

 {{-- <!-- ======= Footer ======= -->
 <footer class="footer" style="position: absolute; bottom:10px; width:100%">
    <div class="copyright">
      &copy;  <strong><span>ກົມສື່ສານປ້ອງກັນຄວາມສະຫງົບ</span></strong>
    </div>
  </footer><!-- End Footer -->
     --}}

  <script>
   function showpass() {
  var x = document.getElementById("password");
  if (x.type === "password") {
    x.type = "text";
  } else {
    x.type = "password";
  }
}
</script>
  <!-- Vendor JS Files -->
  <script src="{{asset('assets/vendor/bootstrap/js/bootstrap.bundle.min.js')}}"></script>

<!-- Template Main JS File -->
<script src="{{asset('assets/js/main.js')}}"></script>
</body>
</html>