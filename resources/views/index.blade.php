<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Registration Form</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Source+Sans+3:wght@400;600;700&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <link href="{{ asset('css/register.css') }}" rel="stylesheet">
</head>

<body>
    <div class="container py-4 py-md-5">
        <div class="register-card mx-auto row g-0">

            <aside
                class="side-panel col-lg-4 d-flex flex-column justify-content-center align-items-center text-center p-4 p-md-5">
                <div class="hero-icon mb-4" aria-hidden="true"><i class="bi bi-person-plus-fill"></i></div>
                <h2 class="mb-2">Registration Form</h2>
                <p class="mb-0">Please fill in your details below</p>
                <div class="d-none d-lg-flex gap-3 mt-5" aria-hidden="true">
                    <span class="mini-icon"><i class="bi bi-person-vcard"></i></span>
                    <span class="mini-icon"><i class="bi bi-shield-check"></i></span>
                    <span class="mini-icon"><i class="bi bi-geo-alt-fill"></i></span>
                </div>
            </aside>

            <div class="col-lg-8 p-4 p-md-5">
                <form action="{{ route('register.store') }}" method="POST">
                    @csrf

                    <h3 class="section-title" id="personal"><i class="bi bi-person"></i> Personal Information</h3>
                    <div class="row g-3">
                        <div class="col-12">
                            <label for="name" class="form-label">Full Name</label>
                            <div class="input-group">
                                <span class="input-group-text"><i class="bi bi-person"></i></span>
                                <input type="text" class="form-control" name="name" id="name"
                                    placeholder="Enter your full name">
                            </div>
                            @error('name')
                                <span class="text-danger">{{ $message }}</span>
                            @enderror
                        </div>
                        <div class="col-md-6">
                            <label for="phone" class="form-label">Phone Number</label>
                            <div class="input-group">
                                <span class="input-group-text"><i class="bi bi-telephone"></i></span>
                                <input type="tel" class="form-control" name="phone" id="phone"
                                    placeholder="Enter phone number">
                            </div>
                            @error('phone')
                                <span class="text-danger">{{ $message }}</span>
                            @enderror
                        </div>
                        <div class="col-md-6">
                            <label for="email" class="form-label">Email Address</label>
                            <div class="input-group">
                                <span class="input-group-text"><i class="bi bi-envelope"></i></span>
                                <input type="email" class="form-control" name="email" id="email"
                                    placeholder="Enter email address">
                            </div>
                            @error('email')
                                <span class="text-danger">{{ $message }}</span>
                            @enderror
                        </div>
                    </div>

                    <h3 class="section-title" id="security"><i class="bi bi-shield-lock"></i> Account Security</h3>
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label for="password" class="form-label">Password</label>
                            <div class="input-group">
                                <span class="input-group-text"><i class="bi bi-lock"></i></span>
                                <input type="password" class="form-control" name="password" id="password"
                                    placeholder="Enter password">
                                <button type="button" class="input-group-text toggle-pass" data-target="password"
                                    aria-label="Show password"><i class="bi bi-eye"></i></button>
                            </div>
                            @error('password')
                                <span class="text-danger">{{ $message }}</span>
                            @enderror
                        </div>
                        <div class="col-md-6">
                            <label for="c_password" class="form-label">Confirm Password</label>
                            <div class="input-group">
                                <span class="input-group-text"><i class="bi bi-lock-fill"></i></span>
                                <input type="password" class="form-control" name="c_password" id="c_password"
                                    placeholder="Confirm password">
                                <button type="button" class="input-group-text toggle-pass" data-target="c_password"
                                    aria-label="Show password"><i class="bi bi-eye"></i></button>
                            </div>
                            @error('c_password')
                                <span class="text-danger">{{ $message }}</span>
                            @enderror
                        </div>
                    </div>

                    <h3 class="section-title" id="location"><i class="bi bi-geo-alt"></i> Address Information</h3>
                    <div class="row g-3">
                        <div class="col-md-4">
                            <label for="country" class="form-label">Country</label>
                            <select class="form-select" name="country_id" id="country">
                                <option value="">Select Country</option>
                                @foreach ($countries as $country)
                                    <option value="{{ $country->id }}">
                                        {{ $country->country_name }}
                                    </option>
                                @endforeach
                            </select>
                            @error('country_id')
                                <span class="text-danger">{{ $message }}</span>
                            @enderror
                        </div>
                        <div class="col-md-4">
                            <label for="state" class="form-label">State</label>
                            <select class="form-select" name="state_id" id="state">
                                <option value="">Select State</option>
                            </select>
                            @error('state_id')
                                <span class="text-danger">{{ $message }}</span>
                            @enderror
                        </div>
                        <div class="col-md-4">
                            <label for="district" class="form-label">District</label>
                            <select class="form-select" name="district_id" id="district">
                                <option value="">Select District</option>
                            </select>
                            @error('district_id')
                                <span class="text-danger">{{ $message }}</span>
                            @enderror
                        </div>
                        <div class="col-12">
                            <label for="address" class="form-label">Full Address / Landmark</label>
                            <textarea class="form-control" name="address" id="address"
                                placeholder="Enter your full address and landmark"></textarea>
                        </div>
                        @error('address')
                            <span class="text-danger">{{ $message }}</span>
                        @enderror
                    </div>

                    <button type="submit" class="btn btn-register w-100 mt-4">Register</button>
                </form>
            </div>

        </div>
    </div>


    
    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>

    <script src="{{ asset('js/register.js') }}"></script>
</body>

</html>