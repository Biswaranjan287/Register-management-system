<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Add State</title>

    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Source+Sans+3:wght@400;600;700&display=swap" rel="stylesheet">

    <style>
        body {
            min-height: 100vh;
            background: linear-gradient(160deg, #eef5f1, #cfe5da);
            color: #10261f;
            font-family: "Source Sans 3", system-ui, sans-serif;
        }

        .country-card {
            max-width: 460px;
            border-radius: 18px;
            overflow: hidden;
            box-shadow: 0 24px 60px rgba(16, 38, 31, .18);
        }

        .card-head {
            background: linear-gradient(160deg, #0f6b52, #06291f);
            border-bottom: 3px solid #f2c66d;
        }

        .card-head i {
            font-size: 3rem;
            color: #f2c66d;
        }

        .form-control,
        .form-select,
        .input-group-text {
            border-color: #cbdcd4;
            padding: .65rem .85rem;
        }

        .input-group-text {
            background: #f0f7f3;
            color: #0f6b52;
        }

        .form-control:focus,
        .form-select:focus {
            border-color: #0f6b52;
            box-shadow: 0 0 0 .2rem rgba(15, 107, 82, .18);
        }

        .btn-theme,
        .btn-theme:hover {
            background: #0f6b52;
            color: #fff;
            font-weight: 600;
            padding: .7rem;
        }

        .btn-theme:hover,
        .btn-theme:focus-visible {
            background: #0a4d3b;
            color: #fff;
        }
    </style>
</head>

<body class="d-flex align-items-center">
    <div class="container py-4">
        <div class="country-card card border-0 mx-auto">

            <div class="card-head text-center text-white p-4">
                <i class="bi bi-map"></i>
                <h2 class="fw-bold mb-0">Add State</h2>
            </div>

            <div class="card-body p-4">
                @if(session('success'))
                    <div class="alert alert-success" role="alert">
                        <i class="bi bi-check-circle-fill"></i> {{ session('success') }}
                    </div>
                @endif

                <form action="{{ route('storeState') }}" method="POST">
                    @csrf

                    <label for="country" class="form-label fw-semibold">Country</label>
                    <div class="input-group has-validation mb-3">
                        <span class="input-group-text"><i class="bi bi-globe"></i></span>
                        <select name="country_id" id="country"
                            class="form-select @error('country_id') is-invalid @enderror">
                            <option value="">Select Country</option>
                            @foreach($countries as $country)
                                <option value="{{ $country->id }}" @selected(old('country_id') == $country->id)>
                                    {{ $country->country_name }}
                                </option>
                            @endforeach
                        </select>
                        @error('country_id')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <label for="state_name" class="form-label fw-semibold">State Name</label>
                    <div class="input-group has-validation">
                        <span class="input-group-text"><i class="bi bi-geo-alt"></i></span>
                        <input type="text" name="state_name" id="state_name" value="{{ old('state_name') }}"
                            class="form-control @error('state_name') is-invalid @enderror"
                            placeholder="Enter state name">
                        @error('state_name')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <button type="submit" class="btn btn-theme w-100 mt-4">Submit</button>
                </form>
            </div>

        </div>
    </div>
</body>

</html>