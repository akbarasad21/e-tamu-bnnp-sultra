<!-- Modal -->
<div class="modal-body">
    <div class="mb-4">
        <div class="progress" style="height: 6px;">
            <div class="progress-bar bg-primary" id="progressBar" style="width: 33%"></div>
        </div>

        <div class="d-flex justify-content-between mt-2 step-indicator">
            <span class="step active">1. Data Pribadi</span>
            <span class="step">2. Kunjungan</span>
            <span class="step">3. Swafoto</span>
        </div>
    </div>

    <form id="multiStepForm" action="{{ url('/form-create') }}" method="post" novalidate>
        @csrf
        <!-- STEP 1 -->
        <div class="form-step active">
            <h5 class="fw-bold mb-3">Masukan Data Pribadi</h5>
            <div class="row gy-3 mb-3">
                <div class="col-md-6">
                    <label class="fw-bold mb-1">Nama Lengkap</label>
                    <input name="nama_pengunjung" type="text" class="form-control fw-light"
                        placeholder="Masukan Nama Lengkap" required>
                </div>
                <div class="col-md-6">
                    <label class="fw-bold mb-1">No Telepon</label>
                    <input name="nomor_telepon" type="number" class="form-control fw-light"
                        placeholder="Masukan nomor Telepon" required>
                </div>
            </div>
            <div class="row gy-3 mb-3">
                <div class="col-md-12">
                    <label class="fw-bold mb-1">Instansi / Asal</label>
                    <input name="instansi_asal" type="text" class="form-control fw-light"
                        placeholder="Masyarakat Umum / Nama Kantor" required>
                </div>
            </div>
            <div class="col-md-12 mb-3">
                <label class="fw-bold mb-1">Alamat</label>
                <textarea class="form-control" name="alamat" id="" cols="30" rows="5" required></textarea>
            </div>

            <div class="text-end mt-4">
                <button type="button" class="btn btn-primary next-step">
                    Berikutnya
                </button>
            </div>
        </div>
        <!-- STEP 2 -->
        <div class="form-step">

            <h5 class="fw-bold mb-3">Masukan Data Keperluan Kunjungan</h5>

            <div class="row gy-3 mb-3">
                <div class="col-md-12">
                    <label class="fw-bold mb-1">Jumlah Tamu</label>
                    <input name="jumlah_tamu" type="number" class="form-control fw-light"
                        placeholder="Masukan Jumlah Tamu" required>
                </div>
            </div>

            <div class="row gy-3 mb-3">
                <div class="col-md-12">
                    <label class="fw-bold mb-1">Nama Tamu</label>
                    <div id="guestNames"></div>
                    <small class="text-muted">* Akan muncul otomatis sesuai jumlah tamu</small>
                </div>
            </div>

            {{-- <div class="col-md-12 mb-3">
                <label class="fw-bold mb-1">Nama Tamu</label>

                <div id="guestContainer"></div>

                <button type="button" class="btn btn-sm btn-outline-primary mt-2" onclick="addGuest()">
                    + Tambah Nama Tamu
                </button>

                <small class="text-muted d-block mt-1">
                    Isi nama tamu lain (tidak termasuk Anda sebagai penanggung jawab)
                </small>
            </div> --}}

            <div class="row mb-3">
                <div class="col-md-6">
                    <label class="fw-bold mb-1">Pilih Tujuan Bidang Kerja </label>
                    <select required name="unit_id" class="form-select @error('unit_id') is-invalid @enderror">
                        <option value="">--Pilih Tujuan Bidang Kerja--</option>
                        @foreach ($units as $data)
                            <option @if ($data->id == old('unit_id')) selected @endif value="{{ $data->id }}">
                                {{ $data->nama_unit }}</option>
                        @endforeach
                    </select>
                </div>

                <div class="col-md-6">
                    <label class="fw-bold mb-1">Tanggal Kunjungan</label>
                    <input name="tanggal_kunjungan" type="date" class="form-control fw-light"
                        placeholder="Pilih Tanggal Kunjungan" required>
                </div>
            </div>


            <div class="col-md-12 mb-3">
                <label class="fw-bold mb-1">Tujuan Kunjungan</label>
                <textarea class="form-control @error('nama_pengunjung') is-invalid @enderror" name="tujuan_kunjungan" id=""
                    cols="30" rows="5" required></textarea>
            </div>

            <div class="d-flex justify-content-between mt-4">
                <button type="button" class="btn btn-secondary prev-step">
                    Kembali
                </button>
                <button type="button" class="btn btn-primary next-step">
                    Berikutnya
                </button>
            </div>
        </div>

        <!-- STEP 3 -->
        <div class="form-step">
            <h5 class="fw-bold mb-3">Ambil Swafoto</h5>
            <div class="row g-3 align-items-start">
                <!-- Kamera -->
                <div class="col-md-6">
                    <label class="fw-bold mb-1 d-block">Kamera</label>

                    <!-- WRAPPER KAMERA -->
                    <div class="camera-box">
                        <video id="camera" autoplay playsinline></video>
                    </div>

                    <!-- WRAPPER TOMBOL -->
                    <div class="d-flex gap-2 mt-2">
                        <button type="button" class="btn btn-sm btn-primary" onclick="takePhoto()">
                            Ambil Foto
                        </button>

                        <button type="button" class="btn btn-sm btn-outline-danger" onclick="deletePhoto()">
                            Hapus Foto
                        </button>
                    </div>
                    <small class="text-muted d-block mt-1">
                        Kamera akan aktif setelah izin diberikan
                    </small>
                </div>

                <!-- Preview -->
                <div class="col-md-6">
                    <label class="fw-bold mb-1 d-block">Hasil Foto</label>

                    <!-- WRAPPER PREVIEW -->
                    <div class="preview-box">
                        <img id="photoPreview" class="d-none" />
                    </div>

                    <canvas id="snapshot" class="d-none"></canvas>
                    <input type="hidden" name="foto_final" id="foto_final">
                </div>
            </div>

            <div class="mt-4">
                <label class="fw-bold mb-1 d-block">Tanda Tangan</label>

                <div class="signature-wrapper">
                    <canvas id="signature-pad"></canvas>
                </div>

                <div class="d-flex justify-content-end mt-2">
                    <button type="button" class="btn btn-sm btn-outline-secondary" id="clear">
                        Hapus Tanda Tangan
                    </button>
                </div>

                <input type="hidden" name="signature" id="signature">
            </div>

            <div class="d-flex justify-content-between mt-4">
                <button type="button" class="btn btn-secondary prev-step">
                    Kembali
                </button>
                <button type="submit" class="btn btn-success" id="submitBtn">
                    <span class="btn-text">Simpan</span>
                    <span class="btn-spinner d-none ms-2"></span>
                </button>

            </div>
        </div>

    </form>
