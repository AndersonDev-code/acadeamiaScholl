<!DOCTYPE html>
<html>

<head>
  <meta charset="utf-8">
  <meta content="width=device-width, initial-scale=1.0" name="viewport">

  <title>page de connexion</title>
  <meta content="" name="description">
  <meta content="" name="keywords">

  <!-- <link rel="stylesheet" href="{{ asset('css/boxicons.min.css') }}"> -->

  <!-- <link rel="stylesheet" href="{{asset('css/bootstrap-icons.css') }}"> -->
  <link rel="stylesheet" href="{{asset('css/style.css') }}">
  <!-- <link rel="stylesheet" href="{{ asset('css/bootstrap.min.css') }}"> -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@300;400;500;600;700&family=Syne:wght@700;800&display=swap" rel="stylesheet">


</head>

<body>

<section class="vh-100 vw-100 d-flex align-items-center justify-content-center p-0 m-0" style="background: linear-gradient(135deg, #125729 0%, #46d1a1 100%);">
    
    <div class="container-fluid h-100">
        <div class="row h-100 g-0">
            
            <div class="col-md-6 d-flex flex-column align-items-center justify-content-center text-white p-5">
                <img src="{{ asset('image/logo acangemiaa.png') }}"   with ="700" height="600" alt="Logo" class="img-fluid mb-2">
                 <!-- <i class="bi bi-person-circle" style="font-size: 5rem;"></i> -->
                <h1 class="fw-bold display-5">ACADEMIA GESTION</h1>
                <p class="fs-5 opacity-75">La gestion intelligente des notes académiques</p>
            </div>

            <div class="col-md-6 d-flex align-items-center justify-content-center p-3 p-lg-5"
                  style="background: linear-gradient(to right, #61c281 0%, #bee0d4 100%);">
                
                <div class="bg-white shadow-lg rounded-5 p-4 p-md-5 w-100 mx-auto" style="max-width: 550px; min-height: 600px; display: flex; flex-direction: column; justify-content: center;">
                    
                    <div class="text-center mb-2">
                        <img src="{{ asset('image/Logo aCADEMIA.png') }}" style="width: 300px;" class="mb-2">
                        <h2 class="fw-bold text-uppercase h4" style="letter-spacing: 2px;">Connexion</h2>
                        <p class="text-muted small">Bienvenue. Veuillez vous connecter à votre compte</p>
                    </div>

                    @if ($errors->any())
    <div style="color: red;">
        <ul>
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif

                    <form METHOD="POST" action = "{{ route('login.post') }}">
                        @csrf
                        <div class="mb-4">
                            <div class="input-group custom-input shadow-sm">
                                <span class="input-group-text bg-light border-0"><i class="bi bi-envelope-fill text-success"></i></span>
                                <input type="email" class="form-control bg-light border-0 py-3 shadow-none" placeholder="Adresse mail" name="email">
                            </div>
                        </div>
                        
                        <div class="mb-4">
                            <div class="input-group custom-input shadow-sm">
                                <span class="input-group-text bg-light border-0"><i class="bi bi-lock-fill text-success"></i></span>
                                <input type="password" class="form-control bg-light border-0 py-3 shadow-none" placeholder="Mot de passe" name="password">
                            </div>
                        </div>
                        
                        <div class="d-flex justify-content-between align-items-center mb-4">
                            <div class="form-check">
                                <input type="checkbox" class="form-check-input" id="check" checked>
                                <label class="form-check-label small text-muted" for="check">Se souvenir de moi</label>
                            </div>
                            <a href="#" class="text-success text-decoration-none small fw-bold">Mot de passe oublié ?</a>
                        </div>

                        <button type="submit" class="btn btn-success btn-lg w-100 rounded-pill py-3 fw-bold shadow" style="background: #125729; border: none; transition: 0.2s;">
                            Se connecter
                        </button>
                    </form>
                </div>

            </div>
        </div>
    </div>
</section>

</body>

</html>