@if ($errors->any())

    <div class="alert alert-danger">

        <strong>Periksa kembali data yang dimasukkan.</strong>

        <ul class="mb-0 mt-2">

            @foreach ($errors->all() as $error)

                <li>{{ $error }}</li>

            @endforeach

        </ul>

    </div>

@endif

<div class="row g-4">

    <div class="col-md-12">

        <label for="tema" class="form-label">
            Tema Workshop <span class="text-danger">*</span>
        </label>

        <input type="text"
               id="tema"
               name="tema"
               class="form-control @error('tema') is-invalid @enderror"
               placeholder="Contoh: Modern Web Development"
               value="{{ old('tema', $workshop->tema ?? '') }}"
               maxlength="255"
               required>

    </div>

    <div class="col-md-6">

        <label for="pembicara" class="form-label">
            Pembicara <span class="text-danger">*</span>
        </label>

        <input type="text"
               id="pembicara"
               name="pembicara"
               class="form-control @error('pembicara') is-invalid @enderror"
               value="{{ old('pembicara', $workshop->pembicara ?? '') }}"
               maxlength="255"
               required>

    </div>

    <div class="col-md-6">

        <label for="penyelenggara" class="form-label">
            Penyelenggara <span class="text-danger">*</span>
        </label>

        <input type="text"
               id="penyelenggara"
               name="penyelenggara"
               class="form-control @error('penyelenggara') is-invalid @enderror"
               value="{{ old('penyelenggara', $workshop->penyelenggara ?? '') }}"
               maxlength="255"
               required>

    </div>

    <div class="col-md-6">

        <label for="lokasi" class="form-label">
            Lokasi <span class="text-danger">*</span>
        </label>

        <input type="text"
               id="lokasi"
               name="lokasi"
               class="form-control @error('lokasi') is-invalid @enderror"
               value="{{ old('lokasi', $workshop->lokasi ?? '') }}"
               maxlength="255"
               required>

    </div>

    <div class="col-md-6">

        <label for="tanggal" class="form-label">
            Tanggal Workshop <span class="text-danger">*</span>
        </label>

        <input type="date"
               id="tanggal"
               name="tanggal"
               class="form-control @error('tanggal') is-invalid @enderror"
               value="{{ old('tanggal', isset($workshop) ? $workshop->tanggal->format('Y-m-d') : '') }}"
               required>

    </div>

    <div class="col-md-12">

        <label for="gambar" class="form-label">
            Gambar Workshop

            @unless(isset($workshop))
                <span class="text-danger">*</span>
            @endunless

        </label>

        <input type="file"
               id="gambar"
               name="gambar"
               class="form-control @error('gambar') is-invalid @enderror"
               accept=".jpg,.jpeg,.png,.webp"
               @unless(isset($workshop)) required @endunless>

        <div class="form-text">
            Format JPG, JPEG, PNG, atau WEBP. Maksimal 2 MB.
        </div>

        @if(isset($workshop))
            <div class="form-text">
                Kosongkan jika tidak ingin mengganti gambar.
            </div>
        @endif

        <img id="imagePreview"
             src="{{ isset($workshop) ? asset('storage/' . $workshop->gambar) : '' }}"
             class="image-preview mt-3 {{ isset($workshop) ? '' : 'd-none' }}"
             alt="Preview gambar">

    </div>

</div>

@push('scripts')

<script>
    const imageInput = document.getElementById('gambar');
    const imagePreview = document.getElementById('imagePreview');

    imageInput.addEventListener('change', function () {

        const file = this.files[0];

        if (file && file.type.startsWith('image/')) {

            const reader = new FileReader();

            reader.onload = function (event) {

                imagePreview.src = event.target.result;
                imagePreview.classList.remove('d-none');

            };

            reader.readAsDataURL(file);

        }

    });
</script>

@endpush