</div>

<style>
    .form-step {
        display: none;
        animation: fadeSlide .4s ease-in-out;
    }

    .form-step.active {
        display: block;
    }

    @keyframes fadeSlide {
        from {
            opacity: 0;
            transform: translateX(20px);
        }

        to {
            opacity: 1;
            transform: translateX(0);
        }
    }

    .step-indicator .step {
        font-size: 14px;
        color: #adb5bd;
        font-weight: 500;
    }

    .step-indicator .step.active {
        color: #134784;
        font-weight: 700;
    }

    button {
        transition: all .2s ease;
    }

    button:hover {
        transform: translateY(-1px);
    }

    #camera {
        border: 2px dashed #dee2e6;
    }

    #photoPreview {
        max-width: 100%;
        border-radius: 10px;
        object-fit: contain;
        background: #fff
    }

    /* untuk spinner */
    .btn-spinner {
        width: 16px;
        height: 16px;
        border: 2px solid rgba(255, 255, 255, .4);
        border-top-color: #fff;
        border-radius: 50%;
        animation: spin .7s linear infinite;
    }

    @keyframes spin {
        to {
            transform: rotate(360deg);
        }
    }
</style>

{{-- TOAST --}}
<script>
    function showToast(message, type = "info") {
        const container = document.getElementById("toast-container");

        const toast = document.createElement("div");
        toast.className = `toast-alert toast-${type}`;

        let icon = "bi-info-circle";
        if (type === "success") icon = "bi-check-circle";
        if (type === "error") icon = "bi-x-circle";

        toast.innerHTML = `
    <i class="bi ${icon}"></i>
    <span>${message}</span>
  `;

        container.appendChild(toast);

        setTimeout(() => {
            toast.style.animation = "slideOutRight .45s ease forwards";
            setTimeout(() => toast.remove(), 450);
        }, 3000);
    }
</script>

{{-- DATA TAMU --}}
<script>
    const jumlahTamuInput = document.querySelector('input[name="jumlah_tamu"]');
    const guestContainer = document.getElementById('guestNames');
    const namaPengunjungInput = document.querySelector('input[name="nama_pengunjung"]');

    function renderGuestInputs() {
        const total = parseInt(jumlahTamuInput.value) || 0;

        guestContainer.innerHTML = '';

        if (total <= 1) return;

        const jumlahGuest = total;

        for (let i = 1; i <= jumlahGuest; i++) {
            const input = document.createElement('input');
            input.type = 'text';
            input.name = 'nama_tamu[]';
            input.className = 'form-control mb-2';
            input.required = true;

            if (i === 1) {
                input.value = namaPengunjungInput.value;
                input.readOnly = true;
                input.placeholder = 'Penanggung Jawab';
            } else {
                input.placeholder = 'Nama Tamu ' + i;
            }

            guestContainer.appendChild(input);
        }
    }

    // 🔥 trigger saat jumlah berubah
    jumlahTamuInput.addEventListener('input', renderGuestInputs);

    // 🔥 trigger saat nama berubah
    namaPengunjungInput.addEventListener('input', () => {
        const firstGuest = guestContainer.querySelector('input[name="nama_tamu[]"]');
        if (firstGuest) {
            firstGuest.value = namaPengunjungInput.value;
        }
    });
