<!DOCTYPE html>
<html>

<head>
  <meta charset="utf-8">
  <meta content="width=device-width, initial-scale=1.0" name="viewport">

  <title>page de creation de compte</title>
  <meta content="" name="description">
  <meta content="" name="keywords">

  <link rel="stylesheet" href="{{ asset('css/bootstrap-icons.css') }}">
  <link href="{{ asset('css/style.css') }}" rel="stylesheet">
  <link rel="stylesheet" href="{{ asset('css/bootstrap.min.css') }}">
  <link rel="stylesheet" href="{{ asset('css/boxicons.min.css') }}">
</head>

<body>

<section class="vh-100 vw-100 d-flex align-items-center justify-content-center p-0 m-0" style="background: linear-gradient(135deg, #127E4A 0%, #46d1a1 100%);">
    
    <div class="container-fluid h-100">
        <div class="row h-100 g-0">
            
            <div class="col-md-6 d-flex flex-column align-items-center justify-content-center text-white p-3 text-center">
                 <img src="{{ asset('image/logo acangemiaa.png ')}}" width ="700" height="400" alt="Logo">
                <h1 class="fw-bold display-5">ACADEMIA GESTION</h1>
                <p class="fs-5 opacity-75">La gestion intelligente des notes académiques</p>
            </div>

            <div class="col-md-6 d-flex align-items-center justify-content-center p-3 p-lg-5"
                  style="background: linear-gradient(to right, #61c281 0%, #bee0d4 100%);">
                
                <div class="bg-white shadow-lg rounded-5 p-4 p-md-5 w-100 mx-auto" style="max-width: 550px; min-height: 600px; border: none; display: flex; flex-direction: column; justify-content: center;">
                    
                    <div class="text-center mb-4">

                        <h2 class="fw-bold text-uppercase h5 mb-1" style="letter-spacing: 1px;">SIGN IN SUPER ADMIN</h2>
                        <p class="text-muted small">Bienvenue. Veuillez vous connecter à votre compte</p>

                        <div class="profile-upload position-relative d-inline-block mb-3">
                             <i class="bi bi-person-circle" style="font-size: 5rem;"></i>
                            <!-- <img src="https://via.placeholder.com/100" class="rounded-circle shadow-sm border border-3 border-light" id="preview" style="width: 100px; height: 100px; object-fit: cover; background-color: #f8f9fa;"> -->
                            <label for="file-input" class="position-absolute bottom-0 end-0 bg-white rounded-circle shadow-sm d-flex align-items-center justify-content-center" style="width: 32px; height: 32px; cursor: pointer; border: 1px solid #eee;">
                                <i class="bi bi-camera-fill text-success" style="font-size: 0.9rem;"></i>
                                <input type="file" id="file-input" class="d-none" accept="image/*" onchange="document.getElementById('preview').src = window.URL.createObjectURL(this.files[0])">
                            </label>
                        </div>
                    </div>

                         @if ($errors->any())
                        <div class="alert alert-danger">
                            <ul>
                             @foreach ($errors->all() as $error)
                             <li>{{ $error }}</li>
                             @endforeach
                            </ul>
                        </div>
                        @endif
                    <form METHOD="POST" action = "{{ route('register.admin') }}">
                        @csrf
                        <div class="row g-3 mb-3">
                            <div class="col-md-6">
                                <div class="input-group shadow-sm rounded-3 overflow-hidden">
                                    <span class="input-group-text bg-light border-0"><i class="bi bi-envelope-fill text-success"></i></span>
                                    <input type="text" class="form-control bg-light border-0 py-2 shadow-none" placeholder="Nom" name ="nom">
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="input-group shadow-sm rounded-3 overflow-hidden">
                                    <span class="input-group-text bg-light border-0"><i class="bi bi-person-fill text-success"></i></span>
                                    <input type="text" class="form-control bg-light border-0 py-2 shadow-none" placeholder="Prénom" name ="prenom">
                                </div>
                            </div>
                        </div>

                        <div class="mb-3">
                            <div class="input-group shadow-sm rounded-3 overflow-hidden">
                                <span class="input-group-text bg-light border-0"><i class="bi bi-envelope-fill text-success"></i></span>
                                <input type="email" class="form-control bg-light border-0 py-2 shadow-none" placeholder="Email" name ="email">
                            </div>
                        </div>

                        <div class="row g-3 mb-4">
                            <div class="col-md-6">
                                <div class="input-group shadow-sm rounded-3 overflow-hidden">
                                    <span class="input-group-text bg-light border-0"><i class="bi bi-lock-fill text-success"></i></span>
                                    <input type="password" class="form-control bg-light border-0 py-2 shadow-none" placeholder="Mot de passe" name ="password">
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="input-group shadow-sm rounded-3 overflow-hidden">
                                    <span class="input-group-text bg-light border-0"><i class="bi bi-lock-fill text-success"></i></span>
                                    <input type="password" class="form-control bg-light border-0 py-2 shadow-none" placeholder="Confirme mot de passe" name="password_confirmation">
                                </div>
                            </div>
                        </div>

                        <button type="submit" class="btn btn-success w-100 rounded-pill py-2 fw-bold shadow-sm" style="background: #125729; border: none;">
                            Enregistre
                        </button>
                    </form>
                </div>

            </div>
        </div>
    </div>
</section>

</body>
</html>