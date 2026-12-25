@push('scripts')
<script>
    function buildProductForm(initialHargaDasar = '', initialHargaCoret = '', initialDiskon = 0, initialGaleri = []) {
        return {
            imagePreview: null,
            existingGaleri: Array.isArray(initialGaleri) ? [...initialGaleri] : [],
            galeriFilePreviews: [],
            galeriUrls: [''],
            videoPreview: null,
            videoFileName: '',
            hargaDasar: initialHargaDasar,
            hargaCoret: initialHargaCoret,
            diskon: initialDiskon,

            recalcFromHargaJual() {
                const jual = parseFloat(this.hargaDasar);
                const coret = parseFloat(this.hargaCoret);
                if (coret > 0 && jual > 0 && coret > jual) {
                    this.diskon = Math.round(((coret - jual) / coret) * 100);
                } else if (coret > 0 && jual >= coret) {
                    this.diskon = 0;
                }
            },

            recalcFromHargaCoret() {
                const coret = parseFloat(this.hargaCoret);
                const disc = parseFloat(this.diskon);
                const jual = parseFloat(this.hargaDasar);

                if (isNaN(coret) || coret <= 0) {
                    this.diskon = 0;
                    return;
                }

                if (!isNaN(disc) && disc > 0 && disc <= 100) {
                    this.hargaDasar = Math.round(coret * (1 - disc / 100));
                } else if (!isNaN(jual) && jual > 0 && coret > jual) {
                    this.diskon = Math.round(((coret - jual) / coret) * 100);
                }
            },

            recalcFromDiskon() {
                let disc = parseFloat(this.diskon);
                const coret = parseFloat(this.hargaCoret);

                if (isNaN(disc) || disc <= 0) {
                    if (disc < 0) this.diskon = 0;
                    if (!isNaN(coret) && coret > 0 && (disc === 0 || isNaN(disc))) {
                        this.hargaDasar = Math.round(coret);
                    }
                    return;
                }

                if (disc > 100) {
                    disc = 100;
                    this.diskon = 100;
                }

                if (!isNaN(coret) && coret > 0) {
                    this.hargaDasar = Math.round(coret * (1 - disc / 100));
                }
            },

            clearDiscount() {
                const coret = parseFloat(this.hargaCoret);
                if (!isNaN(coret) && coret > 0) {
                    this.hargaDasar = Math.round(coret);
                }
                this.hargaCoret = '';
                this.diskon = 0;
            },

            formatRupiah(val) {
                const num = parseFloat(val);
                if (isNaN(num) || num < 0) return 'Rp0';
                return 'Rp' + Math.round(num).toLocaleString('id-ID');
            },

            previewImage(event) {
                const file = event.target.files[0];
                if (file) {
                    const reader = new FileReader();
                    reader.onload = (e) => { this.imagePreview = e.target.result; };
                    reader.readAsDataURL(file);
                }
            },

            previewImageUrl(url, fileInputEl) {
                const trimmed = (url || '').trim();
                if (trimmed.startsWith('http://') || trimmed.startsWith('https://')) {
                    this.imagePreview = trimmed;
                    if (fileInputEl) {
                        fileInputEl.value = '';
                    }
                } else if (!trimmed && (!fileInputEl || !fileInputEl.files.length)) {
                    this.imagePreview = null;
                }
            },

            clearImagePreview(fileInputEl, urlInputEl) {
                this.imagePreview = null;
                if (fileInputEl) {
                    fileInputEl.value = '';
                }
                if (urlInputEl) {
                    urlInputEl.value = '';
                }
            },

            previewGaleriFiles(event) {
                this.galeriFilePreviews = [];
                const files = Array.from(event.target.files || []);
                files.forEach((file) => {
                    const reader = new FileReader();
                    reader.onload = (e) => {
                        this.galeriFilePreviews.push({ name: file.name, url: e.target.result });
                    };
                    reader.readAsDataURL(file);
                });
            },

            clearGaleriFiles(inputEl) {
                this.galeriFilePreviews = [];
                if (inputEl) inputEl.value = '';
            },

            addGaleriUrl() {
                this.galeriUrls.push('');
            },

            removeGaleriUrl(index) {
                this.galeriUrls.splice(index, 1);
                if (this.galeriUrls.length === 0) {
                    this.galeriUrls.push('');
                }
            },

            removeExistingGaleri(index) {
                this.existingGaleri.splice(index, 1);
            },

            previewVideo(event) {
                const file = event.target.files[0];
                if (file) {
                    if (this.videoPreview && this.videoPreview.startsWith('blob:')) {
                        URL.revokeObjectURL(this.videoPreview);
                    }
                    this.videoPreview = URL.createObjectURL(file);
                    this.videoFileName = file.name;
                }
            },

            clearVideoPreview(inputEl) {
                if (this.videoPreview && this.videoPreview.startsWith('blob:')) {
                    URL.revokeObjectURL(this.videoPreview);
                }
                this.videoPreview = null;
                this.videoFileName = '';
                if (inputEl) inputEl.value = '';
            },
        };
    }
</script>
@endpush