</script>

{{-- KAMERA DAN TTD --}}
<script>
    const steps = document.querySelectorAll(".form-step");
    const indicators = document.querySelectorAll(".step");
    const progressBar = document.getElementById("progressBar");

    let currentStep = 0;

    function showStep(step) {
        steps.forEach((el, index) => {
            el.classList.toggle("active", index === step);
            indicators[index].classList.toggle("active", index === step);
        });

        const percent = ((step + 1) / steps.length) * 100;
        progressBar.style.width = percent + "%";

        // STEP 3 → kamera & aktifkan ttd
        if (step === 2) {
            startCamera();
            setTimeout(() => {
                resizeCanvas();
            }, 100);
        } else {
            stopCamera();
        }
    }

    document.querySelectorAll(".next-step").forEach(btn => {
        btn.addEventListener("click", () => {

            // ⛔ STOP jika step belum valid
            if (!validateStep(currentStep)) {
                // alert("⚠️ Mohon lengkapi semua data terlebih dahulu");
                showToast("Mohon lengkapi semua data", "error");

                return;
            }

            currentStep++;
            showStep(currentStep);
        });
    });

    document.querySelectorAll(".prev-step").forEach(btn => {
        btn.addEventListener("click", () => {
            if (currentStep > 0) {
                currentStep--;
                showStep(currentStep);
            }
        });
    });

    showStep(currentStep);
</script>

<script>
    let stream = null;
    const video = document.getElementById('camera');
    const preview = document.getElementById('photoPreview');

    function startCamera() {
        if (stream) return; // kamera sudah aktif

        navigator.mediaDevices.getUserMedia({
                video: true
            })
            .then(s => {
                stream = s;
                video.srcObject = stream;
            })
            .catch(() => {
                // alert('Izin kamera ditolak');
                showToast("Izin kamera ditolak", "error");

            });
    }

    function stopCamera() {
        if (!stream) return;

        stream.getTracks().forEach(track => track.stop());
        stream = null;
        video.srcObject = null;
    }

    function takePhoto() {
        const canvas = document.getElementById('snapshot');
        const ctx = canvas.getContext('2d');

        canvas.width = video.videoWidth;
        canvas.height = video.videoHeight;

        ctx.setTransform(1, 0, 0, 1, 0, 0);
        ctx.translate(canvas.width, 0);
        ctx.scale(-1, 1);
        ctx.drawImage(video, 0, 0);

        const data = canvas.toDataURL('image/jpeg', 0.8);

        document.getElementById('foto_final').value = data;

        preview.src = data;
        preview.classList.remove('d-none');

        showToast("Foto berhasil diambil", "success");
    }

    function deletePhoto() {
        preview.src = '';
        preview.classList.add('d-none');

        document.getElementById('foto_final').value = '';
    }
</script>


{{-- TTD --}}
<script src="https://cdn.jsdelivr.net/npm/signature_pad@4.0.0/dist/signature_pad.umd.min.js"></script>

<script>
    const sigCanvas = document.getElementById('signature-pad');
    const signaturePad = new SignaturePad(sigCanvas, {
        backgroundColor: 'rgba(255,255,255,1)'
    });

    function resizeCanvas() {
        const ratio = Math.max(window.devicePixelRatio || 1, 1);
        sigCanvas.width = sigCanvas.offsetWidth * ratio;
        sigCanvas.height = sigCanvas.offsetHeight * ratio;
        sigCanvas.getContext("2d").scale(ratio, ratio);
        signaturePad.clear();
    }

    document.getElementById('clear').addEventListener('click', () => {
        signaturePad.clear();
    });

    // UNTUK SUBMIT
    document.getElementById('multiStepForm').addEventListener('submit', function(e) {

        const foto = document.getElementById('foto_final').value;

        if (!foto) {
            showToast("Foto wajib diambil", "error");
            e.preventDefault();
            return;
        }

        if (signaturePad.isEmpty()) {
            showToast("Tanda tangan wajib diisi", "error");
            e.preventDefault();
            return;
        }

        // ✅ SIMPAN TTD
        document.getElementById('signature').value =
            signaturePad.toDataURL('image/png');

        const btn = this.querySelector('button[type="submit"]');
        btn.disabled = true;
        btn.innerHTML = '<span class="spinner-border spinner-border-sm"></span> Menyimpan...';
    });
</script>


<script>
    function validateStep(stepIndex) {
        const step = steps[stepIndex];

        const inputs = step.querySelectorAll(
            "input[required], select[required], textarea[required]"
        );

        for (let input of inputs) {
            if (!input.checkValidity()) {
                input.classList.add("is-invalid");

                // 🔥 munculkan pesan error browser
                input.reportValidity();

                return false;
            } else {
                input.classList.remove("is-invalid");
            }
        }

        return true;
    }
</script>
